<?php
// CFS Calculus in Probability and Statistics
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Calculus in Probability and Statistics | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Calculus in Probability and Statistics: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Calculus supports probability density functions, cumulative distributions, expected values, maximum-likelihood estimation, Bayesian inference, regression, optimization, and error propagation.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusprobabilitystatistics.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Calculus in Probability and Statistics | CFS Masterclasses">
    <meta property="og:description" content="Calculus supports probability density functions, cumulative distributions, expected values, maximum-likelihood estimation, Bayesian inference, regression, optimization, and error propagation.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusprobabilitystatistics.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusprobabilitystatistics.php" style="color: #76b900; font-weight: 700;">Calculus in Probability and Statistics <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> PDFs, Expectations, MLE & Fisher Information
    </div>
    <h1>Calculus in Probability and Statistics</h1>
    <p>Calculus supports probability density functions, cumulative distributions, expected values, maximum-likelihood estimation, Bayesian inference, regression, optimization, and error propagation.</p>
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

<!-- LEVEL 1: PROBABILITY DENSITY FUNCTIONS AND CUMULATIVE DISTRIBUTIONS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Probability Density Functions and Cumulative Distributions (Tier 1)</div>
            <div class="level-subtitle">The derivative of cumulative probability F(x) recovering the continuous density function f(x).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Probability Density Functions and Cumulative Distributions</h3>
                <p>A probability density function describes the relative likelihood of a continuous random variable taking a value near any given point, while the cumulative distribution function accumulates this density to give the probability the variable falls below any given threshold.</p>
                <p>These two functions are linked directly through calculus, since the cumulative distribution function is the integral of the density function, and conversely the density function is recovered by differentiating the cumulative distribution with respect to its argument.</p>
                <ul>
                    <li>Relative-Likelihood Density Description: Describing the relative likelihood of a continuous variable taking a value near a point.</li><li>Cumulative Threshold Probability: Accumulating density to give the probability a variable falls below a given threshold.</li><li>Integral Linkage: Linking the two functions directly, with the CDF as the integral of the density function.</li><li>Derivative Recovery: Recovering the density function by differentiating the cumulative distribution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$F(x) = \int_{-\infty}^{x} f(t)\,dt, \quad f(x) = \frac{dF}{dx} \text{ (PDF-CDF relationship via calculus)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Probability Density Functions and Cumulative Distributions</h3>
                <p>Quantitatively computing the probability a continuous random variable falls within a specific interval means integrating the density function across that interval's bounds, or equivalently subtracting the cumulative distribution's values evaluated at those two bounds.</p>
                <p>Verifying a proposed density function is valid means confirming it integrates to exactly one across its entire domain and remains non-negative everywhere, since any function violating either requirement cannot represent a genuine probability density.</p>
                <ul>
                    <li>Interval-Probability Integration: Computing interval probability by integrating the density function across that interval.</li><li>CDF-Subtraction Equivalence: Equivalently subtracting CDF values evaluated at the interval's two bounds.</li><li>Total-Integral-Equals-One Check: Confirming a valid density integrates to exactly one across its entire domain.</li><li>Non-Negativity Requirement: Requiring the density function to remain non-negative everywhere for validity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(a \leq X \leq b) = \int_a^b f(x)\,dx = F(b) - F(a) \text{ (interval probability via PDF or CDF)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Probability Density Functions and Cumulative Distributions</h3>
                <p>Semiconductor process parameter variation, such as critical dimension or film thickness across a production lot, is modeled using probability density functions fit to measured data, letting engineers quantify exactly how likely a given parameter is to fall within an acceptable specification window.</p>
                <p>TCAD and metrology statistical analysis tools compute cumulative distribution values directly from measured process data to report what fraction of a production lot falls outside specification limits, a number that translates directly into predicted yield loss.</p>
                <ul>
                    <li>Process Parameter Density Modeling: Modeling process parameter variation using density functions fit to measured data.</li><li>Specification-Window Likelihood: Quantifying how likely a parameter is to fall within an acceptable specification window.</li><li>CDF-Based Fraction Reporting: Computing CDF values to report what fraction of a lot falls outside specification limits.</li><li>Direct Yield-Loss Translation: Translating this out-of-spec fraction directly into predicted yield loss.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(\text{CD outside spec}) = 1 - \int_{\text{LSL}}^{\text{USL}} f_{\text{CD}}(x)\,dx \text{ (process spec-violation probability)}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Continuous Distribution & MLE Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous distributions, probability densities, expectations, moments, MLE, and Bayesian integrals conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distribution Mean mu</span><span class="ctrl-val" id="calculusprobabilitystatistics_l1_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusprobabilitystatistics_l1_c1" min="-5.0" max="5.0" step="0.2" value="0.0" oninput="document.getElementById('calculusprobabilitystatistics_l1_c1_val').innerText = this.value + ''; updateLab_calculusprobabilitystatistics_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Standard Deviation sigma</span><span class="ctrl-val" id="calculusprobabilitystatistics_l1_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusprobabilitystatistics_l1_c2" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculusprobabilitystatistics_l1_c2_val').innerText = this.value + ''; updateLab_calculusprobabilitystatistics_1();">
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
                <div class="ro-label">Cumulative Probability P(a <= X <= b)</div>
                <div class="ro-val" id="calculusprobabilitystatistics_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Fisher Information Score I(theta)</div>
                <div class="ro-val" id="calculusprobabilitystatistics_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l1_q1">
            <div class="quiz-q-text">In Calculus in Probability and Statistics (Tier 1: Probability Density Functions and Cumulative Distributions), which foundational theorem, limit property, or analytical invariant fundamentally governs the derivative of cumulative probability f(x) recovering the continuous density function f(x)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l1_q1', 0)">A) Assuming Probability Density Functions and Cumulative Distributions (Tier 1) behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l1_q1', 1)">B) Probability Density Functions and Cumulative Distributions (Tier 1) exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l1_q1', 2)">C) Treating Probability Density Functions and Cumulative Distributions (Tier 1) as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Probability Density Functions and Cumulative Distributions (Tier 1) without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l1_q2">
            <div class="quiz-q-text">In mathematical formulations of Probability Density Functions and Cumulative Distributions at Level 1, which governing equation correctly expresses the analytical mechanics of the derivative of cumulative probability f(x) recovering the continuous density function f(x)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l1_q2', 0)">A) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l1_q2', 1)">B) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l1_q2', 2)">C) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l1_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Probability Density Functions and Cumulative Distributions (Level 1) operationalized across continuous distributions, probability densities, expectations, moments, MLE, and Bayesian integrals?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l1_q3', 0)">A) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l1_q3', 1)">B) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l1_q3', 2)">C) Deferring worst-case validation to a future hardware revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l1_q3', 3)">D) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Calculus in Probability and Statistics Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in probability density functions and cumulative distributions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcprobs1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: EXPECTATIONS, VARIANCE AND HIGHER STATISTICAL MOMENTS (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Expectations, Variance and Higher Statistical Moments (Tier 2)</div>
            <div class="level-subtitle">Evaluating continuous expectation integrals, second moments, skewness, and kurtosis.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Expectations, Variance and Higher Statistical Moments</h3>
                <p>The expectation of a continuous random variable is computed by integrating the variable's value weighted by its own probability density across the entire domain, producing the distribution's probability-weighted center, while variance measures the expected squared deviation from that center.</p>
                <p>Higher statistical moments, like skewness and kurtosis, extend this same weighted-integration framework to cubic and quartic powers of the deviation from the mean, capturing asymmetry and tail-heaviness information that the mean and variance alone cannot describe.</p>
                <ul>
                    <li>Weighted-Integration Expectation: Computing expectation by integrating value weighted by probability density across the domain.</li><li>Probability-Weighted Center: Producing the distribution's probability-weighted center through this integration.</li><li>Squared-Deviation Variance: Measuring variance as the expected squared deviation from that center.</li><li>Higher-Moment Extension: Extending the weighted-integration framework to cubic and quartic deviation powers for skewness/kurtosis.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E[X] = \int_{-\infty}^{\infty} x f(x)\,dx, \quad \text{Var}(X) = \int_{-\infty}^{\infty} (x-E[X])^2 f(x)\,dx \text{ (mean and variance)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Expectations, Variance and Higher Statistical Moments</h3>
                <p>Quantitatively computing the expectation or variance for a specific named distribution means substituting that distribution's density function explicitly into the respective integral and evaluating it, often using integration techniques like integration by parts for distributions with exponential density forms.</p>
                <p>Verifying a computed variance means checking it against the alternative computational formula, the expectation of the squared variable minus the squared expectation, confirming both computational routes to variance agree numerically.</p>
                <ul>
                    <li>Explicit Density Substitution: Substituting a named distribution's density function explicitly into the expectation/variance integral.</li><li>Integration-by-Parts Technique: Often using integration by parts for distributions with exponential density forms.</li><li>Alternative Formula Checking: Checking a computed variance against the expectation-of-square-minus-square-of-expectation formula.</li><li>Dual-Route Agreement: Confirming both computational routes to variance agree numerically.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Var}(X) = E[X^2] - (E[X])^2 \text{ (computational variance formula, verifiable against direct integration)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Expectations, Variance and Higher Statistical Moments</h3>
                <p>Semiconductor device parameter spread across a production population, such as threshold voltage variation among transistors on a wafer, is characterized using exactly these expectation and variance calculations, giving engineers a quantitative handle on both the typical value and the expected spread around it.</p>
                <p>Automotive device reliability engineering demands demonstrating that a device parameter's measured variance stays within a tight bound across the full production distribution, since excessive variance directly threatens the worst-case performance guarantee automotive reliability standards demand.</p>
                <ul>
                    <li>Population Spread Characterization: Characterizing device parameter spread across a production population.</li><li>Typical-Value and Spread Handle: Giving a quantitative handle on both the typical value and the expected spread.</li><li>Variance-Bound Qualification Requirement: Requiring measured variance to stay within a tight bound for qualification.</li><li>Worst-Case Guarantee Threat: Threatening the worst-case performance guarantee automotive reliability standards demand.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Var}(V_{th}) \leq \sigma_{\text{spec}}^2 \text{ (device parameter variance qualification bound)}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Continuous Distribution & MLE Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous distributions, probability densities, expectations, moments, MLE, and Bayesian integrals conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distribution Mean mu</span><span class="ctrl-val" id="calculusprobabilitystatistics_l2_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusprobabilitystatistics_l2_c1" min="-5.0" max="5.0" step="0.2" value="0.0" oninput="document.getElementById('calculusprobabilitystatistics_l2_c1_val').innerText = this.value + ''; updateLab_calculusprobabilitystatistics_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Standard Deviation sigma</span><span class="ctrl-val" id="calculusprobabilitystatistics_l2_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusprobabilitystatistics_l2_c2" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculusprobabilitystatistics_l2_c2_val').innerText = this.value + ''; updateLab_calculusprobabilitystatistics_2();">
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
                <div class="ro-label">Cumulative Probability P(a <= X <= b)</div>
                <div class="ro-val" id="calculusprobabilitystatistics_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Fisher Information Score I(theta)</div>
                <div class="ro-val" id="calculusprobabilitystatistics_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l2_q1">
            <div class="quiz-q-text">In Calculus in Probability and Statistics (Tier 2: Expectations, Variance and Higher Statistical Moments), which foundational theorem, limit property, or analytical invariant fundamentally governs evaluating continuous expectation integrals, second moments, skewness, and kurtosis?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l2_q1', 0)">A) Deferring Expectations, Variance and Higher Statistical Moments (Tier 2) validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l2_q1', 1)">B) Assuming Expectations, Variance and Higher Statistical Moments (Tier 2) integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l2_q1', 2)">C) Getting Expectations, Variance and Higher Statistical Moments (Tier 2) right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l2_q1', 3)">D) Skipping cross-functional review of Expectations, Variance and Higher Statistical Moments (Tier 2) since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l2_q2">
            <div class="quiz-q-text">In mathematical formulations of Expectations, Variance and Higher Statistical Moments at Level 2, which governing equation correctly expresses the analytical mechanics of evaluating continuous expectation integrals, second moments, skewness, and kurtosis?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l2_q2', 0)">A) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l2_q2', 1)">B) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l2_q2', 2)">C) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l2_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Expectations, Variance and Higher Statistical Moments (Level 2) operationalized across continuous distributions, probability densities, expectations, moments, MLE, and Bayesian integrals?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l2_q3', 0)">A) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l2_q3', 1)">B) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l2_q3', 2)">C) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Calculus in Probability and Statistics Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in expectations, variance and higher statistical moments and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcprobs2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: JOINT DISTRIBUTIONS AND MARGINAL INTEGRATION (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Joint Distributions and Marginal Integration (Tier 3)</div>
            <div class="level-subtitle">Integrating multivariate probability densities over slices to extract marginal and conditional distributions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Joint Distributions and Marginal Integration</h3>
                <p>A joint distribution describes the probability behavior of two or more random variables simultaneously, while marginal integration recovers the individual probability behavior of just one variable by integrating the joint density over all possible values of the other variables.</p>
                <p>This marginalization process is mathematically necessary whenever only one variable's individual behavior is of interest, since it correctly accounts for every possible value the other variables could take, weighted by how likely each of those values actually is.</p>
                <ul>
                    <li>Simultaneous Multi-Variable Description: Describing the probability behavior of two or more random variables simultaneously.</li><li>Marginal Recovery via Integration: Recovering one variable's individual behavior by integrating the joint density over others.</li><li>Mathematical Necessity of Marginalization: Being mathematically necessary whenever only one variable's behavior is of interest.</li><li>Weighted Accounting for Other Variables: Correctly accounting for every possible value of other variables, weighted by likelihood.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f_X(x) = \int_{-\infty}^{\infty} f_{X,Y}(x,y)\,dy \text{ (marginal density via integration over the joint distribution)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Joint Distributions and Marginal Integration</h3>
                <p>Quantitatively computing a marginal density from a specific joint density means performing the marginalization integral explicitly over the variable being eliminated, holding the remaining variable fixed as a parameter throughout the integration.</p>
                <p>Verifying a computed marginal density is correct means confirming it integrates to one over its own remaining variable's full domain, since a marginal density inherits the same normalization requirement that any valid probability density must satisfy.</p>
                <ul>
                    <li>Explicit Marginalization Integral: Performing the marginalization integral explicitly over the variable being eliminated.</li><li>Fixed-Parameter Treatment: Holding the remaining variable fixed as a parameter throughout the integration.</li><li>Normalization Verification: Confirming the computed marginal integrates to one over its own variable's full domain.</li><li>Inherited Normalization Requirement: Inheriting the same normalization requirement that any valid probability density must satisfy.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int_{-\infty}^{\infty} f_X(x)\,dx = \int_{-\infty}^{\infty}\int_{-\infty}^{\infty} f_{X,Y}(x,y)\,dy\,dx = 1 \text{ (marginal normalization check)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Joint Distributions and Marginal Integration</h3>
                <p>Semiconductor process correlation analysis, such as the joint relationship between film thickness and etch depth across a wafer, uses joint distributions to capture how these two measured parameters co-vary, with marginal integration extracting each parameter's individual behavior when needed in isolation.</p>
                <p>TCAD process simulators that model correlated multi-parameter variation across a production lot rely on joint distributions to correctly propagate how uncertainty in one process step, like deposition thickness, correlates with and influences downstream variation in a dependent step, like etch depth.</p>
                <ul>
                    <li>Parameter Co-Variation Capture: Capturing how two measured process parameters co-vary using joint distributions.</li><li>Isolated Behavior Extraction: Extracting each parameter's individual behavior in isolation via marginal integration.</li><li>Correlated Multi-Parameter Modeling: Modeling correlated multi-parameter variation across a production lot.</li><li>Downstream Variation Propagation: Correctly propagating how upstream uncertainty influences downstream dependent-step variation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f_{T,E}(t,e) \text{ models joint film thickness/etch depth; } f_T(t) = \int f_{T,E}(t,e)\,de \text{ (marginal thickness)}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Continuous Distribution & MLE Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous distributions, probability densities, expectations, moments, MLE, and Bayesian integrals conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distribution Mean mu</span><span class="ctrl-val" id="calculusprobabilitystatistics_l3_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusprobabilitystatistics_l3_c1" min="-5.0" max="5.0" step="0.2" value="0.0" oninput="document.getElementById('calculusprobabilitystatistics_l3_c1_val').innerText = this.value + ''; updateLab_calculusprobabilitystatistics_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Standard Deviation sigma</span><span class="ctrl-val" id="calculusprobabilitystatistics_l3_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusprobabilitystatistics_l3_c2" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculusprobabilitystatistics_l3_c2_val').innerText = this.value + ''; updateLab_calculusprobabilitystatistics_3();">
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
                <div class="ro-label">Cumulative Probability P(a <= X <= b)</div>
                <div class="ro-val" id="calculusprobabilitystatistics_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Fisher Information Score I(theta)</div>
                <div class="ro-val" id="calculusprobabilitystatistics_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l3_q1">
            <div class="quiz-q-text">In Calculus in Probability and Statistics (Tier 3: Joint Distributions and Marginal Integration), which foundational theorem, limit property, or analytical invariant fundamentally governs integrating multivariate probability densities over slices to extract marginal and conditional distributions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l3_q1', 0)">A) Qualifying Joint Distributions and Marginal Integration (Tier 3) only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l3_q1', 1)">B) Joint Distributions and Marginal Integration (Tier 3) succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l3_q1', 2)">C) Treating a marginal pass on Joint Distributions and Marginal Integration (Tier 3) as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l3_q1', 3)">D) Assuming Joint Distributions and Marginal Integration (Tier 3) constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l3_q2">
            <div class="quiz-q-text">In mathematical formulations of Joint Distributions and Marginal Integration at Level 3, which governing equation correctly expresses the analytical mechanics of integrating multivariate probability densities over slices to extract marginal and conditional distributions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l3_q2', 0)">A) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l3_q2', 1)">B) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l3_q2', 2)">C) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l3_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Joint Distributions and Marginal Integration (Level 3) operationalized across continuous distributions, probability densities, expectations, moments, MLE, and Bayesian integrals?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l3_q3', 0)">A) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l3_q3', 1)">B) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l3_q3', 2)">C) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Calculus in Probability and Statistics Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in joint distributions and marginal integration and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcprobs3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: MAXIMUM LIKELIHOOD ESTIMATION (MLE) VIA CALCULUS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Maximum Likelihood Estimation (MLE) via Calculus (Tier 4)</div>
            <div class="level-subtitle">Optimizing log-likelihood functions by setting gradient score vectors to zero.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Maximum Likelihood Estimation (MLE) via Calculus</h3>
                <p>Maximum likelihood estimation finds the parameter value that makes observed data most probable, by taking the derivative of the likelihood function, or more commonly its logarithm, with respect to the unknown parameter and setting that derivative equal to zero.</p>
                <p>This calculus-based optimization approach works because the log-likelihood's logarithm transformation converts a product of individual data-point probabilities into a sum, a transformation that makes the differentiation step tractable in a way direct differentiation of the raw product generally is not.</p>
                <ul>
                    <li>Most-Probable-Parameter Finding: Finding the parameter value that makes observed data most probable.</li><li>Derivative-Setting-to-Zero Method: Taking the log-likelihood's derivative with respect to the parameter and setting it to zero.</li><li>Log-Transformation Tractability: Converting a product of probabilities into a sum via logarithm transformation.</li><li>Differentiation-Enabling Benefit: Making the differentiation step tractable in a way the raw product generally is not.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{d\theta}\ln L(\theta; x_1,\ldots,x_n) = 0 \text{ (maximum likelihood estimation via calculus)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Maximum Likelihood Estimation (MLE) via Calculus</h3>
                <p>Quantitatively deriving the maximum likelihood estimator for a specific distribution's parameter means writing out the log-likelihood function explicitly for that distribution, differentiating with respect to the parameter, setting the result to zero, and solving the resulting equation.</p>
                <p>Verifying a derived maximum likelihood estimator means checking the second derivative of the log-likelihood is negative at the solution, confirming the critical point found is genuinely a maximum rather than a minimum or saddle point of the likelihood surface.</p>
                <ul>
                    <li>Explicit Log-Likelihood Derivation: Writing out the log-likelihood function explicitly for the target distribution's parameter.</li><li>Differentiate-Set-Zero-Solve Procedure: Differentiating, setting the result to zero, and solving the resulting equation.</li><li>Second-Derivative Maximum Check: Checking the second derivative is negative at the solution to confirm a genuine maximum.</li><li>Maximum-vs-Saddle Distinction: Distinguishing a genuine maximum from a minimum or saddle point of the likelihood surface.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\hat{\lambda}_{\text{MLE}} = \frac{n}{\sum_{i=1}^n x_i} \text{ (MLE for exponential distribution rate parameter)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Maximum Likelihood Estimation (MLE) via Calculus</h3>
                <p>Semiconductor reliability engineers use maximum likelihood estimation to fit failure-time distribution parameters, like the shape and scale parameters of a Weibull distribution, to observed device failure data from accelerated life testing, extracting the most statistically-supported parameter values from limited test data.</p>
                <p>Automotive-grade device qualification relies on these maximum likelihood parameter estimates to project failure rates at use conditions from the limited, accelerated-stress test data actually available, a projection that directly supports a device's reliability certification decision.</p>
                <ul>
                    <li>Failure-Distribution Parameter Fitting: Fitting failure-time distribution parameters like Weibull shape/scale to failure data.</li><li>Statistically-Supported Extraction: Extracting the most statistically-supported parameter values from limited test data.</li><li>Use-Condition Failure Projection: Projecting failure rates at use conditions from limited accelerated-stress test data.</li><li>Reliability Certification Support: Directly supporting a device's reliability certification decision through this projection.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\hat{\beta}_{\text{MLE}}, \hat{\eta}_{\text{MLE}} \text{ for Weibull failure distribution, from accelerated life test MLE fitting}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Continuous Distribution & MLE Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous distributions, probability densities, expectations, moments, MLE, and Bayesian integrals conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distribution Mean mu</span><span class="ctrl-val" id="calculusprobabilitystatistics_l4_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusprobabilitystatistics_l4_c1" min="-5.0" max="5.0" step="0.2" value="0.0" oninput="document.getElementById('calculusprobabilitystatistics_l4_c1_val').innerText = this.value + ''; updateLab_calculusprobabilitystatistics_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Standard Deviation sigma</span><span class="ctrl-val" id="calculusprobabilitystatistics_l4_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusprobabilitystatistics_l4_c2" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculusprobabilitystatistics_l4_c2_val').innerText = this.value + ''; updateLab_calculusprobabilitystatistics_4();">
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
                <div class="ro-label">Cumulative Probability P(a <= X <= b)</div>
                <div class="ro-val" id="calculusprobabilitystatistics_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Fisher Information Score I(theta)</div>
                <div class="ro-val" id="calculusprobabilitystatistics_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l4_q1">
            <div class="quiz-q-text">In Calculus in Probability and Statistics (Tier 4: Maximum Likelihood Estimation (MLE) via Calculus), which foundational theorem, limit property, or analytical invariant fundamentally governs optimizing log-likelihood functions by setting gradient score vectors to zero?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l4_q1', 0)">A) Setting design margin for Maximum Likelihood Estimation (MLE) via Calculus (Tier 4) from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l4_q1', 1)">B) The core engineering purpose of Maximum Likelihood Estimation (MLE) via Calculus (Tier 4) is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l4_q1', 2)">C) Assuming the physical limit governing Maximum Likelihood Estimation (MLE) via Calculus (Tier 4) never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l4_q1', 3)">D) Treating Maximum Likelihood Estimation (MLE) via Calculus (Tier 4) margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l4_q2">
            <div class="quiz-q-text">In mathematical formulations of Maximum Likelihood Estimation (MLE) via Calculus at Level 4, which governing equation correctly expresses the analytical mechanics of optimizing log-likelihood functions by setting gradient score vectors to zero?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l4_q2', 0)">A) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l4_q2', 1)">B) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l4_q2', 2)">C) Skipping the verification step because the formula 'looks right' dimensionally.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l4_q2', 3)">D) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l4_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Maximum Likelihood Estimation (MLE) via Calculus (Level 4) operationalized across continuous distributions, probability densities, expectations, moments, MLE, and Bayesian integrals?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l4_q3', 0)">A) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l4_q3', 1)">B) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l4_q3', 2)">C) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l4_q3', 3)">D) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Calculus in Probability and Statistics Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in maximum likelihood estimation (mle) via calculus and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcprobs4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: FISHER INFORMATION AND THE CRAMER-RAO BOUND (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Fisher Information and the Cramer-Rao Bound (Tier 5)</div>
            <div class="level-subtitle">Expected curvature of the log-likelihood bounding the minimum achievable variance of any unbiased estimator.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Fisher Information and the Cramer-Rao Bound</h3>
                <p>Fisher information quantifies how much information observed data carries about an unknown parameter, computed as the expected value of the squared derivative of the log-likelihood, and the Cramer-Rao bound states that no unbiased estimator can achieve a variance smaller than the reciprocal of this quantity.</p>
                <p>This bound is a genuinely fundamental statistical limit rather than merely a property of any specific estimation method, since it applies to every possible unbiased estimator for the parameter, establishing the best precision achievable in principle given the available data.</p>
                <ul>
                    <li>Information-Content Quantification: Quantifying how much information observed data carries about an unknown parameter.</li><li>Squared-Log-Likelihood-Derivative Computation: Computing Fisher information as the expected squared derivative of the log-likelihood.</li><li>Reciprocal Variance Bound: Stating no unbiased estimator can achieve variance smaller than the reciprocal of this quantity.</li><li>Fundamental Limit, Not Method-Specific: Applying to every possible unbiased estimator, establishing the best achievable precision.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I(\theta) = E\left[\left(\frac{\partial \ln f(X;\theta)}{\partial \theta}\right)^2\right], \quad \text{Var}(\hat{\theta}) \geq \frac{1}{I(\theta)} \text{ (Fisher information, Cramer-Rao bound)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Fisher Information and the Cramer-Rao Bound</h3>
                <p>Quantitatively computing the Fisher information for a specific distribution's parameter means evaluating the expectation integral of the squared log-likelihood derivative explicitly for that distribution's density function, a calculation that often simplifies considerably using the second-derivative alternative formula.</p>
                <p>Verifying an estimator achieves the Cramer-Rao bound means confirming its actual variance equals the reciprocal Fisher information exactly, a property called efficiency that not every unbiased estimator possesses even though every unbiased estimator must respect the bound as a lower limit.</p>
                <ul>
                    <li>Explicit Expectation-Integral Evaluation: Evaluating the expectation integral of squared log-likelihood derivative explicitly.</li><li>Second-Derivative Simplification: Often simplifying considerably using the second-derivative alternative formula.</li><li>Exact Bound-Equality Confirmation: Confirming an estimator's actual variance equals the reciprocal Fisher information exactly.</li><li>Efficiency Property Distinction: Distinguishing efficiency, which not every unbiased estimator possesses despite respecting the bound.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I(\theta) = -E\left[\frac{\partial^2 \ln f(X;\theta)}{\partial \theta^2}\right] \text{ (second-derivative Fisher information formula)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Fisher Information and the Cramer-Rao Bound</h3>
                <p>Semiconductor metrology measurement system design uses Fisher information calculations to determine the theoretically achievable measurement precision for a given process parameter under a given measurement physics model, setting a rigorous benchmark against which an actual instrument's performance can be compared.</p>
                <p>Equipment engineers designing a new metrology tool use the Cramer-Rao bound to determine whether a proposed measurement approach can in principle achieve the precision a demanding automotive process specification requires, before investing in building and validating the physical instrument.</p>
                <ul>
                    <li>Theoretical Precision Determination: Determining the theoretically achievable measurement precision for a process parameter.</li><li>Rigorous Benchmark Setting: Setting a rigorous benchmark against which actual instrument performance can be compared.</li><li>Pre-Investment Feasibility Check: Determining whether a proposed approach can achieve required precision before investing in building it.</li><li>Automotive Spec Precision Demand: Checking feasibility against a demanding automotive process specification's precision requirement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{achievable}}^2 \geq \frac{1}{I(\theta)} \text{ sets the theoretical precision benchmark for metrology tool design}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Continuous Distribution & MLE Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous distributions, probability densities, expectations, moments, MLE, and Bayesian integrals conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distribution Mean mu</span><span class="ctrl-val" id="calculusprobabilitystatistics_l5_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusprobabilitystatistics_l5_c1" min="-5.0" max="5.0" step="0.2" value="0.0" oninput="document.getElementById('calculusprobabilitystatistics_l5_c1_val').innerText = this.value + ''; updateLab_calculusprobabilitystatistics_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Standard Deviation sigma</span><span class="ctrl-val" id="calculusprobabilitystatistics_l5_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusprobabilitystatistics_l5_c2" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculusprobabilitystatistics_l5_c2_val').innerText = this.value + ''; updateLab_calculusprobabilitystatistics_5();">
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
                <div class="ro-label">Cumulative Probability P(a <= X <= b)</div>
                <div class="ro-val" id="calculusprobabilitystatistics_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Fisher Information Score I(theta)</div>
                <div class="ro-val" id="calculusprobabilitystatistics_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l5_q1">
            <div class="quiz-q-text">In Calculus in Probability and Statistics (Tier 5: Fisher Information and the Cramer-Rao Bound), which foundational theorem, limit property, or analytical invariant fundamentally governs expected curvature of the log-likelihood bounding the minimum achievable variance of any unbiased estimator?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l5_q1', 0)">A) Fisher Information and the Cramer-Rao Bound (Tier 5) integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l5_q1', 1)">B) Characterizing Fisher Information and the Cramer-Rao Bound (Tier 5) interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l5_q1', 2)">C) Assuming Fisher Information and the Cramer-Rao Bound (Tier 5) integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l5_q1', 3)">D) Validating Fisher Information and the Cramer-Rao Bound (Tier 5) interfaces against a different process revision than what ships to production.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l5_q2">
            <div class="quiz-q-text">In mathematical formulations of Fisher Information and the Cramer-Rao Bound at Level 5, which governing equation correctly expresses the analytical mechanics of expected curvature of the log-likelihood bounding the minimum achievable variance of any unbiased estimator?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l5_q2', 1)">B) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l5_q2', 2)">C) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l5_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Fisher Information and the Cramer-Rao Bound (Level 5) operationalized across continuous distributions, probability densities, expectations, moments, MLE, and Bayesian integrals?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l5_q3', 0)">A) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l5_q3', 1)">B) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l5_q3', 2)">C) Skipping interface testing with the actual production process revision before ship.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l5_q3', 3)">D) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Calculus in Probability and Statistics Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in fisher information and the cramer-rao bound and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcprobs5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: BAYESIAN CONTINUOUS INFERENCE AND NORMALIZING INTEGRALS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Bayesian Continuous Inference and Normalizing Integrals (Tier 6)</div>
            <div class="level-subtitle">Updating prior distributions to posteriors through continuous marginal evidence integrals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Bayesian Continuous Inference and Normalizing Integrals</h3>
                <p>Bayesian continuous inference updates a prior belief about an unknown parameter into a posterior belief by multiplying the prior density by the likelihood of observed data, then dividing by a normalizing integral that ensures the resulting posterior is itself a valid probability density.</p>
                <p>This normalizing integral, often the most computationally demanding step in Bayesian inference, must integrate the unnormalized posterior across the parameter's entire domain, a calculation that frequently has no closed form and requires numerical integration techniques instead.</p>
                <ul>
                    <li>Prior-to-Posterior Updating: Updating a prior belief into a posterior belief by multiplying prior density by data likelihood.</li><li>Normalizing-Integral Division: Dividing by a normalizing integral to ensure the resulting posterior is a valid density.</li><li>Computationally Demanding Step: Representing often the most computationally demanding step in Bayesian inference.</li><li>No-Closed-Form Numerical Requirement: Frequently having no closed form and requiring numerical integration techniques instead.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\pi(\theta|x) = \frac{f(x|\theta)\pi(\theta)}{\int f(x|\theta)\pi(\theta)\,d\theta} \text{ (Bayesian posterior via normalizing integral)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Bayesian Continuous Inference and Normalizing Integrals</h3>
                <p>Quantitatively computing a posterior distribution for a specific prior and likelihood pair means evaluating the normalizing integral explicitly when the prior and likelihood form a conjugate pair, producing a closed-form posterior, or applying numerical integration otherwise.</p>
                <p>Verifying a computed posterior distribution means confirming it integrates to exactly one over the parameter's full domain, the same normalization check required of any valid probability density, applied here specifically to the Bayesian update's result.</p>
                <ul>
                    <li>Conjugate-Pair Closed-Form Evaluation: Evaluating the normalizing integral explicitly for conjugate prior-likelihood pairs.</li><li>Numerical Fallback: Applying numerical integration otherwise, when prior and likelihood aren't a conjugate pair.</li><li>Full-Domain Normalization Check: Confirming the computed posterior integrates to exactly one over the parameter's full domain.</li><li>Bayesian-Specific Application: Applying the standard density normalization check specifically to the Bayesian update's result.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\pi(\theta|x) \propto \theta^{\alpha+x-1}(1-\theta)^{\beta+n-x-1} \text{ (Beta-Binomial conjugate posterior, closed-form normalization)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Bayesian Continuous Inference and Normalizing Integrals</h3>
                <p>Semiconductor process control engineers use Bayesian continuous inference to update their belief about a process parameter's true value as new wafer measurement data arrives, combining prior process knowledge with fresh measurements to produce an increasingly refined estimate over time.</p>
                <p>This Bayesian updating approach is particularly valuable for automotive process qualification with limited early production data, since it lets engineers formally combine strong prior knowledge from similar qualified processes with the sparse new data available from a process still early in its qualification.</p>
                <ul>
                    <li>Belief-Updating With New Data: Updating belief about a process parameter's true value as new wafer measurement data arrives.</li><li>Prior-Knowledge-Plus-Measurement Combination: Combining prior process knowledge with fresh measurements for a refined estimate.</li><li>Limited-Data Qualification Value: Being particularly valuable for automotive process qualification with limited early production data.</li><li>Formal Prior-Sparse-Data Combination: Formally combining strong prior knowledge with sparse new early-qualification data.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\pi(\theta|\text{data}) \propto L(\text{data}|\theta)\pi_{\text{prior}}(\theta) \text{ (process parameter Bayesian update with new wafer data)}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Continuous Distribution & MLE Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous distributions, probability densities, expectations, moments, MLE, and Bayesian integrals conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distribution Mean mu</span><span class="ctrl-val" id="calculusprobabilitystatistics_l6_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusprobabilitystatistics_l6_c1" min="-5.0" max="5.0" step="0.2" value="0.0" oninput="document.getElementById('calculusprobabilitystatistics_l6_c1_val').innerText = this.value + ''; updateLab_calculusprobabilitystatistics_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Standard Deviation sigma</span><span class="ctrl-val" id="calculusprobabilitystatistics_l6_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusprobabilitystatistics_l6_c2" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculusprobabilitystatistics_l6_c2_val').innerText = this.value + ''; updateLab_calculusprobabilitystatistics_6();">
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
                <div class="ro-label">Cumulative Probability P(a <= X <= b)</div>
                <div class="ro-val" id="calculusprobabilitystatistics_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Fisher Information Score I(theta)</div>
                <div class="ro-val" id="calculusprobabilitystatistics_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l6_q1">
            <div class="quiz-q-text">In Calculus in Probability and Statistics (Tier 6: Bayesian Continuous Inference and Normalizing Integrals), which foundational theorem, limit property, or analytical invariant fundamentally governs updating prior distributions to posteriors through continuous marginal evidence integrals?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l6_q1', 0)">A) Relying exclusively on post-failure analysis of Bayesian Continuous Inference and Normalizing Integrals (Tier 6) rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l6_q1', 1)">B) Assuming Bayesian Continuous Inference and Normalizing Integrals (Tier 6)'s qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l6_q1', 2)">C) Treating edge-of-envelope behavior in Bayesian Continuous Inference and Normalizing Integrals (Tier 6) as someone else's problem to solve later.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l6_q1', 3)">D) Mastering Bayesian Continuous Inference and Normalizing Integrals (Tier 6) means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l6_q2">
            <div class="quiz-q-text">In mathematical formulations of Bayesian Continuous Inference and Normalizing Integrals at Level 6, which governing equation correctly expresses the analytical mechanics of updating prior distributions to posteriors through continuous marginal evidence integrals?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l6_q2', 1)">B) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l6_q2', 2)">C) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l6_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Bayesian Continuous Inference and Normalizing Integrals (Level 6) operationalized across continuous distributions, probability densities, expectations, moments, MLE, and Bayesian integrals?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l6_q3', 1)">B) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l6_q3', 2)">C) Treating envelope characterization as a one-time exercise that never needs updating.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l6_q3', 3)">D) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Calculus in Probability and Statistics Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in bayesian continuous inference and normalizing integrals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcprobs6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: WAFER YIELD MODELING AND DEFECT POISSON STATISTICS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Wafer Yield Modeling and Defect Poisson Statistics (Tier 7)</div>
            <div class="level-subtitle">Integrating spatial defect cluster densities across 300mm wafer areas to predict die fallout.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Wafer Yield Modeling and Defect Poisson Statistics</h3>
                <p>Wafer yield modeling draws together probability density functions, expectation and variance, joint distributions, maximum likelihood estimation, Fisher information, and Bayesian inference all at once, applying this entire course's statistical toolkit to the capstone problem of predicting production yield from defect statistics.</p>
                <p>Poisson statistics specifically model the random number of discrete defects occurring across a wafer's area, since defects arise from rare, independent events whose count follows a Poisson distribution whenever the underlying defect generation rate is constant across the wafer.</p>
                <ul>
                    <li>Full-Toolkit Capstone Integration: Drawing together density functions, moments, joint distributions, MLE, Fisher info, Bayesian inference at once.</li><li>Yield-From-Defects Prediction: Applying the entire statistical toolkit to predicting production yield from defect statistics.</li><li>Discrete-Defect-Count Modeling: Modeling the random number of discrete defects occurring across a wafer's area.</li><li>Poisson Rare-Independent-Event Basis: Following a Poisson distribution whenever defects arise from rare, independent events.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(N=k) = \frac{(\lambda A)^k e^{-\lambda A}}{k!} \text{ (Poisson defect count distribution, } \lambda\text{: defect density, } A\text{: wafer area)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Wafer Yield Modeling and Defect Poisson Statistics</h3>
                <p>Quantitatively computing predicted wafer yield from Poisson defect statistics means recognizing that a die is good only if it contains zero defects, computing this zero-defect probability directly from the Poisson distribution's formula evaluated at zero defects.</p>
                <p>Verifying a yield model's defect density parameter means fitting it via maximum likelihood estimation to observed defect counts across a sample of measured die, then confirming the fitted Poisson model's predicted yield matches the production line's actually observed yield.</p>
                <ul>
                    <li>Zero-Defect Good-Die Recognition: Recognizing a die is good only if it contains zero defects.</li><li>Direct Poisson-Formula Evaluation: Computing this zero-defect probability directly from the Poisson formula at zero defects.</li><li>MLE-Fitted Density Parameter: Fitting the defect density parameter via maximum likelihood estimation to observed counts.</li><li>Observed-Yield Matching Confirmation: Confirming the fitted model's predicted yield matches actually observed production yield.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Y = P(N=0) = e^{-\lambda A_{\text{die}}} \text{ (die yield from Poisson defect statistics, zero-defect probability)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Wafer Yield Modeling and Defect Poisson Statistics</h3>
                <p>Automotive-grade semiconductor manufacturing economics depends directly on this wafer yield model, since the predicted fraction of good die per wafer, derived from Poisson defect statistics, determines the production cost and achievable supply volume for every automotive device built on that process.</p>
                <p>This final capstone module closes the entire probability and statistics course's arc: from basic density functions in Tier 1 through predicting production yield for a qualified automotive process here, calculus-based statistics becomes load-bearing infrastructure for semiconductor manufacturing economics.</p>
                <ul>
                    <li>Direct Economics Dependency: Depending automotive manufacturing economics directly on this wafer yield model.</li><li>Good-Die-Fraction Determination: Determining production cost and achievable supply volume via predicted good-die fraction.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's density functions to this production yield prediction.</li><li>Manufacturing-Economics Infrastructure: Becoming load-bearing infrastructure for semiconductor manufacturing economics.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost}_{\text{die}} = \frac{\text{Cost}_{\text{wafer}}}{N_{\text{die}} \times Y(\lambda, A_{\text{die}})} \text{ (yield-driven automotive die cost model)}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Continuous Distribution & MLE Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous distributions, probability densities, expectations, moments, MLE, and Bayesian integrals conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distribution Mean mu</span><span class="ctrl-val" id="calculusprobabilitystatistics_l7_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusprobabilitystatistics_l7_c1" min="-5.0" max="5.0" step="0.2" value="0.0" oninput="document.getElementById('calculusprobabilitystatistics_l7_c1_val').innerText = this.value + ''; updateLab_calculusprobabilitystatistics_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Standard Deviation sigma</span><span class="ctrl-val" id="calculusprobabilitystatistics_l7_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusprobabilitystatistics_l7_c2" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculusprobabilitystatistics_l7_c2_val').innerText = this.value + ''; updateLab_calculusprobabilitystatistics_7();">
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
                <div class="ro-label">Cumulative Probability P(a <= X <= b)</div>
                <div class="ro-val" id="calculusprobabilitystatistics_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Fisher Information Score I(theta)</div>
                <div class="ro-val" id="calculusprobabilitystatistics_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l7_q1">
            <div class="quiz-q-text">In Calculus in Probability and Statistics (Tier 7: Wafer Yield Modeling and Defect Poisson Statistics), which foundational theorem, limit property, or analytical invariant fundamentally governs integrating spatial defect cluster densities across 300mm wafer areas to predict die fallout?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l7_q1', 0)">A) At the frontier of Wafer Yield Modeling and Defect Poisson Statistics (Tier 7), the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l7_q1', 1)">B) Assuming the current spec for Wafer Yield Modeling and Defect Poisson Statistics (Tier 7) will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l7_q1', 2)">C) Treating Wafer Yield Modeling and Defect Poisson Statistics (Tier 7) as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l7_q1', 3)">D) Deferring next-generation Wafer Yield Modeling and Defect Poisson Statistics (Tier 7) roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l7_q2">
            <div class="quiz-q-text">In mathematical formulations of Wafer Yield Modeling and Defect Poisson Statistics at Level 7, which governing equation correctly expresses the analytical mechanics of integrating spatial defect cluster densities across 300mm wafer areas to predict die fallout?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l7_q2', 1)">B) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l7_q2', 2)">C) Treating the formula as obsolete the moment a newer process node is announced.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l7_q2', 3)">D) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusprobabilitystatistics_l7_q3">
            <div class="quiz-q-text">In semiconductor manufacturing, AI hardware design, and cleanroom TCAD simulations, how is Wafer Yield Modeling and Defect Poisson Statistics (Level 7) operationalized across continuous distributions, probability densities, expectations, moments, MLE, and Bayesian integrals?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l7_q3', 1)">B) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l7_q3', 2)">C) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('calculusprobabilitystatistics_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusprobabilitystatistics_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Calculus in Probability and Statistics Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in wafer yield modeling and defect poisson statistics and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcprobs7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Continuous Probability & Statistical Calculus</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-PROB-STATS-L1-00000000-VERIFIED</div>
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
    "calculusprobabilitystatistics_l1_q1": {
        "correct": 1,
        "exp": "In Probability Density Functions and Cumulative Distributions, applied and specialized calculus integrates continuous variational functionals, stochastic noise, and transport equations for the derivative of cumulative probability f(x) recovering the continuous density function f(x)."
    },
    "calculusprobabilitystatistics_l1_q2": {
        "correct": 0,
        "exp": "The governing formulation for Probability Density Functions and Cumulative Distributions is $$P(a \\le X \\le b) = \\int_a^b f_X(x) \\, dx, \\quad f_X(x) = \\frac{d}{dx} F_X(x), \\quad \\int_{-\\infty}^\\infty f_X(x) dx = 1$$, which provides the exact analytical definition and operational operator structure for the derivative of cumulative probability f(x) recovering the continuous density function f(x)."
    },
    "calculusprobabilitystatistics_l1_q3": {
        "correct": 3,
        "exp": "In leading-edge semiconductor foundries and AI chip design, advanced applied calculus provides the physical and mathematical engine connecting materials, devices, and computing architectures for the derivative of cumulative probability f(x) recovering the continuous density function f(x)."
    },
    "calculusprobabilitystatistics_l2_q1": {
        "correct": 2,
        "exp": "In Expectations, Variance and Higher Statistical Moments, applied and specialized calculus integrates continuous variational functionals, stochastic noise, and transport equations for evaluating continuous expectation integrals, second moments, skewness, and kurtosis."
    },
    "calculusprobabilitystatistics_l2_q2": {
        "correct": 0,
        "exp": "The governing formulation for Expectations, Variance and Higher Statistical Moments is $$\\mathbb{E}[g(X)] = \\int_{-\\infty}^\\infty g(x) f_X(x) \\, dx, \\quad \\operatorname{Var}(X) = \\int_{-\\infty}^\\infty (x - \\mu)^2 f_X(x) \\, dx$$, which provides the exact analytical definition and operational operator structure for evaluating continuous expectation integrals, second moments, skewness, and kurtosis."
    },
    "calculusprobabilitystatistics_l2_q3": {
        "correct": 0,
        "exp": "In leading-edge semiconductor foundries and AI chip design, advanced applied calculus provides the physical and mathematical engine connecting materials, devices, and computing architectures for evaluating continuous expectation integrals, second moments, skewness, and kurtosis."
    },
    "calculusprobabilitystatistics_l3_q1": {
        "correct": 1,
        "exp": "In Joint Distributions and Marginal Integration, applied and specialized calculus integrates continuous variational functionals, stochastic noise, and transport equations for integrating multivariate probability densities over slices to extract marginal and conditional distributions."
    },
    "calculusprobabilitystatistics_l3_q2": {
        "correct": 0,
        "exp": "The governing formulation for Joint Distributions and Marginal Integration is $$f_X(x) = \\int_{-\\infty}^\\infty f_{XY}(x,y) \\, dy, \\quad f_{Y|X}(y|x) = \\frac{f_{XY}(x,y)}{f_X(x)}$$, which provides the exact analytical definition and operational operator structure for integrating multivariate probability densities over slices to extract marginal and conditional distributions."
    },
    "calculusprobabilitystatistics_l3_q3": {
        "correct": 2,
        "exp": "In leading-edge semiconductor foundries and AI chip design, advanced applied calculus provides the physical and mathematical engine connecting materials, devices, and computing architectures for integrating multivariate probability densities over slices to extract marginal and conditional distributions."
    },
    "calculusprobabilitystatistics_l4_q1": {
        "correct": 1,
        "exp": "In Maximum Likelihood Estimation (MLE) via Calculus, applied and specialized calculus integrates continuous variational functionals, stochastic noise, and transport equations for optimizing log-likelihood functions by setting gradient score vectors to zero."
    },
    "calculusprobabilitystatistics_l4_q2": {
        "correct": 3,
        "exp": "The governing formulation for Maximum Likelihood Estimation (MLE) via Calculus is $$\\ell(\\theta) = \\sum_{i=1}^n \\ln f(x_i; \\theta), \\quad \\frac{\\partial \\ell}{\\partial \\theta}\\Big|_{\\hat{\\theta}_{\\text{MLE}}} = 0, \\quad \\frac{\\partial^2 \\ell}{\\partial \\theta^2} < 0$$, which provides the exact analytical definition and operational operator structure for optimizing log-likelihood functions by setting gradient score vectors to zero."
    },
    "calculusprobabilitystatistics_l4_q3": {
        "correct": 3,
        "exp": "In leading-edge semiconductor foundries and AI chip design, advanced applied calculus provides the physical and mathematical engine connecting materials, devices, and computing architectures for optimizing log-likelihood functions by setting gradient score vectors to zero."
    },
    "calculusprobabilitystatistics_l5_q1": {
        "correct": 0,
        "exp": "In Fisher Information and the Cramer-Rao Bound, applied and specialized calculus integrates continuous variational functionals, stochastic noise, and transport equations for expected curvature of the log-likelihood bounding the minimum achievable variance of any unbiased estimator."
    },
    "calculusprobabilitystatistics_l5_q2": {
        "correct": 2,
        "exp": "The governing formulation for Fisher Information and the Cramer-Rao Bound is $$\\mathcal{I}(\\theta) = \\mathbb{E}\\left[ \\left( \\frac{\\partial \\ln f}{\\partial \\theta} \\right)^2 \\right] = -\\mathbb{E}\\left[ \\frac{\\partial^2 \\ln f}{\\partial \\theta^2} \\right], \\quad \\operatorname{Var}(\\hat{\\theta}) \\ge \\frac{1}{n \\mathcal{I}(\\theta)}$$, which provides the exact analytical definition and operational operator structure for expected curvature of the log-likelihood bounding the minimum achievable variance of any unbiased estimator."
    },
    "calculusprobabilitystatistics_l5_q3": {
        "correct": 3,
        "exp": "In leading-edge semiconductor foundries and AI chip design, advanced applied calculus provides the physical and mathematical engine connecting materials, devices, and computing architectures for expected curvature of the log-likelihood bounding the minimum achievable variance of any unbiased estimator."
    },
    "calculusprobabilitystatistics_l6_q1": {
        "correct": 3,
        "exp": "In Bayesian Continuous Inference and Normalizing Integrals, applied and specialized calculus integrates continuous variational functionals, stochastic noise, and transport equations for updating prior distributions to posteriors through continuous marginal evidence integrals."
    },
    "calculusprobabilitystatistics_l6_q2": {
        "correct": 1,
        "exp": "The governing formulation for Bayesian Continuous Inference and Normalizing Integrals is $$p(\\theta | \\mathcal{D}) = \\frac{p(\\mathcal{D} | \\theta) p(\\theta)}{\\int_\\Omega p(\\mathcal{D} | \\theta') p(\\theta') \\, d\\theta'}$$, which provides the exact analytical definition and operational operator structure for updating prior distributions to posteriors through continuous marginal evidence integrals."
    },
    "calculusprobabilitystatistics_l6_q3": {
        "correct": 3,
        "exp": "In leading-edge semiconductor foundries and AI chip design, advanced applied calculus provides the physical and mathematical engine connecting materials, devices, and computing architectures for updating prior distributions to posteriors through continuous marginal evidence integrals."
    },
    "calculusprobabilitystatistics_l7_q1": {
        "correct": 0,
        "exp": "In Wafer Yield Modeling and Defect Poisson Statistics, applied and specialized calculus integrates continuous variational functionals, stochastic noise, and transport equations for integrating spatial defect cluster densities across 300mm wafer areas to predict die fallout."
    },
    "calculusprobabilitystatistics_l7_q2": {
        "correct": 3,
        "exp": "The governing formulation for Wafer Yield Modeling and Defect Poisson Statistics is $$Y = \\int_0^\\infty \\exp(-D \\cdot A_{\\text{die}}) f(D) \\, dD = \\left( 1 + \\frac{D_0 A_{\\text{die}}}{\\alpha} \\right)^{-\\alpha} \\quad (\\text{Murphy Model})$$, which provides the exact analytical definition and operational operator structure for integrating spatial defect cluster densities across 300mm wafer areas to predict die fallout."
    },
    "calculusprobabilitystatistics_l7_q3": {
        "correct": 2,
        "exp": "In leading-edge semiconductor foundries and AI chip design, advanced applied calculus provides the physical and mathematical engine connecting materials, devices, and computing architectures for integrating spatial defect cluster densities across 300mm wafer areas to predict die fallout."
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
        "title": "Calculus in Probability and Statistics Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in probability density functions and cumulative distributions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Calculus in Probability and Statistics Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in expectations, variance and higher statistical moments and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Calculus in Probability and Statistics Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in joint distributions and marginal integration and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Calculus in Probability and Statistics Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in maximum likelihood estimation (mle) via calculus and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Calculus in Probability and Statistics Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in fisher information and the cramer-rao bound and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Calculus in Probability and Statistics Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in bayesian continuous inference and normalizing integrals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Calculus in Probability and Statistics Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in wafer yield modeling and defect poisson statistics and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcprobs' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-PROB-STATS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusprobabilitystatistics_1() {

                var v1 = parseFloat(document.getElementById('calculusprobabilitystatistics_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusprobabilitystatistics_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusprobabilitystatistics_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusprobabilitystatistics_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusprobabilitystatistics_2() {

                var v1 = parseFloat(document.getElementById('calculusprobabilitystatistics_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusprobabilitystatistics_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusprobabilitystatistics_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusprobabilitystatistics_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusprobabilitystatistics_3() {

                var v1 = parseFloat(document.getElementById('calculusprobabilitystatistics_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusprobabilitystatistics_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusprobabilitystatistics_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusprobabilitystatistics_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusprobabilitystatistics_4() {

                var v1 = parseFloat(document.getElementById('calculusprobabilitystatistics_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusprobabilitystatistics_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusprobabilitystatistics_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusprobabilitystatistics_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusprobabilitystatistics_5() {

                var v1 = parseFloat(document.getElementById('calculusprobabilitystatistics_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusprobabilitystatistics_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusprobabilitystatistics_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusprobabilitystatistics_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusprobabilitystatistics_6() {

                var v1 = parseFloat(document.getElementById('calculusprobabilitystatistics_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusprobabilitystatistics_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusprobabilitystatistics_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusprobabilitystatistics_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusprobabilitystatistics_7() {

                var v1 = parseFloat(document.getElementById('calculusprobabilitystatistics_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusprobabilitystatistics_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusprobabilitystatistics_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusprobabilitystatistics_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusprobabilitystatistics_1();
    updateLab_calculusprobabilitystatistics_2();
    updateLab_calculusprobabilitystatistics_3();
    updateLab_calculusprobabilitystatistics_4();
    updateLab_calculusprobabilitystatistics_5();
    updateLab_calculusprobabilitystatistics_6();
    updateLab_calculusprobabilitystatistics_7();
    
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
