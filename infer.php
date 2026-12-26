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
        <span class="preset" data-p="h100_70b">2× H100 · Llama-70B</span>
        <span class="preset" data-p="h100_70b_fp8">H100 · 70B fp8</span>
        <span class="preset" data-p="h200_70b">2× H200 · 70B</span>
        <span class="preset" data-p="h100_8b">H100 · Llama-8B</span>
      </div>

      <div class="sect">Accelerator</div>
      <label>Peak compute <span class="val" id="v_peak">1980 TFLOP/s</span></label>
      <input type="range" id="peak_tflops" min="50" max="5000" step="10" value="1980">
      <label>HBM bandwidth <span class="val" id="v_bw">6700 GB/s</span></label>
      <input type="range" id="hbm_bw_gbs" min="200" max="10000" step="50" value="6700">
      <label>HBM capacity <span class="val" id="v_cap">160 GB</span></label>
      <input type="range" id="hbm_cap_gb" min="8" max="512" step="8" value="160">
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
    <p class="src">Kun Liu, Chief Executive Officer, Chip Foundry Services LLC.</p>
    <div class="kb-body" id="kbBody"></div>
  </div>

  <div class="api">
    <b>Developer API</b> — same model over HTTP (load-balanced across the pool):
    <pre>curl -X POST https://www.chipfoundryservices.com/edge/infer \
  -H "Content-Type: application/json" \
  -d '{"peak_tflops":1980,"hbm_bw_gbs":6700,"hbm_cap_gb":160,"params_b":70,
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
  h100_70b:     {peak_tflops:1980, hbm_bw_gbs:6700, hbm_cap_gb:160, weight_bytes:"2", params_b:70, hidden_dim:8192, layers:80, n_heads:64, n_kv_heads:8,  seq_len:4096, batch:1, gen_tokens:256},
  h100_70b_fp8: {peak_tflops:1980, hbm_bw_gbs:3350, hbm_cap_gb:80,  weight_bytes:"1", params_b:70, hidden_dim:8192, layers:80, n_heads:64, n_kv_heads:8,  seq_len:4096, batch:1, gen_tokens:256},
  h200_70b:     {peak_tflops:1980, hbm_bw_gbs:9600, hbm_cap_gb:288, weight_bytes:"2", params_b:70, hidden_dim:8192, layers:80, n_heads:64, n_kv_heads:8,  seq_len:8192, batch:1, gen_tokens:256},
  h100_8b:      {peak_tflops:990,  hbm_bw_gbs:3350, hbm_cap_gb:80,  weight_bytes:"2", params_b:8,  hidden_dim:4096, layers:32, n_heads:32, n_kv_heads:8,  seq_len:8192, batch:1, gen_tokens:256},
};
document.querySelectorAll(".preset").forEach(el=>{
  el.onclick = () => { const p = presets[el.dataset.p]; for(const k in p) $(k).value = p[k]; syncLabels(); run(); };
});

function fmt(n, d=1){ return Number(n).toLocaleString(undefined,{maximumFractionDigits:d}); }

