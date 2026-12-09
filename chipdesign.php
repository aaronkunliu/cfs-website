<?php
// CFS Chip Design
// Standalone masterclasses from Level 1 to Level 7, up to Foundry Tape-Out Sign-Off.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Chip Design | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Chip Design: masterclasses & interactive EDA labs from Level 1 to Level 7 and tape-out sign-off. Logic gates, RTL synthesis, STA, CTS, floorplanning, PPA optimization, and DRC/LVS closure.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/chipdesign.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Chip Design | CFS Masterclasses">
    <meta property="og:description" content="Interactive masterclasses covering ASIC and SoC digital chip design from Level 1 to Level 7 and commercial tape-out sign-off.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/chipdesign.php">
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
        .lab-ctrl-group select {
            width: 100%; background: #162436; color: #f2f2f2; border: 1px solid #283a4f;
            padding: 8px 10px; border-radius: 6px; font-size: 0.88rem; outline: none;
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
        <span>CFS Chip Design</span>
    </a>
    <nav class="header-nav">
        <a href="/">Platform Home</a>
        <a href="/materials.php">Materials Univ</a>
        <a href="/devices.php">Device Univ</a>
        <a href="/chipdesign.php" style="color:#76b900;font-weight:700;">Chip Design Univ</a>
        <a href="/wafermanufacturing.php">Wafer Fab Univ</a>
        <a href="/infrastructure.php">Infrastructure Univ</a>
        <a href="/ai.php">AI Univ</a>
        <a href="/llm.php">LLM Univ</a>
        <a href="/applications.php">Applications Univ</a>
        <a href="/agentplatform.php">Agent Platform Univ</a>
        <a href="/sandstosilicon.php">Sands to Silicon Univ</a>
        <a href="/placeroute.php">Place &amp; Route</a>
        <a href="/systolic.php">Systolic Array</a>
        <a href="/request-assessment/" class="cta-header-btn">Request Assessment</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">&#128208; Silicon Architecture &amp; Chip Design Education</div>
    <h1>Master ASIC &amp; SoC Chip Design<br>From Level 1 to Level 7 &amp; Tape-Out</h1>
    <p class="hero-desc">Comprehensive online masterclasses covering digital and mixed-signal ASIC design. Progress from basic logic gates to RTL synthesis, static timing analysis (STA), clock tree synthesis (CTS), floorplanning, power distribution, PPA optimization, and commercial tape-out sign-off.</p>
    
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
            <div class="metric-lbl">Chip Design &amp; EDA Labs</div>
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
            <h2 class="level-title">What is Chip Design? Building a Microscopic City for Electrons</h2>
            <p class="level-subtitle">Learn how chip architects design tiny silicon cities with billions of streets, houses, and gates where electricity travels at light-speed to make computers think.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. The Microscopic Silicon Metropolis</h3>
                <p>Imagine building a giant city with skyscrapers, streets, traffic lights, and power stations. Now imagine shrinking that entire city until it fits on a tiny piece of shiny black glass the size of your postage stamp!</p>
                <p>That is what a <strong>computer chip</strong> is. Chip designers (also called chip architects) draw blueprints with billions of microscopic switches called <em>transistors</em>. Instead of people walking on sidewalks, electrical signals race across tiny metal wires at nearly the speed of light!</p>

                <div class="callout-box">
                    <strong>Fun Fact:</strong> Inside a gaming console or modern smartphone chip, there are more than <strong>15 billion transistors</strong> connected by over <strong>30 miles of microscopic copper wire</strong>!
                </div>

                <h3>2. The Three Magic Logic Gates</h3>
                <p>Just like traffic lights control cars, tiny circuits called <strong>Logic Gates</strong> control electricity:</p>
                <ul>
                    <li><strong>AND Gate:</strong> Like a treasure chest with two keyholes. Electricity only passes if <em>Switch A AND Switch B</em> are both turned ON!</li>
                    <li><strong>OR Gate:</strong> Like a door with two handles. Electricity passes if <em>Switch A OR Switch B</em> (or both) are turned ON!</li>
                    <li><strong>NOT Gate (Inverter):</strong> The mischievous contrarian! If you send in a 1 (ON), it flips it into a 0 (OFF). If you send in a 0, it flips it into a 1!</li>
                </ul>

                <h3>3. Speaking in Secret Code: 1 and 0</h3>
                <p>Every picture you take, every video game you play, and every song you stream is made of simple 1s and 0s. By arranging millions of logic gates together in clever patterns, chip designers teach silicon how to do math, draw 3D dragons, and talk to your friends!</p>
            </div>

            <!-- Lab: Kids Logic Gate City Builder -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#128208; Kids City Builder: Logic Gate Lab</span>
                    <span class="lab-badge">Live Interactive</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Flip the input switches and select a logic gate to see how electrons power different districts in our microscopic city!</p>

                <div class="lab-ctrl-group">
                    <label><span>Switch A (Input A):</span> <strong id="elemSwitchAText" style="color:#8fd400;">ON (1)</strong></label>
                    <button id="elemToggleABtn" onclick="toggleElemSwitch('A')" style="width:100%;padding:8px;background:#162436;color:#38bdf8;font-weight:700;border:1px solid #1e3851;border-radius:6px;cursor:pointer;font-size:0.88rem;">Flip Switch A</button>
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Switch B (Input B):</span> <strong id="elemSwitchBText" style="color:#8fd400;">ON (1)</strong></label>
                    <button id="elemToggleBBtn" onclick="toggleElemSwitch('B')" style="width:100%;padding:8px;background:#162436;color:#38bdf8;font-weight:700;border:1px solid #1e3851;border-radius:6px;cursor:pointer;font-size:0.88rem;">Flip Switch B</button>
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Select Logic Gate Type:</span></label>
                    <select id="elemGateSelect" onchange="updateElemLab()">
                        <option value="AND">AND Gate (Both A &amp; B must be 1)</option>
                        <option value="OR">OR Gate (Either A or B can be 1)</option>
                        <option value="XOR">XOR Gate (Different inputs = 1)</option>
                        <option value="NOT">NOT Gate (Inverts Switch A)</option>
                    </select>
                </div>

                <div class="lab-display">
                    <div class="lab-row"><span>Output Electrical State:</span> <span id="elemOutputState" style="color:#38bdf8;font-size:1.15rem;font-weight:800;">1 (HIGH / ON)</span></div>
                    <div class="lab-row"><span>City District Status:</span> <span id="elemCityStatus">&#127961;&#65039; Spaceport Powered ON!</span></div>
                    <div class="lab-row"><span>Digital Binary Code:</span> <span id="elemBinaryCode" style="color:#8fd400;font-weight:800;">0b1</span></div>
                    <div class="lab-row"><span>Electron Highway Flow:</span> <span id="elemElectronFlow">Active (3.2 billion pulses/sec)</span></div>
                </div>
            </div>
        </div>

        <!-- Level 1 Quiz -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127919; Level 1 Knowledge Check: Chip Design Basics</div>
                <div class="quiz-score-badge" id="elemScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="elem1">
                <div class="question-text">1. An AND gate has two inputs. What happens if Switch A is ON (1) but Switch B is OFF (0)?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('elem1', 0, false)">A) The output turns ON (1) because at least one switch is flipped</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 1, true)">B) The output stays OFF (0) because BOTH switches must be ON</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 2, false)">C) The chip catches on fire immediately</button>
                    <button class="option-btn" onclick="checkQuiz('elem1', 3, false)">D) The output turns into the number 2</button>
                </div>
                <div class="explanation-box" id="expl-elem1"></div>
            </div>

            <div class="question-block" data-q="elem2">
                <div class="question-text">2. What is the special job of a NOT gate (inverter)?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('elem2', 0, false)">A) To store heavy water inside the silicon</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 1, false)">B) To connect three wires together into a triangle</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 2, true)">C) To flip the signal: 1 becomes 0, and 0 becomes 1</button>
                    <button class="option-btn" onclick="checkQuiz('elem2', 3, false)">D) To turn off the computer forever</button>
                </div>
                <div class="explanation-box" id="expl-elem2"></div>
            </div>

            <div class="question-block" data-q="elem3">
                <div class="question-text">3. If a computer chip is like a microscopic city, what are the metal wires used for?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('elem3', 0, true)">A) Like roads and highways that carry electrical currents between logic gates</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 1, false)">B) To paint colorful pictures on the outside of the phone</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 2, false)">C) To make the chip heavier so it doesn't float away</button>
                    <button class="option-btn" onclick="checkQuiz('elem3', 3, false)">D) To convert plastic into glass</button>
                </div>
                <div class="explanation-box" id="expl-elem3"></div>
            </div>

            <!-- Level 1 Badge -->
            <div style="text-align:center;margin:28px 0;">
                <button onclick="switchLevel('middle')" class="cert-btn" style="border:none;cursor:pointer;">Advance to Level 2 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-elem">
                <h4>Junior Silicon City Architect!</h4>
                <p>Congratulations! You understand how logic gates and electrons form the building blocks of modern computer chips.</p>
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
            <span class="level-badge-tag">Level 2 &middot; Introductory Digital Logic</span>
            <h2 class="level-title">Digital Logic, Binary Math &amp; Truth Tables</h2>
            <p class="level-subtitle">Uncover how computers perform mathematical calculations using 1s and 0s with half adders, full adders, multiplexers, and Boolean logic.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. Binary Counting and Boolean Algebra</h3>
                <p>Humans count in base 10 because we have ten fingers. Computers count in base 2 (binary) because transistors are either <strong>ON (1)</strong> or <strong>OFF (0)</strong>.</p>
                <p>In 1854, mathematician George Boole invented <strong>Boolean algebra</strong>, a math system where variables have only two values: True (1) or False (0). The foundational identities are:</p>
                <div class="formula-box">
                    $$A \cdot 1 = A,\quad A + 0 = A,\quad A \cdot \overline{A} = 0,\quad A + \overline{A} = 1$$
                </div>

                <h3>2. De Morgan's Laws: The Secret of Silicon</h3>
                <p>Augustus De Morgan discovered two rules that are critical for chip designers when building high-speed logic circuits:</p>
                <div class="formula-box">
                    $$\overline{A \cdot B} = \overline{A} + \overline{B}\quad\text{and}\quad \overline{A + B} = \overline{A} \cdot \overline{B}$$
                </div>
                <p>These laws prove that any logic function can be constructed using only <strong>NAND</strong> or only <strong>NOR</strong> gates, known as universal logic gates!</p>

                <h3>3. Building an Arithmetic Adder &amp; Multiplexer</h3>
                <p>How does a calculator add numbers? By cascading logic gates!</p>
                <ul>
                    <li><strong>Half Adder:</strong> Computes the sum of two single bits:
                        $$S = A \oplus B \quad (\text{Sum}), \quad C = A \cdot B \quad (\text{Carry})$$
                    </li>
                    <li><strong>Full Adder:</strong> Adds two bits $A$ and $B$ plus a Carry-in ($C_{in}$) from the previous stage:
                        $$S = A \oplus B \oplus C_{in}, \quad C_{out} = (A \cdot B) + (C_{in} \cdot (A \oplus B))$$
                    </li>
                    <li><strong>Multiplexer (MUX):</strong> A digital selector switch that routes one of several inputs to a single output: $Y = S \cdot B + \overline{S} \cdot A$.</li>
                </ul>
            </div>

            <!-- Lab: 4-Bit Binary Adder & MUX Simulator -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#129518; 4-Bit Arithmetic &amp; MUX Lab</span>
                    <span class="lab-badge">Level 2 Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Adjust operands A and B and select an arithmetic/logic operation to see how the ALU computes binary sums and carry bits in real time!</p>

                <div class="lab-ctrl-group">
                    <label><span>Operand A (0 to 15):</span> <strong id="midAVal">5 (0b0101)</strong></label>
                    <input type="range" id="midASlider" min="0" max="15" step="1" value="5" oninput="updateMidLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Operand B (0 to 15):</span> <strong id="midBVal">7 (0b0111)</strong></label>
                    <input type="range" id="midBSlider" min="0" max="15" step="1" value="7" oninput="updateMidLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>ALU / MUX Function:</span></label>
                    <select id="midOpSelect" onchange="updateMidLab()">
                        <option value="ADD">Binary Addition (A + B)</option>
                        <option value="SUB">Binary Subtraction (A - B)</option>
                        <option value="AND">Bitwise AND (A &amp; B)</option>
                        <option value="XOR">Bitwise XOR (A ^ B)</option>
                    </select>
                </div>

                <div class="lab-display">
                    <div class="lab-row"><span>Binary Output ($Y$):</span> <span id="midBinOut" style="color:#38bdf8;font-size:1.15rem;font-weight:800;">0b1100 (12)</span></div>
                    <div class="lab-row"><span>Decimal Result:</span> <span id="midDecOut">12</span></div>
                    <div class="lab-row"><span>Carry / Overflow Flag:</span> <span id="midCarryFlag" style="color:#8fd400;">0 (No Overflow)</span></div>
                    <div class="lab-row"><span>Estimated Gate Delay:</span> <span id="midGateDelay">120 ps (Ripple Carry)</span></div>
                </div>
            </div>
        </div>

        <!-- Level 2 Quiz -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127919; Level 2 Knowledge Check: Binary Logic &amp; Adders</div>
                <div class="quiz-score-badge" id="middleScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="mid1">
                <div class="question-text">1. In a digital half-adder circuit, which logic gate generates the Sum ($S$) output from inputs $A$ and $B$?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mid1', 0, false)">A) AND gate</button>
                    <button class="option-btn" onclick="checkQuiz('mid1', 1, true)">B) XOR (Exclusive-OR) gate ($A \oplus B$)</button>
                    <button class="option-btn" onclick="checkQuiz('mid1', 2, false)">C) NOT gate</button>
                    <button class="option-btn" onclick="checkQuiz('mid1', 3, false)">D) OR gate</button>
                </div>
                <div class="explanation-box" id="expl-mid1"></div>
            </div>

            <div class="question-block" data-q="mid2">
                <div class="question-text">2. According to De Morgan's Theorem, what is the inverted product $\overline{A \cdot B}$ equal to?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mid2', 0, true)">A) $\overline{A} + \overline{B}$ (Inverted A OR Inverted B)</button>
                    <button class="option-btn" onclick="checkQuiz('mid2', 1, false)">B) $\overline{A} \cdot \overline{B}$</button>
                    <button class="option-btn" onclick="checkQuiz('mid2', 2, false)">C) $A + B$</button>
                    <button class="option-btn" onclick="checkQuiz('mid2', 3, false)">D) $A \cdot B$</button>
                </div>
                <div class="explanation-box" id="expl-mid2"></div>
            </div>

            <div class="question-block" data-q="mid3">
                <div class="question-text">3. What is the primary role of a digital 2-to-1 Multiplexer (MUX)?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mid3', 0, false)">A) To store data permanently like a hard disk</button>
                    <button class="option-btn" onclick="checkQuiz('mid3', 1, false)">B) To generate high-voltage sparks</button>
                    <button class="option-btn" onclick="checkQuiz('mid3', 2, true)">C) To select one input signal from multiple data lines based on a select control bit</button>
                    <button class="option-btn" onclick="checkQuiz('mid3', 3, false)">D) To divide the clock frequency by zero</button>
                </div>
                <div class="explanation-box" id="expl-mid3"></div>
            </div>

            <!-- Level 2 Badge -->
            <div style="text-align:center;margin:28px 0;">
                <button onclick="switchLevel('high')" class="cert-btn" style="border:none;cursor:pointer;">Advance to Level 3 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-middle">
                <h4>Digital Logic Apprentice!</h4>
                <p>Great job! You have mastered Boolean algebra, De Morgan's theorems, binary adders, and data multiplexers.</p>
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
            <span class="level-badge-tag">Level 3 &middot; Sequential Logic &amp; Clocking</span>
            <h2 class="level-title">RTL Architecture, Flip-Flops &amp; Clock Frequency</h2>
            <p class="level-subtitle">Explore sequential digital circuits, master-slave D flip-flops, finite state machines (FSMs), clock distribution, and the fundamental setup/hold timing equations.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. Combinational vs. Sequential Logic</h3>
                <p>While combinational logic produces outputs immediately based on current inputs, modern microprocessors require <strong>memory</strong> to remember past states. Circuits with memory are called <strong>sequential circuits</strong>.</p>
                <p>The primary sequential building block is the <strong>Edge-Triggered D Flip-Flop (DFF)</strong>. On the rising edge of a periodic clock signal, the flip-flop samples the input $D$ and latches it onto output $Q$, holding it stable for an entire clock period.</p>

                <div class="callout-box">
                    <strong>The Silicon Heartbeat:</strong> A 4.0 GHz computer processor pulses its clock signal <strong>4 billion times per second</strong>, giving all transistors exactly <strong>250 picoseconds</strong> to complete their calculations!
                </div>

                <h3>2. The Sacred Setup &amp; Hold Timing Equations</h3>
                <p>Transistors need time to switch. For a synchronous register-to-register digital path, data must travel from Launch Flip-Flop through combinational logic to Capture Flip-Flop:</p>
                <div class="formula-box">
                    $$T_{clk} \ge T_{cq} + T_{comb} + T_{setup} - T_{skew}$$
                </div>
                <p>Where:</p>
                <ul>
                    <li>$T_{clk}$: Clock period ($T_{clk} = 1/f_{clk}$)</li>
                    <li>$T_{cq}$: Clock-to-Q propagation delay of the launch flip-flop</li>
                    <li>$T_{comb}$: Total propagation delay through all combinational logic gates</li>
                    <li>$T_{setup}$: Minimum time data must be stable BEFORE the capture clock edge</li>
                    <li>$T_{skew}$: Clock arrival difference between capture and launch flip-flops ($T_{clk,cap} - T_{clk,launch}$)</li>
                </ul>

                <h3>3. Setup Slack &amp; Metastability</h3>
                <p>If data arrives too late, a <strong>Setup Time Violation</strong> occurs ($Slack < 0$), corrupting calculation results. Worse, if an input changes during the setup or hold aperture, the flip-flop enters an unstable state called <strong>metastability</strong>, where output voltages oscillate unpredictably before settling.</p>
            </div>

            <!-- Lab: Clock Frequency & Pipeline Slack Calculator -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#9201;&#65039; Clock Frequency &amp; Slack Engine</span>
                    <span class="lab-badge">Level 3 Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Adjust clock frequency, logic depth, and clock skew to see if digital signals close timing or violate setup requirements!</p>

                <div class="lab-ctrl-group">
                    <label><span>Clock Frequency ($f_{clk}$):</span> <strong id="highFreqVal">2.50 GHz</strong></label>
                    <input type="range" id="highFreqSlider" min="0.5" max="4.5" step="0.1" value="2.50" oninput="updateHighLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Combinational Logic Depth ($N_{gates}$):</span> <strong id="highGatesVal">8 Gates</strong></label>
                    <input type="range" id="highGatesSlider" min="2" max="20" step="1" value="8" oninput="updateHighLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Flip-Flop Clock-to-Q ($T_{cq}$):</span> <strong id="highTcqVal">50 ps</strong></label>
                    <input type="range" id="highTcqSlider" min="20" max="100" step="5" value="50" oninput="updateHighLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Clock Skew ($T_{skew}$):</span> <strong id="highSkewVal">+10 ps</strong></label>
                    <input type="range" id="highSkewSlider" min="-40" max="40" step="5" value="10" oninput="updateHighLab()">
                </div>

                <div class="lab-display">
                    <div class="lab-row"><span>Clock Period ($T_{clk}$):</span> <span id="highTclk">400 ps</span></div>
                    <div class="lab-row"><span>Combinational Delay ($T_{comb}$):</span> <span id="highTcomb">240 ps</span></div>
                    <div class="lab-row"><span>Setup Timing Slack:</span> <span id="highSlack" style="color:#8fd400;font-size:1.15rem;font-weight:800;">+70 ps (MET)</span></div>
                    <div class="lab-row"><span>Max Achievable $f_{max}$:</span> <span id="highFmax" style="color:#38bdf8;font-weight:800;">3.03 GHz</span></div>
                </div>
            </div>
        </div>

        <!-- Level 3 Quiz -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127919; Level 3 Knowledge Check: Sequential Timing &amp; Clocks</div>
                <div class="quiz-score-badge" id="highScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="high1">
                <div class="question-text">1. What does the "setup time" ($T_{setup}$) of an edge-triggered D flip-flop specify?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('high1', 0, false)">A) The time it takes for the chip to boot the operating system</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 1, true)">B) The minimum time the input data signal must remain stable BEFORE the active clock edge</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 2, false)">C) The duration the clock signal stays at zero volts</button>
                    <button class="option-btn" onclick="checkQuiz('high1', 3, false)">D) The time required to solder the chip to a motherboard</button>
                </div>
                <div class="explanation-box" id="expl-high1"></div>
            </div>

            <div class="question-block" data-q="high2">
                <div class="question-text">2. If $T_{cq} = 40\text{ ps}$, combinational logic delay $T_{comb} = 160\text{ ps}$, $T_{setup} = 50\text{ ps}$, and clock skew is zero, what is the maximum clock frequency ($f_{max}$)?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('high2', 0, false)">A) 1.0 GHz ($1000\text{ ps}$)</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 1, false)">B) 2.5 GHz ($400\text{ ps}$)</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 2, true)">C) 4.0 GHz ($T_{min} = 250\text{ ps}$)</button>
                    <button class="option-btn" onclick="checkQuiz('high2', 3, false)">D) 10.0 GHz ($100\text{ ps}$)</button>
                </div>
                <div class="explanation-box" id="expl-high2"></div>
            </div>

            <div class="question-block" data-q="high3">
                <div class="question-text">3. What dangerous phenomenon occurs when an asynchronous signal violates setup or hold timing of a flip-flop?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('high3', 0, true)">A) Metastability (the output floats between logic 1 and 0 unpredictably)</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 1, false)">B) The silicon wafer vaporizes instantly into gas</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 2, false)">C) The clock frequency automatically doubles</button>
                    <button class="option-btn" onclick="checkQuiz('high3', 3, false)">D) The transistors turn into insulators forever</button>
                </div>
                <div class="explanation-box" id="expl-high3"></div>
            </div>

            <!-- Level 3 Badge -->
            <div style="text-align:center;margin:28px 0;">
                <button onclick="switchLevel('college')" class="cert-btn" style="border:none;cursor:pointer;">Advance to Level 4 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-high">
                <h4>Sequential RTL Architect!</h4>
                <p>Outstanding! You have mastered flip-flop timing apertures, clock skew, setup constraints, and pipeline budgeting.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="high_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('high')">Claim Level 3 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= LEVEL 4: COLLEGE ================= -->
    <section id="level-college" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 4 &middot; College / Undergraduate (Synthesis &amp; STA)</span>
            <h2 class="level-title">RTL-to-Gate Synthesis &amp; Static Timing Analysis (STA)</h2>
            <p class="level-subtitle">Transform Hardware Description Languages (Verilog/VHDL) into gate netlists with standard cell technology mapping and graph-based Static Timing Analysis.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. The Logic Synthesis Pipeline</h3>
                <p>Engineers do not draw billions of transistors by hand; they write code in Hardware Description Languages (HDL) such as <strong>SystemVerilog</strong> or <strong>VHDL</strong>. A <strong>Logic Synthesis tool</strong> (e.g., Synopsys Design Compiler, Cadence Genus, or open-source Yosys) performs:</p>
                <ul>
                    <li><strong>Elaboration:</strong> Parses RTL syntax and infers generic registers, adders, and multiplexers.</li>
                    <li><strong>Boolean Optimization:</strong> Reduces Boolean expressions using Quine-McCluskey, ESPRESSO algorithms, and Don't-Care conditions.</li>
                    <li><strong>Technology Mapping:</strong> Maps generic Boolean gates into physical standard cells found in the target foundry's <strong>Liberty library (.lib)</strong>.</li>
                </ul>

                <h3>2. Liberty Standard Cell Delay Models</h3>
                <p>In nanometer CMOS, standard cell propagation delay is non-linear and governed by the <strong>Non-Linear Delay Model (NLDM)</strong> or <strong>Composite Current Source (CCS)</strong> model:</p>
                <div class="formula-box">
                    $$\text{Cell Delay } t_d = f(\tau_{in}, C_{load})$$
                </div>
                <p>Where $\tau_{in}$ is the input transition slew rate (voltage rise/fall slope) and $C_{load}$ is the downstream capacitive load including receiving gate pin capacitances and interconnect wire capacitance.</p>

                <h3>3. Static Timing Analysis (STA) Graph</h3>
                <p>STA decomposes the entire chip netlist into a Directed Acyclic Graph (DAG) of timing paths. For every path:</p>
                <div class="formula-box">
                    $$\begin{aligned} \text{Arrival Time: } & T_{arr} = T_{launch} + T_{cq} + \sum t_{d,comb} \\ \text{Required Time: } & T_{req} = T_{clk} + T_{capture} - T_{setup} - T_{uncertainty} \\ \text{Setup Slack: } & S = T_{req} - T_{arr} \ge 0 \end{aligned}$$
                </div>
                <p>The <strong>Worst Negative Slack (WNS)</strong> defines the critical frequency of the chip. Unlike setup violations, <strong>Hold Violations</strong> ($T_{cq} + T_{comb} \ge T_{hold}$) are frequency-independent and must be fixed by inserting buffer delay cells!</p>
            </div>

            <!-- Lab: Static Timing Analysis (STA) & Slack Engine -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#128202; Static Timing Analysis (STA) Engine</span>
                    <span class="lab-badge">Level 4 Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Simulate standard cell delay degradation, capacitive load, and clock uncertainty to calculate sign-off Setup Slack (WNS).</p>

                <div class="lab-ctrl-group">
                    <label><span>Clock Period ($T_{clk}$):</span> <strong id="colTclkVal">500 ps (2.0 GHz)</strong></label>
                    <input type="range" id="colTclkSlider" min="250" max="1200" step="25" value="500" oninput="updateColLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Base Data Path Delay:</span> <strong id="colDataVal">320 ps</strong></label>
                    <input type="range" id="colDataSlider" min="150" max="700" step="10" value="320" oninput="updateColLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Output Load Capacitance ($C_{load}$):</span> <strong id="colCloadVal">15 fF</strong></label>
                    <input type="range" id="colCloadSlider" min="2" max="50" step="1" value="15" oninput="updateColLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Clock Uncertainty / Jitter ($T_{unc}$):</span> <strong id="colUncVal">30 ps</strong></label>
                    <input type="range" id="colUncSlider" min="10" max="60" step="5" value="30" oninput="updateColLab()">
                </div>

                <div class="lab-display">
                    <div class="lab-row"><span>Capacitive Delay Penalty:</span> <span id="colCapDelay">+60 ps</span></div>
                    <div class="lab-row"><span>Data Arrival Time ($T_{arr}$):</span> <span id="colTarr">380 ps</span></div>
                    <div class="lab-row"><span>Data Required Time ($T_{req}$):</span> <span id="colTreq">430 ps</span></div>
                    <div class="lab-row"><span>Worst Negative Slack (WNS):</span> <span id="colWns" style="color:#8fd400;font-size:1.15rem;font-weight:800;">+50 ps (MET)</span></div>
                    <div class="lab-row"><span>STA Sign-off Verdict:</span> <span id="colVerdict" style="color:#38bdf8;font-weight:800;">PASS (Timing Closed)</span></div>
                </div>
            </div>
        </div>

        <!-- Level 4 Quiz -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127919; Level 4 Knowledge Check: Synthesis &amp; Static Timing</div>
                <div class="quiz-score-badge" id="collegeScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="col1">
                <div class="question-text">1. Why is a Hold Time violation completely independent of the operating clock frequency ($f_{clk}$)?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('col1', 0, true)">A) Because data launch and data capture occur on the SAME clock edge, causing $T_{clk}$ to cancel out</button>
                    <button class="option-btn" onclick="checkQuiz('col1', 1, false)">B) Because flip-flops don't consume dynamic power during hold checks</button>
                    <button class="option-btn" onclick="checkQuiz('col1', 2, false)">C) Because clock frequency only affects analog RF circuits</button>
                    <button class="option-btn" onclick="checkQuiz('col1', 3, false)">D) Because hold time is measured in gigahertz instead of picoseconds</button>
                </div>
                <div class="explanation-box" id="expl-col1"></div>
            </div>

            <div class="question-block" data-q="col2">
                <div class="question-text">2. In an NLDM standard cell Liberty file (.lib), standard cell propagation delay is a 2D lookup table indexed by which two parameters?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('col2', 0, false)">A) Transistor count and silicon wafer diameter</button>
                    <button class="option-btn" onclick="checkQuiz('col2', 1, false)">B) Die temperature and ambient package humidity</button>
                    <button class="option-btn" onclick="checkQuiz('col2', 2, true)">C) Input Transition Time (slew rate) and Output Capacitive Load ($C_{load}$)</button>
                    <button class="option-btn" onclick="checkQuiz('col2', 3, false)">D) Supply voltage and clock skew</button>
                </div>
                <div class="explanation-box" id="expl-col2"></div>
            </div>

            <div class="question-block" data-q="col3">
                <div class="question-text">3. What does a negative Worst Negative Slack ($WNS < 0$) in an STA report indicate?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('col3', 0, false)">A) The chip is running faster than expected and saving power</button>
                    <button class="option-btn" onclick="checkQuiz('col3', 1, true)">B) The critical path is too slow, causing setup timing violation at the target clock frequency</button>
                    <button class="option-btn" onclick="checkQuiz('col3', 2, false)">C) All logic gates have zero delay</button>
                    <button class="option-btn" onclick="checkQuiz('col3', 3, false)">D) The netlist is completely free of DRC errors</button>
                </div>
                <div class="explanation-box" id="expl-col3"></div>
            </div>

            <!-- Level 4 Badge -->
            <div style="text-align:center;margin:28px 0;">
                <button onclick="switchLevel('master')" class="cert-btn" style="border:none;cursor:pointer;">Advance to Level 5 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-college">
                <h4>Graduate STA &amp; Synthesis Engineer!</h4>
                <p>Impressive! You understand standard cell liberty models, timing graphs, capacitive slew penalties, and setup/hold closure.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="college_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('college')">Claim Level 4 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= LEVEL 5: MASTER'S ================= -->
    <section id="level-master" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 5 &middot; Master's / Graduate (Physical Design: P&amp;R &amp; CTS)</span>
            <h2 class="level-title">Physical Design: Floorplanning, Placement, CTS &amp; Routing</h2>
            <p class="level-subtitle">Translate gate netlists into geometric silicon layout through partition floorplanning, cell placement, clock tree synthesis (CTS), and nanometer wire routing.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. Floorplanning &amp; Power Distribution Networks (PDN)</h3>
                <p>Physical design begins with the <strong>Floorplan</strong>: defining the die boundary, aspect ratio, I/O pin placements, and placing large intellectual property (IP) blocks such as SRAM caches, PLLs, and SerDes PHYs.</p>
                <p>The <strong>Power Distribution Network (PDN)</strong> overlays top-level metal meshes (e.g., M7–M10 in copper) to deliver clean $V_{dd}$ and $V_{ss}$ to billions of switching transistors. High switching currents create static and dynamic <strong>IR Drop</strong>:</p>
                <div class="formula-box">
                    $$\Delta V_{IR} = I_{core} \cdot R_{mesh} + L \frac{dI}{dt}$$
                </div>
                <p>If IR drop exceeds 5–7% of nominal $V_{dd}$, cell gate delays spike dramatically, causing sudden timing failures.</p>

                <h3>2. Placement &amp; Wirelength Optimization</h3>
                <p>Standard cells must be placed in predefined rows without overlapping. Modern placement engines optimize the <strong>Half-Perimeter Wire Length (HPWL)</strong> while avoiding local routing congestion hotspots:</p>
                <div class="formula-box">
                    $$\text{HPWL} = \sum_{e \in Nets} \left( \max_{i \in e} x_i - \min_{i \in e} x_i + \max_{j \in e} y_j - \min_{j \in e} y_j \right)$$
                </div>

                <h3>3. Clock Tree Synthesis (CTS) &amp; Routing</h3>
                <p>The clock signal is the heaviest-loaded net on the chip. <strong>Clock Tree Synthesis (CTS)</strong> builds a balanced tree (H-Tree, Mesh, or Multi-Level Fishbone) by inserting clock inverters/buffers to balance insertion delays and minimize skew. Interconnect RC delay is governed by the <strong>Elmore delay model</strong>:</p>
                <div class="formula-box">
                    $$\tau_{\text{Elmore}} = \sum_{k=1}^{N} R_k \left( \sum_{j \in \text{subtree}(k)} C_j \right) \propto \frac{1}{2} r_{int} c_{int} L^2$$
                </div>
                <p>Because RC delay scales quadratically with wire length ($L^2$), long interconnects must be partitioned with repeaters!</p>
            </div>

            <!-- Lab: Floorplan, CTS Skew & IR Drop Optimizer -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#128300; Floorplan &amp; CTS Optimizer</span>
                    <span class="lab-badge">Level 5 Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Configure core utilization, PDN metal mesh density, and clock tree depth to evaluate die area, IR drop, and CTS buffer counts.</p>

                <div class="lab-ctrl-group">
                    <label><span>Core Utilization Target:</span> <strong id="masUtilVal">70%</strong></label>
                    <input type="range" id="masUtilSlider" min="40" max="85" step="5" value="70" oninput="updateMasLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Macro Area Allocation:</span> <strong id="masMacroVal">25%</strong></label>
                    <input type="range" id="masMacroSlider" min="10" max="45" step="5" value="25" oninput="updateMasLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>PDN Mesh Metal Coverage:</span> <strong id="masPdnVal">18%</strong></label>
                    <input type="range" id="masPdnSlider" min="8" max="32" step="2" value="18" oninput="updateMasLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Clock Tree Buffer Depth ($N_{stages}$):</span> <strong id="masCtsVal">5 Stages</strong></label>
                    <input type="range" id="masCtsSlider" min="3" max="8" step="1" value="5" oninput="updateMasLab()">
                </div>

                <div class="lab-display">
                    <div class="lab-row"><span>Estimated Die Area:</span> <span id="masDieArea" style="color:#38bdf8;font-weight:800;">4.85 mm²</span></div>
                    <div class="lab-row"><span>Total Wirelength (HPWL):</span> <span id="masHpwl">28.4 km</span></div>
                    <div class="lab-row"><span>Worst-Case Dynamic IR Drop:</span> <span id="masIrDrop" style="color:#8fd400;font-weight:800;">36 mV (4.8% Vdd)</span></div>
                    <div class="lab-row"><span>CTS Buffer Count:</span> <span id="masCtsBuffers">8,420 Buffers</span></div>
                    <div class="lab-row"><span>Routing Congestion Risk:</span> <span id="masCongestion" style="color:#8fd400;">MODERATE (DRC Cleanable)</span></div>
                </div>
            </div>
        </div>

        <!-- Level 5 Quiz -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127919; Level 5 Knowledge Check: Physical Design &amp; CTS</div>
                <div class="quiz-score-badge" id="masterScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="mas1">
                <div class="question-text">1. What is the primary purpose of inserting a balanced Clock Tree (CTS) instead of driving all flip-flops from one clock pin?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mas1', 0, false)">A) To convert the digital clock into an analog sinusoidal wave</button>
                    <button class="option-btn" onclick="checkQuiz('mas1', 1, true)">B) To equalize clock arrival times across all flip-flops and minimize clock skew</button>
                    <button class="option-btn" onclick="checkQuiz('mas1', 2, false)">C) To eliminate the need for power and ground pads</button>
                    <button class="option-btn" onclick="checkQuiz('mas1', 3, false)">D) To increase the overall chip resistance</button>
                </div>
                <div class="explanation-box" id="expl-mas1"></div>
            </div>

            <div class="question-block" data-q="mas2">
                <div class="question-text">2. How does dynamic IR drop in the on-chip Power Distribution Network (PDN) impact standard cell performance?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mas2', 0, false)">A) It increases transistor drive current and makes gates switch faster</button>
                    <button class="option-btn" onclick="checkQuiz('mas2', 1, false)">B) It decreases chip temperature to near absolute zero</button>
                    <button class="option-btn" onclick="checkQuiz('mas2', 2, true)">C) It lowers effective local $V_{dd}$, reducing transistor drive current and increasing cell gate delays</button>
                    <button class="option-btn" onclick="checkQuiz('mas2', 3, false)">D) It eliminates all hold time requirements</button>
                </div>
                <div class="explanation-box" id="expl-mas2"></div>
            </div>

            <div class="question-block" data-q="mas3">
                <div class="question-text">3. According to the Elmore delay model, how does interconnect propagation delay scale with wire length ($L$) in unbuffered RC metal traces?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('mas3', 0, false)">A) Linearly ($O(L)$)</button>
                    <button class="option-btn" onclick="checkQuiz('mas3', 1, true)">B) Quadratically ($O(L^2)$), requiring buffer repeater insertion on long wires</button>
                    <button class="option-btn" onclick="checkQuiz('mas3', 2, false)">C) Inversely ($O(1/L)$)</button>
                    <button class="option-btn" onclick="checkQuiz('mas3', 3, false)">D) Logarithmically ($O(\log L)$)</button>
                </div>
                <div class="explanation-box" id="expl-mas3"></div>
            </div>

            <!-- Level 5 Badge -->
            <div style="text-align:center;margin:28px 0;">
                <button onclick="switchLevel('phd')" class="cert-btn" style="border:none;cursor:pointer;">Advance to Level 6 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-master">
                <h4>Physical Design &amp; P&amp;R Master!</h4>
                <p>Brilliant! You command floorplanning, power distribution networks, HPWL placement algorithms, and clock tree synthesis.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="master_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('master')">Claim Level 5 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= LEVEL 6: PHD ================= -->
    <section id="level-phd" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 6 &middot; PhD / Post-Doc (PPA Multi-Objective &amp; Advanced Arch)</span>
            <h2 class="level-title">Advanced Microarchitecture, Low-Power PPA &amp; Heterogeneous SoCs</h2>
            <p class="level-subtitle">Explore cutting-edge multi-objective PPA optimization, DVFS voltage islands, multi-VT synthesis, systolic AI tensor engines, and 2.5D/3D chiplet interconnects.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. The PPA Physics of Modern Silicon</h3>
                <p>Chip design at advanced nodes (3nm, 2nm, and A14 angstrom) is a multi-objective trade-off between <strong>Power, Performance, and Area (PPA)</strong>. Total silicon dissipation is:</p>
                <div class="formula-box">
                    $$P_{\text{total}} = \underbrace{\alpha C_{\text{eff}} V_{dd}^2 f}_{\text{Dynamic Power}} + \underbrace{V_{dd} \cdot I_{\text{leak}}}_{\text{Static Leakage}} + P_{\text{short-circuit}}$$
                </div>
                <p>Because dynamic power scales quadratically with $V_{dd}^2$, lowering the supply voltage provides exponential power savings. However, static subthreshold leakage current escalates exponentially as threshold voltage $V_{th}$ is scaled down ($I_{leak} \propto 10^{-V_{th}/SS}$).</p>

                <h3>2. Multi-VT Cell Swapping &amp; Power Gating</h3>
                <p>Advanced EDA flows utilize <strong>Multi-Threshold (Multi-VT) Libraries</strong>:</p>
                <ul>
                    <li><strong>Low-VT (LVT):</strong> High drive current and fast switching, but high subthreshold leakage. Assigned strictly to critical timing paths ($Slack \approx 0$).</li>
                    <li><strong>Standard-VT (SVT / RVT):</strong> Balanced performance and leakage.</li>
                    <li><strong>High-VT (HVT):</strong> Ultra-low leakage, slower switching. Assigned to paths with positive timing slack ($Slack > 0$), collapsing standby power by up to 80%!</li>
                    <li><strong>Power Gating (PSO):</strong> High-threshold sleep transistors physically disconnect unused SoC domains from the power rail during idle states.</li>
                </ul>

                <h3>3. AI Tensor Acceleration &amp; 2.5D/3D Chiplets</h3>
                <p>Modern AI hardware utilizes <strong>Systolic Arrays</strong> for matrix-matrix multiplication ($GEMM$), recycling weights across rows and columns to overcome the Von Neumann memory wall. When monolithic die sizes exceed the reticle limit ($\sim 858\text{ mm}^2$), architects disaggregate the design into <strong>Chiplets</strong> interconnected via silicon interposers (TSMC CoWoS, Intel EMIB) using standards like <strong>UCIe</strong> (Universal Chiplet Interconnect Express) delivering sub-0.5 pJ/bit energy efficiency!</p>
            </div>

            <!-- Lab: PPA Multi-Objective Optimization Engine -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#9889; PPA Multi-Objective Engine</span>
                    <span class="lab-badge">Level 6 Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Tune supply voltage, operating frequency, and multi-VT ratio to optimize dynamic power, leakage, and Energy-Delay Product (EDP).</p>

                <div class="lab-ctrl-group">
                    <label><span>Core Supply Voltage ($V_{dd}$):</span> <strong id="phdVddVal">0.75 V</strong></label>
                    <input type="range" id="phdVddSlider" min="0.55" max="1.10" step="0.05" value="0.75" oninput="updatePhdLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Operating Frequency ($f_{clk}$):</span> <strong id="phdFreqVal">2.80 GHz</strong></label>
                    <input type="range" id="phdFreqSlider" min="0.8" max="4.2" step="0.1" value="2.80" oninput="updatePhdLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Multi-VT Ratio (% HVT Cells):</span> <strong id="phdHvtVal">60% HVT / 40% LVT</strong></label>
                    <input type="range" id="phdHvtSlider" min="10" max="90" step="5" value="60" oninput="updatePhdLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Clock Gating Coverage:</span> <strong id="phdGateVal">85% Gated</strong></label>
                    <input type="range" id="phdGateSlider" min="40" max="98" step="2" value="85" oninput="updatePhdLab()">
                </div>

                <div class="lab-display">
                    <div class="lab-row"><span>Dynamic Switching Power:</span> <span id="phdDynPwr" style="color:#38bdf8;font-weight:800;">14.2 W</span></div>
                    <div class="lab-row"><span>Subthreshold Leakage Power:</span> <span id="phdLeakPwr">3.8 W</span></div>
                    <div class="lab-row"><span>Total Thermal Dissipation:</span> <span id="phdTotalPwr" style="color:#8fd400;font-weight:800;">18.0 W</span></div>
                    <div class="lab-row"><span>Energy-Delay Product (EDP):</span> <span id="phdEdp">6.42 pJ·ns</span></div>
                    <div class="lab-row"><span>Peak AI TOPS (INT8):</span> <span id="phdTops">143.4 TOPS</span></div>
                </div>
            </div>
        </div>

        <!-- Level 6 Quiz -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127919; Level 6 Knowledge Check: Advanced PPA &amp; Microarchitecture</div>
                <div class="quiz-score-badge" id="phdScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="phd1">
                <div class="question-text">1. In advanced CMOS nodes (3nm/2nm), why does aggressive $V_{dd}$ scaling towards near-threshold voltage dramatically increase delay variability?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('phd1', 0, true)">A) Because gate overdrive $(V_{dd} - V_{th})$ collapses, making propagation delay exponentially sensitive to $V_{th}$ process variations</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 1, false)">B) Because the speed of light in copper decreases at low voltages</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 2, false)">C) Because clock signals become completely DC signals</button>
                    <button class="option-btn" onclick="checkQuiz('phd1', 3, false)">D) Because quantum tunneling through interconnects stops entirely</button>
                </div>
                <div class="explanation-box" id="expl-phd1"></div>
            </div>

            <div class="question-block" data-q="phd2">
                <div class="question-text">2. In a multi-threshold CMOS (multi-VT) physical optimization flow, where should High-Threshold Voltage (HVT) cells be strategically placed?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('phd2', 0, false)">A) On the critical setup timing path with zero or negative slack</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 1, true)">B) On non-critical timing paths with abundant positive slack, minimizing leakage without violating timing</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 2, false)">C) Only inside the analog phase-locked loop (PLL)</button>
                    <button class="option-btn" onclick="checkQuiz('phd2', 3, false)">D) In the external package solder balls</button>
                </div>
                <div class="explanation-box" id="expl-phd2"></div>
            </div>

            <div class="question-block" data-q="phd3">
                <div class="question-text">3. In a 2.5D chiplet architecture using silicon interposers (e.g., TSMC CoWoS with UCIe PHYs), what is the key latency and energy advantage over traditional PCB SerDes?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('phd3', 0, false)">A) It allows chips to communicate using acoustic sound waves</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 1, true)">B) Dense micro-bumps and ultra-short on-interposer traces achieve sub-0.5 pJ/bit energy and sub-2 ns latency without power-hungry 50Ω line drivers</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 2, false)">C) It eliminates all memory requirements in the accelerator</button>
                    <button class="option-btn" onclick="checkQuiz('phd3', 3, false)">D) It requires no clock synchronization between dies</button>
                </div>
                <div class="explanation-box" id="expl-phd3"></div>
            </div>

            <!-- Level 6 Badge -->
            <div style="text-align:center;margin:28px 0;">
                <button onclick="switchLevel('pro')" class="cert-btn" style="border:none;cursor:pointer;">Advance to Level 7 &rarr;</button>
            </div>

            <div class="cert-banner" id="badge-phd">
                <h4>Distinguished Microarchitecture Fellow!</h4>
                <p>Exemplary! You possess doctoral-level mastery of PPA trade-offs, multi-VT synthesis, systolic compute microarchitectures, and 2.5D chiplet integration.</p>
                <div class="cert-form">
                    <input type="text" class="cert-input" id="phd_name" placeholder="Enter your full name">
                    <button class="cert-btn" onclick="generateCert('phd')">Claim Level 6 Certificate &rarr;</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= LEVEL 7: INDUSTRY PRO ================= -->
    <section id="level-pro" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 7 &middot; Industry Professional (Tape-Out Sign-Off)</span>
            <h2 class="level-title">Foundry Tape-Out Sign-Off: DRC, LVS, DFM, POCV &amp; Tape-Out</h2>
            <p class="level-subtitle">Navigate the multi-million dollar tape-out sign-off gauntlet: Calibre DRC/LVS, Parametric OCV (POCV), Antenna rule fixes, Metal Fill DFM, and Engineering Change Orders (ECO).</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. The Tape-Out Sign-Off Gauntlet</h3>
                <p>In high-volume semiconductor manufacturing, producing a full mask set at 3nm costs between <strong>$25M and $40M USD</strong>. A single physical design bug can brick the silicon, causing months of schedule delay and catastrophic financial loss.</p>
                <p>Before releasing final <strong>GDSII / OASIS</strong> layout files to TSMC, Samsung, or Intel Custom Foundry, the design must pass strict physical sign-off:</p>
                <ul>
                    <li><strong>DRC (Design Rule Checking):</strong> Validates hundreds of foundry geometric design rules (minimum wire width, spacing, enclosure, end-of-line spacing, via overlaps) to prevent lithographic shorts and opens.</li>
                    <li><strong>LVS (Layout Versus Schematic):</strong> Extracts the physical device connectivity from polygon shapes and verifies 100% 1-to-1 equivalence against the gate-level Verilog netlist.</li>
                    <li><strong>ERC (Electrical Rule Checking):</strong> Checks for substrate latch-up hazards, floating gates, and electrostatic discharge (ESD) clamp protection.</li>
                </ul>

                <h3>2. Parametric On-Chip Variation (POCV / LVF)</h3>
                <p>Traditional flat On-Chip Variation (OCV) applied uniform pessimism across all gates. At sub-5nm nodes, foundries mandate <strong>POCV (Parametric OCV)</strong> and <strong>Liberty Variation Format (LVF)</strong>:</p>
                <div class="formula-box">
                    $$\text{Gate Delay } D = \mu_D + k \cdot \sigma_D$$
                </div>
                <p>Where $\mu_D$ is nominal delay, $\sigma_D$ is standard deviation from random dopant fluctuation and line-edge roughness, and $k$ is the statistical sigma multiplier ($3\sigma$ to $4\sigma$), accounting for spatial correlation across the die.</p>

                <h3>3. DFM, Metal Fill &amp; Engineering Change Orders (ECO)</h3>
                <p>To ensure Chemical Mechanical Planarization (CMP) uniformity during fab polishing, <strong>Design for Manufacturability (DFM)</strong> engines insert dummy metal fill patterns into whitespace to satisfy 20%–75% metal density rules. Late timing and functional fixes are committed via <strong>Metal-Only Engineering Change Orders (ECOs)</strong>, rewiring pre-placed spare gates using only top metal masks, saving millions in base-layer mask re-spins!</p>
            </div>

            <!-- Lab: Foundry Tape-Out Sign-Off Console -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#127981; Tape-Out Sign-Off &amp; POCV Console</span>
                    <span class="lab-badge">Level 7 Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Select sign-off PVT corners, statistical variation sigma, metal fill coverage, and residual violations to determine the final Tape-Out Sign-Off Authorization Verdict.</p>

                <div class="lab-ctrl-group">
                    <label><span>Sign-Off Corner (PVT):</span></label>
                    <select id="proCornerSelect" onchange="updateProLab()">
                        <option value="SSG">Slow-Slow-Global (0.65V, 125°C - Worst Setup)</option>
                        <option value="TT">Typical-Typical (0.75V, 25°C - Nominal)</option>
                        <option value="FFG">Fast-Fast-Global (0.85V, -40°C - Worst Hold)</option>
                    </select>
                </div>

                <div class="lab-ctrl-group">
                    <label><span>POCV Statistical Sigma:</span> <strong id="proSigmaVal">3.0 σ (99.87%)</strong></label>
                    <input type="range" id="proSigmaSlider" min="1.0" max="4.0" step="0.5" value="3.0" oninput="updateProLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>DFM Metal Fill Density:</span> <strong id="proFillVal">45% Coverage</strong></label>
                    <input type="range" id="proFillSlider" min="10" max="80" step="5" value="45" oninput="updateProLab()">
                </div>

                <div class="lab-ctrl-group">
                    <label><span>Unresolved DRC Violations:</span> <strong id="proDrcVal">0 Violations</strong></label>
                    <input type="range" id="proDrcSlider" min="0" max="10" step="1" value="0" oninput="updateProLab()">
                </div>

                <div class="lab-display">
                    <div class="lab-row"><span>Worst Negative Slack (WNS):</span> <span id="proWns" style="color:#8fd400;font-weight:800;">+24 ps (TIMING CLOSED)</span></div>
                    <div class="lab-row"><span>Calibre DRC Status:</span> <span id="proDrcStatus" style="color:#8fd400;">CLEAN (0 Errors)</span></div>
                    <div class="lab-row"><span>DFM CMP Uniformity:</span> <span id="proDfmStatus" style="color:#8fd400;">OPTIMAL (Within 20-75% window)</span></div>
                    <div class="lab-row"><span>Tape-Out Verdict:</span> <span id="proVerdict" style="color:#38bdf8;font-size:1.1rem;font-weight:850;">TAPE-OUT APPROVED (GO)</span></div>
                </div>
            </div>
        </div>

        <!-- Level 7 Quiz -->
        <div class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">&#127919; Level 7 Knowledge Check: Foundry Sign-Off &amp; Tape-Out</div>
                <div class="quiz-score-badge" id="proScore">Score: 0 / 3</div>
            </div>

            <div class="question-block" data-q="pro1">
                <div class="question-text">1. Why do commercial semiconductor foundries strictly mandate minimum and maximum metal density rules (e.g., 20% to 75% per tile window) across all BEOL metal layers?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('pro1', 0, false)">A) To make sure the chip is visually reflective under a microscope</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 1, true)">B) To prevent chemical mechanical planarization (CMP) dishing and erosion defects during wafer polishing</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 2, false)">C) To absorb ambient electromagnetic radiation from wireless cell towers</button>
                    <button class="option-btn" onclick="checkQuiz('pro1', 3, false)">D) To increase the overall electrical resistance of the power grid</button>
                </div>
                <div class="explanation-box" id="expl-pro1"></div>
            </div>

            <div class="question-block" data-q="pro2">
                <div class="question-text">2. During sign-off timing analysis, what is the primary advantage of Parametric On-Chip Variation (POCV / LVF) over traditional flat On-Chip Variation (flat OCV)?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('pro2', 0, true)">A) POCV replaces excessive worst-case margin compounding with statistical Gaussian modeling, eliminating artificial pessimism while preserving yield</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 1, false)">B) POCV guarantees all gate delays are zero</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 2, false)">C) POCV eliminates the need to run DRC and LVS checks</button>
                    <button class="option-btn" onclick="checkQuiz('pro2', 3, false)">D) POCV runs exclusively in software without needing standard cell libraries</button>
                </div>
                <div class="explanation-box" id="expl-pro2"></div>
            </div>

            <div class="question-block" data-q="pro3">
                <div class="question-text">3. When late timing or functional bugs are discovered after routing, why are Engineering Change Orders (ECOs) preferred over re-running full Place &amp; Route?</div>
                <div class="options-grid">
                    <button class="option-btn" onclick="checkQuiz('pro3', 0, false)">A) ECOs allow the chip to be fabricated out of gallium nitride instead of silicon</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 1, false)">B) Re-running place and route deletes all intellectual property</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 2, true)">C) ECOs modify only spare gates and local routing, preserving the qualified timing closure, DRC cleanliness, and base-mask investment</button>
                    <button class="option-btn" onclick="checkQuiz('pro3', 3, false)">D) ECOs bypass the need for lithography mask creation</button>
                </div>
                <div class="explanation-box" id="expl-pro3"></div>
            </div>

            <!-- Level 7 Completion Badge & Certificate -->
            <div style="text-align:center;margin:28px 0;">
                <a href="/request-assessment/" class="cert-btn" style="display:inline-block;margin-top:10px;">Request Architecture &amp; Tapeout Assessment &rarr;</a>
            </div>

            <div class="cert-banner" id="badge-pro">
                <h4>Distinguished Chip Design &amp; Tape-Out Fellow!</h4>
                <p>Exceptional mastery! You have completed the entire CFS Chip Design curriculum from Level 1 to Level 7!</p>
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
        <a href="/placeroute.php">Place &amp; Route</a> &bull;
        <a href="/systolic.php">Systolic Array</a> &bull;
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

    const sec = document.getElementById('level-' + levelKey);
    if (sec) sec.classList.add('active');

    const btn = Array.from(document.querySelectorAll('.level-tab-btn')).find(b => b.getAttribute('onclick') && b.getAttribute('onclick').includes(levelKey));
    if (btn) btn.classList.add('active');

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Lab 1: Kids Logic Gate City Builder
let elemSwitchA = 1;
let elemSwitchB = 1;

