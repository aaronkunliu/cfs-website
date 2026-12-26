<?php
// CMP planarization simulator — customer-facing page.
// Heavy lifting runs on the 7-node home compute pool: this page POSTs the
// recipe to /edge/cmp (same-origin), NGINX load-balances it to a node, the
// node computes the planarization + defect model and returns JSON, and we
// render it here. Results are annotated with explanatory text pulled live
// from the CFS knowledge base (/api.php?q=).
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<title>CMP Planarization &amp; Dishing / Erosion Simulator | Chip Foundry Services</title>
<link rel="canonical" href="https://www.chipfoundryservices.com/cmp">
<meta name="description" content="Run a chemical-mechanical polishing (CMP) planarization simulation in your browser — computed on a Chip Foundry Services server. Explore Preston removal rate, step-height decay, dishing and erosion.">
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
  <h1>CMP Planarization &amp; Dishing / Erosion Simulator</h1>
  <p class="lede">
    Set a chemical-mechanical polishing recipe and run it — the simulation executes on the
    Chip Foundry Services server and returns the Preston removal rate, the
    step-height planarization over time, and the over-polish defects (dishing in wide features,
    erosion in dense arrays). Reduced-order educational model. See also the
    <a href="/simulate">plasma-etch</a>, <a href="/deposition">deposition</a> and
    <a href="/lithography">lithography</a> simulators and the
    <a href="/edge/">compute-pool status</a>.
  </p>

  <div class="grid">
    <!-- ============ controls ============ -->
    <form class="card" id="form" onsubmit="return false;">
      <div class="presets">
        <span class="preset" data-p="oxide">Oxide STI</span>
        <span class="preset" data-p="copper">Cu damascene</span>
        <span class="preset" data-p="over">Over-polish</span>
      </div>

      <label>Down pressure <span class="val" id="v_p">20 kPa</span></label>
      <input type="range" id="down_pressure_kpa" min="1" max="60" step="1" value="20">

      <label>Pad&ndash;wafer velocity <span class="val" id="v_v">1.00 m/s</span></label>
      <input type="range" id="velocity_m_s" min="0.1" max="3" step="0.05" value="1.0">

      <label>Polish time <span class="val" id="v_t">120 s</span></label>
      <input type="range" id="polish_time_s" min="10" max="600" step="10" value="120">

      <label>Initial step height <span class="val" id="v_h">500 nm</span></label>
      <input type="range" id="initial_step_nm" min="50" max="3000" step="50" value="500">

      <label>Pattern density <span class="val" id="v_rho">0.50</span></label>
      <input type="range" id="pattern_density" min="0.05" max="0.95" step="0.05" value="0.5">

      <label>Wide-feature width <span class="val" id="v_fw">100 &micro;m</span></label>
      <input type="range" id="feature_width_um" min="1" max="1000" step="1" value="100">

      <label>Slurry selectivity (soft:hard) <span class="val" id="v_s">1.5</span></label>
      <input type="range" id="selectivity" min="0.5" max="20" step="0.1" value="1.5">

      <button class="run" id="run">Run simulation</button>
    </form>

    <!-- ============ results ============ -->
    <div class="card">
      <div class="viz" id="viz1"><svg viewBox="0 0 600 240" id="svg1"></svg></div>
      <div class="vizcap">Step-height planarization vs polish time</div>
      <div class="viz" id="viz2"><svg viewBox="0 0 600 240" id="svg2"></svg></div>
      <div class="vizcap">Post-CMP surface cross-section &mdash; dishing (wide feature) &amp; erosion (dense array)</div>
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
    <pre>curl -X POST https://www.chipfoundryservices.com/edge/cmp \
  -H "Content-Type: application/json" \
  -d '{"down_pressure_kpa":20,"velocity_m_s":1.0,"polish_time_s":120,
       "initial_step_nm":500,"pattern_density":0.5,
       "feature_width_um":100,"selectivity":1.5}'</pre>
    Returns JSON with <code>outputs</code> (removal rate, remaining step, planarization
    efficiency, dishing, erosion, verdict), the full <code>profile</code> (step-decay
    curve and post-CMP surface), the serving <code>node</code>, and <code>compute_ms</code>.
  </div>
</div>

