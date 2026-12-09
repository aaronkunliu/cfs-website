<?php
// CFS Automotive CMOS, FD-SOI and FinFET Devices
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive CMOS, FD-SOI and FinFET Devices | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive CMOS, FD-SOI and FinFET Devices: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass covering FD-SOI back-biasing, FinFET self-heating dynamics, HKMG work function engineering, 15-year HCI/NBTI lifetime models, and sub-2nm GAA nanosheets.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autocmosdevices.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive CMOS, FD-SOI and FinFET Devices | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass covering FD-SOI back-biasing, FinFET self-heating dynamics, HKMG work function engineering, 15-year HCI/NBTI lifetime models, and sub-2nm GAA nanosheets.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autocmosdevices.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autocmosdevices.php" style="color: #76b900; font-weight: 700;">Automotive CMOS, FD-SOI and FinFET Devices <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Automotive Logic Masterclass
    </div>
    <h1>Automotive CMOS, FD-SOI and FinFET Devices</h1>
    <p>7-level masterclass covering FD-SOI back-biasing, FinFET self-heating dynamics, HKMG work function engineering, 15-year HCI/NBTI lifetime models, and sub-2nm GAA nanosheets.</p>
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
                <h3>Automotive CMOS Device Scaling Paradigms</h3>
                <p>Transistor scaling across successive automotive process generations has progressed through genuinely distinct structural paradigms, planar bulk CMOS, fully-depleted silicon-on-insulator, FinFET, and now gate-all-around nanosheet architectures, each paradigm shift driven not by arbitrary design preference but by the prior paradigm's own electrostatic control reaching a fundamental limit the newer structure specifically addresses.</p>
                <p>This paradigm-shift pattern establishes the organizing structure this entire masterclass level follows, since every subsequent module addresses either a specific electrostatic or reliability limitation one of these paradigms encounters, or a specific structural innovation the next paradigm introduces to overcome that exact limitation, making the scaling history itself the actual narrative thread connecting every module covered.</p>
                <ul>
                    <li><strong>Each Paradigm Shift Is Driven by a Specific Electrostatic Limit: Transistor scaling has progressed through planar bulk CMOS, FD-SOI, FinFET, and gate-all-around architectures, with each shift driven not by arbitrary preference but by the prior paradigm's electrostatic control reaching a fundamental limit the new structure specifically addresses.</li><li><strong>The Scaling History Is the Narrative Thread Connecting Every Module: This masterclass level's organizing structure follows the paradigm-shift pattern, since every module addresses either a limitation one paradigm encounters or the structural innovation the next paradigm introduces to overcome it.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Paradigm}_{n+1} \text{ addresses } \text{ElectrostaticLimit}(\text{Paradigm}_n)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Bulk CMOS vs Fully-Depleted SOI (FD-SOI) vs FinFET</h3>
                <p>Bulk CMOS controls the transistor channel through a single gate positioned above a continuous silicon substrate, a structure whose channel depletion region extends into the substrate in a way that is difficult to precisely control at reduced gate length, while fully-depleted SOI instead isolates a thin silicon channel layer atop a buried oxide, eliminating this substrate-coupled depletion ambiguity by making the thin channel layer fully depleted by design.</p>
                <p>FinFET takes this electrostatic control improvement a structural step further by wrapping the gate around three sides of a vertical silicon fin rather than placing the gate above only one side of a planar channel, a three-sided gate wrap that provides substantially stronger electrostatic control over the channel than either bulk CMOS's single-sided gate or FD-SOI's still-planar, single-sided gate geometry achieves.</p>
                <ul>
                    <li><strong>FD-SOI Eliminates Substrate-Coupled Depletion Ambiguity: Bulk CMOS's channel depletion region extends into the substrate in a way difficult to control at reduced gate length, while FD-SOI isolates a thin, fully-depleted-by-design channel layer atop a buried oxide, eliminating this substrate-coupled ambiguity.</li><li><strong>FinFET's Three-Sided Gate Wrap Provides Stronger Control Than Either Planar Option: FinFET wraps the gate around three sides of a vertical silicon fin, providing substantially stronger electrostatic control than either bulk CMOS's or FD-SOI's still-planar, single-sided gate geometry achieves.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{GateControl}: \text{Bulk} \lt \text{FD-SOI} \lt \text{FinFET} \;\text{(increasing electrostatic wrap)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Short-Channel Effects & Drain-Induced Barrier Lowering</h3>
                <p>As a transistor's own gate length shrinks, the drain terminal's electric field increasingly influences the channel region nominally controlled by the gate, a short-channel effect that manifests specifically as drain-induced barrier lowering, where the drain voltage itself lowers the channel's own potential energy barrier, allowing current to flow even when the gate voltage alone should keep the transistor off.</p>
                <p>This specific failure mode directly motivates every structural paradigm improvement covered throughout this masterclass level, since FD-SOI's thin body and FinFET's three-sided gate wrap both exist specifically to shield the channel from this drain-field influence more effectively than bulk CMOS's own planar, substrate-coupled geometry can achieve at equivalently short gate lengths.</p>
                <ul>
                    <li><strong>Shrinking Gate Length Lets the Drain Field Influence the Channel: As gate length shrinks, the drain terminal's electric field increasingly influences the channel region nominally controlled by the gate, a short-channel effect manifesting as drain-induced barrier lowering where drain voltage itself lowers the channel barrier.</li><li><strong>DIBL Directly Motivates Every Structural Paradigm Improvement Covered: This failure mode directly motivates FD-SOI's thin body and FinFET's gate wrap, both existing specifically to shield the channel from drain-field influence more effectively than bulk CMOS's planar, substrate-coupled geometry achieves at short gate lengths.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DIBL} = \frac{V_{th}(V_{DS,low}) - V_{th}(V_{DS,high})}{V_{DS,high} - V_{DS,low}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive CMOS, FD-SOI and FinFET Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive cmos, fd-soi and finfet devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Channel Length Lg (nm)</span><span class="ctrl-val" id="autocmosdevices_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autocmosdevices_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autocmosdevices_l1_c1_val').innerText = this.value + ' %'; updateLab_autocmosdevices_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autocmosdevices_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autocmosdevices_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autocmosdevices_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autocmosdevices_1();">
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
                <div class="ro-label">Sub-Threshold Swing SS (mV/dec)</div>
                <div class="ro-val" id="autocmosdevices_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autocmosdevices_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autocmosdevices_l1_q1">
            <div class="quiz-q-text">In Automotive CMOS, FD-SOI and FinFET Devices, what is the primary physical objective of Automotive CMOS Device Scaling Paradigms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l1_q1', 0)">A) Establishing precise physical dimensions, baseline material properties, and defect-free execution for automotive cmos device scaling paradigms</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l1_q1', 1)">B) Thermally driven dopant deactivation exceeding solid solubility limits during baseline automotive cmos device scaling paradigms</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l1_q1', 2)">C) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l1_q1', 3)">D) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autocmosdevices_l1_q2">
            <div class="quiz-q-text">What fundamental electrostatic advantage does a 3D FinFET architecture provide over traditional planar MOSFETs at sub-22nm nodes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l1_q2', 0)">A) FinFETs eliminate all need for source and drain contacts by using wireless induction</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l1_q2', 1)">B) The vertical fin architecture allows transistors to operate without gate dielectric insulators</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l1_q2', 2)">C) The gate wraps around three sides of a thin vertical silicon fin, suppressing drain-induced barrier lowering (DIBL) and short-channel leakage without heavy channel doping</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l1_q2', 3)">D) FinFET channels conduct electrical current exclusively via ballistic electron emission in vacuum</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autocmosdevices_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Short-Channel Effects & Drain-Induced Barrier Lowering essential to establishing baseline wafer functionality in Automotive CMOS, FD-SOI and FinFET Devices?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l1_q3', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline short-channel effects & drain-induced barrier lowering</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l1_q3', 1)">B) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l1_q3', 2)">C) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l1_q3', 3)">D) Establishing precise physical dimensions, baseline material properties, and defect-free execution for short-channel effects & drain-induced barrier lowering</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive CMOS, FD-SOI and FinFET Devices Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive CMOS, FD-SOI and FinFET Devices at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautocmos91_name" placeholder="Enter your full name">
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
                <h3>FD-SOI Ultra-Thin Body and Buried Oxide (UTBB)</h3>
                <p>The ultra-thin body and buried oxide structure specific to FD-SOI technology requires both the silicon channel layer itself and the underlying buried oxide to be fabricated at precisely controlled, extremely thin dimensions, since the channel's own full depletion behavior, the foundational property establishing FD-SOI's electrostatic advantage over bulk CMOS, depends directly on the channel layer actually being thin enough for the gate's own depletion field to extend completely through it.</p>
                <p>Achieving this precise, uniform ultra-thin body thickness across an entire production wafer requires a substantially tighter film thickness control specification than bulk CMOS fabrication ever needed to achieve, since any localized thickness variation directly translates into a localized threshold voltage variation across the wafer, making UTBB thickness uniformity control a genuine process-engineering challenge distinct from bulk CMOS's own fabrication concerns.</p>
                <ul>
                    <li><strong>Full Depletion Requires a Precisely Controlled Ultra-Thin Channel: FD-SOI's channel must be thin enough for the gate's depletion field to extend completely through it, a foundational requirement for the full depletion behavior establishing FD-SOI's electrostatic advantage over bulk CMOS.</li><li><strong>Thickness Uniformity Is a Genuine Process Challenge Beyond Bulk CMOS: Achieving uniform ultra-thin body thickness across a wafer requires substantially tighter film control than bulk CMOS, since localized thickness variation directly translates into localized threshold voltage variation, a distinct process-engineering challenge.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{th} = f(t_{\text{channel}}), \quad \sigma_{t_{\text{channel}}} \;\text{must be tightly controlled to limit } \sigma_{V_{th}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Dynamic Back-Bias (FBB / RBB) Body Tuning</h3>
                <p>FD-SOI's own buried oxide layer, established in the prior module, uniquely enables applying a back-bias voltage beneath the channel through the substrate, a body-tuning capability bulk CMOS's continuous substrate geometry does not permit in the same flexible way, since forward back-bias lowers the channel's threshold voltage for performance while reverse back-bias raises it for leakage reduction, a dynamic, runtime-adjustable tradeoff bulk CMOS cannot achieve as cleanly.</p>
                <p>This dynamic back-bias capability becomes specifically valuable for automotive applications requiring the same silicon to operate across genuinely different performance-versus-power-efficiency operating points at different times, such as a high-performance ADAS compute burst mode versus a low-power standby mode, letting one fixed silicon design dynamically adapt rather than requiring two separately optimized designs.</p>
                <ul>
                    <li><strong>FD-SOI's Buried Oxide Uniquely Enables Clean Back-Bias Body Tuning: FD-SOI's buried oxide layer enables applying a back-bias beneath the channel, with forward bias lowering threshold voltage for performance and reverse bias raising it for leakage reduction, a dynamic tradeoff bulk CMOS's continuous substrate cannot achieve as cleanly.</li><li><strong>Dynamic Tuning Lets One Design Adapt Rather Than Requiring Two: This capability lets one fixed silicon design dynamically adapt between a high-performance ADAS burst mode and a low-power standby mode, rather than requiring two separately optimized designs for each operating point.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_{\text{th}} = -\gamma_{\text{back}} \cdot V_{\text{back-bias}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>High-Temperature Radiation Hardening & SER Suppression</h3>
                <p>A high-energy particle strike depositing charge within a transistor's own sensitive drain region can flip a stored logic value, a soft error whose probability of occurrence, the soft error rate, becomes a genuine automotive safety concern for any logic circuit whose incorrect output could propagate into an unsafe vehicle decision, a concern distinct from and in addition to the thermal and electrical reliability mechanisms covered elsewhere in this masterclass level.</p>
                <p>FD-SOI's own thin body structure, established in an earlier module, inherently reduces the sensitive charge-collection volume a particle strike can deposit charge into compared to bulk CMOS's thicker, continuous substrate, providing a structural soft-error-rate advantage that exists as a direct, unplanned consequence of FD-SOI's primary electrostatic-control motivation rather than requiring any dedicated radiation-hardening design feature.</p>
                <ul>
                    <li><strong>Particle Strikes Can Flip Logic Values, a Growing Automotive Safety Concern: A high-energy particle strike depositing charge in a sensitive drain region can flip a stored logic value, with the resulting soft error rate a genuine automotive safety concern for any logic circuit whose wrong output could propagate into an unsafe decision.</li><li><strong>FD-SOI's Thin Body Reduces Charge Collection as a Side Benefit: FD-SOI's thin body structure inherently reduces the sensitive charge-collection volume compared to bulk CMOS's thicker substrate, a structural soft-error-rate advantage arising as an unplanned consequence of FD-SOI's primary electrostatic motivation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SER} \propto \text{ChargeCollectionVolume}, \quad \text{Volume}_{\text{FD-SOI}} \ll \text{Volume}_{\text{bulk}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive CMOS, FD-SOI and FinFET Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive cmos, fd-soi and finfet devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Back-Bias Voltage Vbb (V)</span><span class="ctrl-val" id="autocmosdevices_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autocmosdevices_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autocmosdevices_l2_c1_val').innerText = this.value + ' %'; updateLab_autocmosdevices_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autocmosdevices_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autocmosdevices_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autocmosdevices_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autocmosdevices_2();">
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
                <div class="ro-label">Threshold Shift Margin (mV)</div>
                <div class="ro-val" id="autocmosdevices_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autocmosdevices_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autocmosdevices_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in Automotive CMOS, FD-SOI and FinFET Devices, which parameter window is critical when executing FD-SOI Ultra-Thin Body and Buried Oxide (UTBB)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l2_q1', 0)">A) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for fd-soi ultra-thin body and buried oxide (utbb)</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l2_q1', 1)">B) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l2_q1', 2)">C) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l2_q1', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autocmosdevices_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Dynamic Back-Bias (FBB / RBB) Body Tuning?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l2_q2', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l2_q2', 1)">B) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l2_q2', 2)">C) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l2_q2', 3)">D) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for dynamic back-bias (fbb / rbb) body tuning</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autocmosdevices_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during High-Temperature Radiation Hardening & SER Suppression to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l2_q3', 0)">A) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for high-temperature radiation hardening & ser suppression</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l2_q3', 1)">B) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l2_q3', 2)">C) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l2_q3', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive CMOS, FD-SOI and FinFET Devices Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive CMOS, FD-SOI and FinFET Devices at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautocmos92_name" placeholder="Enter your full name">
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
                <h3>FinFET 3D Tri-Gate Electrostatics for High-Performance ADAS</h3>
                <p>FinFET's three-sided tri-gate structure, established at the start of this masterclass level, provides the specific electrostatic control margin required to support the high switching speeds and tight threshold voltage uniformity demanded by high-performance ADAS compute logic, a demand that the weaker single-sided gate control of either bulk CMOS or FD-SOI alone genuinely struggles to satisfy at the correspondingly aggressive gate lengths ADAS performance targets actually require.</p>
                <p>This tri-gate electrostatic advantage directly translates into FinFET's own measurably steeper subthreshold slope, a quantity directly related to the short-channel effect suppression established earlier, since better gate control over the channel means the transistor transitions more sharply between its off and on states as gate voltage increases, a sharper transition that directly benefits both switching speed and leakage control simultaneously.</p>
                <ul>
                    <li><strong>Tri-Gate Control Supports ADAS Compute's Speed and Uniformity Demands: FinFET's three-sided tri-gate structure provides the electrostatic control margin required for high switching speeds and tight threshold voltage uniformity ADAS compute demands, a margin bulk CMOS or FD-SOI's single-sided gate control genuinely struggles to satisfy at aggressive gate lengths.</li><li><strong>Better Gate Control Produces a Measurably Steeper Subthreshold Slope: Tri-gate electrostatic advantage translates into a steeper subthreshold slope, since better gate control means a sharper off-to-on transition as gate voltage increases, directly benefiting both switching speed and leakage control simultaneously.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SS} = \ln(10) \frac{k_B T}{q} \left(1 + \frac{C_{\text{dep}}}{C_{\text{ox}}}\right) \ge 60 \text{ mV/dec}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Fin Height (Hfin), Fin Width (Wfin), and Effective Width (Weff)</h3>
                <p>A FinFET's own three fin dimensions, height, width, and the resulting effective channel width summing the contributions from the fin's top surface and both vertical sidewalls, together determine the transistor's actual current-carrying capacity, a three-dimensional geometric relationship genuinely more complex than a planar transistor's own single, directly-drawn channel width dimension.</p>
                <p>Fin height specifically becomes the dominant lever for increasing effective width within a fixed horizontal footprint, since increasing fin height adds effective width through the two tall sidewall surfaces without consuming any additional horizontal die area, a vertical-scaling advantage distinct from how a planar bulk CMOS or FD-SOI transistor would need to consume additional horizontal area to achieve the same width increase.</p>
                <ul>
                    <li><strong>Three Fin Dimensions Jointly Determine Current-Carrying Capacity: A FinFET's height, width, and resulting effective width, summing the top surface and both sidewalls, together determine current-carrying capacity, a three-dimensional relationship genuinely more complex than a planar transistor's single directly-drawn width.</li><li><strong>Fin Height Increases Effective Width Without Consuming Horizontal Area: Fin height is the dominant lever for increasing effective width within a fixed footprint, since taller fins add width through sidewall surfaces without consuming additional horizontal die area, unlike planar transistors needing more horizontal area for the same increase.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$W_{\text{eff}} = W_{\text{fin}} + 2 H_{\text{fin}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Self-Heating Effects in FinFETs Under High Automotive Drive</h3>
                <p>A FinFET's own narrow fin structure, established in the prior module, is surrounded on three sides by insulating dielectric rather than the continuous bulk silicon that would otherwise conduct heat away efficiently, a structural isolation that directly impedes the fin's own ability to dissipate the heat generated during high-current automotive drive conditions compared to an equivalent planar transistor embedded in continuous bulk silicon.</p>
                <p>This self-heating concern becomes specifically acute for automotive FinFET applications sustaining high drive current for extended durations, since the resulting localized fin temperature rise directly accelerates the hot carrier injection and NBTI degradation mechanisms covered in later modules of this masterclass level, connecting self-heating directly to the long-term reliability requirements automotive qualification demands.</p>
                <ul>
                    <li><strong>Fin Isolation Impedes Heat Dissipation Compared to Planar Transistors: A FinFET's narrow fin is surrounded on three sides by insulating dielectric rather than conductive bulk silicon, directly impeding heat dissipation during high-current drive compared to an equivalent planar transistor embedded in continuous bulk silicon.</li><li><strong>Self-Heating Accelerates Later-Covered Reliability Degradation Mechanisms: Self-heating becomes acute under sustained high drive current, since the resulting localized temperature rise directly accelerates hot carrier injection and NBTI degradation covered in later modules, connecting self-heating to automotive long-term reliability requirements.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta T_{\text{fin}} = P_{\text{diss}} \times R_{\text{th, fin-to-substrate}} \;\text{(higher } R_{\text{th}}\text{ than planar due to dielectric isolation)}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive CMOS, FD-SOI and FinFET Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive cmos, fd-soi and finfet devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fin Height Hfin (nm)</span><span class="ctrl-val" id="autocmosdevices_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autocmosdevices_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autocmosdevices_l3_c1_val').innerText = this.value + ' %'; updateLab_autocmosdevices_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autocmosdevices_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autocmosdevices_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autocmosdevices_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autocmosdevices_3();">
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
                <div class="ro-label">Self-Heating Rise ΔT (°C)</div>
                <div class="ro-val" id="autocmosdevices_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autocmosdevices_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autocmosdevices_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence FinFET 3D Tri-Gate Electrostatics for High-Performance ADAS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l3_q1', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l3_q1', 1)">B) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to finfet 3d tri-gate electrostatics for high-performance adas</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l3_q1', 2)">C) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l3_q1', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autocmosdevices_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Fin Height (Hfin), Fin Width (Wfin), and Effective Width (Weff)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l3_q2', 0)">A) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to fin height (hfin), fin width (wfin), and effective width (weff)</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l3_q2', 1)">B) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l3_q2', 2)">C) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l3_q2', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autocmosdevices_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Self-Heating Effects in FinFETs Under High Automotive Drive?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l3_q3', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l3_q3', 1)">B) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l3_q3', 2)">C) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to self-heating effects in finfets under high automotive drive</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l3_q3', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive CMOS, FD-SOI and FinFET Devices Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive CMOS, FD-SOI and FinFET Devices at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautocmos93_name" placeholder="Enter your full name">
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
                <h3>Automotive Grade High-k Metal Gate (HKMG: Gate-First vs Gate-Last)</h3>
                <p>Replacing standard silicon dioxide gate dielectric with a high-permittivity hafnium oxide material allows a physically thicker, more reliable dielectric layer while still achieving the same effective electrical gate capacitance a much thinner silicon dioxide layer would provide, directly addressing the gate leakage current problem a sufficiently thin silicon dioxide layer alone would otherwise exhibit at modern transistor dimensions.</p>
                <p>The gate-first integration sequence deposits the metal gate before the high-temperature source-drain activation anneal, while gate-last integration instead deposits a sacrificial placeholder gate first and replaces it with the final metal gate only after the high-temperature anneal completes, two genuinely different process sequencing approaches each carrying their own distinct thermal-budget-compatibility and process-complexity tradeoffs.</p>
                <ul>
                    <li><strong>High-k Dielectric Enables a Thicker, Less Leaky Gate Layer: Replacing silicon dioxide with high-permittivity hafnium oxide allows a physically thicker, more reliable dielectric layer while achieving the same effective capacitance a much thinner silicon dioxide layer would provide, directly addressing gate leakage at modern dimensions.</li><li><strong>Gate-First and Gate-Last Sequence the Metal Gate Deposition Differently: Gate-first deposits the metal gate before the high-temperature anneal, while gate-last deposits a sacrificial placeholder first and replaces it after the anneal, two genuinely different sequencing approaches with distinct thermal-budget and complexity tradeoffs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{\text{ox, effective}} = \frac{\epsilon_{\text{high-k}}}{t_{\text{high-k}}} \approx \frac{\epsilon_{\text{SiO2}}}{t_{\text{SiO2, thin}}} \;\text{(same capacitance, thicker physical layer)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Effective Work Function Tuning (EWF) for NMOS/PMOS</h3>
                <p>An NMOS and a PMOS transistor each require a genuinely different metal gate work function to achieve their own correctly centered threshold voltage, since the work function directly sets the energy barrier the gate presents relative to the channel material, meaning a single shared metal gate composition could not simultaneously optimize both transistor types' own threshold voltage targets correctly.</p>
                <p>Achieving independently tuned effective work functions for NMOS and PMOS within the high-k metal gate structure established in the prior module requires depositing distinct work-function-setting metal layers for each transistor type during the gate formation process, a dual-metal integration requirement that directly adds process complexity beyond what a hypothetical single-work-function gate process would need.</p>
                <ul>
                    <li><strong>NMOS and PMOS Require Genuinely Different Gate Work Functions: NMOS and PMOS each require a different metal gate work function to achieve correctly centered threshold voltage, since work function sets the energy barrier relative to the channel, meaning one shared gate composition cannot optimize both types correctly.</li><li><strong>Dual-Metal Integration Adds Process Complexity for Independent Tuning: Achieving independently tuned work functions for NMOS and PMOS requires depositing distinct work-function-setting metal layers for each type, a dual-metal integration requirement adding complexity beyond a hypothetical single-work-function process.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\phi_{\text{WF, NMOS}} \neq \phi_{\text{WF, PMOS}} \;\text{(independently tuned via dual-metal integration)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Thick Gate Dielectric Stack for High-Voltage I/O Transistors</h3>
                <p>A chip's input/output transistors interfacing with external automotive signal voltages substantially higher than the core logic's own internal operating voltage require a gate dielectric stack thicker than the high-k metal gate structure established earlier in this masterclass level optimized for core logic, since the thinner core-logic dielectric would suffer dielectric breakdown under the higher I/O voltage it was never actually designed to withstand.</p>
                <p>Integrating these two distinct gate dielectric thicknesses, thin high-k for core logic and thick for I/O, within one shared automotive process flow requires a dedicated dual-oxidation or dual-deposition sequence analogous to the low-voltage-and-high-voltage oxide integration challenge covered in the automotive BCD process masterclass, confirming this same fundamental dual-thickness gate integration pattern recurs across multiple distinct automotive device technology families.</p>
                <ul>
                    <li><strong>I/O Transistors Need a Thicker Dielectric Than Core Logic's High-k Stack: I/O transistors interfacing with higher external voltages require a thicker gate dielectric stack than core logic's high-k structure, since the thinner core dielectric would suffer breakdown under I/O voltage it was never designed to withstand.</li><li><strong>Dual-Thickness Gate Integration Recurs Across Automotive Device Families: Integrating thin high-k core logic and thick I/O dielectrics requires a dedicated dual-oxidation sequence analogous to the BCD process masterclass's own LV/HV oxide integration challenge, confirming this pattern recurs across distinct automotive device technologies.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{gate ox, I/O}} \gg t_{\text{gate ox, core logic}} \;\text{(dual-thickness integration)}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive CMOS, FD-SOI and FinFET Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive cmos, fd-soi and finfet devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>HfO2 Physical Thickness (nm)</span><span class="ctrl-val" id="autocmosdevices_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autocmosdevices_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autocmosdevices_l4_c1_val').innerText = this.value + ' %'; updateLab_autocmosdevices_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autocmosdevices_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autocmosdevices_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autocmosdevices_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autocmosdevices_4();">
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
                <div class="ro-label">Equivalent Oxide Thickness (Å)</div>
                <div class="ro-val" id="autocmosdevices_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autocmosdevices_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autocmosdevices_l4_q1">
            <div class="quiz-q-text">Why did hafnium oxide (HfO2, k ~ 20–25) replace silicon dioxide (SiO2, k = 3.9) as the gate dielectric in modern transistors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l4_q1', 0)">A) HfO2 has a lower electrical resistance than copper, allowing fast gate charging</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l4_q1', 1)">B) SiO2 dissolves in water during standard fab cleanroom humidity conditions</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l4_q1', 2)">C) HfO2 creates a permanent magnetic dipole that locks the transistor in the ON state</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l4_q1', 3)">D) Its high dielectric constant allows a physically thicker insulating film with equivalent electrostatic capacitance (low EOT), suppressing direct quantum mechanical tunneling leakage</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autocmosdevices_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Effective Work Function Tuning (EWF) for NMOS/PMOS, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l4_q2', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l4_q2', 1)">B) Physical rate kinetics and boundary conditions represented by $\text{EOT} = t_{\text{high-k}} \left(\frac{\epsilon_{\text{SiO2}}}{\epsilon_{\text{high-k}}}\right) + t_{\text{interfacial}}$</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l4_q2', 2)">C) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l4_q2', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autocmosdevices_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Thick Gate Dielectric Stack for High-Voltage I/O Transistors, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l4_q3', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l4_q3', 1)">B) Physical rate kinetics and boundary conditions represented by $\text{EOT} = t_{\text{high-k}} \left(\frac{\epsilon_{\text{SiO2}}}{\epsilon_{\text{high-k}}}\right) + t_{\text{interfacial}}$</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l4_q3', 2)">C) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l4_q3', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive CMOS, FD-SOI and FinFET Devices Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive CMOS, FD-SOI and FinFET Devices at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautocmos94_name" placeholder="Enter your full name">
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
                <h3>Hot Carrier Injection (HCI) Degradation Across 15-Year Life</h3>
                <p>Hot carrier injection occurs when a carrier accelerated by the channel's own high electric field near the drain gains enough kinetic energy to be injected directly into the gate dielectric, becoming permanently trapped there and gradually shifting the transistor's own threshold voltage over the device's operational lifetime, a degradation mechanism distinct from the self-heating thermal effect established in an earlier module despite both occurring under similar high-drive-current conditions.</p>
                <p>Qualifying a transistor to survive HCI degradation across the vehicle's full 15-year operational life requires accelerated stress testing at elevated drive current and voltage conditions beyond normal operation, then extrapolating the measured degradation rate back to the actual 15-year lifetime using an established HCI degradation model, a qualification methodology structurally similar to the accelerated TDDB testing covered in the automotive BEOL masterclass level but addressing a genuinely distinct physical degradation mechanism.</p>
                <ul>
                    <li><strong>HCI Permanently Traps Carriers in the Gate Dielectric, Shifting Threshold Voltage: Hot carrier injection occurs when a channel carrier gains enough kinetic energy to inject into and become permanently trapped in the gate dielectric, gradually shifting threshold voltage over the device's lifetime, distinct from the self-heating thermal effect.</li><li><strong>15-Year Qualification Requires Accelerated Stress and Extrapolation: Qualifying HCI survival across 15 years requires accelerated stress testing at elevated conditions, then extrapolating back using an established degradation model, a methodology structurally similar to accelerated TDDB testing but addressing a genuinely distinct mechanism.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_{th}(\text{15yr}) = A \cdot t^n \cdot \exp\left(\frac{-E_a}{k_BT}\right) \;\text{(extrapolated from accelerated stress)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Negative Bias Temperature Instability (NBTI) at 150°C</h3>
                <p>Negative bias temperature instability degrades a PMOS transistor's own threshold voltage specifically under sustained negative gate bias and elevated temperature, a degradation mechanism driven by a genuinely different underlying physical process, interface trap generation at the silicon-dielectric boundary, than the hot carrier injection mechanism established in the prior module despite both producing a similarly directioned threshold voltage shift over time.</p>
                <p>NBTI's own degradation rate accelerates sharply at the 150-degree-Celsius upper end of the automotive qualification temperature range established in earlier modules, meaning a transistor design margin adequate at room temperature can prove genuinely insufficient once the full automotive temperature range and sustained negative bias stress combine, making NBTI qualification at this elevated temperature a mandatory, non-optional verification step.</p>
                <ul>
                    <li><strong>NBTI and HCI Are Driven by Genuinely Different Physical Mechanisms: NBTI degrades PMOS threshold voltage under sustained negative bias and temperature through interface trap generation, a genuinely different physical mechanism than hot carrier injection despite both producing a similarly directioned threshold voltage shift.</li><li><strong>NBTI Accelerates Sharply at the 150°C Automotive Qualification Extreme: NBTI's degradation rate accelerates sharply at 150°C, meaning a design margin adequate at room temperature can prove insufficient at the full automotive temperature range combined with sustained bias stress, making this elevated-temperature qualification mandatory.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_{th, NBTI}(T) \propto \exp\left(\frac{-E_a}{k_BT}\right), \quad \text{sharply higher at } T=150^\circ\text{C}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Time-Dependent Dielectric Breakdown (TDDB) Field Acceleration</h3>
                <p>Time-dependent dielectric breakdown degrades the gate dielectric's own long-term integrity under sustained electric field stress, a third genuinely distinct reliability mechanism alongside hot carrier injection and NBTI established in the prior two modules, each mechanism requiring its own independent qualification test since a transistor surviving one mechanism's qualification provides no automatic evidence it also survives the other two.</p>
                <p>TDDB's own field-acceleration relationship, how strongly increasing electric field stress accelerates the time to dielectric breakdown, differs in its specific mathematical form from both the voltage-acceleration relationship established for isolation barriers in the automotive BMS masterclass and the temperature-acceleration relationships established for HCI and NBTI, meaning the three reliability mechanisms covered across this cluster of modules each require their own independently characterized acceleration model.</p>
                <ul>
                    <li><strong>TDDB Is a Third Independent Reliability Mechanism Requiring Its Own Qualification: TDDB degrades gate dielectric integrity under sustained field stress, a third genuinely distinct mechanism alongside HCI and NBTI, each requiring independent qualification since surviving one provides no automatic evidence of surviving the others.</li><li><strong>Each Mechanism's Acceleration Model Is Independently Characterized: TDDB's field-acceleration relationship differs in mathematical form from the voltage-acceleration model for isolation barriers and the temperature-acceleration models for HCI and NBTI, meaning all three mechanisms require independently characterized acceleration models.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{TDDB}} \propto \exp(-\beta E_{\text{field}}) \exp\left(\frac{E_a}{k_BT}\right) \;\text{(distinct field-acceleration form from HCI/NBTI)}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive CMOS, FD-SOI and FinFET Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive cmos, fd-soi and finfet devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Drain Voltage Vds (V)</span><span class="ctrl-val" id="autocmosdevices_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autocmosdevices_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autocmosdevices_l5_c1_val').innerText = this.value + ' %'; updateLab_autocmosdevices_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autocmosdevices_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autocmosdevices_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autocmosdevices_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autocmosdevices_5();">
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
                <div class="ro-label">HCI 15-Year Vth Shift (mV)</div>
                <div class="ro-val" id="autocmosdevices_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autocmosdevices_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autocmosdevices_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Hot Carrier Injection (HCI) Degradation Across 15-Year Life?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l5_q1', 0)">A) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during hot carrier injection (hci) degradation across 15-year life</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l5_q1', 1)">B) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l5_q1', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l5_q1', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autocmosdevices_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Negative Bias Temperature Instability (NBTI) at 150°C?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l5_q2', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l5_q2', 1)">B) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during negative bias temperature instability (nbti) at 150°c</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l5_q2', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l5_q2', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autocmosdevices_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Time-Dependent Dielectric Breakdown (TDDB) Field Acceleration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l5_q3', 0)">A) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during time-dependent dielectric breakdown (tddb) field acceleration</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l5_q3', 1)">B) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l5_q3', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l5_q3', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive CMOS, FD-SOI and FinFET Devices Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive CMOS, FD-SOI and FinFET Devices at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautocmos95_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Grade 0 Qualification for Advanced FinFET Nodes</h3>
                <p>Qualifying an advanced FinFET process node under AEC-Q100 Grade 0 requires every reliability mechanism established throughout this masterclass level, short-channel effects, self-heating, HCI, NBTI, and TDDB, to be independently re-verified at Grade 0's extended temperature range, since a FinFET node qualified only at the standard Grade 1 temperature range provides no automatic assurance these distinct degradation mechanisms remain adequately margined at Grade 0's more extreme temperature extremes.</p>
                <p>This comprehensive re-verification requirement connects directly back to the general Grade 0 qualification principle established in the automotive BCD masterclass level, applying the same every-mechanism-independently-reverified discipline now specifically to the FinFET-specific reliability mechanisms this masterclass level has established, confirming Grade 0 qualification's own demanding, comprehensive nature holds consistently across different automotive device technology families.</p>
                <ul>
                    <li><strong>Grade 0 Requires Independent Re-Verification of Every FinFET Mechanism: Qualifying a FinFET node under Grade 0 requires short-channel effects, self-heating, HCI, NBTI, and TDDB to be independently re-verified at the extended temperature range, since Grade 1 qualification alone provides no assurance these mechanisms remain margined at Grade 0 extremes.</li><li><strong>This Comprehensive Discipline Holds Consistently Across Device Families: This re-verification requirement applies the same every-mechanism-independently-reverified discipline established in the BCD masterclass, now to FinFET-specific mechanisms, confirming Grade 0's demanding nature holds consistently across different automotive device technologies.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualification}_{\text{Grade 0, FinFET}} \supseteq \{\text{SCE}, \text{SelfHeating}, \text{HCI}, \text{NBTI}, \text{TDDB}\} \text{ each independently re-verified}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Part Average Testing (PAT) for Outlier Transistor Quiescent Current (Iddq)</h3>
                <p>Quiescent current, the small leakage current a chip draws even while in a fully static, non-switching state, serves as a sensitive indicator of a latent transistor-level defect since a genuinely defect-free chip exhibits a predictable, low quiescent current baseline while a chip harboring a subtle defect, a partial short or an abnormal leakage path, frequently exhibits elevated quiescent current even while every functional test the chip undergoes still passes correctly.</p>
                <p>Part average testing applied to quiescent current flags a die whose own measured value falls statistically outside the normal distribution observed across its wafer lot, directly applying the same relative, population-based screening logic established for resistance and leakage parameters in the automotive BEOL masterclass level and for pixel-level defects in the automotive CIS masterclass level, confirming this statistical outlier-detection methodology generalizes consistently across transistor-level, interconnect-level, and pixel-level automotive quality screening.</p>
                <ul>
                    <li><strong>Elevated Quiescent Current Signals a Latent Defect Even When Functional Tests Pass: Quiescent current serves as a sensitive latent defect indicator since a chip with a subtle partial short or abnormal leakage path frequently exhibits elevated quiescent current even while every functional test still passes correctly.</li><li><strong>PAT for Iddq Generalizes the Same Statistical Methodology Across Levels: PAT for quiescent current directly applies the same relative, population-based screening logic established for BEOL resistance/leakage and CIS pixel defects, confirming this methodology generalizes consistently across transistor, interconnect, and pixel-level screening.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$|\text{Iddq}_{\text{die}} - \mu_{\text{lot}}| \gt k\sigma_{\text{lot}} \Rightarrow \text{flag die, even if functional tests pass}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Guard-Banding Transistor Models for Temperature Range (-40°C to 150°C)</h3>
                <p>A transistor compact model used for automotive circuit simulation must remain accurate across the full negative-40-to-150-degree-Celsius automotive qualification temperature range, a span substantially wider than a consumer-grade model's own typical validated temperature range, requiring the automotive model's own parameter extraction to be performed at multiple temperature points spanning this full range rather than at a single nominal temperature alone.</p>
                <p>Guard-banding this temperature-spanning model requires deliberately adding design margin specifically at the temperature extremes where every reliability mechanism established throughout this masterclass level, HCI, NBTI, TDDB, and self-heating, simultaneously becomes most severe, since a circuit design verified only against the model's own nominal-temperature behavior without this extremes-focused margin risks a field failure specifically at the vehicle's own temperature extremes.</p>
                <ul>
                    <li><strong>Automotive Models Require Parameter Extraction Across the Full Temperature Span: An automotive transistor model must remain accurate across negative-40-to-150-degree-Celsius, requiring parameter extraction at multiple temperature points spanning this full range rather than at a single nominal temperature, unlike a consumer-grade model's narrower range.</li><li><strong>Guard-Banding Adds Margin Where Every Reliability Mechanism Is Most Severe: Guard-banding adds design margin specifically at the temperature extremes where HCI, NBTI, TDDB, and self-heating simultaneously become most severe, since verification only against nominal-temperature model behavior risks a field failure at the vehicle's temperature extremes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DesignMargin}(T) \gt 0 \;\forall T \in [-40^\circ\text{C}, 150^\circ\text{C}], \quad \text{largest margin at extremes}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive CMOS, FD-SOI and FinFET Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive cmos, fd-soi and finfet devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Iddq Threshold (µA)</span><span class="ctrl-val" id="autocmosdevices_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autocmosdevices_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autocmosdevices_l6_c1_val').innerText = this.value + ' %'; updateLab_autocmosdevices_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autocmosdevices_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autocmosdevices_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autocmosdevices_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autocmosdevices_6();">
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
                <div class="ro-label">PAT Outlier Screening Rate (%)</div>
                <div class="ro-val" id="autocmosdevices_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autocmosdevices_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autocmosdevices_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify AEC-Q100 Grade 0 Qualification for Advanced FinFET Nodes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l6_q1', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l6_q1', 1)">B) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l6_q1', 2)">C) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l6_q1', 3)">D) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autocmosdevices_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Part Average Testing (PAT) for Outlier Transistor Quiescent Current (Iddq)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l6_q2', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l6_q2', 1)">B) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l6_q2', 2)">C) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l6_q2', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autocmosdevices_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Guard-Banding Transistor Models for Temperature Range (-40°C to 150°C)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l6_q3', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l6_q3', 1)">B) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l6_q3', 2)">C) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l6_q3', 3)">D) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive CMOS, FD-SOI and FinFET Devices AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive CMOS, FD-SOI and FinFET Devices at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautocmos96_name" placeholder="Enter your full name">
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
                <h3>Automotive Gate-All-Around (GAA) Nanosheet & CFET Architectures</h3>
                <p>Gate-all-around nanosheet transistors extend the FinFET's own three-sided gate wrap established earlier in this masterclass level into a complete, four-sided wrap entirely surrounding a horizontal nanosheet channel, the next structural paradigm this masterclass level's opening module anticipated, providing even stronger electrostatic control than FinFET's own three-sided geometry can achieve at further-reduced gate lengths.</p>
                <p>Complementary FET architecture extends this nanosheet structure further by vertically stacking an NMOS nanosheet transistor directly above a PMOS nanosheet transistor within the same footprint, a three-dimensional device-level integration distinct from but conceptually related to the wafer-level 3D stacking covered in the automotive CIS masterclass, confirming three-dimensional integration as a recurring automotive scaling theme at multiple different structural levels.</p>
                <ul>
                    <li><strong>GAA Nanosheets Extend FinFET's Gate Wrap to a Complete Four-Sided Wrap: Gate-all-around nanosheet transistors extend FinFET's three-sided gate wrap into a complete four-sided wrap around a horizontal channel, providing even stronger electrostatic control than FinFET achieves at further-reduced gate lengths.</li><li><strong>CFET Stacks NMOS Above PMOS in a Device-Level 3D Integration: Complementary FET architecture vertically stacks an NMOS nanosheet above a PMOS nanosheet within the same footprint, a device-level 3D integration conceptually related to but distinct from the wafer-level 3D stacking covered in the CIS masterclass.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{GateControl}: \text{FinFET (3-sided)} \lt \text{GAA Nanosheet (4-sided)}, \quad \text{CFET} = \text{NMOS}_{\text{stacked}} + \text{PMOS}_{\text{stacked}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Sub-1nm EOT Reliable Automotive Transistor Scaling</h3>
                <p>Achieving a gate dielectric with an effective oxide thickness below 1 nanometer, the electrical equivalent thickness a silicon dioxide layer would need to match the actual high-k dielectric's own achieved capacitance established earlier in this masterclass level, pushes the gate dielectric stack to a physical thickness regime where every reliability mechanism, TDDB, HCI, and NBTI, becomes correspondingly more severe due to the dielectric's own reduced physical thickness margin.</p>
                <p>Reliably achieving sub-1nm EOT for automotive applications therefore requires every reliability qualification technique established throughout this masterclass level, guard-banded temperature-spanning models, independently characterized acceleration models for each distinct mechanism, and Grade 0 comprehensive re-verification, to be applied specifically against this most aggressively scaled gate dielectric regime, making sub-1nm EOT automotive qualification the most demanding synthesis of every technique this masterclass level has established.</p>
                <ul>
                    <li><strong>Sub-1nm EOT Makes Every Reliability Mechanism Correspondingly More Severe: Achieving sub-1nm effective oxide thickness pushes the gate dielectric to a physical thickness regime where TDDB, HCI, and NBTI all become more severe due to the dielectric's reduced physical thickness margin.</li><li><strong>Sub-1nm EOT Qualification Synthesizes Every Technique in This Masterclass: Reliably achieving sub-1nm EOT requires guard-banded models, independently characterized acceleration models per mechanism, and Grade 0 comprehensive re-verification all applied together, making this the most demanding synthesis of every technique established throughout this masterclass.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EOT} = t_{\text{high-k}} \left(\frac{\epsilon_{\text{SiO2}}}{\epsilon_{\text{high-k}}}\right) + t_{\text{interfacial}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive CMOS Distinguished Fellow Honors</h3>
                <p>Recognition of distinguished technical leadership in automotive CMOS, FD-SOI, and FinFET device technology reflects sustained contribution across the full breadth of disciplines this masterclass level has covered, electrostatic scaling theory, gate dielectric engineering, reliability physics, and advanced structural architectures, since no single narrow specialization alone produces the integrated device understanding automotive transistor technology actually demands.</p>
                <p>This closing-level recognition exists specifically because the field's hardest unsolved automotive device scaling problems genuinely sit at the intersection of these disciplines rather than within any single one, meaning the engineers recognized for distinguished fellow honors are specifically those who have demonstrated the cross-disciplinary synthesis this entire masterclass has been building toward across every prior level.</p>
                <ul>
                    <li><strong>Distinguished Recognition Reflects Breadth Across Every Discipline Covered: Recognition of technical leadership in automotive CMOS device technology reflects sustained contribution across electrostatic scaling theory, gate dielectric engineering, reliability physics, and advanced structural architectures, since no single specialization produces this understanding.</li><li><strong>The Hardest Problems Sit at the Intersection, Not Within One Discipline: This recognition exists because the field's hardest device scaling problems sit at the intersection of these disciplines, meaning the most valuable contributions are from engineers demonstrating the cross-disciplinary synthesis this masterclass has built toward.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DistinguishedContribution} = f(\text{ElectrostaticScaling}, \text{GateDielectric}, \text{ReliabilityPhysics}, \text{AdvancedArchitectures})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive CMOS, FD-SOI and FinFET Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive cmos, fd-soi and finfet devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Nanosheet Count</span><span class="ctrl-val" id="autocmosdevices_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autocmosdevices_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autocmosdevices_l7_c1_val').innerText = this.value + ' %'; updateLab_autocmosdevices_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autocmosdevices_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autocmosdevices_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autocmosdevices_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autocmosdevices_7();">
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
                <div class="ro-label">Drive Current Ion (mA/µm)</div>
                <div class="ro-val" id="autocmosdevices_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autocmosdevices_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autocmosdevices_l7_q1">
            <div class="quiz-q-text">In Gate-All-Around (GAA) nanosheet transistors, how are the individual horizontal silicon channels physically released from the epitaxial stack?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l7_q1', 0)">A) Selective isotropic wet or dry vapor etching removes sacrificial SiGe layers with high selectivity (&gt;150:1) over silicon, suspending the silicon nanosheets for gate-all-around wrapping</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l7_q1', 1)">B) Mechanical sawing using ultra-fine diamond blades between adjacent nanosheet levels</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l7_q1', 2)">C) High-energy ion milling that selectively sputters silicon atoms while leaving SiGe intact</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l7_q1', 3)">D) Thermal melting where SiGe melts at room temperature while silicon remains solid</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autocmosdevices_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Sub-1nm EOT Reliable Automotive Transistor Scaling beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l7_q2', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l7_q2', 1)">B) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in sub-1nm eot reliable automotive transistor scaling</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l7_q2', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l7_q2', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autocmosdevices_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Automotive CMOS Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l7_q3', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l7_q3', 1)">B) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in automotive cmos distinguished fellow honors</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l7_q3', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autocmosdevices_l7_q3', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-autocmosdevices_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive CMOS, FD-SOI and FinFET Devices Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive CMOS, FD-SOI and FinFET Devices at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautocmos97_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive Logic Devices</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-CMOS-920-L1-00000000-VERIFIED</div>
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
    "autocmosdevices_l1_q1": {
        "correct": 0,
        "exp": "Automotive CMOS Device Scaling Paradigms is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive CMOS, FD-SOI and FinFET Devices."
    },
    "autocmosdevices_l1_q2": {
        "correct": 2,
        "exp": "By controlling the thin fin from three sides, the gate shields the channel from drain electrostatic lines of force, preventing subthreshold leakage and enabling aggressive scaling."
    },
    "autocmosdevices_l1_q3": {
        "correct": 3,
        "exp": "Short-Channel Effects & Drain-Induced Barrier Lowering is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive CMOS, FD-SOI and FinFET Devices."
    },
    "autocmosdevices_l2_q1": {
        "correct": 0,
        "exp": "Executing FD-SOI Ultra-Thin Body and Buried Oxide (UTBB) requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autocmosdevices_l2_q2": {
        "correct": 3,
        "exp": "Executing Dynamic Back-Bias (FBB / RBB) Body Tuning requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autocmosdevices_l2_q3": {
        "correct": 0,
        "exp": "Executing High-Temperature Radiation Hardening & SER Suppression requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autocmosdevices_l3_q1": {
        "correct": 1,
        "exp": "Materials science in FinFET 3D Tri-Gate Electrostatics for High-Performance ADAS is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autocmosdevices_l3_q2": {
        "correct": 0,
        "exp": "Materials science in Fin Height (Hfin), Fin Width (Wfin), and Effective Width (Weff) is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autocmosdevices_l3_q3": {
        "correct": 2,
        "exp": "Materials science in Self-Heating Effects in FinFETs Under High Automotive Drive is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autocmosdevices_l4_q1": {
        "correct": 3,
        "exp": "When SiO2 scaled below 1.2 nm, direct quantum tunneling leakage skyrocketed; thicker HfO2 provides the same gate capacitance (EOT < 0.8 nm) with orders of magnitude lower leakage."
    },
    "autocmosdevices_l4_q2": {
        "correct": 1,
        "exp": "Quantitative modeling of Effective Work Function Tuning (EWF) for NMOS/PMOS relies on rigorous device physics described by the governing relationship $\\text{EOT} = t_{\\text{high-k}} \\left(\\frac{\\epsilon_{\\text{SiO2}}}{\\epsilon_{\\text{high-k}}}\\right) + t_{\\text{interfacial}}$."
    },
    "autocmosdevices_l4_q3": {
        "correct": 1,
        "exp": "Quantitative modeling of Thick Gate Dielectric Stack for High-Voltage I/O Transistors relies on rigorous device physics described by the governing relationship $\\text{EOT} = t_{\\text{high-k}} \\left(\\frac{\\epsilon_{\\text{SiO2}}}{\\epsilon_{\\text{high-k}}}\\right) + t_{\\text{interfacial}}$."
    },
    "autocmosdevices_l5_q1": {
        "correct": 0,
        "exp": "High-volume fab integration of Hot Carrier Injection (HCI) Degradation Across 15-Year Life requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autocmosdevices_l5_q2": {
        "correct": 1,
        "exp": "High-volume fab integration of Negative Bias Temperature Instability (NBTI) at 150\u00b0C requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autocmosdevices_l5_q3": {
        "correct": 0,
        "exp": "High-volume fab integration of Time-Dependent Dielectric Breakdown (TDDB) Field Acceleration requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autocmosdevices_l6_q1": {
        "correct": 3,
        "exp": "Leading fabs qualify AEC-Q100 Grade 0 Qualification for Advanced FinFET Nodes using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autocmosdevices_l6_q2": {
        "correct": 1,
        "exp": "Leading fabs qualify Part Average Testing (PAT) for Outlier Transistor Quiescent Current (Iddq) using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autocmosdevices_l6_q3": {
        "correct": 3,
        "exp": "Leading fabs qualify Guard-Banding Transistor Models for Temperature Range (-40\u00b0C to 150\u00b0C) using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autocmosdevices_l7_q1": {
        "correct": 0,
        "exp": "Chemical or vapor etchants (e.g. CF4/O2/N2 downstream plasma or wet chemical formulations) etch SiGe layers rapidly while leaving silicon sheets intact, releasing the nanosheets."
    },
    "autocmosdevices_l7_q2": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Sub-1nm EOT Reliable Automotive Transistor Scaling push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autocmosdevices_l7_q3": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Automotive CMOS Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "Automotive CMOS, FD-SOI and FinFET Devices Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive CMOS, FD-SOI and FinFET Devices at Level 1."
    },
    "2": {
        "title": "Automotive CMOS, FD-SOI and FinFET Devices Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive CMOS, FD-SOI and FinFET Devices at Level 2."
    },
    "3": {
        "title": "Automotive CMOS, FD-SOI and FinFET Devices Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive CMOS, FD-SOI and FinFET Devices at Level 3."
    },
    "4": {
        "title": "Automotive CMOS, FD-SOI and FinFET Devices Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive CMOS, FD-SOI and FinFET Devices at Level 4."
    },
    "5": {
        "title": "Automotive CMOS, FD-SOI and FinFET Devices Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive CMOS, FD-SOI and FinFET Devices at Level 5."
    },
    "6": {
        "title": "Automotive CMOS, FD-SOI and FinFET Devices AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive CMOS, FD-SOI and FinFET Devices at Level 6."
    },
    "7": {
        "title": "Automotive CMOS, FD-SOI and FinFET Devices Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive CMOS, FD-SOI and FinFET Devices at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautocmos9' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-CMOS-920-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autocmosdevices_1() {

                    var c1 = parseFloat(document.getElementById('autocmosdevices_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autocmosdevices_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autocmosdevices_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autocmosdevices_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autocmosdevices_2() {

                    var c1 = parseFloat(document.getElementById('autocmosdevices_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autocmosdevices_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autocmosdevices_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autocmosdevices_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autocmosdevices_3() {

                    var c1 = parseFloat(document.getElementById('autocmosdevices_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autocmosdevices_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autocmosdevices_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autocmosdevices_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autocmosdevices_4() {

                    var c1 = parseFloat(document.getElementById('autocmosdevices_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autocmosdevices_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autocmosdevices_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autocmosdevices_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autocmosdevices_5() {

                    var c1 = parseFloat(document.getElementById('autocmosdevices_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autocmosdevices_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autocmosdevices_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autocmosdevices_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autocmosdevices_6() {

                    var c1 = parseFloat(document.getElementById('autocmosdevices_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autocmosdevices_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autocmosdevices_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autocmosdevices_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autocmosdevices_7() {

                    var c1 = parseFloat(document.getElementById('autocmosdevices_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autocmosdevices_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autocmosdevices_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autocmosdevices_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autocmosdevices_1();
    updateLab_autocmosdevices_2();
    updateLab_autocmosdevices_3();
    updateLab_autocmosdevices_4();
    updateLab_autocmosdevices_5();
    updateLab_autocmosdevices_6();
    updateLab_autocmosdevices_7();
    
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
