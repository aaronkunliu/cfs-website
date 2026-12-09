<?php
// Chip thermal + hotspot junction-temperature simulator — customer-facing page.
// Heavy lifting runs on the Chip Foundry Services compute pool: this page POSTs
// the die/power/cooling parameters to /edge/thermal (same-origin), NGINX routes
// it to the compute node, the node solves the self-consistent thermal-resistance
// stack (temperature-dependent silicon conductivity) plus the hotspot spreading
// model and returns JSON, and we render it here. Results are annotated with
// explanatory text pulled live from the CFS knowledge base (/api.php?q=).
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<title>Chip Thermal &amp; Junction Temperature Simulator | CFS</title>
<meta name="description" content="Simulate chip junction temperature, thermal resistance, silicon conductivity, hotspot spreading, cooling limits, and throttling risk online for free.">
<meta name="keywords" content="chip thermal simulator, junction temperature calculator, semiconductor thermal analysis, chip hotspot simulation, thermal resistance calculator">
<link rel="canonical" href="https://www.chipfoundryservices.com/thermal">
<meta property="og:type" content="website"><meta property="og:site_name" content="Chip Foundry Services">
<meta property="og:title" content="Chip Thermal &amp; Junction Temperature Simulator">
<meta property="og:description" content="Model chip hotspots, junction temperature, thermal resistance, cooling limits, and throttling risk online.">
<meta property="og:url" content="https://www.chipfoundryservices.com/thermal"><meta property="og:image" content="https://www.chipfoundryservices.com/og-image.png">
<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="Chip Thermal &amp; Junction Temperature Simulator"><meta name="twitter:description" content="Free online semiconductor thermal and hotspot simulator."><meta name="twitter:image" content="https://www.chipfoundryservices.com/og-image.png">
<script type="application/ld+json">{"@context":"https://schema.org","@type":"SoftwareApplication","name":"Chip Thermal and Junction Temperature Simulator","url":"https://www.chipfoundryservices.com/thermal","applicationCategory":"EngineeringApplication","operatingSystem":"Web browser","description":"Online chip thermal, hotspot, and junction-temperature simulator.","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"publisher":{"@type":"Organization","name":"Chip Foundry Services LLC","url":"https://www.chipfoundryservices.com/"}}</script>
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
  <h1>Chip Thermal &amp; Hotspot Junction-Temperature Simulator</h1>
  <p class="lede">
    Set a die power, geometry and cooling stack and run it — the simulation executes on the
    Chip Foundry Services distributed compute pool and solves the self-consistent junction-to-ambient
    thermal-resistance ladder (with temperature-dependent silicon conductivity), then adds a
    hotspot-spreading model to find the peak junction temperature, the thermal margin against
    T<sub>j,max</sub>, and whether the part throttles. Power density, not transistor count, now sets
    the cooling budget. Reduced-order educational model. See also the
    <a href="/interconnect">interconnect RC</a>, <a href="/cmp">CMP planarization</a>,
    <a href="/simulate">plasma-etch</a> and <a href="/lithography">lithography</a> simulators and the
    <a href="/edge/">compute-pool status</a>.
  </p>

  <div class="grid">
    <!-- ============ controls ============ -->
    <form class="card" id="form" onsubmit="return false;">
      <div class="presets">
        <span class="preset" data-p="gpu">700 W GPU</span>
        <span class="preset" data-p="mobile">Mobile SoC</span>
        <span class="preset" data-p="liquid">Liquid-metal TIM</span>
      </div>

      <label>Die power (TDP) <span class="val" id="v_p">300 W</span></label>
      <input type="range" id="die_power_w" min="1" max="1500" step="1" value="300">

      <label>Die size (edge) <span class="val" id="v_d">20 mm</span></label>
      <input type="range" id="die_size_mm" min="2" max="40" step="0.5" value="20">

      <label>Die thickness <span class="val" id="v_th">250 &micro;m</span></label>
      <input type="range" id="die_thickness_um" min="20" max="800" step="10" value="250">

      <label>Hotspot power fraction <span class="val" id="v_hp">25 %</span></label>
      <input type="range" id="hotspot_power_frac" min="0" max="0.7" step="0.01" value="0.25">

      <label>Hotspot area fraction <span class="val" id="v_ha">5 %</span></label>
      <input type="range" id="hotspot_area_frac" min="0.002" max="0.6" step="0.002" value="0.05">

      <label>TIM conductivity <span class="val" id="v_tk">5.0 W/m&middot;K</span></label>
      <input type="range" id="tim_conductivity_w_mk" min="0.5" max="80" step="0.5" value="5.0">

      <label>Heatsink resistance <span class="val" id="v_hs">0.15 &deg;C/W</span></label>
      <input type="range" id="heatsink_resistance_c_w" min="0.02" max="3" step="0.01" value="0.15">

      <label>Ambient temperature <span class="val" id="v_a">25 &deg;C</span></label>
      <input type="range" id="ambient_c" min="5" max="60" step="1" value="25">

      <button class="run" id="run">Run simulation</button>
    </form>

    <!-- ============ results ============ -->
    <div class="card">
      <div class="viz" id="viz1"><svg viewBox="0 0 600 240" id="svg1"></svg></div>
      <div class="vizcap">Junction-to-ambient stack &mdash; band height &prop; thermal resistance, colored by temperature</div>
      <div class="viz" id="viz2"><svg viewBox="0 0 600 240" id="svg2"></svg></div>
      <div class="vizcap">Lateral junction temperature &mdash; hotspot peak vs the T<sub>j,max</sub> limit</div>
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
    <pre>curl -X POST https://www.chipfoundryservices.com/edge/thermal \
  -H "Content-Type: application/json" \
  -d '{"die_power_w":300,"die_size_mm":20,"die_thickness_um":250,
       "hotspot_power_frac":0.25,"hotspot_area_frac":0.05,
       "tim_conductivity_w_mk":5.0,"heatsink_resistance_c_w":0.15,"ambient_c":25}'</pre>
    Returns JSON with <code>outputs</code> (junction-to-ambient resistance, silicon/TIM/heatsink
    resistances, temperature-dependent silicon conductivity, uniform and hotspot junction
    temperature, hotspot delta, average and peak power density, thermal margin, verdict), the full
    <code>profile</code> (per-layer resistance stack, 181-point lateral temperature profile, geometry),
    the serving <code>node</code>, and <code>compute_ms</code>.
  </div>
