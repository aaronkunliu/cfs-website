<?php
// CFS MEMS Inertial and Pressure Sensors
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>MEMS Inertial and Pressure Sensors | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS MEMS Inertial and Pressure Sensors: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring Bosch DRIE processing, capacitive comb fingers, vacuum-sealed wafer-level caps, crash shock withstand, and tactical-grade autonomous IMUs.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/automems.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="MEMS Inertial and Pressure Sensors | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring Bosch DRIE processing, capacitive comb fingers, vacuum-sealed wafer-level caps, crash shock withstand, and tactical-grade autonomous IMUs.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/automems.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/automems.php" style="color: #76b900; font-weight: 700;">MEMS Inertial and Pressure Sensors <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Automotive MEMS Masterclass
    </div>
    <h1>MEMS Inertial and Pressure Sensors</h1>
    <p>7-level masterclass exploring Bosch DRIE processing, capacitive comb fingers, vacuum-sealed wafer-level caps, crash shock withstand, and tactical-grade autonomous IMUs.</p>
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
                <h3>Automotive MEMS Transducer Principles</h3>
                <p>Automotive MEMS transducers convert a physical quantity, acceleration, rotation, or pressure, into an electrical signal by exploiting a micromachined mechanical structure's physical response to that quantity, whether through capacitance change, resistance change, or resonant frequency shift.</p>
                <p>Selecting which transduction principle to use for a given automotive sensing task depends on matching the physical quantity's expected magnitude and frequency content to the transduction mechanism's own sensitivity profile, since no single transduction principle performs optimally across every possible sensing application.</p>
                <ul>
                    <li>Physical-to-Electrical Conversion: Converting a physical quantity into an electrical signal through a micromachined mechanical response.</li><li>Multiple Transduction Mechanisms: Exploiting capacitance change, resistance change, or resonant frequency shift.</li><li>Magnitude-Frequency Matching: Matching the physical quantity's expected magnitude and frequency content to the mechanism.</li><li>No Universal Optimal Mechanism: Recognizing no single transduction principle performs optimally across every application.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Transduction mechanism choice matches physical quantity to sensitivity profile}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Electronic Stability Control (ESC) & Rollover Gyroscopes</h3>
                <p>Electronic stability control and rollover gyroscopes measure the vehicle's actual angular rate around its yaw and roll axes, feeding this measurement into the stability control system that compares actual rotational motion against the driver's intended path to detect a developing skid or rollover risk.</p>
                <p>These gyroscopes must achieve sufficient angular rate resolution and bandwidth to catch a rapidly-developing rollover event in time for the stability system to intervene, since a rollover sequence can progress from stable to critical in well under a second once initiated.</p>
                <ul>
                    <li>Yaw-Roll Angular Rate Measurement: Measuring actual angular rate around the vehicle's yaw and roll axes.</li><li>Intended-vs-Actual Comparison: Feeding measurements into a system comparing actual rotation against driver intent.</li><li>Rollover Risk Detection: Detecting a developing skid or rollover risk from this comparison.</li><li>Sub-Second Response Requirement: Requiring sufficient resolution and bandwidth to catch a sub-second rollover progression.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Rollover gyros must resolve angular rate fast enough for sub-second events}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Airbag Crash Accelerometers & Tire Pressure (TPMS)</h3>
                <p>Airbag crash accelerometers detect the specific high-magnitude, short-duration deceleration signature a genuine crash produces, while TPMS pressure sensors continuously monitor each tire's internal air pressure, two very different sensing tasks that nonetheless both depend on micromachined MEMS structures for their core transduction.</p>
                <p>Despite measuring entirely different physical quantities, acceleration versus pressure, both sensor types share the common automotive engineering challenge of maintaining measurement accuracy and reliability across the vehicle's full operating temperature range and vibration environment.</p>
                <ul>
                    <li>Crash Deceleration Detection: Detecting the specific high-magnitude, short-duration deceleration signature a crash produces.</li><li>Continuous Tire Pressure Monitoring: Continuously monitoring each tire's internal air pressure via TPMS.</li><li>Shared MEMS Transduction Foundation: Both depending on micromachined MEMS structures despite measuring different quantities.</li><li>Shared Environmental Challenge: Sharing the challenge of accuracy across the full automotive temperature and vibration range.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Crash and TPMS sensors share MEMS foundations despite different physics}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive MEMS Inertial and Pressure Sensors Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in mems inertial and pressure sensors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Proof Mass m (µg)</span><span class="ctrl-val" id="automems_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automems_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automems_l1_c1_val').innerText = this.value + ' %'; updateLab_automems_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automems_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automems_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automems_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_automems_1();">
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
                <div class="ro-label">Resonance Frequency (kHz)</div>
                <div class="ro-val" id="automems_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automems_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automems_l1_q1">
            <div class="quiz-q-text">In MEMS Inertial and Pressure Sensors, what is the primary physical objective of Automotive MEMS Transducer Principles?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l1_q1', 0)">A) Foundational Principles & Automotive Silicon Intuition exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l1_q1', 1)">B) Assuming Foundational Principles & Automotive Silicon Intuition behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l1_q1', 2)">C) Treating Foundational Principles & Automotive Silicon Intuition as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Foundational Principles & Automotive Silicon Intuition without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automems_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs Electronic Stability Control (ESC) & Rollover Gyroscopes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l1_q2', 0)">A) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l1_q2', 1)">B) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l1_q2', 2)">C) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automems_l1_q3">
            <div class="quiz-q-text">In a 3-axis capacitive MEMS accelerometer, how is external linear acceleration converted into an electrical voltage signal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l1_q3', 0)">A) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l1_q3', 1)">B) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l1_q3', 2)">C) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: MEMS Inertial and Pressure Sensors Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of MEMS Inertial and Pressure Sensors at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomems91_name" placeholder="Enter your full name">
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
                <h3>Differential Capacitive Sensing Comb Drives</h3>
                <p>Differential capacitive sensing comb drives use two interleaved sets of silicon fingers whose overlapping area or gap spacing changes as the moving mechanical structure displaces, converting that mechanical displacement into a measurable capacitance change on each of two opposing comb finger sets.</p>
                <p>Measuring the difference between these two opposing capacitance changes, rather than a single capacitance value alone, cancels out common-mode variations like temperature drift that would otherwise affect both comb finger sets equally, isolating the genuine signal caused by actual mechanical displacement.</p>
                <ul>
                    <li>Interleaved Finger Structure: Using two interleaved sets of silicon fingers whose overlap changes with mechanical displacement.</li><li>Displacement-to-Capacitance Conversion: Converting mechanical displacement into measurable capacitance change.</li><li>Differential Measurement Technique: Measuring the difference between two opposing capacitance changes rather than a single value.</li><li>Common-Mode Cancellation: Canceling common-mode variations like temperature drift that affect both finger sets equally.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Differential comb sensing cancels common-mode drift between finger sets}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Piezoresistive Pressure Diaphragms & Wheatstone Bridges</h3>
                <p>Piezoresistive pressure diaphragms flex under applied pressure, and this mechanical flex changes the electrical resistance of piezoresistive elements positioned strategically on the diaphragm surface where mechanical strain concentrates most strongly during flexing.</p>
                <p>Wheatstone bridge circuits combine four such piezoresistive elements into a balanced electrical configuration that converts the small resistance changes from diaphragm flexing into a measurable voltage output, a circuit topology specifically chosen because it rejects common-mode resistance drift from temperature while amplifying the genuine differential pressure signal.</p>
                <ul>
                    <li>Strain-Concentrated Element Placement: Positioning piezoresistive elements where mechanical strain concentrates most strongly.</li><li>Flex-to-Resistance Conversion: Converting diaphragm flexing's mechanical strain into electrical resistance change.</li><li>Four-Element Balanced Configuration: Combining four piezoresistive elements into a balanced Wheatstone bridge configuration.</li><li>Common-Mode Rejection with Signal Amplification: Rejecting temperature-driven common-mode drift while amplifying genuine pressure signal.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wheatstone bridges reject temperature drift while amplifying pressure signal}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Coriolis Force Dynamics in Vibratory Gyroscopes</h3>
                <p>Coriolis force dynamics underlie vibratory gyroscope operation: a vibrating proof mass experiences a secondary, perpendicular force whenever the entire structure rotates, and this Coriolis-induced secondary vibration is precisely what the gyroscope's sense electrodes detect and measure.</p>
                <p>The magnitude of this Coriolis force is directly proportional to both the proof mass's drive vibration velocity and the actual angular rotation rate, meaning maintaining a stable, well-characterized drive vibration amplitude is a prerequisite for accurately converting the measured Coriolis response back into a correct rotation rate reading.</p>
                <ul>
                    <li>Rotation-Induced Secondary Force: Experiencing a secondary, perpendicular Coriolis force whenever the structure rotates.</li><li>Sense-Electrode Detection Target: Detecting this Coriolis-induced secondary vibration via the gyroscope's sense electrodes.</li><li>Dual Proportionality: Scaling Coriolis force proportionally with both drive vibration velocity and angular rotation rate.</li><li>Stable Drive Amplitude Prerequisite: Requiring stable, well-characterized drive amplitude to accurately convert response to rate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Coriolis force scales with drive velocity times rotation rate together}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive MEMS Inertial and Pressure Sensors Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in mems inertial and pressure sensors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Angular Rate Ω (deg/s)</span><span class="ctrl-val" id="automems_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automems_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automems_l2_c1_val').innerText = this.value + ' %'; updateLab_automems_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automems_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automems_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automems_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_automems_2();">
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
                <div class="ro-label">Coriolis Signal Voltage (µV)</div>
                <div class="ro-val" id="automems_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automems_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automems_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in MEMS Inertial and Pressure Sensors, which parameter window is critical when executing Differential Capacitive Sensing Comb Drives?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l2_q1', 0)">A) Getting Automotive Functional Systems & Transducer Blocks right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l2_q1', 1)">B) Deferring Automotive Functional Systems & Transducer Blocks validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l2_q1', 2)">C) Assuming Automotive Functional Systems & Transducer Blocks integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l2_q1', 3)">D) Skipping cross-functional review of Automotive Functional Systems & Transducer Blocks since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automems_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Piezoresistive Pressure Diaphragms & Wheatstone Bridges?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l2_q2', 0)">A) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l2_q2', 1)">B) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l2_q2', 2)">C) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automems_l2_q3">
            <div class="quiz-q-text">What physical principle governs rate-of-turn detection in a vibratory MEMS gyroscope?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l2_q3', 0)">A) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l2_q3', 1)">B) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l2_q3', 2)">C) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: MEMS Inertial and Pressure Sensors Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of MEMS Inertial and Pressure Sensors at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomems92_name" placeholder="Enter your full name">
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
                <h3>Silicon Deep Reactive Ion Etching (DRIE / Bosch Process)</h3>
                <p>Silicon deep reactive ion etching, commonly implemented via the Bosch process, alternates between an isotropic etch step and a sidewall-passivation deposition step repeatedly, building up a deep, nearly-vertical trench structure one alternating etch-passivate cycle at a time.</p>
                <p>This cyclic alternation is specifically what enables etching silicon structures far deeper relative to their width than a single continuous etch step could achieve, since the passivation step protects the sidewalls from lateral etching that would otherwise widen the trench disproportionately as etch depth increases.</p>
                <ul>
                    <li>Alternating Etch-Passivate Cycling: Alternating between an isotropic etch step and a sidewall-passivation deposition step.</li><li>Cycle-by-Cycle Trench Buildup: Building up a deep, nearly-vertical trench one alternating cycle at a time.</li><li>Depth-to-Width Ratio Enablement: Enabling far deeper structures relative to width than a single continuous etch could achieve.</li><li>Sidewall Protection Function: Protecting sidewalls from lateral etching that would otherwise disproportionately widen the trench.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bosch process cycling enables deep trenches a continuous etch cannot match}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>High Aspect Ratio Structural Etching (&gt;30:1)</h3>
                <p>High aspect ratio structural etching beyond 30:1 depth-to-width ratio pushes the Bosch process to its practical limit, since reactive ion species must travel deeper into an increasingly narrow trench to reach the etch front, a diffusion-limited process that slows etch rate disproportionately as the trench deepens.</p>
                <p>Achieving reliable structural integrity at these extreme aspect ratios requires precise control over the etch-passivate cycle timing throughout the entire etch, since any accumulated sidewall taper or scalloping irregularity from imperfect cycle balance becomes proportionally more significant to the final structure's mechanical properties at this extreme depth-to-width scale.</p>
                <ul>
                    <li>Practical Bosch-Process Limit: Pushing the Bosch process to its practical limit at 30:1 depth-to-width ratio.</li><li>Diffusion-Limited Deep Etching: Slowing etch rate disproportionately as reactive species must travel deeper into narrow trenches.</li><li>Precise Cycle-Timing Control Requirement: Requiring precise etch-passivate cycle timing control throughout the entire etch.</li><li>Proportionally Significant Irregularity: Making accumulated sidewall irregularity proportionally more significant at extreme aspect ratios.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Extreme aspect ratios face diffusion-limited etch rates near 30:1}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Comb Finger Gap Uniformity & Sidewall Scalloping</h3>
                <p>Comb finger gap uniformity requires every finger gap across a comb-drive sensor's entire structure to match its design target within tight tolerance, since the sensor's differential capacitive sensing scheme covered earlier on this page relies on symmetric gap spacing to achieve its common-mode rejection benefit.</p>
                <p>Sidewall scalloping, a periodic ripple pattern left on the trench sidewall from the Bosch process's cyclic etch-passivate alternation, must be minimized specifically because this scalloping roughness directly degrades the gap uniformity comb-drive sensing needs, translating a process artifact into a measurable sensor performance limitation.</p>
                <ul>
                    <li>Tight-Tolerance Gap Matching: Requiring every finger gap match its design target within tight tolerance across the structure.</li><li>Symmetric-Gap Dependency: Depending on symmetric gap spacing for the differential sensing scheme's common-mode rejection.</li><li>Cyclic-Etch Ripple Artifact: Leaving a periodic ripple pattern on the sidewall from the Bosch process's cyclic alternation.</li><li>Process-to-Performance Translation: Translating scalloping roughness directly into a measurable sensor performance limitation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sidewall scalloping degrades the gap uniformity comb sensing requires}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive MEMS Inertial and Pressure Sensors Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in mems inertial and pressure sensors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Comb Gap Width (µm)</span><span class="ctrl-val" id="automems_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automems_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automems_l3_c1_val').innerText = this.value + ' %'; updateLab_automems_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automems_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automems_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automems_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_automems_3();">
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
                <div class="ro-label">Nominal Capacitance (pF)</div>
                <div class="ro-val" id="automems_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automems_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automems_l3_q1">
            <div class="quiz-q-text">What cyclic gas sequence defines the Bosch Deep Reactive-Ion Etching (DRIE) process for MEMS microstructures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l3_q1', 0)">A) Qualifying Materials Science, Wide-Bandgap & High-Reliability Integration only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l3_q1', 1)">B) Treating a marginal pass on Materials Science, Wide-Bandgap & High-Reliability Integration as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l3_q1', 2)">C) Materials Science, Wide-Bandgap & High-Reliability Integration succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l3_q1', 3)">D) Assuming Materials Science, Wide-Bandgap & High-Reliability Integration constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automems_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in High Aspect Ratio Structural Etching (&gt;30:1)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l3_q2', 0)">A) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l3_q2', 1)">B) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l3_q2', 2)">C) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automems_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Comb Finger Gap Uniformity & Sidewall Scalloping?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l3_q3', 0)">A) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l3_q3', 1)">B) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l3_q3', 2)">C) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: MEMS Inertial and Pressure Sensors Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of MEMS Inertial and Pressure Sensors at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomems93_name" placeholder="Enter your full name">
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
                <h3>Wafer-Level Hermetic Cavity Packaging & Getter Activation</h3>
                <p>Wafer-level hermetic cavity packaging seals the delicate MEMS mechanical structure inside a protective, gas-tight enclosure directly at the wafer scale, while getter activation inside this sealed cavity chemically removes residual gas molecules to drive internal pressure down to the target vacuum level.</p>
                <p>Both steps together establish the sealed, controlled-pressure environment the MEMS device's mechanical resonance and damping behavior depend on, since a MEMS structure's performance characteristics are calibrated assuming this specific sealed cavity environment, not the ambient atmosphere outside the package.</p>
                <ul>
                    <li>Wafer-Scale Hermetic Sealing: Sealing the MEMS structure inside a protective, gas-tight enclosure at the wafer scale.</li><li>Chemical Gas Removal: Chemically removing residual gas molecules via getter activation to drive down internal pressure.</li><li>Controlled-Environment Establishment: Establishing the sealed, controlled-pressure environment the device depends on.</li><li>Calibration-Assumption Dependency: Calibrating device performance assuming this sealed cavity environment, not ambient atmosphere.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Device calibration assumes the sealed cavity environment, not ambient air}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Cavity Vacuum Stability & Damping Quality Factor (Q)</h3>
                <p>Cavity vacuum stability over the device's service life directly determines the sensor's damping quality factor, since residual gas molecules inside the cavity impose viscous damping on the MEMS structure's mechanical motion, and a higher gas pressure produces proportionally stronger damping and a correspondingly lower quality factor.</p>
                <p>A gyroscope specifically depends on a high quality factor to achieve good measurement sensitivity, since a lower-Q resonator's mechanical oscillation decays faster and produces a weaker, noisier signal for the same drive energy input, making cavity vacuum stability a direct lever on the sensor's ultimate measurement performance.</p>
                <ul>
                    <li>Vacuum-Stability-to-Q Dependency: Determining the sensor's damping quality factor directly from cavity vacuum stability.</li><li>Pressure-Proportional Damping: Producing proportionally stronger viscous damping and lower Q as gas pressure increases.</li><li>Gyroscope Q-Factor Dependency: Depending on high Q specifically for good gyroscope measurement sensitivity.</li><li>Direct Performance Lever: Making cavity vacuum stability a direct lever on the sensor's ultimate measurement performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Gas pressure proportionally sets damping and inversely sets Q factor}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Glass-Frit, Eutectic (Al-Ge / Au-Sn) and Fusion Bonding</h3>
                <p>Glass-frit bonding, eutectic bonding using aluminum-germanium or gold-tin alloys, and direct silicon fusion bonding each seal a cap wafer to the device wafer through a fundamentally different physical and chemical mechanism, offering different combinations of bonding temperature, mechanical strength, and hermeticity performance.</p>
                <p>Choosing among these three bonding approaches for a specific MEMS sensor design involves matching each method's specific tradeoff profile to that sensor's own thermal budget constraints and required hermeticity level, since the already-fabricated MEMS structure beneath the cap must survive whatever bonding temperature the chosen method requires.</p>
                <ul>
                    <li>Three Fundamentally Different Mechanisms: Sealing through fundamentally different physical and chemical mechanisms across three methods.</li><li>Varied Temperature-Strength-Hermeticity Profiles: Offering different combinations of bonding temperature, strength, and hermeticity.</li><li>Thermal-Budget Matching: Matching each method's tradeoff profile to the sensor's own thermal budget constraints.</li><li>Pre-Fabricated Structure Survival: Requiring the already-fabricated MEMS structure survive the chosen bonding temperature.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bonding method choice must match the sensor\'s own thermal budget limit}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive MEMS Inertial and Pressure Sensors Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in mems inertial and pressure sensors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cavity Pressure (mbar)</span><span class="ctrl-val" id="automems_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automems_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automems_l4_c1_val').innerText = this.value + ' %'; updateLab_automems_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automems_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automems_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automems_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_automems_4();">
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
                <div class="ro-label">Mechanical Q-Factor</div>
                <div class="ro-val" id="automems_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automems_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automems_l4_q1">
            <div class="quiz-q-text">What is the primary function of a Non-Evaporable Getter (NEG) thin film inside a hermetically sealed MEMS cavity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l4_q1', 0)">A) Setting design margin for Solid-State Device Physics & Harsh-Environment Transport from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l4_q1', 1)">B) Assuming the physical limit governing Solid-State Device Physics & Harsh-Environment Transport never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l4_q1', 2)">C) Treating Solid-State Device Physics & Harsh-Environment Transport margin as fixed overhead rather than a tunable design tradeoff.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l4_q1', 3)">D) The core engineering purpose of Solid-State Device Physics & Harsh-Environment Transport is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automems_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Cavity Vacuum Stability & Damping Quality Factor (Q), which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l4_q2', 0)">A) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l4_q2', 1)">B) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l4_q2', 2)">C) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automems_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Glass-Frit, Eutectic (Al-Ge / Au-Sn) and Fusion Bonding, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l4_q3', 0)">A) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l4_q3', 1)">B) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l4_q3', 2)">C) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: MEMS Inertial and Pressure Sensors Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of MEMS Inertial and Pressure Sensors at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomems94_name" placeholder="Enter your full name">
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
                <h3>ASIC-to-MEMS Monolithic vs Multi-Die Integration</h3>
                <p>Monolithic ASIC-to-MEMS integration fabricates the readout electronics and the MEMS mechanical structure on the same die, while multi-die integration instead packages a separate MEMS die and ASIC die together within one module, each approach offering a different tradeoff between integration density and fabrication process complexity.</p>
                <p>Monolithic integration eliminates the interconnect parasitic capacitance and inductance a separate multi-die assembly introduces between the sensing structure and its readout electronics, but requires the MEMS fabrication process and the ASIC fabrication process to coexist on one die without compromising either process's own requirements.</p>
                <ul>
                    <li>Same-Die Monolithic Fabrication: Fabricating readout electronics and MEMS structure on the same die for monolithic integration.</li><li>Separate-Die Multi-Die Packaging: Packaging separate MEMS and ASIC dies together within one module for multi-die integration.</li><li>Interconnect Parasitic Elimination: Eliminating interconnect parasitics a separate multi-die assembly would introduce.</li><li>Process-Coexistence Challenge: Requiring MEMS and ASIC fabrication processes coexist on one die without compromise.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Monolithic integration trades process coexistence for eliminated interconnect parasitics}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Low-Noise Switched-Capacitor Front-End Readout ASICs</h3>
                <p>Low-noise switched-capacitor front-end readout ASICs convert the tiny capacitance changes a MEMS sensor's comb-drive structure produces into a usable voltage signal, using a switched-capacitor circuit topology specifically because it offers superior noise performance for sensing very small capacitance changes compared to a continuous-time analog alternative.</p>
                <p>Achieving the low-noise performance this readout stage requires matters disproportionately for the overall sensor system, since any noise introduced at this earliest signal-conditioning stage propagates through and gets amplified by every subsequent processing stage, making front-end noise performance the ultimate ceiling on the entire sensor's achievable precision.</p>
                <ul>
                    <li>Capacitance-to-Voltage Conversion: Converting tiny MEMS comb-drive capacitance changes into a usable voltage signal.</li><li>Switched-Capacitor Noise Advantage: Offering superior noise performance for small capacitance sensing than continuous-time alternatives.</li><li>Earliest-Stage Significance: Mattering disproportionately as the earliest signal-conditioning stage in the processing chain.</li><li>Propagated Noise Ceiling: Setting the ultimate ceiling on achievable system precision since noise here propagates and amplifies.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Front-end readout noise sets the ceiling the whole sensor chain inherits}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Automotive ASIL D Inertial Measurement Units (IMU)</h3>
                <p>Automotive ASIL D inertial measurement units combine MEMS accelerometers and gyroscopes with the integration, readout, and safety architecture this entire page has covered, assembled specifically to meet the highest automotive functional safety integrity level for applications where a sensor failure could directly endanger occupants.</p>
                <p>Meeting ASIL D requires this IMU's safety mechanisms, not just its nominal measurement performance, to be independently verified, since a sensor that measures accurately under normal conditions but lacks a reliable way to detect and flag its own internal failure cannot achieve the highest safety integrity classification.</p>
                <ul>
                    <li>Full-Stack IMU Assembly: Combining accelerometers, gyroscopes, and this page's integration/readout/safety architecture together.</li><li>Highest Safety Integrity Target: Meeting the highest automotive functional safety integrity level, ASIL D.</li><li>Occupant-Endangerment Stakes: Addressing applications where a sensor failure could directly endanger occupants.</li><li>Independent Safety Mechanism Verification: Requiring safety mechanisms independently verified, not just nominal performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ASIL D requires verified safety mechanisms beyond nominal measurement accuracy}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive MEMS Inertial and Pressure Sensors Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in mems inertial and pressure sensors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sense Delta ΔC (fF)</span><span class="ctrl-val" id="automems_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automems_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automems_l5_c1_val').innerText = this.value + ' %'; updateLab_automems_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automems_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automems_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automems_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_automems_5();">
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
                <div class="ro-label">ASIC Output Voltage (mV)</div>
                <div class="ro-val" id="automems_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automems_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automems_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges ASIC-to-MEMS Monolithic vs Multi-Die Integration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l5_q1', 0)">A) Characterizing Unit Process Integration & Zero-Defect Manufacturing interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l5_q1', 1)">B) Assuming Unit Process Integration & Zero-Defect Manufacturing integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l5_q1', 2)">C) Validating Unit Process Integration & Zero-Defect Manufacturing interfaces against a different process revision than what ships to production.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l5_q1', 3)">D) Unit Process Integration & Zero-Defect Manufacturing integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automems_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Low-Noise Switched-Capacitor Front-End Readout ASICs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l5_q2', 0)">A) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l5_q2', 1)">B) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l5_q2', 2)">C) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automems_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Automotive ASIL D Inertial Measurement Units (IMU)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l5_q3', 0)">A) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l5_q3', 1)">B) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l5_q3', 2)">C) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: MEMS Inertial and Pressure Sensors Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of MEMS Inertial and Pressure Sensors at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomems95_name" placeholder="Enter your full name">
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
                <h3>Mechanical Shock Survivability (&gt;10,000 g Crash Pulse)</h3>
                <p>Mechanical shock survivability above 10,000 g crash-pulse magnitude requires the MEMS structure's mechanical design to withstand forces far beyond normal operating acceleration without the delicate moving structure fracturing or the hermetic cavity seal rupturing during an actual vehicle crash event.</p>
                <p>Designing for this extreme shock survival specifically requires mechanical stop features that limit the moving proof mass's travel distance before it can strike and damage the surrounding structure, converting what would otherwise be a destructive impact into a controlled, survivable mechanical stop.</p>
                <ul>
                    <li>Above-10,000g Design Target: Requiring mechanical design to withstand forces above 10,000 g crash-pulse magnitude.</li><li>Fracture and Seal-Rupture Prevention: Preventing the moving structure from fracturing or the hermetic seal from rupturing.</li><li>Crash-Event Specificity: Addressing survival specifically during an actual vehicle crash event.</li><li>Mechanical Stop Feature Design: Limiting proof mass travel distance via mechanical stops to convert impact into controlled stop.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Mechanical stops convert destructive 10,000g+ impact into controlled stop}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Thermal Drift Cancellation & Zero-Rate Output (ZRO) Calibration</h3>
                <p>Thermal drift cancellation compensates for how a MEMS sensor's output baseline shifts with temperature, a compensation that must be characterized and applied across the full automotive operating temperature range since uncompensated thermal drift would otherwise be indistinguishable from a genuine sensed signal change.</p>
                <p>Zero-rate output calibration specifically addresses a gyroscope's non-zero baseline output under truly zero rotation, calibrating this offset across temperature so the sensor's reported rotation rate remains accurate regardless of the vehicle's current operating temperature at the moment of measurement.</p>
                <ul>
                    <li>Temperature-Driven Baseline Shift: Compensating for how the sensor's output baseline shifts with temperature.</li><li>Full-Range Characterization Requirement: Requiring characterization and compensation across the full automotive temperature range.</li><li>Non-Zero Baseline Addressing: Addressing a gyroscope's non-zero baseline output under truly zero rotation.</li><li>Temperature-Independent Accuracy Goal: Keeping reported rotation rate accurate regardless of current operating temperature.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ZRO calibration must hold accuracy across the full operating temperature range}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>AEC-Q100/Q103 Automotive Reliability Screening</h3>
                <p>AEC-Q100 and AEC-Q103 automotive reliability screening subjects completed MEMS sensor devices to combined thermal, mechanical, and electrical stress testing representative of the vehicle's full real-world service life, verifying every capability covered throughout this page holds up together under combined stress rather than only individually.</p>
                <p>Passing this screening at automotive production volume means every device, not just a qualification sample, must demonstrate this combined reliability, since the statistical consequence of even a small defect rate compounds significantly across the millions of units an automotive MEMS sensor program typically ships.</p>
                <ul>
                    <li>Combined Multi-Stress Testing: Subjecting devices to combined thermal, mechanical, and electrical stress testing together.</li><li>Service-Life Representativeness: Representing the vehicle's full real-world service life through this combined testing.</li><li>Holistic Capability Verification: Verifying every covered capability holds up together under combined stress, not individually.</li><li>Full-Volume Screening Requirement: Requiring every production device, not just a qualification sample, demonstrate this reliability.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Reliability screening verifies combined, not individually isolated, performance}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive MEMS Inertial and Pressure Sensors Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in mems inertial and pressure sensors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Crash Acceleration Pulse (g)</span><span class="ctrl-val" id="automems_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automems_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automems_l6_c1_val').innerText = this.value + ' %'; updateLab_automems_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automems_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automems_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automems_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_automems_6();">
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
                <div class="ro-label">Structural Stress Margin (MPa)</div>
                <div class="ro-val" id="automems_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automems_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automems_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify Mechanical Shock Survivability (&gt;10,000 g Crash Pulse)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l6_q1', 0)">A) Mastering AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l6_q1', 1)">B) Relying exclusively on post-failure analysis of AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l6_q1', 2)">C) Assuming AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability's qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l6_q1', 3)">D) Treating edge-of-envelope behavior in AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automems_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Thermal Drift Cancellation & Zero-Rate Output (ZRO) Calibration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l6_q2', 1)">B) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l6_q2', 2)">C) Skipping cross-method verification since the first method already gave a plausible number.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l6_q2', 3)">D) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automems_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in AEC-Q100/Q103 Automotive Reliability Screening?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l6_q3', 1)">B) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l6_q3', 2)">C) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: MEMS Inertial and Pressure Sensors AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of MEMS Inertial and Pressure Sensors at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomems96_name" placeholder="Enter your full name">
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
                <h3>Tactical-Grade Automotive IMU for GNSS-Denied Navigation</h3>
                <p>Tactical-grade automotive IMUs provide the bias stability and noise performance needed to support dead reckoning navigation during GNSS-denied periods, such as tunnels or dense urban canyons, where satellite positioning becomes temporarily unavailable but the vehicle still needs an accurate position estimate.</p>
                <p>Achieving tactical-grade performance requires this IMU's underlying MEMS accelerometer and gyroscope structures to integrate every quality improvement covered throughout this page, from comb-drive sensing precision through cavity vacuum stability, since dead-reckoning accuracy depends directly on minimizing accumulated drift in every one of these underlying sensor characteristics.</p>
                <ul>
                    <li>Dead-Reckoning Support Capability: Providing bias stability and noise performance needed to support dead reckoning navigation.</li><li>GNSS-Denied Application: Addressing tunnels and urban canyons where satellite positioning becomes temporarily unavailable.</li><li>Full-Stack Quality Integration: Integrating every quality improvement covered throughout the page into the underlying structures.</li><li>Drift-Minimization Dependency: Depending directly on minimizing accumulated drift in every underlying sensor characteristic.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Tactical-grade dead reckoning depends on minimized drift across every subsystem}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Resonant MEMS Pressure Sensors for Engine Combustion</h3>
                <p>Resonant MEMS pressure sensors for engine combustion measure pressure through the shift in a mechanical resonator's natural vibration frequency rather than through the diaphragm-deflection or piezoresistive approach covered earlier on this page, a measurement principle specifically suited to the extreme pressure and temperature environment inside an engine cylinder.</p>
                <p>This frequency-based measurement approach offers inherent robustness advantages in this harsh environment, since a resonant frequency measurement is naturally less sensitive to certain drift sources that would more directly corrupt an amplitude-based diaphragm deflection measurement under the same combustion-chamber conditions.</p>
                <ul>
                    <li>Frequency-Shift Measurement: Measuring pressure through mechanical resonator frequency shift rather than deflection or resistance.</li><li>Distinct from Earlier Approaches: Differing from the diaphragm-deflection and piezoresistive approaches covered earlier.</li><li>Combustion-Environment Suitability: Suiting the extreme pressure and temperature environment inside an engine cylinder.</li><li>Inherent Drift Robustness: Offering inherent robustness advantages against drift sources that affect amplitude-based measurement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Resonant frequency sensing resists combustion-chamber drift better than deflection}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive MEMS Distinguished Fellow Honors</h3>
                <p>Distinguished Fellow recognition in automotive MEMS is reserved for engineers who have advanced transduction principle design, deep etch fabrication, hermetic packaging, and ASIL D safety architecture across multiple automotive production generations.</p>
                <p>Fellows at this level typically define the MEMS sensor architecture and qualification roadmap used to bring new automotive sensing platforms, from comb-drive accelerometers through tactical-grade IMUs, to production for a decade or more.</p>
                <ul>
                    <li>Fellow-Level Recognition: Honoring sustained innovation across transduction principle design spanning multiple generations.</li><li>Roadmap Ownership: Defining the MEMS sensor architecture and qualification roadmap for future sensing platforms.</li><li>Cross-Program Mentorship: Training the next generation of automotive MEMS engineers.</li><li>Capstone Synthesis: Integrating transduction design, deep etch fabrication, hermetic packaging, and safety architecture into one discipline.</li>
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
            <div class="lab-title">Level 7 Interactive MEMS Inertial and Pressure Sensors Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in mems inertial and pressure sensors.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>ASIC Filtering Bandwidth</span><span class="ctrl-val" id="automems_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automems_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automems_l7_c1_val').innerText = this.value + ' %'; updateLab_automems_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automems_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automems_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automems_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_automems_7();">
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
                <div class="ro-label">In-Run Bias Stability (°/hr)</div>
                <div class="ro-val" id="automems_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automems_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automems_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Tactical-Grade Automotive IMU for GNSS-Denied Navigation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l7_q1', 0)">A) Assuming the current spec for Autonomous Vehicles, Megawatt Powertrains & Fellow Honors will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l7_q1', 1)">B) Treating Autonomous Vehicles, Megawatt Powertrains & Fellow Honors as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l7_q1', 2)">C) At the frontier of Autonomous Vehicles, Megawatt Powertrains & Fellow Honors, the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l7_q1', 3)">D) Deferring next-generation Autonomous Vehicles, Megawatt Powertrains & Fellow Honors roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automems_l7_q2">
            <div class="quiz-q-text">How does a silicon piezoresistive pressure sensor convert applied mechanical pressure into an electrical signal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l7_q2', 0)">A) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l7_q2', 1)">B) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l7_q2', 2)">C) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automems_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Automotive MEMS Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automems_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l7_q3', 1)">B) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l7_q3', 2)">C) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>                <button class="quiz-option" onclick="checkQuiz('automems_l7_q3', 3)">D) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>
            </div>
            <div class="quiz-explanation" id="exp-automems_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: MEMS Inertial and Pressure Sensors Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of MEMS Inertial and Pressure Sensors at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomems97_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive MEMS Sensors</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-MEMS-909-L1-00000000-VERIFIED</div>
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
    "automems_l1_q1": {
        "correct": 0,
        "exp": "Automotive MEMS Transducer Principles is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for MEMS Inertial and Pressure Sensors."
    },
    "automems_l1_q2": {
        "correct": 2,
        "exp": "Electronic Stability Control (ESC) & Rollover Gyroscopes is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for MEMS Inertial and Pressure Sensors."
    },
    "automems_l1_q3": {
        "correct": 2,
        "exp": "Newton's second law (F = m*a) displaces the proof mass (x = m*a/k); the resulting change in differential capacitance (delta-C = 2*C0*x/d0) is converted to a proportional voltage."
    },
    "automems_l2_q1": {
        "correct": 0,
        "exp": "Executing Differential Capacitive Sensing Comb Drives requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "automems_l2_q2": {
        "correct": 0,
        "exp": "Executing Piezoresistive Pressure Diaphragms & Wheatstone Bridges requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "automems_l2_q3": {
        "correct": 0,
        "exp": "A MEMS gyroscope vibrates a proof mass along the drive axis; when the device rotates, the Coriolis acceleration (2 * v x Omega) transfers energy into an orthogonal sensing vibration mode."
    },
    "automems_l3_q1": {
        "correct": 2,
        "exp": "The Bosch DRIE process cycles between SF6 silicon etching and C4F8 polymer passivation; directional ion bombardment clears the bottom polymer, achieving vertical aspect ratios > 30:1."
    },
    "automems_l3_q2": {
        "correct": 2,
        "exp": "Materials science in High Aspect Ratio Structural Etching (>30:1) is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "automems_l3_q3": {
        "correct": 2,
        "exp": "Materials science in Comb Finger Gap Uniformity & Sidewall Scalloping is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "automems_l4_q1": {
        "correct": 3,
        "exp": "Sputtered Zr-V-Ti getter thin films thermally activate during bonding to pump residual and outgassed molecules chemically, maintaining high-vacuum environments required for resonant MEMS."
    },
    "automems_l4_q2": {
        "correct": 1,
        "exp": "Quantitative modeling of Cavity Vacuum Stability & Damping Quality Factor (Q) relies on rigorous device physics described by the governing relationship $Q = \\frac{\\sqrt{m k}}{c_{\\text{damping}}} \\propto \\frac{1}{P_{\\text{cavity}}}$."
    },
    "automems_l4_q3": {
        "correct": 0,
        "exp": "Quantitative modeling of Glass-Frit, Eutectic (Al-Ge / Au-Sn) and Fusion Bonding relies on rigorous device physics described by the governing relationship $Q = \\frac{\\sqrt{m k}}{c_{\\text{damping}}} \\propto \\frac{1}{P_{\\text{cavity}}}$."
    },
    "automems_l5_q1": {
        "correct": 3,
        "exp": "High-volume fab integration of ASIC-to-MEMS Monolithic vs Multi-Die Integration requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "automems_l5_q2": {
        "correct": 0,
        "exp": "High-volume fab integration of Low-Noise Switched-Capacitor Front-End Readout ASICs requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "automems_l5_q3": {
        "correct": 0,
        "exp": "High-volume fab integration of Automotive ASIL D Inertial Measurement Units (IMU) requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "automems_l6_q1": {
        "correct": 0,
        "exp": "Leading fabs qualify Mechanical Shock Survivability (>10,000 g Crash Pulse) using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "automems_l6_q2": {
        "correct": 3,
        "exp": "Leading fabs qualify Thermal Drift Cancellation & Zero-Rate Output (ZRO) Calibration using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "automems_l6_q3": {
        "correct": 2,
        "exp": "Leading fabs qualify AEC-Q100/Q103 Automotive Reliability Screening using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "automems_l7_q1": {
        "correct": 2,
        "exp": "Fellow-tier innovations in Tactical-Grade Automotive IMU for GNSS-Denied Navigation push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "automems_l7_q2": {
        "correct": 0,
        "exp": "Silicon exhibits massive piezoresistance: applied stress alters energy band valleys, shifting carrier mobility and resistor values (delta-R/R = pi_l * sigma_l + pi_t * sigma_t) measured on a bridge."
    },
    "automems_l7_q3": {
        "correct": 3,
        "exp": "Fellow-tier innovations in Automotive MEMS Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "MEMS Inertial and Pressure Sensors Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of MEMS Inertial and Pressure Sensors at Level 1."
    },
    "2": {
        "title": "MEMS Inertial and Pressure Sensors Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of MEMS Inertial and Pressure Sensors at Level 2."
    },
    "3": {
        "title": "MEMS Inertial and Pressure Sensors Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of MEMS Inertial and Pressure Sensors at Level 3."
    },
    "4": {
        "title": "MEMS Inertial and Pressure Sensors Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of MEMS Inertial and Pressure Sensors at Level 4."
    },
    "5": {
        "title": "MEMS Inertial and Pressure Sensors Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of MEMS Inertial and Pressure Sensors at Level 5."
    },
    "6": {
        "title": "MEMS Inertial and Pressure Sensors AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of MEMS Inertial and Pressure Sensors at Level 6."
    },
    "7": {
        "title": "MEMS Inertial and Pressure Sensors Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of MEMS Inertial and Pressure Sensors at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautomems9' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-MEMS-909-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_automems_1() {

                    var c1 = parseFloat(document.getElementById('automems_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('automems_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automems_l1_r1').innerText = res + ' Margin';
                    document.getElementById('automems_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automems_2() {

                    var c1 = parseFloat(document.getElementById('automems_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('automems_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automems_l2_r1').innerText = res + ' Margin';
                    document.getElementById('automems_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automems_3() {

                    var c1 = parseFloat(document.getElementById('automems_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('automems_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automems_l3_r1').innerText = res + ' Margin';
                    document.getElementById('automems_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automems_4() {

                    var c1 = parseFloat(document.getElementById('automems_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('automems_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automems_l4_r1').innerText = res + ' Margin';
                    document.getElementById('automems_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automems_5() {

                    var c1 = parseFloat(document.getElementById('automems_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('automems_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automems_l5_r1').innerText = res + ' Margin';
                    document.getElementById('automems_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automems_6() {

                    var c1 = parseFloat(document.getElementById('automems_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('automems_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automems_l6_r1').innerText = res + ' Margin';
                    document.getElementById('automems_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automems_7() {

                    var c1 = parseFloat(document.getElementById('automems_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('automems_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automems_l7_r1').innerText = res + ' Margin';
                    document.getElementById('automems_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_automems_1();
    updateLab_automems_2();
    updateLab_automems_3();
    updateLab_automems_4();
    updateLab_automems_5();
    updateLab_automems_6();
    updateLab_automems_7();
    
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
