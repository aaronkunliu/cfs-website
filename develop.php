<?php
// CFS Develop
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Develop | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Develop: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The master science and chemical engineering of semiconductor photoresist development: 2.38% TMAH aqueous dissolution, Mack model kinetics, Negative Tone Development (NTD) with organic solvents, puddle fluid boundary layers, Laplace capillary pattern collapse prevention, and zero-meniscus dry develop processing.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/develop.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Develop | CFS Masterclasses">
    <meta property="og:description" content="The master science and chemical engineering of semiconductor photoresist development: 2.38% TMAH aqueous dissolution, Mack model kinetics, Negative Tone Development (NTD) with organic solvents, puddle fluid boundary layers, Laplace capillary pattern collapse prevention, and zero-meniscus dry develop processing.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/develop.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/develop.php" style="color: #76b900; font-weight: 700;">Develop <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From TMAH Aqueous Puddle Kinetics & Negative Tone Development to Supercritical Drying & Dry Develop Plasma
    </div>
    <h1>Develop</h1>
    <p>The master science and chemical engineering of semiconductor photoresist development: 2.38% TMAH aqueous dissolution, Mack model kinetics, Negative Tone Development (NTD) with organic solvents, puddle fluid boundary layers, Laplace capillary pattern collapse prevention, and zero-meniscus dry develop processing.</p>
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

