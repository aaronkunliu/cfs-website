<?php
// CVD/ALD conformal step-coverage simulator — customer-facing page.
// Heavy lifting runs on the 7-node home compute pool: this page POSTs the
// recipe to /edge/deposit (same-origin), NGINX load-balances it to a node,
// the node computes the film profile and returns JSON, and we render it here.
// Results are annotated with explanatory text pulled live from the CFS
// knowledge base (/api.php?q=).
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<title>CVD / ALD Deposition &amp; Step-Coverage Simulator | Chip Foundry Services</title>
<link rel="canonical" href="https://www.chipfoundryservices.com/deposition">
<meta name="description" content="Run a CVD/ALD conformal-deposition (step-coverage) simulation in your browser — computed on the Chip Foundry Services compute pool. Explore conformality, step coverage, breadloafing and keyhole void formation.">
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
  .presets{ display:flex; gap:8px; flex-wrap:wrap; margin-bottom:14px; }
  .preset{ font-size:12px; padding:6px 10px; border:1px solid var(--line); border-radius:999px; background:#fafbfc; cursor:pointer; }
  .preset:hover{ border-color:var(--green); color:var(--green); }
  button.run{ width:100%; margin-top:18px; background:var(--green); color:#fff; border:0; border-radius:8px; padding:12px; font-size:15px; font-weight:700; cursor:pointer; }
  button.run:disabled{ opacity:.6; cursor:default; }
  .viz{ display:flex; justify-content:center; background:linear-gradient(#fbfcfd,#f3f5f7); border-radius:10px; padding:10px; }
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
  <h1>CVD / ALD Deposition &amp; Step-Coverage Simulator</h1>
  <p class="lede">
    Set a conformal-deposition recipe and run it — the simulation executes on the
    Chip Foundry Services distributed compute pool and returns the predicted film
    profile inside a trench: step coverage, conformality, breadloafing and keyhole
    void formation. Reduced-order educational model. See also the
    <a href="/simulate">plasma-etch simulator</a> and the
    <a href="/edge/">compute-pool status</a>.
  </p>

  <div class="grid">
    <!-- ============ controls ============ -->
    <form class="card" id="form" onsubmit="return false;">
      <div class="presets">
        <span class="preset" data-p="ald">ALD (conformal)</span>
        <span class="preset" data-p="pecvd">PECVD (moderate)</span>
        <span class="preset" data-p="pinch">High-sticking (void)</span>
      </div>

      <label>Trench width (opening CD) <span class="val" id="v_w">100 nm</span></label>
      <input type="range" id="trench_width_nm" min="20" max="1000" step="10" value="100">

      <label>Trench depth <span class="val" id="v_d">600 nm</span></label>
      <input type="range" id="trench_depth_nm" min="50" max="4000" step="50" value="600">

      <label>Target film thickness <span class="val" id="v_t">30 nm</span></label>
      <input type="range" id="target_thickness_nm" min="2" max="300" step="2" value="30">

      <label>Sticking coefficient <span class="val" id="v_s">0.10</span></label>
      <input type="range" id="sticking_coeff" min="0.01" max="1" step="0.01" value="0.10">

      <button class="run" id="run">Run simulation</button>
    </form>

    <!-- ============ results ============ -->
    <div class="card">
      <div class="viz" id="viz"><svg viewBox="0 0 600 380" id="svg"></svg></div>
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
    <pre>curl -X POST https://www.chipfoundryservices.com/edge/deposit \
  -H "Content-Type: application/json" \
  -d '{"trench_width_nm":100,"trench_depth_nm":600,
       "target_thickness_nm":30,"sticking_coeff":0.10}'</pre>
    Returns JSON with <code>outputs</code> (conformality, step coverage, thicknesses,
    remaining opening, pinch-off flag), the full <code>profile</code> point list,
    the serving <code>node</code>, and <code>compute_ms</code>.
  </div>
</div>

<script>
const $ = id => document.getElementById(id);
const fields = ["trench_width_nm","trench_depth_nm","target_thickness_nm","sticking_coeff"];
const units  = {trench_width_nm:" nm", trench_depth_nm:" nm", target_thickness_nm:" nm", sticking_coeff:""};
const labels = {trench_width_nm:"v_w", trench_depth_nm:"v_d", target_thickness_nm:"v_t", sticking_coeff:"v_s"};

function syncLabels(){
  for(const f of fields){
    let v = $(f).value;
    if(f==="sticking_coeff") v = parseFloat(v).toFixed(2);
    $(labels[f]).textContent = v + units[f];
  }
}
fields.forEach(f => $(f).addEventListener("input", syncLabels));
syncLabels();

const presets = {
  ald:   {trench_width_nm:80,  trench_depth_nm:640, target_thickness_nm:20, sticking_coeff:0.02},
  pecvd: {trench_width_nm:120, trench_depth_nm:480, target_thickness_nm:40, sticking_coeff:0.35},
  pinch: {trench_width_nm:100, trench_depth_nm:800, target_thickness_nm:60, sticking_coeff:0.85},
};
document.querySelectorAll(".preset").forEach(el=>{
  el.onclick = () => { const p = presets[el.dataset.p]; for(const k in p) $(k).value = p[k]; syncLabels(); run(); };
});

function fmt(n, d=1){ return Number(n).toLocaleString(undefined,{maximumFractionDigits:d}); }

function drawProfile(r){
  const rw = r.profile.right_wall;     // [[x_from_center(inner film surface), depth], ...]
  const half = r.profile.half_width_nm;
  const D  = Math.max(r.profile.depth_nm, 1);
  const o = r.outputs;
  const topT = Math.max(o.top_thickness_nm, 0);
  const botT = Math.max(o.bottom_thickness_nm, 0);

  const halfW = half + Math.max(topT*1.6, half*0.55) + 12;  // drawing half-width (nm)
  const fieldH = topT + Math.max(D*0.05, 6);                // film-on-field cap above surface
  const subBelow = Math.max(D*0.10, 14);                    // substrate shown below trench
  const totalH = fieldH + D + subBelow;
  const VW = 600, VH = 380, pad = 16;
  const sx = (VW - 2*pad) / (2*halfW);
  const sy = (VH - 2*pad) / totalH;
  const X  = xnm => pad + (xnm + halfW) * sx;               // center at 0
  const Y  = ynm => pad + (ynm + fieldH) * sy;             // 0 = wafer surface

  const surfY = Y(0), botY = Y(D);
  const parts = [];

  // 1. silicon substrate: full lower slab
  parts.push(`<rect x="${pad}" y="${surfY.toFixed(1)}" width="${(VW-2*pad).toFixed(1)}" height="${(VH-pad-surfY).toFixed(1)}" fill="#3a4a63"/>`);
  // 2. the original etched trench (width = 2*half) drawn as film-coloured block
  const wallL = X(-half), wallR = X(half);
  parts.push(`<rect x="${wallL.toFixed(1)}" y="${surfY.toFixed(1)}" width="${(wallR-wallL).toFixed(1)}" height="${(botY-surfY).toFixed(1)}" fill="#4f9cf9"/>`);
  // 3. film cap on the top field (both sides of the trench)
  const capY = Y(-topT);
  parts.push(`<rect x="${pad}" y="${capY.toFixed(1)}" width="${(wallL-pad).toFixed(1)}" height="${(surfY-capY).toFixed(1)}" fill="#4f9cf9"/>`);
  parts.push(`<rect x="${wallR.toFixed(1)}" y="${capY.toFixed(1)}" width="${(VW-pad-wallR).toFixed(1)}" height="${(surfY-capY).toFixed(1)}" fill="#4f9cf9"/>`);
  // 4. remaining open cavity (the hole not yet filled) as a polygon -> shows
  //    conformal lining, taper, or a pinched keyhole void automatically.
  const cavDepth = Math.max(D - botT, 0);
  const rpts = rw.filter(p => p[1] <= cavDepth);
  if(rpts.length >= 2){
    let poly = "";
    for(const p of rpts){ poly += `${X(p[0]).toFixed(1)},${Y(p[1]).toFixed(1)} `; }
    for(let i=rpts.length-1;i>=0;i--){ poly += `${X(-rpts[i][0]).toFixed(1)},${Y(rpts[i][1]).toFixed(1)} `; }
    parts.push(`<polygon points="${poly}" fill="#eef2f7" stroke="#1f2a3a" stroke-width="1"/>`);
  }
  // 5. void marker on pinch-off
  if(o.pinch_off){
    const vy = Y(cavDepth*0.55);
    parts.push(`<text x="${X(0).toFixed(1)}" y="${vy.toFixed(1)}" fill="#c0392b" font-size="12" font-weight="bold" text-anchor="middle">void</text>`);
  }
  // 6. surface line + labels
  parts.push(`<line x1="${pad}" y1="${surfY.toFixed(1)}" x2="${(VW-pad).toFixed(1)}" y2="${surfY.toFixed(1)}" stroke="#1f2a3a" stroke-width="0.7" stroke-dasharray="2 3"/>`);
  parts.push(`<text x="${pad+4}" y="${(capY-3).toFixed(1)}" fill="#2f6fb3" font-size="11">film (${fmt(topT,0)} nm)</text>`);
  parts.push(`<text x="${(VW-pad-52).toFixed(1)}" y="${(VH-pad-8).toFixed(1)}" fill="#d4d4d4" font-size="11">silicon</text>`);
  // 7. depth dimension
  const cx = X(0);
  parts.push(`<line x1="${(wallL-6).toFixed(1)}" y1="${surfY.toFixed(1)}" x2="${(wallL-6).toFixed(1)}" y2="${botY.toFixed(1)}" stroke="#07C160" stroke-width="1" stroke-dasharray="4 3"/>`);
  parts.push(`<text x="${(wallL-10).toFixed(1)}" y="${((surfY+botY)/2).toFixed(1)}" fill="#07C160" font-size="12" font-family="monospace" text-anchor="end">${fmt(D,0)} nm</text>`);

  // Inject a COMPLETE <svg> element into the container div. Setting innerHTML on
  // an existing <svg> node creates children in the HTML namespace, which iOS
  // Safari refuses to render (desktop Chrome tolerates it). Parsing a full <svg>
  // string via the div's innerHTML puts them in the correct SVG namespace.
  $("viz").innerHTML = '<svg viewBox="0 0 ' + VW + ' ' + VH + '" width="100%" '
    + 'xmlns="http://www.w3.org/2000/svg" id="svg">' + parts.join("") + '</svg>';
}

function showMetrics(r){
  const o = r.outputs;
  const rows = [
    ["Conformality", fmt(o.conformality_pct,1)+" %"],
    ["Step coverage (bottom)", fmt(o.step_coverage_bottom_pct,1)+" %"],
    ["Step coverage (sidewall)", fmt(o.step_coverage_sidewall_pct,1)+" %"],
    ["Aspect ratio", fmt(o.aspect_ratio,2)+" : 1"],
    ["Film thickness — top", fmt(o.top_thickness_nm,1)+" nm"],
    ["Film thickness — sidewall (top)", fmt(o.sidewall_top_nm,1)+" nm"],
    ["Film thickness — sidewall (mid)", fmt(o.sidewall_mid_nm,1)+" nm"],
    ["Film thickness — sidewall (bottom)", fmt(o.sidewall_bottom_nm,1)+" nm"],
    ["Film thickness — floor", fmt(o.bottom_thickness_nm,1)+" nm"],
    ["Remaining opening", fmt(o.remaining_opening_nm,1)+" nm"],
  ];
  $("metrics").innerHTML = "<thead><tr><th>Metric</th><th style='text-align:right'>Value</th></tr></thead><tbody>"
    + rows.map(x=>`<tr><td>${x[0]}</td><td class="num">${x[1]}</td></tr>`).join("") + "</tbody>";

  const v = $("verdict");
  v.style.display = "block";
  v.textContent = "Fill result: " + o.fill_quality;
  if(o.pinch_off){ v.style.background="#fdecea"; v.style.color="#c0392b"; }
  else if(o.conformality_pct >= 90){ v.style.background="#e7f7ee"; v.style.color="#0a7a43"; }
  else if(o.conformality_pct >= 70){ v.style.background="#eef6ff"; v.style.color="#1f6fb3"; }
  else { v.style.background="#fff6e6"; v.style.color="#9a6b00"; }

  $("nodeline").innerHTML = `Computed on node <b>${r.node}</b> in ${fmt(r.compute_ms,0)} ms &middot; ${r.steps} growth steps &middot; <span style="opacity:.8">${r.model}</span>`;
}

// ---- minimal, safe markdown -> HTML for KB text ----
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
  const el = document.getElementById("kbBody");
  if(!el) return;
  if(window.MathJax && MathJax.typesetPromise){ MathJax.typesetPromise([el]).catch(()=>{}); }
  else { setTimeout(typesetKB, 200); }
}

async function loadKB(o){
  // Always explain step coverage + a result-specific concept.
  const second = o.pinch_off ? "CVD deposition"
               : (o.conformality_pct >= 85 ? "atomic layer deposition" : "conformality");
  const queries = [["Step coverage","step coverage"], ["", second]];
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
    const res = await fetch("/edge/deposit", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(body)});
    if(!res.ok) throw new Error("HTTP "+res.status);
    const r = await res.json();
    if(r.error) throw new Error(r.error);
    drawProfile(r); showMetrics(r);
    loadKB(r.outputs);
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
