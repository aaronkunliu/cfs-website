<?php
// CFS Semiconductor Device
// Standalone masterclasses from Level 1 to Level 7, up to Semiconductor Industry Professionals.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Semiconductor Device | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Semiconductor Device: masterclasses & interactive labs from Level 1 to Level 7 and foundry engineers. P-N diodes, planar MOSFETs, FinFETs, GAA nanosheets, CFET, and reliability.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/devices.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Semiconductor Device | CFS Masterclasses">
    <meta property="og:description" content="Interactive masterclasses covering semiconductor device physics and engineering from Level 1 to Level 7 and industry professionals.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/devices.php">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/contrib/auto-render.min.js" crossorigin="anonymous" onload="if(typeof renderMath==='function')    renderMath();
    var mathRetries = 0;
    var mathInterval = setInterval(function() {
        mathRetries++;
        if (typeof katex !== 'undefined' || mathRetries > 10) {
            if (typeof renderMath === 'function') renderMath();
            clearInterval(mathInterval);
        }
    }, 150);"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #000000;
            color: #f2f2f2;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }
        a { color: #76b900; text-decoration: none; transition: color 0.15s; }
        a:hover { color: #8fd400; text-decoration: underline; }

        /* Top Header */
        .header {
            position: sticky; top: 0; z-index: 1000;
            background: rgba(0,0,0, 0.94);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #2a2a2a;
            padding: 12px 24px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .header-brand { display: flex; align-items: center; gap: 10px; font-weight: 750; font-size: 1.15rem; color: #fff; }
        .header-brand svg { stroke: #76b900; }
        .header-nav { display: flex; align-items: center; gap: 16px; font-size: 0.88rem; flex-wrap: wrap; }
        .header-nav a { color: #d4d4d4; font-weight: 500; }
        .header-nav a:hover { color: #76b900; text-decoration: none; }
        .header-nav > a:not(:first-child):not(.cta-header-btn):not([style*="10a37f"]) { display: none !important; }
        .cta-header-btn {
            background: #76b900; color: #061814 !important; font-weight: 700 !important;
            padding: 7px 14px; border-radius: 6px; transition: background 0.15s;
        }
        .cta-header-btn:hover { background: #0d8a6b; color: #fff !important; }

        /* Hero Container */
        .hero {
            max-width: 1240px; margin: 0 auto;
            padding: 3rem 1.5rem 2rem; text-align: center;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: #0d2920; border: 1px solid #14532d; color: #76b900;
            font-size: 0.82rem; font-weight: 750; text-transform: uppercase;
            letter-spacing: 0.06em; padding: 4px 12px; border-radius: 20px;
            margin-bottom: 1.25rem;
        }
        .hero h1 {
            font-size: clamp(2rem, 4.5vw, 3.2rem);
            font-weight: 850; color: #fff; line-height: 1.15;
            margin-bottom: 1rem; letter-spacing: -0.02em;
        }
        .hero-desc {
            max-width: 780px; margin: 0 auto 2rem;
            color: #a3a3a3; font-size: 1.1rem; line-height: 1.6;
        }

        /* Metrics row */
        .hero-metrics {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem;
            max-width: 900px; margin: 0 auto 2.5rem;
        }
        .metric-card {
            background: #0e1622; border: 1px solid #1e2e40;
            border-radius: 10px; padding: 1rem; text-align: center;
        }
        .metric-num { font-size: 1.7rem; font-weight: 800; color: #76b900; line-height: 1; margin-bottom: 4px; }
        .metric-lbl { font-size: 0.76rem; color: #a3a3a3; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600; }

        /* Level Navigation Tabs */
        .levels-nav-wrap {
            position: sticky; top: 61px; z-index: 900;
            background: rgba(0,0,0, 0.95); backdrop-filter: blur(8px);
            border-bottom: 1px solid #2a2a2a; padding: 10px 1rem;
        }
        .levels-nav {
            max-width: 1240px; margin: 0 auto;
            display: flex; flex-wrap: wrap; gap: 8px;
            justify-content: center; align-items: center;
        }
        .level-tab-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            background: #0e1622; border: 1px solid #1e2e40; color: #d4d4d4;
            padding: 8px 13px; border-radius: 8px; font-size: 0.82rem; font-weight: 650;
            cursor: pointer; white-space: nowrap; transition: all 0.15s ease;
            flex: 0 1 auto;
        }
        .level-tab-btn:hover { background: #162436; color: #fff; border-color: #38bdf8; }
        .level-tab-btn.active {
            background: #0d2920; border-color: #76b900; color: #8fd400;
            box-shadow: 0 0 15px rgba(118,185,0, 0.25);
        }
        @media (max-width: 640px) {
            .levels-nav {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 6px;
            }
            .level-tab-btn {
                width: 100%;
                font-size: 0.76rem;
                padding: 7px 6px;
            }
        }

        /* Main Course Container */
        .course-container {
            max-width: 1240px; margin: 2rem auto;
            padding: 0 1.5rem 4rem;
        }
        .level-section {
            display: none;
            animation: levelFade 0.25s ease;
        }
        .level-section.active { display: block; }
        @keyframes levelFade { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }

        .level-header {
            margin-bottom: 2rem; padding-bottom: 1.5rem;
            border-bottom: 1px solid #2a2a2a;
        }
        .level-badge-tag {
            display: inline-block; font-size: 0.78rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: 0.05em; color: #38bdf8;
            background: rgba(56, 189, 248, 0.12); padding: 3px 10px; border-radius: 6px;
            margin-bottom: 0.75rem;
        }
        .level-title { font-size: 2rem; font-weight: 850; color: #fff; margin-bottom: 0.5rem; }
        .level-subtitle { color: #a3a3a3; font-size: 1.05rem; line-height: 1.6; }

        /* Grid Layout for Level Content */
        .level-grid {
            display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 2rem;
            align-items: start; margin-bottom: 3rem;
        }
        @media (max-width: 960px) {
            .level-grid { grid-template-columns: 1fr; }
            .hero-metrics { grid-template-columns: repeat(2, 1fr); }
        }

        /* Lecture Content */
        .lecture-card {
            background: #0e1622; border: 1px solid #1e2e40;
            border-radius: 12px; padding: 1.75rem;
        }
        .lecture-card h3 { font-size: 1.3rem; color: #38bdf8; margin: 1.25rem 0 0.75rem; font-weight: 750; }
        .lecture-card h3:first-child { margin-top: 0; }
        .lecture-card p { color: #d4d4d4; font-size: 0.95rem; margin-bottom: 1rem; line-height: 1.68; }
        .lecture-card ul { margin-left: 1.5rem; margin-bottom: 1rem; color: #d4d4d4; font-size: 0.94rem; }
        .lecture-card li { margin-bottom: 0.4rem; }

        .callout-box {
            background: rgba(118,185,0, 0.08); border-left: 4px solid #76b900;
            padding: 12px 16px; border-radius: 0 8px 8px 0; margin: 1.25rem 0;
            font-size: 0.9rem; color: #e6e6e6;
        }
        .callout-box strong { color: #8fd400; }

        .formula-box {
            background: #000000; border: 1px solid #2a2a2a;
            border-radius: 8px; padding: 1rem; margin: 1.25rem 0;
            text-align: center; font-size: 1.05rem; overflow-x: auto;
        }

        /* Interactive Simulator / Lab Card */
        .lab-card {
            background: #0f0f0f; border: 1px solid #2a2a2a;
            border-radius: 12px; padding: 1.75rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            position: sticky; top: 135px;
        }
        .lab-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.25rem; padding-bottom: 0.75rem; border-bottom: 1px solid #2a2a2a;
        }
        .lab-title { font-size: 1.15rem; font-weight: 750; color: #fafafa; display: flex; align-items: center; gap: 8px; }
        .lab-badge {
            background: rgba(118,185,0, 0.15); color: #76b900;
            font-size: 0.72rem; font-weight: 750; padding: 2px 8px; border-radius: 4px; text-transform: uppercase;
        }
        .lab-ctrl-group { margin-bottom: 1.15rem; }
        .lab-ctrl-group label {
            display: flex; justify-content: space-between; font-size: 0.85rem;
            color: #a3a3a3; font-weight: 600; margin-bottom: 6px;
        }
        .lab-ctrl-group input[type="range"] {
            width: 100%; -webkit-appearance: none; appearance: none;
            height: 6px; border-radius: 3px; background: #2a2a2a; outline: none;
        }
        .lab-ctrl-group input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none; appearance: none; width: 16px; height: 16px;
            border-radius: 50%; background: #76b900; cursor: pointer; border: 2px solid #000000;
        }
        .lab-display {
            background: #000000; border: 1px solid #2a2a2a; border-radius: 8px;
            padding: 1rem; margin-top: 1rem;
        }
        .lab-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 6px 0; font-size: 0.88rem; border-bottom: 1px solid #141f2d;
        }
        .lab-row:last-child { border-bottom: none; }
        .lab-row span:first-child { color: #a3a3a3; }
        .lab-row span:last-child { font-weight: 750; color: #8fd400; }

        /* Multiple Choice Quiz Section */
        .quiz-section {
            background: #0e1622; border: 1px solid #1e2e40;
            border-radius: 12px; padding: 2rem; margin-top: 2rem;
        }
        .quiz-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;
        }
        .quiz-title { font-size: 1.35rem; font-weight: 800; color: #fff; display: flex; align-items: center; gap: 10px; }
        .quiz-score-badge {
            background: #162436; border: 1px solid #1e3851; color: #38bdf8;
            font-size: 0.85rem; font-weight: 750; padding: 4px 12px; border-radius: 20px;
        }

        .question-block {
            background: #000000; border: 1px solid #2a2a2a;
            border-radius: 10px; padding: 1.25rem; margin-bottom: 1.25rem;
        }
        .question-text {
            font-size: 0.98rem; font-weight: 700; color: #fafafa; margin-bottom: 1rem;
        }
        .options-grid {
            display: grid; grid-template-columns: 1fr; gap: 8px;
        }
        .option-btn {
            background: #0f0f0f; border: 1px solid #2a2a2a; color: #d4d4d4;
            padding: 10px 14px; border-radius: 8px; font-size: 0.9rem; text-align: left;
            cursor: pointer; transition: all 0.15s ease; display: flex; align-items: center; gap: 10px;
        }
        .option-btn:hover { background: #141f2d; border-color: #38bdf8; color: #fff; }
        .option-btn.correct {
            background: rgba(118,185,0, 0.2) !important;
            border-color: #76b900 !important; color: #8fd400 !important; font-weight: 700;
        }
        .option-btn.incorrect {
            background: rgba(239, 68, 68, 0.2) !important;
            border-color: #ef4444 !important; color: #fca5a5 !important;
        }
        .explanation-box {
            display: none; margin-top: 10px; padding: 10px 14px; border-radius: 6px;
            font-size: 0.86rem; line-height: 1.5;
        }
        .explanation-box.show { display: block; }
        .explanation-box.correct { background: rgba(118,185,0, 0.12); color: #d9f2b0; border-left: 3px solid #76b900; }
        .explanation-box.incorrect { background: rgba(239, 68, 68, 0.12); color: #fecaca; border-left: 3px solid #ef4444; }

        /* Mastery Badge Certificate */
        .mastery-badge-box {
            display: block; margin-top: 1.5rem; text-align: center;
            background: linear-gradient(135deg, rgba(118,185,0, 0.15) 0%, rgba(56, 189, 248, 0.15) 100%);
            border: 1px solid #76b900; border-radius: 12px; padding: 1.5rem;
        }
        .mastery-badge-box.show { display: block; }
        .badge-icon { font-size: 2.5rem; margin-bottom: 0.5rem; }
        .badge-title { font-size: 1.25rem; font-weight: 800; color: #fff; margin-bottom: 4px; }
        .badge-sub { font-size: 0.88rem; color: #a3a3a3; margin-bottom: 1rem; }

        /* Footer */
        .footer {
            border-top: 1px solid #2a2a2a; background: #000000;
            padding: 2.5rem 1.5rem; text-align: center; color: #8a8a8a; font-size: 0.88rem;
        }
        .footer a { color: #a3a3a3; margin: 0 10px; }
        .footer a:hover { color: #76b900; }

        /* Certificate claim form + modal */
        .cert-form { display: flex; gap: 10px; max-width: 420px; margin: 0.75rem auto 0; flex-wrap: wrap; justify-content: center; }
        .cert-input {
            flex: 1; min-width: 200px; background: #000000; border: 1px solid #283a4f;
            color: #fff; padding: 10px 14px; border-radius: 6px; font-size: 0.92rem; outline: none;
        }
        .cert-modal {
            display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            background: rgba(0,0,0,0.8); backdrop-filter: blur(8px); z-index: 2000;
            align-items: center; justify-content: center; padding: 20px;
        }
        .cert-modal.active { display: flex; }
        .cert-content {
            background: #faf9f6; border: 14px solid #76b900; border-radius: 2px;
            max-width: 700px; width: 100%; max-height: 90vh; overflow-y: auto;
            padding: 40px; text-align: center; position: relative;
            box-shadow: 0 20px 50px rgba(0,0,0,0.7); font-family: Georgia, 'Times New Roman', serif;
        }
        .cert-border-inner { border: 1px solid rgba(118,185,0,0.5); padding: 32px 24px; }
        .cert-close {
            position: absolute; top: -34px; right: -34px;
            background: #2a2a2a; border: 2px solid #faf9f6; color: #fff;
            width: 32px; height: 32px; border-radius: 50%; cursor: pointer; font-size: 1.1rem;
        }
        @media print {
            body * { visibility: hidden !important; }
            .cert-modal, .cert-modal * { visibility: visible !important; }
            .cert-modal {
                display: flex !important; position: absolute !important; left: 0; top: 0;
                width: 100%; height: auto; background: #fff !important;
                backdrop-filter: none !important; padding: 0;
            }
            .cert-content {
                max-height: none !important; overflow: visible !important;
                box-shadow: none !important; max-width: 100% !important;
            }
            .cert-close, .cert-btn { display: none !important; }
            @page { margin: 0.5in; }
        }

        /* Certificate Banner (golden standard) */
        .cert-banner {
            background: linear-gradient(135deg, rgba(118,185,0, 0.15) 0%, rgba(0,0,0, 0.9) 100%);
            border: 1px dashed rgba(118,185,0, 0.5);
            border-radius: 14px;
            padding: 28px;
            text-align: center;
            margin-top: 20px;
        }
        .cert-banner h4 {
            font-size: 1.25rem;
            color: #ffffff;
            font-weight: 750;
            margin-bottom: 8px;
        }
        .cert-banner p {
            color: #a3a3a3;
            font-size: 0.92rem;
            max-width: 620px;
            margin: 0 auto 18px;
        }
        .cert-btn {
            background: #76b900;
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .cert-btn:hover {
            background: #76b900;
            box-shadow: 0 4px 14px rgba(118,185,0, 0.35);
        }
    </style>
<style id="cfs-sidebar-css">
#cfs-sidebar { display: none; }
@media (min-width: 1024px) {
  #cfs-sidebar {
    display: flex; flex-direction: column;
    position: fixed; top: 0; left: 0; bottom: 0; width: 260px;
    background: #0d0d0d; border-right: 1px solid #262626;
    padding: 16px 12px; z-index: 500; overflow-y: auto; box-sizing: border-box;
  }
  body { padding-left: 260px; }
}
.cfs-sb-brand { display: flex; align-items: center; gap: 8px; padding: 4px 8px 18px 40px; font-weight: 700; font-size: 15px; color: #fff; text-decoration: none; }
.cfs-sb-new {
  display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 10px;
  background: #1a1a1a; border: 1px solid #333; color: #ececec; font-weight: 600; font-size: 14px;
  cursor: pointer; text-decoration: none; margin-bottom: 10px;
}
.cfs-sb-new:hover { background: #222; border-color: #76b900; }
.cfs-sb-item {
  display: flex; align-items: center; gap: 10px; padding: 9px 12px; border-radius: 8px;
  color: #c8c8c8; font-size: 14px; cursor: pointer; text-decoration: none; background: none;
  border: none; width: 100%; text-align: left; font-family: inherit; box-sizing: border-box;
}
.cfs-sb-item:hover { background: #1a1a1a; color: #fff; }
.cfs-sb-empty { padding: 9px 12px; color: #666; font-size: 13px; }
.cfs-sb-section-label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #777; margin: 18px 8px 6px; }
@media (min-width: 1024px) {
  #cfs-sidebar.cfs-collapsed { display: none !important; }
  body.cfs-sidebar-collapsed { padding-left: 0 !important; }
  #cfs-sb-toggle { display: flex !important; }
}
#cfs-sb-toggle {
  display: none; position: fixed; top: 14px; left: 14px; z-index: 600;
  width: 34px; height: 34px; align-items: center; justify-content: center;
  background: #1a1a1a; border: 1px solid #333; border-radius: 8px; cursor: pointer; color: #ececec;
}
#cfs-sb-toggle:hover { border-color: #76b900; }
header.header { display: none !important; }
footer.footer, footer { display: none !important; }
</style>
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
.cfs2-ftr{background:#1a1a1a;color:#cfcfcf;padding:40px 0 0;font-size:14.5px;margin-top:32px}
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
.cfs2-ad{max-width:1240px;margin:36px auto 0;padding:0 24px}
ins.adsbygoogle[data-ad-status="unfilled"]{display:none!important}
@media (max-width:600px){.cfs2-ad{padding:0 16px}.cfs2-in{padding:0 16px}.cfs2-brand{font-size:15.5px}.cfs2-brand img{width:30px;height:30px}.cfs2-top{grid-template-columns:1fr 1fr}}
@media (max-width:420px){.cfs2-top{grid-template-columns:1fr}}
html,body{overflow-x:clip}
</style><script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9945226907839992" crossorigin="anonymous"></script><style id="cfs2-hide">header.header,footer.footer,#cfs-sidebar,#cfs-sidebar-toggle{display:none!important}body{padding-left:0!important}</style>
</head>
<body>
<header class="cfs2-hdr" id="cfs2Hdr">
  <div class="cfs2-in">
    <a class="cfs2-brand" href="/" aria-label="Chip Foundry Services home"><img src="/assets/cfs-mark-dark.svg" alt="" width="34" height="34"><span>Chip Foundry <b>Services</b></span></a>
    <nav class="cfs2-nav" id="cfs2Nav" aria-label="Primary"><a href="/simulators/" data-nav="simulators">Simulators</a><a href="/device-demos/" data-nav="demos">Device Demos</a><a href="/glossary.php" data-nav="glossary">Glossary</a><a href="/directory/" data-nav="directory">Masterclass</a><a href="/blog.php" data-nav="blog">Blog</a><a href="/about/" data-nav="about">About</a></nav>
    <a class="cfs2-cta" href="/request-assessment/">Request Assessment</a>
    <button class="cfs2-menu" id="cfs2Menu" aria-label="Open menu" aria-expanded="false" aria-controls="cfs2Nav"><svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2"/></svg></button>
  </div>
</header>
<script>
document.addEventListener('DOMContentLoaded', function(){
  try {
    if (localStorage.getItem('cfsSidebarCollapsed') === '1') {
      var sb = document.getElementById('cfs-sidebar');
      if (sb) sb.classList.add('cfs-collapsed');
      document.body.classList.add('cfs-sidebar-collapsed');
    }
  } catch(e){}
});
</script>
<button type="button" id="cfs-sb-toggle" title="Toggle sidebar" aria-label="Toggle sidebar" onclick="var sb=document.getElementById('cfs-sidebar'); var collapsed=sb.classList.toggle('cfs-collapsed'); document.body.classList.toggle('cfs-sidebar-collapsed', collapsed); try{localStorage.setItem('cfsSidebarCollapsed', collapsed ? '1' : '0');}catch(e){}">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="9" y1="3" x2="9" y2="21"/></svg>
</button>
<script>
(function(){
  try {
    if (localStorage.getItem('cfsSidebarCollapsed') === '1') {
      document.documentElement.classList.add('cfs-sb-pending-collapse');
    }
  } catch(e){}
})();
</script>
<nav id="cfs-sidebar" aria-label="Primary">
    <a href="/" class="cfs-sb-brand">Superintelligence Platform</a>
    <div class="cfs-sb-section-label">Recent</div>
    <div id="cfs-sb-recent"></div>
</nav>


<!-- Header -->
<header class="header">
    <a href="/" class="header-brand">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="4" width="16" height="16" rx="2"></rect>
            <rect x="9" y="9" width="6" height="6"></rect>
            <line x1="9" y1="1" x2="9" y2="4"></line>
            <line x1="15" y1="1" x2="15" y2="4"></line>
            <line x1="9" y1="20" x2="9" y2="23"></line>
            <line x1="15" y1="20" x2="15" y2="23"></line>
            <line x1="20" y1="9" x2="23" y2="9"></line>
            <line x1="20" y1="14" x2="23" y2="14"></line>
            <line x1="1" y1="9" x2="4" y2="9"></line>
            <line x1="1" y1="14" x2="4" y2="14"></line>
        </svg>
        <span>CFS Device</span>
    </a>
    <nav class="header-nav">
        <a href="/">Platform Home</a>
        <a href="/materials.php">Materials Univ</a>
        <a href="/devices.php" style="color:#76b900;font-weight:700;">Device Univ</a>
        <a href="/chipdesign.php">Chip Design Univ</a>
        <a href="/wafermanufacturing.php">Wafer Fab Univ</a>
        <a href="/infrastructure.php">Infrastructure Univ</a>
        <a href="/ai.php">AI Univ</a>
        <a href="/llm.php">LLM Univ</a>
        <a href="/applications.php">Applications Univ</a>
        <a href="/agentplatform.php">Agent Platform Univ</a>
        <a href="/sandstosilicon.php">Sands to Silicon Univ</a>
        <a href="/transistor.php">Transistor Lab</a>
        <a href="/power.php">Power Budget</a>
        <a href="/simulate.php">Fab Simulator</a>
        <a href="/request-assessment/" class="cta-header-btn">Request Assessment</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">&#9889; Silicon Architecture &amp; Devices Education</div>
    <h1>Master Semiconductor Devices<br>From Level 1 to Level 7 &amp; Fab</h1>
    <p class="hero-desc">Comprehensive online masterclasses covering semiconductor device physics and engineering. Progress from basic diode switches to planar MOSFETs, 3D FinFETs, GAA nanosheets, CFETs, and commercial fab reliability.</p>
    
    <div class="hero-metrics">
        <div class="metric-card">
            <div class="metric-num">7</div>
            <div class="metric-lbl">Academic Levels</div>
        </div>
        <div class="metric-card">
            <div class="metric-num">21</div>
            <div class="metric-lbl">Interactive Quizzes</div>
        </div>
        <div class="metric-card">
            <div class="metric-num">7</div>
            <div class="metric-lbl">Device Physics Labs</div>
        </div>
        <div class="metric-card">
            <div class="metric-num">100%</div>
            <div class="metric-lbl">Free Open Access</div>
        </div>
    </div>
</section>

<!-- Level Tabs Navigation -->
<div class="levels-nav-wrap">
    <nav class="levels-nav" id="levelsNav">
        <button class="level-tab-btn active" onclick="switchLevel('elem')">&#127922; L1: Level 1</button>
        <button class="level-tab-btn" onclick="switchLevel('middle')">&#127979; L2: Level 2</button>
        <button class="level-tab-btn" onclick="switchLevel('high')">&#128208; L3: Level 3</button>
        <button class="level-tab-btn" onclick="switchLevel('college')">&#127891; L4</button>
        <button class="level-tab-btn" onclick="switchLevel('master')">&#128300; L5</button>
        <button class="level-tab-btn" onclick="switchLevel('phd')">&#129514; L6</button>
        <button class="level-tab-btn" onclick="switchLevel('pro')">&#127981; L7</button>
    </nav>
</div>

<!-- Main Course Container -->
<main class="course-container">

    <!-- ================= LEVEL 1: ELEMENTARY SCHOOL ================= -->
    <section id="level-elem" class="level-section active">
        <div class="level-header">
            <span class="level-badge-tag">Level 1</span>
            <h2 class="level-title">What is a Semiconductor Device? The Magic Electric Switch</h2>
            <p class="level-subtitle">Discover how tiny electronic components act as microscopic gates, guiding electric currents to power light bulbs, tablets, video game consoles, and smartphones.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. What is an Electronic Device?</h3>
                <p>Imagine your house lights. When you flip the wall switch UP, metal wires connect, electricity flows, and the bulb shines bright! When you flip the switch DOWN, the connection is broken and the bulb goes dark.</p>
                <p>Computers and game consoles are made of billions of tiny switches called <strong>semiconductor devices</strong>. Instead of a human finger flipping a plastic lever, these microscopic switches flip open and closed using tiny electrical signals billions of times every single second!</p>

                <div class="callout-box">
                    <strong>Fun Fact:</strong> The computer chip inside a modern smartphone contains over <strong>15 billion microscopic switches</strong> packed into an area no bigger than your fingernail!
                </div>

                <h3>2. The LED: A Light-Making Diode</h3>
                <p>Have you seen the colorful glowing lights on a toy or Christmas tree? Those are <strong>Light-Emitting Diodes (LEDs)</strong>. An LED is a simple semiconductor device that acts like a one-way street for electricity:</p>
                <ul>
                    <li><strong>Forward Direction:</strong> Electricity flows easily and produces brilliant glowing light!</li>
                    <li><strong>Backward Direction:</strong> Electricity is completely blocked, like a closed gate!</li>
                </ul>

                <h3>3. Speaking in Secret Code: 1 and 0</h3>
                <p>When an electronic switch is closed and current flows, we call that <strong>1</strong>. When the switch is open and no current flows, we call that <strong>0</strong>. By combining millions of 1s and 0s together, computers can draw colorful game graphics, play music, and talk to your friends!</p>
            </div>

            <!-- Lab: Virtual LED & Switch Tester -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#9889; Kids Device Lab: Magic Switch</span>
                    <span class="lab-badge">Live Interactive</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Flip the electronic switch and adjust the battery voltage to see how semiconductor devices control light and electric current!</p>

                <div class="lab-ctrl-group">
                    <label><span>Switch Position:</span> <strong id="elemSwitchStatus" style="color:#8fd400;">ON (Closed)</strong></label>
                    <button id="elemToggleBtn" onclick="toggleElemSwitch()" style="width:100%;padding:10px;background:#76b900;color:#061814;font-weight:750;border:none;border-radius:6px;cursor:pointer;font-size:0.92rem;">Flip Switch (Turn OFF)</button>
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Battery Voltage ($V$):</span> <strong id="elemVoltsVal">3.0 V</strong></label>
                    <input type="range" id="elemVoltsSlider" min="0" max="5" step="0.5" value="3.0" oninput="updateElemLab()">
                </div>

                <div class="lab-display">
                    <div class="lab-row"><span>Circuit State:</span> <span id="elemCircuitState">Current Flowing (ON)</span></div>
                    <div class="lab-row"><span>LED Glow Status:</span> <span id="elemLedStatus">&#128161; Glowing Bright Green!</span></div>
                    <div class="lab-row"><span>Digital Binary Code:</span> <span id="elemBinaryCode" style="color:#38bdf8;font-size:1.1rem;font-weight:800;">1</span></div>
                    <div class="lab-row"><span>Electron Speed:</span> <span id="elemSpeed">Fast (1.2 billion flips/sec)</span></div>
                </div>
            </div>
        </div>

        <!-- Level 1 Quiz -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127919; Level 1 Knowledge Check: Elementary Electronics</div>
                <div class="quiz-score-badge" id="elemScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="elem1">
                <div class="question-text">1. What is the main job of a semiconductor switch inside a computer chip?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('elem1', 0, false)">A) To store heavy water inside the phone</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 1, true)">B) To turn electric currents ON and OFF billions of times per second</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 2, false)">C) To change the color of the plastic case</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 3, false)">D) To freeze the battery when it gets warm</button>
                </div>
                <div class="explanation-box" id="expl-elem1"></div>
            </div>

            <div class="question-block" data-q="elem2">
                <div class="question-text">2. What digital number represents an electronic switch when electricity is flowing through it?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('elem2', 0, false)">A) The number 9</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 1, false)">B) The letter X</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 2, true)">C) Binary 1 (High / ON)</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 3, false)">D) Minus 5 (-5)</button>
                </div>
                <div class="explanation-box" id="expl-elem2"></div>
            </div>

            <div class="question-block" data-q="elem3">
                <div class="question-text">3. What happens if you connect an LED backwards to a small battery?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('elem3', 0, true)">A) It blocks the electricity like a closed gate, so no light turns on</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 1, false)">B) It turns into a tiny radio speaker</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 2, false)">C) It melts into liquid glass immediately</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 3, false)">D) It makes the battery spin around</button>
                </div>
                <div class="explanation-box" id="expl-elem3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" onclick="switchLevel('middle')">Advance to Level 2 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-elem">
                <h4>Junior Device Explorer Certified!</h4>
                <p>Congratulations! You understand how semiconductor switches and diodes control electricity!</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="elem_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('elem')">Claim Level 1 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= LEVEL 2: MIDDLE SCHOOL ================= -->
    <section id="level-middle" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 2</span>
            <h2 class="level-title">The P-N Junction Diode &amp; The 3-Terminal Transistor</h2>
            <p class="level-subtitle">Explore forward and reverse bias, depletion barrier potential, and how adding a third terminal (the Gate) creates an amplifier and switch.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. The P-N Junction Diode</h3>
                <p>When you join P-type silicon (rich in mobile positive "holes") and N-type silicon (rich in mobile negative electrons), carriers diffuse across the boundary. They recombine and leave behind fixed ionized donor and acceptor charges, creating an insulating <strong>Depletion Region</strong>.</p>
                <p>This creates an internal electric field and a built-in barrier potential ($V_{bi} \approx 0.7\text{ V}$ for Silicon):</p>
                <ul>
                    <li><strong>Forward Bias ($V > 0.7\text{ V}$):</strong> The external battery pushes against the built-in barrier, shrinking the depletion width and allowing a flood of current!</li>
                    <li><strong>Reverse Bias ($V < 0\text{ V}$):</strong> The battery widens the depletion zone, blocking current flow except for a microscopic leakage current ($I_s \approx 10^{-12}\text{ A}$).</li>
                </ul>

                <div class="formula-box">
                    $$I_D = I_s \left( e^{\frac{q V_D}{k_B T}} - 1 \right) \approx I_s \left( e^{\frac{V_D}{25.9\text{ mV}}} - 1 \right)$$
                </div>

                <h3>2. From 2 Terminals to 3: The Birth of the Transistor</h3>
                <p>A diode is great for directing current one way, but it cannot amplify a signal or be controlled remotely. To build a computer, we need a <strong>three-terminal device</strong>:</p>
                <ul>
                    <li><strong>Source:</strong> The reservoir where electric charge carriers enter.</li>
                    <li><strong>Drain:</strong> The terminal where carriers exit the device.</li>
                    <li><strong>Gate:</strong> The control knob. By applying a voltage to the Gate, we open or close the bridge between Source and Drain!</li>
                </ul>
                <div class="callout-box">
                    <strong>Key Takeaway:</strong> In a Field-Effect Transistor (FET), the Gate uses an electric field across a thin insulating oxide to control current <em>without any direct electrical contact</em> to the channel!
                </div>
            </div>

            <!-- Lab: Diode I-V Curve Simulator -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#128200; Diode I-V Curve Simulator</span>
                    <span class="lab-badge">Shockley Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Adjust bias voltage to observe exponential conduction above $0.7\text{V}$ and depletion blocking in reverse bias.</p>

                <div class="lab-ctrl-group">
                    <label><span>Applied Bias ($V_D$):</span> <strong id="midBiasVal">0.70 V</strong></label>
                    <input type="range" id="midBiasSlider" min="-3.0" max="0.9" step="0.05" value="0.70" oninput="updateMidLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Saturation Current ($I_s$):</span> <strong id="midIsVal">1.0 pA ($10^{-12}\text{ A}$)</strong></label>
                    <input type="range" id="midIsSlider" min="0.1" max="10.0" step="0.5" value="1.0" oninput="updateMidLab()">
                </div>

                <div class="lab-display">
                    <div class="lab-row"><span>Operating State:</span> <span id="midState" style="color:#8fd400;">Forward Conduction</span></div>
                    <div class="lab-row"><span>Forward Current ($I_D$):</span> <span id="midCurrent" style="color:#38bdf8;font-size:1.1rem;font-weight:800;">52.8 mA</span></div>
                    <div class="lab-row"><span>Depletion Region:</span> <span id="midDepletion">Collapsed / Narrow</span></div>
                    <div class="lab-row"><span>Dynamic Resistance ($r_d$):</span> <span id="midResist">0.49 &Omega;</span></div>
                </div>
            </div>
        </div>

        <!-- Level 2 Quiz -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127919; Level 2 Knowledge Check: Diodes &amp; Transistor Terminals</div>
                <div class="quiz-score-badge" id="midScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="mid1">
                <div class="question-text">1. What is the typical built-in barrier potential ($V_{bi}$) that must be overcome to turn ON a standard silicon P-N junction diode?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mid1', 0, false)">A) Exactly 0.0 Volts</button>
                    <button class="option-btn" onclick="checkQuiz('mid1', 1, true)">B) Approximately 0.7 Volts</button>
                    <button class="option-btn" onclick="checkQuiz('mid1', 2, false)">C) Exactly 120 Volts AC</button>
                    <button class="option-btn" onclick="checkQuiz('mid1', 3, false)">D) 10,000 Volts</button>
                </div>
                <div class="explanation-box" id="expl-mid1"></div>
            </div>

            <div class="question-block" data-q="mid2">
                <div class="question-text">2. Which terminal of a Field-Effect Transistor (FET) acts as the control knob to switch current on and off?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mid2', 0, false)">A) The Ground Rail</button>
                    <button class="option-btn" onclick="checkQuiz('mid2', 1, false)">B) The Drain terminal</button>
                    <button class="option-btn" onclick="checkQuiz('mid2', 2, true)">C) The Gate terminal</button>
                    <button class="option-btn" onclick="checkQuiz('mid2', 3, false)">D) The Battery casing</button>
                </div>
                <div class="explanation-box" id="expl-mid2"></div>
            </div>

            <div class="question-block" data-q="mid3">
                <div class="question-text">3. What happens to the depletion region of a diode when you apply Reverse Bias?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mid3', 0, true)">A) It widens, acting as a thicker electrical insulator and blocking current</button>
                    <button class="option-btn" onclick="checkQuiz('mid3', 1, false)">B) It disappears completely and creates a dead short</button>
                    <button class="option-btn" onclick="checkQuiz('mid3', 2, false)">C) It explodes with green laser light</button>
                    <button class="option-btn" onclick="checkQuiz('mid3', 3, false)">D) It reverses polarity and creates free electrical power</button>
                </div>
                <div class="explanation-box" id="expl-mid3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" onclick="switchLevel('high')">Advance to Level 3 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-middle">
                <h4>Semiconductor Switch Apprentice Certified!</h4>
                <p>Outstanding! You understand P-N junction electrostatics and 3-terminal transistor gating!</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="middle_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('middle')">Claim Level 2 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= LEVEL 3: HIGH SCHOOL ================= -->
    <section id="level-high" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 3 &middot; Physics &amp; AP Chemistry</span>
            <h2 class="level-title">Planar MOSFET Fundamentals &amp; Current-Voltage Regimes</h2>
            <p class="level-subtitle">Master the Metal-Oxide-Semiconductor Field-Effect Transistor (MOSFET), gate oxide capacitance, threshold voltage ($V_{th}$), linear mode, and velocity saturation.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. The MOS Structure &amp; Inversion Layer</h3>
                <p>The core of modern digital electronics is the <strong>MOSFET</strong>. In an NMOS transistor, two heavily doped $n^+$ pockets (Source and Drain) are embedded in a $p$-type silicon substrate, separated by a channel of length $L$ and width $W$.</p>
                <p>Above the channel sits a thin dielectric insulator ($SiO_2$ or $HfO_2$) capped by a conductive gate. As we increase Gate voltage $V_{GS}$:</p>
                <ul>
                    <li><strong>Accumulation ($V_{GS} < 0$):</strong> Holes gather at the dielectric interface.</li>
                    <li><strong>Depletion ($0 < V_{GS} < V_{th}$):</strong> Mobile holes are pushed away, leaving negative ionized acceptors.</li>
                    <li><strong>Strong Inversion ($V_{GS} \ge V_{th}$):</strong> Electrons are drawn to the surface, creating an $n$-type conductive channel connecting Source to Drain!</li>
                </ul>

                <h3>2. Governing Current Equations: Linear vs Saturation</h3>
                <p>Once inverted, applying Drain-Source voltage $V_{DS}$ produces current $I_D$ governed by the classic quadratic model:</p>
                <div class="formula-box">
                    $$\text{Linear Mode }(V_{DS} < V_{GS} - V_{th}):\quad I_D = \mu_n C_{ox} \frac{W}{L} \left[ (V_{GS} - V_{th})V_{DS} - \frac{V_{DS}^2}{2} \right]$$
                </div>
                <div class="formula-box">
                    $$\text{Saturation Mode }(V_{DS} \ge V_{GS} - V_{th}):\quad I_{D,sat} = \frac{1}{2} \mu_n C_{ox} \frac{W}{L} (V_{GS} - V_{th})^2 (1 + \lambda V_{DS})$$
                </div>
                <p>In saturation, the channel pinches off at the drain side, causing current to saturate at a constant plateau controlled exclusively by the gate overdrive $(V_{GS} - V_{th})$.</p>
            </div>

            <!-- Lab: MOSFET I_D - V_DS Family of Curves -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#9881;&#65039; Planar MOSFET $I_D$ Solver</span>
                    <span class="lab-badge">Level 3 Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Adjust gate overdrive, drain bias, and channel dimensions to compute drain current $I_D$ in linear and saturation regimes.</p>

                <div class="lab-ctrl-group">
                    <label><span>Gate-Source Voltage ($V_{GS}$):</span> <strong id="highVgsVal">1.20 V</strong></label>
                    <input type="range" id="highVgsSlider" min="0.0" max="2.5" step="0.05" value="1.20" oninput="updateHighLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Drain-Source Voltage ($V_{DS}$):</span> <strong id="highVdsVal">1.00 V</strong></label>
                    <input type="range" id="highVdsSlider" min="0.0" max="2.5" step="0.05" value="1.00" oninput="updateHighLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Threshold Voltage ($V_{th}$):</span> <strong id="highVthVal">0.40 V</strong></label>
                    <input type="range" id="highVthSlider" min="0.2" max="0.8" step="0.05" value="0.40" oninput="updateHighLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Aspect Ratio ($W/L$):</span> <strong id="highWlVal">10</strong></label>
                    <input type="range" id="highWlSlider" min="1" max="50" step="1" value="10" oninput="updateHighLab()">
                </div>

                <div class="lab-display">
                    <div class="lab-row"><span>Conduction Regime:</span> <span id="highRegime" style="color:#8fd400;">Saturation (Pinch-off)</span></div>
                    <div class="lab-row"><span>Gate Overdrive ($V_{ov} = V_{GS} - V_{th}$):</span> <span id="highVov">0.80 V</span></div>
                    <div class="lab-row"><span>Drain Current ($I_D$):</span> <span id="highId" style="color:#38bdf8;font-size:1.15rem;font-weight:800;">1.28 mA</span></div>
                    <div class="lab-row"><span>Transconductance ($g_m = \partial I_D/\partial V_{GS}$):</span> <span id="highGm">3.20 mS</span></div>
                </div>
            </div>
        </div>

        <!-- Level 3 Quiz -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127919; Level 3 Knowledge Check: Planar MOSFET Regimes</div>
                <div class="quiz-score-badge" id="highScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="high1">
                <div class="question-text">1. What physical condition marks the transition from linear mode into the saturation regime in a planar MOSFET?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('high1', 0, false)">A) The gate dielectric melts from excessive thermal heat</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 1, true)">B) $V_{DS} \ge V_{GS} - V_{th}$, causing channel pinch-off at the drain end</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 2, false)">C) The drain voltage drops to exactly 0.0 Volts</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 3, false)">D) The threshold voltage turns negative</button>
                </div>
                <div class="explanation-box" id="expl-high1"></div>
            </div>

            <div class="question-block" data-q="high2">
                <div class="question-text">2. In saturation mode, how does drain current $I_D$ scale with the gate overdrive voltage $(V_{GS} - V_{th})$ in a classic long-channel MOSFET?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('high2', 0, false)">A) Logarithmically ($I_D \propto \ln(V_{GS} - V_{th})$)</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 1, false)">B) Linearly ($I_D \propto (V_{GS} - V_{th})$)</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 2, true)">C) Quadratically ($I_D \propto (V_{GS} - V_{th})^2$)</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 3, false)">D) Inversely proportional ($I_D \propto 1/(V_{GS} - V_{th})$)</button>
                </div>
                <div class="explanation-box" id="expl-high2"></div>
            </div>

            <div class="question-block" data-q="high3">
                <div class="question-text">3. What is the role of the gate dielectric layer ($SiO_2$ or high-k $HfO_2$) in a MOSFET?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('high3', 0, true)">A) It provides electrical isolation so gate voltage can establish an electric field without drawing DC gate leakage current</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 1, false)">B) It acts as a heating element to warm up the silicon substrate</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 2, false)">C) It conducts high DC current directly into the drain</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 3, false)">D) It prevents light from entering the chip</button>
                </div>
                <div class="explanation-box" id="expl-high3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" onclick="switchLevel('college')">Advance to Level 4 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-high">
                <h4>MOSFET Physics Master Certified!</h4>
                <p>Exceptional! You have mastered MOS inversion, linear/saturation equations, and transconductance!</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="high_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('high')">Claim Level 3 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= LEVEL 4: COLLEGE / UNDERGRAD ================= -->
    <section id="level-college" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 4 &middot; Undergraduate / College (Solid-State Electronics)</span>
            <h2 class="level-title">Short-Channel Effects, DIBL &amp; Subthreshold Transport</h2>
            <p class="level-subtitle">Analyze deep sub-micron scaling limits: Drain-Induced Barrier Lowering (DIBL), velocity saturation, subthreshold swing ($SS \ge 60\text{ mV/dec}$), and off-state static leakage power.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. The Subthreshold Conduction Regime</h3>
                <p>When $V_{GS} < V_{th}$, a transistor is not truly OFF. Instead of drift, transport is governed by <strong>diffusion</strong> of carriers overcoming the source-to-channel energy barrier. The drain current drops exponentially with gate voltage:</p>
                <div class="formula-box">
                    $$I_{sub} = I_0 \cdot \exp\left( \frac{q(V_{GS} - V_{th})}{m k_B T} \right) \left[ 1 - \exp\left( -\frac{q V_{DS}}{k_B T} \right) \right]$$
                </div>
                <p>where the ideality factor $m = 1 + \frac{C_d}{C_{ox}} > 1$ represents the capacitive voltage divider between gate oxide and depletion capacitance.</p>

                <h3>2. Subthreshold Swing ($SS$) &amp; The Boltzmann Tyranny</h3>
                <p>The <strong>Subthreshold Swing ($SS$)</strong> is the gate voltage swing required to change the drain current by one order of magnitude ($10\times$):</p>
                <div class="formula-box">
                    $$SS = \left( \frac{\partial \log_{10} I_D}{\partial V_{GS}} \right)^{-1} = \ln(10) \cdot \frac{k_B T}{q} \cdot \left( 1 + \frac{C_d}{C_{ox}} \right)$$
                </div>
                <p>At room temperature ($T = 300\text{ K}$), the thermal voltage is $k_B T/q \approx 25.85\text{ mV}$, which imposes an immutable fundamental physical limit:</p>
                <div class="callout-box">
                    <strong>The Boltzmann Tyranny:</strong> Even with an ideal gate dielectric ($C_{ox} \to \infty$), $SS \ge \ln(10) \cdot 25.85\text{ mV} \approx \mathbf{60\text{ mV/decade}}$ at $300\text{ K}$. Because $SS$ cannot drop below $60\text{ mV/dec}$, reducing $V_{th}$ causes catastrophic exponential growth in static standby leakage power ($P_{static} = V_{DD} \cdot I_{off}$)!
                </div>

                <h3>3. Drain-Induced Barrier Lowering (DIBL)</h3>
                <p>As channel length $L$ shrinks below $100\text{ nm}$, the drain electric field penetrates deep into the channel, pulling down the source-channel potential barrier and lowering the effective threshold voltage:</p>
                <div class="formula-box">
                    $$\text{DIBL} = -\frac{\Delta V_{th}}{\Delta V_{DS}} = -\frac{V_{th}(V_{DS,high}) - V_{th}(V_{DS,low})}{V_{DS,high} - V_{DS,low}} \quad [\text{mV/V}]$$
                </div>
            </div>

            <!-- Lab: Subthreshold Swing & Leakage Calculator -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#128300; Subthreshold &amp; DIBL Solver</span>
                    <span class="lab-badge">Level 4 Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Simulate subthreshold swing, off-state leakage current $I_{off}$, and DIBL threshold shift across temperatures.</p>

                <div class="lab-ctrl-group">
                    <label><span>Substrate Temperature ($T$):</span> <strong id="colTempVal">300 K (27&deg;C)</strong></label>
                    <input type="range" id="colTempSlider" min="200" max="420" step="10" value="300" oninput="updateColLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Capacitance Ratio ($C_d / C_{ox}$):</span> <strong id="colCdCoxVal">0.25</strong></label>
                    <input type="range" id="colCdCoxSlider" min="0.05" max="0.60" step="0.05" value="0.25" oninput="updateColLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>DIBL Parameter:</span> <strong id="colDiblVal">80 mV/V</strong></label>
                    <input type="range" id="colDiblSlider" min="20" max="180" step="10" value="80" oninput="updateColLab()">
                </div>

                <div class="lab-display">
                    <div class="lab-row"><span>Thermal Voltage ($V_t = k_B T/q$):</span> <span id="colVt">25.85 mV</span></div>
                    <div class="lab-row"><span>Subthreshold Swing ($SS$):</span> <span id="colSS" style="color:#38bdf8;font-size:1.15rem;font-weight:800;">74.4 mV/dec</span></div>
                    <div class="lab-row"><span>$I_{on} / I_{off}$ Ratio ($V_{DD} = 0.75\text{V}$):</span> <span id="colIonIoff">1.22 &times; 10<sup>10</sup></span></div>
                    <div class="lab-row"><span>DIBL $V_{th}$ Shift at $V_{DD} = 0.75\text{V}$:</span> <span id="colDeltaVth" style="color:#f59e0b;">-60.0 mV</span></div>
                </div>
            </div>
        </div>

        <!-- Level 4 Quiz -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127919; Level 4 Knowledge Check: Short-Channel Physics</div>
                <div class="quiz-score-badge" id="colScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="col1">
                <div class="question-text">1. What is the theoretical minimum Subthreshold Swing ($SS$) for any conventional planar MOSFET operating at room temperature ($T = 300\text{ K}$)?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('col1', 0, false)">A) Exactly 0.0 mV/dec</button>
                    <button class="option-btn" onclick="checkQuiz('col1', 1, false)">B) Approximately 25.9 mV/dec</button>
                    <button class="option-btn" onclick="checkQuiz('col1', 2, true)">C) Approximately 59.6 &asymp; 60 mV/decade (The Boltzmann limit)</button>
                    <button class="option-btn" onclick="checkQuiz('col1', 3, false)">D) 120 mV/decade</button>
                </div>
                <div class="explanation-box" id="expl-col1"></div>
            </div>

            <div class="question-block" data-q="col2">
                <div class="question-text">2. How does Drain-Induced Barrier Lowering (DIBL) degrade transistor performance as channel length is scaled down?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('col2', 0, true)">A) High drain voltage lowers the source injection barrier, causing $V_{th}$ roll-off and skyrocketing off-state leakage</button>
                    <button class="option-btn" onclick="checkQuiz('col2', 1, false)">B) It prevents electrons from entering the source</button>
                    <button class="option-btn" onclick="checkQuiz('col2', 2, false)">C) It increases the gate dielectric physical thickness</button>
                    <button class="option-btn" onclick="checkQuiz('col2', 3, false)">D) It converts the semiconductor into an insulator</button>
                </div>
                <div class="explanation-box" id="expl-col2"></div>
            </div>

            <div class="question-block" data-q="col3">
                <div class="question-text">3. In subthreshold conduction ($V_{GS} < V_{th}$), what is the dominant physical transport mechanism moving electrons from source to drain?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('col3', 0, false)">A) High-field drift under velocity saturation</button>
                    <button class="option-btn" onclick="checkQuiz('col3', 1, true)">B) Thermal carrier diffusion across the potential barrier</button>
                    <button class="option-btn" onclick="checkQuiz('col3', 2, false)">C) Avalanche impact ionization breakdown</button>
                    <button class="option-btn" onclick="checkQuiz('col3', 3, false)">D) Superconducting Cooper-pair tunneling</button>
                </div>
                <div class="explanation-box" id="expl-col3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" onclick="switchLevel('master')">Advance to Level 5 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-college">
                <h4>Short-Channel Physicist Certified!</h4>
                <p>Brilliant! You understand subthreshold swing, DIBL, and the Boltzmann tyranny governing device scaling!</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="college_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('college')">Claim Level 4 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= LEVEL 5: MASTER'S DEGREE ================= -->
    <section id="level-master" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 5 &middot; Master's Degree (Advanced VLSI Devices)</span>
            <h2 class="level-title">3D Transistors: Tri-Gate FinFETs &amp; GAAFET Nanosheets</h2>
            <p class="level-subtitle">Transition from 2D planar channels to 3D vertical architectures: electrostatic encirclement, fin width quantization, and Gate-All-Around (GAA) horizontally stacked nanosheets.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. The Collapse of Planar MOSFETs at 20nm</h3>
                <p>Below $20\text{ nm}$, planar MOSFETs suffered catastrophic short-channel effects because the gate was on only one side of the channel. Drain electric field lines penetrated through the deep substrate, bypassing the gate.</p>
                <p>The solution was to elevate the channel into a thin, 3D vertical silicon "fin" wrapped on three sides by the gate electrode: the <strong>FinFET (Tri-Gate Transistor)</strong>.</p>

                <h3>2. FinFET Effective Width ($W_{eff}$) Quantization</h3>
                <p>Because the gate wraps the top and two sidewalls of the fin, the effective conduction width per fin is strictly quantized:</p>
                <div class="formula-box">
                    $$W_{eff,\text{fin}} = 2 \cdot H_{fin} + W_{fin}$$
                </div>
                <p>Circuit designers can no longer arbitrarily widen a transistor to increase drive current. Current can only be scaled in discrete integer steps ($1\text{ fin}, 2\text{ fins}, 3\text{ fins}$).</p>

                <h3>3. Gate-All-Around (GAA) Nanosheet Architecture (3nm &amp; 2nm)</h3>
                <p>At $3\text{ nm}$, even FinFET sidewalls leak. The industry transitioned to <strong>Gate-All-Around (GAA) Nanosheets</strong>, where horizontally stacked nanosheets are suspended, allowing the gate dielectric and metal to wrap completely around all 4 sides of each sheet:</p>
                <div class="formula-box">
                    $$W_{eff,\text{GAA}} = 2 \cdot N_{sheets} \cdot (W_{ns} + T_{ns})$$
                </div>
                <div class="callout-box">
                    <strong>GAA Advantage:</strong> Nanosheet width ($W_{ns}$) can be varied continuously during layout, restoring continuous drive current tuning while maximizing channel volume per footprint!
                </div>
            </div>

            <!-- Lab: FinFET vs GAA Drive Current Solver -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#128302; FinFET vs GAA $W_{eff}$ Lab</span>
                    <span class="lab-badge">Level 5 Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Calculate effective channel width $W_{eff}$ and total drive current $I_{on}$ for FinFET vs GAA nanosheet geometries.</p>

                <div class="lab-ctrl-group">
                    <label><span>Fin Height ($H_{fin}$):</span> <strong id="masHfinVal">50 nm</strong></label>
                    <input type="range" id="masHfinSlider" min="30" max="75" step="5" value="50" oninput="updateMasLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Number of Nanosheets ($N$):</span> <strong id="masNumSheetsVal">3 sheets</strong></label>
                    <input type="range" id="masNumSheetsSlider" min="2" max="5" step="1" value="3" oninput="updateMasLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Nanosheet Width ($W_{ns}$):</span> <strong id="masWnsVal">40 nm</strong></label>
                    <input type="range" id="masWnsSlider" min="20" max="60" step="5" value="40" oninput="updateMasLab()">
                </div>

                <div class="lab-display">
                    <div class="lab-row"><span>FinFET $W_{eff}$ (2-fin cell):</span> <span id="masWeffFin">214 nm</span></div>
                    <div class="lab-row"><span>GAAFET $W_{eff}$ ($N$ sheets):</span> <span id="masWeffGAA" style="color:#8fd400;font-weight:800;">270 nm</span></div>
                    <div class="lab-row"><span>GAA Drive Current Gain:</span> <span id="masGain" style="color:#38bdf8;font-size:1.15rem;font-weight:800;">+26.2%</span></div>
                    <div class="lab-row"><span>DIBL Suppression Factor:</span> <span id="masDiblSup">&gt; 35% improvement</span></div>
                </div>
            </div>
        </div>

        <!-- Level 5 Quiz -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127919; Level 5 Knowledge Check: 3D FinFETs &amp; GAA Nanosheets</div>
                <div class="quiz-score-badge" id="masScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="mas1">
                <div class="question-text">1. Why is channel width ($W_{eff}$) quantized in standard FinFET standard cell libraries?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mas1', 0, false)">A) The lithography tool can only print squares</button>
                    <button class="option-btn" onclick="checkQuiz('mas1', 1, true)">B) Each fin has a fixed 3D height $H_{fin}$, so width can only be increased in discrete integer fin increments ($2H_{fin} + W_{fin}$)</button>
                    <button class="option-btn" onclick="checkQuiz('mas1', 2, false)">C) FinFETs cannot conduct current on their sidewalls</button>
                    <button class="option-btn" onclick="checkQuiz('mas1', 3, false)">D) Chemical-mechanical polishing forbids variable widths</button>
                </div>
                <div class="explanation-box" id="expl-mas1"></div>
            </div>

            <div class="question-block" data-q="mas2">
                <div class="question-text">2. What key architectural advantage drove the semiconductor industry from FinFETs to Gate-All-Around (GAA) nanosheets at sub-3nm nodes?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mas2', 0, true)">A) 4-sided gate encirclement suppresses drain field leakage, and sheet width $W_{ns}$ can be continuously tuned for flexible drive current</button>
                    <button class="option-btn" onclick="checkQuiz('mas2', 1, false)">B) GAA nanosheets eliminate the need for gate dielectric materials</button>
                    <button class="option-btn" onclick="checkQuiz('mas2', 2, false)">C) GAA nanosheets operate without source or drain contacts</button>
                    <button class="option-btn" onclick="checkQuiz('mas2', 3, false)">D) GAA completely eliminates parasitic capacitances</button>
                </div>
                <div class="explanation-box" id="expl-mas2"></div>
            </div>

            <div class="question-block" data-q="mas3">
                <div class="question-text">3. For an $N$-stack GAA nanosheet with sheet width $W_{ns}$ and thickness $T_{ns}$, what is the total effective channel width $W_{eff}$?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mas3', 0, false)">A) $W_{eff} = N \cdot W_{ns}$</button>
                    <button class="option-btn" onclick="checkQuiz('mas3', 1, true)">B) $W_{eff} = 2N(W_{ns} + T_{ns})$</button>
                    <button class="option-btn" onclick="checkQuiz('mas3', 2, false)">C) $W_{eff} = N(W_{ns}^2 + T_{ns}^2)$</button>
                    <button class="option-btn" onclick="checkQuiz('mas3', 3, false)">D) $W_{eff} = \sqrt{N \cdot W_{ns} \cdot T_{ns}}$</button>
                </div>
                <div class="explanation-box" id="expl-mas3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" onclick="switchLevel('phd')">Advance to Level 6 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-master">
                <h4>3D Transistor Architect Certified!</h4>
                <p>Phenomenal! You understand fin quantization, tri-gate electrostatics, and GAA nanosheet drive scaling!</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="master_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('master')">Claim Level 5 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= LEVEL 6: PHD & POST-DOC ================= -->
    <section id="level-phd" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 6 &middot; PhD &amp; Post-Doctoral Researcher</span>
            <h2 class="level-title">Beyond-CMOS: CFETs, Steep-Slope Switches &amp; 2D Channels</h2>
            <p class="level-subtitle">Explore 3D Complementary FET (CFET) vertical stacking, Negative Capacitance FETs (NC-FET), Tunneling FETs (TFET), and 2D TMD channel scaling.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. Monolithic Complementary FET (CFET)</h3>
                <p>Even with GAA nanosheets, standard cell area scaling is blocked by the horizontal separation distance between nFET and pFET. The <strong>Complementary FET (CFET)</strong> solves this by folding the pFET directly beneath (or on top of) the nFET in 3D space:</p>
                <div class="formula-box">
                    $$\text{Standard Cell Track Height Reduction:}\quad 6\text{T} / 5\text{T} \longrightarrow 3\text{T} / 4\text{T} \quad (\approx 40-50\%\text{ Area Reduction})$$
                </div>
                <p>CFET requires sequential or monolithic 3D epitaxy, high aspect-ratio middle-of-line (MOL) contacting, and Backside Power Delivery Networks (BSPDN) to power both top and bottom devices.</p>

                <h3>2. Breaking the Boltzmann Tyranny: Steep-Slope Switches</h3>
                <p>Conventional thermal injection is bounded by $SS \ge 60\text{ mV/dec}$. Two breakthrough device mechanisms break this boundary:</p>
                <ul>
                    <li><strong>Negative Capacitance FET (NC-FET):</strong> Incorporates a ferroelectric dielectric layer ($Hf_{x}Zr_{1-x}O_2$) undergoing Landau-Khalatnikov polarization switching. The effective negative capacitance provides internal voltage amplification ($A_v = \partial V_s / \partial V_g > 1$), yielding $SS < 60\text{ mV/dec}$!</li>
                    <li><strong>Band-to-Band Tunnel FET (TFET):</strong> Uses quantum mechanical tunneling across a reverse-biased p-i-n heterojunction to inject only cold electrons, filtering out the high-energy thermal tail:
                        $$I_{BTBT} \propto \exp\left( -\frac{4\sqrt{2 m^*} E_g^{3/2}}{3 q \hbar \mathcal{E}} \right)$$
                    </li>
                </ul>

                <h3>3. 2D Transition Metal Dichalcogenide (TMD) Channels</h3>
                <p>When silicon nanosheets are thinned below $3\text{ nm}$, surface roughness scattering degrades carrier mobility. Monolayer 2D crystals like $MoS_2$ and $WS_2$ have atomically pristine van der Waals surfaces with zero dangling bonds and an electrostatic screening length $\lambda < 1\text{ nm}$, enabling gate lengths down to $1\text{ nm}$.</p>
            </div>

            <!-- Lab: Steep-Slope & CFET Area Solver -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#129514; Beyond-CMOS Device Lab</span>
                    <span class="lab-badge">Level 6 Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Model internal voltage gain $A_v$ in ferroelectric NC-FETs and standard cell area savings from 3D CFET vertical integration.</p>

                <div class="lab-ctrl-group">
                    <label><span>Ferroelectric Thickness ($t_{FE}$):</span> <strong id="phdFeThickVal">3.5 nm</strong></label>
                    <input type="range" id="phdFeThickSlider" min="1.0" max="6.0" step="0.5" value="3.5" oninput="updatePhdLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Standard Cell Baseline:</span> <strong id="phdTrackVal">5.0T (FinFET/GAA)</strong></label>
                    <input type="range" id="phdTrackSlider" min="4.0" max="6.0" step="0.5" value="5.0" oninput="updatePhdLab()">
                </div>

                <div class="lab-display">
                    <div class="lab-row"><span>Internal NC Voltage Gain ($A_v$):</span> <span id="phdGain" style="color:#8fd400;font-weight:800;">1.34 &times;</span></div>
                    <div class="lab-row"><span>Steep Subthreshold Swing ($SS_{NC}$):</span> <span id="phdSS" style="color:#38bdf8;font-size:1.15rem;font-weight:800;">44.8 mV/dec</span></div>
                    <div class="lab-row"><span>CFET Standard Cell Height:</span> <span id="phdCfetHeight">3.0 Tracks</span></div>
                    <div class="lab-row"><span>Silicon Area Footprint Savings:</span> <span id="phdAreaSavings" style="color:#f59e0b;font-weight:800;">-40.0%</span></div>
                </div>
            </div>
        </div>

        <!-- Level 6 Quiz -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127919; Level 6 Knowledge Check: Beyond-CMOS Devices</div>
                <div class="quiz-score-badge" id="phdScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="phd1">
                <div class="question-text">1. How does a monolithic Complementary FET (CFET) collapse standard cell area by 40-50% compared to standard GAA nanosheets?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('phd1', 0, false)">A) By eliminating all source and drain contacts</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 1, true)">B) By stacking the nFET directly above (or below) the pFET vertically in 3D, eliminating horizontal n-to-p cell spacing</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 2, false)">C) By removing the gate dielectric</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 3, false)">D) By running clock frequencies at 50 GHz</button>
                </div>
                <div class="explanation-box" id="expl-phd1"></div>
            </div>

            <div class="question-block" data-q="phd2">
                <div class="question-text">2. What physical mechanism enables a Ferroelectric Negative Capacitance FET (NC-FET) to achieve sub-60mV/dec subthreshold swing at room temperature?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('phd2', 0, true)">A) Transient ferroelectric polarization switching creates negative differential capacitance, amplifying surface potential ($A_v = \partial \psi_s / \partial V_g > 1$)</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 1, false)">B) Thermionic electron emission over a Schottky barrier</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 2, false)">C) Heating the transistor to 1000 Kelvin</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 3, false)">D) Superconducting flux quantization</button>
                </div>
                <div class="explanation-box" id="expl-phd2"></div>
            </div>

            <div class="question-block" data-q="phd3">
                <div class="question-text">3. Why do 2D transition metal dichalcogenide (TMD) monolayers ($MoS_2, WS_2$) maintain superior mobility compared to sub-2nm ultra-thin-body silicon?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('phd3', 0, false)">A) They are metallic conductors with zero bandgap</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 1, true)">B) Their atomically thin van der Waals surfaces are chemically inert with zero dangling bonds, suppressing interfacial roughness scattering</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 2, false)">C) They emit photons to propel electrons faster</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 3, false)">D) They have infinite effective mass</button>
                </div>
                <div class="explanation-box" id="expl-phd3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <button class="cert-btn" onclick="switchLevel('pro')">Advance to Level 7 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-phd">
                <h4>Beyond-CMOS Research Fellow Certified!</h4>
                <p>Incredible! You have conquered steep-slope mechanics, 3D CFET integration, and 2D quantum channels!</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="phd_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('phd')">Claim Level 6 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= LEVEL 7: INDUSTRY PROFESSIONAL ================= -->
    <section id="level-pro" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 7 &middot; Commercial Foundry &amp; Fab Professional</span>
            <h2 class="level-title">Foundry Device Reliability, PVT Corners &amp; Qualification</h2>
            <p class="level-subtitle">Sign-off device reliability models: Hot-Carrier Injection (HCI), Bias Temperature Instability (BTI), Time-Dependent Dielectric Breakdown (TDDB), PVT corners, and BSIM-CMG PDK verification.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. Device Degradation Mechanisms</h3>
                <p>Commercial foundries qualify silicon transistors for a 10-year operating life ($100{,}000\text{ hours}$) across industrial temperature ranges ($-40^\circ\text{C}$ to $+125^\circ\text{C}$). Over lifetime, three primary degradation physics dominate:</p>
                <ul>
                    <li><strong>Negative Bias Temperature Instability (NBTI):</strong> In pFETs under high negative gate bias and elevated temperature, Si-H bonds at the dielectric interface dissociate. Trapped positive charges cause threshold voltage shift:
                        $$\Delta V_{th}(t) = A \cdot \exp\left( \frac{\mathcal{E}_{ox}}{\mathcal{E}_0} \right) \cdot \exp\left( -\frac{E_a}{k_B T} \right) \cdot t^n \quad (n \approx 0.16 - 0.25)$$
                    </li>
                    <li><strong>Hot-Carrier Injection (HCI):</strong> High lateral drain electric fields accelerate channel electrons into "hot carriers" that generate electron-hole pairs via impact ionization, damaging gate dielectrics near the drain pin.</li>
                    <li><strong>Time-Dependent Dielectric Breakdown (TDDB):</strong> Continuous electric field stress forms conductive percolation pathways across the gate insulator until hard dielectric breakdown occurs.</li>
                </ul>

                <h3>2. Process-Voltage-Temperature (PVT) Sign-off Corners</h3>
                <p>Foundry PDKs characterize statistical device variability using 5 classic process corners:</p>
                <div class="formula-box">
                    $$\text{Corners:}\quad \text{TT (Typical-Typical)}, \quad \text{FF (Fast-Fast)}, \quad \text{SS (Slow-Slow)}, \quad \text{FS}, \quad \text{SF}$$
                </div>
                <p>Slow-Slow (SS) at low $V_{DD}$ and high temperature sets minimum frequency ($f_{MAX}$ setup timing), while Fast-Fast (FF) at high $V_{DD}$ and sub-zero temperature governs race conditions (hold time violations) and peak thermal dissipation.</p>

                <h3>3. BSIM-CMG Compact Modeling</h3>
                <p>Modern commercial SPICE simulations utilize the <strong>BSIM-CMG (Compact Model Coalition)</strong> surface-potential-based model, capturing multi-gate quantum mechanical volume inversion, parasitics, and stress effects with high numerical convergence.</p>
            </div>

            <!-- Lab: Device Reliability & Wearout Calculator -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#127981; Foundry Reliability &amp; Aging Lab</span>
                    <span class="lab-badge">Sign-off Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Calculate NBTI $\Delta V_{th}$ aging shift, frequency degradation ($\Delta f/f$), and 10-year TDDB lifetime margins.</p>

                <div class="lab-ctrl-group">
                    <label><span>Operating Temperature ($T_j$):</span> <strong id="proTempVal">105 &deg;C (378 K)</strong></label>
                    <input type="range" id="proTempSlider" min="25" max="150" step="5" value="105" oninput="updateProLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Gate Oxide Electric Field ($E_{ox}$):</span> <strong id="proEoxVal">4.5 MV/cm</strong></label>
                    <input type="range" id="proEoxSlider" min="2.0" max="6.5" step="0.25" value="4.5" oninput="updateProLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Operation Time ($t$):</span> <strong id="proTimeVal">10 Years (87,600 hrs)</strong></label>
                    <input type="range" id="proTimeSlider" min="1" max="15" step="1" value="10" oninput="updateProLab()">
                </div>

                <div class="lab-display">
                    <div class="lab-row"><span>NBTI Threshold Shift ($\Delta V_{th}$):</span> <span id="proDeltaVth" style="color:#f59e0b;font-weight:800;">+38.4 mV</span></div>
                    <div class="lab-row"><span>Circuit Frequency Degradation ($\Delta f$):</span> <span id="proFreqLoss" style="color:#ef4444;font-weight:800;">-8.2%</span></div>
                    <div class="lab-row"><span>TDDB Lifetime Safety Factor:</span> <span id="proTddbFactor" style="color:#8fd400;font-weight:800;">3.8 &times; (Passes 10-Year)</span></div>
                    <div class="lab-row"><span>Tapeout Reliability Verdict:</span> <span id="proVerdict" style="color:#38bdf8;font-weight:800;">QUALIFIED &middot; SIGN-OFF CLEAN</span></div>
                </div>
            </div>
        </div>

        <!-- Level 7 Quiz -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127919; Level 7 Knowledge Check: Foundry Device Reliability</div>
                <div class="quiz-score-badge" id="proScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="pro1">
                <div class="question-text">1. In deep submicron pMOSFETs, how does Negative Bias Temperature Instability (NBTI) physically degrade device parameters over time?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('pro1', 0, false)">A) It evaporates the metal drain contacts</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 1, true)">B) High negative electric field and heat break Si-H bonds at the dielectric interface, generating positive interface traps that shift $V_{th}$ and degrade drive current</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 2, false)">C) It causes the silicon substrate to crystallize into diamond</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 3, false)">D) It makes the gate turn into a superconductor</button>
                </div>
                <div class="explanation-box" id="expl-pro1"></div>
            </div>

            <div class="question-block" data-q="pro2">
                <div class="question-text">2. Which PVT simulation corner combination typically dictates the worst-case setup timing ($f_{MAX}$) constraint during digital ASIC sign-off?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('pro2', 0, true)">A) Slow-Slow (SS) process, Minimum $V_{DD}$ supply voltage, Maximum junction temperature ($125^\circ\text{C}$)</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 1, false)">B) Fast-Fast (FF) process, Maximum $V_{DD}$, Sub-zero temperature ($-40^\circ\text{C}$)</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 2, false)">C) Typical-Typical (TT) at room temperature with zero load</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 3, false)">D) Fast-Slow (FS) with infinite clock frequency</button>
                </div>
                <div class="explanation-box" id="expl-pro2"></div>
            </div>

            <div class="question-block" data-q="pro3">
                <div class="question-text">3. What is the internationally standardized compact model used by commercial foundries (TSMC, Samsung, Intel) for multi-gate FinFET and GAA transistor SPICE simulations?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('pro3', 0, false)">A) SPICE Level 1 (Shichman-Hodges model)</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 1, true)">B) BSIM-CMG (Common Multi-Gate)</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 2, false)">C) Ebers-Moll BJT equation</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 3, false)">D) Ohm's Law resistor array</button>
                </div>
                <div class="explanation-box" id="expl-pro3"></div>
            </div>

            <div style="text-align:center;margin:28px 0;">
                <a href="/request-assessment/" class="cert-btn" style="display:inline-block;margin-top:10px;">Request Architecture &amp; Tapeout Assessment &rarr;</a>
            </div>

            <div class="cert-banner" id="badge-pro">
                <h4>Distinguished Semiconductor Device Fellow!</h4>
                <p>Exceptional mastery! You have completed the entire CFS Device curriculum from Level 1 to Foundry Sign-off!</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="pro_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('pro')">Claim Level 7 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