<script>
const $ = id => document.getElementById(id);
const fields = ["down_pressure_kpa","velocity_m_s","polish_time_s","initial_step_nm","pattern_density","feature_width_um","selectivity"];
const units  = {down_pressure_kpa:" kPa", velocity_m_s:" m/s", polish_time_s:" s", initial_step_nm:" nm", pattern_density:"", feature_width_um:" \u00b5m", selectivity:""};
const labels = {down_pressure_kpa:"v_p", velocity_m_s:"v_v", polish_time_s:"v_t", initial_step_nm:"v_h", pattern_density:"v_rho", feature_width_um:"v_fw", selectivity:"v_s"};

function syncLabels(){
  for(const f of fields){
    let v = $(f).value;
    if(f==="velocity_m_s") v = parseFloat(v).toFixed(2);
    if(f==="pattern_density") v = parseFloat(v).toFixed(2);
    if(f==="selectivity") v = parseFloat(v).toFixed(1);
    $(labels[f]).textContent = v + units[f];
  }
}
fields.forEach(f => $(f).addEventListener("input", syncLabels));
syncLabels();

const presets = {
  oxide:  {down_pressure_kpa:20, velocity_m_s:1.0, polish_time_s:420, initial_step_nm:500, pattern_density:0.5,  feature_width_um:50,  selectivity:1.2},
  copper: {down_pressure_kpa:14, velocity_m_s:0.9, polish_time_s:480, initial_step_nm:600, pattern_density:0.4,  feature_width_um:100, selectivity:6.0},
  over:   {down_pressure_kpa:28, velocity_m_s:1.4, polish_time_s:420, initial_step_nm:400, pattern_density:0.2,  feature_width_um:400, selectivity:8.0},
};
document.querySelectorAll(".preset").forEach(el=>{
  el.onclick = () => { const p = presets[el.dataset.p]; for(const k in p) $(k).value = p[k]; syncLabels(); run(); };
});

function fmt(n, d=1){ return Number(n).toLocaleString(undefined,{maximumFractionDigits:d}); }

// ---- viz 1: step-height decay curve ----
function drawStepCurve(r){
  const curve = r.profile.step_curve;   // [[t_s, step_nm], ...]
  const h0 = Math.max(r.profile.initial_step_nm, 1);
  const tmax = Math.max(curve[curve.length-1][0], 1);
  const VW=600, VH=240, padL=54, padR=16, padT=16, padB=34;
  const X = t => padL + t/tmax * (VW-padL-padR);
  const Y = h => padT + (1 - h/h0) * (VH-padT-padB);
  const parts = [];
  // axes
  parts.push(`<line x1="${padL}" y1="${padT}" x2="${padL}" y2="${VH-padB}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${padL}" y1="${VH-padB}" x2="${VW-padR}" y2="${VH-padB}" stroke="#c3c9d2" stroke-width="1"/>`);
  // gridline at 10% (planarized threshold)
  const yThr = Y(0.10*h0);
  parts.push(`<line x1="${padL}" y1="${yThr.toFixed(1)}" x2="${VW-padR}" y2="${yThr.toFixed(1)}" stroke="#e2b53a" stroke-width="1" stroke-dasharray="4 3"/>`);
  parts.push(`<text x="${VW-padR-4}" y="${(yThr-4).toFixed(1)}" fill="#b8860b" font-size="10" text-anchor="end">10% (planarized)</text>`);
  // curve
  let d = "";
  curve.forEach((p,i)=>{ d += (i?"L":"M") + X(p[0]).toFixed(1) + " " + Y(p[1]).toFixed(1) + " "; });
  parts.push(`<path d="${d}" fill="none" stroke="#07C160" stroke-width="2.2"/>`);
  // clear marker
  if(r.outputs.cleared){
    const xc = X(r.outputs.time_to_clear_s);
    parts.push(`<line x1="${xc.toFixed(1)}" y1="${padT}" x2="${xc.toFixed(1)}" y2="${VH-padB}" stroke="#1f6fb3" stroke-width="1" stroke-dasharray="3 3"/>`);
    parts.push(`<text x="${(xc+4).toFixed(1)}" y="${(padT+12).toFixed(1)}" fill="#1f6fb3" font-size="10">clears @ ${fmt(r.outputs.time_to_clear_s,0)}s</text>`);
  }
  // labels
  parts.push(`<text x="${padL-6}" y="${(padT+6).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="end">${fmt(h0,0)} nm</text>`);
  parts.push(`<text x="${padL-6}" y="${(VH-padB).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="end">0</text>`);
  parts.push(`<text x="${((padL+VW-padR)/2).toFixed(1)}" y="${(VH-6).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle">polish time (s) &rarr; ${fmt(tmax,0)} s</text>`);
  parts.push(`<text x="14" y="${((padT+VH-padB)/2).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle" transform="rotate(-90 14 ${((padT+VH-padB)/2).toFixed(1)})">step height</text>`);
  $("viz1").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg1">'+parts.join("")+'</svg>';
}

