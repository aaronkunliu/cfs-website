<?php
// EDA place-and-route simulator (Rent's-rule wirelength + routing congestion +
// logic/interconnect timing) — customer-facing page. Heavy lifting runs on the
// Chip Foundry Services compute pool: this page POSTs the design size (instance
// count, average fanout, Rent exponent), the floorplan (placement utilization,
// aspect ratio, standard-cell area), the back-end resources (metal-layer count,
// routing pitch) and the timing target (clock frequency) to /edge/placeroute
// (same-origin). NGINX routes it to the compute node, which estimates the
// average net length from Rent's rule, balances routing demand against the track
// supply the metal stack provides to get a congestion number, then walks a
// logic + interconnect critical path (with a congestion-driven detour penalty)
// to get Fmax and timing slack, sweeping over placement utilization to expose the
// density/congestion/timing sweet spot. Results are annotated with explanatory
// text pulled live from the CFS knowledge base.
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<title>EDA Place-and-Route Simulator — Rent's-Rule Wirelength, Routing Congestion, Fmax &amp; Timing-Slack vs Placement Utilization | Chip Foundry Services</title>
<link rel="canonical" href="https://www.chipfoundryservices.com/placeroute">
<meta name="description" content="Run a physical-design place-and-route simulation in your browser — computed on the Chip Foundry Services compute pool. Estimate the average net length from Rent's rule (wirelength grows as N^(p-0.5) with the Rent exponent p and standard-cell pitch), balance routing demand against the track supply the metal stack provides to get a routing-congestion number, and walk a logic + interconnect critical path — including a congestion-driven detour penalty — to get the maximum clock frequency Fmax and timing slack. Sweep across placement utilization to expose the density/congestion/timing sweet spot: denser packing shortens wires and helps timing until routing congestion forces detours and it turns around. See the same wirelength, congestion, metal-layer, routing-pitch and utilization trade-offs that decide whether a block routes clean and closes timing at the datacenter, GPU-block and congested corners.">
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
<link rel="stylesheet" href="/assets/katex/katex.min.css?v=1"><script defer src="/assets/katex/katex.min.js"></script><script defer src="/assets/katex/contrib/auto-render.min.js"></script><script defer src="/assets/katex/mathjax-compat.js"></script>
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
  <h1>EDA Place-and-Route Simulator</h1>
  <p class="lede">
    Model <b>whether a block routes clean and closes timing</b> &mdash; then run it: the simulation executes on
    the Chip Foundry Services distributed compute pool. Place-and-route turns a netlist into geometry, and two
    forces fight over the floorplan. <b>Wirelength</b> follows <b>Rent's rule</b>: the average net grows as
    <code>&lang;L&rang; &prop; N<sup>(p&minus;0.5)</sup></code> with the Rent exponent <code>p</code> and the standard-cell pitch, so a
    bigger, more-connected design has longer wires. <b>Routing congestion</b> is the ratio of that
    <b>demand</b> to the <b>track supply</b> the metal stack provides &mdash;
    <code>supply &prop; (core&nbsp;area / pitch) &times; signal&nbsp;layers</code> &mdash; and when demand approaches supply the router
    <b>detours</b>. Timing walks a <b>logic + interconnect</b> critical path; denser packing shortens wires and
    <i>helps</i> timing until congestion forces detours and it <b>turns around</b>, so there is a density
    <b>sweet spot</b>. The node sweeps <b>placement utilization</b> and returns the congestion, the maximum
    clock frequency <b>Fmax</b>, the <b>timing slack</b> and the dominant limiter &mdash; the same wirelength,
    metal-layer and routing-pitch trade-offs that decide whether a block <b>tapes out</b> at the datacenter,
    GPU-block and congested corners. Reduced-order educational model. See also the
    <a href="/reliability">device reliability</a>, <a href="/transistor">transistor I-V</a>,
    <a href="/power">power &amp; thermal</a>, <a href="/thermal">thermal</a>,
    <a href="/interconnect">interconnect RC/EM</a>, <a href="/sram">6T SRAM</a>,
    <a href="/yield">die-yield</a>, <a href="/parallelism">3D-parallelism</a>,
    <a href="/hbm">HBM bandwidth</a>, <a href="/systolic">systolic array</a>,
    <a href="/cmp">CMP planarization</a> and <a href="/lithography">lithography</a> simulators and the
    <a href="/edge/">compute-pool status</a>.
  </p>

  <div class="grid">
    <!-- ============ controls ============ -->
    <form class="card" id="form" onsubmit="return false;">
      <div class="presets">
        <span class="preset" data-p="dense">Dense ASIC block</span>
        <span class="preset" data-p="gpu">GPU datapath &middot; high-freq</span>
        <span class="preset" data-p="congested">Congested corner</span>
      </div>

      <label>Instance count <span class="val" id="v_inst">500 k</span></label>
      <input type="range" id="instance_count_k" min="10" max="5000" step="10" value="500">

      <label>Average fanout <span class="val" id="v_fan">3.0</span></label>
      <input type="range" id="avg_fanout" min="2" max="6" step="0.5" value="3">

      <label>Rent exponent p <span class="val" id="v_rent">0.60</span></label>
      <input type="range" id="rent_exponent" min="0.5" max="0.78" step="0.01" value="0.60">

      <label>Placement utilization <span class="val" id="v_util">70 %</span></label>
      <input type="range" id="utilization_target" min="50" max="95" step="1" value="70">

      <label>Aspect ratio <span class="val" id="v_aspect">1.0</span></label>
      <input type="range" id="aspect_ratio" min="1" max="3" step="0.1" value="1.0">

      <label>Metal layers <span class="val" id="v_layers">10</span></label>
      <input type="range" id="metal_layers" min="4" max="15" step="1" value="10">

      <label>Std-cell area <span class="val" id="v_cell">0.30 &micro;m&sup2;</span></label>
      <input type="range" id="cell_area_um2" min="0.1" max="2.0" step="0.05" value="0.30">

      <label>Clock frequency <span class="val" id="v_clk">1.5 GHz</span></label>
      <input type="range" id="clock_ghz" min="0.5" max="4.0" step="0.1" value="1.5">

      <label>Routing pitch <span class="val" id="v_pitch">80 nm</span></label>
      <input type="range" id="routing_pitch_nm" min="40" max="200" step="5" value="80">

      <button class="run" id="run">Run simulation</button>
    </form>

    <!-- ============ results ============ -->
    <div class="card">
      <div class="viz" id="viz1"><svg viewBox="0 0 600 360" id="svg1"></svg></div>
      <div class="vizcap">Routing <b>congestion</b> (demand&nbsp;/&nbsp;track&nbsp;supply) vs <b>placement utilization</b>. Congestion (green) climbs as cells pack tighter; total <b>wirelength</b> (blue) falls as wires shorten. The device is unroutable once congestion crosses the dashed <b>100&nbsp;% overflow</b> ceiling; the marker (&#9679;) is your current utilization</div>
      <div class="viz" id="viz2"><svg viewBox="0 0 600 240" id="svg2"></svg></div>
      <div class="vizcap">Left: <b>Fmax vs utilization</b> &mdash; denser packing shortens wires and <i>raises</i> Fmax until congestion detours pull it back down (the routing <b>sweet spot</b>); the dashed red line is your <b>target clock</b> and the marker is the current utilization. Right: the <b>critical-path budget</b> &mdash; logic and interconnect delay as a share of the clock period (100&nbsp;% = timing fails)</div>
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
    <pre>curl -X POST https://www.chipfoundryservices.com/edge/placeroute \
  -H "Content-Type: application/json" \
  -d '{"instance_count_k":500,"avg_fanout":3,"rent_exponent":0.6,
       "utilization_target":70,"aspect_ratio":1.0,"metal_layers":10,
       "cell_area_um2":0.30,"clock_ghz":1.5,"routing_pitch_nm":80}'</pre>
    Returns JSON with <code>outputs</code> (core_area_mm2, die_w_um, die_h_um, utilization_percent,
    total_instances, total_nets, avg_net_length_um, total_wirelength_m, routing_demand_m, routing_supply_m,
    congestion_percent, routing_overflow, signal_layers, logic_delay_ns, interconnect_delay_ns,
    critical_path_ns, fmax_ghz, required_period_ns, slack_ns, timing_met, detour_factor, dominant_limiter,
    verdict), the full <code>profile</code> (48-point <code>cong_vs_util</code> congestion sweep
    <code>[util, congestion, wirelength_m]</code> and 48-point <code>fmax_vs_util</code> timing sweep
    <code>[util, fmax, slack, critical]</code>, plus <code>clock_period_ns</code>, <code>clock_ghz</code>,
    <code>util</code>, <code>congestion_pct</code>), the serving <code>node</code>, and <code>compute_ms</code>.
    Endpoint aliases <code>/edge/pnr</code>, <code>/edge/placement</code>, <code>/edge/congestion</code>,
    <code>/edge/wirelength</code>, <code>/edge/eda</code>, <code>/edge/floorplan</code>.
  </div>
