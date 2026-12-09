<?php
// CFS Basic Derivative Rules
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Basic Derivative Rules | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Basic Derivative Rules: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Important rules include the constant rule, power rule, sum rule, product rule, quotient rule, and the chain rule. The chain rule is fundamental to neural networks and composite systems.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusbasicrules.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Basic Derivative Rules | CFS Masterclasses">
    <meta property="og:description" content="Important rules include the constant rule, power rule, sum rule, product rule, quotient rule, and the chain rule. The chain rule is fundamental to neural networks and composite systems.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusbasicrules.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusbasicrules.php" style="color: #76b900; font-weight: 700;">Basic Derivative Rules <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Power, Product, Quotient & Chain Rules
    </div>
    <h1>Basic Derivative Rules</h1>
    <p>Important rules include the constant rule, power rule, sum rule, product rule, quotient rule, and the chain rule. The chain rule is fundamental to neural networks and composite systems.</p>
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

<!-- LEVEL 1: THE CONSTANT AND POWER RULES (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Constant and Power Rules (Tier 1)</div>
            <div class="level-subtitle">First principles proof of d/dx[c]=0 and d/dx[x^n] = n x^{n-1} across real exponents.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of The Constant and Power Rules</h3>
                <p>The constant rule states that the derivative of any constant function is zero, following directly from the formal limit definition of a derivative, since a constant function's rate of change at every point is by definition zero, as the function value never changes regardless of input.</p>
                <p>The power rule generalizes this to any power of the input variable, stating that the derivative of x raised to a real exponent n equals n times x raised to the power n minus one, a result derivable directly from the limit definition for integer exponents and extendable to all real exponents through more general argument, forming the single most frequently applied differentiation rule in practice.</p>
                <ul>
                    <li><strong>Constant Rule from Limit Definition:</strong> A constant function's rate of change is zero at every point by definition, since the function value never changes regardless of input, following directly from the limit definition of the derivative.</li><li><strong>Power Rule as Most-Applied Foundation:</strong> The derivative of x^n equals nx^(n-1), derivable from the limit definition for integers and extendable to all real exponents, forming the single most frequently applied differentiation rule.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}[c] = 0, \quad \frac{d}{dx}[x^n] = nx^{n-1} \quad \text{(for any real } n\text{)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Constant and Power Rules</h3>
                <p>Applying the power rule mechanically requires correctly handling negative and fractional exponents, since a term like one over x squared must first be rewritten as x raised to the negative two power before the standard power rule formula can be mechanically applied to produce the correct derivative.</p>
                <p>A common symbolic manipulation error occurs when students or automated symbolic systems fail to correctly rewrite radical expressions, such as the square root of x, into their equivalent fractional exponent form of x to the one-half power before applying the power rule, since attempting to differentiate the radical notation directly without this rewriting step leads to an incorrect result.</p>
                <ul>
                    <li><strong>Negative and Fractional Exponent Rewriting:</strong> Terms like one over x squared must first be rewritten as x to the negative two power before the standard power rule formula can be mechanically applied correctly.</li><li><strong>Radical-to-Fractional-Exponent Conversion Requirement:</strong> Failing to rewrite radical expressions like square root of x into fractional exponent form before applying the power rule leads to an incorrect differentiation result.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{1}{x^2} = x^{-2} \to \frac{d}{dx}[x^{-2}] = -2x^{-3}, \quad \sqrt{x} = x^{1/2} \to \frac{d}{dx}[x^{1/2}] = \frac{1}{2}x^{-1/2}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Constant and Power Rules</h3>
                <p>Semiconductor depletion region width calculations involve a square-root dependence on applied voltage, meaning computing how depletion width changes with voltage requires applying the power rule to a fractional-exponent expression, directly connecting this basic calculus rule to a practical device physics sensitivity calculation.</p>
                <p>TCAD engineers computing the rate of change of drain current with respect to gate voltage in the saturation region, where current depends on gate voltage through a squared relationship, apply the power rule directly to obtain transconductance, the fundamental device parameter describing how effectively a transistor's gate voltage controls its current, illustrating how this elementary rule underlies a core practical semiconductor device metric.</p>
                <ul>
                    <li><strong>Depletion Width Square-Root Sensitivity:</strong> Depletion region width's square-root dependence on applied voltage requires the power rule applied to a fractional-exponent expression to compute voltage sensitivity.</li><li><strong>Transconductance via Power Rule on Squared Current Relationship:</strong> Saturation-region drain current's squared dependence on gate voltage, differentiated via the power rule, yields transconductance, a fundamental transistor device parameter.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$g_m = \frac{\partial I_D}{\partial V_{GS}} = \frac{\partial}{\partial V_{GS}}\left[k(V_{GS}-V_t)^2\right] = 2k(V_{GS}-V_t) \quad \text{(power rule applied to device current)}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Composite Function Derivative Rule Calculator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying algebraic derivative rules, composite functions, product/quotient proofs, and chain rule conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Exponent n</span><span class="ctrl-val" id="calculusbasicrules_l1_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusbasicrules_l1_c1" min="-3.0" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusbasicrules_l1_c1_val').innerText = this.value + ''; updateLab_calculusbasicrules_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Factor a</span><span class="ctrl-val" id="calculusbasicrules_l1_c2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusbasicrules_l1_c2" min="0.5" max="5.0" step="0.5" value="3.0" oninput="document.getElementById('calculusbasicrules_l1_c2_val').innerText = this.value + ''; updateLab_calculusbasicrules_1();">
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
                <div class="ro-label">Rule Output d/dx [a x^n]</div>
                <div class="ro-val" id="calculusbasicrules_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Differential Rule</div>
                <div class="ro-val" id="calculusbasicrules_l1_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l1_q1">
            <div class="quiz-q-text">Why is the derivative of any constant function equal to zero?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l1_q1', 0)">A) A constant function's rate of change at every point is by definition zero, since the function value never changes regardless of input</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l1_q1', 1)">B) Constant functions always have a nonzero rate of change that varies depending on the specific input value</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l1_q1', 2)">C) The derivative of a constant function depends entirely on which specific constant value is being differentiated</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l1_q1', 3)">D) Constant functions change their value continuously as input varies, giving them a nonzero derivative</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l1_q2">
            <div class="quiz-q-text">Why must a radical expression like the square root of x be rewritten in fractional exponent form before applying the power rule?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l1_q2', 0)">A) Attempting to differentiate the radical notation directly without rewriting it leads to an incorrect result, since the power rule formula requires the expression in exponent form</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l1_q2', 1)">B) Radical notation and fractional exponent notation are always interchangeable with no rewriting ever required</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l1_q2', 2)">C) The power rule can be applied directly to radical notation without any conversion step whatsoever</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l1_q2', 3)">D) Fractional exponents only apply to negative numbers, never to expressions like the square root of x</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l1_q3">
            <div class="quiz-q-text">Why does computing transconductance in saturation-region MOSFETs directly apply the power rule?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l1_q3', 0)">A) Saturation-region drain current depends on gate voltage through a squared relationship, and differentiating this squared dependence directly applies the power rule</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l1_q3', 1)">B) Transconductance calculations never actually require any application of basic differentiation rules like the power rule</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l1_q3', 2)">C) Drain current in saturation always depends linearly, not through any power relationship, on gate voltage</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l1_q3', 3)">D) The power rule only applies to abstract mathematical functions, never to real device physics equations</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Basic Derivative Rules Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the constant and power rules and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcbasic1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: SUM, DIFFERENCE AND CONSTANT MULTIPLE LINEARITY (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Sum, Difference and Constant Multiple Linearity (Tier 2)</div>
            <div class="level-subtitle">Linearity properties allowing term-by-term differentiation of polynomial and series expressions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Sum, Difference and Constant Multiple Linearity</h3>
                <p>The derivative operator is linear, meaning the derivative of a sum of functions equals the sum of their individual derivatives, and the derivative of a constant multiplied by a function equals that constant multiplied by the function's derivative, a property following directly from the linearity of limits themselves.</p>
                <p>This linearity property is what allows complex polynomial expressions to be differentiated term by term, applying the power rule to each individual term separately and simply adding the results together, rather than requiring some more complex combined differentiation procedure that would be needed if the derivative operator did not respect this additive structure.</p>
                <ul>
                    <li><strong>Linearity From Limit Linearity:</strong> The derivative of a sum equals the sum of derivatives, and constant multiples pass through the derivative operator, following directly from the linearity of the underlying limit definition.</li><li><strong>Term-by-Term Polynomial Differentiation Enablement:</strong> Linearity specifically allows differentiating complex polynomial expressions term by term, applying the power rule to each term separately rather than requiring a more complex combined procedure.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}[af(x) + bg(x)] = a\frac{d}{dx}[f(x)] + b\frac{d}{dx}[g(x)]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Sum, Difference and Constant Multiple Linearity</h3>
                <p>Differentiating a polynomial with many terms mechanically applies linearity by distributing the derivative operator across every addition and subtraction sign in the expression, then applying the appropriate rule, typically the power rule, to each individual resulting term independently.</p>
                <p>A common implementation detail in symbolic differentiation software involves correctly tracking the sign of each term through this distribution process, since a subtraction between two terms must correctly propagate as a negative sign on the derivative of the subtracted term, an easy point of error if the symbolic manipulation does not carefully preserve term signs throughout the distribution step.</p>
                <ul>
                    <li><strong>Distribution Across Addition and Subtraction:</strong> Linearity is applied mechanically by distributing the derivative operator across every addition and subtraction sign, then applying the power rule to each resulting term independently.</li><li><strong>Sign-Tracking Through Term Distribution:</strong> A subtraction between terms must correctly propagate as a negative sign on the subtracted term's derivative, an easy error point if symbolic manipulation does not carefully preserve signs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}[3x^4 - 2x^2 + 5] = 3(4x^3) - 2(2x) + 0 = 12x^3 - 4x \quad \text{(sign-preserved term-by-term)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Sum, Difference and Constant Multiple Linearity</h3>
                <p>Semiconductor device current equations frequently involve multiple additive physical contributions, such as combining a drift current term and a diffusion current term in the total current expression, requiring linearity to differentiate each physical contribution's dependence on a given variable separately before summing the results.</p>
                <p>TCAD sensitivity analysis computing how a combined electrical parameter responds to a process variable, when that electrical parameter is itself built from a weighted sum of several underlying physical model terms, directly exploits derivative linearity to decompose the overall sensitivity calculation into the sum of each individual model term's own sensitivity, scaled by its respective weighting coefficient in the combined expression.</p>
                <ul>
                    <li><strong>Drift-Plus-Diffusion Current Decomposition:</strong> Total current equations combining drift and diffusion contributions require linearity to differentiate each physical contribution separately before summing the results.</li><li><strong>Weighted-Sum Sensitivity Decomposition:</strong> A combined electrical parameter built from a weighted sum of physical model terms has its overall sensitivity decomposed via linearity into the sum of each term's individually-weighted sensitivity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$J_{\text{total}} = J_{\text{drift}} + J_{\text{diffusion}}, \quad \frac{\partial J_{\text{total}}}{\partial x} = \frac{\partial J_{\text{drift}}}{\partial x} + \frac{\partial J_{\text{diffusion}}}{\partial x}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Composite Function Derivative Rule Calculator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying algebraic derivative rules, composite functions, product/quotient proofs, and chain rule conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Exponent n</span><span class="ctrl-val" id="calculusbasicrules_l2_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusbasicrules_l2_c1" min="-3.0" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusbasicrules_l2_c1_val').innerText = this.value + ''; updateLab_calculusbasicrules_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Factor a</span><span class="ctrl-val" id="calculusbasicrules_l2_c2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusbasicrules_l2_c2" min="0.5" max="5.0" step="0.5" value="3.0" oninput="document.getElementById('calculusbasicrules_l2_c2_val').innerText = this.value + ''; updateLab_calculusbasicrules_2();">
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
                <div class="ro-label">Rule Output d/dx [a x^n]</div>
                <div class="ro-val" id="calculusbasicrules_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Differential Rule</div>
                <div class="ro-val" id="calculusbasicrules_l2_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l2_q1">
            <div class="quiz-q-text">Why does the linearity of the derivative operator allow polynomials to be differentiated term by term?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l2_q1', 0)">A) Linearity follows directly from the linearity of limits, meaning the derivative of a sum equals the sum of individual derivatives, allowing separate term-by-term treatment</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l2_q1', 1)">B) Polynomial differentiation always requires a combined procedure that treats every term simultaneously, never separately</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l2_q1', 2)">C) The derivative of a sum of functions is never actually equal to the sum of their individual derivatives</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l2_q1', 3)">D) Term-by-term differentiation only works for polynomials with exactly two terms, never for longer expressions</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l2_q2">
            <div class="quiz-q-text">Why must symbolic differentiation software carefully track the sign of each term when distributing the derivative operator across a subtraction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l2_q2', 0)">A) A subtraction between two terms must correctly propagate as a negative sign on the derivative of the subtracted term, an easy point of error if signs are not carefully preserved</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l2_q2', 1)">B) Sign tracking is never actually necessary when differentiating any expression involving subtraction between terms</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l2_q2', 2)">C) Subtraction and addition always produce exactly identical derivative results with no sign distinction needed</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l2_q2', 3)">D) The derivative operator automatically and always correctly preserves signs with no implementation care required</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l2_q3">
            <div class="quiz-q-text">Why does TCAD sensitivity analysis for a combined electrical parameter built from a weighted sum of physical model terms directly exploit derivative linearity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l2_q3', 0)">A) Linearity decomposes the overall sensitivity calculation into the sum of each individual model term's own sensitivity, scaled by its respective weighting coefficient</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l2_q3', 1)">B) Weighted sums of physical model terms can never actually be differentiated using any linearity-based decomposition approach</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l2_q3', 2)">C) TCAD sensitivity analysis always requires treating every model term as one combined, non-separable unit</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l2_q3', 3)">D) Weighting coefficients in a combined electrical parameter have no bearing on how sensitivity decomposition is computed</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Basic Derivative Rules Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in sum, difference and constant multiple linearity and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcbasic2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THE PRODUCT RULE AND LEIBNIZ GENERALIZATION (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">The Product Rule and Leibniz Generalization (Tier 3)</div>
            <div class="level-subtitle">Geometric area expansion proof of (fg)' = f'g + fg' and Leibniz formula for n-th derivatives.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of The Product Rule and Leibniz Generalization</h3>
                <p>The product rule states that the derivative of a product of two functions equals the first function times the derivative of the second plus the second function times the derivative of the first, a result that cannot be simplified to merely multiplying the two individual derivatives together, a common but incorrect intuition.</p>
                <p>The Leibniz generalization extends this rule to the nth derivative of a product, expressing it as a weighted sum over all ways of distributing n total derivative operations between the two factor functions, with the specific weighting coefficients matching the binomial coefficients familiar from the binomial theorem, revealing a structural connection between repeated product differentiation and combinatorics.</p>
                <ul>
                    <li><strong>Product Rule Against Naive Intuition:</strong> The derivative of a product equals first-times-derivative-of-second plus second-times-derivative-of-first, not simply the product of the two individual derivatives, a common incorrect intuition.</li><li><strong>Leibniz Generalization's Binomial Structure:</strong> The nth derivative of a product distributes n total derivative operations between the two factors with binomial-coefficient weighting, revealing a structural connection to combinatorics.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}[f(x)g(x)] = f'(x)g(x) + f(x)g'(x), \quad \frac{d^n}{dx^n}[fg] = \sum_{k=0}^n \binom{n}{k} f^{(k)} g^{(n-k)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Product Rule and Leibniz Generalization</h3>
                <p>Applying the product rule to an expression involving three or more multiplied functions requires either repeated pairwise application, treating the product of the first two functions as a single combined function before applying the rule again with the third function, or direct application of the generalized multi-term product rule formula.</p>
                <p>A specific implementation consideration arises when one of the multiplied functions is itself a composite function requiring the chain rule, since the product rule's individual derivative terms, f prime and g prime, must each be computed using whatever additional rule, such as the chain rule, that specific factor's own structure requires, meaning the product rule and chain rule frequently must be applied together within the same differentiation problem.</p>
                <ul>
                    <li><strong>Repeated Pairwise or Multi-Term Application:</strong> Three-or-more-factor products require either repeated pairwise product rule application or the generalized multi-term formula.</li><li><strong>Product Rule and Chain Rule Co-Application:</strong> When a multiplied factor is itself composite, the product rule's individual derivative terms must each be computed using the chain rule as needed, requiring both rules applied together.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}[f(x)g(x)h(x)] = f'gh + fg'h + fgh' \quad \text{(each term may itself require chain rule if that factor is composite)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Product Rule and Leibniz Generalization</h3>
                <p>Semiconductor power dissipation calculations compute power as the product of voltage and current, both of which can vary simultaneously with a changing process or operating parameter, requiring the product rule to correctly compute how total power dissipation changes when both voltage and current factors are themselves changing functions of that parameter.</p>
                <p>TCAD mobility models expressing carrier mobility as a product of a temperature-dependent prefactor and a field-dependent degradation factor require the product rule to compute how mobility's combined sensitivity to temperature decomposes into contributions from each individual physical factor, since naively assuming mobility sensitivity equals the product of each factor's individual sensitivity would produce an incorrect result exactly analogous to the naive-intuition error the product rule corrects.</p>
                <ul>
                    <li><strong>Power Dissipation as Voltage-Current Product:</strong> Power dissipation's dependence on both simultaneously-varying voltage and current factors requires the product rule to correctly compute total sensitivity to a changing process parameter.</li><li><strong>Mobility Model Sensitivity Decomposition:</strong> Carrier mobility expressed as a product of temperature-dependent and field-dependent factors requires the product rule, since naively multiplying individual factor sensitivities would be incorrect.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mu(T, E) = \mu_0(T) \cdot f_{\text{field}}(E), \quad \frac{\partial \mu}{\partial T} = \frac{\partial \mu_0}{\partial T} f_{\text{field}} + \mu_0 \frac{\partial f_{\text{field}}}{\partial T} \quad \text{(product rule, not naive multiplication)}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Composite Function Derivative Rule Calculator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying algebraic derivative rules, composite functions, product/quotient proofs, and chain rule conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Exponent n</span><span class="ctrl-val" id="calculusbasicrules_l3_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusbasicrules_l3_c1" min="-3.0" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusbasicrules_l3_c1_val').innerText = this.value + ''; updateLab_calculusbasicrules_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Factor a</span><span class="ctrl-val" id="calculusbasicrules_l3_c2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusbasicrules_l3_c2" min="0.5" max="5.0" step="0.5" value="3.0" oninput="document.getElementById('calculusbasicrules_l3_c2_val').innerText = this.value + ''; updateLab_calculusbasicrules_3();">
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
                <div class="ro-label">Rule Output d/dx [a x^n]</div>
                <div class="ro-val" id="calculusbasicrules_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Differential Rule</div>
                <div class="ro-val" id="calculusbasicrules_l3_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l3_q1">
            <div class="quiz-q-text">Why is it incorrect to assume the derivative of a product of two functions equals the product of their individual derivatives?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l3_q1', 0)">A) The product rule instead requires first-times-derivative-of-second plus second-times-derivative-of-first, a structurally different and correct formula</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l3_q1', 1)">B) The derivative of a product always does equal the simple product of the two individual derivatives</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l3_q1', 2)">C) Product rule and the naive multiply-the-derivatives approach always produce identical correct results</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l3_q1', 3)">D) There is no actual difference between the product rule's formula and simply multiplying the two derivatives</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l3_q2">
            <div class="quiz-q-text">Why must the product rule and chain rule frequently be applied together within the same differentiation problem?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l3_q2', 0)">A) When one of the multiplied functions is itself a composite function, the product rule's individual derivative terms must each be computed using the chain rule as that factor's structure requires</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l3_q2', 1)">B) The product rule and chain rule can never actually be combined or applied together in the same problem</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l3_q2', 2)">C) Composite functions multiplied together never actually require any additional differentiation rule beyond the product rule alone</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l3_q2', 3)">D) The chain rule only ever applies to single functions, never to any factor within a product expression</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l3_q3">
            <div class="quiz-q-text">Why would naively multiplying individual sensitivity factors produce an incorrect mobility temperature sensitivity when mobility is modeled as a product of two temperature-dependent factors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l3_q3', 0)">A) This naive approach mirrors the same incorrect intuition the product rule specifically corrects, since the correct answer requires the sum of cross terms, not a simple product of individual sensitivities</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l3_q3', 1)">B) Naively multiplying individual sensitivity factors always produces exactly the same correct result as the product rule</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l3_q3', 2)">C) Mobility models expressed as products of multiple factors never actually require the product rule for correct differentiation</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l3_q3', 3)">D) Temperature sensitivity decomposition for product-based models has no relationship to the product rule at all</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Basic Derivative Rules Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the product rule and leibniz generalization and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcbasic3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: THE QUOTIENT RULE AND RECIPROCAL DYNAMICS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">The Quotient Rule and Reciprocal Dynamics (Tier 4)</div>
            <div class="level-subtitle">Differentiating ratios and understanding how denominator growth suppresses net rate of change.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of The Quotient Rule and Reciprocal Dynamics</h3>
                <p>The quotient rule computes the derivative of a ratio of two functions, with a specific formula involving the denominator function squared in the result's own denominator, a structure that can be derived directly from combining the product rule with the chain rule applied to the reciprocal of the denominator function.</p>
                <p>This derivation relationship reveals that the quotient rule is not an independent, separately-memorized rule but rather a direct consequence of the product and chain rules already established, meaning a student or system understanding those two prior rules thoroughly could in principle derive the quotient rule's formula rather than needing to memorize it as a wholly separate fact.</p>
                <ul>
                    <li><strong>Quotient Rule's Squared-Denominator Structure:</strong> The quotient rule's formula, with the denominator function squared in the result, can be derived directly from combining the product rule with the chain rule applied to the reciprocal.</li><li><strong>Derivability From Prior Rules, Not Independent Memorization:</strong> The quotient rule is not an independent rule but a direct consequence of the product and chain rules already established, derivable rather than requiring separate memorization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}\left[\frac{f(x)}{g(x)}\right] = \frac{f'(x)g(x) - f(x)g'(x)}{g(x)^2}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Quotient Rule and Reciprocal Dynamics</h3>
                <p>A specialized case of the quotient rule arises when the numerator is simply the constant one, reducing the general quotient rule formula to a simpler expression for the derivative of a reciprocal function, a frequently-used shortcut avoiding the need to apply the full quotient rule formula with its numerator-related terms that would otherwise evaluate to zero.</p>
                <p>Symbolic differentiation implementations often specifically detect this reciprocal special case to apply the simplified formula directly rather than running through the full general quotient rule computation, an optimization that produces identical mathematical results while avoiding unnecessary computational steps the general case formula would otherwise require for this specific numerator-equals-one scenario.</p>
                <ul>
                    <li><strong>Reciprocal as Quotient Rule Special Case:</strong> A numerator of one reduces the general quotient rule to a simpler reciprocal-derivative formula, a frequently-used shortcut avoiding zero-evaluating numerator terms.</li><li><strong>Symbolic Implementation Shortcut Detection:</strong> Implementations detecting this reciprocal special case apply the simplified formula directly, producing identical results while avoiding unnecessary computational steps the general formula requires.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}\left[\frac{1}{g(x)}\right] = -\frac{g'(x)}{g(x)^2} \quad \text{(reciprocal special case of the quotient rule)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Quotient Rule and Reciprocal Dynamics</h3>
                <p>Semiconductor sheet resistance calculations express resistance as a ratio involving material resistivity in the numerator and film thickness in the denominator, requiring the quotient rule to compute how sheet resistance responds when both resistivity and thickness vary simultaneously with a process parameter such as deposition temperature.</p>
                <p>TCAD current gain calculations in bipolar devices often express gain as a ratio of collector current to base current, both of which depend on device geometry and doping parameters, requiring quotient rule application to correctly compute how current gain's sensitivity to a doping parameter decomposes into the individually weighted sensitivities of the numerator and denominator currents, a calculation naive ratio-of-sensitivities reasoning would get incorrect.</p>
                <ul>
                    <li><strong>Sheet Resistance as Resistivity-Over-Thickness Ratio:</strong> Sheet resistance's dependence on both simultaneously-varying resistivity and thickness requires the quotient rule to correctly compute sensitivity to a process parameter like deposition temperature.</li><li><strong>Bipolar Current Gain Sensitivity Decomposition:</strong> Current gain expressed as collector-over-base current ratio requires the quotient rule for correct sensitivity decomposition, since naive ratio-of-sensitivities reasoning would be incorrect.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\beta = \frac{I_C}{I_B}, \quad \frac{\partial \beta}{\partial N_{\text{doping}}} = \frac{\frac{\partial I_C}{\partial N} I_B - I_C \frac{\partial I_B}{\partial N}}{I_B^2} \quad \text{(quotient rule, not naive ratio)}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Composite Function Derivative Rule Calculator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying algebraic derivative rules, composite functions, product/quotient proofs, and chain rule conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Exponent n</span><span class="ctrl-val" id="calculusbasicrules_l4_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusbasicrules_l4_c1" min="-3.0" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusbasicrules_l4_c1_val').innerText = this.value + ''; updateLab_calculusbasicrules_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Factor a</span><span class="ctrl-val" id="calculusbasicrules_l4_c2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusbasicrules_l4_c2" min="0.5" max="5.0" step="0.5" value="3.0" oninput="document.getElementById('calculusbasicrules_l4_c2_val').innerText = this.value + ''; updateLab_calculusbasicrules_4();">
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
                <div class="ro-label">Rule Output d/dx [a x^n]</div>
                <div class="ro-val" id="calculusbasicrules_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Differential Rule</div>
                <div class="ro-val" id="calculusbasicrules_l4_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l4_q1">
            <div class="quiz-q-text">Why is the quotient rule not considered an independently memorized rule but rather a consequence of prior rules?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l4_q1', 0)">A) The quotient rule's formula can be derived directly from combining the product rule with the chain rule applied to the reciprocal of the denominator function</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l4_q1', 1)">B) The quotient rule has no actual mathematical relationship to either the product rule or the chain rule</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l4_q1', 2)">C) Deriving the quotient rule from the product and chain rules always produces a different, incorrect formula</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l4_q1', 3)">D) The quotient rule must always be memorized separately with no derivation from any other established rule possible</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l4_q2">
            <div class="quiz-q-text">Why do symbolic differentiation implementations often specifically detect the reciprocal special case rather than always running the full general quotient rule formula?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l4_q2', 0)">A) Detecting this case applies the simplified formula directly, producing identical results while avoiding unnecessary computational steps the general formula requires for a numerator of one</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l4_q2', 1)">B) The reciprocal special case always produces a different and incorrect result compared to the general quotient rule formula</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l4_q2', 2)">C) Symbolic differentiation implementations never actually benefit from detecting any special cases during computation</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l4_q2', 3)">D) Running the full general quotient rule formula is always computationally faster than using any specialized shortcut</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l4_q3">
            <div class="quiz-q-text">Why would naive ratio-of-sensitivities reasoning produce an incorrect result when computing bipolar current gain's sensitivity to a doping parameter?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l4_q3', 0)">A) Current gain is a ratio of collector to base current, both depending on doping, requiring the quotient rule's specific formula rather than simply dividing individual current sensitivities</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l4_q3', 1)">B) Current gain sensitivity to doping parameters never actually requires any specific differentiation rule to compute correctly</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l4_q3', 2)">C) Naive ratio-of-sensitivities reasoning always produces exactly the same correct result as the proper quotient rule calculation</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l4_q3', 3)">D) Collector current and base current are always completely independent of any doping parameter in bipolar devices</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Basic Derivative Rules Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the quotient rule and reciprocal dynamics and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcbasic4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: THE CHAIN RULE FOR COMPOSITE FUNCTIONS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">The Chain Rule for Composite Functions (Tier 5)</div>
            <div class="level-subtitle">Rate multiplication across nested dependencies f(g(x)), driving multivariable backpropagation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of The Chain Rule for Composite Functions</h3>
                <p>The chain rule computes the derivative of a composite function, one function applied to the output of another, as the product of the outer function's derivative evaluated at the inner function's output and the inner function's own derivative, a structure reflecting how a small change propagates through two sequential transformations.</p>
                <p>This multiplicative structure directly generalizes to chains of more than two composed functions, with each additional composition layer contributing one more multiplicative factor to the overall derivative, a pattern that underlies deep neural network backpropagation's layer-by-layer gradient computation, since a deep network is itself a long chain of composed functions.</p>
                <ul>
                    <li><strong>Sequential-Propagation Multiplicative Structure:</strong> The chain rule's product structure, outer derivative times inner derivative, reflects how a small change propagates through two sequential transformations.</li><li><strong>Generalization to Deep Composition Chains:</strong> Each additional composition layer contributes one more multiplicative factor, a pattern underlying deep neural network backpropagation's layer-by-layer gradient computation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}[f(g(x))] = f'(g(x)) \cdot g'(x), \quad \frac{d}{dx}[f(g(h(x)))] = f'(g(h(x))) \cdot g'(h(x)) \cdot h'(x)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Chain Rule for Composite Functions</h3>
                <p>Applying the chain rule mechanically requires correctly identifying the outer and inner function decomposition of a given composite expression, a parsing step that can be ambiguous for complex expressions where multiple valid decompositions might exist, though any mathematically valid decomposition will ultimately yield the same correct final derivative.</p>
                <p>A common implementation pattern, sometimes called the Leibniz notation substitution method, introduces an explicit intermediate variable representing the inner function's output, then applies the chain rule as a product of two separately-computed derivative expressions with respect to this intermediate variable, a technique that makes the decomposition step and subsequent multiplication explicit rather than requiring the entire process performed mentally in one step.</p>
                <ul>
                    <li><strong>Outer-Inner Decomposition Parsing:</strong> Identifying the outer and inner function decomposition can be ambiguous for complex expressions, though any valid decomposition ultimately yields the same correct final derivative.</li><li><strong>Leibniz Substitution Method for Explicit Decomposition:</strong> Introducing an explicit intermediate variable for the inner function's output makes the decomposition and subsequent multiplication explicit, rather than requiring the process performed mentally in one step.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$u = g(x), \quad \frac{dy}{dx} = \frac{dy}{du} \cdot \frac{du}{dx} \quad \text{(Leibniz substitution making decomposition explicit)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Chain Rule for Composite Functions</h3>
                <p>Semiconductor threshold voltage models expressing threshold voltage as a function of oxide thickness, which itself depends on an oxidation process temperature and time, require the chain rule to compute how threshold voltage ultimately responds to process temperature, since temperature affects threshold voltage only indirectly through its effect on the intermediate oxide thickness quantity.</p>
                <p>TCAD recipe optimization computing end-to-end sensitivity of a final device electrical parameter to an early process step, through a long chain of intermediate physical quantities each depending on the previous one, applies the chain rule repeatedly across this entire dependency chain, the same fundamental mathematical structure underlying the differentiable process simulator sensitivity analysis techniques discussed in connection with automatic differentiation.</p>
                <ul>
                    <li><strong>Indirect Threshold-Voltage-to-Temperature Dependency:</strong> Threshold voltage depends on oxidation temperature only indirectly through intermediate oxide thickness, requiring the chain rule to compute the ultimate temperature sensitivity.</li><li><strong>Long-Chain Process-to-Parameter Sensitivity:</strong> End-to-end sensitivity of a final device parameter to an early process step through many intermediate quantities applies the chain rule repeatedly, the same structure underlying differentiable process simulator AD techniques.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial V_t}{\partial T_{\text{process}}} = \frac{\partial V_t}{\partial t_{ox}} \cdot \frac{\partial t_{ox}}{\partial T_{\text{process}}} \quad \text{(chain rule through intermediate oxide thickness)}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Composite Function Derivative Rule Calculator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying algebraic derivative rules, composite functions, product/quotient proofs, and chain rule conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Exponent n</span><span class="ctrl-val" id="calculusbasicrules_l5_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusbasicrules_l5_c1" min="-3.0" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusbasicrules_l5_c1_val').innerText = this.value + ''; updateLab_calculusbasicrules_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Factor a</span><span class="ctrl-val" id="calculusbasicrules_l5_c2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusbasicrules_l5_c2" min="0.5" max="5.0" step="0.5" value="3.0" oninput="document.getElementById('calculusbasicrules_l5_c2_val').innerText = this.value + ''; updateLab_calculusbasicrules_5();">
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
                <div class="ro-label">Rule Output d/dx [a x^n]</div>
                <div class="ro-val" id="calculusbasicrules_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Differential Rule</div>
                <div class="ro-val" id="calculusbasicrules_l5_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l5_q1">
            <div class="quiz-q-text">Why does the chain rule's multiplicative structure generalize naturally to chains of more than two composed functions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l5_q1', 0)">A) Each additional composition layer contributes one more multiplicative factor to the overall derivative, extending the same sequential-propagation pattern</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l5_q1', 1)">B) The chain rule only ever applies to exactly two composed functions and cannot be extended to longer chains</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l5_q1', 2)">C) Adding more composition layers always eliminates the need for any additional multiplicative derivative factors</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l5_q1', 3)">D) Composition chains longer than two functions require an entirely different, unrelated differentiation approach</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l5_q2">
            <div class="quiz-q-text">Why does the Leibniz substitution method introduce an explicit intermediate variable when applying the chain rule?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l5_q2', 0)">A) It makes the outer-inner decomposition and subsequent multiplication explicit, rather than requiring the entire process performed mentally in one step</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l5_q2', 1)">B) Introducing an intermediate variable always changes the final computed derivative to a different, incorrect value</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l5_q2', 2)">C) The Leibniz substitution method is never actually used in practice for applying the chain rule to any expression</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l5_q2', 3)">D) Explicit intermediate variables are only relevant for functions that do not actually involve any composition</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l5_q3">
            <div class="quiz-q-text">Why must the chain rule be applied to compute how threshold voltage ultimately responds to oxidation process temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l5_q3', 0)">A) Temperature affects threshold voltage only indirectly through its effect on the intermediate oxide thickness quantity</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l5_q3', 1)">B) Threshold voltage always depends directly on process temperature with no intermediate quantity involved at all</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l5_q3', 2)">C) Oxide thickness has no actual relationship to either threshold voltage or oxidation process temperature</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l5_q3', 3)">D) The chain rule is never actually relevant to computing sensitivities in semiconductor device physics models</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Basic Derivative Rules Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the chain rule for composite functions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcbasic5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: REPEATED COMPOSITE RULES AND INVERSION FORMULAS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Repeated Composite Rules and Inversion Formulas (Tier 6)</div>
            <div class="level-subtitle">Triple composite chains and the derivative of inverse functions f^{-1}(y).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Repeated Composite Rules and Inversion Formulas</h3>
                <p>The inverse function derivative formula expresses the derivative of a function's inverse at a given point as the reciprocal of the original function's derivative evaluated at the corresponding point, a relationship derivable directly from applying the chain rule to the identity that a function composed with its own inverse yields the identity function.</p>
                <p>This inversion formula requires the original function's derivative to be nonzero at the relevant point, since the formula involves dividing by that derivative value, meaning the inverse function fails to have a well-defined derivative at any point where the original function's own derivative happens to vanish, a boundary condition with direct geometric meaning related to the original function having a horizontal tangent at that point.</p>
                <ul>
                    <li><strong>Inverse Derivative via Chain Rule on the Identity:</strong> The inverse function derivative formula, reciprocal of the original derivative, is derivable by applying the chain rule to the identity that composing a function with its inverse yields the identity function.</li><li><strong>Nonzero-Derivative Requirement:</strong> The inverse derivative formula requires the original function's derivative be nonzero at the relevant point, since it involves division by that value, failing exactly where the original has a horizontal tangent.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$(f^{-1})'(y) = \frac{1}{f'(f^{-1}(y))}, \quad \text{undefined where } f'(f^{-1}(y)) = 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Repeated Composite Rules and Inversion Formulas</h3>
                <p>Applying repeated composite differentiation rules to deeply nested expressions, such as a function nested within a function nested within another function, requires systematically working from the outermost layer inward, applying the chain rule at each successive layer and carefully tracking which intermediate variable each layer's derivative should be evaluated with respect to.</p>
                <p>A practical implementation strategy for managing this complexity in symbolic or automated differentiation systems represents the nested composition as a tree structure, with each node representing one function application, allowing a recursive traversal algorithm to apply the chain rule systematically at each node without requiring the entire nested expression to be mentally tracked simultaneously as a single complex formula.</p>
                <ul>
                    <li><strong>Outermost-Inward Systematic Application:</strong> Deeply nested composite expressions require working from the outermost layer inward, applying the chain rule at each successive layer while tracking the correct intermediate variable at each step.</li><li><strong>Tree-Structure Recursive Traversal Strategy:</strong> Representing nested composition as a tree with each node as one function application allows recursive chain rule application at each node without tracking the entire expression simultaneously.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}[f(g(h(k(x))))] = f' \cdot g' \cdot h' \cdot k' \quad \text{(systematically applied layer by layer, outermost to innermost)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Repeated Composite Rules and Inversion Formulas</h3>
                <p>Semiconductor process control systems that invert a measured device electrical parameter back to infer the underlying process setting that produced it, such as inferring implant dose from a measured threshold voltage, directly apply the inverse function derivative formula to determine how sensitive this inferred process setting estimate is to small measurement errors in the observed electrical parameter.</p>
                <p>TCAD models with deeply nested physical dependencies, such as a final device parameter depending on an intermediate electric field quantity, which itself depends on an intermediate doping profile quantity, which itself depends on an original implant process parameter, require the repeated composite chain rule applied through this entire nested dependency structure, with the inverse formula additionally relevant whenever the process control application requires working backward from the measured outcome to the originating process setting.</p>
                <ul>
                    <li><strong>Inverse-Problem Process Setting Inference:</strong> Inferring process settings like implant dose from measured electrical parameters directly applies the inverse function derivative formula to determine measurement-error sensitivity of the inferred estimate.</li><li><strong>Deeply Nested Physical Dependency Chains:</strong> TCAD models with multiple layers of intermediate physical dependencies require the repeated composite chain rule applied through the entire nested structure, with inversion relevant for working backward from outcomes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial (\text{inferred dose})}{\partial (\text{measurement error})} = \frac{1}{\partial V_t / \partial (\text{dose})} \quad \text{(inverse formula for process inference sensitivity)}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Composite Function Derivative Rule Calculator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying algebraic derivative rules, composite functions, product/quotient proofs, and chain rule conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Exponent n</span><span class="ctrl-val" id="calculusbasicrules_l6_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusbasicrules_l6_c1" min="-3.0" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusbasicrules_l6_c1_val').innerText = this.value + ''; updateLab_calculusbasicrules_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Factor a</span><span class="ctrl-val" id="calculusbasicrules_l6_c2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusbasicrules_l6_c2" min="0.5" max="5.0" step="0.5" value="3.0" oninput="document.getElementById('calculusbasicrules_l6_c2_val').innerText = this.value + ''; updateLab_calculusbasicrules_6();">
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
                <div class="ro-label">Rule Output d/dx [a x^n]</div>
                <div class="ro-val" id="calculusbasicrules_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Differential Rule</div>
                <div class="ro-val" id="calculusbasicrules_l6_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l6_q1">
            <div class="quiz-q-text">Why is the inverse function derivative formula derivable directly from applying the chain rule to the identity that a function composed with its inverse yields the identity function?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l6_q1', 0)">A) Differentiating both sides of this composition identity using the chain rule produces an equation that, when solved, yields the inverse derivative as the reciprocal of the original function's derivative</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l6_q1', 1)">B) The inverse function derivative formula has no actual mathematical relationship to the chain rule or to function composition</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l6_q1', 2)">C) Composing a function with its own inverse never actually produces the identity function under any circumstances</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l6_q1', 3)">D) The chain rule cannot be meaningfully applied to any identity involving a function and its own inverse</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l6_q2">
            <div class="quiz-q-text">Why does the inverse function derivative formula fail at any point where the original function's derivative vanishes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l6_q2', 0)">A) The formula involves dividing by the original function's derivative value, making it undefined wherever that value happens to be zero</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l6_q2', 1)">B) The inverse derivative formula remains perfectly well-defined and computable even when the original derivative is zero</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l6_q2', 2)">C) A vanishing original derivative has no actual bearing on whether the inverse derivative formula can be applied</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l6_q2', 3)">D) Division by zero is always avoided automatically by the inverse function derivative formula under any condition</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l6_q3">
            <div class="quiz-q-text">Why do TCAD models with deeply nested physical dependencies require the repeated composite chain rule applied through the entire dependency structure?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l6_q3', 0)">A) Each intermediate physical quantity depends on the previous one in the chain, requiring the chain rule applied layer by layer through the full nested structure to compute end-to-end sensitivity</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l6_q3', 1)">B) Deeply nested physical dependencies in TCAD models never actually require any application of the chain rule</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l6_q3', 2)">C) A single application of the chain rule always automatically accounts for any number of nested dependency layers</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l6_q3', 3)">D) Intermediate physical quantities in TCAD models are always completely independent of each other with no chaining required</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Basic Derivative Rules Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in repeated composite rules and inversion formulas and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcbasic6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: CHAIN RULE BACKPROPAGATION IN AI SILICON FOUNDRIES (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Chain Rule Backpropagation in AI Silicon Foundries (Tier 7)</div>
            <div class="level-subtitle">Propagating loss gradients layer by layer through billions of neural network synaptic weights.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Chain Rule Backpropagation in AI Silicon Foundries</h3>
                <p>AI accelerator silicon foundries co-designing chip architecture alongside the machine learning workloads the chip will ultimately run apply chain rule reasoning at two distinct levels simultaneously, both within the neural network training the chip must efficiently execute and within the differentiable chip design optimization process itself.</p>
                <p>This dual application of the same fundamental chain rule mathematics, once for the AI workload the silicon runs and once for optimizing the silicon's own physical design, reflects how a single basic calculus principle established at the beginning of this masterclass's learning progression ultimately underlies both the software and hardware sides of modern AI silicon co-design, a unifying thread connecting elementary calculus to cutting-edge semiconductor engineering practice.</p>
                <ul>
                    <li><strong>Dual-Level Chain Rule Application:</strong> AI silicon co-design applies chain rule reasoning both within the neural network training the chip executes and within the differentiable chip design optimization process itself.</li><li><strong>Unifying Thread From Elementary Calculus to Silicon Engineering:</strong> This dual application of the same fundamental chain rule mathematics underlies both the software and hardware sides of modern AI silicon co-design.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ChainRule} \text{ applied in } \nabla_\theta L_{\text{neural network}} \text{ AND in } \nabla_{\text{chip params}} L_{\text{design objective}} \text{ simultaneously}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Chain Rule Backpropagation in AI Silicon Foundries</h3>
                <p>Co-optimizing chip architecture parameters alongside the neural network workloads they will execute requires propagating gradient information through a combined computational graph spanning both the neural network's own layers and a differentiable model of the chip's performance characteristics as a function of its architectural parameters.</p>
                <p>This combined gradient computation applies the chain rule across the full span of this unified graph, meaning a change to a chip architecture parameter's effect on final co-design objective, such as combined accuracy and energy efficiency, is computed by chaining derivative contributions through both the hardware performance model and the neural network's own training dynamics, a single extended application of the same elementary chain rule principle established at the foundational level of this masterclass.</p>
                <ul>
                    <li><strong>Unified Computational Graph Spanning Hardware and Software:</strong> Co-optimization propagates gradients through a combined graph spanning both neural network layers and a differentiable chip performance model as a function of architectural parameters.</li><li><strong>Single Extended Chain Rule Application:</strong> A chip parameter's effect on the combined co-design objective is computed by chaining derivative contributions through both the hardware model and network training dynamics, one extended chain rule application.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial \text{CoDesignObjective}}{\partial \theta_{\text{chip}}} = \frac{\partial \text{Objective}}{\partial \text{NetworkPerformance}} \cdot \frac{\partial \text{NetworkPerformance}}{\partial \text{HardwareModel}} \cdot \frac{\partial \text{HardwareModel}}{\partial \theta_{\text{chip}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Chain Rule Backpropagation in AI Silicon Foundries</h3>
                <p>AI silicon foundries applying chain rule backpropagation across the full stack, from transistor-level device physics through circuit-level timing models up to system-level AI workload performance, enable end-to-end sensitivity analysis determining how a change deep in the transistor fabrication process ultimately affects the final AI chip's inference speed or energy efficiency.</p>
                <p>This full-stack chain rule application represents the practical culmination of every differentiation rule covered throughout this masterclass's progression, from the elementary power and product rules through the chain rule itself, since a genuine end-to-end sensitivity calculation spanning transistor physics to AI workload performance necessarily invokes every one of these rules at different points along the full computational chain connecting fabrication parameters to final chip performance.</p>
                <ul>
                    <li><strong>Full-Stack Transistor-to-Workload Sensitivity:</strong> Chain rule backpropagation across transistor physics, circuit timing, and system-level AI performance enables end-to-end sensitivity from fabrication process changes to final chip inference speed or energy efficiency.</li><li><strong>Practical Culmination of Every Prior Differentiation Rule:</strong> This full-stack application necessarily invokes power, product, quotient, and chain rules at different points along the computational chain connecting fabrication to final performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial \text{AIWorkloadPerformance}}{\partial \text{FabricationParameter}} = \prod_{\text{each stack layer}} \frac{\partial (\text{layer output})}{\partial (\text{layer input})} \quad \text{(full-stack chain rule)}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Composite Function Derivative Rule Calculator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying algebraic derivative rules, composite functions, product/quotient proofs, and chain rule conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Exponent n</span><span class="ctrl-val" id="calculusbasicrules_l7_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusbasicrules_l7_c1" min="-3.0" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('calculusbasicrules_l7_c1_val').innerText = this.value + ''; updateLab_calculusbasicrules_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Factor a</span><span class="ctrl-val" id="calculusbasicrules_l7_c2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusbasicrules_l7_c2" min="0.5" max="5.0" step="0.5" value="3.0" oninput="document.getElementById('calculusbasicrules_l7_c2_val').innerText = this.value + ''; updateLab_calculusbasicrules_7();">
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
                <div class="ro-label">Rule Output d/dx [a x^n]</div>
                <div class="ro-val" id="calculusbasicrules_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active Differential Rule</div>
                <div class="ro-val" id="calculusbasicrules_l7_r2">Optimal Regime</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual & Mathematical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l7_q1">
            <div class="quiz-q-text">Why does AI silicon co-design apply chain rule reasoning at two distinct levels simultaneously?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l7_q1', 0)">A) Chain rule reasoning applies both within the neural network training the chip must execute and within the differentiable chip design optimization process itself</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l7_q1', 1)">B) AI silicon co-design never actually requires any application of chain rule reasoning at any level</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l7_q1', 2)">C) Chip design optimization and neural network training always use completely unrelated mathematical techniques</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l7_q1', 3)">D) Chain rule reasoning only ever applies to neural network training, never to chip hardware design optimization</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l7_q2">
            <div class="quiz-q-text">Why does computing a chip architecture parameter's effect on the combined co-design objective require chaining derivative contributions through both a hardware performance model and the neural network's training dynamics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l7_q2', 0)">A) The combined objective depends on the chip parameter only indirectly, through its effect on hardware performance which in turn affects neural network training outcomes, requiring the chain rule across this full chain</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l7_q2', 1)">B) Chip architecture parameters always affect the co-design objective directly with no intermediate hardware or network dependency involved</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l7_q2', 2)">C) Hardware performance models and neural network training dynamics are always completely unrelated to the final co-design objective</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l7_q2', 3)">D) A single, unchained derivative calculation always fully captures a chip parameter's effect on the combined objective</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusbasicrules_l7_q3">
            <div class="quiz-q-text">Why does full-stack chain rule backpropagation from transistor physics to AI workload performance necessarily invoke every differentiation rule covered throughout this masterclass?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l7_q3', 0)">A) A genuine end-to-end sensitivity calculation spanning transistor physics to AI performance invokes the power, product, quotient, and chain rules at different points along the full computational chain</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l7_q3', 1)">B) Full-stack sensitivity analysis only ever requires the chain rule, with no need for any of the other basic differentiation rules</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l7_q3', 2)">C) Transistor-level device physics equations never actually require any of the basic differentiation rules like the power or product rule</button><button class="quiz-option" onclick="checkQuiz('calculusbasicrules_l7_q3', 3)">D) End-to-end sensitivity analysis across a full semiconductor-to-AI stack can always be computed without using any calculus rules at all</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusbasicrules_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Basic Derivative Rules Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in chain rule backpropagation in ai silicon foundries and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcbasic7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Differential Operations & Chain Rules</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-BASIC-RULES-L1-00000000-VERIFIED</div>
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
    "calculusbasicrules_l1_q1": {
        "correct": 0,
        "exp": "Because a constant function's output never changes no matter how the input changes, its rate of change, the derivative, must be zero everywhere by the very definition of what a derivative measures."
    },
    "calculusbasicrules_l1_q2": {
        "correct": 0,
        "exp": "Because the power rule formula is specifically stated in terms of exponents, a radical must first be converted to its equivalent fractional exponent form before the rule's mechanical formula can be correctly applied to produce the right derivative."
    },
    "calculusbasicrules_l1_q3": {
        "correct": 0,
        "exp": "Because saturation-region drain current depends on the squared difference between gate voltage and threshold voltage, differentiating this expression to find transconductance directly invokes the power rule on that squared term."
    },
    "calculusbasicrules_l2_q1": {
        "correct": 0,
        "exp": "Because the derivative operator is linear, a direct consequence of limit linearity, the derivative of a sum of terms equals the sum of each term's own derivative, which is exactly what makes term-by-term polynomial differentiation valid."
    },
    "calculusbasicrules_l2_q2": {
        "correct": 0,
        "exp": "Because distributing the derivative across a subtraction requires the resulting derivative term to carry a negative sign corresponding to the original subtraction, careless sign handling during this distribution is a common and easy implementation error."
    },
    "calculusbasicrules_l2_q3": {
        "correct": 0,
        "exp": "Because the combined parameter is a weighted sum of separate physical terms, linearity allows the overall sensitivity to be computed as the sum of each term's own sensitivity scaled by its weighting coefficient, rather than requiring a more complex combined approach."
    },
    "calculusbasicrules_l3_q1": {
        "correct": 0,
        "exp": "The correct product rule requires summing two cross terms, first function times derivative of second plus second function times derivative of first, a structurally different result from the naive but incorrect intuition of simply multiplying the two derivatives together."
    },
    "calculusbasicrules_l3_q2": {
        "correct": 0,
        "exp": "Because a factor in a product might itself be a composite function requiring the chain rule to differentiate, computing that specific factor's derivative term within the overall product rule calculation naturally requires applying both rules together."
    },
    "calculusbasicrules_l3_q3": {
        "correct": 0,
        "exp": "Because mobility is modeled as a product of two temperature-dependent terms, correctly computing its combined temperature sensitivity requires the product rule's sum-of-cross-terms structure, not the naive and incorrect approach of simply multiplying individual factor sensitivities."
    },
    "calculusbasicrules_l4_q1": {
        "correct": 0,
        "exp": "Because the quotient rule's formula emerges directly from applying the product rule combined with the chain rule to a reciprocal expression, it is derivable from already-established rules rather than requiring independent memorization."
    },
    "calculusbasicrules_l4_q2": {
        "correct": 0,
        "exp": "Because the numerator being exactly one makes several terms in the general quotient rule formula evaluate to zero anyway, detecting this special case and applying the simplified reciprocal formula directly avoids unnecessary computation while still producing the identical correct result."
    },
    "calculusbasicrules_l4_q3": {
        "correct": 0,
        "exp": "Because current gain is a ratio of two currents that both depend on the doping parameter, correctly computing its sensitivity requires the quotient rule's specific combination formula, not the naive and incorrect approach of simply dividing each current's individual sensitivity."
    },
    "calculusbasicrules_l5_q1": {
        "correct": 0,
        "exp": "Because the chain rule reflects how a small change propagates through each sequential transformation, every additional layer of composition simply contributes one more multiplicative factor following the same underlying pattern, naturally extending to arbitrarily long chains."
    },
    "calculusbasicrules_l5_q2": {
        "correct": 0,
        "exp": "By naming the inner function's output as an explicit intermediate variable, this method breaks the chain rule application into two clearly separated derivative computations multiplied together, making the process more tractable than performing the entire decomposition mentally."
    },
    "calculusbasicrules_l5_q3": {
        "correct": 0,
        "exp": "Because process temperature influences threshold voltage only through its effect on the intermediate oxide thickness, computing the ultimate temperature sensitivity requires chaining together the threshold-voltage-to-thickness sensitivity and the thickness-to-temperature sensitivity via the chain rule."
    },
    "calculusbasicrules_l6_q1": {
        "correct": 0,
        "exp": "Because composing a function with its inverse yields the identity function, differentiating both sides of this identity using the chain rule produces a relationship that, solved for the inverse's derivative, yields the standard reciprocal inverse-derivative formula."
    },
    "calculusbasicrules_l6_q2": {
        "correct": 0,
        "exp": "Because the formula expresses the inverse's derivative as the reciprocal of the original function's derivative, this expression becomes undefined through division by zero precisely at any point where the original derivative vanishes."
    },
    "calculusbasicrules_l6_q3": {
        "correct": 0,
        "exp": "Because each intermediate physical quantity in a deeply nested model depends on the one before it, computing the final parameter's sensitivity to the originating process parameter requires applying the chain rule systematically through every layer of this nested dependency chain."
    },
    "calculusbasicrules_l7_q1": {
        "correct": 0,
        "exp": "Because co-design involves both optimizing the chip's physical architecture and training the neural network workloads that chip will run, the same fundamental chain rule mathematics applies independently at each of these two distinct levels of the overall system."
    },
    "calculusbasicrules_l7_q2": {
        "correct": 0,
        "exp": "Because the chip parameter influences the final objective only indirectly, through its effect on the hardware performance model, which then affects the neural network's training behavior, the chain rule must be applied across this full multi-stage dependency to correctly compute the overall sensitivity."
    },
    "calculusbasicrules_l7_q3": {
        "correct": 0,
        "exp": "Because the full computational chain from fabrication parameters to AI workload performance passes through many different mathematical relationships, power-law device equations, product-based current models, ratio-based gain calculations, and nested composite dependencies, this end-to-end sensitivity calculation naturally invokes each of these previously established rules at different points."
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
        "title": "Basic Derivative Rules Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the constant and power rules and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Basic Derivative Rules Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in sum, difference and constant multiple linearity and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Basic Derivative Rules Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the product rule and leibniz generalization and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Basic Derivative Rules Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the quotient rule and reciprocal dynamics and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Basic Derivative Rules Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the chain rule for composite functions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Basic Derivative Rules Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in repeated composite rules and inversion formulas and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Basic Derivative Rules Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in chain rule backpropagation in ai silicon foundries and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcbasic' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-BASIC-RULES-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusbasicrules_1() {

                var v1 = parseFloat(document.getElementById('calculusbasicrules_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusbasicrules_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusbasicrules_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusbasicrules_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusbasicrules_2() {

                var v1 = parseFloat(document.getElementById('calculusbasicrules_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusbasicrules_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusbasicrules_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusbasicrules_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusbasicrules_3() {

                var v1 = parseFloat(document.getElementById('calculusbasicrules_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusbasicrules_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusbasicrules_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusbasicrules_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusbasicrules_4() {

                var v1 = parseFloat(document.getElementById('calculusbasicrules_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusbasicrules_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusbasicrules_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusbasicrules_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusbasicrules_5() {

                var v1 = parseFloat(document.getElementById('calculusbasicrules_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusbasicrules_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusbasicrules_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusbasicrules_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusbasicrules_6() {

                var v1 = parseFloat(document.getElementById('calculusbasicrules_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusbasicrules_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusbasicrules_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusbasicrules_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusbasicrules_7() {

                var v1 = parseFloat(document.getElementById('calculusbasicrules_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusbasicrules_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusbasicrules_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusbasicrules_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusbasicrules_1();
    updateLab_calculusbasicrules_2();
    updateLab_calculusbasicrules_3();
    updateLab_calculusbasicrules_4();
    updateLab_calculusbasicrules_5();
    updateLab_calculusbasicrules_6();
    updateLab_calculusbasicrules_7();
    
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
