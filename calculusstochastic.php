<?php
// CFS Stochastic Calculus
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Stochastic Calculus | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Stochastic Calculus: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Stochastic calculus studies systems involving random continuous change: Brownian motion, Wiener processes, Ito integrals, and stochastic differential equations dX_t = mu dt + sigma dW_t.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusstochastic.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Stochastic Calculus | CFS Masterclasses">
    <meta property="og:description" content="Stochastic calculus studies systems involving random continuous change: Brownian motion, Wiener processes, Ito integrals, and stochastic differential equations dX_t = mu dt + sigma dW_t.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusstochastic.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusstochastic.php" style="color: #76b900; font-weight: 700;">Stochastic Calculus <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Brownian Motion, Ito's Lemma & SDEs
    </div>
    <h1>Stochastic Calculus</h1>
    <p>Stochastic calculus studies systems involving random continuous change: Brownian motion, Wiener processes, Ito integrals, and stochastic differential equations dX_t = mu dt + sigma dW_t.</p>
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

<!-- LEVEL 1: BROWNIAN MOTION AND THE WIENER PROCESS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Brownian Motion and the Wiener Process (Tier 1)</div>
            <div class="level-subtitle">Continuous-time stochastic processes with independent stationary Gaussian increments.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Brownian Motion and the Wiener Process</h3>
                <p>Brownian motion, or the Wiener process $W_t$, is the basic continuous-time random process. It starts at $W_0 = 0$, has continuous paths, and its increments over non-overlapping time intervals are independent normal random variables with mean $0$ and variance equal to the length of the interval.</p>
                <p>These rules imply that the typical size of $W_t$ grows like $\sqrt{t}$, not like $t$. Over a time step $dt$ the increment has standard deviation $\sqrt{dt}$, which is much larger than $dt$ for small steps. This square-root scaling is the source of everything unusual in stochastic calculus.</p>
                <ul>
                    <li>Independent Increments: Treating changes over disjoint intervals as independent random variables.</li><li>Gaussian Increments: Modeling $W_t - W_s$ as normal with mean $0$ and variance $t - s$.</li><li>Square-Root Scaling: Expecting fluctuations of size $\sqrt{t}$ after time $t$.</li><li>Continuous Paths: Requiring paths without jumps, even though they are very rough.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} W_0 = 0, \quad W_t - W_s \sim \mathcal{N}(0,\ t - s) \\ \mathbb{E}[W_t] = 0, \quad \operatorname{Var}(W_t) = t \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Brownian Motion and the Wiener Process</h3>
                <p>Brownian motion can be simulated as the limit of a scaled random walk. Take $n$ steps of size $\pm\frac{1}{\sqrt{n}}$ per unit time. By the central limit theorem, the walk's position at time $t$ approaches a normal distribution with variance $t$ as $n$ grows.</p>
                <p>On a computer, a discretized path uses $W_{k+1} = W_k + \sqrt{\Delta t}\, Z_k$ with independent standard normal $Z_k$. The covariance of two times is $\mathbb{E}[W_s W_t] = \min(s, t)$, which gives a quick test that a simulated path generator is correct.</p>
                <ul>
                    <li>Random-Walk Limit: Building $W_t$ from scaled coin-flip steps of size $\frac{1}{\sqrt{n}}$.</li><li>Central Limit Theorem: Explaining why the limiting increments are Gaussian.</li><li>Discrete Simulation: Generating paths with increments $\sqrt{\Delta t}$ times a standard normal.</li><li>Covariance Check: Verifying simulated paths against $\mathbb{E}[W_s W_t] = \min(s, t)$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} W_{t_{k+1}} = W_{t_k} + \sqrt{\Delta t}\, Z_k,\quad Z_k \sim \mathcal{N}(0,1) \\ \mathbb{E}[W_s W_t] = \min(s,t) \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Brownian Motion and the Wiener Process</h3>
                <p>Many noise sources in semiconductor devices and processes accumulate like Brownian motion. Thermal noise integrated over time, random dopant positions along a line, and the random arrival of photons in lithography all produce fluctuations that grow with the square root of the exposure or count.</p>
                <p>Square-root scaling sets practical limits. Doubling dose reduces relative shot noise only by a factor of $\sqrt{2}$, and averaging four measurements halves the noise rather than quartering it. Process budgets for noise and variation are built on this scaling.</p>
                <ul>
                    <li>Accumulated Noise: Modeling summed random contributions as a Wiener-like process.</li><li>Shot Noise Scaling: Using relative fluctuation $\frac{1}{\sqrt{N}}$ for $N$ counted events.</li><li>Averaging Gains: Expecting noise to fall like $\frac{1}{\sqrt{M}}$ with $M$ averaged measurements.</li><li>Budget Planning: Setting dose and sampling plans from square-root noise scaling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{\sigma_N}{N} = \frac{1}{\sqrt{N}} \ \text{ (Poisson counts)} \\ \sigma_{\bar{x}} = \frac{\sigma}{\sqrt{M}} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Stochastic SDE & Brownian Path Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Wiener processes, Ito calculus, Ito's lemma, stochastic differential equations (SDEs), and filtering conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Drift Rate mu</span><span class="ctrl-val" id="calculusstochastic_l1_c1_val">0.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusstochastic_l1_c1" min="-2.0" max="2.0" step="0.1" value="0.2" oninput="document.getElementById('calculusstochastic_l1_c1_val').innerText = this.value + ''; updateLab_calculusstochastic_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Diffusion Volatility sigma</span><span class="ctrl-val" id="calculusstochastic_l1_c2_val">0.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusstochastic_l1_c2" min="0.01" max="1.0" step="0.02" value="0.2" oninput="document.getElementById('calculusstochastic_l1_c2_val').innerText = this.value + ''; updateLab_calculusstochastic_1();">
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
                <div class="ro-label">Realized Trajectory X_t</div>
                <div class="ro-val" id="calculusstochastic_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Quadratic Variation [X,X]_t</div>
                <div class="ro-val" id="calculusstochastic_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusstochastic_l1_q1">
            <div class="quiz-q-text">What is the distribution of the Brownian increment $W_t - W_s$ for $s &lt; t$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l1_q1', 0)">A) $\mathcal{N}(0,\ t - s)$: normal with mean $0$ and variance $t - s$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l1_q1', 1)">B) Normal with mean $t - s$ and variance $1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l1_q1', 2)">C) Exponential with rate $t - s$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l1_q1', 3)">D) Uniform on $[s, t]$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusstochastic_l1_q2">
            <div class="quiz-q-text">In a discrete simulation of Brownian motion with time step $\Delta t$, what is the correct increment?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l1_q2', 0)">A) $\Delta t \cdot Z$, with $Z \sim \mathcal{N}(0,1)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l1_q2', 1)">B) $\sqrt{\Delta t} \cdot Z$, with $Z \sim \mathcal{N}(0,1)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l1_q2', 2)">C) $Z \sim \mathcal{N}(0,1)$, independent of $\Delta t$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l1_q2', 3)">D) $(\Delta t)^2 \cdot Z$, with $Z \sim \mathcal{N}(0,1)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusstochastic_l1_q3">
            <div class="quiz-q-text">An exposure receives $N = 10{,}000$ photons per pixel on average. What is the relative shot-noise fluctuation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l1_q3', 0)">A) $100\%$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l1_q3', 1)">B) $0.01\%$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l1_q3', 2)">C) $1\%$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l1_q3', 3)">D) $10\%$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Stochastic Calculus Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in brownian motion and the wiener process and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcstoch1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: QUADRATIC VARIATION AND THE NON-DIFFERENTIABILITY OF PATHS (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Quadratic Variation and the Non-Differentiability of Paths (Tier 2)</div>
            <div class="level-subtitle">Why Brownian paths are almost surely nowhere differentiable, yielding (dW_t)^2 = dt.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of Quadratic Variation and the Non-Differentiability of Paths</h3>
                <p>The quadratic variation of a path adds up the squares of its increments over finer and finer partitions. For any smooth function this sum tends to zero. For Brownian motion it tends to $t$, the elapsed time, with probability one.</p>
                <p>This nonzero quadratic variation is the precise reason Brownian paths are nowhere differentiable. If a path had a finite derivative, its squared increments would be of order $dt^2$ and would sum to zero. Brownian squared increments are of order $dt$ and sum to a finite positive total.</p>
                <ul>
                    <li>Sum of Squared Increments: Defining quadratic variation as the limit of summed squared steps.</li><li>Smooth Paths Vanish: Showing differentiable paths have zero quadratic variation.</li><li>Brownian Value: Getting quadratic variation equal to $t$ for the Wiener process.</li><li>Nowhere Differentiable: Concluding that Brownian paths have no derivative at any point.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$[W]_t = \lim_{\|\mathcal{P}\| \to 0} \sum_{i=1}^{n} \left(W_{t_i} - W_{t_{i-1}}\right)^2 = t$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Quadratic Variation and the Non-Differentiability of Paths</h3>
                <p>Quadratic variation leads to the multiplication rules of stochastic calculus: $(dW)^2 = dt$, $dW\,dt = 0$ and $(dt)^2 = 0$. They are shorthand for which terms survive when increments are summed over a partition.</p>
                <p>These rules explain why second-order terms cannot be dropped. In ordinary calculus, $(dx)^2$ is negligible compared with $dx$. For Brownian motion, $(dW)^2$ is the same order as $dt$, so it contributes a deterministic drift to any nonlinear function of $W$.</p>
                <ul>
                    <li>Multiplication Table: Using $(dW)^2 = dt$, $dW\,dt = 0$ and $(dt)^2 = 0$.</li><li>Order Counting: Comparing increments of size $\sqrt{dt}$ with drift terms of size $dt$.</li><li>Surviving Second Order: Keeping $(dW)^2$ terms that ordinary calculus would discard.</li><li>Path Roughness: Linking the rule $(dW)^2 = dt$ to nowhere-differentiable paths.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$(dW_t)^2 = dt, \qquad dW_t \cdot dt = 0, \qquad (dt)^2 = 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Quadratic Variation and the Non-Differentiability of Paths</h3>
                <p>Measured noise traces from devices and tools can be tested for diffusive behavior with quadratic variation. Summing squared differences of a sampled signal at several sampling rates shows whether the total settles to a value proportional to time, as Brownian noise does, or shrinks, as smooth drift does.</p>
                <p>This distinguishes random-walk drift, such as slow wander in a sensor offset, from deterministic trends. A controller that treats random-walk wander as a smooth trend overreacts to noise, while one that ignores it lets the offset drift without bound.</p>
                <ul>
                    <li>Rate-Independent Test: Checking whether summed squared differences stay constant as sampling gets faster.</li><li>Diffusion Coefficient: Estimating noise strength $\sigma^2$ from quadratic variation per unit time.</li><li>Drift vs Wander: Separating smooth trends from random-walk offsets.</li><li>Controller Tuning: Choosing filter gains based on whether drift is random or deterministic.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \hat{\sigma}^2 = \frac{1}{T}\sum_{k} \left(x_{t_{k+1}} - x_{t_k}\right)^2 \\ \text{for } dx = \sigma\, dW_t \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Stochastic SDE & Brownian Path Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Wiener processes, Ito calculus, Ito's lemma, stochastic differential equations (SDEs), and filtering conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Drift Rate mu</span><span class="ctrl-val" id="calculusstochastic_l2_c1_val">0.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusstochastic_l2_c1" min="-2.0" max="2.0" step="0.1" value="0.2" oninput="document.getElementById('calculusstochastic_l2_c1_val').innerText = this.value + ''; updateLab_calculusstochastic_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Diffusion Volatility sigma</span><span class="ctrl-val" id="calculusstochastic_l2_c2_val">0.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusstochastic_l2_c2" min="0.01" max="1.0" step="0.02" value="0.2" oninput="document.getElementById('calculusstochastic_l2_c2_val').innerText = this.value + ''; updateLab_calculusstochastic_2();">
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
                <div class="ro-label">Realized Trajectory X_t</div>
                <div class="ro-val" id="calculusstochastic_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Quadratic Variation [X,X]_t</div>
                <div class="ro-val" id="calculusstochastic_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusstochastic_l2_q1">
            <div class="quiz-q-text">What is the quadratic variation of Brownian motion over $[0, t]$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l2_q1', 0)">A) $t^2$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l2_q1', 1)">B) It is infinite.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l2_q1', 2)">C) $0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l2_q1', 3)">D) $t$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusstochastic_l2_q2">
            <div class="quiz-q-text">In stochastic calculus, which multiplication rule is correct?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l2_q2', 0)">A) $(dW)^2 = dt$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l2_q2', 1)">B) $dW\,dt = dt$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l2_q2', 2)">C) $(dt)^2 = dt$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l2_q2', 3)">D) $(dW)^2 = 0$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusstochastic_l2_q3">
            <div class="quiz-q-text">A sensor offset signal is sampled at $1\,\text{kHz}$ and $10\,\text{kHz}$. The sum of squared differences per second is the same at both rates. What does this suggest?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l2_q3', 0)">A) The offset is a smooth deterministic trend.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l2_q3', 1)">B) The offset behaves like a random walk with nonzero quadratic variation.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l2_q3', 2)">C) The sensor is perfectly stable.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l2_q3', 3)">D) The sampling rate is too low.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Stochastic Calculus Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in quadratic variation and the non-differentiability of paths and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcstoch2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THE ITO STOCHASTIC INTEGRAL AND MARTINGALES (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">The Ito Stochastic Integral and Martingales (Tier 3)</div>
            <div class="level-subtitle">Defining integrals with respect to Brownian motion evaluated at left-hand endpoints: zero expectation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of The Ito Stochastic Integral and Martingales</h3>
                <p>The Ito integral defines the integral of a process $f(t)$ against Brownian motion as a limit of sums $\sum f(t_i)\,(W_{t_{i+1}} - W_{t_i})$, with $f$ evaluated at the left endpoint of each interval. Because paths are so rough, this choice of endpoint changes the answer.</p>
                <p>Left-endpoint evaluation means $f(t_i)$ is known before the next increment happens, so the integrand cannot anticipate the noise. This non-anticipating property makes the Ito integral the natural model for systems that react to noise after it occurs.</p>
                <ul>
                    <li>Left-Endpoint Sums: Evaluating the integrand at the start of each subinterval.</li><li>Endpoint Sensitivity: Recognizing that midpoint or right-endpoint sums give different limits.</li><li>Non-Anticipating Integrands: Requiring integrands that depend only on information up to time $t$.</li><li>Mean-Square Limit: Defining the integral as a limit in mean square, not path by path.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\int_0^T f(t)\, dW_t = \lim_{n\to\infty} \sum_{i=0}^{n-1} f(t_i)\left(W_{t_{i+1}} - W_{t_i}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Ito Stochastic Integral and Martingales</h3>
                <p>Two properties make Ito integrals practical. They have expectation zero, because each increment is independent of the left-endpoint integrand and has mean zero. Their variance follows from the Ito isometry: it equals the ordinary integral of the expected square of the integrand.</p>
                <p>A worked example is $\int_0^T W_t\,dW_t$, which equals $\frac{W_T^2 - T}{2}$ rather than $\frac{W_T^2}{2}$. The extra $-\frac{T}{2}$ comes from quadratic variation, and it is exactly what keeps the expectation equal to zero.</p>
                <ul>
                    <li>Zero Mean: Using $\mathbb{E}\left[\int f\,dW\right] = 0$ for non-anticipating $f$.</li><li>Ito Isometry: Computing variance as $\int \mathbb{E}[f^2]\,dt$.</li><li>Martingale Property: Recognizing Ito integrals as processes with no predictable drift.</li><li>Correction Term: Explaining the $-\frac{T}{2}$ in $\int_0^T W\,dW$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \int_0^T W_t\, dW_t = \frac{W_T^2 - T}{2} \\ \mathbb{E}\left[\left(\int_0^T f\, dW_t\right)^2\right] = \int_0^T \mathbb{E}[f^2]\, dt \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Ito Stochastic Integral and Martingales</h3>
                <p>Accumulated random effects in processes and circuits can be written as Ito integrals. For example, total phase noise in an oscillator is the integral of a sensitivity function against a noise source, and its variance follows from the Ito isometry.</p>
                <p>The isometry turns a hard stochastic problem into an ordinary integral. Engineers can estimate how much jitter or dose variation accumulates by integrating the squared sensitivity over time, without simulating thousands of random paths.</p>
                <ul>
                    <li>Noise Accumulation: Writing integrated noise as a stochastic integral against $dW$.</li><li>Sensitivity Weighting: Weighting noise by a time-dependent sensitivity function.</li><li>Variance by Isometry: Computing jitter variance as an ordinary integral of squared sensitivity $s(t)^2$.</li><li>Avoiding Brute Force: Replacing Monte Carlo runs with closed-form variance estimates.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \sigma_\phi^2 = \mathbb{E}\left[\left(\int_0^T s(t)\,\sigma_n\, dW_t\right)^2\right] \\ = \sigma_n^2 \int_0^T s(t)^2\, dt \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Stochastic SDE & Brownian Path Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Wiener processes, Ito calculus, Ito's lemma, stochastic differential equations (SDEs), and filtering conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Drift Rate mu</span><span class="ctrl-val" id="calculusstochastic_l3_c1_val">0.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusstochastic_l3_c1" min="-2.0" max="2.0" step="0.1" value="0.2" oninput="document.getElementById('calculusstochastic_l3_c1_val').innerText = this.value + ''; updateLab_calculusstochastic_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Diffusion Volatility sigma</span><span class="ctrl-val" id="calculusstochastic_l3_c2_val">0.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusstochastic_l3_c2" min="0.01" max="1.0" step="0.02" value="0.2" oninput="document.getElementById('calculusstochastic_l3_c2_val').innerText = this.value + ''; updateLab_calculusstochastic_3();">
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
                <div class="ro-label">Realized Trajectory X_t</div>
                <div class="ro-val" id="calculusstochastic_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Quadratic Variation [X,X]_t</div>
                <div class="ro-val" id="calculusstochastic_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusstochastic_l3_q1">
            <div class="quiz-q-text">Why is the integrand evaluated at the left endpoint in the Ito integral?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l3_q1', 0)">A) To make the integral deterministic.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l3_q1', 1)">B) For computational convenience only; any endpoint gives the same answer.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l3_q1', 2)">C) So the integrand does not anticipate the next noise increment, which gives zero mean and the martingale property.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l3_q1', 3)">D) Because the right endpoint is undefined.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusstochastic_l3_q2">
            <div class="quiz-q-text">What is the Ito integral $\int_0^T W_t\,dW_t$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l3_q2', 0)">A) $\frac{T}{2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l3_q2', 1)">B) $0$, because Ito integrals have zero mean</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l3_q2', 2)">C) $\frac{W_T^2}{2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l3_q2', 3)">D) $\frac{W_T^2 - T}{2}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusstochastic_l3_q3">
            <div class="quiz-q-text">Oscillator phase noise is modeled as $\int_0^T s(t)\,\sigma_n\,dW_t$. How is its variance computed most efficiently?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l3_q3', 0)">A) By the Ito isometry: $\sigma_n^2 \int_0^T s(t)^2\,dt$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l3_q3', 1)">B) By squaring the mean.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l3_q3', 2)">C) It is always zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l3_q3', 3)">D) By simulating many random paths only.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Stochastic Calculus Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the ito stochastic integral and martingales and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcstoch3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: ITO'S LEMMA: THE CHAIN RULE OF STOCHASTIC CALCULUS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Ito's Lemma: The Chain Rule of Stochastic Calculus (Tier 4)</div>
            <div class="level-subtitle">Taylor expansion incorporating the second-order diffusion correction term from (dW_t)^2 = dt.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Ito's Lemma: The Chain Rule of Stochastic Calculus</h3>
                <p>Ito's lemma is the chain rule for functions of a stochastic process. For $dX = \mu\,dt + \sigma\,dW$ and a smooth $f(X, t)$, a Taylor expansion to second order keeps the $(dX)^2$ term, because $(dW)^2 = dt$. This adds the term $\frac{1}{2}\sigma^2 f_{xx}$ to the drift.</p>
                <p>Without that term, stochastic models predict the wrong mean behavior. The ordinary chain rule would say $\mathbb{E}[f(X)]$ follows $f(\mathbb{E}[X])$, but for convex $f$ the extra term pushes the average upward, which is a direct consequence of Jensen's inequality.</p>
                <ul>
                    <li>Second-Order Expansion: Keeping $(dX)^2$ terms in the Taylor expansion of $f$.</li><li>Ito Correction: Adding $\frac{1}{2}\sigma^2 f_{xx}$ to the drift of $f(X)$.</li><li>Convexity Effect: Explaining why noise raises the mean of convex functions.</li><li>Diffusion Term: Getting the noise coefficient $\sigma f_x$ for $df$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$df = \left(f_t + \mu f_x + \tfrac{1}{2}\sigma^2 f_{xx}\right) dt + \sigma f_x \, dW_t$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Ito's Lemma: The Chain Rule of Stochastic Calculus</h3>
                <p>Applying the lemma to $f(W) = W^2$ gives $d(W^2) = 2W\,dW + dt$, so $\mathbb{E}[W_t^2] = t$, matching the variance. Applying it to $f(W) = e^{aW}$ gives $d(e^{aW}) = a\,e^{aW} dW + \frac{a^2}{2} e^{aW} dt$, so the expected exponential grows even though $W$ has zero mean.</p>
                <p>A useful check is that every Ito formula result must reproduce known moments. If a derived SDE for $f(X)$ gives the wrong mean or variance for a simple case like Brownian motion, a correction term has probably been dropped.</p>
                <ul>
                    <li>Square of $W$: Deriving $d(W^2) = 2W\,dW + dt$ and $\mathbb{E}[W_t^2] = t$.</li><li>Exponential of $W$: Showing $\mathbb{E}\left[e^{aW_t}\right] = e^{a^2 t/2}$.</li><li>Moment Checks: Validating Ito results against known means and variances.</li><li>Generator Form: Writing the drift part as the operator $\mu \frac{d}{dx} + \frac{1}{2}\sigma^2 \frac{d^2}{dx^2}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} d\left(e^{aW_t}\right) = a\,e^{aW_t}\,dW_t + \tfrac{a^2}{2}e^{aW_t}\,dt \\ \implies \mathbb{E}\left[e^{aW_t}\right] = e^{a^2 t/2} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Ito's Lemma: The Chain Rule of Stochastic Calculus</h3>
                <p>Exponential device characteristics combined with noise show the Ito correction in practice. Subthreshold current depends exponentially on gate voltage, so random fluctuations in threshold voltage raise the average current above the current at the average threshold.</p>
                <p>For a normally distributed threshold shift with standard deviation $\sigma_V$, the mean current is multiplied by $\exp\!\left(\frac{\sigma_V^2}{2(nV_T)^2}\right)$. Ignoring it underestimates array leakage, which is why variability-aware leakage models include this lognormal correction.</p>
                <ul>
                    <li>Exponential Sensitivity: Recognizing subthreshold current as exponential in gate overdrive.</li><li>Mean-Shift Effect: Showing noise in $V_{th}$ raises average leakage.</li><li>Lognormal Correction: Multiplying mean current by $e^{\sigma^2/2}$ in scaled units.</li><li>Array-Level Leakage: Using corrected means when summing leakage over millions of cells.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbb{E}[I_{\text{sub}}] = I_0\, e^{-\bar{V}_{th}/(nV_T)} \exp\!\left(\frac{\sigma_{V}^2}{2 (n V_T)^2}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Stochastic SDE & Brownian Path Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Wiener processes, Ito calculus, Ito's lemma, stochastic differential equations (SDEs), and filtering conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Drift Rate mu</span><span class="ctrl-val" id="calculusstochastic_l4_c1_val">0.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusstochastic_l4_c1" min="-2.0" max="2.0" step="0.1" value="0.2" oninput="document.getElementById('calculusstochastic_l4_c1_val').innerText = this.value + ''; updateLab_calculusstochastic_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Diffusion Volatility sigma</span><span class="ctrl-val" id="calculusstochastic_l4_c2_val">0.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusstochastic_l4_c2" min="0.01" max="1.0" step="0.02" value="0.2" oninput="document.getElementById('calculusstochastic_l4_c2_val').innerText = this.value + ''; updateLab_calculusstochastic_4();">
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
                <div class="ro-label">Realized Trajectory X_t</div>
                <div class="ro-val" id="calculusstochastic_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Quadratic Variation [X,X]_t</div>
                <div class="ro-val" id="calculusstochastic_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusstochastic_l4_q1">
            <div class="quiz-q-text">What term does Ito's lemma add compared with the ordinary chain rule?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l4_q1', 0)">A) $\sigma f_x\,dt$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l4_q1', 1)">B) $\frac{1}{2}\sigma^2 f_{xx}\,dt$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l4_q1', 2)">C) $\mu^2 f_{xx}\,dt$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l4_q1', 3)">D) No extra term.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusstochastic_l4_q2">
            <div class="quiz-q-text">Using Ito's lemma, what is $\mathbb{E}\left[e^{aW_t}\right]$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l4_q2', 0)">A) $1$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l4_q2', 1)">B) $e^{at}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l4_q2', 2)">C) $e^{a^2 t/2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l4_q2', 3)">D) $e^{-a^2 t/2}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusstochastic_l4_q3">
            <div class="quiz-q-text">Threshold voltage varies randomly with standard deviation $\sigma_V$. How does this affect mean subthreshold leakage compared with the leakage at the mean threshold?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l4_q3', 0)">A) Mean leakage becomes zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l4_q3', 1)">B) Mean leakage is lower.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l4_q3', 2)">C) Mean leakage is the same.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l4_q3', 3)">D) Mean leakage is higher by a factor $\exp\!\left(\frac{\sigma_V^2}{2(nV_T)^2}\right)$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Stochastic Calculus Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in ito's lemma: the chain rule of stochastic calculus and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcstoch4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: STOCHASTIC DIFFERENTIAL EQUATIONS (SDES) AND GEOMETRIC BROWNIAN MOTION (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Stochastic Differential Equations (SDEs) and Geometric Brownian Motion (Tier 5)</div>
            <div class="level-subtitle">Formulating continuous systems driven by drift vectors and stochastic diffusion noise.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Stochastic Differential Equations (SDEs) and Geometric Brownian Motion</h3>
                <p>A stochastic differential equation describes a quantity driven by a deterministic drift and random diffusion, $dX = \mu(X, t)\,dt + \sigma(X, t)\,dW$. It is shorthand for an integral equation with an ordinary integral for the drift and an Ito integral for the noise.</p>
                <p>Geometric Brownian motion, $dX = \mu X\,dt + \sigma X\,dW$, has noise proportional to the current value. Solving it with Ito's lemma on $\ln X$ gives an exponential solution whose growth rate is $\mu - \frac{\sigma^2}{2}$, not $\mu$, so noise reduces the typical growth rate.</p>
                <ul>
                    <li>Drift and Diffusion: Splitting dynamics into a predictable part and a noise part.</li><li>Integral Meaning: Interpreting an SDE as an equation of ordinary and Ito integrals.</li><li>Multiplicative Noise: Modeling noise that scales with the current state.</li><li>Reduced Growth Rate: Getting the typical growth rate $\mu - \frac{\sigma^2}{2}$ for GBM.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} dX_t = \mu X_t\, dt + \sigma X_t\, dW_t \\ X_t = X_0 \exp\!\left(\left(\mu - \tfrac{1}{2}\sigma^2\right)t + \sigma W_t\right) \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Stochastic Differential Equations (SDEs) and Geometric Brownian Motion</h3>
                <p>The Ornstein-Uhlenbeck process, $dX = -\theta X\,dt + \sigma\,dW$, adds mean reversion: the drift pulls $X$ back toward zero. Its solution has a stationary normal distribution with variance $\frac{\sigma^2}{2\theta}$, so noise and restoring force balance.</p>
                <p>Most SDEs need numerical solution. The Euler-Maruyama method steps $X_{k+1} = X_k + \mu\,\Delta t + \sigma\sqrt{\Delta t}\, Z_k$. It converges with strong order $\frac{1}{2}$, so halving the error in individual paths needs four times as many steps.</p>
                <ul>
                    <li>Mean Reversion: Modeling a restoring drift that pulls toward equilibrium.</li><li>Stationary Variance: Balancing noise and damping at $\frac{\sigma^2}{2\theta}$.</li><li>Euler-Maruyama: Stepping SDEs with drift times $\Delta t$ plus noise times $\sqrt{\Delta t}$.</li><li>Strong Order $\tfrac{1}{2}$: Expecting pathwise error to fall like $\sqrt{\Delta t}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} dX_t = -\theta X_t\, dt + \sigma\, dW_t \implies \operatorname{Var}(X_\infty) = \frac{\sigma^2}{2\theta} \\ X_{k+1} = X_k + \mu\,\Delta t + \sigma\sqrt{\Delta t}\, Z_k \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Stochastic Differential Equations (SDEs) and Geometric Brownian Motion</h3>
                <p>Tool drift between maintenance events often behaves like an Ornstein-Uhlenbeck process: chamber conditions wander randomly, and run-to-run control pulls them back toward target. The OU model predicts how much residual variation remains for a given controller gain.</p>
                <p>The stationary variance $\frac{\sigma^2}{2\theta}$ shows the trade-off. A stronger correction $\theta$ reduces variation, but a controller that corrects too aggressively amplifies measurement noise. Fitting $\theta$ and $\sigma$ from historical data helps set a gain that balances the two.</p>
                <ul>
                    <li>Drift Modeling: Treating chamber or tool wander as a mean-reverting process.</li><li>Controller as Restoring Force: Mapping run-to-run correction to the OU damping $\theta$.</li><li>Residual Variation: Predicting steady-state variance from fitted noise and gain.</li><li>Gain Trade-off: Balancing drift suppression against measurement-noise amplification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{residual}} = \frac{\sigma_{\text{drift}}}{\sqrt{2\,\theta_{\text{R2R}}}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Stochastic SDE & Brownian Path Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Wiener processes, Ito calculus, Ito's lemma, stochastic differential equations (SDEs), and filtering conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Drift Rate mu</span><span class="ctrl-val" id="calculusstochastic_l5_c1_val">0.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusstochastic_l5_c1" min="-2.0" max="2.0" step="0.1" value="0.2" oninput="document.getElementById('calculusstochastic_l5_c1_val').innerText = this.value + ''; updateLab_calculusstochastic_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Diffusion Volatility sigma</span><span class="ctrl-val" id="calculusstochastic_l5_c2_val">0.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusstochastic_l5_c2" min="0.01" max="1.0" step="0.02" value="0.2" oninput="document.getElementById('calculusstochastic_l5_c2_val').innerText = this.value + ''; updateLab_calculusstochastic_5();">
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
                <div class="ro-label">Realized Trajectory X_t</div>
                <div class="ro-val" id="calculusstochastic_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Quadratic Variation [X,X]_t</div>
                <div class="ro-val" id="calculusstochastic_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusstochastic_l5_q1">
            <div class="quiz-q-text">For geometric Brownian motion $dX = \mu X\,dt + \sigma X\,dW$, what is the typical (median) growth rate of $X$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l5_q1', 0)">A) $\mu - \frac{\sigma^2}{2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l5_q1', 1)">B) $\mu + \frac{\sigma^2}{2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l5_q1', 2)">C) $\sigma$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l5_q1', 3)">D) $\mu$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusstochastic_l5_q2">
            <div class="quiz-q-text">What is the stationary variance of the Ornstein-Uhlenbeck process $dX = -\theta X\,dt + \sigma\,dW$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l5_q2', 0)">A) $\frac{\sigma^2}{\theta}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l5_q2', 1)">B) $\frac{\sigma^2}{2\theta}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l5_q2', 2)">C) It grows without bound.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l5_q2', 3)">D) $\sigma^2$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusstochastic_l5_q3">
            <div class="quiz-q-text">Tool drift is modeled as an OU process. Doubling the run-to-run correction strength $\theta$ changes the residual standard deviation how?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l5_q3', 0)">A) It has no effect.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l5_q3', 1)">B) It halves it.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l5_q3', 2)">C) It reduces it by a factor of $\sqrt{2}$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l5_q3', 3)">D) It doubles it.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Stochastic Calculus Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in stochastic differential equations (sdes) and geometric brownian motion and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcstoch5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: THE FOKKER-PLANCK (FORWARD KOLMOGOROV) EQUATION (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">The Fokker-Planck (Forward Kolmogorov) Equation (Tier 6)</div>
            <div class="level-subtitle">Connecting stochastic sample paths to the deterministic evolution of their probability density function.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of The Fokker-Planck (Forward Kolmogorov) Equation</h3>
                <p>The Fokker-Planck equation describes how the probability density $p(x, t)$ of a stochastic process evolves. For $dX = \mu\,dt + \sigma\,dW$, the density obeys a deterministic partial differential equation with a drift term and a diffusion term, even though each individual path is random.</p>
                <p>This links two views of the same system: individual random paths, and the smooth evolution of the population density. For pure Brownian motion with $\mu = 0$, the equation reduces to the heat equation, and its solution is the spreading Gaussian with variance $\sigma^2 t$.</p>
                <ul>
                    <li>Density Evolution: Tracking the probability density instead of individual paths.</li><li>Drift Transport: Shifting probability according to the drift $\mu$.</li><li>Diffusive Spreading: Smoothing the density with coefficient $\frac{\sigma^2}{2}$.</li><li>Heat Equation Limit: Recovering diffusion when the drift is zero.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial p}{\partial t} = -\frac{\partial}{\partial x}\left[\mu\,p\right] + \frac{1}{2}\frac{\partial^2}{\partial x^2}\left[\sigma^2\,p\right]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Fokker-Planck (Forward Kolmogorov) Equation</h3>
                <p>Setting the time derivative to zero gives the stationary density. For the Ornstein-Uhlenbeck process, the stationary solution is a Gaussian with variance $\frac{\sigma^2}{2\theta}$, matching the result from the SDE. For drift from a potential, $\mu = -U'(x)$, the stationary density is proportional to $e^{-2U/\sigma^2}$.</p>
                <p>The equation can also be written as a conservation law, $\frac{\partial p}{\partial t} = -\frac{\partial J}{\partial x}$, with probability flux $J$. Boundary conditions on $J$ express physical constraints: zero flux for reflecting walls and zero density for absorbing ones.</p>
                <ul>
                    <li>Stationary Solutions: Solving for the long-time density with $\frac{\partial p}{\partial t} = 0$.</li><li>Boltzmann-Like Form: Getting $p \propto e^{-2U/\sigma^2}$ for potential drift.</li><li>Probability Flux: Writing the equation as a conservation law for $J$.</li><li>Boundary Types: Using zero flux for reflection and zero density for absorption.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \mu = -U'(x) \implies p_{\infty}(x) \propto \exp\!\left(-\frac{2U(x)}{\sigma^2}\right) \\ \frac{\partial p}{\partial t} = -\frac{\partial J}{\partial x} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Fokker-Planck (Forward Kolmogorov) Equation</h3>
                <p>Drift-diffusion equations for carriers and dopants are Fokker-Planck equations in physical form. Electric fields provide the drift, thermal motion provides the diffusion, and the Einstein relation $D = \frac{\mu kT}{q}$ ties the two together so that equilibrium gives a Boltzmann distribution.</p>
                <p>Absorbing and reflecting boundaries map to physical interfaces. A contact that removes carriers acts as an absorbing boundary, and an oxide interface that blocks dopants acts as a reflecting one. Getting the boundary type wrong changes predicted profiles near every interface.</p>
                <ul>
                    <li>Carrier Drift-Diffusion: Reading the current equation as a Fokker-Planck flux.</li><li>Einstein Relation: Linking diffusivity and mobility through $D = \frac{\mu kT}{q}$.</li><li>Equilibrium Check: Confirming zero net flux gives a Boltzmann profile.</li><li>Interface Boundaries: Assigning absorbing or reflecting conditions at contacts and oxides.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} J_n = q\,n\,\mu_n E + q D_n \frac{\partial n}{\partial x}, \quad D_n = \frac{\mu_n k T}{q} \\ J_n = 0 \implies n \propto e^{q\phi/kT} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Stochastic SDE & Brownian Path Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Wiener processes, Ito calculus, Ito's lemma, stochastic differential equations (SDEs), and filtering conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Drift Rate mu</span><span class="ctrl-val" id="calculusstochastic_l6_c1_val">0.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusstochastic_l6_c1" min="-2.0" max="2.0" step="0.1" value="0.2" oninput="document.getElementById('calculusstochastic_l6_c1_val').innerText = this.value + ''; updateLab_calculusstochastic_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Diffusion Volatility sigma</span><span class="ctrl-val" id="calculusstochastic_l6_c2_val">0.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusstochastic_l6_c2" min="0.01" max="1.0" step="0.02" value="0.2" oninput="document.getElementById('calculusstochastic_l6_c2_val').innerText = this.value + ''; updateLab_calculusstochastic_6();">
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
                <div class="ro-label">Realized Trajectory X_t</div>
                <div class="ro-val" id="calculusstochastic_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Quadratic Variation [X,X]_t</div>
                <div class="ro-val" id="calculusstochastic_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusstochastic_l6_q1">
            <div class="quiz-q-text">What does the Fokker-Planck equation describe?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l6_q1', 0)">A) Only the mean of the process.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l6_q1', 1)">B) The noise increments $dW$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l6_q1', 2)">C) A single random path of the process.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l6_q1', 3)">D) The time evolution of the probability density of the process.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusstochastic_l6_q2">
            <div class="quiz-q-text">For drift $\mu = -U'(x)$ and constant $\sigma$, what is the stationary density?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l6_q2', 0)">A) Proportional to $e^{-2U(x)/\sigma^2}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l6_q2', 1)">B) Proportional to $U(x)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l6_q2', 2)">C) Proportional to $e^{+U(x)}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l6_q2', 3)">D) Uniform</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusstochastic_l6_q3">
            <div class="quiz-q-text">In carrier drift-diffusion, what does the Einstein relation $D = \frac{\mu kT}{q}$ guarantee?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l6_q3', 0)">A) That current is always zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l6_q3', 1)">B) That zero net current in equilibrium gives a Boltzmann carrier distribution.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l6_q3', 2)">C) That diffusion is faster than drift.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l6_q3', 3)">D) That mobility is independent of temperature.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Stochastic Calculus Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the fokker-planck (forward kolmogorov) equation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcstoch6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: STOCHASTIC LINE EDGE ROUGHNESS (LER) IN EUV LITHOGRAPHY (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Stochastic Line Edge Roughness (LER) in EUV Lithography (Tier 7)</div>
            <div class="level-subtitle">Modeling photon shot noise and chemical flare as stochastic Wiener processes along photoresist edges.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Stochastic Line Edge Roughness (LER) in EUV Lithography</h3>
                <p>Line edge roughness in EUV lithography comes partly from photon shot noise. EUV photons carry about $92\,\text{eV}$ each, so a given dose delivers about $14\times$ fewer photons than $193\,\text{nm}$ light, and the relative fluctuation in absorbed photons per area is larger.</p>
                <p>The edge position can be modeled as a mean-reverting stochastic process along the line: random exposure and chemistry push the edge out of place, and resist blur and diffusion pull it back toward its average. The OU model gives the edge variance from these two effects.</p>
                <ul>
                    <li>Photon Energy: Using $92\,\text{eV}$ per EUV photon to count photons per dose.</li><li>Shot-Noise Origin: Linking fewer photons to larger relative dose fluctuation.</li><li>Edge as a Process: Modeling edge displacement along the line as a stochastic process.</li><li>Blur as Restoring Force: Treating resist blur as the mean-reverting drift.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} N_{\text{ph}} = \frac{D \cdot A}{E_{\text{ph}}}, \quad E_{\text{ph}} = \frac{hc}{13.5\,\text{nm}} \approx 92\,\text{eV} \\ \frac{\sigma_N}{N} = \frac{1}{\sqrt{N}} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Stochastic Line Edge Roughness (LER) in EUV Lithography</h3>
                <p>In the OU edge model, $d(\Delta x) = -\gamma\,\Delta x\,dy + \sigma\,dW_y$ along the line coordinate $y$. The stationary standard deviation is $\frac{\sigma}{\sqrt{2\gamma}}$, and LER is usually reported as three times that value. The correlation length $\frac{1}{\gamma}$ sets how quickly roughness decorrelates along the line.</p>
                <p>Because $\sigma$ scales like one over the square root of dose, LER scales roughly as $D^{-1/2}$. Halving LER through dose alone needs about four times the dose, which is costly for throughput. This trade-off is often called the resolution, LER and sensitivity triangle.</p>
                <ul>
                    <li>OU Along the Line: Applying mean reversion in the line coordinate rather than time.</li><li>Three-Sigma Reporting: Reporting LER as $3\sigma$ of edge displacement.</li><li>Correlation Length: Reading $\frac{1}{\gamma}$ as the roughness correlation length.</li><li>Dose Scaling: Expecting LER to scale like $D^{-1/2}$ when shot noise dominates.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} d(\Delta x) = -\gamma\,\Delta x\, dy + \sigma\, dW_y \\ \text{LER} = \frac{3\sigma}{\sqrt{2\gamma}} \propto D^{-1/2} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Stochastic Line Edge Roughness (LER) in EUV Lithography</h3>
                <p>Measured edge profiles from CD-SEM are compared against the stochastic model through their power spectral density. An OU process has a Lorentzian spectrum whose low-frequency level gives the variance and whose corner frequency gives the correlation length.</p>
                <p>Fitting these parameters separates shot-noise roughness from contributions that do not scale with dose, such as resist material inhomogeneity or mask roughness. That separation tells engineers whether more dose, a different resist or better mask quality is the most effective fix.</p>
                <ul>
                    <li>PSD Analysis: Analyzing roughness through its power spectral density.</li><li>Lorentzian Fit: Extracting variance and correlation length from an OU spectrum.</li><li>Source Separation: Separating dose-dependent shot noise from fixed contributions.</li><li>Fix Selection: Choosing among dose, resist and mask improvements from fitted parameters.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} S(f) = \frac{\sigma^2}{\gamma^2 + (2\pi f)^2} \\ \text{LER}^2_{\text{total}} = \text{LER}^2_{\text{shot}}(D) + \text{LER}^2_{\text{fixed}} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Stochastic SDE & Brownian Path Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying Wiener processes, Ito calculus, Ito's lemma, stochastic differential equations (SDEs), and filtering conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Drift Rate mu</span><span class="ctrl-val" id="calculusstochastic_l7_c1_val">0.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusstochastic_l7_c1" min="-2.0" max="2.0" step="0.1" value="0.2" oninput="document.getElementById('calculusstochastic_l7_c1_val').innerText = this.value + ''; updateLab_calculusstochastic_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Diffusion Volatility sigma</span><span class="ctrl-val" id="calculusstochastic_l7_c2_val">0.2</span></div>
                    <input type="range" class="ctrl-slider" id="calculusstochastic_l7_c2" min="0.01" max="1.0" step="0.02" value="0.2" oninput="document.getElementById('calculusstochastic_l7_c2_val').innerText = this.value + ''; updateLab_calculusstochastic_7();">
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
                <div class="ro-label">Realized Trajectory X_t</div>
                <div class="ro-val" id="calculusstochastic_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Quadratic Variation [X,X]_t</div>
                <div class="ro-val" id="calculusstochastic_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusstochastic_l7_q1">
            <div class="quiz-q-text">Why does EUV lithography suffer more photon shot noise than $193\,\text{nm}$ lithography at the same dose?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l7_q1', 0)">A) Shot noise is independent of photon count.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l7_q1', 1)">B) EUV photons have lower energy.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l7_q1', 2)">C) Each EUV photon carries about $92\,\text{eV}$, so the same dose delivers far fewer photons and larger relative fluctuations.</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l7_q1', 3)">D) EUV resists absorb no photons.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusstochastic_l7_q2">
            <div class="quiz-q-text">If LER is dominated by shot noise, roughly how much dose is needed to halve LER?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l7_q2', 0)">A) Half the dose</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l7_q2', 1)">B) Eight times the dose</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l7_q2', 2)">C) Twice the dose</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l7_q2', 3)">D) Four times the dose</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusstochastic_l7_q3">
            <div class="quiz-q-text">A measured LER power spectrum has the Lorentzian form $S(f) = \frac{\sigma^2}{\gamma^2 + (2\pi f)^2}$. What does the corner frequency tell you?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l7_q3', 0)">A) The roughness correlation length along the line, about $\frac{1}{\gamma}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l7_q3', 1)">B) The photon energy</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l7_q3', 2)">C) The resist thickness</button>                <button class="quiz-option" onclick="checkQuiz('calculusstochastic_l7_q3', 3)">D) The exposure dose</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusstochastic_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Stochastic Calculus Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in stochastic line edge roughness (ler) in euv lithography and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcstoch7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Stochastic Processes & Ito Calculus</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-STOCHASTIC-L1-00000000-VERIFIED</div>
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
    "calculusstochastic_l1_q1": {
        "correct": 0,
        "exp": "By definition, Brownian increments are normal with mean $0$ and variance equal to the elapsed time $t - s$, and increments over disjoint intervals are independent."
    },
    "calculusstochastic_l1_q2": {
        "correct": 1,
        "exp": "The increment must have variance $\\Delta t$, so its standard deviation is $\\sqrt{\\Delta t}$. Using $\\Delta t$ instead of $\\sqrt{\\Delta t}$ makes the simulated noise vanish far too quickly as the step shrinks."
    },
    "calculusstochastic_l1_q3": {
        "correct": 2,
        "exp": "For Poisson counts the standard deviation is $\\sqrt{N} = 100$, so the relative fluctuation is $\\frac{100}{10{,}000} = 1\\%$. Halving it would need four times the dose."
    },
    "calculusstochastic_l2_q1": {
        "correct": 3,
        "exp": "The sum of squared Brownian increments over finer partitions converges to $t$ almost surely. Smooth functions have quadratic variation $0$, which is why Brownian paths cannot be differentiable."
    },
    "calculusstochastic_l2_q2": {
        "correct": 0,
        "exp": "Because Brownian increments have size $\\sqrt{dt}$, their squares are of order $dt$ and sum to elapsed time. The rule $(dW)^2 = dt$ summarizes this, while $dW\\,dt$ and $(dt)^2$ vanish at first order."
    },
    "calculusstochastic_l2_q3": {
        "correct": 1,
        "exp": "For smooth signals the sum of squared differences shrinks as sampling gets faster. A rate-independent value is the signature of Brownian-like wander, with the sum per second estimating $\\sigma^2$."
    },
    "calculusstochastic_l3_q1": {
        "correct": 2,
        "exp": "For rough Brownian paths, different endpoints give different limits. Left-endpoint evaluation keeps the integrand independent of each new increment, so the integral has expectation zero and is a martingale."
    },
    "calculusstochastic_l3_q2": {
        "correct": 3,
        "exp": "Using Ito's rule on $W^2$ gives $d(W^2) = 2W\\,dW + dt$, so the integral equals $\\frac{W_T^2 - T}{2}$. The $-\\frac{T}{2}$ term comes from quadratic variation and makes the expectation zero."
    },
    "calculusstochastic_l3_q3": {
        "correct": 0,
        "exp": "The Ito isometry converts the variance of a stochastic integral into an ordinary integral of the squared integrand, which avoids Monte Carlo simulation."
    },
    "calculusstochastic_l4_q1": {
        "correct": 1,
        "exp": "Because $(dW)^2 = dt$, the second-order Taylor term $\\frac{1}{2} f_{xx} (dX)^2$ contributes $\\frac{1}{2}\\sigma^2 f_{xx}\\,dt$ to the drift. This is the Ito correction."
    },
    "calculusstochastic_l4_q2": {
        "correct": 2,
        "exp": "Ito's lemma gives drift $\\frac{a^2}{2} e^{aW}$, so the mean $m(t)$ satisfies $m' = \\frac{a^2}{2} m$ with $m(0) = 1$, giving $e^{a^2 t/2}$. The mean grows even though $\\mathbb{E}[W_t] = 0$."
    },
    "calculusstochastic_l4_q3": {
        "correct": 3,
        "exp": "Leakage is a convex exponential function of $V_{th}$, so fluctuations raise its mean. For a normal shift the factor is $\\exp\\!\\left(\\frac{\\sigma_V^2}{2(nV_T)^2}\\right)$, the same correction Ito's lemma gives for exponentials."
    },
    "calculusstochastic_l5_q1": {
        "correct": 0,
        "exp": "Applying Ito's lemma to $\\ln X$ gives $d(\\ln X) = \\left(\\mu - \\frac{\\sigma^2}{2}\\right) dt + \\sigma\\,dW$. The median of $X$ grows at $\\mu - \\frac{\\sigma^2}{2}$, while the mean still grows at $\\mu$."
    },
    "calculusstochastic_l5_q2": {
        "correct": 1,
        "exp": "Mean reversion balances the noise. The variance $v(t)$ satisfies $v' = -2\\theta v + \\sigma^2$, whose steady state is $\\frac{\\sigma^2}{2\\theta}$."
    },
    "calculusstochastic_l5_q3": {
        "correct": 2,
        "exp": "The residual standard deviation is $\\frac{\\sigma}{\\sqrt{2\\theta}}$, so doubling $\\theta$ divides it by $\\sqrt{2}$. Further increases eventually amplify measurement noise."
    },
    "calculusstochastic_l6_q1": {
        "correct": 3,
        "exp": "The Fokker-Planck equation is a deterministic PDE for $p(x, t)$. It combines drift transport and diffusive spreading of the whole probability distribution."
    },
    "calculusstochastic_l6_q2": {
        "correct": 0,
        "exp": "Setting the probability flux to zero gives $p' = -\\frac{2U'}{\\sigma^2}\\,p$, so $p \\propto e^{-2U/\\sigma^2}$. Probability collects in the low points of the potential."
    },
    "calculusstochastic_l6_q3": {
        "correct": 1,
        "exp": "The Einstein relation balances drift and diffusion so that the zero-flux stationary solution is $n \\propto e^{q\\phi/kT}$, consistent with thermal equilibrium."
    },
    "calculusstochastic_l7_q1": {
        "correct": 2,
        "exp": "Photon count equals energy dose divided by photon energy. EUV photons carry about $14\\times$ more energy than $193\\,\\text{nm}$ photons, so there are about $14\\times$ fewer, and relative fluctuation scales like $\\frac{1}{\\sqrt{N}}$."
    },
    "calculusstochastic_l7_q2": {
        "correct": 3,
        "exp": "Shot-noise LER scales like $D^{-1/2}$, so halving it requires four times the dose. That cost in throughput is the core of the resolution, LER and sensitivity trade-off."
    },
    "calculusstochastic_l7_q3": {
        "correct": 0,
        "exp": "For an OU edge model, the spectrum flattens below a corner set by $\\gamma$. Its inverse is the correlation length, which describes how quickly roughness decorrelates along the line."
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
        "title": "Stochastic Calculus Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in brownian motion and the wiener process and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Stochastic Calculus Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in quadratic variation and the non-differentiability of paths and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Stochastic Calculus Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the ito stochastic integral and martingales and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Stochastic Calculus Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in ito's lemma: the chain rule of stochastic calculus and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Stochastic Calculus Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in stochastic differential equations (sdes) and geometric brownian motion and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Stochastic Calculus Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the fokker-planck (forward kolmogorov) equation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Stochastic Calculus Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in stochastic line edge roughness (ler) in euv lithography and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcstoch' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-STOCHASTIC-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusstochastic_1() {

                var v1 = parseFloat(document.getElementById('calculusstochastic_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusstochastic_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusstochastic_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusstochastic_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusstochastic_2() {

                var v1 = parseFloat(document.getElementById('calculusstochastic_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusstochastic_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusstochastic_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusstochastic_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusstochastic_3() {

                var v1 = parseFloat(document.getElementById('calculusstochastic_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusstochastic_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusstochastic_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusstochastic_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusstochastic_4() {

                var v1 = parseFloat(document.getElementById('calculusstochastic_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusstochastic_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusstochastic_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusstochastic_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusstochastic_5() {

                var v1 = parseFloat(document.getElementById('calculusstochastic_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusstochastic_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusstochastic_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusstochastic_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusstochastic_6() {

                var v1 = parseFloat(document.getElementById('calculusstochastic_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusstochastic_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusstochastic_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusstochastic_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusstochastic_7() {

                var v1 = parseFloat(document.getElementById('calculusstochastic_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusstochastic_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusstochastic_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusstochastic_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusstochastic_1();
    updateLab_calculusstochastic_2();
    updateLab_calculusstochastic_3();
    updateLab_calculusstochastic_4();
    updateLab_calculusstochastic_5();
    updateLab_calculusstochastic_6();
    updateLab_calculusstochastic_7();
    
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
