<?php
// Dynamic canonical sitemap generator for chipfoundryservices.com
// Lists ONLY canonical, HTTP-200, indexable non-glossary pages.
// Glossary terms live in /glossary-sitemap.xml.
header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');
header('X-Robots-Tag: noindex');

require_once __DIR__ . '/db_app_config.php';
require_once __DIR__ . '/inc/content_policy.php';

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

$seen = [];
$emit = function(string $path, string $priority = '0.7', string $changefreq = 'monthly') use (&$seen): void {
    $url = 'https://www.chipfoundryservices.com' . $path;
    if (isset($seen[$url])) return;
    $seen[$url] = true;
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($url, ENT_XML1, 'UTF-8') . "</loc>\n";
    echo "    <priority>" . $priority . "</priority>\n";
    echo "    <changefreq>" . $changefreq . "</changefreq>\n";
    echo "  </url>\n";
};

// 1. Core site pages
$corePages = [
    ['/', '1.0', 'daily'],
    ['/simulators/', '0.9', 'weekly'],
    ['/device-demos/', '0.9', 'weekly'],
    ['/glossary.php', '0.8', 'weekly'],
    ['/blog.php', '0.8', 'weekly'],
    ['/blog.php?cat=Chip%20Design%20%26%20Architecture', '0.7', 'weekly'],
    ['/blog.php?cat=Fab%20%26%20Process', '0.7', 'weekly'],
    ['/blog.php?cat=Industry%20%26%20Supply%20Chain', '0.7', 'weekly'],
    ['/blog.php?cat=Packaging%20%26%20Interconnects', '0.7', 'weekly'],
    ['/blog.php?cat=AI%20%26%20Compute', '0.7', 'weekly'],
    ['/blog.php?cat=Memory%20%26%20Storage', '0.7', 'weekly'],
    ['/blog/what-is-euv-lithography.php', '0.8', 'monthly'],
    ['/blog/how-to-train-llm.php', '0.8', 'monthly'],
    ['/blog/tsmc-vs-intel-vs-samsung.php', '0.8', 'monthly'],
    ['/directory/', '0.8', 'weekly'],
    ['/request-assessment/', '0.7', 'monthly'],
    ['/welcome/', '0.6', 'monthly'],
    ['/dpw/', '0.8', 'monthly'],
    ['/die-economics/', '0.8', 'monthly'],
    ['/about/', '0.6', 'monthly'],
    ['/contact/', '0.6', 'monthly'],
    ['/privacy/', '0.4', 'yearly'],
    ['/terms/', '0.4', 'yearly'],
];
foreach ($corePages as $p) {
    $emit($p[0], $p[1], $p[2]);
}

// 2. All 32 interactive semiconductor & AI chip simulators (clean canonical URLs)
$simulators = [
    '/simulate', '/deposition', '/infer', '/lithography', '/transistor',
    '/yield', '/sram', '/systolic', '/hbm', '/kvcache', '/training',
    '/power', '/parallelism', '/reliability', '/placeroute', '/pdn',
    '/quantization', '/flashattention', '/moe', '/electromigration',
    '/clocktree', '/noc', '/warpage', '/photonics', '/cooling',
    '/specdec', '/chiplet', '/serdes', '/cache', '/thermal',
    '/interconnect', '/cmp',
];
foreach ($simulators as $s) {
    $emit($s, '0.9', 'monthly');
}

// 3. Interactive device & GPU demos (/gpu-demo/*.html)
foreach (glob(__DIR__ . '/gpu-demo/*.html') ?: [] as $demoFile) {
    $bn = basename($demoFile);
    $path = ($bn === 'index.html') ? '/gpu-demo/' : '/gpu-demo/' . $bn;
    $emit($path, '0.7', 'monthly');
}

// 4. Unique curated markdown pages under /topics/{slug} that do NOT overlap qa_responses
$dbSlugs = [];
try {
    $pdo = new PDO('mysql:host=' . APP_DB_HOST . ';dbname=' . APP_DB_NAME . ';charset=utf8mb4', APP_DB_USER, APP_DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $mdSlugs = [];
    foreach (glob(__DIR__ . '/topics/*.md') ?: [] as $topicFile) {
        $slug = basename($topicFile, '.md');
        if (preg_match('/^[a-z0-9][a-z0-9-]{1,100}$/', $slug)) {
            $mdSlugs[] = $slug;
        }
    }
    if (!empty($mdSlugs)) {
        $ph = implode(',', array_fill(0, count($mdSlugs), '?'));
        $st = $pdo->prepare("SELECT slug FROM qa_responses WHERE slug IN ($ph)");
        $st->execute($mdSlugs);
        while ($r = $st->fetch(PDO::FETCH_ASSOC)) {
            $dbSlugs[$r['slug']] = true;
        }
    }
    foreach ($mdSlugs as $slug) {
        if (isset($dbSlugs[$slug])) continue; // 301s to /glossary.php?term=$slug
        if (cfs_is_offtopic_topic_slug($slug)) continue;
        $emit('/topics/' . $slug, '0.7', 'monthly');
    }
    try {
        $blogSt = $pdo->query("SELECT slug FROM blog_posts WHERE approved = 1 AND (custom_url IS NULL OR custom_url = '') ORDER BY created_at DESC");
    } catch (Throwable $inner) {
        $blogSt = $pdo->query('SELECT slug FROM blog_posts WHERE approved = 1 ORDER BY created_at DESC');
    }
    if ($blogSt) {
        while ($b = $blogSt->fetch(PDO::FETCH_ASSOC)) {
            if (!empty($b['slug'])) {
                $emit('/blog/' . rawurlencode((string)$b['slug']), '0.7', 'monthly');
            }
        }
    }
} catch (Throwable $e) {
    // Graceful degradation if DB is unreachable
}

// 5. All canonical standalone course/university PHP pages (self-canonical, non-redirect)
$skipPhp = [
    'glossary.php' => true, 'blog.php' => true, 'topic.php' => true,
    'edge.php' => true, 'company.php' => true, 'privacy-policy.php' => true,
    'glossary-sitemap.php' => true, 'sitemap_generator.php' => true,
];
foreach ($simulators as $s) {
    $skipPhp[ltrim($s, '/') . '.php'] = true;
}
$skipPhp['litho.php'] = true;

foreach (glob(__DIR__ . '/*.php') ?: [] as $phpFile) {
    $bn = basename($phpFile);
    if (isset($skipPhp[$bn])) continue;
    if (str_ends_with($bn, 'university.php')) continue;
    // Fast head read (first 4KB) — only include pages with explicit self-canonical tag
    $head = @file_get_contents($phpFile, false, null, 0, 4096);
    if ($head === false) continue;
    if (strpos($head, 'https://www.chipfoundryservices.com/' . $bn) !== false
        && stripos($head, 'rel="canonical"') !== false
        && stripos($head, 'noindex') === false) {
        $emit('/' . $bn, '0.7', 'monthly');
    }
}

echo "</urlset>\n";
