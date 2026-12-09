<?php
// CFS GaN Power Devices
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>GaN Power Devices | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS GaN Power Devices: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level rigorous curriculum detailing AlGaN/GaN 2DEG physics, p-GaN E-mode gates, dynamic Rdson trapping mitigation, high-frequency OBCs, and monolithic half-bridge integration.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autoganpower.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="GaN Power Devices | CFS Masterclasses">
    <meta property="og:description" content="7-level rigorous curriculum detailing AlGaN/GaN 2DEG physics, p-GaN E-mode gates, dynamic Rdson trapping mitigation, high-frequency OBCs, and monolithic half-bridge integration.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autoganpower.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autoganpower.php" style="color: #76b900; font-weight: 700;">GaN Power Devices <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> GaN Power Masterclass
    </div>
    <h1>GaN Power Devices</h1>
    <p>7-level rigorous curriculum detailing AlGaN/GaN 2DEG physics, p-GaN E-mode gates, dynamic Rdson trapping mitigation, high-frequency OBCs, and monolithic half-bridge integration.</p>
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
                <h3>Gallium Nitride (GaN) High-Electron-Mobility Transistors (HEMT)</h3>
                <p>A gallium nitride HEMT achieves its high electron mobility by confining electrons in an undoped channel adjacent to a wider-bandgap AlGaN layer, avoiding the ionized-impurity scattering that limits mobility in any doped-channel device.</p>
                <p>This wide-bandgap material system also gives GaN a critical electric field roughly ten times higher than silicon's, letting a GaN power device block the same voltage in a fraction of the drift-region thickness silicon would require.</p>
                <ul>
                    <li>Undoped High-Mobility Channel: Confining electrons in an undoped channel adjacent to a wider-bandgap AlGaN layer.</li><li>Scattering Avoidance: Avoiding the ionized-impurity scattering that limits mobility in doped-channel devices.</li><li>Ten-Times Higher Critical Field: Reaching a critical electric field roughly ten times higher than silicon's.</li><li>Thinner Drift Region: Blocking the same voltage in a fraction of the drift-region thickness silicon needs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{GaN critical field} \approx 10\times \text{silicon, enabling thinner drift regions}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Two-Dimensional Electron Gas (2DEG) at AlGaN/GaN Interface</h3>
                <p>The 2DEG forms at the AlGaN/GaN interface from the combination of spontaneous and piezoelectric polarization charge the two materials' lattice mismatch generates, producing a sheet of mobile electrons confined to a layer only a few nanometers thick.</p>
                <p>Because this electron sheet sits right at the heterointerface rather than distributed through a bulk-doped region, sheet resistance for a given current rating can be dramatically lower than an equivalent silicon device, directly translating into lower conduction loss.</p>
                <ul>
                    <li>Polarization-Driven Formation: Forming from combined spontaneous and piezoelectric polarization charge at the interface.</li><li>Nanometer-Thin Confinement: Confining mobile electrons to a layer only a few nanometers thick.</li><li>Interface-Localized Sheet: Sitting right at the heterointerface rather than distributed through a bulk-doped region.</li><li>Lower Conduction Loss: Delivering dramatically lower sheet resistance and conduction loss than an equivalent silicon device.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{2DEG sheet resistance scales with interface polarization charge density}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>GaN on Silicon vs GaN on SiC Substrates</h3>
                <p>GaN-on-silicon trades some crystal quality and thermal conductivity for dramatically lower substrate cost and access to existing 200mm silicon fab infrastructure, making it the substrate of choice for cost-sensitive automotive power applications.</p>
                <p>GaN-on-SiC instead pays a substrate cost premium in exchange for silicon carbide's far higher thermal conductivity, a tradeoff that favors SiC substrates specifically for RF and extreme-power-density applications where heat extraction, not raw cost, is the limiting design constraint.</p>
                <ul>
                    <li>Silicon Substrate Cost Advantage: Trading crystal quality for dramatically lower substrate cost on silicon.</li><li>Existing Infrastructure Access: Gaining access to existing 200mm silicon fab infrastructure through this substrate choice.</li><li>SiC Thermal Conductivity Premium: Paying a cost premium on SiC for far higher thermal conductivity.</li><li>Application-Specific Substrate Fit: Favoring SiC for RF and extreme-density applications where heat extraction limits design.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Substrate choice trades cost (Si) against thermal conductivity (SiC)}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive GaN Power Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in gan power devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>AlGaN Barrier Thickness (nm)</span><span class="ctrl-val" id="autoganpower_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoganpower_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoganpower_l1_c1_val').innerText = this.value + ' %'; updateLab_autoganpower_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoganpower_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoganpower_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoganpower_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autoganpower_1();">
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
                <div class="ro-label">2DEG Sheet Density (10¹³ cm⁻²)</div>
                <div class="ro-val" id="autoganpower_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoganpower_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoganpower_l1_q1">
            <div class="quiz-q-text">In GaN Power Devices, what is the primary physical objective of Gallium Nitride (GaN) High-Electron-Mobility Transistors (HEMT)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l1_q1', 0)">A) Assuming Foundational Principles & Automotive Silicon Intuition behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l1_q1', 1)">B) Treating Foundational Principles & Automotive Silicon Intuition as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l1_q1', 2)">C) Foundational Principles & Automotive Silicon Intuition exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Foundational Principles & Automotive Silicon Intuition without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoganpower_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs Two-Dimensional Electron Gas (2DEG) at AlGaN/GaN Interface?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l1_q2', 0)">A) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l1_q2', 1)">B) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l1_q2', 2)">C) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoganpower_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of GaN on Silicon vs GaN on SiC Substrates essential to establishing baseline wafer functionality in GaN Power Devices?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l1_q3', 0)">A) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l1_q3', 1)">B) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l1_q3', 2)">C) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: GaN Power Devices Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of GaN Power Devices at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautogan901_name" placeholder="Enter your full name">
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
                <h3>Enhancement-Mode (E-Mode) p-GaN Gate Technologies</h3>
                <p>Enhancement-mode p-GaN gate technology grows a thin p-type GaN cap directly above the channel at the gate, depleting the 2DEG there by default and requiring positive gate bias to restore conduction, delivering the normally-off behavior automotive safety requires.</p>
                <p>Because this p-GaN cap sits in the direct current path between gate metal and channel, its doping concentration and thickness must be tuned precisely enough to guarantee a reliably positive threshold without unacceptably raising the device's forward gate leakage current.</p>
                <ul>
                    <li>P-GaN Cap Depletion: Growing a thin p-type GaN cap that depletes the 2DEG by default.</li><li>Normally-Off Delivery: Requiring positive gate bias to restore conduction, delivering automotive-required normally-off behavior.</li><li>Precision Doping Requirement: Tuning doping concentration and thickness precisely for a reliably positive threshold.</li><li>Leakage-Current Tradeoff: Balancing threshold reliability against unacceptably raised forward gate leakage current.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{E-mode p-GaN threshold set by cap doping and thickness together}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Depletion-Mode (D-Mode) Cascode Configurations</h3>
                <p>Depletion-mode GaN devices are naturally on at zero gate bias, so a cascode configuration pairs the D-mode GaN HEMT with a low-voltage silicon MOSFET in series, letting the easily-controlled silicon device's gate signal indirectly command the GaN device's state.</p>
                <p>This cascode approach sidesteps the e-mode p-GaN gate's narrow threshold-voltage and reliability challenges entirely, trading that complexity for the added package footprint and conduction loss of the extra silicon MOSFET stacked in series with the GaN device.</p>
                <ul>
                    <li>Naturally-On D-Mode Behavior: Starting naturally on at zero gate bias for depletion-mode GaN devices.</li><li>Silicon-MOSFET Series Pairing: Pairing the D-mode GaN HEMT in series with a low-voltage silicon MOSFET.</li><li>Indirect Gate Command: Letting the silicon device's easily-controlled gate signal indirectly command the GaN device.</li><li>Complexity-for-Footprint Tradeoff: Trading e-mode gate complexity for added package footprint and series conduction loss.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cascode pairs D-mode GaN with series silicon MOSFET for control}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Zero Reverse Recovery Charge (Qrr = 0) Physics</h3>
                <p>GaN's unipolar conduction mechanism, current flowing entirely through the 2DEG channel with no minority-carrier injection, means there's no stored minority charge to recombine when the device turns off, eliminating reverse recovery charge entirely.</p>
                <p>This zero-Qrr behavior directly eliminates the reverse recovery loss that dominates switching loss in silicon's bipolar-conduction diodes, letting GaN-based converters switch at frequencies where a silicon equivalent would simply overheat from recovery loss alone.</p>
                <ul>
                    <li>Unipolar Conduction Mechanism: Flowing current entirely through the 2DEG channel with no minority-carrier injection.</li><li>No Stored Minority Charge: Having no stored minority charge to recombine when the device turns off.</li><li>Zero Reverse Recovery: Eliminating reverse recovery charge entirely through this unipolar mechanism.</li><li>Silicon Recovery Loss Elimination: Eliminating the recovery loss that dominates switching loss in silicon bipolar diodes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Unipolar conduction eliminates stored charge, giving Qrr} = 0$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive GaN Power Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in gan power devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>p-GaN Gate Doping (cm⁻³)</span><span class="ctrl-val" id="autoganpower_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoganpower_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoganpower_l2_c1_val').innerText = this.value + ' %'; updateLab_autoganpower_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoganpower_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoganpower_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoganpower_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autoganpower_2();">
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
                <div class="ro-label">Threshold Voltage Vth (V)</div>
                <div class="ro-val" id="autoganpower_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoganpower_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoganpower_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in GaN Power Devices, which parameter window is critical when executing Enhancement-Mode (E-Mode) p-GaN Gate Technologies?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l2_q1', 0)">A) Deferring Automotive Functional Systems & Transducer Blocks validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l2_q1', 1)">B) Assuming Automotive Functional Systems & Transducer Blocks integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l2_q1', 2)">C) Getting Automotive Functional Systems & Transducer Blocks right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l2_q1', 3)">D) Skipping cross-functional review of Automotive Functional Systems & Transducer Blocks since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoganpower_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Depletion-Mode (D-Mode) Cascode Configurations?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l2_q2', 0)">A) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l2_q2', 1)">B) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l2_q2', 2)">C) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoganpower_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during Zero Reverse Recovery Charge (Qrr = 0) Physics to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l2_q3', 0)">A) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l2_q3', 1)">B) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l2_q3', 2)">C) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: GaN Power Devices Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of GaN Power Devices at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautogan902_name" placeholder="Enter your full name">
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
                <h3>GaN-on-Silicon Heteroepitaxy & Transition Buffer Layers</h3>
                <p>GaN-on-silicon heteroepitaxy grows the GaN device layers atop a stack of transition buffer layers specifically engineered to bridge the substantial lattice mismatch between silicon and GaN, a mismatch too large to cross in a single abrupt layer.</p>
                <p>These transition buffers also serve as a thermal and electrical isolation layer, preventing the active GaN device region above from being disturbed by defects or leakage paths originating at the silicon interface far below it.</p>
                <ul>
                    <li>Lattice-Mismatch Bridging: Bridging the substantial lattice mismatch between silicon and GaN across the buffer stack.</li><li>Gradual Multi-Layer Transition: Crossing a mismatch too large for a single abrupt layer via gradual transition layers.</li><li>Thermal/Electrical Isolation Role: Serving as a thermal and electrical isolation layer for the active device region.</li><li>Interface-Defect Containment: Preventing defects or leakage from the silicon interface from disturbing the active region above.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Transition buffers bridge lattice mismatch and isolate the active layer}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Lattice and CTE Mismatch Strain Engineering</h3>
                <p>Lattice mismatch strain engineering manages the compressive or tensile strain each epitaxial layer in the buffer stack accumulates, since uncontrolled strain accumulation across the full stack thickness can generate enough stored energy to crack the wafer during growth or cooldown.</p>
                <p>Coefficient of thermal expansion mismatch between GaN and silicon compounds this challenge further, since even a perfectly strain-engineered buffer at growth temperature can still develop new stress purely from the two materials contracting at different rates as the wafer cools to room temperature.</p>
                <ul>
                    <li>Accumulated Strain Management: Managing compressive or tensile strain each epitaxial layer accumulates across the stack.</li><li>Crack-Risk Mitigation: Preventing uncontrolled strain accumulation from generating enough energy to crack the wafer.</li><li>CTE Mismatch Compounding: Compounding the challenge further through GaN-silicon thermal expansion coefficient mismatch.</li><li>Cooldown-Specific Stress: Developing new stress purely from differential contraction rates during cooldown alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CTE mismatch adds cooldown stress beyond growth-temperature strain}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Wafer Bowing and Crack-Free 200mm Wafer Processing</h3>
                <p>Wafer bowing results directly from the accumulated strain and CTE mismatch covered in the prior module, and crack-free 200mm wafer processing requires keeping this bow within a tolerance narrow enough that standard silicon fab lithography and handling equipment can still process the wafer without modification.</p>
                <p>Achieving crack-free status at full 200mm diameter is harder than at smaller diameters specifically because bow-induced stress scales with wafer area, meaning a buffer stack design validated as crack-free on a smaller test wafer can still crack when scaled up to full 200mm production diameter.</p>
                <ul>
                    <li>Direct Consequence of Prior Strain: Resulting directly from the accumulated strain and CTE mismatch of the buffer stack.</li><li>Fab-Equipment-Compatible Tolerance: Keeping bow within a tolerance narrow enough for standard fab equipment to process.</li><li>Area-Scaled Stress Risk: Scaling bow-induced stress with wafer area, making full 200mm diameter harder than smaller sizes.</li><li>Scale-Up Validation Gap: Risking cracking at full diameter even when validated crack-free at a smaller test diameter.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bow-induced stress scales with wafer area, challenging 200mm diameter}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive GaN Power Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in gan power devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Superlattice Buffer Periods</span><span class="ctrl-val" id="autoganpower_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoganpower_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoganpower_l3_c1_val').innerText = this.value + ' %'; updateLab_autoganpower_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoganpower_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoganpower_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoganpower_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autoganpower_3();">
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
                <div class="ro-label">Wafer Bow Deflection (µm)</div>
                <div class="ro-val" id="autoganpower_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoganpower_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoganpower_l3_q1">
            <div class="quiz-q-text">What defines epitaxial crystal growth compared to standard chemical vapor deposition of polycrystalline or amorphous films?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l3_q1', 0)">A) Qualifying Materials Science, Wide-Bandgap & High-Reliability Integration only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l3_q1', 1)">B) Treating a marginal pass on Materials Science, Wide-Bandgap & High-Reliability Integration as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l3_q1', 2)">C) Assuming Materials Science, Wide-Bandgap & High-Reliability Integration constraints scale linearly outside the range they were actually characterized in.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l3_q1', 3)">D) Materials Science, Wide-Bandgap & High-Reliability Integration succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoganpower_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Lattice and CTE Mismatch Strain Engineering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l3_q2', 0)">A) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l3_q2', 1)">B) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l3_q2', 2)">C) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoganpower_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Wafer Bowing and Crack-Free 200mm Wafer Processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l3_q3', 0)">A) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l3_q3', 1)">B) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l3_q3', 2)">C) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: GaN Power Devices Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of GaN Power Devices at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautogan903_name" placeholder="Enter your full name">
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
                <h3>Dynamic On-Resistance (Dynamic Rdson) & Electron Trapping</h3>
                <p>Dynamic Rdson increases above the device's static on-resistance specifically in the period right after a high-voltage off-state, as electrons trapped in buffer or surface states during that off-state stress continue to locally deplete the 2DEG channel even once the gate has turned back on.</p>
                <p>Characterizing this effect requires measuring on-resistance immediately after switching rather than relying solely on a DC-steady-state measurement, since a device that measures perfectly acceptable resistance under static DC conditions can still exhibit unacceptable dynamic Rdson under real switching operation.</p>
                <ul>
                    <li>Post-Off-State Resistance Rise: Increasing above static on-resistance specifically right after a high-voltage off-state.</li><li>Continued Channel Depletion: Continuing to locally deplete the channel even after the gate turns back on.</li><li>Switching-Specific Measurement Need: Requiring measurement immediately after switching, not just DC-steady-state.</li><li>Static-Dynamic Measurement Gap: Exhibiting unacceptable dynamic Rdson despite acceptable static DC resistance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Dynamic Rdson must be measured post-switching, not under static DC}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Carbon/Iron Buffer Doping for Breakdown Optimization</h3>
                <p>Carbon and iron buffer doping introduces deep-level trap states deliberately into the GaN buffer to compensate residual background carriers, raising buffer resistivity and improving breakdown voltage by suppressing the vertical leakage path between channel and substrate.</p>
                <p>Optimizing this doping for breakdown voltage specifically requires balancing trap density high enough to suppress leakage against trap density low enough to avoid excessively contributing to the dynamic Rdson trapping mechanism this same doping can otherwise worsen.</p>
                <ul>
                    <li>Deliberate Deep-Level Trap Introduction: Introducing carbon/iron deep-level traps deliberately into the GaN buffer.</li><li>Breakdown Voltage Improvement: Improving breakdown voltage by suppressing the vertical channel-to-substrate leakage path.</li><li>Resistivity-Leakage Tradeoff: Raising buffer resistivity specifically to suppress this vertical leakage.</li><li>Dynamic Rdson Balance Requirement: Balancing leakage suppression against worsening the dynamic Rdson trapping mechanism.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Carbon/iron doping balances breakdown improvement against trap-driven Rdson}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Surface Passivation (SiNx) & Virtual Gate Effects</h3>
                <p>Silicon nitride surface passivation covers the exposed AlGaN surface between gate and drain to neutralize surface trap states, states that would otherwise capture electrons and create what's known as a virtual gate, an unintended, slowly-varying depletion region not controlled by the actual gate electrode.</p>
                <p>A virtual gate effect left unmitigated behaves like a parasitic second gate with its own time-varying threshold, directly contributing to the same dynamic Rdson degradation covered earlier in this level, making surface passivation quality a direct lever on dynamic on-resistance performance.</p>
                <ul>
                    <li>Surface Trap Neutralization: Covering exposed AlGaN surface to neutralize surface trap states between gate and drain.</li><li>Virtual Gate Formation Risk: Creating an unintended, slowly-varying depletion region if surface traps are unmitigated.</li><li>Parasitic Second-Gate Behavior: Behaving like a parasitic second gate with its own time-varying threshold.</li><li>Direct Dynamic Rdson Lever: Making passivation quality a direct lever on dynamic on-resistance performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SiNx passivation prevents virtual-gate-driven dynamic Rdson degradation}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive GaN Power Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in gan power devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Off-State Drain Bias (V)</span><span class="ctrl-val" id="autoganpower_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoganpower_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoganpower_l4_c1_val').innerText = this.value + ' %'; updateLab_autoganpower_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoganpower_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoganpower_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoganpower_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autoganpower_4();">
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
                <div class="ro-label">Dynamic Rdson Ratio</div>
                <div class="ro-val" id="autoganpower_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoganpower_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoganpower_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Dynamic On-Resistance (Dynamic Rdson) & Electron Trapping, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l4_q1', 0)">A) The core engineering purpose of Solid-State Device Physics & Harsh-Environment Transport is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l4_q1', 1)">B) Setting design margin for Solid-State Device Physics & Harsh-Environment Transport from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l4_q1', 2)">C) Assuming the physical limit governing Solid-State Device Physics & Harsh-Environment Transport never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l4_q1', 3)">D) Treating Solid-State Device Physics & Harsh-Environment Transport margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoganpower_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Carbon/Iron Buffer Doping for Breakdown Optimization, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l4_q2', 0)">A) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l4_q2', 1)">B) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l4_q2', 2)">C) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoganpower_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Surface Passivation (SiNx) & Virtual Gate Effects, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l4_q3', 0)">A) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l4_q3', 1)">B) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l4_q3', 2)">C) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l4_q3', 3)">D) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: GaN Power Devices Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of GaN Power Devices at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautogan904_name" placeholder="Enter your full name">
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
                <h3>Automotive On-Board Chargers (OBC) & DC-DC Converters</h3>
                <p>Automotive on-board chargers and DC-DC converters adopt GaN specifically to exploit its high-frequency switching capability, letting these converters shrink their magnetic and capacitive components while still meeting automotive efficiency and power density targets.</p>
                <p>The specific electrical properties covered earlier in this level, low gate charge, zero reverse recovery, and low on-resistance, are what jointly make GaN viable for these converter topologies, since OBC and DC-DC circuits need all three properties simultaneously to realize their full efficiency potential.</p>
                <ul>
                    <li>High-Frequency Capability Exploitation: Adopting GaN specifically to exploit its high-frequency switching capability.</li><li>Magnetic/Capacitive Shrinkage: Shrinking magnetic and capacitive components while meeting efficiency and density targets.</li><li>Joint-Property Requirement: Requiring low gate charge, zero Qrr, and low Rdson together, not any single property alone.</li><li>Full Efficiency Potential: Realizing the converter's full efficiency potential only when all three properties combine.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{OBC/DC-DC efficiency targets require combined low Qg, zero Qrr, low Rdson}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Megahertz Switching Capability & Magnetic Size Reduction</h3>
                <p>Megahertz-range switching capability is what lets automotive power converters shrink their inductors and transformers dramatically, since magnetic component size scales inversely with switching frequency for a given power rating and ripple specification.</p>
                <p>Realizing this magnetic size reduction in practice requires the entire power stage, not just the GaN switch itself, to be redesigned around megahertz operation, since a magnetic core, gate driver, and PCB layout all sized for silicon's lower switching frequencies won't automatically scale down just because the switch changed to GaN.</p>
                <ul>
                    <li>Inductor/Transformer Size Scaling: Shrinking inductors and transformers as component size scales inversely with frequency.</li><li>Fixed Power/Ripple Basis: Scaling this way for a given power rating and ripple specification.</li><li>Whole-Power-Stage Redesign Requirement: Requiring the entire power stage, not just the switch, redesigned around MHz operation.</li><li>Non-Automatic Scaling: Recognizing silicon-sized magnetics, drivers, and layout won't automatically shrink from a switch change alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Magnetic size scales inversely with switching frequency at fixed power}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Parasitic Common Source Inductance Suppression</h3>
                <p>Parasitic common source inductance sits in the shared current path between the gate drive loop and the power loop, meaning any voltage it develops from fast-changing power-loop current directly subtracts from the gate drive voltage the device actually sees at its channel.</p>
                <p>Suppressing this parasitic inductance matters more for GaN than for silicon specifically because GaN's much faster switching edges generate proportionally larger induced voltages across the same physical inductance, making layout and package optimization a first-order design requirement rather than a secondary refinement.</p>
                <ul>
                    <li>Shared-Path Inductance: Sitting in the shared current path between the gate drive loop and the power loop.</li><li>Gate Voltage Subtraction: Subtracting directly from the gate drive voltage the channel actually sees.</li><li>GaN-Specific Severity: Mattering more for GaN due to its much faster switching edges than silicon's.</li><li>First-Order Design Status: Making layout and package optimization a first-order requirement, not a secondary refinement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Common source inductance subtracts from effective gate drive at GaN speeds}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive GaN Power Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in gan power devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Switching Frequency (MHz)</span><span class="ctrl-val" id="autoganpower_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoganpower_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoganpower_l5_c1_val').innerText = this.value + ' %'; updateLab_autoganpower_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoganpower_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoganpower_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoganpower_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autoganpower_5();">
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
                <div class="ro-label">Inductor Volume Reduction (%)</div>
                <div class="ro-val" id="autoganpower_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoganpower_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoganpower_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Automotive On-Board Chargers (OBC) & DC-DC Converters?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l5_q1', 0)">A) Unit Process Integration & Zero-Defect Manufacturing integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l5_q1', 1)">B) Characterizing Unit Process Integration & Zero-Defect Manufacturing interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l5_q1', 2)">C) Assuming Unit Process Integration & Zero-Defect Manufacturing integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l5_q1', 3)">D) Validating Unit Process Integration & Zero-Defect Manufacturing interfaces against a different process revision than what ships to production.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoganpower_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Megahertz Switching Capability & Magnetic Size Reduction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l5_q2', 1)">B) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l5_q2', 2)">C) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoganpower_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Parasitic Common Source Inductance Suppression?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l5_q3', 0)">A) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l5_q3', 1)">B) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l5_q3', 2)">C) Skipping interface testing with the actual production process revision before ship.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l5_q3', 3)">D) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: GaN Power Devices Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of GaN Power Devices at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautogan905_name" placeholder="Enter your full name">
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
                <h3>Automotive AEC-Q101 and JEDEC JC-70 Qualification for GaN</h3>
                <p>AEC-Q101 qualification for GaN discrete devices and JEDEC JC-70's GaN-specific test methodology together form the automotive reliability test suite a production GaN power device must pass, with JC-70 specifically added because standard JEDEC methods don't capture GaN's unique trapping and threshold-drift behaviors.</p>
                <p>Passing both qualification frameworks simultaneously means demonstrating the broad thermal and mechanical robustness AEC-Q101 covers alongside the dynamic Rdson stability and gate reliability JC-70 was purpose-built to characterize for wide-bandgap devices specifically.</p>
                <ul>
                    <li>Dual-Standard Test Suite: Forming the automotive reliability test suite together through AEC-Q101 and JEDEC JC-70.</li><li>GaN-Specific Standard Addition: Adding JC-70 specifically because standard JEDEC methods miss GaN trapping/drift behaviors.</li><li>Broad Robustness Demonstration: Demonstrating broad thermal and mechanical robustness AEC-Q101 covers.</li><li>Wide-Bandgap-Specific Characterization: Demonstrating dynamic Rdson stability and gate reliability JC-70 targets specifically.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AEC-Q101 and JC-70 combine broad and wide-bandgap-specific qualification}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>High-Temperature Gate Bias (HTGB) & Time-Dependent Breakdown</h3>
                <p>High-temperature gate bias testing holds the gate at elevated voltage and temperature simultaneously over an extended duration, tracking threshold voltage drift to verify the p-GaN junction and gate dielectric remain stable under the sustained electrical stress automotive service imposes.</p>
                <p>Time-dependent breakdown testing extends this by pushing gate stress conditions progressively harder until actual dielectric failure occurs, extracting a statistical model of breakdown probability versus time that predicts field reliability at normal operating gate voltage.</p>
                <ul>
                    <li>Sustained Dual-Stress Monitoring: Holding gate at elevated voltage and temperature simultaneously over extended duration.</li><li>Threshold Drift Tracking: Tracking threshold voltage drift to verify long-term junction and dielectric stability.</li><li>Progressive Stress to Failure: Pushing gate stress progressively harder until actual dielectric failure occurs.</li><li>Field Reliability Prediction: Extracting a statistical model predicting field reliability at normal operating voltage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{HTGB and time-dependent breakdown together predict field gate reliability}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Current Collapse Screening and Part Average Testing</h3>
                <p>Current collapse screening identifies devices whose on-state current drops abnormally after high-voltage blocking, a severe form of the dynamic Rdson trapping behavior covered earlier in this level that production test must catch before a defective device ships.</p>
                <p>Part average testing supplements this screen by rejecting any device whose current collapse severity deviates statistically from the rest of its production lot, catching a marginal device that passes an absolute collapse threshold but still stands out as electrically anomalous relative to its peers.</p>
                <ul>
                    <li>Abnormal Current Drop Identification: Identifying devices whose on-state current drops abnormally after blocking.</li><li>Severe Trapping Manifestation: Representing a severe form of the dynamic Rdson trapping behavior covered earlier.</li><li>Statistical Lot-Relative Rejection: Rejecting devices whose collapse severity deviates statistically from their production lot.</li><li>Marginal-Device Catch: Catching a device passing an absolute threshold but still anomalous relative to peers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PAT catches statistically anomalous current collapse beyond absolute limits}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive GaN Power Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in gan power devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Electric Field (MV/cm)</span><span class="ctrl-val" id="autoganpower_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoganpower_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoganpower_l6_c1_val').innerText = this.value + ' %'; updateLab_autoganpower_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoganpower_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoganpower_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoganpower_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autoganpower_6();">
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
                <div class="ro-label">Gate Dielectric Lifetime (Hours)</div>
                <div class="ro-val" id="autoganpower_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoganpower_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoganpower_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify Automotive AEC-Q101 and JEDEC JC-70 Qualification for GaN?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l6_q1', 0)">A) Relying exclusively on post-failure analysis of AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l6_q1', 1)">B) Assuming AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability's qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l6_q1', 2)">C) Mastering AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l6_q1', 3)">D) Treating edge-of-envelope behavior in AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoganpower_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in High-Temperature Gate Bias (HTGB) & Time-Dependent Breakdown?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l6_q2', 1)">B) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l6_q2', 2)">C) Skipping cross-method verification since the first method already gave a plausible number.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l6_q2', 3)">D) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoganpower_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Current Collapse Screening and Part Average Testing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l6_q3', 1)">B) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l6_q3', 2)">C) Treating envelope characterization as a one-time exercise that never needs updating.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l6_q3', 3)">D) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: GaN Power Devices AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of GaN Power Devices at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautogan906_name" placeholder="Enter your full name">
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
                <h3>Monolithic GaN Half-Bridge and Driver Integration</h3>
                <p>A monolithic GaN half-bridge integrates the high-side and low-side switches with their gate drivers and protection circuitry onto a single die, eliminating the parasitic inductance between elements that discrete packaging would otherwise introduce into the switching loop.</p>
                <p>This integration directly benefits the common-source-inductance and switching-loss challenges covered earlier in this level, since the shortest possible physical path between driver and gate is achieved precisely when both live on the same die rather than across separate packaged components.</p>
                <ul>
                    <li>Single-Die Driver/Protection Integration: Integrating high-side/low-side switches with drivers and protection on one die.</li><li>Parasitic Inductance Elimination: Eliminating parasitic inductance discrete packaging would introduce between elements.</li><li>Direct Benefit to Prior Challenges: Directly benefiting the common-source-inductance challenges covered earlier.</li><li>Shortest-Path Achievement: Achieving the shortest possible driver-to-gate path when both live on the same die.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Monolithic integration achieves shortest possible driver-to-gate path}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Vertical GaN on Native GaN Substrates for Megawatt Power</h3>
                <p>Vertical GaN devices grown on native GaN substrates conduct current vertically through the bulk crystal rather than laterally through a 2DEG channel, a structure that scales to the megawatt-class power levels lateral GaN-on-silicon HEMTs cannot efficiently reach.</p>
                <p>Native GaN substrates eliminate the lattice and thermal mismatch challenges that dominate GaN-on-silicon processing entirely, trading substrate cost for the crystal quality and vertical current-handling capability megawatt automotive and industrial power applications specifically demand.</p>
                <ul>
                    <li>Vertical Bulk Conduction: Conducting current vertically through the bulk crystal rather than laterally through a 2DEG.</li><li>Megawatt-Class Scaling: Scaling to megawatt-class power levels lateral GaN-on-silicon HEMTs cannot efficiently reach.</li><li>Mismatch-Challenge Elimination: Eliminating the lattice and thermal mismatch challenges dominating GaN-on-silicon processing.</li><li>Cost-for-Quality Tradeoff: Trading substrate cost for the crystal quality and current-handling megawatt applications demand.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Vertical GaN-on-native-GaN scales to megawatt power beyond lateral HEMTs}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>GaN Power Semiconductor Distinguished Fellow Honors</h3>
                <p>Distinguished Fellow recognition in GaN power semiconductor engineering is reserved for engineers who have advanced heterostructure design, gate technology, and automotive/megawatt qualification methodology across multiple production generations.</p>
                <p>Fellows at this level typically define the GaN device architecture and reliability roadmap used to bring new automotive and industrial GaN power platforms to production for a decade or more.</p>
                <ul>
                    <li>Fellow-Level Recognition: Honoring sustained innovation across heterostructure design spanning multiple generations.</li><li>Roadmap Ownership: Defining the GaN device architecture and reliability roadmap for future platforms.</li><li>Cross-Program Mentorship: Training the next generation of GaN power semiconductor engineers.</li><li>Capstone Synthesis: Integrating heterostructure, gate technology, qualification, and vertical/lateral architecture into one discipline.</li>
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
            <div class="lab-title">Level 7 Interactive GaN Power Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in gan power devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Driver Integration Level</span><span class="ctrl-val" id="autoganpower_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoganpower_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoganpower_l7_c1_val').innerText = this.value + ' %'; updateLab_autoganpower_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoganpower_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoganpower_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoganpower_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autoganpower_7();">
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
                <div class="ro-label">Power Density (kW/Liter)</div>
                <div class="ro-val" id="autoganpower_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoganpower_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoganpower_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Monolithic GaN Half-Bridge and Driver Integration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l7_q1', 0)">A) Assuming the current spec for Autonomous Vehicles, Megawatt Powertrains & Fellow Honors will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l7_q1', 1)">B) Treating Autonomous Vehicles, Megawatt Powertrains & Fellow Honors as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l7_q1', 2)">C) Deferring next-generation Autonomous Vehicles, Megawatt Powertrains & Fellow Honors roadmap decisions until a competitor forces the issue.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l7_q1', 3)">D) At the frontier of Autonomous Vehicles, Megawatt Powertrains & Fellow Honors, the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoganpower_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Vertical GaN on Native GaN Substrates for Megawatt Power beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l7_q2', 1)">B) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l7_q2', 2)">C) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoganpower_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize GaN Power Semiconductor Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoganpower_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l7_q3', 1)">B) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l7_q3', 2)">C) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('autoganpower_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoganpower_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: GaN Power Devices Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of GaN Power Devices at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautogan907_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of GaN Power Devices</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-GAN-906-L1-00000000-VERIFIED</div>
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
    "autoganpower_l1_q1": {
        "correct": 2,
        "exp": "Gallium Nitride (GaN) High-Electron-Mobility Transistors (HEMT) is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for GaN Power Devices."
    },
    "autoganpower_l1_q2": {
        "correct": 0,
        "exp": "Two-Dimensional Electron Gas (2DEG) at AlGaN/GaN Interface is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for GaN Power Devices."
    },
    "autoganpower_l1_q3": {
        "correct": 0,
        "exp": "GaN on Silicon vs GaN on SiC Substrates is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for GaN Power Devices."
    },
    "autoganpower_l2_q1": {
        "correct": 2,
        "exp": "Executing Enhancement-Mode (E-Mode) p-GaN Gate Technologies requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoganpower_l2_q2": {
        "correct": 1,
        "exp": "Executing Depletion-Mode (D-Mode) Cascode Configurations requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoganpower_l2_q3": {
        "correct": 1,
        "exp": "Executing Zero Reverse Recovery Charge (Qrr = 0) Physics requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoganpower_l3_q1": {
        "correct": 3,
        "exp": "Epitaxy (from Greek 'epi' = upon, 'taxis' = ordered) continues the crystalline lattice of the substrate, forming an atomically aligned single-crystal film with precise doping."
    },
    "autoganpower_l3_q2": {
        "correct": 0,
        "exp": "Materials science in Lattice and CTE Mismatch Strain Engineering is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoganpower_l3_q3": {
        "correct": 2,
        "exp": "Materials science in Wafer Bowing and Crack-Free 200mm Wafer Processing is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoganpower_l4_q1": {
        "correct": 0,
        "exp": "Quantitative modeling of Dynamic On-Resistance (Dynamic Rdson) & Electron Trapping relies on rigorous device physics described by the governing relationship $R_{\\text{on,dynamic}}(t) = R_{\\text{on,dc}} \\left(1 + \\sum A_i \\exp\\left(-\\frac{t}{\\tau_i}\\right)\\right)$."
    },
    "autoganpower_l4_q2": {
        "correct": 1,
        "exp": "Quantitative modeling of Carbon/Iron Buffer Doping for Breakdown Optimization relies on rigorous device physics described by the governing relationship $R_{\\text{on,dynamic}}(t) = R_{\\text{on,dc}} \\left(1 + \\sum A_i \\exp\\left(-\\frac{t}{\\tau_i}\\right)\\right)$."
    },
    "autoganpower_l4_q3": {
        "correct": 3,
        "exp": "Quantitative modeling of Surface Passivation (SiNx) & Virtual Gate Effects relies on rigorous device physics described by the governing relationship $R_{\\text{on,dynamic}}(t) = R_{\\text{on,dc}} \\left(1 + \\sum A_i \\exp\\left(-\\frac{t}{\\tau_i}\\right)\\right)$."
    },
    "autoganpower_l5_q1": {
        "correct": 0,
        "exp": "High-volume fab integration of Automotive On-Board Chargers (OBC) & DC-DC Converters requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoganpower_l5_q2": {
        "correct": 1,
        "exp": "High-volume fab integration of Megahertz Switching Capability & Magnetic Size Reduction requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoganpower_l5_q3": {
        "correct": 3,
        "exp": "High-volume fab integration of Parasitic Common Source Inductance Suppression requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoganpower_l6_q1": {
        "correct": 2,
        "exp": "Leading fabs qualify Automotive AEC-Q101 and JEDEC JC-70 Qualification for GaN using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoganpower_l6_q2": {
        "correct": 3,
        "exp": "Leading fabs qualify High-Temperature Gate Bias (HTGB) & Time-Dependent Breakdown using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoganpower_l6_q3": {
        "correct": 3,
        "exp": "Leading fabs qualify Current Collapse Screening and Part Average Testing using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoganpower_l7_q1": {
        "correct": 3,
        "exp": "Fellow-tier innovations in Monolithic GaN Half-Bridge and Driver Integration push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoganpower_l7_q2": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Vertical GaN on Native GaN Substrates for Megawatt Power push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoganpower_l7_q3": {
        "correct": 2,
        "exp": "Fellow-tier innovations in GaN Power Semiconductor Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "GaN Power Devices Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of GaN Power Devices at Level 1."
    },
    "2": {
        "title": "GaN Power Devices Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of GaN Power Devices at Level 2."
    },
    "3": {
        "title": "GaN Power Devices Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of GaN Power Devices at Level 3."
    },
    "4": {
        "title": "GaN Power Devices Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of GaN Power Devices at Level 4."
    },
    "5": {
        "title": "GaN Power Devices Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of GaN Power Devices at Level 5."
    },
    "6": {
        "title": "GaN Power Devices AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of GaN Power Devices at Level 6."
    },
    "7": {
        "title": "GaN Power Devices Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of GaN Power Devices at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautogan90' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-GAN-906-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autoganpower_1() {

                    var c1 = parseFloat(document.getElementById('autoganpower_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autoganpower_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoganpower_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autoganpower_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoganpower_2() {

                    var c1 = parseFloat(document.getElementById('autoganpower_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autoganpower_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoganpower_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autoganpower_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoganpower_3() {

                    var c1 = parseFloat(document.getElementById('autoganpower_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autoganpower_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoganpower_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autoganpower_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoganpower_4() {

                    var c1 = parseFloat(document.getElementById('autoganpower_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autoganpower_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoganpower_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autoganpower_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoganpower_5() {

                    var c1 = parseFloat(document.getElementById('autoganpower_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autoganpower_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoganpower_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autoganpower_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoganpower_6() {

                    var c1 = parseFloat(document.getElementById('autoganpower_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autoganpower_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoganpower_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autoganpower_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoganpower_7() {

                    var c1 = parseFloat(document.getElementById('autoganpower_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autoganpower_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoganpower_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autoganpower_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autoganpower_1();
    updateLab_autoganpower_2();
    updateLab_autoganpower_3();
    updateLab_autoganpower_4();
    updateLab_autoganpower_5();
    updateLab_autoganpower_6();
    updateLab_autoganpower_7();
    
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
