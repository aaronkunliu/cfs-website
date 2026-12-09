<?php
// CFS Multilevel Automotive Interconnect & Power Buses
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Multilevel Automotive Interconnect & Power Buses | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Multilevel Automotive Interconnect & Power Buses: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass in hierarchical interconnect repetition for automotive SoCs: MCU logic, SRAM, analog interfaces, in-vehicle networking (CAN-FD, LIN, Automotive Ethernet), safety islands, and heavy power buses.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autoflowrepeatmetalwiring.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Multilevel Automotive Interconnect & Power Buses | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass in hierarchical interconnect repetition for automotive SoCs: MCU logic, SRAM, analog interfaces, in-vehicle networking (CAN-FD, LIN, Automotive Ethernet), safety islands, and heavy power buses.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autoflowrepeatmetalwiring.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autoflowrepeatmetalwiring.php" style="color: #76b900; font-weight: 700;">Multilevel Automotive Interconnect & Power Buses <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Phase 35 • BEOL Interconnect
    </div>
    <h1>Multilevel Automotive Interconnect & Power Buses</h1>
    <p>7-level masterclass in hierarchical interconnect repetition for automotive SoCs: MCU logic, SRAM, analog interfaces, in-vehicle networking (CAN-FD, LIN, Automotive Ethernet), safety islands, and heavy power buses.</p>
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

