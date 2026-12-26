<?php
// Chip thermal + hotspot junction-temperature simulator — customer-facing page.
// Heavy lifting runs on the Chip Foundry Services server: this page POSTs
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
  <h1>Chip Thermal &amp; Hotspot Junction-Temperature Simulator</h1>
  <p class="lede">
    Set a die power, geometry and cooling stack and run it — the simulation executes on the
    Chip Foundry Services server and solves the self-consistent junction-to-ambient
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
      <div class="viz" id="viz1"><svg viewBox="0 0 600 264" id="svg1"></svg></div>
      <div class="vizcap">Junction-to-ambient stack &mdash; taller bands mean more thermal resistance, colored by temperature</div>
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
    <p class="src">Kun Liu, Chief Executive Officer, Chip Foundry Services LLC.</p>
    <div class="kb-body" id="kbBody"></div>
  </div>

  <div class="api">
    <b>Developer API</b> — same simulation over HTTP:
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
  gpu:    {die_power_w:700, die_size_mm:26, die_thickness_um:250, hotspot_power_frac:0.2, hotspot_area_frac:0.08, tim_conductivity_w_mk:30,  heatsink_resistance_c_w:0.05, ambient_c:25},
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
  const VW=600, VH=264, padT=30, padB=40;
  const colX=150, colW=190, colH=VH-padT-padB;
  let Rtot = 0; for(const l of st) Rtot += l.r_c_w;
  const parts = [];
  // junction / hotspot headline
  parts.push(`<text x="${colX-14}" y="${(padT-12).toFixed(1)}" fill="#e08a3c" font-size="11" text-anchor="end">hotspot ${fmt(Thot,1)} &deg;C</text>`);
  parts.push(`<text x="${(colX+colW/2).toFixed(1)}" y="${(padT-12).toFixed(1)}" fill="#c0392b" font-size="12" font-weight="bold" text-anchor="middle">Junction ${fmt(Tj,1)} &deg;C</text>`);
  let y = padT;
  for(const l of st){
    const h = 32 + (colH - 32*st.length) * (l.r_c_w / Rtot);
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
  parts.push(`<text x="${(colX+colW/2).toFixed(1)}" y="${(y+26).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">Total ${fmt(o.thermal_resistance_ja_c_w,3)} &deg;C/W at ${fmt(r.inputs.die_power_w,0)} W, average ${fmt(o.avg_power_density_w_cm2,0)} W/cm&sup2;</text>`);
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
    $("err").textContent = "Simulation failed: " + e.message + " (the server may be temporarily unavailable — try again).";
  }finally{
    btn.disabled = false; btn.textContent = "Run simulation";
  }
}
$("run").onclick = run;
run();   // run once on load with defaults
</script>

