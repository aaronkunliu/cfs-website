<?php
// CFS Upper-Deck ONON Stack Deposition
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Upper-Deck ONON Stack Deposition | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Upper-Deck ONON Stack Deposition: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring upper-deck alternating SiO2/Si3N4 deposition, active wordline tiers, string select gate (SSG) tiers, top dummy wordlines, cumulative film stress across 200–300 total layers, wafer bow mitigation (>6µm physical stack), and deck interface adhesion for 3D NAND.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/nandflowupperdeckstack.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Upper-Deck ONON Stack Deposition | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring upper-deck alternating SiO2/Si3N4 deposition, active wordline tiers, string select gate (SSG) tiers, top dummy wordlines, cumulative film stress across 200–300 total layers, wafer bow mitigation (>6µm physical stack), and deck interface adhesion for 3D NAND.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/nandflowupperdeckstack.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/nandflowupperdeckstack.php" style="color: #76b900; font-weight: 700;">Upper-Deck ONON Stack Deposition <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Upper-Deck 100+ Layer Superlattice
    </div>
    <h1>Upper-Deck ONON Stack Deposition</h1>
    <p>7-level masterclass exploring upper-deck alternating SiO2/Si3N4 deposition, active wordline tiers, string select gate (SSG) tiers, top dummy wordlines, cumulative film stress across 200–300 total layers, wafer bow mitigation (>6µm physical stack), and deck interface adhesion for 3D NAND.</p>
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

