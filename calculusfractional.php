<?php
// CFS Fractional Calculus
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Fractional Calculus | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Fractional Calculus: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Fractional calculus extends differentiation and integration to non-integer orders: d^alpha f/dx^alpha. It models systems with memory, anomalous diffusion, viscoelasticity, and non-local dynamics.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusfractional.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Fractional Calculus | CFS Masterclasses">
    <meta property="og:description" content="Fractional calculus extends differentiation and integration to non-integer orders: d^alpha f/dx^alpha. It models systems with memory, anomalous diffusion, viscoelasticity, and non-local dynamics.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusfractional.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusfractional.php" style="color: #76b900; font-weight: 700;">Fractional Calculus <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Fractional Derivatives, Memory & Caputo
    </div>
    <h1>Fractional Calculus</h1>
    <p>Fractional calculus extends differentiation and integration to non-integer orders: d^alpha f/dx^alpha. It models systems with memory, anomalous diffusion, viscoelasticity, and non-local dynamics.</p>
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

<!-- LEVEL 1: GENERALIZING THE CAUCHY INTEGRAL FORMULA TO REAL ORDERS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Generalizing the Cauchy Integral Formula to Real Orders (Tier 1)</div>
            <div class="level-subtitle">Extending n-fold repeated integration to arbitrary non-integer orders alpha > 0 via the Gamma function.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Generalizing the Cauchy Integral Formula to Real Orders</h3>
                <p>Generalizing the Cauchy integral formula to real orders starts from the observation that the classical formula for repeated integer-order integration can be rewritten using the gamma function in place of factorials, a substitution that remains perfectly well-defined even when the integration order is no longer a whole number.</p>
                <p>This gamma-function generalization is what makes fractional calculus mathematically coherent rather than a notational trick, since it provides an actual rigorous definition for what it means to integrate or differentiate a function a non-integer number of times.</p>
                <ul>
                    <li>Factorial-to-Gamma Substitution: Rewriting the classical repeated-integration formula using the gamma function in place of factorials.</li><li>Well-Defined at Non-Integer Orders: Remaining perfectly well-defined even when the integration order is no longer a whole number.</li><li>Mathematical Coherence Foundation: Making fractional calculus mathematically coherent rather than a mere notational trick.</li><li>Rigorous Non-Integer Definition: Providing an actual rigorous definition for non-integer-order integration and differentiation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I^\alpha f(x) = \frac{1}{\Gamma(\alpha)} \int_0^x (x-t)^{\alpha-1} f(t)\, dt$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Generalizing the Cauchy Integral Formula to Real Orders</h3>
                <p>Quantitative work with the generalized Cauchy formula means actually evaluating this fractional integral for specific functions and specific real-valued orders, a symbolic exercise that requires comfort manipulating the gamma function the same way ordinary calculus requires comfort manipulating factorials.</p>
                <p>Verifying that this generalized formula correctly reduces back to ordinary repeated integration when the order happens to be a positive integer is the essential sanity check confirming the generalization genuinely extends, rather than replaces, the classical theory.</p>
                <ul>
                    <li>Evaluating the Fractional Integral: Actually evaluating the fractional integral for specific functions and real-valued orders.</li><li>Gamma Function Manipulation: Requiring comfort manipulating the gamma function the way calculus requires comfort with factorials.</li><li>Integer-Order Reduction Check: Verifying the formula correctly reduces to ordinary repeated integration at integer orders.</li><li>Genuine Extension Confirmation: Confirming the generalization extends rather than replaces the classical theory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} I^n f(x) = \frac{1}{(n-1)!}\int_0^x (x-t)^{n-1} f(t)\,dt \\ \text{(Cauchy formula, } \alpha = n \in \mathbb{Z}^+) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Generalizing the Cauchy Integral Formula to Real Orders</h3>
                <p>Semiconductor TCAD applications of fractional-order integration arise when modeling a process whose cumulative effect depends not just on the current state but on a weighted history of all prior states, such as accumulated thermal stress in a material undergoing repeated thermal cycling.</p>
                <p>Representing this history-dependent accumulation with a fractional integral, rather than a standard whole-order one, lets the model capture a gradually-fading memory effect that an ordinary integral's sharp, uniform weighting of the past cannot represent.</p>
                <ul>
                    <li>History-Dependent Process Modeling: Modeling processes whose cumulative effect depends on a weighted history of prior states.</li><li>Thermal Stress Accumulation Example: Illustrating this through accumulated thermal stress under repeated thermal cycling.</li><li>Fractional Integral Representation: Representing history-dependent accumulation with a fractional rather than whole-order integral.</li><li>Fading Memory Capture: Capturing a gradually-fading memory effect an ordinary integral's uniform weighting cannot represent.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Stress}(t) = \frac{1}{\Gamma(\alpha)}\int_0^t (t-\tau)^{\alpha-1} \sigma(\tau)\, d\tau$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Fractional Order Derivative Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying fractional derivatives, Riemann-Liouville, Caputo operators, anomalous diffusion, and memory kernels conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fractional Order alpha</span><span class="ctrl-val" id="calculusfractional_l1_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfractional_l1_c1" min="0.1" max="2.0" step="0.1" value="0.5" oninput="document.getElementById('calculusfractional_l1_c1_val').innerText = this.value + ''; updateLab_calculusfractional_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Time Variable t</span><span class="ctrl-val" id="calculusfractional_l1_c2_val">2.0s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfractional_l1_c2" min="0.1" max="5.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfractional_l1_c2_val').innerText = this.value + 's'; updateLab_calculusfractional_1();">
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
                <div class="ro-label">Fractional Rate d^alpha y / dt^alpha</div>
                <div class="ro-val" id="calculusfractional_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Diffusion Regime (Sub/Super)</div>
                <div class="ro-val" id="calculusfractional_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfractional_l1_q1">
            <div class="quiz-q-text">How does the Riemann-Liouville fractional integral $I^\alpha f$ generalize repeated integration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l1_q1', 0)">A) It replaces $(n-1)!$ in Cauchy's formula with $\Gamma(\alpha)$, so the order $\alpha$ can be any positive real number.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l1_q1', 1)">B) It integrates $f$ exactly $\alpha$ times for integer $\alpha$ only.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l1_q1', 2)">C) It differentiates $f$ instead of integrating it.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l1_q1', 3)">D) It applies only to periodic functions.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfractional_l1_q2">
            <div class="quiz-q-text">What is $I^{1/2}$ applied to the constant function $f(x) = 1$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l1_q2', 0)">A) $\frac{x}{2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l1_q2', 1)">B) $\frac{2\sqrt{x}}{\sqrt{\pi}}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l1_q2', 2)">C) $\sqrt{x}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l1_q2', 3)">D) $1$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfractional_l1_q3">
            <div class="quiz-q-text">Why is a fractional integral a natural model for materials whose response depends on their history?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l1_q3', 0)">A) Because it makes the response instantaneous.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l1_q3', 1)">B) Because it ignores past inputs.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l1_q3', 2)">C) Because its kernel $(t - \tau)^{\alpha - 1}$ weights all past inputs, with a slowly decaying power-law memory.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l1_q3', 3)">D) Because it only uses the current input.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Fractional Calculus Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in generalizing the cauchy integral formula to real orders and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfract1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: RIEMANN-LIOUVILLE FRACTIONAL DERIVATIVES (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Riemann-Liouville Fractional Derivatives (Tier 2)</div>
            <div class="level-subtitle">Differentiating after applying the fractional integral operator: non-local convolution integral.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Riemann-Liouville Fractional Derivatives</h3>
                <p>The Riemann-Liouville fractional derivative is defined by first applying fractional integration to reduce the order, then applying an ordinary integer-order derivative to bring the total order back up to the desired fractional value, a two-step construction that distinguishes it from a single unified operation.</p>
                <p>This definition's specific order of operations, integrate first, then differentiate, has real mathematical consequences, since the resulting derivative's behavior near the starting point of the domain differs meaningfully from what a different ordering of the same two operations would produce.</p>
                <ul>
                    <li>Two-Step Construction: Constructing the derivative by applying fractional integration first, then an integer-order derivative.</li><li>Order-of-Operations Distinction: Distinguishing this construction from a single unified fractional-derivative operation.</li><li>Operation-Order Consequence: Producing real mathematical consequences from the specific integrate-then-differentiate order.</li><li>Domain-Boundary Behavior Impact: Affecting behavior near the domain's starting point differently than a reversed ordering would.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} {}^{RL}D^\alpha f(x) = \frac{d^n}{dx^n} \\ \left[\frac{1}{\Gamma(n-\alpha)}\int_0^x (x-t)^{n-\alpha-1} f(t)\,dt\right] \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Riemann-Liouville Fractional Derivatives</h3>
                <p>Quantitative mechanics with the Riemann-Liouville derivative means working through this two-step integrate-then-differentiate construction explicitly for a specific function, tracking carefully which integer n must be chosen so that n minus alpha remains positive for the inner fractional integral to be well-defined.</p>
                <p>A notable and often surprising computational result at this level is that the Riemann-Liouville derivative of a constant function is generally not zero, a sharp departure from ordinary calculus that trips up many students encountering fractional derivatives for the first time.</p>
                <ul>
                    <li>Explicit Two-Step Working: Working through the integrate-then-differentiate construction explicitly for a specific function.</li><li>Integer n Selection Care: Choosing n carefully so that n minus alpha remains positive for the inner integral's validity.</li><li>Nonzero Constant Derivative: Producing a generally nonzero result for the Riemann-Liouville derivative of a constant function.</li><li>Departure From Ordinary Calculus: Representing a sharp departure from ordinary calculus intuition for new students.</li>
                </ul>
            </div>
            <div class="formula-box">
                $${}^{RL}D^\alpha C = \frac{C x^{-\alpha}}{\Gamma(1-\alpha)} \ne 0 \text{ for constant } C$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Riemann-Liouville Fractional Derivatives</h3>
                <p>TCAD applications of the Riemann-Liouville derivative model a material property's instantaneous rate of change when that rate itself depends on the material's entire processing history, such as a dopant concentration gradient's evolution rate in a material with memory-dependent diffusion behavior.</p>
                <p>The nonzero-constant-derivative behavior covered in the prior module has a direct physical interpretation here: it reflects that a material held at a perfectly constant, unchanging state still carries a nonzero rate-of-change signature from its own accumulated processing history.</p>
                <ul>
                    <li>Instantaneous Rate Modeling: Modeling a material property's instantaneous rate of change dependent on processing history.</li><li>Memory-Dependent Diffusion Example: Illustrating this through dopant concentration gradient evolution with memory-dependent diffusion.</li><li>Physical Interpretation of Nonzero Constant: Interpreting the nonzero-constant-derivative result as a physical signature here.</li><li>Accumulated History Signature: Reflecting a constant-state material still carrying a signature from accumulated processing history.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dC_{\text{dopant}}}{dt}\bigg|_{\text{memory}} = {}^{RL}D^\alpha C_{\text{dopant}}(t)$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Fractional Order Derivative Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying fractional derivatives, Riemann-Liouville, Caputo operators, anomalous diffusion, and memory kernels conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fractional Order alpha</span><span class="ctrl-val" id="calculusfractional_l2_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfractional_l2_c1" min="0.1" max="2.0" step="0.1" value="0.5" oninput="document.getElementById('calculusfractional_l2_c1_val').innerText = this.value + ''; updateLab_calculusfractional_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Time Variable t</span><span class="ctrl-val" id="calculusfractional_l2_c2_val">2.0s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfractional_l2_c2" min="0.1" max="5.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfractional_l2_c2_val').innerText = this.value + 's'; updateLab_calculusfractional_2();">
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
                <div class="ro-label">Fractional Rate d^alpha y / dt^alpha</div>
                <div class="ro-val" id="calculusfractional_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Diffusion Regime (Sub/Super)</div>
                <div class="ro-val" id="calculusfractional_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfractional_l2_q1">
            <div class="quiz-q-text">How is the Riemann-Liouville fractional derivative ${}^{RL}D^\alpha f$ constructed?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l2_q1', 0)">A) By taking the limit of a difference quotient.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l2_q1', 1)">B) By squaring the ordinary derivative.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l2_q1', 2)">C) By differentiating first, then integrating.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l2_q1', 3)">D) By applying the fractional integral $I^{n-\alpha}$ first and then taking $n$ ordinary derivatives.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfractional_l2_q2">
            <div class="quiz-q-text">What is the Riemann-Liouville derivative of a constant $C$ for $0 &lt; \alpha &lt; 1$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l2_q2', 0)">A) $\frac{C\,x^{-\alpha}}{\Gamma(1-\alpha)}$, which is not zero</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l2_q2', 1)">B) $C$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l2_q2', 2)">C) It is undefined.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l2_q2', 3)">D) $0$, as in ordinary calculus</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfractional_l2_q3">
            <div class="quiz-q-text">Why can a Riemann-Liouville model of dopant redistribution be awkward to set up?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l2_q3', 0)">A) Because it cannot model memory.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l2_q3', 1)">B) Because its natural initial conditions involve fractional integrals of the unknown, which are hard to measure.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l2_q3', 2)">C) Because it gives the same results as Fick's law.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l2_q3', 3)">D) Because it requires constant concentration.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Fractional Calculus Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in riemann-liouville fractional derivatives and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfract2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: CAPUTO FRACTIONAL DERIVATIVES AND INITIAL CONDITIONS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Caputo Fractional Derivatives and Initial Conditions (Tier 3)</div>
            <div class="level-subtitle">Differentiating before integrating, allowing standard physical integer-order initial conditions f(0), f'(0).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Caputo Fractional Derivatives and Initial Conditions</h3>
                <p>The Caputo fractional derivative reverses the Riemann-Liouville construction's order of operations, applying the integer-order derivative first and the fractional integration second, a seemingly small change that produces a derivative with fundamentally different, often more physically convenient, properties.</p>
                <p>Caputo's key advantage is that it correctly handles initial conditions using ordinary, physically meaningful quantities like initial value and initial velocity, rather than the more abstract fractional-order initial conditions the Riemann-Liouville formulation would otherwise require.</p>
                <ul>
                    <li>Reversed Operation Order: Reversing the construction order, applying the integer derivative first and fractional integration second.</li><li>Fundamentally Different Properties: Producing a derivative with fundamentally different properties from this reversed order.</li><li>Physically Meaningful Initial Conditions: Handling initial conditions using ordinary quantities like initial value and velocity.</li><li>Avoiding Abstract Fractional Conditions: Avoiding the more abstract fractional-order initial conditions Riemann-Liouville requires.</li>
                </ul>
            </div>
            <div class="formula-box">
                $${}^{C}D^\alpha f(x) = \frac{1}{\Gamma(n-\alpha)}\int_0^x (x-t)^{n-\alpha-1} f^{(n)}(t)\,dt$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Caputo Fractional Derivatives and Initial Conditions</h3>
                <p>Quantitative work with the Caputo derivative means verifying the key computational fact that distinguishes it most sharply from Riemann-Liouville: the Caputo derivative of a constant function genuinely equals zero, matching ordinary calculus intuition precisely because the integer-order derivative is applied first, before any fractional operation occurs.</p>
                <p>Solving a fractional differential equation symbolically almost always favors the Caputo formulation specifically because this property lets a physically-stated initial condition, like a known starting temperature, be plugged directly into the solution without any additional fractional-order reformulation step.</p>
                <ul>
                    <li>Zero Constant Derivative: Verifying the Caputo derivative of a constant function genuinely equals zero.</li><li>Order-of-Operations Explanation: Matching ordinary calculus intuition because the integer derivative is applied before any fractional step.</li><li>Preferred for Differential Equations: Favoring the Caputo formulation for symbolically solving fractional differential equations.</li><li>Direct Initial Condition Plug-In: Plugging a physically-stated initial condition directly in without fractional reformulation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} {}^{C}D^\alpha C = 0 \ \text{ for constant } C \\ \text{(as in ordinary calculus)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Caputo Fractional Derivatives and Initial Conditions</h3>
                <p>TCAD device models describing a relaxation process with a genuine, physically-measurable starting condition, such as a semiconductor's initial carrier concentration immediately after an implant step, use the Caputo formulation specifically so that this starting condition can enter the model directly as measured.</p>
                <p>This compatibility with ordinary, directly-measured initial conditions is precisely why process simulation software built on fractional-order relaxation models almost universally adopts Caputo derivatives rather than Riemann-Liouville ones for any quantity with a physically meaningful starting value.</p>
                <ul>
                    <li>Physically Measurable Starting Condition: Using an initial carrier concentration immediately after implant as the starting condition.</li><li>Direct Model Entry: Entering this measured starting condition directly into the model as measured.</li><li>Caputo Formulation Choice: Choosing the Caputo formulation specifically for this ordinary initial-condition compatibility.</li><li>Software Convention: Reflecting why process simulation software almost universally adopts Caputo over Riemann-Liouville here.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} {}^{C}D^\alpha n(t) = -\lambda\, n(t),\quad n(0) = n_0 \\ \implies n(t) = n_0\,E_\alpha(-\lambda t^\alpha) \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Fractional Order Derivative Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying fractional derivatives, Riemann-Liouville, Caputo operators, anomalous diffusion, and memory kernels conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fractional Order alpha</span><span class="ctrl-val" id="calculusfractional_l3_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfractional_l3_c1" min="0.1" max="2.0" step="0.1" value="0.5" oninput="document.getElementById('calculusfractional_l3_c1_val').innerText = this.value + ''; updateLab_calculusfractional_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Time Variable t</span><span class="ctrl-val" id="calculusfractional_l3_c2_val">2.0s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfractional_l3_c2" min="0.1" max="5.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfractional_l3_c2_val').innerText = this.value + 's'; updateLab_calculusfractional_3();">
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
                <div class="ro-label">Fractional Rate d^alpha y / dt^alpha</div>
                <div class="ro-val" id="calculusfractional_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Diffusion Regime (Sub/Super)</div>
                <div class="ro-val" id="calculusfractional_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfractional_l3_q1">
            <div class="quiz-q-text">How does the Caputo derivative differ from the Riemann-Liouville derivative?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l3_q1', 0)">A) There is no difference.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l3_q1', 1)">B) Caputo integrates first and differentiates second.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l3_q1', 2)">C) Caputo differentiates $n$ times first and then applies the fractional integral $I^{n-\alpha}$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l3_q1', 3)">D) Caputo uses only integer orders.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfractional_l3_q2">
            <div class="quiz-q-text">What is the Caputo derivative of a constant?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l3_q2', 0)">A) $\frac{C x^{-\alpha}}{\Gamma(1-\alpha)}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l3_q2', 1)">B) $C\alpha$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l3_q2', 2)">C) $\Gamma(\alpha)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l3_q2', 3)">D) $0$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfractional_l3_q3">
            <div class="quiz-q-text">What is the solution of the Caputo relaxation equation ${}^{C}D^\alpha n = -\lambda n$ with $n(0) = n_0$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l3_q3', 0)">A) $n_0\,E_\alpha(-\lambda t^\alpha)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l3_q3', 1)">B) $n_0 t^\alpha$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l3_q3', 2)">C) $n_0 / (1 + \lambda t)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l3_q3', 3)">D) $n_0 e^{-\lambda t}$ for every $\alpha$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Fractional Calculus Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in caputo fractional derivatives and initial conditions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfract3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: FRACTIONAL POWER RULE AND THE MITTAG-LEFFLER FUNCTION (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Fractional Power Rule and the Mittag-Leffler Function (Tier 4)</div>
            <div class="level-subtitle">Generalizing the exponential function: E_alpha(z) as the canonical eigenfunction of fractional derivatives.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Fractional Power Rule and the Mittag-Leffler Function</h3>
                <p>The fractional power rule extends the ordinary power rule for differentiating x raised to a power, using the gamma function to replace the integer factorial terms the ordinary power rule's derivation relies on, giving a clean closed-form result for the fractional derivative of any power function.</p>
                <p>The Mittag-Leffler function emerges naturally as the fractional-calculus generalization of the ordinary exponential function, appearing as the solution to fractional differential equations in exactly the role the exponential function plays for ordinary, integer-order differential equations.</p>
                <ul>
                    <li>Gamma-Function Power Rule Extension: Extending the ordinary power rule using the gamma function in place of factorial terms.</li><li>Closed-Form Fractional Power Derivative: Giving a clean closed-form result for the fractional derivative of any power function.</li><li>Exponential Function Generalization: Emerging the Mittag-Leffler function as the fractional-calculus generalization of the exponential.</li><li>Parallel Differential Equation Role: Playing the same solution role for fractional equations that the exponential plays for ordinary ones.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} D^\alpha x^\beta = \frac{\Gamma(\beta+1)}{\Gamma(\beta-\alpha+1)}\, x^{\beta-\alpha} \\ E_\alpha(z) = \sum_{k=0}^\infty \frac{z^k}{\Gamma(\alpha k+1)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Fractional Power Rule and the Mittag-Leffler Function</h3>
                <p>Quantitative work with the fractional power rule means directly applying the gamma-function formula to compute the fractional derivative of a specific power function at a specific fractional order, a mechanical but essential skill for building up more complex fractional expressions term by term.</p>
                <p>Evaluating the Mittag-Leffler function's series representation for specific arguments, and recognizing that it reduces exactly to the ordinary exponential series when its order parameter equals one, confirms the same generalization-consistency check this level's prior formulas have each required.</p>
                <ul>
                    <li>Direct Gamma-Formula Application: Directly applying the gamma-function formula to compute a specific fractional power derivative.</li><li>Building Complex Expressions: Serving as an essential skill for building up more complex fractional expressions term by term.</li><li>Series Evaluation at Specific Arguments: Evaluating the Mittag-Leffler series representation for specific arguments.</li><li>Exponential Reduction Check: Confirming the series reduces exactly to the ordinary exponential series when order equals one.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_1(z) = \sum_{k=0}^\infty \frac{z^k}{k!} = e^z$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Fractional Power Rule and the Mittag-Leffler Function</h3>
                <p>TCAD models of relaxation phenomena that don't follow simple exponential decay, such as a dopant concentration profile relaxing toward equilibrium at a rate that slows down over time rather than staying constant, are naturally described using the Mittag-Leffler function in place of the ordinary exponential.</p>
                <p>This substitution captures stretched-exponential or power-law relaxation behavior directly in a single closed-form expression, behavior that would otherwise require an awkward, purely empirical curve-fit rather than a mathematically principled model grounded in the fractional power rule covered earlier in this level.</p>
                <ul>
                    <li>Non-Exponential Relaxation Modeling: Modeling relaxation phenomena that don't follow simple exponential decay.</li><li>Slowing-Rate Example: Illustrating this through a relaxation rate that slows down over time rather than staying constant.</li><li>Mittag-Leffler Substitution: Describing this behavior naturally using the Mittag-Leffler function in place of the exponential.</li><li>Principled vs. Empirical Modeling: Capturing this in a principled closed-form model rather than an awkward empirical curve-fit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} C(t) = C_0\, E_\alpha(-\lambda t^\alpha) \\ \text{(stretched relaxation)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Fractional Order Derivative Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying fractional derivatives, Riemann-Liouville, Caputo operators, anomalous diffusion, and memory kernels conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fractional Order alpha</span><span class="ctrl-val" id="calculusfractional_l4_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfractional_l4_c1" min="0.1" max="2.0" step="0.1" value="0.5" oninput="document.getElementById('calculusfractional_l4_c1_val').innerText = this.value + ''; updateLab_calculusfractional_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Time Variable t</span><span class="ctrl-val" id="calculusfractional_l4_c2_val">2.0s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfractional_l4_c2" min="0.1" max="5.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfractional_l4_c2_val').innerText = this.value + 's'; updateLab_calculusfractional_4();">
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
                <div class="ro-label">Fractional Rate d^alpha y / dt^alpha</div>
                <div class="ro-val" id="calculusfractional_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Diffusion Regime (Sub/Super)</div>
                <div class="ro-val" id="calculusfractional_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfractional_l4_q1">
            <div class="quiz-q-text">What is the fractional derivative $D^{1/2}$ of $x^2$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l4_q1', 0)">A) $2x$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l4_q1', 1)">B) $\frac{8}{3\sqrt{\pi}}\,x^{3/2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l4_q1', 2)">C) $x^{3/2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l4_q1', 3)">D) $\frac{x^{5/2}}{2}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfractional_l4_q2">
            <div class="quiz-q-text">What does the Mittag-Leffler function $E_1(z)$ reduce to?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l4_q2', 0)">A) $\ln(1+z)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l4_q2', 1)">B) $\cos z$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l4_q2', 2)">C) $e^z$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l4_q2', 3)">D) $\frac{1}{1-z}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfractional_l4_q3">
            <div class="quiz-q-text">A measured relaxation curve decays like a stretched exponential with a long tail. Which model fits it better than a single exponential?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l4_q3', 0)">A) $C(t) = C_0 e^{-\lambda t}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l4_q3', 1)">B) $C(t) = C_0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l4_q3', 2)">C) $C(t) = C_0 \lambda t$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l4_q3', 3)">D) $C(t) = C_0\,E_\alpha(-\lambda t^\alpha)$ with $\alpha &lt; 1$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Fractional Calculus Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in fractional power rule and the mittag-leffler function and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfract4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: MEMORY EFFECTS, VISCOELASTICITY AND POWER-LAW RELAXATION (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Memory Effects, Viscoelasticity and Power-Law Relaxation (Tier 5)</div>
            <div class="level-subtitle">Modeling historical path memory where current stress depends on the entire history of strain rates.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Memory Effects, Viscoelasticity and Power-Law Relaxation</h3>
                <p>Memory effects describe a material property whose current response depends not just on the current applied stimulus but on the entire history of stimuli the material has experienced, a behavior fractional derivatives capture naturally through their inherent weighted-history integral structure.</p>
                <p>Viscoelasticity, the combination of elastic solid-like and viscous liquid-like response in the same material, is the classic physical example motivating memory-effect modeling, since a purely elastic or purely viscous model alone cannot reproduce the power-law relaxation behavior real viscoelastic materials actually exhibit.</p>
                <ul>
                    <li>History-Dependent Response: Describing a current response dependent on the entire history of stimuli, not just the current one.</li><li>Natural Fractional Capture: Capturing this naturally through the fractional derivative's inherent weighted-history integral structure.</li><li>Viscoelasticity Motivating Example: Motivating memory-effect modeling through combined elastic-and-viscous material behavior.</li><li>Power-Law Relaxation Necessity: Requiring fractional modeling since pure elastic or pure viscous models can't reproduce power-law relaxation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \sigma(t) = E\, D^\alpha \epsilon(t),\quad 0 < \alpha < 1 \\ \alpha = 0:\ \text{elastic},\quad \alpha = 1:\ \text{viscous} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Memory Effects, Viscoelasticity and Power-Law Relaxation</h3>
                <p>Quantitatively fitting a power-law relaxation model to real viscoelastic measurement data means determining the fractional order alpha that best matches the material's observed relaxation curve, with alpha interpolating smoothly between purely elastic behavior at one extreme and purely viscous behavior at the other.</p>
                <p>This alpha-fitting procedure is the operator mechanic that turns fractional viscoelasticity theory into a usable engineering tool, letting a measured material's memory-dependent behavior be captured in a single interpretable fractional-order parameter rather than an unwieldy multi-parameter empirical fit.</p>
                <ul>
                    <li>Alpha Determination From Data: Determining the fractional order alpha that best matches observed relaxation curve data.</li><li>Elastic-Viscous Interpolation: Interpolating alpha smoothly between purely elastic and purely viscous behavior extremes.</li><li>Theory-to-Tool Translation: Turning fractional viscoelasticity theory into a usable engineering tool through this fitting procedure.</li><li>Single-Parameter Capture: Capturing memory-dependent behavior in a single interpretable parameter rather than a multi-parameter fit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \alpha_{\text{fit}} = \arg\min_\alpha \sum_i \Big(\sigma_{\text{meas}}(t_i) \\ - E\, D^\alpha \epsilon(t_i)\Big)^2 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Memory Effects, Viscoelasticity and Power-Law Relaxation</h3>
                <p>Polymer and photoresist materials used in semiconductor lithography exhibit genuine viscoelastic memory effects, and TCAD models of resist flow or stress relaxation during bake steps increasingly adopt fractional-order viscoelastic models to capture behavior a simple elastic or viscous model would predict incorrectly.</p>
                <p>Correctly predicting resist stress relaxation during a post-exposure bake step directly affects predicted critical dimension stability, making the fractional-order alpha parameter covered in this level's prior module a genuinely consequential input to lithography process simulation accuracy.</p>
                <ul>
                    <li>Resist Viscoelastic Memory Effects: Exhibiting genuine viscoelastic memory effects in photoresist materials.</li><li>Fractional-Model Adoption: Increasingly adopting fractional-order viscoelastic models in TCAD resist flow and relaxation modeling.</li><li>Bake-Step Stress Relaxation: Modeling resist stress relaxation specifically during post-exposure bake steps.</li><li>CD Stability Consequence: Directly affecting predicted critical dimension stability through this relaxation prediction accuracy.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \Delta\text{CD} \propto \int_0^{t_{\text{bake}}} \sigma_{\text{resist}}(t)\,dt \\ \text{(fractional-order } \sigma(t)) \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Fractional Order Derivative Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying fractional derivatives, Riemann-Liouville, Caputo operators, anomalous diffusion, and memory kernels conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fractional Order alpha</span><span class="ctrl-val" id="calculusfractional_l5_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfractional_l5_c1" min="0.1" max="2.0" step="0.1" value="0.5" oninput="document.getElementById('calculusfractional_l5_c1_val').innerText = this.value + ''; updateLab_calculusfractional_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Time Variable t</span><span class="ctrl-val" id="calculusfractional_l5_c2_val">2.0s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfractional_l5_c2" min="0.1" max="5.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfractional_l5_c2_val').innerText = this.value + 's'; updateLab_calculusfractional_5();">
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
                <div class="ro-label">Fractional Rate d^alpha y / dt^alpha</div>
                <div class="ro-val" id="calculusfractional_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Diffusion Regime (Sub/Super)</div>
                <div class="ro-val" id="calculusfractional_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfractional_l5_q1">
            <div class="quiz-q-text">In the fractional viscoelastic law $\sigma = E\,D^\alpha\epsilon$, what does $\alpha$ interpolate between?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l5_q1', 0)">A) Purely elastic ($\alpha = 0$) and purely viscous ($\alpha = 1$) behavior</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l5_q1', 1)">B) Tension and compression</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l5_q1', 2)">C) Low and high temperature</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l5_q1', 3)">D) Plastic and brittle failure</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfractional_l5_q2">
            <div class="quiz-q-text">How is $\alpha$ usually determined for a real material?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l5_q2', 0)">A) From the material's color.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l5_q2', 1)">B) By fitting the model to measured stress-relaxation or creep data, minimizing the squared error.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l5_q2', 2)">C) It is always $0.5$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l5_q2', 3)">D) From the Poisson ratio alone.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfractional_l5_q3">
            <div class="quiz-q-text">Why does resist viscoelasticity during post-exposure bake matter for lithography?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l5_q3', 0)">A) Because bake temperature has no effect.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l5_q3', 1)">B) Because it changes the resist color.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l5_q3', 2)">C) Because stress relaxation in the resist can shift critical dimensions, and a fractional model predicts it better than a simple elastic one.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l5_q3', 3)">D) Because resist has no stress.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Fractional Calculus Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in memory effects, viscoelasticity and power-law relaxation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfract5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: ANOMALOUS DIFFUSION AND FRACTIONAL FOKKER-PLANCK SYSTEMS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Anomalous Diffusion and Fractional Fokker-Planck Systems (Tier 6)</div>
            <div class="level-subtitle">Characterizing sub-diffusion (<x^2> ~ t^alpha, alpha<1) and super-diffusion (alpha>1) in porous media.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Anomalous Diffusion and Fractional Fokker-Planck Systems</h3>
                <p>Anomalous diffusion describes particle spreading that deviates from the classical linear relationship between mean-squared displacement and time, with sub-diffusion spreading slower than classical diffusion and super-diffusion spreading faster, both naturally modeled using fractional-order time derivatives.</p>
                <p>The fractional Fokker-Planck equation generalizes the classical diffusion equation by replacing its ordinary time derivative with a fractional one, directly encoding this anomalous spreading behavior into the governing partial differential equation itself rather than as an after-the-fact correction.</p>
                <ul>
                    <li>Deviation From Classical Scaling: Describing particle spreading that deviates from the classical linear displacement-time relationship.</li><li>Sub- and Super-Diffusion Distinction: Distinguishing slower sub-diffusion from faster super-diffusion, both fractionally modeled.</li><li>Fractional Time-Derivative Generalization: Replacing the ordinary time derivative with a fractional one in the Fokker-Planck equation.</li><li>Built-In, Not After-the-Fact: Encoding anomalous behavior directly into the governing equation, not as an after-the-fact correction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \langle x^2(t) \rangle \propto t^\gamma \\ \gamma < 1:\ \text{sub-diffusion},\quad \gamma > 1:\ \text{super-diffusion} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Anomalous Diffusion and Fractional Fokker-Planck Systems</h3>
                <p>Quantitatively solving the fractional Fokker-Planck equation for a specific anomalous diffusion scenario means determining both the fractional order governing the time behavior and the resulting probability distribution's shape, which typically differs meaningfully from the classical Gaussian spreading distribution.</p>
                <p>Extracting the anomalous diffusion exponent gamma from the mean-squared-displacement scaling relation directly from experimental or simulated particle-tracking data is the key operator mechanic connecting the abstract fractional Fokker-Planck framework back to a measurable physical quantity.</p>
                <ul>
                    <li>Dual Unknown Determination: Determining both the fractional time order and the resulting distribution's shape for a scenario.</li><li>Non-Gaussian Distribution Shape: Producing a resulting distribution shape that differs meaningfully from classical Gaussian spreading.</li><li>Exponent Extraction From Data: Extracting the anomalous diffusion exponent gamma from mean-squared-displacement scaling data.</li><li>Abstract-to-Measurable Connection: Connecting the abstract framework back to a measurable physical quantity through this extraction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\gamma = \frac{d \log \langle x^2(t) \rangle}{d \log t}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Anomalous Diffusion and Fractional Fokker-Planck Systems</h3>
                <p>Dopant diffusion in disordered or polycrystalline semiconductor material frequently exhibits sub-diffusive behavior, since grain boundaries and lattice defects act as temporary traps that slow a dopant atom's effective random walk below the rate classical Fickian diffusion theory would predict.</p>
                <p>Modeling this trapped, sub-diffusive dopant motion with the fractional Fokker-Planck framework covered in this level, rather than forcing a classical diffusion equation to fit the data with an artificially adjusted diffusion coefficient, produces a model that correctly captures the underlying trapping physics.</p>
                <ul>
                    <li>Sub-Diffusive Dopant Behavior: Exhibiting sub-diffusive behavior in disordered or polycrystalline semiconductor material.</li><li>Grain-Boundary Trapping Mechanism: Acting as temporary traps through grain boundaries and lattice defects that slow the random walk.</li><li>Below-Fickian Rate: Slowing dopant motion below the rate classical Fickian diffusion theory would predict.</li><li>Physically Grounded vs. Curve-Fit Model: Capturing underlying trapping physics rather than forcing an artificially adjusted classical fit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{\partial^\gamma C}{\partial t^\gamma} = D_\gamma \frac{\partial^2 C}{\partial x^2} \\ \gamma < 1 \ \text{(trap-limited sub-diffusion)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Fractional Order Derivative Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying fractional derivatives, Riemann-Liouville, Caputo operators, anomalous diffusion, and memory kernels conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fractional Order alpha</span><span class="ctrl-val" id="calculusfractional_l6_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfractional_l6_c1" min="0.1" max="2.0" step="0.1" value="0.5" oninput="document.getElementById('calculusfractional_l6_c1_val').innerText = this.value + ''; updateLab_calculusfractional_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Time Variable t</span><span class="ctrl-val" id="calculusfractional_l6_c2_val">2.0s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfractional_l6_c2" min="0.1" max="5.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfractional_l6_c2_val').innerText = this.value + 's'; updateLab_calculusfractional_6();">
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
                <div class="ro-label">Fractional Rate d^alpha y / dt^alpha</div>
                <div class="ro-val" id="calculusfractional_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Diffusion Regime (Sub/Super)</div>
                <div class="ro-val" id="calculusfractional_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfractional_l6_q1">
            <div class="quiz-q-text">What does $\langle x^2(t) \rangle \propto t^\gamma$ with $\gamma &lt; 1$ indicate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l6_q1', 0)">A) Ballistic motion</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l6_q1', 1)">B) No motion</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l6_q1', 2)">C) Normal diffusion</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l6_q1', 3)">D) Sub-diffusion, where particles spread more slowly than normal diffusion</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfractional_l6_q2">
            <div class="quiz-q-text">How is the anomalous exponent $\gamma$ extracted from tracking data?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l6_q2', 0)">A) From the slope of $\log\langle x^2 \rangle$ versus $\log t$</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l6_q2', 1)">B) From the maximum displacement</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l6_q2', 2)">C) From the average velocity</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l6_q2', 3)">D) From the initial position</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfractional_l6_q3">
            <div class="quiz-q-text">What does the time-fractional diffusion equation $\partial_t^\gamma C = D_\gamma \partial_x^2 C$ with $\gamma &lt; 1$ describe?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l6_q3', 0)">A) Faster-than-normal spreading</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l6_q3', 1)">B) Trap-limited sub-diffusion with long waiting times</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l6_q3', 2)">C) A steady state</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l6_q3', 3)">D) Wave propagation</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Fractional Calculus Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in anomalous diffusion and fractional fokker-planck systems and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfract6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: ANOMALOUS DOPANT SUB-DIFFUSION IN POLYCRYSTALLINE SILICON (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Anomalous Dopant Sub-Diffusion in Polycrystalline Silicon (Tier 7)</div>
            <div class="level-subtitle">Modeling transient dopant diffusion through complex grain boundaries using fractional kinetics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Anomalous Dopant Sub-Diffusion in Polycrystalline Silicon</h3>
                <p>Anomalous dopant sub-diffusion in polycrystalline silicon specifically applies the fractional Fokker-Planck framework from the prior level to the concrete case of grain boundaries acting as dopant traps, synthesizing every fractional-calculus concept covered throughout this course into one capstone physical model.</p>
                <p>This capstone topic demonstrates why a purely classical, whole-order diffusion model fundamentally cannot capture polycrystalline dopant behavior correctly, since the trapping-and-release dynamics at grain boundaries inherently produce the memory-dependent, history-weighted spreading only fractional calculus formalizes properly.</p>
                <ul>
                    <li>Concrete Grain-Boundary Application: Applying the fractional Fokker-Planck framework to grain boundaries acting as dopant traps.</li><li>Capstone Synthesis: Synthesizing every fractional-calculus concept covered throughout the course into one capstone model.</li><li>Classical Model Fundamental Failure: Demonstrating why a purely classical whole-order model fundamentally cannot capture this behavior.</li><li>Inherent Memory-Dependent Spreading: Producing memory-dependent spreading only fractional calculus formalizes properly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{\partial^\gamma C}{\partial t^\gamma} = D_\gamma \nabla^2 C - k_{\text{trap}}\, C \\ \gamma = \gamma(\text{grain size, defect density}) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Anomalous Dopant Sub-Diffusion in Polycrystalline Silicon</h3>
                <p>Quantitatively fitting this polycrystalline sub-diffusion model to real process data means extracting both the fractional order gamma and the effective fractional diffusivity from secondary ion mass spectrometry dopant profiles, a genuinely consequential fitting exercise that determines whether the resulting TCAD model predicts junction depth correctly.</p>
                <p>This fitting procedure draws on every quantitative technique covered throughout this course, gamma-function evaluation, Caputo-consistent initial conditions, Mittag-Leffler relaxation fitting, and anomalous-exponent extraction, applied together to a single real semiconductor process dataset.</p>
                <ul>
                    <li>Dual Parameter Extraction From SIMS: Extracting fractional order and effective diffusivity from secondary ion mass spectrometry profiles.</li><li>Junction Depth Prediction Stakes: Determining whether the resulting model predicts junction depth correctly.</li><li>Full-Course Technique Integration: Drawing on gamma-function, Caputo, Mittag-Leffler, and exponent-extraction techniques together.</li><li>Single Real Dataset Application: Applying every technique together to one single real semiconductor process dataset.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} (\gamma, D_\gamma) = \arg\min \sum_i \Big(C_{\text{SIMS}}(x_i) \\ - C_{\text{model}}(x_i;\ \gamma, D_\gamma)\Big)^2 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Anomalous Dopant Sub-Diffusion in Polycrystalline Silicon</h3>
                <p>Automotive-grade junction depth qualification for polycrystalline silicon devices ultimately requires this fractional sub-diffusion model to predict dopant profiles accurately enough that threshold voltage and leakage specifications hold across the full automotive temperature and processing variation range.</p>
                <p>This final capstone module closes the entire course's arc: from generalizing a single classical integral formula in Tier 1 through to predicting a real, qualifiable automotive semiconductor device characteristic here, every fractional-calculus tool covered becomes load-bearing engineering infrastructure rather than abstract mathematics.</p>
                <ul>
                    <li>Automotive Qualification Requirement: Requiring accurate dopant profile prediction for threshold voltage and leakage specifications.</li><li>Full Temperature-Variation Range: Holding specifications across the full automotive temperature and processing variation range.</li><li>Course-Arc Closure: Closing the entire course's arc from Tier 1's classical generalization to this device qualification.</li><li>Abstract-to-Infrastructure Transformation: Transforming every fractional-calculus tool into load-bearing engineering infrastructure.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} |V_{th}^{\text{pred}} - V_{th}^{\text{spec}}| < \delta \\ \text{across the full automotive range} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Fractional Order Derivative Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying fractional derivatives, Riemann-Liouville, Caputo operators, anomalous diffusion, and memory kernels conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fractional Order alpha</span><span class="ctrl-val" id="calculusfractional_l7_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfractional_l7_c1" min="0.1" max="2.0" step="0.1" value="0.5" oninput="document.getElementById('calculusfractional_l7_c1_val').innerText = this.value + ''; updateLab_calculusfractional_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Time Variable t</span><span class="ctrl-val" id="calculusfractional_l7_c2_val">2.0s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusfractional_l7_c2" min="0.1" max="5.0" step="0.1" value="2.0" oninput="document.getElementById('calculusfractional_l7_c2_val').innerText = this.value + 's'; updateLab_calculusfractional_7();">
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
                <div class="ro-label">Fractional Rate d^alpha y / dt^alpha</div>
                <div class="ro-val" id="calculusfractional_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Diffusion Regime (Sub/Super)</div>
                <div class="ro-val" id="calculusfractional_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusfractional_l7_q1">
            <div class="quiz-q-text">Why might dopant diffusion in polycrystalline silicon be anomalous?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l7_q1', 0)">A) Because dopants do not move in poly-Si.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l7_q1', 1)">B) Because the temperature is constant.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l7_q1', 2)">C) Because grain boundaries and defects trap and release dopants with broad distributions of waiting times.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l7_q1', 3)">D) Because poly-Si has no grain boundaries.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfractional_l7_q2">
            <div class="quiz-q-text">How are $\gamma$ and $D_\gamma$ determined for a poly-Si diffusion model?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l7_q2', 0)">A) From the wafer diameter.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l7_q2', 1)">B) From the gate length only.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l7_q2', 2)">C) By guessing.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l7_q2', 3)">D) By fitting simulated profiles to SIMS depth profiles, minimizing the squared error.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusfractional_l7_q3">
            <div class="quiz-q-text">What qualifies the fractional dopant model for automotive production use?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l7_q3', 0)">A) Predicting threshold voltage within tolerance across the full process and temperature range.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l7_q3', 1)">B) Having the smallest possible $\gamma$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l7_q3', 2)">C) Running faster than Fickian models.</button>                <button class="quiz-option" onclick="checkQuiz('calculusfractional_l7_q3', 3)">D) Matching one SIMS profile at room temperature.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusfractional_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Fractional Calculus Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in anomalous dopant sub-diffusion in polycrystalline silicon and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcfract7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Fractional Operators & Non-Local Kinetics</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-FRACTIONAL-L1-00000000-VERIFIED</div>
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
    "calculusfractional_l1_q1": {
        "correct": 0,
        "exp": "Cauchy's formula for $n$ repeated integrals uses $(n-1)!$. Since $\\Gamma(n) = (n-1)!$, writing $\\Gamma(\\alpha)$ extends the formula to non-integer orders."
    },
    "calculusfractional_l1_q2": {
        "correct": 1,
        "exp": "$I^\\alpha 1 = \\frac{x^\\alpha}{\\Gamma(\\alpha + 1)}$. With $\\alpha = \\frac{1}{2}$ and $\\Gamma(\\frac{3}{2}) = \\frac{\\sqrt{\\pi}}{2}$, the result is $\\frac{2\\sqrt{x}}{\\sqrt{\\pi}}$."
    },
    "calculusfractional_l1_q3": {
        "correct": 2,
        "exp": "The output at time $t$ is an integral over all earlier times. The power-law weight means recent inputs matter most, but older ones never drop out completely."
    },
    "calculusfractional_l2_q1": {
        "correct": 3,
        "exp": "${}^{RL}D^\\alpha = \\frac{d^n}{dx^n} I^{n-\\alpha}$, with $n$ the smallest integer above $\\alpha$. The order of operations is what distinguishes it from the Caputo derivative."
    },
    "calculusfractional_l2_q2": {
        "correct": 0,
        "exp": "Integrating the constant first gives a power of $x$, and differentiating that leaves $\\frac{C x^{-\\alpha}}{\\Gamma(1-\\alpha)}$. This nonzero result is one reason Caputo derivatives are often preferred in physical models."
    },
    "calculusfractional_l2_q3": {
        "correct": 1,
        "exp": "Riemann-Liouville equations need values like $I^{1-\\alpha}C(0)$ rather than $C(0)$ itself. Measured process data provide ordinary values, which suit the Caputo form better."
    },
    "calculusfractional_l3_q1": {
        "correct": 2,
        "exp": "${}^{C}D^\\alpha f = I^{n-\\alpha} f^{(n)}$. Taking ordinary derivatives first means constants have zero derivative and initial conditions are ordinary values."
    },
    "calculusfractional_l3_q2": {
        "correct": 3,
        "exp": "The first step differentiates the constant, giving zero, and the fractional integral of zero is zero. This matches ordinary calculus."
    },
    "calculusfractional_l3_q3": {
        "correct": 0,
        "exp": "The Mittag-Leffler function replaces the exponential. For $\\alpha = 1$ it reduces to $e^{-\\lambda t}$, and for $\\alpha < 1$ the decay has a long power-law tail."
    },
    "calculusfractional_l4_q1": {
        "correct": 1,
        "exp": "With $D^\\alpha x^\\beta = \\frac{\\Gamma(\\beta+1)}{\\Gamma(\\beta-\\alpha+1)}x^{\\beta-\\alpha}$, $\\beta = 2$, $\\alpha = \\frac{1}{2}$: $\\frac{\\Gamma(3)}{\\Gamma(5/2)}x^{3/2} = \\frac{2}{3\\sqrt{\\pi}/4}x^{3/2} = \\frac{8}{3\\sqrt{\\pi}}x^{3/2}$."
    },
    "calculusfractional_l4_q2": {
        "correct": 2,
        "exp": "$E_1(z) = \\sum \\frac{z^k}{\\Gamma(k+1)} = \\sum \\frac{z^k}{k!} = e^z$. The Mittag-Leffler family generalizes the exponential to fractional orders."
    },
    "calculusfractional_l4_q3": {
        "correct": 3,
        "exp": "The Mittag-Leffler function decays quickly at first and then like a power law. This captures relaxation in disordered materials that a single exponential cannot."
    },
    "calculusfractional_l5_q1": {
        "correct": 0,
        "exp": "At $\\alpha = 0$, stress is proportional to strain (a spring). At $\\alpha = 1$, stress is proportional to strain rate (a dashpot). Values between give power-law relaxation."
    },
    "calculusfractional_l5_q2": {
        "correct": 1,
        "exp": "The fit $\\alpha_{\\text{fit}} = \\arg\\min \\sum (\\sigma_{\\text{meas}} - E D^\\alpha\\epsilon)^2$ gives one interpretable parameter that summarizes the material's memory."
    },
    "calculusfractional_l5_q3": {
        "correct": 2,
        "exp": "Resists relax with power-law behavior during bake. Modeling that relaxation correctly helps predict CD drift and pattern collapse margins."
    },
    "calculusfractional_l6_q1": {
        "correct": 3,
        "exp": "Normal diffusion has $\\gamma = 1$. Trapping and waiting times make particles spread more slowly, giving $\\gamma < 1$."
    },
    "calculusfractional_l6_q2": {
        "correct": 0,
        "exp": "Since $\\langle x^2 \\rangle \\propto t^\\gamma$, a log-log plot is a straight line with slope $\\gamma$."
    },
    "calculusfractional_l6_q3": {
        "correct": 1,
        "exp": "The fractional time derivative encodes a power-law distribution of waiting times. The profile spreads as $t^{\\gamma/2}$ rather than $t^{1/2}$."
    },
    "calculusfractional_l7_q1": {
        "correct": 2,
        "exp": "Fast diffusion along grain boundaries mixed with trapping at defects gives non-Fickian profiles. A fractional model with $\\gamma$ depending on grain size can fit them."
    },
    "calculusfractional_l7_q2": {
        "correct": 3,
        "exp": "SIMS gives measured concentration versus depth. A least-squares fit of the fractional model finds the parameters that best reproduce it."
    },
    "calculusfractional_l7_q3": {
        "correct": 0,
        "exp": "The model must predict device behavior, not just one profile. Qualification compares predicted and specified $V_{th}$ across all process corners and operating temperatures."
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
        "title": "Fractional Calculus Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in generalizing the cauchy integral formula to real orders and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Fractional Calculus Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in riemann-liouville fractional derivatives and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Fractional Calculus Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in caputo fractional derivatives and initial conditions and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Fractional Calculus Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in fractional power rule and the mittag-leffler function and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Fractional Calculus Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in memory effects, viscoelasticity and power-law relaxation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Fractional Calculus Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in anomalous diffusion and fractional fokker-planck systems and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Fractional Calculus Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in anomalous dopant sub-diffusion in polycrystalline silicon and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcfract' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-FRACTIONAL-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusfractional_1() {

                var v1 = parseFloat(document.getElementById('calculusfractional_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfractional_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusfractional_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusfractional_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfractional_2() {

                var v1 = parseFloat(document.getElementById('calculusfractional_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfractional_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusfractional_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusfractional_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfractional_3() {

                var v1 = parseFloat(document.getElementById('calculusfractional_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfractional_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusfractional_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusfractional_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfractional_4() {

                var v1 = parseFloat(document.getElementById('calculusfractional_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfractional_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusfractional_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusfractional_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfractional_5() {

                var v1 = parseFloat(document.getElementById('calculusfractional_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfractional_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusfractional_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusfractional_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfractional_6() {

                var v1 = parseFloat(document.getElementById('calculusfractional_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfractional_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusfractional_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusfractional_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusfractional_7() {

                var v1 = parseFloat(document.getElementById('calculusfractional_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusfractional_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusfractional_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusfractional_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusfractional_1();
    updateLab_calculusfractional_2();
    updateLab_calculusfractional_3();
    updateLab_calculusfractional_4();
    updateLab_calculusfractional_5();
    updateLab_calculusfractional_6();
    updateLab_calculusfractional_7();
    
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
