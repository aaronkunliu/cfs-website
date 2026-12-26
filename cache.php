<?php
// Cache-hierarchy / Average Memory Access Time simulator — customer-facing page.
// Heavy lifting runs on the Chip Foundry Services server: this page POSTs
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
  <h1>Cache Hierarchy &amp; Average Memory Access Time Simulator</h1>
  <p class="lede">
    Model <b>how a memory hierarchy serves a working set &mdash; and what actually bounds the workload</b>
    &mdash; then run it: the simulation executes on the Chip Foundry Services server. A working set of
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
      <div class="vizcap"><b>Average Memory Access Time broken down by level.</b> Each bar is one level's contribution to the average memory access time (ns): the L1 hit time, the extra time spent going to L2 and L3, and the time spent in <b>memory</b>. The tallest bar (dark outline) is where your latency actually goes; the key metrics at right show overall hit rate, LLC MPKI, stall CPI and the bottleneck</div>
      <div class="viz" id="viz2"><svg viewBox="0 0 600 240" id="svg2"></svg></div>
      <div class="vizcap">Left: <b>overall hit rate vs total cache capacity</b> &mdash; the hit curve climbs toward the dashed <b>100&nbsp;%</b> ceiling as capacity grows (the dashed vertical line and dot mark your hierarchy). Right: the <b>hit budget</b> &mdash; the L1 hit rate, the local hit rates at L2 and L3, and the <b>overall</b> hit rate that survives to feed the core</div>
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

const plain = s => String(s).replace(/\b\d+(\.\d+)?e\+\d+\b/g,m=>Number(m).toLocaleString("en-US")).replace(/ -- /g," \u2014 ");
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
    {k:"L1",  v:o.amat_l1_ns,  sub:"L1 hit time"},
    {k:"L2",  v:o.amat_l2_ns,  sub:"extra time, L2"},
    {k:"L3",  v:o.amat_l3_ns,  sub:"extra time, L3"},
    {k:"Mem", v:o.amat_mem_ns, sub:"main memory"},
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
    parts.push(`<text x="${(x+bw/2).toFixed(1)}" y="${(VH-padB+26).toFixed(1)}" fill="#6b7280" font-size="9.5" text-anchor="middle">${b.sub}</text>`);
  });
  const lx = VW-padR+12; let ly = padT+6;
  const kv = (k,v,col) => { parts.push(`<text x="${lx}" y="${ly+3}" fill="#6b7280" font-size="10">${k}</text>`); ly+=13; parts.push(`<text x="${lx}" y="${ly+3}" fill="${col||'#16181d'}" font-size="13" font-weight="700">${v}</text>`); ly+=21; };
  kv("average access time", fmt(o.amat_ns,1)+" ns ("+fmt(o.amat_cycles,0)+" cyc)", "#16181d");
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
  $("viz2").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg2">'+parts.join("").replace(">112</text>","></text>")+'</svg>';
}
// ================= end replaced block =================

