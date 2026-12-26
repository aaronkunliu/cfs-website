<?php
// Power-delivery network (PDN) simulator (static IR-drop + L·di/dt transient
// droop + PDN impedance) — customer-facing page. Heavy lifting runs on the
// Chip Foundry Services server: this page POSTs the supply (Vdd, load
// current), the PDN parasitics (resistance, package inductance, decoupling
// capacitance), the transient (di/dt switching fraction, transition time) and
// the voltage-margin budget to /edge/pdn (same-origin). NGINX routes it to the
// compute node, which computes the static IR-drop (I·R), the L·di/dt transient
// droop from the package inductance ringing against the decap, the anti-resonance
// peak impedance and resonant frequency, and judges the total droop against the
// voltage-margin budget and the target-impedance criterion — sweeping decap to
// expose the droop-vs-decap knee and the resistance sweet spot. Results are
// annotated with explanatory text pulled live from the CFS knowledge base.
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
<title>Power-Delivery Network (PDN) Simulator — Static IR-Drop, L·di/dt Transient Droop, PDN Impedance &amp; Voltage-Margin Budget | Chip Foundry Services</title>
<link rel="canonical" href="https://www.chipfoundryservices.com/pdn">
<meta name="description" content="Run a power-delivery-network (PDN) / power-integrity simulation in your browser — computed on the Chip Foundry Services server. Compute the static IR-drop (I·R) across the resistive PDN, the L·di/dt transient droop as the package inductance rings against the on-die decoupling capacitance, the anti-resonance peak impedance Z_peak = L/(R·C) and resonant frequency, and judge the total supply droop against the voltage-margin budget and the classic target-impedance criterion Z_target = ΔV/ΔI. Sweep decap to expose the droop-vs-decap knee, and see the PDN-resistance sweet spot where too little R lets the transient ring and too much R piles on IR-drop. See the same current, inductance, decap and di/dt trade-offs that decide whether a datacenter CPU or high-current GPU rail stays inside its voltage margin.">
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
  <h1>Power-Delivery Network (PDN) Simulator</h1>
  <p class="lede">
    Model <b>whether a power rail stays inside its voltage margin</b> &mdash; then run it: the simulation
    executes on a Chip Foundry Services server. Two droops eat the margin. <b>Static
    IR-drop</b> is the resistive loss \(\Delta V = I\cdot R\) across the PDN. The <b>transient
    \(L\,di/dt\) droop</b> appears when a current step \(\Delta I\) hits the <b>package inductance</b>
    and it rings against the on-die <b>decoupling capacitance</b>; the anti-resonance peak impedance is
    \(Z_{\mathrm{peak}} = L/(R\,C)\) at \(f_{\mathrm{res}} = 1/(2\pi\sqrt{LC})\). There is a
    PDN-<b>resistance sweet spot</b>: too little \(R\) lets the tank ring, too much piles on IR-drop, so
    total droop has a <b>minimum</b> near \(R^{*} = \sqrt{\Delta I\cdot L/(I\cdot C)}\). The node returns the
    static and transient droop, the minimum supply voltage \(V_{\min}\), the peak impedance and
    resonant frequency, and checks the total against the <b>voltage-margin budget</b> and the classic
    <b>target-impedance</b> criterion \(Z_{\mathrm{target}} = \Delta V/\Delta I\) &mdash; sweeping
    <b>decap</b> to expose the droop-vs-decap knee. Reduced-order educational model. See also the
    <a href="/placeroute">place-and-route</a>, <a href="/reliability">device reliability</a>,
    <a href="/transistor">transistor I-V</a>, <a href="/power">power &amp; thermal</a>,
    <a href="/thermal">thermal</a>, <a href="/interconnect">interconnect RC/EM</a>,
    <a href="/sram">6T SRAM</a>, <a href="/yield">die-yield</a>, <a href="/parallelism">3D-parallelism</a>,
    <a href="/hbm">HBM bandwidth</a>, <a href="/systolic">systolic array</a>,
    <a href="/cmp">CMP planarization</a> and <a href="/lithography">lithography</a> simulators and the
    <a href="/edge/">compute-pool status</a>.
  </p>

  <div class="grid">
    <!-- ============ controls ============ -->
    <form class="card" id="form" onsubmit="return false;">
      <div class="presets">
        <span class="preset" data-p="datacenter">Datacenter CPU rail</span>
        <span class="preset" data-p="gpu">GPU &middot; high-current</span>
        <span class="preset" data-p="marginal">Marginal PDN</span>
      </div>

      <label>Supply voltage Vdd <span class="val" id="v_vdd">800 mV</span></label>
      <input type="range" id="vdd_mv" min="600" max="1200" step="10" value="800">

      <label>Load current <span class="val" id="v_cur">120 A</span></label>
      <input type="range" id="current_a" min="10" max="500" step="5" value="120">

      <label>PDN resistance <span class="val" id="v_res">0.20 m&Omega;</span></label>
      <input type="range" id="pdn_resistance_mohm" min="0.05" max="1.0" step="0.01" value="0.20">

      <label>Package inductance <span class="val" id="v_ind">8 pH</span></label>
      <input type="range" id="pdn_inductance_ph" min="1" max="100" step="1" value="8">

      <label>Decoupling capacitance <span class="val" id="v_dec">80 &micro;F</span></label>
      <input type="range" id="decap_uf" min="0.5" max="100" step="0.5" value="80">

      <label>Switching current step \((di/dt)\) <span class="val" id="v_did">50 %</span></label>
      <input type="range" id="di_dt_percent" min="10" max="90" step="1" value="50">

      <label>Transition time <span class="val" id="v_tr">0.5 ns</span></label>
      <input type="range" id="transition_ns" min="0.1" max="10" step="0.1" value="0.5">

      <label>Voltage margin budget <span class="val" id="v_mar">60 mV</span></label>
      <input type="range" id="voltage_margin_mv" min="20" max="150" step="5" value="60">

      <button class="run" id="run">Run simulation</button>
    </form>

    <!-- ============ results ============ -->
    <div class="card">
      <div class="viz" id="viz1"><svg viewBox="0 0 600 360" id="svg1"></svg></div>
      <div class="vizcap">Total supply <b>droop</b> vs <b>decoupling capacitance</b> (log axis). Total droop (green) falls as decap is added and asymptotes to the static <b>IR-drop floor</b> (blue dashed); the <b>transient</b> component (orange) is what the decap actually suppresses. The rail fails once droop crosses the dashed red <b>voltage-margin budget</b>; the marker (&#9679;) is your current decap</div>
      <div class="viz" id="viz2"><svg viewBox="0 0 600 240" id="svg2"></svg></div>
      <div class="vizcap">Left: <b>PDN impedance</b> \(|Z(f)|\) (log-log) &mdash; the decap and package inductance form an <b>anti-resonance peak</b> at \(f_{\mathrm{res}}\); the rail is safe when the peak stays under the dashed <b>target impedance</b> \(Z_{\mathrm{target}} = \Delta V/\Delta I\). Right: the <b>droop budget</b> &mdash; static IR-drop and transient \(di/dt\) droop as a share of the voltage margin (100&nbsp;% = margin violation)</div>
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
    <pre>curl -X POST https://www.chipfoundryservices.com/edge/pdn \
  -H "Content-Type: application/json" \
  -d '{"vdd_mv":800,"current_a":120,"pdn_resistance_mohm":0.2,
       "pdn_inductance_ph":8,"decap_uf":80,"di_dt_percent":50,
       "transition_ns":0.5,"voltage_margin_mv":60}'</pre>
    Returns JSON with <code>outputs</code> (ir_drop_mv, transient_droop_mv, total_droop_mv, droop_percent,
    vmin_mv, margin_mv, meets_margin, z0_mohm, z_peak_mohm, q_factor, damping_zeta, f_res_mhz,
    target_impedance_mohm, meets_z_target, decap_needed_uf, edge_factor, current_step_a, dominant_component,
    verdict), the full <code>profile</code> (48-point <code>droop_vs_decap</code> sweep
    <code>[decap_uf, total_droop_mv, transient_droop_mv]</code> and 64-point <code>impedance_vs_freq</code> sweep
    <code>[freq_hz, z_mohm]</code>, plus <code>z_target_mohm</code>, <code>budget_mv</code>, <code>decap_uf</code>,
    <code>current_droop_mv</code>, <code>f_res_mhz</code>), the serving <code>node</code>, and <code>compute_ms</code>.
    Endpoint aliases <code>/edge/irdrop</code>, <code>/edge/droop</code>, <code>/edge/ldidt</code>,
    <code>/edge/voltagedrop</code>, <code>/edge/powerintegrity</code>, <code>/edge/supplydroop</code>.
  </div>
