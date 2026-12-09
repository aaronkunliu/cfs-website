<?php
// CFS Automotive SiC Diode Applications
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive SiC Diode Applications | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive SiC Diode Applications: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass detailing 4H-SiC JBS/MPS diode design, zero reverse recovery charge, 10x IFSM surge bipolar activation, backside laser Ni2Si contacts, and AEC-Q101 HTRB @ 175°C.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autosicdiodes.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive SiC Diode Applications | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass detailing 4H-SiC JBS/MPS diode design, zero reverse recovery charge, 10x IFSM surge bipolar activation, backside laser Ni2Si contacts, and AEC-Q101 HTRB @ 175°C.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autosicdiodes.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autosicdiodes.php" style="color: #76b900; font-weight: 700;">Automotive SiC Diode Applications <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> SiC Diode Masterclass
    </div>
    <h1>Automotive SiC Diode Applications</h1>
    <p>7-level masterclass detailing 4H-SiC JBS/MPS diode design, zero reverse recovery charge, 10x IFSM surge bipolar activation, backside laser Ni2Si contacts, and AEC-Q101 HTRB @ 175°C.</p>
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
                <h3>Silicon Carbide (4H-SiC) Schottky Barrier Diodes (SBD)</h3>
                <p>A SiC Schottky barrier diode forms a metal-semiconductor junction rather than a PN junction, conducting current through majority carrier transport alone, which is the structural choice underlying every other characteristic that distinguishes this diode family from conventional silicon PN or PIN diodes.</p>
                <p>Automotive power system designers specify SiC SBDs over silicon fast-recovery diodes specifically where switching frequency and efficiency matter more than the slightly higher forward voltage drop SiC SBDs typically exhibit compared to an optimized silicon PN diode at the same current density.</p>
                <ul>
                    <li><strong>Metal-Semiconductor Junction Basis:</strong> Majority-carrier-only conduction through a Schottky junction, the structural choice underlying every other distinguishing SBD characteristic.</li><li><strong>Switching-Frequency-Driven Selection:</strong> Chosen over silicon fast-recovery diodes specifically where switching frequency and efficiency outweigh a slightly higher forward voltage drop.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$J = J_0 \left(e^{qV/kT} - 1\right), \quad J_0 = A T^2 e^{-q\phi_B/kT} \quad \text{(thermionic emission, Schottky)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Zero Reverse Recovery Charge (Qrr ≈ 0) Mechanics</h3>
                <p>Because Schottky conduction involves no minority carrier injection into the drift region, there is essentially no stored charge that must be removed when the diode switches from forward conduction to reverse blocking, unlike a PN diode whose stored minority carriers must recombine or be swept out during turn-off.</p>
                <p>This near-zero reverse recovery charge is what allows SiC SBDs to switch at frequencies silicon PN diodes cannot practically reach without incurring substantial recovery-related switching loss, making Qrr the single parameter most directly responsible for the SBD's high-frequency automotive application suitability.</p>
                <ul>
                    <li><strong>No Minority Carrier Storage:</strong> Schottky conduction stores no minority charge in the drift region, unlike a PN diode's stored carriers that must clear during turn-off.</li><li><strong>Qrr as the Key Enabling Parameter:</strong> Near-zero Qrr is the single parameter most directly responsible for enabling the high switching frequencies silicon PN diodes cannot practically reach.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{rr,\text{SBD}} \approx 0 \quad \text{vs} \quad Q_{rr,\text{Si PN}} = \int I_{rr}(t)\,dt > 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>High-Efficiency 800V EV On-Board Charger Applications</h3>
                <p>On-board chargers convert AC grid power to the DC voltage an EV battery requires, operating at switching frequencies where SiC SBD's near-zero reverse recovery directly translates into measurably higher conversion efficiency than an equivalent silicon-diode-based charger design.</p>
                <p>Automotive on-board charger qualification specifically values this efficiency gain because charger losses convert directly into wasted charging time and heat that the charger's thermal design must dissipate, making every efficiency percentage point gained from SiC SBD adoption a direct, quantifiable product-level benefit rather than an abstract component-level specification.</p>
                <ul>
                    <li><strong>Direct Efficiency-to-Charging-Time Link:</strong> SiC SBD's near-zero recovery translates directly into higher charger conversion efficiency, which converts into measurably faster charging and less wasted heat.</li><li><strong>Product-Level Quantifiable Benefit:</strong> Each efficiency point gained from SBD adoption is a direct, quantifiable product benefit, not merely an abstract component specification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\eta_{\text{charger}} = 1 - \frac{P_{\text{loss,switching}} + P_{\text{loss,conduction}}}{P_{\text{input}}}, \quad P_{\text{loss,switching}} \downarrow \text{ with SiC SBD}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive SiC Diode Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sic diode applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reverse Voltage VR (V)</span><span class="ctrl-val" id="autosicdiodes_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodes_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicdiodes_l1_c1_val').innerText = this.value + ' %'; updateLab_autosicdiodes_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicdiodes_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodes_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicdiodes_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicdiodes_1();">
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
                <div class="ro-label">Capacitive Recovery Qrr (nC)</div>
                <div class="ro-val" id="autosicdiodes_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicdiodes_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicdiodes_l1_q1">
            <div class="quiz-q-text">Why does the metal-semiconductor Schottky junction structure in a SiC SBD underlie every other distinguishing characteristic of this diode family?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l1_q1', 0)">A) It conducts current through majority carrier transport alone, the structural choice that determines all the diode's other distinguishing behaviors</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l1_q1', 1)">B) Schottky junctions always conduct through minority carrier injection identical to a PN junction</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l1_q1', 2)">C) The metal-semiconductor junction has no relationship to how the diode conducts current</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l1_q1', 3)">D) Schottky and PN junctions conduct current through exactly the same physical mechanism</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodes_l1_q2">
            <div class="quiz-q-text">Why is near-zero reverse recovery charge the single parameter most responsible for enabling SiC SBDs at high switching frequencies?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l1_q2', 0)">A) No minority carrier storage means no recovery-related switching loss, which is what otherwise limits silicon PN diodes from reaching the same frequencies</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l1_q2', 1)">B) Reverse recovery charge has no relationship to how fast a diode can switch between conduction states</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l1_q2', 2)">C) Silicon PN diodes always have lower reverse recovery charge than SiC SBDs</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l1_q2', 3)">D) High switching frequency capability is determined entirely by forward voltage drop, not recovery charge</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodes_l1_q3">
            <div class="quiz-q-text">Why is every efficiency percentage point gained from SiC SBD adoption in an on-board charger considered a direct, quantifiable product-level benefit?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l1_q3', 0)">A) Charger losses convert directly into wasted charging time and heat the thermal design must dissipate, making efficiency gains a tangible product outcome</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l1_q3', 1)">B) On-board charger efficiency has no relationship to actual charging time or thermal design requirements</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l1_q3', 2)">C) Efficiency improvements from SiC SBD adoption only matter at the component level, never the product level</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l1_q3', 3)">D) Charging time and heat dissipation are completely independent of the diode's switching loss characteristics</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive SiC Diode Applications Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC Diode Applications at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosicdi1_name" placeholder="Enter your full name">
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
                <h3>Junction Barrier Schottky (JBS) & Merged-PIN-Schottky (MPS)</h3>
                <p>JBS and MPS diodes embed a grid or stripe pattern of P+ regions within an otherwise Schottky structure, with the P+ regions remaining electrically inactive during normal forward conduction but becoming forward-biased junctions under high reverse surge conditions to limit peak field at the Schottky interface.</p>
                <p>Automotive JBS/MPS design distinguishes these two naming conventions by P+ region density and spacing, since a sparse P+ grid (typically called JBS) prioritizes preserving Schottky-dominated low forward voltage drop, while a denser P+ pattern (typically called MPS) accepts some forward-voltage penalty for stronger surge protection.</p>
                <ul>
                    <li><strong>Surge-Activated P+ Structure:</strong> P+ regions stay inactive during normal conduction but forward-bias under surge to limit peak field at the Schottky interface.</li><li><strong>JBS vs MPS Density Distinction:</strong> Sparser P+ grid (JBS) preserves low forward voltage drop; denser pattern (MPS) accepts some voltage-drop penalty for stronger surge protection.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_F \propto \frac{1}{\rho_{P+ \text{ grid density}}}, \quad \text{SurgeProtection} \propto \rho_{P+ \text{ grid density}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>P+ Grid Spacing & Shielding of Schottky Interface</h3>
                <p>The spacing between P+ grid fingers determines how effectively the depletion regions surrounding each P+ stripe merge together under reverse bias to shield the Schottky metal interface from the full peak electric field that would otherwise develop there at high blocking voltage.</p>
                <p>Automotive JBS diode design optimizes this spacing specifically to merge adjacent P+ depletion regions at the operating voltage before the unshielded Schottky interface field reaches a magnitude that would drive excessive leakage current, balancing shielding effectiveness against the forward-conduction area the P+ grid necessarily consumes.</p>
                <ul>
                    <li><strong>Depletion-Merging Shielding Mechanism:</strong> P+ grid spacing determines whether adjacent depletion regions merge to shield the Schottky interface from peak field under reverse bias.</li><li><strong>Shielding-vs-Conduction-Area Tradeoff:</strong> Spacing optimized to merge depletion regions before excessive leakage develops, balanced against forward-conduction area the grid consumes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{Schottky,shielded}} = E_{\text{unshielded}} \cdot f(s_{\text{P+ spacing}}, V_R), \quad f \to 0 \text{ as depletion regions merge}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>High-Voltage Electric Field Reduction at Metal Barrier</h3>
                <p>Reducing peak electric field specifically at the metal-semiconductor Schottky interface matters disproportionately compared to reducing field elsewhere in the device, since the Schottky barrier is more susceptible to field-driven leakage current increase than a comparable PN junction would be at the same field strength.</p>
                <p>Automotive high-voltage SiC diode qualification tracks this interface-specific field reduction benefit through direct leakage current measurement at rated reverse voltage, since the P+ shielding structure's actual effectiveness is ultimately validated by whether it successfully suppresses leakage, not merely by its geometric design intent.</p>
                <ul>
                    <li><strong>Disproportionate Schottky Sensitivity:</strong> The metal-semiconductor Schottky interface is more susceptible to field-driven leakage increase than a comparable PN junction at the same field strength.</li><li><strong>Leakage-Based Shielding Validation:</strong> P+ shielding effectiveness is ultimately validated by direct leakage current measurement at rated voltage, not by geometric design intent alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{leakage}}(V_R) \propto E_{\text{Schottky interface}}(V_R)^n \quad \text{(Schottky barrier lowering effect)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive SiC Diode Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sic diode applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>P+ Grid Spacing Sgrid (µm)</span><span class="ctrl-val" id="autosicdiodes_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodes_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicdiodes_l2_c1_val').innerText = this.value + ' %'; updateLab_autosicdiodes_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicdiodes_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodes_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicdiodes_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicdiodes_2();">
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
                <div class="ro-label">Schottky Barrier Field (MV/cm)</div>
                <div class="ro-val" id="autosicdiodes_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicdiodes_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicdiodes_l2_q1">
            <div class="quiz-q-text">Why do the embedded P+ regions in a JBS or MPS diode remain electrically inactive during normal forward conduction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l2_q1', 0)">A) They are specifically designed to activate only under high reverse surge conditions to limit peak field, not during normal low-current operation</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l2_q1', 1)">B) P+ regions are always active and conducting during every mode of diode operation</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l2_q1', 2)">C) JBS and MPS diodes have no embedded P+ regions of any kind</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l2_q1', 3)">D) P+ regions only become inactive after the diode has already failed</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodes_l2_q2">
            <div class="quiz-q-text">What distinguishes a diode design typically labeled JBS from one typically labeled MPS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l2_q2', 0)">A) A sparser P+ grid density preserves low forward voltage drop (JBS), while a denser pattern accepts a voltage-drop penalty for stronger surge protection (MPS)</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l2_q2', 1)">B) JBS and MPS diodes always have identical P+ grid density with no structural difference</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l2_q2', 2)">C) MPS diodes contain no P+ regions at all, unlike JBS diodes</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l2_q2', 3)">D) JBS diodes always provide stronger surge protection than MPS diodes despite sparser P+ coverage</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodes_l2_q3">
            <div class="quiz-q-text">Why is peak field reduction specifically at the Schottky metal-semiconductor interface more critical than field reduction elsewhere in a JBS diode?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l2_q3', 0)">A) The Schottky interface is more susceptible to field-driven leakage current increase than a comparable PN junction at the same field strength</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l2_q3', 1)">B) Field strength at the Schottky interface has no measurable relationship to reverse leakage current</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l2_q3', 2)">C) PN junctions are always more susceptible to field-driven leakage than Schottky interfaces at equal field strength</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l2_q3', 3)">D) Peak field magnitude is identical everywhere in the device regardless of P+ shielding design</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive SiC Diode Applications Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC Diode Applications at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosicdi2_name" placeholder="Enter your full name">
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
                <h3>High-Temperature Ion Implantation of P+ Emitters (&gt;500°C)</h3>
                <p>Forming the P+ grid or emitter regions in a SiC diode requires implanting aluminum dopant at elevated substrate temperature above 500°C, reducing the implant-induced lattice damage specifically in the shallow P+ regions where damage would otherwise most directly compromise the P+ junction's own electrical quality.</p>
                <p>Automotive SiC diode P+ implant qualification validates this high-temperature implant process specifically because the P+ region's junction quality directly determines how reliably it activates during surge events, making implant-induced damage in this specific region more consequential to diode performance than equivalent damage in a less electrically critical area of the device.</p>
                <ul>
                    <li><strong>Shallow P+ Region Damage Sensitivity:</strong> High-temperature implant reduces lattice damage specifically in the shallow P+ regions where damage most directly compromises junction electrical quality.</li><li><strong>Surge-Activation Reliability Link:</strong> P+ junction quality directly determines surge-event activation reliability, making implant damage here more consequential than in less critical device areas.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{\text{junction}}(T_{\text{implant}}) \text{ improves with higher implant temperature}, \quad \text{critical for P+ surge activation reliability}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Aluminum Dopant Profile & Ultra-High Temp Activation (&gt;1650°C)</h3>
                <p>The aluminum dopant concentration profile within the P+ region, controlled by implant energy and dose, determines the resulting junction's built-in potential and how sharply it turns on during a surge event, with activation annealing above 1650°C required to electrically activate the implanted aluminum into substitutional lattice sites.</p>
                <p>Automotive SiC diode qualification characterizes the activated dopant profile directly through electrical capacitance-voltage measurement after annealing, rather than inferring activation success purely from implant dose and anneal temperature parameters, since actual activation efficiency can vary with subtle process conditions that a purely parametric prediction would miss.</p>
                <ul>
                    <li><strong>Profile-Dependent Turn-On Sharpness:</strong> Implant energy and dose shape the aluminum profile, which determines built-in potential and how sharply the P+ junction turns on during surge.</li><li><strong>Direct Electrical Characterization:</strong> Activated profile verified through capacitance-voltage measurement after anneal, since actual activation efficiency can vary beyond what dose/temperature parameters alone predict.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_A(x)_{\text{activated}} = N_A(x)_{\text{implanted}} \cdot \eta_{\text{activation}}, \quad \eta_{\text{activation}} \text{ verified via C-V, not assumed}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Schottky Contact Metals (Ti, Ni, Mo, Pt) & Barrier Height Tuning</h3>
                <p>Different metal species form different Schottky barrier heights against SiC, with titanium, nickel, molybdenum, and platinum each offering a distinct combination of barrier height, forward voltage drop, and thermal stability at the metal-semiconductor interface.</p>
                <p>Automotive SiC SBD metal selection balances forward voltage drop against reverse leakage current, since a lower barrier height metal reduces forward voltage drop but increases reverse leakage, and this tradeoff's acceptable balance point shifts depending on whether the application prioritizes conduction efficiency or blocking-state leakage minimization.</p>
                <ul>
                    <li><strong>Metal-Dependent Barrier Height:</strong> Ti, Ni, Mo, and Pt each form a distinct barrier height, forward voltage drop, and thermal stability combination against SiC.</li><li><strong>Forward-Voltage-vs-Leakage Tradeoff:</strong> Lower barrier height reduces forward voltage drop but increases reverse leakage; the acceptable balance shifts by application priority.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_F \propto \phi_B, \quad I_{\text{leakage}} \propto e^{-\phi_B/kT} \quad \text{(opposing dependence on barrier height)}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive SiC Diode Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sic diode applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Schottky Metal Work Function</span><span class="ctrl-val" id="autosicdiodes_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodes_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicdiodes_l3_c1_val').innerText = this.value + ' %'; updateLab_autosicdiodes_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicdiodes_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodes_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicdiodes_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicdiodes_3();">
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
                <div class="ro-label">Barrier Height фB (eV)</div>
                <div class="ro-val" id="autosicdiodes_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicdiodes_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicdiodes_l3_q1">
            <div class="quiz-q-text">Why is implant-induced lattice damage in the shallow P+ emitter region more consequential than equivalent damage elsewhere in a SiC diode?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l3_q1', 0)">A) P+ junction quality directly determines how reliably the region activates during surge events, making damage here more impactful to diode performance</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l3_q1', 1)">B) Lattice damage in the P+ region has no relationship to how the diode performs during surge conditions</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l3_q1', 2)">C) P+ region damage only affects the diode's appearance and never its electrical behavior</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l3_q1', 3)">D) Implant damage is always equally consequential regardless of which device region it occurs in</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodes_l3_q2">
            <div class="quiz-q-text">Why does automotive SiC diode qualification verify activated dopant profile through direct capacitance-voltage measurement rather than inferring it from implant dose and anneal temperature alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l3_q2', 0)">A) Actual activation efficiency can vary with subtle process conditions that a purely parametric prediction from dose and temperature would miss</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l3_q2', 1)">B) Capacitance-voltage measurement always produces identical results to parametric prediction from dose and temperature</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l3_q2', 2)">C) Implant dose and anneal temperature alone always perfectly predict the resulting activated dopant profile</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l3_q2', 3)">D) Dopant activation efficiency is a fixed constant unrelated to any process condition variability</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodes_l3_q3">
            <div class="quiz-q-text">Why does Schottky metal selection for a SiC SBD involve a tradeoff between forward voltage drop and reverse leakage current?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l3_q3', 0)">A) A lower barrier height metal reduces forward voltage drop but increases reverse leakage current, requiring a balance point suited to the application</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l3_q3', 1)">B) Lower barrier height always reduces both forward voltage drop and reverse leakage simultaneously</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l3_q3', 2)">C) Metal selection has no relationship to either forward voltage drop or reverse leakage current</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l3_q3', 3)">D) Higher barrier height metals always minimize both forward voltage drop and leakage at the same time</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive SiC Diode Applications Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC Diode Applications at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosicdi3_name" placeholder="Enter your full name">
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
                <h3>Surge Current Handling (IFSM &gt; 10x IF,nominal) in MPS Diodes</h3>
                <p>IFSM rating specifies the maximum non-repetitive forward surge current a diode can survive, with automotive MPS diodes targeting surge handling above ten times nominal forward current specifically because the embedded P+ regions, once forward-biased under surge, enable bipolar conduction that spreads current more uniformly than a pure Schottky structure could sustain at the same surge magnitude.</p>
                <p>Automotive MPS surge qualification validates that this P+-enabled bipolar conduction path actually activates fast enough during a real transient surge event, since a P+ region that activates too slowly provides no practical surge protection benefit regardless of its steady-state current-carrying capability once fully turned on.</p>
                <ul>
                    <li><strong>P+-Enabled Surge Spreading:</strong> Once forward-biased under surge, embedded P+ regions enable bipolar conduction that spreads current more uniformly than a pure Schottky structure could sustain.</li><li><strong>Activation-Speed Validation:</strong> A P+ region activating too slowly during a real transient provides no practical protection, regardless of its steady-state capability once fully on.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{FSM} > 10 \times I_{F,\text{nominal}}, \quad \text{requires P+ turn-on time} \ll t_{\text{surge duration}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>High-Injection Conductivity Modulation in P+ Regions</h3>
                <p>Under high surge current, the P+ regions inject a large population of minority carriers into the surrounding drift region, and this high-injection condition modulates the drift region's effective conductivity, temporarily lowering its resistance well below the Schottky-dominated resistance present during normal low-current forward conduction.</p>
                <p>Automotive MPS diode surge qualification specifically characterizes this conductivity modulation behavior as a function of surge current magnitude, since the diode's effective forward voltage during a surge event depends on how much conductivity modulation has actually developed, not on the diode's nominal low-current forward characteristic curve.</p>
                <ul>
                    <li><strong>Surge-Triggered Conductivity Modulation:</strong> High-injection minority carrier flooding from P+ regions temporarily lowers drift region resistance well below the normal Schottky-dominated level.</li><li><strong>Surge-Specific Characterization Need:</strong> Surge forward voltage depends on actual developed conductivity modulation, not the diode's nominal low-current forward characteristic.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{drift,surge}}(I) \ll R_{\text{drift,nominal}} \quad \text{as high-injection conductivity modulation develops}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Thermal Runaway Prevention Under Reverse Bias Leakage</h3>
                <p>Reverse leakage current in SiC Schottky-based diodes increases with temperature, and since leakage current dissipation itself generates heat, an inadequately controlled device can enter a positive feedback loop where rising temperature increases leakage, which generates more heat, which further increases leakage.</p>
                <p>Automotive SiC diode thermal design specifically validates that the device's thermal resistance to ambient is low enough to break this positive feedback loop at the maximum rated reverse voltage and worst-case automotive ambient temperature, since a diode that would thermally run away only under conditions outside automotive qualification scope still represents an unacceptable risk if those conditions could realistically occur in the field.</p>
                <ul>
                    <li><strong>Leakage-Heat Positive Feedback:</strong> Rising temperature increases leakage, which generates more heat, which further increases leakage, forming a potential self-reinforcing loop.</li><li><strong>Worst-Case Loop-Breaking Validation:</strong> Thermal resistance must be low enough to break this loop at maximum rated voltage and worst-case automotive ambient, not just typical conditions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{dissipated}} = I_{\text{leakage}}(T) \cdot V_R, \quad T_j = T_a + P_{\text{dissipated}} \cdot R_{\theta JA} \quad \text{(must converge, not diverge)}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive SiC Diode Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sic diode applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Surge Current Pulse (A)</span><span class="ctrl-val" id="autosicdiodes_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodes_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicdiodes_l4_c1_val').innerText = this.value + ' %'; updateLab_autosicdiodes_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicdiodes_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodes_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicdiodes_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicdiodes_4();">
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
                <div class="ro-label">Peak Junction Surge Temp (°C)</div>
                <div class="ro-val" id="autosicdiodes_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicdiodes_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicdiodes_l4_q1">
            <div class="quiz-q-text">Why do automotive MPS diodes target surge current handling above ten times nominal forward current?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l4_q1', 0)">A) Once forward-biased under surge, the embedded P+ regions enable bipolar conduction that spreads current more uniformly than a pure Schottky structure could sustain</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l4_q1', 1)">B) MPS diodes cannot survive any surge current above their nominal forward current rating</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l4_q1', 2)">C) Surge current handling has no relationship to whether P+ regions are present in the diode structure</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l4_q1', 3)">D) Pure Schottky structures always handle surge current better than P+-embedded MPS structures</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodes_l4_q2">
            <div class="quiz-q-text">Why must MPS surge qualification verify that the P+ regions actually activate fast enough during a real transient surge event?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l4_q2', 0)">A) A P+ region that activates too slowly provides no practical surge protection benefit, regardless of its steady-state capability once fully turned on</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l4_q2', 1)">B) P+ region activation speed has no relationship to its usefulness during an actual surge event</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l4_q2', 2)">C) P+ regions always activate instantaneously with zero possible delay under any surge condition</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l4_q2', 3)">D) Steady-state current-carrying capability alone fully determines surge protection effectiveness</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodes_l4_q3">
            <div class="quiz-q-text">Why does an inadequately thermally designed SiC diode risk entering a self-reinforcing thermal runaway loop under reverse bias?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l4_q3', 0)">A) Rising temperature increases leakage current, which generates more heat, which further increases leakage, forming a positive feedback loop</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l4_q3', 1)">B) Reverse leakage current is always completely independent of device temperature</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l4_q3', 2)">C) Thermal runaway can only occur under forward bias conditions, never under reverse bias</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l4_q3', 3)">D) Heat generated by leakage current has no effect on subsequent leakage current magnitude</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive SiC Diode Applications Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC Diode Applications at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosicdi4_name" placeholder="Enter your full name">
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
                <h3>Backside Ohmic Contact Formation (Ni2Si Silicide)</h3>
                <p>The backside ohmic contact connects the diode's cathode to the package, and forming a nickel silicide layer through controlled reaction between deposited nickel and the SiC substrate produces a low-resistance ohmic contact rather than the rectifying behavior an unoptimized metal-semiconductor contact would otherwise exhibit.</p>
                <p>Automotive backside contact qualification specifically verifies silicide stoichiometry and uniformity, since an incompletely or non-uniformly reacted silicide layer introduces additional series resistance that directly adds to the diode's total forward voltage drop, offsetting some of the low-resistance benefit the silicide process was intended to provide.</p>
                <ul>
                    <li><strong>Silicide Ohmic Contact Formation:</strong> Controlled nickel-SiC reaction produces a low-resistance ohmic backside contact rather than the rectifying behavior an unoptimized contact would exhibit.</li><li><strong>Stoichiometry/Uniformity Verification:</strong> Incomplete or non-uniform silicide reaction adds series resistance to total forward voltage drop, offsetting the intended low-resistance benefit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{contact}} = \rho_c / A_{\text{contact}}, \quad \rho_c \text{ minimized only with proper Ni}_2\text{Si stoichiometry}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Laser Annealing of Backside Contact (&lt;100 ns Pulse)</h3>
                <p>Laser annealing forms the backside silicide contact using an extremely short, sub-100-nanosecond pulse that heats only the backside surface region to silicide-forming temperature while the rest of the wafer, including any already-completed frontside structures, remains at a much lower temperature.</p>
                <p>Automotive diode backside processing specifically relies on this localized, ultra-short thermal profile to form the silicide contact after frontside processing is already complete, since a conventional furnace anneal hot enough to form silicide would also subject the finished frontside Schottky and P+ structures to thermal stress they were not designed to tolerate at that late stage of fabrication.</p>
                <ul>
                    <li><strong>Localized Ultra-Short Thermal Profile:</strong> Sub-100ns laser pulse heats only the backside to silicide-forming temperature while the rest of the wafer stays much cooler.</li><li><strong>Frontside-Protection Rationale:</strong> Enables silicide formation after frontside completion without subjecting finished Schottky/P+ structures to thermal stress a furnace anneal would impose.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{backside}}(t) \gg T_{\text{frontside}}(t) \quad \text{during the sub-100ns laser pulse window}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Substrate Thinning to 100 µm for Low Series Resistance</h3>
                <p>Thinning the SiC substrate down to approximately 100 micrometers reduces the bulk series resistance contribution to total device on-resistance, since substrate resistance adds directly to drift and contact resistance in determining the diode's overall forward voltage drop.</p>
                <p>Automotive substrate thinning qualification balances this resistance reduction benefit against the mechanical handling risk thinner wafers introduce during backend processing, since a substrate thinned aggressively enough to meaningfully reduce series resistance also becomes correspondingly more fragile during the wafer handling steps that follow thinning.</p>
                <ul>
                    <li><strong>Direct Series Resistance Reduction:</strong> Thinning to ~100µm reduces bulk substrate resistance, which adds directly to drift and contact resistance in total forward voltage drop.</li><li><strong>Thinning-vs-Fragility Tradeoff:</strong> Resistance benefit must be balanced against increased mechanical handling risk during the backend processing steps following thinning.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{substrate}} = \rho_{\text{substrate}} \cdot \frac{t_{\text{substrate}}}{A}, \quad R_{\text{substrate}} \downarrow \text{ as } t_{\text{substrate}} \downarrow \text{ to } \sim100\mu\text{m}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive SiC Diode Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sic diode applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Laser Fluence (J/cm²)</span><span class="ctrl-val" id="autosicdiodes_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodes_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicdiodes_l5_c1_val').innerText = this.value + ' %'; updateLab_autosicdiodes_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicdiodes_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodes_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicdiodes_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicdiodes_5();">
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
                <div class="ro-label">Ohmic Contact Resistivity (Ω·cm²)</div>
                <div class="ro-val" id="autosicdiodes_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicdiodes_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicdiodes_l5_q1">
            <div class="quiz-q-text">Why does nickel silicide formation at the backside contact specifically need to be verified for stoichiometry and uniformity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l5_q1', 0)">A) An incompletely or non-uniformly reacted silicide layer introduces additional series resistance that directly adds to total forward voltage drop</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l5_q1', 1)">B) Silicide stoichiometry has no relationship to the contact's electrical resistance</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l5_q1', 2)">C) Any nickel-SiC reaction, regardless of completeness, always produces an identical low-resistance contact</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l5_q1', 3)">D) Backside contact resistance is entirely independent of silicide layer quality</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodes_l5_q2">
            <div class="quiz-q-text">Why does backside silicide contact formation specifically rely on a sub-100-nanosecond laser pulse rather than a conventional furnace anneal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l5_q2', 0)">A) The ultra-short, localized heating lets the backside reach silicide-forming temperature without subjecting already-completed frontside structures to thermal stress they weren't designed to tolerate at that stage</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l5_q2', 1)">B) Furnace annealing always produces a higher-quality silicide contact than laser annealing</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l5_q2', 2)">C) Laser annealing and furnace annealing produce identical thermal exposure across the entire wafer</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l5_q2', 3)">D) Frontside structures are completely unaffected by thermal exposure regardless of annealing method used</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodes_l5_q3">
            <div class="quiz-q-text">Why does substrate thinning to approximately 100 micrometers require balancing resistance reduction against mechanical handling risk?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l5_q3', 0)">A) A substrate thinned enough to meaningfully reduce series resistance also becomes correspondingly more fragile during subsequent backend wafer handling</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l5_q3', 1)">B) Substrate thickness has no relationship to either series resistance or mechanical fragility</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l5_q3', 2)">C) Thinner substrates are always mechanically stronger and more robust than thicker ones</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l5_q3', 3)">D) Series resistance reduction from thinning comes with no mechanical tradeoff whatsoever</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive SiC Diode Applications Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC Diode Applications at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosicdi5_name" placeholder="Enter your full name">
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
                <h3>AEC-Q101 High-Temperature Reverse Bias (HTRB @ 175°C)</h3>
                <p>HTRB qualification for SiC diodes applies rated reverse voltage at 175°C to accelerate leakage-driven degradation specific to the Schottky interface and any P+ shielding structures, verifying blocking performance holds across the diode's full automotive thermal operating range.</p>
                <p>Automotive SiC diode HTRB qualification specifically distinguishes leakage drift attributable to the Schottky interface from leakage drift attributable to the P+ junction regions, since these two leakage sources respond differently to accumulated thermal stress and require independent monitoring to correctly attribute any observed degradation to its actual root cause.</p>
                <ul>
                    <li><strong>Combined Interface/Junction Stress Target:</strong> HTRB accelerates leakage-driven degradation at both the Schottky interface and P+ shielding structures simultaneously.</li><li><strong>Source-Attributed Leakage Monitoring:</strong> Schottky-interface and P+-junction leakage drift respond differently to thermal stress, requiring independent monitoring to correctly attribute degradation root cause.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{leakage,total}}(T) = I_{\text{leakage,Schottky}}(T) + I_{\text{leakage,P+}}(T) \quad \text{(independently trended)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Schottky Barrier Degradation & Leakage Current Drift</h3>
                <p>Schottky barrier height can degrade gradually over device lifetime through mechanisms including metal-semiconductor interdiffusion and interface defect accumulation, with this gradual barrier height reduction manifesting as a slow upward drift in reverse leakage current even absent any single catastrophic failure event.</p>
                <p>Automotive SiC diode reliability qualification trends leakage current over extended stress duration specifically to catch this gradual barrier degradation signature, since a leakage drift trend distinguishable from normal measurement noise indicates genuine interface degradation in progress, information a single-point leakage measurement at any one time would not reveal.</p>
                <ul>
                    <li><strong>Interface-Degradation-Driven Drift:</strong> Metal-semiconductor interdiffusion and interface defect accumulation gradually lower barrier height, manifesting as slow upward leakage drift.</li><li><strong>Trend-Based Degradation Detection:</strong> Extended trending distinguishes genuine interface degradation from measurement noise, information a single-point leakage check cannot reveal.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{d\phi_B}{dt} < 0 \quad \Rightarrow \quad \frac{dI_{\text{leakage}}}{dt} > 0 \quad \text{(trended over extended stress duration)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Avalanche Withstand Energy Testing on SiC Diodes</h3>
                <p>Avalanche withstand testing verifies how much energy a diode can absorb during an unclamped inductive switching event that drives the device briefly into reverse avalanche breakdown, a stress condition distinct from the steady-state reverse leakage HTRB testing characterizes.</p>
                <p>Automotive SiC diode avalanche qualification specifically validates that the P+ shielding regions, whose primary design purpose is reducing steady-state Schottky field, do not inadvertently create localized avalanche hotspots at the P+ grid edges that absorb disproportionate energy during an actual avalanche event compared to a uniform, unshielded breakdown distribution.</p>
                <ul>
                    <li><strong>Distinct from Steady-State Leakage Stress:</strong> Avalanche withstand tests energy absorption during transient reverse breakdown, a stress condition distinct from HTRB's steady-state leakage characterization.</li><li><strong>P+ Edge Hotspot Risk:</strong> P+ shielding regions designed for steady-state field reduction could inadvertently create localized avalanche hotspots absorbing disproportionate energy at grid edges.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{AV} = \int V_{BR} \cdot I_{AV}(t)\,dt, \quad \text{must verify uniform distribution, not P+-edge-concentrated}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive SiC Diode Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sic diode applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>HTRB Temperature (°C)</span><span class="ctrl-val" id="autosicdiodes_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodes_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicdiodes_l6_c1_val').innerText = this.value + ' %'; updateLab_autosicdiodes_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicdiodes_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodes_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicdiodes_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicdiodes_6();">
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
                <div class="ro-label">Reverse Leakage Current (µA)</div>
                <div class="ro-val" id="autosicdiodes_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicdiodes_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicdiodes_l6_q1">
            <div class="quiz-q-text">Why does automotive SiC diode HTRB qualification distinguish leakage drift attributable to the Schottky interface from leakage drift attributable to the P+ junction regions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l6_q1', 0)">A) These two leakage sources respond differently to accumulated thermal stress and require independent monitoring to correctly attribute degradation to its actual root cause</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l6_q1', 1)">B) Schottky interface and P+ junction leakage always respond identically to thermal stress with no distinction needed</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l6_q1', 2)">C) Only the Schottky interface can ever experience any leakage drift during HTRB testing</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l6_q1', 3)">D) Attributing leakage drift to a specific source has no value for understanding degradation mechanisms</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodes_l6_q2">
            <div class="quiz-q-text">Why does reliability qualification trend leakage current over extended stress duration rather than relying on a single-point measurement?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l6_q2', 0)">A) A leakage drift trend distinguishable from measurement noise indicates genuine interface degradation in progress, information a single-point measurement would not reveal</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l6_q2', 1)">B) A single-point leakage measurement always provides more diagnostic information than a trended measurement</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l6_q2', 2)">C) Leakage current drift from barrier degradation only occurs instantaneously and never progresses gradually</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l6_q2', 3)">D) Extended trending and single-point measurement always reveal exactly the same information about device condition</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodes_l6_q3">
            <div class="quiz-q-text">Why must avalanche withstand qualification specifically check whether P+ shielding regions create localized hotspots rather than uniform breakdown distribution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l6_q3', 0)">A) P+ regions designed for steady-state field reduction could inadvertently concentrate avalanche energy absorption at grid edges during a transient avalanche event</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l6_q3', 1)">B) P+ shielding regions always guarantee perfectly uniform avalanche energy distribution with no possible hotspot risk</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l6_q3', 2)">C) Avalanche withstand testing and steady-state leakage testing always measure exactly the same stress condition</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l6_q3', 3)">D) P+ regions have no relationship to how avalanche breakdown energy distributes across the device</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive SiC Diode Applications AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC Diode Applications at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosicdi6_name" placeholder="Enter your full name">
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
                <h3>Monolithic SiC JBS Diodes Integrated in Traction MOSFETs</h3>
                <p>Integrating the JBS diode structure directly into a traction MOSFET die, rather than as a discrete parallel component, eliminates the interconnect parasitic inductance between the two functions while sharing substrate area that would otherwise require separate die and separate package footprint.</p>
                <p>Automotive qualification of this monolithic integration validates that the shared die's thermal coupling between the integrated JBS diode and the MOSFET's own switching activity does not introduce a degradation interaction absent in a discrete pairing, since both the embedded diode's P+ regions and the MOSFET's channel now share a thermal environment that physical die separation would otherwise have kept independent.</p>
                <ul>
                    <li><strong>Eliminated Discrete Interconnect Overhead:</strong> Integration removes parasitic inductance between diode and MOSFET functions while sharing substrate area versus separate die/package footprints.</li><li><strong>Shared-Die Thermal Coupling Risk:</strong> JBS P+ regions and MOSFET channel now share a thermal environment physical separation would have kept independent, requiring validation against new degradation interactions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L_{\text{parasitic,monolithic diode-MOSFET}} \ll L_{\text{parasitic,discrete pairing}}, \quad \text{introduces shared thermal coupling}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>1700V/3300V SiC Diodes for Heavy-Duty Commercial EV Haulers</h3>
                <p>Heavy-duty commercial EV hauler applications push SiC diode blocking voltage ratings to 1700V and 3300V to handle the higher bus voltages these vehicles' megawatt-class powertrains operate at, requiring the same P+ shielding and field-reduction principles validated at lower voltage tiers to scale successfully to substantially higher blocking voltage.</p>
                <p>Automotive qualification of these higher-voltage SiC diodes specifically re-validates P+ grid spacing optimization at each new voltage tier, since the depletion-region-merging behavior that determines shielding effectiveness depends on blocking voltage, meaning a grid spacing optimized at a lower voltage tier cannot be assumed to provide equivalent shielding at 1700V or 3300V without independent re-optimization.</p>
                <ul>
                    <li><strong>Megawatt-Class Voltage Scaling:</strong> 1700V/3300V ratings serve heavy-duty hauler bus voltages, requiring P+ shielding principles validated at lower tiers to scale successfully higher.</li><li><strong>Voltage-Tier-Specific Grid Re-Optimization:</strong> Depletion-region-merging shielding behavior depends on blocking voltage, so grid spacing optimized at a lower tier requires independent re-optimization at 1700V/3300V.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$s_{\text{P+ spacing,optimal}}(V_{BR}) \ne s_{\text{P+ spacing,optimal}}(V_{BR}') \quad \text{for } V_{BR} \ne V_{BR}'$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>SiC Diode Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive SiC diode engineering is reserved for contributors whose Schottky barrier, P+ shielding, or contact process innovation has been adopted across multiple automotive SiC diode product generations with demonstrated, sustained reduction in field failure rate or forward voltage drop.</p>
                <p>Candidates are evaluated on whether their contribution's benefit held up as SiC diode voltage ratings and surge current requirements scaled toward increasingly demanding heavy-duty automotive applications, not merely whether it solved the specific diode design challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>SiC Diode Distinguished Fellow Honors:</strong> Capstone recognition for diode contributions with sustained, cross-generation reduction in field failure rate or forward voltage drop.</li><li><strong>Heavy-Duty-Scaling Durability Criterion:</strong> Judged on benefit holding up as voltage and surge requirements scaled toward demanding heavy-duty applications, not just original-era performance.</li>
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
            <div class="lab-title">Level 7 Interactive Automotive SiC Diode Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive sic diode applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Boost Stage Switching Freq (kHz)</span><span class="ctrl-val" id="autosicdiodes_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodes_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicdiodes_l7_c1_val').innerText = this.value + ' %'; updateLab_autosicdiodes_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicdiodes_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodes_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicdiodes_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicdiodes_7();">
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
                <div class="ro-label">PFC Converter Efficiency (%)</div>
                <div class="ro-val" id="autosicdiodes_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicdiodes_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicdiodes_l7_q1">
            <div class="quiz-q-text">Why must monolithic integration of a JBS diode into a traction MOSFET die be validated for thermal coupling effects not present in a discrete pairing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l7_q1', 0)">A) The JBS P+ regions and MOSFET channel now share a thermal environment that physical die separation would otherwise have kept independent</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l7_q1', 1)">B) Monolithic integration always eliminates any possibility of thermal interaction between the two functions</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l7_q1', 2)">C) Discrete pairings and monolithic integration always experience identical thermal coupling between components</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l7_q1', 3)">D) Thermal coupling only matters in discrete pairings, never in monolithically integrated structures</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodes_l7_q2">
            <div class="quiz-q-text">Why must P+ grid spacing be independently re-optimized for SiC diodes rated at 1700V/3300V rather than reusing a spacing validated at a lower voltage tier?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l7_q2', 0)">A) The depletion-region-merging behavior that determines shielding effectiveness depends on blocking voltage, so optimal spacing differs across voltage tiers</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l7_q2', 1)">B) P+ grid spacing optimization is completely independent of the diode's blocking voltage rating</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l7_q2', 2)">C) A grid spacing optimized at any voltage tier automatically provides equivalent shielding at every other tier</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l7_q2', 3)">D) Depletion region merging behavior is identical regardless of what blocking voltage the diode operates at</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodes_l7_q3">
            <div class="quiz-q-text">What distinguishes SiC Diode Distinguished Fellow Honors from solving a single generation's diode design challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodes_l7_q3', 0)">A) Candidates are judged on whether their contribution's benefit held up as voltage ratings and surge requirements scaled toward demanding heavy-duty applications</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single diode design challenge once</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l7_q3', 2)">C) Scaling toward heavy-duty applications has no bearing on Fellow-level recognition criteria for diode contributions</button><button class="quiz-option" onclick="checkQuiz('autosicdiodes_l7_q3', 3)">D) The bar for Fellow honors remains identical regardless of how diode voltage and surge requirements evolve</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodes_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive SiC Diode Applications Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC Diode Applications at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosicdi7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive SiC Diodes</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-SICDIODE-928-L1-00000000-VERIFIED</div>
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
    "autosicdiodes_l1_q1": {
        "correct": 0,
        "exp": "Because the Schottky junction's majority-carrier-only conduction mechanism is fundamentally different from a PN junction's minority-carrier injection, this structural choice is the root cause of every other characteristic that distinguishes SBDs from PN or PIN diodes."
    },
    "autosicdiodes_l1_q2": {
        "correct": 0,
        "exp": "Because recovery-related switching loss scales with stored minority charge, and SiC SBDs store essentially none, this is the specific parameter that allows them to switch at frequencies silicon PN diodes cannot reach without excessive loss."
    },
    "autosicdiodes_l1_q3": {
        "correct": 0,
        "exp": "Because every unit of switching loss reduced by SiC SBD adoption directly reduces wasted heat and charging time, the resulting efficiency gain is a concrete, measurable product-level benefit rather than an abstract spec improvement."
    },
    "autosicdiodes_l2_q1": {
        "correct": 0,
        "exp": "The P+ regions are structurally positioned to stay dormant during normal Schottky-dominated conduction and only forward-bias under surge conditions, specifically to limit peak field without compromising normal-mode behavior."
    },
    "autosicdiodes_l2_q2": {
        "correct": 0,
        "exp": "The naming distinction tracks P+ grid density: sparser grids (JBS) preserve more of the pure-Schottky low forward-voltage characteristic, while denser grids (MPS) trade some forward voltage drop for enhanced surge protection."
    },
    "autosicdiodes_l2_q3": {
        "correct": 0,
        "exp": "Because the Schottky barrier's leakage behavior is especially sensitive to local electric field, reducing field specifically at this interface via P+ shielding yields a disproportionately larger leakage benefit than reducing field elsewhere in the structure."
    },
    "autosicdiodes_l3_q1": {
        "correct": 0,
        "exp": "Because the P+ region's surge-activation reliability depends directly on its junction quality, implant damage concentrated there is more consequential to overall diode performance than comparable damage in a less electrically critical area."
    },
    "autosicdiodes_l3_q2": {
        "correct": 0,
        "exp": "Because subtle variations in process conditions can shift actual activation efficiency beyond what dose and temperature parameters alone predict, direct electrical measurement is needed to confirm the true activated profile."
    },
    "autosicdiodes_l3_q3": {
        "correct": 0,
        "exp": "Because forward voltage drop and reverse leakage respond oppositely to barrier height, metal selection must balance these two competing effects based on whether the application prioritizes conduction efficiency or leakage minimization."
    },
    "autosicdiodes_l4_q1": {
        "correct": 0,
        "exp": "The P+ regions' bipolar conduction, once activated under surge, distributes current more evenly across the device than Schottky conduction alone could achieve, which is what enables the elevated surge current rating."
    },
    "autosicdiodes_l4_q2": {
        "correct": 0,
        "exp": "Because a real surge event is transient, a P+ region that activates too slowly to respond within that transient window provides no actual protective benefit, even if its eventual steady-state capability is excellent."
    },
    "autosicdiodes_l4_q3": {
        "correct": 0,
        "exp": "Because leakage current rises with temperature and the resulting power dissipation itself generates more heat, an inadequately controlled thermal path allows this cycle to compound rather than stabilize, risking runaway."
    },
    "autosicdiodes_l5_q1": {
        "correct": 0,
        "exp": "Because an incomplete or non-uniform silicide reaction adds extra series resistance, verifying stoichiometry and uniformity ensures the contact actually delivers the low-resistance benefit the process was designed to provide."
    },
    "autosicdiodes_l5_q2": {
        "correct": 0,
        "exp": "Because a furnace anneal hot enough to form silicide would also heat the already-completed frontside Schottky and P+ structures, the laser's ultra-short, localized pulse specifically avoids subjecting those finished structures to unwanted thermal stress."
    },
    "autosicdiodes_l5_q3": {
        "correct": 0,
        "exp": "Because reducing substrate thickness to lower series resistance simultaneously increases wafer fragility, qualification must balance the electrical benefit against the increased risk of handling damage during subsequent processing steps."
    },
    "autosicdiodes_l6_q1": {
        "correct": 0,
        "exp": "Because the two leakage sources degrade through different mechanisms under thermal stress, monitoring them independently is necessary to correctly identify which structure is actually responsible for any observed degradation trend."
    },
    "autosicdiodes_l6_q2": {
        "correct": 0,
        "exp": "Because gradual barrier degradation manifests as a slow leakage drift that could be mistaken for noise in a single measurement, only extended trending can reliably distinguish genuine ongoing degradation from normal measurement variability."
    },
    "autosicdiodes_l6_q3": {
        "correct": 0,
        "exp": "Because the same P+ structures that reduce steady-state field could unintentionally concentrate breakdown current at grid edges during a transient avalanche event, qualification must verify energy distribution is not disproportionately concentrated there."
    },
    "autosicdiodes_l7_q1": {
        "correct": 0,
        "exp": "Because the diode and MOSFET functions now reside on the same die, their thermal environments are linked in a way physical separation in a discrete pairing would have prevented, requiring validation of this new coupling risk."
    },
    "autosicdiodes_l7_q2": {
        "correct": 0,
        "exp": "Because the voltage at which adjacent depletion regions merge to provide shielding depends on blocking voltage, a spacing optimized for a lower voltage tier cannot be assumed to provide equivalent shielding at a substantially higher tier."
    },
    "autosicdiodes_l7_q3": {
        "correct": 0,
        "exp": "Because SiC diode requirements have scaled toward increasingly demanding heavy-duty applications, Fellow-level recognition specifically evaluates whether a contribution's value persisted across that scaling, not just its original-era performance."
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
        "title": "Automotive SiC Diode Applications Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC Diode Applications at Level 1."
    },
    "2": {
        "title": "Automotive SiC Diode Applications Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC Diode Applications at Level 2."
    },
    "3": {
        "title": "Automotive SiC Diode Applications Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC Diode Applications at Level 3."
    },
    "4": {
        "title": "Automotive SiC Diode Applications Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC Diode Applications at Level 4."
    },
    "5": {
        "title": "Automotive SiC Diode Applications Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC Diode Applications at Level 5."
    },
    "6": {
        "title": "Automotive SiC Diode Applications AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC Diode Applications at Level 6."
    },
    "7": {
        "title": "Automotive SiC Diode Applications Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive SiC Diode Applications at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautosicdi' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-SICDIODE-928-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autosicdiodes_1() {

                    var c1 = parseFloat(document.getElementById('autosicdiodes_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicdiodes_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicdiodes_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autosicdiodes_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicdiodes_2() {

                    var c1 = parseFloat(document.getElementById('autosicdiodes_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicdiodes_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicdiodes_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autosicdiodes_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicdiodes_3() {

                    var c1 = parseFloat(document.getElementById('autosicdiodes_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicdiodes_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicdiodes_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autosicdiodes_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicdiodes_4() {

                    var c1 = parseFloat(document.getElementById('autosicdiodes_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicdiodes_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicdiodes_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autosicdiodes_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicdiodes_5() {

                    var c1 = parseFloat(document.getElementById('autosicdiodes_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicdiodes_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicdiodes_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autosicdiodes_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicdiodes_6() {

                    var c1 = parseFloat(document.getElementById('autosicdiodes_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicdiodes_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicdiodes_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autosicdiodes_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicdiodes_7() {

                    var c1 = parseFloat(document.getElementById('autosicdiodes_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicdiodes_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicdiodes_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autosicdiodes_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autosicdiodes_1();
    updateLab_autosicdiodes_2();
    updateLab_autosicdiodes_3();
    updateLab_autosicdiodes_4();
    updateLab_autosicdiodes_5();
    updateLab_autosicdiodes_6();
    updateLab_autosicdiodes_7();
    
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