</main>

<!-- Footer -->
<footer class="footer">
    <div style="margin-bottom:1rem;">
        <a href="/">CFS Platform</a> &bull;
        <a href="/materials.php">Materials</a> &bull;
        <a href="/devices.php">Device</a> &bull;
        <a href="/chipdesign.php">Chip Design</a> &bull;
        <a href="/wafermanufacturing.php">Wafer Manufacturing</a> &bull;
        <a href="/sandstosilicon.php">From Sands to Silicon</a> &bull;
        <a href="/infrastructure.php">Infrastructure</a> &bull;
        <a href="/ai.php">AI</a> &bull;
        <a href="/llm.php">LLM</a> &bull;
        <a href="/applications.php">Applications</a> &bull;
        <a href="/agentplatform.php">Agent Platform</a> &bull;
        <a href="/transistor.php">Transistor Simulator</a> &bull;
        <a href="/power.php">Power Budget</a> &bull;
        <a href="/glossary.php">Technical Glossary</a> &bull;
        <a href="/request-assessment/">Engineering Assessment</a>
    </div>
    <p>&copy; 2026 Chip Foundry Services. All rights reserved. Open-access semiconductor engineering &amp; workforce development.</p>
</footer>

<!-- Interactive Labs & Quiz Logic -->
<script>
// Level Tab Switching
function switchLevel(levelKey) {
    document.querySelectorAll('.level-section').forEach(sec => sec.classList.remove('active'));
    document.querySelectorAll('.level-tab-btn').forEach(btn => btn.classList.remove('active'));

    const targetSec = document.getElementById('level-' + levelKey);
    if (targetSec) targetSec.classList.add('active');

    const activeBtn = Array.from(document.querySelectorAll('.level-tab-btn')).find(b => b.getAttribute('onclick').includes(levelKey));
    if (activeBtn) activeBtn.classList.add('active');

    window.scrollTo({ top: 120, behavior: 'smooth' });
}

