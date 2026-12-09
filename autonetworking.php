<?php
// CFS In-Vehicle Networking and Connectivity
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>In-Vehicle Networking and Connectivity | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS In-Vehicle Networking and Connectivity: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass spanning CAN-FD, single-pair automotive Ethernet (1000BASE-T1), multi-gigabit SerDes, UWB digital car key, and 100Gbps zonal optical backbones.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autonetworking.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="In-Vehicle Networking and Connectivity | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass spanning CAN-FD, single-pair automotive Ethernet (1000BASE-T1), multi-gigabit SerDes, UWB digital car key, and 100Gbps zonal optical backbones.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autonetworking.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autonetworking.php" style="color: #76b900; font-weight: 700;">In-Vehicle Networking and Connectivity <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Automotive Networking Masterclass
    </div>
    <h1>In-Vehicle Networking and Connectivity</h1>
    <p>7-level masterclass spanning CAN-FD, single-pair automotive Ethernet (1000BASE-T1), multi-gigabit SerDes, UWB digital car key, and 100Gbps zonal optical backbones.</p>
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
                <h3>In-Vehicle Networking Architecture</h3>
                <p>A modern vehicle's electronic architecture layers multiple bus technologies — CAN/CAN-FD for body and powertrain control, Ethernet for high-bandwidth sensor and infotainment data, LIN for low-cost actuator nodes — connected through central or zonal gateway ECUs.</p>
                <p>Automotive network architects partition signals across these buses by bandwidth need and latency tolerance, since a safety-critical braking command and a streaming camera feed have fundamentally different timing requirements that no single bus technology serves equally well.</p>
                <ul>
                    <li><strong>In-Vehicle Networking Architecture:</strong> Layered multi-bus topology assigning signals to the bus technology matching their bandwidth and latency needs.</li><li><strong>Gateway Partitioning:</strong> Central/zonal gateway ECUs bridge otherwise-incompatible bus domains within a single vehicle.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$BW_{\text{required}} = \sum_{i} \frac{S_i}{T_i} \le BW_{\text{bus,available}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>CAN, CAN-FD, and LIN Physical Layer Transceivers</h3>
                <p>CAN uses a differential two-wire bus with dominant/recessive bit arbitration giving every node equal access without a bus master, CAN-FD extends this with a faster data phase for higher throughput, and LIN uses a single wire with one designated master to cut per-node transceiver cost.</p>
                <p>Automotive transceiver qualification tests all three physical layers independently since each tolerates a different noise and fault environment — LIN's single-wire design is inherently more susceptible to ground-offset noise than CAN's differential pair.</p>
                <ul>
                    <li><strong>CAN, CAN-FD, and LIN Physical Layer Transceivers:</strong> Three distinct bus physical layers trading cost, throughput, and noise immunity differently.</li><li><strong>Arbitration Mechanism:</strong> CAN/CAN-FD use dominant-bit arbitration for masterless multi-node access; LIN relies on a single bus master.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{bit}} = \frac{1}{f_{\text{CAN}}}, \quad f_{\text{CAN-FD,data}} \gg f_{\text{CAN,arbitration}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Automotive Wiring Harness Optimization</h3>
                <p>Every additional wire in a vehicle's harness adds weight, cost, and a potential failure point, which is why automotive network design actively trades wire count against bus bandwidth — a single twisted-pair Ethernet link can replace dozens of discrete point-to-point wires.</p>
                <p>Harness weight reduction has become a direct fuel-economy and EV-range lever, giving network architects a quantifiable incentive to consolidate signals onto fewer, higher-bandwidth buses wherever latency and reliability requirements allow.</p>
                <ul>
                    <li><strong>Automotive Wiring Harness Optimization:</strong> Bus consolidation trading wire count and harness weight against available per-bus bandwidth.</li><li><strong>Weight-to-Range Coupling:</strong> Harness mass reduction directly improves fuel economy or EV range, incentivizing bus consolidation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta m_{\text{harness}} = n_{\text{wires,eliminated}} \cdot \rho_{\text{wire}} \cdot L_{\text{avg}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive In-Vehicle Networking and Connectivity Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in in-vehicle networking and connectivity.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>CAN-FD Bit Timing (ns)</span><span class="ctrl-val" id="autonetworking_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autonetworking_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autonetworking_l1_c1_val').innerText = this.value + ' %'; updateLab_autonetworking_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autonetworking_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autonetworking_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autonetworking_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autonetworking_1();">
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
                <div class="ro-label">Data Phase Bitrate (Mbps)</div>
                <div class="ro-val" id="autonetworking_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autonetworking_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autonetworking_l1_q1">
            <div class="quiz-q-text">A vehicle network architect must assign a braking command signal and a streaming camera feed to different buses. What principle drives this partitioning decision?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l1_q1', 0)">A) Signals are partitioned across bus technologies by their bandwidth need and latency tolerance, since no single bus serves both equally well</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l1_q1', 1)">B) All signals should always share a single bus technology regardless of their timing requirements</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l1_q1', 2)">C) Camera feeds are always assigned to CAN because CAN has the highest available bandwidth</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l1_q1', 3)">D) Braking commands require no latency guarantee and can share bandwidth with any traffic</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autonetworking_l1_q2">
            <div class="quiz-q-text">Why does automotive transceiver qualification test CAN, CAN-FD, and LIN physical layers independently rather than assuming one test covers all three?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l1_q2', 0)">A) Each physical layer tolerates a different noise and fault environment, such as LIN's single-wire design being more susceptible to ground-offset noise than CAN's differential pair</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l1_q2', 1)">B) CAN, CAN-FD, and LIN are electrically identical at the physical layer, making separate testing redundant</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l1_q2', 2)">C) LIN transceivers require no qualification testing of any kind</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l1_q2', 3)">D) CAN-FD testing automatically validates LIN performance in every case</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autonetworking_l1_q3">
            <div class="quiz-q-text">Why has automotive wiring harness weight reduction become a direct incentive for network architects to consolidate signals onto fewer, higher-bandwidth buses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l1_q3', 0)">A) Harness mass reduction directly improves fuel economy or EV range, giving a quantifiable engineering incentive beyond just cost</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l1_q3', 1)">B) Harness weight has no measurable relationship to vehicle fuel economy or range</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l1_q3', 2)">C) Wire count has never been a factor in automotive network architecture decisions</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l1_q3', 3)">D) Consolidating signals onto fewer buses always increases total harness weight</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: In-Vehicle Networking and Connectivity Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of In-Vehicle Networking and Connectivity at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautonet911_name" placeholder="Enter your full name">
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
                <h3>Automotive 100BASE-T1 & 1000BASE-T1 Ethernet</h3>
                <p>100BASE-T1 and 1000BASE-T1 adapt standard Ethernet to run over a single automotive-grade twisted pair instead of the four-pair cabling used in IT environments, using full-duplex transmission on the same wire pair simultaneously in both directions.</p>
                <p>Automotive adoption of single-pair Ethernet directly serves the wiring harness weight reduction goal, letting a single twisted pair deliver gigabit-class bandwidth to high-resolution cameras and radar sensors that previously required dedicated coaxial or multi-wire links.</p>
                <ul>
                    <li><strong>Automotive 100BASE-T1 & 1000BASE-T1 Ethernet:</strong> Single twisted-pair Ethernet variants delivering full-duplex gigabit-class bandwidth for automotive sensors.</li><li><strong>Echo Cancellation:</strong> Full-duplex single-pair operation requires active echo cancellation to separate transmit and receive signals on the same wire.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$SNR_{\text{required}} = 10\log_{10}\!\left(\frac{P_{\text{signal}}}{P_{\text{echo residual}} + P_{\text{noise}}}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>PAM3 and PAM4 Modulation Over Single Twisted Pair</h3>
                <p>PAM3 and PAM4 encode multiple bits per symbol by transmitting three or four discrete voltage levels respectively, rather than the two levels of simple binary signaling, packing more data into the same bus bandwidth and cable.</p>
                <p>Automotive PAM3/PAM4 links require tighter transmitter linearity and receiver equalization than binary signaling, since the smaller voltage spacing between adjacent symbol levels leaves less margin against the noise and reflections present in a vehicle's electrically harsh wiring environment.</p>
                <ul>
                    <li><strong>PAM3 and PAM4 Modulation Over Single Twisted Pair:</strong> Multi-level voltage signaling packing more bits per symbol onto the same automotive cable bandwidth.</li><li><strong>Reduced Noise Margin:</strong> Smaller voltage spacing between symbol levels demands tighter linearity and equalization than simple binary signaling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{bits/symbol}} = \log_2(M), \quad M \in \{3,4\}\ \text{(PAM levels)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Multi-Gigabit SerDes for Camera and Display Links (FPD-Link/GMSL)</h3>
                <p>FPD-Link and GMSL serializer/deserializer chipsets compress high-resolution camera or display data into a serial stream at the source and reconstruct it at the destination, enabling long cable runs that parallel video interfaces could not reliably support.</p>
                <p>Automotive ADAS camera systems depend on these SerDes links holding deterministic, low-latency throughput across the vehicle's full temperature and vibration range, since a dropped or delayed frame directly degrades the perception system's real-time object-detection accuracy.</p>
                <ul>
                    <li><strong>Multi-Gigabit SerDes for Camera and Display Links (FPD-Link/GMSL):</strong> Serializer/deserializer chipsets enabling long-reach, high-resolution camera and display data links.</li><li><strong>Deterministic Latency Requirement:</strong> ADAS perception accuracy depends on consistent, low-latency frame delivery across temperature and vibration extremes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{frame latency}} = t_{\text{serialize}} + t_{\text{propagation}} + t_{\text{deserialize}} < t_{\text{deadline}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive In-Vehicle Networking and Connectivity Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in in-vehicle networking and connectivity.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cable Length (m)</span><span class="ctrl-val" id="autonetworking_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autonetworking_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autonetworking_l2_c1_val').innerText = this.value + ' %'; updateLab_autonetworking_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autonetworking_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autonetworking_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autonetworking_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autonetworking_2();">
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
                <div class="ro-label">Received Eye Height (mV)</div>
                <div class="ro-val" id="autonetworking_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autonetworking_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autonetworking_l2_q1">
            <div class="quiz-q-text">Why does automotive 100BASE-T1/1000BASE-T1 Ethernet directly serve the industry's harness weight reduction goal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l2_q1', 0)">A) A single twisted pair can deliver gigabit-class bandwidth that previously required dedicated coaxial or multi-wire links for high-resolution sensors</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l2_q1', 1)">B) Single-pair Ethernet requires more wires than the multi-wire links it replaces</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l2_q1', 2)">C) 100BASE-T1 and 1000BASE-T1 cannot be used for any sensor data, only infotainment</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l2_q1', 3)">D) Single-pair Ethernet eliminates the need for any wiring harness entirely</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autonetworking_l2_q2">
            <div class="quiz-q-text">Why do PAM3/PAM4 automotive links require tighter transmitter linearity and receiver equalization than simple binary signaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l2_q2', 0)">A) The smaller voltage spacing between adjacent multi-level symbols leaves less noise margin in a vehicle's electrically harsh wiring environment</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l2_q2', 1)">B) PAM3/PAM4 signaling has no relationship to voltage level spacing or noise margin</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l2_q2', 2)">C) Binary signaling always requires tighter equalization than multi-level signaling</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l2_q2', 3)">D) Multi-level signaling automatically doubles the noise margin compared to binary signaling</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autonetworking_l2_q3">
            <div class="quiz-q-text">Why must FPD-Link/GMSL SerDes camera links hold deterministic, low-latency throughput across a vehicle's full temperature and vibration range?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l2_q3', 0)">A) A dropped or delayed frame directly degrades the ADAS perception system's real-time object-detection accuracy</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l2_q3', 1)">B) Camera frame timing has no relationship to ADAS perception system accuracy</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l2_q3', 2)">C) SerDes links are only used for non-safety infotainment displays, never for ADAS cameras</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l2_q3', 3)">D) Deterministic latency is only required at room temperature, not across the full automotive range</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: In-Vehicle Networking and Connectivity Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of In-Vehicle Networking and Connectivity at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautonet912_name" placeholder="Enter your full name">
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
                <h3>High-Voltage Fault Protection on Bus Lines (±58V to ±70V)</h3>
                <p>Automotive bus transceivers must survive sustained fault conditions — a shorted battery line, a reversed connector, a double-battery jump start — without permanent damage, specified as surviving a ±58V to ±70V fault range on bus pins that nominally carry only a few volts.</p>
                <p>Meeting this fault-voltage spec requires on-chip protection clamps and current-limiting structures that activate fast enough to prevent junction damage, yet stay transparent to the transceiver's normal low-voltage signaling during fault-free operation.</p>
                <ul>
                    <li><strong>High-Voltage Fault Protection on Bus Lines (±58V to ±70V):</strong> On-chip clamp structures surviving extreme fault voltages without disrupting normal low-voltage signaling.</li><li><strong>Dual-Mode Requirement:</strong> Protection clamps must be transparent during normal operation yet activate fast enough during a fault to prevent junction damage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{clamp}} \ge V_{\text{fault,max}} = 70\text{V}, \quad t_{\text{response}} \ll t_{\text{thermal damage}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Electrostatic Discharge (ESD &gt; 8kV) and Transient Immunity</h3>
                <p>An ESD event dumps a transient current pulse into a chip pin in nanoseconds, and automotive transceiver pins are qualified to survive discharge events above 8kV under the human-body-model test, far exceeding what a typical consumer-electronics part needs to withstand.</p>
                <p>Automotive ESD protection structures must dissipate this transient energy without triggering latch-up or leaving residual leakage that would degrade the transceiver's long-term reliability over a vehicle's full service life.</p>
                <ul>
                    <li><strong>Electrostatic Discharge (ESD &gt; 8kV) and Transient Immunity:</strong> Nanosecond-scale transient protection qualified well above typical consumer-electronics ESD requirements.</li><li><strong>Latch-Up Avoidance:</strong> ESD structures must dissipate transient energy without triggering a self-sustaining latch-up condition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{ESD}}(t) = \frac{V_{\text{ESD}}}{R_{\text{discharge}}} \, e^{-t/\tau_{\text{HBM}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Direct Power Injection (DPI) & RF Immunity Testing</h3>
                <p>DPI testing injects RF energy directly onto a bus line through a coupling network across a wide frequency sweep, verifying that the transceiver's digital signaling continues to function correctly even while under RF interference that the vehicle's own radios, cell phones, or external emitters might realistically couple onto the wiring.</p>
                <p>Automotive DPI qualification defines pass/fail not just by whether the chip survives physically, but by whether bus communication continues error-free throughout the entire injected RF power and frequency sweep, since a momentary comms dropout during a safety-critical message is itself a failure.</p>
                <ul>
                    <li><strong>Direct Power Injection (DPI) & RF Immunity Testing:</strong> Wideband RF interference injection verifying continued error-free bus communication, not just physical survival.</li><li><strong>Comms-Continuity Pass Criterion:</strong> A momentary communication dropout during injected RF counts as a failure even if the chip is not physically damaged.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{injected}}(f) \text{ swept}, \quad \text{BER}(f) < \text{BER}_{\text{spec}} \ \forall f$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive In-Vehicle Networking and Connectivity Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in in-vehicle networking and connectivity.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>ESD Surge Current (A)</span><span class="ctrl-val" id="autonetworking_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autonetworking_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autonetworking_l3_c1_val').innerText = this.value + ' %'; updateLab_autonetworking_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autonetworking_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autonetworking_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autonetworking_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autonetworking_3();">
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
                <div class="ro-label">Clamped Bus Voltage (V)</div>
                <div class="ro-val" id="autonetworking_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autonetworking_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autonetworking_l3_q1">
            <div class="quiz-q-text">Why must automotive bus transceivers survive fault voltages as high as ±58V to ±70V when nominal bus signaling uses only a few volts?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l3_q1', 0)">A) They must withstand realistic fault conditions like a shorted battery line or reversed connector without permanent damage, while still signaling normally when no fault is present</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l3_q1', 1)">B) The ±58V to ±70V spec represents the normal operating voltage range of the bus during ordinary signaling</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l3_q1', 2)">C) Fault protection is only required for CAN transceivers, never for LIN or Ethernet transceivers</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l3_q1', 3)">D) High-voltage fault tolerance eliminates the need for any normal-voltage signaling capability</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autonetworking_l3_q2">
            <div class="quiz-q-text">What is the primary design challenge in qualifying automotive transceivers against ESD events above 8kV?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l3_q2', 0)">A) Protection structures must dissipate the transient energy without triggering latch-up or leaving residual leakage that degrades long-term reliability</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l3_q2', 1)">B) ESD events above 8kV never actually occur in real automotive environments</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l3_q2', 2)">C) ESD protection structures only need to survive the event once, with no concern for subsequent leakage</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l3_q2', 3)">D) 8kV ESD qualification is identical to typical consumer-electronics ESD requirements</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autonetworking_l3_q3">
            <div class="quiz-q-text">Why does automotive DPI (Direct Power Injection) testing define failure as any communication dropout, not just physical chip damage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l3_q3', 0)">A) A momentary communication dropout during a safety-critical message is itself a failure, even if the chip survives physically undamaged</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l3_q3', 1)">B) DPI testing only evaluates whether the chip physically survives, with no regard for communication continuity</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l3_q3', 2)">C) Communication dropouts during RF injection are expected and acceptable under all automotive specifications</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l3_q3', 3)">D) DPI testing is performed at a single fixed frequency rather than swept across a range</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: In-Vehicle Networking and Connectivity Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of In-Vehicle Networking and Connectivity at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautonet913_name" placeholder="Enter your full name">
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
                <h3>Automotive V2X (Vehicle-to-Everything) 5.9 GHz DSRC & C-V2X</h3>
                <p>DSRC and C-V2X both operate in the 5.9 GHz band to let vehicles broadcast position, speed, and intent messages directly to nearby vehicles and infrastructure, but they use fundamentally different underlying radio access technologies — DSRC derived from Wi-Fi, C-V2X derived from cellular sidelink.</p>
                <p>Automotive V2X modules must meet latency requirements tight enough to support collision-avoidance use cases, since a broadcast message warning of a sudden stop ahead is only useful if it arrives with enough margin for the receiving vehicle's systems to react.</p>
                <ul>
                    <li><strong>Automotive V2X (Vehicle-to-Everything) 5.9 GHz DSRC & C-V2X:</strong> Two competing radio technologies sharing the 5.9 GHz band for vehicle-to-vehicle and vehicle-to-infrastructure broadcast.</li><li><strong>Collision-Avoidance Latency Budget:</strong> V2X messages must arrive with enough margin for the receiving vehicle's systems to actually react.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{reaction margin}} = t_{\text{collision}} - t_{\text{broadcast}} - t_{\text{receive+process}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Ultra-Wideband (UWB) Secure Digital Car Key Transceivers</h3>
                <p>UWB measures the precise time-of-flight of radio pulses between a digital key and the vehicle, enabling centimeter-level distance ranging that distinguishes an authorized key actually near the car from a relay-attack device amplifying the key's signal from far away.</p>
                <p>Automotive UWB key systems are qualified specifically against relay and replay attack scenarios, since the entire security value of precise ranging collapses if an attacker can spoof the time-of-flight measurement itself.</p>
                <ul>
                    <li><strong>Ultra-Wideband (UWB) Secure Digital Car Key Transceivers:</strong> Time-of-flight ranging distinguishing a genuinely nearby key from a relay-attack amplification device.</li><li><strong>Relay-Attack Qualification:</strong> Security qualification specifically targets whether the time-of-flight measurement itself can be spoofed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d_{\text{key}} = \frac{c \cdot t_{\text{ToF}}}{2}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Bluetooth Low Energy & Wi-Fi In-Cabin Connectivity</h3>
                <p>BLE serves low-bandwidth, low-power in-cabin links like phone-as-key and sensor beacons, while in-cabin Wi-Fi serves higher-bandwidth needs like passenger device tethering and software-update downloads, coexisting on overlapping 2.4 GHz spectrum inside the same vehicle.</p>
                <p>Automotive coexistence testing verifies that simultaneous BLE and Wi-Fi activity inside the cabin does not degrade either link below its functional requirement, since a dropped BLE phone-as-key connection during an active Wi-Fi download is a real use case the vehicle must handle gracefully.</p>
                <ul>
                    <li><strong>Bluetooth Low Energy & Wi-Fi In-Cabin Connectivity:</strong> Two in-cabin wireless technologies with different bandwidth/power profiles sharing overlapping 2.4 GHz spectrum.</li><li><strong>Coexistence Testing:</strong> Verifies simultaneous BLE/Wi-Fi operation does not degrade either link below its functional requirement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$SINR_{\text{BLE}} = \frac{P_{\text{BLE}}}{P_{\text{WiFi,interference}} + N_0} \ge SINR_{\text{min}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive In-Vehicle Networking and Connectivity Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in in-vehicle networking and connectivity.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>UWB Pulse Bandwidth (MHz)</span><span class="ctrl-val" id="autonetworking_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autonetworking_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autonetworking_l4_c1_val').innerText = this.value + ' %'; updateLab_autonetworking_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autonetworking_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autonetworking_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autonetworking_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autonetworking_4();">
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
                <div class="ro-label">Ranging Precision (cm)</div>
                <div class="ro-val" id="autonetworking_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autonetworking_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autonetworking_l4_q1">
            <div class="quiz-q-text">Why must automotive V2X modules meet tight latency requirements for collision-avoidance broadcast messages?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l4_q1', 0)">A) A broadcast warning is only useful if it arrives with enough margin for the receiving vehicle's systems to actually react before the collision</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l4_q1', 1)">B) V2X latency has no relationship to the usefulness of collision-avoidance messages</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l4_q1', 2)">C) DSRC and C-V2X both guarantee zero latency under all conditions by design</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l4_q1', 3)">D) Collision-avoidance use cases do not require any broadcast message at all</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autonetworking_l4_q2">
            <div class="quiz-q-text">Why is UWB digital car key security qualification specifically focused on relay-attack and replay scenarios?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l4_q2', 0)">A) The entire security value of precise time-of-flight ranging collapses if an attacker can spoof the distance measurement itself</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l4_q2', 1)">B) UWB ranging cannot be spoofed under any circumstances, making this qualification purely precautionary</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l4_q2', 2)">C) Relay attacks are only a concern for Bluetooth-based key systems, never for UWB</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l4_q2', 3)">D) UWB key systems do not rely on distance measurement for security at all</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autonetworking_l4_q3">
            <div class="quiz-q-text">What is the purpose of automotive BLE/Wi-Fi coexistence testing inside the cabin?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l4_q3', 0)">A) Verifying that simultaneous BLE and Wi-Fi activity does not degrade either link below its functional requirement, such as a phone-as-key connection during a software download</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l4_q3', 1)">B) Coexistence testing verifies that BLE and Wi-Fi can never operate at the same time inside a vehicle</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l4_q3', 2)">C) BLE and Wi-Fi operate on entirely separate, non-overlapping spectrum, making coexistence testing unnecessary</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l4_q3', 3)">D) Coexistence testing only applies to vehicles without any Wi-Fi capability</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: In-Vehicle Networking and Connectivity Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of In-Vehicle Networking and Connectivity at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautonet914_name" placeholder="Enter your full name">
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
                <h3>BCD Process Integration for Integrated CAN/LIN Transceivers</h3>
                <p>A single BCD (bipolar-CMOS-DMOS) process integrates the bipolar or CMOS logic needed for digital protocol handling alongside the high-voltage DMOS drivers needed for bus-line output, avoiding the cost and board space of separate logic and driver chips.</p>
                <p>Automotive transceiver designers choose BCD integration specifically because it lets the same die absorb bus fault voltages at the DMOS output stage while running sensitive digital logic nearby, isolated by the process's dedicated high-voltage isolation structures.</p>
                <ul>
                    <li><strong>BCD Process Integration for Integrated CAN/LIN Transceivers:</strong> Single-die combination of digital logic and high-voltage DMOS bus drivers, avoiding separate logic and driver chips.</li><li><strong>On-Die Isolation Requirement:</strong> High-voltage DMOS output stages must be isolated from sensitive digital logic on the same die.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{isolation}} \ge V_{\text{fault,bus}} - V_{\text{logic,max}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>High-Voltage LDMOS Drivers with Slew Rate Control</h3>
                <p>LDMOS output drivers switch the bus line between its logic states, and slew rate — how fast that transition happens — is deliberately controlled rather than maximized, since an overly sharp transition radiates more electromagnetic emission than a controlled one.</p>
                <p>Automotive LDMOS driver qualification tunes slew rate as a specific tradeoff parameter: too slow and signal integrity at high bit rates suffers, too fast and electromagnetic emission limits are violated.</p>
                <ul>
                    <li><strong>High-Voltage LDMOS Drivers with Slew Rate Control:</strong> Deliberately controlled output transition speed trading signal integrity against electromagnetic emission.</li><li><strong>Emission-vs-Integrity Tradeoff:</strong> Too slow degrades signal integrity at high bit rates; too fast violates EME limits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EME} \propto \left(\frac{dV}{dt}\right)^2, \quad \text{SI margin} \propto \frac{dV}{dt}\cdot t_{\text{bit}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Electromagnetic Emission (EME) Suppression</h3>
                <p>Every switching transceiver radiates some electromagnetic energy, and automotive EME limits exist to prevent that radiation from interfering with the vehicle's own radio receivers, sensors, or neighboring electronic modules sharing the same enclosed chassis environment.</p>
                <p>EME suppression techniques — slew rate control, spread-spectrum clocking, common-mode choke filtering — are layered together rather than relying on any single technique alone, since each addresses a different frequency band or emission mechanism in the full automotive EME test spectrum.</p>
                <ul>
                    <li><strong>Electromagnetic Emission (EME) Suppression:</strong> Layered suppression techniques each targeting a different frequency band or emission mechanism.</li><li><strong>Layered Defense:</strong> No single suppression technique covers the full EME test spectrum; multiple techniques are combined.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EME}_{\text{total}}(f) = \text{EME}_{\text{slew}}(f) + \text{EME}_{\text{clock}}(f) + \text{EME}_{\text{residual}}(f)$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive In-Vehicle Networking and Connectivity Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in in-vehicle networking and connectivity.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Output Driver Rise Time tr (ns)</span><span class="ctrl-val" id="autonetworking_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autonetworking_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autonetworking_l5_c1_val').innerText = this.value + ' %'; updateLab_autonetworking_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autonetworking_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autonetworking_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autonetworking_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autonetworking_5();">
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
                <div class="ro-label">High-Frequency Harmonic EME (dBµV)</div>
                <div class="ro-val" id="autonetworking_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autonetworking_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autonetworking_l5_q1">
            <div class="quiz-q-text">Why do automotive transceiver designers choose a BCD process to integrate CAN/LIN transceivers rather than using separate logic and driver chips?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l5_q1', 0)">A) A single die can absorb bus fault voltages at the DMOS output stage while running sensitive digital logic nearby, isolated by dedicated high-voltage structures</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l5_q1', 1)">B) BCD processes cannot support any high-voltage driver circuitry on the same die as digital logic</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l5_q1', 2)">C) Separate logic and driver chips always provide better fault protection than single-die BCD integration</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l5_q1', 3)">D) BCD integration eliminates the need for any isolation between logic and driver circuitry</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autonetworking_l5_q2">
            <div class="quiz-q-text">Why is LDMOS driver slew rate deliberately controlled rather than simply maximized for the fastest possible switching?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l5_q2', 0)">A) Too slow a transition degrades signal integrity at high bit rates, while too fast a transition violates electromagnetic emission limits</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l5_q2', 1)">B) Slew rate has no measurable effect on either signal integrity or electromagnetic emission</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l5_q2', 2)">C) Maximizing slew rate always improves both signal integrity and emission performance simultaneously</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l5_q2', 3)">D) Slew rate control is only relevant to LIN transceivers, never to CAN transceivers</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autonetworking_l5_q3">
            <div class="quiz-q-text">Why does automotive EME suppression combine multiple techniques like slew rate control, spread-spectrum clocking, and common-mode chokes rather than relying on one alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l5_q3', 0)">A) Each technique addresses a different frequency band or emission mechanism across the full automotive EME test spectrum</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l5_q3', 1)">B) Any single suppression technique is always sufficient to pass the full EME test spectrum</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l5_q3', 2)">C) Common-mode chokes alone address every emission mechanism relevant to automotive qualification</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l5_q3', 3)">D) Spread-spectrum clocking eliminates the need for any other suppression technique</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: In-Vehicle Networking and Connectivity Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of In-Vehicle Networking and Connectivity at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautonet915_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Temperature Grade 1/0 Transceiver Qualification</h3>
                <p>Grade 1 qualification covers -40°C to +125°C, suitable for passenger-compartment electronics, while Grade 0 extends to +150°C for components mounted in or near the engine bay or powertrain where ambient temperatures run substantially hotter.</p>
                <p>A networking transceiver's grade rating constrains where in the vehicle it can physically be placed, so network architects must select transceiver grade based on mounting location before finalizing harness routing, not as an afterthought.</p>
                <ul>
                    <li><strong>AEC-Q100 Temperature Grade 1/0 Transceiver Qualification:</strong> Grade rating (-40°C to +125°C vs +150°C) constraining physical mounting location within the vehicle.</li><li><strong>Location-Driven Selection:</strong> Transceiver grade must be chosen based on mounting location before harness routing is finalized.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{junction,max}} = T_{\text{ambient}} + P_{\text{diss}} \cdot R_{\theta JA}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Common-Mode Choke Integration & S-Parameter Verification</h3>
                <p>A common-mode choke passes differential signal current through while presenting high impedance to common-mode noise current, suppressing exactly the noise mode that otherwise radiates most efficiently from an unshielded automotive twisted pair.</p>
                <p>Automotive network qualification verifies choke performance through full S-parameter characterization across the relevant frequency range, since a choke's common-mode rejection and differential insertion loss both shift with frequency in ways a single-frequency spec check would miss.</p>
                <ul>
                    <li><strong>Common-Mode Choke Integration & S-Parameter Verification:</strong> Noise-suppression component passing differential signal while blocking common-mode current, verified across full frequency sweep.</li><li><strong>Frequency-Dependent Characterization:</strong> S-parameter sweeps needed because rejection and insertion loss both shift with frequency.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$CMRR(f) = 20\log_{10}\!\left(\frac{Z_{\text{common-mode}}(f)}{Z_{\text{differential}}(f)}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Time-Triggered Ethernet (TTEthernet) Determinism</h3>
                <p>Standard Ethernet schedules traffic best-effort, with no guarantee about when a given frame will actually be delivered, while TTEthernet reserves fixed time slots for critical traffic so those frames arrive within a bounded, predictable latency window regardless of other network activity.</p>
                <p>Automotive safety-critical control loops depend on this deterministic guarantee, since a braking or steering command that arrives even slightly late due to contention with best-effort infotainment traffic would be a safety failure, not just a performance degradation.</p>
                <ul>
                    <li><strong>Time-Triggered Ethernet (TTEthernet) Determinism:</strong> Fixed time-slot reservation guaranteeing bounded latency for safety-critical traffic regardless of other network load.</li><li><strong>Safety-Latency Coupling:</strong> A late safety-critical frame due to network contention is a safety failure, not merely a performance issue.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{delivery}} \le t_{\text{slot,end}} - t_{\text{slot,start}} \quad \text{(bounded regardless of contention)}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive In-Vehicle Networking and Connectivity Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in in-vehicle networking and connectivity.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Network Traffic Load (%)</span><span class="ctrl-val" id="autonetworking_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autonetworking_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autonetworking_l6_c1_val').innerText = this.value + ' %'; updateLab_autonetworking_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autonetworking_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autonetworking_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autonetworking_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autonetworking_6();">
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
                <div class="ro-label">Worst-Case Delivery Jitter (µs)</div>
                <div class="ro-val" id="autonetworking_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autonetworking_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autonetworking_l6_q1">
            <div class="quiz-q-text">Why must a network architect select a transceiver's AEC-Q100 temperature grade before finalizing harness routing, rather than as an afterthought?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l6_q1', 0)">A) A transceiver's grade rating directly constrains where in the vehicle it can physically be mounted, such as engine bay versus passenger compartment</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l6_q1', 1)">B) Temperature grade has no relationship to where a transceiver can be physically mounted in the vehicle</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l6_q1', 2)">C) All automotive transceivers share an identical temperature grade regardless of mounting location</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l6_q1', 3)">D) Harness routing is entirely independent of any component's temperature qualification</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autonetworking_l6_q2">
            <div class="quiz-q-text">Why does automotive common-mode choke qualification require full S-parameter characterization across a frequency sweep rather than a single-frequency check?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l6_q2', 0)">A) A choke's common-mode rejection and differential insertion loss both shift with frequency in ways a single-frequency spec check would miss</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l6_q2', 1)">B) Common-mode chokes have identical performance at every frequency, making a sweep unnecessary</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l6_q2', 2)">C) S-parameter characterization is only relevant to optical links, never to common-mode chokes</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l6_q2', 3)">D) A single-frequency check always provides more information than a full frequency sweep</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autonetworking_l6_q3">
            <div class="quiz-q-text">Why is a safety-critical braking command arriving even slightly late due to network contention considered a safety failure rather than just a performance issue?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l6_q3', 0)">A) TTEthernet's deterministic time-slot guarantee exists precisely because any late delivery of a safety-critical frame has direct safety consequences, not just degraded performance</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l6_q3', 1)">B) Braking commands have no timing requirement and can be delayed indefinitely without consequence</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l6_q3', 2)">C) Best-effort Ethernet traffic always has priority over safety-critical control messages</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l6_q3', 3)">D) Network contention never affects the delivery timing of any Ethernet frame</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: In-Vehicle Networking and Connectivity AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of In-Vehicle Networking and Connectivity at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautonet916_name" placeholder="Enter your full name">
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
                <h3>10G/25G Automotive Ethernet for Central Compute</h3>
                <p>Centralized zonal vehicle architectures aggregate sensor and actuator traffic from across the vehicle into a small number of powerful central compute nodes, requiring backbone links at 10G or 25G Ethernet speeds that far exceed the single-digit gigabit links used for individual sensors.</p>
                <p>Automotive 10G/25G Ethernet qualification must hold signal integrity over automotive-grade cabling and connectors rather than the shielded, short-reach cabling typical of data-center 10G/25G deployments, a substantially harder electrical environment to qualify against.</p>
                <ul>
                    <li><strong>10G/25G Automotive Ethernet for Central Compute:</strong> High-speed backbone links aggregating vehicle-wide sensor traffic into centralized zonal compute nodes.</li><li><strong>Harder Electrical Environment:</strong> Must hold signal integrity over automotive-grade cabling, a substantially harder environment than data-center 10G/25G deployments.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\eta_{\text{link margin}} = \frac{SNR_{\text{measured}}}{SNR_{\text{required}}(R_b, \text{BER}_{\text{target}})}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Optical Asymmetric Multi-Gigabit Vehicle Backbones</h3>
                <p>Optical links transmit data as light through fiber rather than electrical signals through copper, offering immunity to the electromagnetic interference that plagues copper backbones in an electrically dense vehicle, at the cost of more complex optical transceiver integration.</p>
                <p>Asymmetric optical backbone designs allocate more bandwidth in one direction than the other, matching the real traffic pattern where large sensor data flows predominantly toward central compute while only lightweight control messages flow back, rather than provisioning symmetric bandwidth that would be wasted.</p>
                <ul>
                    <li><strong>Optical Asymmetric Multi-Gigabit Vehicle Backbones:</strong> EMI-immune fiber backbone with deliberately unequal bandwidth allocation matching real sensor-to-compute traffic flow.</li><li><strong>Traffic-Matched Asymmetry:</strong> Bandwidth allocated unevenly to match the dominant sensor-to-compute data direction rather than wasting symmetric provisioning.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$BW_{\text{up}} \gg BW_{\text{down}}, \quad \frac{BW_{\text{up}}}{BW_{\text{down}}} \approx \frac{\text{sensor data rate}}{\text{control message rate}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>In-Vehicle Networking Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive networking is reserved for engineers whose bus architecture, transceiver design, or EME-suppression innovation has been adopted across multiple vehicle platforms with demonstrated field-reliability and performance benefit.</p>
                <p>Candidates are evaluated on whether their networking contribution continued to deliver value as vehicle architectures evolved toward higher bandwidth and centralized compute, not just whether it met the requirements current at the time of its original introduction.</p>
                <ul>
                    <li><strong>In-Vehicle Networking Distinguished Fellow Honors:</strong> Capstone recognition for networking contributions with sustained, cross-platform value as vehicle architectures evolved.</li><li><strong>Architectural-Evolution Durability:</strong> Judged on continued relevance as vehicle architectures shifted toward higher bandwidth and centralized compute, not just original-era performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \text{Platforms Adopted}_p \cdot \text{Years Sustained}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive In-Vehicle Networking and Connectivity Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in in-vehicle networking and connectivity.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>SerDes Lane Count</span><span class="ctrl-val" id="autonetworking_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autonetworking_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autonetworking_l7_c1_val').innerText = this.value + ' %'; updateLab_autonetworking_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autonetworking_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autonetworking_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autonetworking_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autonetworking_7();">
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
                <div class="ro-label">Zonal Backbone Bandwidth (Gbps)</div>
                <div class="ro-val" id="autonetworking_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autonetworking_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autonetworking_l7_q1">
            <div class="quiz-q-text">Why is automotive 10G/25G Ethernet qualification harder than equivalent data-center 10G/25G deployments?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l7_q1', 0)">A) It must hold signal integrity over automotive-grade cabling and connectors rather than the shielded, short-reach cabling typical of data centers</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l7_q1', 1)">B) Automotive 10G/25G Ethernet uses identical cabling and connectors to data-center deployments, making qualification equally easy</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l7_q1', 2)">C) Data-center 10G/25G links never require any signal integrity qualification</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l7_q1', 3)">D) 10G/25G speeds are never actually used in automotive central compute architectures</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autonetworking_l7_q2">
            <div class="quiz-q-text">Why do optical vehicle backbone designs deliberately allocate asymmetric bandwidth rather than provisioning equal bandwidth in both directions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l7_q2', 0)">A) Asymmetric allocation matches the real traffic pattern where large sensor data flows predominantly toward central compute while only lightweight control messages flow back</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l7_q2', 1)">B) Symmetric bandwidth allocation always provides better performance than any asymmetric design</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l7_q2', 2)">C) Optical backbones cannot support asymmetric bandwidth allocation under any configuration</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l7_q2', 3)">D) Control messages require more bandwidth than sensor data in every automotive architecture</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autonetworking_l7_q3">
            <div class="quiz-q-text">What distinguishes In-Vehicle Networking Distinguished Fellow Honors from recognition at a contribution's initial introduction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autonetworking_l7_q3', 0)">A) Candidates are judged on whether their contribution continued delivering value as vehicle architectures evolved toward higher bandwidth and centralized compute</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l7_q3', 1)">B) Fellow honors are awarded automatically based solely on performance at the time of initial introduction</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l7_q3', 2)">C) Continued relevance as architectures evolve has no bearing on Fellow-level recognition criteria</button><button class="quiz-option" onclick="checkQuiz('autonetworking_l7_q3', 3)">D) Fellow honors require no evidence of sustained value across multiple vehicle platforms</button>
            </div>
            <div class="quiz-explanation" id="exp-autonetworking_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: In-Vehicle Networking and Connectivity Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of In-Vehicle Networking and Connectivity at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautonet917_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of In-Vehicle Networking</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-NET-910-L1-00000000-VERIFIED</div>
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
    "autonetworking_l1_q1": {
        "correct": 0,
        "exp": "Safety-critical low-latency commands and high-bandwidth streaming data have fundamentally different requirements, so network architecture assigns each to the bus technology that actually fits its need."
    },
    "autonetworking_l1_q2": {
        "correct": 0,
        "exp": "The three bus types have structurally different physical layers — differential pair versus single wire — giving each a distinct noise and fault tolerance profile that must be qualified on its own terms."
    },
    "autonetworking_l1_q3": {
        "correct": 0,
        "exp": "Because harness mass is a direct, quantifiable lever on fuel economy and EV range, reducing wire count through bus consolidation delivers a measurable vehicle-level benefit beyond cost savings alone."
    },
    "autonetworking_l2_q1": {
        "correct": 0,
        "exp": "By delivering gigabit-class throughput over a single twisted pair, automotive single-pair Ethernet directly displaces the multiple dedicated wires previously needed for high-bandwidth camera and radar links."
    },
    "autonetworking_l2_q2": {
        "correct": 0,
        "exp": "Packing more bits per symbol compresses the voltage spacing between adjacent levels, which reduces the margin available to tolerate the noise and reflections typical of automotive wiring."
    },
    "autonetworking_l2_q3": {
        "correct": 0,
        "exp": "Because ADAS perception depends on consistent, timely frame delivery to make real-time decisions, any latency variation across the vehicle's operating range directly threatens detection accuracy."
    },
    "autonetworking_l3_q1": {
        "correct": 0,
        "exp": "The fault-voltage spec covers realistic wiring mishaps the transceiver must survive without damage, while separately maintaining normal low-voltage signaling transparency during fault-free operation."
    },
    "autonetworking_l3_q2": {
        "correct": 0,
        "exp": "Surviving the discharge physically is not enough; the protection structure must also avoid triggering latch-up and avoid leaving leakage current that would compromise reliability over the vehicle's service life."
    },
    "autonetworking_l3_q3": {
        "correct": 0,
        "exp": "Because a dropped safety-critical message is a real functional failure regardless of chip survival, DPI qualification requires error-free communication throughout the entire swept RF power and frequency range."
    },
    "autonetworking_l4_q1": {
        "correct": 0,
        "exp": "A collision-avoidance message's value depends entirely on arriving early enough for the receiving vehicle's systems to process it and respond before the hazard materializes."
    },
    "autonetworking_l4_q2": {
        "correct": 0,
        "exp": "Because UWB's security model depends on accurately measuring how far away the key actually is, qualification must specifically verify that this time-of-flight measurement resists spoofing by relay or replay attacks."
    },
    "autonetworking_l4_q3": {
        "correct": 0,
        "exp": "Since BLE and in-cabin Wi-Fi share overlapping 2.4 GHz spectrum, coexistence testing confirms that real simultaneous-use scenarios, like phone-as-key during a download, do not break either connection."
    },
    "autonetworking_l5_q1": {
        "correct": 0,
        "exp": "BCD process integration specifically provides the high-voltage isolation structures needed to let fault-tolerant DMOS drivers and sensitive digital logic coexist safely on the same die."
    },
    "autonetworking_l5_q2": {
        "correct": 0,
        "exp": "Slew rate sits at the center of a direct tradeoff: too slow hurts signal integrity at high data rates, too fast increases radiated emission, so it is tuned deliberately rather than maximized."
    },
    "autonetworking_l5_q3": {
        "correct": 0,
        "exp": "Because different suppression techniques target different frequency bands and emission mechanisms, automotive EME qualification layers several together to cover the full required test spectrum."
    },
    "autonetworking_l6_q1": {
        "correct": 0,
        "exp": "Because Grade 1 and Grade 0 parts tolerate different maximum ambient temperatures, the mounting location constrains which grade is usable, which must be decided before harness routing is finalized."
    },
    "autonetworking_l6_q2": {
        "correct": 0,
        "exp": "Because a choke's rejection and insertion-loss behavior vary with frequency, only a full S-parameter sweep across the relevant range can confirm its actual performance in use."
    },
    "autonetworking_l6_q3": {
        "correct": 0,
        "exp": "Because a delayed safety-critical command directly threatens vehicle safety, TTEthernet reserves fixed time slots to guarantee bounded delivery latency regardless of other network traffic."
    },
    "autonetworking_l7_q1": {
        "correct": 0,
        "exp": "Automotive cabling and connectors present a substantially harsher electrical environment than the shielded, short-reach cabling typical in data centers, making signal integrity qualification correspondingly harder."
    },
    "autonetworking_l7_q2": {
        "correct": 0,
        "exp": "Because sensor data flows overwhelmingly toward central compute while only lightweight control messages flow the other way, asymmetric bandwidth allocation avoids wasting symmetric provisioning on an unused direction."
    },
    "autonetworking_l7_q3": {
        "correct": 0,
        "exp": "The Fellow distinction specifically evaluates whether a networking innovation kept delivering value as vehicle architecture requirements evolved, not just whether it met the standards current at its original introduction."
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
        "title": "In-Vehicle Networking and Connectivity Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of In-Vehicle Networking and Connectivity at Level 1."
    },
    "2": {
        "title": "In-Vehicle Networking and Connectivity Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of In-Vehicle Networking and Connectivity at Level 2."
    },
    "3": {
        "title": "In-Vehicle Networking and Connectivity Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of In-Vehicle Networking and Connectivity at Level 3."
    },
    "4": {
        "title": "In-Vehicle Networking and Connectivity Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of In-Vehicle Networking and Connectivity at Level 4."
    },
    "5": {
        "title": "In-Vehicle Networking and Connectivity Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of In-Vehicle Networking and Connectivity at Level 5."
    },
    "6": {
        "title": "In-Vehicle Networking and Connectivity AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of In-Vehicle Networking and Connectivity at Level 6."
    },
    "7": {
        "title": "In-Vehicle Networking and Connectivity Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of In-Vehicle Networking and Connectivity at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautonet91' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-NET-910-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autonetworking_1() {

                    var c1 = parseFloat(document.getElementById('autonetworking_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autonetworking_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autonetworking_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autonetworking_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autonetworking_2() {

                    var c1 = parseFloat(document.getElementById('autonetworking_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autonetworking_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autonetworking_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autonetworking_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autonetworking_3() {

                    var c1 = parseFloat(document.getElementById('autonetworking_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autonetworking_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autonetworking_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autonetworking_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autonetworking_4() {

                    var c1 = parseFloat(document.getElementById('autonetworking_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autonetworking_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autonetworking_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autonetworking_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autonetworking_5() {

                    var c1 = parseFloat(document.getElementById('autonetworking_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autonetworking_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autonetworking_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autonetworking_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autonetworking_6() {

                    var c1 = parseFloat(document.getElementById('autonetworking_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autonetworking_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autonetworking_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autonetworking_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autonetworking_7() {

                    var c1 = parseFloat(document.getElementById('autonetworking_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autonetworking_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autonetworking_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autonetworking_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autonetworking_1();
    updateLab_autonetworking_2();
    updateLab_autonetworking_3();
    updateLab_autonetworking_4();
    updateLab_autonetworking_5();
    updateLab_autonetworking_6();
    updateLab_autonetworking_7();
    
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