</div>

<style>.svgm{white-space:nowrap;line-height:1.3}.svgm .katex{font-size:1em}</style>
<script>
function svgMath(x,y,tex,anchor,color,size,w=280){
  const x0 = anchor==="end" ? x-w : anchor==="middle" ? x-w/2 : x;
  const al = anchor==="end" ? "right" : anchor==="middle" ? "center" : "left";
  return `<foreignObject x="${x0.toFixed(1)}" y="${(y-size*1.15).toFixed(1)}" width="${w}" height="${(size*1.8).toFixed(1)}" style="overflow:visible"><div xmlns="http://www.w3.org/1999/xhtml" class="svgm" style="text-align:${al};color:${color};font-size:${size}px"><span data-tex="${tex}"></span></div></foreignObject>`;
}
function typeset(root){
  if(!window.katex || !window.renderMathInElement){ window.addEventListener("load",()=>typeset(root),{once:true}); return; }
  root.querySelectorAll("[data-tex]").forEach(e=>katex.render(e.dataset.tex,e,{output:"html",throwOnError:false}));
  renderMathInElement(root,{delimiters:[{left:"\\(",right:"\\)",display:false}],throwOnError:false});
}
const KBTEX = {"front-side path: L·dI/dt notch": "\\text{front-side path: }L\\,dI/dt\\text{ notch}", "I·R plateau": "I\\cdot R\\text{ plateau}", "ΔV(t) ≈ I(t)Rpath + Lpath·dI/dt": "\\Delta V(t)\\approx I(t)\\,R_{\\mathrm{path}}+L_{\\mathrm{path}}\\,dI/dt", "design rule: keep ZPDN(f) below Ztarget = ΔVallow / ΔI across the workload spectrum": "\\text{design rule: keep }Z_{\\mathrm{PDN}}(f)\\text{ below }Z_{\\mathrm{target}}=\\Delta V_{\\mathrm{allow}}/\\Delta I\\text{ across the workload spectrum}", "ΔV = I·R_grid falls 5–10× — but heat now exits through the same face": "\\Delta V=I\\cdot R_{\\mathrm{grid}}\\text{ falls 5–10}\\times\\text{, but heat now exits through the same face}", "R_nTSV = 4ρL / πd²": "R_{\\mathrm{nTSV}}=4\\rho L/(\\pi d^2)", "power TSVs: only R_nTSV matters,": "\\text{power TSVs: only }R_{\\mathrm{nTSV}}\\text{ matters,}", "ΔV_stack ≈ I·ΣR_nTSV,k — regulating closer to the load shrinks the drop it has to survive, not the resistance itself": "\\Delta V_{\\mathrm{stack}}\\approx I\\cdot\\Sigma R_{\\mathrm{nTSV},k}\\text{: regulating closer to the load shrinks the drop to survive, not the resistance}", "plate area A · separation d": "\\text{plate area }A\\text{, separation }d", "C = εA / d": "C=\\varepsilon A/d", "E = ½CV²": "E=\\tfrac{1}{2}CV^2"};
function kbMath(root){
  root.querySelectorAll("svg text").forEach(t=>{
    const tex = KBTEX[t.textContent.trim()]; if(!tex) return;
    const cs = getComputedStyle(t), a = cs.textAnchor, x = parseFloat(t.getAttribute("x")), y = parseFloat(t.getAttribute("y")), sz = parseFloat(cs.fontSize);
    const g = document.createElementNS("http://www.w3.org/2000/svg","g");
    if(t.getAttribute("transform")) g.setAttribute("transform", t.getAttribute("transform"));
    g.innerHTML = svgMath(x, y, "", a, cs.fill, sz, 740);
    g.querySelector("[data-tex]").dataset.tex = tex;
    t.replaceWith(g); typeset(g);
  });
}
const texify = s => String(s).replace(/L·di\/dt|I·R|di\/dt/g, m => m==="I·R" ? "\\(I\\cdot R\\)" : m==="di/dt" ? "\\(di/dt\\)" : "\\(L\\,di/dt\\)");
document.addEventListener("DOMContentLoaded",()=>document.querySelectorAll(".lede,.vizcap,#form").forEach(typeset));
</script>
<script>
const $ = id => document.getElementById(id);
const fields = ["vdd_mv","current_a","pdn_resistance_mohm","pdn_inductance_ph","decap_uf","di_dt_percent","transition_ns","voltage_margin_mv"];
const labels = {vdd_mv:"v_vdd", current_a:"v_cur", pdn_resistance_mohm:"v_res", pdn_inductance_ph:"v_ind", decap_uf:"v_dec", di_dt_percent:"v_did", transition_ns:"v_tr", voltage_margin_mv:"v_mar"};