</div>

<script>
const $ = id => document.getElementById(id);
const fields = ["die_power_w","die_size_mm","die_thickness_um","hotspot_power_frac","hotspot_area_frac","tim_conductivity_w_mk","heatsink_resistance_c_w","ambient_c"];
const units  = {die_power_w:" W", die_size_mm:" mm", die_thickness_um:" \u00b5m", hotspot_power_frac:" %", hotspot_area_frac:" %", tim_conductivity_w_mk:" W/m\u00b7K", heatsink_resistance_c_w:" \u00b0C/W", ambient_c:" \u00b0C"};
const labels = {die_power_w:"v_p", die_size_mm:"v_d", die_thickness_um:"v_th", hotspot_power_frac:"v_hp", hotspot_area_frac:"v_ha", tim_conductivity_w_mk:"v_tk", heatsink_resistance_c_w:"v_hs", ambient_c:"v_a"};

function syncLabels(){
  for(const f of fields){
    let v = $(f).value;
    if(f==="die_size_mm") v = parseFloat(v).toFixed(1);
    else if(f==="hotspot_power_frac") v = Math.round(parseFloat(v)*100);
    else if(f==="hotspot_area_frac") v = (parseFloat(v)*100).toFixed(1);
    else if(f==="tim_conductivity_w_mk") v = parseFloat(v).toFixed(1);
    else if(f==="heatsink_resistance_c_w") v = parseFloat(v).toFixed(2);
    $(labels[f]).textContent = v + units[f];
  }
}
fields.forEach(f => $(f).addEventListener("input", syncLabels));
syncLabels();

