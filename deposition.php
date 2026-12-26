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
.kb-fn b{ display:block; font-size:13.5px; } .kb-fn>span{ display:block; font-size:12px; color:#666; }
.kb-fn.kb-t-green{ border-top-color:#76b900; } .kb-fn.kb-t-orange{ border-top-color:#e8890c; } .kb-fn.kb-t-blue{ border-top-color:#2f7de1; } .kb-fn.kb-t-red{ border-top-color:#d93a3a; } .kb-fn.kb-t-purple{ border-top-color:#8a4fd1; }
.kb-fa{ font-size:18px; color:#888; line-height:1; }
.kb-fg{ border:1px dashed #bdbdbd; padding:10px; width:100%; background:#fafafa; }
.kb-fgh{ text-align:center; margin-bottom:8px; } .kb-fgh b{ display:block; } .kb-fgh>span{ font-size:12px; color:#666; }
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
      <input type="range" id="trench_depth_nm" min="50" max="4000" step="10" value="600">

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
    <p class="src">Kun Liu, Chief Executive Officer, Chip Foundry Services LLC.</p>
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

<div style="max-width:1040px;margin:0 auto;padding:0 16px 24px">
<section class="card guide" id="guide">
    <h2>What the simulator calculates</h2>
    <p>The model grows a film on a rectangular trench in many small steps. The flat top surface gains the same amount every step. Each point on the sidewall gains that amount multiplied by three factors that depend on how deep it is.</p>
    <h3>1. Sidewall growth at depth y</h3>
    $$\Delta f(y)=\Delta t\;\underbrace{e^{-0.9\,s\,AR\,y/D}}_{\text{supply}}\;\underbrace{\left(\frac{o}{W}\right)^{1.2\,s\,y/D}}_{\text{shadowing}}\;\underbrace{\left(1+1.5\,s\,e^{-y/(0.12D)}\right)}_{\text{overhang}}$$
    <p>\(\Delta t\) is the growth of the top surface in one step, \(s\) the sticking coefficient, \(W\) and \(D\) the trench width and depth, \(AR=D/W\), and \(o\) the mouth opening at that moment. A high \(s\) means a molecule tends to stick where it first lands, so less reaches the bottom and more builds up at the mouth.</p>
    <h3>2. Mouth opening</h3>
    $$o=W-2f(0)$$
    <p>As film builds up at the mouth it narrows, which shades the lower walls more. When \(o\) reaches zero the trench is sealed and growth stops.</p>
    <h3>3. When the mouth closes</h3>
    $$t_{\mathrm{close}}=\frac{W}{2\,(1+1.5\,s)}$$
    <p>\(t_{\mathrm{close}}\) is the film thickness on the top surface at the moment of sealing. A target thickness above it gives a sealed trench, reported as pinch-off.</p>
    <h3>4. Step coverage</h3>
    $$\mathrm{Coverage}=\frac{f_{\mathrm{floor}}}{t_{\mathrm{top}}}\times100\%$$
    <p>Conformality is the thinnest film anywhere divided by the top thickness.</p>

    <h2>Worked example: the page's starting recipe</h2>
    <p>Trench 100 nm wide and 600 nm deep, target 30 nm, sticking coefficient 0.10.</p>
    <ol>
      <li>\(AR=600/100=6\).</li>
      <li>Film at the mouth: \(30\times(1+1.5\times0.1)=34.5\) nm, leaving an opening of \(100-69=31\) nm.</li>
      <li>Supply factor at the floor: \(e^{-0.9\times0.1\times6}=0.583\).</li>
      <li>Shadowing lowers this a little more as the mouth narrows. The simulated floor film is 16.5 nm, a coverage of <b>55.1%</b>.</li>
      <li>The mouth would close at \(t_{\mathrm{close}}=100/(2\times1.15)=43.5\) nm of film.</li>
    </ol>

    <h2>Sticking coefficient matters most</h2>
    <p>Floor coverage for a 100 nm wide trench with a 30 nm target film.</p>
    <div class="chart"><svg viewBox="0 0 640 345" role="img" aria-label="Floor step coverage falls steeply as the sticking coefficient rises, and falls faster in the deeper trench."><line x1="62" x2="570" y1="290.0" y2="290.0" stroke="#333333"/><text x="54" y="294.0" text-anchor="end" font-size="11" fill="#a3a3a3">0%</text><line x1="62" x2="570" y1="225.0" y2="225.0" stroke="#333333"/><text x="54" y="229.0" text-anchor="end" font-size="11" fill="#a3a3a3">25%</text><line x1="62" x2="570" y1="160.0" y2="160.0" stroke="#333333"/><text x="54" y="164.0" text-anchor="end" font-size="11" fill="#a3a3a3">50%</text><line x1="62" x2="570" y1="95.0" y2="95.0" stroke="#333333"/><text x="54" y="99.0" text-anchor="end" font-size="11" fill="#a3a3a3">75%</text><line x1="62" x2="570" y1="30.0" y2="30.0" stroke="#333333"/><text x="54" y="34.0" text-anchor="end" font-size="11" fill="#a3a3a3">100%</text><text x="62.0" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0</text><text x="163.6" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.2</text><text x="265.2" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.4</text><text x="366.8" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.6</text><text x="468.4" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.8</text><text x="570.0" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">1</text><line x1="287.8" x2="287.8" y1="30" y2="290" stroke="#a3a3a3" stroke-width="1" stroke-dasharray="5 4"/><text x="295.8" y="44" font-size="12" fill="#a3a3a3">mouth closes to the right</text><polyline fill="none" stroke="#3987e5" stroke-width="2" points="67.1,38.1 72.2,46.1 82.3,61.2 92.5,75.8 102.6,89.3 112.8,102.3 123.0,114.5 133.1,126.2 143.3,137.1 153.4,147.5 163.6,157.4 173.8,166.5 183.9,175.1 194.1,183.4 204.2,190.9 214.4,198.2 224.6,205.0 234.7,211.5 244.9,217.5 255.0,223.2 265.2,228.4 275.4,233.3 285.5,238.0 295.7,241.6 305.8,244.8 316.0,247.9 326.2,250.7 336.3,253.3 346.5,255.7 356.6,258.0 366.8,260.1 377.0,261.9 387.1,264.0 397.3,265.6 407.4,267.1 417.6,268.7 427.8,270.0 437.9,271.3 448.1,272.6 458.2,273.6 468.4,274.7 478.6,275.7 488.7,276.5 498.9,277.5 509.0,278.3 519.2,279.1 529.4,279.6 539.5,280.4 549.7,280.9 559.8,281.4 570.0,281.9"/><circle cx="163.6" cy="157.4" r="4" fill="#3987e5"><title>300 nm deep, s = 0.2: 51.0%</title></circle><polyline fill="none" stroke="#d95926" stroke-width="2" points="67.1,44.8 72.2,58.9 82.3,84.6 92.5,107.7 102.6,128.3 112.8,146.7 123.0,163.1 133.1,177.7 143.3,190.7 153.4,202.4 163.6,212.8 173.8,221.9 183.9,229.9 194.1,237.2 204.2,243.5 214.4,249.2 224.6,254.1 234.7,258.5 244.9,262.4 255.0,266.1 265.2,268.9 275.4,271.8 285.5,274.1 295.7,276.0 305.8,277.5 316.0,279.1 326.2,280.4 336.3,281.4 346.5,282.5 356.6,283.2 366.8,284.0 377.0,284.8 387.1,285.3 397.3,285.8 407.4,286.4 417.6,286.9 427.8,287.1 437.9,287.4 448.1,287.7 458.2,287.9 468.4,288.2 478.6,288.4 488.7,288.7 498.9,288.7 509.0,289.0 519.2,289.0 529.4,289.2 539.5,289.2 549.7,289.2 559.8,289.5 570.0,289.5"/><circle cx="163.6" cy="212.8" r="4" fill="#d95926"><title>600 nm deep, s = 0.2: 29.7%</title></circle><line x1="62" x2="80" y1="14" y2="14" stroke="#3987e5" stroke-width="3"/><text x="86" y="18" font-size="12" fill="#a3a3a3">300 nm deep</text><line x1="192" x2="210" y1="14" y2="14" stroke="#d95926" stroke-width="3"/><text x="216" y="18" font-size="12" fill="#a3a3a3">600 nm deep</text><text x="316.0" y="337" text-anchor="middle" font-size="12" fill="#a3a3a3">Sticking coefficient s</text><text transform="translate(16 160.0) rotate(-90)" text-anchor="middle" font-size="12" fill="#a3a3a3">Floor coverage</text></svg></div>
    <p>To the right of the dashed line, at about \(s=0.44\), the mouth seals before 30 nm is reached.</p>
    <details><summary>Show the chart values</summary><div class="tbl"><table><thead><tr><th>Sticking coefficient</th><th>300 nm deep</th><th>600 nm deep</th></tr></thead><tbody><tr><td>0.01</td><td>96.9%</td><td>94.3%</td></tr><tr><td>0.05</td><td>85.2%</td><td>74.4%</td></tr><tr><td>0.1</td><td>72.2%</td><td>55.1%</td></tr><tr><td>0.2</td><td>51.0%</td><td>29.7%</td></tr><tr><td>0.4</td><td>23.7%</td><td>8.1%</td></tr><tr><td>0.6</td><td>11.5%</td><td>2.3%</td></tr><tr><td>1</td><td>3.1%</td><td>0.2%</td></tr></tbody></table></div></details>

    <h2>The three presets compared</h2>
    <div class="tbl"><table>
      <thead><tr><th>Preset</th><th>Trench (nm)</th><th>Target (nm)</th><th>s</th><th>Floor coverage</th><th>Mouth</th></tr></thead>
      <tbody>
<tr><td>ALD (conformal)</td><td>80 &times; 640</td><td>20</td><td>0.02</td><td>85.9%</td><td>stays open</td></tr>
<tr><td>PECVD (moderate)</td><td>120 &times; 480</td><td>40</td><td>0.35</td><td>20.0%</td><td>mouth closes at 39 nm</td></tr>
<tr><td>High-sticking (void)</td><td>100 &times; 800</td><td>60</td><td>0.85</td><td>0.1%</td><td>mouth closes at 22 nm</td></tr>
      </tbody>
    </table></div>

    <h2>Three things to try</h2>
    <ul>
      <li><b>Lower the sticking coefficient.</b> From 0.10 to 0.01, floor coverage rises from 55.1% to 94.3%.</li>
      <li><b>Deepen the trench.</b> From 600 to 1,200 nm, coverage falls to 32.1%.</li>
      <li><b>Ask for more film.</b> Raise the target from 30 to 46 nm and the mouth seals at about 43.5 nm.</li>
    </ul>

    <h2>Limits of this model</h2>
    <ul>
      <li>There is no temperature, pressure, gas chemistry or deposition rate. CVD, PECVD and ALD differ here only through the sticking coefficient.</li>
      <li>It does not simulate ALD pulses or saturation. Even the ALD preset gives less than 90% coverage, while a fully saturated ALD process can do much better.</li>
      <li>It does not model physical vapor deposition (sputtering) or its angular flux.</li>
      <li>A sealed mouth is reported as pinch-off, but the size and shape of the trapped void are not calculated.</li>
      <li>The constants 0.9, 1.2, 1.5 and 0.12 are illustrative and not fitted to any tool or film. Do not use the results to set a production recipe.</li>
    </ul>

    <h2>Questions</h2>
    <details><summary>What is step coverage?</summary><p>It is the film thickness low in a feature compared with the thickness on the flat top. 100% means the two are equal.</p></details>
    <details><summary>Why does a keyhole void form?</summary><p>Film builds up fastest at the mouth. If the two sides meet before the inside has filled, the space below is sealed off.</p></details>
    <details><summary>Where does the calculation run?</summary><p>Your browser sends the four settings to our compute pool, which returns the profile. The node that answered is shown under the results.</p></details>
    <p>Related simulators: <a href="/simulate">plasma etch</a> and <a href="/cmp">chemical mechanical polishing</a>.</p>
    <p class="byline">Published by Chip Foundry Services LLC. Figures are this simulator's own outputs on 22 December 2026. Found an error? <a href="/contact/">Contact us</a>.</p>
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