</div>

<script>
const $ = id => document.getElementById(id);
const fields = ["instance_count_k","avg_fanout","rent_exponent","utilization_target","aspect_ratio","metal_layers","cell_area_um2","clock_ghz","routing_pitch_nm"];
const labels = {instance_count_k:"v_inst", avg_fanout:"v_fan", rent_exponent:"v_rent", utilization_target:"v_util", aspect_ratio:"v_aspect", metal_layers:"v_layers", cell_area_um2:"v_cell", clock_ghz:"v_clk", routing_pitch_nm:"v_pitch"};

function syncLabels(){
  for(const f of fields){
    let v = parseFloat($(f).value), out;
    if(f==="instance_count_k")        out = (v>=1000 ? (v/1000).toFixed(v%1000?1:0)+" M" : v.toFixed(0)+" k");
    else if(f==="avg_fanout")         out = v.toFixed(1);
    else if(f==="rent_exponent")      out = v.toFixed(2);
    else if(f==="utilization_target") out = v.toFixed(0) + " %";
    else if(f==="aspect_ratio")       out = v.toFixed(1);
    else if(f==="metal_layers")       out = v.toFixed(0);
    else if(f==="cell_area_um2")      out = v.toFixed(2) + " \u00B5m\u00B2";
    else if(f==="clock_ghz")          out = v.toFixed(1) + " GHz";
    else if(f==="routing_pitch_nm")   out = v.toFixed(0) + " nm";
    else out = v;
    $(labels[f]).innerHTML = out;
  }
}
fields.forEach(f => $(f).addEventListener("input", syncLabels));
syncLabels();

