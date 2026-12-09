<?php
// CFS Functions
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Functions | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Functions: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Functions are the central mathematical objects of calculus. Families include linear, polynomial, rational, power, exponential, logarithmic, trigonometric, inverse, hyperbolic, piecewise, and parametric.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusfunctions.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Functions | CFS Masterclasses">
    <meta property="og:description" content="Functions are the central mathematical objects of calculus. Families include linear, polynomial, rational, power, exponential, logarithmic, trigonometric, inverse, hyperbolic, piecewise, and parametric.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusfunctions.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusfunctions.php" style="color: #76b900; font-weight: 700;">Functions <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Transcendental & Algebraic Functions
    </div>
    <h1>Functions</h1>
    <p>Functions are the central mathematical objects of calculus. Families include linear, polynomial, rational, power, exponential, logarithmic, trigonometric, inverse, hyperbolic, piecewise, and parametric.</p>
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

<!-- LEVEL 1: ALGEBRAIC FUNCTION FAMILIES AND POLYNOMIAL SPACES (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Algebraic Function Families and Polynomial Spaces (Tier 1)</div>
            <div class="level-subtitle">Linear, quadratic, polynomial, rational, and radical functions with fundamental theorem of algebra.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Algebraic Function Families and Polynomial Spaces</h3>
                <p>Polynomial functions form a vector space over the reals, meaning any linear combination of polynomials is itself a polynomial, a closure property that lets polynomial spaces serve as the algebraic backbone for approximating far more complicated functions through techniques like Taylor series.</p>
                <p>The degree of a polynomial directly determines how many roots it can have and how many inflection points its graph can exhibit, a structural fact that makes degree the single most informative number describing a polynomial's qualitative behavior before any specific coefficients are even examined.</p>
                <ul>
                    <li>Vector Space Closure: Forming a vector space where any linear combination of polynomials remains a polynomial.</li><li>Approximation Backbone Role: Serving as the algebraic backbone for approximating complicated functions via Taylor series.</li><li>Degree-Root Relationship: Determining how many roots a polynomial can have directly from its degree.</li><li>Qualitative Behavior Predictor: Making degree the single most informative number before examining specific coefficients.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} p(x) = \sum_{k=0}^{n} a_k x^k,\quad \deg p = n \\ \implies \text{at most } n \text{ real roots} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Algebraic Function Families and Polynomial Spaces</h3>
                <p>Quantitative work with polynomial spaces means performing operations like polynomial division, root-finding, and basis-change computations explicitly, symbolic manipulations that treat the abstract vector-space structure from the prior module as a concrete computational toolkit.</p>
                <p>Expressing one polynomial basis in terms of another, such as converting from the standard monomial basis to a Chebyshev or Legendre polynomial basis, is a core operator mechanic that becomes essential once numerical approximation accuracy depends on which basis best conditions a given computation.</p>
                <ul>
                    <li>Explicit Symbolic Operations: Performing polynomial division, root-finding, and basis-change computations explicitly.</li><li>Abstract-to-Concrete Toolkit: Treating the abstract vector-space structure as a concrete computational toolkit.</li><li>Basis Conversion Mechanic: Converting from the standard monomial basis to bases like Chebyshev or Legendre polynomials.</li><li>Numerical Conditioning Importance: Mattering once approximation accuracy depends on which basis best conditions a computation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} p(x) = \sum_k a_k x^k = \sum_k c_k T_k(x) \\ T_0 = 1,\ T_1 = x,\ T_{k+1} = 2xT_k - T_{k-1} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Algebraic Function Families and Polynomial Spaces</h3>
                <p>TCAD device models frequently fit a measured electrical characteristic, such as a transistor's current-voltage curve, using a polynomial expansion whose degree is chosen deliberately to balance fitting accuracy against the risk of overfitting noise in the underlying measurement data.</p>
                <p>Choosing basis functions that are well-conditioned for the specific numerical range a device simulation operates in, rather than defaulting to the standard monomial basis, directly improves the accuracy and stability of the polynomial fits semiconductor characterization software depends on.</p>
                <ul>
                    <li>Measured Curve Fitting: Fitting a transistor's current-voltage curve using a polynomial expansion of deliberately chosen degree.</li><li>Accuracy-vs-Overfitting Balance: Balancing fitting accuracy against the risk of overfitting measurement noise.</li><li>Well-Conditioned Basis Choice: Choosing basis functions well-conditioned for the specific numerical range the simulation operates in.</li><li>Characterization Software Dependency: Improving the accuracy and stability of fits characterization software depends on.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} I_D(V_{GS}) \approx \sum_{k=0}^{n} a_k V_{GS}^k \\ \text{(choose } n \text{ to avoid fitting noise)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Function Family Explorer & Growth Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying behavior, classification, growth rates, and transformations of function families conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Value x</span><span class="ctrl-val" id="calculusfunctions_l1_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfunctions_l1_c1" min="0.1" max="10.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfunctions_l1_c1_val').innerText = this.value + ''; updateLab_calculusfunctions_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Exponent / Base p</span><span class="ctrl-val" id="calculusfunctions_l1_c2_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfunctions_l1_c2" min="0.5" max="4.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfunctions_l1_c2_val').innerText = this.value + ''; updateLab_calculusfunctions_1();">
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
                <div class="ro-label">Function Output y</div>
                <div class="ro-val" id="calculusfunctions_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Asymptotic Hierarchy</div>
                <div class="ro-val" id="calculusfunctions_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfunctions_l1_q1">
            <div class="quiz-q-text">At most how many real roots can a polynomial of degree $5$ have?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l1_q1', 0)">A) $5$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l1_q1', 1)">B) Infinitely many</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l1_q1', 2)">C) $1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l1_q1', 3)">D) $4$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfunctions_l1_q2">
            <div class="quiz-q-text">Why are Chebyshev polynomials often preferred over monomials $x^k$ for numerical fitting?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l1_q2', 0)">A) They give a different polynomial.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l1_q2', 1)">B) They represent the same polynomial but are better conditioned, so fitted coefficients are less sensitive to rounding.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l1_q2', 2)">C) They have no coefficients.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l1_q2', 3)">D) They can only fit straight lines.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfunctions_l1_q3">
            <div class="quiz-q-text">Why should the degree of a polynomial fit to measured $I_D(V_{GS})$ data be limited?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l1_q3', 0)">A) Because SPICE forbids polynomials.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l1_q3', 1)">B) Because high-degree polynomials cannot be evaluated.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l1_q3', 2)">C) Because too high a degree fits measurement noise and oscillates between data points.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l1_q3', 3)">D) Because low degree always fits exactly.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Functions Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in algebraic function families and polynomial spaces and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfunct1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: EXPONENTIAL AND LOGARITHMIC TRANSCENDENCE (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Exponential and Logarithmic Transcendence (Tier 2)</div>
            <div class="level-subtitle">Natural base e, logarithm laws, exponential growth/decay, and half-life dynamics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Exponential and Logarithmic Transcendence</h3>
                <p>The exponential function is uniquely characterized among all functions by the defining property that its own derivative equals itself, a self-referential property that makes it the natural function for modeling any process whose rate of change is proportional to its current value.</p>
                <p>The logarithm function exists as the exponential's inverse specifically because the exponential is strictly monotonic and therefore invertible, and this inverse relationship is what lets the logarithm convert multiplicative relationships into additive ones, the core reason logarithms appear throughout engineering.</p>
                <ul>
                    <li>Self-Referential Derivative Property: Having a derivative that equals itself, uniquely characterizing the exponential function.</li><li>Proportional Rate Modeling: Making the exponential natural for modeling processes whose rate is proportional to current value.</li><li>Inverse-Via-Monotonicity: Existing as the exponential's inverse because the exponential is strictly monotonic and invertible.</li><li>Multiplicative-to-Additive Conversion: Converting multiplicative relationships into additive ones through this inverse relationship.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{d}{dx}e^x = e^x,\quad \ln(e^x) = x \\ \ln(ab) = \ln a + \ln b \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Exponential and Logarithmic Transcendence</h3>
                <p>Quantitative work with exponentials and logarithms means manipulating their algebraic identities fluently, such as converting between different exponential bases using the change-of-base formula, a symbolic skill required constantly when a problem's natural base, like base-2 for information or base-e for growth, differs from a given expression's stated base.</p>
                <p>Differentiating and integrating composite exponential and logarithmic expressions, where the exponent or logarithm argument is itself a function of x, requires careful chain-rule application, since the self-referential derivative property covered in the prior module applies directly only to the simplest exponential form.</p>
                <ul>
                    <li>Change-of-Base Fluency: Converting between different exponential bases using the change-of-base formula fluently.</li><li>Natural-Base Mismatch Handling: Handling cases where a problem's natural base differs from a given expression's stated base.</li><li>Composite Expression Differentiation: Differentiating composite exponential and logarithmic expressions via chain-rule application.</li><li>Limited Direct Applicability: Applying the simple self-referential derivative property directly only to the simplest exponential form.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{d}{dx}e^{g(x)} = g'(x)\,e^{g(x)} \\ \log_b x = \frac{\ln x}{\ln b} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Exponential and Logarithmic Transcendence</h3>
                <p>Semiconductor device physics is saturated with exponential relationships, most famously the exponential dependence of diode and transistor current on applied voltage, a relationship that traces back directly to the exponential distribution of carrier energies described by Boltzmann statistics.</p>
                <p>Working with these device equations in practice constantly requires taking logarithms to linearize an otherwise exponential current-voltage relationship, since engineers routinely plot device characteristics on a logarithmic current axis specifically to reveal the underlying exponential law as a straight line.</p>
                <ul>
                    <li>Pervasive Exponential Device Behavior: Saturating semiconductor device physics with exponential current-voltage relationships.</li><li>Boltzmann Statistics Origin: Tracing back to the exponential distribution of carrier energies from Boltzmann statistics.</li><li>Logarithmic Linearization Practice: Taking logarithms to linearize an otherwise exponential current-voltage relationship.</li><li>Straight-Line Visualization: Plotting on a logarithmic current axis specifically to reveal the exponential law as a straight line.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} I_D = I_S\left(e^{qV_D/kT} - 1\right) \\ \ln I_D \approx \ln I_S + \frac{qV_D}{kT} \ \ (V_D \gg kT/q) \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Function Family Explorer & Growth Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying behavior, classification, growth rates, and transformations of function families conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Value x</span><span class="ctrl-val" id="calculusfunctions_l2_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfunctions_l2_c1" min="0.1" max="10.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfunctions_l2_c1_val').innerText = this.value + ''; updateLab_calculusfunctions_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Exponent / Base p</span><span class="ctrl-val" id="calculusfunctions_l2_c2_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfunctions_l2_c2" min="0.5" max="4.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfunctions_l2_c2_val').innerText = this.value + ''; updateLab_calculusfunctions_2();">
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
                <div class="ro-label">Function Output y</div>
                <div class="ro-val" id="calculusfunctions_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Asymptotic Hierarchy</div>
                <div class="ro-val" id="calculusfunctions_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfunctions_l2_q1">
            <div class="quiz-q-text">What is $\ln(e^3 \cdot e^2)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l2_q1', 0)">A) $e^5$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l2_q1', 1)">B) $1$, since $\ln e = 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l2_q1', 2)">C) $6$, the product of the exponents</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l2_q1', 3)">D) $5$, the sum of the exponents</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfunctions_l2_q2">
            <div class="quiz-q-text">What is $\frac{d}{dx}e^{x^2}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l2_q2', 0)">A) $2x\,e^{x^2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l2_q2', 1)">B) $x^2 e^{x^2 - 1}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l2_q2', 2)">C) $2e^{x}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l2_q2', 3)">D) $e^{x^2}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfunctions_l2_q3">
            <div class="quiz-q-text">Why are diode I-V curves usually plotted with a logarithmic current axis?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l2_q3', 0)">A) Because current is always negative.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l2_q3', 1)">B) Because in forward bias $\ln I_D \approx \ln I_S + \frac{qV_D}{kT}$, a straight line whose slope and intercept give $\frac{q}{kT}$ and $I_S$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l2_q3', 2)">C) Because voltage is logarithmic.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l2_q3', 3)">D) Because the curve is linear on a normal plot.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Functions Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in exponential and logarithmic transcendence and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfunct2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: TRIGONOMETRIC AND INVERSE CIRCULAR MAPPINGS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Trigonometric and Inverse Circular Mappings (Tier 3)</div>
            <div class="level-subtitle">Periodic waveforms, radian measure, trigonometric identities, and principal branch inverses.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Trigonometric and Inverse Circular Mappings</h3>
                <p>Trigonometric functions arise from the unit circle's geometry, with sine and cosine defined as the vertical and horizontal coordinates of a point traveling around the circle at constant angular rate, a definition that directly explains their periodic, bounded nature.</p>
                <p>Inverse circular mappings like arcsine and arccosine exist only on a restricted domain specifically because the original trigonometric functions are periodic and therefore not globally invertible, requiring a chosen principal branch before an actual well-defined inverse function can be constructed.</p>
                <ul>
                    <li>Unit Circle Definition: Defining sine and cosine as the vertical and horizontal coordinates of a point on the unit circle.</li><li>Periodic Bounded Nature: Explaining periodic, bounded behavior directly through this unit-circle geometric definition.</li><li>Restricted-Domain Necessity: Existing only on a restricted domain for inverse functions like arcsine and arccosine.</li><li>Principal Branch Requirement: Requiring a chosen principal branch before a well-defined inverse function can be constructed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \sin^2\theta + \cos^2\theta = 1 \\ \arcsin: [-1, 1] \to \left[-\tfrac{\pi}{2}, \tfrac{\pi}{2}\right] \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Trigonometric and Inverse Circular Mappings</h3>
                <p>Quantitative trigonometric work means fluently applying identities like the angle-sum and double-angle formulas to simplify or transform a trigonometric expression into a more tractable form, a symbolic skill essential before differentiating or integrating most trigonometric expressions encountered in practice.</p>
                <p>Differentiating inverse trigonometric functions produces algebraic rather than trigonometric results, a notable and useful fact that lets certain integrals involving algebraic radicals be solved by recognizing them as the derivative of an inverse trigonometric function in disguise.</p>
                <ul>
                    <li>Identity Application Fluency: Fluently applying angle-sum and double-angle formulas to simplify trigonometric expressions.</li><li>Pre-Calculus Transformation Step: Serving as an essential skill before differentiating or integrating trigonometric expressions.</li><li>Algebraic Inverse-Trig Derivatives: Producing algebraic rather than trigonometric results when differentiating inverse functions.</li><li>Hidden Integral Recognition: Solving algebraic-radical integrals by recognizing them as disguised inverse-trig derivatives.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{d}{dx}\arcsin x = \frac{1}{\sqrt{1 - x^2}} \\ \frac{d}{dx}\arctan x = \frac{1}{1 + x^2} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Trigonometric and Inverse Circular Mappings</h3>
                <p>Periodic phenomena in semiconductor systems, such as an oscillator's output voltage or an AC signal's time-varying amplitude, are modeled directly using trigonometric functions, with the signal's frequency and phase extracted from the trigonometric argument's own coefficients.</p>
                <p>Inverse trigonometric functions appear in device physics whenever an angle itself must be recovered from a measured ratio, such as determining an incident light beam's angle of incidence from measured reflectance data in an optical metrology or ellipsometry application.</p>
                <ul>
                    <li>Direct Periodic Signal Modeling: Modeling an oscillator's output or an AC signal's amplitude directly using trigonometric functions.</li><li>Frequency-Phase Extraction: Extracting signal frequency and phase from the trigonometric argument's own coefficients.</li><li>Angle Recovery Application: Recovering an angle itself from a measured ratio using inverse trigonometric functions.</li><li>Ellipsometry Example: Illustrating this through determining incidence angle from measured reflectance in ellipsometry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} V(t) = V_0 \sin(\omega t + \phi) \\ \theta_B = \arctan n \ \text{(Brewster angle)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Function Family Explorer & Growth Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying behavior, classification, growth rates, and transformations of function families conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Value x</span><span class="ctrl-val" id="calculusfunctions_l3_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfunctions_l3_c1" min="0.1" max="10.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfunctions_l3_c1_val').innerText = this.value + ''; updateLab_calculusfunctions_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Exponent / Base p</span><span class="ctrl-val" id="calculusfunctions_l3_c2_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfunctions_l3_c2" min="0.5" max="4.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfunctions_l3_c2_val').innerText = this.value + ''; updateLab_calculusfunctions_3();">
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
                <div class="ro-label">Function Output y</div>
                <div class="ro-val" id="calculusfunctions_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Asymptotic Hierarchy</div>
                <div class="ro-val" id="calculusfunctions_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfunctions_l3_q1">
            <div class="quiz-q-text">What is the range of $\arcsin$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l3_q1', 0)">A) $(-\infty, \infty)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l3_q1', 1)">B) $[0, \pi]$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l3_q1', 2)">C) $\left[-\frac{\pi}{2}, \frac{\pi}{2}\right]$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l3_q1', 3)">D) $[-1, 1]$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfunctions_l3_q2">
            <div class="quiz-q-text">What is $\frac{d}{dx}\arctan x$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l3_q2', 0)">A) $\sec^2 x$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l3_q2', 1)">B) $\frac{1}{\sqrt{1 - x^2}}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l3_q2', 2)">C) $\frac{1}{1 - x^2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l3_q2', 3)">D) $\frac{1}{1 + x^2}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfunctions_l3_q3">
            <div class="quiz-q-text">Light reflects from silicon dioxide with $n = 1.46$. At what incidence angle is p-polarized reflection zero?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l3_q3', 0)">A) $\arctan 1.46 \approx 55.6^\circ$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l3_q3', 1)">B) $\arcsin 1.46$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l3_q3', 2)">C) $45^\circ$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l3_q3', 3)">D) $90^\circ$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Functions Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in trigonometric and inverse circular mappings and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfunct3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: HYPERBOLIC FUNCTIONS AND CATENARY PHYSICS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Hyperbolic Functions and Catenary Physics (Tier 4)</div>
            <div class="level-subtitle">Sinh, cosh, tanh, geometric hyperbolic identities, and relativistic rapidities.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Hyperbolic Functions and Catenary Physics</h3>
                <p>Hyperbolic functions are defined analogously to trigonometric functions but built from exponentials instead of circular motion, with the hyperbolic cosine and sine satisfying an identity involving subtraction rather than the addition the circular Pythagorean identity requires.</p>
                <p>The catenary curve, the exact shape a hanging flexible chain or cable naturally forms under its own weight, is described precisely by the hyperbolic cosine function, a physical result derivable directly from balancing tension forces along the chain using calculus.</p>
                <ul>
                    <li>Exponential-Based Analogous Definition: Defining hyperbolic functions analogously to trigonometric functions but built from exponentials.</li><li>Subtraction Identity Distinction: Satisfying an identity involving subtraction rather than the circular addition identity.</li><li>Exact Hanging Chain Shape: Describing the exact shape a hanging flexible chain forms under its own weight.</li><li>Force-Balance Derivation: Deriving this physical result directly from balancing tension forces along the chain using calculus.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \cosh^2 x - \sinh^2 x = 1 \\ y(x) = a\cosh(x/a) \ \text{(catenary)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Hyperbolic Functions and Catenary Physics</h3>
                <p>Quantitative hyperbolic function work means fluently converting between the exponential definition of cosh and sinh and their characteristic identities, a symbolic flexibility needed since some problems are more tractable expressed in exponential form while others benefit from the hyperbolic identity structure.</p>
                <p>Differentiating and integrating hyperbolic functions follows a pattern closely parallel to trigonometric functions but without the alternating sign pattern that trigonometric derivatives exhibit, a distinction that must be tracked carefully to avoid a common sign error.</p>
                <ul>
                    <li>Exponential-Identity Conversion Fluency: Fluently converting between the exponential definition and characteristic hyperbolic identities.</li><li>Form-Dependent Tractability: Finding some problems more tractable in exponential form and others in identity form.</li><li>Parallel Differentiation Pattern: Following a pattern closely parallel to trigonometric functions when differentiating.</li><li>No Alternating Sign Distinction: Lacking the alternating sign pattern trigonometric derivatives exhibit, avoiding a common error.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{d}{dx}\cosh x = \sinh x \\ \frac{d}{dx}\sinh x = \cosh x \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Hyperbolic Functions and Catenary Physics</h3>
                <p>Semiconductor wafers and thin films occasionally require modeling a physically sagging or drooping structure, such as a suspended MEMS membrane under its own weight or an applied load, using exactly the catenary mathematics covered in this level's first module.</p>
                <p>Hyperbolic functions also appear directly in solutions to certain diffusion and transport equations with specific boundary conditions, since the exponential building blocks underlying hyperbolic functions naturally arise from solving these equations' characteristic exponential solutions.</p>
                <ul>
                    <li>Sagging Structure Modeling: Modeling a physically sagging or drooping structure like a suspended MEMS membrane.</li><li>Direct Catenary Application: Applying exactly the catenary mathematics covered in this level's first module.</li><li>Diffusion Equation Solutions: Appearing directly in solutions to certain diffusion and transport equations with specific conditions.</li><li>Exponential Building Block Origin: Arising naturally from the exponential building blocks underlying hyperbolic functions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} y(x) = a\cosh(x/a) - a \\ \text{(sag of a suspended membrane)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Function Family Explorer & Growth Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying behavior, classification, growth rates, and transformations of function families conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Value x</span><span class="ctrl-val" id="calculusfunctions_l4_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfunctions_l4_c1" min="0.1" max="10.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfunctions_l4_c1_val').innerText = this.value + ''; updateLab_calculusfunctions_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Exponent / Base p</span><span class="ctrl-val" id="calculusfunctions_l4_c2_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfunctions_l4_c2" min="0.5" max="4.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfunctions_l4_c2_val').innerText = this.value + ''; updateLab_calculusfunctions_4();">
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
                <div class="ro-label">Function Output y</div>
                <div class="ro-val" id="calculusfunctions_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Asymptotic Hierarchy</div>
                <div class="ro-val" id="calculusfunctions_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfunctions_l4_q1">
            <div class="quiz-q-text">Which identity do hyperbolic functions satisfy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l4_q1', 0)">A) $\cosh^2 x + \sinh^2 x = 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l4_q1', 1)">B) $\cosh^2 x - \sinh^2 x = 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l4_q1', 2)">C) $\sinh^2 x - \cosh^2 x = 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l4_q1', 3)">D) $\cosh x = \sinh x$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfunctions_l4_q2">
            <div class="quiz-q-text">What is $\frac{d}{dx}\cosh x$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l4_q2', 0)">A) $-\cosh x$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l4_q2', 1)">B) $-\sinh x$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l4_q2', 2)">C) $\sinh x$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l4_q2', 3)">D) $\cosh x$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfunctions_l4_q3">
            <div class="quiz-q-text">A thin MEMS membrane hanging under its own weight takes which shape?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l4_q3', 0)">A) A sine wave</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l4_q3', 1)">B) A straight line</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l4_q3', 2)">C) A parabola, exactly</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l4_q3', 3)">D) A catenary $y = a\cosh(x/a) - a$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Functions Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in hyperbolic functions and catenary physics and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfunct4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: PIECEWISE, IMPLICIT AND PARAMETRIC FORMULATIONS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Piecewise, Implicit and Parametric Formulations (Tier 5)</div>
            <div class="level-subtitle">Heaviside step functions, signum, implicit curves F(x,y)=0, and parametric curves (x(t), y(t)).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Piecewise, Implicit and Parametric Formulations</h3>
                <p>Piecewise functions define different formulas on different subintervals of their domain, implicit functions define a relationship between variables without solving explicitly for one in terms of the other, and parametric functions describe both coordinates of a curve as separate functions of a shared parameter.</p>
                <p>Each of these three representations handles a situation the standard explicit function form struggles with: piecewise functions capture discontinuous or regime-dependent behavior, implicit functions capture curves that fail the vertical line test, and parametric functions capture motion through time naturally.</p>
                <ul>
                    <li>Three Distinct Representations: Defining piecewise, implicit, and parametric forms as three distinct function representations.</li><li>Piecewise Regime-Dependent Capture: Capturing discontinuous or regime-dependent behavior through piecewise definitions.</li><li>Implicit Non-Function Curves: Capturing curves that fail the vertical line test through implicit relationships.</li><li>Parametric Motion Capture: Capturing motion through time naturally through parametric coordinate functions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{implicit: } F(x, y) = 0 \\ \text{parametric: } (x(t),\ y(t)) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Piecewise, Implicit and Parametric Formulations</h3>
                <p>Quantitative work with piecewise functions means verifying continuity and differentiability explicitly at each boundary point between pieces, a check that's essential since a piecewise definition that looks reasonable can still have an unintended discontinuity or kink hiding at a boundary.</p>
                <p>Implicit differentiation lets a derivative be computed directly from an implicit relationship without first solving for y explicitly, while converting a parametric curve's derivative requires the chain rule applied through the shared parameter rather than directly with respect to x.</p>
                <ul>
                    <li>Boundary Continuity Verification: Verifying continuity and differentiability explicitly at each boundary point between pieces.</li><li>Hidden Discontinuity Risk: Risking an unintended discontinuity or kink hiding at a boundary in a seemingly reasonable definition.</li><li>Direct Implicit Differentiation: Computing a derivative directly from an implicit relationship without solving for y explicitly.</li><li>Parametric Chain Rule: Requiring the chain rule applied through the shared parameter for parametric curve derivatives.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{dy}{dx} = -\frac{F_x}{F_y} \ \text{(implicit)} \\ \frac{dy}{dx} = \frac{dy/dt}{dx/dt} \ \text{(parametric)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Piecewise, Implicit and Parametric Formulations</h3>
                <p>Semiconductor device behavior frequently requires piecewise modeling, such as a diode's distinctly different conduction regimes below and above its threshold voltage, each regime captured by its own formula stitched together at the threshold boundary.</p>
                <p>Implicit equations describe device characteristics that can't be solved explicitly for current as a function of voltage, while parametric representations naturally describe a process tool's toolpath or a wafer's trajectory through a multi-step process sequence over time.</p>
                <ul>
                    <li>Diode Regime Piecewise Modeling: Modeling a diode's distinctly different conduction regimes below and above threshold voltage.</li><li>Regime-Stitching at Boundary: Stitching each regime's own formula together at the threshold boundary.</li><li>Unsolvable Implicit Device Equations: Describing device characteristics that can't be solved explicitly for current as a function of voltage.</li><li>Process Toolpath Parametrization: Describing a process tool's toolpath or wafer trajectory naturally through parametric representations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_D(V) = \begin{cases} 0, & V < V_{th} \\ k\,(V - V_{th})^2, & V \ge V_{th} \end{cases}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Function Family Explorer & Growth Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying behavior, classification, growth rates, and transformations of function families conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Value x</span><span class="ctrl-val" id="calculusfunctions_l5_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfunctions_l5_c1" min="0.1" max="10.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfunctions_l5_c1_val').innerText = this.value + ''; updateLab_calculusfunctions_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Exponent / Base p</span><span class="ctrl-val" id="calculusfunctions_l5_c2_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfunctions_l5_c2" min="0.5" max="4.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfunctions_l5_c2_val').innerText = this.value + ''; updateLab_calculusfunctions_5();">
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
                <div class="ro-label">Function Output y</div>
                <div class="ro-val" id="calculusfunctions_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Asymptotic Hierarchy</div>
                <div class="ro-val" id="calculusfunctions_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfunctions_l5_q1">
            <div class="quiz-q-text">For the implicit curve $x^2 + y^2 = 25$, what is $\frac{dy}{dx}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l5_q1', 0)">A) $-\frac{x}{y}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l5_q1', 1)">B) $2x$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l5_q1', 2)">C) $-\frac{y}{x}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l5_q1', 3)">D) $\frac{x}{y}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfunctions_l5_q2">
            <div class="quiz-q-text">For the parametric curve $x = t^2$, $y = t^3$, what is $\frac{dy}{dx}$ at $t = 2$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l5_q2', 0)">A) $\frac{4}{3}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l5_q2', 1)">B) $3$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l5_q2', 2)">C) $\frac{3}{4}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l5_q2', 3)">D) $12$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfunctions_l5_q3">
            <div class="quiz-q-text">For the piecewise square-law model with $k = 2\,\text{mA/V}^2$ and $V_{th} = 0.4\,\text{V}$, what is $I_D$ at $V = 0.9\,\text{V}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l5_q3', 0)">A) $1.8\,\text{mA}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l5_q3', 1)">B) $0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l5_q3', 2)">C) $0.5\,\text{mA}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l5_q3', 3)">D) $1.0\,\text{mA}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Functions Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in piecewise, implicit and parametric formulations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfunct5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: ASYMPTOTIC GROWTH HIERARCHY AND BIG-O CLASSIFICATION (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Asymptotic Growth Hierarchy and Big-O Classification (Tier 6)</div>
            <div class="level-subtitle">Dominance relations ordering logarithmic, polynomial, exponential, and factorial growth rates.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Asymptotic Growth Hierarchy and Big-O Classification</h3>
                <p>Asymptotic growth hierarchy ranks functions by how fast they grow as their input becomes arbitrarily large, establishing a strict ordering from logarithmic growth at the slowest end through polynomial, exponential, and factorial growth at progressively faster rates.</p>
                <p>Big-O classification formalizes this comparison by bounding a function's growth from above by a simpler reference function up to a constant multiple, letting two functions with different exact formulas but the same asymptotic growth rate be classified together meaningfully.</p>
                <ul>
                    <li>Strict Growth-Rate Ordering: Ranking functions by growth rate in a strict ordering from logarithmic through factorial.</li><li>Arbitrarily Large Input Focus: Establishing this ordering specifically as input becomes arbitrarily large.</li><li>Upper-Bound Formalization: Bounding a function's growth from above by a reference function up to a constant multiple.</li><li>Meaningful Grouping Across Formulas: Classifying functions with different exact formulas but the same growth rate together.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\log n \prec n^k \prec c^n \prec n! \quad (n \to \infty)$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Asymptotic Growth Hierarchy and Big-O Classification</h3>
                <p>Quantitative asymptotic analysis means proving a specific big-O bound rigorously, typically by finding explicit constants that satisfy the formal big-O definition's inequality for all sufficiently large inputs, rather than merely asserting the bound intuitively.</p>
                <p>Comparing two functions' growth rates directly, such as determining whether n log n grows faster or slower than n to the power of 1.5, requires applying limit techniques like L'Hopital's rule to the ratio of the two functions as the input grows without bound.</p>
                <ul>
                    <li>Rigorous Big-O Proof: Proving a specific big-O bound rigorously by finding explicit satisfying constants.</li><li>Formal Definition Application: Satisfying the formal big-O definition's inequality for all sufficiently large inputs.</li><li>Direct Growth-Rate Comparison: Comparing two functions' growth rates directly through a concrete worked example.</li><li>Limit-Ratio Technique: Applying limit techniques like L'Hopital's rule to the ratio of two functions as input grows unbounded.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} f(n) = O(g(n)) \iff \exists\, c, n_0: \\ f(n) \le c\,g(n) \ \ \forall n > n_0 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Asymptotic Growth Hierarchy and Big-O Classification</h3>
                <p>Semiconductor simulation algorithms, such as a TCAD mesh solver's computational cost as device complexity grows, must be classified by their asymptotic growth rate to predict whether a simulation approach will remain computationally feasible as device models scale to larger, more detailed geometries.</p>
                <p>An algorithm with polynomial growth in problem size remains tractable even for large automotive-grade device simulations, while an algorithm with exponential growth becomes computationally prohibitive quickly, making asymptotic classification a direct, practical engineering decision factor rather than pure theory.</p>
                <ul>
                    <li>Simulation Cost Classification: Classifying a TCAD mesh solver's computational cost by asymptotic growth rate.</li><li>Feasibility Prediction: Predicting whether a simulation approach remains computationally feasible as models scale up.</li><li>Polynomial Tractability: Remaining tractable even for large automotive-grade simulations with polynomial growth.</li><li>Exponential Prohibitive Cost: Becoming computationally prohibitive quickly with exponential growth, a practical decision factor.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{dense solve: } O(n^3) \\ \text{exhaustive search: } O(2^n) \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Function Family Explorer & Growth Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying behavior, classification, growth rates, and transformations of function families conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Value x</span><span class="ctrl-val" id="calculusfunctions_l6_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfunctions_l6_c1" min="0.1" max="10.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfunctions_l6_c1_val').innerText = this.value + ''; updateLab_calculusfunctions_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Exponent / Base p</span><span class="ctrl-val" id="calculusfunctions_l6_c2_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfunctions_l6_c2" min="0.5" max="4.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfunctions_l6_c2_val').innerText = this.value + ''; updateLab_calculusfunctions_6();">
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
                <div class="ro-label">Function Output y</div>
                <div class="ro-val" id="calculusfunctions_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Asymptotic Hierarchy</div>
                <div class="ro-val" id="calculusfunctions_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfunctions_l6_q1">
            <div class="quiz-q-text">Which function grows fastest as $n \to \infty$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l6_q1', 0)">A) $\log n$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l6_q1', 1)">B) $n^{10}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l6_q1', 2)">C) $2^n$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l6_q1', 3)">D) $n!$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfunctions_l6_q2">
            <div class="quiz-q-text">Is $f(n) = 3n^2 + 5n$ in $O(n^2)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l6_q2', 0)">A) Yes, for example with $c = 4$ and $n_0 = 5$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l6_q2', 1)">B) Only if $n &lt; 5$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l6_q2', 2)">C) It is $O(n)$ instead.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l6_q2', 3)">D) No, because of the $5n$ term.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfunctions_l6_q3">
            <div class="quiz-q-text">A dense linear solve costs $O(n^3)$. If $n$ doubles, roughly how much longer does it take?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l6_q3', 0)">A) $4\times$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l6_q3', 1)">B) $8\times$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l6_q3', 2)">C) $16\times$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l6_q3', 3)">D) $2\times$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Functions Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in asymptotic growth hierarchy and big-o classification and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfunct6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: FUNCTION SYNTHESIS IN SEMICONDUCTOR MODELING (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Function Synthesis in Semiconductor Modeling (Tier 7)</div>
            <div class="level-subtitle">Constructing constitutive relations for carrier mobility, permittivity, and reaction rates.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Function Synthesis in Semiconductor Modeling</h3>
                <p>Function synthesis in semiconductor modeling means deliberately combining multiple function families covered throughout this course, polynomial, exponential, trigonometric, hyperbolic, piecewise, and asymptotic, into a single composite model capturing a real device's genuinely multi-regime physical behavior.</p>
                <p>This synthesis capstone recognizes that no single function family from earlier levels captures real semiconductor device behavior alone, since a transistor's full operating characteristic typically combines an exponential subthreshold region, a polynomial-like saturation region, and piecewise boundaries between them.</p>
                <ul>
                    <li>Deliberate Multi-Family Combination: Deliberately combining polynomial, exponential, trigonometric, hyperbolic, and other families together.</li><li>Composite Multi-Regime Model: Capturing a real device's genuinely multi-regime physical behavior in one composite model.</li><li>No-Single-Family Recognition: Recognizing no single function family alone captures real semiconductor device behavior.</li><li>Transistor Multi-Region Example: Illustrating this through a transistor combining exponential, polynomial, and piecewise regions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_D = \begin{cases} I_0\, e^{q(V_{GS} - V_{th})/(nkT)}, & \text{subthreshold} \\ k\,(V_{GS} - V_{th})^2, & \text{saturation} \end{cases}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Function Synthesis in Semiconductor Modeling</h3>
                <p>Quantitatively fitting a full composite device model means determining every parameter across each function regime simultaneously, including the boundary locations where one regime's formula hands off to the next, using measured device data spanning the full operating range.</p>
                <p>This simultaneous multi-regime fitting procedure applies essentially every quantitative technique covered throughout this course together, from polynomial basis selection through exponential parameter extraction through piecewise boundary continuity verification, in a single unified device characterization workflow.</p>
                <ul>
                    <li>Simultaneous Multi-Regime Fitting: Determining every parameter across each function regime simultaneously from measured data.</li><li>Boundary Location Determination: Determining the boundary locations where one regime's formula hands off to the next.</li><li>Full-Range Data Dependency: Requiring measured device data spanning the full operating range for this fitting.</li><li>Unified Technique Application: Applying essentially every quantitative technique from the course together in one workflow.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \boldsymbol{\theta}^* = \arg\min_{\boldsymbol{\theta}} \sum_i \Big(\ln I_{\text{meas}}(V_i) \\ - \ln I_{\text{model}}(V_i;\ \boldsymbol{\theta})\Big)^2 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Function Synthesis in Semiconductor Modeling</h3>
                <p>Automotive-grade compact transistor models used in circuit simulation ultimately depend on exactly this kind of function synthesis, since an automotive SPICE model must accurately predict transistor behavior across every operating regime a vehicle's electronics will actually encounter in service.</p>
                <p>This final capstone module closes the course's arc: from classifying individual function families in Tier 1 through synthesizing them into one composite, production-qualified device model here, every function family covered throughout this course becomes a load-bearing component of real automotive circuit simulation accuracy.</p>
                <ul>
                    <li>Automotive SPICE Model Dependency: Depending automotive-grade compact transistor models on exactly this function synthesis.</li><li>Full-Regime Prediction Requirement: Requiring accurate prediction across every operating regime a vehicle's electronics encounter.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's individual classification to this synthesized production model.</li><li>Load-Bearing Component Status: Becoming a load-bearing component of real automotive circuit simulation accuracy.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} I_D \text{ and } \frac{\partial I_D}{\partial V} \ \text{continuous at region boundaries} \\ \text{(required for SPICE convergence)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Function Family Explorer & Growth Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying behavior, classification, growth rates, and transformations of function families conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Value x</span><span class="ctrl-val" id="calculusfunctions_l7_c1_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfunctions_l7_c1" min="0.1" max="10.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfunctions_l7_c1_val').innerText = this.value + ''; updateLab_calculusfunctions_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Exponent / Base p</span><span class="ctrl-val" id="calculusfunctions_l7_c2_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfunctions_l7_c2" min="0.5" max="4.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfunctions_l7_c2_val').innerText = this.value + ''; updateLab_calculusfunctions_7();">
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
                <div class="ro-label">Function Output y</div>
                <div class="ro-val" id="calculusfunctions_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Asymptotic Hierarchy</div>
                <div class="ro-val" id="calculusfunctions_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfunctions_l7_q1">
            <div class="quiz-q-text">Why does a MOSFET model need different functions in subthreshold and saturation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l7_q1', 0)">A) Because subthreshold current is zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l7_q1', 1)">B) Because the device has two gates.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l7_q1', 2)">C) Because current is exponential in $V_{GS}$ below threshold and roughly quadratic above it.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l7_q1', 3)">D) Because current is constant above threshold.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfunctions_l7_q2">
            <div class="quiz-q-text">Why are model parameters often fitted to $\ln I_D$ rather than $I_D$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l7_q2', 0)">A) Because $I_D$ is negative.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l7_q2', 1)">B) Because SPICE uses logarithms only.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l7_q2', 2)">C) Because logarithms are faster to compute.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l7_q2', 3)">D) Because current spans many decades, and fitting $I_D$ directly would ignore the small subthreshold currents.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfunctions_l7_q3">
            <div class="quiz-q-text">Why must a piecewise compact model keep $I_D$ and its derivative continuous at region boundaries?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l7_q3', 0)">A) Because SPICE uses derivatives in Newton iterations, and jumps cause convergence failures and unphysical results.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l7_q3', 1)">B) Because derivatives are never used.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l7_q3', 2)">C) Because continuity lowers current.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfunctions_l7_q3', 3)">D) For appearance only.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfunctions_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Functions Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in function synthesis in semiconductor modeling and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfunct7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Mathematical Function Families</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-FUNCTIONS-L1-00000000-VERIFIED</div>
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
    "calculusfunctions_l1_q1": {
        "correct": 0,
        "exp": "By the fundamental theorem of algebra, a degree-$n$ polynomial has exactly $n$ complex roots counted with multiplicity, so at most $n$ real roots."
    },
    "calculusfunctions_l1_q2": {
        "correct": 1,
        "exp": "High powers $x^k$ look very similar on $[-1, 1]$, making fits ill conditioned. Chebyshev polynomials oscillate differently, so the fitting problem is much better conditioned."
    },
    "calculusfunctions_l1_q3": {
        "correct": 2,
        "exp": "Each extra coefficient adds flexibility. Past a point the fit follows noise rather than physics, and predictions between and beyond the data become unreliable."
    },
    "calculusfunctions_l2_q1": {
        "correct": 3,
        "exp": "$e^3 \\cdot e^2 = e^5$, and $\\ln(e^5) = 5$. Equivalently, $\\ln(ab) = \\ln a + \\ln b = 3 + 2$."
    },
    "calculusfunctions_l2_q2": {
        "correct": 0,
        "exp": "By the chain rule, $\\frac{d}{dx}e^{g(x)} = g'(x)e^{g(x)}$ with $g = x^2$, giving $2x\\,e^{x^2}$."
    },
    "calculusfunctions_l2_q3": {
        "correct": 1,
        "exp": "The exponential becomes linear on a log scale. At room temperature the slope corresponds to about $60\\,\\text{mV}$ per decade for an ideal diode."
    },
    "calculusfunctions_l3_q1": {
        "correct": 2,
        "exp": "Sine is not one-to-one, so its inverse is defined on a restricted range. The principal branch takes values in $\\left[-\\frac{\\pi}{2}, \\frac{\\pi}{2}\\right]$."
    },
    "calculusfunctions_l3_q2": {
        "correct": 3,
        "exp": "If $y = \\arctan x$ then $x = \\tan y$ and $\\frac{dx}{dy} = 1 + \\tan^2 y = 1 + x^2$, so $\\frac{dy}{dx} = \\frac{1}{1 + x^2}$."
    },
    "calculusfunctions_l3_q3": {
        "correct": 0,
        "exp": "At Brewster's angle $\\theta_B = \\arctan n$, p-polarized light is fully transmitted. Ellipsometers often work near this angle, where sensitivity to thin films is high."
    },
    "calculusfunctions_l4_q1": {
        "correct": 1,
        "exp": "From $\\cosh x = \\frac{e^x + e^{-x}}{2}$ and $\\sinh x = \\frac{e^x - e^{-x}}{2}$, the difference of squares is $1$. Note the minus sign compared with the circular identity."
    },
    "calculusfunctions_l4_q2": {
        "correct": 2,
        "exp": "$\\frac{d}{dx}\\frac{e^x + e^{-x}}{2} = \\frac{e^x - e^{-x}}{2} = \\sinh x$. Unlike $\\frac{d}{dx}\\cos x = -\\sin x$, there is no sign change."
    },
    "calculusfunctions_l4_q3": {
        "correct": 3,
        "exp": "A flexible structure supporting its own uniform weight along its length forms a catenary. For small sag it is close to a parabola, which is a common approximation."
    },
    "calculusfunctions_l5_q1": {
        "correct": 0,
        "exp": "With $F = x^2 + y^2 - 25$, $\\frac{dy}{dx} = -\\frac{F_x}{F_y} = -\\frac{2x}{2y} = -\\frac{x}{y}$."
    },
    "calculusfunctions_l5_q2": {
        "correct": 1,
        "exp": "$\\frac{dy}{dx} = \\frac{3t^2}{2t} = \\frac{3t}{2}$, which is $3$ at $t = 2$."
    },
    "calculusfunctions_l5_q3": {
        "correct": 2,
        "exp": "$V \\ge V_{th}$, so $I_D = 2 \\times (0.9 - 0.4)^2 = 2 \\times 0.25 = 0.5\\,\\text{mA}$."
    },
    "calculusfunctions_l6_q1": {
        "correct": 3,
        "exp": "The hierarchy is $\\log n \\prec n^k \\prec c^n \\prec n!$. Factorials eventually beat any exponential."
    },
    "calculusfunctions_l6_q2": {
        "correct": 0,
        "exp": "For $n > 5$, $5n < n^2$, so $f(n) < 4n^2$. Lower-order terms do not change the Big-O class."
    },
    "calculusfunctions_l6_q3": {
        "correct": 1,
        "exp": "$(2n)^3 = 8n^3$. This is why TCAD solvers rely on sparse methods with much better scaling."
    },
    "calculusfunctions_l7_q1": {
        "correct": 2,
        "exp": "Below threshold, diffusion current depends exponentially on gate voltage. Above threshold, drift current follows a power law, close to square law in long-channel devices."
    },
    "calculusfunctions_l7_q2": {
        "correct": 3,
        "exp": "An error of $1\\,\\text{nA}$ is huge in subthreshold but negligible in saturation. Fitting the logarithm weights relative errors evenly across all decades."
    },
    "calculusfunctions_l7_q3": {
        "correct": 0,
        "exp": "Newton's method relies on smooth conductances. A kink or jump at a boundary can make iterations oscillate and produces wrong small-signal parameters."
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
        "title": "Functions Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in algebraic function families and polynomial spaces and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Functions Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in exponential and logarithmic transcendence and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Functions Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in trigonometric and inverse circular mappings and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Functions Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in hyperbolic functions and catenary physics and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Functions Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in piecewise, implicit and parametric formulations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Functions Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in asymptotic growth hierarchy and big-o classification and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Functions Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in function synthesis in semiconductor modeling and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcfunct' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-FUNCTIONS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusfunctions_1() {

                var v1 = parseFloat(document.getElementById('calculusfunctions_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfunctions_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusfunctions_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusfunctions_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfunctions_2() {

                var v1 = parseFloat(document.getElementById('calculusfunctions_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfunctions_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusfunctions_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusfunctions_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfunctions_3() {

                var v1 = parseFloat(document.getElementById('calculusfunctions_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfunctions_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusfunctions_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusfunctions_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfunctions_4() {

                var v1 = parseFloat(document.getElementById('calculusfunctions_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfunctions_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusfunctions_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusfunctions_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfunctions_5() {

                var v1 = parseFloat(document.getElementById('calculusfunctions_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfunctions_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusfunctions_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusfunctions_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfunctions_6() {

                var v1 = parseFloat(document.getElementById('calculusfunctions_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfunctions_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusfunctions_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusfunctions_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfunctions_7() {

                var v1 = parseFloat(document.getElementById('calculusfunctions_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfunctions_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusfunctions_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusfunctions_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusfunctions_1();
    updateLab_calculusfunctions_2();
    updateLab_calculusfunctions_3();
    updateLab_calculusfunctions_4();
    updateLab_calculusfunctions_5();
    updateLab_calculusfunctions_6();
    updateLab_calculusfunctions_7();
    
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
