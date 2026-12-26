<?php
// Network-on-chip (NoC) latency & throughput simulator — customer-facing page.
// Heavy lifting runs on the Chip Foundry Services compute pool: this page POSTs
// the mesh radix, topology (mesh vs torus), injection rate, packet size, link
// width, router frequency, router pipeline depth, link cycles, virtual channels,
// buffer depth and latency budget to /edge/noc (same-origin). NGINX routes it to
// the compute node, which computes the average hop count, zero-load and queued
// latency, the per-node saturation injection rate set by the network bisection,
// bisection and aggregate bandwidth, and the routing efficiency — sweeping
// offered load to expose the latency "hockey stick" and mesh radix to expose the
// 1/k throughput fall-off. Results are annotated with explanatory text pulled
// live from the CFS knowledge base.
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<title>Network-on-Chip (NoC) Simulator — Mesh/Torus Hop Latency, Bisection Bandwidth, Saturation Throughput &amp; Queueing | Chip Foundry Services</title>
<link rel="canonical" href="https://www.chipfoundryservices.com/noc">
<meta name="description" content="Run an on-chip network (NoC) latency &amp; throughput simulation in your browser — computed on a Chip Foundry Services server. Compute the average hop count for uniform traffic on a k×k mesh or torus, the zero-load latency H·(router + link) + serialization, and the queueing latency that diverges as offered load approaches saturation. See how the network bisection caps the per-node saturation injection rate as ~1/k, how a torus doubles the bisection (and throughput) at the cost of longer wraparound links, and how virtual channels and buffering recover a fraction of the ideal bisection limit. Reduced-order educational model of the interconnect fabric behind many-core CPUs, GPUs and AI accelerators.">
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
        .kb-body .cfs-group-loop {
            text-align: center;
            font-size: 13.5px;
            color: #c3bdf0;
            margin-top: 14px;
        }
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
  <h1>Network-on-Chip (NoC) Latency &amp; Throughput Simulator</h1>
  <p class="lede">
    Model <b>whether the on-chip network keeps up</b> with the cores it connects &mdash; then run it: the simulation
    executes on a Chip Foundry Services server. Cores, caches and memory controllers talk over a
    packet-switched fabric, usually a \(k\times k\) <b>mesh</b> or <b>torus</b> of routers. A packet crossing
    \(H\) hops pays, per hop, a router pipeline plus a link traversal; its tail then serializes one flit per
    cycle &mdash; <b>zero-load latency</b> \(T_0 = H\,(t_r+t_w)+L\). As offered load rises,
    contention adds <b>queueing delay</b> \(\approx T_0/(1-\rho)\), the classic latency hockey
    stick that shoots up near saturation. <b>Throughput</b> under uniform traffic is bottlenecked at the network
    <b>bisection</b>: a mesh cuts into \(2k\) channels, so the per-node saturation injection rate falls like
    \(\sim 1/k\) &mdash; bigger fabrics saturate at lower per-node bandwidth. A <b>torus</b> wraps around,
    doubling the bisection (and roughly the throughput) at the cost of longer links, while <b>virtual channels</b> and
    buffering recover a fraction of the ideal limit that head-of-line blocking would waste. Reduced-order educational
    model. See also the <a href="/clocktree">clock-tree</a>, <a href="/placeroute">place-and-route</a>,
    <a href="/pdn">power-delivery network</a>, <a href="/electromigration">electromigration</a>,
    <a href="/interconnect">interconnect RC</a>, <a href="/serdes">SerDes link</a>,
    <a href="/chiplet">chiplet / CoWoS</a>, <a href="/hbm">HBM bandwidth</a> and
    <a href="/systolic">systolic array</a> simulators and the <a href="/edge/">compute-pool status</a>.
  </p>

  <div class="grid">
    <!-- ============ controls ============ -->
    <form class="card" id="form" onsubmit="return false;">
      <div class="presets">
        <span class="preset" data-p="edge">Edge SoC</span>
        <span class="preset" data-p="cpu">Many-core CPU</span>
        <span class="preset" data-p="torus">Torus &middot; AI accelerator</span>
      </div>

      <label>Mesh radix \((k\times k)\) <span class="val" id="v_k">8&times;8</span></label>
      <input type="range" id="mesh_radix_k" min="2" max="32" step="1" value="8">

      <label>Topology <span class="val" id="v_topo">mesh</span></label>
      <input type="range" id="torus_enable" min="0" max="1" step="1" value="0">

      <label>Injection rate <span class="val" id="v_inj">0.15 fl/cyc</span></label>
      <input type="range" id="injection_rate" min="0.01" max="1" step="0.01" value="0.15">

      <label>Packet size <span class="val" id="v_pkt">5 flits</span></label>
      <input type="range" id="packet_size_flits" min="1" max="64" step="1" value="5">

      <label>Link width (flit) <span class="val" id="v_link">128 b</span></label>
      <input type="range" id="link_width_bits" min="32" max="512" step="32" value="128">

      <label>Router frequency <span class="val" id="v_freq">1500 MHz</span></label>
      <input type="range" id="router_freq_mhz" min="200" max="3000" step="50" value="1500">

      <label>Router pipeline <span class="val" id="v_stages">3 cyc/hop</span></label>
      <input type="range" id="router_stages" min="1" max="6" step="1" value="3">

      <label>Link traversal <span class="val" id="v_lc">1 cyc/hop</span></label>
      <input type="range" id="link_cycles" min="1" max="4" step="1" value="1">

      <label>Virtual channels <span class="val" id="v_vc">4</span></label>
      <input type="range" id="virtual_channels" min="1" max="16" step="1" value="4">

      <label>Buffer depth <span class="val" id="v_buf">8 flits</span></label>
      <input type="range" id="buffer_depth_flits" min="1" max="32" step="1" value="8">

      <label>Latency budget <span class="val" id="v_bud">100 ns</span></label>
      <input type="range" id="latency_budget_ns" min="10" max="500" step="10" value="100">

      <button class="run" id="run">Run simulation</button>
    </form>

    <!-- ============ results ============ -->
    <div class="card">
      <div class="viz" id="viz1"><svg viewBox="0 0 600 360" id="svg1"></svg></div>
      <div class="vizcap">Average packet <b>latency</b> vs <b>offered load</b> (flits/node/cycle) &mdash; the classic hockey stick. Zero-load latency is flat; as load nears the <b>saturation</b> injection rate (dashed amber) queueing delay diverges. It crosses the dashed red <b>budget</b> line where the network is too slow; the marker (&#9679;) is your operating point</div>
      <div class="viz" id="viz2"><svg viewBox="0 0 600 240" id="svg2"></svg></div>
      <div class="vizcap">Left: <b>saturation injection rate</b> vs <b>mesh radix</b> &mdash; the bisection caps per-node throughput at \(\sim 1/k\), so larger fabrics saturate lower (marker &#9679; = your \(k\)). Right: the <b>latency budget</b> &mdash; zero-load and average latency as a share of the budget, and offered load as a share of saturation (100&nbsp;% = at the edge)</div>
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
    <pre>curl -X POST https://www.chipfoundryservices.com/edge/noc \
  -H "Content-Type: application/json" \
  -d '{"mesh_radix_k":8,"torus_enable":0,"injection_rate":0.15,"packet_size_flits":5,
       "link_width_bits":128,"router_freq_mhz":1500,"router_stages":3,"link_cycles":1,
       "virtual_channels":4,"buffer_depth_flits":8,"latency_budget_ns":100}'</pre>
    Returns JSON with <code>outputs</code> (num_nodes, avg_hops, diameter_hops, zero_load_latency_ns, avg_latency_ns,
    serialization_latency_ns, hop_latency_ns, queueing_latency_ns, load_percent, saturation_injection_rate,
    accepted_injection_rate, routing_efficiency_percent, flit_bytes, link_bandwidth_gbps, bisection_channels,
    bisection_bandwidth_gbps, injected_bw_per_node_gbps, aggregate_throughput_gbps, meets_budget,
    latency_headroom_percent, dominant_component, topology, verdict), the full <code>profile</code> (48-point
    <code>latency_vs_load</code> sweep <code>[injection_rate, avg_latency_ns]</code> and 48-point
    <code>sat_vs_radix</code> sweep <code>[mesh_radix_k, saturation_injection_rate]</code>), the serving
    <code>node</code>, and <code>compute_ms</code>. Endpoint aliases <code>/edge/networkonchip</code>,
    <code>/edge/interconnectfabric</code>, <code>/edge/meshnetwork</code>, <code>/edge/torus</code>,
    <code>/edge/routerlatency</code>, <code>/edge/bisection</code>.
  </div>
</div>

<style>.svgm{white-space:nowrap;line-height:1.3}.svgm .katex{font-size:1em}</style>
<script>
function svgMath(x,y,tex,anchor,color,size){
  const w=280, x0 = anchor==="end" ? x-w : anchor==="middle" ? x-w/2 : x;
  const al = anchor==="end" ? "right" : anchor==="middle" ? "center" : "left";
  return `<foreignObject x="${x0.toFixed(1)}" y="${(y-size*1.15).toFixed(1)}" width="${w}" height="${(size*1.8).toFixed(1)}" style="overflow:visible"><div xmlns="http://www.w3.org/1999/xhtml" class="svgm" style="text-align:${al};color:${color};font-size:${size}px"><span data-tex="${tex}"></span></div></foreignObject>`;
}
function typeset(root){
  if(!window.katex || !window.renderMathInElement){ window.addEventListener("load",()=>typeset(root),{once:true}); return; }
  root.querySelectorAll("[data-tex]").forEach(e=>katex.render(e.dataset.tex,e,{output:"html",throwOnError:false}));
  renderMathInElement(root,{delimiters:[{left:"\\(",right:"\\)",display:false}],throwOnError:false});
}
const texify = s => String(s).replace(/L·di\/dt|I·R|di\/dt/g, m => m==="I·R" ? "\\(I\\cdot R\\)" : m==="di/dt" ? "\\(di/dt\\)" : "\\(L\\,di/dt\\)");
document.addEventListener("DOMContentLoaded",()=>document.querySelectorAll(".lede,.vizcap,#form").forEach(typeset));
</script>
<script>
const $ = id => document.getElementById(id);
const fields = ["mesh_radix_k","torus_enable","injection_rate","packet_size_flits","link_width_bits","router_freq_mhz","router_stages","link_cycles","virtual_channels","buffer_depth_flits","latency_budget_ns"];
const labels = {mesh_radix_k:"v_k", torus_enable:"v_topo", injection_rate:"v_inj", packet_size_flits:"v_pkt", link_width_bits:"v_link", router_freq_mhz:"v_freq", router_stages:"v_stages", link_cycles:"v_lc", virtual_channels:"v_vc", buffer_depth_flits:"v_buf", latency_budget_ns:"v_bud"};

function syncLabels(){
  for(const f of fields){
    let v = parseFloat($(f).value), out;
    if(f==="mesh_radix_k")          out = v.toFixed(0) + "&times;" + v.toFixed(0) + " (" + (v*v).toFixed(0) + ")";
    else if(f==="torus_enable")     out = v>=0.5 ? "torus" : "mesh";
    else if(f==="injection_rate")   out = v.toFixed(2) + " fl/cyc";
    else if(f==="packet_size_flits")out = v.toFixed(0) + " flits";
    else if(f==="link_width_bits")  out = v.toFixed(0) + " b";
    else if(f==="router_freq_mhz")  out = v.toFixed(0) + " MHz";
    else if(f==="router_stages")    out = v.toFixed(0) + " cyc/hop";
    else if(f==="link_cycles")      out = v.toFixed(0) + " cyc/hop";
    else if(f==="virtual_channels") out = v.toFixed(0);
    else if(f==="buffer_depth_flits")out = v.toFixed(0) + " flits";
    else if(f==="latency_budget_ns")out = v.toFixed(0) + " ns";
    else out = v;
    $(labels[f]).innerHTML = out;
  }
}
fields.forEach(f => $(f).addEventListener("input", syncLabels));
syncLabels();

const presets = {
  // k, torus, inj, pkt, link, freq, stages, link_cyc, vc, buf, budget
  edge:  {mesh_radix_k:4,  torus_enable:0, injection_rate:0.20, packet_size_flits:4,  link_width_bits:128, router_freq_mhz:1000, router_stages:2, link_cycles:1, virtual_channels:2,  buffer_depth_flits:4,  latency_budget_ns:80},
  cpu:   {mesh_radix_k:8,  torus_enable:0, injection_rate:0.15, packet_size_flits:5,  link_width_bits:128, router_freq_mhz:1500, router_stages:3, link_cycles:1, virtual_channels:4,  buffer_depth_flits:8,  latency_budget_ns:100},
  torus: {mesh_radix_k:16, torus_enable:1, injection_rate:0.10, packet_size_flits:8,  link_width_bits:256, router_freq_mhz:2000, router_stages:3, link_cycles:1, virtual_channels:8,  buffer_depth_flits:16, latency_budget_ns:150},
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

// ================= NoC drawing block =================

// ---- viz 1: average latency (ns) vs offered load (flits/node/cycle) ----
function drawLatency(r){
  const o = r.outputs, p = r.profile, inp = r.inputs;
  const lv = p.latency_vs_load;                       // [[injection_rate, avg_latency_ns], ...]
  const budget = o.__budget_ns = inp.latency_budget_ns;
  const VW=600, VH=360, padL=54, padR=150, padT=20, padB=46;
  const xmin = lv[0][0], xmax = lv[lv.length-1][0];
  let ymax = Math.max(budget, o.avg_latency_ns, o.zero_load_latency_ns);
  lv.forEach(d => { ymax = Math.max(ymax, Math.min(d[1], budget*3)); });  // clip the asymptote for a readable scale
  ymax *= 1.1;
  const X = v => padL + (v-xmin)/(xmax-xmin) * (VW-padL-padR);
  const Y = v => padT + (1 - Math.min(Math.max(v,0),ymax)/ymax) * (VH-padT-padB);
  const parts = [];
  // vertical gridlines every 0.1 fl/cyc
  for(let g=Math.ceil(xmin/0.1)*0.1; g<=xmax+1e-9; g+=0.1){
    const xx = X(g);
    parts.push(`<line x1="${xx.toFixed(1)}" y1="${padT}" x2="${xx.toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${xx.toFixed(1)}" y="${(VH-padB+13).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="middle">${g.toFixed(1)}</text>`);
  }
  // horizontal gridlines
  for(let i=0;i<=4;i++){
    const gv = ymax*i/4, yy = Y(gv);
    parts.push(`<line x1="${padL}" y1="${yy.toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${yy.toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${(padL-6).toFixed(1)}" y="${(yy+3).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="end">${gv.toFixed(0)}</text>`);
  }
  // axes
  parts.push(`<line x1="${padL}" y1="${padT}" x2="${padL}" y2="${(VH-padB).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${padL}" y1="${(VH-padB).toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  // budget line (dashed red)
  parts.push(`<line x1="${padL}" y1="${Y(budget).toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${Y(budget).toFixed(1)}" stroke="#c0392b" stroke-width="1.4" stroke-dasharray="5 3"/>`);
  parts.push(`<text x="${(padL+4).toFixed(1)}" y="${(Y(budget)-4).toFixed(1)}" fill="#c0392b" font-size="9">budget ${fmt(budget,0)} ns</text>`);
  // saturation vertical (dashed amber)
  const sat = o.saturation_injection_rate;
  if(sat>=xmin && sat<=xmax){
    parts.push(`<line x1="${X(sat).toFixed(1)}" y1="${padT}" x2="${X(sat).toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="#9a6b00" stroke-width="1.2" stroke-dasharray="3 3"/>`);
    parts.push(`<text x="${(X(sat)-3).toFixed(1)}" y="${(padT+10).toFixed(1)}" fill="#9a6b00" font-size="8.5" text-anchor="end">sat ${fmt(sat,2)}</text>`);
  }
  // latency curve (green), clipped to ymax
  { let d=""; lv.forEach((pt,i)=>{ d += (i?"L":"M") + X(pt[0]).toFixed(1) + " " + Y(pt[1]).toFixed(1) + " "; });
    parts.push(`<path d="${d}" fill="none" stroke="#07C160" stroke-width="2.8"/>`); }
  // operating point at current injection rate
  const iop = Math.min(Math.max(inp.injection_rate, xmin), xmax);
  const fail = !o.meets_budget;
  const opColor = fail ? "#c0392b" : "#16181d";
  const satd = o.load_percent >= 100;                 // past saturation there is no steady latency
  const yop = satd ? padT + 12 : Y(o.avg_latency_ns);
  parts.push(`<line x1="${X(iop).toFixed(1)}" y1="${padT}" x2="${X(iop).toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="${opColor}" stroke-width="1" stroke-dasharray="3 3"/>`);
  parts.push(`<circle cx="${X(iop).toFixed(1)}" cy="${yop.toFixed(1)}" r="5" fill="${opColor}"/>`);
  parts.push(`<text x="${(X(iop)+8).toFixed(1)}" y="${(yop-6).toFixed(1)}" fill="${opColor}" font-size="10" font-weight="700">${satd ? "saturated" : fmt(o.avg_latency_ns,1)+" ns"} @ ${fmt(inp.injection_rate,2)}</text>`);
  // legend
  const lx = VW-padR+12; let ly = padT+8;
  const line = (color,dash,txt,wd) => { parts.push(`<line x1="${lx}" y1="${ly}" x2="${lx+20}" y2="${ly}" stroke="${color}" stroke-width="${wd||2.4}" ${dash?'stroke-dasharray="4 3"':''}/>`); parts.push(`<text x="${lx+26}" y="${ly+3}" fill="#6b7280" font-size="10">${txt}</text>`); ly+=17; };
  line("#07C160", false, "latency", 2.8);
  line("#c0392b", true, "budget");
  line("#9a6b00", true, "saturation");
  ly += 6;
  const kv = (k,v,col) => { parts.push(`<text x="${lx}" y="${ly+3}" fill="#6b7280" font-size="10">${k}</text>`); ly+=13; parts.push(`<text x="${lx}" y="${ly+3}" fill="${col||'#16181d'}" font-size="12" font-weight="700">${v}</text>`); ly+=20; };
  kv("avg latency", satd ? "saturated" : fmt(o.avg_latency_ns,1)+" ns", fail?"#c0392b":"#0a7a43");
  kv("load", fmt(o.load_percent,0)+"%", fail?"#c0392b":"#0a7a43");
  kv("meets budget", o.meets_budget?"yes":"no", fail?"#c0392b":"#0a7a43");
  // axis labels
  parts.push(`<text x="${((padL+VW-padR)/2).toFixed(1)}" y="${(VH-4).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle">offered load (flits/node/cycle)</text>`);
  parts.push(`<text x="14" y="${((padT+VH-padB)/2).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle" transform="rotate(-90 14 ${((padT+VH-padB)/2).toFixed(1)})">average latency (ns)</text>`);
  $("viz1").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg1">'+parts.join("")+'</svg>';
}

// ---- horizontal budget bars: value as a share of its limit (100% = edge) ----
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
      parts.push(`<text x="${(box.x0+box.w).toFixed(1)}" y="${(y+bh*0.5-2).toFixed(1)}" fill="${it.color}" font-size="11" font-weight="700" text-anchor="end">${it.txt || fmt(it.v,0)+" %"}</text>`);
    });
  };
}

