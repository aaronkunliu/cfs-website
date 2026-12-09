<?php
// CFS edge pool dashboard: server-side polls each cloud machine's worker
// and shows the per-machine test-workload result. Public view is intentionally
// vague — no hostnames, IPs, ports or hardware specs are exposed.
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');

$nodes = [
  ['name' => 'p1',        'port' => 9101, 'job' => '1 + 1 = ?'],
  ['name' => 'm102',      'port' => 9102, 'job' => 'print "hello, world"'],
  ['name' => 'zenserver', 'port' => 9103, 'job' => 'print "hello, are you OK?"'],
  ['name' => 'a1',        'port' => 9104, 'job' => '"Hello, are you there?"'],
  ['name' => 'l2',        'port' => 9105, 'job' => '"Hello, are you there?"'],
  ['name' => 'l4',        'port' => 9106, 'job' => '"Hello, are you there?"'],
  ['name' => 'm1',        'port' => 9107, 'job' => '"Hello, are you there?"'],
];

// Generic public label per machine + a map from any real identifier to that label.
$nameMap = [];
foreach ($nodes as $i => &$n) {
  $n['label'] = 'Cloud Machine ' . ($i + 1);
  $nameMap[$n['name']] = $n['label'];
}
unset($n);
$nameMap['Zen Server'] = $nodes[2]['label'];
// longest identifiers first so partial names don't shadow longer ones
uksort($nameMap, function ($a, $b) { return strlen($b) - strlen($a); });

// Scrub anything that could reveal a real machine identity from live text.
function vague($s, $nameMap) {
  $s = preg_replace('/\s*\[ran on [^\]]*\]/i', '', (string)$s); // drop hostname proof tag
  foreach ($nameMap as $real => $lab) {
    $s = preg_replace('/\b' . preg_quote($real, '/') . '\b/i', $lab, $s);
  }
  return $s;
}

function poll($port) {
  $ch = curl_init("http://127.0.0.1:$port/");
  curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 3,
    CURLOPT_TIMEOUT => 5,
  ]);
  $body = curl_exec($ch);
  curl_close($ch);
  if ($body === false || $body === '') return ['ok' => false];
  $j = json_decode($body, true);
  if (!is_array($j)) return ['ok' => false];
  return ['ok' => true, 'data' => $j];
}

$rows = [];
$up = 0;
foreach ($nodes as $n) {
  $r = poll($n['port']);
  if ($r['ok']) $up++;
  $rows[] = [$n, $r];
}
$total = count($nodes);
$ts = gmdate('Y-m-d H:i:s') . ' UTC';

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<meta name="robots" content="noindex">
<title>CFS Edge Pool &mdash; Node Test Results</title>
<style>
  :root { color-scheme: light; }
  body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
         margin: 0; background: #f5f6f8; color: #1a1a1a; }
  .wrap { max-width: 960px; margin: 0 auto; padding: 24px 16px 48px; }
  h1 { font-size: 22px; margin: 0 0 4px; }
  .sub { color: #666; font-size: 13px; margin-bottom: 18px; }
  .status { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 13px; font-weight: 600; }
  .status.ok { background: #e5f7ec; color: #07923f; }
  .status.warn { background: #fdeceb; color: #c0392b; }
  table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden;
          box-shadow: 0 1px 3px rgba(0,0,0,.08); font-size: 14px; }
  th, td { text-align: left; padding: 11px 12px; border-bottom: 1px solid #eee; vertical-align: top; }
  th { background: #fafbfc; font-size: 12px; letter-spacing: .03em; text-transform: uppercase; color: #888; }
  tr:last-child td { border-bottom: 0; }
  .node { font-weight: 600; }
  .meta { color: #999; font-size: 12px; }
  .result { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 13px; }
  .dot { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: 6px; }
  .dot.on { background: #07C160; }
  .dot.off { background: #c0392b; }
  .down { color: #c0392b; }
  .foot { margin-top: 16px; font-size: 12px; color: #999; line-height: 1.6; }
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
</style>
</head>
<body>
<header class="cfs2-hdr" id="cfs2Hdr">
  <div class="cfs2-in">
    <a class="cfs2-brand" href="/" aria-label="Chip Foundry Services home"><img src="/assets/cfs-mark-dark.svg" alt="" width="34" height="34"><span>Chip Foundry <b>Services</b></span></a>
    <nav class="cfs2-nav" id="cfs2Nav" aria-label="Primary"><a href="/simulators/" data-nav="simulators">Simulators</a><a href="/device-demos/" data-nav="demos">Device Demos</a><a href="/glossary.php" data-nav="glossary">Glossary</a><a href="/directory/" data-nav="directory">Masterclass</a><a href="/blog.php" data-nav="blog">Blog</a><a href="/about/" data-nav="about">About</a></nav>
    <a class="cfs2-cta" href="/request-assessment/">Request Assessment</a>
    <button class="cfs2-menu" id="cfs2Menu" aria-label="Open menu" aria-expanded="false" aria-controls="cfs2Nav"><svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2"/></svg></button>
  </div>
</header>
<div class="wrap">
  <h1>CFS Edge Pool &mdash; Node Test Results</h1>
  <div class="sub">
    <span class="status <?= $up === $total ? 'ok' : 'warn' ?>"><?= $up === $total ? 'All machines online' : 'Degraded' ?></span>
    &nbsp;&middot;&nbsp; polled <?= h($ts) ?>
  </div>
  <table>
    <thead>
      <tr><th>Machine</th><th>Assigned job</th><th>Result (live)</th><th>Load avg</th></tr>
    </thead>
    <tbody>
    <?php foreach ($rows as [$n, $r]): ?>
      <tr>
        <td>
          <span class="dot <?= $r['ok'] ? 'on' : 'off' ?>"></span>
          <span class="node"><?= h($n['label']) ?></span><br>
          <span class="meta">IP Address not available</span>
        </td>
        <td class="result"><?= h(vague($n['job'], $nameMap)) ?></td>
        <?php if ($r['ok']): $d = $r['data']; ?>
          <td class="result"><?= h(vague($d['result'] ?? '(no result)', $nameMap)) ?></td>
          <td class="meta"><?= isset($d['loadavg'][0]) ? h(number_format($d['loadavg'][0], 2)) : '&mdash;' ?></td>
        <?php else: ?>
          <td class="down">offline</td>
          <td class="meta">&mdash;</td>
        <?php endif; ?>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <div class="foot">
    Each cloud machine runs its assigned workload and reports the result live. Refresh to re-poll.
    Machine identities, addresses and hardware details are not exposed publicly.
  </div>
</div>
<footer class="cfs2-ftr">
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
