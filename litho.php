<?php
// Projection-lithography aerial-image simulator — customer-facing page.
// Heavy lifting runs on the 7-node home compute pool: this page POSTs the
// optical + mask config to /edge/litho (same-origin), NGINX load-balances it
// to a node, the node runs the partially coherent Abbe imaging model (source
// integration over diffraction orders, plus DOF and exposure-latitude sweeps)
// and returns JSON, and we render the aerial-image cross-section + metrics
// here. Results are annotated with explanatory text pulled live from the CFS
// knowledge base.
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<title>Lithography Aerial-Image Simulator | Chip Foundry Services</title>
<link rel="canonical" href="https://www.chipfoundryservices.com/lithography">
<meta name="description" content="Model projection-lithography imaging — the aerial-image cross-section, printed CD, image contrast and NILS, k1, the Rayleigh resolution limit, depth of focus and exposure latitude. Explore numerical aperture, partial coherence, off-axis illumination, phase-shift masks and EUV vs 193i. Computed on the Chip Foundry Services compute pool.">
<style>
  :root{ --green:#07C160; --ink:#16181d; --muted:#6b7280; --line:#e6e8eb; --bg:#f5f6f8; --cur:#2f6fb3; --thr:#c0392b; }
  *{ box-sizing:border-box; }
  body{ margin:0; font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif; background:var(--bg); color:var(--ink); }
  .wrap{ max-width:1040px; margin:0 auto; padding:24px 16px 56px; }
  h1{ font-size:24px; margin:0 0 4px; }
  .lede{ color:var(--muted); font-size:14px; margin:0 0 20px; line-height:1.5; }
  .lede a{ color:var(--green); text-decoration:none; }
  .grid{ display:grid; grid-template-columns:340px 1fr; gap:20px; align-items:start; }
  @media(max-width:760px){ .grid{ grid-template-columns:1fr; } }
  .card{ background:#fff; border:1px solid var(--line); border-radius:12px; padding:18px; box-shadow:0 1px 3px rgba(0,0,0,.05); }
  .sect{ font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.04em; color:var(--muted); margin:16px 0 8px; }
  .sect:first-child{ margin-top:0; }
  label{ display:block; font-size:13px; font-weight:600; margin:12px 0 5px; }
  .val{ float:right; color:var(--green); font-weight:700; font-variant-numeric:tabular-nums; }
  input[type=range]{ width:100%; accent-color:var(--green); }
  select,input[type=number]{ width:100%; padding:7px 8px; border:1px solid var(--line); border-radius:7px; font-size:14px; background:#fff; }
  .presets{ display:flex; gap:8px; flex-wrap:wrap; margin-bottom:6px; }
  .preset{ font-size:12px; padding:6px 10px; border:1px solid var(--line); border-radius:999px; background:#fafbfc; cursor:pointer; }
  .preset:hover{ border-color:var(--green); color:var(--green); }
  .two{ display:grid; grid-template-columns:1fr 1fr; gap:10px; }
  button.run{ width:100%; margin-top:18px; background:var(--green); color:#fff; border:0; border-radius:8px; padding:12px; font-size:15px; font-weight:700; cursor:pointer; }
  button.run:disabled{ opacity:.6; cursor:default; }
  .viz{ display:flex; justify-content:center; background:linear-gradient(#fbfcfd,#f3f5f7); border-radius:10px; padding:10px; }
  svg{ max-width:100%; height:auto; }
  table{ width:100%; border-collapse:collapse; margin-top:14px; font-size:14px; }
  td,th{ text-align:left; padding:7px 10px; border-bottom:1px solid var(--line); }
  th{ color:var(--muted); font-weight:600; font-size:12px; text-transform:uppercase; letter-spacing:.03em; }
  td.num{ text-align:right; font-variant-numeric:tabular-nums; font-family:ui-monospace,Menlo,monospace; }
  .verdict{ margin-top:12px; padding:10px 12px; border-radius:8px; font-size:14px; font-weight:600; }
  .warn{ margin-top:8px; padding:9px 12px; border-radius:8px; font-size:13px; background:#fdecea; color:#c0392b; font-weight:600; }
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
  /* display math: let long formulas scroll horizontally on phones instead of overflowing */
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

.kb-diagram{ margin:20px 0; padding:0; }
.kb-diagram img{ display:block; width:100%; height:auto; border-radius:10px; }
.kb-pre{ white-space:pre-wrap; background:#f5f6f8; padding:10px 12px; border-radius:8px; font-size:12px; overflow-x:auto; }
.kb-flow{ margin:18px 0; display:flex; flex-direction:column; align-items:center; gap:6px; }
.kb-fr{ display:flex; flex-wrap:wrap; justify-content:center; gap:10px; width:100%; }
.kb-fn{ border:1px solid #d6d6d6; border-top:3px solid #999; background:#fff; padding:8px 12px; min-width:130px; text-align:center; }
.kb-fn b{ display:block; font-size:13.5px; } .kb-fn span{ display:block; font-size:12px; color:#666; }
.kb-fn.kb-t-green{ border-top-color:#76b900; } .kb-fn.kb-t-orange{ border-top-color:#e8890c; } .kb-fn.kb-t-blue{ border-top-color:#2f7de1; } .kb-fn.kb-t-red{ border-top-color:#d93a3a; } .kb-fn.kb-t-purple{ border-top-color:#8a4fd1; }
.kb-fa{ font-size:18px; color:#888; line-height:1; }
.kb-fg{ border:1px dashed #bdbdbd; padding:10px; width:100%; background:#fafafa; }
.kb-fgh{ text-align:center; margin-bottom:8px; } .kb-fgh b{ display:block; } .kb-fgh span{ font-size:12px; color:#666; }
.kb-fl{ text-align:center; font-size:12px; color:#5f9600; margin-top:8px; }
</style>
<script>
  // MathJax: render $$...$$ display and $...$ inline TeX from the knowledge base.
  // We typeset manually (startup.typeset=false) once the KB HTML is injected.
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
  <h1>Lithography Aerial-Image Simulator</h1>
  <p class="lede">
    Image a line/space grating through a partially coherent projection lens and
    predict what actually prints: the aerial-image cross-section, printed CD,
    image contrast and NILS, the k1 factor and Rayleigh resolution limit, depth
    of focus and exposure latitude. Explore numerical aperture, partial
    coherence, off-axis illumination (annular / dipole), attenuated phase-shift
    masks, defocus, and EUV vs 193i immersion. Runs on the Chip Foundry Services
    distributed compute pool. Reduced-order educational model. See also the
    <a href="/simulate">etch</a>, <a href="/deposition">deposition</a> and
    <a href="/infer">inference</a> simulators and the
    <a href="/edge/">compute-pool status</a>.
  </p>

  <div style="margin:18px 0;padding:14px 20px;background:rgba(118,185,0,0.08);border:1px solid rgba(118,185,0,0.35);border-radius:10px;text-align:center;font-size:0.95rem;">
    <strong>Want expert help applying this to your tapeout?</strong>
    <a href="/request-assessment/" style="color:#5c8f00;font-weight:700;text-decoration:none;margin:0 6px;">Request an Architecture Assessment &rarr;</a>
    or
    <a href="https://buy.stripe.com/5kQeVd6tM6yd1hq8DN97G00" target="_blank" rel="noopener" style="color:#5c8f00;font-weight:700;text-decoration:none;margin:0 6px;">get an Officially Verified Masterclass Certificate &mdash; $100 &rarr;</a>
  </div>

  <div class="grid">
    <!-- ============ controls ============ -->
    <form class="card" id="form" onsubmit="return false;">
      <div class="presets">
        <span class="preset" data-p="arf_dense">193i · dense</span>
        <span class="preset" data-p="arf_dipole">193i · dipole</span>
        <span class="preset" data-p="arf_annular">193i · annular</span>
        <span class="preset" data-p="euv">EUV 13.5</span>
        <span class="preset" data-p="iso">Isolated line</span>
      </div>

      <div class="sect">Optical system</div>
      <label>Wavelength &lambda;</label>
      <select id="wavelength_nm">
        <option value="365">i-line (365 nm)</option>
        <option value="248">KrF (248 nm)</option>
        <option value="193" selected>ArF / 193i (193 nm)</option>
        <option value="13.5">EUV (13.5 nm)</option>
      </select>
      <label>Numerical aperture (NA) <span class="val" id="v_na">1.35</span></label>
      <input type="range" id="na" min="0.25" max="1.55" step="0.01" value="1.35">
      <label>Partial coherence &sigma; <span class="val" id="v_sig">0.90</span></label>
      <input type="range" id="sigma" min="0.10" max="0.98" step="0.01" value="0.90">
      <label>Illumination</label>
      <select id="illumination">
        <option value="conventional">Conventional (disk)</option>
        <option value="annular">Annular</option>
        <option value="dipole" selected>Dipole (off-axis)</option>
      </select>
      <label>Inner &sigma; <span class="val" id="v_sigin">0.00</span> <span style="color:var(--muted);font-weight:400">(annular)</span></label>
      <input type="range" id="sigma_inner" min="0.00" max="0.90" step="0.01" value="0.00">

      <div class="sect">Mask (line/space)</div>
      <label>Pitch <span class="val" id="v_pitch">100 nm</span></label>
      <input type="range" id="pitch_nm" min="24" max="800" step="2" value="100">
      <label>Line width (CD) <span class="val" id="v_line">50 nm</span></label>
      <input type="range" id="linewidth_nm" min="8" max="400" step="1" value="50">
      <label>Mask type</label>
      <select id="mask_type">
        <option value="binary" selected>Binary (chrome-on-glass)</option>
        <option value="attpsm">Attenuated PSM (6%)</option>
      </select>

      <div class="sect">Process</div>
      <label>Defocus <span class="val" id="v_def">0 nm</span></label>
      <input type="range" id="defocus_nm" min="-400" max="400" step="10" value="0">
      <label>Dose-to-clear threshold <span class="val" id="v_thr">0.30</span></label>
      <input type="range" id="threshold" min="0.05" max="0.80" step="0.01" value="0.30">

      <button class="run" id="run">Run simulation</button>
    </form>

    <!-- ============ results ============ -->
    <div class="card">
      <div class="viz" id="viz"><svg viewBox="0 0 600 380" id="svg"></svg></div>
      <div id="err" class="err" style="display:none"></div>
      <div id="verdict" class="verdict" style="display:none"></div>
      <div id="reswarn" class="warn" style="display:none"></div>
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
    <b>Developer API</b> — same model over HTTP (load-balanced across the pool):
    <pre>curl -X POST https://www.chipfoundryservices.com/edge/litho \
  -H "Content-Type: application/json" \
  -d '{"wavelength_nm":193,"na":1.35,"sigma":0.9,"illumination":"dipole",
       "pitch_nm":100,"linewidth_nm":50,"mask_type":"binary","defocus_nm":0}'</pre>
    Returns JSON with <code>outputs</code> (printed CD, contrast, NILS, k1, Rayleigh
    limit, depth of focus, exposure latitude, orders captured), the
    <code>profile.aerial</code> cross-section, the serving <code>node</code>, and
    <code>compute_ms</code>.
  </div>
</div>

<script>
const $ = id => document.getElementById(id);
const ranges = {na:"", sigma:"", sigma_inner:"", pitch_nm:" nm", linewidth_nm:" nm", defocus_nm:" nm", threshold:""};
const rlabels = {na:"v_na", sigma:"v_sig", sigma_inner:"v_sigin", pitch_nm:"v_pitch", linewidth_nm:"v_line", defocus_nm:"v_def", threshold:"v_thr"};
const numFields = ["wavelength_nm","na","sigma","sigma_inner","pitch_nm","linewidth_nm","defocus_nm","threshold"];
const strFields = ["illumination","mask_type"];

function syncLabels(){
  for(const f in rlabels){
    let v = $(f).value;
    if(f==="na"||f==="sigma"||f==="sigma_inner"||f==="threshold") v = parseFloat(v).toFixed(2);
    $(rlabels[f]).textContent = v + ranges[f];
  }
}
Object.keys(ranges).forEach(f => $(f).addEventListener("input", syncLabels));
syncLabels();

const presets = {
  arf_dense:   {wavelength_nm:"193", na:1.35, sigma:0.70, sigma_inner:0.00, illumination:"conventional", pitch_nm:100, linewidth_nm:50, mask_type:"binary", defocus_nm:0, threshold:0.30},
  arf_dipole:  {wavelength_nm:"193", na:1.35, sigma:0.90, sigma_inner:0.00, illumination:"dipole",       pitch_nm:80,  linewidth_nm:40, mask_type:"binary", defocus_nm:0, threshold:0.30},
  arf_annular: {wavelength_nm:"193", na:1.35, sigma:0.85, sigma_inner:0.55, illumination:"annular",      pitch_nm:90,  linewidth_nm:45, mask_type:"attpsm", defocus_nm:0, threshold:0.30},
  euv:         {wavelength_nm:"13.5",na:0.33, sigma:0.60, sigma_inner:0.00, illumination:"dipole",       pitch_nm:32,  linewidth_nm:16, mask_type:"binary", defocus_nm:0, threshold:0.30},
  iso:         {wavelength_nm:"193", na:1.35, sigma:0.50, sigma_inner:0.00, illumination:"conventional", pitch_nm:400, linewidth_nm:80, mask_type:"binary", defocus_nm:0, threshold:0.30},
};
document.querySelectorAll(".preset").forEach(el=>{
  el.onclick = () => { const p = presets[el.dataset.p]; for(const k in p) $(k).value = p[k]; syncLabels(); run(); };
});

function fmt(n, d=1){ return Number(n).toLocaleString(undefined,{maximumFractionDigits:d}); }

// ---- aerial-image cross-section chart (iOS-safe SVG string) ----
function drawAerial(r){
  const aer = r.profile.aerial;            // [[x_nm, intensity], ...]
  const pitch = r.profile.pitch_nm, thr = r.profile.threshold, line = r.profile.linewidth_nm;
  const VW = 600, VH = 380, padL = 54, padR = 16, padT = 18, padB = 58;
  const yMax = Math.max(1.05, Math.max.apply(null, aer.map(p=>p[1])) * 1.08);
  const X = x => padL + (x / pitch) * (VW - padL - padR);
  const Y = v => VH - padB - (v / yMax) * (VH - padT - padB);
  const parts = [];
  parts.push(`<rect x="0" y="0" width="${VW}" height="${VH}" fill="#ffffff"/>`);
  // y gridlines + labels
  for(let i=0;i<=4;i++){
    const v = yMax*i/4, y = Y(v);
    parts.push(`<line x1="${padL}" y1="${y.toFixed(1)}" x2="${VW-padR}" y2="${y.toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${padL-6}" y="${(y+4).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="end">${v.toFixed(2)}</text>`);
  }
  // x labels (position across one pitch)
  for(let i=0;i<=4;i++){
    const x = pitch*i/4;
    parts.push(`<text x="${X(x).toFixed(1)}" y="${(VH-padB+16).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle">${fmt(x,0)}</text>`);
  }
  // axes
  parts.push(`<line x1="${padL}" y1="${VH-padB}" x2="${VW-padR}" y2="${VH-padB}" stroke="#c7ccd3" stroke-width="1"/>`);
  parts.push(`<line x1="${padL}" y1="${padT}" x2="${padL}" y2="${VH-padB}" stroke="#c7ccd3" stroke-width="1"/>`);
  parts.push(`<text x="${((padL+VW-padR)/2).toFixed(1)}" y="${VH-30}" fill="#374151" font-size="12" text-anchor="middle">position across one pitch (nm)</text>`);
  parts.push(`<text x="14" y="${((padT+VH-padB)/2).toFixed(1)}" fill="#374151" font-size="12" text-anchor="middle" transform="rotate(-90 14 ${((padT+VH-padB)/2).toFixed(1)})">image intensity</text>`);
  // threshold line
  const yt = Y(thr);
  parts.push(`<line x1="${padL}" y1="${yt.toFixed(1)}" x2="${VW-padR}" y2="${yt.toFixed(1)}" stroke="#c0392b" stroke-width="1.3" stroke-dasharray="5 3"/>`);
  parts.push(`<text x="${VW-padR}" y="${(yt-5).toFixed(1)}" fill="#c0392b" font-size="11" text-anchor="end">dose-to-clear = ${thr.toFixed(2)}</text>`);
  // mask strip along the bottom: opaque line centred at pitch/2 (width = line)
  const stripY = VH-padB+22, stripH = 12;
  const halfLine = line/2, x0 = X(pitch/2 - halfLine), x1 = X(pitch/2 + halfLine);
  parts.push(`<rect x="${padL}" y="${stripY}" width="${(VW-padR-padL).toFixed(1)}" height="${stripH}" fill="#eef1f4" stroke="#d7dce2" stroke-width="0.5"/>`);
  parts.push(`<rect x="${x0.toFixed(1)}" y="${stripY}" width="${(x1-x0).toFixed(1)}" height="${stripH}" fill="#3a3f47"/>`);
  parts.push(`<text x="${(padL-6)}" y="${(stripY+stripH-2).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="end">mask</text>`);
  // intensity curve
  let path = "";
  for(let i=0;i<aer.length;i++){ path += (i?"L":"M") + X(aer[i][0]).toFixed(1) + " " + Y(aer[i][1]).toFixed(1) + " "; }
  parts.push(`<path d="${path}" fill="none" stroke="#2f6fb3" stroke-width="2.2"/>`);
  // mark printed-line edges: threshold crossings bounding the central dark line
  const cx = pitch/2; let edges = [];
  for(let i=0;i<aer.length-1;i++){
    const a0=aer[i][1], b0=aer[i+1][1];
    if((a0-thr)*(b0-thr)<0){
      const f=(thr-a0)/(b0-a0); edges.push(aer[i][0]+f*(aer[i+1][0]-aer[i][0]));
    }
  }
  edges = edges.filter(e=>Math.abs(e-cx)<pitch*0.5).sort((p,q)=>Math.abs(p-cx)-Math.abs(q-cx)).slice(0,2).sort((p,q)=>p-q);
  if(edges.length===2){
    for(const e of edges){ parts.push(`<line x1="${X(e).toFixed(1)}" y1="${padT}" x2="${X(e).toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="#0a7a43" stroke-width="1" stroke-dasharray="3 3"/>`); }
    const midx = (X(edges[0])+X(edges[1]))/2;
    parts.push(`<text x="${midx.toFixed(1)}" y="${(padT+12).toFixed(1)}" fill="#0a7a43" font-size="11" font-weight="bold" text-anchor="middle">CD ${fmt(r.outputs.printed_line_cd_nm,0)} nm</text>`);
  }
  $("viz").innerHTML = '<svg viewBox="0 0 ' + VW + ' ' + VH + '" width="100%" '
    + 'xmlns="http://www.w3.org/2000/svg" id="svg">' + parts.join("") + '</svg>';
}

function showMetrics(r){
  const o = r.outputs;
  const rows = [
    ["Printed line CD", fmt(o.printed_line_cd_nm,1)+" nm"],
    ["Printed space CD", fmt(o.printed_space_cd_nm,1)+" nm"],
    ["Image contrast", fmt(o.image_contrast,3)],
    ["NILS (norm. image log-slope)", fmt(o.nils,2)],
    ["k1 factor", fmt(o.k1_factor,3)],
    ["Rayleigh limit (min half-pitch)", fmt(o.rayleigh_hp_nm,1)+" nm"],
    ["Depth of focus", "\u00b1"+fmt(o.depth_of_focus_nm/2,0)+" nm ("+fmt(o.depth_of_focus_nm,0)+" nm)"],
    ["Exposure latitude", fmt(o.exposure_latitude_pct,1)+" %"],
    ["Diffraction orders captured", o.orders_captured],
    ["Peak / min intensity", fmt(o.peak_intensity,2)+" / "+fmt(o.min_intensity,2)],
  ];
  $("metrics").innerHTML = "<thead><tr><th>Metric</th><th style='text-align:right'>Value</th></tr></thead><tbody>"
    + rows.map(x=>`<tr><td>${x[0]}</td><td class="num">${x[1]}</td></tr>`).join("") + "</tbody>";

  const v = $("verdict"); v.style.display = "block";
  v.textContent = "Aerial image: " + o.verdict + " \u00b7 contrast " + fmt(o.image_contrast,2) + ", NILS " + fmt(o.nils,1) + ", k1 " + fmt(o.k1_factor,2);
  if(!o.resolvable){ v.style.background="#fdecea"; v.style.color="#c0392b"; }
  else if(/marginal/.test(o.verdict)){ v.style.background="#fff4ea"; v.style.color="#b45c12"; }
  else { v.style.background="#eafaf1"; v.style.color="#0a7a43"; }

  const rw = $("reswarn");
  if(!o.resolvable){
    rw.style.display = "block";
    rw.textContent = "\u26a0 The image contrast collapses \u2014 this pitch will not print with the current optics. Try off-axis illumination (dipole/annular), higher NA, a shorter wavelength, or an attenuated phase-shift mask.";
  } else if(o.k1_factor < 0.28){
    rw.style.display = "block";
    rw.style.background = "#fff4ea"; rw.style.color = "#b45c12";
    rw.textContent = "\u26a0 k1 = " + fmt(o.k1_factor,3) + " is below the 0.25 single-exposure Rayleigh limit \u2014 in a real fab this needs resolution-enhancement techniques or multiple patterning.";
  } else { rw.style.display = "none"; rw.style.background=""; rw.style.color=""; }

  $("nodeline").innerHTML = `Computed on node <b>${r.node}</b> in ${fmt(r.compute_ms,0)} ms &middot; ${fmt(r.steps,0)} source&times;order&times;sample ops &middot; <span style="opacity:.8">${r.model}</span>`;
}

// ---- minimal, safe markdown -> HTML for KB text (math-aware) ----
// LaTeX must survive HTML-escaping and <br> insertion untouched so MathJax can
// typeset it. We pull $$...$$ / \[...\] / $...$ / \(...\) spans out into
// placeholders first, HTML-escape only the prose, then splice the math back in
// (with its <>& escaped so it can't inject tags but keeping the TeX delimiters).
function mdToHtml(s){
  // KB stores newlines as real or JSON-escaped sequences; normalise first.
  s = String(s).replace(/\\r\\n|\\r|\\n/g, "\n").replace(/\\t/g, "  ").replace(/\r\n?/g, "\n");
  const esc = v => String(v).replace(/&/g,"&amp;").replace(/"/g,"&quot;").replace(/</g,"&lt;").replace(/>/g,"&gt;");
  const diagrams = [];
  const keep = h => { const i = diagrams.length; diagrams.push(h); return "\n\n\u0000D" + i + "\u0000\n\n"; };
  // ```flowchart {json}``` -> simple escaped boxes
  s = s.replace(/```flowchart[ \t]*\n([\s\S]*?)```/gi, (_, code) => {
    let spec; try { spec = JSON.parse(code.trim()); } catch(e) { return keep('<pre class="kb-pre">' + esc(code.trim()) + '</pre>'); }
    const node = it => '<div class="kb-fn kb-t-' + String(it.tone||'neutral').replace(/[^a-z]/gi,'').toLowerCase() + '"><b>' + esc(it.title||'') + '</b>' + (it.sub ? '<span>' + esc(it.sub) + '</span>' : '') + '</div>';
    let out = '<figure class="kb-flow">';
    for (const r of (spec && spec.rows) || []) {
      if (r.type === 'arrow') { out += '<div class="kb-fa">&darr;</div>'; continue; }
      const items = (r.items || []).map(node).join('');
      if (r.type === 'group') out += '<div class="kb-fg"><div class="kb-fgh"><b>' + esc(r.title||'') + '</b>' + (r.note ? '<span>' + esc(r.note) + '</span>' : '') + '</div><div class="kb-fr">' + items + '</div>' + (r.loop ? '<div class="kb-fl">&#8635; ' + esc(r.loop) + '</div>' : '') + '</div>';
      else out += '<div class="kb-fr">' + items + '</div>';
    }
    return keep(out + '</figure>');
  });
  // ```svg``` or bare <svg> -> sanitised, isolated <img> (KB markup is never inserted into the page)
  s = s.replace(/```(?:svg|xml|html)?\s*(<svg\b[\s\S]*?<\/svg>)\s*```|(<svg\b[\s\S]*?<\/svg>)/gi, (_, fenced, bare) => {
    const doc = new DOMParser().parseFromString(fenced || bare, "image/svg+xml");
    const svg = doc.documentElement;
    if(svg.localName !== "svg" || doc.querySelector("parsererror")) return "";
    svg.querySelectorAll("script, foreignObject, iframe, object, embed, style, image, use, a, animate, animateTransform, set").forEach(el => el.remove());
    for(const el of [svg, ...svg.querySelectorAll("*")]){
      for(const attr of [...el.attributes]){
        if(/^on/i.test(attr.name) || /href$/i.test(attr.name) || /url\s*\(/i.test(attr.value) || attr.name === "style") el.removeAttribute(attr.name);
      }
    }
    svg.setAttribute("xmlns", "http://www.w3.org/2000/svg");
    const title = svg.querySelector("title, text");
    const src = encodeURIComponent(new XMLSerializer().serializeToString(svg)).replace(/'/g,"%27");
    return keep('<figure class="kb-diagram"><img src="data:image/svg+xml;charset=utf-8,' + src + '" alt="' + esc(title ? title.textContent : "Diagram") + '" loading="eager"></figure>');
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
    if(/^\u0000D\d+\u0000$/.test(b)) return b;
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
    if(/^---+$/.test(b)) return "<hr>";
    return `<p>${b.replace(/\n/g,"<br>")}</p>`;
  });
  let html = blocks.join("");
  html = html.replace(/\u0000M(\d+)\u0000/g, (_, i) => math[+i].replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;"));
  html = html.replace(/\u0000D(\d+)\u0000/g, (_, i) => diagrams[+i]);
  return html;
}
function typesetKB(){
  const el = $("kbBody");
  if(!el) return;
  if(window.MathJax && MathJax.typesetPromise){
    MathJax.typesetPromise([el]).catch(()=>{});
  } else {
    setTimeout(typesetKB, 200);   // script still loading
  }
}

async function loadKB(o, inp){
  let second;
  if(parseFloat(inp.wavelength_nm) <= 20) second = "extreme ultraviolet lithography";
  else if(parseFloat(inp.na) > 1.0) second = "immersion lithography";
  else if(inp.illumination !== "conventional") second = "resolution enhancement techniques";
  else if(Math.abs(parseFloat(inp.defocus_nm)) > 0 || o.depth_of_focus_nm < 100) second = "depth of focus";
  else second = "numerical aperture";
  const queries = ["photolithography", second];
  const seen = {}; const out = [];
  for(const q of queries){
    try{
      const res = await fetch("/api.php?q=" + encodeURIComponent(q));
      const j = await res.json();
      let txt = (j && j.response) ? j.response.trim() : "";
      if(!txt || /Information Not Found/i.test(txt)) continue;
      const key = txt.slice(0,60); if(seen[key]) continue; seen[key]=1;
      out.push(`<div class="kb-block">${mdToHtml(txt)}</div>`);
    }catch(e){}
  }
  if(out.length){ $("kbBody").innerHTML = out.join(""); $("kb").style.display = "block"; typesetKB(); }
}

async function run(){
  const btn = $("run"); btn.disabled = true; btn.textContent = "Running on pool\u2026";
  $("err").style.display = "none";
  const body = {};
  for(const f of numFields) body[f] = parseFloat($(f).value);
  for(const f of strFields) body[f] = $(f).value;
  // inner sigma only meaningful for annular illumination
  if(body.illumination !== "annular") body.sigma_inner = 0;
  try{
    const res = await fetch("/edge/litho", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(body)});
    if(!res.ok) throw new Error("HTTP "+res.status);
    const r = await res.json();
    if(r.error) throw new Error(r.error);
    drawAerial(r); showMetrics(r); loadKB(r.outputs, r.inputs);
  }catch(e){
    $("err").style.display = "block";
    $("err").textContent = "Simulation failed: " + e.message + " (the compute pool may be temporarily unavailable \u2014 try again).";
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
