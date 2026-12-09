<?php
// CFS Analytical Chemistry
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Analytical Chemistry | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Analytical Chemistry: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Analytical chemistry identifies substances and measures their amounts. Qualitative (what is present) and Quantitative (how much). Sampling, calibration, separation, detection, quantification, validation, LOD, LOQ.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/chemistryanalytical.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Analytical Chemistry | CFS Masterclasses">
    <meta property="og:description" content="Analytical chemistry identifies substances and measures their amounts. Qualitative (what is present) and Quantitative (how much). Sampling, calibration, separation, detection, quantification, validation, LOD, LOQ.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/chemistryanalytical.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/chemistryanalytical.php" style="color: #76b900; font-weight: 700;">Analytical Chemistry <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Qualitative & Quantitative Measurement
    </div>
    <h1>Analytical Chemistry</h1>
    <p>Analytical chemistry identifies substances and measures their amounts. Qualitative (what is present) and Quantitative (how much). Sampling, calibration, separation, detection, quantification, validation, LOD, LOQ.</p>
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

<!-- LEVEL 1: QUALITATIVE VS QUANTITATIVE CHEMICAL ANALYSIS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Qualitative vs Quantitative Chemical Analysis (Tier 1)</div>
            <div class="level-subtitle">Determining molecular/elemental identity versus precise molar/mass concentration.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Fundamental Chemistry of Qualitative vs Quantitative Chemical Analysis</h3>
                <p>Qualitative chemical analysis determines what substances are present in a sample without necessarily quantifying how much, while quantitative analysis determines the precise amount or concentration of a specific known substance within that sample.</p>
                <p>These two analysis types often work together in practice, since a qualitative screening step typically identifies which specific analytes are present before a subsequent quantitative method is selected and applied to measure each identified analyte's actual concentration.</p>
                <ul>
                    <li>Presence-Only Qualitative Determination: Determining what substances are present without necessarily quantifying amount.</li><li>Precise-Amount Quantitative Determination: Determining the precise amount or concentration of a specific known substance.</li><li>Sequential Working Relationship: Working together with qualitative screening preceding quantitative measurement.</li><li>Identify-Then-Measure Workflow: Identifying analytes qualitatively before selecting a quantitative method to measure them.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualitative: } X \text{ present?} \quad \text{Quantitative: } [X] = ? \text{ (distinction between analysis types)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Qualitative vs Quantitative Chemical Analysis</h3>
                <p>Quantitatively distinguishing which analysis type a specific analytical method provides means examining whether its output is a binary presence/absence result or a numerical concentration value, since this output type directly determines the method's classification.</p>
                <p>Verifying a quantitative method's reported concentration value means confirming it was generated through an appropriate calibration procedure relating instrument signal to known concentration, rather than merely inferred qualitatively from signal presence alone.</p>
                <ul>
                    <li>Output-Type Examination: Examining whether a method's output is binary presence/absence or numerical concentration.</li><li>Direct Classification Determination: Determining classification directly from this output type.</li><li>Calibration-Procedure Confirmation: Confirming the value was generated through an appropriate calibration procedure.</li><li>Inference-vs-Measurement Distinction: Distinguishing calibrated measurement from mere qualitative inference.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Signal} \to \text{Calibration curve} \to [X]_{\text{quantitative}} \text{ (quantitative method calibration-based output)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Qualitative vs Quantitative Chemical Analysis</h3>
                <p>Semiconductor process contamination screening uses qualitative analysis to first identify which specific contaminant species are present on a wafer surface or in a process chemical, before quantitative methods measure the actual contamination level against specification.</p>
                <p>Foundry analytical laboratories apply this qualitative-then-quantitative workflow routinely during both process troubleshooting and routine quality control, since identifying an unknown contaminant correctly is a prerequisite for selecting the appropriate quantitative method to measure it.</p>
                <ul>
                    <li>Contaminant-Identification Screening: Using qualitative analysis to first identify specific contaminant species present.</li><li>Specification-Comparison Quantification: Quantitative methods measuring actual contamination level against specification.</li><li>Routine Workflow Application: Applying this workflow routinely during troubleshooting and quality control.</li><li>Prerequisite Identification Step: Requiring correct qualitative identification as a prerequisite for quantitative method selection.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wafer contaminant: qualitative ID} \to \text{quantitative measurement vs. specification (foundry QC workflow)}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Analytical Calibration & LOD/LOQ Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Chemical identification, quantitative calibration, separation methods, and detection limits conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Calibration Slope Sensitivity m</span><span class="ctrl-val" id="chemistryanalytical_l1_c1_val">2.5counts/ppb</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryanalytical_l1_c1" min="0.1" max="10.0" step="0.1" value="2.5" oninput="document.getElementById('chemistryanalytical_l1_c1_val').innerText = this.value + 'counts/ppb'; updateLab_chemistryanalytical_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Blank Standard Deviation (ppb)</span><span class="ctrl-val" id="chemistryanalytical_l1_c2_val">0.08ppb</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryanalytical_l1_c2" min="0.01" max="1.0" step="0.01" value="0.08" oninput="document.getElementById('chemistryanalytical_l1_c2_val').innerText = this.value + 'ppb'; updateLab_chemistryanalytical_1();">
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
                <div class="ro-label">Limit of Detection LOD (ppb)</div>
                <div class="ro-val" id="chemistryanalytical_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Analytical Quantification Status</div>
                <div class="ro-val" id="chemistryanalytical_l1_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l1_q1">
            <div class="quiz-q-text">In Analytical Chemistry (Tier 1: Qualitative vs Quantitative Chemical Analysis), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs determining molecular/elemental identity versus precise molar/mass concentration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l1_q1', 0)">A) Assuming Qualitative vs Quantitative Chemical Analysis (Tier 1) behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l1_q1', 1)">B) Treating Qualitative vs Quantitative Chemical Analysis (Tier 1) as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l1_q1', 2)">C) Qualitative vs Quantitative Chemical Analysis (Tier 1) exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Qualitative vs Quantitative Chemical Analysis (Tier 1) without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l1_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Qualitative vs Quantitative Chemical Analysis, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l1_q2', 0)">A) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l1_q2', 1)">B) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l1_q2', 2)">C) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l1_q3">
            <div class="quiz-q-text">How is Qualitative vs Quantitative Chemical Analysis directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l1_q3', 0)">A) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l1_q3', 1)">B) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l1_q3', 2)">C) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Analytical Chemistry Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in qualitative vs quantitative chemical analysis and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemanaly1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: REPRESENTATIVE SAMPLING & SAMPLE PREPARATION (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Representative Sampling & Sample Preparation (Tier 2)</div>
            <div class="level-subtitle">Ingamells sampling constant, digestion with ultrapure acids, and matrix matching.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Fundamental Chemistry of Representative Sampling & Sample Preparation</h3>
                <p>Representative sampling ensures the small physical sample taken for analysis genuinely reflects the composition of the larger bulk material or process stream it's meant to represent, a prerequisite without which even a perfectly accurate analytical method produces a misleading result.</p>
                <p>Sample preparation then transforms this collected representative sample into a form compatible with the chosen analytical instrument, often involving dissolution, dilution, filtration, or extraction steps that must themselves preserve the sample's representative composition.</p>
                <ul>
                    <li>Genuine Bulk-Reflection Requirement: Ensuring the sample genuinely reflects the larger bulk material's composition.</li><li>Prerequisite Without Which Accuracy Fails: Being a prerequisite without which even an accurate method misleads.</li><li>Instrument-Compatible Transformation: Transforming the sample into a form compatible with the chosen instrument.</li><li>Composition-Preserving Preparation: Requiring preparation steps that preserve the sample's representative composition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sample composition} \approx \text{bulk composition (representative sampling fidelity requirement)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Representative Sampling & Sample Preparation</h3>
                <p>Quantitatively verifying a sampling procedure is representative means collecting multiple independent samples from the same bulk material and confirming their measured compositions agree within acceptable statistical variation, rather than showing systematic bias toward any particular sub-region.</p>
                <p>Verifying sample preparation hasn't introduced bias or loss means comparing recovery of a known spiked analyte added before preparation against the expected recovered amount, confirming the preparation procedure itself doesn't systematically lose or distort the analyte being measured.</p>
                <ul>
                    <li>Multiple-Independent-Sample Verification: Collecting multiple independent samples to verify representativeness statistically.</li><li>No-Systematic-Bias Confirmation: Confirming no systematic bias toward any particular sub-region of the bulk material.</li><li>Spike-Recovery Preparation Check: Comparing recovery of a known spiked analyte against the expected recovered amount.</li><li>Preparation-Distortion Detection: Confirming the preparation procedure doesn't systematically lose or distort the analyte.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Recovery} = \frac{[\text{Spiked, measured}] - [\text{Unspiked, measured}]}{[\text{Spiked, added}]} \times 100\% \text{ (spike recovery check)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Representative Sampling & Sample Preparation</h3>
                <p>Semiconductor wafer surface contamination sampling requires carefully designed sampling protocols to ensure a small swab or extraction sample genuinely represents the actual contamination distribution across the full wafer surface, since contamination is often non-uniformly distributed.</p>
                <p>Foundry process chemical sampling for analytical quality control must account for potential stratification or settling within a bulk process chemical container, since an improperly collected sample from only the container's top or bottom could misrepresent the bath's actual bulk composition.</p>
                <ul>
                    <li>Wafer-Surface Sampling Protocol: Requiring carefully designed protocols for representative wafer surface sampling.</li><li>Non-Uniform Distribution Concern: Addressing contamination often being non-uniformly distributed across the surface.</li><li>Process-Chemical Stratification Consideration: Accounting for potential stratification or settling within a bulk container.</li><li>Top-or-Bottom Misrepresentation Risk: Risking misrepresenting the bath's actual composition from improper sample location.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wafer contamination sampling must account for non-uniform spatial distribution (foundry sampling protocol design)}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Analytical Calibration & LOD/LOQ Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Chemical identification, quantitative calibration, separation methods, and detection limits conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Calibration Slope Sensitivity m</span><span class="ctrl-val" id="chemistryanalytical_l2_c1_val">2.5counts/ppb</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryanalytical_l2_c1" min="0.1" max="10.0" step="0.1" value="2.5" oninput="document.getElementById('chemistryanalytical_l2_c1_val').innerText = this.value + 'counts/ppb'; updateLab_chemistryanalytical_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Blank Standard Deviation (ppb)</span><span class="ctrl-val" id="chemistryanalytical_l2_c2_val">0.08ppb</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryanalytical_l2_c2" min="0.01" max="1.0" step="0.01" value="0.08" oninput="document.getElementById('chemistryanalytical_l2_c2_val').innerText = this.value + 'ppb'; updateLab_chemistryanalytical_2();">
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
                <div class="ro-label">Limit of Detection LOD (ppb)</div>
                <div class="ro-val" id="chemistryanalytical_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Analytical Quantification Status</div>
                <div class="ro-val" id="chemistryanalytical_l2_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l2_q1">
            <div class="quiz-q-text">In Analytical Chemistry (Tier 2: Representative Sampling & Sample Preparation), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs ingamells sampling constant, digestion with ultrapure acids, and matrix matching?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l2_q1', 0)">A) Deferring Representative Sampling & Sample Preparation (Tier 2) validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l2_q1', 1)">B) Getting Representative Sampling & Sample Preparation (Tier 2) right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l2_q1', 2)">C) Assuming Representative Sampling & Sample Preparation (Tier 2) integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l2_q1', 3)">D) Skipping cross-functional review of Representative Sampling & Sample Preparation (Tier 2) since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l2_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Representative Sampling & Sample Preparation, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l2_q2', 0)">A) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l2_q2', 1)">B) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l2_q2', 2)">C) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l2_q3">
            <div class="quiz-q-text">How is Representative Sampling & Sample Preparation directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l2_q3', 0)">A) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l2_q3', 1)">B) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l2_q3', 2)">C) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Analytical Chemistry Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in representative sampling & sample preparation and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemanaly2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: CALIBRATION METHODOLOGIES: INTERNAL VS ADDITIONS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Calibration Methodologies: Internal vs Additions (Tier 3)</div>
            <div class="level-subtitle">Matrix effects, standard addition regression, and internal standard normalization.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Fundamental Chemistry of Calibration Methodologies: Internal vs Additions</h3>
                <p>Internal standard calibration adds a known amount of a chemically similar but distinct reference compound to every sample, correcting for instrument response variability by comparing the analyte's signal to the internal standard's signal rather than to an absolute external scale.</p>
                <p>Standard addition calibration instead spikes the actual sample itself with known increasing amounts of the analyte, correcting for matrix effects that would otherwise bias the measurement when the sample's complex background composition interferes with instrument response differently than a pure calibration standard.</p>
                <ul>
                    <li>Known-Reference-Compound Addition: Adding a known amount of a chemically similar reference compound to every sample.</li><li>Response-Ratio Correction: Correcting for instrument variability by comparing analyte signal to internal standard signal.</li><li>Sample-Spiking Standard Addition: Spiking the actual sample itself with known increasing amounts of the analyte.</li><li>Matrix-Effect Correction: Correcting for matrix effects that bias measurement from complex background interference.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\text{Signal}_{\text{analyte}}}{\text{Signal}_{\text{internal std}}} = k \cdot [\text{analyte}] \text{ (internal standard calibration ratio)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Calibration Methodologies: Internal vs Additions</h3>
                <p>Quantitatively applying internal standard calibration means plotting the signal ratio of analyte to internal standard against known analyte concentrations to establish a calibration curve, then applying this curve to an unknown sample's measured signal ratio.</p>
                <p>Quantitatively applying standard addition calibration means plotting the measured signal against the known amount of analyte spiked into multiple aliquots of the same sample, extrapolating the resulting line back to the x-intercept to determine the original unknown analyte concentration.</p>
                <ul>
                    <li>Signal-Ratio Calibration-Curve Establishment: Plotting the analyte-to-internal-standard signal ratio against known concentrations.</li><li>Unknown-Sample Curve Application: Applying the established curve to an unknown sample's measured signal ratio.</li><li>Spiked-Aliquot Line Plotting: Plotting measured signal against known spiked amounts across multiple sample aliquots.</li><li>X-Intercept Extrapolation: Extrapolating the resulting line to the x-intercept to determine original concentration.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$[\text{analyte}]_{\text{original}} = -x_{\text{intercept}} \text{ (standard addition calibration, extrapolated original concentration)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Calibration Methodologies: Internal vs Additions</h3>
                <p>Semiconductor process chemical analysis selects internal standard calibration when instrument signal drift between samples is the dominant error source, while standard addition is preferred when the process chemical's complex matrix itself interferes with instrument response.</p>
                <p>Trace metal contamination characterization in foundry analytical laboratories in ultrapure process chemicals frequently use standard addition specifically because the chemical matrix's own composition can suppress or enhance instrument signal in ways a simple external calibration curve would fail to correct.</p>
                <ul>
                    <li>Dominant-Error-Source Method Selection: Selecting internal standard when instrument drift is the dominant error source.</li><li>Matrix-Interference Standard-Addition Preference: Preferring standard addition when the process chemical's matrix interferes.</li><li>Trace-Metal Application: Applying standard addition frequently for trace metal contamination in ultrapure process chemicals.</li><li>External-Curve Failure Avoidance: Avoiding the failure mode of a simple external calibration curve under matrix interference.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Standard addition preferred for trace metals in ultrapure process chemicals with matrix-dependent signal response}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Analytical Calibration & LOD/LOQ Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Chemical identification, quantitative calibration, separation methods, and detection limits conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Calibration Slope Sensitivity m</span><span class="ctrl-val" id="chemistryanalytical_l3_c1_val">2.5counts/ppb</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryanalytical_l3_c1" min="0.1" max="10.0" step="0.1" value="2.5" oninput="document.getElementById('chemistryanalytical_l3_c1_val').innerText = this.value + 'counts/ppb'; updateLab_chemistryanalytical_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Blank Standard Deviation (ppb)</span><span class="ctrl-val" id="chemistryanalytical_l3_c2_val">0.08ppb</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryanalytical_l3_c2" min="0.01" max="1.0" step="0.01" value="0.08" oninput="document.getElementById('chemistryanalytical_l3_c2_val').innerText = this.value + 'ppb'; updateLab_chemistryanalytical_3();">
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
                <div class="ro-label">Limit of Detection LOD (ppb)</div>
                <div class="ro-val" id="chemistryanalytical_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Analytical Quantification Status</div>
                <div class="ro-val" id="chemistryanalytical_l3_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l3_q1">
            <div class="quiz-q-text">In Analytical Chemistry (Tier 3: Calibration Methodologies: Internal vs Additions), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs matrix effects, standard addition regression, and internal standard normalization?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l3_q1', 0)">A) Qualifying Calibration Methodologies: Internal vs Additions (Tier 3) only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l3_q1', 1)">B) Treating a marginal pass on Calibration Methodologies: Internal vs Additions (Tier 3) as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l3_q1', 2)">C) Calibration Methodologies: Internal vs Additions (Tier 3) succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l3_q1', 3)">D) Assuming Calibration Methodologies: Internal vs Additions (Tier 3) constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l3_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Calibration Methodologies: Internal vs Additions, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l3_q2', 0)">A) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l3_q2', 1)">B) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l3_q2', 2)">C) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l3_q3">
            <div class="quiz-q-text">How is Calibration Methodologies: Internal vs Additions directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l3_q3', 0)">A) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l3_q3', 1)">B) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l3_q3', 2)">C) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Analytical Chemistry Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in calibration methodologies: internal vs additions and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemanaly3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: FIGURES OF MERIT: SENSITIVITY, LOD & LOQ (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Figures of Merit: Sensitivity, LOD & LOQ (Tier 4)</div>
            <div class="level-subtitle">Signal-to-noise ratio criteria (3-sigma for LOD, 10-sigma for quantitative LOQ).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Fundamental Chemistry of Figures of Merit: Sensitivity, LOD & LOQ</h3>
                <p>Sensitivity describes how much an instrument's measured signal changes per unit change in analyte concentration, with a steeper calibration curve slope indicating higher sensitivity and better ability to distinguish small concentration differences.</p>
                <p>The limit of detection and limit of quantification define the lowest analyte concentration an analytical method can reliably detect as present versus reliably quantify with acceptable precision, two related but distinct figures of merit characterizing a method's lower performance boundary.</p>
                <ul>
                    <li>Signal-Change-Per-Concentration Measure: Describing how much signal changes per unit change in analyte concentration.</li><li>Slope-Based Sensitivity Indication: Indicating higher sensitivity through a steeper calibration curve slope.</li><li>Detection-vs-Quantification Distinction: Defining distinct limits for reliable detection versus reliable quantification.</li><li>Lower-Boundary Characterization: Characterizing a method's lower performance boundary through these two figures of merit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{LOD} = \frac{3\sigma_{\text{blank}}}{\text{slope}}, \quad \text{LOQ} = \frac{10\sigma_{\text{blank}}}{\text{slope}} \text{ (limit of detection/quantification)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Figures of Merit: Sensitivity, LOD & LOQ</h3>
                <p>Quantitatively determining sensitivity for a specific analytical method means measuring the calibration curve's slope directly from a series of known-concentration standards, with a statistically significant, well-characterized slope value representing the method's sensitivity figure of merit.</p>
                <p>Quantitatively determining the limit of detection and limit of quantification means measuring the blank sample's signal standard deviation repeatedly, then applying the standard three-sigma and ten-sigma multiplier conventions divided by the calibration slope to compute each respective limit.</p>
                <ul>
                    <li>Direct Slope Measurement: Measuring the calibration curve's slope directly from known-concentration standards.</li><li>Statistically-Significant Sensitivity Figure: Representing sensitivity through a statistically significant, well-characterized slope.</li><li>Repeated Blank-Signal Measurement: Measuring the blank sample's signal standard deviation repeatedly.</li><li>Three-Sigma Ten-Sigma Convention: Applying standard multiplier conventions divided by slope for each respective limit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{blank}} \text{ measured from repeated blank runs} \implies \text{LOD, LOQ computed via slope-normalized multipliers}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Figures of Merit: Sensitivity, LOD & LOQ</h3>
                <p>Semiconductor ultrapure water and process chemical quality control depends critically on achieving an adequately low limit of detection, since trace metal and ionic contamination specifications for advanced-node manufacturing are often set at parts-per-trillion levels.</p>
                <p>Foundry analytical method selection for critical contamination monitoring prioritizes methods with figures of merit, sensitivity and limit of detection specifically, adequate to reliably detect contamination well below the process specification threshold, not merely near it.</p>
                <ul>
                    <li>Critical Low-LOD Dependency: Depending critically on achieving an adequately low limit of detection.</li><li>Parts-Per-Trillion Specification: Setting specifications for advanced-node manufacturing often at parts-per-trillion levels.</li><li>Figure-of-Merit Method Prioritization: Prioritizing methods with adequate sensitivity and limit of detection figures of merit.</li><li>Well-Below-Threshold Requirement: Requiring reliable detection well below the process specification threshold, not merely near it.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{LOD}_{\text{method}} \ll \text{Spec}_{\text{threshold}} \text{ (required LOD margin for critical foundry contamination monitoring)}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Analytical Calibration & LOD/LOQ Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Chemical identification, quantitative calibration, separation methods, and detection limits conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Calibration Slope Sensitivity m</span><span class="ctrl-val" id="chemistryanalytical_l4_c1_val">2.5counts/ppb</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryanalytical_l4_c1" min="0.1" max="10.0" step="0.1" value="2.5" oninput="document.getElementById('chemistryanalytical_l4_c1_val').innerText = this.value + 'counts/ppb'; updateLab_chemistryanalytical_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Blank Standard Deviation (ppb)</span><span class="ctrl-val" id="chemistryanalytical_l4_c2_val">0.08ppb</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryanalytical_l4_c2" min="0.01" max="1.0" step="0.01" value="0.08" oninput="document.getElementById('chemistryanalytical_l4_c2_val').innerText = this.value + 'ppb'; updateLab_chemistryanalytical_4();">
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
                <div class="ro-label">Limit of Detection LOD (ppb)</div>
                <div class="ro-val" id="chemistryanalytical_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Analytical Quantification Status</div>
                <div class="ro-val" id="chemistryanalytical_l4_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l4_q1">
            <div class="quiz-q-text">In Analytical Chemistry (Tier 4: Figures of Merit: Sensitivity, LOD & LOQ), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs signal-to-noise ratio criteria (3-sigma for lod, 10-sigma for quantitative loq)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l4_q1', 0)">A) Setting design margin for Figures of Merit: Sensitivity, LOD & LOQ (Tier 4) from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l4_q1', 1)">B) The core engineering purpose of Figures of Merit: Sensitivity, LOD & LOQ (Tier 4) is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l4_q1', 2)">C) Assuming the physical limit governing Figures of Merit: Sensitivity, LOD & LOQ (Tier 4) never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l4_q1', 3)">D) Treating Figures of Merit: Sensitivity, LOD & LOQ (Tier 4) margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l4_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Figures of Merit: Sensitivity, LOD & LOQ, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l4_q2', 0)">A) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l4_q2', 1)">B) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l4_q2', 2)">C) Skipping the verification step because the formula 'looks right' dimensionally.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l4_q2', 3)">D) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l4_q3">
            <div class="quiz-q-text">How is Figures of Merit: Sensitivity, LOD & LOQ directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l4_q3', 0)">A) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l4_q3', 1)">B) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l4_q3', 2)">C) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Analytical Chemistry Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in figures of merit: sensitivity, lod & loq and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemanaly4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: ANALYTICAL SEPARATION & LIQUID EXTRACTION (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Analytical Separation & Liquid Extraction (Tier 5)</div>
            <div class="level-subtitle">Distribution ratio D, single-stage vs multi-stage cross-current liquid-liquid extraction.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Fundamental Chemistry of Analytical Separation & Liquid Extraction</h3>
                <p>Analytical separation isolates a target analyte from interfering matrix components before measurement, a necessary step whenever the matrix itself would otherwise interfere with accurate detection or quantification of the target species.</p>
                <p>Liquid extraction achieves this separation by exploiting an analyte's differing solubility between two immiscible liquid phases, selectively partitioning the target analyte into one phase while leaving interfering matrix components preferentially in the other.</p>
                <ul>
                    <li>Interfering-Component Isolation: Isolating a target analyte from interfering matrix components before measurement.</li><li>Necessary-Step Interference Prevention: Being necessary whenever the matrix would otherwise interfere with detection.</li><li>Differential-Solubility Exploitation: Exploiting an analyte's differing solubility between two immiscible liquid phases.</li><li>Selective-Partitioning Mechanism: Selectively partitioning the target analyte while leaving interfering components behind.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$K_D = \frac{[\text{analyte}]_{\text{organic}}}{[\text{analyte}]_{\text{aqueous}}} \text{ (liquid-liquid extraction distribution coefficient)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Analytical Separation & Liquid Extraction</h3>
                <p>Quantitatively computing liquid extraction efficiency means applying the distribution coefficient and phase volume ratio to determine what fraction of the original analyte successfully transfers into the extracting phase in a single extraction step.</p>
                <p>Verifying an extraction procedure achieves adequate recovery means performing multiple sequential extraction steps if a single extraction's distribution coefficient is insufficient, confirming the cumulative recovered fraction across all steps meets the method's required recovery specification.</p>
                <ul>
                    <li>Distribution-Coefficient Efficiency Computation: Applying the distribution coefficient and volume ratio to determine transfer fraction.</li><li>Single-Step Fraction Determination: Determining what fraction transfers into the extracting phase in a single step.</li><li>Multi-Step Sequential Extraction: Performing multiple sequential extraction steps if a single extraction is insufficient.</li><li>Cumulative Recovery Confirmation: Confirming the cumulative recovered fraction meets the required recovery specification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\%\text{Recovery} = \frac{K_D}{K_D + V_{\text{aq}}/V_{\text{org}}} \times 100\% \text{ (single-step liquid extraction recovery)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Analytical Separation & Liquid Extraction</h3>
                <p>Semiconductor trace organic contaminant analysis applies liquid extraction to isolate target organic species from aqueous process chemical samples before instrumental analysis, removing matrix interference that would otherwise complicate accurate quantification.</p>
                <p>Foundry analytical laboratories characterizing process bath chemistry use liquid extraction specifically when the target analyte's concentration is too low to measure directly against the bath's complex background, requiring pre-concentration into a cleaner extracting phase first.</p>
                <ul>
                    <li>Trace-Organic Isolation Application: Applying liquid extraction to isolate target organic species from aqueous samples.</li><li>Pre-Instrumental Interference Removal: Removing matrix interference before instrumental analysis.</li><li>Low-Concentration Pre-Concentration Need: Using extraction when target concentration is too low to measure directly.</li><li>Cleaner-Phase Concentration: Requiring pre-concentration into a cleaner extracting phase against complex background.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Trace organic extraction into clean organic phase enables detection below direct-measurement LOD in process baths$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Analytical Calibration & LOD/LOQ Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Chemical identification, quantitative calibration, separation methods, and detection limits conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Calibration Slope Sensitivity m</span><span class="ctrl-val" id="chemistryanalytical_l5_c1_val">2.5counts/ppb</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryanalytical_l5_c1" min="0.1" max="10.0" step="0.1" value="2.5" oninput="document.getElementById('chemistryanalytical_l5_c1_val').innerText = this.value + 'counts/ppb'; updateLab_chemistryanalytical_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Blank Standard Deviation (ppb)</span><span class="ctrl-val" id="chemistryanalytical_l5_c2_val">0.08ppb</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryanalytical_l5_c2" min="0.01" max="1.0" step="0.01" value="0.08" oninput="document.getElementById('chemistryanalytical_l5_c2_val').innerText = this.value + 'ppb'; updateLab_chemistryanalytical_5();">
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
                <div class="ro-label">Limit of Detection LOD (ppb)</div>
                <div class="ro-val" id="chemistryanalytical_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Analytical Quantification Status</div>
                <div class="ro-val" id="chemistryanalytical_l5_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l5_q1">
            <div class="quiz-q-text">In Analytical Chemistry (Tier 5: Analytical Separation & Liquid Extraction), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs distribution ratio d, single-stage vs multi-stage cross-current liquid-liquid extraction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l5_q1', 0)">A) Analytical Separation & Liquid Extraction (Tier 5) integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l5_q1', 1)">B) Characterizing Analytical Separation & Liquid Extraction (Tier 5) interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l5_q1', 2)">C) Assuming Analytical Separation & Liquid Extraction (Tier 5) integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l5_q1', 3)">D) Validating Analytical Separation & Liquid Extraction (Tier 5) interfaces against a different process revision than what ships to production.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l5_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Analytical Separation & Liquid Extraction, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l5_q2', 1)">B) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l5_q2', 2)">C) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l5_q3">
            <div class="quiz-q-text">How is Analytical Separation & Liquid Extraction directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l5_q3', 0)">A) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l5_q3', 1)">B) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l5_q3', 2)">C) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Analytical Chemistry Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in analytical separation & liquid extraction and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemanaly5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: METHOD VALIDATION & UNCERTAINTY EVALUATION (GUM) (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Method Validation & Uncertainty Evaluation (GUM) (Tier 6)</div>
            <div class="level-subtitle">Combined standard uncertainty, coverage factor k=2, and measurement traceability.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Fundamental Chemistry of Method Validation & Uncertainty Evaluation (GUM)</h3>
                <p>Method validation establishes documented evidence that an analytical method performs as intended for its specific application, systematically characterizing figures of merit like accuracy, precision, sensitivity, and specificity across the method's intended operating range.</p>
                <p>Uncertainty evaluation following the Guide to the Expression of Uncertainty in Measurement, commonly called GUM, provides a standardized framework for identifying and combining every individual source of measurement error into a single rigorous, defensible overall uncertainty estimate.</p>
                <ul>
                    <li>Documented Performance Evidence: Establishing documented evidence that a method performs as intended for its application.</li><li>Systematic Figure-of-Merit Characterization: Systematically characterizing accuracy, precision, sensitivity, and specificity.</li><li>GUM Standardized Framework: Providing a standardized framework for identifying and combining uncertainty sources.</li><li>Rigorous Overall Estimate: Combining every error source into a single rigorous, defensible overall uncertainty estimate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$u_c = \sqrt{\sum_i \left(\frac{\partial f}{\partial x_i}\right)^2 u(x_i)^2} \text{ (GUM combined standard uncertainty, error propagation)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Method Validation & Uncertainty Evaluation (GUM)</h3>
                <p>Quantitatively validating an analytical method means systematically testing accuracy against certified reference materials, precision through repeated measurements, and specificity through deliberately challenging the method with known potential interferents.</p>
                <p>Quantitatively evaluating measurement uncertainty via GUM means identifying every individual input quantity contributing to the final result, estimating each input's own standard uncertainty, and propagating these combined uncertainties through the measurement equation's partial derivatives.</p>
                <ul>
                    <li>Reference-Material Accuracy Testing: Systematically testing accuracy against certified reference materials.</li><li>Repeated-Measurement Precision Testing: Testing precision through repeated measurements.</li><li>Deliberate-Interferent Specificity Challenge: Testing specificity through deliberately challenging the method with interferents.</li><li>Partial-Derivative Uncertainty Propagation: Propagating combined uncertainties through the measurement equation's derivatives.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$u(x_i) \text{ estimated for every input quantity, propagated via GUM partial-derivative sensitivity coefficients}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Method Validation & Uncertainty Evaluation (GUM)</h3>
                <p>Semiconductor foundry analytical method validation for process specification compliance testing must meet documented validation standards before a method can be trusted for pass/fail decisions affecting production wafer disposition.</p>
                <p>Foundry metrology uncertainty budgets computed via GUM methodology directly inform specification limit setting, since a measurement method's reported uncertainty must be accounted for when determining whether a borderline measurement genuinely passes or fails a tight process specification.</p>
                <ul>
                    <li>Validation-Standard Compliance Requirement: Requiring documented validation standards before trusting pass/fail decisions.</li><li>Production-Disposition Impact: Affecting production wafer disposition through pass/fail testing decisions.</li><li>GUM-Based Specification Informing: Computing uncertainty budgets via GUM methodology to inform specification limit setting.</li><li>Borderline-Measurement Accounting: Accounting for reported uncertainty when judging borderline pass/fail measurements.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Pass/fail decision accounts for } u_c \text{ against spec limit (GUM-informed foundry specification compliance)}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Analytical Calibration & LOD/LOQ Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Chemical identification, quantitative calibration, separation methods, and detection limits conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Calibration Slope Sensitivity m</span><span class="ctrl-val" id="chemistryanalytical_l6_c1_val">2.5counts/ppb</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryanalytical_l6_c1" min="0.1" max="10.0" step="0.1" value="2.5" oninput="document.getElementById('chemistryanalytical_l6_c1_val').innerText = this.value + 'counts/ppb'; updateLab_chemistryanalytical_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Blank Standard Deviation (ppb)</span><span class="ctrl-val" id="chemistryanalytical_l6_c2_val">0.08ppb</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryanalytical_l6_c2" min="0.01" max="1.0" step="0.01" value="0.08" oninput="document.getElementById('chemistryanalytical_l6_c2_val').innerText = this.value + 'ppb'; updateLab_chemistryanalytical_6();">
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
                <div class="ro-label">Limit of Detection LOD (ppb)</div>
                <div class="ro-val" id="chemistryanalytical_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Analytical Quantification Status</div>
                <div class="ro-val" id="chemistryanalytical_l6_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l6_q1">
            <div class="quiz-q-text">In Analytical Chemistry (Tier 6: Method Validation & Uncertainty Evaluation (GUM)), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs combined standard uncertainty, coverage factor k=2, and measurement traceability?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l6_q1', 0)">A) Relying exclusively on post-failure analysis of Method Validation & Uncertainty Evaluation (GUM) (Tier 6) rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l6_q1', 1)">B) Assuming Method Validation & Uncertainty Evaluation (GUM) (Tier 6)'s qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l6_q1', 2)">C) Mastering Method Validation & Uncertainty Evaluation (GUM) (Tier 6) means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l6_q1', 3)">D) Treating edge-of-envelope behavior in Method Validation & Uncertainty Evaluation (GUM) (Tier 6) as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l6_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Method Validation & Uncertainty Evaluation (GUM), how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l6_q2', 1)">B) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l6_q2', 2)">C) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l6_q3">
            <div class="quiz-q-text">How is Method Validation & Uncertainty Evaluation (GUM) directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l6_q3', 1)">B) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l6_q3', 2)">C) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Analytical Chemistry Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in method validation & uncertainty evaluation (gum) and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemanaly6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: CLEANROOM TRACE CONTAMINANT METROLOGY (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Cleanroom Trace Contaminant Metrology (Tier 7)</div>
            <div class="level-subtitle">ICP-MS trace metal detection at sub-parts-per-trillion (<0.1 ppt) levels in fab chemicals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Fundamental Chemistry of Cleanroom Trace Contaminant Metrology</h3>
                <p>Cleanroom trace contaminant metrology draws together qualitative and quantitative analysis, representative sampling, calibration methodologies, sensitivity and detection limit figures of merit, analytical separation, and method validation with uncertainty evaluation all at once, applying this entire course's analytical chemistry toolkit to the capstone problem of detecting and quantifying trace contamination in a cleanroom environment.</p>
                <p>This capstone application demands the most stringent combination of every prior module's capability simultaneously, since cleanroom trace contaminant levels of interest often approach the parts-per-trillion range where sampling representativeness, calibration accuracy, and detection limit all become simultaneously critical.</p>
                <ul>
                    <li>Full-Toolkit Capstone Integration: Drawing together every analytical chemistry concept from the course for the capstone problem.</li><li>Trace-Contamination Capstone Application: Applying the toolkit to detecting and quantifying cleanroom trace contamination.</li><li>Simultaneous Stringent Combination: Demanding the most stringent combination of every prior module's capability simultaneously.</li><li>Parts-Per-Trillion Critical Convergence: Converging multiple critical requirements at parts-per-trillion contamination levels.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cleanroom metrology: } [X] \sim \text{ppt}, \text{ requiring combined sampling/calibration/LOD/uncertainty rigor$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Analysis, Reaction Kinetics & Formulations for Cleanroom Trace Contaminant Metrology</h3>
                <p>Quantitatively executing cleanroom trace contaminant metrology means selecting a method with adequately low limit of detection for the target contaminant, validating that method per GUM uncertainty standards, and ensuring the sampling procedure genuinely represents the cleanroom environment being characterized.</p>
                <p>Verifying a cleanroom trace contaminant metrology result means confirming the reported concentration, along with its full GUM-derived uncertainty budget, genuinely supports the pass/fail determination against the cleanroom's specified contamination control limit.</p>
                <ul>
                    <li>Low-LOD Method Selection: Selecting a method with adequately low limit of detection for the target contaminant.</li><li>GUM-Standard Validation: Validating the method per GUM uncertainty standards.</li><li>Representative-Sampling Assurance: Ensuring the sampling procedure genuinely represents the cleanroom environment.</li><li>Uncertainty-Supported Determination: Confirming the result with its uncertainty budget supports the pass/fail determination.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cleanroom result} = [X] \pm u_c \text{ compared against contamination control limit (full metrology chain verification)}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor Fabrication, Cleanroom Processing & Foundry Applications of Cleanroom Trace Contaminant Metrology</h3>
                <p>Semiconductor cleanroom qualification and ongoing environmental monitoring programs rely entirely on this capstone analytical chemistry capability, since detecting contamination excursions before they impact production yield requires every technique this course has developed working together reliably.</p>
                <p>This final capstone module closes the analytical chemistry course's entire arc: from basic qualitative-versus-quantitative distinctions in Tier 1 through certifying a qualified cleanroom's trace contaminant monitoring program here, analytical chemistry becomes load-bearing infrastructure for semiconductor manufacturing environmental control.</p>
                <ul>
                    <li>Entire-Reliance on Capstone Capability: Relying entirely on this capstone capability for qualification and monitoring programs.</li><li>Pre-Yield-Impact Excursion Detection: Detecting contamination excursions before they impact production yield.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's qualitative/quantitative distinction to this monitoring program.</li><li>Environmental-Control Infrastructure: Becoming load-bearing infrastructure for semiconductor manufacturing environmental control.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified cleanroom} \iff \text{trace contaminant monitoring reliably detects excursions before yield impact}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Analytical Calibration & LOD/LOQ Simulator</div>
            <div class="lab-subtitle">Adjust chemical parameters to simulate real-time reaction dynamics, equilibrium concentrations, and experimental response under varying Chemical identification, quantitative calibration, separation methods, and detection limits conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Calibration Slope Sensitivity m</span><span class="ctrl-val" id="chemistryanalytical_l7_c1_val">2.5counts/ppb</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryanalytical_l7_c1" min="0.1" max="10.0" step="0.1" value="2.5" oninput="document.getElementById('chemistryanalytical_l7_c1_val').innerText = this.value + 'counts/ppb'; updateLab_chemistryanalytical_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Blank Standard Deviation (ppb)</span><span class="ctrl-val" id="chemistryanalytical_l7_c2_val">0.08ppb</span></div>
                    <input type="range" class="ctrl-slider" id="chemistryanalytical_l7_c2" min="0.01" max="1.0" step="0.01" value="0.08" oninput="document.getElementById('chemistryanalytical_l7_c2_val').innerText = this.value + 'ppb'; updateLab_chemistryanalytical_7();">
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
                <div class="ro-label">Limit of Detection LOD (ppb)</div>
                <div class="ro-val" id="chemistryanalytical_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Analytical Quantification Status</div>
                <div class="ro-val" id="chemistryanalytical_l7_r2">Optimal State</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual & Chemical Rigor Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l7_q1">
            <div class="quiz-q-text">In Analytical Chemistry (Tier 7: Cleanroom Trace Contaminant Metrology), which chemical principle, thermodynamic law, or molecular mechanism fundamentally governs icp-ms trace metal detection at sub-parts-per-trillion (&lt;0.1 ppt) levels in fab chemicals?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l7_q1', 0)">A) At the frontier of Cleanroom Trace Contaminant Metrology (Tier 7), the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l7_q1', 1)">B) Assuming the current spec for Cleanroom Trace Contaminant Metrology (Tier 7) will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l7_q1', 2)">C) Treating Cleanroom Trace Contaminant Metrology (Tier 7) as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l7_q1', 3)">D) Deferring next-generation Cleanroom Trace Contaminant Metrology (Tier 7) roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l7_q2">
            <div class="quiz-q-text">Considering the analytical governing formulation for Cleanroom Trace Contaminant Metrology, how do the chemical parameters and reaction rates scale under process conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l7_q2', 1)">B) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l7_q2', 2)">C) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-chemistryanalytical_l7_q3">
            <div class="quiz-q-text">How is Cleanroom Trace Contaminant Metrology directly applied within semiconductor wafer manufacturing, advanced packaging, or fab chemical distribution on ChipFoundryServices OS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l7_q3', 1)">B) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l7_q3', 2)">C) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>                <button class="quiz-option" onclick="checkQuiz('chemistryanalytical_l7_q3', 3)">D) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>
            </div>
            <div class="quiz-explanation" id="exp-chemistryanalytical_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Analytical Chemistry Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in cleanroom trace contaminant metrology and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfschemanaly7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master Analytical Chemist</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CHEM-ANALYTICAL-L1-00000000-VERIFIED</div>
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
    "chemistryanalytical_l1_q1": {
        "correct": 2,
        "exp": "In Qualitative vs Quantitative Chemical Analysis, physical, analytical, and electrochemical principles enforce quantized transitions, Nernstian equilibrium, and chromatographic plate height equations for determining molecular/elemental identity versus precise molar/mass concentration."
    },
    "chemistryanalytical_l1_q2": {
        "correct": 0,
        "exp": "Quantitative chemical modeling of Qualitative vs Quantitative Chemical Analysis requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryanalytical_l1_q3": {
        "correct": 0,
        "exp": "Across ChipFoundryServices OS, Qualitative vs Quantitative Chemical Analysis ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryanalytical_l2_q1": {
        "correct": 1,
        "exp": "In Representative Sampling & Sample Preparation, physical, analytical, and electrochemical principles enforce quantized transitions, Nernstian equilibrium, and chromatographic plate height equations for ingamells sampling constant, digestion with ultrapure acids, and matrix matching."
    },
    "chemistryanalytical_l2_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Representative Sampling & Sample Preparation requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryanalytical_l2_q3": {
        "correct": 2,
        "exp": "Across ChipFoundryServices OS, Representative Sampling & Sample Preparation ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryanalytical_l3_q1": {
        "correct": 2,
        "exp": "In Calibration Methodologies: Internal vs Additions, physical, analytical, and electrochemical principles enforce quantized transitions, Nernstian equilibrium, and chromatographic plate height equations for matrix effects, standard addition regression, and internal standard normalization."
    },
    "chemistryanalytical_l3_q2": {
        "correct": 0,
        "exp": "Quantitative chemical modeling of Calibration Methodologies: Internal vs Additions requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryanalytical_l3_q3": {
        "correct": 1,
        "exp": "Across ChipFoundryServices OS, Calibration Methodologies: Internal vs Additions ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryanalytical_l4_q1": {
        "correct": 1,
        "exp": "In Figures of Merit: Sensitivity, LOD & LOQ, physical, analytical, and electrochemical principles enforce quantized transitions, Nernstian equilibrium, and chromatographic plate height equations for signal-to-noise ratio criteria (3-sigma for lod, 10-sigma for quantitative loq)."
    },
    "chemistryanalytical_l4_q2": {
        "correct": 3,
        "exp": "Quantitative chemical modeling of Figures of Merit: Sensitivity, LOD & LOQ requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryanalytical_l4_q3": {
        "correct": 0,
        "exp": "Across ChipFoundryServices OS, Figures of Merit: Sensitivity, LOD & LOQ ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryanalytical_l5_q1": {
        "correct": 0,
        "exp": "In Analytical Separation & Liquid Extraction, physical, analytical, and electrochemical principles enforce quantized transitions, Nernstian equilibrium, and chromatographic plate height equations for distribution ratio d, single-stage vs multi-stage cross-current liquid-liquid extraction."
    },
    "chemistryanalytical_l5_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Analytical Separation & Liquid Extraction requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryanalytical_l5_q3": {
        "correct": 1,
        "exp": "Across ChipFoundryServices OS, Analytical Separation & Liquid Extraction ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryanalytical_l6_q1": {
        "correct": 2,
        "exp": "In Method Validation & Uncertainty Evaluation (GUM), physical, analytical, and electrochemical principles enforce quantized transitions, Nernstian equilibrium, and chromatographic plate height equations for combined standard uncertainty, coverage factor k=2, and measurement traceability."
    },
    "chemistryanalytical_l6_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Method Validation & Uncertainty Evaluation (GUM) requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryanalytical_l6_q3": {
        "correct": 2,
        "exp": "Across ChipFoundryServices OS, Method Validation & Uncertainty Evaluation (GUM) ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
    },
    "chemistryanalytical_l7_q1": {
        "correct": 0,
        "exp": "In Cleanroom Trace Contaminant Metrology, physical, analytical, and electrochemical principles enforce quantized transitions, Nernstian equilibrium, and chromatographic plate height equations for icp-ms trace metal detection at sub-parts-per-trillion (<0.1 ppt) levels in fab chemicals."
    },
    "chemistryanalytical_l7_q2": {
        "correct": 2,
        "exp": "Quantitative chemical modeling of Cleanroom Trace Contaminant Metrology requires stoichiometric mass preservation, Arrhenius kinetic scaling, and positive-definite concentration manifolds."
    },
    "chemistryanalytical_l7_q3": {
        "correct": 3,
        "exp": "Across ChipFoundryServices OS, Cleanroom Trace Contaminant Metrology ensures that all chemical modeling, recipe automation, and safety monitoring tools adhere to rigorous first-principles chemical engineering."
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
        "title": "Analytical Chemistry Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in qualitative vs quantitative chemical analysis and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "2": {
        "title": "Analytical Chemistry Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in representative sampling & sample preparation and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "3": {
        "title": "Analytical Chemistry Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in calibration methodologies: internal vs additions and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "4": {
        "title": "Analytical Chemistry Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in figures of merit: sensitivity, lod & loq and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "5": {
        "title": "Analytical Chemistry Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in analytical separation & liquid extraction and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "6": {
        "title": "Analytical Chemistry Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in method validation & uncertainty evaluation (gum) and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    },
    "7": {
        "title": "Analytical Chemistry Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in cleanroom trace contaminant metrology and verified chemical transformations, molecular thermodynamics, and cleanroom process engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfschemanaly' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CHEM-ANALYTICAL-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_chemistryanalytical_1() {

                var v1 = parseFloat(document.getElementById('chemistryanalytical_l1_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryanalytical_l1_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (1 * 0.75)).toFixed(2);
                document.getElementById('chemistryanalytical_l1_r1').innerText = score + ' Units (Tier 1)';
                document.getElementById('chemistryanalytical_l1_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryanalytical_2() {

                var v1 = parseFloat(document.getElementById('chemistryanalytical_l2_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryanalytical_l2_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (2 * 0.75)).toFixed(2);
                document.getElementById('chemistryanalytical_l2_r1').innerText = score + ' Units (Tier 2)';
                document.getElementById('chemistryanalytical_l2_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryanalytical_3() {

                var v1 = parseFloat(document.getElementById('chemistryanalytical_l3_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryanalytical_l3_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (3 * 0.75)).toFixed(2);
                document.getElementById('chemistryanalytical_l3_r1').innerText = score + ' Units (Tier 3)';
                document.getElementById('chemistryanalytical_l3_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryanalytical_4() {

                var v1 = parseFloat(document.getElementById('chemistryanalytical_l4_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryanalytical_l4_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (4 * 0.75)).toFixed(2);
                document.getElementById('chemistryanalytical_l4_r1').innerText = score + ' Units (Tier 4)';
                document.getElementById('chemistryanalytical_l4_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryanalytical_5() {

                var v1 = parseFloat(document.getElementById('chemistryanalytical_l5_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryanalytical_l5_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (5 * 0.75)).toFixed(2);
                document.getElementById('chemistryanalytical_l5_r1').innerText = score + ' Units (Tier 5)';
                document.getElementById('chemistryanalytical_l5_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryanalytical_6() {

                var v1 = parseFloat(document.getElementById('chemistryanalytical_l6_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryanalytical_l6_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (6 * 0.75)).toFixed(2);
                document.getElementById('chemistryanalytical_l6_r1').innerText = score + ' Units (Tier 6)';
                document.getElementById('chemistryanalytical_l6_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
}
function updateLab_chemistryanalytical_7() {

                var v1 = parseFloat(document.getElementById('chemistryanalytical_l7_c1').value);
                var v2 = parseFloat(document.getElementById('chemistryanalytical_l7_c2').value);
                var score = ((v1 * 1.18) + (v2 * 0.42) * (7 * 0.75)).toFixed(2);
                document.getElementById('chemistryanalytical_l7_r1').innerText = score + ' Units (Tier 7)';
                document.getElementById('chemistryanalytical_l7_r2').innerText = score > 45 ? 'Stoichiometrically Balanced / Equilibrium' : 'Transient Intermediate / Non-Equilibrium';
            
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
    updateLab_chemistryanalytical_1();
    updateLab_chemistryanalytical_2();
    updateLab_chemistryanalytical_3();
    updateLab_chemistryanalytical_4();
    updateLab_chemistryanalytical_5();
    updateLab_chemistryanalytical_6();
    updateLab_chemistryanalytical_7();
    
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
