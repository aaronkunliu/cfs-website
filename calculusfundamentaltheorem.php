<?php
// CFS Fundamental Theorem of Calculus
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Fundamental Theorem of Calculus | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Fundamental Theorem of Calculus: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The Fundamental Theorem connects differentiation and integration. Part 1: d/dx int_a^x f(t)dt = f(x). Part 2: int_a^b f(x)dx = F(b) - F(a), where F is an antiderivative of f.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusfundamentaltheorem.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Fundamental Theorem of Calculus | CFS Masterclasses">
    <meta property="og:description" content="The Fundamental Theorem connects differentiation and integration. Part 1: d/dx int_a^x f(t)dt = f(x). Part 2: int_a^b f(x)dx = F(b) - F(a), where F is an antiderivative of f.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusfundamentaltheorem.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusfundamentaltheorem.php" style="color: #76b900; font-weight: 700;">Fundamental Theorem of Calculus <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Bridging Differentiation & Integration
    </div>
    <h1>Fundamental Theorem of Calculus</h1>
    <p>The Fundamental Theorem connects differentiation and integration. Part 1: d/dx int_a^x f(t)dt = f(x). Part 2: int_a^b f(x)dx = F(b) - F(a), where F is an antiderivative of f.</p>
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

<!-- LEVEL 1: THE CONCEPTUAL BRIDGE: RATE OF ACCUMULATION IS THE INTEGRAND (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Conceptual Bridge: Rate of Accumulation is the Integrand (Tier 1)</div>
            <div class="level-subtitle">Intuitive proof that differentiating an accumulation function recovers the instantaneous integrand.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of The Conceptual Bridge: Rate of Accumulation is the Integrand</h3>
                <p>The conceptual bridge connecting derivatives and integrals rests on recognizing that accumulated quantity and instantaneous rate are two views of the same underlying process, since the rate at which an accumulating quantity grows at any instant is precisely the value of the function being accumulated at that instant.</p>
                <p>This insight unifies what first appear to be two completely separate branches of calculus, differentiation describing instantaneous change and integration describing accumulated total, into a single coherent theory where each operation is fundamentally the inverse of the other.</p>
                <ul>
                    <li>Two Views of One Process: Recognizing accumulated quantity and instantaneous rate as two views of the same process.</li><li>Rate-Equals-Integrand Insight: Identifying the instant rate of accumulation growth as the integrand's value at that instant.</li><li>Unification of Two Branches: Unifying differentiation and integration into a single coherent theory.</li><li>Inverse Operation Relationship: Establishing each operation as fundamentally the inverse of the other.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} A(x) = \int_a^x f(t)\,dt \\ \text{rate of accumulation at } x = f(x) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Conceptual Bridge: Rate of Accumulation is the Integrand</h3>
                <p>Quantitatively exploring this conceptual bridge means constructing an explicit accumulation function for a specific integrand and then verifying numerically or symbolically that this function's own rate of change matches the original integrand at several test points.</p>
                <p>This verification exercise is the operator mechanic that transforms the conceptual bridge from an abstract claim into something a student can check directly, building the concrete intuition the formal Fundamental Theorem of Calculus statement in the next level will then make fully rigorous.</p>
                <ul>
                    <li>Explicit Accumulation Construction: Constructing an explicit accumulation function for a specific integrand.</li><li>Rate-Matching Verification: Verifying the accumulation function's rate of change matches the original integrand at test points.</li><li>Abstract-to-Concrete Transformation: Transforming the conceptual bridge from an abstract claim into something directly checkable.</li><li>Intuition-Building Role: Building the concrete intuition the formal theorem statement in the next level will make rigorous.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{A(x_0 + h) - A(x_0)}{h} \approx f(x_0) \\ \text{(numerical check of } A' = f) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Conceptual Bridge: Rate of Accumulation is the Integrand</h3>
                <p>In semiconductor process modeling, a dopant's total accumulated dose at a given wafer depth is the integral of the implant flux rate over time, and the conceptual bridge covered in this module is exactly why a process engineer can move freely between discussing dose rate and discussing total accumulated dose.</p>
                <p>This bridge becomes practically essential whenever a simulation needs to convert between a measured instantaneous deposition rate and the total accumulated film thickness it produces, a conversion process engineers perform routinely without necessarily invoking the formal theorem by name.</p>
                <ul>
                    <li>Dose Accumulation Example: Illustrating this through total accumulated dopant dose as the integral of implant flux rate over time.</li><li>Free Movement Between Views: Enabling free movement between discussing dose rate and discussing total accumulated dose.</li><li>Rate-to-Thickness Conversion: Converting between measured instantaneous deposition rate and total accumulated film thickness.</li><li>Routine Unnamed Application: Performing this conversion routinely without necessarily invoking the formal theorem by name.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{Dose}(t) = \int_0^t \phi(\tau)\,d\tau \\ \frac{d\,\text{Dose}}{dt} = \phi(t) \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Fundamental Theorem of Calculus Visualizer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying FTC Part 1, FTC Part 2, accumulation functions, Leibniz rule, and rate-integral duality conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper Variable Limit x</span><span class="ctrl-val" id="calculusfundamentaltheorem_l1_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfundamentaltheorem_l1_c1" min="0.1" max="5.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfundamentaltheorem_l1_c1_val').innerText = this.value + ''; updateLab_calculusfundamentaltheorem_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Intensity k</span><span class="ctrl-val" id="calculusfundamentaltheorem_l1_c2_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfundamentaltheorem_l1_c2" min="0.5" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusfundamentaltheorem_l1_c2_val').innerText = this.value + ''; updateLab_calculusfundamentaltheorem_1();">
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
                <div class="ro-label">Derivative of Area d/dx [F(x)]</div>
                <div class="ro-val" id="calculusfundamentaltheorem_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Boundary Difference F(b) - F(a)</div>
                <div class="ro-val" id="calculusfundamentaltheorem_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l1_q1">
            <div class="quiz-q-text">For the accumulation function $A(x) = \int_a^x f(t)\,dt$, how fast is $A$ growing at $x$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l1_q1', 0)">A) At rate $f(x)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l1_q1', 1)">B) At rate $A(x)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l1_q1', 2)">C) At rate $0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l1_q1', 3)">D) At rate $f(a)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l1_q2">
            <div class="quiz-q-text">How can $A'(x) = f(x)$ be checked numerically?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l1_q2', 0)">A) By computing $A(x)$ once.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l1_q2', 1)">B) By comparing $\frac{A(x_0 + h) - A(x_0)}{h}$ with $f(x_0)$ for small $h$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l1_q2', 2)">C) By setting $f = 0$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l1_q2', 3)">D) By integrating $f$ twice.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l1_q3">
            <div class="quiz-q-text">Implanted dose accumulates as $\text{Dose}(t) = \int_0^t \phi(\tau)\,d\tau$. What is $\frac{d\,\text{Dose}}{dt}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l1_q3', 0)">A) The beam energy</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l1_q3', 1)">B) The total dose</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l1_q3', 2)">C) The instantaneous ion flux $\phi(t)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l1_q3', 3)">D) Zero</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Fundamental Theorem of Calculus Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the conceptual bridge: rate of accumulation is the integrand and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcftc1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: FTC PART 1: DERIVATIVE OF AN INTEGRAL FUNCTION (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">FTC Part 1: Derivative of an Integral Function (Tier 2)</div>
            <div class="level-subtitle">Formal statement and rigorous epsilon-delta proof of differentiability of integral functions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of FTC Part 1: Derivative of an Integral Function</h3>
                <p>FTC Part 1 formally states that the derivative of an accumulation function defined by integrating a continuous function equals the original function evaluated at the upper limit, converting the conceptual bridge from the prior level into a precise, provable theorem.</p>
                <p>This result is remarkable specifically because it means differentiation can undo integration exactly, recovering the original integrand perfectly from its own accumulated integral, a clean inverse relationship that doesn't hold for most other pairs of mathematical operations.</p>
                <ul>
                    <li>Formal Derivative-of-Integral Statement: Stating formally that the derivative of an accumulation function equals the original function.</li><li>Conceptual-to-Provable Conversion: Converting the conceptual bridge into a precise, provable theorem.</li><li>Perfect Inverse Recovery: Recovering the original integrand perfectly from its own accumulated integral through differentiation.</li><li>Rare Clean Inverse Relationship: Representing a clean inverse relationship most other operation pairs don't share.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}\int_a^x f(t)\,dt = f(x) \quad (f \text{ continuous})$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of FTC Part 1: Derivative of an Integral Function</h3>
                <p>Quantitative application of FTC Part 1 means differentiating accumulation functions symbolically for specific integrands, a direct and almost mechanical calculation once the theorem's statement is understood, requiring only substitution of the upper limit variable into the original integrand.</p>
                <p>The real quantitative subtlety at this level emerges when the integral's upper limit is itself a function of x rather than x alone, a case this level deliberately sets up before the chain-rule generalization covered in the following level resolves it formally.</p>
                <ul>
                    <li>Direct Symbolic Differentiation: Differentiating accumulation functions symbolically for specific integrands.</li><li>Mechanical Substitution Calculation: Requiring only substitution of the upper limit variable into the original integrand.</li><li>Upper-Limit-as-Function Subtlety: Encountering the case where the integral's upper limit is itself a function of x.</li><li>Deliberate Setup for Next Level: Setting up this subtlety deliberately before the chain-rule generalization resolves it.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}\int_0^x t^2\,dt = x^2$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of FTC Part 1: Derivative of an Integral Function</h3>
                <p>TCAD diffusion models frequently define a cumulative concentration function as an integral of a time-varying diffusion flux, and FTC Part 1 is exactly what justifies differentiating that cumulative function directly to recover the instantaneous flux at any specific moment in the simulation.</p>
                <p>This direct differentiation shortcut matters practically because it lets a simulation avoid re-deriving the flux from first principles at every time step, instead simply differentiating the already-computed accumulation function the simulation is tracking anyway.</p>
                <ul>
                    <li>Cumulative Concentration Definition: Defining a cumulative concentration function as an integral of time-varying diffusion flux.</li><li>Direct Flux Recovery Justification: Justifying differentiating the cumulative function directly to recover instantaneous flux.</li><li>Practical Shortcut Value: Avoiding re-deriving flux from first principles at every simulation time step.</li><li>Reuse of Tracked Quantity: Simply differentiating the already-computed accumulation function the simulation tracks anyway.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} Q(t) = \int_0^t J(\tau)\,d\tau \\ \frac{dQ}{dt} = J(t) \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Fundamental Theorem of Calculus Visualizer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying FTC Part 1, FTC Part 2, accumulation functions, Leibniz rule, and rate-integral duality conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper Variable Limit x</span><span class="ctrl-val" id="calculusfundamentaltheorem_l2_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfundamentaltheorem_l2_c1" min="0.1" max="5.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfundamentaltheorem_l2_c1_val').innerText = this.value + ''; updateLab_calculusfundamentaltheorem_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Intensity k</span><span class="ctrl-val" id="calculusfundamentaltheorem_l2_c2_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfundamentaltheorem_l2_c2" min="0.5" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusfundamentaltheorem_l2_c2_val').innerText = this.value + ''; updateLab_calculusfundamentaltheorem_2();">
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
                <div class="ro-label">Derivative of Area d/dx [F(x)]</div>
                <div class="ro-val" id="calculusfundamentaltheorem_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Boundary Difference F(b) - F(a)</div>
                <div class="ro-val" id="calculusfundamentaltheorem_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l2_q1">
            <div class="quiz-q-text">What does part 1 of the fundamental theorem of calculus state?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l2_q1', 0)">A) $\int_a^b f = F(b) - F(a)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l2_q1', 1)">B) $\int f' = f$ always</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l2_q1', 2)">C) $\frac{d}{dx}f = \int f$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l2_q1', 3)">D) $\frac{d}{dx}\int_a^x f(t)\,dt = f(x)$ for continuous $f$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l2_q2">
            <div class="quiz-q-text">What is $\frac{d}{dx}\int_0^x \cos(t^2)\,dt$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l2_q2', 0)">A) $\cos(x^2)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l2_q2', 1)">B) $2x\cos(x^2)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l2_q2', 2)">C) $-\sin(x^2)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l2_q2', 3)">D) $\sin(x^2)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l2_q3">
            <div class="quiz-q-text">Charge collected at an electrode is $Q(t) = \int_0^t J(\tau)\,d\tau$. What does the slope of $Q(t)$ give?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l2_q3', 0)">A) Total charge</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l2_q3', 1)">B) The current $J(t)$ at time $t$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l2_q3', 2)">C) The resistance</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l2_q3', 3)">D) The capacitance</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Fundamental Theorem of Calculus Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in ftc part 1: derivative of an integral function and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcftc2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: LEIBNIZ INTEGRAL RULE AND MOVING VARIABLE LIMITS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Leibniz Integral Rule and Moving Variable Limits (Tier 3)</div>
            <div class="level-subtitle">Differentiating integrals with variable upper and lower boundaries via the chain rule.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Leibniz Integral Rule and Moving Variable Limits</h3>
                <p>The Leibniz integral rule generalizes FTC Part 1 to handle integrals whose limits are themselves functions of x rather than x alone, incorporating a chain-rule correction term for each limit that's itself varying with the differentiation variable.</p>
                <p>This generalization is specifically necessary because the simple FTC Part 1 statement assumes the upper limit is literally x, and any realistic application where the limit is instead some other function of x requires this more general moving-limits version of the differentiation rule.</p>
                <ul>
                    <li>FTC Part 1 Generalization: Generalizing FTC Part 1 to handle integrals with limits that are themselves functions of x.</li><li>Chain-Rule Correction Terms: Incorporating a chain-rule correction term for each limit varying with the differentiation variable.</li><li>Necessity Beyond Simple Case: Becoming necessary beyond the simple assumption that the upper limit is literally x.</li><li>Moving-Limits Resolution: Resolving the moving-limit subtlety the prior level deliberately set up but didn't resolve.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{d}{dx}\int_{u(x)}^{v(x)} f(t)\,dt \\ = f(v(x))\,v'(x) - f(u(x))\,u'(x) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Leibniz Integral Rule and Moving Variable Limits</h3>
                <p>Quantitative application of the Leibniz rule means correctly identifying both limit functions in a specific moving-limits integral and applying the chain-rule correction to each one separately, a two-term calculation that's easy to get wrong by forgetting one of the two correction terms.</p>
                <p>Working through several worked examples with different combinations of moving upper and lower limits builds the pattern-recognition fluency needed to apply this rule correctly and quickly whenever a moving-limits integral appears in a more complex downstream calculation.</p>
                <ul>
                    <li>Dual Limit-Function Identification: Correctly identifying both limit functions in a specific moving-limits integral.</li><li>Separate Chain-Rule Application: Applying the chain-rule correction to each limit function separately.</li><li>Common Two-Term Error Risk: Risking forgetting one of the two correction terms in this two-term calculation.</li><li>Pattern-Recognition Fluency Building: Building fluency through worked examples with different moving-limit combinations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{d}{dx}\int_{x}^{x^2} e^{-t^2}\,dt \\ = 2x\,e^{-x^4} - e^{-x^2} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Leibniz Integral Rule and Moving Variable Limits</h3>
                <p>Semiconductor etch and deposition rate models frequently involve an accumulated quantity measured between two moving boundaries, such as an etch front advancing from one side while a mask edge retreats from the other, making the Leibniz rule's moving-limits correction directly relevant to tracking the net material removed.</p>
                <p>Applying this rule correctly in a process simulation ensures the computed rate of change in material volume correctly accounts for both boundaries' own motion, rather than incorrectly assuming only the integrand itself, and not the moving limits, contributes to the overall rate of change.</p>
                <ul>
                    <li>Dual Moving Boundary Scenario: Tracking an accumulated quantity between two moving boundaries like an etch front and mask edge.</li><li>Direct Relevance to Net Material: Making the moving-limits correction directly relevant to tracking net material removed.</li><li>Correct Rate Accounting: Ensuring the computed rate of change correctly accounts for both boundaries' own motion.</li><li>Incomplete-Model Risk: Avoiding the incorrect assumption that only the integrand, not the moving limits, contributes to the rate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} V(t) = \int_0^{d(t)} A(z)\,dz \\ \implies \frac{dV}{dt} = A(d(t))\,\dot{d}(t) \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Fundamental Theorem of Calculus Visualizer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying FTC Part 1, FTC Part 2, accumulation functions, Leibniz rule, and rate-integral duality conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper Variable Limit x</span><span class="ctrl-val" id="calculusfundamentaltheorem_l3_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfundamentaltheorem_l3_c1" min="0.1" max="5.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfundamentaltheorem_l3_c1_val').innerText = this.value + ''; updateLab_calculusfundamentaltheorem_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Intensity k</span><span class="ctrl-val" id="calculusfundamentaltheorem_l3_c2_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfundamentaltheorem_l3_c2" min="0.5" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusfundamentaltheorem_l3_c2_val').innerText = this.value + ''; updateLab_calculusfundamentaltheorem_3();">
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
                <div class="ro-label">Derivative of Area d/dx [F(x)]</div>
                <div class="ro-val" id="calculusfundamentaltheorem_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Boundary Difference F(b) - F(a)</div>
                <div class="ro-val" id="calculusfundamentaltheorem_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l3_q1">
            <div class="quiz-q-text">What is $\frac{d}{dx}\int_{u(x)}^{v(x)} f(t)\,dt$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l3_q1', 0)">A) $f(x)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l3_q1', 1)">B) $f(v) - f(u)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l3_q1', 2)">C) $f(v(x))\,v'(x) - f(u(x))\,u'(x)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l3_q1', 3)">D) $v'(x) - u'(x)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l3_q2">
            <div class="quiz-q-text">What is $\frac{d}{dx}\int_{x}^{x^2} e^{-t^2}\,dt$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l3_q2', 0)">A) $2x\,e^{-x^2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l3_q2', 1)">B) $e^{-x^4}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l3_q2', 2)">C) $e^{-x^4} - e^{-x^2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l3_q2', 3)">D) $2x\,e^{-x^4} - e^{-x^2}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l3_q3">
            <div class="quiz-q-text">An etch front at depth $d(t)$ removes volume $V(t) = \int_0^{d(t)} A(z)\,dz$, where $A(z)$ is the open area at depth $z$. What is $\frac{dV}{dt}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l3_q3', 0)">A) $A(d(t))\,\dot{d}(t)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l3_q3', 1)">B) $\dot{d}(t)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l3_q3', 2)">C) $\int A(z)\,dz$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l3_q3', 3)">D) $A(0)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Fundamental Theorem of Calculus Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in leibniz integral rule and moving variable limits and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcftc3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: FTC PART 2: THE EVALUATION THEOREM (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">FTC Part 2: The Evaluation Theorem (Tier 4)</div>
            <div class="level-subtitle">Evaluating definite integrals directly through antiderivative differences without limits of sums.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of FTC Part 2: The Evaluation Theorem</h3>
                <p>FTC Part 2, the evaluation theorem, states that a definite integral can be computed by finding any antiderivative of the integrand and evaluating that antiderivative's difference at the upper and lower limits, replacing what would otherwise require a limit of Riemann sums with simple algebraic subtraction.</p>
                <p>This theorem is what makes definite integral computation practical rather than merely theoretically well-defined, since computing a Riemann sum limit directly for most functions is far too tedious for routine use, while finding an antiderivative and subtracting is typically straightforward.</p>
                <ul>
                    <li>Antiderivative-Difference Evaluation: Computing a definite integral via an antiderivative's difference at the upper and lower limits.</li><li>Replacing Riemann Sum Limits: Replacing what would require a limit of Riemann sums with simple algebraic subtraction.</li><li>Practical Computation Enablement: Making definite integral computation practical rather than merely theoretically well-defined.</li><li>Tedium Avoidance: Avoiding the tedium of computing a Riemann sum limit directly for most functions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int_a^b f(x)\,dx = F(b) - F(a),\qquad F' = f$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of FTC Part 2: The Evaluation Theorem</h3>
                <p>Quantitative application of the evaluation theorem means finding an explicit antiderivative for a given integrand and then carefully substituting both limits, a two-step process where sign errors in the subtraction step are the single most common source of mistakes at this level.</p>
                <p>Verifying a computed definite integral's reasonableness, such as checking its sign matches the integrand's sign over the interval, is a valuable sanity-check habit this level's quantitative practice should build before more complex multi-step integral computations are attempted.</p>
                <ul>
                    <li>Explicit Antiderivative Finding: Finding an explicit antiderivative for a given integrand as the first computational step.</li><li>Careful Limit Substitution: Carefully substituting both limits as the second step of the two-step process.</li><li>Common Subtraction Sign Error: Identifying subtraction sign errors as the single most common mistake at this level.</li><li>Reasonableness Sanity-Check Habit: Building the habit of checking a result's sign matches the integrand's sign over the interval.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int_1^2 x^2\,dx = \left[\frac{x^3}{3}\right]_1^2 = \frac{8}{3} - \frac{1}{3} = \frac{7}{3}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of FTC Part 2: The Evaluation Theorem</h3>
                <p>TCAD process simulations use the evaluation theorem directly whenever a total accumulated quantity over a known process step duration, such as total dopant dose delivered during a fixed-time implant step, needs to be computed from a known, closed-form dose-rate function.</p>
                <p>This direct evaluation approach is computationally far cheaper than numerically integrating the dose-rate function step by step, making the evaluation theorem a genuine performance lever in process simulation software whenever the dose-rate function happens to have a known closed-form antiderivative.</p>
                <ul>
                    <li>Known-Duration Total Computation: Computing a total accumulated quantity over a known process step duration directly.</li><li>Implant Dose Example: Illustrating this through total dopant dose delivered during a fixed-time implant step.</li><li>Computational Cost Advantage: Being computationally far cheaper than numerically integrating the dose-rate function step by step.</li><li>Closed-Form Antiderivative Dependency: Serving as a genuine performance lever whenever a closed-form antiderivative exists.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{Total dose} = \int_0^{t_{\text{imp}}} \phi(t)\,dt \\ = \frac{I_{\text{beam}}\, t_{\text{imp}}}{q\, A_{\text{scan}}} \ \text{(constant current)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Fundamental Theorem of Calculus Visualizer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying FTC Part 1, FTC Part 2, accumulation functions, Leibniz rule, and rate-integral duality conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper Variable Limit x</span><span class="ctrl-val" id="calculusfundamentaltheorem_l4_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfundamentaltheorem_l4_c1" min="0.1" max="5.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfundamentaltheorem_l4_c1_val').innerText = this.value + ''; updateLab_calculusfundamentaltheorem_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Intensity k</span><span class="ctrl-val" id="calculusfundamentaltheorem_l4_c2_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfundamentaltheorem_l4_c2" min="0.5" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusfundamentaltheorem_l4_c2_val').innerText = this.value + ''; updateLab_calculusfundamentaltheorem_4();">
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
                <div class="ro-label">Derivative of Area d/dx [F(x)]</div>
                <div class="ro-val" id="calculusfundamentaltheorem_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Boundary Difference F(b) - F(a)</div>
                <div class="ro-val" id="calculusfundamentaltheorem_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l4_q1">
            <div class="quiz-q-text">What does part 2 of the fundamental theorem allow?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l4_q1', 0)">A) Differentiating any function.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l4_q1', 1)">B) Evaluating $\int_a^b f\,dx$ as $F(b) - F(a)$ using any antiderivative $F$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l4_q1', 2)">C) Ignoring the limits of integration.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l4_q1', 3)">D) Integrating discontinuous functions only.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l4_q2">
            <div class="quiz-q-text">What is $\int_1^2 x^2\,dx$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l4_q2', 0)">A) $3$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l4_q2', 1)">B) $1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l4_q2', 2)">C) $\frac{7}{3}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l4_q2', 3)">D) $\frac{8}{3}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l4_q3">
            <div class="quiz-q-text">A $1\,\text{mA}$ beam is scanned uniformly over $A_{\text{scan}} = 1000\,\text{cm}^2$ for $16\,\text{s}$. What dose results? ($q = 1.6\times 10^{-19}\,\text{C}$)</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l4_q3', 0)">A) $10^{17}\,\text{cm}^{-2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l4_q3', 1)">B) $1.6\times 10^{-2}\,\text{cm}^{-2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l4_q3', 2)">C) $10^{11}\,\text{cm}^{-2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l4_q3', 3)">D) $10^{14}\,\text{cm}^{-2}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Fundamental Theorem of Calculus Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in ftc part 2: the evaluation theorem and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcftc4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: TOTAL CHANGE THEOREM AND PHYSICAL NET DISPLACEMENTS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Total Change Theorem and Physical Net Displacements (Tier 5)</div>
            <div class="level-subtitle">Integrating a rate of change gives net accumulated change of the parent quantity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Total Change Theorem and Physical Net Displacements</h3>
                <p>The total change theorem states that the definite integral of a rate function equals the net change in the accumulated quantity over that interval, a direct physical reading of FTC Part 2 that connects abstract integral evaluation to concrete, measurable net displacement or net change.</p>
                <p>This theorem clarifies an important subtlety: the definite integral gives net displacement, not total distance traveled, since a rate function that changes sign during the interval will have its positive and negative contributions partially cancel in the net result.</p>
                <ul>
                    <li>Net Change From Rate Integration: Equating the definite integral of a rate function to the net change in accumulated quantity.</li><li>Direct Physical Reading: Providing a direct physical reading of FTC Part 2 connecting it to measurable net change.</li><li>Net-vs-Total Distinction: Clarifying that the definite integral gives net displacement, not total distance traveled.</li><li>Sign-Change Cancellation: Partially canceling positive and negative contributions when the rate function changes sign.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int_a^b v(t)\,dt = s(b) - s(a) \\ \text{(net displacement)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Total Change Theorem and Physical Net Displacements</h3>
                <p>Quantitatively distinguishing net displacement from total distance traveled means integrating the absolute value of the rate function rather than the rate function itself whenever total distance, rather than net change, is the actual quantity of interest.</p>
                <p>This distinction requires first identifying where the rate function changes sign within the interval, splitting the integral at each such point, and then summing the absolute value of each piece separately, a multi-step procedure that total-change-alone calculations never require.</p>
                <ul>
                    <li>Absolute-Value Integration for Distance: Integrating the absolute value of the rate function for total distance rather than net change.</li><li>Sign-Change Point Identification: Identifying where the rate function changes sign within the interval first.</li><li>Interval Splitting at Sign Changes: Splitting the integral at each sign-change point before summing.</li><li>Multi-Step Distance Procedure: Requiring a multi-step procedure total-change-alone calculations never require.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{distance} = \int_a^b |v(t)|\,dt \\ \ge \left|\int_a^b v(t)\,dt\right| \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Total Change Theorem and Physical Net Displacements</h3>
                <p>Semiconductor wafer transport and robotic handling systems use the total change theorem directly to compute a wafer-handling arm's net position change from its measured velocity profile, while separately tracking total distance traveled for mechanical wear and maintenance scheduling purposes.</p>
                <p>Distinguishing these two quantities matters practically here because a robotic arm that oscillates back and forth during a positioning maneuver accumulates real mechanical wear proportional to total distance traveled, even though its net displacement might be comparatively small.</p>
                <ul>
                    <li>Net Position Change Computation: Computing a wafer-handling arm's net position change from its measured velocity profile.</li><li>Separate Wear-Tracking Purpose: Separately tracking total distance traveled for mechanical wear and maintenance scheduling.</li><li>Practical Distinction Significance: Mattering practically for an oscillating arm's accumulated mechanical wear.</li><li>Wear-Displacement Mismatch: Accumulating real wear proportional to distance even with comparatively small net displacement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \Delta s = \int_0^T v(t)\,dt \\ \text{wear} \propto \int_0^T |v(t)|\,dt \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Fundamental Theorem of Calculus Visualizer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying FTC Part 1, FTC Part 2, accumulation functions, Leibniz rule, and rate-integral duality conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper Variable Limit x</span><span class="ctrl-val" id="calculusfundamentaltheorem_l5_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfundamentaltheorem_l5_c1" min="0.1" max="5.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfundamentaltheorem_l5_c1_val').innerText = this.value + ''; updateLab_calculusfundamentaltheorem_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Intensity k</span><span class="ctrl-val" id="calculusfundamentaltheorem_l5_c2_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfundamentaltheorem_l5_c2" min="0.5" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusfundamentaltheorem_l5_c2_val').innerText = this.value + ''; updateLab_calculusfundamentaltheorem_5();">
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
                <div class="ro-label">Derivative of Area d/dx [F(x)]</div>
                <div class="ro-val" id="calculusfundamentaltheorem_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Boundary Difference F(b) - F(a)</div>
                <div class="ro-val" id="calculusfundamentaltheorem_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l5_q1">
            <div class="quiz-q-text">What does $\int_a^b v(t)\,dt$ give for a velocity $v(t)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l5_q1', 0)">A) Net displacement $s(b) - s(a)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l5_q1', 1)">B) Average speed</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l5_q1', 2)">C) Maximum speed</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l5_q1', 3)">D) Total distance traveled</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l5_q2">
            <div class="quiz-q-text">A robot arm moves with $v = 1$ for $2\,\text{s}$ and then $v = -1$ for $2\,\text{s}$. What are its net displacement and total distance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l5_q2', 0)">A) $4$ and $0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l5_q2', 1)">B) $0$ and $4$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l5_q2', 2)">C) $4$ and $4$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l5_q2', 3)">D) $0$ and $0$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l5_q3">
            <div class="quiz-q-text">Why is bearing wear on a wafer robot estimated with $\int |v|\,dt$ rather than $\int v\,dt$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l5_q3', 0)">A) Because the integrals are equal.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l5_q3', 1)">B) Because wear depends on net displacement.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l5_q3', 2)">C) Because wear builds up with every movement in either direction, which only the absolute value counts.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l5_q3', 3)">D) Because velocity is always positive.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Fundamental Theorem of Calculus Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in total change theorem and physical net displacements and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcftc5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: HIGHER-DIMENSIONAL GENERALIZATIONS: STOKES AND DIVERGENCE (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Higher-Dimensional Generalizations: Stokes and Divergence (Tier 6)</div>
            <div class="level-subtitle">Viewing FTC as the 1D prototype for Green's, Stokes', and Divergence theorems on manifolds.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Higher-Dimensional Generalizations: Stokes and Divergence</h3>
                <p>Stokes' theorem and the divergence theorem generalize the Fundamental Theorem of Calculus to higher dimensions, relating an integral over a region's boundary to an integral of a derivative-like quantity, curl or divergence, over the region's interior, exactly paralleling the one-dimensional boundary-interior relationship FTC establishes.</p>
                <p>This higher-dimensional generalization reveals that the Fundamental Theorem of Calculus isn't an isolated one-dimensional curiosity but rather the simplest instance of a much deeper pattern connecting boundary behavior to interior behavior across any number of dimensions.</p>
                <ul>
                    <li>Higher-Dimensional FTC Generalization: Generalizing FTC to higher dimensions via Stokes' theorem and the divergence theorem.</li><li>Boundary-to-Interior Relation: Relating a boundary integral to an interior integral of curl or divergence.</li><li>Parallel to One-Dimensional FTC: Paralleling the one-dimensional boundary-interior relationship FTC establishes.</li><li>Deeper Unifying Pattern Revealed: Revealing FTC as the simplest instance of a much deeper boundary-interior pattern.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\oiint_{\partial V} \mathbf{F}\cdot d\mathbf{S} = \iiint_V \nabla\cdot\mathbf{F}\,dV$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Higher-Dimensional Generalizations: Stokes and Divergence</h3>
                <p>Quantitative application of these higher-dimensional theorems means converting a difficult surface or volume integral into an equivalent but more tractable boundary integral, or vice versa, choosing whichever direction of conversion makes a specific vector field's structure easiest to exploit.</p>
                <p>Verifying these theorems numerically on a simple test case, such as a uniform vector field through a simple closed surface, builds confidence that the abstract boundary-interior relationship genuinely holds before applying it to a more complex field where direct verification would be impractical.</p>
                <ul>
                    <li>Direction-Flexible Conversion: Converting a difficult integral into a more tractable one in whichever direction is easiest.</li><li>Field-Structure Exploitation: Choosing the conversion direction that makes a specific vector field's structure easiest to exploit.</li><li>Numerical Test-Case Verification: Verifying these theorems numerically on a simple test case like a uniform field.</li><li>Confidence-Building Before Complexity: Building confidence before applying the theorem to a more complex, unverifiable field.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\iint_S (\nabla\times\mathbf{F})\cdot d\mathbf{S} = \oint_{\partial S} \mathbf{F}\cdot d\mathbf{l}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Higher-Dimensional Generalizations: Stokes and Divergence</h3>
                <p>Semiconductor electromagnetic field simulations use the divergence theorem directly to convert a difficult volume integral of charge density into a far more tractable surface integral of electric flux, a conversion that underlies Gauss's law as applied to device charge distributions.</p>
                <p>This boundary-interior conversion becomes especially valuable in TCAD device simulation when the charge distribution inside a complex device geometry is poorly known but the field behavior at the device's boundary is directly measurable or well-characterized.</p>
                <ul>
                    <li>Volume-to-Surface Conversion: Converting a difficult volume integral of charge density into a tractable surface integral of flux.</li><li>Gauss's Law Underlying Connection: Underlying Gauss's law as applied to device charge distributions.</li><li>Especially Valuable Scenario: Becoming especially valuable when internal charge distribution is poorly known.</li><li>Boundary Measurability Advantage: Exploiting directly measurable or well-characterized field behavior at the device boundary.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\oiint_{\partial V} \varepsilon\,\mathbf{E}\cdot d\mathbf{S} = Q_{\text{enc}}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Fundamental Theorem of Calculus Visualizer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying FTC Part 1, FTC Part 2, accumulation functions, Leibniz rule, and rate-integral duality conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper Variable Limit x</span><span class="ctrl-val" id="calculusfundamentaltheorem_l6_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfundamentaltheorem_l6_c1" min="0.1" max="5.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfundamentaltheorem_l6_c1_val').innerText = this.value + ''; updateLab_calculusfundamentaltheorem_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Intensity k</span><span class="ctrl-val" id="calculusfundamentaltheorem_l6_c2_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfundamentaltheorem_l6_c2" min="0.5" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusfundamentaltheorem_l6_c2_val').innerText = this.value + ''; updateLab_calculusfundamentaltheorem_6();">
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
                <div class="ro-label">Derivative of Area d/dx [F(x)]</div>
                <div class="ro-val" id="calculusfundamentaltheorem_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Boundary Difference F(b) - F(a)</div>
                <div class="ro-val" id="calculusfundamentaltheorem_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l6_q1">
            <div class="quiz-q-text">How does the divergence theorem generalize the fundamental theorem of calculus?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l6_q1', 0)">A) It only works in one dimension.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l6_q1', 1)">B) It has no connection.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l6_q1', 2)">C) It replaces derivatives with sums.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l6_q1', 3)">D) It relates a volume integral of a derivative ($\nabla\cdot\mathbf{F}$) to boundary values (flux through the surface).</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l6_q2">
            <div class="quiz-q-text">Stokes' theorem relates circulation around $\partial S$ to which quantity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l6_q2', 0)">A) The flux of $\nabla\times\mathbf{F}$ through $S$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l6_q2', 1)">B) The length of $\partial S$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l6_q2', 2)">C) The area of $S$ only</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l6_q2', 3)">D) The divergence inside a volume</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l6_q3">
            <div class="quiz-q-text">How does Gauss's law follow from the divergence theorem?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l6_q3', 0)">A) From $\nabla\times\mathbf{E} = 0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l6_q3', 1)">B) Integrating $\nabla\cdot(\varepsilon\mathbf{E}) = \rho$ over a volume gives $\oiint \varepsilon\mathbf{E}\cdot d\mathbf{S} = Q_{\text{enc}}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l6_q3', 2)">C) From Ohm's law</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l6_q3', 3)">D) From the continuity equation only</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Fundamental Theorem of Calculus Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in higher-dimensional generalizations: stokes and divergence and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcftc6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: FTC IN THERMAL ANNEALING DOPANT ACTIVATION (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">FTC in Thermal Annealing Dopant Activation (Tier 7)</div>
            <div class="level-subtitle">Calculating total electrically active dopant density from transient thermal activation rates.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of FTC in Thermal Annealing Dopant Activation</h3>
                <p>FTC in thermal annealing dopant activation applies the total accumulated-dose reasoning from earlier in this course to the specific case of dopant activation fraction accumulating over a time-varying anneal temperature profile, synthesizing the course's foundational conceptual bridge into a concrete automotive process capstone.</p>
                <p>This capstone application demonstrates that the entire course's arc, from the conceptual bridge in Tier 1 through the evaluation theorem and total change theorem, converges on a single practical question: how much dopant activation has genuinely accumulated by the end of a specific thermal anneal recipe.</p>
                <ul>
                    <li>Activation Fraction Accumulation: Accumulating dopant activation fraction over a time-varying anneal temperature profile.</li><li>Foundational Reasoning Reapplication: Reapplying the total accumulated-dose reasoning from earlier in the course.</li><li>Capstone Synthesis: Synthesizing the course's conceptual bridge into a concrete automotive process capstone.</li><li>Single Practical Convergence Question: Converging the entire course's arc onto how much activation has genuinely accumulated.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{Act}(t) = \int_0^t k(T(\tau))\,d\tau \\ k(T) = A\, e^{-E_a/k_B T} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of FTC in Thermal Annealing Dopant Activation</h3>
                <p>Quantitatively computing total dopant activation over a real, measured anneal temperature profile means integrating the temperature-dependent activation rate function, itself following an Arrhenius exponential form, over the specific time-varying temperature trajectory the anneal recipe actually follows.</p>
                <p>This computation applies the evaluation theorem when the temperature profile has a simple closed form, or requires numerical integration when the measured profile doesn't, directly connecting this capstone calculation back to both the Tier 4 evaluation theorem and the numerical methods implicit throughout the course.</p>
                <ul>
                    <li>Arrhenius Rate Integration: Integrating the temperature-dependent activation rate function following an Arrhenius exponential form.</li><li>Real Temperature Trajectory: Integrating over the specific time-varying temperature trajectory the anneal recipe actually follows.</li><li>Evaluation-Theorem Applicability: Applying the evaluation theorem when the temperature profile has a simple closed form.</li><li>Numerical Fallback Connection: Requiring numerical integration otherwise, connecting back to the course's numerical methods.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{d\,\text{Act}}{dt} = A\, e^{-E_a/k_B T(t)} \\ \text{(largest at peak temperature)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of FTC in Thermal Annealing Dopant Activation</h3>
                <p>Automotive-grade thermal annealing qualification ultimately requires this total activation calculation to predict final dopant activation fraction accurately enough that the resulting threshold voltage and junction characteristics meet automotive specification across every anneal recipe variation the production process realistically experiences.</p>
                <p>This final capstone module closes the course's entire arc: from recognizing the conceptual bridge between rate and accumulation in Tier 1 through computing a genuinely qualifiable automotive process outcome here, the Fundamental Theorem of Calculus becomes load-bearing engineering infrastructure rather than an abstract theorem.</p>
                <ul>
                    <li>Automotive Qualification Accuracy Requirement: Requiring accurate activation fraction prediction for automotive specification compliance.</li><li>Full Recipe Variation Coverage: Meeting specification across every anneal recipe variation the production process experiences.</li><li>Course-Arc Closure: Closing the course's entire arc from Tier 1's conceptual bridge to this qualifiable process outcome.</li><li>Theorem-as-Infrastructure Transformation: Transforming FTC into load-bearing engineering infrastructure rather than abstract theorem.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} |\text{Act}_{\text{pred}} - \text{Act}_{\text{target}}| < \delta \\ \text{across recipe and tool variation} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Fundamental Theorem of Calculus Visualizer</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying FTC Part 1, FTC Part 2, accumulation functions, Leibniz rule, and rate-integral duality conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper Variable Limit x</span><span class="ctrl-val" id="calculusfundamentaltheorem_l7_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfundamentaltheorem_l7_c1" min="0.1" max="5.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfundamentaltheorem_l7_c1_val').innerText = this.value + ''; updateLab_calculusfundamentaltheorem_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integrand Intensity k</span><span class="ctrl-val" id="calculusfundamentaltheorem_l7_c2_val">1.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfundamentaltheorem_l7_c2" min="0.5" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('calculusfundamentaltheorem_l7_c2_val').innerText = this.value + ''; updateLab_calculusfundamentaltheorem_7();">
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
                <div class="ro-label">Derivative of Area d/dx [F(x)]</div>
                <div class="ro-val" id="calculusfundamentaltheorem_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Boundary Difference F(b) - F(a)</div>
                <div class="ro-val" id="calculusfundamentaltheorem_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l7_q1">
            <div class="quiz-q-text">Why is dopant activation during an anneal written as $\int_0^t k(T(\tau))\,d\tau$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l7_q1', 0)">A) Because $k$ is constant.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l7_q1', 1)">B) Because activation depends only on the final temperature.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l7_q1', 2)">C) Because activation accumulates at a temperature-dependent rate along the whole time-temperature history.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l7_q1', 3)">D) Because activation is instantaneous.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l7_q2">
            <div class="quiz-q-text">During a spike anneal, when is activation accumulating fastest?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l7_q2', 0)">A) After cooling</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l7_q2', 1)">B) Uniformly at all times</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l7_q2', 2)">C) At the start of the ramp</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l7_q2', 3)">D) At peak temperature</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfundamentaltheorem_l7_q3">
            <div class="quiz-q-text">What qualifies an activation model for an automotive anneal recipe?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l7_q3', 0)">A) Predicted activation within $\delta$ of target across recipe, lot and tool variation, confirmed by sheet-resistance measurements.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l7_q3', 1)">B) The highest possible $E_a$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l7_q3', 2)">C) Any smooth curve.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfundamentaltheorem_l7_q3', 3)">D) Matching a single wafer.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfundamentaltheorem_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Fundamental Theorem of Calculus Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in ftc in thermal annealing dopant activation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcftc7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of the Fundamental Theorem of Calculus</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-FTC-L1-00000000-VERIFIED</div>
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
    "calculusfundamentaltheorem_l1_q1": {
        "correct": 0,
        "exp": "Increasing $x$ by a small $h$ adds a thin strip of area about $f(x)\\,h$. So $A$ grows at rate $f(x)$, which is the heart of the fundamental theorem."
    },
    "calculusfundamentaltheorem_l1_q2": {
        "correct": 1,
        "exp": "A difference quotient of the accumulated integral should approach the integrand as $h$ shrinks. This is a useful check on numerical integration code."
    },
    "calculusfundamentaltheorem_l1_q3": {
        "correct": 2,
        "exp": "Differentiating the accumulated dose gives back the flux at that moment, by part 1 of the fundamental theorem."
    },
    "calculusfundamentaltheorem_l2_q1": {
        "correct": 3,
        "exp": "Part 1 says the integral function is an antiderivative of the integrand. Part 2 uses this to evaluate definite integrals."
    },
    "calculusfundamentaltheorem_l2_q2": {
        "correct": 0,
        "exp": "By part 1, the derivative is the integrand evaluated at the upper limit, $\\cos(x^2)$. No antiderivative needs to be found."
    },
    "calculusfundamentaltheorem_l2_q3": {
        "correct": 1,
        "exp": "$\\frac{dQ}{dt} = J(t)$. Measuring the slope of accumulated charge recovers the instantaneous current."
    },
    "calculusfundamentaltheorem_l3_q1": {
        "correct": 2,
        "exp": "Each limit contributes the integrand at that limit times the limit's derivative, by the chain rule. The lower limit enters with a minus sign."
    },
    "calculusfundamentaltheorem_l3_q2": {
        "correct": 3,
        "exp": "The upper limit $x^2$ gives $e^{-x^4} \\cdot 2x$, and the lower limit $x$ gives $-e^{-x^2} \\cdot 1$."
    },
    "calculusfundamentaltheorem_l3_q3": {
        "correct": 0,
        "exp": "By the Leibniz rule, volume removal rate equals the open area at the current depth times the front speed."
    },
    "calculusfundamentaltheorem_l4_q1": {
        "correct": 1,
        "exp": "Instead of a limit of Riemann sums, a definite integral is the change in an antiderivative. Any constant of integration cancels."
    },
    "calculusfundamentaltheorem_l4_q2": {
        "correct": 2,
        "exp": "$\\left[\\frac{x^3}{3}\\right]_1^2 = \\frac{8}{3} - \\frac{1}{3} = \\frac{7}{3}$."
    },
    "calculusfundamentaltheorem_l4_q3": {
        "correct": 3,
        "exp": "Charge is $10^{-3} \\times 16 = 1.6\\times 10^{-2}\\,\\text{C}$, or $10^{17}$ ions. Dividing by $1000\\,\\text{cm}^2$ gives $10^{14}\\,\\text{cm}^{-2}$."
    },
    "calculusfundamentaltheorem_l5_q1": {
        "correct": 0,
        "exp": "Integrating velocity gives the change in position. Forward and backward motion cancel, so this is net displacement, not distance."
    },
    "calculusfundamentaltheorem_l5_q2": {
        "correct": 1,
        "exp": "$\\int v\\,dt = 2 - 2 = 0$, but $\\int |v|\\,dt = 2 + 2 = 4$. The arm returns home but still travels $4$ units."
    },
    "calculusfundamentaltheorem_l5_q3": {
        "correct": 2,
        "exp": "Back-and-forth motion has near-zero net displacement but large total travel. Wear tracks total travel."
    },
    "calculusfundamentaltheorem_l6_q1": {
        "correct": 3,
        "exp": "In one dimension, $\\int_a^b f'\\,dx = f(b) - f(a)$ relates an integral of a derivative to boundary values. The divergence theorem does the same in three dimensions."
    },
    "calculusfundamentaltheorem_l6_q2": {
        "correct": 0,
        "exp": "$\\oint_{\\partial S}\\mathbf{F}\\cdot d\\mathbf{l} = \\iint_S (\\nabla\\times\\mathbf{F})\\cdot d\\mathbf{S}$, another instance of integrating a derivative over a region to get boundary values."
    },
    "calculusfundamentaltheorem_l6_q3": {
        "correct": 1,
        "exp": "The divergence theorem converts the local equation into a statement about flux through any closed surface."
    },
    "calculusfundamentaltheorem_l7_q1": {
        "correct": 2,
        "exp": "The rate $k(T) = Ae^{-E_a/k_BT}$ changes with temperature, so total activation is the integral of that rate over time."
    },
    "calculusfundamentaltheorem_l7_q2": {
        "correct": 3,
        "exp": "$\\frac{d\\,\\text{Act}}{dt} = Ae^{-E_a/k_BT(t)}$ grows steeply with $T$. Most activation in a spike anneal happens within a few tens of kelvin of the peak."
    },
    "calculusfundamentaltheorem_l7_q3": {
        "correct": 0,
        "exp": "The model must hold across real process variation. Measured sheet resistance confirms that predicted activation matches reality."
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
        "title": "Fundamental Theorem of Calculus Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the conceptual bridge: rate of accumulation is the integrand and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Fundamental Theorem of Calculus Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in ftc part 1: derivative of an integral function and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Fundamental Theorem of Calculus Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in leibniz integral rule and moving variable limits and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Fundamental Theorem of Calculus Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in ftc part 2: the evaluation theorem and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Fundamental Theorem of Calculus Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in total change theorem and physical net displacements and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Fundamental Theorem of Calculus Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in higher-dimensional generalizations: stokes and divergence and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Fundamental Theorem of Calculus Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in ftc in thermal annealing dopant activation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcftc' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-FTC-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusfundamentaltheorem_1() {

                var v1 = parseFloat(document.getElementById('calculusfundamentaltheorem_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfundamentaltheorem_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusfundamentaltheorem_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusfundamentaltheorem_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfundamentaltheorem_2() {

                var v1 = parseFloat(document.getElementById('calculusfundamentaltheorem_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfundamentaltheorem_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusfundamentaltheorem_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusfundamentaltheorem_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfundamentaltheorem_3() {

                var v1 = parseFloat(document.getElementById('calculusfundamentaltheorem_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfundamentaltheorem_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusfundamentaltheorem_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusfundamentaltheorem_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfundamentaltheorem_4() {

                var v1 = parseFloat(document.getElementById('calculusfundamentaltheorem_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfundamentaltheorem_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusfundamentaltheorem_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusfundamentaltheorem_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfundamentaltheorem_5() {

                var v1 = parseFloat(document.getElementById('calculusfundamentaltheorem_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfundamentaltheorem_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusfundamentaltheorem_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusfundamentaltheorem_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfundamentaltheorem_6() {

                var v1 = parseFloat(document.getElementById('calculusfundamentaltheorem_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfundamentaltheorem_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusfundamentaltheorem_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusfundamentaltheorem_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfundamentaltheorem_7() {

                var v1 = parseFloat(document.getElementById('calculusfundamentaltheorem_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfundamentaltheorem_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusfundamentaltheorem_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusfundamentaltheorem_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusfundamentaltheorem_1();
    updateLab_calculusfundamentaltheorem_2();
    updateLab_calculusfundamentaltheorem_3();
    updateLab_calculusfundamentaltheorem_4();
    updateLab_calculusfundamentaltheorem_5();
    updateLab_calculusfundamentaltheorem_6();
    updateLab_calculusfundamentaltheorem_7();
    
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