function toggleElemSwitch(sw) {
    if (sw === 'A') {
        elemSwitchA = elemSwitchA === 1 ? 0 : 1;
        document.getElementById('elemSwitchAText').innerText = elemSwitchA === 1 ? 'ON (1)' : 'OFF (0)';
        document.getElementById('elemSwitchAText').style.color = elemSwitchA === 1 ? '#8fd400' : '#a3a3a3';
    } else {
        elemSwitchB = elemSwitchB === 1 ? 0 : 1;
        document.getElementById('elemSwitchBText').innerText = elemSwitchB === 1 ? 'ON (1)' : 'OFF (0)';
        document.getElementById('elemSwitchBText').style.color = elemSwitchB === 1 ? '#8fd400' : '#a3a3a3';
    }
    updateElemLab();
}

function updateElemLab() {
    const gate = document.getElementById('elemGateSelect').value;
    let out = 0;
    let status = '';

    if (gate === 'AND') {
        out = (elemSwitchA === 1 && elemSwitchB === 1) ? 1 : 0;
        status = out === 1 ? '🏙️ Metropolis Spaceport: POWERED ON!' : '⚠️ Dark District: Needs Switch A AND B';
    } else if (gate === 'OR') {
        out = (elemSwitchA === 1 || elemSwitchB === 1) ? 1 : 0;
        status = out === 1 ? '💡 City Skyline Lights: GLOWING BRIGHT!' : '⚠️ All Power Generators Inactive';
    } else if (gate === 'XOR') {
        out = (elemSwitchA !== elemSwitchB) ? 1 : 0;
        status = out === 1 ? '🚦 Monorail Switching Line: CLEAR TO GO!' : '🛑 Monorail Locked (Inputs Equal)';
    } else if (gate === 'NOT') {
        out = (elemSwitchA === 1) ? 0 : 1;
        status = out === 1 ? '🔄 Magic Inverter: District Power Inverted ON!' : '🔄 Magic Inverter: District Power Inverted OFF!';
    }

    document.getElementById('elemOutputState').innerText = out === 1 ? '1 (HIGH / ON)' : '0 (LOW / OFF)';
    document.getElementById('elemOutputState').style.color = out === 1 ? '#38bdf8' : '#a3a3a3';
    document.getElementById('elemCityStatus').innerText = status;
    document.getElementById('elemBinaryCode').innerText = '0b' + out;
    document.getElementById('elemElectronFlow').innerText = out === 1 ? 'Active (3.2 billion pulses/sec)' : 'Blocked (0 pulses/sec)';
}

