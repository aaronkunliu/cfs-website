<?php
require __DIR__ . '/db_app_config.php';
$userPosts = [];
try {
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', APP_DB_HOST, APP_DB_NAME);
    $pdo = new PDO($dsn, APP_DB_USER, APP_DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->query('SELECT slug, title, category, excerpt, author_name, created_at FROM blog_posts WHERE approved = 1 ORDER BY created_at DESC LIMIT 60');
    $userPosts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $userPosts = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Engineering Blog: Semiconductor &amp; AI Insights | Chip Foundry Services</title>
<meta name="description" content="Expert articles on semiconductor manufacturing, chip design, foundries, LLM training and generative AI.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="https://www.chipfoundryservices.com/blog.php">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Chip Foundry Services">
<meta property="og:title" content="Engineering Blog: Semiconductor &amp; AI Insights | Chip Foundry Services">
<meta property="og:description" content="Expert articles on semiconductor manufacturing, chip design, foundries, LLM training and generative AI.">
<meta property="og:url" content="https://www.chipfoundryservices.com/blog.php">
<meta property="og:image" content="https://www.chipfoundryservices.com/og-image.png">
<meta name="google-adsense-account" content="ca-pub-9945226907839992">
<meta name="theme-color" content="#000000">
<link rel="icon" href="/assets/cfs-favicon.svg" type="image/svg+xml">
<link rel="icon" href="/assets/cfs-icon-32.png" sizes="32x32" type="image/png">
<link rel="apple-touch-icon" href="/assets/cfs-icon-180.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/cfs-v2.css?v=7">
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9945226907839992" crossorigin="anonymous"></script>
<style>
.posts{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.post{display:flex;flex-direction:column;border:1px solid var(--l2);padding:26px;text-decoration:none;color:#f0f0f0;background:#141414;position:relative}
.post:hover{border-color:var(--g)}
.post .post-meta{color:#9a9a9a;margin:0 0 12px}
.post h2{font-size:22px;line-height:1.25;margin:0 0 10px;letter-spacing:-.01em;border:0;padding:0;display:block}
.post p{color:#bbb;margin:0 0 18px;font-size:15px}
.post .go{margin-top:auto;display:inline-flex;align-items:center;gap:6px;font-weight:700;font-size:14px}
@media (max-width:900px){.posts{grid-template-columns:1fr}}
</style>
</head>
<body class="">
<header class="hdr" id="hdr">
  <div class="wrap">
    <a class="brand" href="/" aria-label="Chip Foundry Services home"><img src="/assets/cfs-mark-dark.svg" alt="" width="34" height="34"><span>Chip Foundry <b>Services</b></span></a>
    <nav class="nav" id="nav" aria-label="Primary"><a href="/#simulators" data-nav="simulators">Simulators</a><a href="/#demos" data-nav="demos">Device Demos</a><a href="/glossary.php" data-nav="glossary">Glossary</a><a href="/directory/" data-nav="directory">Masterclass</a><a href="/blog.php" data-nav="blog" aria-current="page">Blog</a><a href="/about/" data-nav="about">About</a></nav>
    <a class="btn btn-g hdr-cta" href="/request-assessment/#request">Request Assessment</a>
    <button class="menu" id="menuBtn" aria-label="Open menu" aria-expanded="false" aria-controls="nav"><svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2"/></svg></button>
  </div>
</header>
<section class="page-hero"><div class="wrap">
  <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span>Blog</span></nav>
  <h1>Engineering Blog</h1><p class="sub">In-depth articles on semiconductor manufacturing, chip design, foundries and generative AI.</p>
  <a class="btn btn-g" href="/write-blog.php" style="margin-top:16px;display:inline-flex">Write a Post</a>
</div></section>
<main class="wrap doc"><div class="posts"><a class="post" href="/blog/what-is-euv-lithography.php"><div class="post-meta"><span class="cat">Semiconductor</span><span>Updated December 2026</span><span>8 min read</span></div><h2>What is EUV Lithography? Complete Guide</h2><p>Learn how Extreme Ultraviolet (EUV) lithography works, why ASML is the only manufacturer, and how it enables 3nm and 2nm chips at TSMC, Intel, and Samsung.</p><span class="go">Read article <svg class="arr" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h9M8.5 4.5 12 8l-3.5 3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"/></svg></span></a><a class="post" href="/blog/how-to-train-llm.php"><div class="post-meta"><span class="cat">Generative AI</span><span>Updated December 2026</span><span>12 min read</span></div><h2>How to Train an LLM: Step-by-Step Guide</h2><p>Complete guide to training Large Language Models from scratch. Covers pre-training, fine-tuning, RLHF, data preparation, and infrastructure requirements.</p><span class="go">Read article <svg class="arr" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h9M8.5 4.5 12 8l-3.5 3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"/></svg></span></a><a class="post" href="/blog/tsmc-vs-intel-vs-samsung.php"><div class="post-meta"><span class="cat">Semiconductor</span><span>Updated December 2026</span><span>10 min read</span></div><h2>TSMC vs Intel vs Samsung: Foundry Comparison</h2><p>Compare the top 3 semiconductor foundries: TSMC, Intel, and Samsung. Process nodes, technology, customers, market share, and the 2nm transition.</p><span class="go">Read article <svg class="arr" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h9M8.5 4.5 12 8l-3.5 3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"/></svg></span></a>
<?php foreach ($userPosts as $p): ?>
<a class="post" href="/blog-post.php?slug=<?= rawurlencode($p['slug']) ?>"><div class="post-meta"><span class="cat"><?= htmlspecialchars($p['category'], ENT_QUOTES, 'UTF-8') ?></span><span>By <?= htmlspecialchars($p['author_name'], ENT_QUOTES, 'UTF-8') ?></span><span><?= htmlspecialchars(date('M Y', strtotime($p['created_at'])), ENT_QUOTES, 'UTF-8') ?></span></div><h2><?= htmlspecialchars($p['title'], ENT_QUOTES, 'UTF-8') ?></h2><p><?= htmlspecialchars($p['excerpt'], ENT_QUOTES, 'UTF-8') ?></p><span class="go">Read article <svg class="arr" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h9M8.5 4.5 12 8l-3.5 3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"/></svg></span></a>
<?php endforeach; ?>
</div>
<div class="ad-wrap"><!-- cfs-home-responsive blog --><ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-9945226907839992" data-ad-slot="9559415841" data-ad-format="auto" data-full-width-responsive="true"></ins><script>(adsbygoogle = window.adsbygoogle || []).push({});</script></div></main>
<footer class="ftr">
  <div class="wrap">
    <div class="ftr-top">
      <div class="about"><a class="brand" href="/" aria-label="Chip Foundry Services home"><img src="/assets/cfs-mark-dark.svg" alt="" width="34" height="34"><span>Chip Foundry <b>Services</b></span></a>
        <p>Free simulators, demos and lessons for AI chip design and semiconductor engineering.</p></div>
      <div><h4>Platform</h4><ul>
        <li><a href="/#simulators">Live simulators</a></li><li><a href="/#demos">Device demos</a></li>
        <li><a href="/#stack">AI chip stack</a></li><li><a href="/directory/">Course &amp; tool directory</a></li></ul></div>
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
<script src="/assets/cfs-v2.js?v=3" defer></script>
</body>
</html>