const presets = {
  // instance_count_k, avg_fanout, rent_exponent, utilization_target, aspect_ratio, metal_layers, cell_area_um2, clock_ghz, routing_pitch_nm
  dense:     {instance_count_k:800,  avg_fanout:3.0, rent_exponent:0.60, utilization_target:75, aspect_ratio:1.0, metal_layers:10, cell_area_um2:0.30, clock_ghz:1.5, routing_pitch_nm:80},
  gpu:       {instance_count_k:2000, avg_fanout:3.5, rent_exponent:0.65, utilization_target:70, aspect_ratio:1.2, metal_layers:13, cell_area_um2:0.25, clock_ghz:3.0, routing_pitch_nm:60},
  congested: {instance_count_k:3000, avg_fanout:4.5, rent_exponent:0.72, utilization_target:90, aspect_ratio:1.5, metal_layers:6,  cell_area_um2:0.40, clock_ghz:2.0, routing_pitch_nm:120},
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

// ================= place-and-route drawing block =================

// ---- viz 1: congestion (%) + total wirelength vs placement utilization ----
function drawCongestion(r){
  const o = r.outputs, p = r.profile, inp = r.inputs;
  const cu = p.cong_vs_util;                       // [[util, cong%, wl_m], ...]
  const VW=600, VH=360, padL=52, padR=150, padT=20, padB=46;
  const xmin = cu[0][0], xmax = cu[cu.length-1][0];
  let cmax = 100, wmax = 0;
  cu.forEach(d => { cmax = Math.max(cmax, d[1]); wmax = Math.max(wmax, d[2]); });
  cmax *= 1.08; wmax = wmax*1.12 || 1;
  const X  = v => padL + (v-xmin)/(xmax-xmin) * (VW-padL-padR);
  const Yc = v => padT + (1 - Math.min(Math.max(v,0),cmax)/cmax) * (VH-padT-padB);   // congestion %
  const Yw = v => padT + (1 - Math.min(Math.max(v,0),wmax)/wmax) * (VH-padT-padB);   // wirelength m
  const parts = [];
  // vertical util gridlines every ~10%
  for(let u=Math.ceil(xmin/10)*10; u<=xmax; u+=10){
    const xx = X(u);
    parts.push(`<line x1="${xx.toFixed(1)}" y1="${padT}" x2="${xx.toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${xx.toFixed(1)}" y="${(VH-padB+13).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="middle">${u}%</text>`);
  }
  // horizontal congestion gridlines every 25% of cmax
  for(let i=0;i<=4;i++){
    const gy = cmax*i/4, yy = Yc(gy);
    parts.push(`<line x1="${padL}" y1="${yy.toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${yy.toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${(padL-6).toFixed(1)}" y="${(yy+3).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="end">${fmt(gy,0)}</text>`);
  }
  // axes
  parts.push(`<line x1="${padL}" y1="${padT}" x2="${padL}" y2="${(VH-padB).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${padL}" y1="${(VH-padB).toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  // 100% overflow ceiling (dashed red)
  parts.push(`<line x1="${padL}" y1="${Yc(100).toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${Yc(100).toFixed(1)}" stroke="#c0392b" stroke-width="1.4" stroke-dasharray="5 3"/>`);
  parts.push(`<text x="${(padL+4).toFixed(1)}" y="${(Yc(100)-4).toFixed(1)}" fill="#c0392b" font-size="9">100 % overflow (unroutable)</text>`);
  // wirelength curve (blue, secondary axis)
  { let d=""; cu.forEach((pt,i)=>{ d += (i?"L":"M") + X(pt[0]).toFixed(1) + " " + Yw(pt[2]).toFixed(1) + " "; });
    parts.push(`<path d="${d}" fill="none" stroke="#3f78c4" stroke-width="1.8" stroke-dasharray="1 0"/>`); }
  // congestion curve (green, primary)
  { let d=""; cu.forEach((pt,i)=>{ d += (i?"L":"M") + X(pt[0]).toFixed(1) + " " + Yc(pt[1]).toFixed(1) + " "; });
    parts.push(`<path d="${d}" fill="none" stroke="#07C160" stroke-width="2.8"/>`); }
  // operating point marker at current utilization
  const opx = X(Math.min(Math.max(inp.utilization_target,xmin),xmax));
  const over = o.routing_overflow;
  const opColor = over ? "#c0392b" : "#16181d";
  parts.push(`<line x1="${opx.toFixed(1)}" y1="${padT}" x2="${opx.toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="${opColor}" stroke-width="1" stroke-dasharray="3 3"/>`);
  parts.push(`<circle cx="${opx.toFixed(1)}" cy="${Yc(Math.min(o.congestion_percent,cmax)).toFixed(1)}" r="5" fill="${opColor}"/>`);
  parts.push(`<text x="${(opx+8).toFixed(1)}" y="${(Yc(Math.min(o.congestion_percent,cmax))-6).toFixed(1)}" fill="${opColor}" font-size="10" font-weight="700">${fmt(o.congestion_percent,0)} % @ ${fmt(inp.utilization_target,0)}% util</text>`);
  // legend
  const lx = VW-padR+12; let ly = padT+8;
  const line = (color,dash,txt,wd) => { parts.push(`<line x1="${lx}" y1="${ly}" x2="${lx+20}" y2="${ly}" stroke="${color}" stroke-width="${wd||2.4}" ${dash?'stroke-dasharray="4 3"':''}/>`); parts.push(`<text x="${lx+26}" y="${ly+3}" fill="#6b7280" font-size="10">${txt}</text>`); ly+=17; };
  line("#07C160", false, "congestion %", 2.8);
  line("#3f78c4", false, "wirelength");
  line("#c0392b", true, "overflow");
  ly += 6;
  const kv = (k,v,col) => { parts.push(`<text x="${lx}" y="${ly+3}" fill="#6b7280" font-size="10">${k}</text>`); ly+=13; parts.push(`<text x="${lx}" y="${ly+3}" fill="${col||'#16181d'}" font-size="12" font-weight="700">${v}</text>`); ly+=20; };
  kv("total WL", fmt(o.total_wirelength_m,2)+" m", "#3f78c4");
  kv("congestion", fmt(o.congestion_percent,0)+" %", over?"#c0392b":(o.congestion_percent>85?"#9a6b00":"#0a7a43"));
  kv("routable", over?"no":"yes", over?"#c0392b":"#0a7a43");
  // axis labels
  parts.push(`<text x="${((padL+VW-padR)/2).toFixed(1)}" y="${(VH-4).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle">placement utilization</text>`);
  parts.push(`<text x="14" y="${((padT+VH-padB)/2).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle" transform="rotate(-90 14 ${((padT+VH-padB)/2).toFixed(1)})">routing congestion (%)</text>`);
  $("viz1").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg1">'+parts.join("")+'</svg>';
}

// ---- horizontal budget bars: delay as a share of the clock period ----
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
      parts.push(`<text x="${(box.x0+box.w).toFixed(1)}" y="${(y+bh*0.5-2).toFixed(1)}" fill="${it.color}" font-size="11" font-weight="700" text-anchor="end">${fmt(it.v,0)} %</text>`);
    });
  };
}