// Lab 2: 4-Bit Binary Adder & MUX
function updateMidLab() {
    const a = parseInt(document.getElementById('midASlider').value, 10);
    const b = parseInt(document.getElementById('midBSlider').value, 10);
    const op = document.getElementById('midOpSelect').value;

    document.getElementById('midAVal').innerText = a + ' (0b' + a.toString(2).padStart(4, '0') + ')';
    document.getElementById('midBVal').innerText = b + ' (0b' + b.toString(2).padStart(4, '0') + ')';

    let res = 0;
    let carry = 0;
    let delay = 120;

    if (op === 'ADD') {
        res = a + b;
        carry = res > 15 ? 1 : 0;
        delay = 120 + (carry * 25);
    } else if (op === 'SUB') {
        res = (a - b);
        carry = res < 0 ? 1 : 0;
        if (res < 0) res = (res + 16) % 16;
        delay = 135;
    } else if (op === 'AND') {
        res = a & b;
        carry = 0;
        delay = 65;
    } else if (op === 'XOR') {
        res = a ^ b;
        carry = 0;
        delay = 85;
    }

    document.getElementById('midBinOut').innerText = '0b' + res.toString(2).padStart(4, '0') + ' (' + res + ')';
    document.getElementById('midDecOut').innerText = res.toString();
    document.getElementById('midCarryFlag').innerText = carry === 1 ? '1 (Overflow / Borrow Active)' : '0 (No Overflow)';
    document.getElementById('midCarryFlag').style.color = carry === 1 ? '#fbbf24' : '#8fd400';
    document.getElementById('midGateDelay').innerText = delay + ' ps (Standard Cell Gate Delay)';
}

