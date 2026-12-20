<?php
require __DIR__ . '/db_app_config.php';

$slug = isset($_GET['slug']) ? preg_replace('/[^a-z0-9\-]/', '', (string)$_GET['slug']) : '';
$post = null;
$relatedPosts = [];

if ($slug !== '') {
    try {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', APP_DB_HOST, APP_DB_NAME);
        $pdo = new PDO($dsn, APP_DB_USER, APP_DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $stmt = $pdo->prepare('SELECT * FROM blog_posts WHERE slug = ? AND approved = 1');
        $stmt->execute([$slug]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($post && !empty($post['custom_url'])) {
            header('Location: ' . (string)$post['custom_url'], true, 301);
            exit;
        }
        if ($post) {
            $relSt = $pdo->prepare('SELECT slug, title, category, excerpt, created_at, custom_url FROM blog_posts WHERE approved = 1 AND category = ? AND slug != ? ORDER BY created_at DESC, id DESC LIMIT 3');
            $relSt->execute([(string)$post['category'], $slug]);
            $relatedPosts = $relSt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (Throwable $e) {
        $post = null;
    }
}

if (!$post) {
    http_response_code(404);
}

$title       = $post ? htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') : 'Post Not Found';
$excerpt     = $post ? htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8') : 'This post could not be found.';
$category    = $post ? htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8') : '';
$author      = $post ? htmlspecialchars($post['author_name'], ENT_QUOTES, 'UTF-8') : '';
$dateStr     = $post ? htmlspecialchars(date('F Y', strtotime($post['created_at'])), ENT_QUOTES, 'UTF-8') : '';
$wordCount   = $post ? str_word_count(strip_tags((string)$post['body'])) : 0;
$readMin     = max(1, (int)round($wordCount / 200));
$canonical   = 'https://www.chipfoundryservices.com/blog/' . rawurlencode($slug);
$rawImg      = ($post && !empty($post['featured_image'])) ? trim((string)$post['featured_image']) : '';
if ($rawImg !== '' && preg_match('/^https?:\/\//i', $rawImg)) {
    $ogImage = $rawImg;
} elseif ($rawImg !== '' && $rawImg[0] === '/') {
    $ogImage = 'https://www.chipfoundryservices.com' . $rawImg;
} else {
    $ogImage = 'https://www.chipfoundryservices.com/og-image.png';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $title ?> | Chip Foundry Services</title>
<meta name="description" content="<?= $excerpt ?>">
<meta name="robots" content="<?= $post ? 'index, follow' : 'noindex, nofollow' ?>">
<link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:type" content="article">
<meta property="og:site_name" content="Chip Foundry Services">
<meta property="og:title" content="<?= $title ?> | Chip Foundry Services">
<meta property="og:description" content="<?= $excerpt ?>">
<meta property="og:url" content="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:image" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= $title ?> | Chip Foundry Services">
<meta name="twitter:description" content="<?= $excerpt ?>">
<meta name="twitter:image" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">
<meta name="google-adsense-account" content="ca-pub-9945226907839992">
<meta name="theme-color" content="#000000">
<link rel="icon" href="/assets/cfs-favicon.svg" type="image/svg+xml">
<link rel="icon" href="/assets/cfs-icon-32.png" sizes="32x32" type="image/png">
<link rel="apple-touch-icon" href="/assets/cfs-icon-180.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/cfs-v2.css?v=11">
<link rel="stylesheet" href="/assets/katex/katex.min.css?v=4">
<script defer src="/assets/katex/katex.min.js"></script>
<script defer src="/assets/katex/contrib/auto-render.min.js" onload="renderMathInElement(document.body, {delimiters: [{left: '$$', right: '$$', display: true}, {left: '$', right: '$', display: false}], throwOnError: false});"></script>
<style>
.blog-cover{margin:0 0 24px;border:1px solid #262626;background:#111;overflow:hidden}
.blog-cover img{display:block;width:100%;max-height:460px;object-fit:cover;height:auto}
.doc pre{background:#111;border:1px solid #262626;padding:14px 16px;overflow-x:auto;max-width:100%;font-size:13.5px;line-height:1.55;margin:18px 0}
.doc pre code{background:none;padding:0}
.doc blockquote{border-left:3px solid #76b900;background:#141414;margin:16px 0;padding:12px 18px;color:#d6d6d6}
.doc blockquote p{margin:0}
.blog-cta-box{margin:32px 0 0;padding:22px 24px;background:#141414;border:1px solid #2a2a2a;border-left:5px solid #76b900;display:flex;flex-direction:column;gap:16px}
.author-box{margin:30px 0 0;padding:18px 22px;background:#111;border:1px solid #242424;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
.author-box-info{max-width:780px}
.author-box-eyebrow{font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#76b900;margin-bottom:4px}
.author-box h3{margin:0 0 6px;font-size:17px;color:#fff}
.author-box p{margin:0;color:#bbb;font-size:14px;line-height:1.55}
.blog-cta-head{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
.blog-cta-box h3{margin:0 0 4px;font-size:18px;color:#fff}
.blog-cta-box p{margin:0;color:#bbb;font-size:14.5px}
.blog-cta-actions{display:flex;gap:10px;flex-wrap:wrap}
.sim-rec-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
.sim-rec-card{display:flex;flex-direction:column;justify-content:space-between;gap:8px;padding:14px 16px;background:#0b0b0b;border:1px solid #262626;text-decoration:none;transition:border-color .15s}
.sim-rec-card:hover{border-color:#76b900}
.sim-rec-card strong{color:#fff;font-size:15px;display:block}
.sim-rec-card span{color:#aaa;font-size:13px;line-height:1.45}
.sim-rec-card em{color:#76b900;font-style:normal;font-size:12.5px;font-weight:700}
.sim-inline-link{color:#8ce000;text-decoration:underline;text-decoration-style:dotted;text-underline-offset:3px}
.sim-inline-link:hover{color:#a8ff1a;text-decoration-style:solid}
.blog-toc{margin:0 0 26px;padding:16px 20px;background:#111;border:1px solid #262626;border-left:4px solid #76b900}
.blog-toc-title{font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#76b900;margin:0 0 10px}
.blog-toc ul{margin:0;padding-left:18px;columns:2;column-gap:24px}
.blog-toc li{margin:4px 0;font-size:14px;break-inside:avoid}
.blog-toc a{color:#d8d8d8;text-decoration:none}
.blog-toc a:hover{color:#76b900;text-decoration:underline}
.related-posts{margin:40px 0 0;padding-top:28px;border-top:1px solid #222}
.related-posts h2{margin:0 0 16px;font-size:22px;color:#fff}
.related-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.related-card{display:flex;flex-direction:column;justify-content:space-between;padding:18px;background:#111;border:1px solid #242424;text-decoration:none;transition:border-color .15s}
.related-card:hover{border-color:#76b900}
.related-cat{font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#76b900;margin-bottom:8px}
.related-card h3{margin:0 0 8px;font-size:16px;line-height:1.35;color:#fff}
.related-card p{margin:0 0 12px;font-size:13.5px;line-height:1.5;color:#aaa}
.related-more{font-size:13px;font-weight:700;color:#76b900}
@media(max-width:860px){.sim-rec-grid,.related-grid{grid-template-columns:1fr}.blog-toc ul{columns:1}}
@media(max-width:600px){.blog-cta-box{padding:18px 16px}.blog-cta-actions,.blog-cta-actions .btn{width:100%}}
</style>
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9945226907839992" crossorigin="anonymous"></script>
<?php if ($post):
$authorType = stripos((string)$post['author_name'], 'team') !== false ? 'Organization' : 'Person';
$dateMod = !empty($post['updated_at']) ? (string)$post['updated_at'] : (string)$post['created_at'];
?>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => (string)$post['title'],
    'description' => (string)$post['excerpt'],
    'image' => $ogImage,
    'articleSection' => (string)$post['category'],
    'wordCount' => $wordCount,
    'author' => ['@type' => $authorType, 'name' => (string)$post['author_name']],
    'publisher' => [
        '@type' => 'Organization',
        'name' => 'Chip Foundry Services LLC',
        'url' => 'https://www.chipfoundryservices.com/',
        'logo' => ['@type' => 'ImageObject', 'url' => 'https://www.chipfoundryservices.com/static/cfs-logo.png'],
    ],
    'datePublished' => date('c', strtotime((string)$post['created_at'])),
    'dateModified' => date('c', strtotime($dateMod)),
    'mainEntityOfPage' => $canonical,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://www.chipfoundryservices.com/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => 'https://www.chipfoundryservices.com/blog.php'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => (string)$post['category'], 'item' => 'https://www.chipfoundryservices.com/blog.php?cat=' . rawurlencode((string)$post['category'])],
        ['@type' => 'ListItem', 'position' => 4, 'name' => (string)$post['title'], 'item' => $canonical],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endif; ?>
</head>
<body class="">
<header class="hdr" id="hdr">
  <div class="wrap">
    <a class="brand" href="/" aria-label="Chip Foundry Services home"><img src="/assets/cfs-mark-dark.svg" alt="" width="34" height="34"><span>Chip Foundry <b>Services</b></span></a>
    <nav class="nav" id="nav" aria-label="Primary"><a href="/simulators/" data-nav="simulators">Simulators</a><a href="/device-demos/" data-nav="demos">Device Demos</a><a href="/glossary.php" data-nav="glossary">Glossary</a><a href="/directory/" data-nav="directory">Masterclass</a><a href="/blog.php" data-nav="blog" aria-current="page">Blog</a><a href="/about/" data-nav="about">About</a><a class="btn btn-g nav-cta-mobile" href="/request-assessment/">Request Assessment</a></nav>
    <a class="btn btn-g hdr-cta" href="/request-assessment/">Request Assessment</a>
    <button class="menu" id="menuBtn" aria-label="Open menu" aria-expanded="false" aria-controls="nav"><svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2"/></svg></button>
  </div>
</header>
<?php if ($post):
  $titleDisplay = strpos(trim($title), ' ') !== false
      ? preg_replace('/\s+(\S+)\s*$/', ' <span>$1</span>', trim($title), 1)
      : $title;
?>
<section class="page-hero"><div class="wrap">
  <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><a href="/blog.php">Blog</a><span aria-hidden="true">/</span><span><?= $category ?></span></nav>
  <div class="eyebrow"><?= $category ?></div>
  <h1><?= $titleDisplay ?></h1><p class="lead"><?= $excerpt ?></p>
  <div class="post-meta"><span class="cat"><?= $category ?></span><span>By <?= $author ?></span><span><?= $dateStr ?></span><span><?= $readMin ?> min read</span></div>
</div></section>
<main class="wrap narrow doc">
<article>
<?php
$bodyFormat = isset($post['body_format']) ? (string)$post['body_format'] : 'markdown';
if ($bodyFormat === 'html'):
    $allowed = '<h2><h3><h4><h5><p><ul><ol><li><blockquote><pre><code><strong><b><em><i><a><table><thead><tbody><tfoot><tr><th><td><figure><figcaption><img><hr><br><span><div><sup><sub>';
    $articleHtml = strip_tags((string)$post['body'], $allowed);
    $articleHtml = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $articleHtml);
    $articleHtml = preg_replace('/\b(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1=$2#$2', $articleHtml);
    $articleHtml = preg_replace('/<table\b([^>]*)>([\s\S]*?)<\/table>/i', '<div class="table-scroll"><table$1>$2</table></div>', $articleHtml);
else:
ob_start();
$blogInline = static function (string $t): string {
    $t = htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
    $codes = [];
    $t = preg_replace_callback('/`([^`\n]+)`/', static function ($m) use (&$codes) {
        $i = count($codes);
        $codes[] = '<code>' . $m[1] . '</code>';
        return "\x01C{$i}\x01";
    }, $t);
    $t = preg_replace_callback('/\[([^\]]+)\]\(((?:https?:\/\/|\/|#)[^)\s]+)\)/', static function ($m) {
        $url = htmlspecialchars(str_replace('&amp;', '&', $m[2]), ENT_QUOTES, 'UTF-8');
        $ext = preg_match('/^https?:\/\//i', $m[2]) ? ' target="_blank" rel="noopener noreferrer"' : '';
        return '<a href="' . $url . '"' . $ext . '>' . $m[1] . '</a>';
    }, $t);
    $t = preg_replace('/\*\*([\s\S]+?)\*\*/', '<strong>$1</strong>', $t);
    $t = preg_replace('/(^|[\s(\[\{\x{2014}-])\*([^\s*](?:[^*\n]*?[^\s*])?)\*(?=$|[\s.,;:!?\)\]\}\'"])/u', '$1<em>$2</em>', $t);
    if (!empty($codes)) {
        $t = preg_replace_callback('/\x01C(\d+)\x01/', static fn($m) => $codes[(int)$m[1]], $t);
    }
    return $t;
};

$lines = preg_split('/\r?\n/', trim((string)$post['body'])) ?: [];
$nLines = count($lines);
$para = [];
$listTag = null;
$flushPara = static function () use (&$para, $blogInline): void {
    if (!empty($para)) {
        echo '<p>' . implode('<br>', array_map($blogInline, $para)) . "</p>\n";
        $para = [];
    }
};
$closeList = static function () use (&$listTag): void {
    if ($listTag !== null) {
        echo "</{$listTag}>\n";
        $listTag = null;
    }
};
for ($i = 0; $i < $nLines; $i++) {
    $raw = $lines[$i];
    $tr = trim($raw);
    if ($tr === '') { $flushPara(); $closeList(); continue; }
    if (preg_match('/^(?:-{3,}|\*{3,}|_{3,})$/', preg_replace('/\s+/', '', $tr))) {
        $flushPara(); $closeList(); echo "<hr>\n"; continue;
    }
    if (preg_match('/^(#{1,4})\s+(.+?)\s*#*$/', $tr, $hm)) {
        $flushPara(); $closeList();
        $lv = min(4, max(2, strlen($hm[1])));
        echo "<h{$lv}>" . $blogInline(trim($hm[2])) . "</h{$lv}>\n";
        continue;
    }
    if (preg_match('/^>\s?(.*)$/', $tr, $bqm)) {
        $flushPara(); $closeList();
        $bq = [$bqm[1]];
        while ($i + 1 < $nLines && preg_match('/^>\s?(.*)$/', trim($lines[$i + 1]), $nbq)) {
            $bq[] = $nbq[1]; $i++;
        }
        echo '<blockquote><p>' . implode('<br>', array_map($blogInline, $bq)) . "</p></blockquote>\n";
        continue;
    }
    if (preg_match('/^\s*[-*+•]\s+(.+)$/u', $raw, $ulm)) {
        $flushPara();
        if ($listTag !== 'ul') { $closeList(); echo "<ul>\n"; $listTag = 'ul'; }
        echo '<li>' . $blogInline(trim($ulm[1])) . "</li>\n";
        continue;
    }
    if (preg_match('/^\s*\d+[.)]\s+(.+)$/', $raw, $olm)) {
        $flushPara();
        if ($listTag !== 'ol') { $closeList(); echo "<ol>\n"; $listTag = 'ol'; }
        echo '<li>' . $blogInline(trim($olm[1])) . "</li>\n";
        continue;
    }
    $closeList();
    $para[] = $tr;
}
$flushPara();
$closeList();
$articleHtml = ob_get_clean() ?: '';
endif;

// Auto-generate semantic heading IDs and a Table of Contents for long articles (>= 3 h2s).
$tocItems = [];
$usedIds = [];
$articleHtml = preg_replace_callback('/<(h[23])([^>]*)>([\s\S]*?)<\/\1>/i', static function ($m) use (&$tocItems, &$usedIds) {
    $tag = strtolower($m[1]);
    $attrs = $m[2];
    $inner = $m[3];
    $plain = trim(html_entity_decode(strip_tags($inner), ENT_QUOTES, 'UTF-8'));
    if (preg_match('/\bid\s*=\s*["\']([^"\']+)["\']/i', $attrs, $idm)) {
        $id = $idm[1];
    } else {
        $base = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($plain)), '-');
        if ($base === '') $base = 'section';
        $id = $base;
        $n = 2;
        while (isset($usedIds[$id])) { $id = $base . '-' . $n++; }
        $attrs .= ' id="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '"';
    }
    $usedIds[$id] = true;
    if ($tag === 'h2' && $plain !== '') {
        $tocItems[] = ['id' => $id, 'title' => $plain];
    }
    return "<{$tag}{$attrs}>{$inner}</{$tag}>";
}, $articleHtml) ?? $articleHtml;

if (count($tocItems) >= 3) {
    $tocHtml = '<nav class="blog-toc" aria-label="Table of contents"><div class="blog-toc-title">In This Article</div><ul>';
    foreach ($tocItems as $item) {
        $tocHtml .= '<li><a href="#' . htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') . '</a></li>';
    }
    $tocHtml .= '</ul></nav>' . "\n";
    $articleHtml = $tocHtml . $articleHtml;
}

// Contextual auto-linking from blog keywords to the 32 interactive simulators.
$simCatalog = [
    ['/lithography', 'EUV Lithography Simulator', 'Explore NA, wavelength, k1 resolution & DOF trade-offs.', '/\b(EUV lithography|lithography|photoresist|immersion lithography|ArFi)\b/i'],
    ['/deposition', 'Thin-Film Deposition Simulator', 'Simulate ALD, CVD, PVD step coverage and conformality.', '/\b(atomic layer deposition|chemical vapor deposition|deposition|ALD|CVD|PVD)\b/'],
    ['/cmp', 'CMP Planarization Simulator', 'Model dishing, erosion, and slurry polishing uniformity.', '/\b(chemical mechanical planarization|CMP)\b/'],
    ['/yield', 'Wafer Yield & Defect Simulator', 'Calculate Poisson, Murphy & negative binomial die yield.', '/\b(defect density|wafer yield|die yield)\b/i'],
    ['/electromigration', 'Electromigration Lifetime Simulator', 'Predict interconnect MTTF with Black’s equation.', '/\b(electromigration)\b/i'],
    ['/transistor', 'MOSFET / FinFET / GAA Simulator', 'Sweep gate length, Vth, and subthreshold swing.', '/\b(FinFET|GAAFET|gate-all-around|MOSFET)\b/'],
    ['/pdn', 'Power Delivery Network (PDN) Simulator', 'Analyze IR drop, decoupling capacitance, and impedance.', '/\b(power delivery network|PDN|IR drop|backside power)\b/i'],
    ['/thermal', '3D Chip Thermal Simulator', 'Visualize die hotspots, TIM resistance, and heat flux.', '/\b(thermal interface material|hotspot|thermal resistance|self-heating)\b/i'],
    ['/cooling', 'Datacenter Cooling Simulator', 'Compare air, direct-to-chip liquid, and immersion cooling.', '/\b(immersion cooling|liquid cooling|datacenter cooling)\b/i'],
    ['/reliability', 'Silicon Reliability & Aging Simulator', 'Explore BTI, HCI, and TDDB wearout mechanisms.', '/\b(NBTI|TDDB|hot carrier injection|wearout)\b/i'],
    ['/placeroute', 'Place & Route Congestion Simulator', 'Inspect wirelength, congestion, and timing closure.', '/\b(place and route|place-and-route|physical design|standard cell)\b/i'],
    ['/clocktree', 'Clock Tree Synthesis (CTS) Simulator', 'Balance clock skew, jitter, and buffer power.', '/\b(clock tree|clock skew|clock domain crossing|CTS)\b/i'],
    ['/noc', 'Network-on-Chip (NoC) Simulator', 'Simulate mesh/torus latency, bandwidth, and deadlock.', '/\b(network-on-chip|NoC)\b/'],
    ['/chiplet', 'Chiplet & UCIe Partitioning Simulator', 'Compare monolithic vs multi-die cost, yield & UCIe.', '/\b(UCIe|chiplet|chiplets|die-to-die)\b/i'],
    ['/warpage', 'CoWoS & 2.5D Warpage Simulator', 'Model CTE mismatch, interposer bow, and underfill.', '/\b(CoWoS|warpage|silicon interposer|underfill|hybrid bonding)\b/i'],
    ['/serdes', 'High-Speed SerDes Eye Simulator', 'Inspect PAM4/NRZ eye diagrams, ISI, and equalization.', '/\b(SerDes|PAM4|PCIe|PCI Express|CXL)\b/'],
    ['/photonics', 'Silicon Photonics Link Simulator', 'Model waveguide loss, modulators, and optical reach.', '/\b(silicon photonics|co-packaged optics|optical interconnect)\b/i'],
    ['/interconnect', 'RC Interconnect Delay Simulator', 'Analyze copper resistance, capacitance, and repeaters.', '/\b(interconnects|RC delay|copper interconnect)\b/i'],
    ['/hbm', 'HBM3E / HBM4 Bandwidth Simulator', 'Calculate stacked DRAM bandwidth, TSVs, and power.', '/\b(HBM|HBM3E|HBM4|high-bandwidth memory)\b/i'],
    ['/sram', '6T SRAM Bitcell & Cache Simulator', 'Explore SNM, read/write margins, and leakage.', '/\b(SRAM|6T bitcell)\b/'],
    ['/cache', 'Cache Coherency & Hierarchy Simulator', 'Trace MESI states, hit rates, and miss penalties.', '/\b(cache coherency|MESI|L1 cache|L2 cache|L3 cache)\b/i'],
    ['/kvcache', 'LLM KV Cache Memory Simulator', 'Size KV cache VRAM for context length, GQA, and batch.', '/\b(KV cache|KV-cache)\b/i'],
    ['/flashattention', 'FlashAttention Tiling Simulator', 'Visualize SRAM tiling vs HBM I/O reduction.', '/\b(FlashAttention)\b/'],
    ['/moe', 'Mixture-of-Experts (MoE) Simulator', 'Model expert routing, all-to-all traffic, and FLOPs.', '/\b(Mixture of Experts|Mixture-of-Experts|MoE)\b/'],
    ['/quantization', 'LLM Quantization Simulator', 'Compare FP16, FP8, INT8, and INT4 accuracy & footprint.', '/\b(quantization|INT4|FP8)\b/i'],
    ['/specdec', 'Speculative Decoding Simulator', 'Measure draft-target speedup and acceptance rate.', '/\b(speculative decoding)\b/i'],
    ['/systolic', 'Systolic Array Matrix Simulator', 'Step through weight-stationary & output-stationary dataflow.', '/\b(systolic array|tensor core)\b/i'],
    ['/training', 'LLM Cluster Training Simulator', 'Estimate GPU cluster MFU, memory, and step time.', '/\b(LLM training|pre-training|RLHF)\b/i'],
    ['/infer', 'LLM Inference Latency Simulator', 'Analyze TTFT, TPOT, and roofline arithmetic intensity.', '/\b(LLM inference|time to first token|TTFT|TPOT)\b/i'],
    ['/parallelism', 'Distributed Parallelism Simulator', 'Balance DP, TP, PP, and ZeRO communication overhead.', '/\b(tensor parallelism|pipeline parallelism|data parallelism)\b/i'],
    ['/power', 'Dynamic & Leakage Power Simulator', 'Sweep CV²f switching power vs subthreshold leakage.', '/\b(dynamic power|leakage power|DVFS)\b/i'],
    ['/simulate', 'Semiconductor Physics Sandbox', 'Interactive fab, device, and AI chip parameter workbench.', '/\b(tape-out|tapeout|PDK|process design kit)\b/i'],
];

$matchedSims = [];
$usedSimRoutes = [];
$articleHtml = preg_replace_callback('/<(p|li)\b([^>]*)>([\s\S]*?)<\/\1>/i', static function ($bm) use ($simCatalog, &$matchedSims, &$usedSimRoutes) {
    if (count($usedSimRoutes) >= 4) return $bm[0];
    $tag = $bm[1];
    $attrs = $bm[2];
    $inner = $bm[3];
    // Protect existing <a>, <code>, <pre>, and KaTeX $...$ spans before keyword matching.
    $protected = [];
    $safe = preg_replace_callback('/<a\b[\s\S]*?<\/a>|<code\b[\s\S]*?<\/code>|<pre\b[\s\S]*?<\/pre>|\$\$[\s\S]*?\$\$|\$[^$\n]+\$/i', static function ($pm) use (&$protected) {
        $k = "\x02P" . count($protected) . "\x02";
        $protected[$k] = $pm[0];
        return $k;
    }, $inner);
    $parts = preg_split('/(<[^>]+>|\x02P\d+\x02)/', $safe, -1, PREG_SPLIT_DELIM_CAPTURE);
    if ($parts === false) return $bm[0];
    foreach ($parts as $idx => $part) {
        if ($part === '' || $part[0] === '<' || strpos($part, "\x02P") === 0) continue;
        foreach ($simCatalog as $sim) {
            if (count($usedSimRoutes) >= 4) break;
            [$route, $name, $desc, $pat] = $sim;
            if (isset($usedSimRoutes[$route])) continue;
            if (preg_match($pat, $part)) {
                $parts[$idx] = preg_replace_callback($pat, static function ($km) use ($route, $name) {
                    return '<a class="sim-inline-link" href="' . $route . '" title="Try interactive ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '">' . $km[0] . '</a>';
                }, $part, 1);
                $usedSimRoutes[$route] = true;
                $matchedSims[] = ['route' => $route, 'name' => $name, 'desc' => $desc];
                $part = $parts[$idx];
            }
        }
    }
    $rebuilt = implode('', $parts);
    if (!empty($protected)) {
        $rebuilt = strtr($rebuilt, $protected);
    }
    return "<{$tag}{$attrs}>{$rebuilt}</{$tag}>";
}, $articleHtml) ?? $articleHtml;

// Fallback simulator recommendations by category so every article shows 3 relevant simulators.
$catFallbacks = [
    'Fab & Process'              => ['/lithography', '/deposition', '/yield'],
    'Chip Design & Architecture' => ['/transistor', '/placeroute', '/pdn'],
    'Packaging & Interconnects'  => ['/chiplet', '/warpage', '/serdes'],
    'Memory & Storage'           => ['/hbm', '/sram', '/cache'],
    'AI & Compute'               => ['/infer', '/kvcache', '/flashattention'],
    'Industry & Supply Chain'    => ['/yield', '/chiplet', '/lithography'],
];
$simByRoute = [];
foreach ($simCatalog as $s) {
    $simByRoute[$s[0]] = ['route' => $s[0], 'name' => $s[1], 'desc' => $s[2]];
}
$recSims = array_slice($matchedSims, 0, 3);
if (count($recSims) < 3) {
    $fbRoutes = $catFallbacks[(string)$post['category']] ?? ['/lithography', '/chiplet', '/infer'];
    foreach ($fbRoutes as $r) {
        if (count($recSims) >= 3) break;
        $already = false;
        foreach ($recSims as $rs) { if ($rs['route'] === $r) { $already = true; break; } }
        if (!$already && isset($simByRoute[$r])) {
            $recSims[] = $simByRoute[$r];
        }
    }
}

echo $articleHtml;
?>
</article>
<?php
$authorBioMap = [
    'Kun Liu'      => 'Semiconductor manufacturing and process integration engineer focusing on EUV lithography, wafer fabrication, foundry economics, and yield modeling.',
    'Michael Qiao' => 'AI hardware and systems architect covering LLM cluster training, inference optimization, memory hierarchy, and accelerator microarchitecture.',
];
$authorBio = $authorBioMap[(string)$post['author_name']] ?? 'Semiconductor process, chip design, and AI systems engineering editorial team at Chip Foundry Services LLC. Articles are technically reviewed for physical and architectural accuracy prior to publication.';
?>
<aside class="author-box" aria-label="About the author">
  <div class="author-box-info">
    <div class="author-box-eyebrow">Author &amp; Technical Review</div>
    <h3><?= $author ?></h3>
    <p><?= htmlspecialchars($authorBio, ENT_QUOTES, 'UTF-8') ?></p>
  </div>
  <a class="btn btn-o" href="/about/">Editorial Standards</a>
</aside>
<aside class="blog-cta-box" aria-label="Interactive engineering tools">
  <div class="blog-cta-head">
    <div>
      <h3>Interactive Simulators Related to This Topic</h3>
      <p>Test these engineering trade-offs live in our browser-based physics &amp; AI chip simulators.</p>
    </div>
    <div class="blog-cta-actions">
      <a class="btn btn-g" href="/simulators/">All 32 Simulators</a>
      <a class="btn btn-o" href="/glossary.php">Search Glossary</a>
    </div>
  </div>
  <div class="sim-rec-grid">
    <?php foreach ($recSims as $rs): ?>
    <a class="sim-rec-card" href="<?= htmlspecialchars($rs['route'], ENT_QUOTES, 'UTF-8') ?>">
      <div><strong><?= htmlspecialchars($rs['name'], ENT_QUOTES, 'UTF-8') ?></strong><span><?= htmlspecialchars($rs['desc'], ENT_QUOTES, 'UTF-8') ?></span></div>
      <em>Launch Simulator &rarr;</em>
    </a>
    <?php endforeach; ?>
  </div>
</aside>
<?php if (!empty($relatedPosts)): ?>
<section class="related-posts" aria-label="Related articles">
  <h2>Related Articles in <?= $category ?></h2>
  <div class="related-grid">
    <?php foreach ($relatedPosts as $rp):
      $rpUrl = !empty($rp['custom_url']) ? (string)$rp['custom_url'] : ('/blog/' . rawurlencode((string)$rp['slug']));
      $rpExcerpt = mb_strimwidth((string)$rp['excerpt'], 0, 120, '...', 'UTF-8');
    ?>
    <a class="related-card" href="<?= htmlspecialchars($rpUrl, ENT_QUOTES, 'UTF-8') ?>">
      <div>
        <div class="related-cat"><?= htmlspecialchars((string)$rp['category'], ENT_QUOTES, 'UTF-8') ?></div>
        <h3><?= htmlspecialchars((string)$rp['title'], ENT_QUOTES, 'UTF-8') ?></h3>
        <p><?= htmlspecialchars($rpExcerpt, ENT_QUOTES, 'UTF-8') ?></p>
      </div>
      <span class="related-more">Read article &rarr;</span>
    </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
<div class="ad-wrap"><!-- cfs-blogpost-responsive --><ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-9945226907839992" data-ad-slot="9559415841" data-ad-format="auto" data-full-width-responsive="true"></ins><script>(adsbygoogle = window.adsbygoogle || []).push({});</script></div>
</main>
<?php else: ?>
<section class="page-hero"><div class="wrap">
  <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><a href="/blog.php">Blog</a><span aria-hidden="true">/</span><span>Not Found</span></nav>
  <div class="eyebrow">Engineering Blog</div>
  <h1>Post <span>Not Found</span></h1><p class="lead">This post doesn't exist or was removed.</p>
</div></section>
<main class="wrap narrow doc"><p><a class="btn btn-g" href="/blog.php">Back to Blog</a></p></main>
<?php endif; ?>
<footer class="ftr">
  <div class="wrap">
    <div class="ftr-top">
      <div class="about"><a class="brand" href="/" aria-label="Chip Foundry Services home"><img src="/assets/cfs-mark-dark.svg" alt="" width="34" height="34"><span>Chip Foundry <b>Services</b></span></a>
        <p>Free simulators, demos and lessons for AI chip design and semiconductor engineering.</p></div>
      <div><h4>Platform</h4><ul>
        <li><a href="/simulators/">Live simulators</a></li><li><a href="/device-demos/">Device demos</a></li>
        <li><a href="/#stack">AI chip stack</a></li><li><a href="/directory/">Masterclass</a></li></ul></div>
      <div><h4>Learn</h4><ul>
        <li><a href="/glossary.php">Semiconductor glossary</a></li><li><a href="/blog.php">Engineering blog</a></li>
        </ul></div>
      <div><h4>Company</h4><ul>
        <li><a href="/about/">About us</a></li><li><a href="/contact/">Contact</a></li>
        <li><a href="/request-assessment/">Request an assessment</a></li></ul></div>
      <div><h4>Privacy &amp; Legal</h4><ul>
        <li><a href="/privacy/">Privacy Policy</a></li>
        <li><button type="button" class="linkbtn" data-privacy-settings>Privacy &amp; cookie settings</button></li>
        <li><a href="/privacy/#cookies">Cookie policy</a></li>
        <li><a href="/privacy/#us-states">Your privacy choices</a></li>
        <li><a href="/terms/">Terms of Use</a></li></ul></div>
    </div>
    <div class="ftr-bot">
      <div>&copy; 2026 Chip Foundry Services LLC. All rights reserved.</div>
      <nav aria-label="Legal"><a href="/privacy/">Privacy</a><a href="/terms/">Terms</a><button type="button" class="linkbtn" data-privacy-settings>Cookie settings</button><a href="/contact/">Contact</a></nav>
    </div>
  </div>
</footer>
<script src="/assets/cfs-v2.js?v=4" defer></script>
</body>
</html>