const presets = {
  gpu:    {die_power_w:700, die_size_mm:26, die_thickness_um:250, hotspot_power_frac:0.35, hotspot_area_frac:0.05, tim_conductivity_w_mk:5.0,  heatsink_resistance_c_w:0.15, ambient_c:25},
  mobile: {die_power_w:6,   die_size_mm:8,  die_thickness_um:100, hotspot_power_frac:0.30, hotspot_area_frac:0.04, tim_conductivity_w_mk:3.0,  heatsink_resistance_c_w:1.2,  ambient_c:30},
  liquid: {die_power_w:550, die_size_mm:24, die_thickness_um:200, hotspot_power_frac:0.30, hotspot_area_frac:0.05, tim_conductivity_w_mk:40.0, heatsink_resistance_c_w:0.05, ambient_c:20},
};
document.querySelectorAll(".preset").forEach(el=>{
  el.onclick = () => { const p = presets[el.dataset.p]; for(const k in p) $(k).value = p[k]; syncLabels(); run(); };
});

function fmt(n, d=1){ return Number(n).toLocaleString(undefined,{maximumFractionDigits:d}); }

// heat colormap: cool (blue) -> hot (red)
function heatColor(t, tmin, tmax){
  let f = (t - tmin) / Math.max(tmax - tmin, 1e-6);
  f = Math.max(0, Math.min(1, f));
  const hue = 210 - 210*f;                 // 210=blue -> 0=red
  return `hsl(${hue.toFixed(0)},72%,${(56 - 10*f).toFixed(0)}%)`;
}

// ---- viz 1: junction-to-ambient thermal-resistance stack ----
function drawStack(r){
  const st = r.profile.stack;              // [{layer,r_c_w,top_c,bot_c,drop_c}] top->bottom
  const o = r.outputs, inp = r.inputs;
  const amb = inp.ambient_c;
  const Tj = o.junction_temp_uniform_c, Thot = o.junction_temp_hotspot_c;
  const tmin = amb, tmax = Math.max(Thot, o.tj_max_c);
  const VW=600, VH=240, padT=30, padB=18;
  const colX=150, colW=190, colH=VH-padT-padB;
  let Rtot = 0; for(const l of st) Rtot += l.r_c_w;
  const parts = [];
  // junction / hotspot headline
  parts.push(`<text x="${colX-14}" y="${(padT-12).toFixed(1)}" fill="#e08a3c" font-size="11" text-anchor="end">hotspot ${fmt(Thot,1)} &deg;C</text>`);
  parts.push(`<text x="${(colX+colW/2).toFixed(1)}" y="${(padT-12).toFixed(1)}" fill="#c0392b" font-size="12" font-weight="bold" text-anchor="middle">Junction ${fmt(Tj,1)} &deg;C</text>`);
  let y = padT;
  for(const l of st){
    const h = Math.max(colH * (l.r_c_w / Rtot), 20);
    const midT = (l.top_c + l.bot_c)/2;
    parts.push(`<rect x="${colX}" y="${y.toFixed(1)}" width="${colW}" height="${h.toFixed(1)}" fill="${heatColor(midT,tmin,tmax)}" stroke="#5b6470" stroke-width="1"/>`);
    parts.push(`<text x="${(colX-14).toFixed(1)}" y="${(y+h/2-2).toFixed(1)}" fill="#16181d" font-size="12" font-weight="bold" text-anchor="end">${l.layer}</text>`);
    parts.push(`<text x="${(colX-14).toFixed(1)}" y="${(y+h/2+12).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="end">R = ${fmt(l.r_c_w,3)} &deg;C/W</text>`);
    parts.push(`<text x="${(colX+colW/2).toFixed(1)}" y="${(y+h/2+4).toFixed(1)}" fill="#fff" font-size="12" font-weight="bold" text-anchor="middle" style="paint-order:stroke;stroke:#00000055;stroke-width:2px">&Delta;${fmt(l.drop_c,1)} &deg;C</text>`);
    parts.push(`<line x1="${colX+colW}" y1="${y.toFixed(1)}" x2="${(colX+colW+10)}" y2="${y.toFixed(1)}" stroke="#c3c9d2"/>`);
    parts.push(`<text x="${(colX+colW+14).toFixed(1)}" y="${(y+4).toFixed(1)}" fill="#6b7280" font-size="10">${fmt(l.top_c,1)} &deg;C</text>`);
    y += h;
  }
  parts.push(`<line x1="${colX+colW}" y1="${y.toFixed(1)}" x2="${(colX+colW+10)}" y2="${y.toFixed(1)}" stroke="#c3c9d2"/>`);
  parts.push(`<text x="${(colX+colW+14).toFixed(1)}" y="${(y+4).toFixed(1)}" fill="#1f6fb3" font-size="10">${fmt(amb,1)} &deg;C ambient</text>`);
  parts.push(`<text x="${(colX+colW/2).toFixed(1)}" y="${(y+15).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">R&#8322;&#8320; = ${fmt(o.thermal_resistance_ja_c_w,3)} &deg;C/W &middot; ${fmt(r.inputs.die_power_w,0)} W &middot; q&#772; = ${fmt(o.avg_power_density_w_cm2,0)} W/cm&sup2;</text>`);
  $("viz1").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg1">'+parts.join("")+'</svg>';
}