function syncLabels(){
  for(const f of fields){
    let v = parseFloat($(f).value), out;
    if(f==="vdd_mv")                  out = v.toFixed(0) + " mV";
    else if(f==="current_a")          out = v.toFixed(0) + " A";
    else if(f==="pdn_resistance_mohm")out = v.toFixed(2) + " m\u03A9";
    else if(f==="pdn_inductance_ph")  out = v.toFixed(0) + " pH";
    else if(f==="decap_uf")           out = v.toFixed(1) + " \u00B5F";
    else if(f==="di_dt_percent")      out = v.toFixed(0) + " %";
    else if(f==="transition_ns")      out = v.toFixed(1) + " ns";
    else if(f==="voltage_margin_mv")  out = v.toFixed(0) + " mV";
    else out = v;
    $(labels[f]).innerHTML = out;
  }
}
fields.forEach(f => $(f).addEventListener("input", syncLabels));
syncLabels();

const presets = {
  // vdd_mv, current_a, pdn_resistance_mohm, pdn_inductance_ph, decap_uf, di_dt_percent, transition_ns, voltage_margin_mv
  datacenter: {vdd_mv:800,  current_a:120, pdn_resistance_mohm:0.20, pdn_inductance_ph:8,  decap_uf:80, di_dt_percent:50, transition_ns:0.5, voltage_margin_mv:60},
  gpu:        {vdd_mv:900,  current_a:400, pdn_resistance_mohm:0.10, pdn_inductance_ph:2,  decap_uf:100, di_dt_percent:60, transition_ns:0.3, voltage_margin_mv:100},
  marginal:   {vdd_mv:750,  current_a:250, pdn_resistance_mohm:0.15, pdn_inductance_ph:3,  decap_uf:90, di_dt_percent:50, transition_ns:0.4, voltage_margin_mv:60},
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

// ================= power-delivery-network drawing block =================

// ---- viz 1: total/transient droop vs decoupling capacitance (log-x) ----
function drawDroop(r){
  const o = r.outputs, p = r.profile, inp = r.inputs;
  const dc = p.droop_vs_decap;                     // [[decap_uf, total_mv, transient_mv], ...]
  const budget = p.budget_mv;
  const irFloor = o.ir_drop_mv;                    // static IR-drop asymptote
  const VW=600, VH=360, padL=52, padR=150, padT=20, padB=46;
  const xmin = Math.log10(dc[0][0]), xmax = Math.log10(dc[dc.length-1][0]);
  let ymax = Math.max(budget, irFloor);
  dc.forEach(d => { ymax = Math.max(ymax, d[1]); });
  ymax *= 1.10;
  const X = v => padL + (Math.log10(v)-xmin)/(xmax-xmin) * (VW-padL-padR);
  const Y = v => padT + (1 - Math.min(Math.max(v,0),ymax)/ymax) * (VH-padT-padB);
  const parts = [];
  // vertical decade gridlines
  for(let e=Math.ceil(xmin); e<=Math.floor(xmax); e++){
    const xx = X(Math.pow(10,e));
    parts.push(`<line x1="${xx.toFixed(1)}" y1="${padT}" x2="${xx.toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${xx.toFixed(1)}" y="${(VH-padB+13).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="middle">${Math.pow(10,e)>=1?Math.pow(10,e):Math.pow(10,e).toFixed(1)} &micro;F</text>`);
  }
  // horizontal gridlines
  for(let i=0;i<=4;i++){
    const gy = ymax*i/4, yy = Y(gy);
    parts.push(`<line x1="${padL}" y1="${yy.toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${yy.toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    parts.push(`<text x="${(padL-6).toFixed(1)}" y="${(yy+3).toFixed(1)}" fill="#6b7280" font-size="9" text-anchor="end">${fmt(gy,0)}</text>`);
  }
  // axes
  parts.push(`<line x1="${padL}" y1="${padT}" x2="${padL}" y2="${(VH-padB).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${padL}" y1="${(VH-padB).toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  // voltage-margin budget ceiling (dashed red)
  parts.push(`<line x1="${padL}" y1="${Y(budget).toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${Y(budget).toFixed(1)}" stroke="#c0392b" stroke-width="1.4" stroke-dasharray="5 3"/>`);
  // static IR-drop floor (blue dashed)
  parts.push(`<line x1="${padL}" y1="${Y(irFloor).toFixed(1)}" x2="${(VW-padR).toFixed(1)}" y2="${Y(irFloor).toFixed(1)}" stroke="#3f78c4" stroke-width="1.2" stroke-dasharray="2 3"/>`);
  // transient curve (orange)
  { let d=""; dc.forEach((pt,i)=>{ d += (i?"L":"M") + X(pt[0]).toFixed(1) + " " + Y(pt[2]).toFixed(1) + " "; });
    parts.push(`<path d="${d}" fill="none" stroke="#e0821a" stroke-width="1.8"/>`); }
  // total droop curve (green, primary)
  { let d=""; dc.forEach((pt,i)=>{ d += (i?"L":"M") + X(pt[0]).toFixed(1) + " " + Y(pt[1]).toFixed(1) + " "; });
    parts.push(`<path d="${d}" fill="none" stroke="#07C160" stroke-width="2.8"/>`); }
  // operating point marker at current decap
  const opx = X(Math.min(Math.max(inp.decap_uf,dc[0][0]),dc[dc.length-1][0]));
  const fail = !o.meets_margin;
  const opColor = fail ? "#c0392b" : "#16181d";
  parts.push(`<line x1="${opx.toFixed(1)}" y1="${padT}" x2="${opx.toFixed(1)}" y2="${(VH-padB).toFixed(1)}" stroke="${opColor}" stroke-width="1" stroke-dasharray="3 3"/>`);
  parts.push(`<circle cx="${opx.toFixed(1)}" cy="${Y(Math.min(o.total_droop_mv,ymax)).toFixed(1)}" r="5" fill="${opColor}"/>`);
  parts.push(`<text x="${(opx+8).toFixed(1)}" y="${(Y(Math.min(o.total_droop_mv,ymax))-6).toFixed(1)}" fill="${opColor}" font-size="10" font-weight="700">${fmt(o.total_droop_mv,0)} mV @ ${fmt(inp.decap_uf,0)} &micro;F</text>`);
  // legend
  const lx = VW-padR+12; let ly = padT+8;
  const line = (color,dash,txt,wd) => { parts.push(`<line x1="${lx}" y1="${ly}" x2="${lx+20}" y2="${ly}" stroke="${color}" stroke-width="${wd||2.4}" ${dash?'stroke-dasharray="4 3"':''}/>`); parts.push(`<text x="${lx+26}" y="${ly+3}" fill="#6b7280" font-size="10">${txt}</text>`); ly+=17; };
  line("#07C160", false, "total droop", 2.8);
  line("#e0821a", false, "transient");
  line("#3f78c4", true, "IR floor "+fmt(irFloor,0)+" mV");
  line("#c0392b", true, "budget "+fmt(budget,0)+" mV");
  ly += 6;
  const kv = (k,v,col) => { parts.push(`<text x="${lx}" y="${ly+3}" fill="#6b7280" font-size="10">${k}</text>`); ly+=13; parts.push(`<text x="${lx}" y="${ly+3}" fill="${col||'#16181d'}" font-size="12" font-weight="700">${v}</text>`); ly+=20; };
  kv("Vmin", o.vmin_mv<0 ? "below 0 mV" : fmt(o.vmin_mv,0)+" mV", o.vmin_mv<0 ? "#c0392b" : "#16181d");
  kv("total droop", fmt(o.total_droop_mv,0)+" mV", fail?"#c0392b":(o.margin_mv<=0.25*budget?"#9a6b00":"#0a7a43"));
  kv("in budget", o.meets_margin?"yes":"no", fail?"#c0392b":"#0a7a43");
  // axis labels
  parts.push(`<text x="${((padL+VW-padR)/2).toFixed(1)}" y="${(VH-4).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle">decoupling capacitance (&micro;F, log)</text>`);
  parts.push(`<text x="14" y="${((padT+VH-padB)/2).toFixed(1)}" fill="#6b7280" font-size="11" text-anchor="middle" transform="rotate(-90 14 ${((padT+VH-padB)/2).toFixed(1)})">supply droop (mV)</text>`);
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
      if(it.tex) parts.push(svgMath(box.x0, y+bh*0.5-2, it.tex, "start", "#16181d", 10.5)); else parts.push(`<text x="${box.x0}" y="${(y+bh*0.5-2).toFixed(1)}" fill="#16181d" font-size="10.5" font-weight="600">${it.k}</text>`);
      parts.push(`<rect x="${box.x0}" y="${(y+bh*0.5+2).toFixed(1)}" width="${box.w.toFixed(1)}" height="12" rx="6" fill="#eef1f4"/>`);
      parts.push(`<rect x="${box.x0}" y="${(y+bh*0.5+2).toFixed(1)}" width="${(box.w*frac).toFixed(1)}" height="12" rx="6" fill="${it.color}"/>`);
      parts.push(`<text x="${(box.x0+box.w).toFixed(1)}" y="${(y+bh*0.5-2).toFixed(1)}" fill="${it.color}" font-size="11" font-weight="700" text-anchor="end">${fmt(it.v,0)} %</text>`);
    });
  };
}

