<?php
/**
 * finance.php — same-origin quote proxy for the CFS Finance dropdown.
 * Fetches Yahoo Finance chart API server-side (browsers can't: no CORS),
 * for a fixed WHITELIST of tickers only (prevents SSRF / open proxy abuse).
 * Read-only: touches no database, no site content. Cached ~45s on disk.
 */
header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: public, max-age=45');
header('X-Content-Type-Options: nosniff');

// requested-label => real Yahoo symbol + display name
$WL = [
    'NVDA'  => ['NVDA',  'NVIDIA Corporation'],
    'TSM'   => ['TSM',   'Taiwan Semiconductor (Foundry B)'],
    'MU'    => ['MU',    'Micron Technology'],
    'AMD'   => ['AMD',   'Advanced Micro Devices'],
    'INTC'  => ['INTC',  'Intel Corporation'],
    'AAPL'  => ['AAPL',  'Apple Inc.'],
    'GOOG'  => ['GOOG',  'Alphabet (Google)'],
    'AMZN'  => ['AMZN',  'Amazon.com'],
    'MSFT'  => ['MSFT',  'Microsoft Corporation'],
    'NFLX'  => ['NFLX',  'Netflix'],
    'AVGO'  => ['AVGO',  'Broadcom'],
    'BRKB'  => ['BRK-B', 'Berkshire Hathaway (Class B)'],
    'META'  => ['META',  'Meta Platforms'],
    'QCOM'  => ['QCOM',  'Qualcomm'],
];

$req = isset($_GET['symbol']) ? strtoupper(preg_replace('/[^A-Za-z]/', '', $_GET['symbol'])) : '';
if (!isset($WL[$req])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'unknown symbol']);
    exit;
}
[$sym, $name] = $WL[$req];

$cacheFile = sys_get_temp_dir() . '/cfs_fin_' . $sym . '.json';
if (is_readable($cacheFile) && (time() - filemtime($cacheFile) < 45)) {
    echo file_get_contents($cacheFile);
    exit;
}

function yfetch(string $url): ?string {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 8,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_USERAGENT      => 'Mozilla/5.0 (compatible; CFS-Finance/1.0)',
        CURLOPT_HTTPHEADER     => ['Accept: application/json'],
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($body !== false && $code === 200) ? $body : null;
}

$body = yfetch("https://query1.finance.yahoo.com/v8/finance/chart/$sym?range=1d&interval=5m");
if ($body === null) {
    $body = yfetch("https://query2.finance.yahoo.com/v8/finance/chart/$sym?range=1d&interval=5m");
}
$j = $body ? json_decode($body, true) : null;
$meta = $j['chart']['result'][0]['meta'] ?? null;

if (!$meta || !isset($meta['regularMarketPrice'])) {
    http_response_code(502);
    echo json_encode(['ok' => false, 'error' => 'quote unavailable', 'symbol' => $sym]);
    exit;
}

$price = (float)$meta['regularMarketPrice'];
$prev  = (float)($meta['chartPreviousClose'] ?? $meta['previousClose'] ?? $price);
$chg   = $price - $prev;
$chgPct = $prev != 0 ? ($chg / $prev) * 100 : 0;

// sparkline: intraday closes (drop nulls)
$spark = [];
$closes = $j['chart']['result'][0]['indicators']['quote'][0]['close'] ?? [];
foreach ($closes as $c) { if ($c !== null) $spark[] = round((float)$c, 4); }
if (count($spark) > 120) { // thin to ~120 points
    $step = ceil(count($spark) / 120);
    $tmp = [];
    for ($i = 0; $i < count($spark); $i += $step) $tmp[] = $spark[$i];
    $spark = $tmp;
}

$out = json_encode([
    'ok'            => true,
    'symbol'        => $sym,
    'name'          => $name,
    'currency'      => $meta['currency'] ?? 'USD',
    'exchange'      => $meta['fullExchangeName'] ?? ($meta['exchangeName'] ?? ''),
    'price'         => round($price, 2),
    'previousClose' => round($prev, 2),
    'change'        => round($chg, 2),
    'changePercent' => round($chgPct, 2),
    'dayHigh'       => isset($meta['regularMarketDayHigh']) ? round((float)$meta['regularMarketDayHigh'], 2) : null,
    'dayLow'        => isset($meta['regularMarketDayLow'])  ? round((float)$meta['regularMarketDayLow'], 2)  : null,
    'weekHigh52'    => isset($meta['fiftyTwoWeekHigh']) ? round((float)$meta['fiftyTwoWeekHigh'], 2) : null,
    'weekLow52'     => isset($meta['fiftyTwoWeekLow'])  ? round((float)$meta['fiftyTwoWeekLow'], 2)  : null,
    'volume'        => $meta['regularMarketVolume'] ?? null,
    'marketState'   => $meta['marketState'] ?? '',
    'asOf'          => isset($meta['regularMarketTime'])
                        ? gmdate('Y-m-d H:i', (int)$meta['regularMarketTime']) . ' UTC'
                        : '',
    'spark'         => $spark,
], JSON_UNESCAPED_SLASHES);

@file_put_contents($cacheFile, $out);
echo $out;
