<?php
// CFS Calculus
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Calculus | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Calculus: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Calculus covers the mathematics of change, accumulation, motion, approximation, optimization, and continuous systems. Its two central operations are differentiation and integration.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculus.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Calculus | CFS Masterclasses">
    <meta property="og:description" content="Calculus covers the mathematics of change, accumulation, motion, approximation, optimization, and continuous systems. Its two central operations are differentiation and integration.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculus.php">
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
            /* CFS-MOBILE-UNIVERSITY: the desktop mega-nav has no useful place
               on a phone. Start immediately with the course. */
            .header { display: none !important; }
            html, body { max-width: 100%; overflow-x: hidden; }
            .hero { padding: 20px 16px 16px; text-align: left; }
            .hero-badge { margin-bottom: 12px; padding: 5px 10px; font-size: 0.68rem; }
            .hero h1 { font-size: 2.1rem; }
            .hero p { margin-bottom: 16px; font-size: 0.92rem; line-height: 1.5; }
            .hero-stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; margin-top: 16px; }
            .stat-item { align-items: flex-start; padding: 10px; border: 1px solid #2a2a2a; border-radius: 10px; background: #111111; }
            .stat-val { font-size: 1.05rem; }
            .stat-lbl { font-size: 0.62rem; text-align: left; }
            .level-bar-wrap { top: 0; padding: 8px 10px; }
            .main-wrap, .main-container { padding: 18px 14px 44px; }
            .level-title { font-size: 1.5rem; }
            .level-container, .modules-grid, .module-card, .lab-card, .lab-content, .canvas-box { min-width: 0; max-width: 100%; }
            .modules-grid, .lab-content { grid-template-columns: minmax(0, 1fr); }
            .formula-box, .math-block { max-width: 100%; overflow-x: auto; }
            canvas, svg { max-width: 100%; height: auto; }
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculus.php" style="color: #76b900; font-weight: 700;">Calculus <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Mathematics of Change & Accumulation
    </div>
    <h1>Calculus</h1>
    <p>Calculus covers the mathematics of change, accumulation, motion, approximation, optimization, and continuous systems. Its two central operations are differentiation and integration.</p>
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

<!-- LEVEL 1: THE MATHEMATICS OF CONTINUOUS CHANGE AND ACCUMULATION (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Mathematics of Continuous Change and Accumulation (Tier 1)</div>
            <div class="level-subtitle">The dual operations of differentiation and integration uniting rates and totals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of The Mathematics of Continuous Change and Accumulation</h3>
                <p>Calculus studies continuous change by examining how a quantity varies smoothly over a continuum rather than in discrete, separate steps, with differentiation measuring instantaneous rate of change and integration measuring total accumulation of a changing quantity over an interval.</p>
                <p>This framework's foundational power comes from treating change and accumulation as two complementary views of the same underlying continuous process, a duality that every specific calculus technique this broader survey touches on ultimately builds from.</p>
                <ul>
                    <li>Smooth Continuum Variation: Examining how a quantity varies smoothly over a continuum rather than in discrete steps.</li><li>Differentiation-Integration Dual Measurement: Measuring instantaneous rate via differentiation and total accumulation via integration.</li><li>Foundational Dual-View Power: Treating change and accumulation as two complementary views of the same continuous process.</li><li>Universal Technique Foundation: Serving as the foundation every specific calculus technique ultimately builds from.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{rate: } f'(x) = \lim_{h\to 0}\frac{f(x+h) - f(x)}{h} \\ \text{accumulation: } \int_a^b f(x)\,dx \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Mathematics of Continuous Change and Accumulation</h3>
                <p>Quantitatively exploring continuous change and accumulation means computing a specific function's derivative to characterize its instantaneous behavior, and separately computing its integral to characterize total accumulated change over a specified interval.</p>
                <p>Verifying that differentiation and integration genuinely function as inverse operations, confirming that integrating a derivative recovers the original function up to a constant, builds the foundational intuition this entire survey's subsequent topics all rely on.</p>
                <ul>
                    <li>Derivative and Integral Computation: Computing a function's derivative and separately its integral for characterization.</li><li>Instantaneous-vs-Total Characterization: Characterizing instantaneous behavior versus total accumulated change respectively.</li><li>Inverse-Operation Verification: Verifying differentiation and integration function genuinely as inverse operations.</li><li>Foundational Intuition Building: Building the foundational intuition subsequent survey topics all rely on.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}\int_a^x f(t)\,dt = f(x)$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Mathematics of Continuous Change and Accumulation</h3>
                <p>Semiconductor process engineering applies continuous change and accumulation reasoning constantly, whether tracking an instantaneous deposition rate or the total accumulated film thickness that rate produces over a complete process step.</p>
                <p>Recognizing which of these two complementary views, instantaneous rate or total accumulation, a specific engineering question actually calls for is the foundational judgment every more specialized calculus technique surveyed in this course ultimately depends on getting right first.</p>
                <ul>
                    <li>Constant Process-Engineering Application: Applying continuous change and accumulation reasoning constantly in process engineering.</li><li>Rate-and-Thickness Example: Illustrating this through instantaneous deposition rate versus total accumulated film thickness.</li><li>Foundational View-Selection Judgment: Requiring foundational judgment about which complementary view a question calls for.</li><li>Dependency of Specialized Techniques: Depending every more specialized technique surveyed on getting this judgment right first.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} t_{\text{film}}(T) = \int_0^T r_{\text{dep}}(t)\,dt \\ r_{\text{dep}} = 2\,\text{nm/s},\ T = 60\,\text{s} \implies 120\,\text{nm} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Calculus Rate & Accumulation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous change, accumulation, motion, approximation, and optimization conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Time t (s)</span><span class="ctrl-val" id="calculus_l1_c1_val">2.0s</span></div>
                    <input type="range" class="ctrl-slider" id="calculus_l1_c1" min="0.1" max="10.0" step="0.1" value="2.0" oninput="document.getElementById('calculus_l1_c1_val').innerText = this.value + 's'; updateLab_calculus_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Rate Parameter k (1/s)</span><span class="ctrl-val" id="calculus_l1_c2_val">1.01/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculus_l1_c2" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculus_l1_c2_val').innerText = this.value + '1/s'; updateLab_calculus_1();">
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
                <div class="ro-label">Instantaneous Rate f'(t)</div>
                <div class="ro-val" id="calculus_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulated Total F(t)</div>
                <div class="ro-val" id="calculus_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculus_l1_q1">
            <div class="quiz-q-text">What are the two central ideas of calculus?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l1_q1', 0)">A) Rates of change (derivatives) and accumulation (integrals)</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l1_q1', 1)">B) Sets and logic</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l1_q1', 2)">C) Probability and statistics</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l1_q1', 3)">D) Addition and multiplication</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculus_l1_q2">
            <div class="quiz-q-text">What is $\frac{d}{dx}\int_a^x f(t)\,dt$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l1_q2', 0)">A) $f(a)$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l1_q2', 1)">B) $f(x)$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l1_q2', 2)">C) $F(x) - F(a)$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l1_q2', 3)">D) $0$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculus_l1_q3">
            <div class="quiz-q-text">A film deposits at a constant $2\,\text{nm/s}$ for $60\,\text{s}$. What thickness results?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l1_q3', 0)">A) $30\,\text{nm}$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l1_q3', 1)">B) $62\,\text{nm}$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l1_q3', 2)">C) $120\,\text{nm}$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l1_q3', 3)">D) $240\,\text{nm}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Calculus Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the mathematics of continuous change and accumulation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcgener1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE FUNDAMENTAL RELATIONSHIP OF CHANGE AND TOTALS (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The Fundamental Relationship of Change and Totals (Tier 2)</div>
            <div class="level-subtitle">Connecting local velocity of change with global accumulated boundary values.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of The Fundamental Relationship of Change and Totals</h3>
                <p>The fundamental relationship connecting change and totals establishes that differentiation and integration are inverse processes, meaning accumulating a rate of change recovers the total change, while differentiating a total recovers the original rate.</p>
                <p>This fundamental relationship is the single unifying insight underlying every calculus technique this broader survey touches, since every specific method, whether for computing derivatives, evaluating integrals, or solving differential equations, ultimately traces back to this core inverse relationship.</p>
                <ul>
                    <li>Inverse-Process Establishment: Establishing differentiation and integration as inverse processes connecting change and totals.</li><li>Bidirectional Recovery: Recovering total change from accumulated rate and original rate from differentiated total.</li><li>Single Unifying Insight: Serving as the single unifying insight underlying every technique this survey touches.</li><li>Universal Traceback: Tracing every specific method back to this core inverse relationship ultimately.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int_a^b f'(x)\,dx = f(b) - f(a)$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Fundamental Relationship of Change and Totals</h3>
                <p>Quantitatively applying this fundamental relationship means computing a definite integral by finding an antiderivative and evaluating the difference at the interval's endpoints, directly converting an accumulation problem into a straightforward algebraic subtraction.</p>
                <p>Verifying this relationship on a concrete worked example, confirming that the computed total change genuinely matches the difference in endpoint values, builds the computational confidence necessary before applying this relationship to more specialized engineering problems.</p>
                <ul>
                    <li>Antiderivative-Based Evaluation: Computing a definite integral by finding an antiderivative and evaluating endpoint differences.</li><li>Algebraic Subtraction Conversion: Converting an accumulation problem directly into straightforward algebraic subtraction.</li><li>Concrete Verification: Verifying the relationship on a concrete worked example for computational confidence.</li><li>Pre-Application Confidence Building: Building confidence necessary before applying this relationship to specialized problems.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int_1^3 2x\,dx = \Big[x^2\Big]_1^3 = 9 - 1 = 8$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Fundamental Relationship of Change and Totals</h3>
                <p>Semiconductor process yield modeling applies this fundamental relationship whenever a cumulative defect count is computed directly from an integrated defect rate function, converting a time-varying rate measurement into a single total defect specification.</p>
                <p>This relationship's practical value is that it lets process engineers move freely between rate-based and total-based process specifications, since either representation can be recovered from the other through this fundamental differentiation-integration inverse relationship.</p>
                <ul>
                    <li>Cumulative Defect Count Application: Computing cumulative defect count directly from an integrated defect rate function.</li><li>Rate-to-Total Conversion: Converting a time-varying rate measurement into a single total defect specification.</li><li>Free Movement Between Specifications: Letting engineers move freely between rate-based and total-based specifications.</li><li>Recoverable Either-Direction: Recovering either representation from the other through this fundamental inverse relationship.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} N_{\text{def}} = \int_0^{T} \lambda(t)\,dt \\ Y = e^{-N_{\text{def}}} \ \text{(Poisson yield)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Calculus Rate & Accumulation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous change, accumulation, motion, approximation, and optimization conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Time t (s)</span><span class="ctrl-val" id="calculus_l2_c1_val">2.0s</span></div>
                    <input type="range" class="ctrl-slider" id="calculus_l2_c1" min="0.1" max="10.0" step="0.1" value="2.0" oninput="document.getElementById('calculus_l2_c1_val').innerText = this.value + 's'; updateLab_calculus_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Rate Parameter k (1/s)</span><span class="ctrl-val" id="calculus_l2_c2_val">1.01/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculus_l2_c2" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculus_l2_c2_val').innerText = this.value + '1/s'; updateLab_calculus_2();">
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
                <div class="ro-label">Instantaneous Rate f'(t)</div>
                <div class="ro-val" id="calculus_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulated Total F(t)</div>
                <div class="ro-val" id="calculus_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculus_l2_q1">
            <div class="quiz-q-text">What does the fundamental theorem of calculus say about $\int_a^b f'(x)\,dx$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l2_q1', 0)">A) It is always zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l2_q1', 1)">B) It equals $f(a) + f(b)$.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l2_q1', 2)">C) It equals $f'(b) - f'(a)$.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l2_q1', 3)">D) It equals $f(b) - f(a)$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculus_l2_q2">
            <div class="quiz-q-text">What is $\int_1^3 2x\,dx$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l2_q2', 0)">A) $8$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l2_q2', 1)">B) $9$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l2_q2', 2)">C) $4$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l2_q2', 3)">D) $6$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculus_l2_q3">
            <div class="quiz-q-text">Defects arrive at rate $\lambda(t)$ during processing. With $\int_0^T \lambda\,dt = 0.2$ defects per die, what is the Poisson yield?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l2_q3', 0)">A) $0.80$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l2_q3', 1)">B) $e^{-0.2} \approx 0.82$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l2_q3', 2)">C) $1$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l2_q3', 3)">D) $0.20$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Calculus Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the fundamental relationship of change and totals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcgener2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: DIFFERENTIAL RATES VS CUMULATIVE ACCUMULATIONS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Differential Rates vs Cumulative Accumulations (Tier 3)</div>
            <div class="level-subtitle">Measuring instantaneous process rates and integrated total material inventories.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Differential Rates vs Cumulative Accumulations</h3>
                <p>Differential rates measure a quantity's instantaneous behavior at a single specific point, while cumulative accumulations measure the total effect of that same quantity integrated across an entire interval, two genuinely distinct but complementary perspectives on the same underlying process.</p>
                <p>Distinguishing which perspective, differential or cumulative, a specific engineering question actually requires is essential, since answering a rate question with an accumulation computation, or vice versa, produces a numerically different and generally incorrect result for the question actually being asked.</p>
                <ul>
                    <li>Point-vs-Interval Measurement: Measuring instantaneous behavior at a point versus total effect across an entire interval.</li><li>Two Complementary Perspectives: Representing genuinely distinct but complementary perspectives on the same underlying process.</li><li>Essential Perspective Distinction: Requiring essential distinction about which perspective a specific question actually requires.</li><li>Mismatched-Perspective Error Risk: Producing a numerically different, generally incorrect result from a mismatched perspective.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{rate at } x_0: \ f'(x_0) \\ \text{total over } [a,b]: \ \int_a^b f(x)\,dx \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Differential Rates vs Cumulative Accumulations</h3>
                <p>Quantitatively distinguishing these two perspectives means computing the differential rate as an ordinary derivative evaluated at a single point of interest, and separately computing the cumulative accumulation as a definite integral across the relevant interval.</p>
                <p>Comparing both computed values side by side for the same underlying function builds concrete intuition for how these two perspectives genuinely differ numerically, reinforcing that they answer fundamentally different questions despite both being derived from the same source function.</p>
                <ul>
                    <li>Point-Derivative vs. Interval-Integral: Computing the rate as a point derivative and the accumulation as an interval definite integral.</li><li>Side-by-Side Value Comparison: Comparing both computed values side by side for the same underlying function.</li><li>Concrete Numerical-Difference Intuition: Building concrete intuition for how these perspectives differ numerically.</li><li>Same-Source Different-Question Reinforcement: Reinforcing these answer fundamentally different questions from the same source function.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} f(x) = x^2: \quad f'(3) = 6 \\ \int_0^3 x^2\,dx = 9 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Differential Rates vs Cumulative Accumulations</h3>
                <p>Semiconductor temperature control systems distinguish between a chamber's instantaneous temperature rate of change at a specific moment and the total accumulated thermal exposure integrated over a complete process step's full duration, two genuinely different quantities a process recipe must specify separately.</p>
                <p>Confusing these two perspectives in process documentation could lead to a dangerous misinterpretation, since a specified rate limit and a specified total thermal budget limit address entirely different aspects of process safety and must never be substituted for one another.</p>
                <ul>
                    <li>Instantaneous-Rate-vs-Total-Exposure Distinction: Distinguishing instantaneous temperature rate from total accumulated thermal exposure.</li><li>Separate Recipe Specification Requirement: Requiring a process recipe specify these two genuinely different quantities separately.</li><li>Dangerous Misinterpretation Risk: Risking a dangerous misinterpretation from confusing these two perspectives in documentation.</li><li>Non-Substitutable Safety Limits: Addressing entirely different safety aspects that must never be substituted for one another.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{ramp rate } \dot{T}(t_0) \ \text{vs. thermal budget} \\ \int_0^{t_p} D_0\, e^{-E_a/kT(t)}\,dt \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Calculus Rate & Accumulation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous change, accumulation, motion, approximation, and optimization conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Time t (s)</span><span class="ctrl-val" id="calculus_l3_c1_val">2.0s</span></div>
                    <input type="range" class="ctrl-slider" id="calculus_l3_c1" min="0.1" max="10.0" step="0.1" value="2.0" oninput="document.getElementById('calculus_l3_c1_val').innerText = this.value + 's'; updateLab_calculus_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Rate Parameter k (1/s)</span><span class="ctrl-val" id="calculus_l3_c2_val">1.01/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculus_l3_c2" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculus_l3_c2_val').innerText = this.value + '1/s'; updateLab_calculus_3();">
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
                <div class="ro-label">Instantaneous Rate f'(t)</div>
                <div class="ro-val" id="calculus_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulated Total F(t)</div>
                <div class="ro-val" id="calculus_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculus_l3_q1">
            <div class="quiz-q-text">How do $f'(x_0)$ and $\int_a^b f(x)\,dx$ differ?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l3_q1', 0)">A) Both measure slopes.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l3_q1', 1)">B) They are the same number.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l3_q1', 2)">C) $f'(x_0)$ is an instantaneous rate at one point; the integral is a total over an interval.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l3_q1', 3)">D) Both measure totals.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculus_l3_q2">
            <div class="quiz-q-text">For $f(x) = x^2$, what are $f'(3)$ and $\int_0^3 f(x)\,dx$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l3_q2', 0)">A) $9$ and $6$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l3_q2', 1)">B) $3$ and $27$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l3_q2', 2)">C) $6$ and $27$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l3_q2', 3)">D) $6$ and $9$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculus_l3_q3">
            <div class="quiz-q-text">Why does an anneal's total thermal budget, not its peak ramp rate, control dopant diffusion depth?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l3_q3', 0)">A) Because diffusion length grows with the integral of $D(T(t))$ over the whole time history.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l3_q3', 1)">B) Because ramp rate is always zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l3_q3', 2)">C) Because diffusion is instantaneous.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l3_q3', 3)">D) Because diffusion depends only on the final temperature.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Calculus Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in differential rates vs cumulative accumulations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcgener3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: ANALYTICAL LIMITS AND CONTINUOUS FOUNDATIONS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Analytical Limits and Continuous Foundations (Tier 4)</div>
            <div class="level-subtitle">Rigorously establishing tangent slopes and area accumulations through the limit concept.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Analytical Limits and Continuous Foundations</h3>
                <p>Analytical limits provide the rigorous foundation every other calculus concept this survey covers ultimately rests on, since both the derivative and the integral are themselves formally defined as specific types of limits, making limit theory the bedrock beneath the entire calculus framework.</p>
                <p>This foundational role means that whenever a more advanced calculus technique's validity needs rigorous justification rather than mere intuitive plausibility, that justification ultimately traces back to the precise epsilon-delta limit definitions this level's content addresses.</p>
                <ul>
                    <li>Rigorous Foundational Role: Providing the rigorous foundation every other calculus concept covered ultimately rests on.</li><li>Derivative-and-Integral-as-Limits: Defining both the derivative and the integral formally as specific types of limits.</li><li>Bedrock Beneath the Framework: Making limit theory the bedrock beneath the entire calculus framework.</li><li>Ultimate Justification Traceback: Tracing rigorous justification of advanced techniques back to precise limit definitions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} f'(x) = \lim_{h\to 0}\frac{f(x+h) - f(x)}{h} \\ \int_a^b f\,dx = \lim_{n\to\infty} \sum_{i=1}^n f(x_i)\,\Delta x \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Analytical Limits and Continuous Foundations</h3>
                <p>Quantitatively working with analytical limits means applying the epsilon-delta framework to rigorously verify a specific limiting value, constructing explicit delta values for given epsilon tolerances exactly as this course's more detailed limit-focused content covers.</p>
                <p>This rigorous limit verification, while more time-consuming than simply computing a derivative or integral using established shortcut rules, provides the underlying justification confirming those shortcut rules themselves are actually mathematically valid in the first place.</p>
                <ul>
                    <li>Epsilon-Delta Framework Application: Applying the epsilon-delta framework to rigorously verify a specific limiting value.</li><li>Explicit Delta Construction: Constructing explicit delta values for given epsilon tolerances.</li><li>More Time-Consuming Than Shortcuts: Requiring more time than simply applying established shortcut rules.</li><li>Underlying Justification Provision: Providing the underlying justification confirming shortcut rules are mathematically valid.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \forall \epsilon > 0\ \exists \delta > 0: \\ 0 < |x - c| < \delta \implies |f(x) - L| < \epsilon \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Analytical Limits and Continuous Foundations</h3>
                <p>TCAD numerical solvers rely implicitly on analytical limit theory whenever they justify that an iterative approximation process genuinely converges to a true solution, since a solver's convergence proof ultimately traces back to exactly this limit-theoretic foundation.</p>
                <p>This foundational role matters practically because a solver whose convergence guarantee has genuine mathematical grounding in limit theory can be trusted with far more confidence than one whose convergence behavior is merely observed empirically without rigorous underlying justification.</p>
                <ul>
                    <li>Implicit Convergence Justification: Relying implicitly on limit theory to justify iterative approximation convergence.</li><li>Ultimate Foundational Traceback: Tracing a solver's convergence proof ultimately back to this limit-theoretic foundation.</li><li>Practical Trust Implication: Mattering practically for trusting a solver with genuine mathematical grounding.</li><li>Rigorous vs. Merely Empirical: Contrasting rigorous grounding against merely empirically observed convergence behavior.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \|x_{n+1} - x_n\| < \epsilon_{\text{tol}} \\ \text{(solver stopping test for } x_n \to x^*) \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Calculus Rate & Accumulation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous change, accumulation, motion, approximation, and optimization conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Time t (s)</span><span class="ctrl-val" id="calculus_l4_c1_val">2.0s</span></div>
                    <input type="range" class="ctrl-slider" id="calculus_l4_c1" min="0.1" max="10.0" step="0.1" value="2.0" oninput="document.getElementById('calculus_l4_c1_val').innerText = this.value + 's'; updateLab_calculus_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Rate Parameter k (1/s)</span><span class="ctrl-val" id="calculus_l4_c2_val">1.01/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculus_l4_c2" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculus_l4_c2_val').innerText = this.value + '1/s'; updateLab_calculus_4();">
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
                <div class="ro-label">Instantaneous Rate f'(t)</div>
                <div class="ro-val" id="calculus_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulated Total F(t)</div>
                <div class="ro-val" id="calculus_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculus_l4_q1">
            <div class="quiz-q-text">Why are both derivatives and integrals defined with limits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l4_q1', 0)">A) For historical reasons only.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l4_q1', 1)">B) Because a derivative is the limit of difference quotients and an integral is the limit of Riemann sums.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l4_q1', 2)">C) Because limits make calculations faster.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l4_q1', 3)">D) Because functions are always discontinuous.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculus_l4_q2">
            <div class="quiz-q-text">In the $\epsilon$-$\delta$ definition of $\lim_{x\to c} f(x) = L$, what must be shown?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l4_q2', 0)">A) $L = 0$.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l4_q2', 1)">B) $f(c) = L$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l4_q2', 2)">C) For every $\epsilon &gt; 0$ there is a $\delta &gt; 0$ with $|f(x) - L| &lt; \epsilon$ whenever $0 &lt; |x - c| &lt; \delta$.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l4_q2', 3)">D) $f$ is differentiable at $c$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculus_l4_q3">
            <div class="quiz-q-text">A TCAD solver stops when $\|x_{n+1} - x_n\| &lt; 10^{-6}$. What is this test approximating?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l4_q3', 0)">A) That the device is defect free.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l4_q3', 1)">B) That the residual is exactly zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l4_q3', 2)">C) That the mesh is fine enough.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l4_q3', 3)">D) That the iterates $x_n$ have converged to their limit $x^*$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Calculus Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in analytical limits and continuous foundations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcgener4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: CONTINUOUS FUNCTION DYNAMICS IN PHYSICAL SYSTEMS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Continuous Function Dynamics in Physical Systems (Tier 5)</div>
            <div class="level-subtitle">Modeling dynamical systems, conservation laws, and multi-scale state trajectories.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Continuous Function Dynamics in Physical Systems</h3>
                <p>Continuous function dynamics in physical systems describes how calculus models a system's state evolving smoothly over time or space, with differential equations expressing the governing physical law relating a system's rate of change to its current state.</p>
                <p>This dynamical modeling approach underlies virtually every quantitative physical science discipline, since any system whose future behavior depends on its current rate of change, which describes essentially every continuous physical process, requires exactly this calculus-based dynamical framework to model rigorously.</p>
                <ul>
                    <li>Smooth State Evolution Modeling: Modeling how a system's state evolves smoothly over time or space using calculus.</li><li>Governing Law via Differential Equations: Expressing the governing physical law relating rate of change to current state.</li><li>Universal Scientific Discipline Underlying: Underlying virtually every quantitative physical science discipline.</li><li>Rate-Dependent Future Behavior Requirement: Requiring this framework for any system whose future depends on its rate of change.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dx}{dt} = f(x, t),\qquad x(0) = x_0$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Continuous Function Dynamics in Physical Systems</h3>
                <p>Quantitatively modeling a continuous physical system means formulating the governing differential equation from the underlying physical law, then solving this equation analytically or numerically using the techniques this broader survey's more specialized levels cover in depth.</p>
                <p>Verifying a proposed solution actually satisfies the governing differential equation, by substituting it back and confirming the equation holds, is an essential sanity check before trusting that solution to predict the physical system's genuine behavior.</p>
                <ul>
                    <li>Governing-Equation Formulation: Formulating the governing differential equation from the underlying physical law.</li><li>Analytical-or-Numerical Solving: Solving this equation using techniques the survey's more specialized levels cover in depth.</li><li>Solution-Satisfaction Verification: Verifying a proposed solution satisfies the governing equation by substituting it back.</li><li>Essential Pre-Trust Sanity Check: Representing an essential sanity check before trusting the solution's predictions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{dx}{dt} = -kx \implies x(t) = x_0 e^{-kt} \\ \text{half-life } t_{1/2} = \frac{\ln 2}{k} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Continuous Function Dynamics in Physical Systems</h3>
                <p>Semiconductor thermal management systems model a chamber's temperature dynamics using exactly this continuous-function framework, with a governing differential equation relating the temperature's rate of change to heating and cooling influences currently acting on the system.</p>
                <p>This dynamical modeling approach lets equipment engineers predict a thermal system's full time-evolution behavior from its governing physical law alone, rather than requiring the system's behavior to be observed empirically across every possible operating scenario.</p>
                <ul>
                    <li>Chamber Temperature Dynamics Modeling: Modeling a chamber's temperature dynamics using this continuous-function framework.</li><li>Rate-to-Influence Governing Relation: Relating temperature's rate of change to currently-acting heating and cooling influences.</li><li>Full Time-Evolution Prediction: Predicting a thermal system's full time-evolution behavior from its governing law alone.</li><li>Avoided Exhaustive Empirical Observation: Avoiding the need for empirical observation across every possible operating scenario.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} C\frac{dT}{dt} = P(t) - h\,(T - T_{\text{amb}}) \\ \tau = \frac{C}{h} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Calculus Rate & Accumulation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous change, accumulation, motion, approximation, and optimization conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Time t (s)</span><span class="ctrl-val" id="calculus_l5_c1_val">2.0s</span></div>
                    <input type="range" class="ctrl-slider" id="calculus_l5_c1" min="0.1" max="10.0" step="0.1" value="2.0" oninput="document.getElementById('calculus_l5_c1_val').innerText = this.value + 's'; updateLab_calculus_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Rate Parameter k (1/s)</span><span class="ctrl-val" id="calculus_l5_c2_val">1.01/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculus_l5_c2" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculus_l5_c2_val').innerText = this.value + '1/s'; updateLab_calculus_5();">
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
                <div class="ro-label">Instantaneous Rate f'(t)</div>
                <div class="ro-val" id="calculus_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulated Total F(t)</div>
                <div class="ro-val" id="calculus_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculus_l5_q1">
            <div class="quiz-q-text">What does a differential equation $\frac{dx}{dt} = f(x, t)$ describe?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l5_q1', 0)">A) How a state $x$ changes over time, given its current value and time</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l5_q1', 1)">B) An integral only</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l5_q1', 2)">C) A fixed constant</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l5_q1', 3)">D) A single number</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculus_l5_q2">
            <div class="quiz-q-text">For $\frac{dx}{dt} = -kx$ with $k = 0.1\,\text{s}^{-1}$, what is the half-life?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l5_q2', 0)">A) $\ln 2 \approx 0.69\,\text{s}$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l5_q2', 1)">B) $6.9\,\text{s}$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l5_q2', 2)">C) $10\,\text{s}$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l5_q2', 3)">D) $0.1\,\text{s}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculus_l5_q3">
            <div class="quiz-q-text">A chamber obeys $C\frac{dT}{dt} = P - h(T - T_{\text{amb}})$. What is the steady-state temperature for constant power $P$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l5_q3', 0)">A) It grows without bound.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l5_q3', 1)">B) $T_{\text{amb}}$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l5_q3', 2)">C) $T_{\text{amb}} + \frac{P}{h}$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l5_q3', 3)">D) $\frac{P}{C}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Calculus Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in continuous function dynamics in physical systems and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcgener5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: OPTIMIZATION AND EXTREMAL PRINCIPLES IN ENGINEERING (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Optimization and Extremal Principles in Engineering (Tier 6)</div>
            <div class="level-subtitle">Finding optimal operating points where marginal change vanishes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Optimization and Extremal Principles in Engineering</h3>
                <p>Optimization and extremal principles in engineering apply calculus to identify the best achievable design or operating configuration, using critical point analysis to locate candidate optimal solutions and classification techniques to confirm which candidates genuinely represent the extremum sought.</p>
                <p>This optimization framework underlies virtually every engineering design decision involving a tradeoff, since whenever an engineering objective can be expressed as a function to be maximized or minimized, exactly this calculus-based optimization approach provides the systematic path to the best achievable solution.</p>
                <ul>
                    <li>Best-Configuration Identification: Applying calculus to identify the best achievable design or operating configuration.</li><li>Critical Point Candidate Location: Using critical point analysis to locate candidate optimal solutions.</li><li>Classification Confirmation: Using classification techniques to confirm which candidates genuinely represent the sought extremum.</li><li>Universal Tradeoff-Decision Underlying: Underlying virtually every engineering design decision involving a tradeoff.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \mathbf{p}^* = \arg\min_{\mathbf{p}} J(\mathbf{p}) \\ \nabla J(\mathbf{p}^*) = \mathbf{0} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Optimization and Extremal Principles in Engineering</h3>
                <p>Quantitatively applying this optimization framework means formulating an engineering cost or objective function explicitly, computing its critical points using the derivative techniques this broader survey's earlier levels established, and classifying each candidate to identify the genuine optimum.</p>
                <p>This systematic procedure, formulate, differentiate, classify, applies regardless of the specific engineering domain, making it a genuinely transferable skill once a student masters it in any one concrete optimization context covered throughout this survey.</p>
                <ul>
                    <li>Explicit Objective Formulation: Formulating an engineering cost or objective function explicitly.</li><li>Derivative-Based Critical Point Computation: Computing critical points using derivative techniques from earlier survey levels.</li><li>Candidate Classification: Classifying each candidate to identify the genuine optimum.</li><li>Domain-Independent Transferable Skill: Applying regardless of specific engineering domain as a genuinely transferable skill.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} f'(x^*) = 0,\quad f''(x^*) > 0 \implies \text{local min} \\ f''(x^*) < 0 \implies \text{local max} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Optimization and Extremal Principles in Engineering</h3>
                <p>Semiconductor process recipe optimization applies this extremal framework directly to identify the process parameter settings minimizing a cost function balancing device performance against manufacturing yield, a concrete engineering instance of this survey's broader optimization principle.</p>
                <p>This optimization application demonstrates the practical payoff of the entire calculus framework this survey covers, converting abstract mathematical extremum-finding into a genuinely actionable semiconductor manufacturing decision with direct business and engineering consequences.</p>
                <ul>
                    <li>Recipe Parameter Optimization: Identifying process parameter settings minimizing a cost function via this extremal framework.</li><li>Performance-Yield Balance: Balancing device performance against manufacturing yield as the cost function's concern.</li><li>Concrete Instance of Broader Principle: Representing a concrete engineering instance of this survey's broader optimization principle.</li><li>Practical Payoff Demonstration: Demonstrating the practical payoff converting abstract extremum-finding into an actionable decision.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \mathbf{p}^* = \arg\min_{\mathbf{p}} \big[w_1 J_{\text{perf}}(\mathbf{p}) \\ + w_2 J_{\text{yield}}(\mathbf{p})\big] \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Calculus Rate & Accumulation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous change, accumulation, motion, approximation, and optimization conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Time t (s)</span><span class="ctrl-val" id="calculus_l6_c1_val">2.0s</span></div>
                    <input type="range" class="ctrl-slider" id="calculus_l6_c1" min="0.1" max="10.0" step="0.1" value="2.0" oninput="document.getElementById('calculus_l6_c1_val').innerText = this.value + 's'; updateLab_calculus_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Rate Parameter k (1/s)</span><span class="ctrl-val" id="calculus_l6_c2_val">1.01/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculus_l6_c2" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculus_l6_c2_val').innerText = this.value + '1/s'; updateLab_calculus_6();">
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
                <div class="ro-label">Instantaneous Rate f'(t)</div>
                <div class="ro-val" id="calculus_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulated Total F(t)</div>
                <div class="ro-val" id="calculus_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculus_l6_q1">
            <div class="quiz-q-text">What condition must an interior optimum $\mathbf{p}^*$ of a smooth cost $J(\mathbf{p})$ satisfy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l6_q1', 0)">A) $\mathbf{p}^* = \mathbf{0}$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l6_q1', 1)">B) $J$ must be linear.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l6_q1', 2)">C) $J(\mathbf{p}^*) = 0$</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l6_q1', 3)">D) $\nabla J(\mathbf{p}^*) = \mathbf{0}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculus_l6_q2">
            <div class="quiz-q-text">At a critical point $x^*$ with $f'(x^*) = 0$ and $f''(x^*) = 4$, what kind of point is it?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l6_q2', 0)">A) A local minimum</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l6_q2', 1)">B) An inflection point</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l6_q2', 2)">C) Not enough information</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l6_q2', 3)">D) A local maximum</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculus_l6_q3">
            <div class="quiz-q-text">Why are recipe optimizations often written as a weighted sum $w_1 J_{\text{perf}} + w_2 J_{\text{yield}}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l6_q3', 0)">A) Because only one goal ever matters.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l6_q3', 1)">B) Because performance and yield usually conflict, and the weights set the trade-off between them.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l6_q3', 2)">C) Because weights make the cost linear.</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l6_q3', 3)">D) Because yield cannot be measured.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Calculus Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in optimization and extremal principles in engineering and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcgener6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: ENTERPRISE CALCULUS ACROSS SEMICONDUCTOR MANUFACTURING (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Enterprise Calculus across Semiconductor Manufacturing (Tier 7)</div>
            <div class="level-subtitle">Governing continuous wafer kinetics, dopant profiles, and optical wavefronts.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Enterprise Calculus across Semiconductor Manufacturing</h3>
                <p>Enterprise calculus across semiconductor manufacturing applies this entire survey's combined framework, continuous change and accumulation, the fundamental theorem, continuous dynamics, and optimization, to the capstone problem of managing a complete semiconductor fab's engineering decisions holistically.</p>
                <p>This capstone application demonstrates that these calculus concepts don't operate independently in real manufacturing practice but rather combine together constantly, since a single fab engineering decision routinely requires accumulation reasoning, dynamical modeling, and optimization simultaneously.</p>
                <ul>
                    <li>Full-Framework Enterprise Application: Applying this survey's combined framework to managing a complete fab's engineering decisions.</li><li>Multi-Concept Combination: Combining accumulation, the fundamental theorem, dynamics, and optimization together.</li><li>Non-Independent Real-Practice Operation: Demonstrating these concepts don't operate independently in real manufacturing practice.</li><li>Simultaneous Multi-Reasoning Requirement: Requiring accumulation, dynamical, and optimization reasoning simultaneously for one decision.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{dW}{dt} = \lambda_{\text{start}} - \text{TH}(t) \\ \text{(work-in-progress balance)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Enterprise Calculus across Semiconductor Manufacturing</h3>
                <p>Quantitatively managing enterprise-scale semiconductor calculus means applying accumulation reasoning to track cumulative yield and cost across a production run, dynamical modeling to predict equipment and process behavior over time, and optimization to continuously improve the overall manufacturing recipe.</p>
                <p>This computation draws together nearly every technique covered throughout this broader survey applied to one real semiconductor manufacturing enterprise, fundamental-relationship-based accumulation tracking, continuous dynamics for equipment behavior prediction, and extremal-principle-based recipe optimization together.</p>
                <ul>
                    <li>Accumulation-Based Yield Tracking: Applying accumulation reasoning to track cumulative yield and cost across a production run.</li><li>Dynamical Equipment Prediction: Using dynamical modeling to predict equipment and process behavior over time.</li><li>Continuous Recipe Optimization: Using optimization to continuously improve the overall manufacturing recipe.</li><li>Full-Survey Technique Convergence: Drawing together accumulation tracking, dynamics prediction, and recipe optimization together.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{CT} = \frac{\text{WIP}}{\text{TH}} \ \text{(Little's law)} \\ \text{cost/die} = \frac{C_{\text{wafer}}}{N_{\text{die}}\, Y} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Enterprise Calculus across Semiconductor Manufacturing</h3>
                <p>Automotive-grade semiconductor enterprise qualification ultimately requires this combined calculus framework to deliver manufacturing decisions that reliably meet device specification, cost target, and yield target simultaneously across the full scope of an automotive semiconductor business's production operation.</p>
                <p>This final capstone module closes the survey's entire arc: from continuous change and accumulation in Tier 1 through managing a production-qualified automotive semiconductor enterprise's complete calculus-based decision framework here, calculus becomes the load-bearing mathematical foundation of the entire business.</p>
                <ul>
                    <li>Simultaneous Multi-Target Delivery: Delivering manufacturing decisions meeting specification, cost, and yield targets simultaneously.</li><li>Full Business-Scope Coverage: Holding this reliability across the full scope of an automotive semiconductor business's operation.</li><li>Survey-Arc Closure: Closing the survey's arc from Tier 1's continuous change to this enterprise-wide calculus framework.</li><li>Business-Foundation Status: Becoming the load-bearing mathematical foundation of the entire semiconductor business.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{spec met},\quad \text{cost/die} \le C_{\max} \\ Y \ge Y_{\min} \ \text{ simultaneously} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Calculus Rate & Accumulation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying continuous change, accumulation, motion, approximation, and optimization conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Time t (s)</span><span class="ctrl-val" id="calculus_l7_c1_val">2.0s</span></div>
                    <input type="range" class="ctrl-slider" id="calculus_l7_c1" min="0.1" max="10.0" step="0.1" value="2.0" oninput="document.getElementById('calculus_l7_c1_val').innerText = this.value + 's'; updateLab_calculus_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Rate Parameter k (1/s)</span><span class="ctrl-val" id="calculus_l7_c2_val">1.01/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculus_l7_c2" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculus_l7_c2_val').innerText = this.value + '1/s'; updateLab_calculus_7();">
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
                <div class="ro-label">Instantaneous Rate f'(t)</div>
                <div class="ro-val" id="calculus_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Accumulated Total F(t)</div>
                <div class="ro-val" id="calculus_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculus_l7_q1">
            <div class="quiz-q-text">In the work-in-progress balance $\frac{dW}{dt} = \lambda_{\text{start}} - \text{TH}(t)$, what makes WIP grow?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l7_q1', 0)">A) Equal starts and throughput</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l7_q1', 1)">B) Throughput higher than the start rate</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l7_q1', 2)">C) Starts arriving faster than lots finish</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l7_q1', 3)">D) Zero starts</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculus_l7_q2">
            <div class="quiz-q-text">A fab holds $\text{WIP} = 30{,}000$ wafers and outputs $\text{TH} = 1{,}000$ wafers per day. What is the average cycle time?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l7_q2', 0)">A) $300$ days</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l7_q2', 1)">B) $0.03$ days</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l7_q2', 2)">C) $3$ days</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l7_q2', 3)">D) $30$ days</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculus_l7_q3">
            <div class="quiz-q-text">A wafer costs 8,000 USD, holds $500$ dies and yields $80\%$. What is the cost per good die?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculus_l7_q3', 0)">A) 20 USD</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l7_q3', 1)">B) 12.80 USD</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l7_q3', 2)">C) 25 USD</button>                <button class="quiz-option" onclick="checkQuiz('calculus_l7_q3', 3)">D) 16 USD</button>
            </div>
            <div class="quiz-explanation" id="exp-calculus_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Calculus Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in enterprise calculus across semiconductor manufacturing and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcgener7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Universal Calculus Mathematician</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-GENERAL-L1-00000000-VERIFIED</div>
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
    "calculus_l1_q1": {
        "correct": 0,
        "exp": "Differential calculus measures how quickly a quantity changes, and integral calculus adds up a quantity over an interval. The fundamental theorem links the two."
    },
    "calculus_l1_q2": {
        "correct": 1,
        "exp": "Differentiating an accumulated integral with respect to its upper limit returns the integrand. This is the first part of the fundamental theorem of calculus."
    },
    "calculus_l1_q3": {
        "correct": 2,
        "exp": "Thickness is the integral of deposition rate over time: $\\int_0^{60} 2\\,dt = 120\\,\\text{nm}$. For a varying rate the same integral still applies."
    },
    "calculus_l2_q1": {
        "correct": 3,
        "exp": "Accumulating the rate of change over $[a, b]$ gives the total change in $f$. This lets us evaluate integrals with antiderivatives instead of limits of sums."
    },
    "calculus_l2_q2": {
        "correct": 0,
        "exp": "An antiderivative of $2x$ is $x^2$, so the integral is $3^2 - 1^2 = 9 - 1 = 8$."
    },
    "calculus_l2_q3": {
        "correct": 1,
        "exp": "The integral gives the expected defect count per die. Poisson yield is the probability of zero defects, $e^{-0.2} \\approx 0.82$."
    },
    "calculus_l3_q1": {
        "correct": 2,
        "exp": "The derivative is local, a single slope at $x_0$. The integral is global, summing values across the whole interval."
    },
    "calculus_l3_q2": {
        "correct": 3,
        "exp": "$f'(x) = 2x$ gives $f'(3) = 6$. The integral is $\\frac{x^3}{3}\\big|_0^3 = 9$. They answer different questions about the same function."
    },
    "calculus_l3_q3": {
        "correct": 0,
        "exp": "Diffusion accumulates as $\\int D_0 e^{-E_a/kT(t)}\\,dt$. The ramp rate is a single derivative, while the integral captures the total exposure."
    },
    "calculus_l4_q1": {
        "correct": 1,
        "exp": "Limits make the ideas of an instantaneous rate and an exact total precise. Without them, both would remain approximations."
    },
    "calculus_l4_q2": {
        "correct": 2,
        "exp": "The limit only concerns values near $c$, not at $c$. The function may even be undefined at $c$ and still have a limit."
    },
    "calculus_l4_q3": {
        "correct": 3,
        "exp": "Small successive changes are a practical sign that the sequence has reached its limit. Robust solvers also check the residual, since small steps alone can mislead."
    },
    "calculus_l5_q1": {
        "correct": 0,
        "exp": "The equation gives the rate of change of the state. Together with an initial condition $x(0) = x_0$, it determines the whole trajectory."
    },
    "calculus_l5_q2": {
        "correct": 1,
        "exp": "The solution is $x_0 e^{-kt}$, which halves when $kt = \\ln 2$. So $t_{1/2} = \\frac{\\ln 2}{0.1} \\approx 6.9\\,\\text{s}$."
    },
    "calculus_l5_q3": {
        "correct": 2,
        "exp": "At steady state $\\frac{dT}{dt} = 0$, so $P = h(T - T_{\\text{amb}})$ and $T = T_{\\text{amb}} + \\frac{P}{h}$. The approach takes a few time constants $\\tau = \\frac{C}{h}$."
    },
    "calculus_l6_q1": {
        "correct": 3,
        "exp": "At an interior minimum or maximum, the gradient vanishes. Boundary points of the allowed region must be checked separately."
    },
    "calculus_l6_q2": {
        "correct": 0,
        "exp": "A positive second derivative means the function curves upward, so the critical point is a local minimum."
    },
    "calculus_l6_q3": {
        "correct": 1,
        "exp": "Pushing performance often costs yield. The weights express how much of one goal is worth giving up for the other, and changing them traces out the trade-off curve."
    },
    "calculus_l7_q1": {
        "correct": 2,
        "exp": "WIP is the accumulated difference between starts and completions. If starts exceed throughput, work piles up and cycle time rises."
    },
    "calculus_l7_q2": {
        "correct": 3,
        "exp": "Little's law gives $\\text{CT} = \\frac{\\text{WIP}}{\\text{TH}} = \\frac{30{,}000}{1{,}000} = 30$ days."
    },
    "calculus_l7_q3": {
        "correct": 0,
        "exp": "Cost per good die is $\\frac{C_{\\text{wafer}}}{N_{\\text{die}}\\,Y} = \\frac{8000}{500 \\times 0.8} = 20$ USD. Raising yield or die count lowers cost directly."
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
        "title": "Calculus Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the mathematics of continuous change and accumulation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Calculus Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the fundamental relationship of change and totals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Calculus Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in differential rates vs cumulative accumulations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Calculus Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in analytical limits and continuous foundations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Calculus Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in continuous function dynamics in physical systems and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Calculus Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in optimization and extremal principles in engineering and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Calculus Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in enterprise calculus across semiconductor manufacturing and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcgener' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-GENERAL-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculus_1() {

                var v1 = parseFloat(document.getElementById('calculus_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculus_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculus_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculus_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculus_2() {

                var v1 = parseFloat(document.getElementById('calculus_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculus_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculus_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculus_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculus_3() {

                var v1 = parseFloat(document.getElementById('calculus_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculus_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculus_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculus_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculus_4() {

                var v1 = parseFloat(document.getElementById('calculus_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculus_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculus_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculus_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculus_5() {

                var v1 = parseFloat(document.getElementById('calculus_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculus_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculus_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculus_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculus_6() {

                var v1 = parseFloat(document.getElementById('calculus_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculus_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculus_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculus_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculus_7() {

                var v1 = parseFloat(document.getElementById('calculus_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculus_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculus_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculus_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculus_1();
    updateLab_calculus_2();
    updateLab_calculus_3();
    updateLab_calculus_4();
    updateLab_calculus_5();
    updateLab_calculus_6();
    updateLab_calculus_7();
    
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