// Level 1 Lab: Kids Switch
let elemSwitchOn = true;
function toggleElemSwitch() {
    elemSwitchOn = !elemSwitchOn;
    const btn = document.getElementById('elemToggleBtn');
    const status = document.getElementById('elemSwitchStatus');
    if (elemSwitchOn) {
        btn.innerText = "Flip Switch (Turn OFF)";
        btn.style.background = "#76b900";
        status.innerText = "ON (Closed)";
        status.style.color = "#8fd400";
    } else {
        btn.innerText = "Flip Switch (Turn ON)";
        btn.style.background = "#3a3a3a";
        status.innerText = "OFF (Open)";
        status.style.color = "#ef4444";
    }
    updateElemLab();
}

function updateElemLab() {
    const volts = parseFloat(document.getElementById('elemVoltsSlider').value);
    document.getElementById('elemVoltsVal').innerText = volts.toFixed(1) + " V";

    const state = document.getElementById('elemCircuitState');
    const led = document.getElementById('elemLedStatus');
    const binary = document.getElementById('elemBinaryCode');
    const speed = document.getElementById('elemSpeed');

    if (!elemSwitchOn || volts === 0) {
        state.innerText = "Current Blocked (OFF)";
        state.style.color = "#ef4444";
        led.innerHTML = "&#9899; Light Bulb Dark (No light)";
        led.style.color = "#a3a3a3";
        binary.innerText = "0";
        binary.style.color = "#a3a3a3";
        speed.innerText = "Zero Current (0 flips/sec)";
    } else {
        state.innerText = "Current Flowing (ON)";
        state.style.color = "#8fd400";
        const brightness = volts > 3 ? "Super Brilliant Emerald Green!" : "Glowing Bright Green!";
        led.innerHTML = "&#128161; " + brightness;
        led.style.color = "#8fd400";
        binary.innerText = "1";
        binary.style.color = "#38bdf8";
        speed.innerText = (volts * 0.8).toFixed(1) + " billion flips/sec";
    }
}

