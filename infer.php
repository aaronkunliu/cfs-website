<?php
// Transformer-chip inference performance simulator — customer-facing page.
// Heavy lifting runs on the 7-node home compute pool: this page POSTs the chip
// + model config to /edge/infer (same-origin), NGINX load-balances it to a
// node, the node runs the roofline/serving model (incl. a throughput-vs-batch
// sweep) and returns JSON, and we render the chart + metrics here. Results are
// annotated with explanatory text pulled live from the CFS knowledge base.
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<title>Transformer-Chip Inference Simulator | Chip Foundry Services</title>
<link rel="canonical" href="https://www.chipfoundryservices.com/infer">
<meta name="description" content="Model transformer LLM inference on an AI accelerator — decode throughput, latency, TTFT, the roofline memory-vs-compute bottleneck, KV-cache footprint and the throughput-vs-batch serving curve. Computed on the Chip Foundry Services compute pool.">
<style>
  :root{ --green:#07C160; --ink:#16181d; --muted:#6b7280; --line:#e6e8eb; --bg:#f5f6f8; --mem:#e8873a; --cmp:#2f6fb3; }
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
  .kb-block{ margin-bottom:28px; }
  .kb-body p{ line-height:1.75; margin-bottom:16px; overflow-wrap:anywhere; }
  .kb-diagram{ margin:20px 0; padding:0; }
  .kb-diagram img{ display:block; width:100%; height:auto; border-radius:10px; }
  .kb-body table.kb-table td{ white-space:normal; min-width:120px; }
  .kb-body table.kb-table{ margin-top:0; }
  .grid > *, .kb{ min-width:0; }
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
  <h1>Transformer-Chip Inference Simulator</h1>
  <p class="lede">
    Pair an AI accelerator with a transformer model and predict LLM serving
    performance: decode throughput and latency, time-to-first-token, the roofline
    memory-vs-compute bottleneck, KV-cache footprint, and the throughput-vs-batch
    curve whose knee is the memory&rarr;compute transition. Runs on the
    Chip Foundry Services distributed compute pool. Reduced-order educational model.
    See also the <a href="/simulate">etch</a> and <a href="/deposition">deposition</a>
    simulators and the <a href="/edge/">compute-pool status</a>.
  </p>

  <div class="grid">
    <!-- ============ controls ============ -->
    <form class="card" id="form" onsubmit="return false;">
      <div class="presets">
        <span class="preset" data-p="h100_70b">H100 · Llama-70B</span>
        <span class="preset" data-p="h100_70b_fp8">H100 · 70B fp8</span>
        <span class="preset" data-p="h200_70b">H200 · 70B</span>
        <span class="preset" data-p="h100_8b">H100 · Llama-8B</span>
      </div>

      <div class="sect">Accelerator</div>
      <label>Peak compute <span class="val" id="v_peak">990 TFLOP/s</span></label>
      <input type="range" id="peak_tflops" min="50" max="5000" step="10" value="990">
      <label>HBM bandwidth <span class="val" id="v_bw">3350 GB/s</span></label>
      <input type="range" id="hbm_bw_gbs" min="200" max="10000" step="50" value="3350">
      <label>HBM capacity <span class="val" id="v_cap">80 GB</span></label>
      <input type="range" id="hbm_cap_gb" min="8" max="512" step="8" value="80">
      <label>Weight precision</label>
      <select id="weight_bytes">
        <option value="2" selected>FP16 / BF16 (2 B)</option>
        <option value="1">FP8 / INT8 (1 B)</option>
        <option value="0.5">FP4 / INT4 (0.5 B)</option>
      </select>

      <div class="sect">Transformer model</div>
      <label>Parameters <span class="val" id="v_par">70 B</span></label>
      <input type="range" id="params_b" min="0.5" max="1000" step="0.5" value="70">
      <div class="two">
        <div><label>Hidden dim</label><input type="number" id="hidden_dim" value="8192" min="8" step="8"></div>
        <div><label>Layers</label><input type="number" id="layers" value="80" min="1" step="1"></div>
      </div>
      <div class="two">
        <div><label>Attn heads</label><input type="number" id="n_heads" value="64" min="1" step="1"></div>
        <div><label>KV heads (GQA)</label><input type="number" id="n_kv_heads" value="8" min="1" step="1"></div>
      </div>

      <div class="sect">Workload</div>
      <label>Context length <span class="val" id="v_seq">4096 tok</span></label>
      <input type="range" id="seq_len" min="128" max="131072" step="128" value="4096">
      <label>Batch size (concurrent) <span class="val" id="v_bat">1</span></label>
      <input type="range" id="batch" min="1" max="256" step="1" value="1">
      <label>Tokens to generate <span class="val" id="v_gen">256</span></label>
      <input type="range" id="gen_tokens" min="1" max="4096" step="1" value="256">

      <button class="run" id="run">Run simulation</button>
    </form>

    <!-- ============ results ============ -->
    <div class="card">
      <div class="viz" id="viz"><svg viewBox="0 0 600 380" id="svg"></svg></div>
      <div id="err" class="err" style="display:none"></div>
      <div id="verdict" class="verdict" style="display:none"></div>
      <div id="fitwarn" class="warn" style="display:none"></div>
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
    <pre>curl -X POST https://www.chipfoundryservices.com/edge/infer \
  -H "Content-Type: application/json" \
  -d '{"peak_tflops":990,"hbm_bw_gbs":3350,"hbm_cap_gb":80,"params_b":70,
       "hidden_dim":8192,"layers":80,"n_heads":64,"n_kv_heads":8,
       "seq_len":4096,"batch":1,"weight_bytes":2}'</pre>
    Returns JSON with <code>outputs</code> (decode/prefill throughput, latency, bottleneck,
    arithmetic intensity, utilization, memory footprint), the <code>profile.batch_curve</code>,
    the serving <code>node</code>, and <code>compute_ms</code>.
  </div>
