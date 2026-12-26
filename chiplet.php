<?php
// Chiplet / advanced-packaging simulator — customer-facing page.
// Heavy lifting runs on the Chip Foundry Services server: this page POSTs
// the design area (monolith-equivalent mm^2), the number of chiplets, the wafer
// defect density and clustering, the packaging class (organic MCM / EMIB bridge /
// silicon interposer / 3D hybrid bond), known-good-die test coverage, per-join
// assembly yield and the required die-to-die bandwidth to /edge/chiplet (same-
// origin), NGINX routes it to the compute node, the node computes the monolithic
// vs disaggregated defect-limited yield (negative-binomial), the system yield
// after KGD screening and assembly, the cost per good part, the beachfront D2D
// bandwidth and interconnect energy, the optimal chiplet count, and the regime
// (monolithic-better / beachfront-limited / assembly-yield-limited), and returns
// JSON, and we render it here. Results are annotated with explanatory text pulled
// live from the CFS knowledge base.
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<title>Chiplet &amp; Advanced Packaging Yield Simulator | CFS</title>
<meta name="description" content="Compare monolithic and chiplet yield, known-good-die screening, assembly yield, cost, die-to-die bandwidth, and advanced packaging options online.">
<meta name="keywords" content="chiplet simulator, advanced packaging simulator, chiplet yield calculator, known good die, die-to-die bandwidth, CoWoS, EMIB, hybrid bonding">
<link rel="canonical" href="https://www.chipfoundryservices.com/chiplet">
<meta property="og:type" content="website"><meta property="og:site_name" content="Chip Foundry Services"><meta property="og:title" content="Chiplet &amp; Advanced Packaging Yield Simulator"><meta property="og:description" content="Compare monolithic and chiplet yield, cost, assembly loss, and die-to-die performance."><meta property="og:url" content="https://www.chipfoundryservices.com/chiplet"><meta property="og:image" content="https://www.chipfoundryservices.com/og-image.png">
<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="Chiplet &amp; Advanced Packaging Yield Simulator"><meta name="twitter:description" content="Free online chiplet yield, cost, and packaging trade-off simulator."><meta name="twitter:image" content="https://www.chipfoundryservices.com/og-image.png">
<script type="application/ld+json">{"@context":"https://schema.org","@type":"SoftwareApplication","name":"Chiplet and Advanced Packaging Yield Simulator","url":"https://www.chipfoundryservices.com/chiplet","applicationCategory":"EngineeringApplication","operatingSystem":"Web browser","description":"Online chiplet yield, cost, assembly, and die-to-die packaging simulator.","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"publisher":{"@type":"Organization","name":"Chip Foundry Services LLC","url":"https://www.chipfoundryservices.com/"}}</script>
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
  <h1>Chiplet &amp; Advanced Packaging Simulator</h1>
  <p class="lede">
    Model <b>when splitting a giant monolithic accelerator die into chiplets pays off</b>
    &mdash; then run it: the simulation executes on the Chip Foundry Services server. Defect-limited
    yield is <b>super-linear in die area</b> &mdash; random particle defects at density <code>D0</code> kill any
    die they land on, so a reticle-sized SoC (the clustered negative-binomial law
    <code>Y = (1 + A&middot;D0/alpha)<sup>-alpha</sup></code>) can yield below 50%. <b>Disaggregation</b> cuts
    the design into <code>N</code> smaller chiplets that each yield far better &mdash; but you now pay for a
    <b>package</b> that wires them back together, <b>lose parts at assembly</b>, and <b>burn energy</b> shuttling
    bits across die boundaries. Chiplets are tested first (<b>known-good-die</b>): coverage <code>t</code> catches
    most bad dies, but escapes get built into a package and scrap the whole unit. System yield =
    <code>KGD &times; assembly</code>. Each packaging class &mdash; organic MCM, EMIB silicon bridge, CoWoS
    interposer, 3D hybrid bond &mdash; sets the <b>die-to-die bandwidth density</b> (GB/s per mm of shoreline) and
    the <b>energy per bit</b>. The node returns the monolithic-vs-chiplet <b>cost per good part</b>, the
    <b>system yield</b>, the <b>beachfront bandwidth</b> and interconnect power, the <b>optimal chiplet count</b>,
    and the operating <b>regime</b>. Reduced-order educational model. See also the
    <a href="/specdec">speculative-decoding</a>, <a href="/moe">Mixture-of-Experts</a>,
    <a href="/flashattention">FlashAttention</a>, <a href="/quantization">quantization</a>,
    <a href="/kvcache">KV-cache</a>, <a href="/hbm">HBM bandwidth</a>,
    <a href="/systolic">systolic array</a>, <a href="/parallelism">3D-parallelism</a>,
    <a href="/power">power &amp; thermal</a>, <a href="/transistor">transistor I-V</a>,
    <a href="/thermal">thermal</a>, <a href="/yield">die-yield</a> and
    <a href="/lithography">lithography</a> simulators and the
    <a href="/edge/">compute-pool status</a>.
  </p>

  <div class="grid">
    <!-- ============ controls ============ -->
    <form class="card" id="form" onsubmit="return false;">
      <div class="presets">
        <span class="preset" data-p="mi300">AMD MI300-class</span>
        <span class="preset" data-p="epyc">EPYC 8-chiplet</span>
        <span class="preset" data-p="mono">Small monolith</span>
        <span class="preset" data-p="stack3d">3D hybrid bond</span>
      </div>

      <label>Design area (monolith-equiv) <span class="val" id="v_area">800 mm²</span></label>
      <input type="range" id="die_area_mm2" min="50" max="2600" step="10" value="800">

      <label>Number of chiplets <span class="val" id="v_n">4</span></label>
      <input type="range" id="num_chiplets" min="1" max="16" step="1" value="4">

      <label>Defect density D<sub>0</sub> <span class="val" id="v_d0">0.10 /cm²</span></label>
      <input type="range" id="defect_density_d0" min="0.01" max="2" step="0.01" value="0.1">

      <label>Defect clustering &alpha; <span class="val" id="v_alpha">3.0</span></label>
      <input type="range" id="clustering_alpha" min="0.5" max="10" step="0.1" value="3">

      <label>Packaging <span class="val" id="v_pkg">Si interposer (CoWoS)</span></label>
      <input type="range" id="packaging_type" min="1" max="4" step="1" value="3">

      <label>KGD test coverage <span class="val" id="v_kgd">95%</span></label>
      <input type="range" id="kgd_coverage" min="0" max="0.999" step="0.01" value="0.95">

      <label>Assembly yield / join <span class="val" id="v_join">99.8%</span></label>
      <input type="range" id="assembly_yield_join" min="0.9" max="1" step="0.001" value="0.998">

      <label>Die-to-die traffic <span class="val" id="v_traffic">2.0 TB/s</span></label>
      <input type="range" id="d2d_traffic_tbps" min="0.1" max="20" step="0.1" value="2">

      <label>Wafer cost <span class="val" id="v_wcost">$16,000</span></label>
      <input type="range" id="wafer_cost_usd" min="1000" max="30000" step="500" value="16000">

      <button class="run" id="run">Run simulation</button>
    </form>

    <!-- ============ results ============ -->
    <div class="card">
      <div class="viz" id="viz1"><svg viewBox="0 0 600 360" id="svg1"></svg></div>
      <div class="vizcap"><b>Cost-per-good-part savings vs chiplet count</b> N. Each bar is how much cheaper the disaggregated design is than one monolithic die: it rises as smaller chiplets yield better, then flattens or falls once packaging, assembly loss and known-good-die escapes pile up. The dashed line marks <b>1&times;</b> (break-even) and the dark outline marks your N; the tallest bar is the <b>optimal N</b></div>
      <div class="viz" id="viz2"><svg viewBox="0 0 600 240" id="svg2"></svg></div>
      <div class="vizcap">Left: <b>savings vs defect density</b> D<sub>0</sub> &mdash; chiplets win harder as wafers get dirtier and big dies yield worse (the dashed vertical line and dot mark your D<sub>0</sub>). Right: the <b>yield &amp; cost budget</b> &mdash; monolithic vs chiplet per-die yield, the system yield after KGD and assembly, and the die-to-die <b>shoreline bandwidth utilization</b></div>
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
    <pre>curl -X POST https://www.chipfoundryservices.com/edge/chiplet \
  -H "Content-Type: application/json" \
  -d '{"die_area_mm2":800,"num_chiplets":4,"defect_density_d0":0.10,
       "clustering_alpha":3,"packaging_type":3,"kgd_coverage":0.95,
       "assembly_yield_join":0.998,"d2d_traffic_tbps":2,"wafer_cost_usd":16000}'</pre>
    Returns JSON with <code>outputs</code> (format, packaging, chiplet_area_mm2, gross_die_mono,
    gross_die_chiplet, mono_yield_percent, chiplet_yield_percent, kgd_yield_percent, assembly_yield_percent,
    system_yield_percent, mono_cost_per_good_usd, silicon_cost_usd, package_cost_usd,
    chiplet_cost_per_good_usd, savings_x, shoreline_mm, avail_d2d_bw_tbps, bw_utilization_percent,
    beachfront_limited, d2d_energy_pj_bit, d2d_power_w, link_power_penalty_w, stack_thermal_rise_c,
    optimal_n, optimal_savings_x, verdict), the full <code>profile</code>
    (16-point <code>savings_vs_n</code> and <code>yield_vs_n</code> sweeps, 48-point
    <code>savings_vs_d0</code> sweep, plus <code>num_chiplets</code>, <code>optimal_n</code>,
    <code>savings_x</code>, <code>system_yield_percent</code>, <code>mono_yield_percent</code>,
    <code>chiplet_yield_percent</code>, <code>bw_utilization_percent</code>, <code>d2d_power_w</code>),
    the serving <code>node</code>, and <code>compute_ms</code>. Endpoint aliases
    <code>/edge/chiplets</code>, <code>/edge/packaging</code>, <code>/edge/disaggregation</code>,
    <code>/edge/cowos</code>, <code>/edge/interposer</code>, <code>/edge/d2d</code>.
  </div>