// Level 2 Lab: Diode I-V
function updateMidLab() {
    const vd = parseFloat(document.getElementById('midBiasSlider').value);
    const isVal_pA = parseFloat(document.getElementById('midIsSlider').value);
    document.getElementById('midBiasVal').innerText = (vd >= 0 ? "+" : "") + vd.toFixed(2) + " V";
    document.getElementById('midIsVal').innerText = isVal_pA.toFixed(1) + " pA (10⁻¹² A)";

    const Is = isVal_pA * 1e-12;
    const Vt = 0.02585; // 25.85 mV at 300K
    let id_amps = 0;
    if (vd < 0) {
        id_amps = -Is;
    } else {
        id_amps = Is * (Math.exp(Math.min(vd / Vt, 28)) - 1);
    }

    let currentStr = "";
    if (Math.abs(id_amps) < 1e-6) {
        currentStr = (id_amps * 1e12).toFixed(1) + " pA";
    } else if (Math.abs(id_amps) < 1e-3) {
        currentStr = (id_amps * 1e6).toFixed(1) + " µA";
    } else {
        currentStr = (id_amps * 1e3).toFixed(1) + " mA";
    }

    document.getElementById('midCurrent').innerText = currentStr;

    const stateEl = document.getElementById('midState');
    const deplEl = document.getElementById('midDepletion');
    const rdEl = document.getElementById('midResist');

    if (vd < -0.1) {
        stateEl.innerText = "Reverse Bias Blocking";
        stateEl.style.color = "#ef4444";
        deplEl.innerText = "Widened (" + (1.2 + Math.abs(vd)*0.4).toFixed(2) + " µm)";
        rdEl.innerText = "> 100 MΩ";
    } else if (vd < 0.6) {
        stateEl.innerText = "Sub-Threshold Barrier";
        stateEl.style.color = "#f59e0b";
        deplEl.innerText = "Medium Depletion";
        rdEl.innerText = "~ 50 kΩ";
    } else {
        stateEl.innerText = "Forward Conduction (ON)";
        stateEl.style.color = "#8fd400";
        deplEl.innerText = "Collapsed / Narrow (< 0.1 µm)";
        const rd = Math.max(0.2, (Vt / Math.max(id_amps, 1e-6)));
        rdEl.innerText = rd.toFixed(2) + " Ω";
    }
}