// ---- viz 2: lateral junction temperature profile with hotspot ----
function drawLateral(r){
  const lat = r.profile.lateral;           // [[x_mm, temp_c], ...]
  const o = r.outputs, inp = r.inputs;
  const xmin = lat[0][0], xmax = lat[lat.length-1][0];
  const tpeak = o.junction_temp_hotspot_c, tuni = o.junction_temp_uniform_c, tjm = o.tj_max_c;
  const vhi = Math.max(tpeak, tjm) * 1.04;
  const vlo = Math.min(tuni, tjm) - Math.max(4, (vhi - Math.min(tuni,tjm))*0.10);
  const VW=600, VH=240, padL=54, padR=16, padT=22, padB=34;
  const X = x => padL + (x-xmin)/(xmax-xmin) * (VW-padL-padR);
  const Y = v => padT + (1 - (v-vlo)/(vhi-vlo)) * (VH-padT-padB);
  const parts = [];
  // axes
  parts.push(`<line x1="${padL}" y1="${padT}" x2="${padL}" y2="${VH-padB}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${padL}" y1="${VH-padB}" x2="${VW-padR}" y2="${VH-padB}" stroke="#c3c9d2" stroke-width="1"/>`);
  // filled area under the curve
  let d = "M " + X(lat[0][0]).toFixed(1) + " " + Y(vlo).toFixed(1) + " ";
  lat.forEach(p => { d += "L " + X(p[0]).toFixed(1) + " " + Y(p[1]).toFixed(1) + " "; });
  d += "L " + X(lat[lat.length-1][0]).toFixed(1) + " " + Y(vlo).toFixed(1) + " Z";
  parts.push(`<path d="${d}" fill="#fdecea" stroke="none"/>`);
  // curve
  let dl = ""; lat.forEach((p,i) => { dl += (i?"L":"M") + X(p[0]).toFixed(1) + " " + Y(p[1]).toFixed(1) + " "; });
  parts.push(`<path d="${dl}" fill="none" stroke="#c0392b" stroke-width="2.2"/>`);
  // Tj,max limit line
  if(tjm >= vlo && tjm <= vhi){
    const yl = Y(tjm);
    parts.push(`<line x1="${padL}" y1="${yl.toFixed(1)}" x2="${VW-padR}" y2="${yl.toFixed(1)}" stroke="#c0392b" stroke-width="1.2" stroke-dasharray="6 3"/>`);
    parts.push(`<text x="${(VW-padR-4).toFixed(1)}" y="${(yl-4).toFixed(1)}" fill="#c0392b" font-size="10" text-anchor="end">T&#106;,max ${fmt(tjm,0)} &deg;C</text>`);
  }
  // uniform-Tj reference line
  if(tuni >= vlo && tuni <= vhi){
    const yl = Y(tuni);
    parts.push(`<line x1="${padL}" y1="${yl.toFixed(1)}" x2="${VW-padR}" y2="${yl.toFixed(1)}" stroke="#07C160" stroke-width="1" stroke-dasharray="5 3"/>`);
    parts.push(`<text x="${(padL+4).toFixed(1)}" y="${(yl-4).toFixed(1)}" fill="#0a7a43" font-size="10">uniform T&#106; ${fmt(tuni,1)} &deg;C</text>`);
  }
  // peak marker at die center
  const cx = X((xmin+xmax)/2), cy = Y(tpeak);
  parts.push(`<circle cx="${cx.toFixed(1)}" cy="${cy.toFixed(1)}" r="4" fill="#c0392b"/>`);
  parts.push(`<text x="${(cx+7).toFixed(1)}" y="${(cy+3).toFixed(1)}" fill="#c0392b" font-size="10">T&#106;,hot ${fmt(tpeak,1)} &deg;C</text>`);
  // axis labels
  parts.push(`<text x="${(padL-6).toFixed(1)}" y="${(padT+6).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="end">${fmt(vhi,0)}</text>`);
  parts.push(`<text x="${(padL-6).toFixed(1)}" y="${(VH-padB).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="end">${fmt(vlo,0)}</text>`);
  parts.push(`<text x="${((padL+VW-padR)/2).toFixed(1)}" y="${(VH-6).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle">position across die (mm) &middot; ${fmt(xmax,1)} mm edge</text>`);
  parts.push(`<text x="14" y="${((padT+VH-padB)/2).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle" transform="rotate(-90 14 ${((padT+VH-padB)/2).toFixed(1)})">junction T (&deg;C)</text>`);
  $("viz2").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg2">'+parts.join("")+'</svg>';
}

