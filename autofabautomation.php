<?php
// CFS Automotive Wafer Handling and Factory Automation
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Wafer Handling and Factory Automation | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Wafer Handling and Factory Automation: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass detailing OHT vehicle transport, FOUP N2 purging (<0.1 ppb AMC), robotic transfer vibration (<0.2g), MES Q-time dispatching, and 100% die-level traceability.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autofabautomation.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Wafer Handling and Factory Automation | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass detailing OHT vehicle transport, FOUP N2 purging (<0.1 ppb AMC), robotic transfer vibration (<0.2g), MES Q-time dispatching, and 100% die-level traceability.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autofabautomation.php">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/contrib/auto-render.min.js" crossorigin="anonymous" onload="if(typeof renderMath==='function')renderMath();"></script>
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
        .header-nav { display: flex; align-items: center; gap: 14px; font-size: 0.85rem; flex-wrap: wrap; }
        .header-nav a { color: #d4d4d4; font-weight: 500; }
        .header-nav a:hover { color: #76b900; text-decoration: none; }
        .header-nav .univ-badge {
            background: rgba(118,185,0, 0.2);
            color: #8fd400;
            border: 1px solid rgba(118,185,0, 0.4);
            padding: 2px 8px;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Hero */
        .hero {
            background: radial-gradient(circle at 50% 20%, rgba(118,185,0, 0.15) 0%, rgba(0,0,0, 0) 70%);
            padding: 36px 24px 28px;
            text-align: center;
            border-bottom: 1px solid #2a2a2a;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(118,185,0, 0.15);
            border: 1px solid rgba(118,185,0, 0.4);
            color: #8fd400;
            padding: 5px 14px;
            border-radius: 9999px;
            font-size: 0.82rem;
            font-weight: 700;
            margin-bottom: 20px;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }
        .hero h1 {
            font-size: 2.8rem;
            font-weight: 850;
            color: #ffffff;
            margin-bottom: 16px;
            line-height: 1.15;
            letter-spacing: -0.8px;
        }
        .hero h1 span {
            background: linear-gradient(135deg, #76b900, #8fd400, #c6ec8a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero p {
            max-width: 1192px;
            margin: 0 auto 24px;
            font-size: 1.1rem;
            color: #a3a3a3;
            line-height: 1.6;
        }

        /* Hero Stats */
        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 32px;
            flex-wrap: wrap;
            margin-top: 24px;
        }
        .stat-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .stat-val {
            font-size: 1.5rem;
            font-weight: 800;
            color: #ffffff;
        }
        .stat-val span { color: #76b900; }
        .stat-lbl {
            font-size: 0.8rem;
            color: #8a8a8a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Level Bar */
        .level-bar-wrap {
            position: sticky; top: 64px; z-index: 990;
            background: #0b0b0b;
            border-bottom: 1px solid #2a2a2a;
            padding: 10px 24px;
            display: flex;
            justify-content: center;
        }
        .level-bar {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            max-width: 1240px;
            width: 100%;
            scrollbar-width: none;
        }
        .level-bar::-webkit-scrollbar { display: none; }
        .level-btn {
            background: #151515;
            border: 1px solid #2a2a2a;
            color: #a3a3a3;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            transition: all 0.2s;
        }
        .level-btn:hover {
            border-color: #76b900;
            color: #f2f2f2;
            background: #1a1a1a;
        }
        .level-btn.active {
            background: #76b900;
            color: #ffffff;
            border-color: #76b900;
            box-shadow: 0 0 12px rgba(118,185,0, 0.4);
        }
        .level-btn .badge {
            background: rgba(0, 0, 0, 0.25);
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.72rem;
            font-weight: 700;
        }

        /* Main Container */
        .main-wrap, .main-container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 40px 24px 80px;
        }

        /* Level Content */
        .level-container { display: none; animation: fadeIn 0.3s ease; }
        .level-container.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }

        .level-header {
            margin-bottom: 32px;
            padding-bottom: 20px;
            border-bottom: 1px solid #2a2a2a;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 16px;
        }
        .level-meta-badge {
            font-size: 0.78rem;
            font-weight: 800;
            color: #76b900;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 6px;
        }
        .level-title {
            font-size: 2rem;
            font-weight: 850;
            color: #ffffff;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }
        .level-subtitle {
            font-size: 1rem;
            color: #a3a3a3;
            max-width: none;
            margin-top: 6px;
        }

        /* Module Grid */
        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(340px, 100%), 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }
        .module-card {
            background: #111111;
            border: 1px solid #2a2a2a;
            border-radius: 12px;
            padding: 26px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s, border-color 0.2s;
        }
        .module-card:hover {
            border-color: rgba(118,185,0, 0.4);
            transform: translateY(-2px);
        }
        .module-num {
            font-size: 0.75rem;
            font-weight: 800;
            color: #76b900;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
        }
        .module-card h3 {
            font-size: 1.25rem;
            font-weight: 750;
            color: #ffffff;
            margin-bottom: 12px;
            line-height: 1.3;
        }
        .module-card p {
            font-size: 0.92rem;
            color: #d4d4d4;
            margin-bottom: 12px;
            line-height: 1.6;
        }
        .module-card ul {
            list-style: none;
            margin-bottom: 16px;
        }
        .module-card ul li {
            position: relative;
            padding-left: 18px;
            font-size: 0.88rem;
            color: #a3a3a3;
            margin-bottom: 6px;
            line-height: 1.5;
        }
        .module-card ul li::before {
            content: "•";
            position: absolute; left: 4px;
            color: #76b900;
            font-weight: bold;
        }
        .formula-box {
            background: #0a0a0a;
            border: 1px solid #2a2a2a;
            border-left: 3px solid #76b900;
            border-radius: 6px;
            padding: 12px 16px;
            font-size: 0.95rem;
            color: #e6e6e6;
            margin-top: 14px;
            overflow-x: auto;
            text-align: center;
        }
        .formula-box .katex-display {
            margin: 0.35em 0 !important;
        }

        /* Interactive Lab */
        .lab-card {
            background: #101010;
            border: 1px solid #2a2a2a;
            border-radius: 14px;
            padding: 28px;
            margin-bottom: 40px;
        }
        .lab-header {
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #1a1a1a;
        }
        .lab-tag {
            font-size: 0.78rem;
            font-weight: 800;
            color: #8fd400;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 4px;
        }
        .lab-title { font-size: 1.5rem; font-weight: 800; color: #fff; }
        .lab-subtitle { font-size: 0.92rem; color: #a3a3a3; margin-top: 4px; }
        .lab-content {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 28px;
        }
        @media (max-width: 900px) {
            .lab-content { grid-template-columns: 1fr; }
        }
        .controls-grid {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .control-item { display: flex; flex-direction: column; gap: 6px; }
        .ctrl-lbl {
            font-size: 0.82rem;
            font-weight: 600;
            color: #d4d4d4;
            display: flex;
            justify-content: space-between;
        }
        .ctrl-val { color: #76b900; font-weight: 700; font-family: monospace; }
        .ctrl-slider {
            width: 100%;
            height: 6px;
            background: #202020;
            border-radius: 3px;
            outline: none;
            -webkit-appearance: none;
        }
        .ctrl-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 16px; height: 16px;
            border-radius: 50%;
            background: #76b900;
            cursor: pointer;
            transition: transform 0.1s;
        }
        .ctrl-slider::-webkit-slider-thumb:hover { transform: scale(1.2); }
        .canvas-box {
            background: #000000;
            border: 1px solid #202020;
            border-radius: 10px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 280px;
        }
        .readout-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 14px;
            margin-top: 20px;
        }
        .readout-item {
            background: #111111;
            border: 1px solid #2a2a2a;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
        }
        .ro-label { font-size: 0.72rem; color: #8a8a8a; text-transform: uppercase; font-weight: 700; }
        .ro-val { font-size: 1.25rem; font-weight: 800; color: #8fd400; font-family: monospace; margin-top: 4px; }

        /* Quiz */
        .quiz-section {
            background: #0d0d0d;
            border: 1px solid #2a2a2a;
            border-radius: 14px;
            padding: 28px;
            margin-bottom: 40px;
        }
        .quiz-header {
            margin-bottom: 24px;
            padding-bottom: 14px;
            border-bottom: 1px solid #1a1a1a;
        }
        .quiz-tag {
            font-size: 0.78rem;
            font-weight: 800;
            color: #76b900;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 4px;
        }
        .quiz-title { font-size: 1.4rem; font-weight: 800; color: #fff; }
        .quiz-q-wrap {
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 1px solid #1a1a1a;
        }
        .quiz-q-wrap:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .quiz-q-text {
            font-size: 1rem;
            font-weight: 600;
            color: #f2f2f2;
            margin-bottom: 14px;
        }
        .quiz-options {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .quiz-option {
            background: #151515;
            border: 1px solid #2a2a2a;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
            color: #d4d4d4;
            text-align: left;
            cursor: pointer;
            transition: all 0.2s;
        }
        .quiz-option:hover {
            border-color: #3a3a3a;
            background: #1a1a1a;
            color: #fff;
        }
        .quiz-option.correct {
            border-color: #76b900;
            background: rgba(118,185,0, 0.15);
            color: #8fd400;
            font-weight: 600;
        }
        .quiz-option.incorrect {
            border-color: #ef4444;
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
        }
        .quiz-exp, .quiz-explanation {
            margin-top: 10px;
            font-size: 0.85rem;
            color: #8fd400;
            background: rgba(118,185,0, 0.1);
            border-left: 3px solid #76b900;
            padding: 8px 12px;
            border-radius: 0 6px 6px 0;
            display: none;
        }

        /* Certificate Card */
        .cert-card {
            background: linear-gradient(135deg, rgba(118,185,0, 0.1) 0%, rgba(17,17,17, 0.8) 100%);
            border: 1px solid rgba(118,185,0, 0.35);
            border-radius: 12px;
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 30px;
        }
        .cert-info h4 { font-size: 1.15rem; color: #fff; margin-bottom: 4px; }
        .cert-info p { font-size: 0.85rem; color: #a3a3a3; }
        .cert-btn {
            background: #76b900;
            color: #fff;
            border: none;
            padding: 10px 22px;
            border-radius: 8px;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }
        .cert-btn:hover { background: #5f9600; }
        .cert-form { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .cert-input {
            background: #000000; border: 1px solid #3a3a3a; color: #fff;
            padding: 10px 14px; border-radius: 6px; font-size: 0.88rem; outline: none; min-width: 200px;
        }

        /* Fellow Medal */
        .fellow-medal-box {
            background: linear-gradient(135deg, #1c1917 0%, #111111 100%);
            border: 2px solid #f59e0b;
            border-radius: 16px;
            padding: 36px;
            text-align: center;
            margin-top: 40px;
            box-shadow: 0 0 30px rgba(245, 158, 11, 0.15);
        }
        .medal-icon { margin-bottom: 16px; font-size: 2.5rem; }
        .medal-title {
            font-size: 1.8rem;
            font-weight: 850;
            color: #fbbf24;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }
        .medal-desc {
            max-width: 680px;
            margin: 0 auto 20px;
            font-size: 0.95rem;
            color: #d1d5db;
            line-height: 1.6;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(8px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: #111111;
            border: 1px solid #2a2a2a;
            border-radius: 16px;
            max-width: 600px;
            width: 100%;
            padding: 32px;
            position: relative;
            text-align: center;
        }
        .modal-close {
            position: absolute; top: 16px; right: 16px;
            background: none; border: none; font-size: 1.5rem; color: #a3a3a3; cursor: pointer;
        }

        /* Golden certificate modal */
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

        /* Footer */
        .footer {
            background: #000000;
            border-top: 1px solid #2a2a2a;
            padding: 40px 24px;
            color: #8a8a8a;
            font-size: 0.82rem;
        }
        .footer a { color: #a3a3a3; }
        .footer a:hover { color: #76b900; }

        @media (max-width: 768px) {
            .hero h1 { font-size: 2.1rem; }
            .level-title { font-size: 1.5rem; }
            .modules-grid { grid-template-columns: 1fr; }
        }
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

<!-- Header -->
<header class="header">
    <div class="header-brand">
        <a href="/" style="display: flex; align-items: center; gap: 8px; color: #fff; text-decoration: none;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="2" width="20" height="20" rx="4"></rect>
                <path d="M6 18h12M6 14h12M6 10h12M6 6h12"></path>
            </svg>
            <span>ChipFoundryServices</span>
        </a>
    </div>
    <nav class="header-nav">
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autofabautomation.php" style="color: #76b900; font-weight: 700;">Automotive Wafer Handling and Factory Automation <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Fab Automation Masterclass
    </div>
    <h1>Automotive Wafer Handling and Factory Automation</h1>
    <p>7-level masterclass detailing OHT vehicle transport, FOUP N2 purging (<0.1 ppb AMC), robotic transfer vibration (<0.2g), MES Q-time dispatching, and 100% die-level traceability.</p>
    <div class="hero-stats">
        <div class="stat-item">
            <div class="stat-val">7 <span>Levels</span></div>
            <div class="stat-lbl">Level 1 to Fellow</div>
        </div>
        <div class="stat-item">
            <div class="stat-val">21 <span>Modules</span></div>
            <div class="stat-lbl">Rigorous Curriculum</div>
        </div>
        <div class="stat-item">
            <div class="stat-val">7 <span>Sim Labs</span></div>
            <div class="stat-lbl">Real-Time Engines</div>
        </div>
        <div class="stat-item">
            <div class="stat-val">7 <span>Mastery Badges</span></div>
            <div class="stat-lbl">Industry Fellow Laureate</div>
        </div>
    </div>
</section>

<!-- Level Switcher Bar -->
<div class="level-bar-wrap">
    <div class="level-bar">
        <button class="level-btn active" onclick="switchLevel(1)"><span class="badge">L1</span> Level 1</button>
        <button class="level-btn" onclick="switchLevel(2)"><span class="badge">L2</span> Level 2</button>
        <button class="level-btn" onclick="switchLevel(3)"><span class="badge">L3</span> Level 3</button>
        <button class="level-btn" onclick="switchLevel(4)"><span class="badge">L4</span> Level 4</button>
        <button class="level-btn" onclick="switchLevel(5)"><span class="badge">L5</span> Level 5</button>
        <button class="level-btn" onclick="switchLevel(6)"><span class="badge">L6</span> Level 6</button>
        <button class="level-btn" onclick="switchLevel(7)"><span class="badge">L7</span> Level 7</button>
    </div>
</div>

<main class="main-wrap">

<!-- LEVEL 1: FOUNDATIONAL PRINCIPLES & AUTOMOTIVE SILICON INTUITION -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Foundational Principles & Automotive Silicon Intuition</div>
            <div class="level-subtitle">Understand how semiconductor chips control vehicles, ensure passenger safety, and operate reliably across extreme temperatures.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Automotive Fab Automation Principles: SEMI Standards (E84, E87, E90)</h3>
                <p>Fab automation runs on a small set of SEMI standards. E84 defines the parallel I/O handshake that lets an overhead hoist vehicle load or unload a FOUP at a tool load port without collisions. E87 manages carriers at the tool, and E90 tracks each individual wafer inside the tool.</p>
                <p>Automotive fabs depend on these standards for more than efficiency. Every handoff they define is logged, so each wafer's route through the fab can be reconstructed later. That record is the starting point for the traceability that AEC-Q100 and IATF 16949 audits require.</p>
                <ul>
                    <li>E84 Handshake: Coordinating load-port and vehicle signals so a FOUP transfer starts only when both sides are ready.</li><li>E87 Carrier Management: Tracking carrier identity, slot map and access state at each tool.</li><li>E90 Substrate Tracking: Recording where each wafer is inside the tool at every step.</li><li>Audit-Ready Logs: Keeping handoff records that support automotive traceability audits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \texttt{CS\_0} \to \texttt{VALID} \to \texttt{L\_REQ} \to \texttt{TR\_REQ} \\ \to \texttt{READY} \to \texttt{BUSY} \to \texttt{COMPT} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Front-Opening Unified Pods (FOUP) & Cleanroom Automation</h3>
                <p>A FOUP (front-opening unified pod) holds 25 wafers of 300 mm in a sealed mini-environment. Wafers leave the FOUP only inside the tool's equipment front-end module, so they never touch the open cleanroom air.</p>
                <p>This lets the surrounding cleanroom run at a less strict class while the wafers themselves stay in ISO Class 1 conditions. The FOUP door, seals and kinematic coupling pins must stay within specification, because a worn seal or misaligned coupling becomes a particle source for all 25 wafers.</p>
                <ul>
                    <li>Sealed Mini-Environment: Keeping wafers isolated from cleanroom air except inside the tool.</li><li>25-Wafer Lots: Moving a standard lot of $25$ wafers per carrier.</li><li>Kinematic Coupling: Locating the FOUP on the load port with three pins for repeatable docking.</li><li>Seal Maintenance: Cleaning and replacing FOUP seals before they shed particles.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{Adders per pass} = \frac{N_{\text{after}} - N_{\text{before}}}{\text{wafers}} \\ \le 0.01 \ \ (\text{particles} \ge 45\,\text{nm}) \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Automated Material Handling Systems (AMHS) & OHT Vehicles</h3>
                <p>The automated material handling system (AMHS) moves FOUPs between tools on overhead hoist transport (OHT) vehicles running on ceiling rails. A large 300 mm fab runs hundreds of vehicles and tens of thousands of moves per day.</p>
                <p>Delivery time matters because idle tools waiting for wafers cost capacity. Fabs track the average and the tail of delivery time, since a few very late deliveries can starve a bottleneck tool. A common goal is a mean intra-bay delivery near two minutes, with the 95th percentile kept under control.</p>
                <ul>
                    <li>OHT Vehicles: Moving FOUPs on ceiling rails between stockers and load ports.</li><li>Move Volume: Handling tens of thousands of transport moves per day.</li><li>Delivery-Time Tail: Tracking the slow 95th-percentile deliveries, not just the mean.</li><li>Bottleneck Protection: Prioritizing deliveries to tools that limit fab output.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\bar{t}_{\text{OHT}} \le 120\,\text{s}, \qquad t_{95\%} \le 300\,\text{s}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Wafer Handling and Factory Automation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wafer handling and factory automation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>OHT Vehicle Speed (m/s)</span><span class="ctrl-val" id="autofabautomation_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autofabautomation_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autofabautomation_l1_c1_val').innerText = this.value + ' %'; updateLab_autofabautomation_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autofabautomation_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autofabautomation_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autofabautomation_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autofabautomation_1();">
                </div>
            </div>
            <div class="canvas-box">
                <div style="font-size: 0.85rem; font-weight: 700; color: #76b900; margin-bottom: 8px;">REAL-TIME SIMULATION TELEMETRY</div>
                <div style="flex:1; display:flex; align-items:center; justify-content:center; background:#000000; border-radius:8px; border:1px dashed #2a2a2a; padding:16px; text-align:center;">
                    <div style="font-size:0.92rem; color:#a3a3a3; max-width:440px;">
                        Interactive physics simulator running client-side transfer models, carrier drift-diffusion kinetics, and boundary potential solvers.
                    </div>
                </div>
                <div class="readout-grid">
            <div class="readout-item">
                <div class="ro-label">Lot Delivery Latency (s)</div>
                <div class="ro-val" id="autofabautomation_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autofabautomation_l1_r2">Pass Grade 0</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l1_q1">
            <div class="quiz-q-text">What does the SEMI E84 standard define?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l1_q1', 0)">A) The parallel I/O handshake between a transport vehicle and a tool load port during a carrier transfer.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l1_q1', 1)">B) The wafer-level electrical test program.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l1_q1', 2)">C) The maximum number of wafers in a lot.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l1_q1', 3)">D) The chemical cleanliness of a FOUP.</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l1_q2">
            <div class="quiz-q-text">Why can a 300 mm fab keep wafers in ISO Class 1 conditions without making the entire cleanroom that clean?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l1_q2', 0)">A) Because wafers are cleaned after every move.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l1_q2', 1)">B) Because wafers stay inside sealed FOUPs and are opened only inside the tool's equipment front-end module.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l1_q2', 2)">C) Because particles do not affect 300 mm wafers.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l1_q2', 3)">D) Because the AMHS filters the air in each bay.</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l1_q3">
            <div class="quiz-q-text">Why does a fab track the 95th-percentile OHT delivery time in addition to the mean?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l1_q3', 0)">A) Because slow deliveries reduce particle counts.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l1_q3', 1)">B) Because the mean is always zero.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l1_q3', 2)">C) Because a few very late deliveries can leave a bottleneck tool idle even when the average looks good.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l1_q3', 3)">D) Because the 95th percentile is required by E90.</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Wafer Handling and Factory Automation Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer Handling and Factory Automation at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoauto91_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: AUTOMOTIVE FUNCTIONAL SYSTEMS & TRANSDUCER BLOCKS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Automotive Functional Systems & Transducer Blocks</div>
            <div class="level-subtitle">Explore automotive MCUs, battery management, BCD power stages, radar transceivers, LiDAR sensors, and in-vehicle networking.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Atmospheric and Vacuum Robotic Transfer Arms (End-Effectors)</h3>
                <p>Wafer transfer robots move wafers between FOUPs, load locks and process chambers. Atmospheric robots work in the equipment front-end module, and vacuum robots work inside the transfer chamber of cluster tools where wafers move between chambers without breaking vacuum.</p>
                <p>The end-effector is the part that touches the wafer. Its material, flatness and contact pads determine whether the robot can pick and place wafers repeatedly without scratching the backside, shedding particles or creating electrostatic charge.</p>
                <ul>
                    <li>Atmospheric Robots: Handling wafers between FOUPs and load locks at ambient pressure.</li><li>Vacuum Robots: Moving wafers between chambers inside the transfer module.</li><li>End-Effector Contact: Limiting contact to small pads at the wafer edge or backside.</li><li>ESD Control: Using dissipative materials so transfers do not charge the wafer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{Throughput} = \frac{3600}{t_{\text{swap}} + t_{\text{move}}} \\ \text{wafers/h per arm} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Edge-Grip vs Vacuum Chucking Mechanics & Wafer Slippage</h3>
                <p>End-effectors hold wafers by vacuum suction on the backside or by gripping the edge. Vacuum is simple and holds firmly, but it only works at atmospheric pressure and touches a larger backside area. Edge grip works in vacuum and avoids backside contact but needs precise mechanics.</p>
                <p>Slippage happens when acceleration exceeds what friction or suction can resist. The maximum safe acceleration is set by the friction coefficient between pad and wafer, or by the suction force, and motion profiles are tuned to stay below it.</p>
                <ul>
                    <li>Vacuum Chucking: Holding the wafer by backside suction at atmospheric pressure.</li><li>Edge Grip: Clamping the wafer edge, which also works inside vacuum chambers.</li><li>Friction Limit: Keeping acceleration below $\mu g$ for friction-only pads.</li><li>Motion Profiles: Shaping acceleration and jerk so wafers never slide.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} a_{\max} = \mu_s\, g \ \ \text{(friction pads)} \\ a_{\max} = \frac{\mu_s (F_{\text{vac}} + m g)}{m} \ \ \text{(vacuum)} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Vibration Shock Limits (&lt;0.2 g) During Wafer Acceleration</h3>
                <p>Wafers can be damaged by shock and vibration during transfer, both through slippage and through edge chipping that later grows into cracks. Automotive fabs set tight limits on acceleration during handling, often around $0.2\,g$ for sensitive moves.</p>
                <p>Accelerometer wafers, which are instrumented wafers carried through the same robot paths, measure the actual shock profile. They reveal worn bearings, loose belts or poorly tuned motion profiles before they cause broken or scratched product wafers.</p>
                <ul>
                    <li>Shock Limits: Keeping peak handling acceleration below about $0.2\,g$.</li><li>Edge Chipping: Preventing small chips that grow into cracks during thermal processing.</li><li>Instrumented Wafers: Measuring real shock profiles with accelerometer wafers.</li><li>Predictive Maintenance: Detecting worn mechanics from rising vibration levels.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} a_{\text{peak}} \le 0.2\,g = 1.96\,\text{m/s}^2 \\ \left|\tfrac{da}{dt}\right| \le j_{\max} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Wafer Handling and Factory Automation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wafer handling and factory automation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Robot Arm Acceleration (m/s²)</span><span class="ctrl-val" id="autofabautomation_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autofabautomation_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autofabautomation_l2_c1_val').innerText = this.value + ' %'; updateLab_autofabautomation_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autofabautomation_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autofabautomation_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autofabautomation_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autofabautomation_2();">
                </div>
            </div>
            <div class="canvas-box">
                <div style="font-size: 0.85rem; font-weight: 700; color: #76b900; margin-bottom: 8px;">REAL-TIME SIMULATION TELEMETRY</div>
                <div style="flex:1; display:flex; align-items:center; justify-content:center; background:#000000; border-radius:8px; border:1px dashed #2a2a2a; padding:16px; text-align:center;">
                    <div style="font-size:0.92rem; color:#a3a3a3; max-width:440px;">
                        Interactive physics simulator running client-side transfer models, carrier drift-diffusion kinetics, and boundary potential solvers.
                    </div>
                </div>
                <div class="readout-grid">
            <div class="readout-item">
                <div class="ro-label">Wafer Inertial Slip Margin (µm)</div>
                <div class="ro-val" id="autofabautomation_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autofabautomation_l2_r2">Pass Grade 0</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l2_q1">
            <div class="quiz-q-text">Why do cluster tools need vacuum robots in addition to atmospheric robots?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l2_q1', 0)">A) Atmospheric robots cannot hold 300 mm wafers.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l2_q1', 1)">B) Vacuum robots are only used for test wafers.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l2_q1', 2)">C) Vacuum robots are cheaper.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l2_q1', 3)">D) Wafers must move between process chambers without breaking vacuum, which atmospheric robots cannot do.</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l2_q2">
            <div class="quiz-q-text">A friction-pad end-effector has static friction coefficient $\mu_s = 0.3$. Roughly what is the maximum horizontal acceleration before the wafer slips?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l2_q2', 0)">A) $0.3\,g$</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l2_q2', 1)">B) $3\,g$</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l2_q2', 2)">C) There is no limit.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l2_q2', 3)">D) $0.03\,g$</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l2_q3">
            <div class="quiz-q-text">What is the main purpose of running an accelerometer wafer through a robot's transfer path?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l2_q3', 0)">A) To clean the end-effector.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l2_q3', 1)">B) To measure the actual shock and vibration seen by wafers and catch worn or mistuned mechanics early.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l2_q3', 2)">C) To calibrate the wafer thickness.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l2_q3', 3)">D) To test the FOUP seal.</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Wafer Handling and Factory Automation Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer Handling and Factory Automation at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoauto92_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: MATERIALS SCIENCE, WIDE-BANDGAP & HIGH-RELIABILITY INTEGRATION -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Materials Science, Wide-Bandgap & High-Reliability Integration</div>
            <div class="level-subtitle">Master automotive-grade Silicon, SiC, GaN, high-k dielectrics, thick gate oxides, and ruggedized packaging substrates.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>FOUP Purge Technologies: Ultra-Pure Nitrogen (N2) / Clean Dry Air (CDA)</h3>
                <p>When a FOUP door opens, wafers are exposed to whatever gas is inside the pod. Purging the FOUP with ultra-pure nitrogen or clean dry air (CDA) at the load port or in the stocker replaces moist, contaminated air with clean gas.</p>
                <p>Nitrogen purge removes both moisture and oxygen, which slows native oxide growth and copper corrosion between steps. CDA is cheaper and removes moisture but leaves oxygen, so it suits steps where oxidation is less critical.</p>
                <ul>
                    <li>Nitrogen Purge: Removing moisture and oxygen from the FOUP atmosphere.</li><li>Clean Dry Air: Removing moisture at lower cost where oxygen is acceptable.</li><li>Purge Points: Purging at load ports and stocker shelves.</li><li>Oxidation Control: Limiting native oxide and copper corrosion between steps.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} C(t) = C_0\, e^{-Q t / V} \\ \text{(well-mixed purge, volume } V,\ \text{flow } Q) \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Micro-Environment Moisture Control (&lt;1% RH)</h3>
                <p>Moisture inside a FOUP drives several problems: native oxide growth on bare silicon, corrosion of exposed copper, and reactions with halogen residues left after etch. Purged FOUPs can keep relative humidity below about $1\%$.</p>
                <p>Humidity rises again once purge stops, because moisture outgasses from the FOUP walls and from the wafers. The rate of this rise sets how long a lot can wait unpurged, which links purge control to the queue-time limits used in dispatching.</p>
                <ul>
                    <li>Low-Humidity Target: Holding relative humidity below about $1\%$ in purged FOUPs.</li><li>Wall Outgassing: Accounting for moisture released by FOUP plastics.</li><li>Copper Corrosion: Protecting exposed copper after CMP and etch.</li><li>Purge Hold Time: Limiting unpurged wait time before humidity recovers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{RH}(t) \approx \text{RH}_{\text{p}} + (\text{RH}_{\text{amb}} - \text{RH}_{\text{p}}) \\ \times \left(1 - e^{-t/\tau}\right) \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Airborne Molecular Contamination (AMC: VOCs, Amines, Acids)</h3>
                <p>Airborne molecular contamination (AMC) includes acids, bases such as amines and ammonia, volatile organic compounds and dopants carried in the air. These are molecules rather than particles, so particle filters do not stop them.</p>
                <p>AMC causes T-topping in chemically amplified photoresists, haze on optics and wafers, and corrosion. Fabs control it with chemical filters, monitoring by ion chromatography or real-time sensors, and purged FOUPs that keep wafers away from bay air.</p>
                <ul>
                    <li>AMC Classes: Monitoring acids, bases, condensable organics and dopants separately.</li><li>Resist Sensitivity: Preventing amine-driven T-topping in chemically amplified resists.</li><li>Chemical Filtration: Using adsorbent filters, since particle filters do not stop molecules.</li><li>Monitoring: Tracking AMC in parts per billion with sampling or real-time sensors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{SEMI F21 classes: MA, MB, MC, MD} \\ \text{(acids, bases, condensables, dopants)} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Wafer Handling and Factory Automation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wafer handling and factory automation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>N2 Purge Flow (slm)</span><span class="ctrl-val" id="autofabautomation_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autofabautomation_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autofabautomation_l3_c1_val').innerText = this.value + ' %'; updateLab_autofabautomation_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autofabautomation_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autofabautomation_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autofabautomation_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autofabautomation_3();">
                </div>
            </div>
            <div class="canvas-box">
                <div style="font-size: 0.85rem; font-weight: 700; color: #76b900; margin-bottom: 8px;">REAL-TIME SIMULATION TELEMETRY</div>
                <div style="flex:1; display:flex; align-items:center; justify-content:center; background:#000000; border-radius:8px; border:1px dashed #2a2a2a; padding:16px; text-align:center;">
                    <div style="font-size:0.92rem; color:#a3a3a3; max-width:440px;">
                        Interactive physics simulator running client-side transfer models, carrier drift-diffusion kinetics, and boundary potential solvers.
                    </div>
                </div>
                <div class="readout-grid">
            <div class="readout-item">
                <div class="ro-label">Residual FOUP AMC (ppb)</div>
                <div class="ro-val" id="autofabautomation_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autofabautomation_l3_r2">Pass Grade 0</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l3_q1">
            <div class="quiz-q-text">Why is nitrogen purge preferred over clean dry air (CDA) for FOUPs holding wafers with exposed copper?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l3_q1', 0)">A) Nitrogen raises the humidity.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l3_q1', 1)">B) Nitrogen is cheaper.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l3_q1', 2)">C) Nitrogen removes oxygen as well as moisture, slowing copper oxidation and corrosion.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l3_q1', 3)">D) CDA adds particles.</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l3_q2">
            <div class="quiz-q-text">A FOUP of volume $V$ is purged at flow rate $Q$. In a well-mixed model, how does the contaminant concentration fall?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l3_q2', 0)">A) It does not change.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l3_q2', 1)">B) As $C_0 / t$</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l3_q2', 2)">C) Linearly to zero at $t = V/Q$</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l3_q2', 3)">D) Exponentially, as $C_0 e^{-Qt/V}$</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l3_q3">
            <div class="quiz-q-text">Why do particle filters alone not protect wafers from airborne molecular contamination?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l3_q3', 0)">A) Because AMC consists of individual molecules, which pass through particle filters.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l3_q3', 1)">B) Because AMC only appears at night.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l3_q3', 2)">C) Because particle filters remove all molecules.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l3_q3', 3)">D) Because AMC is too heavy to be airborne.</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Wafer Handling and Factory Automation Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer Handling and Factory Automation at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoauto93_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SOLID-STATE DEVICE PHYSICS & HARSH-ENVIRONMENT TRANSPORT -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate Lower-Division</div>
            <div class="level-title">Solid-State Device Physics & Harsh-Environment Transport</div>
            <div class="level-subtitle">Analyze high-temperature carrier transport, impact ionization, safe operating areas (SOA), electromechanical MEMS, and optical sensitivity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Wafer Center Finding and Notch Alignment Precision</h3>
                <p>Before processing, each wafer is centered and rotated to a reference orientation using its notch. A pre-aligner spins the wafer, measures the edge position, computes the center offset and the notch angle, and corrects both before handing the wafer on.</p>
                <p>Accurate centering matters because process chambers expect the wafer centered on the chuck. An offset of tens of microns can shift edge-exclusion zones, change edge etch rates or cause the wafer to sit off its electrostatic chuck seal.</p>
                <ul>
                    <li>Notch Orientation: Rotating the wafer so the notch sits at a known angle.</li><li>Center Offset: Computing the wafer center from edge-position measurements.</li><li>Chuck Placement: Placing the wafer centered on the process chuck.</li><li>Edge Uniformity: Keeping edge exclusion and edge etch consistent.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} r(\theta) \approx R + e\cos(\theta - \theta_0) \\ \Delta r_{\text{center}} = e \le 10\,\mu\text{m} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Optical Through-Beam and Laser Profilometry Sensors</h3>
                <p>Edge position is measured by optical through-beam sensors, where the wafer edge blocks part of a light beam, or by laser profilometry. As the wafer rotates, the sensor signal traces the edge radius versus angle.</p>
                <p>A centered wafer gives a constant radius except at the notch. An offset wafer gives a sinusoidal variation whose amplitude is the center offset and whose phase is its direction. Fitting that sinusoid gives the correction the robot applies.</p>
                <ul>
                    <li>Through-Beam Sensing: Measuring how much of a light beam the wafer edge blocks.</li><li>Edge Profile: Recording edge radius as a function of rotation angle.</li><li>Sinusoid Fit: Extracting offset amplitude and direction from the edge profile.</li><li>Notch Detection: Finding the notch as a sharp dip in the edge signal.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\min_{e,\,\theta_0,\,R} \sum_k \left[r_k - R - e\cos(\theta_k - \theta_0)\right]^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Position Repeatability (3σ &lt; 10 µm) in High-Speed Transfer</h3>
                <p>Repeatability is the spread of placement position over many transfers, usually quoted as $3\sigma$. Automotive and advanced-logic fabs often require placement repeatability below about $10\,\mu\text{m}$ at full robot speed.</p>
                <p>Repeatability degrades with wear, thermal drift of the robot arm and vibration. Periodic teach checks and placement-monitoring wafers keep the $3\sigma$ value within limits, and capability indices compare it with the process tolerance.</p>
                <ul>
                    <li>Three-Sigma Metric: Reporting placement repeatability as $3\sigma$ of position error.</li><li>Speed Dependence: Measuring repeatability at production speed, not just slowly.</li><li>Drift Sources: Tracking wear, thermal drift and vibration in the robot.</li><li>Capability Index: Comparing placement spread with the allowed tolerance using $C_{pk}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} C_{pk} = \frac{\min(\text{USL} - \mu,\ \mu - \text{LSL})}{3\sigma} \\ C_{pk} \ge 1.67 \ \ \text{(automotive)} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Wafer Handling and Factory Automation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wafer handling and factory automation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Aligner Rotation Speed (RPM)</span><span class="ctrl-val" id="autofabautomation_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autofabautomation_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autofabautomation_l4_c1_val').innerText = this.value + ' %'; updateLab_autofabautomation_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autofabautomation_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autofabautomation_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autofabautomation_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autofabautomation_4();">
                </div>
            </div>
            <div class="canvas-box">
                <div style="font-size: 0.85rem; font-weight: 700; color: #76b900; margin-bottom: 8px;">REAL-TIME SIMULATION TELEMETRY</div>
                <div style="flex:1; display:flex; align-items:center; justify-content:center; background:#000000; border-radius:8px; border:1px dashed #2a2a2a; padding:16px; text-align:center;">
                    <div style="font-size:0.92rem; color:#a3a3a3; max-width:440px;">
                        Interactive physics simulator running client-side transfer models, carrier drift-diffusion kinetics, and boundary potential solvers.
                    </div>
                </div>
                <div class="readout-grid">
            <div class="readout-item">
                <div class="ro-label">Notch Alignment Precision (µm)</div>
                <div class="ro-val" id="autofabautomation_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autofabautomation_l4_r2">Pass Grade 0</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l4_q1">
            <div class="quiz-q-text">A rotating pre-aligner measures an edge radius that varies like $R + e\cos(\theta - \theta_0)$. What does $e$ represent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l4_q1', 0)">A) The wafer thickness</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l4_q1', 1)">B) The center offset of the wafer</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l4_q1', 2)">C) The notch depth</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l4_q1', 3)">D) The wafer diameter</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l4_q2">
            <div class="quiz-q-text">Why does wafer center offset on a process chuck matter?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l4_q2', 0)">A) It only affects lithography overlay.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l4_q2', 1)">B) It changes the wafer's resistivity.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l4_q2', 2)">C) It shifts edge-exclusion zones and edge process uniformity, and can affect chuck sealing.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l4_q2', 3)">D) It has no effect if the notch is aligned.</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l4_q3">
            <div class="quiz-q-text">A robot shows placement error with mean $2\,\mu\text{m}$ and $\sigma = 2\,\mu\text{m}$ against limits of $\pm 10\,\mu\text{m}$. What is $C_{pk}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l4_q3', 0)">A) $2.00$</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l4_q3', 1)">B) $0.67$</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l4_q3', 2)">C) $1.00$</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l4_q3', 3)">D) $1.33$</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Wafer Handling and Factory Automation Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer Handling and Factory Automation at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoauto94_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: UNIT PROCESS INTEGRATION & ZERO-DEFECT MANUFACTURING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Undergraduate Upper-Division</div>
            <div class="level-title">Unit Process Integration & Zero-Defect Manufacturing</div>
            <div class="level-subtitle">Examine automotive FEOL/BEOL fabrication, deep trench isolation, high-energy well implants, thick copper metallization, and backside processing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Smart Fab Dispatching & Dynamic Scheduling (MES / RTD)</h3>
                <p>The manufacturing execution system (MES) tracks every lot and its route, and real-time dispatching (RTD) decides which lot each tool should run next. Dispatch rules weigh due dates, queue-time limits, setup changes and bottleneck utilization.</p>
                <p>Simple rules such as first-in-first-out are easy to apply but ignore critical constraints. Practical dispatchers use weighted scores and look ahead at downstream tools, so a lot is not started if it would then wait too long at the next step.</p>
                <ul>
                    <li>MES Lot Tracking: Recording every lot's route, status and history.</li><li>RTD Decisions: Choosing the next lot for each tool in real time.</li><li>Weighted Rules: Combining due date, priority, setup and queue-time risk in one score.</li><li>Look-Ahead: Checking downstream capacity before starting a lot.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{score}_i = \frac{w_1}{\text{slack}_i} + w_2\,\text{priority}_i \\ - w_3\,\text{setup}_i - w_4\,\text{Qrisk}_i \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Queue Time Limits (Q-Time) Between Critical Operations</h3>
                <p>Some process steps must follow each other within a fixed time, called a queue-time or Q-time limit. Examples are the time between a pre-clean and gate oxidation, or between copper CMP and the capping layer, when surfaces degrade quickly.</p>
                <p>Lots that exceed a Q-time must be reworked or scrapped, so the dispatcher treats Q-time as a hard constraint. Little's law, which links queue length to arrival rate and waiting time, helps estimate how much work-in-progress a Q-time loop can hold.</p>
                <ul>
                    <li>Critical Pairs: Identifying step pairs where surfaces degrade between operations.</li><li>Hard Constraint: Blocking lot starts that would violate the Q-time window.</li><li>Rework Cost: Counting the cost of lots that exceed their Q-time.</li><li>Little's Law: Sizing work-in-progress in a Q-time loop with $L = \lambda W$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} L = \lambda W \\ W_{\text{queue}} \le T_{Q,\max} \implies L_{\max} = \lambda\, T_{Q,\max} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Lot Prioritization for AEC-Q100 Qualification Batches</h3>
                <p>AEC-Q100 qualification lots must reach reliability testing quickly, because product launch dates depend on the qualification result. These lots run as hot lots with elevated dispatch priority.</p>
                <p>Too many hot lots hurt the rest of the fab, since every priority move delays normal lots and lowers tool efficiency. Fabs cap the share of hot lots and measure their cycle-time gain against the cycle-time loss imposed on everything else.</p>
                <ul>
                    <li>Hot-Lot Priority: Raising dispatch priority for qualification lots.</li><li>Launch Dependence: Linking qualification cycle time to product launch dates.</li><li>Hot-Lot Cap: Limiting the fraction of hot lots to protect overall flow.</li><li>Cycle-Time Trade-off: Measuring the delay imposed on normal lots.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{CT}_{\text{hot}} \approx \frac{\text{CT}_{\text{normal}}}{X},\quad X \approx 1.5\text{–}3 \\ \text{hot-lot share} \le 5\% \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Wafer Handling and Factory Automation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wafer handling and factory automation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fab Utilization (%)</span><span class="ctrl-val" id="autofabautomation_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autofabautomation_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autofabautomation_l5_c1_val').innerText = this.value + ' %'; updateLab_autofabautomation_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autofabautomation_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autofabautomation_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autofabautomation_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autofabautomation_5();">
                </div>
            </div>
            <div class="canvas-box">
                <div style="font-size: 0.85rem; font-weight: 700; color: #76b900; margin-bottom: 8px;">REAL-TIME SIMULATION TELEMETRY</div>
                <div style="flex:1; display:flex; align-items:center; justify-content:center; background:#000000; border-radius:8px; border:1px dashed #2a2a2a; padding:16px; text-align:center;">
                    <div style="font-size:0.92rem; color:#a3a3a3; max-width:440px;">
                        Interactive physics simulator running client-side transfer models, carrier drift-diffusion kinetics, and boundary potential solvers.
                    </div>
                </div>
                <div class="readout-grid">
            <div class="readout-item">
                <div class="ro-label">Q-Time Violation Rate (%)</div>
                <div class="ro-val" id="autofabautomation_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autofabautomation_l5_r2">Pass Grade 0</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l5_q1">
            <div class="quiz-q-text">What is a queue-time (Q-time) limit?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l5_q1', 0)">A) A maximum allowed waiting time between two process steps whose surfaces degrade if left too long.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l5_q1', 1)">B) The time a robot takes to swap wafers.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l5_q1', 2)">C) The total cycle time of a lot.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l5_q1', 3)">D) The maximum time a tool can run without maintenance.</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l5_q2">
            <div class="quiz-q-text">A Q-time loop receives $\lambda = 6$ lots per hour and allows a maximum wait of $T_{Q,\max} = 4$ hours. By Little's law, about how many lots can wait in the loop at once?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l5_q2', 0)">A) $10$</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l5_q2', 1)">B) $24$</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l5_q2', 2)">C) $240$</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l5_q2', 3)">D) $1.5$</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l5_q3">
            <div class="quiz-q-text">Why do fabs cap the share of hot lots, even for important AEC-Q100 qualification work?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l5_q3', 0)">A) Because hot lots skip inspection.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l5_q3', 1)">B) Because hot lots have lower yield.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l5_q3', 2)">C) Because each priority move delays normal lots and reduces tool efficiency, so too many hot lots slow the whole fab.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l5_q3', 3)">D) Because AEC-Q100 forbids priority lots.</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Wafer Handling and Factory Automation Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer Handling and Factory Automation at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoauto95_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: AEC-Q100, IATF 16949, ASIL D & STOCHASTIC RELIABILITY -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Graduate / Master's</div>
            <div class="level-title">AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability</div>
            <div class="level-subtitle">Investigate Arrhenius thermal acceleration, electromigration, BTI, gate oxide breakdown, part-average testing (PAT), and zero-DPPM methodology.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>AEC-Q100 Full Wafer Traceability: Laser Scribe & RFID Pod Tracking</h3>
                <p>AEC-Q100 and IATF 16949 require that each automotive part can be traced back to its manufacturing history. At wafer level, a laser-scribed ID on each wafer and an RFID tag on each FOUP connect every physical wafer to its MES record.</p>
                <p>Each tool reads the wafer ID or carrier ID before processing, so the MES knows which tool, chamber and recipe handled each wafer. Mismatches between the expected and actual ID stop the tool before a wrong recipe runs.</p>
                <ul>
                    <li>Laser Scribe ID: Marking each wafer with a readable identifier near the edge.</li><li>RFID Carriers: Identifying each FOUP automatically at load ports and stockers.</li><li>ID Verification: Stopping processing if the wafer or carrier ID does not match the MES.</li><li>Process History: Recording tool, chamber and recipe for every wafer step.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{Wafer record} = \{\text{ID},\ (\text{step}_k,\ \text{tool}_k, \\ \text{chamber}_k,\ \text{recipe}_k,\ t_k)\}_{k=1}^{N} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Die-Level Traceability from Ingot to Finished Vehicle ECU</h3>
                <p>Die-level traceability goes further: each die's wafer ID and x-y position are stored, and after dicing the die keeps that identity through assembly, test and module build. Many automotive parts carry an electronic chip ID that can be read in the field.</p>
                <p>When a vehicle ECU fails, engineers can trace the failing die back to its wafer, lot and process history. That allows a narrow, targeted containment of suspect material instead of recalling every part built in the same period.</p>
                <ul>
                    <li>Die Coordinates: Storing wafer ID and die position for every die.</li><li>Electronic Chip ID: Reading die identity from fuses or one-time memory after assembly.</li><li>Field Return Analysis: Linking a failed ECU back to wafer and lot history.</li><li>Targeted Containment: Limiting recalls to material sharing the suspect history.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{ECU serial} \to \text{package ID} \\ \to (\text{wafer ID},\ x,\ y) \to \text{lot} \to \text{tool history} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Part Average Testing Linked to Fab Tool Execution History</h3>
                <p>Part average testing (PAT) removes dies whose test results are statistical outliers, even if they pass the specification limits. Outliers are more likely to fail early, so removing them lowers field failure rates.</p>
                <p>Linking PAT results to tool history makes PAT more powerful. If outliers cluster on wafers processed by one chamber, engineers can find and fix the cause, and dynamic PAT limits can be tightened for lots from that chamber until it is cleared.</p>
                <ul>
                    <li>Statistical Outliers: Removing passing dies far from the population distribution.</li><li>Robust Limits: Setting PAT limits from the median and robust spread.</li><li>Tool Correlation: Checking whether outliers cluster by tool or chamber.</li><li>Dynamic PAT: Computing limits per lot or per wafer instead of fixed values.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{PAT limits} = \tilde{x} \pm 6\,\hat{\sigma}_{\text{robust}} \\ \hat{\sigma}_{\text{robust}} = \frac{Q_3 - Q_1}{1.35} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Wafer Handling and Factory Automation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wafer handling and factory automation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Traceability Database Queries/s</span><span class="ctrl-val" id="autofabautomation_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autofabautomation_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autofabautomation_l6_c1_val').innerText = this.value + ' %'; updateLab_autofabautomation_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autofabautomation_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autofabautomation_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autofabautomation_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autofabautomation_6();">
                </div>
            </div>
            <div class="canvas-box">
                <div style="font-size: 0.85rem; font-weight: 700; color: #76b900; margin-bottom: 8px;">REAL-TIME SIMULATION TELEMETRY</div>
                <div style="flex:1; display:flex; align-items:center; justify-content:center; background:#000000; border-radius:8px; border:1px dashed #2a2a2a; padding:16px; text-align:center;">
                    <div style="font-size:0.92rem; color:#a3a3a3; max-width:440px;">
                        Interactive physics simulator running client-side transfer models, carrier drift-diffusion kinetics, and boundary potential solvers.
                    </div>
                </div>
                <div class="readout-grid">
            <div class="readout-item">
                <div class="ro-label">Die Provenance Audit Score (%)</div>
                <div class="ro-val" id="autofabautomation_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autofabautomation_l6_r2">Pass Grade 0</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l6_q1">
            <div class="quiz-q-text">What links a physical wafer to its MES process history in an automotive fab?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l6_q1', 0)">A) The FOUP's weight.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l6_q1', 1)">B) The operator's notes.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l6_q1', 2)">C) The wafer's color.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l6_q1', 3)">D) A laser-scribed wafer ID and RFID-tagged carriers read by each tool before processing.</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l6_q2">
            <div class="quiz-q-text">What is the main benefit of die-level traceability when a vehicle ECU fails in the field?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l6_q2', 0)">A) It traces the failing die to its wafer, lot and tool history, allowing targeted containment instead of a broad recall.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l6_q2', 1)">B) It removes the need for testing.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l6_q2', 2)">C) It doubles the die yield.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l6_q2', 3)">D) It lets engineers repair the die in place.</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l6_q3">
            <div class="quiz-q-text">PAT limits are set at the median $\pm 6\hat{\sigma}_{\text{robust}}$. Why use a robust estimate of spread instead of the ordinary standard deviation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l6_q3', 0)">A) Because the ordinary standard deviation is always zero.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l6_q3', 1)">B) Because outliers inflate the ordinary standard deviation, which would widen the limits and let outliers pass.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l6_q3', 2)">C) Because robust estimates are required for E84.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l6_q3', 3)">D) Because it makes the limits wider.</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Wafer Handling and Factory Automation AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer Handling and Factory Automation at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoauto96_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS VEHICLES, MEGAWATT POWERTRAINS & FELLOW HONORS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • PhD & Distinguished Fellow</div>
            <div class="level-title">Autonomous Vehicles, Megawatt Powertrains & Fellow Honors</div>
            <div class="level-subtitle">Evaluate next-generation centralized zonal architectures, sub-ppb failure rates, 800V/1200V wide-bandgap powertrains, and Fellow honors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Lights-Out Autonomous Fab Operations with Digital Twin Simulation</h3>
                <p>A lights-out fab runs most operations without people on the floor. Transport, loading, recipe selection and many maintenance checks are automated, and engineers supervise remotely. This reduces contamination from people and variation from manual handling.</p>
                <p>A digital twin, a simulation of the fab's tools, transport and work-in-progress, lets planners test dispatch rules, layout changes or new products before using them on the real fab. It is calibrated against real fab data so its predictions stay accurate.</p>
                <ul>
                    <li>Lights-Out Operation: Running transport, loading and routine checks without floor staff.</li><li>Remote Supervision: Monitoring and intervening from a control center.</li><li>Digital Twin: Simulating tools, transport and work-in-progress.</li><li>Calibration: Matching simulated cycle time and throughput to measured data.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Twin error} = \frac{|\text{CT}_{\text{sim}} - \text{CT}_{\text{fab}}|}{\text{CT}_{\text{fab}}} \le 5\%$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Predictive AMHS Traffic Optimization Using Reinforcement Learning</h3>
                <p>AMHS traffic can jam when many vehicles compete for the same rails, intersections and load ports. Reinforcement learning can learn routing and dispatch policies that reduce congestion by trying actions in the digital twin and rewarding shorter delivery times.</p>
                <p>Learned policies must be tested carefully before use. They are trained and checked in simulation, compared with existing rules, and deployed with fallbacks so that a policy that behaves badly on real traffic can be switched off immediately.</p>
                <ul>
                    <li>Congestion Sources: Identifying rail segments and intersections where vehicles queue.</li><li>Reward Design: Rewarding short delivery times and low tail latency.</li><li>Simulation Training: Training policies in the digital twin before real use.</li><li>Safe Deployment: Keeping rule-based fallbacks for immediate rollback.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} Q(s,a) \leftarrow Q(s,a) \\ + \alpha\left[r + \gamma \max_{a'} Q(s',a') - Q(s,a)\right] \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Fab Automation Distinguished Fellow Honors</h3>
                <p>The Fellow capstone pulls the course together. A candidate designs an automation plan for an automotive line that meets delivery-time targets, contamination limits, Q-time constraints and full traceability, and defends it with data from simulation and measurement.</p>
                <p>The plan is judged against measurable targets: tool utilization, cycle time, Q-time violation rate, traceability completeness and handling-damage rate. Meeting all of them together, not just one, is what qualifies a fab for automotive volume production.</p>
                <ul>
                    <li>Integrated Design: Combining transport, purge, dispatching and traceability in one plan.</li><li>Measurable Targets: Setting numeric goals for cycle time, utilization and violations.</li><li>Evidence-Based Review: Supporting the plan with simulation and fab measurements.</li><li>Automotive Readiness: Meeting all targets at once for volume production.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{Ready} \iff \text{Q-time violations} < 0.1\% \\ \text{traceability} = 100\%,\quad \text{damage} < 10^{-6} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Wafer Handling and Factory Automation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wafer handling and factory automation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RL Automation Agent Count</span><span class="ctrl-val" id="autofabautomation_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autofabautomation_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autofabautomation_l7_c1_val').innerText = this.value + ' %'; updateLab_autofabautomation_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autofabautomation_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autofabautomation_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autofabautomation_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autofabautomation_7();">
                </div>
            </div>
            <div class="canvas-box">
                <div style="font-size: 0.85rem; font-weight: 700; color: #76b900; margin-bottom: 8px;">REAL-TIME SIMULATION TELEMETRY</div>
                <div style="flex:1; display:flex; align-items:center; justify-content:center; background:#000000; border-radius:8px; border:1px dashed #2a2a2a; padding:16px; text-align:center;">
                    <div style="font-size:0.92rem; color:#a3a3a3; max-width:440px;">
                        Interactive physics simulator running client-side transfer models, carrier drift-diffusion kinetics, and boundary potential solvers.
                    </div>
                </div>
                <div class="readout-grid">
            <div class="readout-item">
                <div class="ro-label">Factory Overall Effectiveness (%)</div>
                <div class="ro-val" id="autofabautomation_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autofabautomation_l7_r2">Pass Grade 0</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l7_q1">
            <div class="quiz-q-text">What is the main purpose of a fab digital twin?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l7_q1', 0)">A) To clean FOUPs.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l7_q1', 1)">B) To replace process tools.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l7_q1', 2)">C) To simulate tools, transport and work-in-progress so changes can be tested before applying them to the real fab.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l7_q1', 3)">D) To store wafer IDs.</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l7_q2">
            <div class="quiz-q-text">In the Q-learning update $Q(s,a) \leftarrow Q(s,a) + \alpha[r + \gamma \max_{a'} Q(s',a') - Q(s,a)]$, what does $\gamma$ control?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l7_q2', 0)">A) The number of vehicles</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l7_q2', 1)">B) The rail speed</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l7_q2', 2)">C) The learning rate</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l7_q2', 3)">D) How much future rewards count compared with immediate rewards</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autofabautomation_l7_q3">
            <div class="quiz-q-text">Why should a reinforcement-learning traffic policy be deployed with a rule-based fallback?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l7_q3', 0)">A) Because a learned policy may behave badly on real traffic that differs from simulation, and the fab needs an immediate rollback.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l7_q3', 1)">B) Because E84 requires two policies.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l7_q3', 2)">C) Because fallbacks increase throughput.</button>                <button class="quiz-option" onclick="checkQuiz('autofabautomation_l7_q3', 3)">D) Because rule-based dispatching is always better.</button>
            </div>
            <div class="quiz-explanation" id="exp-autofabautomation_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Wafer Handling and Factory Automation Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer Handling and Factory Automation at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoauto97_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive Fab Automation</div>
        <div class="medal-desc">
            Highest academic honor conferred by Chip Foundry Services for demonstrated mastery across all 7 curriculum tiers, interactive simulation laboratories, and verified examination standards.
        </div>
        <button class="cert-btn" style="background:#f59e0b; color:#000; font-weight:800;" onclick="generateCert(7)">Claim Fellowship Honors 📜</button>
    </div>
