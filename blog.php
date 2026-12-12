<?php
require __DIR__ . '/db_app_config.php';

// Curated static fallback used only if the database is unreachable.
$staticFallbackPosts = [
    [
        'slug'        => 'what-is-euv-lithography',
        'title'       => 'What is EUV Lithography? Complete Guide',
        'category'    => 'Fab & Process',
        'excerpt'     => 'Learn how Extreme Ultraviolet (EUV) lithography works, why ASML is the only manufacturer, and how it enables 3nm and 2nm chips at TSMC, Intel, and Samsung.',
        'author_name' => 'Kun Liu',
        'created_at'  => '2026-12-03 10:00:00',
        'pinned'      => 0,
        'pin_order'   => 0,
        'custom_url'  => '/blog/what-is-euv-lithography.php',
    ],
    [
        'slug'        => 'how-to-train-llm',
        'title'       => 'How to Train an LLM: Step-by-Step Guide',
        'category'    => 'AI & Compute',
        'excerpt'     => 'Complete guide to training Large Language Models from scratch. Covers pre-training, fine-tuning, RLHF, data preparation, and infrastructure requirements.',
        'author_name' => 'Michael Qiao',
        'created_at'  => '2026-12-03 09:00:00',
        'pinned'      => 0,
        'pin_order'   => 0,
        'custom_url'  => '/blog/how-to-train-llm.php',
    ],
    [
        'slug'        => 'tsmc-vs-intel-vs-samsung',
        'title'       => 'TSMC vs Intel vs Samsung: Foundry Comparison',
        'category'    => 'Industry & Supply Chain',
        'excerpt'     => 'Compare the top 3 semiconductor foundries: TSMC, Intel, and Samsung. Process nodes, technology, customers, market share, and the 2nm transition.',
        'author_name' => 'Kun Liu',
        'created_at'  => '2026-12-02 10:00:00',
        'pinned'      => 0,
        'pin_order'   => 0,
        'custom_url'  => '/blog/tsmc-vs-intel-vs-samsung.php',
    ],
];

