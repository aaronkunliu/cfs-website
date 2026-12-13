<?php
/**
 * glossary.php — SEO-optimized glossary with per-term canonical pages
 * 
 * Routes:
 *   /glossary.php              → Index_Page (paginated listing)
 *   /glossary.php?term={slug}  → Term_Page (single definition, JSON-LD, CTA)
 *
 * Uses read-only DB user via shared config. Never mutates qa_responses.
 */

// v2: works both under /v2/ (preview) and at the web root (live)
$CFS_ROOT = is_file(__DIR__ . '/db_glossary_config.php') ? __DIR__ : dirname(__DIR__);
require_once $CFS_ROOT . '/db_glossary_config.php';
require_once $CFS_ROOT . '/glossary_helpers.php';
require_once __DIR__ . '/inc/cfs_chrome.php';
require_once __DIR__ . '/inc/glossary_seo_map.php';
require_once __DIR__ . '/inc/content_policy.php';

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: public, max-age=60, stale-while-revalidate=300');

// ─── Single DB connection (read-only user) with PHP 8 exception guard + retry ─

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = null;
for ($__attempt = 0; $__attempt < 2; $__attempt++) {
    try {
        $conn = new mysqli(GLOSSARY_DB_HOST, GLOSSARY_DB_USER, GLOSSARY_DB_PASS, GLOSSARY_DB_NAME);
        $conn->set_charset('utf8mb4');
        break;
    } catch (\Throwable $e) {
        $conn = null;
        if ($__attempt === 0) {
            usleep(250000);
        }
    }
}
if (!$conn) {
    http_response_code(503);
    header('Retry-After: 60');
    die('<!DOCTYPE html><html><head><title>Service Unavailable</title><meta name="robots" content="noindex"></head><body style="background:#0a0a0a;color:#fff;font-family:sans-serif;padding:4rem;text-align:center;"><h1>Service temporarily unavailable</h1><p><a href="/" style="color:#10a37f;">Return to homepage</a></p></body></html>');
}

function cfs_redirect_to_term(string $targetSlug, string $currentTerm): void {
    if ($targetSlug === '' || $targetSlug === $currentTerm) {
        return;
    }
    $base = (defined('CFS_PREVIEW') && CFS_PREVIEW)
        ? CFS_G
        : 'https://www.chipfoundryservices.com/glossary.php';
    header('Location: ' . $base . '?term=' . cfs_encode_slug($targetSlug), true, 301);
    exit;
}

// ─── Router ──────────────────────────────────────────────────────────────────

$term = isset($_GET['term']) ? $_GET['term'] : null;

if ($term !== null) {
    // ─── TERM PAGE PATH ──────────────────────────────────────────────────────
    $rawTerm = trim((string)$term);
    if ($rawTerm === '' || preg_match('/[\x00-\x1F\x7F]/', $rawTerm)) {
        render_404($conn, '');
        exit;
    }

    // 1) Exact indexed lookup FIRST (handles ASCII, UTF-8, and '/' slugs cleanly
    //    without ever triggering a self-redirect loop).
    $row = null;
    if (strlen($rawTerm) <= 255) {
        $stmt = $conn->prepare("SELECT id, slug, keywords, response FROM qa_responses WHERE slug = ? LIMIT 1");
        $stmt->bind_param('s', $rawTerm);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }

    if ($row) {
        render_term_page($row, $row['slug'], $conn);
        $conn->close();
        exit;
    }

    // Normalize trailing hyphens for fallback lookups (e.g. stripped parens).
    $term = rtrim($rawTerm, '-');
    if ($term === '') {
        header('Location: https://www.chipfoundryservices.com/glossary.php', true, 301);
        exit;
    }
    if ($term !== $rawTerm && strlen($term) <= 255) {
        $stmt = $conn->prepare("SELECT slug FROM qa_responses WHERE slug = ? LIMIT 1");
        $stmt->bind_param('s', $term);
        $stmt->execute();
        $trimmedMatch = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($trimmedMatch && !empty($trimmedMatch['slug'])) {
            cfs_redirect_to_term($trimmedMatch['slug'], $rawTerm);
        }
    }

    // 2) Legacy (pre-shortening) slug lookup -> 301 to current canonical slug.
    if (strlen($term) <= 255) {
        $rstmt = $conn->prepare("SELECT slug FROM qa_responses WHERE old_slug = ? AND slug IS NOT NULL AND slug <> '' LIMIT 1");
        $rstmt->bind_param('s', $term);
        $rstmt->execute();
        $legacy = $rstmt->get_result()->fetch_assoc();
        $rstmt->close();
        if ($legacy && !empty($legacy['slug'])) {
            cfs_redirect_to_term($legacy['slug'], $rawTerm);
        }
    }

    // 3) Paren-stripped slug match (e.g. automatic-defect-classification-adc -> -(adc)).
    if (strlen($term) >= 6 && strlen($term) <= 200) {
        $prefix = substr($term, 0, min(14, strlen($term)));
        $prefixLike = addcslashes($conn->real_escape_string($prefix), '%_') . '%';
        $pstmt = $conn->prepare("SELECT slug FROM qa_responses WHERE slug LIKE ? AND REPLACE(REPLACE(slug, '(', ''), ')', '') = ? LIMIT 1");
        $pstmt->bind_param('ss', $prefixLike, $term);
        $pstmt->execute();
        $pmatch = $pstmt->get_result()->fetch_assoc();
        $pstmt->close();
        if ($pmatch && !empty($pmatch['slug'])) {
            cfs_redirect_to_term($pmatch['slug'], $rawTerm);
        }
    }

    // 4) Legacy old_slug prefix match for truncated/renamed long slugs (e.g. sims-secondary-ion-mass-spectrometry).
    if (strlen($term) >= 8 && strlen($term) <= 200 && preg_match('/^[a-z0-9\-]+$/', $term)) {
        $ostmt = $conn->prepare("SELECT slug FROM qa_responses WHERE old_slug LIKE ? AND slug IS NOT NULL AND slug <> '' ORDER BY LENGTH(slug) ASC LIMIT 1");
        $olike = addcslashes($conn->real_escape_string($term), '%_') . '-%';
        $ostmt->bind_param('s', $olike);
        $ostmt->execute();
        $omatch = $ostmt->get_result()->fetch_assoc();
        $ostmt->close();
        if ($omatch && !empty($omatch['slug'])) {
            cfs_redirect_to_term($omatch['slug'], $rawTerm);
        }
    }

    // 5) Closest existing entry via fast resolver (also retries without trailing -2/-3 or leading <id>-<id>-).
    $best = resolve_best_slug($conn, $term);
    if ($best === null && preg_match('/^(.+)-[0-9]{1,2}$/', $term, $nm) && strlen($nm[1]) >= 4) {
        $best = resolve_best_slug($conn, $nm[1]);
    }
    if ($best === null && preg_match('/^\d+(?:-\d+)*-(.+)$/', $term, $dm) && strlen($dm[1]) >= 4) {
        $best = resolve_best_slug($conn, $dm[1]);
    }
    if ($best !== null) {
        cfs_redirect_to_term($best, $rawTerm);
    }

    render_404($conn, $term);
    exit;
} else {
    // ─── INDEX PAGE PATH (preserved existing behavior) ───────────────────────
    render_index_page($conn);
}

