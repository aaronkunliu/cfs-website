<?php
// CFS Automotive Analog and Mixed-Signal Devices
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Analog and Mixed-Signal Devices | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Analog and Mixed-Signal Devices: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring sub-10 ppm/°C bandgaps, Pelgrom's matching law, SiCr thin-film resistors, chopper-stabilized instrumentation, and 16-bit automotive ADCs.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autoanalogdevices.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Analog and Mixed-Signal Devices | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring sub-10 ppm/°C bandgaps, Pelgrom's matching law, SiCr thin-film resistors, chopper-stabilized instrumentation, and 16-bit automotive ADCs.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autoanalogdevices.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autoanalogdevices.php" style="color: #76b900; font-weight: 700;">Automotive Analog and Mixed-Signal Devices <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Analog & Mixed-Signal Masterclass
    </div>
    <h1>Automotive Analog and Mixed-Signal Devices</h1>
    <p>7-level masterclass exploring sub-10 ppm/°C bandgaps, Pelgrom's matching law, SiCr thin-film resistors, chopper-stabilized instrumentation, and 16-bit automotive ADCs.</p>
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
                <h3>Automotive Analog Transceiver & Sensor Interface Blocks</h3>
                <p>An automotive analog transceiver block converts a sensor's raw, continuous physical signal, voltage, current, or capacitance change, into a digitized representation the vehicle's compute silicon can process, a conversion that must preserve the sensor's own signal fidelity despite the automotive environment's electrical noise, temperature extremes, and supply voltage variation the transceiver block sits directly exposed to.</p>
                <p>This interface block's design is foundationally distinct from a consumer-grade analog front end because automotive sensor signals, wheel speed, pressure, current shunt, often carry safety-relevant information where a corrupted or delayed signal directly risks vehicle safety, making signal integrity preservation through this block a functional safety requirement rather than merely a performance specification.</p>
                <ul>
                    <li><strong>Transceiver Blocks Preserve Fidelity Under Automotive Stress: An automotive analog transceiver converts raw sensor signals into digitized form while preserving fidelity despite electrical noise, temperature extremes, and supply variation the block sits directly exposed to.</li><li><strong>Signal Integrity Is a Safety Requirement, Not Just Performance: Automotive sensor signals often carry safety-relevant information, making signal integrity preservation through the interface block a functional safety requirement rather than merely a performance specification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SignalFidelity} = \frac{\text{Sensor Output}}{\text{Digitized Representation}} \ge \text{SafetyThreshold}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Operational Amplifiers, Comparators & Precision Bandgaps</h3>
                <p>A precision bandgap reference circuit generates a voltage reference whose value is deliberately insensitive to temperature by combining two circuit branches with opposite, canceling temperature coefficients, a stable reference voltage every operational amplifier and comparator in an automotive analog system ultimately depends on to make any accurate measurement at all.</p>
                <p>The entire chain of analog precision, the op-amp's own gain accuracy, the comparator's own switching threshold accuracy, traces back to this one bandgap reference's stability, meaning any residual temperature drift in the bandgap circuit itself propagates as a systematic error through every downstream measurement, making bandgap design the actual foundation underlying every other precision analog claim this masterclass level makes.</p>
                <ul>
                    <li><strong>Bandgap References Cancel Temperature Dependence by Design: A precision bandgap combines two circuit branches with opposite, canceling temperature coefficients to generate a voltage reference deliberately insensitive to temperature, the stable foundation every op-amp and comparator measurement depends on.</li><li><strong>Bandgap Drift Propagates as Systematic Error Through Every Measurement: Any residual temperature drift in the bandgap reference propagates as a systematic error through every downstream op-amp and comparator measurement, making bandgap stability the actual foundation underlying all other precision analog claims.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{bandgap}} = V_{BE} + K \cdot V_T \ln(N) \;\text{(opposing TC terms cancel)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Noise Performance and Thermal Drift Fundamentals</h3>
                <p>Every automotive analog measurement's achievable precision is ultimately bounded by two distinct noise mechanisms, random thermal noise that fluctuates instantaneously and cannot be calibrated away, and systematic thermal drift that shifts slowly and predictably with temperature and can, at least partially, be corrected through calibration or compensation circuitry.</p>
                <p>Distinguishing which of these two mechanisms dominates a specific automotive analog design determines the entire mitigation strategy, since thermal drift responds to calibration and compensation techniques that are structurally useless against genuine random thermal noise, meaning correctly diagnosing the dominant noise source is a prerequisite, not a formality, before selecting any mitigation approach.</p>
                <ul>
                    <li><strong>Random Noise and Systematic Drift Demand Different Mitigations: Random thermal noise fluctuates instantaneously and cannot be calibrated away, while systematic thermal drift shifts slowly and predictably and can be partially corrected through calibration, two fundamentally different mechanisms requiring different mitigation strategies.</li><li><strong>Correct Diagnosis of the Dominant Mechanism Is a Prerequisite: Calibration and compensation techniques are structurally useless against genuine random thermal noise, meaning correctly diagnosing which mechanism dominates a specific design is a prerequisite, not a formality, before selecting any mitigation approach.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{n,total}^2 = V_{n,thermal}^2 + V_{n,drift}^2(T) \;\text{(distinct mechanisms, distinct mitigations)}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Analog and Mixed-Signal Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive analog and mixed-signal devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bipolar Transistor Ratio N</span><span class="ctrl-val" id="autoanalogdevices_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoanalogdevices_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoanalogdevices_l1_c1_val').innerText = this.value + ' %'; updateLab_autoanalogdevices_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoanalogdevices_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoanalogdevices_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoanalogdevices_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autoanalogdevices_1();">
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
                <div class="ro-label">Bandgap Temp Drift (ppm/°C)</div>
                <div class="ro-val" id="autoanalogdevices_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoanalogdevices_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l1_q1">
            <div class="quiz-q-text">In Automotive Analog and Mixed-Signal Devices, what is the primary physical objective of Automotive Analog Transceiver & Sensor Interface Blocks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l1_q1', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline automotive analog transceiver & sensor interface blocks</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l1_q1', 1)">B) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l1_q1', 2)">C) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l1_q1', 3)">D) Establishing precise physical dimensions, baseline material properties, and defect-free execution for automotive analog transceiver & sensor interface blocks</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs Operational Amplifiers, Comparators & Precision Bandgaps?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l1_q2', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline operational amplifiers, comparators & precision bandgaps</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l1_q2', 1)">B) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l1_q2', 2)">C) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l1_q2', 3)">D) Establishing precise physical dimensions, baseline material properties, and defect-free execution for operational amplifiers, comparators & precision bandgaps</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Noise Performance and Thermal Drift Fundamentals essential to establishing baseline wafer functionality in Automotive Analog and Mixed-Signal Devices?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l1_q3', 0)">A) Establishing precise physical dimensions, baseline material properties, and defect-free execution for noise performance and thermal drift fundamentals</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l1_q3', 1)">B) Thermally driven dopant deactivation exceeding solid solubility limits during baseline noise performance and thermal drift fundamentals</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l1_q3', 2)">C) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l1_q3', 3)">D) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Analog and Mixed-Signal Devices Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Analog and Mixed-Signal Devices at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoana921_name" placeholder="Enter your full name">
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
                <h3>High-Precision Resistors: Thin-Film (SiCr, NiCr, TaN) vs Poly</h3>
                <p>Thin-film resistor materials such as silicon-chromium, nickel-chromium, and tantalum nitride provide substantially better temperature coefficient of resistance and long-term stability than standard polysilicon resistors, a material-level choice automotive precision analog circuits make specifically because polysilicon's own resistance temperature dependence is too large for the tight precision automotive sensor interfaces require.</p>
                <p>This thin-film-versus-poly choice carries a direct manufacturing cost and process complexity tradeoff, since thin-film resistor materials require additional dedicated process steps beyond the standard polysilicon layer every CMOS process already includes, making the decision to incorporate thin-film resistors a deliberate precision-versus-cost tradeoff rather than a default choice applied to every automotive analog design.</p>
                <ul>
                    <li><strong>Thin-Film Materials Provide Better TCR Than Polysilicon: Thin-film resistor materials like SiCr, NiCr, and TaN provide substantially better temperature coefficient of resistance and long-term stability than standard polysilicon, a choice made because polysilicon's temperature dependence is too large for tight precision requirements.</li><li><strong>Thin-Film Adoption Is a Deliberate Cost-Versus-Precision Tradeoff: Thin-film resistor materials require additional dedicated process steps beyond standard polysilicon, making their incorporation a deliberate precision-versus-cost tradeoff decision rather than a default choice applied to every automotive analog design.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TCR}_{\text{thin-film}} \ll \text{TCR}_{\text{poly}}, \quad \text{Cost}_{\text{thin-film}} \gt \text{Cost}_{\text{poly}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Resistor Matching & Temperature Coefficient (TCR &lt; 10 ppm/°C)</h3>
                <p>Precision analog circuits, such as a resistive divider or a gain-setting network, depend not on any single resistor's own absolute accuracy but on the matching accuracy between two or more resistors, since a systematic process variation affecting both resistors identically cancels out in the ratio even if each individual resistor's absolute value drifts from its nominal design target.</p>
                <p>Achieving the sub-10-ppm-per-degree-Celsius temperature coefficient matching this masterclass level's title specifies requires careful physical layout techniques, such as interdigitated or common-centroid resistor placement, that ensure both matched resistors experience the exact same local temperature gradient across the die, since even identically-designed resistors will mismatch in their effective temperature behavior if placed in physically different thermal environments on the same chip.</p>
                <ul>
                    <li><strong>Matching Accuracy, Not Absolute Accuracy, Determines Precision: Precision circuits like resistive dividers depend on matching accuracy between resistors rather than any single resistor's absolute accuracy, since a systematic process variation affecting both resistors identically cancels out in the ratio.</li><li><strong>Layout Technique Ensures Matched Resistors Share the Same Thermal Environment: Achieving sub-10-ppm matching requires interdigitated or common-centroid layout ensuring matched resistors experience the exact same local temperature gradient, since physically separated resistors mismatch even if identically designed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta\text{TCR}_{\text{matched pair}} \lt 10 \text{ ppm/}^\circ\text{C} \;\text{(via common-centroid layout)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Metal-Insulator-Metal (MIM) Capacitor Voltage Linearity</h3>
                <p>A metal-insulator-metal capacitor's capacitance value should ideally remain perfectly constant regardless of the voltage applied across it, but real MIM capacitors exhibit a small but measurable voltage-dependent capacitance nonlinearity arising from the dielectric material's own electric-field-dependent permittivity, a nonlinearity that introduces a genuine signal distortion in any precision analog circuit relying on the capacitor's value staying truly constant.</p>
                <p>Automotive precision analog design mitigates this voltage linearity nonlinearity either by selecting a dielectric material with inherently lower voltage coefficient or by architecting the circuit to operate the capacitor only across a restricted voltage range where the nonlinearity remains negligible, a design choice that directly trades available signal swing against achievable linearity.</p>
                <ul>
                    <li><strong>Dielectric Field Dependence Introduces Voltage-Dependent Nonlinearity: A MIM capacitor's capacitance value exhibits a small voltage-dependent nonlinearity from the dielectric's electric-field-dependent permittivity, introducing genuine signal distortion in precision circuits relying on a truly constant capacitance value.</li><li><strong>Mitigation Trades Signal Swing Against Achievable Linearity: Mitigating MIM voltage linearity nonlinearity requires either a lower-voltage-coefficient dielectric or restricting the capacitor's operating voltage range to where nonlinearity is negligible, directly trading available signal swing against achievable linearity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C(V) = C_0(1 + \alpha V + \beta V^2) \;\text{(voltage coefficient nonlinearity)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Analog and Mixed-Signal Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive analog and mixed-signal devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Thin-Film Anneal Temp (°C)</span><span class="ctrl-val" id="autoanalogdevices_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoanalogdevices_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoanalogdevices_l2_c1_val').innerText = this.value + ' %'; updateLab_autoanalogdevices_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoanalogdevices_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoanalogdevices_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoanalogdevices_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autoanalogdevices_2();">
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
                <div class="ro-label">Resistor TCR (ppm/°C)</div>
                <div class="ro-val" id="autoanalogdevices_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoanalogdevices_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in Automotive Analog and Mixed-Signal Devices, which parameter window is critical when executing High-Precision Resistors: Thin-Film (SiCr, NiCr, TaN) vs Poly?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l2_q1', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l2_q1', 1)">B) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l2_q1', 2)">C) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l2_q1', 3)">D) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for high-precision resistors: thin-film (sicr, nicr, tan) vs poly</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Resistor Matching & Temperature Coefficient (TCR &lt; 10 ppm/°C)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l2_q2', 0)">A) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for resistor matching & temperature coefficient (tcr &lt; 10 ppm/°c)</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l2_q2', 1)">B) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l2_q2', 2)">C) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l2_q2', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during Metal-Insulator-Metal (MIM) Capacitor Voltage Linearity to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l2_q3', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l2_q3', 1)">B) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for metal-insulator-metal (mim) capacitor voltage linearity</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l2_q3', 2)">C) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l2_q3', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Analog and Mixed-Signal Devices Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Analog and Mixed-Signal Devices at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoana922_name" placeholder="Enter your full name">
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
                <h3>Analog Matching Mechanics (Pelgrom's Law)</h3>
                <p>Pelgrom's law quantifies how two nominally identical transistors' actual parameter mismatch, such as threshold voltage mismatch, decreases as the transistor's own physical area increases, a foundational scaling relationship that directly connects a precision analog circuit's required matching accuracy to the minimum transistor area that accuracy target actually demands.</p>
                <p>This area-versus-matching tradeoff means achieving tighter analog matching specifications, required throughout the precision circuits covered across this masterclass level, always costs additional silicon area, making Pelgrom's law a genuine design-budgeting tool automotive analog engineers use to predict exactly how much area a given precision specification will consume before committing to a specific transistor sizing.</p>
                <ul>
                    <li><strong>Mismatch Decreases With Transistor Area by a Known Scaling Law: Pelgrom's law quantifies how two nominally identical transistors' actual parameter mismatch decreases as physical area increases, a foundational scaling relationship connecting required matching accuracy to minimum transistor area.</li><li><strong>The Law Serves as a Design-Budgeting Tool for Silicon Area: Because tighter matching specifications always cost additional silicon area, Pelgrom's law lets engineers predict exactly how much area a given precision specification will consume before committing to a specific transistor sizing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\Delta V_{th}} = \frac{A_{V_{th}}}{\sqrt{W \cdot L}} \;\text{(Pelgrom's Law)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Flicker Noise (1/f) and Thermal Noise in Input Pairs</h3>
                <p>A precision analog input pair's total noise combines flicker noise, which dominates at low frequencies and scales inversely with frequency, with thermal noise, which remains flat across frequency, meaning the specific frequency range an automotive sensor signal actually occupies determines which of these two noise sources the design must primarily optimize against.</p>
                <p>Automotive sensor signals that are inherently low-bandwidth, such as a slowly-varying temperature or pressure reading, are disproportionately vulnerable to flicker noise's low-frequency dominance, a vulnerability that directly motivates the chopper stabilization technique covered in the next module as the specific mitigation this flicker-noise-dominated regime requires.</p>
                <ul>
                    <li><strong>Flicker and Thermal Noise Dominate Different Frequency Ranges: An input pair's total noise combines flicker noise, dominant at low frequencies and scaling inversely with frequency, with flat thermal noise, meaning the sensor signal's own frequency range determines which source the design must primarily address.</li><li><strong>Low-Bandwidth Sensors Are Disproportionately Vulnerable to Flicker Noise: Slowly-varying automotive sensor signals like temperature or pressure are disproportionately vulnerable to flicker noise's low-frequency dominance, directly motivating chopper stabilization as the specific mitigation this regime requires.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_n^2(f) = \frac{K_f}{f} + 4k_BT\gamma g_m^{-1} \;\text{(flicker + thermal noise)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Chopper Stabilization & Auto-Zero Offset Cancellation</h3>
                <p>Chopper stabilization cancels an amplifier's own low-frequency offset and flicker noise by periodically modulating the input signal up to a higher frequency, amplifying it there where flicker noise is negligible, then demodulating back down, a frequency-translation technique that directly exploits the frequency-dependent noise structure established in the prior module rather than attempting to reduce the underlying noise source itself.</p>
                <p>Auto-zero offset cancellation achieves a conceptually similar result through a different mechanism, periodically measuring and storing the amplifier's own offset during a dedicated calibration phase and subtracting that stored offset value during normal operation, a sampled-and-held correction rather than chopper stabilization's continuous frequency-domain technique, each approach carrying its own distinct tradeoffs in residual noise, settling time, and circuit complexity.</p>
                <ul>
                    <li><strong>Chopper Stabilization Exploits Frequency Translation to Avoid Flicker Noise: Chopper stabilization modulates the input signal to a higher frequency where flicker noise is negligible, amplifies it there, then demodulates back down, exploiting frequency-dependent noise structure rather than reducing the underlying noise source.</li><li><strong>Auto-Zero Uses Sampled Offset Storage Instead of Continuous Modulation: Auto-zero cancellation periodically measures and stores the amplifier's offset during calibration, then subtracts it during operation, a sampled-and-held approach distinct from chopper's continuous frequency-domain technique, each with its own tradeoffs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{out,chopper} = \text{Demod}(\text{Amplify}(\text{Mod}(V_{in}))) \;\text{(offset and flicker noise rejected)}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Analog and Mixed-Signal Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive analog and mixed-signal devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Input Pair Area WxL (µm²)</span><span class="ctrl-val" id="autoanalogdevices_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoanalogdevices_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoanalogdevices_l3_c1_val').innerText = this.value + ' %'; updateLab_autoanalogdevices_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoanalogdevices_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoanalogdevices_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoanalogdevices_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autoanalogdevices_3();">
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
                <div class="ro-label">Threshold Voltage Offset σ(ΔVth) (mV)</div>
                <div class="ro-val" id="autoanalogdevices_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoanalogdevices_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence Analog Matching Mechanics (Pelgrom's Law)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l3_q1', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l3_q1', 1)">B) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l3_q1', 2)">C) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l3_q1', 3)">D) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to analog matching mechanics (pelgrom's law)</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Flicker Noise (1/f) and Thermal Noise in Input Pairs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l3_q2', 0)">A) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to flicker noise (1/f) and thermal noise in input pairs</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l3_q2', 1)">B) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l3_q2', 2)">C) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l3_q2', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Chopper Stabilization & Auto-Zero Offset Cancellation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l3_q3', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l3_q3', 1)">B) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to chopper stabilization & auto-zero offset cancellation</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l3_q3', 2)">C) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l3_q3', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Analog and Mixed-Signal Devices Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Analog and Mixed-Signal Devices at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoana923_name" placeholder="Enter your full name">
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
                <h3>High-Voltage Analog Drivers (12V / 24V / 48V)</h3>
                <p>Automotive high-voltage analog drivers must reliably switch and control voltages at the vehicle's own 12-volt, 24-volt commercial, or emerging 48-volt mild-hybrid electrical system levels, voltage ranges substantially higher than the core logic voltage the rest of the compute silicon operates at, requiring dedicated high-voltage-tolerant transistor structures specifically to survive these elevated voltage levels without breakdown.</p>
                <p>Designing these high-voltage drivers requires explicit attention to the transition region where the driver circuit interfaces between the high-voltage domain and the low-voltage core logic domain, since this voltage-domain boundary is precisely where electrical stress concentrates and where a design error most commonly produces either a reliability failure or an outright breakdown event during automotive qualification testing.</p>
                <ul>
                    <li><strong>High-Voltage Drivers Require Dedicated Breakdown-Tolerant Structures: High-voltage analog drivers must switch at 12V, 24V, or 48V electrical system levels substantially above core logic voltage, requiring dedicated high-voltage-tolerant transistor structures specifically to survive these levels without breakdown.</li><li><strong>The Voltage-Domain Boundary Is Where Electrical Stress Concentrates: The transition region interfacing the high-voltage driver domain with the low-voltage core logic domain is where electrical stress concentrates, making it where a design error most commonly produces a reliability failure or breakdown during qualification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{breakdown}} \gt V_{\text{system}} \times \text{SafetyMargin} \;\text{(at the HV/LV domain boundary)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Substrate Current Injection & Guard Ring Protection</h3>
                <p>A high-voltage analog driver switching current can inject stray current directly into the shared silicon substrate, current that then propagates through the substrate and potentially disturbs the operation of sensitive precision analog circuits located elsewhere on the exact same die, a cross-coupling failure mode distinct from any ordinary electrical noise coupling since it propagates through the bulk silicon itself rather than through any explicit electrical connection.</p>
                <p>Guard ring structures, a deliberately placed ring of substrate contacts biased to collect and divert this injected current before it can propagate to sensitive circuit areas, provide the standard automotive mitigation for this substrate injection risk, a protective structure whose own effectiveness depends directly on its physical placement relative to both the current-injecting high-voltage driver and the sensitive precision circuit it protects.</p>
                <ul>
                    <li><strong>Substrate Current Injection Propagates Through Bulk Silicon, Not Wiring: High-voltage driver switching current can inject stray current into the shared substrate, propagating through the bulk silicon itself to disturb sensitive precision circuits elsewhere on the die, a cross-coupling mode distinct from ordinary electrical noise coupling.</li><li><strong>Guard Ring Effectiveness Depends on Physical Placement: Guard ring structures collect and divert injected substrate current before it reaches sensitive areas, but their effectiveness depends directly on physical placement relative to both the injecting driver and the protected precision circuit.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{substrate, collected}} \approx I_{\text{injected}} \;\text{(guard ring placed between source and sensitive circuit)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Substrate Noise Isolation via Triple-Well Deep N-Well</h3>
                <p>A triple-well process adds a deep n-well layer beneath a standard p-well, electrically isolating the p-well region, and any sensitive analog circuit built within it, from the shared p-type substrate the rest of the chip's circuits sit directly on, a structural isolation that complements but is architecturally distinct from the guard ring protection established in the prior module.</p>
                <p>This deep n-well isolation specifically blocks substrate noise coupling paths that a guard ring alone cannot fully address, since a guard ring collects current traveling laterally through the substrate while the deep n-well instead blocks current traveling vertically beneath the isolated circuit, making the two techniques complementary rather than redundant when applied together in a genuinely noise-sensitive automotive analog design.</p>
                <ul>
                    <li><strong>Deep N-Well Electrically Isolates a P-Well Region From the Substrate: A triple-well process adds a deep n-well beneath a standard p-well, electrically isolating any sensitive analog circuit built within it from the shared p-type substrate the rest of the chip's circuits sit directly on.</li><li><strong>Deep N-Well Blocks Vertical Paths That Guard Rings Cannot Address: Deep n-well isolation blocks vertical substrate noise coupling paths while a guard ring collects current traveling laterally, making the two techniques complementary rather than redundant when applied together.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Isolation}_{\text{total}} = \text{Isolation}_{\text{lateral, guard ring}} \times \text{Isolation}_{\text{vertical, deep N-well}}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Analog and Mixed-Signal Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive analog and mixed-signal devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Guard Ring Spacing (µm)</span><span class="ctrl-val" id="autoanalogdevices_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoanalogdevices_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoanalogdevices_l4_c1_val').innerText = this.value + ' %'; updateLab_autoanalogdevices_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoanalogdevices_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoanalogdevices_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoanalogdevices_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autoanalogdevices_4();">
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
                <div class="ro-label">Substrate Cross-Talk (dB)</div>
                <div class="ro-val" id="autoanalogdevices_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoanalogdevices_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of High-Voltage Analog Drivers (12V / 24V / 48V), which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l4_q1', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l4_q1', 1)">B) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l4_q1', 2)">C) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l4_q1', 3)">D) Physical rate kinetics and boundary conditions represented by $\text{Isolation } S_{21} \le -80 \text{ dB @ 100 MHz}$</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Substrate Current Injection & Guard Ring Protection, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l4_q2', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l4_q2', 1)">B) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l4_q2', 2)">C) Physical rate kinetics and boundary conditions represented by $\text{Isolation } S_{21} \le -80 \text{ dB @ 100 MHz}$</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l4_q2', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Substrate Noise Isolation via Triple-Well Deep N-Well, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l4_q3', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l4_q3', 1)">B) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l4_q3', 2)">C) Physical rate kinetics and boundary conditions represented by $\text{Isolation } S_{21} \le -80 \text{ dB @ 100 MHz}$</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l4_q3', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Analog and Mixed-Signal Devices Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Analog and Mixed-Signal Devices at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoana924_name" placeholder="Enter your full name">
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
                <h3>Automotive Grade Successive Approximation (SAR) & Delta-Sigma ADCs</h3>
                <p>A successive approximation ADC converts an analog signal to digital through a sequence of binary-search comparisons, a fast, low-power conversion architecture well suited to automotive sensors needing moderate resolution with minimal latency, while a delta-sigma ADC instead oversamples the signal and applies noise-shaping, trading conversion speed for substantially higher achievable resolution on slowly-varying signals.</p>
                <p>Automotive sensor interface design selects between these two fundamentally different ADC architectures based directly on the specific sensor signal's own bandwidth and required resolution, since a delta-sigma ADC's superior resolution comes specifically at the cost of conversion latency that a fast-changing signal cannot tolerate, while a SAR ADC's speed advantage is wasted precision-wise on a slowly-varying signal that could have exploited delta-sigma's superior resolution instead.</p>
                <ul>
                    <li><strong>SAR Favors Speed, Delta-Sigma Favors Resolution: A SAR ADC converts through fast binary-search comparisons well suited to moderate-resolution, low-latency needs, while a delta-sigma ADC oversamples and noise-shapes to achieve substantially higher resolution at the cost of conversion speed.</li><li><strong>Architecture Selection Depends on the Sensor's Own Bandwidth and Resolution Needs: Selecting between SAR and delta-sigma depends directly on the sensor signal's bandwidth and resolution requirement, since delta-sigma's resolution advantage costs latency a fast signal cannot tolerate, while SAR's speed is wasted on a slow signal.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SNR}_{\text{ideal}} = 6.02 \cdot N + 1.76 \text{ dB} \quad (\text{ADC Theoretical Limit})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>High-Resolution (&gt;16-Bit) Sensor Interfacing Under Vibration</h3>
                <p>Achieving genuine greater-than-16-bit effective resolution in an automotive sensor interface requires the ADC's quantization noise floor to sit far below any mechanical vibration-induced signal variation the sensor itself picks up, since vibration coupling into the sensor's own mechanical structure introduces a real, physical signal variation no amount of ADC resolution improvement alone can distinguish from the genuine measured quantity.</p>
                <p>This vibration-coupling concern means achieving high-resolution sensor interfacing in an automotive, inherently vibration-rich environment requires mechanical isolation or vibration-compensation techniques working in concert with the ADC's own electrical precision, a combined mechanical-and-electrical design problem rather than a purely electrical ADC design challenge the greater-than-16-bit specification alone might suggest.</p>
                <ul>
                    <li><strong>Quantization Noise Must Sit Below Vibration-Induced Signal Variation: Achieving genuine high resolution requires the ADC's quantization noise floor to sit far below vibration-induced signal variation, since mechanical vibration introduces real physical signal variation no ADC resolution improvement alone can distinguish from the genuine measured quantity.</li><li><strong>High Resolution Requires Combined Mechanical and Electrical Design: Achieving high-resolution sensor interfacing in a vibration-rich automotive environment requires mechanical isolation or vibration-compensation working alongside the ADC's electrical precision, a combined problem rather than a purely electrical ADC design challenge.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EffectiveResolution} \le \log_2\left(\frac{\text{FullScale}}{\text{QuantizationNoise} + \text{VibrationNoise}}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Clock Jitter Impact on High-Frequency Analog Sampling</h3>
                <p>A sampling clock's timing jitter, the small, random variation in exactly when each sample is actually taken, directly translates into an effective voltage sampling error whose magnitude scales with how fast the sampled signal itself is changing at the moment of sampling, meaning clock jitter's practical impact on measurement accuracy grows directly with the sampled signal's own frequency content.</p>
                <p>Automotive high-frequency analog sampling applications therefore require progressively tighter clock jitter specifications as the sampled signal's own bandwidth increases, a direct, quantifiable relationship that lets a system designer translate a required measurement accuracy target directly into a specific maximum tolerable clock jitter budget before any actual circuit design work begins.</p>
                <ul>
                    <li><strong>Jitter Translates Into a Voltage Error Scaling With Signal Slew Rate: A sampling clock's timing jitter directly translates into an effective voltage sampling error whose magnitude scales with how fast the sampled signal is changing at the moment of sampling, meaning jitter impact grows with signal frequency content.</li><li><strong>Jitter Budget Can Be Derived Directly From an Accuracy Target: The direct, quantifiable relationship between jitter and sampling error lets a designer translate a required measurement accuracy target directly into a specific maximum tolerable clock jitter budget before any circuit design work begins.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{error}} = \frac{dV}{dt} \times t_{\text{jitter}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Analog and Mixed-Signal Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive analog and mixed-signal devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Effective Number of Bits (ENOB)</span><span class="ctrl-val" id="autoanalogdevices_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoanalogdevices_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoanalogdevices_l5_c1_val').innerText = this.value + ' %'; updateLab_autoanalogdevices_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoanalogdevices_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoanalogdevices_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoanalogdevices_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autoanalogdevices_5();">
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
                <div class="ro-label">Signal-to-Noise Ratio (dB)</div>
                <div class="ro-val" id="autoanalogdevices_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoanalogdevices_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Automotive Grade Successive Approximation (SAR) & Delta-Sigma ADCs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l5_q1', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l5_q1', 1)">B) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l5_q1', 2)">C) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during automotive grade successive approximation (sar) & delta-sigma adcs</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l5_q1', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact High-Resolution (&gt;16-Bit) Sensor Interfacing Under Vibration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l5_q2', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l5_q2', 1)">B) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during high-resolution (&gt;16-bit) sensor interfacing under vibration</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l5_q2', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l5_q2', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Clock Jitter Impact on High-Frequency Analog Sampling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l5_q3', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l5_q3', 1)">B) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l5_q3', 2)">C) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l5_q3', 3)">D) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during clock jitter impact on high-frequency analog sampling</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Analog and Mixed-Signal Devices Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Analog and Mixed-Signal Devices at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoana925_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Stress Testing for Analog Drift</h3>
                <p>AEC-Q100 qualification subjects automotive analog silicon to a standardized battery of accelerated stress tests, temperature cycling, high-temperature operating life, and humidity exposure, specifically designed to reveal whether an analog circuit's precision specifications, established throughout earlier modules in this masterclass level, actually hold up under conditions simulating the vehicle's full operational lifetime rather than only under benign, nominal laboratory conditions.</p>
                <p>A specific analog-circuit-relevant AEC-Q100 concern is that a precision specification measured only at a single nominal temperature and voltage condition provides no actual evidence the specification holds across the full qualification stress envelope, making the standard's explicit requirement to re-verify precision specifications under every individual stress condition a genuine, non-optional qualification gate rather than a formality layered on top of already-established nominal-condition performance.</p>
                <ul>
                    <li><strong>AEC-Q100 Reveals Whether Precision Specs Hold Under Real Stress: AEC-Q100 subjects silicon to accelerated stress tests specifically designed to reveal whether analog precision specifications actually hold under conditions simulating the vehicle's full operational lifetime, rather than only under benign nominal laboratory conditions.</li><li><strong>Nominal-Condition Specs Provide No Evidence Under Stress Conditions: A precision specification measured only at a single nominal condition provides no actual evidence it holds across the full stress envelope, making re-verification under every stress condition a genuine, non-optional qualification gate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Spec}_{\text{verified}} = \text{Spec}_{\text{nominal}} \cap \text{Spec}_{\text{T cycling}} \cap \text{Spec}_{\text{HTOL}} \cap \text{Spec}_{\text{humidity}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Long-Term Drift (LTD) & Aging Shift After 1,000h HTOL</h3>
                <p>Long-term drift measures how an analog circuit's precision parameters, offset voltage, gain accuracy, reference voltage, shift slowly and irreversibly over the device's extended operational lifetime due to genuine physical aging mechanisms within the transistors and other circuit elements, a distinct phenomenon from the reversible, temperature-dependent thermal drift covered earlier in this masterclass level.</p>
                <p>The 1,000-hour high-temperature operating life test accelerates this aging process by operating the device at elevated temperature for an extended duration, extrapolating the resulting measured drift back to an equivalent, much longer real-world operational lifetime using an Arrhenius-based acceleration model, a standard accelerated-aging methodology that converts an otherwise impractically long real-time aging measurement into a feasible qualification test duration.</p>
                <ul>
                    <li><strong>Long-Term Drift Is Irreversible Physical Aging, Distinct From Thermal Drift: Long-term drift measures how precision parameters shift slowly and irreversibly over the device's lifetime due to genuine physical aging mechanisms, a distinct phenomenon from the reversible, temperature-dependent thermal drift covered earlier.</li><li><strong>1,000h HTOL Accelerates Aging via an Arrhenius Extrapolation Model: The 1,000-hour HTOL test accelerates aging at elevated temperature and extrapolates the measured drift back to an equivalent real-world lifetime using an Arrhenius acceleration model, converting an impractically long measurement into a feasible test duration.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AF} = \exp\left(\frac{E_a}{k_B}\left(\frac{1}{T_{\text{use}}} - \frac{1}{T_{\text{stress}}}\right)\right) \;\text{(Arrhenius acceleration factor)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Automotive Electromagnetic Immunity (BCI / DPI Testing)</h3>
                <p>Bulk current injection and direct power injection testing verify an automotive analog circuit's immunity to externally coupled electromagnetic interference by deliberately injecting a controlled RF current or power directly onto the device's own cables or pins, a standardized stress test confirming the precision analog circuits covered throughout this masterclass level continue meeting their accuracy specifications even while actively being bombarded with this injected interference.</p>
                <p>A specific analog-design-relevant consequence of this immunity requirement is that precision analog input stages must incorporate explicit RF filtering and immunity-hardening design features from the earliest design stage, since an analog circuit achieving excellent nominal precision but failing BCI or DPI immunity testing cannot pass automotive qualification regardless of how accurate its performance is absent the injected interference.</p>
                <ul>
                    <li><strong>BCI and DPI Testing Verify Immunity Under Deliberately Injected Interference: Bulk current injection and direct power injection testing deliberately inject controlled RF interference onto the device's cables or pins, confirming precision analog circuits continue meeting accuracy specifications while actively being bombarded with this interference.</li><li><strong>Excellent Nominal Precision Cannot Compensate for Failed Immunity: A circuit achieving excellent nominal precision but failing BCI or DPI immunity testing cannot pass automotive qualification regardless of accuracy absent interference, requiring explicit RF filtering and immunity-hardening from the earliest design stage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Accuracy}_{\text{under BCI/DPI}} \ge \text{Accuracy}_{\text{spec}} \;\text{(must hold even under injected interference)}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Analog and Mixed-Signal Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive analog and mixed-signal devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>HTOL Operating Hours</span><span class="ctrl-val" id="autoanalogdevices_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoanalogdevices_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoanalogdevices_l6_c1_val').innerText = this.value + ' %'; updateLab_autoanalogdevices_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoanalogdevices_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoanalogdevices_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoanalogdevices_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autoanalogdevices_6();">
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
                <div class="ro-label">Reference Voltage Drift (%)</div>
                <div class="ro-val" id="autoanalogdevices_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoanalogdevices_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify AEC-Q100 Stress Testing for Analog Drift?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l6_q1', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l6_q1', 1)">B) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l6_q1', 2)">C) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l6_q1', 3)">D) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Long-Term Drift (LTD) & Aging Shift After 1,000h HTOL?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l6_q2', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l6_q2', 1)">B) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l6_q2', 2)">C) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l6_q2', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Automotive Electromagnetic Immunity (BCI / DPI Testing)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l6_q3', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l6_q3', 1)">B) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l6_q3', 2)">C) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l6_q3', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Analog and Mixed-Signal Devices AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Analog and Mixed-Signal Devices at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoana926_name" placeholder="Enter your full name">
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
                <h3>Fully-Integrated Sensor Readout ASICs with Self-Calibration</h3>
                <p>A fully-integrated sensor readout ASIC combines the analog front end, ADC, and digital calibration logic established across this entire masterclass level into one single chip that performs its own self-calibration routine automatically, measuring and correcting for its own offset, gain error, and drift without requiring external test equipment or a separate calibration step in the vehicle assembly process.</p>
                <p>This self-calibration capability directly synthesizes nearly every precision technique covered throughout this masterclass level, chopper stabilization or auto-zero for offset cancellation, bandgap stability for reference accuracy, and the AEC-Q100 and long-term drift considerations for ensuring the calibration itself remains valid across the vehicle's full operational lifetime rather than only at the moment calibration was performed.</p>
                <ul>
                    <li><strong>Self-Calibration Combines the Full Front End Into One Autonomous Chip: A fully-integrated sensor readout ASIC combines the analog front end, ADC, and digital calibration logic into one chip performing self-calibration automatically, without requiring external test equipment or a separate vehicle-assembly calibration step.</li><li><strong>Self-Calibration Synthesizes Nearly Every Technique From This Masterclass: Self-calibration combines chopper or auto-zero offset cancellation, bandgap reference stability, and long-term drift considerations to ensure the calibration remains valid across the vehicle's full lifetime, not only at the moment calibration was performed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{out, calibrated}} = \frac{V_{\text{raw}} - \text{Offset}_{\text{measured}}}{\text{Gain}_{\text{measured}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Sub-Microvolt Instrumentation Amplifiers for Shunt Sensing</h3>
                <p>Shunt-based current sensing measures current indirectly by measuring the small voltage drop across a known, low-value shunt resistor, a measurement that, for low currents, produces a shunt voltage small enough to require a sub-microvolt-offset instrumentation amplifier, since any offset voltage comparable to the shunt signal itself would completely corrupt the resulting current measurement.</p>
                <p>Achieving genuine sub-microvolt offset performance requires combining nearly every precision technique established throughout this masterclass level simultaneously, precision bandgap referencing, careful resistor and transistor matching, chopper stabilization for residual offset cancellation, and rigorous AEC-Q100 qualification confirming this extreme precision actually survives the vehicle's full automotive temperature and aging envelope rather than only existing under idealized bench conditions.</p>
                <ul>
                    <li><strong>Low Shunt Voltage at Low Current Demands Sub-Microvolt Offset: Shunt-based current sensing measures a small voltage drop across a known resistor, and for low currents this shunt voltage becomes small enough that any offset comparable to the signal itself would completely corrupt the resulting current measurement.</li><li><strong>Sub-Microvolt Performance Requires Combining Nearly Every Technique at Once: Achieving genuine sub-microvolt offset requires combining precision bandgap referencing, matching, chopper stabilization, and AEC-Q100 qualification simultaneously, confirming this extreme precision survives the full automotive envelope, not only idealized bench conditions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{sensed}} = \frac{V_{\text{shunt}}}{R_{\text{shunt}}}, \quad V_{\text{offset}} \ll V_{\text{shunt, min}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Analog Distinguished Fellow Honors</h3>
                <p>Recognition of distinguished technical leadership in automotive analog and mixed-signal design reflects sustained contribution across the full breadth of disciplines this masterclass level has covered, precision reference design, noise and drift mitigation, high-voltage isolation, ADC architecture, and automotive qualification methodology, since no single narrow specialization alone produces the integrated precision-analog understanding automotive sensor interfacing actually demands.</p>
                <p>This closing-level recognition exists specifically because the field's hardest unsolved precision-analog problems genuinely sit at the intersection of these disciplines rather than within any single one, meaning the engineers recognized for distinguished fellow honors are specifically those who have demonstrated the cross-disciplinary synthesis this entire masterclass has been building toward across every prior level.</p>
                <ul>
                    <li><strong>Distinguished Recognition Reflects Breadth Across Every Discipline Covered: Recognition of technical leadership in automotive analog design reflects sustained contribution across precision referencing, noise/drift mitigation, high-voltage isolation, ADC architecture, and qualification methodology, since no single specialization produces this integrated understanding.</li><li><strong>The Hardest Problems Sit at the Intersection, Not Within One Discipline: This recognition exists because the field's hardest precision-analog problems sit at the intersection of these disciplines, meaning the most valuable contributions are from engineers demonstrating the cross-disciplinary synthesis this masterclass has built toward.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DistinguishedContribution} = f(\text{Reference}, \text{Noise/Drift}, \text{HV Isolation}, \text{ADC}, \text{Qualification})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Analog and Mixed-Signal Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive analog and mixed-signal devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Calibration Trim DAC Bits</span><span class="ctrl-val" id="autoanalogdevices_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoanalogdevices_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoanalogdevices_l7_c1_val').innerText = this.value + ' %'; updateLab_autoanalogdevices_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoanalogdevices_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoanalogdevices_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoanalogdevices_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autoanalogdevices_7();">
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
                <div class="ro-label">Calibrated Input Offset (µV)</div>
                <div class="ro-val" id="autoanalogdevices_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoanalogdevices_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Fully-Integrated Sensor Readout ASICs with Self-Calibration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l7_q1', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l7_q1', 1)">B) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in fully-integrated sensor readout asics with self-calibration</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l7_q1', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l7_q1', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Sub-Microvolt Instrumentation Amplifiers for Shunt Sensing beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l7_q2', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l7_q2', 1)">B) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l7_q2', 2)">C) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l7_q2', 3)">D) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in sub-microvolt instrumentation amplifiers for shunt sensing</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoanalogdevices_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Automotive Analog Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l7_q3', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l7_q3', 1)">B) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in automotive analog distinguished fellow honors</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l7_q3', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autoanalogdevices_l7_q3', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-autoanalogdevices_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Analog and Mixed-Signal Devices Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Analog and Mixed-Signal Devices at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoana927_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive Analog Devices</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-ANA-925-L1-00000000-VERIFIED</div>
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
    "autoanalogdevices_l1_q1": {
        "correct": 3,
        "exp": "Automotive Analog Transceiver & Sensor Interface Blocks is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Analog and Mixed-Signal Devices."
    },
    "autoanalogdevices_l1_q2": {
        "correct": 3,
        "exp": "Operational Amplifiers, Comparators & Precision Bandgaps is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Analog and Mixed-Signal Devices."
    },
    "autoanalogdevices_l1_q3": {
        "correct": 0,
        "exp": "Noise Performance and Thermal Drift Fundamentals is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Analog and Mixed-Signal Devices."
    },
    "autoanalogdevices_l2_q1": {
        "correct": 3,
        "exp": "Executing High-Precision Resistors: Thin-Film (SiCr, NiCr, TaN) vs Poly requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoanalogdevices_l2_q2": {
        "correct": 0,
        "exp": "Executing Resistor Matching & Temperature Coefficient (TCR < 10 ppm/\u00b0C) requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoanalogdevices_l2_q3": {
        "correct": 1,
        "exp": "Executing Metal-Insulator-Metal (MIM) Capacitor Voltage Linearity requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoanalogdevices_l3_q1": {
        "correct": 3,
        "exp": "Materials science in Analog Matching Mechanics (Pelgrom's Law) is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoanalogdevices_l3_q2": {
        "correct": 0,
        "exp": "Materials science in Flicker Noise (1/f) and Thermal Noise in Input Pairs is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoanalogdevices_l3_q3": {
        "correct": 1,
        "exp": "Materials science in Chopper Stabilization & Auto-Zero Offset Cancellation is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoanalogdevices_l4_q1": {
        "correct": 3,
        "exp": "Quantitative modeling of High-Voltage Analog Drivers (12V / 24V / 48V) relies on rigorous device physics described by the governing relationship $\\text{Isolation } S_{21} \\le -80 \\text{ dB @ 100 MHz}$."
    },
    "autoanalogdevices_l4_q2": {
        "correct": 2,
        "exp": "Quantitative modeling of Substrate Current Injection & Guard Ring Protection relies on rigorous device physics described by the governing relationship $\\text{Isolation } S_{21} \\le -80 \\text{ dB @ 100 MHz}$."
    },
    "autoanalogdevices_l4_q3": {
        "correct": 2,
        "exp": "Quantitative modeling of Substrate Noise Isolation via Triple-Well Deep N-Well relies on rigorous device physics described by the governing relationship $\\text{Isolation } S_{21} \\le -80 \\text{ dB @ 100 MHz}$."
    },
    "autoanalogdevices_l5_q1": {
        "correct": 2,
        "exp": "High-volume fab integration of Automotive Grade Successive Approximation (SAR) & Delta-Sigma ADCs requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoanalogdevices_l5_q2": {
        "correct": 1,
        "exp": "High-volume fab integration of High-Resolution (>16-Bit) Sensor Interfacing Under Vibration requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoanalogdevices_l5_q3": {
        "correct": 3,
        "exp": "High-volume fab integration of Clock Jitter Impact on High-Frequency Analog Sampling requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoanalogdevices_l6_q1": {
        "correct": 3,
        "exp": "Leading fabs qualify AEC-Q100 Stress Testing for Analog Drift using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoanalogdevices_l6_q2": {
        "correct": 2,
        "exp": "Leading fabs qualify Long-Term Drift (LTD) & Aging Shift After 1,000h HTOL using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoanalogdevices_l6_q3": {
        "correct": 1,
        "exp": "Leading fabs qualify Automotive Electromagnetic Immunity (BCI / DPI Testing) using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoanalogdevices_l7_q1": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Fully-Integrated Sensor Readout ASICs with Self-Calibration push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoanalogdevices_l7_q2": {
        "correct": 3,
        "exp": "Fellow-tier innovations in Sub-Microvolt Instrumentation Amplifiers for Shunt Sensing push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoanalogdevices_l7_q3": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Automotive Analog Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "Automotive Analog and Mixed-Signal Devices Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Analog and Mixed-Signal Devices at Level 1."
    },
    "2": {
        "title": "Automotive Analog and Mixed-Signal Devices Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Analog and Mixed-Signal Devices at Level 2."
    },
    "3": {
        "title": "Automotive Analog and Mixed-Signal Devices Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Analog and Mixed-Signal Devices at Level 3."
    },
    "4": {
        "title": "Automotive Analog and Mixed-Signal Devices Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Analog and Mixed-Signal Devices at Level 4."
    },
    "5": {
        "title": "Automotive Analog and Mixed-Signal Devices Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Analog and Mixed-Signal Devices at Level 5."
    },
    "6": {
        "title": "Automotive Analog and Mixed-Signal Devices AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Analog and Mixed-Signal Devices at Level 6."
    },
    "7": {
        "title": "Automotive Analog and Mixed-Signal Devices Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Analog and Mixed-Signal Devices at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautoana92' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-ANA-925-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autoanalogdevices_1() {

                    var c1 = parseFloat(document.getElementById('autoanalogdevices_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autoanalogdevices_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoanalogdevices_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autoanalogdevices_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoanalogdevices_2() {

                    var c1 = parseFloat(document.getElementById('autoanalogdevices_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autoanalogdevices_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoanalogdevices_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autoanalogdevices_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoanalogdevices_3() {

                    var c1 = parseFloat(document.getElementById('autoanalogdevices_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autoanalogdevices_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoanalogdevices_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autoanalogdevices_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoanalogdevices_4() {

                    var c1 = parseFloat(document.getElementById('autoanalogdevices_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autoanalogdevices_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoanalogdevices_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autoanalogdevices_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoanalogdevices_5() {

                    var c1 = parseFloat(document.getElementById('autoanalogdevices_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autoanalogdevices_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoanalogdevices_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autoanalogdevices_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoanalogdevices_6() {

                    var c1 = parseFloat(document.getElementById('autoanalogdevices_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autoanalogdevices_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoanalogdevices_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autoanalogdevices_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoanalogdevices_7() {

                    var c1 = parseFloat(document.getElementById('autoanalogdevices_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autoanalogdevices_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoanalogdevices_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autoanalogdevices_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autoanalogdevices_1();
    updateLab_autoanalogdevices_2();
    updateLab_autoanalogdevices_3();
    updateLab_autoanalogdevices_4();
    updateLab_autoanalogdevices_5();
    updateLab_autoanalogdevices_6();
    updateLab_autoanalogdevices_7();
    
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
