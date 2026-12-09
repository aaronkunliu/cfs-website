<?php
// CFS Area Reduction
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Area Reduction | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Area Reduction: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Optimizing nanometer silicon real estate across standard cell architectures to full-chip physical floorplanning: track height scaling from 12T to 3T CFETs, contacted poly pitch (CPP), metal pitch routability, cell whitespace minimization, macro packing, pin access congestion, and die-per-wafer (DPW) geometric yield equations.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/areareduction.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Area Reduction | CFS Masterclasses">
    <meta property="og:description" content="Optimizing nanometer silicon real estate across standard cell architectures to full-chip physical floorplanning: track height scaling from 12T to 3T CFETs, contacted poly pitch (CPP), metal pitch routability, cell whitespace minimization, macro packing, pin access congestion, and die-per-wafer (DPW) geometric yield equations.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/areareduction.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php" style="color: #76b900; font-weight: 700;">Area <span class="univ-badge">Active</span></a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Standard Cell Track Height, Routing Density & Die-Per-Wafer Maximization
    </div>
    <h1>Area Reduction</h1>
    <p>Optimizing nanometer silicon real estate across standard cell architectures to full-chip physical floorplanning: track height scaling from 12T to 3T CFETs, contacted poly pitch (CPP), metal pitch routability, cell whitespace minimization, macro packing, pin access congestion, and die-per-wafer (DPW) geometric yield equations.</p>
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

