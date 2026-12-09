<?php
// CFS Computing
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Computing | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Computing: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The foundational science of automated calculation, digital abstractions, and instruction execution: Boolean logic gates, stored-program von Neumann architectures, out-of-order superscalar pipelines, virtual memory paging, distributed consensus, and next-generation quantum & neuromorphic computing paradigms.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/computing.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Computing | CFS Masterclasses">
    <meta property="og:description" content="The foundational science of automated calculation, digital abstractions, and instruction execution: Boolean logic gates, stored-program von Neumann architectures, out-of-order superscalar pipelines, virtual memory paging, distributed consensus, and next-generation quantum & neuromorphic computing paradigms.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/computing.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php" style="color: #76b900; font-weight: 700;">Computing <span class="univ-badge">Active</span></a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Universal Turing Machines to Post-Moore Exascale & Quantum Architectures
    </div>
    <h1>Computing</h1>
    <p>The foundational science of automated calculation, digital abstractions, and instruction execution: Boolean logic gates, stored-program von Neumann architectures, out-of-order superscalar pipelines, virtual memory paging, distributed consensus, and next-generation quantum & neuromorphic computing paradigms.</p>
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

<!-- LEVEL 1: WHAT IS A COMPUTER? -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">What is a Computer?</div>
            <div class="level-subtitle">Discover how machines follow recipes called programs, how electricity turns into numbers, and how tiny switches calculate anything.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The World of 0s and 1s</h3>
                <p>Every game you play, video you watch, and website you visit is built from simple electric pulses. An electric switch can either be ON or OFF. We use the number 1 for ON and 0 for OFF. This two-state counting system is called binary.</p>
                <p>By grouping binary digits (bits) into chunks of eight (a byte), we can represent letters, colors, sounds, and numbers. Billions of these tiny switches pulse together billions of times each second inside a modern computer chip!</p>
                <ul>
                    <li><strong>Bit:</strong> The smallest unit of digital data, holding either a 0 (voltage LOW) or 1 (voltage HIGH).</li><li><strong>Byte:</strong> A bundle of 8 bits capable of representing $2^8 = 256$ unique symbols or numbers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Combinations} = 2^N \quad (N = \text{number of bits})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>The Mechanical Clock of the CPU</h3>
                <p>A computer processor has an internal heartbeat called the clock. With every tick of this clock, instructions march through the chip in perfect synchrony. When a computer runs at 3 gigahertz (GHz), its heartbeat ticks 3 billion times per second!</p>
                <p>The clock ensures that data travelling through silicon wires arrives at logic gates before the next calculation begins, preventing digital chaos.</p>
                <ul>
                    <li><strong>Clock Cycle:</strong> The duration between two consecutive voltage pulses ($T_{\text{clk}} = 1/f$).</li><li><strong>Gigahertz (GHz):</strong> One billion clock cycles executed per second.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{cycle}} = \frac{1}{f_{\text{clock}}} = \frac{1}{3 \times 10^9 \text{ Hz}} \approx 0.333 \text{ ns}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Hardware vs Software</h3>
                <p>Hardware is the physical machine you can touch—the silicon chips, circuit boards, memory sticks, and screens. Software is the intangible set of instructions that tells the hardware what to do.</p>
                <p>Alan Turing proved that a single machine with a simple set of instructions can simulate any other calculation machine in existence. This is called a Universal Turing Machine.</p>
                <ul>
                    <li><strong>Hardware:</strong> Physical silicon transistors, copper interconnects, and package pins.</li><li><strong>Software:</strong> Ordered sequence of machine code instructions stored in memory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{System} = \text{Hardware (Silicon)} + \text{Software (Instructions)}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Binary Number & Clock Cycle Calculator</div>
            <div class="lab-subtitle">Experiment with bit widths and clock frequencies to calculate available state combinations and cycle times.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bit Width ($N$ bits)</span><span class="ctrl-val" id="bits_l1_val">8</span></div>
                    <input type="range" class="ctrl-slider" id="bits_l1" min="1" max="16" step="1" value="8" oninput="document.getElementById('bits_l1_val').innerText = this.value + ''; updateLab_computing_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Clock Frequency (GHz)</span><span class="ctrl-val" id="freq_l1_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="freq_l1" min="0.5" max="5.0" step="0.1" value="3.0" oninput="document.getElementById('freq_l1_val').innerText = this.value + ''; updateLab_computing_1();">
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
                <div class="ro-label">Distinct States ($2^N$)</div>
                <div class="ro-val" id="comb_out_l1">256</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Clock Cycle Period ($T_{clk}$)</div>
                <div class="ro-val" id="cycle_out_l1">0.333 ns</div>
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
        <div class="quiz-q-wrap" id="q-computing_l1_q1">
            <div class="quiz-q-text">What is the smallest unit of digital data in a computing system?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l1_q1', 0)">A) A Bit (holding 0 or 1)</button>                <button class="quiz-option" onclick="checkQuiz('computing_l1_q1', 1)">B) A Byte (8 bits)</button>                <button class="quiz-option" onclick="checkQuiz('computing_l1_q1', 2)">C) A Gigabyte</button>                <button class="quiz-option" onclick="checkQuiz('computing_l1_q1', 3)">D) A Megahertz</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-computing_l1_q2">
            <div class="quiz-q-text">How many distinct states can be represented with an 8-bit byte?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l1_q2', 0)">A) 256 states ($2^8$)</button>                <button class="quiz-option" onclick="checkQuiz('computing_l1_q2', 1)">B) 64 states</button>                <button class="quiz-option" onclick="checkQuiz('computing_l1_q2', 2)">C) 128 states</button>                <button class="quiz-option" onclick="checkQuiz('computing_l1_q2', 3)">D) 1024 states</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-computing_l1_q3">
            <div class="quiz-q-text">If a CPU runs at 2 GHz, what is the duration of one clock cycle?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l1_q3', 0)">A) 0.5 nanoseconds</button>                <button class="quiz-option" onclick="checkQuiz('computing_l1_q3', 1)">B) 2.0 seconds</button>                <button class="quiz-option" onclick="checkQuiz('computing_l1_q3', 2)">C) 1.0 microsecond</button>                <button class="quiz-option" onclick="checkQuiz('computing_l1_q3', 3)">D) 5.0 picoseconds</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Computing Foundations Certificate</h4>
            <p>Conferred for mastering binary logic representation, digital clock cycles, and universal computing concepts.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscmp1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: BOOLEAN LOGIC & DIGITAL GATES -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Boolean Logic & Digital Gates</div>
            <div class="level-subtitle">Constructing complex arithmetic circuits from basic logic primitives: AND, OR, NOT, NAND, XOR, and binary full adders.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Fundamental Logic Gates</h3>
                <p>Every arithmetic calculation in a CPU is assembled from Boolean logic gates. Claude Shannon proved in 1937 that electrical switches could implement George Boole's algebra. The basic gates are AND, OR, and NOT.</p>
                <p>NAND and NOR gates are known as universal gates because any digital logic function in the universe can be constructed solely from interconnected NAND gates.</p>
                <ul>
                    <li><strong>AND Gate:</strong> Output is 1 if and only if all inputs are 1 ($Y = A \cdot B$).</li><li><strong>XOR Gate:</strong> Exclusive OR outputs 1 if inputs differ ($Y = A \oplus B = A\overline{B} + \overline{A}B$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Y_{\text{XOR}} = A \oplus B = (A + B) \cdot \overline{A \cdot B}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Binary Addition & The Full Adder</h3>
                <p>To add two 1-bit numbers, a Half Adder uses an XOR gate for the Sum and an AND gate for the Carry. To chain multi-bit additions together, a Full Adder accepts an additional Carry-In bit ($C_{\text{in}}$).</p>
                <p>Chaining $N$ full adders creates a Ripple Carry Adder (RCA). While simple, the delay scales linearly as $O(N)$ because the carry bit must ripple across every stage.</p>
                <ul>
                    <li><strong>Sum Bit:</strong> $S = A \oplus B \oplus C_{\text{in}}$.</li><li><strong>Carry Out Bit:</strong> $C_{\text{out}} = (A \cdot B) + (C_{\text{in}} \cdot (A \oplus B))$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$S = A \oplus B \oplus C_{\text{in}}, \quad C_{\text{out}} = A \cdot B + C_{\text{in}} \cdot (A \oplus B)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Multiplexers & Data Routing</h3>
                <p>A multiplexer (MUX) acts as a digital train switch, selecting one of many input signals and forwarding it to a single output line based on control select lines.</p>
                <p>A $2^k$-to-1 multiplexer uses $k$ control lines to steer data across CPU buses, register files, and arithmetic logic units.</p>
                <ul>
                    <li><strong>2:1 MUX Equation:</strong> $Y = \overline{S} \cdot A + S \cdot B$.</li><li><strong>Demultiplexer (DEMUX):</strong> Reverses the multiplexer operation, directing one input to $2^k$ outputs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Y = \overline{S} \cdot A + S \cdot B$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Ripple Carry Adder Delay Simulator</div>
            <div class="lab-subtitle">Simulate carry-propagation delay and gate count across multi-bit ripple adders.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Adder Bit Width ($N$)</span><span class="ctrl-val" id="adder_bits_l2_val">16</span></div>
                    <input type="range" class="ctrl-slider" id="adder_bits_l2" min="4" max="64" step="4" value="16" oninput="document.getElementById('adder_bits_l2_val').innerText = this.value + ''; updateLab_computing_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Per-Stage Carry Delay (ps)</span><span class="ctrl-val" id="gate_delay_l2_val">35</span></div>
                    <input type="range" class="ctrl-slider" id="gate_delay_l2" min="10" max="100" step="5" value="35" oninput="document.getElementById('gate_delay_l2_val').innerText = this.value + ''; updateLab_computing_2();">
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
                <div class="ro-label">Worst-Case Delay ($T_{carry}$)</div>
                <div class="ro-val" id="total_delay_l2">560 ps</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Theoretical Max Frequency</div>
                <div class="ro-val" id="max_freq_l2">1.79 GHz</div>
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
        <div class="quiz-q-wrap" id="q-computing_l2_q1">
            <div class="quiz-q-text">Why is the NAND gate called a 'universal gate'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l2_q1', 0)">A) Any Boolean function can be implemented solely using NAND gates</button>                <button class="quiz-option" onclick="checkQuiz('computing_l2_q1', 1)">B) It requires zero electrical current to switch</button>                <button class="quiz-option" onclick="checkQuiz('computing_l2_q1', 2)">C) It operates at infinite clock frequency</button>                <button class="quiz-option" onclick="checkQuiz('computing_l2_q1', 3)">D) It connects directly to memory without wires</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-computing_l2_q2">
            <div class="quiz-q-text">What is the logical equation for the Sum bit ($S$) of a 1-bit full adder?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l2_q2', 0)">A) $S = A \oplus B \oplus C_{\text{in}}$</button>                <button class="quiz-option" onclick="checkQuiz('computing_l2_q2', 1)">B) $S = A \cdot B \cdot C_{\text{in}}$</button>                <button class="quiz-option" onclick="checkQuiz('computing_l2_q2', 2)">C) $S = A + B + C_{\text{in}}$</button>                <button class="quiz-option" onclick="checkQuiz('computing_l2_q2', 3)">D) $S = \overline{A \cdot B}</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-computing_l2_q3">
            <div class="quiz-q-text">In a 32-bit ripple carry adder where each stage has a 25 ps carry delay, what is total delay?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l2_q3', 0)">A) 800 ps</button>                <button class="quiz-option" onclick="checkQuiz('computing_l2_q3', 1)">B) 25 ps</button>                <button class="quiz-option" onclick="checkQuiz('computing_l2_q3', 2)">C) 3,200 ps</button>                <button class="quiz-option" onclick="checkQuiz('computing_l2_q3', 3)">D) 100 ps</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Digital Logic & Combinational Circuits Certificate</h4>
            <p>Conferred for proficiency in Boolean algebra, digital logic synthesis, full adders, and multiplexer routing networks.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscmp2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: VON NEUMANN ARCHITECTURE & STORED PROGRAMS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Von Neumann Architecture & Stored Programs</div>
            <div class="level-subtitle">The CPU datapath: program counter, instruction memory, register files, arithmetic logic units, and memory buses.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Stored-Program Concept</h3>
                <p>Before John von Neumann's 1945 report, computers like ENIAC were rewired by hand with patch cables to run different programs. The von Neumann architecture revolutionized computing by storing instructions and program data in the same unified memory space.</p>
                <p>The core CPU cycle is: Fetch the instruction from memory, Decode what operation to perform, Execute the operation on registers, and Write-Back the result.</p>
                <ul>
                    <li><strong>Program Counter (PC):</strong> Register holding the memory address of the next instruction to execute.</li><li><strong>Von Neumann Bottleneck:</strong> Data throughput limit caused by sharing a single physical bus between code and data.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CPI} = \frac{\text{Total Clock Cycles}}{\text{Total Instructions Executed}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Arithmetic Logic Unit (ALU) & Datapath</h3>
                <p>The ALU is the computational core of the processor. It takes operands from general-purpose registers, executes arithmetic (ADD, SUB, MUL) or logical (AND, OR, SLL) operations, and flags status bits (Zero, Negative, Carry, Overflow).</p>
                <p>Bypass networks and multiplexers steer ALU outputs directly to subsequent instructions to avoid waiting for slow memory round-trips.</p>
                <ul>
                    <li><strong>Register File:</strong> High-speed SRAM storage inside the CPU (e.g., 32 registers of 64 bits each).</li><li><strong>Status Flags:</strong> Zero ($Z$), Carry ($C$), Negative ($N$), and Overflow ($V$) determining conditional branch outcomes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Execution Time} = I \times \text{CPI} \times T_{\text{clk}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>The Memory Hierarchy Principle</h3>
                <p>CPU transistors switch in picoseconds, but off-chip DRAM takes tens of nanoseconds. To bridge this 100x speed disparity, computer architects organize storage in a hierarchy: Registers $\rightarrow$ L1 Cache $\rightarrow$ L2 Cache $\rightarrow$ L3 Cache $\rightarrow$ Main DRAM $\rightarrow$ NVMe SSD.</p>
                <p>The hierarchy exploits two fundamental empirical laws: Temporal Locality (recently accessed items will be accessed again soon) and Spatial Locality (nearby memory addresses will be accessed soon).</p>
                <ul>
                    <li><strong>L1 Cache:</strong> 32–64 KB on-chip SRAM operating in 1–4 clock cycles.</li><li><strong>Cache Hit Rate:</strong> Percentage of memory accesses satisfied without going to slower lower levels.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AMAT} = T_{\text{L1}} + (1 - H_{\text{L1}}) \times T_{\text{miss}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Average Memory Access Time (AMAT) Lab</div>
            <div class="lab-subtitle">Calculate effective memory latency by tuning L1 cache hit rate and DRAM penalty.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>L1 Cache Hit Rate (%)</span><span class="ctrl-val" id="l1_hit_l3_val">95</span></div>
                    <input type="range" class="ctrl-slider" id="l1_hit_l3" min="80" max="99" step="1" value="95" oninput="document.getElementById('l1_hit_l3_val').innerText = this.value + ''; updateLab_computing_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>DRAM Miss Latency (ns)</span><span class="ctrl-val" id="dram_lat_l3_val">60</span></div>
                    <input type="range" class="ctrl-slider" id="dram_lat_l3" min="40" max="120" step="5" value="60" oninput="document.getElementById('dram_lat_l3_val').innerText = this.value + ''; updateLab_computing_3();">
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
                <div class="ro-label">AMAT (Effective Latency)</div>
                <div class="ro-val" id="amat_out_l3">4.00 ns</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Speedup vs Direct DRAM</div>
                <div class="ro-val" id="speedup_l3">15.0x</div>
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
        <div class="quiz-q-wrap" id="q-computing_l3_q1">
            <div class="quiz-q-text">What is the primary constraint known as the 'Von Neumann Bottleneck'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l3_q1', 0)">A) Shared throughput limits between instruction fetch and data memory on a single bus</button>                <button class="quiz-option" onclick="checkQuiz('computing_l3_q1', 1)">B) Overheating of CPU transistors at room temperature</button>                <button class="quiz-option" onclick="checkQuiz('computing_l3_q1', 2)">C) Inability of computers to calculate floating-point numbers</button>                <button class="quiz-option" onclick="checkQuiz('computing_l3_q1', 3)">D) Failure of Boolean logic gates to invert signals</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-computing_l3_q2">
            <div class="quiz-q-text">Which memory locality principle states that memory addresses physically close to recent accesses are likely to be accessed soon?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l3_q2', 0)">A) Spatial Locality</button>                <button class="quiz-option" onclick="checkQuiz('computing_l3_q2', 1)">B) Temporal Locality</button>                <button class="quiz-option" onclick="checkQuiz('computing_l3_q2', 2)">C) Relational Locality</button>                <button class="quiz-option" onclick="checkQuiz('computing_l3_q2', 3)">D) Atomic Locality</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-computing_l3_q3">
            <div class="quiz-q-text">If L1 cache hit rate is 95%, L1 latency is 1 ns, and miss latency is 60 ns, what is the AMAT?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l3_q3', 0)">A) 4.0 ns</button>                <button class="quiz-option" onclick="checkQuiz('computing_l3_q3', 1)">B) 61.0 ns</button>                <button class="quiz-option" onclick="checkQuiz('computing_l3_q3', 2)">C) 3.0 ns</button>                <button class="quiz-option" onclick="checkQuiz('computing_l3_q3', 3)">D) 57.0 ns</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Computer Architecture & Stored-Program Certificate</h4>
            <p>Conferred for mastery of von Neumann datapaths, CPU instruction cycles, register files, and multi-tier memory hierarchies.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscmp3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: INSTRUCTION SET ARCHITECTURES & PIPELINING -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Instruction Set Architectures & Pipelining</div>
            <div class="level-subtitle">RISC-V vs CISC ISA design, 5-stage classic RISC pipelines, data forwarding, hazards, and dynamic branch prediction.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>RISC vs CISC Architecture</h3>
                <p>The Instruction Set Architecture (ISA) is the contract between hardware and software. CISC (Complex Instruction Set Computer, e.g. x86) provides dense, variable-length instructions that perform multi-step memory-to-register operations.</p>
                <p>RISC (Reduced Instruction Set Computer, e.g. RISC-V, ARM) simplifies instructions to uniform 32-bit words, restricts memory access strictly to LOAD/STORE primitives, and optimizes the processor for high-frequency pipelining.</p>
                <ul>
                    <li><strong>RISC-V ISA:</strong> Open standard modular architecture with base integer (RV32I/RV64I) and extensions (M, A, F, D, C, V).</li><li><strong>Iron Law of Processor Performance:</strong> Time = (Instructions/Program) $\times$ (Cycles/Instruction) $\times$ (Clock Cycle Time).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CPU Time} = N_{\text{inst}} \times \text{CPI} \times T_{\text{clk}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>The Classic 5-Stage RISC Pipeline</h3>
                <p>Pipelining divides instruction execution into independent sequential stages: Instruction Fetch (IF), Instruction Decode (ID), Execute (EX), Memory Access (MEM), and Write-Back (WB).</p>
                <p>Under ideal conditions with all pipeline stages fully occupied, the processor completes one instruction every clock cycle (CPI $\rightarrow 1$), achieving an $N$-fold throughput speedup equal to pipeline depth.</p>
                <ul>
                    <li><strong>Pipeline Registers:</strong> Latches separating stages to store intermediate instruction states.</li><li><strong>Throughput Speedup:</strong> Ideal speedup equals the number of pipeline stages ($k = 5$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Speedup}_{\text{ideal}} = \frac{k \times N}{k + N - 1} \xrightarrow{N \to \infty} k$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Pipeline Hazards & Forwarding</h3>
                <p>Real pipelines experience hazards that stall execution: Structural Hazards (hardware resource conflict), Data Hazards (read-after-write dependencies), and Control Hazards (conditional branches altering program counter).</p>
                <p>Data forwarding (bypassing) wires the output of the EX and MEM stages directly back into the ALU inputs, eliminating RAW stalls for most arithmetic dependencies. Dynamic branch predictors (2-bit saturating counters, TAGE) predict branch paths with &gt;95% accuracy.</p>
                <ul>
                    <li><strong>RAW Hazard:</strong> Instruction $j$ tries to read a source register before instruction $i$ writes it.</li><li><strong>Branch Penalty:</strong> Cycles wasted flushing speculative instructions when a branch is mispredicted.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CPI}_{\text{real}} = 1 + \text{Stall}_{\text{data}} + \text{Stall}_{\text{control}} + \text{Stall}_{\text{structural}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">5-Stage Pipeline Hazard & Stalling Simulator</div>
            <div class="lab-subtitle">Quantify real CPI and performance degradation caused by data dependencies and branch mispredictions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Branch Misprediction Rate (%)</span><span class="ctrl-val" id="branch_mis_l4_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="branch_mis_l4" min="1" max="20" step="1" value="5" oninput="document.getElementById('branch_mis_l4_val').innerText = this.value + ''; updateLab_computing_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Load-Use Stall Frequency (%)</span><span class="ctrl-val" id="load_stall_l4_val">15</span></div>
                    <input type="range" class="ctrl-slider" id="load_stall_l4" min="5" max="40" step="5" value="15" oninput="document.getElementById('load_stall_l4_val').innerText = this.value + ''; updateLab_computing_4();">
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
                <div class="ro-val" id="real_cpi_l4">1.30</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Pipeline Efficiency</div>
                <div class="ro-val" id="pipe_eff_l4">76.9%</div>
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
        <div class="quiz-q-wrap" id="q-computing_l4_q1">
            <div class="quiz-q-text">In the Iron Law of Processor Performance, what are the three multiplying factors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l4_q1', 0)">A) Instruction count, Cycles Per Instruction (CPI), and Clock cycle time</button>                <button class="quiz-option" onclick="checkQuiz('computing_l4_q1', 1)">B) Transistor count, Die area, and Power supply voltage</button>                <button class="quiz-option" onclick="checkQuiz('computing_l4_q1', 2)">C) Cache capacity, DRAM bandwidth, and Bus width</button>                <button class="quiz-option" onclick="checkQuiz('computing_l4_q1', 3)">D) Clock frequency, Thermal design power, and Gate oxide thickness</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-computing_l4_q2">
            <div class="quiz-q-text">What is the function of data forwarding (bypassing) in a pipelined CPU?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l4_q2', 0)">A) Routes calculated values from EX/MEM stages directly to ALU inputs to prevent RAW stalls</button>                <button class="quiz-option" onclick="checkQuiz('computing_l4_q2', 1)">B) Compresses instructions to save memory space</button>                <button class="quiz-option" onclick="checkQuiz('computing_l4_q2', 2)">C) Overclocks the clock generator during floating-point loops</button>                <button class="quiz-option" onclick="checkQuiz('computing_l4_q2', 3)">D) Shuts down unused logic gates to save leakage power</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-computing_l4_q3">
            <div class="quiz-q-text">What type of hazard occurs when a conditional branch changes the instruction fetch flow?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l4_q3', 0)">A) Control Hazard</button>                <button class="quiz-option" onclick="checkQuiz('computing_l4_q3', 1)">B) Structural Hazard</button>                <button class="quiz-option" onclick="checkQuiz('computing_l4_q3', 2)">C) Data Hazard</button>                <button class="quiz-option" onclick="checkQuiz('computing_l4_q3', 3)">D) Thermal Hazard</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Instruction Set Architecture & Pipelining Engineer</h4>
            <p>Conferred for expertise in RISC-V microarchitecture, 5-stage pipelining, hazard resolution, and branch prediction systems.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscmp4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: VIRTUAL MEMORY, OS & CONCURRENCY -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Virtual Memory, OS & Concurrency</div>
            <div class="level-subtitle">Paging mechanics, multi-level Translation Lookaside Buffers (TLB), context switching, cache coherence (MESI), and lock-free concurrency.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Virtual Memory & Multi-Level Paging</h3>
                <p>Virtual memory provides every process with the illusion of an isolated, contiguous, multi-terabyte address space. The Memory Management Unit (MMU) translates virtual addresses ($VA$) into physical DRAM addresses ($PA$) using hierarchical page tables.</p>
                <p>In 64-bit architectures (e.g. x86-64 4-level or 5-level paging), walking page tables takes up to 4–5 DRAM round-trips. The Translation Lookaside Buffer (TLB) caches translations on-chip to achieve sub-nanosecond lookups.</p>
                <ul>
                    <li><strong>Page Table Walk:</strong> Hardware state machine traversing page directories on a TLB miss.</li><li><strong>Huge Pages:</strong> 2 MB or 1 GB pages that reduce TLB footprint for high-throughput databases and AI workloads.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{VA} = [\text{VPN}_3 \mid \text{VPN}_2 \mid \text{VPN}_1 \mid \text{VPN}_0 \mid \text{Offset}]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Cache Coherence & Snooping Protocols</h3>
                <p>When multiple CPU cores have private L1/L2 caches holding copies of the same physical memory address, writes by one core must be immediately visible to other cores to prevent stale data corruption.</p>
                <p>The MESI protocol manages line states across shared interconnect buses: Modified (dirty, private), Exclusive (clean, private), Shared (clean, readable by multiple cores), and Invalid (stale).</p>
                <ul>
                    <li><strong>False Sharing:</strong> Two threads modifying distinct variables on the same 64-byte cache line causing ping-pong invalidations.</li><li><strong>Bus Snooping vs Directory:</strong> Snooping broadcasts coherence on small core counts; directory-based tracks sharers for high-core count servers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MESI States} = \{\text{Modified}, \text{Exclusive}, \text{Shared}, \text{Invalid}\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Concurrency Primitives & Memory Models</h3>
                <p>Multi-threaded synchronization relies on hardware atomic primitives like Compare-And-Swap (CAS) or Load-Reserved/Store-Conditional (LR/SC). These guarantee linearizable updates without coarse OS mutex locks.</p>
                <p>Hardware memory consistency models (Sequential Consistency, TSO, ARM Weak Ordering) define the valid orderings of memory reads and writes across cores, requiring explicit memory fences (MB, DMB) to enforce order.</p>
                <ul>
                    <li><strong>CAS Primitive:</strong> $\text{CAS}(\&V, \text{expected}, \text{new})$ atomically updates $V$ if $V == \text{expected}$.</li><li><strong>Total Store Order (TSO):</strong> x86 memory model guaranteeing stores are ordered after earlier loads.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CAS}(P, \text{old}, \text{new}) \implies \text{atomic if } (*P == \text{old}) \{ *P = \text{new}; \text{return true}; \}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Multi-Level Page Table & TLB Reach Simulator</div>
            <div class="lab-subtitle">Calculate TLB reach and memory overhead for 4 KB standard pages vs 2 MB huge pages.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>L1 D-TLB Entries</span><span class="ctrl-val" id="tlb_entries_l5_val">64</span></div>
                    <input type="range" class="ctrl-slider" id="tlb_entries_l5" min="32" max="256" step="32" value="64" oninput="document.getElementById('tlb_entries_l5_val').innerText = this.value + ''; updateLab_computing_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Page Size Mode</span><span class="ctrl-val" id="page_size_l5_val">0</span></div>
                    <input type="range" class="ctrl-slider" id="page_size_l5" min="0" max="1" step="1" value="0" oninput="document.getElementById('page_size_l5_val').innerText = this.value + ''; updateLab_computing_5();">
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
                <div class="ro-label">Total TLB Memory Reach</div>
                <div class="ro-val" id="reach_out_l5">256 KB</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Table Walk Latency Penalty</div>
                <div class="ro-val" id="miss_cost_l5">45 ns</div>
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
        <div class="quiz-q-wrap" id="q-computing_l5_q1">
            <div class="quiz-q-text">What performance degradation is caused when two threads modify distinct variables located on the exact same 64-byte cache line?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l5_q1', 0)">A) False Sharing</button>                <button class="quiz-option" onclick="checkQuiz('computing_l5_q1', 1)">B) Page Fault Thrashing</button>                <button class="quiz-option" onclick="checkQuiz('computing_l5_q1', 2)">C) Branch Misprediction</button>                <button class="quiz-option" onclick="checkQuiz('computing_l5_q1', 3)">D) Deadlock</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-computing_l5_q2">
            <div class="quiz-q-text">What is the purpose of the Translation Lookaside Buffer (TLB)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l5_q2', 0)">A) Caches virtual-to-physical address translations to prevent expensive page table walks</button>                <button class="quiz-option" onclick="checkQuiz('computing_l5_q2', 1)">B) Buffers instructions during branch prediction stalls</button>                <button class="quiz-option" onclick="checkQuiz('computing_l5_q2', 2)">C) Stores operating system system call parameters</button>                <button class="quiz-option" onclick="checkQuiz('computing_l5_q2', 3)">D) Directs network packets to Ethernet ports</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-computing_l5_q3">
            <div class="quiz-q-text">Which state in the MESI protocol represents a cache line that is modified (dirty) and present ONLY in this core's cache?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l5_q3', 0)">A) Modified (M)</button>                <button class="quiz-option" onclick="checkQuiz('computing_l5_q3', 1)">B) Exclusive (E)</button>                <button class="quiz-option" onclick="checkQuiz('computing_l5_q3', 2)">C) Shared (S)</button>                <button class="quiz-option" onclick="checkQuiz('computing_l5_q3', 3)">D) Invalid (I)</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Operating Systems & Virtual Memory Systems Architect</h4>
            <p>Conferred for mastery of hierarchical page tables, TLB microarchitectures, MESI cache coherence, and hardware concurrency models.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscmp5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: OUT-OF-ORDER EXECUTION & DISTRIBUTED CONSENSUS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Out-of-Order Execution & Distributed Consensus</div>
            <div class="level-subtitle">Tomasulo's algorithm, Reorder Buffers (ROB), SIMD/Vector units, Raft/Paxos consensus, and the CAP theorem.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Tomasulo's Algorithm & Speculative Out-of-Order</h3>
                <p>Modern superscalar processors achieve high IPC (Instructions Per Cycle) by executing instructions out of program order whenever their operands become ready. Robert Tomasulo developed reservation stations to track dataflow dynamically in hardware.</p>
                <p>A Reorder Buffer (ROB) ensures that while instructions execute out-of-order, they commit in strict architectural program order, preserving precise exception handling and speculative state rollback.</p>
                <ul>
                    <li><strong>Reservation Stations:</strong> Buffer holding instruction operands until dependencies resolve on the Common Data Bus (CDB).</li><li><strong>Register Renaming:</strong> Eliminates false WAR (write-after-read) and WAW (write-after-write) register dependencies.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Commit Stage} \implies \text{In-Order Retirement via FIFO ROB}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>SIMD, Vector Processing & Matrix Engines</h3>
                <p>Single Instruction Multiple Data (SIMD) architectures (AVX-512, ARM SVE, RISC-V Vector) execute one operation across 512-bit registers containing multiple packed floating-point numbers.</p>
                <p>Modern AI accelerators push this to 2D matrix multiplication units (Systolic Arrays, Tensor Cores), computing $4096$ multiply-accumulate (MAC) operations in a single clock cycle at peak operational intensity.</p>
                <ul>
                    <li><strong>Systolic Array:</strong> Rhythmic grid of processing elements passing data directly to neighbors without register file bandwidth bottlenecks.</li><li><strong>Roofline Model:</strong> Bounds performance by memory bandwidth vs compute peak (FLOPs/Byte).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Attainable Performance} = \min(\text{Peak FLOP/s}, \text{Intensity} \times \text{Bandwidth})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Distributed Systems & Consensus Protocols</h3>
                <p>When computing scales beyond a single die across thousands of network-connected nodes, failures become the norm. The CAP theorem proves that a distributed data store can guarantee at most two of: Consistency, Availability, and Partition tolerance.</p>
                <p>Consensus algorithms like Paxos and Raft establish state machine replication over asynchronous networks by electing leaders and achieving majority quorums ($Q = \lfloor N/2 
floor + 1$).</p>
                <ul>
                    <li><strong>Raft Consensus:</strong> Leader election, log replication, and commit index advancement across quorums.</li><li><strong>FLP Impossibility:</strong> Proves no asynchronous consensus protocol can guarantee termination with even one unannounced crash.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q = \left\lfloor \frac{N}{2} \right\rfloor + 1 \quad (\text{Majority Quorum})$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Roofline Model & Arithmetic Intensity Lab</div>
            <div class="lab-subtitle">Determine whether an algorithm is memory-bandwidth bound or compute-bound on modern accelerator architectures.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operational Intensity (FLOPs/Byte)</span><span class="ctrl-val" id="intensity_l6_val">8</span></div>
                    <input type="range" class="ctrl-slider" id="intensity_l6" min="0.5" max="64" step="0.5" value="8" oninput="document.getElementById('intensity_l6_val').innerText = this.value + ''; updateLab_computing_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Memory Bandwidth (TB/s)</span><span class="ctrl-val" id="bw_l6_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="bw_l6" min="1" max="10" step="0.5" value="3.0" oninput="document.getElementById('bw_l6_val').innerText = this.value + ''; updateLab_computing_6();">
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
                <div class="ro-label">Attainable Performance</div>
                <div class="ro-val" id="perf_out_l6">24.0 TFLOP/s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Operational Regime</div>
                <div class="ro-val" id="bound_regime_l6">Memory-Bound</div>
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
        <div class="quiz-q-wrap" id="q-computing_l6_q1">
            <div class="quiz-q-text">What is the primary role of the Reorder Buffer (ROB) in an out-of-order processor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l6_q1', 0)">A) Enforces in-order instruction retirement to maintain precise architectural state</button>                <button class="quiz-option" onclick="checkQuiz('computing_l6_q1', 1)">B) Interprets machine code into micro-ops</button>                <button class="quiz-option" onclick="checkQuiz('computing_l6_q1', 2)">C) Caches virtual address translations</button>                <button class="quiz-option" onclick="checkQuiz('computing_l6_q1', 3)">D) Powers down idle execution units</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-computing_l6_q2">
            <div class="quiz-q-text">According to the Roofline Model, what determines whether a kernel is memory-bandwidth bound?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l6_q2', 0)">A) If its operational intensity (FLOPs/Byte) multiplied by bandwidth is less than peak FLOP/s</button>                <button class="quiz-option" onclick="checkQuiz('computing_l6_q2', 1)">B) If the clock frequency is higher than 4 GHz</button>                <button class="quiz-option" onclick="checkQuiz('computing_l6_q2', 2)">C) If it uses more than 32 registers</button>                <button class="quiz-option" onclick="checkQuiz('computing_l6_q2', 3)">D) If the chip uses DDR5 instead of HBM3</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-computing_l6_q3">
            <div class="quiz-q-text">In a 5-node Raft consensus cluster, what is the minimum quorum size required to elect a leader and commit logs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l6_q3', 0)">A) 3 nodes</button>                <button class="quiz-option" onclick="checkQuiz('computing_l6_q3', 1)">B) 5 nodes</button>                <button class="quiz-option" onclick="checkQuiz('computing_l6_q3', 2)">C) 2 nodes</button>                <button class="quiz-option" onclick="checkQuiz('computing_l6_q3', 3)">D) 4 nodes</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Distinguished Computing Systems Scientist</h4>
            <p>Conferred for groundbreaking contributions to out-of-order superscalar microarchitectures, systolic array engines, and distributed fault-tolerant consensus systems.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscmp6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: QUANTUM COMPUTING & NEUROMORPHIC FRONTIERS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">Quantum Computing & Neuromorphic Frontiers</div>
            <div class="level-subtitle">Qubits, Bloch sphere, quantum superposition, entanglement, Grover & Shor algorithms, spintronics, and event-driven neuromorphic spikes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Quantum Bits & The Bloch Sphere</h3>
                <p>While classical bits are strictly 0 or 1, a quantum bit (qubit) exists in a complex linear superposition state: $|\psi\rangle = \alpha|0\rangle + \beta|1\rangle$, where $\alpha$ and $\beta$ are complex probability amplitudes such that $|\alpha|^2 + |\beta|^2 = 1$.</p>
                <p>Geometrically, any pure single-qubit state can be represented as a point on the surface of the 3D unit Bloch sphere, parametrized by angles $\theta$ and $\phi$. Single-qubit quantum logic gates (Hadamard, Pauli-X, Phase-S) correspond to unitary rotations of this state vector.</p>
                <ul>
                    <li><strong>Hadamard Gate ($H$):</strong> Creates an equal superposition state: $H|0\rangle = \frac{|0\rangle + |1\rangle}{\sqrt{2}}$.</li><li><strong>No-Cloning Theorem:</strong> Fundamental physics law proving an unknown quantum state cannot be copied.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$|\psi\rangle = \cos\left(\frac{\theta}{2}\right)|0\rangle + e^{i\phi}\sin\left(\frac{\theta}{2}\right)|1\rangle$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantum Entanglement & Algorithmic Speedup</h3>
                <p>When two or more qubits interact, they can form entangled states (e.g. Bell states $|\Phi^+\rangle = \frac{|00\rangle + |11\rangle}{\sqrt{2}}$) where measuring one qubit instantaneously determines the state of the other, regardless of spatial distance.</p>
                <p>An $N$-qubit quantum register spans an exponentially vast state space of $2^N$ simultaneous complex amplitudes. Shor's algorithm utilizes quantum Fourier transforms to factor integers in polynomial time $O((\log N)^3)$, while Grover's algorithm searches unstructured databases in $O(\sqrt{N})$ time.</p>
                <ul>
                    <li><strong>Quantum Supremacy:</strong> Demonstrating a programmable quantum processor performing a calculation intractable on any classical supercomputer.</li><li><strong>Quantum Error Correction (Surface Codes):</strong> Distributing logical qubit information across hundreds of physical noisy physical qubits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$|\Phi^+\rangle = \frac{|00\rangle + |11\rangle}{\sqrt{2}}, \quad \text{Dim}(\mathcal{H}_N) = 2^N$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Neuromorphic Event-Driven Computing</h3>
                <p>Classical von Neumann chips waste &gt;80% of their power shuttling data across memory buses. Neuromorphic architectures (Intel Loihi, IBM TrueNorth) mimic biological brains by co-locating synaptic weight storage and computation in spiking neurons.</p>
                <p>Computing is entirely event-driven: neurons consume power only when transmitting discrete action potentials (spikes), unlocking order-of-magnitude energy efficiencies for real-time edge sensory processing.</p>
                <ul>
                    <li><strong>Spike-Timing-Dependent Plasticity (STDP):</strong> Biological learning rule updating synaptic weights based on pre- and post-synaptic firing times.</li><li><strong>Memristive Crossbars:</strong> Non-volatile resistance crossbars executing analog vector-matrix multiplication at zero bus data movement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tau_m \frac{dV(t)}{dt} = -(V(t) - V_{\text{rest}}) + R_m I(t)$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Quantum Register State Space & Entanglement Lab</div>
            <div class="lab-subtitle">Explore exponential quantum state space scaling and calculate classical memory required to simulate $N$ entangled qubits.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Number of Entangled Qubits ($N$)</span><span class="ctrl-val" id="qubits_l7_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="qubits_l7" min="5" max="40" step="1" value="20" oninput="document.getElementById('qubits_l7_val').innerText = this.value + ''; updateLab_computing_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Two-Qubit Gate Fidelity (%)</span><span class="ctrl-val" id="fidelity_l7_val">99.5</span></div>
                    <input type="range" class="ctrl-slider" id="fidelity_l7" min="95.0" max="99.9" step="0.1" value="99.5" oninput="document.getElementById('fidelity_l7_val').innerText = this.value + ''; updateLab_computing_7();">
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
                <div class="ro-label">Simultaneous State Amplitudes ($2^N$)</div>
                <div class="ro-val" id="amplitudes_l7">1,048,576</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Classical RAM to Simulate</div>
                <div class="ro-val" id="ram_req_l7">16 MB</div>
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
        <div class="quiz-q-wrap" id="q-computing_l7_q1">
            <div class="quiz-q-text">What is the dimensionality of the Hilbert space for a quantum register of $N$ qubits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l7_q1', 0)">A) $2^N$</button>                <button class="quiz-option" onclick="checkQuiz('computing_l7_q1', 1)">B) $2N$</button>                <button class="quiz-option" onclick="checkQuiz('computing_l7_q1', 2)">C) $N^2$</button>                <button class="quiz-option" onclick="checkQuiz('computing_l7_q1', 3)">D) $N!$</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-computing_l7_q2">
            <div class="quiz-q-text">Which fundamental quantum mechanical theorem forbids creating an exact duplicate of an arbitrary unknown quantum state?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l7_q2', 0)">A) The No-Cloning Theorem</button>                <button class="quiz-option" onclick="checkQuiz('computing_l7_q2', 1)">B) Bell's Theorem</button>                <button class="quiz-option" onclick="checkQuiz('computing_l7_q2', 2)">C) Heisenberg Uncertainty Principle</button>                <button class="quiz-option" onclick="checkQuiz('computing_l7_q2', 3)">D) The Pauli Exclusion Principle</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-computing_l7_q3">
            <div class="quiz-q-text">What is the primary power-saving principle of neuromorphic spiking neural network chips?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('computing_l7_q3', 0)">A) Event-driven computation where energy is consumed only when discrete spikes occur</button>                <button class="quiz-option" onclick="checkQuiz('computing_l7_q3', 1)">B) Refrigerating the silicon die to liquid nitrogen temperatures</button>                <button class="quiz-option" onclick="checkQuiz('computing_l7_q3', 2)">C) Executing instructions in purely random order</button>                <button class="quiz-option" onclick="checkQuiz('computing_l7_q3', 3)">D) Eliminating all arithmetic logic units from the substrate</button>
            </div>
            <div class="quiz-explanation" id="exp-computing_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Computing Systems & Architecture Fellow</h4>
            <p>Conferred for lifetime visionary leadership across universal computing foundations: from Boolean logic gates and superscalar microarchitecture to fault-tolerant quantum algorithms and post-Moore neuromorphic intelligence.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscmp7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Computing Systems & Architecture Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CMP-L1-00000000-VERIFIED</div>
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
    "computing_l1_q1": {
        "correct": 0,
        "exp": "A bit (binary digit) is the fundamental atomic unit of digital computing, representing binary 0 or 1."
    },
    "computing_l1_q2": {
        "correct": 0,
        "exp": "An 8-bit byte can represent $2^8 = 256$ unique patterns, from 00000000 to 11111111."
    },
    "computing_l1_q3": {
        "correct": 0,
        "exp": "$T = 1 / (2 \times 10^9 \text{ s}^{-1}) = 0.5 \times 10^{-9} \text{ s} = 0.5 \text{ ns}$."
    },
    "computing_l2_q1": {
        "correct": 0,
        "exp": "NAND (and NOR) are functionally complete logic sets, meaning any combinational logic function can be synthesized entirely from them."
    },
    "computing_l2_q2": {
        "correct": 0,
        "exp": "The sum bit is the exclusive-OR parity of the three inputs: $S = A \\oplus B \\oplus C_{\\text{in}}$."
    },
    "computing_l2_q3": {
        "correct": 0,
        "exp": "$32 \times 25 \\text{ ps} = 800 \\text{ ps} = 0.8 \\text{ ns}$."
    },
    "computing_l3_q1": {
        "correct": 0,
        "exp": "The Von Neumann bottleneck refers to the throughput throughput constraint caused by sharing the same physical channel/bus for both instruction fetch and data access."
    },
    "computing_l3_q2": {
        "correct": 0,
        "exp": "Spatial locality reflects the clustering of sequential memory accesses (e.g., executing code in sequence or traversing arrays)."
    },
    "computing_l3_q3": {
        "correct": 0,
        "exp": "$\\text{AMAT} = 1 + (1 - 0.95) \\times 60 = 1 + 0.05 \\times 60 = 1 + 3 = 4.0 \\text{ ns}$."
    },
    "computing_l4_q1": {
        "correct": 0,
        "exp": "$\\text{CPU Time} = \\frac{\\text{Instructions}}{\\text{Program}} \\times \\frac{\\text{Cycles}}{\\text{Instruction}} \\times \\frac{\\text{Time}}{\\text{Cycle}}$."
    },
    "computing_l4_q2": {
        "correct": 0,
        "exp": "Data forwarding routes freshly computed results directly to dependent instructions without waiting for register write-back."
    },
    "computing_l4_q3": {
        "correct": 0,
        "exp": "Control hazards arise from branch instructions where the next instruction address depends on branch evaluation."
    },
    "computing_l5_q1": {
        "correct": 0,
        "exp": "False sharing occurs when distinct data items reside on the same cache line, triggering constant invalidation traffic between core caches."
    },
    "computing_l5_q2": {
        "correct": 0,
        "exp": "The TLB is an on-chip associative cache holding recent virtual-to-physical address mappings."
    },
    "computing_l5_q3": {
        "correct": 0,
        "exp": "In the MESI protocol, Modified (M) indicates the line is dirty (inconsistent with main memory) and held exclusively by the local core."
    },
    "computing_l6_q1": {
        "correct": 0,
        "exp": "The ROB tracks instructions in program order and commits architectural changes strictly in-order, ensuring precise exceptions."
    },
    "computing_l6_q2": {
        "correct": 0,
        "exp": "In the Roofline model, when $\\text{Intensity} \\times \\text{Bandwidth} < \\text{Peak FLOP/s}$, performance is strictly bound by memory bandwidth."
    },
    "computing_l6_q3": {
        "correct": 0,
        "exp": "$Q = \\lfloor 5/2 \\rfloor + 1 = 2 + 1 = 3$ nodes."
    },
    "computing_l7_q1": {
        "correct": 0,
        "exp": "Each additional qubit doubles the state space dimension, spanning $2^N$ simultaneous complex probability amplitudes."
    },
    "computing_l7_q2": {
        "correct": 0,
        "exp": "The No-Cloning theorem proves that unitary quantum mechanics cannot clone an identical copy of an unknown quantum state."
    },
    "computing_l7_q3": {
        "correct": 0,
        "exp": "Neuromorphic systems are event-driven: inactive neurons draw virtually zero dynamic power until a spike potential triggers synaptic updates."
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
        "title": "Junior Computing Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for mastering binary logic representation, digital clock cycles, and universal computing concepts."
    },
    "2": {
        "title": "Digital Logic & Combinational Circuits Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for proficiency in Boolean algebra, digital logic synthesis, full adders, and multiplexer routing networks."
    },
    "3": {
        "title": "Computer Architecture & Stored-Program Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of von Neumann datapaths, CPU instruction cycles, register files, and multi-tier memory hierarchies."
    },
    "4": {
        "title": "Instruction Set Architecture & Pipelining Engineer",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for expertise in RISC-V microarchitecture, 5-stage pipelining, hazard resolution, and branch prediction systems."
    },
    "5": {
        "title": "Operating Systems & Virtual Memory Systems Architect",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of hierarchical page tables, TLB microarchitectures, MESI cache coherence, and hardware concurrency models."
    },
    "6": {
        "title": "Distinguished Computing Systems Scientist",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for groundbreaking contributions to out-of-order superscalar microarchitectures, systolic array engines, and distributed fault-tolerant consensus systems."
    },
    "7": {
        "title": "Distinguished Computing Systems & Architecture Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime visionary leadership across universal computing foundations: from Boolean logic gates and superscalar microarchitecture to fault-tolerant quantum algorithms and post-Moore neuromorphic intelligence."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscmp' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CMP-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_computing_1() {

                        const n = parseFloat(document.getElementById('bits_l1').value);
                        const f = parseFloat(document.getElementById('freq_l1').value);
                        const combinations = Math.pow(2, n);
                        const period = (1 / f).toFixed(3);
                        document.getElementById('comb_out_l1').textContent = combinations.toLocaleString();
                        document.getElementById('cycle_out_l1').textContent = period + ' ns';
                    
}
function updateLab_computing_2() {

                        const n = parseFloat(document.getElementById('adder_bits_l2').value);
                        const d = parseFloat(document.getElementById('gate_delay_l2').value);
                        const total_delay = n * d;
                        const freq = (1000 / total_delay).toFixed(2);
                        document.getElementById('total_delay_l2').textContent = total_delay + ' ps';
                        document.getElementById('max_freq_l2').textContent = freq + ' GHz';
                    
}
function updateLab_computing_3() {

                        const hit = parseFloat(document.getElementById('l1_hit_l3').value) / 100;
                        const dram = parseFloat(document.getElementById('dram_lat_l3').value);
                        const l1_lat = 1.0;
                        const amat = l1_lat + (1 - hit) * dram;
                        const speedup = (dram / amat).toFixed(1);
                        document.getElementById('amat_out_l3').textContent = amat.toFixed(2) + ' ns';
                        document.getElementById('speedup_l3').textContent = speedup + 'x';
                    
}
function updateLab_computing_4() {

                        const b_mis = parseFloat(document.getElementById('branch_mis_l4').value) / 100;
                        const l_stall = parseFloat(document.getElementById('load_stall_l4').value) / 100;
                        const branch_penalty = 3; // 3 cycles flush
                        const load_penalty = 1;   // 1 cycle bubble
                        const cpi = 1.0 + (b_mis * branch_penalty) + (l_stall * load_penalty);
                        const eff = ((1.0 / cpi) * 100).toFixed(1);
                        document.getElementById('real_cpi_l4').textContent = cpi.toFixed(2);
                        document.getElementById('pipe_eff_l4').textContent = eff + '%';
                    
}
function updateLab_computing_5() {

                        const entries = parseFloat(document.getElementById('tlb_entries_l5').value);
                        const is_huge = parseFloat(document.getElementById('page_size_l5').value) === 1;
                        if (!is_huge) {
                            const reach_kb = entries * 4;
                            document.getElementById('reach_out_l5').textContent = reach_kb + ' KB (Standard 4KB)';
                            document.getElementById('miss_cost_l5').textContent = '45 ns (4-level walk)';
                        } else {
                            const reach_mb = entries * 2;
                            document.getElementById('reach_out_l5').textContent = reach_mb + ' MB (Huge 2MB)';
                            document.getElementById('miss_cost_l5').textContent = '15 ns (3-level walk)';
                        }
                    
}
function updateLab_computing_6() {

                        const intensity = parseFloat(document.getElementById('intensity_l6').value);
                        const bw = parseFloat(document.getElementById('bw_l6').value);
                        const peak_compute = 120.0; // 120 TFLOP/s peak
                        const attainable = intensity * bw;
                        if (attainable < peak_compute) {
                            document.getElementById('perf_out_l6').textContent = attainable.toFixed(1) + ' TFLOP/s';
                            document.getElementById('bound_regime_l6').textContent = 'Memory-Bound (BW constrained)';
                        } else {
                            document.getElementById('perf_out_l6').textContent = peak_compute.toFixed(1) + ' TFLOP/s';
                            document.getElementById('bound_regime_l6').textContent = 'Compute-Bound (Peak reached)';
                        }
                    
}
function updateLab_computing_7() {

                        const n = parseFloat(document.getElementById('qubits_l7').value);
                        const states = Math.pow(2, n);
                        const bytes = states * 16; // 16 bytes per complex double
                        let ram_str = '';
                        if (bytes < 1024 * 1024) {
                            ram_str = (bytes / 1024).toFixed(1) + ' KB';
                        } else if (bytes < 1024 * 1024 * 1024) {
                            ram_str = (bytes / (1024 * 1024)).toFixed(1) + ' MB';
                        } else if (bytes < 1024 * 1024 * 1024 * 1024) {
                            ram_str = (bytes / (1024 * 1024 * 1024)).toFixed(1) + ' GB';
                        } else {
                            ram_str = (bytes / (1024 * 1024 * 1024 * 1024)).toFixed(1) + ' TB (Supercomputer scale)';
                        }
                        document.getElementById('amplitudes_l7').textContent = states.toLocaleString();
                        document.getElementById('ram_req_l7').textContent = ram_str;
                    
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
    updateLab_computing_1();
    updateLab_computing_2();
    updateLab_computing_3();
    updateLab_computing_4();
    updateLab_computing_5();
    updateLab_computing_6();
    updateLab_computing_7();
    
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