</div>

<script>
const $ = id => document.getElementById(id);
const fields = ["die_area_mm2","num_chiplets","defect_density_d0","clustering_alpha","packaging_type","kgd_coverage","assembly_yield_join","d2d_traffic_tbps","wafer_cost_usd"];
const labels = {die_area_mm2:"v_area", num_chiplets:"v_n", defect_density_d0:"v_d0", clustering_alpha:"v_alpha", packaging_type:"v_pkg", kgd_coverage:"v_kgd", assembly_yield_join:"v_join", d2d_traffic_tbps:"v_traffic", wafer_cost_usd:"v_wcost"};
const PKGNAMES = {1:"Organic substrate (MCM)", 2:"Silicon bridge (EMIB)", 3:"Si interposer (CoWoS)", 4:"3D hybrid bond"};

function syncLabels(){
  for(const f of fields){
    let v = parseFloat($(f).value), out;
    if(f==="die_area_mm2")              out = fmt(v,0) + " mm²";
    else if(f==="num_chiplets")         out = String(v) + (v<=1 ? " (monolithic)" : " chiplets");
    else if(f==="defect_density_d0")    out = v.toFixed(2) + " /cm²";
    else if(f==="clustering_alpha")     out = v.toFixed(1);
    else if(f==="packaging_type")       out = PKGNAMES[v] || v;
    else if(f==="kgd_coverage")         out = (v*100).toFixed(0) + "%";
    else if(f==="assembly_yield_join")  out = (v*100).toFixed(1) + "%";
    else if(f==="d2d_traffic_tbps")     out = v.toFixed(1) + " TB/s";
    else if(f==="wafer_cost_usd")       out = "$" + v.toLocaleString();
    else out = v;
    $(labels[f]).innerHTML = out;
  }
}
fields.forEach(f => $(f).addEventListener("input", syncLabels));