// ---- viz 2: PDN impedance |Z(f)| (log-log, anti-resonance) + droop budget bars ----
function drawImpedance(r){
  const o = r.outputs, p = r.profile, inp = r.inputs;
  const zf = p.impedance_vs_freq;                   // [[freq_hz, z_mohm], ...]
  const ztgt = p.z_target_mohm;
  const VW=600, VH=240, parts = [];
  const gap=48, w=(VW-gap*3)/2, h=150, y0=34;
  // ---- left panel: |Z(f)| log-log ----
  const bx = {x0:gap, y0:y0, w:w, h:h};
  const fmin = Math.log10(zf[0][0]), fmax = Math.log10(zf[zf.length-1][0]);
  let zmax = ztgt, zmin = Infinity;
  zf.forEach(d => { zmax=Math.max(zmax,d[1]); if(d[1]>0) zmin=Math.min(zmin,d[1]); });
  const zhi = Math.log10(zmax*14), zlo = Math.log10(Math.max(zmin*0.7, zmax/1e4));
  const X = v => bx.x0 + ((Math.log10(v)-fmin)/(fmax-fmin)) * bx.w;
  const Y = v => bx.y0 + (1 - (Math.min(Math.max(Math.log10(Math.max(v,1e-9)),zlo),zhi)-zlo)/(zhi-zlo)) * bx.h;
  parts.push(svgMath(bx.x0+bx.w/2, y0-4, "\\textbf{PDN impedance }|Z(f)|", "middle", "#16181d", 11));
  // vertical decade gridlines
  for(let e=Math.ceil(fmin); e<=Math.floor(fmax); e++){
    const xx = X(Math.pow(10,e));
    parts.push(`<line x1="${xx.toFixed(1)}" y1="${bx.y0}" x2="${xx.toFixed(1)}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="#eef1f4" stroke-width="1"/>`);
    const lbl = e>=6 ? (Math.pow(10,e-6))+"M" : e>=3 ? (Math.pow(10,e-3))+"k" : Math.pow(10,e);
    parts.push(`<text x="${xx.toFixed(1)}" y="${(bx.y0+bx.h+11).toFixed(1)}" fill="#6b7280" font-size="8" text-anchor="middle">${lbl}</text>`);
  }
  parts.push(`<line x1="${bx.x0}" y1="${bx.y0}" x2="${bx.x0}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  parts.push(`<line x1="${bx.x0}" y1="${(bx.y0+bx.h).toFixed(1)}" x2="${(bx.x0+bx.w).toFixed(1)}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="#c3c9d2" stroke-width="1"/>`);
  // target-impedance line (dashed red)
  parts.push(`<line x1="${bx.x0}" y1="${Y(ztgt).toFixed(1)}" x2="${(bx.x0+bx.w).toFixed(1)}" y2="${Y(ztgt).toFixed(1)}" stroke="#c0392b" stroke-width="1.2" stroke-dasharray="5 3"/>`);
  parts.push(svgMath(bx.x0+3, Y(ztgt)-3, `Z_{\\mathrm{target}}=${fmt(ztgt,2)}\\,\\mathrm{m}\\Omega`, "start", "#c0392b", 8.5));
  // impedance curve (green)
  { let d=""; zf.forEach((pt,i)=>{ d += (i?"L":"M") + X(pt[0]).toFixed(1) + " " + Y(pt[1]).toFixed(1) + " "; });
    parts.push(`<path d="${d}" fill="none" stroke="#07C160" stroke-width="2.4"/>`); }
  // anti-resonance marker at f_res
  const fr = o.f_res_mhz*1e6;
  if(fr>=zf[0][0] && fr<=zf[zf.length-1][0]){
    const mx = X(fr), my = Y(o.z_peak_mohm);
    const pkOK = o.meets_z_target;
    const c = pkOK ? "#16181d" : "#c0392b";
    parts.push(`<line x1="${mx.toFixed(1)}" y1="${bx.y0}" x2="${mx.toFixed(1)}" y2="${(bx.y0+bx.h).toFixed(1)}" stroke="${c}" stroke-width="1" stroke-dasharray="4 3"/>`);
    parts.push(`<circle cx="${mx.toFixed(1)}" cy="${my.toFixed(1)}" r="4" fill="${c}"/>`);
    parts.push(svgMath(mx-7, my-1, `Z_{\\mathrm{peak}}=${fmt(o.z_peak_mohm,2)}\\,\\mathrm{m}\\Omega`, "end", c, 9));
    parts.push(svgMath(mx+5, bx.y0+bx.h-3, `f_{\\mathrm{res}}=${fmt(o.f_res_mhz,1)}\\,\\mathrm{MHz}`, "start", c, 8.5));
  }
  parts.push(`<text x="${(bx.x0+bx.w/2).toFixed(1)}" y="${(bx.y0+bx.h+24).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">frequency (Hz, log) &rarr; anti-resonance</text>`);
  // ---- right panel: droop budget bars (share of voltage margin) ----
  const rx = gap*2+w;
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0-4).toFixed(1)}" fill="#16181d" font-size="11" font-weight="600" text-anchor="middle">Droop budget</text>`);
  const budget = p.budget_mv;
  const pct = mv => mv/budget*100;
  const totColor = o.meets_margin ? "#0a7a43" : "#c0392b";
  budgetBars(parts, {x0:rx, y0:y0+6, w:w, h:h-6})([
    {k:"Static IR-drop",     v:pct(o.ir_drop_mv),        color:"#3f78c4"},
    {k:"Transient di/dt", tex:"\\text{Transient }di/dt", v:pct(o.transient_droop_mv), color:"#e0821a"},
    {k:"Total vs margin",    v:pct(o.total_droop_mv),     color:totColor},
  ]);
  parts.push(`<text x="${(rx+w/2).toFixed(1)}" y="${(y0+h+24).toFixed(1)}" fill="#6b7280" font-size="10" text-anchor="middle">share of the ${fmt(budget,0)} mV margin; 100 % = violation</text>`);
  $("viz2").innerHTML = '<svg viewBox="0 0 '+VW+' '+VH+'" width="100%" xmlns="http://www.w3.org/2000/svg" id="svg2">'+parts.join("")+'</svg>';
  typeset($("viz2"));
}
// ================= end power-delivery-network block =================

