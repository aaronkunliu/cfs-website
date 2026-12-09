<?php
// CFS Etch
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Etch | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Etch: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The master science and plasma process engineering of semiconductor etching: Inductively Coupled Plasma (ICP-RIE), fluorocarbon sidewall passivation, Aspect Ratio Dependent Etching (ARDE), in-situ Optical Emission Spectroscopy (OES) endpointing, sub-zero cryogenic etching, and self-limiting Atomic Layer Etching (ALE).">
    <link rel="canonical" href="https://www.chipfoundryservices.com/etch.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Etch | CFS Masterclasses">
    <meta property="og:description" content="The master science and plasma process engineering of semiconductor etching: Inductively Coupled Plasma (ICP-RIE), fluorocarbon sidewall passivation, Aspect Ratio Dependent Etching (ARDE), in-situ Optical Emission Spectroscopy (OES) endpointing, sub-zero cryogenic etching, and self-limiting Atomic Layer Etching (ALE).">
    <meta property="og:url" content="https://www.chipfoundryservices.com/etch.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/etch.php" style="color: #76b900; font-weight: 700;">Etch <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Reactive Ion Plasma & Anisotropic Profile Engineering to Cryogenic Deep Etch & Atomic Layer Removal
    </div>
    <h1>Etch</h1>
    <p>The master science and plasma process engineering of semiconductor etching: Inductively Coupled Plasma (ICP-RIE), fluorocarbon sidewall passivation, Aspect Ratio Dependent Etching (ARDE), in-situ Optical Emission Spectroscopy (OES) endpointing, sub-zero cryogenic etching, and self-limiting Atomic Layer Etching (ALE).</p>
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