const presets = {
  // die_area_mm2, num_chiplets, defect_density_d0, clustering_alpha, packaging_type, kgd_coverage, assembly_yield_join, d2d_traffic_tbps, wafer_cost_usd
  mi300:   {die_area_mm2:1020, num_chiplets:8,  defect_density_d0:0.10, clustering_alpha:3, packaging_type:4, kgd_coverage:0.97, assembly_yield_join:0.998, d2d_traffic_tbps:4,  wafer_cost_usd:18000},
  epyc:    {die_area_mm2:600,  num_chiplets:8,  defect_density_d0:0.12, clustering_alpha:3, packaging_type:1, kgd_coverage:0.98, assembly_yield_join:0.999, d2d_traffic_tbps:0.5, wafer_cost_usd:12000},
  mono:    {die_area_mm2:120,  num_chiplets:4,  defect_density_d0:0.05, clustering_alpha:4, packaging_type:3, kgd_coverage:0.95, assembly_yield_join:0.998, d2d_traffic_tbps:1,  wafer_cost_usd:10000},
  stack3d: {die_area_mm2:1600, num_chiplets:4,  defect_density_d0:0.20, clustering_alpha:2, packaging_type:4, kgd_coverage:0.95, assembly_yield_join:0.997, d2d_traffic_tbps:8,  wafer_cost_usd:20000},
};
document.querySelectorAll(".preset").forEach(el=>{
  el.onclick = () => { const p = presets[el.dataset.p]; for(const k in p) $(k).value = p[k]; syncLabels(); run(); };
});
syncLabels();

const plain = s => String(s).replace(/ -- /g," \u2014 ").replace(/ ?-> ?/g," \u2192 ").replace(/(\d) x (\d)/g,"$1 \u00d7 $2").replace(/(\d)x\b/g,"$1\u00d7").replace(/mm\^2/g,"mm\u00b2").replace(/ x assembly/g," \u00d7 assembly");
function fmt(n, d=1){ return Number(n).toLocaleString(undefined,{maximumFractionDigits:d}); }
function fmtSig(n){
  const a = Math.abs(n);
  if(a===0) return "0";
  if(a>=1000) return fmt(n,0);
  if(a>=1) return fmt(n,1);
  if(a>=0.01) return fmt(n,3);
  return n.toExponential(1);
}

// ================= REPLACED-FOR-CHIPLET drawing block =================

