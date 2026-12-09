<?php
// 2.5D / CoWoS package thermal + warpage simulator — customer-facing page.
// Heavy lifting runs on the Chip Foundry Services compute pool: this page POSTs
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
<meta name="description" content="Run a 2.5D / CoWoS advanced-package sign-off simulation in your browser — computed on the Chip Foundry Services compute pool. Build the junction-to-ambient thermal resistance stack theta_JA = R_TIM1 + R_lid + R_TIM2 + R_heatsink (each R = t/kA), get the junction temperature Tj = T_ambient + P*theta_JA and the headroom to Tj_max, and see which layer of the TIM/lid/heatsink stack dominates the heat path. Then compute the Timoshenko bimetallic warpage: the silicon interposer (CTE ~2.6 ppm/degC) bonded to an organic substrate (CTE ~17 ppm/degC) bends like a bimetal on cooling from the mold-cure temperature, giving a coplanarity sagitta that scales with the CTE mismatch, the delta-T and the package span squared. Stiffener rings and balanced mold caps knock the raw warpage down. A high-power AI accelerator ships only if it clears BOTH the Tj_max thermal gate and the JEDEC coplanarity spec. Reduced-order educational model of chiplet / CoWoS package integration.">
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
  <h1>2.5D / CoWoS Package Thermal &amp; Warpage Simulator</h1>
  <p class="lede">
    Model <b>whether an advanced package survives sign-off</b> &mdash; then run it: the simulation executes on the
    Chip Foundry Services distributed compute pool. A high-power AI accelerator is a stack of silicon on an organic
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
      <input type="range" id="total_power_w" min="10" max="1000" step="10" value="350">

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
    <p class="src">Explanatory text pulled live from the <a href="/glossary.php">CFS knowledge base</a>.</p>
    <div class="kb-body" id="kbBody"></div>
  </div>

  <div class="api">
    <b>Developer API</b> — same simulation over HTTP (load-balanced across the pool):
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
  accel:  {total_power_w:700, die_area_mm2:1200, tim1_thickness_um:30, tim1_conductivity_w_mk:8,  tim2_thickness_um:150, sink_resistance_c_w:0.04, ambient_c:35, tj_max_c:105, substrate_size_mm:70, interposer_thickness_um:200, substrate_cte_ppm:17, stress_free_temp_c:180, warpage_balance_factor:0.85, warpage_spec_um:150},
  gpu:    {total_power_w:350, die_area_mm2:600,  tim1_thickness_um:50, tim1_conductivity_w_mk:5,  tim2_thickness_um:200, sink_resistance_c_w:0.08, ambient_c:35, tj_max_c:105, substrate_size_mm:55, interposer_thickness_um:100, substrate_cte_ppm:17, stress_free_temp_c:180, warpage_balance_factor:0.82, warpage_spec_um:150},
  mobile: {total_power_w:15,  die_area_mm2:100,  tim1_thickness_um:20, tim1_conductivity_w_mk:6,  tim2_thickness_um:100, sink_resistance_c_w:0.40, ambient_c:30, tj_max_c:110, substrate_size_mm:35, interposer_thickness_um:80,  substrate_cte_ppm:15, stress_free_temp_c:165, warpage_balance_factor:0.50, warpage_spec_um:100},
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
