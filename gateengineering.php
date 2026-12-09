<?php
// CFS Gate Engineering
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Gate Engineering | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Gate Engineering: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The electrostatic steering wheel of the transistor: from aluminum gates and self-aligned polysilicon to poly-depletion, quantum tunneling leakage, the High-κ Metal Gate (HKMG) revolution, Replacement Metal Gate (RMG), dipole bandgap engineering, and ferroelectric negative capacitance.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/gateengineering.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Gate Engineering | CFS Masterclasses">
    <meta property="og:description" content="The electrostatic steering wheel of the transistor: from aluminum gates and self-aligned polysilicon to poly-depletion, quantum tunneling leakage, the High-κ Metal Gate (HKMG) revolution, Replacement Metal Gate (RMG), dipole bandgap engineering, and ferroelectric negative capacitance.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/gateengineering.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/gateengineering.php" style="color: #76b900; font-weight: 700;">Gate Eng <span class="univ-badge">Active</span></a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> High-κ Dielectrics, Replacement Metal Gate & Sub-0.5nm EOT
    </div>
    <h1>Gate Engineering</h1>
    <p>The electrostatic steering wheel of the transistor: from aluminum gates and self-aligned polysilicon to poly-depletion, quantum tunneling leakage, the High-κ Metal Gate (HKMG) revolution, Replacement Metal Gate (RMG), dipole bandgap engineering, and ferroelectric negative capacitance.</p>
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