// ---- viz 1: cost-savings vs chiplet count N (bars), break-even line, optimal N ----
function drawRouting(r){
  const o = r.outputs, p = r.profile;
  const VW=600, VH=360, padL=48, padR=150, padT=22, padB=44;
  const svg = (p.savings_vs_n && p.savings_vs_n.length) ? p.savings_vs_n : [[1,1]];
  const n = svg.length;
  const curN = p.num_chiplets, optN = p.optimal_n;
  const ymax = Math.max(1.05, Math.max(...svg.map(d=>d[1]))) * 1.15;
  const plotW = VW-padL-padR, plotH = VH-padT-padB;
  const Y = v => padT + (1 - Math.min(Math.max(v,0),ymax)/ymax) * plotH;
  const bw = plotW / n * 0.78, gap = plotW / n * 0.22;
  const parts = [];
  const grid = (val,col,lab,dash) => {
    const yy=Y(val);
    parts.push(`<line x1="${padL}" y1="${yy.toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${yy.toFixed(1)}" stroke="${col}" stroke-width="1"${dash?` stroke-dasharray="${dash}"`:""}/>`);
    if(lab) parts.push(`<text x="${(padL-5).toFixed(1)}" y="${(yy+3).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="end">${lab}</text>`);
  };
  grid(0, "#c3c9d2", "0");
  if(Math.round(ymax)>1) grid(Math.round(ymax), "#eef1f4", fmt(Math.round(ymax),0)+"×");
  parts.push(`<line x1="${padL}" y1="${padT}" x2="${padL}" y2="${(VH-padB).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  // bars: green normally, brighter for the optimal N, dark outline for the current N
  svg.forEach((d,i)=>{
    const nn=d[0], sv=d[1];
    const x = padL + i*(bw+gap) + gap*0.5;
    const below = sv < 1.0;
    const col = (nn===optN) ? "#07C160" : (below ? "#e2b4ab" : "#8fce9f");
    parts.push(`<rect x="${x.toFixed(1)}" y="${Y(sv).toFixed(1)}" width="${bw.toFixed(1)}" height="${(Y(0)-Y(sv)).toFixed(1)}" fill="${col}"/>`);
    if(nn===curN){
      parts.push(`<rect x="${x.toFixed(1)}" y="${Y(sv).toFixed(1)}" width="${bw.toFixed(1)}" height="${(Y(0)-Y(sv)).toFixed(1)}" fill="none" stroke="#16181d" stroke-width="2"/>`);
      parts.push(`<text x="${(x+bw/2).toFixed(1)}" y="${(Y(sv)-4).toFixed(1)}" fill="#16181d" font-size="10" font-weight="700" text-anchor="middle">${fmt(sv,2)}×</text>`);
    }
    if(i%2===0 || n<=16) parts.push(`<text x="${(x+bw/2).toFixed(1)}" y="${(VH-padB+12).toFixed(1)}" fill="#6b7280" font-size="8.5" text-anchor="middle">${nn}</text>`);
  });
  // break-even line at 1x
  grid(1.0, "#c0392b", "1×", "5 3");
  // optimal-N marker
  const oi = svg.findIndex(d=>d[0]===optN);
  if(oi>=0){ const ox = padL + oi*(bw+gap) + gap*0.5 + bw/2; parts.push(`<text x="${ox.toFixed(1)}" y="${(Y(svg[oi][1])-4).toFixed(1)}" fill="#0a7a43" font-size="9" font-weight="700" text-anchor="middle">opt</text>`); }
  // legend / key metrics
  const lx = VW-padR+12; let ly = padT+6;
  const kv = (k,v,col) => { parts.push(`<text x="${lx}" y="${ly+3}" fill="#6b7280" font-size="10">${k}</text>`); ly+=13; parts.push(`<text x="${lx}" y="${ly+3}" fill="${col||'#16181d'}" font-size="13" font-weight="700">${v}</text>`); ly+=21; };
  kv("savings (your N)", fmt(o.savings_x,2)+"×", o.savings_x>=1 ? "#0a7a43" : "#c0392b");
  kv("system yield", fmt(o.system_yield_percent,0)+"%", o.system_yield_percent>=80 ? "#0a7a43" : "#c0392b");
  kv("mono → chiplet die Y", fmt(o.mono_yield_percent,0)+"% → "+fmt(o.chiplet_yield_percent,0)+"%", "#16181d");
  kv("optimal N", optN+" ("+fmt(o.optimal_savings_x,2)+"×)", "#0a7a43");
  kv("D2D shoreline use", fmt(o.bw_utilization_percent,0)+"%", o.beachfront_limited ? "#9a6b00" : "#0a7a43");
  parts.push(`<text x="${((padL+VW-padR)/2).toFixed(1)}" y="${(VH-4).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle">number of chiplets N (design split into N dies)</text>`);
  parts.push(`<text x="13" y="${((padT+VH-padB)/2).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle" transform="rotate(-90 13 ${((padT+VH-padB)/2).toFixed(1)})">cost/good-part savings vs monolithic</text>`);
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
    parts.push(`<text x="${(box.x0+box.w+4).toFixed(1)}" y="${(cy+3).toFixed(1)}" fill="#c0392b" font-size="8.5" text-anchor="start">${opt.capLabel||"cap"}</text>`);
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

// ---- viz 2: savings-vs-defect-density curve + yield/cost budget bars ----
function drawBudget(r){
  const o = r.outputs, p = r.profile;
  const VW=600, VH=240;
  const parts = [];
  const gap=48, w=(VW-gap*3)/2, h=150, y0=34;
  // left: savings vs defect density D0 (rising), break-even line + current-D0 marker
  const d0cur = (r.inputs && r.inputs.defect_density_d0) || o.__d0 || p.__d0 || 0.1;
  sweepPanel(parts, {x0:gap, y0:y0, w:w, h:h},
    p.savings_vs_d0, d0cur, o.savings_x,
    {scale:1, color:"#0a7a43", cap:1.0, capLabel:"1×",
     xfmt:v=>fmt(v,2), title:"Savings vs defect density D₀", xlab:"defect density D₀ (defects/cm²)",
     markLabel:"D₀ "+fmt(d0cur,2)});
  parts.push(`<text x="${gap}" y="18" fill="#6b7280" font-size="10">savings</text>`);
  // right: yield & cost budget bars
  const rx = gap*2+w;
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0-4).toFixed(1)}" fill="#16181d" font-size="11" font-weight="600" text-anchor="middle">Yield &amp; link budget</text>`);
  budgetBars(parts, {x0:rx, y0:y0+6, w:w, h:h-6})([
    {k:"Monolithic die yield", v:o.mono_yield_percent,    color:o.mono_yield_percent<50 ? "#c0392b" : "#e0821a"},
    {k:"Chiplet die yield",    v:o.chiplet_yield_percent, color:"#07C160"},
    {k:"System yield (KGD×asm)",v:o.system_yield_percent, color:o.system_yield_percent<80 ? "#c0392b" : "#3f78c4"},
    {k:"D2D shoreline use",    v:o.bw_utilization_percent,color:o.beachfront_limited ? "#c0392b" : "#8a63d2"},
  ]);
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0+h+24).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">mono vs chiplet yield, system yield &amp; link utilization</text>`);
  $("viz2").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg2">'+parts.join("")+'</svg>';
}
// ================= end replaced block =================

