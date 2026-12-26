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
<meta name="description" content="Model projection-lithography imaging — the aerial-image cross-section, printed CD, image contrast and NILS, k1, the Rayleigh resolution limit, depth of focus and exposure latitude. Explore numerical aperture, partial coherence, off-axis illumination, phase-shift masks and EUV vs 193i. Computed on an NVIDIA GPU in the Chip Foundry Services compute pool.">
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
.kb-fn b{ display:block; font-size:13.5px; } .kb-fn>span{ display:block; font-size:12px; color:#666; }
.kb-fn.kb-t-green{ border-top-color:#76b900; } .kb-fn.kb-t-orange{ border-top-color:#e8890c; } .kb-fn.kb-t-blue{ border-top-color:#2f7de1; } .kb-fn.kb-t-red{ border-top-color:#d93a3a; } .kb-fn.kb-t-purple{ border-top-color:#8a4fd1; }
.kb-fa{ font-size:18px; color:#888; line-height:1; }
.kb-fg{ border:1px dashed #bdbdbd; padding:10px; width:100%; background:#fafafa; }
.kb-fgh{ text-align:center; margin-bottom:8px; } .kb-fgh b{ display:block; } .kb-fgh>span{ font-size:12px; color:#666; }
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
  <h1>Lithography Aerial-Image Simulator</h1>
  <p class="lede">
    This simulator shows how light prints fine lines onto a chip. Choose the light, the lens and the pattern, and see whether the pattern comes out sharp or blurs away. It runs on an NVIDIA GPU at Chip Foundry Services, with other servers as backup. It is a simplified teaching model. See also the
    <a href="/simulate">etch</a>, <a href="/deposition">deposition</a> and
    <a href="/infer">inference</a> simulators and the
    <a href="/edge/">server status</a>.
  </p>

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
    <p class="src">Kun Liu, Chief Executive Officer, Chip Foundry Services LLC.</p>
    <div class="kb-body" id="kbBody"></div>
  </div>

  <div class="api">
    <b>Developer API</b> — same model over HTTP (served by a GPU node, with other servers as backup):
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
  arf_dense:   {wavelength_nm:"193", na:1.35, sigma:0.70, sigma_inner:0.00, illumination:"conventional", pitch_nm:140, linewidth_nm:70, mask_type:"binary", defocus_nm:0, threshold:0.30},
  arf_dipole:  {wavelength_nm:"193", na:1.35, sigma:0.90, sigma_inner:0.00, illumination:"dipole",       pitch_nm:80,  linewidth_nm:40, mask_type:"binary", defocus_nm:0, threshold:0.30},
  arf_annular: {wavelength_nm:"193", na:1.35, sigma:0.85, sigma_inner:0.55, illumination:"annular",      pitch_nm:120, linewidth_nm:60, mask_type:"attpsm", defocus_nm:0, threshold:0.25},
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
  parts.push(`<text x="${((padL+VW-padR)/2).toFixed(1)}" y="${VH-8}" fill="#374151" font-size="12" text-anchor="middle">position across one pitch (nm)</text>`);
  parts.push(`<text x="14" y="${((padT+VH-padB)/2).toFixed(1)}" fill="#374151" font-size="12" text-anchor="middle" transform="rotate(-90 14 ${((padT+VH-padB)/2).toFixed(1)})">image intensity</text>`);
  // threshold line
  const yt = Y(thr);
  parts.push(`<line x1="${padL}" y1="${yt.toFixed(1)}" x2="${VW-padR}" y2="${yt.toFixed(1)}" stroke="#c0392b" stroke-width="1.3" stroke-dasharray="5 3"/>`);
  parts.push(`<text x="${VW-padR}" y="${(yt-5).toFixed(1)}" fill="#c0392b" font-size="11" text-anchor="end">print threshold ${thr.toFixed(2)}</text>`);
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
  const target = r.inputs.linewidth_nm, off = Math.abs(o.printed_line_cd_nm - target) / target;
  const head = !o.resolvable ? "The pattern does not print." : /excellent/.test(o.verdict) ? "Prints very well." : /marginal/.test(o.verdict) ? "Prints, but only just." : "Prints, with a reasonable safety margin.";
  v.textContent = "Result: " + head + " The contrast is " + fmt(o.image_contrast,2) + " (at least 0.4 is needed)."
    + (o.resolvable ? " The printed line is " + fmt(o.printed_line_cd_nm,1) + " nm against a target of " + fmt(target,0) + " nm." + (off > 0.105 ? " That is more than 10% off target." : "") : "");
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
    rw.textContent = "\u26a0 This pattern is close to or below the limit for a single exposure. A real factory would need special techniques or two printing steps.";
  } else { rw.style.display = "none"; rw.style.background=""; rw.style.color=""; }

  $("nodeline").textContent = "Computed on a Chip Foundry Services server in " + fmt(r.compute_ms,0) + " ms.";
}

// ---- minimal, safe markdown -> HTML for KB text (math-aware) ----
// LaTeX must survive HTML-escaping and <br> insertion untouched so MathJax can
// typeset it. We pull $$...$$ / \[...\] / $...$ / \(...\) spans out into
// placeholders first, HTML-escape only the prose, then splice the math back in
// (with its <>& escaped so it can't inject tags but keeping the TeX delimiters).
function mdToHtml(s){
  if (typeof window.cfsMdToHtml === 'function') {
    return window.cfsMdToHtml(s, typeof renderFlowchart === 'function' ? renderFlowchart : null);
  }
  return String(s || '');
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
  const btn = $("run"); btn.disabled = true; btn.textContent = "Running\u2026";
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
    $("err").textContent = "Simulation failed: " + e.message + " (the server may be temporarily unavailable \u2014 try again).";
  }finally{
    btn.disabled = false; btn.textContent = "Run simulation";
  }
}
$("run").onclick = run;
run();   // run once on load with defaults
</script>


<section class="card guide" id="guide">
    <h2>What the simulator calculates</h2>
    <p>Chip patterns are printed with light. Light passes through a <b>mask</b> that carries the pattern, then through a lens that focuses a smaller copy onto a light-sensitive coating on the wafer. Fine patterns blur, and this simulator shows how much.</p>
    <h3>1. How tight the pattern is</h3>
    $$k_1=\frac{(p/2)\,\mathrm{NA}}{\lambda}$$
    <p>\(p\) is the pitch (one line plus one gap), \(\mathrm{NA}\) measures how wide an angle the lens collects and \(\lambda\) is the wavelength of the light. The smaller \(k_1\), the harder the printing. A single exposure cannot go below \(k_1=0.25\).</p>
    <h3>2. The image</h3>
    $$I(x)=\frac{1}{N}\sum_{s=1}^{N}\Big|\sum_{m} c_m\,e^{\,2\pi i m x/p}\Big|^2$$
    <p>The mask splits light into separate beams, numbered \(m\), with strengths \(c_m\). Only beams that fit through the lens are added. The result is averaged over \(N\) points of the light source.</p>
    <h3>3. How sharp the image is</h3>
    $$C=\frac{I_{\max}-I_{\min}}{I_{\max}+I_{\min}}$$
    <p>\(C\) is the contrast, from 0 (a grey blur) to 1 (fully dark and bright).</p>
    <h3>4. Room for focus error</h3>
    $$\mathrm{DOF}\propto\frac{\lambda}{\mathrm{NA}^2}$$
    <p>\(\mathrm{DOF}\) is the depth of focus: how far the wafer can move up or down and still print well. The formula shows the trend; the simulator itself finds the figure by stepping the focus in 50 nm steps and checking the image at each. A wider lens resolves finer lines but has less of it.</p>

    <h2>Worked example: the page's starting settings</h2>
    <p>193 nm light, NA 1.35 (a water immersion lens), two-pole lighting, 50 nm lines with 50 nm gaps.</p>
    <ol>
      <li>\(k_1=50\times1.35/193=0.35\).</li>
      <li>Contrast: 0.91, a sharp image.</li>
      <li>Printed line: 44.8 nm against a target of 50 nm, about 10% narrow.</li>
      <li>Depth of focus: 300 nm in this model.</li>
      <li>Exposure latitude, the room for error in light dose: 26.9%.</li>
    </ol>

    <h2>Why the shape of the light matters</h2>
    <p>Each point is a pattern with equal lines and gaps.</p>
    <div class="chart"><svg viewBox="0 0 640 350" role="img" aria-label="Image contrast against line spacing. Two-pole lighting keeps high contrast down to much tighter spacing than ordinary lighting."><line x1="58" x2="616" y1="298.0" y2="298.0" stroke="#333333"/><text x="50" y="302.0" text-anchor="end" font-size="11" fill="#a3a3a3">0.0</text><line x1="58" x2="616" y1="249.2" y2="249.2" stroke="#333333"/><text x="50" y="253.2" text-anchor="end" font-size="11" fill="#a3a3a3">0.2</text><line x1="58" x2="616" y1="200.4" y2="200.4" stroke="#333333"/><text x="50" y="204.4" text-anchor="end" font-size="11" fill="#a3a3a3">0.4</text><line x1="58" x2="616" y1="151.6" y2="151.6" stroke="#333333"/><text x="50" y="155.6" text-anchor="end" font-size="11" fill="#a3a3a3">0.6</text><line x1="58" x2="616" y1="102.8" y2="102.8" stroke="#333333"/><text x="50" y="106.8" text-anchor="end" font-size="11" fill="#a3a3a3">0.8</text><line x1="58" x2="616" y1="54.0" y2="54.0" stroke="#333333"/><text x="50" y="58.0" text-anchor="end" font-size="11" fill="#a3a3a3">1.0</text><text x="100.9" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">80</text><text x="186.8" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">100</text><text x="272.6" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">120</text><text x="358.5" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">140</text><text x="444.3" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">160</text><text x="530.2" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">180</text><text x="616.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">200</text><polyline fill="none" stroke="#3987e5" stroke-width="2" points="58.0,298.0 79.5,298.0 100.9,76.9 122.4,78.2 143.8,76.9 165.3,76.0 186.8,76.9 208.2,77.9 229.7,76.9 251.2,76.2 272.6,76.9 294.1,77.7 315.5,76.9 337.0,76.2 358.5,76.9 379.9,77.7 401.4,76.9 422.8,76.4 444.3,76.9 465.8,77.4 487.2,76.9 508.7,76.4 530.2,76.9 551.6,77.4 573.1,76.9 594.5,76.4 616.0,71.8"/><line x1="58" x2="74" y1="18" y2="18" stroke="#3987e5" stroke-width="3"/><text x="79" y="22" font-size="12" fill="#a3a3a3">Two-pole (dipole)</text><polyline fill="none" stroke="#d95926" stroke-width="2" points="58.0,298.0 79.5,298.0 100.9,298.0 122.4,296.0 143.8,278.7 165.3,261.9 186.8,240.4 208.2,216.7 229.7,196.3 251.2,174.8 272.6,160.4 294.1,145.7 315.5,128.9 337.0,117.7 358.5,106.9 379.9,97.4 401.4,90.1 422.8,85.5 444.3,80.1 465.8,78.6 487.2,75.7 508.7,73.5 530.2,73.0 551.6,71.6 573.1,70.6 594.5,70.3 616.0,69.6"/><line x1="228" x2="244" y1="18" y2="18" stroke="#d95926" stroke-width="3"/><text x="249" y="22" font-size="12" fill="#a3a3a3">Ordinary disk</text><line x1="58" x2="616" y1="200.4" y2="200.4" stroke="#a3a3a3" stroke-dasharray="5 4"/><line x1="368" x2="384" y1="18" y2="18" stroke="#a3a3a3" stroke-width="2" stroke-dasharray="5 4"/><text x="389" y="22" font-size="12" fill="#a3a3a3">Minimum to print</text><text x="337.0" y="342" text-anchor="middle" font-size="12" fill="#a3a3a3">Pitch: line plus gap (nm)</text><text transform="translate(16 176.0) rotate(-90)" text-anchor="middle" font-size="12" fill="#a3a3a3">Image contrast</text></svg></div>
    <details><summary>Show the chart values</summary><div class="tbl"><table><thead><tr><th>Pitch</th><th>Two-pole</th><th>Ordinary disk</th></tr></thead><tbody><tr><td>70 nm</td><td>0.00</td><td>0.00</td></tr><tr><td>80 nm</td><td>0.91</td><td>0.00</td></tr><tr><td>90 nm</td><td>0.91</td><td>0.08</td></tr><tr><td>100 nm</td><td>0.91</td><td>0.24</td></tr><tr><td>120 nm</td><td>0.91</td><td>0.56</td></tr><tr><td>140 nm</td><td>0.91</td><td>0.78</td></tr><tr><td>160 nm</td><td>0.91</td><td>0.89</td></tr><tr><td>180 nm</td><td>0.91</td><td>0.92</td></tr><tr><td>200 nm</td><td>0.93</td><td>0.94</td></tr></tbody></table></div></details>

    <h2>The five presets compared</h2>
    <div class="tbl"><table>
      <thead><tr><th>Preset</th><th>Pitch</th><th>Target line</th><th>Printed line</th><th>Contrast</th><th>\(k_1\)</th><th>Depth of focus</th></tr></thead>
      <tbody>
<tr><td>193i · dense</td><td>140 nm</td><td>70 nm</td><td>63.6 nm</td><td>0.78</td><td>0.49</td><td>100 nm</td></tr>
<tr><td>193i · dipole</td><td>80 nm</td><td>40 nm</td><td>35.9 nm</td><td>0.91</td><td>0.28</td><td>200 nm</td></tr>
<tr><td>193i · annular</td><td>120 nm</td><td>60 nm</td><td>60.6 nm</td><td>0.79</td><td>0.42</td><td>200 nm</td></tr>
<tr><td>EUV 13.5</td><td>32 nm</td><td>16 nm</td><td>14.3 nm</td><td>0.91</td><td>0.39</td><td>300 nm</td></tr>
<tr><td>Isolated line</td><td>400 nm</td><td>80 nm</td><td>89.0 nm</td><td>0.97</td><td>1.40</td><td>100 nm</td></tr>
      </tbody>
    </table></div>
    <p>The EUV preset uses 13.5 nm light, so it prints far finer lines with a much smaller NA.</p>

    <h2>What changes the answer</h2>
    <p>Each line changes one thing from the starting settings, which give a contrast of 0.91. Below about 0.4 the pattern does not print.</p>
    <ul>
      <li><b>Ordinary disk lighting</b>: 0.37, so it does not print.</li>
      <li><b>A phase-shift mask</b>, which lets a little reversed light through the dark areas: 1.00.</li>
      <li><b>Focus off by 100 nm</b>: 0.74. Off by 200 nm: 0.33.</li>
      <li><b>A narrower lens</b> (NA 0.93): 0.00.</li>
      <li><b>Longer wavelength</b> (248 nm): 0.20.</li>
    </ul>

    <h2>In a real factory</h2>
    <p>Engineers also reshape the mask patterns to correct for blur, a method called <a href="/glossary.php?term=optical-proximity-correction">optical proximity correction</a>. <a href="/blog/what-is-euv-lithography.php">EUV light</a> has its own problem: each photon carries about 14 times the energy of a 193 nm photon. The same dose therefore contains fewer photons, and their random arrival makes line edges rougher.</p>

    <h2>Limits of this model</h2>
    <ul>
      <li>It images only straight, evenly spaced lines.</li>
      <li>The two-pole setting always places its poles in the best position for the chosen pitch.</li>
      <li>It does not model the coating's chemistry, lens flaws, mask thickness or the mirrors of an EUV scanner.</li>
      <li>Its focus calculation is simplified and is least accurate for wide-angle lenses.</li>
      <li>Very close to the theoretical limit it stops printing slightly earlier than ideal optics would.</li>
    </ul>

    <h2>Questions</h2>
    <details><summary>What is immersion lithography?</summary><p>Water fills the space between lens and wafer, which allows an NA above 1.</p></details>
    <details><summary>What is off-axis lighting?</summary><p>Light arrives at the mask at an angle, so that the beams carrying the fine detail fit through the lens.</p></details>
    <details><summary>What if one exposure is not enough?</summary><p>Factories split a pattern into two or more printing steps, called multiple patterning.</p></details>
    <p>Related simulators: <a href="/lithography">lithography on a GPU</a>, <a href="/deposition">deposition</a> and <a href="/yield">die yield</a>.</p>
    <p class="byline">Published by Chip Foundry Services LLC. Figures are this simulator's own outputs on 23 December 2026. Found an error? <a href="/contact/">Contact us</a>.</p>
    <h2>About the Author</h2>
    <p><b>Kun Liu</b>, Chief Executive Officer, Chip Foundry Services LLC. He earned a four-year bachelor's degree in Automation from Harbin University of Science and Technology and has worked in the semiconductor industry for more than 22 years, from 2004 to 2026.</p>
    <p>Kun Liu writes and oversees the technical content on this site, drawing on more than two decades of hands-on work in the semiconductor industry.</p>
  </section>
<script>document.addEventListener("DOMContentLoaded",function(){if(window.renderMathInElement)renderMathInElement(document.getElementById("guide"),{delimiters:[{left:"$$",right:"$$",display:true},{left:"\\(",right:"\\)",display:false}],throwOnError:false});});</script>
<script>window.addEventListener("load",function(){for(const el of document.querySelectorAll("#guide, .lede"))renderMathInElement(el,{delimiters:[{left:"$$",right:"$$",display:true},{left:"\\(",right:"\\)",display:false}],throwOnError:false});});</script>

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