</div>

<script>
const $ = id => document.getElementById(id);
const ranges = {peak_tflops:" TFLOP/s", hbm_bw_gbs:" GB/s", hbm_cap_gb:" GB", params_b:" B", seq_len:" tok", batch:"", gen_tokens:""};
const rlabels = {peak_tflops:"v_peak", hbm_bw_gbs:"v_bw", hbm_cap_gb:"v_cap", params_b:"v_par", seq_len:"v_seq", batch:"v_bat", gen_tokens:"v_gen"};
const numFields = ["hidden_dim","layers","n_heads","n_kv_heads","weight_bytes"];
const allFields = Object.keys(ranges).concat(numFields);

function syncLabels(){
  for(const f in rlabels){
    let v = $(f).value;
    if(f==="params_b") v = parseFloat(v).toString();
    $(rlabels[f]).textContent = v + ranges[f];
  }
}
Object.keys(ranges).forEach(f => $(f).addEventListener("input", syncLabels));
syncLabels();

const presets = {
  h100_70b:     {peak_tflops:990,  hbm_bw_gbs:3350, hbm_cap_gb:80,  weight_bytes:"2", params_b:70, hidden_dim:8192, layers:80, n_heads:64, n_kv_heads:8,  seq_len:4096, batch:1, gen_tokens:256},
  h100_70b_fp8: {peak_tflops:1980, hbm_bw_gbs:3350, hbm_cap_gb:80,  weight_bytes:"1", params_b:70, hidden_dim:8192, layers:80, n_heads:64, n_kv_heads:8,  seq_len:4096, batch:1, gen_tokens:256},
  h200_70b:     {peak_tflops:990,  hbm_bw_gbs:4800, hbm_cap_gb:141, weight_bytes:"2", params_b:70, hidden_dim:8192, layers:80, n_heads:64, n_kv_heads:8,  seq_len:8192, batch:1, gen_tokens:256},
  h100_8b:      {peak_tflops:990,  hbm_bw_gbs:3350, hbm_cap_gb:80,  weight_bytes:"2", params_b:8,  hidden_dim:4096, layers:32, n_heads:32, n_kv_heads:8,  seq_len:8192, batch:1, gen_tokens:256},
};
document.querySelectorAll(".preset").forEach(el=>{
  el.onclick = () => { const p = presets[el.dataset.p]; for(const k in p) $(k).value = p[k]; syncLabels(); run(); };
});

function fmt(n, d=1){ return Number(n).toLocaleString(undefined,{maximumFractionDigits:d}); }

