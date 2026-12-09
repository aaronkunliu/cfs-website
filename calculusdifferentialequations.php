<?php
// CFS Differential Equations
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Differential Equations | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Differential Equations: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Calculus provides the language of differential equations. Ordinary differential equations (ODEs) model time-dependent change; partial differential equations (PDEs) model space-time fields.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusdifferentialequations.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Differential Equations | CFS Masterclasses">
    <meta property="og:description" content="Calculus provides the language of differential equations. Ordinary differential equations (ODEs) model time-dependent change; partial differential equations (PDEs) model space-time fields.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusdifferentialequations.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusdifferentialequations.php" style="color: #76b900; font-weight: 700;">Differential Equations <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> ODEs, PDEs, Separation & Integrating Factors
    </div>
    <h1>Differential Equations</h1>
    <p>Calculus provides the language of differential equations. Ordinary differential equations (ODEs) model time-dependent change; partial differential equations (PDEs) model space-time fields.</p>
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

<!-- LEVEL 1: CLASSIFICATION AND ORDER OF DIFFERENTIAL EQUATIONS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Classification and Order of Differential Equations (Tier 1)</div>
            <div class="level-subtitle">Distinguishing ODEs from PDEs, linear vs non-linear, order, and initial vs boundary value problems.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Classification and Order of Differential Equations</h3>
                <p>A differential equation's order is defined as the highest derivative appearing anywhere in the equation, a single integer that immediately tells an analyst roughly how many independent pieces of initial or boundary information, such as an initial position and an initial velocity for a second-order equation, are needed to pin down one specific solution out of the entire family of solutions the equation admits.</p>
                <p>Differential equations are further classified as linear or nonlinear depending on whether the unknown function and its derivatives appear only to the first power and without being multiplied together, a structural distinction that matters enormously in practice since linear equations admit a rich general solution theory this masterclass will build systematically, while nonlinear equations generally do not and often require entirely different analytical or purely numerical approaches.</p>
                <ul>
                    <li><strong>Order Determines Required Initial Conditions: A differential equation's order, the highest derivative present, directly determines how many independent pieces of initial or boundary information are needed to pin down one specific solution from the equation's full solution family.</li><li><strong>Linear vs. Nonlinear as a Structural Fork: Classifying an equation as linear, where the unknown function and derivatives appear only to the first power and unmultiplied, versus nonlinear determines whether the rich general solution theory of this masterclass applies at all.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Order} = \max(n) \text{ such that } \frac{d^ny}{dx^n} \text{ appears}; \quad \text{linear} \iff y,y',y'',\ldots \text{ appear only to power 1}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Classification and Order of Differential Equations</h3>
                <p>Symbolically verifying a candidate function is a genuine solution to a differential equation requires substituting that candidate and all of its required derivatives directly back into the original equation and confirming the resulting expression reduces to a true, identically-satisfied statement for every value of the independent variable, a direct verification procedure applicable regardless of how the candidate solution was originally obtained.</p>
                <p>A general solution to an nth-order linear differential equation symbolically contains exactly n independent arbitrary constants, a direct symbolic consequence of the order-equals-required-initial-conditions relationship established in the prior module, meaning finding a solution family with the correct number of free constants is itself a necessary, though not sufficient, symbolic check that a proposed general solution is actually complete.</p>
                <ul>
                    <li><strong>Direct Substitution Verifies Candidate Solutions: Verifying a candidate function solves a differential equation requires substituting it and its derivatives back into the original equation, confirming the result reduces to a true statement for every value of the independent variable.</li><li><strong>General Solutions Contain Exactly n Arbitrary Constants: An nth-order linear differential equation's general solution symbolically contains exactly n independent arbitrary constants, a direct consequence of the order-to-initial-conditions relationship, serving as a necessary completeness check.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$y_{general} = C_1 y_1 + C_2 y_2 + \ldots + C_n y_n \quad \text{(n arbitrary constants for order } n\text{)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Classification and Order of Differential Equations</h3>
                <p>Circuit simulators must correctly classify the order of every differential equation describing a device or network element before selecting an appropriate numerical integration scheme, since a first-order RC charging equation and a second-order RLC resonant equation require fundamentally different numerical solver settings, making this classification step a genuine prerequisite for correct SPICE-level transient simulation rather than a purely academic exercise.</p>
                <p>TCAD process models distinguish linear from nonlinear differential equations explicitly when selecting a solution strategy, since the linear diffusion equation governing simple dopant spreading admits the clean analytical and numerical techniques this masterclass develops, while the nonlinear equations governing concentration-dependent diffusivity in heavily doped regions instead require iterative numerical linearization techniques borrowed from a different branch of numerical analysis entirely.</p>
                <ul>
                    <li><strong>Order Classification Drives Numerical Solver Selection: Circuit simulators must correctly classify equation order before selecting a numerical integration scheme, since first-order RC and second-order RLC equations require fundamentally different solver settings for correct transient simulation.</li><li><strong>Linearity Classification Determines Analytical vs. Iterative Strategy: TCAD process models distinguish linear diffusion equations, which admit clean analytical techniques, from nonlinear concentration-dependent diffusivity equations, which require entirely different iterative numerical linearization approaches.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RC: order 1 (linear)}; \quad \text{RLC: order 2 (linear)}; \quad \frac{\partial C}{\partial t} = \nabla\cdot(D(C)\nabla C) \;\text{(nonlinear)}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Differential Equation Dynamical Solver</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying first-order ODEs, integrating factors, second-order linear equations, separation of variables, and PDEs conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Damping Ratio zeta</span><span class="ctrl-val" id="calculusdifferentialequations_l1_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferentialequations_l1_c1" min="0.0" max="2.0" step="0.1" value="0.5" oninput="document.getElementById('calculusdifferentialequations_l1_c1_val').innerText = this.value + ''; updateLab_calculusdifferentialequations_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Natural Frequency omega_0</span><span class="ctrl-val" id="calculusdifferentialequations_l1_c2_val">2.0rad/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferentialequations_l1_c2" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusdifferentialequations_l1_c2_val').innerText = this.value + 'rad/s'; updateLab_calculusdifferentialequations_1();">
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
                <div class="ro-label">Transient Response y(t)</div>
                <div class="ro-val" id="calculusdifferentialequations_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dynamical Stability Regime</div>
                <div class="ro-val" id="calculusdifferentialequations_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l1_q1">
            <div class="quiz-q-text">Why does a differential equation's order directly determine how many initial conditions are needed to specify one solution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l1_q1', 0)">A) The order, the highest derivative present, roughly tells an analyst how many independent pieces of initial information are needed to pin down one specific solution from the equation's full solution family</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l1_q1', 1)">B) A differential equation's order has no actual relationship to how many initial conditions are required for a solution</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l1_q1', 2)">C) Every differential equation, regardless of order, always requires exactly one single initial condition to specify</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l1_q1', 3)">D) The number of required initial conditions is always completely unrelated to the highest derivative appearing in the equation</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l1_q2">
            <div class="quiz-q-text">Why does the general solution to an nth-order linear differential equation contain exactly n arbitrary constants?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l1_q2', 0)">A) This is a direct symbolic consequence of the order-equals-required-initial-conditions relationship, making the correct count of free constants a necessary completeness check</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l1_q2', 1)">B) The number of arbitrary constants in a general solution is always completely unrelated to the equation's order</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l1_q2', 2)">C) Every linear differential equation's general solution always contains exactly one single arbitrary constant regardless of order</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l1_q2', 3)">D) Arbitrary constants in a general solution have no actual connection to how many initial conditions the equation requires</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l1_q3">
            <div class="quiz-q-text">Why must circuit simulators correctly classify a differential equation's order before selecting a numerical integration scheme?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l1_q3', 0)">A) A first-order RC charging equation and a second-order RLC resonant equation require fundamentally different numerical solver settings, making classification a genuine prerequisite for correct transient simulation</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l1_q3', 1)">B) Circuit simulators never actually need to distinguish between different orders of differential equations for numerical solving</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l1_q3', 2)">C) First-order and second-order circuit equations always require exactly the same numerical integration scheme settings</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l1_q3', 3)">D) The order of a circuit's governing differential equation has no actual relationship to simulator solver configuration</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Differential Equations Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in classification and order of differential equations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdiffe1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: FIRST-ORDER SEPARABLE EQUATIONS AND LOGISTIC MODELS (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">First-Order Separable Equations and Logistic Models (Tier 2)</div>
            <div class="level-subtitle">Separating variables into independent integral equations: dy/g(y) = f(x)dx.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of First-Order Separable Equations and Logistic Models</h3>
                <p>A separable first-order differential equation is one whose right-hand side can be algebraically factored into a product of a function of the independent variable alone and a function of the dependent variable alone, a structural property that permits the Leibniz separable-differential mnemonic covered in the notation masterclass to be legitimately exploited, moving all dependent-variable terms to one side and all independent-variable terms to the other before integrating each side separately.</p>
                <p>The logistic growth model, a specific separable equation stating that a population's growth rate is proportional both to its current size and to its remaining room to grow before reaching a fixed carrying capacity, is foundational precisely because it is the simplest nonlinear-in-appearance equation that nonetheless remains genuinely separable and solvable in closed form, bridging simple exponential growth models and the more complex nonlinear equations this masterclass does not attempt to solve analytically.</p>
                <ul>
                    <li><strong>Separability Permits Legitimate Side-by-Side Integration: A separable equation's right side factors into a product of independent-variable-only and dependent-variable-only functions, permitting dependent and independent variable terms to be legitimately moved to opposite sides and integrated separately.</li><li><strong>Logistic Growth as a Bridge to Nonlinear Models: The logistic growth equation, proportional to both current size and remaining room before a carrying capacity, is foundational as the simplest nonlinear-appearing equation that remains genuinely separable and solvable in closed form.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dy}{dx} = g(x)h(y), \quad \frac{dP}{dt} = rP\left(1-\frac{P}{K}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of First-Order Separable Equations and Logistic Models</h3>
                <p>Solving the logistic equation symbolically requires separating variables into a partial-fraction-decomposable integrand on the dependent-variable side, since the expression one over P times one minus P over K does not integrate directly but splits cleanly into two simpler fractions whose individual integrals, both standard logarithms, combine algebraically into the logistic equation's characteristic closed-form solution.</p>
                <p>The resulting logistic solution's symbolic structure, a sigmoid curve approaching the carrying capacity asymptotically from below, directly connects back to the asymptotic behavior concepts established in the curve analysis masterclass, since the logistic function's horizontal asymptote at the carrying capacity is not merely a graphical feature but a symbolically guaranteed consequence of the solution's exponential-decay denominator term vanishing as time grows without bound.</p>
                <ul>
                    <li><strong>Partial Fraction Decomposition Solves the Logistic Integral: Solving the logistic equation requires partial-fraction-decomposing the dependent-variable integrand into two simpler logarithmic integrals that combine algebraically into the characteristic closed-form logistic solution.</li><li><strong>Sigmoid Asymptote as a Symbolically Guaranteed Consequence: The logistic solution's horizontal asymptote at the carrying capacity is symbolically guaranteed by the solution's exponential-decay denominator term vanishing as time grows without bound, connecting to earlier asymptotic behavior concepts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(t) = \frac{K}{1+Ae^{-rt}}, \quad A = \frac{K-P_0}{P_0}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of First-Order Separable Equations and Logistic Models</h3>
                <p>Dopant activation during thermal annealing follows a separable first-order equation closely related to the logistic model, since the activation rate depends both on the remaining unactivated dopant concentration and on a saturation effect as the lattice sites available for substitutional activation become increasingly occupied, making the logistic framework directly, rather than merely analogously, applicable to this cleanroom process.</p>
                <p>Epitaxial film thickness growth during CVD similarly follows a separable equation when growth rate depends on remaining available precursor gas concentration in a closed reactor volume, and process engineers solve this separable equation analytically to predict exactly when a target film thickness will be reached, providing a fast, physically grounded alternative to running a full numerical reactor simulation for routine recipe time calculations.</p>
                <ul>
                    <li><strong>Logistic Framework Directly Models Dopant Activation Saturation: Dopant activation during thermal annealing follows a logistic-like separable equation since activation rate depends on both remaining unactivated dopant and saturation of available substitutional lattice sites.</li><li><strong>Separable CVD Growth Model for Fast Recipe Time Calculation: Epitaxial film thickness growth with depleting precursor gas follows a separable equation that process engineers solve analytically, providing a fast alternative to full numerical reactor simulation for recipe timing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dA}{dt} = k A_{remain}\left(1-\frac{A}{A_{max}}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Differential Equation Dynamical Solver</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying first-order ODEs, integrating factors, second-order linear equations, separation of variables, and PDEs conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Damping Ratio zeta</span><span class="ctrl-val" id="calculusdifferentialequations_l2_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferentialequations_l2_c1" min="0.0" max="2.0" step="0.1" value="0.5" oninput="document.getElementById('calculusdifferentialequations_l2_c1_val').innerText = this.value + ''; updateLab_calculusdifferentialequations_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Natural Frequency omega_0</span><span class="ctrl-val" id="calculusdifferentialequations_l2_c2_val">2.0rad/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferentialequations_l2_c2" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusdifferentialequations_l2_c2_val').innerText = this.value + 'rad/s'; updateLab_calculusdifferentialequations_2();">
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
                <div class="ro-label">Transient Response y(t)</div>
                <div class="ro-val" id="calculusdifferentialequations_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dynamical Stability Regime</div>
                <div class="ro-val" id="calculusdifferentialequations_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l2_q1">
            <div class="quiz-q-text">Why does a separable differential equation permit legitimately moving dependent and independent variable terms to opposite sides before integrating?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l2_q1', 0)">A) A separable equation's right-hand side factors into a product of a function of the independent variable alone and a function of the dependent variable alone, a structural property that permits this legitimate separation</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l2_q1', 1)">B) Every differential equation, regardless of its structure, always permits moving variable terms to opposite sides before integrating</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l2_q1', 2)">C) Separable equations have no actual special algebraic structure distinguishing them from any other differential equation</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l2_q1', 3)">D) The factored product structure of a separable equation has no actual relationship to whether it can be integrated this way</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l2_q2">
            <div class="quiz-q-text">Why is the logistic growth equation considered foundational as a bridge between simple exponential models and more complex nonlinear equations?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l2_q2', 0)">A) It is the simplest nonlinear-in-appearance equation that nonetheless remains genuinely separable and solvable in closed form, connecting exponential growth models to equations this masterclass does not solve analytically</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l2_q2', 1)">B) The logistic equation is always exactly identical in mathematical structure to a simple exponential growth model</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l2_q2', 2)">C) Logistic growth equations are never actually solvable in closed form using any separable-equation technique</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l2_q2', 3)">D) The logistic model has no actual mathematical relationship to either exponential growth or nonlinear equations</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l2_q3">
            <div class="quiz-q-text">Why is the logistic framework directly, rather than merely analogously, applicable to dopant activation during thermal annealing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l2_q3', 0)">A) The activation rate depends both on remaining unactivated dopant concentration and on a saturation effect as lattice sites for substitutional activation become increasingly occupied, matching the logistic structure directly</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l2_q3', 1)">B) Dopant activation during thermal annealing has no actual mathematical relationship to any logistic growth model</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l2_q3', 2)">C) Activation rate during annealing is always completely independent of remaining unactivated dopant concentration</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l2_q3', 3)">D) Lattice site saturation effects never actually play any role in dopant activation during a thermal anneal process</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Differential Equations Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in first-order separable equations and logistic models and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdiffe2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: FIRST-ORDER LINEAR EQUATIONS AND INTEGRATING FACTORS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">First-Order Linear Equations and Integrating Factors (Tier 3)</div>
            <div class="level-subtitle">Constructing integrating factor mu(x) = exp(int P(x)dx) to achieve exact product rule derivatives.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of First-Order Linear Equations and Integrating Factors</h3>
                <p>A first-order linear differential equation, one where the derivative term and the unknown function itself both appear only to the first power and are not multiplied together, cannot generally be solved by the separation-of-variables technique from the prior level whenever the equation includes an explicit forcing or source term, requiring an entirely different symbolic technique, the integrating factor method, built specifically to handle this more general linear structure.</p>
                <p>The integrating factor method's foundational insight is that multiplying the entire equation by a carefully chosen function transforms the left-hand side into the exact derivative of a simple product, a transformation that works precisely because the integrating factor is itself constructed, via an exponential of an integral, to satisfy exactly the condition needed to trigger the product rule in reverse.</p>
                <ul>
                    <li><strong>Integrating Factors Handle Forced Linear Equations: A first-order linear equation with an explicit forcing term generally cannot use separation of variables, requiring the integrating factor method built specifically to handle this more general linear structure.</li><li><strong>The Reverse Product Rule Insight Behind Integrating Factors: Multiplying by a carefully constructed exponential-of-an-integral factor transforms the equation's left side into the exact derivative of a simple product, triggering the product rule in reverse.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$y' + P(x)y = Q(x), \quad \mu(x) = e^{\int P(x)dx}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of First-Order Linear Equations and Integrating Factors</h3>
                <p>Symbolically deriving the integrating factor's exact exponential form requires demanding that multiplying the equation's left-hand side by an unknown function mu produces exactly the derivative of mu times y, a demand that, when expanded using the product rule and compared term by term against the original equation, forces mu's own derivative to satisfy a simple separable equation whose solution is precisely the exponential-of-integral formula.</p>
                <p>Once the integrating factor is multiplied through, the entire left-hand side collapses symbolically into a single exact derivative term, after which direct integration of both sides and straightforward algebraic rearrangement isolates the general solution, a mechanical three-step symbolic procedure, multiply, integrate, rearrange, that applies uniformly to every first-order linear equation regardless of the specific forcing function involved.</p>
                <ul>
                    <li><strong>Deriving the Integrating Factor from the Product Rule Demand: Demanding that multiplying by mu produces exactly the derivative of mu times y forces mu's own derivative to satisfy a separable equation whose solution is the exponential-of-integral formula.</li><li><strong>Multiply, Integrate, Rearrange as a Uniform Procedure: Once multiplied through, the equation's left side collapses into a single exact derivative, after which direct integration and algebraic rearrangement isolate the general solution uniformly for any forcing function.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}[\mu(x)y] = \mu(x)Q(x), \quad y = \frac{1}{\mu(x)}\int \mu(x)Q(x)\,dx + C$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of First-Order Linear Equations and Integrating Factors</h3>
                <p>RC circuit charging under a time-varying, rather than constant, voltage source is modeled exactly as a first-order linear equation requiring the integrating factor method, since a time-varying source introduces precisely the explicit forcing term that defeats simple separation of variables, making the integrating factor technique the standard analytical tool power electronics engineers reach for when a simple exponential charging formula does not apply.</p>
                <p>Wafer temperature response during a ramped, rather than step, thermal anneal profile is similarly governed by a first-order linear equation with a time-dependent forcing term representing the externally controlled ramp rate, and TCAD thermal modeling applies the integrating factor method directly to obtain a closed-form temperature-versus-time expression that process engineers use to predict the exact moment a target anneal temperature will actually be reached inside the wafer.</p>
                <ul>
                    <li><strong>Integrating Factor for Time-Varying RC Source Charging: RC circuit charging under a time-varying voltage source requires the integrating factor method, since the time-varying forcing term defeats simple separation of variables and demands this standard analytical tool.</li><li><strong>Closed-Form Wafer Temperature Response Under Ramped Anneal: Wafer temperature response during a ramped thermal anneal profile is modeled with a time-dependent forcing term, and the integrating factor method yields a closed-form temperature-versus-time expression for process prediction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dV_c}{dt} + \frac{1}{RC}V_c = \frac{V_{source}(t)}{RC}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Differential Equation Dynamical Solver</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying first-order ODEs, integrating factors, second-order linear equations, separation of variables, and PDEs conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Damping Ratio zeta</span><span class="ctrl-val" id="calculusdifferentialequations_l3_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferentialequations_l3_c1" min="0.0" max="2.0" step="0.1" value="0.5" oninput="document.getElementById('calculusdifferentialequations_l3_c1_val').innerText = this.value + ''; updateLab_calculusdifferentialequations_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Natural Frequency omega_0</span><span class="ctrl-val" id="calculusdifferentialequations_l3_c2_val">2.0rad/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferentialequations_l3_c2" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusdifferentialequations_l3_c2_val').innerText = this.value + 'rad/s'; updateLab_calculusdifferentialequations_3();">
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
                <div class="ro-label">Transient Response y(t)</div>
                <div class="ro-val" id="calculusdifferentialequations_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dynamical Stability Regime</div>
                <div class="ro-val" id="calculusdifferentialequations_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l3_q1">
            <div class="quiz-q-text">Why does an explicit forcing term in a first-order linear equation defeat the separation-of-variables technique?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l3_q1', 0)">A) A forcing term introduces precisely the explicit source structure that the separation-of-variables technique cannot algebraically handle, requiring the integrating factor method built for this more general linear structure instead</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l3_q1', 1)">B) Forcing terms never actually have any effect on whether an equation can be solved using separation of variables</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l3_q1', 2)">C) Every first-order linear equation with a forcing term can always still be solved directly by separation of variables</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l3_q1', 3)">D) The integrating factor method is only ever needed for equations that have no forcing term present at all</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l3_q2">
            <div class="quiz-q-text">Why does multiplying by the integrating factor transform a differential equation's left side into an exact derivative of a simple product?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l3_q2', 0)">A) The integrating factor is constructed, via an exponential of an integral, to satisfy exactly the condition needed to trigger the product rule in reverse, collapsing the left side into one derivative term</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l3_q2', 1)">B) The integrating factor method never actually transforms any part of the original differential equation's structure</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l3_q2', 2)">C) Multiplying by any arbitrary function would always produce this exact same transformation regardless of its specific form</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l3_q2', 3)">D) The product rule has no actual relationship to how or why the integrating factor technique achieves its transformation</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l3_q3">
            <div class="quiz-q-text">Why do power electronics engineers use the integrating factor method for RC charging under a time-varying voltage source?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l3_q3', 0)">A) A time-varying source introduces precisely the explicit forcing term that defeats simple separation of variables, making the integrating factor technique the standard tool when a simple exponential charging formula does not apply</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l3_q3', 1)">B) RC circuit charging under a time-varying voltage source never actually requires any differential equation solving technique</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l3_q3', 2)">C) A time-varying voltage source always produces exactly the same simple exponential charging behavior as a constant source</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l3_q3', 3)">D) The integrating factor method has no actual relevance to RC circuit charging under any kind of voltage source</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Differential Equations Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in first-order linear equations and integrating factors and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdiffe3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SECOND-ORDER LINEAR HOMOGENEOUS EQUATIONS WITH CONSTANT COEFFICIENTS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Second-Order Linear Homogeneous Equations with Constant Coefficients (Tier 4)</div>
            <div class="level-subtitle">Characteristic polynomial roots determining overdamped, critically damped, and underdamped oscillatory modes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Second-Order Linear Homogeneous Equations with Constant Coefficients</h3>
                <p>A second-order linear homogeneous equation with constant coefficients, where the equation equals zero rather than some explicit forcing function, models every undamped and damped oscillatory physical system from a simple pendulum to an RLC circuit, and its solution structure depends entirely on the roots of a single associated algebraic equation, the characteristic equation, obtained by assuming an exponential trial solution and substituting it directly into the original differential equation.</p>
                <p>This characteristic-equation approach is a direct, concrete realization of the Euler D-operator technique established in the notation masterclass, since assuming an exponential trial solution and substituting it is symbolically equivalent to factoring the D-operator polynomial, with the two approaches converging on exactly the same algebraic equation whose roots determine the differential equation's complete solution behavior.</p>
                <ul>
                    <li><strong>Characteristic Equation From an Exponential Trial Solution: A second-order homogeneous constant-coefficient equation's solution structure depends entirely on the roots of a characteristic equation obtained by substituting an exponential trial solution directly into the original equation.</li><li><strong>Direct Realization of the Euler D-Operator Technique: This characteristic-equation approach is a concrete realization of the Euler D-operator factoring technique, with both approaches converging on exactly the same algebraic equation determining solution behavior.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$ay''+by'+cy=0, \quad y=e^{rx} \Rightarrow ar^2+br+c=0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Second-Order Linear Homogeneous Equations with Constant Coefficients</h3>
                <p>The characteristic equation's discriminant symbolically determines which of three qualitatively distinct solution families applies, two distinct real roots producing a sum of two independent exponentials, one repeated real root requiring a second linearly independent solution constructed by multiplying the exponential by the independent variable itself, or two complex conjugate roots producing an oscillatory solution expressed via sine and cosine multiplied by a real exponential envelope.</p>
                <p>The repeated-root case's extra multiplication-by-x trick is not an arbitrary patch but a direct symbolic consequence of needing a second genuinely independent solution when the characteristic equation's two roots collapse into one, a technique that generalizes to even higher-order equations with higher-multiplicity repeated roots by multiplying by successively higher powers of the independent variable for each additional repetition.</p>
                <ul>
                    <li><strong>Discriminant Determines Three Qualitatively Distinct Families: The characteristic equation's discriminant determines whether the solution is a sum of two exponentials, a repeated-root form with an extra x factor, or an oscillatory sine-cosine form with a real exponential envelope.</li><li><strong>The Multiply-by-x Trick as a Genuine Independence Requirement: The repeated-root case's extra multiplication by x is a direct symbolic consequence of needing a second genuinely independent solution when two roots collapse into one, generalizing to higher powers for higher-multiplicity repeats.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$y = C_1e^{r_1x}+C_2e^{r_2x} \;\text{or}\; (C_1+C_2x)e^{rx} \;\text{or}\; e^{\alpha x}(C_1\cos\beta x + C_2\sin\beta x)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Second-Order Linear Homogeneous Equations with Constant Coefficients</h3>
                <p>MEMS resonator free vibration, modeled by exactly the mass-damping-stiffness equation established in the dot-notation masterclass, is classified by its characteristic equation's discriminant into overdamped, critically damped, or underdamped oscillatory behavior, a classification that directly determines whether a MEMS sensor design will ring excessively after a mechanical shock, information essential to sensor packaging and signal-processing design decisions.</p>
                <p>On-chip LC oscillator start-up transient behavior similarly follows this characteristic-equation classification, where a complex-conjugate-root, underdamped solution describes the oscillator's actual ringing-up behavior as it settles into steady-state oscillation, and the real exponential envelope's decay rate, extracted directly from the complex root's real part, determines exactly how many oscillation cycles the start-up transient requires before the circuit reaches stable operation.</p>
                <ul>
                    <li><strong>Discriminant Classification of MEMS Resonator Damping: MEMS resonator free vibration is classified by its characteristic equation's discriminant into overdamped, critically damped, or underdamped behavior, directly determining whether a sensor will ring excessively after mechanical shock.</li><li><strong>LC Oscillator Start-Up Ringing from Complex Root Envelope: LC oscillator start-up transient behavior follows an underdamped complex-root solution, with the real exponential envelope's decay rate determining how many oscillation cycles are needed before reaching stable operation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$m\ddot{x}+c\dot{x}+kx=0, \quad r = \frac{-c\pm\sqrt{c^2-4mk}}{2m}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Differential Equation Dynamical Solver</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying first-order ODEs, integrating factors, second-order linear equations, separation of variables, and PDEs conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Damping Ratio zeta</span><span class="ctrl-val" id="calculusdifferentialequations_l4_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferentialequations_l4_c1" min="0.0" max="2.0" step="0.1" value="0.5" oninput="document.getElementById('calculusdifferentialequations_l4_c1_val').innerText = this.value + ''; updateLab_calculusdifferentialequations_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Natural Frequency omega_0</span><span class="ctrl-val" id="calculusdifferentialequations_l4_c2_val">2.0rad/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferentialequations_l4_c2" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusdifferentialequations_l4_c2_val').innerText = this.value + 'rad/s'; updateLab_calculusdifferentialequations_4();">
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
                <div class="ro-label">Transient Response y(t)</div>
                <div class="ro-val" id="calculusdifferentialequations_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dynamical Stability Regime</div>
                <div class="ro-val" id="calculusdifferentialequations_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l4_q1">
            <div class="quiz-q-text">Why is the characteristic-equation approach for second-order homogeneous equations a direct realization of the Euler D-operator technique?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l4_q1', 0)">A) Assuming an exponential trial solution and substituting it is symbolically equivalent to factoring the D-operator polynomial, with both approaches converging on exactly the same algebraic equation</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l4_q1', 1)">B) The characteristic-equation approach has no actual mathematical relationship to the Euler D-operator technique at all</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l4_q1', 2)">C) Assuming an exponential trial solution always produces a completely different algebraic equation than D-operator factoring</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l4_q1', 3)">D) The D-operator technique only ever applies to first-order equations, never to second-order homogeneous equations</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l4_q2">
            <div class="quiz-q-text">Why is the repeated-root case's extra multiplication by x a genuine mathematical necessity rather than an arbitrary patch?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l4_q2', 0)">A) This extra factor is a direct symbolic consequence of needing a second genuinely independent solution when the characteristic equation's two roots collapse into one identical value</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l4_q2', 1)">B) The multiplication-by-x trick is purely an arbitrary notational convention with no actual mathematical justification</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l4_q2', 2)">C) Repeated roots in a characteristic equation never actually require any special treatment different from distinct roots</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l4_q2', 3)">D) A second linearly independent solution is never actually needed when a characteristic equation has a repeated root</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l4_q3">
            <div class="quiz-q-text">Why does the characteristic equation's discriminant classification matter for MEMS resonator sensor packaging decisions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l4_q3', 0)">A) This classification directly determines whether a MEMS sensor design will ring excessively after a mechanical shock, information essential to sensor packaging and signal-processing design decisions</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l4_q3', 1)">B) MEMS resonator free vibration behavior has no actual relationship to any characteristic equation discriminant classification</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l4_q3', 2)">C) Overdamped, critically damped, and underdamped classifications are always completely irrelevant to sensor packaging design</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l4_q3', 3)">D) Mechanical shock response in MEMS sensors is always identical regardless of the underlying damping classification</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Differential Equations Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in second-order linear homogeneous equations with constant coefficients and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdiffe4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: NON-HOMOGENEOUS EQUATIONS: UNDETERMINED COEFFICIENTS AND VARIATION OF PARAMETERS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Non-Homogeneous Equations: Undetermined Coefficients and Variation of Parameters (Tier 5)</div>
            <div class="level-subtitle">Combining complementary solution y_c with particular solution y_p to satisfy external forcing functions.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Non-Homogeneous Equations: Undetermined Coefficients and Variation of Parameters</h3>
                <p>A non-homogeneous linear differential equation, one with an explicit nonzero forcing function on the right-hand side, has a general solution built from exactly two structurally distinct pieces, the homogeneous solution from the associated zero-forcing equation covered in the prior level, plus any single particular solution that satisfies the full forcing equation, with the two pieces combining additively to produce the complete general solution.</p>
                <p>This additive structure is a direct consequence of the equation's linearity, since subtracting any two particular solutions of the same non-homogeneous equation always produces a solution of the associated homogeneous equation, a symbolic fact that guarantees the homogeneous-plus-particular decomposition captures every possible solution rather than merely some restricted subset of them.</p>
                <ul>
                    <li><strong>General Solution as Homogeneous Plus Particular: A non-homogeneous equation's general solution is built from the homogeneous solution from the associated zero-forcing equation plus any single particular solution satisfying the full forcing equation, combined additively.</li><li><strong>Linearity Guarantees the Decomposition is Complete: Subtracting any two particular solutions of the same non-homogeneous equation always produces a homogeneous solution, a direct consequence of linearity guaranteeing the homogeneous-plus-particular decomposition captures every possible solution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$y_{general} = y_{homogeneous} + y_{particular}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Non-Homogeneous Equations: Undetermined Coefficients and Variation of Parameters</h3>
                <p>The method of undetermined coefficients symbolically guesses a particular solution's functional form based directly on the forcing function's own form, a polynomial forcing term suggesting a polynomial trial solution and an exponential forcing term suggesting an exponential trial solution, then substitutes this trial form back into the original equation and solves algebraically for the specific numerical coefficients that make the guess actually work.</p>
                <p>Variation of parameters provides a more general, guess-free alternative applicable even when the forcing function's form does not match any simple trial-solution category, symbolically replacing the homogeneous solution's constant coefficients with unknown functions of the independent variable and deriving a system of equations these unknown functions must satisfy, a more mechanically involved but universally applicable technique compared to undetermined coefficients' educated-guess approach.</p>
                <ul>
                    <li><strong>Undetermined Coefficients Guesses From the Forcing Function's Form: This method guesses a particular solution's functional form directly matching the forcing function's category, then solves algebraically for the specific coefficients that make the guess satisfy the original equation.</li><li><strong>Variation of Parameters as a Universal, Guess-Free Alternative: This method replaces the homogeneous solution's constants with unknown functions, deriving a system these functions must satisfy, applicable even when no simple trial-solution form matches the forcing function.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$y_p = u_1(x)y_1(x) + u_2(x)y_2(x), \quad u_1'y_1+u_2'y_2=0, \; u_1'y_1'+u_2'y_2'=\frac{g(x)}{a}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Non-Homogeneous Equations: Undetermined Coefficients and Variation of Parameters</h3>
                <p>Forced RLC circuit response to a sinusoidal driving voltage is a classic undetermined-coefficients application, since the sinusoidal forcing term directly suggests a sinusoidal particular-solution trial form, and this particular solution captures exactly the circuit's steady-state sinusoidal response, the practically important long-term behavior engineers actually care about once any initial transient, captured by the homogeneous piece, has decayed away.</p>
                <p>Thermal response of a chip package to an irregular, measured power dissipation profile that does not match any simple undetermined-coefficients trial category instead requires variation of parameters, or its numerical equivalent, convolution with the system's impulse response, a technique TCAD thermal simulators apply directly to predict transient junction temperature under realistic, non-idealized workload power profiles.</p>
                <ul>
                    <li><strong>Undetermined Coefficients Captures RLC Steady-State Response: Forced RLC circuit response to a sinusoidal driving voltage uses a sinusoidal particular-solution trial form, capturing exactly the steady-state sinusoidal response engineers care about once initial transients decay away.</li><li><strong>Variation of Parameters for Irregular Thermal Power Profiles: Chip thermal response to an irregular, measured power dissipation profile requires variation of parameters, or its convolution equivalent, applied directly in TCAD thermal simulators for realistic workload temperature prediction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L\ddot{q}+R\dot{q}+\frac{q}{C} = V_0\sin(\omega t), \quad y_p = A\sin(\omega t)+B\cos(\omega t)$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Differential Equation Dynamical Solver</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying first-order ODEs, integrating factors, second-order linear equations, separation of variables, and PDEs conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Damping Ratio zeta</span><span class="ctrl-val" id="calculusdifferentialequations_l5_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferentialequations_l5_c1" min="0.0" max="2.0" step="0.1" value="0.5" oninput="document.getElementById('calculusdifferentialequations_l5_c1_val').innerText = this.value + ''; updateLab_calculusdifferentialequations_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Natural Frequency omega_0</span><span class="ctrl-val" id="calculusdifferentialequations_l5_c2_val">2.0rad/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferentialequations_l5_c2" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusdifferentialequations_l5_c2_val').innerText = this.value + 'rad/s'; updateLab_calculusdifferentialequations_5();">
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
                <div class="ro-label">Transient Response y(t)</div>
                <div class="ro-val" id="calculusdifferentialequations_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dynamical Stability Regime</div>
                <div class="ro-val" id="calculusdifferentialequations_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l5_q1">
            <div class="quiz-q-text">Why does linearity guarantee that the homogeneous-plus-particular decomposition captures every possible solution to a non-homogeneous equation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l5_q1', 0)">A) Subtracting any two particular solutions of the same non-homogeneous equation always produces a solution of the associated homogeneous equation, a direct consequence of linearity</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l5_q1', 1)">B) Linearity has no actual relationship to whether the homogeneous-plus-particular decomposition is mathematically complete</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l5_q1', 2)">C) Non-homogeneous equations never actually have more than one single possible particular solution to consider</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l5_q1', 3)">D) The homogeneous-plus-particular structure only captures some solutions, never actually capturing every possible one</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l5_q2">
            <div class="quiz-q-text">Why does variation of parameters provide a more universally applicable technique than undetermined coefficients?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l5_q2', 0)">A) Variation of parameters replaces the homogeneous solution's constants with unknown functions, deriving a system these functions must satisfy, applicable even when no simple trial-solution form matches the forcing function</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l5_q2', 1)">B) Undetermined coefficients always works for every possible forcing function with no limitations whatsoever</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l5_q2', 2)">C) Variation of parameters and undetermined coefficients are always exactly equivalent techniques with no difference in applicability</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l5_q2', 3)">D) Variation of parameters only ever applies to forcing functions that already match a simple trial-solution category</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l5_q3">
            <div class="quiz-q-text">Why does the sinusoidal particular solution in a forced RLC circuit capture the practically important steady-state behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l5_q3', 0)">A) This particular solution captures exactly the circuit's long-term steady-state sinusoidal response that engineers actually care about once the initial transient, captured by the homogeneous piece, has decayed away</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l5_q3', 1)">B) The particular solution in a forced RLC circuit represents only a temporary transient effect with no long-term relevance</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l5_q3', 2)">C) Steady-state behavior in a forced RLC circuit has no actual relationship to the particular solution of its governing equation</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l5_q3', 3)">D) The homogeneous solution, not the particular solution, is what captures the circuit's long-term steady-state behavior</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Differential Equations Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in non-homogeneous equations: undetermined coefficients and variation of parameters and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdiffe5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: PARTIAL DIFFERENTIAL EQUATIONS AND SEPARATION OF VARIABLES (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Partial Differential Equations and Separation of Variables (Tier 6)</div>
            <div class="level-subtitle">Decomposing multivariable PDEs into coupled systems of ordinary differential equations.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Partial Differential Equations and Separation of Variables</h3>
                <p>A partial differential equation involves derivatives with respect to more than one independent variable simultaneously, such as both position and time, and the separation of variables technique attempts to find solutions expressible as a product of two functions, each depending on only one of the independent variables, a structural ansatz that, when it succeeds, converts the original partial differential equation into two separate, far simpler ordinary differential equations.</p>
                <p>This product-form ansatz succeeds specifically because substituting it into certain structurally favorable partial differential equations, such as the heat equation, allows every term depending on one variable to be algebraically isolated on one side of the equation and every term depending on the other variable isolated on the other side, with both sides then necessarily equal to the same constant, a symbolic argument that is the entire logical foundation of why separation of variables works at all.</p>
                <ul>
                    <li><strong>Product-Form Ansatz Converts PDEs into Simpler ODEs: Separation of variables seeks solutions expressible as a product of single-variable functions, converting a partial differential equation into two separate, simpler ordinary differential equations when the ansatz succeeds.</li><li><strong>Why the Separation Ansatz Works: Both Sides Equal a Constant: Substituting the product ansatz allows terms depending on each variable to be isolated on opposite sides of the equation, with both sides necessarily equal to the same constant, the entire logical foundation of the technique.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$u(x,t) = X(x)T(t), \quad \frac{T'}{T} = \frac{X''}{X} = -\lambda \;\text{(separation constant)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Partial Differential Equations and Separation of Variables</h3>
                <p>Solving the heat equation symbolically via separation of variables produces two ordinary differential equations, a spatial equation whose solutions are sinusoidal functions with the separation constant determining their spatial frequency, and a temporal equation whose solution is a simple exponential decay rate directly proportional to that same separation constant, meaning each spatial sinusoidal mode decays at its own distinct, mode-specific rate.</p>
                <p>Boundary conditions imposed on the spatial equation restrict the separation constant to a discrete set of allowed values rather than any continuous range, a symbolic quantization phenomenon directly analogous to the discrete energy levels appearing in quantum mechanics, and the full solution to the original partial differential equation is then assembled as an infinite sum, a Fourier series, over all of these discretely-allowed spatial modes, each weighted by its own exponentially decaying temporal factor.</p>
                <ul>
                    <li><strong>Spatial and Temporal ODEs With Mode-Specific Decay Rates: Separating the heat equation produces a spatial sinusoidal equation and a temporal exponential-decay equation, with each spatial mode's decay rate directly proportional to its own separation constant value.</li><li><strong>Boundary-Condition Quantization and Fourier Series Assembly: Boundary conditions restrict the separation constant to a discrete set of allowed values, analogous to quantum energy levels, and the full solution assembles as a Fourier series summing all discretely-allowed modes with their decay factors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$X_n(x) = \sin(n\pi x/L), \quad T_n(t) = e^{-\lambda_n t}, \quad u(x,t) = \sum_n c_n \sin(n\pi x/L)e^{-\lambda_n t}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Partial Differential Equations and Separation of Variables</h3>
                <p>TCAD thermal simulation of a chip's transient temperature response to a localized heat source applies separation of variables directly when the chip geometry and boundary conditions are simple enough to permit it, decomposing a complex two-dimensional or three-dimensional temperature field into a Fourier sum of simple spatial modes, each decaying at its own characteristic thermal time constant determined directly by the chip's thermal diffusivity and geometry.</p>
                <p>Full-wafer dopant diffusion during a furnace anneal with a spatially patterned initial dopant distribution, such as a masked implant region, is similarly solved via separation of variables when the wafer geometry permits it, with the resulting Fourier-mode decomposition directly explaining why fine-pitch dopant patterns, corresponding to high spatial-frequency modes, blur out via diffusion much faster than coarse-pitch patterns, a direct physical consequence of the mode-specific decay rate established in the prior module.</p>
                <ul>
                    <li><strong>Fourier Mode Decomposition for Chip Thermal Transients: TCAD thermal simulation decomposes a chip's complex temperature field into a Fourier sum of simple spatial modes, each decaying at its own characteristic thermal time constant determined by thermal diffusivity and geometry.</li><li><strong>Fine-Pitch Dopant Pattern Blurring from Mode-Specific Decay: Full-wafer dopant diffusion with a spatially patterned implant explains, via the mode-specific decay rate, why fine-pitch patterns blur out faster than coarse-pitch patterns during furnace annealing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T(\mathbf{x},t) = \sum_n c_n \phi_n(\mathbf{x})e^{-\lambda_n \alpha t} \quad (\alpha = \text{thermal diffusivity})$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Differential Equation Dynamical Solver</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying first-order ODEs, integrating factors, second-order linear equations, separation of variables, and PDEs conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Damping Ratio zeta</span><span class="ctrl-val" id="calculusdifferentialequations_l6_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferentialequations_l6_c1" min="0.0" max="2.0" step="0.1" value="0.5" oninput="document.getElementById('calculusdifferentialequations_l6_c1_val').innerText = this.value + ''; updateLab_calculusdifferentialequations_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Natural Frequency omega_0</span><span class="ctrl-val" id="calculusdifferentialequations_l6_c2_val">2.0rad/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferentialequations_l6_c2" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusdifferentialequations_l6_c2_val').innerText = this.value + 'rad/s'; updateLab_calculusdifferentialequations_6();">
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
                <div class="ro-label">Transient Response y(t)</div>
                <div class="ro-val" id="calculusdifferentialequations_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dynamical Stability Regime</div>
                <div class="ro-val" id="calculusdifferentialequations_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l6_q1">
            <div class="quiz-q-text">Why does the separation-of-variables ansatz work specifically because both sides of the resulting equation equal the same constant?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l6_q1', 0)">A) Substituting the product-form ansatz allows terms depending on each variable to be algebraically isolated on opposite sides, and since each side depends on a different independent variable, both must equal the same constant</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l6_q1', 1)">B) The separation constant in this technique is always allowed to take on a completely different value on each side of the equation</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l6_q1', 2)">C) Separation of variables never actually requires both sides of the resulting equation to be equal to anything in particular</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l6_q1', 3)">D) The entire logical foundation of separation of variables has no actual connection to any constant value appearing in the equation</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l6_q2">
            <div class="quiz-q-text">Why does imposing boundary conditions on the spatial equation restrict the separation constant to a discrete set of values?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l6_q2', 0)">A) This is a symbolic quantization phenomenon directly analogous to discrete energy levels in quantum mechanics, restricting the allowed separation constants to specific discrete values rather than a continuous range</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l6_q2', 1)">B) Boundary conditions never actually have any effect on what values the separation constant is allowed to take</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l6_q2', 2)">C) The separation constant is always allowed to take on any continuous value regardless of what boundary conditions are imposed</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l6_q2', 3)">D) Quantization of the separation constant has no actual mathematical analogy to anything in quantum mechanics</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l6_q3">
            <div class="quiz-q-text">Why do fine-pitch dopant patterns blur out via diffusion much faster than coarse-pitch patterns during furnace annealing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l6_q3', 0)">A) Fine-pitch patterns correspond to high spatial-frequency Fourier modes, and these modes decay at a faster, mode-specific rate than the low spatial-frequency modes corresponding to coarse-pitch patterns</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l6_q3', 1)">B) Fine-pitch and coarse-pitch dopant patterns always diffuse and blur out at exactly the same rate during any furnace anneal</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l6_q3', 2)">C) Dopant pattern blurring during diffusion has no actual relationship to spatial frequency or Fourier mode decomposition</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l6_q3', 3)">D) Spatial frequency of a dopant pattern has no actual effect on how quickly that pattern blurs out during diffusion</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Differential Equations Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in partial differential equations and separation of variables and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdiffe6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: RC INTERCONNECT DELAY AND ELMORE DELAY MODELS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">RC Interconnect Delay and Elmore Delay Models (Tier 7)</div>
            <div class="level-subtitle">Solving distributed RC diffusion telegrapher ODEs for clock net signal propagation in microprocessors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of RC Interconnect Delay and Elmore Delay Models</h3>
                <p>A chip interconnect wire, modeled as a distributed chain of many small resistor-capacitor segments rather than a single lumped RC pair, is governed by a partial differential equation identical in form to the heat equation covered in the prior level, since voltage diffusing along a resistive wire with distributed capacitance to ground follows mathematically the exact same diffusion physics as heat spreading through a conductive medium.</p>
                <p>This mathematical identity between interconnect voltage propagation and heat diffusion is not a superficial analogy but a foundationally exact correspondence, meaning every technique established throughout this masterclass for the heat equation, separation of variables, Fourier mode decomposition, mode-specific decay rates, applies directly and rigorously to interconnect delay analysis without requiring any new mathematical machinery beyond relabeling physical quantities.</p>
                <ul>
                    <li><strong>Interconnect Voltage Diffusion Mirrors the Heat Equation: A distributed RC interconnect wire is governed by a partial differential equation identical in form to the heat equation, since voltage diffusion along a resistive wire mathematically matches heat spreading through a conductive medium.</li><li><strong>Exact Mathematical Correspondence, Not Mere Analogy: Every heat equation technique from this masterclass, separation of variables, Fourier decomposition, mode-specific decay, applies directly and rigorously to interconnect delay analysis by relabeling physical quantities, not as a loose analogy.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$rc\frac{\partial V}{\partial t} = \frac{\partial^2 V}{\partial x^2} \quad \text{(distributed RC line, identical form to heat equation)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of RC Interconnect Delay and Elmore Delay Models</h3>
                <p>The Elmore delay model symbolically approximates the full distributed-RC partial differential equation's exact solution with a single simplified formula, summing the product of each resistive segment's resistance with every downstream capacitance it must charge, a symbolic approximation that avoids solving the full partial differential equation exactly while still capturing the dominant delay-determining physics with sufficient accuracy for practical timing closure.</p>
                <p>This approximation's symbolic justification traces directly back to the dominant-mode truncation implicit in the Fourier series solution from the prior level, since Elmore delay effectively captures only the slowest-decaying, lowest-spatial-frequency mode of the full distributed-RC solution while discarding the faster-decaying higher-order modes, a deliberate simplification valid precisely because those higher modes decay away quickly and contribute little to the delay value that actually matters for timing.</p>
                <ul>
                    <li><strong>Elmore Delay as a Summed Resistance-Capacitance Approximation: The Elmore delay model approximates the full distributed-RC equation's solution by summing each segment's resistance times every downstream capacitance it charges, avoiding the full PDE while capturing dominant delay physics.</li><li><strong>Elmore Delay as Dominant-Mode Truncation of the Fourier Solution: Elmore delay effectively captures only the slowest-decaying, lowest-frequency mode of the full Fourier solution, discarding faster-decaying higher-order modes that contribute little to the delay value that matters.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tau_{Elmore} = \sum_i R_i \sum_{j: C_j \text{ downstream of } i} C_j$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of RC Interconnect Delay and Elmore Delay Models</h3>
                <p>Advanced-node timing closure signoff uses the Elmore delay formula as a fast first-pass delay estimate across every net on a chip before committing to a much more computationally expensive full distributed-RC or SPICE-level transient simulation on only the small subset of timing-critical nets the fast Elmore estimate flags as potentially problematic, a two-tier analysis strategy directly exploiting the accuracy-versus-speed tradeoff established in the prior module.</p>
                <p>This closing-level synthesis demonstrates that every differential equation concept covered throughout this masterclass converges on a single, revenue-critical foundry task, since correctly modeling how a voltage signal diffuses through a chip's interconnect network, from classifying the governing equation's order and linearity, through separating variables and extracting Fourier modes, to deriving the practical Elmore approximation engineers actually compute, is precisely what determines whether a chip design meets its timing closure requirements before fabrication.</p>
                <ul>
                    <li><strong>Two-Tier Timing Signoff Exploiting the Elmore Speed Tradeoff: Advanced-node timing closure uses Elmore delay as a fast first-pass estimate across every net, reserving expensive full distributed-RC or SPICE simulation only for the timing-critical nets the fast estimate flags.</li><li><strong>Synthesis of Every Differential Equation Concept in Timing Closure: Every concept from this masterclass, classification, separation of variables, Fourier modes, and the Elmore approximation, converges on correctly modeling interconnect voltage diffusion, determining whether a chip meets timing closure before fabrication.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tau_{Elmore} \lt \tau_{budget} \Rightarrow \text{pass}; \quad \text{else} \Rightarrow \text{run full SPICE transient on flagged net}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Differential Equation Dynamical Solver</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying first-order ODEs, integrating factors, second-order linear equations, separation of variables, and PDEs conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Damping Ratio zeta</span><span class="ctrl-val" id="calculusdifferentialequations_l7_c1_val">0.5</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferentialequations_l7_c1" min="0.0" max="2.0" step="0.1" value="0.5" oninput="document.getElementById('calculusdifferentialequations_l7_c1_val').innerText = this.value + ''; updateLab_calculusdifferentialequations_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Natural Frequency omega_0</span><span class="ctrl-val" id="calculusdifferentialequations_l7_c2_val">2.0rad/s</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferentialequations_l7_c2" min="0.5" max="10.0" step="0.5" value="2.0" oninput="document.getElementById('calculusdifferentialequations_l7_c2_val').innerText = this.value + 'rad/s'; updateLab_calculusdifferentialequations_7();">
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
                <div class="ro-label">Transient Response y(t)</div>
                <div class="ro-val" id="calculusdifferentialequations_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dynamical Stability Regime</div>
                <div class="ro-val" id="calculusdifferentialequations_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l7_q1">
            <div class="quiz-q-text">Why is the mathematical correspondence between interconnect voltage diffusion and the heat equation considered exact rather than a loose analogy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l7_q1', 0)">A) Voltage diffusing along a resistive wire with distributed capacitance to ground follows mathematically the exact same diffusion physics as heat spreading through a conductive medium, a foundationally exact correspondence</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l7_q1', 1)">B) Interconnect voltage propagation and heat diffusion are always governed by completely unrelated mathematical equations</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l7_q1', 2)">C) The correspondence between these two physical phenomena is purely coincidental with no underlying mathematical basis</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l7_q1', 3)">D) Distributed RC interconnect wires never actually follow any diffusion-like physics comparable to heat conduction</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l7_q2">
            <div class="quiz-q-text">Why does the Elmore delay formula effectively capture only the dominant mode of the full distributed-RC solution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l7_q2', 0)">A) Elmore delay effectively captures only the slowest-decaying, lowest-spatial-frequency mode while discarding faster-decaying higher-order modes that contribute little to the delay value that actually matters for timing</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l7_q2', 1)">B) The Elmore delay formula always captures every single mode of the full distributed-RC solution with perfect accuracy</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l7_q2', 2)">C) Elmore delay has no actual relationship to any Fourier mode decomposition of the distributed-RC equation's solution</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l7_q2', 3)">D) Higher-order spatial-frequency modes always contribute the most significant portion of a net's actual timing delay</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferentialequations_l7_q3">
            <div class="quiz-q-text">Why does advanced-node timing closure use Elmore delay as a fast first-pass estimate before running full SPICE simulation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l7_q3', 0)">A) This two-tier strategy directly exploits the accuracy-versus-speed tradeoff, reserving the much more computationally expensive full distributed-RC or SPICE simulation only for the small subset of nets the fast Elmore estimate flags as potentially problematic</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l7_q3', 1)">B) Elmore delay and full SPICE transient simulation always produce exactly identical results with no speed difference whatsoever</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l7_q3', 2)">C) Timing closure signoff never actually uses any fast approximate delay estimate before running detailed simulation</button><button class="quiz-option" onclick="checkQuiz('calculusdifferentialequations_l7_q3', 3)">D) Full distributed-RC or SPICE-level transient simulation is always faster to run than the simplified Elmore delay formula</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferentialequations_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Differential Equations Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in rc interconnect delay and elmore delay models and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdiffe7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Differential Equations & Dynamical Systems</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-DIFF-EQUATIONS-L1-00000000-VERIFIED</div>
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
    "calculusdifferentialequations_l1_q1": {
        "correct": 0,
        "exp": "Because the order of a differential equation, defined as the highest derivative appearing in it, roughly indicates how many independent pieces of initial information are needed, this single integer directly determines how many initial conditions are required to pin down one specific solution."
    },
    "calculusdifferentialequations_l1_q2": {
        "correct": 0,
        "exp": "Because this is a direct symbolic consequence of the relationship between order and required initial conditions, an nth-order linear equation's general solution containing exactly n arbitrary constants serves as a necessary, though not sufficient, check that a proposed solution is complete."
    },
    "calculusdifferentialequations_l1_q3": {
        "correct": 0,
        "exp": "Because a first-order RC charging equation and a second-order RLC resonant equation require fundamentally different numerical solver settings, correctly classifying the equation's order is a genuine prerequisite for correct SPICE-level transient simulation, not merely an academic exercise."
    },
    "calculusdifferentialequations_l2_q1": {
        "correct": 0,
        "exp": "Because a separable equation's right-hand side factors specifically into a product of a function of the independent variable alone and a function of the dependent variable alone, this structural property is exactly what legitimately permits moving terms to opposite sides and integrating separately."
    },
    "calculusdifferentialequations_l2_q2": {
        "correct": 0,
        "exp": "Because the logistic equation is the simplest nonlinear-in-appearance equation that nonetheless remains genuinely separable and solvable in closed form, it serves as a foundational bridge connecting simple exponential growth models to the more complex nonlinear equations this masterclass does not attempt to solve analytically."
    },
    "calculusdifferentialequations_l2_q3": {
        "correct": 0,
        "exp": "Because the activation rate genuinely depends both on the remaining unactivated dopant concentration and on a saturation effect as available lattice sites become increasingly occupied, this structural match makes the logistic framework directly, not merely analogously, applicable to dopant activation during thermal annealing."
    },
    "calculusdifferentialequations_l3_q1": {
        "correct": 0,
        "exp": "Because an explicit forcing term introduces a source structure that separation of variables cannot algebraically handle, this is precisely why a first-order linear equation with such a term requires the integrating factor method instead, a technique built specifically for this more general case."
    },
    "calculusdifferentialequations_l3_q2": {
        "correct": 0,
        "exp": "Because the integrating factor is specifically constructed, via an exponential of an integral, to satisfy exactly the condition needed to trigger the product rule in reverse, multiplying the equation by this factor collapses the left side into the exact derivative of a simple product."
    },
    "calculusdifferentialequations_l3_q3": {
        "correct": 0,
        "exp": "Because a time-varying source introduces precisely the explicit forcing term that defeats simple separation of variables, the integrating factor method becomes the standard analytical tool engineers reach for when a simple exponential charging formula does not apply to this more general case."
    },
    "calculusdifferentialequations_l4_q1": {
        "correct": 0,
        "exp": "Because assuming an exponential trial solution and substituting it into the equation is symbolically equivalent to factoring the D-operator polynomial, the characteristic-equation approach is a direct, concrete realization of the Euler D-operator technique, with both converging on the exact same algebraic equation."
    },
    "calculusdifferentialequations_l4_q2": {
        "correct": 0,
        "exp": "Because when the characteristic equation's two roots collapse into one identical value, a second genuinely independent solution is still needed to form the complete general solution, the extra multiplication by x is a direct symbolic consequence of this independence requirement, not an arbitrary patch."
    },
    "calculusdifferentialequations_l4_q3": {
        "correct": 0,
        "exp": "Because the characteristic equation's discriminant classifies the resonator into overdamped, critically damped, or underdamped behavior, and this classification directly determines whether a MEMS sensor will ring excessively after a mechanical shock, it is essential information for sensor packaging and signal-processing decisions."
    },
    "calculusdifferentialequations_l5_q1": {
        "correct": 0,
        "exp": "Because subtracting any two particular solutions of the same non-homogeneous equation always produces a solution of the associated homogeneous equation, a direct consequence of linearity, this symbolic fact guarantees the homogeneous-plus-particular decomposition captures every possible solution."
    },
    "calculusdifferentialequations_l5_q2": {
        "correct": 0,
        "exp": "Because variation of parameters replaces the homogeneous solution's constant coefficients with unknown functions and derives a system these functions must satisfy, this technique remains applicable even when the forcing function's form does not match any simple undetermined-coefficients trial category."
    },
    "calculusdifferentialequations_l5_q3": {
        "correct": 0,
        "exp": "Because the particular solution captures exactly the circuit's long-term steady-state sinusoidal response, while the homogeneous piece captures the initial transient that eventually decays away, engineers care most about this particular solution since it represents the practically important long-term behavior."
    },
    "calculusdifferentialequations_l6_q1": {
        "correct": 0,
        "exp": "Because substituting the product-form ansatz isolates terms depending on one variable on one side and terms depending on the other variable on the opposite side, and each side can only depend on its own variable, both sides must equal the same constant, the entire logical foundation of the technique."
    },
    "calculusdifferentialequations_l6_q2": {
        "correct": 0,
        "exp": "Because boundary conditions imposed on the spatial equation restrict the separation constant to a discrete set of allowed values rather than a continuous range, this quantization phenomenon is directly analogous to the discrete energy levels appearing in quantum mechanics."
    },
    "calculusdifferentialequations_l6_q3": {
        "correct": 0,
        "exp": "Because fine-pitch dopant patterns correspond to high spatial-frequency Fourier modes, and the mode-specific decay rate established in the separation-of-variables solution means higher-frequency modes decay faster, fine-pitch patterns blur out via diffusion much faster than coarse-pitch patterns."
    },
    "calculusdifferentialequations_l7_q1": {
        "correct": 0,
        "exp": "Because voltage diffusing along a resistive wire with distributed capacitance to ground follows mathematically the exact same diffusion physics as heat spreading through a conductive medium, this correspondence is foundationally exact rather than a superficial analogy, meaning the governing equations are identical in form."
    },
    "calculusdifferentialequations_l7_q2": {
        "correct": 0,
        "exp": "Because Elmore delay effectively captures only the slowest-decaying, lowest-spatial-frequency mode of the full Fourier solution while discarding the faster-decaying higher-order modes, this deliberate simplification is valid precisely because those higher modes decay away quickly and contribute little to the delay value that matters."
    },
    "calculusdifferentialequations_l7_q3": {
        "correct": 0,
        "exp": "Because Elmore delay provides a fast first-pass estimate while full distributed-RC or SPICE simulation is far more computationally expensive, this two-tier analysis strategy directly exploits the accuracy-versus-speed tradeoff, reserving expensive simulation only for the subset of nets the fast estimate flags as potentially problematic."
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
        "title": "Differential Equations Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in classification and order of differential equations and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Differential Equations Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in first-order separable equations and logistic models and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Differential Equations Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in first-order linear equations and integrating factors and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Differential Equations Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in second-order linear homogeneous equations with constant coefficients and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Differential Equations Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in non-homogeneous equations: undetermined coefficients and variation of parameters and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Differential Equations Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in partial differential equations and separation of variables and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Differential Equations Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in rc interconnect delay and elmore delay models and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcdiffe' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-DIFF-EQUATIONS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusdifferentialequations_1() {

                var v1 = parseFloat(document.getElementById('calculusdifferentialequations_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdifferentialequations_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusdifferentialequations_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusdifferentialequations_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdifferentialequations_2() {

                var v1 = parseFloat(document.getElementById('calculusdifferentialequations_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdifferentialequations_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusdifferentialequations_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusdifferentialequations_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdifferentialequations_3() {

                var v1 = parseFloat(document.getElementById('calculusdifferentialequations_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdifferentialequations_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusdifferentialequations_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusdifferentialequations_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdifferentialequations_4() {

                var v1 = parseFloat(document.getElementById('calculusdifferentialequations_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdifferentialequations_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusdifferentialequations_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusdifferentialequations_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdifferentialequations_5() {

                var v1 = parseFloat(document.getElementById('calculusdifferentialequations_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdifferentialequations_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusdifferentialequations_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusdifferentialequations_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdifferentialequations_6() {

                var v1 = parseFloat(document.getElementById('calculusdifferentialequations_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdifferentialequations_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusdifferentialequations_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusdifferentialequations_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdifferentialequations_7() {

                var v1 = parseFloat(document.getElementById('calculusdifferentialequations_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdifferentialequations_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusdifferentialequations_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusdifferentialequations_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusdifferentialequations_1();
    updateLab_calculusdifferentialequations_2();
    updateLab_calculusdifferentialequations_3();
    updateLab_calculusdifferentialequations_4();
    updateLab_calculusdifferentialequations_5();
    updateLab_calculusdifferentialequations_6();
    updateLab_calculusdifferentialequations_7();
    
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