$conn->close();
exit;

// ═══════════════════════════════════════════════════════════════════════════════
// TERM PAGE
// ═══════════════════════════════════════════════════════════════════════════════

function render_term_page(array $row, string $slug, mysqli $conn): void {
    // Short cache with stale-while-revalidate so deploys propagate quickly
    header('Cache-Control: public, max-age=60, stale-while-revalidate=300');

    $keywords = $row['keywords'];
    $response = $row['response'];
    $termName = trim(explode(',', $keywords)[0]);
    $displayTitle = format_term_display_title($termName);

    // Meta description
    $metaDesc = make_meta_description($response, $termName);

    // Title
    $title = build_term_page_title($displayTitle);

    // Canonical URL (points exact-duplicate rows to their primary canonical slug)
    $canonSlug = CFS_GLOSSARY_DUP_CANON[$slug] ?? $slug;
    $canonicalUrl = 'https://www.chipfoundryservices.com/glossary.php?term=' . htmlspecialchars(cfs_encode_slug($canonSlug), ENT_QUOTES, 'UTF-8');
    $isThinRow = isset(CFS_GLOSSARY_THIN_SLUGS[$slug]) || mb_strlen(trim((string)$response), 'UTF-8') < 25000;
    $isOfftopicTerm = cfs_is_offtopic_glossary_slug($slug);
    $isNonIndexable = $isThinRow || $isOfftopicTerm;
    if ($isOfftopicTerm) {
        header('X-Robots-Tag: noindex, nofollow');
    }

    // JSON-LD
    $definedTermJsonLd = emit_defined_term_jsonld($row, $slug);
    $breadcrumbJsonLd = emit_breadcrumb_jsonld($termName, $slug);

    // Related terms — internal links for crawl depth + topical clustering
    $relatedHtml = render_related_terms($conn, (int)$row['id'], $keywords, $slug);

    // Escaped values for HTML attributes
    $metaDescAttr = htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8');
    $titleAttr = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $termNameHtml = htmlspecialchars($termName, ENT_QUOTES, 'UTF-8');
    $displayTitleHtml = htmlspecialchars($displayTitle, ENT_QUOTES, 'UTF-8');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titleAttr ?></title>
    <meta name="description" content="<?= $metaDescAttr ?>">
    <?= cfs_robots($isOfftopicTerm ? 'noindex, nofollow' : ($isThinRow ? 'noindex, follow' : 'index, follow')) ?>
    <meta property="og:title" content="<?= $titleAttr ?>">
    <meta property="og:description" content="<?= $metaDescAttr ?>">
    <meta property="og:url" content="<?= $canonicalUrl ?>">
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Chip Foundry Services">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= $titleAttr ?>">
    <meta name="twitter:description" content="<?= $metaDescAttr ?>">
    <link rel="canonical" href="<?= $canonicalUrl ?>">
    <?= cfs_head_common(!$isNonIndexable) ?>
    <style>
.term-hero h1{text-transform:none}
.g-search{display:flex;max-width:none;width:100%;margin-top:18px;background:#141414;border:2px solid #333;transition:border-color .15s}
.g-search:focus-within{border-color:var(--g)}
.g-search input{flex:1;min-width:0;border:0;outline:0;padding:0 16px;height:52px;font:500 16px var(--f);color:#f0f0f0;background:#141414}
.g-search input::placeholder{color:#8a8a8a}
.g-search button{border:0;background:var(--g);color:#000;width:54px;display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;transition:background .15s}
.g-search button:hover{background:var(--g2)}
.g-search button svg{width:18px;height:18px;display:block}
.definition{font-size:17px;line-height:1.8;color:#222}
.definition p{margin:0 0 1rem}
.definition h1,.definition h2,.definition h3,.definition h4,.definition h5{line-height:1.3;margin:1.9rem 0 .8rem}
.definition>:first-child{margin-top:0}
.definition h1{font-size:1.5rem}.definition h3{font-size:1.15rem}.definition h4{font-size:1.02rem}
.definition h5{font-size:.9rem;text-transform:uppercase;letter-spacing:.05em;color:#555}
.definition hr{border:0;border-top:1px solid var(--l2);margin:2rem 0}
.definition pre{background:#111;color:#e6e6e6;padding:1rem;overflow-x:auto;margin:1rem 0;font-size:14px}
.definition pre code{background:none;color:inherit;padding:0}
.definition img,.definition svg{max-width:100%;height:auto}
.definition figure.kb-figure{margin:1.4rem 0;text-align:center;overflow-x:auto;-webkit-overflow-scrolling:touch}
.definition figure.kb-figure svg{max-width:100%;height:auto;display:inline-block}
.definition figure.kb-flowdiagram{display:flex;flex-direction:column;gap:4px;margin:1.6rem 0}
.definition .flow-row{display:grid;grid-template-columns:1fr;gap:.5rem}
@media (min-width:560px){.definition .flow-row{grid-template-columns:repeat(2,minmax(0,1fr))}.definition .flow-row.flow-row-solo{display:flex;justify-content:center}.definition .flow-row.flow-row-solo>.flow-node{flex:0 1 calc(50% - .25rem)}}
.definition .flow-node{border:0;border-radius:16px;background:#f0f0f0;padding:.9rem 1rem;min-width:0}
.definition .flow-node-title{font-weight:700;font-size:.95rem;line-height:1.3;color:#111;overflow-wrap:break-word}
.definition .flow-node-sub{font-size:.85rem;color:#666;margin-top:.15rem;line-height:1.4;overflow-wrap:break-word}
.definition .flow-node.flow-tone-green{background:#113c2e}.definition .flow-node.flow-tone-orange{background:#4a2d0f}
.definition .flow-node.flow-tone-blue{background:#102a4a}.definition .flow-node.flow-tone-red{background:#4a1515}.definition .flow-node.flow-tone-purple{background:#2d1f4a}
.definition .flow-node.flow-tone-green .flow-node-title{color:#7ee9b8}.definition .flow-node.flow-tone-orange .flow-node-title{color:#fbbf86}
.definition .flow-node.flow-tone-blue .flow-node-title{color:#93c5fd}.definition .flow-node.flow-tone-red .flow-node-title{color:#fca5a5}.definition .flow-node.flow-tone-purple .flow-node-title{color:#d8b4fe}
.definition .flow-group{border:0;border-radius:20px;padding:18px 18px 20px;background:#4b3f87}
.definition .flow-group-head{display:flex;flex-direction:column;align-items:center;text-align:center;gap:.25rem;margin-bottom:16px}
.definition .flow-group-title{display:block;width:100%;font-size:1.1rem;font-weight:700;letter-spacing:0;text-transform:none;color:#fff}
.definition .flow-group-note{display:block;width:100%;font-size:.9rem;color:#d7d4f5;opacity:.85}
.definition .flow-loop{margin-top:.55rem;font-size:.8rem;color:var(--gd);text-align:center}
.definition .flow-arrow{display:flex;justify-content:center;color:#888;margin:1px 0}
.definition .flow-group-cycle{border:0;border-radius:20px;padding:18px 18px 20px;background:#4b3f87}
.definition .flow-group-cycle .flow-group-head{display:flex;flex-direction:column;align-items:center;text-align:center;gap:.25rem;margin-bottom:16px}
.definition .flow-group-cycle .flow-group-title{display:block;width:100%;font-size:1.1rem;font-weight:700;letter-spacing:0;text-transform:none;color:#fff}
.definition .flow-group-cycle .flow-group-note{display:block;width:100%;font-size:.9rem;color:#d7d4f5;opacity:.85}
.definition .flow-cycle-row,.definition .flow-cycle-connector{display:grid;grid-template-columns:1fr 34px 1fr;align-items:center;gap:8px;margin:4px 0}
.definition .flow-cycle-connector .fc-l,.definition .flow-cycle-connector .fc-r{display:flex;align-items:center;justify-content:center}
.definition .flow-cycle-connector{min-height:30px}
.definition .flow-cycle-arrow-h,.definition .flow-cycle-arrow-v{color:#d7d4f5;display:flex;justify-content:center;align-items:center}
.definition .flow-cycle-loop{color:#d7d4f5;font-size:.82rem;text-align:center;white-space:nowrap}
.definition .flow-cycle-loop-standalone{color:#d7d4f5;font-size:.82rem;text-align:center;margin-top:8px}
.definition .flow-group-cycle .flow-node{border:0;padding:14px 16px;background:#1c2430}
.definition .flow-group-cycle .flow-node.flow-tone-green{background:#113c2e}
.definition .flow-group-cycle .flow-node.flow-tone-orange{background:#4a2d0f}
.definition .flow-group-cycle .flow-node.flow-tone-blue{background:#102a4a}
.definition .flow-group-cycle .flow-node.flow-tone-red{background:#4a1515}
.definition .flow-group-cycle .flow-node.flow-tone-purple{background:#2d1f4a}
.definition .flow-group-cycle .flow-node-title{font-weight:700;color:#e6edf3}
.definition .flow-group-cycle .flow-node.flow-tone-green .flow-node-title{color:#7ee9b8}
.definition .flow-group-cycle .flow-node.flow-tone-orange .flow-node-title{color:#fbbf86}
.definition .flow-group-cycle .flow-node.flow-tone-blue .flow-node-title{color:#93c5fd}
.definition .flow-group-cycle .flow-node.flow-tone-red .flow-node-title{color:#fca5a5}
.definition .flow-group-cycle .flow-node.flow-tone-purple .flow-node-title{color:#d8b4fe}
.definition .flow-group-cycle .flow-node-sub{color:#c9d1d9}
@media (max-width:560px){.definition .flow-cycle-row,.definition .flow-cycle-connector{grid-template-columns:1fr}.definition .flow-cycle-row .fc-m,.definition .flow-cycle-connector .fc-m,.definition .flow-cycle-arrow-h{display:none}}
.definition .math-block{margin:1.25rem 0;padding:1rem 1.25rem;background:#f7f7f7;border:1px solid var(--l2);overflow-x:auto;text-align:center;font-size:1.05rem}
.definition .math-inline{display:inline-block;vertical-align:middle;padding:0 .2rem}
.definition code{background:#1b1f1a;color:#b8e66b;border:1px solid #2e382a;border-radius:4px;padding:1px 6px;font-size:.88em;font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace}
.definition pre code{background:none;border:0;padding:0;color:inherit}
.definition hr{border:0;border-top:1px solid #2a2a2a;margin:22px 0}
.definition ol{margin:8px 0 14px;padding-left:22px}
.definition blockquote{border-left:3px solid var(--g);background:#141414;margin:14px 0;padding:10px 16px;color:#d6d6d6}
.definition blockquote p{margin:0}
.katex-display{margin:.5em 0!important;overflow-x:auto;overflow-y:hidden}
.katex{font-size:1.05em}
.tool-cta{display:flex;align-items:center;gap:20px;border:1px solid var(--l2);border-left:6px solid var(--g);padding:20px 22px;margin:28px 0 0;background:#fff;flex-wrap:wrap}
.tool-cta .ic{font-size:2rem;line-height:1}
.tool-cta .tx{flex:1;min-width:0}
@media (max-width:600px){.tool-cta{padding:16px;gap:12px}.tool-cta .btn{width:100%}.g-search input{height:46px;font-size:15px}}
.tool-cta .badge{font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#000;background:var(--g);padding:3px 8px;display:inline-block;margin-bottom:8px}
.tool-cta h2{font-size:19px;margin:0 0 4px;border:0;padding:0;display:block}
.tool-cta p{margin:0;font-size:15px;color:#555}
.doc nav.related{margin-top:36px}
.doc .related-grid{display:flex;flex-wrap:wrap;gap:8px}
.doc .related-grid a{display:inline-block;padding:7px 13px;border:1px solid var(--l2);text-decoration:none;font-size:14px;color:#111;text-transform:capitalize}
.doc .related-grid a:hover{border-color:#000}
/* ─── CFS-DARK: glossary dark theme, aligned with main platform ─── */
body{background:#0a0a0a;color:#d6d6d6}
.page-hero{background:#000}
.doc p,.doc li{color:#d6d6d6}
.doc h2{color:#f2f2f2}
.doc h3,.doc h4{color:#f2f2f2}
.doc .meta{color:#9a9a9a}
.doc .card{background:#141414;border-color:#2a2a2a;border-left-color:#76b900}
.doc table{color:#d6d6d6}
.doc th,.doc td{border-color:#2a2a2a}
.doc th{background:#141414;color:#f2f2f2}
.doc tr:nth-child(even) td{background:#111}
.doc code{background:#141414;color:#f2f2f2}
.doc .tech{background:#141414;color:#f2f2f2}
.doc .info-box{background:#141414;border-color:#2a2a2a;border-left-color:#76b900;color:#d6d6d6}
.doc .info-box.key-point{background:#13200a}
.doc .step-box{border-color:#2a2a2a}
.doc .company-card{border-color:#2a2a2a}
.doc .company-card h3{color:#f2f2f2}
.chips-l a,.doc .related-grid a{background:#141414;border-color:#2a2a2a;color:#f0f0f0}
.chips-l a:hover,.doc .related-grid a:hover{border-color:#76b900;color:#76b900}
.related{border-top-color:#2a2a2a}
.related h2,.related-title{color:#9a9a9a}
.definition{color:#d6d6d6}
.definition h1,.definition h2,.definition h3,.definition h4,.definition h5{color:#f2f2f2}
.definition h5{color:#9a9a9a}
.definition hr{border-top-color:#2a2a2a}
.definition .math-block{background:#141414;border-color:#2a2a2a;color:#f2f2f2}
.definition .flow-node{background:#141414;border-color:#2a2a2a}
.definition .flow-node.flow-tone-green{background:#113c2e}
.definition .flow-node.flow-tone-orange{background:#4a2d0f}
.definition .flow-node.flow-tone-blue{background:#102a4a}
.definition .flow-node.flow-tone-red{background:#4a1515}
.definition .flow-node.flow-tone-purple{background:#2d1f4a}
.definition .flow-node-title{color:#f2f2f2}
.definition .flow-node-sub{color:#9a9a9a}
.definition .flow-arrow{color:#777}
.definition .flow-loop{color:#76b900}
.tool-cta{background:#141414;border-color:#2a2a2a}
.tool-cta p{color:#bbb}
.tool-cta h2{color:#f2f2f2}
.cta-band{background:#000}
@media (max-width:768px){.definition table{display:block;overflow-x:auto;-webkit-overflow-scrolling:touch;max-width:100%}.definition .math-block{padding:.85rem .9rem;font-size:.95rem}}
@media (max-width:600px){.g-search input{height:48px}.g-search button{width:48px}.definition{font-size:16px}}
</style>
    <script type="application/ld+json"><?= $definedTermJsonLd ?></script>
    <script type="application/ld+json"><?= $breadcrumbJsonLd ?></script>
    <link rel="stylesheet" href="/assets/katex/katex.min.css?v=4">
    <script defer src="/assets/katex/katex.min.js"></script>
    <script defer src="/assets/katex/contrib/auto-render.min.js"></script>
</head>
<body>
<?= cfs_header('glossary') ?>
<?php
$heroTitleHtml = strpos(trim($displayTitleHtml), ' ') !== false
    ? preg_replace('/\s+(\S+)\s*$/', ' <span>$1</span>', trim($displayTitleHtml), 1)
    : $displayTitleHtml;
?>
<section class="page-hero term-hero"><div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= CFS_HOME ?>">Home</a><span aria-hidden="true">/</span><a href="<?= CFS_G ?>">Glossary</a><span aria-hidden="true">/</span><span><?= $termNameHtml ?></span></nav>
    <div class="eyebrow">Semiconductor &amp; AI Glossary</div>
    <h1 data-term="<?= $termNameHtml ?>"><?= $heroTitleHtml ?></h1>
    <form method="get" action="<?= CFS_G ?>" role="search" class="g-search">
        <label class="sr" for="gq">Search the glossary</label>
        <input id="gq" type="text" name="term" placeholder="">
        <button type="submit" aria-label="Search"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></button>
    </form>
</div></section>
<main class="wrap narrow doc">
    <article>
        <div class="definition"><?= md_to_html($response) ?></div>
    </article>
    <?php if (!$isNonIndexable): ?><?= cfs_ad() ?><?php endif; ?>
    <?php $toolCta = get_contextual_tool_cta($slug, $keywords); ?>
    <aside class="tool-cta" aria-label="Interactive semiconductor tool">
        <div class="ic" aria-hidden="true"><?= $toolCta['icon'] ?></div>
        <div class="tx">
            <span class="badge"><?= htmlspecialchars($toolCta['badge'], ENT_QUOTES, 'UTF-8') ?></span>
            <h2><?= htmlspecialchars($toolCta['title'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p><?= htmlspecialchars($toolCta['description'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <a class="btn btn-k" href="<?= htmlspecialchars($toolCta['url'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($toolCta['button_text'], ENT_QUOTES, 'UTF-8') ?></a>
    </aside>
    <?= $relatedHtml ?>
    <aside class="cta-band" id="cta">
        <div><h3>Take <?= $termNameHtml ?> further</h3><p>Ask our AI assistant about this term, or have our engineers assess it against your process.</p></div>
        <div class="acts">
            <a class="btn btn-g" href="<?= CFS_HOME ?>#ask=<?= rawurlencode($termName) ?>">Ask about this term</a>
            <a class="btn btn-o" href="/request-assessment/">Request an assessment</a>
        </div>
    </aside>
</main>
<?= cfs_footer() ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    function renderMath() {
        var defEl = document.querySelector('.definition');
        if (defEl && typeof renderMathInElement === 'function') {
            renderMathInElement(defEl, {
                delimiters: [
                    {left: '$$', right: '$$', display: true},
                    {left: '\\[', right: '\\]', display: true},
                    {left: '\\(', right: '\\)', display: false},
                    {left: '$', right: '$', display: false}
                ],
                throwOnError: false
            });
        }
        cleanStrayDelimiters(defEl || document.body);
    }
    function cleanStrayDelimiters(root) {
        if (!root) return;
        var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null, false);
        var node, toClean = [];
        while (node = walker.nextNode()) {
            if (node.parentElement && (node.parentElement.closest('.katex') || node.parentElement.tagName === 'CODE' || node.parentElement.tagName === 'PRE')) continue;
            if (node.nodeValue && (node.nodeValue.indexOf('$$') !== -1 || node.nodeValue.indexOf('||') !== -1 || node.nodeValue.indexOf('**') !== -1)) toClean.push(node);
        }
        toClean.forEach(function(n) { n.nodeValue = n.nodeValue.replace(/\$\$/g, '').replace(/\|\|+/g, ' ').replace(/\*\*/g, ''); });
    }
    if (typeof renderMathInElement === 'function') { renderMath(); } else { window.addEventListener('load', renderMath); setTimeout(renderMath, 800); }
});
</script>
</body>
</html>
<?php
}
/**
 * Fetch up to $limit related terms for internal linking.
 * Tier 1: FULLTEXT relevance (MATCH ... AGAINST) on the keywords string.
 * Tier 2: LIKE-prefix fallback on the primary keyword (covers 2-char acronyms
 *         and terms with no fulltext neighbours). Returns slug => primaryKeyword.
 */
function fetch_related_terms(mysqli $conn, int $id, string $keywords, string $selfSlug, int $limit = 6): array {
    $out = [];
    $collect = function ($res) use (&$out, $limit, $selfSlug) {
        while ($res && ($x = $res->fetch_assoc())) {
            if (count($out) >= $limit) break;
            $s = $x['slug'];
            if ($s === '' || $s === $selfSlug || isset($out[$s])) continue;
            $pk = trim(explode(',', $x['keywords'])[0]);
            if ($pk === '') $pk = $x['keywords'];
            $out[$s] = $pk;
        }
    };

    // Tier 1 — relevance ranked
    if ($stmt = $conn->prepare(
        "SELECT slug, keywords FROM qa_responses
         WHERE id <> ? AND slug IS NOT NULL AND slug NOT LIKE 'tmpslug-%'
           AND MATCH(keywords) AGAINST(? IN NATURAL LANGUAGE MODE) LIMIT 12")) {
        $stmt->bind_param('is', $id, $keywords);
        $stmt->execute();
        $collect($stmt->get_result());
        $stmt->close();
    }

    // Tier 2 — prefix fallback
    if (count($out) < $limit) {
        $primary = trim(explode(',', $keywords)[0]);
        if ($primary !== '') {
            $like = $primary . ',%';
            if ($stmt = $conn->prepare(
                "SELECT slug, keywords FROM qa_responses
                 WHERE id <> ? AND slug IS NOT NULL AND slug NOT LIKE 'tmpslug-%'
                   AND keywords LIKE ? LIMIT 20")) {
                $stmt->bind_param('is', $id, $like);
                $stmt->execute();
                $collect($stmt->get_result());
                $stmt->close();
            }
        }
    }
    return $out;
}

/** Render the Related terms nav block (empty string if none found). */
function render_related_terms(mysqli $conn, int $id, string $keywords, string $selfSlug): string {
    $related = fetch_related_terms($conn, $id, $keywords, $selfSlug, 6);
    if (empty($related)) return '';
    $links = '';
    foreach ($related as $slug => $pk) {
        $href = CFS_G . '?term=' . htmlspecialchars(cfs_encode_slug($slug), ENT_QUOTES, 'UTF-8');
        $txt  = htmlspecialchars($pk, ENT_QUOTES, 'UTF-8');
        $links .= "<a href=\"$href\">$txt</a>";
    }
    return '<nav class="related" aria-label="Related terms"><h2>Related terms</h2>'
         . '<div class="related-grid">' . $links . '</div></nav>';
}

// ═══════════════════════════════════════════════════════════════════════════════
// INDEX PAGE (preserved + enhanced with links and JSON-LD)
// ═══════════════════════════════════════════════════════════════════════════════

/**
 * CFS-I18N — shared Simplified-Chinese language block (button + Google website
 * translate widget). Non-destructive: English source untouched, translation is
 * client-side and persisted via the googtrans cookie so it carries across pages.
 * Fixed top-right button so it lands "top right most" on every glossary page.
 */
function cfs_i18n_block(): string {
    return <<<'HTML'
<style>
  #cfsLangBtn{position:fixed;top:14px;right:14px;z-index:99999;background:#76b900;color:#000;border:none;
    padding:8px 14px;border-radius:4px;font-weight:700;font-size:.9rem;cursor:pointer;line-height:1;
    box-shadow:0 2px 8px rgba(0,0,0,.4);transition:background .2s;}
  #cfsLangBtn:hover{background:#8fd400;}
  #google_translate_element{position:absolute!important;left:-9999px!important;top:-9999px!important;height:0;overflow:hidden;}
  .goog-te-banner-frame.skiptranslate,.goog-te-gadget-icon,#goog-gt-tt,.goog-te-balloon-frame{display:none!important;}
  .goog-te-gadget{font-size:0!important;}
  body{top:0!important;position:static!important;}
  .goog-tooltip,.goog-tooltip:hover{display:none!important;}
  .goog-text-highlight{background:none!important;box-shadow:none!important;}
</style>
<button id="cfsLangBtn" class="notranslate" translate="no" onclick="cfsToggleLang()" title="切换中文 / English" aria-label="Language">中文</button>
<div id="google_translate_element" aria-hidden="true"></div>
<script>
  function cfsGetCookie(n){var m=document.cookie.match('(?:^|; )'+n+'=([^;]*)');return m?decodeURIComponent(m[1]):'';}
  function cfsSetGoog(v){var a=';path=/;max-age=31536000';document.cookie='googtrans='+v+a;
    document.cookie='googtrans='+v+a+';domain=.chipfoundryservices.com';
    try{document.cookie='googtrans='+v+a+';domain='+location.hostname;}catch(e){}}
  function cfsInZh(){return (cfsGetCookie('googtrans')||'').indexOf('/zh-CN')>-1;}
  function cfsToggleLang(){if(cfsInZh()){cfsSetGoog('/en/en');try{localStorage.setItem('cfs_lang','en');}catch(e){}}
    else{cfsSetGoog('/en/zh-CN');try{localStorage.setItem('cfs_lang','zh');}catch(e){}}location.reload();}
  function cfsSyncLangBtn(){var b=document.getElementById('cfsLangBtn');if(!b)return;
    if(cfsInZh()){b.textContent='EN';b.title='Switch to English';document.documentElement.lang='zh-CN';}
    else{b.textContent='中文';b.title='切换到中文';}}
  function googleTranslateElementInit(){new google.translate.TranslateElement(
    {pageLanguage:'en',includedLanguages:'zh-CN,en',autoDisplay:false},'google_translate_element');}
  document.addEventListener('DOMContentLoaded',cfsSyncLangBtn);
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
HTML;
}

function render_index_page(mysqli $conn): void {
    $domain = isset($_GET['domain']) ? $_GET['domain'] : '';
    $letter = isset($_GET['letter']) ? strtoupper($_GET['letter']) : '';

    // Whitelist: neutralizes all downstream HTML reflections at once
    $domain = in_array($domain, ['semiconductor', 'ai'], true) ? $domain : '';
    $letter = (strlen($letter) === 1 && ctype_alpha($letter)) ? $letter : '';
    $rawPageParam = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $page = max(1, $rawPageParam);
    $perPage = 50;
    $offset = ($page - 1) * $perPage;

    // Build query
    $where = [];
    $params = [];
    $types = '';

    // Only index rows with a valid, non-empty slug to guarantee all links are resolvable
    $where[] = "slug IS NOT NULL AND slug <> ''";

    if ($domain === 'semiconductor') {
        $where[] = "(keywords LIKE '%semiconductor%' OR keywords LIKE '%lithography%' OR keywords LIKE '%wafer%' OR keywords LIKE '%chip%' OR keywords LIKE '%fabrication%' OR keywords LIKE '%etching%' OR keywords LIKE '%deposition%' OR keywords LIKE '%metrology%' OR keywords LIKE '%packaging%' OR keywords LIKE '%foundry%')";
    } elseif ($domain === 'ai') {
        $where[] = "(keywords LIKE '%ai%' OR keywords LIKE '%machine learning%' OR keywords LIKE '%neural%' OR keywords LIKE '%transformer%' OR keywords LIKE '%llm%' OR keywords LIKE '%training%' OR keywords LIKE '%model%' OR keywords LIKE '%diffusion%')";
    }

    if ($letter && strlen($letter) === 1) {
        $where[] = "keywords LIKE ?";
        $params[] = strtolower($letter) . '%';
        $types .= 's';
    }

    $whereClause = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';

    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM qa_responses $whereClause";
    $countStmt = $conn->prepare($countSql);
    if ($types) {
        $countStmt->bind_param($types, ...$params);
    }
    $countStmt->execute();
    $totalRows = $countStmt->get_result()->fetch_assoc()['total'];
    $totalPages = ceil($totalRows / $perPage);
    $countStmt->close();
    $isOutOfRange = ($rawPageParam < 1) || ($totalPages > 0 && $page > (int)$totalPages) || ($totalRows == 0);
    if ($isOutOfRange) {
        http_response_code(404);
    }
    $page = min($page, max(1, (int)$totalPages));
    $offset = ($page - 1) * $perPage;

    // Get entries — page the ordering keys ONLY (no response) so the
    // ORDER BY/LIMIT sort never carries the large response column, then
    // fetch response for just this page's rows via the primary key. (Looking
    // this up by `slug` instead would miss the ~40% of rows whose slug
    // column is still NULL pending backfill, leaving their preview blank.)
    $sql = "SELECT id, keywords, slug FROM qa_responses $whereClause ORDER BY slug LIMIT ?, ?";
    $stmt = $conn->prepare($sql);
    $allParams = array_merge($params, [$offset, $perPage]);
    $allTypes = $types . 'ii';
    $stmt->bind_param($allTypes, ...$allParams);
    $stmt->execute();
    $pageRes  = $stmt->get_result();
    $pageRows = [];
    $pageIds = [];
    while ($pr = $pageRes->fetch_assoc()) {
        $pageRows[] = $pr;
        $pageIds[] = (int)$pr['id'];
    }
    $stmt->close();
    $respById = [];
    if (!empty($pageIds)) {
        $ph = implode(',', array_fill(0, count($pageIds), '?'));
        $rstmt = $conn->prepare("SELECT id, response FROM qa_responses WHERE id IN ($ph)");
        $rstmt->bind_param(str_repeat('i', count($pageIds)), ...$pageIds);
        $rstmt->execute();
        $rres = $rstmt->get_result();
        while ($x = $rres->fetch_assoc()) { $respById[(int)$x['id']] = $x['response']; }
        $rstmt->close();
    }

    $domainTitle = $domain ? ucfirst($domain) : 'All Topics';
    $letterTitle = $letter ? " - Letter $letter" : '';

    // BreadcrumbList JSON-LD for index (2 items)
    $indexBreadcrumb = emit_breadcrumb_jsonld('Glossary', null);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $pageSuffix = $page > 1 ? " — Page {$page} of {$totalPages}" : ''; ?>
    <title><?= htmlspecialchars($domainTitle) ?> Glossary<?= $letterTitle ?><?= $pageSuffix ?> | Chip Foundry Services</title>
    <meta name="description" content="Browse <?= number_format($totalRows) ?> <?= htmlspecialchars(strtolower($domainTitle)) ?> terms and definitions<?= $page > 1 ? ", page {$page} of {$totalPages}" : '' ?>. Free technical glossary for semiconductor manufacturing and AI.">
    <?php $isFacetedOrPaginated = ($domain !== '' || $letter !== '' || $page > 1 || $isOutOfRange); ?>
    <?= cfs_robots($isFacetedOrPaginated ? 'noindex, follow' : 'index, follow') ?>
    <?php
    $canonParams = [];
    if ($domain) { $canonParams['domain'] = $domain; }
    if ($letter) { $canonParams['letter'] = $letter; }
    if ($page > 1) { $canonParams['page'] = $page; }
    $canonUrl = 'https://www.chipfoundryservices.com/glossary.php'
              . ($canonParams ? '?' . http_build_query($canonParams) : '');
    $q = function (array $p) use ($domain, $letter) {   // link builder that keeps facets
        $base = [];
        if ($domain) { $base['domain'] = $domain; }
        if ($letter) { $base['letter'] = $letter; }
        $all = array_merge($base, $p);
        foreach ($all as $k => $v) { if ($v === null || $v === '') unset($all[$k]); }
        return htmlspecialchars(CFS_G . ($all ? '?' . http_build_query($all) : ''), ENT_QUOTES, 'UTF-8');
    };
    ?>
    <link rel="canonical" href="<?= htmlspecialchars($canonUrl, ENT_QUOTES, 'UTF-8') ?>">
    <?= cfs_head_common(!$isOutOfRange) ?>
    <style>
.g-search{display:flex;max-width:none;width:100%;margin-top:18px;background:#141414;border:2px solid #333;transition:border-color .15s}
.g-search:focus-within{border-color:var(--g)}
.g-search input{flex:1;min-width:0;border:0;outline:0;padding:0 16px;height:52px;font:500 16px var(--f);color:#f0f0f0;background:#141414}
.g-search input::placeholder{color:#8a8a8a}
.g-search button{border:0;background:var(--g);color:#000;width:54px;display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;transition:background .15s}
.g-search button:hover{background:var(--g2)}
.g-search button svg{width:18px;height:18px;display:block}
.g-index-hero .wrap{padding-bottom:0}
.g-index-main{padding-top:16px}
.gtabs{display:flex;gap:0;margin-top:14px;border-bottom:1px solid #2a2a2a;overflow-x:auto;-webkit-overflow-scrolling:touch}
.gtabs a{color:#cfcfcf;text-decoration:none;padding:10px 18px;font-weight:600;font-size:15px;border-bottom:3px solid transparent;white-space:nowrap}
.gtabs a:hover{color:var(--g)}
.gtabs a.active{color:#fff;border-bottom-color:var(--g)}
.letters{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 8px}
.letters a{min-width:38px;text-align:center;padding:8px 0;border:1px solid var(--l2);text-decoration:none;font-weight:600;font-size:14px;color:#d6d6d6;background:#141414}
.letters a:hover{border-color:var(--g);color:#fff}
.letters a.active{background:var(--g);color:#000;border-color:var(--g)}
.gstats{color:var(--t3);font-size:14px;margin:10px 0 14px}
.entries{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.entry{border:1px solid var(--l2);padding:16px 18px;background:#141414;transition:border-color .15s;min-width:0;overflow-wrap:break-word}
.entry:hover{border-color:var(--g)}
.entry h3{font-size:17px;margin:0 0 4px;text-transform:none}
.entry h3 a{text-decoration:none;color:#fff}
.entry h3 a:hover{color:var(--g)}
.entry .kw{color:var(--t3);font-size:13px;margin:0 0 6px}
.entry p{margin:0;font-size:14.5px;line-height:1.55;color:#bbb}
.pagination{display:flex;gap:6px;justify-content:center;margin-top:24px;flex-wrap:wrap}
.page-link{padding:9px 14px;border:1px solid var(--l2);text-decoration:none;color:#d6d6d6;background:#141414;font-weight:600;font-size:14px}
.page-link:hover{border-color:var(--g);color:#fff}
.page-link.active{background:var(--g);border-color:var(--g);color:#000}
.page-jump{display:flex;align-items:center;justify-content:center;gap:8px;margin-top:14px;color:var(--t3);font-size:14px;flex-wrap:wrap}
.page-jump input{width:6rem;height:40px;border:1px solid var(--l2);background:#141414;color:#f2f2f2;padding:0 10px;font:500 15px var(--f)}
.page-jump button{height:40px}
body{background:#0a0a0a;color:#d6d6d6}
@media (max-width:1024px){.entries{grid-template-columns:repeat(2,1fr)}}
@media (max-width:680px){
 .entries{grid-template-columns:1fr;gap:12px}
 .entry{padding:14px 16px}
 .g-search input{height:46px;font-size:15px}
 .gtabs a{padding:9px 12px;font-size:14px}
 .letters{gap:4px}
 .letters a{min-width:31px;padding:6px 4px;font-size:13px}
 .pagination{gap:4px}
 .page-link{padding:7px 10px;font-size:13px}
}
</style>
    <script type="application/ld+json">{"@context":"https://schema.org","@type":"DefinedTermSet","name":"Chip Foundry Services Technical Glossary","url":"https://www.chipfoundryservices.com/glossary.php"}</script>
    <script type="application/ld+json"><?= $indexBreadcrumb ?></script>
</head>
<body>
<?= cfs_header('glossary') ?>
<section class="page-hero g-index-hero"><div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= CFS_HOME ?>">Home</a><span aria-hidden="true">/</span><span>Glossary</span></nav>
    <div class="eyebrow">Technical Knowledge Base</div>
    <h1>Semiconductor &amp; <span>AI Glossary</span></h1>
    <p class="sub"><?= number_format($totalRows) ?> technical terms and definitions, with diagrams and equations, covering chip manufacturing, devices, packaging and generative AI.</p>
    <form method="get" action="<?= CFS_G ?>" role="search" class="g-search">
        <label class="sr" for="gq">Search the glossary</label>
        <input id="gq" type="text" name="term" placeholder="Search a term, e.g. FinFET, CoWoS, KV cache…">
        <button type="submit" aria-label="Search"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></button>
    </form>
    <nav class="gtabs" aria-label="Topic">
        <a href="<?= htmlspecialchars(CFS_G, ENT_QUOTES, 'UTF-8') ?>" class="<?= !$domain ? 'active' : '' ?>">All topics</a>
        <a href="<?= htmlspecialchars(CFS_G, ENT_QUOTES, 'UTF-8') ?>?domain=semiconductor" class="<?= $domain === 'semiconductor' ? 'active' : '' ?>">Semiconductor</a>
        <a href="<?= htmlspecialchars(CFS_G, ENT_QUOTES, 'UTF-8') ?>?domain=ai" class="<?= $domain === 'ai' ? 'active' : '' ?>">Generative AI</a>
    </nav>
</div></section>
<main class="wrap doc g-index-main">
    <nav class="letters" aria-label="Browse by letter">
        <?php foreach (range('A', 'Z') as $l): ?>
            <a href="<?= $q(['letter' => $l, 'page' => null]) ?>" class="<?= $letter === $l ? 'active' : '' ?>"><?= $l ?></a>
        <?php endforeach; ?>
        <a href="<?= htmlspecialchars(CFS_G . ($domain ? "?domain=$domain" : ''), ENT_QUOTES, 'UTF-8') ?>" class="<?= !$letter ? 'active' : '' ?>">All</a>
    </nav>
    <div class="gstats">Page <?= $page ?> of <?= $totalPages ?> &middot; <?= number_format($totalRows) ?> entries</div>
    <div class="entries">
        <?php foreach ($pageRows as $i => $row):
            $entrySlug = !empty($row['slug']) ? $row['slug'] : null;
            $row['response'] = $respById[(int)$row['id']] ?? '';
            $kwParts   = array_map('trim', explode(',', $row['keywords']));
            $primaryKw = ($kwParts[0] !== '') ? $kwParts[0] : $row['keywords'];
            $restKw    = trim(implode(', ', array_slice($kwParts, 1)));
        ?>
            <article class="entry">
                <?php if ($entrySlug): ?>
                    <h3><a href="<?= htmlspecialchars(CFS_G, ENT_QUOTES, 'UTF-8') ?>?term=<?= htmlspecialchars(cfs_encode_slug($entrySlug), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(format_term_display_title($primaryKw)) ?></a></h3>
                <?php else: ?>
                    <h3><?= htmlspecialchars(format_term_display_title($primaryKw)) ?></h3>
                <?php endif; ?>
                <?php if ($restKw !== ''): ?><p class="kw"><?= htmlspecialchars($restKw) ?></p><?php endif; ?>
                <p><?= htmlspecialchars(make_snippet($row['response'])) ?></p>
            </article>
            <?php if ($i === 9 && !$isOutOfRange): ?></div><?= cfs_ad() ?><div class="entries"><?php endif; ?>
        <?php endforeach; ?>
    </div>
    <?php if ($totalPages > 1): ?>
    <nav class="pagination" aria-label="Pagination">
        <?php if ($page > 1): ?><a href="<?= $q(['page' => 1]) ?>" class="page-link">First</a><?php endif; ?>
        <?php foreach ([-50, -10] as $jumpOffset): $jumpPage = $page + $jumpOffset; ?>
            <?php if ($jumpPage >= 1): ?><a href="<?= $q(['page' => $jumpPage]) ?>" class="page-link"><?= $jumpPage ?></a><?php endif; ?>
        <?php endforeach; ?>
        <?php if ($page > 1): ?><a href="<?= $q(['page' => $page - 1]) ?>" class="page-link">&larr; Prev</a><?php endif; ?>
        <?php $start = max(1, $page - 2); $end = min($totalPages, $page + 2);
        for ($i = $start; $i <= $end; $i++): ?>
            <a href="<?= $q(['page' => $i]) ?>" class="page-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?><a href="<?= $q(['page' => $page + 1]) ?>" class="page-link">Next &rarr;</a><?php endif; ?>
        <?php foreach ([10, 50] as $jumpOffset): $jumpPage = $page + $jumpOffset; ?>
            <?php if ($jumpPage <= $totalPages): ?><a href="<?= $q(['page' => $jumpPage]) ?>" class="page-link"><?= $jumpPage ?></a><?php endif; ?>
        <?php endforeach; ?>
        <?php if ($page < $totalPages): ?><a href="<?= $q(['page' => (int)$totalPages]) ?>" class="page-link">Last</a><?php endif; ?>
    </nav>
    <form method="get" action="<?= CFS_G ?>" class="page-jump">
        <?php if ($domain): ?><input type="hidden" name="domain" value="<?= htmlspecialchars($domain, ENT_QUOTES, 'UTF-8') ?>"><?php endif; ?>
        <?php if ($letter): ?><input type="hidden" name="letter" value="<?= htmlspecialchars($letter, ENT_QUOTES, 'UTF-8') ?>"><?php endif; ?>
        <label for="page-jump-input">Go to page</label>
        <input id="page-jump-input" type="number" name="page" min="1" max="<?= (int)$totalPages ?>" value="<?= (int)$page ?>" inputmode="numeric">
        <button type="submit" class="btn btn-k">Go</button>
    </form>
    <?php endif; ?>
</main>
<?= cfs_footer() ?>
</body>
</html>
<?php
}

// ═══════════════════════════════════════════════════════════════════════════════
// 404 PAGE
// ═══════════════════════════════════════════════════════════════════════════════

/**
 * resolve_best_slug — find the closest existing glossary slug for a term that
 * has no exact slug match. Priority:
 *   1. slug prefix match   (yield -> yield-ramp, metal -> metal-cmp)
 *   2. slug substring      (keyword-stuffed long slugs)
 *   3. keyword token match (FIND_IN_SET on comma-separated keywords)
 *   4. keyword substring
 * Returns null when nothing plausible is found (caller then renders 404).
 */
function resolve_best_slug(mysqli $conn, string $term): ?string {
    $esc = $conn->real_escape_string($term);
    $escLike = addcslashes($esc, '%_');  // keep LIKE wildcards literal

    // 1) Slug prefix — shortest match wins (most canonical short slug).
    //    Min length 2: 1-char terms (crawler truncation garbage) go to 404.
    //    Word-boundary aware: "development" must not prefix-match
    //    "developmental-..." — only an exact slug or a hyphen-delimited
    //    prefix counts (e.g. "development-process" is fine, "developmental"
    //    is not).
    if (strlen($term) >= 2) {
        $stmt = $conn->prepare("SELECT slug FROM qa_responses WHERE (slug = ? OR slug LIKE ?) AND slug IS NOT NULL AND slug <> '' ORDER BY LENGTH(slug) ASC, slug ASC LIMIT 1");
        $likeBoundary = $escLike . '-%';
        $stmt->bind_param('ss', $esc, $likeBoundary);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($r && !empty($r['slug'])) {
            return $r['slug'];
        }
    }

    // 2) Slug substring — helps when prefix has no match but a long
    //    keyword-stuffed slug contains the term. Min length 4 to avoid noise.
    if (strlen($term) >= 4) {
        $stmt = $conn->prepare("SELECT slug FROM qa_responses WHERE slug LIKE ? AND slug IS NOT NULL AND slug <> '' ORDER BY LENGTH(slug) ASC, slug ASC LIMIT 1");
        $like = '%' . $escLike . '%';
        $stmt->bind_param('s', $like);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($r && !empty($r['slug'])) {
            return $r['slug'];
        }
    }

    // 3) Keyword token match (FIND_IN_SET — exact comma-separated keyword).
    $stmt = $conn->prepare("SELECT slug FROM qa_responses WHERE FIND_IN_SET(?, keywords) > 0 AND slug IS NOT NULL AND slug <> '' ORDER BY LENGTH(slug) ASC, slug ASC LIMIT 1");
    $stmt->bind_param('s', $term);
    $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($r && !empty($r['slug'])) {
        return $r['slug'];
    }

    // 4) Fast FULLTEXT keyword match (replaces full-table LIKE scan to avoid 504 timeouts).
    if (strlen($term) >= 4) {
        $queryWords = trim(str_replace('-', ' ', $term));
        if ($queryWords !== '') {
            $stmt = $conn->prepare("SELECT slug FROM qa_responses WHERE MATCH(keywords) AGAINST(? IN NATURAL LANGUAGE MODE) AND slug IS NOT NULL AND slug <> '' LIMIT 1");
            $stmt->bind_param('s', $queryWords);
            $stmt->execute();
            $r = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if ($r && !empty($r['slug'])) {
                return $r['slug'];
            }
        }
    }

    return null;
}

function render_404(mysqli $conn, ?string $term = null): void {
    http_response_code(404);
    $suggestions = [];
    if ($term !== null && strlen($term) >= 2) {
        // Find up to 6 plausible alternatives for a helpful "did you mean".
        $escLike = addcslashes($conn->real_escape_string($term), '%_');
        $stmt = $conn->prepare("SELECT slug, keywords FROM qa_responses WHERE (slug LIKE ? OR keywords LIKE ?) AND slug IS NOT NULL AND slug <> '' ORDER BY LENGTH(slug) ASC, slug ASC LIMIT 6");
        $like = '%' . $escLike . '%';
        $stmt->bind_param('ss', $like, $like);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc()) {
            if (!empty($r['slug'])) {
                $suggestions[] = $r;
            }
        }
        $stmt->close();
    }
    $isSearch = preg_match('/\s/u', (string)$term)
        || (!preg_match('/^[a-z0-9()]([a-z0-9()\-]{0,198}[a-z0-9()])?$/', (string)$term) && !empty($suggestions));
    $safeTerm = htmlspecialchars((string)$term, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Term Not Found | Chip Foundry Services Glossary</title>
    <?= cfs_robots('noindex, follow') ?>
    <?= cfs_head_common(false) ?>
    <style>
.g-search{display:flex;max-width:none;width:100%;margin-top:18px;background:#141414;border:2px solid #333;transition:border-color .15s}
.g-search:focus-within{border-color:var(--g)}
.g-search input{flex:1;min-width:0;border:0;outline:0;padding:0 16px;height:52px;font:500 16px var(--f);color:#f0f0f0;background:#141414}
.g-search input::placeholder{color:#8a8a8a}
.g-search button{border:0;background:var(--g);color:#000;width:54px;display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;transition:background .15s}
.g-search button:hover{background:var(--g2)}
.g-search button svg{width:18px;height:18px;display:block}
.suggest{list-style:none;padding:0;margin:8px 0 24px;display:flex;flex-wrap:wrap;gap:8px}
.suggest a{display:inline-block;padding:8px 14px;border:1px solid #2a2a2a;text-decoration:none;color:#f0f0f0;background:#141414;text-transform:capitalize}
.suggest a:hover{border-color:#76b900;color:#76b900}
body{background:#0a0a0a;color:#d6d6d6}
main p,.doc p{color:#d6d6d6}
main strong,.doc strong{color:#f2f2f2}
</style>
</head>
<body>
<?= cfs_header('glossary') ?>
<section class="page-hero"><div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= CFS_HOME ?>">Home</a><span aria-hidden="true">/</span><a href="<?= CFS_G ?>">Glossary</a><span aria-hidden="true">/</span><span>Search</span></nav>
    <div class="eyebrow">Glossary Search</div>
    <h1><?= $isSearch ? 'Search results for <span>&ldquo;' . $safeTerm . '&rdquo;</span>' : 'Term <span>not found</span>' ?></h1>
    <form method="get" action="<?= CFS_G ?>" role="search" class="g-search">
        <label class="sr" for="gq">Search the glossary</label>
        <input id="gq" type="text" name="term" value="<?= $safeTerm ?>" placeholder="Search the glossary…">
        <button type="submit" aria-label="Search"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></button>
    </form>
</div></section>
<main class="wrap narrow doc">
    <?php if ($isSearch): ?>
        <p><?= count($suggestions) ?> matching terms:</p>
    <?php elseif ($safeTerm !== ''): ?>
        <p>No glossary entry for <strong>&ldquo;<?= $safeTerm ?>&rdquo;</strong>. It may have been renamed or moved.</p>
    <?php else: ?>
        <p>The glossary term you&rsquo;re looking for doesn&rsquo;t exist or may have been moved.</p>
    <?php endif; ?>
    <?php if (!empty($suggestions)): ?>
        <?php if (!$isSearch): ?><p><strong>Did you mean:</strong></p><?php endif; ?>
        <ul class="suggest">
            <?php foreach ($suggestions as $s):
                $label = trim(explode(',', (string)$s['keywords'])[0]);
                $label = $label !== '' ? $label : $s['slug'];
            ?>
                <li><a href="<?= htmlspecialchars(CFS_G, ENT_QUOTES, 'UTF-8') ?>?term=<?= htmlspecialchars(cfs_encode_slug($s['slug']), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <p><a href="<?= CFS_G ?>">Browse the full glossary</a> &middot; <a href="<?= CFS_HOME ?>">Return to homepage</a></p>
</main>
<?= cfs_footer() ?>
</body>
</html>
<?php
}