// ---- viz 2: Fmax vs utilization (sweet spot) + critical-path budget bars ----
function drawTiming(r){
  const o = r.outputs, p = r.profile, inp = r.inputs;
  const fu = p.fmax_vs_util;                        // [[util, fmax, slack, crit], ...]
  const clk = p.clock_ghz;
  const VW=600, VH=240, parts = [];
  const gap=48, w=(VW-gap*3)/2, h=150, y0=34;
  // ---- left panel: Fmax vs utilization (linear) ----
  const xs = fu.map(d=>d[0]);
  const xmin = xs[0], xmax = xs[xs.length-1];
  let fmax = clk, fmin = clk;
  fu.forEach(d => { fmax=Math.max(fmax,d[1]); fmin=Math.min(fmin,d[1]); });
  const yhi = fmax*1.05, ylo = Math.max(0, fmin*0.9);
  const bx = {x0:gap, y0:y0, w:w, h:h};
  const X = v => bx.x0 + ((v-xmin)/(xmax-xmin)) * bx.w;
  const Y = v => bx.y0 + (1 - (Math.min(Math.max(v,ylo),yhi)-ylo)/(yhi-ylo)) * bx.h;
  parts.push(`<text x="${(bx.x0+bx.w/2).toFixed(1)}" y="${(y0-4).toFixed(1)}" fill="#16181d" font-size="11" font-weight="600" text-anchor="middle">Fmax vs placement utilization</text>`);
  // y gridlines (4)
  for(let i=0;i<=4;i++){
    const gy = ylo + (yhi-ylo)*i/4, yy = Y(gy);
    parts.push(`<line x1="${bx.x0}" y1="${yy.toFixed(1)}" x2="${(bx.x0+bx.w).toFixed(1)}" y2="${yy.toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${(bx.x0-5).toFixed(1)}" y="${(yy+3).toFixed(1)}" fill="#6b7280" font-size="8" text-anchor="end">${fmt(gy,1)}</text>`);
  }
  parts.push(`<line x1="${bx.x0}" y1="${bx.y0}" x2="${bx.x0}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${bx.x0}" y1="${(bx.y0+bx.h).toFixed(1)}" x2="${(bx.x0+bx.w).toFixed(1)}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<text x="${bx.x0.toFixed(1)}" y="${(bx.y0+bx.h+12).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="middle">${fmt(xmin,0)}%</text>`);
  parts.push(`<text x="${(bx.x0+bx.w).toFixed(1)}" y="${(bx.y0+bx.h+12).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="middle">${fmt(xmax,0)}%</text>`);
  // target-clock line (dashed red)
  parts.push(`<line x1="${bx.x0}" y1="${Y(clk).toFixed(1)}" x2="${(bx.x0+bx.w).toFixed(1)}" y2="${Y(clk).toFixed(1)}" stroke="#c0392b" stroke-width="1.2" stroke-dasharray="5 3"/>`);
  parts.push(`<text x="${(bx.x0+bx.w).toFixed(1)}" y="${(Y(clk)-3).toFixed(1)}" fill="#c0392b" font-size="8.5" text-anchor="end">target ${fmt(clk,1)}GHz</text>`);
  // fmax curve (green)
  { let d=""; fu.forEach((pt,i)=>{ d += (i?"L":"M") + X(pt[0]).toFixed(1) + " " + Y(pt[1]).toFixed(1) + " "; });
    parts.push(`<path d="${d}" fill="none" stroke="#07C160" stroke-width="2.6"/>`); }
  // marker at current utilization
  const mx = X(Math.min(Math.max(inp.utilization_target,xmin),xmax)), my = Y(o.fmax_ghz);
  parts.push(`<line x1="${mx.toFixed(1)}" y1="${bx.y0}" x2="${mx.toFixed(1)}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="#16181d" stroke-width="1" stroke-dasharray="4 3"/>`);
  parts.push(`<circle cx="${mx.toFixed(1)}" cy="${my.toFixed(1)}" r="4" fill="#16181d"/>`);
  parts.push(`<text x="${(mx+5).toFixed(1)}" y="${(bx.y0+10).toFixed(1)}" fill="#16181d" font-size="9.5">${fmt(inp.utilization_target,0)}%</text>`);
  parts.push(`<text x="${(bx.x0+bx.w/2).toFixed(1)}" y="${(bx.y0+bx.h+24).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">placement utilization &rarr; sweet spot</text>`);
  // ---- right panel: critical-path budget bars ----
  const rx = gap*2+w;
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0-4).toFixed(1)}" fill="#16181d" font-size="11" font-weight="600" text-anchor="middle">Critical-path budget</text>`);
  const period = p.clock_period_ns;
  const pct = ns => ns/period*100;
  const critColor = o.timing_met ? "#0a7a43" : "#c0392b";
  budgetBars(parts, {x0:rx, y0:y0+6, w:w, h:h-6})([
    {k:"Logic delay",         v:pct(o.logic_delay_ns),        color:"#3f78c4"},
    {k:"Interconnect delay",  v:pct(o.interconnect_delay_ns), color:"#e0821a"},
    {k:"Critical vs period",  v:pct(o.critical_path_ns),      color:critColor},
  ]);
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0+h+24).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">share of the ${fmt(period,3)} ns period; 100 % = fail</text>`);
  $("viz2").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg2">'+parts.join("")+'</svg>';
}
// ================= end place-and-route block =================