function showMetrics(r){
  const o = r.outputs, inp = r.inputs;
  const rows = [
    ["Static IR-drop", fmt(o.ir_drop_mv,1)+" mV"],
    ["Transient \\(di/dt\\) droop", fmt(o.transient_droop_mv,1)+" mV"],
    ["Total supply droop", fmt(o.total_droop_mv,1)+" mV"],
    ["Droop", fmt(o.droop_percent,2)+" %"],
    ["Minimum voltage \\(V_{\\min}\\)", o.vmin_mv<0 ? "below 0 (rail collapses)" : fmt(o.vmin_mv,0)+" mV"],
    ["Remaining margin", fmt(o.margin_mv,1)+" mV"],
    ["Current step \\(\\Delta I\\)", fmt(o.current_step_a,0)+" A"],
    ["Characteristic \\(Z_0\\)", fmt(o.z0_mohm,3)+" m&Omega;"],
    ["Peak impedance \\(Z_{\\mathrm{peak}}\\)", fmt(o.z_peak_mohm,3)+" m&Omega;"],
    ["Quality factor \\(Q\\)", fmt(o.q_factor,2)],
    ["Damping \\(\\zeta\\)", fmt(o.damping_zeta,3)],
    ["Resonant frequency", fmt(o.f_res_mhz,2)+" MHz"],
    ["Target impedance", fmt(o.target_impedance_mohm,3)+" m&Omega;"],
    ["Meets \\(Z_{\\mathrm{target}}\\)", o.meets_z_target ? "yes" : "no"],
    ["Decap to meet target", fmt(o.decap_needed_uf,1)+" &micro;F"],
    ["Edge factor", fmt(o.edge_factor,2)],
    ["Dominant component", texify(o.dominant_component)],
    ["Meets margin", o.meets_margin ? "yes" : "no &mdash; violation"],
  ];
  $("metrics").innerHTML = "<thead><tr><th>Metric</th><th style='text-align:right'>Value</th></tr></thead><tbody>"
    + rows.map(x=>`<tr><td>${x[0]}</td><td class="num">${x[1]}</td></tr>`).join("") + "</tbody>";

  const v = $("verdict");
  v.style.display = "block";
  v.textContent = "Result: " + texify(o.verdict); typeset(v);
  if(/^Clean/.test(o.verdict)){ v.style.background="#e7f7ee"; v.style.color="#0a7a43"; }
  else if(/^Voltage-margin violation/.test(o.verdict)){ v.style.background="#fdecea"; v.style.color="#c0392b"; }
  else { v.style.background="#fff6e6"; v.style.color="#9a6b00"; }

  $("nodeline").innerHTML = `Computed on <b>professional Chip Foundry Services</b> compute in ${fmt(r.compute_ms,0)} ms &middot; ${r.steps} sweep steps &middot; <span style="opacity:.8">${texify(r.model)}</span>`;
  typeset($("nodeline")); typeset($("metrics"));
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
  const dom = (o.dominant_component||"").toLowerCase();
  const second = dom.indexOf("static")>=0 ? "IR drop" : "decoupling capacitor";
  const queries = [["Power delivery network","power delivery network"], ["", second]];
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
    kbMath($("kbBody"));
    $("kb").style.display = "block"; typesetKB();
  }
}