// Lab 3: Clock Frequency & Slack Engine
function updateHighLab() {
    const freq = parseFloat(document.getElementById('highFreqSlider').value);
    const gates = parseInt(document.getElementById('highGatesSlider').value, 10);
    const tcq = parseInt(document.getElementById('highTcqSlider').value, 10);
    const skew = parseInt(document.getElementById('highSkewSlider').value, 10);

    document.getElementById('highFreqVal').innerText = freq.toFixed(2) + ' GHz';
    document.getElementById('highGatesVal').innerText = gates + ' Gates';
    document.getElementById('highTcqVal').innerText = tcq + ' ps';
    document.getElementById('highSkewVal').innerText = (skew >= 0 ? '+' : '') + skew + ' ps';

    const tclk = Math.round(1000 / freq); // ps
    const gateDelay = 25; // ps per gate
    const tcomb = gates * gateDelay;
    const tsetup = 40; // ps
    const slack = tclk + skew - tcq - tcomb - tsetup;
    const tmin = Math.max(80, tcq + tcomb + tsetup - skew);
    const fmax = (1000 / tmin).toFixed(2);

    document.getElementById('highTclk').innerText = tclk + ' ps';
    document.getElementById('highTcomb').innerText = tcomb + ' ps';

    const slackElem = document.getElementById('highSlack');
    if (slack >= 0) {
        slackElem.innerText = '+' + slack + ' ps (MET)';
        slackElem.style.color = '#8fd400';
    } else {
        slackElem.innerText = slack + ' ps (VIOLATION)';
        slackElem.style.color = '#ef4444';
    }

    document.getElementById('highFmax').innerText = fmax + ' GHz';
}

