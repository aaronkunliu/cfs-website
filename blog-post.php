<?php
require __DIR__ . '/db_app_config.php';

$slug = isset($_GET['slug']) ? preg_replace('/[^a-z0-9\-]/', '', (string)$_GET['slug']) : '';
$post = null;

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
$ogImage     = 'https://www.chipfoundryservices.com/og-image.png';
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
<meta name="google-adsense-account" content="ca-pub-9945226907839992">
<meta name="theme-color" content="#000000">
<link rel="icon" href="/assets/cfs-favicon.svg" type="image/svg+xml">
<link rel="icon" href="/assets/cfs-icon-32.png" sizes="32x32" type="image/png">
<link rel="apple-touch-icon" href="/assets/cfs-icon-180.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/cfs-v2.css?v=11">
<link rel="stylesheet" href="/assets/katex/katex.min.css?v=3">
<script defer src="/assets/katex/katex.min.js"></script>
<script defer src="/assets/katex/contrib/auto-render.min.js" onload="renderMathInElement(document.body, {delimiters: [{left: '$$', right: '$$', display: true}, {left: '$', right: '$', display: false}], throwOnError: false});"></script>
<style>
.blog-cover{margin:0 0 24px;border:1px solid #262626;background:#111;overflow:hidden}
.blog-cover img{display:block;width:100%;max-height:460px;object-fit:cover;height:auto}
.doc pre{background:#111;border:1px solid #262626;padding:14px 16px;overflow-x:auto;max-width:100%;font-size:13.5px;line-height:1.55;margin:18px 0}
.doc pre code{background:none;padding:0}
.doc blockquote{border-left:3px solid #76b900;background:#141414;margin:16px 0;padding:12px 18px;color:#d6d6d6}
.doc blockquote p{margin:0}
.blog-cta-box{margin:32px 0 0;padding:22px 24px;background:#141414;border:1px solid #2a2a2a;border-left:5px solid #76b900;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
.blog-cta-box h3{margin:0 0 4px;font-size:18px;color:#fff}
.blog-cta-box p{margin:0;color:#bbb;font-size:14.5px}
.blog-cta-actions{display:flex;gap:10px;flex-wrap:wrap}
@media(max-width:600px){.blog-cta-box{padding:18px 16px}.blog-cta-actions,.blog-cta-actions .btn{width:100%}}
</style>
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9945226907839992" crossorigin="anonymous"></script>
<?php if ($post): ?>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => (string)$post['title'],
    'description' => (string)$post['excerpt'],
    'image' => $ogImage,
    'author' => ['@type' => 'Person', 'name' => (string)$post['author_name']],
    'publisher' => [
        '@type' => 'Organization',
        'name' => 'Chip Foundry Services LLC',
        'url' => 'https://www.chipfoundryservices.com/',
        'logo' => ['@type' => 'ImageObject', 'url' => 'https://www.chipfoundryservices.com/static/cfs-logo.png'],
    ],
    'datePublished' => date('c', strtotime((string)$post['created_at'])),
    'mainEntityOfPage' => $canonical,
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
    $cleanHtml = strip_tags((string)$post['body'], $allowed);
    $cleanHtml = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $cleanHtml);
    $cleanHtml = preg_replace('/\b(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1=$2#$2', $cleanHtml);
    $cleanHtml = preg_replace('/<table\b([^>]*)>([\s\S]*?)<\/table>/i', '<div class="table-scroll"><table$1>$2</table></div>', $cleanHtml);
    echo $cleanHtml;
else:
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
endif;
?>
</article>
<aside class="blog-cta-box" aria-label="Interactive engineering tools">
  <div>
    <h3>Explore Interactive Semiconductor &amp; AI Tools</h3>
    <p>Test these concepts live in our 32 physics &amp; AI simulators or browse 29,774 technical glossary definitions.</p>
  </div>
  <div class="blog-cta-actions">
    <a class="btn btn-g" href="/simulators/">Explore 32 Simulators</a>
    <a class="btn btn-o" href="/glossary.php">Search Glossary</a>
  </div>
</aside>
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
