<?php
// CFS Skills Engineering
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Skills Engineering | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Skills Engineering: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The architectural discipline of designing, sandboxing, dynamically discovering, and self-evolving executable capabilities for autonomous AI agents: JSON Schema tool contracts, gVisor/WASM containerization, semantic tool retrieval, hierarchical DAG composition, and Voyager-style skill evolution.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/skillsengineering.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Skills Engineering | CFS Masterclasses">
    <meta property="og:description" content="The architectural discipline of designing, sandboxing, dynamically discovering, and self-evolving executable capabilities for autonomous AI agents: JSON Schema tool contracts, gVisor/WASM containerization, semantic tool retrieval, hierarchical DAG composition, and Voyager-style skill evolution.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/skillsengineering.php">
    <link rel="stylesheet" href="/assets/katex/katex.min.css?v=3">
    <script src="/assets/katex/katex.min.js"></script>
    <script src="/assets/katex/contrib/auto-render.min.js" onload="if(typeof renderMath==='function')renderMath();"></script>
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
<style id="cfs-code-pill">.module-card code,.lab-subtitle code,.level-subtitle code,.hero code,.quiz-box code{background:#1b1f1a;color:#b8e66b;border:1px solid #2e382a;border-radius:4px;padding:1px 5px;font-size:.88em;font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace}</style>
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php" style="color: #76b900; font-weight: 700;">Skills <span class="univ-badge">Active</span></a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Tool Interfaces & Sandbox Execution to Dynamic Skill Discovery & Autonomous Skill Evolution
    </div>
    <h1>Skills Engineering</h1>
    <p>The architectural discipline of designing, sandboxing, dynamically discovering, and self-evolving executable capabilities for autonomous AI agents: JSON Schema tool contracts, gVisor/WASM containerization, semantic tool retrieval, hierarchical DAG composition, and Voyager-style skill evolution.</p>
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

<!-- LEVEL 1: TEACHING ROBOTS NEW TOOLS -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Teaching Robots New Tools</div>
            <div class="level-subtitle">Discover how AI helpers learn to use calculators, search the web, draw pictures, and use digital tools to help humans.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>What is an Agent Skill?</h3>
                <p>When an AI only talks, it's like a person sitting in an armchair. But when you give the AI hands to use a calculator, search Google, or write a file, it becomes an Agent!</p>
                <p>A skill is a specific tool or ability the agent can use. Just like you learn how to ride a bicycle or use a pair of scissors, an AI agent learns how to call digital tools to solve real problems.</p>
                <ul>
                    <li><strong>Tool / Skill:</strong> An executable software function that an AI can invoke to take action in the world.</li><li><strong>Agent:</strong> An AI system that perceives its environment, makes decisions, and takes actions using tools.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Agent} = \text{Brain (LLM)} + \text{Hands (Tools / Skills)} + \text{Eyes (Sensors)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Inputs and Outputs</h3>
                <p>Every tool needs clear instructions. If you ask a calculator skill to add numbers, you must give it the two numbers to add! Those numbers are the Inputs.</p>
                <p>Once the tool finishes its work, it gives back an answer: that is the Output. The agent reads the output and explains the result to you.</p>
                <ul>
                    <li><strong>Input Parameters:</strong> The ingredients or settings you send to the tool.</li><li><strong>Return Output:</strong> The result produced by the tool after running.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Output} = \text{Skill}(\text{Input}_1, \text{Input}_2, \dots, \text{Input}_k)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Tool Safety Rules</h3>
                <p>You wouldn't give a power saw to someone without safety goggles! Similarly, we never let an AI run dangerous commands (like deleting all your computer files) without strict safety limits.</p>
                <p>We keep AI tools inside a safe digital playpen called a sandbox so they can only help and never cause damage.</p>
                <ul>
                    <li><strong>Safety Guardrail:</strong> Rules that block dangerous actions or harmful file deletions.</li><li><strong>Sandbox:</strong> An isolated digital room where code can run safely without touching real computer files.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Execution Policy} = \begin{cases} \text{Permitted} & \text{if Safe and Authorized} \\ \text{Blocked} & \text{if Dangerous Action} \end{cases}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Tool Invocation & Parameter Binding Lab</div>
            <div class="lab-subtitle">Simulate passing input arguments to an arithmetic tool and observe structured output generation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parameter A (Operand)</span><span class="ctrl-val" id="arg_a_l1_val">25</span></div>
                    <input type="range" class="ctrl-slider" id="arg_a_l1" min="5" max="100" step="5" value="25" oninput="document.getElementById('arg_a_l1_val').innerText = this.value + ''; updateLab_skillsengineering_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parameter B (Multiplier)</span><span class="ctrl-val" id="arg_b_l1_val">4</span></div>
                    <input type="range" class="ctrl-slider" id="arg_b_l1" min="2" max="10" step="1" value="4" oninput="document.getElementById('arg_b_l1_val').innerText = this.value + ''; updateLab_skillsengineering_1();">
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
                <div class="ro-label">Emitted Tool Call Payload</div>
                <div class="ro-val" id="tool_call_l1">multiply(a=25, b=4)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sandbox Output Return</div>
                <div class="ro-val" id="tool_res_l1">100 (Success)</div>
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
        <div class="quiz-q-wrap" id="q-skillsengineering_l1_q1">
            <div class="quiz-q-text">What transforms a passive language model into an active AI Agent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l1_q1', 0)">A) Equipping the model with tools and executable skills that allow it to take actions and interact with external systems</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l1_q1', 1)">B) Changing the font size to 24pt</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l1_q1', 2)">C) Letting the computer run overnight</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l1_q1', 3)">D) Plugging in a second monitor</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-skillsengineering_l1_q2">
            <div class="quiz-q-text">What is the purpose of an execution sandbox in agent skills engineering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l1_q2', 0)">A) An isolated environment that prevents untrusted code from modifying or damaging the host operating system</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l1_q2', 1)">B) A beach simulator game</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l1_q2', 2)">C) A way to slow down the CPU</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l1_q2', 3)">D) A folder where images are saved</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-skillsengineering_l1_q3">
            <div class="quiz-q-text">In tool design, what do 'parameters' represent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l1_q3', 0)">A) The specific input values and configuration arguments passed into the tool function</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l1_q3', 1)">B) The weight of the keyboard</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l1_q3', 2)">C) The number of colors on the screen</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l1_q3', 3)">D) The speed of the cooling fan</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Tool Engineering Certificate</h4>
            <p>Conferred for foundational competence in tool abstractions, input parameter binding, and sandboxed execution safety.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsskl1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: TOOL SIGNATURES & JSON SCHEMA CONTRACTS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Tool Signatures & JSON Schema Contracts</div>
            <div class="level-subtitle">Function declarations, JSON Schema parameter validation, type safety, error status codes, and deterministic return types.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Tool Signature as an API Contract</h3>
                <p>When human programmers call a function in Python or C++, the compiler checks the function signature: name, arguments, types, and return values. When an LLM calls a tool, the prompt must provide this exact contract in natural and structured language.</p>
                <p>A great tool signature contains three parts: 1) A clear human-readable description of what the tool does, 2) The exact JSON schema of all accepted arguments, and 3) An explanation of edge cases and what error codes it might return.</p>
                <ul>
                    <li><strong>Tool Description:</strong> Clear semantic guidance explaining WHEN and WHY to call this tool.</li><li><strong>Parameter Schema:</strong> Strict data types (integer, string, enum, boolean) preventing malformed calls.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SkillContract} = \langle \text{Name}, \text{Description}, \text{JSON\_Schema}, \text{ReturnSchema} \rangle$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>JSON Schema Validation</h3>
                <p>If an agent calls a database search tool with <code>limit = 'twenty'</code> instead of an integer <code>limit = 20</code>, the backend server crashes. JSON Schema provides automated runtime validation.</p>
                <p>Tools validate arguments against formal schemas before execution: checking required fields, minimum/maximum values, regex string formats, and allowed enumeration options.</p>
                <ul>
                    <li><strong>Type Checking:</strong> Rejecting string inputs for numeric fields before code runs.</li><li><strong>Enum Constraints:</strong> Restricting choices to fixed options (e.g. <code>unit: ['celsius', 'fahrenheit']</code>).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Validate}(\mathbf{args}, \text{Schema}) \in \{\text{True}, \text{ValidationError}(\text{message})\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Structured Error Handling & Status Codes</h3>
                <p>When a tool execution fails (e.g. file not found or network timeout), simply crashing the agent causes an infinite retry loop. Tools must return structured error payloads.</p>
                <p>A well-designed error return includes: 1) A clear error status code (<code>HTTP 404</code>, <code>FILE_NOT_FOUND</code>), 2) A human-readable diagnostic explanation, and 3) An actionable suggestion on how the agent can fix the call on its next turn.</p>
                <ul>
                    <li><strong>Actionable Feedback:</strong> Guiding the agent on what parameter to change to succeed.</li><li><strong>Retry Quotas:</strong> Bounding repeated failed tool attempts to prevent billing spikes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ReturnPayload} = \{\texttt{'status'}: \texttt{'ERROR'}, \texttt{'code'}: 404, \texttt{'hint'}: \texttt{'Verify directory path'}\}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">JSON Schema Validation & Type Checker Lab</div>
            <div class="lab-subtitle">Test input validation across strict JSON schemas to catch type errors before execution.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Passed Argument Type</span><span class="ctrl-val" id="param_type_l2_val">0</span></div>
                    <input type="range" class="ctrl-slider" id="param_type_l2" min="0" max="2" step="1" value="0" oninput="document.getElementById('param_type_l2_val').innerText = this.value + ''; updateLab_skillsengineering_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Numeric Value ($x$)</span><span class="ctrl-val" id="range_val_l2_val">45</span></div>
                    <input type="range" class="ctrl-slider" id="range_val_l2" min="-10" max="100" step="5" value="45" oninput="document.getElementById('range_val_l2_val').innerText = this.value + ''; updateLab_skillsengineering_2();">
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
                <div class="ro-label">Validation Result</div>
                <div class="ro-val" id="schema_val_l2">PASSED (Valid Integer)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Execution Readiness</div>
                <div class="ro-val" id="exec_ready_l2">Dispatched to Sandbox</div>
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
        <div class="quiz-q-wrap" id="q-skillsengineering_l2_q1">
            <div class="quiz-q-text">Why must every agent tool provide an explicit JSON Schema definition?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l2_q1', 0)">A) It enables the LLM to understand parameter types, required fields, and constraints, ensuring structured calls</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l2_q1', 1)">B) It makes the computer run cooler</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l2_q1', 2)">C) It encrypts the internet traffic</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l2_q1', 3)">D) It translates the tool into Python automatically</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-skillsengineering_l2_q2">
            <div class="quiz-q-text">What should a tool return to an agent when execution fails due to a missing file?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l2_q2', 0)">A) A structured error payload containing error code, failure reason, and an actionable hint on how to fix the parameter</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l2_q2', 1)">B) Crash the entire server silently</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l2_q2', 2)">C) Return random numbers</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l2_q2', 3)">D) Delete the agent</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-skillsengineering_l2_q3">
            <div class="quiz-q-text">What does an enum constraint in a tool schema enforce?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l2_q3', 0)">A) The argument must strictly match one value from a pre-defined set of allowed string options</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l2_q3', 1)">B) The argument must be an even number</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l2_q3', 2)">C) The argument must be typed in capital letters</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l2_q3', 3)">D) The argument can be any random text</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Tool Contracts & Schema Validation Specialist</h4>
            <p>Conferred for competence in JSON Schema parameter validation, type-safe API contracts, and structured error recovery architectures.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsskl2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: SANDBOX EXECUTION & CONTAINER ISOLATION -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Sandbox Execution & Container Isolation</div>
            <div class="level-subtitle">Docker containerization, gVisor user-space kernels, WebAssembly (WASM) micro-sandboxes, syscall filtering, and resource quotas.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Why Agents Need Sandboxes</h3>
                <p>When an agent is empowered to execute arbitrary Python, Bash, or SQL code, it becomes vulnerable to both bugs and malicious prompt injection. If an agent runs <code>rm -rf /</code> or opens an unauthorized reverse shell, the host system is destroyed.</p>
                <p>Sandboxes provide multi-layered isolation: ensuring the agent operates in an ephemeral environment where files, network access, and processes are strictly segregated from the host machine.</p>
                <ul>
                    <li><strong>Host Compromise Risk:</strong> Arbitrary code execution without isolation can compromise servers.</li><li><strong>Ephemeral Lifecycles:</strong> Spinning up fresh execution environments and discarding them after every job.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Isolation Barrier: } \text{Agent Code} \xrightarrow{\text{Sandbox Barrier}} \text{Host OS (Protected)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>gVisor & User-Space Kernel Virtualization</h3>
                <p>Standard Docker containers share the host Linux kernel directly via namespaces and cgroups. A kernel vulnerability (e.g. Dirty COW) allows an attacker to escape the container onto the host system.</p>
                <p>Google's gVisor provides a virtualization layer implemented in user space (the Sentry kernel). When the untrusted agent executes a system call (like <code>open()</code> or <code>socket()</code>), gVisor intercepts and handles the syscall internally in memory, preventing untrusted code from ever touching the real host kernel.</p>
                <ul>
                    <li><strong>gVisor Sentry:</strong> User-space kernel intercepting and handling guest system calls.</li><li><strong>Seccomp Filters:</strong> Restricting the host kernel syscalls that gVisor itself can execute.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Syscall Flow: } \text{App} \to \text{gVisor Sentry (User Space)} \xrightarrow{\text{Filtered}} \text{Host Linux Kernel}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>WebAssembly (WASM) Micro-Sandboxes & Quotas</h3>
                <p>Spinning up a Linux container takes hundreds of milliseconds and requires megabytes of memory. WebAssembly (WASM) runtimes (Wasmtime, Wasmer) spin up in under 1 millisecond with memory footprints under 1 Megabyte!</p>
                <p>WASM sandboxes run compiled bytecode inside a capability-based security model: the code has zero access to files, clocks, or networks unless explicitly granted by host capabilities, backed by strict CPU cycle timeouts and RAM quotas.</p>
                <ul>
                    <li><strong>Sub-Millisecond Startup:</strong> Instantaneous sandbox initialization for serverless agent tools.</li><li><strong>Resource Quotas:</strong> Strict memory limits (e.g. 128 MB) and execution timeouts (e.g. 5 seconds).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{startup}}(\text{WASM}) < 1\text{ ms} \quad (\text{vs } 500\text{ ms for VM/Container})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Sandbox Startup Latency & Isolation Level Lab</div>
            <div class="lab-subtitle">Compare execution startup latency and memory overhead across Native, Docker, gVisor, and WebAssembly (WASM).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Isolation Technology</span><span class="ctrl-val" id="sandbox_mode_l3_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="sandbox_mode_l3" min="0" max="3" step="1" value="3" oninput="document.getElementById('sandbox_mode_l3_val').innerText = this.value + ''; updateLab_skillsengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Simultaneous Sandbox Agents</span><span class="ctrl-val" id="concurrency_l3_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="concurrency_l3" min="10" max="200" step="10" value="50" oninput="document.getElementById('concurrency_l3_val').innerText = this.value + ''; updateLab_skillsengineering_3();">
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
                <div class="ro-label">Sandbox Startup Latency</div>
                <div class="ro-val" id="boot_time_l3">0.8 ms (Instantaneous)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total Server VRAM/RAM Used</div>
                <div class="ro-val" id="ram_total_l3">45 MB (Ultra-Lightweight)</div>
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
        <div class="quiz-q-wrap" id="q-skillsengineering_l3_q1">
            <div class="quiz-q-text">Why is running untrusted agent code in a standard shared Linux container (Docker) insufficient for high-security environments?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l3_q1', 0)">A) Containers share the host Linux kernel directly, making them vulnerable to kernel-level privilege escalation and container escape exploits</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l3_q1', 1)">B) Containers only run on weekends</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l3_q1', 2)">C) Docker does not support Python</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l3_q1', 3)">D) Containers consume infinite hard drive space</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-skillsengineering_l3_q2">
            <div class="quiz-q-text">How does Google's gVisor provide stronger isolation than standard Docker?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l3_q2', 0)">A) Implements a user-space kernel (Sentry) that intercepts and virtualizes all guest system calls, shielding the host kernel</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l3_q2', 1)">B) Disconnects the server from the internet</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l3_q2', 2)">C) Encrypts all data with 1,000-character passwords</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l3_q2', 3)">D) Reboots the server after every command</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-skillsengineering_l3_q3">
            <div class="quiz-q-text">What advantage does WebAssembly (WASM) offer for lightweight agent tool execution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l3_q3', 0)">A) Sub-millisecond startup times and ultra-low (&lt;1 MB) memory footprint with capability-based security</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l3_q3', 1)">B) It increases internet bandwidth by 10x</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l3_q3', 2)">C) It converts text into spoken audio</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l3_q3', 3)">D) It works without a CPU</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Sandbox Execution & Container Isolation Engineer</h4>
            <p>Conferred for mastery of container isolation architectures, gVisor user-space kernel virtualization, and WebAssembly capability sandboxing.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsskl3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: DYNAMIC SKILL DISCOVERY & SEMANTIC SELECTION -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Dynamic Skill Discovery & Semantic Selection</div>
            <div class="level-subtitle">Tool libraries with 10,000+ skills, vector retrieval of tool schemas, two-stage routing, and parameter auto-binding.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The Large Tool Set Problem</h3>
                <p>When an agent only has 5 tools, passing all 5 JSON schemas directly into the prompt works well. But in enterprise platforms with 10,000+ internal microservice APIs, dumping all schemas into the context window consumes hundreds of thousands of tokens!</p>
                <p>Stuffing excessive tool definitions degrades model reasoning, triggers 'lost in the middle' confusion, and causes massive token billing. The system must select only the top 3 to 5 relevant tools dynamically.</p>
                <ul>
                    <li><strong>Context Saturation:</strong> Thousands of tool schemas consume the entire context window.</li><li><strong>Tool Confusion:</strong> Excessive overlapping descriptions trigger incorrect tool selection.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Total Prompt Tokens} = T_{\text{system}} + \sum_{i=1}^{M} T_{\text{schema}}(i) \gg W_{\max} \quad (M \ge 1000)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Vector Retrieval of Tool Signatures</h3>
                <p>Every tool is indexed in a vector store using a dense semantic description: its name, purpose, input arguments, and example user intents. At query time, the user's task is embedded into vector space.</p>
                <p>A $k$-Nearest Neighbor vector search retrieves the top-$k$ most relevant tools ($k \approx 3$ to 5). Only those selected schemas are dynamically injected into the active prompt context, shrinking token overhead by 99%!</p>
                <ul>
                    <li><strong>Tool Registry Index:</strong> Dense vector embedding of tool descriptions and use-case examples.</li><li><strong>Dynamic Context Injection:</strong> Loading schemas on-demand only when relevant to the active user step.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{S}_{\text{active}} = \text{Top-}k_{\text{kNN}}\left(\text{Embed}(\text{UserTask}), \{\text{Embed}(\text{Tool}_i)\}_{i=1}^M\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Two-Stage Tool Router & Parameter Binding</h3>
                <p>For mission-critical reliability, two-stage routers decouple tool selection from argument generation. Stage 1: A lightweight classification model or semantic router identifies the required tool name.</p>
                <p>Stage 2: The system retrieves the full schema for that single chosen tool, and a specialized prompt extracts and binds the required parameters from conversation history with near-zero error.</p>
                <ul>
                    <li><strong>Stage 1 (Routing):</strong> Fast semantic selection of tool name from catalog.</li><li><strong>Stage 2 (Binding):</strong> High-precision schema-constrained argument extraction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{UserTask} \xrightarrow{\text{Stage 1: Router}} \text{Tool}^* \xrightarrow{\text{Stage 2: Schema}} \text{Valid Tool Call Payload}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Dynamic Tool Retrieval & Context Savings Lab</div>
            <div class="lab-subtitle">Calculate prompt token reduction achieved by dynamically retrieving top-$k$ tools from a catalog of 5,000 skills.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Total Tool Catalog Size</span><span class="ctrl-val" id="catalog_m_l4_val">2000</span></div>
                    <input type="range" class="ctrl-slider" id="catalog_m_l4" min="100" max="5000" step="100" value="2000" oninput="document.getElementById('catalog_m_l4_val').innerText = this.value + ''; updateLab_skillsengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Retrieved Top-$k$ Tools</span><span class="ctrl-val" id="top_k_l4_val">4</span></div>
                    <input type="range" class="ctrl-slider" id="top_k_l4" min="2" max="10" step="1" value="4" oninput="document.getElementById('top_k_l4_val').innerText = this.value + ''; updateLab_skillsengineering_4();">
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
                <div class="ro-label">Static Prompt Tokens (All Schemas)</div>
                <div class="ro-val" id="static_tokens_l4">300,000 tokens (OOM)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dynamic Retrieved Tokens</div>
                <div class="ro-val" id="dynamic_tokens_l4">600 tokens (99.8% saved)</div>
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
        <div class="quiz-q-wrap" id="q-skillsengineering_l4_q1">
            <div class="quiz-q-text">Why is dumping 2,000 tool schemas directly into an agent's prompt context unacceptable in production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l4_q1', 0)">A) Consumes hundreds of thousands of tokens, causes attention confusion, and slows down inference latency</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l4_q1', 1)">B) It melts the computer's motherboard</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l4_q1', 2)">C) Python cannot print more than 10 lines of text</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l4_q1', 3)">D) It violates database copyright rules</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-skillsengineering_l4_q2">
            <div class="quiz-q-text">How does Dynamic Tool Retrieval resolve the large tool set problem?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l4_q2', 0)">A) Indexes tool descriptions in a vector database and retrieves only the top 3–5 relevant tools for the active user query</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l4_q2', 1)">B) Deletes all tools except the first three</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l4_q2', 2)">C) Combines all tools into one single function</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l4_q2', 3)">D) Asks the user to type the tool's source code</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-skillsengineering_l4_q3">
            <div class="quiz-q-text">What is the primary benefit of a Two-Stage Tool Router?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l4_q3', 0)">A) Decouples tool selection from argument binding, boosting accuracy and preventing hallucinated parameters</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l4_q3', 1)">B) Runs the tool twice to check the answer</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l4_q3', 2)">C) Requires two separate user passwords</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l4_q3', 3)">D) Translates the tool call into French</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Dynamic Skill Discovery & Semantic Routing Architect</h4>
            <p>Conferred for expertise in large-scale tool indexing, vector-based schema retrieval, two-stage routing architectures, and parameter auto-binding.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsskl4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: HIERARCHICAL SKILL COMPOSITION & DAGS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Hierarchical Skill Composition & DAGs</div>
            <div class="level-subtitle">Chaining primitive skills into composite workflows, Directed Acyclic Graph (DAG) task execution, parallel fan-out, and state propagation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Skill Composition & Abstraction Hierarchies</h3>
                <p>Real-world engineering challenges cannot be solved by a single tool invocation. Designing a microchip or analyzing a genomics sample requires coordinating dozens of individual operations.</p>
                <p>Hierarchical Skill Composition encapsulates low-level atomic tools (e.g. <code>read_file</code>, <code>git_commit</code>, <code>compile_code</code>) into high-level composite skills (e.g. <code>deploy_feature</code> or <code>synthesize_floorplan</code>), abstracting complexity and providing clean interfaces.</p>
                <ul>
                    <li><strong>Atomic Tool:</strong> Single-action primitive (e.g. HTTP GET or SQL query).</li><li><strong>Composite Skill:</strong> High-level orchestration chaining multiple atomic tools with error handling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Skill}_{\text{composite}}(X) = \text{Tool}_3\Big(\text{Tool}_2\big(\text{Tool}_1(X)\big)\Big)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Directed Acyclic Graph (DAG) Task Orchestration</h3>
                <p>Sequential step-by-step execution is slow when independent sub-tasks can be executed in parallel. Task orchestrators model composite skills as Directed Acyclic Graphs (DAGs), where nodes are skill steps and edges represent data dependencies.</p>
                <p>Independent tasks (e.g. fetching telemetry from 5 distinct sensors) execute concurrently in parallel worker threads, synchronizing at join nodes before downstream synthesis.</p>
                <ul>
                    <li><strong>Topological Sorting:</strong> Determining valid linear execution orders for dependent DAG nodes.</li><li><strong>Parallel Fan-Out / Fan-In:</strong> Launching concurrent tool runs and aggregating results.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Execution Time} = \sum_{v \in \text{Critical Path}} T(v) \ll \sum_{v \in V} T(v) \quad (\text{Parallel Speedup})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>State Passing & Memory Channels</h3>
                <p>When tools execute inside isolated sandboxes, passing intermediate multi-gigabyte outputs (like compiled binaries or video renders) back through the LLM context window exhausts token limits.</p>
                <p>Advanced DAG runtimes use external Artifact Storage Channels: tools write heavy artifacts to shared blob storage (S3/NVMe) and pass lightweight cryptographic handles or file paths forward across DAG edges.</p>
                <ul>
                    <li><strong>Artifact Handles:</strong> Passing URI pointers rather than raw data payloads through the prompt.</li><li><strong>State Isolation:</strong> Preserving clean context memory while processing gigabytes of intermediate data.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Edge Payload} = \langle \text{Status: OK}, \ \text{ArtifactURI: 's3://builds/chip\_layout.gds'}, \ \text{Size: 4.2GB} \rangle$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">DAG Skill Execution Critical Path Simulator</div>
            <div class="lab-subtitle">Simulate parallel fan-out speedup across a 6-node skill DAG compared to sequential execution.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Parallel Sub-tasks</span><span class="ctrl-val" id="subtasks_n_l5_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="subtasks_n_l5" min="2" max="10" step="1" value="5" oninput="document.getElementById('subtasks_n_l5_val').innerText = this.value + ''; updateLab_skillsengineering_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Per-Task Latency (Seconds)</span><span class="ctrl-val" id="task_time_l5_val">4</span></div>
                    <input type="range" class="ctrl-slider" id="task_time_l5" min="1" max="10" step="1" value="4" oninput="document.getElementById('task_time_l5_val').innerText = this.value + ''; updateLab_skillsengineering_5();">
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
                <div class="ro-label">Sequential Execution Time</div>
                <div class="ro-val" id="seq_time_l5">20.0 seconds</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Parallel DAG Critical Path Time</div>
                <div class="ro-val" id="par_time_l5">4.2 seconds (4.8x faster)</div>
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
        <div class="quiz-q-wrap" id="q-skillsengineering_l5_q1">
            <div class="quiz-q-text">Why is Directed Acyclic Graph (DAG) orchestration preferred over sequential execution for complex multi-tool skills?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l5_q1', 0)">A) Enables independent sub-tasks to run concurrently in parallel, drastically reducing overall critical-path latency</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l5_q1', 1)">B) It eliminates the need for computer memory</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l5_q1', 2)">C) It turns the program into a video game</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l5_q1', 3)">D) It prevents tools from using internet connections</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-skillsengineering_l5_q2">
            <div class="quiz-q-text">How should heavy intermediate tool outputs (like a 2 GB circuit layout file) be passed between composite skills?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l5_q2', 0)">A) Store the heavy file in shared blob storage and pass a lightweight URI handle across DAG edges</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l5_q2', 1)">B) Paste the 2 GB file directly into the LLM prompt as text</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l5_q2', 2)">C) Print the file onto paper and scan it</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l5_q2', 3)">D) Delete the file immediately</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-skillsengineering_l5_q3">
            <div class="quiz-q-text">What is 'Topological Sorting' in DAG task execution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l5_q3', 0)">A) An ordering of graph nodes such that every dependency arrow points strictly from earlier tasks to later tasks</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l5_q3', 1)">B) Sorting files alphabetically by name</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l5_q3', 2)">C) Arranging computer screens by size</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l5_q3', 3)">D) Coloring nodes in red and green</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Hierarchical Skill Composition & DAG Architect</h4>
            <p>Conferred for mastery of composite skill abstractions, parallel DAG task scheduling, critical path optimization, and artifact channel piping.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsskl5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: SELF-CORRECTION & REFLEXIVE SKILL REPAIR -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Self-Correction & Reflexive Skill Repair</div>
            <div class="level-subtitle">Traceback analysis, automated test generation, syntax validation, self-repair prompting, and unit-tested skill registries.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Traceback Analysis & Root-Cause Diagnosis</h3>
                <p>When an agent writes or executes code that crashes with a Python traceback or compilation error, naive systems halt. Reflexive systems capture standard error (<code>stderr</code>) streams and feed them back to the model as diagnostic observations.</p>
                <p>The agent parses the stack trace, identifies the offending line number and exception type (e.g. <code>KeyError: 'temperature'</code> or <code>TypeError: cannot unpack non-iterable</code>), and analyzes the root cause before attempting a patch.</p>
                <ul>
                    <li><strong>Stderr Capture:</strong> Routing compiler and runtime exception traces directly back into agent context.</li><li><strong>Exception Disambiguation:</strong> Distinguishing syntax errors from logic bugs or external environment outages.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Diagnostic Loop} = \text{ToolCrash}(\text{Traceback}) \xrightarrow{\text{Reflect}} \text{RootCause}(\text{File}, \text{Line}, \text{ErrorType})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Automated Unit Test Synthesis</h3>
                <p>How does an agent know its generated skill works reliably before deploying it into production? It writes its own test suite! In Test-Driven Skill Development, the agent generates 3 to 5 pytest unit tests covering happy paths and corner cases.</p>
                <p>The new skill code is executed against these tests inside the sandbox. Only if 100% of unit tests pass is the skill committed to the verified skill registry.</p>
                <ul>
                    <li><strong>Self-Generated Unit Tests:</strong> Synthesizing synthetic test inputs and expected assertions.</li><li><strong>Test-Driven Verification:</strong> Requiring test suites to pass before code can be executed in production.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Verified Skill} \iff \text{pytest}(\text{GeneratedCode}, \text{GeneratedTests}) == \text{SUCCESS (0)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Reflexive Patching Loops</h3>
                <p>When tests fail, the agent enters a Reflexive Patch Loop (capped at $M \approx 3$ to 5 iterations). Rather than rewriting the whole file from scratch, it generates targeted diff patches or modifications.</p>
                <p>This iterative debugging loop mirrors human software engineering: Write $\to$ Test $\to$ Read Traceback $\to$ Patch $\to$ Verify, achieving over 90% autonomous resolution for coding and tool errors.</p>
                <ul>
                    <li><strong>Iterative Diff Patching:</strong> Applying precise code replacements to resolve failing assertions.</li><li><strong>Loop Termination Guard:</strong> Halting if errors persist after 5 iterations to request human intervention.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Patch}_{t+1} = \text{LLM}(\text{Code}_t, \text{TestFailureLogs}_t) \xrightarrow{\text{Apply}} \text{Code}_{t+1}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Reflexive Traceback Debugging & Self-Repair Lab</div>
            <div class="lab-subtitle">Simulate automated self-correction cycles resolving runtime exceptions across test iterations.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Simulated Runtime Exception</span><span class="ctrl-val" id="err_type_l6_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="err_type_l6" min="0" max="2" step="1" value="1" oninput="document.getElementById('err_type_l6_val').innerText = this.value + ''; updateLab_skillsengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Max Repair Iterations ($M$)</span><span class="ctrl-val" id="max_attempts_l6_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="max_attempts_l6" min="1" max="5" step="1" value="3" oninput="document.getElementById('max_attempts_l6_val').innerText = this.value + ''; updateLab_skillsengineering_6();">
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
                <div class="ro-label">Self-Repair Outcome</div>
                <div class="ro-val" id="repair_status_l6">Resolved on Attempt #2 (100% Tests Pass)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Applied Corrective Action</div>
                <div class="ro-val" id="patch_action_l6">Fixed Off-By-One Index in Loop</div>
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
        <div class="quiz-q-wrap" id="q-skillsengineering_l6_q1">
            <div class="quiz-q-text">How do reflexive agents utilize compiler tracebacks and stderr streams?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l6_q1', 0)">A) They feed the error traceback back into the context window as a diagnostic clue to identify and patch the bug</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l6_q1', 1)">B) They delete the operating system</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l6_q1', 2)">C) They hide the error from the user</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l6_q1', 3)">D) They turn off the server</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-skillsengineering_l6_q2">
            <div class="quiz-q-text">Why is generating automated unit tests crucial when an agent writes a new skill?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l6_q2', 0)">A) It verifies the skill functions correctly and satisfies boundary conditions before registering it into production</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l6_q2', 1)">B) It makes code run 10 times slower</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l6_q2', 2)">C) It increases the price of electricity</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l6_q2', 3)">D) It converts Python into HTML</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-skillsengineering_l6_q3">
            <div class="quiz-q-text">Why must reflexive repair loops have a hard iteration cap (e.g. max 5 attempts)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l6_q3', 0)">A) To prevent runaway infinite execution loops and billing spikes if an unresolvable error occurs</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l6_q3', 1)">B) Because computers cannot count higher than 5</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l6_q3', 2)">C) It is required by the CPU clock</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l6_q3', 3)">D) To make the screen turn off</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Reflexive Skill Repair & Automated Testing Scientist</h4>
            <p>Conferred for advanced research mastery of traceback diagnostic parsing, test-driven skill synthesis, and autonomous reflexive patch loops.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsskl6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS SKILL EVOLUTION & LIFELONG LEARNING -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Autonomous Skill Evolution & Lifelong Learning</div>
            <div class="level-subtitle">Voyager lifelong learning framework, skill vector registries, automatic curriculum synthesis, and meta-agent self-evolution.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>The Voyager Paradigm: Lifelong Skill Accumulation</h3>
                <p>Traditional AI agents start from scratch on every run, repeating the same mistakes. Wang et al. (2023) introduced Voyager, the first autonomous lifelong learning agent (demonstrated in Minecraft).</p>
                <p>Voyager accumulates an ever-expanding library of verified executable skills stored as Python programs. Once a new skill is mastered (e.g. <code>craft_wooden_pickaxe</code>), it is committed to a persistent Skill Library and retrieved to solve increasingly complex downstream quests.</p>
                <ul>
                    <li><strong>Persistent Skill Library:</strong> Permanent vector database storing verified, modular skill programs.</li><li><strong>Lifelong Accumulation:</strong> New skills build upon existing mastered skills in an ascending curriculum.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{S}_{t+1} = \mathcal{S}_t \cup \{\text{Skill}_{\text{new}} \mid \text{Verify}(\text{Skill}_{\text{new}}) == \text{True}\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Automatic Curriculum Synthesis</h3>
                <p>How does an agent decide what skill to learn next without human prompts? The Automatic Curriculum Engine analyzes the agent's current inventory, world state, and mastered skills.</p>
                <p>It proposes goals that are neither too easy (already mastered) nor impossibly hard (missing prerequisite tools), optimizing the Zone of Proximal Development to maximize learning velocity and environmental exploration.</p>
                <ul>
                    <li><strong>Zone of Proximal Development:</strong> Proposing challenges that just exceed current capabilities.</li><li><strong>Curriculum Engine:</strong> Autonomous goal generator driving continuous exploratory learning.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Goal}^* = \arg\max_{g \in \mathcal{G}} \Big[ \text{Novelty}(g) \times P(\text{Feasible}(g) \mid \mathcal{S}_{\text{current}}) \Big]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Meta-Skills & Self-Evolving Tool Registries</h3>
                <p>At the frontier of autonomous engineering, Meta-Skills allow agents to design, compile, test, and register tools for other subordinate agents in real time. When an agent foundry encounters an unhandled API or protocol, a meta-agent synthesizes an adapter tool dynamically.</p>
                <p>The new tool is indexed, sandboxed, and published to an enterprise skill registry, continuously expanding the collective intelligence of the agent ecosystem.</p>
                <ul>
                    <li><strong>Meta-Tool Synthesis:</strong> An agent writing code that creates new tools for other agents.</li><li><strong>Autonomous Ecosystem Evolution:</strong> Continuous collaborative expansion of machine capability without human intervention.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Agent}_{\text{Meta}} \to \text{SynthesizeTool}(\text{NewAPI}) \to \text{PublishToRegistry}(\mathcal{R}_{\text{enterprise}})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Voyager Lifelong Skill Library Growth Lab</div>
            <div class="lab-subtitle">Simulate exponential capability expansion as an autonomous agent accumulates verified modular skills.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Accumulated Verified Skills</span><span class="ctrl-val" id="learned_skills_l7_val">35</span></div>
                    <input type="range" class="ctrl-slider" id="learned_skills_l7" min="5" max="100" step="5" value="35" oninput="document.getElementById('learned_skills_l7_val').innerText = this.value + ''; updateLab_skillsengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Skill Reusability Index</span><span class="ctrl-val" id="reuse_factor_l7_val">2.5</span></div>
                    <input type="range" class="ctrl-slider" id="reuse_factor_l7" min="1.5" max="4.0" step="0.5" value="2.5" oninput="document.getElementById('reuse_factor_l7_val').innerText = this.value + ''; updateLab_skillsengineering_7();">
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
                <div class="ro-label">Solvable Complex Quests</div>
                <div class="ro-val" id="solvable_tasks_l7">1,420 Combinatorial Tasks</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Autonomous Capability Tier</div>
                <div class="ro-val" id="agent_iq_l7">Tier 4 (Advanced Autonomous Craftsman)</div>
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
        <div class="quiz-q-wrap" id="q-skillsengineering_l7_q1">
            <div class="quiz-q-text">What fundamental breakthrough did the Voyager framework introduce for autonomous AI agents?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l7_q1', 0)">A) Lifelong skill accumulation: storing verified code programs in an evolving library to bootstrap increasingly complex tasks</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l7_q1', 1)">B) Running on a spaceship</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l7_q1', 2)">C) Deleting all video games</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l7_q1', 3)">D) Using an analog telephone line</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-skillsengineering_l7_q2">
            <div class="quiz-q-text">How does the Automatic Curriculum Engine guide an autonomous agent's learning journey?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l7_q2', 0)">A) Proposes achievable yet novel goals within the agent's zone of proximal development based on its current inventory and skills</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l7_q2', 1)">B) Prints out school textbooks</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l7_q2', 2)">C) Gives the agent a grade from A to F</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l7_q2', 3)">D) Forces the agent to repeat the first step forever</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-skillsengineering_l7_q3">
            <div class="quiz-q-text">What is a 'Meta-Skill' in advanced multi-agent foundries?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l7_q3', 0)">A) An agent capability that autonomously designs, tests, and publishes new tools for other agents to use</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l7_q3', 1)">B) A skill that costs double the money</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l7_q3', 2)">C) A tool that works only on Facebook</button>                <button class="quiz-option" onclick="checkQuiz('skillsengineering_l7_q3', 3)">D) A tool that never finishes executing</button>
            </div>
            <div class="quiz-explanation" id="exp-skillsengineering_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Agentic Skills & Tool Orchestration Fellow</h4>
            <p>Conferred for lifetime visionary leadership in agentic skills engineering: from JSON Schema tool contracts and gVisor sandboxes to dynamic vector skill discovery, reflexive patch loops, and Voyager-style autonomous skill evolution.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsskl7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Agentic Skills & Tool Orchestration Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-SKL-L1-00000000-VERIFIED</div>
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
    "skillsengineering_l1_q1": {
        "correct": 0,
        "exp": "Agents combine reasoning with actionable tools, allowing them to query databases, run code, and execute external tasks."
    },
    "skillsengineering_l1_q2": {
        "correct": 0,
        "exp": "Sandboxes quarantine execution, ensuring that rogue actions or errors cannot compromise the host system or private files."
    },
    "skillsengineering_l1_q3": {
        "correct": 0,
        "exp": "Parameters are the typed input variables required by a tool to perform its specified operation."
    },
    "skillsengineering_l2_q1": {
        "correct": 0,
        "exp": "JSON Schema provides a formal mathematical grammar of allowed arguments, enabling deterministic tool parsing and validation."
    },
    "skillsengineering_l2_q2": {
        "correct": 0,
        "exp": "Structured error messages with actionable hints allow the agent's reasoning loop to self-diagnose and correct the mistake on the next turn."
    },
    "skillsengineering_l2_q3": {
        "correct": 0,
        "exp": "Enum schemas restrict inputs to a closed whitelist of permitted choices (e.g. ['read', 'write', 'append'])."
    },
    "skillsengineering_l3_q1": {
        "correct": 0,
        "exp": "Because containerized processes share the host kernel, any unpatched kernel vulnerability can be exploited to escape container boundaries onto the host."
    },
    "skillsengineering_l3_q2": {
        "correct": 0,
        "exp": "gVisor acts as an intermediary user-space kernel that handles system calls internally, preventing direct interaction with the host kernel."
    },
    "skillsengineering_l3_q3": {
        "correct": 0,
        "exp": "WASM micro-sandboxes spin up in less than a millisecond with tiny memory footprints, making them ideal for high-throughput serverless tool invocations."
    },
    "skillsengineering_l4_q1": {
        "correct": 0,
        "exp": "Stuffing thousands of tool schemas into context consumes vast token budgets, slows prefill latency, and increases hallucinated tool selections."
    },
    "skillsengineering_l4_q2": {
        "correct": 0,
        "exp": "Dynamic retrieval searches the tool registry using vector similarity, injecting only the few necessary schemas on demand."
    },
    "skillsengineering_l4_q3": {
        "correct": 0,
        "exp": "A two-stage pipeline first determines which tool is needed, then focuses model compute purely on extracting valid arguments for that single schema."
    },
    "skillsengineering_l5_q1": {
        "correct": 0,
        "exp": "DAG orchestration identifies independent tasks and executes them in parallel, bounding execution time strictly to the critical dependency path."
    },
    "skillsengineering_l5_q2": {
        "correct": 0,
        "exp": "Passing lightweight storage URIs prevents context window exhaustion while allowing downstream tools to access massive datasets directly."
    },
    "skillsengineering_l5_q3": {
        "correct": 0,
        "exp": "Topological sorting establishes a valid execution sequence that guarantees all prerequisites for a task are completed before that task runs."
    },
    "skillsengineering_l6_q1": {
        "correct": 0,
        "exp": "Reflexive agents parse the stack trace and error message, using it as cognitive feedback to diagnose and repair code autonomously."
    },
    "skillsengineering_l6_q2": {
        "correct": 0,
        "exp": "Automated unit tests establish verifiable ground-truth pass/fail criteria, ensuring newly generated code is reliable before deployment."
    },
    "skillsengineering_l6_q3": {
        "correct": 0,
        "exp": "Hard iteration limits bound computational expenditure and signal when a problem requires human escalation rather than endless retrying."
    },
    "skillsengineering_l7_q1": {
        "correct": 0,
        "exp": "Voyager introduced lifelong learning by accumulating verified executable skill programs into an indexed library, reusing them to master advanced quests."
    },
    "skillsengineering_l7_q2": {
        "correct": 0,
        "exp": "The curriculum engine generates goals that balance novelty with feasibility, maximizing learning velocity without overwhelming the agent."
    },
    "skillsengineering_l7_q3": {
        "correct": 0,
        "exp": "Meta-skills empower agents to synthesize, verify, and register new tools dynamically, continuously evolving the capability of the entire agent collective."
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
        "title": "Junior Tool Engineering Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for foundational competence in tool abstractions, input parameter binding, and sandboxed execution safety."
    },
    "2": {
        "title": "Tool Contracts & Schema Validation Specialist",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for competence in JSON Schema parameter validation, type-safe API contracts, and structured error recovery architectures."
    },
    "3": {
        "title": "Sandbox Execution & Container Isolation Engineer",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of container isolation architectures, gVisor user-space kernel virtualization, and WebAssembly capability sandboxing."
    },
    "4": {
        "title": "Dynamic Skill Discovery & Semantic Routing Architect",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for expertise in large-scale tool indexing, vector-based schema retrieval, two-stage routing architectures, and parameter auto-binding."
    },
    "5": {
        "title": "Hierarchical Skill Composition & DAG Architect",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of composite skill abstractions, parallel DAG task scheduling, critical path optimization, and artifact channel piping."
    },
    "6": {
        "title": "Reflexive Skill Repair & Automated Testing Scientist",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for advanced research mastery of traceback diagnostic parsing, test-driven skill synthesis, and autonomous reflexive patch loops."
    },
    "7": {
        "title": "Distinguished Agentic Skills & Tool Orchestration Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime visionary leadership in agentic skills engineering: from JSON Schema tool contracts and gVisor sandboxes to dynamic vector skill discovery, reflexive patch loops, and Voyager-style autonomous skill evolution."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsskl' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-SKL-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_skillsengineering_1() {

                        const a = parseFloat(document.getElementById('arg_a_l1').value);
                        const b = parseFloat(document.getElementById('arg_b_l1').value);
                        const res = a * b;
                        document.getElementById('tool_call_l1').textContent = 'multiply(a=' + a + ', b=' + b + ')';
                        document.getElementById('tool_res_l1').textContent = res + ' (Execution Success)';
                    
}
function updateLab_skillsengineering_2() {

                        const t = parseFloat(document.getElementById('param_type_l2').value);
                        const v = parseFloat(document.getElementById('range_val_l2').value);
                        let res = '';
                        let ready = '';
                        if (t === 0) { // Valid Integer
                            if (v >= 0 && v <= 100) {
                                res = 'PASSED (Valid Integer)';
                                ready = 'Dispatched to Sandbox';
                            } else {
                                res = 'FAILED: Out of Range [0, 100]';
                                ready = 'Execution Blocked (Schema Violation)';
                            }
                        } else if (t === 1) { // String passed instead of int
                            res = 'FAILED: Expected integer, got string';
                            ready = 'Execution Blocked (Type Error)';
                        } else { // Null passed
                            res = 'FAILED: Required field missing';
                            ready = 'Execution Blocked (Missing Field)';
                        }
                        document.getElementById('schema_val_l2').textContent = res;
                        document.getElementById('exec_ready_l2').textContent = ready;
                    
}
function updateLab_skillsengineering_3() {

                        const m = parseFloat(document.getElementById('sandbox_mode_l3').value);
                        const c = parseFloat(document.getElementById('concurrency_l3').value);
                        let boot = '';
                        let ram = '';
                        if (m === 0) { // Native (No Isolation)
                            boot = '0.1 ms (Zero Security)';
                            ram = (c * 2) + ' MB (Unsafe)';
                        } else if (m === 1) { // Docker
                            boot = '350 ms (Container Boot)';
                            ram = (c * 40) + ' MB (Heavy)';
                        } else if (m === 2) { // gVisor
                            boot = '480 ms (Virtual Kernel)';
                            ram = (c * 65) + ' MB (High Security)';
                        } else { // WASM
                            boot = '0.8 ms (Instantaneous)';
                            ram = Math.round(c * 0.9) + ' MB (Ultra-Lightweight)';
                        }
                        document.getElementById('boot_time_l3').textContent = boot;
                        document.getElementById('ram_total_l3').textContent = ram;
                    
}
function updateLab_skillsengineering_4() {

                        const m = parseFloat(document.getElementById('catalog_m_l4').value);
                        const k = parseFloat(document.getElementById('top_k_l4').value);
                        // 150 tokens per tool schema average
                        const static_tok = m * 150;
                        const dyn_tok = k * 150;
                        const saved_pct = (((static_tok - dyn_tok) / static_tok) * 100).toFixed(1);
                        document.getElementById('static_tokens_l4').textContent = static_tok.toLocaleString() + ' tokens (OOM)';
                        document.getElementById('dynamic_tokens_l4').textContent = dyn_tok + ' tokens (' + saved_pct + '% saved)';
                    
}
function updateLab_skillsengineering_5() {

                        const n = parseFloat(document.getElementById('subtasks_n_l5').value);
                        const t = parseFloat(document.getElementById('task_time_l5').value);
                        const seq = (n * t).toFixed(1);
                        // Parallel: max individual task + 0.2s coordination overhead
                        const par = (t + 0.2).toFixed(1);
                        const speedup = (seq / par).toFixed(1);
                        document.getElementById('seq_time_l5').textContent = seq + ' seconds';
                        document.getElementById('par_time_l5').textContent = par + ' seconds (' + speedup + 'x faster)';
                    
}
function updateLab_skillsengineering_6() {

                        const err = parseFloat(document.getElementById('err_type_l6').value);
                        const m = parseFloat(document.getElementById('max_attempts_l6').value);
                        let status = '';
                        let act = '';
                        if (err === 0) { // Syntax Error
                            status = 'Resolved on Attempt #1 (Syntax Fixed)';
                            act = 'Added missing closing parenthesis';
                        } else if (err === 1) { // Off-by-one
                            status = m >= 2 ? 'Resolved on Attempt #2 (100% Tests Pass)' : 'Failed: Reached iteration limit';
                            act = 'Fixed array slice bounds [0:N]';
                        } else { // Missing Import
                            status = 'Resolved on Attempt #1 (Import Added)';
                            act = 'Imported required typing library';
                        }
                        document.getElementById('repair_status_l6').textContent = status;
                        document.getElementById('patch_action_l6').textContent = act;
                    
}
function updateLab_skillsengineering_7() {

                        const s = parseFloat(document.getElementById('learned_skills_l7').value);
                        const r = parseFloat(document.getElementById('reuse_factor_l7').value);
                        // Combinatorial task expansion: s^r
                        const tasks = Math.round(Math.pow(s, r * 0.7));
                        let tier = 'Tier 1 (Novice Explorer)';
                        if (s >= 50) tier = 'Tier 5 (Master Autonomous Architect)';
                        else if (s >= 30) tier = 'Tier 4 (Advanced Autonomous Craftsman)';
                        else if (s >= 15) tier = 'Tier 3 (Competent Tool-User)';
                        else if (s >= 8) tier = 'Tier 2 (Apprentice)';
                        document.getElementById('solvable_tasks_l7').textContent = tasks.toLocaleString() + ' Combinatorial Tasks';
                        document.getElementById('agent_iq_l7').textContent = tier;
                    
}

// Initial setup on load
document.addEventListener('DOMContentLoaded', function() {
    renderMath();
    window.addEventListener('load', renderMath);
    var mathRetries = 0;
    var mathInterval = setInterval(function() {
        mathRetries++;
        if (typeof katex !== 'undefined' || mathRetries > 40) {
            renderMath();
            if (typeof katex !== 'undefined' || mathRetries > 40) {
                clearInterval(mathInterval);
            }
        }
    }, 150);
    updateLab_skillsengineering_1();
    updateLab_skillsengineering_2();
    updateLab_skillsengineering_3();
    updateLab_skillsengineering_4();
    updateLab_skillsengineering_5();
    updateLab_skillsengineering_6();
    updateLab_skillsengineering_7();
    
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
