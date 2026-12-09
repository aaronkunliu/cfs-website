<?php
// CFS Wafer Manufacturing
// Standalone masterclasses from Level 1 to Level 7, up to 300mm Megafab Operations.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Wafer Manufacturing | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Wafer Manufacturing: comprehensive masterclasses & interactive fab simulators from Level 1 to Level 7 and megafab operations. Czochralski crystal growth, photolithography, Deal-Grove oxidation, CVD/PVD/ALD, CMP, EUV lithography, atomic layer etching, and fab yield modeling.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/wafermanufacturing.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Wafer Manufacturing | CFS Masterclasses">
    <meta property="og:description" content="Interactive masterclasses covering semiconductor wafer fabrication from Level 1 to Level 7 and 300mm megafab yield optimization.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/wafermanufacturing.php">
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
            display: flex; flex-direction: column; gap: 8px;
        }
        .option-label {
            display: flex; align-items: center; gap: 10px;
            background: #0e1622; border: 1px solid #1e2e40;
            padding: 10px 14px; border-radius: 6px; cursor: pointer;
            font-size: 0.88rem; color: #d4d4d4; transition: all 0.15s;
        }
        .option-label:hover { background: #162436; border-color: #76b900; color: #fff; }
        .option-label input[type="radio"] { accent-color: #76b900; }
        .option-label.correct { background: #064e3b !important; border-color: #76b900 !important; color: #d9f2b0 !important; font-weight: 600; }
        .option-label.incorrect { background: #450a0a !important; border-color: #ef4444 !important; color: #fca5a5 !important; }

        .quiz-explanation {
            display: none; background: #0b141e; border-left: 3px solid #76b900;
            padding: 10px 14px; border-radius: 0 6px 6px 0; margin-top: 10px;
            font-size: 0.85rem; color: #a3a3a3; line-height: 1.5;
        }
        .quiz-btn-submit {
            background: #76b900; color: #061814; font-weight: 750; font-size: 0.92rem;
            padding: 10px 20px; border-radius: 8px; border: none; cursor: pointer;
            transition: background 0.15s; margin-top: 0.5rem;
        }
        .quiz-btn-submit:hover { background: #0d8a6b; color: #fff; }

        /* Certificate Section */
        .cert-card {
            background: linear-gradient(135deg, rgba(118,185,0, 0.15) 0%, rgba(56, 189, 248, 0.15) 100%);
            border: 1px solid #76b900; border-radius: 12px; padding: 2rem;
            margin-top: 2rem; text-align: center;
        }
        .cert-title { font-size: 1.4rem; font-weight: 800; color: #8fd400; margin-bottom: 0.5rem; }
        .cert-desc { color: #d4d4d4; font-size: 0.95rem; max-width: 600px; margin: 0 auto 1.5rem; }
        .cert-form { display: flex; gap: 10px; max-width: 480px; margin: 0 auto 18px; justify-content: center; flex-wrap: wrap; }
        .cert-input {
            flex: 1; background: #000000; border: 1px solid #3a3a3a;
            color: #fff; padding: 10px 14px; border-radius: 6px; font-size: 0.92rem; outline: none;
        }
        .cert-btn {
            background: #76b900; border: none; color: #061814; font-weight: 750;
            padding: 10px 20px; border-radius: 6px; cursor: pointer; transition: background 0.15s;
        }
        .cert-btn:hover { background: #0d8a6b; color: #fff; }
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
        .cert-box {
            display: none; background: #000000; border: 2px solid #76b900;
            border-radius: 10px; padding: 2rem; max-width: 640px; margin: 1.5rem auto 0;
            text-align: center; position: relative;
        }
        .cert-box-title { font-size: 1.5rem; font-weight: 850; color: #fff; margin-bottom: 0.5rem; letter-spacing: 0.03em; }
        .cert-box-sub { font-size: 0.9rem; color: #76b900; text-transform: uppercase; font-weight: 700; margin-bottom: 1.25rem; }
        .cert-box-body { font-size: 1rem; color: #d4d4d4; margin-bottom: 1.5rem; line-height: 1.6; }
        .cert-box-meta { display: flex; justify-content: space-around; border-top: 1px solid #2a2a2a; padding-top: 1rem; font-size: 0.82rem; color: #8a8a8a; }

        /* Footer */
        .footer {
            border-top: 1px solid #2a2a2a; background: #0f0f0f;
            padding: 3rem 1.5rem 2rem; text-align: center; font-size: 0.85rem; color: #8a8a8a;
        }
        .footer a { color: #a3a3a3; }
        .footer a:hover { color: #76b900; }
        .footer-links { display: flex; justify-content: center; gap: 20px; margin-bottom: 1.5rem; flex-wrap: wrap; }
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
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
        </svg>
        <span>CFS Wafer Manufacturing</span>
    </a>
    <nav class="header-nav">
        <a href="/">Platform Home</a>
        <a href="/materials.php">Materials Univ</a>
        <a href="/devices.php">Device Univ</a>
        <a href="/chipdesign.php">Chip Design Univ</a>
        <a href="/wafermanufacturing.php" style="color:#76b900;font-weight:700;">Wafer Fab Univ</a>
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
    <div class="hero-badge">&#127981; Silicon Architecture &amp; Wafer Manufacturing Education</div>
    <h1>Master Semiconductor Wafer Fabrication<br>From Sand to Atomic Scale Megafabs</h1>
    <p class="hero-desc">Comprehensive online masterclasses covering Front-End-of-Line (FEOL) and Back-End-of-Line (BEOL) 300mm wafer processing. Journey from quartz sand and Czochralski boule crystal growth to photolithography, Deal-Grove oxidation, CVD/PVD/ALD thin films, CMP planarization, EUV lithography, atomic layer etching, and commercial megafab yield engineering.</p>
    
    <div class="hero-metrics">
        <div class="metric-card">
            <div class="metric-num">7</div>
            <div class="metric-lbl">Academic Levels</div>
        </div>
        <div class="metric-card">
            <div class="metric-num">7</div>
            <div class="metric-lbl">Interactive Fab Labs</div>
        </div>
        <div class="metric-card">
            <div class="metric-num">21</div>
            <div class="metric-lbl">Mastery Quizzes</div>
        </div>
        <div class="metric-card">
            <div class="metric-num">100%</div>
            <div class="metric-lbl">Self-Graded Rigor</div>
        </div>
    </div>
</section>

<!-- Level Navigation Tabs -->
<div class="levels-nav-wrap">
    <nav class="levels-nav" id="levelsNav">
        <button class="level-tab-btn active" onclick="switchLevel(1)">
            <span>&#128118;</span> 1. Level 1
        </button>
        <button class="level-tab-btn" onclick="switchLevel(2)">
            <span>&#129302;</span> 2. Level 2
        </button>
        <button class="level-tab-btn" onclick="switchLevel(3)">
            <span>&#128218;</span> 3. Level 3
        </button>
        <button class="level-tab-btn" onclick="switchLevel(4)">
            <span>&#127891;</span> 4. College Undergrad (BS)
        </button>
        <button class="level-tab-btn" onclick="switchLevel(5)">
            <span>&#128300;</span> 5. Master of Science (MS)
        </button>
        <button class="level-tab-btn" onclick="switchLevel(6)">
            <span>&#127979;</span> 6. PhD Research
        </button>
        <button class="level-tab-btn" onclick="switchLevel(7)">
            <span>&#127981;</span> 7. Industry Megafab Pro
        </button>
    </nav>
</div>

<!-- Main Course Container -->
<main class="course-container">

    <!-- ==========================================
         LEVEL 1: LEVEL 1
         ========================================== -->
    <section id="level-1" class="level-section active">
        <div class="level-header">
            <span class="level-badge-tag">Level 1</span>
            <h2 class="level-title">The Secret Silicon Kitchen &amp; The 300mm Pizza</h2>
            <p class="level-subtitle">Discover how ordinary beach sand is transformed into the world's flattest glass mirror discs inside a dust-free cleanroom kingdom.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. Turning Beach Sand into Crystal Gold</h3>
                <p>Did you know every computer chip inside your phone, tablet, and gaming console starts out as ordinary beach sand? Sand is made of <strong>silicon dioxide</strong> ($SiO_2$). In super-hot furnaces reaching 2,000&deg;C (hotter than volcanic lava!), oxygen atoms are stripped away to leave pure molten silicon.</p>
                <p>To make chips, the silicon must be ultra-pure &mdash; <strong>99.9999999% pure</strong> (known as <em>nine nines</em>). Out of one billion atoms, only a single unwanted atom is allowed to slip in!</p>

                <div class="callout-box">
                    <strong>The Czochralski Recipe:</strong> A small seed crystal of silicon is dipped into a glowing bath of molten silicon and spun like a lollipop while being pulled up slowly. As it cools, it grows into a giant, heavy crystal cylinder called an <strong>ingot</strong> or <strong>boule</strong>.
                </div>

                <h3>2. Slicing the Silicon Salami</h3>
                <p>Once the giant ingot cools down, high-speed diamond wire saws slice it into ultra-thin shiny discs called <strong>wafers</strong>. Standard modern wafers measure <strong>300 millimeters</strong> (about 12 inches) across &mdash; the exact size of a large pepperoni pizza!</p>
                <p>These discs are then polished with special diamond paste until they become the flattest, shiniest mirrors on planet Earth. If a 300mm silicon wafer were enlarged to the size of the entire city of San Francisco, the biggest bump on its surface would be smaller than a grain of sugar!</p>

                <h3>3. The Dust-Free Bunny Suit Kingdom</h3>
                <p>Why do engineers wear funny puffy white suits called <strong>bunny suits</strong>? A single speck of dust, an eyelash, or a flake of skin is hundreds of times larger than the microscopic transistors built on a wafer. If one speck lands on a wafer, it acts like a boulder falling on a miniature highway, destroying millions of circuits!</p>
                <ul>
                    <li><strong>Cleanroom Air:</strong> Gigantic HEPA filters blow filtered air downwards to sweep away microscopic floating particles.</li>
                    <li><strong>Sticky Mats:</strong> Before entering, engineers walk over tacky mats to pull dirt off their boots.</li>
                    <li><strong>Air Showers:</strong> High-speed hurricane wind jets blast engineers for 30 seconds before they enter the fabrication bay.</li>
                </ul>
            </div>

            <!-- Interactive Simulator 1 -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#127981; Ingot Growth &amp; Wafer Slicer</span>
                    <span class="lab-badge">Level 1 Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Grow your own single-crystal silicon boule and slice it into 300mm wafer discs!</p>

                <div class="lab-ctrl-group">
                    <label><span>Melt Furnace Temp: <b id="l1_temp_val">1420 &deg;C</b></span></label>
                    <input type="range" id="l1_temp" min="1400" max="1550" value="1420" oninput="simLevel1()">
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Crystal Pull Rate: <b id="l1_pull_val">1.5 mm/min</b></span></label>
                    <input type="range" id="l1_pull" min="0.5" max="3.0" step="0.1" value="1.5" oninput="simLevel1()">
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Slice Thickness: <b id="l1_thick_val">775 &mu;m</b></span></label>
                    <input type="range" id="l1_thick" min="500" max="1000" step="25" value="775" oninput="simLevel1()">
                </div>

                <div style="background:#000000;border:1px solid #2a2a2a;border-radius:8px;padding:12px;text-align:center;">
                    <svg id="l1_svg" width="100%" height="170" viewBox="0 0 280 170">
                        <!-- Crucible and Melt -->
                        <rect x="50" y="110" width="180" height="50" rx="8" fill="#2a2a2a" stroke="#3a3a3a" stroke-width="2"/>
                        <path id="l1_melt_path" d="M 54 125 Q 140 135 226 125 L 226 156 Q 140 158 54 156 Z" fill="#ea580c"/>
                        <!-- Ingot -->
                        <rect id="l1_ingot_rect" x="115" y="30" width="50" height="85" rx="4" fill="#a3a3a3" stroke="#d4d4d4" stroke-width="1.5"/>
                        <!-- Seed pull rod -->
                        <line x1="140" y1="5" x2="140" y2="30" stroke="#f2f2f2" stroke-width="3"/>
                        <!-- Sliced wafers indicator -->
                        <g id="l1_wafers_sliced"></g>
                    </svg>
                </div>

                <div class="lab-display">
                    <div class="lab-row">
                        <span>Ingot Diameter:</span>
                        <span id="l1_diameter">300 mm (12 in)</span>
                    </div>
                    <div class="lab-row">
                        <span>Crystal Quality:</span>
                        <span id="l1_quality" style="color:#76b900;">100% Monocrystalline</span>
                    </div>
                    <div class="lab-row">
                        <span>Wafers Sliced per Meter:</span>
                        <span id="l1_wafers">1,025 Wafers</span>
                    </div>
                    <div class="lab-row">
                        <span>Mirror Smoothness:</span>
                        <span id="l1_polish">0.2 nm (Atomic Flat)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz 1 -->
        <div class="quiz-section">
            <div class="quiz-header">
                <span class="quiz-title">&#128221; Level 1 Mastery Quiz: Silicon Sand to Wafers</span>
                <span class="quiz-score-badge" id="l1_quiz_badge">Score: 0/3</span>
            </div>

            <div class="question-block" id="q1_1">
                <div class="question-text">1. What is the main raw material dug from the earth used to make silicon wafers?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q1_1" value="0"> Table salt ($NaCl$)</label>
                    <label class="option-label"><input type="radio" name="q1_1" value="1"> Quartz beach sand ($SiO_2$)</label>
                    <label class="option-label"><input type="radio" name="q1_1" value="2"> Carbon coal chunks</label>
                    <label class="option-label"><input type="radio" name="q1_1" value="3"> Iron ore metal</label>
                </div>
                <div class="quiz-explanation" id="q1_1_exp">Correct! High-purity quartz beach sand (silicon dioxide, $SiO_2$) is reduced in arc furnaces to produce metallurgical-grade silicon, then distilled to 99.9999999% electronic purity.</div>
            </div>

            <div class="question-block" id="q1_2">
                <div class="question-text">2. Why must cleanroom engineers wear full-body bunny suits?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q1_2" value="0"> Because the cleanroom is kept at freezing Antarctic temperatures</label>
                    <label class="option-label"><input type="radio" name="q1_2" value="1"> To protect workers from bright flashing disco lights</label>
                    <label class="option-label"><input type="radio" name="q1_2" value="2"> To prevent human hair, skin flakes, and clothing dust from contaminating microscopic chip circuits</label>
                    <label class="option-label"><input type="radio" name="q1_2" value="3"> To help them jump higher like bunnies between manufacturing tools</label>
                </div>
                <div class="quiz-explanation" id="q1_2_exp">Correct! Humans shed hundreds of thousands of microscopic skin flakes and lint particles every minute. A single 1-micron particle can bridge electrical lines on a wafer and ruin an entire chip.</div>
            </div>

            <div class="question-block" id="q1_3">
                <div class="question-text">3. What is the standard diameter of modern commercial semiconductor wafers used in leading-edge fabs?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q1_3" value="0"> 50 mm (2 inches)</label>
                    <label class="option-label"><input type="radio" name="q1_3" value="1"> 100 mm (4 inches)</label>
                    <label class="option-label"><input type="radio" name="q1_3" value="2"> 300 mm (12 inches)</label>
                    <label class="option-label"><input type="radio" name="q1_3" value="3"> 1,000 mm (1 meter)</label>
                </div>
                <div class="quiz-explanation" id="q1_3_exp">Correct! 300 mm (12-inch) wafers are the industry workhorse standard for advanced logic and memory megafabs, maximizing gross die per wafer while maintaining structural rigidity.</div>
            </div>

            <button class="quiz-btn-submit" onclick="gradeQuiz(1)">Grade Level 1 Quiz</button>
        </div>

        <!-- Certificate 1 -->
        <div style="text-align:center;margin:28px 0;">
            <button class="quiz-btn-submit" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
        </div>

        <div class="cert-card">
            <div class="cert-title">&#127891; Level 1 Certification: Junior Silicon Apprentice</div>
            <p class="cert-desc">Score 100% on the Level 1 Quiz to earn your official CFS Junior Silicon Apprentice Certificate!</p>
            <div class="cert-form">
                <input type="text" class="cert-input" id="l1_name" placeholder="Enter your full name">
                <button class="cert-btn" onclick="generateCert(1)">Claim Certificate &rarr;</button>
            </div>
        </div>
    </section>

    <!-- ==========================================
         LEVEL 2: LEVEL 2
         ========================================== -->
    <section id="level-2" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 2</span>
            <h2 class="level-title">Photolithography Stencils &amp; Cleanroom Amber Light</h2>
            <p class="level-subtitle">Learn how chipmakers use liquid photoresist, light stencils (photomasks), and chemical developers to etch billions of microscopic pathways.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. Printing with Light: The Photolithography Process</h3>
                <p>How do you build circuits that are thousands of times thinner than a human hair? You can't use mechanical drills or tiny tweezers. Instead, chipmakers use <strong>photolithography</strong> &mdash; printing with ultraviolet (UV) light!</p>
                <p>The photolithography cycle consists of four primary steps:</p>
                <ul>
                    <li><strong>Spin Coating:</strong> A puddle of light-sensitive liquid called <strong>photoresist</strong> is dropped onto the wafer. The wafer spins at 4,000 RPM, spreading the resist into a perfectly smooth, uniform film only a few hundred nanometers thick.</li>
                    <li><strong>Soft Bake:</strong> The wafer is gently baked on a hotplate to evaporate solvents and solidify the resist.</li>
                    <li><strong>Exposure:</strong> Intense UV light shines through a glass stencil called a <strong>photomask</strong> (or reticle). High-precision reduction lenses shrink the stencil image by 4x and focus it onto the wafer.</li>
                    <li><strong>Development:</strong> The wafer is bathed in developer chemical. In <em>positive photoresist</em>, the light-exposed areas dissolve away, revealing windows to the layer underneath!</li>
                </ul>

                <div class="callout-box">
                    <strong>Why Yellow/Amber Light?</strong> Have you ever wondered why lithography bays are lit with bright yellow or amber lights? Standard white room lights contain blue and ultraviolet rays that would ruin and expose the light-sensitive photoresist before it even reaches the scanner!
                </div>

                <h3>2. Etching: Carving the Silicon Highway</h3>
                <p>Once the photoresist pattern is developed, the wafer undergoes <strong>etching</strong>. Strong chemicals or energized plasma ions eat away the exposed wafer regions, while the remaining photoresist acts like a protective umbrella shield.</p>
                <p>After etching is finished, the remaining photoresist is stripped away using oxygen plasma (a process called <em>ashing</em>), leaving behind perfectly formed microscopic trenches and ridges.</p>
            </div>

            <!-- Interactive Simulator 2 -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#128300; Lithography Stencil &amp; Resist Lab</span>
                    <span class="lab-badge">Level 2 Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Adjust spin speed, UV dose, and photoresist type to expose circuit patterns!</p>

                <div class="lab-ctrl-group">
                    <label><span>Spin Coater Speed: <b id="l2_rpm_val">4000 RPM</b></span></label>
                    <input type="range" id="l2_rpm" min="1500" max="6000" step="500" value="4000" oninput="simLevel2()">
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Resist Chemistry:</span></label>
                    <select id="l2_type" onchange="simLevel2()">
                        <option value="pos">Positive Photoresist (Exposed dissolves)</option>
                        <option value="neg">Negative Photoresist (Exposed hardens)</option>
                    </select>
                </div>
                <div class="lab-ctrl-group">
                    <label><span>UV Light Dose: <b id="l2_dose_val">35 mJ/cm&sup2;</b></span></label>
                    <input type="range" id="l2_dose" min="10" max="70" value="35" oninput="simLevel2()">
                </div>

                <div style="background:#000000;border:1px solid #2a2a2a;border-radius:8px;padding:12px;text-align:center;">
                    <svg id="l2_svg" width="100%" height="150" viewBox="0 0 280 150">
                        <!-- UV Light Beams -->
                        <g id="l2_uv_beams">
                            <line x1="80" y1="10" x2="80" y2="50" stroke="#a855f7" stroke-width="3" stroke-dasharray="4"/>
                            <line x1="100" y1="10" x2="100" y2="50" stroke="#a855f7" stroke-width="3" stroke-dasharray="4"/>
                            <line x1="180" y1="10" x2="180" y2="50" stroke="#a855f7" stroke-width="3" stroke-dasharray="4"/>
                            <line x1="200" y1="10" x2="200" y2="50" stroke="#a855f7" stroke-width="3" stroke-dasharray="4"/>
                        </g>
                        <!-- Photomask Reticle -->
                        <rect x="40" y="48" width="200" height="8" fill="#3a3a3a"/>
                        <rect x="70" y="48" width="40" height="8" fill="none" stroke="#38bdf8" stroke-width="1.5"/>
                        <rect x="170" y="48" width="40" height="8" fill="none" stroke="#38bdf8" stroke-width="1.5"/>
                        <text x="140" y="43" fill="#a3a3a3" font-size="9" text-anchor="middle">Photomask Reticle</text>
                        <!-- Silicon Substrate -->
                        <rect x="40" y="110" width="200" height="30" rx="3" fill="#2a2a2a" stroke="#555555" stroke-width="1.5"/>
                        <text x="140" y="128" fill="#d4d4d4" font-size="10" text-anchor="middle">Silicon Wafer Substrate</text>
                        <!-- Photoresist Layer -->
                        <g id="l2_pr_group">
                            <rect id="l2_pr_rect" x="40" y="90" width="200" height="20" fill="#f59e0b" opacity="0.85"/>
                        </g>
                    </svg>
                </div>

                <div class="lab-display">
                    <div class="lab-row">
                        <span>Resist Film Thickness:</span>
                        <span id="l2_thick">320 nm</span>
                    </div>
                    <div class="lab-row">
                        <span>Exposure State:</span>
                        <span id="l2_status" style="color:#76b900;">Optimal Dose (Pattern Sharp)</span>
                    </div>
                    <div class="lab-row">
                        <span>Printed Feature Line:</span>
                        <span id="l2_cd">45 nm Critical Dimension</span>
                    </div>
                    <div class="lab-row">
                        <span>Pattern Fidelity:</span>
                        <span id="l2_fidelity">98.4% Contrast</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz 2 -->
        <div class="quiz-section">
            <div class="quiz-header">
                <span class="quiz-title">&#128221; Level 2 Mastery Quiz: Photolithography &amp; Etch</span>
                <span class="quiz-score-badge" id="l2_quiz_badge">Score: 0/3</span>
            </div>

            <div class="question-block" id="q2_1">
                <div class="question-text">1. Why are semiconductor photolithography cleanrooms lit with amber or yellow light?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q2_1" value="0"> Because yellow light bulbs use less electricity than blue ones</label>
                    <label class="option-label"><input type="radio" name="q2_1" value="1"> Because white light contains ultraviolet and blue wavelengths that would accidentally expose photoresist</label>
                    <label class="option-label"><input type="radio" name="q2_1" value="2"> Because yellow light repels insects from entering the fab</label>
                    <label class="option-label"><input type="radio" name="q2_1" value="3"> Because it makes silicon wafers look more golden and valuable</label>
                </div>
                <div class="quiz-explanation" id="q2_1_exp">Correct! Photoresist is chemically tuned to react to ultraviolet and short blue wavelengths. Amber/yellow lighting (above 500 nm wavelength) prevents accidental ambient exposure.</div>
            </div>

            <div class="question-block" id="q2_2">
                <div class="question-text">2. What happens to the light-exposed areas of a positive photoresist during chemical development?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q2_2" value="0"> They become cross-linked and rock-hard, resisting developer</label>
                    <label class="option-label"><input type="radio" name="q2_2" value="1"> They dissolve away in developer solution, exposing the underlying layer</label>
                    <label class="option-label"><input type="radio" name="q2_2" value="2"> They evaporate instantly into gas</label>
                    <label class="option-label"><input type="radio" name="q2_2" value="3"> They change permanently into pure copper metal</label>
                </div>
                <div class="quiz-explanation" id="q2_2_exp">Correct! In positive photoresist, photochemical reactions break polymer chains, making the exposed areas highly soluble in aqueous alkaline developer (such as TMAH).</div>
            </div>

            <div class="question-block" id="q2_3">
                <div class="question-text">3. What is the process of using oxygen plasma to strip away leftover photoresist after etching called?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q2_3" value="0"> Ashing (or photoresist strip)</label>
                    <label class="option-label"><input type="radio" name="q2_3" value="1"> Sintering</label>
                    <label class="option-label"><input type="radio" name="q2_3" value="2"> Czochralski pulling</label>
                    <label class="option-label"><input type="radio" name="q2_3" value="3"> Annealing</label>
                </div>
                <div class="quiz-explanation" id="q2_3_exp">Correct! Plasma ashing exposes the organic photoresist to energized oxygen radicals, volatilizing it into gaseous $CO_2$ and $H_2O$ without harming the inorganic silicon beneath.</div>
            </div>

            <button class="quiz-btn-submit" onclick="gradeQuiz(2)">Grade Level 2 Quiz</button>
        </div>

        <!-- Certificate 2 -->
        <div style="text-align:center;margin:28px 0;">
            <button class="quiz-btn-submit" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
        </div>

        <div class="cert-card">
            <div class="cert-title">&#127891; Level 2 Certification: Cleanroom Litho Technician</div>
            <p class="cert-desc">Score 100% on the Level 2 Quiz to earn your official CFS Cleanroom Litho Technician Certificate!</p>
            <div class="cert-form">
                <input type="text" class="cert-input" id="l2_name" placeholder="Enter your full name">
                <button class="cert-btn" onclick="generateCert(2)">Claim Certificate &rarr;</button>
            </div>
        </div>
    </section>

    <!-- ==========================================
         LEVEL 3: LEVEL 3
         ========================================== -->
    <section id="level-3" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 3 &bull; AP Physics/Chemistry</span>
            <h2 class="level-title">Thermal Oxidation, Diffusion &amp; Ion Implantation</h2>
            <p class="level-subtitle">Master the physics of Deal-Grove thermal oxidation kinetics, atomic lattice diffusion, and high-energy ion implantation doping.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. Thermal Oxidation &amp; The Deal-Grove Model</h3>
                <p>Silicon possesses a miraculous superpower that makes modern microelectronics possible: when heated in oxygen or steam, it grows a pristine, uniform, glass insulator &mdash; <strong>silicon dioxide ($SiO_2$)</strong> &mdash; with an almost defect-free interface with silicon.</p>
                <p>The growth rate of thermal oxide is governed by the famous <strong>Deal-Grove Model</strong>:</p>

                <div class="formula-box">
                    $$x_o^2 + A x_o = B(t + \tau)$$
                </div>

                <p>where $x_o$ is oxide thickness, $t$ is oxidation time, $B$ is the parabolic rate constant (diffusion-controlled), and $B/A$ is the linear rate constant (reaction-controlled):</p>
                <ul>
                    <li><strong>Linear Regime (Thin Oxides):</strong> For short times ($t \ll A^2/4B$), oxide growth is reaction-limited at the $Si-SiO_2$ interface: $x_o \approx \frac{B}{A}(t + \tau)$.</li>
                    <li><strong>Parabolic Regime (Thick Oxides):</strong> For long times ($t \gg A^2/4B$), oxidant molecules must diffuse through the existing oxide layer to reach unreacted silicon: $x_o^2 \approx B t$.</li>
                    <li><strong>Dry vs. Wet Oxidation:</strong> Dry oxidation ($Si + O_2 \to SiO_2$) grows ultra-dense, high-dielectric-quality films slowly. Wet oxidation ($Si + 2H_2O \to SiO_2 + 2H_2$) grows 5 to 10 times faster because $H_2O$ has much higher solubility in $SiO_2$, but yields slightly lower density.</li>
                </ul>

                <h3>2. Ion Implantation &amp; Lattice Annealing</h3>
                <p>To turn pure silicon into active transistors, we must introduce dopants: <strong>Boron (p-type)</strong> or <strong>Phosphorus / Arsenic (n-type)</strong>. While early fabs used thermal furnace diffusion, modern fabs use <strong>Ion Implantation</strong>:</p>
                <ul>
                    <li>Dopant gas ($BF_3$ or $PH_3$) is ionized in a plasma chamber.</li>
                    <li>A mass spectrometer bending magnet filters only the desired isotopic ion species ($^{11}B^+$ or $^{31}P^+$).</li>
                    <li>An electrostatic accelerator propels ions at 5 keV to 200 keV directly into the wafer lattice.</li>
                    <li><strong>Projected Range ($R_p$):</strong> The depth profile follows a Gaussian distribution governed by LSS theory: $C(x) = \frac{\Phi}{\sqrt{2\pi}\Delta R_p} \exp\left(-\frac{(x - R_p)^2}{2\Delta R_p^2}\right)$.</li>
                    <li><strong>Rapid Thermal Annealing (RTA):</strong> Ion collisions shatter the silicon crystal lattice into amorphous rubble. Flash lamp or laser RTA heats the wafer to 1050&deg;C for 1 to 5 seconds to heal the crystal lattice and move dopants into substitutional lattice sites without unwanted thermal diffusion.</li>
                </ul>
            </div>

            <!-- Interactive Simulator 3 -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#128293; Oxidation &amp; Implantation Lab</span>
                    <span class="lab-badge">Level 3 Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Simulate Deal-Grove oxide growth kinetics and dopant ion beam implantation!</p>

                <div class="lab-ctrl-group">
                    <label><span>Oxidation Atmosphere:</span></label>
                    <select id="l3_gas" onchange="simLevel3()">
                        <option value="dry">Dry Oxygen (O2) - High Quality Gate</option>
                        <option value="wet">Wet Steam (H2O) - Rapid Field Oxide</option>
                    </select>
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Furnace Temperature: <b id="l3_temp_val">1000 &deg;C</b></span></label>
                    <input type="range" id="l3_temp" min="850" max="1150" step="25" value="1000" oninput="simLevel3()">
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Process Time: <b id="l3_time_val">60 min</b></span></label>
                    <input type="range" id="l3_time" min="5" max="180" step="5" value="60" oninput="simLevel3()">
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Implant Energy (Boron B+): <b id="l3_energy_val">50 keV</b></span></label>
                    <input type="range" id="l3_energy" min="10" max="150" step="10" value="50" oninput="simLevel3()">
                </div>

                <div style="background:#000000;border:1px solid #2a2a2a;border-radius:8px;padding:12px;text-align:center;">
                    <svg id="l3_svg" width="100%" height="150" viewBox="0 0 280 150">
                        <!-- Silicon Substrate -->
                        <rect x="20" y="70" width="240" height="70" fill="#2a2a2a" stroke="#3a3a3a" stroke-width="1.5"/>
                        <text x="140" y="125" fill="#8a8a8a" font-size="11" text-anchor="middle">Pure Monocrystalline Si (100)</text>
                        <!-- Grown SiO2 Oxide Layer -->
                        <rect id="l3_ox_rect" x="20" y="55" width="240" height="15" fill="#0284c7" stroke="#38bdf8" stroke-width="1"/>
                        <text id="l3_ox_lbl" x="140" y="66" fill="#f0f9ff" font-size="10" text-anchor="middle">SiO2 (38 nm)</text>
                        <!-- Implanted Dopant Profile Curve -->
                        <path id="l3_implant_curve" d="M 20 70 Q 140 100 260 70" fill="none" stroke="#76b900" stroke-width="2.5" stroke-dasharray="3"/>
                        <circle id="l3_rp_peak" cx="140" cy="85" r="4" fill="#8fd400"/>
                    </svg>
                </div>

                <div class="lab-display">
                    <div class="lab-row">
                        <span>Oxide Thickness ($x_o$):</span>
                        <span id="l3_ox_thick">38.4 nm</span>
                    </div>
                    <div class="lab-row">
                        <span>Deal-Grove Regime:</span>
                        <span id="l3_regime" style="color:#38bdf8;">Transition Zone</span>
                    </div>
                    <div class="lab-row">
                        <span>Projected Range ($R_p$):</span>
                        <span id="l3_rp">175 nm</span>
                    </div>
                    <div class="lab-row">
                        <span>Straggle ($\Delta R_p$):</span>
                        <span id="l3_straggle">&plusmn; 42 nm</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz 3 -->
        <div class="quiz-section">
            <div class="quiz-header">
                <span class="quiz-title">&#128221; Level 3 Mastery Quiz: Thermal Oxidation &amp; Ion Implantation</span>
                <span class="quiz-score-badge" id="l3_quiz_badge">Score: 0/3</span>
            </div>

            <div class="question-block" id="q3_1">
                <div class="question-text">1. According to the Deal-Grove oxidation model, which kinetic regime dominates during the initial stage when oxide is very thin?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q3_1" value="0"> Parabolic regime governed by oxidant diffusion through existing oxide</label>
                    <label class="option-label"><input type="radio" name="q3_1" value="1"> Linear regime governed by surface reaction rate at the silicon-dielectric interface</label>
                    <label class="option-label"><input type="radio" name="q3_1" value="2"> Logarithmic quantum tunneling regime</label>
                    <label class="option-label"><input type="radio" name="q3_1" value="3"> Constant-velocity ballistic transport</label>
                </div>
                <div class="quiz-explanation" id="q3_1_exp">Correct! For thin oxides ($x_o \ll A/2$), oxidant molecules easily diffuse to the silicon surface, making chemical reaction kinetics at the $Si-SiO_2$ interface the rate-limiting bottleneck: $x_o \approx (B/A)(t+\tau)$.</div>
            </div>

            <div class="question-block" id="q3_2">
                <div class="question-text">2. Why does wet steam ($H_2O$) oxidation grow silicon dioxide significantly faster than dry ($O_2$) oxidation at the same temperature?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q3_2" value="0"> Water molecules are heavier than oxygen molecules</label>
                    <label class="option-label"><input type="radio" name="q3_2" value="1"> The solid solubility of $H_2O$ in $SiO_2$ is roughly 1,000 times higher than that of $O_2$</label>
                    <label class="option-label"><input type="radio" name="q3_2" value="2"> Wet oxidation cools down the wafer faster</label>
                    <label class="option-label"><input type="radio" name="q3_2" value="3"> Steam turns the silicon into liquid metal</label>
                </div>
                <div class="quiz-explanation" id="q3_2_exp">Correct! Although the diffusion coefficient of $H_2O$ is slightly lower than $O_2$, its equilibrium solubility $C^*$ in $SiO_2$ is nearly three orders of magnitude higher, dramatically boosting oxidant flux.</div>
            </div>

            <div class="question-block" id="q3_3">
                <div class="question-text">3. Following high-energy ion implantation, why is Rapid Thermal Annealing (RTA) essential?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q3_3" value="0"> To melt the wafer so all dopants flow to the back</label>
                    <label class="option-label"><input type="radio" name="q3_3" value="1"> To repair crystalline lattice damage caused by ion bombardment and activate dopants into substitutional lattice sites</label>
                    <label class="option-label"><input type="radio" name="q3_3" value="2"> To chemically burn away all implanted dopant atoms</label>
                    <label class="option-label"><input type="radio" name="q3_3" value="3"> To freeze the wafer to cryogenic temperatures</label>
                </div>
                <div class="quiz-explanation" id="q3_3_exp">Correct! Energetic ions displace host silicon atoms into interstitials, creating amorphous damage. Millisecond RTA provides thermal energy to recrystallize the matrix and kick dopants into substitutional sites where they provide free carriers.</div>
            </div>

            <button class="quiz-btn-submit" onclick="gradeQuiz(3)">Grade Level 3 Quiz</button>
        </div>

        <!-- Certificate 3 -->
        <div style="text-align:center;margin:28px 0;">
            <button class="quiz-btn-submit" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
        </div>

        <div class="cert-card">
            <div class="cert-title">&#127891; Level 3 Certification: Thermal &amp; Doping Specialist</div>
            <p class="cert-desc">Score 100% on the Level 3 Quiz to earn your official CFS Thermal &amp; Doping Specialist Certificate!</p>
            <div class="cert-form">
                <input type="text" class="cert-input" id="l3_name" placeholder="Enter your full name">
                <button class="cert-btn" onclick="generateCert(3)">Claim Certificate &rarr;</button>
            </div>
        </div>
    </section>

    <!-- ==========================================
         LEVEL 4: COLLEGE UNDERGRADUATE (BS)
         ========================================== -->
    <section id="level-4" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 4 &bull; College Undergraduate (BS ChemE / Materials / EE)</span>
            <h2 class="level-title">Thin Films: CVD, PVD, ALD &amp; Chemical Mechanical Planarization (CMP)</h2>
            <p class="level-subtitle">Analyze thin film deposition mechanisms, step coverage conformality in high-aspect trenches, and Prestonian CMP polishing.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. Thin Film Deposition Regimes</h3>
                <p>Modern microprocessors feature over 15 to 20 layers of copper metallization interconnected by billions of tungsten and cobalt vias. Depositing these thin films requires selecting the right physics:</p>
                <ul>
                    <li><strong>Physical Vapor Deposition (PVD Magnetron Sputtering):</strong> Energetic $Ar^+$ plasma ions bombard a metal target cathode, knocking loose metal atoms that travel ballistically to the wafer. <em>Limitation:</em> Line-of-sight trajectory causes poor step coverage in deep trenches with severe sidewall thinning and void formation.</li>
                    <li><strong>Chemical Vapor Deposition (LPCVD / PECVD):</strong> Gaseous precursors react on the heated wafer surface (e.g. $SiH_4 + 2N_2O \to SiO_2 + 2N_2 + 2H_2$). Plasma-Enhanced CVD (PECVD) uses RF plasma to dissociate precursor bonds at lower temperatures (300&deg;C&ndash;400&deg;C) to prevent melting underlying metal lines.</li>
                    <li><strong>Atomic Layer Deposition (ALD):</strong> Sequential, self-limiting chemisorption half-reactions that coat complex 3D nanostructures with 100% conformal step coverage.</li>
                </ul>

                <h3>2. Chemical Mechanical Planarization (CMP)</h3>
                <p>As each dielectric and metal layer is stacked, microscopic hills and valleys accumulate. Left unchecked, the topographical roughness quickly exceeds the scanner's depth of focus ($DOF$). Enter <strong>Chemical Mechanical Planarization (CMP)</strong> &mdash; the nano-polishing process that restores atomic planarity across the entire 300mm wafer.</p>

                <div class="formula-box">
                    $$MRR = K_p \cdot P \cdot V$$
                </div>

                <p>where $MRR$ is Material Removal Rate, $K_p$ is the Preston coefficient (slurry chemistry &amp; pad mechanical properties), $P$ is the downward polishing pressure (psi), and $V$ is the relative platen-wafer velocity (m/s).</p>
                <ul>
                    <li><strong>Chemical Action:</strong> Nanometer silica ($SiO_2$) or ceria ($CeO_2$) abrasive particles suspended in acidic/basic slurry chemically soften the film surface.</li>
                    <li><strong>Mechanical Action:</strong> A grooved polyurethane polishing pad sweeps across the wafer, abrading away high-topography peaks faster than low recesses.</li>
                    <li><strong>Defects:</strong> Over-polishing creates <em>dishing</em> in wide copper lines and <em>dielectric erosion</em> in dense via arrays, requiring careful DFM dummy metal fill insertion.</li>
                </ul>
            </div>

            <!-- Interactive Simulator 4 -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#128302; Film Deposition &amp; CMP Simulator</span>
                    <span class="lab-badge">Undergrad Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Evaluate step coverage in deep trenches and calculate Preston CMP planarization!</p>

                <div class="lab-ctrl-group">
                    <label><span>Deposition Method:</span></label>
                    <select id="l4_method" onchange="simLevel4()">
                        <option value="pvd">PVD Sputtering (Directional, Line-of-Sight)</option>
                        <option value="cvd">PECVD (Moderate Conformality)</option>
                        <option value="ald">ALD (100% Conformal Monolayers)</option>
                    </select>
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Trench Aspect Ratio ($AR = H/W$): <b id="l4_ar_val">5 : 1</b></span></label>
                    <input type="range" id="l4_ar" min="1" max="12" value="5" oninput="simLevel4()">
                </div>
                <div class="lab-ctrl-group">
                    <label><span>CMP Downforce Pressure ($P$): <b id="l4_p_val">2.5 psi</b></span></label>
                    <input type="range" id="l4_p" min="0.5" max="5.0" step="0.5" value="2.5" oninput="simLevel4()">
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Platen Velocity ($V$): <b id="l4_v_val">1.2 m/s</b></span></label>
                    <input type="range" id="l4_v" min="0.4" max="2.4" step="0.2" value="1.2" oninput="simLevel4()">
                </div>

                <div style="background:#000000;border:1px solid #2a2a2a;border-radius:8px;padding:12px;text-align:center;">
                    <svg id="l4_svg" width="100%" height="150" viewBox="0 0 280 150">
                        <!-- Trench Substrate -->
                        <path d="M 20 20 L 100 20 L 100 120 L 180 120 L 180 20 L 260 20 L 260 140 L 20 140 Z" fill="#2a2a2a" stroke="#3a3a3a" stroke-width="1.5"/>
                        <!-- Deposited Film Layer (Top, Sidewall, Bottom) -->
                        <path id="l4_film_path" d="M 20 12 L 95 12 L 95 120 L 185 120 L 185 12 L 260 12" fill="none" stroke="#76b900" stroke-width="8"/>
                        <!-- CMP Polish Pad Line -->
                        <line id="l4_pad_line" x1="10" y1="12" x2="270" y2="12" stroke="#a855f7" stroke-width="3" stroke-dasharray="5"/>
                        <text x="140" y="8" fill="#c084fc" font-size="9" text-anchor="middle">Polyurethane CMP Pad Surface</text>
                    </svg>
                </div>

                <div class="lab-display">
                    <div class="lab-row">
                        <span>Step Coverage:</span>
                        <span id="l4_step_cov">62% (Sidewall / Top)</span>
                    </div>
                    <div class="lab-row">
                        <span>Preston Removal Rate ($MRR$):</span>
                        <span id="l4_mrr">285 nm/min</span>
                    </div>
                    <div class="lab-row">
                        <span>Trench Void Risk:</span>
                        <span id="l4_void_risk" style="color:#76b900;">No Keyhole Void</span>
                    </div>
                    <div class="lab-row">
                        <span>Post-CMP Dishing:</span>
                        <span id="l4_dishing">8.4 nm (Within Spec)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz 4 -->
        <div class="quiz-section">
            <div class="quiz-header">
                <span class="quiz-title">&#128221; Level 4 Mastery Quiz: Thin Films &amp; CMP</span>
                <span class="quiz-score-badge" id="l4_quiz_badge">Score: 0/3</span>
            </div>

            <div class="question-block" id="q4_1">
                <div class="question-text">1. Which thin film deposition technique provides virtually 100% conformal step coverage inside high-aspect-ratio 3D structures?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q4_1" value="0"> Magnetron Sputtering PVD</label>
                    <label class="option-label"><input type="radio" name="q4_1" value="1"> E-beam Evaporation</label>
                    <label class="option-label"><input type="radio" name="q4_1" value="2"> Atomic Layer Deposition (ALD)</label>
                    <label class="option-label"><input type="radio" name="q4_1" value="3"> Thermal Spraying</label>
                </div>
                <div class="quiz-explanation" id="q4_1_exp">Correct! ALD utilizes sequential self-limiting surface chemical reactions where saturated precursor pulses coat every surface cavity uniformly, achieving nearly 100% step coverage even in 100:1 aspect ratio trenches.</div>
            </div>

            <div class="question-block" id="q4_2">
                <div class="question-text">2. According to Preston's Equation ($MRR = K_p \cdot P \cdot V$), what two operational variables directly scale the material removal rate during CMP polishing?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q4_2" value="0"> Wafer thickness and cleanroom humidity</label>
                    <label class="option-label"><input type="radio" name="q4_2" value="1"> Downward polishing pressure ($P$) and relative platen-wafer velocity ($V$)</label>
                    <label class="option-label"><input type="radio" name="q4_2" value="2"> Ion beam energy and substrate resistivity</label>
                    <label class="option-label"><input type="radio" name="q4_2" value="3"> Photomask reticle reduction ratio</label>
                </div>
                <div class="quiz-explanation" id="q4_2_exp">Correct! Preston's fundamental law states that polishing removal rate is directly proportional to applied downward pressure ($P$) and the relative sliding velocity ($V$) between the pad and wafer surface.</div>
            </div>

            <div class="question-block" id="q4_3">
                <div class="question-text">3. In advanced copper metallization, why was the Dual-Damascene process developed instead of direct reactive ion etching of copper?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q4_3" value="0"> Copper reflects too much light during scanning</label>
                    <label class="option-label"><input type="radio" name="q4_3" value="1"> Copper forms non-volatile halogen reaction byproducts at room and moderate plasma temperatures, making dry etching unviable</label>
                    <label class="option-label"><input type="radio" name="q4_3" value="2"> Copper dissolves in silicon dioxide</label>
                    <label class="option-label"><input type="radio" name="q4_3" value="3"> Damascene requires no chemical polishing</label>
                </div>
                <div class="quiz-explanation" id="q4_3_exp">Correct! Unlike aluminum, copper halides have exceptionally low vapor pressure below 200&deg;C. In Damascene processing, trenches and vias are etched into the dielectric first, overfilled with electroplated Cu, and polished flat via CMP.</div>
            </div>

            <button class="quiz-btn-submit" onclick="gradeQuiz(4)">Grade Level 4 Quiz</button>
        </div>

        <!-- Certificate 4 -->
        <div style="text-align:center;margin:28px 0;">
            <button class="quiz-btn-submit" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
        </div>

        <div class="cert-card">
            <div class="cert-title">&#127891; Level 4 Certification: Thin Films &amp; Planarization Engineer</div>
            <p class="cert-desc">Score 100% on the Level 4 Quiz to earn your official CFS Thin Films &amp; Planarization Engineer Certificate!</p>
            <div class="cert-form">
                <input type="text" class="cert-input" id="l4_name" placeholder="Enter your full name">
                <button class="cert-btn" onclick="generateCert(4)">Claim Certificate &rarr;</button>
            </div>
        </div>
    </section>

    <!-- ==========================================
         LEVEL 5: MASTER OF SCIENCE (MS)
         ========================================== -->
    <section id="level-5" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 5 &bull; Master of Science (MS Microelectronics / Fab Engineering)</span>
            <h2 class="level-title">EUV Lithography, High-NA &amp; Advanced Reactive Ion Plasma Etching (RIE)</h2>
            <p class="level-subtitle">Analyze 13.5nm laser-produced plasma EUV scanners, anamorphic High-NA optics, stochastic photon noise, and deep reactive ion etching.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. Extreme Ultraviolet (EUV) Lithography &amp; Rayleigh's Law</h3>
                <p>To print transistors with gate pitches below 30 nanometers, optical lithography shattered through deep ultraviolet (193nm ArF immersion) and made the leap to <strong>Extreme Ultraviolet (EUV)</strong> at $\lambda = 13.5$ nm.</p>

                <div class="formula-box">
                    $$CD = k_1 \frac{\lambda}{NA} \qquad\qquad DOF = k_2 \frac{\lambda}{NA^2}$$
                </div>

                <p>Scaling down the printed Critical Dimension ($CD$) required extreme engineering breakthroughs:</p>
                <ul>
                    <li><strong>Laser-Produced Plasma (LPP) Light Source:</strong> Molten tin ($Sn$) droplets (30 microns wide) are fired at 50,000 droplets per second. A high-power pulsed $CO_2$ laser strikes each droplet twice, ionizing the tin into a 30-electron-volt plasma radiating 13.5 nm EUV photons.</li>
                    <li><strong>Bragg Multilayer Reflective Optics:</strong> Because 13.5 nm EUV light is absorbed by all atmospheric gases and glass lenses, the entire optical path is operated in ultra-high vacuum using mirrors coated with 40 to 50 alternating pairs of Molybdenum and Silicon ($Mo/Si$), achieving ~70% peak reflectivity per mirror.</li>
                    <li><strong>High-NA EUV ($NA = 0.55$):</strong> Upgrading from 0.33 NA to 0.55 NA requires <em>anamorphic magnification</em> (4x in x-axis, 8x in y-axis) to prevent light rays from exceeding the critical angle of reflection on reticle absorber patterns.</li>
                    <li><strong>Photon Shot Noise &amp; Stochastic Defects:</strong> At 13.5 nm, each photon carries ~92 eV of energy &mdash; 14 times more energetic than 193 nm photons. For the same millijoule exposure dose, there are 14 times fewer photons! Random Poisson arrival statistics cause microscopic nano-bridging and line-edge roughness (LER).</li>
                </ul>

                <h3>2. Advanced Reactive Ion Etching (RIE) &amp; Bosch DRIE</h3>
                <p>Pattern transfer from photoresist into silicon requires highly anisotropic, directional plasma etching. In an Inductively Coupled Plasma (ICP-RIE) reactor, two independent RF generators control plasma density (chemical radical flux) and wafer bias (ion bombardment energy):</p>
                <ul>
                    <li><strong>Anisotropy:</strong> Energetic ions ($CF_3^+$, $Cl^+$, $Ar^+$) strike the wafer vertically, knocking off protective passivating polymers from horizontal trench bottoms while sidewalls remain shielded.</li>
                    <li><strong>Selectivity:</strong> $S = \frac{ER_{\text{target}}}{ER_{\text{mask}}}$. High selectivity preserves the ultra-thin EUV photoresist mask during deep etching.</li>
                    <li><strong>ARDE / RIE Lag:</strong> In high-aspect-ratio holes, neutral reactant Knudsen transport and ion angular scattering cause etch rates to slow down drastically with depth.</li>
                </ul>
            </div>

            <!-- Interactive Simulator 5 -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#128300; EUV Litho &amp; ICP-RIE Cockpit</span>
                    <span class="lab-badge">MS Level Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Configure scanner wavelength, numerical aperture, and RF bias plasma etch parameters!</p>

                <div class="lab-ctrl-group">
                    <label><span>Scanner Source &amp; NA:</span></label>
                    <select id="l5_source" onchange="simLevel5()">
                        <option value="duv">193nm DUV Immersion (NA = 1.35)</option>
                        <option value="euv033" selected>13.5nm Standard EUV (NA = 0.33)</option>
                        <option value="euv055">13.5nm High-NA EUV (NA = 0.55 Anamorphic)</option>
                    </select>
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Exposure Dose: <b id="l5_dose_val">45 mJ/cm&sup2;</b></span></label>
                    <input type="range" id="l5_dose" min="20" max="80" step="5" value="45" oninput="simLevel5()">
                </div>
                <div class="lab-ctrl-group">
                    <label><span>ICP RF Bias Power: <b id="l5_bias_val">250 W</b></span></label>
                    <input type="range" id="l5_bias" min="50" max="600" step="25" value="250" oninput="simLevel5()">
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Etch Gas Chemistry:</span></label>
                    <select id="l5_gas" onchange="simLevel5()">
                        <option value="cl2">Cl2 / HBr (High Poly-Si / Gate Selectivity)</option>
                        <option value="cf4">CF4 / CHF3 (Dielectric Oxide Contact Etch)</option>
                        <option value="sf6">SF6 / C4F8 (Bosch DRIE Deep Silicon Etch)</option>
                    </select>
                </div>

                <div style="background:#000000;border:1px solid #2a2a2a;border-radius:8px;padding:12px;text-align:center;">
                    <svg id="l5_svg" width="100%" height="150" viewBox="0 0 280 150">
                        <!-- Incident EUV Photons / Plasma Ions -->
                        <g id="l5_ions_group">
                            <line x1="100" y1="10" x2="100" y2="45" stroke="#38bdf8" stroke-width="2" stroke-dasharray="3"/>
                            <line x1="140" y1="10" x2="140" y2="45" stroke="#38bdf8" stroke-width="2" stroke-dasharray="3"/>
                            <line x1="180" y1="10" x2="180" y2="45" stroke="#38bdf8" stroke-width="2" stroke-dasharray="3"/>
                        </g>
                        <!-- Thin EUV Photoresist Mask -->
                        <rect x="30" y="45" width="70" height="15" fill="#f59e0b"/>
                        <rect x="180" y="45" width="70" height="15" fill="#f59e0b"/>
                        <!-- Silicon Substrate -->
                        <path id="l5_trench_path" d="M 30 60 L 100 60 L 100 110 L 180 110 L 180 60 L 250 60 L 250 140 L 30 140 Z" fill="#2a2a2a" stroke="#3a3a3a" stroke-width="1.5"/>
                        <!-- Sidewall polymer passivation -->
                        <line x1="100" y1="60" x2="100" y2="110" stroke="#76b900" stroke-width="3"/>
                        <line x1="180" y1="60" x2="180" y2="110" stroke="#76b900" stroke-width="3"/>
                    </svg>
                </div>

                <div class="lab-display">
                    <div class="lab-row">
                        <span>Rayleigh Critical Dimension ($CD$):</span>
                        <span id="l5_cd">13.2 nm</span>
                    </div>
                    <div class="lab-row">
                        <span>Depth of Focus ($DOF$):</span>
                        <span id="l5_dof">72 nm</span>
                    </div>
                    <div class="lab-row">
                        <span>Etch Profile Sidewall Angle:</span>
                        <span id="l5_angle">89.4&deg; (Vertical Anisotropic)</span>
                    </div>
                    <div class="lab-row">
                        <span>Photon Stochastic Defect Risk:</span>
                        <span id="l5_stoch" style="color:#76b900;">Low (&lt; 0.01 ppb)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz 5 -->
        <div class="quiz-section">
            <div class="quiz-header">
                <span class="quiz-title">&#128221; Level 5 Mastery Quiz: EUV Lithography &amp; Plasma Etching</span>
                <span class="quiz-score-badge" id="l5_quiz_badge">Score: 0/3</span>
            </div>

            <div class="question-block" id="q5_1">
                <div class="question-text">1. Why must 13.5 nm EUV lithography scanners operate in an ultra-high vacuum using Mo/Si reflective multilayer mirrors rather than refractive glass lenses?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q5_1" value="0"> Glass lenses are too heavy for high-speed wafer stages</label>
                    <label class="option-label"><input type="radio" name="q5_1" value="1"> All optical glasses and atmospheric gases strongly absorb 13.5 nm EUV radiation</label>
                    <label class="option-label"><input type="radio" name="q5_1" value="2"> Mirrors allow the scanner to operate without electrical power</label>
                    <label class="option-label"><input type="radio" name="q5_1" value="3"> Glass lenses polarize EUV photons into infrared light</label>
                </div>
                <div class="quiz-explanation" id="q5_1_exp">Correct! 13.5 nm extreme ultraviolet radiation is heavily absorbed by virtually all matter, including standard optical glasses and air. Only specialized Bragg reflectors (40&ndash;50 pairs of alternating Mo/Si nanolayers) operating in high vacuum can reflect EUV.</div>
            </div>

            <div class="question-block" id="q5_2">
                <div class="question-text">2. What optical design modification was introduced in High-NA EUV (0.55 NA) scanners to prevent the reticle 3D shadowing effect?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q5_2" value="0"> Using infrared lasers instead of tin plasma</label>
                    <label class="option-label"><input type="radio" name="q5_2" value="1"> Anamorphic magnification (4x in x-axis, 8x in y-axis)</label>
                    <label class="option-label"><input type="radio" name="q5_2" value="2"> Immersing the wafer in liquid mercury</label>
                    <label class="option-label"><input type="radio" name="q5_2" value="3"> Replacing reflective photomasks with pure diamond stencils</label>
                </div>
                <div class="quiz-explanation" id="q5_2_exp">Correct! If High-NA kept symmetric 4x magnification, incident light angles on the reticle would exceed 11&deg;, causing severe shadowing off the absorber stack. Anamorphic 8x magnification in the scan axis preserves manageable incident angles while maintaining half-field exposure sizes.</div>
            </div>

            <div class="question-block" id="q5_3">
                <div class="question-text">3. In deep reactive ion etching (DRIE), what mechanism enables vertical anisotropic sidewalls in the Bosch process?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q5_3" value="0"> Continuously freezing the wafer with liquid helium</label>
                    <label class="option-label"><input type="radio" name="q5_3" value="1"> Alternating cycles of isotropic chemical etching ($SF_6$) and fluorocarbon polymer passivation deposition ($C_4F_8$)</label>
                    <label class="option-label"><input type="radio" name="q5_3" value="2"> Using mechanical diamond drill bits rotated at 100,000 RPM</label>
                    <label class="option-label"><input type="radio" name="q5_3" value="3"> Dissolving silicon in concentrated sulfuric acid</label>
                </div>
                <div class="quiz-explanation" id="q5_3_exp">Correct! The Bosch DRIE process alternates between isotropic $SF_6$ etch pulses and conformal $C_4F_8$ fluoropolymer passivation. Directional ion bombardment preferentially clears polymer from horizontal trench bottoms, while sidewalls stay passivated.</div>
            </div>

            <button class="quiz-btn-submit" onclick="gradeQuiz(5)">Grade Level 5 Quiz</button>
        </div>

        <!-- Certificate 5 -->
        <div style="text-align:center;margin:28px 0;">
            <button class="quiz-btn-submit" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
        </div>

        <div class="cert-card">
            <div class="cert-title">&#127891; Level 5 Certification: Advanced Litho &amp; Plasma Etch Architect</div>
            <p class="cert-desc">Score 100% on the Level 5 Quiz to earn your official CFS Advanced Litho &amp; Plasma Etch Architect Certificate!</p>
            <div class="cert-form">
                <input type="text" class="cert-input" id="l5_name" placeholder="Enter your full name">
                <button class="cert-btn" onclick="generateCert(5)">Claim Certificate &rarr;</button>
            </div>
        </div>
    </section>

    <!-- ==========================================
         LEVEL 6: PhD RESEARCH
         ========================================== -->
    <section id="level-6" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 6 &bull; PhD Research (Sub-2nm Atomic Scale Processing)</span>
            <h2 class="level-title">Atomic Layer Deposition (ALD), Atomic Layer Etching (ALE) &amp; 3D Integration</h2>
            <p class="level-subtitle">Explore self-limiting atomic surface half-reactions, directional atomic layer etching, and direct hybrid copper bonding for 3D wafer stacking.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. Self-Limiting Atomic Layer Reactions</h3>
                <p>At the sub-2nm node (GAA nanosheets and CFETs), film thicknesses are measured in individual atom counts rather than nanometers. Traditional CVD and RIE lack the monolayer control needed. The solution lies in self-limiting surface chemistry:</p>
                <ul>
                    <li><strong>Atomic Layer Deposition (ALD):</strong>
                        <ol>
                            <li><em>Precursor Pulse:</em> Precursor gas A (e.g. Trimethylaluminum, $Al(CH_3)_3$) floods the chamber, chemisorbing to available surface hydroxyl ($-OH$) sites until saturation occurs. Excess gas is purged with inert $N_2$.</li>
                            <li><em>Reactant Pulse:</em> Reactant gas B (e.g. $H_2O$ or $O_3$) enters, reacting with chemisorbed methyl ligands to deposit exactly one monolayer of $Al_2O_3$ while evolving volatile $CH_4$ byproduct.</li>
                            <li><em>Purge &amp; Repeat:</em> The cycle repeats, yielding Angstrom-level growth per cycle ($GPC \approx 0.9$ to $1.1$ &Aring;/cycle) with zero pinholes.</li>
                        </ol>
                    </li>
                    <li><strong>Atomic Layer Etching (ALE):</strong>
                        <ol>
                            <li><em>Surface Modification:</em> Chlorine gas ($Cl_2$) chemisorbs onto the top silicon atom monolayer, forming a chlorinated surface species ($SiCl_x$).</li>
                            <li><em>Low-Energy Desorption:</em> Low-energy $Ar^+$ ions (below the physical sputtering threshold, $< 35$ eV) bombard the wafer, providing just enough kinetic energy to desorb the chlorinated monolayer without damaging underlying silicon crystal.</li>
                        </ol>
                    </li>
                </ul>

                <h3>2. Backside Power Delivery (BSPDN) &amp; Hybrid Bonding</h3>
                <p>Leading-edge 2nm and sub-2nm nodes decouple power delivery from signal routing through <strong>Backside Power Delivery Networks (BSPDN)</strong> (Intel PowerVia, TSMC A16):</p>
                <ul>
                    <li><strong>Process Flow:</strong> FEOL transistors and signal BEOL metal layers are fabricated on wafer #1.</li>
                    <li><strong>Carrier Wafer Bonding:</strong> Wafer #1 is flipped and molecularly bonded to a blank silicon carrier wafer.</li>
                    <li><strong>Extreme Back-Thinning:</strong> Chemical mechanical grinding and polish thin the active wafer down from 775 &mu;m to under <strong>500 nanometers</strong>.</li>
                    <li><strong>Nano-TSVs &amp; Backside Metal:</strong> Through-silicon vias (nano-TSVs, $< 100$ nm diameter) are etched from the backside to contact buried power rails (BPR), slashing IR drop by over 30% and eliminating power/signal routing congestion.</li>
                </ul>
            </div>

            <!-- Interactive Simulator 6 -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#9883; ALD &amp; ALE Monolayer Simulator</span>
                    <span class="lab-badge">PhD Research Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Simulate cyclical self-limiting ALD growth and directional ALE monolayer stripping!</p>

                <div class="lab-ctrl-group">
                    <label><span>Process Mode:</span></label>
                    <select id="l6_mode" onchange="simLevel6()">
                        <option value="ald">Atomic Layer Deposition (ALD) - Film Growth</option>
                        <option value="ale">Atomic Layer Etching (ALE) - Monolayer Strip</option>
                    </select>
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Thin Film Material:</span></label>
                    <select id="l6_mat" onchange="simLevel6()">
                        <option value="al2o3">Al2O3 Dielectric (GPC ~ 1.0 &Aring;/cycle)</option>
                        <option value="hfo2">HfO2 High-k Gate Dielectric (GPC ~ 0.8 &Aring;/cycle)</option>
                        <option value="tin">TiN Metal Barrier (GPC ~ 0.4 &Aring;/cycle)</option>
                        <option value="ru">Ruthenium Interconnect (GPC ~ 0.5 &Aring;/cycle)</option>
                    </select>
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Cycle Count ($N$): <b id="l6_cycles_val">40 Cycles</b></span></label>
                    <input type="range" id="l6_cycles" min="5" max="100" step="5" value="40" oninput="simLevel6()">
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Thermal Chamber Window: <b id="l6_temp_val">250 &deg;C</b></span></label>
                    <input type="range" id="l6_temp" min="150" max="400" step="25" value="250" oninput="simLevel6()">
                </div>

                <div style="background:#000000;border:1px solid #2a2a2a;border-radius:8px;padding:12px;text-align:center;">
                    <svg id="l6_svg" width="100%" height="150" viewBox="0 0 280 150">
                        <!-- Silicon Lattice Base -->
                        <rect x="20" y="80" width="240" height="60" fill="#2a2a2a" stroke="#3a3a3a" stroke-width="1.5"/>
                        <text x="140" y="125" fill="#8a8a8a" font-size="10" text-anchor="middle">Silicon (100) Substrate Lattice</text>
                        <!-- Atomic Monolayer Grid Visualizer -->
                        <g id="l6_atomic_layers">
                            <!-- Dynamically generated rows of atoms -->
                        </g>
                    </svg>
                </div>

                <div class="lab-display">
                    <div class="lab-row">
                        <span>Film Growth per Cycle ($GPC$):</span>
                        <span id="l6_gpc">0.98 &Aring; / cycle</span>
                    </div>
                    <div class="lab-row">
                        <span>Total Film Thickness / Etch:</span>
                        <span id="l6_thick">3.92 nm (39.2 &Aring;)</span>
                    </div>
                    <div class="lab-row">
                        <span>Surface Conformality:</span>
                        <span id="l6_conf">99.8% (Pin-hole Free)</span>
                    </div>
                    <div class="lab-row">
                        <span>Lattice Interfacial Roughness:</span>
                        <span id="l6_rough">&lt; 0.12 nm RMS</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz 6 -->
        <div class="quiz-section">
            <div class="quiz-header">
                <span class="quiz-title">&#128221; Level 6 Mastery Quiz: Atomic Scale Processing</span>
                <span class="quiz-score-badge" id="l6_quiz_badge">Score: 0/3</span>
            </div>

            <div class="question-block" id="q6_1">
                <div class="question-text">1. What fundamental chemical mechanism guarantees the self-limiting thickness control of ideal Atomic Layer Deposition (ALD)?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q6_1" value="0"> Precursor molecules condense continuously until cooling gas shuts off</label>
                    <label class="option-label"><input type="radio" name="q6_1" value="1"> Precursor molecules chemisorb to surface reactive sites only until full monolayer saturation, after which no further adsorption can occur</label>
                    <label class="option-label"><input type="radio" name="q6_1" value="2"> High-power microwave radiation burns off excess precursor</label>
                    <label class="option-label"><input type="radio" name="q6_1" value="3"> The wafer spins at 100,000 RPM</label>
                </div>
                <div class="quiz-explanation" id="q6_1_exp">Correct! ALD relies on chemisorption saturation. Once all surface functional ligands (e.g. hydroxyl sites) have reacted with the precursor vapor, the surface becomes inert to further precursor molecules until the second reactant pulse is introduced.</div>
            </div>

            <div class="question-block" id="q6_2">
                <div class="question-text">2. What are the two sequential, self-limiting steps in directional plasma Atomic Layer Etching (ALE)?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q6_2" value="0"> Melting the wafer in oxygen followed by freezing in liquid nitrogen</label>
                    <label class="option-label"><input type="radio" name="q6_2" value="1"> Surface modification (chemisorption of halogens like $Cl_2$) followed by low-energy ion bombardment desorbing only the modified monolayer</label>
                    <label class="option-label"><input type="radio" name="q6_2" value="2"> Sputtering gold particles followed by ultrasonic scrubbing</label>
                    <label class="option-label"><input type="radio" name="q6_2" value="3"> Laser ablation followed by chemical CMP polishing</label>
                </div>
                <div class="quiz-explanation" id="q6_2_exp">Correct! Directional ALE first introduces a chemical modifier (such as $Cl_2$ gas) that reacts solely with the top monolayer to lower binding energy. Then, low-energy $Ar^+$ ion bombardment provides just enough energy to desorb that modified monolayer without sputtering virgin substrate.</div>
            </div>

            <div class="question-block" id="q6_3">
                <div class="question-text">3. In Backside Power Delivery Networks (BSPDN / PowerVia), why is extreme wafer thinning down to sub-micron levels (< 500 nm) necessary?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q6_3" value="0"> To allow light to pass through the chip so engineers can see inside</label>
                    <label class="option-label"><input type="radio" name="q6_3" value="1"> To allow nano-TSVs to reach buried power rails with minimal aspect ratio, parasitic resistance, and inductance</label>
                    <label class="option-label"><input type="radio" name="q6_3" value="2"> To reduce chip weight for aerospace drones</label>
                    <label class="option-label"><input type="radio" name="q6_3" value="3"> Because thick wafers cannot conduct direct current</label>
                </div>
                <div class="quiz-explanation" id="q6_3_exp">Correct! Etching through 775 microns of silicon to create nanoscale vias is physically impossible due to aspect ratio limits. Thinning down to $< 500$ nm allows sub-100nm diameter nano-TSVs to connect backside power rails directly to transistor source/drain contacts with negligible resistance.</div>
            </div>

            <button class="quiz-btn-submit" onclick="gradeQuiz(6)">Grade Level 6 Quiz</button>
        </div>

        <!-- Certificate 6 -->
        <div style="text-align:center;margin:28px 0;">
            <button class="quiz-btn-submit" style="background:#76b900;color:#fff;margin-left:8px;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
        </div>

        <div class="cert-card">
            <div class="cert-title">&#127891; Level 6 Certification: PhD Atomic Scale Process Fellow</div>
            <p class="cert-desc">Score 100% on the Level 6 Quiz to earn your official CFS PhD Atomic Scale Process Fellow Certificate!</p>
            <div class="cert-form">
                <input type="text" class="cert-input" id="l6_name" placeholder="Enter your full name">
                <button class="cert-btn" onclick="generateCert(6)">Claim Certificate &rarr;</button>
            </div>
        </div>
    </section>

    <!-- ==========================================
         LEVEL 7: INDUSTRY MEGABAF PRO
         ========================================== -->
    <section id="level-7" class="level-section">
        <div class="level-header">
            <span class="level-badge-tag">Level 7 &bull; Industry Professional (Megafab Operations &amp; Yield Engineering)</span>
            <h2 class="level-title">300mm Megafab Operations, Defectivity (D0) &amp; Yield Modeling</h2>
            <p class="level-subtitle">Analyze automated material handling systems (FOUPs/OHT), KLA in-line defect metrology, Poisson/Murphy/Negative-Binomial yield modeling, and fab CapEx economics.</p>
        </div>

        <div class="level-grid">
            <div class="lecture-card">
                <h3>1. Automated 300mm Megafab Logistics</h3>
                <p>A modern $20B+ commercial semiconductor megafab processes 50,000 to 100,000 wafer starts per month (WSPM), operating 24/7/365 with over 1,500 complex sequential process steps:</p>
                <ul>
                    <li><strong>Cleanroom Classification:</strong> Modern fabs maintain <strong>ISO Class 1</strong> standards (fewer than 10 particles $\ge 0.1 \mu m$ per cubic meter of air).</li>
                    <li><strong>Front Opening Unified Pods (FOUPs):</strong> Wafers are never exposed to ambient cleanroom air. Instead, batches of 25 wafers travel inside hermetically sealed nitrogen-purged FOUP carriers.</li>
                    <li><strong>Overhead Hoist Transport (OHT):</strong> A sprawling ceiling railway system transports FOUPs across thousands of process tools at speeds exceeding 5 meters per second, automatically docking at tool load ports.</li>
                    <li><strong>Overall Equipment Effectiveness (OEE):</strong> Tools cost up to $350M each (High-NA EUV). Every minute of downtime costs thousands of dollars. Fabs maintain OEE $> 92\%$ via predictive maintenance and automated chamber cleaning.</li>
                </ul>

                <h3>2. Defectivity ($D_0$) &amp; Yield Modeling</h3>
                <p>In semiconductor economics, <strong>Yield ($Y$)</strong> &mdash; the percentage of non-defective dies per wafer &mdash; determines whether a chip design generates billions in profit or bankrupts the manufacturer.</p>
                <p>Gross Dies Per Wafer ($DPW$) is derived by dividing wafer area by die area and subtracting wafer bevel edge exclusion:</p>

                <div class="formula-box">
                    $$DPW = \frac{\pi (d/2)^2}{A} - \frac{\pi d}{\sqrt{2A}}$$
                </div>

                <p>Yield modeling accounts for random and clustered defect densities ($D_0$, defects/$cm^2$):</p>
                <ul>
                    <li><strong>Poisson Model (Random Uniform Defects):</strong> Assumes purely random defect distribution:
                        <div class="formula-box">$$Y_{\text{Poisson}} = \exp(-A \cdot D_0)$$</div>
                        <em>Limitation:</em> Highly pessimistic for large dies ($A > 200 mm^2$) because it neglects defect spatial clustering.
                    </li>
                    <li><strong>Murphy Model (Triangular Defect Probability):</strong>
                        <div class="formula-box">$$Y_{\text{Murphy}} = \left(\frac{1 - \exp(-A \cdot D_0)}{A \cdot D_0}\right)^2$$</div>
                    </li>
                    <li><strong>Negative Binomial Model (Industrial Standard):</strong> Incorporates defect clustering parameter $\alpha$ ($0.5 \le \alpha \le 3$):
                        <div class="formula-box">$$Y_{\text{NegBin}} = \left(1 + \frac{A \cdot D_0}{\alpha}\right)^{-\alpha}$$</div>
                    </li>
                    <li><strong>Cost Per Good Die ($CPGD$):</strong>
                        <div class="formula-box">$$CPGD = \frac{\text{Total Wafer Fabrication Cost}}{DPW \times Y}$$</div>
                    </li>
                </ul>
            </div>

            <!-- Interactive Simulator 7 -->
            <div class="lab-card">
                <div class="lab-header">
                    <span class="lab-title">&#127981; Megafab Yield &amp; Economics Cockpit</span>
                    <span class="lab-badge">Industry Pro Lab</span>
                </div>
                <p style="font-size:0.85rem;color:#a3a3a3;margin-bottom:1rem;">Simulate spatial defect clustering, die yield models, and wafer cost economics!</p>

                <div class="lab-ctrl-group">
                    <label><span>Die Area ($A$): <b id="l7_area_val">150 mm&sup2;</b></span></label>
                    <input type="range" id="l7_area" min="40" max="600" step="10" value="150" oninput="simLevel7()">
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Defect Density ($D_0$): <b id="l7_d0_val">0.08 /cm&sup2;</b></span></label>
                    <input type="range" id="l7_d0" min="0.02" max="0.30" step="0.01" value="0.08" oninput="simLevel7()">
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Defect Clustering Parameter ($\alpha$): <b id="l7_alpha_val">1.8</b></span></label>
                    <input type="range" id="l7_alpha" min="0.5" max="3.0" step="0.1" value="1.8" oninput="simLevel7()">
                </div>
                <div class="lab-ctrl-group">
                    <label><span>Wafer Fab Cost ($): <b id="l7_cost_val">$ 14,000</b></span></label>
                    <input type="range" id="l7_cost" min="4000" max="25000" step="1000" value="14000" oninput="simLevel7()">
                </div>

                <div style="background:#000000;border:1px solid #2a2a2a;border-radius:8px;padding:12px;text-align:center;">
                    <svg id="l7_svg" width="100%" height="150" viewBox="0 0 280 150">
                        <!-- 300mm Wafer Disk Outline -->
                        <circle cx="140" cy="75" r="65" fill="#162436" stroke="#555555" stroke-width="2"/>
                        <circle cx="140" cy="75" r="63" fill="none" stroke="#76b900" stroke-width="1" stroke-dasharray="2"/>
                        <!-- Wafer notch at bottom -->
                        <polygon points="138,140 142,140 140,136" fill="#f2f2f2"/>
                        <!-- Die Grid and Clustered Defect Dots -->
                        <g id="l7_dies_grid"></g>
                        <g id="l7_defects_group"></g>
                    </svg>
                </div>

                <div class="lab-display">
                    <div class="lab-row">
                        <span>Gross Dies Per Wafer ($DPW$):</span>
                        <span id="l7_dpw">412 Dies</span>
                    </div>
                    <div class="lab-row">
                        <span>Negative Binomial Yield:</span>
                        <span id="l7_yield" style="color:#76b900;">89.4%</span>
                    </div>
                    <div class="lab-row">
                        <span>Good Dies Per Wafer:</span>
                        <span id="l7_good_dies">368 Good Dies</span>
                    </div>
                    <div class="lab-row">
                        <span>Cost Per Good Die ($CPGD$):</span>
                        <span id="l7_cpgd" style="color:#8fd400;">$ 38.04 / die</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz 7 -->
        <div class="quiz-section">
            <div class="quiz-header">
                <span class="quiz-title">&#128221; Level 7 Mastery Quiz: Megafab Operations &amp; Yield</span>
                <span class="quiz-score-badge" id="l7_quiz_badge">Score: 0/3</span>
            </div>

            <div class="question-block" id="q7_1">
                <div class="question-text">1. Why is the Negative Binomial Yield model preferred over the simple Poisson yield model for modern mature fabs producing large dies?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q7_1" value="0"> Because the Poisson model requires negative numbers</label>
                    <label class="option-label"><input type="radio" name="q7_1" value="1"> Because defects in real wafer fabs cluster together spatially rather than landing with purely random, independent distribution</label>
                    <label class="option-label"><input type="radio" name="q7_1" value="2"> Because Negative Binomial assumes zero wafer defects exist</label>
                    <label class="option-label"><input type="radio" name="q7_1" value="3"> Because it ignores wafer edge exclusion</label>
                </div>
                <div class="quiz-explanation" id="q7_1_exp">Correct! If 10 defects land on a wafer, they are often clustered together on 1 or 2 ruined dies rather than ruining 10 separate dies. The Poisson model assumes independent events, excessively penalizing large dies ($A > 200 mm^2$). The clustering parameter $\alpha$ correctly accounts for spatial clustering.</div>
            </div>

            <div class="question-block" id="q7_2">
                <div class="question-text">2. What is the standard sealed container used by overhead robotic hoist tracks (OHT) to transport 25 wafers under nitrogen purge between process tools?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q7_2" value="0"> FOUP (Front Opening Unified Pod)</label>
                    <label class="option-label"><input type="radio" name="q7_2" value="1"> Cardboard shipping crate</label>
                    <label class="option-label"><input type="radio" name="q7_2" value="2"> Open plastic tray</label>
                    <label class="option-label"><input type="radio" name="q7_2" value="3"> Metal paint can</label>
                </div>
                <div class="quiz-explanation" id="q7_2_exp">Correct! Front Opening Unified Pods (FOUPs) are the global SEMI standard for 300mm wafer transport, sealing 25 wafers in an ultra-clean, mini-environment purged with inert nitrogen ($N_2$) to prevent airborne molecular contamination.</div>
            </div>

            <div class="question-block" id="q7_3">
                <div class="question-text">3. What is wafer edge exclusion (typically 2 to 3 millimeters) and why are edge dies discarded?</div>
                <div class="options-grid">
                    <label class="option-label"><input type="radio" name="q7_3" value="0"> Edge dies are painted black for laser alignment</label>
                    <label class="option-label"><input type="radio" name="q7_3" value="1"> Edge dies suffer from extreme film non-uniformity, bevel clamp handling damage, and lithography aberrations, leading to near-zero yield</label>
                    <label class="option-label"><input type="radio" name="q7_3" value="2"> It allows workers to hold the wafer with bare hands</label>
                    <label class="option-label"><input type="radio" name="q7_3" value="3"> Edge exclusion is only used for square wafers</label>
                </div>
                <div class="quiz-explanation" id="q7_3_exp">Correct! The extreme bevel edge of a 300mm wafer experiences resist bead buildup, gas flow turbulence during deposition/etch, polishing pad roll-off during CMP, and mechanical robot gripper contact. Foundry design rules strictly exclude the outer 2&ndash;3mm perimeter.</div>
            </div>

            <button class="quiz-btn-submit" onclick="gradeQuiz(7)">Grade Level 7 Quiz</button>
        </div>

        <!-- Certificate 7 -->
        <div class="cert-card">
            <div class="cert-title">&#127891; Level 7 Certification: Megafab Operations Director</div>
            <p class="cert-desc">Score 100% on the Level 7 Quiz to earn your official CFS Megafab Operations Director Certificate!</p>
            <div class="cert-form">
                <input type="text" class="cert-input" id="l7_name" placeholder="Enter your full name">
                <button class="cert-btn" onclick="generateCert(7)">Claim Certificate &rarr;</button>
            </div>
        </div>
    </section>

</main>

<!-- Footer -->
<footer class="footer">
    <div class="footer-links">
        <a href="/">Home</a>
        <a href="/materials.php">Materials</a>
        <a href="/devices.php">Device</a>
        <a href="/chipdesign.php">Chip Design</a>
        <a href="/wafermanufacturing.php">Wafer Manufacturing</a>
        <a href="/sandstosilicon.php">From Sands to Silicon</a>
        <a href="/infrastructure.php">Infrastructure</a>
        <a href="/ai.php">AI</a>
        <a href="/llm.php">LLM</a>
        <a href="/applications.php">Applications</a>
        <a href="/agentplatform.php">Agent Platform</a>
        <a href="/placeroute.php">Place &amp; Route</a>
        <a href="/systolic.php">Systolic Array</a>
        <a href="/request-assessment/">Feasibility Assessment</a>
    </div>
    <p>&copy; <?php echo date('Y'); ?> ChipFoundryServices. All rights reserved. Advanced semiconductor wafer manufacturing education from Level 1 to Level 7 and megafab operations.</p>
</footer>

<!-- Interactive Simulators & Quiz Scripts -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    renderMathInElement(document.body, {
        delimiters: [
            {left: '$$', right: '$$', display: true},
            {left: '$', right: '$', display: false}
        ],
        throwOnError: false
    });
    // Initialize all simulators
    simLevel1();
    simLevel2();
    simLevel3();
    simLevel4();
    simLevel5();
    simLevel6();
    simLevel7();
});

// Navigation Tab Switcher
function switchLevel(lvl) {
    document.querySelectorAll('.level-section').forEach(function(el) {
        el.classList.remove('active');
    });
    document.querySelectorAll('.level-tab-btn').forEach(function(btn, idx) {
        btn.classList.toggle('active', (idx + 1) === lvl);
    });
    var target = document.getElementById('level-' + lvl);
    if (target) {
        target.classList.add('active');
        window.scrollTo({ top: target.offsetTop - 120, behavior: 'smooth' });
    }
}

// ----------------------------------------------------
// Level 1: Ingot Growth & Slicer Simulator
// ----------------------------------------------------
function simLevel1() {
    var temp = parseFloat(document.getElementById('l1_temp').value);
    var pull = parseFloat(document.getElementById('l1_pull').value);
    var thick = parseFloat(document.getElementById('l1_thick').value);

    document.getElementById('l1_temp_val').innerHTML = temp + ' &deg;C';
    document.getElementById('l1_pull_val').innerHTML = pull.toFixed(1) + ' mm/min';
    document.getElementById('l1_thick_val').innerHTML = thick + ' &mu;m';

    // Diameter inversely related to pull rate and temp
    var baseDiam = 300 * (1.5 / pull) * (1420 / temp);
    baseDiam = Math.max(150, Math.min(450, baseDiam));
    document.getElementById('l1_diameter').textContent = Math.round(baseDiam) + ' mm (' + (baseDiam/25.4).toFixed(1) + ' in)';

    var rectW = Math.max(30, Math.min(80, (baseDiam / 300) * 50));
    var ingot = document.getElementById('l1_ingot_rect');
    if (ingot) {
        ingot.setAttribute('width', rectW);
        ingot.setAttribute('x', 140 - (rectW / 2));
    }

    var qualityEl = document.getElementById('l1_quality');
    if (temp >= 1412 && temp <= 1440 && pull >= 1.0 && pull <= 2.0) {
        qualityEl.textContent = '100% Dislocation-Free Monocrystal';
        qualityEl.style.color = '#76b900';
    } else {
        qualityEl.textContent = 'Thermal Stress Dislocations Detected';
        qualityEl.style.color = '#ef4444';
    }

    // Kerf loss is ~150 um with diamond wire
    var kerf = 150;
    var wafersPerMeter = Math.floor(1000000 / (thick + kerf));
    document.getElementById('l1_wafers').textContent = wafersPerMeter.toLocaleString() + ' Wafers / meter';

    // SVG wafer lines
    var wafersGroup = document.getElementById('l1_wafers_sliced');
    if (wafersGroup) {
        wafersGroup.innerHTML = '';
        var numLines = Math.min(8, Math.floor(wafersPerMeter / 150));
        var ingotX = 140 - (rectW / 2);
        for (var i = 0; i < numLines; i++) {
            var yPos = 40 + i * 9;
            var line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
            line.setAttribute('x1', ingotX);
            line.setAttribute('y1', yPos);
            line.setAttribute('x2', ingotX + rectW);
            line.setAttribute('y2', yPos);
            line.setAttribute('stroke', '#38bdf8');
            line.setAttribute('stroke-width', '1');
            line.setAttribute('stroke-dasharray', '2');
            wafersGroup.appendChild(line);
        }
    }
}

// ----------------------------------------------------
// Level 2: Lithography Stencil Simulator
// ----------------------------------------------------
function simLevel2() {
    var rpm = parseFloat(document.getElementById('l2_rpm').value);
    var type = document.getElementById('l2_type').value;
    var dose = parseFloat(document.getElementById('l2_dose').value);

    document.getElementById('l2_rpm_val').textContent = rpm + ' RPM';
    document.getElementById('l2_dose_val').innerHTML = dose + ' mJ/cm&sup2;';

    // Film thickness: h proportional to 1/sqrt(rpm)
    var thickNm = Math.round(320 * Math.sqrt(4000 / rpm));
    document.getElementById('l2_thick').textContent = thickNm + ' nm';

    var prRect = document.getElementById('l2_pr_rect');
    if (prRect) {
        var svgH = Math.max(8, Math.min(32, thickNm / 16));
        prRect.setAttribute('height', svgH);
        prRect.setAttribute('y', 110 - svgH);
    }

    var statusEl = document.getElementById('l2_status');
    var cdEl = document.getElementById('l2_cd');
    var fidEl = document.getElementById('l2_fidelity');

    if (dose >= 30 && dose <= 45) {
        statusEl.textContent = 'Optimal Dose (Sharp Profiles)';
        statusEl.style.color = '#76b900';
        cdEl.textContent = '45 nm Critical Dimension';
        fidEl.textContent = '99.1% Contrast';
    } else if (dose < 30) {
        statusEl.textContent = 'Under-Exposed (Resist Scumming)';
        statusEl.style.color = '#f59e0b';
        cdEl.textContent = '> 65 nm (Footing / Bridging)';
        fidEl.textContent = '74.2% Contrast';
    } else {
        statusEl.textContent = 'Over-Exposed (Resist Thinning / Pinching)';
        statusEl.style.color = '#ef4444';
        cdEl.textContent = '< 32 nm (Line Collapse)';
        fidEl.textContent = '68.5% Contrast';
    }
}

// ----------------------------------------------------
// Level 3: Deal-Grove & Implantation Simulator
// ----------------------------------------------------
function simLevel3() {
    var gas = document.getElementById('l3_gas').value;
    var temp = parseFloat(document.getElementById('l3_temp').value);
    var time = parseFloat(document.getElementById('l3_time').value);
    var energy = parseFloat(document.getElementById('l3_energy').value);

    document.getElementById('l3_temp_val').innerHTML = temp + ' &deg;C';
    document.getElementById('l3_time_val').textContent = time + ' min';
    document.getElementById('l3_energy_val').textContent = energy + ' keV';

    // Deal-Grove calculation
    // Parabolic rate B: B0 * exp(-Ea / kT)
    var T_kelvin = temp + 273.15;
    var k_boltz = 8.617e-5; // eV/K
    var Ea_parabolic = (gas === 'wet') ? 1.0 : 1.24; // eV
    var B0 = (gas === 'wet') ? 3.86e5 : 7.72e4; // um^2 / hr
    var B = B0 * Math.exp(-Ea_parabolic / (k_boltz * T_kelvin));

    // Linear rate B/A
    var Ea_linear = (gas === 'wet') ? 1.96 : 2.0; // eV
    var BA0 = (gas === 'wet') ? 1.63e8 : 3.71e6; // um / hr
    var BA = BA0 * Math.exp(-Ea_linear / (k_boltz * T_kelvin));
    var A = B / BA;

    var time_hours = time / 60.0;
    var tau = 0.05; // hr
    var ox_um = ( -A + Math.sqrt(A*A + 4*B*(time_hours + tau)) ) / 2.0;
    var ox_nm = ox_um * 1000.0;
    if (isNaN(ox_nm) || ox_nm < 1) ox_nm = 10;

    document.getElementById('l3_ox_thick').textContent = ox_nm.toFixed(1) + ' nm';

    var regimeEl = document.getElementById('l3_regime');
    if (time_hours < (A*A / (4*B)) * 0.3) {
        regimeEl.textContent = 'Linear Reaction Regime (x ~ (B/A)t)';
        regimeEl.style.color = '#38bdf8';
    } else if (time_hours > (A*A / (4*B)) * 2.0) {
        regimeEl.textContent = 'Parabolic Diffusion Regime (x^2 ~ Bt)';
        regimeEl.style.color = '#f59e0b';
    } else {
        regimeEl.textContent = 'Transition Regime (Reaction + Diffusion)';
        regimeEl.style.color = '#76b900';
    }

    // LSS projected range for Boron in Silicon
    // Rp approximately 3.5 nm / keV for Boron
    var rp_nm = energy * 3.5;
    var straggle_nm = rp_nm * 0.24;
    document.getElementById('l3_rp').textContent = Math.round(rp_nm) + ' nm';
    document.getElementById('l3_straggle').innerHTML = '&plusmn; ' + Math.round(straggle_nm) + ' nm';

    // SVG updates
    var oxRect = document.getElementById('l3_ox_rect');
    var oxLbl = document.getElementById('l3_ox_lbl');
    var rectH = Math.max(6, Math.min(30, ox_nm / 8));
    if (oxRect) {
        oxRect.setAttribute('height', rectH);
        oxRect.setAttribute('y', 70 - rectH);
    }
    if (oxLbl) {
        oxLbl.textContent = 'SiO2 (' + Math.round(ox_nm) + ' nm)';
        oxLbl.setAttribute('y', 70 - (rectH / 2) + 3);
    }

    var peakCircle = document.getElementById('l3_rp_peak');
    if (peakCircle) {
        var cy = Math.min(130, 70 + (rp_nm / 3));
        peakCircle.setAttribute('cy', cy);
    }
}

// ----------------------------------------------------
// Level 4: Film Deposition & CMP Simulator
// ----------------------------------------------------
function simLevel4() {
    var method = document.getElementById('l4_method').value;
    var ar = parseFloat(document.getElementById('l4_ar').value);
    var p = parseFloat(document.getElementById('l4_p').value);
    var v = parseFloat(document.getElementById('l4_v').value);

    document.getElementById('l4_ar_val').textContent = ar + ' : 1';
    document.getElementById('l4_p_val').textContent = p.toFixed(1) + ' psi';
    document.getElementById('l4_v_val').textContent = v.toFixed(1) + ' m/s';

    var stepCov = 100;
    var voidRiskEl = document.getElementById('l4_void_risk');

    if (method === 'pvd') {
        stepCov = Math.max(10, Math.round(85 / Math.sqrt(ar)));
        if (ar >= 3) {
            voidRiskEl.textContent = 'Severe Keyhole Void (Metal Pinch-off)';
            voidRiskEl.style.color = '#ef4444';
        } else {
            voidRiskEl.textContent = 'Acceptable Profile';
            voidRiskEl.style.color = '#f59e0b';
        }
    } else if (method === 'cvd') {
        stepCov = Math.max(40, Math.round(95 - ar * 6));
        if (ar >= 8) {
            voidRiskEl.textContent = 'Seam Formation Risk';
            voidRiskEl.style.color = '#f59e0b';
        } else {
            voidRiskEl.textContent = 'Conformal Fill (No Voids)';
            voidRiskEl.style.color = '#76b900';
        }
    } else {
        // ALD
        stepCov = 99.8;
        voidRiskEl.textContent = 'Perfect Atomic Conformal Fill';
        voidRiskEl.style.color = '#76b900';
    }
    document.getElementById('l4_step_cov').textContent = stepCov + '% (Sidewall / Top)';

    // Preston MRR = Kp * P * V
    var Kp = 95; // nm / (psi * m/s * min)
    var mrr = Math.round(Kp * p * v);
    document.getElementById('l4_mrr').textContent = mrr + ' nm/min';

    var dishing = (p * v * 2.8).toFixed(1);
    document.getElementById('l4_dishing').textContent = dishing + ' nm';

    var filmPath = document.getElementById('l4_film_path');
    if (filmPath) {
        var strokeW = (method === 'ald') ? 6 : ((method === 'cvd') ? 8 : 11);
        filmPath.setAttribute('stroke-width', strokeW);
    }
}

// ----------------------------------------------------
// Level 5: EUV Litho & ICP-RIE Cockpit
// ----------------------------------------------------
function simLevel5() {
    var src = document.getElementById('l5_source').value;
    var dose = parseFloat(document.getElementById('l5_dose').value);
    var bias = parseFloat(document.getElementById('l5_bias').value);
    var gas = document.getElementById('l5_gas').value;

    document.getElementById('l5_dose_val').innerHTML = dose + ' mJ/cm&sup2;';
    document.getElementById('l5_bias_val').textContent = bias + ' W';

    var lambda = 13.5;
    var na = 0.33;
    var k1 = 0.32;
    var k2 = 0.6;

    if (src === 'duv') {
        lambda = 193.0;
        na = 1.35;
        k1 = 0.28;
    } else if (src === 'euv055') {
        lambda = 13.5;
        na = 0.55;
        k1 = 0.30;
    }

    var cd = (k1 * lambda) / na;
    var dof = (k2 * lambda) / (na * na);

    document.getElementById('l5_cd').textContent = cd.toFixed(1) + ' nm';
    document.getElementById('l5_dof').textContent = Math.round(dof) + ' nm';

    // Sidewall angle
    var angle = 85.0 + (bias / 600) * 4.6;
    if (gas === 'sf6') angle = 89.8;
    document.getElementById('l5_angle').innerHTML = angle.toFixed(1) + '&deg; (Anisotropic)';

    // Stochastics
    var stochEl = document.getElementById('l5_stoch');
    if (dose >= 40) {
        stochEl.textContent = 'Low Stochastic Defectivity (< 0.01 ppb)';
        stochEl.style.color = '#76b900';
    } else {
        stochEl.textContent = 'High Stochastic Micro-bridging Risk';
        stochEl.style.color = '#ef4444';
    }
}

// ----------------------------------------------------
// Level 6: ALD & ALE Monolayer Simulator
// ----------------------------------------------------
function simLevel6() {
    var mode = document.getElementById('l6_mode').value;
    var mat = document.getElementById('l6_mat').value;
    var cycles = parseInt(document.getElementById('l6_cycles').value);
    var temp = parseFloat(document.getElementById('l6_temp').value);

    document.getElementById('l6_cycles_val').textContent = cycles + ' Cycles';
    document.getElementById('l6_temp_val').innerHTML = temp + ' &deg;C';

    var gpc = 1.0;
    if (mat === 'hfo2') gpc = 0.85;
    else if (mat === 'tin') gpc = 0.42;
    else if (mat === 'ru') gpc = 0.52;

    // Thermal window penalty
    if (temp < 200 || temp > 320) gpc *= 0.88;

    var totalThickAngstrom = cycles * gpc;
    var totalThickNm = totalThickAngstrom / 10.0;

    document.getElementById('l6_gpc').textContent = gpc.toFixed(2) + ' \u00C5 / cycle';
    document.getElementById('l6_thick').textContent = totalThickNm.toFixed(2) + ' nm (' + Math.round(totalThickAngstrom) + ' \u00C5)';

    // SVG atomic visualizer
    var atomGroup = document.getElementById('l6_atomic_layers');
    if (atomGroup) {
        atomGroup.innerHTML = '';
        var numLayers = Math.min(7, Math.max(1, Math.round(cycles / 14)));
        var atomColor = (mode === 'ald') ? '#76b900' : '#a855f7';
        for (var l = 0; l < numLayers; l++) {
            var y = 74 - l * 8;
            for (var x = 30; x <= 250; x += 14) {
                var c = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                c.setAttribute('cx', x);
                c.setAttribute('cy', y);
                c.setAttribute('r', 4);
                c.setAttribute('fill', atomColor);
                atomGroup.appendChild(c);
            }
        }
    }
}

// ----------------------------------------------------
// Level 7: Yield & Economics Simulator
// ----------------------------------------------------
function simLevel7() {
    var areaMm2 = parseFloat(document.getElementById('l7_area').value);
    var d0 = parseFloat(document.getElementById('l7_d0').value);
    var alpha = parseFloat(document.getElementById('l7_alpha').value);
    var cost = parseFloat(document.getElementById('l7_cost').value);

    document.getElementById('l7_area_val').innerHTML = areaMm2 + ' mm&sup2;';
    document.getElementById('l7_d0_val').textContent = d0.toFixed(2) + ' /cm\u00B2';
    document.getElementById('l7_alpha_val').textContent = alpha.toFixed(1);
    document.getElementById('l7_cost_val').textContent = '$ ' + cost.toLocaleString();

    // 300mm wafer diameter, 2mm edge exclusion -> effective diameter = 296mm
    var d = 296.0; // mm
    var r = d / 2.0;
    var waferArea = Math.PI * r * r;

    // Gross Dies per Wafer (DPW)
    var dpw = Math.floor( (waferArea / areaMm2) - (Math.PI * d / Math.sqrt(2 * areaMm2)) );
    if (dpw < 1) dpw = 1;
    document.getElementById('l7_dpw').textContent = dpw.toLocaleString() + ' Gross Dies';

    // Negative Binomial Yield: Y = (1 + A*D0 / alpha)^(-alpha)
    // A in cm^2:
    var areaCm2 = areaMm2 / 100.0;
    var term = 1.0 + (areaCm2 * d0) / alpha;
    var yieldFraction = Math.pow(term, -alpha);
    var yieldPct = (yieldFraction * 100.0).toFixed(1);

    var yieldEl = document.getElementById('l7_yield');
    yieldEl.textContent = yieldPct + '%';
    if (yieldFraction > 0.8) yieldEl.style.color = '#76b900';
    else if (yieldFraction > 0.6) yieldEl.style.color = '#f59e0b';
    else yieldEl.style.color = '#ef4444';

    var goodDies = Math.round(dpw * yieldFraction);
    document.getElementById('l7_good_dies').textContent = goodDies.toLocaleString() + ' Good Dies';

    var cpgd = cost / (goodDies > 0 ? goodDies : 1);
    document.getElementById('l7_cpgd').textContent = '$ ' + cpgd.toFixed(2) + ' / die';

    // SVG Defect Map
    var defGroup = document.getElementById('l7_defects_group');
    if (defGroup) {
        defGroup.innerHTML = '';
        var numDefects = Math.min(45, Math.round(d0 * 120));
        // Clustered center
        var clusterCenterX = 150;
        var clusterCenterY = 65;
        for (var i = 0; i < numDefects; i++) {
            var angle = Math.random() * 2 * Math.PI;
            var dist = Math.pow(Math.random(), alpha) * 45;
            var cx = clusterCenterX + Math.cos(angle) * dist;
            var cy = clusterCenterY + Math.sin(angle) * dist;
            var dot = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            dot.setAttribute('cx', cx);
            dot.setAttribute('cy', cy);
            dot.setAttribute('r', 2);
            dot.setAttribute('fill', '#ef4444');
            defGroup.appendChild(dot);
        }
    }
}

// ----------------------------------------------------
// Quiz Grading & Verification Logic
// ----------------------------------------------------
var correctAnswers = {
    1: { q1_1: '1', q1_2: '2', q1_3: '2' },
    2: { q2_1: '1', q2_2: '1', q2_3: '0' },
    3: { q3_1: '1', q3_2: '1', q3_3: '1' },
    4: { q4_1: '2', q4_2: '1', q4_3: '1' },
    5: { q5_1: '1', q5_2: '1', q5_3: '1' },
    6: { q6_1: '1', q6_2: '1', q6_3: '1' },
    7: { q7_1: '1', q7_2: '0', q7_3: '1' }
};

function gradeQuiz(lvl) {
    var answers = correctAnswers[lvl];
    var score = 0;
    var total = 3;

    for (var qId in answers) {
        var correctVal = answers[qId];
        var radios = document.getElementsByName(qId);
        var expEl = document.getElementById(qId + '_exp');
        if (expEl) expEl.style.display = 'block';

        for (var i = 0; i < radios.length; i++) {
            var label = radios[i].parentElement;
            label.classList.remove('correct', 'incorrect');
            if (radios[i].checked) {
                if (radios[i].value === correctVal) {
                    label.classList.add('correct');
                    score++;
                } else {
                    label.classList.add('incorrect');
                }
            } else if (radios[i].value === correctVal) {
                label.classList.add('correct');
            }
        }
    }

    var badge = document.getElementById('l' + lvl + '_quiz_badge');
    if (badge) {
        badge.textContent = 'Score: ' + score + '/' + total;
        badge.style.color = (score === total) ? '#76b900' : '#76b900';
    }
}

// ----------------------------------------------------
// Certificate Generation
// ----------------------------------------------------
const certData = {
    "1": { "title": "Junior Silicon Apprentice", "sub": "Level 1 Certificate", "desc": "Awarded for successfully mastering The Secret Silicon Kitchen & Ingot Boule Crystal Growth." },
    "2": { "title": "Cleanroom Litho Technician", "sub": "Level 2 Certificate", "desc": "Awarded for successfully mastering Photolithography Stencils, Spin-Coating & Cleanroom Physics." },
    "3": { "title": "Thermal & Doping Specialist", "sub": "Level 3 Certificate", "desc": "Awarded for successfully mastering Deal-Grove Oxidation Kinetics, Ion Implantation & Thermal Activation." },
    "4": { "title": "Thin Films & Planarization Engineer", "sub": "Level 4 Certificate", "desc": "Awarded for successfully mastering Thin Film Deposition Kinetics (CVD/PVD/ALD) & Prestonian CMP Planarization." },
    "5": { "title": "Advanced Litho & Plasma Etch Architect", "sub": "Level 5 Certificate", "desc": "Awarded for successfully mastering EUV Lithography, High-NA Anamorphic Optics & Advanced ICP-RIE Plasma Etch Kinetics." },
    "6": { "title": "PhD Atomic Scale Process Fellow", "sub": "Level 6 Certificate", "desc": "Awarded for successfully mastering Atomic Layer Deposition (ALD), Directional ALE & 3D Heterogeneous Backside Integration." },
    "7": { "title": "Megafab Operations Director", "sub": "Level 7 Certificate", "desc": "Awarded for successfully mastering 300mm Megafab Operations, In-Line Metrology, Poisson/Negative-Binomial Yield Modeling & CapEx Economics." }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('l' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-FAB-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}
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
<div class="cfs2-ad"><ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-9945226907839992" data-ad-slot="9559415841" data-ad-format="auto" data-full-width-responsive="true"></ins><script>(function(){function cfsPushAd(){(adsbygoogle=window.adsbygoogle||[]).push({});}if(document.readyState==="complete"){cfsPushAd();}else{window.addEventListener("load",cfsPushAd);}})();</script></div><footer class="cfs2-ftr">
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
      <div style="font-size: 1.3rem; color: #1a1a1a; font-weight: 700; letter-spacing:0.5px;">Chip Foundry <span style="color:#5c8f00;">Services</span></div>
      <p style="color: #6b6b60; font-size: 0.95rem; margin: 18px 0; font-style: italic;">hereby certifies that</p>
      <div style="margin-bottom: 20px;">
        <input type="text" id="studentNameInput" placeholder="Enter Full Legal Name" style="background:transparent;border:none;border-bottom:1px solid #c9c7ba;color:#1a1a1a;padding:8px 18px;font-size:1.4rem;font-weight:700;text-align:center;width:80%;max-width:420px;font-family:Georgia,serif;" value="Distinguished Engineer">
      </div>
      <p style="color: #4a4a40; font-size: 0.98rem; margin-bottom: 10px;">has completed all the requirements for and earned the</p>
      <h2 id="certTitle" style="font-size: 1.5rem; color: #5c8f00; margin-bottom: 18px; font-weight: 700; line-height:1.3;">Certificate of Mastery</h2>
      <div id="certSubtitle" style="font-size: 1.05rem; color: #1a1a1a; font-weight: 600; margin-bottom: 8px;"></div>
      <p style="color: #4a4a40; font-size: 0.95rem; line-height: 1.6; max-width: 520px; margin: 0 auto 22px;" id="certDesc"></p>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-FAB-L1-00000000-VERIFIED</div>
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
