<?php
/**
 * topic.php — ChipFoundryServices Knowledge Base Article Renderer
 * Serves /topics/{slug} from markdown files + /topic/{slug} from DB (legacy)
 * PHP 8.2 | Dark cosmos theme | TOC | Full SEO
 */

$uri    = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$slug   = '';
$source = '';

if (preg_match('#^/topics/([a-z0-9][a-z0-9\-]{1,100})$#', $uri, $m)) {
    $slug = $m[1]; $source = 'markdown';
} elseif (preg_match('#^/topic/([a-z0-9][a-z0-9\-]{1,100})$#', $uri, $m)) {
    $slug = $m[1]; $source = 'db';
} else {
    http_response_code(404); echo '<h1>404</h1>'; exit;
}

$mdContent = '';
$title     = ucwords(str_replace('-', ' ', $slug));
$keywords  = '';

require_once __DIR__ . '/inc/glossary_seo_map.php';
require_once __DIR__ . '/inc/content_policy.php';
$isOfftopicTopic = cfs_is_offtopic_topic_slug($slug);

// ── Canonical DB check for /topics/{slug} overlap (477 duplicate MD snapshots) ─
// If a /topics/{slug} markdown file has a canonical glossary entry in qa_responses,
// 301 directly to /glossary.php?term={slug} so we never serve duplicate content
// under two self-canonicalized URLs. Unique /topics/*.md files stay at /topics/{slug}.
if ($source === 'markdown') {
    try {
        require_once __DIR__ . '/db_app_config.php';
        $pdo = new PDO('mysql:host=' . APP_DB_HOST . ';dbname=' . APP_DB_NAME . ';charset=utf8mb4', APP_DB_USER, APP_DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $pdo->prepare("SELECT slug FROM qa_responses WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        $dbRow = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($dbRow && !empty($dbRow['slug'])) {
            $canonTarget = CFS_GLOSSARY_DUP_CANON[$dbRow['slug']] ?? $dbRow['slug'];
            header('Location: https://www.chipfoundryservices.com/glossary.php?term=' . cfs_encode_slug($canonTarget), true, 301);
            exit;
        }
    } catch (Throwable $e) {}

    $mdFile = __DIR__ . '/topics/' . $slug . '.md';
    if (!file_exists($mdFile)) { $source = 'db'; }
    else {
        $mdContent = file_get_contents($mdFile);
        if (preg_match('/^#\s+(.+)$/m', $mdContent, $m2)) $title = trim($m2[1]);
        if (preg_match('/^\*\*Keywords\*\*:\s*(.+)$/m', $mdContent, $m3)) $keywords = trim($m3[1]);
    }
}

// ── Legacy DB source (/topic/{slug} -> 301 /glossary.php?term={slug}) ─────────
if ($source === 'db' && !$mdContent) {
    $target = null;
    try {
        require_once __DIR__ . '/db_app_config.php';
        $pdo = new PDO('mysql:host=' . APP_DB_HOST . ';dbname=' . APP_DB_NAME . ';charset=utf8mb4', APP_DB_USER, APP_DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // 1) Exact slug lookup
        $stmt = $pdo->prepare("SELECT slug FROM qa_responses WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        // 2) Legacy old_slug lookup
        if (!$row) {
            $stmt = $pdo->prepare("SELECT slug FROM qa_responses WHERE old_slug = ? AND slug IS NOT NULL AND slug <> '' LIMIT 1");
            $stmt->execute([$slug]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        // 3) Paren-stripped slug lookup (e.g. human-body-model-hbm -> human-body-model-(hbm))
        if (!$row && strlen($slug) >= 6) {
            $pref = substr($slug, 0, min(14, strlen($slug))) . '%';
            $stmt = $pdo->prepare("SELECT slug FROM qa_responses WHERE slug LIKE ? AND REPLACE(REPLACE(slug, '(', ''), ')', '') = ? LIMIT 1");
            $stmt->execute([$pref, $slug]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        // 4) Legacy /topic/{slug}-{id} URLs (e.g. cuda-streams-concurrency-13646)
        if (!$row && preg_match('/^(.+)-([0-9]{2,7})$/', $slug, $idm)) {
            $idNum = (int)$idm[2];
            $stmt = $pdo->prepare("SELECT slug FROM qa_responses WHERE id = ? AND slug IS NOT NULL AND slug <> '' LIMIT 1");
            $stmt->execute([$idNum]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                $stmt = $pdo->prepare("SELECT slug FROM qa_responses WHERE slug = ? OR old_slug = ? LIMIT 1");
                $stmt->execute([$idm[1], $idm[1]]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
            }
        }
        // 5) Strip trailing numeric ID (e.g. /topic/expert-parallelism-moe-13771) or fast FULLTEXT keyword match
        if (!$row && preg_match('/^(.+)-\d{2,}$/', $slug, $tm) && strlen($tm[1]) >= 4) {
            $stmt = $pdo->prepare("SELECT slug FROM qa_responses WHERE slug = ? LIMIT 1");
            $stmt->execute([$tm[1]]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        if (!$row) {
            $cleanSlug = preg_replace('/-\d{2,}$/', '', $slug);
            $qWords = trim(str_replace('-', ' ', $cleanSlug));
            if ($qWords !== '') {
                $stmt = $pdo->prepare("SELECT slug FROM qa_responses WHERE MATCH(keywords) AGAINST(? IN NATURAL LANGUAGE MODE) AND slug IS NOT NULL AND slug <> '' LIMIT 1");
                $stmt->execute([$qWords]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
            }
        }
        if ($row && !empty($row['slug'])) {
            $target = CFS_GLOSSARY_DUP_CANON[$row['slug']] ?? $row['slug'];
        }
    } catch (Throwable $e) {}
    if ($target !== null) {
        header('Location: https://www.chipfoundryservices.com/glossary.php?term=' . cfs_encode_slug($target), true, 301);
        exit;
    }
    http_response_code(404);
    header('X-Robots-Tag: noindex, follow');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Topic Not Found | Chip Foundry Services</title><meta name="robots" content="noindex, follow"></head><body><h1>Topic not found</h1><p><a href="/glossary.php">Browse the glossary</a></p></body></html>';
    exit;
}

// ── Markdown parser ────────────────────────────────────────────────────────────
function md2html(string $md): array {
    $lines = explode("\n", $md);
    $html  = ''; $toc = []; $i = 0; $n = count($lines);

    $inline = function(string $s): string {
        $math = [];
        $s = preg_replace_callback('/\$\$[\s\S]+?\$\$|\\\\\[[\s\S]+?\\\\\]|\\\\\([\s\S]+?\\\\\)|(?<!\$)\$(?!\$)([^$\n\r]+?)(?<!\$)\$(?!\$)/', function($m) use (&$math) {
            if (isset($m[1]) && preg_match('/^\s*\d+([.,]\d+)?\s*(k|m|b|million|billion|trillion)?\s*$/i', $m[1])) {
                return $m[0];
            }
            $i = count($math);
            $math[] = $m[0];
            return "\x01M{$i}\x01";
        }, $s);
        $codes = [];
        $s = preg_replace_callback('/`([^`\n]+)`/', function($m) use (&$codes) {
            $i = count($codes);
            $codes[] = '<code>' . htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8') . '</code>';
            return "\x01C{$i}\x01";
        }, $s);
        $s = preg_replace('/\*\*\*(.+?)\*\*\*/', '<strong><em>$1</em></strong>', $s);
        $s = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $s);
        $s = preg_replace('/(^|[\s(\[\{\x{2014}-])\*([^\s*](?:[^*\n]*?[^\s*])?)\*(?=$|[\s.,;:!?\)\]\}\'"])/u', '$1<em>$2</em>', $s);
        $s = preg_replace('/\[([^\]]+)\]\(((?:https?:\/\/|\/|#)[^)\s]+)\)/', '<a href="$2" target="_blank" rel="noopener noreferrer">$1</a>', $s);
        if (!empty($codes)) {
            $s = preg_replace_callback('/\x01C(\d+)\x01/', fn($m) => $codes[(int)$m[1]], $s);
        }
        if (!empty($math)) {
            $s = preg_replace_callback('/\x01M(\d+)\x01/', fn($m) => $math[(int)$m[1]], $s);
        }
        return $s;
    };
    $sid = fn(string $t) => preg_replace('/[^a-z0-9]+/', '-', strtolower(strip_tags($t)));

    while ($i < $n) {
        $line = $lines[$i];
        if (trim($line) === '')       { $i++; continue; }
        if (preg_match('/^(?:-{3,}|\*{3,}|_{3,})$/', preg_replace('/\s+/', '', trim($line)))) { $html .= '<hr>'; $i++; continue; }

        // Raw SVG block
        if (str_starts_with(trim($line), '<svg')) {
            $svg = $line . "\n"; $i++;
            while ($i < $n && !str_contains($lines[$i], '</svg>')) {
                $svg .= $lines[$i] . "\n"; $i++;
            }
            if ($i < $n) { $svg .= $lines[$i] . "\n"; $i++; }
            $html .= '<div class="response-svgwrap">' . $svg . '</div>';
            continue;
        }

        // Display Math $$
        if (trim($line) === '$$' || (str_starts_with(trim($line), '$$') && str_ends_with(trim($line), '$$') && strlen(trim($line)) > 4)) {
            $trimmed = trim($line);
            if ($trimmed === '$$') {
                $math = ''; $i++;
                while ($i < $n && trim($lines[$i]) !== '$$') {
                    $math .= ($math ? "\n" : '') . $lines[$i]; $i++;
                }
                $i++; // skip closing $$
                $html .= '<div class="math-block">$$' . htmlspecialchars($math, ENT_NOQUOTES) . '$$</div>';
            } else {
                $math = substr($trimmed, 2, -2);
                $html .= '<div class="math-block">$$' . htmlspecialchars($math, ENT_NOQUOTES) . '$$</div>';
                $i++;
            }
            continue;
        }

        // Headings
        if (preg_match('/^(#{1,4})\s+(.+)$/', $line, $m)) {
            $lv = strlen($m[1]); $txt = $inline($m[2]); $id = $sid($m[2]);
            $html .= "<h$lv id=\"$id\">$txt</h$lv>";
            if ($lv >= 2 && $lv <= 3) $toc[] = ['id'=>$id,'text'=>strip_tags($txt),'level'=>$lv];
            $i++; continue;
        }

        // Fenced code block
        if (preg_match('/^```(\w*)$/', $line, $m)) {
            $lang = $m[1] ?: 'text'; $code = ''; $i++;
            while ($i < $n && !preg_match('/^```$/', $lines[$i])) {
                $code .= htmlspecialchars($lines[$i], ENT_QUOTES) . "\n"; $i++;
            }
            $html .= "<pre><code class=\"lang-$lang\">$code</code></pre>"; $i++; continue;
        }

        // Table
        if (str_starts_with(trim($line), '|')) {
            $html .= '<table>'; $first = true;
            while ($i < $n && str_starts_with(trim($lines[$i]), '|')) {
                $row = $lines[$i];
                if (preg_match('/^\|[\s\-\|:]+\|$/', $row)) { $i++; $first = false; continue; }
                $cells = array_slice(explode('|', $row), 1, -1);
                $tag = $first ? 'th' : 'td';
                $html .= '<tr>' . implode('', array_map(fn($c) => "<$tag>" . $inline(trim($c)) . "</$tag>", $cells)) . '</tr>';
                $first = false; $i++;
            }
            $html .= '</table>'; continue;
        }

        // Unordered list
        if (preg_match('/^(\s*)[-*+]\s+(.+)$/', $line)) {
            $html .= '<ul>';
            while ($i < $n && preg_match('/^(\s*)[-*+]\s+(.+)$/', $lines[$i], $lm)) {
                $depth = (int)(strlen($lm[1]) / 2);
                $html .= str_repeat('<ul>', $depth) . '<li>' . $inline(trim($lm[2])) . '</li>' . str_repeat('</ul>', $depth);
                $i++;
            }
            $html .= '</ul>'; continue;
        }

        // Ordered list
        if (preg_match('/^\s*\d+[.)]\s+(.+)$/', $line)) {
            $html .= '<ol>';
            while ($i < $n && preg_match('/^\s*\d+[.)]\s+(.+)$/', $lines[$i], $olm)) {
                $html .= '<li>' . $inline(trim($olm[1])) . '</li>';
                $i++;
            }
            $html .= '</ol>'; continue;
        }

        // Blockquote
        if (str_starts_with($line, '> ')) {
            $html .= '<blockquote>';
            while ($i < $n && str_starts_with($lines[$i], '> ')) {
                $html .= '<p>' . $inline(substr($lines[$i], 2)) . '</p>'; $i++;
            }
            $html .= '</blockquote>'; continue;
        }

        // Paragraph
        $para = '';
        while ($i < $n && trim($lines[$i]) !== '' &&
               !preg_match('/^(#{1,4}\s|```|>\s|\||\s*[-*+]\s|\s*\d+[.)]\s|(?:-{3,}|\*{3,}|_{3,})\s*$)/', $lines[$i])) {
            $para .= ($para ? ' ' : '') . trim($lines[$i]); $i++;
        }
        if ($para) $html .= '<p>' . $inline($para) . '</p>';
    }
    return ['html' => $html, 'toc' => $toc];
}

['html' => $bodyHtml, 'toc' => $toc] = md2html($mdContent);

// ── Meta ──────────────────────────────────────────────────────────────────────
// Keep search titles and snippets concise while retaining the full article H1.
function seoClip(string $text, int $max): string {
    $text = trim(preg_replace('/\s+/', ' ', $text));
    if (strlen($text) <= $max) return $text;
    $cut = substr($text, 0, $max + 1);
    $space = strrpos($cut, ' ');
    return rtrim(substr($cut, 0, $space !== false ? $space : $max), " \t\n\r\0\x0B,.;:-") . '…';
}
$plainText = trim(preg_replace('/\s+/', ' ', preg_replace('/[#*`\[\]_>|]/', '', strip_tags($mdContent))));
$metaDescText = seoClip($plainText, 155);
$metaDesc  = htmlspecialchars($metaDescText, ENT_QUOTES);
$titleEsc  = htmlspecialchars($title, ENT_QUOTES);
$seoTitle  = seoClip($title, 38) . ' | Chip Foundry Services';
$seoTitleEsc = htmlspecialchars($seoTitle, ENT_QUOTES);
$keywordList = trim($keywords) ?: ($title . ', semiconductor engineering, chip design knowledge base');
$kwEsc     = htmlspecialchars($keywordList, ENT_QUOTES);
$canonical = 'https://www.chipfoundryservices.com/' . ($source === 'markdown' ? 'topics' : 'topic') . '/' . $slug;

// Related topics
$related = '';
$topicsDir = __DIR__ . '/topics/';
if (is_dir($topicsDir)) {
    $prefix = explode('-', $slug)[0];
    $files  = array_filter(glob($topicsDir . $prefix . '*.md') ?: [], fn($f) => basename($f,'.md') !== $slug);
    foreach (array_slice($files, 0, 6) as $f) {
        $s = basename($f, '.md');
        $related .= '<a href="/topics/' . $s . '">' . htmlspecialchars(ucwords(str_replace('-',' ',$s))) . '</a>';
    }
}
// Highlight-safe headers and metadata
$isLowValueTopic = cfs_is_low_value_topic($slug, $mdContent, __DIR__ . '/topics');
$isNonIndexableTopic = $isOfftopicTopic || $isLowValueTopic;
if ($isOfftopicTopic) {
    header('X-Robots-Tag: noindex, nofollow');
} elseif ($isLowValueTopic) {
    header('X-Robots-Tag: noindex, follow');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php if ($isOfftopicTopic): ?>
<meta name="robots" content="noindex, nofollow">
<?php elseif ($isLowValueTopic): ?>
<meta name="robots" content="noindex, follow">
<?php else: ?>
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<?php endif; ?>
<title><?=$seoTitleEsc?></title>
<meta name="description" content="<?=$metaDesc?>">
<meta name="keywords" content="<?=$kwEsc?>">
<meta property="og:site_name"   content="ChipFoundryServices">
<meta property="og:title"       content="<?=$seoTitleEsc?>">
<meta property="og:description" content="<?=$metaDesc?>">
<meta property="og:url"         content="<?=$canonical?>">
<meta property="og:type"        content="article">
<meta property="og:image"       content="https://www.chipfoundryservices.com/og-image.png">
<meta name="twitter:card"       content="summary_large_image">
<meta name="twitter:title"      content="<?=$seoTitleEsc?>">
<meta name="twitter:description" content="<?=$metaDesc?>">
<meta name="twitter:image"      content="https://www.chipfoundryservices.com/og-image.png">
<link rel="canonical" href="<?=$canonical?>">
<link rel="icon" href="/favicon.ico">
<link rel="stylesheet" href="/assets/katex/katex.min.css?v=4">
<script defer src="/assets/katex/katex.min.js"></script>
<script defer src="/assets/katex/contrib/auto-render.min.js" onload="renderMathInElement(document.body, {delimiters: [{left: '$$', right: '$$', display: true}, {left: '$', right: '$', display: false}], throwOnError: false});"></script>
<style>
:root{--bg:#0d0d0d;--bg2:#111;--bg3:#1a1a2e;--bd:#2a2a2a;--tx:#d1d5db;--tx2:#9ca3af;--hd:#ececec;--gr:#76b900;--gr2:#0e8c6b;--cb:#161625;--ac:#60a5fa}
*{margin:0;padding:0;box-sizing:border-box}html{scroll-behavior:smooth}
body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:var(--bg);color:var(--tx);line-height:1.75;font-size:16px}
nav{background:var(--bg2);border-bottom:1px solid var(--bd);padding:12px 24px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;gap:12px}
.brand{color:var(--gr);font-weight:700;font-size:17px;text-decoration:none;white-space:nowrap}
.nav-links{display:flex;gap:18px;flex-wrap:wrap}
.nav-links a{color:var(--tx2);text-decoration:none;font-size:14px;transition:color .2s}
.nav-links a:hover{color:var(--hd)}
.layout{display:grid;grid-template-columns:230px 1fr;max-width:1240px;margin:0 auto;padding:28px 24px;gap:32px}
@media(max-width:860px){.layout{grid-template-columns:1fr;padding:18px 16px;gap:20px}.toc{display:none}}
.toc{position:sticky;top:68px;height:fit-content;max-height:calc(100vh - 90px);overflow-y:auto}
.toc h4{color:var(--tx2);font-size:11px;text-transform:uppercase;letter-spacing:.08em;margin-bottom:12px;font-weight:600}
.toc a{display:block;color:var(--tx2);text-decoration:none;font-size:13px;padding:4px 0 4px 12px;border-left:2px solid var(--bd);transition:all .15s;line-height:1.35}
.toc a:hover,.toc a.active{color:var(--gr);border-color:var(--gr)}
.toc a.l3{padding-left:22px;font-size:12px}
article{min-width:0;padding-bottom:80px}
.bc{font-size:13px;color:var(--tx2);margin-bottom:24px}
.bc a{color:var(--tx2);text-decoration:none}.bc a:hover{color:var(--gr)}.bc span{margin:0 5px}
article h1{color:var(--hd);font-size:clamp(20px,4vw,30px);line-height:1.3;margin-bottom:16px;font-weight:700}
article h2{color:var(--hd);font-size:19px;margin:36px 0 13px;padding-bottom:8px;border-bottom:1px solid var(--bd);font-weight:600}
article h3{color:var(--hd);font-size:16px;margin:22px 0 9px;font-weight:600}
article h4{color:var(--tx);font-size:14px;margin:16px 0 7px;font-weight:600}
article p{margin-bottom:13px}
article strong{color:var(--hd);font-weight:600}
article em{color:#c4b5fd}
article a{color:var(--ac);text-decoration:none}article a:hover{text-decoration:underline}
article hr{border:none;border-top:1px solid var(--bd);margin:26px 0}
article ul,article ol{margin:10px 0 14px;padding:0;list-style:none}
article li{padding:3px 0 3px 18px;position:relative;font-size:15px}
article ul>li::before{content:'▸';position:absolute;left:0;color:var(--gr);font-size:11px;top:6px}
article ul ul{margin:3px 0 3px 14px}article ul ul li::before{content:'–';color:var(--tx2)}
code{background:var(--cb);color:#e6e6e6;padding:2px 6px;border-radius:4px;font-family:'SF Mono','Fira Code',monospace;font-size:13.5px}
pre{background:var(--cb);border:1px solid var(--bd);border-radius:8px;padding:18px;overflow-x:auto;margin:18px 0;font-size:13px;line-height:1.6}
pre code{background:none;padding:0}
blockquote{border-left:3px solid var(--gr);padding:10px 16px;margin:14px 0;background:var(--bg2);border-radius:0 8px 8px 0}
blockquote p{color:var(--tx2);font-style:italic;margin:0}
table{width:100%;border-collapse:collapse;margin:18px 0;font-size:14px;border-radius:8px;overflow:hidden;border:1px solid var(--bd)}
th{background:var(--bg3);color:var(--hd);padding:9px 13px;text-align:left;font-weight:600}
td{padding:8px 13px;border-top:1px solid var(--bd)}
tr:hover td{background:var(--bg2)}
.kw{display:flex;flex-wrap:wrap;gap:7px;margin:14px 0 26px}
.kw span{background:var(--bg3);color:var(--tx2);font-size:12px;padding:3px 10px;border-radius:20px;border:1px solid var(--bd)}
.rel{margin-top:44px;padding-top:22px;border-top:1px solid var(--bd)}
.rel h3{color:var(--hd);font-size:15px;margin-bottom:12px}
.rel-grid{display:flex;flex-wrap:wrap;gap:8px}
.rel-grid a{background:var(--bg2);border:1px solid var(--bd);color:var(--tx2);font-size:13px;padding:5px 13px;border-radius:6px;text-decoration:none;transition:all .2s}
.rel-grid a:hover{border-color:var(--gr);color:var(--gr)}
.cta{margin-top:40px;background:var(--bg2);border:1px solid var(--bd);border-radius:12px;padding:28px;text-align:center}
.cta h3{color:var(--hd);font-size:17px;margin-bottom:8px}
.cta p{color:var(--tx2);font-size:14px;margin-bottom:18px}
.btns{display:flex;gap:10px;justify-content:center;flex-wrap:wrap}
.btn{display:inline-block;padding:9px 22px;border-radius:8px;font-weight:600;font-size:14px;text-decoration:none;transition:all .2s}
.btn-p{background:var(--gr);color:#fff}.btn-p:hover{background:var(--gr2)}
.btn-s{background:var(--bg3);color:var(--tx);border:1px solid var(--bd)}.btn-s:hover{border-color:var(--tx2)}
.math-block{margin:18px 0;padding:12px 18px;background:var(--cb);border:1px solid var(--bd);border-radius:8px;overflow-x:auto}
.katex{color:var(--hd)}
.response-svgwrap{margin:22px 0;border-radius:8px;overflow:hidden;border:1px solid var(--bd);background:#0a0a0a}
.response-svgwrap svg{width:100%;height:auto;display:block}
</style>
<link rel="icon" href="/assets/cfs-favicon.svg" type="image/svg+xml"><link rel="apple-touch-icon" href="/assets/cfs-icon-180.png"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"><style id="cfs2-chrome">
.cfs2-hdr,.cfs2-ftr{font-family:"Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;-webkit-font-smoothing:antialiased;line-height:1.5}
.cfs2-hdr *,.cfs2-ftr *{box-sizing:border-box}
.cfs2-hdr,.cfs2-ftr,.cfs2-ad{width:100%!important;max-width:none!important;align-self:stretch!important;flex:none!important;margin-left:0!important;margin-right:0!important}
.cfs2-ad{max-width:1240px!important;margin-left:auto!important;margin-right:auto!important}
.cfs2-in{max-width:1240px;margin:0 auto;padding:0 24px}
.cfs2-hdr{position:sticky;top:0;z-index:1000;background:#000;border-bottom:1px solid #222}
.cfs2-hdr .cfs2-in{display:flex;align-items:center;height:64px;gap:28px}
.cfs2-brand{display:flex;align-items:center;gap:10px;color:#fff;text-decoration:none;font-weight:800;font-size:17px;letter-spacing:-.01em;white-space:nowrap}
.cfs2-brand img{width:34px;height:34px;display:block}.cfs2-brand b{color:#76b900}
.cfs2-nav{display:flex;gap:4px;flex:1}
.cfs2-nav a{color:#e6e6e6;text-decoration:none;font-size:14.5px;font-weight:500;padding:8px 12px;border-bottom:2px solid transparent}
.cfs2-nav a:hover{color:#76b900}.cfs2-nav a[aria-current="page"]{color:#fff;border-bottom-color:#76b900}
.cfs2-nav .cfs2-cta-mobile{display:none}
.cfs2-cta{display:inline-flex;align-items:center;height:40px;padding:0 16px;background:#76b900;color:#000;font-weight:600;font-size:14px;text-decoration:none;white-space:nowrap}
.cfs2-cta:hover{background:#8fd400}
.cfs2-menu{display:none;margin-left:auto;background:none;border:0;color:#fff;width:44px;height:44px;cursor:pointer}
.cfs2-menu svg{width:26px;height:26px;margin:auto;display:block}
.cfs2-ftr{background:#1a1a1a;color:#cfcfcf;padding:56px 0 0;font-size:14.5px;margin-top:48px}
.cfs2-top{display:grid;grid-template-columns:1.4fr repeat(4,1fr);gap:32px;padding-bottom:44px}
.cfs2-ftr h4{color:#fff;font-size:13px;letter-spacing:.12em;text-transform:uppercase;margin:4px 0 16px}
.cfs2-ftr ul{list-style:none;margin:0;padding:0}.cfs2-ftr li{margin:0 0 10px}
.cfs2-ftr a,.cfs2-ftr button{color:#cfcfcf;text-decoration:none;background:none;border:0;padding:0;font:inherit;cursor:pointer;text-align:left}
.cfs2-ftr a:hover,.cfs2-ftr button:hover{color:#76b900}
.cfs2-ftr .cfs2-about p{margin:14px 0 0;max-width:340px;color:#9a9a9a}
.cfs2-bot{border-top:1px solid #333;padding:22px 0 30px;display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;color:#9a9a9a;font-size:13px}
.cfs2-bot nav{display:flex;gap:18px;flex-wrap:wrap}.cfs2-bot a,.cfs2-bot button{color:#9a9a9a}
@media (max-width:1080px){.cfs2-top{grid-template-columns:repeat(2,1fr)}.cfs2-about{grid-column:1/-1}.cfs2-nav a{padding:8px;font-size:14px}}
@media (max-width:900px){.cfs2-nav,.cfs2-cta{display:none}.cfs2-menu{display:block}
 .cfs2-hdr.open .cfs2-nav{display:flex;flex-direction:column;position:absolute;top:64px;left:0;right:0;background:#000;border-bottom:1px solid #222;padding:8px 16px 16px}
 .cfs2-hdr.open .cfs2-nav a{padding:13px 8px;border-bottom:1px solid #1e1e1e;font-size:16px}
 .cfs2-hdr.open .cfs2-nav .cfs2-cta-mobile{display:inline-flex;justify-content:center;align-items:center;margin-top:12px;padding:0 16px;height:44px;border-bottom:0;background:#76b900;color:#000;font-weight:700;font-size:15px}}
.cfs2-ad{max-width:1240px;margin:36px auto 0;padding:0 24px}
ins.adsbygoogle[data-ad-status="unfilled"]{display:none!important}
@media (max-width:600px){.cfs2-ad{padding:0 16px}.cfs2-in{padding:0 16px}.cfs2-brand{font-size:15.5px}.cfs2-brand img{width:30px;height:30px}.cfs2-top{grid-template-columns:1fr 1fr}}
</style><?php if (!$isNonIndexableTopic): ?><script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9945226907839992" crossorigin="anonymous"></script><?php endif; ?><style id="cfs2-hide">body>nav{display:none!important}.cfs2-nav a{background:none!important;border:0!important;border-bottom:2px solid transparent!important;border-radius:0!important;box-shadow:none!important;margin:0!important}.cfs2-nav a[aria-current="page"]{border-bottom-color:#76b900!important}</style>
</head>
<body>
<header class="cfs2-hdr" id="cfs2Hdr">
  <div class="cfs2-in">
    <a class="cfs2-brand" href="/" aria-label="Chip Foundry Services home"><img src="/assets/cfs-mark-dark.svg" alt="" width="34" height="34"><span>Chip Foundry <b>Services</b></span></a>
    <nav class="cfs2-nav" id="cfs2Nav" aria-label="Primary"><a href="/simulators/" data-nav="simulators">Simulators</a><a href="/device-demos/" data-nav="demos">Device Demos</a><a href="/glossary.php" data-nav="glossary">Glossary</a><a href="/directory/" data-nav="directory">Masterclass</a><a href="/blog.php" data-nav="blog">Blog</a><a href="/about/" data-nav="about">About</a><a class="cfs2-cta-mobile" href="/request-assessment/">Request Assessment</a></nav>
    <a class="cfs2-cta" href="/request-assessment/">Request Assessment</a>
    <button class="cfs2-menu" id="cfs2Menu" aria-label="Open menu" aria-expanded="false" aria-controls="cfs2Nav"><svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2"/></svg></button>
  </div>
</header>
<nav>
  <a class="brand" href="/">⚡ ChipFoundryServices</a>
  <div class="nav-links">
    <a href="/">🔍 Search</a>
    <a href="/topics/">📚 Topics</a>
  </div>
</nav>
<div class="layout">
  <aside class="toc">
    <?php if($toc):?>
    <h4>Contents</h4>
    <?php foreach($toc as $t):?>
      <a href="#<?=$t['id']?>" class="<?=$t['level']===3?'l3':''?>"><?=htmlspecialchars($t['text'])?></a>
    <?php endforeach;?>
    <?php endif;?>
  </aside>
  <article>
    <div class="bc">
      <a href="/">Home</a><span>›</span>
      <a href="/topics/">Knowledge Base</a><span>›</span>
      <span><?=$titleEsc?></span>
    </div>
    <?=$bodyHtml?>
    <?php if($keywords):?>
    <div class="kw"><?php foreach(explode(',',$keywords) as $k){ $k=trim($k); if($k) echo '<span>'.htmlspecialchars($k).'</span>'; }?></div>
    <?php endif;?>
    <?php if($related):?>
    <div class="rel"><h3>Related Topics</h3><div class="rel-grid"><?=$related?></div></div>
    <?php endif;?>
    <div class="cta">
      <h3>Explore 500+ Semiconductor &amp; AI Topics</h3>
      <p>From EUV lithography to CUDA optimization — search the full knowledge base or chat with our AI assistant.</p>
      <div class="btns">
        <a class="btn btn-p" href="/">🔍 Search Topics</a>
        <a class="btn btn-s" href="/#askForm">💬 Ask a question</a>
        <a class="btn btn-s" href="/topics/">📚 Browse All</a>
      </div>
    </div>
  </article>
</div>
<script>
// Highlight active TOC item on scroll
const obs = new IntersectionObserver(es=>{
  es.forEach(e=>{
    const a = document.querySelector('.toc a[href="#'+e.target.id+'"]');
    if(a) a.classList.toggle('active', e.isIntersecting);
  });
},{rootMargin:'-20% 0px -70% 0px'});
document.querySelectorAll('article h2,article h3').forEach(h=>obs.observe(h));
</script>
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"TechArticle","headline":<?=json_encode($title)?>,"description":<?=json_encode($metaDescText)?>,"url":<?=json_encode($canonical)?>,"mainEntityOfPage":<?=json_encode($canonical)?>,"image":"https://www.chipfoundryservices.com/og-image.png","publisher":{"@type":"Organization","name":"ChipFoundryServices LLC","url":"https://www.chipfoundryservices.com/"},"keywords":<?=json_encode($keywordList)?>}
</script>
<?php if (!$isNonIndexableTopic): ?><div class="cfs2-ad"><ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-9945226907839992" data-ad-slot="9559415841" data-ad-format="auto" data-full-width-responsive="true"></ins><script>(adsbygoogle = window.adsbygoogle || []).push({});</script></div><?php endif; ?><footer class="cfs2-ftr">
  <div class="cfs2-in">
    <div class="cfs2-top">
      <div class="cfs2-about"><a class="cfs2-brand" href="/" aria-label="Chip Foundry Services home"><img src="/assets/cfs-mark-dark.svg" alt="" width="34" height="34"><span>Chip Foundry <b>Services</b></span></a>
        <p>Free simulators, demos and lessons for AI chip design and semiconductor engineering.</p></div>
      <div><h4>Platform</h4><ul>
        <li><a href="/simulators/">Live simulators</a></li><li><a href="/device-demos/">Device demos</a></li>
        <li><a href="/#stack">AI chip stack</a></li><li><a href="/directory/">Course &amp; tool directory</a></li></ul></div>
      <div><h4>Learn</h4><ul>
        <li><a href="/glossary.php">Semiconductor glossary</a></li><li><a href="/blog.php">Engineering blog</a></li>
        </ul></div>
      <div><h4>Company</h4><ul>
        <li><a href="/about/">About us</a></li><li><a href="/contact/">Contact</a></li>
        <li><a href="/request-assessment/">Request an assessment</a></li></ul></div>
      <div><h4>Privacy &amp; Legal</h4><ul>
        <li><a href="/privacy/">Privacy Policy</a></li>
        <li><button type="button" class="cfs2-link" data-privacy-settings>Privacy &amp; cookie settings</button></li>
        <li><a href="/privacy/#cookies">Cookie policy</a></li>
        <li><a href="/privacy/#us-states">Your privacy choices</a></li>
        <li><a href="/terms/">Terms of Use</a></li></ul></div>
    </div>
    <div class="cfs2-bot">
      <div>&copy; 2026 Chip Foundry Services LLC. All rights reserved.</div>
      <nav aria-label="Legal"><a href="/privacy/">Privacy</a><a href="/terms/">Terms</a><button type="button" class="cfs2-link" data-privacy-settings>Cookie settings</button><a href="/contact/">Contact</a></nav>
    </div>
  </div>
</footer>
<script src="/assets/cfs-v2.js?v=4" defer></script><script>(function(){var h=document.getElementById('cfs2Hdr'),b=document.getElementById('cfs2Menu');if(h&&b)b.addEventListener('click',function(){var o=h.classList.toggle('open');b.setAttribute('aria-expanded',o?'true':'false');});
document.querySelectorAll('[data-privacy-settings]').forEach(function(x){x.addEventListener('click',function(){window.googlefc=window.googlefc||{};window.googlefc.callbackQueue=window.googlefc.callbackQueue||[];window.googlefc.callbackQueue.push(function(){if(typeof window.googlefc.showRevocationMessage==='function')window.googlefc.showRevocationMessage();});if(!window.googlefc.showRevocationMessage)location.href='/privacy/#consent';});});})();</script>
</body>
</html>
