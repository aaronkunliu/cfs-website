<?php
// CFS Automotive Bare Wafer and Wafer Preparation
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Bare Wafer and Wafer Preparation | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Bare Wafer and Wafer Preparation: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring MCZ crystal pulling, COP defect elimination, heavy substrate doping for latchup immunity, SOI bonding, and sub-10nm nanotopography.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autobarewafer.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Bare Wafer and Wafer Preparation | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring MCZ crystal pulling, COP defect elimination, heavy substrate doping for latchup immunity, SOI bonding, and sub-10nm nanotopography.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autobarewafer.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autobarewafer.php" style="color: #76b900; font-weight: 700;">Automotive Bare Wafer and Wafer Preparation <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Substrate Masterclass
    </div>
    <h1>Automotive Bare Wafer and Wafer Preparation</h1>
    <p>7-level masterclass exploring MCZ crystal pulling, COP defect elimination, heavy substrate doping for latchup immunity, SOI bonding, and sub-10nm nanotopography.</p>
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
                <h3>Automotive High-Purity Silicon Ingot Pulling</h3>
                <p>Automotive-grade silicon ingot pulling demands purity levels exceeding standard consumer-electronics silicon, since any metallic or crystallographic defect introduced at this earliest manufacturing stage propagates forward through every subsequent wafer processing step and ultimately into a finished device that must survive the vehicle's full operational lifetime without a field failure traceable back to this original substrate quality.</p>
                <p>This elevated purity requirement is not a fixed, universal constant but scales directly with the specific downstream device's own sensitivity to substrate defects, meaning a safety-critical automotive power device demands a measurably higher ingot purity specification than a less safety-critical automotive logic device, making ingot purity itself a device-specific, risk-calibrated specification rather than a single blanket automotive standard.</p>
                <ul>
                    <li><strong>Early-Stage Purity Propagates Through Every Subsequent Process Step: Automotive-grade ingot pulling demands exceptional purity because any defect introduced at this earliest stage propagates forward through every subsequent process into a finished device that must survive the vehicle's full operational lifetime.</li><li><strong>Purity Requirements Scale With Device-Specific Defect Sensitivity: Ingot purity specifications scale with the specific downstream device's own sensitivity to substrate defects, making purity a device-specific, risk-calibrated specification rather than one single blanket automotive standard.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Purity}_{\text{required}} = f(\text{DeviceSensitivity}, \text{SafetyClassification})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Czochralski (CZ) vs Magnetic CZ (MCZ) Crystals</h3>
                <p>Standard Czochralski crystal growth pulls a silicon ingot from a rotating molten silicon melt, a process whose achievable crystal quality is limited by convective turbulence within the melt itself, while magnetic Czochralski growth applies an external magnetic field specifically to suppress this convective turbulence, a physical intervention that measurably improves crystal uniformity and reduces the oxygen concentration variability the standard CZ process otherwise exhibits.</p>
                <p>This magnetic suppression technique's practical automotive relevance is that the resulting improved oxygen uniformity directly benefits the internal gettering behavior covered later in this masterclass level, since internal gettering's own effectiveness depends on a controlled, predictable oxygen distribution that standard CZ's convective turbulence would otherwise disrupt.</p>
                <ul>
                    <li><strong>Magnetic Field Suppresses Melt Convection to Improve Uniformity: Standard CZ growth is limited by convective turbulence in the melt, while magnetic CZ applies an external field specifically to suppress this turbulence, measurably improving crystal uniformity and reducing oxygen concentration variability.</li><li><strong>Improved Oxygen Uniformity Directly Benefits Internal Gettering: MCZ's improved oxygen uniformity directly benefits internal gettering effectiveness, since gettering depends on a controlled, predictable oxygen distribution that standard CZ's convective turbulence would otherwise disrupt.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{[O_i], MCZ} \ll \sigma_{[O_i], CZ} \;\text{(magnetic suppression reduces oxygen variability)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Wafer Slicing and Edge Grinding for Thermal Shock</h3>
                <p>A wafer sliced from the grown ingot retains sharp, mechanically fragile edges that concentrate thermal stress during subsequent high-temperature process steps, since any sharp geometric feature acts as a stress concentrator where thermally-induced expansion mismatch stress localizes rather than distributing evenly across the wafer's own circular geometry.</p>
                <p>Edge grinding deliberately rounds this sharp slicing edge into a smooth, controlled bevel profile specifically to eliminate this stress-concentration geometry, a mechanical shaping step whose own precision directly determines how much thermal shock resistance the finished wafer substrate actually achieves during the automotive-grade high-temperature processing this masterclass level's later modules depend on.</p>
                <ul>
                    <li><strong>Sharp Sliced Edges Concentrate Thermal Stress: A freshly sliced wafer's sharp edges act as stress concentrators where thermally-induced expansion mismatch stress localizes, rather than distributing evenly across the wafer's circular geometry during subsequent high-temperature processing.</li><li><strong>Edge Grinding Precision Directly Determines Thermal Shock Resistance: Edge grinding rounds the sharp slicing edge into a smooth, controlled bevel specifically to eliminate stress-concentration geometry, with the grinding step's own precision directly determining the wafer's achievable thermal shock resistance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tau_{\text{thermal}} = \frac{1}{2} E \alpha \Delta T_{\text{radial}} \le \tau_{\text{crit}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Bare Wafer and Wafer Preparation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive bare wafer and wafer preparation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Segregation Fraction x</span><span class="ctrl-val" id="autobarewafer_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autobarewafer_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autobarewafer_l1_c1_val').innerText = this.value + ' %'; updateLab_autobarewafer_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autobarewafer_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autobarewafer_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autobarewafer_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autobarewafer_1();">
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
                <div class="ro-label">Dopant Uniformity Margin (%)</div>
                <div class="ro-val" id="autobarewafer_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autobarewafer_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autobarewafer_l1_q1">
            <div class="quiz-q-text">In Automotive Bare Wafer and Wafer Preparation, what is the primary physical objective of Automotive High-Purity Silicon Ingot Pulling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l1_q1', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline automotive high-purity silicon ingot pulling</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l1_q1', 1)">B) Establishing precise physical dimensions, baseline material properties, and defect-free execution for automotive high-purity silicon ingot pulling</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l1_q1', 2)">C) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l1_q1', 3)">D) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobarewafer_l1_q2">
            <div class="quiz-q-text">What is the core operational principle of the Czochralski (CZ) crystal pulling method?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l1_q2', 0)">A) Pouring molten silicon into cooled graphite ingot molds to solidify polycrystalline blocks</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l1_q2', 1)">B) Passing an RF induction heating coil along a solid silicon rod to sweep molten zones</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l1_q2', 2)">C) Condensing gaseous silane onto cooled quartz plates at atmospheric pressure</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l1_q2', 3)">D) Dipping an oriented single-crystal seed into molten silicon at ~1420°C and slowly pulling and rotating it to freeze a dislocation-free single crystal ingot</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobarewafer_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Wafer Slicing and Edge Grinding for Thermal Shock essential to establishing baseline wafer functionality in Automotive Bare Wafer and Wafer Preparation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l1_q3', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline wafer slicing and edge grinding for thermal shock</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l1_q3', 1)">B) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l1_q3', 2)">C) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l1_q3', 3)">D) Establishing precise physical dimensions, baseline material properties, and defect-free execution for wafer slicing and edge grinding for thermal shock</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Bare Wafer and Wafer Preparation Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Bare Wafer and Wafer Preparation at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosub911_name" placeholder="Enter your full name">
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
                <h3>Crystal-Originated Particles (COP) & Void Elimination</h3>
                <p>Crystal-originated particles are vacancy-type point defect clusters that agglomerate during ingot cooling into microscopic voids embedded within the crystal lattice, defects that originate from the crystal growth process itself rather than from any subsequent contamination, making COP elimination a crystal-growth-stage concern distinct from the particle contamination control covered elsewhere in this masterclass level.</p>
                <p>Automotive substrate specifications require COP density and size to fall below thresholds substantially tighter than consumer-grade specifications, since a COP void intersecting an active transistor's own critical dimension can produce a latent device defect that passes initial electrical test but fails later in the field, precisely the kind of latent failure mode automotive functional safety standards specifically require substrates to be screened against.</p>
                <ul>
                    <li><strong>COP Voids Originate From Crystal Growth, Not Contamination: Crystal-originated particles are vacancy-type defect clusters that agglomerate during ingot cooling into microscopic voids, originating from the crystal growth process itself rather than from any subsequent contamination source.</li><li><strong>Tighter Automotive COP Thresholds Guard Against Latent Field Failures: Automotive substrate COP thresholds are substantially tighter than consumer-grade specifications since a COP void intersecting a transistor's critical dimension can produce a latent defect that passes initial test but fails later in the field.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{COP}} \lt N_{\text{COP, automotive threshold}} \ll N_{\text{COP, consumer threshold}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Interstitial Oxygen ([Oi]) Control & Internal Gettering</h3>
                <p>Interstitial oxygen atoms incorporated into the silicon lattice during crystal growth form the raw material for internal gettering, a controlled precipitation of bulk micro-defects deep within the wafer's interior that deliberately traps metallic contaminants away from the active device region near the wafer surface, converting an otherwise uncontrolled contamination risk into a managed, beneficial defect structure.</p>
                <p>Achieving effective internal gettering requires precisely controlling the interstitial oxygen concentration within a specific target window, since too little oxygen fails to nucleate sufficient gettering sites while too much oxygen risks forming oxygen-related defects that themselves degrade device performance, making oxygen control a genuine optimization problem rather than a simple maximize-or-minimize target.</p>
                <ul>
                    <li><strong>Internal Gettering Deliberately Traps Contaminants Away From Active Devices: Interstitial oxygen forms the raw material for internal gettering, a controlled bulk precipitation deep within the wafer that deliberately traps metallic contaminants away from the active device region near the surface.</li><li><strong>Oxygen Concentration Must Hit a Precise Target Window: Effective gettering requires oxygen concentration within a specific target window, since too little fails to nucleate sufficient gettering sites while too much risks forming performance-degrading oxygen-related defects, making this a genuine optimization problem.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BMD Density } N_{\text{BMD}} \propto [O_i]^n \exp\left(-\frac{\Delta G^*}{k_B T}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Wafer Geometry (TTV, Bow, Warp) Under Thermal Cycles</h3>
                <p>Total thickness variation, bow, and warp each quantify a distinct aspect of a wafer's own geometric non-uniformity, thickness variation across the wafer's surface, overall curvature in one direction, and more complex multi-directional distortion respectively, three related but genuinely distinct geometric specifications a substrate must meet since each affects downstream lithography and bonding processes differently.</p>
                <p>Automotive qualification specifically requires these geometric specifications to hold not only at the substrate's initial, as-received condition but also after simulated thermal cycling representative of the vehicle's full temperature excursion range, since a wafer meeting geometric specifications only at room temperature provides no actual assurance the geometry remains acceptable once the finished device experiences real automotive thermal cycling in the field.</p>
                <ul>
                    <li><strong>TTV, Bow, and Warp Each Quantify a Distinct Geometric Aspect: Total thickness variation, bow, and warp quantify thickness non-uniformity, single-direction curvature, and multi-directional distortion respectively, three distinct specifications affecting downstream lithography and bonding processes differently.</li><li><strong>Automotive Geometry Specs Must Hold After Thermal Cycling, Not Just Initially: Automotive qualification requires geometric specifications to hold after simulated thermal cycling representative of the vehicle's temperature range, since meeting specs only at room temperature provides no assurance geometry remains acceptable in the field.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TTV}(T) \le \text{TTV}_{\text{spec}} \;\forall T \in \text{automotive thermal cycle range}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Bare Wafer and Wafer Preparation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive bare wafer and wafer preparation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Oxygen Concentration [Oi] (10¹⁷ cm⁻³)</span><span class="ctrl-val" id="autobarewafer_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autobarewafer_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autobarewafer_l2_c1_val').innerText = this.value + ' %'; updateLab_autobarewafer_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autobarewafer_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autobarewafer_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autobarewafer_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autobarewafer_2();">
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
                <div class="ro-label">Bulk Micro-Defect Density (cm⁻³)</div>
                <div class="ro-val" id="autobarewafer_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autobarewafer_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autobarewafer_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in Automotive Bare Wafer and Wafer Preparation, which parameter window is critical when executing Crystal-Originated Particles (COP) & Void Elimination?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l2_q1', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l2_q1', 1)">B) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l2_q1', 2)">C) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for crystal-originated particles (cop) & void elimination</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l2_q1', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobarewafer_l2_q2">
            <div class="quiz-q-text">What is the primary function of a Non-Evaporable Getter (NEG) thin film inside a hermetically sealed MEMS cavity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l2_q2', 0)">A) Emitting radioactive particles that calibrate the sensor's internal electrostatic self-test circuitry</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l2_q2', 1)">B) Chemisorbing outgassed residual gases (H2, H2O, CO, CO2, N2) following wafer bonding to maintain ultra-high vacuum (&lt;0.01 mbar) and preserve high mechanical Q-factor over 10+ years</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l2_q2', 2)">C) Acting as an electrical heating filament that maintains cavity temperature at constant 100°C</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l2_q2', 3)">D) Conducting RF power through the package lid to charge internal storage batteries</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobarewafer_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during Wafer Geometry (TTV, Bow, Warp) Under Thermal Cycles to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l2_q3', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l2_q3', 1)">B) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l2_q3', 2)">C) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l2_q3', 3)">D) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for wafer geometry (ttv, bow, warp) under thermal cycles</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Bare Wafer and Wafer Preparation Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Bare Wafer and Wafer Preparation at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosub912_name" placeholder="Enter your full name">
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
                <h3>Double-Side Polishing (DSP) & Nanotopography</h3>
                <p>Double-side polishing simultaneously planarizes both faces of the wafer in a single integrated process, achieving better overall flatness and thickness uniformity than sequentially polishing one side at a time, since simultaneous processing avoids the stress-relief distortion that can occur between sequential single-side polishing steps.</p>
                <p>Nanotopography, the wafer surface's own sub-nanometer-scale height variation across a localized region too fine for ordinary flatness metrics to capture, becomes a genuine automotive concern specifically because this fine-scale surface roughness can interfere with the precision die bonding and advanced packaging processes a modern automotive compute die requires, making nanotopography control a downstream-packaging-driven, not merely a cosmetic, specification.</p>
                <ul>
                    <li><strong>Simultaneous DSP Avoids Sequential Stress-Relief Distortion: Double-side polishing planarizes both wafer faces simultaneously, achieving better flatness and uniformity than sequential single-side polishing, since simultaneous processing avoids the stress-relief distortion occurring between sequential steps.</li><li><strong>Nanotopography Control Is Driven by Advanced Packaging Requirements: Nanotopography, sub-nanometer surface height variation too fine for ordinary flatness metrics, becomes a concern because it can interfere with precision die bonding and advanced packaging, making its control a downstream-packaging-driven specification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Nanotopography } Z_{\text{pv}} \le 10 \text{ nm over 2mm site}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Heavy Doping (P++, N++) Substrates for Latchup Suppression</h3>
                <p>A heavily doped P-plus-plus or N-plus-plus substrate provides a low-resistance bulk path that rapidly dissipates any parasitic current spike before it can sustain the positive feedback loop underlying CMOS latchup, a destructive, self-sustaining high-current state that a lightly doped substrate's higher resistance would instead allow to persist and potentially damage the device permanently.</p>
                <p>Automotive power management and high-current driver circuits, which inherently generate larger parasitic current spikes during normal switching operation than low-power logic circuits do, specifically require this heavily doped substrate's enhanced latchup immunity, making heavy doping substrate selection a direct consequence of the specific circuit application's own current-switching profile rather than a universal default substrate choice.</p>
                <ul>
                    <li><strong>Low Substrate Resistance Rapidly Dissipates Latchup-Triggering Current: A heavily doped substrate provides a low-resistance bulk path that rapidly dissipates parasitic current spikes before they can sustain the positive feedback loop underlying destructive CMOS latchup, unlike a lightly doped substrate's higher resistance.</li><li><strong>Heavy Doping Is Driven by the Circuit's Own Current-Switching Profile: Automotive power management and high-current driver circuits, which generate larger parasitic current spikes than low-power logic, specifically require heavy doping's latchup immunity, making substrate choice a consequence of the application's own switching profile.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{substrate, heavy doped}} \ll R_{\text{substrate, light doped}} \Rightarrow \text{faster latchup current dissipation}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Edge Exclusion (&lt;1 mm) & Bevel Polishing</h3>
                <p>An edge exclusion zone defines the outermost ring of the wafer, less than one millimeter wide, that is deliberately excluded from active device fabrication because this extreme-edge region inherently experiences process non-uniformity, uneven film deposition, incomplete lithography exposure, that would otherwise produce unreliable devices if active circuitry were placed there.</p>
                <p>Bevel polishing of this excluded edge region nonetheless matters for automotive qualification even though no active devices reside there, since an improperly polished bevel can generate particles during subsequent handling that migrate inward and contaminate the active device region the edge exclusion zone was specifically designed to protect.</p>
                <ul>
                    <li><strong>Edge Exclusion Protects Against Inherent Edge-Region Process Non-Uniformity: The edge exclusion zone excludes the outermost sub-millimeter wafer ring from active device fabrication because this extreme-edge region inherently experiences process non-uniformity that would produce unreliable devices if active circuitry were placed there.</li><li><strong>Bevel Polishing Prevents Edge-Generated Particles From Migrating Inward: Bevel polishing of the excluded edge matters because an improperly polished bevel can generate particles during handling that migrate inward and contaminate the active device region the exclusion zone was specifically designed to protect.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EdgeExclusion} = 1 \text{ mm}, \quad \text{BevelRoughness} \le \text{spec to prevent particle generation}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Bare Wafer and Wafer Preparation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive bare wafer and wafer preparation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Polishing Slurry Pressure (psi)</span><span class="ctrl-val" id="autobarewafer_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autobarewafer_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autobarewafer_l3_c1_val').innerText = this.value + ' %'; updateLab_autobarewafer_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autobarewafer_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autobarewafer_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autobarewafer_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autobarewafer_3();">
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
                <div class="ro-label">Surface Nanotopography (nm)</div>
                <div class="ro-val" id="autobarewafer_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autobarewafer_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autobarewafer_l3_q1">
            <div class="quiz-q-text">How does Double-Side Polishing (DSP) differ mechanically and geometrically from single-side polishing (SSP)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l3_q1', 0)">A) DSP polishes the frontside with chemical slurry while polishing the backside with diamond wire saws</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l3_q1', 1)">B) DSP requires flipping the wafer over every five seconds on a single rotating platen</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l3_q1', 2)">C) Wafers float in planetary gear carriers between simultaneously rotating upper and lower polyurethane pads, polishing both sides to achieve sub-micron total thickness variation (TTV)</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l3_q1', 3)">D) DSP uses laser ablation on the frontside and chemical etching on the backside</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobarewafer_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Heavy Doping (P++, N++) Substrates for Latchup Suppression?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l3_q2', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l3_q2', 1)">B) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l3_q2', 2)">C) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to heavy doping (p++, n++) substrates for latchup suppression</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l3_q2', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobarewafer_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Edge Exclusion (&lt;1 mm) & Bevel Polishing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l3_q3', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l3_q3', 1)">B) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l3_q3', 2)">C) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to edge exclusion (&lt;1 mm) & bevel polishing</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l3_q3', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Bare Wafer and Wafer Preparation Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Bare Wafer and Wafer Preparation at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosub913_name" placeholder="Enter your full name">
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
                <h3>Silicon-on-Insulator (SOI) Bonded & Smart Cut Wafers</h3>
                <p>A bonded silicon-on-insulator wafer fuses a thin top silicon device layer onto a buried insulating oxide layer atop a handle substrate, a layered structure that electrically isolates the active device layer from the handle substrate beneath it, eliminating many of the parasitic substrate coupling effects a bulk silicon wafer's continuous, unisolated substrate would otherwise exhibit.</p>
                <p>The Smart Cut process achieves this thin device layer transfer by implanting hydrogen ions to a precise depth within a donor wafer, then cleaving the donor wafer at exactly that implanted depth and bonding the thin cleaved layer onto the handle substrate, a precision layer-transfer technique whose achievable layer thickness uniformity directly depends on the implant depth's own control precision.</p>
                <ul>
                    <li><strong>Buried Oxide Electrically Isolates the Device Layer From the Substrate: Bonded SOI fuses a thin device layer onto a buried oxide atop a handle substrate, electrically isolating the active layer and eliminating many parasitic substrate coupling effects a continuous bulk silicon substrate would otherwise exhibit.</li><li><strong>Smart Cut's Implant Depth Precision Determines Layer Thickness Uniformity: Smart Cut implants hydrogen ions to a precise depth, then cleaves the donor wafer at that depth to transfer a thin layer, with the achievable layer thickness uniformity directly depending on the implant depth's own control precision.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{device layer}} = \text{ImplantDepth} \pm \sigma_{\text{implant}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Buried Oxide (BOX) Integrity Under Automotive High Voltage</h3>
                <p>The buried oxide layer in an SOI wafer must withstand the vertical electric field an automotive high-voltage device's own operating voltage induces across it, since a buried oxide experiencing field strength approaching its own dielectric breakdown threshold risks a catastrophic breakdown event that would short the device layer directly to the handle substrate, destroying the device's intended electrical isolation entirely.</p>
                <p>Automotive high-voltage SOI applications therefore require buried oxide thickness and quality specifications substantially more conservative than consumer-grade SOI applications, a derating specifically calibrated against the higher operating voltages automotive power and driver circuits actually experience relative to consumer-grade logic circuits built on comparable SOI substrates.</p>
                <ul>
                    <li><strong>Excessive Vertical Field Risks Catastrophic Buried Oxide Breakdown: The buried oxide must withstand the vertical electric field induced by high-voltage operation, since field strength approaching the dielectric breakdown threshold risks a catastrophic breakdown shorting the device layer directly to the handle substrate.</li><li><strong>Automotive High-Voltage Applications Require Conservative BOX Derating: Automotive high-voltage SOI applications require substantially more conservative buried oxide thickness and quality specifications than consumer-grade applications, a derating calibrated against the higher operating voltages automotive circuits actually experience.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{BOX}} = \frac{V_{\text{operating}}}{t_{\text{BOX}}} \ll E_{\text{breakdown}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Wafer Splitting Uniformity & Surface Roughness</h3>
                <p>The Smart Cut cleaving step that splits the thin device layer away from its donor wafer produces a split surface with inherent roughness arising from the microscopic, statistically distributed nature of the hydrogen-implant-induced cleaving process itself, a roughness that must be smoothed through subsequent processing before this surface becomes suitable for active device fabrication.</p>
                <p>Achieving uniform splitting across the entire wafer area, rather than a split depth that varies measurably from center to edge, requires precisely uniform hydrogen implant dose and depth across the full donor wafer, since any implant non-uniformity directly translates into split-depth non-uniformity that subsequent smoothing processes can only partially, not completely, correct.</p>
                <ul>
                    <li><strong>Cleaving Inherently Produces Statistically Rough Split Surfaces: The Smart Cut cleaving step produces a split surface with inherent roughness from the statistically distributed nature of the hydrogen-implant-induced cleaving process, requiring subsequent smoothing before the surface is suitable for device fabrication.</li><li><strong>Implant Uniformity Directly Determines Split-Depth Uniformity: Achieving uniform splitting across the wafer requires precisely uniform hydrogen implant dose and depth, since any implant non-uniformity directly translates into split-depth non-uniformity that subsequent smoothing can only partially correct.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{split depth}} \propto \sigma_{\text{implant dose}} \times \sigma_{\text{implant energy}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Bare Wafer and Wafer Preparation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive bare wafer and wafer preparation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Smart Cut Cleave Temp (°C)</span><span class="ctrl-val" id="autobarewafer_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autobarewafer_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autobarewafer_l4_c1_val').innerText = this.value + ' %'; updateLab_autobarewafer_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autobarewafer_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autobarewafer_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autobarewafer_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autobarewafer_4();">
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
                <div class="ro-label">Surface RMS Roughness (nm)</div>
                <div class="ro-val" id="autobarewafer_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autobarewafer_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autobarewafer_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Silicon-on-Insulator (SOI) Bonded & Smart Cut Wafers, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l4_q1', 0)">A) Physical rate kinetics and boundary conditions represented by $R_q = \sqrt{\frac{1}{L} \int_0^L z^2(x) dx} \le 0.1 \text{ nm}$</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l4_q1', 1)">B) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l4_q1', 2)">C) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l4_q1', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobarewafer_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Buried Oxide (BOX) Integrity Under Automotive High Voltage, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l4_q2', 0)">A) Physical rate kinetics and boundary conditions represented by $R_q = \sqrt{\frac{1}{L} \int_0^L z^2(x) dx} \le 0.1 \text{ nm}$</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l4_q2', 1)">B) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l4_q2', 2)">C) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l4_q2', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobarewafer_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Wafer Splitting Uniformity & Surface Roughness, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l4_q3', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l4_q3', 1)">B) Physical rate kinetics and boundary conditions represented by $R_q = \sqrt{\frac{1}{L} \int_0^L z^2(x) dx} \le 0.1 \text{ nm}$</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l4_q3', 2)">C) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l4_q3', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Bare Wafer and Wafer Preparation Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Bare Wafer and Wafer Preparation at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosub914_name" placeholder="Enter your full name">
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
                <h3>Automotive Grade Zero-Dislocation Quality Standards</h3>
                <p>A dislocation, a line defect in the crystal lattice where atomic planes are misaligned, propagates and multiplies during subsequent high-temperature processing in a way that a point defect generally does not, making even a single dislocation present in an as-received automotive substrate a genuine risk of expanding into a much larger defect network by the time the wafer reaches finished device completion.</p>
                <p>This propagation risk is specifically why automotive-grade substrate quality standards target zero dislocations rather than merely a low dislocation density threshold the way some consumer-grade specifications do, since the automotive standard's own risk tolerance treats dislocation propagation as a genuine field-failure pathway requiring elimination rather than mere statistical minimization.</p>
                <ul>
                    <li><strong>Dislocations Propagate and Multiply Unlike Point Defects: A dislocation, a line defect where atomic planes misalign, propagates and multiplies during subsequent high-temperature processing in a way point defects generally do not, making even one dislocation a risk of expanding into a much larger defect network.</li><li><strong>Zero-Dislocation Targets Treat Propagation as a Field-Failure Pathway: Automotive standards target zero dislocations rather than a low density threshold because the automotive risk tolerance treats dislocation propagation as a genuine field-failure pathway requiring elimination, not mere statistical minimization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{dislocations, automotive}} = 0 \;\text{(target, not merely minimized)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Slip Dislocation Prevention in High-Temp RTP Steps</h3>
                <p>Rapid thermal processing steps introduce a sharp temperature gradient across the wafer during the fast heating or cooling ramp, and if this thermally-induced stress exceeds the silicon lattice's own critical resolved shear stress at that temperature, new slip dislocations nucleate and propagate directly as a consequence of the RTP step itself, introducing exactly the dislocation defects the zero-dislocation standard established in the prior module requires avoiding.</p>
                <p>Preventing slip dislocation nucleation during RTP therefore requires carefully engineering the ramp rate and wafer support geometry to keep the induced thermal gradient's stress below this critical threshold throughout the entire thermal cycle, a process-engineering constraint that directly limits how fast an RTP step can actually ramp temperature regardless of how much faster the underlying heating equipment itself might otherwise be capable of.</p>
                <ul>
                    <li><strong>Sharp RTP Thermal Gradients Can Nucleate New Slip Dislocations: RTP's sharp temperature gradient during fast heating or cooling can, if it exceeds the lattice's critical resolved shear stress, nucleate and propagate new slip dislocations directly as a consequence of the RTP step itself.</li><li><strong>Ramp Rate Is Constrained by Dislocation Prevention, Not Equipment Speed: Preventing slip dislocation nucleation requires engineering ramp rate and wafer support geometry to keep induced stress below the critical threshold, a constraint limiting RTP speed regardless of how much faster the equipment itself could otherwise ramp.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tau_{\text{induced}}(\text{ramp rate}) \le \tau_{\text{critical resolved shear stress}}(T)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Wafer Edge Crack Detection & Acoustic Screening</h3>
                <p>A microscopic edge crack too small to detect through ordinary visual or optical inspection can nonetheless propagate catastrophically during subsequent thermal or mechanical processing stress, making a detection method sensitive enough to catch sub-visual cracks a genuine automotive qualification requirement rather than a belt-and-suspenders redundancy on top of already-adequate visual inspection.</p>
                <p>Acoustic screening detects these sub-visual cracks by analyzing how an induced vibration propagates through the wafer, since a crack alters the wafer's own acoustic resonance signature in a way optical inspection cannot detect, converting crack detection into a vibrational-signature-analysis problem rather than a purely visual inspection problem.</p>
                <ul>
                    <li><strong>Sub-Visual Cracks Can Propagate Catastrophically Later: A microscopic edge crack too small for ordinary visual inspection can propagate catastrophically during later thermal or mechanical processing, making detection of sub-visual cracks a genuine qualification requirement, not a redundant check on top of visual inspection.</li><li><strong>Acoustic Screening Detects Cracks via Altered Resonance Signature: Acoustic screening analyzes how an induced vibration propagates through the wafer, since a crack alters the wafer's own acoustic resonance signature in a way optical inspection cannot detect, converting detection into a vibrational-signature-analysis problem.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f_{\text{resonance, cracked}} \neq f_{\text{resonance, defect-free}} \;\text{(acoustic signature shift reveals sub-visual cracks)}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Bare Wafer and Wafer Preparation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive bare wafer and wafer preparation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Radial Temperature Gradient ΔT (°C)</span><span class="ctrl-val" id="autobarewafer_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autobarewafer_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autobarewafer_l5_c1_val').innerText = this.value + ' %'; updateLab_autobarewafer_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autobarewafer_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autobarewafer_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autobarewafer_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autobarewafer_5();">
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
                <div class="ro-label">Thermal Shear Stress (MPa)</div>
                <div class="ro-val" id="autobarewafer_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autobarewafer_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autobarewafer_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Automotive Grade Zero-Dislocation Quality Standards?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l5_q1', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l5_q1', 1)">B) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during automotive grade zero-dislocation quality standards</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l5_q1', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l5_q1', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobarewafer_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Slip Dislocation Prevention in High-Temp RTP Steps?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l5_q2', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l5_q2', 1)">B) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l5_q2', 2)">C) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l5_q2', 3)">D) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during slip dislocation prevention in high-temp rtp steps</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobarewafer_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Wafer Edge Crack Detection & Acoustic Screening?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l5_q3', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l5_q3', 1)">B) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l5_q3', 2)">C) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l5_q3', 3)">D) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during wafer edge crack detection & acoustic screening</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Bare Wafer and Wafer Preparation Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Bare Wafer and Wafer Preparation at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosub915_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Incoming Substrate Inspection Criteria</h3>
                <p>AEC-Q100's substrate-level incoming inspection criteria specify the exact measurable thresholds, defect density, geometric tolerance, contamination level, every incoming automotive substrate lot must satisfy before being released into active device processing, a standardized acceptance gate that prevents an already-defective substrate from consuming the full cost of downstream processing only to fail at final electrical test or, worse, in the field.</p>
                <p>This incoming inspection gate's economic logic is straightforward, rejecting a defective substrate lot before processing costs substantially less than discovering the same defect after the substrate has already consumed hundreds of expensive downstream process steps, making rigorous incoming inspection a direct cost-avoidance mechanism as much as a quality assurance requirement.</p>
                <ul>
                    <li><strong>Incoming Inspection Prevents Defective Substrates From Entering Processing: AEC-Q100's incoming inspection criteria specify exact measurable thresholds every substrate lot must satisfy before active processing, preventing an already-defective substrate from consuming full downstream processing cost before failing later.</li><li><strong>Rejecting Early Costs Substantially Less Than Discovering Defects Later: Rejecting a defective substrate before processing costs substantially less than discovering the same defect after hundreds of expensive downstream steps, making rigorous incoming inspection a direct cost-avoidance mechanism as much as quality assurance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost}_{\text{reject early}} \ll \text{Cost}_{\text{discover after processing}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Total Metallic Contamination Limits (&lt;10⁹ atoms/cm²)</h3>
                <p>Total metallic contamination on a wafer surface, measured as the areal density of metal atoms per square centimeter, must fall below a specific threshold because metallic contaminants diffuse into the active device region during subsequent high-temperature processing, creating deep-level electronic trap states that directly degrade device performance, reliability, or both depending on exactly which metal species and concentration are present.</p>
                <p>Achieving this sub-10-to-the-ninth-atoms-per-square-centimeter threshold requires rigorous wet-chemical cleaning protocols specifically engineered to remove metallic contamination without simultaneously introducing new contamination from the cleaning chemistry itself, a genuine cleaning-chemistry formulation challenge since an imperfectly pure cleaning solution can paradoxically contaminate the very surface it is meant to clean.</p>
                <ul>
                    <li><strong>Metallic Contaminants Diffuse Into Devices Creating Trap States: Metallic contamination must stay below threshold because metal atoms diffuse into the active device region during high-temperature processing, creating deep-level electronic trap states that directly degrade device performance or reliability.</li><li><strong>Cleaning Chemistry Itself Must Avoid Introducing New Contamination: Achieving the sub-10^9-atoms-per-square-centimeter threshold requires wet-chemical cleaning engineered to remove contamination without introducing new contamination from the cleaning chemistry itself, since an imperfectly pure solution can paradoxically contaminate the surface.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Total Metallic Contamination} \lt 10^9 \text{ atoms/cm}^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Laser Surface Particle Counters (SP3/SP5/SP7)</h3>
                <p>Laser surface particle counters detect and size particle contamination on an incoming wafer by scanning a focused laser beam across the entire wafer surface and measuring the intensity of light scattered by each individual particle encountered, with the specific SP3, SP5, or SP7 designation referring to the minimum particle size that particular scanning system's optical resolution can actually reliably detect.</p>
                <p>Selecting which specific particle counter resolution tier to use for a given automotive substrate inspection requires matching the counter's minimum detectable particle size against the smallest particle size that could actually matter for the specific device's own critical dimension, since using an unnecessarily high-resolution counter wastes inspection time and cost detecting particle sizes too small to actually affect that specific device.</p>
                <ul>
                    <li><strong>Counter Designation Reflects Minimum Detectable Particle Size: Laser surface particle counters scan a laser beam across the wafer and measure scattered light intensity from each particle, with the SP3/SP5/SP7 designation referring to the minimum particle size that scanning system's optical resolution can reliably detect.</li><li><strong>Resolution Tier Selection Must Match the Device's Critical Dimension: Selecting a particle counter resolution tier requires matching the minimum detectable size against the smallest particle size that could matter for the specific device, since an unnecessarily high resolution wastes cost detecting sizes too small to affect that device.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DetectableParticleSize}_{\text{SP7}} \lt \text{DetectableParticleSize}_{\text{SP5}} \lt \text{DetectableParticleSize}_{\text{SP3}}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Bare Wafer and Wafer Preparation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive bare wafer and wafer preparation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Particle Size Threshold (nm)</span><span class="ctrl-val" id="autobarewafer_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autobarewafer_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autobarewafer_l6_c1_val').innerText = this.value + ' %'; updateLab_autobarewafer_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autobarewafer_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autobarewafer_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autobarewafer_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autobarewafer_6();">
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
                <div class="ro-label">Defect Particle Count</div>
                <div class="ro-val" id="autobarewafer_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autobarewafer_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autobarewafer_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify AEC-Q100 Incoming Substrate Inspection Criteria?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l6_q1', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l6_q1', 1)">B) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l6_q1', 2)">C) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l6_q1', 3)">D) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobarewafer_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Total Metallic Contamination Limits (&lt;10⁹ atoms/cm²)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l6_q2', 0)">A) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l6_q2', 1)">B) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l6_q2', 2)">C) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l6_q2', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobarewafer_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Laser Surface Particle Counters (SP3/SP5/SP7)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l6_q3', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l6_q3', 1)">B) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l6_q3', 2)">C) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l6_q3', 3)">D) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Bare Wafer and Wafer Preparation AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Bare Wafer and Wafer Preparation at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosub916_name" placeholder="Enter your full name">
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
                <h3>Engineered Substrates for Wide-Bandgap Heteroepitaxy</h3>
                <p>Growing a wide-bandgap semiconductor layer such as gallium nitride or silicon carbide directly onto a standard silicon substrate requires an engineered buffer or transition layer specifically designed to accommodate the substantial lattice mismatch between the wide-bandgap material's own crystal structure and the underlying silicon, since attempting direct heteroepitaxial growth without this engineered transition produces a defect density far too high for a usable device.</p>
                <p>Automotive applications of wide-bandgap heteroepitaxy, increasingly common in electric vehicle power electronics, place particularly stringent requirements on this engineered transition layer's own thermal and mechanical stability, since the wide-bandgap device layer's thermal expansion mismatch against the silicon substrate beneath it must remain manageable across the vehicle's full automotive temperature cycling range throughout its operational lifetime.</p>
                <ul>
                    <li><strong>Engineered Buffer Layers Accommodate Severe Lattice Mismatch: Growing wide-bandgap material onto silicon requires an engineered transition layer to accommodate the substantial lattice mismatch, since direct heteroepitaxial growth without this layer produces a defect density far too high for a usable device.</li><li><strong>Automotive Wide-Bandgap Heteroepitaxy Demands Thermal Transition Stability: Automotive wide-bandgap applications in EV power electronics place stringent requirements on the transition layer's thermal and mechanical stability, since thermal expansion mismatch against silicon must remain manageable across the full automotive temperature cycling range.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{LatticeStrain} = \frac{a_{\text{wide-bandgap}} - a_{\text{Si}}}{a_{\text{Si}}} \;\text{(accommodated by engineered buffer layer)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Carbon-Free High-Resistivity Float Zone (FZ) Wafers</h3>
                <p>Float zone crystal growth melts and recrystallizes a silicon rod without any contact between the molten zone and a crucible, a contactless growth technique that avoids the crucible-derived carbon and oxygen contamination the Czochralski process inevitably introduces through contact with its quartz crucible, producing a genuinely carbon-free, high-purity crystal as a direct consequence of this contactless growth geometry.</p>
                <p>This exceptional purity directly enables the very high resistivity float zone wafers achieve, a purity-resistivity relationship that matters for automotive power device applications specifically requiring this high-resistivity substrate characteristic to properly support the high-voltage blocking behavior those power devices must exhibit, making float zone substrate selection a direct consequence of the specific device's own voltage-blocking requirement.</p>
                <ul>
                    <li><strong>Contactless Growth Avoids Crucible-Derived Contamination: Float zone growth melts and recrystallizes silicon without crucible contact, avoiding the carbon and oxygen contamination the Czochralski process inevitably introduces through contact with its quartz crucible, producing a genuinely carbon-free crystal.</li><li><strong>Exceptional Purity Enables the High Resistivity Power Devices Require: Float zone's exceptional purity directly enables its very high resistivity, a characteristic automotive power devices specifically require to properly support their high-voltage blocking behavior, making FZ selection a consequence of the device's own voltage requirement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\rho_{\text{FZ}} \gg \rho_{\text{CZ}} \;\text{(carbon-free purity enables high resistivity)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Substrate Distinguished Fellow Honors</h3>
                <p>Recognition of distinguished technical leadership in automotive substrate and wafer preparation reflects sustained contribution across the full breadth of disciplines this masterclass level has covered, crystal growth purity, defect elimination, geometric qualification, contamination control, and engineered substrate technology, since no single narrow specialization alone produces the integrated substrate-quality understanding automotive device reliability actually demands.</p>
                <p>This closing-level recognition exists specifically because the field's hardest unsolved substrate-quality problems genuinely sit at the intersection of these disciplines rather than within any single one, meaning the engineers recognized for distinguished fellow honors are specifically those who have demonstrated the cross-disciplinary synthesis this entire masterclass has been building toward across every prior level.</p>
                <ul>
                    <li><strong>Distinguished Recognition Reflects Breadth Across Every Discipline Covered: Recognition of technical leadership in automotive substrate preparation reflects sustained contribution across crystal growth purity, defect elimination, geometric qualification, contamination control, and engineered substrates, since no single specialization produces this integrated understanding.</li><li><strong>The Hardest Problems Sit at the Intersection, Not Within One Discipline: This recognition exists because the field's hardest substrate-quality problems sit at the intersection of these disciplines, meaning the most valuable contributions are from engineers demonstrating the cross-disciplinary synthesis this masterclass has built toward.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DistinguishedContribution} = f(\text{CrystalPurity}, \text{DefectElimination}, \text{Geometry}, \text{Contamination})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Bare Wafer and Wafer Preparation Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive bare wafer and wafer preparation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>FZ Refining Passes</span><span class="ctrl-val" id="autobarewafer_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autobarewafer_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autobarewafer_l7_c1_val').innerText = this.value + ' %'; updateLab_autobarewafer_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autobarewafer_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autobarewafer_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autobarewafer_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autobarewafer_7();">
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
                <div class="ro-label">Substrate Resistivity (Ω·cm)</div>
                <div class="ro-val" id="autobarewafer_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autobarewafer_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autobarewafer_l7_q1">
            <div class="quiz-q-text">What defines epitaxial crystal growth compared to standard chemical vapor deposition of polycrystalline or amorphous films?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l7_q1', 0)">A) Depositing a single-crystal layer whose crystalline orientation and lattice structure directly duplicate the underlying single-crystal substrate lattice</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l7_q1', 1)">B) Depositing an insulating silicon dioxide glass layer using silane and oxygen at 400°C</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l7_q1', 2)">C) Sputtering a randomly oriented metallic polycrystalline film onto silicon at room temperature</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l7_q1', 3)">D) Spin-coating a liquid polymer precursor and curing it under ultraviolet light</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobarewafer_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Carbon-Free High-Resistivity Float Zone (FZ) Wafers beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l7_q2', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l7_q2', 1)">B) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l7_q2', 2)">C) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l7_q2', 3)">D) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in carbon-free high-resistivity float zone (fz) wafers</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobarewafer_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Automotive Substrate Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l7_q3', 0)">A) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in automotive substrate distinguished fellow honors</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l7_q3', 1)">B) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l7_q3', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autobarewafer_l7_q3', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-autobarewafer_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Bare Wafer and Wafer Preparation Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Bare Wafer and Wafer Preparation at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosub917_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive Substrate Engineering</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-SUB-912-L1-00000000-VERIFIED</div>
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
    "autobarewafer_l1_q1": {
        "correct": 1,
        "exp": "Automotive High-Purity Silicon Ingot Pulling is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Bare Wafer and Wafer Preparation."
    },
    "autobarewafer_l1_q2": {
        "correct": 3,
        "exp": "The CZ process melts high-purity polysilicon in a quartz crucible at 1420\u00b0C, dips an oriented seed, and pulls it while rotating to grow single-crystal silicon ingots."
    },
    "autobarewafer_l1_q3": {
        "correct": 3,
        "exp": "Wafer Slicing and Edge Grinding for Thermal Shock is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Bare Wafer and Wafer Preparation."
    },
    "autobarewafer_l2_q1": {
        "correct": 2,
        "exp": "Executing Crystal-Originated Particles (COP) & Void Elimination requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autobarewafer_l2_q2": {
        "correct": 1,
        "exp": "Sputtered Zr-V-Ti getter thin films thermally activate during bonding to pump residual and outgassed molecules chemically, maintaining high-vacuum environments required for resonant MEMS."
    },
    "autobarewafer_l2_q3": {
        "correct": 3,
        "exp": "Executing Wafer Geometry (TTV, Bow, Warp) Under Thermal Cycles requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autobarewafer_l3_q1": {
        "correct": 2,
        "exp": "DSP holds wafers in gear-driven carriers between synchronized top and bottom pads, equalizing polishing forces on both sides to achieve nanometer-scale flatness and low warp."
    },
    "autobarewafer_l3_q2": {
        "correct": 2,
        "exp": "Materials science in Heavy Doping (P++, N++) Substrates for Latchup Suppression is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autobarewafer_l3_q3": {
        "correct": 2,
        "exp": "Materials science in Edge Exclusion (<1 mm) & Bevel Polishing is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autobarewafer_l4_q1": {
        "correct": 0,
        "exp": "Quantitative modeling of Silicon-on-Insulator (SOI) Bonded & Smart Cut Wafers relies on rigorous device physics described by the governing relationship $R_q = \\sqrt{\\frac{1}{L} \\int_0^L z^2(x) dx} \\le 0.1 \\text{ nm}$."
    },
    "autobarewafer_l4_q2": {
        "correct": 0,
        "exp": "Quantitative modeling of Buried Oxide (BOX) Integrity Under Automotive High Voltage relies on rigorous device physics described by the governing relationship $R_q = \\sqrt{\\frac{1}{L} \\int_0^L z^2(x) dx} \\le 0.1 \\text{ nm}$."
    },
    "autobarewafer_l4_q3": {
        "correct": 1,
        "exp": "Quantitative modeling of Wafer Splitting Uniformity & Surface Roughness relies on rigorous device physics described by the governing relationship $R_q = \\sqrt{\\frac{1}{L} \\int_0^L z^2(x) dx} \\le 0.1 \\text{ nm}$."
    },
    "autobarewafer_l5_q1": {
        "correct": 1,
        "exp": "High-volume fab integration of Automotive Grade Zero-Dislocation Quality Standards requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autobarewafer_l5_q2": {
        "correct": 3,
        "exp": "High-volume fab integration of Slip Dislocation Prevention in High-Temp RTP Steps requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autobarewafer_l5_q3": {
        "correct": 3,
        "exp": "High-volume fab integration of Wafer Edge Crack Detection & Acoustic Screening requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autobarewafer_l6_q1": {
        "correct": 3,
        "exp": "Leading fabs qualify AEC-Q100 Incoming Substrate Inspection Criteria using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autobarewafer_l6_q2": {
        "correct": 0,
        "exp": "Leading fabs qualify Total Metallic Contamination Limits (<10\u2079 atoms/cm\u00b2) using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autobarewafer_l6_q3": {
        "correct": 3,
        "exp": "Leading fabs qualify Laser Surface Particle Counters (SP3/SP5/SP7) using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autobarewafer_l7_q1": {
        "correct": 0,
        "exp": "Epitaxy (from Greek 'epi' = upon, 'taxis' = ordered) continues the crystalline lattice of the substrate, forming an atomically aligned single-crystal film with precise doping."
    },
    "autobarewafer_l7_q2": {
        "correct": 3,
        "exp": "Fellow-tier innovations in Carbon-Free High-Resistivity Float Zone (FZ) Wafers push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autobarewafer_l7_q3": {
        "correct": 0,
        "exp": "Fellow-tier innovations in Automotive Substrate Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "Automotive Bare Wafer and Wafer Preparation Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Bare Wafer and Wafer Preparation at Level 1."
    },
    "2": {
        "title": "Automotive Bare Wafer and Wafer Preparation Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Bare Wafer and Wafer Preparation at Level 2."
    },
    "3": {
        "title": "Automotive Bare Wafer and Wafer Preparation Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Bare Wafer and Wafer Preparation at Level 3."
    },
    "4": {
        "title": "Automotive Bare Wafer and Wafer Preparation Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Bare Wafer and Wafer Preparation at Level 4."
    },
    "5": {
        "title": "Automotive Bare Wafer and Wafer Preparation Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Bare Wafer and Wafer Preparation at Level 5."
    },
    "6": {
        "title": "Automotive Bare Wafer and Wafer Preparation AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Bare Wafer and Wafer Preparation at Level 6."
    },
    "7": {
        "title": "Automotive Bare Wafer and Wafer Preparation Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Bare Wafer and Wafer Preparation at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautosub91' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-SUB-912-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autobarewafer_1() {

                    var c1 = parseFloat(document.getElementById('autobarewafer_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autobarewafer_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autobarewafer_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autobarewafer_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autobarewafer_2() {

                    var c1 = parseFloat(document.getElementById('autobarewafer_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autobarewafer_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autobarewafer_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autobarewafer_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autobarewafer_3() {

                    var c1 = parseFloat(document.getElementById('autobarewafer_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autobarewafer_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autobarewafer_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autobarewafer_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autobarewafer_4() {

                    var c1 = parseFloat(document.getElementById('autobarewafer_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autobarewafer_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autobarewafer_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autobarewafer_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autobarewafer_5() {

                    var c1 = parseFloat(document.getElementById('autobarewafer_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autobarewafer_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autobarewafer_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autobarewafer_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autobarewafer_6() {

                    var c1 = parseFloat(document.getElementById('autobarewafer_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autobarewafer_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autobarewafer_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autobarewafer_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autobarewafer_7() {

                    var c1 = parseFloat(document.getElementById('autobarewafer_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autobarewafer_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autobarewafer_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autobarewafer_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autobarewafer_1();
    updateLab_autobarewafer_2();
    updateLab_autobarewafer_3();
    updateLab_autobarewafer_4();
    updateLab_autobarewafer_5();
    updateLab_autobarewafer_6();
    updateLab_autobarewafer_7();
    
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