<!-- LEVEL 1: PACKING TRANSISTORS LIKE CITY BUILDINGS -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Packing Transistors Like City Buildings</div>
            <div class="level-subtitle">Discover why shrinking chips makes them cheaper and faster, how transistors live in organized rows, and how engineers pack billions onto a tiny square.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Microscopic City</h3>
                <p>Think of a microchip as a massive city. Instead of roads, there are copper wires. Instead of skyscrapers, there are transistors. The smaller each building is, the more buildings you can fit into the downtown area!</p>
                <p>If a chip is half as big, you can print twice as many chips on the same silicon wafer. This means each chip costs much less to build, allowing smartphones, game consoles, and medical robots to become affordable for everyone.</p>
                <ul>
                    <li><strong>Silicon Footprint:</strong> The physical area of the microchip measured in square millimeters ($mm^2$).</li><li><strong>Die Per Wafer (DPW):</strong> The number of complete chips that fit onto a round 300mm silicon dinner plate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Die Cost} \approx \frac{\text{Wafer Cost}}{\text{Good Dies per Wafer (DPW)}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Standard Cell Library Tracks</h3>
                <p>To make chip design fast, engineers don't draw every transistor by hand. They use pre-designed Lego blocks called <strong>Standard Cells</strong> (NAND gates, inverters, adders).</p>
                <p>These cells are organized into neat horizontal rows like train tracks. The height of each row is measured in 'Tracks'. Early chips used tall 12-Track cells, but modern advanced chips have squished the rows down to 6-Track or even 4-Track cells!</p>
                <ul>
                    <li><strong>Track Height ($T$):</strong> The vertical height of a cell row measured in units of metal wire routing pitch.</li><li><strong>Shorter Tracks = Denser Chips:</strong> A 6T library occupies half the vertical silicon space of a 12T library.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cell Height} = \text{Tracks} \times \text{Metal 2 Pitch} \quad\implies\quad H_{\text{cell}} = 6 \cdot P_{\text{M2}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Whitespace: The Empty Space Puzzle</h3>
                <p>When you pack furniture into a moving truck, you can rarely fill 100% of the space because boxes have odd shapes. The same thing happens inside a chip!</p>
                <p>The empty space between logic cells is called <strong>Whitespace</strong>. Physical design engineers use mathematical placement algorithms to pack cells as tightly as 85% to 90% density, leaving just enough whitespace for wires to squeeze through.</p>
                <ul>
                    <li><strong>Placement Density:</strong> The percentage of active silicon area occupied by standard cells.</li><li><strong>Routing Channels:</strong> Spaces reserved for metal wires connecting inputs and outputs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Core Utilization} = \frac{\sum \text{Cell Area}}{\text{Total Core Area}} \approx 75\%\text{--}88\%$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Area Lab 1</div>
            <div class="lab-title">Standard Cell Track Height & Die Footprint Sandbox</div>
            <div class="lab-subtitle">Adjust library track height (12T to 4T) and gate count to observe die footprint contraction and die-per-wafer scaling.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Library Track Height</span><span class="ctrl-val" id="are1_tracks_val">6T</span></div>
                    <input type="range" class="ctrl-slider" id="are1_tracks" min="4" max="12" step="1" value="6" oninput="document.getElementById('are1_tracks_val').innerText = this.value + 'T'; updateLab_areareduction_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Count (Millions)</span><span class="ctrl-val" id="are1_gates_val">40 M</span></div>
                    <input type="range" class="ctrl-slider" id="are1_gates" min="10" max="100" step="10" value="40" oninput="document.getElementById('are1_gates_val').innerText = this.value + ' M'; updateLab_areareduction_1();">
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
                <div class="ro-label">Total Die Area</div>
                <div class="ro-val" id="are1_area">18.4 mm²</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Gross Dies Per Wafer</div>
                <div class="ro-val" id="are1_dpw">3,420 Dies</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Area Reduction vs 12T</div>
                <div class="ro-val" id="are1_savings">-50.0% Footprint</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Assessment</div>
            <div class="quiz-title">Area Reduction Basics Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l1_q1">
            <div class="quiz-q-text">Why does shrinking the physical area of a microchip reduce its manufacturing cost?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l1_q1', 0)">A) More dies fit onto each silicon wafer, and smaller dies suffer lower probability of encountering fatal defect particles</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l1_q1', 1)">B) Because small chips are lighter and cost less to mail</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l1_q1', 2)">C) Because small chips use cheaper copper paint</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l1_q1', 3)">D) Because the cleanroom air filters run at lower speed</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l1_q2">
            <div class="quiz-q-text">What does a '6T standard cell library' mean in digital physical design?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l1_q2', 0)">A) The cell row height equals exactly 6 times the minimum metal routing pitch (6 tracks tall)</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l1_q2', 1)">B) The cell contains exactly 6 transistors</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l1_q2', 2)">C) The chip operates at 6 Terahertz</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l1_q2', 3)">D) The cell has 6 electrical inputs</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l1_q3">
            <div class="quiz-q-text">Why can't a chip designer set placement core utilization to 100% (zero whitespace)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l1_q3', 0)">A) Because routing wires need physical track space to connect cell pins, and buffers/decap cells must be inserted later</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l1_q3', 1)">B) Because transistors need room to breathe oxygen</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l1_q3', 2)">C) Because 100% utilization violates cleanroom laws</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l1_q3', 3)">D) Because the EDA software runs out of memory</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Area Reduction Apprentice</h4>
            <p>Conferred for mastering the principles of standard cell track height scaling, placement utilization density, and die-per-wafer economics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsare1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: CPP, METAL PITCH & SCALING BOOSTERS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">CPP, Metal Pitch & Scaling Boosters</div>
            <div class="level-subtitle">Understand Contacted Poly Pitch (CPP), Minimum Metal Pitch (MMP), Single Diffusion Breaks (SDB), and Fin Depopulation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Contacted Poly Pitch (CPP) & Minimum Metal Pitch (MMP)</h3>
                <p>Transistor density is determined by two critical dimensions: the horizontal distance between transistor gates, known as <strong>Contacted Poly Pitch (CPP)</strong>, and the vertical distance between metal wires, known as <strong>Minimum Metal Pitch (MMP)</strong>.</p>
                <p>In a 3nm process, CPP is shrunk to just 45 nanometers, and metal pitch is shrunk to 22 nanometers. Multiplying CPP by MMP gives the fundamental 2D unit cell grid of modern nanotechnology.</p>
                <ul>
                    <li><strong>Contacted Poly Pitch (CPP):</strong> Distance from the center of one gate line to the center of the next adjacent gate line.</li><li><strong>Metal Pitch (MMP):</strong> Center-to-center spacing of the tightest interconnect metal layer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Logic Cell Area} \propto \text{CPP} \times \text{MMP} \times \text{Tracks}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Single Diffusion Breaks (SDB)</h3>
                <p>When two adjacent standard cells live in the same row, their active silicon diffusion areas must be electrically isolated from each other. In older technology nodes, isolation required two dummy gate lines: a <strong>Double Diffusion Break (DDB)</strong>.</p>
                <p>The transition to a <strong>Single Diffusion Break (SDB)</strong> allows cells to be isolated with just one shared dummy gate. This scaling booster alone shrinks standard cell widths by 10% to 15% across the entire library without changing transistor dimensions!</p>
                <ul>
                    <li><strong>DDB:</strong> 2 dummy gates per cell boundary (wastes 2 CPP per cell boundary).</li><li><strong>SDB:</strong> 1 dummy gate shared between neighboring cells (saves 1 CPP per cell).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta W_{\text{cell}} = 1 \cdot \text{CPP} \quad\implies\quad 10\%\text{--}15\% \text{ Standard Cell Area Reduction}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Fin Depopulation: From 3 Fins to 1 Fin</h3>
                <p>In FinFET technology, each transistor's channel width is made of vertical silicon fins. Early 16nm nodes used 3 fins for the NMOS and 3 fins for the PMOS to supply enough electrical current.</p>
                <p>As material science improved fin drive currents, foundries depopulated the cell from 3 fins down to 2 fins, and finally down to 1 single fin! Depopulating fins allows the standard cell track height to collapse from 9T down to 6T.</p>
                <ul>
                    <li><strong>Fin Depopulation:</strong> Reducing the number of parallel fins per transistor while maintaining drive current.</li><li><strong>Track Reduction:</strong> 2-fin cells enable 7.5T libraries; 1-fin cells enable 5T and 6T ultra-high-density libraries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$H_{\text{cell}} = (N_{\text{fins, P}} + N_{\text{fins, N}}) \cdot P_{\text{fin}} + H_{\text{isolation}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Area Lab 2</div>
            <div class="lab-title">CPP, MMP & Scaling Booster Density Calculator</div>
            <div class="lab-subtitle">Vary CPP, Metal Pitch, and Diffusion Break architecture to observe logic transistor density per square millimeter.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contacted Poly Pitch (nm)</span><span class="ctrl-val" id="are2_cpp_val">48 nm</span></div>
                    <input type="range" class="ctrl-slider" id="are2_cpp" min="40" max="90" step="5" value="48" oninput="document.getElementById('are2_cpp_val').innerText = this.value + ' nm'; updateLab_areareduction_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Minimum Metal Pitch (nm)</span><span class="ctrl-val" id="are2_mmp_val">24 nm</span></div>
                    <input type="range" class="ctrl-slider" id="are2_mmp" min="20" max="60" step="2" value="24" oninput="document.getElementById('are2_mmp_val').innerText = this.value + ' nm'; updateLab_areareduction_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Diffusion Break Architecture</span><span class="ctrl-val" id="are2_sdb_val">2 (1=DDB, 2=SDB)</span></div>
                    <input type="range" class="ctrl-slider" id="are2_sdb" min="1" max="2" step="1" value="2" oninput="document.getElementById('are2_sdb_val').innerText = this.value + ' (1=DDB, 2=SDB)'; updateLab_areareduction_2();">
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
                <div class="ro-label">NAND2 Density (MTr/mm²)</div>
                <div class="ro-val" id="are2_density">188.5 MTr/mm²</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Standard Cell Footprint</div>
                <div class="ro-val" id="are2_cell_area">0.021 µm²</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Foundry Node Equivalent</div>
                <div class="ro-val" id="are2_node_class">3nm Foundry Class</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Assessment</div>
            <div class="quiz-title">Scaling Boosters Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l2_q1">
            <div class="quiz-q-text">What is the primary advantage of Single Diffusion Break (SDB) over Double Diffusion Break (DDB)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l2_q1', 0)">A) It eliminates one dummy gate pitch per cell boundary, reducing cell width by 10% to 15%</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l2_q1', 1)">B) It increases chip operating voltage</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l2_q1', 2)">C) It replaces silicon with gallium nitride</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l2_q1', 3)">D) It doubles the number of input pins</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l2_q2">
            <div class="quiz-q-text">How did 'Fin Depopulation' allow chip designers to shrink standard cell track heights from 9T to 6T?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l2_q2', 0)">A) By reducing the number of parallel fins per transistor from 3 or 2 down to 1 taller, higher-current fin</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l2_q2', 1)">B) By removing all fins and going back to flat planar transistors</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l2_q2', 2)">C) By using plastic fins instead of silicon</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l2_q2', 3)">D) By turning off the fins on weekends</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l2_q3">
            <div class="quiz-q-text">What metric defines the fundamental 2D grid pitch of a standard cell library?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l2_q3', 0)">A) Contacted Poly Pitch (CPP) × Minimum Metal Pitch (MMP)</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l2_q3', 1)">B) Wafer diameter × Die height</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l2_q3', 2)">C) Supply voltage × Clock frequency</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l2_q3', 3)">D) Package pin count × Wire bond length</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Standard Cell Scaling Specialist</h4>
            <p>Conferred for competence in Contacted Poly Pitch (CPP), Minimum Metal Pitch (MMP), Single Diffusion Break (SDB) scaling boosters, and fin depopulation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsare2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: MACRO FLOORPLANNING & MEMORY PLACEMENT PACKING -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Macro Floorplanning & Memory Placement Packing</div>
            <div class="level-subtitle">Master the art of floorplanning: placing giant SRAM blocks, managing routing halos, preventing channel congestion, and flyline optimization.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Dominance of SRAM in Modern SoCs</h3>
                <p>In modern AI and mobile chips, standard logic gates only occupy 30% to 40% of the die. The remaining 60% to 70% of the silicon area is covered with massive <strong>Embedded SRAM Macros</strong> for L2/L3 caches and neural network weight buffers!</p>
                <p>SRAM memory cells have strict lithographic design rules: they cannot be sliced into random shapes; they come as large, rigid rectangular blocks. Placing hundreds of these memory blocks correctly is the single most important decision in physical floorplanning.</p>
                <ul>
                    <li><strong>SRAM Real Estate:</strong> Typically dominates over 60% of total SoC die area.</li><li><strong>Aspect Ratio Matching:</strong> Choosing tall vs wide SRAM aspect ratios to fit the chip package cavity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Die Area} = \text{Area}_{\text{Logic}} + \sum \text{Area}_{\text{SRAM Macros}} + \text{Area}_{\text{Analog/PHY}} + \text{Area}_{\text{Halo/Whitespace}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Keep-Out Halos & Channel Congestion</h3>
                <p>You cannot place standard logic gates right against the edge of a giant SRAM block. The memory block requires power rings and pin access channels.</p>
                <p>Engineers place <strong>Keep-Out Halos</strong> around every macro. If the channels between adjacent macros are too narrow (e.g. less than 15 micrometers), metal routing wires bottleneck into a traffic jam, causing disastrous Design Rule Checking (DRC) routing shorts.</p>
                <ul>
                    <li><strong>Macro Halos:</strong> Blockage zones surrounding SRAMs to prevent cell placement and reserve routing tracks.</li><li><strong>Channel Width Rule:</strong> Minimum spacing between macros to ensure clean multi-layer bus routing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$W_{\text{channel}} \ge \frac{N_{\text{nets}} \cdot P_{\text{wire}}}{\text{Routing Layers}} + W_{\text{power\_stripe}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Flyline Wirelength Minimization (HPWL)</h3>
                <p>When arranging macros on a floorplan, physical design tools display imaginary rubber bands connecting pins to their destinations: these are <strong>Flylines</strong>.</p>
                <p>Placement algorithms minimize the <strong>Half-Perimeter Wire Length (HPWL)</strong> of these flylines. Keeping connected blocks close together minimizes wire lengths, directly reducing signal propagation delay and wire routing congestion.</p>
                <ul>
                    <li><strong>HPWL Formula:</strong> Half-perimeter of the minimum bounding box enclosing all connected pins.</li><li><strong>Edge Alignment:</strong> Grouping SRAM macros along the die periphery keeps the central core clear for logic routing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{HPWL} = (X_{\text{max}} - X_{\text{min}}) + (Y_{\text{max}} - Y_{\text{min}})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Area Lab 3</div>
            <div class="lab-title">Macro Floorplan Packing & Congestion Sandbox</div>
            <div class="lab-subtitle">Arrange SRAM macros on a silicon floorplan, adjust routing halos, and monitor Half-Perimeter Wire Length (HPWL) and channel congestion.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>SRAM Macro Count</span><span class="ctrl-val" id="are3_num_macros_val">32 blocks</span></div>
                    <input type="range" class="ctrl-slider" id="are3_num_macros" min="8" max="64" step="8" value="32" oninput="document.getElementById('are3_num_macros_val').innerText = this.value + ' blocks'; updateLab_areareduction_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Macro Halo Width (µm)</span><span class="ctrl-val" id="are3_halo_val">15 µm</span></div>
                    <input type="range" class="ctrl-slider" id="are3_halo" min="5" max="30" step="5" value="15" oninput="document.getElementById('are3_halo_val').innerText = this.value + ' µm'; updateLab_areareduction_3();">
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
                <div class="ro-label">Total Estimated HPWL</div>
                <div class="ro-val" id="are3_hpwl">42.8 Meters</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Channel Routing Congestion</div>
                <div class="ro-val" id="are3_congestion">74.5% Peak</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Floorplan Feasibility</div>
                <div class="ro-val" id="are3_status">ROUTABLE (No DRC Shorts)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Assessment</div>
            <div class="quiz-title">Floorplanning & Macro Packing Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l3_q1">
            <div class="quiz-q-text">Why do physical design engineers typically pack large SRAM macros along the outer periphery of the chip rather than scattered in the center?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l3_q1', 0)">A) To leave a contiguous, unfragmented central core area for standard cell logic placement and dense multi-layer wire routing</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l3_q1', 1)">B) Because SRAMs need to look out the cleanroom window</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l3_q1', 2)">C) Because memory runs cooler when placed near the die edge</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l3_q1', 3)">D) Because the packaging wire bonds can only connect to memories</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l3_q2">
            <div class="quiz-q-text">What is the Half-Perimeter Wire Length (HPWL) metric used for in placement algorithms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l3_q2', 0)">A) As a fast, computationally efficient proxy for the total routed wirelength of a net</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l3_q2', 1)">B) To measure the perimeter of the silicon wafer</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l3_q2', 2)">C) To calculate the resistance of the ground rail</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l3_q2', 3)">D) To calculate the speed of the cooling fan</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l3_q3">
            <div class="quiz-q-text">What happens if the channel width between two adjacent SRAM macros is engineered too narrow?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l3_q3', 0)">A) Metal routing tracks become over-congested, causing DRC shorts, timing violations, and route failures</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l3_q3', 1)">B) The memory contents get erased by electrostatic charge</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l3_q3', 2)">C) The supply voltage jumps to 100V</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l3_q3', 3)">D) The silicon substrate cracks immediately</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Floorplanning & Memory Packing Architect</h4>
            <p>Conferred for mastering macro floorplanning, keep-out halo channel rules, Half-Perimeter Wire Length (HPWL) minimization, and SRAM placement density.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsare3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: DIE-PER-WAFER (DPW) GEOMETRY & MURPHY YIELD MODELING -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • College BS</div>
            <div class="level-title">Die-Per-Wafer (DPW) Geometry & Murphy Yield Modeling</div>
            <div class="level-subtitle">Derive geometric die count formulas on round wafers, edge exclusion loss, Murphy and Poisson defect density yield modeling.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Die-Per-Wafer (DPW) Analytical Geometry</h3>
                <p>Silicon wafers are perfectly round discs (standard diameter $d = 300\text{ mm}$), but microchips are rectangular dies. Because squares do not tile perfectly into a circle, many dies around the wafer rim are chopped off and wasted.</p>
                <p>The total number of complete dies that fit onto a wafer is given by the classic geometric formula: total wafer area divided by die area, minus an edge perimeter penalty term that accounts for partial edge dies.</p>
                <ul>
                    <li><strong>Gross Die Formula:</strong> $\text{DPW} = \frac{\pi d^2}{4 A_{\text{die}}} - \frac{\pi d}{\sqrt{2 A_{\text{die}}}} - \text{Edge Loss}$.</li><li><strong>Edge Exclusion:</strong> The outermost 2 to 3 millimeters of the wafer cannot be used due to robotic handling clamps.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DPW} = \frac{\pi (d - 2 \cdot W_{\text{edge}})^2}{4 A_{\text{die}}} - \frac{\pi (d - 2 \cdot W_{\text{edge}})}{\sqrt{2 A_{\text{die}}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Murphy & Seeds Defect Yield Models</h3>
                <p>Not every die on a wafer works! Random microscopic particles fall from cleanroom equipment and land on the wafer. If a defect particle lands on an active gate, the entire die is dead.</p>
                <p>C.T. Seeds and B.T. Murphy derived statistical yield equations relating defect density ($D_0$, defects per $cm^2$) and die area ($A$). Because the probability of zero defects drops exponentially with die area, doubling a chip's area cuts its yield by much more than half!</p>
                <ul>
                    <li><strong>Poisson Yield Model:</strong> $Y = e^{-A \cdot D_0}$ (assumes uniform random defect distribution).</li><li><strong>Murphy Yield Model:</strong> Accounts for non-uniform defect clustering across the wafer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Y_{\text{Murphy}} = \left(\frac{1 - e^{-A \cdot D_0}}{A \cdot D_0}\right)^2 \quad\implies\quad \text{Yield drops exponentially with Area}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>The Quadratic Cost of Silicon Area</h3>
                <p>If you increase a chip's area by 2x, does its manufacturing cost double? No—it quadruples! Why?</p>
                <p>First, doubling die area cuts the gross dies per wafer by half ($DPW \propto 1/A$). Second, doubling die area cuts the percentage of good working dies (yield $Y \propto e^{-A D_0}$). The cost per good die scales <strong>quadratically with area ($Cost \propto A^2$)</strong>!</p>
                <ul>
                    <li><strong>Net Good Dies:</strong> $\text{Good DPW} = \text{Gross DPW} \times Y_{\text{Murphy}}$.</li><li><strong>Area Sensitivity:</strong> A 10% reduction in die area yields a 20% to 25% reduction in unit silicon cost.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost per Good Die} = \frac{\text{Wafer Fab Cost}}{\text{DPW} \times Y_{\text{Murphy}}(A, D_0)} \propto A_{\text{die}}^2$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Area Lab 4</div>
            <div class="lab-title">Die-Per-Wafer (DPW) & Murphy Yield Cost Sandbox</div>
            <div class="lab-subtitle">Simulate 300mm wafer dicing geometry, adjust defect density D0 and die dimensions, and observe good dies per wafer and cost scaling.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Die Width (mm)</span><span class="ctrl-val" id="are4_die_x_val">12.0 mm</span></div>
                    <input type="range" class="ctrl-slider" id="are4_die_x" min="6.0" max="25.0" step="1.0" value="12.0" oninput="document.getElementById('are4_die_x_val').innerText = this.value + ' mm'; updateLab_areareduction_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Die Height (mm)</span><span class="ctrl-val" id="are4_die_y_val">12.0 mm</span></div>
                    <input type="range" class="ctrl-slider" id="are4_die_y" min="6.0" max="25.0" step="1.0" value="12.0" oninput="document.getElementById('are4_die_y_val').innerText = this.value + ' mm'; updateLab_areareduction_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Defect Density ($D_0$ per cm²)</span><span class="ctrl-val" id="are4_d0_val">0.1 /cm²</span></div>
                    <input type="range" class="ctrl-slider" id="are4_d0" min="0.05" max="0.5" step="0.05" value="0.1" oninput="document.getElementById('are4_d0_val').innerText = this.value + ' /cm²'; updateLab_areareduction_4();">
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
                <div class="ro-label">Gross Dies Per Wafer</div>
                <div class="ro-val" id="are4_gross_dpw">428 Dies</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Murphy Defect Yield</div>
                <div class="ro-val" id="are4_yield">86.5%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Good Working Dies</div>
                <div class="ro-val" id="are4_good_dpw">370 Net Dies</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Assessment</div>
            <div class="quiz-title">DPW & Yield Modeling Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l4_q1">
            <div class="quiz-q-text">Why does doubling the physical area of a microchip increase its unit cost by roughly 4x rather than 2x?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l4_q1', 0)">A) Because doubling area cuts gross dies per wafer by half AND simultaneously degrades defect yield, compounding into a quadratic cost increase</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l4_q1', 1)">B) Because the packaging company doubles their profit margin</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l4_q1', 2)">C) Because larger chips require double the testing software licenses</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l4_q1', 3)">D) Because silicon wafers shrink when heated</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l4_q2">
            <div class="quiz-q-text">In the analytical Die-Per-Wafer (DPW) formula, what physical phenomenon does the second term (-pi*d / sqrt(2*A)) represent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l4_q2', 0)">A) The partial, incomplete dies wasted along the circular perimeter of the wafer</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l4_q2', 1)">B) The thickness of the diamond slicing saw blade</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l4_q2', 2)">C) The thermal expansion of the silicon ingot</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l4_q2', 3)">D) The curvature of the Earth</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l4_q3">
            <div class="quiz-q-text">What does a defect density D0 of 0.1 defects/cm² mean in semiconductor manufacturing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l4_q3', 0)">A) On average, there is one killer particulate defect for every 10 square centimeters of processed wafer surface</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l4_q3', 1)">B) 10% of the transistors are defective</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l4_q3', 2)">C) Every wafer has exactly 0.1 defects</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l4_q3', 3)">D) The chip fails after 10 hours of operation</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bachelor of Silicon Area & Yield Economics</h4>
            <p>Conferred for rigorous derivation of Die-Per-Wafer geometry, Murphy yield modeling, and the quadratic cost of silicon real estate.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsare4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: PIN ACCESS DENSITY & ROUTING TRACK CONGESTION -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's MS</div>
            <div class="level-title">Pin Access Density & Routing Track Congestion</div>
            <div class="level-subtitle">Solve sub-20nm routing challenges: colored pin access feasibility, M1/M2 routing track exhaustion, and EUV stochastic bridge prevention.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>The Pin Access Crisis in 6T and 5T Cells</h3>
                <p>When a standard cell is squished down to 5 or 6 tracks tall, the input and output pins on Metal 1 (M1) are crammed into a space barely 100 nanometers wide. Placing a via from Metal 2 (M2) onto an M1 pin without violating design rules becomes mathematically difficult.</p>
                <p>This is the <strong>Pin Access Crisis</strong>. If a cell has 4 inputs and 1 output, but only 3 feasible via locations that don't short to neighboring wires, the router is physically trapped! Physical synthesis tools deploy pin access checking during cell placement.</p>
                <ul>
                    <li><strong>Pin Accessibility Score:</strong> The number of legal, non-conflicting via drop locations per pin.</li><li><strong>Line-End Shorting:</strong> Tip-to-tip and tip-to-side spacing rules prohibiting nearby via placement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Legal Via Positions}: N_{\text{vias}} = \sum_{\text{tracks}} \mathbb{I}(\text{DRC\_clean}(x, y))$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Multi-Patterning Self-Aligned Quadruple Patterning (SAQP)</h3>
                <p>In sub-7nm nodes, optical EUV scanners cannot resolve metal pitches below 30nm in a single exposure. Foundries use <strong>Self-Aligned Quadruple Patterning (SAQP)</strong>: depositing atomic spacers on mandrel lines to multiply track density by 4x.</p>
                <p>However, SAQP enforces strict 1D unidirectional routing: wires on layer M1 can ONLY run horizontally; wires on M2 can ONLY run vertically. Diagonal jogs and bends are physically impossible without dedicated cut masks!</p>
                <ul>
                    <li><strong>Unidirectional Routing:</strong> Strictly alternating horizontal and vertical metal layers.</li><li><strong>Cut Masks:</strong> Separate EUV lithography steps used to chop continuous spacer lines into discrete wire segments.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{final}} = \frac{P_{\text{mandrel}}}{4} \quad\text{(Self-Aligned Quadruple Patterning)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Congestion-Driven Detailed Placement</h3>
                <p>Modern EDA placement engines (e.g. Synopsys IC Compiler II, Cadence Innovus) don't just minimize wirelength—they predict <strong>Routing Congestion Maps</strong> in real time using Global Routing cell grids (GCells).</p>
                <p>If a GCell requires 45 horizontal routing tracks but only has 40 physical metal tracks available, that region has 112% congestion! The placer automatically inflates cells in that region, spreading them apart to dilute pin density.</p>
                <ul>
                    <li><strong>GCell Overflow:</strong> Demand tracks exceed supply tracks: $\text{Overflow} = \max(0, \text{Demand} - \text{Capacity})$.</li><li><strong>Cell Inflation:</strong> Artificially expanding cell bounding boxes to force placement whitespace into congested hotspots.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Routing Congestion} = \frac{\text{Routing Track Demand}}{\text{Routing Track Supply}} \times 100\%$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Area Lab 5</div>
            <div class="lab-title">Pin Access Density & GCell Routing Congestion Simulator</div>
            <div class="lab-subtitle">Simulate local pin access constraints and global routing track overflow across congested standard cell clusters.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Avg Pins per Standard Cell</span><span class="ctrl-val" id="are5_pins_per_cell_val">5 pins</span></div>
                    <input type="range" class="ctrl-slider" id="are5_pins_per_cell" min="3" max="8" step="1" value="5" oninput="document.getElementById('are5_pins_per_cell_val').innerText = this.value + ' pins'; updateLab_areareduction_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Local Placement Density</span><span class="ctrl-val" id="are5_util_val">85%</span></div>
                    <input type="range" class="ctrl-slider" id="are5_util" min="65" max="95" step="5" value="85" oninput="document.getElementById('are5_util_val').innerText = this.value + '%'; updateLab_areareduction_5();">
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
                <div class="ro-label">Pin Access Accessibility Score</div>
                <div class="ro-val" id="are5_pin_score">2.4 Vias/Pin</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Peak GCell Track Overflow</div>
                <div class="ro-val" id="are5_gcell_overflow">+4 Tracks (Over-Capacity!)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Automated EDA Action</div>
                <div class="ro-val" id="are5_remedy">Cell Inflation Required (+12%)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Assessment</div>
            <div class="quiz-title">Pin Access & Congestion Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l5_q1">
            <div class="quiz-q-text">What is the 'Pin Access Crisis' in sub-7nm standard cell layout?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l5_q1', 0)">A) Standard cells are so compact that physical design rule constraints severely limit legal via placement locations onto cell pins, causing routing failures</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l5_q1', 1)">B) The package pins fall off during soldering</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l5_q1', 2)">C) Software hackers lock the memory pins with passwords</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l5_q1', 3)">D) The lithography scanner runs out of laser gas</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l5_q2">
            <div class="quiz-q-text">How does Self-Aligned Quadruple Patterning (SAQP) constrain routing on low-level metal layers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l5_q2', 0)">A) It strictly mandates unidirectional routing where wires on a given layer can only run parallel in one direction (e.g. horizontal on M1, vertical on M2)</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l5_q2', 1)">B) It requires all wires to be made of gold</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l5_q2', 2)">C) It forbids using any vias between layers</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l5_q2', 3)">D) It limits total chip wirelength to 1 millimeter</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l5_q3">
            <div class="quiz-q-text">What action does an EDA physical synthesis tool take when a Global Routing Cell (GCell) suffers track overflow?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l5_q3', 0)">A) It inflates the bounding boxes of cells in that GCell to force local placement density down and inject routing whitespace</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l5_q3', 1)">B) It deletes the offending transistors permanently</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l5_q3', 2)">C) It increases the chip's clock frequency</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l5_q3', 3)">D) It converts digital signals into analog audio</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Physical Routing & Pin Access Architecture</h4>
            <p>Conferred for advanced expertise in sub-20nm pin accessibility formalisms, SAQP unidirectional routing grids, and congestion-driven cell inflation algorithms.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsare5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: MONOLITHIC 3D CFET & 3-TRACK STANDARD CELLS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • PhD / Post-Doc</div>
            <div class="level-title">Monolithic 3D CFET & 3-Track Standard Cells</div>
            <div class="level-subtitle">Architect the ultimate 3D vertical scaling frontier: Complementary FET (CFET) stacking, 3-Track standard cells, Backside Power Delivery, and buried power rails.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Monolithic Complementary FET (CFET) Revolution</h3>
                <p>For 50 years, CMOS inverters placed the NMOS transistor and PMOS transistor side-by-side horizontally across the silicon surface. This side-by-side arrangement consumes half of the standard cell width purely for N-to-P well isolation!</p>
                <p><strong>Complementary FET (CFET)</strong> breaks this paradigm by physically stacking the nFET directly on top of the pFET in 3D! Monolithic CFET collapses the standard cell footprint by 50%, enabling the transition to <strong>3-Track (3T) Standard Cells</strong>.</p>
                <ul>
                    <li><strong>3D Vertical Stacking:</strong> nFET nanosheets stacked directly above pFET nanosheets.</li><li><strong>Zero Horizontal N-to-P Space:</strong> Eliminates well boundary spacing entirely from the layout plane.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CFET Area} \approx \frac{1}{2} \text{Planar/FinFET Area} \quad\implies\quad \text{Density} \approx 2\times\text{ Boost at Same Node}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Buried Power Rails (BPR) & Backside Power Delivery (BSPDN)</h3>
                <p>In traditional standard cells, the top and bottom routing tracks are occupied by thick $V_{\text{DD}}$ and $V_{\text{SS}}$ power supply lines. In a 6T cell, power rails steal 2 out of the 6 tracks, leaving only 4 tracks for signal routing!</p>
                <p>By embedding power rails deep in the silicon substrate as <strong>Buried Power Rails (BPR)</strong> and supplying them from the back of the wafer (Backside Power Delivery / Intel PowerVia), the frontside standard cell has zero power tracks! All tracks are reclaimed for signal routing.</p>
                <ul>
                    <li><strong>Track Reclaim:</strong> A 4-Track cell with BPR provides the same 4 signal tracks as an older 6T cell.</li><li><strong>Sub-100nm Cell Heights:</strong> Enables standard cell heights below 80 nanometers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{signal tracks}} = N_{\text{total tracks}} - N_{\text{power tracks}} \quad\xrightarrow{\text{BSPDN}}\quad N_{\text{signal tracks}} = N_{\text{total tracks}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>High-Aspect-Ratio Etch & Thermal Conduction in 3D CFET</h3>
                <p>Building monolithic CFET requires etching vertical silicon/silicon-germanium superlattice fins with aspect ratios exceeding 20:1. The gate metal and dielectric must wrap around both the bottom pFET and top nFET with atomic precision.</p>
                <p>Doctoral researchers model the severe thermal bottleneck: because the top nFET is isolated from the silicon substrate by the bottom pFET and middle dielectric, its heat cannot escape easily! Self-heating in monolithic CFETs is 2x higher than FinFETs.</p>
                <ul>
                    <li><strong>Superlattice Selective Etch:</strong> Removing SiGe nanosheets to release dual-tier silicon channels.</li><li><strong>Middle Dielectric Isolation (MDI):</strong> Atomic layer isolation between upper and lower transistor channels.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta T_{\text{top\_channel}} = P_{\text{diss}} \cdot (R_{\text{th, MDI}} + R_{\text{th, bottom}} + R_{\text{th, sub}}) \approx 2 \cdot \Delta T_{\text{FinFET}}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Area Lab 6</div>
            <div class="lab-title">Monolithic CFET 3D Stacking & Track Compression Engine</div>
            <div class="lab-subtitle">Compare 2D GAA nanosheets against 3D Monolithic CFET with Backside Power Delivery to evaluate area scaling and thermal self-heating.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Transistor Architecture</span><span class="ctrl-val" id="are6_arch_val">3 (1=GAA 6T, 2=GAA+BSPDN 5T, 3=CFET 3T)</span></div>
                    <input type="range" class="ctrl-slider" id="are6_arch" min="1" max="3" step="1" value="3" oninput="document.getElementById('are6_arch_val').innerText = this.value + ' (1=GAA 6T, 2=GAA+BSPDN 5T, 3=CFET 3T)'; updateLab_areareduction_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Design Gate Complexity</span><span class="ctrl-val" id="are6_gate_density_val">100 M Gates</span></div>
                    <input type="range" class="ctrl-slider" id="are6_gate_density" min="50" max="200" step="25" value="100" oninput="document.getElementById('are6_gate_density_val').innerText = this.value + ' M Gates'; updateLab_areareduction_6();">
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
                <div class="ro-label">Total Core Footprint</div>
                <div class="ro-val" id="are6_die_area">16.8 mm²</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Area Compression Factor</div>
                <div class="ro-val" id="are6_compression">2.14x Density Gain</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hotspot Self-Heating</div>
                <div class="ro-val" id="are6_self_heat">+24.5 °C (Requires Advanced TIM)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Assessment</div>
            <div class="quiz-title">3D CFET & Backside Power Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l6_q1">
            <div class="quiz-q-text">How does monolithic Complementary FET (CFET) achieve a 50% area reduction compared to standard Gate-All-Around (GAA) nanosheets?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l6_q1', 0)">A) By stacking the nFET directly on top of the pFET vertically, eliminating horizontal N-to-P well boundary isolation entirely</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l6_q1', 1)">B) By operating transistors with light beams instead of electrons</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l6_q1', 2)">C) By eliminating all gate terminals</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l6_q1', 3)">D) By making the silicon wafer twice as thick</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l6_q2">
            <div class="quiz-q-text">How does Backside Power Delivery (BSPDN) enable 3-Track (3T) standard cell scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l6_q2', 0)">A) It relocates VDD and VSS power rails to the back of the wafer, freeing up frontside routing tracks entirely for signal interconnect</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l6_q2', 1)">B) It allows power to be supplied through ambient air</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l6_q2', 2)">C) It cools the chip with liquid nitrogen</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l6_q2', 3)">D) It removes the need for ground connections</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l6_q3">
            <div class="quiz-q-text">What physical challenge is aggravated by vertical CFET 3D stacking compared to standard planar FinFETs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l6_q3', 0)">A) Severe thermal self-heating in the upper channel because heat must conduct through the middle dielectric and bottom transistor to reach the substrate</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l6_q3', 1)">B) The top transistor gets dizzy from high altitude</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l6_q3', 2)">C) The speed of light slows down in the upper layer</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l6_q3', 3)">D) Gravity causes electrons to fall into the lower channel</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of 3D CFET & Nanoscale Density Physics</h4>
            <p>Conferred for pioneering doctoral research in monolithic 3D CFET vertical stacking, 3-track standard cell architectures, and backside power delivery integration.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsare6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: 2.5D/3D CHIPLET DISAGGREGATION & 1 GTR/MM² DENSITY ROADMAPS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">2.5D/3D Chiplet Disaggregation & 1 GTr/mm² Density Roadmaps</div>
            <div class="level-subtitle">Architect 2.5D CoWoS silicon interposers, 3D hybrid bonding (SoIC), die-to-die UCIe links, and the 1-Gigatransistor-per-mm² technology roadmap.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Chiplet Disaggregation & Packaging Economics</h3>
                <p>When a monolithic GPU or AI accelerator approaches the physical reticle limit (roughly $858\text{ mm}^2$), its manufacturing yield plummets to near zero, making monolithic fabrication economically ruinous.</p>
                <p>Distinguished Fellows break the giant monolithic chip into smaller <strong>Chiplets</strong>: splitting high-speed compute cores (manufactured on expensive 3nm silicon) from I/O controllers and memory interfaces (manufactured on cheap, high-yielding 12nm silicon). Disaggregation reclaims billions of dollars in silicon yield economics.</p>
                <ul>
                    <li><strong>Reticle Limit:</strong> Maximum single-exposure area of an optical lithography scanner ($26\text{ mm} \times 33\text{ mm} = 858\text{ mm}^2$).</li><li><strong>Process Node Specialization:</strong> Matching each functional IP block to its most cost-effective manufacturing node.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost}_{\text{chiplets}} = \sum_{i} \text{Cost}_{\text{die}, i} + \text{Cost}_{\text{substrate}} + \text{Cost}_{\text{advanced\_packaging}} \ll \text{Cost}_{\text{giant\_monolithic}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>3D Hybrid Bonding (Cu-Cu Direct Bond) & UCIe</h3>
                <p>Connecting chiplets using standard micro-bumps limits bump pitch to 25 to 40 micrometers, introducing parasitic capacitance ($>20\text{ fF}$) and limiting interconnect density. The frontier of advanced packaging is <strong>Direct Cu-Cu Hybrid Bonding</strong> (TSMC SoIC / Intel Foveros Direct).</p>
                <p>Hybrid bonding polishes copper pads and dielectric oxide to sub-nanometer flatness using CMP, joining them at room temperature with atomic bonding. Hybrid bonding achieves bump pitches below 1 micrometer and pad capacitance under $0.5\text{ fF}$, delivering true monolithic-like interconnect bandwidth ($>10\text{ TB/s/mm}^2$).</p>
                <ul>
                    <li><strong>Sub-Micron Pitch:</strong> Over 1,000,000 3D interconnects per square millimeter of silicon.</li><li><strong>UCIe (Universal Chiplet Interconnect Express):</strong> Open industry standard for die-to-die physical layers and protocols.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bandwidth Density} = \frac{N_{\text{bumps}} \cdot f_{\text{data}}}{A_{\text{interface}}} \ge 10\text{ TB/s/mm}^2 \quad\text{at } <0.1\text{ pJ/bit}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>The 1-Gigatransistor/mm² Roadmap</h3>
                <p>For 50 years, Gordon Moore's law predicted that transistor density would double every two years. Today, combining monolithic CFETs, Backside Power Delivery, 2D Transition Metal Dichalcogenide channels (MoS2), and 3D multi-tier hybrid bonding forms the pathway to <strong>1 Gigatransistor ($10^9$ transistors) per square millimeter</strong>.</p>
                <p>Area reduction is no longer just about printing smaller lines on a flat plane; it is a multidimensional symphony of atomic material synthesis, 3D vertical stacking, advanced packaging, and mathematical floorplan optimization.</p>
                <ul>
                    <li><strong>The GTr Era:</strong> Packing 100 billion transistors into the area of a single postage stamp.</li><li><strong>Heterogeneous 3D Integration:</strong> Stacking SRAM caches directly over compute cores with zero wirelength penalty.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Density}_{\text{3D}} = \text{Density}_{\text{2D}} \times N_{\text{stacked\_tiers}} \ge 10^9\text{ Transistors/mm}^2$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Area Lab 7</div>
            <div class="lab-title">Monolithic vs Chiplet 2.5D/3D Hybrid Bonding TCO Sandbox</div>
            <div class="lab-subtitle">Compare monolithic giant die fabrication against disaggregated chiplets with CoWoS interposers and 3D Cu-Cu hybrid bonding.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Total Active Silicon Area</span><span class="ctrl-val" id="are7_target_area_val">1000 mm²</span></div>
                    <input type="range" class="ctrl-slider" id="are7_target_area" min="600" max="1400" step="100" value="1000" oninput="document.getElementById('are7_target_area_val').innerText = this.value + ' mm²'; updateLab_areareduction_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chiplet Disaggregation</span><span class="ctrl-val" id="are7_num_chiplets_val">4 dies</span></div>
                    <input type="range" class="ctrl-slider" id="are7_num_chiplets" min="1" max="8" step="1" value="4" oninput="document.getElementById('are7_num_chiplets_val').innerText = this.value + ' dies'; updateLab_areareduction_7();">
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
                <div class="ro-label">Monolithic Yielded Cost</div>
                <div class="ro-val" id="are7_mono_cost">$4,850 / Die</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Disaggregated Package Cost</div>
                <div class="ro-val" id="are7_chiplet_cost">$1,420 / Package</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Economic TCO Savings</div>
                <div class="ro-val" id="are7_savings">70.7% Cost Reduction</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Assessment</div>
            <div class="quiz-title">Distinguished Fellow Laureate Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l7_q1">
            <div class="quiz-q-text">Why does disaggregating a massive 900 mm² AI processor into four smaller chiplets dramatically reduce total manufacturing cost?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l7_q1', 0)">A) Smaller dies have vastly higher defect yield according to Murphy's Law, and I/O functions can be offloaded to cheaper legacy nodes</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l7_q1', 1)">B) Because chiplets can be printed on plastic foil</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l7_q1', 2)">C) Because chiplets do not require testing</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l7_q1', 3)">D) Because packaging companies assemble chiplets for free</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l7_q2">
            <div class="quiz-q-text">What physical feature distinguishes 3D Direct Cu-Cu Hybrid Bonding from conventional micro-bump packaging?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l7_q2', 0)">A) Direct atomic bonding of polished copper pads and dielectric oxide with sub-micron pitch and sub-femtodecal capacitance, eliminating solder bumps entirely</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l7_q2', 1)">B) It connects chips using wireless Bluetooth</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l7_q2', 2)">C) It uses glue made of diamond dust</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l7_q2', 3)">D) It requires wire bonds with gold thread</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-areareduction_l7_q3">
            <div class="quiz-q-text">What is the primary technological pillar enabling silicon roadmaps to target 1 Gigatransistor per square millimeter?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('areareduction_l7_q3', 0)">A) 3D Monolithic CFET vertical channel stacking combined with Backside Power Delivery and multi-tier 3D hybrid bonding</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l7_q3', 1)">B) Reverting back to 1970s vacuum tubes</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l7_q3', 2)">C) Increasing the supply voltage to 500V</button>                <button class="quiz-option" onclick="checkQuiz('areareduction_l7_q3', 3)">D) Replacing silicon wafers with wooden discs</button>
            </div>
            <div class="quiz-explanation" id="exp-areareduction_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Silicon Density & Physical Design Fellow</h4>
            <p>Conferred for lifetime contributions across 70 years of silicon area scaling: from standard cell track reduction and SDB boosters to monolithic 3D CFETs and advanced chiplet packaging.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsare7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Silicon Density & Physical Design Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-ARE-L1-00000000-VERIFIED</div>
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
    "areareduction_l1_q1": {
        "correct": 0,
        "exp": "Correct! A smaller die size yields more gross dies per wafer (DPW). Furthermore, yield improves because smaller dies have a lower probability of capturing a random defect particle on the wafer."
    },
    "areareduction_l1_q2": {
        "correct": 0,
        "exp": "Correct! Track height specifies the vertical dimension of the standard cell row measured in minimum metal routing pitches (e.g. Metal 2 tracks)."
    },
    "areareduction_l1_q3": {
        "correct": 0,
        "exp": "Correct! At 100% placement density, there is zero space left for routing wires to access pins without shorts (DRC violations), and zero whitespace for clock tree buffers or decap cells."
    },
    "areareduction_l2_q1": {
        "correct": 0,
        "exp": "Correct! SDB isolates adjacent diffusion regions using a single shared dummy gate rather than two separate dummy gates, reclaiming an entire Contacted Poly Pitch (CPP) of horizontal width."
    },
    "areareduction_l2_q2": {
        "correct": 0,
        "exp": "Correct! As foundries engineered taller fins with higher drive current, fewer parallel fins were needed per transistor. Removing a fin directly reduces the required vertical track height."
    },
    "areareduction_l2_q3": {
        "correct": 0,
        "exp": "Correct! The horizontal unit pitch is CPP, and the vertical unit pitch is MMP. Their product forms the fundamental 2D grid unit of digital VLSI layout."
    },
    "areareduction_l3_q1": {
        "correct": 0,
        "exp": "Correct! Placing rigid memory blocks around the die boundaries leaves a massive, unbroken central area where standard cells can be placed flexibly without being trapped in narrow, congested macro channels."
    },
    "areareduction_l3_q2": {
        "correct": 0,
        "exp": "Correct! HPWL computes (Xmax - Xmin) + (Ymax - Ymin) of all pins on a net. It provides an extremely fast O(N) estimate of wirelength used to guide placement optimizers."
    },
    "areareduction_l3_q3": {
        "correct": 0,
        "exp": "Correct! Narrow macro channels create an interconnect bottleneck where too many signal and power wires compete for too few metal tracks, leading to unresolvable DRC routing shorts."
    },
    "areareduction_l4_q1": {
        "correct": 0,
        "exp": "Correct! Gross dies per wafer scales as 1/Area. Additionally, yield drops exponentially with area according to Murphy's law. Multiplying these factors results in unit cost scaling as roughly Area\u00b2."
    },
    "areareduction_l4_q2": {
        "correct": 0,
        "exp": "Correct! The first term (wafer area / die area) assumes ideal continuous tiling. The second term subtracts the incomplete rectangular dies intercepted by the wafer's circular perimeter boundary."
    },
    "areareduction_l4_q3": {
        "correct": 0,
        "exp": "Correct! D0 = 0.1 /cm\u00b2 means an average of 1 killer defect per 10 cm\u00b2 (1,000 mm\u00b2) of wafer area, representing world-class commercial foundry yield maturity."
    },
    "areareduction_l5_q1": {
        "correct": 0,
        "exp": "Correct! As cell height shrinks to 5T or 6T, pin shapes on M1 become so crowded that landing a via from M2 without violating tip-to-tip or corner-to-corner spacing rules becomes an acute bottleneck."
    },
    "areareduction_l5_q2": {
        "correct": 0,
        "exp": "Correct! SAQP uses sidewall spacer deposition along continuous 1D mandrels. Bends, jogs, and corners cannot be formed by spacers, forcing strict 1D unidirectional tracks chopped by cut masks."
    },
    "areareduction_l5_q3": {
        "correct": 0,
        "exp": "Correct! Cell inflation artificially expands the area of cells in congested hotspots, forcing the placer to spread them out and open up whitespace for routing wires to pass through."
    },
    "areareduction_l6_q1": {
        "correct": 0,
        "exp": "Correct! Traditional CMOS places nFET and pFET side by side with a wide horizontal well isolation zone between them. CFET stacks them vertically in 3D, cutting the standard cell footprint in half."
    },
    "areareduction_l6_q2": {
        "correct": 0,
        "exp": "Correct! Frontside power rails consume 2 full tracks per standard cell. Relocating them to the wafer backside (connecting via through-silicon buried rails) reclaims these tracks, allowing a 3-track cell to provide full routing capacity."
    },
    "areareduction_l6_q3": {
        "correct": 0,
        "exp": "Correct! The upper nFET channel is separated from the silicon substrate by Middle Dielectric Isolation (MDI) oxide and the lower pFET, adding thermal boundary resistances that trap heat and raise channel temperatures."
    },
    "areareduction_l7_q1": {
        "correct": 0,
        "exp": "Correct! A 900 mm\u00b2 die on leading-edge 3nm suffers abysmal yield (<15%). Splitting it into four 225 mm\u00b2 chiplets boosts yield to >80%, and permits non-compute analog/IO to be manufactured on cheap mature nodes."
    },
    "areareduction_l7_q2": {
        "correct": 0,
        "exp": "Correct! Hybrid bonding eliminates solder bumps completely. Extremely flat CMP surfaces of copper and dielectric bond directly at the atomic level, shrinking interconnect pitch from 35 \u00b5m down to <1 \u00b5m."
    },
    "areareduction_l7_q3": {
        "correct": 0,
        "exp": "Correct! Achieving 1 GTr/mm\u00b2 requires moving beyond planar 2D scaling into 3D: monolithic CFET vertical transistor stacking, Backside Power Delivery, and multi-die 3D hybrid bonding."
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
    }
}

