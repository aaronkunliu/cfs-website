<?php
// GAA/FinFET transistor I-V + short-channel electrostatics simulator — customer-facing page.
// Heavy lifting runs on the Chip Foundry Services compute pool: this page POSTs
// the device geometry and bias to /edge/transistor (same-origin), NGINX routes
// it to the compute node, the node solves the electrostatic screening-length
// model (subthreshold swing, DIBL, Vt roll-off) plus a velocity-saturated
// charge-transport model for the I-V curves and returns JSON, and we render it
// here. Results are annotated with explanatory text pulled live from the CFS
// knowledge base (/api.php?q=).
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<title>GAA/FinFET Transistor I-V &amp; Short-Channel Simulator | Chip Foundry Services</title>
<link rel="canonical" href="https://www.chipfoundryservices.com/transistor">
<meta name="description" content="Run a GAA/FinFET transistor I-V simulation in your browser — with the governing equations, a worked example, leakage versus gate length for planar, FinFET and GAA, and the model limits.">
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
  .guide{ margin-top:20px; line-height:1.65; font-size:15px; }
  .guide h2{ font-size:19px; margin:26px 0 8px; } .guide h2:first-child{ margin-top:0; }
  .guide h3{ font-size:15px; margin:16px 0 4px; }
  .guide a{ color:#76b900; }
  .guide .katex-display{ overflow-x:auto; overflow-y:hidden; padding:4px 0; }
  .guide .tbl{ overflow-x:auto; } .guide .tbl table{ min-width:520px; margin-top:6px; }
  .guide summary{ cursor:pointer; font-weight:600; margin:8px 0; }
  .guide .chart svg{ display:block; width:100%; max-width:680px; margin:0 auto; }
  .guide .ax{ font-size:12px; color:inherit; line-height:22px; }
  .guide .legend{ display:flex; justify-content:center; flex-wrap:wrap; gap:18px; font-size:13px; }
  .guide .legend i{ display:inline-block; width:10px; height:10px; border-radius:50%; margin-right:6px; }
  .guide .byline{ font-size:12.5px; color:#a3a3a3; }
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
  <h1>GAA/FinFET Transistor I-V &amp; Short-Channel Simulator</h1>
  <p class="lede">
    Set a device geometry (gate length, body thickness, gate oxide EOT, gate architecture) and a bias
    point, then run it — the simulation runs on Chip Foundry Services servers.
    It computes the electrostatic screening length &lambda; that decides how tightly the gate controls
    the channel, the short-channel penalties that follow (subthreshold swing, DIBL, threshold roll-off),
    and a velocity-saturated charge-transport model for the full I<sub>d</sub>-V<sub>gs</sub> transfer and
    I<sub>d</sub>-V<sub>ds</sub> output curves — then reports I<sub>on</sub>/I<sub>off</sub>, transconductance,
    the CV/I intrinsic delay and a switch-quality verdict. The transistor is the switch under every AI
    accelerator. Reduced-order educational model. See also the
    <a href="/thermal">thermal</a>, <a href="/interconnect">interconnect RC</a>,
    <a href="/cmp">CMP planarization</a>, <a href="/simulate">plasma-etch</a> and
    <a href="/lithography">lithography</a> simulators and the
    <a href="/edge/">compute-pool status</a>.
  </p>

  <div class="grid">
    <!-- ============ controls ============ -->
    <form class="card" id="form" onsubmit="return false;">
      <div class="presets">
        <span class="preset" data-p="n5fin">N5 FinFET</span>
        <span class="preset" data-p="n2gaa">N2 GAA nanosheet</span>
        <span class="preset" data-p="planar">Legacy planar</span>
      </div>

      <label>Gate length L<sub>g</sub> <span class="val" id="v_lg">16 nm</span></label>
      <input type="range" id="gate_length_nm" min="5" max="100" step="1" value="16">

      <label>Body thickness / fin width <span class="val" id="v_tb">6.0 nm</span></label>
      <input type="range" id="body_thickness_nm" min="3" max="20" step="0.5" value="6">

      <label>Gate oxide EOT <span class="val" id="v_eot">1.00 nm</span></label>
      <input type="range" id="eot_nm" min="0.6" max="3" step="0.05" value="1.0">

      <label>Gate architecture <span class="val" id="v_gc">GAA nanosheet</span></label>
      <input type="range" id="gate_config" min="1" max="4" step="1" value="4">

      <label>Supply V<sub>dd</sub> <span class="val" id="v_vdd">0.75 V</span></label>
      <input type="range" id="vdd_v" min="0.4" max="1.2" step="0.05" value="0.75">

      <label>Operating gate bias V<sub>gs</sub> <span class="val" id="v_vgs">0.75 V</span></label>
      <input type="range" id="vgs_v" min="0" max="1.2" step="0.05" value="0.75">

      <label>Long-channel threshold V<sub>t0</sub> <span class="val" id="v_vt">0.30 V</span></label>
      <input type="range" id="vt0_v" min="0.1" max="0.6" step="0.01" value="0.30">

      <label>Carrier mobility <span class="val" id="v_mu">300 cm&sup2;/V&middot;s</span></label>
      <input type="range" id="mobility_cm2_vs" min="100" max="700" step="10" value="300">

      <label>Temperature <span class="val" id="v_t">25 &deg;C</span></label>
      <input type="range" id="temperature_c" min="-40" max="125" step="5" value="25">

      <button class="run" id="run">Run simulation</button>
    </form>

    <!-- ============ results ============ -->
    <div class="card">
      <div class="viz" id="viz1"><svg viewBox="0 0 600 240" id="svg1"></svg></div>
      <div class="vizcap">Transfer curve I<sub>d</sub>-V<sub>gs</sub> (log) &mdash; slope is the subthreshold swing; span is I<sub>on</sub>/I<sub>off</sub></div>
      <div class="viz" id="viz2"><svg viewBox="0 0 600 240" id="svg2"></svg></div>
      <div class="vizcap">Output family I<sub>d</sub>-V<sub>ds</sub> &mdash; triode &rarr; saturation at four gate biases</div>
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

  <section class="card guide" id="guide">
    <h2>What the simulator calculates</h2>
    <p>The model works in three steps: how tightly the gate holds the channel, what is lost when that hold weakens, and how much current flows as a result.</p>
    <h3>1. Screening length</h3>
    $$\lambda=\sqrt{\frac{\varepsilon_{\mathrm{Si}}}{G\,\varepsilon_{\mathrm{ox}}}\,t_{\mathrm{body}}\,\mathrm{EOT}}$$
    <p>\(G\) counts the gates: 1 planar, 2 FinFET, 3 tri-gate, 4 gate-all-around. The severity of short-channel effects is then \(s=e^{-L_g/(2\lambda)}\), where \(L_g\) is gate length. A small \(s\) is good.</p>
    <h3>2. Short-channel penalties</h3>
    $$\begin{aligned}SS&=\min\!\left[\ln 10\,\frac{kT}{q}\,(1+1.8s),\ 250\ \mathrm{mV/dec}\right]\\ \mathrm{DIBL}&=900\,s\ \ \mathrm{mV/V}\\ V_{t,\mathrm{eff}}&=V_{t0}-0.0007\,(T_{^\circ\mathrm{C}}-25)-0.5\,s-\mathrm{DIBL}\cdot V_{dd}\end{aligned}$$
    <p>These three are simple fits chosen to give the right trends. They are not derived from first principles or fitted to a process.</p>
    <h3>3. Current</h3>
    <p>With \(n\) equal to \(SS\) divided by its ideal value and \(\phi_t=kT/q\), an effective overdrive runs smoothly from the off state to the on state:</p>
    $$V_{\mathrm{ov}}=2n\phi_t\ln\!\left(1+e^{(V_{gs}-V_t)/(2n\phi_t)}\right)$$
    <p>Carrier velocity rises with \(\mu V_{\mathrm{ov}}/(2L_g)\) and saturates at \(v_{\mathrm{sat}}=10^5\,(298/T)^{0.87}\) m/s. Mobility \(\mu\) falls as \((300/T)^{1.5}\), with \(T\) in kelvin. Gate capacitance per area is \(C_{ox}=\varepsilon_{\mathrm{ox}}/\mathrm{EOT}\), and the intrinsic delay is \(\tau=C_{ox}L_gV_{dd}/I_{\mathrm{on}}\).</p>

    <h2>Worked example: the default device</h2>
    <p>Defaults are \(L_g=16\) nm, body 6 nm, EOT 1.0 nm, gate-all-around, \(V_{dd}=0.75\) V, \(V_{t0}=0.30\) V, 25 °C.</p>
    <ol>
      <li>\(\lambda=\sqrt{\tfrac{11.7}{4\times3.9}\times 6\times 1.0}=2.12\) nm.</li>
      <li>\(s=e^{-16/4.24}=0.023\).</li>
      <li>\(SS=59.2\times(1+1.8\times0.023)=61.6\) mV/dec.</li>
      <li>\(\mathrm{DIBL}=900\times0.023=20.7\) mV/V.</li>
      <li>\(V_{t,\mathrm{eff}}=0.30-0.012-0.016=0.273\) V.</li>
    </ol>
    <p>The simulator then reports \(I_{\mathrm{on}}=1274\) µA/µm, \(I_{\mathrm{off}}=3.5\) nA/µm, an on/off ratio near \(3.6\times10^5\) and an intrinsic delay of 0.325 ps.</p>

    <h2>What the gate architecture changes</h2>
    <p>Same device and bias, changing only the number of gates.</p>
    <div class="tbl"><table>
      <thead><tr><th>Architecture</th><th>\(\lambda\) (nm)</th><th>SS (mV/dec)</th><th>DIBL (mV/V)</th><th>\(I_{\mathrm{on}}\) (µA/µm)</th><th>\(I_{\mathrm{off}}\) (nA/µm)</th></tr></thead>
      <tbody>
        <tr><td>Planar</td><td>4.24</td><td>75.3</td><td>136.6</td><td>1591</td><td>2765</td></tr>
        <tr><td>FinFET</td><td>3.00</td><td>66.6</td><td>62.5</td><td>1400</td><td>56.9</td></tr>
        <tr><td>Tri-gate</td><td>2.45</td><td>63.2</td><td>34.3</td><td>1317</td><td>9.2</td></tr>
        <tr><td>Gate-all-around</td><td>2.12</td><td>61.6</td><td>20.7</td><td>1274</td><td>3.5</td></tr>
      </tbody>
    </table></div>
    <p>Planar shows the most on-current only because its threshold has collapsed, and it pays with roughly 780 times the leakage of gate-all-around. Compare drive at equal leakage, not at equal \(V_{t0}\).</p>

    <h2>Leakage against gate length</h2>
    <p>Off-current for three architectures, all other inputs at their defaults. The scale is logarithmic: each gridline is ten times the one below.</p>
    <div class="chart"><svg viewBox="0 0 640 350" role="img" aria-label="Off-current falls as gate length grows; gate-all-around leaks least, planar most. Values are in the table below."><line x1="70" x2="600" y1="300.0" y2="300.0" stroke="#333333"/><text x="62" y="304.0" text-anchor="end" font-size="11" fill="#a3a3a3">0.1</text><line x1="70" x2="600" y1="262.9" y2="262.9" stroke="#333333"/><text x="62" y="266.9" text-anchor="end" font-size="11" fill="#a3a3a3">1</text><line x1="70" x2="600" y1="225.7" y2="225.7" stroke="#333333"/><text x="62" y="229.7" text-anchor="end" font-size="11" fill="#a3a3a3">10</text><line x1="70" x2="600" y1="188.6" y2="188.6" stroke="#333333"/><text x="62" y="192.6" text-anchor="end" font-size="11" fill="#a3a3a3">100</text><line x1="70" x2="600" y1="151.4" y2="151.4" stroke="#333333"/><text x="62" y="155.4" text-anchor="end" font-size="11" fill="#a3a3a3">1k</text><line x1="70" x2="600" y1="114.3" y2="114.3" stroke="#333333"/><text x="62" y="118.3" text-anchor="end" font-size="11" fill="#a3a3a3">10k</text><line x1="70" x2="600" y1="77.1" y2="77.1" stroke="#333333"/><text x="62" y="81.1" text-anchor="end" font-size="11" fill="#a3a3a3">100k</text><line x1="70" x2="600" y1="40.0" y2="40.0" stroke="#333333"/><text x="62" y="44.0" text-anchor="end" font-size="11" fill="#a3a3a3">1M</text><text x="70.0" y="317" text-anchor="middle" font-size="11" fill="#a3a3a3">10</text><text x="118.2" y="317" text-anchor="middle" font-size="11" fill="#a3a3a3">12</text><text x="214.5" y="317" text-anchor="middle" font-size="11" fill="#a3a3a3">16</text><text x="310.9" y="317" text-anchor="middle" font-size="11" fill="#a3a3a3">20</text><text x="407.3" y="317" text-anchor="middle" font-size="11" fill="#a3a3a3">24</text><text x="600.0" y="317" text-anchor="middle" font-size="11" fill="#a3a3a3">32</text><line x1="70" x2="600" y1="188.6" y2="188.6" stroke="#a3a3a3" stroke-dasharray="5 4"/><polyline fill="none" stroke="#3987e5" stroke-width="2" points="70.0,66.8 118.2,86.3 214.5,135.0 310.9,179.8 407.3,213.5 600.0,253.6"/><circle cx="70.0" cy="66.8" r="4.5" fill="#3987e5" stroke="#141414" stroke-width="2"><title>Planar, 10 nm: 190,292 nA/um</title></circle><circle cx="118.2" cy="86.3" r="4.5" fill="#3987e5" stroke="#141414" stroke-width="2"><title>Planar, 12 nm: 56,663 nA/um</title></circle><circle cx="214.5" cy="135.0" r="4.5" fill="#3987e5" stroke="#141414" stroke-width="2"><title>Planar, 16 nm: 2,765 nA/um</title></circle><circle cx="310.9" cy="179.8" r="4.5" fill="#3987e5" stroke="#141414" stroke-width="2"><title>Planar, 20 nm: 172.3 nA/um</title></circle><circle cx="407.3" cy="213.5" r="4.5" fill="#3987e5" stroke="#141414" stroke-width="2"><title>Planar, 24 nm: 21.28 nA/um</title></circle><circle cx="600.0" cy="253.6" r="4.5" fill="#3987e5" stroke="#141414" stroke-width="2"><title>Planar, 32 nm: 1.776 nA/um</title></circle><polyline fill="none" stroke="#d95926" stroke-width="2" points="70.0,107.3 118.2,141.5 214.5,197.7 310.9,233.1 407.3,253.9 600.0,273.2"/><circle cx="70.0" cy="107.3" r="4.5" fill="#d95926" stroke="#141414" stroke-width="2"><title>FinFET, 10 nm: 15,394 nA/um</title></circle><circle cx="118.2" cy="141.5" r="4.5" fill="#d95926" stroke="#141414" stroke-width="2"><title>FinFET, 12 nm: 1,845 nA/um</title></circle><circle cx="214.5" cy="197.7" r="4.5" fill="#d95926" stroke="#141414" stroke-width="2"><title>FinFET, 16 nm: 56.91 nA/um</title></circle><circle cx="310.9" cy="233.1" r="4.5" fill="#d95926" stroke="#141414" stroke-width="2"><title>FinFET, 20 nm: 6.33 nA/um</title></circle><circle cx="407.3" cy="253.9" r="4.5" fill="#d95926" stroke="#141414" stroke-width="2"><title>FinFET, 24 nm: 1.74 nA/um</title></circle><circle cx="600.0" cy="273.2" r="4.5" fill="#d95926" stroke="#141414" stroke-width="2"><title>FinFET, 32 nm: 0.526 nA/um</title></circle><polyline fill="none" stroke="#199e70" stroke-width="2" points="70.0,168.9 118.2,202.5 214.5,242.4 310.9,261.1 407.3,270.1 600.0,278.0"/><circle cx="70.0" cy="168.9" r="4.5" fill="#199e70" stroke="#141414" stroke-width="2"><title>Gate-all-around, 10 nm: 338.1 nA/um</title></circle><circle cx="118.2" cy="202.5" r="4.5" fill="#199e70" stroke="#141414" stroke-width="2"><title>Gate-all-around, 12 nm: 42.3 nA/um</title></circle><circle cx="214.5" cy="242.4" r="4.5" fill="#199e70" stroke="#141414" stroke-width="2"><title>Gate-all-around, 16 nm: 3.547 nA/um</title></circle><circle cx="310.9" cy="261.1" r="4.5" fill="#199e70" stroke="#141414" stroke-width="2"><title>Gate-all-around, 20 nm: 1.117 nA/um</title></circle><circle cx="407.3" cy="270.1" r="4.5" fill="#199e70" stroke="#141414" stroke-width="2"><title>Gate-all-around, 24 nm: 0.639 nA/um</title></circle><circle cx="600.0" cy="278.0" r="4.5" fill="#199e70" stroke="#141414" stroke-width="2"><title>Gate-all-around, 32 nm: 0.39 nA/um</title></circle><foreignObject x="4" y="4" width="260" height="30"><div xmlns="http://www.w3.org/1999/xhtml" class="ax">\(I_{\mathrm{off}}\) (nA/µm)</div></foreignObject><foreignObject x="200" y="322" width="270" height="28"><div xmlns="http://www.w3.org/1999/xhtml" class="ax" style="text-align:center">Gate length \(L_g\) (nm)</div></foreignObject></svg><div class="legend"><span><i style="background:#3987e5"></i>Planar</span><span><i style="background:#d95926"></i>FinFET</span><span><i style="background:#199e70"></i>Gate-all-around</span></div></div>
    <p>The dashed line marks 100 nA/µm, above which the simulator calls a device leakage-limited. Planar stays under it only from a point between 20 and 24 nm upward, FinFET from a point between 12 and 16 nm, and gate-all-around from a point between 10 and 12 nm.</p>
    <details><summary>Show the chart values (off-current, nA/µm)</summary><div class="tbl"><table><thead><tr><th>Gate length</th><th>Planar</th><th>FinFET</th><th>Gate-all-around</th></tr></thead><tbody><tr><td>10 nm</td><td>190,292</td><td>15,394</td><td>338</td></tr><tr><td>12 nm</td><td>56,663</td><td>1,845</td><td>42.3</td></tr><tr><td>16 nm</td><td>2,765</td><td>56.9</td><td>3.55</td></tr><tr><td>20 nm</td><td>172</td><td>6.33</td><td>1.12</td></tr><tr><td>24 nm</td><td>21.3</td><td>1.74</td><td>0.64</td></tr><tr><td>32 nm</td><td>1.78</td><td>0.53</td><td>0.39</td></tr></tbody></table></div></details>

    <h2>Three things to try</h2>
    <ul>
      <li><b>Heat it.</b> Raise temperature from 25 to 125 °C. SS goes from 61.6 to 82.3 mV/dec and off-current from 3.5 to 348 nA/µm, about 98 times more. On-current falls from 1274 to 1080 µA/µm at this 0.75 V supply, because carriers move more slowly when hot. At 0.45 V it rises instead, because the threshold drop matters more.</li>
      <li><b>Thin the body.</b> Going from 8 nm to 5 nm cuts off-current from 9.2 to 2.2 nA/µm.</li>
      <li><b>Shorten the gate.</b> At 12 nm the gate-all-around device still reads as well behaved (42 nA/µm), but a FinFET leaks 1,845 nA/µm.</li>
    </ul>

    <h2>Limits of this model</h2>
    <ul>
      <li>No source-to-drain tunnelling, quantum confinement, series resistance, strain or process variation.</li>
      <li>Below about 10 to 12 nm gate length, read the results as direction only. The fits can give negative thresholds and leakage values no working device would have.</li>
      <li>Current is per micrometre of effective width. It does not count fins or sheets, or their footprint.</li>
      <li>The delay is intrinsic. It leaves out parasitic and wire capacitance, so real gates are slower. See <a href="/interconnect">interconnect RC</a>.</li>
      <li>The preset names are illustrative device styles, not data from any foundry node.</li>
      <li>Educational estimates only. Do not use them for design sign-off.</li>
    </ul>

    <h2>Questions</h2>
    <details><summary>Why can SS not fall below about 59 mV/dec at room temperature?</summary><p>In a conventional transistor, carriers cross a thermal energy barrier. That sets a floor of \(\ln 10\cdot kT/q\), which is 59.2 mV per decade at 25 °C.</p></details>
    <details><summary>What is DIBL?</summary><p>Drain-induced barrier lowering: the drain voltage lowers the source barrier, so the threshold drops as drain voltage rises.</p></details>
    <details><summary>Why do more gates help?</summary><p>Gates on more sides of a thin body take control of the channel away from the drain. In the model this is the \(G\) in the screening length.</p></details>
    <p class="byline">Published by Chip Foundry Services LLC. Figures are this simulator's own outputs on 22 December 2026. Found an error? <a href="/contact/">Contact us</a>.</p>
      <h2>About the Author</h2>
      <p><b>Kun Liu</b>, Chief Executive Officer, Chip Foundry Services LLC. He earned a four-year bachelor's degree in Automation from Harbin University of Science and Technology and has worked in the semiconductor industry for more than 22 years, from 2004 to 2026.</p>
      <p>Kun Liu writes and oversees the technical content on this site, drawing on more than two decades of hands-on work in the semiconductor industry.</p>
  </section>

  <div class="api">
    <b>Developer API</b> — same simulation over HTTP:
    <pre>curl -X POST https://www.chipfoundryservices.com/edge/transistor \
  -H "Content-Type: application/json" \
  -d '{"gate_length_nm":16,"body_thickness_nm":6,"eot_nm":1.0,"gate_config":4,
       "vdd_v":0.75,"vgs_v":0.75,"vt0_v":0.30,"mobility_cm2_vs":300,"temperature_c":25}'</pre>
    Returns JSON with <code>outputs</code> (natural_length_nm, ideality_n, subthreshold_swing_mv_dec,
    dibl_mv_v, vt_long_v, vt_eff_v, overdrive_v, ion_ua_um, ioff_na_um, ion_ioff_ratio,
    transconductance_us_um, gate_cap_ff_um2, intrinsic_delay_ps, carrier_mobility_cm2_vs, verdict), the
    full <code>profile</code> (121-point <code>transfer</code> curve, four-bias <code>output</code>
    family, <code>geometry</code>), the serving <code>node</code>, and <code>compute_ms</code>.
  </div>
</div>

<script>
const $ = id => document.getElementById(id);
const fields = ["gate_length_nm","body_thickness_nm","eot_nm","gate_config","vdd_v","vgs_v","vt0_v","mobility_cm2_vs","temperature_c"];
const units  = {gate_length_nm:" nm", body_thickness_nm:" nm", eot_nm:" nm", gate_config:"", vdd_v:" V", vgs_v:" V", vt0_v:" V", mobility_cm2_vs:" cm\u00b2/V\u00b7s", temperature_c:" \u00b0C"};
const labels = {gate_length_nm:"v_lg", body_thickness_nm:"v_tb", eot_nm:"v_eot", gate_config:"v_gc", vdd_v:"v_vdd", vgs_v:"v_vgs", vt0_v:"v_vt", mobility_cm2_vs:"v_mu", temperature_c:"v_t"};
const gateNames = {1:"Planar", 2:"FinFET", 3:"Tri-gate", 4:"GAA nanosheet"};

function syncLabels(){
  for(const f of fields){
    let v = $(f).value;
    if(f==="gate_config"){ $(labels[f]).textContent = gateNames[parseInt(v,10)] || v; continue; }
    else if(f==="body_thickness_nm") v = parseFloat(v).toFixed(1);
    else if(f==="eot_nm") v = parseFloat(v).toFixed(2);
    else if(f==="vdd_v"||f==="vgs_v") v = parseFloat(v).toFixed(2);
    else if(f==="vt0_v") v = parseFloat(v).toFixed(2);
    $(labels[f]).textContent = v + units[f];
  }
}
fields.forEach(f => $(f).addEventListener("input", syncLabels));
syncLabels();

const presets = {
  n5fin:  {gate_length_nm:16, body_thickness_nm:6,  eot_nm:0.9, gate_config:2, vdd_v:0.75, vgs_v:0.75, vt0_v:0.30, mobility_cm2_vs:300, temperature_c:25},
  n2gaa:  {gate_length_nm:12, body_thickness_nm:5,  eot_nm:0.8, gate_config:4, vdd_v:0.70, vgs_v:0.70, vt0_v:0.28, mobility_cm2_vs:320, temperature_c:25},
  planar: {gate_length_nm:45, body_thickness_nm:12, eot_nm:1.4, gate_config:1, vdd_v:1.00, vgs_v:1.00, vt0_v:0.35, mobility_cm2_vs:450, temperature_c:25},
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

// ---- viz 1: Id-Vgs transfer curve on a log current axis ----
function drawTransfer(r){
  const tr = r.profile.transfer;          // [[vg, id_uA_um], ...]
  const o = r.outputs, inp = r.inputs;
  const VW=600, VH=240, padL=62, padR=18, padT=20, padB=36;
  const vgmax = inp.vdd_v;
  let idmax = 0; for(const p of tr) if(p[1] > idmax) idmax = p[1];
  const floor = Math.max(idmax * 1e-7, 1e-7);
  let lmin = Infinity, lmax = -Infinity;
  for(const p of tr){ const L = Math.log10(Math.max(p[1], floor)); if(L<lmin) lmin=L; if(L>lmax) lmax=L; }
  lmin = Math.floor(lmin); lmax = Math.ceil(lmax);
  if(lmax - lmin < 1) lmax = lmin + 1;
  const X = vg => padL + (vg/vgmax) * (VW-padL-padR);
  const Y = L => padT + (1 - (L-lmin)/(lmax-lmin)) * (VH-padT-padB);
  const parts = [];
  // decade gridlines + labels
  for(let L=lmin; L<=lmax; L++){
    const y = Y(L);
    parts.push(`<line x1="${padL}" y1="${y.toFixed(1)}" x2="${VW-padR}" y2="${y.toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${(padL-6).toFixed(1)}" y="${(y+3).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="end">${fmtSig(Math.pow(10,L))}</text>`);
  }
  // axes
  parts.push(`<line x1="${padL}" y1="${padT}" x2="${padL}" y2="${VH-padB}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${padL}" y1="${VH-padB}" x2="${VW-padR}" y2="${VH-padB}" stroke="#c3c9d2" stroke-width="1"/>`);
  // Vt (effective) marker
  const vt = o.vt_eff_v;
  if(vt > 0 && vt < vgmax){
    const xv = X(vt);
    parts.push(`<line x1="${xv.toFixed(1)}" y1="${padT}" x2="${xv.toFixed(1)}" y2="${VH-padB}" stroke="#9a6b00" stroke-width="1.1" stroke-dasharray="5 3"/>`);
    parts.push(`<text x="${(xv+3).toFixed(1)}" y="${(padT+10).toFixed(1)}" fill="#9a6b00" font-size="10">V&#116; ${fmt(vt,2)} V</text>`);
  }
  // transfer curve
  let dl = ""; tr.forEach((p,i)=>{ dl += (i?"L":"M") + X(p[0]).toFixed(1) + " " + Y(Math.log10(Math.max(p[1],floor))).toFixed(1) + " "; });
  parts.push(`<path d="${dl}" fill="none" stroke="#07C160" stroke-width="2.2"/>`);
  // operating point at Vgs
  const vgop = Math.min(inp.vgs_v, vgmax);
  // interpolate id at vgop
  let idop = tr[tr.length-1][1];
  for(let i=1;i<tr.length;i++){ if(tr[i][0] >= vgop){ const a=tr[i-1], b=tr[i]; const f=(vgop-a[0])/((b[0]-a[0])||1); idop=a[1]+f*(b[1]-a[1]); break; } }
  const ox = X(vgop), oy = Y(Math.log10(Math.max(idop,floor)));
  parts.push(`<circle cx="${ox.toFixed(1)}" cy="${oy.toFixed(1)}" r="4" fill="#0a7a43"/>`);
  // Ion / Ioff callouts
  parts.push(`<text x="${(VW-padR-4).toFixed(1)}" y="${(Y(Math.log10(Math.max(o.ion_ua_um,floor)))-6).toFixed(1)}" fill="#0a7a43" font-size="10" text-anchor="end">I&#111;n ${fmt(o.ion_ua_um,0)} &micro;A/&micro;m</text>`);
  parts.push(`<text x="${(padL+6).toFixed(1)}" y="${(Y(Math.log10(Math.max(o.ioff_na_um/1000,floor)))-5).toFixed(1)}" fill="#c0392b" font-size="10">I&#111;ff ${fmtSig(o.ioff_na_um)} nA/&micro;m</text>`);
  // axis labels
  parts.push(`<text x="${((padL+VW-padR)/2).toFixed(1)}" y="${(VH-6).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle">gate voltage V&#103;&#115; (V) &middot; V&#100;&#115; = ${fmt(vgmax,2)} V</text>`);
  parts.push(`<text x="14" y="${((padT+VH-padB)/2).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle" transform="rotate(-90 14 ${((padT+VH-padB)/2).toFixed(1)})">I&#100; (&micro;A/&micro;m, log)</text>`);
  $("viz1").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg1">'+parts.join("")+'</svg>';
}

// ---- viz 2: Id-Vds output family (linear) ----
function drawOutput(r){
  const fam = r.profile.output;           // [{vgs, points:[[vd, id]]}]
  const inp = r.inputs;
  const VW=600, VH=240, padL=62, padR=96, padT=18, padB=36;
  const vdmax = inp.vdd_v;
  let idmax = 0; for(const c of fam) for(const p of c.points) if(p[1] > idmax) idmax = p[1];
  idmax = (idmax * 1.06) || 1;
  const X = vd => padL + (vd/vdmax) * (VW-padL-padR);
  const Y = id => padT + (1 - id/idmax) * (VH-padT-padB);
  const colors = ["#bcd0ec","#7aa5db","#3f78c4","#c0392b"];   // low->high Vgs (hottest red)
  const parts = [];
  // axes
  parts.push(`<line x1="${padL}" y1="${padT}" x2="${padL}" y2="${VH-padB}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${padL}" y1="${VH-padB}" x2="${VW-padR}" y2="${VH-padB}" stroke="#c3c9d2" stroke-width="1"/>`);
  // y ticks
  parts.push(`<text x="${(padL-6).toFixed(1)}" y="${(padT+6).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="end">${fmt(idmax,0)}</text>`);
  parts.push(`<text x="${(padL-6).toFixed(1)}" y="${(VH-padB).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="end">0</text>`);
  // legend header
  parts.push(`<text x="${(VW-padR+10).toFixed(1)}" y="${(padT+8).toFixed(1)}" fill="#6b7280" font-size="10">V&#103;&#115; (V)</text>`);
  fam.forEach((c,ci)=>{
    let d = ""; c.points.forEach((p,i)=>{ d += (i?"L":"M") + X(p[0]).toFixed(1) + " " + Y(p[1]).toFixed(1) + " "; });
    parts.push(`<path d="${d}" fill="none" stroke="${colors[ci%colors.length]}" stroke-width="2"/>`);
    const ly = padT + 22 + ci*17;
    parts.push(`<line x1="${(VW-padR+10).toFixed(1)}" y1="${ly.toFixed(1)}" x2="${(VW-padR+28).toFixed(1)}" y2="${ly.toFixed(1)}" stroke="${colors[ci%colors.length]}" stroke-width="2.4"/>`);
    parts.push(`<text x="${(VW-padR+32).toFixed(1)}" y="${(ly+3).toFixed(1)}" fill="#6b7280" font-size="10">${fmt(c.vgs,2)}</text>`);
  });
  // axis labels
  parts.push(`<text x="${((padL+VW-padR)/2).toFixed(1)}" y="${(VH-6).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle">drain voltage V&#100;&#115; (V)</text>`);
  parts.push(`<text x="14" y="${((padT+VH-padB)/2).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle" transform="rotate(-90 14 ${((padT+VH-padB)/2).toFixed(1)})">I&#100; (&micro;A/&micro;m)</text>`);
  $("viz2").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg2">'+parts.join("")+'</svg>';
}

function showMetrics(r){
  const o = r.outputs, g = r.profile.geometry;
  const ratio = (o.ion_ioff_ratio == null) ? "&infin;" : fmt(o.ion_ioff_ratio,0);
  const delay = (o.intrinsic_delay_ps == null) ? "&mdash;" : fmt(o.intrinsic_delay_ps,3)+" ps";
  const rows = [
    ["Gate architecture", g.config_name],
    ["Screening length &lambda;", fmt(o.natural_length_nm,2)+" nm"],
    ["Subthreshold swing SS", fmt(o.subthreshold_swing_mv_dec,1)+" mV/dec"],
    ["DIBL", fmt(o.dibl_mv_v,1)+" mV/V"],
    ["Ideality n", fmt(o.ideality_n,3)],
    ["Long-channel V&#116;", fmt(o.vt_long_v,3)+" V"],
    ["Effective V&#116; (at V&#100;&#100;)", fmt(o.vt_eff_v,3)+" V"],
    ["Gate overdrive", fmt(o.overdrive_v,3)+" V"],
    ["I&#111;n", fmt(o.ion_ua_um,1)+" &micro;A/&micro;m"],
    ["I&#111;ff", fmtSig(o.ioff_na_um)+" nA/&micro;m"],
    ["I&#111;n / I&#111;ff", ratio],
    ["Transconductance g&#109;", fmt(o.transconductance_us_um,1)+" &micro;S/&micro;m"],
    ["Gate cap C&#111;&#120;", fmt(o.gate_cap_ff_um2,2)+" fF/&micro;m&sup2;"],
    ["Intrinsic delay CV/I", delay],
    ["Carrier mobility (at T)", fmt(o.carrier_mobility_cm2_vs,0)+" cm&sup2;/V&middot;s"],
  ];
  $("metrics").innerHTML = "<thead><tr><th>Metric</th><th style='text-align:right'>Value</th></tr></thead><tbody>"
    + rows.map(x=>`<tr><td>${x[0]}</td><td class="num">${x[1]}</td></tr>`).join("") + "</tbody>";

  const v = $("verdict");
  v.style.display = "block";
  v.textContent = "Result: " + o.verdict;
  if(/well-behaved/.test(o.verdict)){ v.style.background="#e7f7ee"; v.style.color="#0a7a43"; }
  else if(/leakage-limited/.test(o.verdict)){ v.style.background="#fdecea"; v.style.color="#c0392b"; }
  else if(/weak gate control/.test(o.verdict)){ v.style.background="#fbe9e0"; v.style.color="#b4531a"; }
  else { v.style.background="#fff6e6"; v.style.color="#9a6b00"; }

  $("nodeline").innerHTML = `Computed on <b>professional Chip Foundry Services</b> compute in ${fmt(r.compute_ms,0)} ms &middot; ${r.steps} integration steps &middot; <span style="opacity:.8">${r.model}</span>`;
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
  const second = /leakage/.test(o.verdict) ? "leakage" : (r.inputs.gate_config >= 4 ? "GAA" : "FinFET");
  const queries = [["Transistor","transistor"], ["", second]];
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
    const res = await fetch("/edge/transistor", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(body)});
    if(!res.ok) throw new Error("HTTP "+res.status);
    const r = await res.json();
    if(r.error) throw new Error(r.error);
    drawTransfer(r); drawOutput(r); showMetrics(r);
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
<script src="/assets/cfs-v2.js?v=4" defer></script><script>document.addEventListener("DOMContentLoaded",function(){if(window.renderMathInElement)renderMathInElement(document.getElementById("guide"),{delimiters:[{left:"$$",right:"$$",display:true},{left:"\\(",right:"\\)",display:false}],throwOnError:false});});</script><script>(function(){var h=document.getElementById('cfs2Hdr'),b=document.getElementById('cfs2Menu');if(h&&b)b.addEventListener('click',function(){var o=h.classList.toggle('open');b.setAttribute('aria-expanded',o?'true':'false');});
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