$catFilter = isset($_GET['cat']) ? trim((string)$_GET['cat']) : '';
$qFilter   = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
$page      = max(1, (int)($_GET['page'] ?? 1));
$perPage   = 24;
$totalPosts = 0;
$totalPages = 1;
$catCounts  = [];
$posts = [];
try {
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', APP_DB_HOST, APP_DB_NAME);
    $pdo = new PDO($dsn, APP_DB_USER, APP_DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    try {
        foreach ($pdo->query("SELECT category, COUNT(*) AS cnt FROM blog_posts WHERE approved = 1 GROUP BY category ORDER BY cnt DESC")->fetchAll(PDO::FETCH_ASSOC) as $cr) {
            $catCounts[(string)$cr['category']] = (int)$cr['cnt'];
        }
        $where = ['approved = 1'];
        $params = [];
        if ($catFilter !== '' && $catFilter !== 'All') {
            $where[] = 'category = ?';
            $params[] = $catFilter;
        }
        if ($qFilter !== '') {
            $where[] = '(title LIKE ? OR excerpt LIKE ?)';
            $like = '%' . $qFilter . '%';
            $params[] = $like;
            $params[] = $like;
        }
        $whereSql = implode(' AND ', $where);
        $cntSt = $pdo->prepare("SELECT COUNT(*) FROM blog_posts WHERE {$whereSql}");
        $cntSt->execute($params);
        $totalPosts = (int)$cntSt->fetchColumn();
        $totalPages = max(1, (int)ceil($totalPosts / $perPage));
        if ($page > $totalPages) $page = $totalPages;
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT slug, title, category, excerpt, author_name, created_at, pinned, pin_order, custom_url, featured_image FROM blog_posts WHERE {$whereSql} ORDER BY pinned DESC, pin_order ASC, created_at DESC, id DESC LIMIT {$perPage} OFFSET {$offset}";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $inner) {
        // Fallback if new columns have not yet been migrated.
        $stmt = $pdo->query('SELECT slug, title, category, excerpt, author_name, created_at FROM blog_posts WHERE approved = 1 ORDER BY created_at DESC, id DESC LIMIT 100');
        $posts = array_merge($stmt->fetchAll(PDO::FETCH_ASSOC), $staticFallbackPosts);
        $totalPosts = count($posts);
    }
    if (empty($posts) && $catFilter === '' && $qFilter === '') {
        $posts = $staticFallbackPosts;
        $totalPosts = count($posts);
    }
} catch (Throwable $e) {
    $posts = $staticFallbackPosts;
    $totalPosts = count($posts);
}
$allCount = array_sum($catCounts) ?: $totalPosts;
$activeCat = ($catFilter !== '' && $catFilter !== 'All') ? $catFilter : '';
$isIndexable = ($qFilter === '' && ($activeCat === '' || $page === 1));
if ($activeCat !== '' && $page === 1 && $qFilter === '') {
    $canonicalUrl = 'https://www.chipfoundryservices.com/blog.php?cat=' . rawurlencode($activeCat);
} else {
    $canonicalUrl = 'https://www.chipfoundryservices.com/blog.php' . ($page > 1 && $isIndexable ? ('?page=' . $page) : '');
}
$catDescriptions = [
    'Fab & Process'              => 'In-depth engineering articles on EUV lithography, wafer fabrication, deposition, etch, CMP, cleanrooms, and semiconductor yield.',
    'Chip Design & Architecture' => 'Technical guides on FinFET/GAA transistors, RTL, place-and-route, DRC/LVS, power delivery, clocking, and SoC architecture.',
    'Packaging & Interconnects'  => 'Deep dives into chiplets, UCIe, CoWoS, fan-out packaging, TSVs, hybrid bonding, SerDes, PCIe, CXL, and silicon photonics.',
    'Memory & Storage'           => 'Engineering notes on HBM3E/HBM4, SRAM, DRAM, NAND flash, SSD controllers, cache coherency, and compute-in-memory.',
    'AI & Compute'               => 'Practical guides on LLM training and inference, KV cache, quantization, Mixture-of-Experts, systolic arrays, and AI accelerators.',
    'Industry & Supply Chain'    => 'Analysis of semiconductor foundries, CHIPS Act policy, die cost economics, MPW shuttles, EDA ecosystems, and chip supply chains.',
];
$pageTitle = $activeCat !== ''
    ? htmlspecialchars($activeCat, ENT_QUOTES, 'UTF-8') . ' Articles | Engineering Blog | Chip Foundry Services'
    : 'Engineering Blog: Semiconductor &amp; AI Insights | Chip Foundry Services';
$pageDesc = $activeCat !== ''
    ? htmlspecialchars($catDescriptions[$activeCat] ?? ('Expert ' . $activeCat . ' engineering articles from Chip Foundry Services.'), ENT_QUOTES, 'UTF-8')
    : 'Expert articles on semiconductor manufacturing, chip design, foundries, LLM training and generative AI.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $pageTitle ?></title>
<meta name="description" content="<?= $pageDesc ?>">
<meta name="robots" content="<?= $isIndexable ? 'index, follow' : 'noindex, follow' ?>">
<link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Chip Foundry Services">
<meta property="og:title" content="<?= $pageTitle ?>">
<meta property="og:description" content="<?= $pageDesc ?>">
<meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:image" content="https://www.chipfoundryservices.com/og-image.png">
<meta name="google-adsense-account" content="ca-pub-9945226907839992">
<meta name="theme-color" content="#000000">
<link rel="icon" href="/assets/cfs-favicon.svg" type="image/svg+xml">
<link rel="icon" href="/assets/cfs-icon-32.png" sizes="32x32" type="image/png">
<link rel="apple-touch-icon" href="/assets/cfs-icon-180.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/cfs-v2.css?v=11">
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9945226907839992" crossorigin="anonymous"></script>
<style>
.blog-bar{display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;margin:0 0 22px;padding-bottom:14px;border-bottom:1px solid var(--l2)}
.blog-cats{display:flex;gap:8px;flex-wrap:wrap}
.blog-cat{display:inline-flex;align-items:center;gap:6px;padding:7px 13px;border:1px solid var(--l2);background:#141414;color:#d6d6d6;text-decoration:none;font-size:13.5px;font-weight:600}
.blog-cat:hover{border-color:var(--g);color:#fff}
.blog-cat.on{background:var(--g);border-color:var(--g);color:#000}
.blog-search{display:flex;align-items:stretch;background:#141414;border:1px solid var(--l2);width:300px;max-width:100%}
.blog-search:focus-within{border-color:var(--g)}
.blog-search input{flex:1;min-width:0;background:transparent;border:0;color:#f0f0f0;font:500 14px var(--f);padding:9px 14px;outline:none}
.blog-search button{flex:none;width:40px;border:0;background:var(--g);color:#000;cursor:pointer;display:grid;place-items:center}
.blog-search button svg{width:17px;height:17px}
.posts{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.post{display:flex;flex-direction:column;border:1px solid var(--l2);padding:20px 22px;text-decoration:none;color:#f0f0f0;background:#141414;position:relative}
.post:hover{border-color:var(--g)}
.post:hover h2{color:var(--g2)}
.post .post-meta{color:#9a9a9a;margin:0 0 12px}
.post h2{font-size:20px;line-height:1.25;margin:0 0 10px;letter-spacing:-.01em;border:0;padding:0;display:block}
.post p{color:#bbb;margin:0 0 18px;font-size:14.5px;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.post .go{margin-top:auto;display:inline-flex;align-items:center;gap:6px;font-weight:700;font-size:14px;color:var(--g)}
.blog-pager{display:flex;justify-content:center;align-items:center;gap:8px;flex-wrap:wrap;margin:30px 0 6px}
.blog-pager a,.blog-pager span{padding:8px 13px;border:1px solid var(--l2);background:#141414;color:#d6d6d6;text-decoration:none;font-size:14px;font-weight:600}
.blog-pager a:hover{border-color:var(--g);color:#fff}
.blog-pager .cur{background:var(--g);border-color:var(--g);color:#000}
@media (max-width:900px){.posts{grid-template-columns:repeat(2,1fr);gap:14px}}
@media (max-width:600px){.posts{grid-template-columns:1fr;gap:14px}.post{padding:18px}.blog-search{width:100%}}
</style>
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
<section class="page-hero"><div class="wrap">
  <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><?php if ($activeCat !== ''): ?><a href="/blog.php">Blog</a><span aria-hidden="true">/</span><span><?= htmlspecialchars($activeCat, ENT_QUOTES, 'UTF-8') ?></span><?php else: ?><span>Blog</span><?php endif; ?></nav>
  <div class="eyebrow">Technical Articles &amp; Engineering Notes</div>
  <?php if ($activeCat !== ''): ?>
  <h1><?= htmlspecialchars($activeCat, ENT_QUOTES, 'UTF-8') ?> <span>Articles</span></h1><p class="sub"><?= $pageDesc ?></p>
  <?php else: ?>
  <h1>Engineering <span>Blog</span></h1><p class="sub">In-depth articles on semiconductor manufacturing, chip design, foundries and generative AI.</p>
  <?php endif; ?>
  <a class="btn btn-g" href="/write-blog.php" style="margin-top:16px;display:inline-flex">Write a Post</a>
</div></section>
<main class="wrap doc">
<div class="blog-bar">
  <div class="blog-cats" role="navigation" aria-label="Blog categories">
    <a class="blog-cat<?= ($catFilter === '' || $catFilter === 'All') ? ' on' : '' ?>" href="/blog.php<?= $qFilter !== '' ? ('?q=' . rawurlencode($qFilter)) : '' ?>">All (<?= $allCount ?>)</a>
    <?php foreach ($catCounts as $cName => $cCnt): ?>
    <a class="blog-cat<?= $catFilter === $cName ? ' on' : '' ?>" href="/blog.php?cat=<?= rawurlencode($cName) ?><?= $qFilter !== '' ? ('&amp;q=' . rawurlencode($qFilter)) : '' ?>"><?= htmlspecialchars($cName, ENT_QUOTES, 'UTF-8') ?> (<?= $cCnt ?>)</a>
    <?php endforeach; ?>
  </div>
  <form class="blog-search" action="/blog.php" method="get" role="search">
    <?php if ($catFilter !== '' && $catFilter !== 'All'): ?><input type="hidden" name="cat" value="<?= htmlspecialchars($catFilter, ENT_QUOTES, 'UTF-8') ?>"><?php endif; ?>
    <input type="search" name="q" value="<?= htmlspecialchars($qFilter, ENT_QUOTES, 'UTF-8') ?>" placeholder="Search articles (e.g. EUV, CXL, DRC)…" aria-label="Search blog articles">
    <button type="submit" aria-label="Search blog"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg></button>
  </form>
</div>
<?php if (empty($posts)): ?>
<p style="color:#bbb;padding:28px;border:1px solid var(--l2);background:#141414">No articles matched your filter. <a href="/blog.php" style="color:var(--g)">View all articles →</a></p>
<?php else: ?>
<div class="posts">
<?php foreach ($posts as $p):
  $href = !empty($p['custom_url']) ? (string)$p['custom_url'] : ('/blog/' . rawurlencode((string)$p['slug']));
  $isPinned = !empty($p['pinned']);
?>
<a class="post" href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>"><div class="post-meta"><?php if ($isPinned): ?><span class="cat" style="background:rgba(118,185,0,.16);padding:1px 6px;border-radius:3px">Pinned</span><?php endif; ?><span class="cat"><?= htmlspecialchars((string)$p['category'], ENT_QUOTES, 'UTF-8') ?></span><span>By <?= htmlspecialchars((string)$p['author_name'], ENT_QUOTES, 'UTF-8') ?></span><span><?= htmlspecialchars(date('M j, Y', strtotime((string)$p['created_at'])), ENT_QUOTES, 'UTF-8') ?></span></div><h2><?= htmlspecialchars((string)$p['title'], ENT_QUOTES, 'UTF-8') ?></h2><p><?= htmlspecialchars((string)$p['excerpt'], ENT_QUOTES, 'UTF-8') ?></p><span class="go">Read article <svg class="arr" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h9M8.5 4.5 12 8l-3.5 3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"/></svg></span></a>
<?php endforeach; ?>
</div>
<?php endif; ?>
<?php if ($totalPages > 1):
  $baseQs = [];
  if ($catFilter !== '' && $catFilter !== 'All') $baseQs[] = 'cat=' . rawurlencode($catFilter);
  if ($qFilter !== '') $baseQs[] = 'q=' . rawurlencode($qFilter);
  $mkPageUrl = static function (int $pg) use ($baseQs): string {
      $qs = $baseQs;
      if ($pg > 1) $qs[] = 'page=' . $pg;
      return '/blog.php' . (empty($qs) ? '' : ('?' . implode('&amp;', $qs)));
  };
?>
<nav class="blog-pager" aria-label="Blog pagination">
  <?php if ($page > 1): ?><a href="<?= $mkPageUrl($page - 1) ?>">← Prev</a><?php endif; ?>
  <?php for ($pg = 1; $pg <= $totalPages; $pg++): ?>
    <?php if ($pg === $page): ?><span class="cur"><?= $pg ?></span><?php else: ?><a href="<?= $mkPageUrl($pg) ?>"><?= $pg ?></a><?php endif; ?>
  <?php endfor; ?>
  <?php if ($page < $totalPages): ?><a href="<?= $mkPageUrl($page + 1) ?>">Next →</a><?php endif; ?>
</nav>
<?php endif; ?>
<div class="ad-wrap"><!-- cfs-home-responsive blog --><ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-9945226907839992" data-ad-slot="9559415841" data-ad-format="auto" data-full-width-responsive="true"></ins><script>(adsbygoogle = window.adsbygoogle || []).push({});</script></div></main>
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