</div>
<!-- Certificate Modal -->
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
      <div id="certSubtitle" style="font-size: 1.05rem; color: #1a1a1a; font-weight: 600; margin-bottom: 8px;">Academic Credential</div>
      <p style="color: #4a4a40; font-size: 0.95rem; line-height: 1.6; max-width: 520px; margin: 0 auto 22px;" id="certDesc">For demonstrated proficiency in the curriculum modules, laboratory simulations, and assessment evaluations.</p>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-AUTO-952-L1-00000000-VERIFIED</div>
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
</div></main>

<!-- Footer -->
<footer class="footer">
    <div style="max-width: 1240px; margin: 0 auto 30px; display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 24px;">
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">Transistor Pillars</h4>
            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.83rem;">
                <a href="/pointcontact.php">Point Contact</a>
                <a href="/junction.php">Junction</a>
                <a href="/bipolar.php">Bipolar</a>
                <a href="/fet.php">FET</a>
                <a href="/planarprocess.php">Planar Process</a>
                <a href="/finfet.php">FinFET</a>
                <a href="/gaa.php">GAA</a>
                <a href="/cfet.php">CFET</a>
                <a href="/gateengineering.php">Gate Engineering</a>
            </div>
        </div>
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">PPA+C Optimization</h4>
            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.83rem;">
                <a href="/latencyengineering.php">Latency Engineering</a>
                <a href="/powerengineering.php">Power Engineering</a>
                <a href="/performanceengineering.php">Performance Engineering</a>
                <a href="/areareduction.php">Area Reduction</a>
                <a href="/costengineering.php">Cost Engineering</a>
                <a href="/timetomarket.php">Time to Market Strategy</a>
            </div>
        </div>
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">AI &amp; Data Systems</h4>
            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.83rem;">
                <a href="/computing.php">Computing</a>
                <a href="/datascience.php">Data Science</a>
                <a href="/statistics.php">Statistics</a>
                <a href="/materialscience.php">Material Science &amp; Eng Univ</a>
                <a href="/promptengineering.php">Prompt Engineering</a>
                <a href="/featureengineering.php">Feature Engineering &amp; Reduction</a>
                <a href="/pca.php">PCA</a>
                <a href="/contextengineering.php">Context Engineering</a>
                <a href="/memoryengineering.php">Memory Engineering</a>
                <a href="/graphengineering.php">Graph Engineering</a>
            </div>
        </div>
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">Foundry &amp; Agentic AI</h4>
            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.83rem;">
                <a href="/skillsengineering.php">Skills Engineering</a>
                <a href="/harnessengineering.php">Harness Engineering</a>
                <a href="/tagengineering.php">Tag Engineering</a>
                <a href="/loopengineering.php">Loop Engineering</a>
                <a href="/automation.php">Automation</a>
                <a href="/pythonagentfoundry.php">Python Agent Foundry</a>
                <a href="/waferfoundry.php">Wafer Foundry</a>
            </div>
        </div>
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">Systems &amp; Languages</h4>
            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.83rem;">
                <a href="/linuxprogramming.php">Linux Programming</a>
                <a href="/cprogramming.php">C Programming</a>
                <a href="/cppprogramming.php">C++ Programming</a>
                <a href="/pythonprogramming.php">Python Programming</a>
                <a href="/chipdesign.php">Chip Design</a>
                <a href="/wafermanufacturing.php">Wafer Manufacturing</a>
                <a href="/sandstosilicon.php">From Sands to Silicon</a>
            </div>
        </div>
    </div>
    <p style="text-align: center; color: #8a8a8a; font-size: 0.8rem; margin-top: 20px;">&copy; 2026 ChipFoundryServices.com &bull; The Global Benchmark in Transistor Science, VLSI Systems &amp; Autonomous EDA Intelligence.</p>