// Level 3 Lab: MOSFET Family of Curves
function updateHighLab() {
    const vgs = parseFloat(document.getElementById('highVgsSlider').value);
    const vds = parseFloat(document.getElementById('highVdsSlider').value);
    const vth = parseFloat(document.getElementById('highVthSlider').value);
    const wl = parseFloat(document.getElementById('highWlSlider').value);

    document.getElementById('highVgsVal').innerText = vgs.toFixed(2) + " V";
    document.getElementById('highVdsVal').innerText = vds.toFixed(2) + " V";
    document.getElementById('highVthVal').innerText = vth.toFixed(2) + " V";
    document.getElementById('highWlVal').innerText = wl.toFixed(0);

    const vov = vgs - vth;
    document.getElementById('highVov').innerText = (vov > 0 ? "+" : "") + vov.toFixed(2) + " V";

    const regimeEl = document.getElementById('highRegime');
    const idEl = document.getElementById('highId');
    const gmEl = document.getElementById('highGm');

    const uCox = 0.4; // mA/V^2
    let id_mA = 0;
    let gm_mS = 0;

    if (vov <= 0) {
        regimeEl.innerText = "Cutoff / Subthreshold (OFF)";
        regimeEl.style.color = "#ef4444";
        id_mA = 0.0001;
        gm_mS = 0;
    } else if (vds < vov) {
        regimeEl.innerText = "Linear / Triode Region";
        regimeEl.style.color = "#38bdf8";
        id_mA = uCox * wl * (vov * vds - 0.5 * vds * vds);
        gm_mS = uCox * wl * vds;
    } else {
        regimeEl.innerText = "Saturation (Pinch-off)";
        regimeEl.style.color = "#8fd400";
        id_mA = 0.5 * uCox * wl * vov * vov * (1 + 0.05 * vds);
        gm_mS = uCox * wl * vov;
    }

    idEl.innerText = id_mA.toFixed(2) + " mA";
    gmEl.innerText = gm_mS.toFixed(2) + " mS";
}

