<?php
// CFS Cost Engineering
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Cost Engineering | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Cost Engineering: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Mastering the high-stakes financial physics of semiconductor manufacturing: photomask set NRE amortization, commercial wafer contract pricing across 28nm to 2nm, defect yield learning curves, OSAT advanced packaging costs, automated test equipment (ATE) cost per second, and hyperscale silicon Total Cost of Ownership (TCO).">
    <link rel="canonical" href="https://www.chipfoundryservices.com/costengineering.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Cost Engineering | CFS Masterclasses">
    <meta property="og:description" content="Mastering the high-stakes financial physics of semiconductor manufacturing: photomask set NRE amortization, commercial wafer contract pricing across 28nm to 2nm, defect yield learning curves, OSAT advanced packaging costs, automated test equipment (ATE) cost per second, and hyperscale silicon Total Cost of Ownership (TCO).">
    <meta property="og:url" content="https://www.chipfoundryservices.com/costengineering.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php" style="color: #76b900; font-weight: 700;">Cost <span class="univ-badge">Active</span></a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Photomask NRE Amortization, Wafer Fab Pricing & Packaging Economics
    </div>
    <h1>Cost Engineering</h1>
    <p>Mastering the high-stakes financial physics of semiconductor manufacturing: photomask set NRE amortization, commercial wafer contract pricing across 28nm to 2nm, defect yield learning curves, OSAT advanced packaging costs, automated test equipment (ATE) cost per second, and hyperscale silicon Total Cost of Ownership (TCO).</p>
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

