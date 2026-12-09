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
<link rel="stylesheet" href="/assets/katex/katex.min.css?v=2"><script defer src="/assets/katex/katex.min.js"></script><script defer src="/assets/katex/contrib/auto-render.min.js"></script><script defer src="/assets/katex/mathjax-compat.js"></script>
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
<link rel="stylesheet" href="/assets/cfs-sim-dark.css?v=3">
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
    Chip Foundry Services distributed compute pool. As AI training clusters outgrow the reach and energy of copper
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
      <div class="vizcap"><b>Link margin</b> vs <b>fibre reach</b> &mdash; margin falls as the fibre gets longer (more dB of attenuation). It crosses the dashed red <b>zero line</b> where the received power drops to the receiver sensitivity: that is the maximum reach. The marker (&#9679;) is your operating point &mdash; above the line the link closes, below it the link fails</div>
      <div class="viz" id="viz2"><svg viewBox="0 0 600 240" id="svg2"></svg></div>
      <div class="vizcap">Left: <b>link margin</b> vs <b>line rate</b> &mdash; sensitivity worsens with data rate (more noise bandwidth), so margin falls; it crosses the dashed red <b>zero line</b> at the rate ceiling (marker &#9679; = your rate). Right: the <b>optical loss stack</b> &mdash; each element as a share of the total insertion loss; the amber bar is the dominant loss to attack first</div>
      <div id="err" class="err" style="display:none"></div>
      <div id="verdict" class="verdict" style="display:none"></div>
      <table id="metrics"><tbody></tbody></table>
      <div class="node" id="nodeline"></div>
    </div>
  </div>

  <!-- ============ knowledge-base explanation ============ -->
  <div class="card kb" id="kb" style="display:none">
    <h2>What these results mean</h2>
    <p class="src">Explanatory text pulled live from the <a href="/glossary.php">CFS knowledge base</a>.</p>
    <div class="kb-body" id="kbBody"></div>
  </div>

  <div class="api">
    <b>Developer API</b> — same simulation over HTTP (load-balanced across the pool):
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
  hpc:   {laser_power_dbm:13, modulator_loss_db:3,   coupling_loss_db:1.0, waveguide_loss_db_cm:1.0, waveguide_length_cm:1.5, fiber_loss_db_km:0.2, fiber_length_m:50,   wdm_loss_db:3, data_rate_gbps:200, responsivity_a_w:1.0,  tia_noise_pa_rthz:18, num_wavelengths:16, laser_wall_plug_pct:25, driver_energy_pj_bit:0.8, energy_budget_pj_bit:5,  modulation_format:"PAM4"},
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
  parts.push(`<text x="${(padL+4).toFixed(1)}" y="${(Y(0)-4).toFixed(1)}" fill="#c0392b" font-size="9">link fails below 0 dB</text>`);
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
    return {k:s.k, v:pct, lab:fmt(s.v,1)+" dB", color: (s.name===dom) ? "#9a6b00" : "#3f78c4"};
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
  v.textContent = "Result: " + o.verdict;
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
  s = String(s);
  s = s.replace(/\\r\\n|\\r|\\n/g, "\n").replace(/\\t/g, "  ");
  const raw = [];
  const RSENT = "\u0000R";
  s = s.replace(/```flowchart[ \t]*\n([\s\S]*?)```/gi, (_, code) => {
    const i = raw.length; raw.push(renderFlowchart(code.trim())); return "\n\n" + RSENT + i + "\u0000\n\n";
  });
  s = s.replace(/```(?:svg|html)[ \t]*\n([\s\S]*?)```/gi, (_, code) => {
    const i = raw.length; raw.push(code.trim()); return "\n\n" + RSENT + i + "\u0000\n\n";
  });
  s = s.replace(/<svg[\s\S]*?<\/svg>/gi, (m) => {
    const i = raw.length; raw.push(m); return "\n\n" + RSENT + i + "\u0000\n\n";
  });
  const math = [];
  const SENT = "\u0000M";
  const patterns = [/\$\$[\s\S]+?\$\$/g, /\\\[[\s\S]+?\\\]/g, /\\\([\s\S]+?\\\)/g, /\$[^\$\n]+?\$/g];
  for(const re of patterns){
    s = s.replace(re, m => { const i = math.length; math.push(m); return SENT + i + "\u0000"; });
  }
  s = s.replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;");
  const blocks = s.split(/\n\n+/).map(b=>{
    b = b.trim(); if(!b) return "";
    const _tl = b.split(/\n/).map(l=>l.trim()).filter(l=>l);
    if(_tl.length>=2 && _tl.every(l=>l.startsWith("|")) && /-/.test(_tl[1]) && /^\|?[\s:|-]+\|?$/.test(_tl[1])){
      const _bold = c => c.replace(/\*\*(.+?)\*\*/g,"<b>$1</b>");
      const _cells = l => l.replace(/^\|/,"").replace(/\|$/,"").split("|").map(c=>_bold(c.trim()));
      const _head = _cells(_tl[0]).map(c=>`<th>${c}</th>`).join("");
      const _rows = _tl.slice(2).map(l=>"<tr>"+_cells(l).map(c=>`<td>${c}</td>`).join("")+"</tr>").join("");
      return `<div class="kb-tablewrap"><table class="kb-table"><thead><tr>${_head}</tr></thead><tbody>${_rows}</tbody></table></div>`;
    }
    b = b.replace(/\*\*(.+?)\*\*/g,"<b>$1</b>");
    if(/^-\s/m.test(b) && b.split(/\n/).every(l=>/^-\s/.test(l.trim())||l.trim()==="")){
      const items = b.split(/\n/).filter(l=>l.trim()).map(l=>`<li>${l.replace(/^-\s*/,"")}</li>`).join("");
      return `<ul>${items}</ul>`;
    }
    return `<p>${b.replace(/\n/g,"<br>")}</p>`;
  });
  let html = blocks.join("");
  html = html.replace(/\u0000M(\d+)\u0000/g, (_, i) => {
    return math[+i].replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;");
  });
  html = html.replace(/<p>\s*\u0000R(\d+)\u0000\s*<\/p>/g, (_, i) => `<figure class="kb-figure">${raw[+i]}</figure>`);
  html = html.replace(/\u0000R(\d+)\u0000/g, (_, i) => `<figure class="kb-figure">${raw[+i]}</figure>`);
  return html;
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
    $("err").textContent = "Simulation failed: " + e.message + " (the compute pool may be temporarily unavailable — try again).";
  }finally{
    btn.disabled = false; btn.textContent = "Run simulation";
  }
}
$("run").onclick = run;
run();   // run once on load with defaults
</script>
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
</body>
</html>
