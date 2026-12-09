<?php
// CFS Continuity
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Continuity | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Continuity: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. A function is continuous at x=a when the limit equals the function value. Types of discontinuity include removable, jump, infinite, and oscillatory. Continuity supports core calculus theorems.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculuscontinuity.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Continuity | CFS Masterclasses">
    <meta property="og:description" content="A function is continuous at x=a when the limit equals the function value. Types of discontinuity include removable, jump, infinite, and oscillatory. Continuity supports core calculus theorems.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculuscontinuity.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculuscontinuity.php" style="color: #76b900; font-weight: 700;">Continuity <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Unbroken Paths & Intermediate Values
    </div>
    <h1>Continuity</h1>
    <p>A function is continuous at x=a when the limit equals the function value. Types of discontinuity include removable, jump, infinite, and oscillatory. Continuity supports core calculus theorems.</p>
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

<!-- LEVEL 1: THE THREEFOLD CRITERION FOR POINTWISE CONTINUITY (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Threefold Criterion for Pointwise Continuity (Tier 1)</div>
            <div class="level-subtitle">Existence of f(a), existence of the limit, and exact equality between the limit and value.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of The Threefold Criterion for Pointwise Continuity</h3>
                <p>A function is continuous at a point only when three separate conditions all hold simultaneously: the function must actually be defined at that point, the limit of the function as the input approaches that point must exist, and that limit value must exactly equal the function's actual value at the point, with any single failure among these three breaking continuity entirely.</p>
                <p>This threefold structure is deliberately redundant-seeming but logically necessary, since a function could satisfy any two of the three conditions while still failing to be continuous, for instance having a well-defined function value and an existing limit that simply do not match each other, a scenario the third condition is specifically designed to rule out.</p>
                <ul>
                    <li><strong>Three Independent Necessary Conditions: Continuity at a point requires the function be defined there, the limit exist there, and the limit equal the function value, with failure of any single condition breaking continuity entirely.</li><li><strong>Why All Three Conditions Are Independently Necessary: A function can satisfy any two of the three conditions while still failing continuity, such as having a defined value and an existing limit that simply do not match each other.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f \text{ continuous at } a \iff f(a) \text{ defined}, \; \lim_{x\to a}f(x) \text{ exists}, \; \lim_{x\to a}f(x)=f(a)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Threefold Criterion for Pointwise Continuity</h3>
                <p>The rigorous epsilon-delta formulation translates the threefold continuity criterion into a precise quantitative statement: for every positive epsilon bounding how close the output must stay to the target value, there must exist a corresponding positive delta bounding how close the input must stay to the point in question, a symbolic guarantee that small input changes produce correspondingly small output changes.</p>
                <p>Symbolically verifying continuity through this epsilon-delta framework requires algebraically manipulating the inequality defining closeness in the output, typically bounding the absolute difference between the function value and its limit by an expression involving the absolute difference in inputs, then solving that bound for delta in terms of the given epsilon.</p>
                <ul>
                    <li><strong>Epsilon-Delta as a Quantitative Translation: The epsilon-delta formulation translates the threefold continuity criterion into a precise statement that small input changes, bounded by delta, must produce output changes bounded by any given epsilon.</li><li><strong>Symbolic Delta-Solving from an Epsilon Bound: Verifying continuity through epsilon-delta requires algebraically bounding the output difference by an expression in the input difference, then solving that bound for delta in terms of a given epsilon.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\forall \epsilon \gt 0,\;\exists \delta \gt 0 \;\text{s.t.}\; |x-a| \lt \delta \implies |f(x)-f(a)| \lt \epsilon$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Threefold Criterion for Pointwise Continuity</h3>
                <p>A compact semiconductor device model must satisfy the threefold continuity criterion at every bias voltage transition point, such as where a MOSFET's subthreshold current model hands off to its strong-inversion current model, since a circuit simulator convergence algorithm relies on the simulated current actually being defined, having a well-behaved limit, and matching smoothly across this transition to avoid solver divergence.</p>
                <p>TCAD engineers specifically test compact models at known regime-transition bias points using the epsilon-delta framework in practice, numerically verifying that the current predicted just below and just above a transition voltage converges to the same value within simulator tolerance, a direct quantitative check that the threefold continuity criterion actually holds at every critical bias point in the model.</p>
                <ul>
                    <li><strong>Continuity at Model Regime Transitions: A compact MOSFET model must satisfy the threefold continuity criterion at bias transition points, such as subthreshold-to-strong-inversion handoff, since discontinuity there causes circuit simulator convergence failure.</li><li><strong>Numerical Epsilon-Delta Verification of Compact Models: TCAD engineers numerically verify current convergence just below and above a transition voltage within simulator tolerance, a direct quantitative check of the threefold continuity criterion at critical bias points.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{V_{gs}\to V_{th}^-} I_{ds}(V_{gs}) = \lim_{V_{gs}\to V_{th}^+} I_{ds}(V_{gs}) = I_{ds}(V_{th})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Continuity & Discontinuity Classifier Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying topological continuity, classification of discontinuities, IVT, and EVT conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Test Point x_0</span><span class="ctrl-val" id="calculuscontinuity_l1_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscontinuity_l1_c1" min="-3.0" max="3.0" step="0.1" value="0.0" oninput="document.getElementById('calculuscontinuity_l1_c1_val').innerText = this.value + ''; updateLab_calculuscontinuity_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Discontinuity Jump Size</span><span class="ctrl-val" id="calculuscontinuity_l1_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscontinuity_l1_c2" min="0.0" max="5.0" step="0.2" value="1.0" oninput="document.getElementById('calculuscontinuity_l1_c2_val').innerText = this.value + ''; updateLab_calculuscontinuity_1();">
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
                <div class="ro-label">Delta f at x_0</div>
                <div class="ro-val" id="calculuscontinuity_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Continuity Status</div>
                <div class="ro-val" id="calculuscontinuity_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l1_q1">
            <div class="quiz-q-text">Why can a function satisfy two of the three threefold continuity conditions while still failing to be continuous at a point?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l1_q1', 0)">A) A function could have a well-defined value and an existing limit that simply do not match each other, a scenario the third matching condition is specifically designed to rule out</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l1_q1', 1)">B) All three continuity conditions always automatically hold together simultaneously whenever any single one of them holds</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l1_q1', 2)">C) The threefold continuity criterion only ever requires checking a single condition, making the other two entirely redundant</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l1_q1', 3)">D) A function's value and its limit at a point are always guaranteed to be identical regardless of the function's behavior</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l1_q2">
            <div class="quiz-q-text">Why does the epsilon-delta formulation require finding a delta for every possible epsilon rather than just one specific case?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l1_q2', 0)">A) The formulation guarantees that no matter how tightly the output must stay bounded, specified by epsilon, a correspondingly tight bound on the input, delta, can always be found to achieve it</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l1_q2', 1)">B) Epsilon-delta formulations only ever need to work for one single arbitrarily chosen value of epsilon to establish continuity</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l1_q2', 2)">C) The relationship between epsilon and delta in continuity proofs is always completely independent of each other's values</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l1_q2', 3)">D) Finding a delta for every epsilon is an unnecessary formality that adds no actual rigor to the continuity definition</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l1_q3">
            <div class="quiz-q-text">Why do TCAD engineers numerically verify current convergence at compact model regime-transition bias points?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l1_q3', 0)">A) This is a direct quantitative check that the threefold continuity criterion actually holds at every critical bias point, since discontinuity there would cause circuit simulator convergence failure</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l1_q3', 1)">B) Compact transistor models never actually require any continuity verification at regime transition bias points</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l1_q3', 2)">C) Circuit simulators are always completely unaffected by any discontinuity present in a compact device model</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l1_q3', 3)">D) Regime transition points in compact models are purely theoretical constructs with no actual bearing on simulation accuracy</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Continuity Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the threefold criterion for pointwise continuity and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcconti1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: CLASSIFICATION OF DISCONTINUITIES (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Classification of Discontinuities (Tier 2)</div>
            <div class="level-subtitle">Distinguishing removable holes, finite jump discontinuities, infinite poles, and essential oscillations.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Classification of Discontinuities</h3>
                <p>Discontinuities are classified into distinct types based on exactly which part of the threefold continuity criterion fails: a removable discontinuity occurs when the limit exists but either does not equal the function's actual value or the function is simply undefined there, while a jump discontinuity occurs when the left-hand and right-hand limits both exist but disagree with each other.</p>
                <p>An essential or infinite discontinuity, the most severe classification, occurs when the limit fails to exist in the stronger sense that the function grows without bound or oscillates persistently near the point, a qualitatively different failure mode than a jump discontinuity's merely mismatched but still finite one-sided limits.</p>
                <ul>
                    <li><strong>Removable vs. Jump Discontinuity Distinction: A removable discontinuity has an existing limit that fails to match the function value, while a jump discontinuity has both one-sided limits existing but disagreeing with each other.</li><li><strong>Essential Discontinuity as the Most Severe Failure: An essential or infinite discontinuity occurs when the limit fails to exist because the function grows unboundedly or oscillates persistently, qualitatively worse than a finite jump discontinuity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Removable: } \lim_{x\to a}f(x) \text{ exists}, \neq f(a); \quad \text{Jump: } \lim_{x\to a^-}f \neq \lim_{x\to a^+}f$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Classification of Discontinuities</h3>
                <p>Symbolically diagnosing which discontinuity type a function exhibits at a given point requires systematically computing the left-hand limit, the right-hand limit, and the function's actual value at that point as three separate symbolic calculations, then comparing all three results against each other to determine which combination of matches and mismatches has occurred.</p>
                <p>This systematic three-way comparison is often automated in symbolic computation software by first checking whether both one-sided limits are finite, which rules out an essential discontinuity, and only then comparing the finite one-sided limits to each other and to the function value, a computationally efficient ordering that avoids unnecessary further calculation once an essential discontinuity is already ruled in or out.</p>
                <ul>
                    <li><strong>Three-Way Symbolic Comparison for Diagnosis: Diagnosing discontinuity type requires computing the left limit, right limit, and function value as three separate calculations, then comparing all three to determine the specific pattern of matches and mismatches.</li><li><strong>Efficient Ordering in Automated Diagnosis: Symbolic software first checks whether both one-sided limits are finite to rule out an essential discontinuity, only then comparing finite limits to the function value, avoiding unnecessary further calculation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Essential: } \lim_{x\to a^\pm}f(x) = \pm\infty \;\text{or does not exist in any finite sense}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Classification of Discontinuities</h3>
                <p>A poorly implemented compact transistor model can exhibit a jump discontinuity in its drain current derivative at the boundary between velocity-saturation and non-saturation regimes, a modeling artifact that, while the current itself may remain continuous, causes a visible kink in simulated I-V curves and can trigger convergence failures in circuit simulators that rely on derivative continuity for Newton-Raphson iteration.</p>
                <p>TCAD model validation explicitly screens for removable discontinuities in look-up-table-based device models, where interpolation between sparsely sampled bias points can accidentally produce a point where the interpolated limit disagrees with a directly measured data value at that exact bias condition, a removable discontinuity that model validation engineers fix by simply correcting the mismatched table entry.</p>
                <ul>
                    <li><strong>Derivative Jump Discontinuities in Compact Models: A jump discontinuity in drain current derivative at the velocity-saturation boundary causes a visible I-V kink and can trigger circuit simulator convergence failures relying on derivative continuity.</li><li><strong>Removable Discontinuities in Look-Up-Table Models: TCAD validation screens for removable discontinuities where table interpolation disagrees with a directly measured data point, fixed by correcting the mismatched table entry.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dI_{ds}}{dV_{ds}}\Big|_{V_{dsat}^-} \neq \frac{dI_{ds}}{dV_{ds}}\Big|_{V_{dsat}^+}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Continuity & Discontinuity Classifier Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying topological continuity, classification of discontinuities, IVT, and EVT conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Test Point x_0</span><span class="ctrl-val" id="calculuscontinuity_l2_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscontinuity_l2_c1" min="-3.0" max="3.0" step="0.1" value="0.0" oninput="document.getElementById('calculuscontinuity_l2_c1_val').innerText = this.value + ''; updateLab_calculuscontinuity_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Discontinuity Jump Size</span><span class="ctrl-val" id="calculuscontinuity_l2_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscontinuity_l2_c2" min="0.0" max="5.0" step="0.2" value="1.0" oninput="document.getElementById('calculuscontinuity_l2_c2_val').innerText = this.value + ''; updateLab_calculuscontinuity_2();">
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
                <div class="ro-label">Delta f at x_0</div>
                <div class="ro-val" id="calculuscontinuity_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Continuity Status</div>
                <div class="ro-val" id="calculuscontinuity_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l2_q1">
            <div class="quiz-q-text">Why is a jump discontinuity classified differently from a removable discontinuity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l2_q1', 0)">A) A jump discontinuity has both one-sided limits existing but disagreeing with each other, while a removable discontinuity has a single existing limit that fails to match the function value</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l2_q1', 1)">B) Jump and removable discontinuities are always mathematically identical with no distinguishing characteristic between them</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l2_q1', 2)">C) A removable discontinuity always involves both one-sided limits disagreeing, exactly like a jump discontinuity does</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l2_q1', 3)">D) Neither jump nor removable discontinuities ever involve any comparison between one-sided limits and function values</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l2_q2">
            <div class="quiz-q-text">Why do symbolic diagnosis routines first check whether both one-sided limits are finite before comparing them further?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l2_q2', 0)">A) Checking finiteness first rules out an essential discontinuity immediately, avoiding unnecessary further calculation once that more severe case is already ruled in or out</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l2_q2', 1)">B) One-sided limits in discontinuity diagnosis are never actually checked for finiteness during any symbolic computation process</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l2_q2', 2)">C) Essential discontinuities can only ever be diagnosed after first comparing the function value to both one-sided limits</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l2_q2', 3)">D) The order of checking finiteness versus comparing limit values has no actual effect on computational efficiency</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l2_q3">
            <div class="quiz-q-text">Why can a jump discontinuity in drain current derivative trigger circuit simulator convergence failures even when the current itself remains continuous?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l2_q3', 0)">A) Circuit simulators relying on Newton-Raphson iteration depend on derivative continuity, so a kink in the derivative at the velocity-saturation boundary causes convergence problems despite the current itself being continuous</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l2_q3', 1)">B) Circuit simulators never actually use any derivative information from a compact transistor model during iteration</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l2_q3', 2)">C) A continuous drain current always guarantees that its derivative is also continuous at every single bias point</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l2_q3', 3)">D) Derivative discontinuities in compact models have no actual relationship to circuit simulator convergence behavior</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Continuity Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in classification of discontinuities and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcconti2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: ALGEBRA AND COMPOSITION OF CONTINUOUS FUNCTIONS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Algebra and Composition of Continuous Functions (Tier 3)</div>
            <div class="level-subtitle">Sum, difference, product, quotient, and functional composition preserving continuity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Algebra and Composition of Continuous Functions</h3>
                <p>Sums, differences, products, and quotients of continuous functions remain continuous wherever the quotient's denominator is nonzero, a foundational algebraic closure property that follows directly from the limit laws, since the limit of a sum, product, or quotient of functions equals the corresponding operation applied to the individual limits, which is exactly what continuity requires.</p>
                <p>Composition of continuous functions preserves continuity as well, meaning that if an inner function is continuous at a point and an outer function is continuous at the inner function's value there, the composite function built by nesting them is itself continuous at that original point, a closure property essential for building complex continuous models from simple continuous building blocks.</p>
                <ul>
                    <li><strong>Algebraic Closure Under Sum, Product, and Quotient: Sums, products, and quotients of continuous functions remain continuous wherever defined, following directly from limit laws since each operation on limits matches the corresponding operation on function values.</li><li><strong>Composition Preserves Continuity: If an inner function is continuous at a point and an outer function is continuous at that point's image, the nested composite function is itself continuous there, enabling complex models from simple building blocks.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f,g \text{ continuous} \Rightarrow f\pm g,\; fg,\; f/g \;(g\neq 0) \text{ continuous}, \quad g\circ f \text{ continuous}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Algebra and Composition of Continuous Functions</h3>
                <p>Symbolically proving that a composite function is continuous at a given point requires a two-step verification, first confirming the inner function is continuous at the original point, then separately confirming the outer function is continuous at the value the inner function produces there, with both steps necessary since continuity of the composite cannot be inferred from only one of the two component checks.</p>
                <p>A common symbolic pitfall in verifying algebraic closure under quotients is forgetting to explicitly exclude points where the denominator vanishes, since the quotient of two continuous functions is only guaranteed continuous on the subset of the domain where the denominator is nonzero, making this domain restriction a mandatory part of any rigorous symbolic continuity argument for a quotient expression.</p>
                <ul>
                    <li><strong>Two-Step Verification for Composite Continuity: Proving a composite function is continuous requires separately confirming the inner function's continuity at the original point and the outer function's continuity at the resulting value, both steps mandatory.</li><li><strong>Mandatory Domain Exclusion for Quotient Continuity: A quotient of continuous functions is only guaranteed continuous where the denominator is nonzero, making explicit exclusion of zero-denominator points a mandatory part of any rigorous quotient continuity argument.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$g\circ f \text{ continuous at } a \iff f \text{ continuous at } a \;\text{and}\; g \text{ continuous at } f(a)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Algebra and Composition of Continuous Functions</h3>
                <p>A full compact transistor model is itself a composition of several continuous sub-models, mobility degradation as a function of gate field composed with velocity saturation as a function of drain field composed with channel charge as a function of gate voltage, and the algebraic closure property guarantees the overall model remains continuous provided each individual sub-model is itself continuous and properly connected at its own input and output boundaries.</p>
                <p>TCAD model builders exploit the quotient continuity restriction directly when writing series-resistance correction terms into a device model, deliberately structuring the correction as a continuous quotient with a denominator that is mathematically guaranteed nonzero across the entire physically valid bias range, avoiding exactly the domain-restriction pitfall that would otherwise introduce an unintended discontinuity into the overall composite model.</p>
                <ul>
                    <li><strong>Composite Continuity Across Chained Sub-Models: A full compact transistor model is a composition of mobility, velocity saturation, and channel charge sub-models, remaining continuous overall provided each sub-model is continuous and properly connected at its boundaries.</li><li><strong>Avoiding Quotient Discontinuity in Resistance Corrections: TCAD model builders structure series-resistance correction quotients with denominators mathematically guaranteed nonzero across the valid bias range, avoiding the domain-restriction pitfall that would introduce unintended discontinuity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{ds} = g(\mu(f(V_{gs})), v_{sat}(h(V_{ds})))$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Continuity & Discontinuity Classifier Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying topological continuity, classification of discontinuities, IVT, and EVT conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Test Point x_0</span><span class="ctrl-val" id="calculuscontinuity_l3_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscontinuity_l3_c1" min="-3.0" max="3.0" step="0.1" value="0.0" oninput="document.getElementById('calculuscontinuity_l3_c1_val').innerText = this.value + ''; updateLab_calculuscontinuity_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Discontinuity Jump Size</span><span class="ctrl-val" id="calculuscontinuity_l3_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscontinuity_l3_c2" min="0.0" max="5.0" step="0.2" value="1.0" oninput="document.getElementById('calculuscontinuity_l3_c2_val').innerText = this.value + ''; updateLab_calculuscontinuity_3();">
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
                <div class="ro-label">Delta f at x_0</div>
                <div class="ro-val" id="calculuscontinuity_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Continuity Status</div>
                <div class="ro-val" id="calculuscontinuity_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l3_q1">
            <div class="quiz-q-text">Why does composition of continuous functions preserve continuity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l3_q1', 0)">A) If an inner function is continuous at a point and an outer function is continuous at the inner function's resulting value, the nested composite function built from them is itself continuous at that original point</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l3_q1', 1)">B) Composing two continuous functions always produces a discontinuous result regardless of their individual continuity properties</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l3_q1', 2)">C) Continuity of a composite function can always be determined by checking only the outer function, never the inner one</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l3_q1', 3)">D) Composition of functions has no actual mathematical relationship to whether the resulting composite function is continuous</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l3_q2">
            <div class="quiz-q-text">Why must a rigorous continuity argument for a quotient of continuous functions explicitly exclude points where the denominator vanishes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l3_q2', 0)">A) The quotient of two continuous functions is only guaranteed continuous on the subset of the domain where the denominator is nonzero, making this exclusion a mandatory part of the argument</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l3_q2', 1)">B) Quotients of continuous functions are always continuous everywhere with no domain restriction ever required</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l3_q2', 2)">C) The denominator of a quotient expression never actually has any bearing on where the quotient itself is continuous</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l3_q2', 3)">D) Excluding zero-denominator points from a continuity argument is an optional stylistic choice rather than a mathematical necessity</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l3_q3">
            <div class="quiz-q-text">Why does the overall continuity of a full compact transistor model depend on each individual sub-model being continuous and properly connected?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l3_q3', 0)">A) The transistor model is itself a composition of mobility, velocity saturation, and channel charge sub-models, and the algebraic closure property guarantees overall continuity only if each sub-model is continuous and properly connected at its boundaries</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l3_q3', 1)">B) A compact transistor model's overall continuity is always completely independent of whether its individual sub-models are continuous</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l3_q3', 2)">C) Compact transistor models never actually involve composing multiple separate continuous sub-models together in any way</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l3_q3', 3)">D) The connection points between sub-models in a compact transistor model have no actual bearing on the overall model's continuity</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Continuity Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in algebra and composition of continuous functions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcconti3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: THE INTERMEDIATE VALUE THEOREM (IVT) AND ROOT FINDING (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">The Intermediate Value Theorem (IVT) and Root Finding (Tier 4)</div>
            <div class="level-subtitle">Guaranteed crossing of intermediate values on connected intervals and bisection algorithms.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of The Intermediate Value Theorem (IVT) and Root Finding</h3>
                <p>The Intermediate Value Theorem states that a continuous function on a closed interval must take on every value between its endpoint values somewhere within that interval, a direct consequence of continuity's defining property that a continuous function cannot skip over any value without actually passing through every value in between.</p>
                <p>This existence guarantee is purely qualitative, telling an engineer that a solution to a given equation exists somewhere within a bracketing interval without providing any information about where exactly that solution lies, making the theorem foundational but practically incomplete on its own without a companion numerical root-finding procedure.</p>
                <ul>
                    <li><strong>Continuity Guarantees No Value is Skipped: The IVT states a continuous function on a closed interval takes on every value between its endpoints, a direct consequence of continuity preventing the function from skipping over any intermediate value.</li><li><strong>Existence Without Location: The IVT guarantees qualitatively that a root exists within a bracketing interval but gives no quantitative information about its exact location, making it foundational yet practically incomplete without a numerical procedure.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f \text{ continuous on } [a,b], \; f(a) \lt y \lt f(b) \Rightarrow \exists c\in(a,b): f(c)=y$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Intermediate Value Theorem (IVT) and Root Finding</h3>
                <p>The bisection method operationalizes the IVT's existence guarantee into a concrete numerical procedure by repeatedly evaluating the continuous function at the midpoint of the current bracketing interval, checking the sign of that midpoint value against the two endpoint signs, and replacing whichever endpoint shares the midpoint's sign, a symbolic sign-tracking rule guaranteed correct precisely because the IVT ensures a root exists within whichever half is retained.</p>
                <p>This sign-tracking procedure halves the bracketing interval's width with each iteration, producing a guaranteed, quantifiable convergence rate entirely because the IVT's qualitative existence guarantee is re-applied at every single iteration to the newly halved interval, converting a purely existential theorem into a practically convergent numerical algorithm.</p>
                <ul>
                    <li><strong>Sign-Tracking Operationalizes the IVT: Bisection evaluates the function at the interval midpoint and replaces whichever endpoint shares the midpoint's sign, a rule guaranteed correct because the IVT ensures a root exists within the retained half.</li><li><strong>Repeated IVT Application Yields Guaranteed Convergence: Halving the interval each iteration produces a quantifiable convergence rate because the IVT's existence guarantee is re-applied at every iteration to the newly halved bracketing interval.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$c_n = \frac{a_n+b_n}{2}, \quad |b_n - a_n| = \frac{b_0-a_0}{2^n}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Intermediate Value Theorem (IVT) and Root Finding</h3>
                <p>SPICE circuit simulators rely directly on the IVT when solving for a transistor's operating point bias voltage, since the device current equation as a function of voltage is continuous and the simulator brackets the solution between a known too-low and too-high voltage guess, guaranteeing by the IVT that the actual operating voltage satisfying Kirchhoff's current law exists somewhere within that bracket before any numerical iteration even begins.</p>
                <p>TCAD process window characterization uses bisection-based root finding built on this same IVT guarantee to locate the exact anneal temperature at which a target dopant activation fraction is achieved, bracketing the search between a temperature known to under-activate and one known to over-activate the dopant, with the IVT guaranteeing the target temperature exists within that bracket before the bisection search even starts.</p>
                <ul>
                    <li><strong>IVT Guarantees Operating Point Existence in SPICE: SPICE simulators bracket a transistor's operating voltage between too-low and too-high guesses, with the IVT guaranteeing by continuity that the true Kirchhoff-satisfying voltage exists within that bracket.</li><li><strong>IVT-Guaranteed Bisection for Anneal Temperature Targeting: TCAD process characterization brackets anneal temperature between under- and over-activating values, with the IVT guaranteeing the target dopant-activation temperature exists within that bracket before bisection begins.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{device}(V) - I_{load}(V) = 0, \quad \text{bracketed by } [V_{low}, V_{high}]$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Continuity & Discontinuity Classifier Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying topological continuity, classification of discontinuities, IVT, and EVT conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Test Point x_0</span><span class="ctrl-val" id="calculuscontinuity_l4_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscontinuity_l4_c1" min="-3.0" max="3.0" step="0.1" value="0.0" oninput="document.getElementById('calculuscontinuity_l4_c1_val').innerText = this.value + ''; updateLab_calculuscontinuity_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Discontinuity Jump Size</span><span class="ctrl-val" id="calculuscontinuity_l4_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscontinuity_l4_c2" min="0.0" max="5.0" step="0.2" value="1.0" oninput="document.getElementById('calculuscontinuity_l4_c2_val').innerText = this.value + ''; updateLab_calculuscontinuity_4();">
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
                <div class="ro-label">Delta f at x_0</div>
                <div class="ro-val" id="calculuscontinuity_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Continuity Status</div>
                <div class="ro-val" id="calculuscontinuity_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l4_q1">
            <div class="quiz-q-text">Why does the Intermediate Value Theorem guarantee a continuous function cannot skip over any value between its endpoints?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l4_q1', 0)">A) This guarantee is a direct consequence of continuity's defining property that a continuous function must pass through every value in between rather than jumping past any of them</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l4_q1', 1)">B) The Intermediate Value Theorem only applies to functions that are discontinuous somewhere within the given interval</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l4_q1', 2)">C) A continuous function can always skip over certain intermediate values as long as its endpoint values are still reached</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l4_q1', 3)">D) The IVT has no actual mathematical relationship to the defining property of continuity established earlier in this masterclass</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l4_q2">
            <div class="quiz-q-text">Why does the bisection method's sign-tracking rule reliably converge to a root?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l4_q2', 0)">A) The IVT's existence guarantee is re-applied at every iteration to the newly halved bracketing interval, guaranteeing a root exists within whichever half is retained at each step</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l4_q2', 1)">B) The bisection method's sign-tracking rule has no actual mathematical justification and simply happens to work by coincidence</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l4_q2', 2)">C) Bisection always converges regardless of whether the function being searched is actually continuous on the bracketing interval</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l4_q2', 3)">D) The IVT only applies once at the very start of bisection and provides no guarantee for any subsequent halved interval</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l4_q3">
            <div class="quiz-q-text">Why does SPICE rely on the IVT when bracketing a transistor's operating point voltage between a too-low and too-high guess?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l4_q3', 0)">A) Because the device current equation is continuous, the IVT guarantees the true Kirchhoff-satisfying voltage exists somewhere within that bracket before any numerical iteration even begins</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l4_q3', 1)">B) SPICE circuit simulators never actually rely on any continuity-based theorem when solving for transistor operating points</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l4_q3', 2)">C) The Intermediate Value Theorem only applies to purely abstract mathematical functions, never to real circuit simulation equations</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l4_q3', 3)">D) Bracketing a voltage between a too-low and too-high guess provides no actual guarantee that a solution exists within that range</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Continuity Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the intermediate value theorem (ivt) and root finding and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcconti4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: THE EXTREME VALUE THEOREM (EVT) AND COMPACTNESS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">The Extreme Value Theorem (EVT) and Compactness (Tier 5)</div>
            <div class="level-subtitle">Guaranteed attainment of absolute maximum and minimum on closed, bounded intervals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of The Extreme Value Theorem (EVT) and Compactness</h3>
                <p>The Extreme Value Theorem guarantees that a continuous function on a closed, bounded interval must attain both an absolute maximum and an absolute minimum value somewhere within that interval, a guarantee that depends critically on the interval being compact, meaning both closed and bounded, since removing either property can cause a continuous function to approach but never actually reach an extreme value.</p>
                <p>This dependence on compactness is not a minor technicality but the theorem's entire logical foundation, since a continuous function on an open interval or an unbounded interval can increase or decrease without limit, or approach a supremum it never attains, demonstrating that continuity alone, without the compactness of the domain, is insufficient to guarantee extreme values exist.</p>
                <ul>
                    <li><strong>EVT Requires Both Closedness and Boundedness: The EVT guarantees a continuous function on a closed, bounded interval attains both maximum and minimum values, a guarantee that depends critically on compactness, since removing closedness or boundedness breaks it.</li><li><strong>Compactness as the Theorem's Logical Foundation: Continuity alone is insufficient to guarantee extreme values exist, since a continuous function on a non-compact domain can increase without limit or approach a value it never actually attains.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f \text{ continuous on compact } [a,b] \Rightarrow \exists x_{max},x_{min}\in[a,b]: f(x_{min})\le f(x)\le f(x_{max}) \;\forall x$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Extreme Value Theorem (EVT) and Compactness</h3>
                <p>Symbolically locating the extreme values guaranteed to exist by the EVT requires a systematic search combining two distinct candidate types, interior critical points where the derivative vanishes or fails to exist, found through the differentiation techniques established in earlier calculus masterclasses, and the two boundary endpoints of the compact interval itself, since the EVT does not restrict where within the interval the extreme value occurs.</p>
                <p>A rigorous symbolic extreme-value search therefore evaluates the function at every interior critical point and at both boundary endpoints, then compares all of these candidate values directly against each other, with the EVT guaranteeing that the largest and smallest values among this finite candidate set are indeed the true global maximum and minimum, a guarantee that would not hold without the theorem's compactness requirement.</p>
                <ul>
                    <li><strong>Two Candidate Types for Extreme Value Search: Locating EVT-guaranteed extreme values requires checking both interior critical points, where the derivative vanishes or fails to exist, and the two boundary endpoints of the compact interval.</li><li><strong>Finite Candidate Comparison Guaranteed Complete: Comparing function values at all critical points and both endpoints is guaranteed by the EVT to reveal the true global maximum and minimum, a guarantee that fails without the theorem's compactness requirement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Candidates: } \{x : f'(x)=0 \text{ or undefined}\} \cup \{a,b\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Extreme Value Theorem (EVT) and Compactness</h3>
                <p>Thermal stress analysis across a wafer during a rapid thermal anneal relies on the EVT to guarantee that the maximum stress value, the quantity that actually determines whether wafer warpage or cracking occurs, is achieved at some specific, findable location across the wafer's compact spatial domain, rather than merely approaching but never reaching some theoretical worst-case value.</p>
                <p>TCAD process window optimization exploits the EVT's compactness requirement explicitly by always defining process parameter search ranges as closed, bounded intervals, such as temperature between two hard physical limits, since an unbounded or open search range would forfeit the EVT's guarantee that an optimal process setting actually exists and is findable rather than merely approachable in the limit.</p>
                <ul>
                    <li><strong>EVT Guarantees a Findable Maximum Wafer Stress: Thermal stress analysis during rapid thermal anneal relies on the EVT to guarantee the maximum stress across the wafer's compact spatial domain is actually achieved at a findable location, not merely approached.</li><li><strong>Compact Search Ranges Preserve Optimization Guarantees: TCAD process optimization deliberately defines parameter search ranges as closed, bounded intervals, since an unbounded range would forfeit the EVT's guarantee that a findable optimal setting actually exists.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{max} = \max_{\mathbf{x}\in\text{wafer}} \sigma(\mathbf{x}), \quad \text{wafer domain compact}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Continuity & Discontinuity Classifier Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying topological continuity, classification of discontinuities, IVT, and EVT conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Test Point x_0</span><span class="ctrl-val" id="calculuscontinuity_l5_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscontinuity_l5_c1" min="-3.0" max="3.0" step="0.1" value="0.0" oninput="document.getElementById('calculuscontinuity_l5_c1_val').innerText = this.value + ''; updateLab_calculuscontinuity_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Discontinuity Jump Size</span><span class="ctrl-val" id="calculuscontinuity_l5_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscontinuity_l5_c2" min="0.0" max="5.0" step="0.2" value="1.0" oninput="document.getElementById('calculuscontinuity_l5_c2_val').innerText = this.value + ''; updateLab_calculuscontinuity_5();">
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
                <div class="ro-label">Delta f at x_0</div>
                <div class="ro-val" id="calculuscontinuity_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Continuity Status</div>
                <div class="ro-val" id="calculuscontinuity_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l5_q1">
            <div class="quiz-q-text">Why does the Extreme Value Theorem's guarantee depend critically on the domain being both closed and bounded?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l5_q1', 0)">A) Removing either closedness or boundedness can cause a continuous function to increase or decrease without limit, or approach a supremum it never actually attains</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l5_q1', 1)">B) The Extreme Value Theorem holds equally well on any domain regardless of whether that domain is closed, bounded, both, or neither</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l5_q1', 2)">C) Compactness, meaning closed and bounded together, has no actual bearing on whether extreme values are guaranteed to exist</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l5_q1', 3)">D) A continuous function on an open or unbounded interval always still attains both a maximum and minimum value somewhere</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l5_q2">
            <div class="quiz-q-text">Why must a symbolic extreme-value search check both interior critical points and the interval's boundary endpoints?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l5_q2', 0)">A) The EVT does not restrict where within the interval the extreme value occurs, so the true maximum or minimum could be at either an interior critical point or at one of the two boundary endpoints</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l5_q2', 1)">B) Extreme values guaranteed by the EVT can only ever occur at interior critical points, never at either boundary endpoint</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l5_q2', 2)">C) Boundary endpoints of a compact interval are always excluded entirely from any legitimate extreme-value search procedure</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l5_q2', 3)">D) Checking both candidate types is purely optional and has no actual bearing on correctly locating the true extreme values</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l5_q3">
            <div class="quiz-q-text">Why do TCAD process engineers deliberately define process parameter search ranges as closed, bounded intervals?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l5_q3', 0)">A) An unbounded or open search range would forfeit the EVT's guarantee that an optimal process setting actually exists and is findable rather than merely approachable in the limit</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l5_q3', 1)">B) Process parameter search ranges have no actual mathematical relationship to the Extreme Value Theorem or its compactness requirement</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l5_q3', 2)">C) Closed, bounded search ranges are chosen purely for convenience with no actual effect on optimization guarantees</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l5_q3', 3)">D) An open or unbounded search range would always still guarantee a findable optimal process setting just as reliably</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Continuity Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the extreme value theorem (evt) and compactness and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcconti5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: UNIFORM CONTINUITY AND LIPSCHITZ REGULARITY (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Uniform Continuity and Lipschitz Regularity (Tier 6)</div>
            <div class="level-subtitle">Global delta independent of location, Heine-Cantor theorem, and Lipschitz continuity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Uniform Continuity and Lipschitz Regularity</h3>
                <p>Uniform continuity strengthens ordinary pointwise continuity by requiring a single delta value to work simultaneously for every point in the domain for a given epsilon, rather than allowing delta to depend on which specific point is being examined, a stronger global regularity condition that not every continuous function satisfies even on its own natural domain.</p>
                <p>Lipschitz continuity strengthens uniform continuity even further by requiring the ratio of output change to input change to be bounded by a single fixed constant everywhere, meaning a Lipschitz function's rate of change can never exceed this constant anywhere in its domain, making Lipschitz regularity a strictly stronger, more restrictive condition than uniform continuity alone.</p>
                <ul>
                    <li><strong>Uniform Continuity Requires a Single Global Delta: Uniform continuity strengthens pointwise continuity by requiring one delta value to work for every point in the domain for a given epsilon, rather than allowing delta to depend on the specific point.</li><li><strong>Lipschitz Continuity as an Even Stronger Condition: Lipschitz continuity requires the output-to-input change ratio to be bounded everywhere by a single fixed constant, making it strictly stronger and more restrictive than uniform continuity alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Uniform: } \forall \epsilon,\exists \delta \;\text{(independent of } x\text{)}; \quad \text{Lipschitz: } |f(x)-f(y)|\le L|x-y|$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Uniform Continuity and Lipschitz Regularity</h3>
                <p>Symbolically proving Lipschitz continuity requires finding a single constant L such that the absolute value of the difference quotient, the output difference divided by the input difference, never exceeds L anywhere in the domain, a bound often established by showing the function's derivative itself is bounded, since the mean value theorem directly connects a bounded derivative to a bounded difference quotient.</p>
                <p>Functions that are continuous but not uniformly continuous, such as certain functions on unbounded domains whose rate of change itself grows without bound, symbolically fail this Lipschitz-style bounding precisely because no single constant can simultaneously bound the difference quotient across the entire domain, a symbolic distinction that separates merely continuous functions from the strictly more well-behaved uniformly continuous and Lipschitz classes.</p>
                <ul>
                    <li><strong>Mean Value Theorem Connects Bounded Derivative to Lipschitz: Proving Lipschitz continuity by finding a bounding constant L is often established by showing the derivative itself is bounded, since the mean value theorem directly connects bounded derivatives to bounded difference quotients.</li><li><strong>Unbounded Rate of Change Breaks Lipschitz Bounding: Functions whose rate of change grows without bound symbolically fail Lipschitz-style bounding because no single constant can bound the difference quotient across the entire domain.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$|f'(x)|\le L \;\forall x \Rightarrow |f(x)-f(y)|\le L|x-y| \quad \text{(Mean Value Theorem)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Uniform Continuity and Lipschitz Regularity</h3>
                <p>TCAD numerical mesh solvers rely on Lipschitz regularity of the material property functions, such as thermal conductivity as a function of temperature, to guarantee stable, bounded error propagation across mesh elements, since a Lipschitz bound on how rapidly conductivity can change directly caps how much numerical error introduced at one mesh node can amplify when propagated to neighboring nodes during iterative solving.</p>
                <p>Lithography overlay correction algorithms depend on uniform continuity of the distortion correction function across the entire reticle field, since a correction function that is merely pointwise continuous but not uniformly so could require an impractically small step size in some region of the field while tolerating a much larger step size elsewhere, a non-uniformity that uniform continuity's single global delta specifically rules out.</p>
                <ul>
                    <li><strong>Lipschitz Bounds Cap Mesh Solver Error Propagation: TCAD mesh solvers rely on Lipschitz regularity of material property functions to cap how much numerical error at one mesh node can amplify when propagated to neighboring nodes during iterative solving.</li><li><strong>Uniform Continuity Prevents Non-Uniform Correction Step Sizes: Lithography overlay correction functions depend on uniform continuity across the reticle field, since uniform continuity's single global delta rules out requiring impractically small steps in some regions versus others.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$|k(T_1)-k(T_2)| \le L_k|T_1-T_2|$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Continuity & Discontinuity Classifier Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying topological continuity, classification of discontinuities, IVT, and EVT conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Test Point x_0</span><span class="ctrl-val" id="calculuscontinuity_l6_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscontinuity_l6_c1" min="-3.0" max="3.0" step="0.1" value="0.0" oninput="document.getElementById('calculuscontinuity_l6_c1_val').innerText = this.value + ''; updateLab_calculuscontinuity_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Discontinuity Jump Size</span><span class="ctrl-val" id="calculuscontinuity_l6_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscontinuity_l6_c2" min="0.0" max="5.0" step="0.2" value="1.0" oninput="document.getElementById('calculuscontinuity_l6_c2_val').innerText = this.value + ''; updateLab_calculuscontinuity_6();">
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
                <div class="ro-label">Delta f at x_0</div>
                <div class="ro-val" id="calculuscontinuity_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Continuity Status</div>
                <div class="ro-val" id="calculuscontinuity_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l6_q1">
            <div class="quiz-q-text">Why is uniform continuity a strictly stronger condition than ordinary pointwise continuity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l6_q1', 0)">A) Uniform continuity requires a single delta value to work simultaneously for every point in the domain for a given epsilon, rather than allowing delta to depend on the specific point being examined</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l6_q1', 1)">B) Uniform continuity and pointwise continuity are always exactly equivalent conditions with no meaningful distinction between them</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l6_q1', 2)">C) Pointwise continuity requires a stronger, single global delta condition than uniform continuity does in every case</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l6_q1', 3)">D) A function satisfying pointwise continuity automatically satisfies uniform continuity under every possible circumstance</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l6_q2">
            <div class="quiz-q-text">Why does the mean value theorem connect a bounded derivative to Lipschitz continuity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l6_q2', 0)">A) The mean value theorem directly connects a bounded derivative to a bounded difference quotient, which is exactly the condition Lipschitz continuity requires to hold everywhere with a single constant</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l6_q2', 1)">B) The mean value theorem has no actual mathematical relationship to proving Lipschitz continuity of any function</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l6_q2', 2)">C) A bounded derivative never actually implies anything about the boundedness of a function's difference quotient</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l6_q2', 3)">D) Lipschitz continuity can only ever be established without any reference to the function's own derivative</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l6_q3">
            <div class="quiz-q-text">Why do TCAD numerical mesh solvers rely on Lipschitz regularity of material property functions like thermal conductivity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l6_q3', 0)">A) A Lipschitz bound on how rapidly conductivity can change directly caps how much numerical error introduced at one mesh node can amplify when propagated to neighboring nodes during iterative solving</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l6_q3', 1)">B) Material property functions like thermal conductivity never actually need any regularity property for numerical mesh solving</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l6_q3', 2)">C) Mesh solver error propagation has no actual relationship to how rapidly a material property function can change with temperature</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l6_q3', 3)">D) Lipschitz regularity only matters for abstract mathematical functions, never for real material property models in TCAD</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Continuity Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in uniform continuity and lipschitz regularity and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcconti6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: CONTINUITY CONSTRAINTS IN NANOSHEET INTERFACE PHYSICS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Continuity Constraints in Nanosheet Interface Physics (Tier 7)</div>
            <div class="level-subtitle">Enforcing potential and displacement field continuity across dielectric boundaries.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Continuity Constraints in Nanosheet Interface Physics</h3>
                <p>Gate-all-around nanosheet transistors require electrostatic potential and electric displacement field continuity to be enforced simultaneously at every semiconductor-dielectric interface surrounding the thin nanosheet channel, a physical boundary condition that is itself a direct application of the threefold continuity criterion established at the start of this masterclass, now enforced not at a single point but along an entire interface surface.</p>
                <p>What makes nanosheet interface continuity foundationally more demanding than the single-point continuity examples from earlier levels is that the nanosheet's extreme thinness means even a small discontinuity in displacement field at the interface translates into a disproportionately large error in the simulated channel charge, since the thin channel has comparatively little volume over which any interface discontinuity's effect can be averaged out.</p>
                <ul>
                    <li><strong>Interface Continuity as a Surface-Wide Application: Nanosheet transistors require potential and displacement field continuity enforced along the entire semiconductor-dielectric interface surface, a direct extension of the threefold continuity criterion from a single point to a full surface.</li><li><strong>Thinness Amplifies Discontinuity Sensitivity: The nanosheet's extreme thinness means even a small interface displacement field discontinuity translates into a disproportionately large channel charge error, since there is little channel volume to average the discontinuity's effect over.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\phi_1 = \phi_2, \quad \epsilon_1 E_{1\perp} = \epsilon_2 E_{2\perp} \quad \text{at semiconductor-dielectric interface}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Continuity Constraints in Nanosheet Interface Physics</h3>
                <p>Symbolically enforcing these nanosheet interface continuity conditions within a TCAD device simulator requires formulating the boundary condition as a coupled system matching potential values and scaled normal field derivatives across the interface mesh, a system whose uniform continuity across the entire interface, not merely at isolated sample points, is essential for the simulator's mesh refinement algorithm to converge reliably regardless of local mesh density.</p>
                <p>This simulator-level requirement for uniform rather than merely pointwise continuity directly connects back to the Lipschitz regularity concepts from the prior level, since a Lipschitz bound on how rapidly the interface charge density can vary along the nanosheet surface is exactly what allows the simulator's adaptive mesh refinement to guarantee bounded error regardless of where along the channel the mesh happens to be coarser or finer.</p>
                <ul>
                    <li><strong>Coupled Boundary System for Interface Enforcement: Enforcing nanosheet interface continuity in TCAD requires a coupled system matching potential and scaled normal field derivatives across the interface mesh, with uniform continuity across the whole interface essential for solver convergence.</li><li><strong>Lipschitz Regularity Enables Reliable Mesh Refinement: A Lipschitz bound on how rapidly interface charge density varies along the nanosheet surface is exactly what allows adaptive mesh refinement to guarantee bounded error regardless of local mesh density.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sup_{\text{interface}} \left|\frac{\partial \rho_{int}}{\partial s}\right| \le L_\rho$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Continuity Constraints in Nanosheet Interface Physics</h3>
                <p>Foundry nanosheet process integration teams validate interface continuity directly through cross-sectional TEM-correlated TCAD calibration, confirming that the simulated potential and displacement field actually satisfy the required continuity conditions at the real, physically measured interface roughness profile rather than only at the idealized smooth interface assumed during initial model development.</p>
                <p>This closing-level validation synthesizes every continuity concept covered throughout this masterclass, since confirming nanosheet interface continuity in a real fabricated device requires checking the threefold pointwise criterion at the interface, classifying any residual discontinuity found through TEM correlation, verifying algebraic continuity of the composed potential and field sub-models, and confirming uniform, Lipschitz-bounded behavior across the entire gate-all-around interface surface simultaneously.</p>
                <ul>
                    <li><strong>TEM-Correlated Validation of Real Interface Continuity: Foundry teams validate that simulated potential and displacement field satisfy continuity conditions at the real, measured interface roughness profile, not merely the idealized smooth interface from initial model development.</li><li><strong>Synthesis of Every Continuity Concept at the Interface: Validating real nanosheet interface continuity requires the threefold pointwise criterion, discontinuity classification, algebraic composition continuity, and uniform Lipschitz-bounded behavior all checked simultaneously across the gate-all-around surface.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\left|\phi_{sim}(\mathbf{s}) - \phi_{TEM}(\mathbf{s})\right| \lt \epsilon_{tol} \quad \forall \mathbf{s} \in \text{interface}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Continuity & Discontinuity Classifier Lab</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying topological continuity, classification of discontinuities, IVT, and EVT conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Test Point x_0</span><span class="ctrl-val" id="calculuscontinuity_l7_c1_val">0.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscontinuity_l7_c1" min="-3.0" max="3.0" step="0.1" value="0.0" oninput="document.getElementById('calculuscontinuity_l7_c1_val').innerText = this.value + ''; updateLab_calculuscontinuity_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Discontinuity Jump Size</span><span class="ctrl-val" id="calculuscontinuity_l7_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculuscontinuity_l7_c2" min="0.0" max="5.0" step="0.2" value="1.0" oninput="document.getElementById('calculuscontinuity_l7_c2_val').innerText = this.value + ''; updateLab_calculuscontinuity_7();">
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
                <div class="ro-label">Delta f at x_0</div>
                <div class="ro-val" id="calculuscontinuity_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Continuity Status</div>
                <div class="ro-val" id="calculuscontinuity_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l7_q1">
            <div class="quiz-q-text">Why is nanosheet interface continuity considered a direct extension of the threefold continuity criterion to an entire surface?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l7_q1', 0)">A) Electrostatic potential and displacement field continuity must be enforced simultaneously along the entire semiconductor-dielectric interface surface, directly applying the threefold criterion not at a single point but across a full surface</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l7_q1', 1)">B) Nanosheet interface continuity has no actual mathematical relationship to the threefold continuity criterion established earlier in this masterclass</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l7_q1', 2)">C) Interface continuity in nanosheet transistors only ever needs to be checked at a single isolated point, never along an entire surface</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l7_q1', 3)">D) The threefold continuity criterion from the first level of this masterclass is entirely inapplicable to any device physics application</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l7_q2">
            <div class="quiz-q-text">Why is a Lipschitz bound on interface charge density variation essential for reliable TCAD mesh refinement?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l7_q2', 0)">A) A Lipschitz bound on how rapidly interface charge density can vary along the nanosheet surface allows adaptive mesh refinement to guarantee bounded error regardless of local mesh density</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l7_q2', 1)">B) Interface charge density variation has no actual relationship to how reliably a TCAD simulator's mesh refinement can converge</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l7_q2', 2)">C) Lipschitz regularity concepts from uniform continuity have no actual connection to nanosheet interface simulation requirements</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l7_q2', 3)">D) Mesh refinement in TCAD simulators never actually depends on any regularity property of the interface charge density function</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculuscontinuity_l7_q3">
            <div class="quiz-q-text">Why does validating real nanosheet interface continuity require synthesizing every continuity concept covered throughout this masterclass?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l7_q3', 0)">A) Confirming interface continuity in a fabricated device requires the threefold pointwise criterion, discontinuity classification, algebraic composition continuity, and uniform Lipschitz-bounded behavior all checked simultaneously</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l7_q3', 1)">B) Validating nanosheet interface continuity only ever requires checking a single isolated continuity concept, never multiple concepts together</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l7_q3', 2)">C) TEM-correlated TCAD calibration has no actual relationship to any of the continuity concepts covered earlier in this masterclass</button><button class="quiz-option" onclick="checkQuiz('calculuscontinuity_l7_q3', 3)">D) Real fabricated nanosheet devices never actually exhibit any residual discontinuity that would require careful classification</button>
            </div>
            <div class="quiz-explanation" id="exp-calculuscontinuity_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Continuity Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in continuity constraints in nanosheet interface physics and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcconti7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Continuous Manifolds & Topology</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-CONTINUITY-L1-00000000-VERIFIED</div>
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
    "calculuscontinuity_l1_q1": {
        "correct": 0,
        "exp": "Because a function can have a well-defined value at a point and a well-defined limit there that simply disagree with each other, the third condition requiring these two to match is specifically necessary to rule out this independent failure mode."
    },
    "calculuscontinuity_l1_q2": {
        "correct": 0,
        "exp": "Because continuity requires that no matter how tightly the output is constrained by any chosen epsilon, a correspondingly tight delta bound on the input can always be found, the epsilon-delta formulation must hold for every possible epsilon, not just one specific case."
    },
    "calculuscontinuity_l1_q3": {
        "correct": 0,
        "exp": "Because a circuit simulator's convergence algorithm relies on the simulated current actually being continuous across model regime transitions, TCAD engineers numerically verify this continuity, a direct quantitative check of the threefold criterion at every critical bias point."
    },
    "calculuscontinuity_l2_q1": {
        "correct": 0,
        "exp": "Because a jump discontinuity is characterized by both one-sided limits existing but disagreeing with each other, while a removable discontinuity involves a single existing limit that simply fails to match the function's actual value, these are distinct failure patterns within the threefold criterion."
    },
    "calculuscontinuity_l2_q2": {
        "correct": 0,
        "exp": "Because checking whether both one-sided limits are finite first immediately rules out an essential discontinuity, this ordering avoids unnecessary further calculation comparing limits to function values once the more severe essential case is already resolved."
    },
    "calculuscontinuity_l2_q3": {
        "correct": 0,
        "exp": "Because circuit simulators using Newton-Raphson iteration rely on derivative continuity for convergence, a jump discontinuity in the drain current's derivative at a regime boundary can trigger convergence failures even though the underlying current function itself remains continuous."
    },
    "calculuscontinuity_l3_q1": {
        "correct": 0,
        "exp": "Because continuity of the inner function at the original point combined with continuity of the outer function at the inner function's resulting value together guarantee the nested composite is continuous at that original point, composition preserves continuity when both component checks succeed."
    },
    "calculuscontinuity_l3_q2": {
        "correct": 0,
        "exp": "Because the quotient of two continuous functions is mathematically only guaranteed continuous where the denominator is nonzero, failing to explicitly exclude zero-denominator points makes the continuity argument for a quotient expression incomplete and not rigorous."
    },
    "calculuscontinuity_l3_q3": {
        "correct": 0,
        "exp": "Because the full transistor model is built as a composition of separate continuous sub-models, the algebraic closure property for composition only guarantees the overall model remains continuous when each individual sub-model is itself continuous and properly connected at its boundaries."
    },
    "calculuscontinuity_l4_q1": {
        "correct": 0,
        "exp": "Because continuity's defining property requires a function to pass through every intermediate value rather than skipping any of them, the IVT's guarantee that a continuous function takes on every value between its endpoints is a direct consequence of this continuity property."
    },
    "calculuscontinuity_l4_q2": {
        "correct": 0,
        "exp": "Because the IVT's existence guarantee is re-applied at every single bisection iteration to the newly halved interval, this repeated application ensures a root always exists within whichever half is retained, converting the existential theorem into a convergent numerical algorithm."
    },
    "calculuscontinuity_l4_q3": {
        "correct": 0,
        "exp": "Because the device current equation as a function of voltage is continuous, the IVT guarantees that the true operating voltage satisfying Kirchhoff's current law exists somewhere within the too-low-to-too-high bracket, a guarantee established before any numerical iteration begins."
    },
    "calculuscontinuity_l5_q1": {
        "correct": 0,
        "exp": "Because removing either closedness or boundedness from the domain can allow a continuous function to increase without limit or approach but never reach a supremum value, the EVT's guarantee of attained extreme values depends critically on compactness, both properties together."
    },
    "calculuscontinuity_l5_q2": {
        "correct": 0,
        "exp": "Because the EVT does not restrict where within the interval the guaranteed extreme value actually occurs, a rigorous search must check both interior critical points and the two boundary endpoints, comparing all candidates to correctly identify the true global maximum and minimum."
    },
    "calculuscontinuity_l5_q3": {
        "correct": 0,
        "exp": "Because an unbounded or open search range would forfeit the EVT's guarantee that an optimal process setting actually exists and is findable within the range, TCAD process engineers deliberately define search ranges as closed, bounded intervals to preserve this guarantee."
    },
    "calculuscontinuity_l6_q1": {
        "correct": 0,
        "exp": "Because uniform continuity requires finding one single delta value that works for every point in the domain for a given epsilon, rather than allowing a different delta for each point as pointwise continuity permits, uniform continuity is a strictly stronger global regularity condition."
    },
    "calculuscontinuity_l6_q2": {
        "correct": 0,
        "exp": "Because the mean value theorem directly connects a bounded derivative to a bounded difference quotient, showing a function's derivative is bounded by some constant L is exactly what establishes that same constant as a valid Lipschitz bound for the function."
    },
    "calculuscontinuity_l6_q3": {
        "correct": 0,
        "exp": "Because a Lipschitz bound on how rapidly a material property like thermal conductivity can change directly caps how much numerical error at one mesh node can amplify when propagated to neighboring nodes, TCAD mesh solvers rely on this regularity for stable, bounded error propagation."
    },
    "calculuscontinuity_l7_q1": {
        "correct": 0,
        "exp": "Because nanosheet transistors require potential and displacement field continuity enforced simultaneously along the entire interface surface rather than at a single point, this is a direct extension of the threefold continuity criterion from a single-point application to a full surface-wide one."
    },
    "calculuscontinuity_l7_q2": {
        "correct": 0,
        "exp": "Because a Lipschitz bound caps how rapidly interface charge density can vary along the nanosheet surface, this bound is exactly what allows adaptive mesh refinement to guarantee bounded simulation error regardless of where along the channel the mesh happens to be coarser or finer."
    },
    "calculuscontinuity_l7_q3": {
        "correct": 0,
        "exp": "Because confirming interface continuity in a real fabricated device requires checking the threefold pointwise criterion, classifying any residual discontinuity found via TEM correlation, verifying composed sub-model continuity, and confirming uniform Lipschitz-bounded behavior all at once, this validation synthesizes every continuity concept from the masterclass."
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
        "title": "Continuity Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the threefold criterion for pointwise continuity and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Continuity Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in classification of discontinuities and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Continuity Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in algebra and composition of continuous functions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Continuity Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the intermediate value theorem (ivt) and root finding and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Continuity Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the extreme value theorem (evt) and compactness and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Continuity Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in uniform continuity and lipschitz regularity and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Continuity Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in continuity constraints in nanosheet interface physics and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcconti' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-CONTINUITY-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculuscontinuity_1() {

                var v1 = parseFloat(document.getElementById('calculuscontinuity_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculuscontinuity_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculuscontinuity_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculuscontinuity_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculuscontinuity_2() {

                var v1 = parseFloat(document.getElementById('calculuscontinuity_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculuscontinuity_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculuscontinuity_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculuscontinuity_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculuscontinuity_3() {

                var v1 = parseFloat(document.getElementById('calculuscontinuity_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculuscontinuity_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculuscontinuity_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculuscontinuity_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculuscontinuity_4() {

                var v1 = parseFloat(document.getElementById('calculuscontinuity_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculuscontinuity_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculuscontinuity_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculuscontinuity_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculuscontinuity_5() {

                var v1 = parseFloat(document.getElementById('calculuscontinuity_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculuscontinuity_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculuscontinuity_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculuscontinuity_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculuscontinuity_6() {

                var v1 = parseFloat(document.getElementById('calculuscontinuity_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculuscontinuity_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculuscontinuity_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculuscontinuity_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculuscontinuity_7() {

                var v1 = parseFloat(document.getElementById('calculuscontinuity_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculuscontinuity_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculuscontinuity_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculuscontinuity_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculuscontinuity_1();
    updateLab_calculuscontinuity_2();
    updateLab_calculuscontinuity_3();
    updateLab_calculuscontinuity_4();
    updateLab_calculuscontinuity_5();
    updateLab_calculuscontinuity_6();
    updateLab_calculuscontinuity_7();
    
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
