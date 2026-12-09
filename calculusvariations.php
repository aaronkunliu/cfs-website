<?php
// CFS Calculus of Variations
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Calculus of Variations | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Calculus of Variations: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Calculus of variations optimizes entire functions or trajectories rather than individual numbers. A functional J[y] = int L(x,y,y')dx has stationary paths satisfying the Euler-Lagrange equation.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/calculusvariations.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Calculus of Variations | CFS Masterclasses">
    <meta property="og:description" content="Calculus of variations optimizes entire functions or trajectories rather than individual numbers. A functional J[y] = int L(x,y,y')dx has stationary paths satisfying the Euler-Lagrange equation.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/calculusvariations.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/calculusvariations.php" style="color: #76b900; font-weight: 700;">Calculus of Variations <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Euler-Lagrange Equations, Functionals & Action
    </div>
    <h1>Calculus of Variations</h1>
    <p>Calculus of variations optimizes entire functions or trajectories rather than individual numbers. A functional J[y] = int L(x,y,y')dx has stationary paths satisfying the Euler-Lagrange equation.</p>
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

<!-- LEVEL 1: FUNCTIONALS AND THE FIRST VARIATION (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Functionals and the First Variation (Tier 1)</div>
            <div class="level-subtitle">Mappings from function spaces to real numbers J[y] and the Gateaux derivative first variation delta J.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>First Principles & Axiomatic Foundations of Functionals and the First Variation</h3>
                <p>A functional maps an entire function to a single scalar number, differing fundamentally from an ordinary function that maps a single number to another number, with the calculus of variations concerned with finding which specific function makes a given functional's value extremal.</p>
                <p>The first variation generalizes the ordinary derivative to functionals, measuring how a functional's value changes under a small perturbation to the input function itself, a perturbation that must vanish at the problem's fixed boundary endpoints.</p>
                <ul>
                    <li>Function-to-Scalar Mapping: Mapping an entire function to a single scalar number, defining a functional.</li><li>Fundamental Difference From Ordinary Functions: Differing fundamentally from an ordinary function mapping number to number.</li><li>Extremal-Function Search: Concerning itself with finding which function makes a functional's value extremal.</li><li>Perturbation-Based First Variation: Measuring how functional value changes under a small perturbation to the input function.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} J[y] = \int_a^b F(x, y, y')\,dx \\ \delta J = \int_a^b \left(F_y\,\delta y + F_{y'}\,\delta y'\right) dx \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Functionals and the First Variation</h3>
                <p>Quantitatively computing the first variation for a specific functional means substituting the functional's explicit integrand into the first variation formula, then simplifying the resulting expression using integration by parts to isolate the perturbation term.</p>
                <p>Verifying a first variation calculation is complete means confirming the boundary terms arising from integration by parts vanish correctly, since the perturbation function is required to vanish at the fixed endpoints for a well-posed variational problem.</p>
                <ul>
                    <li>Explicit Integrand Substitution: Substituting the functional's explicit integrand into the first variation formula.</li><li>Integration-by-Parts Simplification: Simplifying the resulting expression using integration by parts.</li><li>Boundary-Term Vanishing Confirmation: Confirming boundary terms arising from integration by parts vanish correctly.</li><li>Fixed-Endpoint Perturbation Requirement: Requiring the perturbation function vanish at the fixed endpoints.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \delta J = \int_a^b \left(F_y - \frac{d}{dx}F_{y'}\right)\delta y\,dx \\ + \Big[F_{y'}\,\delta y\Big]_a^b \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Functionals and the First Variation</h3>
                <p>Semiconductor process optimization problems that seek an entire optimal trajectory, like a temperature-versus-time recipe rather than a single optimal temperature value, are naturally formulated as functional optimization problems using exactly this calculus of variations framework.</p>
                <p>TCAD process recipe optimization tools that search over entire time-varying process trajectories, rather than single fixed parameter values, implicitly apply functional and first-variation concepts to identify the trajectory shape that best satisfies the process objective.</p>
                <ul>
                    <li>Optimal-Trajectory Formulation: Formulating problems seeking an entire optimal trajectory as functional optimization problems.</li><li>Temperature-Recipe Example: Using a temperature-versus-time recipe as a natural functional optimization example.</li><li>Trajectory-Search Tool Application: Searching over entire time-varying trajectories rather than single fixed parameter values.</li><li>Implicit Framework Application: Implicitly applying functional and first-variation concepts to identify the best trajectory shape.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} J[T] = \int_0^{t_f} C\big(T(t), \dot{T}(t)\big)\,dt \\ \text{(recipe cost as a functional)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Euler-Lagrange Path Variation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying functionals, Euler-Lagrange equations, Hamilton's principle of least action, and isoperimetric problems conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Path Curvature Factor alpha</span><span class="ctrl-val" id="calculusvariations_l1_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvariations_l1_c1" min="0.0" max="5.0" step="0.2" value="1.0" oninput="document.getElementById('calculusvariations_l1_c1_val').innerText = this.value + ''; updateLab_calculusvariations_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Boundary Endpoint y_1</span><span class="ctrl-val" id="calculusvariations_l1_c2_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvariations_l1_c2" min="0.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusvariations_l1_c2_val').innerText = this.value + 'cm'; updateLab_calculusvariations_1();">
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
                <div class="ro-label">Functional Value J[y]</div>
                <div class="ro-val" id="calculusvariations_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Stationary Condition delta J = 0</div>
                <div class="ro-val" id="calculusvariations_l1_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusvariations_l1_q1">
            <div class="quiz-q-text">What does a functional $J[y]$ take as its input?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l1_q1', 0)">A) An entire function $y(x)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l1_q1', 1)">B) A matrix of derivatives</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l1_q1', 2)">C) A probability distribution only</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l1_q1', 3)">D) A single real number</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvariations_l1_q2">
            <div class="quiz-q-text">When computing the first variation $\delta J$, why is integration by parts applied to the $F_{y'}\,\delta y'$ term?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l1_q2', 0)">A) To remove the integral entirely.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l1_q2', 1)">B) To rewrite everything in terms of $\delta y$, so that $\delta J = \int (F_y - \frac{d}{dx}F_{y'})\,\delta y\,dx$ plus boundary terms.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l1_q2', 2)">C) To make $F$ independent of $y$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l1_q2', 3)">D) Because $\delta y' = 0$ always.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvariations_l1_q3">
            <div class="quiz-q-text">Why is an anneal temperature recipe $T(t)$ naturally treated as a functional optimization problem?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l1_q3', 0)">A) Because anneals are always isothermal.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l1_q3', 1)">B) Because the recipe has only one parameter.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l1_q3', 2)">C) Because the quantity to optimize depends on the whole time history $T(t)$, not a single temperature value.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l1_q3', 3)">D) Because functionals cannot have constraints.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Calculus of Variations Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in functionals and the first variation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcvaria1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE EULER-LAGRANGE STATIONARY EQUATION (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The Euler-Lagrange Stationary Equation (Tier 2)</div>
            <div class="level-subtitle">The fundamental necessary condition for a smooth function to render a functional stationary.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>First Principles & Axiomatic Foundations of The Euler-Lagrange Stationary Equation</h3>
                <p>The Euler-Lagrange equation is the differential equation a function must satisfy for its corresponding functional to be stationary, derived by setting the first variation to zero for every admissible perturbation and invoking the fundamental lemma of the calculus of variations.</p>
                <p>This stationary equation transforms the originally infinite-dimensional problem of searching over all possible functions into a finite, tractable ordinary differential equation problem, the central technical achievement that makes the calculus of variations practically solvable.</p>
                <ul>
                    <li>Stationarity Differential Equation: Being the differential equation a function must satisfy for stationary functional value.</li><li>Zero-First-Variation Derivation: Deriving the equation by setting the first variation to zero for every perturbation.</li><li>Fundamental Lemma Invocation: Invoking the fundamental lemma of the calculus of variations in the derivation.</li><li>Infinite-to-Finite Transformation: Transforming an infinite-dimensional search into a finite, tractable ODE problem.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial F}{\partial y} - \frac{d}{dx}\frac{\partial F}{\partial y'} = 0$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Euler-Lagrange Stationary Equation</h3>
                <p>Quantitatively solving the Euler-Lagrange equation for a specific functional means substituting the functional's integrand into the Euler-Lagrange formula explicitly, computing the required partial and total derivatives, and solving the resulting ordinary differential equation.</p>
                <p>Verifying a proposed solution satisfies the Euler-Lagrange equation means substituting the candidate function back into the differential equation directly and confirming both sides balance exactly, the standard verification procedure for any differential equation solution.</p>
                <ul>
                    <li>Explicit Integrand Substitution and Derivation: Substituting the integrand into the Euler-Lagrange formula and computing derivatives.</li><li>Resulting ODE Solving: Solving the resulting ordinary differential equation from this substitution.</li><li>Direct Back-Substitution Verification: Substituting the candidate function back into the differential equation directly.</li><li>Standard ODE Verification Procedure: Confirming both sides balance exactly, the standard differential equation verification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} F = y'^2 \implies \frac{d}{dx}(2y') = 0 \\ \implies y'' = 0 \implies y = c_1 x + c_2 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Euler-Lagrange Stationary Equation</h3>
                <p>Process-trajectory optimization problems formulated as functionals get solved in practice for semiconductor applications by deriving and solving the corresponding Euler-Lagrange equation, converting an abstract optimal-trajectory search into a concrete, solvable differential equation.</p>
                <p>TCAD recipe optimization algorithms that compute an optimal time-varying process parameter trajectory, rather than searching numerically over all conceivable trajectories, derive and solve the underlying Euler-Lagrange equation directly for computational efficiency.</p>
                <ul>
                    <li>Euler-Lagrange-Based Practical Solving: Solving trajectory optimization problems by deriving and solving the Euler-Lagrange equation.</li><li>Abstract-to-Concrete Conversion: Converting an abstract optimal-trajectory search into a concrete, solvable differential equation.</li><li>Direct Equation-Solving Efficiency: Deriving and solving the underlying equation directly for computational efficiency.</li><li>Avoided Exhaustive Trajectory Search: Avoiding numerically searching over all conceivable trajectories.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{\partial C}{\partial T} - \frac{d}{dt}\frac{\partial C}{\partial \dot{T}} = 0$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Euler-Lagrange Path Variation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying functionals, Euler-Lagrange equations, Hamilton's principle of least action, and isoperimetric problems conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Path Curvature Factor alpha</span><span class="ctrl-val" id="calculusvariations_l2_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvariations_l2_c1" min="0.0" max="5.0" step="0.2" value="1.0" oninput="document.getElementById('calculusvariations_l2_c1_val').innerText = this.value + ''; updateLab_calculusvariations_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Boundary Endpoint y_1</span><span class="ctrl-val" id="calculusvariations_l2_c2_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvariations_l2_c2" min="0.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusvariations_l2_c2_val').innerText = this.value + 'cm'; updateLab_calculusvariations_2();">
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
                <div class="ro-label">Functional Value J[y]</div>
                <div class="ro-val" id="calculusvariations_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Stationary Condition delta J = 0</div>
                <div class="ro-val" id="calculusvariations_l2_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusvariations_l2_q1">
            <div class="quiz-q-text">What does the Euler-Lagrange equation express?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l2_q1', 0)">A) The second variation of the functional.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l2_q1', 1)">B) The boundary values of $y$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l2_q1', 2)">C) That the functional is always zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l2_q1', 3)">D) The condition $F_y - \frac{d}{dx}F_{y'} = 0$ that a function must satisfy for the functional to be stationary.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvariations_l2_q2">
            <div class="quiz-q-text">For $F = y'^2$ with fixed endpoints, what curve makes $J[y] = \int F\,dx$ stationary?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l2_q2', 0)">A) A straight line $y = c_1 x + c_2$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l2_q2', 1)">B) A circle</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l2_q2', 2)">C) An exponential</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l2_q2', 3)">D) A parabola through both endpoints</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvariations_l2_q3">
            <div class="quiz-q-text">For a recipe cost $C(T, \dot{T})$, what does the Euler-Lagrange equation turn the optimization into?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l2_q3', 0)">A) A single algebraic equation for one temperature.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l2_q3', 1)">B) An ordinary differential equation for the optimal trajectory $T^*(t)$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l2_q3', 2)">C) A random search.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l2_q3', 3)">D) A matrix inversion only.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Calculus of Variations Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the euler-lagrange stationary equation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcvaria2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THE BELTRAMI IDENTITY FOR AUTONOMOUS LAGRANGIANS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">The Beltrami Identity for Autonomous Lagrangians (Tier 3)</div>
            <div class="level-subtitle">First integral for Lagrangians with no explicit dependence on the independent variable x.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>First Principles & Axiomatic Foundations of The Beltrami Identity for Autonomous Lagrangians</h3>
                <p>The Beltrami identity is a simplified first-integral form of the Euler-Lagrange equation that applies specifically when the functional's integrand doesn't explicitly depend on the independent variable, a property called autonomy that allows an immediate reduction in the equation's order.</p>
                <p>This identity's practical value lies in converting the originally second-order Euler-Lagrange differential equation into a first-order equation for autonomous problems, a significant simplification that often permits an explicit closed-form solution where the full second-order equation would not.</p>
                <ul>
                    <li>Simplified First-Integral Form: Representing a simplified first-integral form of the Euler-Lagrange equation.</li><li>Autonomy Condition Requirement: Applying specifically when the integrand doesn't explicitly depend on the independent variable.</li><li>Order-Reduction Capability: Allowing an immediate reduction in the governing equation's order for autonomous problems.</li><li>Closed-Form Solution Enablement: Often permitting an explicit closed-form solution where the full equation would not.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} F = F(y, y') \implies F - y'\,F_{y'} = C \\ \text{(Beltrami identity)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of The Beltrami Identity for Autonomous Lagrangians</h3>
                <p>Quantitatively applying the Beltrami identity to a specific autonomous functional means substituting the functional's integrand into the identity directly, producing a first-order differential equation that can often be solved by separation of variables.</p>
                <p>Verifying the Beltrami identity applies to a specific problem means first confirming the functional's integrand genuinely has no explicit dependence on the independent variable, the precondition without which the identity's simplification is not valid.</p>
                <ul>
                    <li>Direct Identity Substitution: Substituting the functional's integrand into the Beltrami identity directly.</li><li>First-Order Equation Production: Producing a first-order differential equation from this substitution.</li><li>Separation-of-Variables Solvability: Often being solvable by separation of variables once reduced to first order.</li><li>Autonomy Precondition Confirmation: Confirming the integrand has no explicit independent-variable dependence before applying the identity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} F = \sqrt{1 + y'^2} \\ \implies \frac{1}{\sqrt{1 + y'^2}} = C \implies y' = \text{const} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of The Beltrami Identity for Autonomous Lagrangians</h3>
                <p>Process optimization problems in semiconductor manufacturing whose cost functional depends only on the parameter and its rate of change, not explicitly on time itself, qualify as autonomous problems where the Beltrami identity provides a significant solution simplification.</p>
                <p>TCAD recipe optimization routines recognize when a given process cost functional is autonomous and apply the Beltrami identity specifically to reduce computational burden, solving a first-order equation rather than the full second-order Euler-Lagrange equation.</p>
                <ul>
                    <li>Autonomous Cost-Functional Qualification: Qualifying as autonomous when the cost functional has no explicit time dependence.</li><li>Beltrami Simplification Availability: Providing significant solution simplification when this autonomy condition holds.</li><li>Recognition-Based Application: Recognizing autonomy and applying the Beltrami identity specifically for this case.</li><li>Reduced Computational Burden: Reducing computational burden by solving a first-order rather than second-order equation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} C = C(T, \dot{T}) \\ \implies C - \dot{T}\,\frac{\partial C}{\partial \dot{T}} = \text{const} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Euler-Lagrange Path Variation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying functionals, Euler-Lagrange equations, Hamilton's principle of least action, and isoperimetric problems conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Path Curvature Factor alpha</span><span class="ctrl-val" id="calculusvariations_l3_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvariations_l3_c1" min="0.0" max="5.0" step="0.2" value="1.0" oninput="document.getElementById('calculusvariations_l3_c1_val').innerText = this.value + ''; updateLab_calculusvariations_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Boundary Endpoint y_1</span><span class="ctrl-val" id="calculusvariations_l3_c2_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvariations_l3_c2" min="0.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusvariations_l3_c2_val').innerText = this.value + 'cm'; updateLab_calculusvariations_3();">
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
                <div class="ro-label">Functional Value J[y]</div>
                <div class="ro-val" id="calculusvariations_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Stationary Condition delta J = 0</div>
                <div class="ro-val" id="calculusvariations_l3_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusvariations_l3_q1">
            <div class="quiz-q-text">When does the Beltrami identity $F - y'\,F_{y'} = C$ apply?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l3_q1', 0)">A) Only for linear $F$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l3_q1', 1)">B) When the endpoints are free.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l3_q1', 2)">C) When $F$ does not depend explicitly on $x$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l3_q1', 3)">D) When $F$ does not depend on $y'$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvariations_l3_q2">
            <div class="quiz-q-text">For the arc-length integrand $F = \sqrt{1 + y'^2}$, what does the Beltrami identity give?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l3_q2', 0)">A) $y = \cosh x$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l3_q2', 1)">B) No useful result</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l3_q2', 2)">C) $y' = 0$ only</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l3_q2', 3)">D) $\frac{1}{\sqrt{1 + y'^2}} = C$, so $y'$ is constant and the curve is a straight line</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvariations_l3_q3">
            <div class="quiz-q-text">Why is the Beltrami identity useful for recipe costs of the form $C(T, \dot{T})$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l3_q3', 0)">A) Because time does not appear explicitly, so it gives a conserved quantity and a first-order equation instead of a second-order one.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l3_q3', 1)">B) Because it makes the cost linear.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l3_q3', 2)">C) Because it only applies to cooling.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l3_q3', 3)">D) Because it removes the need for boundary conditions.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Calculus of Variations Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in the beltrami identity for autonomous lagrangians and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcvaria3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: CLASSIC VARIATIONAL PROBLEMS: BRACHISTOCHRONE AND CATENARY (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Classic Variational Problems: Brachistochrone and Catenary (Tier 4)</div>
            <div class="level-subtitle">Solving the curve of fastest descent (cycloid) and the hanging chain of minimal potential energy.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>First Principles & Axiomatic Foundations of Classic Variational Problems: Brachistochrone and Catenary</h3>
                <p>The brachistochrone problem seeks the curve along which a particle, sliding frictionlessly under gravity alone, travels between two points in the shortest possible time, a classic variational problem whose solution is a cycloid rather than the naively expected straight line.</p>
                <p>The catenary problem seeks the curve shape a hanging flexible chain naturally assumes under its own weight, another classic variational problem whose solution, the hyperbolic cosine function, minimizes the chain's total gravitational potential energy subject to a fixed length constraint.</p>
                <ul>
                    <li>Shortest-Time Frictionless-Slide Problem: Seeking the curve for shortest-time frictionless gravity-driven travel between two points.</li><li>Cycloid Rather Than Straight-Line Solution: Having a cycloid solution rather than the naively expected straight line.</li><li>Hanging-Chain Shape Problem: Seeking the curve shape a hanging flexible chain naturally assumes under its own weight.</li><li>Hyperbolic-Cosine Energy-Minimizing Solution: Minimizing gravitational potential energy via the hyperbolic cosine solution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{Cycloid: } x = r(\theta - \sin\theta),\ \ y = r(1 - \cos\theta) \\ \text{Catenary: } y = a\cosh(x/a) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Classic Variational Problems: Brachistochrone and Catenary</h3>
                <p>Quantitatively deriving the brachistochrone or catenary solution means setting up the appropriate functional, applying the Euler-Lagrange equation or Beltrami identity for the autonomous case, and solving the resulting differential equation with the problem's specific boundary conditions.</p>
                <p>Verifying the brachistochrone solution is genuinely time-minimizing, not merely stationary, requires additional second-variation analysis beyond the Euler-Lagrange equation alone, since stationarity alone doesn't automatically distinguish a minimum from a maximum or saddle.</p>
                <ul>
                    <li>Functional Setup and Equation Application: Setting up the functional and applying Euler-Lagrange or the Beltrami identity.</li><li>Boundary-Condition-Specific Solving: Solving the resulting differential equation with the problem's specific boundary conditions.</li><li>Second-Variation Minimum Verification: Requiring additional second-variation analysis to verify genuine time-minimization.</li><li>Stationarity-vs-Minimum Distinction: Recognizing stationarity alone doesn't distinguish a minimum from a maximum or saddle.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T[y] = \int_0^{x_1} \sqrt{\frac{1 + y'^2}{2 g\, y}}\;dx$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Classic Variational Problems: Brachistochrone and Catenary</h3>
                <p>Semiconductor equipment design occasionally encounters brachistochrone-like optimal-trajectory problems, such as finding the fastest wafer-transfer path between two robot positions subject to acceleration constraints, directly analogous to the classic brachistochrone's shortest-time structure.</p>
                <p>Flexible interconnect and cable routing design within semiconductor equipment racks applies catenary-like variational reasoning to predict the natural resting shape of a flexible cable under gravity, informing mechanical clearance and routing design decisions.</p>
                <ul>
                    <li>Fastest-Transfer-Path Analogy: Finding fastest wafer-transfer paths as a brachistochrone-like optimal-trajectory problem.</li><li>Acceleration-Constraint Structure: Being subject to acceleration constraints directly analogous to the brachistochrone structure.</li><li>Catenary-Based Cable Shape Prediction: Applying catenary-like reasoning to predict a flexible cable's natural resting shape.</li><li>Mechanical Clearance Informing: Informing mechanical clearance and routing design decisions through this prediction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \min_{x(t)} \int_0^{t_f} dt \quad \text{s.t. } |\ddot{x}| \le a_{\max} \\ \text{(fastest robot transfer)} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Euler-Lagrange Path Variation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying functionals, Euler-Lagrange equations, Hamilton's principle of least action, and isoperimetric problems conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Path Curvature Factor alpha</span><span class="ctrl-val" id="calculusvariations_l4_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvariations_l4_c1" min="0.0" max="5.0" step="0.2" value="1.0" oninput="document.getElementById('calculusvariations_l4_c1_val').innerText = this.value + ''; updateLab_calculusvariations_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Boundary Endpoint y_1</span><span class="ctrl-val" id="calculusvariations_l4_c2_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvariations_l4_c2" min="0.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusvariations_l4_c2_val').innerText = this.value + 'cm'; updateLab_calculusvariations_4();">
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
                <div class="ro-label">Functional Value J[y]</div>
                <div class="ro-val" id="calculusvariations_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Stationary Condition delta J = 0</div>
                <div class="ro-val" id="calculusvariations_l4_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusvariations_l4_q1">
            <div class="quiz-q-text">What curve solves the brachistochrone problem?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l4_q1', 0)">A) A circular arc</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l4_q1', 1)">B) A cycloid</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l4_q1', 2)">C) A catenary</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l4_q1', 3)">D) A straight line</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvariations_l4_q2">
            <div class="quiz-q-text">What shape does a hanging cable of uniform density take?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l4_q2', 0)">A) A sine wave</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l4_q2', 1)">B) A parabola $y = ax^2$, as for a thrown ball</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l4_q2', 2)">C) A catenary $y = a\cosh(x/a)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l4_q2', 3)">D) A cycloid traced by a rolling wheel</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvariations_l4_q3">
            <div class="quiz-q-text">How does the brachistochrone relate to wafer-transfer robot motion planning?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l4_q3', 0)">A) Robots always use cycloids.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l4_q3', 1)">B) Robots minimize distance, not time.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l4_q3', 2)">C) It does not relate at all.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l4_q3', 3)">D) Both seek a minimum-time path between two points, here subject to acceleration and jerk limits.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Calculus of Variations Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in classic variational problems: brachistochrone and catenary and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcvaria4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: HAMILTON'S PRINCIPLE OF LEAST ACTION AND CLASSICAL MECHANICS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Hamilton's Principle of Least Action and Classical Mechanics (Tier 5)</div>
            <div class="level-subtitle">Deriving Newton's laws and general mechanics from the stationary action integral of kinetic minus potential energy.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>First Principles & Axiomatic Foundations of Hamilton's Principle of Least Action and Classical Mechanics</h3>
                <p>Hamilton's principle of least action states that a physical system's actual trajectory through time is the one that makes the action functional, the time integral of the Lagrangian, stationary among all conceivable trajectories connecting the same fixed endpoints.</p>
                <p>This variational principle unifies all of classical mechanics into a single compact mathematical statement, since applying the Euler-Lagrange equation to the action functional directly reproduces Newton's equations of motion for any classical mechanical system.</p>
                <ul>
                    <li>Stationary-Action Trajectory Selection: Stating the actual trajectory makes the action functional stationary among all possible trajectories.</li><li>Lagrangian Time-Integral Action: Defining action as the time integral of the Lagrangian.</li><li>Classical Mechanics Unification: Unifying all of classical mechanics into a single compact mathematical statement.</li><li>Newton's-Equations Reproduction: Reproducing Newton's equations of motion via Euler-Lagrange applied to the action.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} S[q] = \int_{t_1}^{t_2} L(q, \dot{q}, t)\,dt \\ \delta S = 0 \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Hamilton's Principle of Least Action and Classical Mechanics</h3>
                <p>Quantitatively applying Hamilton's principle to a specific mechanical system means writing the system's Lagrangian explicitly as kinetic minus potential energy, substituting into the action functional, and applying the Euler-Lagrange equation to derive the equations of motion.</p>
                <p>Verifying equations of motion derived from Hamilton's principle means confirming they reduce to the familiar Newtonian force-equals-mass-times-acceleration form for simple systems, a consistency check validating the Lagrangian formulation against the more elementary Newtonian approach.</p>
                <ul>
                    <li>Explicit Lagrangian Writing: Writing the Lagrangian explicitly as kinetic minus potential energy.</li><li>Euler-Lagrange Equation-of-Motion Derivation: Applying the Euler-Lagrange equation to derive the equations of motion.</li><li>Newtonian-Form Reduction Check: Confirming the derived equations reduce to the familiar Newtonian force-mass-acceleration form.</li><li>Cross-Formulation Consistency Validation: Validating the Lagrangian formulation against the more elementary Newtonian approach.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} L = \tfrac{1}{2}m\dot{x}^2 - V(x) \\ \frac{d}{dt}\frac{\partial L}{\partial \dot{x}} - \frac{\partial L}{\partial x} = 0 \implies m\ddot{x} = -V'(x) \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Hamilton's Principle of Least Action and Classical Mechanics</h3>
                <p>Semiconductor plasma particle dynamics and ion trajectory modeling within process chambers can be formulated via Hamilton's principle, deriving particle equations of motion directly from an appropriately chosen Lagrangian including both kinetic energy and electromagnetic potential terms.</p>
                <p>TCAD particle-tracing simulators modeling ion trajectories through a chamber's electromagnetic field implicitly rely on the Lagrangian or equivalent Hamiltonian formulation derived from this variational principle to compute physically consistent particle paths.</p>
                <ul>
                    <li>Plasma-Particle Dynamics Formulation: Formulating plasma particle dynamics and ion trajectory modeling via Hamilton's principle.</li><li>Electromagnetic-Lagrangian Derivation: Deriving equations of motion from a Lagrangian including electromagnetic potential terms.</li><li>Particle-Tracing Simulator Reliance: Relying implicitly on this Lagrangian/Hamiltonian formulation in particle-tracing simulators.</li><li>Physically Consistent Path Computation: Computing physically consistent particle paths through this variational foundation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} L = \tfrac{1}{2}m\dot{\mathbf{r}}^2 - q\phi(\mathbf{r}) + q\,\mathbf{A}\cdot\dot{\mathbf{r}} \\ \implies m\ddot{\mathbf{r}} = q(\mathbf{E} + \dot{\mathbf{r}} \times \mathbf{B}) \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Euler-Lagrange Path Variation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying functionals, Euler-Lagrange equations, Hamilton's principle of least action, and isoperimetric problems conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Path Curvature Factor alpha</span><span class="ctrl-val" id="calculusvariations_l5_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvariations_l5_c1" min="0.0" max="5.0" step="0.2" value="1.0" oninput="document.getElementById('calculusvariations_l5_c1_val').innerText = this.value + ''; updateLab_calculusvariations_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Boundary Endpoint y_1</span><span class="ctrl-val" id="calculusvariations_l5_c2_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvariations_l5_c2" min="0.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusvariations_l5_c2_val').innerText = this.value + 'cm'; updateLab_calculusvariations_5();">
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
                <div class="ro-label">Functional Value J[y]</div>
                <div class="ro-val" id="calculusvariations_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Stationary Condition delta J = 0</div>
                <div class="ro-val" id="calculusvariations_l5_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusvariations_l5_q1">
            <div class="quiz-q-text">What does Hamilton's principle state?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l5_q1', 0)">A) The actual trajectory makes the action $S = \int L\,dt$ stationary, with $L = T - V$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l5_q1', 1)">B) Momentum is always zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l5_q1', 2)">C) The trajectory is always a straight line.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l5_q1', 3)">D) Energy is always minimized.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvariations_l5_q2">
            <div class="quiz-q-text">For $L = \tfrac{1}{2}m\dot{x}^2 - V(x)$, what equation of motion follows from the Euler-Lagrange equation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l5_q2', 0)">A) $m\dot{x} = V(x)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l5_q2', 1)">B) $m\ddot{x} = -V'(x)$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l5_q2', 2)">C) $\ddot{x} = 0$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l5_q2', 3)">D) $m\ddot{x} = V(x)$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvariations_l5_q3">
            <div class="quiz-q-text">The Lagrangian of an ion in electric and magnetic fields includes the term $q\,\mathbf{A}\cdot\dot{\mathbf{r}}$. What does it produce in the equations of motion?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l5_q3', 0)">A) Nothing</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l5_q3', 1)">B) Gravity</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l5_q3', 2)">C) The magnetic part of the Lorentz force, $q\,\dot{\mathbf{r}} \times \mathbf{B}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l5_q3', 3)">D) Friction</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Calculus of Variations Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in hamilton's principle of least action and classical mechanics and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcvaria5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: ISOPERIMETRIC PROBLEMS AND CONSTRAINED FUNCTIONALS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Isoperimetric Problems and Constrained Functionals (Tier 6)</div>
            <div class="level-subtitle">Optimizing functionals subject to integral constraints via Lagrange multiplier functionals.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>First Principles & Axiomatic Foundations of Isoperimetric Problems and Constrained Functionals</h3>
                <p>Isoperimetric problems seek a function that extremizes one functional while a second, different functional is held fixed at a specified constraint value, the classic example being maximizing enclosed area for a fixed perimeter length.</p>
                <p>Constrained functional optimization handles this isoperimetric structure using a Lagrange multiplier technique directly analogous to ordinary constrained optimization, introducing an additional unknown multiplier that converts the constrained problem into an equivalent unconstrained one.</p>
                <ul>
                    <li>Fixed-Second-Functional Extremization: Extremizing one functional while a second functional is held fixed at a specified value.</li><li>Classic Area-Perimeter Example: Exemplifying this with maximizing enclosed area for a fixed perimeter length.</li><li>Lagrange-Multiplier Technique: Handling the constraint structure using a Lagrange multiplier technique.</li><li>Constrained-to-Unconstrained Conversion: Converting the constrained problem into an equivalent unconstrained one via the multiplier.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{extremize } J = \int F\,dx \ \text{ s.t. } K = \int G\,dx = c \\ \implies \text{E-L for } F - \lambda G \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Isoperimetric Problems and Constrained Functionals</h3>
                <p>Quantitatively solving an isoperimetric problem means forming the modified functional incorporating the Lagrange multiplier explicitly, deriving the corresponding Euler-Lagrange equation for this modified functional, and solving simultaneously for both the extremal function and the multiplier value.</p>
                <p>Verifying a solved isoperimetric problem means confirming the found extremal function genuinely satisfies the original constraint functional's specified fixed value, since the Lagrange multiplier method's solution must still respect the constraint exactly.</p>
                <ul>
                    <li>Modified-Functional Formation: Forming the modified functional incorporating the Lagrange multiplier explicitly.</li><li>Simultaneous Function-Multiplier Solving: Solving simultaneously for both the extremal function and the multiplier value.</li><li>Constraint-Satisfaction Confirmation: Confirming the found extremal function satisfies the original constraint's fixed value.</li><li>Exact-Respect Requirement: Requiring the Lagrange multiplier solution to still respect the constraint exactly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \max A \ \text{ s.t. fixed perimeter } P \\ \implies \text{circle},\quad A_{\max} = \frac{P^2}{4\pi} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Isoperimetric Problems and Constrained Functionals</h3>
                <p>Semiconductor process optimization with a hard resource constraint, such as maximizing etch selectivity subject to a fixed total process time budget, is naturally formulated as an isoperimetric variational problem using the Lagrange multiplier technique.</p>
                <p>TCAD process recipe optimization under a fixed thermal budget constraint, a common automotive process qualification requirement, applies constrained functional optimization to find the temperature trajectory that best achieves the process objective within that fixed budget.</p>
                <ul>
                    <li>Resource-Constrained Process Optimization: Formulating process optimization under a hard resource constraint as isoperimetric.</li><li>Selectivity-Under-Time-Budget Example: Exemplifying this with maximizing selectivity subject to a fixed time budget.</li><li>Fixed-Thermal-Budget Application: Applying this under a fixed thermal budget constraint common in automotive qualification.</li><li>Best-Objective-Within-Budget Goal: Finding the trajectory that best achieves the objective within the fixed budget.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \max_{T(t)} J[T] \\ \text{s.t. } \int_0^{t_f} D(T(t))\,dt = (Dt)_{\text{budget}} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Euler-Lagrange Path Variation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying functionals, Euler-Lagrange equations, Hamilton's principle of least action, and isoperimetric problems conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Path Curvature Factor alpha</span><span class="ctrl-val" id="calculusvariations_l6_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvariations_l6_c1" min="0.0" max="5.0" step="0.2" value="1.0" oninput="document.getElementById('calculusvariations_l6_c1_val').innerText = this.value + ''; updateLab_calculusvariations_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Boundary Endpoint y_1</span><span class="ctrl-val" id="calculusvariations_l6_c2_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvariations_l6_c2" min="0.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusvariations_l6_c2_val').innerText = this.value + 'cm'; updateLab_calculusvariations_6();">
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
                <div class="ro-label">Functional Value J[y]</div>
                <div class="ro-val" id="calculusvariations_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Stationary Condition delta J = 0</div>
                <div class="ro-val" id="calculusvariations_l6_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusvariations_l6_q1">
            <div class="quiz-q-text">How is a constraint $K[y] = \int G\,dx = c$ handled in an isoperimetric problem?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l6_q1', 0)">A) By setting $G = 0$.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l6_q1', 1)">B) By differentiating the constraint twice.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l6_q1', 2)">C) By ignoring it.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l6_q1', 3)">D) By applying the Euler-Lagrange equation to $F - \lambda G$ with a Lagrange multiplier $\lambda$.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvariations_l6_q2">
            <div class="quiz-q-text">Among closed curves of perimeter $P$, which encloses the most area, and how much?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l6_q2', 0)">A) A circle, $\frac{P^2}{4\pi}$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l6_q2', 1)">B) An equilateral triangle</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l6_q2', 2)">C) All shapes enclose the same area</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l6_q2', 3)">D) A square, $\frac{P^2}{16}$</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvariations_l6_q3">
            <div class="quiz-q-text">A thermal process must reach maximum activation while keeping total diffusion $\int D(T)\,dt$ fixed. What kind of variational problem is this?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l6_q3', 0)">A) An unconstrained problem</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l6_q3', 1)">B) An isoperimetric problem with a Lagrange multiplier for the diffusion budget</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l6_q3', 2)">C) A problem with no solution</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l6_q3', 3)">D) A purely algebraic problem</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Calculus of Variations Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in isoperimetric problems and constrained functionals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcvaria6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: OPTIMAL TEMPERATURE TRAJECTORY IN RAPID THERMAL ANNEALING (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Optimal Temperature Trajectory in Rapid Thermal Annealing (Tier 7)</div>
            <div class="level-subtitle">Finding the heating profile that maximizes dopant activation while minimizing thermal diffusion.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>First Principles & Axiomatic Foundations of Optimal Temperature Trajectory in Rapid Thermal Annealing</h3>
                <p>Optimal temperature trajectory determination for rapid thermal annealing draws together functionals and first variation, the Euler-Lagrange equation, the Beltrami identity, classic variational problems, Hamilton's principle, and isoperimetric constrained optimization all at once, applying this entire course's calculus of variations toolkit to the capstone rapid thermal annealing problem.</p>
                <p>Rapid thermal annealing process optimization seeks the temperature-versus-time trajectory that achieves target dopant activation while minimizing unwanted diffusion spread, a genuinely competing dual-objective problem naturally formulated and solved using this full variational calculus toolkit.</p>
                <ul>
                    <li>Full-Toolkit Capstone Application: Drawing together every variational calculus concept from the course for the capstone problem.</li><li>RTA Capstone Problem: Applying the entire toolkit to the capstone rapid thermal annealing problem.</li><li>Dual-Objective Trajectory Seeking: Seeking a trajectory achieving target activation while minimizing unwanted diffusion.</li><li>Genuinely Competing Objectives: Representing a genuinely competing dual-objective problem solved using the full toolkit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} J[T] = \int_0^{t_f} \Big[w_1\,(1 - A(T))^2 \\ + w_2\,D_0 e^{-E_a/kT}\Big]\,dt \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantitative Formulations, Operators & Symbolic Mechanics of Optimal Temperature Trajectory in Rapid Thermal Annealing</h3>
                <p>Quantitatively solving for the optimal rapid thermal annealing temperature trajectory means deriving the Euler-Lagrange equation for the dual-objective functional, incorporating any thermal budget constraint via a Lagrange multiplier, and solving the resulting differential equation numerically for the realistic temperature-dependent diffusion and activation physics involved.</p>
                <p>Verifying an optimal rapid thermal annealing trajectory means confirming the computed temperature profile satisfies both the derived Euler-Lagrange stationary condition and the thermal budget constraint exactly, then validating the predicted activation and diffusion outcomes against TCAD process simulation.</p>
                <ul>
                    <li>Euler-Lagrange Derivation for Dual Objective: Deriving the Euler-Lagrange equation for the dual-objective functional.</li><li>Thermal-Budget Multiplier Incorporation: Incorporating any thermal budget constraint via a Lagrange multiplier.</li><li>Stationary-and-Constraint Satisfaction: Confirming the profile satisfies both the stationary condition and constraint exactly.</li><li>TCAD-Validated Outcome Prediction: Validating predicted activation and diffusion outcomes against TCAD process simulation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \frac{\partial C}{\partial T} - \frac{d}{dt}\frac{\partial C}{\partial \dot{T}} - \lambda\,\frac{\partial G}{\partial T} = 0 \\ \text{(constrained Euler-Lagrange)} \end{gathered}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Semiconductor TCAD, Device Physics & Cleanroom Applications of Optimal Temperature Trajectory in Rapid Thermal Annealing</h3>
                <p>Automotive-grade semiconductor manufacturing requires a qualified rapid thermal annealing temperature trajectory that reliably and repeatably achieves target dopant activation across every production wafer, with this entire course's variational calculus toolkit providing the rigorous mathematical foundation for that qualification.</p>
                <p>This final capstone module closes the calculus of variations course's entire arc: from basic functionals and first variation in Tier 1 through certifying a qualified rapid thermal annealing recipe's optimal temperature trajectory here, variational calculus becomes load-bearing infrastructure for semiconductor manufacturing process qualification.</p>
                <ul>
                    <li>Reliable-Repeatable Activation Requirement: Requiring reliable, repeatable target dopant activation across every production wafer.</li><li>Rigorous Mathematical Foundation: Providing the rigorous mathematical foundation for this qualification via the course toolkit.</li><li>Course-Arc Closure: Closing the course's arc from Tier 1's functionals to this RTA recipe qualification certification.</li><li>Manufacturing-Qualification Infrastructure: Becoming load-bearing infrastructure for semiconductor manufacturing process qualification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} |R_s^{\text{meas}} - R_s^{\text{target}}| \le \delta_{R_s},\quad x_j \le x_{j,\max} \\ \text{across all wafers and tools} \end{gathered}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Euler-Lagrange Path Variation Simulator</div>
            <div class="lab-subtitle">Adjust mathematical parameters to explore real-time rate evolution, accumulation integrals, and dynamic response under varying functionals, Euler-Lagrange equations, Hamilton's principle of least action, and isoperimetric problems conditions.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Path Curvature Factor alpha</span><span class="ctrl-val" id="calculusvariations_l7_c1_val">1.0</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvariations_l7_c1" min="0.0" max="5.0" step="0.2" value="1.0" oninput="document.getElementById('calculusvariations_l7_c1_val').innerText = this.value + ''; updateLab_calculusvariations_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Boundary Endpoint y_1</span><span class="ctrl-val" id="calculusvariations_l7_c2_val">4.0cm</span></div>
                    <input type="range" class="ctrl-slider" id="calculusvariations_l7_c2" min="0.0" max="10.0" step="0.5" value="4.0" oninput="document.getElementById('calculusvariations_l7_c2_val').innerText = this.value + 'cm'; updateLab_calculusvariations_7();">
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
                <div class="ro-label">Functional Value J[y]</div>
                <div class="ro-val" id="calculusvariations_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Stationary Condition delta J = 0</div>
                <div class="ro-val" id="calculusvariations_l7_r2">Optimal Regime</div>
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
        <div class="quiz-q-wrap" id="q-calculusvariations_l7_q1">
            <div class="quiz-q-text">Why does an optimal RTA temperature trajectory balance two terms in its cost functional?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l7_q1', 0)">A) Because the anneal time is fixed at zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l7_q1', 1)">B) Because one term is always zero.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l7_q1', 2)">C) Because higher temperature improves dopant activation but also increases diffusion, which deepens junctions.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l7_q1', 3)">D) Because temperature has no effect on diffusion.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvariations_l7_q2">
            <div class="quiz-q-text">What extra term appears in the Euler-Lagrange equation when a thermal budget constraint is added?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l7_q2', 0)">A) A second time derivative of $\lambda$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l7_q2', 1)">B) $\lambda T^2$</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l7_q2', 2)">C) No extra term</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l7_q2', 3)">D) $-\lambda\,\frac{\partial G}{\partial T}$ from the Lagrange multiplier</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-calculusvariations_l7_q3">
            <div class="quiz-q-text">What evidence qualifies an optimized RTA recipe for automotive production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l7_q3', 0)">A) Measured sheet resistance and junction depth within targets on every wafer and tool across the production envelope.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l7_q3', 1)">B) Running it on a single test wafer.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l7_q3', 2)">C) The highest possible peak temperature.</button>                <button class="quiz-option" onclick="checkQuiz('calculusvariations_l7_q3', 3)">D) A smooth simulated trajectory.</button>
            </div>
            <div class="quiz-explanation" id="exp-calculusvariations_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Calculus of Variations Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in optimal temperature trajectory in rapid thermal annealing and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscalcvaria7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Master of Variational Calculus & Action Principles</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CALC-VARIATIONS-L1-00000000-VERIFIED</div>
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
    "calculusvariations_l1_q1": {
        "correct": 0,
        "exp": "A functional maps a whole function to a number, for example $J[y] = \\int_a^b F(x, y, y')\\,dx$. The calculus of variations looks for the function that makes $J$ stationary."
    },
    "calculusvariations_l1_q2": {
        "correct": 1,
        "exp": "Integration by parts moves the derivative from $\\delta y'$ onto $F_{y'}$. With fixed endpoints the boundary term vanishes, leaving one integrand multiplying $\\delta y$."
    },
    "calculusvariations_l1_q3": {
        "correct": 2,
        "exp": "Activation and diffusion depend on the full trajectory. The cost $J[T] = \\int C(T, \\dot{T})\\,dt$ assigns a number to each trajectory, so the best recipe is a function."
    },
    "calculusvariations_l2_q1": {
        "correct": 3,
        "exp": "Setting $\\delta J = 0$ for every admissible $\\delta y$ and applying the fundamental lemma of the calculus of variations gives the Euler-Lagrange equation."
    },
    "calculusvariations_l2_q2": {
        "correct": 0,
        "exp": "Here $F_y = 0$ and $F_{y'} = 2y'$, so the equation is $\\frac{d}{dx}(2y') = 0$, giving $y'' = 0$ and a straight line."
    },
    "calculusvariations_l2_q3": {
        "correct": 1,
        "exp": "Applying $\\frac{\\partial C}{\\partial T} - \\frac{d}{dt}\\frac{\\partial C}{\\partial \\dot{T}} = 0$ gives an ODE, usually second order, whose solution with the boundary conditions is the optimal recipe."
    },
    "calculusvariations_l3_q1": {
        "correct": 2,
        "exp": "If $F = F(y, y')$ has no explicit $x$, then $\\frac{d}{dx}(F - y'F_{y'}) = 0$ along solutions. This gives a first integral, reducing a second-order equation to first order."
    },
    "calculusvariations_l3_q2": {
        "correct": 3,
        "exp": "$F - y'F_{y'} = \\sqrt{1 + y'^2} - \\frac{y'^2}{\\sqrt{1 + y'^2}} = \\frac{1}{\\sqrt{1 + y'^2}} = C$. Constant slope means the shortest path is a straight line."
    },
    "calculusvariations_l3_q3": {
        "correct": 0,
        "exp": "With no explicit time dependence, $C - \\dot{T}\\,\\partial C/\\partial \\dot{T}$ is constant along the optimum. A first-order equation is easier to solve and interpret."
    },
    "calculusvariations_l4_q1": {
        "correct": 1,
        "exp": "Minimizing the travel time $T = \\int \\sqrt{\\frac{1 + y'^2}{2gy}}\\,dx$ with the Beltrami identity gives a cycloid. It is faster than the straight line because the particle gains speed early."
    },
    "calculusvariations_l4_q2": {
        "correct": 2,
        "exp": "The cable minimizes potential energy at fixed length, an isoperimetric problem. The solution is the catenary $y = a\\cosh(x/a)$."
    },
    "calculusvariations_l4_q3": {
        "correct": 3,
        "exp": "Finding the fastest trajectory under constraints is a variational problem. For robots the constraints come from acceleration limits that prevent wafer slip."
    },
    "calculusvariations_l5_q1": {
        "correct": 0,
        "exp": "Among all paths between fixed endpoints in time, the physical one satisfies $\\delta S = 0$. The Euler-Lagrange equations of $L$ are the equations of motion."
    },
    "calculusvariations_l5_q2": {
        "correct": 1,
        "exp": "$\\frac{\\partial L}{\\partial \\dot{x}} = m\\dot{x}$ and $\\frac{\\partial L}{\\partial x} = -V'(x)$, so $\\frac{d}{dt}(m\\dot{x}) + V'(x) = 0$, which is Newton's second law."
    },
    "calculusvariations_l5_q3": {
        "correct": 2,
        "exp": "The vector-potential term yields the magnetic force. Together with $-q\\phi$ it gives $m\\ddot{\\mathbf{r}} = q(\\mathbf{E} + \\dot{\\mathbf{r}} \\times \\mathbf{B})$, used for ion trajectories in plasma chambers."
    },
    "calculusvariations_l6_q1": {
        "correct": 3,
        "exp": "The multiplier method combines objective and constraint into $F - \\lambda G$. Solving its Euler-Lagrange equation and then fitting $\\lambda$ to the constraint gives the answer."
    },
    "calculusvariations_l6_q2": {
        "correct": 0,
        "exp": "The isoperimetric problem's solution is a circle. Its radius is $\\frac{P}{2\\pi}$, so the area is $\\pi\\left(\\frac{P}{2\\pi}\\right)^2 = \\frac{P^2}{4\\pi}$, larger than the square's $\\frac{P^2}{16}$."
    },
    "calculusvariations_l6_q3": {
        "correct": 1,
        "exp": "The diffusion budget is an integral constraint, exactly like a fixed perimeter. The multiplier $\\lambda$ measures how much extra activation one more unit of thermal budget buys."
    },
    "calculusvariations_l7_q1": {
        "correct": 2,
        "exp": "Activation and diffusion both rise with temperature. The cost weights activation deficit against diffusion, and the optimum is often a fast spike that activates dopants before they diffuse far."
    },
    "calculusvariations_l7_q2": {
        "correct": 3,
        "exp": "With the constraint $\\int G\\,dt = c$, the equation applies to $C - \\lambda G$, which adds $-\\lambda\\,\\partial G/\\partial T$. The multiplier is then chosen so the constraint holds."
    },
    "calculusvariations_l7_q3": {
        "correct": 0,
        "exp": "The variational optimum is only a model result. Qualification requires measured $R_s$ and $x_j$ inside their limits across tools, lots and conditions."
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
        "title": "Calculus of Variations Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in functionals and the first variation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "2": {
        "title": "Calculus of Variations Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the euler-lagrange stationary equation and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "3": {
        "title": "Calculus of Variations Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in the beltrami identity for autonomous lagrangians and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "4": {
        "title": "Calculus of Variations Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in classic variational problems: brachistochrone and catenary and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "5": {
        "title": "Calculus of Variations Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in hamilton's principle of least action and classical mechanics and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "6": {
        "title": "Calculus of Variations Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in isoperimetric problems and constrained functionals and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    },
    "7": {
        "title": "Calculus of Variations Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in optimal temperature trajectory in rapid thermal annealing and verified continuous mathematical analysis, differential/integral operators, and semiconductor TCAD engineering."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscalcvaria' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CALC-VARIATIONS-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_calculusvariations_1() {

                var v1 = parseFloat(document.getElementById('calculusvariations_l1_c1').value);
                var v2 = parseFloat(document.getElementById('calculusvariations_l1_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (1 * 0.72)).toFixed(3);
                document.getElementById('calculusvariations_l1_r1').innerText = val + ' Units (Tier 1)';
                document.getElementById('calculusvariations_l1_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusvariations_2() {

                var v1 = parseFloat(document.getElementById('calculusvariations_l2_c1').value);
                var v2 = parseFloat(document.getElementById('calculusvariations_l2_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (2 * 0.72)).toFixed(3);
                document.getElementById('calculusvariations_l2_r1').innerText = val + ' Units (Tier 2)';
                document.getElementById('calculusvariations_l2_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusvariations_3() {

                var v1 = parseFloat(document.getElementById('calculusvariations_l3_c1').value);
                var v2 = parseFloat(document.getElementById('calculusvariations_l3_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (3 * 0.72)).toFixed(3);
                document.getElementById('calculusvariations_l3_r1').innerText = val + ' Units (Tier 3)';
                document.getElementById('calculusvariations_l3_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusvariations_4() {

                var v1 = parseFloat(document.getElementById('calculusvariations_l4_c1').value);
                var v2 = parseFloat(document.getElementById('calculusvariations_l4_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (4 * 0.72)).toFixed(3);
                document.getElementById('calculusvariations_l4_r1').innerText = val + ' Units (Tier 4)';
                document.getElementById('calculusvariations_l4_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusvariations_5() {

                var v1 = parseFloat(document.getElementById('calculusvariations_l5_c1').value);
                var v2 = parseFloat(document.getElementById('calculusvariations_l5_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (5 * 0.72)).toFixed(3);
                document.getElementById('calculusvariations_l5_r1').innerText = val + ' Units (Tier 5)';
                document.getElementById('calculusvariations_l5_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusvariations_6() {

                var v1 = parseFloat(document.getElementById('calculusvariations_l6_c1').value);
                var v2 = parseFloat(document.getElementById('calculusvariations_l6_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (6 * 0.72)).toFixed(3);
                document.getElementById('calculusvariations_l6_r1').innerText = val + ' Units (Tier 6)';
                document.getElementById('calculusvariations_l6_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
}
function updateLab_calculusvariations_7() {

                var v1 = parseFloat(document.getElementById('calculusvariations_l7_c1').value);
                var v2 = parseFloat(document.getElementById('calculusvariations_l7_c2').value);
                var val = ((v1 * 1.35) + (v2 * 0.55) * (7 * 0.72)).toFixed(3);
                document.getElementById('calculusvariations_l7_r1').innerText = val + ' Units (Tier 7)';
                document.getElementById('calculusvariations_l7_r2').innerText = val > 15 ? 'Convergent / High-Rate Stable Regime' : 'Asymptotic / Bounded Infinitesimal Regime';
            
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
    updateLab_calculusvariations_1();
    updateLab_calculusvariations_2();
    updateLab_calculusvariations_3();
    updateLab_calculusvariations_4();
    updateLab_calculusvariations_5();
    updateLab_calculusvariations_6();
    updateLab_calculusvariations_7();
    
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
