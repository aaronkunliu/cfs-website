<?php
// CFS Wafer Foundry
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Wafer Foundry | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Wafer Foundry: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The master engineering of semiconductor wafer fabrication: single-crystal silicon ingots, sub-nanometer EUV photolithography, atomic layer deposition (ALD), reactive ion etching (RIE), chemical-mechanical planarization (CMP), contamination control, and giga-fab yield optimization.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/waferfoundry.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Wafer Foundry | CFS Masterclasses">
    <meta property="og:description" content="The master engineering of semiconductor wafer fabrication: single-crystal silicon ingots, sub-nanometer EUV photolithography, atomic layer deposition (ALD), reactive ion etching (RIE), chemical-mechanical planarization (CMP), contamination control, and giga-fab yield optimization.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/waferfoundry.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php" style="color: #76b900; font-weight: 700;">Wafer Foundry <span class="univ-badge">Active</span></a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Czochralski Ingot Growth & EUV Photolithography to High-Aspect Etch, CMP & 3D Hybrid Bonding
    </div>
    <h1>Wafer Foundry</h1>
    <p>The master engineering of semiconductor wafer fabrication: single-crystal silicon ingots, sub-nanometer EUV photolithography, atomic layer deposition (ALD), reactive ion etching (RIE), chemical-mechanical planarization (CMP), contamination control, and giga-fab yield optimization.</p>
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

