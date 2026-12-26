<?php
// EDA place-and-route simulator (Rent's-rule wirelength + routing congestion +
// logic/interconnect timing) — customer-facing page. Heavy lifting runs on the
// Chip Foundry Services server: this page POSTs the design size (instance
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
<meta name="description" content="Run a physical-design place-and-route simulation in your browser — computed on the Chip Foundry Services server. Estimate the average net length from Rent's rule (wirelength grows as N^(p-0.5) with the Rent exponent p and standard-cell pitch), balance routing demand against the track supply the metal stack provides to get a routing-congestion number, and walk a logic + interconnect critical path — including a congestion-driven detour penalty — to get the maximum clock frequency Fmax and timing slack. Sweep across placement utilization to expose the density/congestion/timing sweet spot: denser packing shortens wires and helps timing until routing congestion forces detours and it turns around. See the same wirelength, congestion, metal-layer, routing-pitch and utilization trade-offs that decide whether a block routes clean and closes timing at the datacenter, GPU-block and congested corners.">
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
  <h1>EDA Place-and-Route Simulator</h1>
  <p class="lede">
    Model <b>whether a block routes clean and closes timing</b> &mdash; then run it: the simulation executes on
    the Chip Foundry Services server. Place-and-route turns a netlist into geometry, and two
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
    <p class="src">Kun Liu, Chief Executive Officer, Chip Foundry Services LLC.</p>
    <div class="kb-body" id="kbBody"></div>
  </div>

  <div class="api">
    <b>Developer API</b> — same simulation over HTTP:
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
  gpu:       {instance_count_k:1200, avg_fanout:3.5, rent_exponent:0.63, utilization_target:70, aspect_ratio:1.2, metal_layers:13, cell_area_um2:0.25, clock_ghz:1.0, routing_pitch_nm:60},
  congested: {instance_count_k:1000, avg_fanout:3.5, rent_exponent:0.65, utilization_target:85, aspect_ratio:1.5, metal_layers:9,  cell_area_um2:0.40, clock_ghz:1.5, routing_pitch_nm:80},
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
    <p><b>Place-and-route</b> puts a chip's logic cells on the die and then draws the wires between them. <b>Utilization</b> is the share of the core area that cells occupy.</p>
    <h3>1. Core area and cell spacing</h3>
    $$A=\frac{N A_c}{u},\qquad g=\sqrt{\frac{A_c}{u}}$$
    <p>\(N\) is the number of cells, \(A_c\) the area of one cell, \(u\) the utilization and \(g\) the spacing between cells.</p>
    <h3>2. Average wire length (Rent's rule)</h3>
    $$\bar{L}=1.5\,N^{\,p-0.5}\,g$$
    <p>A higher Rent exponent \(p\) means more connections between distant parts, so wires get longer.</p>
    <h3>3. Congestion: demand against supply</h3>
    $$D=N\,\bar{L}\,\sqrt{f+1},\qquad S=\frac{A}{\lambda}\,(M-2)\times0.25,\qquad C=\frac{D}{S}$$
    <p>\(f\) is the average fanout, \(\lambda\) the routing pitch and \(M\) the number of metal layers. The model keeps two layers for other uses and counts a quarter of each track as usable.</p>
    <h3>4. Detours and timing</h3>
    $$k=1+\min\big(2,\;2\max(0,\;C-0.7)\big),\qquad t=0.3\ \mathrm{ns}+0.0822\,\bar{L}\,k\,\frac{80\ \mathrm{nm}}{\lambda}$$
    <p>Above 70% congestion the router takes longer paths, by the factor \(k\), which is limited to 3. The path delay \(t\) is 0.3 ns of logic (25 gates of 12 ps) plus the wire delay in ns, with \(\bar{L}\) in &micro;m. The fastest clock is \(F_{\max}=1/t\).</p>

    <h2>Worked example: the page's starting design</h2>
    <p>500,000 cells of 0.30 &micro;m&sup2;, fanout 3, \(p=0.6\), 70% utilization, 10 metal layers, 80 nm pitch and a 1.5 GHz clock.</p>
    <ol>
      <li>Area: \(500{,}000\times0.30/0.70=214{,}286\ \mathrm{\mu m^2}\), with cells 0.655 &micro;m apart.</li>
      <li>Average wire: \(1.5\times500{,}000^{0.1}\times0.655=3.65\) &micro;m.</li>
      <li>Demand is 3.65 m of wire and supply is 5.36 m, so congestion is 68%. No detours yet.</li>
      <li>Delay: \(0.300+0.300=0.600\) ns, so \(F_{\max}=1.67\) GHz. The 1.5 GHz clock has 0.067 ns to spare.</li>
    </ol>

    <h2>The density sweet spot</h2>
    <p>Packing cells closer shortens the wires, so the clock can rise. Once congestion passes 70%, detours cancel the gain. With 10 layers that happens near 74% utilization, where the clock peaks at 1.69 GHz. With 12 layers it never happens in this range. Below that point the 10-layer and 12-layer lines are the same, so the blue line runs inside the wider green one.</p>
    <div class="chart"><svg viewBox="0 0 640 350" role="img" aria-label="Maximum clock frequency against placement utilization for 8, 10 and 12 metal layers. With fewer layers, congestion detours start earlier and frequency falls."><line x1="58" x2="620" y1="298.0" y2="298.0" stroke="#333333"/><text x="50" y="302.0" text-anchor="end" font-size="11" fill="#a3a3a3">1.0</text><line x1="58" x2="620" y1="243.8" y2="243.8" stroke="#333333"/><text x="50" y="247.8" text-anchor="end" font-size="11" fill="#a3a3a3">1.2</text><line x1="58" x2="620" y1="189.6" y2="189.6" stroke="#333333"/><text x="50" y="193.6" text-anchor="end" font-size="11" fill="#a3a3a3">1.4</text><line x1="58" x2="620" y1="135.3" y2="135.3" stroke="#333333"/><text x="50" y="139.3" text-anchor="end" font-size="11" fill="#a3a3a3">1.6</text><line x1="58" x2="620" y1="81.1" y2="81.1" stroke="#333333"/><text x="50" y="85.1" text-anchor="end" font-size="11" fill="#a3a3a3">1.8</text><text x="58.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">50%</text><text x="182.9" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">60%</text><text x="307.8" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">70%</text><text x="432.7" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">80%</text><text x="557.6" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">90%</text><text x="620.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">95%</text><polyline fill="none" stroke="#d95926" stroke-width="2" points="58.0,183.2 61.1,183.4 64.2,183.6 67.4,183.8 70.5,183.9 73.6,184.1 76.7,184.3 79.9,184.5 83.0,184.7 86.1,184.9 89.2,185.1 92.3,185.2 95.5,185.4 98.6,185.6 101.7,185.8 104.8,185.9 108.0,186.1 111.1,186.3 114.2,186.4 117.3,186.6 120.4,186.8 123.6,186.9 126.7,187.1 129.8,187.3 132.9,187.4 136.1,187.6 139.2,187.7 142.3,187.9 145.4,188.1 148.5,188.2 151.7,188.4 154.8,188.5 157.9,188.7 161.0,188.8 164.2,189.0 167.3,189.1 170.4,189.3 173.5,189.4 176.6,189.6 179.8,189.7 182.9,189.9 186.0,190.0 189.1,190.1 192.3,190.3 195.4,190.4 198.5,190.6 201.6,190.7 204.7,190.8 207.9,191.0 211.0,191.1 214.1,191.2 217.2,191.4 220.4,191.5 223.5,191.6 226.6,191.8 229.7,191.9 232.8,192.0 236.0,192.2 239.1,192.3 242.2,192.4 245.3,192.5 248.5,192.6 251.6,192.8 254.7,192.9 257.8,193.0 260.9,193.1 264.1,193.3 267.2,193.4 270.3,193.5 273.4,193.6 276.6,193.7 279.7,193.9 282.8,194.0 285.9,194.1 289.0,194.2 292.2,194.3 295.3,194.4 298.4,194.5 301.5,194.7 304.7,194.8 307.8,194.9 310.9,195.0 314.0,195.1 317.1,195.2 320.3,195.3 323.4,195.4 326.5,195.5 329.6,195.7 332.8,195.7 335.9,195.8 339.0,196.0 342.1,196.1 345.2,196.2 348.4,196.3 351.5,196.4 354.6,196.5 357.7,196.6 360.9,196.7 364.0,196.8 367.1,196.9 370.2,197.0 373.3,197.1 376.5,197.2 379.6,197.3 382.7,197.4 385.8,197.5 389.0,197.6 392.1,197.7 395.2,197.7 398.3,197.9 401.4,197.9 404.6,198.0 407.7,198.1 410.8,198.2 413.9,198.3 417.1,198.4 420.2,198.5 423.3,198.6 426.4,198.7 429.5,198.7 432.7,198.9 435.8,198.9 438.9,199.0 442.0,199.1 445.2,199.2 448.3,199.3 451.4,199.4 454.5,199.5 457.6,199.5 460.8,199.6 463.9,199.7 467.0,199.8 470.1,199.9 473.3,200.0 476.4,200.0 479.5,200.1 482.6,200.2 485.7,200.3 488.9,200.4 492.0,200.5 495.1,200.5 498.2,200.6 501.4,200.7 504.5,200.8 507.6,200.8 510.7,200.9 513.8,201.0 517.0,201.1 520.1,201.2 523.2,201.2 526.3,201.3 529.5,201.4 532.6,201.5 535.7,201.5 538.8,201.6 541.9,201.7 545.1,201.8 548.2,201.8 551.3,201.9 554.4,202.0 557.6,202.1 560.7,202.1 563.8,202.2 566.9,202.3 570.0,202.4 573.2,202.4 576.3,202.5 579.4,202.6 582.5,202.6 585.7,202.7 588.8,202.8 591.9,202.8 595.0,202.9 598.1,203.0 601.3,203.1 604.4,203.1 607.5,203.2 610.6,203.2 613.8,203.3 616.9,203.4 620.0,203.5"/><polyline fill="none" stroke="#199e70" stroke-width="7" points="58.0,155.0 61.1,154.5 64.2,153.9 67.4,153.4 70.5,152.8 73.6,152.3 76.7,151.7 79.9,151.2 83.0,150.7 86.1,150.1 89.2,149.6 92.3,149.0 95.5,148.5 98.6,148.0 101.7,147.5 104.8,146.9 108.0,146.4 111.1,145.9 114.2,145.4 117.3,144.8 120.4,144.3 123.6,143.8 126.7,143.3 129.8,142.8 132.9,142.3 136.1,141.8 139.2,141.3 142.3,140.8 145.4,140.3 148.5,139.8 151.7,139.3 154.8,138.8 157.9,138.4 161.0,137.9 164.2,137.4 167.3,136.9 170.4,136.4 173.5,136.0 176.6,135.5 179.8,135.0 182.9,134.5 186.0,134.1 189.1,133.6 192.3,133.1 195.4,132.7 198.5,132.2 201.6,131.8 204.7,131.3 207.9,130.8 211.0,130.4 214.1,129.9 217.2,129.5 220.4,129.0 223.5,128.6 226.6,128.1 229.7,127.7 232.8,127.3 236.0,126.8 239.1,126.4 242.2,125.9 245.3,125.5 248.5,125.1 251.6,124.6 254.7,124.2 257.8,123.8 260.9,123.4 264.1,122.9 267.2,122.5 270.3,122.1 273.4,121.7 276.6,121.2 279.7,120.8 282.8,120.4 285.9,120.0 289.0,119.6 292.2,119.2 295.3,118.7 298.4,118.3 301.5,117.9 304.7,117.5 307.8,117.1 310.9,116.7 314.0,116.3 317.1,115.9 320.3,115.5 323.4,115.1 326.5,114.7 329.6,114.3 332.8,113.9 335.9,113.6 339.0,113.2 342.1,112.8 345.2,112.4 348.4,112.0 351.5,111.6 354.6,111.2 357.7,110.9 360.9,110.5 364.0,110.1 367.1,109.7 370.2,109.3 373.3,109.0 376.5,108.6 379.6,108.2 382.7,107.8 385.8,107.5 389.0,107.1 392.1,106.7 395.2,106.4 398.3,106.0 401.4,105.6 404.6,105.3 407.7,104.9 410.8,104.5 413.9,104.2 417.1,103.8 420.2,103.5 423.3,103.1 426.4,102.7 429.5,102.4 432.7,102.0 435.8,101.7 438.9,101.3 442.0,101.0 445.2,100.7 448.3,100.3 451.4,100.0 454.5,99.6 457.6,99.3 460.8,98.9 463.9,98.6 467.0,98.2 470.1,97.9 473.3,97.6 476.4,97.2 479.5,96.9 482.6,96.5 485.7,96.2 488.9,95.9 492.0,95.5 495.1,95.2 498.2,94.9 501.4,94.6 504.5,94.2 507.6,93.9 510.7,93.6 513.8,93.3 517.0,92.9 520.1,92.6 523.2,92.3 526.3,92.0 529.5,91.6 532.6,91.3 535.7,91.0 538.8,90.7 541.9,90.4 545.1,90.0 548.2,89.7 551.3,89.4 554.4,89.1 557.6,88.8 560.7,88.5 563.8,88.2 566.9,87.8 570.0,87.5 573.2,87.2 576.3,86.9 579.4,86.6 582.5,86.3 585.7,86.0 588.8,85.7 591.9,85.4 595.0,85.1 598.1,84.8 601.3,84.5 604.4,84.2 607.5,83.9 610.6,83.6 613.8,83.3 616.9,83.0 620.0,82.7"/><polyline fill="none" stroke="#3987e5" stroke-width="2" points="58.0,155.0 61.1,154.5 64.2,153.9 67.4,153.4 70.5,152.8 73.6,152.3 76.7,151.7 79.9,151.2 83.0,150.7 86.1,150.1 89.2,149.6 92.3,149.0 95.5,148.5 98.6,148.0 101.7,147.5 104.8,146.9 108.0,146.4 111.1,145.9 114.2,145.4 117.3,144.8 120.4,144.3 123.6,143.8 126.7,143.3 129.8,142.8 132.9,142.3 136.1,141.8 139.2,141.3 142.3,140.8 145.4,140.3 148.5,139.8 151.7,139.3 154.8,138.8 157.9,138.4 161.0,137.9 164.2,137.4 167.3,136.9 170.4,136.4 173.5,136.0 176.6,135.5 179.8,135.0 182.9,134.5 186.0,134.1 189.1,133.6 192.3,133.1 195.4,132.7 198.5,132.2 201.6,131.8 204.7,131.3 207.9,130.8 211.0,130.4 214.1,129.9 217.2,129.5 220.4,129.0 223.5,128.6 226.6,128.1 229.7,127.7 232.8,127.3 236.0,126.8 239.1,126.4 242.2,125.9 245.3,125.5 248.5,125.1 251.6,124.6 254.7,124.2 257.8,123.8 260.9,123.4 264.1,122.9 267.2,122.5 270.3,122.1 273.4,121.7 276.6,121.2 279.7,120.8 282.8,120.4 285.9,120.0 289.0,119.6 292.2,119.2 295.3,118.7 298.4,118.3 301.5,117.9 304.7,117.5 307.8,117.1 310.9,116.7 314.0,116.3 317.1,115.9 320.3,115.5 323.4,115.1 326.5,114.7 329.6,114.3 332.8,113.9 335.9,113.6 339.0,113.2 342.1,112.8 345.2,112.4 348.4,112.0 351.5,111.6 354.6,111.2 357.7,110.9 360.9,111.0 364.0,111.2 367.1,111.3 370.2,111.5 373.3,111.6 376.5,111.8 379.6,111.9 382.7,112.1 385.8,112.2 389.0,112.4 392.1,112.5 395.2,112.6 398.3,112.8 401.4,112.9 404.6,113.1 407.7,113.2 410.8,113.3 413.9,113.5 417.1,113.6 420.2,113.8 423.3,113.9 426.4,114.0 429.5,114.2 432.7,114.3 435.8,114.4 438.9,114.6 442.0,114.7 445.2,114.8 448.3,115.0 451.4,115.1 454.5,115.2 457.6,115.4 460.8,115.5 463.9,115.6 467.0,115.7 470.1,115.9 473.3,116.0 476.4,116.1 479.5,116.2 482.6,116.4 485.7,116.5 488.9,116.6 492.0,116.7 495.1,116.8 498.2,117.0 501.4,117.1 504.5,117.2 507.6,117.3 510.7,117.4 513.8,117.5 517.0,117.7 520.1,117.8 523.2,117.9 526.3,118.0 529.5,118.1 532.6,118.3 535.7,118.4 538.8,118.5 541.9,118.6 545.1,118.7 548.2,118.8 551.3,118.9 554.4,119.0 557.6,119.1 560.7,119.3 563.8,119.4 566.9,119.5 570.0,119.6 573.2,119.7 576.3,119.8 579.4,119.9 582.5,120.0 585.7,120.1 588.8,120.2 591.9,120.3 595.0,120.4 598.1,120.5 601.3,120.6 604.4,120.7 607.5,120.8 610.6,120.9 613.8,121.0 616.9,121.2 620.0,121.2"/><line x1="58" x2="74" y1="18" y2="18" stroke="#d95926" stroke-width="3"/><text x="79" y="22" font-size="12" fill="#a3a3a3">8 layers</text><line x1="162" x2="178" y1="18" y2="18" stroke="#3987e5" stroke-width="3"/><text x="183" y="22" font-size="12" fill="#a3a3a3">10 layers</text><line x1="266" x2="282" y1="18" y2="18" stroke="#199e70" stroke-width="3"/><text x="287" y="22" font-size="12" fill="#a3a3a3">12 layers</text><line x1="398" x2="418" y1="18" y2="18" stroke="#a3a3a3" stroke-dasharray="5 4" stroke-width="2"/><text x="424" y="22" font-size="12" fill="#a3a3a3">1.5 GHz target</text><line x1="58" x2="620" y1="162.4" y2="162.4" stroke="#a3a3a3" stroke-dasharray="5 4"/><circle cx="307.8" cy="117.1" r="4" fill="#3987e5"><title>Starting design: 1.67 GHz</title></circle><text x="339.0" y="342" text-anchor="middle" font-size="12" fill="#a3a3a3">Placement utilization</text><text transform="translate(16 176.0) rotate(-90)" text-anchor="middle" font-size="12" fill="#a3a3a3">Maximum clock (GHz)</text></svg></div>
    <details><summary>Show the chart values</summary><div class="tbl"><table><thead><tr><th>Utilization</th><th>8 layers</th><th>10 layers</th><th>12 layers</th></tr></thead><tbody><tr><td>50%</td><td>1.42 GHz</td><td>1.53 GHz</td><td>1.53 GHz</td></tr><tr><td>60%</td><td>1.40 GHz</td><td>1.60 GHz</td><td>1.60 GHz</td></tr><tr><td>70%</td><td>1.38 GHz</td><td>1.67 GHz</td><td>1.67 GHz</td></tr><tr><td>75%</td><td>1.37 GHz</td><td>1.69 GHz</td><td>1.70 GHz</td></tr><tr><td>80%</td><td>1.37 GHz</td><td>1.68 GHz</td><td>1.72 GHz</td></tr><tr><td>90%</td><td>1.35 GHz</td><td>1.66 GHz</td><td>1.77 GHz</td></tr><tr><td>95%</td><td>1.35 GHz</td><td>1.65 GHz</td><td>1.79 GHz</td></tr></tbody></table></div></details>

    <h2>The three presets compared</h2>
    <div class="tbl"><table>
      <thead><tr><th>Preset</th><th>Congestion</th><th>Fastest clock</th><th>Target</th><th>Result</th></tr></thead>
      <tbody>
<tr><td>Dense ASIC block</td><td>74%</td><td>1.59 GHz</td><td>1.5 GHz</td><td>Meets timing</td></tr>
<tr><td>GPU datapath</td><td>72%</td><td>1.08 GHz</td><td>1.0 GHz</td><td>Meets timing</td></tr>
<tr><td>Congested corner</td><td>168%</td><td>0.44 GHz</td><td>1.5 GHz</td><td>Over capacity</td></tr>
      </tbody>
    </table></div>

    <h2>What changes the answer</h2>
    <ul>
      <li><b>More layers</b> (10 to 12): congestion falls from 68% to 54%. The clock does not change, because there were no detours to remove.</li>
      <li><b>More wiring between blocks</b> (\(p\) from 0.60 to 0.65): congestion jumps to 131% and the clock drops to 0.63 GHz.</li>
      <li><b>Tighter packing</b> (70% to 74%): the clock rises only to 1.69 GHz. It is a small gain for much less room to make late changes.</li>
    </ul>

    <h2>Limits of this model</h2>
    <ul>
      <li>One average wire and one average path stand in for the whole design. Real timing is set by the worst paths.</li>
      <li>Wire delay grows in a straight line with length. A real unbuffered wire grows with length squared.</li>
      <li>Congestion is one number for the whole block. Real routing fails at local hot spots, even when the average looks fine.</li>
      <li>Aspect ratio changes the die shape shown but not wire length, congestion or timing.</li>
      <li>It is for learning the trends. Sign-off uses place-and-route tools and foundry data.</li>
    </ul>

    <h2>Questions</h2>
    <details><summary>Why not always pack cells as tightly as possible?</summary><p>Wires need room. Past the sweet spot, detours make wires longer, and there is less space left for buffers and late fixes.</p></details>
    <details><summary>What is a good Rent exponent?</summary><p>It depends on the design. Regular, local structures sit lower and highly interconnected logic sits higher. A small change has a large effect on wiring.</p></details>
    <details><summary>Does congestion under 100% mean the block will route?</summary><p>No. It is an average. Local hot spots can fail well below that.</p></details>
    <p>Related simulators: <a href="/interconnect">interconnect delay</a>, <a href="/clocktree">clock tree</a> and <a href="/pdn">power delivery</a>.</p>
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