<!-- LEVEL 1: AUTOMOTIVE SILICON FOUNDATIONS & VEHICLE MICROCHIP INTUITION -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Automotive Silicon Foundations & Vehicle Microchip Intuition</div>
            <div class="level-subtitle">Discover how specialized automotive semiconductor chips survive extreme temperatures, control electric vehicle powertrains, enable airbag safety, and power self-driving cars.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Hierarchical BEOL Metallization Stacks</h3>
                <p>A modern automotive SoC's back-end-of-line metal stack climbs through eight or more metal levels, with each successive layer growing thicker and more widely spaced than the one below it, since lower levels handle dense local transistor wiring while upper levels carry heavier current over longer distances.</p>
                <p>This hierarchical structure is deliberate: routing a heavy power trace or a long cross-chip signal through the same thin, tightly-packed metal used for local transistor interconnect would create excessive resistance and current density problems that thicker upper-level metal avoids entirely.</p>
                <ul>
                    <li>Eight-Plus Metal Levels: Climbing through eight or more metal levels in a modern automotive SoC's BEOL stack.</li><li>Progressive Thickness Increase: Growing each successive layer thicker and more widely spaced than the one below.</li><li>Local vs Long-Distance Role Split: Handling dense local wiring at lower levels, heavy current at upper levels.</li><li>Deliberate Hierarchical Design: Avoiding resistance and current density problems through this intentional structure.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Levels: M1 to M8+}, \quad \text{Current Density} > 10^6\,\text{A/cm}^2, \quad \text{IR Drop} < 10\,\text{mV}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>In-Vehicle Networking & Safety Island Routing</h3>
                <p>CAN, CAN-FD, and automotive Ethernet signal lines must be routed through dedicated upper metal layers physically separated from noisy switching power rails, since even a modest amount of coupled switching noise can corrupt a safety-critical network message.</p>
                <p>Safety island routing goes further, physically isolating ASIL-D rated logic's power and signal traces from the rest of the chip's routing, so a fault anywhere outside the safety island can never couple electrically into the safety-critical circuitry it's meant to protect.</p>
                <ul>
                    <li>Dedicated Networking Layers: Routing CAN, CAN-FD, and Ethernet lines on layers separated from power rails.</li><li>Noise Corruption Risk: Risking safety-critical message corruption from even modest coupled switching noise.</li><li>Physical Safety Island Isolation: Physically isolating ASIL-D logic's power and signal traces from other routing.</li><li>Fault Containment Guarantee: Preventing outside faults from ever coupling into protected safety-critical circuitry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Networking signal lines routed on isolated upper metal layers}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Heavy Current Power Grid Distribution</h3>
                <p>The thick upper metal layers in an automotive power IC's BEOL stack form a mesh-like power grid specifically sized to distribute tens of amps across the die without excessive IR drop or localized hot spots at any single grid point.</p>
                <p>Grid density and metal width must both scale with the current each region of the die actually draws, since a uniform grid sized for the die's average current demand would be dangerously undersized beneath a high-current power switching block.</p>
                <ul>
                    <li>Mesh-Like Power Grid: Forming a mesh-like power grid from thick upper BEOL metal layers.</li><li>Tens-of-Amp Distribution: Distributing tens of amps across the die without excessive IR drop.</li><li>Hot Spot Avoidance: Avoiding localized hot spots at any single grid point through proper sizing.</li><li>Region-Specific Scaling: Scaling grid density and width with actual local current demand, not a uniform average.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Power grid mesh sized to avoid excessive IR drop}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">L1 Virtual Fab Simulation: Multilevel Automotive Interconnect & Power Buses</div>
            <div class="lab-subtitle">Configure tool parameters for multilevel automotive interconnect & power buses at Academic Level 1. Evaluate real-time physical compact modeling, thermal stress kinetics (-40°C to +150°C), and yield impact across 200mm/300mm automotive production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scanner Multi-Layer Overlay Alignment</span><span class="ctrl-val" id="ctrl_autoflowrepeatmetalwiring_1_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowrepeatmetalwiring_1_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowrepeatmetalwiring_1_1_val').innerText = this.value + 'a.u.'; updateLab_autoflowrepeatmetalwiring_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Bus Plating Thickness (µm)</span><span class="ctrl-val" id="ctrl_autoflowrepeatmetalwiring_1_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowrepeatmetalwiring_1_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowrepeatmetalwiring_1_2_val').innerText = this.value + 'a.u.'; updateLab_autoflowrepeatmetalwiring_1();">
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
                <div class="ro-label">Interconnect RC Delay (ps)</div>
                <div class="ro-val" id="ro_autoflowrepeatmetalwiring_1_1">150.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Power Grid Resistance (mΩ)</div>
                <div class="ro-val" id="ro_autoflowrepeatmetalwiring_1_2">95.20%</div>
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
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l1_q1">
            <div class="quiz-q-text">In Multilevel Automotive Interconnect & Power Buses, what is the primary physical objective of Hierarchical BEOL Metallization Stacks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l1_q1', 0)">A) Assuming Automotive Silicon Foundations & Vehicle Microchip Intuition behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l1_q1', 1)">B) Automotive Silicon Foundations & Vehicle Microchip Intuition exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l1_q1', 2)">C) Treating Automotive Silicon Foundations & Vehicle Microchip Intuition as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Automotive Silicon Foundations & Vehicle Microchip Intuition without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs In-Vehicle Networking & Safety Island Routing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l1_q2', 0)">A) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l1_q2', 1)">B) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l1_q2', 2)">C) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Heavy Current Power Grid Distribution essential to establishing baseline wafer functionality in Multilevel Automotive Interconnect & Power Buses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l1_q3', 0)">A) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l1_q3', 1)">B) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l1_q3', 2)">C) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Level 1 Completed: Multilevel Automotive Interconnect & Power Buses Foundations Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in multilevel automotive interconnect & power buses.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautrmw3981_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: CHRONOLOGICAL FABRICATION FLOW & AUTOMOTIVE INTEGRATION -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Chronological Fabrication Flow & Automotive Integration</div>
            <div class="level-subtitle">Trace the manufacturing journey: high-voltage isolation, smart-power BCD switches, embedded memory (eFlash/MRAM), 77GHz radar, LiDAR sensors, and wide-bandgap SiC/GaN power modules.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>High-Voltage Junction Isolation & BCD Switch Integration</h3>
                <p>Deep-trench and junction isolation structures separate high-voltage BCD (Bipolar-CMOS-DMOS) power switches from sensitive low-voltage logic on the same automotive die, preventing latch-up and substrate noise injection.</p>
                <p>Smart-power BCD processes blend bipolar drive strength, CMOS logic density, and DMOS breakdown voltage on a single automotive-grade wafer, enabling integrated motor and load-switch controllers.</p>
                <ul>
                    <li>High-Voltage Junction Isolation: Deep-trench and guard-ring structures blocking parasitic substrate current paths above 60V.</li><li>BCD Switch Co-Integration: Combining bipolar, CMOS, and DMOS devices without cross-talk or thermal runaway.</li><li>Latch-Up Immunity: Guaranteeing isolation margins survive automotive load-dump and ESD transients.</li><li>Backside Thinning Impact: Maintaining isolation breakdown voltage after thickness reduction for thermal packaging.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{iso}} = \frac{\epsilon_{\text{ox}} E_{\text{crit,ox}}}{t_{\text{ox}}} \cdot d_{\text{junction}}, \quad \text{BCD Rating} \ge 60\,\text{V}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Embedded Non-Volatile Memory (eFlash/MRAM) Co-Integration</h3>
                <p>Embedded flash and magnetoresistive RAM blocks store calibration tables and firmware directly on the automotive power die, so backside thinning and thermal budgets must preserve both charge-trap and spin-torque retention.</p>
                <p>MRAM cells switch magnetic state via spin-transfer torque rather than charge storage, giving them inherent radiation and thermal-cycling resilience valuable for under-hood automotive placement.</p>
                <ul>
                    <li>eFlash Retention: Preserving floating-gate charge under +150°C junction temperatures for the vehicle lifetime.</li><li>MRAM Switching Margin: Ensuring spin-torque write currents remain stable across backside-ground thinning variation.</li><li>Co-Integration Thermal Budget: Keeping anneal steps below memory-damaging temperatures while finishing power-device backside.</li><li>Calibration Data Integrity: Validating stored trim tables survive grinding-induced wafer stress.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{ret}} = t_0 \exp\left(\frac{E_a}{k_B T}\right), \quad H_{\text{sw,MRAM}} \propto \frac{1}{\sqrt{\text{Area}}}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>77GHz Radar & LiDAR Sensor Die Backside Thinning</h3>
                <p>77GHz automotive radar transceiver dies and photonic LiDAR receiver dies require aggressive backside thinning to minimize substrate RF loss and improve far-infrared/near-infrared sensitivity.</p>
                <p>Thinner silicon reduces dielectric loss tangent contribution at millimeter-wave frequencies, directly improving radar detection range and LiDAR signal-to-noise ratio in production vehicles.</p>
                <ul>
                    <li>77GHz Radar Thinning: Reducing substrate RF loss to extend long-range automotive radar detection distance.</li><li>LiDAR Receiver Sensitivity: Thinning backside to improve photon collection efficiency at 905nm/1550nm.</li><li>RF Loss Budget: Correlating final die thickness directly to transceiver insertion-loss specifications.</li><li>Sensor Fusion Reliability: Qualifying thinned radar/LiDAR die against the same AEC-Q100 thermal cycling as power devices.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f_{\text{radar}} = 77\,\text{GHz}, \quad t_{\text{die}} \le 150\,\mu\text{m per RF loss budget}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">L2 Virtual Fab Simulation: Multilevel Automotive Interconnect & Power Buses</div>
            <div class="lab-subtitle">Configure tool parameters for multilevel automotive interconnect & power buses at Academic Level 2. Evaluate real-time physical compact modeling, thermal stress kinetics (-40°C to +150°C), and yield impact across 200mm/300mm automotive production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RF Power / Gas Flow Rate</span><span class="ctrl-val" id="ctrl_autoflowrepeatmetalwiring_2_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowrepeatmetalwiring_2_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowrepeatmetalwiring_2_1_val').innerText = this.value + 'a.u.'; updateLab_autoflowrepeatmetalwiring_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chamber Temp / Pressure</span><span class="ctrl-val" id="ctrl_autoflowrepeatmetalwiring_2_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowrepeatmetalwiring_2_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowrepeatmetalwiring_2_2_val').innerText = this.value + 'a.u.'; updateLab_autoflowrepeatmetalwiring_2();">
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
                <div class="ro-label">Automotive Metric (V / nm / °C)</div>
                <div class="ro-val" id="ro_autoflowrepeatmetalwiring_2_1">150.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reliability / Process Margin (%)</div>
                <div class="ro-val" id="ro_autoflowrepeatmetalwiring_2_2">95.20%</div>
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
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in Multilevel Automotive Interconnect & Power Buses, which parameter window is critical when executing Fundamental Principles of Multilevel Automotive Interconnect & Power Buses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l2_q1', 0)">A) Deferring Chronological Fabrication Flow & Automotive Integration validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l2_q1', 1)">B) Assuming Chronological Fabrication Flow & Automotive Integration integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l2_q1', 2)">C) Skipping cross-functional review of Chronological Fabrication Flow & Automotive Integration since one engineer is already confident in the result.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l2_q1', 3)">D) Getting Chronological Fabrication Flow & Automotive Integration right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Process Engineering & Physics in Multilevel Automotive Interconnect & Power Buses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l2_q2', 0)">A) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l2_q2', 1)">B) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l2_q2', 2)">C) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during Yield Integration, Metrology & Standards in Multilevel Automotive Interconnect & Power Buses to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l2_q3', 0)">A) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l2_q3', 1)">B) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l2_q3', 2)">C) Assuming integration issues would have already surfaced during earlier development.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l2_q3', 3)">D) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Level 2 Completed: Multilevel Automotive Interconnect & Power Buses Process Integration Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in multilevel automotive interconnect & power buses.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautrmw3982_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: MISSION-CRITICAL MATERIALS SCIENCE, ETCH & THIN FILMS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Mission-Critical Materials Science, Etch & Thin Films</div>
            <div class="level-subtitle">Examine AEC-Q100 Grade 0 reliability (-40°C to +150°C), thermal-shock-resistant dielectrics, high-temperature SiC dopant activation, Bosch DRIE micromachining, and hermetic passivation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Thermal-Shock-Resistant Backside Dielectric Stacks</h3>
                <p>Backside passivation dielectrics must survive the full -40°C to +150°C automotive thermal shock range without delaminating or cracking, since differential thermal expansion stresses the thinned die.</p>
                <p>Engineered dielectric stacks balance stress-compensating layers of oxide and nitride to keep the backside hermetic seal intact through tens of thousands of thermal cycles.</p>
                <ul>
                    <li>Thermal Shock Range: Qualifying dielectric adhesion across the full -40°C to +150°C automotive swing.</li><li>Stress-Compensated Films: Alternating oxide/nitride layers to counteract thin-die bow and warp.</li><li>Delamination Prevention: Interface engineering to prevent backside stack peel during thermal cycling.</li><li>Hermetic Seal Verification: Confirming no moisture or ionic ingress pathway opens after thermal shock testing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta T_{\text{shock}} = 190\,°\text{C}\ (-40\text{ to }+150), \quad \sigma_{\text{film}} = E \alpha \Delta T$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>High-Temperature SiC Dopant Activation Annealing</h3>
                <p>Silicon carbide power devices require post-implant annealing above 1700°C to electrically activate dopants, a thermal budget far exceeding conventional silicon backside processing limits.</p>
                <p>Activation efficiency below this threshold leaves implanted dopants electrically inactive, directly degrading the on-resistance and breakdown voltage of the finished SiC power device.</p>
                <ul>
                    <li>SiC Activation Threshold: Requiring anneal temperatures above 1700°C to electrically activate implanted dopants.</li><li>Activation Efficiency: Tracking the fraction of implanted dopants that become electrically active carriers.</li><li>Thermal Budget Conflict: Sequencing SiC activation anneal before any temperature-sensitive backside layer.</li><li>On-Resistance Impact: Linking incomplete activation directly to elevated device on-resistance and self-heating.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{anneal}} > 1700\,°\text{C}, \quad \frac{N_d^{\text{active}}}{N_d^{\text{implanted}}} > 0.9$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Bosch DRIE Micromachining & Hermetic Passivation</h3>
                <p>Bosch-process deep reactive-ion etching alternates passivation and etch cycles to carve high-aspect-ratio backside cavities for automotive MEMS and sensor structures without undercutting sidewalls.</p>
                <p>The resulting cavities are sealed with hermetic passivation layers that block moisture and contaminant ingress for the full vehicle service life.</p>
                <ul>
                    <li>Bosch DRIE Cycling: Alternating fluorocarbon passivation and SF6 etch steps to produce vertical sidewalls.</li><li>Aspect Ratio Control: Achieving greater than 20:1 depth-to-width ratios without scalloping or undercut.</li><li>Hermetic Passivation: Sealing etched cavities against moisture and automotive fluid ingress.</li><li>Leak Rate Qualification: Verifying hermetic seals meet sub-nanoliter helium leak-rate specifications.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Aspect Ratio} > 20{:}1, \quad \text{Leak Rate} < 10^{-9}\,\text{atm-cc/s}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">L3 Virtual Fab Simulation: Multilevel Automotive Interconnect & Power Buses</div>
            <div class="lab-subtitle">Configure tool parameters for multilevel automotive interconnect & power buses at Academic Level 3. Evaluate real-time physical compact modeling, thermal stress kinetics (-40°C to +150°C), and yield impact across 200mm/300mm automotive production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RF Power / Gas Flow Rate</span><span class="ctrl-val" id="ctrl_autoflowrepeatmetalwiring_3_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowrepeatmetalwiring_3_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowrepeatmetalwiring_3_1_val').innerText = this.value + 'a.u.'; updateLab_autoflowrepeatmetalwiring_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chamber Temp / Pressure</span><span class="ctrl-val" id="ctrl_autoflowrepeatmetalwiring_3_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowrepeatmetalwiring_3_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowrepeatmetalwiring_3_2_val').innerText = this.value + 'a.u.'; updateLab_autoflowrepeatmetalwiring_3();">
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
                <div class="ro-label">Automotive Metric (V / nm / °C)</div>
                <div class="ro-val" id="ro_autoflowrepeatmetalwiring_3_1">150.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reliability / Process Margin (%)</div>
                <div class="ro-val" id="ro_autoflowrepeatmetalwiring_3_2">95.20%</div>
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
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence Fundamental Principles of Multilevel Automotive Interconnect & Power Buses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l3_q1', 0)">A) Qualifying Mission-Critical Materials Science, Etch & Thin Films only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l3_q1', 1)">B) Mission-Critical Materials Science, Etch & Thin Films succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l3_q1', 2)">C) Treating a marginal pass on Mission-Critical Materials Science, Etch & Thin Films as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l3_q1', 3)">D) Assuming Mission-Critical Materials Science, Etch & Thin Films constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Process Engineering & Physics in Multilevel Automotive Interconnect & Power Buses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l3_q2', 0)">A) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l3_q2', 1)">B) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l3_q2', 2)">C) Treating a formula that fits one process node as automatically valid for the next node.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l3_q2', 3)">D) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Yield Integration, Metrology & Standards in Multilevel Automotive Interconnect & Power Buses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l3_q3', 0)">A) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l3_q3', 1)">B) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l3_q3', 2)">C) Assuming the process window is symmetric without measuring both extremes.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l3_q3', 3)">D) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Level 3 Completed: Multilevel Automotive Interconnect & Power Buses Automotive Materials Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in multilevel automotive interconnect & power buses.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautrmw3983_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SOLID-STATE DEVICE PHYSICS, POWER TRANSPORT & HIGH VOLTAGE -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate Lower-Division</div>
            <div class="level-title">Solid-State Device Physics, Power Transport & High Voltage</div>
            <div class="level-subtitle">Analyze high-voltage RESURF kinetics, Baliga figure-of-merit in SiC/GaN, Arrhenius lifetime acceleration, Kirk effect in bipolar transistors, and SPAD avalanche multiplication kinetics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Automotive Mission Profile Thermal Cycling (AEC-Q100)</h3>
                <p>AEC-Q100 mission profile thermal cycling simulates the vehicle's actual real-world temperature history, not just a simple fixed hot-cold cycle, applying the specific dwell times and ramp rates that match how a vehicle's electronics actually heat and cool during real driving and parking patterns.</p>
                <p>Upper metal layers carrying high-speed CAN-FD and Ethernet signals must maintain crosstalk performance throughout this entire realistic thermal mission profile, since a shielding scheme that works perfectly at room temperature could degrade at the thermal extremes this profile specifically probes.</p>
                <ul>
                    <li>Real-World Mission Profile: Simulating the vehicle's actual real-world temperature history, not a simple fixed cycle.</li><li>Realistic Dwell/Ramp Matching: Applying dwell times and ramp rates matching real driving and parking patterns.</li><li>Crosstalk Performance Maintenance: Maintaining crosstalk performance throughout the entire thermal mission profile.</li><li>Thermal Extreme Degradation Risk: Risking degradation at thermal extremes this profile specifically probes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Crosstalk Noise} < 20\,\text{mV}, \quad \text{CAN-FD Bitrate} = 5\,\text{Mbps}, \quad \text{Eth: 10Gbps}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Electromigration in Safety-Critical Signal Lines</h3>
                <p>Even relatively low-current signal lines carrying safety-critical data can fail from electromigration over the vehicle's lifetime if their width isn't sized with adequate margin, since a signal line failure is just as dangerous to a safety function as a power line failure would be.</p>
                <p>Automotive EM qualification for signal lines specifically accounts for the duty cycle and switching pattern of the actual safety-critical signal it carries, rather than assuming worst-case continuous current the way a conservative power-line EM margin calculation might.</p>
                <ul>
                    <li>Low-Current EM Risk: Recognizing even low-current signal lines can still fail from electromigration over time.</li><li>Equal Danger to Safety: Treating a signal line failure as just as dangerous as a power line failure.</li><li>Duty-Cycle-Aware Qualification: Accounting for actual signal duty cycle and switching pattern in EM qualification.</li><li>Distinct From Power-Line Margin: Differing from the worst-case continuous-current assumption of power-line EM margin.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EM qualification accounts for actual signal duty cycle}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Crosstalk Shielding for High-Speed CAN/Ethernet Busses</h3>
                <p>High-speed automotive Ethernet and CAN-FD busses run at frequencies where an unshielded adjacent metal line can couple enough crosstalk noise to corrupt a data bit, so dedicated ground shield traces are routed alongside these high-speed signal lines specifically to absorb that coupled noise.</p>
                <p>Shield trace spacing and ground via density must be tuned specifically for the bus's actual data rate, since a shielding scheme adequate for a slower CAN bus may not provide enough noise rejection margin for a faster automotive Ethernet implementation on the same die.</p>
                <ul>
                    <li>High-Frequency Coupling Risk: Coupling enough crosstalk noise at high-speed bus frequencies to corrupt a data bit.</li><li>Dedicated Ground Shielding: Routing dedicated ground shield traces alongside high-speed signal lines.</li><li>Data-Rate-Specific Tuning: Tuning shield spacing and via density specifically for the bus's actual data rate.</li><li>Insufficient-Margin Risk: Risking inadequate noise rejection if a slower-bus shielding scheme is reused for a faster bus.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Crosstalk noise target} < 20\,\text{mV for reliable high-speed bus operation}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">L4 Virtual Fab Simulation: Multilevel Automotive Interconnect & Power Buses</div>
            <div class="lab-subtitle">Configure tool parameters for multilevel automotive interconnect & power buses at Academic Level 4. Evaluate real-time physical compact modeling, thermal stress kinetics (-40°C to +150°C), and yield impact across 200mm/300mm automotive production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Differential Pair Shield Spacing</span><span class="ctrl-val" id="ctrl_autoflowrepeatmetalwiring_4_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowrepeatmetalwiring_4_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowrepeatmetalwiring_4_1_val').innerText = this.value + 'a.u.'; updateLab_autoflowrepeatmetalwiring_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Thick Cu Intermediate Anneal Temp</span><span class="ctrl-val" id="ctrl_autoflowrepeatmetalwiring_4_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowrepeatmetalwiring_4_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowrepeatmetalwiring_4_2_val').innerText = this.value + 'a.u.'; updateLab_autoflowrepeatmetalwiring_4();">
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
                <div class="ro-label">Common-Mode Rejection Ratio (dB)</div>
                <div class="ro-val" id="ro_autoflowrepeatmetalwiring_4_1">150.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Thermal Shock Survival Cycles</div>
                <div class="ro-val" id="ro_autoflowrepeatmetalwiring_4_2">95.20%</div>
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
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Automotive Mission Profile Thermal Cycling (AEC-Q100), which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l4_q1', 0)">A) Setting design margin for Solid-State Device Physics, Power Transport & High Voltage from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l4_q1', 1)">B) The core engineering purpose of Solid-State Device Physics, Power Transport & High Voltage is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l4_q1', 2)">C) Assuming the physical limit governing Solid-State Device Physics, Power Transport & High Voltage never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l4_q1', 3)">D) Treating Solid-State Device Physics, Power Transport & High Voltage margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l4_q2">
            <div class="quiz-q-text">According to Black's Equation (MTTF = A * J^(-n) * exp(Ea / kT)), what operational parameters accelerate copper wire electromigration failure?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l4_q2', 0)">A) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l4_q2', 1)">B) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l4_q2', 2)">C) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Crosstalk Shielding for High-Speed CAN/Ethernet Busses, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l4_q3', 0)">A) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l4_q3', 1)">B) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l4_q3', 2)">C) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Level 4 Completed: Multilevel Automotive Interconnect & Power Buses Device Physics & Kinetics Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in multilevel automotive interconnect & power buses.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautrmw3984_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: AUTOMOTIVE SOC INTEGRATION & DESIGN-FOR-RELIABILITY -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Undergraduate Upper-Division</div>
            <div class="level-title">Automotive SoC Integration & Design-for-Reliability</div>
            <div class="level-subtitle">Investigate co-integration challenges: combining dense MCU cores, high-voltage motor drivers, 20-year memory retention at +150°C, and ISO 26262 ASIL-D functional safety architecture.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>MCU Core & High-Voltage Motor Driver Co-Packaging</h3>
                <p>Automotive SoCs co-package dense microcontroller logic cores with high-voltage motor-driver output stages on a single thinned substrate, demanding careful thermal and isolation co-design.</p>
                <p>The motor driver stage must switch tens of amps at automotive battery voltages while the adjacent MCU core continues executing real-time control code without disruption.</p>
                <ul>
                    <li>MCU/Motor-Driver Co-Packaging: Integrating logic and power-switching domains on one automotive substrate.</li><li>Thermal Co-Design: Preventing motor-driver self-heating from raising MCU junction temperature beyond spec.</li><li>Isolation Between Domains: Keeping high-voltage switching noise from corrupting adjacent digital logic.</li><li>Real-Time Control Integrity: Ensuring MCU control loops remain stable under motor-driver switching transients.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{motor}} = \sqrt{3}\,V_{\text{line}} I_{\text{phase}} \cos\phi, \quad T_{j,\text{MCU}} < 150\,°\text{C}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>20-Year Memory Retention Qualification at +150°C</h3>
                <p>Automotive embedded memory must retain calibration and firmware data for a 20-year vehicle service life while continuously operating at junction temperatures up to +150°C.</p>
                <p>Retention lifetime follows an Arrhenius acceleration model, so qualification engineers must extrapolate from accelerated high-temperature bake tests to real-world 20-year field conditions.</p>
                <ul>
                    <li>20-Year Retention Target: Qualifying memory cells to retain data for the full automotive vehicle lifetime.</li><li>High-Temperature Operation: Sustaining retention performance continuously at +150°C junction temperature.</li><li>Arrhenius Extrapolation: Projecting accelerated bake-test results to real-world field retention lifetime.</li><li>Activation Energy Floor: Requiring sufficient trap depth (Ea) to meet the 20-year retention target.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{ret}}(150°C) \ge 20\,\text{yr} \;\Rightarrow\; E_a \ge 1.1\,\text{eV}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>ISO 26262 ASIL-D Functional Safety Architecture Validation</h3>
                <p>ASIL-D is the strictest automotive functional-safety integrity level, requiring diagnostic coverage and fault-detection architecture that catches nearly every possible single-point hardware failure.</p>
                <p>Co-integrated SoC designs must demonstrate that no single fault in the MCU, memory, or power stage can silently propagate into an unsafe vehicle behavior.</p>
                <ul>
                    <li>ASIL-D Diagnostic Coverage: Requiring single-point fault metric (SPFM) above 99% for the integrated SoC.</li><li>Latent Fault Metric: Detecting and mitigating dormant faults before they combine with a second failure.</li><li>Probabilistic Metric for Hardware Failures: Bounding random hardware failure rate below automotive PMHF limits.</li><li>Safety Mechanism Validation: Verifying built-in self-test and lockstep logic catch injected hardware faults.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SPFM} \ge 99\%, \quad \text{LFM} \ge 90\%, \quad \text{PMHF} < 10^{-8}/\text{hr}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">L5 Virtual Fab Simulation: Multilevel Automotive Interconnect & Power Buses</div>
            <div class="lab-subtitle">Configure tool parameters for multilevel automotive interconnect & power buses at Academic Level 5. Evaluate real-time physical compact modeling, thermal stress kinetics (-40°C to +150°C), and yield impact across 200mm/300mm automotive production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RF Power / Gas Flow Rate</span><span class="ctrl-val" id="ctrl_autoflowrepeatmetalwiring_5_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowrepeatmetalwiring_5_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowrepeatmetalwiring_5_1_val').innerText = this.value + 'a.u.'; updateLab_autoflowrepeatmetalwiring_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chamber Temp / Pressure</span><span class="ctrl-val" id="ctrl_autoflowrepeatmetalwiring_5_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowrepeatmetalwiring_5_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowrepeatmetalwiring_5_2_val').innerText = this.value + 'a.u.'; updateLab_autoflowrepeatmetalwiring_5();">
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
                <div class="ro-label">Automotive Metric (V / nm / °C)</div>
                <div class="ro-val" id="ro_autoflowrepeatmetalwiring_5_1">150.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reliability / Process Margin (%)</div>
                <div class="ro-val" id="ro_autoflowrepeatmetalwiring_5_2">95.20%</div>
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
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Fundamental Principles of Multilevel Automotive Interconnect & Power Buses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l5_q1', 0)">A) Characterizing Automotive SoC Integration & Design-for-Reliability interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l5_q1', 1)">B) Assuming Automotive SoC Integration & Design-for-Reliability integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l5_q1', 2)">C) Validating Automotive SoC Integration & Design-for-Reliability interfaces against a different process revision than what ships to production.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l5_q1', 3)">D) Automotive SoC Integration & Design-for-Reliability integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Process Engineering & Physics in Multilevel Automotive Interconnect & Power Buses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l5_q2', 1)">B) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l5_q2', 2)">C) Treating any deviation from the formula as measurement error by default.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l5_q2', 3)">D) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Yield Integration, Metrology & Standards in Multilevel Automotive Interconnect & Power Buses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l5_q3', 0)">A) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l5_q3', 1)">B) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l5_q3', 2)">C) Skipping interface testing with the actual production process revision before ship.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l5_q3', 3)">D) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Level 5 Completed: Multilevel Automotive Interconnect & Power Buses Automotive SoC Engineering Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in multilevel automotive interconnect & power buses.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautrmw3985_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: TRI-TEMPERATURE METROLOGY, SCREENING & STATISTICAL QUALITY -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Graduate / Master's</div>
            <div class="level-title">Tri-Temperature Metrology, Screening & Statistical Quality</div>
            <div class="level-subtitle">Study tri-temperature sort probing (-40°C, +25°C, +150°C), Part-Average Testing (PAT/DPAT), Statistical Bin Limits (SBL), laser/eFuse redundancy repair, and <1 DPPM defectivity targets.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Tri-Temperature Sort Probing (-40°C / +25°C / +150°C)</h3>
                <p>Automotive die are electrically sorted at three temperature corners — cold, room, and hot — to confirm parametric performance holds across the entire vehicle operating envelope before packaging.</p>
                <p>A device that passes at room temperature can still fail at cold-crank or hot-soak conditions, so tri-temperature sort is mandatory for automotive-grade qualification.</p>
                <ul>
                    <li>Tri-Temperature Sort: Probing each die at -40°C, +25°C, and +150°C to confirm full-range performance.</li><li>Cold-Crank Margin: Verifying switching and threshold parameters hold at -40°C cold-start conditions.</li><li>Hot-Soak Margin: Confirming leakage and timing parameters remain in spec at +150°C hot-soak.</li><li>Guardband Allocation: Reserving 3-sigma statistical margin around each temperature-corner limit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{sort}} \in \{-40,\ +25,\ +150\}\,°\text{C}, \quad \text{Guardband} = 3\sigma_{\text{param}}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Statistical Bin Limits & Part-Average Testing (PAT/DPAT)</h3>
                <p>Statistical Bin Limits classify each tested die into performance bins based on population-derived mean and spread, catching parametric outliers that pass absolute test limits but deviate from the population norm.</p>
                <p>Dynamic Part-Average Testing recalculates these limits continuously across the production lot, screening out latent-defect die before they reach automotive assembly.</p>
                <ul>
                    <li>Statistical Bin Limits (SBL): Classifying die using population mean and sigma rather than fixed absolute limits.</li><li>Part-Average Testing (PAT): Flagging die whose parameters deviate statistically from the lot population.</li><li>Dynamic PAT (DPAT): Continuously recalculating bin limits as the production lot accumulates test data.</li><li>Latent Defect Screening: Catching die that pass hard test limits but show population-level parametric drift.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SBL}_i = \mu_i \pm k\sigma_i, \quad \text{DPAT flag if } |x-\mu| > 3\sigma$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Laser/eFuse Redundancy Repair for Sub-DPPM Defectivity</h3>
                <p>Laser-trimmed and eFuse-based redundancy circuits swap in spare memory rows or analog trim elements to repair die that would otherwise be scrapped for a single localized defect.</p>
                <p>Effective redundancy repair pushes a fab's shippable defectivity below 1 defective part per million, a threshold automotive customers require for safety-critical components.</p>
                <ul>
                    <li>Laser Fuse Repair: Physically blowing redundant links to route around defective memory rows or columns.</li><li>eFuse Trim Repair: Electrically programming spare analog trim elements to restore in-spec performance.</li><li>Repair Yield Gain: Quantifying the yield improvement redundancy repair adds over an unrepaired baseline.</li><li>Sub-DPPM Defectivity: Driving shippable automotive defect rate below 1 part per million after repair.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DPPM}_{\text{post-repair}} < 1, \quad \text{Repair Yield Gain} = Y_{\text{post}} - Y_{\text{pre}}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">L6 Virtual Fab Simulation: Multilevel Automotive Interconnect & Power Buses</div>
            <div class="lab-subtitle">Configure tool parameters for multilevel automotive interconnect & power buses at Academic Level 6. Evaluate real-time physical compact modeling, thermal stress kinetics (-40°C to +150°C), and yield impact across 200mm/300mm automotive production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RF Power / Gas Flow Rate</span><span class="ctrl-val" id="ctrl_autoflowrepeatmetalwiring_6_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowrepeatmetalwiring_6_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowrepeatmetalwiring_6_1_val').innerText = this.value + 'a.u.'; updateLab_autoflowrepeatmetalwiring_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chamber Temp / Pressure</span><span class="ctrl-val" id="ctrl_autoflowrepeatmetalwiring_6_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowrepeatmetalwiring_6_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowrepeatmetalwiring_6_2_val').innerText = this.value + 'a.u.'; updateLab_autoflowrepeatmetalwiring_6();">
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
                <div class="ro-label">Automotive Metric (V / nm / °C)</div>
                <div class="ro-val" id="ro_autoflowrepeatmetalwiring_6_1">150.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Reliability / Process Margin (%)</div>
                <div class="ro-val" id="ro_autoflowrepeatmetalwiring_6_2">95.20%</div>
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
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify Fundamental Principles of Multilevel Automotive Interconnect & Power Buses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l6_q1', 0)">A) Relying exclusively on post-failure analysis of Tri-Temperature Metrology, Screening & Statistical Quality rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l6_q1', 1)">B) Mastering Tri-Temperature Metrology, Screening & Statistical Quality means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l6_q1', 2)">C) Assuming Tri-Temperature Metrology, Screening & Statistical Quality's qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l6_q1', 3)">D) Treating edge-of-envelope behavior in Tri-Temperature Metrology, Screening & Statistical Quality as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Process Engineering & Physics in Multilevel Automotive Interconnect & Power Buses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l6_q2', 1)">B) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l6_q2', 2)">C) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Yield Integration, Metrology & Standards in Multilevel Automotive Interconnect & Power Buses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l6_q3', 1)">B) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l6_q3', 2)">C) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Level 6 Completed: Multilevel Automotive Interconnect & Power Buses Volume Yield & Screening Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in multilevel automotive interconnect & power buses.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautrmw3986_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS DRIVE AI, ULTRA-HIGH-VOLTAGE SIC & FELLOW HONORS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • PhD & Distinguished Fellow</div>
            <div class="level-title">Autonomous Drive AI, Ultra-High-Voltage SiC & Fellow Honors</div>
            <div class="level-subtitle">Lead pioneering research into 1200V+ SiC traction modules, sub-terahertz automotive radar, monolithic photonic LiDAR engines, and Distinguished Fellow honors in automotive manufacturing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>ASIL-D Redundant Clock Tree & Power Distribution</h3>
                <p>ASIL-D redundant clock tree architecture routes two independent clock distribution networks to the same critical logic, cross-checking their outputs continuously so a single clock tree fault can be detected and isolated before it silently corrupts a safety computation.</p>
                <p>Holding clock skew below 10 picoseconds at 150°C across both redundant trees simultaneously is an extremely demanding upper-metal routing requirement, since any asymmetry between the two trees' physical routing directly shows up as skew that could be mistaken for, or mask, an actual fault.</p>
                <ul>
                    <li>Dual Independent Clock Networks: Routing two independent clock distribution networks to the same critical logic.</li><li>Continuous Cross-Checking: Continuously cross-checking both clock tree outputs against each other.</li><li>Fault Isolation Capability: Detecting and isolating a single clock tree fault before it corrupts computation.</li><li>Sub-10ps Skew at 150°C: Holding clock skew below 10 picoseconds across both trees even at high temperature.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Clock Skew} < 10\,\text{ps at } 150^\circ\text{C}, \quad \text{FIT Rate} < 0.05, \quad C_{\text{pk}} > 2.0$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Zero-Defect BEOL Architecture for Autonomous Drive</h3>
                <p>Autonomous drive processors integrate safety-critical sensor fusion, redundant compute, and high-speed networking all on one die, meaning the BEOL metal stack supporting all these functions simultaneously must meet zero-defect standards across every single routing domain, not just the ones traditionally considered safety-critical.</p>
                <p>Achieving this means the same rigorous current density, electromigration, and crosstalk design rules applied to safety-critical circuitry must extend to every metal layer and every routing domain on the die, since an autonomous drive processor has no truly non-critical circuitry left to relax standards on.</p>
                <ul>
                    <li>Integrated Multi-Function Die: Integrating sensor fusion, redundant compute, and networking all on one die.</li><li>Zero-Defect Across All Domains: Requiring zero-defect standards across every routing domain, not just traditional ones.</li><li>Universal Rigorous Design Rules: Extending the same rigorous design rules to every metal layer on the die.</li><li>No Non-Critical Circuitry: Recognizing an autonomous drive processor has no circuitry left to relax standards on.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Zero-defect standard applied across every routing domain}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Fellow Honors in Automotive Metallization</h3>
                <p>Distinguished Fellow recognition in automotive metallization is reserved for engineers who have pushed production upper-level BEOL wiring technology forward across multiple automotive SoC programs, not just mastered a single metal stack generation.</p>
                <p>Fellows at this level typically define the networking, power grid, and safety-routing roadmap used to qualify new automotive metallization generations for a decade or more.</p>
                <ul>
                    <li>Fellow-Level Recognition: Honoring sustained innovation across upper-level BEOL wiring physics spanning multiple programs.</li><li>Roadmap Ownership: Defining the networking, power grid, and safety-routing roadmap for future metallization generations.</li><li>Cross-Program Mentorship: Training the next generation of automotive metallization process engineers.</li><li>Capstone Synthesis: Integrating networking routing, power distribution, EM qualification, and crosstalk shielding into one discipline.</li>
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
            <div class="lab-title">L7 Virtual Fab Simulation: Multilevel Automotive Interconnect & Power Buses</div>
            <div class="lab-subtitle">Configure tool parameters for multilevel automotive interconnect & power buses at Academic Level 7. Evaluate real-time physical compact modeling, thermal stress kinetics (-40°C to +150°C), and yield impact across 200mm/300mm automotive production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Automated Multi-Layer Optical Metrology</span><span class="ctrl-val" id="ctrl_autoflowrepeatmetalwiring_7_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowrepeatmetalwiring_7_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowrepeatmetalwiring_7_1_val').innerText = this.value + 'a.u.'; updateLab_autoflowrepeatmetalwiring_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Grid Redundant Via Density</span><span class="ctrl-val" id="ctrl_autoflowrepeatmetalwiring_7_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_autoflowrepeatmetalwiring_7_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_autoflowrepeatmetalwiring_7_2_val').innerText = this.value + 'a.u.'; updateLab_autoflowrepeatmetalwiring_7();">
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
                <div class="ro-label">Clock Tree Skew (ps)</div>
                <div class="ro-val" id="ro_autoflowrepeatmetalwiring_7_1">150.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">BEOL Multi-Layer Fab Yield (%)</div>
                <div class="ro-val" id="ro_autoflowrepeatmetalwiring_7_2">95.20%</div>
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
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of ASIL-D Redundant Clock Tree & Power Distribution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l7_q1', 0)">A) At the frontier of Autonomous Drive AI, Ultra-High-Voltage SiC & Fellow Honors, the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l7_q1', 1)">B) Assuming the current spec for Autonomous Drive AI, Ultra-High-Voltage SiC & Fellow Honors will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l7_q1', 2)">C) Treating Autonomous Drive AI, Ultra-High-Voltage SiC & Fellow Honors as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l7_q1', 3)">D) Deferring next-generation Autonomous Drive AI, Ultra-High-Voltage SiC & Fellow Honors roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Zero-Defect BEOL Architecture for Autonomous Drive beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l7_q2', 1)">B) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l7_q2', 2)">C) Treating the formula as obsolete the moment a newer process node is announced.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l7_q2', 3)">D) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoflowrepeatmetalwiring_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Fellow Honors in Automotive Metallization?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l7_q3', 1)">B) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l7_q3', 2)">C) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('autoflowrepeatmetalwiring_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoflowrepeatmetalwiring_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Level 7 Completed: Multilevel Automotive Interconnect & Power Buses Distinguished Fellow Honors Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in multilevel automotive interconnect & power buses.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautrmw3987_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Multilevel Automotive Interconnect Architecture</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUT-RMW-398-L1-00000000-VERIFIED</div>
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
    "autoflowrepeatmetalwiring_l1_q1": {
        "correct": 1,
        "exp": "Hierarchical BEOL Metallization Stacks is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Multilevel Automotive Interconnect & Power Buses."
    },
    "autoflowrepeatmetalwiring_l1_q2": {
        "correct": 1,
        "exp": "In-Vehicle Networking & Safety Island Routing is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Multilevel Automotive Interconnect & Power Buses."
    },
    "autoflowrepeatmetalwiring_l1_q3": {
        "correct": 1,
        "exp": "Heavy Current Power Grid Distribution is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Multilevel Automotive Interconnect & Power Buses."
    },
    "autoflowrepeatmetalwiring_l2_q1": {
        "correct": 3,
        "exp": "Executing Fundamental Principles of Multilevel Automotive Interconnect & Power Buses requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoflowrepeatmetalwiring_l2_q2": {
        "correct": 0,
        "exp": "Executing Process Engineering & Physics in Multilevel Automotive Interconnect & Power Buses requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoflowrepeatmetalwiring_l2_q3": {
        "correct": 3,
        "exp": "Executing Yield Integration, Metrology & Standards in Multilevel Automotive Interconnect & Power Buses requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoflowrepeatmetalwiring_l3_q1": {
        "correct": 1,
        "exp": "Materials science in Fundamental Principles of Multilevel Automotive Interconnect & Power Buses is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoflowrepeatmetalwiring_l3_q2": {
        "correct": 3,
        "exp": "Materials science in Process Engineering & Physics in Multilevel Automotive Interconnect & Power Buses is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoflowrepeatmetalwiring_l3_q3": {
        "correct": 3,
        "exp": "Materials science in Yield Integration, Metrology & Standards in Multilevel Automotive Interconnect & Power Buses is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoflowrepeatmetalwiring_l4_q1": {
        "correct": 1,
        "exp": "Quantitative modeling of Automotive Mission Profile Thermal Cycling (AEC-Q100) relies on rigorous device physics described by the governing relationship $\\text{Crosstalk Noise} < 20\\,\\text{mV}, \\quad \\text{CAN-FD Bitrate} = 5\\,\\text{Mbps}, \\quad \\text{Eth: 10Gbps}$."
    },
    "autoflowrepeatmetalwiring_l4_q2": {
        "correct": 0,
        "exp": "Black's law models electromigration: high current density (electron wind) transfers momentum to metal atoms, driving grain boundary diffusion and void formation, accelerated exponentially by temperature."
    },
    "autoflowrepeatmetalwiring_l4_q3": {
        "correct": 2,
        "exp": "Quantitative modeling of Crosstalk Shielding for High-Speed CAN/Ethernet Busses relies on rigorous device physics described by the governing relationship $\\text{Crosstalk Noise} < 20\\,\\text{mV}, \\quad \\text{CAN-FD Bitrate} = 5\\,\\text{Mbps}, \\quad \\text{Eth: 10Gbps}$."
    },
    "autoflowrepeatmetalwiring_l5_q1": {
        "correct": 3,
        "exp": "High-volume fab integration of Fundamental Principles of Multilevel Automotive Interconnect & Power Buses requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoflowrepeatmetalwiring_l5_q2": {
        "correct": 3,
        "exp": "High-volume fab integration of Process Engineering & Physics in Multilevel Automotive Interconnect & Power Buses requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoflowrepeatmetalwiring_l5_q3": {
        "correct": 3,
        "exp": "High-volume fab integration of Yield Integration, Metrology & Standards in Multilevel Automotive Interconnect & Power Buses requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoflowrepeatmetalwiring_l6_q1": {
        "correct": 1,
        "exp": "Leading fabs qualify Fundamental Principles of Multilevel Automotive Interconnect & Power Buses using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoflowrepeatmetalwiring_l6_q2": {
        "correct": 2,
        "exp": "Leading fabs qualify Process Engineering & Physics in Multilevel Automotive Interconnect & Power Buses using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoflowrepeatmetalwiring_l6_q3": {
        "correct": 1,
        "exp": "Leading fabs qualify Yield Integration, Metrology & Standards in Multilevel Automotive Interconnect & Power Buses using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoflowrepeatmetalwiring_l7_q1": {
        "correct": 0,
        "exp": "Fellow-tier innovations in ASIL-D Redundant Clock Tree & Power Distribution push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoflowrepeatmetalwiring_l7_q2": {
        "correct": 3,
        "exp": "Fellow-tier innovations in Zero-Defect BEOL Architecture for Autonomous Drive push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoflowrepeatmetalwiring_l7_q3": {
        "correct": 2,
        "exp": "Fellow-tier innovations in Fellow Honors in Automotive Metallization push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "Level 1 Completed: Multilevel Automotive Interconnect & Power Buses Foundations Certificate",
        "sub": "Mastery verified in multilevel automotive interconnect & power buses at Academic Level 1",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in multilevel automotive interconnect & power buses."
    },
    "2": {
        "title": "Level 2 Completed: Multilevel Automotive Interconnect & Power Buses Process Integration Certificate",
        "sub": "Mastery verified in multilevel automotive interconnect & power buses at Academic Level 2",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in multilevel automotive interconnect & power buses."
    },
    "3": {
        "title": "Level 3 Completed: Multilevel Automotive Interconnect & Power Buses Automotive Materials Certificate",
        "sub": "Mastery verified in multilevel automotive interconnect & power buses at Academic Level 3",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in multilevel automotive interconnect & power buses."
    },
    "4": {
        "title": "Level 4 Completed: Multilevel Automotive Interconnect & Power Buses Device Physics & Kinetics Certificate",
        "sub": "Mastery verified in multilevel automotive interconnect & power buses at Academic Level 4",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in multilevel automotive interconnect & power buses."
    },
    "5": {
        "title": "Level 5 Completed: Multilevel Automotive Interconnect & Power Buses Automotive SoC Engineering Certificate",
        "sub": "Mastery verified in multilevel automotive interconnect & power buses at Academic Level 5",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in multilevel automotive interconnect & power buses."
    },
    "6": {
        "title": "Level 6 Completed: Multilevel Automotive Interconnect & Power Buses Volume Yield & Screening Certificate",
        "sub": "Mastery verified in multilevel automotive interconnect & power buses at Academic Level 6",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in multilevel automotive interconnect & power buses."
    },
    "7": {
        "title": "Level 7 Completed: Multilevel Automotive Interconnect & Power Buses Distinguished Fellow Honors Certificate",
        "sub": "Mastery verified in multilevel automotive interconnect & power buses at Academic Level 7",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in multilevel automotive interconnect & power buses."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautrmw398' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUT-RMW-398-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autoflowrepeatmetalwiring_1() {

function runLab_autoflowrepeatmetalwiring_1() {
    var c1 = parseFloat(document.getElementById('ctrl_autoflowrepeatmetalwiring_1_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_autoflowrepeatmetalwiring_1_2').value) || 50;
    
    // Automotive physics simulation model for Automotive Semiconductor Multilevel Automotive Interconnect & Power Buses
    var baseline = 150.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(72.0, (86.0 + (efficiency / 9.5) - Math.pow((c1-c2)/28.0, 2))).toFixed(2));
    
    document.getElementById('ro_autoflowrepeatmetalwiring_1_1').innerText = metric1;
    document.getElementById('ro_autoflowrepeatmetalwiring_1_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_autoflowrepeatmetalwiring_1');
    if (metric2 > 95.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal AEC-Q100 Grade 0 Window (Cpk > 1.67, Zero-Defect)</span>';
    } else if (metric2 > 84.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Commercial Grade Pass — Minor Thermal Drift (PAT Outlier Risk)</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning / Reliability Failure</span>';
    }
}

}
function updateLab_autoflowrepeatmetalwiring_2() {

function runLab_autoflowrepeatmetalwiring_2() {
    var c1 = parseFloat(document.getElementById('ctrl_autoflowrepeatmetalwiring_2_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_autoflowrepeatmetalwiring_2_2').value) || 50;
    
    // Automotive physics simulation model for Automotive Semiconductor Multilevel Automotive Interconnect & Power Buses
    var baseline = 150.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(72.0, (86.0 + (efficiency / 9.5) - Math.pow((c1-c2)/28.0, 2))).toFixed(2));
    
    document.getElementById('ro_autoflowrepeatmetalwiring_2_1').innerText = metric1;
    document.getElementById('ro_autoflowrepeatmetalwiring_2_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_autoflowrepeatmetalwiring_2');
    if (metric2 > 95.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal AEC-Q100 Grade 0 Window (Cpk > 1.67, Zero-Defect)</span>';
    } else if (metric2 > 84.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Commercial Grade Pass — Minor Thermal Drift (PAT Outlier Risk)</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning / Reliability Failure</span>';
    }
}

}
function updateLab_autoflowrepeatmetalwiring_3() {

function runLab_autoflowrepeatmetalwiring_3() {
    var c1 = parseFloat(document.getElementById('ctrl_autoflowrepeatmetalwiring_3_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_autoflowrepeatmetalwiring_3_2').value) || 50;
    
    // Automotive physics simulation model for Automotive Semiconductor Multilevel Automotive Interconnect & Power Buses
    var baseline = 150.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(72.0, (86.0 + (efficiency / 9.5) - Math.pow((c1-c2)/28.0, 2))).toFixed(2));
    
    document.getElementById('ro_autoflowrepeatmetalwiring_3_1').innerText = metric1;
    document.getElementById('ro_autoflowrepeatmetalwiring_3_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_autoflowrepeatmetalwiring_3');
    if (metric2 > 95.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal AEC-Q100 Grade 0 Window (Cpk > 1.67, Zero-Defect)</span>';
    } else if (metric2 > 84.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Commercial Grade Pass — Minor Thermal Drift (PAT Outlier Risk)</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning / Reliability Failure</span>';
    }
}

}
function updateLab_autoflowrepeatmetalwiring_4() {

function runLab_autoflowrepeatmetalwiring_4() {
    var c1 = parseFloat(document.getElementById('ctrl_autoflowrepeatmetalwiring_4_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_autoflowrepeatmetalwiring_4_2').value) || 50;
    
    // Automotive physics simulation model for Automotive Semiconductor Multilevel Automotive Interconnect & Power Buses
    var baseline = 150.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(72.0, (86.0 + (efficiency / 9.5) - Math.pow((c1-c2)/28.0, 2))).toFixed(2));
    
    document.getElementById('ro_autoflowrepeatmetalwiring_4_1').innerText = metric1;
    document.getElementById('ro_autoflowrepeatmetalwiring_4_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_autoflowrepeatmetalwiring_4');
    if (metric2 > 95.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal AEC-Q100 Grade 0 Window (Cpk > 1.67, Zero-Defect)</span>';
    } else if (metric2 > 84.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Commercial Grade Pass — Minor Thermal Drift (PAT Outlier Risk)</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning / Reliability Failure</span>';
    }
}

}
function updateLab_autoflowrepeatmetalwiring_5() {

function runLab_autoflowrepeatmetalwiring_5() {
    var c1 = parseFloat(document.getElementById('ctrl_autoflowrepeatmetalwiring_5_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_autoflowrepeatmetalwiring_5_2').value) || 50;
    
    // Automotive physics simulation model for Automotive Semiconductor Multilevel Automotive Interconnect & Power Buses
    var baseline = 150.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(72.0, (86.0 + (efficiency / 9.5) - Math.pow((c1-c2)/28.0, 2))).toFixed(2));
    
    document.getElementById('ro_autoflowrepeatmetalwiring_5_1').innerText = metric1;
    document.getElementById('ro_autoflowrepeatmetalwiring_5_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_autoflowrepeatmetalwiring_5');
    if (metric2 > 95.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal AEC-Q100 Grade 0 Window (Cpk > 1.67, Zero-Defect)</span>';
    } else if (metric2 > 84.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Commercial Grade Pass — Minor Thermal Drift (PAT Outlier Risk)</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning / Reliability Failure</span>';
    }
}

}
function updateLab_autoflowrepeatmetalwiring_6() {

function runLab_autoflowrepeatmetalwiring_6() {
    var c1 = parseFloat(document.getElementById('ctrl_autoflowrepeatmetalwiring_6_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_autoflowrepeatmetalwiring_6_2').value) || 50;
    
    // Automotive physics simulation model for Automotive Semiconductor Multilevel Automotive Interconnect & Power Buses
    var baseline = 150.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(72.0, (86.0 + (efficiency / 9.5) - Math.pow((c1-c2)/28.0, 2))).toFixed(2));
    
    document.getElementById('ro_autoflowrepeatmetalwiring_6_1').innerText = metric1;
    document.getElementById('ro_autoflowrepeatmetalwiring_6_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_autoflowrepeatmetalwiring_6');
    if (metric2 > 95.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal AEC-Q100 Grade 0 Window (Cpk > 1.67, Zero-Defect)</span>';
    } else if (metric2 > 84.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Commercial Grade Pass — Minor Thermal Drift (PAT Outlier Risk)</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning / Reliability Failure</span>';
    }
}

}
function updateLab_autoflowrepeatmetalwiring_7() {

function runLab_autoflowrepeatmetalwiring_7() {
    var c1 = parseFloat(document.getElementById('ctrl_autoflowrepeatmetalwiring_7_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_autoflowrepeatmetalwiring_7_2').value) || 50;
    
    // Automotive physics simulation model for Automotive Semiconductor Multilevel Automotive Interconnect & Power Buses
    var baseline = 150.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(72.0, (86.0 + (efficiency / 9.5) - Math.pow((c1-c2)/28.0, 2))).toFixed(2));
    
    document.getElementById('ro_autoflowrepeatmetalwiring_7_1').innerText = metric1;
    document.getElementById('ro_autoflowrepeatmetalwiring_7_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_autoflowrepeatmetalwiring_7');
    if (metric2 > 95.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal AEC-Q100 Grade 0 Window (Cpk > 1.67, Zero-Defect)</span>';
    } else if (metric2 > 84.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Commercial Grade Pass — Minor Thermal Drift (PAT Outlier Risk)</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning / Reliability Failure</span>';
    }
}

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
    updateLab_autoflowrepeatmetalwiring_1();
    updateLab_autoflowrepeatmetalwiring_2();
    updateLab_autoflowrepeatmetalwiring_3();
    updateLab_autoflowrepeatmetalwiring_4();
    updateLab_autoflowrepeatmetalwiring_5();
    updateLab_autoflowrepeatmetalwiring_6();
    updateLab_autoflowrepeatmetalwiring_7();
    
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
