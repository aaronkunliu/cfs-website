<?php
// Cache-hierarchy / Average Memory Access Time simulator — customer-facing page.
// Heavy lifting runs on the Chip Foundry Services compute pool: this page POSTs
// the working-set size, the L1/L2/L3 capacities and access latencies, the line
// size, the core clock, the reference locality, the accesses per kilo-instruction,
// the memory latency and bandwidth, the memory-level parallelism (MLP) and the
// core count to /edge/cache (same-origin), NGINX routes it to the compute node,
// the node computes the per-level hit rates from a Zipf coverage model, the
// telescoping Average Memory Access Time, the LLC MPKI, the MLP-aware
// stall CPI and slowdown, the miss-stream bandwidth demand versus the effective
// memory bandwidth, and the regime (L1-resident / cache-resident / bandwidth-bound
// / latency-bound / capacity-bound), and returns JSON, and we render it here.
// Results are annotated with explanatory text pulled live from the CFS knowledge base.
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<title>Cache Hierarchy &amp; AMAT Simulator | CFS</title>
<meta name="description" content="Calculate L1, L2, and L3 hit rates, average memory access time, LLC MPKI, stall CPI, memory bandwidth demand, and cache performance bottlenecks.">
<meta name="keywords" content="cache hierarchy simulator, AMAT calculator, average memory access time, L1 L2 L3 cache, LLC MPKI, memory bandwidth calculator, stall CPI">
<link rel="canonical" href="https://www.chipfoundryservices.com/cache">
<meta property="og:type" content="website"><meta property="og:site_name" content="Chip Foundry Services"><meta property="og:title" content="Cache Hierarchy &amp; AMAT Simulator"><meta property="og:description" content="Model L1/L2/L3 hit rates, AMAT, LLC MPKI, stall CPI, and bandwidth bottlenecks."><meta property="og:url" content="https://www.chipfoundryservices.com/cache"><meta property="og:image" content="https://www.chipfoundryservices.com/og-image.png">
<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="Cache Hierarchy &amp; AMAT Simulator"><meta name="twitter:description" content="Free online cache hierarchy and average memory access time simulator."><meta name="twitter:image" content="https://www.chipfoundryservices.com/og-image.png">
<script type="application/ld+json">{"@context":"https://schema.org","@type":"SoftwareApplication","name":"Cache Hierarchy and AMAT Simulator","url":"https://www.chipfoundryservices.com/cache","applicationCategory":"DeveloperApplication","operatingSystem":"Web browser","description":"Online cache hierarchy and average memory access time simulator.","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"publisher":{"@type":"Organization","name":"Chip Foundry Services LLC","url":"https://www.chipfoundryservices.com/"}}</script>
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
  <h1>Cache Hierarchy &amp; Average Memory Access Time Simulator</h1>
  <p class="lede">
    Model <b>how a memory hierarchy serves a working set &mdash; and what actually bounds the workload</b>
    &mdash; then run it: the simulation executes on the Chip Foundry Services compute pool. A working set of
    <code>W</code> bytes spans <code>W/line</code> cache lines; each level's cumulative hit rate follows a
    <b>Zipf coverage</b> law <code>H(cov) = cov<sup>1-locality</sup></code> where
    <code>cov = capacity / working&nbsp;set</code> &mdash; more capacity or higher <b>locality</b> lifts the
    curve toward 100&nbsp;%. The <b>telescoping Average Memory Access Time</b>
    <code>= t<sub>L1</sub> + (1-H<sub>1</sub>)&middot;t<sub>L2</sub> + (1-H<sub>2</sub>)&middot;t<sub>L3</sub> + (1-H<sub>3</sub>)&middot;t<sub>mem</sub></code>
    charges each level only for the accesses that miss above it. <b>LLC MPKI</b> =
    <code>(1-H<sub>3</sub>)&middot;API</code> sets the miss stream; the <b>MLP-aware stall CPI</b>
    <code>= API&middot;(Average Memory Access Time<sub>cyc</sub>-t<sub>L1</sub>)/MLP</code> shrinks as memory-level parallelism hides
    latency. The miss stream demands <code>clock&middot;API&middot;(1-H<sub>3</sub>)&middot;line</code> bytes/s per
    core; compared against the <b>effective memory bandwidth</b> it decides the <b>regime</b>. The node returns
    the per-level hit rates, the Average Memory Access Time in ns and cycles, the MPKI, the stall CPI and slowdown, the bandwidth
    demand and the operating <b>regime</b> (L1-resident / cache-resident / bandwidth-bound / latency-bound /
    capacity-bound). Reduced-order educational model. See also the
    <a href="/hbm">HBM bandwidth</a>, <a href="/kvcache">KV-cache</a>,
    <a href="/flashattention">FlashAttention</a>, <a href="/quantization">quantization</a>,
    <a href="/systolic">systolic array</a>, <a href="/parallelism">3D-parallelism</a>,
    <a href="/serdes">SerDes link-budget</a>, <a href="/chiplet">chiplet packaging</a>,
    <a href="/power">power &amp; thermal</a>, <a href="/transistor">transistor I-V</a>,
    <a href="/yield">die-yield</a> and <a href="/lithography">lithography</a> simulators and the
    <a href="/edge/">compute-pool status</a>.
  </p>

  <div class="grid">
    <!-- ============ controls ============ -->
    <form class="card" id="form" onsubmit="return false;">
      <div class="presets">
        <span class="preset" data-p="hbm_infer">AI inference (HBM)</span>
        <span class="preset" data-p="llc_res">LLC-resident HPC</span>
        <span class="preset" data-p="latbound">Latency-bound</span>
        <span class="preset" data-p="capbound">Capacity-bound</span>
      </div>

      <label>Working set <span class="val" id="v_ws">96 MB</span></label>
      <input type="range" id="working_set_mb" min="1" max="4096" step="1" value="96">

      <label>L1 cache <span class="val" id="v_l1">64 KB</span></label>
      <input type="range" id="l1_kb" min="16" max="512" step="16" value="64">

      <label>L2 cache <span class="val" id="v_l2">1024 KB</span></label>
      <input type="range" id="l2_kb" min="128" max="8192" step="128" value="1024">

      <label>L3 / LLC <span class="val" id="v_l3">32 MB</span></label>
      <input type="range" id="l3_mb" min="0" max="256" step="1" value="32">

      <label>Line size <span class="val" id="v_line">64 B</span></label>
      <input type="range" id="line_bytes" min="32" max="128" step="32" value="64">

      <label>L1 latency <span class="val" id="v_l1c">4 cyc</span></label>
      <input type="range" id="l1_cycles" min="1" max="12" step="1" value="4">

      <label>L2 latency <span class="val" id="v_l2c">14 cyc</span></label>
      <input type="range" id="l2_cycles" min="4" max="60" step="1" value="14">

      <label>L3 latency <span class="val" id="v_l3c">50 cyc</span></label>
      <input type="range" id="l3_cycles" min="10" max="200" step="5" value="50">

      <label>Memory latency <span class="val" id="v_mem">100 ns</span></label>
      <input type="range" id="mem_ns" min="20" max="500" step="5" value="100">

      <label>Core clock <span class="val" id="v_clk">3.0 GHz</span></label>
      <input type="range" id="clock_ghz" min="1" max="6" step="0.1" value="3">

      <label>Reference locality <span class="val" id="v_loc">0.85</span></label>
      <input type="range" id="locality" min="0.30" max="0.98" step="0.01" value="0.85">

      <label>Accesses / kilo-instr <span class="val" id="v_api">350</span></label>
      <input type="range" id="accesses_per_kinst" min="50" max="1000" step="10" value="350">

      <label>Memory bandwidth <span class="val" id="v_bw">3350 GB/s</span></label>
      <input type="range" id="mem_bw_gb_s" min="100" max="8000" step="50" value="3350">

      <label>Memory-level parallelism <span class="val" id="v_mlp">8</span></label>
      <input type="range" id="mlp" min="1" max="128" step="1" value="8">

      <label>Cores <span class="val" id="v_cores">8</span></label>
      <input type="range" id="num_cores" min="1" max="1024" step="1" value="8">

      <button class="run" id="run">Run simulation</button>
    </form>

    <!-- ============ results ============ -->
    <div class="card">
      <div class="viz" id="viz1"><svg viewBox="0 0 600 360" id="svg1"></svg></div>
      <div class="vizcap"><b>Average Memory Access Time broken down by level.</b> Each bar is a level contribution to the average memory access time (ns) &mdash; <code>t<sub>L1</sub></code>, <code>(1-H<sub>1</sub>)&middot;t<sub>L2</sub></code>, <code>(1-H<sub>2</sub>)&middot;t<sub>L3</sub></code> and the <b>memory</b> term <code>(1-H<sub>3</sub>)&middot;t<sub>mem</sub></code>. The tallest bar (dark outline) is where your latency actually goes; the key metrics at right show overall hit rate, LLC MPKI, stall CPI and the bottleneck</div>
      <div class="viz" id="viz2"><svg viewBox="0 0 600 240" id="svg2"></svg></div>
      <div class="vizcap">Left: <b>overall hit rate vs total cache capacity</b> &mdash; the hit curve climbs toward the dashed <b>100&nbsp;%</b> ceiling as capacity grows (&#9647; marks your hierarchy). Right: the <b>hit budget</b> &mdash; the L1 hit rate, the local hit rates at L2 and L3, and the <b>overall</b> hit rate that survives to feed the core</div>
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
    <pre>curl -X POST https://www.chipfoundryservices.com/edge/cache \
  -H "Content-Type: application/json" \
  -d '{"working_set_mb":96,"l1_kb":64,"l2_kb":1024,"l3_mb":32,"line_bytes":64,
       "l1_cycles":4,"l2_cycles":14,"l3_cycles":50,"mem_ns":100,"clock_ghz":3.0,
       "locality":0.85,"accesses_per_kinst":350,"mem_bw_gb_s":3350,"mlp":8,"num_cores":8}'</pre>
    Returns JSON with <code>outputs</code> (format, working_set_fits_in, l1_hit_percent,
    l2_local_hit_percent, l3_local_hit_percent, overall_hit_percent, miss_to_memory_percent,
    l1_coverage_percent, l2_coverage_percent, l3_coverage_percent, amat_ns, amat_cycles, amat_l1_ns,
    amat_l2_ns, amat_l3_ns, amat_mem_ns, l1_mpki, llc_mpki, stall_cpi, effective_cpi, slowdown_x,
    bw_demand_gb_s, bw_util_percent, eff_mem_bw_gb_s, mlp_needed_per_core, l3_enabled, verdict), the full
    <code>profile</code> (48-point <code>hitrate_vs_capacity</code>, <code>amat_vs_ws</code> and
    <code>amat_vs_locality</code> sweeps, plus <code>l3_mb</code>, <code>overall_hit_percent</code>,
    <code>amat_ns</code>, <code>l1_hit_percent</code>, <code>l2_local_hit_percent</code>,
    <code>l3_local_hit_percent</code>, <code>amat_l1_ns</code>, <code>amat_l2_ns</code>,
    <code>amat_l3_ns</code>, <code>amat_mem_ns</code>), the serving <code>node</code>, and
    <code>compute_ms</code>. Endpoint aliases <code>/edge/amat</code>, <code>/edge/cachehierarchy</code>,
    <code>/edge/memoryhierarchy</code>, <code>/edge/llc</code>, <code>/edge/missrate</code>,
    <code>/edge/mpki</code>.
  </div>
</div>

<script>
const $ = id => document.getElementById(id);
const fields = ["working_set_mb","l1_kb","l2_kb","l3_mb","line_bytes","l1_cycles","l2_cycles","l3_cycles","mem_ns","clock_ghz","locality","accesses_per_kinst","mem_bw_gb_s","mlp","num_cores"];
const labels = {working_set_mb:"v_ws", l1_kb:"v_l1", l2_kb:"v_l2", l3_mb:"v_l3", line_bytes:"v_line", l1_cycles:"v_l1c", l2_cycles:"v_l2c", l3_cycles:"v_l3c", mem_ns:"v_mem", clock_ghz:"v_clk", locality:"v_loc", accesses_per_kinst:"v_api", mem_bw_gb_s:"v_bw", mlp:"v_mlp", num_cores:"v_cores"};

function syncLabels(){
  for(const f of fields){
    let v = parseFloat($(f).value), out;
    if(f==="working_set_mb")            out = v>=1024 ? fmt(v/1024,1)+" GB" : fmt(v,0)+" MB";
    else if(f==="l1_kb")                out = fmt(v,0)+" KB";
    else if(f==="l2_kb")                out = fmt(v,0)+" KB";
    else if(f==="l3_mb")                out = v==0 ? "off (no L3)" : fmt(v,0)+" MB";
    else if(f==="line_bytes")           out = fmt(v,0)+" B";
    else if(f==="l1_cycles")            out = fmt(v,0)+" cyc";
    else if(f==="l2_cycles")            out = fmt(v,0)+" cyc";
    else if(f==="l3_cycles")            out = fmt(v,0)+" cyc";
    else if(f==="mem_ns")               out = fmt(v,0)+" ns";
    else if(f==="clock_ghz")            out = v.toFixed(1)+" GHz";
    else if(f==="locality")             out = v.toFixed(2);
    else if(f==="accesses_per_kinst")   out = fmt(v,0);
    else if(f==="mem_bw_gb_s")          out = fmt(v,0)+" GB/s";
    else if(f==="mlp")                  out = fmt(v,0);
    else if(f==="num_cores")            out = String(v) + (v==1 ? " core" : " cores");
    else out = v;
    $(labels[f]).innerHTML = out;
  }
}
fields.forEach(f => $(f).addEventListener("input", syncLabels));

const presets = {
  // working_set_mb, l1_kb, l2_kb, l3_mb, line_bytes, l1_cycles, l2_cycles, l3_cycles, mem_ns, clock_ghz, locality, accesses_per_kinst, mem_bw_gb_s, mlp, num_cores
  hbm_infer: {working_set_mb:4000, l1_kb:64, l2_kb:1024, l3_mb:96, line_bytes:64, l1_cycles:4, l2_cycles:14, l3_cycles:60, mem_ns:110, clock_ghz:2.0, locality:0.55, accesses_per_kinst:400, mem_bw_gb_s:3350, mlp:32, num_cores:128},
  llc_res:   {working_set_mb:8,    l1_kb:64, l2_kb:1024, l3_mb:64, line_bytes:64, l1_cycles:4, l2_cycles:14, l3_cycles:50, mem_ns:100, clock_ghz:3.0, locality:0.90, accesses_per_kinst:350, mem_bw_gb_s:3350, mlp:8,  num_cores:8},
  latbound:  {working_set_mb:200,  l1_kb:64, l2_kb:1024, l3_mb:32, line_bytes:64, l1_cycles:4, l2_cycles:14, l3_cycles:50, mem_ns:100, clock_ghz:3.0, locality:0.60, accesses_per_kinst:350, mem_bw_gb_s:3350, mlp:1,  num_cores:4},
  capbound:  {working_set_mb:3000, l1_kb:64, l2_kb:1024, l3_mb:16, line_bytes:64, l1_cycles:4, l2_cycles:14, l3_cycles:50, mem_ns:100, clock_ghz:3.0, locality:0.55, accesses_per_kinst:350, mem_bw_gb_s:8000, mlp:128, num_cores:1},
};
document.querySelectorAll(".preset").forEach(el=>{
  el.onclick = () => { const p = presets[el.dataset.p]; for(const k in p) $(k).value = p[k]; syncLabels(); run(); };
});
syncLabels();

function fmt(n, d=1){ return Number(n).toLocaleString(undefined,{maximumFractionDigits:d}); }
function fmtSig(n){
  const a = Math.abs(n);
  if(a===0) return "0";
  if(a>=1000) return fmt(n,0);
  if(a>=1) return fmt(n,1);
  if(a>=0.01) return fmt(n,3);
  return n.toExponential(1);
}

// ================= REPLACED-FOR-CACHE drawing block =================

// ---- viz 1: Average Memory Access Time broken down by cache level (bars) + key-metric legend ----
function drawRouting(r){
  const o = r.outputs;
  const VW=600, VH=360, padL=52, padR=150, padT=22, padB=48;
  const bars = [
    {k:"L1",  v:o.amat_l1_ns,  sub:"t_L1"},
    {k:"L2",  v:o.amat_l2_ns,  sub:"(1-H1)\u00b7t_L2"},
    {k:"L3",  v:o.amat_l3_ns,  sub:"(1-H2)\u00b7t_L3"},
    {k:"Mem", v:o.amat_mem_ns, sub:"(1-H3)\u00b7t_mem"},
  ];
  const n = bars.length;
  const vmax = Math.max(1e-6, ...bars.map(b=>b.v)) * 1.16;
  const plotW = VW-padL-padR, plotH = VH-padT-padB;
  const Y = v => padT + (1 - Math.min(Math.max(v,0),vmax)/vmax) * plotH;
  const bw = plotW / n * 0.6, gap = plotW / n * 0.4;
  let bi=0; bars.forEach((b,i)=>{ if(b.v>bars[bi].v) bi=i; });
  const parts = [];
  const grid = (val,lab) => {
    const yy=Y(val);
    parts.push(`<line x1="${padL}" y1="${yy.toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${yy.toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${(padL-5).toFixed(1)}" y="${(yy+3).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="end">${lab}</text>`);
  };
  grid(vmax, fmt(vmax,0));
  grid(vmax/2, fmt(vmax/2,0));
  const y0 = Y(0);
  parts.push(`<line x1="${padL}" y1="${padT}" x2="${padL}" y2="${(VH-padB).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${padL}" y1="${y0.toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${y0.toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  const cols = ["#c7d6e8","#8fb0d6","#5a86bd","#e2a49a"];
  bars.forEach((b,i)=>{
    const x = padL + i*(bw+gap) + gap*0.5;
    const yv = Y(b.v), hgt = Math.max(0, y0 - yv);
    const isMax = i===bi;
    parts.push(`<rect x="${x.toFixed(1)}" y="${yv.toFixed(1)}" width="${bw.toFixed(1)}" height="${hgt.toFixed(1)}" fill="${isMax?'#07C160':cols[i]}"/>`);
    if(isMax) parts.push(`<rect x="${x.toFixed(1)}" y="${yv.toFixed(1)}" width="${bw.toFixed(1)}" height="${hgt.toFixed(1)}" fill="none" stroke="#16181d" stroke-width="2"/>`);
    parts.push(`<text x="${(x+bw/2).toFixed(1)}" y="${(yv-4).toFixed(1)}" fill="#16181d" font-size="10" font-weight="700" text-anchor="middle">${fmt(b.v,1)}</text>`);
    parts.push(`<text x="${(x+bw/2).toFixed(1)}" y="${(VH-padB+14).toFixed(1)}" fill="#16181d" font-size="10.5" font-weight="600" text-anchor="middle">${b.k}</text>`);
    parts.push(`<text x="${(x+bw/2).toFixed(1)}" y="${(VH-padB+26).toFixed(1)}" fill="#9aa0aa" font-size="7.5" text-anchor="middle">${b.sub}</text>`);
  });
  const lx = VW-padR+12; let ly = padT+6;
  const kv = (k,v,col) => { parts.push(`<text x="${lx}" y="${ly+3}" fill="#6b7280" font-size="10">${k}</text>`); ly+=13; parts.push(`<text x="${lx}" y="${ly+3}" fill="${col||'#16181d'}" font-size="13" font-weight="700">${v}</text>`); ly+=21; };
  kv("Average Memory Access Time", fmt(o.amat_ns,1)+" ns ("+fmt(o.amat_cycles,0)+" cyc)", "#16181d");
  kv("overall hit", fmt(o.overall_hit_percent,1)+"%", o.overall_hit_percent>=90 ? "#0a7a43" : o.overall_hit_percent>=70 ? "#9a6b00" : "#c0392b");
  kv("LLC MPKI", fmt(o.llc_mpki,1), o.llc_mpki<10 ? "#0a7a43" : "#c0392b");
  kv("stall CPI", fmt(o.stall_cpi,2)+"  (\u00d7"+fmt(o.slowdown_x,1)+")", o.stall_cpi<1 ? "#0a7a43" : "#c0392b");
  kv("bottleneck", bars[bi].k+" level", "#16181d");
  parts.push(`<text x="${((padL+VW-padR)/2).toFixed(1)}" y="${(VH-4).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle">cache level &mdash; Average Memory Access Time contribution</text>`);
  parts.push(`<text x="14" y="${((padT+VH-padB)/2).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle" transform="rotate(-90 14 ${((padT+VH-padB)/2).toFixed(1)})">Average Memory Access Time contribution (ns)</text>`);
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

// ---- dual-curve panel: two % series sharing linear axes (drop down + waste up) ----
function crossPanel(parts, box, dataA, dataB, curX, opt){
  const xs = dataA.map(d=>d[0]);
  const xmin = xs[0], xmax = xs[xs.length-1];
  const ymax = 100;
  const X = v => box.x0 + ((Math.min(Math.max(v,xmin),xmax)-xmin)/(xmax-xmin)) * box.w;
  const Y = v => box.y0 + (1 - Math.min(Math.max(v,0),ymax)/ymax) * box.h;
  parts.push(`<line x1="${box.x0}" y1="${box.y0}" x2="${box.x0}" y2="${(box.y0+box.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${box.x0}" y1="${(box.y0+box.h).toFixed(1)}" x2="${(box.x0+box.w).toFixed(1)}" y2="${(box.y0+box.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<text x="${(box.x0-5).toFixed(1)}" y="${(box.y0+8).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="end">100%</text>`);
  parts.push(`<text x="${(box.x0-5).toFixed(1)}" y="${(Y(0)+3).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="end">0</text>`);
  parts.push(`<text x="${box.x0.toFixed(1)}" y="${(box.y0+box.h+12).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="middle">${fmt(xmin,2)}×</text>`);
  parts.push(`<text x="${(box.x0+box.w).toFixed(1)}" y="${(box.y0+box.h+12).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="middle">${fmt(xmax,1)}×</text>`);
  const path = (data,col) => { let d=""; data.forEach((pt,i)=>{ d += (i?"L":"M") + X(pt[0]).toFixed(1) + " " + Y(pt[1]).toFixed(1) + " "; }); parts.push(`<path d="${d}" fill="none" stroke="${col}" stroke-width="2.2"/>`); };
  path(dataA, "#c0392b");   // drop % (falling)
  path(dataB, "#e0821a");   // waste % (rising)
  // current-setting marker
  const mx = X(curX);
  parts.push(`<line x1="${mx.toFixed(1)}" y1="${box.y0}" x2="${mx.toFixed(1)}" y2="${(box.y0+box.h).toFixed(1)}" stroke="#16181d" stroke-width="1" stroke-dasharray="4 3"/>`);
  parts.push(`<text x="${(mx+4).toFixed(1)}" y="${(box.y0+10).toFixed(1)}" fill="#16181d" font-size="9.5">cf ${fmt(curX,2)}×</text>`);
  parts.push(`<text x="${(box.x0+box.w/2).toFixed(1)}" y="${(box.y0-4).toFixed(1)}" fill="#16181d" font-size="11" font-weight="600" text-anchor="middle">${opt.title}</text>`);
  parts.push(`<text x="${(box.x0+box.w/2).toFixed(1)}" y="${(box.y0+box.h+24).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">${opt.xlab}</text>`);
  // inline legend
  parts.push(`<text x="${(box.x0+4).toFixed(1)}" y="${(box.y0+box.h-6).toFixed(1)}" fill="#c0392b" font-size="9" font-weight="700">drop %</text>`);
  parts.push(`<text x="${(box.x0+box.w-4).toFixed(1)}" y="${(box.y0+box.h-6).toFixed(1)}" fill="#e0821a" font-size="9" font-weight="700" text-anchor="end">waste %</text>`);
}

// ---- viz 2: overall hit-rate vs total cache capacity + per-level hit budget bars ----
function drawBudget(r){
  const o = r.outputs, p = r.profile, inp = r.inputs;
  const VW=600, VH=240;
  const parts = [];
  const gap=48, w=(VW-gap*3)/2, h=150, y0=34;
  const capCur = (inp.l1_kb + inp.l2_kb)/1024 + inp.l3_mb;  // total cache MB
  logSweepPanel(parts, {x0:gap, y0:y0, w:w, h:h},
    p.hitrate_vs_capacity, capCur, o.overall_hit_percent,
    {scale:1, color:"#07C160", ymax:112,
     xfmt:v=>v>=1?fmt(v,0):fmt(v,2), title:"Overall hit vs cache capacity", xlab:"total cache capacity (MB)",
     markLabel:fmt(o.overall_hit_percent,0)+"%"});
  // 100% dashed ceiling on the left panel
  (function(){
    const Y = v => y0 + (1 - Math.min(Math.max(v,0),112)/112) * h;
    const cy = Y(100);
    parts.push(`<line x1="${gap}" y1="${cy.toFixed(1)}" x2="${(gap+w).toFixed(1)}" y2="${cy.toFixed(1)}" stroke="#c0392b" stroke-width="1.2" stroke-dasharray="5 3"/>`);
    parts.push(`<text x="${(gap+w).toFixed(1)}" y="${(cy-3).toFixed(1)}" fill="#c0392b" font-size="8.5" text-anchor="end">100%</text>`);
  })();
  parts.push(`<text x="${gap}" y="18" fill="#6b7280" font-size="10">hit %</text>`);
  const rx = gap*2+w;
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0-4).toFixed(1)}" fill="#16181d" font-size="11" font-weight="600" text-anchor="middle">Per-level hit budget</text>`);
  budgetBars(parts, {x0:rx, y0:y0+6, w:w, h:h-6})([
    {k:"L1 hit",       v:o.l1_hit_percent,        color:"#5a86bd"},
    {k:"L2 local hit", v:o.l2_local_hit_percent,  color:"#8a63d2"},
    {k:"L3 local hit", v:o.l3_enabled ? o.l3_local_hit_percent : 0, color:"#e0821a"},
    {k:"Overall hit",  v:o.overall_hit_percent,   color:o.overall_hit_percent>=90 ? "#07C160" : o.overall_hit_percent>=70 ? "#e0821a" : "#c0392b"},
  ]);
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0+h+24).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">cumulative L1, local L2/L3 &amp; overall hit rate</text>`);
  $("viz2").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg2">'+parts.join("")+'</svg>';
}
// ================= end replaced block =================