// Lab 4: Static Timing Analysis (STA) Engine
function updateColLab() {
    const tclk = parseInt(document.getElementById('colTclkSlider').value, 10);
    const data = parseInt(document.getElementById('colDataSlider').value, 10);
    const cload = parseInt(document.getElementById('colCloadSlider').value, 10);
    const unc = parseInt(document.getElementById('colUncSlider').value, 10);

    document.getElementById('colTclkVal').innerText = tclk + ' ps (' + (1000 / tclk).toFixed(2) + ' GHz)';
    document.getElementById('colDataVal').innerText = data + ' ps';
    document.getElementById('colCloadVal').innerText = cload + ' fF';
    document.getElementById('colUncVal').innerText = unc + ' ps';

    const capDelay = Math.round(cload * 4.0); // 4 ps per fF
    const tarr = data + capDelay;
    const tsetup = 40;
    const treq = tclk - unc - tsetup;
    const wns = treq - tarr;

    document.getElementById('colCapDelay').innerText = '+' + capDelay + ' ps';
    document.getElementById('colTarr').innerText = tarr + ' ps';
    document.getElementById('colTreq').innerText = treq + ' ps';

    const wnsElem = document.getElementById('colWns');
    const verdictElem = document.getElementById('colVerdict');

    if (wns >= 0) {
        wnsElem.innerText = '+' + wns + ' ps (MET)';
        wnsElem.style.color = '#8fd400';
        verdictElem.innerText = 'PASS (Timing Closed)';
        verdictElem.style.color = '#8fd400';
    } else {
        wnsElem.innerText = wns + ' ps (VIOLATION)';
        wnsElem.style.color = '#ef4444';
        verdictElem.innerText = 'FAIL: Negative Slack (Fix with buffering/sizing)';
        verdictElem.style.color = '#ef4444';
    }
}