// Level 4 Lab: Subthreshold & DIBL
function updateColLab() {
    const tempK = parseFloat(document.getElementById('colTempSlider').value);
    const cd_cox = parseFloat(document.getElementById('colCdCoxSlider').value);
    const dibl = parseFloat(document.getElementById('colDiblSlider').value);

    document.getElementById('colTempVal').innerText = tempK.toFixed(0) + " K (" + (tempK - 273.15).toFixed(0) + "°C)";
    document.getElementById('colCdCoxVal').innerText = cd_cox.toFixed(2);
    document.getElementById('colDiblVal').innerText = dibl.toFixed(0) + " mV/V";

    const kB = 8.617333e-5; // eV/K
    const Vt_mV = kB * tempK * 1000;
    document.getElementById('colVt').innerText = Vt_mV.toFixed(2) + " mV";

    const SS = Math.LN10 * Vt_mV * (1 + cd_cox);
    document.getElementById('colSS').innerText = SS.toFixed(1) + " mV/dec";

    const vdd = 0.75;
    const ion_ioff = Math.pow(10, (vdd * 1000) / SS);
    document.getElementById('colIonIoff').innerHTML = ion_ioff.toExponential(2).replace('e+', ' &times; 10<sup>') + '</sup>';

    const deltaVth = -dibl * vdd;
    document.getElementById('colDeltaVth').innerText = deltaVth.toFixed(1) + " mV";
}