</footer>

<script>
function renderMath() {
    if (typeof renderMathInElement === 'function') {
        renderMathInElement(document.body, {
            delimiters: [
                {left: '$$', right: '$$', display: true},
                {left: '$', right: '$', display: false}
            ],
            throwOnError: false
        });
    }
    if (typeof katex === 'object' && typeof katex.render === 'function') {
        document.querySelectorAll('.formula-box').forEach(function(el) {
            if (!el.querySelector('.katex')) {
                var raw = el.innerText.trim();
                if (raw.startsWith('$$') && raw.endsWith('$$')) {
                    raw = raw.slice(2, -2).trim();
                } else if (raw.startsWith('$') && raw.endsWith('$')) {
                    raw = raw.slice(1, -1).trim();
                }
                if (raw) {
                    try {
                        katex.render(raw, el, { displayMode: true, throwOnError: false });
                    } catch(e) {
                        console.warn("KaTeX render fallback error:", e);
                    }
                }
            }
        });
    }
}

// Level Switcher
function switchLevel(lvl) {
    document.querySelectorAll('.level-container').forEach(function(el) { el.classList.remove('active'); });
    document.querySelectorAll('.level-btn').forEach(function(el) { el.classList.remove('active'); });
    var target = document.getElementById('level-' + lvl);
    if (target) target.classList.add('active');
    var btns = document.querySelectorAll('.level-btn');
    if (btns[lvl - 1]) btns[lvl - 1].classList.add('active');
    window.location.hash = 'level-' + lvl;
    window.scrollTo({ top: target.offsetTop - 120, behavior: 'smooth' });
    renderMath();
}

