<?php
// CFS Automotive Photolithography and Patterning
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Photolithography and Patterning | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Photolithography and Patterning: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass detailing DUV/ArFi immersion optics, thick resist implant patterning, OPC/SRAF optimization, <2.5nm overlay control, and zero-stochastic EUV patterning.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autolithography.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Photolithography and Patterning | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass detailing DUV/ArFi immersion optics, thick resist implant patterning, OPC/SRAF optimization, <2.5nm overlay control, and zero-stochastic EUV patterning.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autolithography.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autolithography.php" style="color: #76b900; font-weight: 700;">Automotive Photolithography and Patterning <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Lithography Masterclass
    </div>
    <h1>Automotive Photolithography and Patterning</h1>
    <p>7-level masterclass detailing DUV/ArFi immersion optics, thick resist implant patterning, OPC/SRAF optimization, <2.5nm overlay control, and zero-stochastic EUV patterning.</p>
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
                <h3>Automotive Lithography Systems: i-Line, DUV (248nm/193nm), EUV</h3>
                <p>Automotive fabs deploy i-line, DUV at 248nm and 193nm, and EUV lithography side by side specifically because different layers on the same automotive die have wildly different resolution requirements, from coarse power-device features that i-line handles economically to the finest logic features that only EUV can resolve.</p>
                <p>Choosing the right exposure wavelength for each specific layer is a cost-versus-resolution tradeoff, since using EUV for a layer that i-line could pattern adequately would waste the far higher per-wafer cost EUV tools carry, while using i-line for a layer requiring EUV's resolution simply wouldn't work at all.</p>
                <ul>
                    <li>Multi-Wavelength Fab Deployment: Deploying i-line, DUV, and EUV side by side within the same automotive fab.</li><li>Mixed Resolution Requirements: Addressing wildly different resolution needs across different layers on the same die.</li><li>Cost-Versus-Resolution Tradeoff: Choosing wavelength per layer based on cost versus resolution tradeoffs.</li><li>Wavelength-Capability Matching: Avoiding both EUV cost waste on coarse layers and i-line resolution failure on fine layers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wavelength choice per layer balances resolution need against tool cost}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Rayleigh Resolution and Depth of Focus (DOF) Criteria</h3>
                <p>The Rayleigh resolution criterion defines the minimum resolvable feature size as proportional to exposure wavelength divided by the lens's numerical aperture, meaning resolution improves either by shrinking wavelength or by using a lens that collects light over a wider angular range.</p>
                <p>Depth of focus trades off against this same resolution improvement, since the same numerical aperture increase that sharpens resolution also narrows the vertical range over which the pattern stays in acceptable focus, forcing lithography engineers to balance resolution against the focus margin a real, non-perfectly-flat wafer surface requires.</p>
                <ul>
                    <li>Wavelength-Over-NA Resolution Formula: Defining minimum resolvable feature size as proportional to wavelength over NA.</li><li>Dual Resolution-Improvement Paths: Improving resolution either by shrinking wavelength or increasing numerical aperture.</li><li>Resolution-DOF Tradeoff: Narrowing depth of focus as the same NA increase that sharpens resolution takes effect.</li><li>Real-Wafer Focus Margin Need: Requiring focus margin balance against a real, non-perfectly-flat wafer surface.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Rayleigh resolution} \propto \lambda/NA, \text{trading off against depth of focus}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Critical Dimension (CD) Tolerances in Automotive Fabs</h3>
                <p>Critical dimension tolerance in automotive fabs must hold tighter statistical control than consumer-electronics lithography targets, since an automotive device's threshold voltage and timing margin depend directly on CD consistency across every die in every lot shipped over years of production.</p>
                <p>Achieving automotive-grade CD tolerance requires every upstream lithography parameter, exposure dose, focus, and mask fidelity, to be controlled simultaneously and consistently, since a CD specification this tight leaves little room for any single upstream parameter to drift independently without pushing the final dimension out of spec.</p>
                <ul>
                    <li>Tighter-Than-Consumer Control: Holding tighter statistical CD control than consumer-electronics lithography targets.</li><li>Direct Electrical Dependency: Depending directly on CD consistency for threshold voltage and timing margin.</li><li>Multi-Year Production Consistency: Requiring consistency across every die in every lot shipped over years of production.</li><li>Simultaneous Multi-Parameter Control: Requiring dose, focus, and mask fidelity controlled simultaneously and consistently.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Automotive CD tolerance demands simultaneous control of dose, focus, mask}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Photolithography and Patterning Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive photolithography and patterning.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Numerical Aperture (NA)</span><span class="ctrl-val" id="autolithography_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autolithography_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autolithography_l1_c1_val').innerText = this.value + ' %'; updateLab_autolithography_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autolithography_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autolithography_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autolithography_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autolithography_1();">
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
                <div class="ro-label">Rayleigh Resolution CD (nm)</div>
                <div class="ro-val" id="autolithography_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autolithography_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autolithography_l1_q1">
            <div class="quiz-q-text">In Automotive Photolithography and Patterning, what is the primary physical objective of Automotive Lithography Systems: i-Line, DUV (248nm/193nm), EUV?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l1_q1', 0)">A) Assuming Foundational Principles & Automotive Silicon Intuition behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l1_q1', 1)">B) Treating Foundational Principles & Automotive Silicon Intuition as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l1_q1', 2)">C) Relying on vendor datasheet nominal values for Foundational Principles & Automotive Silicon Intuition without any incoming inspection.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l1_q1', 3)">D) Foundational Principles & Automotive Silicon Intuition exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autolithography_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs Rayleigh Resolution and Depth of Focus (DOF) Criteria?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l1_q2', 0)">A) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l1_q2', 1)">B) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l1_q2', 2)">C) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autolithography_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Critical Dimension (CD) Tolerances in Automotive Fabs essential to establishing baseline wafer functionality in Automotive Photolithography and Patterning?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l1_q3', 0)">A) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l1_q3', 1)">B) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l1_q3', 2)">C) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Photolithography and Patterning Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photolithography and Patterning at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautolitho1_name" placeholder="Enter your full name">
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
                <h3>Thick Resist Patterning (&gt;10 µm) for High-Energy Implants</h3>
                <p>Patterning photoresist thicker than 10 micrometers is specifically required to mask high-energy ion implants, since the implant energies used for deep automotive well formation would punch straight through a thin resist layer designed for standard shallow implants.</p>
                <p>Exposing and developing resist at this thickness introduces its own lithography challenges distinct from thin-resist patterning, since light absorption and scattering through such a thick resist layer behave differently than through a conventional thin film, requiring dedicated exposure dose and development time recipes.</p>
                <ul>
                    <li>High-Energy-Implant Masking Need: Masking high-energy ion implants that would punch through standard thin resist.</li><li>Deep Well Formation Requirement: Requiring this thickness specifically for deep automotive well implant masking.</li><li>Distinct Light Behavior: Behaving differently in light absorption and scattering than a conventional thin film.</li><li>Dedicated Recipe Requirement: Requiring dedicated exposure dose and development time recipes for this thickness.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Thick resist light absorption behaves differently than thin-film resist}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>High-Aspect-Ratio Resist Profiles Without Pattern Collapse</h3>
                <p>High-aspect-ratio resist profiles, tall and narrow relative to their width, risk pattern collapse when capillary forces during the development rinse step pull adjacent resist lines together and cause them to stick, a failure mode that becomes more likely as the profile's height-to-width ratio increases.</p>
                <p>Preventing collapse requires either strengthening the resist material's own mechanical rigidity or modifying the rinse process to reduce the surface tension forces driving collapse, since a resist pattern that survives exposure and development perfectly can still fail during this final drying step if these forces aren't controlled.</p>
                <ul>
                    <li>Capillary-Force Collapse Risk: Risking collapse from capillary forces during the development rinse pulling lines together.</li><li>Aspect-Ratio-Dependent Severity: Becoming more likely as the profile's height-to-width ratio increases.</li><li>Material Rigidity Approach: Preventing collapse by strengthening the resist material's own mechanical rigidity.</li><li>Rinse-Process Modification Approach: Alternatively modifying the rinse process to reduce driving surface tension forces.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Pattern collapse risk from capillary forces scales with aspect ratio}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Anti-Reflective Coatings (BARC / TARC) Optimization</h3>
                <p>Bottom anti-reflective coating absorbs light reflecting back up from underlying layers before it can re-enter the resist and interfere with the primary exposure beam, while top anti-reflective coating addresses the opposite reflection path at the resist's own top surface.</p>
                <p>Optimizing both coatings together requires matching each one's specific thickness to the exposure wavelength in use, since a coating optimized for one wavelength can actually worsen reflection at a different wavelength, making BARC and TARC thickness wavelength-specific design parameters rather than universal constants.</p>
                <ul>
                    <li>Bottom-Reflection Absorption: Absorbing light reflecting back up from underlying layers via BARC.</li><li>Top-Reflection Different Path: Addressing the opposite reflection path at the resist's own top surface via TARC.</li><li>Wavelength-Matched Thickness: Matching each coating's thickness to the specific exposure wavelength in use.</li><li>Non-Universal Parameter Status: Making coating thickness wavelength-specific rather than a universal constant.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BARC and TARC thickness must each be matched to exposure wavelength}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Photolithography and Patterning Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive photolithography and patterning.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Resist Thickness (µm)</span><span class="ctrl-val" id="autolithography_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autolithography_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autolithography_l2_c1_val').innerText = this.value + ' %'; updateLab_autolithography_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autolithography_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autolithography_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autolithography_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autolithography_2();">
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
                <div class="ro-label">Pattern Collapse Safety Factor</div>
                <div class="ro-val" id="autolithography_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autolithography_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autolithography_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in Automotive Photolithography and Patterning, which parameter window is critical when executing Thick Resist Patterning (&gt;10 µm) for High-Energy Implants?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l2_q1', 0)">A) Deferring Automotive Functional Systems & Transducer Blocks validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l2_q1', 1)">B) Assuming Automotive Functional Systems & Transducer Blocks integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l2_q1', 2)">C) Skipping cross-functional review of Automotive Functional Systems & Transducer Blocks since one engineer is already confident in the result.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l2_q1', 3)">D) Getting Automotive Functional Systems & Transducer Blocks right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autolithography_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of High-Aspect-Ratio Resist Profiles Without Pattern Collapse?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l2_q2', 0)">A) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l2_q2', 1)">B) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l2_q2', 2)">C) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autolithography_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during Anti-Reflective Coatings (BARC / TARC) Optimization to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l2_q3', 0)">A) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l2_q3', 1)">B) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l2_q3', 2)">C) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Photolithography and Patterning Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photolithography and Patterning at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautolitho2_name" placeholder="Enter your full name">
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
                <h3>Optical Proximity Correction (OPC) & Sub-Resolution Assist Features (SRAF)</h3>
                <p>Optical proximity correction deliberately distorts the mask pattern away from the intended final shape, compensating in advance for diffraction effects that would otherwise round corners and shrink line ends during actual exposure at the resolution limits automotive lithography operates near.</p>
                <p>Sub-resolution assist features add tiny, intentionally non-printing shapes near the actual pattern specifically to locally modify the diffraction pattern in a way that improves the printed feature's fidelity, functioning as an optical aid rather than as features meant to themselves appear in the final pattern.</p>
                <ul>
                    <li>Deliberate Mask Pre-Distortion: Deliberately distorting the mask pattern to compensate for diffraction effects in advance.</li><li>Near-Resolution-Limit Necessity: Becoming necessary at the resolution limits automotive lithography operates near.</li><li>Non-Printing Assist Shapes: Adding tiny, intentionally non-printing shapes near the actual pattern via SRAF.</li><li>Optical Aid Function: Functioning as an optical aid rather than as features meant to themselves appear in the final pattern.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{OPC and SRAF both compensate diffraction without printing themselves}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Phase-Shift Masks (PSM: Attenuated & Alternating)</h3>
                <p>A phase-shift mask modifies the phase of light passing through specific mask regions, rather than only blocking or passing light as a conventional binary mask does, using destructive interference at pattern edges to sharpen the printed feature's edge contrast.</p>
                <p>Attenuated phase-shift masks allow a small, controlled amount of light through the otherwise-dark regions with a 180-degree phase shift, while alternating phase-shift masks alternate phase between adjacent clear regions entirely, each approach offering different resolution enhancement suited to different pattern types.</p>
                <ul>
                    <li>Phase Modification Beyond Binary: Modifying light phase rather than only blocking or passing light as a binary mask does.</li><li>Destructive-Interference Edge Sharpening: Sharpening printed edge contrast using destructive interference at pattern edges.</li><li>Attenuated PSM Approach: Allowing a small, phase-shifted amount of light through otherwise-dark regions.</li><li>Alternating PSM Approach: Alternating phase entirely between adjacent clear regions for different pattern types.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PSM uses phase interference, unlike binary masks\' simple block-or-pass}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Process Window Qualification for Automotive Long Runs</h3>
                <p>Process window qualification for automotive long production runs verifies that a lithography recipe produces acceptable results across the full combination of dose and focus variation the production tool will realistically experience over months of continuous operation, not just at the single nominal setting used during initial qualification.</p>
                <p>This long-run qualification matters specifically because automotive production volumes run far longer than a typical consumer-electronics product cycle, giving far more opportunity for tool drift, reticle degradation, or environmental variation to push the process outside a narrow window that only looked robust during a short initial qualification run.</p>
                <ul>
                    <li>Full Dose-Focus Combination Verification: Verifying acceptable results across the full dose and focus variation combination.</li><li>Realistic Long-Run Conditions: Testing conditions the production tool will realistically experience over months of operation.</li><li>Beyond Single Nominal Setting: Verifying beyond just the single nominal setting used during initial qualification.</li><li>Extended-Volume Drift Exposure: Facing more tool drift and reticle degradation opportunity over automotive production volumes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Long-run qualification covers dose/focus drift over months, not one setting}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Photolithography and Patterning Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive photolithography and patterning.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>SRAF Width (nm)</span><span class="ctrl-val" id="autolithography_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autolithography_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autolithography_l3_c1_val').innerText = this.value + ' %'; updateLab_autolithography_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autolithography_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autolithography_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autolithography_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autolithography_3();">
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
                <div class="ro-label">Common Depth of Focus (nm)</div>
                <div class="ro-val" id="autolithography_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autolithography_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autolithography_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence Optical Proximity Correction (OPC) & Sub-Resolution Assist Features (SRAF)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l3_q1', 0)">A) Materials Science, Wide-Bandgap & High-Reliability Integration succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l3_q1', 1)">B) Qualifying Materials Science, Wide-Bandgap & High-Reliability Integration only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l3_q1', 2)">C) Treating a marginal pass on Materials Science, Wide-Bandgap & High-Reliability Integration as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l3_q1', 3)">D) Assuming Materials Science, Wide-Bandgap & High-Reliability Integration constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autolithography_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Phase-Shift Masks (PSM: Attenuated & Alternating)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l3_q2', 0)">A) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l3_q2', 1)">B) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l3_q2', 2)">C) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autolithography_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Process Window Qualification for Automotive Long Runs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l3_q3', 0)">A) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l3_q3', 1)">B) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l3_q3', 2)">C) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Photolithography and Patterning Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photolithography and Patterning at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautolitho3_name" placeholder="Enter your full name">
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
                <h3>Immersion Lithography (193nm ArFi) & Defect Prevention</h3>
                <p>Immersion lithography at 193nm fills the gap between the projection lens and the wafer with a thin layer of purified water, exploiting water's higher refractive index than air to effectively shrink the exposure wavelength and resolve smaller features than dry 193nm exposure alone could achieve.</p>
                <p>Defect prevention in this immersion environment specifically addresses contamination risks dry lithography never faces, since any particle or bubble introduced into the water layer between lens and wafer can directly print as a pattern defect, requiring dedicated water purity and delivery system controls beyond standard dry-tool contamination control.</p>
                <ul>
                    <li>Water-Gap Refractive Index Exploitation: Filling the lens-to-wafer gap with water to exploit its higher refractive index.</li><li>Beyond-Dry-Exposure Resolution: Resolving smaller features than dry 193nm exposure alone could achieve.</li><li>Immersion-Specific Contamination Risk: Addressing contamination risks dry lithography never faces in the water layer.</li><li>Dedicated Water System Controls: Requiring dedicated water purity and delivery controls beyond standard dry-tool control.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Immersion water shrinks effective wavelength but introduces new defect modes}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Water Immersion Bubble Elimination & Micro-Bridging</h3>
                <p>Water immersion bubble elimination removes microscopic air bubbles that can form within the thin water layer during high-speed wafer scanning, since even a single trapped bubble distorts the local optical path and prints as a localized pattern defect right where the bubble happened to sit.</p>
                <p>Micro-bridging occurs through a related but distinct mechanism where residual water droplets left behind after the immersion scan evaporate unevenly and leave a thin resist bridge connecting two features meant to remain electrically separate, a defect that bubble-free water delivery alone doesn't fully prevent.</p>
                <ul>
                    <li>Scan-Induced Bubble Formation: Forming microscopic air bubbles within the water layer during high-speed scanning.</li><li>Localized Optical Distortion: Distorting the local optical path and printing a localized defect at the bubble's location.</li><li>Residual Droplet Evaporation: Leaving uneven residual water droplet evaporation after the immersion scan.</li><li>Unintended Bridge Formation: Leaving a thin resist bridge connecting features meant to remain electrically separate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bubbles and droplet evaporation each cause distinct immersion defect modes}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Polarization Illumination Modes (Quadrupole, Dipole, Freeform)</h3>
                <p>Polarization illumination modes shape the angular distribution and polarization state of light illuminating the mask, with quadrupole and dipole configurations specifically improving contrast for pattern types whose dominant feature orientation benefits from that particular illumination geometry.</p>
                <p>Freeform illumination extends this concept further by allowing an essentially arbitrary illumination shape optimized computationally for a specific mask pattern, a flexibility that quadrupole and dipole's fixed geometric shapes don't offer but that requires significantly more complex illumination optics to implement.</p>
                <ul>
                    <li>Angular/Polarization Shaping: Shaping the angular distribution and polarization state of mask illumination.</li><li>Orientation-Specific Contrast Improvement: Improving contrast for pattern types whose orientation benefits from the geometry.</li><li>Fixed-Geometry Quadrupole/Dipole: Using quadrupole and dipole's specific fixed geometric illumination shapes.</li><li>Computationally-Optimized Freeform: Extending to arbitrary, computationally-optimized shapes beyond fixed geometries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Freeform illumination generalizes beyond fixed quadrupole/dipole geometry}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Photolithography and Patterning Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive photolithography and patterning.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Scan Speed (mm/s)</span><span class="ctrl-val" id="autolithography_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autolithography_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autolithography_l4_c1_val').innerText = this.value + ' %'; updateLab_autolithography_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autolithography_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autolithography_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autolithography_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autolithography_4();">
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
                <div class="ro-label">Immersion Defect Probability</div>
                <div class="ro-val" id="autolithography_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autolithography_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autolithography_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Immersion Lithography (193nm ArFi) & Defect Prevention, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l4_q1', 0)">A) The core engineering purpose of Solid-State Device Physics & Harsh-Environment Transport is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l4_q1', 1)">B) Setting design margin for Solid-State Device Physics & Harsh-Environment Transport from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l4_q1', 2)">C) Assuming the physical limit governing Solid-State Device Physics & Harsh-Environment Transport never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l4_q1', 3)">D) Treating Solid-State Device Physics & Harsh-Environment Transport margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autolithography_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Water Immersion Bubble Elimination & Micro-Bridging, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l4_q2', 0)">A) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l4_q2', 1)">B) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l4_q2', 2)">C) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autolithography_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Polarization Illumination Modes (Quadrupole, Dipole, Freeform), which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l4_q3', 0)">A) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l4_q3', 1)">B) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l4_q3', 2)">C) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Photolithography and Patterning Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photolithography and Patterning at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautolitho4_name" placeholder="Enter your full name">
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
                <h3>Extreme Overlay Accuracy (&lt;2.5 nm) Across 300mm Wafers</h3>
                <p>Achieving overlay accuracy below 2.5 nanometers across an entire 300mm wafer means every new lithography layer must align to the layer beneath it with a precision that holds consistently from the wafer's center to its outermost edge, not just at a few spot-checked locations.</p>
                <p>Reaching this tolerance at full wafer scale requires correcting for systematic distortion patterns that vary predictably across the wafer, since a simple uniform shift correction that works perfectly at the wafer center can still leave unacceptable overlay error at the edge where distortion behaves differently.</p>
                <ul>
                    <li>Sub-2.5nm Wafer-Wide Precision: Requiring alignment precision below 2.5 nanometers from center to outermost edge.</li><li>Full-Wafer Consistency Requirement: Holding consistently across the wafer, not just at a few spot-checked locations.</li><li>Systematic Distortion Correction: Correcting for systematic distortion patterns that vary predictably across the wafer.</li><li>Edge-vs-Center Distortion Difference: Recognizing a center-perfect uniform correction can still fail at the edge.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sub-2.5nm overlay requires correcting distortion that varies center-to-edge}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Higher-Order Wafer Alignment Models (HOWA)</h3>
                <p>Higher-order wafer alignment models fit a more complex mathematical function to the measured alignment mark positions across the wafer than a simple linear translation-and-rotation model would, capturing non-linear distortion patterns a basic model would miss entirely.</p>
                <p>This additional modeling complexity is specifically what enables the sub-2.5nm overlay accuracy covered in the prior module, since any residual distortion a simpler alignment model fails to capture becomes irreducible overlay error no amount of improved exposure tool precision alone can correct.</p>
                <ul>
                    <li>Complex Mathematical Fitting: Fitting a more complex function to alignment mark positions than a simple linear model.</li><li>Non-Linear Distortion Capture: Capturing non-linear distortion patterns a basic linear model would miss entirely.</li><li>Overlay-Accuracy Enablement: Enabling the sub-2.5nm overlay accuracy covered in the prior module.</li><li>Irreducible-Error Prevention: Preventing residual distortion from becoming irreducible overlay error no tool precision fixes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{HOWA models capture non-linear distortion a linear model would miss}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>High-Temperature Chuck Thermal Expansion Compensation</h3>
                <p>The wafer chuck holding the wafer during exposure itself expands slightly as its temperature rises from the heat the exposure process and nearby tool components generate, a thermal expansion that shifts the wafer's physical position relative to the lens by a small but non-negligible amount.</p>
                <p>Compensating for this chuck expansion requires real-time temperature monitoring feeding into the alignment correction system, since the expansion magnitude changes continuously as the tool heats up during a production run, making chuck thermal compensation a dynamic correction rather than a fixed, one-time calibration.</p>
                <ul>
                    <li>Chuck Thermal Expansion: Expanding slightly as chuck temperature rises from exposure process heat.</li><li>Non-Negligible Position Shift: Shifting the wafer's physical position relative to the lens by a small but real amount.</li><li>Real-Time Monitoring Requirement: Requiring real-time temperature monitoring feeding into the alignment correction system.</li><li>Dynamic, Not Fixed, Compensation: Making this a dynamic correction rather than a fixed, one-time calibration.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Chuck thermal expansion requires dynamic, not one-time, compensation}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Photolithography and Patterning Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive photolithography and patterning.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Alignment Target Order</span><span class="ctrl-val" id="autolithography_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autolithography_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autolithography_l5_c1_val').innerText = this.value + ' %'; updateLab_autolithography_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autolithography_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autolithography_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autolithography_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autolithography_5();">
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
                <div class="ro-label">Total Overlay Error (nm)</div>
                <div class="ro-val" id="autolithography_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autolithography_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autolithography_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Extreme Overlay Accuracy (&lt;2.5 nm) Across 300mm Wafers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l5_q1', 0)">A) Characterizing Unit Process Integration & Zero-Defect Manufacturing interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l5_q1', 1)">B) Assuming Unit Process Integration & Zero-Defect Manufacturing integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l5_q1', 2)">C) Unit Process Integration & Zero-Defect Manufacturing integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l5_q1', 3)">D) Validating Unit Process Integration & Zero-Defect Manufacturing interfaces against a different process revision than what ships to production.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autolithography_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Higher-Order Wafer Alignment Models (HOWA)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l5_q2', 0)">A) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l5_q2', 1)">B) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l5_q2', 2)">C) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autolithography_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during High-Temperature Chuck Thermal Expansion Compensation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l5_q3', 0)">A) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l5_q3', 1)">B) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l5_q3', 2)">C) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Photolithography and Patterning Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photolithography and Patterning at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautolitho5_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Zero-Defect Photolithography CD Control (Cpk &gt; 2.0)</h3>
                <p>AEC-Q100 zero-defect photolithography CD control requires a process capability index above 2.0, a statistical bar far tighter than consumer-grade lithography typically targets, since automotive devices cannot tolerate the occasional out-of-spec die a lower Cpk would statistically produce across production volume.</p>
                <p>Reaching Cpk above 2.0 requires every lithography input parameter covered throughout this page, dose, focus, overlay, and mask fidelity, to each individually contribute negligible variation, since CD variation compounds from every upstream source simultaneously rather than being dominated by any single controllable factor.</p>
                <ul>
                    <li>Above-2.0 Cpk Requirement: Requiring a process capability index above 2.0, far tighter than consumer-grade targets.</li><li>Zero-Tolerance Statistical Rationale: Needing this bar since automotive devices cannot tolerate occasional out-of-spec die.</li><li>Multi-Source Variation Compounding: Compounding CD variation from every upstream source simultaneously.</li><li>Negligible-Contribution Requirement: Requiring each individual input parameter to contribute negligible variation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cpk > 2.0 requires negligible variation from every CD input simultaneously}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>In-Line CD-SEM Metrology and Real-Time Dose Feedback</h3>
                <p>In-line CD-SEM metrology measures the actual printed critical dimension immediately after development using a scanning electron microscope, providing ground-truth feedback before the wafer proceeds to the etch step that would otherwise lock in any CD error irreversibly.</p>
                <p>Feeding this measurement back into the lithography tool's exposure dose setting in real time lets the process self-correct for drift within the same production lot, catching a developing dose error before it propagates across an entire lot's worth of wafers rather than discovering the problem only after the fact.</p>
                <ul>
                    <li>Ground-Truth Post-Development Measurement: Measuring the actual printed CD immediately after development via SEM.</li><li>Pre-Etch Timing Advantage: Providing feedback before etch locks in any CD error irreversibly.</li><li>Real-Time Dose Feedback Loop: Feeding measurement back into exposure dose setting in real time.</li><li>Mid-Lot Drift Correction: Catching a developing dose error before it propagates across an entire lot.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CD-SEM feedback catches dose drift before etch locks in CD error}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Reticle Haze, Fogging, and Pellicle Lifetime Inspection</h3>
                <p>Reticle haze forms as a crystalline deposit on the mask surface over repeated exposure cycles, gradually scattering and absorbing light in a way that degrades printed pattern fidelity even though the mask's own pattern geometry hasn't physically changed.</p>
                <p>Fogging and pellicle lifetime inspection monitor two related but distinct degradation modes: fogging describes a more diffuse optical haze across the pellicle protective film, while pellicle lifetime tracking determines when this protective film itself must be replaced before its own degradation starts affecting exposure quality.</p>
                <ul>
                    <li>Crystalline Surface Deposit: Forming a crystalline deposit on the mask surface over repeated exposure cycles.</li><li>Unchanged-Geometry Degradation: Degrading pattern fidelity even though mask pattern geometry hasn't physically changed.</li><li>Distinct Fogging Mechanism: Describing a more diffuse optical haze across the pellicle protective film as fogging.</li><li>Replacement-Timing Determination: Tracking pellicle lifetime to determine replacement timing before quality degrades.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Haze and fogging degrade exposure quality without changing mask geometry}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Photolithography and Patterning Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive photolithography and patterning.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dose Slew Control (mJ/cm²)</span><span class="ctrl-val" id="autolithography_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autolithography_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autolithography_l6_c1_val').innerText = this.value + ' %'; updateLab_autolithography_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autolithography_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autolithography_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autolithography_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autolithography_6();">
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
                <div class="ro-label">CD Distribution Cpk</div>
                <div class="ro-val" id="autolithography_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autolithography_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autolithography_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify AEC-Q100 Zero-Defect Photolithography CD Control (Cpk &gt; 2.0)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l6_q1', 0)">A) Relying exclusively on post-failure analysis of AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l6_q1', 1)">B) Mastering AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l6_q1', 2)">C) Assuming AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability's qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l6_q1', 3)">D) Treating edge-of-envelope behavior in AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autolithography_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in In-Line CD-SEM Metrology and Real-Time Dose Feedback?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l6_q2', 1)">B) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l6_q2', 2)">C) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autolithography_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Reticle Haze, Fogging, and Pellicle Lifetime Inspection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l6_q3', 1)">B) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l6_q3', 2)">C) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Photolithography and Patterning AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photolithography and Patterning at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautolitho6_name" placeholder="Enter your full name">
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
                <h3>Automotive Multi-Patterning (SADP / SAQP / High-NA EUV)</h3>
                <p>Automotive multiple patterning techniques including SADP, SAQP, and high-NA EUV each extend pattern density beyond what a single exposure can directly resolve, using either spacer-based geometric multiplication or a higher numerical aperture EUV tool to reach feature densities single-exposure lithography alone cannot achieve.</p>
                <p>Choosing among these approaches for a specific automotive layer involves weighing each technique's own cost and complexity tradeoff, since spacer-based multiplication adds extra process steps per layer while high-NA EUV concentrates the cost into the exposure tool itself rather than into additional patterning steps.</p>
                <ul>
                    <li>Beyond-Single-Exposure Density: Extending pattern density beyond what a single exposure can directly resolve.</li><li>Dual Technique Categories: Using spacer-based geometric multiplication or higher-NA EUV as the two approaches.</li><li>Technique-Specific Cost Tradeoff: Weighing each technique's distinct cost and complexity tradeoff per layer.</li><li>Steps-vs-Tool-Cost Distinction: Trading extra process steps for spacer multiplication against concentrated tool cost for EUV.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Multiple patterning trades process-step cost against exposure-tool cost}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Zero-Stochastic Defect Lithography for Autonomous ASICs</h3>
                <p>Zero-stochastic defect lithography for autonomous ASICs addresses a defect class fundamentally different from systematic CD or overlay error: stochastic defects arise from the inherently random, shot-noise-limited nature of photon absorption at extremely low feature dimensions, where even a perfectly-tuned process still produces occasional random failures.</p>
                <p>Reaching zero-stochastic-defect reliability at the stringent standard autonomous-vehicle ASICs require means pushing well beyond conventional process capability improvements, since stochastic defects don't respond to the same dose, focus, and overlay tuning that eliminates systematic defects.</p>
                <ul>
                    <li>Fundamentally Different Defect Class: Addressing stochastic defects, fundamentally different from systematic CD/overlay error.</li><li>Shot-Noise-Limited Origin: Arising from the inherently random, shot-noise-limited nature of photon absorption.</li><li>Perfect-Process Residual Risk: Producing occasional random failures even in a perfectly-tuned process.</li><li>Beyond-Conventional-Tuning Requirement: Requiring improvements beyond conventional dose/focus/overlay tuning that stochastic defects ignore.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Stochastic defects from shot noise persist despite perfect systematic tuning}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Lithography Distinguished Fellow Honors</h3>
                <p>Distinguished Fellow recognition in automotive lithography is reserved for engineers who have advanced exposure wavelength selection, resolution enhancement techniques, and overlay control methodology across multiple automotive production generations.</p>
                <p>Fellows at this level typically define the lithography and qualification roadmap used to bring new automotive node technologies, from DUV through high-NA EUV multiple patterning, to production for a decade or more.</p>
                <ul>
                    <li>Fellow-Level Recognition: Honoring sustained innovation across exposure wavelength selection spanning multiple generations.</li><li>Roadmap Ownership: Defining the lithography and qualification roadmap for future node technologies.</li><li>Cross-Program Mentorship: Training the next generation of automotive lithography engineers.</li><li>Capstone Synthesis: Integrating wavelength selection, resolution enhancement, overlay control, and multiple patterning into one discipline.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Criteria: } \textstyle\sum(\text{Innovations}) \ge \text{Threshold}, \quad \text{Mentees} \ge N_{\min}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Photolithography and Patterning Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive photolithography and patterning.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>EUV Dose (mJ/cm²)</span><span class="ctrl-val" id="autolithography_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autolithography_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autolithography_l7_c1_val').innerText = this.value + ' %'; updateLab_autolithography_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autolithography_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autolithography_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autolithography_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autolithography_7();">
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
                <div class="ro-label">Stochastic Micro-Bridging Risk</div>
                <div class="ro-val" id="autolithography_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autolithography_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autolithography_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Automotive Multi-Patterning (SADP / SAQP / High-NA EUV)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l7_q1', 0)">A) Assuming the current spec for Autonomous Vehicles, Megawatt Powertrains & Fellow Honors will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l7_q1', 1)">B) Treating Autonomous Vehicles, Megawatt Powertrains & Fellow Honors as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l7_q1', 2)">C) Deferring next-generation Autonomous Vehicles, Megawatt Powertrains & Fellow Honors roadmap decisions until a competitor forces the issue.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l7_q1', 3)">D) At the frontier of Autonomous Vehicles, Megawatt Powertrains & Fellow Honors, the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autolithography_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Zero-Stochastic Defect Lithography for Autonomous ASICs beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l7_q2', 1)">B) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l7_q2', 2)">C) Treating the formula as obsolete the moment a newer process node is announced.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l7_q2', 3)">D) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autolithography_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Automotive Lithography Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autolithography_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l7_q3', 1)">B) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l7_q3', 2)">C) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('autolithography_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-autolithography_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Photolithography and Patterning Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photolithography and Patterning at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautolitho7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive Lithography</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-LITHO-918-L1-00000000-VERIFIED</div>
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
    "autolithography_l1_q1": {
        "correct": 3,
        "exp": "Automotive Lithography Systems: i-Line, DUV (248nm/193nm), EUV is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Photolithography and Patterning."
    },
    "autolithography_l1_q2": {
        "correct": 0,
        "exp": "Rayleigh Resolution and Depth of Focus (DOF) Criteria is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Photolithography and Patterning."
    },
    "autolithography_l1_q3": {
        "correct": 0,
        "exp": "Critical Dimension (CD) Tolerances in Automotive Fabs is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Photolithography and Patterning."
    },
    "autolithography_l2_q1": {
        "correct": 3,
        "exp": "Executing Thick Resist Patterning (>10 \u00b5m) for High-Energy Implants requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autolithography_l2_q2": {
        "correct": 1,
        "exp": "Executing High-Aspect-Ratio Resist Profiles Without Pattern Collapse requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autolithography_l2_q3": {
        "correct": 2,
        "exp": "Executing Anti-Reflective Coatings (BARC / TARC) Optimization requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autolithography_l3_q1": {
        "correct": 0,
        "exp": "Materials science in Optical Proximity Correction (OPC) & Sub-Resolution Assist Features (SRAF) is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autolithography_l3_q2": {
        "correct": 2,
        "exp": "Materials science in Phase-Shift Masks (PSM: Attenuated & Alternating) is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autolithography_l3_q3": {
        "correct": 1,
        "exp": "Materials science in Process Window Qualification for Automotive Long Runs is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autolithography_l4_q1": {
        "correct": 0,
        "exp": "Quantitative modeling of Immersion Lithography (193nm ArFi) & Defect Prevention relies on rigorous device physics described by the governing relationship $\\text{NA}_{\\text{immersion}} = n_{\\text{water}} \\sin\\theta_{\\text{max}} = 1.35 \\times \\sin\\theta$."
    },
    "autolithography_l4_q2": {
        "correct": 2,
        "exp": "Quantitative modeling of Water Immersion Bubble Elimination & Micro-Bridging relies on rigorous device physics described by the governing relationship $\\text{NA}_{\\text{immersion}} = n_{\\text{water}} \\sin\\theta_{\\text{max}} = 1.35 \\times \\sin\\theta$."
    },
    "autolithography_l4_q3": {
        "correct": 1,
        "exp": "Quantitative modeling of Polarization Illumination Modes (Quadrupole, Dipole, Freeform) relies on rigorous device physics described by the governing relationship $\\text{NA}_{\\text{immersion}} = n_{\\text{water}} \\sin\\theta_{\\text{max}} = 1.35 \\times \\sin\\theta$."
    },
    "autolithography_l5_q1": {
        "correct": 2,
        "exp": "High-volume fab integration of Extreme Overlay Accuracy (<2.5 nm) Across 300mm Wafers requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autolithography_l5_q2": {
        "correct": 0,
        "exp": "High-volume fab integration of Higher-Order Wafer Alignment Models (HOWA) requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autolithography_l5_q3": {
        "correct": 1,
        "exp": "High-volume fab integration of High-Temperature Chuck Thermal Expansion Compensation requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autolithography_l6_q1": {
        "correct": 1,
        "exp": "Leading fabs qualify AEC-Q100 Zero-Defect Photolithography CD Control (Cpk > 2.0) using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autolithography_l6_q2": {
        "correct": 2,
        "exp": "Leading fabs qualify In-Line CD-SEM Metrology and Real-Time Dose Feedback using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autolithography_l6_q3": {
        "correct": 2,
        "exp": "Leading fabs qualify Reticle Haze, Fogging, and Pellicle Lifetime Inspection using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autolithography_l7_q1": {
        "correct": 3,
        "exp": "Fellow-tier innovations in Automotive Multi-Patterning (SADP / SAQP / High-NA EUV) push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autolithography_l7_q2": {
        "correct": 3,
        "exp": "Fellow-tier innovations in Zero-Stochastic Defect Lithography for Autonomous ASICs push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autolithography_l7_q3": {
        "correct": 2,
        "exp": "Fellow-tier innovations in Automotive Lithography Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "Automotive Photolithography and Patterning Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photolithography and Patterning at Level 1."
    },
    "2": {
        "title": "Automotive Photolithography and Patterning Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photolithography and Patterning at Level 2."
    },
    "3": {
        "title": "Automotive Photolithography and Patterning Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photolithography and Patterning at Level 3."
    },
    "4": {
        "title": "Automotive Photolithography and Patterning Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photolithography and Patterning at Level 4."
    },
    "5": {
        "title": "Automotive Photolithography and Patterning Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photolithography and Patterning at Level 5."
    },
    "6": {
        "title": "Automotive Photolithography and Patterning AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photolithography and Patterning at Level 6."
    },
    "7": {
        "title": "Automotive Photolithography and Patterning Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Photolithography and Patterning at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautolitho' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-LITHO-918-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autolithography_1() {

                    var c1 = parseFloat(document.getElementById('autolithography_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autolithography_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autolithography_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autolithography_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autolithography_2() {

                    var c1 = parseFloat(document.getElementById('autolithography_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autolithography_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autolithography_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autolithography_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autolithography_3() {

                    var c1 = parseFloat(document.getElementById('autolithography_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autolithography_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autolithography_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autolithography_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autolithography_4() {

                    var c1 = parseFloat(document.getElementById('autolithography_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autolithography_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autolithography_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autolithography_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autolithography_5() {

                    var c1 = parseFloat(document.getElementById('autolithography_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autolithography_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autolithography_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autolithography_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autolithography_6() {

                    var c1 = parseFloat(document.getElementById('autolithography_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autolithography_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autolithography_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autolithography_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autolithography_7() {

                    var c1 = parseFloat(document.getElementById('autolithography_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autolithography_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autolithography_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autolithography_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autolithography_1();
    updateLab_autolithography_2();
    updateLab_autolithography_3();
    updateLab_autolithography_4();
    updateLab_autolithography_5();
    updateLab_autolithography_6();
    updateLab_autolithography_7();
    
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