// ---- viz 2: saturation vs radix + latency budget bars ----
function drawSatBudget(r){
  const o = r.outputs, p = r.profile, inp = r.inputs;
  const sv = p.sat_vs_radix;                          // [[mesh_radix_k, saturation_injection_rate], ...]
  const VW=600, VH=240, parts = [];
  const gap=48, w=(VW-gap*3)/2, h=150, y0=34;
  // ---- left panel: saturation vs radix ----
  const bx = {x0:gap, y0:y0, w:w, h:h};
  const kmin = sv[0][0], kmax = sv[sv.length-1][0];
  let shi = o.saturation_injection_rate;
  sv.forEach(d => { shi = Math.max(shi, d[1]); });
  shi *= 1.15;
  const X = v => bx.x0 + ((v-kmin)/(kmax-kmin)) * bx.w;
  const Y = v => bx.y0 + (1 - Math.min(Math.max(v,0),shi)/shi) * bx.h;
  parts.push(`<text x="${(bx.x0+bx.w/2).toFixed(1)}" y="${(y0-4).toFixed(1)}" fill="#16181d" font-size="11" font-weight="600" text-anchor="middle">Saturation vs mesh radix</text>`);
  // vertical gridlines every 8
  for(let t=Math.ceil(kmin/8)*8; t<=kmax; t+=8){
    const xx = X(t);
    parts.push(`<line x1="${xx.toFixed(1)}" y1="${bx.y0}" x2="${xx.toFixed(1)}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${xx.toFixed(1)}" y="${(bx.y0+bx.h+11).toFixed(1)}" fill="#6b7280" font-size="8" text-anchor="middle">${t}</text>`);
  }
  // horizontal gridlines
  for(let i=0;i<=3;i++){
    const gv = shi*i/3, yy = Y(gv);
    parts.push(`<line x1="${bx.x0}" y1="${yy.toFixed(1)}" x2="${(bx.x0+bx.w).toFixed(1)}" y2="${yy.toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${(bx.x0-4).toFixed(1)}" y="${(yy+3).toFixed(1)}" fill="#6b7280" font-size="8" text-anchor="end">${fmtSig(gv)}</text>`);
  }
  parts.push(`<line x1="${bx.x0}" y1="${bx.y0}" x2="${bx.x0}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${bx.x0}" y1="${(bx.y0+bx.h).toFixed(1)}" x2="${(bx.x0+bx.w).toFixed(1)}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  // sat(radix) curve (green)
  { let d=""; sv.forEach((pt,i)=>{ d += (i?"L":"M") + X(pt[0]).toFixed(1) + " " + Y(pt[1]).toFixed(1) + " "; });
    parts.push(`<path d="${d}" fill="none" stroke="#07C160" stroke-width="2.4"/>`); }
  // operating point (radix, saturation)
  const kop = Math.min(Math.max(inp.mesh_radix_k, kmin), kmax);
  const c = o.meets_budget ? "#16181d" : "#c0392b";
  parts.push(`<line x1="${X(kop).toFixed(1)}" y1="${bx.y0}" x2="${X(kop).toFixed(1)}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="${c}" stroke-width="1" stroke-dasharray="3 3"/>`);
  parts.push(`<circle cx="${X(kop).toFixed(1)}" cy="${Y(o.saturation_injection_rate).toFixed(1)}" r="4.5" fill="${c}"/>`);
  parts.push(svgMath(bx.x0+bx.w/2, bx.y0+bx.h+24, "\\text{mesh radix }k\\ (\\text{saturation}\\sim 1/k)", "middle", "#6b7280", 10));
  // ---- right panel: latency budget bars ----
  const rx = gap*2+w;
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0-4).toFixed(1)}" fill="#16181d" font-size="11" font-weight="600" text-anchor="middle">Latency &amp; load budget</text>`);
  const bud = inp.latency_budget_ns;
  const zlPct  = bud>0 ? o.zero_load_latency_ns/bud*100 : 0;
  const avgPct = bud>0 ? o.avg_latency_ns/bud*100 : 0;
  const loadPct = o.load_percent;
  const zlColor  = zlPct<=100 ? "#3f78c4" : "#c0392b";
  const avgColor = avgPct<=100 ? "#0a7a43" : "#c0392b";
  const loadColor = loadPct<=100 ? "#0a7a43" : "#c0392b";
  budgetBars(parts, {x0:rx, y0:y0+6, w:w, h:h-6})([
    {k:"zero-load / budget", v:zlPct,   color:zlColor},
    {k:"avg latency / budget", v:avgPct, color:avgColor, txt: loadPct >= 100 ? "saturated" : null},
    {k:"offered / saturation", v:loadPct, color:loadColor},
  ]);
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0+h+24).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">share of the budget; load &gt; 100 % &rArr; saturated</text>`);
  $("viz2").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg2">'+parts.join("")+'</svg>';
  typeset($("viz2"));
}
// ================= end NoC block =================