// Assessment Quiz Answers
var quizAnswers = {
    "autofabautomation_l1_q1": {
        "correct": 0,
        "exp": "E84 specifies the signal sequence that lets an OHT vehicle and a load port agree that a FOUP transfer can start and has finished. E87 handles carrier management and E90 handles wafer tracking inside the tool."
    },
    "autofabautomation_l1_q2": {
        "correct": 1,
        "exp": "The FOUP is a sealed mini-environment. Wafers are exposed only inside the tool front end, which is kept at very high cleanliness, so the surrounding cleanroom can run at a less strict class."
    },
    "autofabautomation_l1_q3": {
        "correct": 2,
        "exp": "Tool idle time comes from the slow deliveries. A good mean can hide a long tail that starves bottleneck tools, so the tail is controlled separately."
    },
    "autofabautomation_l2_q1": {
        "correct": 3,
        "exp": "Cluster tools transfer wafers between chambers through a vacuum transfer module. Keeping the wafer in vacuum avoids oxidation and contamination between steps, so a vacuum-rated robot is required."
    },
    "autofabautomation_l2_q2": {
        "correct": 0,
        "exp": "With friction alone, slipping starts when $m a > \\mu_s m g$, so $a_{\\max} = \\mu_s g = 0.3\\,g$. Motion profiles are set below this with margin."
    },
    "autofabautomation_l2_q3": {
        "correct": 1,
        "exp": "Instrumented wafers record the real acceleration profile. Rising peaks indicate mechanical wear or bad tuning, which can be fixed before product wafers are scratched or broken."
    },
    "autofabautomation_l3_q1": {
        "correct": 2,
        "exp": "Both gases remove moisture, but only nitrogen also displaces oxygen. Exposed copper oxidizes and corrodes in the presence of oxygen and moisture, so nitrogen gives better protection."
    },
    "autofabautomation_l3_q2": {
        "correct": 3,
        "exp": "In a well-mixed volume, the removal rate is proportional to concentration, giving exponential decay with time constant $V/Q$. About three time constants reduce contamination by a factor of $20$."
    },
    "autofabautomation_l3_q3": {
        "correct": 0,
        "exp": "AMC is molecular: acids, bases, organics and dopants. Particle filters stop solid particles, so fabs add chemical adsorbent filters and keep sensitive wafers in purged FOUPs."
    },
    "autofabautomation_l4_q1": {
        "correct": 1,
        "exp": "An off-center wafer traces a sinusoidal edge radius as it spins. The amplitude $e$ is the distance between wafer center and rotation center, and $\\theta_0$ gives the direction of the offset."
    },
    "autofabautomation_l4_q2": {
        "correct": 2,
        "exp": "Chambers are designed for a centered wafer. Offsets move the edge region relative to focus rings, gas flow and chuck seals, changing edge etch or deposition and edge yield."
    },
    "autofabautomation_l4_q3": {
        "correct": 3,
        "exp": "$C_{pk} = \\frac{\\min(10 - 2,\\ 2 + 10)}{3 \\cdot 2} = \\frac{8}{6} \\approx 1.33$. This is below the common automotive target of $1.67$, so the robot needs re-teaching or maintenance."
    },
    "autofabautomation_l5_q1": {
        "correct": 0,
        "exp": "Q-time limits protect sensitive surfaces, for example between pre-clean and oxidation or after copper CMP. Lots that exceed the limit need rework or are scrapped."
    },
    "autofabautomation_l5_q2": {
        "correct": 1,
        "exp": "Little's law gives $L = \\lambda W = 6 \\times 4 = 24$ lots. If more work-in-progress builds up, some lots will exceed the Q-time."
    },
    "autofabautomation_l5_q3": {
        "correct": 2,
        "exp": "Hot lots gain cycle time at the expense of everything else. Above a few percent of work-in-progress, the losses to normal lots and tool efficiency outweigh the gains."
    },
    "autofabautomation_l6_q1": {
        "correct": 3,
        "exp": "Tools read the wafer or carrier ID and confirm it against the MES before running. The MES then records which tool, chamber and recipe processed each wafer."
    },
    "autofabautomation_l6_q2": {
        "correct": 0,
        "exp": "Knowing the exact wafer and position of the failed die lets engineers find other dies with the same history. Containment can then be limited to that material."
    },
    "autofabautomation_l6_q3": {
        "correct": 1,
        "exp": "The outliers PAT is trying to catch also inflate the ordinary $\\sigma$. Estimates based on the median and interquartile range are not distorted by a few extreme values."
    },
    "autofabautomation_l7_q1": {
        "correct": 2,
        "exp": "A calibrated digital twin predicts how dispatch rules, layouts or product mixes affect cycle time and throughput. Changes can be evaluated without risking real production."
    },
    "autofabautomation_l7_q2": {
        "correct": 3,
        "exp": "$\\gamma$ is the discount factor. Values near $1$ make the policy care about long-term delivery performance, while small values focus on immediate rewards. The learning rate is $\\alpha$."
    },
    "autofabautomation_l7_q3": {
        "correct": 0,
        "exp": "Simulation never matches the real fab exactly. Keeping a proven rule-based policy ready limits the damage if the learned policy causes congestion."
    }
};