function drawChart(r){
  const cur = r.profile.batch_curve;          // [[batch, tok_s, bound], ...]
  const sel = r.profile.selected_batch, knee = r.profile.knee_batch;
  const crossed = cur.some(p=>p[2]==="compute");   // false: memory-bound at every batch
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
  if(crossed && knee && knee <= xMax){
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
  parts.push(`<text x="${VW-padR}" y="${padT+2}" fill="#e8873a" font-size="11" text-anchor="end">${crossed ? "left of knee: memory-bound" : "memory-bound at every batch shown"}</text>`);
  parts.push(`<text x="${VW-padR}" y="${padT+16}" fill="#2f6fb3" font-size="11" text-anchor="end">${crossed ? "right of knee: compute-bound" : ""}</text>`);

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
    ["Memory-to-compute crossover", r.profile.batch_curve.some(p=>p[2]==="compute") ? "B = "+o.efficient_batch : "not reached up to B = "+r.steps],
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

<div style="max-width:1040px;margin:0 auto;padding:0 16px 24px">
<section class="card guide" id="guide">
    <h2>What the simulator calculates</h2>
    <p>Generating text has two phases. <b>Prefill</b> reads the whole prompt at once. <b>Decode</b> then produces one token per step. For each, the model asks which takes longer, the arithmetic or the memory traffic, and uses the longer time. This is the roofline idea.</p>
    <h3>1. Memory</h3>
    $$\begin{aligned}M_w&=N\,b_w\\ M_{kv}&=2\,L\,n_{kv}\,\frac{d}{n_h}\,b_{kv}\,S\end{aligned}$$
    <p>\(N\) is the parameter count, \(b_w\) and \(b_{kv}\) the bytes per weight and per cache value, \(L\) the layers, \(d\) the hidden size, \(n_h\) and \(n_{kv}\) the attention and key-value heads, and \(S\) the context length. \(M_{kv}\) is the cache for one sequence.</p>
    <h3>2. One decode step for a batch of \(B\)</h3>
    $$t_{\mathrm{step}}=\max\!\left(\frac{B\,(2N+4LdS)}{F},\ \frac{M_w+B\,M_{kv}}{W}\right),\qquad \mathrm{tokens/s}=\frac{B}{t_{\mathrm{step}}}$$
    <p>\(F\) is peak compute in FLOP/s and \(W\) is memory bandwidth in bytes/s. The first term is arithmetic time and the second is memory time.</p>
    <h3>3. Time to first token</h3>
    $$t_{\mathrm{first}}=\max\!\left(\frac{B\,(2NS+4LdS^2)}{F},\ \frac{M_w+B\,M_{kv}}{W}\right)$$
    <h3>4. When batching stops being memory-limited</h3>
    $$B^{*}=\frac{M_w}{\dfrac{W}{F}\,(2N+4LdS)-M_{kv}}$$
    <p>If the bottom of this fraction is zero or negative, no batch size is large enough: reading each sequence's cache takes longer than doing its arithmetic. Decode throughput then only approaches \(W/M_{kv}\).</p>

    <h2>Worked example: the page's starting settings</h2>
    <p>Two H100s treated as one device (1,980 TFLOP/s, 6,700 GB/s, 160 GB), 70B parameters in FP16, 80 layers, hidden size 8,192, 64 attention heads, 8 key-value heads, 4,096 tokens of context, batch 1.</p>
    <ol>
      <li>Weights: \(70\times10^9\times2=140\) GB. Cache: \(2\times80\times8\times128\times2\times4096=1.34\) GB.</li>
      <li>Arithmetic per token: \(1.40\times10^{11}+1.07\times10^{10}=1.51\times10^{11}\) FLOP, which takes 0.15 ms.</li>
      <li>Memory per step: \(141.34\ \mathrm{GB}/6700\ \mathrm{GB/s}=21.1\) ms. Memory is far slower, so decode runs at <b>47.4 tokens/s</b>.</li>
      <li>Prefill: \(6.17\times10^{14}\) FLOP at 1,980 TFLOP/s gives a first token after <b>312 ms</b>.</li>
      <li>A 256-token reply takes \(0.312+256\times0.0211=5.71\) s.</li>
    </ol>
    <p><b>Check the memory first:</b> 141.34 GB does not fit on one 80 GB H100, so this preset uses two. It assumes the two split the work perfectly, with no time lost passing data between them. A real pair is somewhat slower.</p>

    <h2>Batching raises throughput, until memory runs out</h2>
    <p>The 8B preset does fit on one device. Decoding more sequences together shares one read of the weights among them.</p>
    <div class="chart"><svg viewBox="0 0 640 345" role="img" aria-label="Decode throughput for the 8B preset rises from 196 tokens per second at batch 1 and levels off; memory runs out above batch 59."><line x1="70" x2="610" y1="290.0" y2="290.0" stroke="#333333"/><text x="62" y="294.0" text-anchor="end" font-size="11" fill="#a3a3a3">0</text><line x1="70" x2="610" y1="245.0" y2="245.0" stroke="#333333"/><text x="62" y="249.0" text-anchor="end" font-size="11" fill="#a3a3a3">500</text><line x1="70" x2="610" y1="200.0" y2="200.0" stroke="#333333"/><text x="62" y="204.0" text-anchor="end" font-size="11" fill="#a3a3a3">1,000</text><line x1="70" x2="610" y1="155.0" y2="155.0" stroke="#333333"/><text x="62" y="159.0" text-anchor="end" font-size="11" fill="#a3a3a3">1,500</text><line x1="70" x2="610" y1="110.0" y2="110.0" stroke="#333333"/><text x="62" y="114.0" text-anchor="end" font-size="11" fill="#a3a3a3">2,000</text><line x1="70" x2="610" y1="65.0" y2="65.0" stroke="#333333"/><text x="62" y="69.0" text-anchor="end" font-size="11" fill="#a3a3a3">2,500</text><line x1="70" x2="610" y1="20.0" y2="20.0" stroke="#333333"/><text x="62" y="24.0" text-anchor="end" font-size="11" fill="#a3a3a3">3,000</text><text x="74.2" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">1</text><text x="205.0" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">32</text><text x="340.0" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">64</text><text x="475.0" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">96</text><text x="610.0" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">128</text><line x1="318.9" x2="318.9" y1="20" y2="290" stroke="#d95926" stroke-width="2" stroke-dasharray="5 4"/><text x="326.9" y="272" font-size="12" fill="#a3a3a3">80 GB full above batch 59</text><polyline fill="none" stroke="#3987e5" stroke-width="2" points="74.2,272.3 78.4,256.8 82.7,242.9 86.9,230.6 91.1,219.4 95.3,209.4 99.5,200.3 103.8,191.9 108.0,184.3 112.2,177.2 116.4,170.8 120.6,164.7 124.8,159.2 129.1,154.0 133.3,149.1 137.5,144.6 141.7,140.4 145.9,136.4 150.2,132.6 154.4,129.1 158.6,125.8 162.8,122.6 167.0,119.6 171.2,116.8 175.5,114.1 179.7,111.5 183.9,109.1 188.1,106.7 192.3,104.5 196.6,102.4 200.8,100.4 205.0,98.4 209.2,96.6 213.4,94.8 217.7,93.1 221.9,91.4 226.1,89.8 230.3,88.3 234.5,86.8 238.8,85.4 243.0,84.1 247.2,82.7 251.4,81.5 255.6,80.2 259.8,79.1 264.1,77.9 268.3,76.8 272.5,75.7 276.7,74.7 280.9,73.7 285.2,72.7 289.4,71.8 293.6,70.8 297.8,69.9 302.0,69.1 306.2,68.2 310.5,67.4 314.7,66.6 318.9,65.8 323.1,65.1 327.3,64.3 331.6,63.6 335.8,62.9 340.0,62.2 344.2,61.6 348.4,60.9 352.7,60.3 356.9,59.7 361.1,59.1 365.3,58.5 369.5,57.9 373.8,57.4 378.0,56.8 382.2,56.3 386.4,55.7 390.6,55.2 394.8,54.7 399.1,54.2 403.3,53.8 407.5,53.3 411.7,52.8 415.9,52.4 420.2,51.9 424.4,51.5 428.6,51.1 432.8,50.7 437.0,50.3 441.2,49.9 445.5,49.5 449.7,49.1 453.9,48.7 458.1,48.3 462.3,48.0 466.6,47.6 470.8,47.3 475.0,46.9 479.2,46.6 483.4,46.3 487.7,45.9 491.9,45.6 496.1,45.3 500.3,45.0 504.5,44.7 508.8,44.4 513.0,44.1 517.2,43.8 521.4,43.5 525.6,43.2 529.8,43.0 534.1,42.7 538.3,42.4 542.5,42.2 546.7,41.9 550.9,41.7 555.2,41.4 559.4,41.2 563.6,40.9 567.8,40.7 572.0,40.5 576.2,40.2 580.5,40.0 584.7,39.8 588.9,39.5 593.1,39.3 597.3,39.1 601.6,38.9 605.8,38.7 610.0,38.5"/><circle cx="74.2" cy="272.3" r="4" fill="#3987e5"><title>batch 1: 196 tok/s</title></circle><text x="82.2" y="276.3" font-size="12" fill="#a3a3a3" text-anchor="start">196</text><circle cx="318.9" cy="65.8" r="4" fill="#3987e5"><title>batch 59: 2,491 tok/s</title></circle><text x="326.9" y="55.8" font-size="12" fill="#a3a3a3" text-anchor="start">2,491</text><circle cx="610.0" cy="38.5" r="4" fill="#3987e5"><title>batch 128: 2,795 tok/s</title></circle><text x="610.0" y="28.5" font-size="12" fill="#a3a3a3" text-anchor="end">2,795</text><text x="340.0" y="337" text-anchor="middle" font-size="12" fill="#a3a3a3">Batch size (sequences decoded together)</text><text transform="translate(16 155.0) rotate(-90)" text-anchor="middle" font-size="12" fill="#a3a3a3">Decode tokens per second</text></svg></div>
    <p>Throughput climbs steeply at first and then flattens toward \(W/M_{kv}\approx3{,}120\) tokens/s. Memory is full above batch 59, so points to the right of the dashed line are not achievable on one 80 GB device.</p>
    <details><summary>Show the chart values</summary><div class="tbl"><table><thead><tr><th>Batch</th><th>Total tokens/s</th><th>Tokens/s per user</th><th>Memory (GB)</th></tr></thead><tbody><tr><td>1</td><td>196</td><td>196.2</td><td>17.1</td></tr><tr><td>8</td><td>1,090</td><td>136.2</td><td>24.6</td></tr><tr><td>16</td><td>1,615</td><td>101.0</td><td>33.2</td></tr><tr><td>32</td><td>2,129</td><td>66.5</td><td>50.4</td></tr><tr><td>59</td><td>2,491</td><td>42.2</td><td>79.3</td></tr><tr><td>128</td><td>2,795</td><td>21.8</td><td>153.4</td></tr></tbody></table></div></details>

    <h2>The four presets compared, at batch 1</h2>
    <div class="tbl"><table>
      <thead><tr><th>Preset</th><th>Decode tokens/s</th><th>First token</th><th>Memory needed</th><th>Fits?</th></tr></thead>
      <tbody>
<tr><td>2× H100, 70B, FP16</td><td>47.4</td><td>312 ms</td><td>141.34 GB of 160</td><td>yes</td></tr>
<tr><td>H100, 70B, FP8</td><td>47.0</td><td>312 ms</td><td>71.34 GB of 80</td><td>yes</td></tr>
<tr><td>2× H200, 70B, FP16, 8k context</td><td>67.3</td><td>668 ms</td><td>142.68 GB of 288</td><td>yes</td></tr>
<tr><td>H100, 8B, FP16, 8k context</td><td>196.2</td><td>168 ms</td><td>17.07 GB of 80</td><td>yes</td></tr>
      </tbody>
    </table></div>

    <h2>Three things to try</h2>
    <ul>
      <li><b>Turn off grouped-query attention.</b> Raise key-value heads from 8 to 64. The cache grows from 1.34 to 10.74 GB and decode slows from 47.4 to 44.4 tokens/s.</li>
      <li><b>Lengthen the context.</b> Going from 4,096 to 32,768 tokens raises the cache to 10.74 GB and the first-token time from 312 ms to 3,739 ms.</li>
      <li><b>Find a crossover.</b> Set context to 128 tokens and raise the batch to 256. Arithmetic use climbs to about 81%. Compute becomes the limit near batch 324, beyond the slider.</li>
    </ul>

    <h2>Limits of this model</h2>
    <ul>
      <li>Memory capacity does not slow anything down. When the model does not fit, the page warns you but still reports a speed.</li>
      <li>It assumes 100% of peak compute and bandwidth. Real systems achieve less, so read these as upper bounds.</li>
      <li>It models one device. There is no multi-GPU communication, sharding or interconnect.</li>
      <li>Each decode step reads every sequence's cache at full context length, from the first generated token.</li>
      <li>The attention arithmetic uses the full hidden size and does not shrink with grouped-query attention.</li>
      <li>Precision does not change peak compute by itself. The FP8 preset sets both.</li>
      <li>No speculative decoding, mixed prefill and decode scheduling, or kernel-level effects such as FlashAttention.</li>
    </ul>

    <h2>Questions</h2>
    <details><summary>Why is bandwidth utilization 100% and compute under 1%?</summary><p>At batch 1 every weight is read from memory to do only two operations with it. The arithmetic finishes long before the data arrives.</p></details>
    <details><summary>Why is the first token compute-limited when later tokens are memory-limited?</summary><p>Prefill handles thousands of prompt tokens with one read of the weights, so there is much more arithmetic for each byte moved.</p></details>
    <details><summary>Where does the calculation run?</summary><p>Your browser sends the settings to our compute pool, which returns the results. The node that answered is shown under the results.</p></details>
    <p>Related simulators: <a href="/kvcache">KV cache</a>, <a href="/quantization">quantization</a> and <a href="/specdec">speculative decoding</a>.</p>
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
