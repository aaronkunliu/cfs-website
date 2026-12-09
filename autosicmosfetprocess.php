<?php
// CFS Automotive SiC MOSFET Applications
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive SiC MOSFET Applications | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive SiC MOSFET Applications: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring planar and double-trench 4H-SiC MOSFETs, NO gate oxide nitridation, short-circuit withstand physics, BPD stacking fault suppression, and 350kW EV powertrains.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autosicmosfetprocess.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive SiC MOSFET Applications | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring planar and double-trench 4H-SiC MOSFETs, NO gate oxide nitridation, short-circuit withstand physics, BPD stacking fault suppression, and 350kW EV powertrains.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autosicmosfetprocess.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autosicmosfetprocess.php" style="color: #76b900; font-weight: 700;">Automotive SiC MOSFET Applications <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> SiC MOSFET Masterclass
    </div>
    <h1>Automotive SiC MOSFET Applications</h1>
    <p>7-level masterclass exploring planar and double-trench 4H-SiC MOSFETs, NO gate oxide nitridation, short-circuit withstand physics, BPD stacking fault suppression, and 350kW EV powertrains.</p>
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

<!-- LEVEL 1: FOUNDATIONAL PRINCIPLES & AUTOMOTIVE SILICON INTUITION -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Foundational Principles & Automotive Silicon Intuition</div>
            <div class="level-subtitle">Understand how semiconductor chips control vehicles, ensure passenger safety, and operate reliably across extreme temperatures.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>4H-SiC Power MOSFET Fundamentals</h3>
                <p>A SiC power MOSFET conducts current through a gated inversion channel formed at the SiC surface beneath the gate oxide, structurally similar to a silicon power MOSFET but built on a material whose wide bandgap and high critical field fundamentally change the device's achievable voltage-resistance tradeoff.</p>
                <p>Automotive adoption of SiC power MOSFETs over silicon IGBTs at equivalent voltage ratings specifically targets the combination of lower switching loss and higher operating temperature capability together, since either benefit alone might not justify the cost premium, but their combination directly addresses automotive traction inverter design constraints that silicon alone struggles to meet simultaneously.</p>
                <ul>
                    <li><strong>Gated Inversion Channel Structure:</strong> Structurally similar to silicon power MOSFETs, but built on a wide-bandgap, high-critical-field material changing the achievable voltage-resistance tradeoff.</li><li><strong>Combined-Benefit Adoption Rationale:</strong> Lower switching loss and higher operating temperature together, not either alone, justify the cost premium against silicon IGBTs in traction inverter applications.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{on} \cdot A \propto \frac{V_{BR}^2}{E_{\text{critical}}^3}, \quad E_{\text{critical,SiC}} \gg E_{\text{critical,Si}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Planar vs Trench-Gate SiC Architectures</h3>
                <p>Planar SiC MOSFETs place the gate on the die surface with a lateral channel, retaining a JFET resistance region between adjacent gate cells, while trench-gate architectures etch the gate vertically, eliminating that JFET region and achieving higher channel density per unit die area.</p>
                <p>Automotive trench SiC MOSFET process qualification manages the electric field concentration risk at the trench bottom corner specifically, a structural tradeoff planar architecture does not face, since this concentration point becomes the limiting factor for the device's actual breakdown voltage margin rather than the nominal drift region design alone.</p>
                <ul>
                    <li><strong>Architecture-Dependent Density/Field Tradeoff:</strong> Trench eliminates the JFET resistance region for higher channel density, at the cost of introducing trench-bottom-corner field concentration planar architecture avoids.</li><li><strong>Field-Concentration-Limited Margin:</strong> Trench-bottom field concentration becomes the actual limiting factor for breakdown voltage margin, not the nominal drift region design alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{BR,\text{trench}} = \min\left(V_{BR,\text{drift design}},\ V_{BR,\text{trench corner limited}}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>800V EV Traction Inverter Power Loss Reductions</h3>
                <p>Replacing silicon IGBTs with SiC MOSFETs in an 800V EV traction inverter reduces both switching loss, since SiC MOSFETs switch faster with lower energy loss per transition, and conduction loss, since SiC's lower on-resistance per unit area reduces I²R heating at the same current.</p>
                <p>Automotive traction inverter qualification quantifies this combined loss reduction directly in terms of EV range improvement per battery pack size, since inverter efficiency gains compound with motor and battery efficiency to produce a system-level range benefit larger than the inverter-level efficiency number alone might suggest.</p>
                <ul>
                    <li><strong>Dual Loss Reduction Mechanism:</strong> SiC reduces both switching loss (faster transitions, lower energy per switch) and conduction loss (lower on-resistance, less I²R heating) simultaneously.</li><li><strong>System-Level Range Compounding:</strong> Inverter efficiency gains compound with motor and battery efficiency, producing a system-level range benefit larger than the inverter-level number alone suggests.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta\text{Range} \propto \Delta\eta_{\text{inverter}} \cdot \eta_{\text{motor}} \cdot \eta_{\text{battery}} \quad \text{(compounding system efficiency)}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive SiC MOSFET Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sic mosfet applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inverter Switching Frequency (kHz)</span><span class="ctrl-val" id="autosicmosfetprocess_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicmosfetprocess_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicmosfetprocess_l1_c1_val').innerText = this.value + ' %'; updateLab_autosicmosfetprocess_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicmosfetprocess_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicmosfetprocess_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicmosfetprocess_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicmosfetprocess_1();">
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
                <div class="ro-label">Total Power Loss (W)</div>
                <div class="ro-val" id="autosicmosfetprocess_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicmosfetprocess_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l1_q1">
            <div class="quiz-q-text">Why does automotive adoption of SiC power MOSFETs target the combination of lower switching loss and higher operating temperature together rather than either benefit alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l1_q1', 0)">A) Either benefit alone might not justify the cost premium, but their combination directly addresses traction inverter constraints silicon struggles to meet simultaneously</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l1_q1', 1)">B) Switching loss and operating temperature capability are always completely independent properties with no combined value</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l1_q1', 2)">C) SiC MOSFETs only ever offer one of these two benefits at any given time, never both simultaneously</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l1_q1', 3)">D) Silicon IGBTs always exceed SiC MOSFETs in both switching loss and temperature capability combined</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l1_q2">
            <div class="quiz-q-text">Why does trench-gate SiC MOSFET architecture achieve higher channel density than planar architecture?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l1_q2', 0)">A) Trench architecture eliminates the JFET resistance region planar architecture retains, enabling higher channel density per unit die area</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l1_q2', 1)">B) Planar and trench architectures always achieve identical channel density with no structural difference</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l1_q2', 2)">C) Trench architecture retains the JFET resistance region that planar architecture eliminates</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l1_q2', 3)">D) Channel density has no relationship to whether the gate structure is planar or trench</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l1_q3">
            <div class="quiz-q-text">Why does replacing silicon IGBTs with SiC MOSFETs in an 800V traction inverter produce an EV range benefit larger than the inverter-level efficiency number alone might suggest?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l1_q3', 0)">A) Inverter efficiency gains compound with motor and battery efficiency to produce a larger system-level range benefit</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l1_q3', 1)">B) Inverter efficiency has no relationship to overall EV range or system-level performance</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l1_q3', 2)">C) Motor and battery efficiency always cancel out any gains made at the inverter level</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l1_q3', 3)">D) System-level range benefit is always smaller than the inverter-level efficiency improvement alone</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive SiC MOSFET Applications Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC MOSFET Applications at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosicmo1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: AUTOMOTIVE FUNCTIONAL SYSTEMS & TRANSDUCER BLOCKS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Automotive Functional Systems & Transducer Blocks</div>
            <div class="level-subtitle">Explore automotive MCUs, battery management, BCD power stages, radar transceivers, LiDAR sensors, and in-vehicle networking.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>SiC Gate Oxide (SiO2 / SiC) Interface Passivation</h3>
                <p>The SiO2/SiC gate interface carries a much higher density of unpassivated trap states than the mature SiO2/Si interface, originating from carbon-related defects left behind when silicon atoms are consumed during thermal oxidation of the SiC substrate.</p>
                <p>Automotive gate oxide process qualification specifically targets passivating these carbon-related interface defects, since unpassivated traps directly limit channel mobility and introduce threshold voltage instability, making interface passivation quality one of the most consequential process steps in the entire SiC MOSFET fabrication flow.</p>
                <ul>
                    <li><strong>Carbon-Defect Origin:</strong> High trap density originates from carbon-related defects left behind when silicon is consumed during thermal oxidation of the SiC substrate.</li><li><strong>Passivation as Critical Process Step:</strong> Unpassivated traps directly limit channel mobility and threshold stability, making interface passivation quality highly consequential to overall MOSFET performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D_{it} \propto N_{\text{carbon-related defects, unpassivated}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Nitridation (NO / N2O Anneal) & Interface Trap Density (Dit)</h3>
                <p>Post-oxidation annealing in nitric oxide or nitrous oxide atmosphere incorporates nitrogen at the SiO2/SiC interface, which chemically passivates a significant fraction of the carbon-related trap states that thermal oxidation alone leaves behind.</p>
                <p>Automotive SiC gate oxide qualification optimizes nitridation anneal time and temperature specifically to maximize interface trap density reduction without introducing new defects the nitridation process itself can create if run outside its own qualified process window, making nitridation a precisely bounded process step rather than simply an indefinite additional passivation treatment.</p>
                <ul>
                    <li><strong>Nitrogen-Based Trap Passivation:</strong> NO/N2O annealing incorporates nitrogen at the interface, chemically passivating a significant fraction of carbon-related trap states.</li><li><strong>Bounded Process Window:</strong> Nitridation time/temperature is optimized within a qualified window, since running outside it can introduce new defects rather than simply providing more passivation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D_{it}(\text{after nitridation}) = D_{it,\text{pre}} \cdot (1 - \eta_{\text{passivation}}(t_{\text{anneal}}, T_{\text{anneal}}))$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Inversion Channel Mobility Enhancement (µeff &gt; 30 cm²/V·s)</h3>
                <p>Effective inversion channel mobility in SiC MOSFETs remains far below SiC's bulk electron mobility, limited by the same interface trap scattering that nitridation anneal addresses, with automotive process qualification targeting effective mobility above 30 cm²/V·s as a practical benchmark reflecting adequately passivated interface quality.</p>
                <p>Automotive channel mobility qualification measures this parameter directly through device-level transconductance testing rather than inferring it from interface trap density alone, since the relationship between Dit and actual mobility involves additional scattering mechanisms that a single trap-density number does not fully capture.</p>
                <ul>
                    <li><strong>Interface-Trap-Limited Mobility:</strong> Effective channel mobility stays far below SiC's bulk mobility, limited by the same interface trap scattering that nitridation addresses.</li><li><strong>Direct Device-Level Measurement:</strong> Mobility measured via transconductance testing, not inferred from Dit alone, since additional scattering mechanisms affect mobility beyond what trap density alone captures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mu_{\text{eff}} = \frac{g_m \cdot L}{W \cdot C_{ox} \cdot V_{DS}} \quad \text{(measured directly via transconductance)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive SiC MOSFET Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sic mosfet applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Nitridation Anneal Temp (°C)</span><span class="ctrl-val" id="autosicmosfetprocess_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicmosfetprocess_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicmosfetprocess_l2_c1_val').innerText = this.value + ' %'; updateLab_autosicmosfetprocess_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicmosfetprocess_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicmosfetprocess_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicmosfetprocess_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicmosfetprocess_2();">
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
                <div class="ro-label">Channel Electron Mobility (cm²/V·s)</div>
                <div class="ro-val" id="autosicmosfetprocess_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicmosfetprocess_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l2_q1">
            <div class="quiz-q-text">Why does the SiO2/SiC gate interface carry a much higher density of trap states than the mature SiO2/Si interface?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l2_q1', 0)">A) Carbon-related defects are left behind when silicon atoms are consumed during thermal oxidation of the SiC substrate</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l2_q1', 1)">B) SiO2/SiC and SiO2/Si interfaces always have identical trap state density with no material-specific difference</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l2_q1', 2)">C) Silicon dioxide formation on SiC never involves consuming any silicon atoms from the substrate</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l2_q1', 3)">D) Trap state density is entirely unrelated to the oxidation process used to form the gate dielectric</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l2_q2">
            <div class="quiz-q-text">Why must nitridation anneal time and temperature be optimized within a bounded qualified window rather than simply extended for maximum passivation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l2_q2', 0)">A) Running outside the qualified window can introduce new defects rather than simply providing additional passivation benefit</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l2_q2', 1)">B) Nitridation anneal always provides more passivation benefit the longer and hotter it is run with no downside</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l2_q2', 2)">C) Nitrogen incorporation at the interface has no relationship to trap state passivation</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l2_q2', 3)">D) Nitridation anneal conditions have no effect on interface trap density whatsoever</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l2_q3">
            <div class="quiz-q-text">Why does automotive channel mobility qualification measure effective mobility directly through transconductance testing rather than inferring it from interface trap density alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l2_q3', 0)">A) The relationship between Dit and actual mobility involves additional scattering mechanisms that a single trap-density number does not fully capture</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l2_q3', 1)">B) Interface trap density always perfectly predicts effective channel mobility with no additional factors involved</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l2_q3', 2)">C) Transconductance testing and trap density measurement always produce identical mobility results</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l2_q3', 3)">D) Effective channel mobility has no relationship to interface trap density under any circumstance</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive SiC MOSFET Applications Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC MOSFET Applications at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosicmo2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: MATERIALS SCIENCE, WIDE-BANDGAP & HIGH-RELIABILITY INTEGRATION -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Materials Science, Wide-Bandgap & High-Reliability Integration</div>
            <div class="level-subtitle">Master automotive-grade Silicon, SiC, GaN, high-k dielectrics, thick gate oxides, and ruggedized packaging substrates.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>High-Temperature Ion Implantation of Al (P-Well) and N/P (S/D)</h3>
                <p>Forming the P-well and source/drain regions in a SiC MOSFET requires implanting aluminum and nitrogen or phosphorus dopants at elevated substrate temperature above room temperature, reducing lattice damage specifically in these device-critical regions compared to room-temperature implantation.</p>
                <p>Automotive SiC MOSFET implant qualification validates P-well and source/drain implant conditions independently, since these two regions serve fundamentally different electrical roles, the P-well establishing channel threshold behavior and source/drain establishing low-resistance current injection, meaning implant damage in one region affects a different aspect of device performance than damage in the other.</p>
                <ul>
                    <li><strong>Multi-Region High-Temperature Implant:</strong> P-well (Al) and S/D (N/P) implants both benefit from elevated substrate temperature reducing lattice damage in these device-critical regions.</li><li><strong>Region-Specific Qualification:</strong> P-well and S/D implants are qualified independently since each affects a different aspect of device performance — threshold behavior versus current injection resistance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D_{\text{damage,residual}}(T_{\text{implant}}, \text{region}) \quad \text{qualified independently for P-well vs S/D}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Carbon Cap Deposition & 1700°C Activation Anneal</h3>
                <p>A carbon cap layer deposited before high-temperature activation annealing protects the SiC surface from the roughening and silicon sublimation that would otherwise occur at the 1700°C temperatures required to electrically activate implanted dopants.</p>
                <p>Automotive SiC activation anneal qualification verifies complete carbon cap removal after annealing, since any residual carbon left on the surface following cap removal would interfere with the subsequent gate oxide formation step's ability to grow a uniform, high-quality oxide layer on a genuinely clean SiC surface.</p>
                <ul>
                    <li><strong>Surface-Protection Function:</strong> Carbon cap protects against roughening and silicon sublimation at 1700°C activation anneal temperatures.</li><li><strong>Complete Removal Verification:</strong> Residual carbon after cap removal would interfere with subsequent gate oxide growth's ability to form a uniform layer on a genuinely clean surface.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SurfaceRoughness}(\text{with cap}) \ll \text{SurfaceRoughness}(\text{without cap}) \text{ at } 1700°C$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Basal Plane Dislocation (BPD) Defect Expansion Mechanics</h3>
                <p>Basal plane dislocations present in the starting SiC substrate can convert into expanding stacking faults under forward current conduction through the device's intrinsic body diode, with fault growth driven by cumulative bipolar recombination current flowing through the affected substrate region.</p>
                <p>Automotive SiC MOSFET substrate qualification screens incoming wafers for BPD density and location specifically because a BPD intersecting the active channel region represents a latent reliability risk that passes initial electrical test but can degrade device performance progressively as body diode conduction accumulates over the vehicle's field service life.</p>
                <ul>
                    <li><strong>Body-Diode-Driven Fault Growth:</strong> BPDs convert into expanding stacking faults driven by cumulative bipolar recombination current through the intrinsic body diode.</li><li><strong>Latent Active-Region Risk:</strong> A BPD intersecting the active channel passes initial test but degrades progressively as body diode conduction accumulates over field service life.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L_{\text{stacking fault}}(t) \propto \int_0^t I_{\text{body diode}}(t')\,dt'$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive SiC MOSFET Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sic mosfet applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Oxide Stress Field (MV/cm)</span><span class="ctrl-val" id="autosicmosfetprocess_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicmosfetprocess_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicmosfetprocess_l3_c1_val').innerText = this.value + ' %'; updateLab_autosicmosfetprocess_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicmosfetprocess_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicmosfetprocess_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicmosfetprocess_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicmosfetprocess_3();">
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
                <div class="ro-label">Threshold Voltage Drift (mV)</div>
                <div class="ro-val" id="autosicmosfetprocess_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicmosfetprocess_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l3_q1">
            <div class="quiz-q-text">Why does automotive SiC MOSFET implant qualification validate P-well and source/drain implant conditions independently rather than as a single combined step?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l3_q1', 0)">A) These two regions serve fundamentally different electrical roles, so implant damage in one affects a different aspect of device performance than damage in the other</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l3_q1', 1)">B) P-well and source/drain regions always serve the exact same electrical function in a SiC MOSFET</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l3_q1', 2)">C) Implant conditions for P-well and source/drain regions are always identical with no need for separate qualification</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l3_q1', 3)">D) Implant damage in either region has no measurable effect on overall device performance</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l3_q2">
            <div class="quiz-q-text">Why must complete carbon cap removal be verified after the 1700°C activation anneal before proceeding to gate oxide formation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l3_q2', 0)">A) Residual carbon left on the surface would interfere with the subsequent gate oxide formation step's ability to grow a uniform, high-quality oxide layer</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l3_q2', 1)">B) Carbon cap residue always improves gate oxide quality regardless of how much remains after removal</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l3_q2', 2)">C) Gate oxide formation has no relationship to the cleanliness of the underlying SiC surface</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l3_q2', 3)">D) Carbon cap removal verification is purely a cosmetic step with no bearing on subsequent processing</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l3_q3">
            <div class="quiz-q-text">Why is a basal plane dislocation intersecting the active channel region considered a latent reliability risk rather than something initial electrical test would catch?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l3_q3', 0)">A) It passes initial electrical test but degrades progressively as body diode conduction accumulates over the vehicle's field service life</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l3_q3', 1)">B) BPD-related stacking fault expansion always causes immediate catastrophic failure detectable at initial test</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l3_q3', 2)">C) Basal plane dislocations have no relationship to body diode conduction or device degradation</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l3_q3', 3)">D) Stacking fault expansion only occurs during manufacturing testing and never during field operation</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive SiC MOSFET Applications Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC MOSFET Applications at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosicmo3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SOLID-STATE DEVICE PHYSICS & HARSH-ENVIRONMENT TRANSPORT -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate Lower-Division</div>
            <div class="level-title">Solid-State Device Physics & Harsh-Environment Transport</div>
            <div class="level-subtitle">Analyze high-temperature carrier transport, impact ionization, safe operating areas (SOA), electromechanical MEMS, and optical sensitivity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Trench SiC MOSFET Double-Trench / Asymmetric Architecture</h3>
                <p>Double-trench architecture adds a separate source trench alongside the gate trench, physically separating the gate electric field concentration point from the source contact region, which allows independent optimization of gate-trench field management and source-contact resistance rather than forcing a single trench geometry to serve both roles.</p>
                <p>Automotive double-trench qualification validates that this architectural separation actually delivers independently tunable performance in practice, since a design that still couples gate and source trench behavior through shared substrate regions between the two trenches would not realize the independent-optimization benefit the architecture is intended to provide.</p>
                <ul>
                    <li><strong>Architectural Role Separation:</strong> Separate source and gate trenches allow independent optimization of gate field management and source-contact resistance, rather than one geometry serving both.</li><li><strong>Independence Validation Requirement:</strong> Must confirm the separation actually delivers independently tunable performance, not just nominal structural separation with residual coupling through shared substrate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{on} = f(\text{source trench geometry}) + g(\text{gate trench geometry}) \quad \text{(independently tunable if truly decoupled)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Electric Field Shielding of Trench Bottom Oxide</h3>
                <p>The gate oxide at the bottom of a trench experiences higher electric field than the sidewall or planar gate oxide regions, since the trench corner geometry concentrates field lines in a way planar gate structures do not experience, making trench bottom oxide the most electrically stressed oxide location in the device.</p>
                <p>Automotive trench SiC MOSFET design incorporates a dedicated P+ shielding region beneath the trench bottom specifically to intercept and redistribute this concentrated field before it reaches the oxide directly, since without this shielding structure, the trench bottom oxide would experience a field magnitude that could compromise its long-term reliability under automotive operating conditions.</p>
                <ul>
                    <li><strong>Trench-Corner Field Concentration:</strong> Trench bottom oxide experiences the highest field of any oxide location in the device due to the corner geometry's field-concentrating effect.</li><li><strong>P+ Shielding Protection:</strong> A dedicated P+ region beneath the trench bottom intercepts and redistributes field before it reaches the oxide directly, protecting long-term reliability.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{trench bottom oxide}}(\text{with P+ shield}) \ll E_{\text{trench bottom oxide}}(\text{unshielded})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Baliga's Figure of Merit (BFOM) Maximization</h3>
                <p>Baliga's figure of merit combines a material's critical electric field and electron mobility into a single metric predicting the theoretical minimum on-resistance achievable for a given blocking voltage, providing a material-level benchmark independent of any specific device architecture implementation.</p>
                <p>Automotive SiC MOSFET process development treats BFOM as a theoretical ceiling rather than an achievable target, since real device on-resistance always exceeds the BFOM-predicted minimum due to practical factors like channel resistance, contact resistance, and JFET or trench-corner resistance that the material-level BFOM calculation does not capture.</p>
                <ul>
                    <li><strong>Material-Level Theoretical Benchmark:</strong> BFOM combines critical field and mobility into a single metric predicting the theoretical minimum on-resistance for a given voltage, independent of device architecture.</li><li><strong>Ceiling Not Target:</strong> Real device resistance always exceeds the BFOM minimum due to channel, contact, and JFET/trench-corner resistance the material-level calculation does not capture.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$BFOM = \epsilon_s \mu_n E_{\text{critical}}^3, \quad R_{on,\text{real}} > R_{on,\text{BFOM minimum}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive SiC MOSFET Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sic mosfet applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>P-Shield Doping Depth (µm)</span><span class="ctrl-val" id="autosicmosfetprocess_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicmosfetprocess_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicmosfetprocess_l4_c1_val').innerText = this.value + ' %'; updateLab_autosicmosfetprocess_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicmosfetprocess_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicmosfetprocess_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicmosfetprocess_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicmosfetprocess_4();">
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
                <div class="ro-label">Trench Bottom Oxide Field (MV/cm)</div>
                <div class="ro-val" id="autosicmosfetprocess_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicmosfetprocess_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l4_q1">
            <div class="quiz-q-text">Why must double-trench architecture's independent gate/source optimization claim be specifically validated rather than assumed from the structural design alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l4_q1', 0)">A) A design still coupling gate and source trench behavior through shared substrate regions between the trenches would not realize the independent-optimization benefit</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l4_q1', 1)">B) Structural separation of gate and source trenches always automatically guarantees fully independent electrical behavior</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l4_q1', 2)">C) Double-trench architecture never experiences any coupling between the gate and source trench regions</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l4_q1', 3)">D) Independent optimization validation has no bearing on whether the architecture delivers its intended benefit</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l4_q2">
            <div class="quiz-q-text">Why does trench bottom oxide experience the highest electric field of any oxide location in a trench SiC MOSFET?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l4_q2', 0)">A) The trench corner geometry concentrates field lines in a way planar gate structures do not experience</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l4_q2', 1)">B) Trench bottom oxide always experiences the lowest field of any oxide location in the device</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l4_q2', 2)">C) Field concentration at the trench corner has no relationship to the device's overall field distribution</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l4_q2', 3)">D) Planar and trench gate oxide regions always experience exactly identical field magnitudes</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l4_q3">
            <div class="quiz-q-text">Why is Baliga's Figure of Merit treated as a theoretical ceiling rather than an achievable process target?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l4_q3', 0)">A) Real device on-resistance always exceeds the BFOM-predicted minimum due to practical factors like channel, contact, and trench-corner resistance the material-level calculation does not capture</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l4_q3', 1)">B) BFOM always exactly predicts the real achieved on-resistance of any fabricated device</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l4_q3', 2)">C) Channel resistance and contact resistance have no effect on a device's actual on-resistance</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l4_q3', 3)">D) BFOM is calculated using device-level architecture rather than material-level properties</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive SiC MOSFET Applications Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC MOSFET Applications at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosicmo4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: UNIT PROCESS INTEGRATION & ZERO-DEFECT MANUFACTURING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Undergraduate Upper-Division</div>
            <div class="level-title">Unit Process Integration & Zero-Defect Manufacturing</div>
            <div class="level-subtitle">Examine automotive FEOL/BEOL fabrication, deep trench isolation, high-energy well implants, thick copper metallization, and backside processing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Short-Circuit Withstand Time (SCWT &lt; 3 µs) Constraints</h3>
                <p>SiC MOSFETs typically exhibit short-circuit withstand time below 3 microseconds, substantially shorter than comparable silicon IGBTs, since SiC's thinner drift layer that provides normal-operation efficiency benefits also carries less thermal mass to absorb the extreme power dissipation of an actual short-circuit fault.</p>
                <p>Automotive gate driver protection circuit design for SiC specifically must detect and interrupt a fault within this sub-3-microsecond window, which demands protection circuitry with response speed and reliability margin substantially tighter than equivalent silicon IGBT protection schemes have historically required.</p>
                <ul>
                    <li><strong>Thermal-Mass-Limited Withstand:</strong> Sub-3µs withstand time stems from SiC's thinner drift layer carrying less thermal mass to absorb short-circuit fault power dissipation.</li><li><strong>Tighter Protection Speed Requirement:</strong> Fault detection and interruption must complete within this sub-3µs window, demanding substantially faster response than silicon IGBT protection has historically required.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{SCWT,SiC}} < 3\mu s \ll t_{\text{SCWT,Si IGBT}} \quad \Rightarrow \quad t_{\text{protection response}} \text{ correspondingly tighter}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Thermal Dissipation in Ultra-Dense SiC Die</h3>
                <p>SiC MOSFETs achieve higher current density per unit die area than silicon devices at the same voltage rating, which concentrates heat generation into a smaller physical area and raises the local power density the package's thermal path must dissipate.</p>
                <p>Automotive SiC module thermal design qualification specifically validates junction-to-case thermal resistance against this elevated power density, since a packaging solution adequate for silicon's lower power density per unit area does not automatically scale to handle SiC's more concentrated heat generation without becoming the limiting factor on the device's actual usable current rating.</p>
                <ul>
                    <li><strong>Density-Driven Heat Concentration:</strong> Higher current density per die area concentrates heat generation into a smaller area, raising local power density the thermal path must handle.</li><li><strong>Non-Transferable Packaging Adequacy:</strong> A silicon-adequate packaging solution does not automatically scale to SiC's more concentrated heat generation without becoming the limiting factor on usable current rating.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$q''_{\text{SiC}} = \frac{P_{\text{diss}}}{A_{\text{die,SiC}}} \gg q''_{\text{Si}} = \frac{P_{\text{diss}}}{A_{\text{die,Si}}} \quad \text{(at equal } P_{\text{diss}}\text{, smaller } A\text{)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Copper Wire Bonding & Sintered Silver Interconnects</h3>
                <p>Copper wire bonding offers lower electrical resistance and better thermal conductivity than traditional aluminum wire bonding, while sintered silver die attach, as discussed for SiC diodes, similarly benefits SiC MOSFET packaging by withstanding higher operating temperatures than conventional solder.</p>
                <p>Automotive SiC MOSFET package qualification validates copper wire bond reliability specifically under the device's actual thermal cycling range, since copper's different coefficient of thermal expansion compared to aluminum changes the fatigue behavior at the wire bond interface in ways that aluminum wire bond qualification history does not directly predict.</p>
                <ul>
                    <li><strong>Copper Wire Bond Advantages:</strong> Lower electrical resistance and better thermal conductivity than aluminum wire bonding, complementing sintered silver die attach's high-temperature capability.</li><li><strong>CTE-Driven Fatigue Re-Qualification:</strong> Copper's different thermal expansion versus aluminum changes wire bond fatigue behavior, requiring dedicated qualification rather than assuming aluminum history transfers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{f,\text{Cu wire bond}}(\Delta T) \ne N_{f,\text{Al wire bond}}(\Delta T) \quad \text{(different CTE, different fatigue life)}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive SiC MOSFET Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sic mosfet applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>DC-Link Voltage (V)</span><span class="ctrl-val" id="autosicmosfetprocess_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicmosfetprocess_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicmosfetprocess_l5_c1_val').innerText = this.value + ' %'; updateLab_autosicmosfetprocess_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicmosfetprocess_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicmosfetprocess_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicmosfetprocess_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicmosfetprocess_5();">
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
                <div class="ro-label">Short-Circuit Survival Time (µs)</div>
                <div class="ro-val" id="autosicmosfetprocess_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicmosfetprocess_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l5_q1">
            <div class="quiz-q-text">Why do SiC MOSFETs typically exhibit shorter short-circuit withstand time than comparable silicon IGBTs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l5_q1', 0)">A) SiC's thinner drift layer that provides normal-operation efficiency benefits also carries less thermal mass to absorb short-circuit fault power dissipation</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l5_q1', 1)">B) SiC MOSFETs always have more thermal mass than silicon IGBTs at the same voltage rating</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l5_q1', 2)">C) Short-circuit withstand time has no relationship to drift layer thickness or thermal mass</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l5_q1', 3)">D) Silicon IGBTs always have shorter short-circuit withstand time than SiC MOSFETs</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l5_q2">
            <div class="quiz-q-text">Why can't a packaging solution adequate for silicon's power density automatically be assumed adequate for SiC MOSFET modules?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l5_q2', 0)">A) SiC's more concentrated heat generation from higher current density per die area does not automatically scale with a silicon-adequate thermal path</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l5_q2', 1)">B) Silicon and SiC devices always generate identical power density at equivalent die area and current</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l5_q2', 2)">C) Packaging thermal adequacy has no relationship to the power density a device actually generates</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l5_q2', 3)">D) SiC devices always generate lower power density per unit area than equivalent silicon devices</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l5_q3">
            <div class="quiz-q-text">Why must copper wire bond reliability be qualified specifically for SiC MOSFET packages rather than assuming aluminum wire bond qualification history applies?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l5_q3', 0)">A) Copper's different coefficient of thermal expansion compared to aluminum changes the fatigue behavior at the wire bond interface</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l5_q3', 1)">B) Copper and aluminum wire bonds always exhibit identical fatigue behavior under thermal cycling</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l5_q3', 2)">C) Wire bond material choice has no relationship to fatigue behavior under thermal cycling stress</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l5_q3', 3)">D) Aluminum wire bond qualification history always directly transfers to copper wire bond reliability</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive SiC MOSFET Applications Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC MOSFET Applications at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosicmo5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: AEC-Q100, IATF 16949, ASIL D & STOCHASTIC RELIABILITY -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Graduate / Master's</div>
            <div class="level-title">AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability</div>
            <div class="level-subtitle">Investigate Arrhenius thermal acceleration, electromigration, BTI, gate oxide breakdown, part-average testing (PAT), and zero-DPPM methodology.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>AEC-Q101 High-Temperature Gate Bias (HTGB @ 175°C)</h3>
                <p>HTGB qualification applies sustained gate bias voltage at 175°C to accelerate gate oxide wearout mechanisms specific to the SiC MOSFET's gate structure, distinct from the HTRB testing that characterizes drain-source blocking performance degradation.</p>
                <p>Automotive SiC HTGB qualification specifically tests both positive and negative gate bias polarities, since SiC gate drive schemes commonly apply negative bias during off-state for noise immunity, meaning gate oxide must demonstrate adequate reliability margin under both stress polarities the device will actually experience in normal automotive switching operation.</p>
                <ul>
                    <li><strong>Gate-Structure-Specific Stress:</strong> HTGB accelerates gate oxide wearout mechanisms specifically, distinct from HTRB's characterization of drain-source blocking degradation.</li><li><strong>Dual-Polarity Testing Necessity:</strong> Both positive and negative gate bias polarities must be tested, since automotive negative off-state bias for noise immunity introduces a real stress condition requiring validation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified}_{\text{HTGB}} = \text{Qualified}(+V_{GS}, 175°C) \land \text{Qualified}(-V_{GS}, 175°C)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Bipolar Degradation Testing (Body Diode Forward Stress)</h3>
                <p>Body diode forward stress testing deliberately conducts the SiC MOSFET's intrinsic body diode for an extended duration to accelerate the basal plane dislocation to stacking fault conversion mechanism, verifying the device's long-term degradation behavior under realistic body diode usage patterns.</p>
                <p>Automotive bipolar degradation qualification correlates stress test results against the specific body diode duty cycle the target application circuit topology will actually impose, since a device qualified against one duty cycle assumption cannot be assumed equally reliable in a different application circuit that drives substantially more body diode conduction.</p>
                <ul>
                    <li><strong>Deliberate BPD-Conversion Acceleration:</strong> Extended forward body diode stress deliberately accelerates the BPD-to-stacking-fault conversion mechanism for qualification purposes.</li><li><strong>Application-Specific Duty Cycle Correlation:</strong> Qualification must correlate against the target application's actual body diode duty cycle, since different circuit topologies impose different conduction patterns.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified}(\text{duty cycle}_A) \ne \text{Qualified}(\text{duty cycle}_B) \quad \text{for duty cycle}_A \ne \text{duty cycle}_B$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Part Average Testing (PAT) for SiC Gate Leakage (Igss)</h3>
                <p>Gate leakage current Igss serves as an early indicator of gate oxide quality, with devices exhibiting statistically elevated leakage relative to their lot population flagged for rejection even when their absolute leakage value still falls within the nominal spec limit.</p>
                <p>Automotive SiC PAT qualification for gate leakage specifically accounts for the elevated baseline interface trap density inherent to SiO2/SiC compared to SiO2/Si, calibrating lot-relative statistical limits against SiC's own population distribution rather than directly reusing silicon PAT limit-setting methodology that assumes a much lower baseline trap density.</p>
                <ul>
                    <li><strong>Lot-Relative Outlier Screening:</strong> Devices with statistically elevated Igss relative to their lot are flagged even when absolute leakage still falls within nominal spec.</li><li><strong>SiC-Specific Baseline Calibration:</strong> PAT limits calibrated against SiC's own population distribution, not directly reused from silicon methodology that assumes a much lower baseline trap density.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$PAT_{\text{limit,SiC}} = \bar{I}_{gss,\text{lot}} \pm k\sigma_{\text{lot}}, \quad \bar{I}_{gss,\text{SiC}} > \bar{I}_{gss,\text{Si}} \text{ at baseline}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive SiC MOSFET Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sic mosfet applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>HTGB Stress Time (Hours)</span><span class="ctrl-val" id="autosicmosfetprocess_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicmosfetprocess_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicmosfetprocess_l6_c1_val').innerText = this.value + ' %'; updateLab_autosicmosfetprocess_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicmosfetprocess_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicmosfetprocess_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicmosfetprocess_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicmosfetprocess_6();">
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
                <div class="ro-label">Gate Leakage Current (nA)</div>
                <div class="ro-val" id="autosicmosfetprocess_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicmosfetprocess_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l6_q1">
            <div class="quiz-q-text">Why does automotive SiC HTGB qualification specifically test both positive and negative gate bias polarities?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l6_q1', 0)">A) SiC gate drive schemes commonly apply negative bias during off-state for noise immunity, requiring reliability margin validation under both polarities actually experienced</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l6_q1', 1)">B) Gate oxide reliability is always identical under positive and negative bias with no need for separate testing</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l6_q1', 2)">C) Negative gate bias is never actually used in any automotive SiC switching application</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l6_q1', 3)">D) HTGB qualification only ever needs to test positive gate bias regardless of actual application usage</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l6_q2">
            <div class="quiz-q-text">Why can't a SiC MOSFET qualified against one body diode duty cycle assumption be assumed equally reliable in an application circuit with a substantially different duty cycle?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l6_q2', 0)">A) Different circuit topologies impose different body diode conduction patterns, and bipolar degradation qualification must correlate against the actual duty cycle the application will impose</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l6_q2', 1)">B) Body diode duty cycle has no relationship to the rate of basal plane dislocation to stacking fault conversion</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l6_q2', 2)">C) All automotive circuit topologies always impose identical body diode conduction duty cycles</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l6_q2', 3)">D) Bipolar degradation qualification results are always independent of the specific duty cycle tested</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l6_q3">
            <div class="quiz-q-text">Why does SiC gate leakage Part Average Testing calibrate limits against SiC's own population distribution rather than reusing silicon PAT methodology directly?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l6_q3', 0)">A) SiO2/SiC carries an elevated baseline interface trap density compared to SiO2/Si, requiring calibration against SiC's own population rather than silicon's lower-baseline assumptions</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l6_q3', 1)">B) Silicon and SiC gate leakage distributions are always statistically identical with no need for separate calibration</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l6_q3', 2)">C) Gate leakage PAT methodology has no relationship to the underlying interface trap density of the material</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l6_q3', 3)">D) SiC devices always exhibit lower baseline gate leakage than silicon devices at equivalent process maturity</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive SiC MOSFET Applications AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC MOSFET Applications at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosicmo6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS VEHICLES, MEGAWATT POWERTRAINS & FELLOW HONORS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • PhD & Distinguished Fellow</div>
            <div class="level-title">Autonomous Vehicles, Megawatt Powertrains & Fellow Honors</div>
            <div class="level-subtitle">Evaluate next-generation centralized zonal architectures, sub-ppb failure rates, 800V/1200V wide-bandgap powertrains, and Fellow honors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Megawatt 1200V/1700V All-SiC Power Modules for Heavy Haulers</h3>
                <p>Heavy-duty commercial EV hauler applications combine 1200V and 1700V SiC MOSFETs into all-SiC power modules handling megawatt-class power levels, requiring the trench architecture, gate oxide, and packaging qualification principles validated at lower voltage and power tiers to scale successfully to substantially higher ratings.</p>
                <p>Automotive qualification of these megawatt-class all-SiC modules specifically re-validates thermal and electrical interaction between the many paralleled MOSFET die the module contains, since current sharing imbalance between paralleled die, negligible at lower power levels, can become a dominant reliability concern once module-level current reaches megawatt-class magnitudes.</p>
                <ul>
                    <li><strong>Megawatt-Scale Multi-Die Modules:</strong> 1200V/1700V SiC MOSFETs combined into all-SiC modules requiring lower-tier qualification principles to scale to substantially higher voltage and power ratings.</li><li><strong>Paralleled-Die Current-Sharing Risk:</strong> Current sharing imbalance between paralleled die, negligible at lower power, can become a dominant reliability concern at megawatt-class module current.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta I_{\text{die-to-die}}(\text{megawatt scale}) \gg \Delta I_{\text{die-to-die}}(\text{lower power scale})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Monolithic Temperature and Desaturation Sensing on SiC</h3>
                <p>Integrating temperature and desaturation sensing structures directly onto the SiC MOSFET die enables real-time junction temperature estimation and fault detection without relying on external sensors whose thermal response lag could miss a fast-developing fault condition.</p>
                <p>Automotive monolithic sensing qualification validates that the sensing structures themselves do not introduce a new leakage path or field concentration point into the main power MOSFET structure, since any compromise to the primary device's electrical integrity for the sake of adding sensing capability would defeat the purpose of integrating protective sensing in the first place.</p>
                <ul>
                    <li><strong>Fast-Response On-Die Sensing:</strong> Monolithic temperature/desaturation sensing enables real-time estimation without external sensor lag that could miss fast-developing faults.</li><li><strong>Non-Compromise Validation:</strong> Sensing structures must not introduce new leakage paths or field concentration into the main power structure, or the protective purpose of integration would be defeated.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Integrity}_{\text{power MOSFET, with sensing}} = \text{Integrity}_{\text{power MOSFET, without sensing}} \quad \text{(required, not merely desired)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>SiC MOSFET Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive SiC MOSFET process engineering is reserved for contributors whose gate oxide, trench architecture, or packaging innovation has been adopted across multiple automotive SiC MOSFET product generations with demonstrated, sustained reduction in field failure rate or on-resistance.</p>
                <p>Candidates are evaluated on whether their contribution's benefit held up as SiC MOSFET voltage ratings and current densities scaled toward increasingly demanding megawatt-class heavy-duty applications, not merely whether it solved the specific process challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>SiC MOSFET Distinguished Fellow Honors:</strong> Capstone recognition for process contributions with sustained, cross-generation reduction in field failure rate or on-resistance.</li><li><strong>Megawatt-Scaling Durability Criterion:</strong> Judged on benefit holding up as ratings and current densities scaled toward demanding heavy-duty applications, not just original-era performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta(\text{FieldFailureRate})_p \cdot \text{VoltageTiersSpanned}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive SiC MOSFET Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sic mosfet applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cooling Plate Flow Rate</span><span class="ctrl-val" id="autosicmosfetprocess_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicmosfetprocess_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicmosfetprocess_l7_c1_val').innerText = this.value + ' %'; updateLab_autosicmosfetprocess_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicmosfetprocess_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicmosfetprocess_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicmosfetprocess_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicmosfetprocess_7();">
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
                <div class="ro-label">Traction Inverter Output (kW)</div>
                <div class="ro-val" id="autosicmosfetprocess_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicmosfetprocess_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l7_q1">
            <div class="quiz-q-text">Why can current sharing imbalance between paralleled die, negligible at lower power levels, become a dominant reliability concern in megawatt-class all-SiC modules?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l7_q1', 0)">A) Current sharing imbalance between paralleled die scales up in impact as module-level current reaches megawatt-class magnitudes</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l7_q1', 1)">B) Current sharing imbalance between paralleled die always remains negligible regardless of total module current level</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l7_q1', 2)">C) Paralleled die current sharing has no relationship to the module's total power or current level</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l7_q1', 3)">D) Megawatt-class modules never actually use paralleled die architecture in their design</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l7_q2">
            <div class="quiz-q-text">Why must monolithic temperature and desaturation sensing qualification verify that sensing structures introduce no new leakage path or field concentration into the main power MOSFET?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l7_q2', 0)">A) Any compromise to the primary device's electrical integrity for the sake of adding sensing capability would defeat the purpose of integrating protective sensing in the first place</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l7_q2', 1)">B) Sensing structures never have any physical proximity to the main power MOSFET's critical regions</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l7_q2', 2)">C) Adding monolithic sensing always automatically improves the main power device's electrical integrity</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l7_q2', 3)">D) Field concentration and leakage paths have no relationship to whether sensing structures are integrated</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicmosfetprocess_l7_q3">
            <div class="quiz-q-text">What distinguishes SiC MOSFET Distinguished Fellow Honors from solving a single generation's process challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l7_q3', 0)">A) Candidates are judged on whether their contribution's benefit held up as voltage ratings and current densities scaled toward demanding megawatt-class applications</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single SiC process challenge once</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l7_q3', 2)">C) Scaling toward megawatt-class applications has no bearing on Fellow-level recognition criteria</button><button class="quiz-option" onclick="checkQuiz('autosicmosfetprocess_l7_q3', 3)">D) The bar for Fellow honors remains identical regardless of how SiC MOSFET requirements evolve over time</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicmosfetprocess_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive SiC MOSFET Applications Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC MOSFET Applications at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosicmo7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive SiC MOSFETs</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-SICMOS-929-L1-00000000-VERIFIED</div>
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
    "autosicmosfetprocess_l1_q1": {
        "correct": 0,
        "exp": "Because the cost premium of SiC is easier to justify when both benefits compound together, addressing multiple traction inverter constraints at once rather than relying on either improvement alone."
    },
    "autosicmosfetprocess_l1_q2": {
        "correct": 0,
        "exp": "By etching the gate vertically, trench architecture removes the lateral JFET resistance region inherent to planar designs, allowing more channel area to be packed into the same die footprint."
    },
    "autosicmosfetprocess_l1_q3": {
        "correct": 0,
        "exp": "Because efficiency improvements at the inverter stage compound multiplicatively with motor and battery efficiency throughout the drivetrain, the resulting system-level range benefit exceeds what the inverter-level number alone implies."
    },
    "autosicmosfetprocess_l2_q1": {
        "correct": 0,
        "exp": "Because thermal oxidation of SiC consumes silicon atoms while leaving carbon behind at the interface, these carbon-related defects create a substantially higher trap density than silicon's mature oxidation interface."
    },
    "autosicmosfetprocess_l2_q2": {
        "correct": 0,
        "exp": "Because nitridation outside its qualified process window can introduce new defects rather than continuing to passivate existing traps, the anneal conditions must be carefully bounded rather than simply maximized."
    },
    "autosicmosfetprocess_l2_q3": {
        "correct": 0,
        "exp": "Because other scattering mechanisms beyond trap density also affect mobility, direct device-level measurement through transconductance testing captures the actual achieved mobility more reliably than inferring it from Dit alone."
    },
    "autosicmosfetprocess_l3_q1": {
        "correct": 0,
        "exp": "Because the P-well establishes channel threshold behavior while source/drain establishes current injection resistance, damage in each region impacts a distinct performance aspect, requiring independent qualification of each."
    },
    "autosicmosfetprocess_l3_q2": {
        "correct": 0,
        "exp": "Because the gate oxide formation step depends on a genuinely clean SiC surface, any residual carbon left behind after cap removal would compromise the oxide's uniformity and quality."
    },
    "autosicmosfetprocess_l3_q3": {
        "correct": 0,
        "exp": "Because the stacking fault grows gradually with cumulative body diode conduction, a device carrying this latent defect can pass initial test and only show measurable degradation after extended field service."
    },
    "autosicmosfetprocess_l4_q1": {
        "correct": 0,
        "exp": "Because residual coupling through shared substrate material between the two trenches could undermine the architecture's intended independence, validation is needed to confirm the design actually delivers independently tunable performance."
    },
    "autosicmosfetprocess_l4_q2": {
        "correct": 0,
        "exp": "Because the geometric transition at the trench corner concentrates electric field lines, the oxide at the trench bottom experiences higher stress than sidewall or planar oxide regions that lack this corner geometry."
    },
    "autosicmosfetprocess_l4_q3": {
        "correct": 0,
        "exp": "Because BFOM is a material-level calculation that ignores practical device-level resistance contributors like channel and contact resistance, real devices always fall short of the BFOM-predicted theoretical minimum."
    },
    "autosicmosfetprocess_l5_q1": {
        "correct": 0,
        "exp": "Because the thin drift layer that gives SiC its efficiency advantage also provides less thermal mass, the device heats up faster during a fault and tolerates less time before thermal damage occurs."
    },
    "autosicmosfetprocess_l5_q2": {
        "correct": 0,
        "exp": "Because SiC concentrates higher current density into a smaller die area, its local power density exceeds silicon's at the same total power, meaning a silicon-adequate thermal path may not handle SiC's more concentrated heat load."
    },
    "autosicmosfetprocess_l5_q3": {
        "correct": 0,
        "exp": "Because copper's thermal expansion coefficient differs from aluminum's, the resulting fatigue behavior at the bond interface under thermal cycling differs as well, requiring dedicated qualification rather than relying on aluminum history."
    },
    "autosicmosfetprocess_l6_q1": {
        "correct": 0,
        "exp": "Because automotive designs commonly use negative off-state gate bias for noise immunity, gate oxide reliability must be validated under this real stress condition in addition to the positive bias used during normal conduction."
    },
    "autosicmosfetprocess_l6_q2": {
        "correct": 0,
        "exp": "Because stacking fault growth accumulates with body diode conduction, a device qualified against a lighter duty cycle may not show the same reliability margin in an application circuit imposing heavier body diode usage."
    },
    "autosicmosfetprocess_l6_q3": {
        "correct": 0,
        "exp": "Because SiC's inherently higher interface trap density raises its baseline leakage distribution compared to silicon, directly reusing silicon's PAT limit-setting methodology would misclassify normal SiC devices as statistical outliers."
    },
    "autosicmosfetprocess_l7_q1": {
        "correct": 0,
        "exp": "Because the absolute magnitude of imbalance scales with total module current, a sharing discrepancy that was negligible at lower power becomes a significant reliability concern once currents reach megawatt-class levels."
    },
    "autosicmosfetprocess_l7_q2": {
        "correct": 0,
        "exp": "Because the entire point of integrating protective sensing is to improve reliability without compromising the device, qualification must confirm the sensing structures do not themselves introduce a new weakness into the power MOSFET."
    },
    "autosicmosfetprocess_l7_q3": {
        "correct": 0,
        "exp": "Because SiC MOSFET requirements have scaled toward increasingly demanding megawatt-class heavy-duty applications, Fellow-level recognition specifically evaluates whether a contribution's value persisted across that scaling, not just its original-era performance."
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
        "title": "Automotive SiC MOSFET Applications Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC MOSFET Applications at Level 1."
    },
    "2": {
        "title": "Automotive SiC MOSFET Applications Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC MOSFET Applications at Level 2."
    },
    "3": {
        "title": "Automotive SiC MOSFET Applications Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC MOSFET Applications at Level 3."
    },
    "4": {
        "title": "Automotive SiC MOSFET Applications Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC MOSFET Applications at Level 4."
    },
    "5": {
        "title": "Automotive SiC MOSFET Applications Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC MOSFET Applications at Level 5."
    },
    "6": {
        "title": "Automotive SiC MOSFET Applications AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC MOSFET Applications at Level 6."
    },
    "7": {
        "title": "Automotive SiC MOSFET Applications Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC MOSFET Applications at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautosicmo' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-SICMOS-929-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autosicmosfetprocess_1() {

                    var c1 = parseFloat(document.getElementById('autosicmosfetprocess_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicmosfetprocess_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicmosfetprocess_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autosicmosfetprocess_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicmosfetprocess_2() {

                    var c1 = parseFloat(document.getElementById('autosicmosfetprocess_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicmosfetprocess_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicmosfetprocess_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autosicmosfetprocess_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicmosfetprocess_3() {

                    var c1 = parseFloat(document.getElementById('autosicmosfetprocess_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicmosfetprocess_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicmosfetprocess_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autosicmosfetprocess_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicmosfetprocess_4() {

                    var c1 = parseFloat(document.getElementById('autosicmosfetprocess_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicmosfetprocess_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicmosfetprocess_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autosicmosfetprocess_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicmosfetprocess_5() {

                    var c1 = parseFloat(document.getElementById('autosicmosfetprocess_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicmosfetprocess_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicmosfetprocess_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autosicmosfetprocess_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicmosfetprocess_6() {

                    var c1 = parseFloat(document.getElementById('autosicmosfetprocess_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicmosfetprocess_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicmosfetprocess_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autosicmosfetprocess_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicmosfetprocess_7() {

                    var c1 = parseFloat(document.getElementById('autosicmosfetprocess_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicmosfetprocess_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicmosfetprocess_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autosicmosfetprocess_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autosicmosfetprocess_1();
    updateLab_autosicmosfetprocess_2();
    updateLab_autosicmosfetprocess_3();
    updateLab_autosicmosfetprocess_4();
    updateLab_autosicmosfetprocess_5();
    updateLab_autosicmosfetprocess_6();
    updateLab_autosicmosfetprocess_7();
    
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