<!-- LEVEL 1: FROM BEACH SAND TO MIRROR WAFERS -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">From Beach Sand to Mirror Wafers</div>
            <div class="level-subtitle">Discover how quartz sand is melted into giant shiny crystals and sliced into microchip canvases.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Silicon: The Secret Ingredient of Microchips</h3>
                <p>Did you know that computers are made from common beach sand? Sand is made of silicon dioxide ($SiO_2$). By heating it in huge electric furnaces, scientists remove the oxygen and extract pure silicon metal.</p>
                <p>Silicon is a 'semiconductor'—it is special because it can act like an electrical pipe that opens or shuts. This lets billions of tiny switches (transistors) turn ON and OFF billions of times every second!</p>
                <ul>
                    <li><strong>Silicon (Si):</strong> Element 14 on the periodic table, the backbone of all microelectronics.</li><li><strong>Semiconductor:</strong> A material whose ability to conduct electricity can be precisely controlled.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Quartz Sand } (SiO_2) + 2C \xrightarrow{1900^\circ C} \text{Silicon } (Si) + 2CO \uparrow$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Growing Giant Silicon Crystals</h3>
                <p>To make microchips, atoms must line up in a perfectly neat grid without a single misplaced atom. We melt purified silicon at 1,425°C in a quartz crucible and dip a small 'seed crystal' into the molten pool.</p>
                <p>As we slowly pull and spin the seed crystal upward (the Czochralski process), a massive single-crystal cylinder called an 'ingot' or 'boule' grows—weighing up to 100 kilograms!</p>
                <ul>
                    <li><strong>Czochralski Method:</strong> Technique of pulling single-crystal silicon from a molten melt pool.</li><li><strong>Silicon Ingot:</strong> A giant, pure cylindrical crystal of silicon.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Ingot Growth Velocity } v = \frac{k_L \nabla T_L - k_S \nabla T_S}{L \rho}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Slicing and Polishing into Shiny Wafers</h3>
                <p>Once the ingot cools, a diamond wire saw spinning at high speed slices it into ultra-thin circular disks called wafers, each less than 1 millimeter thick (about as thin as a playing card!).</p>
                <p>These disks are polished with microscopic chemical slurries until their surfaces are smoother than the calmest lake on Earth—flat down to atomic layers so lasers can focus on them.</p>
                <ul>
                    <li><strong>Silicon Wafer:</strong> Thin, circular polished slice of single-crystal silicon.</li><li><strong>Mirror Polish:</strong> Surface roughness controlled to less than 0.1 nanometers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wafer Thickness } t \approx 775\,\mu\text{m} \quad (\text{Standard 300 mm Format})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Czochralski Ingot Growth Rate Simulator</div>
            <div class="lab-subtitle">Adjust crucible melt temperature and seed pull rate to maintain target ingot diameter and defect-free crystal structure.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Crucible Melt Temperature (°C)</span><span class="ctrl-val" id="wfr_melt_temp_l1_val">1425</span></div>
                    <input type="range" class="ctrl-slider" id="wfr_melt_temp_l1" min="1420" max="1450" step="1" value="1425" oninput="document.getElementById('wfr_melt_temp_l1_val').innerText = this.value + ''; updateLab_waferfoundry_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Seed Pull Rate (mm/min)</span><span class="ctrl-val" id="wfr_pull_rate_l1_val">1.2</span></div>
                    <input type="range" class="ctrl-slider" id="wfr_pull_rate_l1" min="0.5" max="2.5" step="0.1" value="1.2" oninput="document.getElementById('wfr_pull_rate_l1_val').innerText = this.value + ''; updateLab_waferfoundry_1();">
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
                <div class="ro-label">Calculated Ingot Diameter</div>
                <div class="ro-val" id="wfr_ingot_diam_l1">300.2 mm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Crystal Lattice Quality</div>
                <div class="ro-val" id="wfr_crystal_qual_l1">Dislocation-Free Single Crystal</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l1_q1">
            <div class="quiz-q-text">What is the primary chemical raw material used to produce metallurgical silicon?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l1_q1', 0)">A) Quartz silica sand (SiO2)</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l1_q1', 1)">B) Pure elemental graphite (C)</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l1_q1', 2)">C) Silicon tetrachloride gas (SiCl4)</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l1_q1', 3)">D) Liquid trichlorosilane (SiHCl3)</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l1_q2">
            <div class="quiz-q-text">What is the Czochralski process used for in semiconductor manufacturing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l1_q2', 0)">A) Pulling a massive single-crystal silicon ingot from a molten bath of silicon</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l1_q2', 1)">B) Packaging computer chips in black epoxy plastic</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l1_q2', 2)">C) Designing computer circuit boards in CAD software</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l1_q2', 3)">D) Soldering wires onto circuit boards</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l1_q3">
            <div class="quiz-q-text">Why must wafer surfaces be polished to atomic-scale flatness?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l1_q3', 0)">A) So photolithography lasers can focus nanometer-scale circuit patterns evenly across the entire surface</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l1_q3', 1)">B) To make the microchips look attractive in store windows</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l1_q3', 2)">C) To make the chips lighter in weight for smartphones</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l1_q3', 3)">D) To allow electricity to slide faster across the top</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Silicon Crystal Apprentice</h4>
            <p>Demonstrates foundational comprehension of silicon chemistry, Czochralski ingot pulling, and wafer slicing.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfswfr1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: WAFER GEOMETRY, EDGE BEVELING, AND NOTCH STANDARDS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Wafer Geometry, Edge Beveling, and Notch Standards</div>
            <div class="level-subtitle">Explore standard wafer diameters (200mm vs 300mm), wafer beveling, orientation flats, and notch alignment.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Evolution of Wafer Sizes (100mm to 300mm)</h3>
                <p>In the 1970s, fabs used tiny wafers 50 to 100 mm in diameter. Over decades, foundries scaled up to 150 mm, 200 mm, and today's standard 300 mm (12-inch) wafers. A 300 mm wafer has 2.25 times more usable surface area than a 200 mm wafer.</p>
                <p>More surface area means more microchips produced in a single processing run, dramatically driving down the cost of computer processors and memory chips.</p>
                <ul>
                    <li><strong>300 mm Wafer:</strong> Industry workhorse standard with ~70,685 mm² of surface area.</li><li><strong>Die Count Scaling:</strong> Proportional to wafer area minus edge exclusion and scribe streets.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Area}_{300} = \pi \left(\frac{300}{2}\right)^2 \approx 70{,}686\,\text{mm}^2 = 2.25 \times \text{Area}_{200}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Edge Beveling and Thermal Stress Relief</h3>
                <p>When a wafer is sliced, its outer perimeter has sharp 90-degree edges. In high-temperature furnaces, thermal stress concentrates at sharp edges, causing cracks or catastrophic shattering.</p>
                <p>Edge grinding machines profile the perimeter into a smooth, rounded parabolic or trapezoidal bevel. This prevents chipping when robotic arms transfer wafers between vacuum loadlocks.</p>
                <ul>
                    <li><strong>Edge Beveling:</strong> Shaping wafer perimeter to eliminate microcracks and stress concentrations.</li><li><strong>Edge Exclusion Zone:</strong> The outer 2 to 3 mm rim of a wafer where dies are not manufactured.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{edge}} = \frac{K_t \cdot \sigma_{\text{thermal}}}{r_{\text{bevel}}} \quad (r \uparrow \implies \sigma \downarrow)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Crystallographic Alignment: Flats vs Notches</h3>
                <p>Silicon crystals have specific directional orientations (like &lt;100&gt; or &lt;110&gt; Miller indices). Transistors conduct current faster along certain crystal planes.</p>
                <p>Older 200 mm wafers used a flat edge ('primary flat') to show orientation. Modern 300 mm wafers use a precision laser-cut V-notch on the perimeter. Optical sensors in robots detect this notch to align the wafer within micro-radians.</p>
                <ul>
                    <li><strong>Miller Indices:</strong> Notation system describing crystal plane orientations in silicon lattice.</li><li><strong>Alignment Notch:</strong> Precision V-notch (depth ~1 mm) used by stepper chucks to register wafer angle.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Miller Plane: } (hkl) \implies \text{Carrier Mobility } \mu_{\langle 110 \rangle} \neq \mu_{\langle 100 \rangle}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Wafer Diameter & Gross Die Yield Calculator</div>
            <div class="lab-subtitle">Calculate Gross Dies Per Wafer (GDW) across wafer diameters and die dimensions taking edge exclusion and scribe lanes into account.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wafer Diameter (mm)</span><span class="ctrl-val" id="wfr_diam_l2_val">300</span></div>
                    <input type="range" class="ctrl-slider" id="wfr_diam_l2" min="200" max="300" step="100" value="300" oninput="document.getElementById('wfr_diam_l2_val').innerText = this.value + ''; updateLab_waferfoundry_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Die Area ($A_{\text{die}}$ in mm²)</span><span class="ctrl-val" id="wfr_die_size_l2_val">100</span></div>
                    <input type="range" class="ctrl-slider" id="wfr_die_size_l2" min="25" max="250" step="25" value="100" oninput="document.getElementById('wfr_die_size_l2_val').innerText = this.value + ''; updateLab_waferfoundry_2();">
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
                <div class="ro-label">Gross Dies Per Wafer (GDW)</div>
                <div class="ro-val" id="wfr_gdw_l2">632 Dies</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Edge Exclusion Waste Ratio</div>
                <div class="ro-val" id="wfr_edge_waste_l2">4.8%</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l2_q1">
            <div class="quiz-q-text">Why did the semiconductor industry transition from 200 mm to 300 mm wafers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l2_q1', 0)">A) A 300 mm wafer provides 2.25x more surface area, yielding more chips per run and lowering unit cost</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l2_q1', 1)">B) 300 mm wafers are easier to carry by hand</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l2_q1', 2)">C) 300 mm wafers run cooler in laptops</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l2_q1', 3)">D) Because 200 mm silicon became extinct</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l2_q2">
            <div class="quiz-q-text">What is the purpose of edge beveling on a freshly sliced wafer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l2_q2', 0)">A) To eliminate sharp stress concentrations and microcracks that cause thermal shattering</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l2_q2', 1)">B) To lower wafer surface tension during spin coating</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l2_q2', 2)">C) To prevent dielectric polarization at the wafer edge</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l2_q2', 3)">D) To enhance electrostatic clamping force on the chuck</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l2_q3">
            <div class="quiz-q-text">How do robotic fab handling tools determine the exact crystallographic orientation of a 300 mm wafer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l2_q3', 0)">A) By sensing the laser-cut V-notch on the wafer perimeter with an optical notch aligner</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l2_q3', 1)">B) By measuring localized X-ray diffraction patterns across the wafer center</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l2_q3', 2)">C) By detecting eddy-current phase shifts along the wafer edge</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l2_q3', 3)">D) By measuring capacitance variations between chuck electrodes</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Wafer Metrology & Geometry Specialist</h4>
            <p>Certifies proficiency in wafer dimensional standards, edge profiling, notch alignment, and gross die yield estimations.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfswfr2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: PHOTOLITHOGRAPHY: PRINTING TRANSISTORS WITH LIGHT -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Photolithography: Printing Transistors with Light</div>
            <div class="level-subtitle">Master photoresist spin coating, optical exposure masks, ultraviolet wavelengths, and development chemistry.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Photolithographic Process Sequence</h3>
                <p>Photolithography is the photographic process used to print billions of microscopic shapes onto silicon. The wafer is primed with HMDS for adhesion, coated with a liquid photoresist, and spun at 3,000 RPM to form a uniform film only tens of nanometers thick.</p>
                <p>A pre-bake drives off solvents. Then, ultraviolet light passes through a quartz photomask (reticle) and projection optics, exposing specific regions of the resist.</p>
                <ul>
                    <li><strong>Spin Coating:</strong> Centrifugal deposition yielding sub-nanometer resist thickness uniformity.</li><li><strong>Photomask (Reticle):</strong> Quartz plate containing opaque chrome absorber patterns of circuit layers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Thickness } t_{\text{resist}} \propto \frac{\mu^{1/3} \cdot C}{\sqrt{\omega}} \quad (\omega = \text{Spin Speed})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Positive vs Negative Photoresists</h3>
                <p>In a positive resist, UV exposure breaks chemical polymer bonds or activates photo-acid generators (PAG). The exposed areas become soluble in basic developer solutions (like TMAH) and wash away, leaving the unexposed pattern behind.</p>
                <p>In a negative resist, UV exposure triggers polymer cross-linking. The exposed areas harden and remain intact, while unexposed areas dissolve away.</p>
                <ul>
                    <li><strong>Positive Resist:</strong> Exposed region dissolves; pattern matches reticle chrome clearings.</li><li><strong>Negative Resist:</strong> Exposed region cross-links and stays; inverse of reticle pattern.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Positive: } \text{UV} \to \text{Depolymerization} \implies \text{Soluble in TMAH}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Rayleigh's Resolution Limit & Depth of Focus</h3>
                <p>How small a feature can light print? Physics dictates Rayleigh's equation: Resolution $CD = k_1 \frac{\lambda}{NA}$, where $\lambda$ is light wavelength, $NA$ is the numerical aperture of the lens, and $k_1$ is a process factor.</p>
                <p>To print smaller transistors, the semiconductor industry moved from visible blue light ($436$ nm) to Deep UV ($248$ nm KrF, $193$ nm ArF), and finally to Extreme UV ($13.5$ nm)!</p>
                <ul>
                    <li><strong>Critical Dimension (CD):</strong> The minimum printable linewidth on the silicon wafer.</li><li><strong>Depth of Focus (DOF):</strong> The axial distance over which an image remains sharp.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$CD = k_1 \frac{\lambda}{NA}, \quad DOF = k_2 \frac{\lambda}{NA^2}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Rayleigh Lithography Resolution & DOF Simulator</div>
            <div class="lab-subtitle">Select illumination wavelength ($\lambda$) and lens Numerical Aperture ($NA$) to calculate printable Critical Dimension (CD) and Depth of Focus (DOF).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Exposure Source Wavelength (nm)</span><span class="ctrl-val" id="wfr_wave_l3_val">193.0</span></div>
                    <input type="range" class="ctrl-slider" id="wfr_wave_l3" min="13.5" max="193.0" step="179.5" value="193.0" oninput="document.getElementById('wfr_wave_l3_val').innerText = this.value + ''; updateLab_waferfoundry_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Lens Numerical Aperture (NA)</span><span class="ctrl-val" id="wfr_na_l3_val">0.95</span></div>
                    <input type="range" class="ctrl-slider" id="wfr_na_l3" min="0.85" max="1.35" step="0.05" value="0.95" oninput="document.getElementById('wfr_na_l3_val').innerText = this.value + ''; updateLab_waferfoundry_3();">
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
                <div class="ro-label">Printable Critical Dimension (CD)</div>
                <div class="ro-val" id="wfr_cd_l3">60.9 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Depth of Focus (DOF)</div>
                <div class="ro-val" id="wfr_dof_l3">106.9 nm</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l3_q1">
            <div class="quiz-q-text">What happens to a positive photoresist when exposed to ultraviolet light and submerged in developer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l3_q1', 0)">A) The exposed areas become soluble and wash away, leaving the unexposed regions behind</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l3_q1', 1)">B) The exposed areas harden into solid metal</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l3_q1', 2)">C) The entire wafer dissolves completely</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l3_q1', 3)">D) The unexposed areas turn into diamonds</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l3_q2">
            <div class="quiz-q-text">According to Rayleigh's lithography equation $CD = k_1 \frac{\lambda}{NA}$, how do you print smaller features?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l3_q2', 0)">A) Decrease the illumination wavelength ($\lambda$) or increase the lens numerical aperture ($NA$)</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l3_q2', 1)">B) Increase the wavelength to red or infrared light</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l3_q2', 2)">C) Decrease the lens diameter and numerical aperture</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l3_q2', 3)">D) Increase the room temperature to 500°C</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l3_q3">
            <div class="quiz-q-text">What is the trade-off of increasing the lens Numerical Aperture (NA) to achieve higher resolution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l3_q3', 0)">A) Depth of Focus (DOF) shrinks quadratically with $NA^2$, making focus control extremely demanding</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l3_q3', 1)">B) The wafer turns into a conductor immediately</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l3_q3', 2)">C) The photomask melts into glass</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l3_q3', 3)">D) Electricity ceases to flow in silicon</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Photolithography Process Associate</h4>
            <p>Demonstrates mastery of spin coating dynamics, resist photochemical mechanisms, and Rayleigh resolution limits.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfswfr3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: THIN FILM DEPOSITION: PVD, CVD, AND ALD -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Thin Film Deposition: PVD, CVD, and ALD</div>
            <div class="level-subtitle">Engineer atomic-scale thin films using Physical Vapor Deposition sputtering, Chemical Vapor Deposition, and Atomic Layer Deposition.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Physical Vapor Deposition (PVD) & Magnetron Sputtering</h3>
                <p>In PVD, heavy argon ions ($Ar^+$) are accelerated by high electrical voltages in vacuum towards a pure metal target (such as copper, aluminum, or titanium). The collision physically knocks metal atoms off the target.</p>
                <p>These sputtered metal atoms travel across the vacuum chamber and condense onto the wafer surface to form conductive metal interconnect lines. Strong magnets confine plasma electrons near the target, boosting sputtering efficiency.</p>
                <ul>
                    <li><strong>Magnetron Sputtering:</strong> Magnetic field trapping electrons to sustain high-density argon plasma.</li><li><strong>Step Coverage:</strong> Ratio of film thickness on trench sidewalls and bottoms versus top surface.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Y_{\text{sputter}} = \frac{\text{Atoms Ejected}}{\text{Incident Ion}} \propto E_{\text{ion}}^{1/2} \cdot \frac{M_{\text{ion}} M_{\text{target}}}{(M_{\text{ion}} + M_{\text{target}})^2}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Chemical Vapor Deposition (CVD) and PECVD</h3>
                <p>Unlike physical sputtering, CVD introduces reactive precursor gases into the chamber. The gases react on the heated wafer surface, forming a solid dielectric film (such as silicon dioxide $SiO_2$ or silicon nitride $Si_3N_4$) while byproducts exhaust away.</p>
                <p>Plasma-Enhanced CVD (PECVD) uses RF plasma to break chemical bonds at lower temperatures (300°C–400°C), preventing damage to underlying aluminum or copper interconnects.</p>
                <ul>
                    <li><strong>LPCVD:</strong> Low-Pressure CVD operating at high temperatures with exceptional conformality.</li><li><strong>PECVD:</strong> Plasma-activated reaction enabling lower thermal budget processing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SiH}_4\text{ (silane)} + \text{O}_2 \xrightarrow{\Delta / \text{Plasma}} \text{SiO}_2\text{ (solid)} + 2\text{H}_2 \uparrow$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Atomic Layer Deposition (ALD): Monolayer Precision</h3>
                <p>As transistor gate oxides shrank below 2 nanometers, CVD could not deposit films with sufficient uniformity. ALD solved this by splitting the chemical reaction into two self-limiting half-reactions.</p>
                <p>Precursor A floods the chamber and adsorbs onto the wafer until all surface bonding sites are saturated. Excess gas is purged with nitrogen. Then Precursor B is pulsed in, reacting exclusively with Precursor A. Exactly one atomic layer is deposited per cycle!</p>
                <ul>
                    <li><strong>Self-Limiting Surface Reaction:</strong> Reaction stops automatically once all surface bonds are filled.</li><li><strong>100% Conformality:</strong> Perfect thickness across ultra-deep trenches and 3D FinFET fins.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cycle: } \text{Pulse Precursor A} \to \text{Purge} \to \text{Pulse Precursor B} \to \text{Purge} \implies \Delta t \approx 1\,\text{Monolayer}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">ALD Gate Dielectric Growth & Conformality Lab</div>
            <div class="lab-subtitle">Configure precursor pulse duration, purge cycle time, and number of ALD cycles to deposit a target Hafnium Oxide ($HfO_2$) gate dielectric film.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Number of ALD Cycles</span><span class="ctrl-val" id="wfr_ald_cycles_l4_val">40</span></div>
                    <input type="range" class="ctrl-slider" id="wfr_ald_cycles_l4" min="10" max="100" step="5" value="40" oninput="document.getElementById('wfr_ald_cycles_l4_val').innerText = this.value + ''; updateLab_waferfoundry_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Growth Per Cycle (GPC in Å/cycle)</span><span class="ctrl-val" id="wfr_ald_growth_l4_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="wfr_ald_growth_l4" min="0.8" max="1.4" step="0.1" value="1.0" oninput="document.getElementById('wfr_ald_growth_l4_val').innerText = this.value + ''; updateLab_waferfoundry_4();">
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
                <div class="ro-label">Deposited Film Thickness ($t_{\text{film}}$)</div>
                <div class="ro-val" id="wfr_film_thick_l4">4.00 nm (40.0 Å)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Trench Step Coverage Conformality</div>
                <div class="ro-val" id="wfr_step_cov_l4">99.9% (Ideal ALD)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l4_q1">
            <div class="quiz-q-text">What distinguishes Atomic Layer Deposition (ALD) from conventional CVD?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l4_q1', 0)">A) ALD uses sequential, self-limiting surface half-reactions to deposit films one atomic layer at a time with 100% conformality</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l4_q1', 1)">B) ALD uses mechanical hammers to flatten metal powders onto silicon</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l4_q1', 2)">C) ALD can only deposit pure gold films</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l4_q1', 3)">D) ALD requires temperatures exceeding 5,000°C</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l4_q2">
            <div class="quiz-q-text">Why is Plasma-Enhanced Chemical Vapor Deposition (PECVD) preferred when depositing films over metal interconnect layers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l4_q2', 0)">A) Because RF plasma activates chemical reactions at lower temperatures (300–400°C), protecting low-melting-point metals</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l4_q2', 1)">B) Because PECVD makes metal wires turn into superconductors</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l4_q2', 2)">C) Because PECVD does not require any vacuum pumps</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l4_q2', 3)">D) Because PECVD eliminates all electrical resistance</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l4_q3">
            <div class="quiz-q-text">In magnetron sputtering PVD, what role does the magnetic field play?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l4_q3', 0)">A) It traps secondary electrons near the target surface, increasing ionization collisions and sustaining dense argon plasma</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l4_q3', 1)">B) It aligns target magnetic domains to suppress RF reflection</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l4_q3', 2)">C) It accelerates sputtered neutral target atoms towards the substrate</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l4_q3', 3)">D) It filters out parasitic metallic ions via the Hall effect</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Thin Film Deposition Engineer</h4>
            <p>Certifies engineering mastery of magnetron sputtering, PECVD plasma reactions, and atomic layer deposition conformality.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfswfr4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: DRY ETCH, ION IMPLANTATION, AND CMP -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Graduate</div>
            <div class="level-title">Dry Etch, Ion Implantation, and CMP</div>
            <div class="level-subtitle">Master Reactive Ion Etching (RIE), dopant profile implantation with post-anneal, and Chemical-Mechanical Planarization polishing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Reactive Ion Etching (RIE) and Anisotropic Profiles</h3>
                <p>Wet chemical etching dissolves material in all directions equally (isotropic), undercutting resist patterns and ruining nanometer-scale features. Reactive Ion Etching (RIE) combines chemical reaction with physical ion bombardment.</p>
                <p>Reactive fluorine or chlorine plasma creates radicals that react with exposed silicon, while high-energy electric fields accelerate positive ions perpendicularly downward, producing perfectly vertical (anisotropic) sidewalls with high aspect ratios.</p>
                <ul>
                    <li><strong>Anisotropic Etch:</strong> Directional vertical etching with zero lateral undercut.</li><li><strong>Selectivity:</strong> Ratio of etch rate of target material versus etch rate of photoresist or stop layer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Anisotropy } A = 1 - \frac{R_{\text{lateral}}}{R_{\text{vertical}}} \quad (A \to 1 \implies \text{Ideal Vertical Profile})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Ion Implantation and Rapid Thermal Annealing (RTA)</h3>
                <p>Pure silicon is an insulator; it needs dopant atoms (Boron for p-type, Phosphorus or Arsenic for n-type) to conduct. Ion implanters accelerate dopant ions using voltages up to hundreds of kilovolts to embed them into the silicon lattice.</p>
                <p>The violent ion collisions damage the silicon crystal structure. A Rapid Thermal Anneal (RTA) or laser anneal flashes the wafer to 1,000°C for milliseconds, repairing the crystal damage and activating dopant atoms without allowing them to diffuse sideways.</p>
                <ul>
                    <li><strong>Projected Range ($R_p$):</strong> Average penetration depth of dopants into the substrate.</li><li><strong>Lattice Activation:</strong> Restoring crystal order and moving dopants into substitutional lattice sites.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N(x) = \frac{\Phi}{\sqrt{2\pi} \Delta R_p} \exp\left( -\frac{(x - R_p)^2}{2\Delta R_p^2} \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Chemical-Mechanical Planarization (CMP)</h3>
                <p>After multiple layers of deposition and etching, the wafer topography becomes mountainous and uneven. CMP uses an abrasive chemical slurry and an elastomeric polyurethane polishing pad to flatten the wafer surface.</p>
                <p>Preston's equation governs CMP: material removal rate is proportional to applied downward pressure multiplied by pad relative velocity. CMP provides the global planarity essential for sub-nanometer lithography depth of focus.</p>
                <ul>
                    <li><strong>Preston's Equation:</strong> Removal Rate $MRR = K_p \cdot P \cdot v$.</li><li><strong>Dishing and Erosion:</strong> Over-polishing artifacts in copper and oxide trenches.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Material Removal Rate: } MRR = K_p \times P \times v_{\text{relative}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">RIE Anisotropy & CMP Removal Rate Simulator</div>
            <div class="lab-subtitle">Adjust RF bias power in RIE to tune vertical etch anisotropy, and adjust CMP downward polishing pressure to optimize removal rate.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RIE Downward RF Bias (W)</span><span class="ctrl-val" id="wfr_rf_bias_l5_val">250</span></div>
                    <input type="range" class="ctrl-slider" id="wfr_rf_bias_l5" min="50" max="500" step="50" value="250" oninput="document.getElementById('wfr_rf_bias_l5_val').innerText = this.value + ''; updateLab_waferfoundry_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>CMP Downward Pressure (psi)</span><span class="ctrl-val" id="wfr_cmp_press_l5_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="wfr_cmp_press_l5" min="1.0" max="6.0" step="0.5" value="3.0" oninput="document.getElementById('wfr_cmp_press_l5_val').innerText = this.value + ''; updateLab_waferfoundry_5();">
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
                <div class="ro-label">Etch Profile Anisotropy ($A$)</div>
                <div class="ro-val" id="wfr_anisotropy_l5">0.96 (Near-Vertical)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">CMP Removal Rate (nm/min)</div>
                <div class="ro-val" id="wfr_cmp_mrr_l5">285 nm/min</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l5_q1">
            <div class="quiz-q-text">Why is Reactive Ion Etching (RIE) preferred over wet chemical etching in modern semiconductor fabrication?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l5_q1', 0)">A) RIE provides anisotropic (strictly vertical) etching through directional ion bombardment, preventing line undercut</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l5_q1', 1)">B) RIE eliminates all chemical reaction byproducts from the wafer surface</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l5_q1', 2)">C) RIE operates at atmospheric pressure without requiring vacuum chambers</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l5_q1', 3)">D) RIE utilizes liquid acid jets accelerated by electrostatic fields</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l5_q2">
            <div class="quiz-q-text">What is the primary function of Rapid Thermal Annealing (RTA) following ion implantation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l5_q2', 0)">A) To repair crystal lattice damage caused by ion collisions and electrically activate dopants in substitutional sites</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l5_q2', 1)">B) To convert amorphous silicon into thermally grown silicon dioxide</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l5_q2', 2)">C) To drive dopant diffusion across millimeters of substrate depth</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l5_q2', 3)">D) To passivate interfacial dangling bonds using atomic hydrogen</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l5_q3">
            <div class="quiz-q-text">According to Preston's Law in Chemical-Mechanical Planarization (CMP), what parameters dictate material removal rate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l5_q3', 0)">A) Downward pressure ($P$) and relative pad velocity ($v$)</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l5_q3', 1)">B) Slurry flow rate and abrasive particle refractive index</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l5_q3', 2)">C) Wafer bow curvature and pad conditioning diamond grit size</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l5_q3', 3)">D) Electrostatic surface potential and polishing head rotation torque</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Etch, Implant & CMP Integration Master</h4>
            <p>Certifies expertise in reactive ion etching mechanisms, dopant profile modeling, and chemical-mechanical planarization planarization.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfswfr5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: EUV LITHOGRAPHY, HIGH-NA, AND MULTI-PATTERNING -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Post-Graduate</div>
            <div class="level-title">EUV Lithography, High-NA, and Multi-Patterning</div>
            <div class="level-subtitle">Harness 13.5 nm laser-produced plasma EUV sources, Bragg reflective optics, High-NA anamorphic lenses, and self-aligned quadruple patterning (SAQP).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>13.5 nm Laser-Produced Plasma (LPP) EUV Sources</h3>
                <p>Extreme Ultraviolet (EUV) light has a tiny wavelength of 13.5 nm. Because air and glass absorb EUV completely, the entire scanner operates in ultra-high vacuum with reflective molybdenum/silicon (Mo/Si) multilayer Bragg mirrors instead of transmissive lenses.</p>
                <p>To generate EUV, a droplet generator fires 50,000 microscopic molten tin ($Sn$) droplets per second into a vacuum chamber. A pulsed CO2 laser blasts each tin droplet twice, turning it into a 200,000°C plasma emitting EUV radiation.</p>
                <ul>
                    <li><strong>Laser-Produced Plasma (LPP):</strong> High-power CO2 laser heating tin droplets to 30 eV plasma.</li><li><strong>Mo/Si Bragg Reflectors:</strong> Alternating 40 to 50 bilayer coatings achieving ~70% EUV reflectivity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$2 d \sin \theta = m \lambda, \quad d = d_{\text{Mo}} + d_{\text{Si}} \approx 6.8\,\text{nm} \implies \lambda = 13.5\,\text{nm}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>High-NA EUV Optics (0.33 NA to 0.55 NA)</h3>
                <p>Standard EUV scanners utilize a Numerical Aperture of 0.33 NA, printing sub-30 nm pitches. The next frontier—High-NA EUV—increases NA to 0.55, enabling printing of 8 nm features in a single exposure without complex multi-patterning.</p>
                <p>Because high incident angles on the reticle would cause severe shadowing effects, High-NA systems introduce an anamorphic magnification: 4x magnification in the horizontal axis (X) and 8x magnification in the vertical axis (Y).</p>
                <ul>
                    <li><strong>High-NA Scanner:</strong> Numerical Aperture scaled from 0.33 to 0.55 for sub-2 nm foundry nodes.</li><li><strong>Anamorphic Magnification:</strong> 4x/8x asymmetric magnification mitigating reticle mask 3D effects.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$CD_{\text{High-NA}} = 0.30 \times \frac{13.5\,\text{nm}}{0.55} \approx 7.36\,\text{nm}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Pitch Splitting and Self-Aligned Quadruple Patterning (SAQP)</h3>
                <p>Before High-NA EUV was available (and in critical dense metal layers), foundries used multi-patterning. Self-Aligned Quadruple Patterning (SAQP) uses lithography once to print sacrificial mandrels, deposits conformal sidewall spacers, and etches the mandrel away.</p>
                <p>Repeating the spacer deposition and selective etch process quadruples the original feature density, allowing 193 nm immersion tools to achieve 16 nm metal pitches!</p>
                <ul>
                    <li><strong>SADP / SAQP:</strong> Spacer-assisted density multiplication circumventing optical overlay limits.</li><li><strong>Edge Placement Error (EPE):</strong> Cumulative budget of overlay, CD variation, and line-edge roughness.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Pitch}_{\text{final}} = \frac{\text{Pitch}_{\text{initial}}}{4} \quad (\text{SAQP Density Multiplication})$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">EUV High-NA Anamorphic Lens & Dose Simulator</div>
            <div class="lab-subtitle">Simulate scanner throughput (wafers per hour) as a function of EUV source power and resist dose-to-size requirements.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>EUV Laser Source Power (Watts)</span><span class="ctrl-val" id="wfr_source_pwr_l6_val">500</span></div>
                    <input type="range" class="ctrl-slider" id="wfr_source_pwr_l6" min="250" max="800" step="50" value="500" oninput="document.getElementById('wfr_source_pwr_l6_val').innerText = this.value + ''; updateLab_waferfoundry_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Resist Dose-to-Size ($mJ/cm^2$)</span><span class="ctrl-val" id="wfr_dose_l6_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="wfr_dose_l6" min="30" max="90" step="10" value="50" oninput="document.getElementById('wfr_dose_l6_val').innerText = this.value + ''; updateLab_waferfoundry_6();">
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
                <div class="ro-label">Scanner Throughput (WPH)</div>
                <div class="ro-val" id="wfr_throughput_l6">185 Wafers/Hour</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Photon Shot Noise Risk</div>
                <div class="ro-val" id="wfr_shot_noise_l6">Low (Sufficient Photon Flux)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l6_q1">
            <div class="quiz-q-text">Why does EUV lithography require reflective Bragg mirrors rather than refractive glass lenses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l6_q1', 0)">A) Because 13.5 nm EUV photons are strongly absorbed by all optical glasses, air, and gases, requiring mirrors in a high vacuum</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l6_q1', 1)">B) Because glass lenses are too heavy for scanner stages</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l6_q1', 2)">C) Because reflective mirrors generate electricity when hit by light</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l6_q1', 3)">D) Because glass melts when exposed to yellow room lights</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l6_q2">
            <div class="quiz-q-text">How does a Laser-Produced Plasma (LPP) EUV source create 13.5 nm photons?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l6_q2', 0)">A) A pulsed CO2 laser fires pulses into molten tin (Sn) droplets falling at high velocity, vaporizing them into high-temperature plasma</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l6_q2', 1)">B) By running high voltage through a tungsten filament bulb</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l6_q2', 2)">C) By burning coal in an electric chamber</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l6_q2', 3)">D) By spinning a silicon wafer at 50,000 RPM</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l6_q3">
            <div class="quiz-q-text">What is the primary motivation for an anamorphic (4x / 8x) lens in High-NA (0.55 NA) EUV scanners?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l6_q3', 0)">A) To prevent extreme 3D reticle shadowing and keep angles within Bragg mirror reflection acceptance bands</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l6_q3', 1)">B) To allow the scanner to operate in normal atmospheric room air</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l6_q3', 2)">C) To make the silicon wafers square instead of circular</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l6_q3', 3)">D) To eliminate the need for photoresist</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: EUV Scanner & Advanced Patterning Principal</h4>
            <p>Certifies advanced competence in 13.5 nm EUV sources, reflective optics, High-NA anamorphic scanners, and SAQP pitch splitting.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfswfr6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: GIGA-FAB YIELD MODELING, DEFECT DENSITY & 3D HYBRID BONDING -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Giga-Fab Yield Modeling, Defect Density & 3D Hybrid Bonding</div>
            <div class="level-subtitle">Master mathematical yield models (Murphy, Seeds, Poisson), cleanroom ISO defect control, and direct copper-copper 3D hybrid bonding.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Semiconductor Yield Models (Poisson vs Murphy vs Negative Binomial)</h3>
                <p>Silicon foundry profitability is defined by die yield $Y$: the percentage of non-defective dies per wafer. The simple Poisson yield model assumes defects are randomly distributed: $Y = e^{-D_0 A}$.</p>
                <p>In reality, defects cluster together. Advanced fabs use the Murphy model and Negative Binomial distribution with defect cluster parameter $\alpha$. Large die sizes (like AI GPUs with $A &gt; 600\,\text{mm}^2$) suffer exponentially if defect density $D_0$ is not minimized.</p>
                <ul>
                    <li><strong>Defect Density ($D_0$):</strong> Number of fatal micro-defects per square centimeter of wafer area.</li><li><strong>Cluster Parameter ($\alpha$):</strong> Measures the degree of defect spatial clustering across the wafer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Y_{\text{NegBin}} = \left( 1 + \frac{D_0 A}{\alpha} \right)^{-\alpha}, \quad Y_{\text{Murphy}} = \left( \frac{1 - e^{-D_0 A}}{D_0 A} \right)^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Cleanroom Defect Metrology and Airborne Molecular Contamination (AMC)</h3>
                <p>Modern semiconductor fabs maintain ISO Class 1 cleanrooms with fewer than 10 particles $\ge 100$ nm per cubic meter of air. Ultra-pure water (UPW), FOUP (Front Opening Unified Pod) nitrogen purging, and chemical filters mitigate Airborne Molecular Contamination (AMC).</p>
                <p>Automated Defect Review SEM (Scanning Electron Microscopes) and brightfield laser inspection tools scan wafers at giga-pixel rates, using computer vision to classify killer defects like metal bridge shorts or open vias.</p>
                <ul>
                    <li><strong>ISO Class 1:</strong> Stringent cleanroom standard with near-zero airborne particulate count.</li><li><strong>FOUP Sealed Pods:</strong> Automated nitrogen-purged microenvironments transporting wafers between fab tools.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_N = 10^N \times \left(\frac{0.1}{D}\right)^{2.08} \quad (\text{ISO 14644-1 Particle Concentration Limits})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>3D Heterogeneous Packaging & Cu-Cu Direct Hybrid Bonding</h3>
                <p>As Moore's Law slows, advanced packaging bridges the gap. In Wafer-to-Wafer (W2W) and Die-to-Wafer (D2W) direct hybrid bonding, polished dielectric ($SiO_2$) and recessed copper pads are brought into contact at room temperature.</p>
                <p>Dielectric covalent bonds form spontaneously. Subsequent annealing at ~300°C causes copper to thermally expand and fuse into a seamless, void-free atomic bond, achieving sub-micron pad pitches ($&lt;1\,\mu\text{m}$) and 1,000x interconnect density over traditional microbumps!</p>
                <ul>
                    <li><strong>Direct Bond Interconnect (DBI):</strong> Simultaneous dielectric and metal fusion without solder bumps.</li><li><strong>Through-Silicon Vias (TSVs):</strong> Vertical electrical conduits etched through thinned silicon wafers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Interconnect Density } \rho_{\text{interconnect}} \propto \frac{1}{P_{\text{pitch}}^2} \quad (P = 1\,\mu\text{m} \implies 10^6\,\text{pads/mm}^2)$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Giga-Fab Yield & Die Size Economic Simulator</div>
            <div class="lab-subtitle">Simulate Murphy and Negative Binomial yield curves across varying die sizes and defect densities ($D_0$) to calculate revenue per wafer.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Die Surface Area ($A$ in mm²)</span><span class="ctrl-val" id="wfr_die_area_l7_val">400</span></div>
                    <input type="range" class="ctrl-slider" id="wfr_die_area_l7" min="50" max="800" step="50" value="400" oninput="document.getElementById('wfr_die_area_l7_val').innerText = this.value + ''; updateLab_waferfoundry_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Defect Density ($D_0$ defects/cm²)</span><span class="ctrl-val" id="wfr_d0_l7_val">0.1</span></div>
                    <input type="range" class="ctrl-slider" id="wfr_d0_l7" min="0.05" max="0.35" step="0.05" value="0.1" oninput="document.getElementById('wfr_d0_l7_val').innerText = this.value + ''; updateLab_waferfoundry_7();">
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
                <div class="ro-label">Predicted Wafer Yield ($Y$)</div>
                <div class="ro-val" id="wfr_yield_l7">71.4%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Net Usable Dies per 300 mm Wafer</div>
                <div class="ro-val" id="wfr_good_dies_l7">108 Dies</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l7_q1">
            <div class="quiz-q-text">Why does the Negative Binomial yield model predict higher yields for large chips compared to the pure Poisson model?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l7_q1', 0)">A) Because defect clustering means defects congregate in certain regions of the wafer, leaving other dies completely clean</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l7_q1', 1)">B) Because Negative Binomial ignores wafer defects entirely</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l7_q1', 2)">C) Because the chips are physically smaller in the model</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l7_q1', 3)">D) Because Poisson models only apply to car manufacturing</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l7_q2">
            <div class="quiz-q-text">What is the primary breakthrough of direct copper-to-copper (Cu-Cu) hybrid bonding over traditional microbumps?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l7_q2', 0)">A) It enables sub-micron interconnect pitches with 1,000x higher density and negligible parasitic resistance and capacitance</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l7_q2', 1)">B) It allows chips to be glued together with superglue</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l7_q2', 2)">C) It eliminates the need for power supplies</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l7_q2', 3)">D) It makes computer chips waterproof</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-waferfoundry_l7_q3">
            <div class="quiz-q-text">What is the primary contamination threat addressed by FOUP pods and chemical air filters in an ISO Class 1 fab?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l7_q3', 0)">A) Airborne Molecular Contamination (AMC) and sub-micron particulates that bridge metal lines or cause gate oxide breakdown</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l7_q3', 1)">B) Radio waves from cell phones</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l7_q3', 2)">C) Solar flares from outer space</button>                <button class="quiz-option" onclick="checkQuiz('waferfoundry_l7_q3', 3)">D) Excess sunlight shining into the factory</button>
            </div>
            <div class="quiz-explanation" id="exp-waferfoundry_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Fellow of Wafer Foundry & Yield Engineering</h4>
            <p>The highest semiconductor fabrication honor, recognizing mastery of defect clustering statistics, cleanroom AMC controls, and 3D hybrid bonding.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfswfr7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Semiconductor Fabrication & Yield Engineering Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-WFR-L1-00000000-VERIFIED</div>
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
    "waferfoundry_l1_q1": {
        "correct": 0,
        "exp": "Silicon dioxide (SiO2), predominantly sourced from high-purity quartz sand, is reduced with carbon in electric arc furnaces to produce silicon."
    },
    "waferfoundry_l1_q2": {
        "correct": 0,
        "exp": "The Czochralski process dips a seed crystal into 1,425\u00b0C molten silicon and slowly pulls and rotates it to grow continuous single-crystal ingots."
    },
    "waferfoundry_l1_q3": {
        "correct": 0,
        "exp": "High-NA photolithography scanners have extremely shallow depths of focus (often <50 nm); surface variations would blur circuit patterns."
    },
    "waferfoundry_l2_q1": {
        "correct": 0,
        "exp": "Area scales quadratically ($r^2$). A 300 mm wafer yields approximately 2.2 to 2.4 times more gross dies than a 200 mm wafer for the same batch processing cycle."
    },
    "waferfoundry_l2_q2": {
        "correct": 0,
        "exp": "Edge beveling rounds sharp corners, preventing chip fractures and particle generation during high-temperature thermal cycling and robotic handling."
    },
    "waferfoundry_l2_q3": {
        "correct": 0,
        "exp": "Standard 300 mm wafers feature a precision perimeter notch that robotic chucks align optically to register the crystal lattice coordinates."
    },
    "waferfoundry_l3_q1": {
        "correct": 0,
        "exp": "In a positive resist, UV exposure breaks bonds (or generates photo-acids), rendering the exposed resist soluble in basic developer solution like TMAH."
    },
    "waferfoundry_l3_q2": {
        "correct": 0,
        "exp": "To minimize Critical Dimension (CD), you must decrease wavelength $\\lambda$ (e.g. moving from 193 nm to 13.5 nm EUV) and increase Numerical Aperture $NA$."
    },
    "waferfoundry_l3_q3": {
        "correct": 0,
        "exp": "Since $DOF = k_2 \\frac{\\lambda}{NA^2}$, increasing NA severely narrows the focal plane, requiring ultra-flat wafers and precise optical levelling."
    },
    "waferfoundry_l4_q1": {
        "correct": 0,
        "exp": "ALD operates through sequential, self-terminating surface reactions separated by inert purges, guaranteeing monolayer thickness control and near 100% step coverage."
    },
    "waferfoundry_l4_q2": {
        "correct": 0,
        "exp": "High temperatures (>700\u00b0C) melt or cause hillocks/voids in metal lines; PECVD uses plasma energy to enable low-temperature deposition."
    },
    "waferfoundry_l4_q3": {
        "correct": 0,
        "exp": "Magnets behind the target create an $\\vec{E} \\times \\vec{B}$ drift that traps electrons in helical paths, multiplying argon gas ionization efficiency."
    },
    "waferfoundry_l5_q1": {
        "correct": 0,
        "exp": "Wet etching is isotropic (etches sideways at the same rate as down), which collapses narrow features. RIE uses directed ions to etch vertically with high anisotropy."
    },
    "waferfoundry_l5_q2": {
        "correct": 0,
        "exp": "Ion implantation shatters the silicon lattice; rapid high-temperature pulses (RTA) recrystallize the matrix and kick dopant atoms into active lattice sites."
    },
    "waferfoundry_l5_q3": {
        "correct": 0,
        "exp": "Preston's Law states $MRR = K_p \\cdot P \\cdot v$, meaning removal rate is directly proportional to applied pressure and relative velocity between pad and wafer."
    },
    "waferfoundry_l6_q1": {
        "correct": 0,
        "exp": "EUV radiation at 13.5 nm is absorbed by almost all matter, including standard glass lenses and air; high vacuum and Mo/Si multilayer reflective optics are strictly mandatory."
    },
    "waferfoundry_l6_q2": {
        "correct": 0,
        "exp": "A pulsed high-energy CO2 laser targets microscopic falling tin droplets, ionizing them into high-density tin plasma that emits EUV light at 13.5 nm."
    },
    "waferfoundry_l6_q3": {
        "correct": 0,
        "exp": "At 0.55 NA, light rays hitting the mask at high angles would be shaded by mask absorber 3D topographies; anamorphic 8x vertical magnification cuts the incident angle in half."
    },
    "waferfoundry_l7_q1": {
        "correct": 0,
        "exp": "Real-world defects cluster together; Poisson assumes random distribution. Clustering isolates multiple fatal defects onto the same bad die, sparing neighboring dies."
    },
    "waferfoundry_l7_q2": {
        "correct": 0,
        "exp": "Hybrid bonding eliminates solder microbumps entirely, fusing dielectric and copper at atomic flatness to achieve sub-micron pitches and immense I/O bandwidth."
    },
    "waferfoundry_l7_q3": {
        "correct": 0,
        "exp": "Airborne Molecular Contamination (AMC) and particulates larger than a few nanometers cause catastrophic electrical shorts or opens in sub-2 nm circuit features."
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
        "title": "Silicon Crystal Apprentice",
        "sub": "WFR-L1",
        "desc": "Demonstrates foundational comprehension of silicon chemistry, Czochralski ingot pulling, and wafer slicing."
    },
    "2": {
        "title": "Wafer Metrology & Geometry Specialist",
        "sub": "WFR-L2",
        "desc": "Certifies proficiency in wafer dimensional standards, edge profiling, notch alignment, and gross die yield estimations."
    },
    "3": {
        "title": "Photolithography Process Associate",
        "sub": "WFR-L3",
        "desc": "Demonstrates mastery of spin coating dynamics, resist photochemical mechanisms, and Rayleigh resolution limits."
    },
    "4": {
        "title": "Thin Film Deposition Engineer",
        "sub": "WFR-L4",
        "desc": "Certifies engineering mastery of magnetron sputtering, PECVD plasma reactions, and atomic layer deposition conformality."
    },
    "5": {
        "title": "Etch, Implant & CMP Integration Master",
        "sub": "WFR-L5",
        "desc": "Certifies expertise in reactive ion etching mechanisms, dopant profile modeling, and chemical-mechanical planarization planarization."
    },
    "6": {
        "title": "EUV Scanner & Advanced Patterning Principal",
        "sub": "WFR-L6",
        "desc": "Certifies advanced competence in 13.5 nm EUV sources, reflective optics, High-NA anamorphic scanners, and SAQP pitch splitting."
    },
    "7": {
        "title": "Fellow of Wafer Foundry & Yield Engineering",
        "sub": "WFR-L7",
        "desc": "The highest semiconductor fabrication honor, recognizing mastery of defect clustering statistics, cleanroom AMC controls, and 3D hybrid bonding."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfswfr' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-WFR-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_waferfoundry_1() {

                        const temp = parseFloat(document.getElementById('wfr_melt_temp_l1').value);
                        const pull = parseFloat(document.getElementById('wfr_pull_rate_l1').value);
                        // Approximate diameter response
                        const d = (300.0 + (1430 - temp) * 1.8 - (pull - 1.2) * 45).toFixed(1);
                        let qual = 'Dislocation-Free Single Crystal';
                        if (d < 285 || d > 315) qual = 'DIAMETER OUT OF TOLERANCE';
                        if (temp > 1440) qual = 'THERMAL SHOCK: Polycrystalline Slip';
                        document.getElementById('wfr_ingot_diam_l1').textContent = d + ' mm';
                        document.getElementById('wfr_crystal_qual_l1').textContent = qual;
                    
}
function updateLab_waferfoundry_2() {

                        const diam = parseFloat(document.getElementById('wfr_diam_l2').value);
                        const adie = parseFloat(document.getElementById('wfr_die_size_l2').value);
                        const r = (diam - 4.0) / 2.0; // 2mm edge exclusion
                        const area = Math.PI * r * r;
                        // GDW formula approx: Area / Adie - (pi * d) / sqrt(2 * Adie)
                        const gdw = Math.floor((area / adie) - (Math.PI * (2 * r)) / Math.sqrt(2 * adie));
                        const waste = (((Math.PI * (diam/2)*(diam/2) - area) / (Math.PI * (diam/2)*(diam/2))) * 100).toFixed(1);
                        document.getElementById('wfr_gdw_l2').textContent = gdw + ' Dies';
                        document.getElementById('wfr_edge_waste_l2').textContent = waste + '%';
                    
}
function updateLab_waferfoundry_3() {

                        const wave = parseFloat(document.getElementById('wfr_wave_l3').value);
                        const na = parseFloat(document.getElementById('wfr_na_l3').value);
                        const k1 = 0.30;
                        const k2 = 0.50;
                        const cd = (k1 * (wave / na)).toFixed(1);
                        const dof = (k2 * (wave / (na * na))).toFixed(1);
                        document.getElementById('wfr_cd_l3').textContent = cd + ' nm';
                        document.getElementById('wfr_dof_l3').textContent = dof + ' nm';
                    
}
function updateLab_waferfoundry_4() {

                        const cycles = parseInt(document.getElementById('wfr_ald_cycles_l4').value);
                        const gpc = parseFloat(document.getElementById('wfr_ald_growth_l4').value);
                        const totalAng = (cycles * gpc).toFixed(1);
                        const totalNm = (totalAng / 10.0).toFixed(2);
                        document.getElementById('wfr_film_thick_l4').textContent = totalNm + ' nm (' + totalAng + ' Å)';
                        document.getElementById('wfr_step_cov_l4').textContent = '99.9% (Ideal ALD Conformality)';
                    
}
function updateLab_waferfoundry_5() {

                        const rf = parseFloat(document.getElementById('wfr_rf_bias_l5').value);
                        const psi = parseFloat(document.getElementById('wfr_cmp_press_l5').value);
                        const aniso = Math.min(0.99, (0.75 + (rf / 2000.0))).toFixed(2);
                        const mrr = Math.round(psi * 95);
                        document.getElementById('wfr_anisotropy_l5').textContent = aniso + ' (Near-Vertical)';
                        document.getElementById('wfr_cmp_mrr_l5').textContent = mrr + ' nm/min';
                    
}
function updateLab_waferfoundry_6() {

                        const pwr = parseFloat(document.getElementById('wfr_source_pwr_l6').value);
                        const dose = parseFloat(document.getElementById('wfr_dose_l6').value);
                        // Approximate throughput scaling: WPH ~ (Power / Dose) * scaling
                        const wph = Math.min(220, Math.round((pwr / dose) * 18.5));
                        let noise = 'Low (Sufficient Photon Flux)';
                        if (dose < 40) noise = 'HIGH RISK: Photon Stochastics / Line-Edge Roughness';
                        document.getElementById('wfr_throughput_l6').textContent = wph + ' Wafers/Hour';
                        document.getElementById('wfr_shot_noise_l6').textContent = noise;
                    
}
function updateLab_waferfoundry_7() {

                        const areaMm = parseFloat(document.getElementById('wfr_die_area_l7').value);
                        const d0 = parseFloat(document.getElementById('wfr_d0_l7').value);
                        const areaCm = areaMm / 100.0;
                        const d0a = d0 * areaCm;
                        // Negative binomial with alpha = 2.0
                        const alpha = 2.0;
                        const yieldVal = Math.pow(1.0 + d0a / alpha, -alpha);
                        const yieldPct = (yieldVal * 100.0).toFixed(1);
                        
                        const r = 148.0; // mm
                        const gdw = Math.floor((Math.PI * r * r) / areaMm - (Math.PI * (2 * r)) / Math.sqrt(2 * areaMm));
                        const netGood = Math.floor(gdw * yieldVal);
                        
                        document.getElementById('wfr_yield_l7').textContent = yieldPct + '%';
                        document.getElementById('wfr_good_dies_l7').textContent = netGood + ' Dies';
                    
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
    updateLab_waferfoundry_1();
    updateLab_waferfoundry_2();
    updateLab_waferfoundry_3();
    updateLab_waferfoundry_4();
    updateLab_waferfoundry_5();
    updateLab_waferfoundry_6();
    updateLab_waferfoundry_7();
    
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
</body>
</html>