function showMetrics(r){
  const o = r.outputs;
  const rows = [
    ["Junction-to-ambient R&#8322;&#8320;", fmt(o.thermal_resistance_ja_c_w,3)+" &deg;C/W"],
    ["Silicon resistance", fmt(o.silicon_resistance_c_w,4)+" &deg;C/W"],
    ["TIM resistance", fmt(o.tim_resistance_c_w,4)+" &deg;C/W"],
    ["Heatsink resistance", fmt(o.heatsink_resistance_c_w,3)+" &deg;C/W"],
    ["Silicon conductivity (at T)", fmt(o.silicon_conductivity_w_mk,1)+" W/m&middot;K"],
    ["Uniform junction temp", fmt(o.junction_temp_uniform_c,1)+" &deg;C"],
    ["Hotspot junction temp", fmt(o.junction_temp_hotspot_c,1)+" &deg;C"],
    ["Hotspot delta", "+"+fmt(o.hotspot_delta_c,1)+" &deg;C"],
    ["Average power density", fmt(o.avg_power_density_w_cm2,0)+" W/cm&sup2;"],
    ["Peak hotspot flux", fmt(o.peak_hotspot_flux_w_cm2,0)+" W/cm&sup2;"],
    ["T&#106;,max limit", fmt(o.tj_max_c,0)+" &deg;C"],
    ["Thermal margin", fmt(o.thermal_margin_c,1)+" &deg;C"],
  ];
  $("metrics").innerHTML = "<thead><tr><th>Metric</th><th style='text-align:right'>Value</th></tr></thead><tbody>"
    + rows.map(x=>`<tr><td>${x[0]}</td><td class="num">${x[1]}</td></tr>`).join("") + "</tbody>";

  const v = $("verdict");
  v.style.display = "block";
  v.textContent = "Result: " + o.verdict;
  if(/healthy/.test(o.verdict)){ v.style.background="#e7f7ee"; v.style.color="#0a7a43"; }
  else if(/over temperature/.test(o.verdict)){ v.style.background="#fdecea"; v.style.color="#c0392b"; }
  else if(/throttling/.test(o.verdict)){ v.style.background="#fbe9e0"; v.style.color="#b4531a"; }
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

async function loadKB(o){
  const second = (o.thermal_margin_c < 0 || /throttling|over temperature/.test(o.verdict)) ? "thermal throttling" : "cooling";
  const queries = [["Thermal","thermal"], ["", second]];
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
    const res = await fetch("/edge/thermal", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(body)});
    if(!res.ok) throw new Error("HTTP "+res.status);
    const r = await res.json();
    if(r.error) throw new Error(r.error);
    drawStack(r); drawLateral(r); showMetrics(r);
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
