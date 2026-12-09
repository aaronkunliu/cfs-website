<?php
// CFS CMOS Image Sensors, SPAD and LiDAR
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>CMOS Image Sensors, SPAD and LiDAR | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS CMOS Image Sensors, SPAD and LiDAR: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level comprehensive curriculum covering >140dB HDR CMOS image sensors, LED flicker mitigation, SPAD dToF arrays, wafer-to-wafer Cu-Cu bonding, and FMCW coherent LiDAR.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autoimaginglidar.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="CMOS Image Sensors, SPAD and LiDAR | CFS Masterclasses">
    <meta property="og:description" content="7-level comprehensive curriculum covering >140dB HDR CMOS image sensors, LED flicker mitigation, SPAD dToF arrays, wafer-to-wafer Cu-Cu bonding, and FMCW coherent LiDAR.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autoimaginglidar.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autoimaginglidar.php" style="color: #76b900; font-weight: 700;">CMOS Image Sensors, SPAD and LiDAR <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Automotive Vision Masterclass
    </div>
    <h1>CMOS Image Sensors, SPAD and LiDAR</h1>
    <p>7-level comprehensive curriculum covering >140dB HDR CMOS image sensors, LED flicker mitigation, SPAD dToF arrays, wafer-to-wafer Cu-Cu bonding, and FMCW coherent LiDAR.</p>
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
                <h3>Automotive Imaging & LiDAR Fundamentals</h3>
                <p>Automotive cameras and LiDAR together give a vehicle two fundamentally different ways to perceive its surroundings: cameras capture rich color and texture passively from ambient light, while LiDAR actively emits its own pulsed light and measures the time that light takes to return.</p>
                <p>Combining both sensing modalities compensates for each one's individual blind spot, since a camera struggles in low light or glare while LiDAR struggles to classify an object's color or text, making sensor fusion across both modalities a foundational requirement for reliable autonomous perception.</p>
                <ul>
                    <li>Passive vs. Active Sensing: Capturing light passively via camera versus emitting and timing light actively via LiDAR.</li><li>Complementary Perception Roles: Giving the vehicle two fundamentally different ways to perceive its surroundings.</li><li>Individual Blind Spot Compensation: Compensating for each modality's individual blind spot through combination.</li><li>Sensor Fusion Foundation: Making multi-modal fusion a foundational requirement for reliable autonomous perception.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Camera and LiDAR fusion compensates for each modality blind spot}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>High Dynamic Range (HDR &gt; 120 dB) Imaging</h3>
                <p>High dynamic range imaging above 120 dB captures both the darkest shadow and the brightest highlight in the same automotive scene, such as a tunnel exit where direct sunlight and deep shadow appear in the same frame simultaneously.</p>
                <p>Achieving this range typically combines multiple exposures captured at different sensitivities within a single frame period, since no single exposure setting alone can avoid saturating in the bright region while still registering meaningful signal in the dark region.</p>
                <ul>
                    <li>Simultaneous Extreme-Range Capture: Capturing both the darkest shadow and brightest highlight in the same scene.</li><li>Tunnel-Exit Scenario: Addressing scenarios like a tunnel exit where sunlight and shadow appear together.</li><li>Multi-Exposure Combination: Combining multiple exposures at different sensitivities within a single frame period.</li><li>Single-Exposure Limitation: Recognizing no single exposure setting can avoid saturation while registering dark-region signal.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{HDR combines multiple exposures to avoid saturation across 120+ dB range}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Time-of-Flight (ToF) & Single-Photon Avalanche Diodes (SPAD)</h3>
                <p>Time-of-flight sensing measures distance by timing how long emitted light takes to travel to an object and back, while single-photon avalanche diodes make this timing possible at single-photon sensitivity, since a returning LiDAR pulse from a distant, low-reflectivity object may arrive as only a few photons.</p>
                <p>The SPAD's internal avalanche amplification is what lets it register that handful of returning photons as a clean, precisely-timed electrical pulse, a sensitivity level a conventional photodiode operating below its own avalanche breakdown threshold simply cannot match.</p>
                <ul>
                    <li>Round-Trip Light Timing: Measuring distance by timing light's round trip to an object and back.</li><li>Single-Photon Sensitivity Need: Requiring single-photon sensitivity for weak, distant, low-reflectivity returns.</li><li>Avalanche Amplification Mechanism: Amplifying a handful of returning photons into a clean electrical pulse via avalanche.</li><li>Conventional Photodiode Limitation: Exceeding the sensitivity a conventional sub-breakdown photodiode could match.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SPAD avalanche amplification enables single-photon ToF detection}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive CMOS Image Sensors, SPAD and LiDAR Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in cmos image sensors, spad and lidar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Full Well Capacity FWC (e⁻)</span><span class="ctrl-val" id="autoimaginglidar_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoimaginglidar_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoimaginglidar_l1_c1_val').innerText = this.value + ' %'; updateLab_autoimaginglidar_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoimaginglidar_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoimaginglidar_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoimaginglidar_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autoimaginglidar_1();">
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
                <div class="ro-label">Dynamic Range (dB)</div>
                <div class="ro-val" id="autoimaginglidar_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoimaginglidar_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l1_q1">
            <div class="quiz-q-text">In CMOS Image Sensors, SPAD and LiDAR, what is the primary physical objective of Automotive Imaging & LiDAR Fundamentals?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l1_q1', 0)">A) Assuming Foundational Principles & Automotive Silicon Intuition behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l1_q1', 1)">B) Foundational Principles & Automotive Silicon Intuition exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l1_q1', 2)">C) Treating Foundational Principles & Automotive Silicon Intuition as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Foundational Principles & Automotive Silicon Intuition without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs High Dynamic Range (HDR &gt; 120 dB) Imaging?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l1_q2', 0)">A) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l1_q2', 1)">B) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l1_q2', 2)">C) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Time-of-Flight (ToF) & Single-Photon Avalanche Diodes (SPAD) essential to establishing baseline wafer functionality in CMOS Image Sensors, SPAD and LiDAR?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l1_q3', 0)">A) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l1_q3', 1)">B) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l1_q3', 2)">C) Deferring worst-case validation to a future hardware revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l1_q3', 3)">D) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: CMOS Image Sensors, SPAD and LiDAR Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS Image Sensors, SPAD and LiDAR at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautooptic1_name" placeholder="Enter your full name">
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
                <h3>Pinned Photodiode (PPD) 4T Pixel Architectures</h3>
                <p>A pinned photodiode four-transistor pixel architecture fully transfers accumulated photocharge to a separate sense node before readout, eliminating the reset noise and image lag that plague simpler three-transistor pixel designs lacking this dedicated charge-transfer step.</p>
                <p>This complete charge transfer is what enables correlated double sampling, a noise-cancellation technique that measures the sense node's reset level immediately before each charge transfer and subtracts it from the signal level, removing a major noise source three-transistor designs can't cancel as cleanly.</p>
                <ul>
                    <li>Full Photocharge Transfer: Fully transferring accumulated photocharge to a separate sense node before readout.</li><li>Reset Noise Elimination: Eliminating reset noise and image lag that simpler 3T designs retain.</li><li>Correlated Double Sampling Enablement: Enabling CDS noise cancellation through this dedicated charge-transfer step.</li><li>Noise Cancellation Advantage: Removing a major noise source 3T designs can't cancel as cleanly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{4T pinned photodiode enables CDS noise cancellation via charge transfer}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Backside Illumination (BSI) & Deep Trench Isolation (CDTI)</h3>
                <p>Backside illumination flips the pixel so light enters from the wafer's backside rather than through the metal wiring layers on the front, letting every incoming photon reach the photodiode directly instead of losing a fraction to wiring obstruction along the way.</p>
                <p>Deep trench isolation between adjacent pixels prevents photo-generated carriers created in one pixel from diffusing laterally into a neighboring pixel's collection region, a crosstalk suppression mechanism that becomes more critical as BSI pixels shrink and sit closer together.</p>
                <ul>
                    <li>Backside Light Entry: Flipping the pixel so light enters from the backside rather than through front metal wiring.</li><li>Wiring Obstruction Avoidance: Letting every photon reach the photodiode without losing a fraction to wiring obstruction.</li><li>Lateral Carrier Isolation: Preventing photo-generated carriers from diffusing laterally into a neighboring pixel.</li><li>Shrinking-Pixel Criticality: Becoming more critical as BSI pixels shrink and sit closer together.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BSI avoids wiring obstruction; CDTI isolates adjacent pixel carriers}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>LED Flicker Mitigation (LFM) Pixel Designs</h3>
                <p>LED flicker mitigation pixel designs specifically address the fact that many modern automotive and roadside LED light sources are pulse-width-modulated at frequencies a camera's normal exposure time can miss entirely, capturing a dark frame even though the LED source was genuinely illuminated.</p>
                <p>Mitigating this flicker requires either extending exposure time long enough to always capture at least one full LED pulse cycle or adding a dedicated flicker-detection circuit that identifies and compensates for a missed pulse, since simply increasing camera sensitivity alone doesn't solve a timing-based miss.</p>
                <ul>
                    <li>PWM LED Timing Mismatch: Addressing LED sources pulse-width-modulated at frequencies a normal exposure can miss.</li><li>False Dark Frame Risk: Capturing a dark frame even though the LED source was genuinely illuminated.</li><li>Extended Exposure Approach: Extending exposure time long enough to always capture at least one full LED pulse cycle.</li><li>Dedicated Detection Circuit Alternative: Adding a flicker-detection circuit rather than relying on sensitivity increases alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{LFM pixels solve a timing mismatch, not a sensitivity problem}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive CMOS Image Sensors, SPAD and LiDAR Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in cmos image sensors, spad and lidar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Pinning Voltage Vpin (V)</span><span class="ctrl-val" id="autoimaginglidar_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoimaginglidar_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoimaginglidar_l2_c1_val').innerText = this.value + ' %'; updateLab_autoimaginglidar_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoimaginglidar_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoimaginglidar_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoimaginglidar_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autoimaginglidar_2();">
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
                <div class="ro-label">Image Lag Residual (e⁻)</div>
                <div class="ro-val" id="autoimaginglidar_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoimaginglidar_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in CMOS Image Sensors, SPAD and LiDAR, which parameter window is critical when executing Pinned Photodiode (PPD) 4T Pixel Architectures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l2_q1', 0)">A) Deferring Automotive Functional Systems & Transducer Blocks validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l2_q1', 1)">B) Assuming Automotive Functional Systems & Transducer Blocks integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l2_q1', 2)">C) Skipping cross-functional review of Automotive Functional Systems & Transducer Blocks since one engineer is already confident in the result.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l2_q1', 3)">D) Getting Automotive Functional Systems & Transducer Blocks right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Backside Illumination (BSI) & Deep Trench Isolation (CDTI)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l2_q2', 0)">A) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l2_q2', 1)">B) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l2_q2', 2)">C) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during LED Flicker Mitigation (LFM) Pixel Designs to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l2_q3', 0)">A) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l2_q3', 1)">B) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l2_q3', 2)">C) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: CMOS Image Sensors, SPAD and LiDAR Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS Image Sensors, SPAD and LiDAR at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautooptic2_name" placeholder="Enter your full name">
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
                <h3>SPAD Avalanche Breakdown Physics & Guard Rings</h3>
                <p>SPAD avalanche breakdown physics relies on biasing the diode above its breakdown voltage so a single absorbed photon can trigger a self-sustaining avalanche of carrier multiplication, converting one photon's worth of charge into a detectable macroscopic current pulse.</p>
                <p>Guard rings surrounding the SPAD's active area specifically suppress premature edge breakdown, since the junction's curved perimeter would otherwise reach breakdown voltage at a lower bias than the flat central detection region, corrupting the sensor's uniform response across its active area.</p>
                <ul>
                    <li>Above-Breakdown Avalanche Triggering: Biasing above breakdown so a single photon can trigger a self-sustaining avalanche.</li><li>Photon-to-Macroscopic-Pulse Conversion: Converting one photon's charge into a detectable macroscopic current pulse.</li><li>Edge Breakdown Suppression: Suppressing premature breakdown at the junction's curved perimeter via guard rings.</li><li>Uniform Response Preservation: Preserving uniform response across the active detection area.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Guard rings prevent edge breakdown from corrupting uniform SPAD response}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Photon Detection Probability (PDP) & Dark Count Rate (DCR)</h3>
                <p>Photon detection probability measures the fraction of photons actually striking the SPAD's active area that successfully trigger a detected avalanche, a figure always below 100% since some absorbed photons fail to trigger an avalanche due to the probabilistic nature of the avalanche initiation process itself.</p>
                <p>Dark count rate measures the opposite failure mode: false avalanche events triggered with no photon present at all, typically from thermally-generated carriers, and minimizing DCR while maximizing PDP together defines the fundamental sensitivity-versus-noise tradeoff every SPAD design must navigate.</p>
                <ul>
                    <li>Successful Detection Fraction: Measuring the fraction of striking photons that successfully trigger a detected avalanche.</li><li>Probabilistic Triggering Limitation: Falling below 100% due to the probabilistic nature of avalanche initiation.</li><li>False-Positive Dark Counts: Measuring false avalanche events triggered with no photon present, via thermal carriers.</li><li>Sensitivity-Noise Tradeoff: Defining the fundamental PDP-versus-DCR tradeoff every SPAD design must navigate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PDP and DCR together define the fundamental SPAD sensitivity-noise tradeoff}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Direct ToF (dToF) Multichannel LiDAR Sensors</h3>
                <p>Direct time-of-flight multichannel LiDAR measures each returning photon's individual arrival time directly rather than inferring distance from an indirect phase measurement, giving dToF systems inherently better immunity to interference from sunlight or other LiDAR units operating nearby.</p>
                <p>Multichannel operation lets a single dToF sensor array measure many points across the field of view simultaneously rather than sequentially scanning one point at a time, a parallelism that directly determines how quickly the system can refresh its full-scene distance map.</p>
                <ul>
                    <li>Direct Arrival-Time Measurement: Measuring each returning photon's individual arrival time directly.</li><li>Interference Immunity Advantage: Gaining inherently better immunity to sunlight or nearby LiDAR interference.</li><li>Simultaneous Multi-Point Measurement: Measuring many field-of-view points simultaneously rather than sequentially.</li><li>Scene Refresh Rate Determination: Directly determining full-scene distance map refresh rate through this parallelism.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{dToF measures arrival time directly, gaining interference immunity}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive CMOS Image Sensors, SPAD and LiDAR Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in cmos image sensors, spad and lidar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Excess Bias Voltage Vex (V)</span><span class="ctrl-val" id="autoimaginglidar_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoimaginglidar_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoimaginglidar_l3_c1_val').innerText = this.value + ' %'; updateLab_autoimaginglidar_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoimaginglidar_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoimaginglidar_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoimaginglidar_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autoimaginglidar_3();">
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
                <div class="ro-label">Photon Detection Probability (%)</div>
                <div class="ro-val" id="autoimaginglidar_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoimaginglidar_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence SPAD Avalanche Breakdown Physics & Guard Rings?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l3_q1', 0)">A) Qualifying Materials Science, Wide-Bandgap & High-Reliability Integration only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l3_q1', 1)">B) Materials Science, Wide-Bandgap & High-Reliability Integration succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l3_q1', 2)">C) Treating a marginal pass on Materials Science, Wide-Bandgap & High-Reliability Integration as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l3_q1', 3)">D) Assuming Materials Science, Wide-Bandgap & High-Reliability Integration constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Photon Detection Probability (PDP) & Dark Count Rate (DCR)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l3_q2', 0)">A) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l3_q2', 1)">B) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l3_q2', 2)">C) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Direct ToF (dToF) Multichannel LiDAR Sensors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l3_q3', 0)">A) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l3_q3', 1)">B) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l3_q3', 2)">C) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: CMOS Image Sensors, SPAD and LiDAR Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS Image Sensors, SPAD and LiDAR at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautooptic3_name" placeholder="Enter your full name">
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
                <h3>Automotive Grade Stacked Wafer-to-Wafer (Cu-Cu) Hybrid Bonding</h3>
                <p>Automotive-grade stacked wafer-to-wafer hybrid bonding joins a sensor die directly to its processing logic die using copper-to-copper bonds at the connection points, eliminating the wire-bond or bump interconnects a side-by-side arrangement would otherwise require.</p>
                <p>This direct bonding approach shortens the electrical path between pixel array and processing logic dramatically, a reduction that directly lowers both signal propagation delay and the parasitic capacitance that would otherwise limit how fast the combined sensor-processor stack can operate.</p>
                <ul>
                    <li>Direct Die-to-Die Cu-Cu Bonding: Joining sensor and logic dies directly using copper-to-copper bonds at connection points.</li><li>Interconnect Elimination: Eliminating wire-bond or bump interconnects a side-by-side arrangement would require.</li><li>Dramatic Path Shortening: Shortening the electrical path between pixel array and processing logic dramatically.</li><li>Speed and Capacitance Benefit: Lowering signal delay and parasitic capacitance that would otherwise limit operating speed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cu-Cu stacking shortens the sensor-to-logic path, cutting delay and capacitance}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Sub-Micron Pixel Pitch & Quantum Efficiency in Near-IR (940nm)</h3>
                <p>Sub-micron pixel pitch packs more pixels into the same sensor area, directly raising spatial resolution, but each shrinking pixel also collects proportionally less light per exposure, making quantum efficiency at the specific near-infrared wavelength LiDAR uses increasingly critical to compensate.</p>
                <p>Near-infrared quantum efficiency at 940nm specifically matters because this wavelength sits near silicon's own absorption cutoff, meaning even a well-designed sub-micron pixel must use absorption-enhancing structures to capture enough 940nm photons that the shrinking pixel area alone would otherwise miss.</p>
                <ul>
                    <li>Resolution-Density Tradeoff: Raising spatial resolution by packing more pixels, but with proportionally less light per pixel.</li><li>Compensating Quantum Efficiency Need: Making near-IR quantum efficiency increasingly critical to compensate for shrinkage.</li><li>Near-Silicon-Cutoff Wavelength: Mattering specifically because 940nm sits near silicon's own absorption cutoff.</li><li>Absorption-Enhancement Requirement: Requiring absorption-enhancing structures to capture enough 940nm photons despite small pixel area.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sub-micron pitch demands enhanced 940nm QE to offset shrinking pixel area}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Near-Infrared (NIR) Deep Silicon Absorbers</h3>
                <p>Near-infrared deep silicon absorbers extend the light-absorbing silicon volume deeper into the pixel than a conventional shallow photodiode, directly addressing silicon's weak native absorption at 940nm by simply giving incoming photons more silicon depth to be absorbed within.</p>
                <p>This deeper absorption volume must be balanced against pixel crosstalk and charge collection speed, since a deeper absorber increases the distance photo-generated carriers must travel to reach the collection node, a tradeoff between absorption efficiency and collection speed every deep-absorber design navigates.</p>
                <ul>
                    <li>Extended Absorption Depth: Extending light-absorbing silicon volume deeper into the pixel than conventional photodiodes.</li><li>Weak-Native-Absorption Compensation: Addressing silicon's weak native absorption at 940nm through added depth.</li><li>Crosstalk-Speed Tradeoff: Balancing deeper absorption against increased pixel crosstalk and collection travel distance.</li><li>Collection Speed Impact: Trading absorption efficiency against charge collection speed in every deep-absorber design.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Deep absorbers trade absorption depth against collection speed at 940nm}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive CMOS Image Sensors, SPAD and LiDAR Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in cmos image sensors, spad and lidar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Silicon Absorber Thickness (µm)</span><span class="ctrl-val" id="autoimaginglidar_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoimaginglidar_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoimaginglidar_l4_c1_val').innerText = this.value + ' %'; updateLab_autoimaginglidar_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoimaginglidar_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoimaginglidar_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoimaginglidar_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autoimaginglidar_4();">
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
                <div class="ro-label">NIR QE @ 940nm (%)</div>
                <div class="ro-val" id="autoimaginglidar_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoimaginglidar_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Automotive Grade Stacked Wafer-to-Wafer (Cu-Cu) Hybrid Bonding, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l4_q1', 0)">A) Setting design margin for Solid-State Device Physics & Harsh-Environment Transport from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l4_q1', 1)">B) Assuming the physical limit governing Solid-State Device Physics & Harsh-Environment Transport never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l4_q1', 2)">C) The core engineering purpose of Solid-State Device Physics & Harsh-Environment Transport is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l4_q1', 3)">D) Treating Solid-State Device Physics & Harsh-Environment Transport margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Sub-Micron Pixel Pitch & Quantum Efficiency in Near-IR (940nm), which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l4_q2', 0)">A) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l4_q2', 1)">B) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l4_q2', 2)">C) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Near-Infrared (NIR) Deep Silicon Absorbers, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l4_q3', 0)">A) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l4_q3', 1)">B) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l4_q3', 2)">C) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: CMOS Image Sensors, SPAD and LiDAR Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS Image Sensors, SPAD and LiDAR at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautooptic4_name" placeholder="Enter your full name">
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
                <h3>Automotive ASIL B/D Image Sensor Functional Safety</h3>
                <p>ASIL B and ASIL D functional safety classifications set different required failure rates for an automotive image sensor depending on how directly its failure could endanger vehicle occupants, with ASIL D reserved for the most safety-critical perception functions like automated emergency braking.</p>
                <p>Meeting either classification requires the sensor's own internal safety mechanisms, not just its nominal performance specs, to be verified and documented, since a sensor that performs well under normal conditions but lacks a way to detect and flag its own failure can't meet either safety integrity level.</p>
                <ul>
                    <li>Risk-Proportional Failure Rate Targets: Setting different required failure rates depending on potential occupant endangerment.</li><li>ASIL D Reservation: Reserving ASIL D for the most safety-critical functions like automated emergency braking.</li><li>Internal Safety Mechanism Requirement: Requiring internal safety mechanisms verified, not just nominal performance specs.</li><li>Self-Detection Necessity: Needing a way to detect and flag its own failure to meet either safety integrity level.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ASIL B/D require verified self-detection mechanisms, not just nominal specs}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Real-Time Pixel BIST and Test Pattern Injection</h3>
                <p>Real-time pixel built-in self-test continuously checks pixel array health during normal vehicle operation rather than only at power-on, catching a pixel failure developing mid-drive that a power-on-only test would miss entirely until the next ignition cycle.</p>
                <p>Test pattern injection feeds a known synthetic signal into the pixel array's readout path specifically to verify the downstream processing chain itself, distinguishing a genuine pixel-level defect from a signal-processing fault further down the imaging pipeline.</p>
                <ul>
                    <li>Continuous Mid-Operation Testing: Continuously checking pixel array health during normal operation, not just power-on.</li><li>Mid-Drive Failure Detection: Catching a pixel failure developing mid-drive that power-on-only testing would miss.</li><li>Known Synthetic Signal Injection: Feeding a known synthetic signal into the readout path to verify downstream processing.</li><li>Fault Localization: Distinguishing a genuine pixel-level defect from a signal-processing fault further downstream.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BIST runs continuously; pattern injection isolates pixel vs. processing faults}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Optical Crosstalk & Color Filter Array (CFA) Reliability</h3>
                <p>Optical crosstalk lets light intended for one pixel's color filter leak into an adjacent pixel, blurring color accuracy at the exact pixel pitch automotive sensors are pushing toward for higher resolution, making crosstalk suppression a direct enabler of continued pixel shrinkage.</p>
                <p>Color filter array reliability over automotive service life matters because the organic dyes typically used in CFAs can degrade under prolonged UV and thermal exposure, a degradation that shifts color response gradually enough to go unnoticed until it affects downstream perception algorithm accuracy.</p>
                <ul>
                    <li>Inter-Pixel Light Leakage: Letting light intended for one pixel's filter leak into an adjacent pixel.</li><li>Resolution-Pushing Significance: Mattering as a direct enabler of continued pixel shrinkage toward higher resolution.</li><li>Organic Dye Degradation Risk: Degrading from prolonged UV and thermal exposure in the CFA's organic dyes.</li><li>Gradual Perception Impact: Shifting color response gradually enough to go unnoticed until it affects perception accuracy.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Crosstalk suppression enables pixel shrinkage; CFA dyes degrade under UV}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive CMOS Image Sensors, SPAD and LiDAR Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in cmos image sensors, spad and lidar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>CDTI Depth (µm)</span><span class="ctrl-val" id="autoimaginglidar_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoimaginglidar_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoimaginglidar_l5_c1_val').innerText = this.value + ' %'; updateLab_autoimaginglidar_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoimaginglidar_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoimaginglidar_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoimaginglidar_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autoimaginglidar_5();">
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
                <div class="ro-label">Optical Crosstalk (%)</div>
                <div class="ro-val" id="autoimaginglidar_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoimaginglidar_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Automotive ASIL B/D Image Sensor Functional Safety?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l5_q1', 0)">A) Characterizing Unit Process Integration & Zero-Defect Manufacturing interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l5_q1', 1)">B) Assuming Unit Process Integration & Zero-Defect Manufacturing integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l5_q1', 2)">C) Unit Process Integration & Zero-Defect Manufacturing integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l5_q1', 3)">D) Validating Unit Process Integration & Zero-Defect Manufacturing interfaces against a different process revision than what ships to production.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Real-Time Pixel BIST and Test Pattern Injection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l5_q2', 1)">B) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l5_q2', 2)">C) Treating any deviation from the formula as measurement error by default.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l5_q2', 3)">D) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Optical Crosstalk & Color Filter Array (CFA) Reliability?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l5_q3', 0)">A) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l5_q3', 1)">B) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l5_q3', 2)">C) Skipping interface testing with the actual production process revision before ship.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l5_q3', 3)">D) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: CMOS Image Sensors, SPAD and LiDAR Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS Image Sensors, SPAD and LiDAR at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautooptic5_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Qualification for Optical Packages</h3>
                <p>AEC-Q100 qualification for optical packages extends standard semiconductor package qualification to also cover the optical elements, lens stack alignment, and transparent window seal, since these optical-specific elements have no equivalent in a standard non-optical automotive IC package.</p>
                <p>Qualifying the optical path specifically means verifying that lens-to-sensor alignment, once set during assembly, remains stable through every thermal and mechanical stress test in the AEC-Q100 suite, since any alignment drift directly degrades image sharpness in a way a purely electrical qualification test would never catch.</p>
                <ul>
                    <li>Optical-Specific Qualification Extension: Extending standard package qualification to cover lens stack and window seal.</li><li>No Non-Optical Equivalent: Addressing optical-specific elements with no equivalent in non-optical IC packages.</li><li>Alignment Stability Verification: Verifying lens-to-sensor alignment remains stable through every stress test.</li><li>Image-Sharpness-Specific Risk: Catching alignment drift that degrades image sharpness, which electrical tests alone would miss.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Optical package qualification verifies lens alignment survives stress testing}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>High-Temperature Dark Current Doubling & Fixed Pattern Noise</h3>
                <p>Dark current, the signal a pixel generates with no light present at all, roughly doubles for every fixed temperature increase as thermally-generated carriers accumulate faster at higher temperature, a predictable doubling relationship automotive sensor design must account for across the full operating temperature range.</p>
                <p>Fixed pattern noise compounds this challenge because dark current doesn't rise uniformly across every pixel, meaning the pixel-to-pixel variation in dark current itself grows at high temperature, producing a visible noise pattern that simple uniform dark-current subtraction can't fully correct.</p>
                <ul>
                    <li>Temperature-Driven Doubling: Roughly doubling dark current for every fixed temperature increase.</li><li>Thermally-Generated Carrier Accumulation: Accumulating thermally-generated carriers faster at higher temperature.</li><li>Non-Uniform Rise Across Pixels: Rising non-uniformly across pixels rather than uniformly at high temperature.</li><li>Uncorrectable-by-Subtraction Noise: Producing a noise pattern simple uniform dark-current subtraction can't fully correct.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Dark current doubles per temperature step; FPN rises non-uniformly with it}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Solar Radiation & UV Degradation of Micro-Lenses</h3>
                <p>Solar radiation and UV exposure degrade the organic materials typically used in automotive sensor micro-lenses, gradually yellowing or hazing the lens material in a way that reduces light transmission and shifts spectral response over years of vehicle service life.</p>
                <p>Because this degradation accumulates slowly and unevenly across the lens array depending on each pixel's specific sun exposure history, qualifying against it requires accelerated UV exposure testing that compresses years of real solar dose into a feasible test duration.</p>
                <ul>
                    <li>Organic Micro-Lens Degradation: Gradually yellowing or hazing organic micro-lens materials under UV exposure.</li><li>Transmission and Spectral Shift: Reducing light transmission and shifting spectral response over years of service.</li><li>Uneven Accumulation Pattern: Accumulating slowly and unevenly across the lens array based on sun exposure history.</li><li>Accelerated UV Test Requirement: Requiring accelerated testing that compresses years of real solar dose into a feasible duration.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{UV degradation accumulates unevenly, requiring accelerated dose testing}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive CMOS Image Sensors, SPAD and LiDAR Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in cmos image sensors, spad and lidar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sensor Temperature (°C)</span><span class="ctrl-val" id="autoimaginglidar_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoimaginglidar_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoimaginglidar_l6_c1_val').innerText = this.value + ' %'; updateLab_autoimaginglidar_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoimaginglidar_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoimaginglidar_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoimaginglidar_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autoimaginglidar_6();">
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
                <div class="ro-label">Dark Current (e⁻/pixel/s)</div>
                <div class="ro-val" id="autoimaginglidar_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoimaginglidar_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify AEC-Q100 Qualification for Optical Packages?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l6_q1', 0)">A) Relying exclusively on post-failure analysis of AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l6_q1', 1)">B) Assuming AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability's qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l6_q1', 2)">C) Treating edge-of-envelope behavior in AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability as someone else's problem to solve later.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l6_q1', 3)">D) Mastering AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in High-Temperature Dark Current Doubling & Fixed Pattern Noise?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l6_q2', 1)">B) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l6_q2', 2)">C) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Solar Radiation & UV Degradation of Micro-Lenses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l6_q3', 1)">B) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l6_q3', 2)">C) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: CMOS Image Sensors, SPAD and LiDAR AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS Image Sensors, SPAD and LiDAR at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautooptic6_name" placeholder="Enter your full name">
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
                <h3>FMCW Coherent LiDAR on Silicon Photonics</h3>
                <p>FMCW coherent LiDAR measures both distance and instantaneous relative velocity simultaneously from a single chirped-frequency laser sweep, extracting velocity directly from the Doppler shift in the returned signal rather than requiring a separate velocity-estimation step across multiple frames.</p>
                <p>Implementing this coherent detection scheme on silicon photonics integrates the laser modulation, waveguide routing, and coherent receiver all onto one chip, a level of integration that makes FMCW LiDAR's inherently more complex signal processing requirements practical to deploy at automotive cost and size targets.</p>
                <ul>
                    <li>Simultaneous Distance-Velocity Measurement: Measuring both distance and relative velocity from a single chirped sweep.</li><li>Doppler-Based Velocity Extraction: Extracting velocity directly from Doppler shift, not a separate multi-frame step.</li><li>Full-Chip Photonic Integration: Integrating laser modulation, waveguide routing, and coherent receiver onto one chip.</li><li>Automotive Cost/Size Enablement: Making FMCW's complex signal processing practical at automotive cost and size targets.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{FMCW extracts distance and Doppler velocity from one chirped sweep}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Solid-State Flash LiDAR Arrays for Autonomous Vehicles</h3>
                <p>Solid-state flash LiDAR illuminates the entire field of view simultaneously with a single pulse rather than scanning a beam point by point, eliminating the moving parts a mechanical scanning LiDAR depends on and directly improving automotive reliability through that mechanical simplicity.</p>
                <p>Achieving useful range from flash illumination requires concentrating enough optical power into a single pulse to generate a detectable return across the full field simultaneously, a power-density challenge mechanically-scanned systems avoid by concentrating the same total power into one narrow beam at a time instead.</p>
                <ul>
                    <li>Simultaneous Full-Field Illumination: Illuminating the entire field of view simultaneously with a single pulse.</li><li>Moving-Parts Elimination: Eliminating the moving parts a mechanical scanning LiDAR depends on.</li><li>Mechanical-Simplicity Reliability Gain: Directly improving reliability through mechanical simplicity.</li><li>Power-Density Range Challenge: Requiring concentrated optical power across the full field simultaneously for useful range.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Flash LiDAR trades scanning simplicity for a harder power-density challenge}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Vision & LiDAR Distinguished Fellow Honors</h3>
                <p>Distinguished Fellow recognition in automotive vision and LiDAR engineering is reserved for engineers who have advanced pixel architecture, SPAD detection physics, and coherent/flash LiDAR system integration across multiple automotive production generations.</p>
                <p>Fellows at this level typically define the sensing-architecture and qualification roadmap used to bring new automotive vision and LiDAR sensor families to production for a decade or more.</p>
                <ul>
                    <li>Fellow-Level Recognition: Honoring sustained innovation across pixel architecture spanning multiple generations.</li><li>Roadmap Ownership: Defining the sensing-architecture and qualification roadmap for future sensor families.</li><li>Cross-Program Mentorship: Training the next generation of automotive vision and LiDAR engineers.</li><li>Capstone Synthesis: Integrating pixel design, SPAD detection, coherent/flash LiDAR, and qualification into one discipline.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Criteria: } \textstyle\sum(\text{Innovations}) \ge \text{Threshold}, \quad \text{Mentees} \ge N_{\min}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive CMOS Image Sensors, SPAD and LiDAR Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in cmos image sensors, spad and lidar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Laser Peak Power (W)</span><span class="ctrl-val" id="autoimaginglidar_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoimaginglidar_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoimaginglidar_l7_c1_val').innerText = this.value + ' %'; updateLab_autoimaginglidar_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoimaginglidar_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoimaginglidar_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoimaginglidar_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autoimaginglidar_7();">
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
                <div class="ro-label">Max Detection Range (m)</div>
                <div class="ro-val" id="autoimaginglidar_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoimaginglidar_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of FMCW Coherent LiDAR on Silicon Photonics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l7_q1', 0)">A) Assuming the current spec for Autonomous Vehicles, Megawatt Powertrains & Fellow Honors will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l7_q1', 1)">B) Treating Autonomous Vehicles, Megawatt Powertrains & Fellow Honors as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l7_q1', 2)">C) At the frontier of Autonomous Vehicles, Megawatt Powertrains & Fellow Honors, the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l7_q1', 3)">D) Deferring next-generation Autonomous Vehicles, Megawatt Powertrains & Fellow Honors roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Solid-State Flash LiDAR Arrays for Autonomous Vehicles beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l7_q2', 1)">B) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l7_q2', 2)">C) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoimaginglidar_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Automotive Vision & LiDAR Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l7_q3', 1)">B) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l7_q3', 2)">C) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('autoimaginglidar_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoimaginglidar_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: CMOS Image Sensors, SPAD and LiDAR Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS Image Sensors, SPAD and LiDAR at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautooptic7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive Vision and LiDAR</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-OPTIC-908-L1-00000000-VERIFIED</div>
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
    "autoimaginglidar_l1_q1": {
        "correct": 1,
        "exp": "Automotive Imaging & LiDAR Fundamentals is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for CMOS Image Sensors, SPAD and LiDAR."
    },
    "autoimaginglidar_l1_q2": {
        "correct": 2,
        "exp": "High Dynamic Range (HDR > 120 dB) Imaging is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for CMOS Image Sensors, SPAD and LiDAR."
    },
    "autoimaginglidar_l1_q3": {
        "correct": 3,
        "exp": "Time-of-Flight (ToF) & Single-Photon Avalanche Diodes (SPAD) is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for CMOS Image Sensors, SPAD and LiDAR."
    },
    "autoimaginglidar_l2_q1": {
        "correct": 3,
        "exp": "Executing Pinned Photodiode (PPD) 4T Pixel Architectures requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoimaginglidar_l2_q2": {
        "correct": 1,
        "exp": "Executing Backside Illumination (BSI) & Deep Trench Isolation (CDTI) requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoimaginglidar_l2_q3": {
        "correct": 0,
        "exp": "Executing LED Flicker Mitigation (LFM) Pixel Designs requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoimaginglidar_l3_q1": {
        "correct": 1,
        "exp": "Materials science in SPAD Avalanche Breakdown Physics & Guard Rings is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoimaginglidar_l3_q2": {
        "correct": 2,
        "exp": "Materials science in Photon Detection Probability (PDP) & Dark Count Rate (DCR) is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoimaginglidar_l3_q3": {
        "correct": 0,
        "exp": "Materials science in Direct ToF (dToF) Multichannel LiDAR Sensors is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoimaginglidar_l4_q1": {
        "correct": 2,
        "exp": "Quantitative modeling of Automotive Grade Stacked Wafer-to-Wafer (Cu-Cu) Hybrid Bonding relies on rigorous device physics described by the governing relationship $\\text{QE}(\\lambda) = (1 - R(\\lambda)) \\cdot (1 - \\exp(-\\alpha(\\lambda) \\cdot d_{\\text{si}}))$."
    },
    "autoimaginglidar_l4_q2": {
        "correct": 2,
        "exp": "Quantitative modeling of Sub-Micron Pixel Pitch & Quantum Efficiency in Near-IR (940nm) relies on rigorous device physics described by the governing relationship $\\text{QE}(\\lambda) = (1 - R(\\lambda)) \\cdot (1 - \\exp(-\\alpha(\\lambda) \\cdot d_{\\text{si}}))$."
    },
    "autoimaginglidar_l4_q3": {
        "correct": 2,
        "exp": "Quantitative modeling of Near-Infrared (NIR) Deep Silicon Absorbers relies on rigorous device physics described by the governing relationship $\\text{QE}(\\lambda) = (1 - R(\\lambda)) \\cdot (1 - \\exp(-\\alpha(\\lambda) \\cdot d_{\\text{si}}))$."
    },
    "autoimaginglidar_l5_q1": {
        "correct": 2,
        "exp": "High-volume fab integration of Automotive ASIL B/D Image Sensor Functional Safety requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoimaginglidar_l5_q2": {
        "correct": 3,
        "exp": "High-volume fab integration of Real-Time Pixel BIST and Test Pattern Injection requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoimaginglidar_l5_q3": {
        "correct": 3,
        "exp": "High-volume fab integration of Optical Crosstalk & Color Filter Array (CFA) Reliability requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoimaginglidar_l6_q1": {
        "correct": 3,
        "exp": "Leading fabs qualify AEC-Q100 Qualification for Optical Packages using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoimaginglidar_l6_q2": {
        "correct": 1,
        "exp": "Leading fabs qualify High-Temperature Dark Current Doubling & Fixed Pattern Noise using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoimaginglidar_l6_q3": {
        "correct": 2,
        "exp": "Leading fabs qualify Solar Radiation & UV Degradation of Micro-Lenses using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoimaginglidar_l7_q1": {
        "correct": 2,
        "exp": "Fellow-tier innovations in FMCW Coherent LiDAR on Silicon Photonics push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoimaginglidar_l7_q2": {
        "correct": 2,
        "exp": "Fellow-tier innovations in Solid-State Flash LiDAR Arrays for Autonomous Vehicles push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoimaginglidar_l7_q3": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Automotive Vision & LiDAR Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "CMOS Image Sensors, SPAD and LiDAR Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS Image Sensors, SPAD and LiDAR at Level 1."
    },
    "2": {
        "title": "CMOS Image Sensors, SPAD and LiDAR Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS Image Sensors, SPAD and LiDAR at Level 2."
    },
    "3": {
        "title": "CMOS Image Sensors, SPAD and LiDAR Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS Image Sensors, SPAD and LiDAR at Level 3."
    },
    "4": {
        "title": "CMOS Image Sensors, SPAD and LiDAR Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS Image Sensors, SPAD and LiDAR at Level 4."
    },
    "5": {
        "title": "CMOS Image Sensors, SPAD and LiDAR Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS Image Sensors, SPAD and LiDAR at Level 5."
    },
    "6": {
        "title": "CMOS Image Sensors, SPAD and LiDAR AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS Image Sensors, SPAD and LiDAR at Level 6."
    },
    "7": {
        "title": "CMOS Image Sensors, SPAD and LiDAR Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS Image Sensors, SPAD and LiDAR at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautooptic' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-OPTIC-908-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autoimaginglidar_1() {

                    var c1 = parseFloat(document.getElementById('autoimaginglidar_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autoimaginglidar_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoimaginglidar_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autoimaginglidar_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoimaginglidar_2() {

                    var c1 = parseFloat(document.getElementById('autoimaginglidar_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autoimaginglidar_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoimaginglidar_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autoimaginglidar_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoimaginglidar_3() {

                    var c1 = parseFloat(document.getElementById('autoimaginglidar_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autoimaginglidar_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoimaginglidar_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autoimaginglidar_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoimaginglidar_4() {

                    var c1 = parseFloat(document.getElementById('autoimaginglidar_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autoimaginglidar_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoimaginglidar_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autoimaginglidar_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoimaginglidar_5() {

                    var c1 = parseFloat(document.getElementById('autoimaginglidar_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autoimaginglidar_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoimaginglidar_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autoimaginglidar_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoimaginglidar_6() {

                    var c1 = parseFloat(document.getElementById('autoimaginglidar_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autoimaginglidar_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoimaginglidar_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autoimaginglidar_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoimaginglidar_7() {

                    var c1 = parseFloat(document.getElementById('autoimaginglidar_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autoimaginglidar_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoimaginglidar_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autoimaginglidar_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autoimaginglidar_1();
    updateLab_autoimaginglidar_2();
    updateLab_autoimaginglidar_3();
    updateLab_autoimaginglidar_4();
    updateLab_autoimaginglidar_5();
    updateLab_autoimaginglidar_6();
    updateLab_autoimaginglidar_7();
    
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
