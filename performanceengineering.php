<?php
// CFS Performance Engineering
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Performance Engineering | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Performance Engineering: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Maximizing compute throughput per watt across heterogeneous tensor cores and vector execution units: instructions per cycle (IPC), Amdahl's and Gustafson's laws, superscalar out-of-order execution, branch prediction accuracy, arithmetic intensity, and Williams' Roofline Model.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/performanceengineering.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Performance Engineering | CFS Masterclasses">
    <meta property="og:description" content="Maximizing compute throughput per watt across heterogeneous tensor cores and vector execution units: instructions per cycle (IPC), Amdahl's and Gustafson's laws, superscalar out-of-order execution, branch prediction accuracy, arithmetic intensity, and Williams' Roofline Model.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/performanceengineering.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php" style="color: #76b900; font-weight: 700;">Performance <span class="univ-badge">Active</span></a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> IPC, Memory Wall, Roofline Model & Heterogeneous Compute
    </div>
    <h1>Performance Engineering</h1>
    <p>Maximizing compute throughput per watt across heterogeneous tensor cores and vector execution units: instructions per cycle (IPC), Amdahl's and Gustafson's laws, superscalar out-of-order execution, branch prediction accuracy, arithmetic intensity, and Williams' Roofline Model.</p>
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

<!-- LEVEL 1: HOW FAST CAN A COMPUTER THINK? -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">How Fast Can a Computer Think?</div>
            <div class="level-subtitle">Discover what clock frequency means, how many instructions run per tick, and why faster isn't just about megahertz.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Clock Ticks and Gigahertz</h3>
                <p>Inside every computer processor is a tiny quartz crystal or electronic oscillator that ticks like a superfast metronome. When a computer runs at 3 Gigahertz (3 GHz), that means its clock ticks 3 billion times every single second!</p>
                <p>In the early days of computing, making a chip faster was simple: just make the clock tick faster! But around 2004, chips hit the 'Power Wall'—they became so hot that cranking up gigahertz would melt the chip.</p>
                <ul>
                    <li><strong>Clock Period:</strong> At 3 GHz, each clock cycle lasts only 333 picoseconds.</li><li><strong>The Megahertz Myth:</strong> A chip running at 2 GHz can actually be faster than a 3 GHz chip if it finishes more work on each tick!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Clock Period}: T = \frac{1}{f} \quad\implies\quad 1\text{ GHz} = 10^9\text{ cycles/second} = 1\text{ ns/cycle}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Instructions Per Cycle (IPC)</h3>
                <p>Performance isn't just about how fast the clock ticks; it's about how much work gets done on each tick! Computer scientists measure this using <strong>Instructions Per Cycle (IPC)</strong>.</p>
                <p>If a processor has an IPC of 2.0 at 3 GHz, it completes $2.0 \times 3\text{ billion} = 6\text{ billion}$ instructions every second! Modern processors are superscalar: they fetch and execute up to 8 instructions simultaneously on every single clock tick.</p>
                <ul>
                    <li><strong>IPC:</strong> Average number of machine instructions retired per clock cycle.</li><li><strong>Throughput:</strong> Total instructions per second: $\text{IPS} = \text{IPC} \times f$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Performance} = \frac{\text{Instructions}}{\text{Program}} \times \frac{\text{Cycles}}{\text{Instruction (CPI)}} \times \frac{\text{Seconds}}{\text{Cycle}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>The Memory Wall: Waiting for Data</h3>
                <p>Imagine you are the world's fastest chef, able to chop an onion in 1 second. But the grocery store is 20 miles away, and every time you need a carrot, you have to wait an hour for the delivery truck! You spend all day waiting, not cooking.</p>
                <p>This is the <strong>Memory Wall</strong>. Processors can calculate in less than 1 nanosecond, but fetching numbers from external DRAM memory takes 50 to 100 nanoseconds! To stay fast, chips use on-die Cache memories to keep data close by.</p>
                <ul>
                    <li><strong>Cache Hierarchy:</strong> Ultra-fast L1, L2, and L3 on-chip static memories.</li><li><strong>Memory Stall:</strong> When the CPU core sits completely idle waiting for DRAM data.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Effective Latency} = t_{\text{L1}} + (1 - \text{HitRate}_{\text{L1}}) \cdot t_{\text{DRAM}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Performance Lab 1</div>
            <div class="lab-title">Instructions Per Cycle (IPC) & Frequency Sandbox</div>
            <div class="lab-subtitle">Adjust processor clock frequency and IPC to observe compute throughput and memory bottleneck stalling.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Clock Frequency (GHz)</span><span class="ctrl-val" id="prf1_freq_val">3.0 GHz</span></div>
                    <input type="range" class="ctrl-slider" id="prf1_freq" min="1.0" max="5.0" step="0.5" value="3.0" oninput="document.getElementById('prf1_freq_val').innerText = this.value + ' GHz'; updateLab_performanceengineering_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Instructions Per Cycle (IPC)</span><span class="ctrl-val" id="prf1_ipc_val">2.5 IPC</span></div>
                    <input type="range" class="ctrl-slider" id="prf1_ipc" min="0.5" max="4.0" step="0.5" value="2.5" oninput="document.getElementById('prf1_ipc_val').innerText = this.value + ' IPC'; updateLab_performanceengineering_1();">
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
                <div class="ro-label">Throughput (Billion Ops/s)</div>
                <div class="ro-val" id="prf1_ips">7.5 GOps/s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Time for 100 Billion Ops</div>
                <div class="ro-val" id="prf1_time">13.3 Seconds</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Execution Efficiency</div>
                <div class="ro-val" id="prf1_rating">High-Efficiency Superscalar</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Assessment</div>
            <div class="quiz-title">Performance Basics Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l1_q1">
            <div class="quiz-q-text">What is the relationship between clock frequency (f) and clock period (T)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l1_q1', 0)">A) They are reciprocal: T = 1 / f</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l1_q1', 1)">B) They are directly proportional: T = 1000 * f</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l1_q1', 2)">C) They are completely unrelated</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l1_q1', 3)">D) T is always equal to 1 second</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l1_q2">
            <div class="quiz-q-text">If CPU A runs at 2.5 GHz with an IPC of 3.0, and CPU B runs at 5.0 GHz with an IPC of 1.0, which CPU executes more instructions per second?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l1_q2', 0)">A) CPU A (7.5 billion instructions/sec vs CPU B's 5.0 billion instructions/sec)</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l1_q2', 1)">B) CPU B because its gigahertz number is higher</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l1_q2', 2)">C) Both CPUs are exactly equal</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l1_q2', 3)">D) Neither CPU can run software</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l1_q3">
            <div class="quiz-q-text">What is the 'Memory Wall' in computer architecture?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l1_q3', 0)">A) The widening performance gap between ultra-fast processor computation speed and relatively slow external DRAM memory access latency</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l1_q3', 1)">B) A physical barrier separating the monitor from the keyboard</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l1_q3', 2)">C) A software error that deletes hard drive files</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l1_q3', 3)">D) A firewall blocking internet hackers</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Performance Engineering Apprentice</h4>
            <p>Conferred for mastering the fundamentals of clock frequency, Instructions Per Cycle (IPC), and memory bottleneck latency.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsprf1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: AMDAHL'S LAW & PARALLEL ACCELERATION -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Amdahl's Law & Parallel Acceleration</div>
            <div class="level-subtitle">Learn how Gene Amdahl proved the limits of multicore processors and why sequential code bottlenecks parallel speedup.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Amdahl's Law: The Tyranny of the Serial Fraction</h3>
                <p>If you hire 100 workers to build a house, can they build it 100 times faster? No! Some tasks, like pouring the concrete foundation, must dry before the walls can be framed. You cannot make concrete dry 100 times faster by adding more workers.</p>
                <p>In 1967, computer architect Gene Amdahl proved that the maximum speedup of any program on a multi-core processor is fundamentally limited by the fraction of the program that cannot be parallelized (the <strong>Serial Fraction $s$</strong>).</p>
                <ul>
                    <li><strong>Parallel Fraction ($p$):</strong> The portion of code that can be executed simultaneously across cores ($s + p = 1$).</li><li><strong>Diminishing Returns:</strong> If just 10% of a program is serial ($s=0.10$), even an infinite number of processor cores can never speed up the program by more than 10x!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Amdahl Speedup}: S(N) = \frac{1}{(1 - p) + \frac{p}{N}} = \frac{1}{s + \frac{p}{N}} \quad\xrightarrow{N \to \infty}\quad S_{\text{max}} = \frac{1}{s}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Gustafson's Law: Scaling the Problem</h3>
                <p>In 1988, John Gustafson pointed out a flaw in Amdahl's assumption: when scientists get access to massive supercomputers, they don't run the same tiny problem faster; they run a vastly LARGER problem in the same amount of time!</p>
                <p><strong>Gustafson's Law</strong> (Weak Scaling) demonstrates that as the total workload size expands with the number of processors, the parallel fraction grows, allowing near-linear speedup on thousand-core AI supercomputers.</p>
                <ul>
                    <li><strong>Strong Scaling (Amdahl):</strong> Fixed problem size; speedup tops out quickly.</li><li><strong>Weak Scaling (Gustafson):</strong> Problem size scales with processor count; speedup continues climbing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Gustafson Speedup}: S_G(N) = s + p \cdot N = 1 + (N - 1) \cdot p$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Instruction-Level Parallelism (ILP)</h3>
                <p>Even inside a single processor core, multiple instructions can execute at the exact same moment if they don't depend on each other. This is <strong>Instruction-Level Parallelism (ILP)</strong>.</p>
                <p>For example, calculating <code>A = B + C</code> and <code>X = Y * Z</code> can happen simultaneously because they use completely different registers. Modern processors look ahead through a window of hundreds of instructions to find independent math operations.</p>
                <ul>
                    <li><strong>Data Dependencies (RAW):</strong> Read-After-Write hazards that force sequential execution.</li><li><strong>Pipelining:</strong> Overlapping the execution of consecutive instructions like an assembly line.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ILP Speedup} = \frac{\text{Sequential Cycle Count}}{\text{Parallel Cycle Count}} \le \text{Execution Units}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Performance Lab 2</div>
            <div class="lab-title">Amdahl's vs Gustafson's Parallel Scaling Sandbox</div>
            <div class="lab-subtitle">Adjust core count and serial code fraction to visualize theoretical speedup limits and saturation curves.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Processor Cores ($N$)</span><span class="ctrl-val" id="prf2_cores_val">16 cores</span></div>
                    <input type="range" class="ctrl-slider" id="prf2_cores" min="1" max="128" step="1" value="16" oninput="document.getElementById('prf2_cores_val').innerText = this.value + ' cores'; updateLab_performanceengineering_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Serial Code Fraction ($s$)</span><span class="ctrl-val" id="prf2_serial_val">5%</span></div>
                    <input type="range" class="ctrl-slider" id="prf2_serial" min="1" max="20" step="1" value="5" oninput="document.getElementById('prf2_serial_val').innerText = this.value + '%'; updateLab_performanceengineering_2();">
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
                <div class="ro-label">Amdahl Speedup (Strong Scaling)</div>
                <div class="ro-val" id="prf2_amdahl">9.4x</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Gustafson Speedup (Weak Scaling)</div>
                <div class="ro-val" id="prf2_gustafson">15.3x</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Max Amdahl Limit ($N \to \infty$)</div>
                <div class="ro-val" id="prf2_asymptote">20.0x Maximum</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Assessment</div>
            <div class="quiz-title">Parallel Scaling Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l2_q1">
            <div class="quiz-q-text">According to Amdahl's Law, if 5% of a program is strictly serial (s = 0.05), what is the absolute maximum speedup achievable on a parallel computer with infinite cores?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l2_q1', 0)">A) 20x speedup</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l2_q1', 1)">B) 100x speedup</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l2_q1', 2)">C) Infinite speedup</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l2_q1', 3)">D) 5x speedup</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l2_q2">
            <div class="quiz-q-text">What is the fundamental difference between Amdahl's Law and Gustafson's Law?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l2_q2', 0)">A) Amdahl assumes a fixed workload size (strong scaling), whereas Gustafson assumes the workload grows with processor count (weak scaling)</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l2_q2', 1)">B) Amdahl applies only to Intel chips, Gustafson applies only to AMD chips</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l2_q2', 2)">C) Amdahl measures voltage, Gustafson measures temperature</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l2_q2', 3)">D) Gustafson's law was disproven in 1995</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l2_q3">
            <div class="quiz-q-text">What type of data hazard occurs when instruction 2 must read a value written by instruction 1?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l2_q3', 0)">A) Read-After-Write (RAW) / True Data Dependency</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l2_q3', 1)">B) Write-After-Read (WAR) / Anti-Dependency</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l2_q3', 2)">C) Write-After-Write (WAW) / Output Dependency</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l2_q3', 3)">D) Memory Bus Parity Error</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Parallel Scaling & Amdahl Specialist</h4>
            <p>Conferred for competence in Amdahl's and Gustafson's parallel scaling laws, serial fraction bottlenecks, and instruction-level parallelism.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsprf2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: BRANCH PREDICTION & OUT-OF-ORDER EXECUTION -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Branch Prediction & Out-of-Order Execution</div>
            <div class="level-subtitle">Discover how speculative execution guesses program branches, why mispredictions flush pipelines, and how TAGE branch predictors work.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Deep Pipeline Penalty</h3>
                <p>To achieve 4 to 5 GHz clock speeds, modern processors slice their execution into 15 to 25 pipeline stages. But when the processor encounters an <code>if (x > 0)</code> branch instruction, it cannot know whether to jump or not until stage 12!</p>
                <p>If the processor stalled and waited every time it saw a branch, it would spend 70% of its time doing nothing. Instead, it <strong>guesses</strong>! It predicts which way the branch will go and speculatively executes ahead at full speed.</p>
                <ul>
                    <li><strong>Branch Penalty:</strong> If the guess is wrong, the entire 20-stage pipeline must be flushed and refilled from scratch!</li><li><strong>High Stakes:</strong> With branches occurring every 5 to 6 instructions, a prediction accuracy above 98% is mandatory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CPI}_{\text{effective}} = \text{CPI}_{\text{base}} + (\text{Branch Frequency}) \times (\text{Mispredict Rate}) \times (\text{Flush Penalty})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Dynamic Branch Prediction & TAGE</h3>
                <p>Early branch predictors used simple 2-bit saturating counters (Strongly Taken, Weakly Taken, Weakly Not Taken, Strongly Not Taken). But modern processors use <strong>TAGE (TAgged GEometric history length)</strong> predictors.</p>
                <p>TAGE uses multiple tagged tables indexed by geometrically increasing lengths of global branch history (from 4 past branches up to 640 past branches!). This enables TAGE to recognize complex loops, alternating patterns, and nested function branches with over 99% accuracy.</p>
                <ul>
                    <li><strong>Pattern Recognition:</strong> Matches current branch behavior against deep historical execution paths.</li><li><strong>Branch Target Buffer (BTB):</strong> Stores the destination jump address to enable zero-bubble fetching.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L_i = \alpha^{i-1} \cdot L_1 \quad\text{(Geometric History Lengths)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Out-of-Order (OoO) & Register Renaming</h3>
                <p>If instruction A is waiting for a DRAM memory fetch that takes 200 clock cycles, should the whole chip freeze? Absolutely not! <strong>Out-of-Order (OoO)</strong> execution allows instructions B, C, and D behind it to leapfrog forward and execute immediately.</p>
                <p>To eliminate artificial false dependencies (WAR and WAW hazards), the processor uses <strong>Register Renaming</strong>: mapping a small number of architectural registers (e.g. 32 registers in ARM or x86) onto hundreds of physical registers in silicon.</p>
                <ul>
                    <li><strong>Reorder Buffer (ROB):</strong> Holds in-flight speculative instructions and commits them strictly in program order.</li><li><strong>Tomasulo's Algorithm:</strong> Reservation stations decouple instruction dispatch from execution availability.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Commit Rule}: \text{Retire state to Architectural Registers ONLY when at the head of the ROB}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Performance Lab 3</div>
            <div class="lab-title">Branch Misprediction & Pipeline Penalty Simulator</div>
            <div class="lab-subtitle">Adjust pipeline depth and branch prediction accuracy to observe effective CPI degradation and wasted compute energy.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Branch Predictor Accuracy (%)</span><span class="ctrl-val" id="prf3_accuracy_val">96.0%</span></div>
                    <input type="range" class="ctrl-slider" id="prf3_accuracy" min="85.0" max="99.5" step="0.5" value="96.0" oninput="document.getElementById('prf3_accuracy_val').innerText = this.value + '%'; updateLab_performanceengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Pipeline Depth (Stages)</span><span class="ctrl-val" id="prf3_depth_val">18 stages</span></div>
                    <input type="range" class="ctrl-slider" id="prf3_depth" min="10" max="30" step="2" value="18" oninput="document.getElementById('prf3_depth_val').innerText = this.value + ' stages'; updateLab_performanceengineering_3();">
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
                <div class="ro-label">Effective CPI</div>
                <div class="ro-val" id="prf3_cpi">1.36 Cycles/Inst</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Throughput Lost to Flushes</div>
                <div class="ro-val" id="prf3_loss">26.5%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Predictor Class</div>
                <div class="ro-val" id="prf3_status">Advanced Two-Level / TAGE</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Assessment</div>
            <div class="quiz-title">Branch Prediction & OoO Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l3_q1">
            <div class="quiz-q-text">Why must an Out-of-Order (OoO) processor commit instructions strictly in original program order via a Reorder Buffer (ROB)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l3_q1', 0)">A) To guarantee precise architectural state and exact exception handling if an error or interrupt occurs</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l3_q1', 1)">B) Because the memory bus only accepts sequential numbers</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l3_q1', 2)">C) To prevent the CPU fan from speeding up</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l3_q1', 3)">D) Because out-of-order retirement is illegal in assembly language</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l3_q2">
            <div class="quiz-q-text">What problem does Register Renaming solve in Tomasulo's out-of-order algorithm?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l3_q2', 0)">A) It eliminates false Write-After-Read (WAR) and Write-After-Write (WAW) name dependencies</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l3_q2', 1)">B) It makes registers twice as wide</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l3_q2', 2)">C) It translates assembly code into Python</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l3_q2', 3)">D) It reduces the clock frequency by half</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l3_q3">
            <div class="quiz-q-text">What is the primary advantage of the TAGE branch predictor over classic 2-bit saturating counters?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l3_q3', 0)">A) It indexes multiple prediction tables using geometrically increasing lengths of global branch history</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l3_q3', 1)">B) It requires zero storage memory</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l3_q3', 2)">C) It runs purely in software on the hard drive</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l3_q3', 3)">D) It predicts the future using quantum entanglement</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Microarchitecture & Branch Prediction Engineer</h4>
            <p>Conferred for mastering out-of-order execution pipelines, Tomasulo's algorithm, Reorder Buffer commit semantics, and TAGE branch prediction.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsprf3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: WILLIAMS' ROOFLINE MODEL & ARITHMETIC INTENSITY -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • College BS</div>
            <div class="level-title">Williams' Roofline Model & Arithmetic Intensity</div>
            <div class="level-subtitle">Derive Samuel Williams' Roofline formulation, operational intensity boundaries, and memory-bound vs compute-bound throughput limits.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The Roofline Model Formalism</h3>
                <p>How do you know whether an algorithm will run faster if you upgrade the GPU memory bandwidth, or if you upgrade its tensor compute cores? Samuel Williams, Andrew Waterman, and David Patterson developed the <strong>Roofline Model</strong> to answer this rigorously.</p>
                <p>The Roofline model plots achievable floating-point performance (GFLOP/s) on the vertical axis against <strong>Arithmetic Intensity</strong> (FLOPs per Byte of DRAM traffic) on the horizontal axis. It establishes two distinct physical regimes bounded by a sharp 'ceiling'.</p>
                <ul>
                    <li><strong>Peak Compute Performance ($P_{\text{peak}}$):</strong> Maximum arithmetic capacity of the execution units (FLOP/s).</li><li><strong>Peak Memory Bandwidth ($B_{\text{peak}}$):</strong> Maximum rate DRAM/HBM can deliver data (Bytes/s).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Attainable Performance} = \min\left(P_{\text{peak}}, \text{Arithmetic Intensity} \times B_{\text{peak}}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Memory-Bound vs Compute-Bound Regimes</h3>
                <p>The inflection point of the Roofline curve is the <strong>Machine Balance ($I_{\text{knee}} = P_{\text{peak}} / B_{\text{peak}}$)</strong>. If an algorithm's arithmetic intensity is below $I_{\text{knee}}$, it is strictly <strong>Memory-Bound</strong>.</p>
                <p>In the memory-bound regime, the execution units sit starved for data. Buying faster compute cores yields ZERO speedup! The only way to increase performance is to increase memory bandwidth (e.g. upgrade from DDR5 to HBM3e) or increase cache reuse to raise arithmetic intensity.</p>
                <ul>
                    <li><strong>Memory-Bound:</strong> $\text{Performance} = I \times B_{\text{peak}}$ (slanted roofline ceiling).</li><li><strong>Compute-Bound:</strong> $\text{Performance} = P_{\text{peak}}$ (flat roofline ceiling).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{knee}} = \frac{P_{\text{peak}} \text{ (FLOP/s)}}{B_{\text{peak}} \text{ (Bytes/s)}} \quad\text{[FLOP/Byte]}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Kernel Optimization: Raising Arithmetic Intensity</h3>
                <p>Standard matrix multiplication ($C = A \cdot B$) has high theoretical arithmetic intensity because $O(N^3)$ math operations reuse $O(N^2)$ data elements. But if implemented naively, cache thrashing drops the effective intensity to near zero!</p>
                <p>Engineers deploy <strong>Tiling (Cache Blocking)</strong>, loop unrolling, and SIMD vector registers to keep matrix sub-blocks inside the ultra-fast L1/L2 caches. By maximizing data reuse, the kernel moves from the memory-bound slope up to the flat compute-bound ceiling.</p>
                <ul>
                    <li><strong>Tiling:</strong> Dividing large tensors into block sizes $B \times B$ that fit entirely inside on-chip SRAM.</li><li><strong>Fused Multiply-Add (FMA):</strong> Computes $A \times B + C$ in a single instruction, doubling arithmetic intensity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Tiled Intensity}: I_{\text{tiled}} \approx \frac{2 B^3}{3 B^2 \times 4\text{ Bytes}} = \frac{B}{6}\text{ FLOP/Byte}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Performance Lab 4</div>
            <div class="lab-title">Interactive Williams' Roofline Model Sandbox</div>
            <div class="lab-subtitle">Plot hardware compute ceilings versus memory bandwidth slopes and evaluate kernel optimization trajectories.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Peak Compute (TFLOP/s)</span><span class="ctrl-val" id="prf4_peak_tflops_val">80 TFLOP/s</span></div>
                    <input type="range" class="ctrl-slider" id="prf4_peak_tflops" min="10" max="200" step="10" value="80" oninput="document.getElementById('prf4_peak_tflops_val').innerText = this.value + ' TFLOP/s'; updateLab_performanceengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Memory Bandwidth (TB/s)</span><span class="ctrl-val" id="prf4_hbm_bw_val">2.0 TB/s</span></div>
                    <input type="range" class="ctrl-slider" id="prf4_hbm_bw" min="0.5" max="4.0" step="0.5" value="2.0" oninput="document.getElementById('prf4_hbm_bw_val').innerText = this.value + ' TB/s'; updateLab_performanceengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Kernel Arithmetic Intensity</span><span class="ctrl-val" id="prf4_intensity_val">25 FLOP/B</span></div>
                    <input type="range" class="ctrl-slider" id="prf4_intensity" min="5" max="100" step="5" value="25" oninput="document.getElementById('prf4_intensity_val').innerText = this.value + ' FLOP/B'; updateLab_performanceengineering_4();">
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
                <div class="ro-label">Machine Balance Knee ($I_{knee}$)</div>
                <div class="ro-val" id="prf4_knee">40.0 FLOP/Byte</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Attainable Performance</div>
                <div class="ro-val" id="prf4_attained">50.0 TFLOP/s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Operating Regime</div>
                <div class="ro-val" id="prf4_regime">MEMORY-BOUND (Slope Limited)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Assessment</div>
            <div class="quiz-title">Roofline Model & Arithmetic Intensity Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l4_q1">
            <div class="quiz-q-text">If an accelerator has a peak compute capacity of 100 TFLOP/s and a memory bandwidth of 2 TB/s, what is its Machine Balance knee?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l4_q1', 0)">A) 50 FLOPs per Byte</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l4_q1', 1)">B) 200 FLOPs per Byte</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l4_q1', 2)">C) 0.02 FLOPs per Byte</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l4_q1', 3)">D) 500 Megabytes per second</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l4_q2">
            <div class="quiz-q-text">If a deep learning kernel has an arithmetic intensity of 10 FLOP/Byte on the machine above (where I_knee = 50), how can an engineer increase its performance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l4_q2', 0)">A) By increasing memory bandwidth or using cache tiling to increase data reuse and raise arithmetic intensity</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l4_q2', 1)">B) By buying a chip with double the compute units but the same memory bandwidth</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l4_q2', 2)">C) By lowering the voltage of the tensor cores</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l4_q2', 3)">D) By compiling with zero optimization flags</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l4_q3">
            <div class="quiz-q-text">Why does matrix multiplication tiling (loop blocking) improve performance on modern processors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l4_q3', 0)">A) It keeps matrix sub-blocks inside high-speed L1/L2 cache, drastically reducing slow DRAM memory traffic and increasing arithmetic intensity</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l4_q3', 1)">B) It converts floating-point numbers into 8-bit integers</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l4_q3', 2)">C) It increases the physical clock frequency of the processor</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l4_q3', 3)">D) It bypasses the operating system kernel</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bachelor of Compute Performance & Roofline Analysis</h4>
            <p>Conferred for rigorous mathematical derivation of Samuel Williams' Roofline Model, arithmetic intensity formalisms, and cache tiling optimizations.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsprf4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: VECTOR SIMD, SYSTOLIC ARRAYS & TENSOR CORES -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's MS</div>
            <div class="level-title">Vector SIMD, Systolic Arrays & Tensor Cores</div>
            <div class="level-subtitle">Architect dedicated 2D matrix multiplication hardware: Google TPU systolic dataflows, NVIDIA Tensor Cores, and SIMD vector register execution.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Single Instruction Multiple Data (SIMD) Vector Extensions</h3>
                <p>Traditional scalar processors operate on one number at a time: <code>ADD R1, R2, R3</code>. Vector SIMD architectures (Intel AVX-512, ARM SVE, RISC-V Vector) expand register widths to 512 bits or more.</p>
                <p>A single 512-bit vector instruction can perform sixteen 32-bit floating-point additions or sixty-four 8-bit integer operations simultaneously in a single clock cycle! This maximizes computational density with minimal instruction fetch and decode overhead.</p>
                <ul>
                    <li><strong>Vector Register File:</strong> 32 registers of 512-bit or scalable length.</li><li><strong>Mask Registers:</strong> Predication registers enable conditional execution on individual vector lanes without branch penalty.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SIMD Speedup} = \frac{\text{Vector Width (bits)}}{\text{Element Width (bits)}} = \frac{512}{32} = 16\times\text{ Theoretical Peak}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>2D Systolic Array Hardware Dataflows</h3>
                <p>General-purpose vector processors still waste significant energy reading and writing intermediate results back to register files. For dense matrix multiplication, H.T. Kung invented the <strong>Systolic Array</strong>.</p>
                <p>In a 2D systolic array (such as in Google's Tensor Processing Unit), hundreds of Multiply-Accumulate (MAC) processing elements are wired in a 2D mesh. Data streams rhythmically through neighboring cells like blood pumping through a heart, reusing activations and weights without touching the register file!</p>
                <ul>
                    <li><strong>Weight-Stationary (WS):</strong> Weights stay fixed inside the MAC cells while inputs stream horizontally and partial sums accumulate vertically.</li><li><strong>Output-Stationary (OS):</strong> Accumulators stay fixed inside cells while weights and inputs stream through.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Throughput}_{\text{systolic}} = 2 \cdot N^2 \cdot f \quad\text{FLOP/s for an } N \times N \text{ array}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Mixed-Precision Tensor Cores & Quantization (FP8, INT4)</h3>
                <p>Do neural networks truly need 32-bit floating-point precision ($1\text{ sign} + 8\text{ exponent} + 23\text{ mantissa}$)? Research proves that deep learning inference and training tolerate significant quantization noise.</p>
                <p>Modern Tensor Cores support mixed-precision math: multiplying 8-bit floating-point inputs (FP8 E4M3 or E5M2) and accumulating into 32-bit floats. Moving from FP32 to FP8 quadruples compute throughput and cuts memory bandwidth requirements by 75%!</p>
                <ul>
                    <li><strong>FP8 vs FP32:</strong> 4x higher MAC density per square millimeter of silicon.</li><li><strong>INT4 / Block Floating Point:</strong> Microscaling formats (MXFP4/MXINT8) pushing the efficiency frontier below 1 picojoule per operation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{MAC, FP32}} \approx 4.0\text{ pJ} \quad\xrightarrow{\text{Quantization}}\quad E_{\text{MAC, INT8}} \approx 0.2\text{ pJ} \quad(20\times\text{ Energy Reduction})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Performance Lab 5</div>
            <div class="lab-title">2D Systolic Array & Mixed-Precision Throughput Sandbox</div>
            <div class="lab-subtitle">Configure systolic array dimensions (from 16x16 to 128x128) and precision formats to observe raw TFLOP/s and energy efficiency.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Systolic Array Dimension ($N$)</span><span class="ctrl-val" id="prf5_dim_val">64x64</span></div>
                    <input type="range" class="ctrl-slider" id="prf5_dim" min="16" max="128" step="16" value="64" oninput="document.getElementById('prf5_dim_val').innerText = this.value + 'x64'; updateLab_performanceengineering_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Precision Format</span><span class="ctrl-val" id="prf5_prec_val">3 (1=FP32, 2=FP16, 3=FP8, 4=INT4)</span></div>
                    <input type="range" class="ctrl-slider" id="prf5_prec" min="1" max="4" step="1" value="3" oninput="document.getElementById('prf5_prec_val').innerText = this.value + ' (1=FP32, 2=FP16, 3=FP8, 4=INT4)'; updateLab_performanceengineering_5();">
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
                <div class="ro-label">Total MAC Units</div>
                <div class="ro-val" id="prf5_macs">4,096 MACs</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Compute Throughput @ 1.5 GHz</div>
                <div class="ro-val" id="prf5_tflops">24.6 TFLOP/s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Energy per Operation</div>
                <div class="ro-val" id="prf5_efficiency">0.45 pJ / FLOP</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Assessment</div>
            <div class="quiz-title">Systolic Arrays & Tensor Cores Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l5_q1">
            <div class="quiz-q-text">What is the primary architectural advantage of a 2D systolic array over a standard vector processor for matrix multiplication?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l5_q1', 0)">A) Data is passed directly from one processing element to its neighbor without reading and writing back to a central register file, saving massive energy</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l5_q1', 1)">B) It completely eliminates the need for a clock signal</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l5_q1', 2)">C) It operates without generating any heat</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l5_q1', 3)">D) It can only be programmed in Fortran</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l5_q2">
            <div class="quiz-q-text">Why does moving from 32-bit floating point (FP32) to 8-bit floating point (FP8) multiply tensor throughput by 4x?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l5_q2', 0)">A) The multiplier hardware footprint scales quadratically with bitwidth, allowing 4x more multipliers in the same silicon area while cutting memory bus bandwidth by 4x</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l5_q2', 1)">B) Because 32 divided by 8 is 4, so the speed of light quadruples</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l5_q2', 2)">C) Because FP8 eliminates negative numbers</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l5_q2', 3)">D) Because the operating system runs 4 copies of the kernel</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l5_q3">
            <div class="quiz-q-text">In an Output-Stationary (OS) systolic array dataflow, what stays stationary inside the processing element during matrix multiplication?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l5_q3', 0)">A) The partial sum accumulator register</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l5_q3', 1)">B) The input activation matrix</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l5_q3', 2)">C) The weight coefficient matrix</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l5_q3', 3)">D) The clock generator circuit</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Tensor Architectures & Systolic Systems</h4>
            <p>Conferred for advanced expertise in 2D systolic array dataflows, mixed-precision quantization, and vector SIMD microarchitecture.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsprf5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: CACHE COHERENCE, MEMORY CONSISTENCY & INTERCONNECT TOPOLOGY -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • PhD / Post-Doc</div>
            <div class="level-title">Cache Coherence, Memory Consistency & Interconnect Topology</div>
            <div class="level-subtitle">Investigate directory-based MESI/MOESI coherence protocols, total store order (TSO) vs weak consistency, and on-chip Network-on-Chip (NoC) mesh routers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Directory-Based MESI & MOESI Cache Coherence</h3>
                <p>When 128 processor cores each maintain private L1 and L2 caches, what happens when Core 0 writes a new value to memory address <code>0xABCD</code> while Core 63 is reading that same address? Without hardware coherence, Core 63 reads stale data, crashing the operating system!</p>
                <p>In massive multicore SoCs, snooping on a shared bus fails due to $O(N^2)$ broadcast congestion. Architects deploy <strong>Directory-Based Coherence</strong> using the 5-state MOESI protocol (Modified, Owned, Exclusive, Shared, Invalid) tracked by a distributed directory.</p>
                <ul>
                    <li><strong>Owned (O) State:</strong> Allows dirty cache lines to be shared without writing back to DRAM.</li><li><strong>Invalidation Storm:</strong> When multiple cores contend for the same lock, cache line bouncing creates massive interconnect latency.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{States}: \text{Modified (M)}, \text{Owned (O)}, \text{Exclusive (E)}, \text{Shared (S)}, \text{Invalid (I)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Memory Consistency Models: SC, TSO, and Weak Ordering</h3>
                <p>Cache coherence ensures that writes to a single memory location are seen in consistent order. But <strong>Memory Consistency</strong> governs the ordering of reads and writes across DIFFERENT memory locations!</p>
                <p>Leslie Lamport defined <strong>Sequential Consistency (SC)</strong>: the execution of all memory operations must appear as if they occurred in some sequential interleaved order. However, modern x86 chips use <strong>Total Store Order (TSO)</strong> to permit write buffers, while ARM and RISC-V use <strong>Weak Ordering (Release Consistency)</strong> to maximize performance.</p>
                <ul>
                    <li><strong>Store Buffers:</strong> Allow a core to continue executing instructions while a write is still waiting to reach cache.</li><li><strong>Memory Barriers (Fences):</strong> Explicit assembly instructions (<code>DMB / SFENCE</code>) that force all preceding memory operations to commit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TSO Allowed Reordering}: \text{Store } \to \text{Load of different address} \quad (W_1 \to R_2 \text{ can reorder to } R_2 \to W_1)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Network-on-Chip (NoC) Mesh Routers & Deflection Routing</h3>
                <p>Connecting 64+ cores with dedicated point-to-point crossbars requires millions of wires ($O(N^2)$ scaling). Modern monolithic SoCs utilize a 2D <strong>Network-on-Chip (NoC)</strong> mesh topology.</p>
                <p>Every core is attached to an on-chip router with 5 ports (North, South, East, West, Local). Doctoral researchers design virtual-channel flow control, credit-based backpressure, dimension-order routing (XY routing) to eliminate deadlocks, and deflection routing to minimize buffer area.</p>
                <ul>
                    <li><strong>Dimension-Order XY Routing:</strong> Signals travel horizontally along X first, then vertically along Y, mathematically preventing routing cycles and deadlocks.</li><li><strong>Virtual Channels:</strong> Split physical FIFO buffers to prevent head-of-line blocking.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Average Hop Count}: H_{\text{2D Mesh}} = \frac{2}{3} \sqrt{N} \quad\implies\quad \text{Latency} \propto \sqrt{N}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Performance Lab 6</div>
            <div class="lab-title">2D Mesh Network-on-Chip (NoC) Router & Latency Simulator</div>
            <div class="lab-subtitle">Simulate packet injection rate, virtual channels, and XY dimension-order routing to observe throughput saturation and hop latency.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>2D Mesh Dimension</span><span class="ctrl-val" id="prf6_mesh_val">8x8 Cores</span></div>
                    <input type="range" class="ctrl-slider" id="prf6_mesh" min="4" max="16" step="2" value="8" oninput="document.getElementById('prf6_mesh_val').innerText = this.value + 'x8 Cores'; updateLab_performanceengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Injection Rate (Packets/Node/Cycle)</span><span class="ctrl-val" id="prf6_inj_val">0.2 pkts</span></div>
                    <input type="range" class="ctrl-slider" id="prf6_inj" min="0.05" max="0.5" step="0.05" value="0.2" oninput="document.getElementById('prf6_inj_val').innerText = this.value + ' pkts'; updateLab_performanceengineering_6();">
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
                <div class="ro-label">Average Packet Hops</div>
                <div class="ro-val" id="prf6_hops">5.3 Hops</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Zero-Load Packet Latency</div>
                <div class="ro-val" id="prf6_lat">18.6 Cycles</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Network Traffic State</div>
                <div class="ro-val" id="prf6_status">HEALTHY (Below Saturation)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Assessment</div>
            <div class="quiz-title">Cache Coherence & NoC Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l6_q1">
            <div class="quiz-q-text">Why does dimension-order XY routing in a 2D mesh Network-on-Chip mathematically prevent routing deadlocks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l6_q1', 0)">A) It strictly forbids turns from the Y dimension to the X dimension, breaking all possible dependency cycles in the channel resource graph</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l6_q1', 1)">B) Because packets are destroyed if they turn left</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l6_q1', 2)">C) Because the clock runs backwards along the Y axis</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l6_q1', 3)">D) Because routers are manufactured using magnetic levitation</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l6_q2">
            <div class="quiz-q-text">In the MOESI cache coherence protocol, what unique capability does the 'Owned' (O) state provide?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l6_q2', 0)">A) It allows a dirty (modified) cache line to be shared among multiple reader cores without requiring an immediate writeback to slow DRAM</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l6_q2', 1)">B) It gives the core administrative root privileges over the operating system</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l6_q2', 2)">C) It encrypts the cache line with a 256-bit key</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l6_q2', 3)">D) It deletes the memory address permanently</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l6_q3">
            <div class="quiz-q-text">What memory operation reordering is permitted under x86 Total Store Order (TSO) that is forbidden under strict Sequential Consistency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l6_q3', 0)">A) A later Load can bypass an earlier Store to a DIFFERENT memory address (Store-Load reordering due to store buffers)</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l6_q3', 1)">B) A Load can bypass an earlier Load to the same address</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l6_q3', 2)">C) A Store can execute before the instruction fetch</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l6_q3', 3)">D) All instructions can execute in reverse order</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Scalable Multi-Core Architecture & NoC Topology</h4>
            <p>Conferred for pioneering research in directory-based MOESI cache coherence, memory consistency relaxations, and deadlock-free Network-on-Chip routing.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsprf6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: EXASCALE AI SUPERCLUSTERS & WAFER-SCALE ENGINES -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Exascale AI Superclusters & Wafer-Scale Engines</div>
            <div class="level-subtitle">Architect 100,000-GPU AI superclusters, optical circuit switches (OCS), Cerebras Wafer-Scale Engines, and trillion-parameter model scaling laws.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Cerebras Wafer-Scale Engine: The 850,000-Core Monolith</h3>
                <p>Traditional chips cut a 300mm silicon wafer into hundreds of individual dies, losing 99% of communication bandwidth to slow printed circuit board traces. The <strong>Wafer-Scale Engine (WSE)</strong>, pioneered by Cerebras, leaves the entire 300mm wafer intact as a single colossal chip!</p>
                <p>Packing 850,000 AI cores and 44 Gigabytes of on-wafer SRAM onto a single contiguous sheet of silicon, the wafer-scale architecture delivers 20 Petabytes/second of memory bandwidth and 220 Petabits/second of fabric interconnect—completely smashing the memory wall.</p>
                <ul>
                    <li><strong>Cross-Reticle Scribelines:</strong> Printing interconnects directly across the boundaries between lithography reticle exposures.</li><li><strong>Hardware Defect Tolerance:</strong> Redundant cores and reconfigurable routing bypass manufacturing point defects.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wafer Bandwidth} = N_{\text{cores}} \cdot \text{Fabric Bandwidth} \approx 8.5 \times 10^5 \times 25\text{ GB/s} \approx 21.25\text{ PB/s}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Optical Circuit Switching (OCS) & Co-Packaged Optics (CPO)</h3>
                <p>In datacenter clusters with 100,000 GPUs, standard copper Ethernet cables consume massive power and suffer high signal loss beyond 2 meters. Electrical packet switches introduce microseconds of buffering latency.</p>
                <p>Distinguished Fellows deploy <strong>Optical Circuit Switches (OCS)</strong> (such as in Google TPU v4/v5p supercomputers) using microscopic mirrors (MEMS) that steer beams of light directly through free space with zero electrical-to-optical conversion delay and near-zero power dissipation.</p>
                <ul>
                    <li><strong>MEMS Mirror Arrays:</strong> Micro-mirrors dynamically reconfigure datacenter 3D torus topologies in milliseconds.</li><li><strong>Co-Packaged Optics (CPO):</strong> Silicon photonics transceivers integrated directly onto the chiplet substrate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Latency}_{\text{OCS}} = \frac{L_{\text{fiber}}}{c / n_{\text{glass}}} \quad\text{(Pure speed-of-light propagation with zero packet buffer delay)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Chinchilla & Kaplan Neural Scaling Laws</h3>
                <p>In 2020, Jared Kaplan at OpenAI, followed by Jordan Hoffmann at DeepMind (Chinchilla), established the empirical <strong>Neural Scaling Laws</strong>: model performance follows a clean power-law relationship with compute budget ($C$), dataset size ($D$), and parameter count ($N$).</p>
                <p>The compute required to train frontier models scales as $C \approx 6 N D$ FLOPs. A 1-trillion parameter model trained on 15 trillion tokens requires roughly $9 \times 10^{25}$ FLOPs! Performance engineering at this scale is the grand geopolitical challenge of modern civilization.</p>
                <ul>
                    <li><strong>Chinchilla Optimal Ratio:</strong> Model parameters and training tokens should scale in equal proportion ($N \propto D$).</li><li><strong>Compute Budget:</strong> $C \approx 6 \cdot N \cdot D$ floating-point operations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L(N, D) = E + \frac{A}{N^\alpha} + \frac{B}{D^\beta} \quad\text{with}\quad C = 6ND$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Performance Lab 7</div>
            <div class="lab-title">Exascale AI Supercluster Training Time & FLOPs Calculator</div>
            <div class="lab-subtitle">Calculate training duration, cluster GPU count, Model FLOPs Utilization (MFU), and optical network throughput for frontier LLMs.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Model Parameters (Billions)</span><span class="ctrl-val" id="prf7_params_val">1000 B</span></div>
                    <input type="range" class="ctrl-slider" id="prf7_params" min="100" max="2000" step="100" value="1000" oninput="document.getElementById('prf7_params_val').innerText = this.value + ' B'; updateLab_performanceengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Training Dataset (Trillion Tokens)</span><span class="ctrl-val" id="prf7_tokens_val">15 T</span></div>
                    <input type="range" class="ctrl-slider" id="prf7_tokens" min="5" max="30" step="5" value="15" oninput="document.getElementById('prf7_tokens_val').innerText = this.value + ' T'; updateLab_performanceengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cluster Accelerators</span><span class="ctrl-val" id="prf7_gpus_val">16384 GPUs</span></div>
                    <input type="range" class="ctrl-slider" id="prf7_gpus" min="4096" max="65536" step="4096" value="16384" oninput="document.getElementById('prf7_gpus_val').innerText = this.value + ' GPUs'; updateLab_performanceengineering_7();">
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
                <div class="ro-label">Total Compute Budget ($C$)</div>
                <div class="ro-val" id="prf7_total_flops">9.0 × 10²⁵ FLOPs</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Training Time @ 45% MFU</div>
                <div class="ro-val" id="prf7_train_days">38.6 Days</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Cluster Bisection Bandwidth</div>
                <div class="ro-val" id="prf7_net_bwidth">13.1 Petabytes/s</div>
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
        <div class="quiz-q-wrap" id="q-performanceengineering_l7_q1">
            <div class="quiz-q-text">How does the Cerebras Wafer-Scale Engine overcome the physical reticle limit of standard lithography tools (roughly 858 mm²)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l7_q1', 0)">A) By printing communication wires directly across the scribeline boundaries between adjacent reticle fields, stitching hundreds of fields into a unified 300mm silicon fabric</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l7_q1', 1)">B) By building a giant photolithography scanner as large as a football stadium</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l7_q1', 2)">C) By folding the silicon wafer into an origami cube</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l7_q1', 3)">D) By using carbon nanotubes instead of silicon</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l7_q2">
            <div class="quiz-q-text">What is the primary advantage of Optical Circuit Switches (OCS) over traditional electrical packet switches in giant AI clusters?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l7_q2', 0)">A) They route photons directly using micro-mirrors with zero electrical-to-optical conversion, cutting packet buffer latency to pure speed-of-light propagation and consuming near-zero power</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l7_q2', 1)">B) They store petabytes of data inside the glass mirrors</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l7_q2', 2)">C) They run on battery power for 50 years</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l7_q2', 3)">D) They eliminate the need for software programming</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-performanceengineering_l7_q3">
            <div class="quiz-q-text">According to the Chinchilla optimal neural scaling laws, how should model parameter count (N) and training tokens (D) scale as the compute budget increases?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l7_q3', 0)">A) Parameters (N) and training tokens (D) should be scaled in equal proportion: N ∝ D</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l7_q3', 1)">B) Parameters should scale by 10x while tokens remain fixed</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l7_q3', 2)">C) Tokens should scale by 100x while parameters drop to zero</button>                <button class="quiz-option" onclick="checkQuiz('performanceengineering_l7_q3', 3)">D) Training compute has no relationship to dataset size</button>
            </div>
            <div class="quiz-explanation" id="exp-performanceengineering_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Computer Systems & Silicon Performance Fellow</h4>
            <p>Conferred for lifetime technical contributions spanning 70 years of compute performance engineering: from Amdahl's and Roofline formulations to wafer-scale engines and exascale AI superclusters.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsprf7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Computer Systems & Silicon Performance Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-PRF-L1-00000000-VERIFIED</div>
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
    "performanceengineering_l1_q1": {
        "correct": 0,
        "exp": "Correct! Frequency is the number of cycles per unit time, and period is the duration of a single cycle: T = 1/f."
    },
    "performanceengineering_l1_q2": {
        "correct": 0,
        "exp": "Correct! Throughput = Frequency \u00d7 IPC. CPU A = 2.5 \u00d7 3.0 = 7.5 BIPS; CPU B = 5.0 \u00d7 1.0 = 5.0 BIPS. This demonstrates the Megahertz Myth!"
    },
    "performanceengineering_l1_q3": {
        "correct": 0,
        "exp": "Correct! While CPU arithmetic capabilities have multiplied exponentially, DRAM access latency has only improved modestly, causing processors to spend huge amounts of time stalled waiting for memory."
    },
    "performanceengineering_l2_q1": {
        "correct": 0,
        "exp": "Correct! S_max = 1 / s = 1 / 0.05 = 20. Even with a million cores, the serial 5% alone takes 5% of the original time, capping speedup at 20x."
    },
    "performanceengineering_l2_q2": {
        "correct": 0,
        "exp": "Correct! Amdahl models strong scaling (running the exact same fixed problem faster). Gustafson models weak scaling (running a larger, higher-fidelity simulation in the same amount of time)."
    },
    "performanceengineering_l2_q3": {
        "correct": 0,
        "exp": "Correct! A Read-After-Write (RAW) hazard is a true data dependency: instruction 2 fundamentally cannot execute until instruction 1 produces its output result."
    },
    "performanceengineering_l3_q1": {
        "correct": 0,
        "exp": "Correct! Precise interrupt semantics require that when an exception (like a divide-by-zero or page fault) occurs, all preceding instructions have completed, and no subsequent instructions have modified architectural state."
    },
    "performanceengineering_l3_q2": {
        "correct": 0,
        "exp": "Correct! True dependencies (RAW) represent actual data flow, but WAR and WAW are artificial name hazards caused by a shortage of architectural register names. Renaming to a large physical register file eliminates them."
    },
    "performanceengineering_l3_q3": {
        "correct": 0,
        "exp": "Correct! TAGE (TAgged GEometric) uses an array of tagged tables with geometric history lengths, enabling it to correlate branches across both short loops and extremely deep program execution histories."
    },
    "performanceengineering_l4_q1": {
        "correct": 0,
        "exp": "Correct! I_knee = P_peak / B_peak = (100 TFLOP/s) / (2 TB/s) = 50 FLOP/Byte. An algorithm must perform at least 50 operations per byte transferred to achieve peak compute utilization."
    },
    "performanceengineering_l4_q2": {
        "correct": 0,
        "exp": "Correct! Since 10 < 50, the kernel is memory-bound. Adding more compute cores does nothing because the cores are already starved for data. Performance can only rise by improving memory bandwidth or increasing cache reuse."
    },
    "performanceengineering_l4_q3": {
        "correct": 0,
        "exp": "Correct! Without tiling, matrix operations continuously flush and reload cache lines from slow DRAM. Tiling ensures that each loaded matrix block is reused dozens of times directly from L1/L2 cache before being evicted."
    },
    "performanceengineering_l5_q1": {
        "correct": 0,
        "exp": "Correct! Systolic arrays exploit spatial locality by streaming data directly between adjacent processing elements, achieving massive data reuse and slashing register file access energy."
    },
    "performanceengineering_l5_q2": {
        "correct": 0,
        "exp": "Correct! An 8-bit multiplier requires roughly 1/4 the silicon area and power of a 16-bit multiplier, and 1/16 that of an FP32 multiplier. Combined with 4x higher memory packing density, throughput multiplies dramatically."
    },
    "performanceengineering_l5_q3": {
        "correct": 0,
        "exp": "Correct! In an Output-Stationary array, the partial sum accumulator remains inside each cell while inputs and weights stream through, minimizing the energy cost of moving accumulated results."
    },
    "performanceengineering_l6_q1": {
        "correct": 0,
        "exp": "Correct! By requiring all packets to complete their X-axis routing before taking any Y-axis step, turns from Y to X are completely eliminated. This eliminates closed cycles in the channel dependency graph, guaranteeing deadlock freedom."
    },
    "performanceengineering_l6_q2": {
        "correct": 0,
        "exp": "Correct! The Owned (O) state marks a cache line as modified but shared. The owning core is responsible for eventually writing the line back to memory, avoiding redundant, slow memory writes while sharing."
    },
    "performanceengineering_l6_q3": {
        "correct": 0,
        "exp": "Correct! Under x86 TSO, CPU cores write into local FIFO store buffers to avoid waiting for cache acknowledgement. A subsequent read from a different address can execute from cache immediately, causing a Store-Load reordering."
    },
    "performanceengineering_l7_q1": {
        "correct": 0,
        "exp": "Correct! Normal chips stop at the reticle boundary. Cerebras worked with TSMC to print cross-reticle metal interconnects across the scribe lines, creating a contiguous wafer-scale mesh network across all 84 reticle fields."
    },
    "performanceengineering_l7_q2": {
        "correct": 0,
        "exp": "Correct! Optical circuit switches use MEMS micro-mirrors to steer light beams physically. Unlike electrical packet switches, they do not convert photons to electrons or buffer packets in memory, providing zero-latency, protocol-agnostic, ultra-low-power optical switching."
    },
    "performanceengineering_l7_q3": {
        "correct": 0,
        "exp": "Correct! Hoffmann et al. (Chinchilla) demonstrated that for compute-optimal training, model size and dataset size should scale equally: doubling compute should result in approximately 41% more parameters and 41% more tokens (sqrt(2) \u2248 1.41)."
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
        "title": "Performance Engineering Apprentice",
        "sub": "Level 1 Mastery Badge",
        "desc": "Conferred for mastering the fundamentals of clock frequency, Instructions Per Cycle (IPC), and memory bottleneck latency."
    },
    "2": {
        "title": "Parallel Scaling & Amdahl Specialist",
        "sub": "Level 2 Mastery Badge",
        "desc": "Conferred for competence in Amdahl's and Gustafson's parallel scaling laws, serial fraction bottlenecks, and instruction-level parallelism."
    },
    "3": {
        "title": "Microarchitecture & Branch Prediction Engineer",
        "sub": "Level 3 Mastery Badge",
        "desc": "Conferred for mastering out-of-order execution pipelines, Tomasulo's algorithm, Reorder Buffer commit semantics, and TAGE branch prediction."
    },
    "4": {
        "title": "Bachelor of Compute Performance & Roofline Analysis",
        "sub": "Level 4 Mastery Badge",
        "desc": "Conferred for rigorous mathematical derivation of Samuel Williams' Roofline Model, arithmetic intensity formalisms, and cache tiling optimizations."
    },
    "5": {
        "title": "Master of Tensor Architectures & Systolic Systems",
        "sub": "Level 5 Mastery Badge",
        "desc": "Conferred for advanced expertise in 2D systolic array dataflows, mixed-precision quantization, and vector SIMD microarchitecture."
    },
    "6": {
        "title": "Doctor of Scalable Multi-Core Architecture & NoC Topology",
        "sub": "Level 6 Mastery Badge",
        "desc": "Conferred for pioneering research in directory-based MOESI cache coherence, memory consistency relaxations, and deadlock-free Network-on-Chip routing."
    },
    "7": {
        "title": "Distinguished Computer Systems & Silicon Performance Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime technical contributions spanning 70 years of compute performance engineering: from Amdahl's and Roofline formulations to wafer-scale engines and exascale AI superclusters."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsprf' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-PRF-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_performanceengineering_1() {

                    var f = parseFloat(document.getElementById('prf1_freq').value);
                    var ipc = parseFloat(document.getElementById('prf1_ipc').value);
                    var gops = (f * ipc).toFixed(1);
                    var time = (100.0 / (f * ipc)).toFixed(1);
                    var rating = (f * ipc >= 8.0) ? "Ultra-High Performance (Desktop Flagship)" : ((f * ipc >= 4.0) ? "Balanced Mobile Performance" : "Low-Power Constrained");
                    document.getElementById('prf1_ips').innerText = gops + " GOps/s";
                    document.getElementById('prf1_time').innerText = time + " Seconds";
                    document.getElementById('prf1_rating').innerText = rating;
                    
}
function updateLab_performanceengineering_2() {

                    var N = parseInt(document.getElementById('prf2_cores').value);
                    var s = parseFloat(document.getElementById('prf2_serial').value) / 100.0;
                    var p = 1.0 - s;
                    var s_amdahl = 1.0 / (s + (p / N));
                    var s_gustafson = s + p * N;
                    var s_max = 1.0 / s;
                    document.getElementById('prf2_amdahl').innerText = s_amdahl.toFixed(1) + "x Speedup";
                    document.getElementById('prf2_gustafson').innerText = s_gustafson.toFixed(1) + "x Speedup";
                    document.getElementById('prf2_asymptote').innerText = s_max.toFixed(1) + "x Asymptotic Limit";
                    
}
function updateLab_performanceengineering_3() {

                    var acc = parseFloat(document.getElementById('prf3_accuracy').value) / 100.0;
                    var depth = parseInt(document.getElementById('prf3_depth').value);
                    var mispredict_rate = 1.0 - acc;
                    var branch_freq = 0.20; // 20% of instructions are branches
                    var penalty = depth - 2; // cycles lost on mispredict
                    var base_cpi = 1.0;
                    var effective_cpi = base_cpi + (branch_freq * mispredict_rate * penalty);
                    var loss_pct = (((effective_cpi - base_cpi) / effective_cpi) * 100).toFixed(1);
                    var cls = acc >= 0.98 ? "World-Class (Sub-2% Mispredict TAGE)" : (acc >= 0.94 ? "Standard Superscalar" : "Primitive (Severe Stall Bottleneck)");
                    document.getElementById('prf3_cpi').innerText = effective_cpi.toFixed(2) + " CPI";
                    document.getElementById('prf3_loss').innerText = loss_pct + "% Lost to Flushes";
                    document.getElementById('prf3_status').innerText = cls;
                    
}
function updateLab_performanceengineering_4() {

                    var P_peak = parseFloat(document.getElementById('prf4_peak_tflops').value);
                    var B_peak = parseFloat(document.getElementById('prf4_hbm_bw').value);
                    var I = parseFloat(document.getElementById('prf4_intensity').value);
                    var I_knee = (P_peak / B_peak).toFixed(1);
                    var P_mem = I * B_peak;
                    var attained = Math.min(P_peak, P_mem).toFixed(1);
                    var regime = P_mem < P_peak ? "MEMORY-BOUND (Starved for Bandwidth)" : "COMPUTE-BOUND (Full Compute Utilization)";
                    document.getElementById('prf4_knee').innerText = I_knee + " FLOP/Byte";
                    document.getElementById('prf4_attained').innerText = attained + " TFLOP/s";
                    document.getElementById('prf4_regime').innerText = regime;
                    
}
function updateLab_performanceengineering_5() {

                    var N = parseInt(document.getElementById('prf5_dim').value);
                    var prec = parseInt(document.getElementById('prf5_prec').value);
                    var num_macs = N * N;
                    var mult = 1.0;
                    var pJ = 4.0;
                    var name = "FP32";
                    if (prec === 1) { mult = 1.0; pJ = 4.0; name = "FP32"; }
                    else if (prec === 2) { mult = 2.0; pJ = 1.2; name = "FP16"; }
                    else if (prec === 3) { mult = 4.0; pJ = 0.45; name = "FP8"; }
                    else { mult = 8.0; pJ = 0.15; name = "INT4"; }
                    var f = 1.5; // GHz
                    var tflops = (2.0 * num_macs * mult * f / 1000.0).toFixed(1);
                    document.getElementById('prf5_macs').innerText = num_macs.toLocaleString() + " MACs";
                    document.getElementById('prf5_tflops').innerText = tflops + " TFLOP/s (" + name + ")";
                    document.getElementById('prf5_efficiency').innerText = pJ + " pJ / FLOP (" + name + ")";
                    
}
function updateLab_performanceengineering_6() {

                    var K = parseInt(document.getElementById('prf6_mesh').value);
                    var rate = parseFloat(document.getElementById('prf6_inj').value);
                    var avg_hops = (2.0 * K / 3.0).toFixed(1);
                    var router_delay = 3.0; // cycles per hop
                    var zero_lat = (parseFloat(avg_hops) * router_delay + 2.0).toFixed(1);
                    var sat_threshold = 0.35;
                    var status = rate >= sat_threshold ? "SATURATED (Heavy Buffer Queuing Delay!)" : "STABLE (Linear Flow Control)";
                    document.getElementById('prf6_hops').innerText = avg_hops + " Hops (Average)";
                    document.getElementById('prf6_lat').innerText = zero_lat + " Cycles";
                    document.getElementById('prf6_status').innerText = status;
                    
}
function updateLab_performanceengineering_7() {

                    var N = parseFloat(document.getElementById('prf7_params').value) * 1e9;
                    var D = parseFloat(document.getElementById('prf7_tokens').value) * 1e12;
                    var num_gpus = parseInt(document.getElementById('prf7_gpus').value);
                    var C_flops = 6.0 * N * D;
                    var gpu_peak = 1979e12; // FP8 peak of modern GPU ~ 2 PFLOPs
                    var mfu = 0.45; // 45% Model FLOPs Utilization
                    var cluster_tflops = num_gpus * gpu_peak * mfu;
                    var total_sec = C_flops / cluster_tflops;
                    var days = (total_sec / 86400.0).toFixed(1);
                    var bwidth = (num_gpus * 0.8).toFixed(1); // TB/s
                    document.getElementById('prf7_total_flops').innerText = C_flops.toExponential(2) + " FLOPs";
                    document.getElementById('prf7_train_days').innerText = days + " Days (" + (days/30.4).toFixed(1) + " Months)";
                    document.getElementById('prf7_net_bwidth').innerText = (bwidth / 1000.0).toFixed(1) + " Petabytes/s";
                    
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
    updateLab_performanceengineering_1();
    updateLab_performanceengineering_2();
    updateLab_performanceengineering_3();
    updateLab_performanceengineering_4();
    updateLab_performanceengineering_5();
    updateLab_performanceengineering_6();
    updateLab_performanceengineering_7();
    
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