function showMetrics(r){
  const o = r.outputs, inp = r.inputs;
  const rows = [
    ["Configuration", plain(o.format)],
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
  v.textContent = "Result: " + plain(o.verdict);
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
    <p>A processor keeps recently used data in small, fast <b>caches</b> named L1, L2 and L3. A <b>hit</b> means the data is there. A <b>miss</b> means looking further down, and at last in slow main memory. The <b>working set</b> is all the data the program uses.</p>
    <h3>1. Hit rate of a cache</h3>
    $$H=\min\!\left(1,\;\left(\frac{S}{W}\right)^{1-\theta}\right)$$
    <p>\(S\) is the cache size, \(W\) the working set and \(\theta\) the locality: how strongly the program reuses the same data. This gives \(H_1\), \(H_2\) and \(H_3\).</p>
    <h3>2. Average memory access time</h3>
    $$t_{\mathrm{avg}}=t_1+(1-H_1)\,t_2+(1-H_2)\,t_3+(1-H_3)\,t_{\mathrm{mem}}$$
    <p>Each level adds its time only for the accesses that missed above it.</p>
    <h3>3. Stall cycles</h3>
    $$\mathrm{CPI}_{\mathrm{stall}}=\frac{a\,(t_{\mathrm{avg}}-t_1)}{M}$$
    <p>\(a\) is memory accesses per instruction, times are in clock cycles and \(M\) is how many misses can wait at once. CPI means clock cycles per instruction.</p>
    <h3>4. Memory bandwidth: wanted and possible</h3>
    $$D=n\,f\,a\,(1-H_3)\,\ell,\qquad B_{\mathrm{lat}}=\frac{n\,M\,\ell}{\tau}$$
    <p>\(n\) is the number of cores, \(f\) the clock, \(\ell\) the line size (the block moved on each miss) and \(\tau\) the memory delay. If \(D\) is above the memory's bandwidth, the chip is bandwidth-bound. If it is above \(B_{\mathrm{lat}}\), it is latency-bound.</p>

    <h2>Worked example: the page's starting settings</h2>
    <p>A 96 MB working set, 64 KB L1, 1 MB L2, 32 MB L3, locality 0.85, 100 ns memory, a 3 GHz clock, 8 cores and 8 waiting misses per core.</p>
    <ol>
      <li>Hit rates: \(H_1=33.3\%\), \(H_2=50.4\%\), \(H_3=84.8\%\).</li>
      <li>In cycles: \(t_{\mathrm{avg}}=4+9.3+24.8+45.6=83.7\), which is 27.9 ns.</li>
      <li>Stalls: \(0.35\times79.7/8=3.49\) cycles per instruction.</li>
      <li>The cores want 81.7 GB/s, but 64 waiting misses can bring only 41 GB/s. The result is latency-bound.</li>
    </ol>

    <h2>Access time against locality</h2>
    <p>The lines show the starting settings with three sizes of L3. Programs that reuse data well need the large cache less.</p>
    <div class="chart"><svg viewBox="0 0 640 350" role="img" aria-label="Average memory access time falls as locality rises, and a larger last-level cache lowers it at every locality."><line x1="58" x2="620" y1="298.0" y2="298.0" stroke="#333333"/><text x="50" y="302.0" text-anchor="end" font-size="11" fill="#a3a3a3">0</text><line x1="58" x2="620" y1="257.3" y2="257.3" stroke="#333333"/><text x="50" y="261.3" text-anchor="end" font-size="11" fill="#a3a3a3">20</text><line x1="58" x2="620" y1="216.7" y2="216.7" stroke="#333333"/><text x="50" y="220.7" text-anchor="end" font-size="11" fill="#a3a3a3">40</text><line x1="58" x2="620" y1="176.0" y2="176.0" stroke="#333333"/><text x="50" y="180.0" text-anchor="end" font-size="11" fill="#a3a3a3">60</text><line x1="58" x2="620" y1="135.3" y2="135.3" stroke="#333333"/><text x="50" y="139.3" text-anchor="end" font-size="11" fill="#a3a3a3">80</text><line x1="58" x2="620" y1="94.7" y2="94.7" stroke="#333333"/><text x="50" y="98.7" text-anchor="end" font-size="11" fill="#a3a3a3">100</text><line x1="58" x2="620" y1="54.0" y2="54.0" stroke="#333333"/><text x="50" y="58.0" text-anchor="end" font-size="11" fill="#a3a3a3">120</text><text x="58.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">0.3</text><text x="140.6" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">0.4</text><text x="223.3" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">0.5</text><text x="305.9" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">0.6</text><text x="388.6" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">0.7</text><text x="471.2" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">0.8</text><text x="553.9" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">0.9</text><text x="620.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">0.98</text><polyline fill="none" stroke="#d95926" stroke-width="2" points="58.0,90.9 63.6,91.1 69.2,91.4 74.9,91.7 80.5,92.0 86.1,92.3 91.7,92.6 97.3,92.9 103.0,93.2 108.6,93.6 114.2,93.9 119.8,94.3 125.4,94.7 131.1,95.0 136.7,95.4 142.3,95.9 147.9,96.3 153.5,96.7 159.2,97.2 164.8,97.6 170.4,98.1 176.0,98.6 181.6,99.1 187.3,99.7 192.9,100.2 198.5,100.8 204.1,101.3 209.7,101.9 215.4,102.6 221.0,103.2 226.6,103.9 232.2,104.5 237.8,105.2 243.5,106.0 249.1,106.7 254.7,107.5 260.3,108.3 265.9,109.1 271.6,109.9 277.2,110.8 282.8,111.7 288.4,112.6 294.0,113.6 299.7,114.6 305.3,115.6 310.9,116.7 316.5,117.7 322.1,118.9 327.8,120.0 333.4,121.2 339.0,122.5 344.6,123.7 350.2,125.1 355.9,126.4 361.5,127.8 367.1,129.3 372.7,130.7 378.3,132.3 384.0,133.9 389.6,135.5 395.2,137.2 400.8,139.0 406.4,140.8 412.1,142.6 417.7,144.5 423.3,146.5 428.9,148.6 434.5,150.7 440.2,152.9 445.8,155.1 451.4,157.4 457.0,159.8 462.6,162.3 468.3,164.9 473.9,167.5 479.5,170.2 485.1,173.1 490.7,176.0 496.4,179.0 502.0,182.1 507.6,185.3 513.2,188.6 518.8,192.0 524.5,195.5 530.1,199.1 535.7,202.9 541.3,206.7 546.9,210.7 552.6,214.9 558.2,219.1 563.8,223.5 569.4,228.1 575.0,232.8 580.7,237.6 586.3,242.6 591.9,247.8 597.5,253.1 603.1,258.6 608.8,264.3 614.4,270.2 620.0,276.3"/><line x1="58" x2="74" y1="18" y2="18" stroke="#d95926" stroke-width="3"/><text x="79" y="22" font-size="12" fill="#a3a3a3">no L3</text><polyline fill="none" stroke="#3987e5" stroke-width="2" points="58.0,144.3 63.6,145.0 69.2,145.8 74.9,146.5 80.5,147.3 86.1,148.1 91.7,148.9 97.3,149.7 103.0,150.5 108.6,151.3 114.2,152.1 119.8,152.9 125.4,153.8 131.1,154.6 136.7,155.5 142.3,156.3 147.9,157.2 153.5,158.1 159.2,158.9 164.8,159.8 170.4,160.7 176.0,161.6 181.6,162.6 187.3,163.5 192.9,164.4 198.5,165.4 204.1,166.3 209.7,167.3 215.4,168.3 221.0,169.3 226.6,170.3 232.2,171.3 237.8,172.3 243.5,173.3 249.1,174.4 254.7,175.4 260.3,176.5 265.9,177.5 271.6,178.6 277.2,179.7 282.8,180.8 288.4,182.0 294.0,183.1 299.7,184.3 305.3,185.4 310.9,186.6 316.5,187.8 322.1,189.0 327.8,190.2 333.4,191.5 339.0,192.7 344.6,194.0 350.2,195.3 355.9,196.6 361.5,197.9 367.1,199.2 372.7,200.6 378.3,201.9 384.0,203.3 389.6,204.7 395.2,206.2 400.8,207.6 406.4,209.1 412.1,210.6 417.7,212.1 423.3,213.6 428.9,215.1 434.5,216.7 440.2,218.3 445.8,219.9 451.4,221.6 457.0,223.3 462.6,224.9 468.3,226.7 473.9,228.4 479.5,230.2 485.1,232.0 490.7,233.8 496.4,235.7 502.0,237.6 507.6,239.5 513.2,241.5 518.8,243.5 524.5,245.5 530.1,247.6 535.7,249.7 541.3,251.8 546.9,254.0 552.6,256.3 558.2,258.5 563.8,260.8 569.4,263.2 575.0,265.6 580.7,268.0 586.3,270.5 591.9,273.1 597.5,275.7 603.1,278.3 608.8,281.0 614.4,283.8 620.0,286.6"/><line x1="186" x2="202" y1="18" y2="18" stroke="#3987e5" stroke-width="3"/><text x="207" y="22" font-size="12" fill="#a3a3a3">32 MB L3</text><polyline fill="none" stroke="#199e70" stroke-width="2" points="58.0,253.4 63.6,253.4 69.2,253.4 74.9,253.5 80.5,253.6 86.1,253.6 91.7,253.7 97.3,253.7 103.0,253.8 108.6,253.8 114.2,253.9 119.8,254.0 125.4,254.0 131.1,254.1 136.7,254.2 142.3,254.2 147.9,254.3 153.5,254.4 159.2,254.5 164.8,254.6 170.4,254.6 176.0,254.7 181.6,254.8 187.3,254.9 192.9,255.0 198.5,255.1 204.1,255.2 209.7,255.3 215.4,255.4 221.0,255.6 226.6,255.7 232.2,255.8 237.8,255.9 243.5,256.1 249.1,256.2 254.7,256.3 260.3,256.5 265.9,256.6 271.6,256.8 277.2,257.0 282.8,257.1 288.4,257.3 294.0,257.5 299.7,257.7 305.3,257.9 310.9,258.0 316.5,258.3 322.1,258.5 327.8,258.7 333.4,258.9 339.0,259.1 344.6,259.4 350.2,259.6 355.9,259.9 361.5,260.2 367.1,260.4 372.7,260.7 378.3,261.0 384.0,261.3 389.6,261.6 395.2,262.0 400.8,262.3 406.4,262.7 412.1,263.0 417.7,263.4 423.3,263.8 428.9,264.2 434.5,264.6 440.2,265.0 445.8,265.5 451.4,265.9 457.0,266.4 462.6,266.9 468.3,267.4 473.9,268.0 479.5,268.5 485.1,269.1 490.7,269.7 496.4,270.3 502.0,270.9 507.6,271.6 513.2,272.2 518.8,272.9 524.5,273.7 530.1,274.4 535.7,275.2 541.3,276.0 546.9,276.9 552.6,277.7 558.2,278.6 563.8,279.6 569.4,280.5 575.0,281.5 580.7,282.6 586.3,283.7 591.9,284.8 597.5,285.9 603.1,287.1 608.8,288.4 614.4,289.7 620.0,291.0"/><line x1="314" x2="330" y1="18" y2="18" stroke="#199e70" stroke-width="3"/><text x="335" y="22" font-size="12" fill="#a3a3a3">128 MB L3</text><circle cx="512.6" cy="241.3" r="4" fill="#3987e5"><title>Starting settings: 27.9 ns</title></circle><text x="339.0" y="342" text-anchor="middle" font-size="12" fill="#a3a3a3">Locality</text><text transform="translate(16 176.0) rotate(-90)" text-anchor="middle" font-size="12" fill="#a3a3a3">Average access time (ns)</text></svg></div>
    <details><summary>Show the chart values</summary><div class="tbl"><table><thead><tr><th>Locality</th><th>no L3</th><th>32 MB L3</th><th>128 MB L3</th></tr></thead><tbody><tr><td>0.30</td><td>101.9 ns</td><td>75.6 ns</td><td>22.0 ns</td></tr><tr><td>0.50</td><td>95.7 ns</td><td>63.1 ns</td><td>20.8 ns</td></tr><tr><td>0.70</td><td>80.1 ns</td><td>46.0 ns</td><td>17.9 ns</td></tr><tr><td>0.85</td><td>54.0 ns</td><td>27.9 ns</td><td>12.7 ns</td></tr><tr><td>0.95</td><td>23.2 ns</td><td>11.5 ns</td><td>6.2 ns</td></tr><tr><td>0.98</td><td>10.7 ns</td><td>5.6 ns</td><td>3.4 ns</td></tr></tbody></table></div></details>

    <h2>The four presets compared</h2>
    <div class="tbl"><table>
      <thead><tr><th>Preset</th><th>Hit rate</th><th>Access time</th><th>Stall cycles</th><th>Result</th></tr></thead>
      <tbody>
<tr><td>AI inference (HBM)</td><td>18.7%</td><td>127.7 ns</td><td>3.14</td><td>Bandwidth-bound</td></tr>
<tr><td>LLC-resident HPC</td><td>100.0%</td><td>6.3 ns</td><td>0.65</td><td>Cache-resident</td></tr>
<tr><td>Latency-bound</td><td>48.0%</td><td>72.4 ns</td><td>74.66</td><td>Latency-bound</td></tr>
<tr><td>Capacity-bound</td><td>9.5%</td><td>112.7 ns</td><td>0.91</td><td>Capacity-bound</td></tr>
      </tbody>
    </table></div>

    <h2>What changes the answer</h2>
    <ul>
      <li><b>Double the L3</b> (32 to 64 MB): the access time falls from 27.9 to 18.6 ns.</li>
      <li><b>Fit the whole working set</b> (96 MB of L3): it falls to 12.7 ns, and nothing goes to main memory.</li>
      <li><b>Reuse data better</b> (locality 0.85 to 0.90): it falls to 20.3 ns with no extra hardware.</li>
      <li><b>More waiting misses</b> (8 to 16): the access time stays the same, but stall cycles fall to 1.74.</li>
    </ul>

    <h2>Limits of this model</h2>
    <ul>
      <li>Hit rates come from one simple curve. Real programs can have sharp steps when a data structure stops fitting.</li>
      <li>It ignores conflicts between lines, data sharing between cores and prefetching.</li>
      <li>Each cache size is used as entered. It is not divided among the cores.</li>
      <li>Bandwidth demand assumes the cores keep running at full speed, so it overstates demand when they stall heavily.</li>
      <li>It is for learning the trends. Real behavior has to be measured.</li>
    </ul>

    <h2>Questions</h2>
    <details><summary>Why does a small drop in hit rate matter so much?</summary><p>Main memory is far slower than any cache, so even a few extra misses add a lot of time.</p></details>
    <details><summary>What is the difference between latency-bound and bandwidth-bound?</summary><p>Latency-bound means too few requests are waiting at once to keep memory busy. Bandwidth-bound means memory cannot move data fast enough.</p></details>
    <details><summary>Why do AI chips use very fast memory?</summary><p>Their working sets are far larger than any cache, so many accesses reach memory.</p></details>
    <p>Related simulators: <a href="/hbm">HBM bandwidth</a>, <a href="/sram">SRAM cell</a> and <a href="/kvcache">KV cache</a>.</p>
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