function drawChart(r){
  const cur = r.profile.batch_curve;          // [[batch, tok_s, bound], ...]
  const sel = r.profile.selected_batch, knee = r.profile.knee_batch;
  const VW = 600, VH = 380, padL = 62, padR = 16, padT = 18, padB = 42;
  const xs = cur.map(p=>p[0]), ys = cur.map(p=>p[1]);
  const xMax = Math.max(...xs, 2), yMax = Math.max(...ys, 1) * 1.08;
  const X = b => padL + (b / xMax) * (VW - padL - padR);
  const Y = t => VH - padB - (t / yMax) * (VH - padT - padB);
  const parts = [];
  // axes
  parts.push(`<rect x="0" y="0" width="${VW}" height="${VH}" fill="#ffffff"/>`);
  parts.push(`<line x1="${padL}" y1="${VH-padB}" x2="${VW-padR}" y2="${VH-padB}" stroke="#c7ccd3" stroke-width="1"/>`);
  parts.push(`<line x1="${padL}" y1="${padT}" x2="${padL}" y2="${VH-padB}" stroke="#c7ccd3" stroke-width="1"/>`);
  // y gridlines + labels
  for(let i=0;i<=4;i++){
    const t = yMax*i/4, y = Y(t);
    parts.push(`<line x1="${padL}" y1="${y.toFixed(1)}" x2="${VW-padR}" y2="${y.toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${padL-6}" y="${(y+4).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="end">${fmt(t,0)}</text>`);
  }
  // x labels
  for(let i=0;i<=4;i++){
    const b = Math.round(xMax*i/4), x = X(b);
    parts.push(`<text x="${x.toFixed(1)}" y="${(VH-padB+16).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle">${b}</text>`);
  }
  parts.push(`<text x="${((padL+VW-padR)/2).toFixed(1)}" y="${VH-6}" fill="#374151" font-size="12" text-anchor="middle">batch size (concurrent sequences)</text>`);
  parts.push(`<text x="14" y="${((padT+VH-padB)/2).toFixed(1)}" fill="#374151" font-size="12" text-anchor="middle" transform="rotate(-90 14 ${((padT+VH-padB)/2).toFixed(1)})">decode throughput (tok/s)</text>`);
  // knee marker (memory -> compute transition)
  if(knee && knee <= xMax){
    const kx = X(knee);
    parts.push(`<line x1="${kx.toFixed(1)}" y1="${padT}" x2="${kx.toFixed(1)}" y2="${VH-padB}" stroke="#9aa3ad" stroke-width="1" stroke-dasharray="4 3"/>`);
    parts.push(`<text x="${(kx+4).toFixed(1)}" y="${(padT+12).toFixed(1)}" fill="#6b7280" font-size="11">knee B=${knee}</text>`);
  }
  // curve, coloured by regime
  let path = "";
  for(let i=0;i<cur.length;i++){ path += (i?"L":"M") + X(cur[i][0]).toFixed(1) + " " + Y(cur[i][1]).toFixed(1) + " "; }
  parts.push(`<path d="${path}" fill="none" stroke="#2f6fb3" stroke-width="2"/>`);
  // shade memory-bound region under curve up to knee
  // operating point (selected batch)
  const selP = cur.find(p=>p[0]===sel) || cur[cur.length-1];
  parts.push(`<circle cx="${X(selP[0]).toFixed(1)}" cy="${Y(selP[1]).toFixed(1)}" r="5" fill="#07C160" stroke="#fff" stroke-width="1.5"/>`);
  parts.push(`<text x="${(X(selP[0])+8).toFixed(1)}" y="${(Y(selP[1])-8).toFixed(1)}" fill="#0a7a43" font-size="11" font-weight="bold">B=${selP[0]} · ${fmt(selP[1],0)} tok/s</text>`);
  // legend
  parts.push(`<text x="${VW-padR}" y="${padT+2}" fill="#e8873a" font-size="11" text-anchor="end">left of knee: memory-bound</text>`);
  parts.push(`<text x="${VW-padR}" y="${padT+16}" fill="#2f6fb3" font-size="11" text-anchor="end">right of knee: compute-bound</text>`);

  // Inject a COMPLETE <svg> element into the container div. Setting innerHTML on
  // an existing <svg> node creates children in the HTML namespace, which iOS
  // Safari refuses to render. Parsing a full <svg> string via the div's
  // innerHTML puts them in the correct SVG namespace.
  $("viz").innerHTML = '<svg viewBox="0 0 ' + VW + ' ' + VH + '" width="100%" '
    + 'xmlns="http://www.w3.org/2000/svg" id="svg">' + parts.join("") + '</svg>';
}