// Level 5 Lab: FinFET vs GAA
function updateMasLab() {
    const hfin = parseFloat(document.getElementById('masHfinSlider').value);
    const nSheets = parseInt(document.getElementById('masNumSheetsSlider').value, 10);
    const wns = parseFloat(document.getElementById('masWnsSlider').value);

    document.getElementById('masHfinVal').innerText = hfin.toFixed(0) + " nm";
    document.getElementById('masNumSheetsVal').innerText = nSheets + " sheets";
    document.getElementById('masWnsVal').innerText = wns.toFixed(0) + " nm";

    const wfin = 7; // nm
    const tns = 5;  // nm thickness

    // 2-fin FinFET
    const weff_fin = 2 * (2 * hfin + wfin);
    // GAA Nanosheets
    const weff_gaa = 2 * nSheets * (wns + tns);

    document.getElementById('masWeffFin').innerText = weff_fin.toFixed(0) + " nm";
    document.getElementById('masWeffGAA').innerText = weff_gaa.toFixed(0) + " nm";

    const gain = ((weff_gaa - weff_fin) / weff_fin) * 100;
    const gainEl = document.getElementById('masGain');
    gainEl.innerText = (gain >= 0 ? "+" : "") + gain.toFixed(1) + "%";
    gainEl.style.color = gain >= 0 ? "#8fd400" : "#ef4444";
}

// Level 6 Lab: Beyond-CMOS
function updatePhdLab() {
    const tfe = parseFloat(document.getElementById('phdFeThickSlider').value);
    const track = parseFloat(document.getElementById('phdTrackSlider').value);

    document.getElementById('phdFeThickVal').innerText = tfe.toFixed(1) + " nm";
    document.getElementById('phdTrackVal').innerText = track.toFixed(1) + "T (FinFET/GAA)";

    // NC Gain
    const gain = 1 + (tfe * 0.098);
    document.getElementById('phdGain').innerText = gain.toFixed(2) + " ×";

    const ss_nc = 60 / gain;
    document.getElementById('phdSS').innerText = ss_nc.toFixed(1) + " mV/dec";

    const cfetH = 3.0; // tracks
    document.getElementById('phdCfetHeight').innerText = cfetH.toFixed(1) + " Tracks";

    const areaSavings = ((cfetH - track) / track) * 100;
    document.getElementById('phdAreaSavings').innerText = areaSavings.toFixed(1) + "%";
}

// Level 7 Lab: Industry Reliability
function updateProLab() {
    const tj = parseFloat(document.getElementById('proTempSlider').value);
    const eox = parseFloat(document.getElementById('proEoxSlider').value);
    const yrs = parseFloat(document.getElementById('proTimeSlider').value);

    document.getElementById('proTempVal').innerText = tj.toFixed(0) + " °C (" + (tj + 273.15).toFixed(0) + " K)";
    document.getElementById('proEoxVal').innerText = eox.toFixed(2) + " MV/cm";
    document.getElementById('proTimeVal').innerText = yrs.toFixed(0) + " Years (" + (yrs * 8760).toLocaleString() + " hrs)";

    const T_kelvin = tj + 273.15;
    // NBTI delta Vth model: Delta Vth = A * exp(Eox/E0) * exp(-Ea/kT) * t^n
    const deltaVth = 12 * Math.exp(eox / 5.0) * Math.exp(-0.08 / (8.617e-5 * T_kelvin)) * Math.pow(yrs, 0.2);
    document.getElementById('proDeltaVth').innerText = "+" + deltaVth.toFixed(1) + " mV";

    const freqLoss = -(deltaVth / 750) * 160;
    document.getElementById('proFreqLoss').innerText = freqLoss.toFixed(1) + "%";

    const tddbFactor = Math.max(1.1, 10 / Math.pow(eox / 3.0, 3.2));
    const factorEl = document.getElementById('proTddbFactor');
    factorEl.innerText = tddbFactor.toFixed(1) + " × (Passes 10-Yr)";

    const verdictEl = document.getElementById('proVerdict');
    if (deltaVth < 50 && tddbFactor >= 2.0) {
        verdictEl.innerText = "QUALIFIED · SIGN-OFF CLEAN";
        verdictEl.style.color = "#8fd400";
    } else {
        verdictEl.innerText = "MARGINAL · DERATING REQUIRED";
        verdictEl.style.color = "#f59e0b";
    }
}

