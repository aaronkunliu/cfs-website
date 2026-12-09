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
    <meta name="description" content="CFS Statistics: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The rigorous mathematical science of uncertainty, quantification, and causal deduction: Kolmogorov probability axioms, Central Limit theorems, Maximum Likelihood Estimation, Bayesian Markov Chain Monte Carlo sampling, high-dimensional multivariate models, and Judea Pearl's causal do-calculus.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/statistics.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Statistics | CFS Masterclasses">
    <meta property="og:description" content="The rigorous mathematical science of uncertainty, quantification, and causal deduction: Kolmogorov probability axioms, Central Limit theorems, Maximum Likelihood Estimation, Bayesian Markov Chain Monte Carlo sampling, high-dimensional multivariate models, and Judea Pearl's causal do-calculus.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/statistics.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php" style="color: #76b900; font-weight: 700;">Statistics <span class="univ-badge">Active</span></a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Combinatorics & Probability Axioms to Bayesian MCMC & Structural Causal Inference
    </div>
    <h1>Statistics</h1>
    <p>The rigorous mathematical science of uncertainty, quantification, and causal deduction: Kolmogorov probability axioms, Central Limit theorems, Maximum Likelihood Estimation, Bayesian Markov Chain Monte Carlo sampling, high-dimensional multivariate models, and Judea Pearl's causal do-calculus.</p>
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

