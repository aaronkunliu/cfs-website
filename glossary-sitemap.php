<?php
/**
 * glossary-sitemap.php — XML sitemap for all canonical, indexable flagship glossary term pages.
 *
 * Served at /glossary-sitemap.xml via NGINX rewrite.
 * - Uses cfs_encode_slug() so <loc> matches <link rel="canonical"> byte-for-byte.
 * - Applies the exact same quality gate as glossary.php: cfs_is_low_value_glossary_row().
 * - Caches generated XML on disk for 6 hours (atomic write) so responses take < 20ms instead of ~21s.
 * - Guards mysqli connection against PHP 8 exceptions (returns 503 Retry-After, never 500).
 */

require_once __DIR__ . '/db_glossary_config.php';
require_once __DIR__ . '/inc/glossary_seo_map.php';
require_once __DIR__ . '/inc/content_policy.php';

header('Content-Type: application/xml; charset=UTF-8');
header('Cache-Control: public, max-age=21600');
header('X-Robots-Tag: noindex');

$cacheFile = '/tmp/cfs_glossary_sitemap_cache.xml';
$cacheTtl = 21600; // 6 hours
if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTtl && filesize($cacheFile) > 500) {
    readfile($cacheFile);
    exit;
}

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
    if (is_file($cacheFile) && filesize($cacheFile) > 500) {
        readfile($cacheFile);
        exit;
    }
    http_response_code(503);
    header('Retry-After: 60');
    header('Content-Type: text/plain; charset=UTF-8');
    die('Service temporarily unavailable');
}

$buf = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$buf .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// Main glossary index page
$buf .= "  <url>\n";
$buf .= "    <loc>https://www.chipfoundryservices.com/glossary.php</loc>\n";
$buf .= "    <changefreq>weekly</changefreq>\n";
$buf .= "    <priority>0.8</priority>\n";
$buf .= "  </url>\n";

// cfs-sitemap-db-20261226: read rows from the database (the curated list has no page text)
$res = $conn->query("SELECT slug, response, created_at FROM qa_responses WHERE slug IS NOT NULL AND slug <> '' AND CHAR_LENGTH(response) >= 25000", MYSQLI_USE_RESULT);
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $rawSlug = (string)$row['slug'];
        if ($rawSlug === '') continue;
        if (isset(CFS_GLOSSARY_DUP_CANON[$rawSlug]) && $rawSlug !== 'mixed-precision-2') continue;
        if (isset(CFS_GLOSSARY_THIN_SLUGS[$rawSlug])) continue;
        if (cfs_is_low_value_glossary_row($rawSlug, (string)($row['response'] ?? ''))) continue;

        $encoded = htmlspecialchars(cfs_encode_slug($rawSlug), ENT_XML1, 'UTF-8');

        $lastmod = '';
        $rawDate = isset($row['created_at']) ? (string)$row['created_at'] : '';
        if ($rawDate !== '' && strpos($rawDate, '0000') !== 0) {
            $ts = strtotime($rawDate);
            if ($ts !== false && $ts > 946684800) {
                $lastmod = date('Y-m-d', $ts);
            }
        }

        $buf .= "  <url>\n";
        $buf .= "    <loc>https://www.chipfoundryservices.com/glossary.php?term=" . $encoded . "</loc>\n";
        if ($lastmod !== '') {
            $buf .= "    <lastmod>" . $lastmod . "</lastmod>\n";
        }
        $buf .= "  </url>\n";
    }
}

$buf .= "</urlset>\n";
$conn->close();

$tmpFile = $cacheFile . '.tmp.' . getmypid();
if (@file_put_contents($tmpFile, $buf) !== false) {
    @chmod($tmpFile, 0644);
    @rename($tmpFile, $cacheFile);
}

echo $buf;
