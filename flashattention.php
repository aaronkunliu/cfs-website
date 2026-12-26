<?php
// FlashAttention kernel simulator — customer-facing page.
// Heavy lifting runs on the Chip Foundry Services server: this page POSTs
// the attention shape (batch, heads, sequence length, head dim), the precision
// (element bytes), the tiling (SRAM budget, block size, causal flag) and the
// hardware (HBM bandwidth, BF16 TOPS) to /edge/flashattention (same-origin),
// NGINX routes it to the compute node, the node computes the HBM traffic for
// standard attention (materializes the S×S scores matrix, quadratic in S) versus
// FlashAttention (tiled online softmax, never writes the matrix, linear in S), the
// roofline arithmetic intensity that flips attention from memory-bound to
// compute-bound, the SRAM tile fit and the wall-clock speed-up, and returns JSON,
// and we render it here. Results are annotated with explanatory text pulled live from the CFS knowledge base.
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<title>FlashAttention Simulator — Tiled Online-Softmax Attention, HBM Traffic (Linear vs Quadratic), Roofline Arithmetic Intensity, SRAM Tiling &amp; Kernel Speed-up | Chip Foundry Services</title>
<link rel="canonical" href="https://www.chipfoundryservices.com/flashattention">
<meta name="description" content="Run a FlashAttention kernel simulation in your browser — computed on the Chip Foundry Services server. See why standard attention is memory-bound: it materializes the full S×S scores matrix in HBM, so its memory traffic grows quadratically with sequence length. FlashAttention tiles Q, K and V into SRAM blocks and runs an online softmax, so it never writes the matrix and its HBM traffic is linear in S — the reduction naive/FA grows as S/(2·head_dim). On the roofline this lifts arithmetic intensity above the machine balance, flipping attention from memory-bandwidth-bound to compute-bound at the same FLOPs. Get the HBM traffic for both kernels, the S×S matrix FlashAttention avoids, the arithmetic intensity, the SRAM tile fit (4·block·head_dim·bytes), the memory-vs-compute bottleneck and the wall-clock speed-up — the tiling and precision trade-offs behind long-context Transformer training and inference.">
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
        .kb-body .cfs-flow {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 0;
            margin: 22px 0 26px;
            /* Anthropic/Claude.ai UI font — Styrene, NOT the serif answer body */
            font-family: 'Styrene B', 'Styrene A', ui-sans-serif, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .kb-body .cfs-flow-row {
            display: flex;
            justify-content: center;
            align-items: stretch;
            gap: 18px;
            flex-wrap: wrap;
        }
        .kb-body .cfs-node {
            flex: 1 1 220px;
            max-width: 340px;
            min-height: 62px;
            border-radius: 14px;
            padding: 14px 18px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 3px;
            border: 1px solid;
            box-sizing: border-box;
        }
        .kb-body .cfs-node-title { font-weight: 600; font-size: 16px; line-height: 1.25; }
        .kb-body .cfs-node-sub { font-size: 13.5px; opacity: .82; line-height: 1.3; }
        /* tones */
        .kb-body .cfs-node.neutral { background: #2b2a27; border-color: #45433d; color: #efeee8; }
        .kb-body .cfs-node.green   { background: #14312a; border-color: #2f6d55; color: #d6f0e2; }
        .kb-body .cfs-node.green .cfs-node-title { color: #8fe3bd; }
        .kb-body .cfs-node.blue { background: #173f68; border-color: #2f74b8; color: #d7e6f7; }
        .kb-body .cfs-node.blue .cfs-node-title { color: #c4ddf7; }
        .kb-body .cfs-node.orange  { background: #4a2317; border-color: #8a3c22; color: #f3d8ca; }
        .kb-body .cfs-node.orange .cfs-node-title { color: #f0b79a; }
        /* connecting arrow */
        .kb-body .cfs-arrow { display: flex; justify-content: center; align-items: center; height: 34px; color: #8a8880; }
        .kb-body .cfs-arrow svg { width: 18px; height: 30px; }
        /* parallel arrows — one under each node column, matching the node row layout */
        .kb-body .cfs-arrow-row { display: flex; justify-content: center; gap: 18px; height: 34px; }
        .kb-body .cfs-arrow-col { flex: 1 1 220px; max-width: 340px; display: flex; justify-content: center; align-items: center; color: #8a8880; }
        .kb-body .cfs-arrow-col svg { width: 18px; height: 30px; }
        /* tiered landscape row: labeled dashed band of peer cards, not a flow step */
        .kb-body .cfs-tier {
            border: 1px dashed #3d3d3a;
            border-radius: 16px;
            padding: 18px 20px 20px;
            margin: 0 0 16px;
        }
        .kb-body .cfs-tier:last-child { margin-bottom: 0; }
        .kb-body .cfs-tier-h {
            font-size: 17px;
            font-weight: 600;
            color: #f2f1ec;
            margin-bottom: 14px;
            font-family: 'Styrene B', 'Styrene A', ui-sans-serif, -apple-system, sans-serif;
        }
        .kb-body .cfs-tier-row {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }
        .kb-body .cfs-tier-row .cfs-node {
            flex: 1 1 150px;
            text-align: center;
        }
        /* chip floorplan row: fixed-function blocks with memory feeder */
        .kb-body .cfs-die {
            border: 1px solid #3d3d3a; border-radius: 18px;
            background: rgba(255,255,255,0.03);
            padding: 20px 22px 22px; margin: 0;
        }
        .kb-body .cfs-die-h {
            text-align: center; font-size: 18px; font-weight: 600; color: #f2f1ec;
            font-family: 'Styrene B','Styrene A', ui-sans-serif, -apple-system, sans-serif;
        }
        .kb-body .cfs-die-note {
            text-align: center; font-size: 14px; color: #b8b7b1; margin: 2px 0 18px;
            font-family: 'Styrene B','Styrene A', ui-sans-serif, -apple-system, sans-serif;
        }
        .kb-body .cfs-die-top { display: flex; align-items: stretch; justify-content: center; gap: 0; }
        .kb-body .cfs-die-top .cfs-node { flex: 1 1 0; text-align: center; margin: 0; }
        .kb-body .cfs-die-in {
            display: flex; align-items: center; gap: 6px; white-space: nowrap;
            color: #b8b7b1; font-size: 14px; padding-right: 10px;
            font-family: 'Styrene B','Styrene A', ui-sans-serif, sans-serif;
        }
        .kb-body .cfs-die-ar, .kb-body .cfs-die-inar { display: flex; align-items: center; padding: 0 10px; color: #8a8880; }
        .kb-body .cfs-die-ar svg, .kb-body .cfs-die-inar svg { width: 34px; height: 16px; flex: 0 0 34px; }
        .kb-body .cfs-die-downs { display: flex; justify-content: space-around; padding: 6px 0 2px; }
        .kb-body .cfs-die-dar { display: flex; color: #8a8880; }
        .kb-body .cfs-die-dar svg { width: 16px; height: 28px; }
        .kb-body .cfs-die-base { margin-top: 2px; }
        .kb-body .cfs-die-base .cfs-node { width: 100%; max-width: 100%; text-align: center; margin: 0; }
        .kb-body .cfs-die-uar { display: flex; justify-content: center; padding: 4px 0; color: #8a8880; }
        .kb-body .cfs-die-uar svg { width: 16px; height: 28px; }
        .kb-body .cfs-die-feed {
            margin: 10px auto 0; max-width: 62%; text-align: center;
            padding: 12px 18px; background: #0f0f0e; border: 1px solid #3d3d3a;
            border-radius: 12px; color: #f2f1ec; font-weight: 600;
            font-family: 'Styrene B','Styrene A', ui-sans-serif, sans-serif;
        }
        /* grouped stage (fab loop) */
        .kb-body .cfs-group {
            background: #3b357a;
            border: 1px solid #4f4894;
            border-radius: 18px;
            padding: 16px 18px 18px;
            margin: 0 auto;
            width: 100%;
            max-width: 720px;
            box-sizing: border-box;
        }
        .kb-body .cfs-group-head { text-align: center; margin-bottom: 14px; }
        .kb-body .cfs-group-title { font-weight: 600; font-size: 17px; color: #eceaff; }
        .kb-body .cfs-group-note { font-size: 13.5px; color: #c3bdf0; margin-top: 2px; }
        .kb-body .cfs-group-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px 16px;
        }
        /* loop caption sits as a centered footer BELOW the grid, not wedged between rows */
        .kb-body .cfs-group-loop {
            text-align: center;
            font-size: 13.5px;
            color: #c3bdf0;
            margin-top: 14px;
        }
        /* fab-loop CYCLE: 4 stages in a clockwise ring with internal arrows */
        .kb-body .cfs-cycle {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            grid-template-rows: auto auto auto;
            grid-template-areas:
                "tl ar tr"
                "lp x  dn"
                "bl al br";
            column-gap: 14px;
            row-gap: 10px;
            align-items: center;
        }
        .kb-body .cfs-cyc { display: flex; }
        .kb-body .cfs-cyc .cfs-node { width: 100%; max-width: 100%; }
        .kb-body .cfs-cyc.cyc-tl { grid-area: tl; }
        .kb-body .cfs-cyc.cyc-tr { grid-area: tr; }
        .kb-body .cfs-cyc.cyc-bl { grid-area: bl; }
        .kb-body .cfs-cyc.cyc-br { grid-area: br; }
        .kb-body .cfs-cyc-ar { display: flex; justify-content: center; align-items: center; color: #9c97c8; }
        .kb-body .cfs-cyc-ar.cyc-r { grid-area: ar; }
        .kb-body .cfs-cyc-ar.cyc-l { grid-area: al; }
        .kb-body .cfs-cyc-ar.cyc-d { grid-area: dn; }
        .kb-body .cfs-cyc-ar.cyc-r svg,
        .kb-body .cfs-cyc-ar.cyc-l svg { width: 30px; height: 16px; }
        .kb-body .cfs-cyc-ar.cyc-d svg { width: 16px; height: 28px; }
        .kb-body .cfs-cyc-loop {
            grid-area: lp;
            text-align: center;
            font-size: 13.5px;
            color: #c3bdf0;
        }
        @media (max-width: 620px) {
            .kb-body .cfs-flow-row { flex-direction: column; align-items: center; gap: 14px; }
            .kb-body .cfs-node { width: 100%; max-width: 100%; }
            .kb-body .cfs-tier-row { flex-direction: column; }
            .kb-body .cfs-tier-row .cfs-node { width: 100%; max-width: 100%; }
            .kb-body .cfs-die-top { flex-direction: column; }
            .kb-body .cfs-die-top .cfs-node { width: 100%; }
            .kb-body .cfs-die-ar { transform: rotate(90deg); align-self: center; }
            .kb-body .cfs-die-in { justify-content: center; padding: 0 0 8px; }
            .kb-body .cfs-die-feed { max-width: 100%; }
            .kb-body .cfs-group-grid { grid-template-columns: 1fr; }
            .kb-body .cfs-arrow-row { flex-direction: column; align-items: center; gap: 0; height: auto; }
            .kb-body .cfs-arrow-col { max-width: 100%; }
            .kb-body .cfs-cycle {
                grid-template-columns: 1fr;
                grid-template-areas: "tl" "tr" "br" "bl" "lp";
                row-gap: 12px;
            }
            .kb-body .cfs-cyc-ar { display: none; }
            .kb-body .cfs-cyc-loop { margin-top: 2px; }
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
  <h1>FlashAttention Kernel Simulator</h1>
  <p class="lede">
    <b>FlashAttention</b> is a way to compute attention that makes long-context Transformers practical. Standard attention writes a table of \(S\times S\) scores to the GPU's main memory, so the data it moves grows with the <b>square</b> of the sequence length \(S\). FlashAttention works tile by tile in fast on-chip memory and never writes that table, so its data grows <b>in step with</b> \(S\). Change the settings to see how much data is saved, how much time that saves, and what limits the speed. This is a simple educational model, and it runs on the Chip Foundry Services server. See also the
    <a href="/quantization">quantization</a>, <a href="/kvcache">KV-cache</a>, <a href="/hbm">HBM bandwidth</a>,
    <a href="/systolic">systolic array</a>, <a href="/parallelism">3D-parallelism</a>,
    <a href="/training">training-memory</a>, <a href="/power">power &amp; thermal</a>,
    <a href="/transistor">transistor I-V</a>, <a href="/thermal">thermal</a>,
    <a href="/yield">die-yield</a> and <a href="/lithography">lithography</a> simulators and the
    <a href="/edge/">server status</a>.
  </p>

  <div class="grid">
    <!-- ============ controls ============ -->
    <form class="card" id="form" onsubmit="return false;">
      <div class="presets">
        <span class="preset" data-p="longctx">Long context · 32k</span>
        <span class="preset" data-p="short">Short seq · 512</span>
        <span class="preset" data-p="fp8">FP8 · H100</span>
        <span class="preset" data-p="overflow">SRAM overflow</span>
      </div>

      <label>Batch size <span class="val" id="v_batch">8</span></label>
      <input type="range" id="batch_size" min="1" max="256" step="1" value="8">

      <label>Attention heads <span class="val" id="v_heads">32</span></label>
      <input type="range" id="num_heads" min="1" max="128" step="1" value="32">

      <label>Sequence length <span class="val" id="v_seq">8,192 tok</span></label>
      <input type="range" id="seq_length" min="512" max="131072" step="512" value="8192">

      <label>Head dimension <span class="val" id="v_hd">128</span></label>
      <input type="range" id="head_dim" min="16" max="512" step="16" value="128">

      <label>Precision (bytes/element) <span class="val" id="v_eb">bf16 · 2 B</span></label>
      <input type="range" id="elem_bytes" min="1" max="4" step="1" value="2">

      <label>Causal masking <span class="val" id="v_causal">on</span></label>
      <input type="range" id="causal" min="0" max="1" step="1" value="1">

      <label>SRAM budget / block <span class="val" id="v_sram">192 KB</span></label>
      <input type="range" id="sram_kb" min="16" max="512" step="16" value="192">

      <label>Tile block size <span class="val" id="v_block">128</span></label>
      <input type="range" id="block_size" min="16" max="512" step="16" value="128">

      <label>HBM bandwidth <span class="val" id="v_bw">3,350 GB/s</span></label>
      <input type="range" id="hbm_bandwidth_gb_s" min="100" max="8000" step="50" value="3350">

      <label>Compute (BF16 dense) <span class="val" id="v_tops">1000 TOPS</span></label>
      <input type="range" id="compute_tops" min="50" max="5000" step="50" value="1000">

      <button class="run" id="run">Run simulation</button>
    </form>

    <!-- ============ results ============ -->
    <div class="card">
      <div class="viz" id="viz1"><svg viewBox="0 0 600 360" id="svg1"></svg></div>
      <div class="vizcap">Roofline &mdash; performance ceiling vs <b>arithmetic intensity</b> (FLOPs per HBM byte), log-log. The diagonal is the <b>memory-bandwidth</b> limit, the flat line the <b>compute</b> ceiling, and the <b>ridge point</b> where they meet is machine balance. Naive attention sits far left (low intensity, <b>memory-bound</b>); FlashAttention keeps the same FLOPs but reads far fewer bytes, sliding right past the ridge into the <b>compute-bound</b> regime</div>
      <div class="viz" id="viz2"><svg viewBox="0 0 600 240" id="svg2"></svg></div>
      <div class="vizcap">Left: HBM traffic reduction vs sequence length &mdash; naive attention materializes the \(S\times S\) score matrix (quadratic bytes), FlashAttention never writes it (linear bytes), so the reduction <b>grows with context</b>. Right: HBM traffic per kernel &mdash; FlashAttention vs naive as a share of the <b>naive total</b>; &#9666; marks the score-matrix traffic FlashAttention avoids</div>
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
    <pre>curl -X POST https://www.chipfoundryservices.com/edge/flashattention \
  -H "Content-Type: application/json" \
  -d '{"batch_size":8,"num_heads":32,"seq_length":32768,"head_dim":128,
       "elem_bytes":2,"causal":1,"sram_kb":192,"block_size":128,
       "hbm_bandwidth_gb_s":3350,"compute_tops":1000}'</pre>
    Returns JSON with <code>outputs</code> (format, achieved_block, max_block_sram, sram_needed_kb,
    sram_used_kb, sram_budget_kb, sram_fit, q_blocks, kv_blocks, flops_gflop, scores_matrix_gb,
    naive_hbm_gb, fa_hbm_gb, hbm_reduction_x, machine_balance_flop_byte, arithmetic_intensity_fa,
    arithmetic_intensity_naive, fa_bottleneck, naive_bottleneck, naive_time_ms, fa_time_ms,
    compute_time_ms, speedup_x, fa_tflops, fa_util_percent, verdict), the full <code>profile</code>
    (48-point <code>reduction_vs_seq</code> HBM-reduction and <code>speedup_vs_seq</code> wall-clock-speedup
    sweeps, plus <code>ai_fa</code>, <code>ai_naive</code>, <code>machine_balance</code>,
    <code>peak_tflops</code>, <code>hbm_bw_gb_s</code>, <code>hbm_reduction_x</code>,
    <code>seq_length</code>, <code>speedup_x</code>), the serving <code>node</code>, and
    <code>compute_ms</code>. Endpoint aliases <code>/edge/flash</code>, <code>/edge/flashattn</code>,
    <code>/edge/fa</code>, <code>/edge/attn</code>, <code>/edge/sdpa</code>.
  </div>
</div>

<script>
const $ = id => document.getElementById(id);
const fields = ["batch_size","num_heads","seq_length","head_dim","elem_bytes","causal","sram_kb","block_size","hbm_bandwidth_gb_s","compute_tops"];
const labels = {batch_size:"v_batch", num_heads:"v_heads", seq_length:"v_seq", head_dim:"v_hd", elem_bytes:"v_eb", causal:"v_causal", sram_kb:"v_sram", block_size:"v_block", hbm_bandwidth_gb_s:"v_bw", compute_tops:"v_tops"};

function syncLabels(){
  for(const f of fields){
    let v = parseFloat($(f).value), out;
    if(f==="batch_size")                out = String(v);
    else if(f==="num_heads")            out = String(v);
    else if(f==="seq_length")           out = v.toLocaleString() + " tok";
    else if(f==="head_dim")             out = String(v);
    else if(f==="elem_bytes")           out = (v<=1 ? "fp8 · 1 B" : v<=2 ? "bf16 · 2 B" : v<=3 ? "3 B" : "fp32 · 4 B");
    else if(f==="causal")               out = (v>=1 ? "on (masked)" : "off (full)");
    else if(f==="sram_kb")              out = v.toLocaleString() + " KB";
    else if(f==="block_size")           out = v + " tok";
    else if(f==="hbm_bandwidth_gb_s")   out = v.toLocaleString() + " GB/s";
    else if(f==="compute_tops")         out = v.toLocaleString() + " TOPS";
    else out = v;
    $(labels[f]).innerHTML = out;
  }
}
fields.forEach(f => $(f).addEventListener("input", syncLabels));
syncLabels();

const presets = {
  // batch_size, num_heads, seq_length, head_dim, elem_bytes, causal, sram_kb, block_size, hbm_bandwidth_gb_s, compute_tops
  longctx:  {batch_size:8, num_heads:32, seq_length:32768, head_dim:128, elem_bytes:2, causal:1, sram_kb:192, block_size:128, hbm_bandwidth_gb_s:3350, compute_tops:1000},
  short:    {batch_size:8, num_heads:32, seq_length:512,   head_dim:128, elem_bytes:2, causal:1, sram_kb:192, block_size:128, hbm_bandwidth_gb_s:3350, compute_tops:1000},
  fp8:      {batch_size:8, num_heads:32, seq_length:32768, head_dim:128, elem_bytes:1, causal:1, sram_kb:192, block_size:128, hbm_bandwidth_gb_s:3350, compute_tops:1000},
  overflow: {batch_size:8, num_heads:32, seq_length:32768, head_dim:512, elem_bytes:4, causal:1, sram_kb:128,  block_size:512, hbm_bandwidth_gb_s:3350, compute_tops:1000},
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

// ================= REPLACED-FOR-FLASHATTENTION drawing block =================

// ---- viz 1: roofline — perf ceiling vs arithmetic intensity (log-log), naive vs FA points + ridge ----
function drawRoofline(r){
  const o = r.outputs, p = r.profile;
  const VW=600, VH=360, padL=54, padR=150, padT=22, padB=48;
  const peak = p.peak_tflops;                       // compute ceiling, TFLOP/s
  const bw   = p.hbm_bw_gb_s / 1000;                // TB/s  (perf = AI[flop/byte] * bw[byte/s] → TFLOP/s)
  const mb   = p.machine_balance;                   // ridge point, flop/byte
  const aiN  = Math.max(o.arithmetic_intensity_naive, 1e-6);
  const aiF  = Math.max(o.arithmetic_intensity_fa, 1e-6);
  // log-x from just below naive to just above FA (and past the ridge)
  const xlo = Math.pow(10, Math.floor(Math.log10(Math.min(aiN, mb)) - 0.4));
  const xhi = Math.pow(10, Math.ceil (Math.log10(Math.max(aiF, mb)) + 0.4));
  const perfAt = ai => Math.min(ai*bw, peak);       // roofline perf at intensity ai
  const yhi = Math.pow(10, Math.ceil (Math.log10(peak) + 0.2));
  const ylo = Math.pow(10, Math.floor(Math.log10(Math.min(perfAt(aiN), peak*0.02))));
  const lx0 = Math.log10(xlo), lx1 = Math.log10(xhi), ly0 = Math.log10(ylo), ly1 = Math.log10(yhi);
  const X = v => padL + (Math.log10(Math.min(Math.max(v,xlo),xhi))-lx0)/(lx1-lx0) * (VW-padL-padR);
  const Y = v => padT + (1 - (Math.log10(Math.min(Math.max(v,ylo),yhi))-ly0)/(ly1-ly0)) * (VH-padT-padB);
  const parts = [];
  // log gridlines (decades)
  for(let e=Math.ceil(lx0); e<=Math.floor(lx1); e++){
    const xx=X(Math.pow(10,e));
    parts.push(`<line x1="${xx.toFixed(1)}" y1="${padT}" x2="${xx.toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${xx.toFixed(1)}" y="${(VH-padB+13).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="middle">10^${e}</text>`);
  }
  for(let e=Math.ceil(ly0); e<=Math.floor(ly1); e++){
    const yy=Y(Math.pow(10,e));
    parts.push(`<line x1="${padL}" y1="${yy.toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${yy.toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${(padL-6).toFixed(1)}" y="${(yy+3).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="end">10^${e}</text>`);
  }
  // axes
  parts.push(`<line x1="${padL}" y1="${padT}" x2="${padL}" y2="${(VH-padB).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${padL}" y1="${(VH-padB).toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  // roofline: memory-bandwidth diagonal (perf = ai*bw) up to the ridge, then flat compute ceiling
  const dx = X(mb);
  parts.push(`<line x1="${X(xlo).toFixed(1)}" y1="${Y(perfAt(xlo)).toFixed(1)}" x2="${dx.toFixed(1)}" y2="${Y(peak).toFixed(1)}" stroke="#3f78c4" stroke-width="2.4"/>`);
  parts.push(`<line x1="${dx.toFixed(1)}" y1="${Y(peak).toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${Y(peak).toFixed(1)}" stroke="#c0392b" stroke-width="2.4"/>`);
  // ridge point (machine balance)
  parts.push(`<line x1="${dx.toFixed(1)}" y1="${padT}" x2="${dx.toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="#9aa3af" stroke-width="1" stroke-dasharray="3 3"/>`);
  parts.push(`<text x="${(dx+4).toFixed(1)}" y="${(padT+10).toFixed(1)}" fill="#6b7280" font-size="9">ridge ${fmtSig(mb)}</text>`);
  // naive point (memory-bound, far left) + FA point (compute-bound, right)
  const naiveColor = "#c0392b", faColor = "#07C160";
  const pt = (ai, col, lab) => {
    const px=X(ai), py=Y(perfAt(ai));
    parts.push(`<line x1="${px.toFixed(1)}" y1="${py.toFixed(1)}" x2="${px.toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="${col}" stroke-width="1" stroke-dasharray="3 3"/>`);
    parts.push(`<circle cx="${px.toFixed(1)}" cy="${py.toFixed(1)}" r="5.5" fill="${col}"/>`);
    parts.push(`<text x="${(px+8).toFixed(1)}" y="${(py-6).toFixed(1)}" fill="${col}" font-size="10" font-weight="700">${lab}</text>`);
  };
  pt(aiN, naiveColor, "naive");
  pt(aiF, faColor, "FlashAttention");
  // legend
  const lx = VW-padR+12; let ly = padT+8;
  const line = (color,txt) => { parts.push(`<line x1="${lx}" y1="${ly}" x2="${lx+20}" y2="${ly}" stroke="${color}" stroke-width="2.4"/>`); parts.push(`<text x="${lx+26}" y="${ly+3}" fill="#6b7280" font-size="10">${txt}</text>`); ly+=17; };
  line("#3f78c4", "memory bw");
  line("#c0392b", "compute ceiling");
  ly += 6;
  const kv = (k,v,col) => { parts.push(`<text x="${lx}" y="${ly+3}" fill="#6b7280" font-size="10">${k}</text>`); ly+=13; parts.push(`<text x="${lx}" y="${ly+3}" fill="${col||'#16181d'}" font-size="12" font-weight="700">${v}</text>`); ly+=20; };
  kv("HBM reduction", fmt(o.hbm_reduction_x,1)+"×", "#0a7a43");
  kv("FA regime", o.fa_bottleneck, o.fa_bottleneck==="compute" ? "#0a7a43" : "#9a6b00");
  kv("naive regime", o.naive_bottleneck, "#c0392b");
  kv("speed-up", fmt(o.speedup_x,2)+"×", "#16181d");
  // axis labels
  parts.push(`<text x="${((padL+VW-padR)/2).toFixed(1)}" y="${(VH-4).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle">arithmetic intensity (FLOP / HBM byte)</text>`);
  parts.push(`<text x="14" y="${((padT+VH-padB)/2).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle" transform="rotate(-90 14 ${((padT+VH-padB)/2).toFixed(1)})">attainable performance (TFLOP/s)</text>`);
  $("viz1").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg1">'+parts.join("")+'</svg>';
}

// ---- small line-chart helper (utilization-vs-dimension panel) ----
function sweepPanel(parts, box, data, curX, curY, opt){
  const xs = data.map(d=>d[0]), ys = data.map(d=>d[1]*opt.scale);
  const xmin = xs[0], xmax = xs[xs.length-1];
  const ymax = opt.ymax != null ? opt.ymax : Math.max(1e-6, Math.max(...ys), opt.cap||0) * 1.12;
  const ymin = 0;
  const xfmt = opt.xfmt || (v=>fmt(v,0));
  const X = v => box.x0 + ((v-xmin)/(xmax-xmin)) * box.w;
  const Y = v => box.y0 + (1 - (Math.min(Math.max(v,ymin),ymax)-ymin)/(ymax-ymin)) * box.h;
  parts.push(`<line x1="${box.x0}" y1="${box.y0}" x2="${box.x0}" y2="${(box.y0+box.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${box.x0}" y1="${(box.y0+box.h).toFixed(1)}" x2="${(box.x0+box.w).toFixed(1)}" y2="${(box.y0+box.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<text x="${(box.x0-5).toFixed(1)}" y="${(box.y0+8).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="end">${fmt(ymax,0)}</text>`);
  parts.push(`<text x="${(box.x0-5).toFixed(1)}" y="${(Y(0)+3).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="end">0</text>`);
  parts.push(`<text x="${box.x0.toFixed(1)}" y="${(box.y0+box.h+12).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="middle">${xfmt(xmin)}</text>`);
  parts.push(`<text x="${(box.x0+box.w).toFixed(1)}" y="${(box.y0+box.h+12).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="middle">${xfmt(xmax)}</text>`);
  // optional ceiling (dashed red)
  if(opt.cap){
    const cy = Y(opt.cap);
    parts.push(`<line x1="${box.x0}" y1="${cy.toFixed(1)}" x2="${(box.x0+box.w).toFixed(1)}" y2="${cy.toFixed(1)}" stroke="#c0392b" stroke-width="1.2" stroke-dasharray="5 3"/>`);
    parts.push(`<text x="${(box.x0+box.w).toFixed(1)}" y="${(cy-3).toFixed(1)}" fill="#c0392b" font-size="8.5" text-anchor="end">${opt.capLabel||"cap"}</text>`);
  }
  let d=""; data.forEach((pt,i)=>{ d += (i?"L":"M") + X(pt[0]).toFixed(1) + " " + Y(pt[1]*opt.scale).toFixed(1) + " "; });
  parts.push(`<path d="${d}" fill="none" stroke="${opt.color}" stroke-width="2.2"/>`);
  const mx = X(Math.min(Math.max(curX,xmin),xmax)), my = Y(Math.min(curY,ymax));
  parts.push(`<line x1="${mx.toFixed(1)}" y1="${box.y0}" x2="${mx.toFixed(1)}" y2="${(box.y0+box.h).toFixed(1)}" stroke="#16181d" stroke-width="1" stroke-dasharray="4 3"/>`);
  parts.push(`<circle cx="${mx.toFixed(1)}" cy="${my.toFixed(1)}" r="4" fill="#16181d"/>`);
  parts.push(`<text x="${(mx+5).toFixed(1)}" y="${(box.y0+10).toFixed(1)}" fill="#16181d" font-size="9.5">${opt.markLabel}</text>`);
  parts.push(`<text x="${(box.x0+box.w/2).toFixed(1)}" y="${(box.y0-4).toFixed(1)}" fill="#16181d" font-size="11" font-weight="600" text-anchor="middle">${opt.title}</text>`);
  parts.push(`<text x="${(box.x0+box.w/2).toFixed(1)}" y="${(box.y0+box.h+24).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">${opt.xlab}</text>`);
}

// ---- horizontal efficiency-budget bars: spatial x temporal = utilization ----
function budgetBars(parts, box){
  return function(items){
    const n = items.length, gap = 16;
    const bh = (box.h - gap*(n-1)) / n;
    items.forEach((it,i)=>{
      const y = box.y0 + i*(bh+gap);
      const frac = Math.max(0, Math.min(1, it.v/100));
      parts.push(`<text x="${box.x0}" y="${(y+bh*0.5-2).toFixed(1)}" fill="#16181d" font-size="10.5" font-weight="600">${it.k}</text>`);
      parts.push(`<rect x="${box.x0}" y="${(y+bh*0.5+2).toFixed(1)}" width="${box.w.toFixed(1)}" height="12" rx="6" fill="#eef1f4"/>`);
      parts.push(`<rect x="${box.x0}" y="${(y+bh*0.5+2).toFixed(1)}" width="${(box.w*frac).toFixed(1)}" height="12" rx="6" fill="${it.color}"/>`);
      parts.push(`<text x="${(box.x0+box.w).toFixed(1)}" y="${(y+bh*0.5-2).toFixed(1)}" fill="${it.color}" font-size="11" font-weight="700" text-anchor="end">${fmt(it.v,1)} %</text>`);
    });
  };
}

// ---- log-x sweep panel (for HBM reduction vs sequence length, which spans decades) ----
function logSweepPanel(parts, box, data, curX, curY, opt){
  const xs = data.map(d=>d[0]), ys = data.map(d=>d[1]*opt.scale);
  const xmin = xs[0], xmax = xs[xs.length-1];
  const ymax = opt.ymax != null ? opt.ymax : Math.max(1e-6, Math.max(...ys)) * 1.12;
  const lxmin = Math.log10(xmin), lxmax = Math.log10(xmax);
  const xfmt = opt.xfmt || (v=>fmt(v,0));
  const X = v => box.x0 + (Math.log10(Math.min(Math.max(v,xmin),xmax))-lxmin)/(lxmax-lxmin) * box.w;
  const Y = v => box.y0 + (1 - Math.min(Math.max(v,0),ymax)/ymax) * box.h;
  parts.push(`<line x1="${box.x0}" y1="${box.y0}" x2="${box.x0}" y2="${(box.y0+box.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${box.x0}" y1="${(box.y0+box.h).toFixed(1)}" x2="${(box.x0+box.w).toFixed(1)}" y2="${(box.y0+box.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<text x="${(box.x0-5).toFixed(1)}" y="${(box.y0+8).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="end">${fmt(ymax,0)}</text>`);
  parts.push(`<text x="${(box.x0-5).toFixed(1)}" y="${(Y(0)+3).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="end">0</text>`);
  // decade ticks on x
  for(let e=Math.ceil(lxmin); e<=Math.floor(lxmax); e++){
    const xx=X(Math.pow(10,e));
    parts.push(`<text x="${xx.toFixed(1)}" y="${(box.y0+box.h+12).toFixed(1)}" fill="#6b7280" font-size="8.5" text-anchor="middle">${xfmt(Math.pow(10,e))}</text>`);
  }
  let d=""; data.forEach((pt,i)=>{ d += (i?"L":"M") + X(pt[0]).toFixed(1) + " " + Y(pt[1]*opt.scale).toFixed(1) + " "; });
  parts.push(`<path d="${d}" fill="none" stroke="${opt.color}" stroke-width="2.2"/>`);
  const mx = X(Math.min(Math.max(curX,xmin),xmax)), my = Y(Math.min(curY,ymax));
  parts.push(`<line x1="${mx.toFixed(1)}" y1="${box.y0}" x2="${mx.toFixed(1)}" y2="${(box.y0+box.h).toFixed(1)}" stroke="#16181d" stroke-width="1" stroke-dasharray="4 3"/>`);
  parts.push(`<circle cx="${mx.toFixed(1)}" cy="${my.toFixed(1)}" r="4" fill="#16181d"/>`);
  parts.push(`<text x="${(mx+5).toFixed(1)}" y="${(box.y0+10).toFixed(1)}" fill="#16181d" font-size="9.5">${opt.markLabel}</text>`);
  parts.push(`<text x="${(box.x0+box.w/2).toFixed(1)}" y="${(box.y0-4).toFixed(1)}" fill="#16181d" font-size="11" font-weight="600" text-anchor="middle">${opt.title}</text>`);
  parts.push(`<text x="${(box.x0+box.w/2).toFixed(1)}" y="${(box.y0+box.h+24).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">${opt.xlab}</text>`);
}

// ---- viz 2: HBM-reduction vs sequence length sweep + HBM-traffic budget bars ----
function drawBudget(r){
  const o = r.outputs, p = r.profile, inp = r.inputs;
  const VW=600, VH=240;
  const parts = [];
  const gap=48, w=(VW-gap*3)/2, h=150, y0=34;
  // left: HBM reduction vs sequence length (log-x, rising) — the monotone FlashAttention win
  logSweepPanel(parts,
    {x0:gap, y0:y0, w:w, h:h},
    p.reduction_vs_seq, inp.seq_length, o.hbm_reduction_x,
    {scale:1, color:"#07C160", title:"HBM reduction vs sequence length", xlab:"sequence length (tokens, log)", markLabel:`${fmt(o.hbm_reduction_x,1)}×`, xfmt:v=>v>=1000?fmt(v/1000,0)+"K":fmt(v,0)});
  parts.push(`<text x="${gap}" y="18" fill="#6b7280" font-size="10">×</text>`);
  // right: HBM-traffic budget bars — each kernel's traffic as a share of the naive total
  const rx = gap*2+w;
  const base = Math.max(1e-9, o.naive_hbm_gb);
  const pct = gb => gb/base*100;
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0-4).toFixed(1)}" fill="#16181d" font-size="11" font-weight="600" text-anchor="middle">HBM traffic vs naive</text>`);
  budgetBars(parts, {x0:rx, y0:y0+6, w:w, h:h-6})([
    {k:"FlashAttention",              v:pct(o.fa_hbm_gb),        color:"#07C160"},
    {k:"Score matrix ◂",             v:pct(o.scores_matrix_gb*2), color:"#e0821a"},
    {k:"Q/K/V/O",                     v:pct(o.fa_hbm_gb),        color:"#3f78c4"},
    {k:"Naive total",                 v:100,                     color:"#c0392b"},
  ]);
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0+h+24).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">traffic as a share of naive; ◂ = what FA avoids</text>`);
  $("viz2").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg2">'+parts.join("")+'</svg>';
}
// ================= end replaced block =================

function showMetrics(r){
  const o = r.outputs, inp = r.inputs;
  const rows = [
    ["Precision format", o.format],
    ["SRAM tile block", o.achieved_block+" tok"],
    ["&nbsp;&nbsp;&ndash; max block in SRAM", o.max_block_sram+" tok"],
    ["SRAM needed / used / budget", fmt(o.sram_needed_kb,1)+" / "+fmt(o.sram_used_kb,1)+" / "+fmt(o.sram_budget_kb,0)+" KB"],
    ["Tiles fit SRAM", o.sram_fit ? "yes" : "no — fell back"],
    ["Q / KV blocks", o.q_blocks+" / "+o.kv_blocks],
    ["Attention FLOPs", fmt(o.flops_gflop,1)+" GFLOP"],
    ["Score matrix (naive writes)", fmtSig(o.scores_matrix_gb)+" GB"],
    ["Naive HBM traffic", fmtSig(o.naive_hbm_gb)+" GB"],
    ["FlashAttention HBM traffic", fmtSig(o.fa_hbm_gb)+" GB"],
    ["HBM reduction", fmt(o.hbm_reduction_x,1)+"×"],
    ["Machine balance", fmt(o.machine_balance_flop_byte,1)+" FLOP/byte"],
    ["Arithmetic intensity &mdash; FA", fmt(o.arithmetic_intensity_fa,1)+" FLOP/byte"],
    ["Arithmetic intensity &mdash; naive", fmt(o.arithmetic_intensity_naive,2)+" FLOP/byte"],
    ["FA regime", o.fa_bottleneck],
    ["Naive regime", o.naive_bottleneck],
    ["Naive kernel time", fmt(o.naive_time_ms,3)+" ms"],
    ["FlashAttention kernel time", fmt(o.fa_time_ms,3)+" ms"],
    ["&nbsp;&nbsp;&ndash; compute floor", fmt(o.compute_time_ms,3)+" ms"],
    ["Wall-clock speed-up", fmt(o.speedup_x,2)+"×"],
    ["FA throughput", fmt(o.fa_tflops,1)+" TFLOP/s"],
    ["FA compute utilization", fmt(o.fa_util_percent,1)+" %"],
  ];
  $("metrics").innerHTML = "<thead><tr><th>Metric</th><th style='text-align:right'>Value</th></tr></thead><tbody>"
    + rows.map(x=>`<tr><td>${x[0]}</td><td class="num">${x[1]}</td></tr>`).join("") + "</tbody>";

  const v = $("verdict");
  v.style.display = "block";
  const gain = "FlashAttention moves " + fmt(o.hbm_reduction_x,1) + " times less memory data and runs " + fmt(o.speedup_x,2) + " times faster than standard attention.";
  v.textContent = "Result: " + (!o.sram_fit
    ? "The requested tile needs " + fmt(o.sram_needed_kb,0) + " KB but the budget is " + fmt(o.sram_budget_kb,0) + " KB, so the tile shrinks to " + o.achieved_block + " tokens. " + gain
    : o.fa_bottleneck === "compute"
      ? "Limited by arithmetic. " + gain
      : "Limited by memory bandwidth. " + gain + " Longer sequences move it toward the arithmetic limit.");
  if(o.sram_fit){ v.style.background="#e7f7ee"; v.style.color="#0a7a43"; }
  else { v.style.background="#fff6e6"; v.style.color="#9a6b00"; }

  $("nodeline").innerHTML = `Computed on <b>professional Chip Foundry Services</b> compute in ${fmt(r.compute_ms,0)} ms &middot; ${r.steps} sweep steps &middot; <span style="opacity:.8">${String(r.model).replace(/ -- /g,": ")}</span>`;
}

// ---- professional flowchart renderer (ported from the site's chat) ----
const escapeHtml = (t) => String(t).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]));
const applyBold = (raw) => escapeHtml(String(raw)).replace(/\*\*(.+?)\*\*/g, "<b>$1</b>");
            const renderFlowchart = (jsonStr) => {
                let spec;
                try { spec = JSON.parse(jsonStr); } catch (e) { return `<pre><code>${escapeHtml(jsonStr)}</code></pre>`; }
                const rows = (spec && spec.rows) || [];
                const arrowSvg = '<svg viewBox="0 0 18 30" fill="none"><path d="M9 0 V24" stroke="currentColor" stroke-width="1.6"/><path d="M3 18 L9 26 L15 18" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linejoin="round" stroke-linecap="round"/></svg>';
                const arrowRight = '<svg viewBox="0 0 34 16" fill="none"><path d="M0 8 H27" stroke="currentColor" stroke-width="1.6"/><path d="M21 2 L29 8 L21 14" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linejoin="round" stroke-linecap="round"/></svg>';
                const arrowLeft = '<svg viewBox="0 0 34 16" fill="none"><path d="M34 8 H7" stroke="currentColor" stroke-width="1.6"/><path d="M13 2 L5 8 L13 14" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linejoin="round" stroke-linecap="round"/></svg>';
                const arrowDownSm = '<svg viewBox="0 0 16 28" fill="none"><path d="M8 0 V22" stroke="currentColor" stroke-width="1.6"/><path d="M2 16 L8 24 L14 16" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linejoin="round" stroke-linecap="round"/></svg>';
                const arrowUpSm = '<svg viewBox="0 0 16 28" fill="none"><path d="M8 28 V6" stroke="currentColor" stroke-width="1.6"/><path d="M2 12 L8 4 L14 12" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linejoin="round" stroke-linecap="round"/></svg>';
                // One arrow per column of the preceding node row (parallel arrows, Claude.ai-style).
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
                    // explicit arrow row: draw the connector, don't double up
                    if (r.type === 'arrow') { out += connector(prevCount); prevType = 'arrow'; return; }
                    // auto-connect sequential flow rows only; tier/die rows are diagrams, not steps
                    if (idx > 0 && r.type !== 'tier' && r.type !== 'die' && (prevType === 'nodes' || prevType === 'group')) out += connector(prevCount);
                    if (r.type === 'die') {
                        out += '<div class="cfs-die">';
                        out += `<div class="cfs-die-h">${applyBold(String(r.title || ''))}</div>`;
                        if (r.note) out += `<div class="cfs-die-note">${applyBold(String(r.note))}</div>`;
                        out += '<div class="cfs-die-top">';
                        if (r.input) out += `<div class="cfs-die-in">${applyBold(String(r.input))}<span class="cfs-die-inar">${arrowRight}</span></div>`;
                        (r.top || []).forEach((n, i) => {
                            if (i > 0) out += `<span class="cfs-die-ar">${arrowRight}</span>`;
                            out += node(n);
                        });
                        out += '</div>';
                        if (r.base) {
                            out += '<div class="cfs-die-downs">';
                            (r.top || []).forEach(() => { out += `<span class="cfs-die-dar">${arrowDownSm}</span>`; });
                            out += '</div>';
                            out += `<div class="cfs-die-base">${node(r.base)}</div>`;
                        }
                        out += '</div>';
                        if (r.feed) {
                            out += `<div class="cfs-die-uar">${arrowUpSm}</div>`;
                            out += `<div class="cfs-die-feed">${applyBold(String(r.feed.title || ''))}</div>`;
                        }
                        prevType = 'die'; prevCount = 0;
                        return;
                    }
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
                        out += '</div>';
                        const gi = r.items || [];
                        if (r.cycle && gi.length >= 4) {
                            // clockwise ring: items = [top-left, top-right, bottom-right, bottom-left]
                            out += '<div class="cfs-cycle">';
                            out += `<div class="cfs-cyc cyc-tl">${node(gi[0])}</div>`;
                            out += `<div class="cfs-cyc-ar cyc-r">${arrowRight}</div>`;
                            out += `<div class="cfs-cyc cyc-tr">${node(gi[1])}</div>`;
                            out += `<div class="cfs-cyc-loop">${applyBold(String(r.loop || ''))}</div>`;
                            out += `<div class="cfs-cyc-ar cyc-d">${arrowDownSm}</div>`;
                            out += `<div class="cfs-cyc cyc-bl">${node(gi[3])}</div>`;
                            out += `<div class="cfs-cyc-ar cyc-l">${arrowLeft}</div>`;
                            out += `<div class="cfs-cyc cyc-br">${node(gi[2])}</div>`;
                            out += '</div>';
                        } else {
                            out += '<div class="cfs-group-grid">';
                            gi.forEach(n => { out += node(n); });
                            out += '</div>';
                            if (r.loop) out += `<div class="cfs-group-loop">${applyBold(String(r.loop))}</div>`;
                        }
                        out += '</div>';
                        prevType = 'group'; prevCount = 1;
                        return;
                    }
                    // default: a row of nodes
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
  const o = r.outputs;
  const queries = [["FlashAttention","flashattention"], ["", "attention"], ["", "softmax"]];
  const seen = {};
  const out = [];
  for(const [title,q] of queries){
    try{
      const res = await fetch("/api.php?q=" + encodeURIComponent(q) + "&_=" + Date.now());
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
    const res = await fetch("/edge/flashattention", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(body)});
    if(!res.ok) throw new Error("HTTP "+res.status);
    const r = await res.json();
    if(r.error) throw new Error(r.error);
    drawRoofline(r); drawBudget(r); showMetrics(r);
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

<section class="card guide" id="guide">
    <h2>What the simulator calculates</h2>
    <p>In a Transformer, <b>attention</b> lets every token look at every other token. Doing it the standard way means writing a huge table of scores to the GPU's main memory (<b>HBM</b>) and reading it back. <b>FlashAttention</b> works through small tiles held in fast on-chip memory (<b>SRAM</b>), so that table is never written out.</p>
    <h3>1. Arithmetic (the same for both methods)</h3>
    $$F=4\,b\,h\,S^2\,d\,c$$
    <p>\(b\) is the batch size, \(h\) the number of heads, \(S\) the sequence length and \(d\) the head dimension. \(c\) is \(0.5\) with causal masking (each token looks only backwards) and \(1\) without.</p>
    <h3>2. Data moved to and from main memory</h3>
    $$D_{\mathrm{FA}}=4\,b\,h\,S\,d\,e \qquad D_{\mathrm{std}}=D_{\mathrm{FA}}+2\,b\,h\,S^2\,e\,c$$
    <p>\(e\) is the bytes per number. So standard attention moves this many times more data:</p>
    $$\frac{D_{\mathrm{std}}}{D_{\mathrm{FA}}}=1+\frac{S\,c}{2\,d}$$
    <h3>3. Time</h3>
    $$t=\max\left(\frac{F}{P},\ \frac{D}{W}\right)$$
    <p>\(P\) is the peak arithmetic rate and \(W\) the memory bandwidth. Whichever takes longer sets the speed. This is called the <b>roofline</b> model.</p>

    <h2>Worked example: the page's starting settings</h2>
    <p>Batch 8, 32 heads, 8,192 tokens, head dimension 128, 2-byte numbers, causal masking, 3,350 GB/s of bandwidth and 1,000 trillion operations per second.</p>
    <ol>
      <li>Arithmetic: 4,398 billion operations, which takes at least 4.4 ms.</li>
      <li>Data: standard attention moves 36.5 GB and FlashAttention 2.1 GB, which is 17 times less.</li>
      <li>Standard time: moving the data takes 10.9 ms, longer than the arithmetic, so memory sets the speed.</li>
      <li>FlashAttention time: moving the data takes 0.64 ms, so the arithmetic sets the speed at 4.4 ms.</li>
      <li>Speed-up: \(10.9/4.4=2.48\) times.</li>
    </ol>

    <h2>17 times less data, but not 17 times faster</h2>
    <p>Once the arithmetic sets the speed, saving more data cannot help. With the starting settings, the speed-up peaks at about 3.3 times near 1,200 tokens, then settles lower as the sequence grows.</p>
    <div class="chart"><svg viewBox="0 0 640 350" role="img" aria-label="Speed-up rises with sequence length, peaks, then settles at a lower level."><line x1="58" x2="616" y1="298.0" y2="298.0" stroke="#333333"/><text x="50" y="302.0" text-anchor="end" font-size="11" fill="#a3a3a3">1&#215;</text><line x1="58" x2="616" y1="237.0" y2="237.0" stroke="#333333"/><text x="50" y="241.0" text-anchor="end" font-size="11" fill="#a3a3a3">2&#215;</text><line x1="58" x2="616" y1="176.0" y2="176.0" stroke="#333333"/><text x="50" y="180.0" text-anchor="end" font-size="11" fill="#a3a3a3">3&#215;</text><line x1="58" x2="616" y1="115.0" y2="115.0" stroke="#333333"/><text x="50" y="119.0" text-anchor="end" font-size="11" fill="#a3a3a3">4&#215;</text><line x1="58" x2="616" y1="54.0" y2="54.0" stroke="#333333"/><text x="50" y="58.0" text-anchor="end" font-size="11" fill="#a3a3a3">5&#215;</text><text x="58.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">512</text><text x="197.5" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">2K</text><text x="337.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">8K</text><text x="476.5" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">32K</text><text x="616.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">128K</text><polyline fill="none" stroke="#3987e5" stroke-width="2" points="58.0,237.0 62.6,234.0 67.4,230.9 71.9,227.9 76.6,224.8 81.2,221.1 86.0,217.5 90.6,213.8 95.2,209.5 99.8,205.3 104.5,201.0 109.1,196.7 113.7,191.9 118.5,187.0 123.1,181.5 127.8,176.0 132.4,170.5 137.0,164.4 141.7,157.7 146.4,157.7 151.0,160.1 155.6,162.6 160.3,165.0 164.9,167.5 169.6,169.9 174.2,171.7 178.9,174.2 183.6,176.0 188.2,177.8 192.9,179.7 197.5,180.9 202.2,182.7 206.8,184.5 211.5,185.8 216.1,187.0 220.7,188.8 225.4,190.0 230.0,191.2 234.7,192.5 239.3,193.1 244.0,194.3 248.7,195.5 253.3,196.1 257.9,197.4 262.6,198.0 267.2,199.2 271.9,199.8 276.6,200.4 281.2,201.0 285.9,202.2 290.5,202.8 295.2,203.5 299.8,204.1 304.4,204.7 309.1,205.3 313.8,205.3 318.4,205.9 323.1,206.5 327.7,207.1 332.3,207.7 337.0,207.7 341.6,208.3 346.3,208.9 350.9,208.9 355.6,209.5 360.2,209.5 364.9,210.2 369.6,210.2 374.2,210.8 378.9,210.8 383.5,211.4 388.1,211.4 392.8,211.4 397.5,212.0 402.1,212.0 406.8,212.6 411.4,212.6 416.0,212.6 420.7,212.6 425.3,213.2 430.0,213.2 434.7,213.2 439.3,213.8 443.9,213.8 448.6,213.8 453.3,213.8 457.9,213.8 462.5,214.4 467.2,214.4 471.8,214.4 476.5,214.4 481.2,214.4 485.8,214.4 490.5,215.0 495.1,215.0 499.7,215.0 504.4,215.0 509.1,215.0 513.7,215.0 518.3,215.0 523.0,215.0 527.6,215.6 532.3,215.6 537.0,215.6 541.6,215.6 546.2,215.6 550.9,215.6 555.6,215.6 560.2,215.6 564.8,215.6 569.5,215.6 574.1,215.6 578.8,215.6 583.4,216.3 588.1,216.3 592.8,216.3 597.4,216.3 602.1,216.3 606.7,216.3 611.4,216.3 616.0,216.3"/><line x1="58" x2="74" y1="18" y2="18" stroke="#3987e5" stroke-width="3"/><text x="79" y="22" font-size="12" fill="#a3a3a3">3,350 GB/s, bf16</text><polyline fill="none" stroke="#d95926" stroke-width="2" points="58.0,237.0 62.6,234.0 67.4,230.9 71.9,227.9 76.6,224.8 81.2,221.1 86.0,217.5 90.6,213.8 95.2,209.5 99.8,205.3 104.5,201.0 109.1,196.7 113.7,191.9 118.5,187.0 123.1,181.5 127.8,176.0 132.4,170.5 137.0,164.4 141.7,157.7 146.4,151.0 151.0,144.3 155.6,137.0 160.3,129.6 164.9,121.7 169.6,113.2 174.2,104.6 178.9,95.5 183.6,85.7 188.2,75.3 192.9,65.0 197.5,61.3 202.2,63.8 206.8,66.2 211.5,68.6 216.1,71.1 220.7,73.5 225.4,75.3 230.0,77.8 234.7,79.6 239.3,81.5 244.0,83.3 248.7,85.1 253.3,86.3 257.9,88.2 262.6,89.4 267.2,91.2 271.9,92.4 276.6,93.7 281.2,94.9 285.9,96.1 290.5,97.3 295.2,97.9 299.8,99.1 304.4,100.4 309.1,101.0 313.8,102.2 318.4,102.8 323.1,103.4 327.7,104.6 332.3,105.2 337.0,105.8 341.6,106.5 346.3,107.1 350.9,107.7 355.6,108.3 360.2,108.9 364.9,109.5 369.6,110.1 374.2,110.7 378.9,110.7 383.5,111.3 388.1,112.0 392.8,112.0 397.5,112.6 402.1,113.2 406.8,113.2 411.4,113.8 416.0,113.8 420.7,114.4 425.3,114.4 430.0,115.0 434.7,115.0 439.3,115.6 443.9,115.6 448.6,115.6 453.3,116.2 457.9,116.2 462.5,116.2 467.2,116.8 471.8,116.8 476.5,116.8 481.2,117.4 485.8,117.4 490.5,117.4 495.1,117.4 499.7,118.0 504.4,118.0 509.1,118.0 513.7,118.0 518.3,118.0 523.0,118.7 527.6,118.7 532.3,118.7 537.0,118.7 541.6,118.7 546.2,118.7 550.9,118.7 555.6,119.3 560.2,119.3 564.8,119.3 569.5,119.3 574.1,119.3 578.8,119.3 583.4,119.3 588.1,119.3 592.8,119.3 597.4,119.9 602.1,119.9 606.7,119.9 611.4,119.9 616.0,119.9"/><line x1="228" x2="244" y1="18" y2="18" stroke="#d95926" stroke-width="3"/><text x="249" y="22" font-size="12" fill="#a3a3a3">2,000 GB/s, bf16</text><polyline fill="none" stroke="#199e70" stroke-width="2" points="58.0,237.0 62.6,234.0 67.4,230.9 71.9,227.9 76.6,228.5 81.2,231.5 86.0,234.0 90.6,236.4 95.2,238.8 99.8,240.7 104.5,243.1 109.1,244.9 113.7,246.8 118.5,248.6 123.1,250.4 127.8,252.2 132.4,254.1 137.0,255.3 141.7,257.1 146.4,258.4 151.0,259.6 155.6,260.8 160.3,262.0 164.9,263.2 169.6,264.4 174.2,265.7 178.9,266.3 183.6,267.5 188.2,268.1 192.9,269.3 197.5,269.9 202.2,271.2 206.8,271.8 211.5,272.4 216.1,273.0 220.7,273.6 225.4,274.2 230.0,274.8 234.7,275.4 239.3,276.0 244.0,276.6 248.7,277.3 253.3,277.9 257.9,277.9 262.6,278.5 267.2,279.1 271.9,279.1 276.6,279.7 281.2,280.3 285.9,280.3 290.5,280.9 295.2,280.9 299.8,281.5 304.4,281.5 309.1,282.1 313.8,282.1 318.4,282.8 323.1,282.8 327.7,282.8 332.3,283.4 337.0,283.4 341.6,283.4 346.3,284.0 350.9,284.0 355.6,284.0 360.2,284.6 364.9,284.6 369.6,284.6 374.2,284.6 378.9,285.2 383.5,285.2 388.1,285.2 392.8,285.2 397.5,285.2 402.1,285.8 406.8,285.8 411.4,285.8 416.0,285.8 420.7,285.8 425.3,285.8 430.0,286.4 434.7,286.4 439.3,286.4 443.9,286.4 448.6,286.4 453.3,286.4 457.9,286.4 462.5,286.4 467.2,286.4 471.8,286.4 476.5,287.0 481.2,287.0 485.8,287.0 490.5,287.0 495.1,287.0 499.7,287.0 504.4,287.0 509.1,287.0 513.7,287.0 518.3,287.0 523.0,287.0 527.6,287.0 532.3,287.0 537.0,287.0 541.6,287.0 546.2,287.0 550.9,287.6 555.6,287.6 560.2,287.6 564.8,287.6 569.5,287.6 574.1,287.6 578.8,287.6 583.4,287.6 588.1,287.6 592.8,287.6 597.4,287.6 602.1,287.6 606.7,287.6 611.4,287.6 616.0,287.6"/><line x1="398" x2="414" y1="18" y2="18" stroke="#199e70" stroke-width="3"/><text x="419" y="22" font-size="12" fill="#a3a3a3">3,350 GB/s, fp8</text><circle cx="337.0" cy="207.7" r="4" fill="#3987e5"><title>Starting settings: 2.48 times</title></circle><text x="337.0" y="342" text-anchor="middle" font-size="12" fill="#a3a3a3">Sequence length in tokens (each step doubles)</text><text transform="translate(16 176.0) rotate(-90)" text-anchor="middle" font-size="12" fill="#a3a3a3">Speed-up over standard attention</text></svg></div>
    <details><summary>Show the chart values</summary><div class="tbl"><table><thead><tr><th>Tokens</th><th>3,350 GB/s, bf16</th><th>2,000 GB/s, bf16</th><th>3,350 GB/s, fp8</th></tr></thead><tbody><tr><td>512</td><td>2.00&times;</td><td>2.00&times;</td><td>2.00&times;</td></tr><tr><td>1,024</td><td>3.00&times;</td><td>3.00&times;</td><td>1.75&times;</td></tr><tr><td>2,048</td><td>2.92&times;</td><td>4.88&times;</td><td>1.46&times;</td></tr><tr><td>8,192</td><td>2.48&times;</td><td>4.15&times;</td><td>1.24&times;</td></tr><tr><td>32,768</td><td>2.37&times;</td><td>3.97&times;</td><td>1.18&times;</td></tr><tr><td>131,072</td><td>2.34&times;</td><td>3.92&times;</td><td>1.17&times;</td></tr></tbody></table></div></details>

    <h2>The four presets compared</h2>
    <div class="tbl"><table>
      <thead><tr><th>Preset</th><th>Less data</th><th>Standard time</th><th>FlashAttention time</th><th>Speed-up</th><th>FlashAttention limit</th></tr></thead>
      <tbody>
<tr><td>Long context, 32k</td><td>65&times;</td><td>166.7 ms</td><td>70.4 ms</td><td>2.37&times;</td><td>Compute</td></tr>
<tr><td>Short sequence, 512</td><td>2&times;</td><td>0.080 ms</td><td>0.040 ms</td><td>2.00&times;</td><td>Memory</td></tr>
<tr><td>FP8, 32k</td><td>65&times;</td><td>83.3 ms</td><td>70.4 ms</td><td>1.18&times;</td><td>Compute</td></tr>
<tr><td>SRAM overflow</td><td>17&times;</td><td>348.7 ms</td><td>281.5 ms</td><td>1.24&times;</td><td>Compute</td></tr>
      </tbody>
    </table></div>

    <h2>What changes the answer</h2>
    <ul>
      <li><b>Longer sequence</b> (32,768 tokens): data saving rises to 65 times, while the speed-up is 2.37 times.</li>
      <li><b>Causal masking off:</b> data saving rises to 33 times and the speed-up becomes 2.40 times.</li>
      <li><b>Smaller head dimension</b> (64): data saving rises to 33 times and the speed-up becomes 4.81 times.</li>
      <li><b>1-byte numbers</b> (fp8): standard attention has half as much to move, so the speed-up drops to 1.24 times.</li>
      <li><b>Less memory bandwidth</b> (2,000 GB/s): the speed-up grows to 4.15 times, because standard attention suffers more.</li>
      <li><b>Twice the arithmetic rate:</b> FlashAttention time falls to 2.2 ms and the speed-up becomes 4.96 times.</li>
    </ul>

    <h2>Limits of this model</h2>
    <ul>
      <li>It is a roofline estimate. Real kernels also pay for scheduling, caching and the softmax itself, so measured speed-ups differ.</li>
      <li>The tile size is checked against the on-chip memory, but a smaller tile does not change the calculated time.</li>
      <li>The smallest tile the simulator uses is 16 tokens, even if the memory budget is too small for it.</li>
      <li>The fp8 setting shrinks the data but does not raise the arithmetic rate, which real hardware may do.</li>
    </ul>

    <h2>Questions</h2>
    <details><summary>Does FlashAttention change the model's answers?</summary><p>No. It computes exact attention, only in a different order. Tiny rounding differences can occur.</p></details>
    <details><summary>Why is standard attention slow if the arithmetic is the same?</summary><p>The processor waits while the score table travels to main memory and back.</p></details>
    <details><summary>What does online softmax mean?</summary><p>The softmax step is updated tile by tile, so the whole row of scores is never needed at once.</p></details>
    <p>Related simulators: <a href="/kvcache">KV-cache</a>, <a href="/hbm">HBM bandwidth</a> and <a href="/quantization">quantization</a>.</p>
    <p class="byline">Published by Chip Foundry Services LLC. Figures are this simulator's own outputs on 23 December 2026. Found an error? <a href="/contact/">Contact us</a>.</p>
    <h2>About the Author</h2>
    <p><b>Kun Liu</b>, Chief Executive Officer, Chip Foundry Services LLC. He earned a four-year bachelor's degree in Automation from Harbin University of Science and Technology and has worked in the semiconductor industry for more than 22 years, from 2004 to 2026.</p>
    <p>Kun Liu writes and oversees the technical content on this site, drawing on more than two decades of hands-on work in the semiconductor industry.</p>
  </section>
<script>document.addEventListener("DOMContentLoaded",function(){if(window.renderMathInElement)for(const el of document.querySelectorAll("#guide, .lede, .vizcap"))renderMathInElement(el,{delimiters:[{left:"$$",right:"$$",display:true},{left:"\\(",right:"\\)",display:false}],throwOnError:false});});</script>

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
