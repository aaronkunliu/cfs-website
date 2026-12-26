<?php
// 2.5D / CoWoS package thermal + warpage simulator — customer-facing page.
// Heavy lifting runs on a Chip Foundry Services server: this page POSTs
// the package power, die footprint, TIM/lid/heatsink thermal stack, ambient and
// Tj_max, plus the substrate/interposer geometry, CTE pair, stress-free (mold-
// cure) temperature, stiffener balance factor and coplanarity spec to
// /edge/warpage (same-origin). NGINX routes it to the compute node, which builds
// the junction-to-ambient resistance stack theta_JA = R_tim1 + R_lid + R_tim2 +
// R_sink, computes Tj = T_ambient + P*theta_JA, then the Timoshenko bimetallic
// curvature from the CTE mismatch on cooling and the resulting coplanarity
// warpage after the stiffener knock-down — sweeping package power to expose the
// Tj line and the stress-free temperature to expose the warpage growth. A package
// ships only if it clears BOTH the thermal and the warpage gate. Results are
// annotated with explanatory text pulled live from the CFS knowledge base.
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<title>2.5D / CoWoS Package Thermal &amp; Warpage Simulator — Junction Temperature (theta_JA stack), CTE-Mismatch Coplanarity &amp; Sign-off | Chip Foundry Services</title>
<link rel="canonical" href="https://www.chipfoundryservices.com/warpage">
<meta name="description" content="Run a 2.5D / CoWoS advanced-package sign-off simulation in your browser — computed on a Chip Foundry Services server. Build the junction-to-ambient thermal resistance stack theta_JA = R_TIM1 + R_lid + R_TIM2 + R_heatsink (each R = t/kA), get the junction temperature Tj = T_ambient + P*theta_JA and the headroom to Tj_max, and see which layer of the TIM/lid/heatsink stack dominates the heat path. Then compute the Timoshenko bimetallic warpage: the silicon interposer (CTE ~2.6 ppm/degC) bonded to an organic substrate (CTE ~17 ppm/degC) bends like a bimetal on cooling from the mold-cure temperature, giving a coplanarity sagitta that scales with the CTE mismatch, the delta-T and the package span squared. Stiffener rings and balanced mold caps knock the raw warpage down. A high-power AI accelerator ships only if it clears BOTH the Tj_max thermal gate and the JEDEC coplanarity spec. Reduced-order educational model of chiplet / CoWoS package integration.">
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
  <h1>2.5D / CoWoS Package Thermal &amp; Warpage Simulator</h1>
  <p class="lede">
    Model <b>whether an advanced package survives sign-off</b> &mdash; then run it: the simulation executes on a
    Chip Foundry Services server. A high-power AI accelerator is a stack of silicon on an organic
    substrate, and two physical failures gate whether it ships. <b>Thermally</b>, junction heat escapes through a
    series of resistances &mdash; the die-to-lid TIM, the copper lid, the lid-to-heatsink TIM and the heatsink &mdash;
    that add to <code>&theta;_JA</code>, giving <code>Tj = T_ambient + P&middot;&theta;_JA</code>; if <code>Tj</code>
    exceeds <code>Tj_max</code> the part throttles. <b>Mechanically</b>, the silicon interposer (CTE&nbsp;&asymp;&nbsp;2.6
    ppm/&deg;C) bonded to an organic substrate (CTE&nbsp;&asymp;&nbsp;17 ppm/&deg;C) bends like a bimetallic strip on
    cooling from the mold-cure temperature; <b>Timoshenko</b> curvature times the package span squared gives the
    coplanarity <b>warpage</b>, which stiffener rings and balanced mold caps knock down. Too much warpage opens C4/BGA
    joints. The package passes only if it clears <b>both</b> gates. Reduced-order educational model. See also the
    <a href="/chiplet">chiplet / CoWoS</a>, <a href="/hbm">HBM bandwidth</a>, <a href="/noc">network-on-chip</a>,
    <a href="/electromigration">electromigration</a>, <a href="/reliability">reliability / aging</a>,
    <a href="/thermal">die thermal</a>, <a href="/pdn">power-delivery network</a> and
    <a href="/interconnect">interconnect RC</a> simulators and the <a href="/edge/">compute-pool status</a>.
  </p>

  <div class="grid">
    <!-- ============ controls ============ -->
    <form class="card" id="form" onsubmit="return false;">
      <div class="presets">
        <span class="preset" data-p="accel">AI accelerator &middot; CoWoS</span>
        <span class="preset" data-p="gpu">HPC GPU</span>
        <span class="preset" data-p="mobile">Mobile SoC</span>
      </div>

      <div class="grouphdr">Thermal &mdash; heat path to ambient</div>

      <label>Package power <span class="val" id="v_power">350 W</span></label>
      <input type="range" id="total_power_w" min="10" max="1000" step="5" value="350">

      <label>Die footprint <span class="val" id="v_die">600 mm&sup2;</span></label>
      <input type="range" id="die_area_mm2" min="10" max="2000" step="10" value="600">

      <label>TIM1 thickness (die&ndash;lid) <span class="val" id="v_t1t">50 &micro;m</span></label>
      <input type="range" id="tim1_thickness_um" min="10" max="200" step="5" value="50">

      <label>TIM1 conductivity <span class="val" id="v_t1k">5 W/mK</span></label>
      <input type="range" id="tim1_conductivity_w_mk" min="1" max="15" step="0.5" value="5">

      <label>TIM2 thickness (lid&ndash;sink) <span class="val" id="v_t2t">200 &micro;m</span></label>
      <input type="range" id="tim2_thickness_um" min="50" max="500" step="10" value="200">

      <label>Heatsink resistance <span class="val" id="v_rs">0.08 &deg;C/W</span></label>
      <input type="range" id="sink_resistance_c_w" min="0.02" max="0.5" step="0.01" value="0.08">

      <label>Ambient air <span class="val" id="v_amb">35 &deg;C</span></label>
      <input type="range" id="ambient_c" min="15" max="55" step="1" value="35">

      <label>Max junction temp <span class="val" id="v_tjmax">105 &deg;C</span></label>
      <input type="range" id="tj_max_c" min="85" max="125" step="1" value="105">

      <div class="grouphdr">Warpage &mdash; CTE-mismatch bending</div>

      <label>Package body side <span class="val" id="v_L">55 mm</span></label>
      <input type="range" id="substrate_size_mm" min="30" max="100" step="1" value="55">

      <label>Interposer thickness <span class="val" id="v_h1">100 &micro;m</span></label>
      <input type="range" id="interposer_thickness_um" min="50" max="800" step="10" value="100">

      <label>Substrate CTE <span class="val" id="v_cte2">17 ppm/&deg;C</span></label>
      <input type="range" id="substrate_cte_ppm" min="10" max="20" step="0.5" value="17">

      <label>Stress-free (mold-cure) temp <span class="val" id="v_tsf">180 &deg;C</span></label>
      <input type="range" id="stress_free_temp_c" min="150" max="260" step="5" value="180">

      <label>Stiffener / balance factor <span class="val" id="v_bal">0.82</span></label>
      <input type="range" id="warpage_balance_factor" min="0" max="0.95" step="0.01" value="0.82">

      <label>Coplanarity spec <span class="val" id="v_spec">150 &micro;m</span></label>
      <input type="range" id="warpage_spec_um" min="30" max="300" step="10" value="150">

      <button class="run" id="run">Run simulation</button>
    </form>

    <!-- ============ results ============ -->
    <div class="card">
      <div class="viz" id="viz1"><svg viewBox="0 0 600 360" id="svg1"></svg></div>
      <div class="vizcap"><b>Junction temperature</b> Tj vs <b>package power</b> &mdash; Tj rises linearly at slope <code>&theta;_JA</code> off the ambient floor. It crosses the dashed red <b>Tj_max</b> line where the part throttles; the marker (&#9679;) is your operating point. Steeper slope &rArr; a worse thermal stack</div>
      <div class="viz" id="viz2"><svg viewBox="0 0 600 240" id="svg2"></svg></div>
      <div class="vizcap">Left: <b>coplanarity warpage</b> vs <b>stress-free temperature</b> &mdash; a bigger drop to room temperature bends the bimetal more; it crosses the dashed red <b>spec</b> where the package fails coplanarity (marker &#9679; = your mold-cure temp). Right: the <b>&theta;_JA resistance stack</b> &mdash; each layer as a share of the junction-to-ambient path; the amber bar is the dominant resistor to attack first</div>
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
    <pre>curl -X POST https://www.chipfoundryservices.com/edge/warpage \
  -H "Content-Type: application/json" \
  -d '{"total_power_w":350,"die_area_mm2":600,"tim1_thickness_um":50,"tim1_conductivity_w_mk":5,
       "tim2_thickness_um":200,"sink_resistance_c_w":0.08,"ambient_c":35,"tj_max_c":105,
       "substrate_size_mm":55,"interposer_thickness_um":100,"substrate_cte_ppm":17,
       "stress_free_temp_c":180,"warpage_balance_factor":0.82,"warpage_spec_um":150}'</pre>
    Returns JSON with <code>outputs</code> (theta_ja_c_w, r_tim1_c_w, r_lid_c_w, r_tim2_c_w, r_sink_c_w,
    junction_temp_c, thermal_headroom_c, meets_thermal, dominant_thermal_resistor, delta_cte_ppm, delta_temp_c,
    curvature_1_m, raw_warpage_um, net_warpage_um, warpage_headroom_percent, meets_warpage, warpage_shape,
    meets_budget, verdict), the full <code>profile</code> (48-point <code>tj_vs_power</code> sweep
    <code>[power_w, junction_temp_c]</code> and 48-point <code>warp_vs_temp</code> sweep
    <code>[stress_free_temp_c, net_warpage_um]</code>), the serving <code>node</code>, and <code>compute_ms</code>.
    Endpoint aliases <code>/edge/packagewarp</code>, <code>/edge/packagethermal</code>,
    <code>/edge/coplanarity</code>, <code>/edge/ctemismatch</code>, <code>/edge/thetaja</code>,
    <code>/edge/junctiontemp</code>.
  </div>
</div>

<script>
const $ = id => document.getElementById(id);
const fields = ["total_power_w","die_area_mm2","tim1_thickness_um","tim1_conductivity_w_mk","tim2_thickness_um","sink_resistance_c_w","ambient_c","tj_max_c","substrate_size_mm","interposer_thickness_um","substrate_cte_ppm","stress_free_temp_c","warpage_balance_factor","warpage_spec_um"];
const labels = {total_power_w:"v_power", die_area_mm2:"v_die", tim1_thickness_um:"v_t1t", tim1_conductivity_w_mk:"v_t1k", tim2_thickness_um:"v_t2t", sink_resistance_c_w:"v_rs", ambient_c:"v_amb", tj_max_c:"v_tjmax", substrate_size_mm:"v_L", interposer_thickness_um:"v_h1", substrate_cte_ppm:"v_cte2", stress_free_temp_c:"v_tsf", warpage_balance_factor:"v_bal", warpage_spec_um:"v_spec"};

function syncLabels(){
  for(const f of fields){
    let v = parseFloat($(f).value), out;
    if(f==="total_power_w")               out = v.toFixed(0) + " W";
    else if(f==="die_area_mm2")           out = v.toFixed(0) + " mm&sup2;";
    else if(f==="tim1_thickness_um")      out = v.toFixed(0) + " &micro;m";
    else if(f==="tim1_conductivity_w_mk") out = v.toFixed(1) + " W/mK";
    else if(f==="tim2_thickness_um")      out = v.toFixed(0) + " &micro;m";
    else if(f==="sink_resistance_c_w")    out = v.toFixed(2) + " &deg;C/W";
    else if(f==="ambient_c")              out = v.toFixed(0) + " &deg;C";
    else if(f==="tj_max_c")               out = v.toFixed(0) + " &deg;C";
    else if(f==="substrate_size_mm")      out = v.toFixed(0) + " mm";
    else if(f==="interposer_thickness_um")out = v.toFixed(0) + " &micro;m";
    else if(f==="substrate_cte_ppm")      out = v.toFixed(1) + " ppm/&deg;C";
    else if(f==="stress_free_temp_c")     out = v.toFixed(0) + " &deg;C";
    else if(f==="warpage_balance_factor") out = v.toFixed(2);
    else if(f==="warpage_spec_um")        out = v.toFixed(0) + " &micro;m";
    else out = v;
    $(labels[f]).innerHTML = out;
  }
}
fields.forEach(f => $(f).addEventListener("input", syncLabels));
syncLabels();

const presets = {
  // power, die, tim1_t, tim1_k, tim2_t, r_sink, ambient, tj_max, L, h1, cte2, t_sf, balance, spec
  accel:  {total_power_w:700, die_area_mm2:1200, tim1_thickness_um:30, tim1_conductivity_w_mk:8,  tim2_thickness_um:150, sink_resistance_c_w:0.04, ambient_c:35, tj_max_c:105, substrate_size_mm:70, interposer_thickness_um:200, substrate_cte_ppm:17, stress_free_temp_c:180, warpage_balance_factor:0.9, warpage_spec_um:150},
  gpu:    {total_power_w:350, die_area_mm2:600,  tim1_thickness_um:50, tim1_conductivity_w_mk:5,  tim2_thickness_um:200, sink_resistance_c_w:0.08, ambient_c:35, tj_max_c:105, substrate_size_mm:55, interposer_thickness_um:100, substrate_cte_ppm:17, stress_free_temp_c:180, warpage_balance_factor:0.82, warpage_spec_um:150},
  mobile: {total_power_w:15,  die_area_mm2:100,  tim1_thickness_um:20, tim1_conductivity_w_mk:6,  tim2_thickness_um:100, sink_resistance_c_w:0.40, ambient_c:30, tj_max_c:110, substrate_size_mm:35, interposer_thickness_um:80,  substrate_cte_ppm:15, stress_free_temp_c:165, warpage_balance_factor:0.6, warpage_spec_um:100},
};
document.querySelectorAll(".preset").forEach(el=>{
  el.onclick = () => { const p = presets[el.dataset.p]; for(const k in p) $(k).value = p[k]; syncLabels(); run(); };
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

// ================= package thermal + warpage drawing block =================

// ---- viz 1: junction temperature (degC) vs package power (W) ----
function drawThermal(r){
  const o = r.outputs, p = r.profile, inp = r.inputs;
  const tv = p.tj_vs_power;                            // [[power_w, junction_temp_c], ...]
  const tjmax = inp.tj_max_c;
  const VW=600, VH=360, padL=54, padR=150, padT=20, padB=46;
  const xmin = tv[0][0], xmax = tv[tv.length-1][0];
  let ymax = Math.max(tjmax, o.junction_temp_c);
  tv.forEach(d => { ymax = Math.max(ymax, d[1]); });
  ymax *= 1.06;
  let ymin = Math.min(inp.ambient_c, tv[0][1]);
  ymin = Math.max(0, ymin - 6);
  const X = v => padL + (v-xmin)/(xmax-xmin) * (VW-padL-padR);
  const Y = v => padT + (1 - (Math.min(Math.max(v,ymin),ymax)-ymin)/(ymax-ymin)) * (VH-padT-padB);
  const parts = [];
  // vertical gridlines every 100 W
  for(let g=Math.ceil(xmin/100)*100; g<=xmax+1e-9; g+=100){
    const xx = X(g);
    parts.push(`<line x1="${xx.toFixed(1)}" y1="${padT}" x2="${xx.toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${xx.toFixed(1)}" y="${(VH-padB+13).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="middle">${g}</text>`);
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
  // ambient floor (dotted grey)
  parts.push(`<line x1="${padL}" y1="${Y(inp.ambient_c).toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${Y(inp.ambient_c).toFixed(1)}" stroke="#9aa2ad" stroke-width="1" stroke-dasharray="2 3"/>`);
  parts.push(`<text x="${(padL+4).toFixed(1)}" y="${(Y(inp.ambient_c)-4).toFixed(1)}" fill="#6b7280" font-size="9">ambient ${fmt(inp.ambient_c,0)}&deg;C</text>`);
  // Tj_max budget line (dashed red)
  parts.push(`<line x1="${padL}" y1="${Y(tjmax).toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${Y(tjmax).toFixed(1)}" stroke="#c0392b" stroke-width="1.4" stroke-dasharray="5 3"/>`);
  parts.push(`<text x="${(padL+4).toFixed(1)}" y="${(Y(tjmax)-4).toFixed(1)}" fill="#c0392b" font-size="9">Tj_max ${fmt(tjmax,0)}&deg;C</text>`);
  // Tj curve (green)
  { let d=""; tv.forEach((pt,i)=>{ d += (i?"L":"M") + X(pt[0]).toFixed(1) + " " + Y(pt[1]).toFixed(1) + " "; });
    parts.push(`<path d="${d}" fill="none" stroke="#07C160" stroke-width="2.8"/>`); }
  // operating point at current power
  const pop = Math.min(Math.max(inp.total_power_w, xmin), xmax);
  const fail = !o.meets_thermal;
  const opColor = fail ? "#c0392b" : "#16181d";
  const yop = Y(o.junction_temp_c);
  parts.push(`<line x1="${X(pop).toFixed(1)}" y1="${padT}" x2="${X(pop).toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="${opColor}" stroke-width="1" stroke-dasharray="3 3"/>`);
  parts.push(`<circle cx="${X(pop).toFixed(1)}" cy="${yop.toFixed(1)}" r="5" fill="${opColor}"/>`);
  parts.push(`<text x="${(X(pop)+8).toFixed(1)}" y="${(yop-6).toFixed(1)}" fill="${opColor}" font-size="10" font-weight="700">${fmt(o.junction_temp_c,1)}&deg;C @ ${fmt(inp.total_power_w,0)} W</text>`);
  // legend
  const lx = VW-padR+12; let ly = padT+8;
  const line = (color,dash,txt,wd) => { parts.push(`<line x1="${lx}" y1="${ly}" x2="${lx+20}" y2="${ly}" stroke="${color}" stroke-width="${wd||2.4}" ${dash?'stroke-dasharray="4 3"':''}/>`); parts.push(`<text x="${lx+26}" y="${ly+3}" fill="#6b7280" font-size="10">${txt}</text>`); ly+=17; };
  line("#07C160", false, "Tj", 2.8);
  line("#c0392b", true, "Tj_max");
  line("#9aa2ad", true, "ambient");
  ly += 6;
  const kv = (k,v,col) => { parts.push(`<text x="${lx}" y="${ly+3}" fill="#6b7280" font-size="10">${k}</text>`); ly+=13; parts.push(`<text x="${lx}" y="${ly+3}" fill="${col||'#16181d'}" font-size="12" font-weight="700">${v}</text>`); ly+=20; };
  kv("junction Tj", fmt(o.junction_temp_c,1)+" &deg;C", fail?"#c0392b":"#0a7a43");
  kv("headroom", fmt(o.thermal_headroom_c,1)+" &deg;C", fail?"#c0392b":"#0a7a43");
  kv("&theta;_JA", fmt(o.theta_ja_c_w,3)+" &deg;C/W", "#16181d");
  kv("meets thermal", o.meets_thermal?"yes":"no", fail?"#c0392b":"#0a7a43");
  // axis labels
  parts.push(`<text x="${((padL+VW-padR)/2).toFixed(1)}" y="${(VH-4).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle">package power (W)</text>`);
  parts.push(`<text x="14" y="${((padT+VH-padB)/2).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle" transform="rotate(-90 14 ${((padT+VH-padB)/2).toFixed(1)})">junction temperature (&deg;C)</text>`);
  $("viz1").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg1">'+parts.join("")+'</svg>';
}

// ---- horizontal bars: value as a share of a limit ----
function shareBars(parts, box){
  return function(items){
    const n = items.length, gap = 16;
    const bh = (box.h - gap*(n-1)) / n;
    items.forEach((it,i)=>{
      const y = box.y0 + i*(bh+gap);
      const frac = Math.max(0, Math.min(1, it.v/100));
      parts.push(`<text x="${box.x0}" y="${(y+bh*0.5-2).toFixed(1)}" fill="#16181d" font-size="10.5" font-weight="600">${it.k}</text>`);
      parts.push(`<rect x="${box.x0}" y="${(y+bh*0.5+2).toFixed(1)}" width="${box.w.toFixed(1)}" height="12" rx="6" fill="#eef1f4"/>`);
      parts.push(`<rect x="${box.x0}" y="${(y+bh*0.5+2).toFixed(1)}" width="${(box.w*frac).toFixed(1)}" height="12" rx="6" fill="${it.color}"/>`);
      parts.push(`<text x="${(box.x0+box.w).toFixed(1)}" y="${(y+bh*0.5-2).toFixed(1)}" fill="${it.color}" font-size="11" font-weight="700" text-anchor="end">${it.lab}</text>`);
    });
  };
}

// ---- viz 2: warpage vs stress-free temp (left) + theta_JA stack (right) ----
function drawWarpStack(r){
  const o = r.outputs, p = r.profile, inp = r.inputs;
  const wv = p.warp_vs_temp;                           // [[stress_free_temp_c, net_warpage_um], ...]
  const VW=600, VH=240, parts = [];
  const gap=48, w=(VW-gap*3)/2, h=150, y0=34;
  // ---- left panel: warpage vs stress-free temperature ----
  const bx = {x0:gap, y0:y0, w:w, h:h};
  const spec = inp.warpage_spec_um;
  const tmin = wv[0][0], tmax = wv[wv.length-1][0];
  let whi = Math.max(spec, o.net_warpage_um);
  wv.forEach(d => { whi = Math.max(whi, d[1]); });
  whi *= 1.12;
  const X = v => bx.x0 + ((v-tmin)/(tmax-tmin)) * bx.w;
  const Y = v => bx.y0 + (1 - Math.min(Math.max(v,0),whi)/whi) * bx.h;
  parts.push(`<text x="${(bx.x0+bx.w/2).toFixed(1)}" y="${(y0-4).toFixed(1)}" fill="#16181d" font-size="11" font-weight="600" text-anchor="middle">Warpage vs stress-free temp</text>`);
  // vertical gridlines every 25 degC
  for(let t=Math.ceil(tmin/25)*25; t<=tmax; t+=25){
    const xx = X(t);
    parts.push(`<line x1="${xx.toFixed(1)}" y1="${bx.y0}" x2="${xx.toFixed(1)}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${xx.toFixed(1)}" y="${(bx.y0+bx.h+11).toFixed(1)}" fill="#6b7280" font-size="8" text-anchor="middle">${t}</text>`);
  }
  // horizontal gridlines
  for(let i=0;i<=3;i++){
    const gv = whi*i/3, yy = Y(gv);
    parts.push(`<line x1="${bx.x0}" y1="${yy.toFixed(1)}" x2="${(bx.x0+bx.w).toFixed(1)}" y2="${yy.toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${(bx.x0-4).toFixed(1)}" y="${(yy+3).toFixed(1)}" fill="#6b7280" font-size="8" text-anchor="end">${fmtSig(gv)}</text>`);
  }
  parts.push(`<line x1="${bx.x0}" y1="${bx.y0}" x2="${bx.x0}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${bx.x0}" y1="${(bx.y0+bx.h).toFixed(1)}" x2="${(bx.x0+bx.w).toFixed(1)}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  // spec line (dashed red)
  if(spec<=whi){
    parts.push(`<line x1="${bx.x0}" y1="${Y(spec).toFixed(1)}" x2="${(bx.x0+bx.w).toFixed(1)}" y2="${Y(spec).toFixed(1)}" stroke="#c0392b" stroke-width="1.3" stroke-dasharray="4 3"/>`);
    parts.push(`<text x="${(bx.x0+bx.w-2).toFixed(1)}" y="${(Y(spec)-3).toFixed(1)}" fill="#c0392b" font-size="8.5" text-anchor="end">spec ${fmt(spec,0)}&micro;m</text>`);
  }
  // warpage curve (green)
  { let d=""; wv.forEach((pt,i)=>{ d += (i?"L":"M") + X(pt[0]).toFixed(1) + " " + Y(pt[1]).toFixed(1) + " "; });
    parts.push(`<path d="${d}" fill="none" stroke="#07C160" stroke-width="2.4"/>`); }
  // operating point (stress-free temp, net warpage)
  const top = Math.min(Math.max(inp.stress_free_temp_c, tmin), tmax);
  const wfail = !o.meets_warpage;
  const c = wfail ? "#c0392b" : "#16181d";
  parts.push(`<line x1="${X(top).toFixed(1)}" y1="${bx.y0}" x2="${X(top).toFixed(1)}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="${c}" stroke-width="1" stroke-dasharray="3 3"/>`);
  parts.push(`<circle cx="${X(top).toFixed(1)}" cy="${Y(o.net_warpage_um).toFixed(1)}" r="4.5" fill="${c}"/>`);
  parts.push(`<text x="${(bx.x0+bx.w/2).toFixed(1)}" y="${(bx.y0+bx.h+24).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">mold-cure temp &rarr; bigger &Delta;T bends the bimetal more</text>`);
  // ---- right panel: theta_JA resistance stack ----
  const rx = gap*2+w;
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0-4).toFixed(1)}" fill="#16181d" font-size="11" font-weight="600" text-anchor="middle">&theta;_JA resistance stack</text>`);
  const theta = o.theta_ja_c_w || 1e-9;
  const stack = [
    {k:"TIM1 (die-lid)", name:"TIM1 (die-lid)", r:o.r_tim1_c_w},
    {k:"lid",            name:"lid",            r:o.r_lid_c_w},
    {k:"TIM2 (lid-sink)",name:"TIM2 (lid-sink)",r:o.r_tim2_c_w},
    {k:"heatsink",       name:"heatsink",       r:o.r_sink_c_w},
  ];
  const dom = o.dominant_thermal_resistor;
  const items = stack.map(s => {
    const pct = 100*s.r/theta;
    return {k:s.k, v:pct, lab:fmt(pct,0)+" %", color: (s.name===dom) ? "#9a6b00" : "#3f78c4"};
  });
  shareBars(parts, {x0:rx, y0:y0+6, w:w, h:h-6})(items);
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0+h+24).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">amber = dominant resistor (attack first)</text>`);
  $("viz2").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg2">'+parts.join("")+'</svg>';
}
// ================= end package block =================

function showMetrics(r){
  const o = r.outputs, inp = r.inputs;
  const rows = [
    ["Package power", fmt(inp.total_power_w,0)+" W over "+fmt(o.die_footprint_mm2,0)+" mm&sup2; die"],
    ["Junction-to-ambient &theta;_JA", fmt(o.theta_ja_c_w,4)+" &deg;C/W"],
    ["&nbsp;&nbsp;R TIM1 (die&ndash;lid)", fmt(o.r_tim1_c_w,4)+" &deg;C/W"],
    ["&nbsp;&nbsp;R lid", fmt(o.r_lid_c_w,4)+" &deg;C/W"],
    ["&nbsp;&nbsp;R TIM2 (lid&ndash;sink)", fmt(o.r_tim2_c_w,4)+" &deg;C/W"],
    ["&nbsp;&nbsp;R heatsink", fmt(o.r_sink_c_w,4)+" &deg;C/W"],
    ["Junction temperature Tj", fmt(o.junction_temp_c,2)+" &deg;C"],
    ["Thermal headroom", fmt(o.thermal_headroom_c,2)+" &deg;C to Tj_max"],
    ["Meets thermal", o.meets_thermal ? "yes" : "no &mdash; throttles"],
    ["Dominant resistor", o.dominant_thermal_resistor],
    ["CTE mismatch &Delta;CTE", fmt(o.delta_cte_ppm,2)+" ppm/&deg;C"],
    ["Cool-down &Delta;T", fmt(o.delta_temp_c,1)+" &deg;C from stress-free"],
    ["Bimetal curvature", fmtSig(o.curvature_1_m)+" 1/m"],
    ["Raw warpage", fmt(o.raw_warpage_um,1)+" &micro;m (free strip)"],
    ["Net warpage", fmt(o.net_warpage_um,1)+" &micro;m (after balance)"],
    ["Warpage headroom", fmt(o.warpage_headroom_percent,1)+" % of spec"],
    ["Meets warpage", o.meets_warpage ? "yes" : "no &mdash; violation"],
    ["Warpage shape", o.warpage_shape],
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
  const queries = [["Advanced packaging","advanced packaging"], ["","CoWoS"]];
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
  try{
    const res = await fetch("/edge/warpage", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(body)});
    if(!res.ok) throw new Error("HTTP "+res.status);
    const r = await res.json();
    if(r.error) throw new Error(r.error);
    drawThermal(r); drawWarpStack(r); showMetrics(r);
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
    <p>A package has to pass two separate checks: the chip must stay below its temperature limit, and the package must stay flat enough to solder.</p>
    <h3>1. Heat path</h3>
    <p>Heat leaves the chip through four layers in a row. A thermal interface material (TIM) is the paste or pad that fills the gap between two surfaces.</p>
    $$\theta_{JA}=\frac{t_1}{k_1A_{\mathrm{die}}}+\frac{t_{\mathrm{lid}}}{k_{\mathrm{lid}}A_{\mathrm{lid}}}+\frac{t_2}{k_2A_{\mathrm{lid}}}+R_{\mathrm{sink}}$$
    $$T_j=T_{\mathrm{amb}}+P\,\theta_{JA}$$
    <p>\(t\) is a layer's thickness, \(k\) its thermal conductivity and \(A\) the area the heat passes through. The heat spreads in the copper lid, so \(A_{\mathrm{lid}}=\left(\sqrt{A_{\mathrm{die}}}+2\,t_{\mathrm{lid}}\right)^2\).</p>
    <h3>2. Bending from expansion mismatch</h3>
    <p>Silicon and the organic substrate shrink by different amounts on cooling. The coefficient of thermal expansion (CTE) measures that shrinkage. Timoshenko's two-layer strip formula gives the curvature:</p>
    $$\kappa=\frac{6\,\Delta\alpha\,\Delta T\,(1+m)^2}{h\left[3(1+m)^2+(1+mn)\left(m^2+\dfrac{1}{mn}\right)\right]}$$
    <p>\(\Delta\alpha\) is the CTE difference, \(\Delta T\) the drop from the stress-free temperature to 25&nbsp;&deg;C, \(m=h_1/h_2\) the thickness ratio, \(n=E_1/E_2\) the stiffness ratio and \(h=h_1+h_2\) the total thickness. Layer 1 is silicon and layer 2 the substrate.</p>
    <h3>3. Warpage</h3>
    $$w=\frac{\kappa L^2}{8}\,(1-\beta)$$
    <p>\(L\) is the side of the package and \(\beta\) the balance factor: the share of bending removed by a stiffener ring and mold.</p>

    <h2>Worked example: the page's starting package</h2>
    <p>350 W, 600 mm&sup2; die, 50 &micro;m first TIM at 5 W/mK, 2 mm copper lid, 200 &micro;m second TIM at 4 W/mK, 35 &deg;C air. The package is 55 mm square, with 100 &micro;m of silicon on 1200 &micro;m of substrate.</p>
    <ol>
      <li>Layer resistances: \(0.0167+0.0064+0.0616+0.08\), giving \(\theta_{JA}=0.1646\) &deg;C/W.</li>
      <li>Junction temperature: \(35+350\times0.1646=92.6\) &deg;C, under the 105 &deg;C limit.</li>
      <li>Curvature, with \(\Delta\alpha=14.4\times10^{-6}\) and \(\Delta T=155\) &deg;C: \(\kappa=1.942\ \mathrm{m^{-1}}\).</li>
      <li>Bending before stiffening: \(1.942\times0.055^2/8=734\) &micro;m.</li>
      <li>With \(\beta=0.82\): \(734\times0.18=132\) &micro;m, under the 150 &micro;m spec.</li>
    </ol>

    <h2>Warpage against interposer thickness</h2>
    <p>The interposer is the silicon layer under the chips. Making it thicker raises warpage at first, then lowers it.</p>
    <div class="chart"><svg viewBox="0 0 640 345" role="img" aria-label="Net warpage first rises as the interposer gets thicker, peaks, then falls. The 70 mm accelerator package sits well above the 55 mm one."><line x1="62" x2="610" y1="290.0" y2="290.0" stroke="#333333"/><text x="54" y="294.0" text-anchor="end" font-size="11" fill="#a3a3a3">0</text><line x1="62" x2="610" y1="239.2" y2="239.2" stroke="#333333"/><text x="54" y="243.2" text-anchor="end" font-size="11" fill="#a3a3a3">50</text><line x1="62" x2="610" y1="188.4" y2="188.4" stroke="#333333"/><text x="54" y="192.4" text-anchor="end" font-size="11" fill="#a3a3a3">100</text><line x1="62" x2="610" y1="137.6" y2="137.6" stroke="#333333"/><text x="54" y="141.6" text-anchor="end" font-size="11" fill="#a3a3a3">150</text><line x1="62" x2="610" y1="86.8" y2="86.8" stroke="#333333"/><text x="54" y="90.8" text-anchor="end" font-size="11" fill="#a3a3a3">200</text><line x1="62" x2="610" y1="36.0" y2="36.0" stroke="#333333"/><text x="54" y="40.0" text-anchor="end" font-size="11" fill="#a3a3a3">250</text><text x="62.0" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">50</text><text x="171.6" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">200</text><text x="281.2" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">350</text><text x="390.8" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">500</text><text x="500.4" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">650</text><text x="610.0" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">800</text><line x1="62" x2="610" y1="137.6" y2="137.6" stroke="#a3a3a3" stroke-dasharray="5 4"/><text x="610" y="131.6" text-anchor="end" font-size="11" fill="#a3a3a3">150 &#181;m spec</text><polyline fill="none" stroke="#3987e5" stroke-width="2" points="62.0,184.9 65.7,180.4 69.3,176.4 73.0,172.8 76.6,169.6 80.3,166.7 83.9,164.1 87.6,161.7 91.2,159.5 94.9,157.5 98.5,155.7 102.2,154.1 105.8,152.5 109.5,151.2 113.1,149.9 116.8,148.7 120.5,147.7 124.1,146.7 127.8,145.8 131.4,145.0 135.1,144.2 138.7,143.5 142.4,142.9 146.0,142.4 149.7,141.8 153.3,141.4 157.0,141.0 160.6,140.6 164.3,140.3 167.9,140.0 171.6,139.7 175.3,139.5 178.9,139.3 182.6,139.1 186.2,139.0 189.9,138.9 193.5,138.8 197.2,138.8 200.8,138.7 204.5,138.7 208.1,138.7 211.8,138.8 215.4,138.8 219.1,138.9 222.7,139.0 226.4,139.1 230.1,139.2 233.7,139.4 237.4,139.5 241.0,139.7 244.7,139.9 248.3,140.1 252.0,140.3 255.6,140.5 259.3,140.7 262.9,141.0 266.6,141.2 270.2,141.5 273.9,141.7 277.5,142.0 281.2,142.3 284.9,142.6 288.5,142.9 292.2,143.2 295.8,143.6 299.5,143.9 303.1,144.3 306.8,144.6 310.4,145.0 314.1,145.3 317.7,145.7 321.4,146.1 325.0,146.4 328.7,146.8 332.3,147.2 336.0,147.6 339.7,148.0 343.3,148.4 347.0,148.8 350.6,149.3 354.3,149.7 357.9,150.1 361.6,150.5 365.2,151.0 368.9,151.4 372.5,151.9 376.2,152.3 379.8,152.7 383.5,153.2 387.1,153.7 390.8,154.1 394.5,154.6 398.1,155.0 401.8,155.5 405.4,156.0 409.1,156.4 412.7,156.9 416.4,157.4 420.0,157.9 423.7,158.4 427.3,158.8 431.0,159.3 434.6,159.8 438.3,160.3 441.9,160.8 445.6,161.3 449.3,161.8 452.9,162.2 456.6,162.7 460.2,163.2 463.9,163.7 467.5,164.2 471.2,164.7 474.8,165.2 478.5,165.7 482.1,166.2 485.8,166.7 489.4,167.2 493.1,167.7 496.7,168.2 500.4,168.7 504.1,169.2 507.7,169.7 511.4,170.2 515.0,170.7 518.7,171.2 522.3,171.7 526.0,172.2 529.6,172.7 533.3,173.2 536.9,173.7 540.6,174.2 544.2,174.7 547.9,175.2 551.5,175.7 555.2,176.2 558.9,176.7 562.5,177.2 566.2,177.7 569.8,178.2 573.5,178.7 577.1,179.2 580.8,179.7 584.4,180.2 588.1,180.7 591.7,181.2 595.4,181.7 599.0,182.1 602.7,182.6 606.3,183.1 610.0,183.6"/><circle cx="98.5" cy="155.7" r="4" fill="#3987e5"><title>100 um: 132.2 um</title></circle><polyline fill="none" stroke="#d95926" stroke-width="2" points="62.0,148.1 65.7,142.1 69.3,136.7 73.0,131.9 76.6,127.5 80.3,123.6 83.9,120.0 87.6,116.8 91.2,113.9 94.9,111.2 98.5,108.7 102.2,106.5 105.8,104.5 109.5,102.6 113.1,100.9 116.8,99.3 120.5,97.9 124.1,96.5 127.8,95.3 131.4,94.2 135.1,93.2 138.7,92.3 142.4,91.5 146.0,90.7 149.7,90.0 153.3,89.4 157.0,88.8 160.6,88.3 164.3,87.9 167.9,87.5 171.6,87.1 175.3,86.8 178.9,86.6 182.6,86.4 186.2,86.2 189.9,86.0 193.5,85.9 197.2,85.9 200.8,85.8 204.5,85.8 208.1,85.8 211.8,85.9 215.4,85.9 219.1,86.0 222.7,86.2 226.4,86.3 230.1,86.5 233.7,86.7 237.4,86.9 241.0,87.1 244.7,87.3 248.3,87.6 252.0,87.9 255.6,88.2 259.3,88.5 262.9,88.8 266.6,89.2 270.2,89.5 273.9,89.9 277.5,90.3 281.2,90.7 284.9,91.1 288.5,91.5 292.2,91.9 295.8,92.4 299.5,92.8 303.1,93.3 306.8,93.7 310.4,94.2 314.1,94.7 317.7,95.2 321.4,95.7 325.0,96.2 328.7,96.7 332.3,97.3 336.0,97.8 339.7,98.4 343.3,98.9 347.0,99.5 350.6,100.0 354.3,100.6 357.9,101.2 361.6,101.8 365.2,102.3 368.9,102.9 372.5,103.5 376.2,104.1 379.8,104.7 383.5,105.3 387.1,106.0 390.8,106.6 394.5,107.2 398.1,107.8 401.8,108.5 405.4,109.1 409.1,109.7 412.7,110.4 416.4,111.0 420.0,111.7 423.7,112.3 427.3,112.9 431.0,113.6 434.6,114.3 438.3,114.9 441.9,115.6 445.6,116.2 449.3,116.9 452.9,117.6 456.6,118.2 460.2,118.9 463.9,119.6 467.5,120.2 471.2,120.9 474.8,121.6 478.5,122.2 482.1,122.9 485.8,123.6 489.4,124.3 493.1,124.9 496.7,125.6 500.4,126.3 504.1,127.0 507.7,127.6 511.4,128.3 515.0,129.0 518.7,129.7 522.3,130.3 526.0,131.0 529.6,131.7 533.3,132.4 536.9,133.0 540.6,133.7 544.2,134.4 547.9,135.1 551.5,135.7 555.2,136.4 558.9,137.1 562.5,137.8 566.2,138.4 569.8,139.1 573.5,139.8 577.1,140.4 580.8,141.1 584.4,141.8 588.1,142.4 591.7,143.1 595.4,143.7 599.0,144.4 602.7,145.1 606.3,145.7 610.0,146.4"/><circle cx="171.6" cy="87.1" r="4" fill="#d95926"><title>200 um: 199.7 um</title></circle><line x1="62" x2="80" y1="16" y2="16" stroke="#3987e5" stroke-width="3"/><text x="86" y="20" font-size="12" fill="#a3a3a3">55 mm body (starting settings)</text><line x1="302" x2="320" y1="16" y2="16" stroke="#d95926" stroke-width="3"/><text x="326" y="20" font-size="12" fill="#a3a3a3">70 mm body (balance factor 0.85)</text><text x="336.0" y="337" text-anchor="middle" font-size="12" fill="#a3a3a3">Interposer thickness (&#181;m)</text><text transform="translate(16 163.0) rotate(-90)" text-anchor="middle" font-size="12" fill="#a3a3a3">Net warpage (&#181;m)</text></svg></div>
    <details><summary>Show the chart values</summary><div class="tbl"><table><thead><tr><th>Thickness</th><th>55 mm body</th><th>70 mm body</th></tr></thead><tbody><tr><td>50 &micro;m</td><td>103.5 &micro;m</td><td>139.7 &micro;m</td></tr><tr><td>100 &micro;m</td><td>132.2 &micro;m</td><td>178.4 &micro;m</td></tr><tr><td>200 &micro;m</td><td>147.9 &micro;m</td><td>199.7 &micro;m</td></tr><tr><td>300 &micro;m</td><td>147.8 &micro;m</td><td>199.5 &micro;m</td></tr><tr><td>400 &micro;m</td><td>142.0 &micro;m</td><td>191.7 &micro;m</td></tr><tr><td>600 &micro;m</td><td>124.3 &micro;m</td><td>167.8 &micro;m</td></tr><tr><td>800 &micro;m</td><td>104.7 &micro;m</td><td>141.4 &micro;m</td></tr></tbody></table></div></details>

    <h2>The three presets compared</h2>
    <div class="tbl"><table>
      <thead><tr><th>Preset</th><th>Power</th><th>Junction</th><th>Warpage</th><th>Spec</th><th>Result</th></tr></thead>
      <tbody>
<tr><td>AI accelerator, CoWoS</td><td>700 W</td><td>85.2 &deg;C</td><td>133 &micro;m</td><td>150 &micro;m</td><td>Pass</td></tr>
<tr><td>HPC GPU</td><td>350 W</td><td>92.6 &deg;C</td><td>132 &micro;m</td><td>150 &micro;m</td><td>Pass</td></tr>
<tr><td>Mobile SoC</td><td>15 W</td><td>38.8 &deg;C</td><td>87 &micro;m</td><td>100 &micro;m</td><td>Pass</td></tr>
      </tbody>
    </table></div>

    <h2>Three things to try</h2>
    <ul>
      <li><b>Halve the heatsink resistance</b> to 0.04 &deg;C/W: the junction falls from 92.6 to 78.6 &deg;C.</li>
      <li><b>Grow the package to 80 mm:</b> warpage rises from 132 to 280 &micro;m, because it scales with the side squared.</li>
      <li><b>Thicken the interposer to 800 &micro;m:</b> warpage falls to 105 &micro;m. Stopping at 200 &micro;m raises it to 148 &micro;m.</li>
    </ul>

    <h2>Limits of this model</h2>
    <ul>
      <li>Heat flows in one direction through one evenly powered die. Hot spots make a real chip hotter than this.</li>
      <li>Warpage treats silicon as covering the whole package in a two-layer strip. It leaves out bumps, underfill, mold and layers that soften with heat.</li>
      <li>The balance factor is a number you choose, not something calculated from a stiffener design, and it has a large effect.</li>
      <li>Warpage uses the package side, not its longer diagonal.</li>
      <li>This is for learning the trends. Sign-off needs a finite element analysis and measurement.</li>
    </ul>

    <h2>Questions</h2>
    <details><summary>Why does a larger package warp so much more?</summary><p>For the same curvature, the rise from edge to center grows with the square of the side.</p></details>
    <details><summary>What is the stress-free temperature?</summary><p>The temperature at which the layers were joined and are still flat, usually near the mold curing temperature.</p></details>
    <details><summary>Which thermal layer should be improved first?</summary><p>The largest resistance. In the starting package that is the heatsink, followed by the second TIM.</p></details>
    <p>Related simulators: <a href="/thermal">die thermal</a>, <a href="/chiplet">chiplet packaging</a> and <a href="/electromigration">electromigration</a>.</p>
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