async function run(){
  const btn = $("run"); btn.disabled = true; btn.textContent = "Running on pool…";
  $("err").style.display = "none";
  const body = {};
  for(const f of fields) body[f] = parseFloat($(f).value);
  try{
    const res = await fetch("/edge/pdn", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(body)});
    if(!res.ok) throw new Error("HTTP "+res.status);
    const r = await res.json();
    if(r.error) throw new Error(r.error);
    drawDroop(r); drawImpedance(r); showMetrics(r);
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
    <p>A chip's power wiring has a little resistance and inductance. When the chip draws current, its supply voltage sags. This sag is called <b>droop</b>. <b>Decoupling capacitors</b> are small local charge stores that reduce it. The <b>margin</b> is the sag the chip can stand.</p>
    <h3>1. Steady droop from resistance</h3>
    $$V_{IR}=I\,R$$
    <p>\(I\) is the load current and \(R\) the resistance of the power path.</p>
    <h3>2. Peak impedance and its frequency</h3>
    $$Z_{\mathrm{peak}}=\frac{L}{R\,C},\qquad f_{\mathrm{res}}=\frac{1}{2\pi\sqrt{LC}}$$
    <p>\(L\) is the package inductance and \(C\) the decoupling capacitance. Together they ring like a spring at \(f_{\mathrm{res}}\).</p>
    <h3>3. Droop from a sudden current step</h3>
    $$V_{\mathrm{tr}}=\Delta I\,Z_{\mathrm{peak}}\,k,\qquad k=\frac{1}{1+t_{\mathrm{edge}}\,f_{\mathrm{res}}}$$
    <p>\(\Delta I\) is the size of the current step and \(t_{\mathrm{edge}}\) how long it takes. A slow step gives a smaller \(k\).</p>
    <h3>4. Total, and the target impedance</h3>
    $$V_{\mathrm{total}}=V_{IR}+V_{\mathrm{tr}},\qquad Z_{\mathrm{target}}=\frac{V_{\mathrm{margin}}}{\Delta I}$$

    <h2>Worked example: the page's starting settings</h2>
    <p>800 mV supply, 120 A load, 0.20 mΩ, 8 pH, 80 µF, a 50% current step over 0.5 ns and a 60 mV margin.</p>
    <ol>
      <li>Steady droop: \(120\times0.20=24\) mV.</li>
      <li>Peak impedance: \(8\,\mathrm{pH}/(0.20\,\mathrm{m\Omega}\times80\,\mu\mathrm{F})=0.5\) mΩ, at 6.29 MHz.</li>
      <li>Step droop: \(60\times0.5\times0.997=29.9\) mV.</li>
      <li>Total: 53.9 mV. It fits the 60 mV margin with only 6.1 mV to spare.</li>
    </ol>

    <h2>Droop against capacitance</h2>
    <p>The lines use the starting settings with three package inductances. Below the dashed 60 mV line, the design is within budget.</p>
    <div class="chart"><svg viewBox="0 0 640 350" role="img" aria-label="Total supply droop falls as decoupling capacitance rises, and lower package inductance lowers it."><line x1="58" x2="620" y1="298.0" y2="298.0" stroke="#333333"/><text x="50" y="302.0" text-anchor="end" font-size="11" fill="#a3a3a3">0</text><line x1="58" x2="620" y1="257.3" y2="257.3" stroke="#333333"/><text x="50" y="261.3" text-anchor="end" font-size="11" fill="#a3a3a3">50</text><line x1="58" x2="620" y1="216.7" y2="216.7" stroke="#333333"/><text x="50" y="220.7" text-anchor="end" font-size="11" fill="#a3a3a3">100</text><line x1="58" x2="620" y1="176.0" y2="176.0" stroke="#333333"/><text x="50" y="180.0" text-anchor="end" font-size="11" fill="#a3a3a3">150</text><line x1="58" x2="620" y1="135.3" y2="135.3" stroke="#333333"/><text x="50" y="139.3" text-anchor="end" font-size="11" fill="#a3a3a3">200</text><line x1="58" x2="620" y1="94.7" y2="94.7" stroke="#333333"/><text x="50" y="98.7" text-anchor="end" font-size="11" fill="#a3a3a3">250</text><line x1="58" x2="620" y1="54.0" y2="54.0" stroke="#333333"/><text x="50" y="58.0" text-anchor="end" font-size="11" fill="#a3a3a3">300</text><line x1="58" x2="620" y1="249.2" y2="249.2" stroke="#a3a3a3" stroke-width="1.5" stroke-dasharray="6 4"><title>Voltage margin: 60 mV</title></line><text x="58.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">20</text><text x="198.5" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">40</text><text x="339.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">60</text><text x="479.5" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">80</text><text x="620.0" y="316" text-anchor="middle" font-size="11" fill="#a3a3a3">100</text><polyline fill="none" stroke="#199e70" stroke-width="2" points="58.0,230.1 65.0,232.4 72.0,234.5 79.1,236.4 86.1,238.1 93.1,239.7 100.2,241.2 107.2,242.6 114.2,243.9 121.2,245.1 128.2,246.2 135.3,247.2 142.3,248.2 149.3,249.1 156.3,250.0 163.4,250.8 170.4,251.5 177.4,252.3 184.4,253.0 191.5,253.6 198.5,254.2 205.5,254.8 212.6,255.4 219.6,255.9 226.6,256.4 233.6,256.9 240.7,257.4 247.7,257.8 254.7,258.3 261.7,258.7 268.8,259.1 275.8,259.4 282.8,259.8 289.8,260.2 296.9,260.5 303.9,260.8 310.9,261.1 317.9,261.4 324.9,261.7 332.0,262.0 339.0,262.3 346.0,262.6 353.1,262.8 360.1,263.1 367.1,263.3 374.1,263.5 381.1,263.8 388.2,264.0 395.2,264.2 402.2,264.4 409.2,264.6 416.3,264.8 423.3,265.0 430.3,265.2 437.4,265.4 444.4,265.5 451.4,265.7 458.4,265.9 465.4,266.0 472.5,266.2 479.5,266.3 486.5,266.5 493.6,266.6 500.6,266.8 507.6,266.9 514.6,267.0 521.6,267.2 528.7,267.3 535.7,267.4 542.7,267.6 549.8,267.7 556.8,267.8 563.8,267.9 570.8,268.0 577.9,268.1 584.9,268.2 591.9,268.4 598.9,268.5 605.9,268.6 613.0,268.7 620.0,268.8"/><line x1="58" x2="74" y1="18" y2="18" stroke="#199e70" stroke-width="3"/><text x="79" y="22" font-size="12" fill="#a3a3a3">4 pH inductance</text><polyline fill="none" stroke="#3987e5" stroke-width="2" points="58.0,181.5 65.0,186.1 72.0,190.3 79.1,194.1 86.1,197.6 93.1,200.8 100.2,203.8 107.2,206.6 114.2,209.1 121.2,211.5 128.2,213.7 135.3,215.8 142.3,217.8 149.3,219.6 156.3,221.3 163.4,223.0 170.4,224.5 177.4,226.0 184.4,227.3 191.5,228.7 198.5,229.9 205.5,231.1 212.6,232.2 219.6,233.3 226.6,234.3 233.6,235.3 240.7,236.2 247.7,237.1 254.7,238.0 261.7,238.8 268.8,239.6 275.8,240.4 282.8,241.1 289.8,241.8 296.9,242.5 303.9,243.1 310.9,243.8 317.9,244.4 324.9,244.9 332.0,245.5 339.0,246.1 346.0,246.6 353.1,247.1 360.1,247.6 367.1,248.1 374.1,248.6 381.1,249.0 388.2,249.4 395.2,249.9 402.2,250.3 409.2,250.7 416.3,251.1 423.3,251.5 430.3,251.8 437.4,252.2 444.4,252.5 451.4,252.9 458.4,253.2 465.4,253.5 472.5,253.8 479.5,254.2 486.5,254.5 493.6,254.7 500.6,255.0 507.6,255.3 514.6,255.6 521.6,255.9 528.7,256.1 535.7,256.4 542.7,256.6 549.8,256.9 556.8,257.1 563.8,257.3 570.8,257.6 577.9,257.8 584.9,258.0 591.9,258.2 598.9,258.4 605.9,258.6 613.0,258.8 620.0,259.0"/><line x1="228" x2="244" y1="18" y2="18" stroke="#3987e5" stroke-width="3"/><text x="249" y="22" font-size="12" fill="#a3a3a3">8 pH inductance</text><polyline fill="none" stroke="#d95926" stroke-width="2" points="58.0,84.1 65.0,93.4 72.0,101.8 79.1,109.4 86.1,116.5 93.1,122.9 100.2,128.9 107.2,134.4 114.2,139.6 121.2,144.4 128.2,148.8 135.3,153.0 142.3,156.9 149.3,160.6 156.3,164.0 163.4,167.3 170.4,170.4 177.4,173.3 184.4,176.1 191.5,178.7 198.5,181.2 205.5,183.6 212.6,185.8 219.6,188.0 226.6,190.0 233.6,192.0 240.7,193.9 247.7,195.7 254.7,197.4 261.7,199.0 268.8,200.6 275.8,202.1 282.8,203.6 289.8,205.0 296.9,206.4 303.9,207.7 310.9,209.0 317.9,210.2 324.9,211.3 332.0,212.5 339.0,213.6 346.0,214.6 353.1,215.7 360.1,216.7 367.1,217.6 374.1,218.6 381.1,219.5 388.2,220.4 395.2,221.2 402.2,222.0 409.2,222.8 416.3,223.6 423.3,224.4 430.3,225.1 437.4,225.8 444.4,226.5 451.4,227.2 458.4,227.9 465.4,228.5 472.5,229.2 479.5,229.8 486.5,230.4 493.6,231.0 500.6,231.5 507.6,232.1 514.6,232.6 521.6,233.2 528.7,233.7 535.7,234.2 542.7,234.7 549.8,235.2 556.8,235.7 563.8,236.1 570.8,236.6 577.9,237.0 584.9,237.5 591.9,237.9 598.9,238.3 605.9,238.7 613.0,239.1 620.0,239.5"/><line x1="398" x2="414" y1="18" y2="18" stroke="#d95926" stroke-width="3"/><text x="419" y="22" font-size="12" fill="#a3a3a3">16 pH inductance</text><circle cx="479.5" cy="254.2" r="4" fill="#3987e5"><title>Starting settings: 53.9 mV</title></circle><text x="339.0" y="342" text-anchor="middle" font-size="12" fill="#a3a3a3">Decoupling capacitance (µF)</text><text transform="translate(16 176.0) rotate(-90)" text-anchor="middle" font-size="12" fill="#a3a3a3">Total droop (mV)</text></svg></div>
    <details><summary>Show the chart values</summary><div class="tbl"><table><thead><tr><th>Capacitance</th><th>4 pH</th><th>8 pH</th><th>16 pH</th></tr></thead><tbody><tr><td>20 µF</td><td>83.5 mV</td><td>143.2 mV</td><td>262.9 mV</td></tr><tr><td>40 µF</td><td>53.8 mV</td><td>83.7 mV</td><td>143.6 mV</td></tr><tr><td>60 µF</td><td>43.9 mV</td><td>63.9 mV</td><td>103.8 mV</td></tr><tr><td>80 µF</td><td>38.9 mV</td><td>53.9 mV</td><td>83.9 mV</td></tr><tr><td>100 µF</td><td>36.0 mV</td><td>47.9 mV</td><td>71.9 mV</td></tr></tbody></table></div></details>

    <h2>The three presets compared</h2>
    <div class="tbl"><table>
      <thead><tr><th>Preset</th><th>Steady</th><th>Step</th><th>Total</th><th>Margin</th><th>Result</th></tr></thead>
      <tbody>
<tr><td>Datacenter CPU rail</td><td>24 mV</td><td>30 mV</td><td>54 mV</td><td>60 mV</td><td>Within budget, little room</td></tr>
<tr><td>GPU, high current</td><td>40 mV</td><td>48 mV</td><td>88 mV</td><td>100 mV</td><td>Within budget, little room</td></tr>
<tr><td>Marginal PDN</td><td>38 mV</td><td>28 mV</td><td>65 mV</td><td>60 mV</td><td>Over budget</td></tr>
      </tbody>
    </table></div>

    <h2>What changes the answer</h2>
    <ul>
      <li><b>Half the capacitance</b> (40 µF): total droop rises from 53.9 to 83.7 mV.</li>
      <li><b>Half the inductance</b> (4 pH): it falls to 38.9 mV.</li>
      <li><b>More resistance</b> (0.40 mΩ): it rises to 63.0 mV, because the steady droop doubles.</li>
      <li><b>Less resistance</b> (0.10 mΩ): it rises to 71.8 mV, because the ringing is less damped. The lowest total is near 0.22 mΩ.</li>
    </ul>

    <h2>Limits of this model</h2>
    <ul>
      <li>The step droop uses the peak impedance, which is a worst case. It can overstate a single current step, especially when the resistance is low.</li>
      <li>One capacitor and one inductor stand for the whole path. Real power networks have several resonances.</li>
      <li>The target impedance gives the whole margin to the step, so meeting it does not by itself keep the total within budget.</li>
      <li>It is for learning the trends. A real design needs extracted models and circuit simulation.</li>
    </ul>

    <h2>Questions</h2>
    <details><summary>Why does adding capacitance help?</summary><p>The capacitors supply charge close to the chip while current through the package catches up.</p></details>
    <details><summary>Why does the edge time barely matter here?</summary><p>A 0.5 ns step is far shorter than one ring of the network, about 160 ns, so the network sees it as sudden.</p></details>
    <details><summary>Can resistance ever help?</summary><p>Yes. A little resistance damps the ringing. Too much wastes voltage.</p></details>
    <p>Related simulators: <a href="/power">power and thermal</a>, <a href="/interconnect">interconnect</a> and <a href="/placeroute">place and route</a>.</p>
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