function showMetrics(r){
  const o = r.outputs, inp = r.inputs;
  const rows = [
    ["Configuration", plain(o.format)],
    ["Cost/good-part savings", fmt(o.savings_x,2)+"× vs monolithic"],
    ["Chiplet area (each)", fmt(o.chiplet_area_mm2,0)+" mm²"],
    ["Gross dies/wafer (mono → chiplet)", fmt(o.gross_die_mono,0)+" → "+fmt(o.gross_die_chiplet,0)],
    ["Monolithic die yield", fmt(o.mono_yield_percent,1)+" %"],
    ["Chiplet die yield (each)", fmt(o.chiplet_yield_percent,1)+" %"],
    ["Known-good-die yield", fmt(o.kgd_yield_percent,1)+" %"],
    ["Assembly yield", fmt(o.assembly_yield_percent,1)+" %"],
    ["System yield (KGD × assembly)", fmt(o.system_yield_percent,1)+" %"],
    ["Monolithic cost / good part", "$"+fmt(o.mono_cost_per_good_usd,0)],
    ["Chiplet silicon cost", "$"+fmt(o.silicon_cost_usd,0)],
    ["Package cost", "$"+fmt(o.package_cost_usd,0)],
    ["Chiplet cost / good part", "$"+fmt(o.chiplet_cost_per_good_usd,0)],
    ["Packaging class", o.packaging],
    ["Die-to-die shoreline", fmt(o.shoreline_mm,0)+" mm"],
    ["Available D2D bandwidth", fmt(o.avail_d2d_bw_tbps,1)+" TB/s"],
    ["D2D bandwidth utilization", fmt(o.bw_utilization_percent,0)+" %"+(o.beachfront_limited?" (beachfront-limited)":"")],
    ["D2D interconnect energy", fmt(o.d2d_energy_pj_bit,2)+" pJ/bit"],
    ["D2D link power", fmt(o.d2d_power_w,1)+" W (+"+fmt(o.link_power_penalty_w,1)+" W vs on-die)"],
    ["Stack thermal rise", fmt(o.stack_thermal_rise_c,0)+" °C"],
    ["Optimal chiplet count N", o.optimal_n+" ("+fmt(o.optimal_savings_x,2)+"×)"],
  ];
  $("metrics").innerHTML = "<thead><tr><th>Metric</th><th style='text-align:right'>Value</th></tr></thead><tbody>"
    + rows.map(x=>`<tr><td>${x[0]}</td><td class="num">${x[1]}</td></tr>`).join("") + "</tbody>";

  const v = $("verdict");
  v.style.display = "block";
  v.textContent = "Result: " + plain(o.verdict);
  if(/^chiplet-win/.test(o.verdict)){ v.style.background="#e7f7ee"; v.style.color="#0a7a43"; }
  else if(/^monolithic-better/.test(o.verdict)){ v.style.background="#fdecea"; v.style.color="#c0392b"; }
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
  const queries = [["Chiplet","chiplet"], ["", "advanced packaging"], ["", "known good die"]];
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
    const res = await fetch("/edge/chiplet", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(body)});
    if(!res.ok) throw new Error("HTTP "+res.status);
    const r = await res.json();
    if(r.error) throw new Error(r.error);
    drawRouting(r); drawBudget(r); showMetrics(r);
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
<div style="max-width:1040px;margin:0 auto;padding:0 16px 24px">
<section class="card guide" id="guide">
    <h2>What the simulator calculates</h2>
    <p>A <b>die</b> is one chip cut from a wafer. A random <b>defect</b> can ruin it, and a large die is more likely to catch one. <b>Chiplets</b> replace one large die with several small ones joined inside one package. <b>Yield</b> is the share of parts that work.</p>
    <h3>1. Yield of one die</h3>
    $$Y=\left(1+\frac{A\,D_0}{\alpha}\right)^{-\alpha}$$
    <p>\(A\) is the die area in square centimetres, \(D_0\) the defects per square centimetre and \(\alpha\) how strongly defects cluster.</p>
    <h3>2. Area of one chiplet</h3>
    $$A_c=\frac{A}{N}\,(1+p)$$
    <p>\(N\) is the number of chiplets and \(p\) the extra area for the circuits that talk between them, here 6%.</p>
    <h3>3. Bad dies that slip through testing</h3>
    $$f=\frac{(1-Y_c)(1-c)}{Y_c+(1-Y_c)(1-c)},\qquad Y_{\mathrm{sys}}=(1-f)^N\,y^N$$
    <p>\(Y_c\) is the chiplet die yield, \(c\) the share of bad dies the test catches and \(y\) the chance that attaching one die succeeds. One bad die or one failed attachment scraps the whole package.</p>
    <h3>4. Cost of one good part</h3>
    $$C_{\mathrm{chiplet}}=\frac{N\,\dfrac{C_w}{G\,Y_c}+C_{\mathrm{pkg}}}{Y_{\mathrm{sys}}},\qquad S=\frac{C_{\mathrm{one\,die}}}{C_{\mathrm{chiplet}}}$$
    <p>\(C_w\) is the wafer cost, \(G\) the number of dies that fit on a 300 mm wafer and \(C_{\mathrm{pkg}}\) the package cost. When the savings \(S\) is above 1, chiplets are cheaper.</p>

    <h2>Worked example: the page's starting settings</h2>
    <p>An 800 mm² design split into 4 chiplets, 0.10 defects per cm², clustering 3, a silicon interposer, 95% test coverage, 99.8% attachment success and a $16,000 wafer.</p>
    <ol>
      <li>As one die: yield is \((1+8\times0.10/3)^{-3}=49.2\%\). With 68 dies per wafer, one good die costs $478.</li>
      <li>Each chiplet is \(800/4\times1.06=212\ \mathrm{mm}^2\), and its yield is 81.5%. With 276 dies per wafer, four good dies cost $285.</li>
      <li>System yield after testing and assembly is 94.8%.</li>
      <li>The package costs $89, so one good part costs \((285+89)/0.948=\$394\).</li>
      <li>Savings are \(478/394=1.21\). Chiplets win.</li>
    </ol>

    <h2>Savings against design size</h2>
    <p>The lines use the starting settings with three defect densities. Above the dashed line, chiplets are cheaper. Small designs are cheaper as one die. The lines are jagged because only whole dies fit on a wafer, so the count jumps as the die size changes.</p>
    <div class="chart"><svg viewBox="0 0 640 350" role="img" aria-label="Chiplet savings rise with design area and with defect density."><line x1="58" x2="620" y1="298.0" y2="298.0" stroke="#333333"/><text x="50" y="302.0" text-anchor="end" font-size="11" fill="#a3a3a3">0×</text><line x1="58" x2="620" y1="263.1" y2="263.1" stroke="#333333"/><text x="50" y="267.1" text-anchor="end" font-size="11" fill="#a3a3a3">0.5×</text><line x1="58" x2="620" y1="228.3" y2="228.3" stroke="#333333"/><text x="50" y="232.3" text-anchor="end" font-size="11" fill="#a3a3a3">1×</text><line x1="58" x2="620" y1="193.4" y2="193.4" stroke="#333333"/><text x="50" y="197.4" text-anchor="end" font-size="11" fill="#a3a3a3">1.5×</text><line x1="58" x2="620" y1="158.6" y2="158.6" stroke="#333333"/><text x="50" y="162.6" text-anchor="end" font-size="11" fill="#a3a3a3">2×</text><line x1="58" x2="620" y1="123.7" y2="123.7" stroke="#333333"/><text x="50" y="127.7" text-anchor="end" font-size="11" fill="#a3a3a3">2.5×</text><line x1="58" x2="620" y1="88.9" y2="88.9" stroke="#333333"/><text x="50" y="92.9" text-anchor="end" font-size="11" fill="#a3a3a3">3×</text><line x1="58" x2="620" y1="54.0" y2="54.0" stroke="#333333"/><text x="50" y="58.0" text-anchor="end" font-size="11" fill="#a3a3a3">3.5×</text><line x1="58" x2="620" y1="228.3" y2="228.3" stroke="#a3a3a3" stroke-width="1.5" stroke-dasharray="6 4"><title>Break-even: 1×</title></line><text x="58.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">100</text><text x="170.4" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">400</text><text x="282.8" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">700</text><text x="395.2" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">1000</text><text x="507.6" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">1300</text><text x="620.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">1600</text><polyline fill="none" stroke="#199e70" stroke-width="2" points="58.0,272.4 65.5,268.9 73.0,266.8 80.5,264.3 88.0,262.4 95.5,260.7 103.0,256.7 110.5,256.0 117.9,254.8 125.4,254.1 132.9,250.9 140.4,251.4 147.9,248.1 155.4,247.8 162.9,246.8 170.4,248.6 177.9,244.8 185.4,240.6 192.9,242.3 200.4,240.8 207.9,241.7 215.4,243.0 222.9,235.4 230.3,238.6 237.8,233.1 245.3,234.8 252.8,236.7 260.3,230.9 267.8,234.0 275.3,230.4 282.8,232.7 290.3,233.7 297.8,234.8 305.3,228.6 312.8,229.8 320.3,231.1 327.8,232.3 335.3,225.8 342.7,214.5 350.2,214.3 357.7,215.9 365.2,217.8 372.7,217.5 380.2,221.4 387.7,221.1 395.2,223.0 402.7,224.9 410.2,224.7 417.7,224.5 425.2,210.8 432.7,213.1 440.2,215.5 447.7,216.5 455.1,216.2 462.6,215.9 470.1,210.5 477.6,210.2 485.1,209.9 492.6,215.8 500.1,195.0 507.6,194.5 515.1,194.2 522.6,197.9 530.1,197.5 537.6,197.2 545.1,201.0 552.6,200.7 560.1,200.3 567.5,200.0 575.0,199.6 582.5,199.2 590.0,198.9 597.5,202.9 605.0,207.0 612.5,206.7 620.0,206.3"/><line x1="58" x2="74" y1="18" y2="18" stroke="#199e70" stroke-width="3"/><text x="79" y="22" font-size="12" fill="#a3a3a3">0.05 defects per cm²</text><polyline fill="none" stroke="#3987e5" stroke-width="2" points="58.0,271.4 65.5,267.4 73.0,265.0 80.5,262.1 88.0,259.9 95.5,257.7 103.0,253.2 110.5,252.1 117.9,250.5 125.4,249.5 132.9,245.6 140.4,245.7 147.9,241.7 155.4,241.1 162.9,239.6 170.4,241.3 177.9,236.7 185.4,231.4 192.9,233.0 200.4,231.0 207.9,231.7 215.4,232.9 222.9,223.4 230.3,227.0 237.8,219.9 245.3,221.7 252.8,223.5 260.3,216.1 267.8,219.6 275.3,214.8 282.8,217.2 290.3,218.2 297.8,219.2 305.3,211.0 312.8,212.1 320.3,213.4 327.8,214.6 335.3,206.0 342.7,191.1 350.2,190.3 357.7,192.1 365.2,194.0 372.7,193.2 380.2,198.0 387.7,197.3 395.2,199.4 402.7,201.6 410.2,200.9 417.7,200.1 425.2,181.5 432.7,184.3 440.2,187.2 447.7,188.2 455.1,187.4 462.6,186.7 470.1,178.9 477.6,178.0 485.1,177.2 492.6,185.2 500.1,156.1 507.6,155.1 515.1,154.0 522.6,158.9 530.1,157.9 537.6,157.0 545.1,162.1 552.6,161.2 560.1,160.2 567.5,159.3 575.0,158.4 582.5,157.5 590.0,156.5 597.5,162.1 605.0,167.8 612.5,166.9 620.0,166.1"/><line x1="243" x2="259" y1="18" y2="18" stroke="#3987e5" stroke-width="3"/><text x="264" y="22" font-size="12" fill="#a3a3a3">0.10 defects per cm²</text><polyline fill="none" stroke="#d95926" stroke-width="2" points="58.0,269.1 65.5,264.4 73.0,261.3 80.5,257.6 88.0,254.5 95.5,251.5 103.0,245.7 110.5,243.9 117.9,241.3 125.4,239.5 132.9,234.1 140.4,233.7 147.9,228.1 155.4,226.8 162.9,224.2 170.4,225.6 177.9,219.2 185.4,211.6 192.9,213.1 200.4,209.8 207.9,210.0 215.4,210.9 222.9,197.6 230.3,201.8 237.8,191.4 245.3,193.1 252.8,195.0 260.3,184.0 267.8,188.4 275.3,180.9 282.8,183.7 290.3,184.4 297.8,185.2 305.3,172.9 312.8,173.9 320.3,175.1 327.8,176.3 335.3,163.4 342.7,140.7 350.2,138.7 357.7,140.7 365.2,143.0 372.7,141.1 380.2,147.9 387.7,146.1 395.2,148.9 402.7,151.8 410.2,150.1 417.7,148.5 425.2,119.3 432.7,123.2 440.2,127.2 447.7,128.4 455.1,126.6 462.6,124.8 470.1,112.5 477.6,110.6 485.1,108.7 492.6,121.4 500.1,75.1 507.6,73.0 515.1,70.9 522.6,78.4 530.1,76.4 537.6,74.4 545.1,82.4 552.6,80.5 560.1,78.6 567.5,76.7 575.0,74.8 582.5,73.0 590.0,71.1 597.5,80.1 605.0,89.4 612.5,87.8 620.0,86.1"/><line x1="428" x2="444" y1="18" y2="18" stroke="#d95926" stroke-width="3"/><text x="449" y="22" font-size="12" fill="#a3a3a3">0.20 defects per cm²</text><circle cx="320.3" cy="213.4" r="4" fill="#3987e5"><title>Starting settings: 1.21×</title></circle><text x="339.0" y="342" text-anchor="middle" font-size="12" fill="#a3a3a3">Design area (mm²)</text><text transform="translate(16 176.0) rotate(-90)" text-anchor="middle" font-size="12" fill="#a3a3a3">Savings over one die</text></svg></div>
    <details><summary>Show the chart values</summary><div class="tbl"><table><thead><tr><th>Design area</th><th>0.05 defects</th><th>0.10 defects</th><th>0.20 defects</th></tr></thead><tbody><tr><td>100 mm²</td><td>0.37×</td><td>0.38×</td><td>0.41×</td></tr><tr><td>200 mm²</td><td>0.54×</td><td>0.58×</td><td>0.67×</td></tr><tr><td>400 mm²</td><td>0.71×</td><td>0.81×</td><td>1.04×</td></tr><tr><td>800 mm²</td><td>0.96×</td><td>1.21×</td><td>1.76×</td></tr><tr><td>1200 mm²</td><td>1.25×</td><td>1.71×</td><td>2.66×</td></tr><tr><td>1600 mm²</td><td>1.31×</td><td>1.89×</td><td>3.04×</td></tr></tbody></table></div></details>

    <h2>The four presets compared</h2>
    <div class="tbl"><table>
      <thead><tr><th>Preset</th><th>One die</th><th>Chiplets</th><th>Savings</th><th>Link use</th><th>Result</th></tr></thead>
      <tbody>
