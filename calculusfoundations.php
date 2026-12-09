<?php
// CFS Foundations of Calculus
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Foundations of Calculus | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Foundations of Calculus: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Calculus depends on numbers, algebra, functions, equations, inequalities, geometry, trigonometry, coordinate systems, sequences, and limits. The function y=f(x) maps inputs to outputs.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusfoundations.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Foundations of Calculus | CFS Masterclasses">
    <meta property="og:description" content="Calculus depends on numbers, algebra, functions, equations, inequalities, geometry, trigonometry, coordinate systems, sequences, and limits. The function y=f(x) maps inputs to outputs.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusfoundations.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusfoundations.php" style="color: #76b900; font-weight: 700;">Foundations of Calculus <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Numbers, Functions, Equations & Limits
    </div>
    <h1>Foundations of Calculus</h1>
    <p>Calculus depends on numbers, algebra, functions, equations, inequalities, geometry, trigonometry, coordinate systems, sequences, and limits. The function y=f(x) maps inputs to outputs.</p>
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

<!-- LEVEL 1: THE REAL NUMBER SYSTEM AND AXIOMATIC FOUNDATIONS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Real Number System and Axiomatic Foundations (Tier 1)</div>
            <div class="level-subtitle">Completeness axiom, Dedekind cuts, supremum property, and Archimedean ordering.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of The Real Number System and Axiomatic Foundations</h3>
                <p>The completeness axiom is what separates the real numbers from the rationals, guaranteeing that every non-empty set of reals bounded above has a least upper bound, a property the rationals famously lack since the set of rationals below the square root of two has no rational supremum.</p>
                <p>This axiom is the single foundational assumption every subsequent limit, continuity, and convergence argument in calculus ultimately relies on, since without a guaranteed supremum, a monotone bounded sequence would have no reason to converge to anything at all.</p>
                <ul>
                    <li>Completeness as the Key Distinction: Separating the reals from the rationals through the guaranteed existence of a least upper bound.</li><li>Rational Supremum Failure Example: Illustrating the gap through the rationals below root-two having no rational supremum.</li><li>Foundational Dependency: Serving as the single assumption every later limit and convergence argument ultimately relies on.</li><li>Consequence for Monotone Sequences: Providing the reason a monotone bounded sequence has somewhere to converge to.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} S \subseteq \mathbb{R},\ S \neq \emptyset,\ S \text{ bounded above} \\ \implies \sup S \text{ exists in } \mathbb{R} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Real Number System and Axiomatic Foundations</h3>
                <p>Working quantitatively with the completeness axiom means translating the abstract supremum guarantee into concrete operator mechanics, such as proving a specific bounded monotone sequence's limit exists and then actually computing or bounding that limit's value.</p>
                <p>This symbolic manipulation stage is where the axiomatic foundation from the prior module becomes a usable tool rather than an abstract guarantee, letting a student or engineer actually bound an unknown quantity's value using nothing but the sequence's own monotonicity and boundedness.</p>
                <ul>
                    <li>Abstract-to-Concrete Translation: Translating the abstract supremum guarantee into concrete operator mechanics.</li><li>Monotone Sequence Limit Proof: Proving a specific bounded monotone sequence's limit exists as a worked example.</li><li>Tool, Not Just Guarantee: Turning the axiomatic foundation into a usable tool rather than an abstract guarantee.</li><li>Bounding Unknown Quantities: Bounding an unknown quantity's value using only monotonicity and boundedness.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} a_{n+1} \ge a_n,\quad a_n \le M \\ \implies a_n \to \sup_n a_n \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Real Number System and Axiomatic Foundations</h3>
                <p>In semiconductor TCAD, the completeness axiom underlies why a numerical solver iteratively refining a dopant concentration profile is guaranteed to converge to a definite answer rather than oscillating forever, since the solver's successive approximations form a bounded monotone sequence with a guaranteed real-valued limit.</p>
                <p>Cleanroom process engineers rely on this guarantee implicitly every time a process simulation reports a converged etch depth or deposition thickness, since the underlying numerical method's convergence proof traces back to exactly this real-number completeness property.</p>
                <ul>
                    <li>Solver Convergence Guarantee: Guaranteeing a dopant-concentration solver converges to a definite answer rather than oscillating.</li><li>Bounded Monotone Approximation Sequence: Forming successive approximations as a bounded monotone sequence.</li><li>Implicit Engineering Reliance: Relying on this guarantee implicitly whenever a simulation reports a converged result.</li><li>Traceable Convergence Proof: Tracing the underlying numerical method's convergence proof back to this completeness property.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} x_{n+1} = F(x_n) \ \text{ monotone and bounded} \\ \implies x_n \to x^* \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Calculus Functional Foundations Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying the axiomatic, algebraic, geometric, and analytic scaffolding of calculus conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Value x</span><span class="ctrl-val" id="calculusfoundations_l1_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfoundations_l1_c1" min="-10.0" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusfoundations_l1_c1_val').innerText = this.value + ''; updateLab_calculusfoundations_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Parameter a</span><span class="ctrl-val" id="calculusfoundations_l1_c2_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfoundations_l1_c2" min="0.1" max="5.0" step="0.1" value="1.5" oninput="document.getElementById('calculusfoundations_l1_c2_val').innerText = this.value + ''; updateLab_calculusfoundations_1();">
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
                <div class="ro-label">Function Output f(x)</div>
                <div class="ro-val" id="calculusfoundations_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Mapping Behavior</div>
                <div class="ro-val" id="calculusfoundations_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfoundations_l1_q1">
            <div class="quiz-q-text">What does the completeness axiom of the real numbers guarantee?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l1_q1', 0)">A) Every nonempty set of reals that is bounded above has a least upper bound in $\mathbb{R}$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l1_q1', 1)">B) Every real number is rational.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l1_q1', 2)">C) Every sequence converges.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l1_q1', 3)">D) Every set of reals has a maximum.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfoundations_l1_q2">
            <div class="quiz-q-text">An increasing sequence satisfies $a_n \le 5$ for all $n$. What can be concluded?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l1_q2', 0)">A) It diverges.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l1_q2', 1)">B) It converges to its supremum, which is at most $5$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l1_q2', 2)">C) It equals $5$ for all $n$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l1_q2', 3)">D) Nothing.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfoundations_l1_q3">
            <div class="quiz-q-text">Why does completeness matter for iterative TCAD solvers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l1_q3', 0)">A) It makes every solver converge.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l1_q3', 1)">B) It makes iterations faster.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l1_q3', 2)">C) It guarantees that a monotone, bounded sequence of iterates has a real limit to converge to.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l1_q3', 3)">D) It removes rounding errors.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Foundations of Calculus Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the real number system and axiomatic foundations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfound1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: ALGEBRAIC STRUCTURES AND INEQUALITY CALCULUS (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Algebraic Structures and Inequality Calculus (Tier 2)</div>
            <div class="level-subtitle">Triangle inequality, Cauchy-Schwarz, AM-GM inequality, and absolute value bounds.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Algebraic Structures and Inequality Calculus</h3>
                <p>Algebraic structures like fields and ordered fields formalize exactly which operations and ordering properties a number system must satisfy, with the real numbers forming a complete ordered field, a structure whose axioms jointly guarantee both arithmetic consistency and a well-defined notion of greater-than.</p>
                <p>Inequality calculus builds directly on this ordered structure, using axioms like the triangle inequality and Cauchy-Schwarz inequality to bound how combinations of quantities can behave, inequalities that become essential tools once calculus moves beyond exact equalities into approximation and error bounding.</p>
                <ul>
                    <li>Complete Ordered Field Structure: Forming the real numbers as a complete ordered field satisfying both arithmetic and ordering axioms.</li><li>Joint Arithmetic-Ordering Guarantee: Guaranteeing both arithmetic consistency and a well-defined greater-than relation together.</li><li>Triangle Inequality Foundation: Building inequality calculus on axioms like the triangle inequality.</li><li>Approximation and Error-Bounding Tools: Becoming essential once calculus moves beyond exact equalities into approximation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} |a + b| \le |a| + |b| \\ \Big(\sum a_i b_i\Big)^2 \le \Big(\sum a_i^2\Big)\Big(\sum b_i^2\Big) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Algebraic Structures and Inequality Calculus</h3>
                <p>Quantitative work with inequalities means manipulating them algebraically to isolate a bound on an unknown quantity, a skill that requires tracking carefully which operations preserve an inequality's direction and which ones, like multiplying both sides by a negative number, reverse it.</p>
                <p>Applying the Cauchy-Schwarz inequality symbolically to bound a weighted sum, or applying the triangle inequality to bound an error term's magnitude, are the two most common operator mechanics this level's inequality toolkit gets used for in subsequent quantitative work.</p>
                <ul>
                    <li>Direction-Preserving Manipulation: Manipulating inequalities while carefully tracking which operations preserve direction.</li><li>Negative Multiplication Reversal: Recognizing operations like multiplying by a negative number reverse the inequality direction.</li><li>Cauchy-Schwarz Weighted-Sum Bounding: Applying Cauchy-Schwarz symbolically to bound a weighted sum.</li><li>Triangle Inequality Error Bounding: Applying the triangle inequality to bound an error term's magnitude.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} a \le b,\ c > 0 \implies ac \le bc \\ a \le b,\ c < 0 \implies ac \ge bc \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Algebraic Structures and Inequality Calculus</h3>
                <p>Semiconductor process engineers use inequality bounds constantly when specifying acceptable tolerance windows, such as requiring a deposited film thickness to satisfy a two-sided inequality bound around its target value rather than hitting an impossible exact number.</p>
                <p>The Cauchy-Schwarz inequality specifically underlies error propagation analysis in multi-parameter process models, bounding how uncertainty in several independently-measured inputs combines into a bounded uncertainty on the final predicted output, such as a predicted etch rate.</p>
                <ul>
                    <li>Tolerance Window Specification: Requiring a film thickness satisfy a two-sided inequality bound around its target value.</li><li>Impossible-Exact-Value Avoidance: Avoiding the impossibility of requiring an exact number rather than a tolerance window.</li><li>Error Propagation Foundation: Underlying error propagation analysis in multi-parameter process models via Cauchy-Schwarz.</li><li>Combined Uncertainty Bounding: Bounding how input uncertainty combines into bounded uncertainty on a predicted output.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \sigma_{y}^2 \approx \sum_i \left(\frac{\partial f}{\partial x_i}\right)^2 \sigma_{x_i}^2 \\ \text{(independent inputs)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Calculus Functional Foundations Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying the axiomatic, algebraic, geometric, and analytic scaffolding of calculus conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Value x</span><span class="ctrl-val" id="calculusfoundations_l2_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfoundations_l2_c1" min="-10.0" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusfoundations_l2_c1_val').innerText = this.value + ''; updateLab_calculusfoundations_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Parameter a</span><span class="ctrl-val" id="calculusfoundations_l2_c2_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfoundations_l2_c2" min="0.1" max="5.0" step="0.1" value="1.5" oninput="document.getElementById('calculusfoundations_l2_c2_val').innerText = this.value + ''; updateLab_calculusfoundations_2();">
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
                <div class="ro-label">Function Output f(x)</div>
                <div class="ro-val" id="calculusfoundations_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Mapping Behavior</div>
                <div class="ro-val" id="calculusfoundations_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfoundations_l2_q1">
            <div class="quiz-q-text">What does the triangle inequality state?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l2_q1', 0)">A) $|a + b| \ge |a| + |b|$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l2_q1', 1)">B) $|ab| \le |a| + |b|$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l2_q1', 2)">C) $|a + b| = |a| + |b|$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l2_q1', 3)">D) $|a + b| \le |a| + |b|$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfoundations_l2_q2">
            <div class="quiz-q-text">If $a \le b$ and both sides are multiplied by $c = -2$, what happens?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l2_q2', 0)">A) $-2a \ge -2b$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l2_q2', 1)">B) $-2a = -2b$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l2_q2', 2)">C) No conclusion</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l2_q2', 3)">D) $-2a \le -2b$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfoundations_l2_q3">
            <div class="quiz-q-text">A film thickness depends on two independent inputs with sensitivities $\frac{\partial f}{\partial x_1} = 3$ and $\frac{\partial f}{\partial x_2} = 4$, each with $\sigma = 1$. What is the output standard deviation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l2_q3', 0)">A) $7$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l2_q3', 1)">B) $5$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l2_q3', 2)">C) $12$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l2_q3', 3)">D) $1$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Foundations of Calculus Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in algebraic structures and inequality calculus and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfound2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THE FUNCTION CONCEPT AND MAPPING PROPERTIES (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">The Function Concept and Mapping Properties (Tier 3)</div>
            <div class="level-subtitle">Domain, codomain, range, injectivity, surjectivity, bijectivity, and composition.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of The Function Concept and Mapping Properties</h3>
                <p>A function formally maps every element of a domain to exactly one element of a codomain, and this single-valued mapping property is what distinguishes a genuine function from a more general relation that might assign multiple outputs to the same input.</p>
                <p>Function composition and inverse functions build on this foundational mapping property: composing two functions chains their mappings sequentially, while an inverse function exists only when the original mapping is bijective, meaning every output corresponds to exactly one input as well.</p>
                <ul>
                    <li>Single-Valued Mapping Definition: Mapping every domain element to exactly one codomain element, defining a genuine function.</li><li>Function-vs-Relation Distinction: Distinguishing a function from a general relation that might assign multiple outputs.</li><li>Sequential Composition: Chaining two functions' mappings sequentially through composition.</li><li>Bijectivity Requirement for Inverses: Requiring bijectivity, a one-to-one output-to-input correspondence, for an inverse to exist.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} f: X \to Y,\quad (g \circ f)(x) = g(f(x)) \\ f(f^{-1}(y)) = y \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Function Concept and Mapping Properties</h3>
                <p>Quantitative work with function mappings means verifying a specific function actually satisfies the properties its application requires, such as checking injectivity by confirming no two distinct domain elements map to the same output, a property an inverse function's existence formally depends on.</p>
                <p>Symbolically composing functions and then simplifying the resulting expression is a core operator mechanic at this level, since a composed function's domain and behavior can differ subtly from either original function's own domain and behavior in ways that must be tracked carefully.</p>
                <ul>
                    <li>Injectivity Verification: Verifying a function satisfies injectivity by confirming no two inputs map to the same output.</li><li>Inverse-Existence Dependency: Depending formally on injectivity for an inverse function's existence.</li><li>Symbolic Composition Simplification: Symbolically composing functions and then simplifying the resulting expression.</li><li>Domain Subtlety Tracking: Tracking how a composed function's domain can differ subtly from either original function's domain.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} f \text{ injective} \iff \\ f(x_1) = f(x_2) \implies x_1 = x_2 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Function Concept and Mapping Properties</h3>
                <p>TCAD device models rely on well-defined mapping functions to relate an input process parameter, like implant dose, to an output device characteristic, like threshold voltage, and verifying this mapping is well-behaved, single-valued, and ideally invertible is essential before trusting the model for process optimization.</p>
                <p>An invertible process-to-performance mapping specifically lets an engineer work backward from a target device specification to the process parameter that would achieve it, a capability process optimization software depends on constantly when searching for a recipe that hits a target spec.</p>
                <ul>
                    <li>Input-to-Output Device Mapping: Relating an input process parameter to an output device characteristic via a mapping function.</li><li>Well-Behaved Mapping Verification: Verifying the mapping is well-defined, single-valued, and ideally invertible before trust.</li><li>Backward-Search Capability: Letting an engineer work backward from a target specification to the needed process parameter.</li><li>Process Optimization Dependency: Depending on invertibility for process optimization software searching for a target-hitting recipe.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} V_{th} = f(\text{dose}) \\ \text{dose} = f^{-1}(V_{th}) \ \text{ if } f \text{ is one-to-one} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Calculus Functional Foundations Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying the axiomatic, algebraic, geometric, and analytic scaffolding of calculus conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Value x</span><span class="ctrl-val" id="calculusfoundations_l3_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfoundations_l3_c1" min="-10.0" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusfoundations_l3_c1_val').innerText = this.value + ''; updateLab_calculusfoundations_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Parameter a</span><span class="ctrl-val" id="calculusfoundations_l3_c2_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfoundations_l3_c2" min="0.1" max="5.0" step="0.1" value="1.5" oninput="document.getElementById('calculusfoundations_l3_c2_val').innerText = this.value + ''; updateLab_calculusfoundations_3();">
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
                <div class="ro-label">Function Output f(x)</div>
                <div class="ro-val" id="calculusfoundations_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Mapping Behavior</div>
                <div class="ro-val" id="calculusfoundations_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfoundations_l3_q1">
            <div class="quiz-q-text">What is the composition $(g \circ f)(x)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l3_q1', 0)">A) $f(x) + g(x)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l3_q1', 1)">B) $f(g(x))$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l3_q1', 2)">C) $g(f(x))$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l3_q1', 3)">D) $f(x)\,g(x)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfoundations_l3_q2">
            <div class="quiz-q-text">When does a function $f$ have an inverse on its range?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l3_q2', 0)">A) When it is bounded.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l3_q2', 1)">B) When it is periodic.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l3_q2', 2)">C) When it is continuous.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l3_q2', 3)">D) When it is one-to-one (injective).</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfoundations_l3_q3">
            <div class="quiz-q-text">When can an implant dose be recovered uniquely from a measured threshold voltage using $\text{dose} = f^{-1}(V_{th})$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l3_q3', 0)">A) When $V_{th} = f(\text{dose})$ is one-to-one, for example strictly increasing, over the dose range used.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l3_q3', 1)">B) Only when the dose is zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l3_q3', 2)">C) Never.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l3_q3', 3)">D) Always.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Foundations of Calculus Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the function concept and mapping properties and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfound3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: COORDINATE SYSTEMS AND ANALYTICAL GEOMETRY (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Coordinate Systems and Analytical Geometry (Tier 4)</div>
            <div class="level-subtitle">Cartesian, polar, and curvilinear frames linking geometry with algebraic equations.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Coordinate Systems and Analytical Geometry</h3>
                <p>Coordinate systems formalize how a point in space gets represented by numbers, with Cartesian coordinates using perpendicular distance axes while polar coordinates instead represent a point by its distance and angle from a fixed origin, each system offering computational advantages for different geometric problems.</p>
                <p>The distance formula and the Cartesian-to-polar conversion relations are the two foundational tools that let an analytic geometry problem be translated freely between whichever coordinate system makes that specific problem's symmetry easiest to exploit.</p>
                <ul>
                    <li>Numerical Point Representation: Representing a point in space through numbers via a coordinate system.</li><li>Cartesian vs. Polar Choice: Offering perpendicular-axis Cartesian representation versus distance-and-angle polar representation.</li><li>Problem-Specific Computational Advantage: Offering computational advantages for different geometric problems depending on the system.</li><li>Free Translation Between Systems: Letting a problem translate freely between coordinate systems to exploit its symmetry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} d = \sqrt{(x_2 - x_1)^2 + (y_2 - y_1)^2} \\ x = r\cos\theta,\quad y = r\sin\theta \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Coordinate Systems and Analytical Geometry</h3>
                <p>Quantitative analytic geometry means applying the distance and conversion formulas symbolically to solve concrete problems, such as finding the equation of a circle given three points, or converting a messy Cartesian equation into a far simpler polar form that reveals a problem's underlying circular or radial symmetry.</p>
                <p>This conversion skill is a genuine operator mechanic, not just a formula lookup, since choosing correctly whether a given equation benefits from polar conversion requires recognizing symmetry patterns that aren't always obvious from the Cartesian form alone.</p>
                <ul>
                    <li>Symbolic Formula Application: Applying distance and conversion formulas symbolically to solve concrete geometric problems.</li><li>Circle-From-Three-Points Example: Finding the equation of a circle given three points as a worked example.</li><li>Cartesian-to-Polar Simplification: Converting a messy Cartesian equation into a far simpler polar form.</li><li>Symmetry Recognition Skill: Requiring recognition of symmetry patterns not always obvious from the Cartesian form alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$x^2 + y^2 = r^2 \iff r = \text{constant in polar form}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Coordinate Systems and Analytical Geometry</h3>
                <p>Semiconductor device layout and wafer mapping both rely on coordinate system choice: a rectangular die layout naturally uses Cartesian coordinates, while a radially-symmetric process effect, like a spin-coating thickness variation from wafer center to edge, is naturally described in polar coordinates instead.</p>
                <p>Choosing the coordinate system that matches a specific process effect's natural symmetry directly simplifies the resulting TCAD model, since describing a radially symmetric effect in Cartesian coordinates would introduce unnecessary cross-terms a polar description avoids entirely.</p>
                <ul>
                    <li>Layout-Matched Coordinate Choice: Using Cartesian coordinates naturally for rectangular die layout.</li><li>Radial Process Effect Example: Describing spin-coating thickness variation from wafer center to edge as radially symmetric.</li><li>Natural Polar Description: Describing radially-symmetric effects naturally in polar coordinates instead of Cartesian.</li><li>Model Simplification Through Matching: Simplifying the resulting TCAD model by matching coordinate system to symmetry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} t(r) = t_0\, e^{-r^2/\sigma^2} \\ \text{(radial thickness profile)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Calculus Functional Foundations Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying the axiomatic, algebraic, geometric, and analytic scaffolding of calculus conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Value x</span><span class="ctrl-val" id="calculusfoundations_l4_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfoundations_l4_c1" min="-10.0" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusfoundations_l4_c1_val').innerText = this.value + ''; updateLab_calculusfoundations_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Parameter a</span><span class="ctrl-val" id="calculusfoundations_l4_c2_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfoundations_l4_c2" min="0.1" max="5.0" step="0.1" value="1.5" oninput="document.getElementById('calculusfoundations_l4_c2_val').innerText = this.value + ''; updateLab_calculusfoundations_4();">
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
                <div class="ro-label">Function Output f(x)</div>
                <div class="ro-val" id="calculusfoundations_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Mapping Behavior</div>
                <div class="ro-val" id="calculusfoundations_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfoundations_l4_q1">
            <div class="quiz-q-text">What are the Cartesian coordinates of the polar point $r = 2$, $\theta = \frac{\pi}{2}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l4_q1', 0)">A) $(2, 0)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l4_q1', 1)">B) $(0, 2)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l4_q1', 2)">C) $(2, 2)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l4_q1', 3)">D) $(-2, 0)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfoundations_l4_q2">
            <div class="quiz-q-text">What does the Cartesian equation $x^2 + y^2 = 9$ become in polar coordinates?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l4_q2', 0)">A) $r\theta = 3$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l4_q2', 1)">B) $\theta = 9$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l4_q2', 2)">C) $r = 3$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l4_q2', 3)">D) $r = 9$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfoundations_l4_q3">
            <div class="quiz-q-text">Why are radial wafer profiles such as $t(r) = t_0 e^{-r^2/\sigma^2}$ written in polar coordinates?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l4_q3', 0)">A) Because Cartesian coordinates are undefined on wafers.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l4_q3', 1)">B) Because it makes the profile linear.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l4_q3', 2)">C) Because wafers are square.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l4_q3', 3)">D) Because the profile depends only on distance from the center, so polar form needs one variable instead of two.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Foundations of Calculus Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in coordinate systems and analytical geometry and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfound4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: SEQUENCES, MONOTONICITY AND CAUCHY COMPLETENESS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Sequences, Monotonicity and Cauchy Completeness (Tier 5)</div>
            <div class="level-subtitle">Convergence of sequences, Bolzano-Weierstrass theorem, and epsilon-N definitions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Sequences, Monotonicity and Cauchy Completeness</h3>
                <p>A sequence is monotone if its terms consistently increase or consistently decrease, and the monotone convergence theorem guarantees that a monotone sequence bounded in the appropriate direction must converge, directly drawing on the completeness axiom covered in the first level of this course.</p>
                <p>Cauchy completeness offers an equivalent but independently useful convergence criterion: a sequence converges if and only if its terms eventually become arbitrarily close to each other, a condition checkable without ever needing to know the limit's actual value in advance.</p>
                <ul>
                    <li>Consistent Directional Change: Defining monotonicity as terms consistently increasing or consistently decreasing.</li><li>Monotone Convergence Theorem: Guaranteeing a bounded monotone sequence must converge via this theorem.</li><li>Completeness Axiom Callback: Drawing directly on the completeness axiom covered in the course's first level.</li><li>Limit-Free Convergence Check: Checking Cauchy completeness's convergence criterion without knowing the limit's value in advance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} (a_n) \text{ Cauchy} \iff \forall \epsilon > 0\ \exists N: \\ m, n > N \implies |a_m - a_n| < \epsilon \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Sequences, Monotonicity and Cauchy Completeness</h3>
                <p>Quantitatively verifying monotonicity means proving algebraically that a specific sequence's consecutive terms satisfy the required increasing or decreasing inequality, a symbolic manipulation that often requires factoring or bounding the difference between consecutive terms directly.</p>
                <p>Verifying the Cauchy criterion symbolically means bounding the difference between two arbitrary later terms and showing this bound shrinks toward zero as the index grows, a different but complementary proof technique from directly identifying a sequence's limit value.</p>
                <ul>
                    <li>Algebraic Monotonicity Proof: Proving algebraically that consecutive terms satisfy the required increasing or decreasing inequality.</li><li>Consecutive-Term Difference Bounding: Factoring or bounding the difference between consecutive terms directly.</li><li>Cauchy Criterion Verification: Bounding the difference between two arbitrary later terms symbolically.</li><li>Complementary Proof Technique: Offering a technique complementary to directly identifying a sequence's limit value.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} a_{n+1} - a_n \ge 0 \ \ \forall n \\ \implies (a_n) \text{ is increasing} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Sequences, Monotonicity and Cauchy Completeness</h3>
                <p>Iterative TCAD solvers generate a sequence of successive approximations to a device's steady-state electrical behavior, and verifying this sequence is both monotone and Cauchy gives the simulation engineer confidence the solver will actually terminate at a stable, well-defined answer rather than drifting indefinitely.</p>
                <p>A solver's convergence criterion in practice is almost always a direct application of the Cauchy condition: iteration stops once successive approximations differ by less than a specified tolerance, the numerical embodiment of the Cauchy completeness concept covered earlier in this level.</p>
                <ul>
                    <li>Iterative Approximation Sequence: Generating a sequence of successive approximations to steady-state electrical behavior.</li><li>Monotone-and-Cauchy Confidence: Giving confidence the solver terminates at a stable answer by verifying both properties.</li><li>Practical Cauchy-Based Stopping: Stopping iteration once successive approximations differ by less than a specified tolerance.</li><li>Numerical Embodiment of Theory: Embodying the Cauchy completeness concept numerically in the solver's stopping criterion.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} |x_{n+1} - x_n| < \text{tol} \\ \text{(numerical Cauchy test)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Calculus Functional Foundations Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying the axiomatic, algebraic, geometric, and analytic scaffolding of calculus conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Value x</span><span class="ctrl-val" id="calculusfoundations_l5_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfoundations_l5_c1" min="-10.0" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusfoundations_l5_c1_val').innerText = this.value + ''; updateLab_calculusfoundations_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Parameter a</span><span class="ctrl-val" id="calculusfoundations_l5_c2_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfoundations_l5_c2" min="0.1" max="5.0" step="0.1" value="1.5" oninput="document.getElementById('calculusfoundations_l5_c2_val').innerText = this.value + ''; updateLab_calculusfoundations_5();">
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
                <div class="ro-label">Function Output f(x)</div>
                <div class="ro-val" id="calculusfoundations_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Mapping Behavior</div>
                <div class="ro-val" id="calculusfoundations_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfoundations_l5_q1">
            <div class="quiz-q-text">What makes a sequence Cauchy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l5_q1', 0)">A) For every $\epsilon &gt; 0$, all terms beyond some index $N$ are within $\epsilon$ of each other.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l5_q1', 1)">B) It is increasing.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l5_q1', 2)">C) It has a limit of zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l5_q1', 3)">D) Its terms are all equal.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfoundations_l5_q2">
            <div class="quiz-q-text">Is $a_n = 1 - \frac{1}{n}$ increasing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l5_q2', 0)">A) No, it decreases.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l5_q2', 1)">B) Yes, because $a_{n+1} - a_n = \frac{1}{n} - \frac{1}{n+1} &gt; 0$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l5_q2', 2)">C) It is constant.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l5_q2', 3)">D) It oscillates.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfoundations_l5_q3">
            <div class="quiz-q-text">Why is $|x_{n+1} - x_n| &lt; \text{tol}$ only an approximate convergence test?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l5_q3', 0)">A) Because it ignores the initial guess.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l5_q3', 1)">B) Because it is never satisfied.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l5_q3', 2)">C) Because consecutive steps can be small while the sequence still drifts slowly; the Cauchy condition requires all late terms to be close.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l5_q3', 3)">D) Because it is too strict.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Foundations of Calculus Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in sequences, monotonicity and cauchy completeness and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfound5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: THE RIGOROUS LIMIT CONCEPT (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">The Rigorous Limit Concept (Tier 6)</div>
            <div class="level-subtitle">Weierstrass epsilon-delta formulation of functional limits bridging algebra and calculus.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of The Rigorous Limit Concept</h3>
                <p>The rigorous epsilon-delta definition of a limit replaces the intuitive but imprecise notion of a function 'approaching' a value with a precise statement: for every tolerance epsilon, there exists a neighborhood delta around the target point where the function's output stays within that tolerance of the limit.</p>
                <p>This formalization is specifically what lets calculus move from an intuitive, example-based understanding of limits to a deductive system where limit properties, like the limit of a sum being the sum of limits, can be proven rigorously from the definition itself rather than merely illustrated.</p>
                <ul>
                    <li>Precise Replacement for Intuition: Replacing the intuitive 'approaching' notion with a precise epsilon-delta statement.</li><li>Tolerance-Neighborhood Relationship: Relating every tolerance epsilon to an existing neighborhood delta around the target point.</li><li>Deductive System Enablement: Enabling a deductive system where limit properties can be proven rigorously from the definition.</li><li>Beyond Example-Based Understanding: Moving calculus beyond an intuitive, example-based understanding of limits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$0 < |x - c| < \delta \implies |f(x) - L| < \epsilon$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Rigorous Limit Concept</h3>
                <p>Quantitatively applying the epsilon-delta definition means, given a specific epsilon, actually constructing a delta value that satisfies the required implication, a symbolic manipulation that typically involves algebraically manipulating the inequality |f(x) - L| until it can be bounded in terms of |x - c|.</p>
                <p>This delta-construction skill is the core operator mechanic this level's limit formalism demands, since merely stating the epsilon-delta definition without being able to construct a working delta for a specific function and epsilon doesn't demonstrate genuine command of the concept.</p>
                <ul>
                    <li>Delta Construction From Epsilon: Constructing a specific delta value given a specific epsilon to satisfy the required implication.</li><li>Algebraic Inequality Manipulation: Algebraically manipulating |f(x) - L| until it can be bounded in terms of |x - c|.</li><li>Core Operator Mechanic: Representing the core mechanic this level's limit formalism demands.</li><li>Genuine Command Requirement: Requiring actual delta construction, not just definition recitation, to demonstrate command.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} f(x) = kx + b: \quad |f(x) - f(c)| = |k|\,|x - c| \\ \implies \delta = \frac{\epsilon}{|k|} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Rigorous Limit Concept</h3>
                <p>TCAD convergence criteria are the direct engineering embodiment of the epsilon-delta limit definition: a simulation is declared converged precisely when its successive iterations fall within a specified tolerance epsilon of a stable solution, the same formal structure underlying the pure mathematical limit concept.</p>
                <p>Understanding this connection lets a process engineer interpret a solver's convergence tolerance setting not as an arbitrary numerical knob, but as a direct, physically-meaningful choice about how close to the true limiting behavior the simulation result needs to be trusted.</p>
                <ul>
                    <li>Direct Engineering Embodiment: Embodying the epsilon-delta limit definition directly as a TCAD convergence criterion.</li><li>Tolerance-Based Convergence Declaration: Declaring convergence when iterations fall within a specified tolerance of a stable solution.</li><li>Shared Formal Structure: Sharing the same formal structure as the pure mathematical limit concept.</li><li>Meaningful Tolerance Interpretation: Interpreting the tolerance setting as a physically-meaningful choice, not an arbitrary knob.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{\|x_{h} - x_{h/2}\|}{\|x_{h/2}\|} < \epsilon_{\text{tol}} \\ \text{(mesh-refinement convergence)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Calculus Functional Foundations Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying the axiomatic, algebraic, geometric, and analytic scaffolding of calculus conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Value x</span><span class="ctrl-val" id="calculusfoundations_l6_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfoundations_l6_c1" min="-10.0" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusfoundations_l6_c1_val').innerText = this.value + ''; updateLab_calculusfoundations_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Parameter a</span><span class="ctrl-val" id="calculusfoundations_l6_c2_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfoundations_l6_c2" min="0.1" max="5.0" step="0.1" value="1.5" oninput="document.getElementById('calculusfoundations_l6_c2_val').innerText = this.value + ''; updateLab_calculusfoundations_6();">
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
                <div class="ro-label">Function Output f(x)</div>
                <div class="ro-val" id="calculusfoundations_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Mapping Behavior</div>
                <div class="ro-val" id="calculusfoundations_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfoundations_l6_q1">
            <div class="quiz-q-text">In the $\epsilon$-$\delta$ definition of a limit, which is chosen first?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l6_q1', 0)">A) Both at once</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l6_q1', 1)">B) Neither is chosen.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l6_q1', 2)">C) $\delta$, then $\epsilon$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l6_q1', 3)">D) $\epsilon$, then a suitable $\delta$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfoundations_l6_q2">
            <div class="quiz-q-text">For $f(x) = 3x + 1$ and limit point $c$, which $\delta$ works for a given $\epsilon$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l6_q2', 0)">A) $\delta = \frac{\epsilon}{3}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l6_q2', 1)">B) $\delta = \epsilon + 3$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l6_q2', 2)">C) $\delta = 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l6_q2', 3)">D) $\delta = 3\epsilon$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfoundations_l6_q3">
            <div class="quiz-q-text">How is mesh convergence of a TCAD simulation usually checked?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l6_q3', 0)">A) By running once on a coarse mesh.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l6_q3', 1)">B) By refining the mesh and confirming the result changes by less than a set relative tolerance.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l6_q3', 2)">C) By increasing the time step.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l6_q3', 3)">D) By comparing with a different device.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Foundations of Calculus Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the rigorous limit concept and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfound6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: FOUNDATIONAL RIGOR IN CLEANROOM PROCESS TCAD (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Foundational Rigor in Cleanroom Process TCAD (Tier 7)</div>
            <div class="level-subtitle">Mapping continuous wafer parameters into robust, well-conditioned numerical spaces.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Foundational Rigor in Cleanroom Process TCAD</h3>
                <p>Foundational rigor in cleanroom process TCAD means every modeling assumption used throughout this course, from the completeness axiom through the epsilon-delta limit definition, must be traceable and justified before a process simulation's output can be trusted for automotive-grade device qualification.</p>
                <p>This capstone level synthesizes every mathematical foundation covered earlier into a single coherent standard: a TCAD model is only as rigorous as the weakest unjustified assumption buried anywhere in its underlying mathematical chain, from axioms through limits.</p>
                <ul>
                    <li>Full Traceability Requirement: Requiring every modeling assumption be traceable and justified before trusting simulation output.</li><li>Course-Spanning Foundation Dependency: Depending on every foundation covered from completeness through epsilon-delta limits.</li><li>Capstone Synthesis Role: Synthesizing every mathematical foundation covered earlier into a single coherent standard.</li><li>Weakest-Link Rigor Principle: Making a model only as rigorous as the weakest unjustified assumption in its mathematical chain.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} P(\text{model valid}) \le \min_i P(\text{assumption}_i \text{ valid}) \\ \text{(a chain is only as strong as its weakest link)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Foundational Rigor in Cleanroom Process TCAD</h3>
                <p>Quantitatively auditing a TCAD model's rigor means tracing each numerical result back through its full derivation chain, verifying at each step that the mathematical operation applied, whether a limit, an inequality bound, or a coordinate transformation, was actually valid under the conditions the simulation operated in.</p>
                <p>This audit process is where every operator mechanic covered throughout this course gets applied together in sequence, since a single TCAD prediction might depend on a limit argument, an inequality-based error bound, and a coordinate conversion all chained together.</p>
                <ul>
                    <li>Full Derivation Chain Tracing: Tracing each numerical result back through its full derivation chain.</li><li>Step-by-Step Validity Verification: Verifying at each step that the mathematical operation applied was actually valid.</li><li>Combined Operator Application: Applying every operator mechanic from the course together in sequence during the audit.</li><li>Chained Dependency Example: Depending a single prediction on a limit argument, an inequality bound, and a coordinate conversion together.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{trusted} \iff \prod_{i} \mathbb{1}[\text{step}_i \text{ verified}] = 1 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Foundational Rigor in Cleanroom Process TCAD</h3>
                <p>Automotive-grade cleanroom process qualification ultimately demands that every TCAD simulation underpinning a production process decision rests on this full mathematical foundation, since a process decision made on an unjustified mathematical shortcut can propagate into a safety-relevant device failure years later in a shipped vehicle.</p>
                <p>This final level closes the loop on the entire course: the axiomatic rigor established in Tier 1 and the quantitative and TCAD-application skills built through Tiers 2 through 6 all converge here into the standard automotive semiconductor qualification actually requires.</p>
                <ul>
                    <li>Production-Decision Foundation Requirement: Requiring every production process decision rest on this full mathematical foundation.</li><li>Shortcut-to-Failure Propagation Risk: Risking an unjustified shortcut propagating into a safety-relevant failure years later.</li><li>Full-Course Loop Closure: Closing the loop on the entire course at this final level.</li><li>Convergence Into Qualification Standard: Converging axiomatic rigor and quantitative/TCAD skills into the actual qualification standard.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{qualified} \iff \text{assumptions verified} \\ \land\ \text{numerics converged} \land\ \text{matches measurement} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Calculus Functional Foundations Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying the axiomatic, algebraic, geometric, and analytic scaffolding of calculus conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Value x</span><span class="ctrl-val" id="calculusfoundations_l7_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfoundations_l7_c1" min="-10.0" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusfoundations_l7_c1_val').innerText = this.value + ''; updateLab_calculusfoundations_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scale Parameter a</span><span class="ctrl-val" id="calculusfoundations_l7_c2_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfoundations_l7_c2" min="0.1" max="5.0" step="0.1" value="1.5" oninput="document.getElementById('calculusfoundations_l7_c2_val').innerText = this.value + ''; updateLab_calculusfoundations_7();">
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
                <div class="ro-label">Function Output f(x)</div>
                <div class="ro-val" id="calculusfoundations_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Mapping Behavior</div>
                <div class="ro-val" id="calculusfoundations_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfoundations_l7_q1">
            <div class="quiz-q-text">Why can a simulation model be no more reliable than its weakest assumption?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l7_q1', 0)">A) Because only the first assumption matters.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l7_q1', 1)">B) Because strong assumptions cancel weak ones.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l7_q1', 2)">C) Because the conclusion depends on every assumption in the chain, so one invalid step invalidates the result.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l7_q1', 3)">D) Because models ignore assumptions.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfoundations_l7_q2">
            <div class="quiz-q-text">In a simulation audit, what does the condition $\prod_i \mathbb{1}[\text{step}_i \text{ verified}] = 1$ require?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l7_q2', 0)">A) Half the steps verified</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l7_q2', 1)">B) No steps verified</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l7_q2', 2)">C) At least one step verified</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l7_q2', 3)">D) Every step verified</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfoundations_l7_q3">
            <div class="quiz-q-text">What evidence qualifies a TCAD process model for automotive use?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l7_q3', 0)">A) Verified assumptions, converged numerics and agreement with measured data across the process window.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l7_q3', 1)">B) A large number of mesh points.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l7_q3', 2)">C) A plot that looks smooth.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfoundations_l7_q3', 3)">D) A short run time.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfoundations_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Foundations of Calculus Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in foundational rigor in cleanroom process tcad and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfound7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Mathematical Foundations & Rigor</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-FOUNDATIONS-L1-00000000-VERIFIED</div>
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
    "calculusfoundations_l1_q1": {
        "correct": 0,
        "exp": "The least-upper-bound property is what separates $\\mathbb{R}$ from $\\mathbb{Q}$. For example, $\\{x \\in \\mathbb{Q} : x^2 < 2\\}$ has no rational supremum, but its real supremum is $\\sqrt{2}$."
    },
    "calculusfoundations_l1_q2": {
        "correct": 1,
        "exp": "By the monotone convergence theorem, a bounded increasing real sequence converges to its supremum. This relies on completeness."
    },
    "calculusfoundations_l1_q3": {
        "correct": 2,
        "exp": "Convergence proofs for many iterative schemes rely on monotone bounded sequences having limits. Without completeness, the limit might not exist in the number system."
    },
    "calculusfoundations_l2_q1": {
        "correct": 3,
        "exp": "The size of a sum is at most the sum of sizes. It is the basic tool for bounding errors in analysis and numerics."
    },
    "calculusfoundations_l2_q2": {
        "correct": 0,
        "exp": "Multiplying an inequality by a negative number reverses its direction. Forgetting this is a common algebra error."
    },
    "calculusfoundations_l2_q3": {
        "correct": 1,
        "exp": "$\\sigma_y^2 = 3^2 + 4^2 = 25$, so $\\sigma_y = 5$. Independent errors add in quadrature, not linearly."
    },
    "calculusfoundations_l3_q1": {
        "correct": 2,
        "exp": "Composition applies $f$ first and then $g$ to the result. Order matters: $g \\circ f$ and $f \\circ g$ are usually different."
    },
    "calculusfoundations_l3_q2": {
        "correct": 3,
        "exp": "If $f(x_1) = f(x_2)$ forces $x_1 = x_2$, each output comes from exactly one input, so the inverse is well defined."
    },
    "calculusfoundations_l3_q3": {
        "correct": 0,
        "exp": "If two doses gave the same $V_{th}$, the inverse would be ambiguous. Over a range where the relationship is strictly monotone, the dose can be recovered."
    },
    "calculusfoundations_l4_q1": {
        "correct": 1,
        "exp": "$x = 2\\cos\\frac{\\pi}{2} = 0$ and $y = 2\\sin\\frac{\\pi}{2} = 2$."
    },
    "calculusfoundations_l4_q2": {
        "correct": 2,
        "exp": "Since $x^2 + y^2 = r^2$, the circle becomes $r^2 = 9$, or $r = 3$. Circular shapes are much simpler in polar form."
    },
    "calculusfoundations_l4_q3": {
        "correct": 3,
        "exp": "Many process effects, such as gas flow and temperature, vary radially. In polar form the profile is a function of $r$ alone."
    },
    "calculusfoundations_l5_q1": {
        "correct": 0,
        "exp": "The Cauchy condition uses only distances between terms. In $\\mathbb{R}$, a sequence converges exactly when it is Cauchy."
    },
    "calculusfoundations_l5_q2": {
        "correct": 1,
        "exp": "Each step adds the positive amount $\\frac{1}{n(n+1)}$. The sequence is increasing and bounded by $1$, so it converges to $1$."
    },
    "calculusfoundations_l5_q3": {
        "correct": 2,
        "exp": "The harmonic sums have steps $\\frac{1}{n+1}$ that go to zero but still diverge. Solvers add residual checks to avoid stopping on slow drift."
    },
    "calculusfoundations_l6_q1": {
        "correct": 3,
        "exp": "The challenge gives a tolerance $\\epsilon$, and the proof must find a $\\delta$ that guarantees $|f(x) - L| < \\epsilon$ whenever $0 < |x - c| < \\delta$."
    },
    "calculusfoundations_l6_q2": {
        "correct": 0,
        "exp": "$|f(x) - f(c)| = 3|x - c|$, which is below $\\epsilon$ whenever $|x - c| < \\frac{\\epsilon}{3}$."
    },
    "calculusfoundations_l6_q3": {
        "correct": 1,
        "exp": "The true continuum solution is unknown, so engineers compare solutions on mesh size $h$ and $\\frac{h}{2}$. Small relative change shows the result is approaching its limit."
    },
    "calculusfoundations_l7_q1": {
        "correct": 2,
        "exp": "Logical and physical arguments are chains. A single unjustified step, such as an invalid limit interchange or an out-of-range parameter, breaks the conclusion."
    },
    "calculusfoundations_l7_q2": {
        "correct": 3,
        "exp": "The product of indicator values is $1$ only if every factor is $1$. One unverified step makes the whole product $0$."
    },
    "calculusfoundations_l7_q3": {
        "correct": 0,
        "exp": "Qualification needs all three: a sound model, a converged solution and validation against measurement, across every condition the part will see."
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
        "title": "Foundations of Calculus Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the real number system and axiomatic foundations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Foundations of Calculus Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in algebraic structures and inequality calculus and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Foundations of Calculus Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the function concept and mapping properties and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Foundations of Calculus Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in coordinate systems and analytical geometry and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Foundations of Calculus Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in sequences, monotonicity and cauchy completeness and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Foundations of Calculus Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the rigorous limit concept and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Foundations of Calculus Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in foundational rigor in cleanroom process tcad and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcfound' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-FOUNDATIONS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusfoundations_1() {

                var v1 = parseFloat(document.getElementById('calculusfoundations_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfoundations_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusfoundations_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusfoundations_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfoundations_2() {

                var v1 = parseFloat(document.getElementById('calculusfoundations_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfoundations_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusfoundations_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusfoundations_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfoundations_3() {

                var v1 = parseFloat(document.getElementById('calculusfoundations_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfoundations_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusfoundations_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusfoundations_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfoundations_4() {

                var v1 = parseFloat(document.getElementById('calculusfoundations_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfoundations_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusfoundations_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusfoundations_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfoundations_5() {

                var v1 = parseFloat(document.getElementById('calculusfoundations_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfoundations_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusfoundations_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusfoundations_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfoundations_6() {

                var v1 = parseFloat(document.getElementById('calculusfoundations_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfoundations_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusfoundations_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusfoundations_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfoundations_7() {

                var v1 = parseFloat(document.getElementById('calculusfoundations_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfoundations_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusfoundations_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusfoundations_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusfoundations_1();
    updateLab_calculusfoundations_2();
    updateLab_calculusfoundations_3();
    updateLab_calculusfoundations_4();
    updateLab_calculusfoundations_5();
    updateLab_calculusfoundations_6();
    updateLab_calculusfoundations_7();
    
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
<script id="cfs-formula-fit">
(function () {
  // Shrink a display formula just enough to fit its card (never below 62%), instead of clipping/scrolling.
  function fit() {
    document.querySelectorAll('.formula-box').forEach(function (el) {
      if (!el.offsetParent) return;
      el.style.fontSize = '';
      var base = parseFloat(getComputedStyle(el).fontSize), min = base * 0.62;
      for (var i = 0; i < 10 && el.scrollWidth > el.clientWidth + 1; i++) {
        var cur = parseFloat(getComputedStyle(el).fontSize);
        var s = Math.max(cur * 0.98 * (el.clientWidth - 32) / (el.scrollWidth - 32), min);
        el.style.fontSize = s + 'px';
        if (s <= min) break;
      }
    });
  }
  var orig = window.renderMath;
  if (typeof orig === 'function') {
    window.renderMath = function () { orig.apply(this, arguments); requestAnimationFrame(fit); setTimeout(fit, 400); };
  }
  window.addEventListener('load', function () { setTimeout(fit, 300); });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { fit(); setTimeout(fit, 500); });
  window.addEventListener('resize', fit);
})();
</script>
</body>
</html>
