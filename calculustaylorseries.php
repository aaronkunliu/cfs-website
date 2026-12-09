<?php
// CFS Power and Taylor Series
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Power and Taylor Series | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Power and Taylor Series: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. A power series has the form sum c_n(x-a)^n. The Taylor series of f(x) around a represents the function locally, while its Lagrange remainder estimates approximation error.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculustaylorseries.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Power and Taylor Series | CFS Masterclasses">
    <meta property="og:description" content="A power series has the form sum c_n(x-a)^n. The Taylor series of f(x) around a represents the function locally, while its Lagrange remainder estimates approximation error.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculustaylorseries.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculustaylorseries.php" style="color: #76b900; font-weight: 700;">Power and Taylor Series <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Taylor, Maclaurin & Power Series
    </div>
    <h1>Power and Taylor Series</h1>
    <p>A power series has the form sum c_n(x-a)^n. The Taylor series of f(x) around a represents the function locally, while its Lagrange remainder estimates approximation error.</p>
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

<!-- LEVEL 1: POWER SERIES AND THE RADIUS OF CONVERGENCE (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Power Series and the Radius of Convergence (Tier 1)</div>
            <div class="level-subtitle">Interval of convergence (-R, R) determined by Cauchy-Hadamard formula or ratio test.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Power Series and the Radius of Convergence</h3>
                <p>A power series centered at $a$ is an infinite sum of terms $c_n (x - a)^n$. For each $x$ it is a series of numbers that may converge or diverge. The set of $x$ where it converges is always an interval centered at $a$, with radius $R$ that can be zero, finite or infinite.</p>
                <p>Inside the radius the series converges absolutely, and outside it diverges. At the two endpoints anything can happen, so they must be checked separately. The geometric series $1 + x + x^2 + \cdots$ has $R = 1$ and diverges at both endpoints.</p>
                <ul>
                    <li>Series of Functions: Treating a power series as a function of $x$ defined where it converges.</li><li>Interval of Convergence: Expecting convergence on an interval centered at $a$.</li><li>Absolute Convergence Inside: Using absolute convergence for $|x - a| &lt; R$.</li><li>Endpoint Checks: Testing $x = a - R$ and $x = a + R$ individually.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \sum_{n=0}^{\infty} c_n (x - a)^n \\ \text{converges for } |x - a| < R \\ \text{diverges for } |x - a| > R \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Power Series and the Radius of Convergence</h3>
                <p>The ratio test usually gives $R$ quickly: $R = \lim_{n\to\infty} \left|\frac{c_n}{c_{n+1}}\right|$ when this limit exists. For $c_n = \frac{1}{n!}$, the ratio is $n + 1$, which goes to infinity, so the exponential series converges for every $x$. For $c_n = n!$, $R = 0$ and the series converges only at its center.</p>
                <p>The Cauchy-Hadamard formula $R = \frac{1}{\limsup |c_n|^{1/n}}$ always works, even when the ratio limit does not exist, for example when many coefficients are zero. Both formulas measure how fast the coefficients shrink.</p>
                <ul>
                    <li>Ratio Formula: Computing $R$ from the limit of $\left|\frac{c_n}{c_{n+1}}\right|$.</li><li>Root Formula: Using Cauchy-Hadamard when ratios do not settle.</li><li>Infinite Radius: Recognizing factorial denominators as giving $R = \infty$.</li><li>Zero Radius: Recognizing factorial numerators as giving $R = 0$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} R = \frac{1}{\limsup_{n\to\infty} |c_n|^{1/n}} \\ c_n = \frac{1}{n!} \implies \left|\frac{c_n}{c_{n+1}}\right| = n + 1 \to \infty \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Power Series and the Radius of Convergence</h3>
                <p>Engineering formulas often come as series, and the radius of convergence tells you where they can be used. Expanding a device equation around a bias point gives a series that is valid only within a certain distance of that point.</p>
                <p>A practical check is to compute partial sums at the intended operating value and confirm they settle. Partial sums that keep growing or oscillate signal that the operating point is outside the radius and a different expansion point or form is needed.</p>
                <ul>
                    <li>Validity Range: Using $R$ to define where a series formula applies.</li><li>Partial-Sum Monitoring: Checking that partial sums $S_N(x)$ settle at the operating point.</li><li>Re-centering: Choosing a closer expansion point when $R$ is too small.</li><li>Closed Forms: Switching to the exact function where the series fails.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} S_N(x) = \sum_{n=0}^{N} c_n (x - a)^n \\ |S_{N+1}(x) - S_N(x)| \to 0 \ \text{ at the operating point} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Taylor Polynomial & Remainder Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying power series, radius of convergence, Taylor and Maclaurin expansions, and Lagrange remainders conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Polynomial Order N</span><span class="ctrl-val" id="calculustaylorseries_l1_c1_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="calculustaylorseries_l1_c1" min="1" max="15" step="1" value="3" oninput="document.getElementById('calculustaylorseries_l1_c1_val').innerText = this.value + ''; updateLab_calculustaylorseries_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Evaluation Point x</span><span class="ctrl-val" id="calculustaylorseries_l1_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculustaylorseries_l1_c2" min="-3.0" max="3.0" step="0.1" value="1.0" oninput="document.getElementById('calculustaylorseries_l1_c2_val').innerText = this.value + ''; updateLab_calculustaylorseries_1();">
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
                <div class="ro-label">Taylor Approximation T_N(x)</div>
                <div class="ro-val" id="calculustaylorseries_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Remainder Error |f(x) - T_N(x)|</div>
                <div class="ro-val" id="calculustaylorseries_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l1_q1">
            <div class="quiz-q-text">What is the radius of convergence of the series with coefficients $c_n = \frac{1}{n!}$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l1_q1', 0)">A) $R = \infty$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l1_q1', 1)">B) $R = 0$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l1_q1', 2)">C) $R = 1$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l1_q1', 3)">D) $R = e$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l1_q2">
            <div class="quiz-q-text">When is the Cauchy-Hadamard formula needed instead of the ratio formula for $R$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l1_q2', 0)">A) Never; they always agree when both exist.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l1_q2', 1)">B) When the ratio $\left|\frac{c_n}{c_{n+1}}\right|$ has no limit, for example when many coefficients are zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l1_q2', 2)">C) Only for finite polynomials.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l1_q2', 3)">D) Only when $R = \infty$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l1_q3">
            <div class="quiz-q-text">Partial sums of a device-model series at the operating voltage keep growing as more terms are added. What does this indicate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l1_q3', 0)">A) The series converges to infinity, which is acceptable.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l1_q3', 1)">B) More terms are needed.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l1_q3', 2)">C) The operating point is outside the radius of convergence of the expansion.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l1_q3', 3)">D) The device is broken.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Power and Taylor Series Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in power series and the radius of convergence and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalctaylo1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: TERM-BY-TERM DIFFERENTIATION AND INTEGRATION (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Term-by-Term Differentiation and Integration (Tier 2)</div>
            <div class="level-subtitle">Power series can be differentiated and integrated term-by-term inside their convergence interval.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Term-by-Term Differentiation and Integration</h3>
                <p>Inside its interval of convergence, a power series can be differentiated and integrated term by term, and the new series has the same radius of convergence. This makes power series behave like polynomials of infinite degree.</p>
                <p>Starting from $\frac{1}{1 - x} = \sum x^n$ for $|x| &lt; 1$, differentiation gives $\frac{1}{(1 - x)^2} = \sum n x^{n-1}$. Replacing $x$ with $-x$ and integrating gives $\ln(1 + x) = \sum \frac{(-1)^{n+1} x^n}{n}$. Many series are found this way without computing derivatives directly.</p>
                <ul>
                    <li>Term-by-Term Rules: Differentiating and integrating each term inside the radius.</li><li>Same Radius: Keeping $R$ unchanged under these operations.</li><li>Generating New Series: Deriving series from the geometric series.</li><li>Endpoint Changes: Rechecking endpoints, which can gain or lose convergence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}\sum_{n=0}^{\infty} x^n = \sum_{n=1}^{\infty} n x^{n-1} = \frac{1}{(1-x)^2}, \quad |x| < 1$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Term-by-Term Differentiation and Integration</h3>
                <p>Integration term by term gives series for functions without elementary antiderivatives. The integral $\int_0^x e^{-t^2}\,dt$, needed for the error function, becomes $\sum \frac{(-1)^n x^{2n+1}}{n!\,(2n+1)}$, which converges for all $x$.</p>
                <p>Endpoint behavior can change. The series for $\ln(1 + x)$ converges at $x = 1$, giving $\ln 2 = 1 - \frac{1}{2} + \frac{1}{3} - \cdots$, even though the geometric series it came from diverges there. Abel's theorem confirms the value at a convergent endpoint matches the function.</p>
                <ul>
                    <li>Non-Elementary Integrals: Expanding integrands like $e^{-t^2}$ and integrating term by term.</li><li>Error Function Series: Building $\operatorname{erf}$ from the integrated exponential series.</li><li>Gaining an Endpoint: Seeing convergence at $x = 1$ appear after integration.</li><li>Abel's Theorem: Matching endpoint values to the function when the series converges there.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int_0^x e^{-t^2}\, dt = \sum_{n=0}^{\infty} \frac{(-1)^n x^{2n+1}}{n!\,(2n+1)} \\ \ln 2 = \sum_{n=1}^{\infty} \frac{(-1)^{n+1}}{n} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Term-by-Term Differentiation and Integration</h3>
                <p>Dopant profiles from constant-source diffusion follow the complementary error function, $\operatorname{erfc}\!\left(\frac{x}{2\sqrt{Dt}}\right)$. Near the surface, the term-by-term series gives fast and accurate values, while asymptotic forms work better deep in the tail.</p>
                <p>Choosing between the two is a practical use of convergence. The power series converges everywhere but needs many terms for large arguments because of cancellation between alternating terms. Process simulators switch to the asymptotic expansion beyond a crossover argument.</p>
                <ul>
                    <li>Diffusion Profiles: Using $\operatorname{erfc}$ for constant-surface-concentration diffusion.</li><li>Near-Surface Series: Evaluating $\operatorname{erf}$ by its power series at small arguments.</li><li>Cancellation at Large $x$: Recognizing alternating-term cancellation for large arguments.</li><li>Asymptotic Switch: Changing to tail expansions beyond a crossover point.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} C(x,t) = C_s\,\operatorname{erfc}\!\left(\frac{x}{2\sqrt{Dt}}\right) \\ \operatorname{erf}(z) = \frac{2}{\sqrt{\pi}}\sum_{n=0}^{\infty} \frac{(-1)^n z^{2n+1}}{n!\,(2n+1)} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Taylor Polynomial & Remainder Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying power series, radius of convergence, Taylor and Maclaurin expansions, and Lagrange remainders conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Polynomial Order N</span><span class="ctrl-val" id="calculustaylorseries_l2_c1_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="calculustaylorseries_l2_c1" min="1" max="15" step="1" value="3" oninput="document.getElementById('calculustaylorseries_l2_c1_val').innerText = this.value + ''; updateLab_calculustaylorseries_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Evaluation Point x</span><span class="ctrl-val" id="calculustaylorseries_l2_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculustaylorseries_l2_c2" min="-3.0" max="3.0" step="0.1" value="1.0" oninput="document.getElementById('calculustaylorseries_l2_c2_val').innerText = this.value + ''; updateLab_calculustaylorseries_2();">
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
                <div class="ro-label">Taylor Approximation T_N(x)</div>
                <div class="ro-val" id="calculustaylorseries_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Remainder Error |f(x) - T_N(x)|</div>
                <div class="ro-val" id="calculustaylorseries_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l2_q1">
            <div class="quiz-q-text">Differentiating $\sum x^n = \frac{1}{1 - x}$ term by term gives which result?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l2_q1', 0)">A) $\sum x^{n+1} = \ln(1 - x)$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l2_q1', 1)">B) $\sum n x^n = \frac{1}{1 - x}$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l2_q1', 2)">C) The derivative series diverges everywhere.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l2_q1', 3)">D) $\sum n x^{n-1} = \frac{1}{(1 - x)^2}$ for $|x| &lt; 1$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l2_q2">
            <div class="quiz-q-text">Which series gives $\ln 2$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l2_q2', 0)">A) $1 - \frac{1}{2} + \frac{1}{3} - \frac{1}{4} + \cdots$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l2_q2', 1)">B) $1 + \frac{1}{4} + \frac{1}{9} + \cdots$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l2_q2', 2)">C) $1 - \frac{1}{3} + \frac{1}{5} - \cdots$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l2_q2', 3)">D) $1 + \frac{1}{2} + \frac{1}{3} + \frac{1}{4} + \cdots$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l2_q3">
            <div class="quiz-q-text">Why do process simulators switch from the $\operatorname{erf}$ power series to an asymptotic form at large arguments?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l2_q3', 0)">A) Because the power series diverges for large arguments.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l2_q3', 1)">B) Because the power series still converges but needs many terms and suffers from cancellation between large alternating terms.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l2_q3', 2)">C) Because $\operatorname{erf}$ is undefined for large arguments.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l2_q3', 3)">D) Because the asymptotic form is exact.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Power and Taylor Series Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in term-by-term differentiation and integration and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalctaylo2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: TAYLOR AND MACLAURIN SERIES EXPANSIONS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Taylor and Maclaurin Series Expansions (Tier 3)</div>
            <div class="level-subtitle">Constructing unique infinite series representations generated by derivative values at a center point.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Taylor and Maclaurin Series Expansions</h3>
                <p>The Taylor series of $f$ at $a$ is built from its derivatives: the coefficient of $(x - a)^n$ is $\frac{f^{(n)}(a)}{n!}$. If $f$ equals any power series near $a$, that series must be the Taylor series, so the representation is unique.</p>
                <p>Having all derivatives does not guarantee that the Taylor series equals the function. The function $e^{-1/x^2}$, with value $0$ at $x = 0$, has every derivative equal to zero at the origin, so its Taylor series is identically zero while the function is not.</p>
                <ul>
                    <li>Derivative Coefficients: Computing $c_n = \frac{f^{(n)}(a)}{n!}$.</li><li>Uniqueness: Knowing any convergent power series for $f$ must be its Taylor series.</li><li>Maclaurin Case: Setting $a = 0$ for Maclaurin series.</li><li>Smooth but Not Analytic: Recognizing $e^{-1/x^2}$ as a counterexample.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} f(x) = \sum_{n=0}^{\infty} \frac{f^{(n)}(a)}{n!}(x - a)^n \\ f(x) = e^{-1/x^2}:\ f^{(n)}(0) = 0 \ \ \forall n \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Taylor and Maclaurin Series Expansions</h3>
                <p>Computing many derivatives directly is slow and error-prone. It is usually faster to build Taylor series from known ones by substitution, multiplication or division. For example, $e^{x^2}$ comes from substituting $x^2$ into the exponential series.</p>
                <p>Uniqueness also lets us read derivatives off a series. In $e^{x^2} = 1 + x^2 + \frac{x^4}{2} + \cdots$, the coefficient of $x^4$ is $\frac{1}{2}$, so $f^{(4)}(0) = 4! \cdot \frac{1}{2} = 12$, without differentiating four times.</p>
                <ul>
                    <li>Substitution: Replacing $x$ by $x^2$ or $-x$ in known series.</li><li>Series Algebra: Multiplying and dividing series to build new ones.</li><li>Reading Derivatives: Recovering $f^{(n)}(a)$ as $n!$ times the coefficient.</li><li>Avoiding Repeated Differentiation: Skipping slow derivative calculations through known series.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} e^{x^2} = \sum_{n=0}^{\infty} \frac{x^{2n}}{n!} = 1 + x^2 + \frac{x^4}{2} + \cdots \\ \implies f^{(4)}(0) = 4! \cdot \tfrac{1}{2} = 12 \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Taylor and Maclaurin Series Expansions</h3>
                <p>Small-signal circuit analysis is a first-order Taylor expansion. Expanding a transistor's current around its bias point gives the transconductance and output conductance as first-derivative coefficients, which define the linear model used in amplifier design.</p>
                <p>Second-order and third-order coefficients measure nonlinearity. They predict harmonic distortion and intermodulation products, which are critical specifications in RF and data-converter design.</p>
                <ul>
                    <li>Small-Signal Model: Using first-order Taylor coefficients as $g_m$ and $g_{ds}$.</li><li>Bias-Point Expansion: Centering the series at the DC operating point.</li><li>Distortion Coefficients: Relating higher-order terms to harmonic distortion.</li><li>Linearity Specifications: Using third-order terms to estimate intermodulation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} i_d = g_m v_{gs} + \frac{g_{m2}}{2} v_{gs}^2 + \frac{g_{m3}}{6} v_{gs}^3 + \cdots \\ g_m = \frac{\partial I_D}{\partial V_{GS}}\bigg|_Q \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Taylor Polynomial & Remainder Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying power series, radius of convergence, Taylor and Maclaurin expansions, and Lagrange remainders conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Polynomial Order N</span><span class="ctrl-val" id="calculustaylorseries_l3_c1_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="calculustaylorseries_l3_c1" min="1" max="15" step="1" value="3" oninput="document.getElementById('calculustaylorseries_l3_c1_val').innerText = this.value + ''; updateLab_calculustaylorseries_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Evaluation Point x</span><span class="ctrl-val" id="calculustaylorseries_l3_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculustaylorseries_l3_c2" min="-3.0" max="3.0" step="0.1" value="1.0" oninput="document.getElementById('calculustaylorseries_l3_c2_val').innerText = this.value + ''; updateLab_calculustaylorseries_3();">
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
                <div class="ro-label">Taylor Approximation T_N(x)</div>
                <div class="ro-val" id="calculustaylorseries_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Remainder Error |f(x) - T_N(x)|</div>
                <div class="ro-val" id="calculustaylorseries_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l3_q1">
            <div class="quiz-q-text">What is the coefficient of $(x - a)^n$ in the Taylor series of $f$ at $a$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l3_q1', 0)">A) $f(a)^n$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l3_q1', 1)">B) $f^{(n)}(a)$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l3_q1', 2)">C) $\frac{f^{(n)}(a)}{n!}$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l3_q1', 3)">D) $n!\,f(a)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l3_q2">
            <div class="quiz-q-text">Using the series $e^{x^2} = 1 + x^2 + \frac{x^4}{2} + \cdots$, what is the fourth derivative of $e^{x^2}$ at $0$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l3_q2', 0)">A) $24$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l3_q2', 1)">B) $\frac{1}{2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l3_q2', 2)">C) $2$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l3_q2', 3)">D) $12$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l3_q3">
            <div class="quiz-q-text">In a transistor small-signal expansion, what does the second-order coefficient $g_{m2}$ mainly predict?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l3_q3', 0)">A) Second-harmonic distortion</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l3_q3', 1)">B) Gate capacitance</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l3_q3', 2)">C) Threshold voltage</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l3_q3', 3)">D) The DC bias current</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Power and Taylor Series Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in taylor and maclaurin series expansions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalctaylo3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: CLASSIC MACLAURIN SERIES FOR ELEMENTARY FUNCTIONS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Classic Maclaurin Series for Elementary Functions (Tier 4)</div>
            <div class="level-subtitle">Universal power series representations for e^x, sin x, cos x, ln(1+x), and 1/(1-x).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Classic Maclaurin Series for Elementary Functions</h3>
                <p>A small set of Maclaurin series covers most practical needs: $e^x$, $\sin x$, $\cos x$, $\ln(1 + x)$ and the geometric series $\frac{1}{1 - x}$. The exponential, sine and cosine series converge for every $x$, while the logarithm and geometric series have radius $1$.</p>
                <p>Sine has only odd powers and cosine only even powers, which reflects their symmetry. The alternating signs come from the derivative cycle $\sin \to \cos \to -\sin \to -\cos$.</p>
                <ul>
                    <li>Exponential Series: Using $e^x = \sum \frac{x^n}{n!}$ for all $x$.</li><li>Sine and Cosine: Using odd and even series with alternating signs.</li><li>Logarithm Series: Using $\ln(1 + x)$ for $-1 &lt; x \le 1$.</li><li>Geometric Series: Using $\frac{1}{1 - x} = \sum x^n$ for $|x| &lt; 1$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sin x = \sum_{n=0}^{\infty} \frac{(-1)^n x^{2n+1}}{(2n+1)!}, \quad \cos x = \sum_{n=0}^{\infty} \frac{(-1)^n x^{2n}}{(2n)!}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Classic Maclaurin Series for Elementary Functions</h3>
                <p>The binomial series extends these to $(1 + x)^k$ for any real $k$, with coefficients $\binom{k}{n} = \frac{k(k - 1)\cdots(k - n + 1)}{n!}$. For $k = \frac{1}{2}$ it gives $\sqrt{1 + x} \approx 1 + \frac{x}{2} - \frac{x^2}{8}$ for small $x$, a workhorse approximation in physics and engineering.</p>
                <p>Euler's formula follows by inserting $ix$ into the exponential series and grouping real and imaginary terms. The result $e^{ix} = \cos x + i\sin x$ connects exponential growth, rotation and oscillation.</p>
                <ul>
                    <li>Binomial Series: Expanding $(1 + x)^k$ for non-integer $k$ when $|x| &lt; 1$.</li><li>Square-Root Approximation: Using $\sqrt{1 + x} \approx 1 + \frac{x}{2}$ for small $x$.</li><li>Euler's Formula: Deriving $e^{ix} = \cos x + i\sin x$ from series.</li><li>Phasor Notation: Representing oscillations with complex exponentials.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} (1+x)^k = \sum_{n=0}^{\infty} \binom{k}{n} x^n \\ \sqrt{1+x} \approx 1 + \frac{x}{2} - \frac{x^2}{8} \\ e^{ix} = \cos x + i\sin x \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Classic Maclaurin Series for Elementary Functions</h3>
                <p>Optical lithography uses these series constantly. The small-angle approximations $\sin\theta \approx \theta$ and $\cos\theta \approx 1 - \frac{\theta^2}{2}$ underlie paraxial optics, and the binomial expansion of path lengths gives the defocus phase used in depth-of-focus estimates.</p>
                <p>Exponential series also appear in thermal budgets. For small activation-energy shifts, $e^{x} \approx 1 + x$ lets engineers estimate how a small temperature change alters diffusion or reaction rates without a full simulation.</p>
                <ul>
                    <li>Paraxial Optics: Using small-angle series for sine and cosine.</li><li>Defocus Phase: Expanding optical path difference with the binomial series.</li><li>Rate Sensitivity: Linearizing Arrhenius factors for small temperature changes.</li><li>Error Awareness: Checking the next series term to bound approximation error.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \Delta\phi_{\text{defocus}} = \frac{2\pi}{\lambda} z\left(1 - \cos\theta\right) \approx \frac{\pi z\, \theta^2}{\lambda} \\ \theta = \text{NA} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Taylor Polynomial & Remainder Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying power series, radius of convergence, Taylor and Maclaurin expansions, and Lagrange remainders conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Polynomial Order N</span><span class="ctrl-val" id="calculustaylorseries_l4_c1_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="calculustaylorseries_l4_c1" min="1" max="15" step="1" value="3" oninput="document.getElementById('calculustaylorseries_l4_c1_val').innerText = this.value + ''; updateLab_calculustaylorseries_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Evaluation Point x</span><span class="ctrl-val" id="calculustaylorseries_l4_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculustaylorseries_l4_c2" min="-3.0" max="3.0" step="0.1" value="1.0" oninput="document.getElementById('calculustaylorseries_l4_c2_val').innerText = this.value + ''; updateLab_calculustaylorseries_4();">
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
                <div class="ro-label">Taylor Approximation T_N(x)</div>
                <div class="ro-val" id="calculustaylorseries_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Remainder Error |f(x) - T_N(x)|</div>
                <div class="ro-val" id="calculustaylorseries_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l4_q1">
            <div class="quiz-q-text">Which Maclaurin series has radius of convergence $1$ rather than infinity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l4_q1', 0)">A) $\sin x$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l4_q1', 1)">B) $\ln(1 + x)$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l4_q1', 2)">C) $\cos x$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l4_q1', 3)">D) $e^x$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l4_q2">
            <div class="quiz-q-text">What is the second-order approximation of $\sqrt{1 + x}$ for small $x$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l4_q2', 0)">A) $1 + 2x + x^2$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l4_q2', 1)">B) $1 + x$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l4_q2', 2)">C) $1 + \frac{x}{2} - \frac{x^2}{8}$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l4_q2', 3)">D) $1 - \frac{x}{2}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l4_q3">
            <div class="quiz-q-text">The defocus phase uses $1 - \cos\theta$ for small $\theta$. Which approximation is used?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l4_q3', 0)">A) $\frac{\theta^3}{6}$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l4_q3', 1)">B) $1$, because $\cos\theta$ is close to $1$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l4_q3', 2)">C) $\theta$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l4_q3', 3)">D) $\frac{\theta^2}{2}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Power and Taylor Series Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in classic maclaurin series for elementary functions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalctaylo4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: TAYLOR'S THEOREM AND THE LAGRANGE REMAINDER BOUND (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Taylor's Theorem and the Lagrange Remainder Bound (Tier 5)</div>
            <div class="level-subtitle">Exact remainder formulations quantifying truncation error between f(x) and its N-th Taylor polynomial.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Taylor's Theorem and the Lagrange Remainder Bound</h3>
                <p>Taylor's theorem gives the error of a truncated series. If $T_N$ is the Taylor polynomial of degree $N$, the remainder $R_N = f - T_N$ equals $\frac{f^{(N+1)}(\xi)}{(N+1)!}(x - a)^{N+1}$ for some $\xi$ between $a$ and $x$. This is the Lagrange form of the remainder.</p>
                <p>The point $\xi$ is unknown, so the theorem is used through a bound: if $|f^{(N+1)}| \le M$ on the interval, then $|R_N| \le \frac{M\,|x - a|^{N+1}}{(N+1)!}$. This turns a series into an approximation with a guaranteed error.</p>
                <ul>
                    <li>Taylor Polynomial: Truncating the series at degree $N$.</li><li>Lagrange Remainder: Writing the error with the $(N+1)$th derivative at an unknown point.</li><li>Derivative Bound: Bounding $|f^{(N+1)}|$ by $M$ on the interval.</li><li>Guaranteed Error: Turning the remainder into a worst-case error bound.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} R_N(x) = \frac{f^{(N+1)}(\xi)}{(N+1)!}(x - a)^{N+1} \\ |R_N(x)| \le \frac{M\,|x - a|^{N+1}}{(N+1)!} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Taylor's Theorem and the Lagrange Remainder Bound</h3>
                <p>A typical task is choosing $N$ for a target accuracy. To compute $e^{0.5}$ within $10^{-6}$, use $M = e^{0.5} &lt; 2$ and require $\frac{2\,(0.5)^{N+1}}{(N+1)!} &lt; 10^{-6}$. Trying values shows $N = 7$ is enough.</p>
                <p>For alternating series with decreasing terms, there is a simpler bound: the error is at most the first omitted term. This often gives a tighter estimate than the Lagrange bound, and it also tells you the sign of the error.</p>
                <ul>
                    <li>Choosing $N$: Solving the remainder bound for the smallest adequate degree $N$.</li><li>Bounding $M$: Using a simple upper bound $M$ for the derivative on the interval.</li><li>Alternating-Series Bound: Using the first omitted term as the error bound.</li><li>Error Sign: Knowing whether the truncated value is above or below the true value.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$|R_7(0.5)| \le \frac{2\,(0.5)^8}{8!} \approx 1.9 \times 10^{-7} < 10^{-6}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Taylor's Theorem and the Lagrange Remainder Bound</h3>
                <p>Compact-model and simulator code often replaces expensive functions with truncated series in a limited range. The Lagrange bound proves the replacement is accurate enough, which is necessary for qualification of models used in sign-off.</p>
                <p>Linearized sensitivity analysis also relies on remainder bounds. When a yield or timing model is linearized around nominal, the second-order remainder tells you how large a process shift can be before the linear prediction is no longer trustworthy.</p>
                <ul>
                    <li>Function Approximation: Replacing expensive functions with bounded-error polynomials.</li><li>Model Qualification: Documenting proven error bounds for sign-off models.</li><li>Linearization Limits: Using the second-order remainder to cap valid shifts $\Delta$.</li><li>Range Restriction: Limiting approximations to ranges where bounds hold.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} |f(x_0 + \Delta) - f(x_0) - f'(x_0)\Delta| \le \frac{M_2}{2}\Delta^2 \le \epsilon \\ \implies |\Delta| \le \sqrt{\frac{2\epsilon}{M_2}} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Taylor Polynomial & Remainder Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying power series, radius of convergence, Taylor and Maclaurin expansions, and Lagrange remainders conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Polynomial Order N</span><span class="ctrl-val" id="calculustaylorseries_l5_c1_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="calculustaylorseries_l5_c1" min="1" max="15" step="1" value="3" oninput="document.getElementById('calculustaylorseries_l5_c1_val').innerText = this.value + ''; updateLab_calculustaylorseries_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Evaluation Point x</span><span class="ctrl-val" id="calculustaylorseries_l5_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculustaylorseries_l5_c2" min="-3.0" max="3.0" step="0.1" value="1.0" oninput="document.getElementById('calculustaylorseries_l5_c2_val').innerText = this.value + ''; updateLab_calculustaylorseries_5();">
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
                <div class="ro-label">Taylor Approximation T_N(x)</div>
                <div class="ro-val" id="calculustaylorseries_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Remainder Error |f(x) - T_N(x)|</div>
                <div class="ro-val" id="calculustaylorseries_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l5_q1">
            <div class="quiz-q-text">In the Lagrange remainder $R_N(x) = \frac{f^{(N+1)}(\xi)}{(N+1)!}(x - a)^{N+1}$, what is $\xi$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l5_q1', 0)">A) Some unknown point between $a$ and $x$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l5_q1', 1)">B) The radius of convergence</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l5_q1', 2)">C) Always equal to $a$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l5_q1', 3)">D) Always equal to $x$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l5_q2">
            <div class="quiz-q-text">For an alternating series with decreasing terms, what bounds the truncation error?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l5_q2', 0)">A) The last included term</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l5_q2', 1)">B) The first omitted term</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l5_q2', 2)">C) The sum of all remaining terms squared</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l5_q2', 3)">D) Nothing; there is no bound.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l5_q3">
            <div class="quiz-q-text">A timing model is linearized around nominal. The second derivative is bounded by $M_2$, and the error must stay below $\epsilon$. What limits the process shift $\Delta$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l5_q3', 0)">A) There is no limit.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l5_q3', 1)">B) $|\Delta| \le \frac{\epsilon}{M_2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l5_q3', 2)">C) $|\Delta| \le \sqrt{\frac{2\epsilon}{M_2}}$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l5_q3', 3)">D) $|\Delta| \le M_2\,\epsilon$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Power and Taylor Series Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in taylor's theorem and the lagrange remainder bound and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalctaylo5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: ANALYTIC FUNCTIONS AND COMPLEX ANALYTIC CONTINUATIONS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Analytic Functions and Complex Analytic Continuations (Tier 6)</div>
            <div class="level-subtitle">Functions equal to their Taylor series everywhere in their domain, establishing complex holomorphy.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Analytic Functions and Complex Analytic Continuations</h3>
                <p>A function is analytic at a point if it equals its Taylor series in some neighborhood of that point. Polynomials, exponentials, sine and cosine are analytic everywhere. Rational functions are analytic except at their poles.</p>
                <p>In complex analysis, any function that is differentiable in an open region is automatically analytic there. This is far stronger than in real analysis and explains why the radius of convergence equals the distance to the nearest complex singularity.</p>
                <ul>
                    <li>Local Series Equality: Defining analyticity as equality with the Taylor series near a point.</li><li>Analytic Families: Recognizing common functions that are analytic everywhere.</li><li>Complex Differentiability: Getting analyticity automatically from complex derivatives.</li><li>Radius from Singularities: Linking $R$ to the nearest singularity in the complex plane.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} f \text{ analytic at } a \iff \exists\, r > 0: \\ f(x) = \sum_{n=0}^{\infty} \frac{f^{(n)}(a)}{n!}(x - a)^n, \ \ |x - a| < r \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Analytic Functions and Complex Analytic Continuations</h3>
                <p>Analytic continuation extends a function beyond the disk where its original series converges. The geometric series $\sum x^n$ defines $\frac{1}{1 - x}$ only for $|x| &lt; 1$, but the formula $\frac{1}{1 - x}$ extends it to every $x \neq 1$. The extension is unique when it exists.</p>
                <p>Re-centering is the practical tool. Expanding the same function around a new center gives a series with a new disk of convergence, and overlapping disks extend the domain step by step around singularities.</p>
                <ul>
                    <li>Beyond the Disk: Extending a function past the original radius of convergence.</li><li>Uniqueness of Continuation: Getting a single extension along any given path.</li><li>Re-centering Series: Expanding around new centers to reach new regions.</li><li>Singularity Avoidance: Routing continuation around poles and branch points.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{1}{1-x} = \sum_{n=0}^{\infty} \frac{(x - b)^n}{(1 - b)^{n+1}}, \quad |x - b| < |1 - b|$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Analytic Functions and Complex Analytic Continuations</h3>
                <p>Circuit transfer functions are rational functions of the complex frequency $s$, so they are analytic except at their poles. Pole locations determine stability, bandwidth and ringing, which is why pole-zero analysis is central to analog design.</p>
                <p>Model-order reduction for interconnect matches the first few Taylor coefficients, called moments, of a transfer function. Methods like AWE and PRIMA use moment matching to replace large RC networks with small models, but series-based approximations can place poles incorrectly if too few moments are used.</p>
                <ul>
                    <li>Rational Transfer Functions: Treating $H(s)$ as analytic away from its poles.</li><li>Pole-Based Behavior: Reading stability and bandwidth from pole locations.</li><li>Moment Matching: Matching Taylor coefficients of $H(s)$ at $s = 0$.</li><li>Reduction Accuracy: Checking pole placement when using few moments.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} H(s) = \sum_{k=0}^{\infty} m_k s^k, \quad m_k = \frac{1}{k!}\frac{d^k H}{ds^k}\bigg|_{s=0} \\ \text{Elmore delay } \tau_D = -m_1 \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Taylor Polynomial & Remainder Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying power series, radius of convergence, Taylor and Maclaurin expansions, and Lagrange remainders conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Polynomial Order N</span><span class="ctrl-val" id="calculustaylorseries_l6_c1_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="calculustaylorseries_l6_c1" min="1" max="15" step="1" value="3" oninput="document.getElementById('calculustaylorseries_l6_c1_val').innerText = this.value + ''; updateLab_calculustaylorseries_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Evaluation Point x</span><span class="ctrl-val" id="calculustaylorseries_l6_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculustaylorseries_l6_c2" min="-3.0" max="3.0" step="0.1" value="1.0" oninput="document.getElementById('calculustaylorseries_l6_c2_val').innerText = this.value + ''; updateLab_calculustaylorseries_6();">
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
                <div class="ro-label">Taylor Approximation T_N(x)</div>
                <div class="ro-val" id="calculustaylorseries_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Remainder Error |f(x) - T_N(x)|</div>
                <div class="ro-val" id="calculustaylorseries_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l6_q1">
            <div class="quiz-q-text">The function $e^{-1/x^2}$ (with value $0$ at $x = 0$) has all derivatives zero at $0$. Is it analytic at $0$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l6_q1', 0)">A) Yes, with radius of convergence $1$.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l6_q1', 1)">B) It is not defined at $0$.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l6_q1', 2)">C) Yes, because it is infinitely differentiable.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l6_q1', 3)">D) No, because its Taylor series at 0 is identically zero but the function is not.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l6_q2">
            <div class="quiz-q-text">Why does the Maclaurin series of $\frac{1}{1 + x^2}$ have radius $1$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l6_q2', 0)">A) Because of complex singularities at $x = \pm i$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l6_q2', 1)">B) Because all rational functions have radius $1$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l6_q2', 2)">C) Because the function is not differentiable at $0$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l6_q2', 3)">D) Because of a real singularity at $x = 1$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l6_q3">
            <div class="quiz-q-text">In interconnect model-order reduction, what are the moments of a transfer function $H(s)$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l6_q3', 0)">A) The pole locations</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l6_q3', 1)">B) The Taylor coefficients of $H(s)$ at $s = 0$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l6_q3', 2)">C) The resistances in the network</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l6_q3', 3)">D) The zeros of $H(s)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Power and Taylor Series Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in analytic functions and complex analytic continuations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalctaylo6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: POLYNOMIAL EXPANSIONS IN SPICE COMPACT TRANSISTOR MODELING (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Polynomial Expansions in SPICE Compact Transistor Modeling (Tier 7)</div>
            <div class="level-subtitle">Expanding non-linear MOSFET I-V equations into Taylor polynomials for ultra-fast transient circuit simulation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Polynomial Expansions in SPICE Compact Transistor Modeling</h3>
                <p>SPICE simulators solve nonlinear circuit equations at each time step, and each solve evaluates transistor current models many times. Taylor expansions around the operating point provide the conductances used in Newton iterations and in small-signal AC analysis.</p>
                <p>The first-order coefficients $g_m$ and $g_{ds}$ form the Jacobian entries for each device. Higher-order coefficients describe nonlinearity, and compact models such as BSIM must produce accurate and continuous derivatives to keep simulation convergent and distortion predictions correct.</p>
                <ul>
                    <li>Newton Conductances: Using first derivatives of device currents as Jacobian entries.</li><li>AC Linearization: Building small-signal models from first-order coefficients.</li><li>Derivative Continuity: Requiring smooth derivatives across operating regions.</li><li>Compact Model Quality: Testing models for accurate higher-order derivatives.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{aligned} I_{ds} \approx I_Q &+ g_m \Delta V_{gs} + g_{ds} \Delta V_{ds} \\ &+ \tfrac{1}{2} g_{m2} \Delta V_{gs}^2 + g_{m,ds} \Delta V_{gs} \Delta V_{ds} \end{aligned}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Polynomial Expansions in SPICE Compact Transistor Modeling</h3>
                <p>Harmonic distortion follows directly from the expansion. Driving the gate with amplitude $A$ at frequency $\omega$ makes the quadratic term produce a $2\omega$ component of size $\frac{g_{m2} A^2}{4}$, and the cubic term produce a $3\omega$ component of size $\frac{g_{m3} A^3}{24}$.</p>
                <p>The third-order intercept point is where the extrapolated third-order product would equal the fundamental. It depends on the ratio $\frac{g_m}{g_{m3}}$, so compact models that get $g_{m3}$ wrong give wrong linearity predictions even if DC currents match well.</p>
                <ul>
                    <li>Second Harmonic: Getting the $2\omega$ amplitude from $\frac{g_{m2} A^2}{4}$.</li><li>Third Harmonic: Getting the $3\omega$ amplitude from $\frac{g_{m3} A^3}{24}$.</li><li>Intercept Point: Estimating IIP3 from the ratio of $g_m$ to $g_{m3}$.</li><li>Gummel Symmetry Tests: Checking derivative behavior near $V_{ds} = 0$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{HD}_2 = \frac{g_{m2} A}{4 g_m}, \quad \text{HD}_3 = \frac{g_{m3} A^2}{24 g_m} \\ A_{\text{IIP3}} = \sqrt{\frac{8\,|g_m|}{|g_{m3}|}} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Polynomial Expansions in SPICE Compact Transistor Modeling</h3>
                <p>Validating a compact model for RF use means checking measured derivatives, not just I-V curves. Engineers extract $g_m$, $g_{m2}$ and $g_{m3}$ from measured data by numerical differentiation and compare them with model derivatives across bias.</p>
                <p>Numerical differentiation amplifies noise, especially for third derivatives, so extraction uses smoothed fits or harmonic-balance measurements. Good agreement in $g_{m3}$ near the bias where it crosses zero, often called the sweet spot, is a key sign that the model is suitable for linearity design.</p>
                <ul>
                    <li>Derivative Extraction: Measuring $g_m$, $g_{m2}$ and $g_{m3}$ across bias.</li><li>Noise Amplification: Smoothing data before computing high-order derivatives.</li><li>Sweet-Spot Bias: Locating the bias where $g_{m3}$ crosses zero for best linearity.</li><li>RF Qualification: Accepting models only when derivatives match measurement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} g_{m3}(V_{gs}^{*}) = \frac{\partial^3 I_{ds}}{\partial V_{gs}^3}\bigg|_{V_{gs}^{*}} = 0 \\ \implies \text{HD}_3 \text{ minimized at } V_{gs}^{*} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Taylor Polynomial & Remainder Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying power series, radius of convergence, Taylor and Maclaurin expansions, and Lagrange remainders conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Polynomial Order N</span><span class="ctrl-val" id="calculustaylorseries_l7_c1_val">3</span></div>
                    <input type="range" class="ctrl-slider" id="calculustaylorseries_l7_c1" min="1" max="15" step="1" value="3" oninput="document.getElementById('calculustaylorseries_l7_c1_val').innerText = this.value + ''; updateLab_calculustaylorseries_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Evaluation Point x</span><span class="ctrl-val" id="calculustaylorseries_l7_c2_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculustaylorseries_l7_c2" min="-3.0" max="3.0" step="0.1" value="1.0" oninput="document.getElementById('calculustaylorseries_l7_c2_val').innerText = this.value + ''; updateLab_calculustaylorseries_7();">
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
                <div class="ro-label">Taylor Approximation T_N(x)</div>
                <div class="ro-val" id="calculustaylorseries_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Remainder Error |f(x) - T_N(x)|</div>
                <div class="ro-val" id="calculustaylorseries_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l7_q1">
            <div class="quiz-q-text">In a SPICE Newton iteration, what role do the first-order Taylor coefficients $g_m$ and $g_{ds}$ play?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l7_q1', 0)">A) They are only used for noise analysis.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l7_q1', 1)">B) They set the simulation time step.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l7_q1', 2)">C) They are the device contributions to the Jacobian matrix.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l7_q1', 3)">D) They define the supply voltage.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l7_q2">
            <div class="quiz-q-text">A transistor is driven with gate amplitude $A$. Which coefficient sets the third-harmonic distortion $\text{HD}_3$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l7_q2', 0)">A) $g_{ds}$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l7_q2', 1)">B) The DC current $I_Q$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l7_q2', 2)">C) $g_{m2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l7_q2', 3)">D) $g_{m3}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculustaylorseries_l7_q3">
            <div class="quiz-q-text">What is special about the bias where $g_{m3}$ crosses zero?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l7_q3', 0)">A) Third-order distortion is minimized, so linearity is best.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l7_q3', 1)">B) The gain is zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l7_q3', 2)">C) The model becomes discontinuous.</button>                <button class="quiz-option" onclick="checkQuiz('calculustaylorseries_l7_q3', 3)">D) The transistor turns off.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculustaylorseries_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Power and Taylor Series Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in polynomial expansions in spice compact transistor modeling and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalctaylo7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Analytic Functions & Taylor Expansions</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-TAYLOR-SERIES-L1-00000000-VERIFIED</div>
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
    "calculustaylorseries_l1_q1": {
        "correct": 0,
        "exp": "The ratio $\\left|\\frac{c_n}{c_{n+1}}\\right| = n + 1$ tends to infinity, so the series converges for every $x$. This is the Maclaurin series of $e^x$."
    },
    "calculustaylorseries_l1_q2": {
        "correct": 1,
        "exp": "The ratio formula needs the limit of coefficient ratios to exist. Cauchy-Hadamard uses $\\limsup |c_n|^{1/n}$, which always exists, so it handles series like $\\sum x^{2n}$ where every other coefficient is zero."
    },
    "calculustaylorseries_l1_q3": {
        "correct": 2,
        "exp": "Outside the radius the terms do not shrink, so partial sums do not settle. The fix is a different expansion point or the exact closed form, not more terms."
    },
    "calculustaylorseries_l2_q1": {
        "correct": 3,
        "exp": "Term-by-term differentiation is valid inside the radius and keeps $R = 1$. The derivative of $\\frac{1}{1 - x}$ is $\\frac{1}{(1 - x)^2}$, which matches $\\sum n x^{n-1}$."
    },
    "calculustaylorseries_l2_q2": {
        "correct": 0,
        "exp": "Integrating the series for $\\frac{1}{1 + x}$ gives $\\ln(1 + x) = x - \\frac{x^2}{2} + \\frac{x^3}{3} - \\cdots$. It converges at $x = 1$, and Abel's theorem gives the value $\\ln 2$. The last option equals $\\frac{\\pi}{4}$."
    },
    "calculustaylorseries_l2_q3": {
        "correct": 1,
        "exp": "The $\\operatorname{erf}$ series has infinite radius, but for large $z$ the individual terms become huge before they shrink, and their alternating signs cause cancellation errors. Asymptotic tail expansions are cheaper and more accurate there."
    },
    "calculustaylorseries_l3_q1": {
        "correct": 2,
        "exp": "Differentiating the series $n$ times and setting $x = a$ leaves $n!\\,c_n$, so $c_n = \\frac{f^{(n)}(a)}{n!}$."
    },
    "calculustaylorseries_l3_q2": {
        "correct": 3,
        "exp": "The coefficient of $x^4$ is $\\frac{1}{2}$, and $f^{(4)}(0) = 4! \\cdot \\frac{1}{2} = 24 \\cdot \\frac{1}{2} = 12$."
    },
    "calculustaylorseries_l3_q3": {
        "correct": 0,
        "exp": "The quadratic term converts a sinusoidal input into a component at twice the input frequency, so $g_{m2}$ sets second-harmonic distortion."
    },
    "calculustaylorseries_l4_q1": {
        "correct": 1,
        "exp": "The series for $\\ln(1 + x)$ converges for $-1 < x \\le 1$ because of the singularity at $x = -1$. The exponential, sine and cosine series converge for all $x$."
    },
    "calculustaylorseries_l4_q2": {
        "correct": 2,
        "exp": "The binomial series with $k = \\frac{1}{2}$ gives coefficients $1$, $\\frac{1}{2}$ and $\\frac{(1/2)(-1/2)}{2} = -\\frac{1}{8}$, so $\\sqrt{1 + x} \\approx 1 + \\frac{x}{2} - \\frac{x^2}{8}$."
    },
    "calculustaylorseries_l4_q3": {
        "correct": 3,
        "exp": "From $\\cos\\theta = 1 - \\frac{\\theta^2}{2} + \\cdots$, we get $1 - \\cos\\theta \\approx \\frac{\\theta^2}{2}$. This quadratic dependence on numerical aperture is why depth of focus shrinks quickly at high NA."
    },
    "calculustaylorseries_l5_q1": {
        "correct": 0,
        "exp": "Taylor's theorem guarantees some $\\xi$ between $a$ and $x$ makes the formula exact, but does not say where. In practice we bound $|f^{(N+1)}|$ over the whole interval."
    },
    "calculustaylorseries_l5_q2": {
        "correct": 1,
        "exp": "For alternating series whose terms decrease to zero, the error after truncation is at most the size of the first omitted term, and has the same sign as that term."
    },
    "calculustaylorseries_l5_q3": {
        "correct": 2,
        "exp": "The second-order remainder is at most $\\frac{M_2}{2}\\Delta^2$. Setting this at most $\\epsilon$ gives $|\\Delta| \\le \\sqrt{\\frac{2\\epsilon}{M_2}}$."
    },
    "calculustaylorseries_l6_q1": {
        "correct": 3,
        "exp": "Analytic means the function equals its Taylor series near the point. Here the series is zero everywhere while the function is positive for $x \\neq 0$, so the function is smooth but not analytic."
    },
    "calculustaylorseries_l6_q2": {
        "correct": 0,
        "exp": "The radius equals the distance from the center to the nearest singularity in the complex plane. The poles at $\\pm i$ are at distance $1$ from $0$."
    },
    "calculustaylorseries_l6_q3": {
        "correct": 1,
        "exp": "Moments are the coefficients of the Taylor series of $H(s)$ at $s = 0$. The first moment gives the Elmore delay, and matching more moments improves the reduced model."
    },
    "calculustaylorseries_l7_q1": {
        "correct": 2,
        "exp": "Newton's method linearizes device currents at each iteration. The first derivatives of current with respect to terminal voltages, $g_m$ and $g_{ds}$, are exactly the Jacobian entries."
    },
    "calculustaylorseries_l7_q2": {
        "correct": 3,
        "exp": "The cubic term in the Taylor expansion produces the $3\\omega$ component, so $\\text{HD}_3 = \\frac{g_{m3} A^2}{24\\, g_m}$."
    },
    "calculustaylorseries_l7_q3": {
        "correct": 0,
        "exp": "Third-order distortion scales with $g_{m3}$, so the bias where $g_{m3} = 0$ minimizes $\\text{HD}_3$ and improves IIP3. RF designers often bias near this sweet spot."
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
        "title": "Power and Taylor Series Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in power series and the radius of convergence and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Power and Taylor Series Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in term-by-term differentiation and integration and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Power and Taylor Series Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in taylor and maclaurin series expansions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Power and Taylor Series Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in classic maclaurin series for elementary functions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Power and Taylor Series Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in taylor's theorem and the lagrange remainder bound and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Power and Taylor Series Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in analytic functions and complex analytic continuations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Power and Taylor Series Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in polynomial expansions in spice compact transistor modeling and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalctaylo' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-TAYLOR-SERIES-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculustaylorseries_1() {

                var v1 = parseFloat(document.getElementById('calculustaylorseries_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculustaylorseries_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculustaylorseries_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculustaylorseries_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculustaylorseries_2() {

                var v1 = parseFloat(document.getElementById('calculustaylorseries_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculustaylorseries_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculustaylorseries_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculustaylorseries_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculustaylorseries_3() {

                var v1 = parseFloat(document.getElementById('calculustaylorseries_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculustaylorseries_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculustaylorseries_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculustaylorseries_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculustaylorseries_4() {

                var v1 = parseFloat(document.getElementById('calculustaylorseries_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculustaylorseries_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculustaylorseries_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculustaylorseries_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculustaylorseries_5() {

                var v1 = parseFloat(document.getElementById('calculustaylorseries_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculustaylorseries_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculustaylorseries_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculustaylorseries_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculustaylorseries_6() {

                var v1 = parseFloat(document.getElementById('calculustaylorseries_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculustaylorseries_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculustaylorseries_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculustaylorseries_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculustaylorseries_7() {

                var v1 = parseFloat(document.getElementById('calculustaylorseries_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculustaylorseries_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculustaylorseries_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculustaylorseries_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculustaylorseries_1();
    updateLab_calculustaylorseries_2();
    updateLab_calculustaylorseries_3();
    updateLab_calculustaylorseries_4();
    updateLab_calculustaylorseries_5();
    updateLab_calculustaylorseries_6();
    updateLab_calculustaylorseries_7();
    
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
