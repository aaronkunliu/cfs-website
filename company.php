<?php
/**
 * company.php — Full-page Company Application (equity-research-style report).
 * SERVER-RENDERED for SEO/GEO: full text in initial HTML response.
 * Live price hydrated client-side from finance.php (progressive enhancement).
 *
 * Data source: /data/companies_data.php (local PHP array snapshot).
 * Fallback: cfs_company_data.js parsed inline (for bootstrap before DB sync).
 */
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: public, max-age=300');
header('X-Content-Type-Options: nosniff');

$sym = isset($_GET['sym']) ? strtoupper(preg_replace('/[^A-Za-z]/', '', $_GET['sym'])) : 'NVDA';
$allowed = ['NVDA','TSM','MU','AMD','INTC','AAPL','GOOG','AMZN','MSFT','NFLX','AVGO','BRKB','META','QCOM'];
if (!in_array($sym, $allowed)) { $sym = 'NVDA'; }

// Load company data from local snapshot (zero tunnel dependency)
$dataFile = __DIR__ . '/data/companies_data.php';
if (is_readable($dataFile)) {
    $allCompanies = include $dataFile;
} else {
    // Fallback: parse cfs_company_data.js directly
    $jsFile = __DIR__ . '/cfs_company_data.js';
    $jsContent = file_get_contents($jsFile);
    if (preg_match('/window\.CFS_COMPANY\s*=\s*(\{.*)/s', $jsContent, $m)) {
        $jsonStr = rtrim(rtrim($m[1]), ';');
        $allCompanies = json_decode($jsonStr, true);
    } else {
        $allCompanies = [];
    }
}

$D = $allCompanies[$sym] ?? null;
if (!$D) { $D = ['legalName' => $sym, 'about' => 'Data not available.']; }

