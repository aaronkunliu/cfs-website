<?php
// CFS Differential Calculus
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Differential Calculus | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Differential Calculus: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Differential calculus studies instantaneous rates of change. The derivative is defined as the limit of the difference quotient, representing tangent slope and dynamic process rate.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusdifferential.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Differential Calculus | CFS Masterclasses">
    <meta property="og:description" content="Differential calculus studies instantaneous rates of change. The derivative is defined as the limit of the difference quotient, representing tangent slope and dynamic process rate.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusdifferential.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusdifferential.php" style="color: #76b900; font-weight: 700;">Differential Calculus <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Instantaneous Rates & Tangent Slopes
    </div>
    <h1>Differential Calculus</h1>
    <p>Differential calculus studies instantaneous rates of change. The derivative is defined as the limit of the difference quotient, representing tangent slope and dynamic process rate.</p>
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

<!-- LEVEL 1: THE DIFFERENCE QUOTIENT AND THE DERIVATIVE DEFINITION (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Difference Quotient and the Derivative Definition (Tier 1)</div>
            <div class="level-subtitle">From secant line average rates of change to the instantaneous tangent slope limit.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of The Difference Quotient and the Derivative Definition</h3>
                <p>The difference quotient, the change in a function's output divided by the change in its input between two nearby points, is the raw, pre-limit expression every derivative is built from, representing an average rate of change over a finite interval rather than an instantaneous rate at a single point, a distinction that is the entire conceptual gap the limiting process must bridge.</p>
                <p>The derivative itself is defined as the limiting value this difference quotient approaches as the two points used to form it are brought infinitesimally close together, a definition that converts an average, interval-based quantity into an instantaneous, point-based one, the single most foundational conceptual transition underlying every technique and application covered anywhere else in any calculus masterclass.</p>
                <ul>
                    <li><strong>Difference Quotient as the Pre-Limit Average Rate: The difference quotient represents an average rate of change over a finite interval, the raw expression every derivative is built from before any limiting process is applied.</li><li><strong>The Limit Converts Average Rate into Instantaneous Rate: The derivative's definition as the difference quotient's limit converts an average, interval-based quantity into an instantaneous, point-based one, the foundational conceptual transition underlying all of calculus.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f'(a) = \lim_{h\to 0} \frac{f(a+h)-f(a)}{h}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Difference Quotient and the Derivative Definition</h3>
                <p>Symbolically evaluating this limit directly from the definition, rather than using any shortcut rule, requires algebraically simplifying the difference quotient's numerator first, typically through expansion, factoring, or rationalization, specifically to cancel the h in the denominator before taking the limit, since substituting h equals zero directly into the unsimplified quotient always produces an undefined zero-over-zero expression.</p>
                <p>This algebraic-simplification-before-limit-taking procedure is the symbolic skeleton underlying the derivation of every single shortcut differentiation rule covered elsewhere in this masterclass series, meaning the power rule, product rule, and chain rule are not independently axiomatic facts but are themselves provable consequences of applying this exact definitional limit procedure to specific classes of functions.</p>
                <ul>
                    <li><strong>Algebraic Simplification Must Precede Limit Evaluation: Evaluating the definitional limit requires simplifying the difference quotient's numerator through expansion, factoring, or rationalization to cancel the h denominator before substitution, since direct substitution always yields an undefined zero-over-zero form.</li><li><strong>The Definition is the Symbolic Skeleton Behind Every Shortcut Rule: Every shortcut differentiation rule, power, product, and chain, is not independently axiomatic but is a provable consequence of applying this exact definitional limit procedure to specific function classes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{f(a+h)-f(a)}{h} = \frac{(a+h)^2-a^2}{h} = \frac{2ah+h^2}{h} = 2a+h \;\to\; 2a \;\text{as } h\to 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Difference Quotient and the Derivative Definition</h3>
                <p>TCAD measurement data, such as a transistor's I-V curve sampled at discrete bias voltage steps, is fundamentally a set of difference quotients rather than true derivatives, since any derivative-like quantity, such as transconductance, computed directly from discrete measured data is necessarily an average rate between two adjacent sample points rather than a true instantaneous derivative, a distinction engineers must respect when comparing measured and simulated device parameters.</p>
                <p>Process metrology instruments measuring film thickness at discrete time intervals during a deposition process similarly report a difference quotient, an average growth rate between consecutive measurements, and only as the measurement sampling interval shrinks does this measured quantity approach the true instantaneous growth rate a TCAD model computes analytically, making the gap between measured difference quotients and modeled derivatives a genuine, non-negligible source of measurement-versus-simulation discrepancy at coarse sampling rates.</p>
                <ul>
                    <li><strong>Measured Transconductance is a Difference Quotient, Not a True Derivative: Transconductance computed from discretely sampled I-V data is necessarily an average rate between adjacent sample points rather than a true instantaneous derivative, a distinction engineers must respect when comparing measured and simulated parameters.</li><li><strong>Sampling Interval Gap Between Measured and Modeled Rates: Film thickness growth rate measured at discrete time intervals is a difference quotient that only approaches the true instantaneous rate a TCAD model computes as the sampling interval shrinks, a genuine source of measurement-versus-simulation discrepancy.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$g_{m,measured} = \frac{I_{ds}(V_2)-I_{ds}(V_1)}{V_2-V_1} \approx g_{m,true} \;\text{only as } V_2-V_1 \to 0$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Instantaneous Differential Rate Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying instantaneous rates of change, tangent slopes, difference quotients, and rate physics conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Point x</span><span class="ctrl-val" id="calculusdifferential_l1_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferential_l1_c1" min="-5.0" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculusdifferential_l1_c1_val').innerText = this.value + ''; updateLab_calculusdifferential_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Step Size h</span><span class="ctrl-val" id="calculusdifferential_l1_c2_val">0.1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferential_l1_c2" min="0.001" max="1.0" step="0.01" value="0.1" oninput="document.getElementById('calculusdifferential_l1_c2_val').innerText = this.value + ''; updateLab_calculusdifferential_1();">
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
                <div class="ro-label">Tangent Slope f'(x)</div>
                <div class="ro-val" id="calculusdifferential_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Differential Regime</div>
                <div class="ro-val" id="calculusdifferential_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdifferential_l1_q1">
            <div class="quiz-q-text">Why does the difference quotient represent an average rate of change rather than an instantaneous one?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l1_q1', 0)">A) The difference quotient is formed from the change in output divided by the change in input over a finite interval between two distinct points, not at a single instant</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l1_q1', 1)">B) The difference quotient and the derivative are always exactly identical quantities with no conceptual distinction whatsoever</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l1_q1', 2)">C) A finite interval between two points always produces exactly the same value as an instantaneous rate at one point</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l1_q1', 3)">D) The difference quotient has no actual relationship to the concept of an average rate of change in any context</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferential_l1_q2">
            <div class="quiz-q-text">Why must the difference quotient's numerator be algebraically simplified before substituting h equals zero when evaluating the derivative directly from the definition?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l1_q2', 0)">A) Substituting h equals zero directly into the unsimplified quotient always produces an undefined zero-over-zero expression, requiring simplification first to cancel the h in the denominator</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l1_q2', 1)">B) Substituting h equals zero directly into the unsimplified difference quotient always produces a perfectly well-defined numerical result</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l1_q2', 2)">C) Algebraic simplification of the difference quotient's numerator is purely optional and never actually required for evaluation</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l1_q2', 3)">D) The h in the denominator of a difference quotient never actually needs to be cancelled before any limit is evaluated</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferential_l1_q3">
            <div class="quiz-q-text">Why must engineers respect the distinction between a difference quotient and a true derivative when comparing measured and simulated transistor parameters?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l1_q3', 0)">A) Transconductance computed directly from discretely sampled I-V data is necessarily an average rate between adjacent sample points rather than a true instantaneous derivative a TCAD model computes analytically</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l1_q3', 1)">B) Measured transconductance from discrete I-V data is always exactly identical to the true instantaneous derivative computed by a TCAD model</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l1_q3', 2)">C) The gap between measured difference quotients and modeled derivatives never actually causes any discrepancy in device characterization</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l1_q3', 3)">D) Discretely sampled I-V measurement data has no actual relationship to the concept of a difference quotient at all</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Differential Calculus Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the difference quotient and the derivative definition and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdiffe1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: GEOMETRIC INTERPRETATION: TANGENT AND NORMAL LINES (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Geometric Interpretation: Tangent and Normal Lines (Tier 2)</div>
            <div class="level-subtitle">Constructing the tangent line and orthogonal normal line at any smooth point on a curve.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Geometric Interpretation: Tangent and Normal Lines</h3>
                <p>The derivative at a point equals the slope of the unique straight line that touches the curve at that point without crossing through it locally, the tangent line, a geometric object that represents the curve's best possible local linear approximation, matching both the curve's value and its instantaneous direction of travel at that single point.</p>
                <p>The normal line, perpendicular to the tangent line at the same point, carries its own distinct geometric meaning entirely dependent on the tangent's slope, since perpendicularity between two lines requires their slopes to be negative reciprocals of each other, meaning the normal line's slope is fully determined the moment the tangent line's slope, the derivative itself, is known.</p>
                <ul>
                    <li><strong>Tangent Line as the Best Local Linear Approximation: The derivative equals the tangent line's slope, representing the curve's best possible local linear approximation, matching both the curve's value and instantaneous direction of travel at that point.</li><li><strong>Normal Line Slope is Fully Determined by the Tangent: The normal line's slope, perpendicular to the tangent, is fully determined the moment the tangent's slope is known, since perpendicular lines require negative-reciprocal slopes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$y - f(a) = f'(a)(x-a) \;\text{(tangent)}; \quad y-f(a) = -\frac{1}{f'(a)}(x-a) \;\text{(normal)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Geometric Interpretation: Tangent and Normal Lines</h3>
                <p>Symbolically constructing the tangent line's equation at a specific point requires computing the derivative's value at that exact point, a single numerical slope value, then combining it with the point's coordinates using the point-slope line formula, a two-step mechanical procedure, evaluate then assemble, that converts an abstract derivative formula into a concrete, usable linear equation valid only in the immediate neighborhood of that one point.</p>
                <p>Linear approximation exploits this tangent line construction directly for practical numerical estimation, using the tangent line's equation to approximate the original function's value at a nearby point without evaluating the original function exactly, a technique whose accuracy degrades predictably and symbolically as the nearby point moves farther from the original tangent point, governed by how quickly the curve's own curvature, its second derivative, bends away from the straight tangent line.</p>
                <ul>
                    <li><strong>Evaluate-Then-Assemble Procedure for Tangent Equations: Constructing a tangent line's equation requires evaluating the derivative at the specific point for a numerical slope, then assembling it with the point-slope formula into a concrete linear equation valid near that point.</li><li><strong>Linear Approximation Accuracy Governed by Curvature: Linear approximation using the tangent line degrades in accuracy as the nearby point moves farther away, with the degradation rate governed symbolically by how quickly the curve's second derivative bends it away from the tangent.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f(x) \approx f(a) + f'(a)(x-a) \;\text{for } x \text{ near } a$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Geometric Interpretation: Tangent and Normal Lines</h3>
                <p>Small-signal transistor modeling for analog circuit design is literally a tangent-line linear approximation applied to the device's nonlinear I-V characteristic at a chosen DC operating point, converting a genuinely nonlinear device equation into a locally valid linear equation whose slope, the transconductance, is exactly the derivative covered in this level, making small-signal analysis a direct, named engineering application of tangent-line approximation.</p>
                <p>Wafer surface normal vector calculation for chemical mechanical polishing pad contact modeling uses the normal line concept extended into three dimensions, computing the local surface normal direction at each point on a wafer's topography to determine how polishing pad pressure distributes across non-uniform surface features, a direct physical application of the tangent-perpendicular relationship this level establishes.</p>
                <ul>
                    <li><strong>Small-Signal Modeling as Named Tangent-Line Approximation: Small-signal transistor modeling for analog circuits is literally a tangent-line linear approximation at a chosen DC operating point, with transconductance as the slope, a direct named engineering application of this level's concept.</li><li><strong>Wafer Surface Normal Vectors in CMP Contact Modeling: Chemical mechanical polishing pad contact modeling computes local surface normal directions on wafer topography to determine pressure distribution, a direct three-dimensional application of the tangent-perpendicular relationship.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$i_{ds} \approx g_m v_{gs} \quad \text{(small-signal tangent-line approximation around DC bias)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Instantaneous Differential Rate Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying instantaneous rates of change, tangent slopes, difference quotients, and rate physics conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Point x</span><span class="ctrl-val" id="calculusdifferential_l2_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferential_l2_c1" min="-5.0" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculusdifferential_l2_c1_val').innerText = this.value + ''; updateLab_calculusdifferential_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Step Size h</span><span class="ctrl-val" id="calculusdifferential_l2_c2_val">0.1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferential_l2_c2" min="0.001" max="1.0" step="0.01" value="0.1" oninput="document.getElementById('calculusdifferential_l2_c2_val').innerText = this.value + ''; updateLab_calculusdifferential_2();">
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
                <div class="ro-label">Tangent Slope f'(x)</div>
                <div class="ro-val" id="calculusdifferential_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Differential Regime</div>
                <div class="ro-val" id="calculusdifferential_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdifferential_l2_q1">
            <div class="quiz-q-text">Why does the tangent line represent the curve's best possible local linear approximation at a point?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l2_q1', 0)">A) The tangent line matches both the curve's value and its instantaneous direction of travel at that single point, making it the best possible local linear match</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l2_q1', 1)">B) The tangent line only ever matches the curve's value at a point, never matching its direction of travel in any way</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l2_q1', 2)">C) Any arbitrary straight line through a point on a curve is always just as good an approximation as the tangent line</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l2_q1', 3)">D) The tangent line's slope has no actual relationship to the curve's instantaneous direction of travel at that point</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferential_l2_q2">
            <div class="quiz-q-text">Why is the normal line's slope fully determined the moment the tangent line's slope is known?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l2_q2', 0)">A) Perpendicularity between two lines requires their slopes to be negative reciprocals of each other, so once the tangent slope, the derivative, is known, the normal slope follows automatically</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l2_q2', 1)">B) The normal line's slope is always chosen completely independently with no relationship to the tangent line's slope</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l2_q2', 2)">C) Perpendicular lines never actually have any fixed algebraic relationship between their respective slope values</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l2_q2', 3)">D) The normal line and tangent line always have exactly the same slope value at any given point on a curve</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferential_l2_q3">
            <div class="quiz-q-text">Why is small-signal transistor modeling for analog circuit design considered a direct, named application of tangent-line approximation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l2_q3', 0)">A) It converts a genuinely nonlinear device I-V characteristic into a locally valid linear equation at a chosen DC operating point, with the slope being transconductance, exactly the derivative covered in this level</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l2_q3', 1)">B) Small-signal transistor modeling never actually involves approximating any nonlinear device characteristic with a linear equation</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l2_q3', 2)">C) Transconductance in small-signal modeling has no actual relationship to any derivative or tangent-line slope concept</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l2_q3', 3)">D) A transistor's I-V characteristic is always perfectly linear already, requiring no approximation of any kind</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Differential Calculus Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in geometric interpretation: tangent and normal lines and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdiffe2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: DIFFERENTIABILITY AND ITS RELATION TO CONTINUITY (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Differentiability and Its Relation to Continuity (Tier 3)</div>
            <div class="level-subtitle">Why differentiability strictly implies continuity, and classic non-differentiable counterexamples.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of Differentiability and Its Relation to Continuity</h3>
                <p>Every differentiable function is necessarily continuous, a one-directional logical implication provable directly from the derivative's limit definition, since the existence of a finite limiting difference quotient at a point forces the function's value to approach itself continuously at that same point, meaning differentiability is always the stronger, more demanding property of the two.</p>
                <p>The converse implication fails entirely, since continuity does not guarantee differentiability, a fact demonstrated by functions with a sharp corner, a vertical tangent, or even pathologically continuous-everywhere-but-differentiable-nowhere behavior, making the relationship between these two properties strictly one-directional rather than equivalent, a subtlety with real consequences for which functions admit the full differentiation machinery this masterclass series builds.</p>
                <ul>
                    <li><strong>Differentiability Implies Continuity, Provably From the Definition: The existence of a finite limiting difference quotient at a point forces continuity there, making differentiability provably the stronger of the two properties, a one-directional logical implication.</li><li><strong>Continuity Does Not Guarantee Differentiability: Functions with a sharp corner, vertical tangent, or pathological continuous-nowhere-differentiable behavior demonstrate that continuity does not guarantee differentiability, making the relationship strictly one-directional.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f \text{ differentiable at } a \Rightarrow f \text{ continuous at } a; \quad f \text{ continuous at } a \nRightarrow f \text{ differentiable at } a$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Differentiability and Its Relation to Continuity</h3>
                <p>Symbolically proving differentiability implies continuity requires algebraically rewriting the function's value near a point as the function's value at the point plus the difference quotient times the input change, then taking the limit of both sides, a manipulation that directly shows the limit of the function's value equals the function's value at the point precisely because the difference quotient's limit, the derivative, is assumed finite.</p>
                <p>Symbolically detecting non-differentiability at a continuous point requires checking whether the left-hand and right-hand limits of the difference quotient, computed separately as the input approaches from each direction, actually agree with each other, since a sharp corner is precisely characterized by these one-sided derivative limits existing separately but disagreeing, a diagnostic mirroring the discontinuity classification technique from elsewhere in this masterclass series applied one conceptual level deeper.</p>
                <ul>
                    <li><strong>Algebraic Rewriting Proves the Implication Directly: Proving differentiability implies continuity requires rewriting the function's value as its value at the point plus the difference quotient times input change, then taking limits, showing continuity follows directly from the derivative's assumed finiteness.</li><li><strong>One-Sided Derivative Limit Disagreement Detects Sharp Corners: Detecting non-differentiability at a continuous point requires checking whether left-hand and right-hand difference quotient limits agree, since a sharp corner is characterized by these limits existing separately but disagreeing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f'_-(a) = \lim_{h\to 0^-}\frac{f(a+h)-f(a)}{h}; \quad f'_+(a) = \lim_{h\to 0^+}\frac{f(a+h)-f(a)}{h}; \quad f'_-(a) \neq f'_+(a) \Rightarrow \text{sharp corner}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Differentiability and Its Relation to Continuity</h3>
                <p>A compact transistor model with a non-differentiable kink at a regime boundary, such as an abrupt, non-smoothed transition between subthreshold and strong-inversion current equations, produces exactly the one-sided-derivative-disagreement signature covered in this level, a modeling defect that remains merely continuous rather than differentiable and consequently causes Newton-Raphson-based circuit simulators to converge poorly or fail entirely near that specific bias point.</p>
                <p>Wafer edge profile metrology data occasionally exhibits a genuine physical sharp corner, such as at the boundary between the device-active wafer surface and the beveled edge region, and TCAD mechanical stress simulation must explicitly detect and specially handle this non-differentiable geometric feature, since standard stress calculation methods assuming smooth, differentiable surface geometry produce unreliable results exactly at such a genuine physical discontinuity in surface slope.</p>
                <ul>
                    <li><strong>Compact Model Kinks Cause Newton-Raphson Convergence Failure: A non-differentiable kink at a compact model's regime boundary produces one-sided-derivative disagreement, a modeling defect causing circuit simulators' Newton-Raphson solvers to converge poorly or fail near that bias point.</li><li><strong>Genuine Physical Sharp Corners at Wafer Bevel Boundaries: Wafer edge profile metrology can exhibit a genuine sharp corner at the active-surface-to-bevel boundary, requiring TCAD stress simulation to explicitly detect and specially handle this non-differentiable geometric feature.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{ds,sub}'(V_{th}^-) \neq I_{ds,strong}'(V_{th}^+) \Rightarrow \text{simulator convergence risk at } V_{th}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Instantaneous Differential Rate Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying instantaneous rates of change, tangent slopes, difference quotients, and rate physics conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Point x</span><span class="ctrl-val" id="calculusdifferential_l3_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferential_l3_c1" min="-5.0" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculusdifferential_l3_c1_val').innerText = this.value + ''; updateLab_calculusdifferential_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Step Size h</span><span class="ctrl-val" id="calculusdifferential_l3_c2_val">0.1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferential_l3_c2" min="0.001" max="1.0" step="0.01" value="0.1" oninput="document.getElementById('calculusdifferential_l3_c2_val').innerText = this.value + ''; updateLab_calculusdifferential_3();">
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
                <div class="ro-label">Tangent Slope f'(x)</div>
                <div class="ro-val" id="calculusdifferential_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Differential Regime</div>
                <div class="ro-val" id="calculusdifferential_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdifferential_l3_q1">
            <div class="quiz-q-text">Why is differentiability provably the stronger of the two properties, differentiability and continuity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l3_q1', 0)">A) The existence of a finite limiting difference quotient at a point forces the function's value to approach itself continuously at that same point, a one-directional implication provable from the definition</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l3_q1', 1)">B) Continuity is always the stronger property, provably implying differentiability at every point where it holds</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l3_q1', 2)">C) Differentiability and continuity are always exactly equivalent properties with no meaningful distinction between the two</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l3_q1', 3)">D) The limiting difference quotient's existence has no actual logical relationship to whether a function is continuous</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferential_l3_q2">
            <div class="quiz-q-text">Why does a sharp corner on a continuous function's graph characterize a specific failure of differentiability?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l3_q2', 0)">A) A sharp corner is precisely characterized by the left-hand and right-hand one-sided derivative limits existing separately but disagreeing with each other</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l3_q2', 1)">B) A sharp corner always indicates that the function is not actually continuous at that specific point on its graph</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l3_q2', 2)">C) One-sided derivative limits at a sharp corner always agree perfectly, with no actual disagreement occurring there</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l3_q2', 3)">D) Sharp corners on a continuous function's graph have no actual relationship to one-sided derivative limit behavior</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferential_l3_q3">
            <div class="quiz-q-text">Why does a non-differentiable kink at a compact transistor model's regime boundary cause circuit simulator convergence problems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l3_q3', 0)">A) This kink produces a one-sided-derivative-disagreement signature, a modeling defect that causes Newton-Raphson-based circuit simulators to converge poorly or fail entirely near that specific bias point</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l3_q3', 1)">B) Non-differentiable kinks in compact transistor models never actually have any effect on circuit simulator convergence behavior</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l3_q3', 2)">C) Newton-Raphson-based circuit simulators always converge perfectly regardless of any kink present in a compact model</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l3_q3', 3)">D) A kink at a regime boundary always indicates the compact model is not continuous at that specific bias point</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Differential Calculus Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in differentiability and its relation to continuity and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdiffe3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: PHYSICAL RATE INTERPRETATIONS ACROSS SCIENCES (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Physical Rate Interpretations Across Sciences (Tier 4)</div>
            <div class="level-subtitle">Velocity, acceleration, electrical current, heat flow, reaction rates, and marginal cost.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Physical Rate Interpretations Across Sciences</h3>
                <p>The derivative's single abstract mathematical definition, a limiting difference quotient, takes on a distinct physical name and meaning in every scientific discipline that applies it, velocity in mechanics, reaction rate in chemistry, current in electromagnetism, and marginal cost in economics, demonstrating that the derivative concept is not merely useful across disciplines but is literally the identical underlying mathematical object in every single case.</p>
                <p>This universality is foundationally significant precisely because it means every differentiation technique, every theorem, and every symbolic manipulation rule established anywhere in this masterclass series for derivatives in the abstract applies immediately and without modification to velocity, reaction rate, current, or marginal cost alike, since these are not separate mathematical structures requiring separate theories but a single structure wearing different physical names.</p>
                <ul>
                    <li><strong>One Mathematical Object, Many Physical Names: The derivative's single limiting-difference-quotient definition becomes velocity in mechanics, reaction rate in chemistry, current in electromagnetism, and marginal cost in economics, the identical underlying mathematical object in every case.</li><li><strong>Universal Techniques Transfer Without Modification: Because these physically-named derivatives are the same mathematical structure, every differentiation technique and theorem established anywhere in this masterclass series applies immediately and without modification to all of them alike.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$v = \frac{dx}{dt}; \quad \text{rate} = \frac{d[\text{concentration}]}{dt}; \quad I = \frac{dq}{dt}; \quad MC = \frac{dC}{dQ}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Physical Rate Interpretations Across Sciences</h3>
                <p>Symbolically converting between these differently-named physical rates requires only substituting the appropriate physical quantities into the same abstract derivative formula, since the chain rule, product rule, and every other symbolic differentiation technique apply identically regardless of whether the underlying quantities represent position, concentration, charge, or cost, a direct consequence of the universality established in the prior module.</p>
                <p>Cross-disciplinary rate problems, such as computing how reaction rate changes as temperature changes when temperature itself changes with time, require chaining together two differently-named physical derivatives using exactly the same chain rule mechanics established for purely mathematical functions elsewhere in this masterclass series, a symbolic demonstration that the unified derivative concept extends seamlessly even across combined, multi-discipline rate relationships.</p>
                <ul>
                    <li><strong>Identical Symbolic Techniques Across Physical Domains: Converting between differently-named physical rates requires only substituting appropriate quantities into the same abstract derivative formula, since the chain rule and every other technique apply identically regardless of the underlying physical quantities.</li><li><strong>Chain Rule Unifies Cross-Disciplinary Rate Problems: Computing how reaction rate changes as temperature changes with time requires chaining two differently-named physical derivatives using the exact same chain rule mechanics, demonstrating seamless extension across combined rate relationships.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d[\text{rate}]}{dt} = \frac{d[\text{rate}]}{dT}\cdot\frac{dT}{dt}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Physical Rate Interpretations Across Sciences</h3>
                <p>Semiconductor device physics itself exhibits this same cross-disciplinary rate unification directly, since carrier drift velocity is the time derivative of carrier position, drain current is the time derivative of accumulated charge, and dopant diffusion rate is the time derivative of dopant concentration, three physically distinct device phenomena that are nonetheless the exact same mathematical derivative structure established earlier in this level, simply applied to three different physical quantities within the same device.</p>
                <p>TCAD multiphysics simulation explicitly exploits this universality when coupling electrical, thermal, and mechanical rate equations within a single simulation framework, since representing carrier current, heat flux, and stress relaxation rate all as derivatives within one unified mathematical solver architecture is only possible because these genuinely are the same underlying mathematical object, a foundational reason multiphysics TCAD solvers can be built around one shared differential-equation-solving numerical engine rather than requiring entirely separate solvers for each physical domain.</p>
                <ul>
                    <li><strong>Drift Velocity, Current, and Diffusion Rate as One Structure: Carrier drift velocity, drain current, and dopant diffusion rate are three physically distinct device phenomena that are nonetheless the exact same derivative structure, simply applied to position, charge, and concentration respectively within the same device.</li><li><strong>Multiphysics TCAD Solvers Exploit This Shared Structure: TCAD multiphysics simulation couples electrical, thermal, and mechanical rate equations within one solver architecture only because these are genuinely the same underlying mathematical object, allowing one shared numerical engine rather than separate solvers per domain.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$v_{drift} = \frac{dx}{dt}; \quad I_{ds} = \frac{dQ}{dt}; \quad \frac{dC_{dopant}}{dt} = \nabla\cdot(D\nabla C_{dopant})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Instantaneous Differential Rate Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying instantaneous rates of change, tangent slopes, difference quotients, and rate physics conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Point x</span><span class="ctrl-val" id="calculusdifferential_l4_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferential_l4_c1" min="-5.0" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculusdifferential_l4_c1_val').innerText = this.value + ''; updateLab_calculusdifferential_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Step Size h</span><span class="ctrl-val" id="calculusdifferential_l4_c2_val">0.1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferential_l4_c2" min="0.001" max="1.0" step="0.01" value="0.1" oninput="document.getElementById('calculusdifferential_l4_c2_val').innerText = this.value + ''; updateLab_calculusdifferential_4();">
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
                <div class="ro-label">Tangent Slope f'(x)</div>
                <div class="ro-val" id="calculusdifferential_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Differential Regime</div>
                <div class="ro-val" id="calculusdifferential_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdifferential_l4_q1">
            <div class="quiz-q-text">Why is the derivative concept described as the identical underlying mathematical object across velocity, reaction rate, current, and marginal cost?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l4_q1', 0)">A) The derivative's single abstract limiting-difference-quotient definition takes on a distinct physical name in each discipline, but it is literally the identical underlying mathematical object in every single case</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l4_q1', 1)">B) Velocity, reaction rate, current, and marginal cost are always completely unrelated mathematical structures requiring separate theories</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l4_q1', 2)">C) Each scientific discipline uses a fundamentally different definition of the derivative tailored specifically to that discipline</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l4_q1', 3)">D) The derivative concept has no actual mathematical relationship to any physical rate quantity in any scientific discipline</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferential_l4_q2">
            <div class="quiz-q-text">Why do every differentiation technique and theorem apply immediately and without modification to velocity, reaction rate, current, or marginal cost alike?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l4_q2', 0)">A) These physically-named quantities are not separate mathematical structures requiring separate theories but a single mathematical structure wearing different physical names</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l4_q2', 1)">B) Each physically-named derivative actually requires its own entirely separate set of differentiation techniques and theorems</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l4_q2', 2)">C) Differentiation techniques established for abstract derivatives never actually transfer to any physically-named rate quantity</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l4_q2', 3)">D) Velocity, reaction rate, current, and marginal cost are always governed by completely different underlying mathematical rules</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferential_l4_q3">
            <div class="quiz-q-text">Why can multiphysics TCAD solvers be built around one shared numerical engine rather than requiring entirely separate solvers for each physical domain?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l4_q3', 0)">A) Representing carrier current, heat flux, and stress relaxation rate all as derivatives within one unified mathematical solver architecture is only possible because these genuinely are the same underlying mathematical object</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l4_q3', 1)">B) Carrier current, heat flux, and stress relaxation rate are always governed by completely unrelated mathematical equations</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l4_q3', 2)">C) Multiphysics TCAD solvers always require entirely separate, unrelated numerical engines for each distinct physical domain</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l4_q3', 3)">D) Electrical, thermal, and mechanical rate equations have no actual shared mathematical structure that a solver could exploit</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Differential Calculus Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in physical rate interpretations across sciences and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdiffe4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: THE DIFFERENTIAL OPERATOR AND LINEARITY (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">The Differential Operator and Linearity (Tier 5)</div>
            <div class="level-subtitle">Viewing differentiation as a linear transformation mapping smooth function spaces.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of The Differential Operator and Linearity</h3>
                <p>Differentiation, viewed as an operator acting on functions rather than as a property computed for one function at a time, satisfies the linearity property, meaning the derivative of a scaled function equals the scale factor times the original derivative, and the derivative of a sum of functions equals the sum of the individual derivatives, a structural fact that is itself provable directly from the limit definition's own linearity.</p>
                <p>This linearity property is the single algebraic fact that makes differentiating a polynomial term by term valid, that makes the general solution of a linear differential equation a sum of a homogeneous and particular piece, and that makes the entire operator-based D-notation technique for solving constant-coefficient equations mathematically rigorous rather than a mere notational convenience, making linearity the structural backbone connecting these otherwise separate-seeming calculus topics.</p>
                <ul>
                    <li><strong>Linearity is Provable Directly From the Limit Definition: Differentiation's linearity, scaling and additivity both passing through the derivative unchanged, is itself provable directly from the limit definition's own linearity property.</li><li><strong>Linearity is the Structural Backbone of Many Calculus Techniques: This single algebraic fact validates term-by-term polynomial differentiation, the homogeneous-plus-particular decomposition for linear differential equations, and the rigor of operator-based D-notation techniques.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d}{dx}[cf(x)] = c\frac{df}{dx}; \quad \frac{d}{dx}[f(x)+g(x)] = \frac{df}{dx}+\frac{dg}{dx}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Differential Operator and Linearity</h3>
                <p>Symbolically proving the additivity half of linearity directly from the limit definition requires forming the difference quotient for the sum of two functions, algebraically splitting that single difference quotient into two separate difference quotients, one for each original function, and then invoking the limit-of-a-sum-equals-sum-of-limits property, a three-step symbolic chain connecting the operator-level linearity claim back to the most primitive limit laws.</p>
                <p>The differentiation operator's linearity places it formally within the broader mathematical category of linear operators, the same category containing matrix multiplication and integration, meaning any general theorem proved about linear operators in the abstract, such as results about eigenvalues or operator composition, applies automatically to the differentiation operator without needing a separate, calculus-specific proof.</p>
                <ul>
                    <li><strong>Proving Additivity Chains Back to Primitive Limit Laws: Proving additivity requires splitting the sum's difference quotient into two separate difference quotients and invoking the limit-of-a-sum-equals-sum-of-limits property, a symbolic chain connecting operator-level linearity to primitive limit laws.</li><li><strong>Differentiation Belongs to the General Linear Operator Category: Differentiation's linearity places it within the same formal category as matrix multiplication and integration, meaning general linear-operator theorems apply automatically without a separate calculus-specific proof.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{(f+g)(a+h)-(f+g)(a)}{h} = \frac{f(a+h)-f(a)}{h} + \frac{g(a+h)-g(a)}{h}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Differential Operator and Linearity</h3>
                <p>TCAD device sensitivity analysis exploits differentiation's linearity directly when a device's total current is modeled as a sum of several independent physical current components, drift, diffusion, and leakage, since linearity guarantees the total current's sensitivity to any given bias voltage equals the sum of each individual component's own sensitivity, allowing engineers to attribute total sensitivity to specific physical mechanisms rather than treating total current as an indivisible black box.</p>
                <p>Superposition-based circuit analysis for linear passive networks relies on exactly this differentiation linearity property at a foundational level, since decomposing a complex time-varying signal into a sum of simpler component signals, analyzing each component's circuit response separately, and then summing the individual responses back together is only mathematically valid because the governing circuit differential equations are themselves linear operators obeying this exact additivity property.</p>
                <ul>
                    <li><strong>Current Sensitivity Attribution via Linearity: TCAD sensitivity analysis exploits linearity when total current is a sum of drift, diffusion, and leakage components, since linearity guarantees total sensitivity equals the sum of each component's own sensitivity, attributing sensitivity to specific mechanisms.</li><li><strong>Superposition in Linear Circuits Relies on Operator Additivity: Superposition-based circuit analysis, decomposing a signal into components and summing individual responses, is only mathematically valid because governing circuit differential equations are linear operators obeying this exact additivity property.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial I_{total}}{\partial V} = \frac{\partial I_{drift}}{\partial V} + \frac{\partial I_{diffusion}}{\partial V} + \frac{\partial I_{leak}}{\partial V}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Instantaneous Differential Rate Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying instantaneous rates of change, tangent slopes, difference quotients, and rate physics conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Point x</span><span class="ctrl-val" id="calculusdifferential_l5_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferential_l5_c1" min="-5.0" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculusdifferential_l5_c1_val').innerText = this.value + ''; updateLab_calculusdifferential_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Step Size h</span><span class="ctrl-val" id="calculusdifferential_l5_c2_val">0.1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferential_l5_c2" min="0.001" max="1.0" step="0.01" value="0.1" oninput="document.getElementById('calculusdifferential_l5_c2_val').innerText = this.value + ''; updateLab_calculusdifferential_5();">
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
                <div class="ro-label">Tangent Slope f'(x)</div>
                <div class="ro-val" id="calculusdifferential_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Differential Regime</div>
                <div class="ro-val" id="calculusdifferential_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdifferential_l5_q1">
            <div class="quiz-q-text">Why is differentiation's linearity provable directly from the limit definition's own linearity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l5_q1', 0)">A) Differentiation's linearity, that scaling and additivity both pass through the derivative unchanged, is itself a structural consequence provable from the limit definition's own linearity property</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l5_q1', 1)">B) Differentiation's linearity is an independently axiomatic fact with no actual connection to the limit definition at all</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l5_q1', 2)">C) The limit definition underlying derivatives never actually exhibits any linearity property of its own whatsoever</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l5_q1', 3)">D) Linearity is a property that only applies to differentiation itself, never to the underlying limit definition</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferential_l5_q2">
            <div class="quiz-q-text">Why does differentiation's linearity validate term-by-term polynomial differentiation and the homogeneous-plus-particular decomposition for linear differential equations?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l5_q2', 0)">A) This single algebraic linearity fact is the structural backbone making both of these otherwise separate-seeming calculus techniques mathematically valid</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l5_q2', 1)">B) Term-by-term polynomial differentiation and the homogeneous-plus-particular decomposition have no actual relationship to linearity</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l5_q2', 2)">C) Linearity only ever validates term-by-term polynomial differentiation, never any aspect of differential equation solving</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l5_q2', 3)">D) These two calculus techniques are always valid regardless of whether differentiation itself exhibits any linearity property</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferential_l5_q3">
            <div class="quiz-q-text">Why does TCAD sensitivity analysis attribute total current sensitivity to specific physical mechanisms like drift, diffusion, and leakage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l5_q3', 0)">A) Linearity guarantees the total current's sensitivity to any given bias voltage equals the sum of each individual component's own sensitivity, allowing attribution to specific mechanisms rather than an indivisible black box</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l5_q3', 1)">B) Total current sensitivity in TCAD analysis is never actually attributable to any specific individual physical mechanism</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l5_q3', 2)">C) Drift, diffusion, and leakage current components always have exactly identical sensitivity values to bias voltage</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l5_q3', 3)">D) Linearity has no actual relationship to how total current sensitivity can be decomposed into individual components</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Differential Calculus Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the differential operator and linearity and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdiffe5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: LOCAL MONOTONICITY AND FIRST DERIVATIVE TESTS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Local Monotonicity and First Derivative Tests (Tier 6)</div>
            <div class="level-subtitle">Using the sign of the first derivative to determine increasing or decreasing intervals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Local Monotonicity and First Derivative Tests</h3>
                <p>The physical rate interpretation established earlier in this masterclass level, that a derivative represents an instantaneous rate of change, directly explains why a positive derivative at a point means the underlying quantity is instantaneously increasing there and a negative derivative means it is instantaneously decreasing, since the rate's own sign is precisely what the words increasing and decreasing physically mean at that instant.</p>
                <p>This sign-to-behavior correspondence is the direct physical content behind local monotonicity, a purely instantaneous, point-by-point statement about rate direction, which is conceptually distinct from the broader graph-sketching methodology that assembles monotonicity information across entire intervals into a full qualitative picture of a curve's complete shape, a distinct task handled by dedicated curve-sketching technique rather than by the rate-interpretation focus of this particular level.</p>
                <ul>
                    <li><strong>Derivative Sign Directly Means Instantaneous Increase or Decrease: A positive derivative at a point means the underlying quantity is instantaneously increasing there, and a negative derivative means instantaneously decreasing, since rate sign is precisely what these words mean at that instant.</li><li><strong>Local, Instantaneous Monotonicity vs. Whole-Interval Sketching: This level's sign-to-behavior correspondence is a purely instantaneous, point-by-point statement about rate direction, conceptually distinct from the broader interval-spanning graph-sketching methodology covered as its own dedicated technique.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f'(a) \gt 0 \Rightarrow \text{instantaneously increasing at } a; \quad f'(a) \lt 0 \Rightarrow \text{instantaneously decreasing at } a$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Local Monotonicity and First Derivative Tests</h3>
                <p>Symbolically, the first derivative test formalizes this instantaneous sign-to-rate correspondence into a practical test by evaluating the derivative's sign at points surrounding a candidate location, a mechanical application that is only valid because of the fundamental sign-equals-direction relationship established in this level's foundational module, rather than being an independently axiomatic procedure.</p>
                <p>A quantity whose derivative's sign flips rapidly, oscillating between positive and negative across a short interval, represents a physical rate that is itself changing direction frequently, a symbolic signature detectable by examining how the derivative function's own values, not merely its sign at isolated points, vary across that interval, information that becomes directly relevant when assessing whether a measured physical rate is behaving smoothly or erratically.</p>
                <ul>
                    <li><strong>First Derivative Test is a Mechanical Consequence of Sign Meaning: The first derivative test's practical sign-checking procedure is only valid because of the fundamental sign-equals-direction relationship established in this level, rather than being an independently axiomatic test.</li><li><strong>Rapid Sign Flips Signal Erratic Physical Rate Behavior: A derivative whose sign flips rapidly across a short interval represents a physical rate changing direction frequently, a signature detectable by examining the derivative function's own variation, relevant for assessing measurement smoothness.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{sign}(f'(x)) \text{ oscillating rapidly} \Rightarrow \text{erratic underlying rate behavior}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Local Monotonicity and First Derivative Tests</h3>
                <p>A transistor's drain current measured as instantaneously increasing with gate voltage at a specific bias point, a direct application of this level's sign-to-rate correspondence, confirms the device is operating in a region of positive transconductance at that exact point, a point-specific diagnostic engineers check directly during device characterization before committing to the broader, interval-spanning transfer curve sketching covered elsewhere.</p>
                <p>Etch rate monitoring during a plasma process checks the instantaneous sign of etch rate's own time derivative to detect whether the etch rate itself is accelerating or decelerating at the current moment, a real-time, single-instant diagnostic distinct from a full post-process etch profile analysis, giving process engineers an immediate signal about whether an in-progress etch is behaving as expected without waiting for the process to complete.</p>
                <ul>
                    <li><strong>Point-Specific Positive Transconductance Diagnostic: A transistor's drain current instantaneously increasing with gate voltage at a specific bias point confirms positive transconductance at that exact point, a diagnostic engineers check during device characterization before broader transfer curve sketching.</li><li><strong>Real-Time Etch Rate Acceleration Monitoring: Etch rate monitoring checks the instantaneous sign of etch rate's own time derivative to detect acceleration or deceleration at the current moment, a real-time single-instant diagnostic distinct from full post-process profile analysis.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d(\text{ER})}{dt}\Big|_{t_{now}} \gt 0 \Rightarrow \text{etch rate accelerating at this instant}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Instantaneous Differential Rate Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying instantaneous rates of change, tangent slopes, difference quotients, and rate physics conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Point x</span><span class="ctrl-val" id="calculusdifferential_l6_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferential_l6_c1" min="-5.0" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculusdifferential_l6_c1_val').innerText = this.value + ''; updateLab_calculusdifferential_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Step Size h</span><span class="ctrl-val" id="calculusdifferential_l6_c2_val">0.1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferential_l6_c2" min="0.001" max="1.0" step="0.01" value="0.1" oninput="document.getElementById('calculusdifferential_l6_c2_val').innerText = this.value + ''; updateLab_calculusdifferential_6();">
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
                <div class="ro-label">Tangent Slope f'(x)</div>
                <div class="ro-val" id="calculusdifferential_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Differential Regime</div>
                <div class="ro-val" id="calculusdifferential_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdifferential_l6_q1">
            <div class="quiz-q-text">Why does a positive derivative at a point mean the underlying quantity is instantaneously increasing there?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l6_q1', 0)">A) The rate's own sign is precisely what the words increasing and decreasing physically mean at that instant, directly connecting the physical rate interpretation to local monotonicity</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l6_q1', 1)">B) A positive derivative value always indicates the underlying quantity is instantaneously decreasing rather than increasing</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l6_q1', 2)">C) Derivative sign has no actual physical relationship to whether a quantity is increasing or decreasing at any instant</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l6_q1', 3)">D) The sign of a derivative is always completely arbitrary with no connection whatsoever to the quantity's actual behavior</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferential_l6_q2">
            <div class="quiz-q-text">Why is this level's local monotonicity concept conceptually distinct from the broader graph-sketching methodology covered elsewhere?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l6_q2', 0)">A) This level's sign-to-behavior correspondence is a purely instantaneous, point-by-point statement about rate direction, distinct from the interval-spanning methodology that assembles monotonicity across an entire curve's shape</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l6_q2', 1)">B) Local monotonicity and graph-sketching methodology are always exactly the same concept with no meaningful distinction</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l6_q2', 2)">C) Local monotonicity only ever applies to entire intervals, never to any single instantaneous point on a function</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l6_q2', 3)">D) Graph-sketching methodology never actually involves any consideration of a derivative's sign at any point</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferential_l6_q3">
            <div class="quiz-q-text">Why does checking the instantaneous sign of etch rate's own time derivative give process engineers a real-time diagnostic during an in-progress etch?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l6_q3', 0)">A) This single-instant diagnostic detects whether etch rate itself is accelerating or decelerating at the current moment, distinct from a full post-process etch profile analysis that waits for completion</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l6_q3', 1)">B) Checking etch rate's time derivative sign only ever provides information after the entire etch process has fully completed</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l6_q3', 2)">C) Etch rate acceleration or deceleration has no actual relationship to the sign of etch rate's own time derivative</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l6_q3', 3)">D) Real-time etch rate monitoring and full post-process profile analysis always provide exactly the same diagnostic information</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Differential Calculus Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in local monotonicity and first derivative tests and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdiffe6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: DIFFERENTIAL RATE MONITORING IN WAFER CHEMICAL CMP (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Differential Rate Monitoring in Wafer Chemical CMP (Tier 7)</div>
            <div class="level-subtitle">Real-time tracking of wafer oxide polish rates to achieve angstrom-level endpoint control.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Differential Rate Monitoring in Wafer Chemical CMP</h3>
                <p>Chemical mechanical polishing removes material from a wafer surface at a rate governed by the Preston equation, stating that removal rate is proportional to the product of applied pressure and relative pad velocity, and real-time CMP endpoint detection fundamentally monitors the instantaneous time derivative of a proxy signal, such as motor current or optical reflectance, rather than the absolute removal amount itself, since the rate's own instantaneous behavior is what signals a genuine process transition.</p>
                <p>This foundational reliance on instantaneous derivative monitoring, rather than any cumulative or averaged measure, directly applies the physical rate interpretation and instantaneous sign-to-behavior correspondence established throughout this masterclass level, since detecting the exact moment the derivative signal's character changes, not merely its average value over some window, is precisely what determines when the polish process has reached its intended endpoint.</p>
                <ul>
                    <li><strong>CMP Endpoint Detection Monitors the Instantaneous Derivative: Real-time CMP endpoint detection fundamentally monitors the instantaneous time derivative of a proxy signal rather than absolute removal amount, since the rate's own instantaneous behavior signals a genuine process transition.</li><li><strong>Instantaneous Derivative Character Change, Not Cumulative Average: Detecting the exact moment the derivative signal's character changes, not its average value over a window, directly applies the instantaneous sign-to-behavior correspondence established throughout this masterclass level.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RR} = k_p \cdot P \cdot V_{rel} \;\text{(Preston equation)}, \quad \text{endpoint} \iff \frac{d(\text{signal})}{dt} \text{ changes character}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Differential Rate Monitoring in Wafer Chemical CMP</h3>
                <p>Symbolically detecting a CMP endpoint requires computing the derivative of the monitored proxy signal in real time from discretely sampled sensor data, a numerical differentiation procedure directly connecting back to the difference-quotient-versus-true-derivative distinction established at the very start of this masterclass level, since the sampled sensor data's derivative is itself only an approximation to the true, continuous instantaneous rate.</p>
                <p>This numerically-computed derivative signal is typically smoothed with a moving-window filter before the sign or magnitude of its rate of change is checked against an endpoint threshold, a practical symbolic compromise that trades a small amount of instantaneous responsiveness, the pure point-by-point sign-checking covered earlier in this level, for robustness against sensor noise that would otherwise trigger spurious false-positive endpoint detections.</p>
                <ul>
                    <li><strong>Numerical Differentiation of Sampled Sensor Data: Detecting a CMP endpoint requires numerically differentiating discretely sampled sensor data, directly connecting back to the difference-quotient-versus-true-derivative distinction established at the start of this masterclass level.</li><li><strong>Smoothing Trades Responsiveness for Noise Robustness: The numerically-computed derivative signal is smoothed with a moving-window filter before threshold checking, trading pure instantaneous sign-checking responsiveness for robustness against sensor noise and false-positive detections.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d(\text{signal})}{dt}\Big|_{smoothed} = \frac{1}{N}\sum_{i=1}^{N} \frac{s_i - s_{i-1}}{\Delta t}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Differential Rate Monitoring in Wafer Chemical CMP</h3>
                <p>Advanced-node CMP process control for shallow trench isolation polishing relies on exactly this differential rate monitoring framework to detect the precise moment polishing transitions from removing bulk oxide film to exposing the underlying nitride stop layer, a transition that produces a sharp, detectable change in the monitored signal's derivative character precisely because the two materials' different removal rates, governed by different Preston equation coefficients, create a genuine physical rate discontinuity at that exact transition moment.</p>
                <p>This closing-level synthesis demonstrates that every foundational derivative concept covered throughout this masterclass, the difference quotient, tangent-line approximation, differentiability, physical rate interpretation, operator linearity, and local monotonicity, converges on a single practical fab control task, since correctly detecting a CMP endpoint from real-time sensor data requires understanding exactly what a derivative is, what it physically means, and precisely how its instantaneous sign and character change signal a genuine underlying process transition.</p>
                <ul>
                    <li><strong>Sharp Derivative Signature at the STI Oxide-to-Nitride Transition: STI CMP endpoint detection relies on differential rate monitoring to detect the transition from bulk oxide removal to nitride stop exposure, a sharp detectable derivative-character change caused by the two materials' genuinely different Preston equation removal rates.</li><li><strong>Synthesis of Every Foundational Derivative Concept in One Fab Task: Every concept from this masterclass, the difference quotient, tangent approximation, differentiability, physical rate interpretation, linearity, and monotonicity, converges on correctly detecting a CMP endpoint from real-time sensor derivative behavior.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d(\text{signal})}{dt}\Big|_{oxide} \neq \frac{d(\text{signal})}{dt}\Big|_{nitride} \Rightarrow \text{STI endpoint detected}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Instantaneous Differential Rate Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying instantaneous rates of change, tangent slopes, difference quotients, and rate physics conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Point x</span><span class="ctrl-val" id="calculusdifferential_l7_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferential_l7_c1" min="-5.0" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('calculusdifferential_l7_c1_val').innerText = this.value + ''; updateLab_calculusdifferential_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Step Size h</span><span class="ctrl-val" id="calculusdifferential_l7_c2_val">0.1</span></div>
                    <input type="range" class="ctrl-slider" id="calculusdifferential_l7_c2" min="0.001" max="1.0" step="0.01" value="0.1" oninput="document.getElementById('calculusdifferential_l7_c2_val').innerText = this.value + ''; updateLab_calculusdifferential_7();">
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
                <div class="ro-label">Tangent Slope f'(x)</div>
                <div class="ro-val" id="calculusdifferential_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Differential Regime</div>
                <div class="ro-val" id="calculusdifferential_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusdifferential_l7_q1">
            <div class="quiz-q-text">Why does real-time CMP endpoint detection monitor the instantaneous derivative of a proxy signal rather than the absolute removal amount?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l7_q1', 0)">A) The rate's own instantaneous behavior, not any cumulative or averaged measure, is what signals a genuine process transition in the Preston-equation-governed removal process</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l7_q1', 1)">B) CMP endpoint detection always monitors the absolute cumulative removal amount rather than any instantaneous derivative</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l7_q1', 2)">C) The Preston equation governing CMP removal rate has no actual relationship to any derivative-based monitoring approach</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l7_q1', 3)">D) Instantaneous derivative monitoring and absolute removal amount monitoring always provide exactly identical endpoint information</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferential_l7_q2">
            <div class="quiz-q-text">Why is the numerically-computed CMP derivative signal typically smoothed with a moving-window filter before endpoint threshold checking?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l7_q2', 0)">A) Smoothing trades a small amount of instantaneous responsiveness for robustness against sensor noise that would otherwise trigger spurious false-positive endpoint detections</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l7_q2', 1)">B) Smoothing the derivative signal always eliminates all useful information needed for correct endpoint detection entirely</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l7_q2', 2)">C) Sensor noise has no actual relationship to whether a CMP endpoint detection signal requires any smoothing at all</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l7_q2', 3)">D) Moving-window filtering always makes endpoint detection faster and more responsive than unsmoothed instantaneous checking</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusdifferential_l7_q3">
            <div class="quiz-q-text">Why does the STI CMP oxide-to-nitride transition produce a sharp, detectable change in the monitored signal's derivative character?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusdifferential_l7_q3', 0)">A) The two materials' different removal rates, governed by different Preston equation coefficients, create a genuine physical rate discontinuity at that exact transition moment</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l7_q3', 1)">B) Bulk oxide and the underlying nitride stop layer always have exactly identical removal rates during chemical mechanical polishing</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l7_q3', 2)">C) The Preston equation's removal rate coefficients have no actual relationship to detecting any material transition during CMP</button><button class="quiz-option" onclick="checkQuiz('calculusdifferential_l7_q3', 3)">D) A sharp derivative-character change during STI CMP indicates a sensor malfunction rather than a genuine material transition</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusdifferential_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Differential Calculus Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in differential rate monitoring in wafer chemical cmp and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcdiffe7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Master of Differential Rates</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-DIFFERENTIAL-L1-00000000-VERIFIED</div>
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
    "calculusdifferential_l1_q1": {
        "correct": 0,
        "exp": "Because the difference quotient is formed from the change in a function's output divided by the change in its input between two distinct, nearby points over a finite interval, it represents an average rate of change rather than an instantaneous one at a single point."
    },
    "calculusdifferential_l1_q2": {
        "correct": 0,
        "exp": "Because substituting h equals zero directly into the unsimplified difference quotient always produces an undefined zero-over-zero expression, algebraic simplification of the numerator, through expansion, factoring, or rationalization, is required first to cancel the h in the denominator before the limit can be taken."
    },
    "calculusdifferential_l1_q3": {
        "correct": 0,
        "exp": "Because transconductance computed from discretely sampled I-V data is necessarily an average rate between adjacent sample points rather than a true instantaneous derivative, engineers must respect this difference-quotient-versus-derivative distinction when comparing measured and simulated device parameters."
    },
    "calculusdifferential_l2_q1": {
        "correct": 0,
        "exp": "Because the tangent line is constructed to match both the curve's value and its instantaneous direction of travel, measured by the derivative, at that single point, it represents the curve's best possible local linear approximation rather than an arbitrary line through the point."
    },
    "calculusdifferential_l2_q2": {
        "correct": 0,
        "exp": "Because perpendicularity between two lines requires their slopes to be negative reciprocals of each other, the normal line's slope is fully determined the moment the tangent line's slope, which is simply the derivative, is known at that point."
    },
    "calculusdifferential_l2_q3": {
        "correct": 0,
        "exp": "Because small-signal transistor modeling converts a genuinely nonlinear device I-V characteristic into a locally valid linear equation at a chosen DC operating point, with the slope being transconductance, this is a direct, named engineering application of tangent-line approximation."
    },
    "calculusdifferential_l3_q1": {
        "correct": 0,
        "exp": "Because the existence of a finite limiting difference quotient at a point forces the function's value to approach itself continuously there, a one-directional implication provable directly from the derivative's limit definition, differentiability is provably the stronger, more demanding of the two properties."
    },
    "calculusdifferential_l3_q2": {
        "correct": 0,
        "exp": "Because a sharp corner is precisely characterized by the left-hand and right-hand one-sided derivative limits existing separately but disagreeing with each other, this specific pattern is what distinguishes a sharp corner's failure of differentiability from genuine differentiability at a continuous point."
    },
    "calculusdifferential_l3_q3": {
        "correct": 0,
        "exp": "Because this non-differentiable kink produces exactly the one-sided-derivative-disagreement signature characteristic of a sharp corner, this modeling defect causes Newton-Raphson-based circuit simulators, which rely on derivative continuity, to converge poorly or fail entirely near that specific bias point."
    },
    "calculusdifferential_l4_q1": {
        "correct": 0,
        "exp": "Because the derivative's single abstract limiting-difference-quotient definition simply takes on a distinct physical name in each discipline, velocity in mechanics, reaction rate in chemistry, current in electromagnetism, and marginal cost in economics, it is literally the identical underlying mathematical object in every case."
    },
    "calculusdifferential_l4_q2": {
        "correct": 0,
        "exp": "Because these physically-named rate quantities are not separate mathematical structures requiring separate theories but a single mathematical structure wearing different physical names, every differentiation technique and theorem established for the abstract derivative applies immediately and without modification to all of them."
    },
    "calculusdifferential_l4_q3": {
        "correct": 0,
        "exp": "Because representing carrier current, heat flux, and stress relaxation rate all as derivatives within one unified solver architecture is only possible because these genuinely are the same underlying mathematical object, multiphysics TCAD solvers can be built around one shared numerical engine rather than requiring separate solvers per domain."
    },
    "calculusdifferential_l5_q1": {
        "correct": 0,
        "exp": "Because differentiation's linearity, that scaling and additivity both pass through the derivative unchanged, is itself a structural consequence provable directly from the limit definition's own linearity property, this is not an independently axiomatic fact but a derived one."
    },
    "calculusdifferential_l5_q2": {
        "correct": 0,
        "exp": "Because this single algebraic linearity fact validates both term-by-term polynomial differentiation and the homogeneous-plus-particular decomposition for linear differential equations, linearity serves as the structural backbone connecting these otherwise separate-seeming calculus techniques."
    },
    "calculusdifferential_l5_q3": {
        "correct": 0,
        "exp": "Because linearity guarantees the total current's sensitivity to bias voltage equals the sum of each individual component's own sensitivity, drift, diffusion, and leakage, TCAD sensitivity analysis can attribute total sensitivity to specific physical mechanisms rather than treating total current as an indivisible black box."
    },
    "calculusdifferential_l6_q1": {
        "correct": 0,
        "exp": "Because the rate's own sign is precisely what the words increasing and decreasing physically mean at that instant, a positive derivative directly means the underlying quantity is instantaneously increasing there, a direct consequence of the physical rate interpretation established earlier in this level."
    },
    "calculusdifferential_l6_q2": {
        "correct": 0,
        "exp": "Because this level's sign-to-behavior correspondence is a purely instantaneous, point-by-point statement about rate direction, it is conceptually distinct from the broader interval-spanning graph-sketching methodology that assembles monotonicity information into a full qualitative picture of a curve's complete shape."
    },
    "calculusdifferential_l6_q3": {
        "correct": 0,
        "exp": "Because checking the instantaneous sign of etch rate's own time derivative detects whether etch rate is accelerating or decelerating at the current moment, this real-time, single-instant diagnostic gives engineers an immediate signal about an in-progress etch, distinct from waiting for full post-process profile analysis."
    },
    "calculusdifferential_l7_q1": {
        "correct": 0,
        "exp": "Because the rate's own instantaneous behavior, rather than any cumulative or averaged measure, is precisely what signals a genuine process transition, real-time CMP endpoint detection fundamentally monitors the instantaneous time derivative of a proxy signal rather than the absolute removal amount itself."
    },
    "calculusdifferential_l7_q2": {
        "correct": 0,
        "exp": "Because smoothing with a moving-window filter trades a small amount of instantaneous responsiveness, the pure point-by-point sign-checking covered earlier, for robustness against sensor noise that would otherwise trigger spurious false-positive endpoint detections, this practical compromise is applied before threshold checking."
    },
    "calculusdifferential_l7_q3": {
        "correct": 0,
        "exp": "Because the two materials, bulk oxide and the underlying nitride stop layer, have genuinely different removal rates governed by different Preston equation coefficients, this creates a real physical rate discontinuity at the transition moment, producing the sharp, detectable derivative-character change used for STI CMP endpoint detection."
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
        "title": "Differential Calculus Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the difference quotient and the derivative definition and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Differential Calculus Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in geometric interpretation: tangent and normal lines and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Differential Calculus Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in differentiability and its relation to continuity and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Differential Calculus Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in physical rate interpretations across sciences and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Differential Calculus Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the differential operator and linearity and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Differential Calculus Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in local monotonicity and first derivative tests and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Differential Calculus Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in differential rate monitoring in wafer chemical cmp and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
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
    var hash = 'CFS-CALC-DIFFERENTIAL-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusdifferential_1() {

                var v1 = parseFloat(document.getElementById('calculusdifferential_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdifferential_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusdifferential_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusdifferential_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdifferential_2() {

                var v1 = parseFloat(document.getElementById('calculusdifferential_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdifferential_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusdifferential_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusdifferential_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdifferential_3() {

                var v1 = parseFloat(document.getElementById('calculusdifferential_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdifferential_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusdifferential_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusdifferential_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdifferential_4() {

                var v1 = parseFloat(document.getElementById('calculusdifferential_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdifferential_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusdifferential_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusdifferential_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdifferential_5() {

                var v1 = parseFloat(document.getElementById('calculusdifferential_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdifferential_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusdifferential_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusdifferential_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdifferential_6() {

                var v1 = parseFloat(document.getElementById('calculusdifferential_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdifferential_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusdifferential_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusdifferential_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusdifferential_7() {

                var v1 = parseFloat(document.getElementById('calculusdifferential_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusdifferential_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusdifferential_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusdifferential_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusdifferential_1();
    updateLab_calculusdifferential_2();
    updateLab_calculusdifferential_3();
    updateLab_calculusdifferential_4();
    updateLab_calculusdifferential_5();
    updateLab_calculusdifferential_6();
    updateLab_calculusdifferential_7();
    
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