function checkQuiz(qid, optIdx) {
    var a = quizAnswers[qid];
    if (!a) return;
    var container = document.getElementById('q-' + qid);
    if (!container) return;
    var btns = container.querySelectorAll('.quiz-option');
    btns.forEach(function(b, idx) {
        b.classList.remove('correct', 'incorrect');
        if (idx === a.correct) b.classList.add('correct');
        else if (idx === optIdx) b.classList.add('incorrect');
    });
    var exp = document.getElementById('exp-' + qid);
    if (exp) {
        exp.innerText = a.exp;
        exp.style.display = 'block';
        if (typeof renderMath === 'function') renderMath();
    }

}

// Certificate Data
var certData = {
    "1": {
        "title": "Automotive Wafer Handling and Factory Automation Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer Handling and Factory Automation at Level 1."
    },
    "2": {
        "title": "Automotive Wafer Handling and Factory Automation Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer Handling and Factory Automation at Level 2."
    },
    "3": {
        "title": "Automotive Wafer Handling and Factory Automation Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer Handling and Factory Automation at Level 3."
    },
    "4": {
        "title": "Automotive Wafer Handling and Factory Automation Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer Handling and Factory Automation at Level 4."
    },
    "5": {
        "title": "Automotive Wafer Handling and Factory Automation Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer Handling and Factory Automation at Level 5."
    },
    "6": {
        "title": "Automotive Wafer Handling and Factory Automation AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer Handling and Factory Automation at Level 6."
    },
    "7": {
        "title": "Automotive Wafer Handling and Factory Automation Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer Handling and Factory Automation at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautoauto9' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-AUTO-952-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autofabautomation_1() {

                    var c1 = parseFloat(document.getElementById('autofabautomation_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autofabautomation_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autofabautomation_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autofabautomation_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autofabautomation_2() {

                    var c1 = parseFloat(document.getElementById('autofabautomation_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autofabautomation_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autofabautomation_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autofabautomation_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autofabautomation_3() {

                    var c1 = parseFloat(document.getElementById('autofabautomation_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autofabautomation_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autofabautomation_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autofabautomation_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autofabautomation_4() {

                    var c1 = parseFloat(document.getElementById('autofabautomation_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autofabautomation_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autofabautomation_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autofabautomation_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autofabautomation_5() {

                    var c1 = parseFloat(document.getElementById('autofabautomation_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autofabautomation_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autofabautomation_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autofabautomation_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autofabautomation_6() {

                    var c1 = parseFloat(document.getElementById('autofabautomation_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autofabautomation_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autofabautomation_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autofabautomation_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autofabautomation_7() {

                    var c1 = parseFloat(document.getElementById('autofabautomation_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autofabautomation_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autofabautomation_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autofabautomation_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}

// Initial setup on load
document.addEventListener('DOMContentLoaded', function() {
    renderMath();
    var mathRetries = 0;
    var mathInterval = setInterval(function() {
        mathRetries++;
        if (typeof katex !== 'undefined' || mathRetries > 10) {
            renderMath();
            if (typeof katex !== 'undefined' || mathRetries > 10) {
                clearInterval(mathInterval);
            }
        }
    }, 150);
    updateLab_autofabautomation_1();
    updateLab_autofabautomation_2();
    updateLab_autofabautomation_3();
    updateLab_autofabautomation_4();
    updateLab_autofabautomation_5();
    updateLab_autofabautomation_6();
    updateLab_autofabautomation_7();
    
    var hash = window.location.hash;
    if (hash && hash.startsWith('#level-')) {
        var lvl = parseInt(hash.replace('#level-', ''), 10);
        if (lvl >= 1 && lvl <= 7) {
            switchLevel(lvl);
        }
    }
});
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
<script id="cfs-formula-fit">
(function () {
  // Shrink a display formula just enough to fit its card (never below 62%), instead of clipping/scrolling.
  function fit() {
    document.querySelectorAll('.formula-box').forEach(function (el) {
      if (!el.offsetParent) return;
      el.style.fontSize = '';
      var base = parseFloat(getComputedStyle(el).fontSize), min = base * 0.62;
      for (var i = 0; i < 10 && el.scrollWidth > el.clientWidth + 1; i++) {
        var cur = parseFloat(getComputedStyle(el).fontSize);
        var s = Math.max(cur * 0.98 * (el.clientWidth - 32) / (el.scrollWidth - 32), min);
        el.style.fontSize = s + 'px';
        if (s <= min) break;
      }
    });
  }
  var orig = window.renderMath;
  if (typeof orig === 'function') {
    window.renderMath = function () { orig.apply(this, arguments); requestAnimationFrame(fit); setTimeout(fit, 400); };
  }
  window.addEventListener('load', function () { setTimeout(fit, 300); });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { fit(); setTimeout(fit, 500); });
  window.addEventListener('resize', fit);
})();
</script>
</body>
</html>