<!-- LEVEL 1: 3D NAND FOUNDATIONS & FLASH MEMORY INTUITION -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">3D NAND Foundations & Flash Memory Intuition</div>
            <div class="level-subtitle">Understand how ultra-pure silica is transformed into monolithic 300mm wafers, microscopic charge-trap flash cells, and vertical skyscraper memory strings.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Upper-Deck Architecture: Continuing the Superlattice up to 200–300+ Tiers</h3>
                <p>Comprehensive analysis of upper-deck architecture: continuing the superlattice up to 200–300+ tiers detailing physical mechanics, tool kinematics, and fundamental 3D NAND cleanroom parameters.</p>
                <p>Advanced process integration ensures sub-nanometer critical dimension tolerances, zero-defect contamination margins, and optimal non-volatile charge retention.</p>
                <ul>
                    <li>Upper-Deck Architecture: Continuing the Superlattice up to 200–300+ Tiers: Critical process parameter dictating memory tier integrity and string electrical characteristics.</li><li>Process Window Optimization: Maximizing exposure, etch, deposition, and polishing margins to maintain Cpk &gt; 1.67.</li><li>Defect Mitigation: Eliminating micro-voids, crystalline dislocations, and high-aspect-ratio seam collapses.</li><li>Cross-Flow Compatibility: Ensuring thermal budget conservation and zero cross-contamination across multi-deck modules.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Total Stack Height } H_{\text{total}} = H_{\text{lower}} + H_{\text{upper}} \approx 6\text{-}9 \ \mu\text{m}, \quad N_{\text{total}} \ge 200 \text{ tiers}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>String Select Gate (SSG) Multi-Tier Placement at Top of Stack</h3>
                <p>Advanced process integration ensures sub-nanometer critical dimension tolerances, zero-defect contamination margins, and optimal non-volatile charge retention.</p>
                <p>Metrology, statistical process control (SPC Cpk &gt; 1.67), inline inspection, and physical compact models enable high-volume manufacturing yield across 300mm wafers.</p>
                <ul>
                    <li>String Select Gate (SSG) Multi-Tier Placement at Top of Stack: Rigorous in-situ optical emission spectroscopy and automated tool telemetry.</li><li>Charge-Trap Integrity: Passivating dielectric interfaces to suppress charge leakage and pass disturb.</li><li>Thermal Budget Management: Preventing dopant deactivation and wafer warpage across 200+ alternating layers.</li><li>Yield Impact: Direct correlation between unit step CD uniformity and total good die per wafer (DPW).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{sheet}} = \frac{\rho}{t}, \quad \text{Aspect Ratio} = \frac{H_{\text{hole}}}{D_{\text{hole}}} > 70, \quad \Delta V_{\text{th}}(t) \propto -S \log\left(1 + \frac{t}{t_0}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Upper Dummy Wordlines for Edge-Field Passivation</h3>
                <p>Metrology, statistical process control (SPC Cpk &gt; 1.67), inline inspection, and physical compact models enable high-volume manufacturing yield across 300mm wafers.</p>
                <p>Comprehensive analysis of upper-deck architecture: continuing the superlattice up to 200–300+ tiers detailing physical mechanics, tool kinematics, and fundamental 3D NAND cleanroom parameters.</p>
                <ul>
                    <li>Upper Dummy Wordlines for Edge-Field Passivation: Industry sign-off criteria and JEDEC/SEMI non-volatile flash compliance standards.</li><li>Defect Density Screening: In-line broadband plasma inspection and automated SEM defect review (ADR).</li><li>Statistical Process Control: Automated run-to-run (R2R) feedback loops adjusting tool recipes in real time.</li><li>High-Volume Manufacturing: Driving yield learning curves from early engineering tape-out to &gt;95% mature wafer yield.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Y = e^{-A \cdot D_0}, \quad V_{\text{th,window}} = V_{\text{th,P}} - V_{\text{th,E}}, \quad \text{MTTF} \propto \frac{1}{J^n} \exp\left(\frac{E_a}{k_B T}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">L1 Virtual Fab Simulation: Upper-Deck ONON Stack Deposition</div>
            <div class="lab-subtitle">Configure tool parameters for upper-deck onon stack deposition at Academic Level 1. Evaluate real-time physical compact modeling and yield impact across 300mm multi-deck production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper-Deck PECVD Run Time</span><span class="ctrl-val" id="ctrl_nandflowupperdeckstack_1_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_nandflowupperdeckstack_1_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_nandflowupperdeckstack_1_1_val').innerText = this.value + 'a.u.'; updateLab_nandflowupperdeckstack_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Deposition Station Sequence</span><span class="ctrl-val" id="ctrl_nandflowupperdeckstack_1_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_nandflowupperdeckstack_1_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_nandflowupperdeckstack_1_2_val').innerText = this.value + 'a.u.'; updateLab_nandflowupperdeckstack_1();">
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
                <div class="ro-label">Total Physical Thickness (µm)</div>
                <div class="ro-val" id="ro_nandflowupperdeckstack_1_1">100.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Upper Tier Count</div>
                <div class="ro-val" id="ro_nandflowupperdeckstack_1_2">92.00%</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l1_q1">
            <div class="quiz-q-text">In Upper-Deck ONON Stack Deposition, what is the primary physical objective of Upper-Deck Architecture: Continuing the Superlattice up to 200–300+ Tiers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l1_q1', 0)">A) Establishing precise physical dimensions, baseline material properties, and defect-free execution for upper-deck architecture: continuing the superlattice up to 200–300+ tiers</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l1_q1', 1)">B) Thermally driven dopant deactivation exceeding solid solubility limits during baseline upper-deck architecture: continuing the superlattice up to 200–300+ tiers</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l1_q1', 2)">C) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l1_q1', 3)">D) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs String Select Gate (SSG) Multi-Tier Placement at Top of Stack?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l1_q2', 0)">A) Establishing precise physical dimensions, baseline material properties, and defect-free execution for string select gate (ssg) multi-tier placement at top of stack</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l1_q2', 1)">B) Thermally driven dopant deactivation exceeding solid solubility limits during baseline string select gate (ssg) multi-tier placement at top of stack</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l1_q2', 2)">C) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l1_q2', 3)">D) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Upper Dummy Wordlines for Edge-Field Passivation essential to establishing baseline wafer functionality in Upper-Deck ONON Stack Deposition?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l1_q3', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline upper dummy wordlines for edge-field passivation</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l1_q3', 1)">B) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l1_q3', 2)">C) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l1_q3', 3)">D) Establishing precise physical dimensions, baseline material properties, and defect-free execution for upper dummy wordlines for edge-field passivation</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Level 1 Completed: Upper-Deck ONON Stack Deposition Foundations Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in upper-deck onon stack deposition.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsnfluds2011_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: REPLACEMENT-GATE ARCHITECTURE & CHRONOLOGICAL FLOW -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Replacement-Gate Architecture & Chronological Flow</div>
            <div class="level-subtitle">Explore the chronological progression of 3D NAND fabs: alternating oxide/nitride stacks, deep vertical channel holes, staircase terracing, slit trenches, and replacement metal wordlines.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Inter-Deck Adhesion Physics & Preventing Delamination</h3>
                <p>Comprehensive analysis of inter-deck adhesion physics & preventing delamination detailing physical mechanics, tool kinematics, and fundamental 3D NAND cleanroom parameters.</p>
                <p>Advanced process integration ensures sub-nanometer critical dimension tolerances, zero-defect contamination margins, and optimal non-volatile charge retention.</p>
                <ul>
                    <li>Inter-Deck Adhesion Physics & Preventing Delamination: Critical process parameter dictating memory tier integrity and string electrical characteristics.</li><li>Process Window Optimization: Maximizing exposure, etch, deposition, and polishing margins to maintain Cpk &gt; 1.67.</li><li>Defect Mitigation: Eliminating micro-voids, crystalline dislocations, and high-aspect-ratio seam collapses.</li><li>Cross-Flow Compatibility: Ensuring thermal budget conservation and zero cross-contamination across multi-deck modules.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$G_c = \frac{21(1-\nu^2) M^2}{4 E b^2 h^3} > 5.0 \text{ J/m}^2 \implies \text{Zero Delamination / Spalling}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Thermal Expansion Mismatch across Massive Dielectric Stacks</h3>
                <p>Advanced process integration ensures sub-nanometer critical dimension tolerances, zero-defect contamination margins, and optimal non-volatile charge retention.</p>
                <p>Metrology, statistical process control (SPC Cpk &gt; 1.67), inline inspection, and physical compact models enable high-volume manufacturing yield across 300mm wafers.</p>
                <ul>
                    <li>Thermal Expansion Mismatch across Massive Dielectric Stacks: Rigorous in-situ optical emission spectroscopy and automated tool telemetry.</li><li>Charge-Trap Integrity: Passivating dielectric interfaces to suppress charge leakage and pass disturb.</li><li>Thermal Budget Management: Preventing dopant deactivation and wafer warpage across 200+ alternating layers.</li><li>Yield Impact: Direct correlation between unit step CD uniformity and total good die per wafer (DPW).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{sheet}} = \frac{\rho}{t}, \quad \text{Aspect Ratio} = \frac{H_{\text{hole}}}{D_{\text{hole}}} > 70, \quad \Delta V_{\text{th}}(t) \propto -S \log\left(1 + \frac{t}{t_0}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Critical Adhesion Energy Measurement via 4-Point Bending</h3>
                <p>Metrology, statistical process control (SPC Cpk &gt; 1.67), inline inspection, and physical compact models enable high-volume manufacturing yield across 300mm wafers.</p>
                <p>Comprehensive analysis of inter-deck adhesion physics & preventing delamination detailing physical mechanics, tool kinematics, and fundamental 3D NAND cleanroom parameters.</p>
                <ul>
                    <li>Critical Adhesion Energy Measurement via 4-Point Bending: Industry sign-off criteria and JEDEC/SEMI non-volatile flash compliance standards.</li><li>Defect Density Screening: In-line broadband plasma inspection and automated SEM defect review (ADR).</li><li>Statistical Process Control: Automated run-to-run (R2R) feedback loops adjusting tool recipes in real time.</li><li>High-Volume Manufacturing: Driving yield learning curves from early engineering tape-out to &gt;95% mature wafer yield.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Y = e^{-A \cdot D_0}, \quad V_{\text{th,window}} = V_{\text{th,P}} - V_{\text{th,E}}, \quad \text{MTTF} \propto \frac{1}{J^n} \exp\left(\frac{E_a}{k_B T}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">L2 Virtual Fab Simulation: Upper-Deck ONON Stack Deposition</div>
            <div class="lab-subtitle">Configure tool parameters for upper-deck onon stack deposition at Academic Level 2. Evaluate real-time physical compact modeling and yield impact across 300mm multi-deck production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Interface Adhesion Layer Chemistry</span><span class="ctrl-val" id="ctrl_nandflowupperdeckstack_2_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_nandflowupperdeckstack_2_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_nandflowupperdeckstack_2_1_val').innerText = this.value + 'a.u.'; updateLab_nandflowupperdeckstack_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chamber RF Bias (W)</span><span class="ctrl-val" id="ctrl_nandflowupperdeckstack_2_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_nandflowupperdeckstack_2_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_nandflowupperdeckstack_2_2_val').innerText = this.value + 'a.u.'; updateLab_nandflowupperdeckstack_2();">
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
                <div class="ro-label">Adhesion Toughness (J/m²)</div>
                <div class="ro-val" id="ro_nandflowupperdeckstack_2_1">100.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Delamination Defect Rate</div>
                <div class="ro-val" id="ro_nandflowupperdeckstack_2_2">92.00%</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in Upper-Deck ONON Stack Deposition, which parameter window is critical when executing Inter-Deck Adhesion Physics & Preventing Delamination?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l2_q1', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l2_q1', 1)">B) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l2_q1', 2)">C) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for inter-deck adhesion physics & preventing delamination</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l2_q1', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Thermal Expansion Mismatch across Massive Dielectric Stacks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l2_q2', 0)">A) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for thermal expansion mismatch across massive dielectric stacks</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l2_q2', 1)">B) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l2_q2', 2)">C) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l2_q2', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during Critical Adhesion Energy Measurement via 4-Point Bending to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l2_q3', 0)">A) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for critical adhesion energy measurement via 4-point bending</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l2_q3', 1)">B) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l2_q3', 2)">C) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l2_q3', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Level 2 Completed: Upper-Deck ONON Stack Deposition Process Integration Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in upper-deck onon stack deposition.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsnfluds2012_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: MATERIALS SCIENCE, HIGH-ASPECT ETCH & THIN-FILM SUPERLATTICES -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Materials Science, High-Aspect Etch & Thin-Film Superlattices</div>
            <div class="level-subtitle">Master cryogenic fluorocarbon plasma etching (>70:1 AR), ALD charge-trap nanolaminates, lateral selective nitride removal in hot phosphoric acid, and CVD tungsten fill.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Cumulative Film Stress Across 6µm+ Composite Multi-Deck</h3>
                <p>Comprehensive analysis of cumulative film stress across 6µm+ composite multi-deck detailing physical mechanics, tool kinematics, and fundamental 3D NAND cleanroom parameters.</p>
                <p>Advanced process integration ensures sub-nanometer critical dimension tolerances, zero-defect contamination margins, and optimal non-volatile charge retention.</p>
                <ul>
                    <li>Cumulative Film Stress Across 6µm+ Composite Multi-Deck: Critical process parameter dictating memory tier integrity and string electrical characteristics.</li><li>Process Window Optimization: Maximizing exposure, etch, deposition, and polishing margins to maintain Cpk &gt; 1.67.</li><li>Defect Mitigation: Eliminating micro-voids, crystalline dislocations, and high-aspect-ratio seam collapses.</li><li>Cross-Flow Compatibility: Ensuring thermal budget conservation and zero cross-contamination across multi-deck modules.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{peel}} = \tau_{\text{shear}} \frac{h_{\text{stack}}}{t_{\text{substrate}}} \sqrt{\frac{E_{\text{film}}}{E_{\text{sub}}}}, \quad \text{Wafer Warp} < 40 \ \mu\text{m}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Nonlinear Elastic Deformation & Edge Peeling Stresses</h3>
                <p>Advanced process integration ensures sub-nanometer critical dimension tolerances, zero-defect contamination margins, and optimal non-volatile charge retention.</p>
                <p>Metrology, statistical process control (SPC Cpk &gt; 1.67), inline inspection, and physical compact models enable high-volume manufacturing yield across 300mm wafers.</p>
                <ul>
                    <li>Nonlinear Elastic Deformation & Edge Peeling Stresses: Rigorous in-situ optical emission spectroscopy and automated tool telemetry.</li><li>Charge-Trap Integrity: Passivating dielectric interfaces to suppress charge leakage and pass disturb.</li><li>Thermal Budget Management: Preventing dopant deactivation and wafer warpage across 200+ alternating layers.</li><li>Yield Impact: Direct correlation between unit step CD uniformity and total good die per wafer (DPW).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{sheet}} = \frac{\rho}{t}, \quad \text{Aspect Ratio} = \frac{H_{\text{hole}}}{D_{\text{hole}}} > 70, \quad \Delta V_{\text{th}}(t) \propto -S \log\left(1 + \frac{t}{t_0}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Active Stress Compensation via Tuned Stoichiometry in Upper Layers</h3>
                <p>Metrology, statistical process control (SPC Cpk &gt; 1.67), inline inspection, and physical compact models enable high-volume manufacturing yield across 300mm wafers.</p>
                <p>Comprehensive analysis of cumulative film stress across 6µm+ composite multi-deck detailing physical mechanics, tool kinematics, and fundamental 3D NAND cleanroom parameters.</p>
                <ul>
                    <li>Active Stress Compensation via Tuned Stoichiometry in Upper Layers: Industry sign-off criteria and JEDEC/SEMI non-volatile flash compliance standards.</li><li>Defect Density Screening: In-line broadband plasma inspection and automated SEM defect review (ADR).</li><li>Statistical Process Control: Automated run-to-run (R2R) feedback loops adjusting tool recipes in real time.</li><li>High-Volume Manufacturing: Driving yield learning curves from early engineering tape-out to &gt;95% mature wafer yield.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Y = e^{-A \cdot D_0}, \quad V_{\text{th,window}} = V_{\text{th,P}} - V_{\text{th,E}}, \quad \text{MTTF} \propto \frac{1}{J^n} \exp\left(\frac{E_a}{k_B T}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">L3 Virtual Fab Simulation: Upper-Deck ONON Stack Deposition</div>
            <div class="lab-subtitle">Configure tool parameters for upper-deck onon stack deposition at Academic Level 3. Evaluate real-time physical compact modeling and yield impact across 300mm multi-deck production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Upper Nitride SiH4/NH3 Ratio</span><span class="ctrl-val" id="ctrl_nandflowupperdeckstack_3_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_nandflowupperdeckstack_3_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_nandflowupperdeckstack_3_1_val').innerText = this.value + 'a.u.'; updateLab_nandflowupperdeckstack_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Backside Compensation Film</span><span class="ctrl-val" id="ctrl_nandflowupperdeckstack_3_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_nandflowupperdeckstack_3_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_nandflowupperdeckstack_3_2_val').innerText = this.value + 'a.u.'; updateLab_nandflowupperdeckstack_3();">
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
                <div class="ro-label">Wafer Bow Metric (µm)</div>
                <div class="ro-val" id="ro_nandflowupperdeckstack_3_1">100.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Shear Stress at Interface (MPa)</div>
                <div class="ro-val" id="ro_nandflowupperdeckstack_3_2">92.00%</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence Cumulative Film Stress Across 6µm+ Composite Multi-Deck?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l3_q1', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l3_q1', 1)">B) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l3_q1', 2)">C) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l3_q1', 3)">D) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to cumulative film stress across 6µm+ composite multi-deck</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Nonlinear Elastic Deformation & Edge Peeling Stresses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l3_q2', 0)">A) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to nonlinear elastic deformation & edge peeling stresses</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l3_q2', 1)">B) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l3_q2', 2)">C) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l3_q2', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Active Stress Compensation via Tuned Stoichiometry in Upper Layers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l3_q3', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l3_q3', 1)">B) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l3_q3', 2)">C) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to active stress compensation via tuned stoichiometry in upper layers</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l3_q3', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Level 3 Completed: Upper-Deck ONON Stack Deposition Materials & Superlattices Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in upper-deck onon stack deposition.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsnfluds2013_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SOLID-STATE DEVICE PHYSICS, QUANTUM TUNNELING & ELECTROSTATICS -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate Lower-Division</div>
            <div class="level-title">Solid-State Device Physics, Quantum Tunneling & Electrostatics</div>
            <div class="level-subtitle">Analyze Fowler-Nordheim quantum tunneling kinetics, bandgap-engineered tunnel stacks, trap retention kinetics, Stoney wafer bow mechanics, and threshold voltage shifts.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Layer Thickness Drift Elimination over Multi-Hour Deposition Runs</h3>
                <p>Comprehensive analysis of layer thickness drift elimination over multi-hour deposition runs detailing physical mechanics, tool kinematics, and fundamental 3D NAND cleanroom parameters.</p>
                <p>Advanced process integration ensures sub-nanometer critical dimension tolerances, zero-defect contamination margins, and optimal non-volatile charge retention.</p>
                <ul>
                    <li>Layer Thickness Drift Elimination over Multi-Hour Deposition Runs: Critical process parameter dictating memory tier integrity and string electrical characteristics.</li><li>Process Window Optimization: Maximizing exposure, etch, deposition, and polishing margins to maintain Cpk &gt; 1.67.</li><li>Defect Mitigation: Eliminating micro-voids, crystalline dislocations, and high-aspect-ratio seam collapses.</li><li>Cross-Flow Compatibility: Ensuring thermal budget conservation and zero cross-contamination across multi-deck modules.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dt}{dN} \approx 0 \implies \Delta t_{\text{layer}}(N=1) = \Delta t_{\text{layer}}(N=200) \pm 0.3 \text{ nm}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>In-Situ Optical Emission Feedback & RF Generator Power Trimming</h3>
                <p>Advanced process integration ensures sub-nanometer critical dimension tolerances, zero-defect contamination margins, and optimal non-volatile charge retention.</p>
                <p>Metrology, statistical process control (SPC Cpk &gt; 1.67), inline inspection, and physical compact models enable high-volume manufacturing yield across 300mm wafers.</p>
                <ul>
                    <li>In-Situ Optical Emission Feedback & RF Generator Power Trimming: Rigorous in-situ optical emission spectroscopy and automated tool telemetry.</li><li>Charge-Trap Integrity: Passivating dielectric interfaces to suppress charge leakage and pass disturb.</li><li>Thermal Budget Management: Preventing dopant deactivation and wafer warpage across 200+ alternating layers.</li><li>Yield Impact: Direct correlation between unit step CD uniformity and total good die per wafer (DPW).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{sheet}} = \frac{\rho}{t}, \quad \text{Aspect Ratio} = \frac{H_{\text{hole}}}{D_{\text{hole}}} > 70, \quad \Delta V_{\text{th}}(t) \propto -S \log\left(1 + \frac{t}{t_0}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Gas Line Temperature Control and Precursor Delivery Stability</h3>
                <p>Metrology, statistical process control (SPC Cpk &gt; 1.67), inline inspection, and physical compact models enable high-volume manufacturing yield across 300mm wafers.</p>
                <p>Comprehensive analysis of layer thickness drift elimination over multi-hour deposition runs detailing physical mechanics, tool kinematics, and fundamental 3D NAND cleanroom parameters.</p>
                <ul>
                    <li>Gas Line Temperature Control and Precursor Delivery Stability: Industry sign-off criteria and JEDEC/SEMI non-volatile flash compliance standards.</li><li>Defect Density Screening: In-line broadband plasma inspection and automated SEM defect review (ADR).</li><li>Statistical Process Control: Automated run-to-run (R2R) feedback loops adjusting tool recipes in real time.</li><li>High-Volume Manufacturing: Driving yield learning curves from early engineering tape-out to &gt;95% mature wafer yield.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Y = e^{-A \cdot D_0}, \quad V_{\text{th,window}} = V_{\text{th,P}} - V_{\text{th,E}}, \quad \text{MTTF} \propto \frac{1}{J^n} \exp\left(\frac{E_a}{k_B T}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">L4 Virtual Fab Simulation: Upper-Deck ONON Stack Deposition</div>
            <div class="lab-subtitle">Configure tool parameters for upper-deck onon stack deposition at Academic Level 4. Evaluate real-time physical compact modeling and yield impact across 300mm multi-deck production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Mass Flow Controller Calibration</span><span class="ctrl-val" id="ctrl_nandflowupperdeckstack_4_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_nandflowupperdeckstack_4_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_nandflowupperdeckstack_4_1_val').innerText = this.value + 'a.u.'; updateLab_nandflowupperdeckstack_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Showerhead Temperature (°C)</span><span class="ctrl-val" id="ctrl_nandflowupperdeckstack_4_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_nandflowupperdeckstack_4_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_nandflowupperdeckstack_4_2_val').innerText = this.value + 'a.u.'; updateLab_nandflowupperdeckstack_4();">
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
                <div class="ro-label">Top-to-Bottom Layer Delta (nm)</div>
                <div class="ro-val" id="ro_nandflowupperdeckstack_4_1">100.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Cpk of Layer Thickness</div>
                <div class="ro-val" id="ro_nandflowupperdeckstack_4_2">92.00%</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Layer Thickness Drift Elimination over Multi-Hour Deposition Runs, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l4_q1', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l4_q1', 1)">B) Physical rate kinetics and boundary conditions represented by $\frac{dt}{dN} \approx 0 \implies \Delta t_{\text{layer}}(N=1) = \Delta t_{\text{layer}}(N=200) \pm 0.3 \text{ nm}$</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l4_q1', 2)">C) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l4_q1', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l4_q2">
            <div class="quiz-q-text">How does multi-temperature wafer testing and non-volatile trimming eliminate sensor offset drift across automotive temperature ranges (-40°C to +125°C)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l4_q2', 0)">A) The prober physically bends the silicon proof mass with diamond needles until it stops moving</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l4_q2', 1)">B) Sensors are probed at multiple thermal setpoints to measure drift polynomial coefficients, which are permanently burned into on-chip eFuses/OTP to calibrate digital compensation registers</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l4_q2', 2)">C) Liquid thermal grease is permanently encapsulated inside the sensor package to maintain constant temperature</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l4_q2', 3)">D) Sensors that fail thermal specs are discarded without analyzing calibration polynomial coefficients</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Gas Line Temperature Control and Precursor Delivery Stability, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l4_q3', 0)">A) Physical rate kinetics and boundary conditions represented by $\frac{dt}{dN} \approx 0 \implies \Delta t_{\text{layer}}(N=1) = \Delta t_{\text{layer}}(N=200) \pm 0.3 \text{ nm}$</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l4_q3', 1)">B) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l4_q3', 2)">C) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l4_q3', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Level 4 Completed: Upper-Deck ONON Stack Deposition Device Physics & Kinetics Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in upper-deck onon stack deposition.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsnfluds2014_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: MULTI-DECK INTEGRATION, STAIRCASE TERRACING & PROCESS WINDOWS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Undergraduate Upper-Division</div>
            <div class="level-title">Multi-Deck Integration, Staircase Terracing & Process Windows</div>
            <div class="level-subtitle">Examine dual-deck interface alignment, multi-depth contact etching without punch-through, string select gate isolation, and stress balance across 200+ layer stacks.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Upper Stack Dielectric Cap Deposition (Thick Oxide/SiN Hardmask Base)</h3>
                <p>Comprehensive analysis of upper stack dielectric cap deposition (thick oxide/sin hardmask base) detailing physical mechanics, tool kinematics, and fundamental 3D NAND cleanroom parameters.</p>
                <p>Advanced process integration ensures sub-nanometer critical dimension tolerances, zero-defect contamination margins, and optimal non-volatile charge retention.</p>
                <ul>
                    <li>Upper Stack Dielectric Cap Deposition (Thick Oxide/SiN Hardmask Base): Critical process parameter dictating memory tier integrity and string electrical characteristics.</li><li>Process Window Optimization: Maximizing exposure, etch, deposition, and polishing margins to maintain Cpk &gt; 1.67.</li><li>Defect Mitigation: Eliminating micro-voids, crystalline dislocations, and high-aspect-ratio seam collapses.</li><li>Cross-Flow Compatibility: Ensuring thermal budget conservation and zero cross-contamination across multi-deck modules.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{cap}} \approx 200\text{-}500 \text{ nm}, \quad T_{\text{densify}} \approx 650\text{-}750^\circ\text{C}, \quad \text{Blister Defect Count} = 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Densification Heat Treatment in Rapid Thermal Furnace</h3>
                <p>Advanced process integration ensures sub-nanometer critical dimension tolerances, zero-defect contamination margins, and optimal non-volatile charge retention.</p>
                <p>Metrology, statistical process control (SPC Cpk &gt; 1.67), inline inspection, and physical compact models enable high-volume manufacturing yield across 300mm wafers.</p>
                <ul>
                    <li>Densification Heat Treatment in Rapid Thermal Furnace: Rigorous in-situ optical emission spectroscopy and automated tool telemetry.</li><li>Charge-Trap Integrity: Passivating dielectric interfaces to suppress charge leakage and pass disturb.</li><li>Thermal Budget Management: Preventing dopant deactivation and wafer warpage across 200+ alternating layers.</li><li>Yield Impact: Direct correlation between unit step CD uniformity and total good die per wafer (DPW).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{sheet}} = \frac{\rho}{t}, \quad \text{Aspect Ratio} = \frac{H_{\text{hole}}}{D_{\text{hole}}} > 70, \quad \Delta V_{\text{th}}(t) \propto -S \log\left(1 + \frac{t}{t_0}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Hydrogen Outgassing Control to Prevent Blistering</h3>
                <p>Metrology, statistical process control (SPC Cpk &gt; 1.67), inline inspection, and physical compact models enable high-volume manufacturing yield across 300mm wafers.</p>
                <p>Comprehensive analysis of upper stack dielectric cap deposition (thick oxide/sin hardmask base) detailing physical mechanics, tool kinematics, and fundamental 3D NAND cleanroom parameters.</p>
                <ul>
                    <li>Hydrogen Outgassing Control to Prevent Blistering: Industry sign-off criteria and JEDEC/SEMI non-volatile flash compliance standards.</li><li>Defect Density Screening: In-line broadband plasma inspection and automated SEM defect review (ADR).</li><li>Statistical Process Control: Automated run-to-run (R2R) feedback loops adjusting tool recipes in real time.</li><li>High-Volume Manufacturing: Driving yield learning curves from early engineering tape-out to &gt;95% mature wafer yield.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Y = e^{-A \cdot D_0}, \quad V_{\text{th,window}} = V_{\text{th,P}} - V_{\text{th,E}}, \quad \text{MTTF} \propto \frac{1}{J^n} \exp\left(\frac{E_a}{k_B T}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">L5 Virtual Fab Simulation: Upper-Deck ONON Stack Deposition</div>
            <div class="lab-subtitle">Configure tool parameters for upper-deck onon stack deposition at Academic Level 5. Evaluate real-time physical compact modeling and yield impact across 300mm multi-deck production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cap Oxide Silane Flow</span><span class="ctrl-val" id="ctrl_nandflowupperdeckstack_5_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_nandflowupperdeckstack_5_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_nandflowupperdeckstack_5_1_val').innerText = this.value + 'a.u.'; updateLab_nandflowupperdeckstack_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ramp Rate (°C/s)</span><span class="ctrl-val" id="ctrl_nandflowupperdeckstack_5_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_nandflowupperdeckstack_5_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_nandflowupperdeckstack_5_2_val').innerText = this.value + 'a.u.'; updateLab_nandflowupperdeckstack_5();">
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
                <div class="ro-label">Cap Oxide Density (g/cm³)</div>
                <div class="ro-val" id="ro_nandflowupperdeckstack_5_1">100.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Blistering Inspection Count</div>
                <div class="ro-val" id="ro_nandflowupperdeckstack_5_2">92.00%</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Upper Stack Dielectric Cap Deposition (Thick Oxide/SiN Hardmask Base)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l5_q1', 0)">A) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during upper stack dielectric cap deposition (thick oxide/sin hardmask base)</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l5_q1', 1)">B) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l5_q1', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l5_q1', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Densification Heat Treatment in Rapid Thermal Furnace?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l5_q2', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l5_q2', 1)">B) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l5_q2', 2)">C) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during densification heat treatment in rapid thermal furnace</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l5_q2', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Hydrogen Outgassing Control to Prevent Blistering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l5_q3', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l5_q3', 1)">B) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l5_q3', 2)">C) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during hydrogen outgassing control to prevent blistering</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l5_q3', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Level 5 Completed: Upper-Deck ONON Stack Deposition Multi-Deck Engineering Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in upper-deck onon stack deposition.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsnfluds2015_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: CUA, XTACKING DIRECT BONDING, MEMORY SORT PROBE & YIELD -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Graduate / Master's</div>
            <div class="level-title">CuA, Xtacking Direct Bonding, Memory Sort Probe & Yield</div>
            <div class="level-subtitle">Investigate CMOS under array (CuA), sub-100nm Cu-Cu hybrid bonding (Xtacking), ISPP programming dynamics (TLC/QLC), disturb screening, and laser/eFuse redundancy repair.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Automated High-Speed Spectroscopic Ellipsometry of 200+ Layers</h3>
                <p>Comprehensive analysis of automated high-speed spectroscopic ellipsometry of 200+ layers detailing physical mechanics, tool kinematics, and fundamental 3D NAND cleanroom parameters.</p>
                <p>Advanced process integration ensures sub-nanometer critical dimension tolerances, zero-defect contamination margins, and optimal non-volatile charge retention.</p>
                <ul>
                    <li>Automated High-Speed Spectroscopic Ellipsometry of 200+ Layers: Critical process parameter dictating memory tier integrity and string electrical characteristics.</li><li>Process Window Optimization: Maximizing exposure, etch, deposition, and polishing margins to maintain Cpk &gt; 1.67.</li><li>Defect Mitigation: Eliminating micro-voids, crystalline dislocations, and high-aspect-ratio seam collapses.</li><li>Cross-Flow Compatibility: Ensuring thermal budget conservation and zero cross-contamination across multi-deck modules.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Optical Inversion Confidence } R^2 > 0.995, \quad \text{Measurement Time } < 45 \text{ seconds/wafer}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Machine Learning Layer-by-Layer Optical Inversion Algorithms</h3>
                <p>Advanced process integration ensures sub-nanometer critical dimension tolerances, zero-defect contamination margins, and optimal non-volatile charge retention.</p>
                <p>Metrology, statistical process control (SPC Cpk &gt; 1.67), inline inspection, and physical compact models enable high-volume manufacturing yield across 300mm wafers.</p>
                <ul>
                    <li>Machine Learning Layer-by-Layer Optical Inversion Algorithms: Rigorous in-situ optical emission spectroscopy and automated tool telemetry.</li><li>Charge-Trap Integrity: Passivating dielectric interfaces to suppress charge leakage and pass disturb.</li><li>Thermal Budget Management: Preventing dopant deactivation and wafer warpage across 200+ alternating layers.</li><li>Yield Impact: Direct correlation between unit step CD uniformity and total good die per wafer (DPW).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{sheet}} = \frac{\rho}{t}, \quad \text{Aspect Ratio} = \frac{H_{\text{hole}}}{D_{\text{hole}}} > 70, \quad \Delta V_{\text{th}}(t) \propto -S \log\left(1 + \frac{t}{t_0}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Full-Wafer Map of Cumulative Stack Height and Uniformity</h3>
                <p>Metrology, statistical process control (SPC Cpk &gt; 1.67), inline inspection, and physical compact models enable high-volume manufacturing yield across 300mm wafers.</p>
                <p>Comprehensive analysis of automated high-speed spectroscopic ellipsometry of 200+ layers detailing physical mechanics, tool kinematics, and fundamental 3D NAND cleanroom parameters.</p>
                <ul>
                    <li>Full-Wafer Map of Cumulative Stack Height and Uniformity: Industry sign-off criteria and JEDEC/SEMI non-volatile flash compliance standards.</li><li>Defect Density Screening: In-line broadband plasma inspection and automated SEM defect review (ADR).</li><li>Statistical Process Control: Automated run-to-run (R2R) feedback loops adjusting tool recipes in real time.</li><li>High-Volume Manufacturing: Driving yield learning curves from early engineering tape-out to &gt;95% mature wafer yield.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Y = e^{-A \cdot D_0}, \quad V_{\text{th,window}} = V_{\text{th,P}} - V_{\text{th,E}}, \quad \text{MTTF} \propto \frac{1}{J^n} \exp\left(\frac{E_a}{k_B T}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">L6 Virtual Fab Simulation: Upper-Deck ONON Stack Deposition</div>
            <div class="lab-subtitle">Configure tool parameters for upper-deck onon stack deposition at Academic Level 6. Evaluate real-time physical compact modeling and yield impact across 300mm multi-deck production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>SE Wavelength Range (nm)</span><span class="ctrl-val" id="ctrl_nandflowupperdeckstack_6_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_nandflowupperdeckstack_6_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_nandflowupperdeckstack_6_1_val').innerText = this.value + 'a.u.'; updateLab_nandflowupperdeckstack_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fitting Parameter Constraints</span><span class="ctrl-val" id="ctrl_nandflowupperdeckstack_6_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_nandflowupperdeckstack_6_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_nandflowupperdeckstack_6_2_val').innerText = this.value + 'a.u.'; updateLab_nandflowupperdeckstack_6();">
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
                <div class="ro-label">Mean Stack Height (nm)</div>
                <div class="ro-val" id="ro_nandflowupperdeckstack_6_1">100.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Thickness 3-Sigma (%)</div>
                <div class="ro-val" id="ro_nandflowupperdeckstack_6_2">92.00%</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify Automated High-Speed Spectroscopic Ellipsometry of 200+ Layers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l6_q1', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l6_q1', 1)">B) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l6_q1', 2)">C) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l6_q1', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Machine Learning Layer-by-Layer Optical Inversion Algorithms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l6_q2', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l6_q2', 1)">B) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l6_q2', 2)">C) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l6_q2', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Full-Wafer Map of Cumulative Stack Height and Uniformity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l6_q3', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l6_q3', 1)">B) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l6_q3', 2)">C) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l6_q3', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Level 6 Completed: Upper-Deck ONON Stack Deposition Volume Yield & Defectivity Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in upper-deck onon stack deposition.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsnfluds2016_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: 500+ LAYER 3D NAND FRONTIERS, MONOLITHIC MEMORY & FELLOW HONORS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • PhD & Distinguished Fellow</div>
            <div class="level-title">500+ Layer 3D NAND Frontiers, Monolithic Memory & Fellow Honors</div>
            <div class="level-subtitle">Evaluate ultra-high tier scaling limits, 3D monolithic stacked memory, ferroelectric HZO charge control, atomic-scale channel mobility, and Fellow honors in 3D NAND manufacturing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Tri-Deck and Quad-Deck Scaling Horizons for 500+ Layer 3D NAND</h3>
                <p>Comprehensive analysis of tri-deck and quad-deck scaling horizons for 500+ layer 3d nand detailing physical mechanics, tool kinematics, and fundamental 3D NAND cleanroom parameters.</p>
                <p>Advanced process integration ensures sub-nanometer critical dimension tolerances, zero-defect contamination margins, and optimal non-volatile charge retention.</p>
                <ul>
                    <li>Tri-Deck and Quad-Deck Scaling Horizons for 500+ Layer 3D NAND: Critical process parameter dictating memory tier integrity and string electrical characteristics.</li><li>Process Window Optimization: Maximizing exposure, etch, deposition, and polishing margins to maintain Cpk &gt; 1.67.</li><li>Defect Mitigation: Eliminating micro-voids, crystalline dislocations, and high-aspect-ratio seam collapses.</li><li>Cross-Flow Compatibility: Ensuring thermal budget conservation and zero cross-contamination across multi-deck modules.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Tri-Deck (3 } \times 160 = 480 \text{ tiers)}, \quad \text{Storage Density } > 30 \text{ Gb/mm}^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Extreme Thin-Film Superlattice Physics at Sub-20nm Pitch</h3>
                <p>Advanced process integration ensures sub-nanometer critical dimension tolerances, zero-defect contamination margins, and optimal non-volatile charge retention.</p>
                <p>Metrology, statistical process control (SPC Cpk &gt; 1.67), inline inspection, and physical compact models enable high-volume manufacturing yield across 300mm wafers.</p>
                <ul>
                    <li>Extreme Thin-Film Superlattice Physics at Sub-20nm Pitch: Rigorous in-situ optical emission spectroscopy and automated tool telemetry.</li><li>Charge-Trap Integrity: Passivating dielectric interfaces to suppress charge leakage and pass disturb.</li><li>Thermal Budget Management: Preventing dopant deactivation and wafer warpage across 200+ alternating layers.</li><li>Yield Impact: Direct correlation between unit step CD uniformity and total good die per wafer (DPW).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{sheet}} = \frac{\rho}{t}, \quad \text{Aspect Ratio} = \frac{H_{\text{hole}}}{D_{\text{hole}}} > 70, \quad \Delta V_{\text{th}}(t) \propto -S \log\left(1 + \frac{t}{t_0}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Distinguished Fellow Honors in Multi-Deck Integration</h3>
                <p>Metrology, statistical process control (SPC Cpk &gt; 1.67), inline inspection, and physical compact models enable high-volume manufacturing yield across 300mm wafers.</p>
                <p>Comprehensive analysis of tri-deck and quad-deck scaling horizons for 500+ layer 3d nand detailing physical mechanics, tool kinematics, and fundamental 3D NAND cleanroom parameters.</p>
                <ul>
                    <li>Distinguished Fellow Honors in Multi-Deck Integration: Industry sign-off criteria and JEDEC/SEMI non-volatile flash compliance standards.</li><li>Defect Density Screening: In-line broadband plasma inspection and automated SEM defect review (ADR).</li><li>Statistical Process Control: Automated run-to-run (R2R) feedback loops adjusting tool recipes in real time.</li><li>High-Volume Manufacturing: Driving yield learning curves from early engineering tape-out to &gt;95% mature wafer yield.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Y = e^{-A \cdot D_0}, \quad V_{\text{th,window}} = V_{\text{th,P}} - V_{\text{th,E}}, \quad \text{MTTF} \propto \frac{1}{J^n} \exp\left(\frac{E_a}{k_B T}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">L7 Virtual Fab Simulation: Upper-Deck ONON Stack Deposition</div>
            <div class="lab-subtitle">Configure tool parameters for upper-deck onon stack deposition at Academic Level 7. Evaluate real-time physical compact modeling and yield impact across 300mm multi-deck production wafers.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Multi-Deck Architecture Split</span><span class="ctrl-val" id="ctrl_nandflowupperdeckstack_7_1_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_nandflowupperdeckstack_7_1" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_nandflowupperdeckstack_7_1_val').innerText = this.value + 'a.u.'; updateLab_nandflowupperdeckstack_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Stress-Balance Gradient Index</span><span class="ctrl-val" id="ctrl_nandflowupperdeckstack_7_2_val">50a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="ctrl_nandflowupperdeckstack_7_2" min="10" max="100" step="1" value="50" oninput="document.getElementById('ctrl_nandflowupperdeckstack_7_2_val').innerText = this.value + 'a.u.'; updateLab_nandflowupperdeckstack_7();">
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
                <div class="ro-label">Bit Density per Area (Gb/mm²)</div>
                <div class="ro-val" id="ro_nandflowupperdeckstack_7_1">100.00</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Fellow Multi-Deck Score</div>
                <div class="ro-val" id="ro_nandflowupperdeckstack_7_2">92.00%</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual & Quantitative Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Tri-Deck and Quad-Deck Scaling Horizons for 500+ Layer 3D NAND?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l7_q1', 0)">A) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in tri-deck and quad-deck scaling horizons for 500+ layer 3d nand</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l7_q1', 1)">B) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l7_q1', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l7_q1', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Extreme Thin-Film Superlattice Physics at Sub-20nm Pitch beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l7_q2', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l7_q2', 1)">B) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in extreme thin-film superlattice physics at sub-20nm pitch</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l7_q2', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l7_q2', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-nandflowupperdeckstack_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Distinguished Fellow Honors in Multi-Deck Integration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l7_q3', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l7_q3', 1)">B) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in distinguished fellow honors in multi-deck integration</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l7_q3', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('nandflowupperdeckstack_l7_q3', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-nandflowupperdeckstack_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Level 7 Completed: Upper-Deck ONON Stack Deposition Distinguished Fellow Honors Certificate</h4>
            <p>Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in upper-deck onon stack deposition.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsnfluds2017_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Multi-Deck Superlattice Integration & Total Stack Stress</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-NFL-UDS-201-L1-00000000-VERIFIED</div>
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
    "nandflowupperdeckstack_l1_q1": {
        "correct": 0,
        "exp": "Upper-Deck Architecture: Continuing the Superlattice up to 200\u2013300+ Tiers is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Upper-Deck ONON Stack Deposition."
    },
    "nandflowupperdeckstack_l1_q2": {
        "correct": 0,
        "exp": "String Select Gate (SSG) Multi-Tier Placement at Top of Stack is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Upper-Deck ONON Stack Deposition."
    },
    "nandflowupperdeckstack_l1_q3": {
        "correct": 3,
        "exp": "Upper Dummy Wordlines for Edge-Field Passivation is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Upper-Deck ONON Stack Deposition."
    },
    "nandflowupperdeckstack_l2_q1": {
        "correct": 2,
        "exp": "Executing Inter-Deck Adhesion Physics & Preventing Delamination requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "nandflowupperdeckstack_l2_q2": {
        "correct": 0,
        "exp": "Executing Thermal Expansion Mismatch across Massive Dielectric Stacks requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "nandflowupperdeckstack_l2_q3": {
        "correct": 0,
        "exp": "Executing Critical Adhesion Energy Measurement via 4-Point Bending requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "nandflowupperdeckstack_l3_q1": {
        "correct": 3,
        "exp": "Materials science in Cumulative Film Stress Across 6\u00b5m+ Composite Multi-Deck is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "nandflowupperdeckstack_l3_q2": {
        "correct": 0,
        "exp": "Materials science in Nonlinear Elastic Deformation & Edge Peeling Stresses is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "nandflowupperdeckstack_l3_q3": {
        "correct": 2,
        "exp": "Materials science in Active Stress Compensation via Tuned Stoichiometry in Upper Layers is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "nandflowupperdeckstack_l4_q1": {
        "correct": 1,
        "exp": "Quantitative modeling of Layer Thickness Drift Elimination over Multi-Hour Deposition Runs relies on rigorous device physics described by the governing relationship $\\frac{dt}{dN} \\approx 0 \\implies \\Delta t_{\\text{layer}}(N=1) = \\Delta t_{\\text{layer}}(N=200) \\pm 0.3 \\text{ nm}$."
    },
    "nandflowupperdeckstack_l4_q2": {
        "correct": 1,
        "exp": "Measuring zero-rate offset (ZRO) and sensitivity at -40\u00b0C, 25\u00b0C, and 125\u00b0C extracts 2nd/3rd order polynomial coefficients burned into eFuses, enabling real-time ASIC DSP compensation."
    },
    "nandflowupperdeckstack_l4_q3": {
        "correct": 0,
        "exp": "Quantitative modeling of Gas Line Temperature Control and Precursor Delivery Stability relies on rigorous device physics described by the governing relationship $\\frac{dt}{dN} \\approx 0 \\implies \\Delta t_{\\text{layer}}(N=1) = \\Delta t_{\\text{layer}}(N=200) \\pm 0.3 \\text{ nm}$."
    },
    "nandflowupperdeckstack_l5_q1": {
        "correct": 0,
        "exp": "High-volume fab integration of Upper Stack Dielectric Cap Deposition (Thick Oxide/SiN Hardmask Base) requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "nandflowupperdeckstack_l5_q2": {
        "correct": 2,
        "exp": "High-volume fab integration of Densification Heat Treatment in Rapid Thermal Furnace requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "nandflowupperdeckstack_l5_q3": {
        "correct": 2,
        "exp": "High-volume fab integration of Hydrogen Outgassing Control to Prevent Blistering requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "nandflowupperdeckstack_l6_q1": {
        "correct": 2,
        "exp": "Leading fabs qualify Automated High-Speed Spectroscopic Ellipsometry of 200+ Layers using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "nandflowupperdeckstack_l6_q2": {
        "correct": 1,
        "exp": "Leading fabs qualify Machine Learning Layer-by-Layer Optical Inversion Algorithms using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "nandflowupperdeckstack_l6_q3": {
        "correct": 1,
        "exp": "Leading fabs qualify Full-Wafer Map of Cumulative Stack Height and Uniformity using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "nandflowupperdeckstack_l7_q1": {
        "correct": 0,
        "exp": "Fellow-tier innovations in Tri-Deck and Quad-Deck Scaling Horizons for 500+ Layer 3D NAND push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "nandflowupperdeckstack_l7_q2": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Extreme Thin-Film Superlattice Physics at Sub-20nm Pitch push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "nandflowupperdeckstack_l7_q3": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Distinguished Fellow Honors in Multi-Deck Integration push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "Level 1 Completed: Upper-Deck ONON Stack Deposition Foundations Certificate",
        "sub": "Mastery verified in upper-deck onon stack deposition at Academic Level 1",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in upper-deck onon stack deposition."
    },
    "2": {
        "title": "Level 2 Completed: Upper-Deck ONON Stack Deposition Process Integration Certificate",
        "sub": "Mastery verified in upper-deck onon stack deposition at Academic Level 2",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in upper-deck onon stack deposition."
    },
    "3": {
        "title": "Level 3 Completed: Upper-Deck ONON Stack Deposition Materials & Superlattices Certificate",
        "sub": "Mastery verified in upper-deck onon stack deposition at Academic Level 3",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in upper-deck onon stack deposition."
    },
    "4": {
        "title": "Level 4 Completed: Upper-Deck ONON Stack Deposition Device Physics & Kinetics Certificate",
        "sub": "Mastery verified in upper-deck onon stack deposition at Academic Level 4",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in upper-deck onon stack deposition."
    },
    "5": {
        "title": "Level 5 Completed: Upper-Deck ONON Stack Deposition Multi-Deck Engineering Certificate",
        "sub": "Mastery verified in upper-deck onon stack deposition at Academic Level 5",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in upper-deck onon stack deposition."
    },
    "6": {
        "title": "Level 6 Completed: Upper-Deck ONON Stack Deposition Volume Yield & Defectivity Certificate",
        "sub": "Mastery verified in upper-deck onon stack deposition at Academic Level 6",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in upper-deck onon stack deposition."
    },
    "7": {
        "title": "Level 7 Completed: Upper-Deck ONON Stack Deposition Distinguished Fellow Honors Certificate",
        "sub": "Mastery verified in upper-deck onon stack deposition at Academic Level 7",
        "desc": "Demonstrates comprehensive theoretical mastery, quantitative engineering proficiency, and simulation lab success in upper-deck onon stack deposition."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsnfluds201' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-NFL-UDS-201-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_nandflowupperdeckstack_1() {

function runLab_nandflowupperdeckstack_1() {
    var c1 = parseFloat(document.getElementById('ctrl_nandflowupperdeckstack_1_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_nandflowupperdeckstack_1_2').value) || 50;
    
    // Physics simulation model for 3D NAND Upper-Deck ONON Stack Deposition
    var baseline = 100.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(65.0, (82.0 + (efficiency / 10.0) - Math.pow((c1-c2)/35.0, 2))).toFixed(2));
    
    document.getElementById('ro_nandflowupperdeckstack_1_1').innerText = metric1;
    document.getElementById('ro_nandflowupperdeckstack_1_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_nandflowupperdeckstack_1');
    if (metric2 > 93.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal 3D NAND Process Window (Cpk > 1.67)</span>';
    } else if (metric2 > 80.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Acceptable Window — Minor Aspect/Stress Variance</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning</span>';
    }
}

}
function updateLab_nandflowupperdeckstack_2() {

function runLab_nandflowupperdeckstack_2() {
    var c1 = parseFloat(document.getElementById('ctrl_nandflowupperdeckstack_2_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_nandflowupperdeckstack_2_2').value) || 50;
    
    // Physics simulation model for 3D NAND Upper-Deck ONON Stack Deposition
    var baseline = 100.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(65.0, (82.0 + (efficiency / 10.0) - Math.pow((c1-c2)/35.0, 2))).toFixed(2));
    
    document.getElementById('ro_nandflowupperdeckstack_2_1').innerText = metric1;
    document.getElementById('ro_nandflowupperdeckstack_2_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_nandflowupperdeckstack_2');
    if (metric2 > 93.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal 3D NAND Process Window (Cpk > 1.67)</span>';
    } else if (metric2 > 80.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Acceptable Window — Minor Aspect/Stress Variance</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning</span>';
    }
}

}
function updateLab_nandflowupperdeckstack_3() {

function runLab_nandflowupperdeckstack_3() {
    var c1 = parseFloat(document.getElementById('ctrl_nandflowupperdeckstack_3_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_nandflowupperdeckstack_3_2').value) || 50;
    
    // Physics simulation model for 3D NAND Upper-Deck ONON Stack Deposition
    var baseline = 100.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(65.0, (82.0 + (efficiency / 10.0) - Math.pow((c1-c2)/35.0, 2))).toFixed(2));
    
    document.getElementById('ro_nandflowupperdeckstack_3_1').innerText = metric1;
    document.getElementById('ro_nandflowupperdeckstack_3_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_nandflowupperdeckstack_3');
    if (metric2 > 93.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal 3D NAND Process Window (Cpk > 1.67)</span>';
    } else if (metric2 > 80.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Acceptable Window — Minor Aspect/Stress Variance</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning</span>';
    }
}

}
function updateLab_nandflowupperdeckstack_4() {

function runLab_nandflowupperdeckstack_4() {
    var c1 = parseFloat(document.getElementById('ctrl_nandflowupperdeckstack_4_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_nandflowupperdeckstack_4_2').value) || 50;
    
    // Physics simulation model for 3D NAND Upper-Deck ONON Stack Deposition
    var baseline = 100.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(65.0, (82.0 + (efficiency / 10.0) - Math.pow((c1-c2)/35.0, 2))).toFixed(2));
    
    document.getElementById('ro_nandflowupperdeckstack_4_1').innerText = metric1;
    document.getElementById('ro_nandflowupperdeckstack_4_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_nandflowupperdeckstack_4');
    if (metric2 > 93.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal 3D NAND Process Window (Cpk > 1.67)</span>';
    } else if (metric2 > 80.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Acceptable Window — Minor Aspect/Stress Variance</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning</span>';
    }
}

}
function updateLab_nandflowupperdeckstack_5() {

function runLab_nandflowupperdeckstack_5() {
    var c1 = parseFloat(document.getElementById('ctrl_nandflowupperdeckstack_5_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_nandflowupperdeckstack_5_2').value) || 50;
    
    // Physics simulation model for 3D NAND Upper-Deck ONON Stack Deposition
    var baseline = 100.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(65.0, (82.0 + (efficiency / 10.0) - Math.pow((c1-c2)/35.0, 2))).toFixed(2));
    
    document.getElementById('ro_nandflowupperdeckstack_5_1').innerText = metric1;
    document.getElementById('ro_nandflowupperdeckstack_5_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_nandflowupperdeckstack_5');
    if (metric2 > 93.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal 3D NAND Process Window (Cpk > 1.67)</span>';
    } else if (metric2 > 80.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Acceptable Window — Minor Aspect/Stress Variance</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning</span>';
    }
}

}
function updateLab_nandflowupperdeckstack_6() {

function runLab_nandflowupperdeckstack_6() {
    var c1 = parseFloat(document.getElementById('ctrl_nandflowupperdeckstack_6_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_nandflowupperdeckstack_6_2').value) || 50;
    
    // Physics simulation model for 3D NAND Upper-Deck ONON Stack Deposition
    var baseline = 100.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(65.0, (82.0 + (efficiency / 10.0) - Math.pow((c1-c2)/35.0, 2))).toFixed(2));
    
    document.getElementById('ro_nandflowupperdeckstack_6_1').innerText = metric1;
    document.getElementById('ro_nandflowupperdeckstack_6_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_nandflowupperdeckstack_6');
    if (metric2 > 93.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal 3D NAND Process Window (Cpk > 1.67)</span>';
    } else if (metric2 > 80.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Acceptable Window — Minor Aspect/Stress Variance</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning</span>';
    }
}

}
function updateLab_nandflowupperdeckstack_7() {

function runLab_nandflowupperdeckstack_7() {
    var c1 = parseFloat(document.getElementById('ctrl_nandflowupperdeckstack_7_1').value) || 50;
    var c2 = parseFloat(document.getElementById('ctrl_nandflowupperdeckstack_7_2').value) || 50;
    
    // Physics simulation model for 3D NAND Upper-Deck ONON Stack Deposition
    var baseline = 100.0;
    var efficiency = (c1 * 0.55 + c2 * 0.45);
    var metric1 = (baseline * (c1 / 50.0) * Math.exp(-Math.abs(c2 - 50.0)/120.0)).toFixed(2);
    var metric2 = Math.min(99.9, Math.max(65.0, (82.0 + (efficiency / 10.0) - Math.pow((c1-c2)/35.0, 2))).toFixed(2));
    
    document.getElementById('ro_nandflowupperdeckstack_7_1').innerText = metric1;
    document.getElementById('ro_nandflowupperdeckstack_7_2').innerText = metric2 + '%';
    
    var stat = document.getElementById('status_nandflowupperdeckstack_7');
    if (metric2 > 93.0) {
        stat.innerHTML = '<span style="color:#76b900;font-weight:700;">● Optimal 3D NAND Process Window (Cpk > 1.67)</span>';
    } else if (metric2 > 80.0) {
        stat.innerHTML = '<span style="color:#f59e0b;font-weight:700;">▲ Acceptable Window — Minor Aspect/Stress Variance</span>';
    } else {
        stat.innerHTML = '<span style="color:#ef4444;font-weight:700;">■ Process Marginality — Excursion Warning</span>';
    }
}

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
    updateLab_nandflowupperdeckstack_1();
    updateLab_nandflowupperdeckstack_2();
    updateLab_nandflowupperdeckstack_3();
    updateLab_nandflowupperdeckstack_4();
    updateLab_nandflowupperdeckstack_5();
    updateLab_nandflowupperdeckstack_6();
    updateLab_nandflowupperdeckstack_7();
    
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