// Helper
function e($s) { return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8'); }

$title = e($D['legalName'] ?? $sym) . " ($sym) — Company Application | ChipFoundryServices";
$desc = e(($D['about'] ?? '') ? substr($D['about'], 0, 160) : "Research report for $sym");
$canonical = "https://www.chipfoundryservices.com/company.php?sym=$sym";

// JSON-LD structured data
$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'Corporation',
    'name' => $D['legalName'] ?? $sym,
    'ticker' => $sym,
    'url' => $D['website'] ?? '',
    'address' => ['@type' => 'PostalAddress', 'streetAddress' => $D['hq'] ?? ''],
    'founder' => array_map(function($f) {
        return ['@type' => 'Person', 'name' => $f['name'] ?? ''];
    }, $D['founders'] ?? []),
    'description' => $D['about'] ?? '',
];
if (!empty($D['ceo'])) $jsonLd['employee'] = ['@type' => 'Person', 'name' => $D['ceo'], 'jobTitle' => 'CEO'];
$jsonLdStr = json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<title><?= $title ?></title>
<meta name="description" content="<?= $desc ?>">
<link rel="canonical" href="<?= $canonical ?>">
<script type="application/ld+json"><?= $jsonLdStr ?></script>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:#0a0a0a;color:#e8e8e8;min-height:100vh;line-height:1.6}
a{color:#76b900;text-decoration:none}a:hover{text-decoration:underline}
.wrap{max-width:1100px;margin:0 auto;padding:24px 20px 60px}
.back{display:inline-block;margin-bottom:16px;color:#888;font-size:14px}
.back:hover{color:#76b900}
.mast{background:#111;border:1px solid #222;border-radius:12px;padding:24px 28px;margin-bottom:28px}
.mast-top{display:flex;align-items:center;gap:16px;flex-wrap:wrap}
.mast-name{font-size:1.8rem;font-weight:700;color:#fff}
.mast-ticker{font-size:1rem;color:#888;font-weight:400;margin-left:8px}
.mast-exchange{font-size:0.8rem;color:#666;margin-left:8px}
.mast-price-row{display:flex;align-items:baseline;gap:12px;margin-top:12px;flex-wrap:wrap}
.mast-price{font-size:2.2rem;font-weight:700;color:#fff;font-variant-numeric:tabular-nums}
.mast-change{font-size:1.1rem;font-weight:600;font-variant-numeric:tabular-nums}
.mast-change.up{color:#16c784}.mast-change.down{color:#ea3943}
.mast-meta{font-size:0.8rem;color:#666;margin-top:8px}
.mast-spark{margin-top:12px;height:48px;overflow:hidden}
.mast-ranges{display:flex;gap:24px;margin-top:12px;flex-wrap:wrap;font-size:0.82rem;color:#999}
.mast-ranges span{color:#ccc}
.section{margin-bottom:32px}
.section-title{font-size:1.3rem;font-weight:600;color:#fff;margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid #222}
.section-title .ico{margin-right:8px}
.snap-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:12px}
.snap-item{background:#151515;border:1px solid #1e1e1e;border-radius:8px;padding:12px 16px}
.snap-label{font-size:0.75rem;color:#666;text-transform:uppercase;letter-spacing:0.5px}
.snap-val{font-size:0.95rem;color:#ddd;margin-top:2px}
.about-text{font-family:Georgia,'Tiempos Text',serif;font-size:1rem;color:#d1d5db;line-height:1.75;max-width:800px}
.founders{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px}
.founder-card{background:#151515;border:1px solid #1e1e1e;border-radius:10px;padding:18px 20px}
.founder-name{font-weight:600;color:#76b900;font-size:1rem}
.founder-role{font-size:0.82rem;color:#888;margin-bottom:8px}
.founder-bg{font-size:0.88rem;color:#bbb;margin-bottom:6px}
.founder-str{font-size:0.85rem;color:#999;font-style:italic}
.timeline{position:relative;padding-left:24px}
.timeline::before{content:'';position:absolute;left:6px;top:4px;bottom:4px;width:2px;background:#222}
.tl-item{position:relative;margin-bottom:14px;padding-left:16px}
.tl-item::before{content:'';position:absolute;left:-22px;top:6px;width:10px;height:10px;border-radius:50%;background:#76b900;border:2px solid #0a0a0a}
.tl-year{font-size:0.82rem;color:#76b900;font-weight:600}
.tl-text{font-size:0.9rem;color:#ccc}
.tags{display:flex;flex-wrap:wrap;gap:8px}
.tag{background:#1a2a1a;border:1px solid #2a4a2a;color:#8fcf8f;padding:6px 14px;border-radius:20px;font-size:0.82rem}
.tag.svc{background:#1a1a2a;border-color:#2a2a4a;color:#8f8fcf}
.fin-table{width:100%;border-collapse:collapse;font-size:0.9rem}
.fin-table th{text-align:left;padding:10px 12px;background:#151515;color:#888;font-weight:500;border-bottom:1px solid #222}
.fin-table td{padding:10px 12px;border-bottom:1px solid #1a1a1a;color:#ddd}
.fin-table .src{font-size:0.75rem;color:#76b900}
.strat-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px}
.strat-card{background:#151515;border:1px solid #1e1e1e;border-radius:10px;padding:18px 20px}
.strat-label{font-size:0.75rem;color:#76b900;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px;font-weight:600}
.strat-text{font-size:0.88rem;color:#ccc;line-height:1.6}
.disclaimer{margin-top:40px;padding:16px 20px;background:#111;border:1px solid #222;border-radius:8px;font-size:0.78rem;color:#666;line-height:1.5}
.sf-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.sf-col h4{font-size:0.9rem;margin-bottom:8px}
.sf-col.success h4{color:#16c784}.sf-col.failure h4{color:#ea3943}
.sf-col ul{list-style:none;padding:0}.sf-col li{font-size:0.85rem;color:#bbb;margin-bottom:6px;padding-left:16px;position:relative}
.sf-col.success li::before{content:'✓';position:absolute;left:0;color:#16c784}
.sf-col.failure li::before{content:'✗';position:absolute;left:0;color:#ea3943}
.risks-list{list-style:none;padding:0}.risks-list li{font-size:0.88rem;color:#ccc;margin-bottom:8px;padding-left:20px;position:relative}
.risks-list li::before{content:'⚠';position:absolute;left:0;color:#ea3943}
.competitors-list{display:flex;flex-wrap:wrap;gap:8px}
.comp-tag{background:#2a1a1a;border:1px solid #4a2a2a;color:#f0aaaa;padding:5px 12px;border-radius:16px;font-size:0.82rem}
.revchart{display:flex;align-items:flex-end;gap:12px;height:200px;padding:10px 0 0;border-bottom:1px solid #222;margin-bottom:6px}
.revbar-col{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;min-width:0}
.revbar-val{font-size:0.72rem;color:#76b900;margin-bottom:4px;font-variant-numeric:tabular-nums;white-space:nowrap}
.revbar{width:100%;max-width:52px;background:linear-gradient(180deg,#16c784,#0c7a5f);border-radius:4px 4px 0 0;min-height:3px}
.revbar-year{font-size:0.74rem;color:#888;margin-top:6px;white-space:nowrap}
.revchart-cap{font-size:0.75rem;color:#666;margin-bottom:14px}
.acq-list{list-style:none;padding:0}
.acq-list li{font-size:0.88rem;color:#ccc;margin-bottom:7px;padding-left:22px;position:relative}
.acq-list li::before{content:'🤝';position:absolute;left:0}
@media(max-width:700px){.sf-grid{grid-template-columns:1fr}.snap-grid{grid-template-columns:1fr}.founders{grid-template-columns:1fr}.strat-grid{grid-template-columns:1fr}}
@media(max-width:600px){.mast-name{font-size:1.3rem}.mast-price{font-size:1.7rem}}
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
 .cfs2-hdr.open .cfs2-nav a{padding:13px 8px;border-bottom:1px solid #1e1e1e;font-size:16px}}
.cfs2-ad{max-width:1240px;margin:36px auto 0;padding:0 24px}
ins.adsbygoogle[data-ad-status="unfilled"]{display:none!important}
@media (max-width:600px){.cfs2-ad{padding:0 16px}.cfs2-in{padding:0 16px}.cfs2-brand{font-size:15.5px}.cfs2-brand img{width:30px;height:30px}.cfs2-top{grid-template-columns:1fr 1fr}}
</style><script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9945226907839992" crossorigin="anonymous"></script>
</head>
<body>
<header class="cfs2-hdr" id="cfs2Hdr">
  <div class="cfs2-in">
    <a class="cfs2-brand" href="/" aria-label="Chip Foundry Services home"><img src="/assets/cfs-mark-dark.svg" alt="" width="34" height="34"><span>Chip Foundry <b>Services</b></span></a>
    <nav class="cfs2-nav" id="cfs2Nav" aria-label="Primary"><a href="/#simulators" data-nav="simulators">Simulators</a><a href="/#demos" data-nav="demos">Device Demos</a><a href="/glossary.php" data-nav="glossary">Glossary</a><a href="/directory/" data-nav="directory">Masterclass</a><a href="/blog.php" data-nav="blog">Blog</a><a href="/about/" data-nav="about">About</a></nav>
    <a class="cfs2-cta" href="/request-assessment/#request">Request Assessment</a>
    <button class="cfs2-menu" id="cfs2Menu" aria-label="Open menu" aria-expanded="false" aria-controls="cfs2Nav"><svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2"/></svg></button>
  </div>
</header>
<div class="wrap">
<a href="/" class="back">← Back to ChipFoundryServices</a>

<!-- MASTHEAD (live price hydrated by JS) -->
<div class="mast">
  <div class="mast-top">
    <span class="mast-name notranslate" translate="no"><?= e($D['legalName'] ?? $sym) ?></span>
    <span class="mast-ticker notranslate" translate="no"><?= $sym ?></span>
    <span class="mast-exchange" id="mExch"></span>
  </div>
  <div class="mast-price-row">
    <span class="mast-price notranslate" translate="no" id="mPrice">—</span>
    <span class="mast-change notranslate" translate="no" id="mChg">loading…</span>
  </div>
  <div class="mast-meta" id="mMeta">Live price loading…</div>
  <div id="mSpark"></div>
  <div class="mast-ranges" id="mRanges"></div>
</div>

<!-- COMPANY SNAPSHOT -->
<div class="section">
  <div class="section-title"><span class="ico">📋</span>Company Snapshot</div>
  <div class="snap-grid">
<?php
$snaps = [
    'Legal Name' => $D['legalName'] ?? '',
    'Founded' => $D['founded'] ?? '',
    'Sector' => $D['sector'] ?? '',
    'Headquarters' => $D['hq'] ?? '',
    'Phone' => $D['phone'] ?? '',
    'Website' => $D['website'] ?? '',
    'Investor Relations' => $D['ir'] ?? '',
    'CEO' => $D['ceo'] ?? '',
    'Employees' => $D['employees'] ?? '',
];
foreach ($snaps as $label => $val): if ($val): ?>
    <div class="snap-item"><div class="snap-label"><?= $label ?></div><div class="snap-val"><?= e($val) ?></div></div>
<?php endif; endforeach; ?>
  </div>
</div>

<!-- INVESTMENT THESIS -->
<div class="section">
  <div class="section-title"><span class="ico">📄</span>Investment Thesis</div>
  <p class="about-text"><?= e($D['about'] ?? '') ?></p>
<?php if (!empty($D['aboutMore'])): ?>
  <p class="about-text" style="margin-top:12px"><?= e($D['aboutMore']) ?></p>
<?php endif; ?>
</div>

<!-- FOUNDERS -->
<?php if (!empty($D['founders'])): ?>
<div class="section">
  <div class="section-title"><span class="ico">👤</span>Founders</div>
  <div class="founders">
<?php foreach ($D['founders'] as $f): ?>
    <div class="founder-card">
      <div class="founder-name"><?= e($f['name'] ?? '') ?></div>
      <div class="founder-role"><?= e($f['role'] ?? '') ?></div>
      <div class="founder-bg"><?= e($f['background'] ?? '') ?></div>
      <div class="founder-str">"<?= e($f['strength'] ?? '') ?>"</div>
    </div>
<?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- LEADERSHIP -->
<?php if (!empty($D['leadership'])): ?>
<div class="section">
  <div class="section-title"><span class="ico">👥</span>Leadership</div>
  <div class="snap-grid">
<?php foreach ($D['leadership'] as $l): ?>
    <div class="snap-item">
      <div class="snap-label"><?= e($l['role'] ?? '') ?></div>
      <div class="snap-val"><?= e($l['name'] ?? '') ?><?= !empty($l['note']) ? ' — '.e($l['note']) : '' ?></div>
    </div>
<?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- HISTORY -->
<div class="section">
  <div class="section-title"><span class="ico">📅</span>History & Milestones</div>
<?php if (!empty($D['firsts'])): $firsts = $D['firsts']; ?>
  <div style="margin-bottom:16px">
<?php if (!empty($firsts['product'])): ?><p style="margin-bottom:6px;font-size:0.9rem;color:#ccc"><strong style="color:#76b900">First product:</strong> <?= e($firsts['product']) ?></p><?php endif; ?>
<?php if (!empty($firsts['sixMonths'])): ?><p style="margin-bottom:6px;font-size:0.9rem;color:#ccc"><strong style="color:#76b900">First 6 months:</strong> <?= e($firsts['sixMonths']) ?></p><?php endif; ?>
<?php if (!empty($firsts['businessPlan'])): ?><p style="margin-bottom:6px;font-size:0.9rem;color:#ccc"><strong style="color:#76b900">Business plan:</strong> <?= e($firsts['businessPlan']) ?></p><?php endif; ?>
<?php if (!empty($firsts['firstRevenue'])): ?><p style="margin-bottom:6px;font-size:0.9rem;color:#ccc"><strong style="color:#76b900">First revenue:</strong> <?= e($firsts['firstRevenue']) ?></p><?php endif; ?>
  </div>
<?php endif; ?>
<?php if (!empty($D['milestones'])): ?>
  <div class="timeline">
<?php foreach ($D['milestones'] as $m): ?>
    <div class="tl-item"><div class="tl-year"><?= e($m['y'] ?? '') ?></div><div class="tl-text"><?= e($m['e'] ?? '') ?></div></div>
<?php endforeach; ?>
  </div>
<?php endif; ?>
<?php if (!empty($D['successes']) || !empty($D['failures'])): ?>
  <div class="sf-grid" style="margin-top:20px">
<?php if (!empty($D['successes'])): ?>
    <div class="sf-col success"><h4>Key Successes</h4><ul><?php foreach ($D['successes'] as $s): ?><li><?= e($s) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<?php if (!empty($D['failures'])): ?>
    <div class="sf-col failure"><h4>Notable Setbacks</h4><ul><?php foreach ($D['failures'] as $s): ?><li><?= e($s) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
  </div>
<?php endif; ?>
<?php if (!empty($D['acquisitions'])): ?>
  <div style="margin-top:20px">
    <strong style="color:#888;font-size:0.82rem">MAJOR ACQUISITIONS</strong>
    <ul class="acq-list" style="margin-top:8px"><?php foreach ($D['acquisitions'] as $a): ?><li><?= e($a) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>
</div>

<!-- PRODUCTS & SERVICES -->
<div class="section">
  <div class="section-title"><span class="ico">🔧</span>Products & Services</div>
  <div class="tags">
<?php if (!empty($D['products'])): foreach ($D['products'] as $p): ?><span class="tag"><?= e($p) ?></span><?php endforeach; endif; ?>
<?php if (!empty($D['services'])): foreach ($D['services'] as $s): ?><span class="tag svc"><?= e($s) ?></span><?php endforeach; endif; ?>
  </div>
<?php if (!empty($D['advantages'])): ?>
  <div style="margin-top:14px"><strong style="color:#888;font-size:0.82rem">COMPETITIVE ADVANTAGES</strong>
    <ul style="margin-top:6px;padding-left:18px"><?php foreach ($D['advantages'] as $a): ?><li style="font-size:0.88rem;color:#ccc;margin-bottom:4px"><?= e($a) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>
</div>

<!-- COMPETITORS -->
<?php if (!empty($D['competitors'])): ?>
<div class="section">
  <div class="section-title"><span class="ico">⚔️</span>Competitors</div>
  <div class="competitors-list">
<?php foreach ($D['competitors'] as $c): ?><span class="comp-tag"><?= e($c) ?></span><?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- RISKS -->
<?php if (!empty($D['risks'])): ?>
<div class="section">
  <div class="section-title"><span class="ico">⚠️</span>Key Risks</div>
  <ul class="risks-list">
<?php foreach ($D['risks'] as $r): ?><li><?= e($r) ?></li><?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>

<!-- FINANCIALS -->
<div class="section">
  <div class="section-title"><span class="ico">💰</span>Financials</div>
<?php if (!empty($D['financials'])): $f = $D['financials']; ?>
  <table class="fin-table">
    <thead><tr><th>Metric</th><th>Value</th></tr></thead>
    <tbody>
      <tr><td>Reporting Period</td><td><?= e($f['asOf'] ?? '') ?></td></tr>
      <tr><td>Revenue</td><td><?= e($f['revenue'] ?? '') ?></td></tr>
      <tr><td>Last Quarter</td><td><?= e($f['lastQuarter'] ?? '') ?></td></tr>
      <tr><td>Net Income</td><td><?= e($f['netIncome'] ?? '') ?></td></tr>
      <tr><td>Market Note</td><td><?= e($f['marketNote'] ?? '') ?></td></tr>
<?php if (!empty($f['sources'])): foreach ($f['sources'] as $src): ?>
      <tr><td>Source</td><td class="src"><a href="<?= e($src['url'] ?? '') ?>" target="_blank" rel="noopener"><?= e($src['label'] ?? 'Source') ?></a></td></tr>
<?php endforeach; endif; ?>
<?php if ($sym === 'NVDA' && empty($f['sources'])): ?>
      <tr><td>Source</td><td class="src"><a href="https://nvidianews.nvidia.com/news/nvidia-announces-financial-results-for-first-quarter-fiscal-2027" target="_blank" rel="noopener">NVIDIA Q1 FY2027 Press Release</a> · <a href="https://www.sec.gov/Archives/edgar/data/0001045810/000104581026000051/q1fy27pr.htm" target="_blank" rel="noopener">SEC 8-K</a></td></tr>
<?php endif; ?>
    </tbody>
  </table>
<?php endif; ?>
<?php if (!empty($D['keyMetrics'])): $km = $D['keyMetrics']; ?>
  <div class="snap-grid" style="margin-top:16px">
<?php foreach (['marketCap'=>'Market Cap','peRatio'=>'P/E Ratio','dividend'=>'Dividend','grossMargin'=>'Gross Margin','netMargin'=>'Net Margin','rdSpend'=>'R&D Spend','cashDebt'=>'Cash/Debt'] as $k=>$label): if (!empty($km[$k])): ?>
    <div class="snap-item"><div class="snap-label"><?= $label ?></div><div class="snap-val"><?= e($km[$k]) ?></div></div>
<?php endif; endforeach; ?>
  </div>
<?php endif; ?>
<?php
// Revenue history — server-rendered bar chart (real text labels, no JS: crawlable).
// revenueHistory = [{y:'FY24', v:60922}], v in $M.
if (!empty($D['revenueHistory'])):
  $rh = $D['revenueHistory'];
  $mx = 1.0; foreach ($rh as $r) { $mx = max($mx, (float)($r['v'] ?? 0)); }
  $fmtRev = function($v) {
      $v = (float)$v;
      return $v >= 1000 ? '$' . number_format($v / 1000, $v >= 100000 ? 0 : 1) . 'B'
                        : '$' . number_format($v) . 'M';
  };
?>
  <div style="margin-top:24px">
    <strong style="color:#888;font-size:0.82rem">REVENUE HISTORY</strong>
    <div class="revchart" style="margin-top:12px">
<?php foreach ($rh as $r): $bh = max(3, (int)round(((float)($r['v'] ?? 0) / $mx) * 170)); ?>
      <div class="revbar-col">
        <div class="revbar-val notranslate" translate="no"><?= e($fmtRev($r['v'] ?? 0)) ?></div>
        <div class="revbar" style="height:<?= $bh ?>px" title="<?= e(($r['y'] ?? '') . ': ' . $fmtRev($r['v'] ?? 0)) ?>"></div>
        <div class="revbar-year"><?= e($r['y'] ?? '') ?></div>
      </div>
<?php endforeach; ?>
    </div>
    <div class="revchart-cap">Annual revenue by fiscal year (USD). See sources above for exact figures.</div>
  </div>
<?php endif; ?>
</div>

<!-- STRATEGY -->
<?php if (!empty($D['strategy'])): $st = $D['strategy']; ?>
<div class="section">
  <div class="section-title"><span class="ico">🎯</span>Strategy</div>
  <div class="strat-grid">
<?php
$stratBlocks = [
    'Corporate Strategy' => $st['corp'] ?? '',
    'Strategic Marketing Intelligence' => $st['intel'] ?? '',
    'Marketing Strategies' => $st['marketing'] ?? '',
    'Business Update' => $st['update'] ?? '',
];
foreach ($stratBlocks as $label => $text): if ($text): ?>
    <div class="strat-card"><div class="strat-label"><?= $label ?></div><div class="strat-text"><?= e($text) ?></div></div>
<?php endif; endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- DISCLAIMER -->
<div class="disclaimer">
  <strong>Disclaimer:</strong> Curated research snapshot for educational purposes. Live price is near-real-time via market data; reported figures are from the last public filing and may be dated. Source links are provided for verification. <strong>This is not investment advice.</strong> ChipFoundryServices is an engineering education platform, not a financial advisor.
</div>

</div><!-- .wrap -->

<!-- Progressive enhancement: live price hydration -->
<script>
(function(){
  var SYM='<?= $sym ?>';
  function sparkSVG(pts,w,h,color){
    if(!pts||pts.length<2)return '';
    var mn=Math.min.apply(null,pts),mx=Math.max.apply(null,pts),rng=mx-mn||1;
    var path='M';
    for(var i=0;i<pts.length;i++){
      var x=(i/(pts.length-1))*w;
      var y=h-((pts[i]-mn)/rng)*h;
      path+=(i?'L':'')+x.toFixed(1)+','+y.toFixed(1);
    }
    return '<div class="mast-spark"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '+w+' '+h+'" width="'+w+'" height="'+h+'" style="display:block"><path d="'+path+'" fill="none" stroke="'+color+'" stroke-width="1.5"/></svg></div>';
  }
  fetch('/finance.php?symbol='+SYM).then(function(r){return r.json();}).then(function(p){
    if(!p||!p.ok)return;
    var up=p.change>=0;
    document.getElementById('mPrice').textContent=p.currency+' '+p.price.toFixed(2);
    document.getElementById('mChg').className='mast-change notranslate '+(up?'up':'down');
    document.getElementById('mChg').textContent=(up?'+':'')+p.change.toFixed(2)+' ('+(up?'+':'')+p.changePercent.toFixed(2)+'%)';
    document.getElementById('mExch').textContent=p.exchange||'';
    document.getElementById('mMeta').textContent='Market: '+p.marketState+' · As of '+p.asOf+' · Vol: '+(p.volume?p.volume.toLocaleString():'—');
    var rng='';
    if(p.dayLow!=null&&p.dayHigh!=null)rng+='Day: <span>'+p.dayLow+'–'+p.dayHigh+'</span> ';
    if(p.weekLow52!=null&&p.weekHigh52!=null)rng+='52wk: <span>'+p.weekLow52+'–'+p.weekHigh52+'</span>';
    document.getElementById('mRanges').innerHTML=rng;
    if(p.spark&&p.spark.length>2){
      document.getElementById('mSpark').innerHTML=sparkSVG(p.spark,400,48,up?'#16c784':'#ea3943');
    }
  }).catch(function(){});
})();
</script>
<div class="cfs2-ad"><ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-9945226907839992" data-ad-slot="9559415841" data-ad-format="auto" data-full-width-responsive="true"></ins><script>(adsbygoogle = window.adsbygoogle || []).push({});</script></div><footer class="cfs2-ftr">
  <div class="cfs2-in">
    <div class="cfs2-top">
      <div class="cfs2-about"><a class="cfs2-brand" href="/" aria-label="Chip Foundry Services home"><img src="/assets/cfs-mark-dark.svg" alt="" width="34" height="34"><span>Chip Foundry <b>Services</b></span></a>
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
<script src="/assets/cfs-v2.js?v=3" defer></script><script>(function(){var h=document.getElementById('cfs2Hdr'),b=document.getElementById('cfs2Menu');if(h&&b)b.addEventListener('click',function(){var o=h.classList.toggle('open');b.setAttribute('aria-expanded',o?'true':'false');});
document.querySelectorAll('[data-privacy-settings]').forEach(function(x){x.addEventListener('click',function(){window.googlefc=window.googlefc||{};window.googlefc.callbackQueue=window.googlefc.callbackQueue||[];window.googlefc.callbackQueue.push(function(){if(typeof window.googlefc.showRevocationMessage==='function')window.googlefc.showRevocationMessage();});if(!window.googlefc.showRevocationMessage)location.href='/privacy/#consent';});});})();</script>
</body>
</html>