<!-- LEVEL 1: WASHING THE HIDDEN PICTURE -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Washing the Hidden Picture</div>
            <div class="level-subtitle">Discover how special soapy developer liquid reveals the secret circuit patterns on the wafer.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Magic Revealing Bath</h3>
                <p>After a wafer has been exposed to laser light and baked, the microscopic circuit picture is still invisible—trapped inside the photoresist like secret ink written on paper!</p>
                <p>To bring the picture to life, the wafer is bathed in a special clear liquid called 'developer'. In just 30 seconds, the liquid gently dissolves away the exposed parts, carving out sharp trenches and holes while leaving the rest untouched!</p>
                <ul>
                    <li><strong>Developer Solution:</strong> A mild liquid bath that dissolves away exposed resist.</li><li><strong>Secret Ink Analogy:</strong> Washing away the invisible stencil to reveal real circuit trenches.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Development Time } t_{\text{dev}} \approx 30\text{ to } 60\,\text{seconds}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Making a Liquid Puddle</h3>
                <p>How do you wash a wafer without splashing or leaving water stains? The machine slowly spins the wafer and squirts developer from a moving nozzle, spreading a calm, smooth 'puddle' across the top.</p>
                <p>Surface tension holds the puddle together like water drops on a coin. The liquid sits perfectly still for half a minute while the chemical reaction finishes its work.</p>
                <ul>
                    <li><strong>Puddle Dispense:</strong> Spreading a quiet, stationary blanket of developer across the wafer.</li><li><strong>Surface Tension:</strong> The natural skin of liquid keeping the puddle from spilling off the edges.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Puddle Volume } V \approx 25\text{ to } 40\,\text{mL per 300 mm wafer}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Rinsing with Pure Water & Spin Dry</h3>
                <p>Once the patterns are cleared, we must stop the chemical reaction instantly before it eats too much! A high-pressure spray of ultra-pure water washes away all remaining developer.</p>
                <p>Then, WHOOSH! The wafer spins at 3,000 RPM, flinging every water droplet away until the wafer is 100% dry and sparkling clean, ready for inspection under an electron microscope.</p>
                <ul>
                    <li><strong>DI Water Rinse:</strong> Stopping chemical dissolution and flushing away dissolved polymer chains.</li><li><strong>Centrifugal Spin Dry:</strong> Flinging water drops away so no evaporation watermarks remain.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Spin Dry Speed } \omega \approx 2{,}500\text{ to } 3{,}500\,\text{RPM}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Developer Puddle Time & Clearing Simulator</div>
            <div class="lab-subtitle">Adjust developer puddle time to see how exposed resist clears cleanly while unexposed resist remains protected.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Puddle Time (seconds)</span><span class="ctrl-val" id="dev_time_l1_val">45</span></div>
                    <input type="range" class="ctrl-slider" id="dev_time_l1" min="15" max="90" step="5" value="45" oninput="document.getElementById('dev_time_l1_val').innerText = this.value + ''; updateLab_develop_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Developer Temp (°C)</span><span class="ctrl-val" id="dev_temp_l1_val">23.0</span></div>
                    <input type="range" class="ctrl-slider" id="dev_temp_l1" min="20" max="25" step="0.5" value="23.0" oninput="document.getElementById('dev_temp_l1_val').innerText = this.value + ''; updateLab_develop_1();">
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
                <div class="ro-label">Exposed Trench Clearance</div>
                <div class="ro-val" id="dev_trench_l1">100% Fully Cleared</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Unexposed Film Loss</div>
                <div class="ro-val" id="dev_unexp_l1">0.8 nm (Minimal Dark Erosion)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l1_q1">
            <div class="quiz-q-text">What is the primary role of the developer step in photolithography?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l1_q1', 0)">A) Selectively dissolving away exposed photoresist regions while preserving unexposed feature lines</button>                <button class="quiz-option" onclick="checkQuiz('develop_l1_q1', 1)">B) Melting the silicon wafer into liquid glass</button>                <button class="quiz-option" onclick="checkQuiz('develop_l1_q1', 2)">C) Polishing the wafer with sandpaper</button>                <button class="quiz-option" onclick="checkQuiz('develop_l1_q1', 3)">D) Coloring the wafer red for identification</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l1_q2">
            <div class="quiz-q-text">Why is a stationary 'puddle' dispense method preferred over high-velocity spraying during development?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l1_q2', 0)">A) A calm puddle prevents delicate microscopic resist lines from being knocked over by turbulent fluid spray forces</button>                <button class="quiz-option" onclick="checkQuiz('develop_l1_q2', 1)">B) Spray nozzles use too much electricity</button>                <button class="quiz-option" onclick="checkQuiz('develop_l1_q2', 2)">C) Wafers cannot tolerate wet liquids</button>                <button class="quiz-option" onclick="checkQuiz('develop_l1_q2', 3)">D) Spraying evaporates all water into steam</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l1_q3">
            <div class="quiz-q-text">What happens immediately after the developer liquid finishes dissolving the exposed resist?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l1_q3', 0)">A) An ultra-pure Deionized (DI) water rinse flushes away the developer and dissolved polymer, halting the reaction</button>                <button class="quiz-option" onclick="checkQuiz('develop_l1_q3', 1)">B) The wafer is thrown into a furnace at 1000°C</button>                <button class="quiz-option" onclick="checkQuiz('develop_l1_q3', 2)">C) The wafer is dipped in motor oil</button>                <button class="quiz-option" onclick="checkQuiz('develop_l1_q3', 3)">D) The wafer is stored in sunlight</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Washing the Hidden Picture Mastery Certificate</h4>
            <p>Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdev1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: TMAH 2.38% CHEMISTRY & AQUEOUS DEVELOPMENT -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">TMAH 2.38% Chemistry & Aqueous Development</div>
            <div class="level-subtitle">Learn the industry standard alkaline developer: tetramethylammonium hydroxide.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Industry Standard: 2.38% TMAH</h3>
                <p>Decades ago, chipmakers used metal hydroxide developers like potassium hydroxide ($KOH$). However, mobile metal ions ($K^+, Na^+$) contaminated silicon transistors, causing fatal gate leakage.</p>
                <p>The industry universally standardized on Tetramethylammonium Hydroxide ($N(CH_3)_4^+ OH^-$, TMAH) at exactly 2.38 wt% in water (0.26 Normal). TMAH is completely metal-ion-free (MIF), eliminating contamination while delivering outstanding dissolution contrast.</p>
                <ul>
                    <li><strong>TMAH (0.26N):</strong> Metal-ion-free quaternary ammonium hydroxide base ($pH \approx 13.4$).</li><li><strong>Carboxylic Acid Deprotonation:</strong> $\text{R-COOH} + OH^- \rightarrow \text{R-COO}^- + H_2O$ (rendering polymer water-soluble).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$(CH_3)_4N^+OH^-\text{ (TMAH)} \quad \text{Normality: } N = 0.261 \pm 0.002\,\text{eq/L} \quad (2.38\text{ wt}\%)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Dark Erosion & Selectivity Ratio</h3>
                <p>Even though unexposed photoresist is protected by insoluble groups, developer is an aggressive alkaline liquid. A small amount of unexposed resist slowly dissolves during the 60-second bath; this is called 'dark erosion' or 'unexposed film thickness loss' (FTL).</p>
                <p>High-performance lithography demands a massive dissolution selectivity ratio ($S = R_{\text{exp}} / R_{\text{unexp}} &gt; 1{,}000:1$). If unexposed loss exceeds 5 nanometers, thin resist masks fail during subsequent plasma etching.</p>
                <ul>
                    <li><strong>Dark Erosion (FTL):</strong> Unwanted thinning of unexposed resist ($&lt; 1.5\,\text{nm}$ target).</li><li><strong>Dissolution Selectivity:</strong> Ratio of exposed clearing rate ($&gt; 100\,\text{nm/s}$) to dark rate ($&lt; 0.05\,\text{nm/s}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Selectivity } S = \frac{R_{\max}}{R_{\min}} \ge 1{,}000:1 \quad (\text{Contrast } \gamma = \frac{\Delta \log R}{\Delta \text{Dose}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Developer Temperature & Normality Sensitivity</h3>
                <p>Developer dissolution kinetics are exceptionally sensitive to both chemical concentration (normality) and fluid temperature. A temperature change of just 1.0°C alters dissolution velocity by over 5%.</p>
                <p>Track coater-developers maintain developer chemical tanks inside temperature-controlled cabinets regulated to $23.00 \pm 0.1^\circ\text{C}$. In addition, automated titration sensors measure electrical conductivity to ensure TMAH normality remains strictly within $2.380 \pm 0.005\%$.</p>
                <ul>
                    <li><strong>Temperature Regulation:</strong> Maintaining $23.0 \pm 0.1^\circ\text{C}$ to prevent wafer-to-wafer CD drift.</li><li><strong>Normality Control:</strong> In-line conductivity monitoring preventing atmospheric carbonation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta CD_{\text{dev}} \approx 0.8\,\text{nm/}^\circ\text{C} \quad \text{and} \quad \Delta CD_{\text{norm}} \approx 2.4\,\text{nm per } 0.01\text{N shift}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">TMAH Normality & Dark Erosion Solver</div>
            <div class="lab-subtitle">Adjust TMAH concentration and bath temperature to evaluate dissolution selectivity ratio and unexposed resist thinning.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>TMAH Normality (N)</span><span class="ctrl-val" id="dev_norm_l2_val">0.26</span></div>
                    <input type="range" class="ctrl-slider" id="dev_norm_l2" min="0.24" max="0.28" step="0.005" value="0.26" oninput="document.getElementById('dev_norm_l2_val').innerText = this.value + ''; updateLab_develop_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Developer Bath Temp (°C)</span><span class="ctrl-val" id="dev_temp_l2_val">23.0</span></div>
                    <input type="range" class="ctrl-slider" id="dev_temp_l2" min="21.0" max="25.0" step="0.5" value="23.0" oninput="document.getElementById('dev_temp_l2_val').innerText = this.value + ''; updateLab_develop_2();">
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
                <div class="ro-label">Dissolution Selectivity Ratio</div>
                <div class="ro-val" id="dev_select_l2">1,840 : 1 (Excellent)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Unexposed Film Loss (60s)</div>
                <div class="ro-val" id="dev_dark_loss_l2">1.1 nm (Within Spec)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l2_q1">
            <div class="quiz-q-text">Why did the semiconductor industry transition from metal hydroxide developers (KOH, NaOH) to 2.38% TMAH?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l2_q1', 0)">A) TMAH is completely metal-ion-free (MIF), eliminating mobile alkali ion contamination that causes transistor gate breakdown</button>                <button class="quiz-option" onclick="checkQuiz('develop_l2_q1', 1)">B) TMAH smells like fruit perfume</button>                <button class="quiz-option" onclick="checkQuiz('develop_l2_q1', 2)">C) KOH turns into ice at room temperature</button>                <button class="quiz-option" onclick="checkQuiz('develop_l2_q1', 3)">D) TMAH costs zero dollars to synthesize</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l2_q2">
            <div class="quiz-q-text">What is 'dark erosion' in photoresist development?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l2_q2', 0)">A) Unintended dissolution and thinning of unexposed resist material in the alkaline developer</button>                <button class="quiz-option" onclick="checkQuiz('develop_l2_q2', 1)">B) Photoresist turning black when exposed to air</button>                <button class="quiz-option" onclick="checkQuiz('develop_l2_q2', 2)">C) The wafer melting in the dark</button>                <button class="quiz-option" onclick="checkQuiz('develop_l2_q2', 3)">D) Silicon oxidizers evaporating into cleanroom lights</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l2_q3">
            <div class="quiz-q-text">What happens if atmospheric carbon dioxide (CO2) dissolves into an open TMAH developer tank?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l2_q3', 0)">A) CO2 forms carbonic acid, neutralizing TMAH base and dropping its normality below target</button>                <button class="quiz-option" onclick="checkQuiz('develop_l2_q3', 1)">B) The liquid starts boiling violently</button>                <button class="quiz-option" onclick="checkQuiz('develop_l2_q3', 2)">C) The developer turns into solid gold</button>                <button class="quiz-option" onclick="checkQuiz('develop_l2_q3', 3)">D) The developer emits ultraviolet light</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: TMAH 2.38% Chemistry & Aqueous Development Mastery Certificate</h4>
            <p>Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdev2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: THE MACK DISSOLUTION MODEL & CONTRAST CURVES -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">The Mack Dissolution Model & Contrast Curves</div>
            <div class="level-subtitle">Formulate mathematical dissolution kinetics, Dill parameters, and dissolution contrast.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Original Mack Dissolution Equation</h3>
                <p>In 1985, Chris Mack formulated the governing mathematical model for photoresist development. The local dissolution rate $R$ is expressed as a continuous function of the normalized concentration of unreacted photoactive compound $M(x,y,z)$.</p>
                <p>Mack's equation bridges optical exposure and physical development through four parameters: maximum dissolution rate ($R_{\max}$ in fully exposed resist), minimum dissolution rate ($R_{\min}$ in dark unexposed resist), threshold inhibitor concentration ($M_{\text{th}}$), and dissolution selectivity ($n$).</p>
                <ul>
                    <li><strong>Maximum Rate ($R_{\max}$):</strong> Dissolution velocity when resist is 100% deprotected ($&gt; 150\,\text{nm/s}$).</li><li><strong>Dissolution Selectivity ($n$):</strong> Kinetic exponent governing the sharpness of transition ($n \sim 5 - 15$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R(M) = R_{\max} \frac{(a + 1)(1 - M)^n}{a + (1 - M)^n} + R_{\min} \quad \text{where } a = \frac{n + 1}{n - 1}(1 - M_{\text{th}})^n$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Dissolution Contrast ($\gamma$)</h3>
                <p>The quality of feature sidewalls depends directly on dissolution contrast ($\gamma$). Mathematically, contrast is the logarithmic derivative of dissolution rate with respect to exposure dose: $\gamma = \frac{\partial \ln R}{\partial \ln E}$.</p>
                <p>A high contrast value ($\gamma &gt; 8$) ensures that as the optical aerial image transitions from light to dark across a narrow 5nm space, the dissolution rate drops precipitously by four orders of magnitude. This produces near-vertical sidewalls with zero slumping.</p>
                <ul>
                    <li><strong>Dissolution Contrast ($\gamma$):</strong> Slope of $\log_{10} R$ vs $\log_{10} \text{Dose}$.</li><li><strong>Sidewall Angle:</strong> Directly proportional to contrast: $\tan\theta_{\text{wall}} \propto \gamma$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\gamma = \left|\frac{d\log_{10} R}{d\log_{10} E}\right| \quad \implies \quad \theta_{\text{sidewall}} \approx \arctan\left( \gamma \cdot \text{NILS} \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Developer Fluid Boundary Layer & Mass Transport</h3>
                <p>During development, dissolving polymer chains and byproducts diffuse away into the liquid, forming a stagnant chemical boundary layer (the 'depletion layer') at the resist surface.</p>
                <p>If the developer is completely still, dissolved byproducts accumulate near the surface, slowing down fresh hydroxide diffusion and causing feature micro-loading (dense trenches clear slower than wide open fields). Modern tracks apply gentle acoustic agitation or micro-puddle refreshes to thin the boundary layer.</p>
                <ul>
                    <li><strong>Diffusion Boundary Layer ($\delta$):</strong> Stagnant liquid layer through which dissolved species must diffuse.</li><li><strong>Micro-Loading Effect:</strong> Variation in clearance speed between dense contact holes and open isolation pads.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$J = -D_{\text{dev}} \frac{C_{\text{bulk}} - C_{\text{surface}}}{\delta_{\text{boundary}}} \quad (\delta \propto \sqrt{\nu / \omega})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Mack Model Dissolution Rate Curve Solver</div>
            <div class="lab-subtitle">Plot dissolution rate R(M) as a function of PAC concentration (M) and dissolution selectivity exponent (n).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Max Rate R_max (nm/s)</span><span class="ctrl-val" id="dev_rmax_l3_val">160</span></div>
                    <input type="range" class="ctrl-slider" id="dev_rmax_l3" min="50" max="300" step="10" value="160" oninput="document.getElementById('dev_rmax_l3_val').innerText = this.value + ''; updateLab_develop_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Min Rate R_min (nm/s)</span><span class="ctrl-val" id="dev_rmin_l3_val">0.03</span></div>
                    <input type="range" class="ctrl-slider" id="dev_rmin_l3" min="0.01" max="0.1" step="0.01" value="0.03" oninput="document.getElementById('dev_rmin_l3_val').innerText = this.value + ''; updateLab_develop_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Selectivity Exponent (n)</span><span class="ctrl-val" id="dev_exp_n_l3_val">8</span></div>
                    <input type="range" class="ctrl-slider" id="dev_exp_n_l3" min="3" max="15" step="1" value="8" oninput="document.getElementById('dev_exp_n_l3_val').innerText = this.value + ''; updateLab_develop_3();">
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
                <div class="ro-label">Exposed Clearance Time (60nm Film)</div>
                <div class="ro-val" id="dev_cleartime_l3">0.38 seconds</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Calculated Dissolution Contrast</div>
                <div class="ro-val" id="dev_gamma_l3">gamma = 9.2 (Vertical Sidewalls)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l3_q1">
            <div class="quiz-q-text">In the Mack dissolution model, what does the kinetic exponent 'n' quantify?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l3_q1', 0)">A) The dissolution selectivity and sharpness of transition between insoluble and soluble resist regimes</button>                <button class="quiz-option" onclick="checkQuiz('develop_l3_q1', 1)">B) The refractive index of the silicon wafer</button>                <button class="quiz-option" onclick="checkQuiz('develop_l3_q1', 2)">C) The temperature of the cleanroom air</button>                <button class="quiz-option" onclick="checkQuiz('develop_l3_q1', 3)">D) The number of laser pulses fired</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l3_q2">
            <div class="quiz-q-text">What physical problem is created when dissolved photoresist polymer byproducts accumulate near the wafer surface during puddle development?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l3_q2', 0)">A) A stagnant diffusion boundary layer forms, slowing down fresh developer access and causing pattern micro-loading</button>                <button class="quiz-option" onclick="checkQuiz('develop_l3_q2', 1)">B) The wafer explodes into fire</button>                <button class="quiz-option" onclick="checkQuiz('develop_l3_q2', 2)">C) The laser changes color to red</button>                <button class="quiz-option" onclick="checkQuiz('develop_l3_q2', 3)">D) The cleanroom vacuum pump shuts off</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l3_q3">
            <div class="quiz-q-text">Why does a higher dissolution contrast (γ) result in steeper, more vertical resist sidewall profiles?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l3_q3', 0)">A) A steep dissolution rate gradient converts a blurred optical gradient into a sharp physical step, preventing sidewall erosion</button>                <button class="quiz-option" onclick="checkQuiz('develop_l3_q3', 1)">B) High contrast turns photoresist into metal</button>                <button class="quiz-option" onclick="checkQuiz('develop_l3_q3', 2)">C) High contrast pulls the wafer flat with gravity</button>                <button class="quiz-option" onclick="checkQuiz('develop_l3_q3', 3)">D) High contrast eliminates the need for photomasks</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: The Mack Dissolution Model & Contrast Curves Mastery Certificate</h4>
            <p>Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdev3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: PUDDLE FLUID DYNAMICS & NOZZLE TECHNOLOGY -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate (Freshman–Sophomore)</div>
            <div class="level-title">Puddle Fluid Dynamics & Nozzle Technology</div>
            <div class="level-subtitle">Analyze LD nozzle designs, surfactant surface wetting, and dissolved gas degassing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Low-Impact Linear Dispense (LD) Nozzles</h3>
                <p>In legacy fabs, developer was sprayed from a single point nozzle. As wafer sizes expanded to 300mm, the fluid impact at the wafer center eroded delicate sub-20nm lines while starving wafer edges.</p>
                <p>Modern tracks use Linear Dispense (LD) or slit nozzles spanning the full radius of the wafer. Fluid gently flows out of a wide array of micro-holes with near-zero impact velocity while the wafer rotates at just 30 RPM, laying down a mirror-flat puddle in under 2 seconds.</p>
                <ul>
                    <li><strong>Linear Dispense (LD) Slit:</strong> Multi-orifice nozzle laying down liquid with $&lt; 0.1\,\text{m/s}$ impact velocity.</li><li><strong>Impact Crater Prevention:</strong> Eliminating hydrodynamic pressure divots at the wafer center.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fluid Kinetic Impact Energy: } E_k = \frac{1}{2}\rho v_{\text{nozzle}}^2 \to 0 \quad (v_{\text{nozzle}} \le 0.1\,\text{m/s})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Surfactant Wetting & Micro-Bubble Elimination</h3>
                <p>High-density contact holes with sub-20nm openings have immense capillary entry resistance. Water-based developers have high surface tension ($\gamma \approx 72\,\text{mN/m}$), preventing liquid from penetrating into narrow hydrophobic trenches (pinning).</p>
                <p>Developers are formulated with fluorinated or hydrocarbon non-ionic surfactants. Surfactants lower developer surface tension down to $&lt; 35\,\text{mN/m}$, reducing the contact angle and allowing the liquid to spontaneously wet and fill deep nanometer contacts without trapping air bubbles.</p>
                <ul>
                    <li><strong>Non-Ionic Surfactants:</strong> Additives reducing liquid surface tension without introducing metal ions.</li><li><strong>Contact Wetting:</strong> Overcoming Young-Laplace capillary entry barriers in high-aspect contact holes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta P_{\text{entry}} = \frac{2\gamma \cos\theta_c}{r_{\text{contact}}} \le 0 \quad (\text{Spontaneous Penetration when } \theta_c < 90^\circ)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Multi-Puddle Refreshes & Residue Scumming</h3>
                <p>For thick resists or deep high-aspect features, a single static puddle becomes saturated with dissolved polymer resin. Saturated developer loses its chemical drive, leaving insoluble residual micro-filaments called 'scum' in trench corners.</p>
                <p>Advanced track recipes execute 'multi-puddle development': Puddle 1 sits for 25 seconds, dissolves the bulk resist, and is then spun off; Puddle 2 injects pristine, fresh developer for 20 seconds to scrub the bottom trench surface, achieving zero-scum clearance.</p>
                <ul>
                    <li><strong>Resist Scumming:</strong> Insoluble residual polymer webbing at the bottom of cleared features.</li><li><strong>Dual-Puddle Process:</strong> Spin-drain and fresh developer refresh eliminating saturation limits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Chemical Driving Force: } \Delta \mu = \mu_{\text{dissolved}} - \mu_{\text{bulk}} \propto \ln\left(\frac{C_{\text{sat}}}{C_{\text{actual}}}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Developer Wetting & Contact Hole Capillary Solver</div>
            <div class="lab-subtitle">Calculate liquid penetration pressure and contact hole wetting capability as a function of surfactant surface tension.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Developer Surface Tension (mN/m)</span><span class="ctrl-val" id="dev_surf_tens_l4_val">34</span></div>
                    <input type="range" class="ctrl-slider" id="dev_surf_tens_l4" min="25" max="72" step="1" value="34" oninput="document.getElementById('dev_surf_tens_l4_val').innerText = this.value + ''; updateLab_develop_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contact Hole Diameter (nm)</span><span class="ctrl-val" id="dev_hole_cd_l4_val">18</span></div>
                    <input type="range" class="ctrl-slider" id="dev_hole_cd_l4" min="14" max="40" step="2" value="18" oninput="document.getElementById('dev_hole_cd_l4_val').innerText = this.value + ''; updateLab_develop_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Resist Contact Angle (°)</span><span class="ctrl-val" id="dev_contact_ang_l4_val">55</span></div>
                    <input type="range" class="ctrl-slider" id="dev_contact_ang_l4" min="30" max="85" step="5" value="55" oninput="document.getElementById('dev_contact_ang_l4_val').innerText = this.value + ''; updateLab_develop_4();">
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
                <div class="ro-label">Capillary Entry Pressure</div>
                <div class="ro-val" id="dev_entry_p_l4">+2.17 MPa (Spontaneous Fill)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Wetting Reliability</div>
                <div class="ro-val" id="dev_wet_state_l4">COMPLETE WETTING (Zero Trapped Bubbles)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l4_q1">
            <div class="quiz-q-text">Why are surfactant additives incorporated into 2.38% TMAH developer solutions for sub-20nm patterning?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l4_q1', 0)">A) To lower liquid surface tension, enabling spontaneous wetting into narrow, hydrophobic contact holes without trapping air bubbles</button>                <button class="quiz-option" onclick="checkQuiz('develop_l4_q1', 1)">B) To accelerate cross-linking kinetics in unexposed resist volumes</button>                <button class="quiz-option" onclick="checkQuiz('develop_l4_q1', 2)">C) To increase the optical absorption coefficient at the wafer interface</button>                <button class="quiz-option" onclick="checkQuiz('develop_l4_q1', 3)">D) To shift developer pH above 14 to aggressively dissolve the underlying hardmask</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l4_q2">
            <div class="quiz-q-text">What advantage is provided by Linear Dispense (LD) slit nozzles over traditional single-orifice stream nozzles?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l4_q2', 0)">A) They distribute developer gently across the full wafer radius simultaneously, eliminating fluid impact damage to fragile nanostructures</button>                <button class="quiz-option" onclick="checkQuiz('develop_l4_q2', 1)">B) They spray hot steam to clean the wafer</button>                <button class="quiz-option" onclick="checkQuiz('develop_l4_q2', 2)">C) They make the wafer spin at 100,000 RPM</button>                <button class="quiz-option" onclick="checkQuiz('develop_l4_q2', 3)">D) They reduce cleanroom air pressure</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l4_q3">
            <div class="quiz-q-text">What is 'scumming' in developed lithographic features?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l4_q3', 0)">A) Residual insoluble photoresist filaments left behind at the bottom of trenches due to local developer exhaustion or under-exposure</button>                <button class="quiz-option" onclick="checkQuiz('develop_l4_q3', 1)">B) Dust blowing into the fab from outdoor streets</button>                <button class="quiz-option" onclick="checkQuiz('develop_l4_q3', 2)">C) Silicon oxide turning into metallic copper</button>                <button class="quiz-option" onclick="checkQuiz('develop_l4_q3', 3)">D) Water freezing inside the chiller</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Puddle Fluid Dynamics & Nozzle Technology Mastery Certificate</h4>
            <p>Conferred for mastery of Level 4 (Academic Level 4 • Undergraduate (Freshman–Sophomore)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdev4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: NEGATIVE TONE DEVELOPMENT (NTD) WITH ORGANIC SOLVENTS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Advanced Undergraduate (Junior–Senior)</div>
            <div class="level-title">Negative Tone Development (NTD) with Organic Solvents</div>
            <div class="level-subtitle">Master the chemical polarity inversion paradigm: nBA organic solvent developers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>The NTD Polarity Inversion Paradigm</h3>
                <p>Optical scanners are exceptionally good at imaging small bright lines on a dark background, but struggle with small dark holes on a bright background due to destructive interference and flare.</p>
                <p>Negative Tone Development (NTD) revolutionized contact hole and trench patterning. Instead of aqueous alkaline TMAH, NTD uses an organic solvent—predominantly n-butyl acetate (nBA). In NTD, unexposed hydrophobic polymer dissolves in the solvent, while highly exposed, deprotected hydrophilic polymer is insoluble and remains!</p>
                <ul>
                    <li><strong>Organic Solvent Developer:</strong> Pure n-butyl acetate (nBA, non-aqueous).</li><li><strong>Polarity Inversion:</strong> Developing positive CAR resist with an organic solvent yields negative-tone images.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Solubility Inversion: } \text{Deprotected Carboxylic Acid (Polar)} \xrightarrow{\text{nBA Solvent}} \text{Insoluble (Remains)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Optical Contrast Boost for Contact Vias & Trenches</h3>
                <p>By using NTD, an engineer prints a tiny contact hole by exposing an opaque dark spot on a bright field mask, or prints narrow trenches by exposing bright bars. This exploits bright-field optical interference, where aerial image contrast is dramatically higher.</p>
                <p>In 193nm immersion lithography, positive-tone development (PTD) hits an insurmountable wall for contact holes below 45 nm. With NTD, identical immersion scanners comfortably print 32 nm contact holes with wide process windows, extending ArFi life by multiple nodes.</p>
                <ul>
                    <li><strong>NILS Enhancement:</strong> Boosting Normalized Image Log-Slope by $&gt; 40\%$ for contact holes.</li><li><strong>Wide Process Window:</strong> Doubling depth of focus ($DOF$) for dense trench and via arrays.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{NILS}_{\text{NTD}} \gg \text{NILS}_{\text{PTD}} \quad (\text{For Holes \& Trenches at Same Pitch})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Solvent Swelling & Nano-Porous Dissolution</h3>
                <p>Unlike aqueous TMAH (which dissolves polymer via surface deprotonation without swelling), organic solvents can penetrate into polymer resin, causing the cross-linked matrix to swell before dissolving.</p>
                <p>Swelling in NTD causes line edge distortion and bridging if not strictly controlled. Modern NTD formulations tune polymer molecular weight distribution and select branched acetate solvent blends to enforce surface-reaction dissolution without bulk solvent swelling.</p>
                <ul>
                    <li><strong>Polymer Swelling Ratio:</strong> Volume expansion caused by solvent penetration into polymer coils.</li><li><strong>Solvent Rinsing:</strong> Specialized organic rinse fluids (e.g. 4-methyl-2-pentanol) replacing DI water.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Flory-Huggins Interaction Parameter: } \chi = \frac{V_{\text{solv}}}{k_B T}(\delta_{\text{polymer}} - \delta_{\text{solvent}})^2 > \chi_{\text{crit}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Positive Tone (PTD) vs Negative Tone (NTD) Solver</div>
            <div class="lab-subtitle">Compare optical NILS contrast, depth of focus, and contact hole printing limits between aqueous TMAH (PTD) and organic nBA (NTD).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Development Chemistry Tone</span><span class="ctrl-val" id="dev_tone_l5_val">Negative Tone Development (NTD - nBA)</span></div>
                    <input type="range" class="ctrl-slider" id="dev_tone_l5" min="0" max="100" step="1" value="Negative Tone Development (NTD - nBA)" oninput="document.getElementById('dev_tone_l5_val').innerText = this.value + ''; updateLab_develop_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Contact Hole CD (nm)</span><span class="ctrl-val" id="dev_target_cd_l5_val">36</span></div>
                    <input type="range" class="ctrl-slider" id="dev_target_cd_l5" min="28" max="60" step="2" value="36" oninput="document.getElementById('dev_target_cd_l5_val').innerText = this.value + ''; updateLab_develop_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Immersion Scanner NA</span><span class="ctrl-val" id="dev_na_val_l5_val">1.35</span></div>
                    <input type="range" class="ctrl-slider" id="dev_na_val_l5" min="1.1" max="1.35" step="0.05" value="1.35" oninput="document.getElementById('dev_na_val_l5_val').innerText = this.value + ''; updateLab_develop_5();">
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
                <div class="ro-label">Image Slope (NILS)</div>
                <div class="ro-val" id="dev_nils_l5">2.84 (High Contrast)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Usable Process DOF</div>
                <div class="ro-val" id="dev_dof_l5">135 nm (High Yield)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l5_q1">
            <div class="quiz-q-text">What chemical solvent is primarily used as the developer in Negative Tone Development (NTD)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l5_q1', 0)">A) Organic solvents like n-butyl acetate (nBA)</button>                <button class="quiz-option" onclick="checkQuiz('develop_l5_q1', 1)">B) Aqueous 2.38% TMAH solution</button>                <button class="quiz-option" onclick="checkQuiz('develop_l5_q1', 2)">C) Concentrated sulfuric acid</button>                <button class="quiz-option" onclick="checkQuiz('develop_l5_q1', 3)">D) Liquid nitrogen</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l5_q2">
            <div class="quiz-q-text">Why does Negative Tone Development (NTD) produce superior resolution for contact holes compared to Positive Tone Development (PTD)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l5_q2', 0)">A) It utilizes bright-field optical illumination masks, where aerial image contrast and NILS are substantially higher for dark contact hole pads</button>                <button class="quiz-option" onclick="checkQuiz('develop_l5_q2', 1)">B) NTD turns photoresist into pure diamond</button>                <button class="quiz-option" onclick="checkQuiz('develop_l5_q2', 2)">C) NTD eliminates the need for scanners</button>                <button class="quiz-option" onclick="checkQuiz('develop_l5_q2', 3)">D) Organic solvents dissolve silicon directly</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l5_q3">
            <div class="quiz-q-text">What major chemical challenge must be mitigated when using organic solvent developers in NTD?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l5_q3', 0)">A) Polymer matrix solvent swelling that can distort line edge roughness and cause feature bridging</button>                <button class="quiz-option" onclick="checkQuiz('develop_l5_q3', 1)">B) Developer freezing at fab room temperature</button>                <button class="quiz-option" onclick="checkQuiz('develop_l5_q3', 2)">C) The wafer evaporating into steam</button>                <button class="quiz-option" onclick="checkQuiz('develop_l5_q3', 3)">D) The cleanroom air turning into pure chlorine</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Negative Tone Development (NTD) with Organic Solvents Mastery Certificate</h4>
            <p>Conferred for mastery of Level 5 (Academic Level 5 • Advanced Undergraduate (Junior–Senior)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdev5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: CAPILLARY PATTERN COLLAPSE & SUPERCRITICAL CO2 DRYING -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Master of Science (M.S.) & Graduate</div>
            <div class="level-title">Capillary Pattern Collapse & Supercritical CO2 Drying</div>
            <div class="level-subtitle">Formulate Laplace pressure mechanics, surfactant rinses, and zero-meniscus supercritical extraction.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Laplace Capillary Force Collapse Mechanics</h3>
                <p>When developing sub-15nm line gratings with aspect ratios ($AR = H/W &gt; 3:1$), the primary yield-killer during DI water spin-drying is capillary pattern collapse.</p>
                <p>As the rinse liquid evaporates between two adjacent lines, the water surface forms a curved concave meniscus. Surface tension ($\gamma_L = 72.8\,\text{mN/m}$ for water) creates a massive negative Laplace pressure differential ($\Delta P$) pulling the walls toward each other.</p>
                <ul>
                    <li><strong>Laplace Pressure:</strong> $\Delta P = \frac{2\gamma_L \cos\theta}{D}$ (generating megapascals of inward force).</li><li><strong>Elastic Beam Deflection:</strong> If bending force exceeds beam stiffness, adjacent lines snap together permanently.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{bending}} = \frac{3\gamma_L \cos\theta \cdot H^2}{W \cdot D^2} \le \sigma_{\text{yield}} \quad (\sigma_{\text{yield}} \approx 20-40\,\text{MPa for CAR})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Surfactant & Chemical Rinse Treatments</h3>
                <p>The simplest way to reduce Laplace capillary force without modifying tool hardware is adding specialized surfactant rinse solutions immediately following the DI water wash.</p>
                <p>By applying chemical rinse agents that reduce surface tension from $72.8\,\text{mN/m}$ down to $&lt; 25\,\text{mN/m}$, the capillary collapse pressure is slashed by nearly $70\%$. Surfactants also modify the contact angle $\theta$ closer to $90^\circ$ ($\cos\theta \to 0$), flattening the liquid meniscus.</p>
                <ul>
                    <li><strong>Surface Tension Reduction:</strong> Lowering liquid-vapor interfacial tension ($\gamma_{LV}$).</li><li><strong>Contact Angle Tuning:</strong> Forcing $\theta \to 90^\circ$ so meniscus curvature vanishes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lim_{\theta \to 90^\circ} \Delta P = \lim_{\theta \to 90^\circ} \frac{2\gamma_L \cos\theta}{D} = 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Supercritical Carbon Dioxide ($scCO_2$) Drying</h3>
                <p>For ultra-dense high-aspect-ratio structures ($AR &gt; 5:1$), liquid rinses fail regardless of surfactants. The ultimate physical solution is Supercritical Carbon Dioxide ($scCO_2$) drying.</p>
                <p>The wet wafer is sealed inside a high-pressure chamber. Liquid $CO_2$ replaces the rinse solvent. The chamber is then heated past the carbon dioxide thermodynamic critical point ($T_c = 31.1^\circ\text{C}, P_c = 73.8\,\text{bar}$). In the supercritical phase, the boundary between liquid and gas ceases to exist—surface tension is identically zero!</p>
                <ul>
                    <li><strong>Thermodynamic Critical Point:</strong> State where liquid and gas phases merge into a single fluid.</li><li><strong>Zero Surface Tension:</strong> $\gamma = 0$ completely eradicates capillary collapse forces.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Critical Conditions: } T_c = 31.1^\circ\text{C}, \, P_c = 73.8\,\text{bar} \implies \gamma_{LG} \equiv 0$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Supercritical vs Surfactant Capillary Collapse Solver</div>
            <div class="lab-subtitle">Calculate Laplace capillary bending stress and line collapse survival comparing pure water, surfactant rinse, and supercritical CO2.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Drying Fluid Technology</span><span class="ctrl-val" id="dev_rinse_tech_l6_val">Pure Deionized Water (gamma = 72.8)</span></div>
                    <input type="range" class="ctrl-slider" id="dev_rinse_tech_l6" min="0" max="100" step="1" value="Pure Deionized Water (gamma = 72.8)" oninput="document.getElementById('dev_rinse_tech_l6_val').innerText = this.value + ''; updateLab_develop_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Line Aspect Ratio (H / W)</span><span class="ctrl-val" id="dev_aspect_l6_val">4.2</span></div>
                    <input type="range" class="ctrl-slider" id="dev_aspect_l6" min="2.0" max="6.0" step="0.2" value="4.2" oninput="document.getElementById('dev_aspect_l6_val').innerText = this.value + ''; updateLab_develop_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Line Pitch Space D (nm)</span><span class="ctrl-val" id="dev_space_l6_val">14</span></div>
                    <input type="range" class="ctrl-slider" id="dev_space_l6" min="10" max="30" step="2" value="14" oninput="document.getElementById('dev_space_l6_val').innerText = this.value + ''; updateLab_develop_6();">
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
                <div class="ro-label">Bending Stress on Lines</div>
                <div class="ro-val" id="dev_stress_l6">48.2 MPa (FATAL COLLAPSE)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Pattern Survival Status</div>
                <div class="ro-val" id="dev_coll_status_l6">COLLAPSED (Capillary Adhesion)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l6_q1">
            <div class="quiz-q-text">What fundamental physical parameter of a drying rinse liquid drives pattern collapse in high-aspect-ratio photoresist lines?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l6_q1', 0)">A) Liquid-vapor surface tension (γ), which creates a negative Laplace pressure differential across the meniscus between lines</button>                <button class="quiz-option" onclick="checkQuiz('develop_l6_q1', 1)">B) The optical refractive index of the liquid</button>                <button class="quiz-option" onclick="checkQuiz('develop_l6_q1', 2)">C) The electrical resistance of the wafer</button>                <button class="quiz-option" onclick="checkQuiz('develop_l6_q1', 3)">D) The speed of sound in water</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l6_q2">
            <div class="quiz-q-text">How does Supercritical CO2 (scCO2) drying completely prevent pattern collapse?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l6_q2', 0)">A) By operating above the thermodynamic critical point (31.1°C, 73.8 bar), the liquid-gas phase boundary vanishes and surface tension drops identically to zero</button>                <button class="quiz-option" onclick="checkQuiz('develop_l6_q2', 1)">B) By freezing the photoresist into ice</button>                <button class="quiz-option" onclick="checkQuiz('develop_l6_q2', 2)">C) By melting the wafer into a flat sheet</button>                <button class="quiz-option" onclick="checkQuiz('develop_l6_q2', 3)">D) By pulling a vacuum with mechanical pumps</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l6_q3">
            <div class="quiz-q-text">What is the primary operational advantage of chemical surfactant rinses over standard DI water in high-volume production tracks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l6_q3', 0)">A) Surfactants lower liquid surface tension from 72.8 mN/m to under 25 mN/m, slashing capillary collapse pressure by over 65%</button>                <button class="quiz-option" onclick="checkQuiz('develop_l6_q3', 1)">B) Surfactants make wafers smell pleasant</button>                <button class="quiz-option" onclick="checkQuiz('develop_l6_q3', 2)">C) Surfactants eliminate the need for plasma etch</button>                <button class="quiz-option" onclick="checkQuiz('develop_l6_q3', 3)">D) Surfactants convert photoresist into pure copper</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Capillary Pattern Collapse & Supercritical CO2 Drying Mastery Certificate</h4>
            <p>Conferred for mastery of Level 6 (Academic Level 6 • Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdev6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: FRONTIER DRY DEVELOPMENT & EUV METAL OXIDE ETCHING -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Ph.D., Research Scientist & Technical Fellow</div>
            <div class="level-title">Frontier Dry Development & EUV Metal Oxide Etching</div>
            <div class="level-subtitle">Architect 100% all-dry vapor development: plasma selective volatilization and sub-10nm pitch line release.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Dry Development: Eliminating Liquids Entirely</h3>
                <p>At sub-2nm nodes and pitches below 16 nm, even surfactant rinses fail to prevent pattern collapse. The industry has reached the absolute physical limit of wet chemistry. Dry Development replaces wet chemicals with vacuum plasma or thermal gas-phase etching.</p>
                <p>In dry development, the exposed wafer is placed directly into a low-damage vacuum chamber. Reactive gases (e.g. halogenated vapors or mild downstream radical plasmas) selectively react with unexposed resist, converting it into volatile gas molecules that are pumped away, leaving pristine dry patterns.</p>
                <ul>
                    <li><strong>All-Dry Patterning Flow:</strong> Dry CVD resist $\rightarrow$ EUV exposure $\rightarrow$ Dry develop plasma (zero liquids).</li><li><strong>Zero Meniscus ($\gamma = 0$):</strong> Eradicating all capillary forces, unlocking aspect ratios $&gt; 4:1$ at sub-10nm pitch.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{All-Dry Yield Advantage: } \Delta P_{\text{Laplace}} \equiv 0 \implies AR_{\text{max}} \to \text{Limited only by beam elasticity}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Selective Plasma Volatilization of EUV Metal Oxide Resists</h3>
                <p>For EUV tin-oxide ($SnO_x$) nanoparticle resists, dry development exploits the massive chemical reactivity difference between unexposed organotin monomers and exposed cross-linked $Sn-O-Sn$ networks.</p>
                <p>Exposure to mild hydrogen/methane or halogen plasma ($CH_4 / H_2 / BCl_3$) converts unexposed alkyl ligands into volatile organometallic vapors (e.g. $Sn(CH_3)_4\uparrow, SnCl_4\uparrow$). The cross-linked oxide network remains completely impervious to the etch chemistry, delivering selectivity exceeding 50:1.</p>
                <ul>
                    <li><strong>Volatile Reaction:</strong> $\text{Unexposed Sn-C} + H^* \rightarrow Sn(CH_3)_4\uparrow$ (pumped away as gas).</li><li><strong>Etch Selectivity:</strong> $\frac{\text{Etch Rate (Unexposed)}}{\text{Etch Rate (Exposed)}} &gt; 50:1$ without swelling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Selectivity } S_{\text{dry}} = \frac{R_{\text{unexp, dry}}}{R_{\text{exp, dry}}} > 50:1 \quad (\text{Selectivity via Chemical Volatilization})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Sub-10nm Stochastic Scumming & Pitch Division Integration</h3>
                <p>In wet development, stochastic micro-bridges (nanometer bridges between adjacent lines caused by photon shot noise) are glued together by capillary forces. In dry development, directional plasma ions sputter and clean these stochastic bridges in-situ.</p>
                <p>Furthermore, dry development integrates seamlessly with downstream Atomic Layer Etching (ALE). By maintaining the wafer inside an unbroken vacuum cluster (Dry Develop $\rightarrow$ In-Situ Metrology $\rightarrow$ ALE Hardmask Etch), surface oxidation and environmental moisture contamination are eliminated.</p>
                <ul>
                    <li><strong>In-Situ Stochastic Trimming:</strong> Anisotropic plasma clearing stochastic micro-bridges.</li><li><strong>Integrated Vacuum Cluster:</strong> Zero atmospheric break between develop and substrate pattern transfer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Defect Density Reduction: } D_0^{\text{dry}} \le \frac{1}{10} \cdot D_0^{\text{wet}} \quad (\text{At Pitch } \le 18\,\text{nm})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Dry Develop Plasma Selectivity & CD Control Solver</div>
            <div class="lab-subtitle">Simulate vapor dry develop gas flow, etch selectivity, and line edge roughness comparing wet TMAH vs vacuum dry plasma.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Development Technology</span><span class="ctrl-val" id="dev_proc_type_l7_val">Dry Vacuum Plasma (All-Dry Flow)</span></div>
                    <input type="range" class="ctrl-slider" id="dev_proc_type_l7" min="0" max="100" step="1" value="Dry Vacuum Plasma (All-Dry Flow)" oninput="document.getElementById('dev_proc_type_l7_val').innerText = this.value + ''; updateLab_develop_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dry Etch Chemistry</span><span class="ctrl-val" id="dev_gas_chem_l7_val">BCl3 / H2 Radical Plasma</span></div>
                    <input type="range" class="ctrl-slider" id="dev_gas_chem_l7" min="0" max="100" step="1" value="BCl3 / H2 Radical Plasma" oninput="document.getElementById('dev_gas_chem_l7_val').innerText = this.value + ''; updateLab_develop_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Etch Duration (s)</span><span class="ctrl-val" id="dev_time_l7_val">25</span></div>
                    <input type="range" class="ctrl-slider" id="dev_time_l7" min="10" max="60" step="5" value="25" oninput="document.getElementById('dev_time_l7_val').innerText = this.value + ''; updateLab_develop_7();">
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
                <div class="ro-label">Capillary Pattern Collapse Risk</div>
                <div class="ro-val" id="dev_cap_coll_l7">ABSOLUTE ZERO (Zero Meniscus / No Liquids)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Post-Develop LWR</div>
                <div class="ro-val" id="dev_lwr_out_l7">1.08 nm (Sub-2nm Logic Spec Pass)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l7_q1">
            <div class="quiz-q-text">What fundamental physical vulnerability of wet development is completely eliminated by dry development technology?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l7_q1', 0)">A) Capillary pattern collapse caused by liquid meniscus surface tension during rinse and dry</button>                <button class="quiz-option" onclick="checkQuiz('develop_l7_q1', 1)">B) The cost of electricity in the cleanroom</button>                <button class="quiz-option" onclick="checkQuiz('develop_l7_q1', 2)">C) The need for silicon wafers</button>                <button class="quiz-option" onclick="checkQuiz('develop_l7_q1', 3)">D) The thermal expansion of copper wires</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l7_q2">
            <div class="quiz-q-text">How does dry development selectively remove unexposed metal oxide (SnOx) resist while preserving exposed regions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l7_q2', 0)">A) Mild halogen or hydrogen plasma selectively reacts with unexposed organotin monomers to form volatile gases (SnCl4, Sn(CH3)4) while leaving cross-linked oxide intact</button>                <button class="quiz-option" onclick="checkQuiz('develop_l7_q2', 1)">B) By heating the wafer to 2000°C</button>                <button class="quiz-option" onclick="checkQuiz('develop_l7_q2', 2)">C) By scrubbing the wafer with a mechanical diamond brush</button>                <button class="quiz-option" onclick="checkQuiz('develop_l7_q2', 3)">D) By dissolving the wafer in concentrated liquid acid</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-develop_l7_q3">
            <div class="quiz-q-text">What major integration benefit is unlocked by combining all-dry resist deposition and dry development on a single cluster tool?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('develop_l7_q3', 0)">A) Unbroken vacuum processing from resist deposition to develop and Atomic Layer Etching (ALE), preventing atmospheric moisture and particle contamination</button>                <button class="quiz-option" onclick="checkQuiz('develop_l7_q3', 1)">B) Wafers become completely flexible like plastic wrap</button>                <button class="quiz-option" onclick="checkQuiz('develop_l7_q3', 2)">C) Chips run without generating any heat</button>                <button class="quiz-option" onclick="checkQuiz('develop_l7_q3', 3)">D) Transistors become invisible to optical microscopes</button>
            </div>
            <div class="quiz-explanation" id="exp-develop_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Frontier Dry Development & EUV Metal Oxide Etching Mastery Certificate</h4>
            <p>Conferred for mastery of Level 7 (Academic Level 7 • Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdev7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Wet Chemical Dissolution & Nano-Scale Fluidics</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-DEV-L1-00000000-VERIFIED</div>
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
    "develop_l1_q1": {
        "correct": 0,
        "exp": "The developer solution selectively dissolves the chemically deprotected regions of the photoresist, converting the latent chemical image into physical 3D relief structures."
    },
    "develop_l1_q2": {
        "correct": 0,
        "exp": "Stationary puddle development minimizes hydrodynamic shear stress on high-aspect-ratio resist lines, preventing pattern collapse and damage during dissolution."
    },
    "develop_l1_q3": {
        "correct": 0,
        "exp": "DI water rinsing rapidly quenches developer alkalinity, stopping the dissolution process abruptly and flushing out dissolved polymer residues."
    },
    "develop_l2_q1": {
        "correct": 0,
        "exp": "Alkali metal ions ($Na^+, K^+$) are fatal contaminants in silicon fabs, diffusing through gate oxides and causing threshold voltage drift; organic quaternary ammonium TMAH eliminates this hazard."
    },
    "develop_l2_q2": {
        "correct": 0,
        "exp": "Dark erosion (unexposed film thickness loss) is the finite dissolution rate ($R_{\\min}$) of unexposed resist; excessive dark loss reduces remaining mask height during subsequent etch."
    },
    "develop_l2_q3": {
        "correct": 0,
        "exp": "Atmospheric $CO_2$ dissolves in alkaline water to form bicarbonate, neutralizing hydroxide ($OH^-$) ions and shifting developer normality, causing incomplete feature clearing unless tanks are nitrogen-blanketed."
    },
    "develop_l3_q1": {
        "correct": 0,
        "exp": "The exponent $n$ represents the dissolution selectivity parameter; higher values of $n$ produce a much steeper dissolution threshold, directly boosting resist contrast $\\gamma$."
    },
    "develop_l3_q2": {
        "correct": 0,
        "exp": "Dissolved byproducts create a localized chemical diffusion barrier at the interface; this slows down dissolution in narrow features, leading to pattern-dependent clearing times (micro-loading)."
    },
    "develop_l3_q3": {
        "correct": 0,
        "exp": "High contrast ($\\gamma$) means a subtle change in optical dose creates orders of magnitude change in dissolution velocity; the transition zone is compressed, enforcing vertical $90^\\circ$ sidewalls."
    },
    "develop_l4_q1": {
        "correct": 0,
        "exp": "High surface tension creates capillary entry barriers that trap microscopic air bubbles in narrow features; non-ionic surfactants lower surface tension to $< 35\\,\\text{mN/m}$, ensuring complete liquid filling."
    },
    "develop_l4_q2": {
        "correct": 0,
        "exp": "Linear multi-orifice nozzles lay down a fluid puddle at near-zero impact velocity across the entire wafer in seconds, eliminating center impact craters and shear-induced line damage."
    },
    "develop_l4_q3": {
        "correct": 0,
        "exp": "Scumming refers to un-dissolved polymer residues in cleared feature floors caused by local developer saturation, incomplete deprotection, or airborne amine contamination."
    },
    "develop_l5_q1": {
        "correct": 0,
        "exp": "NTD employs organic solvents such as n-butyl acetate (nBA); unexposed non-polar polymers dissolve readily in nBA, while photodeprotected polar carboxylic acids are insoluble."
    },
    "develop_l5_q2": {
        "correct": 0,
        "exp": "In optics, printing an isolated dark spot on a bright field delivers significantly steeper image log-slope (NILS) than printing an isolated bright hole on a dark background, boosting process margin."
    },
    "develop_l5_q3": {
        "correct": 0,
        "exp": "Organic solvents can diffuse into the polymer network before dissolving it, causing swelling-induced pattern distortion; formulators optimize solvent interaction parameters ($\\chi$) to prevent swelling."
    },
    "develop_l6_q1": {
        "correct": 0,
        "exp": "Evaporating liquid forms a curved meniscus between lines; surface tension ($\\gamma_L$) generates a negative pressure differential ($\\Delta P = 2\\gamma_L \\cos\theta / D$) that pulls compliant lines together until they buckle."
    },
    "develop_l6_q2": {
        "correct": 0,
        "exp": "In the supercritical state, liquid and gas become indistinguishable, eliminating the phase interface ($\\gamma \\equiv 0$); without a meniscus, capillary collapse forces are mathematically zero."
    },
    "develop_l6_q3": {
        "correct": 0,
        "exp": "Surfactant rinses lower surface tension by nearly $3\times$, providing a cost-effective inline solution to prevent capillary collapse on existing wet development tracks without high-pressure chambers."
    },
    "develop_l7_q1": {
        "correct": 0,
        "exp": "Dry development operates entirely in the gas/vapor phase under vacuum; with no liquid-vapor meniscus ($\\gamma_L = 0$), Laplace capillary collapse forces are eradicated."
    },
    "develop_l7_q2": {
        "correct": 0,
        "exp": "Plasma radicals volatilize unexposed organotin ligands into gaseous species ($SnCl_4, SnH_4$) that pump away, while cross-linked $Sn-O-Sn$ networks exhibit high etch resistance."
    },
    "develop_l7_q3": {
        "correct": 0,
        "exp": "Eliminating atmospheric breaks prevents airborne amine poisoning, moisture absorption, and surface oxidation, maintaining pristine atomic interfaces into subsequent etch steps."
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
        "title": "Washing the Hidden Picture Mastery Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation."
    },
    "2": {
        "title": "TMAH 2.38% Chemistry & Aqueous Development Mastery Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation."
    },
    "3": {
        "title": "The Mack Dissolution Model & Contrast Curves Mastery Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation."
    },
    "4": {
        "title": "Puddle Fluid Dynamics & Nozzle Technology Mastery Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of Level 4 (Academic Level 4 \u2022 Undergraduate (Freshman\u2013Sophomore)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "5": {
        "title": "Negative Tone Development (NTD) with Organic Solvents Mastery Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of Level 5 (Academic Level 5 \u2022 Advanced Undergraduate (Junior\u2013Senior)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "6": {
        "title": "Capillary Pattern Collapse & Supercritical CO2 Drying Mastery Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for mastery of Level 6 (Academic Level 6 \u2022 Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation."
    },
    "7": {
        "title": "Frontier Dry Development & EUV Metal Oxide Etching Mastery Certificate",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred for mastery of Level 7 (Academic Level 7 \u2022 Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsdev' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-DEV-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_develop_1() {

                        const t = parseFloat(document.getElementById('dev_time_l1').value);
                        const T = parseFloat(document.getElementById('dev_temp_l1').value);
                        
                        // Clearance percentage
                        let clear_pct = Math.min(100, Math.round((t / 35.0) * 100));
                        let unexp_loss = (0.3 + (t / 60.0) * 0.7 * (1 + (T - 21.0) * 0.15)).toFixed(1);
                        
                        let st = clear_pct + '% Fully Cleared';
                        if (clear_pct < 100) st = clear_pct + '% (UNDER-DEVELOPED: Scum in Trenches)';
                        
                        document.getElementById('dev_trench_l1').textContent = st;
                        document.getElementById('dev_unexp_l1').textContent = unexp_loss + ' nm (Dark Loss)';
                    
}
function updateLab_develop_2() {

                        const norm = parseFloat(document.getElementById('dev_norm_l2').value);
                        const T = parseFloat(document.getElementById('dev_temp_l2').value);
                        
                        // Selectivity peaks near 0.26N at 23C
                        const r_max = 120 * (norm / 0.26) * Math.exp((T - 23)/12);
                        const r_min = 0.04 * Math.pow(norm / 0.26, 3) * Math.exp((T - 23)/8);
                        const sel = Math.round(r_max / r_min);
                        const loss = (r_min * 60).toFixed(1);
                        
                        let st = sel + ' : 1 (Excellent)';
                        if (sel < 800) st = sel + ' : 1 (WARNING: Low Selectivity)';
                        document.getElementById('dev_select_l2').textContent = st;
                        document.getElementById('dev_dark_loss_l2').textContent = loss + ' nm (Dark Erosion)';
                    
}
function updateLab_develop_3() {

                        const rmax = parseFloat(document.getElementById('dev_rmax_l3').value);
                        const rmin = parseFloat(document.getElementById('dev_rmin_l3').value);
                        const n = parseFloat(document.getElementById('dev_exp_n_l3').value);
                        
                        // Clearance time for 60nm film
                        const t_clear = (60.0 / rmax).toFixed(2);
                        // Contrast scales with n * log10(rmax / rmin)
                        const gamma = (n * 0.55 * Math.log10(rmax / rmin) / 2.0).toFixed(1);
                        document.getElementById('dev_cleartime_l3').textContent = t_clear + ' seconds';
                        document.getElementById('dev_gamma_l3').textContent = 'gamma = ' + gamma + ' (High Contrast)';
                    
}
function updateLab_develop_4() {

                        const gamma = parseFloat(document.getElementById('dev_surf_tens_l4').value);
                        const cd = parseFloat(document.getElementById('dev_hole_cd_l4').value);
                        const theta = parseFloat(document.getElementById('dev_contact_ang_l4').value);
                        
                        const theta_rad = theta * Math.PI / 180.0;
                        const r = (cd * 0.5) * 1e-9;
                        // Pressure in MPa = (2 * gamma * 1e-3 * cos(theta)) / r * 1e-6
                        const p_entry = (2 * (gamma * 1e-3) * Math.cos(theta_rad) / r / 1e6).toFixed(2);
                        
                        let st = 'COMPLETE WETTING (Zero Trapped Bubbles)';
                        if (gamma > 55 && theta > 70) {
                            st = 'CRITICAL: Dewetting / Trapped Air Bubble Defect!';
                        } else if (gamma > 45) {
                            st = 'MARGINAL WETTING: Potential Scumming Risk';
                        }
                        document.getElementById('dev_entry_p_l4').textContent = '+' + p_entry + ' MPa';
                        document.getElementById('dev_wet_state_l4').textContent = st;
                    
}
function updateLab_develop_5() {

                        const tone = document.getElementById('dev_tone_l5').value;
                        const cd = parseFloat(document.getElementById('dev_target_cd_l5').value);
                        const na = parseFloat(document.getElementById('dev_na_val_l5').value);
                        
                        let nils = 2.84;
                        let dof = 135;
                        if (tone.includes('PTD')) {
                            // PTD struggles with contact holes
                            nils = (1.45 + (cd - 36) * 0.04).toFixed(2);
                            dof = Math.max(20, Math.round(50 + (cd - 36) * 4));
                        } else {
                            // NTD excels
                            nils = (2.65 + (cd - 36) * 0.02).toFixed(2);
                            dof = Math.round(130 + (cd - 36) * 2);
                        }
                        
                        let st = dof + ' nm DOF';
                        if (dof < 70) st = dof + ' nm (UNSTABLE: High Bridge Defect Risk)';
                        document.getElementById('dev_nils_l5').textContent = nils + ' NILS';
                        document.getElementById('dev_dof_l5').textContent = st;
                    
}
function updateLab_develop_6() {

                        const tech = document.getElementById('dev_rinse_tech_l6').value;
                        const ar = parseFloat(document.getElementById('dev_aspect_l6').value);
                        const d = parseFloat(document.getElementById('dev_space_l6').value);
                        
                        let gamma = 72.8;
                        if (tech.includes('Surfactant')) gamma = 24.0;
                        if (tech.includes('Supercritical')) gamma = 0.0;
                        
                        // Approximate bending stress in MPa: stress ~ 3 * gamma * ar^2 / d
                        const stress = (3 * gamma * (ar * ar) / d / 5.0).toFixed(1);
                        let st = 'PATTERN INTACT (100% Survival)';
                        if (parseFloat(stress) > 30.0) {
                            st = 'COLLAPSED (Capillary Bending Failure)';
                        } else if (parseFloat(stress) > 18.0) {
                            st = 'MARGINAL (Micro-bridging Defect Risk)';
                        }
                        document.getElementById('dev_stress_l6').textContent = stress + ' MPa Stress';
                        document.getElementById('dev_coll_status_l6').textContent = st;
                    
}
function updateLab_develop_7() {

                        const proc = document.getElementById('dev_proc_type_l7').value;
                        const gas = document.getElementById('dev_gas_chem_l7').value;
                        const t = parseFloat(document.getElementById('dev_time_l7').value);
                        
                        let coll = 'ABSOLUTE ZERO (Zero Meniscus / No Liquids)';
                        let lwr = 1.08;
                        if (proc.includes('Wet PTD')) {
                            coll = 'HIGH RISK: Severe Capillary Collapse at Sub-20nm Pitch';
                            lwr = 2.45;
                        } else if (proc.includes('Wet NTD')) {
                            coll = 'MODERATE RISK: Solvent Swelling / Collapse';
                            lwr = 1.65;
                        } else {
                            coll = 'ABSOLUTE ZERO (Zero Meniscus / No Liquids)';
                            lwr = (1.00 + (t / 60.0) * 0.25).toFixed(2);
                        }
                        document.getElementById('dev_cap_coll_l7').textContent = coll;
                        document.getElementById('dev_lwr_out_l7').textContent = lwr + ' nm LWR';
                    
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
    updateLab_develop_1();
    updateLab_develop_2();
    updateLab_develop_3();
    updateLab_develop_4();
    updateLab_develop_5();
    updateLab_develop_6();
    updateLab_develop_7();
    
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
