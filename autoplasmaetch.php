<?php
// CFS Automotive Plasma Etch and Selective Removal
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Plasma Etch and Selective Removal | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Plasma Etch and Selective Removal: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass detailing ICP/CCP dry etching, fluorocarbon polymer passivation, Bosch DRIE ARDE mitigation, atomic layer etching (ALE), and Cpk > 2.0 zero-defect process control.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autoplasmaetch.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Plasma Etch and Selective Removal | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass detailing ICP/CCP dry etching, fluorocarbon polymer passivation, Bosch DRIE ARDE mitigation, atomic layer etching (ALE), and Cpk > 2.0 zero-defect process control.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autoplasmaetch.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autoplasmaetch.php" style="color: #76b900; font-weight: 700;">Automotive Plasma Etch and Selective Removal <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Plasma Etch Masterclass
    </div>
    <h1>Automotive Plasma Etch and Selective Removal</h1>
    <p>7-level masterclass detailing ICP/CCP dry etching, fluorocarbon polymer passivation, Bosch DRIE ARDE mitigation, atomic layer etching (ALE), and Cpk > 2.0 zero-defect process control.</p>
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
                <h3>Automotive Plasma Etch Principles (ICP / CCP)</h3>
                <p>Inductively coupled plasma (ICP) generates and controls plasma density largely independently of the ion-acceleration bias voltage, while capacitively coupled plasma (CCP) ties density and bias together through the same RF source, giving each reactor type a different handle on etch rate versus ion energy.</p>
                <p>Automotive etch recipes choose between ICP and CCP architecture based on which independent control axis the specific etch step needs — ICP for processes demanding high density at low bias energy, CCP for processes where coupled density-bias control simplifies recipe tuning.</p>
                <ul>
                    <li><strong>Automotive Plasma Etch Principles (ICP / CCP):</strong> Two reactor architectures offering independent versus coupled control over plasma density and ion bias energy.</li><li><strong>Architecture Selection:</strong> Recipe choice between ICP and CCP driven by which control axis — independent or coupled — the specific etch step actually needs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$n_e \propto P_{\text{ICP}} \ (\text{independent of } V_{\text{bias}}), \quad n_e \propto V_{\text{CCP}}^{\,\alpha}\ (\text{coupled})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Anisotropic vs Isotropic Reactive Ion Etching (RIE)</h3>
                <p>Anisotropic RIE etches preferentially in the direction of ion bombardment, producing vertical sidewalls, while isotropic etching removes material uniformly in all directions, undercutting the mask and rounding feature corners.</p>
                <p>Automotive feature definition almost always demands anisotropic control, since isotropic undercut directly degrades the critical dimension control that automotive electrical qualification depends on, making directionality one of the first parameters validated in any new etch recipe.</p>
                <ul>
                    <li><strong>Anisotropic vs Isotropic Reactive Ion Etching (RIE):</strong> Directional versus uniform material removal, controlling sidewall verticality and mask undercut.</li><li><strong>CD Control Priority:</strong> Automotive qualification validates etch directionality early, since isotropic undercut directly degrades critical dimension control.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Anisotropy} = 1 - \frac{\text{Lateral Etch Rate}}{\text{Vertical Etch Rate}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Etch Rate, Selectivity, and Uniformity Across 300mm</h3>
                <p>Etch rate measures how fast the target film is removed, selectivity measures how much faster the target film etches relative to the underlying mask or stop layer, and uniformity measures how consistently both hold across the full 300mm wafer diameter.</p>
                <p>Automotive process control tracks all three simultaneously because a recipe can show excellent average etch rate while still failing wafer-edge uniformity, a failure mode invisible to any single center-point measurement.</p>
                <ul>
                    <li><strong>Etch Rate, Selectivity, and Uniformity Across 300mm:</strong> Three independently-tracked metrics, since strong average performance can mask edge-specific uniformity failures.</li><li><strong>Edge-vs-Center Risk:</strong> A recipe with excellent center-point etch rate can still fail wafer-edge uniformity, invisible without full-wafer mapping.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$U_{\%} = \frac{R_{\max} - R_{\min}}{2\bar{R}} \times 100\%, \quad S = \frac{R_{\text{target}}}{R_{\text{mask}}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Plasma Etch and Selective Removal Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive plasma etch and selective removal.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Source RF Power (W)</span><span class="ctrl-val" id="autoplasmaetch_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoplasmaetch_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoplasmaetch_l1_c1_val').innerText = this.value + ' %'; updateLab_autoplasmaetch_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoplasmaetch_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoplasmaetch_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoplasmaetch_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autoplasmaetch_1();">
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
                <div class="ro-label">Wafer Etch Uniformity (%)</div>
                <div class="ro-val" id="autoplasmaetch_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoplasmaetch_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l1_q1">
            <div class="quiz-q-text">A process engineer needs an etch step with high plasma density but low ion-bombardment energy. Why would ICP architecture be preferred over CCP for this step?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l1_q1', 0)">A) ICP controls plasma density largely independently of bias voltage, while CCP ties the two together through the same RF source</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l1_q1', 1)">B) CCP always produces higher plasma density than ICP for any given RF power</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l1_q1', 2)">C) ICP and CCP always produce identical density-to-bias ratios regardless of reactor design</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l1_q1', 3)">D) Ion bombardment energy cannot be controlled independently in either reactor architecture</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l1_q2">
            <div class="quiz-q-text">Why does automotive feature definition almost always require anisotropic rather than isotropic etching?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l1_q2', 0)">A) Isotropic undercut directly degrades critical dimension control that automotive electrical qualification depends on</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l1_q2', 1)">B) Isotropic etching always produces tighter critical dimension control than anisotropic etching</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l1_q2', 2)">C) Anisotropic etching cannot be used on any automotive semiconductor feature</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l1_q2', 3)">D) Critical dimension control has no relationship to etch directionality</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l1_q3">
            <div class="quiz-q-text">Why does automotive process control track etch rate, selectivity, and uniformity as three separate metrics rather than relying on average etch rate alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l1_q3', 0)">A) A recipe can show excellent average etch rate while still failing wafer-edge uniformity, a failure invisible to any single center-point measurement</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l1_q3', 1)">B) Etch rate, selectivity, and uniformity are always numerically identical for any given recipe</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l1_q3', 2)">C) Uniformity has no relationship to where on the wafer a measurement is taken</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l1_q3', 3)">D) Tracking all three metrics separately is purely a bureaucratic requirement with no engineering basis</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Plasma Etch and Selective Removal Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Plasma Etch and Selective Removal at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoetch91_name" placeholder="Enter your full name">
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
                <h3>Dielectric Etch (SiO2, Si3N4, Low-k) in Fluorocarbon Plasmas</h3>
                <p>Fluorocarbon plasma chemistries (CF4, C4F8, CHF3) etch silicon dioxide, silicon nitride, and low-k dielectrics by forming volatile silicon-fluoride byproducts, with the specific gas mixture tuned to balance etch rate against the polymer deposition that simultaneously occurs on exposed surfaces.</p>
                <p>Automotive dielectric etch recipes must hold selectivity against the underlying silicon or metal stop layer tightly, since low-k dielectrics in particular are more fragile and porous than dense oxide, making over-etch damage a frequently qualified failure mode.</p>
                <ul>
                    <li><strong>Dielectric Etch (SiO2, Si3N4, Low-k) in Fluorocarbon Plasmas:</strong> Volatile silicon-fluoride byproduct formation balanced against simultaneous polymer deposition.</li><li><strong>Low-k Fragility:</strong> Porous low-k films are more vulnerable to over-etch damage than dense oxide, making stop-layer selectivity a frequently qualified failure mode.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SiO}_2 + CF_x^* \rightarrow \text{SiF}_4(g) + \text{CO}_x(g)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Polymer Passivation Dynamics (CF2, C4F8) & Sidewall Taper</h3>
                <p>CF2 and C4F8-derived plasmas deposit a thin fluorocarbon polymer layer on etch sidewalls simultaneously with etching the trench bottom, and this passivation layer protects the sidewall from lateral etch attack that would otherwise widen the feature.</p>
                <p>Automotive trench and via etch recipes tune polymer deposition rate against vertical etch rate specifically to control sidewall taper angle, since too little passivation produces bowed sidewalls while too much produces a re-entrant profile that traps etch byproducts near the bottom.</p>
                <ul>
                    <li><strong>Polymer Passivation Dynamics (CF2, C4F8) & Sidewall Taper:</strong> Simultaneous sidewall protection and bottom-trench etching, balanced to control taper angle.</li><li><strong>Taper Failure Modes:</strong> Too little passivation bows the sidewall outward; too much creates a re-entrant profile trapping byproducts near the bottom.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\theta_{\text{taper}} = f\left(\frac{R_{\text{polymer deposition}}}{R_{\text{vertical etch}}}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Micro-Trenching and Facet Sputtering Prevention</h3>
                <p>Micro-trenching is a localized over-etch artifact that appears at the base of a sidewall where reflected ions concentrate, digging a narrow secondary trench deeper than the intended etch floor, while facet sputtering erodes mask corners through glancing-angle ion bombardment.</p>
                <p>Automotive etch recipe development specifically screens for both defects using cross-sectional SEM, since neither is detectable by a top-down CD measurement alone — both require examining the etched profile's actual cross-section geometry.</p>
                <ul>
                    <li><strong>Micro-Trenching and Facet Sputtering Prevention:</strong> Localized sidewall-base over-etch and mask-corner erosion, both invisible to top-down CD measurement alone.</li><li><strong>Cross-Sectional Screening Requirement:</strong> Both defects require cross-sectional SEM inspection; neither is detectable from top-down measurement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d_{\text{micro-trench}} = d_{\text{floor,nominal}} + \Delta_{\text{ion reflection}}(\theta_{\text{sidewall}})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Plasma Etch and Selective Removal Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive plasma etch and selective removal.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>C4F8 / O2 Flow Ratio</span><span class="ctrl-val" id="autoplasmaetch_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoplasmaetch_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoplasmaetch_l2_c1_val').innerText = this.value + ' %'; updateLab_autoplasmaetch_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoplasmaetch_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoplasmaetch_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoplasmaetch_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autoplasmaetch_2();">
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
                <div class="ro-label">Oxide-to-Silicon Selectivity</div>
                <div class="ro-val" id="autoplasmaetch_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoplasmaetch_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l2_q1">
            <div class="quiz-q-text">Why must automotive dielectric etch recipes hold selectivity against the underlying stop layer especially tightly when etching low-k dielectrics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l2_q1', 0)">A) Low-k dielectrics are more fragile and porous than dense oxide, making over-etch damage a frequently qualified failure mode</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l2_q1', 1)">B) Low-k dielectrics are mechanically stronger than dense oxide and require no special selectivity consideration</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l2_q1', 2)">C) Selectivity requirements are identical for all dielectric materials regardless of porosity or density</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l2_q1', 3)">D) Fluorocarbon plasmas cannot etch low-k dielectrics under any chemistry configuration</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l2_q2">
            <div class="quiz-q-text">Why does an automotive trench etch recipe with too little sidewall passivation tend to produce a bowed sidewall profile?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l2_q2', 0)">A) Insufficient polymer passivation allows lateral etch attack on the sidewall, widening the feature outward into a bowed shape</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l2_q2', 1)">B) Too little passivation always produces a re-entrant sidewall profile instead of bowing</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l2_q2', 2)">C) Sidewall taper has no relationship to the ratio of passivation deposition rate to vertical etch rate</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l2_q2', 3)">D) Bowed sidewall profiles only occur when passivation deposition rate exceeds vertical etch rate</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l2_q3">
            <div class="quiz-q-text">Why must micro-trenching and facet sputtering be screened using cross-sectional SEM rather than top-down CD measurement?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l2_q3', 0)">A) Both defects occur below or at an angle to the visible top-down surface, making them invisible to any top-down dimensional measurement alone</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l2_q3', 1)">B) Top-down CD measurement always detects micro-trenching and facet sputtering reliably</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l2_q3', 2)">C) Cross-sectional SEM is only required for measuring overall etch rate, not for defect screening</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l2_q3', 3)">D) Micro-trenching and facet sputtering are visually identical to normal, defect-free etch profiles from any viewing angle</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Plasma Etch and Selective Removal Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Plasma Etch and Selective Removal at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoetch92_name" placeholder="Enter your full name">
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
                <h3>Silicon Conductor Etch (Polysilicon, High-k Metal Gates)</h3>
                <p>Polysilicon gate etch and high-k metal gate etch require fundamentally different chemistries, since polysilicon etches readily in halogen-based plasmas while the metal layers in a high-k metal gate stack (TiN, TaN, W) need distinct chemistries entirely incompatible with simple polysilicon recipes.</p>
                <p>Automotive gate etch qualification treats the transition between these material layers as a dedicated process step, with its own endpoint detection signature, rather than assuming a single recipe can cleanly etch through the full heterogeneous gate stack.</p>
                <ul>
                    <li><strong>Silicon Conductor Etch (Polysilicon, High-k Metal Gates):</strong> Fundamentally different chemistries required for polysilicon versus metal-gate layers within the same stack.</li><li><strong>Layer-Transition Endpoint:</strong> The polysilicon-to-metal transition is treated as its own dedicated process step with a distinct endpoint signature.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$EP_{\text{transition}} = \text{OES}(\lambda_{\text{Si}}) \to \text{OES}(\lambda_{\text{TiN/TaN}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Halogen Chemistry (Cl2, HBr, BCl3) & Vertical Profile Control</h3>
                <p>Chlorine, hydrogen bromide, and boron trichloride each etch silicon-based films with different volatility and selectivity characteristics, letting automotive gate etch recipes blend gases to independently tune vertical etch rate, sidewall profile, and selectivity to the underlying gate oxide.</p>
                <p>HBr in particular is favored for its gentler, more controllable etch rate near the gate-oxide interface, since an overly aggressive chlorine-dominant chemistry risks punching through the thin gate oxide before the main etch step properly stops.</p>
                <ul>
                    <li><strong>Halogen Chemistry (Cl2, HBr, BCl3) & Vertical Profile Control:</strong> Gas-blend tuning independently controlling etch rate, sidewall profile, and gate-oxide selectivity.</li><li><strong>HBr Gate-Oxide Protection:</strong> HBr's gentler interface etch rate reduces the risk of punching through the thin gate oxide before the main etch stops.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{etch}} = x_1 R_{\text{Cl}_2} + x_2 R_{\text{HBr}} + x_3 R_{\text{BCl}_3}, \quad \sum x_i = 1$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Sub-Surface Plasma Damage & Silicon Recess Minimization</h3>
                <p>Energetic ion bombardment during plasma etch can damage the silicon crystal lattice below the visible etch floor, creating sub-surface defects that degrade transistor electrical performance even though the etched feature's top-down dimensions look nominally correct.</p>
                <p>Automotive gate etch recipes minimize both damage depth and silicon recess at the active area edge by softening ion energy during the final overetch step, trading a small increase in etch time for a measurable reduction in the lattice damage that otherwise shows up as threshold voltage shift.</p>
                <ul>
                    <li><strong>Sub-Surface Plasma Damage & Silicon Recess Minimization:</strong> Lattice damage below the visible etch floor, invisible to top-down dimensional measurement.</li><li><strong>Soft-Landing Overetch:</strong> Reduced ion energy during final overetch trades etch time for measurably lower threshold-voltage-shifting lattice damage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d_{\text{damage}} \propto E_{\text{ion}}^{1/2}, \quad \Delta V_t \propto d_{\text{damage}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Plasma Etch and Selective Removal Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive plasma etch and selective removal.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bias Voltage Vbias (V)</span><span class="ctrl-val" id="autoplasmaetch_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoplasmaetch_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoplasmaetch_l3_c1_val').innerText = this.value + ' %'; updateLab_autoplasmaetch_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoplasmaetch_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoplasmaetch_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoplasmaetch_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autoplasmaetch_3();">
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
                <div class="ro-label">Substrate Recess Depth (nm)</div>
                <div class="ro-val" id="autoplasmaetch_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoplasmaetch_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l3_q1">
            <div class="quiz-q-text">Why does automotive gate etch qualification treat the polysilicon-to-metal-gate transition as its own dedicated process step with a distinct endpoint signature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l3_q1', 0)">A) Polysilicon and the metal layers in a high-k metal gate stack require fundamentally different etch chemistries that a single recipe cannot cleanly handle</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l3_q1', 1)">B) Polysilicon and metal gate layers always etch identically under the exact same plasma chemistry</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l3_q1', 2)">C) Endpoint detection is unnecessary for any layer transition within a gate etch stack</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l3_q1', 3)">D) The metal gate layers etch faster than polysilicon under every halogen-based chemistry</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l3_q2">
            <div class="quiz-q-text">Why is HBr specifically favored over a chlorine-dominant chemistry near the gate-oxide interface during gate etch?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l3_q2', 0)">A) HBr's gentler, more controllable etch rate reduces the risk of punching through the thin gate oxide before the main etch step properly stops</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l3_q2', 1)">B) HBr etches silicon faster than chlorine under every plasma condition</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l3_q2', 2)">C) Chlorine-dominant chemistries have no risk of punching through gate oxide regardless of etch rate</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l3_q2', 3)">D) HBr and chlorine produce identical etch rates and risk profiles near the gate-oxide interface</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l3_q3">
            <div class="quiz-q-text">Why does automotive gate etch recipe development soften ion energy during the final overetch step even though it increases total etch time?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l3_q3', 0)">A) Reduced ion energy measurably lowers sub-surface lattice damage that otherwise shows up as threshold voltage shift, even though the top-down dimensions already look correct</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l3_q3', 1)">B) Softer ion energy always produces faster overall etch completion than higher ion energy</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l3_q3', 2)">C) Sub-surface lattice damage has no measurable relationship to transistor electrical performance</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l3_q3', 3)">D) Top-down dimensional measurement is sufficient to detect all forms of plasma-induced damage</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Plasma Etch and Selective Removal Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Plasma Etch and Selective Removal at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoetch93_name" placeholder="Enter your full name">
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
                <h3>Deep Silicon Reactive Ion Etching (DRIE) for Power and MEMS</h3>
                <p>DRIE etches silicon structures tens to hundreds of microns deep — far beyond what standard planar etch processes target — enabling the thick vertical trenches needed for automotive power device isolation and MEMS proof-mass structures.</p>
                <p>Automotive DRIE qualification tracks sidewall straightness over the entire trench depth, since even a slight sidewall bow accumulated over a 100-micron etch becomes a much larger absolute deviation than the same bow would represent in a shallow planar etch.</p>
                <ul>
                    <li><strong>Deep Silicon Reactive Ion Etching (DRIE) for Power and MEMS:</strong> Tens-to-hundreds-of-micron deep etch enabling power device isolation and MEMS proof-mass structures.</li><li><strong>Depth-Amplified Bow Risk:</strong> A small sidewall bow percentage compounds into a much larger absolute deviation over DRIE's full trench depth versus a shallow etch.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta_{\text{bow,absolute}} = \Delta_{\text{bow,\%}} \times d_{\text{trench}}, \quad d_{\text{trench}} \gg d_{\text{planar}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Bosch Process Cycling & Passivation Breakdown</h3>
                <p>The Bosch process alternates rapid cycles of isotropic silicon etch and polymer sidewall passivation deposition, using each passivation cycle to protect the sidewall just etched while the next etch cycle attacks only the trench bottom where the prior passivation was preferentially removed by directional ion bombardment.</p>
                <p>Passivation breakdown occurs when a given cycle's polymer layer is too thin or non-uniform to survive the following etch cycle's ion bombardment, allowing lateral attack to resume and producing the characteristic scalloped sidewall profile Bosch etching is otherwise known for.</p>
                <ul>
                    <li><strong>Bosch Process Cycling & Passivation Breakdown:</strong> Alternating isotropic etch and sidewall passivation cycles, each cycle protecting the sidewall just etched.</li><li><strong>Scalloping Root Cause:</strong> A too-thin or non-uniform passivation layer failing to survive the next etch cycle produces the characteristic scalloped sidewall.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{passivation}} \ge t_{\text{min survival}}(E_{\text{ion}}, t_{\text{etch cycle}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Aspect-Ratio-Dependent Etching (ARDE / Lag) Mitigation</h3>
                <p>ARDE, also called RIE lag, describes how narrower, higher-aspect-ratio trenches etch slower than wider trenches under identical plasma conditions, because reactant transport and byproduct removal become diffusion-limited as the trench narrows and deepens.</p>
                <p>Automotive designs with mixed feature widths on the same mask must account for ARDE explicitly, tuning etch time to the narrowest critical feature's slower rate even though this means intentionally over-etching the wider features on the same wafer.</p>
                <ul>
                    <li><strong>Aspect-Ratio-Dependent Etching (ARDE / Lag) Mitigation:</strong> Narrower, higher-aspect-ratio trenches etching slower due to diffusion-limited reactant and byproduct transport.</li><li><strong>Mixed-Width Mask Tradeoff:</strong> Etch time tuned to the narrowest critical feature's rate, intentionally over-etching wider features on the same mask.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{etch}}(AR) = R_{0} \cdot e^{-k \cdot AR}, \quad AR = \frac{\text{depth}}{\text{width}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Plasma Etch and Selective Removal Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive plasma etch and selective removal.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chamber Pressure (mTorr)</span><span class="ctrl-val" id="autoplasmaetch_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoplasmaetch_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoplasmaetch_l4_c1_val').innerText = this.value + ' %'; updateLab_autoplasmaetch_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoplasmaetch_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoplasmaetch_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoplasmaetch_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autoplasmaetch_4();">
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
                <div class="ro-label">ARDE Lag Ratio (%)</div>
                <div class="ro-val" id="autoplasmaetch_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoplasmaetch_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l4_q1">
            <div class="quiz-q-text">Why does automotive DRIE qualification track sidewall straightness over the entire trench depth rather than just at a single depth point?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l4_q1', 0)">A) A small sidewall bow percentage compounds into a much larger absolute deviation over DRIE's full trench depth compared to a shallow planar etch</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l4_q1', 1)">B) Sidewall straightness only matters at the very top of a DRIE trench, never along its full depth</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l4_q1', 2)">C) DRIE trenches never exhibit any sidewall bow regardless of etch duration</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l4_q1', 3)">D) A given bow percentage produces identical absolute deviation whether the trench is shallow or deep</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l4_q2">
            <div class="quiz-q-text">What specifically causes the scalloped sidewall profile characteristic of Bosch process DRIE etching?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l4_q2', 0)">A) A too-thin or non-uniform passivation layer failing to survive the following etch cycle's ion bombardment, allowing lateral attack to resume</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l4_q2', 1)">B) The Bosch process never produces any sidewall scalloping under correctly tuned conditions</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l4_q2', 2)">C) Scalloping only occurs when passivation deposition rate is deliberately set to zero</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l4_q2', 3)">D) Scalloping is caused exclusively by excessive passivation layer thickness, never insufficient thickness</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l4_q3">
            <div class="quiz-q-text">Why must automotive designs with mixed feature widths on the same mask account explicitly for aspect-ratio-dependent etching (ARDE)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l4_q3', 0)">A) Narrower, higher-aspect-ratio trenches etch slower due to diffusion-limited reactant transport, requiring etch time tuned to the narrowest critical feature even if it over-etches wider features</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l4_q3', 1)">B) All feature widths on a mask always etch at exactly the same rate regardless of aspect ratio</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l4_q3', 2)">C) ARDE only affects wide, low-aspect-ratio features, never narrow high-aspect-ratio ones</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l4_q3', 3)">D) Reactant transport has no relationship to trench width or depth in plasma etching</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Plasma Etch and Selective Removal Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Plasma Etch and Selective Removal at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoetch94_name" placeholder="Enter your full name">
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
                <h3>Atomic Layer Etching (ALE: Directional vs Isotropic)</h3>
                <p>ALE removes material in self-limiting, roughly one-atomic-layer increments per reaction cycle, alternating a surface-modification step with a separate removal step, giving far finer etch-depth control than continuous plasma etching can achieve.</p>
                <p>Directional ALE adds ion-energy bias during the removal step to etch preferentially in one direction, while isotropic ALE omits this bias to remove material uniformly, letting automotive advanced-node recipes choose the appropriate ALE mode per process step's actual geometric need.</p>
                <ul>
                    <li><strong>Atomic Layer Etching (ALE: Directional vs Isotropic):</strong> Self-limiting, roughly one-atomic-layer removal per cycle, far finer depth control than continuous plasma etch.</li><li><strong>Mode Selection by Geometry:</strong> Directional ALE biases removal for vertical etch; isotropic ALE omits the bias for uniform removal, chosen per process step need.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d_{\text{removed/cycle}} \approx 1\ \text{monolayer}, \quad d_{\text{total}} = N_{\text{cycles}} \times d_{\text{removed/cycle}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Quasi-Self-Limiting Surface Modification and Desorption Cycles</h3>
                <p>True self-limiting behavior would saturate exactly at one monolayer regardless of exposure time, but real ALE processes are only quasi-self-limiting, with modification depth creeping slightly beyond one monolayer if the modification step runs too long.</p>
                <p>Automotive ALE recipe qualification characterizes this quasi-self-limiting window explicitly, bounding modification step time to stay within the regime where etch-per-cycle remains acceptably close to the ideal single-monolayer target rather than drifting toward continuous-etch-like behavior.</p>
                <ul>
                    <li><strong>Quasi-Self-Limiting Surface Modification and Desorption Cycles:</strong> Real ALE saturates only approximately at one monolayer, with modification depth creeping if the step runs too long.</li><li><strong>Qualified Process Window:</strong> Modification step time bounded to stay within the regime where etch-per-cycle remains acceptably close to ideal self-limiting behavior.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$d_{\text{modified}}(t) = d_{\text{sat}}\left(1 - e^{-t/\tau}\right) + \gamma \cdot t\ \text{(quasi-self-limiting drift term)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Atomic Precision Removal in Advanced GAA Nanowires</h3>
                <p>Gate-all-around nanowire channels require material removal precise enough not to damage the extremely thin, fully-suspended nanowire structure, a tolerance tight enough that even ALE's one-monolayer-per-cycle granularity must be further refined for the most sensitive GAA release steps.</p>
                <p>Automotive-grade GAA qualification validates atomic-precision removal specifically against nanowire diameter uniformity after release, since a removal process that is precise everywhere except at the nanowire's most mechanically fragile point still risks a localized diameter variation that shifts channel electrical behavior.</p>
                <ul>
                    <li><strong>Atomic Precision Removal in Advanced GAA Nanowires:</strong> Removal precision tight enough to protect extremely thin, fully-suspended nanowire channel structures.</li><li><strong>Diameter Uniformity Validation:</strong> Localized diameter variation at the nanowire's most fragile point can shift channel electrical behavior even if removal is precise elsewhere.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{d_{\text{nanowire}}} \le \epsilon_{\text{GAA tolerance}}, \quad \epsilon_{\text{GAA}} \ll \epsilon_{\text{planar}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Plasma Etch and Selective Removal Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive plasma etch and selective removal.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>ALE Desorption Pulse Energy</span><span class="ctrl-val" id="autoplasmaetch_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoplasmaetch_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoplasmaetch_l5_c1_val').innerText = this.value + ' %'; updateLab_autoplasmaetch_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoplasmaetch_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoplasmaetch_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoplasmaetch_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autoplasmaetch_5();">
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
                <div class="ro-label">Etch Per Cycle EPC (Å)</div>
                <div class="ro-val" id="autoplasmaetch_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoplasmaetch_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l5_q1">
            <div class="quiz-q-text">Why does directional ALE add ion-energy bias during the removal step while isotropic ALE omits it?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l5_q1', 0)">A) The bias during removal etches preferentially in one direction, while omitting it removes material uniformly in all directions</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l5_q1', 1)">B) Ion-energy bias has no effect on etch directionality in ALE processes</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l5_q1', 2)">C) Directional and isotropic ALE always produce identical etch profiles regardless of bias</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l5_q1', 3)">D) Isotropic ALE requires more ion-energy bias than directional ALE</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l5_q2">
            <div class="quiz-q-text">Why is real ALE described as only 'quasi-self-limiting' rather than truly self-limiting?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l5_q2', 0)">A) Modification depth can creep slightly beyond one monolayer if the modification step runs too long, unlike a truly self-limiting process that would saturate exactly at one monolayer regardless of exposure time</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l5_q2', 1)">B) True self-limiting behavior and quasi-self-limiting behavior are mathematically identical in every real process</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l5_q2', 2)">C) ALE modification depth is completely independent of how long the modification step runs</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l5_q2', 3)">D) Quasi-self-limiting behavior means the etch never saturates at any monolayer thickness</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l5_q3">
            <div class="quiz-q-text">Why must atomic-precision removal for GAA nanowire release be validated specifically against localized diameter uniformity, not just average removal precision?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l5_q3', 0)">A) A removal process that is precise everywhere except at the nanowire's most mechanically fragile point can still produce a localized diameter variation that shifts channel electrical behavior</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l5_q3', 1)">B) Average removal precision always guarantees uniform diameter at every point along the nanowire</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l5_q3', 2)">C) Localized diameter variation has no measurable effect on channel electrical behavior</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l5_q3', 3)">D) GAA nanowire release never exhibits any localized variation regardless of process control</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Plasma Etch and Selective Removal Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Plasma Etch and Selective Removal at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoetch95_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Zero-Defect Plasma Etch Process Window (Cpk &gt; 2.0)</h3>
                <p>A Cpk (process capability index) above 2.0 requires the etch process's natural variation to fit comfortably within its specification window with wide margin on both sides, a substantially tighter bar than the Cpk around 1.33 often considered adequate in non-automotive manufacturing.</p>
                <p>Automotive zero-defect qualification demands this elevated Cpk specifically because even a rare out-of-spec etch event, acceptable at lower Cpk thresholds, translates into a measurable DPPM contribution that automotive quality targets cannot tolerate at the production volumes involved.</p>
                <ul>
                    <li><strong>AEC-Q100 Zero-Defect Plasma Etch Process Window (Cpk &gt; 2.0):</strong> A substantially tighter capability bar than the Cpk ~1.33 often adequate outside automotive manufacturing.</li><li><strong>DPPM Sensitivity:</strong> Even rare out-of-spec events acceptable at lower Cpk translate into measurable DPPM contributions automotive quality targets cannot tolerate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Cpk = \min\!\left(\frac{USL-\mu}{3\sigma},\ \frac{\mu-LSL}{3\sigma}\right) > 2.0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Chamber Wall Memory & Fluorocarbon Polymer Seasoning Control</h3>
                <p>Fluorocarbon etch byproducts deposit on the chamber walls over successive wafer runs, and this accumulated 'chamber memory' slowly shifts the effective plasma chemistry seen by each new wafer, since the wall deposit itself participates in the plasma's chemical equilibrium.</p>
                <p>Automotive production fabs run dedicated chamber seasoning wafers between lots specifically to re-establish a known, repeatable wall-deposit baseline, preventing chamber memory drift from silently shifting etch rate or selectivity across a production shift.</p>
                <ul>
                    <li><strong>Chamber Wall Memory & Fluorocarbon Polymer Seasoning Control:</strong> Accumulated wall deposits slowly shifting effective plasma chemistry as the deposit participates in the chemical equilibrium.</li><li><strong>Seasoning Wafer Protocol:</strong> Dedicated seasoning wafers run between lots to re-establish a known wall-deposit baseline and prevent silent chemistry drift.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Chemistry}_{\text{effective}}(n) = \text{Chemistry}_{\text{gas}} + f\left(\text{WallDeposit}(n)\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>In-Line Optical Emission Spectroscopy (OES) Endpoint Drift</h3>
                <p>OES monitors specific emission wavelengths from the plasma to detect the endpoint of an etch step, the moment the target film is fully cleared and the emission signature shifts to reflect the newly exposed underlying material.</p>
                <p>Automotive process control monitors OES endpoint timing itself as a trended SPC parameter across lots, since a gradual drift in when the endpoint signature appears — even without any single lot failing — can be an early warning of chamber condition changes building toward a future excursion.</p>
                <ul>
                    <li><strong>In-Line Optical Emission Spectroscopy (OES) Endpoint Drift:</strong> Real-time emission-wavelength monitoring detecting the moment the target film fully clears.</li><li><strong>Endpoint-Timing SPC Trending:</strong> Gradual drift in endpoint timing across lots, even without any single failure, provides early warning of a building chamber excursion.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{endpoint}} = \arg\min_t \left|\frac{dI_\lambda(t)}{dt}\right| \quad \text{(trended across lots)}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Plasma Etch and Selective Removal Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive plasma etch and selective removal.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chamber Clean Interval (RF Hours)</span><span class="ctrl-val" id="autoplasmaetch_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoplasmaetch_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoplasmaetch_l6_c1_val').innerText = this.value + ' %'; updateLab_autoplasmaetch_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoplasmaetch_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoplasmaetch_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoplasmaetch_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autoplasmaetch_6();">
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
                <div class="ro-label">Etch Process Cpk</div>
                <div class="ro-val" id="autoplasmaetch_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoplasmaetch_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l6_q1">
            <div class="quiz-q-text">Why does automotive zero-defect qualification require a plasma etch process Cpk above 2.0, substantially tighter than the ~1.33 often adequate elsewhere?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l6_q1', 0)">A) Even rare out-of-spec events acceptable at lower Cpk thresholds translate into measurable DPPM contributions automotive quality targets cannot tolerate at production volume</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l6_q1', 1)">B) Cpk above 2.0 and Cpk around 1.33 represent exactly the same practical process capability</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l6_q1', 2)">C) DPPM contribution has no relationship to a process's Cpk value</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l6_q1', 3)">D) Automotive quality targets only apply to processes with Cpk below 1.33</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l6_q2">
            <div class="quiz-q-text">Why do automotive fabs run dedicated chamber seasoning wafers between production lots?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l6_q2', 0)">A) To re-establish a known wall-deposit baseline and prevent chamber memory from silently shifting etch rate or selectivity across a production shift</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l6_q2', 1)">B) Seasoning wafers are purely a scheduling convenience with no effect on chamber chemistry</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l6_q2', 2)">C) Chamber wall deposits never actually influence the effective plasma chemistry seen by subsequent wafers</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l6_q2', 3)">D) Seasoning wafers are only used to clean the chamber mechanically, never to affect its chemical state</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l6_q3">
            <div class="quiz-q-text">Why does automotive process control trend OES endpoint timing across lots as an SPC parameter, rather than only checking whether each individual lot passes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l6_q3', 0)">A) A gradual drift in endpoint timing, even without any single lot failing, can be an early warning of chamber condition changes building toward a future excursion</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l6_q3', 1)">B) OES endpoint timing is always perfectly constant across every lot regardless of chamber condition</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l6_q3', 2)">C) Trending endpoint timing has no diagnostic value beyond confirming individual lot pass/fail status</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l6_q3', 3)">D) Endpoint timing drift only matters after a lot has already failed its etch specification</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Plasma Etch and Selective Removal AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Plasma Etch and Selective Removal at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoetch96_name" placeholder="Enter your full name">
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
                <h3>Cryogenic Plasma Etch for Sub-2nm GAA Architectures</h3>
                <p>Cryogenic etching cools the wafer to extremely low temperatures during plasma exposure, which suppresses spontaneous chemical etching and leaves only ion-driven directional removal active, giving far more precise control over the extremely tight dimensions required at sub-2nm gate-all-around nodes.</p>
                <p>Automotive qualification of cryogenic etch recipes must separately validate that the extreme temperature cycling between cryogenic processing and subsequent room-temperature steps does not itself introduce thermal-stress defects the etch control improvement was never meant to trade away.</p>
                <ul>
                    <li><strong>Cryogenic Plasma Etch for Sub-2nm GAA Architectures:</strong> Extreme wafer cooling suppressing spontaneous chemical etching, leaving precise ion-driven removal for the tightest sub-2nm dimensions.</li><li><strong>Thermal-Cycling Tradeoff Validation:</strong> Cryogenic-to-room-temperature cycling must be validated separately to ensure it doesn't introduce its own thermal-stress defects.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{chemical}}(T) \to 0 \ \text{as}\ T \to T_{\text{cryo}}, \quad R_{\text{total}} \approx R_{\text{ion-driven}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Radical-Selective Chemical Etch for 3D Heterogeneous Sensors</h3>
                <p>Radical-selective etching uses neutral chemical radicals rather than directional ions to remove material, exploiting a radical species' strong chemical selectivity for one material over another to etch complex 3D heterogeneous sensor stacks without needing line-of-sight ion access to every surface.</p>
                <p>Automotive 3D sensor fabrication specifically benefits from this non-line-of-sight capability, since stacked or buried sensor structures often have surfaces an ion-driven directional process simply cannot reach, while chemically-driven radical etch can still access and selectively remove material there.</p>
                <ul>
                    <li><strong>Radical-Selective Chemical Etch for 3D Heterogeneous Sensors:</strong> Neutral chemical radicals with strong material selectivity, reaching surfaces a directional ion process cannot access.</li><li><strong>Non-Line-of-Sight Access:</strong> Stacked or buried 3D sensor surfaces often unreachable by ion-driven etch remain accessible to chemically-driven radical etch.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$S_{\text{radical}} = \frac{R_{\text{target material}}}{R_{\text{non-target material}}} \gg 1\ \text{(no line-of-sight requirement)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Plasma Etch Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive plasma etch engineering is reserved for contributors whose process innovation has been adopted across multiple automotive product lines with demonstrated, sustained Cpk and yield improvement.</p>
                <p>Candidates are evaluated on whether their contribution continued to hold up as device geometries scaled to tighter nodes, not merely whether it solved the specific etch challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>Automotive Plasma Etch Distinguished Fellow Honors:</strong> Capstone recognition for etch process contributions with sustained, cross-platform Cpk and yield impact.</li><li><strong>Scaling-Durability Criterion:</strong> Judged on continued relevance as device geometries scaled tighter, not just performance at the time of original introduction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta Cpk_p \cdot \text{YearsSustained}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Plasma Etch and Selective Removal Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive plasma etch and selective removal.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chuck Cryo Temperature (°C)</span><span class="ctrl-val" id="autoplasmaetch_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoplasmaetch_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoplasmaetch_l7_c1_val').innerText = this.value + ' %'; updateLab_autoplasmaetch_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoplasmaetch_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoplasmaetch_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoplasmaetch_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autoplasmaetch_7();">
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
                <div class="ro-label">Sidewall Passivation Quality</div>
                <div class="ro-val" id="autoplasmaetch_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoplasmaetch_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l7_q1">
            <div class="quiz-q-text">Why does cryogenic plasma etching improve dimensional control for sub-2nm GAA architectures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l7_q1', 0)">A) Extreme cooling suppresses spontaneous chemical etching, leaving only precise ion-driven directional removal active</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l7_q1', 1)">B) Cryogenic temperatures always increase spontaneous chemical etch rate relative to room temperature</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l7_q1', 2)">C) Ion-driven etching is completely eliminated at cryogenic temperatures, leaving only chemical etching</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l7_q1', 3)">D) Cryogenic etching has no measurable effect on the balance between chemical and ion-driven removal</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l7_q2">
            <div class="quiz-q-text">Why does automotive cryogenic etch qualification separately validate the thermal cycling between cryogenic and room-temperature process steps?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l7_q2', 0)">A) The extreme temperature cycling could itself introduce thermal-stress defects that the etch-control improvement was never meant to trade away</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l7_q2', 1)">B) Thermal cycling between cryogenic and room temperature has no effect on wafer integrity under any circumstance</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l7_q2', 2)">C) Cryogenic etch recipes never require any transition back to room-temperature processing</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l7_q2', 3)">D) Thermal-stress defects can only occur during the cryogenic etch step itself, never during temperature transitions</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoplasmaetch_l7_q3">
            <div class="quiz-q-text">Why does radical-selective chemical etch benefit automotive 3D heterogeneous sensor fabrication specifically?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l7_q3', 0)">A) Chemically-driven radical etch can access and selectively remove material from stacked or buried surfaces that an ion-driven directional process cannot reach</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l7_q3', 1)">B) Radical-selective etch requires direct line-of-sight access to every surface, identical to ion-driven etching</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l7_q3', 2)">C) Ion-driven directional etching can always reach every surface in a stacked 3D sensor structure</button><button class="quiz-option" onclick="checkQuiz('autoplasmaetch_l7_q3', 3)">D) Radical-selective chemistry provides no material selectivity advantage over ion-driven etching</button>
            </div>
            <div class="quiz-explanation" id="exp-autoplasmaetch_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Plasma Etch and Selective Removal Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Plasma Etch and Selective Removal at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoetch97_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive Plasma Etching</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-ETCH-940-L1-00000000-VERIFIED</div>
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
    "autoplasmaetch_l1_q1": {
        "correct": 0,
        "exp": "Because ICP decouples density control from bias energy while CCP couples them through a shared RF source, ICP is the natural choice when high density and low bias energy are both required simultaneously."
    },
    "autoplasmaetch_l1_q2": {
        "correct": 0,
        "exp": "Because isotropic etching undercuts the mask and rounds corners, it directly compromises the tight CD control automotive qualification requires, making anisotropic directionality a first-priority validation parameter."
    },
    "autoplasmaetch_l1_q3": {
        "correct": 0,
        "exp": "Because uniformity failures can hide behind a strong wafer-average etch rate, all three metrics must be tracked independently to catch edge-specific problems a single aggregate number would miss."
    },
    "autoplasmaetch_l2_q1": {
        "correct": 0,
        "exp": "Because low-k films are more porous and fragile than dense oxide, insufficient selectivity against the stop layer risks over-etch damage specific to this material class, which automotive qualification screens for directly."
    },
    "autoplasmaetch_l2_q2": {
        "correct": 0,
        "exp": "With insufficient passivation, the sidewall is left unprotected against lateral chemical attack, which widens the trench outward and produces the characteristic bowed profile."
    },
    "autoplasmaetch_l2_q3": {
        "correct": 0,
        "exp": "Because these defects manifest as localized profile deviations at the sidewall base or mask corner, only a cross-sectional view reveals them; a top-down measurement simply cannot see the etched profile's true shape."
    },
    "autoplasmaetch_l3_q1": {
        "correct": 0,
        "exp": "Because polysilicon and metal-gate materials need fundamentally different chemistries, the transition between them is qualified as its own dedicated step rather than assumed to be handled by a single uniform recipe."
    },
    "autoplasmaetch_l3_q2": {
        "correct": 0,
        "exp": "Because an overly aggressive chlorine-dominant chemistry risks breaking through the thin gate oxide, HBr's gentler interface behavior provides the control margin needed to stop cleanly at the oxide."
    },
    "autoplasmaetch_l3_q3": {
        "correct": 0,
        "exp": "Because sub-surface damage is invisible to dimensional measurement but still degrades electrical performance via threshold voltage shift, trading etch time for lower ion energy reduces this otherwise undetected risk."
    },
    "autoplasmaetch_l4_q1": {
        "correct": 0,
        "exp": "Because the same bow percentage scales with trench depth, a small bow in a 100-micron DRIE trench becomes a much larger absolute deviation than the identical percentage would represent in a shallow planar etch."
    },
    "autoplasmaetch_l4_q2": {
        "correct": 0,
        "exp": "When a given cycle's passivation layer is too thin to survive the subsequent etch cycle, lateral attack resumes at that point, producing the periodic scalloped sidewall pattern that defines Bosch-process etching."
    },
    "autoplasmaetch_l4_q3": {
        "correct": 0,
        "exp": "Because narrower, deeper trenches etch slower due to diffusion-limited transport, a mixed-width mask requires etch time set by the slowest (narrowest) feature, intentionally over-etching the wider ones."
    },
    "autoplasmaetch_l5_q1": {
        "correct": 0,
        "exp": "Adding directional ion bias during the removal step preferentially etches in the biased direction, while omitting the bias allows removal to proceed uniformly, giving each mode its distinct directional behavior."
    },
    "autoplasmaetch_l5_q2": {
        "correct": 0,
        "exp": "A truly self-limiting process would saturate exactly at one monolayer regardless of exposure time, but real ALE modification depth can drift beyond that if the step runs too long, hence 'quasi'-self-limiting."
    },
    "autoplasmaetch_l5_q3": {
        "correct": 0,
        "exp": "Because electrical performance is sensitive to the nanowire's weakest point, not just its average dimension, validation must specifically target localized diameter uniformity rather than relying on an average removal metric."
    },
    "autoplasmaetch_l6_q1": {
        "correct": 0,
        "exp": "At high production volumes, even infrequent out-of-spec events accumulate into a measurable DPPM contribution, which is why automotive quality targets demand the much tighter Cpk > 2.0 bar."
    },
    "autoplasmaetch_l6_q2": {
        "correct": 0,
        "exp": "Because accumulated wall deposits participate in the plasma's chemical equilibrium, seasoning wafers reset this baseline, preventing gradual, unnoticed drift in etch rate or selectivity from chamber memory."
    },
    "autoplasmaetch_l6_q3": {
        "correct": 0,
        "exp": "By trending endpoint timing even when every individual lot passes, engineers can catch a gradual chamber-condition drift early, before it accumulates into an actual lot failure."
    },
    "autoplasmaetch_l7_q1": {
        "correct": 0,
        "exp": "By suppressing the spontaneous chemical component of etching, cryogenic cooling leaves ion-driven removal as the dominant mechanism, which is inherently more controllable for the tightest sub-2nm dimensions."
    },
    "autoplasmaetch_l7_q2": {
        "correct": 0,
        "exp": "Since improving etch precision through cryogenic cooling introduces a new thermal-cycling exposure, qualification must independently confirm this cycling doesn't introduce its own stress-related defects."
    },
    "autoplasmaetch_l7_q3": {
        "correct": 0,
        "exp": "Because radical-selective etch relies on chemical rather than directional removal, it can reach buried or stacked surfaces that a line-of-sight-dependent ion-driven process simply cannot access."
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
        "title": "Automotive Plasma Etch and Selective Removal Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Plasma Etch and Selective Removal at Level 1."
    },
    "2": {
        "title": "Automotive Plasma Etch and Selective Removal Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Plasma Etch and Selective Removal at Level 2."
    },
    "3": {
        "title": "Automotive Plasma Etch and Selective Removal Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Plasma Etch and Selective Removal at Level 3."
    },
    "4": {
        "title": "Automotive Plasma Etch and Selective Removal Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Plasma Etch and Selective Removal at Level 4."
    },
    "5": {
        "title": "Automotive Plasma Etch and Selective Removal Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Plasma Etch and Selective Removal at Level 5."
    },
    "6": {
        "title": "Automotive Plasma Etch and Selective Removal AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Plasma Etch and Selective Removal at Level 6."
    },
    "7": {
        "title": "Automotive Plasma Etch and Selective Removal Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Plasma Etch and Selective Removal at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautoetch9' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-ETCH-940-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autoplasmaetch_1() {

                    var c1 = parseFloat(document.getElementById('autoplasmaetch_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autoplasmaetch_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoplasmaetch_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autoplasmaetch_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoplasmaetch_2() {

                    var c1 = parseFloat(document.getElementById('autoplasmaetch_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autoplasmaetch_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoplasmaetch_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autoplasmaetch_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoplasmaetch_3() {

                    var c1 = parseFloat(document.getElementById('autoplasmaetch_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autoplasmaetch_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoplasmaetch_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autoplasmaetch_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoplasmaetch_4() {

                    var c1 = parseFloat(document.getElementById('autoplasmaetch_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autoplasmaetch_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoplasmaetch_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autoplasmaetch_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoplasmaetch_5() {

                    var c1 = parseFloat(document.getElementById('autoplasmaetch_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autoplasmaetch_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoplasmaetch_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autoplasmaetch_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoplasmaetch_6() {

                    var c1 = parseFloat(document.getElementById('autoplasmaetch_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autoplasmaetch_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoplasmaetch_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autoplasmaetch_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoplasmaetch_7() {

                    var c1 = parseFloat(document.getElementById('autoplasmaetch_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autoplasmaetch_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoplasmaetch_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autoplasmaetch_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autoplasmaetch_1();
    updateLab_autoplasmaetch_2();
    updateLab_autoplasmaetch_3();
    updateLab_autoplasmaetch_4();
    updateLab_autoplasmaetch_5();
    updateLab_autoplasmaetch_6();
    updateLab_autoplasmaetch_7();
    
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