// 21 Quiz Questions Explanations
const quizExplanations = {
    elem1: {
        true: "Correct! The foundational role of semiconductor switches in computer chips is to rapidly turn electric currents ON and OFF billions of times every second.",
        false: "Semiconductor switches act as microscopic electronic valves that rapidly turn electric currents ON and OFF to calculate binary code."
    },
    elem2: {
        true: "Correct! When current flows through an electronic switch, digital logic registers that conductive state as binary 1.",
        false: "In digital electronics, binary 1 represents ON (current flowing) and binary 0 represents OFF (current blocked)."
    },
    elem3: {
        true: "Correct! A diode acts as a one-way street for electric current. Connecting it in reverse blocks current flow completely.",
        false: "Diodes only conduct in the forward direction. Reverse bias expands the internal barrier and prevents current flow."
    },
    mid1: {
        true: "Correct! Silicon P-N junction diodes have an internal built-in barrier potential of approximately 0.7 V, which must be overcome by forward bias.",
        false: "At room temperature, standard silicon P-N junctions have an internal electrostatic barrier of approximately 0.7 Volts."
    },
    mid2: {
        true: "Spot on! The Gate terminal applies an electrostatic field across an insulator to turn the channel connection ON or OFF.",
        false: "The Gate terminal acts as the remote control knob; Source and Drain are the entry and exit terminals for charge carriers."
    },
    mid3: {
        true: "Correct! Reverse bias pulls mobile carriers away from the junction, widening the insulating depletion region and blocking current.",
        false: "Applying reverse voltage widens the depletion layer, increasing the potential barrier and preventing carrier transport."
    },
    high1: {
        true: "Correct! When V_DS >= V_GS - V_th, the inversion layer pinches off near the drain, transitioning the transistor into the current saturation regime.",
        false: "Saturation occurs when V_DS exceeds the gate overdrive (V_GS - V_th), causing the channel to pinch off at the drain side."
    },
    high2: {
        true: "Correct! In long-channel planar MOSFETs, saturation current scales quadratically as I_D = 0.5 * mu * C_ox * (W/L) * (V_GS - V_th)^2.",
        false: "In classic long-channel planar MOSFET theory, the saturation drain current is proportional to the square of the gate overdrive voltage."
    },
    high3: {
        true: "Correct! The gate dielectric provides physical DC insulation, allowing gate voltage to electrostatically induce a channel without drawing gate current.",
        false: "The gate dielectric insulates the gate electrode so it can modulate channel conductivity via pure electric fields without consuming static current."
    },
    col1: {
        true: "Correct! The Boltzmann tyranny sets a fundamental thermodynamic limit of SS >= ln(10) * (k_B T / q) ≈ 60 mV/decade at 300 K.",
        false: "Thermionic carrier emission over a barrier at 300 K dictates that subthreshold swing cannot drop below ln(10) * 25.85 mV ≈ 60 mV/decade."
    },
    col2: {
        true: "Correct! In short channels, the drain electric field lowers the source barrier, causing threshold voltage roll-off and exponential off-state leakage.",
        false: "DIBL occurs when high drain voltages electrostatically lower the source injection barrier, causing unwanted subthreshold leakage."
    },
    col3: {
        true: "Correct! In the subthreshold regime (V_GS < V_th), carriers lack drift momentum and move primarily via thermal diffusion across the potential barrier.",
        false: "Subthreshold current is a diffusion-dominated transport process, identical to minority carrier diffusion across a forward-biased diode."
    },
    mas1: {
        true: "Correct! Because each FinFET fin has a fixed vertical height H_fin, total channel width can only be increased in discrete steps (W_eff = 2H_fin + W_fin per fin).",
        false: "FinFET height is fixed during fab epitaxy and etch, meaning total width can only be incremented in integer multiples of fins."
    },
    mas2: {
        true: "Correct! GAA nanosheets provide 4-sided gate electrostatic encirclement, preventing drain field leakage while allowing continuous sheet width tuning.",
        false: "GAA nanosheets encircle all 4 sides of each channel, stopping short-channel leakage and restoring continuous width scaling for drive current."
    },
    mas3: {
        true: "Correct! Each nanosheet has two horizontal faces (2 * W_ns) and two vertical edges (2 * T_ns), yielding total W_eff = 2N(W_ns + T_ns).",
        false: "The total perimeter of N rectangular sheets wrapped on all 4 sides equals 2N(W_ns + T_ns)."
    },
    phd1: {
        true: "Correct! Monolithic CFET vertically stacks the nFET directly above (or below) the pFET in 3D, eliminating the horizontal keep-out zone and reducing track height from 6T/5T to 3T/4T.",
        false: "CFET stacks complementary nFET and pFET vertically in 3D space, eliminating the horizontal separation between n and p standard cell regions."
    },
    phd2: {
        true: "Correct! Transient negative differential capacitance in ferroelectric layers provides internal voltage amplification (A_v > 1), achieving SS < 60 mV/dec.",
        false: "Negative Capacitance FETs leverage ferroelectric polarization to amplify surface potential, overcoming the 60 mV/dec Boltzmann thermodynamic limit."
    },
    phd3: {
        true: "Correct! Monolayer 2D crystals have atomically flat van der Waals planes free of dangling bonds, preventing the catastrophic surface roughness scattering that afflicts sub-2nm silicon.",
        false: "Pristine 2D TMD monolayers have zero surface dangling bonds, eliminating the surface roughness scattering that degrades sub-2nm silicon nanosheets."
    },
    pro1: {
        true: "Correct! Negative Bias Temperature Instability (NBTI) breaks interfacial Si-H bonds under negative gate electric fields and heat, building up positive interface charge traps that shift V_th.",
        false: "NBTI is an electrochemical aging process where high electric fields and elevated junction temperatures break Si-H bonds, shifting threshold voltage."
    },
    pro2: {
        true: "Correct! The Slow-Slow (SS) process corner combined with minimum supply voltage and maximum junction temperature (125°C) yields the slowest gate delays, dictating setup timing (f_MAX).",
        false: "Worst-case setup timing occurs at Slow-Slow process, low V_DD, and high temperature (125°C) where carrier mobility and gate overdrive are minimized."
    },
    pro3: {
        true: "Correct! BSIM-CMG (Common Multi-Gate) is the industry standard compact model standardized by the Compact Model Coalition for FinFET and GAA circuit simulations.",
        false: "BSIM-CMG is the globally accepted standard compact model utilized by commercial foundries for FinFET and GAA SPICE PDKs."
    }
};

const certData = {
    elem: { title: "Junior Device Explorer Certified!", sub: "Level 1 Certificate", desc: "For understanding how semiconductor switches and diodes control the flow of electricity." },
    middle: { title: "Semiconductor Switch Apprentice Certified!", sub: "Level 2 Certificate", desc: "For mastering P-N junction electrostatics and 3-terminal transistor gating." },
    high: { title: "MOSFET Physics Master Certified!", sub: "Level 3 Certificate", desc: "For mastering MOS inversion, linear and saturation region equations, and transconductance." },
    college: { title: "Short-Channel Physicist Certified!", sub: "Level 4 Certificate", desc: "For understanding subthreshold swing, DIBL, and the Boltzmann tyranny governing device scaling." },
    master: { title: "3D Transistor Architect Certified!", sub: "Level 5 Certificate", desc: "For mastering fin quantization, tri-gate electrostatics, and GAA nanosheet drive current scaling." },
    phd: { title: "Beyond-CMOS Research Fellow Certified!", sub: "Level 6 Certificate", desc: "For conquering steep-slope switching mechanics, 3D CFET integration, and 2D quantum channel physics." },
    pro: { title: "Distinguished Semiconductor Device Fellow!", sub: "Level 7 Certificate", desc: "Conferred for completing the entire CFS Device curriculum from Level 1 foundations through foundry sign-off readiness." }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var levelNum = {elem:1, middle:2, high:3, college:4, master:5, phd:6, pro:7}[lvl] || 1;
    var nameInput = document.getElementById(lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    document.getElementById('certHash').innerText = 'CFS-DEV-L' + levelNum + '-' + Math.floor(10000000 + Math.random() * 90000000) + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

const quizScores = { elem: 0, middle: 0, high: 0, college: 0, master: 0, phd: 0, pro: 0 };
const answeredQ = {};

function checkQuiz(qId, selectedIdx, isCorrect) {
    if (answeredQ[qId]) return;
    answeredQ[qId] = true;

    const levelKey = qId.replace(/[0-9]/g, '');
    const qBlock = document.querySelector(`[data-q="${qId}"]`);
    const btns = qBlock.querySelectorAll('.option-btn');

    btns.forEach((btn, idx) => {
        btn.disabled = true;
        if (idx === selectedIdx) {
            btn.classList.add(isCorrect ? 'correct' : 'incorrect');
        }
    });

    const expl = document.getElementById('expl-' + qId);
    if (expl) {
        expl.innerText = quizExplanations[qId][isCorrect];
        expl.className = 'explanation-box show ' + (isCorrect ? 'correct' : 'incorrect');
    }

    if (isCorrect) {
        quizScores[levelKey] = (quizScores[levelKey] || 0) + 1;
    }

    const scoreBadge = document.getElementById(levelKey + 'Score');
    if (scoreBadge) {
        scoreBadge.innerText = `Score: ${quizScores[levelKey]} / 3`;
    }

    if (quizScores[levelKey] >= 2) {
        const badgeBox = document.getElementById('badge-' + levelKey);
        if (badgeBox) badgeBox.classList.add('show');
    }
}

// Initialize labs and render math on load
window.addEventListener('DOMContentLoaded', () => {
    if (typeof renderMathInElement === 'function') {
        renderMathInElement(document.body, {
            delimiters: [
                {left: '$$', right: '$$', display: true},
                {left: '$', right: '$', display: false}
            ],
            throwOnError: false
        });
    }
    updateElemLab();
    updateMidLab();
    updateHighLab();
    updateColLab();
    updateMasLab();
    updatePhdLab();
    updateProLab();
});
</script>

<script>
(function() {
  var KEY = 'cfsRecentSearches';
  function getList() {
    try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch(e) { return []; }
  }
  function esc(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }
  window.cfsRecordSearch = function(q) {
    q = (q || '').trim();
    if (!q) return;
    try {
      var list = getList().filter(function(x){ return x.toLowerCase() !== q.toLowerCase(); });
      list.unshift(q);
      list = list.slice(0, 12);
      localStorage.setItem(KEY, JSON.stringify(list));
    } catch(e) {}
    window.cfsRenderRecent();
  };
  window.cfsRenderRecent = function() {
    var el = document.getElementById('cfs-sb-recent');
    if (!el) return;
    var list = getList();
    if (!list.length) {
      el.innerHTML = '<div class="cfs-sb-empty">No recent searches yet</div>';
      return;
    }
    el.innerHTML = list.map(function(q) {
      return '<a href="/?q=' + encodeURIComponent(q) + '" class="cfs-sb-item">' + esc(q) + '</a>';
    }).join('');
  };
  document.addEventListener('DOMContentLoaded', window.cfsRenderRecent);
})();
</script>
<div class="cfs2-ad"><ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-9945226907839992" data-ad-slot="9559415841" data-ad-format="auto" data-full-width-responsive="true"></ins><script>(adsbygoogle = window.adsbygoogle || []).push({});</script></div><footer class="cfs2-ftr">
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
<div id="certModal" class="cert-modal">
  <div class="cert-content">
    <button class="cert-close" onclick="closeCertModal()">&times;</button>
    <div class="cert-border-inner">
      <div style="display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:28px;">
        <span style="font-size: 1.3rem; color: #1a1a1a; font-weight: 700; letter-spacing:0.5px;">Chip Foundry <span style="color:#5c8f00;">Services</span></span>
      </div>
      <p style="color: #6b6b60; font-size: 0.95rem; margin-bottom: 18px; font-style: italic;">hereby certifies that</p>
      <div style="margin-bottom: 20px;">
        <input type="text" id="studentNameInput" placeholder="Enter Full Legal Name" style="background:transparent;border:none;border-bottom:1px solid #c9c7ba;color:#1a1a1a;padding:8px 18px;font-size:1.4rem;font-weight:700;text-align:center;width:80%;max-width:420px;font-family:Georgia,serif;" value="Distinguished Engineer">
      </div>
      <p style="color: #4a4a40; font-size: 0.98rem; margin-bottom: 10px;">has completed all the requirements for and earned the</p>
      <h2 id="certTitle" style="font-size: 1.5rem; color: #5c8f00; margin-bottom: 18px; font-weight: 700; line-height:1.3;">Certificate of Academic Mastery</h2>
      <div id="certSubtitle" style="font-size: 1.05rem; color: #1a1a1a; font-weight: 600; margin-bottom: 8px;">Semiconductor Device Physics & Transistor Engineering</div>
      <p style="color: #4a4a40; font-size: 0.95rem; line-height: 1.6; max-width: 520px; margin: 0 auto 22px;" id="certDesc">Has successfully completed all laboratory simulations, mathematical modules, and rigorous assessments prescribed under the CFS Curriculum.</p>
      <div style="margin: 0 auto 20px; max-width:260px;">
        <div style="font-family:'Brush Script MT',cursive;font-size:1.8rem;color:#2a2a2a;transform:rotate(-2deg);">Chip Foundry Services</div>
        <div style="border-top:1px solid #4a4a40;margin-top:4px;padding-top:6px;">
          <div style="font-size:0.95rem;color:#1a1a1a;font-weight:600;">Director of Curriculum</div>
          <div style="font-size:0.8rem;color:#6b6b60;">Chip Foundry Services</div>
        </div>
      </div>
      <div style="display: flex; justify-content: space-around; align-items: center; border-top: 1px solid #d9d7ca; padding-top: 16px;">
        <div>
          <div style="font-size: 0.7rem; color: #8a8a7f; text-transform: uppercase;" id="certHashLabel">Verification Hash</div>
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-DEV-L1-00000000-VERIFIED</div>
        </div>
        <div>
          <div style="font-size: 0.7rem; color: #8a8a7f; text-transform: uppercase;">Date of Conferral</div>
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certDate">September 2026</div>
        </div>
      </div>
      <div style="margin-top: 22px;">
        <button class="cert-btn" onclick="window.print()">Print Official Diploma &#128424;</button>
        <a href="https://buy.stripe.com/5kQeVd6tM6yd1hq8DN97G00" target="_blank" rel="noopener" class="cert-btn" style="display:inline-block;margin-top:10px;background:#f59e0b;color:#000;text-decoration:none;">Get This Certificate Officially Verified &amp; Signed &rarr;</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>
