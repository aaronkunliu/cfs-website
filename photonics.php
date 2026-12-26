<?php
// Silicon-photonics / co-packaged-optics (CPO) optical link-budget simulator —
// customer-facing page. Heavy lifting runs on the Chip Foundry Services compute
// pool: this page POSTs the laser launch power, the modulator/coupler/waveguide/
// fibre/WDM loss stack, the receiver responsivity + TIA noise, the modulation
// format and data rate, and the WDM channel count + laser wall-plug efficiency
// to /edge/photonics (same-origin). NGINX routes it to the compute node, which
// sums the optical loss budget, derives the received power, computes the TIA-
// noise-limited receiver sensitivity for the target BER (with the PAM4 level
// penalty), and reports the link margin, the WDM aggregate bandwidth and the
// energy-per-bit. It sweeps fibre reach and data rate to expose the margin
// curves. A link ships only if it CLOSES the budget AND meets the pJ/bit target.
// Results are annotated with explanatory text pulled live from the CFS knowledge base.
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<title>Silicon Photonics Link Budget Simulator | CFS</title>
<meta name="description" content="Calculate silicon photonics and co-packaged optics link margin, receiver sensitivity, WDM bandwidth, optical loss, BER, and energy per bit online.">
<meta name="keywords" content="silicon photonics simulator, optical link budget calculator, co-packaged optics, CPO simulator, WDM bandwidth, receiver sensitivity, optical loss">
<link rel="canonical" href="https://www.chipfoundryservices.com/photonics">
<meta property="og:type" content="website"><meta property="og:site_name" content="Chip Foundry Services"><meta property="og:title" content="Silicon Photonics Link Budget Simulator"><meta property="og:description" content="Model co-packaged optics link margin, WDM bandwidth, receiver sensitivity, and pJ/bit."><meta property="og:url" content="https://www.chipfoundryservices.com/photonics"><meta property="og:image" content="https://www.chipfoundryservices.com/og-image.png">
<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="Silicon Photonics Link Budget Simulator"><meta name="twitter:description" content="Free online CPO optical link-budget and WDM simulator."><meta name="twitter:image" content="https://www.chipfoundryservices.com/og-image.png">
<script type="application/ld+json">{"@context":"https://schema.org","@type":"SoftwareApplication","name":"Silicon Photonics Link Budget Simulator","url":"https://www.chipfoundryservices.com/photonics","applicationCategory":"EngineeringApplication","operatingSystem":"Web browser","description":"Online silicon photonics and co-packaged optics link-budget simulator.","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"publisher":{"@type":"Organization","name":"Chip Foundry Services LLC","url":"https://www.chipfoundryservices.com/"}}</script>
<style>
  :root{ --green:#07C160; --ink:#16181d; --muted:#6b7280; --line:#e6e8eb; --bg:#f5f6f8; --si:#3a4a63; --film:#4f9cf9; --cav:#eef2f7; }
  *{ box-sizing:border-box; }
  body{ margin:0; font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif; background:var(--bg); color:var(--ink); }
  .wrap{ max-width:1040px; margin:0 auto; padding:24px 16px 56px; }
  h1{ font-size:24px; margin:0 0 4px; }
  .lede{ color:var(--muted); font-size:14px; margin:0 0 20px; line-height:1.5; }
  .lede a{ color:var(--green); text-decoration:none; }
  .grid{ display:grid; grid-template-columns:320px 1fr; gap:20px; align-items:start; }
  @media(max-width:760px){ .grid{ grid-template-columns:1fr; } }
  .card{ background:#fff; border:1px solid var(--line); border-radius:12px; padding:18px; box-shadow:0 1px 3px rgba(0,0,0,.05); }
  label{ display:block; font-size:13px; font-weight:600; margin:14px 0 5px; }
  label:first-of-type{ margin-top:0; }
  .val{ float:right; color:var(--green); font-weight:700; font-variant-numeric:tabular-nums; }
  input[type=range]{ width:100%; accent-color:var(--green); }
  select{ width:100%; padding:8px; border:1px solid var(--line); border-radius:8px; font-size:14px; background:#fafbfc; accent-color:var(--green); }
  .grouphdr{ font-size:11px; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); font-weight:700; margin:18px 0 2px; border-top:1px solid var(--line); padding-top:12px; }
  .grouphdr:first-child{ border-top:0; padding-top:0; margin-top:0; }
  .presets{ display:flex; gap:8px; flex-wrap:wrap; margin-bottom:14px; }
  .preset{ font-size:12px; padding:6px 10px; border:1px solid var(--line); border-radius:999px; background:#fafbfc; cursor:pointer; }
  .preset:hover{ border-color:var(--green); color:var(--green); }
  button.run{ width:100%; margin-top:18px; background:var(--green); color:#fff; border:0; border-radius:8px; padding:12px; font-size:15px; font-weight:700; cursor:pointer; }
  button.run:disabled{ opacity:.6; cursor:default; }
  .viz{ display:flex; justify-content:center; background:linear-gradient(#fbfcfd,#f3f5f7); border-radius:10px; padding:10px; margin-bottom:10px; }
  .vizcap{ font-size:12px; color:var(--muted); text-align:center; margin:-4px 0 12px; }
  svg{ max-width:100%; height:auto; }
  table{ width:100%; border-collapse:collapse; margin-top:14px; font-size:14px; }
  td,th{ text-align:left; padding:8px 10px; border-bottom:1px solid var(--line); }
  th{ color:var(--muted); font-weight:600; font-size:12px; text-transform:uppercase; letter-spacing:.03em; }
  td.num{ text-align:right; font-variant-numeric:tabular-nums; font-family:ui-monospace,Menlo,monospace; }
  .verdict{ margin-top:12px; padding:10px 12px; border-radius:8px; font-size:14px; font-weight:600; }
  .node{ margin-top:12px; font-size:13px; color:var(--muted); }
  .node b{ color:var(--green); }
  .kb{ margin-top:20px; }
  .kb h2{ font-size:15px; margin:0 0 4px; }
  .kb .src{ font-size:12px; color:var(--muted); margin:0 0 12px; }
  .kb .src a{ color:var(--green); text-decoration:none; }
  .kb-body{ font-size:14px; line-height:1.6; color:#2b2f36; }
  .kb-body p{ margin:0 0 10px; }
  .kb-body ul{ margin:0 0 10px; padding-left:20px; }
  .kb-body li{ margin:2px 0; }
  .kb-block{ margin-bottom:16px; }
  .kb-body figure.kb-figure{ margin:18px 0; text-align:center; overflow-x:auto; -webkit-overflow-scrolling:touch; }
  .kb-body figure.kb-figure svg{ max-width:100%; height:auto; }
        /* Professional flowchart (Claude.ai-style grouped stage diagram) */
        .kb-body .cfs-flow { display: flex; flex-direction: column; align-items: stretch; gap: 0; margin: 22px 0 26px; font-family: 'Styrene B', 'Styrene A', ui-sans-serif, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; -webkit-font-smoothing: antialiased; }
        .kb-body .cfs-flow-row { display: flex; justify-content: center; align-items: stretch; gap: 18px; flex-wrap: wrap; }
        .kb-body .cfs-node { flex: 1 1 220px; max-width: 340px; min-height: 62px; border-radius: 14px; padding: 14px 18px; display: flex; flex-direction: column; justify-content: center; gap: 3px; border: 1px solid; box-sizing: border-box; }
        .kb-body .cfs-node-title { font-weight: 600; font-size: 16px; line-height: 1.25; }
        .kb-body .cfs-node-sub { font-size: 13.5px; opacity: .82; line-height: 1.3; }
        .kb-body .cfs-node.neutral { background: #2b2a27; border-color: #45433d; color: #efeee8; }
        .kb-body .cfs-node.green   { background: #14312a; border-color: #2f6d55; color: #d6f0e2; }
        .kb-body .cfs-node.green .cfs-node-title { color: #8fe3bd; }
        .kb-body .cfs-node.blue { background: #173f68; border-color: #2f74b8; color: #d7e6f7; }
        .kb-body .cfs-node.blue .cfs-node-title { color: #c4ddf7; }
        .kb-body .cfs-node.orange  { background: #4a2317; border-color: #8a3c22; color: #f3d8ca; }
        .kb-body .cfs-node.orange .cfs-node-title { color: #f0b79a; }
        .kb-body .cfs-arrow { display: flex; justify-content: center; align-items: center; height: 34px; color: #8a8880; }
        .kb-body .cfs-arrow svg { width: 18px; height: 30px; }
        .kb-body .cfs-arrow-row { display: flex; justify-content: center; gap: 18px; height: 34px; }
        .kb-body .cfs-arrow-col { flex: 1 1 220px; max-width: 340px; display: flex; justify-content: center; align-items: center; color: #8a8880; }
        .kb-body .cfs-arrow-col svg { width: 18px; height: 30px; }
        .kb-body .cfs-tier { border: 1px dashed #3d3d3a; border-radius: 16px; padding: 18px 20px 20px; margin: 0 0 16px; }
        .kb-body .cfs-tier:last-child { margin-bottom: 0; }
        .kb-body .cfs-tier-h { font-size: 17px; font-weight: 600; color: #f2f1ec; margin-bottom: 14px; font-family: 'Styrene B', 'Styrene A', ui-sans-serif, -apple-system, sans-serif; }
        .kb-body .cfs-tier-row { display: flex; gap: 14px; flex-wrap: wrap; }
        .kb-body .cfs-tier-row .cfs-node { flex: 1 1 150px; text-align: center; }
        .kb-body .cfs-group { background: #3b357a; border: 1px solid #4f4894; border-radius: 18px; padding: 16px 18px 18px; margin: 0 auto; width: 100%; max-width: 720px; box-sizing: border-box; }
        .kb-body .cfs-group-head { text-align: center; margin-bottom: 14px; }
        .kb-body .cfs-group-title { font-weight: 600; font-size: 17px; color: #eceaff; }
        .kb-body .cfs-group-note { font-size: 13.5px; color: #c3bdf0; margin-top: 2px; }
        .kb-body .cfs-group-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 16px; }
        .kb-body .cfs-group-loop { text-align: center; font-size: 13.5px; color: #c3bdf0; margin-top: 14px; }
        @media (max-width: 620px) {
            .kb-body .cfs-flow-row { flex-direction: column; align-items: center; gap: 14px; }
            .kb-body .cfs-node { width: 100%; max-width: 100%; }
            .kb-body .cfs-tier-row { flex-direction: column; }
            .kb-body .cfs-tier-row .cfs-node { width: 100%; max-width: 100%; }
            .kb-body .cfs-group-grid { grid-template-columns: 1fr; }
            .kb-body .cfs-arrow-row { flex-direction: column; align-items: center; gap: 0; height: auto; }
            .kb-body .cfs-arrow-col { max-width: 100%; }
        }
  .kb-body mjx-container[display="true"]{ overflow-x:auto; overflow-y:hidden; max-width:100%; margin:8px 0; }
  .kb-body mjx-container{ max-width:100%; }
  .kb-body .kb-tablewrap{ overflow-x:auto; margin:12px 0; -webkit-overflow-scrolling:touch; border:1px solid #e6e8eb; border-radius:8px; }
  .kb-body table.kb-table{ border-collapse:collapse; width:100%; font-size:13px; background:#fff; }
  .kb-body table.kb-table th, .kb-body table.kb-table td{ border-bottom:1px solid #eef1f4; border-right:1px solid #eef1f4; padding:8px 12px; text-align:left; vertical-align:top; white-space:nowrap; }
  .kb-body table.kb-table th:last-child, .kb-body table.kb-table td:last-child{ border-right:0; }
  .kb-body table.kb-table tbody tr:last-child td{ border-bottom:0; }
  .kb-body table.kb-table th{ background:#f5f6f8; font-weight:700; color:#16181d; text-transform:none; letter-spacing:0; font-size:12px; }
  .kb-body table.kb-table tbody tr:nth-child(even) td{ background:#fafbfc; }
  .api{ margin-top:26px; font-size:13px; color:var(--muted); line-height:1.6; }
  .api code,.api pre{ background:#0f1220; color:#e6e6ef; border-radius:6px; }
  .api code{ padding:1px 6px; font-size:12px; }
  .api pre{ padding:12px; overflow:auto; font-size:12px; }
  .err{ color:#c0392b; font-size:14px; padding:10px 0; }
</style>
<script>
  window.MathJax = {
    tex: { inlineMath: [['$','$'],['\\(','\\)']], displayMath: [['$$','$$'],['\\[','\\]']], processEscapes: true },
    options: { skipHtmlTags: ['script','noscript','style','textarea','pre','code'] },
    startup: { typeset: false }
  };
</script>
<link rel="stylesheet" href="/assets/katex/katex.min.css?v=4"><script defer src="/assets/katex/katex.min.js"></script><script defer src="/assets/katex/contrib/auto-render.min.js"></script><script defer src="/assets/katex/mathjax-compat.js"></script>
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
.cfs2-ad{max-width:1240px;margin:36px auto 0;padding:0 24px;min-height:280px}
ins.adsbygoogle[data-ad-status="unfilled"]{display:none!important}
@media (max-width:600px){.cfs2-ad{padding:0 16px}.cfs2-in{padding:0 16px}.cfs2-brand{font-size:15.5px}.cfs2-brand img{width:30px;height:30px}.cfs2-top{grid-template-columns:1fr 1fr}}
</style><script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9945226907839992" crossorigin="anonymous"></script>
<link rel="stylesheet" href="/assets/cfs-sim-dark.css?v=4"><script src="/assets/cfs-md.js?v=3"></script>
<style>
  .guide{ margin-top:20px; line-height:1.65; font-size:15px; }
  .guide h2{ font-size:19px; margin:26px 0 8px; } .guide h2:first-child{ margin-top:0; }
  .guide h3{ font-size:15px; margin:16px 0 4px; }
  .guide a{ color:#76b900; }
  .guide .katex-display{ overflow-x:auto; overflow-y:hidden; padding:4px 0; }
  .guide .tbl{ overflow-x:auto; } .guide .tbl table{ min-width:520px; margin-top:6px; }
  .guide summary{ cursor:pointer; font-weight:600; margin:8px 0; }
  .guide .chart svg{ display:block; width:100%; max-width:680px; margin:0 auto; }
  .guide .ax{ font-size:12px; color:inherit; line-height:22px; }
  .guide .byline{ font-size:12.5px; color:#a3a3a3; }
.kb-tablewrap{ overflow-x:auto; max-width:100%; position:relative; }
</style>
</head>
<body>
<header class="cfs2-hdr" id="cfs2Hdr">
  <div class="cfs2-in">
    <a class="cfs2-brand" href="/" aria-label="Chip Foundry Services home"><img src="/assets/cfs-mark-dark.svg" alt="" width="34" height="34"><span>Chip Foundry <b>Services</b></span></a>
    <nav class="cfs2-nav" id="cfs2Nav" aria-label="Primary"><a href="/simulators/" data-nav="simulators" aria-current="page">Simulators</a><a href="/device-demos/" data-nav="demos">Device Demos</a><a href="/glossary.php" data-nav="glossary">Glossary</a><a href="/directory/" data-nav="directory">Masterclass</a><a href="/blog.php" data-nav="blog">Blog</a><a href="/about/" data-nav="about">About</a></nav>
    <a class="cfs2-cta" href="/request-assessment/">Request Assessment</a>
    <button class="cfs2-menu" id="cfs2Menu" aria-label="Open menu" aria-expanded="false" aria-controls="cfs2Nav"><svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2"/></svg></button>
  </div>
</header>
<div class="wrap">
  <h1>Silicon Photonics / Co-Packaged Optics Link-Budget Simulator</h1>
  <p class="lede">
    Model <b>whether a co-packaged optical link closes</b> &mdash; then run it: the simulation executes on the
    Chip Foundry Services server. As AI training clusters outgrow the reach and energy of copper
    SerDes, the interconnect moves onto the package as <b>silicon photonics</b>. An integrated laser feeds a
    ring/Mach&ndash;Zehnder <b>modulator</b>; light couples off the die through a grating/edge <b>coupler</b> into
    fibre, travels to a remote package, couples back in and lands on a Ge <b>photodetector + TIA</b>. Two things gate
    the design. The <b>optical budget</b>: launch power minus modulator, two couplers, on-chip waveguide, fibre and
    WDM mux/demux losses gives the received power, which must sit above the <b>receiver sensitivity</b> (the minimum
    optical power to hit the target BER &mdash; itself worse at higher data rate and under PAM4) with
    <code>margin</code> to spare. And <b>energy-per-bit</b>: wall-plug laser power over the WDM comb, plus the
    driver + TIA energy, divided by the aggregate bit rate, has to beat the <code>pJ/bit</code> budget. The link
    ships only if it clears <b>both</b> gates. Reduced-order educational model. See also the
    <a href="/serdes">SerDes / die-to-die</a>, <a href="/chiplet">chiplet / CoWoS</a>, <a href="/hbm">HBM bandwidth</a>,
    <a href="/noc">network-on-chip</a>, <a href="/warpage">package warpage</a>, <a href="/interconnect">interconnect RC</a>
    and <a href="/pdn">power-delivery network</a> simulators and the <a href="/edge/">compute-pool status</a>.
  </p>

  <div class="grid">
    <!-- ============ controls ============ -->
    <form class="card" id="form" onsubmit="return false;">
      <div class="presets">
        <span class="preset" data-p="cpo">Co-packaged optics</span>
        <span class="preset" data-p="hpc">Aggressive DWDM</span>
        <span class="preset" data-p="reach">Long reach 2 km</span>
      </div>

      <div class="grouphdr">Optical path &mdash; the dB loss budget</div>

      <label>Laser launch power <span class="val" id="v_laser">10 dBm</span></label>
      <input type="range" id="laser_power_dbm" min="-3" max="20" step="0.5" value="10">

      <label>Modulator insertion loss <span class="val" id="v_mod">4 dB</span></label>
      <input type="range" id="modulator_loss_db" min="0.5" max="12" step="0.5" value="4">

      <label>Coupling loss (per facet) <span class="val" id="v_coup">1.5 dB</span></label>
      <input type="range" id="coupling_loss_db" min="0.5" max="5" step="0.1" value="1.5">

      <label>Waveguide loss <span class="val" id="v_wgl">1.5 dB/cm</span></label>
      <input type="range" id="waveguide_loss_db_cm" min="0.3" max="5" step="0.1" value="1.5">

      <label>On-chip waveguide length <span class="val" id="v_wgL">2 cm</span></label>
      <input type="range" id="waveguide_length_cm" min="0.2" max="10" step="0.2" value="2">

      <label>Fibre attenuation <span class="val" id="v_fbl">0.2 dB/km</span></label>
      <input type="range" id="fiber_loss_db_km" min="0.15" max="2" step="0.05" value="0.2">

      <label>Fibre reach <span class="val" id="v_fbL">100 m</span></label>
      <input type="range" id="fiber_length_m" min="1" max="2000" step="1" value="100">

      <label>WDM mux + demux loss <span class="val" id="v_wdm">3 dB</span></label>
      <input type="range" id="wdm_loss_db" min="0" max="8" step="0.5" value="3">

      <div class="grouphdr">Receiver &amp; data</div>

      <label>Line rate per &lambda; <span class="val" id="v_rate">100 Gb/s</span></label>
      <input type="range" id="data_rate_gbps" min="10" max="400" step="5" value="100">

      <label>PD responsivity <span class="val" id="v_resp">0.9 A/W</span></label>
      <input type="range" id="responsivity_a_w" min="0.3" max="1.2" step="0.05" value="0.9">

      <label>TIA input-referred noise <span class="val" id="v_noise">20 pA/&radic;Hz</span></label>
      <input type="range" id="tia_noise_pa_rthz" min="5" max="60" step="1" value="20">

      <label>Modulation format</label>
      <select id="modulation_format">
        <option value="PAM4" selected>PAM4 (2 bits/symbol)</option>
        <option value="NRZ">NRZ / OOK (1 bit/symbol)</option>
      </select>

      <div class="grouphdr">WDM comb &amp; energy</div>

      <label>WDM channels <span class="val" id="v_lam">8 &lambda;</span></label>
      <input type="range" id="num_wavelengths" min="1" max="64" step="1" value="8">

      <label>Laser wall-plug efficiency <span class="val" id="v_wpe">15 %</span></label>
      <input type="range" id="laser_wall_plug_pct" min="2" max="40" step="1" value="15">

      <label>Driver + TIA energy <span class="val" id="v_drv">1 pJ/bit</span></label>
      <input type="range" id="driver_energy_pj_bit" min="0.1" max="8" step="0.1" value="1">

      <label>Energy budget <span class="val" id="v_ebud">5 pJ/bit</span></label>
      <input type="range" id="energy_budget_pj_bit" min="0.5" max="20" step="0.5" value="5">

      <button class="run" id="run">Run simulation</button>
    </form>

    <!-- ============ results ============ -->
    <div class="card">
      <div class="viz" id="viz1"><svg viewBox="0 0 600 360" id="svg1"></svg></div>
      <div class="vizcap"><b>Link margin</b> vs <b>fibre reach</b> &mdash; margin falls as the fibre gets longer (more dB of attenuation). It crosses the dashed red <b>zero line</b> where the received power drops to the receiver sensitivity: that is the maximum reach. The marker (the dot) is your operating point &mdash; above the line the link closes, below it the link fails</div>
      <div class="viz" id="viz2"><svg viewBox="0 0 600 240" id="svg2"></svg></div>
      <div class="vizcap">Left: <b>link margin</b> vs <b>line rate</b> &mdash; sensitivity worsens with data rate (more noise bandwidth), so margin falls; it crosses the dashed red <b>zero line</b> at the rate ceiling (the dot marks your rate). Right: the <b>optical loss stack</b> &mdash; each element as a share of the total insertion loss; the amber bar is the dominant loss to attack first</div>
      <div id="err" class="err" style="display:none"></div>
      <div id="verdict" class="verdict" style="display:none"></div>
      <table id="metrics"><tbody></tbody></table>
      <div class="node" id="nodeline"></div>
    </div>
  </div>

  <!-- ============ knowledge-base explanation ============ -->
  <div class="card kb" id="kb" style="display:none">
    <h2>What these results mean</h2>
    <p class="src">Kun Liu, Chief Executive Officer, Chip Foundry Services LLC.</p>
    <div class="kb-body" id="kbBody"></div>
  </div>

  <div class="api">
    <b>Developer API</b> — same simulation over HTTP:
    <pre>curl -X POST https://www.chipfoundryservices.com/edge/photonics \
  -H "Content-Type: application/json" \
  -d '{"laser_power_dbm":10,"modulator_loss_db":4,"coupling_loss_db":1.5,
       "waveguide_loss_db_cm":1.5,"waveguide_length_cm":2,"fiber_loss_db_km":0.2,
       "fiber_length_m":100,"wdm_loss_db":3,"data_rate_gbps":100,"responsivity_a_w":0.9,
       "tia_noise_pa_rthz":20,"modulation_format":"PAM4","num_wavelengths":8,
       "laser_wall_plug_pct":15,"driver_energy_pj_bit":1,"energy_budget_pj_bit":5}'</pre>
    Returns JSON with <code>outputs</code> (total_insertion_loss_db, modulator_loss_db, coupling_loss_total_db,
    waveguide_loss_db, fiber_loss_db, wdm_loss_db, dominant_loss, received_power_dbm, q_factor, symbol_rate_gbaud,
    receiver_sensitivity_dbm, link_margin_db, meets_link, aggregate_bandwidth_gbps, aggregate_bandwidth_tbps,
    laser_electrical_mw, driver_electrical_mw, total_electrical_mw, laser_power_fraction_pct, energy_per_bit_pj,
    meets_energy, meets_budget, verdict), the full <code>profile</code> (48-point <code>margin_vs_reach</code> sweep
    <code>[fiber_length_m, link_margin_db]</code> and 48-point <code>margin_vs_rate</code> sweep
    <code>[data_rate_gbps, link_margin_db]</code>), the serving <code>node</code>, and <code>compute_ms</code>.
    Endpoint aliases <code>/edge/siliconphotonics</code>, <code>/edge/copackagedoptics</code>, <code>/edge/cpo</code>,
    <code>/edge/opticalio</code>, <code>/edge/opticallink</code>, <code>/edge/wdm</code>.
  </div>
</div>

<script>
const $ = id => document.getElementById(id);
const fields = ["laser_power_dbm","modulator_loss_db","coupling_loss_db","waveguide_loss_db_cm","waveguide_length_cm","fiber_loss_db_km","fiber_length_m","wdm_loss_db","data_rate_gbps","responsivity_a_w","tia_noise_pa_rthz","num_wavelengths","laser_wall_plug_pct","driver_energy_pj_bit","energy_budget_pj_bit"];
const labels = {laser_power_dbm:"v_laser", modulator_loss_db:"v_mod", coupling_loss_db:"v_coup", waveguide_loss_db_cm:"v_wgl", waveguide_length_cm:"v_wgL", fiber_loss_db_km:"v_fbl", fiber_length_m:"v_fbL", wdm_loss_db:"v_wdm", data_rate_gbps:"v_rate", responsivity_a_w:"v_resp", tia_noise_pa_rthz:"v_noise", num_wavelengths:"v_lam", laser_wall_plug_pct:"v_wpe", driver_energy_pj_bit:"v_drv", energy_budget_pj_bit:"v_ebud"};

function syncLabels(){
  for(const f of fields){
    let v = parseFloat($(f).value), out;
    if(f==="laser_power_dbm")            out = v.toFixed(1) + " dBm";
    else if(f==="modulator_loss_db")     out = v.toFixed(1) + " dB";
    else if(f==="coupling_loss_db")      out = v.toFixed(1) + " dB";
    else if(f==="waveguide_loss_db_cm")  out = v.toFixed(1) + " dB/cm";
    else if(f==="waveguide_length_cm")   out = v.toFixed(1) + " cm";
    else if(f==="fiber_loss_db_km")      out = v.toFixed(2) + " dB/km";
    else if(f==="fiber_length_m")        out = v.toFixed(0) + " m";
    else if(f==="wdm_loss_db")           out = v.toFixed(1) + " dB";
    else if(f==="data_rate_gbps")        out = v.toFixed(0) + " Gb/s";
    else if(f==="responsivity_a_w")      out = v.toFixed(2) + " A/W";
    else if(f==="tia_noise_pa_rthz")     out = v.toFixed(0) + " pA/&radic;Hz";
    else if(f==="num_wavelengths")       out = v.toFixed(0) + " &lambda;";
    else if(f==="laser_wall_plug_pct")   out = v.toFixed(0) + " %";
    else if(f==="driver_energy_pj_bit")  out = v.toFixed(1) + " pJ/bit";
    else if(f==="energy_budget_pj_bit")  out = v.toFixed(1) + " pJ/bit";
    else out = v;
    $(labels[f]).innerHTML = out;
  }
}
fields.forEach(f => $(f).addEventListener("input", syncLabels));
syncLabels();

const presets = {
  cpo:   {laser_power_dbm:10, modulator_loss_db:4,   coupling_loss_db:1.5, waveguide_loss_db_cm:1.5, waveguide_length_cm:2,   fiber_loss_db_km:0.2, fiber_length_m:100,  wdm_loss_db:3, data_rate_gbps:100, responsivity_a_w:0.9,  tia_noise_pa_rthz:20, num_wavelengths:8,  laser_wall_plug_pct:15, driver_energy_pj_bit:1,   energy_budget_pj_bit:5,  modulation_format:"PAM4"},
  hpc:   {laser_power_dbm:13, modulator_loss_db:3,   coupling_loss_db:1.0, waveguide_loss_db_cm:1.0, waveguide_length_cm:1.6, fiber_loss_db_km:0.2, fiber_length_m:50,   wdm_loss_db:3, data_rate_gbps:200, responsivity_a_w:1.0,  tia_noise_pa_rthz:18, num_wavelengths:16, laser_wall_plug_pct:25, driver_energy_pj_bit:0.8, energy_budget_pj_bit:5,  modulation_format:"PAM4"},
  reach: {laser_power_dbm:14, modulator_loss_db:4,   coupling_loss_db:1.5, waveguide_loss_db_cm:1.5, waveguide_length_cm:2,   fiber_loss_db_km:0.3, fiber_length_m:2000, wdm_loss_db:3, data_rate_gbps:100, responsivity_a_w:0.9,  tia_noise_pa_rthz:20, num_wavelengths:8,  laser_wall_plug_pct:15, driver_energy_pj_bit:1,   energy_budget_pj_bit:6,  modulation_format:"NRZ"},
};
document.querySelectorAll(".preset").forEach(el=>{
  el.onclick = () => { const p = presets[el.dataset.p]; for(const k in p){ if(k==="modulation_format") $(k).value=p[k]; else if($(k)) $(k).value = p[k]; } syncLabels(); run(); };
});

function fmt(n, d=1){ return Number(n).toLocaleString(undefined,{maximumFractionDigits:d}); }
function fmtSig(n){
  const a = Math.abs(n);
  if(a===0) return "0";
  if(a>=1000) return fmt(n,0);
  if(a>=1) return fmt(n,1);
  if(a>=0.01) return fmt(n,3);
  return n.toExponential(1);
}

// ================= silicon-photonics link-budget drawing block =================

// ---- viz 1: link margin (dB) vs fibre reach (m) ----
function drawLinkBudget(r){
  const o = r.outputs, p = r.profile, inp = r.inputs;
  const mv = p.margin_vs_reach;                       // [[fiber_m, margin_db], ...]
  const VW=600, VH=360, padL=54, padR=150, padT=20, padB=46;
  const xmin = mv[0][0], xmax = mv[mv.length-1][0];
  let ymax=-1e9, ymin=1e9;
  mv.forEach(d => { ymax=Math.max(ymax,d[1]); ymin=Math.min(ymin,d[1]); });
  ymax = Math.max(ymax, o.link_margin_db, 0);
  ymin = Math.min(ymin, o.link_margin_db, 0);
  const span = (ymax-ymin) || 1;
  ymax += span*0.1; ymin -= span*0.1;
  const X = v => padL + (v-xmin)/(xmax-xmin) * (VW-padL-padR);
  const Y = v => padT + (1 - (Math.min(Math.max(v,ymin),ymax)-ymin)/(ymax-ymin)) * (VH-padT-padB);
  const parts = [];
  // vertical gridlines (5 divisions)
  for(let i=0;i<=5;i++){
    const gv = xmin + (xmax-xmin)*i/5, xx = X(gv);
    parts.push(`<line x1="${xx.toFixed(1)}" y1="${padT}" x2="${xx.toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${xx.toFixed(1)}" y="${(VH-padB+13).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="middle">${fmt(gv,0)}</text>`);
  }
  // horizontal gridlines
  for(let i=0;i<=4;i++){
    const gv = ymin + (ymax-ymin)*i/4, yy = Y(gv);
    parts.push(`<line x1="${padL}" y1="${yy.toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${yy.toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${(padL-6).toFixed(1)}" y="${(yy+3).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="end">${gv.toFixed(0)}</text>`);
  }
  // axes
  parts.push(`<line x1="${padL}" y1="${padT}" x2="${padL}" y2="${(VH-padB).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${padL}" y1="${(VH-padB).toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  // zero-margin threshold (dashed red)
  parts.push(`<line x1="${padL}" y1="${Y(0).toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${Y(0).toFixed(1)}" stroke="#c0392b" stroke-width="1.4" stroke-dasharray="5 3"/>`);
  parts.push(`<text x="${(VW-padR-4).toFixed(1)}" y="${(Y(0)-4).toFixed(1)}" fill="#c0392b" font-size="9" text-anchor="end">link fails below 0 dB</text>`);
  // margin curve (green)
  { let d=""; mv.forEach((pt,i)=>{ d += (i?"L":"M") + X(pt[0]).toFixed(1) + " " + Y(pt[1]).toFixed(1) + " "; });
    parts.push(`<path d="${d}" fill="none" stroke="#07C160" stroke-width="2.8"/>`); }
  // operating point at current fibre length
  const xop = Math.min(Math.max(inp.fiber_length_m, xmin), xmax);
  const fail = !o.meets_link;
  const opColor = fail ? "#c0392b" : "#16181d";
  const yop = Y(o.link_margin_db);
  parts.push(`<line x1="${X(xop).toFixed(1)}" y1="${padT}" x2="${X(xop).toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="${opColor}" stroke-width="1" stroke-dasharray="3 3"/>`);
  parts.push(`<circle cx="${X(xop).toFixed(1)}" cy="${yop.toFixed(1)}" r="5" fill="${opColor}"/>`);
  parts.push(`<text x="${(X(xop)+8).toFixed(1)}" y="${(yop-6).toFixed(1)}" fill="${opColor}" font-size="10" font-weight="700">${fmt(o.link_margin_db,1)} dB @ ${fmt(inp.fiber_length_m,0)} m</text>`);
  // legend
  const lx = VW-padR+12; let ly = padT+8;
  const line = (color,dash,txt,wd) => { parts.push(`<line x1="${lx}" y1="${ly}" x2="${lx+20}" y2="${ly}" stroke="${color}" stroke-width="${wd||2.4}" ${dash?'stroke-dasharray="4 3"':''}/>`); parts.push(`<text x="${lx+26}" y="${ly+3}" fill="#6b7280" font-size="10">${txt}</text>`); ly+=17; };
  line("#07C160", false, "margin", 2.8);
  line("#c0392b", true, "0 dB");
  ly += 6;
  const kv = (k,v,col) => { parts.push(`<text x="${lx}" y="${ly+3}" fill="#6b7280" font-size="10">${k}</text>`); ly+=13; parts.push(`<text x="${lx}" y="${ly+3}" fill="${col||'#16181d'}" font-size="12" font-weight="700">${v}</text>`); ly+=20; };
  kv("Rx power", fmt(o.received_power_dbm,2)+" dBm", "#16181d");
  kv("link margin", fmt(o.link_margin_db,1)+" dB", fail?"#c0392b":"#0a7a43");
  kv("sensitivity", fmt(o.receiver_sensitivity_dbm,2)+" dBm", "#16181d");
  kv("meets link", o.meets_link?"yes":"no", fail?"#c0392b":"#0a7a43");
  // axis labels
  parts.push(`<text x="${((padL+VW-padR)/2).toFixed(1)}" y="${(VH-4).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle">fibre reach (m)</text>`);
  parts.push(`<text x="14" y="${((padT+VH-padB)/2).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle" transform="rotate(-90 14 ${((padT+VH-padB)/2).toFixed(1)})">link margin (dB)</text>`);
  $("viz1").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg1">'+parts.join("")+'</svg>';
}

// ---- horizontal bars: value as a share of a limit ----
function shareBars(parts, box){
  return function(items){
    const n = items.length, gap = 12;
    const bh = (box.h - gap*(n-1)) / n;
    items.forEach((it,i)=>{
      const y = box.y0 + i*(bh+gap);
      const frac = Math.max(0, Math.min(1, it.v/100));
      parts.push(`<text x="${box.x0}" y="${(y+bh*0.5-2).toFixed(1)}" fill="#16181d" font-size="10.5" font-weight="600">${it.k}</text>`);
      parts.push(`<rect x="${box.x0}" y="${(y+bh*0.5+2).toFixed(1)}" width="${box.w.toFixed(1)}" height="11" rx="5.5" fill="#eef1f4"/>`);
      parts.push(`<rect x="${box.x0}" y="${(y+bh*0.5+2).toFixed(1)}" width="${(box.w*frac).toFixed(1)}" height="11" rx="5.5" fill="${it.color}"/>`);
      parts.push(`<text x="${(box.x0+box.w).toFixed(1)}" y="${(y+bh*0.5-2).toFixed(1)}" fill="${it.color}" font-size="11" font-weight="700" text-anchor="end">${it.lab}</text>`);
    });
  };
}

// ---- viz 2: margin vs data rate (left) + optical loss stack (right) ----
function drawRateLoss(r){
  const o = r.outputs, p = r.profile, inp = r.inputs;
  const rv = p.margin_vs_rate;                         // [[data_rate_gbps, margin_db], ...]
  const VW=600, VH=240, parts = [];
  const gap=48, w=(VW-gap*3)/2, h=150, y0=34;
  // ---- left panel: margin vs data rate ----
  const bx = {x0:gap, y0:y0, w:w, h:h};
  const dmin = rv[0][0], dmax = rv[rv.length-1][0];
  let yhi=-1e9, ylo=1e9;
  rv.forEach(d => { yhi=Math.max(yhi,d[1]); ylo=Math.min(ylo,d[1]); });
  yhi = Math.max(yhi, o.link_margin_db, 0);
  ylo = Math.min(ylo, o.link_margin_db, 0);
  const sp = (yhi-ylo) || 1; yhi += sp*0.12; ylo -= sp*0.12;
  const X = v => bx.x0 + ((v-dmin)/(dmax-dmin)) * bx.w;
  const Y = v => bx.y0 + (1 - (Math.min(Math.max(v,ylo),yhi)-ylo)/(yhi-ylo)) * bx.h;
  parts.push(`<text x="${(bx.x0+bx.w/2).toFixed(1)}" y="${(y0-4).toFixed(1)}" fill="#16181d" font-size="11" font-weight="600" text-anchor="middle">Margin vs line rate</text>`);
  // vertical gridlines (4 divisions)
  for(let i=0;i<=4;i++){
    const gv = dmin + (dmax-dmin)*i/4, xx = X(gv);
    parts.push(`<line x1="${xx.toFixed(1)}" y1="${bx.y0}" x2="${xx.toFixed(1)}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${xx.toFixed(1)}" y="${(bx.y0+bx.h+11).toFixed(1)}" fill="#6b7280" font-size="8" text-anchor="middle">${fmt(gv,0)}</text>`);
  }
  // horizontal gridlines
  for(let i=0;i<=3;i++){
    const gv = ylo + (yhi-ylo)*i/3, yy = Y(gv);
    parts.push(`<line x1="${bx.x0}" y1="${yy.toFixed(1)}" x2="${(bx.x0+bx.w).toFixed(1)}" y2="${yy.toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${(bx.x0-4).toFixed(1)}" y="${(yy+3).toFixed(1)}" fill="#6b7280" font-size="8" text-anchor="end">${gv.toFixed(0)}</text>`);
  }
  parts.push(`<line x1="${bx.x0}" y1="${bx.y0}" x2="${bx.x0}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${bx.x0}" y1="${(bx.y0+bx.h).toFixed(1)}" x2="${(bx.x0+bx.w).toFixed(1)}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  // zero line (dashed red)
  if(0>=ylo && 0<=yhi){
    parts.push(`<line x1="${bx.x0}" y1="${Y(0).toFixed(1)}" x2="${(bx.x0+bx.w).toFixed(1)}" y2="${Y(0).toFixed(1)}" stroke="#c0392b" stroke-width="1.3" stroke-dasharray="4 3"/>`);
    parts.push(`<text x="${(bx.x0+bx.w-2).toFixed(1)}" y="${(Y(0)-3).toFixed(1)}" fill="#c0392b" font-size="8.5" text-anchor="end">0 dB</text>`);
  }
  // margin curve (green)
  { let d=""; rv.forEach((pt,i)=>{ d += (i?"L":"M") + X(pt[0]).toFixed(1) + " " + Y(pt[1]).toFixed(1) + " "; });
    parts.push(`<path d="${d}" fill="none" stroke="#07C160" stroke-width="2.4"/>`); }
  // operating point (data rate, margin)
  const dop = Math.min(Math.max(inp.data_rate_gbps, dmin), dmax);
  const lfail = !o.meets_link;
  const c = lfail ? "#c0392b" : "#16181d";
  parts.push(`<line x1="${X(dop).toFixed(1)}" y1="${bx.y0}" x2="${X(dop).toFixed(1)}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="${c}" stroke-width="1" stroke-dasharray="3 3"/>`);
  parts.push(`<circle cx="${X(dop).toFixed(1)}" cy="${Y(o.link_margin_db).toFixed(1)}" r="4.5" fill="${c}"/>`);
  parts.push(`<text x="${(bx.x0+bx.w/2).toFixed(1)}" y="${(bx.y0+bx.h+24).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">line rate (Gb/s) &rarr; faster costs sensitivity</text>`);
  // ---- right panel: optical loss stack ----
  const rx = gap*2+w;
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0-4).toFixed(1)}" fill="#16181d" font-size="11" font-weight="600" text-anchor="middle">Optical loss stack</text>`);
  const total = o.total_insertion_loss_db || 1e-9;
  const stack = [
    {k:"modulator",     name:"modulator",     v:o.modulator_loss_db},
    {k:"couplers (x2)", name:"couplers (x2)", v:o.coupling_loss_total_db},
    {k:"waveguide",     name:"waveguide",     v:o.waveguide_loss_db},
    {k:"fiber",         name:"fiber",         v:o.fiber_loss_db},
    {k:"WDM mux/demux", name:"WDM mux/demux", v:o.wdm_loss_db},
  ];
  const dom = o.dominant_loss;
  const items = stack.map(s => {
    const pct = 100*s.v/total;
    return {k:s.k, v:pct, lab:fmt(s.v, s.v<0.1 ? 2 : 1)+" dB", color: (s.name===dom) ? "#9a6b00" : "#3f78c4"};
  });
  shareBars(parts, {x0:rx, y0:y0+6, w:w, h:h-6})(items);
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0+h+24).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">amber = dominant loss (attack first)</text>`);
  $("viz2").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg2">'+parts.join("")+'</svg>';
}
// ================= end silicon-photonics block =================

function showMetrics(r){
  const o = r.outputs, inp = r.inputs;
  const rows = [
    ["Laser launch power", fmt(inp.laser_power_dbm,1)+" dBm ("+inp.modulation_format+", "+fmt(inp.num_wavelengths,0)+" &lambda;)"],
    ["Total insertion loss", fmt(o.total_insertion_loss_db,2)+" dB"],
    ["&nbsp;&nbsp;modulator", fmt(o.modulator_loss_db,2)+" dB"],
    ["&nbsp;&nbsp;couplers (&times;2)", fmt(o.coupling_loss_total_db,2)+" dB"],
    ["&nbsp;&nbsp;waveguide", fmt(o.waveguide_loss_db,2)+" dB"],
    ["&nbsp;&nbsp;fibre", fmt(o.fiber_loss_db,3)+" dB"],
    ["&nbsp;&nbsp;WDM mux/demux", fmt(o.wdm_loss_db,2)+" dB"],
    ["Dominant loss", o.dominant_loss],
    ["Received power", fmt(o.received_power_dbm,2)+" dBm"],
    ["Q-factor (target BER)", fmt(o.q_factor,2)],
    ["Symbol rate", fmt(o.symbol_rate_gbaud,1)+" GBd"],
    ["Receiver sensitivity", fmt(o.receiver_sensitivity_dbm,2)+" dBm"],
    ["Link margin", fmt(o.link_margin_db,2)+" dB"],
    ["Meets link budget", o.meets_link ? "yes" : "no &mdash; link open"],
    ["Aggregate bandwidth", fmt(o.aggregate_bandwidth_gbps,0)+" Gb/s ("+fmt(o.aggregate_bandwidth_tbps,3)+" Tb/s)"],
    ["Laser electrical power", fmt(o.laser_electrical_mw,1)+" mW ("+fmt(o.laser_power_fraction_pct,0)+" % of total)"],
    ["Driver + TIA power", fmt(o.driver_electrical_mw,1)+" mW"],
    ["Total electrical power", fmt(o.total_electrical_mw,1)+" mW"],
    ["Energy per bit", fmt(o.energy_per_bit_pj,2)+" pJ/bit"],
    ["Meets energy budget", o.meets_energy ? "yes" : "no &mdash; over budget"],
    ["Meets budget (both gates)", o.meets_budget ? "yes" : "no"],
  ];
  $("metrics").innerHTML = "<thead><tr><th>Metric</th><th style='text-align:right'>Value</th></tr></thead><tbody>"
    + rows.map(x=>`<tr><td>${x[0]}</td><td class="num">${x[1]}</td></tr>`).join("") + "</tbody>";

  const v = $("verdict");
  v.style.display = "block";
  v.textContent = "Result: " + String(o.verdict).replace(/ - /g," \u2014 ");
  if(/^Clean/.test(o.verdict)){ v.style.background="#e7f7ee"; v.style.color="#0a7a43"; }
  else if(/^Marginal/.test(o.verdict)){ v.style.background="#fff6e6"; v.style.color="#9a6b00"; }
  else { v.style.background="#fdecea"; v.style.color="#c0392b"; }

  $("nodeline").innerHTML = `Computed on <b>professional Chip Foundry Services</b> compute in ${fmt(r.compute_ms,0)} ms &middot; ${r.steps} sweep steps &middot; <span style="opacity:.8">${r.model}</span>`;
}

// ---- professional flowchart renderer (ported from the site's chat) ----
const escapeHtml = (t) => String(t).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]));
const applyBold = (raw) => escapeHtml(String(raw)).replace(/\*\*(.+?)\*\*/g, "<b>$1</b>");
const renderFlowchart = (jsonStr) => {
    let spec;
    try { spec = JSON.parse(jsonStr); } catch (e) { return `<pre><code>${escapeHtml(jsonStr)}</code></pre>`; }
    const rows = (spec && spec.rows) || [];
    const arrowSvg = '<svg viewBox="0 0 18 30" fill="none"><path d="M9 0 V24" stroke="currentColor" stroke-width="1.6"/><path d="M3 18 L9 26 L15 18" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linejoin="round" stroke-linecap="round"/></svg>';
    const connector = (count) => {
        if (!count || count <= 1) return `<div class="cfs-arrow">${arrowSvg}</div>`;
        let a = '<div class="cfs-arrow-row">';
        for (let k = 0; k < count; k++) a += `<div class="cfs-arrow-col">${arrowSvg}</div>`;
        return a + '</div>';
    };
    const node = (n) => {
        const tone = ['neutral', 'green', 'orange', 'blue'].indexOf(n.tone) >= 0 ? n.tone : 'neutral';
        const sub = n.sub ? `<span class="cfs-node-sub">${applyBold(String(n.sub))}</span>` : '';
        return `<div class="cfs-node ${tone}"><span class="cfs-node-title">${applyBold(String(n.title || ''))}</span>${sub}</div>`;
    };
    let out = '<div class="cfs-flow">';
    let prevType = null, prevCount = 0;
    rows.forEach((r, idx) => {
        if (r.type === 'arrow') { out += connector(prevCount); prevType = 'arrow'; return; }
        if (idx > 0 && r.type !== 'tier' && (prevType === 'nodes' || prevType === 'group')) out += connector(prevCount);
        if (r.type === 'tier') {
            out += '<div class="cfs-tier">';
            out += `<div class="cfs-tier-h">${applyBold(String(r.title || ''))}</div>`;
            out += '<div class="cfs-tier-row">';
            (r.items || []).forEach(n => { out += node(n); });
            out += '</div></div>';
            prevType = 'tier'; prevCount = 0;
            return;
        }
        if (r.type === 'group') {
            out += '<div class="cfs-group"><div class="cfs-group-head">';
            out += `<div class="cfs-group-title">${applyBold(String(r.title || ''))}</div>`;
            if (r.note) out += `<div class="cfs-group-note">${applyBold(String(r.note))}</div>`;
            out += '</div><div class="cfs-group-grid">';
            (r.items || []).forEach(n => { out += node(n); });
            out += '</div>';
            if (r.loop) out += `<div class="cfs-group-loop">${applyBold(String(r.loop))}</div>`;
            out += '</div>';
            prevType = 'group'; prevCount = 1;
            return;
        }
        out += '<div class="cfs-flow-row">';
        (r.items || []).forEach(n => { out += node(n); });
        out += '</div>';
        prevType = 'nodes'; prevCount = (r.items || []).length;
    });
    out += '</div>';
    return out;
};

// ---- minimal, safe markdown -> HTML for KB text ----
function mdToHtml(s){
  if (typeof window.cfsMdToHtml === 'function') {
    return window.cfsMdToHtml(s, typeof renderFlowchart === 'function' ? renderFlowchart : null);
  }
  return String(s || '');
}

function typesetKB(){
  const el = document.getElementById("kbBody");
  if(!el) return;
  if(window.MathJax && MathJax.typesetPromise){ MathJax.typesetPromise([el]).catch(()=>{}); }
  else { setTimeout(typesetKB, 200); }
}

async function loadKB(r){
  const queries = [["Silicon photonics","silicon photonics"], ["Advanced packaging","advanced packaging"]];
  const seen = {};
  const out = [];
  for(const [title,q] of queries){
    try{
      const res = await fetch("/api.php?q=" + encodeURIComponent(q));
      const j = await res.json();
      let txt = (j && j.response) ? j.response.trim() : "";
      if(!txt) continue;
      const key = txt.slice(0,60);
      if(seen[key]) continue; seen[key] = 1;
      out.push(`<div class="kb-block">${mdToHtml(txt)}</div>`);
    }catch(e){ /* KB optional — skip on failure */ }
  }
  if(out.length){
    $("kbBody").innerHTML = out.join("");
    $("kb").style.display = "block"; typesetKB();
  }
}

async function run(){
  const btn = $("run"); btn.disabled = true; btn.textContent = "Running on pool…";
  $("err").style.display = "none";
  const body = {};
  for(const f of fields) body[f] = parseFloat($(f).value);
  body.modulation_format = $("modulation_format").value;
  try{
    const res = await fetch("/edge/photonics", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(body)});
    if(!res.ok) throw new Error("HTTP "+res.status);
    const r = await res.json();
    if(r.error) throw new Error(r.error);
    drawLinkBudget(r); drawRateLoss(r); showMetrics(r);
    loadKB(r);
  }catch(e){
    $("err").style.display = "block";
    $("err").textContent = "Simulation failed: " + e.message + " (the server may be temporarily unavailable — try again).";
  }finally{
    btn.disabled = false; btn.textContent = "Run simulation";
  }
}
$("run").onclick = run;
run();   // run once on load with defaults
</script>
<div style="max-width:1040px;margin:0 auto;padding:0 16px 24px">
<section class="card guide" id="guide">
    <h2>What the simulator calculates</h2>
    <p>An optical link sends data as light. A <b>laser</b> makes the light, a <b>modulator</b> writes data onto it, a fibre carries it and a <b>photodetector</b> turns it back into current. Every part loses some light. Losses are counted in <b>dB</b> and power in <b>dBm</b>, where 0 dBm is 1 mW.</p>
    <h3>1. Power that arrives</h3>
    $$P_{\mathrm{rx}}=P_{\mathrm{laser}}-\left(L_{\mathrm{mod}}+2L_{\mathrm{coupler}}+L_{\mathrm{waveguide}}+L_{\mathrm{fibre}}+L_{\mathrm{WDM}}\right)$$
    <h3>2. Weakest signal the receiver can read</h3>
    $$P_{\mathrm{sens}}=\frac{Q\,i_n\sqrt{0.7\,f_{\mathrm{sym}}}\,(M-1)}{\mathcal{R}}$$
    <p>\(Q\) is set by the allowed error rate (7.03 for one error in \(10^{12}\) bits), \(i_n\) is the amplifier noise, \(f_{\mathrm{sym}}\) the symbol rate, \(M\) the number of light levels and \(\mathcal{R}\) the detector's current per watt. NRZ uses 2 levels and PAM4 uses 4.</p>
    <h3>3. Margin</h3>
    $$\mathrm{margin}=P_{\mathrm{rx}}-P_{\mathrm{sens}}$$
    <p>The link works when the margin is above zero.</p>
    <h3>4. Energy for each bit</h3>
    $$E=\frac{N\,P_{\mathrm{laser}}/\eta}{N\,R_b}+E_{\mathrm{driver}}$$
    <p>\(N\) is the number of wavelengths (colours of light) on one fibre, \(\eta\) the share of electrical power the laser turns into light and \(R_b\) the data rate of one wavelength. Here \(P_{\mathrm{laser}}\) is in milliwatts.</p>

    <h2>Worked example: the page's starting settings</h2>
    <p>A 10 dBm laser, 8 wavelengths at 100 Gb/s each with PAM4, 100 m of fibre, 15% laser efficiency and 1 pJ/bit for the electronics.</p>
    <ol>
      <li>Losses: \(4+3+3+0.02+3=13.02\) dB.</li>
      <li>Received power: \(10-13.02=-3.02\) dBm.</li>
      <li>Sensitivity: \(-10.57\) dBm, so the margin is 7.5 dB.</li>
      <li>Energy: the lasers draw 533 mW and the electronics 800 mW for 800 Gb/s, which is 1.67 pJ/bit.</li>
    </ol>

    <h2>Margin against line rate</h2>
    <p>Faster signals need more light at the receiver, so the margin shrinks.</p>
    <div class="chart"><svg viewBox="0 0 640 350" role="img" aria-label="Link margin falls as the line rate rises. NRZ has more margin than PAM4, and lossier couplers lower it."><line x1="58" x2="620" y1="298.0" y2="298.0" stroke="#333333"/><text x="50" y="302.0" text-anchor="end" font-size="11" fill="#a3a3a3">0</text><line x1="58" x2="620" y1="249.2" y2="249.2" stroke="#333333"/><text x="50" y="253.2" text-anchor="end" font-size="11" fill="#a3a3a3">3</text><line x1="58" x2="620" y1="200.4" y2="200.4" stroke="#333333"/><text x="50" y="204.4" text-anchor="end" font-size="11" fill="#a3a3a3">6</text><line x1="58" x2="620" y1="151.6" y2="151.6" stroke="#333333"/><text x="50" y="155.6" text-anchor="end" font-size="11" fill="#a3a3a3">9</text><line x1="58" x2="620" y1="102.8" y2="102.8" stroke="#333333"/><text x="50" y="106.8" text-anchor="end" font-size="11" fill="#a3a3a3">12</text><line x1="58" x2="620" y1="54.0" y2="54.0" stroke="#333333"/><text x="50" y="58.0" text-anchor="end" font-size="11" fill="#a3a3a3">15</text><text x="58.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">25</text><text x="170.4" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">100</text><text x="320.3" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">200</text><text x="470.1" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">300</text><text x="620.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">400</text><polyline fill="none" stroke="#3987e5" stroke-width="2" points="58.0,126.2 65.5,132.7 73.0,138.1 80.5,142.8 88.0,147.0 95.5,150.7 103.0,154.1 110.5,157.2 117.9,160.0 125.4,162.6 132.9,165.1 140.4,167.3 147.9,169.5 155.4,171.5 162.9,173.4 170.4,175.2 177.9,176.9 185.4,178.6 192.9,180.1 200.4,181.7 207.9,183.1 215.4,184.5 222.9,185.8 230.3,187.1 237.8,188.3 245.3,189.5 252.8,190.7 260.3,191.8 267.8,192.9 275.3,194.0 282.8,195.0 290.3,196.0 297.8,197.0 305.3,197.9 312.8,198.8 320.3,199.7 327.8,200.6 335.3,201.4 342.7,202.3 350.2,203.1 357.7,203.9 365.2,204.6 372.7,205.4 380.2,206.1 387.7,206.9 395.2,207.6 402.7,208.3 410.2,209.0 417.7,209.6 425.2,210.3 432.7,210.9 440.2,211.6 447.7,212.2 455.1,212.8 462.6,213.4 470.1,214.0 477.6,214.6 485.1,215.2 492.6,215.7 500.1,216.3 507.6,216.8 515.1,217.4 522.6,217.9 530.1,218.4 537.6,219.0 545.1,219.5 552.6,220.0 560.1,220.5 567.5,220.9 575.0,221.4 582.5,221.9 590.0,222.4 597.5,222.8 605.0,223.3 612.5,223.7 620.0,224.2"/><line x1="58" x2="74" y1="18" y2="18" stroke="#3987e5" stroke-width="3"/><text x="79" y="22" font-size="12" fill="#a3a3a3">PAM4</text><polyline fill="none" stroke="#199e70" stroke-width="2" points="58.0,73.1 65.5,79.6 73.0,85.0 80.5,89.7 88.0,93.9 95.5,97.6 103.0,101.0 110.5,104.0 117.9,106.9 125.4,109.5 132.9,111.9 140.4,114.2 147.9,116.4 155.4,118.4 162.9,120.3 170.4,122.1 177.9,123.8 185.4,125.5 192.9,127.0 200.4,128.5 207.9,130.0 215.4,131.3 222.9,132.7 230.3,134.0 237.8,135.2 245.3,136.4 252.8,137.6 260.3,138.7 267.8,139.8 275.3,140.8 282.8,141.9 290.3,142.8 297.8,143.8 305.3,144.8 312.8,145.7 320.3,146.6 327.8,147.4 335.3,148.3 342.7,149.1 350.2,149.9 357.7,150.7 365.2,151.5 372.7,152.3 380.2,153.0 387.7,153.7 395.2,154.4 402.7,155.1 410.2,155.8 417.7,156.5 425.2,157.2 432.7,157.8 440.2,158.4 447.7,159.1 455.1,159.7 462.6,160.3 470.1,160.9 477.6,161.5 485.1,162.0 492.6,162.6 500.1,163.2 507.6,163.7 515.1,164.3 522.6,164.8 530.1,165.3 537.6,165.8 545.1,166.3 552.6,166.8 560.1,167.3 567.5,167.8 575.0,168.3 582.5,168.8 590.0,169.2 597.5,169.7 605.0,170.2 612.5,170.6 620.0,171.1"/><line x1="168" x2="184" y1="18" y2="18" stroke="#199e70" stroke-width="3"/><text x="189" y="22" font-size="12" fill="#a3a3a3">NRZ</text><polyline fill="none" stroke="#d95926" stroke-width="2" points="58.0,175.0 65.5,181.5 73.0,186.9 80.5,191.6 88.0,195.8 95.5,199.5 103.0,202.9 110.5,206.0 117.9,208.8 125.4,211.4 132.9,213.9 140.4,216.1 147.9,218.3 155.4,220.3 162.9,222.2 170.4,224.0 177.9,225.7 185.4,227.4 192.9,228.9 200.4,230.5 207.9,231.9 215.4,233.3 222.9,234.6 230.3,235.9 237.8,237.1 245.3,238.3 252.8,239.5 260.3,240.6 267.8,241.7 275.3,242.8 282.8,243.8 290.3,244.8 297.8,245.8 305.3,246.7 312.8,247.6 320.3,248.5 327.8,249.4 335.3,250.2 342.7,251.1 350.2,251.9 357.7,252.7 365.2,253.4 372.7,254.2 380.2,254.9 387.7,255.7 395.2,256.4 402.7,257.1 410.2,257.8 417.7,258.4 425.2,259.1 432.7,259.7 440.2,260.4 447.7,261.0 455.1,261.6 462.6,262.2 470.1,262.8 477.6,263.4 485.1,264.0 492.6,264.5 500.1,265.1 507.6,265.6 515.1,266.2 522.6,266.7 530.1,267.2 537.6,267.8 545.1,268.3 552.6,268.8 560.1,269.3 567.5,269.7 575.0,270.2 582.5,270.7 590.0,271.2 597.5,271.6 605.0,272.1 612.5,272.5 620.0,273.0"/><line x1="278" x2="294" y1="18" y2="18" stroke="#d95926" stroke-width="3"/><text x="299" y="22" font-size="12" fill="#a3a3a3">PAM4, 3 dB couplers</text><circle cx="170.4" cy="175.2" r="4" fill="#3987e5"><title>Starting settings: 7.5 dB</title></circle><text x="339.0" y="342" text-anchor="middle" font-size="12" fill="#a3a3a3">Line rate per wavelength (Gb/s)</text><text transform="translate(16 176.0) rotate(-90)" text-anchor="middle" font-size="12" fill="#a3a3a3">Link margin (dB)</text></svg></div>
    <details><summary>Show the chart values</summary><div class="tbl"><table><thead><tr><th>Line rate</th><th>PAM4</th><th>NRZ</th><th>PAM4, 3 dB couplers</th></tr></thead><tbody><tr><td>25 Gb/s</td><td>10.6 dB</td><td>13.8 dB</td><td>7.6 dB</td></tr><tr><td>50 Gb/s</td><td>9.1 dB</td><td>12.3 dB</td><td>6.1 dB</td></tr><tr><td>100 Gb/s</td><td>7.5 dB</td><td>10.8 dB</td><td>4.5 dB</td></tr><tr><td>200 Gb/s</td><td>6.0 dB</td><td>9.3 dB</td><td>3.0 dB</td></tr><tr><td>300 Gb/s</td><td>5.2 dB</td><td>8.4 dB</td><td>2.2 dB</td></tr><tr><td>400 Gb/s</td><td>4.5 dB</td><td>7.8 dB</td><td>1.5 dB</td></tr></tbody></table></div></details>

    <h2>The three presets compared</h2>
    <div class="tbl"><table>
      <thead><tr><th>Preset</th><th>Loss</th><th>Received</th><th>Margin</th><th>Energy per bit</th><th>Result</th></tr></thead>
      <tbody>
<tr><td>Co-packaged optics</td><td>13.0 dB</td><td>-3.0 dBm</td><td>7.5 dB</td><td>1.67 pJ</td><td>Closes with room to spare</td></tr>
<tr><td>Aggressive DWDM</td><td>9.6 dB</td><td>3.4 dBm</td><td>13.4 dB</td><td>1.20 pJ</td><td>Closes with room to spare</td></tr>
<tr><td>Long reach 2 km</td><td>13.6 dB</td><td>0.4 dBm</td><td>14.2 dB</td><td>2.67 pJ</td><td>Closes with room to spare</td></tr>
      </tbody>
    </table></div>

    <h2>What changes the answer</h2>
    <ul>
      <li><b>NRZ instead of PAM4</b> at the same data rate: margin rises from 7.5 to 10.8 dB.</li>
      <li><b>Twice the line rate</b> (200 Gb/s): margin falls to 6.0 dB, and energy per bit falls to 1.33 pJ.</li>
      <li><b>Worse couplers</b> (3 dB each): margin falls to 4.5 dB.</li>
      <li><b>Half the laser power</b> (7 dBm): margin falls to 4.5 dB, and energy per bit to 1.33 pJ.</li>
      <li><b>A laser twice as efficient</b> (30%): energy per bit falls to 1.33 pJ.</li>
      <li><b>2 km of fibre</b>: margin barely moves, to 7.2 dB, because fibre loses very little.</li>
    </ul>

    <h2>Limits of this model</h2>
    <ul>
      <li>It ignores dispersion, crosstalk between wavelengths, laser noise, reflections and temperature drift. A real design holds margin back for these.</li>
      <li>Error-correcting codes are not modelled. The target error rate is used as it stands.</li>
      <li>Energy counts the lasers, driver and amplifier only, not the data conversion circuits or heaters.</li>
      <li>It is for learning the trends, not for signing off a link.</li>
    </ul>

    <h2>Questions</h2>
    <details><summary>Why use light instead of copper?</summary><p>Copper loses far more signal per metre at high data rates. Fibre loses very little over data-centre distances.</p></details>
    <details><summary>What does co-packaged optics mean?</summary><p>The optical parts sit in the same package as the switch or processor, so the electrical path to them is very short.</p></details>
    <details><summary>Why is the modulator often the largest loss?</summary><p>With these settings it loses 4 dB, more than any other single part, so it is the first thing to improve.</p></details>
    <p>Related simulators: <a href="/serdes">SerDes</a>, <a href="/chiplet">chiplets</a> and <a href="/interconnect">interconnect</a>.</p>
    <p class="byline">Published by Chip Foundry Services LLC. Figures are this simulator's own outputs on 23 December 2026. Found an error? <a href="/contact/">Contact us</a>.</p>
    <h2>About the Author</h2>
    <p><b>Kun Liu</b>, Chief Executive Officer, Chip Foundry Services LLC. He earned a four-year bachelor's degree in Automation from Harbin University of Science and Technology and has worked in the semiconductor industry for more than 22 years, from 2004 to 2026.</p>
    <p>Kun Liu writes and oversees the technical content on this site, drawing on more than two decades of hands-on work in the semiconductor industry.</p>
  </section>
<script>document.addEventListener("DOMContentLoaded",function(){if(window.renderMathInElement)renderMathInElement(document.getElementById("guide"),{delimiters:[{left:"$$",right:"$$",display:true},{left:"\\(",right:"\\)",display:false}],throwOnError:false});});</script>
</div>
<div class="cfs2-ad"><ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-9945226907839992" data-ad-slot="9559415841" data-ad-format="auto" data-full-width-responsive="true"></ins><script>window.addEventListener("load",function(){(adsbygoogle = window.adsbygoogle || []).push({});});</script></div><footer class="cfs2-ftr">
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
<script id="cfs-math">
/* cfs-math: show formulas and variables as KaTeX, including SVG labels and text added after load */
(function(){
const R = String.raw;
const MORE = {
 "MRR = kp × P × V": R`\mathrm{MRR}=k_p\times P\times V`,
 "kp = Preston coefficient (Pa⁻¹)": R`k_p=\text{Preston coefficient }(\mathrm{Pa^{-1}})`,
 "P = contact pressure (Pa)": R`P=\text{contact pressure (Pa)}`,
 "V = relative velocity (m/s)": R`V=\text{relative velocity (m/s)}`,
 "Dishing ∝ trench width × pad compliance": R`\text{Dishing}\propto\text{trench width}\times\text{pad compliance}`,
 "Erosion ∝ effective pattern density": R`\text{Erosion}\propto\text{effective pattern density}`,
 "AI = 295 ops/byte": R`AI=295\ \text{ops/byte}`,
 "ridge point: 990T / 3.35T = 295 ops/byte": R`\text{ridge point: }990\,\mathrm{T}/3.35\,\mathrm{T}=295\ \text{ops/byte}`,
 "5. Compute O = softmax(S) × V": R`\text{5. Compute }O=\mathrm{softmax}(S)\times V`,
 "dynamic power ∝ capacitance × voltage² × frequency × activity": R`\text{dynamic power}\propto\text{capacitance}\times\text{voltage}^2\times\text{frequency}\times\text{activity}`,
 "AI = useful FLOPs / bytes from DRAM": R`AI=\text{useful FLOPs}/\text{bytes from DRAM}`,
 "ridge = 20 FLOP/B": R`\text{ridge}=20\ \text{FLOP/B}`,
 "1. Drive BL=1, BL̄=0 (or inverse)": R`\text{1. Drive }BL=1,\ \overline{BL}=0\text{ (or inverse)}`
};
/* whole strings (formula boxes and labels) */
const FULL = {
 "H(cov) = cov1-locality": R`H(\mathrm{cov})=\mathrm{cov}^{\,1-\mathrm{locality}}`,
 "cov = capacity / working set": R`\mathrm{cov}=\text{capacity}/\text{working set}`,
 "= tL1 + (1-H1)·tL2 + (1-H2)·tL3 + (1-H3)·tmem": R`=t_{L1}+(1-H_1)\,t_{L2}+(1-H_2)\,t_{L3}+(1-H_3)\,t_{\mathrm{mem}}`,
 "(1-H3)·API": R`(1-H_3)\cdot\mathrm{API}`,
 "= API·(Average Memory Access Timecyc-tL1)/MLP": R`=\mathrm{API}\cdot(\mathrm{AMAT}_{\mathrm{cyc}}-t_{L1})/\mathrm{MLP}`,
 "clock·API·(1-H3)·line": R`\text{clock}\cdot\mathrm{API}\cdot(1-H_3)\cdot\text{line}`,
 "tL1": R`t_{L1}`, "(1-H1)·tL2": R`(1-H_1)\,t_{L2}`, "(1-H2)·tL3": R`(1-H_2)\,t_{L3}`, "(1-H3)·tmem": R`(1-H_3)\,t_{\mathrm{mem}}`,
 "W": "W", "N": "N", "S": "S", "B": "B", "J": "J", "Q": "Q", "R": "R", "D": "D",
 "W/line": R`W/\text{line}`,
 "D0": "D_0",
 "Y = (1 + A·D0/alpha)-alpha": R`Y=(1+AD_0/\alpha)^{-\alpha}`,
 "Y = (1 + A · D0 / α)-α": R`Y=(1+AD_0/\alpha)^{-\alpha}`,
 "Y = exp(-A · D0)": R`Y=\exp(-AD_0)`,
 "σ": R`\sigma`, "√(2D)·σ": R`\sqrt{2D}\,\sigma`, "√(2·ln N)·σ": R`\sqrt{2\ln N}\,\sigma`, "√D": R`\sqrt{D}`, "√(2D)": R`\sqrt{2D}`,
 "≈ 14.07·rms + DJ": R`\approx 14.07\cdot\mathrm{rms}+\mathrm{DJ}`,
 "skew + jitter": R`\text{skew}+\text{jitter}`,
 "TIM1": R`\text{TIM1}`, "TIM2": R`\text{TIM2}`,
 "theta_JA": R`\theta_{JA}`, "θ_JA": R`\theta_{JA}`,
 "Tj = coolant_inlet + Q·theta_JA": R`T_j=T_{\mathrm{inlet}}+Q\,\theta_{JA}`,
 "Tj = T_ambient + P·θ_JA": R`T_j=T_{\mathrm{amb}}+P\,\theta_{JA}`,
 "Tj = ambient + θJA × Ptotal": R`T_j=T_{\mathrm{amb}}+\theta_{JA}P_{\mathrm{total}}`,
 "Tj = Tamb + P · (Rjc + RTIM1 + Rlid + RTIM2 + Rsink)": R`T_j=T_{\mathrm{amb}}+P\,(R_{jc}+R_{\mathrm{TIM1}}+R_{\mathrm{lid}}+R_{\mathrm{TIM2}}+R_{\mathrm{sink}})`,
 "Tj": "T_j", "Tj_max": R`T_{j,\max}`,
 "J = I / (w·t)": R`J=I/(wt)`,
 "MTTF = A·J−n·exp(Ea/kT)": R`\mathrm{MTTF}=A\,J^{-n}\exp(E_a/kT)`,
 "J·L": R`J\cdot L`, "Jmax(T)": R`J_{\max}(T)`, "J−n": R`J^{-n}`,
 "S×S": R`S\times S`, "naive / FA": R`\text{naive}/\text{FA}`,
 "S / (2·head_dim)": R`S/(2\,d_{\mathrm{head}})`,
 "4·B·head_dim·bytes": R`4\,B\,d_{\mathrm{head}}\cdot\text{bytes}`,
 "Bytes = 2 × L × Nkv × dhead × S × B × belem": R`\text{Bytes}=2\times L\times N_{kv}\times d_{\mathrm{head}}\times S\times B\times b_{\mathrm{elem}}`,
 "Nkv": R`N_{kv}`,
 "R = k1 · λ / NA": R`R=k_1\lambda/\mathrm{NA}`, "DOF = k2 · λ / NA2": R`\mathrm{DOF}=k_2\lambda/\mathrm{NA}^2`,
 "k / N": R`k/N`, "N / (capacity·k)": R`N/(\text{capacity}\cdot k)`,
 "capacity = capacity_factor · tokens·k / N": R`\text{capacity}=\text{capacity factor}\cdot\text{tokens}\cdot k/N`,
 "num_gpus = TP × PP × DP": R`\text{GPUs}=TP\times PP\times DP`,
 "(PP−1)/(micro-batches+PP−1)": R`(PP-1)/(\text{micro-batches}+PP-1)`,
 "6 × params × tokens": R`6\times\text{params}\times\text{tokens}`,
 "pJ/bit": R`\text{pJ/bit}`,
 "⟨L⟩ ∝ N(p−0.5)": R`\langle L\rangle\propto N^{\,p-0.5}`,
 "supply ∝ (core area / pitch) × signal layers": R`\text{supply}\propto(\text{core area}/\text{pitch})\times\text{signal layers}`,
 "activity × C × V² × f": R`\text{activity}\times C\times V^2\times f`,
 "Pdyn = α · Ceff · Vdd2 · f": R`P_{\mathrm{dyn}}=\alpha\,C_{\mathrm{eff}}V_{dd}^2 f`,
 "Vth": R`V_{th}`, "Isub ∝ exp(-q Vth / n kB T)": R`I_{\mathrm{sub}}\propto\exp(-qV_{th}/nk_BT)`,
 "16 / group_size": R`16/\text{group size}`,
 "SQNR ≈ 6.02·bits + 1.76 − 20·log₁₀(crest)": R`\mathrm{SQNR}\approx 6.02\cdot\text{bits}+1.76-20\log_{10}(\text{crest})`,
 "ΔVth ∝ t0.16": R`\Delta V_{th}\propto t^{0.16}`, "(Vov/tox)": R`(V_{ov}/t_{ox})`,
 "√(activity × frequency × time)": R`\sqrt{\text{activity}\times\text{frequency}\times\text{time}}`,
 "Vds4": R`V_{ds}^4`, "MTTF ∝ Eox−40": R`\mathrm{MTTF}\propto E_{ox}^{-40}`,
 "R/b": R`R/b`, "baud/2": R`\text{baud}/2`,
 "IL = reach·(kskin√f + kdielf)": R`IL=\text{reach}\cdot(k_{\mathrm{skin}}\sqrt{f}+k_{\mathrm{diel}}f)`,
 "Vtx·10-IL/20": R`V_{tx}\cdot10^{-IL/20}`, "swing/(levels-1)": R`\text{swing}/(\text{levels}-1)`,
 "Q = half-eye / noise": R`Q=\text{half-eye}/\text{noise}`,
 "BER = ½ erfc(Q/√2)": R`\mathrm{BER}=\tfrac12\,\mathrm{erfc}(Q/\sqrt2)`,
 "20·log10(Q / Qreq)": R`20\log_{10}(Q/Q_{\mathrm{req}})`,
 "gamma+1": R`\gamma+1`, "E = (1 - alphagamma+1) / (1 - alpha)": R`E=(1-\alpha^{\gamma+1})/(1-\alpha)`, "1/(1-alpha)": R`1/(1-\alpha)`,
 "Vmin": R`V_{\min}`, "β = IPD / IPG": R`\beta=I_{PD}/I_{PG}`,
 "params×bytes / GPUs": R`\text{params}\times\text{bytes}/\text{GPUs}`,
 "C = A × B": R`C=A\times B`,
 /* diagram and knowledge-base labels */
 "MRR = Kp · P · V removal rate": R`\mathrm{MRR}=K_p\,P\,V\ \text{removal rate}`,
 "Oxide kp ≈ 1–5 × 10⁻¹³ Pa⁻¹": R`\text{Oxide }k_p\approx 1\text{–}5\times10^{-13}\ \mathrm{Pa^{-1}}`,
 "Cu kp ≈ 1–5 × 10⁻¹² Pa⁻¹ (10× higher)": R`\text{Cu }k_p\approx 1\text{–}5\times10^{-12}\ \mathrm{Pa^{-1}}\ (10\times\text{ higher})`,
 "Sommerfeld number (ηV/P)": R`\text{Sommerfeld number }(\eta V/P)`,
 "Real contact area ∝ P / (E* × σ_asperity)": R`\text{Real contact area}\propto P/(E^*\sigma_{\mathrm{asperity}})`,
 "Δt ≈ ΔV / (dV/dt at threshold)": R`\Delta t\approx\Delta V/(dV/dt\text{ at threshold})`,
 "stack yield Y_stack →": R`\text{stack yield }Y_{\mathrm{stack}}\rightarrow`,
 "Y_stack = Y_die^N — untested dies make this curve the plan; KGD screening is how you avoid living on it": R`Y_{\mathrm{stack}}=Y_{\mathrm{die}}^{N}\text{: untested dies make this curve the plan; KGD screening avoids it}`,
 "T_avg = T_hit + (1−h) × T_miss — temporal locality (data reused) + spatial locality (sequential access)": R`T_{\mathrm{avg}}=T_{\mathrm{hit}}+(1-h)\,T_{\mathrm{miss}}\text{: temporal locality (data reused) and spatial locality (sequential access)}`,
 "4n²d / (4n²d + 8nd²)": R`4n^2d/(4n^2d+8nd^2)`,
 "Ystack ≈ Ybase × Ybond × Ytest × (Ycore)ᴺ": R`Y_{\mathrm{stack}}\approx Y_{\mathrm{base}}Y_{\mathrm{bond}}Y_{\mathrm{test}}\,(Y_{\mathrm{core}})^N`,
 "gate W_g·x": R`\text{gate }W_g\cdot x`,
 "y = g2·E2(x) + g5·E5(x)": R`y=g_2E_2(x)+g_5E_5(x)`,
 "L_aux = N · Σ_e f_e·P_e": R`L_{\mathrm{aux}}=N\sum_e f_eP_e`,
 "f_e = token fraction routed to e, P_e = mean gate prob": R`f_e=\text{token fraction routed to }e,\ P_e=\text{mean gate probability}`,
 "capacity C = capacity_factor · (tokens/batch)/N": R`\text{capacity }C=\text{capacity factor}\cdot(\text{tokens/batch})/N`,
 "Resolution: CD = k₁ · ( λ / NA )": R`\text{Resolution: }CD=k_1(\lambda/\mathrm{NA})`,
 "where NA = n · sin(θ) [n = fluid refractive index]": R`\text{where }\mathrm{NA}=n\sin\theta\ (n=\text{fluid refractive index})`,
 "Optical gain: NA = n·sin θ. Manufacturing cost: a tightly controlled dynamic liquid boundary at every exposure field.": R`\text{Optical gain: }\mathrm{NA}=n\sin\theta\text{. Cost: a controlled liquid boundary at every exposure field.}`,
 "Y ≈ e^(−D₀A)": R`Y\approx e^{-D_0A}`,
 "D₀ = defects / cm²": R`D_0=\text{defects}/\mathrm{cm^2}`,
 "arithmetic intensity · FLOP/byte": R`\text{arithmetic intensity, FLOP/byte}`
};
MORE["Pdyn = α Cclk V² f"] = String.raw`P_{\mathrm{dyn}}=\alpha\,C_{\mathrm{clk}}V^2 f`;
MORE['Y_stack = Y_die^N'] = String.raw`Y_{\mathrm{stack}}=Y_{\mathrm{die}}^{\,N}`;
MORE['ΔV_stack ≈ I·ΣR_nTSV,k'] = String.raw`\Delta V_{\mathrm{stack}}\approx I\cdot\sum_k R_{\mathrm{nTSV},k}`;
MORE['T_avg = T_hit + (1−h) × T_miss'] = String.raw`T_{\mathrm{avg}}=T_{\mathrm{hit}}+(1-h)\times T_{\mathrm{miss}}`;
MORE['Y_stack ≈ Y_base × Y_bond × Y_test × (Y_core)^N'] = String.raw`Y_{\mathrm{stack}}\approx Y_{\mathrm{base}}\,Y_{\mathrm{bond}}\,Y_{\mathrm{test}}\,(Y_{\mathrm{core}})^N`;
MORE['ΔV = I·R_grid falls 5 to 10×'] = String.raw`\Delta V=I\cdot R_{\mathrm{grid}}\ \text{falls 5 to 10}\times`;
MORE['Vg > Vth (ON)'] = String.raw`V_g>V_{th}\ \text{(ON)}`;
MORE['CD = k₁ λ / NA'] = String.raw`CD=k_1\,\lambda/\mathrm{NA}`;
MORE['NA = n sin θ, where n is the refractive index of the fluid'] = String.raw`\mathrm{NA}=n\sin\theta,\ \text{where } n \text{ is the refractive index of the fluid}`;
MORE['NA = n sin θ. The price is a tightly controlled liquid boundary at every exposure field.'] = String.raw`\mathrm{NA}=n\sin\theta\text{. The price is a tightly controlled liquid boundary at every exposure field.}`;
MORE['C = εA / d'] = String.raw`C=\varepsilon A/d`;
MORE['E = ½CV²'] = String.raw`E=\tfrac{1}{2}CV^2`;
MORE['y = g2·E2(x) + g5·E5(x)'] = String.raw`y=g_2E_2(x)+g_5E_5(x)`;
MORE['L_aux = N · Σ_e f_e·P_e'] = String.raw`L_{\mathrm{aux}}=N\sum_e f_e\,P_e`;
MORE['each clock: sum += W × a'] = String.raw`\text{each clock: sum} \mathrel{+}= W\times a`;
Object.assign(FULL, MORE);
/* plain words for internal identifiers */
const WORDS = {clock_tree_skew_jitter:"Clock-tree skew and jitter model", datacenter_cooling_loop:"Data-center cooling model", silicon_photonics_link_budget:"Silicon photonics link budget model", package_thermal_warpage:"Package thermal and warpage model", capacity_factor:"capacity factor", seq_len:"sequence length"};
const G = {"α":"\\alpha","β":"\\beta","γ":"\\gamma","ζ":"\\zeta","η":"\\eta","θ":"\\theta","κ":"\\kappa","λ":"\\lambda","μ":"\\mu","ρ":"\\rho","σ":"\\sigma","τ":"\\tau","φ":"\\phi"};
/* tokens inside running text: [pattern, tex] ; first match at the earliest position wins */
const T = [
 [/\bR = ([\d.]+) °C\/W/, m=>`R=${m[1]}\\ {}^{\\circ}\\mathrm{C/W}`], [/\bs = (\d[\d.]*\d|\d)(?![\d])/, m=>`s=${m[1]}`], [/dose-to-clear = ([\d.]*\d)/, m=>`\\text{dose-to-clear}=${m[1]}`],
 [/MTTF = t_ref\*\(J_ref\/J\)\^n\*exp\(\(Ea\/k\)\(1\/T-1\/T_ref\)\)/, R`\mathrm{MTTF}=t_{\mathrm{ref}}(J_{\mathrm{ref}}/J)^n\exp\!\left[(E_a/k)(1/T-1/T_{\mathrm{ref}})\right]`],
 [/E\[tokens\]=\(1-a\^\(g\+1\)\)\/\(1-a\)/, R`E[\text{tokens}]=(1-a^{g+1})/(1-a)`],
 [/1\/\(jωC\)/, R`1/(j\omega C)`], [/CV²\/2/, R`CV^2/2`], [/Q = C × V/, R`Q=C\times V`], [/CD = k_1 · lambda \/ NA/, R`CD=k_1\lambda/\mathrm{NA}`],
 [/k1·λ\/NA/, R`k_1\lambda/\mathrm{NA}`], [/ρ_IO ∝ 1\/p²/, R`\rho_{IO}\propto 1/p^2`], [/ρ ?\/ ?ρ₀/, R`\rho/\rho_0`],
 [/\(1-H([123])\)·t_(L2|L3|mem)/, m=>`(1-H_${m[1]})\\,t_{\\mathrm{${m[2]}}}`],
 [/\bt_(L[123]|mem|ref|hit|miss)\b/, m=>`t_{\\mathrm{${m[1]}}}`],
 [/\bd_(model|ff|k|head)\b/, m=>`d_{\\mathrm{${m[1]}}}`],
 [/(?:θ_JA|theta_JA|θJA)/, R`\theta_{JA}`],
 [/Tj[_,]?max\b/, R`T_{j,\max}`], [/\bTj\b/, "T_j"], [/\bf_max\b/, R`f_{\max}`],
 [/ΔVth\b/, R`\Delta V_{th}`], [/ΔCTE/, R`\Delta\mathrm{CTE}`], [/Δ([VTIt])\b/, m=>`\\Delta ${m[1]}`], [/Δ(?=\s?[\d.]|\s?threshold)/, R`\Delta`],
 [/\bId-(Vgs|Vds)\b/, m=>`I_d\\text{-}V_{${m[1].slice(1)}}`], [/\bIon\/Ioff\b/, R`I_{\mathrm{on}}/I_{\mathrm{off}}`],
 [/\b([VE])(th0|th|dd|gs|ds|tn|tp|t0|ox|min)\b/, m=>({th0:`V_{th0}`,min:`${m[1]}_{\\min}`}[m[2]]||`${m[1]}_{${m[2]}}`)],
 [/\bEa\b/, "E_a"], [/\bLg\b/, "L_g"], [/\bVg = 0(?![\d.])/, "V_g=0"], [/\bD[₀0](?![\w])/, "D_0"], [/R₂₀/, R`R_{\theta JA}`],
 [/\blog([₁][₀]|[₂])/, m=>m[1]==="₂"?R`\log_2`:R`\log_{10}`],
 [/10\^(-?\d+)/, m=>`10^{${m[1]}}`],
 [/\bO\((√?)([A-Za-z]+)(²|\^2)?\)/, m=>`O(${m[1]?"\\sqrt{":""}${m[2].length>1?"\\text{"+m[2]+"}":m[2]}${m[1]?"}":""}${m[3]?"^2":""})`],
 [/√cycles/, R`\sqrt{\text{cycles}}`],
 [/\bN\s?[x×]\s?N\b/, R`N\times N`], [/\bN(?:²|\^2)/, "N^2"], [/12·d²·L/, R`12\,d^2L`], [/6·N·20N/, R`6\cdot N\cdot 20N`], [/Q·Kᵀ/, R`QK^{T}`], [/Q × K\^T/, R`Q\times K^{T}`],
 [/(?<![A-Za-z])V²/, "V^2"],
 [/P_dyn ~ V\^2/, R`P_{\mathrm{dyn}}\sim V^2`], [/e\^0\b/, "e^0"], [/gamma=(\d+) alpha=([\d.]+)/, m=>`\\gamma=${m[1]},\\ \\alpha=${m[2]}`],
 [/\b([BbkQnSγsg])\s?(=|≈|≥)\s?(-?\d[\d.,]*(?:e-?\d+)?)/, m=>`${G[m[1]]||m[1]}${m[2]==="="?"=":m[2]==="≈"?"\\approx ":"\\ge "}${m[3].replace(/[.,]$/,"").replace(/e(-?\d+)/,(q,e)=>"\\times10^{"+Number(e)+"}")}${/[.,]$/.test(m[3])?m[3].slice(-1):""}`],
 [/(\d+(?:\.\d+)?)\s?σ/, m=>`${m[1]}\\sigma`], [/J·L\b/, R`J\cdot L`],
 [/[αβγζηθκλμρστφ](?![A-Za-zΩ])/, m=>G[m[0]]]
];
const SKIP = "script,style,pre,textarea,input,select,option,.katex,[data-cm],.api,#guide,header,nav,footer,title";
const norm = s => s.replace(/\s+/g," ").trim();
function parts(s){
  const out=[]; let rest=s, hit=false;
  for(let i=0;i<60 && rest;i++){
    let best=null;
    for(const [re,tex] of T){ const m=re.exec(rest); if(m && (!best || m.index<best.m.index)) best={m,tex}; }
    if(!best) break;
    hit=true;
    if(best.m.index) out.push({t:rest.slice(0,best.m.index)});
    out.push({x: typeof best.tex==="function" ? best.tex(best.m) : best.tex, raw:best.m[0]});
    rest=rest.slice(best.m.index+best.m[0].length);
  }
  if(rest) out.push({t:rest});
  return hit?out:null;
}
function span(tex){ const s=document.createElement("span"); s.setAttribute("data-cm",""); katex.render(tex,s,{throwOnError:false,output:"html",strict:"ignore"}); return s; }
const esc = s => s.replace(/\\/g,"").replace(/([#$%&_{}])/g,"\\$1").replace(/\^/g,"\\^{}").replace(/~/g,"\\~{}");
function svgText(t){
  if(t.closest("[data-cm]") || t.id) return;
  const s=norm(t.textContent); if(!s) return;
  let tex=FULL[s];
  if(!tex){ const p=parts(s); if(!p) return; tex=p.map(q=>q.x!==undefined?q.x:"\\text{"+esc(q.t)+"}").join(""); }
  const cs=getComputedStyle(t), a=cs.textAnchor, size=parseFloat(cs.fontSize)||11;
  const x=t.x.baseVal.length?t.x.baseVal[0].value:0, y=t.y.baseVal.length?t.y.baseVal[0].value:0, w=900;
  const fit=()=>{ const n=d.firstChild && d.firstChild.offsetWidth; if(!n) return; const v=Math.ceil(n)+2; f.setAttribute("width",v); f.setAttribute("x", a==="end"?x-v:a==="middle"?x-v/2:x); };
  const NS="http://www.w3.org/2000/svg";
  const g=document.createElementNS(NS,"g"); g.setAttribute("data-cm","");
  if(t.getAttribute("transform")) g.setAttribute("transform",t.getAttribute("transform"));
  const f=document.createElementNS(NS,"foreignObject");
  f.setAttribute("x", a==="end"?x-w:a==="middle"?x-w/2:x); f.setAttribute("y", y-size*1.2);
  f.setAttribute("width",w); f.setAttribute("height",size*2); f.style.overflow="visible"; f.style.pointerEvents="none";
  const d=document.createElement("div");
  d.style.cssText=`white-space:nowrap;line-height:1.35;font-size:${size}px;font-weight:${cs.fontWeight};color:${cs.fill};text-align:${a==="end"?"right":a==="middle"?"center":"left"}`;
  const k=span(tex); k.firstChild && (k.firstChild.style.fontSize="1em");
  d.appendChild(k); f.appendChild(d); g.appendChild(f);
  t.replaceWith(g);
  d.firstChild.style.display="inline-block"; fit(); document.fonts && document.fonts.ready.then(fit);
}
function textNode(n){
  const e=n.parentElement; if(!e || e.closest(SKIP) || e.closest("svg") || e.closest("code")) return;
  let s=n.nodeValue; if(!s.trim()) return;
  for(const k in WORDS) if(s.includes(k)) s=s.split(k).join(WORDS[k]);
  const full=FULL[norm(s)];
  if(full && norm(s).length>2){ n.replaceWith(span(full)); return; }
  const p=parts(s);
  if(!p){ if(s!==n.nodeValue) n.nodeValue=s; return; }
  const frag=document.createDocumentFragment();
  p.forEach(q=>frag.appendChild(q.x!==undefined?span(q.x):document.createTextNode(q.t)));
  /* keep flex and grid rows from splitting one sentence into columns */
  const wrap=document.createElement("span"); wrap.setAttribute("data-cm",""); wrap.appendChild(frag);
  n.replaceWith(wrap);
}
function run(root){
  if(!root.isConnected) return;
  if(root.nodeType===3){ textNode(root); return; }
  if(root.nodeType!==1 || root.closest(SKIP)) return;
  const pick=sel=>[...(root.matches(sel)?[root]:[]),...root.querySelectorAll(sel)];
  pick("code").forEach(c=>{ if(c.closest(SKIP)) return; const s=norm(c.textContent), tex=FULL[s]; if(tex) c.replaceWith(span(tex)); else if(WORDS[s]) c.textContent=WORDS[s]; });
  root.querySelectorAll("sub,sup").forEach(x=>{ const h=x.parentElement; if(!h||!h.isConnected||h.closest(SKIP)||h.closest("code")) return; const tex=FULL[norm(h.textContent)]; if(tex) h.replaceChildren(span(tex)); });
  pick("sub,sup").forEach(x=>{ if(!x.isConnected||x.closest(SKIP)||x.closest("code,svg")) return; const p=x.previousSibling; if(!p||p.nodeType!==3) return; const m=p.nodeValue.match(/([A-Za-zα-ωΔ]{1,4})$/); if(!m) return; const v=x.textContent.trim(); if(!v||v.length>10||!/^[\w.,+\-−]+$/.test(v)) return; const base=[...m[1]].map(c=>G[c]?G[c]+" ":c==="Δ"?"\\Delta ":c).join(""); const sup=x.tagName==="SUP"; const sub=v.length>1&&!/^[-−+]?[\d.]+$/.test(v)?"\\mathrm{"+v+"}":v.replace("−","-"); p.nodeValue=p.nodeValue.slice(0,-m[1].length); x.replaceWith(span(base+(sup?"^{":"_{")+sub+"}")); });
  pick("svg text").forEach(t=>{ if(!t.closest("script,style,.katex,#guide,header,nav,footer")) svgText(t); });
  const w=document.createTreeWalker(root,NodeFilter.SHOW_TEXT), list=[]; let n; while(n=w.nextNode()) list.push(n);
  list.forEach(n=>{ if(n.isConnected) textNode(n); });
}
function start(){
  if(!window.katex) return;
  const css=document.createElement("style");
  css.textContent="#kbBody svg{overflow:hidden}.kb-tablewrap{overflow-x:auto;max-width:100%;position:relative}#kbBody .katex-display{overflow-x:auto;overflow-y:hidden;position:relative}#kbBody{min-width:0;max-width:100%}#kbBody .katex{position:relative}";
  document.head.appendChild(css);
  const opts={childList:true,subtree:true,characterData:true};
  let queue=new Set(), waiting=false;
  const ob=new MutationObserver(ms=>{
    ms.forEach(m=>{ if(m.type==="characterData") queue.add(m.target); else m.addedNodes.forEach(n=>queue.add(n)); });
    if(!waiting){ waiting=true; setTimeout(flush,30); }
  });
  function flush(){ ob.disconnect(); const q=[...queue]; queue.clear(); waiting=false; q.forEach(n=>{ try{run(n)}catch(e){console.warn("cfs-math",e)} }); ob.observe(document.body,opts); }
  run(document.body); ob.observe(document.body,opts);
}
if(document.readyState==="complete") start(); else window.addEventListener("load",start);
})();
</script>
</body>
</html>