<!-- LEVEL 1: FROM SAND TO BILLIONS: CHIP ECONOMICS BASICS -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">From Sand to Billions: Chip Economics Basics</div>
            <div class="level-subtitle">Discover why printing microchips costs millions upfront, how selling millions of chips makes them cheap, and why a tiny defect ruins the party.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Million-Dollar Cookie Cutter</h3>
                <p>Imagine buying a custom cookie cutter made of diamond that costs $10 million dollars! If you only bake one cookie, that cookie costs $10 million dollars. But if you bake 100 million cookies, the cutter costs only 10 cents per cookie!</p>
                <p>In semiconductor manufacturing, that diamond cookie cutter is called a <strong>Photomask Set</strong>. Creating the masks for a leading-edge chip costs tens of millions of dollars upfront. High-volume production amortizes this fixed cost down to pennies per chip.</p>
                <ul>
                    <li><strong>Non-Recurring Engineering (NRE):</strong> One-time upfront costs (mask sets, EDA software licenses, engineering salaries).</li><li><strong>Unit Cost:</strong> The actual cost to manufacture one additional physical chip.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost per Chip} = \frac{\text{Total NRE Masks \& Design}}{\text{Production Volume } Q} + \text{Marginal Unit Cost}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>The Price of a Silicon Dinner Plate</h3>
                <p>Transistors are manufactured on large circular discs of ultrapure silicon called <strong>Wafers</strong>. A mature 28nm wafer might cost $3,000 from a commercial foundry like TSMC.</p>
                <p>However, a leading-edge 3nm or 2nm wafer using advanced Extreme Ultraviolet (EUV) lithography scanners costs over $20,000 per wafer! Maximizing the number of good chips cut from each wafer is the number one goal of cost engineering.</p>
                <ul>
                    <li><strong>Wafer Price:</strong> Varies from $1,500 on mature 65nm nodes to $>\$22,000$ on 3nm nodes.</li><li><strong>Foundry Margins:</strong> Leading foundries invest billions in megafabs and charge premiums for cutting-edge density.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wafer Cost Factor} \propto (\text{EUV Layer Count}) \times (\text{Deposition Steps}) \times (\text{Fab Capital Cost})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>The Defect Tax: Paying for Garbage</h3>
                <p>When a wafer finishes its 3-month journey through the cleanroom fab, not every chip works. If a wafer has 500 dies and 100 of them have defects and get thrown into the trash, you still had to pay for all 500 dies!</p>
                <p>The percentage of working chips is the <strong>Yield</strong>. If your yield is 80%, the working chips must carry the financial cost of the 20% dead chips. Improving yield directly lowers chip cost without changing the hardware design.</p>
                <ul>
                    <li><strong>Die Yield ($Y$):</strong> Good dies divided by total gross dies printed on the wafer.</li><li><strong>Yield Learning Curve:</strong> Yield starts low (30–40%) when a process is new and climbs to >90% as engineers tune the machines.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{True Die Cost} = \frac{\text{Gross Die Manufacturing Cost}}{\text{Yield } Y}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Cost Lab 1</div>
            <div class="lab-title">NRE Mask Amortization & Volume Break-Even Sandbox</div>
            <div class="lab-subtitle">Adjust production volume, photomask NRE budget, and wafer cost to observe unit cost amortization curves and break-even thresholds.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Mask NRE Budget ($ Millions)</span><span class="ctrl-val" id="cst1_nre_val">15 $M</span></div>
                    <input type="range" class="ctrl-slider" id="cst1_nre" min="2" max="50" step="2" value="15" oninput="document.getElementById('cst1_nre_val').innerText = this.value + ' $M'; updateLab_costengineering_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Production Volume (Units)</span><span class="ctrl-val" id="cst1_vol_val">500000 units</span></div>
                    <input type="range" class="ctrl-slider" id="cst1_vol" min="50000" max="2000000" step="50000" value="500000" oninput="document.getElementById('cst1_vol_val').innerText = this.value + ' units'; updateLab_costengineering_1();">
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
                <div class="ro-label">NRE Amortized per Unit</div>
                <div class="ro-val" id="cst1_nre_per_chip">$30.00 / Chip</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total Unit Cost (w/ Fab)</div>
                <div class="ro-val" id="cst1_total_cost">$42.50 / Chip</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Economic Viability</div>
                <div class="ro-val" id="cst1_status">Commercial Mass Production</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Assessment</div>
            <div class="quiz-title">Semiconductor Cost Basics Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l1_q1">
            <div class="quiz-q-text">What does Non-Recurring Engineering (NRE) represent in semiconductor financial modeling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l1_q1', 0)">A) One-time upfront capital expenses such as photomask tooling, design team salaries, and verification compute</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l1_q1', 1)">B) The monthly electric bill of the cleanroom</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l1_q1', 2)">C) The cost of packaging each individual chip in plastic</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l1_q1', 3)">D) The cost of shipping boxes across the ocean</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l1_q2">
            <div class="quiz-q-text">If a photomask set costs $20 million and the fab produces 200,000 chips, what is the NRE cost contribution per chip?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l1_q2', 0)">A) $100 per chip</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l1_q2', 1)">B) $10 per chip</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l1_q2', 2)">C) $1 per chip</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l1_q2', 3)">D) $1,000 per chip</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l1_q3">
            <div class="quiz-q-text">Why does a factory-wide yield improvement from 50% to 90% dramatically reduce product cost?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l1_q3', 0)">A) Nearly twice as many good working chips are produced from the exact same expensive wafer, almost cutting unit cost in half</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l1_q3', 1)">B) The foundry refunds 50% of the money</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l1_q3', 2)">C) The wafer becomes physically larger</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l1_q3', 3)">D) The speed of light doubles inside the silicon</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Cost Engineering Apprentice</h4>
            <p>Conferred for mastering the fundamentals of photomask NRE amortization, wafer fabrication pricing, and defect yield economics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscst1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: MULTI-PROJECT WAFER (MPW) SHUTTLES VS FULL MASK SETS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Multi-Project Wafer (MPW) Shuttles vs Full Mask Sets</div>
            <div class="level-subtitle">Learn how startups tape out chips for cheap by sharing photomasks on shuttle runs, and calculate break-even production volumes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Silicon Carpool: Multi-Project Wafers (MPW)</h3>
                <p>If you are a university lab or an early-stage hardware startup, you don't have $10 million to buy a dedicated mask set just to test a prototype. You need a <strong>Multi-Project Wafer (MPW) Shuttle</strong>!</p>
                <p>An MPW shuttle is like a carpool: 20 to 40 different companies share the exact same reticle field on the photomask. Each company gets a tiny sub-block (e.g. $5\text{ mm} \times 5\text{ mm}$) and splits the mask cost!</p>
                <ul>
                    <li><strong>Shuttle Cost:</strong> Prototyping costs drop from millions to roughly $50,000 to $200,000.</li><li><strong>Sample Yield:</strong> Each shuttle run delivers roughly 50 to 100 prototype test chips for lab verification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MPW Cost} \approx \frac{\text{Total Reticle Mask Cost}}{N_{\text{participants}}} + \text{Handling Fee}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>The Shuttle-to-Production Break-Even Threshold</h3>
                <p>While MPW shuttles are fantastic for prototyping, they are completely unsuitable for commercial mass production. Why? Because on an MPW, you only get a handful of dies per wafer, making the unit cost per chip absurdly high ($1,000+ per chip!).</p>
                <p>Cost engineers calculate the <strong>Volume Break-Even Point</strong>: the exact production quantity where investing in a dedicated full mask set becomes cheaper than purchasing additional shuttle slots.</p>
                <ul>
                    <li><strong>Shuttle Regime ($Q < 10,000$):</strong> Low volume, zero full mask tooling risk.</li><li><strong>Dedicated Mask Regime ($Q > 20,000$):</strong> Amortizes full mask set across high volume to unlock low wafer unit prices.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{\text{break-even}} = \frac{\text{Cost}_{\text{Full Mask}} - \text{Cost}_{\text{MPW}}}{\text{Unit Cost}_{\text{MPW}} - \text{Unit Cost}_{\text{Dedicated}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Node Selection Economics: 28nm vs 3nm</h3>
                <p>Newer technology nodes are not always cheaper! A 28nm planar wafer costs ~$3,000 with a $1.5M mask set, while a 3nm GAA wafer costs ~$22,000 with a $35M mask set.</p>
                <p>If your product is a low-power microcontroller or display driver with only 5 million gates, choosing 3nm is financial suicide! Cost engineers match the silicon gate density to the sweet spot of the market price envelope.</p>
                <ul>
                    <li><strong>28nm Sweet Spot:</strong> Lowest cost-per-transistor for legacy analog, IoT, and embedded controllers.</li><li><strong>3nm/2nm Premium:</strong> Justified exclusively for massive server processors and flagship smartphone SoCs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost per Million Gates} = \frac{\text{Wafer Cost}}{\text{DPW} \times Y \times \text{Gate Density}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Cost Lab 2</div>
            <div class="lab-title">MPW Shuttle vs Dedicated Mask Run Break-Even Solver</div>
            <div class="lab-subtitle">Simulate break-even curves between shared MPW shuttle prototyping and dedicated full-mask production runs.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>MPW Shuttle Slot Cost ($k)</span><span class="ctrl-val" id="cst2_mpw_cost_val">150 $k</span></div>
                    <input type="range" class="ctrl-slider" id="cst2_mpw_cost" min="50" max="300" step="25" value="150" oninput="document.getElementById('cst2_mpw_cost_val').innerText = this.value + ' $k'; updateLab_costengineering_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Full Mask Set Cost ($M)</span><span class="ctrl-val" id="cst2_full_mask_val">4.0 $M</span></div>
                    <input type="range" class="ctrl-slider" id="cst2_full_mask" min="1.0" max="15.0" step="1.0" value="4.0" oninput="document.getElementById('cst2_full_mask_val').innerText = this.value + ' $M'; updateLab_costengineering_2();">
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
                <div class="ro-label">Production Break-Even Volume</div>
                <div class="ro-val" id="cst2_breakeven">18,400 Units</div>
            </div>            <div class="readout-item">
                <div class="ro-label">TCO at 50,000 Units</div>
                <div class="ro-val" id="cst2_at_50k">Dedicated Saves $1.2M</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Strategy Recommendation</div>
                <div class="ro-val" id="cst2_recommendation">Shuttle for Rev A, Dedicated for Rev B</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Assessment</div>
            <div class="quiz-title">MPW Shuttles & Node Economics Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l2_q1">
            <div class="quiz-q-text">What is the primary commercial purpose of a Multi-Project Wafer (MPW) shuttle run?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l2_q1', 0)">A) To allow multiple companies to share a single reticle mask set, reducing prototype verification costs by up to 95%</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l2_q1', 1)">B) To transport wafers across the Pacific Ocean on cargo ships</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l2_q1', 2)">C) To manufacture millions of consumer smartphones</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l2_q1', 3)">D) To test the strength of the packaging boxes</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l2_q2">
            <div class="quiz-q-text">Why isn't an MPW shuttle suitable for shipping 1 million commercial units to customers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l2_q2', 0)">A) Each wafer produces only a few dozen samples of your die, making high-volume manufacturing via shuttles ridiculously expensive and capacity-constrained</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l2_q2', 1)">B) Shuttle chips stop working after 30 days</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l2_q2', 2)">C) The foundry owns the copyright to all shuttle chips</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l2_q2', 3)">D) Shuttle chips cannot run Linux</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l2_q3">
            <div class="quiz-q-text">Why is mature 28nm planar technology often referred to as the 'evergreen sweet spot' of semiconductor cost?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l2_q3', 0)">A) It was the last planar transistor node before expensive 3D FinFETs and multi-patterning, providing the lowest capital cost per gate for non-compute SoCs</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l2_q3', 1)">B) It was painted green by the foundry</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l2_q3', 2)">C) It requires zero electricity to run</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l2_q3', 3)">D) It can only be used to design solar panels</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Semiconductor Prototyping & MPW Specialist</h4>
            <p>Conferred for competence in Multi-Project Wafer shuttle economics, break-even production modeling, and technology node financial selection.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscst2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: OSAT PACKAGING & AUTOMATED TEST (ATE) ECONOMICS -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">OSAT Packaging & Automated Test (ATE) Economics</div>
            <div class="level-subtitle">Discover post-fab manufacturing costs: wafer sort probe testing, Outsourced Semiconductor Assembly and Test (OSAT), and test seconds pricing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Wafer Sort & Die Probe Testing</h3>
                <p>Before a wafer is sliced into individual chips with a diamond saw, an automated testing machine called a <strong>Wafer Prober</strong> presses microscopic probe needles onto the electrical pads of every die on the wafer.</p>
                <p>The prober runs diagnostic electrical tests to determine which dies work and which are dead. Dead dies are marked in a digital wafer map so the packaging factory doesn't waste money putting an expensive package around a broken chip!</p>
                <ul>
                    <li><strong>Known Good Die (KGD):</strong> Verified functional silicon required before advanced multi-die packaging.</li><li><strong>Probe Card:</strong> Precision needle interface carrying hundreds of high-speed test signals.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wafer Probe Cost} = (\text{Test Time per Die}) \times (\text{Gross DPW}) \times (\text{ATE Hourly Rate})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Outsourced Assembly & Packaging (OSAT)</h3>
                <p>Once tested, the wafer is sent to an <strong>OSAT (Outsourced Semiconductor Assembly and Test)</strong> facility (such as ASE or Amkor). The wafer is ground down to thin silicon, diced into chips, and mounted into its final package.</p>
                <p>Packaging cost varies wildly: a simple plastic quad flat pack (QFP) for a toy costs 5 cents. But a high-density 12-layer Ball Grid Array (FC-BGA) with substrate redistribution layers and heat spreader costs $15 to $50 per chip!</p>
                <ul>
                    <li><strong>Wire Bond vs Flip-Chip:</strong> Flip-chip uses micro-bumps directly across the die face for high I/O density.</li><li><strong>Substrate Cost:</strong> Organic build-up packaging substrates account for over 60% of total packaging expense.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Packaging Cost} = \text{Substrate} + \text{Assembly Labor} + \text{Encapsulation} + \text{Thermal Interface (TIM)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Automatic Test Equipment (ATE): The Seconds Race</h3>
                <p>The final packaged chip must be tested on a multi-million-dollar <strong>Automated Test Equipment (ATE)</strong> platform (such as Advantest or Teradyne). ATE machine time costs roughly $0.03 to $0.10 per second!</p>
                <p>If testing a complex processor takes 60 seconds on the tester, testing alone adds $4.00 to the cost of every single chip! Test engineers optimize Design-for-Test (DFT) scan chains and built-in self-test (BIST) to compress test time from 60 seconds down to 12 seconds.</p>
                <ul>
                    <li><strong>Scan Compression:</strong> Compresses millions of test vectors to run simultaneously across pins.</li><li><strong>Multi-Site Testing:</strong> Testing 4, 8, or 16 chips in parallel on the tester socket simultaneously.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Test Cost per Unit} = \frac{\text{Test Time (seconds)} \times \text{Rate per Second}}{\text{Number of Parallel Test Sites}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Cost Lab 3</div>
            <div class="lab-title">ATE Test Time & Multi-Site Parallelism Cost Simulator</div>
            <div class="lab-subtitle">Adjust ATE tester hourly rates, test duration in seconds, and multi-site parallelism to evaluate post-fab test cost per chip.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Test Duration per Chip (sec)</span><span class="ctrl-val" id="cst3_test_sec_val">25 sec</span></div>
                    <input type="range" class="ctrl-slider" id="cst3_test_sec" min="5" max="60" step="5" value="25" oninput="document.getElementById('cst3_test_sec_val').innerText = this.value + ' sec'; updateLab_costengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Multi-Site Parallelism</span><span class="ctrl-val" id="cst3_parallel_val">4 sites</span></div>
                    <input type="range" class="ctrl-slider" id="cst3_parallel" min="1" max="16" step="1" value="4" oninput="document.getElementById('cst3_parallel_val').innerText = this.value + ' sites'; updateLab_costengineering_3();">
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
                <div class="ro-label">ATE Test Cost per Unit</div>
                <div class="ro-val" id="cst3_cost_per_chip">$0.42 / Chip</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Annual Test Expense (10M Units)</div>
                <div class="ro-val" id="cst3_annual_ate">$4.2 Million</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Savings via 4x Parallelism</div>
                <div class="ro-val" id="cst3_reduction">75% Test Cost Cut</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Assessment</div>
            <div class="quiz-title">Packaging & ATE Testing Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l3_q1">
            <div class="quiz-q-text">Why is multi-site testing (testing 4 or 8 chips in parallel) widely used in high-volume semiconductor production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l3_q1', 0)">A) It divides the expensive automated test equipment (ATE) machine time cost across multiple chips simultaneously, drastically cutting test cost per unit</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l3_q1', 1)">B) It makes the chips 4x faster</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l3_q1', 2)">C) It heats the cleanroom during winter</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l3_q1', 3)">D) It increases the yield of the silicon wafer</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l3_q2">
            <div class="quiz-q-text">What is the role of a 'Known Good Die' (KGD) in advanced multi-chiplet packaging?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l3_q2', 0)">A) Ensuring that every individual chiplet is 100% verified functional before assembling them together into an expensive multi-die package</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l3_q2', 1)">B) A certificate signed by the foundry CEO</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l3_q2', 2)">C) A die that has been painted with gold leaf</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l3_q2', 3)">D) A chip that has zero software bugs</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l3_q3">
            <div class="quiz-q-text">What component typically represents the majority of the financial cost of a modern Flip-Chip BGA package?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l3_q3', 0)">A) The multi-layer organic build-up packaging substrate</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l3_q3', 1)">B) The plastic packaging tray</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l3_q3', 2)">C) The solder balls</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l3_q3', 3)">D) The cardboard shipping box</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: OSAT Packaging & Test Cost Specialist</h4>
            <p>Conferred for competence in wafer probe sorting, Known Good Die (KGD) economics, OSAT packaging substrates, and ATE test seconds optimization.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscst3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: WAFER COST ROLL-UP & BOM COST MODELING -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • College BS</div>
            <div class="level-title">Wafer Cost Roll-Up & BOM Cost Modeling</div>
            <div class="level-subtitle">Build comprehensive bottom-up silicon financial models: raw wafer, litho layer passes, OSAT yield loss, margin markup, and Bill-of-Materials (BOM).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Bottom-Up Wafer Cost Estimation</h3>
                <p>How does a foundry establish a $18,000 price tag for a 3nm wafer? A wafer's fabrication cost is the mathematical sum of all physical process steps: photolithography exposures, chemical vapor deposition (CVD), plasma etching, ion implantation, chemical mechanical planarization (CMP), and metrology inspection.</p>
                <p>In a 3nm flow with 80 mask layers, each EUV exposure step costs roughly $80 to $120 due to the amortized depreciation of $350M ASML Twinscan scanners, 500W laser power consumption, and pelicle replacement costs.</p>
                <ul>
                    <li><strong>Process Step Aggregation:</strong> $\text{Cost}_{\text{wafer}} = \sum (\text{Tool Depreciation} + \text{Consumables} + \text{Labor} + \text{Cleanroom Overhead})$.</li><li><strong>EUV Cost Driver:</strong> EUV layers represent over 50% of the total lithography processing cost.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wafer Cost} = C_{\text{substrate}} + \sum_{i=1}^{N_{\text{layers}}} \left(C_{\text{litho}, i} + C_{\text{etch}, i} + C_{\text{dep}, i} + C_{\text{metrology}, i}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Full Bill-of-Materials (BOM) Roll-Up</h3>
                <p>The final product cost sold to customers is the complete <strong>Bill-of-Materials (BOM)</strong>. This encompasses the silicon die, package substrate, passive decoupling capacitors, thermal interface material (TIM), copper heat slug, testing, and yield loss at each stage.</p>
                <p>Yield loss is cumulative: if wafer fab yield is 85%, probe test yield is 98%, packaging assembly yield is 96%, and final test yield is 97%, the net compound yield is $0.85 \times 0.98 \times 0.96 \times 0.97 = 77.5\%$.</p>
                <ul>
                    <li><strong>Cumulative Yield:</strong> $Y_{\text{total}} = Y_{\text{fab}} \times Y_{\text{probe}} \times Y_{\text{assembly}} \times Y_{\text{final\_test}}$.</li><li><strong>Package Scrap:</strong> Assembling a good die into a bad substrate wastes the good die!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Unit BOM Cost} = \frac{\frac{\text{Wafer Cost}}{\text{DPW} \cdot Y_{\text{fab}}} + \text{Cost}_{\text{probe}}}{Y_{\text{assembly}}} + \frac{\text{Cost}_{\text{package}} + \text{Cost}_{\text{final\_test}}}{Y_{\text{final\_test}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Gross Margin & ASP Pricing Strategy</h3>
                <p>A fabless semiconductor company (like NVIDIA, AMD, or Qualcomm) cannot sell chips at BOM cost. To fund billion-dollar R&D for the next architecture, companies target <strong>Gross Margins</strong> between 50% and 75%.</p>
                <p>The <strong>Average Selling Price (ASP)</strong> is calculated from the BOM cost and target gross margin: $\text{ASP} = \frac{\text{BOM Cost}}{1 - \text{Gross Margin}}$. If a chip costs \$100 to build and the target gross margin is 65%, the ASP must be $$\text{ASP} = \frac{\$100}{1 - 0.65} = \$285.71$$.</p>
                <ul>
                    <li><strong>Gross Margin Formula:</strong> $\text{GM} = \frac{\text{ASP} - \text{BOM}}{\text{ASP}} \times 100\%$.</li><li><strong>Volume Discounting:</strong> Large customers (Apple, Microsoft) negotiate tiered volume ASP discounts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ASP} = \frac{\text{Unit BOM Cost}}{1 - \text{Target Gross Margin}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Cost Lab 4</div>
            <div class="lab-title">Comprehensive Full-Chip BOM & ASP Pricing Calculator</div>
            <div class="lab-subtitle">Calculate end-to-end unit economics from wafer fab yield, substrate packaging, test time, and corporate gross margin targets.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wafer Fab Price ($)</span><span class="ctrl-val" id="cst4_wafer_price_val">16000 $</span></div>
                    <input type="range" class="ctrl-slider" id="cst4_wafer_price" min="3000" max="25000" step="1000" value="16000" oninput="document.getElementById('cst4_wafer_price_val').innerText = this.value + ' $'; updateLab_costengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Good Dies Per Wafer</span><span class="ctrl-val" id="cst4_dpw_val">350 dies</span></div>
                    <input type="range" class="ctrl-slider" id="cst4_dpw" min="50" max="800" step="50" value="350" oninput="document.getElementById('cst4_dpw_val').innerText = this.value + ' dies'; updateLab_costengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Gross Margin (%)</span><span class="ctrl-val" id="cst4_margin_val">60%</span></div>
                    <input type="range" class="ctrl-slider" id="cst4_margin" min="40" max="80" step="5" value="60" oninput="document.getElementById('cst4_margin_val').innerText = this.value + '%'; updateLab_costengineering_4();">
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
                <div class="ro-label">Bare Die Cost</div>
                <div class="ro-val" id="cst4_bare_die">$45.71 / Die</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total Packaged BOM Cost</div>
                <div class="ro-val" id="cst4_bom_cost">$68.20 / Chip</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Target Selling Price (ASP)</div>
                <div class="ro-val" id="cst4_asp">$170.50 / Chip</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Assessment</div>
            <div class="quiz-title">BOM & ASP Modeling Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l4_q1">
            <div class="quiz-q-text">If a packaged microchip costs $60 to manufacture (BOM cost) and the company requires a 70% gross margin, what must its Average Selling Price (ASP) be?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l4_q1', 0)">A) $200.00</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l4_q1', 1)">B) $102.00</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l4_q1', 2)">C) $70.00</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l4_q1', 3)">D) $42.00</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l4_q2">
            <div class="quiz-q-text">If wafer fab yield is 90%, probe yield is 95%, assembly yield is 95%, and final test yield is 98%, what is the net compound manufacturing yield?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l4_q2', 0)">A) Roughly 79.6%</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l4_q2', 1)">B) Exactly 90.0%</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l4_q2', 2)">C) 100.0%</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l4_q2', 3)">D) 50.0%</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l4_q3">
            <div class="quiz-q-text">Why do ASML Extreme Ultraviolet (EUV) lithography layers drive up wafer fabrication cost so dramatically?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l4_q3', 0)">A) EUV scanners cost >$350 million each, consume hundreds of kilowatts of electrical power, and require expensive carbon nanotube pellicles</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l4_q3', 1)">B) EUV uses liquid gold instead of light</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l4_q3', 2)">C) EUV can only operate during full moons</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l4_q3', 3)">D) EUV scanners must be discarded after processing 100 wafers</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Bachelor of Semiconductor Financial & Cost Engineering</h4>
            <p>Conferred for rigorous mathematical derivation of wafer cost roll-ups, multi-stage cumulative yield modeling, and gross margin ASP optimization.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscst4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: 2.5D COWOS & 3D CHIPLET ADVANCED PACKAGING ECONOMICS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's MS</div>
            <div class="level-title">2.5D CoWoS & 3D Chiplet Advanced Packaging Economics</div>
            <div class="level-subtitle">Model silicon interposer costs, CoWoS substrate yield, high-bandwidth memory (HBM) stacking costs, and chiplet modularity savings.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Silicon Interposer & CoWoS Cost Physics</h3>
                <p>In flagship AI GPUs (such as NVIDIA H100/B200), compute dies and High-Bandwidth Memory (HBM3e) stacks are mounted onto a massive passive silicon bridge: the <strong>Silicon Interposer (TSMC CoWoS-S)</strong>.</p>
                <p>Modern interposers exceed 3x the maximum reticle size ($>2,500\text{ mm}^2$)! An interposer that large yields barely 25 to 30 units per 300mm wafer. Defect particles on the interposer waste the entire assembly. Interposer fabrication and bonding adds $300 to $800 to every processor package.</p>
                <ul>
                    <li><strong>Multi-Reticle Stitching:</strong> Exposing multiple lithography fields seamlessly to create massive interposers.</li><li><strong>Substrate Bottleneck:</strong> Global shortages of advanced packaging substrates set the ceiling on AI industry supply.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost}_{\text{interposer}} = \frac{\text{Interposer Wafer Cost}}{\text{DPW}_{\text{interposer}} \times Y_{\text{interposer}}} + \text{TSV Processing}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>High-Bandwidth Memory (HBM) Cost Explosion</h3>
                <p>High-Bandwidth Memory (HBM) is not standard commodity DRAM. An 8-high or 12-high HBM3e cube consists of 8 to 12 individual DRAM dies stacked vertically, connected by over 5,000 Through-Silicon Vias (TSVs), bonded onto a high-speed base logic die.</p>
                <p>Because stacking 12 dies compounds yield ($Y_{\text{stack}} = Y_{\text{die}}^{12}$), HBM costs roughly 3x to 5x more per gigabyte than standard DDR5 memory! A single 192GB HBM3e configuration can cost over $2,500—often exceeding the cost of the main compute silicon itself.</p>
                <ul>
                    <li><strong>Through-Silicon Via (TSV):</strong> Deep vertical copper interconnects drilled through thinned silicon wafers.</li><li><strong>Memory Cost Dominance:</strong> HBM accounts for over 50% of the total silicon BOM in frontier AI accelerators.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost}_{\text{HBM Cube}} = \frac{N_{\text{dies}} \cdot \text{Cost}_{\text{DRAM\_die}} + \text{Cost}_{\text{base\_die}}}{Y_{\text{stacking}}} + \text{Advanced Assembly}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>The Modular Chiplet Economic Equation</h3>
                <p>When does breaking a monolithic die into chiplets actually save money? Chiplets introduce an 'Advanced Packaging Tax': while smaller dies have higher defect yield, you must pay extra for the silicon interposer, high-density substrate, and die-to-die PHY test interfaces.</p>
                <p>Cost engineers solve the <strong>Chiplet Economic Equation</strong>: chiplets save money when the silicon yield savings on expensive leading-edge silicon exceed the packaging tax of the substrate and assembly.</p>
                <ul>
                    <li><strong>Crossover Area:</strong> Chiplets become economically mandatory when total active silicon area exceeds 600–700 mm².</li><li><strong>IP Reuse Leverage:</strong> Reusing a pre-designed I/O chiplet across multiple products avoids paying multiple $20M mask sets.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta \text{Profit} = \text{Yield Savings}(\text{Smaller Dies}) - \text{Cost}_{\text{Interposer}} - \text{Cost}_{\text{D2D Overhead}} > 0$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Cost Lab 5</div>
            <div class="lab-title">CoWoS Interposer & HBM Stacking Financial Sandbox</div>
            <div class="lab-subtitle">Simulate CoWoS interposer size scaling, HBM memory stack counts, and chiplet assembly yield compounding.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Interposer Reticle Size</span><span class="ctrl-val" id="cst5_interposer_size_val">2.5x Reticle</span></div>
                    <input type="range" class="ctrl-slider" id="cst5_interposer_size" min="1.0" max="3.5" step="0.5" value="2.5" oninput="document.getElementById('cst5_interposer_size_val').innerText = this.value + 'x Reticle'; updateLab_costengineering_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>HBM3e Stacks (8-Hi Cubes)</span><span class="ctrl-val" id="cst5_hbm_count_val">6 stacks</span></div>
                    <input type="range" class="ctrl-slider" id="cst5_hbm_count" min="4" max="8" step="2" value="6" oninput="document.getElementById('cst5_hbm_count_val').innerText = this.value + ' stacks'; updateLab_costengineering_5();">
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
                <div class="ro-label">Interposer Substrate Cost</div>
                <div class="ro-val" id="cst5_interposer_cost">$480 / Unit</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total HBM Memory Cost</div>
                <div class="ro-val" id="cst5_hbm_total">$1,950 / System</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total Advanced Module Cost</div>
                <div class="ro-val" id="cst5_total_module">$3,280 / Accelerator</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Assessment</div>
            <div class="quiz-title">Advanced Packaging & HBM Economics Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l5_q1">
            <div class="quiz-q-text">Why does High-Bandwidth Memory (HBM) cost 3x to 5x more per gigabyte than standard DDR5 memory?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l5_q1', 0)">A) HBM requires stacking 8 to 12 thinned DRAM dies vertically using thousands of TSVs, where yield loss compounds across every stacked layer</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l5_q1', 1)">B) Because HBM is manufactured exclusively on the moon</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l5_q1', 2)">C) Because DRAM companies have agreed to fix prices</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l5_q1', 3)">D) Because HBM requires gold bonding wires</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l5_q2">
            <div class="quiz-q-text">What is the 'Advanced Packaging Tax' in chiplet architecture financial analysis?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l5_q2', 0)">A) The additional cost of silicon interposers, packaging substrates, die-to-die PHY area, and multi-die test complexity incurred when splitting a monolithic die</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l5_q2', 1)">B) A government tariff on microchips imported from Asia</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l5_q2', 2)">C) An annual software subscription fee paid to the EDA vendor</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l5_q2', 3)">D) The cost of package disposal recycling</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l5_q3">
            <div class="quiz-q-text">Why do interposers larger than 2x or 3x the standard lithography reticle size suffer steep cost curves?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l5_q3', 0)">A) Because very few fit on a 300mm wafer (e.g. only 20-30 gross units), and multi-reticle lithography stitching requires multiple exposures with high defect risk</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l5_q3', 1)">B) Because silicon wafers cannot be cut with diamond saws</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l5_q3', 2)">C) Because large interposers are illegal under international trade agreements</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l5_q3', 3)">D) Because large interposers cannot conduct electricity</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Advanced Packaging & Chiplet Economics</h4>
            <p>Conferred for advanced expertise in CoWoS silicon interposer cost modeling, HBM 3D stack yield economics, and modular chiplet trade-off formulations.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscst5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: FAB CAPACITY ALLOCATION & LONG-TERM WAFER AGREEMENTS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • PhD / Post-Doc</div>
            <div class="level-title">Fab Capacity Allocation & Long-Term Wafer Agreements</div>
            <div class="level-subtitle">Investigate foundry take-or-pay wafer service agreements (WSA), fab depreciation accounting, yield learning curves, and multi-billion-dollar CapEx risk.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Foundry Take-or-Pay Wafer Service Agreements (WSA)</h3>
                <p>Building an advanced 3nm megafab costs between $15 billion and $20 billion. Because foundries cannot risk having a $20B factory sit idle during market downturns, they negotiate multi-year <strong>Take-or-Pay Wafer Service Agreements (WSA)</strong> with tier-1 customers (Apple, Qualcomm, NVIDIA).</p>
                <p>Under a Take-or-Pay contract, the customer commits to purchasing a guaranteed number of wafer starts per month (e.g. 20,000 wafers/month). If customer demand falls and they fail to take the wafers, they must still pay 80% to 100% of the contract value!</p>
                <ul>
                    <li><strong>Capacity Reservation:</strong> Guaranteed fab slots during global semiconductor shortages.</li><li><strong>Financial Downside Risk:</strong> Inability to cancel wafer orders during consumer electronics inventory gluts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Obligation} = \max(Q_{\text{actual}}, Q_{\text{guaranteed}}) \cdot P_{\text{contract}} - \text{Mitigation Credit}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Wright's Law & The Semiconductor Yield Learning Curve</h3>
                <p>When a new semiconductor process node is introduced, initial die yield is often below 30%. Over the next 18 months, yield climbs to 90% as fab engineers identify defect mechanisms using inline metrology and electron beam inspection.</p>
                <p>This phenomenon follows <strong>Wright's Law of Learning by Doing</strong>: the defect density $D_0$ decreases as a power-law function of the cumulative number of wafers processed by the fab: $D_0(W) = D_{0, \text{init}} \cdot W^{-b}$.</p>
                <ul>
                    <li><strong>Learning Rate ($b$):</strong> Typically 0.2 to 0.35 in world-class commercial megafabs.</li><li><strong>Early Adopter Tax:</strong> The first customer to tape out on a new node pays the highest cost for immature yield.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D_0(W_{\text{cumulative}}) = D_{0, \text{start}} \times \left(\frac{W_{\text{cumulative}}}{W_0}\right)^{-b} \quad\implies\quad \text{Defect Learning Curve}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Megafab Depreciation & Cash Cost Economics</h3>
                <p>Semiconductor manufacturing equipment is depreciated on corporate balance sheets over 3 to 5 years using straight-line depreciation. During the first 3 years, depreciation accounts for over 60% of the cost of every wafer!</p>
                <p>Once a fab is fully depreciated (e.g. mature 28nm fabs after 5 years), the fixed equipment cost drops to ZERO! The foundry can continue printing wafers for pure variable cash cost ($300 to $500 per wafer for raw materials and electricity), generating astronomical free cash flows.</p>
                <ul>
                    <li><strong>Cash Cost:</strong> Variable cost of raw wafers, chemicals, gases, and power.</li><li><strong>Fully Depreciated Fabs:</strong> The primary reason mature process nodes remain wildly profitable for decades.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wafer Price} = \text{Cash Cost} + \text{Depreciation Overhead} + \text{R\&D Levy} + \text{Profit Margin}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Cost Lab 6</div>
            <div class="lab-title">Yield Learning Curve & Fab Depreciation Simulator</div>
            <div class="lab-subtitle">Simulate Wright's Law defect reduction over cumulative wafer volume and calculate cash cost vs fully loaded depreciation margins.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cumulative Wafers Processed</span><span class="ctrl-val" id="cst6_cum_wafers_val">250000 wafers</span></div>
                    <input type="range" class="ctrl-slider" id="cst6_cum_wafers" min="50000" max="1000000" step="50000" value="250000" oninput="document.getElementById('cst6_cum_wafers_val').innerText = this.value + ' wafers'; updateLab_costengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fab Operating Year</span><span class="ctrl-val" id="cst6_deprec_year_val">3 Year</span></div>
                    <input type="range" class="ctrl-slider" id="cst6_deprec_year" min="1" max="7" step="1" value="3" oninput="document.getElementById('cst6_deprec_year_val').innerText = this.value + ' Year'; updateLab_costengineering_6();">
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
                <div class="ro-label">Current Defect Density ($D_0$)</div>
                <div class="ro-val" id="cst6_d0_current">0.082 /cm²</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Matured Die Yield (150 mm²)</div>
                <div class="ro-val" id="cst6_fab_yield">88.6%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Fab Accounting Status</div>
                <div class="ro-val" id="cst6_deprec_status">Year 3 (60% Depreciated)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Assessment</div>
            <div class="quiz-title">Fab Capacity & Depreciation Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l6_q1">
            <div class="quiz-q-text">What is the financial implication of a 'Take-or-Pay' contract between a fabless chip company and a semiconductor foundry?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l6_q1', 0)">A) The customer commits to purchasing a fixed volume of wafers; if customer demand drops, they must still pay for the unpurchased capacity</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l6_q1', 1)">B) The customer can cancel wafer orders at any time with zero penalty</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l6_q1', 2)">C) The foundry must pay the customer if the chips are too fast</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l6_q1', 3)">D) The customer takes the wafers and pays only if they sell them</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l6_q2">
            <div class="quiz-q-text">What happens to the unit economics of a semiconductor fab once its multi-billion-dollar equipment is fully depreciated (after 4–5 years)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l6_q2', 0)">A) The fixed equipment depreciation expense drops to zero, allowing the foundry to print wafers for pure variable cash cost and generate massive profit margins</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l6_q2', 1)">B) The machines must be thrown in the trash</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l6_q2', 2)">C) The cleanroom loses its ISO certification</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l6_q2', 3)">D) The wafers become unreadable</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l6_q3">
            <div class="quiz-q-text">According to Wright's Law of learning curves in semiconductor fabrication, how does defect density D0 decrease?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l6_q3', 0)">A) As a power-law function of the cumulative number of wafers processed by the fab over time</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l6_q3', 1)">B) Linearly with the calendar month</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l6_q3', 2)">C) It never decreases</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l6_q3', 3)">D) Only when the fab changes its corporate logo</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Semiconductor Megafab Economics & CapEx Strategy</h4>
            <p>Conferred for pioneering doctoral research in foundry Take-or-Pay contracting, Wright's Law yield learning curve dynamics, and megafab depreciation financial modeling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscst6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: TRILLION-DOLLAR SEMICONDUCTOR CAPITAL STRATEGY & FOUNDRY GEOPOLITICS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Trillion-Dollar Semiconductor Capital Strategy & Foundry Geopolitics</div>
            <div class="level-subtitle">Lead global semiconductor capital allocation: multi-hundred-billion-dollar sovereign foundry subsidies (CHIPS Act), geopolitical concentration risk, and datacenter TCO.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Sovereign Foundry Subsidies & The US CHIPS Act</h3>
                <p>Because 90% of the world's sub-5nm advanced semiconductor manufacturing is concentrated in a single island (Taiwan), governments worldwide recognize semiconductor fabrication as a vital matter of national security and economic survival.</p>
                <p>Distinguished Fellows navigate sovereign industrial policy: the US CHIPS Act ($52B), European Chips Act (€43B), and Japan/Korea subsidies. These grants alter the financial formula by subsidizing 20% to 35% of the astronomical CapEx required to build domestic megafabs.</p>
                <ul>
                    <li><strong>CapEx Subsidies:</strong> Direct government grants and investment tax credits (ITC) offsetting cleanroom construction.</li><li><strong>Operational Cost Realities:</strong> Overcoming the 30% to 50% higher operational labor and construction cost in Western nations compared to Taiwan.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Effective CapEx} = \text{Gross CapEx} \times (1 - \text{Government Grant \%} - \text{Tax Credit \%})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Hyperscale AI Datacenter Total Cost of Ownership (TCO)</h3>
                <p>In hyperscale cloud AI datacenters (Microsoft Azure, Google Cloud, AWS, Meta), the purchase price of the silicon chip is only a fraction of the total financial equation. The real metric is <strong>Total Cost of Ownership (TCO) per Token Generated</strong>.</p>
                <p>A $30,000 AI accelerator consumes 1,000 watts of power continuously for 5 years, burning over $5,000 in electricity and requiring $8,000 in datacenter power delivery and liquid cooling infrastructure. Saving 100 watts on silicon saves millions of dollars in datacenter infrastructure CapEx!</p>
                <ul>
                    <li><strong>Power CapEx Multiplier:</strong> Each watt of IT power requires ~$15 to $20 in datacenter power and cooling infrastructure CapEx.</li><li><strong>TCO Equation:</strong> $\text{TCO} = \text{Server CapEx} + \text{Datacenter Infrastructure} + \text{Electricity OpEx} + \text{Networking}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TCO}_{\text{server}} = \text{CapEx}_{\text{hardware}} + \sum_{t=1}^{5} \frac{P_{\text{server}} \cdot \text{PUE} \cdot \text{Price}_{\text{kWh}} \cdot 8760}{(1 + r)^t}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>The Trillion-Dollar Semiconductor Frontier</h3>
                <p>By 2030, the global semiconductor industry is projected to cross $1 Trillion in annual revenue. The race requires over $500 billion in cumulative capital expenditure for Next-Gen High-NA EUV lithography scanners (costing $380M each) and sub-1nm pilot lines.</p>
                <p>The distinguished cost engineer sits at the absolute helm of global technology civilization: balancing atomic physics, manufacturing thermodynamics, corporate balance sheets, and sovereign capital to finance the computational engine of human progress.</p>
                <ul>
                    <li><strong>High-NA EUV (0.55 NA):</strong> Next-generation anamorphic magnification lithography for 1.4nm (A14) and 1nm nodes.</li><li><strong>Strategic Leadership:</strong> Unifying technical chip architecture with multi-billion-dollar corporate capital strategy.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Industry Revenue} = \sum (\text{Logic} + \text{Memory} + \text{Analog} + \text{OSAT}) \ge \$1{,}000{,}000{,}000{,}000$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Cost Lab 7</div>
            <div class="lab-title">Hyperscale AI Datacenter 5-Year TCO & Energy Calculator</div>
            <div class="lab-subtitle">Calculate 5-year hardware CapEx versus power and cooling infrastructure OpEx across a 50,000-GPU AI datacenter cluster.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Accelerator Purchase Price ($k)</span><span class="ctrl-val" id="cst7_chip_price_val">30 $k</span></div>
                    <input type="range" class="ctrl-slider" id="cst7_chip_price" min="10" max="45" step="5" value="30" oninput="document.getElementById('cst7_chip_price_val').innerText = this.value + ' $k'; updateLab_costengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Socket TDP Power (Watts)</span><span class="ctrl-val" id="cst7_tdp_watts_val">1000 W</span></div>
                    <input type="range" class="ctrl-slider" id="cst7_tdp_watts" min="500" max="1500" step="100" value="1000" oninput="document.getElementById('cst7_tdp_watts_val').innerText = this.value + ' W'; updateLab_costengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Datacenter PUE Rating</span><span class="ctrl-val" id="cst7_pue_val">1.2 PUE</span></div>
                    <input type="range" class="ctrl-slider" id="cst7_pue" min="1.1" max="1.5" step="0.05" value="1.2" oninput="document.getElementById('cst7_pue_val').innerText = this.value + ' PUE'; updateLab_costengineering_7();">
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
                <div class="ro-label">5-Yr Electricity per Socket</div>
                <div class="ro-val" id="cst7_elec_cost">$5,256 / Chip</div>
            </div>            <div class="readout-item">
                <div class="ro-label">50k-GPU Cluster 5-Yr TCO</div>
                <div class="ro-val" id="cst7_cluster_tco">$2.28 Billion</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Energy & Facility % of TCO</div>
                <div class="ro-val" id="cst7_energy_pct">34.2% of Total TCO</div>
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
        <div class="quiz-q-wrap" id="q-costengineering_l7_q1">
            <div class="quiz-q-text">Why do hyperscale AI datacenter operators evaluate processor acquisitions on 'Total Cost of Ownership (TCO) per Token' rather than raw chip purchase price?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l7_q1', 0)">A) Because electricity, power delivery infrastructure, and cooling over 5 years often exceed the initial purchase price of the silicon hardware itself</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l7_q1', 1)">B) Because cloud datacenters are not allowed to spend capital</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l7_q1', 2)">C) Because AI models only run on weekends</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l7_q1', 3)">D) Because chips are rented on monthly car leases</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l7_q2">
            <div class="quiz-q-text">What is the primary economic purpose of government semiconductor industrial subsidies such as the US CHIPS Act and European Chips Act?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l7_q2', 0)">A) To offset the 30% to 50% operational and construction CapEx cost premium of building and operating megafabs outside of East Asian semiconductor clusters</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l7_q2', 1)">B) To pay the electric bills of cryptocurrency miners</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l7_q2', 2)">C) To buy consumer smartphones for government employees</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l7_q2', 3)">D) To replace optical lithography with mechanical printing presses</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-costengineering_l7_q3">
            <div class="quiz-q-text">Why does High-NA EUV lithography (0.55 NA) cost over $350 million per scanner?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('costengineering_l7_q3', 0)">A) It requires massive anamorphic Zeiss mirrors polished to sub-angstrom atomic flatness, giant vacuum chambers, and high-power EUV laser sources to print sub-2nm features</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l7_q3', 1)">B) Because it is assembled by hand using gold screwdrivers</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l7_q3', 2)">C) Because it includes a lifetime supply of silicon wafers</button>                <button class="quiz-option" onclick="checkQuiz('costengineering_l7_q3', 3)">D) Because it has a patent on the color purple</button>
            </div>
            <div class="quiz-explanation" id="exp-costengineering_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Semiconductor Financial & Cost Engineering Fellow</h4>
            <p>Conferred for lifetime technical and economic contributions spanning 70 years of semiconductor cost engineering: from photomask amortization and MPW shuttle economics to megafab CapEx strategy and trillion-dollar foundry geopolitics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscst7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Semiconductor Financial & Cost Engineering Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CST-L1-00000000-VERIFIED</div>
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
    "costengineering_l1_q1": {
        "correct": 0,
        "exp": "Correct! NRE comprises fixed, one-time development and tooling investments that do not recur with each manufactured wafer."
    },
    "costengineering_l1_q2": {
        "correct": 0,
        "exp": "Correct! $20,000,000 / 200,000 = $100 per chip. If volume increases to 2,000,000 chips, NRE drops to $10 per chip."
    },
    "costengineering_l1_q3": {
        "correct": 0,
        "exp": "Correct! Since wafer processing costs the same regardless of how many dies work, increasing yield from 50% to 90% increases good dies by 1.8x, reducing cost per good die by 44%."
    },
    "costengineering_l2_q1": {
        "correct": 0,
        "exp": "Correct! An MPW shuttle amortizes the fixed photomask cost across dozens of participants, enabling silicon prototyping for a fraction of the cost of a full mask set."
    },
    "costengineering_l2_q2": {
        "correct": 0,
        "exp": "Correct! On an MPW, your design only occupies a small fraction of the reticle. A whole wafer yields thousands of other people's chips and only a tiny handful of yours, leading to prohibitive unit costs at scale."
    },
    "costengineering_l2_q3": {
        "correct": 0,
        "exp": "Correct! 28nm achieved full planar scaling maturity before the massive lithographic cost leaps of FinFET, HKMG multi-patterning, and EUV, making it the most cost-effective node for medium-complexity silicon."
    },
    "costengineering_l3_q1": {
        "correct": 0,
        "exp": "Correct! ATE machine time costs roughly 5 to 10 cents per second. By testing 4 or 8 devices in parallel in a multi-socket fixture, the tester cost per chip is divided by 4 or 8."
    },
    "costengineering_l3_q2": {
        "correct": 0,
        "exp": "Correct! If you package four chiplets together without verifying each as a Known Good Die, and each has 90% yield, the final package yield is 0.9\u2074 \u2248 65%, wasting expensive packaging on dead assemblies."
    },
    "costengineering_l3_q3": {
        "correct": 0,
        "exp": "Correct! High-density organic build-up substrates (ABF substrates) with 10 to 18 micro-via layers require complex laser drilling and represent over 60% of total package cost."
    },
    "costengineering_l4_q1": {
        "correct": 0,
        "exp": "Correct! ASP = BOM / (1 - Gross Margin) = $60 / (1 - 0.70) = $60 / 0.30 = $200.00. (Gross profit is $200 - $60 = $140, which is 70% of $200)."
    },
    "costengineering_l4_q2": {
        "correct": 0,
        "exp": "Correct! Cumulative yield is the product of all successive manufacturing stage yields: 0.90 \u00d7 0.95 \u00d7 0.95 \u00d7 0.98 \u2248 0.796 (79.6%)."
    },
    "costengineering_l4_q3": {
        "correct": 0,
        "exp": "Correct! EUV scanners have massive capital depreciation costs, low optical source efficiency (requiring high electrical power), and expensive consumables (tin droplets, vacuum pumps, pellicles)."
    },
    "costengineering_l5_q1": {
        "correct": 0,
        "exp": "Correct! HBM requires complex wafer thinning, etching and filling thousands of Through-Silicon Vias (TSVs), precision micro-bump thermocompression bonding, and base logic die integration. Stacking 12 dies multiplies yield risks."
    },
    "costengineering_l5_q2": {
        "correct": 0,
        "exp": "Correct! Disaggregating into chiplets improves raw silicon yield, but incurs extra costs: the silicon interposer (CoWoS), organic substrate, die-to-die PHY silicon area, and multi-die assembly yield loss."
    },
    "costengineering_l5_q3": {
        "correct": 0,
        "exp": "Correct! A 3x reticle interposer is massive (>2,500 mm\u00b2). Only ~25 fit onto a 300mm wafer. Furthermore, printing them requires stitching multiple reticle fields together, multiplying defect exposure."
    },
    "costengineering_l6_q1": {
        "correct": 0,
        "exp": "Correct! Take-or-pay contracts transfer the utilization risk of high-capital-cost megafabs to the customer: the customer guarantees payment for reserved capacity whether they use it or not."
    },
    "costengineering_l6_q2": {
        "correct": 0,
        "exp": "Correct! When equipment depreciation is complete, capital expense on the balance sheet drops to zero. Wafers can be fabricated for raw cash cost ($300-$500), yielding massive cash flow."
    },
    "costengineering_l6_q3": {
        "correct": 0,
        "exp": "Correct! Defect reduction is driven by cumulative production experience: each processed wafer provides metrology data that engineers use to identify, isolate, and eliminate particulate and process defects."
    },
    "costengineering_l7_q1": {
        "correct": 0,
        "exp": "Correct! In high-density AI datacenters, a 1000W chip consumes thousands of dollars in power and requires ~$15,000 per kW in facility cooling and power distribution CapEx. A chip that costs 20% more but uses 30% less power delivers massive TCO savings."
    },
    "costengineering_l7_q2": {
        "correct": 0,
        "exp": "Correct! Sovereign subsidies provide direct grants and tax credits to close the multi-billion-dollar cost gap of establishing domestic leading-edge megafabs, mitigating single-source geopolitical supply chain risk."
    },
    "costengineering_l7_q3": {
        "correct": 0,
        "exp": "Correct! High-NA EUV represents the pinnacle of human mechanical and optical engineering: massive mirrors polished to atomic tolerances, anamorphic magnification, and extreme laser-produced plasma (LPP) light sources."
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
        "title": "Cost Engineering Apprentice",
        "sub": "Level 1 Mastery Badge",
        "desc": "Conferred for mastering the fundamentals of photomask NRE amortization, wafer fabrication pricing, and defect yield economics."
    },
    "2": {
        "title": "Semiconductor Prototyping & MPW Specialist",
        "sub": "Level 2 Mastery Badge",
        "desc": "Conferred for competence in Multi-Project Wafer shuttle economics, break-even production modeling, and technology node financial selection."
    },
    "3": {
        "title": "OSAT Packaging & Test Cost Specialist",
        "sub": "Level 3 Mastery Badge",
        "desc": "Conferred for competence in wafer probe sorting, Known Good Die (KGD) economics, OSAT packaging substrates, and ATE test seconds optimization."
    },
    "4": {
        "title": "Bachelor of Semiconductor Financial & Cost Engineering",
        "sub": "Level 4 Mastery Badge",
        "desc": "Conferred for rigorous mathematical derivation of wafer cost roll-ups, multi-stage cumulative yield modeling, and gross margin ASP optimization."
    },
    "5": {
        "title": "Master of Advanced Packaging & Chiplet Economics",
        "sub": "Level 5 Mastery Badge",
        "desc": "Conferred for advanced expertise in CoWoS silicon interposer cost modeling, HBM 3D stack yield economics, and modular chiplet trade-off formulations."
    },
    "6": {
        "title": "Doctor of Semiconductor Megafab Economics & CapEx Strategy",
        "sub": "Level 6 Mastery Badge",
        "desc": "Conferred for pioneering doctoral research in foundry Take-or-Pay contracting, Wright's Law yield learning curve dynamics, and megafab depreciation financial modeling."
    },
    "7": {
        "title": "Distinguished Semiconductor Financial & Cost Engineering Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime technical and economic contributions spanning 70 years of semiconductor cost engineering: from photomask amortization and MPW shuttle economics to megafab CapEx strategy and trillion-dollar foundry geopolitics."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscst' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CST-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_costengineering_1() {

                    var nre = parseFloat(document.getElementById('cst1_nre').value) * 1e6;
                    var vol = parseFloat(document.getElementById('cst1_vol').value);
                    var fab_unit = 12.50; // marginal silicon + pack + test
                    var nre_per_chip = nre / vol;
                    var total = nre_per_chip + fab_unit;
                    var viability = (nre_per_chip < 15.0) ? "Mass Volume Profitable" : (nre_per_chip < 50.0 ? "Moderate Margin" : "High NRE Burden (Niche/Low Volume)");
                    document.getElementById('cst1_nre_per_chip').innerText = "$" + nre_per_chip.toFixed(2) + " / Chip";
                    document.getElementById('cst1_total_cost').innerText = "$" + total.toFixed(2) + " / Chip";
                    document.getElementById('cst1_status').innerText = viability;
                    
}
function updateLab_costengineering_2() {

                    var mpw = parseFloat(document.getElementById('cst2_mpw_cost').value) * 1e3;
                    var full = parseFloat(document.getElementById('cst2_full_mask').value) * 1e6;
                    var unit_dedicated = 15.0; // $15 per die
                    var unit_mpw = 220.0; // $220 per die on shuttle
                    var breakeven = Math.round((full - mpw) / (unit_mpw - unit_dedicated));
                    var cost_mpw_50k = mpw + 50000 * unit_mpw;
                    var cost_full_50k = full + 50000 * unit_dedicated;
                    var saving = (cost_mpw_50k - cost_full_50k) / 1e6;
                    var rec = breakeven < 30000 ? "Order Dedicated Mask Set (High ROI)" : "Prototype on Shuttle First";
                    document.getElementById('cst2_breakeven').innerText = breakeven.toLocaleString() + " Units";
                    document.getElementById('cst2_at_50k').innerText = "Dedicated Saves $" + saving.toFixed(1) + "M @ 50k";
                    document.getElementById('cst2_recommendation').innerText = rec;
                    
}
function updateLab_costengineering_3() {

                    var sec = parseFloat(document.getElementById('cst3_test_sec').value);
                    var sites = parseInt(document.getElementById('cst3_parallel').value);
                    var rate_per_sec = 0.065; // $234/hr ATE machine rate
                    var cost = (sec * rate_per_sec) / sites;
                    var annual = (cost * 10.0).toFixed(1); // 10M chips in $M
                    var saving = (100.0 - (1.0 / sites) * 100).toFixed(0);
                    document.getElementById('cst3_cost_per_chip').innerText = "$" + cost.toFixed(2) + " / Chip";
                    document.getElementById('cst3_annual_ate').innerText = "$" + annual + "M / Year (10M Units)";
                    document.getElementById('cst3_reduction').innerText = saving + "% Savings vs Single-Site";
                    
}
function updateLab_costengineering_4() {

                    var wafer = parseFloat(document.getElementById('cst4_wafer_price').value);
                    var dpw = parseFloat(document.getElementById('cst4_dpw').value);
                    var margin = parseFloat(document.getElementById('cst4_margin').value) / 100.0;
                    var bare_die = wafer / dpw;
                    var pack_test = 22.50; // Packaging + test + scrap
                    var bom = bare_die + pack_test;
                    var asp = bom / (1.0 - margin);
                    document.getElementById('cst4_bare_die').innerText = "$" + bare_die.toFixed(2) + " / Die";
                    document.getElementById('cst4_bom_cost').innerText = "$" + bom.toFixed(2) + " / Chip";
                    document.getElementById('cst4_asp').innerText = "$" + asp.toFixed(2) + " / Chip";
                    
}
function updateLab_costengineering_5() {

                    var ret = parseFloat(document.getElementById('cst5_interposer_size').value);
                    var hbm = parseInt(document.getElementById('cst5_hbm_count').value);
                    var interposer_cost = Math.round(180.0 * Math.pow(ret, 1.6));
                    var hbm_cost_per_stack = 325.0; // 8-Hi 24GB HBM3e
                    var hbm_total = hbm * hbm_cost_per_stack;
                    var compute_silicon = 850.0;
                    var total_module = compute_silicon + interposer_cost + hbm_total;
                    document.getElementById('cst5_interposer_cost').innerText = "$" + interposer_cost + " / Unit (" + ret + "x Reticle)";
                    document.getElementById('cst5_hbm_total').innerText = "$" + hbm_total.toLocaleString() + " (" + (hbm * 24) + " GB)";
                    document.getElementById('cst5_total_module').innerText = "$" + total_module.toLocaleString() + " / System BOM";
                    
}
function updateLab_costengineering_6() {

                    var W = parseFloat(document.getElementById('cst6_cum_wafers').value);
                    var yr = parseInt(document.getElementById('cst6_deprec_year').value);
                    var d0_init = 0.45;
                    var b = 0.28;
                    var d0 = (d0_init * Math.pow(W / 10000.0, -b)).toFixed(3);
                    var A_cm2 = 1.5;
                    var AD0 = A_cm2 * parseFloat(d0);
                    var y = (Math.pow((1.0 - Math.exp(-AD0)) / AD0, 2.0) * 100).toFixed(1);
                    var deprec = yr <= 5 ? "Year " + yr + " (" + (yr * 20) + "% Depreciated)" : "Fully Depreciated (Pure Cash Cow!)";
                    document.getElementById('cst6_d0_current').innerText = d0 + " /cm²";
                    document.getElementById('cst6_fab_yield').innerText = y + "% Yield";
                    document.getElementById('cst6_deprec_status').innerText = deprec;
                    
}
function updateLab_costengineering_7() {

                    var price = parseFloat(document.getElementById('cst7_chip_price').value) * 1000.0;
                    var watts = parseFloat(document.getElementById('cst7_tdp_watts').value);
                    var pue = parseFloat(document.getElementById('cst7_pue').value);
                    var kwh_rate = 0.10; // $0.10 per kWh
                    var hours_5yr = 5.0 * 8760.0;
                    var kwh_per_socket = (watts * pue / 1000.0) * hours_5yr;
                    var elec_per_socket = kwh_per_socket * kwh_rate;
                    var infra_capex_per_socket = (watts / 1000.0) * 15000.0; // $15k per kW facility capex
                    var server_overhead = 15000.0; // chassis, host CPU, networking
                    var tco_per_socket = price + server_overhead + elec_per_socket + infra_capex_per_socket;
                    var total_cluster_b = (50000.0 * tco_per_socket / 1e9).toFixed(2);
                    var energy_ratio = (((elec_per_socket + infra_capex_per_socket) / tco_per_socket) * 100).toFixed(1);
                    document.getElementById('cst7_elec_cost').innerText = "$" + Math.round(elec_per_socket).toLocaleString() + " (5-Yr Power)";
                    document.getElementById('cst7_cluster_tco').innerText = "$" + total_cluster_b + " Billion (50k Cluster)";
                    document.getElementById('cst7_energy_pct').innerText = energy_ratio + "% Facility & Power TCO";
                    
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
    updateLab_costengineering_1();
    updateLab_costengineering_2();
    updateLab_costengineering_3();
    updateLab_costengineering_4();
    updateLab_costengineering_5();
    updateLab_costengineering_6();
    updateLab_costengineering_7();
    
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