<tr><td>AMD MI300-class</td><td>$833</td><td>$579</td><td>1.44×</td><td>2%</td><td>Chiplets win</td></tr>
<tr><td>EPYC 8-chiplet</td><td>$260</td><td>$142</td><td>1.84×</td><td>14%</td><td>Chiplets win</td></tr>
<tr><td>Small monolith</td><td>$21</td><td>$69</td><td>0.31×</td><td>9%</td><td>One die is better</td></tr>
<tr><td>3D hybrid bond</td><td>$4,225</td><td>$1,835</td><td>2.30×</td><td>5%</td><td>Chiplets win</td></tr>
      </tbody>
    </table></div>
    <p>The preset names are illustrations. They are not data about those products. In the EPYC preset the traffic uses 14% of what the model's organic-substrate link can carry.</p>

    <h2>What changes the answer</h2>
    <ul>
      <li><b>Only 2 chiplets:</b> savings fall from 1.21× to 1.01×, about break-even.</li>
      <li><b>8 chiplets:</b> savings rise to 1.34×.</li>
      <li><b>Twice the defects</b> (0.20 per cm²): savings rise to 1.76×.</li>
      <li><b>Weak testing</b> (50% coverage): savings fall to 0.83×, so one die is then cheaper.</li>
    </ul>

    <h2>Limits of this model</h2>
    <ul>
      <li>It leaves out design cost, masks for each new chiplet and test cost. These argue for fewer chiplets than the chart's best count.</li>
      <li>All chiplets are the same size and use the same wafer process.</li>
      <li>Link capacity assumes one die edge per chiplet carries traffic. Real stacked links use area, not edge.</li>
      <li>Package prices and link figures are round teaching values, not supplier quotes.</li>
      <li>It is for learning the trends. A real decision needs foundry and packaging data.</li>
    </ul>

    <h2>Questions</h2>
    <details><summary>Why is a large die so much harder to make?</summary><p>Each extra bit of area is another chance to catch a defect, so yield drops faster than a simple share of area would suggest.</p></details>
    <details><summary>What is a known good die?</summary><p>A chiplet that has passed testing before it is put into a package.</p></details>
    <details><summary>Do chiplets always save money?</summary><p>No. For a small design the package and assembly cost more than the yield gain is worth.</p></details>
    <p>Related simulators: <a href="/yield">die yield</a>, <a href="/interconnect">interconnect</a> and <a href="/thermal">thermal</a>.</p>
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
