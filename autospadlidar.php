<?php
// CFS Automotive SPAD and LiDAR Sensors
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive SPAD and LiDAR Sensors | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive SPAD and LiDAR Sensors: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass covering Geiger-mode SPAD physics, dToF picosecond TDCs, 100klux ambient sunlight rejection, 3D wafer stacking, and 250m long-range automotive LiDAR.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autospadlidar.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive SPAD and LiDAR Sensors | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass covering Geiger-mode SPAD physics, dToF picosecond TDCs, 100klux ambient sunlight rejection, 3D wafer stacking, and 250m long-range automotive LiDAR.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autospadlidar.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autospadlidar.php" style="color: #76b900; font-weight: 700;">Automotive SPAD and LiDAR Sensors <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> SPAD & LiDAR Masterclass
    </div>
    <h1>Automotive SPAD and LiDAR Sensors</h1>
    <p>7-level masterclass covering Geiger-mode SPAD physics, dToF picosecond TDCs, 100klux ambient sunlight rejection, 3D wafer stacking, and 250m long-range automotive LiDAR.</p>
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
                <h3>Single-Photon Avalanche Diode (SPAD) Fundamentals</h3>
                <p>A SPAD operates with its PN junction biased above its breakdown voltage, a condition called Geiger mode, so that a single absorbed photon generating just one electron-hole pair can trigger a self-sustaining avalanche multiplication producing a large, easily detectable current pulse.</p>
                <p>Automotive LiDAR systems rely on this single-photon sensitivity specifically because detecting weak reflections from distant, low-reflectivity objects at long range requires a sensor capable of registering individual photon arrivals, a sensitivity level conventional photodiodes operating below breakdown cannot achieve.</p>
                <ul>
                    <li><strong>Geiger-Mode Single-Photon Trigger:</strong> Biasing above breakdown lets a single absorbed photon trigger self-sustaining avalanche multiplication, producing an easily detectable pulse from one photon.</li><li><strong>Long-Range Weak-Signal Necessity:</strong> Detecting distant, low-reflectivity objects requires single-photon sensitivity, a level conventional below-breakdown photodiodes cannot provide.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(\text{avalanche trigger}) \to 1 \text{ per absorbed photon, when } V_{\text{bias}} > V_{\text{breakdown}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Geiger-Mode Operation & Breakdown Field (E &gt; 3×10⁵ V/cm)</h3>
                <p>Operating in Geiger mode requires the junction's internal electric field to exceed roughly 3×10⁵ V/cm at breakdown, a field strength intense enough that a single carrier pair can trigger impact ionization cascading into the full avalanche multiplication event.</p>
                <p>Automotive SPAD process qualification validates breakdown field uniformity across every pixel in the array, since a pixel with locally elevated field due to doping or geometric non-uniformity would exhibit premature breakdown or elevated dark counts relative to its neighbors, directly degrading that specific pixel's performance.</p>
                <ul>
                    <li><strong>Field Threshold for Cascade Trigger:</strong> Breakdown field above ~3×10⁵ V/cm provides the intensity needed for a single carrier pair to trigger cascading impact ionization into full avalanche.</li><li><strong>Pixel-Level Field Uniformity Requirement:</strong> Local field non-uniformity from doping or geometric variation causes premature breakdown or elevated dark counts in specific pixels, degrading their individual performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{breakdown}} > 3 \times 10^5\ \text{V/cm}, \quad \text{uniformity validated pixel-by-pixel across the array}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Direct Time-of-Flight (dToF) Distance Calculation</h3>
                <p>Direct time-of-flight LiDAR measures the elapsed time between emitting a laser pulse and detecting its reflection, calculating distance directly from this time delay and the known speed of light, a conceptually simple measurement that depends critically on precise timestamp resolution.</p>
                <p>Automotive dToF LiDAR qualification validates timing resolution specifically against the ranging precision automotive applications require, since centimeter-level ranging accuracy demands picosecond-scale timing resolution, a precision requirement that directly drives the time-to-digital converter architecture the system must employ.</p>
                <ul>
                    <li><strong>Direct Time-Delay Distance Calculation:</strong> Distance calculated directly from elapsed time between pulse emission and reflection detection, using the known speed of light.</li><li><strong>Timing-Resolution-to-Ranging-Precision Link:</strong> Centimeter-level ranging accuracy demands picosecond-scale timing resolution, directly driving the required time-to-digital converter architecture.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d = \frac{c \cdot t_{\text{ToF}}}{2}, \quad \sigma_d = \frac{c \cdot \sigma_{t_{\text{ToF}}}}{2}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive SPAD and LiDAR Sensors Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive spad and lidar sensors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>TDC Timing Bin (ps)</span><span class="ctrl-val" id="autospadlidar_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autospadlidar_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autospadlidar_l1_c1_val').innerText = this.value + ' %'; updateLab_autospadlidar_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autospadlidar_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autospadlidar_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autospadlidar_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autospadlidar_1();">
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
                <div class="ro-label">dToF Ranging Precision (cm)</div>
                <div class="ro-val" id="autospadlidar_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autospadlidar_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autospadlidar_l1_q1">
            <div class="quiz-q-text">Why does biasing a SPAD junction above its breakdown voltage specifically enable single-photon sensitivity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l1_q1', 0)">A) A single absorbed photon generating one electron-hole pair can trigger a self-sustaining avalanche multiplication producing a large, easily detectable current pulse</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l1_q1', 1)">B) Operating above breakdown voltage always prevents any avalanche multiplication from occurring</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l1_q1', 2)">C) Single-photon sensitivity requires operating well below the junction's breakdown voltage</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l1_q1', 3)">D) Avalanche multiplication only occurs when multiple photons arrive simultaneously, never from a single photon</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospadlidar_l1_q2">
            <div class="quiz-q-text">Why does automotive SPAD process qualification validate breakdown field uniformity across every pixel in the array?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l1_q2', 0)">A) A pixel with locally elevated field due to doping or geometric non-uniformity would exhibit premature breakdown or elevated dark counts relative to its neighbors</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l1_q2', 1)">B) Breakdown field is always perfectly uniform across every pixel regardless of doping or geometric variation</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l1_q2', 2)">C) Pixel-to-pixel field variation has no relationship to dark count rate or breakdown behavior</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l1_q2', 3)">D) Only the array's average breakdown field matters, with individual pixel variation being irrelevant</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospadlidar_l1_q3">
            <div class="quiz-q-text">Why does centimeter-level automotive ranging accuracy demand picosecond-scale timing resolution in dToF LiDAR?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l1_q3', 0)">A) Distance is calculated directly from elapsed time using the speed of light, so achieving fine ranging precision requires correspondingly fine timing resolution</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l1_q3', 1)">B) Ranging accuracy has no mathematical relationship to the timing resolution of the measurement system</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l1_q3', 2)">C) Centimeter-level accuracy can always be achieved regardless of how coarse the timing resolution is</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l1_q3', 3)">D) Picosecond timing resolution is only relevant for velocity measurement, never for distance calculation</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive SPAD and LiDAR Sensors Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SPAD and LiDAR Sensors at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautospad91_name" placeholder="Enter your full name">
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
                <h3>Photon Detection Probability (PDP) & Spectral Sensitivity (905nm / 940nm)</h3>
                <p>Photon detection probability combines the SPAD's quantum efficiency at absorbing an incoming photon with the probability that absorption actually triggers an avalanche event, and this combined probability varies significantly with photon wavelength, peaking differently for 905nm versus 940nm automotive LiDAR laser wavelengths.</p>
                <p>Automotive LiDAR wavelength selection between 905nm and 940nm involves a direct tradeoff with SPAD PDP, since 940nm benefits from reduced solar background interference due to an atmospheric water vapor absorption band at that wavelength, but typical silicon SPAD PDP is often lower at 940nm than at 905nm, requiring the system design to weigh these competing effects together.</p>
                <ul>
                    <li><strong>Combined Absorption-Trigger Probability:</strong> PDP combines quantum efficiency for photon absorption with avalanche-trigger probability, varying significantly by wavelength.</li><li><strong>Wavelength Selection Tradeoff:</strong> 940nm benefits from reduced solar background via an atmospheric absorption band, but typical silicon SPAD PDP is often lower there than at 905nm, requiring weighted system-level tradeoff.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$PDP(\lambda) = \eta_{\text{absorption}}(\lambda) \times P_{\text{avalanche trigger}}(\lambda)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Dark Count Rate (DCR) & Afterpulsing Probability</h3>
                <p>Dark count rate measures spurious avalanche events triggered without any actual photon absorption, typically from thermally generated carriers, while afterpulsing describes a secondary spurious avalanche triggered by a carrier trapped during a prior avalanche event and later released, a distinct mechanism from thermal dark counts.</p>
                <p>Automotive SPAD qualification tracks DCR and afterpulsing probability as separate noise metrics since they respond to different mitigation strategies, with DCR primarily addressed through reduced operating temperature and improved crystal quality, while afterpulsing is primarily addressed through quenching circuit design and dead-time management after each avalanche event.</p>
                <ul>
                    <li><strong>Two Distinct Spurious-Count Mechanisms:</strong> DCR arises from thermally generated carriers with no photon absorption; afterpulsing arises from a trapped carrier released from a prior avalanche, a distinct mechanism.</li><li><strong>Mechanism-Specific Mitigation:</strong> DCR responds to temperature reduction and crystal quality improvement; afterpulsing responds to quenching circuit design and dead-time management, requiring separate tracking.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{NoiseRate}_{\text{total}} = DCR + P_{\text{afterpulse}} \cdot \text{TriggerRate}, \quad \text{independently mitigated}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Guard Ring Design for Premature Edge Breakdown (PEB) Prevention</h3>
                <p>A guard ring structure surrounding the SPAD's active junction area reduces the electric field concentration at the junction's lateral edge, preventing premature edge breakdown that would otherwise occur at a lower voltage than the intended planar breakdown at the junction's main active area.</p>
                <p>Automotive guard ring qualification validates that edge breakdown voltage exceeds the planar active-area breakdown voltage by an adequate margin across the full automotive temperature range, since a guard ring design adequate at one temperature does not automatically guarantee the same margin at a different temperature where breakdown voltage itself shifts.</p>
                <ul>
                    <li><strong>Edge Field Reduction Function:</strong> The guard ring reduces lateral edge field concentration, preventing premature breakdown at a lower voltage than the intended planar active-area breakdown.</li><li><strong>Temperature-Range Margin Validation:</strong> Adequate edge-vs-planar breakdown margin at one temperature does not guarantee the same margin at a different temperature where breakdown voltage itself shifts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{BR,\text{edge}} > V_{BR,\text{planar}} + \text{margin}, \quad \text{validated across full automotive } T \text{ range}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive SPAD and LiDAR Sensors Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive spad and lidar sensors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Excess Bias Voltage Vex (V)</span><span class="ctrl-val" id="autospadlidar_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autospadlidar_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autospadlidar_l2_c1_val').innerText = this.value + ' %'; updateLab_autospadlidar_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autospadlidar_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autospadlidar_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autospadlidar_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autospadlidar_2();">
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
                <div class="ro-label">SPAD PDP @ 940nm (%)</div>
                <div class="ro-val" id="autospadlidar_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autospadlidar_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autospadlidar_l2_q1">
            <div class="quiz-q-text">Why does automotive LiDAR wavelength selection between 905nm and 940nm involve a tradeoff rather than a clearly superior choice?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l2_q1', 0)">A) 940nm benefits from reduced solar background via an atmospheric absorption band, but typical silicon SPAD PDP is often lower at 940nm than at 905nm</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l2_q1', 1)">B) 905nm and 940nm always produce identical photon detection probability and solar background interference</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l2_q1', 2)">C) 940nm always provides both higher PDP and lower solar background than 905nm with no tradeoff</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l2_q1', 3)">D) Wavelength selection has no relationship to either photon detection probability or solar background rejection</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospadlidar_l2_q2">
            <div class="quiz-q-text">Why are dark count rate and afterpulsing probability tracked as separate noise metrics in automotive SPAD qualification?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l2_q2', 0)">A) They respond to different mitigation strategies — DCR to temperature reduction and crystal quality, afterpulsing to quenching circuit design and dead-time management</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l2_q2', 1)">B) DCR and afterpulsing are caused by exactly the same underlying physical mechanism</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l2_q2', 2)">C) Afterpulsing can only be addressed through reduced operating temperature, identical to DCR mitigation</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l2_q2', 3)">D) Tracking these two noise sources separately provides no additional diagnostic or mitigation value</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospadlidar_l2_q3">
            <div class="quiz-q-text">Why must guard ring edge breakdown margin be validated across the full automotive temperature range rather than at a single temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l2_q3', 0)">A) A guard ring design adequate at one temperature does not automatically guarantee the same margin at a different temperature where breakdown voltage itself shifts</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l2_q3', 1)">B) Guard ring margin is always completely independent of operating temperature</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l2_q3', 2)">C) Breakdown voltage never actually shifts with temperature in any SPAD device</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l2_q3', 3)">D) A single-temperature validation always perfectly predicts margin at every other operating temperature</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive SPAD and LiDAR Sensors Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SPAD and LiDAR Sensors at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautospad92_name" placeholder="Enter your full name">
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
                <h3>Time-to-Digital Converter (TDC) Arrays on Silicon</h3>
                <p>Each TDC measures the precise arrival time of a detected photon's avalanche pulse relative to the laser emission trigger, converting this timing into a digital value, and automotive SPAD LiDAR arrays require a dedicated TDC per pixel or shared across a small pixel cluster to process the high photon arrival rates automotive scenes produce.</p>
                <p>Automotive TDC array qualification validates timing resolution consistency across every TDC instance in a large array, since TDC-to-TDC timing variation introduces a pixel-dependent ranging error that would manifest as spatial distortion in the reconstructed 3D point cloud rather than a simple uniform range offset.</p>
                <ul>
                    <li><strong>Per-Pixel Timing Digitization:</strong> Each TDC converts photon arrival timing relative to laser trigger into a digital value, requiring dedicated or clustered TDC resources to handle automotive photon arrival rates.</li><li><strong>Cross-TDC Consistency Requirement:</strong> TDC-to-TDC timing variation introduces pixel-dependent ranging error appearing as spatial point-cloud distortion, not a simple uniform offset, requiring array-wide consistency validation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{point cloud distortion}} \propto \sigma_{\text{TDC-to-TDC timing variation}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Digital Silicon Photomultipliers (SiPM / dSiPM)</h3>
                <p>A digital silicon photomultiplier combines many individual SPAD microcells into a single macro-pixel, with each microcell's digital output summed to produce a signal proportional to the number of photons detected simultaneously, extending dynamic range beyond what a single SPAD's binary photon-or-no-photon output alone provides.</p>
                <p>Automotive dSiPM qualification validates that microcell-to-microcell performance variation within a single macro-pixel stays bounded, since a macro-pixel's effective photon-counting linearity depends on all its constituent microcells behaving consistently, with a few significantly underperforming or overperforming microcells distorting the macro-pixel's overall response from the ideal linear photon-counting behavior.</p>
                <ul>
                    <li><strong>Microcell-Summing Dynamic Range Extension:</strong> Combining many SPAD microcells with summed digital outputs extends dynamic range beyond a single SPAD's binary photon-or-no-photon output.</li><li><strong>Microcell Consistency Requirement:</strong> Macro-pixel photon-counting linearity depends on consistent microcell behavior; a few outlier microcells distort the overall response from ideal linear counting.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{photons,detected}} \approx \sum_{i=1}^{N_{\text{microcells}}} \mathbb{1}[\text{microcell}_i \text{ triggered}], \quad \text{valid when microcells behave consistently}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Quenching Circuits: Passive vs Active Fast Quenching</h3>
                <p>A quenching circuit terminates the self-sustaining avalanche current after detection, with passive quenching using a simple series resistor that naturally limits current and lets the junction voltage recover slowly, while active quenching uses dedicated circuitry to rapidly sense the avalanche and actively drive the voltage back down, dramatically shortening dead time.</p>
                <p>Automotive active quenching qualification validates that the faster recovery this circuitry provides does not introduce its own timing jitter into the quench-and-recharge cycle, since a quenching circuit fast enough to minimize dead time but inconsistent in its exact recovery timing would introduce a new timing error source the slower, more predictable passive approach would not have presented.</p>
                <ul>
                    <li><strong>Passive vs Active Recovery Mechanism:</strong> Passive quenching uses a simple resistor with slow natural recovery; active quenching uses dedicated circuitry for rapid sensing and voltage drive-down, dramatically shortening dead time.</li><li><strong>Speed-vs-Jitter Tradeoff:</strong> Faster active quenching recovery must be validated not to introduce its own quench-cycle timing jitter, a new error source slower passive quenching would not present.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{dead,active}} \ll t_{\text{dead,passive}}, \quad \text{jitter}_{\text{active quench cycle}} \text{ must be independently validated}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive SPAD and LiDAR Sensors Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive spad and lidar sensors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Active Quench Pull-Down Strength</span><span class="ctrl-val" id="autospadlidar_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autospadlidar_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autospadlidar_l3_c1_val').innerText = this.value + ' %'; updateLab_autospadlidar_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autospadlidar_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autospadlidar_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autospadlidar_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autospadlidar_3();">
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
                <div class="ro-label">SPAD Dead Time (ns)</div>
                <div class="ro-val" id="autospadlidar_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autospadlidar_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autospadlidar_l3_q1">
            <div class="quiz-q-text">Why does TDC-to-TDC timing variation in a large SPAD array produce spatial distortion in the reconstructed point cloud rather than a simple uniform range offset?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l3_q1', 0)">A) Timing variation that differs pixel-by-pixel introduces a pixel-dependent ranging error, which appears as spatial distortion rather than a single global offset</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l3_q1', 1)">B) TDC-to-TDC timing variation always produces exactly the same ranging error across every pixel</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l3_q1', 2)">C) Point cloud distortion has no relationship to timing consistency between individual TDC instances</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l3_q1', 3)">D) A uniform range offset and spatial distortion are always mathematically identical effects</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospadlidar_l3_q2">
            <div class="quiz-q-text">Why does a dSiPM macro-pixel's photon-counting linearity depend on consistent behavior across all its constituent microcells?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l3_q2', 0)">A) A few significantly underperforming or overperforming microcells distort the macro-pixel's overall response from the ideal linear photon-counting behavior</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l3_q2', 1)">B) Macro-pixel linearity is entirely independent of how consistently individual microcells behave</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l3_q2', 2)">C) Any single microcell's performance always perfectly represents the behavior of every other microcell in the macro-pixel</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l3_q2', 3)">D) Microcell-to-microcell variation always improves rather than degrades overall macro-pixel linearity</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospadlidar_l3_q3">
            <div class="quiz-q-text">Why must active quenching circuit qualification validate quench-cycle timing jitter, not just confirm the circuit achieves shorter dead time than passive quenching?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l3_q3', 0)">A) A quenching circuit fast enough to minimize dead time but inconsistent in its exact recovery timing introduces a new timing error source that slower passive quenching would not present</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l3_q3', 1)">B) Active quenching circuits never actually introduce any additional timing jitter compared to passive quenching</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l3_q3', 2)">C) Dead time reduction and timing jitter are always completely unrelated properties of a quenching circuit</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l3_q3', 3)">D) Passive quenching circuits always exhibit more timing jitter than active quenching circuits</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive SPAD and LiDAR Sensors Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SPAD and LiDAR Sensors at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautospad93_name" placeholder="Enter your full name">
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
                <h3>Automotive High-Ambient Sunlight Rejection (&gt;100 klux)</h3>
                <p>Direct sunlight produces an enormous background photon flux compared to a weak laser reflection, and automotive SPAD LiDAR must reliably distinguish genuine reflected laser photons from this overwhelming solar background even under direct high-ambient conditions exceeding 100,000 lux.</p>
                <p>Automotive sunlight rejection qualification validates detection performance specifically at this high-ambient extreme rather than only at moderate ambient light levels, since background-driven false trigger rate scales with ambient photon flux, meaning a system performing adequately at moderate ambient light could still be overwhelmed by false triggers under direct high-sun conditions that were never tested.</p>
                <ul>
                    <li><strong>Overwhelming Background Flux Challenge:</strong> Direct sunlight produces enormous background photon flux compared to weak laser reflections, requiring reliable discrimination even above 100,000 lux ambient.</li><li><strong>High-Ambient-Specific Validation:</strong> False trigger rate scales with ambient flux, so moderate-ambient-adequate performance does not guarantee adequate performance under untested direct-sun extremes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{FalseTriggerRate} \propto \Phi_{\text{ambient}}(\text{lux}), \quad \text{must be validated at} > 100\text{klux specifically}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Histogramming Time Correlated Single Photon Counting (TCSPC)</h3>
                <p>TCSPC accumulates many individual photon arrival timestamps across repeated laser pulses into a histogram, with the histogram peak corresponding to the actual target distance while background and noise photons distribute more uniformly across the full timing range, statistically separating signal from noise even when individual photon detections alone cannot distinguish signal from background.</p>
                <p>Automotive TCSPC qualification validates histogram peak detection reliability specifically under high background photon rates, since a histogram built from a large number of background-dominated timestamps requires the peak-finding algorithm to reliably identify a genuine but statistically modest signal peak against substantial background noise distributed across the histogram.</p>
                <ul>
                    <li><strong>Statistical Signal-Noise Separation:</strong> Accumulated timestamp histograms separate signal (concentrated peak) from noise (uniformly distributed) statistically, even when individual photon detections cannot distinguish them.</li><li><strong>High-Background Peak-Detection Validation:</strong> Peak-finding algorithm reliability must specifically be validated under high background rates, where a modest genuine signal peak competes against substantial distributed noise.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$H(t) = H_{\text{signal}}(t) + H_{\text{background}}(t), \quad H_{\text{signal}} \text{ peaked}, \quad H_{\text{background}} \text{ approximately uniform}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Statistical Coincidence Detection and Noise Floor Suppression</h3>
                <p>Coincidence detection requires multiple SPAD pixels or multiple avalanche events within a narrow time window to register a valid detection, suppressing random uncorrelated noise events like dark counts that are statistically unlikely to coincide precisely across multiple independent pixels within that same narrow window.</p>
                <p>Automotive coincidence detection qualification validates the tradeoff between noise suppression strength and genuine signal sensitivity loss, since requiring coincidence across more pixels or a narrower time window suppresses more noise but also discards some genuine but weak single-pixel detections that fail to coincide purely due to normal statistical photon arrival timing variation rather than being actual noise.</p>
                <ul>
                    <li><strong>Coincidence-Based Noise Rejection:</strong> Requiring multiple pixels or events to coincide within a narrow window suppresses random uncorrelated noise, statistically unlikely to coincide precisely by chance.</li><li><strong>Sensitivity-vs-Suppression Tradeoff:</strong> Stricter coincidence requirements suppress more noise but also discard genuine weak detections that fail to coincide due to normal statistical timing variation, not actual noise.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(\text{noise coincidence}) \approx (DCR \cdot \Delta t)^{N_{\text{coincidence}}}, \quad \text{suppressed exponentially with } N_{\text{coincidence}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive SPAD and LiDAR Sensors Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive spad and lidar sensors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Sunlight Level (klux)</span><span class="ctrl-val" id="autospadlidar_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autospadlidar_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autospadlidar_l4_c1_val').innerText = this.value + ' %'; updateLab_autospadlidar_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autospadlidar_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autospadlidar_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autospadlidar_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autospadlidar_4();">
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
                <div class="ro-label">Target Signal-to-Noise Ratio</div>
                <div class="ro-val" id="autospadlidar_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autospadlidar_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autospadlidar_l4_q1">
            <div class="quiz-q-text">Why must automotive sunlight rejection qualification specifically test performance at direct high-ambient conditions above 100,000 lux, not just moderate ambient light?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l4_q1', 0)">A) Background-driven false trigger rate scales with ambient photon flux, so a system adequate at moderate light could be overwhelmed by false triggers under untested high-sun extremes</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l4_q1', 1)">B) False trigger rate is always completely independent of ambient light intensity</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l4_q1', 2)">C) A system validated at moderate ambient light levels is always guaranteed to perform adequately at any higher ambient level</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l4_q1', 3)">D) Direct sunlight conditions above 100,000 lux never actually occur in real automotive driving scenarios</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospadlidar_l4_q2">
            <div class="quiz-q-text">Why must TCSPC peak-detection algorithm reliability specifically be validated under high background photon rates?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l4_q2', 0)">A) A histogram built from many background-dominated timestamps requires the peak-finding algorithm to reliably identify a genuine but statistically modest signal peak against substantial distributed noise</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l4_q2', 1)">B) Signal and background photons always produce identical histogram distributions regardless of background rate</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l4_q2', 2)">C) Peak-detection algorithms always perform identically well regardless of how much background noise is present</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l4_q2', 3)">D) High background photon rates always make the signal peak easier, not harder, to identify in the histogram</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospadlidar_l4_q3">
            <div class="quiz-q-text">Why does requiring coincidence across more pixels or a narrower time window both suppress more noise and risk discarding genuine weak signals?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l4_q3', 0)">A) Stricter coincidence requirements suppress more noise but also discard genuine weak detections that fail to coincide due to normal statistical photon arrival timing variation, not actual noise</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l4_q3', 1)">B) Stricter coincidence requirements always suppress noise with zero effect on genuine signal detections</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l4_q3', 2)">C) Coincidence detection strictness has no relationship to either noise suppression or genuine signal sensitivity</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l4_q3', 3)">D) Genuine signal detections always coincide perfectly regardless of how strict the coincidence window is set</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive SPAD and LiDAR Sensors Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SPAD and LiDAR Sensors at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautospad94_name" placeholder="Enter your full name">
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
                <h3>3D Stacked SPAD-to-Logic Heterogeneous Packaging</h3>
                <p>3D stacking bonds a dedicated SPAD sensor die to a separate logic die containing TDCs, histogramming, and signal processing circuitry, allowing each die to be fabricated on a process technology optimized specifically for its own function rather than compromising either SPAD performance or digital logic density to accommodate the other on a single shared die.</p>
                <p>Automotive 3D stacked LiDAR packaging qualification validates the inter-die electrical connection density and signal integrity specifically, since a large-format SPAD array generates an enormous number of per-pixel signals that must cross from the sensor die to the logic die without introducing crosstalk or timing skew that would degrade the TDC timing precision the logic die is meant to deliver.</p>
                <ul>
                    <li><strong>Process-Optimized Dual-Die Architecture:</strong> Separate SPAD and logic dies on their own optimized process technologies avoid compromising either SPAD performance or digital logic density on a single shared die.</li><li><strong>Inter-Die Signal Integrity Validation:</strong> The enormous per-pixel signal count crossing between dies must avoid crosstalk or timing skew that would degrade the logic die's intended TDC timing precision.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Skew}_{\text{inter-die}} \ll \sigma_{t_{\text{ToF}}} \quad \text{(must stay small relative to the timing precision TDC delivers)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Through-Silicon Vias (TSV) in BSI SPAD Arrays</h3>
                <p>Backside-illuminated SPAD arrays route light to the junction from the backside while routing electrical signals out through the frontside, requiring through-silicon vias to connect frontside circuitry through the full wafer thickness, a structure that must avoid disturbing the backside illumination path the array's photon-detection performance depends on.</p>
                <p>Automotive BSI SPAD TSV qualification validates that via placement and fabrication process do not introduce stray light paths or electrical crosstalk into neighboring SPAD pixels, since a TSV positioned or processed carelessly near the sensitive junction region could introduce exactly the kind of localized performance variation the array's pixel-to-pixel uniformity qualification is designed to catch.</p>
                <ul>
                    <li><strong>BSI-TSV Coexistence Requirement:</strong> TSVs connecting frontside circuitry through the full wafer must avoid disturbing the backside illumination path the array's photon-detection performance depends on.</li><li><strong>Stray-Light and Crosstalk Validation:</strong> Careless TSV placement or processing near the junction region risks introducing stray light paths or crosstalk, producing exactly the localized performance variation uniformity qualification targets.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PixelUniformity}(\text{near TSV}) \text{ must match PixelUniformity(far from TSV)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Microlens Array Concentration for Fill Factor Boosting (&gt;70%)</h3>
                <p>A SPAD pixel's active sensing area is typically smaller than its total pixel footprint once guard rings, isolation, and readout circuitry are accounted for, and a microlens placed over each pixel focuses incoming light that would otherwise land on inactive area back onto the smaller active sensing region, boosting effective fill factor above 70%.</p>
                <p>Automotive microlens array qualification validates focusing accuracy across the full array specifically at the oblique incident angles real automotive LiDAR optical paths actually present, since a microlens optimized for normal-incidence light alone may lose much of its concentration benefit for light arriving at the off-axis angles typical of a wide field-of-view automotive LiDAR system.</p>
                <ul>
                    <li><strong>Inactive-Area Light Recovery:</strong> A microlens focuses light that would otherwise land on inactive pixel area back onto the smaller active sensing region, boosting effective fill factor above 70%.</li><li><strong>Oblique-Angle Validation Requirement:</strong> Focusing optimized only for normal incidence can lose much of its benefit at the off-axis angles a wide field-of-view automotive LiDAR system actually presents.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EffectiveFillFactor} = \text{FillFactor}_{\text{geometric}} \times \eta_{\text{microlens concentration}}(\theta_{\text{incidence}})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive SPAD and LiDAR Sensors Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive spad and lidar sensors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Microlens Curvature Radius (µm)</span><span class="ctrl-val" id="autospadlidar_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autospadlidar_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autospadlidar_l5_c1_val').innerText = this.value + ' %'; updateLab_autospadlidar_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autospadlidar_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autospadlidar_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autospadlidar_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autospadlidar_5();">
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
                <div class="ro-label">Effective Fill Factor (%)</div>
                <div class="ro-val" id="autospadlidar_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autospadlidar_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autospadlidar_l5_q1">
            <div class="quiz-q-text">Why does 3D stacking a SPAD sensor die with a separate logic die allow better performance than fabricating both functions on one shared die?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l5_q1', 0)">A) Each die can be fabricated on a process technology optimized specifically for its own function, rather than compromising either SPAD performance or digital logic density to accommodate the other</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l5_q1', 1)">B) 3D stacking always produces worse performance than fabricating both functions on a single shared die</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l5_q1', 2)">C) SPAD sensors and digital logic always require exactly identical process technology optimizations</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l5_q1', 3)">D) Separating functions onto different dies has no relationship to achievable process optimization for either function</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospadlidar_l5_q2">
            <div class="quiz-q-text">Why must TSV placement and processing in a BSI SPAD array be validated for stray light paths and electrical crosstalk near the junction region?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l5_q2', 0)">A) A TSV positioned or processed carelessly near the sensitive junction region could introduce localized performance variation that pixel-to-pixel uniformity qualification is specifically designed to catch</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l5_q2', 1)">B) TSVs never actually interact with the backside illumination path or neighboring pixel performance</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l5_q2', 2)">C) Stray light paths and electrical crosstalk only ever occur far away from any TSV structure</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l5_q2', 3)">D) TSV placement has no relationship to pixel-to-pixel performance uniformity in a BSI SPAD array</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospadlidar_l5_q3">
            <div class="quiz-q-text">Why must microlens array focusing accuracy be validated at oblique incident angles, not just normal incidence?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l5_q3', 0)">A) A microlens optimized for normal-incidence light alone may lose much of its concentration benefit at the off-axis angles typical of a wide field-of-view automotive LiDAR system</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l5_q3', 1)">B) Microlens focusing performance is always identical regardless of the incident light angle</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l5_q3', 2)">C) Automotive LiDAR systems only ever receive light at exactly normal incidence to the sensor</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l5_q3', 3)">D) Oblique-angle performance always exceeds normal-incidence performance for any microlens design</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive SPAD and LiDAR Sensors Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SPAD and LiDAR Sensors at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautospad95_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Grade 2 SPAD Array Qualification</h3>
                <p>Grade 2 qualification covering -40°C to +105°C applies to SPAD LiDAR modules at typical automotive mounting locations, requiring the entire SPAD array, TDC logic, and any 3D stacking interconnect to independently meet this full temperature range.</p>
                <p>Automotive Grade 2 SPAD qualification specifically validates dark count rate and photon detection probability at both temperature extremes separately from standard digital logic functional testing, since SPAD-specific noise and sensitivity parameters respond to temperature through fundamentally different physical mechanisms than digital circuit timing margins do.</p>
                <ul>
                    <li><strong>Full-Stack Grade 2 Compliance:</strong> The entire SPAD array, TDC logic, and any 3D stacking interconnect must each independently meet the full Grade 2 temperature range.</li><li><strong>SPAD-Specific Parametric Validation:</strong> DCR and PDP must be validated at both temperature extremes separately from digital logic testing, since SPAD noise/sensitivity parameters respond to temperature through different mechanisms than digital timing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified} = \text{Qualified}_{DCR}(-40°C,105°C) \land \text{Qualified}_{PDP}(-40°C,105°C) \land \text{Qualified}_{\text{digital}}(-40°C,105°C)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>High-Temperature DCR Acceleration (Arrhenius Activation)</h3>
                <p>Dark count rate increases with temperature following an Arrhenius-type thermal activation relationship, since thermally generated carrier pairs that trigger spurious avalanche events become more probable as temperature rises, directly degrading signal-to-noise ratio in hot automotive operating conditions.</p>
                <p>Automotive DCR qualification uses this known Arrhenius relationship to extrapolate expected field DCR behavior across the full automotive temperature range from measurements taken at a more limited set of test temperatures, provided the extrapolation model's activation energy parameter is itself validated against the specific SPAD process technology rather than assumed from a generic literature value.</p>
                <ul>
                    <li><strong>Arrhenius Thermal Activation:</strong> DCR rises with temperature following Arrhenius-type activation, since thermally generated carrier pairs triggering spurious avalanches become more probable as temperature increases.</li><li><strong>Process-Specific Extrapolation Validation:</strong> Extrapolating full-range DCR from limited test temperatures requires validating the activation energy parameter against the specific SPAD process, not assuming a generic literature value.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$DCR(T) = DCR_0 \cdot e^{-E_a/kT}, \quad E_a \text{ validated per process, not assumed generic}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Part Average Testing for High-DCR Outlier Pixels</h3>
                <p>Within a single SPAD array, individual pixels can exhibit anomalously elevated dark count rate relative to the array's overall population even while each pixel individually still passes an absolute spec limit, typically indicating a localized defect at that specific pixel's junction.</p>
                <p>Automotive PAT for SPAD arrays flags these statistical outlier pixels specifically because a pixel with elevated DCR, even if the array can functionally route around a small number of defective pixels, represents a latent indicator of a broader process excursion that produced it, making outlier pixel count itself a useful trended process-health signal beyond simply disabling the individual bad pixels.</p>
                <ul>
                    <li><strong>Lot-Relative Outlier Pixel Flagging:</strong> Pixels with anomalously elevated DCR relative to the array's population are flagged even when each individually passes an absolute spec limit, indicating localized junction defects.</li><li><strong>Outlier Count as Process-Health Signal:</strong> Beyond disabling individual bad pixels, outlier pixel count itself is trended as a useful indicator of a broader process excursion that produced the defects.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Flag}(\text{pixel}_i) \Leftarrow DCR_i > \bar{DCR}_{\text{array}} + k\sigma_{DCR,\text{array}}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive SPAD and LiDAR Sensors Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive spad and lidar sensors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sensor Temperature (°C)</span><span class="ctrl-val" id="autospadlidar_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autospadlidar_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autospadlidar_l6_c1_val').innerText = this.value + ' %'; updateLab_autospadlidar_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autospadlidar_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autospadlidar_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autospadlidar_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autospadlidar_6();">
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
                <div class="ro-label">Normalized DCR (Hz/µm²)</div>
                <div class="ro-val" id="autospadlidar_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autospadlidar_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autospadlidar_l6_q1">
            <div class="quiz-q-text">Why must automotive Grade 2 SPAD qualification validate DCR and PDP at temperature extremes separately from standard digital logic functional testing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l6_q1', 0)">A) SPAD-specific noise and sensitivity parameters respond to temperature through fundamentally different physical mechanisms than digital circuit timing margins do</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l6_q1', 1)">B) SPAD parameters and digital logic timing margins always respond identically to any temperature change</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l6_q1', 2)">C) Dark count rate and photon detection probability are completely independent of operating temperature</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l6_q1', 3)">D) Digital logic functional testing alone always fully characterizes SPAD-specific temperature behavior</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospadlidar_l6_q2">
            <div class="quiz-q-text">Why must the Arrhenius activation energy used to extrapolate DCR across the automotive temperature range be validated against the specific SPAD process rather than assumed from a generic literature value?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l6_q2', 0)">A) Using an unvalidated generic activation energy could produce an inaccurate extrapolation of actual field DCR behavior for that specific process technology</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l6_q2', 1)">B) Activation energy is always identical across every SPAD process technology regardless of fabrication details</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l6_q2', 2)">C) DCR extrapolation accuracy has no relationship to which activation energy value is used in the model</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l6_q2', 3)">D) Generic literature values always exactly match the activation energy of any specific SPAD process</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospadlidar_l6_q3">
            <div class="quiz-q-text">Why is outlier pixel count itself trended as a process-health signal, beyond simply disabling individually defective pixels?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l6_q3', 0)">A) A pixel with elevated DCR is a latent indicator of a broader process excursion that produced it, making outlier count a useful trended signal of overall process health</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l6_q3', 1)">B) Outlier pixel count has no diagnostic value beyond identifying which specific pixels to disable</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l6_q3', 2)">C) Elevated DCR in individual pixels is always a completely random, isolated event unrelated to process conditions</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l6_q3', 3)">D) Disabling defective pixels always fully resolves any concern raised by their presence in the array</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive SPAD and LiDAR Sensors AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SPAD and LiDAR Sensors at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautospad96_name" placeholder="Enter your full name">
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
                <h3>Solid-State Flash LiDAR with Megapixel SPAD Arrays</h3>
                <p>Flash LiDAR illuminates the entire field of view simultaneously with a single wide pulse rather than scanning a narrow beam sequentially across the scene, requiring a megapixel-scale SPAD array to simultaneously capture range information across every point in the field of view from that single flash.</p>
                <p>Automotive flash LiDAR qualification at megapixel scale validates that per-pixel noise and sensitivity uniformity holds across an array orders of magnitude larger than earlier scanning LiDAR SPAD arrays required, since achieving consistent performance becomes progressively more challenging as array size scales, with manufacturing yield and uniformity considerations that smaller arrays did not face at the same severity.</p>
                <ul>
                    <li><strong>Simultaneous Full-Field Illumination:</strong> Flash LiDAR illuminates the entire field of view at once rather than scanning sequentially, requiring a megapixel-scale array to capture range across the whole scene from one flash.</li><li><strong>Scale-Dependent Uniformity Challenge:</strong> Per-pixel noise/sensitivity uniformity becomes progressively harder to maintain as array size scales to megapixel range, with yield challenges smaller scanning arrays did not face at the same severity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{YieldChallenge}(N_{\text{pixels}}) \text{ increases superlinearly as } N_{\text{pixels}} \to \text{megapixel scale}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Frequency-Modulated Continuous-Wave (FMCW) Coherent LiDAR</h3>
                <p>FMCW coherent LiDAR measures both range and velocity simultaneously by mixing a frequency-swept transmitted beam with its coherent reflection, extracting a beat frequency proportional to range and a Doppler shift proportional to target velocity, a fundamentally different detection principle from direct time-of-flight's photon-counting approach.</p>
                <p>Automotive FMCW LiDAR qualification evaluates this coherent detection approach specifically for its inherent immunity to the solar background and inter-vehicle interference challenges direct time-of-flight SPAD systems must actively engineer around, since FMCW's coherent mixing process naturally rejects incoherent background light without requiring the dedicated sunlight rejection and coincidence detection techniques dToF systems need.</p>
                <ul>
                    <li><strong>Coherent Mixing for Range and Velocity:</strong> FMCW extracts both range (beat frequency) and velocity (Doppler shift) simultaneously through coherent mixing, a fundamentally different principle from dToF photon counting.</li><li><strong>Inherent Background Immunity:</strong> Coherent mixing naturally rejects incoherent background light, avoiding the need for the dedicated sunlight rejection and coincidence detection techniques dToF SPAD systems must actively engineer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f_{\text{beat}} = \frac{2BR}{cT_{\text{chirp}}}, \quad f_{\text{Doppler}} = \frac{2v}{\lambda} \quad \text{(both extracted from one coherent measurement)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive LiDAR Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive LiDAR engineering is reserved for contributors whose SPAD device, packaging, or signal processing innovation has been adopted across multiple automotive LiDAR product generations with demonstrated, sustained improvement in detection range or ambient-light robustness.</p>
                <p>Candidates are evaluated on whether their contribution's benefit held up as LiDAR systems scaled from early scanning architectures toward megapixel flash and coherent FMCW approaches, not merely whether it solved the specific SPAD or detection challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>Automotive LiDAR Distinguished Fellow Honors:</strong> Capstone recognition for contributions with sustained, cross-generation improvement in detection range or ambient-light robustness.</li><li><strong>Architecture-Evolution Durability Criterion:</strong> Judged on benefit persisting as systems scaled from scanning toward megapixel flash and coherent FMCW approaches, not just original-era performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta\text{Performance}_p \cdot \text{GenerationsSustained}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive SPAD and LiDAR Sensors Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive spad and lidar sensors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Laser Peak Power (W)</span><span class="ctrl-val" id="autospadlidar_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autospadlidar_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autospadlidar_l7_c1_val').innerText = this.value + ' %'; updateLab_autospadlidar_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autospadlidar_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autospadlidar_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autospadlidar_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autospadlidar_7();">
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
                <div class="ro-label">Long-Range LiDAR Reach (m)</div>
                <div class="ro-val" id="autospadlidar_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autospadlidar_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autospadlidar_l7_q1">
            <div class="quiz-q-text">Why does scaling a SPAD array to megapixel resolution for flash LiDAR introduce uniformity and yield challenges that smaller scanning LiDAR arrays did not face at the same severity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l7_q1', 0)">A) Achieving consistent per-pixel noise and sensitivity uniformity becomes progressively more challenging as array size scales to the megapixel range</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l7_q1', 1)">B) Array size has no relationship to the difficulty of maintaining uniform pixel performance across a SPAD array</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l7_q1', 2)">C) Megapixel-scale arrays always automatically achieve better uniformity than smaller scanning LiDAR arrays</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l7_q1', 3)">D) Yield and uniformity challenges are identical regardless of whether an array has thousands or millions of pixels</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospadlidar_l7_q2">
            <div class="quiz-q-text">Why does FMCW coherent LiDAR naturally avoid needing the dedicated sunlight rejection and coincidence detection techniques direct time-of-flight SPAD systems require?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l7_q2', 0)">A) FMCW's coherent mixing process naturally rejects incoherent background light without requiring dedicated engineering around it</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l7_q2', 1)">B) FMCW LiDAR is equally susceptible to solar background interference as direct time-of-flight SPAD systems</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l7_q2', 2)">C) Coherent mixing has no relationship to how a LiDAR system handles ambient background light</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l7_q2', 3)">D) Sunlight rejection and coincidence detection techniques are actually required for FMCW systems too, just as much as for dToF</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autospadlidar_l7_q3">
            <div class="quiz-q-text">What distinguishes Automotive LiDAR Distinguished Fellow Honors from solving a single generation's SPAD or detection challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autospadlidar_l7_q3', 0)">A) Candidates are judged on whether their contribution's benefit held up as systems scaled from scanning architectures toward megapixel flash and coherent FMCW approaches</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single SPAD or detection challenge once</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l7_q3', 2)">C) Scaling toward megapixel flash and coherent FMCW approaches has no bearing on Fellow-level recognition criteria</button><button class="quiz-option" onclick="checkQuiz('autospadlidar_l7_q3', 3)">D) The bar for Fellow honors remains identical regardless of how LiDAR architecture evolves over time</button>
            </div>
            <div class="quiz-explanation" id="exp-autospadlidar_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive SPAD and LiDAR Sensors Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SPAD and LiDAR Sensors at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautospad97_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive SPAD & LiDAR</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-SPAD-935-L1-00000000-VERIFIED</div>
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
    "autospadlidar_l1_q1": {
        "correct": 0,
        "exp": "Geiger-mode operation above breakdown creates conditions where even one photon-generated carrier pair can cascade into a full avalanche, producing a pulse large enough to detect that single photon's arrival."
    },
    "autospadlidar_l1_q2": {
        "correct": 0,
        "exp": "Because local field non-uniformity directly degrades an individual pixel's performance through premature breakdown or elevated noise, validating uniformity pixel-by-pixel is necessary to catch problems an array-average measurement would miss."
    },
    "autospadlidar_l1_q3": {
        "correct": 0,
        "exp": "Because distance scales directly with time-of-flight through the speed of light, which is extremely fast, achieving centimeter-level distance precision requires timing measurements resolved down to the picosecond scale."
    },
    "autospadlidar_l2_q1": {
        "correct": 0,
        "exp": "Because 940nm's solar-background advantage from atmospheric absorption comes paired with typically lower SPAD detection probability compared to 905nm, system designers must weigh these competing effects rather than choosing an unambiguously superior wavelength."
    },
    "autospadlidar_l2_q2": {
        "correct": 0,
        "exp": "Because each noise source stems from a different physical mechanism — thermal generation versus trapped-carrier release — each requires its own distinct mitigation approach, making separate tracking necessary to apply the right fix."
    },
    "autospadlidar_l2_q3": {
        "correct": 0,
        "exp": "Because breakdown voltage itself shifts with temperature, a margin validated only at one temperature cannot be assumed to hold at other temperatures across the automotive operating range, requiring full-range validation."
    },
    "autospadlidar_l3_q1": {
        "correct": 0,
        "exp": "Because the timing error varies from pixel to pixel rather than being identical everywhere, the resulting ranging error distorts the point cloud's shape at specific locations rather than simply shifting every point by the same amount."
    },
    "autospadlidar_l3_q2": {
        "correct": 0,
        "exp": "Because the macro-pixel's output is the sum of its microcells' responses, outlier microcells that behave inconsistently with the rest skew this sum away from the ideal linear relationship between detected photons and output signal."
    },
    "autospadlidar_l3_q3": {
        "correct": 0,
        "exp": "Because the faster, more active recovery process could introduce its own inconsistency in exact recovery timing, qualification must separately confirm this new potential error source does not offset the dead-time benefit active quenching provides."
    },
    "autospadlidar_l4_q1": {
        "correct": 0,
        "exp": "Because false trigger rate increases with ambient photon flux, performance adequate under moderate light conditions provides no guarantee against the much higher false trigger rate direct high-sun conditions could produce if left untested."
    },
    "autospadlidar_l4_q2": {
        "correct": 0,
        "exp": "Because high background rates increase the noise floor the algorithm must distinguish the genuine signal peak from, validating this specifically under high-background conditions confirms the algorithm can still reliably find a modest peak amid substantial noise."
    },
    "autospadlidar_l4_q3": {
        "correct": 0,
        "exp": "Because genuine photon arrivals also carry inherent statistical timing variation, a stricter coincidence requirement that effectively suppresses random noise can also inadvertently discard real but weak signal events that happen to miss the tight coincidence window."
    },
    "autospadlidar_l5_q1": {
        "correct": 0,
        "exp": "Because SPAD sensor performance and digital logic density benefit from different process optimizations, splitting them onto separate dies lets each be fabricated on its own best-suited process rather than forcing a compromise on a single shared die."
    },
    "autospadlidar_l5_q2": {
        "correct": 0,
        "exp": "Because a carelessly placed or processed TSV near the sensitive junction could introduce stray light or crosstalk that disrupts that pixel's performance, validation specifically targets this risk as a potential source of the localized variation uniformity testing aims to catch."
    },
    "autospadlidar_l5_q3": {
        "correct": 0,
        "exp": "Because a wide field-of-view automotive LiDAR system receives light across a range of angles, not just normal incidence, focusing performance must be validated at these realistic off-axis angles where concentration benefit can differ substantially from normal-incidence behavior."
    },
    "autospadlidar_l6_q1": {
        "correct": 0,
        "exp": "Because SPAD noise and sensitivity parameters are governed by different physical mechanisms than digital logic timing, each subsystem requires its own dedicated temperature-extreme validation rather than relying on one combined test."
    },
    "autospadlidar_l6_q2": {
        "correct": 0,
        "exp": "Because activation energy can vary between process technologies, relying on an unvalidated generic value risks an inaccurate extrapolation of DCR behavior, which is why the parameter must be validated specifically for the process being qualified."
    },
    "autospadlidar_l6_q3": {
        "correct": 0,
        "exp": "Because elevated DCR in specific pixels can signal a broader underlying process excursion, tracking the trend of outlier pixel count over time provides insight into process health beyond just managing the individual defective pixels themselves."
    },
    "autospadlidar_l7_q1": {
        "correct": 0,
        "exp": "Because maintaining consistent performance across every pixel becomes harder as the total pixel count grows, megapixel-scale flash LiDAR arrays face uniformity and yield challenges that smaller-scale scanning LiDAR arrays did not encounter to the same degree."
    },
    "autospadlidar_l7_q2": {
        "correct": 0,
        "exp": "Because FMCW's detection relies on coherent mixing with the transmitted signal, incoherent background light like sunlight does not mix coherently and is naturally rejected, avoiding the need for the dedicated techniques dToF SPAD systems must engineer."
    },
    "autospadlidar_l7_q3": {
        "correct": 0,
        "exp": "Because LiDAR systems have evolved from early scanning architectures toward megapixel flash and coherent FMCW approaches, Fellow-level recognition specifically evaluates whether a contribution's value persisted across that evolution, not just its original-era performance."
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
        "title": "Automotive SPAD and LiDAR Sensors Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SPAD and LiDAR Sensors at Level 1."
    },
    "2": {
        "title": "Automotive SPAD and LiDAR Sensors Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SPAD and LiDAR Sensors at Level 2."
    },
    "3": {
        "title": "Automotive SPAD and LiDAR Sensors Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SPAD and LiDAR Sensors at Level 3."
    },
    "4": {
        "title": "Automotive SPAD and LiDAR Sensors Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SPAD and LiDAR Sensors at Level 4."
    },
    "5": {
        "title": "Automotive SPAD and LiDAR Sensors Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SPAD and LiDAR Sensors at Level 5."
    },
    "6": {
        "title": "Automotive SPAD and LiDAR Sensors AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SPAD and LiDAR Sensors at Level 6."
    },
    "7": {
        "title": "Automotive SPAD and LiDAR Sensors Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SPAD and LiDAR Sensors at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautospad9' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-SPAD-935-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autospadlidar_1() {

                    var c1 = parseFloat(document.getElementById('autospadlidar_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autospadlidar_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autospadlidar_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autospadlidar_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autospadlidar_2() {

                    var c1 = parseFloat(document.getElementById('autospadlidar_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autospadlidar_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autospadlidar_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autospadlidar_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autospadlidar_3() {

                    var c1 = parseFloat(document.getElementById('autospadlidar_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autospadlidar_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autospadlidar_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autospadlidar_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autospadlidar_4() {

                    var c1 = parseFloat(document.getElementById('autospadlidar_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autospadlidar_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autospadlidar_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autospadlidar_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autospadlidar_5() {

                    var c1 = parseFloat(document.getElementById('autospadlidar_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autospadlidar_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autospadlidar_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autospadlidar_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autospadlidar_6() {

                    var c1 = parseFloat(document.getElementById('autospadlidar_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autospadlidar_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autospadlidar_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autospadlidar_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autospadlidar_7() {

                    var c1 = parseFloat(document.getElementById('autospadlidar_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autospadlidar_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autospadlidar_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autospadlidar_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autospadlidar_1();
    updateLab_autospadlidar_2();
    updateLab_autospadlidar_3();
    updateLab_autospadlidar_4();
    updateLab_autospadlidar_5();
    updateLab_autospadlidar_6();
    updateLab_autospadlidar_7();
    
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