<!-- LEVEL 1: THE TRANSISTOR STEERING WHEEL -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Transistor Steering Wheel</div>
            <div class="level-subtitle">Discover how the gate terminal acts as an electrostatic steering wheel, why it needs an ultra-thin glass shield, and what happens when the glass gets too thin.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Electrostatic Steering Wheel</h3>
                <p>Every transistor has an electrical steering wheel called the <strong>Gate</strong>. When you apply positive voltage to the gate, an invisible electric force reaches down into the silicon and invites billions of electrons into the channel.</p>
                <p>The gate controls the entire flow of computing traffic with zero mechanical moving parts! It is the fastest, cleanest switch ever invented by humankind.</p>
                <ul>
                    <li><strong>Voltage Control:</strong> Electric fields push and pull electrons across the silicon channel.</li><li><strong>Zero DC Current:</strong> The gate is an insulated steering wheel that consumes virtually zero steady electrical current.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Capacitive Control}: Q_{\text{channel}} = C_{\text{gate}} \cdot (V_{\text{gate}} - V_{\text{TH}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>The Microscopic Glass Shield</h3>
                <p>To prevent electrons from leaping up from the channel into the gate metal, engineers place a microscopic layer of glass between them: the <strong>Gate Dielectric</strong>.</p>
                <p>In early chips, this glass was pure silicon dioxide ($SiO_2$)—the exact same material as quartz beach sand. It acts as an electrical insulator that lets electric fields pass through while blocking electrical current.</p>
                <ul>
                    <li><strong>Dielectric Insulator:</strong> High electrical resistance keeps the gate isolated from the channel.</li><li><strong>Closer is Stronger:</strong> The thinner the glass layer, the stronger the gate's electric grip on the electrons.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{\text{ox}} = \frac{\varepsilon_{\text{ox}} \cdot A}{t_{\text{ox}}} \quad\implies\quad \text{Thinner } t_{\text{ox}} = \text{Stronger Gate Grip}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>When Glass Gets Too Thin: Quantum Ghosts</h3>
                <p>For 40 years, engineers made the glass thinner and thinner to make transistors faster. But around the year 2000, the glass was shrunk to just 1.2 nanometers—only 5 atoms thick!</p>
                <p>At 5 atoms thick, quantum mechanics took over! Electrons started behaving like ghosts, teleporting right through the solid glass wall (<strong>Quantum Tunneling</strong>). Chips started leaking battery power even when turned completely off!</p>
                <ul>
                    <li><strong>Atomic Barrier:</strong> At 1.2 nm, glass is only 5 silicon dioxide molecules thick.</li><li><strong>Quantum Tunneling:</strong> Electrons teleport through the barrier, creating massive leakage.</li><li><strong>The Wall:</strong> The industry needed a miraculous new kind of glass to save Moore's Law.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Tunneling Leakage}: I_{\text{tunnel}} \propto \exp\left(-\alpha \cdot t_{\text{ox}} \sqrt{m^* \Phi_B}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Gate Lab 1</div>
            <div class="lab-title">Interactive Gate Thickness & Leakage Sandbox</div>
            <div class="lab-subtitle">Adjust physical gate oxide thickness and gate voltage to observe electrostatic channel control and the exponential surge of quantum tunneling leakage.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Oxide Thickness $t_{ox}$ (nm)</span><span class="ctrl-val" id="gte1_tox_val">1.4 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gte1_tox" min="0.8" max="4.0" step="0.2" value="1.4" oninput="document.getElementById('gte1_tox_val').innerText = this.value + ' nm'; updateLab_gateengineering_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Voltage $V_{GS}$ (V)</span><span class="ctrl-val" id="gte1_vg_val">0.8 V</span></div>
                    <input type="range" class="ctrl-slider" id="gte1_vg" min="0.2" max="1.2" step="0.1" value="0.8" oninput="document.getElementById('gte1_vg_val').innerText = this.value + ' V'; updateLab_gateengineering_1();">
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
                <div class="ro-label">Gate Capacitance $C_{ox}$</div>
                <div class="ro-val" id="gte1_cap">24.7 fF/µm²</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Gate Leakage Current</div>
                <div class="ro-val" id="gte1_leak">1.8 A/cm²</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dielectric Regime</div>
                <div class="ro-val" id="gte1_status">Severe Quantum Tunneling!</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Assessment</div>
            <div class="quiz-title">Level 1 Assessment: Gate Electrostatics Basics</div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l1_q1">
            <div class="quiz-q-text">What is the primary role of the gate dielectric layer in a field-effect transistor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l1_q1', 0)">A) To act as an electrical insulator that allows the gate's electric field to steer channel electrons while preventing electric current from leaking into the gate</button>                <button class="quiz-option" onclick="checkQuiz('gte_l1_q1', 1)">B) To freeze the chip in liquid ice</button>                <button class="quiz-option" onclick="checkQuiz('gte_l1_q1', 2)">C) To reflect radio signals into space</button>                <button class="quiz-option" onclick="checkQuiz('gte_l1_q1', 3)">D) To melt when the computer is turned on</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l1_q2">
            <div class="quiz-q-text">What unwanted quantum mechanical phenomenon occurs when a silicon dioxide (SiO2) gate dielectric is thinned below ~1.5 nanometers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l1_q2', 0)">A) Direct Quantum Tunneling, where electrons teleport through the thin barrier, causing massive standby power leakage</button>                <button class="quiz-option" onclick="checkQuiz('gte_l1_q2', 1)">B) The dielectric turns into solid gold</button>                <button class="quiz-option" onclick="checkQuiz('gte_l1_q2', 2)">C) The transistor begins playing ultrasonic music</button>                <button class="quiz-option" onclick="checkQuiz('gte_l1_q2', 3)">D) The silicon wafer becomes completely weightless</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l1_q3">
            <div class="quiz-q-text">How does gate capacitance (C_ox) relate to the physical thickness (t_ox) of the gate dielectric?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l1_q3', 0)">A) Capacitance is inversely proportional to thickness: thinner dielectric produces higher capacitance and stronger channel control</button>                <button class="quiz-option" onclick="checkQuiz('gte_l1_q3', 1)">B) Capacitance is directly proportional to thickness squared</button>                <button class="quiz-option" onclick="checkQuiz('gte_l1_q3', 2)">C) Capacitance is completely independent of dielectric thickness</button>                <button class="quiz-option" onclick="checkQuiz('gte_l1_q3', 3)">D) Thicker dielectric always produces stronger transistor drive current</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Gate Engineering Apprentice</h4>
            <p>Conferred for mastering the foundational physics of gate electrostatic steering, dielectric insulation mechanics, and quantum mechanical tunneling limits.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgte1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: FROM ALUMINUM TO POLYSILICON & POLY-DEPLETION -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">From Aluminum to Polysilicon & Poly-Depletion</div>
            <div class="level-subtitle">Explore how aluminum metal gates melted in furnace fires, why self-aligned polysilicon gates saved manufacturing, and the penalty of the poly-depletion effect.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>The Failure of Early Aluminum Metal Gates</h3>
                <p>The earliest 1960s MOSFETs used pure aluminum metal for the gate electrode. While aluminum was an excellent electrical conductor, it had a fatal flaw: its melting point is only $660^\circ\text{C}$, and it reacts with silicon at just $577^\circ\text{C}$ to form spiked alloys.</p>
                <p>Because source and drain dopant diffusion required high furnace temperatures ($&gt; 1000^\circ\text{C}$), the aluminum gate could only be deposited <em>after</em> source and drain formation. This required manual mask alignment with loose tolerances ($&gt; 3\ \mu\text{m}$), producing massive parasitic overlap capacitance!</p>
                <ul>
                    <li><strong>Aluminum Spiking:</strong> Al atoms diffuse rapidly into silicon at $577^\circ\text{C}$, shorting shallow junctions.</li><li><strong>Post-Diffusion Gate:</strong> Forced gates to be deposited last, requiring large mask alignment tolerances.</li><li><strong>Parasitic Miller Capacitance:</strong> Severe overlap between gate and source/drain destroyed high-speed switching.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Eutectic Limit}: T_{\text{Al-Si eutectic}} = 577^\circ\text{C} \ll T_{\text{dopant anneal}} \ (> 1000^\circ\text{C})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>The Polysilicon Revolution: Self-Aligned Gates</h3>
                <p>In 1968, Dr. Federico Faggin at Fairchild Semiconductor invented the <strong>Silicon Gate Technology (SGT)</strong> using heavily doped polycrystalline silicon (polysilicon) instead of aluminum.</p>
                <p>Polysilicon is pure silicon crystal grains. It comfortably withstands temperatures exceeding $1050^\circ\text{C}$! This enabled the <strong>Self-Aligned Gate Process</strong>: the polysilicon gate is patterned first, and then acts as its own implantation mask to define source and drain edges with zero alignment error.</p>
                <ul>
                    <li><strong>Self-Aligned Precision:</strong> Source and drain dopants align automatically to the gate edges with zero overlap tolerance.</li><li><strong>5x Speed Surge:</strong> Slashing parasitic overlap capacitance allowed microprocessors like the Intel 4004 and 8080 to be born.</li><li><strong>30-Year Reign:</strong> Polysilicon gates dominated microelectronics from 1970 until 2007.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Self-Alignment}: \Delta L_{\text{overlap}} \xrightarrow{\text{SGT}} \approx 0 \implies C_{\text{overlap}} \text{ reduced by } > 80\%$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>The Poly-Depletion Penalty</h3>
                <p>Although polysilicon is heavily doped, it is still a semiconductor, not a true metal! When a positive gate voltage is applied to turn on an NMOS transistor, electrons in the polysilicon gate are pushed away from the dielectric interface.</p>
                <p>This creates a thin <strong>Poly-Depletion Layer ($W_{\text{poly}} \approx 0.4\text{–}0.8\ \text{nm}$)</strong> depleted of mobile carriers inside the gate itself. This layer acts as an unwanted capacitor in series with the gate oxide, robbing the transistor of up to $30\%$ of its drive current!</p>
                <ul>
                    <li><strong>Semiconductor Gate Trap:</strong> Finite dopant solubility ($N_D \le 10^{20}\ \text{cm}^{-3}$) prevents infinite carrier density.</li><li><strong>Series Capacitance Penalty:</strong> $1/C_{\text{total}} = 1/C_{\text{ox}} + 1/C_{\text{poly}}$, reducing effective gate capacitance.</li><li><strong>Effective EOT Increase:</strong> Poly-depletion adds an artificial $\sim 0.5\ \text{nm}$ to the gate dielectric thickness.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$W_{\text{poly}} = \sqrt{\frac{2 \varepsilon_{\text{si}} \psi_{\text{poly}}}{q N_{\text{poly}}}} \implies \text{EOT}_{\text{total}} = t_{\text{ox}} + \frac{\varepsilon_{\text{ox}}}{\varepsilon_{\text{si}}} W_{\text{poly}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Gate Lab 2</div>
            <div class="lab-title">Poly-Depletion & Series Capacitance Engine</div>
            <div class="lab-subtitle">Adjust polysilicon gate active doping concentration and dielectric thickness to calculate gate depletion width W_poly and effective EOT penalty.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Poly Doping $N_{poly}$ ($10^{20}\ \text{cm}^{-3}$)</span><span class="ctrl-val" id="gte2_npoly_val">1.5 e20</span></div>
                    <input type="range" class="ctrl-slider" id="gte2_npoly" min="0.5" max="4.0" step="0.5" value="1.5" oninput="document.getElementById('gte2_npoly_val').innerText = this.value + ' e20'; updateLab_gateengineering_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Physical Oxide $t_{ox}$ (nm)</span><span class="ctrl-val" id="gte2_tox_val">1.6 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gte2_tox" min="1.2" max="3.5" step="0.1" value="1.6" oninput="document.getElementById('gte2_tox_val').innerText = this.value + ' nm'; updateLab_gateengineering_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Overdrive $V_{OV}$ (V)</span><span class="ctrl-val" id="gte2_vg_val">0.8 V</span></div>
                    <input type="range" class="ctrl-slider" id="gte2_vg" min="0.4" max="1.2" step="0.1" value="0.8" oninput="document.getElementById('gte2_vg_val').innerText = this.value + ' V'; updateLab_gateengineering_2();">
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
                <div class="ro-label">Poly Depletion Depth $W_{poly}$</div>
                <div class="ro-val" id="gte2_wpoly">0.52 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">EOT Degradation Penalty</div>
                <div class="ro-val" id="gte2_deot">+0.17 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Drive Current Loss</div>
                <div class="ro-val" id="gte2_loss">-11.5% Loss</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Engineering Solution</div>
                <div class="ro-val" id="gte2_remedy">Return to Metal Gate (HKMG)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Assessment</div>
            <div class="quiz-title">Level 2 Assessment: Polysilicon & Depletion Effects</div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l2_q1">
            <div class="quiz-q-text">Why did Federico Faggin's Silicon Gate Technology (using polysilicon) revolutionize the semiconductor industry over aluminum gates?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l2_q1', 0)">A) Polysilicon withstands high-temperature dopant anneals (&gt;1000°C), allowing the gate to act as its own self-aligned implantation mask</button>                <button class="quiz-option" onclick="checkQuiz('gte_l2_q1', 1)">B) Polysilicon is cheaper than dirt</button>                <button class="quiz-option" onclick="checkQuiz('gte_l2_q1', 2)">C) Aluminum was banned because it was too shiny for optical microscopes</button>                <button class="quiz-option" onclick="checkQuiz('gte_l2_q1', 3)">D) Polysilicon allows transistors to operate without cooling</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l2_q2">
            <div class="quiz-q-text">What physical mechanism causes the 'Poly-Depletion Effect' in heavily doped polysilicon gate electrodes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l2_q2', 0)">A) Because polysilicon is a semiconductor with finite dopant solubility, applying gate voltage depletes mobile carriers near the oxide interface, creating an unwanted series capacitance</button>                <button class="quiz-option" onclick="checkQuiz('gte_l2_q2', 1)">B) Polysilicon dissolves when electricity flows through it</button>                <button class="quiz-option" onclick="checkQuiz('gte_l2_q2', 2)">C) Dopant atoms evaporate into the cleanroom air</button>                <button class="quiz-option" onclick="checkQuiz('gte_l2_q2', 3)">D) The polysilicon turns into liquid glass</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l2_q3">
            <div class="quiz-q-text">How does the poly-depletion layer affect the Equivalent Oxide Thickness (EOT) of a transistor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l2_q3', 0)">A) It increases effective EOT by Delta-EOT = W_poly * (epsilon_ox / epsilon_si), weakening gate control</button>                <button class="quiz-option" onclick="checkQuiz('gte_l2_q3', 1)">B) It reduces EOT to zero</button>                <button class="quiz-option" onclick="checkQuiz('gte_l2_q3', 2)">C) It has no effect on capacitance</button>                <button class="quiz-option" onclick="checkQuiz('gte_l2_q3', 3)">D) It doubles the speed of light in the channel</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Polysilicon Gate Process Specialist</h4>
            <p>Conferred for demonstrating competence in self-aligned silicon gate technology, aluminum eutectic metallurgy limits, and poly-depletion series capacitance modeling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgte2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: EQUIVALENT OXIDE THICKNESS & THE HIGH-Κ MIRACLE -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Equivalent Oxide Thickness & The High-κ Miracle</div>
            <div class="level-subtitle">Discover the mathematics of Equivalent Oxide Thickness (EOT) and how replacing SiO2 with Hafnium Dioxide (HfO2) cut gate leakage by 10,000x.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Concept of Equivalent Oxide Thickness (EOT)</h3>
                <p>To compare different insulating materials fairly, semiconductor physicists created the standard metric: <strong>Equivalent Oxide Thickness (EOT)</strong>.</p>
                <p>EOT is the thickness of traditional silicon dioxide ($SiO_2$, dielectric constant $\kappa = 3.9$) that would provide the exact same gate capacitance as a chosen thickness of an alternative dielectric: $\text{EOT} = t_{\text{diel}} \times \left(\frac{3.9}{\kappa_{\text{diel}}}\right)$.</p>
                <ul>
                    <li><strong>Capacitance Matching:</strong> $C = \frac{\kappa \varepsilon_0}{t_{\text{phys}}} = \frac{3.9 \varepsilon_0}{\text{EOT}}$.</li><li><strong>High-$\kappa$ Advantage:</strong> A material with a high dielectric constant ($\kappa \gg 3.9$) can be physically much thicker while delivering the same low EOT!</li><li><strong>The Best of Both Worlds:</strong> High capacitance for fast switching, plus a thick physical barrier that stops tunneling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EOT} = t_{\text{physical}} \cdot \left(\frac{\kappa_{\text{SiO}_2}}{\kappa_{\text{high-}\kappa}}\right) = t_{\text{physical}} \cdot \left(\frac{3.9}{\kappa_{\text{high-}\kappa}}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Direct Quantum Tunneling Through Thin Barriers</h3>
                <p>Quantum tunneling current decays exponentially with the <em>physical</em> thickness of the insulating barrier, not its EOT! The Wentzel-Kramers-Brillouin (WKB) approximation shows that tunneling current drops by an order of magnitude for every $0.2\ \text{nm}$ of physical barrier thickness.</p>
                <p>When $SiO_2$ was thinned to $\text{EOT} = 1.0\ \text{nm}$, its physical thickness was also $1.0\ \text{nm}$—producing catastrophic leakage ($&gt; 100\ \text{A/cm}^2$). But if you use a high-$\kappa$ dielectric with $\kappa = 20$, an $\text{EOT} = 1.0\ \text{nm}$ corresponds to a physical thickness of $5.1\ \text{nm}$! Tunneling is completely extinguished.</p>
                <ul>
                    <li><strong>Physical Barrier Thickness:</strong> Controls quantum mechanical tunneling wave decay.</li><li><strong>Exponential Suppression:</strong> Increasing physical thickness from 1nm to 5nm cuts quantum leakage by $&gt; 10,000\times$!</li><li><strong>Battery Life Miracle:</strong> Enabled high-performance laptop and smartphone processors to idle coolly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$J_{\text{tunnel}} \propto \exp\left(-\frac{4\sqrt{2 m^*}}{3 \hbar q \mathcal{E}} \Phi_B^{3/2}\right) \propto \exp\left(-\beta \cdot t_{\text{physical}}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Hafnium Dioxide (HfO2): The Champion Dielectric</h3>
                <p>In 2007, Intel announced what Gordon Moore called 'the biggest change in transistor technology since the silicon gate': the introduction of <strong>High-$\kappa$ Metal Gate (HKMG)</strong> at the 45nm node.</p>
                <p>After screening hundreds of candidate materials, the industry selected <strong>Hafnium Dioxide ($\text{HfO}_2$)</strong>. Hafnia possesses an ideal dielectric constant ($\kappa \approx 20\text{–}25$), a wide bandgap ($E_g \approx 5.7\ \text{eV}$), large conduction and valence band offsets ($&gt; 1.4\ \text{eV}$), and exceptional thermodynamic stability in contact with silicon.</p>
                <ul>
                    <li><strong>High Permittivity:</strong> $\kappa_{\text{HfO}_2} \approx 22$, nearly $6\times$ higher than $SiO_2$.</li><li><strong>Wide Bandgap:</strong> Large barrier heights for both electrons ($\Delta E_C \approx 1.4\ \text{eV}$) and holes ($\Delta E_V \approx 3.1\ \text{eV}$).</li><li><strong>Thermodynamic Stability:</strong> Does not react with silicon to form silicides or silicate phases at annealing temperatures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Intel 45nm Breakthrough}: \text{HfO}_2\ (\kappa \approx 22) \implies > 10,000\times \text{ Lower Gate Leakage at } \text{EOT} \approx 1.0\ \text{nm}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Gate Lab 3</div>
            <div class="lab-title">High-κ vs SiO2 Dielectric Comparator</div>
            <div class="lab-subtitle">Select gate dielectric material and target EOT to compute required physical thickness and observe the 10,000x quantum tunneling leakage suppression.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dielectric Material</span><span class="ctrl-val" id="gte3_mat_val">4 (1=SiO2, 2=Si3N4, 3=Al2O3, 4=HfO2)</span></div>
                    <input type="range" class="ctrl-slider" id="gte3_mat" min="1" max="4" step="1" value="4" oninput="document.getElementById('gte3_mat_val').innerText = this.value + ' (1=SiO2, 2=Si3N4, 3=Al2O3, 4=HfO2)'; updateLab_gateengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target EOT (nm)</span><span class="ctrl-val" id="gte3_eot_val">1.0 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gte3_eot" min="0.8" max="2.0" step="0.1" value="1.0" oninput="document.getElementById('gte3_eot_val').innerText = this.value + ' nm'; updateLab_gateengineering_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Voltage $V_{GS}$ (V)</span><span class="ctrl-val" id="gte3_vgate_val">0.8 V</span></div>
                    <input type="range" class="ctrl-slider" id="gte3_vgate" min="0.5" max="1.1" step="0.1" value="0.8" oninput="document.getElementById('gte3_vgate_val').innerText = this.value + ' V'; updateLab_gateengineering_3();">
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
                <div class="ro-label">Dielectric Constant $\kappa$</div>
                <div class="ro-val" id="gte3_kappa">22.0 (HfO2)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Physical Thickness $t_{phys}$</div>
                <div class="ro-val" id="gte3_tphys">5.64 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Gate Tunneling Current $J_G$</div>
                <div class="ro-val" id="gte3_jtun">0.008 mA/cm²</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Leakage Suppression vs SiO2</div>
                <div class="ro-val" id="gte3_suppress">12,500 × Less Leakage</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Assessment</div>
            <div class="quiz-title">Level 3 Assessment: EOT Mathematics & High-κ Physics</div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l3_q1">
            <div class="quiz-q-text">What is the physical thickness of a Hafnium Dioxide (HfO2, kappa = 22) gate dielectric that delivers an Equivalent Oxide Thickness (EOT) of 1.0 nm?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l3_q1', 0)">A) Approximately 5.6 nm</button>                <button class="quiz-option" onclick="checkQuiz('gte_l3_q1', 1)">B) Exactly 1.0 nm</button>                <button class="quiz-option" onclick="checkQuiz('gte_l3_q1', 2)">C) 0.18 nm</button>                <button class="quiz-option" onclick="checkQuiz('gte_l3_q1', 3)">D) 500 nm</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l3_q2">
            <div class="quiz-q-text">Why does a High-κ dielectric layer suppress quantum tunneling leakage current by over 10,000x compared to SiO2 at the same EOT?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l3_q2', 0)">A) Quantum mechanical tunneling decays exponentially with physical barrier thickness; the high-kappa film is physically 5x to 6x thicker than SiO2</button>                <button class="quiz-option" onclick="checkQuiz('gte_l3_q2', 1)">B) High-kappa materials absorb electrons like a black hole</button>                <button class="quiz-option" onclick="checkQuiz('gte_l3_q2', 2)">C) High-kappa materials are magnetic and repel electrons</button>                <button class="quiz-option" onclick="checkQuiz('gte_l3_q2', 3)">D) High-kappa turns the channel into a vacuum</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l3_q3">
            <div class="quiz-q-text">Why did Hafnium Dioxide (HfO2) become the universal high-kappa material of choice over other high-permittivity candidates like TiO2?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l3_q3', 0)">A) HfO2 combines a high dielectric constant (~22) with a wide bandgap (5.7 eV), large conduction/valence band offsets (&gt;1.4 eV), and thermodynamic stability with silicon</button>                <button class="quiz-option" onclick="checkQuiz('gte_l3_q3', 1)">B) TiO2 was too expensive to mine</button>                <button class="quiz-option" onclick="checkQuiz('gte_l3_q3', 2)">C) HfO2 is the only element in the periodic table that conducts light</button>                <button class="quiz-option" onclick="checkQuiz('gte_l3_q3', 3)">D) TiO2 melts at room temperature</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: High-κ Dielectric Physicist</h4>
            <p>Conferred for mastering Equivalent Oxide Thickness (EOT) mathematical formalisms, physical barrier quantum tunneling suppression, and Hafnium Dioxide material thermodynamics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgte3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: GATE-FIRST VS GATE-LAST (RMG) & THERMAL BUDGETS -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Gate-First vs Gate-Last (RMG) & Thermal Budgets</div>
            <div class="level-subtitle">Derive the physical mechanisms of Fermi-level pinning, the 45nm architectural schism, and the Replacement Metal Gate (RMG) dummy-poly process flow.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Fermi-Level Pinning at Polysilicon/High-κ Interfaces</h3>
                <p>When researchers initially tried to deposit polysilicon directly onto hafnium dioxide, a catastrophic physical failure occurred: <strong>Fermi-Level Pinning</strong>.</p>
                <p>Silicon-hafnium and oxygen-vacancy bonds at the interface created a dense band of interfacial defect states that pinned the Fermi level near silicon mid-gap ($\sim 4.5\ \text{eV}$). Regardless of dopant species, threshold voltages froze at unacceptably high values ($|V_{\text{TH}}| &gt; 0.6\ \text{V}$), and drive currents plummeted by $50\%$ due to soft optical phonon scattering!</p>
                <ul>
                    <li><strong>Defect State Pinning:</strong> Oxygen vacancy dipole complexes lock the gate work function near mid-gap.</li><li><strong>High Threshold Voltage:</strong> Transistors could not be turned on efficiently at low supply voltages ($V_{DD} &lt; 1\ \text{V}$).</li><li><strong>Mandatory Metal Gate:</strong> Proved that polysilicon and high-$\kappa$ dielectrics were fundamentally incompatible.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Phi_{\text{eff}} = S_{\text{pin}} \cdot \Phi_M + (1 - S_{\text{pin}}) \cdot \Phi_{\text{CNL}} \xrightarrow{S_{\text{pin}} \to 0} \Phi_{\text{eff}} \approx \Phi_{\text{mid-gap}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>The 45nm Schism: Gate-First vs Gate-Last</h3>
                <p>To replace polysilicon with metal gates, the semiconductor industry split into two warring philosophical camps at the 45nm/32nm nodes: <strong>Gate-First</strong> (advocated by IBM, TSMC, Samsung) versus <strong>Gate-Last / Replacement Metal Gate (RMG)</strong> (invented by Intel).</p>
                <p>In Gate-First, the high-$\kappa$ and metal gate layers are deposited first and must endure the brutal $1050^\circ\text{C}$ source/drain dopant activation anneal. This extreme heat caused metal-dielectric interdiffusion, work-function drift, and dielectric degradation. In Gate-Last, the metal gate is deposited <em>after</em> all high-temperature furnace steps are complete!</p>
                <ul>
                    <li><strong>Gate-First:</strong> HKMG deposited before S/D anneal; metal must survive $&gt; 1000^\circ\text{C}$, causing severe $V_{TH}$ instability.</li><li><strong>Gate-Last (RMG):</strong> Sacrificial dummy gate holds the place during $1000^\circ\text{C}$ anneal; metal deposited at $&lt; 450^\circ\text{C}$.</li><li><strong>Total Victory:</strong> By the 22nm node, every foundry on Earth abandoned Gate-First and adopted Intel's Gate-Last RMG architecture.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Thermal Budget}: T_{\text{RMG, metal deposition}} \le 450^\circ\text{C} \ll T_{\text{Gate-First}} \ (\ge 1050^\circ\text{C})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>The Replacement Metal Gate (RMG) Process Flow</h3>
                <p>The RMG sequence is an engineering masterpiece of nanolithography and chemical planarization: (1) Deposit dummy $SiO_2$ and dummy polysilicon gate; (2) Pattern gate and form sidewall spacers; (3) Implant and anneal source/drain at $1050^\circ\text{C}$; (4) Deposit interlayer dielectric (ILD) oxide and planarize flat using CMP.</p>
                <p>Step (5): Selectively etch away the dummy polysilicon using hot chemical acid ($\text{NH}_4\text{OH}$ or $\text{TMAH}$), leaving an ultra-narrow open trench down to the silicon channel; Step (6): Atomic Layer Deposition coats the pristine trench with $\text{HfO}_2$, work function metals ($\text{TiN}, \text{TaN}, \text{TiAlC}$), and a tungsten/aluminum gate fill!</p>
                <ul>
                    <li><strong>Dummy Gate Removal:</strong> Sacrificial poly is dissolved with infinite selectivity against dielectric spacers.</li><li><strong>Pristine Channel Interface:</strong> The high-$\kappa$ and metal gate never experience temperatures above $450^\circ\text{C}$.</li><li><strong>Stress Retention:</strong> Preserves uniaxial source/drain strain in the channel without thermal relaxation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RMG Flow}: \text{Dummy Poly} \to \text{1050°C Anneal} \to \text{CMP} \to \text{Poly Etch-Out} \to \text{ALD HKMG Fill}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Gate Lab 4</div>
            <div class="lab-title">RMG vs Gate-First Thermal Budget Simulator</div>
            <div class="lab-subtitle">Simulate process flow (Gate-First vs Gate-Last RMG) and source/drain anneal temperature to evaluate work-function stability, interface trap density, and drive current.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Integration Flow</span><span class="ctrl-val" id="gte4_flow_val">2 (1=Gate-First, 2=Gate-Last RMG)</span></div>
                    <input type="range" class="ctrl-slider" id="gte4_flow" min="1" max="2" step="1" value="2" oninput="document.getElementById('gte4_flow_val').innerText = this.value + ' (1=Gate-First, 2=Gate-Last RMG)'; updateLab_gateengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>S/D Anneal Temp (°C)</span><span class="ctrl-val" id="gte4_temp_val">1050 °C</span></div>
                    <input type="range" class="ctrl-slider" id="gte4_temp" min="850" max="1100" step="25" value="1050" oninput="document.getElementById('gte4_temp_val').innerText = this.value + ' °C'; updateLab_gateengineering_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Anneal Ambient</span><span class="ctrl-val" id="gte4_ambient_val">1 (1=Spike N2, 2=Flash Laser)</span></div>
                    <input type="range" class="ctrl-slider" id="gte4_ambient" min="1" max="2" step="1" value="1" oninput="document.getElementById('gte4_ambient_val').innerText = this.value + ' (1=Spike N2, 2=Flash Laser)'; updateLab_gateengineering_4();">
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
                <div class="ro-label">Work Function Drift</div>
                <div class="ro-val" id="gte4_wf_shift">15 meV (Stable)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Interface Trap Density $D_{it}$</div>
                <div class="ro-val" id="gte4_dit">1.2 × 10¹¹ cm⁻²·eV⁻¹</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Channel Mobility $\mu_{eff}$</div>
                <div class="ro-val" id="gte4_mobility">345 cm²/V·s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Architecture Verdict</div>
                <div class="ro-val" id="gte4_verdict">RMG: Industry Standard</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Assessment</div>
            <div class="quiz-title">Level 4 Assessment: RMG Architecture & Thermal Budgets</div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l4_q1">
            <div class="quiz-q-text">What physical failure mode occurs when polysilicon is deposited directly onto Hafnium Dioxide and subjected to high-temperature processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l4_q1', 0)">A) Fermi-Level Pinning: interfacial defect states pin the work function near silicon mid-gap, freezing threshold voltages at unacceptably high values</button>                <button class="quiz-option" onclick="checkQuiz('gte_l4_q1', 1)">B) The polysilicon turns into liquid gallium</button>                <button class="quiz-option" onclick="checkQuiz('gte_l4_q1', 2)">C) The wafer shatters into microscopic dust</button>                <button class="quiz-option" onclick="checkQuiz('gte_l4_q1', 3)">D) Polysilicon becomes a room-temperature superconductor</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l4_q2">
            <div class="quiz-q-text">Why did the entire semiconductor industry ultimately abandon Gate-First and adopt Gate-Last (Replacement Metal Gate - RMG)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l4_q2', 0)">A) RMG deposits the delicate high-kappa dielectric and work-function metal stacks at low temperatures (&lt;450°C) after the brutal 1050°C source/drain dopant anneal is already finished</button>                <button class="quiz-option" onclick="checkQuiz('gte_l4_q2', 1)">B) Gate-First was patented by a company that went out of business</button>                <button class="quiz-option" onclick="checkQuiz('gte_l4_q2', 2)">C) Gate-Last allows wafers to be manufactured upside-down</button>                <button class="quiz-option" onclick="checkQuiz('gte_l4_q2', 3)">D) Gate-First required diamond cutting saws that were too expensive</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l4_q3">
            <div class="quiz-q-text">What is the purpose of the 'dummy polysilicon gate' in the Replacement Metal Gate (RMG) process flow?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l4_q3', 0)">A) It acts as a temporary mechanical and optical placeholder to define gate length and block source/drain implants, and is later dissolved away with chemical acid</button>                <button class="quiz-option" onclick="checkQuiz('gte_l4_q3', 1)">B) It serves as a permanent battery to power the chip</button>                <button class="quiz-option" onclick="checkQuiz('gte_l4_q3', 2)">C) It connects the transistor to the computer monitor</button>                <button class="quiz-option" onclick="checkQuiz('gte_l4_q3', 3)">D) It filters cosmic rays from deep space</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: HKMG & Replacement Metal Gate Engineer</h4>
            <p>Conferred for rigorous derivation of Fermi-level pinning mechanics, Gate-First thermal budget limitations, and atomic-scale Replacement Metal Gate (RMG) fabrication sequencing.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgte4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: WORK FUNCTION TUNING, DIPOLES & REMOTE SCAVENGING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Work Function Tuning, Dipoles & Remote Scavenging</div>
            <div class="level-subtitle">Analyze effective work function band-edge targets, lanthanum/aluminum interfacial dipole thermodynamics, and sub-0.5nm EOT remote oxygen scavenging.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Band-Edge Effective Work Function Targets</h3>
                <p>To achieve low threshold voltages ($|V_{\text{TH}}| \approx 0.2\text{–}0.3\ \text{V}$) for high-performance computing, the gate electrode must have an <strong>Effective Work Function ($\Phi_{\text{eff}}$)</strong> aligned with the silicon band edges.</p>
                <p>For NMOS, $\Phi_{\text{eff}}$ must align near the conduction band edge of silicon ($\Phi_{M,\text{nFET}} \approx 4.05\text{–}4.2\ \text{eV}$, like titanium aluminum carbide $\text{TiAlC}$). For PMOS, $\Phi_{\text{eff}}$ must align near the valence band edge ($\Phi_{M,\text{pFET}} \approx 5.05\text{–}5.2\ \text{eV}$, like titanium nitride $\text{TiN}$ or platinum).</p>
                <ul>
                    <li><strong>nFET Band-Edge Target:</strong> $\Phi_{\text{eff}} \approx \chi_{\text{Si}} = 4.05\ \text{eV}$ (Conduction band edge).</li><li><strong>pFET Band-Edge Target:</strong> $\Phi_{\text{eff}} \approx \chi_{\text{Si}} + E_g = 5.17\ \text{eV}$ (Valence band edge).</li><li><strong>Mid-Gap Penalty:</strong> Using a single mid-gap metal ($\Phi_M \approx 4.6\ \text{eV}$) causes $V_{\text{TH}}$ to skyrocket to $\pm 0.6\ \text{V}$, destroying low-voltage operation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{TH, NMOS}} = \Phi_{\text{eff}} - \Phi_{\text{Si}} - \frac{Q_{\text{inv}}}{C_{\text{ox}}} + 2 \phi_B \xrightarrow{\Phi_{\text{eff}} \to 4.1\text{eV}} V_{\text{TH}} \approx 0.25\ \text{V}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Interfacial Dipole Engineering: La2O3 and Al2O3</h3>
                <p>Depositing different bulk metals with exact band-edge work functions is challenging because metal work functions shift when placed against high-$\kappa$ dielectrics. The industry mastered <strong>Interfacial Dipole Tuning</strong>.</p>
                <p>Inserting an atomic monolayer of Lanthanum Oxide ($\text{La}_2\text{O}_3$) or Aluminum Oxide ($\text{Al}_2\text{O}_3$) creates an electric dipole layer at the $\text{SiO}_x / \text{HfO}_2$ interface. The dipole moment shifts electrostatic potential, shifting the effective work function by up to $\pm 400\ \text{mV}$ without changing gate metal thickness!</p>
                <ul>
                    <li><strong>Lanthanum Dipole ($\text{La}_2\text{O}_3$):</strong> Net positive charge towards $\text{HfO}_2$, shifting $\Phi_{\text{eff}}$ negative towards the conduction band (nFET).</li><li><strong>Aluminum Dipole ($\text{Al}_2\text{O}_3$):</strong> Net negative charge towards $\text{HfO}_2$, shifting $\Phi_{\text{eff}}$ positive towards the valence band (pFET).</li><li><strong>Sub-Angstrom Control:</strong> Dipole magnitude scales linearly with the areal density of diffused lanthanum/aluminum atoms.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_{\text{dipole}} = \frac{q \cdot N_{\text{atoms}} \cdot d_{\text{dipole}}}{\varepsilon_{\text{eff}}} \quad [\text{mV}]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Remote Interfacial Oxide Scavenging to Sub-0.5nm EOT</h3>
                <p>Every high-$\kappa$ gate stack naturally includes an unavoidable interfacial silicon oxide layer ($\text{SiO}_x \approx 0.8\ \text{nm}$, $\kappa = 3.9$) that forms between the silicon channel and $\text{HfO}_2$. Because $\text{SiO}_x$ has a low $\kappa$, it consumes $0.8\ \text{nm}$ of the total EOT budget!</p>
                <p>To scale EOT below $0.6\ \text{nm}$, foundries developed <strong>Remote Oxygen Scavenging</strong>: an ultra-thin reactive metal layer (such as metallic titanium $\text{Ti}$ or aluminum $\text{Al}$) is capped over the gate. During thermal soak, the metal has higher thermodynamic affinity for oxygen than silicon ($\Delta G_f(\text{TiO}_2) \ll \Delta G_f(\text{SiO}_2)$), sucking oxygen atoms out of the interfacial layer and shrinking $\text{SiO}_x$ down to $0.3\ \text{nm}$!</p>
                <ul>
                    <li><strong>Oxygen Getter Metal:</strong> Reactive metal cap with high oxidation Gibbs free energy.</li><li><strong>Sub-0.5nm EOT Scaling:</strong> Reduces interfacial oxide thickness from $0.8\ \text{nm}$ down to $0.3\ \text{nm}$.</li><li><strong>Mobility Trade-Off:</strong> Thinning $\text{SiO}_x$ below $0.4\ \text{nm}$ increases channel carrier scattering off high-$\kappa$ optical phonons.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Oxygen Scavenging}: \text{Ti (getter)} + \text{SiO}_2\ (\text{interface}) \xrightarrow{\Delta T} \text{TiO}_x + \text{Si} \implies \text{EOT} \le 0.5\ \text{nm}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Gate Lab 5</div>
            <div class="lab-title">Sub-0.5nm EOT & Work-Function Dipole Tuning Lab</div>
            <div class="lab-subtitle">Tune oxygen scavenging getter thickness, lanthanum/aluminum dipole dose, and interfacial SiO2 thickness to optimize total EOT, work function, and electron mobility.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ti Getter Scavenge Time (s)</span><span class="ctrl-val" id="gte5_scav_val">20 s</span></div>
                    <input type="range" class="ctrl-slider" id="gte5_scav" min="0" max="40" step="5" value="20" oninput="document.getElementById('gte5_scav_val').innerText = this.value + ' s'; updateLab_gateengineering_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dipole Species</span><span class="ctrl-val" id="gte5_dipole_val">2 (1=None, 2=La2O3 nFET, 3=Al2O3 pFET)</span></div>
                    <input type="range" class="ctrl-slider" id="gte5_dipole" min="1" max="3" step="1" value="2" oninput="document.getElementById('gte5_dipole_val').innerText = this.value + ' (1=None, 2=La2O3 nFET, 3=Al2O3 pFET)'; updateLab_gateengineering_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>HfO2 Thickness (nm)</span><span class="ctrl-val" id="gte5_thf_val">1.6 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gte5_thf" min="1.2" max="2.4" step="0.2" value="1.6" oninput="document.getElementById('gte5_thf_val').innerText = this.value + ' nm'; updateLab_gateengineering_5();">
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
                <div class="ro-label">Total Effective EOT</div>
                <div class="ro-val" id="gte5_eot">0.58 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Effective Work Function</div>
                <div class="ro-val" id="gte5_wf">4.12 eV (Band-Edge nFET)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Electron Mobility $\mu_{eff}$</div>
                <div class="ro-val" id="gte5_mob">285 cm²/V·s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Gate Stack Integrity</div>
                <div class="ro-val" id="gte5_status">Sub-0.6nm EOT Mastered</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Assessment</div>
            <div class="quiz-title">Level 5 Assessment: Dipoles & Remote Scavenging</div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l5_q1">
            <div class="quiz-q-text">What are the target Effective Work Function (Phi_eff) values required for high-performance band-edge NMOS and PMOS transistors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l5_q1', 0)">A) Phi_eff ≈ 4.1 eV for NMOS (silicon conduction band edge) and Phi_eff ≈ 5.1 eV for PMOS (silicon valence band edge)</button>                <button class="quiz-option" onclick="checkQuiz('gte_l5_q1', 1)">B) Exactly 0.0 eV for both transistors</button>                <button class="quiz-option" onclick="checkQuiz('gte_l5_q1', 2)">C) 100 eV for NMOS and 200 eV for PMOS</button>                <button class="quiz-option" onclick="checkQuiz('gte_l5_q1', 3)">D) Work function does not affect transistor switching</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l5_q2">
            <div class="quiz-q-text">How does an ultra-thin Lanthanum Oxide (La2O3) layer modulate the effective work function of an nFET gate stack?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l5_q2', 0)">A) La atoms diffuse to the SiO2/HfO2 interface and form electric dipole bonds that shift the electrostatic potential, moving Phi_eff negative by up to 350 meV towards the conduction band</button>                <button class="quiz-option" onclick="checkQuiz('gte_l5_q2', 1)">B) Lanthanum emits electrons through radioactive decay</button>                <button class="quiz-option" onclick="checkQuiz('gte_l5_q2', 2)">C) Lanthanum turns the gate into a permanent magnet</button>                <button class="quiz-option" onclick="checkQuiz('gte_l5_q2', 3)">D) It freezes the gate to superconducting temperatures</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l5_q3">
            <div class="quiz-q-text">What chemical driving force drives 'Remote Interfacial Oxygen Scavenging' to achieve sub-0.5nm EOT gate stacks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l5_q3', 0)">A) The reactive metal cap (e.g. Ti or Al) has a higher thermodynamic affinity (more negative Gibbs free energy of oxidation) for oxygen than silicon, sucking oxygen out of the interfacial SiO2 layer</button>                <button class="quiz-option" onclick="checkQuiz('gte_l5_q3', 1)">B) High gas pressure pushes oxygen into the cleanroom exhaust</button>                <button class="quiz-option" onclick="checkQuiz('gte_l5_q3', 2)">C) Oxygen atoms are frightened by ultraviolet light</button>                <button class="quiz-option" onclick="checkQuiz('gte_l5_q3', 3)">D) The cleanroom vacuum sucks oxygen out of the wafer</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of Work-Function & Dipole Engineering</h4>
            <p>Conferred for mastering band-edge effective work-function physics, interfacial dipole potential modulation, and sub-0.5nm EOT remote oxygen scavenging kinetics.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgte5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: DIELECTRIC RELIABILITY, BTI AGING & DEFECT THERMODYNAMICS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral</div>
            <div class="level-title">Dielectric Reliability, BTI Aging & Defect Thermodynamics</div>
            <div class="level-subtitle">Pioneer atomic defect generation in hafnium dioxide, Bias Temperature Instability (BTI) recovery kinetics, and Time-Dependent Dielectric Breakdown (TDDB).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Bias Temperature Instability (BTI): PBTI and NBTI</h3>
                <p>Under high electrical field and elevated temperature ($85\text{–}125^\circ\text{C}$) over years of operation, gate dielectrics degrade through <strong>Bias Temperature Instability (BTI)</strong>. pMOSFETs suffer from Negative BTI (NBTI), while nMOSFETs with high-$\kappa$ dielectrics suffer from Positive BTI (PBTI).</p>
                <p>In PBTI, conduction electrons from the channel are captured by pre-existing oxygen vacancy defects ($V_O^{2+}$) in the $\text{HfO}_2$ layer. In NBTI, inversion holes break passivated silicon-hydrogen ($Si-H$) bonds at the interfacial oxide, generating interface traps ($N_{it}$) and shifting threshold voltage $V_{\text{TH}}$ positive over time.</p>
                <ul>
                    <li><strong>Oxygen Vacancy Trapping (PBTI):</strong> Fast electron capture and emission into hafnium defect states.</li><li><strong>Reaction-Diffusion Model (NBTI):</strong> Hydrogen depassivation at $Si/SiO_x$ interface creates permanent and recoverable traps.</li><li><strong>$V_{\text{TH}}$ Drift Over Lifetime:</strong> Threshold voltage can shift by $30\text{–}60\ \text{mV}$ over 10 years, slowing clock frequencies.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_{\text{TH}}(t) = A \cdot \exp\left(\frac{\gamma \mathcal{E}_{\text{ox}}}{k_B T}\right) \cdot t^n \quad\text{(Power-law exponent } n \approx 0.15\text{–}0.25\text{)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Time-Dependent Dielectric Breakdown (TDDB)</h3>
                <p>Gate dielectrics do not fail gradually—they ultimately suffer catastrophic electrical failure called <strong>Time-Dependent Dielectric Breakdown (TDDB)</strong>.</p>
                <p>As energetic tunneling electrons pass through the dielectric, they break atomic bonds, creating neutral electron traps. When the density of generated traps reaches a critical percolation threshold, a continuous conducting filament forms across the dielectric. Current surges through the filament, causing local Joule melting and permanent short-circuit failure (Hard Breakdown).</p>
                <ul>
                    <li><strong>Percolation Model of Breakdown:</strong> Traps accumulate randomly like raindrops until a continuous path spans the film.</li><li><strong>Weibull Defect Statistics:</strong> Cumulative failure follows Weibull distribution: $F(t) = 1 - \exp\left(-\left(\frac{t}{\eta}\right)^\beta\right)$.</li><li><strong>Thickness Scaling Penalty:</strong> Thinner dielectrics require fewer traps to form a percolation path, lowering the Weibull slope $\beta$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{trap, crit}} \approx \left(\frac{t_{\text{phys}}}{a_0}\right)^3 \cdot P_{\text{perc}} \implies t_{\text{BD}} \propto \exp\left(-\gamma \mathcal{E}_{\text{ox}}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Atomic Oxygen Vacancy Thermodynamics & Passivation</h3>
                <p>The fundamental root cause of high-$\kappa$ dielectric instability is the <strong>Oxygen Vacancy ($V_O$)</strong> in monoclinic and orthorhombic $\text{HfO}_2$. Oxygen vacancies exist in five distinct charge states: $V_O^{2+}, V_O^+, V_O^0, V_O^-, V_O^{2-}$.</p>
                <p>The doubly positive vacancy ($V_O^{2+}$) introduces an unoccupied energy state inside the silicon bandgap that acts as an electron trap. Foundries passivate vacancies using <strong>Fluorine and Nitrogen Plasma Treatments</strong>: fluorine atoms terminate dangling hafnium bonds, shifting defect states into the conduction band and boosting 10-year TDDB lifetime by $100\times$!</p>
                <ul>
                    <li><strong>Fluorine Passivation:</strong> Strongly electronegative fluorine fills oxygen vacancies, lowering formation energy.</li><li><strong>Nitrogen Incorporation:</strong> Nitridation ($\text{HfSiON}$) increases crystallization temperature, preventing grain boundary leakage.</li><li><strong>10-Year Operating Lifetime:</strong> Certified reliability under fab standard test condition ($125^\circ\text{C}$ at $1.1 \times V_{DD}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Vacancy Passivation}: V_O^{2+} + 2\text{F}^- \longrightarrow \text{Hf-F Complex} \quad\implies\quad \text{Trap State Shifted Out of Bandgap}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Gate Lab 6</div>
            <div class="lab-title">TDDB Lifetime & BTI Degradation Reliability Engine</div>
            <div class="lab-subtitle">Simulate gate electric field, operating junction temperature, and fluorine passivation to compute 10-year BTI threshold voltage drift and Time-Dependent Dielectric Breakdown.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Electric Field (MV/cm)</span><span class="ctrl-val" id="gte6_field_val">4.5 MV/cm</span></div>
                    <input type="range" class="ctrl-slider" id="gte6_field" min="3.0" max="7.0" step="0.5" value="4.5" oninput="document.getElementById('gte6_field_val').innerText = this.value + ' MV/cm'; updateLab_gateengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Temp (°C)</span><span class="ctrl-val" id="gte6_temp_val">85 °C</span></div>
                    <input type="range" class="ctrl-slider" id="gte6_temp" min="25" max="125" step="25" value="85" oninput="document.getElementById('gte6_temp_val').innerText = this.value + ' °C'; updateLab_gateengineering_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fluorine Treatment</span><span class="ctrl-val" id="gte6_pass_val">2 (1=Standard Unpassivated, 2=Fluorine Passivated)</span></div>
                    <input type="range" class="ctrl-slider" id="gte6_pass" min="1" max="2" step="1" value="2" oninput="document.getElementById('gte6_pass_val').innerText = this.value + ' (1=Standard Unpassivated, 2=Fluorine Passivated)'; updateLab_gateengineering_6();">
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
                <div class="ro-label">10-Yr BTI Shift $\Delta V_{TH}$</div>
                <div class="ro-val" id="gte6_dvth">+28 mV</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Time-to-Breakdown (TDDB)</div>
                <div class="ro-val" id="gte6_ttdb">18.5 Years</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Weibull Failure Rate</div>
                <div class="ro-val" id="gte6_weibull">< 10 FIT (Excellent)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">10-Year Reliability</div>
                <div class="ro-val" id="gte6_status">Pass (Full 10-Yr Warranty)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Assessment</div>
            <div class="quiz-title">Level 6 Assessment: Dielectric Reliability & Defect Physics</div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l6_q1">
            <div class="quiz-q-text">What is the physical percolation model of Time-Dependent Dielectric Breakdown (TDDB)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l6_q1', 0)">A) Traps generated by tunneling electrons accumulate randomly in the dielectric until a continuous conductive percolation path bridges from gate to channel, causing sudden catastrophic hard breakdown</button>                <button class="quiz-option" onclick="checkQuiz('gte_l6_q1', 1)">B) The dielectric evaporates into water vapor after 100 hours</button>                <button class="quiz-option" onclick="checkQuiz('gte_l6_q1', 2)">C) The silicon crystal rotates 90 degrees inside the package</button>                <button class="quiz-option" onclick="checkQuiz('gte_l6_q1', 3)">D) The gate dielectric transforms into superconducting lead</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l6_q2">
            <div class="quiz-q-text">What atomic defect in Hafnium Dioxide (HfO2) is the primary driver of electron trapping and Positive Bias Temperature Instability (PBTI)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l6_q2', 0)">A) Oxygen vacancies (especially the doubly positively charged state V_O^2+)</button>                <button class="quiz-option" onclick="checkQuiz('gte_l6_q2', 1)">B) Extraterrestrial dust particles</button>                <button class="quiz-option" onclick="checkQuiz('gte_l6_q2', 2)">C) Gold atoms diffused from jewelry</button>                <button class="quiz-option" onclick="checkQuiz('gte_l6_q2', 3)">D) Carbon dioxide bubbles trapped in the crystal</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l6_q3">
            <div class="quiz-q-text">Why does post-deposition fluorine plasma treatment dramatically improve high-kappa gate dielectric reliability?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l6_q3', 0)">A) Highly electronegative fluorine atoms bond to dangling hafnium bonds and passivate oxygen vacancies, pushing defect states out of the silicon bandgap</button>                <button class="quiz-option" onclick="checkQuiz('gte_l6_q3', 1)">B) Fluorine cools the chip with chemical refrigeration</button>                <button class="quiz-option" onclick="checkQuiz('gte_l6_q3', 2)">C) Fluorine makes the dielectric flexible like rubber</button>                <button class="quiz-option" onclick="checkQuiz('gte_l6_q3', 3)">D) Fluorine turns the transistor transparent to infrared lasers</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of Dielectric Physics & Reliability</h4>
            <p>Conferred for pioneering doctoral research in atomic oxygen vacancy thermodynamics, BTI degradation recovery kinetics, and percolation modeling of Time-Dependent Dielectric Breakdown.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgte6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: 2D VAN DER WAALS GATE DIELECTRICS & FERROELECTRIC FEFETS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Post-Doctoral / Fellow</div>
            <div class="level-title">2D van der Waals Gate Dielectrics & Ferroelectric FeFETs</div>
            <div class="level-subtitle">Architect the ultimate frontier of gate engineering: 2D crystalline insulators, ferroelectric negative capacitance (NC-FET), and sub-Boltzmann steep-slope switching.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>2D Crystalline van der Waals Dielectrics</h3>
                <p>Even the highest quality atomic-layer-deposited $\text{HfO}_2$ is amorphous or polycrystalline, with dangling bonds and trapped charges that scatter carriers. The ultimate dielectric frontier is <strong>2D van der Waals Crystalline Insulators</strong>.</p>
                <p>Materials like <strong>Hexagonal Boron Nitride ($h\text{-BN}$, $\kappa \approx 4\text{–}5$)</strong> and bismuth selenite ($\text{Bi}_2\text{SeO}_5$, $\kappa \approx 16$) provide atomically flat, atomically abrupt crystalline interfaces completely free of dangling bonds, enabling room-temperature carrier mobility in 2D channels to approach theoretical phonon limits ($&gt; 1000\ \text{cm}^2/\text{V}\cdot\text{s}$).</p>
                <ul>
                    <li><strong>Dangling-Bond-Free Interface:</strong> Pure van der Waals bonding eliminates interface trap states ($D_{it} &lt; 10^{10}\ \text{cm}^{-2}\cdot\text{eV}^{-1}$).</li><li><strong>Atomically Uniform Thickness:</strong> Monolayer precision eliminates interface roughness scattering.</li><li><strong>Sub-0.3nm EOT Horizon:</strong> Ultrathin 2D fluorides and selenites achieve sub-half-nanometer equivalent thickness.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{van der Waals Interface}: D_{it} \le 10^{10}\ \text{cm}^{-2}\cdot\text{eV}^{-1} \implies \mu_{\text{channel}} \to \mu_{\text{phonon, limit}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Ferroelectric Hf0.5Zr0.5O2 & FeFET Memory</h3>
                <p>In 2011, researchers discovered that doping hafnium oxide with 50% zirconium ($\text{Hf}_{0.5}\text{Zr}_{0.5}\text{O}_2$, HZO) stabilizes an <strong>Orthorhombic Non-Centrosymmetric Crystal Phase ($Pca2_1$)</strong> that exhibits robust ferroelectricity!</p>
                <p>In a <strong>Ferroelectric FET (FeFET)</strong>, spontaneous electrical polarization ($P_r \approx 15\text{–}25\ \mu\text{C/cm}^2$) can be switched between two stable states by a gate voltage pulse. The remanent polarization retains its state for over 10 years without power, transforming every single transistor into an ultra-fast non-volatile memory bit!</p>
                <ul>
                    <li><strong>Non-Volatile Gate Memory:</strong> High remanent polarization ($P_r$) creates a non-volatile threshold voltage memory window ($\Delta V_{\text{TH}} \ge 1.0\ \text{V}$).</li><li><strong>Sub-10 Nanosecond Switching:</strong> Swaps data faster than flash memory by $1,000\times$ with $10^{12}$ write endurance.</li><li><strong>Embedded Compute-in-Memory (CiM):</strong> Eliminates the von Neumann memory bottleneck for deep neural network matrix multiply-accumulate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_{\text{TH, FeFET}} = 2 \cdot E_c \cdot t_{\text{ferro}} = \frac{2 P_r}{C_{\text{ox}}} \approx 1.0\text{–}1.5\ \text{V}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Negative Capacitance & Sub-Boltzmann Steep-Slope Switching</h3>
                <p>Classical thermodynamics dictates that the subthreshold swing of a transistor at room temperature cannot be steeper than the thermal Boltzmann limit: $SS \ge 2.3 \frac{k_B T}{q} \approx 60\ \text{mV/dec}$.</p>
                <p>In 2008, Supriyo Datta and Sayeef Salahuddin proved that a ferroelectric material operating near its phase transition exhibits <strong>Negative Capacitance ($C_{\text{FE}} &lt; 0$)</strong>. Pairing a ferroelectric layer in series with a positive dielectric amplifies internal surface potential ($\frac{\partial \psi_s}{\partial V_G} &gt; 1.0$), breaking the Boltzmann limit to achieve sub-40 mV/dec steep-slope switching!</p>
                <ul>
                    <li><strong>Internal Voltage Amplification:</strong> $A_V = \frac{\partial \psi_s}{\partial V_G} = \frac{|C_{\text{FE}}|}{|C_{\text{FE}}| - C_{\text{MOS}}} &gt; 1.0$.</li><li><strong>Sub-Boltzmann Subthreshold Swing:</strong> $SS &lt; 60\ \text{mV/dec}$ at $300\ \text{K}$, enabling supply voltages below $V_{DD} &lt; 0.3\ \text{V}$.</li><li><strong>Zero Hysteresis Operation:</strong> Precise capacitance matching ($|C_{\text{FE}}| &gt; C_{\text{MOS}}$) delivers pure non-hysteretic steep-slope logic.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$SS = 2.3 \frac{k_B T}{q} \left(1 + \frac{C_{\text{MOS}}}{C_{\text{FE}}}\right) \xrightarrow{C_{\text{FE}} < 0} SS < 60\ \text{mV/dec at } 300\text{K}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Gate Lab 7</div>
            <div class="lab-title">Ferroelectric FeFET & Negative Capacitance Modeler</div>
            <div class="lab-subtitle">Simulate ferroelectric HZO remanent polarization P_r, coercive electric field E_c, and capacitance matching to evaluate non-volatile memory window and sub-Boltzmann steep-slope switching.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Mode</span><span class="ctrl-val" id="gte7_mode_val">1 (1=FeFET Memory, 2=Negative Capacitance Logic)</span></div>
                    <input type="range" class="ctrl-slider" id="gte7_mode" min="1" max="2" step="1" value="1" oninput="document.getElementById('gte7_mode_val').innerText = this.value + ' (1=FeFET Memory, 2=Negative Capacitance Logic)'; updateLab_gateengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>HZO Film Thickness (nm)</span><span class="ctrl-val" id="gte7_thzo_val">6.0 nm</span></div>
                    <input type="range" class="ctrl-slider" id="gte7_thzo" min="3.0" max="10.0" step="1.0" value="6.0" oninput="document.getElementById('gte7_thzo_val').innerText = this.value + ' nm'; updateLab_gateengineering_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Remanent Polarization $P_r$</span><span class="ctrl-val" id="gte7_pr_val">20 µC/cm²</span></div>
                    <input type="range" class="ctrl-slider" id="gte7_pr" min="10" max="30" step="2" value="20" oninput="document.getElementById('gte7_pr_val').innerText = this.value + ' µC/cm²'; updateLab_gateengineering_7();">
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
                <div class="ro-label">Memory Window $\Delta V_T$</div>
                <div class="ro-val" id="gte7_mw">1.24 V</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Subthreshold Swing $SS$</div>
                <div class="ro-val" id="gte7_ss">48 mV/dec (Sub-Boltzmann!)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">10-Year Data Retention</div>
                <div class="ro-val" id="gte7_ret">Pass (>10 Years at 85°C)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Quantum Gate Paradigm</div>
                <div class="ro-val" id="gte7_verdict">Ferroelectric FeFET Mastered</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Assessment</div>
            <div class="quiz-title">Level 7 Assessment: 2D Dielectrics & Ferroelectrics</div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l7_q1">
            <div class="quiz-q-text">What crystal phase must be stabilized in Hafnium-Zirconium Oxide (Hf0.5Zr0.5O2) to produce ferroelectric polarization in FeFET devices?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l7_q1', 0)">A) The orthorhombic non-centrosymmetric Pca2_1 phase</button>                <button class="quiz-option" onclick="checkQuiz('gte_l7_q1', 1)">B) The monoclinic amorphous glass phase</button>                <button class="quiz-option" onclick="checkQuiz('gte_l7_q1', 2)">C) The liquid metallic phase</button>                <button class="quiz-option" onclick="checkQuiz('gte_l7_q1', 3)">D) The hexagonal graphite phase</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l7_q2">
            <div class="quiz-q-text">How does Negative Capacitance (NC-FET) enable a transistor to overcome the fundamental thermodynamic Boltzmann subthreshold swing limit of 60 mV/dec at room temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l7_q2', 0)">A) A ferroelectric layer operating near its phase transition provides negative differential capacitance (C_FE &lt; 0), amplifying internal surface potential (dPsi_s / dV_G &gt; 1.0)</button>                <button class="quiz-option" onclick="checkQuiz('gte_l7_q2', 1)">B) It cools the transistor to absolute zero during switching</button>                <button class="quiz-option" onclick="checkQuiz('gte_l7_q2', 2)">C) It replaces conduction electrons with magnetic monopoles</button>                <button class="quiz-option" onclick="checkQuiz('gte_l7_q2', 3)">D) It operates without gate voltage</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-gte_l7_q3">
            <div class="quiz-q-text">What is the primary advantage of 2D crystalline van der Waals insulators (like hexagonal Boron Nitride, h-BN) over amorphous high-kappa dielectrics for post-silicon 2D transistors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('gte_l7_q3', 0)">A) They provide an atomically smooth, dangling-bond-free interface that eliminates interface charge traps and suppresses surface roughness scattering</button>                <button class="quiz-option" onclick="checkQuiz('gte_l7_q3', 1)">B) They conduct high-voltage DC power across the chip</button>                <button class="quiz-option" onclick="checkQuiz('gte_l7_q3', 2)">C) They are completely transparent to X-rays</button>                <button class="quiz-option" onclick="checkQuiz('gte_l7_q3', 3)">D) They turn 2D transistors into solar panels</button>
            </div>
            <div class="quiz-explanation" id="exp-gte_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished Gate Dielectric & Work-Function Fellow</h4>
            <p>Conferred for lifetime mastery across 70 years of gate electrostatics: from aluminum gates and self-aligned polysilicon to High-κ Metal Gate (HKMG), Replacement Metal Gate, sub-0.5nm EOT remote scavenging, and ferroelectric negative capacitance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsgte7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Gate Dielectric & Work-Function Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-GTE-L1-00000000-VERIFIED</div>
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
    "gte_l1_q1": {
        "correct": 0,
        "exp": "Correct! The gate dielectric is an insulator that separates the conductive gate electrode from the silicon channel, providing electrostatic field control with virtually zero direct current leakage."
    },
    "gte_l1_q2": {
        "correct": 0,
        "exp": "Correct! Below 1.5nm (about 5 atoms thick), the quantum mechanical wave function of electrons penetrates completely through the SiO2 barrier, causing massive exponential direct tunneling gate leakage."
    },
    "gte_l1_q3": {
        "correct": 0,
        "exp": "Correct! Gate capacitance is C_ox = epsilon / t_ox. Making the dielectric thinner brings the gate closer to the channel, increasing capacitance and giving the gate stronger control over channel electrons."
    },
    "gte_l2_q1": {
        "correct": 0,
        "exp": "Correct! Because polysilicon withstands high temperatures without melting, it can be deposited and patterned before source/drain ion implantation. The gate blocks dopants, automatically creating self-aligned junctions with zero overlap error."
    },
    "gte_l2_q2": {
        "correct": 0,
        "exp": "Correct! Polysilicon is a semiconductor, not an ideal metal. Under gate bias, mobile carriers are depleted across a thin layer (~0.5nm) at the interface, acting as a parasitic capacitor in series with the oxide and degrading drive current."
    },
    "gte_l2_q3": {
        "correct": 0,
        "exp": "Correct! Because the depletion layer in polysilicon adds a series capacitance 1/C_poly, the effective electrical oxide thickness increases by W_poly * (3.9 / 11.7), penalizing gate electrostatic control."
    },
    "gte_l3_q1": {
        "correct": 0,
        "exp": "Correct! EOT = t_phys * (3.9 / kappa). Rearranging: t_phys = EOT * (kappa / 3.9) = 1.0 nm * (22 / 3.9) \u2248 5.64 nm."
    },
    "gte_l3_q2": {
        "correct": 0,
        "exp": "Correct! Tunneling probability depends exponentially on physical barrier thickness (t_phys). Because high-kappa allows the physical barrier to be 5-6nm thick while keeping EOT at 1nm, quantum tunneling is virtually extinguished."
    },
    "gte_l3_q3": {
        "correct": 0,
        "exp": "Correct! While TiO2 has an even higher dielectric constant (~80), its bandgap is narrow (3.0 eV) with zero conduction band offset, causing massive leakage. HfO2 provides the ideal balance of high permittivity, large band offsets, and thermodynamic stability with silicon."
    },
    "gte_l4_q1": {
        "correct": 0,
        "exp": "Correct! At the poly/HfO2 interface, oxygen vacancies and silicon-metal bonds create a high density of interface states that pin the Fermi level near mid-gap (~4.5 eV), preventing proper low-threshold voltage switching."
    },
    "gte_l4_q2": {
        "correct": 0,
        "exp": "Correct! High-temperature source/drain anneals (>1000\u00b0C) degrade metal gate work functions and damage high-k interfaces. RMG uses a sacrificial dummy gate during the high-heat steps, and deposits pristine HKMG stacks at low temperatures afterward."
    },
    "gte_l4_q3": {
        "correct": 0,
        "exp": "Correct! The dummy gate serves as a sacrificial placeholder that shapes the sidewall spacers and self-aligns the source/drain implants during the 1050\u00b0C anneal. It is then selectively etched out, leaving an open cavity for the real HKMG stack."
    },
    "gte_l5_q1": {
        "correct": 0,
        "exp": "Correct! To achieve low, symmetrical threshold voltages (|V_TH| \u2248 0.2-0.3V) without excessive channel doping, the gate work function must align near the conduction band edge for NMOS (~4.1 eV) and valence band edge for PMOS (~5.1 eV)."
    },
    "gte_l5_q2": {
        "correct": 0,
        "exp": "Correct! Lanthanum incorporates into the high-k/interfacial oxide interface, setting up microscopic electric dipole moments that shift the flatband voltage and effective work function negative, perfectly tuning the nFET threshold voltage."
    },
    "gte_l5_q3": {
        "correct": 0,
        "exp": "Correct! Reactive getter metals like Ti have a more negative free energy of oxide formation than SiO2. During thermal anneal, the getter extracts oxygen from the interfacial SiO2 through the HfO2 layer, thinning the low-k interface down to ~0.3nm."
    },
    "gte_l6_q1": {
        "correct": 0,
        "exp": "Correct! Under electrical stress, energetic tunneling carriers create defect traps. Once trap density reaches a critical mathematical percolation threshold, a continuous conducting chain connects gate to substrate, triggering localized runaway Joule heating and hard dielectric breakdown."
    },
    "gte_l6_q2": {
        "correct": 0,
        "exp": "Correct! Oxygen vacancies in HfO2, particularly the V_O^2+ charge state, introduce energy levels within the silicon bandgap that readily trap conduction electrons from the channel, causing threshold voltage drift over time."
    },
    "gte_l6_q3": {
        "correct": 0,
        "exp": "Correct! Fluorine atoms have strong chemical affinity for hafnium. They occupy oxygen vacancies, forming strong Hf-F bonds that shift vacancy-associated defect states out of the silicon bandgap into the conduction band, eliminating active electron traps."
    },
    "gte_l7_q1": {
        "correct": 0,
        "exp": "Correct! While standard HfO2 naturally crystallizes into the centrosymmetric monoclinic phase (which is non-ferroelectric), adding 50% Zr and thermal capping stress stabilizes the non-centrosymmetric orthorhombic Pca2_1 phase, which exhibits robust ferroelectricity."
    },
    "gte_l7_q2": {
        "correct": 0,
        "exp": "Correct! When a ferroelectric capacitor is stabilized in its negative capacitance regime in series with a standard MOS dielectric, the internal capacitive divider ratio amplifies surface potential faster than the applied gate voltage, breaking the 60 mV/dec thermal limit."
    },
    "gte_l7_q3": {
        "correct": 0,
        "exp": "Correct! Amorphous high-k oxides have surface dangling bonds and charged vacancy traps that scatter carriers in 2D channels. 2D van der Waals dielectrics like h-BN are atomically flat and chemically self-passivated with zero dangling bonds, preserving ideal channel mobility."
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
        "title": "Gate Engineering Apprentice",
        "sub": "Level 1 Mastery Badge",
        "desc": "Conferred for mastering the foundational physics of gate electrostatic steering, dielectric insulation mechanics, and quantum mechanical tunneling limits."
    },
    "2": {
        "title": "Polysilicon Gate Process Specialist",
        "sub": "Level 2 Mastery Badge",
        "desc": "Conferred for demonstrating competence in self-aligned silicon gate technology, aluminum eutectic metallurgy limits, and poly-depletion series capacitance modeling."
    },
    "3": {
        "title": "High-\u03ba Dielectric Physicist",
        "sub": "Level 3 Mastery Badge",
        "desc": "Conferred for mastering Equivalent Oxide Thickness (EOT) mathematical formalisms, physical barrier quantum tunneling suppression, and Hafnium Dioxide material thermodynamics."
    },
    "4": {
        "title": "HKMG & Replacement Metal Gate Engineer",
        "sub": "Level 4 Mastery Badge",
        "desc": "Conferred for rigorous derivation of Fermi-level pinning mechanics, Gate-First thermal budget limitations, and atomic-scale Replacement Metal Gate (RMG) fabrication sequencing."
    },
    "5": {
        "title": "Master of Work-Function & Dipole Engineering",
        "sub": "Level 5 Mastery Badge",
        "desc": "Conferred for mastering band-edge effective work-function physics, interfacial dipole potential modulation, and sub-0.5nm EOT remote oxygen scavenging kinetics."
    },
    "6": {
        "title": "Doctor of Dielectric Physics & Reliability",
        "sub": "Level 6 Mastery Badge",
        "desc": "Conferred for pioneering doctoral research in atomic oxygen vacancy thermodynamics, BTI degradation recovery kinetics, and percolation modeling of Time-Dependent Dielectric Breakdown."
    },
    "7": {
        "title": "Distinguished Gate Dielectric & Work-Function Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime mastery across 70 years of gate electrostatics: from aluminum gates and self-aligned polysilicon to High-\u03ba Metal Gate (HKMG), Replacement Metal Gate, sub-0.5nm EOT remote scavenging, and ferroelectric negative capacitance."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsgte' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-GTE-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_gateengineering_1() {

                    var tox = parseFloat(document.getElementById('gte1_tox').value);
                    var vg = parseFloat(document.getElementById('gte1_vg').value);
                    // Cox = eps_ox / tox (eps_ox = 3.9 * 8.854e-14 F/cm = 3.45e-13 F/cm = 34.5 aF/nm)
                    var cox = (34.5 / tox).toFixed(1);
                    // Tunneling leakage: Jg ~ J0 * exp(-alpha * tox)
                    // At 1.2 nm, Jg ~ 10 A/cm^2; at 2.0 nm, Jg ~ 1e-3 A/cm^2
                    var jg = 1e5 * Math.exp(-6.8 * tox) * (vg / 0.8);
                    var leak_str = "";
                    if (jg >= 1.0) {
                        leak_str = jg.toFixed(1) + " A/cm² (MASSIVE)";
                    } else if (jg >= 1e-3) {
                        leak_str = (jg * 1e3).toFixed(1) + " mA/cm²";
                    } else {
                        leak_str = (jg * 1e6).toFixed(1) + " µA/cm² (Negligible)";
                    }
                    var status = tox < 1.3 ? "Severe Quantum Tunneling! (Thermal Runaway)" : (tox < 2.0 ? "Moderate Leakage (Standby Power Drain)" : "Safe Classical Insulation");
                    document.getElementById('gte1_cap').innerText = cox + " fF/µm²";
                    document.getElementById('gte1_leak').innerText = leak_str;
                    document.getElementById('gte1_status').innerText = status;
                    
}
function updateLab_gateengineering_2() {

                    var npoly = parseFloat(document.getElementById('gte2_npoly').value) * 1e20;
                    var tox = parseFloat(document.getElementById('gte2_tox').value);
                    var vov = parseFloat(document.getElementById('gte2_vg').value);
                    // Wpoly approx: sqrt( 2 * eps_si * psi / (q * npoly) )
                    // psi ~ 0.15 V band bending in poly
                    var eps_si = 11.7 * 8.854e-14;
                    var q = 1.602e-19;
                    var psi = 0.12 * (vov / 0.8);
                    var wpoly_cm = Math.sqrt((2 * eps_si * psi) / (q * npoly));
                    var wpoly_nm = (wpoly_cm * 1e7).toFixed(2);
                    var deot = (parseFloat(wpoly_nm) * (3.9 / 11.7)).toFixed(2);
                    var loss_pct = Math.round((parseFloat(deot) / (tox + parseFloat(deot))) * 100);
                    document.getElementById('gte2_wpoly').innerText = wpoly_nm + " nm";
                    document.getElementById('gte2_deot').innerText = "+" + deot + " nm EOT";
                    document.getElementById('gte2_loss').innerText = "-" + loss_pct + "% Inversion Loss";
                    document.getElementById('gte2_remedy').innerText = "Mandatory Transition to Metal Gate (HKMG)";
                    
}
function updateLab_gateengineering_3() {

                    var m = parseInt(document.getElementById('gte3_mat').value);
                    var eot = parseFloat(document.getElementById('gte3_eot').value);
                    var vg = parseFloat(document.getElementById('gte3_vgate').value);
                    var kappa = 3.9;
                    var name = "SiO2";
                    var phil = 3.15; // eV barrier
                    if (m === 1) { kappa = 3.9; name = "SiO2"; phil = 3.15; }
                    else if (m === 2) { kappa = 7.5; name = "Si3N4"; phil = 2.0; }
                    else if (m === 3) { kappa = 9.0; name = "Al2O3"; phil = 2.8; }
                    else { kappa = 22.0; name = "HfO2"; phil = 1.4; }
                    // Physical thickness: tphys = eot * (kappa / 3.9)
                    var tphys = (eot * (kappa / 3.9)).toFixed(2);
                    // Tunneling current: Jg ~ J0 * exp(-alpha * tphys * sqrt(phil))
                    var j_sio2 = 1e4 * Math.exp(-6.8 * eot); // A/cm^2
                    var j_highk = 1e4 * Math.exp(-5.2 * parseFloat(tphys) * Math.sqrt(phil / 3.15));
                    var j_str = "";
                    if (j_highk >= 1.0) j_str = j_highk.toFixed(1) + " A/cm²";
                    else if (j_highk >= 1e-3) j_str = (j_highk * 1e3).toFixed(2) + " mA/cm²";
                    else j_str = (j_highk * 1e6).toFixed(2) + " µA/cm²";
                    var ratio = Math.round(j_sio2 / Math.max(1e-9, j_highk));
                    var ratio_str = ratio > 1 ? ratio.toLocaleString() + " × Lower Leakage" : "Baseline SiO2";
                    document.getElementById('gte3_kappa').innerText = kappa.toFixed(1) + " (" + name + ")";
                    document.getElementById('gte3_tphys').innerText = tphys + " nm";
                    document.getElementById('gte3_jtun').innerText = j_str;
                    document.getElementById('gte3_suppress').innerText = ratio_str;
                    
}
function updateLab_gateengineering_4() {

                    var flow = parseInt(document.getElementById('gte4_flow').value);
                    var T = parseFloat(document.getElementById('gte4_temp').value);
                    var amb = parseInt(document.getElementById('gte4_ambient').value);
                    var wf_drift = 0;
                    var dit = 0;
                    var mob = 0;
                    var verdict = "";
                    if (flow === 1) { // Gate-First
                        var excess_T = Math.max(0, T - 900);
                        wf_drift = Math.round(15 + excess_T * 1.8);
                        dit = (2.5 + excess_T * 0.04).toFixed(1) + " × 10¹²";
                        mob = Math.round(310 - excess_T * 0.7);
                        verdict = "UNSTABLE: Severe Fermi Pinning & Vth Shift (>200 meV!)";
                    } else { // Gate-Last RMG
                        wf_drift = Math.round(10 + (T > 1050 ? 8 : 0));
                        dit = "1.2 × 10¹¹";
                        mob = Math.round(360 - (T > 1050 ? 15 : 0));
                        verdict = "PRISTINE: Low Thermal Budget RMG (<15 meV drift)";
                    }
                    document.getElementById('gte4_wf_shift').innerText = wf_drift + " meV";
                    document.getElementById('gte4_dit').innerText = dit + " cm⁻²·eV⁻¹";
                    document.getElementById('gte4_mobility').innerText = mob + " cm²/V·s";
                    document.getElementById('gte4_verdict').innerText = verdict;
                    
}
function updateLab_gateengineering_5() {

                    var t_scav = parseFloat(document.getElementById('gte5_scav').value);
                    var dip = parseInt(document.getElementById('gte5_dipole').value);
                    var thf = parseFloat(document.getElementById('gte5_thf').value);
                    // Interfacial oxide thinned by scavenging: base 0.8 nm -> down to 0.35 nm
                    var tox_il = Math.max(0.35, 0.80 - (t_scav * 0.015));
                    var eot_hf = thf * (3.9 / 22.0);
                    var eot_tot = (tox_il + eot_hf).toFixed(2);
                    // Work function
                    var wf = 4.55;
                    var wf_name = "Mid-Gap";
                    if (dip === 1) {
                        wf = 4.55; wf_name = "Mid-Gap (Unshifted)";
                    } else if (dip === 2) {
                        wf = 4.12; wf_name = "Band-Edge nFET (La Dipole)";
                    } else {
                        wf = 5.12; wf_name = "Band-Edge pFET (Al Dipole)";
                    }
                    // Mobility drops if tox_il < 0.5 nm due to soft phonon scattering
                    var mob = Math.round(320 * Math.min(1.0, tox_il / 0.70));
                    var status = parseFloat(eot_tot) <= 0.60 ? "Sub-0.6nm EOT Mastered (High Speed)" : "Standard EOT (>0.60 nm)";
                    document.getElementById('gte5_eot').innerText = eot_tot + " nm";
                    document.getElementById('gte5_wf').innerText = wf.toFixed(2) + " eV (" + wf_name + ")";
                    document.getElementById('gte5_mob').innerText = mob + " cm²/V·s";
                    document.getElementById('gte5_status').innerText = status;
                    
}
function updateLab_gateengineering_6() {

                    var E = parseFloat(document.getElementById('gte6_field').value);
                    var T = parseFloat(document.getElementById('gte6_temp').value);
                    var pass = parseInt(document.getElementById('gte6_pass').value);
                    // BTI model approx
                    var pass_factor = pass === 2 ? 0.45 : 1.0;
                    var dvth = Math.round(18.0 * Math.exp(0.4 * (E - 4.0)) * (1 + (T - 25) * 0.015) * pass_factor);
                    // TDDB lifetime: t_BD ~ t0 * exp(-gamma * E) * exp(Ea / kT)
                    var t_years = (120.0 * Math.exp(-0.75 * (E - 4.0)) * Math.exp(-0.02 * (T - 25)) * (pass === 2 ? 3.5 : 1.0)).toFixed(1);
                    var fit = parseFloat(t_years) >= 10.0 ? "< 10 FIT" : (parseFloat(t_years) >= 5.0 ? "85 FIT" : "> 5000 FIT (EARLY DIELECTRIC BREAKDOWN!)");
                    var status = parseFloat(t_years) >= 10.0 && dvth <= 45 ? "Pass (Full 10-Yr Commercial Life)" : "FAIL (Accelerated TDDB / BTI Lifetime Violation)";
                    document.getElementById('gte6_dvth').innerText = "+" + dvth + " mV";
                    document.getElementById('gte6_ttdb').innerText = t_years + " Years";
                    document.getElementById('gte6_weibull').innerText = fit;
                    document.getElementById('gte6_status').innerText = status;
                    
}
function updateLab_gateengineering_7() {

                    var mode = parseInt(document.getElementById('gte7_mode').value);
                    var t = parseFloat(document.getElementById('gte7_thzo').value);
                    var pr = parseFloat(document.getElementById('gte7_pr').value);
                    // Memory window: ~ 2 * Ec * t (Ec ~ 1.2 MV/cm)
                    var ec = 1.1; // MV/cm
                    var mw = ((2 * ec * 1e6 * (t * 1e-7))).toFixed(2);
                    // Subthreshold swing
                    var ss = 0;
                    var mw_disp = "";
                    var ss_disp = "";
                    var verdict = "";
                    if (mode === 1) { // FeFET memory
                        mw_disp = mw + " V (Large Memory Window)";
                        ss_disp = "N/A (Hysteretic Memory)";
                        verdict = "Non-Volatile Compute-in-Memory Bitcell";
                    } else { // Negative Capacitance
                        mw_disp = "0.00 V (Zero Hysteresis)";
                        ss = Math.round(38.0 + (t - 3.0) * 2.5);
                        ss_disp = ss + " mV/dec (SUB-BOLTZMANN!)";
                        verdict = "Steep-Slope NC-FET Logic (VDD < 0.35V)";
                    }
                    document.getElementById('gte7_mw').innerText = mw_disp;
                    document.getElementById('gte7_ss').innerText = ss_disp;
                    document.getElementById('gte7_ret').innerText = "Pass (>10 Years at 85°C)";
                    document.getElementById('gte7_verdict').innerText = verdict;
                    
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
    updateLab_gateengineering_1();
    updateLab_gateengineering_2();
    updateLab_gateengineering_3();
    updateLab_gateengineering_4();
    updateLab_gateengineering_5();
    updateLab_gateengineering_6();
    updateLab_gateengineering_7();
    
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