function showMetrics(r){
  const o = r.outputs, inp = r.inputs;
  const rows = [
    ["Core area", fmt(o.core_area_mm2,3)+" mm&sup2;"],
    ["Die W &times; H", fmt(o.die_w_um,0)+" &times; "+fmt(o.die_h_um,0)+" &micro;m"],
    ["Total instances", fmt(o.total_instances,0)],
    ["Total nets", fmt(o.total_nets,0)],
    ["Avg net length", fmt(o.avg_net_length_um,2)+" &micro;m"],
    ["Total wirelength", fmt(o.total_wirelength_m,2)+" m"],
    ["Routing demand", fmt(o.routing_demand_m,1)+" m"],
    ["Routing supply", fmt(o.routing_supply_m,1)+" m"],
    ["Signal layers", fmt(o.signal_layers,0)],
    ["Routing congestion", fmt(o.congestion_percent,1)+" %"],
    ["Detour factor", fmt(o.detour_factor,2)+"&times;"],
    ["Logic delay", fmt(o.logic_delay_ns,3)+" ns"],
    ["Interconnect delay", fmt(o.interconnect_delay_ns,3)+" ns"],
    ["Critical path", fmt(o.critical_path_ns,3)+" ns"],
    ["Fmax", fmt(o.fmax_ghz,3)+" GHz"],
    ["Required period", fmt(o.required_period_ns,3)+" ns"],
    ["Timing slack", fmt(o.slack_ns,3)+" ns"],
    ["Dominant limiter", o.dominant_limiter],
    ["Timing met", o.timing_met ? "yes" : "no &mdash; negative slack"],
  ];
  $("metrics").innerHTML = "<thead><tr><th>Metric</th><th style='text-align:right'>Value</th></tr></thead><tbody>"
    + rows.map(x=>`<tr><td>${x[0]}</td><td class="num">${x[1]}</td></tr>`).join("") + "</tbody>";

  const v = $("verdict");
  v.style.display = "block";
  v.textContent = "Result: " + o.verdict;
  if(/^Clean/.test(o.verdict)){ v.style.background="#e7f7ee"; v.style.color="#0a7a43"; }
  else if(/^Routing-congested|^Timing not met/.test(o.verdict)){ v.style.background="#fdecea"; v.style.color="#c0392b"; }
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
  const lim = (o.dominant_limiter||"").toLowerCase();
  const second = o.routing_overflow ? "routing congestion"
               : lim.indexOf("interconnect")>=0 ? "interconnect delay"
               : "static timing analysis";
  const queries = [["Place and route","place and route"], ["", second]];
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
    const res = await fetch("/edge/placeroute", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(body)});
    if(!res.ok) throw new Error("HTTP "+res.status);
    const r = await res.json();
    if(r.error) throw new Error(r.error);
    drawCongestion(r); drawTiming(r); showMetrics(r);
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