<section class="cfs-sim-guide" style="max-width:1240px;margin:28px auto 0;padding:28px 28px 24px;background:#0e0e0e;border:1px solid rgba(255,255,255,.12);color:#d8d8d8;font-family:Inter,-apple-system,BlinkMacSystemFont,sans-serif;line-height:1.68">
  <h2 style="margin:0 0 12px;font-size:21px;color:#fff;font-weight:700">Semiconductor Thermal Resistance, Hotspots &amp; Junction Reliability</h2>
  <p style="margin:0 0 14px;color:#bdbdbd">Modern AI accelerators and high-performance CPUs dissipate 500 W to over 1,200 W per package, pushing localized core heat fluxes past 100–250 W/cm<sup>2</sup>. Thermal design directly constrains boost clock frequency, leakage power stability, and long-term silicon reliability because junction temperature accelerates nearly every semiconductor wear-out mechanism exponentially.</p>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;margin:16px 0">
    <div style="background:#141414;border:1px solid rgba(255,255,255,.08);padding:16px">
      <h3 style="margin:0 0 8px;font-size:15px;color:#76b900">1. Thermal Resistance Stack (R<sub>ja</sub>)</h3>
      <p style="margin:0;font-size:14px;color:#bdbdbd">Steady-state junction temperature rise follows the thermal Ohm's law: <em>T<sub>j</sub> = T<sub>amb</sub> + P · (R<sub>jc</sub> + R<sub>TIM1</sub> + R<sub>lid</sub> + R<sub>TIM2</sub> + R<sub>sink</sub>)</em>. At high heat densities, thermal interface material (TIM) bond-line thickness and lateral spreading resistance across the silicon die and copper heat spreader often dominate the total temperature drop.</p>
    </div>
    <div style="background:#141414;border:1px solid rgba(255,255,255,.08);padding:16px">
      <h3 style="margin:0 0 8px;font-size:15px;color:#76b900">2. Thermal Runaway &amp; Leakage Feedback</h3>
      <p style="margin:0;font-size:14px;color:#bdbdbd">Subthreshold transistor leakage current rises exponentially with junction temperature, creating a positive electro-thermal feedback loop: hotter silicon leaks more power, which raises temperature further. Effective DVFS throttling, microchannel liquid cooling, and hotspot-aware floorplanning break this feedback before thermal limits trip.</p>
    </div>
    <div style="background:#141414;border:1px solid rgba(255,255,255,.08);padding:16px">
      <h3 style="margin:0 0 8px;font-size:15px;color:#76b900">3. 3D IC Stacking &amp; Reliability Impact</h3>
      <p style="margin:0;font-size:14px;color:#bdbdbd">In 3D stacked dies and HBM-on-logic packages, buried oxide bonding layers impede vertical heat conduction. Every 10 °C increase in junction temperature roughly halves electromigration (Black's equation) and time-dependent dielectric breakdown (TDDB) lifetime, making thermal verification inseparable from sign-off.</p>
    </div>
  </div>
  <p style="margin:12px 0 0;font-size:14px;color:#a8a8a8"><strong>Related Tools &amp; References:</strong> Model liquid-cooling loops in our <a href="/cooling" style="color:#76b900">Data Center Cooling Simulator</a>, inspect package stress in the <a href="/warpage" style="color:#76b900">Warpage Simulator</a>, and read <a href="/glossary.php?term=thermal-management-3d-stacks" style="color:#76b900">Thermal Management in 3D Stacks</a>.</p>
</section>
<div style="max-width:1040px;margin:0 auto;padding:0 16px 24px">
<section class="card guide" id="guide">
    <h2>What the simulator calculates</h2>
    <p>Heat made by the transistors has to cross the silicon, a <b>thermal interface material</b> (TIM) and the heatsink to reach the air. The <b>junction temperature</b> \(T_j\) is the temperature where the heat is made.</p>
    <h3>1. The resistance stack</h3>
    $$R=\frac{t}{kA},\qquad T_j=T_{\mathrm{amb}}+P\,(R_{\mathrm{Si}}+R_{\mathrm{TIM}}+R_{\mathrm{hs}})$$
    <p>\(t\) is a layer's thickness, \(k\) its conductivity, \(A\) the die area, \(P\) the die power and \(T_{\mathrm{amb}}\) the air temperature. The TIM is 50 &micro;m thick. \(R_{\mathrm{hs}}\) is the heatsink setting.</p>
    <h3>2. Hot silicon conducts less</h3>
    $$k_{\mathrm{Si}}(T)=130\left(\frac{300}{T}\right)^{1.3}\ \mathrm{W/(m\,K)}$$
    <p>\(T\) is the average silicon temperature in kelvin. The simulator repeats the calculation until temperature and conductivity agree.</p>
    <h3>3. The hotspot</h3>
    $$R_{\mathrm{local}}=\frac{1}{2k_{\mathrm{Si}}}\left(\frac{1}{w}-\frac{1}{w+2t_{\mathrm{Si}}}\right)+\frac{t_{\mathrm{TIM}}}{k_{\mathrm{TIM}}\,A_{\mathrm{eff}}}$$
    $$\Delta T_{\mathrm{hot}}=(P_{\mathrm{hot}}-P\,a)\,R_{\mathrm{local}}$$
    <p>\(w\) is the hotspot's edge length and \(a\) its share of the die area. Heat spreads at 45 degrees, so it reaches the TIM over the area \(A_{\mathrm{eff}}=(w+2t_{\mathrm{Si}})^2\). Only the power above the average, \(P_{\mathrm{hot}}-P\,a\), adds extra heating.</p>

    <h2>Worked example: the page's starting die</h2>
    <p>300 W on a 20 mm square die 250 &micro;m thick, a quarter of the power in 5% of the area, a 5 W/(m&middot;K) TIM, a 0.15 &deg;C/W heatsink and 25 &deg;C air.</p>
    <ol>
      <li>Resistances: silicon 0.0059, TIM 0.0250 and heatsink 0.1500 &deg;C/W, for 0.181 in total.</li>
      <li>Average temperature: \(25+300\times0.1809=79\) &deg;C.</li>
      <li>Hotspot: 75 W falls on an area whose even share is 15 W, so the excess is 60 W. With \(R_{\mathrm{local}}=0.511\) &deg;C/W it adds 31 &deg;C.</li>
      <li>Peak: \(79+31=110\) &deg;C, above the 100 &deg;C limit, although the die average looks safe.</li>
    </ol>

    <h2>Temperature against die power</h2>
    <p>Each line is the starting die with a different heatsink. Lower resistance means a better cooler.</p>
    <div class="chart"><svg viewBox="0 0 640 350" role="img" aria-label="Hotspot junction temperature rises in a straight line with die power, and rises faster with a weaker heatsink."><line x1="58" x2="620" y1="298.0" y2="298.0" stroke="#333333"/><text x="50" y="302.0" text-anchor="end" font-size="11" fill="#a3a3a3">0</text><line x1="58" x2="620" y1="257.3" y2="257.3" stroke="#333333"/><text x="50" y="261.3" text-anchor="end" font-size="11" fill="#a3a3a3">50</text><line x1="58" x2="620" y1="216.7" y2="216.7" stroke="#333333"/><text x="50" y="220.7" text-anchor="end" font-size="11" fill="#a3a3a3">100</text><line x1="58" x2="620" y1="176.0" y2="176.0" stroke="#333333"/><text x="50" y="180.0" text-anchor="end" font-size="11" fill="#a3a3a3">150</text><line x1="58" x2="620" y1="135.3" y2="135.3" stroke="#333333"/><text x="50" y="139.3" text-anchor="end" font-size="11" fill="#a3a3a3">200</text><line x1="58" x2="620" y1="94.7" y2="94.7" stroke="#333333"/><text x="50" y="98.7" text-anchor="end" font-size="11" fill="#a3a3a3">250</text><line x1="58" x2="620" y1="54.0" y2="54.0" stroke="#333333"/><text x="50" y="58.0" text-anchor="end" font-size="11" fill="#a3a3a3">300</text><text x="58.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">100 W</text><text x="170.4" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">200 W</text><text x="282.8" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">300 W</text><text x="395.2" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">400 W</text><text x="507.6" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">500 W</text><text x="620.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">600 W</text><polyline fill="none" stroke="#199e70" stroke-width="2" points="58.0,263.1 69.2,261.7 80.5,260.2 91.7,258.8 103.0,257.3 114.2,255.8 125.4,254.4 136.7,252.9 147.9,251.4 159.2,250.0 170.4,248.5 181.6,247.0 192.9,245.6 204.1,244.1 215.4,242.6 226.6,241.1 237.8,239.7 249.1,238.2 260.3,236.7 271.6,235.2 282.8,233.7 294.0,232.2 305.3,230.8 316.5,229.3 327.8,227.8 339.0,226.3 350.2,224.8 361.5,223.3 372.7,221.8 384.0,220.3 395.2,218.8 406.4,217.3 417.7,215.8 428.9,214.3 440.2,212.8 451.4,211.3 462.6,209.8 473.9,208.3 485.1,206.8 496.4,205.3 507.6,203.8 518.8,202.3 530.1,200.8 541.3,199.3 552.6,197.8 563.8,196.3 575.0,194.7 586.3,193.2 597.5,191.7 608.8,190.2 620.0,188.7"/><line x1="58" x2="74" y1="18" y2="18" stroke="#199e70" stroke-width="3"/><text x="79" y="22" font-size="12" fill="#a3a3a3">0.05 &#176;C/W</text><polyline fill="none" stroke="#3987e5" stroke-width="2" points="58.0,254.9 69.2,252.6 80.5,250.3 91.7,248.1 103.0,245.8 114.2,243.5 125.4,241.2 136.7,238.8 147.9,236.5 159.2,234.2 170.4,231.9 181.6,229.6 192.9,227.3 204.1,224.9 215.4,222.6 226.6,220.3 237.8,218.0 249.1,215.6 260.3,213.3 271.6,210.9 282.8,208.6 294.0,206.2 305.3,203.9 316.5,201.5 327.8,199.2 339.0,196.8 350.2,194.5 361.5,192.1 372.7,189.7 384.0,187.4 395.2,185.0 406.4,182.6 417.7,180.2 428.9,177.8 440.2,175.5 451.4,173.1 462.6,170.7 473.9,168.3 485.1,165.9 496.4,163.5 507.6,161.1 518.8,158.7 530.1,156.3 541.3,153.8 552.6,151.4 563.8,149.0 575.0,146.6 586.3,144.1 597.5,141.7 608.8,139.3 620.0,136.8"/><line x1="170" x2="186" y1="18" y2="18" stroke="#3987e5" stroke-width="3"/><text x="191" y="22" font-size="12" fill="#a3a3a3">0.15 &#176;C/W</text><polyline fill="none" stroke="#d95926" stroke-width="2" points="58.0,242.6 69.2,239.1 80.5,235.5 91.7,232.0 103.0,228.4 114.2,224.9 125.4,221.3 136.7,217.8 147.9,214.2 159.2,210.6 170.4,207.0 181.6,203.4 192.9,199.8 204.1,196.2 215.4,192.6 226.6,189.0 237.8,185.4 249.1,181.8 260.3,178.1 271.6,174.5 282.8,170.9 294.0,167.2 305.3,163.6 316.5,159.9 327.8,156.3 339.0,152.6 350.2,148.9 361.5,145.2 372.7,141.5 384.0,137.8 395.2,134.1 406.4,130.4 417.7,126.7 428.9,123.0 440.2,119.3 451.4,115.6 462.6,111.8 473.9,108.1 485.1,104.3 496.4,100.6 507.6,96.8 518.8,93.0 530.1,89.3 541.3,85.5 552.6,81.7 563.8,77.9 575.0,74.1 586.3,70.3 597.5,66.5 608.8,62.7 620.0,58.9"/><line x1="282" x2="298" y1="18" y2="18" stroke="#d95926" stroke-width="3"/><text x="303" y="22" font-size="12" fill="#a3a3a3">0.30 &#176;C/W</text><line x1="408" x2="428" y1="18" y2="18" stroke="#a3a3a3" stroke-dasharray="5 4" stroke-width="2"/><text x="434" y="22" font-size="12" fill="#a3a3a3">100 &#176;C limit</text><line x1="58" x2="620" y1="216.7" y2="216.7" stroke="#a3a3a3" stroke-dasharray="5 4"/><circle cx="282.8" cy="208.6" r="4" fill="#3987e5"><title>Starting die: 110 &#176;C</title></circle><text x="339.0" y="342" text-anchor="middle" font-size="12" fill="#a3a3a3">Die power</text><text transform="translate(16 176.0) rotate(-90)" text-anchor="middle" font-size="12" fill="#a3a3a3">Hotspot temperature (&#176;C)</text></svg></div>
    <details><summary>Show the chart values</summary><div class="tbl"><table><thead><tr><th>Die power</th><th>0.05 &deg;C/W</th><th>0.15 &deg;C/W</th><th>0.30 &deg;C/W</th></tr></thead><tbody><tr><td>100 W</td><td>43 &deg;C</td><td>53 &deg;C</td><td>68 &deg;C</td></tr><tr><td>200 W</td><td>61 &deg;C</td><td>81 &deg;C</td><td>112 &deg;C</td></tr><tr><td>300 W</td><td>79 &deg;C</td><td>110 &deg;C</td><td>156 &deg;C</td></tr><tr><td>400 W</td><td>97 &deg;C</td><td>139 &deg;C</td><td>201 &deg;C</td></tr><tr><td>500 W</td><td>116 &deg;C</td><td>168 &deg;C</td><td>247 &deg;C</td></tr><tr><td>600 W</td><td>134 &deg;C</td><td>198 &deg;C</td><td>294 &deg;C</td></tr></tbody></table></div></details>

    <h2>The three presets compared</h2>
    <div class="tbl"><table>
      <thead><tr><th>Preset</th><th>Power density</th><th>Die average</th><th>Hotspot</th><th>Result</th></tr></thead>
      <tbody>
<tr><td>700 W GPU</td><td>104 W/cm&sup2;</td><td>64 &deg;C</td><td>70 &deg;C</td><td>Within limit</td></tr>
<tr><td>Mobile SoC</td><td>9 W/cm&sup2;</td><td>39 &deg;C</td><td>47 &deg;C</td><td>Within limit</td></tr>
<tr><td>Liquid-metal TIM</td><td>96 W/cm&sup2;</td><td>50 &deg;C</td><td>63 &deg;C</td><td>Within limit</td></tr>
      </tbody>
    </table></div>

    <h2>Three ways to cool the starting die</h2>
    <ul>
      <li><b>Better TIM</b> (5 to 20 W/(m&middot;K)): the hotspot falls from 110 to 86 &deg;C. This works best, because most of the hotspot's extra heating is in the TIM.</li>
      <li><b>Better heatsink</b> (0.15 to 0.10 &deg;C/W): the hotspot falls to 94 &deg;C. It cools the whole die but leaves the local excess about the same.</li>
      <li><b>Spread the power</b> so no block is hotter than average: the peak falls to 79 &deg;C.</li>
    </ul>

    <h2>Limits of this model</h2>
    <ul>
      <li>It is steady state. It does not show how fast a chip heats up or how throttling responds.</li>
      <li>There is one TIM layer. A lid and a second TIM have to be counted inside the heatsink setting.</li>
      <li>There is one square hotspot, and the heatsink base is assumed to spread its heat completely.</li>
      <li>Leakage power does not rise with temperature here, and stacked dies are not modeled.</li>
      <li>It is for learning the trends. Product design uses detailed thermal solvers and measurements.</li>
    </ul>

    <h2>Questions</h2>
    <details><summary>Why can a chip throttle when its average temperature is fine?</summary><p>The limit applies to the hottest point. A small busy block can run far above the die average.</p></details>
    <details><summary>Does thinning the die always help?</summary><p>Not in every case. Thinning lowers silicon resistance but also gives heat less room to spread sideways before it reaches the TIM.</p></details>
    <details><summary>What does the heatsink resistance mean?</summary><p>It is how many degrees the sink rises above the air for each watt passing through it.</p></details>
    <p>Related simulators: <a href="/reliability">reliability</a>, <a href="/electromigration">electromigration</a> and <a href="/warpage">package warpage</a>.</p>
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