// Lab 5: Floorplan & CTS Optimizer
function updateMasLab() {
    const util = parseInt(document.getElementById('masUtilSlider').value, 10);
    const macro = parseInt(document.getElementById('masMacroSlider').value, 10);
    const pdn = parseInt(document.getElementById('masPdnSlider').value, 10);
    const cts = parseInt(document.getElementById('masCtsSlider').value, 10);

    document.getElementById('masUtilVal').innerText = util + '%';
    document.getElementById('masMacroVal').innerText = macro + '%';
    document.getElementById('masPdnVal').innerText = pdn + '% Coverage';
    document.getElementById('masCtsVal').innerText = cts + ' Stages';

    const baseStdCellArea = 2.5; // mm2
    const totalArea = ((baseStdCellArea / (util / 100)) * (1 + (macro / 100))).toFixed(2);
    const hpwl = (Math.sqrt(parseFloat(totalArea)) * 12.5).toFixed(1);

    // IR drop scales inversely with PDN mesh density
    const irDropMv = Math.round(180 / (pdn / 4));
    const irDropPct = (irDropMv / 7.5).toFixed(1); // on 0.75V Vdd

    const ctsBuffers = Math.round(Math.pow(2.8, cts) * 120);

    document.getElementById('masDieArea').innerText = totalArea + ' mm²';
    document.getElementById('masHpwl').innerText = hpwl + ' km';

    const irElem = document.getElementById('masIrDrop');
    irElem.innerText = irDropMv + ' mV (' + irDropPct + '% Vdd)';
    irElem.style.color = irDropMv <= 45 ? '#8fd400' : '#fbbf24';

    document.getElementById('masCtsBuffers').innerText = ctsBuffers.toLocaleString() + ' Buffers';

    const congElem = document.getElementById('masCongestion');
    if (util <= 70 && pdn <= 22) {
        congElem.innerText = 'LOW / OPTIMAL (Easy Routing Closure)';
        congElem.style.color = '#8fd400';
    } else if (util <= 80) {
        congElem.innerText = 'MODERATE (DRC Cleanable with Pin Spreading)';
        congElem.style.color = '#38bdf8';
    } else {
        congElem.innerText = 'HIGH CONGESTION (DRC Routing Risk)';
        congElem.style.color = '#ef4444';
    }
}