// ---- viz 2: post-CMP surface cross-section ----
function drawSurface(r){
  const surf = r.profile.surface;   // [[x_um, height_nm], ...] heights <= 0
  const o = r.outputs;
  const xmax = surf[surf.length-1][0] || 1;
  let ymin = 0; for(const p of surf){ if(p[1] < ymin) ymin = p[1]; }
  const depth = Math.max(-ymin, 1);
  const VW=600, VH=240, padL=16, padR=16, padT=30, padB=30;
  const surfaceY = padT + 0.30*(VH-padT-padB);   // reference plane row
  const X = x => padL + x/xmax * (VW-padL-padR);
  const Y = h => surfaceY + (-h)/depth * (VH-padB-surfaceY);  // h=0 at plane, negatives below
  const parts = [];
  // solid substrate below the surface polyline
  let poly = `${padL},${(VH-padB).toFixed(1)} `;
  for(const p of surf){ poly += `${X(p[0]).toFixed(1)},${Y(p[1]).toFixed(1)} `; }
  poly += `${(VW-padR).toFixed(1)},${(VH-padB).toFixed(1)}`;
  parts.push(`<polygon points="${poly}" fill="#4f9cf9" stroke="#1f2a3a" stroke-width="1"/>`);
  // reference (ideal planar) surface
  parts.push(`<line x1="${padL}" y1="${surfaceY.toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${surfaceY.toFixed(1)}" stroke="#07C160" stroke-width="1" stroke-dasharray="5 3"/>`);
  parts.push(`<text x="${(padL+4).toFixed(1)}" y="${(surfaceY-5).toFixed(1)}" fill="#0a7a43" font-size="10">ideal planar reference</text>`);
  // dishing marker (deepest point of the wide feature ~ 65% across)
  if(o.dishing_nm > 0.5){
    const xd = X(xmax*0.72), yd = Y(-o.dishing_nm);
    parts.push(`<line x1="${xd.toFixed(1)}" y1="${surfaceY.toFixed(1)}" x2="${xd.toFixed(1)}" y2="${yd.toFixed(1)}" stroke="#c0392b" stroke-width="1"/>`);
    parts.push(`<text x="${(xd+4).toFixed(1)}" y="${((surfaceY+yd)/2).toFixed(1)}" fill="#c0392b" font-size="10">dishing ${fmt(o.dishing_nm,0)} nm</text>`);
  }
  // erosion marker (dense array ~ 25% across)
  if(o.erosion_nm > 0.5){
    const xe = X(xmax*0.28), ye = Y(-o.erosion_nm);
    parts.push(`<line x1="${xe.toFixed(1)}" y1="${surfaceY.toFixed(1)}" x2="${xe.toFixed(1)}" y2="${ye.toFixed(1)}" stroke="#9a6b00" stroke-width="1"/>`);
    parts.push(`<text x="${(xe+4).toFixed(1)}" y="${(ye+12).toFixed(1)}" fill="#9a6b00" font-size="10">erosion ${fmt(o.erosion_nm,0)} nm</text>`);
  }
  parts.push(`<text x="${(VW-padR-4).toFixed(1)}" y="${(VH-8).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="end">lateral position (&micro;m)</text>`);
  $("viz2").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg2">'+parts.join("")+'</svg>';
}

