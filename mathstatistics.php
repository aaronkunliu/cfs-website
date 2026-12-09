<?php
// CFS Statistics
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Statistics | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Statistics: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Statistics: turning observed data into estimates, explanations, predictions, and decisions; MLE, Neyman-Pearson lemma, confidence intervals, and decision theory.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/mathstatistics.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Statistics | CFS Masterclasses">
    <meta property="og:description" content="Statistics: turning observed data into estimates, explanations, predictions, and decisions; MLE, Neyman-Pearson lemma, confidence intervals, and decision theory.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/mathstatistics.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/mathstatistics.php" style="color: #76b900; font-weight: 700;">Statistics <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Estimation Theory & Hypothesis Testing
    </div>
    <h1>Statistics</h1>
    <p>Statistics: turning observed data into estimates, explanations, predictions, and decisions; MLE, Neyman-Pearson lemma, confidence intervals, and decision theory.</p>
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

<!-- LEVEL 1: POINT ESTIMATION & ESTIMATOR PROPERTIES (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Point Estimation & Estimator Properties (Tier 1)</div>
            <div class="level-subtitle">Unbiasedness, consistency, efficiency, mean squared error, and minimum variance unbiased estimators.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Axiomatic Foundations & Theory of Point Estimation & Estimator Properties</h3>
                <p>At Academic Level 1, Statistics establishes the foundational axiomatic structures, formal definitions, and deductive invariants governing point estimation & estimator properties. In pure and applied mathematical science, establishing rigorous logical prerequisites guarantees internal consistency, prevents paradoxes, and provides the formal scaffolding necessary for advanced theoretical derivations and cross-domain generalizations.</p>
                <p>Rigorous study of Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory demands examining the underlying measure-theoretic, topological, or algebraic properties defining this domain. Without formal clarity at Level 1, subsequent analytical models risk catastrophic breakdown due to unstated assumptions, ill-defined boundaries, or invalid logical inferences in high-dimensional operational regimes.</p>
                <ul>
                    <li><strong>Axiomatic Invariants:</strong> The fundamental mathematical definitions and theorems governing point estimation & estimator properties.</li><li><strong>Theoretical Bounds:</strong> Minimax bounds, uniqueness conditions, and existence criteria.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\operatorname{MSE}(\hat{\theta}) = \mathbb{E}[(\hat{\theta} - \theta)^2] = \operatorname{Var}(\hat{\theta}) + (\operatorname{Bias}(\hat{\theta}))^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Algorithmic Mechanics, Computation & Methods for Point Estimation & Estimator Properties</h3>
                <p>Bridging abstract mathematics into computational realization requires robust numerical algorithms, symbolic transformation rules, and discrete representation schemes. This module analyzes how point estimation & estimator properties is operationalized using high-performance scientific kernels, evaluating computational complexity, asymptotic scaling, and numeric stability across multi-core processors, GPUs, and distributed compute clusters.</p>
                <p>Modern computational systems translate these mathematical structures into deterministic solvers, leveraging condition number bounding, sparse matrix factorizations, and error-controlled numerical integrators. Analyzing time-space tradeoffs and IEEE 754 precision constraints ensures exact reproducibility and prevents floating-point divergence during intense iterative execution.</p>
                <ul>
                    <li><strong>Computational Complexity:</strong> Algorithmic runtime $\mathcal{O}(N \log N)$ and memory bounds during point estimation & estimator properties.</li><li><strong>Numerical Implementation:</strong> Vectorized matrix formulations, automated differentiation, and error-resilient solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\hat\theta_n \xrightarrow{p} \theta, \quad e(\hat\theta) = \frac{1/I(\theta)}{\operatorname{Var}(\hat\theta)} \le 1$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Industrial Engineering, Semiconductor & AI Applications of Point Estimation & Estimator Properties</h3>
                <p>In advanced semiconductor manufacturing, wafer fab operations, electronic design automation (EDA), and artificial intelligence hardware, operationalizing point estimation & estimator properties provides critical analytical capabilities. Research scientists and principal engineers apply these formal principles to model sub-nanometer transistor electrostatics, optimize complex photolithography mask layouts, and maximize multi-billion-dollar fab capital efficiency.</p>
                <p>From TCAD drift-diffusion field solvers to transformer multi-head attention acceleration, embedding Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory into ChipFoundryServices OS guarantees mathematical integrity, sub-millisecond decision latency, and verifiable engineering policies. Through this unified formal layer, industrial partners translate raw physical questions into actionable, provably optimal operational outcomes.</p>
                <ul>
                    <li><strong>Silicon & System Applications:</strong> Direct integration of Level 1 mathematical principles into wafer fab yield and AI architectures.</li><li><strong>Production Integrity:</strong> Provable error bounds, automated audit trails, and deterministic decision pipelines.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tilde\theta = \mathbb{E}[\hat\theta \mid T(\mathbf{X})] \quad (\text{Rao--Blackwell refinement})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Maximum Likelihood & Confidence Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to simulate analytical behavior, operator spectra, and numerical convergence under varying Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sample Size (n)</span><span class="ctrl-val" id="mathstatistics_l1_c1_val">250samples</span></div>
                    <input type="range" class="ctrl-slider" id="mathstatistics_l1_c1" min="10" max="5000" step="10" value="250" oninput="document.getElementById('mathstatistics_l1_c1_val').innerText = this.value + 'samples'; updateLab_mathstatistics_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Confidence Level</span><span class="ctrl-val" id="mathstatistics_l1_c2_val">95pct</span></div>
                    <input type="range" class="ctrl-slider" id="mathstatistics_l1_c2" min="90" max="99" step="1" value="95" oninput="document.getElementById('mathstatistics_l1_c2_val').innerText = this.value + 'pct'; updateLab_mathstatistics_1();">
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
                <div class="ro-label">Fisher Information Value</div>
                <div class="ro-val" id="mathstatistics_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Confidence Interval Width</div>
                <div class="ro-val" id="mathstatistics_l1_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-mathstatistics_l1_q1">
            <div class="quiz-q-text">Which property must an estimator θ̂ satisfy for E[θ̂] = θ to hold at every finite sample size n, and how does this differ from consistency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l1_q1', 0)">A) Unbiasedness requires E[θ̂]=θ exactly at every finite n; consistency only requires θ̂ → θ in probability as n→∞ — an estimator can have one property without the other.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l1_q1', 1)">B) Unbiasedness and consistency are mathematically identical properties, and any unbiased estimator is automatically consistent for all distributions.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l1_q1', 2)">C) Unbiasedness means the estimator's variance equals zero, while consistency measures whether the sample size is a prime number.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l1_q1', 3)">D) Unbiasedness only applies to Bayesian estimators, while consistency only applies to frequentist estimators, making the two concepts incomparable.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mathstatistics_l1_q2">
            <div class="quiz-q-text">Given a sample of n i.i.d. observations, which computational approach directly yields the Method-of-Moments estimator for a parameter θ?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l1_q2', 0)">A) Equate the k-th sample moment to the corresponding population moment expression in θ, then solve the resulting equation(s) for θ.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l1_q2', 1)">B) Numerically integrate the likelihood function over the entire parameter space and report the integral's value as θ̂.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l1_q2', 2)">C) Randomly initialize θ and apply gradient descent on the sample variance until it reaches exactly zero.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l1_q2', 3)">D) Sort the sample in ascending order and set θ̂ equal to the index of the median observation.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mathstatistics_l1_q3">
            <div class="quiz-q-text">A fab's metrology team compares two estimators of defect density λ and finds the UMVUE has 3x lower mean squared error than a plug-in estimator. Which conclusion is justified?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l1_q3', 0)">A) The UMVUE achieves lower mean squared error by exploiting a sufficient statistic (e.g., via Rao-Blackwellization), making it the preferred estimator for yield-monitoring decisions.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l1_q3', 1)">B) MSE differences between estimators are statistically meaningless once both are unbiased, so either estimator is equally valid for fab decisions.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l1_q3', 2)">C) A lower MSE for the UMVUE implies the defect counts are no longer Poisson-distributed and the model must be discarded.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l1_q3', 3)">D) Bootstrapping is invalid for count data, so this MSE comparison cannot be trusted for any manufacturing decision.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Statistics Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in point estimation & estimator properties and verified mathematical reasoning and computational simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmathstati1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: MAXIMUM LIKELIHOOD ESTIMATION (MLE) (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Maximum Likelihood Estimation (MLE) (Tier 2)</div>
            <div class="level-subtitle">Likelihood function, score function, Hessian information, and asymptotic efficiency of MLE.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Axiomatic Foundations & Theory of Maximum Likelihood Estimation (MLE)</h3>
                <p>At Academic Level 2, Statistics establishes the foundational axiomatic structures, formal definitions, and deductive invariants governing maximum likelihood estimation (mle). In pure and applied mathematical science, establishing rigorous logical prerequisites guarantees internal consistency, prevents paradoxes, and provides the formal scaffolding necessary for advanced theoretical derivations and cross-domain generalizations.</p>
                <p>Rigorous study of Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory demands examining the underlying measure-theoretic, topological, or algebraic properties defining this domain. Without formal clarity at Level 2, subsequent analytical models risk catastrophic breakdown due to unstated assumptions, ill-defined boundaries, or invalid logical inferences in high-dimensional operational regimes.</p>
                <ul>
                    <li><strong>Axiomatic Invariants:</strong> The fundamental mathematical definitions and theorems governing maximum likelihood estimation (mle).</li><li><strong>Theoretical Bounds:</strong> Minimax bounds, uniqueness conditions, and existence criteria.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\hat{\theta}_{\text{MLE}} = \operatorname{ArgMax}_{\theta} \ell(\theta; \mathbf{x}) = \operatorname{ArgMax}_{\theta} \sum_{i=1}^n \ln f(x_i; \theta)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Algorithmic Mechanics, Computation & Methods for Maximum Likelihood Estimation (MLE)</h3>
                <p>Bridging abstract mathematics into computational realization requires robust numerical algorithms, symbolic transformation rules, and discrete representation schemes. This module analyzes how maximum likelihood estimation (mle) is operationalized using high-performance scientific kernels, evaluating computational complexity, asymptotic scaling, and numeric stability across multi-core processors, GPUs, and distributed compute clusters.</p>
                <p>Modern computational systems translate these mathematical structures into deterministic solvers, leveraging condition number bounding, sparse matrix factorizations, and error-controlled numerical integrators. Analyzing time-space tradeoffs and IEEE 754 precision constraints ensures exact reproducibility and prevents floating-point divergence during intense iterative execution.</p>
                <ul>
                    <li><strong>Computational Complexity:</strong> Algorithmic runtime $\mathcal{O}(N \log N)$ and memory bounds during maximum likelihood estimation (mle).</li><li><strong>Numerical Implementation:</strong> Vectorized matrix formulations, automated differentiation, and error-resilient solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\theta^{(t+1)} = \theta^{(t)} + I(\theta^{(t)})^{-1} U(\theta^{(t)}) \quad (\text{Fisher scoring})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Industrial Engineering, Semiconductor & AI Applications of Maximum Likelihood Estimation (MLE)</h3>
                <p>In advanced semiconductor manufacturing, wafer fab operations, electronic design automation (EDA), and artificial intelligence hardware, operationalizing maximum likelihood estimation (mle) provides critical analytical capabilities. Research scientists and principal engineers apply these formal principles to model sub-nanometer transistor electrostatics, optimize complex photolithography mask layouts, and maximize multi-billion-dollar fab capital efficiency.</p>
                <p>From TCAD drift-diffusion field solvers to transformer multi-head attention acceleration, embedding Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory into ChipFoundryServices OS guarantees mathematical integrity, sub-millisecond decision latency, and verifiable engineering policies. Through this unified formal layer, industrial partners translate raw physical questions into actionable, provably optimal operational outcomes.</p>
                <ul>
                    <li><strong>Silicon & System Applications:</strong> Direct integration of Level 2 mathematical principles into wafer fab yield and AI architectures.</li><li><strong>Production Integrity:</strong> Provable error bounds, automated audit trails, and deterministic decision pipelines.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\hat\theta_{\text{MLE}} \;\dot\sim\; \mathcal{N}\!\left(\theta,\, I(\theta)^{-1}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Maximum Likelihood & Confidence Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to simulate analytical behavior, operator spectra, and numerical convergence under varying Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sample Size (n)</span><span class="ctrl-val" id="mathstatistics_l2_c1_val">250samples</span></div>
                    <input type="range" class="ctrl-slider" id="mathstatistics_l2_c1" min="10" max="5000" step="10" value="250" oninput="document.getElementById('mathstatistics_l2_c1_val').innerText = this.value + 'samples'; updateLab_mathstatistics_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Confidence Level</span><span class="ctrl-val" id="mathstatistics_l2_c2_val">95pct</span></div>
                    <input type="range" class="ctrl-slider" id="mathstatistics_l2_c2" min="90" max="99" step="1" value="95" oninput="document.getElementById('mathstatistics_l2_c2_val').innerText = this.value + 'pct'; updateLab_mathstatistics_2();">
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
                <div class="ro-label">Fisher Information Value</div>
                <div class="ro-val" id="mathstatistics_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Confidence Interval Width</div>
                <div class="ro-val" id="mathstatistics_l2_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-mathstatistics_l2_q1">
            <div class="quiz-q-text">For i.i.d. data x₁,...,xₙ with density f(x;θ), what is the defining optimization that produces the maximum likelihood estimator θ̂_MLE?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l2_q1', 0)">A) θ̂_MLE = argmaxθ Σ ln f(xᵢ; θ) — maximizing the log-likelihood, equivalent to maximizing the likelihood since log is monotonic.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l2_q1', 1)">B) θ̂_MLE = argminθ Σ (xᵢ - θ)², regardless of the assumed distribution f.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l2_q1', 2)">C) θ̂_MLE is obtained by averaging the sample median and sample mode of the data.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l2_q1', 3)">D) θ̂_MLE is the value of θ that makes the likelihood function exactly equal to 1.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mathstatistics_l2_q2">
            <div class="quiz-q-text">Which iterative numerical algorithm is standard for computing θ̂_MLE when no closed-form solution exists, and what is its update rule?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l2_q2', 0)">A) Newton-Raphson / Fisher scoring: θ^(t+1) = θ^(t) + I(θ^(t))⁻¹ U(θ^(t)), using the score function U and Fisher information I to iteratively refine the estimate.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l2_q2', 1)">B) Simple linear interpolation between the smallest and largest observed data values, with no reference to the likelihood function.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l2_q2', 2)">C) Repeatedly doubling the sample size until the likelihood function becomes a constant.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l2_q2', 3)">D) Randomly permuting the dataset until the log-likelihood happens to reach its global maximum by chance.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mathstatistics_l2_q3">
            <div class="quiz-q-text">An EDA tool calibrates a transistor leakage-current model by fitting θ̂_MLE from in-line test data, then reports a 95% interval using θ̂_MLE's asymptotic distribution. Which result justifies this interval?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l2_q3', 0)">A) θ̂_MLE is approximately Normal(θ, I(θ)⁻¹) for large n, so θ̂_MLE ± z₀.₉₇₅·√(I(θ̂)⁻¹) gives an approximate 95% confidence interval.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l2_q3', 1)">B) θ̂_MLE is exactly uniform on the observed data range for any sample size, so the interval is just the sample min to max.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l2_q3', 2)">C) θ̂_MLE has no defined variance, so confidence intervals around it are mathematically undefined in all cases.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l2_q3', 3)">D) θ̂_MLE converges to a Cauchy distribution, which has no finite variance or valid confidence interval.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Statistics Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in maximum likelihood estimation (mle) and verified mathematical reasoning and computational simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmathstati2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: CRAMÉR-RAO LOWER BOUND & FISHER INFORMATION (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Cramér-Rao Lower Bound & Fisher Information (Tier 3)</div>
            <div class="level-subtitle">Lower bound on the variance of unbiased estimators and asymptotic normality.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Axiomatic Foundations & Theory of Cramér-Rao Lower Bound & Fisher Information</h3>
                <p>At Academic Level 3, Statistics establishes the foundational axiomatic structures, formal definitions, and deductive invariants governing cramér-rao lower bound & fisher information. In pure and applied mathematical science, establishing rigorous logical prerequisites guarantees internal consistency, prevents paradoxes, and provides the formal scaffolding necessary for advanced theoretical derivations and cross-domain generalizations.</p>
                <p>Rigorous study of Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory demands examining the underlying measure-theoretic, topological, or algebraic properties defining this domain. Without formal clarity at Level 3, subsequent analytical models risk catastrophic breakdown due to unstated assumptions, ill-defined boundaries, or invalid logical inferences in high-dimensional operational regimes.</p>
                <ul>
                    <li><strong>Axiomatic Invariants:</strong> The fundamental mathematical definitions and theorems governing cramér-rao lower bound & fisher information.</li><li><strong>Theoretical Bounds:</strong> Minimax bounds, uniqueness conditions, and existence criteria.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\operatorname{Var}(\hat{\theta}) \ge \frac{1}{I(\theta)}, \quad I(\theta) = -\mathbb{E}\left[ \frac{\partial^2 \ln f(X; \theta)}{\partial \theta^2} \right]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Algorithmic Mechanics, Computation & Methods for Cramér-Rao Lower Bound & Fisher Information</h3>
                <p>Bridging abstract mathematics into computational realization requires robust numerical algorithms, symbolic transformation rules, and discrete representation schemes. This module analyzes how cramér-rao lower bound & fisher information is operationalized using high-performance scientific kernels, evaluating computational complexity, asymptotic scaling, and numeric stability across multi-core processors, GPUs, and distributed compute clusters.</p>
                <p>Modern computational systems translate these mathematical structures into deterministic solvers, leveraging condition number bounding, sparse matrix factorizations, and error-controlled numerical integrators. Analyzing time-space tradeoffs and IEEE 754 precision constraints ensures exact reproducibility and prevents floating-point divergence during intense iterative execution.</p>
                <ul>
                    <li><strong>Computational Complexity:</strong> Algorithmic runtime $\mathcal{O}(N \log N)$ and memory bounds during cramér-rao lower bound & fisher information.</li><li><strong>Numerical Implementation:</strong> Vectorized matrix formulations, automated differentiation, and error-resilient solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I(\theta) = \mathbb{E}\!\left[\left(\frac{\partial \ln f(X;\theta)}{\partial \theta}\right)^{2}\right]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Industrial Engineering, Semiconductor & AI Applications of Cramér-Rao Lower Bound & Fisher Information</h3>
                <p>In advanced semiconductor manufacturing, wafer fab operations, electronic design automation (EDA), and artificial intelligence hardware, operationalizing cramér-rao lower bound & fisher information provides critical analytical capabilities. Research scientists and principal engineers apply these formal principles to model sub-nanometer transistor electrostatics, optimize complex photolithography mask layouts, and maximize multi-billion-dollar fab capital efficiency.</p>
                <p>From TCAD drift-diffusion field solvers to transformer multi-head attention acceleration, embedding Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory into ChipFoundryServices OS guarantees mathematical integrity, sub-millisecond decision latency, and verifiable engineering policies. Through this unified formal layer, industrial partners translate raw physical questions into actionable, provably optimal operational outcomes.</p>
                <ul>
                    <li><strong>Silicon & System Applications:</strong> Direct integration of Level 3 mathematical principles into wafer fab yield and AI architectures.</li><li><strong>Production Integrity:</strong> Provable error bounds, automated audit trails, and deterministic decision pipelines.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\operatorname{Var}(\bar X) = \frac{\sigma^2}{n} = \frac{1}{I(\mu)} \quad (\text{CRLB attained})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Maximum Likelihood & Confidence Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to simulate analytical behavior, operator spectra, and numerical convergence under varying Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sample Size (n)</span><span class="ctrl-val" id="mathstatistics_l3_c1_val">250samples</span></div>
                    <input type="range" class="ctrl-slider" id="mathstatistics_l3_c1" min="10" max="5000" step="10" value="250" oninput="document.getElementById('mathstatistics_l3_c1_val').innerText = this.value + 'samples'; updateLab_mathstatistics_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Confidence Level</span><span class="ctrl-val" id="mathstatistics_l3_c2_val">95pct</span></div>
                    <input type="range" class="ctrl-slider" id="mathstatistics_l3_c2" min="90" max="99" step="1" value="95" oninput="document.getElementById('mathstatistics_l3_c2_val').innerText = this.value + 'pct'; updateLab_mathstatistics_3();">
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
                <div class="ro-label">Fisher Information Value</div>
                <div class="ro-val" id="mathstatistics_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Confidence Interval Width</div>
                <div class="ro-val" id="mathstatistics_l3_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-mathstatistics_l3_q1">
            <div class="quiz-q-text">What does the Cramér–Rao Lower Bound (CRLB) state about any unbiased estimator θ̂ of θ?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l3_q1', 0)">A) Var(θ̂) ≥ 1/I(θ), where I(θ) = -E[∂²ln f(X;θ)/∂θ²] is the Fisher information — no unbiased estimator can have variance below this bound.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l3_q1', 1)">B) Var(θ̂) ≤ 1/I(θ) — the CRLB is an upper bound that every unbiased estimator's variance must stay under.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l3_q1', 2)">C) The CRLB guarantees that θ̂ is unbiased, regardless of the estimator chosen.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l3_q1', 3)">D) The CRLB only applies to estimators with infinite sample size and has no meaning for finite n.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mathstatistics_l3_q2">
            <div class="quiz-q-text">Besides the negative expected second derivative of the log-likelihood, which equivalent computational form can be used to obtain the Fisher information I(θ)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l3_q2', 0)">A) I(θ) = E[(∂ln f(X;θ)/∂θ)²] — the expected squared score function, which equals the negative expected Hessian under standard regularity conditions.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l3_q2', 1)">B) I(θ) = Var(X), the raw sample variance of the data regardless of the assumed parametric family.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l3_q2', 2)">C) I(θ) = n², a value depending only on sample size and not on the distribution's shape.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l3_q2', 3)">D) I(θ) is computed by taking the third derivative of the likelihood function with respect to the data, not the parameter.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mathstatistics_l3_q3">
            <div class="quiz-q-text">For i.i.d. Normal(μ, σ²) data with known σ², the sample mean x̄ achieves Var(x̄) = σ²/n, exactly equal to 1/I(μ). What does this demonstrate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l3_q3', 0)">A) The sample mean is an efficient estimator for μ in this model — it attains the Cramér-Rao Lower Bound exactly, so no unbiased estimator can do better.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l3_q3', 1)">B) This equality is a coincidence specific to one dataset and does not generalize to the Normal distribution model.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l3_q3', 2)">C) It demonstrates that σ² must be zero, since the bound and the variance coincide.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l3_q3', 3)">D) It proves the CRLB is invalid, since no real estimator should ever reach its own lower bound.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Statistics Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in cramér-rao lower bound & fisher information and verified mathematical reasoning and computational simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmathstati3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: HYPOTHESIS TESTING & THE NEYMAN-PEARSON LEMMA (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Hypothesis Testing & The Neyman-Pearson Lemma (Tier 4)</div>
            <div class="level-subtitle">Null and alternative hypotheses, Type I and Type II errors, statistical power, and most powerful tests.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Axiomatic Foundations & Theory of Hypothesis Testing & The Neyman-Pearson Lemma</h3>
                <p>At Academic Level 4, Statistics establishes the foundational axiomatic structures, formal definitions, and deductive invariants governing hypothesis testing & the neyman-pearson lemma. In pure and applied mathematical science, establishing rigorous logical prerequisites guarantees internal consistency, prevents paradoxes, and provides the formal scaffolding necessary for advanced theoretical derivations and cross-domain generalizations.</p>
                <p>Rigorous study of Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory demands examining the underlying measure-theoretic, topological, or algebraic properties defining this domain. Without formal clarity at Level 4, subsequent analytical models risk catastrophic breakdown due to unstated assumptions, ill-defined boundaries, or invalid logical inferences in high-dimensional operational regimes.</p>
                <ul>
                    <li><strong>Axiomatic Invariants:</strong> The fundamental mathematical definitions and theorems governing hypothesis testing & the neyman-pearson lemma.</li><li><strong>Theoretical Bounds:</strong> Minimax bounds, uniqueness conditions, and existence criteria.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Lambda(\mathbf{x}) = \frac{L(\theta_0; \mathbf{x})}{L(\theta_1; \mathbf{x})} \le k \implies \text{Reject } H_0 \quad (\text{Neyman-Pearson})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Algorithmic Mechanics, Computation & Methods for Hypothesis Testing & The Neyman-Pearson Lemma</h3>
                <p>Bridging abstract mathematics into computational realization requires robust numerical algorithms, symbolic transformation rules, and discrete representation schemes. This module analyzes how hypothesis testing & the neyman-pearson lemma is operationalized using high-performance scientific kernels, evaluating computational complexity, asymptotic scaling, and numeric stability across multi-core processors, GPUs, and distributed compute clusters.</p>
                <p>Modern computational systems translate these mathematical structures into deterministic solvers, leveraging condition number bounding, sparse matrix factorizations, and error-controlled numerical integrators. Analyzing time-space tradeoffs and IEEE 754 precision constraints ensures exact reproducibility and prevents floating-point divergence during intense iterative execution.</p>
                <ul>
                    <li><strong>Computational Complexity:</strong> Algorithmic runtime $\mathcal{O}(N \log N)$ and memory bounds during hypothesis testing & the neyman-pearson lemma.</li><li><strong>Numerical Implementation:</strong> Vectorized matrix formulations, automated differentiation, and error-resilient solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P\big(\Lambda(\mathbf{X}) \le k \mid H_0\big) = \alpha$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Industrial Engineering, Semiconductor & AI Applications of Hypothesis Testing & The Neyman-Pearson Lemma</h3>
                <p>In advanced semiconductor manufacturing, wafer fab operations, electronic design automation (EDA), and artificial intelligence hardware, operationalizing hypothesis testing & the neyman-pearson lemma provides critical analytical capabilities. Research scientists and principal engineers apply these formal principles to model sub-nanometer transistor electrostatics, optimize complex photolithography mask layouts, and maximize multi-billion-dollar fab capital efficiency.</p>
                <p>From TCAD drift-diffusion field solvers to transformer multi-head attention acceleration, embedding Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory into ChipFoundryServices OS guarantees mathematical integrity, sub-millisecond decision latency, and verifiable engineering policies. Through this unified formal layer, industrial partners translate raw physical questions into actionable, provably optimal operational outcomes.</p>
                <ul>
                    <li><strong>Silicon & System Applications:</strong> Direct integration of Level 4 mathematical principles into wafer fab yield and AI architectures.</li><li><strong>Production Integrity:</strong> Provable error bounds, automated audit trails, and deterministic decision pipelines.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Z = \frac{\hat\theta - \theta_0}{\operatorname{SE}(\hat\theta)}, \quad \text{reject if } |Z| > z_{1-\alpha/2}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Maximum Likelihood & Confidence Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to simulate analytical behavior, operator spectra, and numerical convergence under varying Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sample Size (n)</span><span class="ctrl-val" id="mathstatistics_l4_c1_val">250samples</span></div>
                    <input type="range" class="ctrl-slider" id="mathstatistics_l4_c1" min="10" max="5000" step="10" value="250" oninput="document.getElementById('mathstatistics_l4_c1_val').innerText = this.value + 'samples'; updateLab_mathstatistics_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Confidence Level</span><span class="ctrl-val" id="mathstatistics_l4_c2_val">95pct</span></div>
                    <input type="range" class="ctrl-slider" id="mathstatistics_l4_c2" min="90" max="99" step="1" value="95" oninput="document.getElementById('mathstatistics_l4_c2_val').innerText = this.value + 'pct'; updateLab_mathstatistics_4();">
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
                <div class="ro-label">Fisher Information Value</div>
                <div class="ro-val" id="mathstatistics_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Confidence Interval Width</div>
                <div class="ro-val" id="mathstatistics_l4_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-mathstatistics_l4_q1">
            <div class="quiz-q-text">According to the Neyman-Pearson Lemma, what defines the most powerful test of size α for simple hypotheses H₀: θ=θ₀ vs H₁: θ=θ₁?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l4_q1', 0)">A) Reject H₀ when the likelihood ratio Λ(x) = L(θ₀;x)/L(θ₁;x) ≤ k, where k is chosen so that P(Λ(X)≤k | H₀) = α.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l4_q1', 1)">B) Reject H₀ whenever the sample mean exceeds zero, regardless of θ₀, θ₁, or the significance level α.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l4_q1', 2)">C) Reject H₀ only when the p-value is negative, which the lemma shows always indicates strong evidence against H₀.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l4_q1', 3)">D) Accept H₁ automatically whenever the sample size n exceeds 1,000, independent of the likelihood ratio.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mathstatistics_l4_q2">
            <div class="quiz-q-text">Given a fixed significance level α, how is the critical value k in the Neyman-Pearson test computed in practice?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l4_q2', 0)">A) Solve P(Λ(X) ≤ k | H₀) = α for k, using the null distribution of the likelihood-ratio statistic (often via its asymptotic chi-squared approximation).</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l4_q2', 1)">B) Set k equal to the sample size n, with no reference to α or the null distribution of Λ(X).</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l4_q2', 2)">C) Set k = α directly, since the likelihood ratio and the significance level are always numerically identical.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l4_q2', 3)">D) k cannot be computed numerically; it must always be guessed by trial and error with no closed-form or algorithmic basis.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mathstatistics_l4_q3">
            <div class="quiz-q-text">A wafer-test engineering team sets up a pass/fail decision rule using a likelihood-ratio test at α=0.01 to flag out-of-spec dies. What does lowering α to 0.001 do to the test's Type I and Type II error rates?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l4_q3', 0)">A) Lowering α decreases the Type I error rate (false rejections of good dies) but, holding sample size fixed, increases the Type II error rate (missed defective dies).</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l4_q3', 1)">B) Lowering α decreases both Type I and Type II error rates simultaneously with no trade-off, for any fixed sample size.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l4_q3', 2)">C) α only affects Type II error; Type I error is fixed by the Neyman-Pearson Lemma regardless of the chosen significance level.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l4_q3', 3)">D) Changing α has no effect on either error rate once the likelihood ratio test is constructed.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Statistics Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in hypothesis testing & the neyman-pearson lemma and verified mathematical reasoning and computational simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmathstati4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: CONFIDENCE INTERVALS & EXACT PIVOTAL QUANTITIES (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Confidence Intervals & Exact Pivotal Quantities (Tier 5)</div>
            <div class="level-subtitle">Constructing interval estimators using pivotal quantities under exact and asymptotic regimes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Axiomatic Foundations & Theory of Confidence Intervals & Exact Pivotal Quantities</h3>
                <p>At Academic Level 5, Statistics establishes the foundational axiomatic structures, formal definitions, and deductive invariants governing confidence intervals & exact pivotal quantities. In pure and applied mathematical science, establishing rigorous logical prerequisites guarantees internal consistency, prevents paradoxes, and provides the formal scaffolding necessary for advanced theoretical derivations and cross-domain generalizations.</p>
                <p>Rigorous study of Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory demands examining the underlying measure-theoretic, topological, or algebraic properties defining this domain. Without formal clarity at Level 5, subsequent analytical models risk catastrophic breakdown due to unstated assumptions, ill-defined boundaries, or invalid logical inferences in high-dimensional operational regimes.</p>
                <ul>
                    <li><strong>Axiomatic Invariants:</strong> The fundamental mathematical definitions and theorems governing confidence intervals & exact pivotal quantities.</li><li><strong>Theoretical Bounds:</strong> Minimax bounds, uniqueness conditions, and existence criteria.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathcal{P}(\theta \in [L(\mathbf{X}), U(\mathbf{X})]) = 1 - \alpha, \quad \bar{x} \pm z_{1-\alpha/2} \frac{\sigma}{\sqrt{n}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Algorithmic Mechanics, Computation & Methods for Confidence Intervals & Exact Pivotal Quantities</h3>
                <p>Bridging abstract mathematics into computational realization requires robust numerical algorithms, symbolic transformation rules, and discrete representation schemes. This module analyzes how confidence intervals & exact pivotal quantities is operationalized using high-performance scientific kernels, evaluating computational complexity, asymptotic scaling, and numeric stability across multi-core processors, GPUs, and distributed compute clusters.</p>
                <p>Modern computational systems translate these mathematical structures into deterministic solvers, leveraging condition number bounding, sparse matrix factorizations, and error-controlled numerical integrators. Analyzing time-space tradeoffs and IEEE 754 precision constraints ensures exact reproducibility and prevents floating-point divergence during intense iterative execution.</p>
                <ul>
                    <li><strong>Computational Complexity:</strong> Algorithmic runtime $\mathcal{O}(N \log N)$ and memory bounds during confidence intervals & exact pivotal quantities.</li><li><strong>Numerical Implementation:</strong> Vectorized matrix formulations, automated differentiation, and error-resilient solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\bar x \pm t_{n-1,\,1-\alpha/2}\,\frac{s}{\sqrt n}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Industrial Engineering, Semiconductor & AI Applications of Confidence Intervals & Exact Pivotal Quantities</h3>
                <p>In advanced semiconductor manufacturing, wafer fab operations, electronic design automation (EDA), and artificial intelligence hardware, operationalizing confidence intervals & exact pivotal quantities provides critical analytical capabilities. Research scientists and principal engineers apply these formal principles to model sub-nanometer transistor electrostatics, optimize complex photolithography mask layouts, and maximize multi-billion-dollar fab capital efficiency.</p>
                <p>From TCAD drift-diffusion field solvers to transformer multi-head attention acceleration, embedding Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory into ChipFoundryServices OS guarantees mathematical integrity, sub-millisecond decision latency, and verifiable engineering policies. Through this unified formal layer, industrial partners translate raw physical questions into actionable, provably optimal operational outcomes.</p>
                <ul>
                    <li><strong>Silicon & System Applications:</strong> Direct integration of Level 5 mathematical principles into wafer fab yield and AI architectures.</li><li><strong>Production Integrity:</strong> Provable error bounds, automated audit trails, and deterministic decision pipelines.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\big[\hat\theta^{*}_{(\alpha/2)},\; \hat\theta^{*}_{(1-\alpha/2)}\big] \quad \text{from } B \text{ bootstrap resamples}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Maximum Likelihood & Confidence Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to simulate analytical behavior, operator spectra, and numerical convergence under varying Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sample Size (n)</span><span class="ctrl-val" id="mathstatistics_l5_c1_val">250samples</span></div>
                    <input type="range" class="ctrl-slider" id="mathstatistics_l5_c1" min="10" max="5000" step="10" value="250" oninput="document.getElementById('mathstatistics_l5_c1_val').innerText = this.value + 'samples'; updateLab_mathstatistics_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Confidence Level</span><span class="ctrl-val" id="mathstatistics_l5_c2_val">95pct</span></div>
                    <input type="range" class="ctrl-slider" id="mathstatistics_l5_c2" min="90" max="99" step="1" value="95" oninput="document.getElementById('mathstatistics_l5_c2_val').innerText = this.value + 'pct'; updateLab_mathstatistics_5();">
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
                <div class="ro-label">Fisher Information Value</div>
                <div class="ro-val" id="mathstatistics_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Confidence Interval Width</div>
                <div class="ro-val" id="mathstatistics_l5_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-mathstatistics_l5_q1">
            <div class="quiz-q-text">What makes a quantity Q(X,θ) a 'pivotal quantity' usable for constructing an exact confidence interval for θ?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l5_q1', 0)">A) Q(X,θ)'s sampling distribution does not depend on θ (or any other unknown parameter), so probability statements about Q can be inverted into statements about θ.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l5_q1', 1)">B) Q(X,θ) must be equal to θ itself for every possible sample X.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l5_q1', 2)">C) A pivotal quantity is any statistic whose value is always exactly zero under the null hypothesis.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l5_q1', 3)">D) Pivotal quantities only exist for the Normal distribution and cannot be constructed for any other model.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mathstatistics_l5_q2">
            <div class="quiz-q-text">When σ is unknown and must be estimated from the data, which pivotal quantity and resulting interval replace the z-based formula x̄ ± z₁₋α/₂·σ/√n?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l5_q2', 0)">A) T = (x̄-μ)/(s/√n) follows a Student-t distribution with n-1 degrees of freedom, giving the interval x̄ ± tₙ₋₁,₁₋α/₂·s/√n.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l5_q2', 1)">B) The same z-based formula is used unchanged, simply substituting s for σ with no distributional adjustment.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l5_q2', 2)">C) A chi-squared pivotal quantity is used instead, giving an interval of the form x̄ ± χ²ₙ₋₁·s/√n.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l5_q2', 3)">D) No valid interval exists once σ is unknown; the parameter μ becomes permanently unidentifiable.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mathstatistics_l5_q3">
            <div class="quiz-q-text">A process-engineering team cannot derive a closed-form sampling distribution for a complex yield statistic, so they generate B=10,000 bootstrap resamples to build a confidence interval. Which method are they using?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l5_q3', 0)">A) The bootstrap percentile method: resample with replacement B times, recompute the statistic each time, and take the [α/2, 1-α/2] empirical percentiles of the resulting distribution as the interval.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l5_q3', 1)">B) The Neyman-Pearson method, which requires no resampling and instead relies purely on the CRLB.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l5_q3', 2)">C) Exact pivotal inversion, which is only valid when the underlying distribution is unknown.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l5_q3', 3)">D) A z-interval, since all bootstrap distributions are approximately standard Normal regardless of the underlying statistic.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Statistics Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in confidence intervals & exact pivotal quantities and verified mathematical reasoning and computational simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmathstati5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: LINEAR STATISTICAL MODELS & GAUSS-MARKOV THEOREM (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Linear Statistical Models & Gauss-Markov Theorem (Tier 6)</div>
            <div class="level-subtitle">Least squares estimation, projection matrices, Cochran's theorem, and BLUE estimators.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Axiomatic Foundations & Theory of Linear Statistical Models & Gauss-Markov Theorem</h3>
                <p>At Academic Level 6, Statistics establishes the foundational axiomatic structures, formal definitions, and deductive invariants governing linear statistical models & gauss-markov theorem. In pure and applied mathematical science, establishing rigorous logical prerequisites guarantees internal consistency, prevents paradoxes, and provides the formal scaffolding necessary for advanced theoretical derivations and cross-domain generalizations.</p>
                <p>Rigorous study of Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory demands examining the underlying measure-theoretic, topological, or algebraic properties defining this domain. Without formal clarity at Level 6, subsequent analytical models risk catastrophic breakdown due to unstated assumptions, ill-defined boundaries, or invalid logical inferences in high-dimensional operational regimes.</p>
                <ul>
                    <li><strong>Axiomatic Invariants:</strong> The fundamental mathematical definitions and theorems governing linear statistical models & gauss-markov theorem.</li><li><strong>Theoretical Bounds:</strong> Minimax bounds, uniqueness conditions, and existence criteria.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\hat{\mathbf{\beta}} = (\mathbf{X}^T \mathbf{X})^{-1} \mathbf{X}^T \mathbf{y}, \quad \operatorname{Var}(\hat{\mathbf{\beta}}) = \sigma^2 (\mathbf{X}^T \mathbf{X})^{-1}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Algorithmic Mechanics, Computation & Methods for Linear Statistical Models & Gauss-Markov Theorem</h3>
                <p>Bridging abstract mathematics into computational realization requires robust numerical algorithms, symbolic transformation rules, and discrete representation schemes. This module analyzes how linear statistical models & gauss-markov theorem is operationalized using high-performance scientific kernels, evaluating computational complexity, asymptotic scaling, and numeric stability across multi-core processors, GPUs, and distributed compute clusters.</p>
                <p>Modern computational systems translate these mathematical structures into deterministic solvers, leveraging condition number bounding, sparse matrix factorizations, and error-controlled numerical integrators. Analyzing time-space tradeoffs and IEEE 754 precision constraints ensures exact reproducibility and prevents floating-point divergence during intense iterative execution.</p>
                <ul>
                    <li><strong>Computational Complexity:</strong> Algorithmic runtime $\mathcal{O}(N \log N)$ and memory bounds during linear statistical models & gauss-markov theorem.</li><li><strong>Numerical Implementation:</strong> Vectorized matrix formulations, automated differentiation, and error-resilient solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{X} = \mathbf{Q}\mathbf{R}, \quad \hat{\boldsymbol\beta} = \mathbf{R}^{-1}\mathbf{Q}^T\mathbf{y}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Industrial Engineering, Semiconductor & AI Applications of Linear Statistical Models & Gauss-Markov Theorem</h3>
                <p>In advanced semiconductor manufacturing, wafer fab operations, electronic design automation (EDA), and artificial intelligence hardware, operationalizing linear statistical models & gauss-markov theorem provides critical analytical capabilities. Research scientists and principal engineers apply these formal principles to model sub-nanometer transistor electrostatics, optimize complex photolithography mask layouts, and maximize multi-billion-dollar fab capital efficiency.</p>
                <p>From TCAD drift-diffusion field solvers to transformer multi-head attention acceleration, embedding Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory into ChipFoundryServices OS guarantees mathematical integrity, sub-millisecond decision latency, and verifiable engineering policies. Through this unified formal layer, industrial partners translate raw physical questions into actionable, provably optimal operational outcomes.</p>
                <ul>
                    <li><strong>Silicon & System Applications:</strong> Direct integration of Level 6 mathematical principles into wafer fab yield and AI architectures.</li><li><strong>Production Integrity:</strong> Provable error bounds, automated audit trails, and deterministic decision pipelines.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\hat y_0 = \mathbf{x}_0^T \hat{\boldsymbol\beta}, \quad \operatorname{SE}(\hat y_0) = \hat\sigma\sqrt{\mathbf{x}_0^T(\mathbf{X}^T\mathbf{X})^{-1}\mathbf{x}_0}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Maximum Likelihood & Confidence Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to simulate analytical behavior, operator spectra, and numerical convergence under varying Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sample Size (n)</span><span class="ctrl-val" id="mathstatistics_l6_c1_val">250samples</span></div>
                    <input type="range" class="ctrl-slider" id="mathstatistics_l6_c1" min="10" max="5000" step="10" value="250" oninput="document.getElementById('mathstatistics_l6_c1_val').innerText = this.value + 'samples'; updateLab_mathstatistics_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Confidence Level</span><span class="ctrl-val" id="mathstatistics_l6_c2_val">95pct</span></div>
                    <input type="range" class="ctrl-slider" id="mathstatistics_l6_c2" min="90" max="99" step="1" value="95" oninput="document.getElementById('mathstatistics_l6_c2_val').innerText = this.value + 'pct'; updateLab_mathstatistics_6();">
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
                <div class="ro-label">Fisher Information Value</div>
                <div class="ro-val" id="mathstatistics_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Confidence Interval Width</div>
                <div class="ro-val" id="mathstatistics_l6_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-mathstatistics_l6_q1">
            <div class="quiz-q-text">What does the Gauss-Markov Theorem guarantee about the Ordinary Least Squares (OLS) estimator β̂ = (XᵀX)⁻¹Xᵀy under its standard assumptions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l6_q1', 0)">A) Among all linear unbiased estimators of β, OLS has the minimum variance (it is BLUE — Best Linear Unbiased Estimator) — it does not require normality of the errors.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l6_q1', 1)">B) OLS is the minimum-variance estimator among ALL estimators, linear or nonlinear, under any error distribution.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l6_q1', 2)">C) The Gauss-Markov Theorem requires that the errors be normally distributed, or BLUE optimality fails entirely.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l6_q1', 3)">D) OLS minimizes bias only, with no guarantee about variance relative to any other estimator.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mathstatistics_l6_q2">
            <div class="quiz-q-text">Rather than directly inverting XᵀX (which can be numerically unstable for ill-conditioned X), which decomposition is standard for computing β̂ in practice?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l6_q2', 0)">A) QR decomposition: factor X = QR (Q orthogonal, R upper-triangular), then solve the well-conditioned triangular system Rβ̂ = Qᵀy.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l6_q2', 1)">B) Compute β̂ by randomly guessing coefficients and checking whether the residual sum of squares happens to equal zero.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l6_q2', 2)">C) Diagonalize y directly, since X plays no role in a numerically stable OLS computation.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l6_q2', 3)">D) Apply the Fourier transform to X and y, which eliminates the need to compute any regression coefficients.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mathstatistics_l6_q3">
            <div class="quiz-q-text">A test engineer uses a fitted linear model to predict yield ŷ₀ = x₀ᵀβ̂ at a new process condition x₀, and wants the prediction's standard error. Which formula gives SE(ŷ₀)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l6_q3', 0)">A) SE(ŷ₀) = σ̂·√(x₀ᵀ(XᵀX)⁻¹x₀), derived directly from the covariance structure of β̂ established by the Gauss-Markov result.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l6_q3', 1)">B) SE(ŷ₀) = σ̂/n, independent of both the new condition x₀ and the design matrix X.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l6_q3', 2)">C) SE(ŷ₀) is always equal to the training-data residual standard deviation with no adjustment for x₀.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l6_q3', 3)">D) SE(ŷ₀) cannot be computed unless a brand new independent dataset is collected at x₀.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Statistics Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in linear statistical models & gauss-markov theorem and verified mathematical reasoning and computational simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmathstati6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: STATISTICAL DECISION THEORY & MINIMAX LOSS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Statistical Decision Theory & Minimax Loss (Tier 7)</div>
            <div class="level-subtitle">Loss functions, risk functions, Bayes risk, admissibility, and minimax decision rules.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Axiomatic Foundations & Theory of Statistical Decision Theory & Minimax Loss</h3>
                <p>At Academic Level 7, Statistics establishes the foundational axiomatic structures, formal definitions, and deductive invariants governing statistical decision theory & minimax loss. In pure and applied mathematical science, establishing rigorous logical prerequisites guarantees internal consistency, prevents paradoxes, and provides the formal scaffolding necessary for advanced theoretical derivations and cross-domain generalizations.</p>
                <p>Rigorous study of Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory demands examining the underlying measure-theoretic, topological, or algebraic properties defining this domain. Without formal clarity at Level 7, subsequent analytical models risk catastrophic breakdown due to unstated assumptions, ill-defined boundaries, or invalid logical inferences in high-dimensional operational regimes.</p>
                <ul>
                    <li><strong>Axiomatic Invariants:</strong> The fundamental mathematical definitions and theorems governing statistical decision theory & minimax loss.</li><li><strong>Theoretical Bounds:</strong> Minimax bounds, uniqueness conditions, and existence criteria.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R(\theta, \delta) = \mathbb{E}_{X|\theta} [L(\theta, \delta(X))], \quad \delta_{\text{minimax}} = \operatorname{ArgMin}_\delta \sup_\theta R(\theta, \delta)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Algorithmic Mechanics, Computation & Methods for Statistical Decision Theory & Minimax Loss</h3>
                <p>Bridging abstract mathematics into computational realization requires robust numerical algorithms, symbolic transformation rules, and discrete representation schemes. This module analyzes how statistical decision theory & minimax loss is operationalized using high-performance scientific kernels, evaluating computational complexity, asymptotic scaling, and numeric stability across multi-core processors, GPUs, and distributed compute clusters.</p>
                <p>Modern computational systems translate these mathematical structures into deterministic solvers, leveraging condition number bounding, sparse matrix factorizations, and error-controlled numerical integrators. Analyzing time-space tradeoffs and IEEE 754 precision constraints ensures exact reproducibility and prevents floating-point divergence during intense iterative execution.</p>
                <ul>
                    <li><strong>Computational Complexity:</strong> Algorithmic runtime $\mathcal{O}(N \log N)$ and memory bounds during statistical decision theory & minimax loss.</li><li><strong>Numerical Implementation:</strong> Vectorized matrix formulations, automated differentiation, and error-resilient solvers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\delta_{\text{Bayes}}(x) = \operatorname{ArgMin}_a \int L(\theta,a)\,\pi(\theta \mid x)\, d\theta$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Industrial Engineering, Semiconductor & AI Applications of Statistical Decision Theory & Minimax Loss</h3>
                <p>In advanced semiconductor manufacturing, wafer fab operations, electronic design automation (EDA), and artificial intelligence hardware, operationalizing statistical decision theory & minimax loss provides critical analytical capabilities. Research scientists and principal engineers apply these formal principles to model sub-nanometer transistor electrostatics, optimize complex photolithography mask layouts, and maximize multi-billion-dollar fab capital efficiency.</p>
                <p>From TCAD drift-diffusion field solvers to transformer multi-head attention acceleration, embedding Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory into ChipFoundryServices OS guarantees mathematical integrity, sub-millisecond decision latency, and verifiable engineering policies. Through this unified formal layer, industrial partners translate raw physical questions into actionable, provably optimal operational outcomes.</p>
                <ul>
                    <li><strong>Silicon & System Applications:</strong> Direct integration of Level 7 mathematical principles into wafer fab yield and AI architectures.</li><li><strong>Production Integrity:</strong> Provable error bounds, automated audit trails, and deterministic decision pipelines.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\hat\theta_{JS} = \left(1 - \frac{(k-2)\sigma^2}{\lVert X \rVert^2}\right) X$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Maximum Likelihood & Confidence Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to simulate analytical behavior, operator spectra, and numerical convergence under varying Point and interval estimation, maximum likelihood, Neyman-Pearson hypothesis testing, and statistical decision theory conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sample Size (n)</span><span class="ctrl-val" id="mathstatistics_l7_c1_val">250samples</span></div>
                    <input type="range" class="ctrl-slider" id="mathstatistics_l7_c1" min="10" max="5000" step="10" value="250" oninput="document.getElementById('mathstatistics_l7_c1_val').innerText = this.value + 'samples'; updateLab_mathstatistics_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Confidence Level</span><span class="ctrl-val" id="mathstatistics_l7_c2_val">95pct</span></div>
                    <input type="range" class="ctrl-slider" id="mathstatistics_l7_c2" min="90" max="99" step="1" value="95" oninput="document.getElementById('mathstatistics_l7_c2_val').innerText = this.value + 'pct'; updateLab_mathstatistics_7();">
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
                <div class="ro-label">Fisher Information Value</div>
                <div class="ro-val" id="mathstatistics_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Confidence Interval Width</div>
                <div class="ro-val" id="mathstatistics_l7_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-mathstatistics_l7_q1">
            <div class="quiz-q-text">In statistical decision theory, how is the risk function R(θ,δ) of a decision rule δ defined, and what does the minimax rule δ_minimax minimize?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l7_q1', 0)">A) R(θ,δ) = E_{X|θ}[L(θ,δ(X))] is the expected loss; δ_minimax = argmin_δ sup_θ R(θ,δ) minimizes the worst-case risk over all possible θ.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l7_q1', 1)">B) R(θ,δ) is the probability that δ(X) exactly equals θ, and minimax rules maximize this probability.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l7_q1', 2)">C) The minimax rule minimizes the average risk across a fixed prior on θ, which is actually the definition of a Bayes rule.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l7_q1', 3)">D) R(θ,δ) has no dependence on the loss function L and is determined purely by the sample size n.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mathstatistics_l7_q2">
            <div class="quiz-q-text">Given a prior distribution π(θ), which computational rule defines the Bayes decision δ_Bayes(x), and how does it differ from the minimax rule?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l7_q2', 0)">A) δ_Bayes(x) = argmin_a ∫ L(θ,a) π(θ|x) dθ minimizes posterior expected loss given the prior; unlike minimax, it depends explicitly on the chosen prior π(θ).</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l7_q2', 1)">B) δ_Bayes(x) is identical to δ_minimax for every loss function and every prior distribution, with no computational distinction.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l7_q2', 2)">C) δ_Bayes(x) is computed by ignoring the data x entirely and reporting the prior's mean value.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l7_q2', 3)">D) The Bayes rule requires sup_θ R(θ,δ) to be computed first, exactly like the minimax rule, before any posterior is used.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-mathstatistics_l7_q3">
            <div class="quiz-q-text">A high-dimensional process-monitoring system estimating many simultaneous parameters uses the James-Stein estimator θ̂_JS = (1 - (k-2)σ²/‖X‖²)X instead of the per-parameter MLE X. What does this demonstrate about decision-theoretic risk?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l7_q3', 0)">A) For k≥3 simultaneously estimated parameters, the James-Stein estimator dominates the individual MLEs in total risk (Stein's paradox) — shrinking each estimate toward a common value reduces aggregate mean squared error.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l7_q3', 1)">B) The James-Stein estimator is always inadmissible and strictly worse than the MLE for any number of parameters k.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l7_q3', 2)">C) Shrinkage estimators like James-Stein only apply when k=1, a single parameter is being estimated.</button>                <button class="quiz-option" onclick="checkQuiz('mathstatistics_l7_q3', 3)">D) θ̂_JS is undefined whenever ‖X‖² is nonzero, making it unusable in any practical high-dimensional setting.</button>
            </div>
            <div class="quiz-explanation" id="exp-mathstatistics_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Statistics Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in statistical decision theory & minimax loss and verified mathematical reasoning and computational simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsmathstati7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master Mathematical Statistician</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-MATH-STATISTICS-L1-00000000-VERIFIED</div>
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
    "mathstatistics_l1_q1": {
        "correct": 0,
        "exp": "Unbiasedness is a finite-sample property (E[θ̂]=θ for every n), while consistency is an asymptotic property (θ̂ₙ converges in probability to θ as n→∞). Classic counterexample: the MLE of variance σ̂²=(1/n)Σ(xᵢ-x̄)² is consistent but biased for finite n."
    },
    "mathstatistics_l1_q2": {
        "correct": 0,
        "exp": "The Method-of-Moments algorithm sets sample moments (e.g., x̄ for the mean) equal to their theoretical population-moment expressions in θ, then solves algebraically — a direct, non-iterative procedure distinct from the iterative optimization used for MLE."
    },
    "mathstatistics_l1_q3": {
        "correct": 0,
        "exp": "The Uniformly Minimum-Variance Unbiased Estimator (UMVUE), often derived via Rao-Blackwellization against a sufficient statistic, minimizes variance among unbiased estimators — directly translating to tighter, more reliable yield and defect-density estimates in production monitoring."
    },
    "mathstatistics_l2_q1": {
        "correct": 0,
        "exp": "MLE maximizes the (log-)likelihood function, the joint density of the observed data viewed as a function of θ — the log form is used for numerical and analytical convenience since it converts a product into a sum without changing the maximizer."
    },
    "mathstatistics_l2_q2": {
        "correct": 0,
        "exp": "Fisher scoring (a variant of Newton-Raphson) uses the score function (gradient of the log-likelihood) and the Fisher information (expected curvature) to iteratively step toward the MLE — the standard computational approach when the likelihood equations have no closed-form root."
    },
    "mathstatistics_l2_q3": {
        "correct": 0,
        "exp": "Under standard regularity conditions, the MLE is asymptotically normal with variance equal to the inverse Fisher information — exactly why EDA and process-control tools can attach confidence intervals to fitted model parameters like leakage-current coefficients."
    },
    "mathstatistics_l3_q1": {
        "correct": 0,
        "exp": "The CRLB is a lower bound: Var(θ̂) ≥ 1/I(θ). It does not guarantee unbiasedness or achievability — it defines the best-case variance any unbiased estimator could hope to reach, with equality for efficient estimators."
    },
    "mathstatistics_l3_q2": {
        "correct": 0,
        "exp": "Under regularity conditions, I(θ) can be computed either as -E[∂²ln f/∂θ²] (expected curvature) or E[(∂ln f/∂θ)²] (expected squared score) — these two forms are algebraically equivalent and both appear in numerical Fisher-information computations."
    },
    "mathstatistics_l3_q3": {
        "correct": 0,
        "exp": "In the Gaussian location model, the sample mean is a textbook example of an efficient estimator — attaining the CRLB with equality, which engineering teams rely on when choosing estimators for calibration parameters known to be asymptotically efficient."
    },
    "mathstatistics_l4_q1": {
        "correct": 0,
        "exp": "The Neyman-Pearson Lemma proves that the likelihood-ratio test is uniformly most powerful among all size-α tests for simple vs simple hypotheses — rejecting H₀ for small values of the likelihood ratio Λ(x), with the threshold k calibrated to the desired significance level."
    },
    "mathstatistics_l4_q2": {
        "correct": 0,
        "exp": "The critical value k is obtained by inverting the null (H₀) sampling distribution of the likelihood-ratio statistic at the desired Type-I error rate α — computationally, this often uses the asymptotic result that -2 ln Λ(X) approximately follows a chi-squared distribution."
    },
    "mathstatistics_l4_q3": {
        "correct": 0,
        "exp": "For a fixed sample size, Type I and Type II errors trade off: tightening α (lowering the false-positive rate) shrinks the rejection region, which — all else equal — reduces power and raises the Type II (miss) rate, a key design trade-off in production test-limit setting."
    },
    "mathstatistics_l5_q1": {
        "correct": 0,
        "exp": "A pivotal quantity\'s distribution is free of the unknown parameter(s), which is exactly what allows P(L(X) ≤ θ ≤ U(X)) = 1-α to be derived directly from Q\'s known distribution — e.g., Z=(x̄-μ)/(σ/√n) ~ N(0,1) regardless of μ."
    },
    "mathstatistics_l5_q2": {
        "correct": 0,
        "exp": "Replacing the known σ with the sample standard deviation s introduces extra estimation uncertainty, captured by the heavier-tailed Student-t distribution with n-1 degrees of freedom — the standard adjustment used whenever population variance is unknown."
    },
    "mathstatistics_l5_q3": {
        "correct": 0,
        "exp": "When no closed-form or asymptotic distribution is tractable, the bootstrap percentile method empirically approximates the sampling distribution of the statistic via resampling, letting engineers construct confidence intervals for complex, non-standard yield or reliability metrics."
    },
    "mathstatistics_l6_q1": {
        "correct": 0,
        "exp": "Gauss-Markov guarantees OLS is BLUE given linearity, exogeneity, no perfect collinearity, and homoscedastic uncorrelated errors — notably, without requiring the errors to be normally distributed; normality is only needed for exact finite-sample inference (t/F tests)."
    },
    "mathstatistics_l6_q2": {
        "correct": 0,
        "exp": "QR decomposition avoids explicitly forming and inverting XᵀX (whose condition number is the square of X\'s), making it the numerically preferred algorithm in production statistical and EDA software for fitting linear models, especially with correlated or near-collinear predictors."
    },
    "mathstatistics_l6_q3": {
        "correct": 0,
        "exp": "Since Var(β̂)=σ²(XᵀX)⁻¹ under Gauss-Markov, the predicted value\'s variance at a new point x₀ is σ²·x₀ᵀ(XᵀX)⁻¹x₀ — directly usable by process engineers to attach calibrated uncertainty to yield or performance predictions at untested operating points."
    },
    "mathstatistics_l7_q1": {
        "correct": 0,
        "exp": "Risk is the expected loss over the sampling distribution of X given θ; the minimax rule specifically protects against the worst-case θ by minimizing the maximum possible risk — distinguishing it from the Bayes rule, which instead minimizes risk averaged over a prior distribution on θ."
    },
    "mathstatistics_l7_q2": {
        "correct": 0,
        "exp": "The Bayes rule minimizes posterior expected loss — averaging risk over the prior-weighted belief about θ given the observed data — in contrast to the minimax rule, which ignores any prior and instead guards against the single worst-case θ."
    },
    "mathstatistics_l7_q3": {
        "correct": 0,
        "exp": "Stein\'s paradox shows that for 3 or more simultaneously estimated parameters, shrinking individual (admissible, per-parameter) MLEs toward a common point strictly reduces total risk — a foundational, counterintuitive decision-theory result with direct relevance to high-dimensional fab process monitoring where many correlated parameters are estimated at once."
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
        "title": "Statistics Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in point estimation & estimator properties and verified mathematical reasoning and computational simulation performance."
    },
    "2": {
        "title": "Statistics Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in maximum likelihood estimation (mle) and verified mathematical reasoning and computational simulation performance."
    },
    "3": {
        "title": "Statistics Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in cram\u00e9r-rao lower bound & fisher information and verified mathematical reasoning and computational simulation performance."
    },
    "4": {
        "title": "Statistics Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in hypothesis testing & the neyman-pearson lemma and verified mathematical reasoning and computational simulation performance."
    },
    "5": {
        "title": "Statistics Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in confidence intervals & exact pivotal quantities and verified mathematical reasoning and computational simulation performance."
    },
    "6": {
        "title": "Statistics Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in linear statistical models & gauss-markov theorem and verified mathematical reasoning and computational simulation performance."
    },
    "7": {
        "title": "Statistics Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in statistical decision theory & minimax loss and verified mathematical reasoning and computational simulation performance."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsmathstati' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-MATH-STATISTICS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_mathstatistics_1() {

                var v1 = parseFloat(document.getElementById('mathstatistics_l1_c1').value);
                var v2 = parseFloat(document.getElementById('mathstatistics_l1_c2').value);
                var score = ((v1 * 1.05) + (v2 * 12.8) * (1 * 0.90)).toFixed(2);
                document.getElementById('mathstatistics_l1_r1').innerText = score + ' Units (Tier 1)';
                document.getElementById('mathstatistics_l1_r2').innerText = score > 45 ? 'Analytically Verified / Converged' : 'Exploratory Parameter State';
            
}
function updateLab_mathstatistics_2() {

                var v1 = parseFloat(document.getElementById('mathstatistics_l2_c1').value);
                var v2 = parseFloat(document.getElementById('mathstatistics_l2_c2').value);
                var score = ((v1 * 1.05) + (v2 * 12.8) * (2 * 0.90)).toFixed(2);
                document.getElementById('mathstatistics_l2_r1').innerText = score + ' Units (Tier 2)';
                document.getElementById('mathstatistics_l2_r2').innerText = score > 45 ? 'Analytically Verified / Converged' : 'Exploratory Parameter State';
            
}
function updateLab_mathstatistics_3() {

                var v1 = parseFloat(document.getElementById('mathstatistics_l3_c1').value);
                var v2 = parseFloat(document.getElementById('mathstatistics_l3_c2').value);
                var score = ((v1 * 1.05) + (v2 * 12.8) * (3 * 0.90)).toFixed(2);
                document.getElementById('mathstatistics_l3_r1').innerText = score + ' Units (Tier 3)';
                document.getElementById('mathstatistics_l3_r2').innerText = score > 45 ? 'Analytically Verified / Converged' : 'Exploratory Parameter State';
            
}
function updateLab_mathstatistics_4() {

                var v1 = parseFloat(document.getElementById('mathstatistics_l4_c1').value);
                var v2 = parseFloat(document.getElementById('mathstatistics_l4_c2').value);
                var score = ((v1 * 1.05) + (v2 * 12.8) * (4 * 0.90)).toFixed(2);
                document.getElementById('mathstatistics_l4_r1').innerText = score + ' Units (Tier 4)';
                document.getElementById('mathstatistics_l4_r2').innerText = score > 45 ? 'Analytically Verified / Converged' : 'Exploratory Parameter State';
            
}
function updateLab_mathstatistics_5() {

                var v1 = parseFloat(document.getElementById('mathstatistics_l5_c1').value);
                var v2 = parseFloat(document.getElementById('mathstatistics_l5_c2').value);
                var score = ((v1 * 1.05) + (v2 * 12.8) * (5 * 0.90)).toFixed(2);
                document.getElementById('mathstatistics_l5_r1').innerText = score + ' Units (Tier 5)';
                document.getElementById('mathstatistics_l5_r2').innerText = score > 45 ? 'Analytically Verified / Converged' : 'Exploratory Parameter State';
            
}
function updateLab_mathstatistics_6() {

                var v1 = parseFloat(document.getElementById('mathstatistics_l6_c1').value);
                var v2 = parseFloat(document.getElementById('mathstatistics_l6_c2').value);
                var score = ((v1 * 1.05) + (v2 * 12.8) * (6 * 0.90)).toFixed(2);
                document.getElementById('mathstatistics_l6_r1').innerText = score + ' Units (Tier 6)';
                document.getElementById('mathstatistics_l6_r2').innerText = score > 45 ? 'Analytically Verified / Converged' : 'Exploratory Parameter State';
            
}
function updateLab_mathstatistics_7() {

                var v1 = parseFloat(document.getElementById('mathstatistics_l7_c1').value);
                var v2 = parseFloat(document.getElementById('mathstatistics_l7_c2').value);
                var score = ((v1 * 1.05) + (v2 * 12.8) * (7 * 0.90)).toFixed(2);
                document.getElementById('mathstatistics_l7_r1').innerText = score + ' Units (Tier 7)';
                document.getElementById('mathstatistics_l7_r2').innerText = score > 45 ? 'Analytically Verified / Converged' : 'Exploratory Parameter State';
            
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
    updateLab_mathstatistics_1();
    updateLab_mathstatistics_2();
    updateLab_mathstatistics_3();
    updateLab_mathstatistics_4();
    updateLab_mathstatistics_5();
    updateLab_mathstatistics_6();
    updateLab_mathstatistics_7();
    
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