<!-- LEVEL 1: CARVING MICROSCOPIC CANYONS -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Carving Microscopic Canyons</div>
            <div class="level-subtitle">Discover how plasma gas lasers carve sharp vertical trenches into silicon.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>What is Etching?</h3>
                <p>After the photoresist has been developed, our circuit pattern is like a stencil lying on top of the silicon wafer. But the circuit isn't carved into the chip yet!</p>
                <p>Etching is the process of carving away the exposed material. The hardened photoresist acts like a protective umbrella, shielding the parts we want to keep while reactive chemicals eat away the unprotected valleys.</p>
                <ul>
                    <li><strong>Etching:</strong> Carving permanent geometric trenches and holes into underlying silicon or metal.</li><li><strong>Masking Shield:</strong> Photoresist or hardmask layers blocking the chemical attack.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Etch Depth } d = \text{Etch Rate } (R) \times \text{Etch Time } (t)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Wet Acid Baths vs Glowing Dry Plasma</h3>
                <p>In early chipmaking, wafers were dipped in tubs of warm acid (wet etching). But liquids slosh sideways underneath the mask, eating away walls like water hollowing out a riverbank!</p>
                <p>Modern fabs use dry plasma etching. Inside a metal vacuum chamber, high-frequency electricity ignites gas into a glowing purple plasma, shooting energetic ions straight down like millions of microscopic darts!</p>
                <ul>
                    <li><strong>Wet Etch:</strong> Liquid chemicals eating in all directions (isotropic).</li><li><strong>Dry Plasma Etch:</strong> Energetic gas ions shooting straight down (anisotropic).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Selectivity } S = \frac{R_{\text{target}}}{R_{\text{mask}}} \ge 20:1$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Straight Down: Anisotropy</h3>
                <p>Imagine digging a hole in dry beach sand: the walls crumble and cave in. But computer chips need walls that stand 100% straight and vertical, like the walls of a skyscraper.</p>
                <p>Dry etching combines chemical etching (gases that eat atoms) with physical ion bombardment (heavy ions hammering straight down). This unique combo carves perfectly vertical canyons without eating sideways!</p>
                <ul>
                    <li><strong>Anisotropy ($A$):</strong> Carving purely downward without lateral undercut ($A = 1.0$).</li><li><strong>Undercut:</strong> Unwanted sideways erosion underneath the protective mask edges.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Anisotropy } A = 1 - \frac{R_{\text{lateral}}}{R_{\text{vertical}}} \quad (A = 1.0 \text{ is Perfectly Vertical})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Wet vs Dry Anisotropic Profile Simulator</div>
            <div class="lab-subtitle">Adjust directional ion energy to observe the transition from isotropic bowl undercutting to perfectly anisotropic vertical etching.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RF Bias Power (Watts)</span><span class="ctrl-val" id="etc_bias_pwr_l1_val">120</span></div>
                    <input type="range" class="ctrl-slider" id="etc_bias_pwr_l1" min="0" max="200" step="10" value="120" oninput="document.getElementById('etc_bias_pwr_l1_val').innerText = this.value + ''; updateLab_etch_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Etch Time (seconds)</span><span class="ctrl-val" id="etc_time_l1_val">30</span></div>
                    <input type="range" class="ctrl-slider" id="etc_time_l1" min="10" max="60" step="5" value="30" oninput="document.getElementById('etc_time_l1_val').innerText = this.value + ''; updateLab_etch_1();">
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
                <div class="ro-label">Etched Trench Depth</div>
                <div class="ro-val" id="etc_depth_l1">45.0 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Sidewall Profile</div>
                <div class="ro-val" id="etc_profile_l1">89.2° (Near-Vertical Anisotropic)</div>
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
        <div class="quiz-q-wrap" id="q-etch_l1_q1">
            <div class="quiz-q-text">What is the primary difference between isotropic etching and anisotropic etching?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l1_q1', 0)">A) Isotropic etches equally in all directions, while anisotropic etches straight down vertically with zero lateral undercut</button>                <button class="quiz-option" onclick="checkQuiz('etch_l1_q1', 1)">B) Isotropic requires frozen ice, while anisotropic uses steam</button>                <button class="quiz-option" onclick="checkQuiz('etch_l1_q1', 2)">C) Isotropic only works on copper, while anisotropic works on plastic</button>                <button class="quiz-option" onclick="checkQuiz('etch_l1_q1', 3)">D) There is no difference</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-etch_l1_q2">
            <div class="quiz-q-text">Why is dry plasma etching used instead of wet chemical etching to carve modern transistor logic gates?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l1_q2', 0)">A) Wet chemicals etch sideways underneath masks, destroying features narrower than the film thickness</button>                <button class="quiz-option" onclick="checkQuiz('etch_l1_q2', 1)">B) Wet chemicals dissolve the cleanroom floor</button>                <button class="quiz-option" onclick="checkQuiz('etch_l1_q2', 2)">C) Dry plasma requires zero electricity</button>                <button class="quiz-option" onclick="checkQuiz('etch_l1_q2', 3)">D) Wet etching is illegal in microelectronics</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-etch_l1_q3">
            <div class="quiz-q-text">What protects the areas of the silicon wafer that should NOT be etched away?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l1_q3', 0)">A) A patterned photoresist or hardmask layer that has high etch resistance against the plasma chemicals</button>                <button class="quiz-option" onclick="checkQuiz('etch_l1_q3', 1)">B) A layer of diamond grease applied by hand</button>                <button class="quiz-option" onclick="checkQuiz('etch_l1_q3', 2)">C) An invisible magnetic forcefield</button>                <button class="quiz-option" onclick="checkQuiz('etch_l1_q3', 3)">D) A blast of cold air from the ceiling</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Carving Microscopic Canyons Mastery Certificate</h4>
            <p>Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsetc1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: RF PLASMAS & FLUOROCARBON CHEMISTRIES -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">RF Plasmas & Fluorocarbon Chemistries</div>
            <div class="level-subtitle">Explore how radio-frequency power turns fluorine and chlorine gases into cutting torches.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Generating the RF Plasma Sheath</h3>
                <p>How do you create a plasma inside an etch chamber? We pump the chamber down to a few millitorr of pressure and introduce process gases like carbon tetrafluoride ($CF_4$) and argon ($Ar$).</p>
                <p>We apply 13.56 MHz Radio Frequency (RF) voltage between two metal plates. Because light electrons oscillate much faster than heavy positive ions, the wafer electrode self-charges to a strong negative DC bias voltage. This creates an electric 'sheath' that accelerates positive ions like bullets straight into the wafer!</p>
                <ul>
                    <li><strong>13.56 MHz RF Generator:</strong> Industrial standard frequency for igniting and sustaining glow discharges.</li><li><strong>DC Self-Bias Voltage ($V_{dc}$):</strong> Negative potential accelerating ions across the plasma sheath.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{plasma}} - V_{\text{wafer}} = V_{\text{sheath}} \approx \frac{V_{\text{RF}}}{2} \quad (100\text{ to } 800\,\text{Volts})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>The Etch Chemistry Toolkit (CF4, SF6, Cl2, HBr)</h3>
                <p>Different materials require different plasma gases. To etch silicon dioxide ($SiO_2$) glass, we use fluorocarbon gases ($CF_4, C_4F_8$) because fluorine atoms react with silicon to form volatile silicon tetrafluoride ($SiF_4\uparrow$) gas.</p>
                <p>To etch pure crystalline silicon or polysilicon gates with ultra-high selectivity over thin gate oxides, we switch to chlorine ($Cl_2$) and hydrogen bromide ($HBr$). Bromine reacts vigorously with silicon but will not attack silicon dioxide, delivering selectivity ratios exceeding 100:1!</p>
                <ul>
                    <li><strong>Fluorine Chemistries ($CF_4, SF_6$):</strong> Fast etch for $SiO_2$ and $Si_3N_4$ producing volatile $SiF_4\uparrow$.</li><li><strong>Bromine/Chlorine Chemistries ($HBr, Cl_2$):</strong> Ultra-high selectivity silicon gate etch forming $SiBr_4\uparrow$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$SiO_2 + CF_4 \xrightarrow{\text{Plasma}} SiF_4\uparrow + CO_2\uparrow \quad \text{and} \quad Si + 4HBr \xrightarrow{\text{Plasma}} SiBr_4\uparrow + 2H_2\uparrow$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Sidewall Passivation: The Fluorocarbon Secret</h3>
                <p>Why doesn't the reactive fluorine gas eat sideways into the trench walls? The secret is simultaneous deposition and etching!</p>
                <p>As $CF_4$ or $CHF_3$ gas dissociates, it deposits an ultra-thin Teflon-like fluorocarbon polymer ($CF_x$) everywhere. On the bottom of the trench, energetic ions bombard and destroy this polymer instantly. But on the vertical sidewalls, no ions strike—the protective polymer stays intact, blocking chemical attack completely!</p>
                <ul>
                    <li><strong>In-Situ Passivation:</strong> Teflon-like fluorocarbon film ($CF_x$) coating sidewalls.</li><li><strong>Ion-Assisted Clearing:</strong> Directional ion bombardment clearing polymer exclusively from horizontal floors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Passivation Balance: } \frac{[CF_x]_{\text{radicals}}}{[F]_{\text{radicals}}} \quad (\text{Controls Sidewall Taper Angle})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">RF Bias & Plasma Sheath Energy Solver</div>
            <div class="lab-subtitle">Tune RF bias power and chamber pressure to calculate self-bias voltage (Vdc) and ion impact kinetic energy.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wafer RF Bias (Watts)</span><span class="ctrl-val" id="etc_rf_bias_l2_val">250</span></div>
                    <input type="range" class="ctrl-slider" id="etc_rf_bias_l2" min="50" max="600" step="25" value="250" oninput="document.getElementById('etc_rf_bias_l2_val').innerText = this.value + ''; updateLab_etch_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chamber Pressure (mTorr)</span><span class="ctrl-val" id="etc_press_l2_val">15</span></div>
                    <input type="range" class="ctrl-slider" id="etc_press_l2" min="5" max="80" step="5" value="15" oninput="document.getElementById('etc_press_l2_val').innerText = this.value + ''; updateLab_etch_2();">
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
                <div class="ro-label">DC Self-Bias Voltage</div>
                <div class="ro-val" id="etc_vdc_l2">-385 V</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Mean Ion Kinetic Energy</div>
                <div class="ro-val" id="etc_mean_energy_l2">342 eV (High Anisotropy)</div>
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
        <div class="quiz-q-wrap" id="q-etch_l2_q1">
            <div class="quiz-q-text">How does a fluorocarbon gas mixture (such as CF4 + CHF3) achieve vertical sidewalls during dielectric trench etching?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l2_q1', 0)">A) It deposits a protective Teflon-like polymer on sidewalls that is only sputtered away from horizontal floors by directional vertical ions</button>                <button class="quiz-option" onclick="checkQuiz('etch_l2_q1', 1)">B) It freezes the walls into solid ice</button>                <button class="quiz-option" onclick="checkQuiz('etch_l2_q1', 2)">C) It magnetizes the trench walls</button>                <button class="quiz-option" onclick="checkQuiz('etch_l2_q1', 3)">D) It uses laser beams to vaporize sidewalls</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-etch_l2_q2">
            <div class="quiz-q-text">Why is HBr (hydrogen bromide) preferred over fluorine gases for etching polysilicon transistor gates over ultra-thin gate oxides?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l2_q2', 0)">A) Bromine spontaneously etches silicon but has near-zero chemical reactivity with silicon dioxide, delivering extreme gate-to-oxide selectivity (&gt;100:1)</button>                <button class="quiz-option" onclick="checkQuiz('etch_l2_q2', 1)">B) HBr is completely non-corrosive</button>                <button class="quiz-option" onclick="checkQuiz('etch_l2_q2', 2)">C) HBr does not require an RF plasma generator</button>                <button class="quiz-option" onclick="checkQuiz('etch_l2_q2', 3)">D) HBr turns the gate into pure gold</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-etch_l2_q3">
            <div class="quiz-q-text">What physical mechanism creates the negative DC self-bias voltage (Vdc) on the powered wafer electrode in an RF plasma chamber?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l2_q3', 0)">A) Electrons have much higher mobility than heavy positive ions and rapidly charge the blocking capacitor on the powered electrode negatively</button>                <button class="quiz-option" onclick="checkQuiz('etch_l2_q3', 1)">B) The fab technician connects a car battery to the wafer</button>                <button class="quiz-option" onclick="checkQuiz('etch_l2_q3', 2)">C) Static electricity from cleanroom bunny suits</button>                <button class="quiz-option" onclick="checkQuiz('etch_l2_q3', 3)">D) Solar wind from outer space</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: RF Plasmas & Fluorocarbon Chemistries Mastery Certificate</h4>
            <p>Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsetc2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: ICP-RIE PHYSICS & PROFILE ENGINEERING -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">ICP-RIE Physics & Profile Engineering</div>
            <div class="level-subtitle">Decouple plasma density from ion kinetic energy using Inductively Coupled Plasma (ICP).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Decoupling Density & Bias: The ICP Breakthrough</h3>
                <p>In legacy capacitively coupled Reactive Ion Etching (RIE), a single RF power supply controlled both plasma density (number of ions) and bias voltage (speed of ions). You could not increase the etch rate without blasting the wafer with destructive high-energy ions.</p>
                <p>Inductively Coupled Plasma (ICP) revolutionized dry etching by using two independent power supplies: (1) a top inductive coil (ICP source power) generates ultra-dense plasma ($10^{11} - 10^{12}\,\text{cm}^{-3}$), while (2) a bottom capacitive electrode (RF bias power) independently tunes ion acceleration energy.</p>
                <ul>
                    <li><strong>ICP Source Power:</strong> Controls radical and ion generation density independently.</li><li><strong>RF Bias Power:</strong> Controls vertical ion bombardment kinetic energy and directional momentum.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$n_e \propto P_{\text{ICP}} \quad \text{and} \quad E_{\text{ion}} \propto \sqrt{P_{\text{bias}} / P_{\text{ICP}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Ion-Enhanced Chemical Etching (Coburn & Winters)</h3>
                <p>In 1979, John Coburn and Harold Winters conducted a landmark experiment proving that dry plasma etching is not purely physical or purely chemical, but a synergistic combination called 'Ion-Enhanced Chemical Etching'.</p>
                <p>Exposing silicon to xenon difluoride ($XeF_2$) gas alone produced a sluggish etch rate (5 Å/min). Firing argon ions ($Ar^+$) alone produced slow physical sputtering (2 Å/min). But combining $XeF_2$ gas and $Ar^+$ ions simultaneously exploded the etch rate to over 55 Å/min—an order of magnitude higher than the sum of both individual rates!</p>
                <ul>
                    <li><strong>Synergy Factor:</strong> $R_{\text{combo}} \gg R_{\text{chemical}} + R_{\text{physical}}$.</li><li><strong>Damage-Promoted Reaction:</strong> Ion impact shatters surface silicon bonds, allowing halogen radicals to react instantaneously.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{etch}} = \frac{k \cdot J_{\text{radical}} \cdot \sqrt{E_{\text{ion}}} \cdot J_{\text{ion}}}{\rho_{\text{Si}} \left( 1 + \frac{k \cdot J_{\text{radical}}}{\beta \cdot \sqrt{E_{\text{ion}}} J_{\text{ion}}} \right)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Profile Anomalies: Bowing, Notching & Micro-Trenching</h3>
                <p>Controlling vertical sidewall profiles requires avoiding three classical plasma defects: (1) 'Bowing'—sidewalls curving convex like an archery bow due to scattered ions eroding passivating polymers midway down the trench.</p>
                <p>(2) 'Micro-trenching'—ions grazing off tapered sidewalls like billiard balls, focusing extra ion flux at the base corners and digging sharp grooves, and (3) 'Notching'—electrical charging of dielectric bottoms deflecting low-energy ions laterally, gouging re-entrant notches into conductive polysilicon gates.</p>
                <ul>
                    <li><strong>Bowing Defect:</strong> Lateral sidewall bulging caused by scattered energetic ions.</li><li><strong>Notching Defect:</strong> Lateral re-entrant cut at conductor-dielectric interfaces caused by local electrostatic charging.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Micro-Trenching Depth: } d_{\text{corner}} = d_{\text{center}} \cdot \left(1 + \eta \cdot \frac{J_{\text{specular}}}{J_{\text{normal}}}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">ICP Source vs Bias Decoupling Simulator</div>
            <div class="lab-subtitle">Adjust ICP source power and bottom bias power independently to balance high etch rate against mask erosion selectivity.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>ICP Source Power (Watts)</span><span class="ctrl-val" id="etc_icp_pwr_l3_val">850</span></div>
                    <input type="range" class="ctrl-slider" id="etc_icp_pwr_l3" min="200" max="1800" step="50" value="850" oninput="document.getElementById('etc_icp_pwr_l3_val').innerText = this.value + ''; updateLab_etch_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bottom RF Bias (Watts)</span><span class="ctrl-val" id="etc_bias_pwr_l3_val">80</span></div>
                    <input type="range" class="ctrl-slider" id="etc_bias_pwr_l3" min="20" max="300" step="10" value="80" oninput="document.getElementById('etc_bias_pwr_l3_val').innerText = this.value + ''; updateLab_etch_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fluorocarbon Gas Ratio (C4F8/O2)</span><span class="ctrl-val" id="etc_f_ratio_l3_val">1.6</span></div>
                    <input type="range" class="ctrl-slider" id="etc_f_ratio_l3" min="0.5" max="3.0" step="0.1" value="1.6" oninput="document.getElementById('etc_f_ratio_l3_val').innerText = this.value + ''; updateLab_etch_3();">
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
                <div class="ro-label">Dielectric Etch Rate</div>
                <div class="ro-val" id="etc_etch_rate_l3">285 nm/min</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Resist Selectivity</div>
                <div class="ro-val" id="etc_sel_mask_l3">14.2 : 1 (Robust Mask Survival)</div>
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
        <div class="quiz-q-wrap" id="q-etch_l3_q1">
            <div class="quiz-q-text">What major processing advantage is achieved by using an Inductively Coupled Plasma (ICP) etch tool over a classical single-power RIE tool?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l3_q1', 0)">A) Independent control of plasma ion density (via ICP coil power) and ion bombardment kinetic energy (via bottom bias power)</button>                <button class="quiz-option" onclick="checkQuiz('etch_l3_q1', 1)">B) Elimination of all vacuum pumps</button>                <button class="quiz-option" onclick="checkQuiz('etch_l3_q1', 2)">C) The tool operates with zero gas supply</button>                <button class="quiz-option" onclick="checkQuiz('etch_l3_q1', 3)">D) The wafer becomes immune to all heat</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-etch_l3_q2">
            <div class="quiz-q-text">In the famous Coburn and Winters experiment, what happened when silicon was exposed to XeF2 chemical gas and Ar+ ions simultaneously?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l3_q2', 0)">A) The etch rate increased by an order of magnitude higher than the sum of both individual rates (synergistic ion-enhanced chemical etching)</button>                <button class="quiz-option" onclick="checkQuiz('etch_l3_q2', 1)">B) The silicon turned into ice</button>                <button class="quiz-option" onclick="checkQuiz('etch_l3_q2', 2)">C) The chemical reaction stopped completely</button>                <button class="quiz-option" onclick="checkQuiz('etch_l3_q2', 3)">D) The chamber pressure spiked to 100 atmospheres</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-etch_l3_q3">
            <div class="quiz-q-text">What physical defect is caused when energetic ions graze off tapered feature sidewalls at specular angles and concentrate at the base corners?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l3_q3', 0)">A) Micro-trenching</button>                <button class="quiz-option" onclick="checkQuiz('etch_l3_q3', 1)">B) Lattice twinning</button>                <button class="quiz-option" onclick="checkQuiz('etch_l3_q3', 2)">C) Puddle collapse</button>                <button class="quiz-option" onclick="checkQuiz('etch_l3_q3', 3)">D) Thermal runaway</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: ICP-RIE Physics & Profile Engineering Mastery Certificate</h4>
            <p>Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsetc3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: ASPECT RATIO DEPENDENT ETCHING (ARDE) & LOADING -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate (Freshman–Sophomore)</div>
            <div class="level-title">Aspect Ratio Dependent Etching (ARDE) & Loading</div>
            <div class="level-subtitle">Quantify Knudsen diffusion transport, ARDE lag, and microloading phenomena.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Aspect Ratio Dependent Etching (ARDE / RIE Lag)</h3>
                <p>In an ideal world, all holes on a wafer would etch at the exact same speed regardless of size. In reality, narrow contact holes etch significantly slower than wide trenches—a phenomenon known as Aspect Ratio Dependent Etching (ARDE) or RIE Lag.</p>
                <p>As a hole deepens and its aspect ratio ($AR = \text{Depth} / \text{Diameter}$) climbs past $10:1$, gas molecules inside the hole transition into the Knudsen diffusion regime. Reactant radicals bounce against sidewalls thousands of times before reaching the bottom, starving the etch front.</p>
                <ul>
                    <li><strong>RIE Lag:</strong> The progressive deceleration of etch rate as feature aspect ratio increases.</li><li><strong>Knudsen Diffusion Regime:</strong> Mean free path exceeds hole diameter ($\lambda_{\text{mfp}} \gg d_{\text{feature}}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D_K = \frac{d}{3}\sqrt{\frac{8k_B T}{\pi m}} \quad \implies \quad R_{\text{etch}}(AR) \approx \frac{R_0}{1 + \alpha \cdot AR}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Microloading & Macroloading Dynamics</h3>
                <p>Loading effects occur when local chemical reactant consumption depletes the supply of etchant radicals. Macroloading refers to the global wafer effect: a wafer with 80% exposed silicon area consumes radicals far faster than a wafer with only 5% exposed area, dropping etch rate globally.</p>
                <p>Microloading occurs locally across single chips: an isolated gate line surrounded by large open fields receives a massive flux of laterally diffusing radicals, etching significantly faster than dense gate arrays at tight pitch. Advanced etch recipes utilize high gas residence flows ($&gt; 500\,\text{sccm}$) and low pressures to suppress loading.</p>
                <ul>
                    <li><strong>Macroloading:</strong> Wafer-scale etch rate drop proportional to total exposed pattern area.</li><li><strong>Microloading:</strong> Pitch-dependent etch rate disparity between isolated and dense features.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{1}{R} = \frac{1}{R_0} + k_{\text{load}} \cdot \frac{A_{\text{exposed}}}{Q_{\text{gas flow}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Ion Shadowing & Neutral Starvation</h3>
                <p>In deep narrow contact holes, ions entering at slight off-normal angles (thermal angular spread $\theta_{\text{div}} \sim 2^\circ-5^\circ$) collide with top sidewall corners rather than reaching the bottom floor.</p>
                <p>This 'ion shadowing' starves the hole base of activating kinetic energy. Concurrently, reaction byproducts ($SiF_4\uparrow$) attempting to escape out the top collide with incoming etchant radicals, choking mass transport. Overcoming this bottleneck requires pulsed RF bias to allow periodic byproduct clearance.</p>
                <ul>
                    <li><strong>Ion Shadowing Angle:</strong> $\theta_{\text{crit}} = \arctan(d / h)$ (defining the optical acceptance cone for ions).</li><li><strong>Byproduct Choking:</strong> High Knudsen resistance trapping reaction byproducts inside deep holes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Flux Acceptance: } \Phi(AR) = \int_0^{\arctan(1/AR)} f(\theta)\cos\theta\,d\theta$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">ARDE (RIE Lag) & Knudsen Diffusion Solver</div>
            <div class="lab-subtitle">Calculate etch rate slowdown and required etch time as a function of contact hole aspect ratio and chamber pressure.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contact Hole Diameter (nm)</span><span class="ctrl-val" id="etc_cd_hole_l4_val">25</span></div>
                    <input type="range" class="ctrl-slider" id="etc_cd_hole_l4" min="15" max="80" step="5" value="25" oninput="document.getElementById('etc_cd_hole_l4_val').innerText = this.value + ''; updateLab_etch_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Depth (nm)</span><span class="ctrl-val" id="etc_target_depth_l4_val">350</span></div>
                    <input type="range" class="ctrl-slider" id="etc_target_depth_l4" min="100" max="600" step="50" value="350" oninput="document.getElementById('etc_target_depth_l4_val').innerText = this.value + ''; updateLab_etch_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chamber Pressure (mTorr)</span><span class="ctrl-val" id="etc_press_arde_l4_val">10</span></div>
                    <input type="range" class="ctrl-slider" id="etc_press_arde_l4" min="5" max="40" step="5" value="10" oninput="document.getElementById('etc_press_arde_l4_val').innerText = this.value + ''; updateLab_etch_4();">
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
                <div class="ro-label">Resulting Aspect Ratio</div>
                <div class="ro-val" id="etc_arde_ar_l4">14.0 : 1 (High AR)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Etch Rate Retention</div>
                <div class="ro-val" id="etc_rate_ret_l4">42.5% of Open-Field Rate</div>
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
        <div class="quiz-q-wrap" id="q-etch_l4_q1">
            <div class="quiz-q-text">What physical transport mechanism is responsible for Aspect Ratio Dependent Etching (ARDE / RIE Lag) in deep narrow contact holes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l4_q1', 0)">A) Knudsen diffusion of radicals and ion angular shadowing through high-aspect geometry starve the trench bottom of reactants</button>                <button class="quiz-option" onclick="checkQuiz('etch_l4_q1', 1)">B) Gravity pulls the plasma away from narrow holes</button>                <button class="quiz-option" onclick="checkQuiz('etch_l4_q1', 2)">C) Narrow holes freeze the gas into solid ice</button>                <button class="quiz-option" onclick="checkQuiz('etch_l4_q1', 3)">D) The silicon wafer repels magnetic fields in small holes</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-etch_l4_q2">
            <div class="quiz-q-text">What is the difference between macroloading and microloading in dry plasma etching?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l4_q2', 0)">A) Macroloading is a global wafer-scale etch rate drop from total exposed silicon consumption, while microloading is local rate variation between isolated and dense features</button>                <button class="quiz-option" onclick="checkQuiz('etch_l4_q2', 1)">B) Macroloading happens on big wafers, microloading on small wafers</button>                <button class="quiz-option" onclick="checkQuiz('etch_l4_q2', 2)">C) Macroloading uses liquid, microloading uses plasma</button>                <button class="quiz-option" onclick="checkQuiz('etch_l4_q2', 3)">D) Macroloading affects only copper, microloading affects silicon</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-etch_l4_q3">
            <div class="quiz-q-text">How does pulsing the RF bias power (e.g. 1 kHz bias pulsing) mitigate byproduct choking in high-aspect-ratio contacts?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l4_q3', 0)">A) During the bias-OFF phase, electric fields vanish, allowing trapped volatile byproducts to diffuse out and fresh neutral radicals to replenish the bottom</button>                <button class="quiz-option" onclick="checkQuiz('etch_l4_q3', 1)">B) Bias pulsing continuously increases sheath voltage to over 10 kV to sputter choked byproducts</button>                <button class="quiz-option" onclick="checkQuiz('etch_l4_q3', 2)">C) Pulsing switches the chamber chemistry from electronegative fluorocarbon to pure inert argon gas</button>                <button class="quiz-option" onclick="checkQuiz('etch_l4_q3', 3)">D) Bias pulsing collapses the plasma sheath to induce direct DC substrate heating</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Aspect Ratio Dependent Etching (ARDE) & Loading Mastery Certificate</h4>
            <p>Conferred for mastery of Level 4 (Academic Level 4 • Undergraduate (Freshman–Sophomore)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsetc4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: CRYOGENIC ETCH & OPTICAL EMISSION SPECTROSCOPY (OES) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Advanced Undergraduate (Junior–Senior)</div>
            <div class="level-title">Cryogenic Etch & Optical Emission Spectroscopy (OES)</div>
            <div class="level-subtitle">Master sub-zero cryogenic plasma kinetics and real-time interferometric optical endpointing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Cryogenic Dry Etching ($-100^\circ\text{C}$ to $-20^\circ\text{C}$)</h3>
                <p>Traditional fluorocarbon sidewall passivation leaves thick polymer crusts that are difficult to clean and induce wafer stress. Cryogenic Etching cools the electrostatic wafer chuck down to $-100^\circ\text{C}$ using liquid nitrogen chillers.</p>
                <p>At cryogenic temperatures, purely chemical spontaneous etching of silicon by fluorine atoms drops to absolute zero because the thermal reaction barrier ($E_a$) cannot be overcome. Vertical sidewalls remain completely frozen and immune to attack without requiring any polymer passivating gas!</p>
                <ul>
                    <li><strong>Cryogenic Cooling:</strong> Liquid nitrogen chilled chuck ($T_{\text{wafer}} \le -80^\circ\text{C}$).</li><li><strong>Zero Polymer Clean:</strong> Pure $SF_6 / O_2$ chemistry leaving pristine atomic sidewalls without carbon residue.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{spontaneous}}(T) = k_0 \cdot \exp\left(-\frac{E_a}{k_B T}\right) \xrightarrow{T = -100^\circ\text{C}} 0 \quad (\text{Pure Ion-Assisted Vertical Etch})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Optical Emission Spectroscopy (OES) Endpointing</h3>
                <p>Etching an ultra-thin 2.0 nm gate or contact layer cannot rely on timed recipes; etching for just 2 seconds too long would punch through the underlying interface. Etch chambers monitor Optical Emission Spectroscopy (OES) in real time.</p>
                <p>As plasma electrons collide with volatile etch byproducts, atoms emit light at characteristic quantum wavelengths (e.g. $SiF$ emits at 440 nm; $CN$ emits at 387 nm). When the underlying layer is reached, byproduct emission collapses instantly, triggering automated RF plasma termination within 50 milliseconds.</p>
                <ul>
                    <li><strong>OES Spectrometer:</strong> Fiber-optic spectrometer monitoring multi-channel optical emission spectra.</li><li><strong>Endpoint Detection:</strong> Automated derivative algorithms ($\frac{dI}{dt} = \text{inflection}$) halting plasma at interface.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Endpoint Signal: } S(t) = \frac{I_{\lambda_{\text{byproduct}}}(t)}{I_{\lambda_{\text{inert}}}(t)} \implies \left.\frac{d^2 S}{dt^2}\right|_{t_{\text{endpoint}}} = 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Interferometric Endpoint & In-Situ Thickness Control</h3>
                <p>For transparent dielectric films ($SiO_2, Si_3N_4$), endpoint systems shine a dedicated laser diode (670 nm) or broad xenon lamp directly through a quartz window onto the wafer during etching.</p>
                <p>Light reflecting from the top etching surface interferes with light reflecting from the bottom buried interface. As the film thins, the reflected intensity oscillates cyclically in sinusoidal interference fringes. Counting fringe peaks reveals real-time film thickness down to $\pm 0.5\,\text{nm}$.</p>
                <ul>
                    <li><strong>Interferometric Endpoint:</strong> Measuring optical interference fringes in real time.</li><li><strong>Fringe Period Equation:</strong> Each sinusoidal fringe period corresponds to $\Delta d = \lambda / (2n)$ film removed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fringe Thickness Period: } \Delta d = \frac{\lambda_{\text{laser}}}{2n_{\text{film}} \cos\theta_{\text{refr}}} \quad (\approx 230\,\text{nm per fringe for } SiO_2)$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">OES Optical Endpoint & Cryo-Kinetics Solver</div>
            <div class="lab-subtitle">Simulate real-time OES byproduct emission intensity and interferometric fringe signals during an oxide contact punch-through etch.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Initial Oxide Thickness (nm)</span><span class="ctrl-val" id="etc_oes_film_t_l5_val">250</span></div>
                    <input type="range" class="ctrl-slider" id="etc_oes_film_t_l5" min="100" max="400" step="25" value="250" oninput="document.getElementById('etc_oes_film_t_l5_val').innerText = this.value + ''; updateLab_etch_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chuck Temp (°C)</span><span class="ctrl-val" id="etc_cryo_t_l5_val">-60</span></div>
                    <input type="range" class="ctrl-slider" id="etc_cryo_t_l5" min="-100" max="20" step="10" value="-60" oninput="document.getElementById('etc_cryo_t_l5_val').innerText = this.value + ''; updateLab_etch_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Over-Etch Allowance (%)</span><span class="ctrl-val" id="etc_overetch_l5_val">10</span></div>
                    <input type="range" class="ctrl-slider" id="etc_overetch_l5" min="5" max="30" step="5" value="10" oninput="document.getElementById('etc_overetch_l5_val').innerText = this.value + ''; updateLab_etch_5();">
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
                <div class="ro-label">Time to Endpoint (OES Drop)</div>
                <div class="ro-val" id="etc_time_to_ep_l5">52.4 seconds</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Substrate Silicon Loss</div>
                <div class="ro-val" id="etc_under_loss_l5">0.4 nm (High Selectivity)</div>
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
        <div class="quiz-q-wrap" id="q-etch_l5_q1">
            <div class="quiz-q-text">Why does cryogenic etching (at -80°C to -100°C) produce near-perfect vertical silicon sidewalls without requiring polymer-forming fluorocarbon gases?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l5_q1', 0)">A) Spontaneous chemical etching of silicon by fluorine radicals is completely frozen out at cryogenic temperatures, leaving only directional ion bombardment to drive etching</button>                <button class="quiz-option" onclick="checkQuiz('etch_l5_q1', 1)">B) The liquid nitrogen freezes the silicon into diamond</button>                <button class="quiz-option" onclick="checkQuiz('etch_l5_q1', 2)">C) Cryogenic etching uses invisible lasers instead of gases</button>                <button class="quiz-option" onclick="checkQuiz('etch_l5_q1', 3)">D) The wafer contracts so much that all holes close up</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-etch_l5_q2">
            <div class="quiz-q-text">In dry plasma etching, how does Optical Emission Spectroscopy (OES) detect the exact millisecond an etch step has reached an underlying interface?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l5_q2', 0)">A) By tracking characteristic quantum emission wavelengths of volatile reaction byproducts, which collapse sharply when the target film is cleared</button>                <button class="quiz-option" onclick="checkQuiz('etch_l5_q2', 1)">B) By listening to acoustic sound waves in the chamber</button>                <button class="quiz-option" onclick="checkQuiz('etch_l5_q2', 2)">C) By measuring the electrical resistance of cleanroom cables</button>                <button class="quiz-option" onclick="checkQuiz('etch_l5_q2', 3)">D) By taking a digital photograph with a consumer smartphone</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-etch_l5_q3">
            <div class="quiz-q-text">In interferometric laser endpointing, what physical event corresponds to one complete sinusoidal fringe cycle (crest to crest)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l5_q3', 0)">A) The removal of an optical film thickness exactly equal to λ / (2n) of the laser wavelength inside the film</button>                <button class="quiz-option" onclick="checkQuiz('etch_l5_q3', 1)">B) The wafer rotating one full revolution</button>                <button class="quiz-option" onclick="checkQuiz('etch_l5_q3', 2)">C) The RF generator firing 100 pulses</button>                <button class="quiz-option" onclick="checkQuiz('etch_l5_q3', 3)">D) One atomic monolayer being deposited</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Cryogenic Etch & Optical Emission Spectroscopy (OES) Mastery Certificate</h4>
            <p>Conferred for mastery of Level 5 (Academic Level 5 • Advanced Undergraduate (Junior–Senior)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsetc5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: ATOMIC LAYER ETCHING (ALE) KINETICS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Master of Science (M.S.) & Graduate</div>
            <div class="level-title">Atomic Layer Etching (ALE) Kinetics</div>
            <div class="level-subtitle">Formulate self-limiting half-cycles: surface chemisorption and low-energy ion desorption.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Self-Limiting ALE Cycle</h3>
                <p>When transistor dimensions approached single nanometers, conventional plasma etching suffered from severe micro-roughness and damage. Atomic Layer Etching (ALE) is the precise reverse of ALD: a cyclic, self-limiting process removing exactly one atomic monolayer at a time.</p>
                <p>A standard silicon ALE cycle consists of four distinct steps: (1) Chlorine ($Cl_2$) dosing forms a self-terminating chemisorbed $SiCl_x$ monolayer. (2) Inert gas purge evacuates unreacted gas. (3) Low-energy Argon ion ($Ar^+$) bombardment selectively desorbs only the chlorinated silicon atoms without touching underlying pristine silicon. (4) Final purge resets the chamber.</p>
                <ul>
                    <li><strong>Surface Chlorination Half-Cycle:</strong> Self-limiting chemisorption saturated at 1 monolayer.</li><li><strong>Sub-Threshold Ion Sputtering:</strong> Argon ion energy kept between desorption threshold and physical sputter threshold ($E_{\text{desorb}} &lt; E_{\text{ion}} &lt; E_{\text{sputter}}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ALE Synergy: } S_{\text{ALE}} = \frac{\text{EPC} - (\text{Chem} + \text{Phys})}{\text{EPC}} \to 1.00 \quad (\text{EPC} \approx 1.2\,\text{Å/cycle})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>The ALE Energy Window ($E_{\text{threshold}}$ vs $E_{\text{sputter}}$)</h3>
                <p>The operational foundation of directional ALE is the 'ALE Energy Window'. The ion bombardment energy must be tuned with extreme precision.</p>
                <p>If ion energy ($E_{\text{ion}}$) is below the desorption threshold ($E_{\text{desorb}} \approx 20\,\text{eV}$), the chlorinated $SiCl_x$ atoms cannot be dislodged (zero etching). If ion energy exceeds the physical sputtering threshold ($E_{\text{sputter}} \approx 45\,\text{eV}$), ions knock out unreacted silicon atoms non-selectively, losing self-limiting control. Operating inside this narrow $25\,\text{eV}$ window guarantees atomic perfection.</p>
                <ul>
                    <li><strong>Desorption Threshold ($E_{\text{desorb}}$):</strong> Minimum energy to desorb chemisorbed reaction products ($\sim 20\,\text{eV}$).</li><li><strong>Physical Sputter Threshold ($E_{\text{sputter}}$):</strong> Energy where pristine, unreacted material begins sputtering physically ($\sim 45\,\text{eV}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{desorb}} \le E_{\text{ion}} \le E_{\text{sputter}} \quad (20\,\text{eV} \le E_{Ar^+} \le 45\,\text{eV} \text{ for Silicon})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Thermal ALE & Ligand Exchange for Dielectrics</h3>
                <p>Directional plasma ALE works brilliantly for silicon, but gate dielectrics ($Al_2O_3, HfO_2$) in 3D Gate-All-Around (GAA) nanosheets require isotropic, damage-free removal on vertical and horizontal faces simultaneously.</p>
                <p>Thermal ALE achieves isotropic atomic removal using sequential vapor reactions without ions! Half-cycle 1 fluorinates the metal oxide surface using hydrogen fluoride ($HF$), forming a metal fluoride skin. Half-cycle 2 exposes the surface to organometallic precursors (e.g. $Sn(acac)_2, Al(CH_3)_3$), triggering ligand exchange that converts the metal fluoride into volatile complexes.</p>
                <ul>
                    <li><strong>Fluorination / Ligand Exchange:</strong> Converting non-volatile oxides into volatile metal coordination complexes.</li><li><strong>3D Isotropic ALE:</strong> Flawless $100\%$ conformal atomic trimming inside nanosheet cavities.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Half 1: } Al_2O_3 + 6HF \rightarrow 2AlF_3 + 3H_2O \quad \text{Half 2: } AlF_3 + 3Sn(acac)_2 \rightarrow Al(acac)_3\uparrow + \text{Volatiles}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">ALE Energy Window & Synergy Calculator</div>
            <div class="lab-subtitle">Tune argon ion bombardment energy (eV) and chlorine pulse exposure to calculate Etch Per Cycle (EPC) and ALE synergy percentage.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ar+ Ion Energy (eV)</span><span class="ctrl-val" id="etc_ion_ev_l6_val">32</span></div>
                    <input type="range" class="ctrl-slider" id="etc_ion_ev_l6" min="10" max="70" step="2" value="32" oninput="document.getElementById('etc_ion_ev_l6_val').innerText = this.value + ''; updateLab_etch_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chlorine Dose (Langmuirs)</span><span class="ctrl-val" id="etc_cl2_dose_l6_val">60</span></div>
                    <input type="range" class="ctrl-slider" id="etc_cl2_dose_l6" min="10" max="150" step="10" value="60" oninput="document.getElementById('etc_cl2_dose_l6_val').innerText = this.value + ''; updateLab_etch_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Number of ALE Cycles</span><span class="ctrl-val" id="etc_cycles_l6_val">40</span></div>
                    <input type="range" class="ctrl-slider" id="etc_cycles_l6" min="10" max="100" step="5" value="40" oninput="document.getElementById('etc_cycles_l6_val').innerText = this.value + ''; updateLab_etch_6();">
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
                <div class="ro-label">Etch Per Cycle (EPC)</div>
                <div class="ro-val" id="etc_epc_out_l6">1.25 Å / cycle</div>
            </div>            <div class="readout-item">
                <div class="ro-label">ALE Synergy Status</div>
                <div class="ro-val" id="etc_synergy_l6">98.2% (Ideal Self-Limiting ALE Window)</div>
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
        <div class="quiz-q-wrap" id="q-etch_l6_q1">
            <div class="quiz-q-text">What operating condition defines the 'ALE Energy Window' in plasma-assisted atomic layer etching?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l6_q1', 0)">A) Ion bombardment energy must be higher than the chemical product desorption threshold (~20 eV) but strictly below the physical sputtering threshold (~45 eV)</button>                <button class="quiz-option" onclick="checkQuiz('etch_l6_q1', 1)">B) The chamber must be heated to 2000°C</button>                <button class="quiz-option" onclick="checkQuiz('etch_l6_q1', 2)">C) The laser must fire continuously for 1 hour</button>                <button class="quiz-option" onclick="checkQuiz('etch_l6_q1', 3)">D) The wafer chuck must rotate at 50,000 RPM</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-etch_l6_q2">
            <div class="quiz-q-text">How does Thermal Atomic Layer Etching achieve isotropic atomic removal on vertical and horizontal nanosheet surfaces without ions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l6_q2', 0)">A) Sequential gas-phase fluorination followed by metalorganic ligand exchange, converting surface metal atoms into volatile coordination complexes</button>                <button class="quiz-option" onclick="checkQuiz('etch_l6_q2', 1)">B) Dipping the wafer into boiling liquid nitrogen</button>                <button class="quiz-option" onclick="checkQuiz('etch_l6_q2', 2)">C) Using mechanical miniature sandpaper</button>                <button class="quiz-option" onclick="checkQuiz('etch_l6_q2', 3)">D) Shining visible green laser light onto the wafer</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-etch_l6_q3">
            <div class="quiz-q-text">What metric quantifies the degree to which an etching process behaves as a pure self-limiting atomic cycle versus parasitic continuous etching?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l6_q3', 0)">A) ALE Synergy Percentage</button>                <button class="quiz-option" onclick="checkQuiz('etch_l6_q3', 1)">B) Brinell hardness scale</button>                <button class="quiz-option" onclick="checkQuiz('etch_l6_q3', 2)">C) Decibel sound loudness</button>                <button class="quiz-option" onclick="checkQuiz('etch_l6_q3', 3)">D) Focal plane curvature</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Atomic Layer Etching (ALE) Kinetics Mastery Certificate</h4>
            <p>Conferred for mastery of Level 6 (Academic Level 6 • Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsetc6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: FRONTIER 3D NAND DRILLING & GAA NANOSHEET RELEASE -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Ph.D., Research Scientist & Technical Fellow</div>
            <div class="level-title">Frontier 3D NAND Drilling & GAA Nanosheet Release</div>
            <div class="level-subtitle">Conquer extreme aspect ratio (>100:1) etching and ultra-selective sacrificial SiGe cavity release.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>3D NAND High-Aspect-Ratio (HAR &gt; 100:1) Channel Drilling</h3>
                <p>In 3D NAND flash memory, chips stack over 300 vertical wordline layers consisting of alternating oxide and nitride ($SiO_2 / Si_3N_4$, ONON) or oxide and polysilicon (OP) films. Fabricating memory cells requires drilling billions of vertical channel holes through this 10-micrometer thick sandwich.</p>
                <p>Channel holes have a top diameter of 80 nm and penetrate 10,000 nm deep—an extreme aspect ratio ($AR &gt; 100:1$). At this depth, maintaining verticality requires multi-frequency RF bias generators (2 MHz + 60 MHz), high-energy ions ($&gt; 3\,\text{keV}$), and heavy carbon hardmasks (amorphous carbon, ACL) with exceptional sputtering resistance.</p>
                <ul>
                    <li><strong>Extreme Aspect Ratio ($AR &gt; 100:1$):</strong> Drilling 10µm deep vertical holes through 300+ material pairs.</li><li><strong>Multi-Frequency Bias (2 MHz / 60 MHz):</strong> Low-frequency bias driving high-energy collimated ions to the hole floor.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Channel Depth: } H \ge 10\,\mu\text{m} \quad \text{at } CD \le 80\,\text{nm} \implies AR \ge 125:1$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Sacrificial SiGe Nanosheet Cavity Release (&gt;150:1 Selectivity)</h3>
                <p>In Gate-All-Around (GAA) nanosheets and 3D Complementary FETs (CFET), alternating crystalline sheets of silicon ($Si$) and silicon-germanium ($Si_{0.7}Ge_{0.3}$) are grown epitaxially. To wrap the gate around all four sides of each nanosheet, the sacrificial $SiGe$ sheets must be completely removed.</p>
                <p>The etch chemistry—typically vapor-phase acetic acid / hydrogen peroxide / hydrofluoric acid ($CH_3COOH / H_2O_2 / HF$) or thermal downstream plasma ($CF_4 / O_2 / N_2$)—must achieve a selectivity exceeding 150:1 over pure silicon. Any etching of the silicon nanosheet causes sheet thinning, surface roughness, and catastrophic threshold voltage variation.</p>
                <ul>
                    <li><strong>Cavity Release Selectivity:</strong> $S = \frac{R_{\text{SiGe}}}{R_{\text{Si}}} &gt; 150:1$ (preserving 3nm active silicon channel sheets).</li><li><strong>Capillary Release Stiction:</strong> Vapor-phase etching completely preventing nanosheet pull-in stiction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{SiGe}} / R_{\text{Si}} \propto \exp\left(\frac{\Delta E_{\text{ox}}(Ge)}{k_B T}\right) \ge 150:1 \quad (\Delta t_{\text{Si}} \le 0.1\,\text{nm})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Chamber Wall Surface Dynamics & Plasma Drift</h3>
                <p>Over thousands of processed wafers, chamber walls accumulate fluorocarbon polymer deposits and metallic flakes. Wall surface conditions alter the heterogeneous recombination rate of etchant radicals (e.g. $F + F \xrightarrow{\text{wall}} F_2$), causing radical concentration drift and run-to-run CD shifts.</p>
                <p>High-volume fabs implement Waferless Auto-Clean (WAC) cycles: between every wafer (or lot), an oxygen/plasma clean vaporizes polymer buildup, followed by a seasoning pulse that coats the chamber walls with a standardized nanometer conditioning film, locking in run-to-run repeatability.</p>
                <ul>
                    <li><strong>Waferless Auto-Clean (WAC):</strong> Automated oxygen plasma stripping chamber wall deposits between wafers.</li><li><strong>Wall Conditioning:</strong> Enforcing constant radical wall recombination coefficients ($\gamma_{\text{wall}}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d[F]}{dt} = G_{\text{generation}} - k_{\text{gas}}[F] - \frac{\gamma_{\text{wall}} \cdot \bar{v}}{4} \frac{A_{\text{wall}}}{V_{\text{chamber}}}[F] \equiv 0$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">3D NAND HAR (&gt;100:1) Channel Drilling Simulator</div>
            <div class="lab-subtitle">Simulate multi-frequency RF bias energy, ion collimation, and hole profile twisting/tilting at extreme aspect ratios (&gt;100:1).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Low-Freq Ion Bias (kV)</span><span class="ctrl-val" id="etc_bias_v_l7_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="etc_bias_v_l7" min="1.0" max="4.5" step="0.25" value="3.0" oninput="document.getElementById('etc_bias_v_l7_val').innerText = this.value + ''; updateLab_etch_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>3D NAND Wordline Pairs</span><span class="ctrl-val" id="etc_layers_l7_val">256</span></div>
                    <input type="range" class="ctrl-slider" id="etc_layers_l7" min="128" max="384" step="32" value="256" oninput="document.getElementById('etc_layers_l7_val').innerText = this.value + ''; updateLab_etch_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dual-Frequency Bias Pulsing</span><span class="ctrl-val" id="etc_pulsing_l7_val">Synchronized Dual-Pulsed RF</span></div>
                    <input type="range" class="ctrl-slider" id="etc_pulsing_l7" min="0" max="100" step="1" value="Synchronized Dual-Pulsed RF" oninput="document.getElementById('etc_pulsing_l7_val').innerText = this.value + ''; updateLab_etch_7();">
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
                <div class="ro-label">Channel Hole Total Depth</div>
                <div class="ro-val" id="etc_har_depth_l7">8.2 µm (AR = 102:1)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hole Bottom Center Tilt</div>
                <div class="ro-val" id="etc_tilt_err_l7">1.4 nm (Extreme Precision Alignment)</div>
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
        <div class="quiz-q-wrap" id="q-etch_l7_q1">
            <div class="quiz-q-text">Why is multi-frequency RF bias (e.g. 2 MHz combined with 60 MHz) required when drilling 100:1 aspect ratio channel holes in 3D NAND flash?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l7_q1', 0)">A) Low-frequency bias accelerates ions with multi-kilovolt kinetic energy in a tightly collimated beam straight to the hole floor without charging deflection</button>                <button class="quiz-option" onclick="checkQuiz('etch_l7_q1', 1)">B) It uses less electricity than a lightbulb</button>                <button class="quiz-option" onclick="checkQuiz('etch_l7_q1', 2)">C) It prevents the silicon wafer from turning into glass</button>                <button class="quiz-option" onclick="checkQuiz('etch_l7_q1', 3)">D) It turns the etching gas into water</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-etch_l7_q2">
            <div class="quiz-q-text">Why must sacrificial SiGe nanosheet release etching exhibit selectivity exceeding 150:1 over pure silicon in GAA architectures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l7_q2', 0)">A) Any unintended etching of the 3nm active silicon channel nanosheets degrades thickness uniformity, causing severe drive current and threshold voltage spread</button>                <button class="quiz-option" onclick="checkQuiz('etch_l7_q2', 1)">B) Because germanium is an explosive metal</button>                <button class="quiz-option" onclick="checkQuiz('etch_l7_q2', 2)">C) To make the nanosheets magnetic</button>                <button class="quiz-option" onclick="checkQuiz('etch_l7_q2', 3)">D) To color the chip red for laser alignment</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-etch_l7_q3">
            <div class="quiz-q-text">What is the primary role of Waferless Auto-Clean (WAC) cycles between production lots in dry etch chambers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('etch_l7_q3', 0)">A) Stripping polymer buildup from chamber walls to maintain constant radical wall recombination rates and prevent run-to-run CD drift</button>                <button class="quiz-option" onclick="checkQuiz('etch_l7_q3', 1)">B) Cleaning the cleanroom floor under the tool</button>                <button class="quiz-option" onclick="checkQuiz('etch_l7_q3', 2)">C) Polishing the viewing window with soap</button>                <button class="quiz-option" onclick="checkQuiz('etch_l7_q3', 3)">D) Cooling the vacuum pump bearings</button>
            </div>
            <div class="quiz-explanation" id="exp-etch_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Frontier 3D NAND Drilling & GAA Nanosheet Release Mastery Certificate</h4>
            <p>Conferred for mastery of Level 7 (Academic Level 7 • Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsetc7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Plasma Physics & Atomic Layer Etching</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-ETC-L1-00000000-VERIFIED</div>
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
    "etch_l1_q1": {
        "correct": 0,
        "exp": "Isotropic etching dissolves material symmetrically in all directions (yielding curved undercuts); anisotropic etching utilizes directional ion bombardment to etch exclusively downward ($A=1$)."
    },
    "etch_l1_q2": {
        "correct": 0,
        "exp": "Because wet chemical etching is predominantly isotropic, the lateral undercut equals the vertical etch depth, causing narrow sub-50nm transistor gate lines to be completely etched away."
    },
    "etch_l1_q3": {
        "correct": 0,
        "exp": "Mask layers (photoresist, $SiO_2$, $Si_3N_4$, amorphous carbon) possess low chemical reactivity against the selected plasma chemistry, shielding underlying structures while exposed areas are etched."
    },
    "etch_l2_q1": {
        "correct": 0,
        "exp": "Simultaneous polymer deposition and etching forms a passivating $CF_x$ skin on sidewalls; normal-incidence ion flux sputters the bottom floor clean, while vertical walls remain passivated and unetched."
    },
    "etch_l2_q2": {
        "correct": 0,
        "exp": "The $Si-Br$ reaction is energetically favorable, but the $Si-O$ bond in $SiO_2$ ($460\\,\\text{kJ/mol}$) resists bromine attack without energetic ion bombardment, preventing punch-through into the channel."
    },
    "etch_l2_q3": {
        "correct": 0,
        "exp": "Because electron mass is $>10{,}000\times$ lighter than ions, electrons respond instantaneously to the RF cycle, charging the capacitive electrode negatively until ion and electron fluxes balance."
    },
    "etch_l3_q1": {
        "correct": 0,
        "exp": "ICP uses an inductive RF coil to generate high-density plasma ($10^{11}-10^{12}\\,\\text{cm}^{-3}$) without needing high electrode voltages; a separate RF bias on the wafer chuck independently tunes ion acceleration energy."
    },
    "etch_l3_q2": {
        "correct": 0,
        "exp": "Directional ion impact damages silicon surface lattice bonds, lowering reaction barriers and accelerating halogen radical chemical reactions by more than $10\times$ (ion-enhanced chemical etching)."
    },
    "etch_l3_q3": {
        "correct": 0,
        "exp": "Specular reflection from slightly tapered sidewalls redirects directional ions into the trench bottom corners, locally amplifying ion flux and digging deep grooves known as micro-trenches."
    },
    "etch_l4_q1": {
        "correct": 0,
        "exp": "In features with $AR > 10:1$, gas molecules collide primarily with sidewalls (Knudsen diffusion) rather than other gas molecules, severely choking radical arrival rates at the bottom."
    },
    "etch_l4_q2": {
        "correct": 0,
        "exp": "Macroloading is global reactant depletion across the full wafer area; microloading is localized pattern-density-dependent radical depletion between dense line arrays and open isolated tracks."
    },
    "etch_l4_q3": {
        "correct": 0,
        "exp": "Pulsed RF bias interrupts ion bombardment, providing periodic 'relaxation' intervals where volatile byproducts desorb and fresh etchant radicals diffuse down without ion-induced byproduct redeposition."
    },
    "etch_l5_q1": {
        "correct": 0,
        "exp": "Spontaneous thermal reaction of $F$ with $Si$ requires thermal activation energy ($E_a$); freezing the substrate to $-90^\\circ\\text{C}$ shuts down lateral chemical attack entirely, enabling pristine anisotropic etching with zero carbon polymer residue."
    },
    "etch_l5_q2": {
        "correct": 0,
        "exp": "When the layer being etched is consumed, its volatile byproducts disappear from the plasma; the corresponding spectral emission peaks drop abruptly, triggering automated endpoint algorithms to halt the plasma."
    },
    "etch_l5_q3": {
        "correct": 0,
        "exp": "Constructive and destructive interference between reflections from the receding top surface and stationary buried interface produces fringes spaced by optical thickness path difference $\\Delta d = \\lambda / (2n_{\\text{film}} \\cos\\theta)$."
    },
    "etch_l6_q1": {
        "correct": 0,
        "exp": "If $E_{\\text{ion}} < E_{\\text{desorb}}$, the chlorinated surface layer cannot desorb; if $E_{\\text{ion}} > E_{\\text{sputter}}$, pristine silicon is knocked out by pure physical sputtering, destroying self-limiting control."
    },
    "etch_l6_q2": {
        "correct": 0,
        "exp": "Thermal ALE uses sequential chemical reactions (e.g. $HF$ fluorination followed by $Sn(acac)_2$ ligand exchange) that yield volatile metal complexes without requiring directional ion momentum."
    },
    "etch_l6_q3": {
        "correct": 0,
        "exp": "ALE Synergy ($S_{ALE} = [EPC - (Chem + Phys)] / EPC$) measures how much of the etch per cycle arises exclusively from the coupled half-reactions; ideal ALE approaches $100\\%$ synergy."
    },
    "etch_l7_q1": {
        "correct": 0,
        "exp": "At low RF frequencies (e.g. 2 MHz), ion transit time across the sheath is faster than the RF period, allowing ions to experience the full peak-to-peak sheath voltage ($> 3\\,\\text{kV}$), achieving ultra-directional penetration."
    },
    "etch_l7_q2": {
        "correct": 0,
        "exp": "GAA nanosheet channels are only 3 to 5 nanometers thick; losing even 0.5 nm of silicon creates unacceptable transistor variability and quantum confinement shift across the microprocessor."
    },
    "etch_l7_q3": {
        "correct": 0,
        "exp": "Byproduct accumulation on chamber walls alters the radical loss probability ($\\gamma_{wall}$); WAC cycles use oxygen plasma to reset chamber walls to a standardized state, ensuring reproducible plasma chemistry."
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
        "title": "Carving Microscopic Canyons Mastery Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation."
    },
    "2": {
        "title": "RF Plasmas & Fluorocarbon Chemistries Mastery Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation."
    },
    "3": {
        "title": "ICP-RIE Physics & Profile Engineering Mastery Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation."
    },
    "4": {
        "title": "Aspect Ratio Dependent Etching (ARDE) & Loading Mastery Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of Level 4 (Academic Level 4 \u2022 Undergraduate (Freshman\u2013Sophomore)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "5": {
        "title": "Cryogenic Etch & Optical Emission Spectroscopy (OES) Mastery Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of Level 5 (Academic Level 5 \u2022 Advanced Undergraduate (Junior\u2013Senior)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "6": {
        "title": "Atomic Layer Etching (ALE) Kinetics Mastery Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for mastery of Level 6 (Academic Level 6 \u2022 Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation."
    },
    "7": {
        "title": "Frontier 3D NAND Drilling & GAA Nanosheet Release Mastery Certificate",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred for mastery of Level 7 (Academic Level 7 \u2022 Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsetc' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-ETC-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_etch_1() {

                        const pwr = parseFloat(document.getElementById('etc_bias_pwr_l1').value);
                        const t = parseFloat(document.getElementById('etc_time_l1').value);
                        
                        // Etch depth ~ (0.5 + pwr * 0.008) * t
                        const depth = ((0.5 + pwr * 0.008) * t).toFixed(1);
                        // Profile angle: 0W -> 55 deg (isotropic), 200W -> 90 deg
                        const angle = Math.min(90.0, 55.0 + (pwr / 200.0) * 35.0).toFixed(1);
                        let st = angle + '° (Near-Vertical Anisotropic)';
                        if (angle < 65) st = angle + '° (ISOTROPIC: Severe Undercut)';
                        
                        document.getElementById('etc_depth_l1').textContent = depth + ' nm';
                        document.getElementById('etc_profile_l1').textContent = st;
                    
}
function updateLab_etch_2() {

                        const pwr = parseFloat(document.getElementById('etc_rf_bias_l2').value);
                        const press = parseFloat(document.getElementById('etc_press_l2').value);
                        
                        // Vdc scales roughly with sqrt(pwr) and inversely with pressure
                        const vdc = -Math.round(28 * Math.sqrt(pwr) * Math.pow(20 / press, 0.35));
                        // Mean ion energy accounts for collisional sheath damping at higher pressure
                        const energy = Math.round(Math.abs(vdc) * (1 - press * 0.005));
                        
                        let st = energy + ' eV (High Anisotropy)';
                        if (press > 50) st = energy + ' eV (Collisional Sheath / Scatter)';
                        document.getElementById('etc_vdc_l2').textContent = vdc + ' V';
                        document.getElementById('etc_mean_energy_l2').textContent = st;
                    
}
function updateLab_etch_3() {

                        const icp = parseFloat(document.getElementById('etc_icp_pwr_l3').value);
                        const bias = parseFloat(document.getElementById('etc_bias_pwr_l3').value);
                        const c4f8 = parseFloat(document.getElementById('etc_f_ratio_l3').value);
                        
                        // Etch rate scales with plasma density (icp) and square root of bias
                        const r_etch = Math.round((icp * 0.22) * Math.sqrt(bias / 40.0) * (c4f8 / 1.5));
                        // Mask erosion rate scales faster with bias
                        const r_mask = Math.max(5, Math.round((bias * 0.28) * (icp / 1000.0) / (c4f8 * 0.8)));
                        const sel = (r_etch / r_mask).toFixed(1);
                        
                        let st = sel + ' : 1 (Robust Mask Survival)';
                        if (parseFloat(sel) < 6.0) st = sel + ' : 1 (WARNING: Severe Mask Faceting)';
                        document.getElementById('etc_etch_rate_l3').textContent = r_etch + ' nm/min';
                        document.getElementById('etc_sel_mask_l3').textContent = st;
                    
}
function updateLab_etch_4() {

                        const cd = parseFloat(document.getElementById('etc_cd_hole_l4').value);
                        const depth = parseFloat(document.getElementById('etc_target_depth_l4').value);
                        const press = parseFloat(document.getElementById('etc_press_arde_l4').value);
                        
                        const ar = (depth / cd).toFixed(1);
                        // Knudsen slowdown factor: R / R0 ~ 1 / (1 + 0.08 * ar * (1 + press/30))
                        const retention = (100.0 / (1.0 + 0.09 * parseFloat(ar) * (1.0 + press / 25.0))).toFixed(1);
                        
                        let st = ar + ' : 1 (High AR)';
                        if (parseFloat(ar) > 20) st = ar + ' : 1 (EXTREME: ARDE Pinch-off Risk)';
                        document.getElementById('etc_arde_ar_l4').textContent = st;
                        document.getElementById('etc_rate_ret_l4').textContent = retention + '% of Open-Field Rate';
                    
}
function updateLab_etch_5() {

                        const thick = parseFloat(document.getElementById('etc_oes_film_t_l5').value);
                        const T = parseFloat(document.getElementById('etc_cryo_t_l5').value);
                        const oe = parseFloat(document.getElementById('etc_overetch_l5').value) / 100.0;
                        
                        // Etch rate ~ 280 nm/min = 4.67 nm/sec
                        const r = 4.67 * (1.0 + (T + 60) * 0.002);
                        const t_ep = (thick / r).toFixed(1);
                        // Substrate loss during overetch
                        const t_oe = (parseFloat(t_ep) * oe).toFixed(1);
                        const sub_loss = (t_oe * 0.08).toFixed(1); // high selectivity 60:1
                        
                        document.getElementById('etc_time_to_ep_l5').textContent = t_ep + ' s (OES Triggered)';
                        document.getElementById('etc_under_loss_l5').textContent = sub_loss + ' nm (Substrate Erosion)';
                    
}
function updateLab_etch_6() {

                        const ev = parseFloat(document.getElementById('etc_ion_ev_l6').value);
                        const dose = parseFloat(document.getElementById('etc_cl2_dose_l6').value);
                        const N = parseFloat(document.getElementById('etc_cycles_l6').value);
                        
                        let epc = 1.25; // Angstroms/cycle
                        let syn = 98.0;
                        let st = 'Ideal Self-Limiting ALE Window';
                        
                        if (ev < 20) {
                            epc = 0.15;
                            syn = 45.0;
                            st = 'SUB-THRESHOLD: Sluggish Ion Desorption';
                        } else if (ev > 45) {
                            epc = (1.25 + (ev - 45) * 0.08).toFixed(2);
                            syn = Math.max(10, Math.round(98 - (ev - 45) * 3));
                            st = 'PHYSICAL SPUTTERING: Loss of Self-Limiting Control';
                        }
                        
                        const total_nm = (N * epc / 10.0).toFixed(2);
                        document.getElementById('etc_epc_out_l6').textContent = epc + ' Å/cycle (' + total_nm + ' nm total)';
                        document.getElementById('etc_synergy_l6').textContent = syn + '% (' + st + ')';
                    
}
function updateLab_etch_7() {

                        const v_kv = parseFloat(document.getElementById('etc_bias_v_l7').value);
                        const layers = parseFloat(document.getElementById('etc_layers_l7').value);
                        const pulse = document.getElementById('etc_pulsing_l7').value.includes('Synchronized');
                        
                        // Depth ~ layers * 32 nm
                        const depth_um = (layers * 0.032).toFixed(1);
                        const ar = Math.round(depth_um * 1000 / 80.0);
                        
                        // Tilt error depends on bias collimation and pulsing (charging neutralization)
                        let tilt = (5.2 / v_kv).toFixed(1);
                        if (!pulse) tilt = (parseFloat(tilt) * 2.8).toFixed(1);
                        
                        let st = tilt + ' nm (Aligned)';
                        if (parseFloat(tilt) > 4.0) st = tilt + ' nm (CRITICAL: Hole Distortion / Short)';
                        document.getElementById('etc_har_depth_l7').textContent = depth_um + ' µm (AR = ' + ar + ':1)';
                        document.getElementById('etc_tilt_err_l7').textContent = st;
                    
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
    updateLab_etch_1();
    updateLab_etch_2();
    updateLab_etch_3();
    updateLab_etch_4();
    updateLab_etch_5();
    updateLab_etch_6();
    updateLab_etch_7();
    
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