function showMetrics(r){
  const o = r.outputs;
  const rows = [
    ["Blanket removal rate (Preston)", fmt(o.blanket_removal_rate_nm_min,1)+" nm/min"],
    ["Field material removed", fmt(o.field_removed_nm,0)+" nm"],
    ["Planarization time constant &tau;", fmt(o.planarization_time_const_s,0)+" s"],
    ["Time to clear (&ge;95%)", o.cleared ? fmt(o.time_to_clear_s,0)+" s" : "not reached"],
    ["Remaining step height", fmt(o.remaining_step_nm,1)+" nm"],
    ["Planarization efficiency", fmt(o.planarization_efficiency_pct,1)+" %"],
    ["Dishing (wide feature)", fmt(o.dishing_nm,1)+" nm"],
    ["Erosion (dense array)", fmt(o.erosion_nm,1)+" nm"],
    ["Over-polish time", fmt(o.overpolish_time_s,0)+" s"],
  ];
  $("metrics").innerHTML = "<thead><tr><th>Metric</th><th style='text-align:right'>Value</th></tr></thead><tbody>"
    + rows.map(x=>`<tr><td>${x[0]}</td><td class="num">${x[1]}</td></tr>`).join("") + "</tbody>";

  const v = $("verdict");
  v.style.display = "block";
  v.textContent = "Result: " + o.verdict;
  if(/excellent/.test(o.verdict)){ v.style.background="#e7f7ee"; v.style.color="#0a7a43"; }
  else if(/acceptable/.test(o.verdict)){ v.style.background="#eef6ff"; v.style.color="#1f6fb3"; }
  else if(/over-polished/.test(o.verdict)){ v.style.background="#fdecea"; v.style.color="#c0392b"; }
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

async function loadKB(o){
  const second = (o.dishing_nm > 20 || o.erosion_nm > 20) ? "planarization" : "foundry";
  const queries = [["CMP","cmp"], ["", second]];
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
    const res = await fetch("/edge/cmp", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(body)});
    if(!res.ok) throw new Error("HTTP "+res.status);
    const r = await res.json();
    if(r.error) throw new Error(r.error);
    drawStepCurve(r); drawSurface(r); showMetrics(r);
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
    <p>The model follows one number over time, the height of the step between raised and recessed areas. Once that step is mostly gone, it works out how much damage further polishing does.</p>
    <h3>1. Removal rate: Preston's equation</h3>
    $$RR=K_p\,P\,V$$
    <p>\(P\) is the down pressure, \(V\) the pad-wafer velocity and \(K_p\) a constant fixed here at \(1.67\times10^{-4}\) nm/s per Pa·m/s.</p>
    <h3>2. Step height</h3>
    $$h(t)=h_0\,e^{-t/\tau},\qquad \tau=\frac{\rho\,h_0}{RR\,(1-\rho)}$$
    <p>\(h_0\) is the starting step and \(\rho\) the pattern density, the fraction of area that is raised. Dense patterns share the pad load over more area, so they flatten more slowly.</p>
    <h3>3. Clearing time</h3>
    $$t_{\mathrm{clear}}=\tau\ln 20$$
    <p>The surface counts as cleared when 95% of the step is gone. Any time after that is over-polish, \(t_{\mathrm{over}}=\max(0,\;t-t_{\mathrm{clear}})\).</p>
    <h3>4. Dishing and erosion</h3>
    $$D_{\mathrm{raw}}=S\cdot RR\cdot t_{\mathrm{over}}\cdot\frac{w}{w+60\ \mu\mathrm{m}}\cdot\frac{P}{20\ \mathrm{kPa}},\qquad \mathrm{Dishing}=h_0\left(1-e^{-D_{\mathrm{raw}}/h_0}\right)$$
    $$\mathrm{Erosion}=0.35\,\rho\cdot RR\cdot t_{\mathrm{over}}$$
    <p>\(S\) is the slurry selectivity and \(w\) the wide-feature width. Dishing is the sag of a wide soft feature; erosion is the thinning of a dense array. Dishing levels off and cannot exceed the starting step height \(h_0\).</p>

    <h2>Worked example: the page's starting recipe</h2>
    <p>20 kPa, 1.0 m/s, 500 nm step, density 0.50, width 100 µm, selectivity 1.5.</p>
    <ol>
      <li>\(RR=1.67\times10^{-4}\times20000\times1.0=3.34\) nm/s, or 200.4 nm/min.</li>
      <li>\(\tau=(0.5\times500)/(3.34\times0.5)=149.7\) s.</li>
      <li>After the starting 120 s the step is \(500\,e^{-120/149.7}=224.3\) nm. The verdict is <b>under-planarized</b>.</li>
      <li>Clearing takes about \(149.7\times\ln 20\approx 448\) s.</li>
      <li>Polish for 480 s instead and the step falls to 20.3 nm, but 31.2 s of over-polish gives 88.7 nm of dishing and 18.2 nm of erosion.</li>
    </ol>

    <h2>Pattern density sets the polish time</h2>
    <p>Time to clear a 500 nm step at 1.0 m/s.</p>
    <div class="chart"><svg viewBox="0 0 640 345" role="img" aria-label="Time to clear rises steeply with pattern density. Doubling the pressure halves it."><line x1="62" x2="610" y1="290.0" y2="290.0" stroke="#333333"/><text x="54" y="294.0" text-anchor="end" font-size="11" fill="#a3a3a3">0</text><line x1="62" x2="610" y1="226.5" y2="226.5" stroke="#333333"/><text x="54" y="230.5" text-anchor="end" font-size="11" fill="#a3a3a3">500</text><line x1="62" x2="610" y1="163.0" y2="163.0" stroke="#333333"/><text x="54" y="167.0" text-anchor="end" font-size="11" fill="#a3a3a3">1,000</text><line x1="62" x2="610" y1="99.5" y2="99.5" stroke="#333333"/><text x="54" y="103.5" text-anchor="end" font-size="11" fill="#a3a3a3">1,500</text><line x1="62" x2="610" y1="36.0" y2="36.0" stroke="#333333"/><text x="54" y="40.0" text-anchor="end" font-size="11" fill="#a3a3a3">2,000</text><text x="62.0" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.1</text><text x="140.3" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.2</text><text x="218.6" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.3</text><text x="296.9" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.4</text><text x="375.1" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.5</text><text x="453.4" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.6</text><text x="531.7" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.7</text><text x="610.0" y="308" text-anchor="middle" font-size="11" fill="#a3a3a3">0.8</text><line x1="62" x2="610" y1="213.8" y2="213.8" stroke="#a3a3a3" stroke-dasharray="5 4"/><text x="70" y="206.8" font-size="12" fill="#a3a3a3">600 s, the longest polish time on this page</text><polyline fill="none" stroke="#3987e5" stroke-width="2" points="62.0,283.7 69.8,283.0 77.7,282.2 85.5,281.5 93.3,280.7 101.1,279.9 109.0,279.2 116.8,278.3 124.6,277.5 132.5,276.6 140.3,275.8 148.1,274.9 155.9,273.9 163.8,273.0 171.6,272.0 179.4,271.0 187.3,270.0 195.1,268.9 202.9,267.9 210.7,266.7 218.6,265.6 226.4,264.4 234.2,263.2 242.1,261.9 249.9,260.7 257.7,259.3 265.5,258.0 273.4,256.6 281.2,255.1 289.0,253.6 296.9,252.0 304.7,250.4 312.5,248.8 320.3,247.0 328.2,245.2 336.0,243.4 343.8,241.5 351.7,239.5 359.5,237.4 367.3,235.3 375.1,233.0 383.0,230.7 390.8,228.3 398.6,225.8 406.5,223.1 414.3,220.4 422.1,217.5 429.9,214.5 437.8,211.3 445.6,208.0 453.4,204.6 461.3,200.9 469.1,197.1 476.9,193.0 484.7,188.7 492.6,184.2 500.4,179.4 508.2,174.4 516.1,169.0 523.9,163.2 531.7,157.1 539.5,150.6 547.4,143.5 555.2,136.0 563.0,127.9 570.9,119.1 578.7,109.6 586.5,99.3 594.3,88.1 602.2,75.7 610.0,62.2"/><circle cx="375.1" cy="233.0" r="4" fill="#3987e5"><title>20 kPa, density 0.5: 448 s</title></circle><polyline fill="none" stroke="#d95926" stroke-width="2" points="62.0,286.8 69.8,286.5 77.7,286.1 85.5,285.7 93.3,285.4 101.1,285.0 109.0,284.6 116.8,284.2 124.6,283.7 132.5,283.3 140.3,282.9 148.1,282.4 155.9,282.0 163.8,281.5 171.6,281.0 179.4,280.5 187.3,280.0 195.1,279.5 202.9,278.9 210.7,278.4 218.6,277.8 226.4,277.2 234.2,276.6 242.1,276.0 249.9,275.3 257.7,274.7 265.5,274.0 273.4,273.3 281.2,272.5 289.0,271.8 296.9,271.0 304.7,270.2 312.5,269.4 320.3,268.5 328.2,267.6 336.0,266.7 343.8,265.7 351.7,264.7 359.5,263.7 367.3,262.6 375.1,261.5 383.0,260.4 390.8,259.1 398.6,257.9 406.5,256.6 414.3,255.2 422.1,253.8 429.9,252.3 437.8,250.7 445.6,249.0 453.4,247.3 461.3,245.5 469.1,243.5 476.9,241.5 484.7,239.4 492.6,237.1 500.4,234.7 508.2,232.2 516.1,229.5 523.9,226.6 531.7,223.6 539.5,220.3 547.4,216.8 555.2,213.0 563.0,208.9 570.9,204.6 578.7,199.8 586.5,194.7 594.3,189.0 602.2,182.9 610.0,176.1"/><circle cx="375.1" cy="261.5" r="4" fill="#d95926"><title>40 kPa, density 0.5: 224 s</title></circle><line x1="62" x2="80" y1="16" y2="16" stroke="#3987e5" stroke-width="3"/><text x="86" y="20" font-size="12" fill="#a3a3a3">20 kPa</text><line x1="152" x2="170" y1="16" y2="16" stroke="#d95926" stroke-width="3"/><text x="176" y="20" font-size="12" fill="#a3a3a3">40 kPa</text><text x="336.0" y="337" text-anchor="middle" font-size="12" fill="#a3a3a3">Pattern density</text><text transform="translate(16 163.0) rotate(-90)" text-anchor="middle" font-size="12" fill="#a3a3a3">Seconds to clear</text></svg></div>
    <details><summary>Show the chart values</summary><div class="tbl"><table><thead><tr><th>Pattern density</th><th>20 kPa (s)</th><th>40 kPa (s)</th></tr></thead><tbody><tr><td>0.1</td><td>50</td><td>25</td></tr><tr><td>0.2</td><td>112</td><td>56</td></tr><tr><td>0.35</td><td>241</td><td>121</td></tr><tr><td>0.5</td><td>448</td><td>224</td></tr><tr><td>0.65</td><td>833</td><td>416</td></tr><tr><td>0.8</td><td>1,794</td><td>897</td></tr></tbody></table></div></details>

    <h2>The three presets compared</h2>
    <div class="tbl"><table>
      <thead><tr><th>Preset</th><th>Time (s)</th><th>Cleared at</th><th>Step left</th><th>Dishing</th><th>Erosion</th></tr></thead>
      <tbody>
<tr><td>Oxide STI</td><td>420</td><td>not reached</td><td>30 nm</td><td>0 nm</td><td>0 nm</td></tr>
<tr><td>Cu damascene</td><td>480</td><td>not reached</td><td>48 nm</td><td>0 nm</td><td>0 nm</td></tr>
<tr><td>Over-polish</td><td>420</td><td>46 s</td><td>0 nm</td><td>400 nm</td><td>171 nm</td></tr>
      </tbody>
    </table></div>
    <p>The first two presets stop before the surface is cleared, so they report no dishing or erosion yet. Lengthen the polish time to see both appear.</p>

    <h2>Three things to try</h2>
    <p>Set the starting recipe to 480 s first for the first two.</p>
    <ul>
      <li><b>Lower the selectivity</b> from 1.5 to 0.5: dishing falls from 89 to 32 nm.</li>
      <li><b>Narrow the wide feature</b> from 100 to 20 µm: dishing falls to 38 nm.</li>
      <li><b>Double the pressure</b> to 40 kPa at 120 s: the step left falls from 224 to 101 nm.</li>
    </ul>

    <h2>Limits of this model</h2>
    <ul>
      <li>One fixed Preston constant stands in for slurry, pad, conditioning and film material.</li>
      <li>The step decays exponentially from the first second. On a real polisher the early stage is closer to linear.</li>
      <li>Erosion keeps growing with over-polish time, and dishing is limited only by the starting step height. The Over-polish preset therefore shows more damage than a real damascene line would.</li>
      <li>"Cleared" means 95% of the step is gone. It is not a detected endpoint for a metal or barrier film.</li>
      <li>It treats a single spot, with no variation across the wafer.</li>
      <li>The constants are illustrative and not fitted to any tool. Do not use the results to set a production recipe.</li>
    </ul>

    <h2>Questions</h2>
    <details><summary>What is dishing?</summary><p>It is the hollow left in a wide soft feature, such as a broad copper line, when the pad bends into it during over-polish.</p></details>
    <details><summary>What is erosion?</summary><p>It is the loss of height across a dense array of narrow lines and spaces, compared with the open area around it.</p></details>
    <details><summary>How do fabs reduce both?</summary><p>They add dummy fill to even out pattern density, choose slurries with suitable selectivity, and use endpoint detection to limit over-polish.</p></details>
    <p>Related simulators: <a href="/deposition">deposition</a> and <a href="/simulate">plasma etch</a>.</p>
    <p class="byline">Published by Chip Foundry Services LLC. Figures are this simulator's own outputs on 23 December 2026. Found an error? <a href="/contact/">Contact us</a>.</p>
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