// Lab 6: PPA Multi-Objective Engine
function updatePhdLab() {
    const vdd = parseFloat(document.getElementById('phdVddSlider').value);
    const freq = parseFloat(document.getElementById('phdFreqSlider').value);
    const hvt = parseInt(document.getElementById('phdHvtSlider').value, 10);
    const gate = parseInt(document.getElementById('phdGateSlider').value, 10);

    document.getElementById('phdVddVal').innerText = vdd.toFixed(2) + ' V';
    document.getElementById('phdFreqVal').innerText = freq.toFixed(2) + ' GHz';
    document.getElementById('phdHvtVal').innerText = hvt + '% HVT / ' + (100 - hvt) + '% LVT';
    document.getElementById('phdGateVal').innerText = gate + '% Gated';

    // Dynamic power: P = alpha * C * V^2 * f * (1 - gate_saving)
    const effectiveC = 12.0; // nF
    const activityFactor = 0.15;
    const dynPwr = (activityFactor * effectiveC * Math.pow(vdd, 2) * freq * (1 - (gate / 100) * 0.65)).toFixed(1);

    // Leakage power: scales with Vdd and inversely with HVT
    const lvtRatio = (100 - hvt) / 100;
    const leakPwr = (vdd * (0.8 + lvtRatio * 7.5)).toFixed(1);

    const totalPwr = (parseFloat(dynPwr) + parseFloat(leakPwr)).toFixed(1);
    const edp = ((parseFloat(totalPwr) / freq) * (1000 / freq) * 0.05).toFixed(2);
    const tops = (freq * 51.2 * 1.0).toFixed(1);

    document.getElementById('phdDynPwr').innerText = dynPwr + ' W';
    document.getElementById('phdLeakPwr').innerText = leakPwr + ' W';
    document.getElementById('phdTotalPwr').innerText = totalPwr + ' W';
    document.getElementById('phdEdp').innerText = edp + ' pJ·ns';
    document.getElementById('phdTops').innerText = tops + ' TOPS';
}