// Certificate Data
var certData = {
    "1": {
        "title": "Area Reduction Apprentice",
        "sub": "Level 1 Mastery Badge",
        "desc": "Conferred for mastering the principles of standard cell track height scaling, placement utilization density, and die-per-wafer economics."
    },
    "2": {
        "title": "Standard Cell Scaling Specialist",
        "sub": "Level 2 Mastery Badge",
        "desc": "Conferred for competence in Contacted Poly Pitch (CPP), Minimum Metal Pitch (MMP), Single Diffusion Break (SDB) scaling boosters, and fin depopulation."
    },
    "3": {
        "title": "Floorplanning & Memory Packing Architect",
        "sub": "Level 3 Mastery Badge",
        "desc": "Conferred for mastering macro floorplanning, keep-out halo channel rules, Half-Perimeter Wire Length (HPWL) minimization, and SRAM placement density."
    },
    "4": {
        "title": "Bachelor of Silicon Area & Yield Economics",
        "sub": "Level 4 Mastery Badge",
        "desc": "Conferred for rigorous derivation of Die-Per-Wafer geometry, Murphy yield modeling, and the quadratic cost of silicon real estate."
    },
    "5": {
        "title": "Master of Physical Routing & Pin Access Architecture",
        "sub": "Level 5 Mastery Badge",
        "desc": "Conferred for advanced expertise in sub-20nm pin accessibility formalisms, SAQP unidirectional routing grids, and congestion-driven cell inflation algorithms."
    },
    "6": {
        "title": "Doctor of 3D CFET & Nanoscale Density Physics",
        "sub": "Level 6 Mastery Badge",
        "desc": "Conferred for pioneering doctoral research in monolithic 3D CFET vertical stacking, 3-track standard cell architectures, and backside power delivery integration."
    },
    "7": {
        "title": "Distinguished Silicon Density & Physical Design Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime contributions across 70 years of silicon area scaling: from standard cell track reduction and SDB boosters to monolithic 3D CFETs and advanced chiplet packaging."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsare' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-ARE-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_areareduction_1() {

                    var T = parseInt(document.getElementById('are1_tracks').value);
                    var G = parseFloat(document.getElementById('are1_gates').value);
                    var area_per_gate = (T / 12.0) * 0.92; // um^2
                    var total_mm2 = (G * 1e6 * area_per_gate * 1e-6 / 0.80).toFixed(1); // 80% util
                    var wafer_area = Math.PI * Math.pow(150.0, 2.0); // 300mm wafer
                    var dpw = Math.floor((wafer_area / parseFloat(total_mm2)) * 0.88);
                    var saving = (100.0 - (T / 12.0) * 100).toFixed(0);
                    document.getElementById('are1_area').innerText = total_mm2 + " mm²";
                    document.getElementById('are1_dpw').innerText = dpw.toLocaleString() + " Dies";
                    document.getElementById('are1_savings').innerText = "-" + saving + "% Silicon Area";
                    
}
function updateLab_areareduction_2() {

                    var cpp = parseFloat(document.getElementById('are2_cpp').value);
                    var mmp = parseFloat(document.getElementById('are2_mmp').value);
                    var sdb = parseInt(document.getElementById('are2_sdb').value);
                    var tracks = 6.0;
                    var cell_h = tracks * mmp; // nm
                    var cell_w = (sdb === 2 ? 3.0 : 4.0) * cpp; // nm
                    var cell_area_nm2 = cell_h * cell_w;
                    var cell_area_um2 = (cell_area_nm2 * 1e-6).toFixed(3);
                    var mtr_mm2 = (4.0 / (cell_area_nm2 * 1e-12 * 1e6)).toFixed(1); // 4 transistors per NAND2
                    var node_class = mtr_mm2 > 150.0 ? "3nm / 2nm Class" : (mtr_mm2 > 80.0 ? "5nm / 7nm Class" : "10nm / 14nm Class");
                    document.getElementById('are2_density').innerText = mtr_mm2 + " MTr/mm²";
                    document.getElementById('are2_cell_area').innerText = cell_area_um2 + " µm²";
                    document.getElementById('are2_node_class').innerText = node_class;
                    
}
function updateLab_areareduction_3() {

                    var M = parseInt(document.getElementById('are3_num_macros').value);
                    var H = parseFloat(document.getElementById('are3_halo').value);
                    var hpwl = (18.0 + M * 0.75 + (30.0 - H) * 0.25).toFixed(1);
                    var cong = (55.0 + M * 0.5 - (H - 5.0) * 0.8).toFixed(1);
                    var status = parseFloat(cong) <= 85.0 ? "ROUTABLE (Clean DRC)" : "UNROUTABLE (Routing Track Exhaustion!)";
                    document.getElementById('are3_hpwl').innerText = hpwl + " Meters of Wire";
                    document.getElementById('are3_congestion').innerText = cong + "% Max Congestion";
                    document.getElementById('are3_status').innerText = status;
                    
}
function updateLab_areareduction_4() {

                    var x = parseFloat(document.getElementById('are4_die_x').value);
                    var y = parseFloat(document.getElementById('are4_die_y').value);
                    var d0 = parseFloat(document.getElementById('are4_d0').value);
                    var A_die = x * y; // mm^2
                    var A_cm2 = A_die / 100.0;
                    var d = 300.0 - 6.0; // 3mm edge exclusion
                    var gross = Math.floor((Math.PI * Math.pow(d, 2.0) / (4.0 * A_die)) - (Math.PI * d / Math.sqrt(2.0 * A_die)));
                    var AD0 = A_cm2 * d0;
                    var yield_murphy = Math.pow((1.0 - Math.exp(-AD0)) / AD0, 2.0);
                    var good = Math.floor(gross * yield_murphy);
                    document.getElementById('are4_gross_dpw').innerText = gross.toLocaleString() + " Gross Dies";
                    document.getElementById('are4_yield').innerText = (yield_murphy * 100).toFixed(1) + "% Yield";
                    document.getElementById('are4_good_dpw').innerText = good.toLocaleString() + " Net Good Dies";
                    
}
function updateLab_areareduction_5() {

                    var pins = parseInt(document.getElementById('are5_pins_per_cell').value);
                    var util = parseFloat(document.getElementById('are5_util').value);
                    var score = (4.5 - (pins * 0.35) - (util - 65.0) * 0.05).toFixed(1);
                    var tracks_demand = Math.round(pins * (util / 100.0) * 8.5);
                    var tracks_supply = 32;
                    var overflow = tracks_demand - tracks_supply;
                    var overflow_str = overflow > 0 ? "+" + overflow + " Tracks (CONGESTED!)" : overflow + " Tracks (Clean Supply)";
                    var remedy = overflow > 0 ? "Trigger 15% Cell Inflation & Padding" : "Clean Pin Accessibility (Pass)";
                    document.getElementById('are5_pin_score').innerText = score + " Vias / Pin";
                    document.getElementById('are5_gcell_overflow').innerText = overflow_str;
                    document.getElementById('are5_remedy').innerText = remedy;
                    
}
function updateLab_areareduction_6() {

                    var arch = parseInt(document.getElementById('are6_arch').value);
                    var G = parseFloat(document.getElementById('are6_gate_density').value);
                    var factor = 1.0;
                    var name = "Standard GAA (6T)";
                    var d_temp = 12.0;
                    if (arch === 1) { factor = 1.0; name = "GAA 6T Baseline"; d_temp = 12.0; }
                    else if (arch === 2) { factor = 1.35; name = "GAA + BSPDN (5T)"; d_temp = 15.5; }
                    else { factor = 2.15; name = "Monolithic CFET 3D (3T)"; d_temp = 24.5; }
                    var base_area = G * 0.36; // mm^2
                    var comp_area = (base_area / factor).toFixed(1);
                    document.getElementById('are6_die_area').innerText = comp_area + " mm²";
                    document.getElementById('are6_compression').innerText = factor.toFixed(2) + "x (" + name + ")";
                    document.getElementById('are6_self_heat').innerText = "+" + d_temp.toFixed(1) + " °C Self-Heating";
                    
}
function updateLab_areareduction_7() {

                    var A_tot = parseFloat(document.getElementById('are7_target_area').value);
                    var k = parseInt(document.getElementById('are7_num_chiplets').value);
                    // Monolithic cost:
                    var d0 = 0.12;
                    var A_mono_cm2 = A_tot / 100.0;
                    var y_mono = Math.max(0.01, Math.pow((1.0 - Math.exp(-A_mono_cm2 * d0)) / (A_mono_cm2 * d0), 2.0));
                    var gross_mono = Math.floor(65000.0 / A_tot);
                    var good_mono = Math.max(1, Math.floor(gross_mono * y_mono));
                    var c_mono = Math.round(18000.0 / good_mono);
                    // Chiplet cost:
                    var a_sub = A_tot / k;
                    var a_sub_cm2 = a_sub / 100.0;
                    var y_sub = Math.pow((1.0 - Math.exp(-a_sub_cm2 * d0)) / (a_sub_cm2 * d0), 2.0);
                    var gross_sub = Math.floor(65000.0 / a_sub);
                    var good_sub = Math.floor(gross_sub * y_sub);
                    var c_sub_total = k * (18000.0 / good_sub) + (k > 1 ? 350.0 + k * 45.0 : 0.0);
                    var c_chiplet = Math.round(c_sub_total);
                    var saving = (((c_mono - c_chiplet) / c_mono) * 100).toFixed(1);
                    document.getElementById('are7_mono_cost').innerText = "$" + c_mono.toLocaleString() + " / Die";
                    document.getElementById('are7_chiplet_cost').innerText = "$" + c_chiplet.toLocaleString() + " / Pkg";
                    document.getElementById('are7_savings').innerText = saving + "% TCO Savings";
                    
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
    updateLab_areareduction_1();
    updateLab_areareduction_2();
    updateLab_areareduction_3();
    updateLab_areareduction_4();
    updateLab_areareduction_5();
    updateLab_areareduction_6();
    updateLab_areareduction_7();
    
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