<!-- LEVEL 1: CHANCES, COINS, AND DICE -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Chances, Coins, and Dice</div>
            <div class="level-subtitle">Discover how mathematicians count possibilities, predict coin flips, roll dice, and measure certainty in an uncertain world.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>What is Probability?</h3>
                <p>When you flip a fair coin, it has an equal chance of landing on Heads or Tails. Because there are two equally likely outcomes, the chance of Heads is 1 out of 2, or 50%.</p>
                <p>Probability is always a number between 0 and 1. A probability of 0 means something is completely impossible (like rolling a 7 on a standard 6-sided die), while a probability of 1 means it is guaranteed to happen.</p>
                <ul>
                    <li><strong>Favorable Outcomes:</strong> The specific events you are counting or hoping for.</li><li><strong>Sample Space ($S$):</strong> The set of all possible outcomes that could occur.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(A) = \frac{\text{Number of favorable outcomes}}{\text{Total number of possible outcomes}} = \frac{|A|}{|S|}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Counting Possibilities: Permutations & Combinations</h3>
                <p>If you have 3 different shirts and 2 different hats, how many outfits can you make? You multiply $3 \times 2 = 6$ outfits! This is the fundamental counting principle.</p>
                <p>When the order of items matters (like a locker passcode), we call it a permutation. When order doesn't matter (like choosing 3 ice cream flavors in a bowl), we call it a combination.</p>
                <ul>
                    <li><strong>Factorial ($n!$):</strong> Product of all integers down to 1 ($3! = 3 \times 2 \times 1 = 6$).</li><li><strong>Rule of Product:</strong> If event A has $m$ outcomes and B has $n$, together they have $m \times n$ outcomes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$n! = n \times (n-1) \times \dots \times 1, \quad 0! = 1$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>The Law of Averages</h3>
                <p>If you flip a coin 4 times, you might get 4 Heads in a row. Does that mean the coin is broken? No! Short-term streaks happen all the time.</p>
                <p>However, if you flip that coin 1,000 times, the percentage of Heads will get closer and closer to exactly 50%. This is the famous Law of Large Numbers.</p>
                <ul>
                    <li><strong>Short-Term Fluctuation:</strong> Small sample sizes exhibit high random variation.</li><li><strong>Long-Term Convergence:</strong> As trials approach infinity, the sample mean converges to true expected value.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{n \to \infty} \bar{X}_n = \mathbb{E}[X]$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Coin Toss Law of Large Numbers Simulator</div>
            <div class="lab-subtitle">Simulate flipping a fair coin across increasing trials and watch sample proportion converge to 50%.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Number of Coin Flips ($n$)</span><span class="ctrl-val" id="flips_l1_val">100</span></div>
                    <input type="range" class="ctrl-slider" id="flips_l1" min="10" max="2000" step="10" value="100" oninput="document.getElementById('flips_l1_val').innerText = this.value + ''; updateLab_statistics_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Coin True Fairness (%)</span><span class="ctrl-val" id="bias_l1_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="bias_l1" min="40" max="60" step="1" value="50" oninput="document.getElementById('bias_l1_val').innerText = this.value + ''; updateLab_statistics_1();">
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
                <div class="ro-label">Simulated Heads Count</div>
                <div class="ro-val" id="heads_out_l1">51</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Observed Proportion</div>
                <div class="ro-val" id="obs_prop_l1">51.0%</div>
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
        <div class="quiz-q-wrap" id="q-statistics_l1_q1">
            <div class="quiz-q-text">What is the probability of rolling an even number on a standard 6-sided die?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l1_q1', 0)">A) 1/2 (50%)</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l1_q1', 1)">B) 1/6 (16.7%)</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l1_q1', 2)">C) 2/3 (66.7%)</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l1_q1', 3)">D) 1/3 (33.3%)</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-statistics_l1_q2">
            <div class="quiz-q-text">What is the value of $4!$ (4 factorial)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l1_q2', 0)">A) 24</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l1_q2', 1)">B) 10</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l1_q2', 2)">C) 16</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l1_q2', 3)">D) 12</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-statistics_l1_q3">
            <div class="quiz-q-text">What does the Law of Large Numbers state?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l1_q3', 0)">A) As the number of trials increases, the sample average converges to the true expected value</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l1_q3', 1)">B) Larger numbers are always more likely to be drawn than smaller numbers</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l1_q3', 2)">C) Rolling a 6 makes rolling another 6 impossible</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l1_q3', 3)">D) Probabilities always add up to 100</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Junior Probability & Combinatorics Certificate</h4>
            <p>Conferred for foundational competence in probability axioms, sample spaces, permutations, and empirical law of large numbers.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssta1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: DISTRIBUTIONS & MEASURES OF DISPERSION -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Distributions & Measures of Dispersion</div>
            <div class="level-subtitle">Mean, median, mode, variance, standard deviation, Gaussian normal distributions, and discrete Poisson counting.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Variance & Standard Deviation</h3>
                <p>Two datasets can have the exact same mean but look completely different. For example, {50, 50, 50} and {0, 50, 100} both average 50, but the second set has huge variability.</p>
                <p>Variance ($\sigma^2$) measures the average squared deviation of each data point from the mean. Taking its square root yields standard deviation ($\sigma$), which is expressed in the original physical units of measurement.</p>
                <ul>
                    <li><strong>Population Variance ($\sigma^2$):</strong> $\frac{1}{N} \sum (x_i - \mu)^2$.</li><li><strong>Bessel's Correction:</strong> Dividing by $n-1$ for sample variance ($s^2$) to eliminate downward estimation bias.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$s^2 = \frac{1}{n - 1} \sum_{i=1}^n (x_i - \bar{x})^2, \quad s = \sqrt{s^2}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>The Gaussian (Normal) Distribution</h3>
                <p>The normal distribution (bell curve) is ubiquitous in nature, describing human heights, measurement errors, and thermal electronic noise in transistors.</p>
                <p>It is completely defined by two parameters: its center mean ($\mu$) and spread ($\sigma$). The Empirical 68-95-99.7 Rule states that 68.2% of data falls within $\pm 1\sigma$, 95.4% falls within $\pm 2\sigma$, and 99.7% falls within $\pm 3\sigma$.</p>
                <ul>
                    <li><strong>Probability Density Function (PDF):</strong> $f(x) = \frac{1}{\sigma \sqrt{2\pi}} e^{-\frac{1}{2}\left(\frac{x-\mu}{\sigma}\right)^2}$.</li><li><strong>68-95-99.7 Rule:</strong> Percentage of probability mass contained within 1, 2, and 3 standard deviations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(x) = \frac{1}{\sigma\sqrt{2\pi}} \exp\left(-\frac{(x-\mu)^2}{2\sigma^2}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Discrete Distributions: Binomial & Poisson</h3>
                <p>The Binomial distribution models the number of successes in $n$ independent Bernoulli trials with success probability $p$.</p>
                <p>When events occur independently at a known constant average rate $\lambda$ per interval of time or space (like radioactive decays, cosmic ray strikes on a chip, or website visits per second), they follow the Poisson distribution.</p>
                <ul>
                    <li><strong>Binomial PMF:</strong> $P(X=k) = \binom{n}{k} p^k (1-p)^{n-k}$.</li><li><strong>Poisson PMF:</strong> $P(X=k) = \frac{\lambda^k e^{-\lambda}}{k!}$, where mean and variance both equal $\lambda$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(X=k) = \frac{\lambda^k e^{-\lambda}}{k!}, \quad \mathbb{E}[X] = \text{Var}(X) = \lambda$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Gaussian 68-95-99.7 Rule Probability Lab</div>
            <div class="lab-subtitle">Calculate the exact probability mass and integration boundaries for custom $\sigma$ cutoffs.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cutoff Range ($\pm k\sigma$)</span><span class="ctrl-val" id="sigma_cut_l2_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="sigma_cut_l2" min="1.0" max="4.0" step="0.5" value="2.0" oninput="document.getElementById('sigma_cut_l2_val').innerText = this.value + ''; updateLab_statistics_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Distribution Mean ($\mu$)</span><span class="ctrl-val" id="mean_val_l2_val">50</span></div>
                    <input type="range" class="ctrl-slider" id="mean_val_l2" min="0" max="100" step="10" value="50" oninput="document.getElementById('mean_val_l2_val').innerText = this.value + ''; updateLab_statistics_2();">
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
                <div class="ro-label">Enclosed Probability Mass</div>
                <div class="ro-val" id="cov_prob_l2">95.45%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Two-Tailed Outlier Risk</div>
                <div class="ro-val" id="tail_prob_l2">4.55% (1 in 22)</div>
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
        <div class="quiz-q-wrap" id="q-statistics_l2_q1">
            <div class="quiz-q-text">Why do we divide by $n - 1$ instead of $n$ when calculating sample variance $s^2$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l2_q1', 0)">A) Bessel's correction corrects for the downward bias caused by using sample mean instead of population mean</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l2_q1', 1)">B) To make the number easier to divide by hand</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l2_q1', 2)">C) Because one observation is always corrupted by noise</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l2_q1', 3)">D) It is an arbitrary tradition with no mathematical reason</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-statistics_l2_q2">
            <div class="quiz-q-text">In a standard normal distribution, approximately what percentage of observations fall within $\pm 2\sigma$ of the mean?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l2_q2', 0)">A) 95.4%</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l2_q2', 1)">B) 68.3%</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l2_q2', 2)">C) 50.0%</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l2_q2', 3)">D) 99.7%</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-statistics_l2_q3">
            <div class="quiz-q-text">What unique property characterizes the Poisson distribution with parameter $\lambda$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l2_q3', 0)">A) Its mean and variance are exactly equal ($\mathbb{E}[X] = \text{Var}(X) = \lambda$)</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l2_q3', 1)">B) It is always symmetrical around zero</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l2_q3', 2)">C) It can only take negative values</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l2_q3', 3)">D) Its probabilities sum to infinity</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Probability Distributions & Dispersion Analyst</h4>
            <p>Conferred for competence in sample variance, Gaussian probability densities, the empirical 68-95-99.7 rule, and discrete Poisson arrival processes.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssta2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: SAMPLING & THE CENTRAL LIMIT THEOREM -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Sampling & The Central Limit Theorem</div>
            <div class="level-subtitle">Sampling distributions, standard error, Central Limit Theorem (CLT), and Maximum Likelihood Estimation (MLE).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Central Limit Theorem (CLT)</h3>
                <p>The Central Limit Theorem is one of the most astonishing theorems in all of mathematics. It states that if you take independent and identically distributed (i.i.d.) random variables from ANY distribution (uniform, skewed, bimodal) with finite variance, the sum or average of those variables will approach a Gaussian normal distribution as sample size $n$ grows!</p>
                <p>This explains why the bell curve is everywhere: macroscopic physical quantities are sums of billions of microscopic atomic fluctuations.</p>
                <ul>
                    <li><strong>CLT Convergence:</strong> $\frac{\bar{X}_n - \mu}{\sigma / \sqrt{n}} \xrightarrow{d} \mathcal{N}(0, 1)$.</li><li><strong>Sample Size Rule of Thumb:</strong> $n \ge 30$ is often sufficient for practical normality.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sqrt{n}(\bar{X}_n - \mu) \xrightarrow{d} \mathcal{N}(0, \sigma^2)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Point Estimation & Desirable Properties</h3>
                <p>An estimator $\hat{\theta}$ is a rule or formula calculated from sample data to guess an unknown population parameter $\theta$.</p>
                <p>We judge estimators by three mathematical properties: Unbiasedness (expected value equals the true parameter), Consistency (converges to truth in probability as $n \to \infty$), and Efficiency (achieves the minimum possible variance, bounded by the Cramér-Rao lower bound).</p>
                <ul>
                    <li><strong>Unbiased Estimator:</strong> $\text{Bias}(\hat{\theta}) = \mathbb{E}[\hat{\theta}] - \theta = 0$.</li><li><strong>Mean Squared Error:</strong> $\text{MSE}(\hat{\theta}) = \text{Var}(\hat{\theta}) + (\text{Bias}(\hat{\theta}))^2$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MSE}(\hat{\theta}) = \mathbb{E}[(\hat{\theta} - \theta)^2] = \text{Var}(\hat{\theta}) + \text{Bias}^2(\hat{\theta})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Maximum Likelihood Estimation (MLE)</h3>
                <p>How do we derive optimal formulas for parameters? Ronald Fisher created Maximum Likelihood Estimation (MLE). We ask: Which parameter value makes the observed sample data most probable?</p>
                <p>We define the likelihood function $L(\theta) = \prod_{i=1}^n f(x_i \mid \theta)$. In practice, we take the natural logarithm to turn products into sums, obtaining the log-likelihood $\ell(\theta) = \ln L(\theta)$, and find where its derivative equals zero.</p>
                <ul>
                    <li><strong>Log-Likelihood:</strong> $\ell(\theta) = \sum_{i=1}^n \ln f(x_i \mid \theta)$.</li><li><strong>Score Function:</strong> Gradient of the log-likelihood function ($S(\theta) = \nabla_\theta \ell(\theta) = 0$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\hat{\theta}_{\text{MLE}} = \arg\max_\theta \sum_{i=1}^n \ln f(x_i \mid \theta)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Central Limit Theorem Sampling Simulator</div>
            <div class="lab-subtitle">Watch the distribution of sample averages transform into a Gaussian bell curve regardless of underlying uniform distribution.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sample Size ($n$ per average)</span><span class="ctrl-val" id="sample_size_l3_val">30</span></div>
                    <input type="range" class="ctrl-slider" id="sample_size_l3" min="2" max="100" step="2" value="30" oninput="document.getElementById('sample_size_l3_val').innerText = this.value + ''; updateLab_statistics_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Population Std Dev ($\sigma$)</span><span class="ctrl-val" id="se_scale_l3_val">20</span></div>
                    <input type="range" class="ctrl-slider" id="se_scale_l3" min="5" max="50" step="5" value="20" oninput="document.getElementById('se_scale_l3_val').innerText = this.value + ''; updateLab_statistics_3();">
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
                <div class="ro-label">Standard Error of Mean ($SE$)</div>
                <div class="ro-val" id="se_out_l3">3.65</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Normality Approximation</div>
                <div class="ro-val" id="clt_status_l3">High (Gaussian Bell Curve)</div>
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
        <div class="quiz-q-wrap" id="q-statistics_l3_q1">
            <div class="quiz-q-text">What fundamental condition is required for the Central Limit Theorem to hold?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l3_q1', 0)">A) Random variables must be independent and identically distributed with finite variance</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l3_q1', 1)">B) Variables must already follow a Gaussian distribution individually</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l3_q1', 2)">C) Sample size must equal exactly 1,000</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l3_q1', 3)">D) Variables must only take positive integer values</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-statistics_l3_q2">
            <div class="quiz-q-text">Why is the log-likelihood preferred over the raw likelihood function when solving for MLE?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l3_q2', 0)">A) Converting products to sums prevents numerical underflow and makes differentiation mathematically simpler</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l3_q2', 1)">B) The logarithm changes the location of the maximum point</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l3_q2', 2)">C) Calculators cannot multiply numbers</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l3_q2', 3)">D) Likelihood cannot be graphed on a computer screen</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-statistics_l3_q3">
            <div class="quiz-q-text">What is the Cramér-Rao Lower Bound (CRLB)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l3_q3', 0)">A) The theoretical minimum variance that any unbiased estimator can achieve</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l3_q3', 1)">B) The maximum number of outliers permitted in a dataset</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l3_q3', 2)">C) The lowest possible p-value in a clinical trial</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l3_q3', 3)">D) The maximum memory required to calculate an average</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Sampling Theory & Maximum Likelihood Specialist</h4>
            <p>Conferred for mastery of the Central Limit Theorem, standard error scaling, unbiased estimation, and Maximum Likelihood optimization.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssta3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: HYPOTHESIS TESTING: PARAMETRIC & NON-PARAMETRIC -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Hypothesis Testing: Parametric & Non-Parametric</div>
            <div class="level-subtitle">Neyman-Pearson lemma, likelihood ratio tests, chi-square goodness-of-fit, Wilcoxon signed-rank, and statistical power.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The Neyman-Pearson Framework & Power</h3>
                <p>Jerzy Neyman and Egon Pearson formalized statistical decision theory around two competitive states: the null hypothesis $H_0$ and the alternative hypothesis $H_1$.</p>
                <p>Statistical Power ($1 - \beta$) is the probability of correctly rejecting the null hypothesis when $H_1$ is true (avoiding a Type II false negative). Power depends on sample size $n$, effect size $d$ (Cohen's $d$), and significance level $\alpha$.</p>
                <ul>
                    <li><strong>Neyman-Pearson Lemma:</strong> Proves that the Likelihood Ratio Test (LRT) is the most powerful test for simple hypotheses.</li><li><strong>Statistical Power ($1 - \beta$):</strong> Probability of detecting a true effect of specified magnitude.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Lambda(x) = \frac{L(\theta_0 \mid x)}{L(\theta_1 \mid x)} \le k \implies \text{Reject } H_0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Chi-Square Tests for Categorical Counts</h3>
                <p>When data consists of discrete category counts rather than continuous measurements, Pearson's Chi-Square ($\chi^2$) test compares observed frequencies ($O_i$) to expected theoretical frequencies ($E_i$).</p>
                <p>Under $H_0$, the test statistic asymptotically follows a $\chi^2$ distribution with $(r-1)(c-1)$ degrees of freedom. It is widely used for Goodness-of-Fit and Contingency Table Independence testing.</p>
                <ul>
                    <li><strong>Chi-Square Statistic:</strong> $\chi^2 = \sum_{i=1}^k \frac{(O_i - E_i)^2}{E_i}$.</li><li><strong>Contingency Table:</strong> Cross-tabulation matrix assessing independence between two categorical attributes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\chi^2 = \sum_{i=1}^k \frac{(O_i - E_i)^2}{E_i} \sim \chi^2(df)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Non-Parametric Rank Tests</h3>
                <p>Parametric tests (t-tests, ANOVA) assume underlying normal distributions. When data is severely skewed or contains severe outliers, non-parametric rank tests provide robust inference without distributional assumptions.</p>
                <p>The Wilcoxon Signed-Rank test evaluates paired ordinal differences, while the Mann-Whitney U test evaluates whether one distribution is stochastically greater than another by ranking all pooled observations.</p>
                <ul>
                    <li><strong>Mann-Whitney U Test:</strong> Non-parametric counterpart to the two-sample independent t-test.</li><li><strong>Asymptotic Relative Efficiency (ARE):</strong> Non-parametric tests retain ~95% efficiency even if normality actually holds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$U = n_1 n_2 + \frac{n_1(n_1 + 1)}{2} - R_1$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Statistical Power ($1-\beta$) & Sample Size Calculator</div>
            <div class="lab-subtitle">Calculate the statistical power to detect an effect size $d$ given sample size $n$ and false-positive rate $\alpha=0.05$.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Effect Size (Cohen's $d$)</span><span class="ctrl-val" id="effect_d_l4_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="effect_d_l4" min="0.2" max="1.0" step="0.1" value="0.5" oninput="document.getElementById('effect_d_l4_val').innerText = this.value + ''; updateLab_statistics_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sample Size per Group ($n$)</span><span class="ctrl-val" id="power_n_l4_val">64</span></div>
                    <input type="range" class="ctrl-slider" id="power_n_l4" min="20" max="200" step="10" value="64" oninput="document.getElementById('power_n_l4_val').innerText = this.value + ''; updateLab_statistics_4();">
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
                <div class="ro-label">Statistical Power ($1 - \beta$)</div>
                <div class="ro-val" id="power_out_l4">80.4%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Type II Error Risk ($\beta$)</div>
                <div class="ro-val" id="beta_out_l4">19.6%</div>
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
        <div class="quiz-q-wrap" id="q-statistics_l4_q1">
            <div class="quiz-q-text">What does the Neyman-Pearson Lemma prove regarding the Likelihood Ratio Test?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l4_q1', 0)">A) It is the uniformly most powerful (UMP) test for a given significance level $\alpha$ between two simple hypotheses</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l4_q1', 1)">B) It eliminates all Type I errors completely</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l4_q1', 2)">C) It works without requiring any data points</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l4_q1', 3)">D) It proves all alternative hypotheses are true</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-statistics_l4_q2">
            <div class="quiz-q-text">When should a non-parametric test like Mann-Whitney U be chosen over a two-sample Student's t-test?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l4_q2', 0)">A) When the data violates normality assumptions or contains severe non-linear outliers and ordinal ranks</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l4_q2', 1)">B) When the dataset has more than 10 million rows</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l4_q2', 2)">C) When computing resources are unavailable</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l4_q2', 3)">D) When the p-value must be exactly 0.05</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-statistics_l4_q3">
            <div class="quiz-q-text">What is the industry convention for minimum acceptable statistical power ($1-\beta$) in experiment design?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l4_q3', 0)">A) 80% (0.80)</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l4_q3', 1)">B) 10% (0.10)</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l4_q3', 2)">C) 50% (0.50)</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l4_q3', 3)">D) 99.99% (0.9999)</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Mathematical Hypothesis Testing & Experimental Power Engineer</h4>
            <p>Conferred for proficiency in Neyman-Pearson likelihood ratio testing, Chi-Square contingency tables, non-parametric rank tests, and power calculations.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssta4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: BAYESIAN INFERENCE & MCMC COMPUTATION -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Bayesian Inference & MCMC Computation</div>
            <div class="level-subtitle">Prior to posterior updating, conjugate priors, Beta-Binomial models, Markov Chain Monte Carlo, Metropolis-Hastings, and Gibbs sampling.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Bayes' Theorem & Conjugate Pointers</h3>
                <p>Frequentist statistics treats parameters as fixed unknown constants and data as random. Bayesian statistics treats observed data as fixed and parameters $\theta$ as random variables described by probability distributions.</p>
                <p>Bayes' theorem updates our prior belief $p(\theta)$ in light of new evidence $p(X \mid \theta)$ to produce the posterior distribution $p(\theta \mid X) \propto p(X \mid \theta) p(\theta)$. When prior and posterior belong to the same probability family, the prior is called conjugate (e.g. Beta-Binomial, Normal-Normal).</p>
                <ul>
                    <li><strong>Posterior Distribution:</strong> $p(\theta \mid X) = \frac{p(X \mid \theta) p(\theta)}{\int p(X \mid \theta') p(\theta') d\theta'}$.</li><li><strong>Credible Interval:</strong> An interval $[a, b]$ containing the parameter with exact subjective probability (e.g. $P(\theta \in [a, b] \mid X) = 0.95$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$p(\theta \mid X) = \frac{p(X \mid \theta) p(\theta)}{p(X)} = \frac{p(X \mid \theta) p(\theta)}{\int_\Theta p(X \mid \theta') p(\theta') d\theta'}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Markov Chain Monte Carlo (MCMC)</h3>
                <p>In multi-parameter models, computing the marginal likelihood evidence integral $p(X) = \int p(X \mid \theta) p(\theta) d\theta$ is analytically impossible. MCMC bypasses this normalization denominator by drawing samples directly from the unnormalized posterior.</p>
                <p>A Markov chain is designed whose stationary equilibrium distribution is exactly the target posterior distribution $p(\theta \mid X)$.</p>
                <ul>
                    <li><strong>Stationary Distribution:</strong> The equilibrium probability distribution preserved by Markov transition kernel.</li><li><strong>Burn-In Period:</strong> Initial iterations discarded while the Markov chain travels from starting state to target distribution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\pi(\theta) T(\theta \to \theta') = \pi(\theta') T(\theta' \to \theta) \quad (\text{Detailed Balance})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Metropolis-Hastings & Gibbs Sampling</h3>
                <p>The Metropolis-Hastings algorithm proposes candidate state $\theta^*$ from proposal $q(\theta^* \mid \theta)$ and accepts it with probability $\alpha = \min\left(1, \frac{p(X \mid \theta^*)p(\theta^*) q(\theta \mid \theta^*)}{p(X \mid \theta)p(\theta) q(\theta^* \mid \theta)}\right)$.</p>
                <p>Gibbs sampling is a special case: when conditional distributions $p(\theta_i \mid \theta_{-i}, X)$ are known, each parameter is sampled sequentially from its exact conditional, yielding an acceptance probability of identically 1.</p>
                <ul>
                    <li><strong>Acceptance Probability ($\alpha$):</strong> Decides whether to step to candidate state or stay at current state.</li><li><strong>Hamiltonian Monte Carlo (HMC):</strong> Uses gradient physics to propose distant states with high acceptance rates (implemented in Stan/PyMC).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\alpha(\theta, \theta^*) = \min\left(1, \frac{p(\theta^* \mid X) q(\theta \mid \theta^*)}{p(\theta \mid X) q(\theta^* \mid \theta)}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Beta-Binomial Bayesian Updating Lab</div>
            <div class="lab-subtitle">Observe how prior beliefs (Beta distribution $\alpha, \beta$) combine with observed coin flip successes to form the posterior mean.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Prior Successes ($\alpha$)</span><span class="ctrl-val" id="prior_alpha_l5_val">2</span></div>
                    <input type="range" class="ctrl-slider" id="prior_alpha_l5" min="1" max="20" step="1" value="2" oninput="document.getElementById('prior_alpha_l5_val').innerText = this.value + ''; updateLab_statistics_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Prior Failures ($\beta$)</span><span class="ctrl-val" id="prior_beta_l5_val">2</span></div>
                    <input type="range" class="ctrl-slider" id="prior_beta_l5" min="1" max="20" step="1" value="2" oninput="document.getElementById('prior_beta_l5_val').innerText = this.value + ''; updateLab_statistics_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Observed New Heads ($k$)</span><span class="ctrl-val" id="obs_succ_l5_val">16</span></div>
                    <input type="range" class="ctrl-slider" id="obs_succ_l5" min="0" max="50" step="2" value="16" oninput="document.getElementById('obs_succ_l5_val').innerText = this.value + ''; updateLab_statistics_5();">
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
                <div class="ro-label">Posterior Mean Estimate</div>
                <div class="ro-val" id="post_mean_l5">0.581</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Bayesian 95% Credible Bounds</div>
                <div class="ro-val" id="cert_interp_l5">[0.39, 0.76]</div>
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
        <div class="quiz-q-wrap" id="q-statistics_l5_q1">
            <div class="quiz-q-text">What is the core philosophical difference between Bayesian and Frequentist statistics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l5_q1', 0)">A) Frequentists view parameters as fixed constants; Bayesians model parameters as probability distributions reflecting state of knowledge</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l5_q1', 1)">B) Bayesians do not use mathematics</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l5_q1', 2)">C) Frequentists believe probability cannot be calculated</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l5_q1', 3)">D) There is no difference</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-statistics_l5_q2">
            <div class="quiz-q-text">Why is Markov Chain Monte Carlo (MCMC) necessary in high-dimensional Bayesian models?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l5_q2', 0)">A) The marginal likelihood denominator integral is analytically intractable in high dimensions</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l5_q2', 1)">B) Computers cannot add more than two numbers</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l5_q2', 2)">C) MCMC guarantees a p-value less than 0.05</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l5_q2', 3)">D) To convert data into binary code</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-statistics_l5_q3">
            <div class="quiz-q-text">What condition must a transition kernel satisfy to ensure the Markov chain has the target posterior as its stationary distribution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l5_q3', 0)">A) Detailed Balance (Reversibility)</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l5_q3', 1)">B) Zero variance</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l5_q3', 2)">C) Uniform random step size</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l5_q3', 3)">D) Zero acceptance rate</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Bayesian Computational Statistics & MCMC Specialist</h4>
            <p>Conferred for mastery of conjugate priors, posterior density derivation, MCMC convergence diagnostics, Metropolis-Hastings, and Gibbs sampling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssta5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: MULTIVARIATE ANALYSIS & TIME SERIES MODELING -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Multivariate Analysis & Time Series Modeling</div>
            <div class="level-subtitle">Covariance matrices, Mahalanobis distance, multivariate Gaussian geometry, ARIMA, GARCH volatility, and spectral analysis.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Multivariate Normal & Mahalanobis Distance</h3>
                <p>When modeling $p$ correlated variables simultaneously, the scalar variance is replaced by a $p \times p$ symmetric positive semi-definite Covariance Matrix $\Sigma$.</p>
                <p>Standard Euclidean distance fails because it ignores variable correlations and differing scales. Mahalanobis distance measures distance between a point $\mathbf{x}$ and mean $\boldsymbol{\mu}$ in standard deviation units along principal covariance axes.</p>
                <ul>
                    <li><strong>Covariance Matrix:</strong> $\Sigma = \mathbb{E}[(\mathbf{X} - \boldsymbol{\mu})(\mathbf{X} - \boldsymbol{\mu})^T]$.</li><li><strong>Mahalanobis Distance:</strong> $D_M(\mathbf{x}) = \sqrt{(\mathbf{x} - \boldsymbol{\mu})^T \Sigma^{-1} (\mathbf{x} - \boldsymbol{\mu})}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(\mathbf{x}) = \frac{1}{(2\pi)^{p/2} |\Sigma|^{1/2}} \exp\left(-\frac{1}{2}(\mathbf{x} - \boldsymbol{\mu})^T \Sigma^{-1} (\mathbf{x} - \boldsymbol{\mu})\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Stationary Time Series & ARIMA Models</h3>
                <p>Time series data violates independence assumptions because sequential observations exhibit temporal autocorrelation. Weak (covariance) stationarity requires constant mean, constant variance, and autocovariance that depends solely on time lag $k$.</p>
                <p>AutoRegressive Integrated Moving Average (ARIMA($p, d, q$)) models difference non-stationary series $d$ times, combining $p$ autoregressive lags with $q$ lagged moving-average white noise forecast errors.</p>
                <ul>
                    <li><strong>Autocorrelation Function (ACF):</strong> Correlation between $X_t$ and $X_{t-k}$.</li><li><strong>Dickey-Fuller Test:</strong> Tests for presence of a unit root (non-stationarity).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\left(1 - \sum_{i=1}^p \phi_i L^i\right) (1 - L)^d X_t = \left(1 + \sum_{j=1}^q \theta_j L^j\right) \epsilon_t$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Heteroskedasticity & GARCH Volatility</h3>
                <p>In financial time series and high-speed telemetry, variance is not constant over time: tranquil periods alternate with bursts of high volatility (volatility clustering).</p>
                <p>Engle and Bollerslev introduced Generalized AutoRegressive Conditional Heteroskedasticity (GARCH($p, q$)), modeling conditional variance $\sigma_t^2$ as a dynamic linear combination of past squared residuals and past variances.</p>
                <ul>
                    <li><strong>ARCH Effect:</strong> Autoregressive conditional variance driven by shocks.</li><li><strong>GARCH(1,1):</strong> $\sigma_t^2 = \omega + \alpha \epsilon_{t-1}^2 + \beta \sigma_{t-1}^2$ (stationary if $\alpha + \beta &lt; 1$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_t^2 = \omega + \sum_{i=1}^q \alpha_i \epsilon_{t-i}^2 + \sum_{j=1}^p \beta_j \sigma_{t-j}^2$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Mahalanobis Distance & Multivariable Anomaly Lab</div>
            <div class="lab-subtitle">Calculate Mahalanobis distance across correlated 2D variables to identify anomalies undetectable by Euclidean distance.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Feature Correlation ($
ho$)</span><span class="ctrl-val" id="cov_rho_l6_val">0.8</span></div>
                    <input type="range" class="ctrl-slider" id="cov_rho_l6" min="0.0" max="0.95" step="0.05" value="0.8" oninput="document.getElementById('cov_rho_l6_val').innerText = this.value + ''; updateLab_statistics_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Observation Coordinate X1</span><span class="ctrl-val" id="pt_x_l6_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="pt_x_l6" min="1.0" max="5.0" step="0.5" value="3.0" oninput="document.getElementById('pt_x_l6_val').innerText = this.value + ''; updateLab_statistics_6();">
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
                <div class="ro-label">Mahalanobis Distance ($D_M$)</div>
                <div class="ro-val" id="mahal_out_l6">4.22</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Anomaly Status ($\chi^2_{p=2}$)</div>
                <div class="ro-val" id="anomaly_l6">Statistical Outlier (p < 0.01)</div>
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
        <div class="quiz-q-wrap" id="q-statistics_l6_q1">
            <div class="quiz-q-text">Why is Mahalanobis distance preferred over Euclidean distance for multivariate outlier detection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l6_q1', 0)">A) It accounts for variance scaling and covariance correlation structure between dimensions</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l6_q1', 1)">B) It only operates in 1 dimension</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l6_q1', 2)">C) It eliminates all negative numbers</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l6_q1', 3)">D) It does not require matrix inversion</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-statistics_l6_q2">
            <div class="quiz-q-text">What condition defines weak (covariance) stationarity in a time series?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l6_q2', 0)">A) Constant mean, constant variance, and autocovariance that depends only on lag interval</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l6_q2', 1)">B) Zero variance across all observations</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l6_q2', 2)">C) Strict linear growth over time</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l6_q2', 3)">D) The series must be identical to a sine wave</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-statistics_l6_q3">
            <div class="quiz-q-text">In a GARCH(1,1) volatility model $\sigma_t^2 = \omega + \alpha \epsilon_{t-1}^2 + \beta \sigma_{t-1}^2$, what condition ensures covariance stationarity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l6_q3', 0)">A) $\alpha + \beta &lt; 1$</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l6_q3', 1)">B) $\alpha + \beta = 0$</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l6_q3', 2)">C) $\omega = 1$</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l6_q3', 3)">D) $\alpha = \beta$</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Multivariate Analysis & Time Series Scientist</h4>
            <p>Conferred for advanced research mastery of multivariate Gaussian geometry, Mahalanobis distances, ARIMA forecasting, and GARCH volatility modeling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssta6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: HIGH-DIMENSIONAL STATISTICS & CAUSAL INFERENCE -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Industry Fellow</div>
            <div class="level-title">High-Dimensional Statistics & Causal Inference</div>
            <div class="level-subtitle">Curse of dimensionality, random matrix theory, Shannon mutual information, Judea Pearl's do-calculus, DAGs, and counterfactuals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>High-Dimensionality & Marchenko-Pastur Law</h3>
                <p>When dimension $p$ grows proportionally with sample size $n$ ($p/n \to \gamma \in (0, \infty)$), classical asymptotic statistics completely breaks down. The sample covariance matrix eigenvalues no longer converge to population values.</p>
                <p>Random Matrix Theory and the Marchenko-Pastur law describe the asymptotic spectral distribution of singular values, allowing statisticians to filter true signal eigenvalues from pure high-dimensional noise bulk.</p>
                <ul>
                    <li><strong>Marchenko-Pastur Law:</strong> Bounds the spectral support of noise eigenvalues between $\lambda_\pm = \sigma^2(1 \pm \sqrt{\gamma})^2$.</li><li><strong>Curse of Dimensionality:</strong> High-dimensional unit spheres concentrate all their volume in an infinitely thin shell near the surface.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda_{\pm} = \sigma^2 \left(1 \pm \sqrt{\gamma}\right)^2, \quad \gamma = \frac{p}{n}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Information Theory & Entropy</h3>
                <p>Claude Shannon founded information theory by quantifying uncertainty with Shannon Entropy: $H(X) = -\sum p(x) \log_2 p(x)$. Entropy measures the minimum expected number of bits required to encode outcomes.</p>
                <p>Mutual Information $I(X; Y) = H(X) - H(X \mid Y)$ measures non-linear statistical dependence between variables without assuming linear correlation, providing the foundational metric for modern feature selection and deep neural bottlenecks.</p>
                <ul>
                    <li><strong>Kullback-Leibler (KL) Divergence:</strong> Non-symmetric measure of information loss when approximating true distribution $P$ with $Q$.</li><li><strong>Information Bottleneck Principle:</strong> $\min_{\hat{X}} [I(X; \hat{X}) - \beta I(\hat{X}; Y)]$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I(X; Y) = \sum_{x \in \mathcal{X}} \sum_{y \in \mathcal{Y}} p(x, y) \log_2 \frac{p(x, y)}{p(x)p(y)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Causal Inference & Judea Pearl's Do-Calculus</h3>
                <p>Observational data can never distinguish correlation from causation without structural assumptions. Judea Pearl developed the Structural Causal Model (SCM) and Directed Acyclic Graph (DAG) framework to elevate statistics to causality.</p>
                <p>The $do$-operator, $P(Y \mid do(X = x))$, represents an active physical intervention rather than passive observation. The Backdoor Criterion and Pearl's 3 rules of $do$-calculus prove when causal effects can be identified purely from non-interventional observational data.</p>
                <ul>
                    <li><strong>Backdoor Criterion:</strong> De-confounding an observational study by conditioning on a set of variables blocking all backdoor paths.</li><li><strong>Counterfactual Equation:</strong> $Y_x(u) = Y_{M_x}(u)$ (evaluating what would have occurred had an alternative action been taken).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(Y \mid do(X = x)) = \sum_z P(Y \mid X = x, Z = z) P(Z = z) \quad (\text{Backdoor Adjustment})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Marchenko-Pastur Spectral Noise Threshold Lab</div>
            <div class="lab-subtitle">Calculate upper eigenvalue noise boundaries $\lambda_+$ to isolate genuine signals from random matrix noise.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dimension Features ($p$)</span><span class="ctrl-val" id="dim_p_l7_val">500</span></div>
                    <input type="range" class="ctrl-slider" id="dim_p_l7" min="100" max="2000" step="100" value="500" oninput="document.getElementById('dim_p_l7_val').innerText = this.value + ''; updateLab_statistics_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Observations ($n$)</span><span class="ctrl-val" id="sample_n_l7_val">1000</span></div>
                    <input type="range" class="ctrl-slider" id="sample_n_l7" min="200" max="2000" step="100" value="1000" oninput="document.getElementById('sample_n_l7_val').innerText = this.value + ''; updateLab_statistics_7();">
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
                <div class="ro-label">Upper Noise Eigenvalue ($\lambda_+$)</div>
                <div class="ro-val" id="noise_bound_l7">2.91</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Aspect Ratio ($\gamma = p/n$)</div>
                <div class="ro-val" id="gamma_ratio_l7">0.50</div>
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
        <div class="quiz-q-wrap" id="q-statistics_l7_q1">
            <div class="quiz-q-text">What does Judea Pearl's $do(X = x)$ operator mathematically represent?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l7_q1', 0)">A) An active physical intervention setting variable $X$ to $x$, severing incoming causal arrows to $X$</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l7_q1', 1)">B) A passive conditional probability filter $P(Y \mid X = x)$</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l7_q1', 2)">C) A matrix inversion operator</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l7_q1', 3)">D) A method to delete missing database entries</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-statistics_l7_q2">
            <div class="quiz-q-text">What does the Marchenko-Pastur law in Random Matrix Theory describe?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l7_q2', 0)">A) The asymptotic spectral density of eigenvalues for sample covariance matrices with high dimension-to-sample ratios</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l7_q2', 1)">B) The probability of winning a lottery ticket</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l7_q2', 2)">C) The fastest sorting algorithm in computer science</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l7_q2', 3)">D) The thermal noise inside an optical sensor</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-statistics_l7_q3">
            <div class="quiz-q-text">Why is Shannon Mutual Information $I(X; Y)$ superior to Pearson correlation for measuring variable dependency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('statistics_l7_q3', 0)">A) Mutual Information captures all non-linear and non-monotonic dependencies, whereas Pearson correlation only measures linear relationships</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l7_q3', 1)">B) It always equals zero</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l7_q3', 2)">C) It only works on binary data</button>                <button class="quiz-option" onclick="checkQuiz('statistics_l7_q3', 3)">D) It is always cheaper to compute</button>
            </div>
            <div class="quiz-explanation" id="exp-statistics_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Mathematical Statistics & Causal Inference Fellow</h4>
            <p>Conferred for lifetime visionary contributions to mathematical probability, high-dimensional random matrix theory, information entropy, and structural causal do-calculus.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfssta7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Mathematical Statistics & Causal Inference Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-STA-L1-00000000-VERIFIED</div>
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
    "statistics_l1_q1": {
        "correct": 0,
        "exp": "The even outcomes are {2, 4, 6} (3 outcomes) out of {1, 2, 3, 4, 5, 6} (6 outcomes). $3/6 = 1/2$."
    },
    "statistics_l1_q2": {
        "correct": 0,
        "exp": "$4! = 4 \times 3 \times 2 \times 1 = 24$."
    },
    "statistics_l1_q3": {
        "correct": 0,
        "exp": "The Law of Large Numbers guarantees that empirical sample averages converge to theoretical expected values as sample size grows large."
    },
    "statistics_l2_q1": {
        "correct": 0,
        "exp": "Bessel's correction compensates for the fact that sample observations are on average closer to their sample mean than to the true population mean, making $s^2$ an unbiased estimator."
    },
    "statistics_l2_q2": {
        "correct": 0,
        "exp": "The 68-95-99.7 empirical rule dictates that ~95.45% of data falls within 2 standard deviations."
    },
    "statistics_l2_q3": {
        "correct": 0,
        "exp": "For a Poisson distribution, both the expectation and the variance are equal to the arrival rate parameter $\\lambda$."
    },
    "statistics_l3_q1": {
        "correct": 0,
        "exp": "The classical Lindeberg-L\u00e9vy CLT requires independent, identically distributed (i.i.d.) variables with finite mean and finite variance."
    },
    "statistics_l3_q2": {
        "correct": 0,
        "exp": "Taking the logarithm monotonically transforms products into sums without shifting the maximum, simplifying calculus and preventing floating-point underflow."
    },
    "statistics_l3_q3": {
        "correct": 0,
        "exp": "The Cram\u00e9r-Rao bound states that the variance of any unbiased estimator is at least the reciprocal of the Fisher Information: $\\text{Var}(\\hat{\\theta}) \\ge 1 / I(\\theta)$."
    },
    "statistics_l4_q1": {
        "correct": 0,
        "exp": "The Neyman-Pearson lemma states that the likelihood ratio test achieves the highest possible power ($1-\\beta$) for a specified false-alarm rate $\\alpha$."
    },
    "statistics_l4_q2": {
        "correct": 0,
        "exp": "Mann-Whitney U relies on ranks rather than raw values, making it robust against severe skew, non-normality, and outliers."
    },
    "statistics_l4_q3": {
        "correct": 0,
        "exp": "In scientific and industrial A/B testing, 80% power (a $\\beta=0.20$ Type II error risk) is the widely accepted gold standard."
    },
    "statistics_l5_q1": {
        "correct": 0,
        "exp": "Bayesian inference assigns probability distributions directly to model parameters, updating them via Bayes' theorem as data arrives."
    },
    "statistics_l5_q2": {
        "correct": 0,
        "exp": "MCMC draws representative samples from the posterior without requiring evaluation of the high-dimensional normalizing evidence integral."
    },
    "statistics_l5_q3": {
        "correct": 0,
        "exp": "Detailed balance $\\pi(\\theta) T(\\theta \\to \\theta') = \\pi(\\theta') T(\\theta' \\to \\theta)$ guarantees that the stationary distribution matches the target distribution."
    },
    "statistics_l6_q1": {
        "correct": 0,
        "exp": "Mahalanobis distance scales each dimension by its variance and rotates coordinates to eliminate correlations via the inverse covariance matrix $\\Sigma^{-1}$."
    },
    "statistics_l6_q2": {
        "correct": 0,
        "exp": "Weak stationarity requires time-invariant mean and variance, with covariance between $X_t$ and $X_{t-k}$ depending strictly on lag $k$."
    },
    "statistics_l6_q3": {
        "correct": 0,
        "exp": "The sum $\\alpha + \\beta$ measures volatility persistence; it must be strictly less than 1 for the unconditional variance to remain finite and stationary."
    },
    "statistics_l7_q1": {
        "correct": 0,
        "exp": "The $do$-operator simulates an experimental intervention by holding $X$ fixed and removing incoming causal arrows from parents in the DAG."
    },
    "statistics_l7_q2": {
        "correct": 0,
        "exp": "The Marchenko-Pastur law specifies the exact distribution and bounds of sample covariance eigenvalues generated purely by random Gaussian noise."
    },
    "statistics_l7_q3": {
        "correct": 0,
        "exp": "Mutual information is zero if and only if variables are strictly statistically independent, capturing non-linear and complex manifold interactions."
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
        "title": "Junior Probability & Combinatorics Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for foundational competence in probability axioms, sample spaces, permutations, and empirical law of large numbers."
    },
    "2": {
        "title": "Probability Distributions & Dispersion Analyst",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for competence in sample variance, Gaussian probability densities, the empirical 68-95-99.7 rule, and discrete Poisson arrival processes."
    },
    "3": {
        "title": "Sampling Theory & Maximum Likelihood Specialist",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of the Central Limit Theorem, standard error scaling, unbiased estimation, and Maximum Likelihood optimization."
    },
    "4": {
        "title": "Mathematical Hypothesis Testing & Experimental Power Engineer",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for proficiency in Neyman-Pearson likelihood ratio testing, Chi-Square contingency tables, non-parametric rank tests, and power calculations."
    },
    "5": {
        "title": "Bayesian Computational Statistics & MCMC Specialist",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of conjugate priors, posterior density derivation, MCMC convergence diagnostics, Metropolis-Hastings, and Gibbs sampling."
    },
    "6": {
        "title": "Multivariate Analysis & Time Series Scientist",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for advanced research mastery of multivariate Gaussian geometry, Mahalanobis distances, ARIMA forecasting, and GARCH volatility modeling."
    },
    "7": {
        "title": "Distinguished Mathematical Statistics & Causal Inference Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime visionary contributions to mathematical probability, high-dimensional random matrix theory, information entropy, and structural causal do-calculus."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfssta' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-STA-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_statistics_1() {

                        const n = parseFloat(document.getElementById('flips_l1').value);
                        const p = parseFloat(document.getElementById('bias_l1').value) / 100;
                        // Simulated normal approximation of binomial
                        const mean = n * p;
                        const sd = Math.sqrt(n * p * (1 - p));
                        const rand_norm = (Math.random() - 0.5) * 1.5;
                        const heads = Math.round(Math.max(0, Math.min(n, mean + rand_norm * sd)));
                        const prop = ((heads / n) * 100).toFixed(1);
                        document.getElementById('heads_out_l1').textContent = heads.toLocaleString();
                        document.getElementById('obs_prop_l1').textContent = prop + '%';
                    
}
function updateLab_statistics_2() {

                        const k = parseFloat(document.getElementById('sigma_cut_l2').value);
                        let mass = 0;
                        if (k === 1.0) mass = 68.27;
                        else if (k === 1.5) mass = 86.64;
                        else if (k === 2.0) mass = 95.45;
                        else if (k === 2.5) mass = 98.76;
                        else if (k === 3.0) mass = 99.73;
                        else if (k === 3.5) mass = 99.95;
                        else mass = 99.99;
                        const tail = (100 - mass).toFixed(2);
                        document.getElementById('cov_prob_l2').textContent = mass.toFixed(2) + '%';
                        document.getElementById('tail_prob_l2').textContent = tail + '%';
                    
}
function updateLab_statistics_3() {

                        const n = parseFloat(document.getElementById('sample_size_l3').value);
                        const s = parseFloat(document.getElementById('se_scale_l3').value);
                        const se = (s / Math.sqrt(n)).toFixed(2);
                        let status = 'Moderate Skew';
                        if (n >= 30) status = 'High (Gaussian Bell Curve Active)';
                        else if (n >= 10) status = 'Emerging Bell Shape';
                        document.getElementById('se_out_l3').textContent = se;
                        document.getElementById('clt_status_l3').textContent = status;
                    
}
function updateLab_statistics_4() {

                        const d = parseFloat(document.getElementById('effect_d_l4').value);
                        const n = parseFloat(document.getElementById('power_n_l4').value);
                        // Approximate power calculation for two-sample t-test at alpha=0.05 (z_crit=1.96)
                        const z_noncentral = d * Math.sqrt(n / 2) - 1.96;
                        // Phi approximation
                        let power = 0.5 * (1.0 + Math.tanh(z_noncentral * 0.797885));
                        power = Math.max(0.05, Math.min(0.999, power));
                        const power_pct = (power * 100).toFixed(1);
                        const beta_pct = (100 - power_pct).toFixed(1);
                        document.getElementById('power_out_l4').textContent = power_pct + '%';
                        document.getElementById('beta_out_l4').textContent = beta_pct + '%';
                    
}
function updateLab_statistics_5() {

                        const a = parseFloat(document.getElementById('prior_alpha_l5').value);
                        const b = parseFloat(document.getElementById('prior_beta_l5').value);
                        const k = parseFloat(document.getElementById('obs_succ_l5').value);
                        const total_obs = 30; // 30 new flips
                        const a_post = a + k;
                        const b_post = b + (total_obs - k);
                        const post_mean = (a_post / (a_post + b_post)).toFixed(3);
                        const post_var = Math.sqrt((a_post * b_post) / (Math.pow(a_post + b_post, 2) * (a_post + b_post + 1)));
                        const lower = Math.max(0, (post_mean - 1.96 * post_var)).toFixed(2);
                        const upper = Math.min(1, (parseFloat(post_mean) + 1.96 * post_var)).toFixed(2);
                        document.getElementById('post_mean_l5').textContent = post_mean;
                        document.getElementById('cert_interp_l5').textContent = '[' + lower + ', ' + upper + ']';
                    
}
function updateLab_statistics_6() {

                        const rho = parseFloat(document.getElementById('cov_rho_l6').value);
                        const x = parseFloat(document.getElementById('pt_x_l6').value);
                        const y = -1.0; // opposite of positive correlation
                        // Covariance matrix inverse for standardized variables:
                        // det = 1 - rho^2; inv = [1, -rho; -rho, 1] / det
                        const det = 1 - rho * rho;
                        const d2 = (x * x - 2 * rho * x * y + y * y) / det;
                        const dm = Math.sqrt(d2).toFixed(2);
                        let status = 'Normal Cluster Point';
                        if (dm > 3.03) status = 'Significant Multivariate Outlier (p < 0.05)';
                        if (dm > 3.72) status = 'Extreme Multivariate Anomaly (p < 0.01)';
                        document.getElementById('mahal_out_l6').textContent = dm;
                        document.getElementById('anomaly_l6').textContent = status;
                    
}
function updateLab_statistics_7() {

                        const p = parseFloat(document.getElementById('dim_p_l7').value);
                        const n = parseFloat(document.getElementById('sample_n_l7').value);
                        const gamma = p / n;
                        const lambda_plus = Math.pow(1 + Math.sqrt(gamma), 2).toFixed(2);
                        document.getElementById('gamma_ratio_l7').textContent = gamma.toFixed(2);
                        document.getElementById('noise_bound_l7').textContent = lambda_plus + ' σ²';
                    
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
    updateLab_statistics_1();
    updateLab_statistics_2();
    updateLab_statistics_3();
    updateLab_statistics_4();
    updateLab_statistics_5();
    updateLab_statistics_6();
    updateLab_statistics_7();
    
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
