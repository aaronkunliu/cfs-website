<?php
// CFS Memory Engineering
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Memory Engineering | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Memory Engineering: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The complete engineering of electronic and cognitive information retention: nanoscale 6T SRAM caches, high-density 1T1C DRAM refresh physics, Through-Silicon-Via (TSV) 3D HBM3e stacks, disaggregated CXL.mem pools, semantic vector memory, and agentic multi-tier cognitive hierarchies.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/memoryengineering.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Memory Engineering | CFS Masterclasses">
    <meta property="og:description" content="The complete engineering of electronic and cognitive information retention: nanoscale 6T SRAM caches, high-density 1T1C DRAM refresh physics, Through-Silicon-Via (TSV) 3D HBM3e stacks, disaggregated CXL.mem pools, semantic vector memory, and agentic multi-tier cognitive hierarchies.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/memoryengineering.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php" style="color: #76b900; font-weight: 700;">Memory <span class="univ-badge">Active</span></a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From 6T SRAM Bitcells & 3D HBM3e Stacks to CXL Memory Pooling & Cognitive Episodic Systems
    </div>
    <h1>Memory Engineering</h1>
    <p>The complete engineering of electronic and cognitive information retention: nanoscale 6T SRAM caches, high-density 1T1C DRAM refresh physics, Through-Silicon-Via (TSV) 3D HBM3e stacks, disaggregated CXL.mem pools, semantic vector memory, and agentic multi-tier cognitive hierarchies.</p>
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