function showMetrics(r){
  const o = r.outputs, inp = r.inputs;
  const rows = [
    ["Configuration", o.format],
    ["Working set fits in", o.working_set_fits_in],
    ["L1 hit rate", fmt(o.l1_hit_percent,1)+" %  ("+fmt(o.l1_coverage_percent,0)+" % coverage)"],
    ["L2 local / L3 local hit", fmt(o.l2_local_hit_percent,1)+" % / "+(o.l3_enabled?fmt(o.l3_local_hit_percent,1)+" %":"\u2014 (no L3)")],
    ["Overall hit rate", fmt(o.overall_hit_percent,2)+" %"],
    ["Miss to memory", fmt(o.miss_to_memory_percent,2)+" %"],
    ["Average Memory Access Time", fmt(o.amat_ns,2)+" ns  ("+fmt(o.amat_cycles,1)+" cycles)"],
    ["Average Memory Access Time by level (L1/L2/L3/mem)", fmt(o.amat_l1_ns,2)+" / "+fmt(o.amat_l2_ns,2)+" / "+fmt(o.amat_l3_ns,2)+" / "+fmt(o.amat_mem_ns,2)+" ns"],
    ["L1 MPKI / LLC MPKI", fmt(o.l1_mpki,1)+" / "+fmt(o.llc_mpki,1)],
    ["Stall CPI (memory)", fmt(o.stall_cpi,2)],
    ["Effective CPI", fmt(o.effective_cpi,2)+"  (\u2248"+fmt(o.slowdown_x,1)+"\u00d7 slowdown)"],
    ["Miss-stream BW demand", fmt(o.bw_demand_gb_s,1)+" GB/s  ("+fmt(o.bw_util_percent,1)+" % of "+fmt(inp.mem_bw_gb_s,0)+" GB/s)"],
    ["Effective memory BW", fmt(o.eff_mem_bw_gb_s,1)+" GB/s"],
    ["MLP needed to fill memory", fmt(o.mlp_needed_per_core,0)+" / core  (have "+fmt(inp.mlp,0)+")"],
    ["Hierarchy", fmt(inp.l1_kb,0)+" KB L1 \u00b7 "+fmt(inp.l2_kb,0)+" KB L2 \u00b7 "+(o.l3_enabled?fmt(inp.l3_mb,0)+" MB L3":"no L3")],
  ];
  $("metrics").innerHTML = "<thead><tr><th>Metric</th><th style='text-align:right'>Value</th></tr></thead><tbody>"
    + rows.map(x=>`<tr><td>${x[0]}</td><td class="num">${x[1]}</td></tr>`).join("") + "</tbody>";

  const v = $("verdict");
  v.style.display = "block";
  v.textContent = "Result: " + o.verdict;
  if(/^(L1-resident|cache-resident)/.test(o.verdict)){ v.style.background="#e7f7ee"; v.style.color="#0a7a43"; }
  else if(/^(bandwidth-bound|capacity-bound)/.test(o.verdict)){ v.style.background="#fdecea"; v.style.color="#c0392b"; }
  else { v.style.background="#fff6e6"; v.style.color="#9a6b00"; }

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
  s = String(s);
  // KB stores newlines/tabs as literal backslash sequences — restore real
  // breaks so paragraphs and diagrams separate instead of running together.
  s = s.replace(/\\r\\n|\\r|\\n/g, "\n").replace(/\\t/g, "  ");
  // Hold aside authored diagram blocks (fenced ```svg / ```html, or a bare
  // <svg>…</svg>) so they render as real figures rather than escaped tag text.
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
  // Restore authored diagrams as real figures (unwrap the stray <p> the block
  // splitter puts around a lone sentinel so we don't nest a figure inside <p>).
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
  const o = r.outputs;
  const queries = [["Cache hierarchy","cache"], ["", "memory hierarchy"], ["", "AMAT"]];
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
    const res = await fetch("/edge/cache", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(body)});
    if(!res.ok) throw new Error("HTTP "+res.status);
    const r = await res.json();
    if(r.error) throw new Error(r.error);
    drawRouting(r); drawBudget(r); showMetrics(r);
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