function showMetrics(r){
  const o = r.outputs, inp = r.inputs;
  const rows = [
    ["Network size", fmt(o.num_nodes,0)+" nodes ("+fmt(inp.mesh_radix_k,0)+"&times;"+fmt(inp.mesh_radix_k,0)+" "+o.topology+")"],
    ["Average hops", fmt(o.avg_hops,2)],
    ["Network diameter", fmt(o.diameter_hops,0)+" hops"],
    ["Zero-load latency", fmt(o.zero_load_latency_ns,2)+" ns"],
    ["Average latency", o.load_percent >= 100 ? "saturated" : fmt(o.avg_latency_ns,2)+" ns"],
    ["&nbsp;&nbsp;hop latency", fmt(o.hop_latency_ns,2)+" ns"],
    ["&nbsp;&nbsp;serialization", fmt(o.serialization_latency_ns,2)+" ns"],
    ["&nbsp;&nbsp;queueing", o.load_percent >= 100 ? "grows without limit" : fmt(o.queueing_latency_ns,2)+" ns"],
    ["Offered load", fmt(o.load_percent,1)+" % of saturation"],
    ["Saturation injection", fmt(o.saturation_injection_rate,3)+" fl/node/cyc"],
    ["Accepted injection", fmt(o.accepted_injection_rate,3)+" fl/node/cyc"],
    ["Routing efficiency", fmt(o.routing_efficiency_percent,1)+" %"],
    ["Link bandwidth", fmt(o.link_bandwidth_gbps,0)+" Gbps ("+fmt(o.flit_bytes,0)+" B/flit)"],
    ["Bisection bandwidth", fmt(o.bisection_bandwidth_gbps,0)+" Gbps ("+fmt(o.bisection_channels,0)+" ch)"],
    ["Aggregate throughput", fmt(o.aggregate_throughput_gbps,0)+" Gbps"],
    ["Meets budget", o.meets_budget ? "yes" : "no &mdash; violation"],
    ["Dominant contributor", o.dominant_component],
  ];
  $("metrics").innerHTML = "<thead><tr><th>Metric</th><th style='text-align:right'>Value</th></tr></thead><tbody>"
    + rows.map(x=>`<tr><td>${x[0]}</td><td class="num">${x[1]}</td></tr>`).join("") + "</tbody>";

  const v = $("verdict");
  v.style.display = "block";
  v.textContent = "Result: " + o.verdict;
  if(/^Clean/.test(o.verdict)){ v.style.background="#e7f7ee"; v.style.color="#0a7a43"; }
  else if(/^Saturated/.test(o.verdict) || /^Latency violation/.test(o.verdict)){ v.style.background="#fdecea"; v.style.color="#c0392b"; }
  else { v.style.background="#fff6e6"; v.style.color="#9a6b00"; }

  $("nodeline").innerHTML = `Computed on <b>professional Chip Foundry Services</b> compute in ${fmt(r.compute_ms,0)} ms &middot; ${r.steps} sweep steps &middot; <span style="opacity:.8">${r.model==="noc_latency_throughput"?"Network-on-chip latency and throughput model":r.model}</span>`;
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
  const second = o.topology === "torus" ? "torus network" : "interconnect fabric";
  const queries = [["Network on chip","network on chip"], ["", second]];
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
    const res = await fetch("/edge/noc", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(body)});
    if(!res.ok) throw new Error("HTTP "+res.status);
    const r = await res.json();
    if(r.error) throw new Error(r.error);
    drawLatency(r); drawSatBudget(r); showMetrics(r);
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
<div style="max-width:1040px;margin:0 auto;padding:0 16px 24px">
<section class="card guide" id="guide">
    <h2>What the simulator calculates</h2>
    <p>The model treats the chip's network as a \(k\times k\) grid of routers carrying uniform random traffic: every node sends to every other node equally often.</p>
    <h3>1. Average hops</h3>
    $$H_{\mathrm{mesh}}=\frac{2\,(k^2-1)}{3k},\qquad H_{\mathrm{torus}}=\frac{k}{2}$$
    <p>A torus adds wrap-around links, which shortens the average path.</p>
    <h3>2. Latency with no traffic</h3>
    $$T_0=\frac{H\,(t_r+t_w)+L}{f}$$
    <p>\(t_r\) is the router pipeline and \(t_w\) the link traversal, both in cycles per hop. \(L\) is the packet length in flits, the fixed-size pieces a packet is cut into, and \(f\) is the clock frequency.</p>
    <h3>3. Saturation load</h3>
    $$\lambda_{\mathrm{sat}}=\min\!\left(1,\;\eta\,\frac{c}{k}\right),\qquad \eta=0.95\cdot\frac{V}{V+1}\cdot\frac{B}{B+2}$$
    <p>\(c\) is 4 for a mesh and 8 for a torus, \(V\) the number of virtual channels and \(B\) the buffer depth in flits. \(\lambda_{\mathrm{sat}}\) is the most traffic each node can inject, in flits per cycle.</p>
    <h3>4. Latency under load</h3>
    $$T=\frac{T_0}{1-\rho},\qquad \rho=\frac{\lambda}{\lambda_{\mathrm{sat}}}$$
    <p>\(\lambda\) is the offered load. Latency climbs steeply as \(\rho\) approaches 1.</p>
    <h3>5. Accepted throughput</h3>
    $$\Theta=k^2\cdot\min(\lambda,\lambda_{\mathrm{sat}})\cdot w\cdot f$$
    <p>\(w\) is the link width in bits.</p>

    <h2>Worked example: the page's starting network</h2>
    <p>8×8 mesh, load 0.15, 5-flit packets, 128-bit links at 1500 MHz, 3-cycle routers, 1-cycle links, 4 virtual channels, 8-flit buffers.</p>
    <ol>
      <li>Average hops: \(2\times63/24=5.25\).</li>
      <li>Latency with no traffic: \((5.25\times4+5)/1.5\ \mathrm{GHz}=17.33\) ns.</li>
      <li>Efficiency: \(0.95\times0.8\times0.8=0.608\), so \(\lambda_{\mathrm{sat}}=0.608\times4/8=0.304\).</li>
      <li>\(\rho=0.15/0.304=0.493\), giving \(17.33/(1-0.493)=34.2\) ns.</li>
      <li>Accepted throughput: \(64\times0.15\times192\ \mathrm{Gbps}=1{,}843\) Gbps.</li>
    </ol>

    <h2>The latency curve</h2>
    <p>Average latency against offered load, with the starting settings. Dashed lines mark each network's saturation load.</p>
    <div class="chart"><svg viewBox="0 0 640 345" role="img" aria-label="Latency stays low at light load and rises sharply near saturation. The torus saturates at twice the load of the mesh."><line x1="62" x2="610" y1="290.0" y2="290.0" stroke="#333333"/><text x="54" y="294.0" text-anchor="end" font-size="11" fill="#a3a3a3">0</text><line x1="62" x2="610" y1="205.3" y2="205.3" stroke="#333333"/><text x="54" y="209.3" text-anchor="end" font-size="11" fill="#a3a3a3">50</text><line x1="62" x2="610" y1="120.7" y2="120.7" stroke="#333333"/><text x="54" y="124.7" text-anchor="end" font-size="11" fill="#a3a3a3">100</text><line x1="62" x2="610" y1="36.0" y2="36.0" stroke="#333333"/><text x="54" y="40.0" text-anchor="end" font-size="11" fill="#a3a3a3">150</text><text x="62.0" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0</text><text x="146.3" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.1</text><text x="230.6" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.2</text><text x="314.9" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.3</text><text x="399.2" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.4</text><text x="483.5" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.5</text><text x="567.8" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.6</text><polyline fill="none" stroke="#3987e5" stroke-width="2" points="62.0,260.7 64.8,260.3 67.7,260.0 70.5,259.6 73.3,259.3 76.2,258.9 79.0,258.6 81.8,258.2 84.7,257.8 87.5,257.4 90.3,257.0 93.2,256.6 96.0,256.2 98.8,255.7 101.7,255.3 104.5,254.8 107.3,254.3 110.2,253.9 113.0,253.4 115.8,252.9 118.7,252.3 121.5,251.8 124.3,251.2 127.2,250.6 130.0,250.1 132.8,249.4 135.7,248.8 138.5,248.2 141.3,247.5 144.2,246.8 147.0,246.1 149.8,245.4 152.7,244.6 155.5,243.8 158.3,243.0 161.2,242.1 164.0,241.3 166.8,240.3 169.7,239.4 172.5,238.4 175.3,237.4 178.2,236.3 181.0,235.2 183.8,234.1 186.7,232.9 189.5,231.6 192.3,230.3 195.2,228.9 198.0,227.5 200.8,226.0 203.7,224.4 206.5,222.7 209.3,221.0 212.2,219.1 215.0,217.2 217.8,215.1 220.7,213.0 223.5,210.6 226.3,208.2 229.2,205.6 232.0,202.8 234.8,199.9 237.7,196.7 240.5,193.3 243.3,189.6 246.2,185.7 249.0,181.4 251.8,176.8 254.7,171.8 257.5,166.3 260.3,160.2 263.2,153.5 266.0,146.1 268.8,137.9 271.7,128.6 274.5,118.2 277.4,106.3 280.2,92.7 283.0,76.8 285.9,58.2 288.7,36.0"/><line x1="318.3" x2="318.3" y1="36" y2="290" stroke="#3987e5" stroke-dasharray="5 4"/><circle cx="188.5" cy="232.1" r="4" fill="#3987e5"><title>Load 0.15: 34.2 ns</title></circle><polyline fill="none" stroke="#d95926" stroke-width="2" points="62.0,266.3 67.8,266.0 73.6,265.7 79.4,265.5 85.2,265.2 91.0,264.9 96.9,264.6 102.7,264.3 108.5,263.9 114.3,263.6 120.1,263.3 125.9,262.9 131.7,262.6 137.5,262.2 143.3,261.8 149.1,261.4 154.9,261.0 160.8,260.6 166.6,260.2 172.4,259.8 178.2,259.3 184.0,258.9 189.8,258.4 195.6,257.9 201.4,257.4 207.2,256.9 213.0,256.4 218.9,255.8 224.7,255.3 230.5,254.7 236.3,254.1 242.1,253.5 247.9,252.8 253.7,252.1 259.5,251.4 265.3,250.7 271.1,250.0 276.9,249.2 282.8,248.4 288.6,247.5 294.4,246.6 300.2,245.7 306.0,244.8 311.8,243.8 317.6,242.7 323.4,241.6 329.2,240.5 335.0,239.3 340.8,238.0 346.7,236.7 352.5,235.3 358.3,233.8 364.1,232.3 369.9,230.6 375.7,228.9 381.5,227.1 387.3,225.1 393.1,223.0 398.9,220.8 404.8,218.5 410.6,215.9 416.4,213.2 422.2,210.3 428.0,207.1 433.8,203.7 439.6,200.0 445.4,195.9 451.2,191.5 457.0,186.6 462.8,181.3 468.7,175.3 474.5,168.6 480.3,161.2 486.1,152.7 491.9,143.1 497.7,132.0 503.5,119.0 509.3,103.8 515.1,85.6 520.9,63.5 526.7,36.0"/><line x1="574.6" x2="574.6" y1="36" y2="290" stroke="#d95926" stroke-dasharray="5 4"/><circle cx="188.5" cy="258.5" r="4" fill="#d95926"><title>Load 0.15: 18.6 ns</title></circle><line x1="62" x2="80" y1="16" y2="16" stroke="#3987e5" stroke-width="3"/><text x="86" y="20" font-size="12" fill="#a3a3a3">8&#215;8 mesh</text><line x1="172" x2="190" y1="16" y2="16" stroke="#d95926" stroke-width="3"/><text x="196" y="20" font-size="12" fill="#a3a3a3">8&#215;8 torus</text><text x="336.0" y="337" text-anchor="middle" font-size="12" fill="#a3a3a3">Offered load (flits per node per cycle)</text><text transform="translate(16 163.0) rotate(-90)" text-anchor="middle" font-size="12" fill="#a3a3a3">Average latency (ns)</text></svg></div>
    <details><summary>Show the chart values</summary><div class="tbl"><table><thead><tr><th>Offered load</th><th>Mesh (ns)</th><th>Torus (ns)</th></tr></thead><tbody><tr><td>0.05</td><td>20.8</td><td>15.2</td></tr><tr><td>0.1</td><td>25.8</td><td>16.8</td></tr><tr><td>0.15</td><td>34.2</td><td>18.6</td></tr><tr><td>0.2</td><td>50.7</td><td>20.9</td></tr><tr><td>0.25</td><td>97.6</td><td>23.8</td></tr><tr><td>0.3</td><td>1317.3</td><td>27.6</td></tr><tr><td>0.4</td><td>saturated</td><td>40.9</td></tr><tr><td>0.5</td><td>saturated</td><td>78.8</td></tr></tbody></table></div></details>

    <h2>The three presets compared</h2>
    <div class="tbl"><table>
      <thead><tr><th>Preset</th><th>Network</th><th>Load</th><th>Saturation</th><th>Latency</th><th>Gbps accepted</th></tr></thead>
      <tbody>