<!-- LEVEL 1: THE BRAIN OF THE COMPUTER -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Brain of the Computer</div>
            <div class="level-subtitle">Discover how computers hold thoughts in fast working memory, how files sleep safely on hard drives, and how memory makes smart machines possible.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Short-Term Memory vs Long-Term Memory</h3>
                <p>Just like you have a working memory to remember a phone number for 10 seconds, and a long-term memory to remember your birthday, computers have two main kinds of memory!</p>
                <p>RAM (Random Access Memory) is super-fast working memory: the moment the computer turns off, everything in RAM disappears! Hard drives and flash drives are permanent storage, keeping your photos and games safe even without electricity.</p>
                <ul>
                    <li><strong>Volatile Memory (RAM):</strong> Super-fast storage that requires constant electric power to hold data.</li><li><strong>Non-Volatile Storage (SSD/Flash):</strong> Permanent storage retaining data even when completely powered down.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Storage Hierarchy: } \text{Fast/Volatile (RAM)} \longleftrightarrow \text{Permanent/Non-Volatile (SSD)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Memory Addresses and Mailboxes</h3>
                <p>Think of memory as a gigantic street of millions of tiny blue mailboxes. Every mailbox has its own unique house number called a Memory Address.</p>
                <p>When the computer processor wants to read a number, it doesn't search through every box: it sends a request directly to Mailbox Number 1,048,576 and grabs the value in a billionth of a second!</p>
                <ul>
                    <li><strong>Memory Address:</strong> Unique numeric identifier for a specific byte of storage.</li><li><strong>Random Access:</strong> Any address can be reached in the exact same amount of time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Value} = \text{Read}(\text{Address } 0x004F2A10)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Bytes, Kilobytes, and Gigabytes</h3>
                <p>One byte holds one letter, like 'A'. A Kilobyte (KB) is about 1,000 letters—enough for a short story! A Megabyte (MB) holds a whole book. A Gigabyte (GB) holds a full movie.</p>
                <p>A modern computer has 16 to 64 Gigabytes of fast RAM, holding billions of letters and numbers ready for the processor to use instantly!</p>
                <ul>
                    <li><strong>Byte:</strong> 8 bits of data.</li><li><strong>Gigabyte (GB):</strong> 1 billion bytes of storage capacity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$1\text{ GB} = 1024\text{ MB} = 1024^2\text{ KB} = 1024^3\text{ Bytes}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Memory Capacity & Scale Explorer</div>
            <div class="lab-subtitle">Convert data quantities between Bytes, Megabytes, and Gigabytes to calculate photo and text capacity.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RAM Capacity (Gigabytes)</span><span class="ctrl-val" id="mem_gb_l1_val">16</span></div>
                    <input type="range" class="ctrl-slider" id="mem_gb_l1" min="2" max="64" step="2" value="16" oninput="document.getElementById('mem_gb_l1_val').innerText = this.value + ''; updateLab_memoryengineering_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Average Photo Size (MB)</span><span class="ctrl-val" id="photo_mb_l1_val">4</span></div>
                    <input type="range" class="ctrl-slider" id="photo_mb_l1" min="1" max="10" step="1" value="4" oninput="document.getElementById('photo_mb_l1_val').innerText = this.value + ''; updateLab_memoryengineering_1();">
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
                <div class="ro-label">Total Bytes Available</div>
                <div class="ro-val" id="total_bytes_l1">17,179,869,184 Bytes</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Simultaneous Photos in RAM</div>
                <div class="ro-val" id="photos_held_l1">4,096 Photos</div>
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
        <div class="quiz-q-wrap" id="q-memoryengineering_l1_q1">
            <div class="quiz-q-text">What happens to the data stored inside volatile RAM when the computer is shut down?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l1_q1', 0)">A) It completely disappears because volatile memory requires continuous electric power</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l1_q1', 1)">B) It is printed out onto paper</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l1_q1', 2)">C) It is automatically sent to the cloud</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l1_q1', 3)">D) It stays in RAM forever</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memoryengineering_l1_q2">
            <div class="quiz-q-text">What does 'Random Access' mean in Random Access Memory (RAM)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l1_q2', 0)">A) Any memory location can be accessed directly in the same amount of time, without scanning sequentially</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l1_q2', 1)">B) The computer randomly forgets things</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l1_q2', 2)">C) Data is saved in random orders every time</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l1_q2', 3)">D) The user's password changes randomly</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memoryengineering_l1_q3">
            <div class="quiz-q-text">How many Megabytes are in 1 Gigabyte (binary convention)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l1_q3', 0)">A) 1,024 MB</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l1_q3', 1)">B) 100 MB</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l1_q3', 2)">C) 10,000 MB</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l1_q3', 3)">D) 500 MB</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Memory Foundations Certificate</h4>
            <p>Conferred for foundational competence in volatile vs non-volatile storage, memory address concepts, and capacity unit scaling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmem1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: SRAM, DRAM & REFRESH CYCLES -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">SRAM, DRAM & Refresh Cycles</div>
            <div class="level-subtitle">6T SRAM bistable latches, 1T1C DRAM trench capacitors, sub-threshold leakage, and periodic refresh commands.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Static RAM (6T SRAM Bitcells)</h3>
                <p>Static RAM (SRAM) is the fastest memory in existence, operating at the full clock speed of the CPU (&lt;1 nanosecond). A single bit of SRAM is stored in a 6-Transistor (6T) cell consisting of two cross-coupled CMOS inverters and two access pass-transistors.</p>
                <p>Because the cross-coupled inverters form a bistable latch, the cell actively reinforces its state (0 or 1) indefinitely as long as power is applied—no refresh needed! However, 6 transistors per bit makes SRAM physically large and expensive.</p>
                <ul>
                    <li><strong>Cross-Coupled Inverters:</strong> Positive feedback loop holding state $Q$ and $\overline{Q}$.</li><li><strong>Read/Write Wordlines:</strong> WL activates access transistors to connect internal nodes to Bitlines (BL / $\overline{\text{BL}}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SRAM Bitcell} = 2\text{ PMOS (Pull-Up)} + 2\text{ NMOS (Pull-Down)} + 2\text{ NMOS (Access)} = 6T$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Dynamic RAM (1T1C DRAM Cells)</h3>
                <p>To achieve massive gigabyte capacities, main memory uses Dynamic RAM (DRAM), invented by Robert Dennard in 1968. A DRAM cell requires only ONE transistor and ONE tiny capacitor (1T1C), making it over 10x smaller than an SRAM cell.</p>
                <p>A charged capacitor represents a binary 1, and an empty capacitor represents 0. Reading a DRAM cell shares charge onto the bitline, which destroys the stored charge; the sense amplifier must immediately restore and rewrite the bit.</p>
                <ul>
                    <li><strong>1T1C Cell:</strong> 1 access NMOS transistor + 1 deep trench or cylinder capacitor ($C_s \approx 20 - 30 \text{ fF}$).</li><li><strong>Destructive Read:</strong> Reading the cell drains its charge, requiring an immediate sense-amplifier refresh rewrite.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_{\text{BL}} = \frac{V_{\text{DD}}}{2} \left( \frac{C_s}{C_s + C_{\text{BL}}} \right) \quad (C_{\text{BL}} \gg C_s)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Capacitor Leakage & Periodic Refresh</h3>
                <p>Because the DRAM capacitor is microscopic, electric charge constantly leaks away through the access transistor's sub-threshold channel and junction diodes in a few milliseconds.</p>
                <p>To prevent data loss, the memory controller issues periodic REFRESH commands (typically every 32 ms or 64 ms) across all rows. At high temperatures (&gt;85°C), leakage doubles every 10°C, forcing the controller to double the refresh rate, which consumes power and stalls memory traffic.</p>
                <ul>
                    <li><strong>Retention Time ($t_{\text{ret}}$):</strong> Time before leaked charge causes a bit-flip error ($t_{\text{ret}} \propto e^{E_a / k_B T}$).</li><li><strong>tREFI Interval:</strong> Average time between refresh commands (typically 3.9 $\mu$s in DDR5).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{leak}} = I_0 \exp\left(\frac{V_{\text{GS}} - V_{\text{th}}}{m v_t}\right) \left[1 - \exp\left(-\frac{V_{\text{DS}}}{v_t}\right)\right]$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">DRAM Capacitor Leakage & Refresh Rate Lab</div>
            <div class="lab-subtitle">Observe capacitor charge decay over time under varying die temperatures and calculate minimum refresh frequency.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>DRAM Die Temperature (°C)</span><span class="ctrl-val" id="die_temp_l2_val">85</span></div>
                    <input type="range" class="ctrl-slider" id="die_temp_l2" min="25" max="105" step="10" value="85" oninput="document.getElementById('die_temp_l2_val').innerText = this.value + ''; updateLab_memoryengineering_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Storage Capacitance ($C_s$ fF)</span><span class="ctrl-val" id="cap_size_l2_val">25</span></div>
                    <input type="range" class="ctrl-slider" id="cap_size_l2" min="15" max="40" step="5" value="25" oninput="document.getElementById('cap_size_l2_val').innerText = this.value + ''; updateLab_memoryengineering_2();">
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
                <div class="ro-label">Retention Time ($t_{\text{ret}}$)</div>
                <div class="ro-val" id="ret_time_l2">34.2 ms</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Required Refresh Standard</div>
                <div class="ro-val" id="ref_status_l2">2x Refresh Required (tREFW = 32ms)</div>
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
        <div class="quiz-q-wrap" id="q-memoryengineering_l2_q1">
            <div class="quiz-q-text">Why does Static RAM (SRAM) not require periodic refresh cycles unlike Dynamic RAM (DRAM)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l2_q1', 0)">A) Its cross-coupled CMOS inverters actively maintain and restore the binary voltage state via positive feedback</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l2_q1', 1)">B) Its access transistors are permanently held in deep accumulation mode</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l2_q1', 2)">C) It uses floating-gate non-volatile charge trapping to retain state without power</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l2_q1', 3)">D) Its bitlines are continuously precharged to half-VDD by internal charge pumps</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memoryengineering_l2_q2">
            <div class="quiz-q-text">What two physical components make up a classic 1T1C DRAM bitcell?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l2_q2', 0)">A) One access NMOS transistor and one microscopic storage capacitor</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l2_q2', 1)">B) One floating-gate PMOS and one tunnel junction barrier</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l2_q2', 2)">C) Two cross-coupled inverters and two transmission pass-gates</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l2_q2', 3)">D) One ferroelectric tunnel junction and one resistive selector</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memoryengineering_l2_q3">
            <div class="quiz-q-text">What happens to DRAM cell retention time when operating temperature increases from 25°C to 85°C?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l2_q3', 0)">A) Retention time drops dramatically because thermal sub-threshold and junction leakage currents increase exponentially</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l2_q3', 1)">B) Retention time increases by 10x</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l2_q3', 2)">C) The capacitor grows larger</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l2_q3', 3)">D) Nothing changes</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: SRAM & DRAM Cell Physics Specialist</h4>
            <p>Conferred for competence in 6T SRAM latch mechanics, 1T1C DRAM destructive read dynamics, and thermal capacitor leakage refresh cycles.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmem2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: HIGH-BANDWIDTH MEMORY (HBM3E) & 3D STACKING -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">High-Bandwidth Memory (HBM3e) & 3D Stacking</div>
            <div class="level-subtitle">Through-Silicon Vias (TSV), microbumps, silicon interposers, wide 1024-bit interfaces, and terabyte-per-second memory bandwidth.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Memory Wall & 2.5D Packaging</h3>
                <p>Traditional DDR5 memory connects to processors across printed circuit board (PCB) traces with narrow 64-bit buses, limiting throughput to ~50–100 GB/s. For modern AI accelerators training trillion-parameter models, this creates the devastating 'Memory Wall'.</p>
                <p>High-Bandwidth Memory (HBM) breaks this wall by placing 3D-stacked DRAM dies directly adjacent to the GPU on a passive Silicon Interposer (2.5D packaging, e.g. TSMC CoWoS), shrinking interconnect lengths from inches to millimeters.</p>
                <ul>
                    <li><strong>Memory Wall:</strong> Disparity between compute capability and off-chip memory bandwidth.</li><li><strong>Silicon Interposer:</strong> Ultra-dense routing substrate with sub-micron line/space wiring between GPU and HBM.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bandwidth} = \text{Bus Width (Bits)} \times \text{Data Rate (Gbps)} / 8$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Through-Silicon Vias (TSVs) & Microbumps</h3>
                <p>In an HBM3e stack, 8, 12, or 16 DRAM dies are stacked vertically atop a base logic die. Electrical signals pass vertically straight through the silicon bulk of each die using Through-Silicon Vias (TSVs).</p>
                <p>Each TSV is a copper cylinder etched directly through the wafer (typically 5–10 $\mu$m diameter). Tiny solder microbumps (20–25 $\mu$m pitch) bond the dies together, providing thousands of short, low-capacitance vertical connections.</p>
                <ul>
                    <li><strong>Through-Silicon Via (TSV):</strong> Vertical electrical copper conduit passing entirely through a thinned silicon wafer.</li><li><strong>Microbump Pitch:</strong> Distance between adjacent vertical solder interconnects (shrinking toward hybrid bonding &lt;1 $\mu$m).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{TSV}} \approx 10 - 20 \text{ m}\Omega, \quad C_{\text{TSV}} \approx 20 - 50 \text{ fF}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>HBM3e Specifications & Massive 1024-bit Bus</h3>
                <p>While standard DDR5 uses a narrow 64-bit channel running at extremely high clock speeds (requiring power-hungry PHY drivers), HBM uses a massive 1,024-bit wide interface divided into 16 pseudo-channels.</p>
                <p>HBM3e achieves data rates of up to 9.6 Gbps per pin. Multiplying $1,024 \text{ pins} \times 9.6 \text{ Gbps} / 8 = 1.23 \text{ TB/s}$ of bandwidth from a single tiny HBM cube! A cluster of 8 HBM3e stacks delivers nearly 10 TB/s to an AI processor.</p>
                <ul>
                    <li><strong>1024-bit Bus Width:</strong> 16 independent 64-bit pseudo-channels running in parallel.</li><li><strong>Energy Efficiency:</strong> Consumes $&lt;4 \text{ pJ/bit}$, less than half the energy per bit of off-chip DDR5.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BW}_{\text{HBM3e}} = \frac{1024 \text{ bits} \times 9.6 \times 10^9 \text{ bits/s}}{8 \times 10^{12}} \approx 1.228 \text{ TB/s per stack}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">HBM3e vs DDR5 Bandwidth & Power Comparison Lab</div>
            <div class="lab-subtitle">Compare total memory bandwidth and energy per bit across HBM3e stacks vs DDR5 DIMM channels.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>HBM3e Stacks Count</span><span class="ctrl-val" id="hbm_stacks_l3_val">6</span></div>
                    <input type="range" class="ctrl-slider" id="hbm_stacks_l3" min="2" max="8" step="2" value="6" oninput="document.getElementById('hbm_stacks_l3_val').innerText = this.value + ''; updateLab_memoryengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Pin Speed (Gbps)</span><span class="ctrl-val" id="pin_speed_l3_val">9.6</span></div>
                    <input type="range" class="ctrl-slider" id="pin_speed_l3" min="6.4" max="9.6" step="0.8" value="9.6" oninput="document.getElementById('pin_speed_l3_val').innerText = this.value + ''; updateLab_memoryengineering_3();">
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
                <div class="ro-label">Total GPU Memory Bandwidth</div>
                <div class="ro-val" id="hbm_bw_out_l3">7.37 TB/s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">DDR5 DIMM Equivalence</div>
                <div class="ro-val" id="ddr_equiv_l3">115 DDR5 Channels Needed!</div>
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
        <div class="quiz-q-wrap" id="q-memoryengineering_l3_q1">
            <div class="quiz-q-text">How does HBM achieve terabytes-per-second bandwidth compared to traditional DDR5?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l3_q1', 0)">A) Uses a massively wide 1,024-bit interface coupled with 3D Through-Silicon Via (TSV) vertical stacking on a silicon interposer</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l3_q1', 1)">B) Runs at 100 gigahertz clock frequencies</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l3_q1', 2)">C) Transmits data using sound waves</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l3_q1', 3)">D) Uses gold wires that are 10 meters long</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memoryengineering_l3_q2">
            <div class="quiz-q-text">What is a Through-Silicon Via (TSV) in 3D semiconductor packaging?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l3_q2', 0)">A) A microscopic vertical copper-filled conduit etched straight through the silicon die to connect stacked wafers</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l3_q2', 1)">B) A laser beam that scans the surface</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l3_q2', 2)">C) An air vent to cool the chip</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l3_q2', 3)">D) A diagnostic test pin</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memoryengineering_l3_q3">
            <div class="quiz-q-text">What is the primary power advantage of HBM over standard off-chip DDR5?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l3_q3', 0)">A) Sub-millimeter interconnects have vastly lower parasitic capacitance, requiring $&lt;4$ pJ/bit vs $&gt;10$ pJ/bit for DDR5</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l3_q3', 1)">B) HBM produces electricity rather than consuming it</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l3_q3', 2)">C) It uses solar cells on the package</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l3_q3', 3)">D) It eliminates all transistors</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: HBM3e & 3D Packaging Integration Specialist</h4>
            <p>Conferred for mastery of 2.5D CoWoS interposer architectures, TSV vertical interconnect kinetics, and 1024-bit HBM3e high-bandwidth scaling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmem3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: COMPUTE EXPRESS LINK (CXL) & MEMORY POOLING -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Compute Express Link (CXL) & Memory Pooling</div>
            <div class="level-subtitle">PCIe 5.0/6.0 physical layer, CXL.mem cache-coherent protocol, disaggregated memory pools, and NUMA tiering.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Compute Express Link (CXL) Protocols</h3>
                <p>Traditional datacenter servers suffer from memory stranding: server A runs out of RAM while server B has 500 GB of idle memory. Compute Express Link (CXL) is an open industry standard built on the PCIe 5.0/6.0 physical layer.</p>
                <p>CXL runs three multiplexed protocols over the same physical pins: CXL.io (standard PCIe configuration), CXL.cache (device caching host memory), and CXL.mem (host processor accessing device-attached memory with native cache coherence).</p>
                <ul>
                    <li><strong>CXL.mem:</strong> Cache-coherent load/store access to external memory expanding host address space.</li><li><strong>Flit Mode:</strong> 68-byte or 256-byte Flow Control Units providing low-latency error correction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CXL Stack} = \text{PCIe PHY} + [\text{CXL.io} \mid \text{CXL.cache} \mid \text{CXL.mem}]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Disaggregated Memory Pooling & Switches</h3>
                <p>With CXL 2.0 and 3.0, memory is decoupled from individual motherboards into centralized Memory Pooling Enclosures connected via CXL switches.</p>
                <p>A single pool of 32 Terabytes can be dynamically partitioned and assigned to different servers in real time. When a database completes a job, its memory allocation is returned to the pool, driving datacenter memory utilization from ~50% to &gt;90%.</p>
                <ul>
                    <li><strong>Memory Stranding Elimination:</strong> Reallocating idle memory blocks across server nodes on demand.</li><li><strong>Fabric Switching:</strong> Multi-tiered crossbar switches routing CXL.mem packets across multi-host fabrics.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TCO Savings} \approx \frac{\text{Stranded Memory \%}}{\text{Total Server DRAM Cost}} \approx 20\% - 30\%$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>NUMA Latency Tiering & Zero-Copy Fabric</h3>
                <p>CXL memory access has an added latency penalty (~150–200 ns vs ~60–80 ns for local attached DDR5) due to PCIe serializers/deserializers (SerDes) and switch hops.</p>
                <p>Operating systems treat CXL as a distinct Non-Uniform Memory Access (NUMA) tier. Kernel auto-tiering migrations (AutoNUMA) ensure frequently accessed 'hot' pages reside in local DDR5, while 'warm' background pages are pushed to CXL pools.</p>
                <ul>
                    <li><strong>Tier 0 (Local DDR5):</strong> 60–80 ns latency, high bandwidth.</li><li><strong>Tier 1 (CXL Pool):</strong> 150–250 ns latency, massive multi-terabyte capacity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Latency}_{\text{effective}} = h_{\text{local}} \cdot T_{\text{DDR}} + (1 - h_{\text{local}}) \cdot T_{\text{CXL}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">NUMA Memory Tiering & Effective Latency Lab</div>
            <div class="lab-subtitle">Calculate effective memory access latency based on local DDR5 cache hit rate vs remote CXL pool access.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Local DDR5 Hit Rate (%)</span><span class="ctrl-val" id="local_hit_l4_val">85</span></div>
                    <input type="range" class="ctrl-slider" id="local_hit_l4" min="60" max="98" step="2" value="85" oninput="document.getElementById('local_hit_l4_val').innerText = this.value + ''; updateLab_memoryengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>CXL Remote Latency (ns)</span><span class="ctrl-val" id="cxl_lat_l4_val">180</span></div>
                    <input type="range" class="ctrl-slider" id="cxl_lat_l4" min="140" max="260" step="10" value="180" oninput="document.getElementById('cxl_lat_l4_val').innerText = this.value + ''; updateLab_memoryengineering_4();">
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
                <div class="ro-label">Effective Memory Latency</div>
                <div class="ro-val" id="eff_lat_out_l4">86.5 ns</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accessible Pool Capacity</div>
                <div class="ro-val" id="pool_cap_l4">16 TB Shared Pool</div>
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
        <div class="quiz-q-wrap" id="q-memoryengineering_l4_q1">
            <div class="quiz-q-text">What problem is known as 'memory stranding' in modern cloud datacenters?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l4_q1', 0)">A) Unused DRAM trapped inside individual servers that cannot be borrowed by neighboring memory-starved nodes</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l4_q1', 1)">B) Cables snapping under physical strain</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l4_q1', 2)">C) Data being permanently lost on the internet</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l4_q1', 3)">D) Memory running out of addresses</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memoryengineering_l4_q2">
            <div class="quiz-q-text">Which sub-protocol of Compute Express Link provides native cache-coherent load/store host access to external device memory?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l4_q2', 0)">A) CXL.mem</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l4_q2', 1)">B) CXL.io</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l4_q2', 2)">C) CXL.usb</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l4_q2', 3)">D) CXL.link</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memoryengineering_l4_q3">
            <div class="quiz-q-text">How do modern operating systems manage the 100–150 ns latency difference between local DDR5 and CXL memory?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l4_q3', 0)">A) They configure CXL as an independent NUMA tier, keeping hot working sets in local DDR5 and demoting warm pages to CXL</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l4_q3', 1)">B) They turn off virtual memory</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l4_q3', 2)">C) They refuse to use CXL memory</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l4_q3', 3)">D) They reboot the server every 5 minutes</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: CXL & Disaggregated Memory Systems Architect</h4>
            <p>Conferred for expertise in CXL.mem protocols, PCIe 5.0/6.0 SerDes physical layers, disaggregated memory pooling, and NUMA tiering optimizations.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmem4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: VECTOR EMBEDDINGS & SEMANTIC INDEXING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Vector Embeddings & Semantic Indexing</div>
            <div class="level-subtitle">Dense vector spaces, Cosine similarity, Euclidean $L_2$, Hierarchical Navigable Small World (HNSW) graphs, and IVF-PQ quantization.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Semantic Vector Representations</h3>
                <p>Traditional relational databases index data by exact keywords or alphanumeric IDs. Cognitive systems require semantic memory: understanding that 'king' and 'queen' share deep conceptual relationships.</p>
                <p>Embedding models (e.g. text-embedding-3-large) project arbitrary concepts, text, code, or images into continuous high-dimensional vector spaces $\mathbb{R}^D$ (typically $D = 768$ to $3072$). Concepts with similar meanings cluster together in geometric space.</p>
                <ul>
                    <li><strong>Dense Embedding:</strong> High-dimensional floating-point vector representing semantic meaning.</li><li><strong>Cosine Similarity:</strong> Normalized dot product measuring the angle between vectors: $\cos(\theta) = \frac{\mathbf{u} \cdot \mathbf{v}}{||\mathbf{u}|| ||\mathbf{v}||}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sim}(\mathbf{u}, \mathbf{v}) = \frac{\mathbf{u} \cdot \mathbf{v}}{||\mathbf{u}||_2 ||\mathbf{v}||_2} = \frac{\sum_{i=1}^D u_i v_i}{\sqrt{\sum u_i^2} \sqrt{\sum v_i^2}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Approximate Nearest Neighbors & HNSW</h3>
                <p>Finding the most relevant knowledge vector among 100 million entries using brute-force search requires calculating 100 million dot products, taking seconds per query. Approximate Nearest Neighbor (ANN) indexing achieves sub-millisecond retrieval.</p>
                <p>The state of the art is Hierarchical Navigable Small World (HNSW) graphs. HNSW builds a multi-layer graph where top layers have long-range skip connections (like express highway exits) and lower layers have dense local links, achieving logarithmic $O(\log N)$ search complexity.</p>
                <ul>
                    <li><strong>Skip-List Layering:</strong> Fast coarse routing at top layers, zooming in to fine-grained neighbors at bottom layer 0.</li><li><strong>Search Complexity:</strong> Drops query latency from linear $O(N)$ to logarithmic $O(\log N)$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Search Complexity}_{\text{HNSW}} = \mathcal{O}(\log N) \quad (\text{vs } \mathcal{O}(N) \text{ Brute Force})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Product Quantization (PQ) & Memory Footprint</h3>
                <p>Storing 1 billion 1536-dimensional FP32 vectors in RAM requires $10^9 \times 1536 \times 4 \text{ bytes} \approx 6.14 \text{ Terabytes}$ of memory! Product Quantization (PQ) compresses vectors by orders of magnitude.</p>
                <p>PQ splits each 1536-dimensional vector into $M$ sub-vectors (e.g. $M = 96$ chunks of 16 dimensions). Each sub-vector is assigned to the nearest centroid among 256 learned codebook clusters, compressing 64 bytes into a single 1-byte integer (97% memory reduction).</p>
                <ul>
                    <li><strong>Codebook Quantization:</strong> Representing sub-vectors by 8-bit cluster centroid IDs.</li><li><strong>Asymmetric Distance Computation (ADC):</strong> Computing distance between unquantized query and quantized vectors directly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Compressed Size} = M \text{ bytes per vector} \quad (\text{e.g. } 6144 \text{ bytes} \to 96 \text{ bytes}, 64\times \text{ savings})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Vector Memory Footprint & HNSW Search Latency Lab</div>
            <div class="lab-subtitle">Calculate vector database RAM consumption and query speed for uncompressed FP32 vs Product Quantization (PQ).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Indexed Vectors ($N$ Millions)</span><span class="ctrl-val" id="vec_count_l5_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="vec_count_l5" min="1" max="20" step="1" value="5" oninput="document.getElementById('vec_count_l5_val').innerText = this.value + ''; updateLab_memoryengineering_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Product Quantization Active</span><span class="ctrl-val" id="pq_mode_l5_val">1</span></div>
                    <input type="range" class="ctrl-slider" id="pq_mode_l5" min="0" max="1" step="1" value="1" oninput="document.getElementById('pq_mode_l5_val').innerText = this.value + ''; updateLab_memoryengineering_5();">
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
                <div class="ro-label">VRAM / RAM Footprint</div>
                <div class="ro-val" id="ram_req_l5">480 MB (PQ-96 Compressed)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">HNSW Retrieval Latency</div>
                <div class="ro-val" id="search_time_l5">1.2 ms (Sub-millisecond)</div>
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
        <div class="quiz-q-wrap" id="q-memoryengineering_l5_q1">
            <div class="quiz-q-text">Why is the Hierarchical Navigable Small World (HNSW) graph preferred for vector retrieval in modern vector databases?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l5_q1', 0)">A) It provides sub-millisecond approximate nearest neighbor retrieval with logarithmic $O(\log N)$ search complexity</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l5_q1', 1)">B) It deletes duplicate vectors automatically</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l5_q1', 2)">C) It sorts vectors alphabetically</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l5_q1', 3)">D) It requires zero computer memory</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memoryengineering_l5_q2">
            <div class="quiz-q-text">How does Product Quantization (PQ) achieve up to 97% memory reduction for billion-scale vector stores?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l5_q2', 0)">A) Splits high-dimensional vectors into sub-vectors and maps each to an 8-bit cluster centroid index in a learned codebook</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l5_q2', 1)">B) Rounds all coordinates to zero</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l5_q2', 2)">C) Deletes all vectors except the top 1,000</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l5_q2', 3)">D) Saves vectors on magnetic cassette tape</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memoryengineering_l5_q3">
            <div class="quiz-q-text">What metric is most commonly computed between normalized unit vectors to evaluate semantic similarity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l5_q3', 0)">A) Cosine Similarity (Dot Product)</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l5_q3', 1)">B) Manhattan Distance</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l5_q3', 2)">C) Hamming Distance</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l5_q3', 3)">D) Jaccard Index</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Vector Embeddings & Semantic Search Specialist</h4>
            <p>Conferred for mastery of high-dimensional semantic spaces, HNSW multi-layer graph indexing, and Product Quantization memory compression.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmem5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: EPISODIC & PROCEDURAL COGNITIVE MEMORY ARCHITECTURES -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Episodic & Procedural Cognitive Memory Architectures</div>
            <div class="level-subtitle">Short-term buffers, long-term episodic retrieval, procedural tool memory, MemGPT/Letta OS memory models, and consolidation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Cognitive Memory Hierarchy</h3>
                <p>LLMs by themselves are stateless functions: they have zero memory across independent API requests. Packer et al. (2023) introduced MemGPT (now Letta), establishing an Operating System memory model for autonomous AI agents.</p>
                <p>Cognitive memory is structured in three explicit tiers: 1) Working Memory (active context window holding immediate instructions and scratchpad), 2) Episodic Memory (recollecting past conversational events, timestamps, and emotional states), and 3) Procedural Memory (learned skill recipes and tool invocation schemas).</p>
                <ul>
                    <li><strong>Working Memory:</strong> In-context RAM directly visible to attention heads.</li><li><strong>Episodic Long-Term Memory:</strong> External chronological database of user interactions and reflections.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Agent Memory} = \mathcal{M}_{\text{working}} \cup \mathcal{M}_{\text{episodic}} \cup \mathcal{M}_{\text{procedural}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Self-Directed Memory Management Tools</h3>
                <p>In MemGPT architectures, the model itself is given explicit memory management tools: <code>core_memory_append(key, value)</code>, <code>core_memory_replace(key, old, new)</code>, <code>archival_memory_insert(content)</code>, and <code>archival_memory_search(query)</code>.</p>
                <p>When the agent learns a user's name, preference, or goal, it autonomously invokes memory tools to persist that knowledge to disk. When questioned about past events, it issues vector searches to retrieve forgotten facts back into active context.</p>
                <ul>
                    <li><strong>Autonomous Memory Editing:</strong> The agent updates its own persistent state without human intervention.</li><li><strong>Memory Paging:</strong> Swapping facts between persistent storage and active working memory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Agent Execution} \to \text{Call: } \texttt{core\_memory\_append}(\text{'persona'}, \text{'User prefers Rust over C++'})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Sleep Cycles & Memory Consolidation</h3>
                <p>Human brains consolidate short-term memories into durable long-term structures during sleep. Similarly, advanced agent foundries run asynchronous background consolidation jobs during idle periods.</p>
                <p>The consolidation engine scans raw event logs, identifies recurring patterns, extracts key biographical facts, resolves contradictory statements, generates semantic summaries, and prunes stale ephemeral noise.</p>
                <ul>
                    <li><strong>Memory Consolidation:</strong> Distilling raw chronological chat logs into semantic knowledge graphs.</li><li><strong>Conflict Resolution:</strong> Overwriting outdated facts when contradictory updates occur.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{M}_{\text{long-term}}^{(t+1)} = \text{Consolidate}(\mathcal{M}_{\text{long-term}}^{(t)}, \text{DailyLogs})$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">MemGPT Cognitive Memory Hierarchy Lab</div>
            <div class="lab-subtitle">Simulate memory paging between active in-context working memory and external persistent archival memory.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Working Context Window (KB)</span><span class="ctrl-val" id="work_kb_l6_val">32</span></div>
                    <input type="range" class="ctrl-slider" id="work_kb_l6" min="8" max="64" step="8" value="32" oninput="document.getElementById('work_kb_l6_val').innerText = this.value + ''; updateLab_memoryengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Archival Vector Storage (MB)</span><span class="ctrl-val" id="arch_mb_l6_val">500</span></div>
                    <input type="range" class="ctrl-slider" id="arch_mb_l6" min="100" max="1000" step="100" value="500" oninput="document.getElementById('arch_mb_l6_val').innerText = this.value + ''; updateLab_memoryengineering_6();">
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
                <div class="ro-label">Active Working Facts in Context</div>
                <div class="ro-val" id="active_facts_l6">64 Core Facts</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Archival Persistent Facts</div>
                <div class="ro-val" id="arch_facts_l6">250,000 Episodic Facts</div>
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
        <div class="quiz-q-wrap" id="q-memoryengineering_l6_q1">
            <div class="quiz-q-text">What core innovation does MemGPT introduce to enable lifelong stateful AI agents?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l6_q1', 0)">A) Provides the LLM with explicit tools to read, write, and page its own persistent memory between active context and archival storage</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l6_q1', 1)">B) Replaces transformer attention with human brain cells</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l6_q1', 2)">C) Increases physical RAM to infinite gigabytes</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l6_q1', 3)">D) Trains the model on every single user message permanently</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memoryengineering_l6_q2">
            <div class="quiz-q-text">What happens during asynchronous memory consolidation ('sleep cycles') in autonomous agent systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l6_q2', 0)">A) Raw conversation logs are distilled, summarized, de-duplicated, and integrated into structured long-term memory</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l6_q2', 1)">B) The computer turns off and cannot be used</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l6_q2', 2)">C) All memories are wiped clean to save disk space</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l6_q2', 3)">D) The agent sends spam emails</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memoryengineering_l6_q3">
            <div class="quiz-q-text">In the cognitive memory model, what constitutes 'Procedural Memory' for an agent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l6_q3', 0)">A) Learned skill workflows, tool usage patterns, and executable operational recipes</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l6_q3', 1)">B) The user's favorite foods</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l6_q3', 2)">C) The time of day</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l6_q3', 3)">D) The temperature of the room</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Cognitive Memory & Agentic Hierarchy Scientist</h4>
            <p>Conferred for advanced research mastery of MemGPT OS memory models, autonomous memory paging tools, and asynchronous episodic consolidation pipelines.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmem6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: NEUROMORPHIC & IN-MEMORY COMPUTING (IMC) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Neuromorphic & In-Memory Computing (IMC)</div>
            <div class="level-subtitle">Resistive RAM (RRAM), Phase-Change Memory (PCM), Ferroelectric FETs (FeFET), and analog vector-matrix crossbar accelerators.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>The von Neumann Memory Wall Elimination</h3>
                <p>In classical AI hardware, transferring billions of weight parameters between off-chip memory and compute cores consumes &gt;80% of total system energy and creates severe latency bottlenecks.</p>
                <p>In-Memory Computing (IMC) eliminates data movement completely by executing calculations DIRECTLY inside the memory array itself. Instead of reading weights into registers, weights are stored as non-volatile physical conductances $G_{ij}$ inside a crossbar array.</p>
                <ul>
                    <li><strong>Zero Data Movement:</strong> Performing matrix-vector multiplications ($Y = W \cdot X$) within the memory storage cells.</li><li><strong>Ohm's Law & Kirchhoff's Current Law:</strong> Multiplication via Ohm's law ($I = V \cdot G$), addition via Kirchhoff's current summation ($\sum I_i$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_j = \sum_{i=1}^N V_i \times G_{ij} \quad (\text{Analog Vector-Matrix Multiplication})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Non-Volatile Memristive Technologies</h3>
                <p>Memristive devices remember their resistance state even after power is removed. Three leading technologies lead the frontier: Resistive RAM (RRAM / ReRAM), Phase-Change Memory (PCM), and Ferroelectric FETs (FeFET).</p>
                <p>In RRAM, oxygen vacancies form or dissolve nanoscale conductive filaments under electric fields. In PCM, nanosecond electrical pulses switch chalcogenide glass ($\text{Ge}_2\text{Sb}_2\text{Te}_5$) between amorphous (high resistance) and crystalline (low resistance) phases, storing multi-bit analog synaptic weights.</p>
                <ul>
                    <li><strong>RRAM Filamentary Switching:</strong> Oxygen ion migration forming conductive titanium oxide filaments.</li><li><strong>Phase-Change Memory (PCM):</strong> Reversible structural transitions between crystalline and amorphous phases.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$G_{\text{cell}} \in [G_{\min}, G_{\max}] \quad (\text{Multi-level Analog Conductance})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Analog Crossbar Accelerators & ADC/DAC Conversion</h3>
                <p>An $N \times M$ memristive crossbar computes millions of Multiply-Accumulate (MAC) operations in a single analog time step ($\Delta t &lt; 10 \text{ ns}$), achieving energy efficiencies exceeding $100 \text{ TOPS/W}$ (orders of magnitude better than digital GPUs).</p>
                <p>The key engineering bottleneck is the Mixed-Signal Boundary: Digital-to-Analog Converters (DACs) are required to convert digital input activations into analog voltages, and Analog-to-Digital Converters (ADCs) must sample column currents back to digital words, dominating chip area and power consumption.</p>
                <ul>
                    <li><strong>Ultra-High Energy Efficiency:</strong> $&gt;100 \text{ TOPS/W}$ operational efficiency for edge AI inference.</li><li><strong>ADC/DAC Dominance:</strong> Data converters consume $&gt;70\%$ of total crossbar macro die area and power.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Efficiency}_{\text{IMC}} > 100 \text{ TOPS/W} \quad (\text{vs } 5 - 10 \text{ TOPS/W for Digital GPU})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Analog Memristor Crossbar MAC Accelerator Lab</div>
            <div class="lab-subtitle">Simulate analog vector-matrix multiplication $I = V \cdot G$ and calculate energy efficiency vs digital GPUs.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Crossbar Matrix Size ($N \times N$)</span><span class="ctrl-val" id="crossbar_dim_l7_val">512</span></div>
                    <input type="range" class="ctrl-slider" id="crossbar_dim_l7" min="128" max="1024" step="128" value="512" oninput="document.getElementById('crossbar_dim_l7_val').innerText = this.value + ''; updateLab_memoryengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>ADC Output Precision (Bits)</span><span class="ctrl-val" id="adc_prec_l7_val">6</span></div>
                    <input type="range" class="ctrl-slider" id="adc_prec_l7" min="4" max="8" step="1" value="6" oninput="document.getElementById('adc_prec_l7_val').innerText = this.value + ''; updateLab_memoryengineering_7();">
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
                <div class="ro-label">MAC Operations per Cycle</div>
                <div class="ro-val" id="mac_step_l7">262,144 MACs / step</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Operational Efficiency</div>
                <div class="ro-val" id="topsw_out_l7">142.5 TOPS/W</div>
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
        <div class="quiz-q-wrap" id="q-memoryengineering_l7_q1">
            <div class="quiz-q-text">How does In-Memory Computing (IMC) eliminate the classical von Neumann memory wall?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l7_q1', 0)">A) Computations are executed directly inside the memory array using Ohm's and Kirchhoff's physical laws, eliminating bus data movement</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l7_q1', 1)">B) It uses faster internet cables</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l7_q1', 2)">C) It replaces transistors with light bulbs</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l7_q1', 3)">D) It saves all calculations in a text file</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memoryengineering_l7_q2">
            <div class="quiz-q-text">What physical mechanism governs conductance changes in Resistive RAM (RRAM)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l7_q2', 0)">A) The formation and dissolution of nanoscale conductive oxygen vacancy filaments under electric fields</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l7_q2', 1)">B) Mechanical gears turning inside the silicon</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l7_q2', 2)">C) Liquid chemicals bubbling through the wafer</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l7_q2', 3)">D) Electrons spinning in circles on the package surface</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-memoryengineering_l7_q3">
            <div class="quiz-q-text">What represents the largest power and die area bottleneck in analog memristive crossbar accelerators?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l7_q3', 0)">A) The Analog-to-Digital Converters (ADCs) and Digital-to-Analog Converters (DACs) at the array periphery</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l7_q3', 1)">B) The physical copper pins</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l7_q3', 2)">C) The cooling fan</button>                <button class="quiz-option" onclick="checkQuiz('memoryengineering_l7_q3', 3)">D) The solder joints</button>
            </div>
            <div class="quiz-explanation" id="exp-memoryengineering_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Memory Architecture & Hierarchical Storage Fellow</h4>
            <p>Conferred for lifetime visionary leadership in memory science: from 6T SRAM bitcell physics and 3D HBM3e stacks to CXL disaggregated fabrics, semantic vector memories, and neuromorphic in-memory crossbars.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmem7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Memory Architecture & Hierarchical Storage Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-MEM-L1-00000000-VERIFIED</div>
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
    "memoryengineering_l1_q1": {
        "correct": 0,
        "exp": "Volatile memory (like SRAM and DRAM) loses all stored charge and data state when electrical power is removed."
    },
    "memoryengineering_l1_q2": {
        "correct": 0,
        "exp": "Random access means read/write latency is uniform regardless of physical memory address location, unlike sequential tape."
    },
    "memoryengineering_l1_q3": {
        "correct": 0,
        "exp": "In binary digital computing, $1 \\text{ GB} = 2^{10} \\text{ MB} = 1,024 \\text{ MB}$."
    },
    "memoryengineering_l2_q1": {
        "correct": 0,
        "exp": "SRAM uses a bistable latch of cross-coupled inverters that actively drive nodes to $V_{\\text{DD}}$ or ground, eliminating charge leakage refresh."
    },
    "memoryengineering_l2_q2": {
        "correct": 0,
        "exp": "Robert Dennard's 1T1C DRAM cell consists of a single access transistor gating charge into a storage capacitor."
    },
    "memoryengineering_l2_q3": {
        "correct": 0,
        "exp": "Semiconductor junction leakage scales exponentially with temperature, accelerating charge loss and slashing retention time."
    },
    "memoryengineering_l3_q1": {
        "correct": 0,
        "exp": "HBM achieves extreme throughput by widening the bus to 1,024 bits and stacking dies vertically with TSVs on a low-latency 2.5D interposer."
    },
    "memoryengineering_l3_q2": {
        "correct": 0,
        "exp": "TSVs provide vertical electrical connections directly through the silicon substrate, connecting vertically stacked DRAM layers."
    },
    "memoryengineering_l3_q3": {
        "correct": 0,
        "exp": "Short interconnects on the silicon interposer eliminate the heavy capacitive loads of PCB traces, drastically reducing energy per transferred bit."
    },
    "memoryengineering_l4_q1": {
        "correct": 0,
        "exp": "Memory stranding occurs when static server-bound architectures leave unallocated DRAM trapped and unusable by other cluster hosts."
    },
    "memoryengineering_l4_q2": {
        "correct": 0,
        "exp": "CXL.mem provides cache-coherent memory access semantics, allowing CPUs to load and store to remote memory as if it were part of local physical RAM."
    },
    "memoryengineering_l4_q3": {
        "correct": 0,
        "exp": "NUMA tiering algorithms monitor memory page access frequencies, continuously migrating hot pages to local DDR5 and colder pages to CXL."
    },
    "memoryengineering_l5_q1": {
        "correct": 0,
        "exp": "HNSW creates multi-layer geometric proximity graphs with long-range express highways that drop query latency from linear to logarithmic."
    },
    "memoryengineering_l5_q2": {
        "correct": 0,
        "exp": "Product quantization shards vectors into low-dimensional slices and replaces them with 1-byte centroid IDs from pre-computed cluster codebooks."
    },
    "memoryengineering_l5_q3": {
        "correct": 0,
        "exp": "Cosine similarity measures the angular alignment between normalized embedding vectors in continuous semantic space."
    },
    "memoryengineering_l6_q1": {
        "correct": 0,
        "exp": "MemGPT gives the model tool functions to autonomously read, update, and search its own external memory, treating context like an OS virtual memory space."
    },
    "memoryengineering_l6_q2": {
        "correct": 0,
        "exp": "Consolidation processes historical interaction logs into concise semantic memories, resolving conflicting facts and pruning ephemeral chatter."
    },
    "memoryengineering_l6_q3": {
        "correct": 0,
        "exp": "Procedural memory holds operational knowledge: how to execute specific tasks, chain tools, and navigate APIs."
    },
    "memoryengineering_l7_q1": {
        "correct": 0,
        "exp": "IMC performs matrix-vector multiplication in-situ inside the memory crossbar array using Ohm's law ($I = V \\cdot G$) and Kirchhoff's current summation, eliminating memory data traffic."
    },
    "memoryengineering_l7_q2": {
        "correct": 0,
        "exp": "RRAM modulates its resistance through electric-field-induced formation and rupture of conductive oxygen vacancy filaments across a metal oxide dielectric."
    },
    "memoryengineering_l7_q3": {
        "correct": 0,
        "exp": "While the analog crossbar core is ultra-efficient, the mixed-signal ADCs and DACs required to interface with digital systems dominate >70% of total macro area and energy."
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
        "title": "Junior Memory Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for foundational competence in volatile vs non-volatile storage, memory address concepts, and capacity unit scaling."
    },
    "2": {
        "title": "SRAM & DRAM Cell Physics Specialist",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for competence in 6T SRAM latch mechanics, 1T1C DRAM destructive read dynamics, and thermal capacitor leakage refresh cycles."
    },
    "3": {
        "title": "HBM3e & 3D Packaging Integration Specialist",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of 2.5D CoWoS interposer architectures, TSV vertical interconnect kinetics, and 1024-bit HBM3e high-bandwidth scaling."
    },
    "4": {
        "title": "CXL & Disaggregated Memory Systems Architect",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for expertise in CXL.mem protocols, PCIe 5.0/6.0 SerDes physical layers, disaggregated memory pooling, and NUMA tiering optimizations."
    },
    "5": {
        "title": "Vector Embeddings & Semantic Search Specialist",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of high-dimensional semantic spaces, HNSW multi-layer graph indexing, and Product Quantization memory compression."
    },
    "6": {
        "title": "Cognitive Memory & Agentic Hierarchy Scientist",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for advanced research mastery of MemGPT OS memory models, autonomous memory paging tools, and asynchronous episodic consolidation pipelines."
    },
    "7": {
        "title": "Distinguished Memory Architecture & Hierarchical Storage Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime visionary leadership in memory science: from 6T SRAM bitcell physics and 3D HBM3e stacks to CXL disaggregated fabrics, semantic vector memories, and neuromorphic in-memory crossbars."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsmem' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-MEM-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_memoryengineering_1() {

                        const gb = parseFloat(document.getElementById('mem_gb_l1').value);
                        const photo_mb = parseFloat(document.getElementById('photo_mb_l1').value);
                        const bytes = gb * 1024 * 1024 * 1024;
                        const photos = Math.floor((gb * 1024) / photo_mb);
                        document.getElementById('total_bytes_l1').textContent = bytes.toLocaleString() + ' Bytes';
                        document.getElementById('photos_held_l1').textContent = photos.toLocaleString() + ' Photos';
                    
}
function updateLab_memoryengineering_2() {

                        const temp = parseFloat(document.getElementById('die_temp_l2').value);
                        const cap = parseFloat(document.getElementById('cap_size_l2').value);
                        // Leakage doubles every 10C above 25C
                        const leak_factor = Math.pow(2, (temp - 25) / 12);
                        const ret = Math.max(8.0, (120 * (cap / 25) / leak_factor)).toFixed(1);
                        let status = 'Standard 1x Refresh (64ms)';
                        if (temp >= 85) status = '2x Refresh Required (32ms)';
                        if (temp >= 95) status = '4x High-Temp Extended Refresh (16ms)';
                        document.getElementById('ret_time_l2').textContent = ret + ' ms';
                        document.getElementById('ref_status_l2').textContent = status;
                    
}
function updateLab_memoryengineering_3() {

                        const stacks = parseFloat(document.getElementById('hbm_stacks_l3').value);
                        const speed = parseFloat(document.getElementById('pin_speed_l3').value);
                        // Bandwidth = stacks * 1024 * speed / 8 (GB/s)
                        const total_gb = (stacks * 1024 * speed) / 8;
                        const total_tb = (total_gb / 1000).toFixed(2);
                        // Standard DDR5 is ~64 GB/s per channel
                        const equiv = Math.round(total_gb / 64);
                        document.getElementById('hbm_bw_out_l3').textContent = total_tb + ' TB/s';
                        document.getElementById('ddr_equiv_l3').textContent = equiv + ' DDR5 Channels Needed!';
                    
}
function updateLab_memoryengineering_4() {

                        const hit = parseFloat(document.getElementById('local_hit_l4').value) / 100;
                        const cxl = parseFloat(document.getElementById('cxl_lat_l4').value);
                        const local = 70.0; // 70ns local DDR5
                        const eff = (hit * local + (1 - hit) * cxl).toFixed(1);
                        document.getElementById('eff_lat_out_l4').textContent = eff + ' ns';
                        document.getElementById('pool_cap_l4').textContent = '16 TB Shared Pool (CXL 3.0)';
                    
}
function updateLab_memoryengineering_5() {

                        const n = parseFloat(document.getElementById('vec_count_l5').value);
                        const pq = parseFloat(document.getElementById('pq_mode_l5').value);
                        let ram_str = '';
                        if (pq === 0) {
                            // FP32: N * 1536 * 4 bytes
                            const gb = (n * 1e6 * 1536 * 4 / 1e9).toFixed(1);
                            ram_str = gb + ' GB (Uncompressed FP32)';
                        } else {
                            // PQ: N * 96 bytes
                            const mb = (n * 1e6 * 96 / 1e6).toFixed(0);
                            ram_str = mb + ' MB (PQ-96 Compressed, 64x savings)';
                        }
                        document.getElementById('ram_req_l5').textContent = ram_str;
                        document.getElementById('search_time_l5').textContent = '1.2 ms (Sub-millisecond via HNSW)';
                    
}
function updateLab_memoryengineering_6() {

                        const work = parseFloat(document.getElementById('work_kb_l6').value);
                        const arch = parseFloat(document.getElementById('arch_mb_l6').value);
                        const active = Math.round(work * 2);
                        const archival = Math.round(arch * 500);
                        document.getElementById('active_facts_l6').textContent = active + ' Core Facts (Active Context)';
                        document.getElementById('arch_facts_l6').textContent = archival.toLocaleString() + ' Episodic Facts (Paged)';
                    
}
function updateLab_memoryengineering_7() {

                        const dim = parseFloat(document.getElementById('crossbar_dim_l7').value);
                        const bits = parseFloat(document.getElementById('adc_prec_l7').value);
                        const macs = dim * dim;
                        // Higher ADC bits consume exponentially more power
                        const adc_power_penalty = Math.pow(1.6, bits - 4);
                        const tops_w = (250 / (1 + 0.4 * adc_power_penalty)).toFixed(1);
                        document.getElementById('mac_step_l7').textContent = macs.toLocaleString() + ' MACs / step';
                        document.getElementById('topsw_out_l7').textContent = tops_w + ' TOPS/W (Edge Ultra-Efficiency)';
                    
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
    updateLab_memoryengineering_1();
    updateLab_memoryengineering_2();
    updateLab_memoryengineering_3();
    updateLab_memoryengineering_4();
    updateLab_memoryengineering_5();
    updateLab_memoryengineering_6();
    updateLab_memoryengineering_7();
    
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