function showMetrics(r){
  const o = r.outputs;
  const rows = [
    ["Decode throughput (aggregate)", fmt(o.decode_tokens_s,1)+" tok/s"],
    ["Per-user decode rate", fmt(o.per_user_tokens_s,1)+" tok/s"],
    ["Per-token latency", fmt(o.per_token_latency_ms,2)+" ms"],
    ["Decode bottleneck", o.decode_bottleneck],
    ["Time to first token (TTFT)", fmt(o.ttft_ms,1)+" ms"],
    ["Prefill throughput", fmt(o.prefill_tokens_s,0)+" tok/s"],
    ["End-to-end request latency", fmt(o.e2e_latency_ms/1000,2)+" s"],
    ["Arithmetic intensity", fmt(o.arithmetic_intensity,2)+" FLOP/B"],
    ["Roofline ridge point", fmt(o.ridge_point,1)+" FLOP/B"],
    ["Compute utilization", fmt(o.compute_utilization_pct,1)+" %"],
    ["Bandwidth utilization", fmt(o.bandwidth_utilization_pct,1)+" %"],
    ["Weights in memory", fmt(o.weights_gb,2)+" GB"],
    ["KV cache", fmt(o.kv_cache_gb,2)+" GB"],
    ["Total memory needed", fmt(o.total_memory_gb,2)+" GB"],
    ["Most efficient batch (knee)", "B = "+o.efficient_batch],
  ];
  $("metrics").innerHTML = "<thead><tr><th>Metric</th><th style='text-align:right'>Value</th></tr></thead><tbody>"
    + rows.map(x=>`<tr><td>${x[0]}</td><td class="num">${x[1]}</td></tr>`).join("") + "</tbody>";

  const v = $("verdict"); v.style.display = "block";
  v.textContent = "Decode is " + o.decode_bottleneck + " at batch " + r.profile.selected_batch
    + " · " + fmt(o.per_user_tokens_s,0) + " tok/s per user";
  if(/memory/.test(o.decode_bottleneck)){ v.style.background="#fff4ea"; v.style.color="#b45c12"; }
  else { v.style.background="#eef6ff"; v.style.color="#1f6fb3"; }

  const fw = $("fitwarn");
  if(!o.fits_in_hbm){
    fw.style.display = "block";
    fw.textContent = "⚠ Model + KV cache (" + fmt(o.total_memory_gb,1) + " GB) exceeds this accelerator's HBM ("
      + fmt(o.inputs?o.inputs.hbm_cap_gb:0,0) + " GB) — you would need to shard across multiple chips, quantize, or shorten context.";
  } else { fw.style.display = "none"; }

  $("nodeline").innerHTML = `Computed on node <b>${r.node}</b> in ${fmt(r.compute_ms,0)} ms &middot; batch sweep to ${r.steps} &middot; <span style="opacity:.8">${r.model}</span>`;
}

// ---- minimal, safe markdown -> HTML for KB text ----
function mdToHtml(s){
  // The knowledge base contains both real and JSON-style escaped newlines.
  s = String(s).replace(/\\r\\n|\\n/g, "\n").replace(/\r\n?/g, "\n");
  const diagrams = [];
  s = s.replace(/```(?:svg|xml|html)?\s*(<svg\b[\s\S]*?<\/svg>)\s*```|(<svg\b[\s\S]*?<\/svg>)/gi, (_, fenced, bare) => {
    const doc = new DOMParser().parseFromString(fenced || bare, "image/svg+xml");
    const svg = doc.documentElement;
    if(svg.localName !== "svg" || doc.querySelector("parsererror")) return "";
    // Display diagrams as isolated images; never insert KB markup into the page.
    svg.querySelectorAll("script, foreignObject, iframe, object, embed, style, image, use, a, animate, animateTransform, set").forEach(el => el.remove());
    for(const el of [svg, ...svg.querySelectorAll("*")]){
      for(const attr of [...el.attributes]){
        if(/^on/i.test(attr.name) || /href$/i.test(attr.name) || /url\s*\(/i.test(attr.value) || attr.name === "style") el.removeAttribute(attr.name);
      }
    }
    svg.setAttribute("xmlns", "http://www.w3.org/2000/svg");
    const title = svg.querySelector("title, text");
    const alt = title ? title.textContent : "Inference performance diagram";
    const esc = value => value.replace(/&/g,"&amp;").replace(/"/g,"&quot;").replace(/</g,"&lt;").replace(/>/g,"&gt;");
    const source = encodeURIComponent(new XMLSerializer().serializeToString(svg)).replace(/'/g,"%27");
    const i = diagrams.length;
    diagrams.push('<figure class="kb-diagram"><img src="data:image/svg+xml;charset=utf-8,' + source + '" alt="' + esc(alt) + '" loading="eager"></figure>');
    return "\n\n\u0000D" + i + "\u0000\n\n";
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
    // markdown pipe-table -> HTML table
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
  const second = /memory/.test(o.decode_bottleneck) ? "KV cache" : "arithmetic intensity";
  const queries = ["roofline model", second];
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
  const btn = $("run"); btn.disabled = true; btn.textContent = "Running on pool…";
  $("err").style.display = "none";
  const body = {};
  for(const f of allFields) body[f] = parseFloat($(f).value);
  try{
    const res = await fetch("/edge/infer", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(body)});
    if(!res.ok) throw new Error("HTTP "+res.status);
    const r = await res.json();
    if(r.error) throw new Error(r.error);
    r.outputs.inputs = r.inputs;   // for fit-warning capacity text
    drawChart(r); showMetrics(r); loadKB(r.outputs);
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
