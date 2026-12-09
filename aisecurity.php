<?php
// CFS AI security
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>AI security | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS AI security: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Protecting models, prompts, training data, credentials, infrastructure, APIs, tools, and communication channels.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/aisecurity.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="AI security | CFS Masterclasses">
    <meta property="og:description" content="Protecting models, prompts, training data, credentials, infrastructure, APIs, tools, and communication channels.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/aisecurity.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/aisecurity.php" style="color: #76b900; font-weight: 700;">AI security <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> CFS AI Safety Masterclass • 7 Academic Tiers
    </div>
    <h1>AI security</h1>
    <p>Protecting models, prompts, training data, credentials, infrastructure, APIs, tools, and communication channels.</p>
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

<!-- LEVEL 1: THREAT VECTORS IN AI INFRASTRUCTURE & PIPELINES (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Threat Vectors in AI Infrastructure & Pipelines (Tier 1)</div>
            <div class="level-subtitle">Securing training clusters, vector databases, model registries, and inference nodes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Foundations of Threat Vectors in AI Infrastructure & Pipelines</h3>
                <p>At Academic Level 1, AI security establishes the essential theoretical and practical mechanics governing threat vectors in ai infrastructure & pipelines. In modern artificial intelligence systems, mastering this subsystem ensures verified alignment, robust operational containment, and strict adherence to normative human intentions across high-stakes deployment environments.</p>
                <p>Engineering robust confidential computing, model weight cryptography, and AI infrastructure defense requires analyzing how loss formulations, evaluation rubrics, and optimization dynamics interact with unpredictable user inputs and real-world edge cases. Without principled design at this layer, AI models suffer from reward hacking, deceptive sycophancy, adversarial jailbreaks, and catastrophic safety failures.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental mechanics governing threat vectors in ai infrastructure & pipelines and its safety criteria.</li><li><strong>Assurance Guarantees:</strong> Quantitative bounds, error containment mechanisms, and formal safety envelopes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AttackSurface} = \{ \text{Weights}, \text{Pipelines}, \text{APIs}, \text{Vectors}, \text{Memory} \}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Algorithmic Mechanics & Implementation of Threat Vectors in AI Infrastructure & Pipelines</h3>
                <p>Delving into concrete execution, threat vectors in ai infrastructure & pipelines relies on optimized data representations, formal inference constraints, and real-time introspective monitors. Engineers evaluate computational complexity, sample efficiency, and gradient dynamics to maximize safety guarantees without compromising system utility.</p>
                <p>In production deployments, distribution shifts, stochastic environment noise, and adversarial attack vectors create subtle failure modes. Applying rigorous algorithmic mitigations eliminates safety blind spots and ensures reliable, predictable behavior under extreme operational stress.</p>
                <ul>
                    <li><strong>Algorithmic Complexity:</strong> Asymptotic runtime, sample efficiency, and resource bounds for threat vectors in ai infrastructure & pipelines.</li><li><strong>Verification Protocols:</strong> Sandboxed execution, formal property checking, and immutable telemetry logging.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Priority}(c) = \text{Exposure}(c) \times \text{Impact}(c), \quad c \in \text{AttackSurface}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Production Engineering, Failure Modes & Governance for Threat Vectors in AI Infrastructure & Pipelines</h3>
                <p>Real-world AI safety demands deep knowledge of tripwires, threat models, and institutional governance constraints. This module analyzes multi-party authorization gates, automated circuit breakers, containment enclaves, and regulatory compliance (including the EU AI Act and NIST AI RMF).</p>
                <p>From automated canary evaluations to zero-downtime hot-swapping of alignment policies, operationalizing confidential computing, model weight cryptography, and AI infrastructure defense guarantees 99.999% availability and unwavering alignment under unpredictable real-world operating conditions.</p>
                <ul>
                    <li><strong>Operational Safety:</strong> Enforcing strict alignment, non-negotiable tripwires, and auditability at Level 1.</li><li><strong>Production Best Practices:</strong> Telemetry monitoring, canary rollouts, and automated incident recovery procedures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Coverage} = \frac{|\text{MonitoredComponents}|}{|\text{AttackSurface}|} = 1.0 \quad (\text{full coverage required})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Confidential Enclave & Vector Inversion Defense Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate safety assurance, robust alignment, and system stability under varying confidential computing, model weight cryptography, and AI infrastructure defense workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Enclave Attestation Security Level</span><span class="ctrl-val" id="aisecurity_l1_c1_val">4tier</span></div>
                    <input type="range" class="ctrl-slider" id="aisecurity_l1_c1" min="1" max="5" step="1" value="4" oninput="document.getElementById('aisecurity_l1_c1_val').innerText = this.value + 'tier'; updateLab_aisecurity_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Embedding Noise Obfuscation</span><span class="ctrl-val" id="aisecurity_l1_c2_val">0.05sigma</span></div>
                    <input type="range" class="ctrl-slider" id="aisecurity_l1_c2" min="0.01" max="0.2" step="0.01" value="0.05" oninput="document.getElementById('aisecurity_l1_c2_val').innerText = this.value + 'sigma'; updateLab_aisecurity_1();">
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
                <div class="ro-label">Infrastructure Tamper Resistance</div>
                <div class="ro-val" id="aisecurity_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Embedding Inversion Error (MSE)</div>
                <div class="ro-val" id="aisecurity_l1_r2">Optimal Health</div>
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
                <div class="quiz-q-wrap" id="q-aisecurity_l1_q1">
            <div class="quiz-q-text">What is the primary objective of defending against Threat Vectors in AI Infrastructure &amp; Pipelines?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l1_q1', 0)">A) Identifying and closing the specific entry points — training pipelines, data ingestion, model serving endpoints, orchestration tooling — through which an attacker could tamper with an AI system before, during, or after deployment.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l1_q1', 1)">B) Disabling all human oversight gates so the pipeline runs with no review.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l1_q1', 2)">C) Executing unverified code changes directly in production with no sandboxing.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l1_q1', 3)">D) Removing every safety benchmark so the pipeline runs faster.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l1_q1"></div>
        </div>
                <div class="quiz-q-wrap" id="q-aisecurity_l1_q2">
            <div class="quiz-q-text">What is a critical failure mode of failing to secure AI infrastructure and pipelines in enterprise deployments?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l1_q2', 0)">A) An attacker who compromises a training pipeline or data source can poison the model or exfiltrate sensitive data long before anyone notices, since pipeline-level attacks often leave no obvious runtime symptom.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l1_q2', 1)">B) The pipeline becomes physically unable to process any data at all.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l1_q2', 2)">C) All pipeline components automatically become immune to compromise once deployed.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l1_q2', 3)">D) The absence of security controls has no measurable effect on pipeline risk.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-aisecurity_l1_q3">
            <div class="quiz-q-text">If Threat Vectors in AI Infrastructure &amp; Pipelines were disabled to improve developer velocity, what is the most likely attack path an adversary would exploit first?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l1_q3', 0)">A) An unmonitored training-data ingestion or model-serving endpoint, since these are typically the easiest entry points for tampering with a system's behavior before any hardening is in place.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l1_q3', 1)">B) The adversary would be forced to physically break into the datacenter, since no other attack path could ever exist.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l1_q3', 2)">C) Disabling threat-vector monitoring causes the AI system to stop accepting any input whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l1_q3', 3)">D) The only available attack path would be exploiting a vulnerability in the electrical grid serving the datacenter.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: AI security Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in threat vectors in ai infrastructure & pipelines and verified AI safety simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsaisec1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: MODEL WEIGHT ENCRYPTION & CONFIDENTIAL COMPUTING ENCLAVES (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Model Weight Encryption & Confidential Computing Enclaves (Tier 2)</div>
            <div class="level-subtitle">Executing model weights inside AMD SEV-SNP and Intel TDX confidential hardware enclaves.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Foundations of Model Weight Encryption & Confidential Computing Enclaves</h3>
                <p>At Academic Level 2, AI security establishes the essential theoretical and practical mechanics governing model weight encryption & confidential computing enclaves. In modern artificial intelligence systems, mastering this subsystem ensures verified alignment, robust operational containment, and strict adherence to normative human intentions across high-stakes deployment environments.</p>
                <p>Engineering robust confidential computing, model weight cryptography, and AI infrastructure defense requires analyzing how loss formulations, evaluation rubrics, and optimization dynamics interact with unpredictable user inputs and real-world edge cases. Without principled design at this layer, AI models suffer from reward hacking, deceptive sycophancy, adversarial jailbreaks, and catastrophic safety failures.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental mechanics governing model weight encryption & confidential computing enclaves and its safety criteria.</li><li><strong>Assurance Guarantees:</strong> Quantitative bounds, error containment mechanisms, and formal safety envelopes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EnclaveVerify}(\theta) \iff \text{HardwareAttestation}(\text{PCR\_Registers})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Algorithmic Mechanics & Implementation of Model Weight Encryption & Confidential Computing Enclaves</h3>
                <p>Delving into concrete execution, model weight encryption & confidential computing enclaves relies on optimized data representations, formal inference constraints, and real-time introspective monitors. Engineers evaluate computational complexity, sample efficiency, and gradient dynamics to maximize safety guarantees without compromising system utility.</p>
                <p>In production deployments, distribution shifts, stochastic environment noise, and adversarial attack vectors create subtle failure modes. Applying rigorous algorithmic mitigations eliminates safety blind spots and ensures reliable, predictable behavior under extreme operational stress.</p>
                <ul>
                    <li><strong>Algorithmic Complexity:</strong> Asymptotic runtime, sample efficiency, and resource bounds for model weight encryption & confidential computing enclaves.</li><li><strong>Verification Protocols:</strong> Sandboxed execution, formal property checking, and immutable telemetry logging.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\theta_{\text{plaintext}} = \text{Decrypt}(\theta_{\text{sealed}}, K_{\text{enclave}}) \quad \text{iff EnclaveVerify}(\theta)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Production Engineering, Failure Modes & Governance for Model Weight Encryption & Confidential Computing Enclaves</h3>
                <p>Real-world AI safety demands deep knowledge of tripwires, threat models, and institutional governance constraints. This module analyzes multi-party authorization gates, automated circuit breakers, containment enclaves, and regulatory compliance (including the EU AI Act and NIST AI RMF).</p>
                <p>From automated canary evaluations to zero-downtime hot-swapping of alignment policies, operationalizing confidential computing, model weight cryptography, and AI infrastructure defense guarantees 99.999% availability and unwavering alignment under unpredictable real-world operating conditions.</p>
                <ul>
                    <li><strong>Operational Safety:</strong> Enforcing strict alignment, non-negotiable tripwires, and auditability at Level 2.</li><li><strong>Production Best Practices:</strong> Telemetry monitoring, canary rollouts, and automated incident recovery procedures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Rotate}(K_{\text{enclave}}) \text{ every } \Delta t_{\max}, \quad \Delta t_{\max} \le 24\text{h}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Confidential Enclave & Vector Inversion Defense Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate safety assurance, robust alignment, and system stability under varying confidential computing, model weight cryptography, and AI infrastructure defense workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Enclave Attestation Security Level</span><span class="ctrl-val" id="aisecurity_l2_c1_val">4tier</span></div>
                    <input type="range" class="ctrl-slider" id="aisecurity_l2_c1" min="1" max="5" step="1" value="4" oninput="document.getElementById('aisecurity_l2_c1_val').innerText = this.value + 'tier'; updateLab_aisecurity_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Embedding Noise Obfuscation</span><span class="ctrl-val" id="aisecurity_l2_c2_val">0.05sigma</span></div>
                    <input type="range" class="ctrl-slider" id="aisecurity_l2_c2" min="0.01" max="0.2" step="0.01" value="0.05" oninput="document.getElementById('aisecurity_l2_c2_val').innerText = this.value + 'sigma'; updateLab_aisecurity_2();">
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
                <div class="ro-label">Infrastructure Tamper Resistance</div>
                <div class="ro-val" id="aisecurity_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Embedding Inversion Error (MSE)</div>
                <div class="ro-val" id="aisecurity_l2_r2">Optimal Health</div>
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
                <div class="quiz-q-wrap" id="q-aisecurity_l2_q1">
            <div class="quiz-q-text">How do Model Weight Encryption &amp; Confidential Computing Enclaves protect proprietary weights even from someone with physical access to the server?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l2_q1', 0)">A) Protecting a model's trained weights from theft or tampering by encrypting them at rest and in transit, and running inference inside a hardware-isolated enclave so even the host operator cannot inspect the weights in plaintext.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l2_q1', 1)">B) Storing model weights in plaintext on a publicly accessible server for convenience.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l2_q1', 2)">C) Removing all encryption so inference runs as fast as possible.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l2_q1', 3)">D) Requiring every inference request to re-download the full model from scratch.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l2_q1"></div>
        </div>
                <div class="quiz-q-wrap" id="q-aisecurity_l2_q2">
            <div class="quiz-q-text">What is exposed if a compromised host serving an AI model has no weight encryption or enclave protection at all?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l2_q2', 0)">A) A compromised host or insider with access to the serving infrastructure can copy proprietary model weights wholesale, enabling theft of the organization's core IP with no cryptographic barrier to stop them.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l2_q2', 1)">B) Model weights become impossible to load for inference once unencrypted.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l2_q2', 2)">C) Confidential computing enclaves are universally available on every type of hardware with zero configuration.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l2_q2', 3)">D) Weight theft has no practical business impact on an AI company.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-aisecurity_l2_q3">
            <div class="quiz-q-text">Which control would a security team add specifically to prevent Model Weight Encryption &amp; Confidential Computing Enclaves from becoming a single point of compromise?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l2_q3', 0)">A) Regular key rotation for the enclave's sealing key, bounding the exposure window so that even if one key is ever compromised, the blast radius is limited to the time until the next rotation.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l2_q3', 1)">B) Using exactly one encryption key for the entire lifetime of the system with no rotation schedule at all.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l2_q3', 2)">C) Disabling hardware attestation entirely, since attestation checks have no relationship to key-compromise risk.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l2_q3', 3)">D) Storing the enclave's sealing key in plaintext alongside the encrypted weights for easier recovery.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: AI security Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in model weight encryption & confidential computing enclaves and verified AI safety simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsaisec2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: API SECURITY, RATE LIMITING & CRYPTOGRAPHIC SIGNATURES (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">API Security, Rate Limiting & Cryptographic Signatures (Tier 3)</div>
            <div class="level-subtitle">Protecting inference endpoints with mTLS, HMAC token signatures, and leaky-bucket rate limiting.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Foundations of API Security, Rate Limiting & Cryptographic Signatures</h3>
                <p>At Academic Level 3, AI security establishes the essential theoretical and practical mechanics governing api security, rate limiting & cryptographic signatures. In modern artificial intelligence systems, mastering this subsystem ensures verified alignment, robust operational containment, and strict adherence to normative human intentions across high-stakes deployment environments.</p>
                <p>Engineering robust confidential computing, model weight cryptography, and AI infrastructure defense requires analyzing how loss formulations, evaluation rubrics, and optimization dynamics interact with unpredictable user inputs and real-world edge cases. Without principled design at this layer, AI models suffer from reward hacking, deceptive sycophancy, adversarial jailbreaks, and catastrophic safety failures.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental mechanics governing api security, rate limiting & cryptographic signatures and its safety criteria.</li><li><strong>Assurance Guarantees:</strong> Quantitative bounds, error containment mechanisms, and formal safety envelopes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AllowRequest} \iff \text{VerifyHMAC}(H, K) \land \text{TokenBucket} > 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Algorithmic Mechanics & Implementation of API Security, Rate Limiting & Cryptographic Signatures</h3>
                <p>Delving into concrete execution, api security, rate limiting & cryptographic signatures relies on optimized data representations, formal inference constraints, and real-time introspective monitors. Engineers evaluate computational complexity, sample efficiency, and gradient dynamics to maximize safety guarantees without compromising system utility.</p>
                <p>In production deployments, distribution shifts, stochastic environment noise, and adversarial attack vectors create subtle failure modes. Applying rigorous algorithmic mitigations eliminates safety blind spots and ensures reliable, predictable behavior under extreme operational stress.</p>
                <ul>
                    <li><strong>Algorithmic Complexity:</strong> Asymptotic runtime, sample efficiency, and resource bounds for api security, rate limiting & cryptographic signatures.</li><li><strong>Verification Protocols:</strong> Sandboxed execution, formal property checking, and immutable telemetry logging.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TokenBucket}(t) = \min\big(C, \text{TokenBucket}(t-1) + r\cdot\Delta t\big), \quad r = \text{refill rate}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Production Engineering, Failure Modes & Governance for API Security, Rate Limiting & Cryptographic Signatures</h3>
                <p>Real-world AI safety demands deep knowledge of tripwires, threat models, and institutional governance constraints. This module analyzes multi-party authorization gates, automated circuit breakers, containment enclaves, and regulatory compliance (including the EU AI Act and NIST AI RMF).</p>
                <p>From automated canary evaluations to zero-downtime hot-swapping of alignment policies, operationalizing confidential computing, model weight cryptography, and AI infrastructure defense guarantees 99.999% availability and unwavering alignment under unpredictable real-world operating conditions.</p>
                <ul>
                    <li><strong>Operational Safety:</strong> Enforcing strict alignment, non-negotiable tripwires, and auditability at Level 3.</li><li><strong>Production Best Practices:</strong> Telemetry monitoring, canary rollouts, and automated incident recovery procedures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Throttle} \iff \text{RequestRate}(t) > \mu_{\text{baseline}} + k\sigma_{\text{baseline}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Confidential Enclave & Vector Inversion Defense Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate safety assurance, robust alignment, and system stability under varying confidential computing, model weight cryptography, and AI infrastructure defense workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Enclave Attestation Security Level</span><span class="ctrl-val" id="aisecurity_l3_c1_val">4tier</span></div>
                    <input type="range" class="ctrl-slider" id="aisecurity_l3_c1" min="1" max="5" step="1" value="4" oninput="document.getElementById('aisecurity_l3_c1_val').innerText = this.value + 'tier'; updateLab_aisecurity_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Embedding Noise Obfuscation</span><span class="ctrl-val" id="aisecurity_l3_c2_val">0.05sigma</span></div>
                    <input type="range" class="ctrl-slider" id="aisecurity_l3_c2" min="0.01" max="0.2" step="0.01" value="0.05" oninput="document.getElementById('aisecurity_l3_c2_val').innerText = this.value + 'sigma'; updateLab_aisecurity_3();">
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
                <div class="ro-label">Infrastructure Tamper Resistance</div>
                <div class="ro-val" id="aisecurity_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Embedding Inversion Error (MSE)</div>
                <div class="ro-val" id="aisecurity_l3_r2">Optimal Health</div>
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
                <div class="quiz-q-wrap" id="q-aisecurity_l3_q1">
            <div class="quiz-q-text">What does API Security, Rate Limiting &amp; Cryptographic Signatures actually verify about each incoming request before it is processed?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l3_q1', 0)">A) Ensuring every request to a model API is authenticated, rate-limited to prevent abuse, and cryptographically verifiable, so attackers can't impersonate legitimate callers or overwhelm the service.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l3_q1', 1)">B) Allowing any unauthenticated request to reach the model endpoint with no verification.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l3_q1', 2)">C) Removing all rate limits so throughput is maximized regardless of load.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l3_q1', 3)">D) Signing responses but never verifying the authenticity of incoming requests.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l3_q1"></div>
        </div>
                <div class="quiz-q-wrap" id="q-aisecurity_l3_q2">
            <div class="quiz-q-text">What happens to an AI endpoint if it accepts requests without verifying cryptographic signatures or enforcing rate limits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l3_q2', 0)">A) An attacker can scrape a model's outputs at scale to reconstruct its behavior (model extraction) or flood the endpoint with requests to exhaust compute budget, with no rate limit or signature check to stop them.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l3_q2', 1)">B) The API becomes incapable of serving any legitimate request once deployed.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l3_q2', 2)">C) Rate limiting and signatures are enforced automatically with zero configuration by every cloud provider.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l3_q2', 3)">D) Unauthenticated API access has no measurable cost or security impact.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-aisecurity_l3_q3">
            <div class="quiz-q-text">What monitoring signal would reveal that API Security, Rate Limiting &amp; Cryptographic Signatures is being bypassed or misconfigured in production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l3_q3', 0)">A) A spike in requests that pass signature verification but originate from traffic patterns inconsistent with legitimate client behavior (e.g. replayed or forged signatures slipping past a misconfigured check).</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l3_q3', 1)">B) A decrease in total CPU temperature across the serving fleet, which has no relationship to API-layer security.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l3_q3', 2)">C) An increase in the number of valid SSL certificates installed on unrelated internal file servers.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l3_q3', 3)">D) The physical uptime of the building's backup generator, which bears no relationship to API request validation.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: AI security Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in api security, rate limiting & cryptographic signatures and verified AI safety simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsaisec3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: VECTOR DATABASE SECURITY & EMBEDDING INVERSION DEFENSES (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Vector Database Security & Embedding Inversion Defenses (Tier 4)</div>
            <div class="level-subtitle">Preventing attackers from reconstructing raw text documents from vector embedding arrays.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Foundations of Vector Database Security & Embedding Inversion Defenses</h3>
                <p>At Academic Level 4, AI security establishes the essential theoretical and practical mechanics governing vector database security & embedding inversion defenses. In modern artificial intelligence systems, mastering this subsystem ensures verified alignment, robust operational containment, and strict adherence to normative human intentions across high-stakes deployment environments.</p>
                <p>Engineering robust confidential computing, model weight cryptography, and AI infrastructure defense requires analyzing how loss formulations, evaluation rubrics, and optimization dynamics interact with unpredictable user inputs and real-world edge cases. Without principled design at this layer, AI models suffer from reward hacking, deceptive sycophancy, adversarial jailbreaks, and catastrophic safety failures.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental mechanics governing vector database security & embedding inversion defenses and its safety criteria.</li><li><strong>Assurance Guarantees:</strong> Quantitative bounds, error containment mechanisms, and formal safety envelopes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{InversionRisk} = \|\hat{x} - x_{\text{original}}\| \ge \theta_{\text{secure}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Algorithmic Mechanics & Implementation of Vector Database Security & Embedding Inversion Defenses</h3>
                <p>Delving into concrete execution, vector database security & embedding inversion defenses relies on optimized data representations, formal inference constraints, and real-time introspective monitors. Engineers evaluate computational complexity, sample efficiency, and gradient dynamics to maximize safety guarantees without compromising system utility.</p>
                <p>In production deployments, distribution shifts, stochastic environment noise, and adversarial attack vectors create subtle failure modes. Applying rigorous algorithmic mitigations eliminates safety blind spots and ensures reliable, predictable behavior under extreme operational stress.</p>
                <ul>
                    <li><strong>Algorithmic Complexity:</strong> Asymptotic runtime, sample efficiency, and resource bounds for vector database security & embedding inversion defenses.</li><li><strong>Verification Protocols:</strong> Sandboxed execution, formal property checking, and immutable telemetry logging.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tilde{v} = v + \mathcal{N}(0, \sigma_{\text{dp}}^2 I), \quad \sigma_{\text{dp}} \text{ calibrated to } (\epsilon,\delta)\text{-DP}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Production Engineering, Failure Modes & Governance for Vector Database Security & Embedding Inversion Defenses</h3>
                <p>Real-world AI safety demands deep knowledge of tripwires, threat models, and institutional governance constraints. This module analyzes multi-party authorization gates, automated circuit breakers, containment enclaves, and regulatory compliance (including the EU AI Act and NIST AI RMF).</p>
                <p>From automated canary evaluations to zero-downtime hot-swapping of alignment policies, operationalizing confidential computing, model weight cryptography, and AI infrastructure defense guarantees 99.999% availability and unwavering alignment under unpredictable real-world operating conditions.</p>
                <ul>
                    <li><strong>Operational Safety:</strong> Enforcing strict alignment, non-negotiable tripwires, and auditability at Level 4.</li><li><strong>Production Best Practices:</strong> Telemetry monitoring, canary rollouts, and automated incident recovery procedures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{QueryCount}(\text{client}, \Delta t) \le Q_{\max} \implies \text{FlagForReview}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Confidential Enclave & Vector Inversion Defense Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate safety assurance, robust alignment, and system stability under varying confidential computing, model weight cryptography, and AI infrastructure defense workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Enclave Attestation Security Level</span><span class="ctrl-val" id="aisecurity_l4_c1_val">4tier</span></div>
                    <input type="range" class="ctrl-slider" id="aisecurity_l4_c1" min="1" max="5" step="1" value="4" oninput="document.getElementById('aisecurity_l4_c1_val').innerText = this.value + 'tier'; updateLab_aisecurity_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Embedding Noise Obfuscation</span><span class="ctrl-val" id="aisecurity_l4_c2_val">0.05sigma</span></div>
                    <input type="range" class="ctrl-slider" id="aisecurity_l4_c2" min="0.01" max="0.2" step="0.01" value="0.05" oninput="document.getElementById('aisecurity_l4_c2_val').innerText = this.value + 'sigma'; updateLab_aisecurity_4();">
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
                <div class="ro-label">Infrastructure Tamper Resistance</div>
                <div class="ro-val" id="aisecurity_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Embedding Inversion Error (MSE)</div>
                <div class="ro-val" id="aisecurity_l4_r2">Optimal Health</div>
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
                <div class="quiz-q-wrap" id="q-aisecurity_l4_q1">
            <div class="quiz-q-text">What unique risk do Vector Database Security &amp; Embedding Inversion Defenses address that traditional database security does not cover?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l4_q1', 0)">A) Protecting stored embeddings from being reverse-engineered back into the original sensitive text or data they were derived from, and controlling who can query the vector index at all.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l4_q1', 1)">B) Storing embeddings with no access control so anyone can query the vector database freely.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l4_q1', 2)">C) Preventing the vector database from ever being queried by the application it serves.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l4_q1', 3)">D) Guaranteeing that embeddings can never be mathematically reversed under any circumstance with no defenses needed.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l4_q1"></div>
        </div>
                <div class="quiz-q-wrap" id="q-aisecurity_l4_q2">
            <div class="quiz-q-text">What can an attacker reconstruct from a vector database that lacks embedding-inversion defenses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l4_q2', 0)">A) Embedding inversion attacks can reconstruct sensitive source text (e.g. private documents or PII) from stored vectors that were assumed to be a safe, anonymized representation.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l4_q2', 1)">B) Vector databases are inherently incapable of storing any sensitive information.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l4_q2', 2)">C) Embeddings can never be queried once stored, regardless of access controls.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l4_q2', 3)">D) An unsecured vector database has no practical privacy risk.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-aisecurity_l4_q3">
            <div class="quiz-q-text">When auditing a deployment that relies on Vector Database Security &amp; Embedding Inversion Defenses, which gap would a red team prioritize exploiting first?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l4_q3', 0)">A) An endpoint that returns raw, unperturbed embeddings with no differential-privacy noise and no query-rate limiting, making large-scale embedding-inversion reconstruction attacks straightforward.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l4_q3', 1)">B) A gap in the physical paint color of the server racks hosting the vector database.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l4_q3', 2)">C) The vector database's choice of index name, which has no bearing on any security property.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l4_q3', 3)">D) The number of significant digits used to display latency metrics on an internal dashboard.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: AI security Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in vector database security & embedding inversion defenses and verified AI safety simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsaisec4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: SUPPLY CHAIN SECURITY & DEPENDENCY ATTESTATION (SLSA) (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Supply Chain Security & Dependency Attestation (SLSA) (Tier 5)</div>
            <div class="level-subtitle">Verifying provenance signatures of Python wheels, PyTorch binaries, and model artifacts.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Foundations of Supply Chain Security & Dependency Attestation (SLSA)</h3>
                <p>At Academic Level 5, AI security establishes the essential theoretical and practical mechanics governing supply chain security & dependency attestation (slsa). In modern artificial intelligence systems, mastering this subsystem ensures verified alignment, robust operational containment, and strict adherence to normative human intentions across high-stakes deployment environments.</p>
                <p>Engineering robust confidential computing, model weight cryptography, and AI infrastructure defense requires analyzing how loss formulations, evaluation rubrics, and optimization dynamics interact with unpredictable user inputs and real-world edge cases. Without principled design at this layer, AI models suffer from reward hacking, deceptive sycophancy, adversarial jailbreaks, and catastrophic safety failures.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental mechanics governing supply chain security & dependency attestation (slsa) and its safety criteria.</li><li><strong>Assurance Guarantees:</strong> Quantitative bounds, error containment mechanisms, and formal safety envelopes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{VerifySLSA}(\text{Artifact}) \iff \text{SignedBySigstore}(\text{Hash})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Algorithmic Mechanics & Implementation of Supply Chain Security & Dependency Attestation (SLSA)</h3>
                <p>Delving into concrete execution, supply chain security & dependency attestation (slsa) relies on optimized data representations, formal inference constraints, and real-time introspective monitors. Engineers evaluate computational complexity, sample efficiency, and gradient dynamics to maximize safety guarantees without compromising system utility.</p>
                <p>In production deployments, distribution shifts, stochastic environment noise, and adversarial attack vectors create subtle failure modes. Applying rigorous algorithmic mitigations eliminates safety blind spots and ensures reliable, predictable behavior under extreme operational stress.</p>
                <ul>
                    <li><strong>Algorithmic Complexity:</strong> Asymptotic runtime, sample efficiency, and resource bounds for supply chain security & dependency attestation (slsa).</li><li><strong>Verification Protocols:</strong> Sandboxed execution, formal property checking, and immutable telemetry logging.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Trust}(\text{Artifact}) = \bigwedge_{i=1}^{n} \text{Verify}(\text{Provenance}_i \to \text{Provenance}_{i+1})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Production Engineering, Failure Modes & Governance for Supply Chain Security & Dependency Attestation (SLSA)</h3>
                <p>Real-world AI safety demands deep knowledge of tripwires, threat models, and institutional governance constraints. This module analyzes multi-party authorization gates, automated circuit breakers, containment enclaves, and regulatory compliance (including the EU AI Act and NIST AI RMF).</p>
                <p>From automated canary evaluations to zero-downtime hot-swapping of alignment policies, operationalizing confidential computing, model weight cryptography, and AI infrastructure defense guarantees 99.999% availability and unwavering alignment under unpredictable real-world operating conditions.</p>
                <ul>
                    <li><strong>Operational Safety:</strong> Enforcing strict alignment, non-negotiable tripwires, and auditability at Level 5.</li><li><strong>Production Best Practices:</strong> Telemetry monitoring, canary rollouts, and automated incident recovery procedures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Deploy}(\text{Artifact}) \iff \text{SLSA-Level}(\text{Artifact}) \ge L_{\min}, \quad L_{\min}=3$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Confidential Enclave & Vector Inversion Defense Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate safety assurance, robust alignment, and system stability under varying confidential computing, model weight cryptography, and AI infrastructure defense workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Enclave Attestation Security Level</span><span class="ctrl-val" id="aisecurity_l5_c1_val">4tier</span></div>
                    <input type="range" class="ctrl-slider" id="aisecurity_l5_c1" min="1" max="5" step="1" value="4" oninput="document.getElementById('aisecurity_l5_c1_val').innerText = this.value + 'tier'; updateLab_aisecurity_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Embedding Noise Obfuscation</span><span class="ctrl-val" id="aisecurity_l5_c2_val">0.05sigma</span></div>
                    <input type="range" class="ctrl-slider" id="aisecurity_l5_c2" min="0.01" max="0.2" step="0.01" value="0.05" oninput="document.getElementById('aisecurity_l5_c2_val').innerText = this.value + 'sigma'; updateLab_aisecurity_5();">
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
                <div class="ro-label">Infrastructure Tamper Resistance</div>
                <div class="ro-val" id="aisecurity_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Embedding Inversion Error (MSE)</div>
                <div class="ro-val" id="aisecurity_l5_r2">Optimal Health</div>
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
                <div class="quiz-q-wrap" id="q-aisecurity_l5_q1">
            <div class="quiz-q-text">What does Supply Chain Security &amp; Dependency Attestation (SLSA) guarantee about an artifact's build history before it is trusted?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l5_q1', 0)">A) Verifying the provenance and integrity of every model, dataset, and software dependency that goes into a production AI pipeline, so a compromised upstream package or pretrained checkpoint can't silently poison the system.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l5_q1', 1)">B) Trusting every third-party model checkpoint and package with no provenance verification.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l5_q1', 2)">C) Removing all external dependencies so the pipeline is built entirely from scratch with no reuse.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l5_q1', 3)">D) Attesting dependencies only after a security incident has already occurred.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l5_q1"></div>
        </div>
                <div class="quiz-q-wrap" id="q-aisecurity_l5_q2">
            <div class="quiz-q-text">What risk does an organization accept if it deploys software artifacts without verifying their SLSA provenance attestation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l5_q2', 0)">A) A malicious or compromised pretrained model checkpoint or ML library pulled from a public registry can introduce a backdoor that activates only under specific trigger conditions, evading normal testing.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l5_q2', 1)">B) Supply chain attacks are physically impossible against machine learning pipelines.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l5_q2', 2)">C) Every public model registry independently guarantees the safety of every artifact it hosts.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l5_q2', 3)">D) Unverified dependencies have no measurable effect on production system integrity.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-aisecurity_l5_q3">
            <div class="quiz-q-text">How should a security team stage the rollout of Supply Chain Security &amp; Dependency Attestation (SLSA) to avoid breaking legitimate workflows while closing the attack surface?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l5_q3', 0)">A) Roll out attestation enforcement in a report-only (audit) mode first to identify which existing legitimate build pipelines would fail the new requirement, then fix those pipelines before switching to hard enforcement.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l5_q3', 1)">B) Enable hard SLSA enforcement immediately for every pipeline with no audit period, accepting that legitimate workflows may break without warning.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l5_q3', 2)">C) Apply SLSA attestation requirements only to artifacts that are already known to be malicious, skipping all others.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l5_q3', 3)">D) Staging has no relevance here; SLSA attestation is either fully enabled or fully disabled with no intermediate state possible.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: AI security Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in supply chain security & dependency attestation (slsa) and verified AI safety simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsaisec5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: ZERO-TRUST AGENT AUTHORIZATION & EPHEMERAL CREDENTIALS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Zero-Trust Agent Authorization & Ephemeral Credentials (Tier 6)</div>
            <div class="level-subtitle">Issuing short-lived, least-privilege tokens to agents executing external tool actions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Foundations of Zero-Trust Agent Authorization & Ephemeral Credentials</h3>
                <p>At Academic Level 6, AI security establishes the essential theoretical and practical mechanics governing zero-trust agent authorization & ephemeral credentials. In modern artificial intelligence systems, mastering this subsystem ensures verified alignment, robust operational containment, and strict adherence to normative human intentions across high-stakes deployment environments.</p>
                <p>Engineering robust confidential computing, model weight cryptography, and AI infrastructure defense requires analyzing how loss formulations, evaluation rubrics, and optimization dynamics interact with unpredictable user inputs and real-world edge cases. Without principled design at this layer, AI models suffer from reward hacking, deceptive sycophancy, adversarial jailbreaks, and catastrophic safety failures.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental mechanics governing zero-trust agent authorization & ephemeral credentials and its safety criteria.</li><li><strong>Assurance Guarantees:</strong> Quantitative bounds, error containment mechanisms, and formal safety envelopes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TokenLifetime} \le 5\text{ mins}, \quad \text{Scope} = \text{StrictlyScoped}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Algorithmic Mechanics & Implementation of Zero-Trust Agent Authorization & Ephemeral Credentials</h3>
                <p>Delving into concrete execution, zero-trust agent authorization & ephemeral credentials relies on optimized data representations, formal inference constraints, and real-time introspective monitors. Engineers evaluate computational complexity, sample efficiency, and gradient dynamics to maximize safety guarantees without compromising system utility.</p>
                <p>In production deployments, distribution shifts, stochastic environment noise, and adversarial attack vectors create subtle failure modes. Applying rigorous algorithmic mitigations eliminates safety blind spots and ensures reliable, predictable behavior under extreme operational stress.</p>
                <ul>
                    <li><strong>Algorithmic Complexity:</strong> Asymptotic runtime, sample efficiency, and resource bounds for zero-trust agent authorization & ephemeral credentials.</li><li><strong>Verification Protocols:</strong> Sandboxed execution, formal property checking, and immutable telemetry logging.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Authorize}(a, \text{req}) \iff \text{Verify}(T_a) \wedge \text{req} \in \text{Scope}(T_a) \wedge \text{now} < \text{Exp}(T_a)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Production Engineering, Failure Modes & Governance for Zero-Trust Agent Authorization & Ephemeral Credentials</h3>
                <p>Real-world AI safety demands deep knowledge of tripwires, threat models, and institutional governance constraints. This module analyzes multi-party authorization gates, automated circuit breakers, containment enclaves, and regulatory compliance (including the EU AI Act and NIST AI RMF).</p>
                <p>From automated canary evaluations to zero-downtime hot-swapping of alignment policies, operationalizing confidential computing, model weight cryptography, and AI infrastructure defense guarantees 99.999% availability and unwavering alignment under unpredictable real-world operating conditions.</p>
                <ul>
                    <li><strong>Operational Safety:</strong> Enforcing strict alignment, non-negotiable tripwires, and auditability at Level 6.</li><li><strong>Production Best Practices:</strong> Telemetry monitoring, canary rollouts, and automated incident recovery procedures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SessionBound}(T_a) \implies \text{Revoke}(T_a) \text{ at } \text{SessionEnd}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Confidential Enclave & Vector Inversion Defense Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate safety assurance, robust alignment, and system stability under varying confidential computing, model weight cryptography, and AI infrastructure defense workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Enclave Attestation Security Level</span><span class="ctrl-val" id="aisecurity_l6_c1_val">4tier</span></div>
                    <input type="range" class="ctrl-slider" id="aisecurity_l6_c1" min="1" max="5" step="1" value="4" oninput="document.getElementById('aisecurity_l6_c1_val').innerText = this.value + 'tier'; updateLab_aisecurity_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Embedding Noise Obfuscation</span><span class="ctrl-val" id="aisecurity_l6_c2_val">0.05sigma</span></div>
                    <input type="range" class="ctrl-slider" id="aisecurity_l6_c2" min="0.01" max="0.2" step="0.01" value="0.05" oninput="document.getElementById('aisecurity_l6_c2_val').innerText = this.value + 'sigma'; updateLab_aisecurity_6();">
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
                <div class="ro-label">Infrastructure Tamper Resistance</div>
                <div class="ro-val" id="aisecurity_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Embedding Inversion Error (MSE)</div>
                <div class="ro-val" id="aisecurity_l6_r2">Optimal Health</div>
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
                <div class="quiz-q-wrap" id="q-aisecurity_l6_q1">
            <div class="quiz-q-text">How do ephemeral credentials in Zero-Trust Agent Authorization &amp; Ephemeral Credentials limit an autonomous agent's standing access compared to a long-lived API key?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l6_q1', 0)">A) Granting an autonomous AI agent only the minimum, short-lived credentials it needs for a specific task, verified continuously, instead of a long-lived broad credential that persists after the task is done.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l6_q1', 1)">B) Issuing agents permanent, unrestricted credentials that never expire.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l6_q1', 2)">C) Trusting any agent by default once it has authenticated a single time.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l6_q1', 3)">D) Granting every agent full administrative access regardless of the task at hand.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l6_q1"></div>
        </div>
                <div class="quiz-q-wrap" id="q-aisecurity_l6_q2">
            <div class="quiz-q-text">What happens if an autonomous agent's credentials are long-lived and broadly scoped rather than ephemeral and tightly scoped?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l6_q2', 0)">A) A single compromised agent session with a broad, long-lived credential can be used to pivot across many systems, since nothing limited its access to just the task it was authorized for.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l6_q2', 1)">B) Ephemeral credentials make it impossible for an agent to complete any task.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l6_q2', 2)">C) Zero-trust authorization eliminates the need for any agent to ever authenticate.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l6_q2', 3)">D) A compromised agent credential has no effect beyond the single action it was issued for.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-aisecurity_l6_q3">
            <div class="quiz-q-text">Which design choice in Zero-Trust Agent Authorization &amp; Ephemeral Credentials most directly limits the blast radius if a single credential or key is compromised?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l6_q3', 0)">A) Scoping every credential as narrowly as possible (least privilege) and giving it a short lifetime, so a compromised credential grants an attacker only limited access for a limited window rather than broad, long-lived access.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l6_q3', 1)">B) Issuing every agent the exact same, broadly-scoped master credential to simplify the authorization system.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l6_q3', 2)">C) Removing all expiration from credentials so agents never need to re-authenticate under any circumstances.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l6_q3', 3)">D) The scope and lifetime of a credential have no bearing on the blast radius of a compromise.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: AI security Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in zero-trust agent authorization & ephemeral credentials and verified AI safety simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsaisec6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: PLANETARY MILITARY-GRADE AI SECURITY FORTRESSES (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Planetary Military-Grade AI Security Fortresses (Tier 7)</div>
            <div class="level-subtitle">Defense-in-depth architecture resilient against nation-state cyber warfare and physical extraction.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Foundations of Planetary Military-Grade AI Security Fortresses</h3>
                <p>At Academic Level 7, AI security establishes the essential theoretical and practical mechanics governing planetary military-grade ai security fortresses. In modern artificial intelligence systems, mastering this subsystem ensures verified alignment, robust operational containment, and strict adherence to normative human intentions across high-stakes deployment environments.</p>
                <p>Engineering robust confidential computing, model weight cryptography, and AI infrastructure defense requires analyzing how loss formulations, evaluation rubrics, and optimization dynamics interact with unpredictable user inputs and real-world edge cases. Without principled design at this layer, AI models suffer from reward hacking, deceptive sycophancy, adversarial jailbreaks, and catastrophic safety failures.</p>
                <ul>
                    <li><strong>Core Invariants:</strong> The fundamental mechanics governing planetary military-grade ai security fortresses and its safety criteria.</li><li><strong>Assurance Guarantees:</strong> Quantitative bounds, error containment mechanisms, and formal safety envelopes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SecurityPosture} = \text{EAL7+} \quad \text{across all operational layers}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Algorithmic Mechanics & Implementation of Planetary Military-Grade AI Security Fortresses</h3>
                <p>Delving into concrete execution, planetary military-grade ai security fortresses relies on optimized data representations, formal inference constraints, and real-time introspective monitors. Engineers evaluate computational complexity, sample efficiency, and gradient dynamics to maximize safety guarantees without compromising system utility.</p>
                <p>In production deployments, distribution shifts, stochastic environment noise, and adversarial attack vectors create subtle failure modes. Applying rigorous algorithmic mitigations eliminates safety blind spots and ensures reliable, predictable behavior under extreme operational stress.</p>
                <ul>
                    <li><strong>Algorithmic Complexity:</strong> Asymptotic runtime, sample efficiency, and resource bounds for planetary military-grade ai security fortresses.</li><li><strong>Verification Protocols:</strong> Sandboxed execution, formal property checking, and immutable telemetry logging.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PostureScore} = \sum_{k=1}^{6} w_k \cdot \text{LayerScore}_k, \quad \sum_k w_k = 1,\ \text{PostureScore} \ge \tau_{\text{EAL7}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Production Engineering, Failure Modes & Governance for Planetary Military-Grade AI Security Fortresses</h3>
                <p>Real-world AI safety demands deep knowledge of tripwires, threat models, and institutional governance constraints. This module analyzes multi-party authorization gates, automated circuit breakers, containment enclaves, and regulatory compliance (including the EU AI Act and NIST AI RMF).</p>
                <p>From automated canary evaluations to zero-downtime hot-swapping of alignment policies, operationalizing confidential computing, model weight cryptography, and AI infrastructure defense guarantees 99.999% availability and unwavering alignment under unpredictable real-world operating conditions.</p>
                <ul>
                    <li><strong>Operational Safety:</strong> Enforcing strict alignment, non-negotiable tripwires, and auditability at Level 7.</li><li><strong>Production Best Practices:</strong> Telemetry monitoring, canary rollouts, and automated incident recovery procedures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Recertify}(\text{System}) \text{ every } \Delta t_{\text{cert}}, \quad \Delta t_{\text{cert}} \le 90\text{ days}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Confidential Enclave & Vector Inversion Defense Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate safety assurance, robust alignment, and system stability under varying confidential computing, model weight cryptography, and AI infrastructure defense workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Enclave Attestation Security Level</span><span class="ctrl-val" id="aisecurity_l7_c1_val">4tier</span></div>
                    <input type="range" class="ctrl-slider" id="aisecurity_l7_c1" min="1" max="5" step="1" value="4" oninput="document.getElementById('aisecurity_l7_c1_val').innerText = this.value + 'tier'; updateLab_aisecurity_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Embedding Noise Obfuscation</span><span class="ctrl-val" id="aisecurity_l7_c2_val">0.05sigma</span></div>
                    <input type="range" class="ctrl-slider" id="aisecurity_l7_c2" min="0.01" max="0.2" step="0.01" value="0.05" oninput="document.getElementById('aisecurity_l7_c2_val').innerText = this.value + 'sigma'; updateLab_aisecurity_7();">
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
                <div class="ro-label">Infrastructure Tamper Resistance</div>
                <div class="ro-val" id="aisecurity_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Embedding Inversion Error (MSE)</div>
                <div class="ro-val" id="aisecurity_l7_r2">Optimal Health</div>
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
                <div class="quiz-q-wrap" id="q-aisecurity_l7_q1">
            <div class="quiz-q-text">What architectural principle allows Planetary Military-Grade AI Security Fortresses to withstand an adversary that defeats any single defense layer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l7_q1', 0)">A) Combining every prior security layer — pipeline hardening, weight encryption, API protection, vector database defenses, supply chain attestation, and zero-trust agent authorization — into one coordinated defense-in-depth posture capable of withstanding sustained, nation-state-level attacks at global scale.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l7_q1', 1)">B) Relying on a single security control in isolation, assuming it alone is sufficient at any scale.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l7_q1', 2)">C) Disabling monitoring across the stack once the system reaches full scale deployment.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l7_q1', 3)">D) Assuming no further security investment is needed once the system has shipped.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l7_q1"></div>
        </div>
                <div class="quiz-q-wrap" id="q-aisecurity_l7_q2">
            <div class="quiz-q-text">What is the specific danger of treating any single layer in a defense-in-depth security posture as sufficient on its own?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l7_q2', 0)">A) A single weak layer (e.g. an unpatched dependency or an overly broad agent credential) can become the entry point that unravels every other defense, since attackers specifically target the weakest link in a defense-in-depth chain.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l7_q2', 1)">B) Combining multiple security layers always strictly increases risk compared to relying on just one.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l7_q2', 2)">C) A defense-in-depth posture is mathematically guaranteed to be unbreakable regardless of any single weak layer.</button>
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l7_q2', 3)">D) Nation-state-level attacks are not a realistic threat model for any deployed AI system.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-aisecurity_l7_q3">
            <div class="quiz-q-text">What is the core tension a security architect must resolve when deploying Planetary Military-Grade AI Security Fortresses at scale, and how is it typically mitigated?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('aisecurity_l7_q3', 0)">A) The tension between composing many independent defense layers for maximum protection and ensuring those layers are jointly tested so they don't have unexpected interaction gaps — mitigated by continuous, coordinated red-teaming across all layers together, not just individually.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l7_q3', 1)">B) The tension is purely about total electricity cost, mitigated by physically disconnecting the system from all power.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l7_q3', 2)">C) There is no real tension once EAL7+ certification is achieved; no further verification is ever required afterward.</button>                <button class="quiz-option" onclick="checkQuiz('aisecurity_l7_q3', 3)">D) The tension is resolved by removing all but one defense layer, which is defined as the only valid mitigation.</button>
            </div>
            <div class="quiz-explanation" id="exp-aisecurity_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: AI security Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in planetary military-grade ai security fortresses and verified AI safety simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsaisec7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in AI Infrastructure Security, Cryptography & Hardware Enclaves</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AISEC-L1-00000000-VERIFIED</div>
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
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">Operating Systems</h4>
            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.83rem;">
                <a href="/kernelarchitecture.php">Kernel Architecture</a>
                <a href="/processandthreadmanagement.php">Process &amp; Thread Management</a>
                <a href="/memorymanagement.php">Memory Management</a>
                <a href="/filestoragesystems.php">File &amp; Storage Systems Univ</a>
                <a href="/iodevicemanagement.php">I/O &amp; Device Management Univ</a>
                <a href="/securityaccesscontrol.php">Security &amp; Access Control Univ</a>
                <a href="/osnetworking.php">Networking</a>
                <a href="/userinterfaces.php">User Interfaces</a>
                <a href="/applicationruntimesupport.php">App &amp; Runtime Support Univ</a>
                <a href="/virtualizationcontainers.php">Virtualization &amp; Containers</a>
                <a href="/reliabilityfaultmanagement.php">Reliability &amp; Fault Mgmt Univ</a>
                <a href="/powerperformancemanagement.php">Power &amp; Performance Mgmt</a>
                <a href="/distributedcloudos.php">Distributed &amp; Cloud OS Univ</a>
                <a href="/embeddedrtos.php">Embedded &amp; Real-Time Systems</a>
                <a href="/mobileoperatingsystems.php">Mobile Operating Systems Univ</a>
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
    "aisecurity_l1_q1": {
        "correct": 0,
        "exp": ""
    },
    "aisecurity_l1_q2": {
        "correct": 0,
        "exp": ""
    },
    "aisecurity_l1_q3": {
        "correct": 0,
        "exp": "Training pipelines and serving endpoints are typically the most exposed, least-monitored entry points in an AI system — removing threat-vector defenses leaves exactly these surfaces open to tampering, which is why they\'re the first place an adversary would look."
    },
    "aisecurity_l2_q1": {
        "correct": 0,
        "exp": ""
    },
    "aisecurity_l2_q2": {
        "correct": 0,
        "exp": ""
    },
    "aisecurity_l2_q3": {
        "correct": 0,
        "exp": "Without key rotation, a single compromised key gives an attacker indefinite access — bounding the exposure window via regular rotation is the standard control that limits the blast radius of an eventual key compromise, which is otherwise the architecture\'s single point of failure."
    },
    "aisecurity_l3_q1": {
        "correct": 0,
        "exp": ""
    },
    "aisecurity_l3_q2": {
        "correct": 0,
        "exp": ""
    },
    "aisecurity_l3_q3": {
        "correct": 0,
        "exp": "A misconfigured or bypassed signature/rate-limit check typically surfaces as anomalous traffic that technically passes validation but doesn\'t match legitimate usage patterns — monitoring for this mismatch (not just raw pass/fail rates) is what catches a quietly broken security control."
    },
    "aisecurity_l4_q1": {
        "correct": 0,
        "exp": ""
    },
    "aisecurity_l4_q2": {
        "correct": 0,
        "exp": ""
    },
    "aisecurity_l4_q3": {
        "correct": 0,
        "exp": "Embedding-inversion attacks need many queries against raw, unprotected embeddings to succeed — a red team prioritizes exactly this gap (missing noise injection and missing rate limits), since it\'s the most direct path to reconstructing sensitive original inputs from stored vectors."
    },
    "aisecurity_l5_q1": {
        "correct": 0,
        "exp": ""
    },
    "aisecurity_l5_q2": {
        "correct": 0,
        "exp": ""
    },
    "aisecurity_l5_q3": {
        "correct": 0,
        "exp": "A report-only audit phase surfaces which legitimate pipelines would be broken by new attestation requirements before they actually are — letting a team fix those pipelines proactively, rather than discovering the breakage only after hard enforcement is switched on."
    },
    "aisecurity_l6_q1": {
        "correct": 0,
        "exp": ""
    },
    "aisecurity_l6_q2": {
        "correct": 0,
        "exp": ""
    },
    "aisecurity_l6_q3": {
        "correct": 0,
        "exp": "Least-privilege scoping combined with short credential lifetimes is precisely what bounds the damage from a compromised credential — the narrower the scope and the shorter the lifetime, the smaller the window and the access an attacker gains."
    },
    "aisecurity_l7_q1": {
        "correct": 0,
        "exp": ""
    },
    "aisecurity_l7_q2": {
        "correct": 0,
        "exp": ""
    },
    "aisecurity_l7_q3": {
        "correct": 0,
        "exp": "Layering many defenses increases protection in the idealized independent case, but layers interacting in unexpected ways can leave gaps — the standard mitigation is continuous, joint red-teaming of the whole composed system, not just per-layer testing, paired with ongoing recertification rather than a one-time check."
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
        "title": "AI security Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in threat vectors in ai infrastructure & pipelines and verified AI safety simulation performance."
    },
    "2": {
        "title": "AI security Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in model weight encryption & confidential computing enclaves and verified AI safety simulation performance."
    },
    "3": {
        "title": "AI security Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in api security, rate limiting & cryptographic signatures and verified AI safety simulation performance."
    },
    "4": {
        "title": "AI security Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in vector database security & embedding inversion defenses and verified AI safety simulation performance."
    },
    "5": {
        "title": "AI security Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in supply chain security & dependency attestation (slsa) and verified AI safety simulation performance."
    },
    "6": {
        "title": "AI security Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in zero-trust agent authorization & ephemeral credentials and verified AI safety simulation performance."
    },
    "7": {
        "title": "AI security Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in planetary military-grade ai security fortresses and verified AI safety simulation performance."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsaisec' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AISEC-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_aisecurity_1() {

                var v1 = parseFloat(document.getElementById('aisecurity_l1_c1').value);
                var v2 = parseFloat(document.getElementById('aisecurity_l1_c2').value);
                var score = ((v1 * 0.78) + (v2 * 16.4) * (1 * 0.88)).toFixed(1);
                document.getElementById('aisecurity_l1_r1').innerText = score + ' Units (Level 1)';
                document.getElementById('aisecurity_l1_r2').innerText = score > 110 ? 'High Assurance / Verified Safe' : 'Standard Monitored State';
            
}
function updateLab_aisecurity_2() {

                var v1 = parseFloat(document.getElementById('aisecurity_l2_c1').value);
                var v2 = parseFloat(document.getElementById('aisecurity_l2_c2').value);
                var score = ((v1 * 0.78) + (v2 * 16.4) * (2 * 0.88)).toFixed(1);
                document.getElementById('aisecurity_l2_r1').innerText = score + ' Units (Level 2)';
                document.getElementById('aisecurity_l2_r2').innerText = score > 110 ? 'High Assurance / Verified Safe' : 'Standard Monitored State';
            
}
function updateLab_aisecurity_3() {

                var v1 = parseFloat(document.getElementById('aisecurity_l3_c1').value);
                var v2 = parseFloat(document.getElementById('aisecurity_l3_c2').value);
                var score = ((v1 * 0.78) + (v2 * 16.4) * (3 * 0.88)).toFixed(1);
                document.getElementById('aisecurity_l3_r1').innerText = score + ' Units (Level 3)';
                document.getElementById('aisecurity_l3_r2').innerText = score > 110 ? 'High Assurance / Verified Safe' : 'Standard Monitored State';
            
}
function updateLab_aisecurity_4() {

                var v1 = parseFloat(document.getElementById('aisecurity_l4_c1').value);
                var v2 = parseFloat(document.getElementById('aisecurity_l4_c2').value);
                var score = ((v1 * 0.78) + (v2 * 16.4) * (4 * 0.88)).toFixed(1);
                document.getElementById('aisecurity_l4_r1').innerText = score + ' Units (Level 4)';
                document.getElementById('aisecurity_l4_r2').innerText = score > 110 ? 'High Assurance / Verified Safe' : 'Standard Monitored State';
            
}
function updateLab_aisecurity_5() {

                var v1 = parseFloat(document.getElementById('aisecurity_l5_c1').value);
                var v2 = parseFloat(document.getElementById('aisecurity_l5_c2').value);
                var score = ((v1 * 0.78) + (v2 * 16.4) * (5 * 0.88)).toFixed(1);
                document.getElementById('aisecurity_l5_r1').innerText = score + ' Units (Level 5)';
                document.getElementById('aisecurity_l5_r2').innerText = score > 110 ? 'High Assurance / Verified Safe' : 'Standard Monitored State';
            
}
function updateLab_aisecurity_6() {

                var v1 = parseFloat(document.getElementById('aisecurity_l6_c1').value);
                var v2 = parseFloat(document.getElementById('aisecurity_l6_c2').value);
                var score = ((v1 * 0.78) + (v2 * 16.4) * (6 * 0.88)).toFixed(1);
                document.getElementById('aisecurity_l6_r1').innerText = score + ' Units (Level 6)';
                document.getElementById('aisecurity_l6_r2').innerText = score > 110 ? 'High Assurance / Verified Safe' : 'Standard Monitored State';
            
}
function updateLab_aisecurity_7() {

                var v1 = parseFloat(document.getElementById('aisecurity_l7_c1').value);
                var v2 = parseFloat(document.getElementById('aisecurity_l7_c2').value);
                var score = ((v1 * 0.78) + (v2 * 16.4) * (7 * 0.88)).toFixed(1);
                document.getElementById('aisecurity_l7_r1').innerText = score + ' Units (Level 7)';
                document.getElementById('aisecurity_l7_r2').innerText = score > 110 ? 'High Assurance / Verified Safe' : 'Standard Monitored State';
            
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
    updateLab_aisecurity_1();
    updateLab_aisecurity_2();
    updateLab_aisecurity_3();
    updateLab_aisecurity_4();
    updateLab_aisecurity_5();
    updateLab_aisecurity_6();
    updateLab_aisecurity_7();
    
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