<tr><td>Edge SoC</td><td>4&times;4 mesh</td><td>0.2</td><td>0.422</td><td>21.9 ns</td><td>410</td></tr>
<tr><td>Many-core CPU</td><td>8&times;8 mesh</td><td>0.15</td><td>0.304</td><td>34.2 ns</td><td>1,843</td></tr>
<tr><td>Torus, AI accelerator</td><td>16&times;16 torus</td><td>0.1</td><td>0.375</td><td>27.3 ns</td><td>13,107</td></tr>
      </tbody>
    </table></div>

    <h2>Three things to try</h2>
    <ul>
      <li><b>Switch to a torus:</b> latency falls from 34.2 to 18.6 ns.</li>
      <li><b>Cut to one virtual channel:</b> latency rises to 82.3 ns.</li>
      <li><b>Grow the mesh to 16×16:</b> load reaches 99% of saturation and latency runs into microseconds.</li>
    </ul>

    <h2>Limits of this model</h2>
    <ul>
      <li>Only uniform random traffic is modeled. Real chips have hot spots, such as memory controllers.</li>
      <li>The \(1/(1-\rho)\) rule is a rough queueing estimate, not a cycle-accurate simulation.</li>
      <li>A torus gets no penalty here for its longer wrap-around links, so its advantage is optimistic.</li>
      <li>Above saturation there is no steady latency, so the page shows "saturated" instead of a number.</li>
      <li>Power and area are not calculated, so more channels and buffers look free.</li>
    </ul>

    <h2>Questions</h2>
    <details><summary>What is a flit?</summary><p>A flow control unit: the fixed-size piece of a packet that a link carries in one transfer.</p></details>
    <details><summary>What do virtual channels do?</summary><p>They let several packets share one physical link, so a blocked packet does not hold up the ones behind it.</p></details>
    <details><summary>Why do large meshes saturate sooner?</summary><p>Traffic grows with the number of nodes, but the links across the middle of the chip grow only with its side length.</p></details>
    <p>Related simulators: <a href="/interconnect">interconnect RC</a>, <a href="/chiplet">chiplet packaging</a> and <a href="/systolic">systolic array</a>.</p>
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