// Lab 7: Tape-Out Sign-Off & POCV Console
function updateProLab() {
    const corner = document.getElementById('proCornerSelect').value;
    const sigma = parseFloat(document.getElementById('proSigmaSlider').value);
    const fill = parseInt(document.getElementById('proFillSlider').value, 10);
    const drc = parseInt(document.getElementById('proDrcSlider').value, 10);

    document.getElementById('proSigmaVal').innerText = sigma.toFixed(1) + ' σ (' + (sigma === 3 ? '99.87%' : (sigma === 4 ? '99.99%' : '95.4%')) + ')';
    document.getElementById('proFillVal').innerText = fill + '% Coverage';
    document.getElementById('proDrcVal').innerText = drc + ' Violation' + (drc === 1 ? '' : 's');

    let baseWns = corner === 'SSG' ? 45 : (corner === 'TT' ? 120 : 180);
    const sigmaPenalty = Math.round((sigma - 1.0) * 14);
    const finalWns = baseWns - sigmaPenalty;

    const wnsElem = document.getElementById('proWns');
    if (finalWns >= 0) {
        wnsElem.innerText = '+' + finalWns + ' ps (TIMING CLOSED)';
        wnsElem.style.color = '#8fd400';
    } else {
        wnsElem.innerText = finalWns + ' ps (SETUP VIOLATION)';
        wnsElem.style.color = '#ef4444';
    }

    const drcElem = document.getElementById('proDrcStatus');
    if (drc === 0) {
        drcElem.innerText = 'CLEAN (0 Errors - Calibre DRC Signed Off)';
        drcElem.style.color = '#8fd400';
    } else {
        drcElem.innerText = 'FATAL: ' + drc + ' Unresolved DRC Errors (Mask Blocked)';
        drcElem.style.color = '#ef4444';
    }

    const dfmElem = document.getElementById('proDfmStatus');
    const dfmPass = (fill >= 20 && fill <= 75);
    if (dfmPass) {
        dfmElem.innerText = 'OPTIMAL (' + fill + '% within 20-75% CMP rule)';
        dfmElem.style.color = '#8fd400';
    } else {
        dfmElem.innerText = 'VIOLATION (' + fill + '% out of 20-75% CMP window)';
        dfmElem.style.color = '#ef4444';
    }

    const verdictElem = document.getElementById('proVerdict');
    if (finalWns >= 0 && drc === 0 && dfmPass) {
        verdictElem.innerText = 'TAPE-OUT APPROVED (GO FOR MASK FABRICATION)';
        verdictElem.style.color = '#8fd400';
    } else {
        verdictElem.innerText = 'HOLD: REJECTED FOR MASK FABRICATION (NO-GO)';
        verdictElem.style.color = '#ef4444';
    }
}

// 21 Detailed Quiz Explanations
const quizExplanations = {
    elem1: {
        true: "Correct! In an AND gate, BOTH Switch A AND Switch B must be turned ON (1) for electricity to pass through.",
        false: "An AND gate requires BOTH inputs to be 1 to produce an output of 1. If either input is 0, the output is 0."
    },
    elem2: {
        true: "Correct! A NOT gate (inverter) always flips the input: sending in 1 produces 0, and sending in 0 produces 1.",
        false: "A NOT gate is an inverter that flips logic states: high (1) becomes low (0), and low (0) becomes high (1)."
    },
    elem3: {
        true: "Correct! Metal wires act as microscopic highways that carry high-speed electrical signals between logic gates.",
        false: "On-chip wires are microscopic metal interconnects (copper or cobalt) that route electrical signals between transistors."
    },
    mid1: {
        true: "Correct! An XOR (Exclusive-OR) gate outputs 1 when inputs are different ($0+1=1, 1+0=1$), which matches single-bit binary addition without carry.",
        false: "The XOR gate computes the Sum bit ($S = A \\oplus B$), while the AND gate computes the Carry bit ($C = A \\cdot B$)."
    },
    mid2: {
        true: "Correct! De Morgan's Theorem states that the complement of a product equals the sum of the complements: $\\overline{A \\cdot B} = \\overline{A} + \\overline{B}$.",
        false: "By De Morgan's Law, inverting an AND operation is equivalent to ORing the inverted inputs: $\\overline{A \\cdot B} = \\overline{A} + \\overline{B}$."
    },
    mid3: {
        true: "Correct! A multiplexer (MUX) is a digital selector that routes one of multiple input data streams to a single output line based on control select bits.",
        false: "A multiplexer acts as a data traffic switch, directing one of several input signals to the output according to the select line."
    },
    high1: {
        true: "Correct! Setup time ($T_{setup}$) is the critical interval before the active clock edge during which input data must remain perfectly stable.",
        false: "Setup time is the minimum required duration data must be stable before the clock edge to avoid latching invalid data."
    },
    high2: {
        true: "Correct! $T_{min} = T_{cq} + T_{comb} + T_{setup} = 40 + 160 + 50 = 250\\text{ ps}$. The frequency $f_{max} = 1/250\\text{ ps} = 4.0\\text{ GHz}$.",
        false: "The minimum clock period is the sum of delays: $40 + 160 + 50 = 250\\text{ ps}$. Inverting gives $1/250\\text{ ps} = 4.0\\text{ GHz}$."
    },
    high3: {
        true: "Correct! When an input changes inside the setup/hold aperture, the internal latch enters metastability, hovering between logic levels unpredictably.",
        false: "Violating the setup or hold aperture triggers metastability, causing internal output voltages to balance indeterminately before settling."
    },
    col1: {
        true: "Correct! Hold checks verify that new data launched on clock edge $N$ does not corrupt data being captured on that SAME edge $N$, so $T_{clk}$ cancels out entirely.",
        false: "Hold timing checks data stability on the same active clock edge, meaning hold margins are independent of the clock frequency."
    },
    col2: {
        true: "Correct! Standard cell NLDM Liberty (.lib) lookup tables index cell propagation delay against input transition time (slew) and output capacitive load ($C_{load}$).",
        false: "Non-Linear Delay Models compute propagation delay and output slew as a 2D function of input transition time and output capacitive load."
    },
    col3: {
        true: "Correct! A negative Worst Negative Slack ($WNS < 0$) signifies that data arrives after the required capture time, creating a setup timing failure.",
        false: "Negative slack means data arrives too late ($T_{arr} > T_{req}$), preventing the circuit from operating reliably at the target frequency."
    },
    mas1: {
        true: "Correct! Clock Tree Synthesis builds symmetrical buffer hierarchies to equalize propagation delays and minimize clock skew across all registers.",
        false: "CTS balances clock arrival times to minimize skew between launching and capturing flip-flops across the chip."
    },
    mas2: {
        true: "Correct! Dynamic IR drop decreases local $V_{dd}$, shrinking transistor gate overdrive $(V_{dd} - V_{th})$ and slowing down cell switching speeds.",
        false: "Resistive IR drop reduces the local supply voltage delivered to logic cells, which degrades drive current and increases gate propagation delay."
    },
    mas3: {
        true: "Correct! In distributed RC interconnect lines, Elmore delay scales quadratically with wire length ($O(L^2)$), mandating repeater buffer insertion on long routes.",
        false: "Because both total resistance and total capacitance scale with wire length, unbuffered interconnect delay increases quadratically as $L^2$."
    },
    phd1: {
        true: "Correct! Near threshold, the overdrive $(V_{dd} - V_{th})$ is miniscule, so any microscopic $V_{th}$ shift from process variation causes an exponential surge in delay.",
        false: "Operating near $V_{th}$ makes transistor drive current hypersensitive to random dopant fluctuations and line-edge roughness variations."
    },
    phd2: {
        true: "Correct! High-VT cells have lower subthreshold leakage and should be swapped onto paths with positive timing slack to save power without violating setup timing.",
        false: "HVT cells switch more slowly but drastically reduce leakage; deploying them on positive-slack non-critical paths cuts standby power with zero performance cost."
    },
    phd3: {
        true: "Correct! Silicon interposer micro-bumps and short interconnect traces have minuscule capacitance, eliminating the need for power-hungry 50-ohm transmission line drivers.",
        false: "2.5D chiplet interfaces (like UCIe) achieve high bandwidth density with sub-0.5 pJ/bit energy because short interposer lines do not require high-power SerDes PHYs."
    },
    pro1: {
        true: "Correct! Commercial foundries require strict metal density window rules to avoid dishing of soft copper and erosion of dielectric during CMP polishing.",
        false: "Metal density fill ensures uniform material hardness across the wafer during chemical-mechanical polishing (CMP), preventing catastrophic dishing."
    },
    pro2: {
        true: "Correct! POCV replaces pessimistic flat corner multipliers with statistical Gaussian distributions ($D = \\mu + k\\sigma$), removing artificial pessimism.",
        false: "Parametric OCV (POCV) models process variation as statistical Gaussian distributions across gates, eliminating the over-pessimism of flat OCV."
    },
    pro3: {
        true: "Correct! ECOs rewire pre-instantiated spare gates and edit only top routing layers, keeping base mask layers intact and saving millions of dollars.",
        false: "Engineering Change Orders (ECOs) preserve closed timing and tape-out sign-off by modifying only local wiring and spare cells rather than re-running the entire chip."
    }
};

const certData = {
    elem: { title: "Junior Silicon City Architect!", sub: "Level 1 Certificate", desc: "For understanding how logic gates and electrons form the building blocks of modern computer chips." },
    middle: { title: "Digital Logic Apprentice!", sub: "Level 2 Certificate", desc: "For mastering Boolean algebra, De Morgan's theorems, binary adders, and data multiplexers." },
    high: { title: "Sequential RTL Architect!", sub: "Level 3 Certificate", desc: "For mastering flip-flop timing apertures, clock skew, setup constraints, and pipeline budgeting." },
    college: { title: "Graduate STA &amp; Synthesis Engineer!", sub: "Level 4 Certificate", desc: "For understanding standard cell liberty models, timing graphs, capacitive slew penalties, and setup/hold closure." },
    master: { title: "Physical Design &amp; P&amp;R Master!", sub: "Level 5 Certificate", desc: "For commanding floorplanning, power distribution networks, HPWL placement algorithms, and clock tree synthesis." },
    phd: { title: "Distinguished Microarchitecture Fellow!", sub: "Level 6 Certificate", desc: "For doctoral-level mastery of PPA trade-offs, multi-VT synthesis, systolic compute microarchitectures, and 2.5D chiplet integration." },
    pro: { title: "Distinguished Chip Design &amp; Tape-Out Fellow!", sub: "Level 7 Certificate", desc: "Conferred for completing the entire CFS Chip Design curriculum from Level 1 foundations through tape-out readiness." }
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
    document.getElementById('certHash').innerText = 'CFS-CHD-L' + levelNum + '-' + Math.floor(10000000 + Math.random() * 90000000) + '-VERIFIED-' + certSlug;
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
      <div id="certSubtitle" style="font-size: 1.05rem; color: #1a1a1a; font-weight: 600; margin-bottom: 8px;">Digital Logic & Chip Architecture</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CHD-L1-00000000-VERIFIED</div>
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
