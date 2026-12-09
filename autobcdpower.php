<?php
// CFS BCD Smart-Power ICs
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>BCD Smart-Power ICs | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS BCD Smart-Power ICs: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring Bipolar-CMOS-DMOS integration, RESURF optimization, deep trench isolation, inductive flyback handling, and automotive PMIC fab processing.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autobcdpower.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="BCD Smart-Power ICs | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring Bipolar-CMOS-DMOS integration, RESURF optimization, deep trench isolation, inductive flyback handling, and automotive PMIC fab processing.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autobcdpower.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autobcdpower.php" style="color: #76b900; font-weight: 700;">BCD Smart-Power ICs <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Smart-Power Masterclass
    </div>
    <h1>BCD Smart-Power ICs</h1>
    <p>7-level masterclass exploring Bipolar-CMOS-DMOS integration, RESURF optimization, deep trench isolation, inductive flyback handling, and automotive PMIC fab processing.</p>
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
                <h3>Bipolar-CMOS-DMOS (BCD) Technology Principles</h3>
                <p>BCD technology integrates three structurally distinct device types, bipolar transistors for precision analog functions, CMOS for digital logic and control, and DMOS for high-voltage, high-current power switching, onto a single monolithic die, a unified integration that eliminates the multi-chip solution an equivalent discrete-component smart-power design would otherwise require.</p>
                <p>Achieving this three-technology integration on one die requires each device type's own process module to coexist without interfering with the other two, since bipolar's deep junction profiles, CMOS's thin gate oxides, and DMOS's extended drain structures each impose their own distinct, potentially conflicting requirements on the shared process flow every BCD technology must successfully reconcile.</p>
                <ul>
                    <li><strong>BCD Unifies Three Device Types on One Monolithic Die: BCD integrates bipolar transistors, CMOS logic, and DMOS power devices onto one die, eliminating the multi-chip solution an equivalent discrete-component smart-power design would otherwise require.</li><li><strong>Reconciling Three Conflicting Process Requirements on One Flow: Integrating three device types requires each one's process module to coexist without interference, since bipolar's deep junctions, CMOS's thin gate oxides, and DMOS's extended drains each impose conflicting requirements the shared process flow must reconcile.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BCD} = \text{Bipolar} \oplus \text{CMOS} \oplus \text{DMOS} \;\text{(coexisting on one monolithic flow)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>High-Voltage Isolation & Low-Voltage Logic Coexistence</h3>
                <p>A BCD chip's low-voltage CMOS logic region must remain electrically isolated from the adjacent high-voltage DMOS power region, since any leakage path or parasitic coupling between these two regions could inject destructive high voltage directly into logic circuitry designed to tolerate only a small fraction of that voltage.</p>
                <p>This coexistence requirement forces a direct layout tradeoff between isolation strength and die area, since achieving stronger electrical isolation between the high-voltage and low-voltage regions generally requires dedicating more physical silicon area to isolation structures, area that could otherwise have been used for additional active circuitry on an already area-constrained automotive smart-power die.</p>
                <ul>
                    <li><strong>Isolation Prevents High Voltage From Injecting Into Logic: Low-voltage CMOS logic must remain isolated from high-voltage DMOS power regions, since any leakage path or parasitic coupling could inject destructive high voltage into logic circuitry designed to tolerate only a small fraction of it.</li><li><strong>Isolation Strength Trades Directly Against Available Die Area: Achieving stronger isolation between high-voltage and low-voltage regions generally requires dedicating more silicon area to isolation structures, area that could otherwise support additional active circuitry on an already area-constrained die.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{IsolationStrength} \propto \text{Area}_{\text{isolation structures}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Automotive Smart-Power Switching Applications</h3>
                <p>Automotive smart-power switching integrates the power switch itself, its gate drive circuitry, and protective sensing and diagnostic functions all onto one BCD die, a level of integration specifically valuable in automotive applications because it reduces the discrete component count a vehicle's own weight, cost, and reliability budget must otherwise accommodate.</p>
                <p>This smart-power integration directly synthesizes every device type BCD technology provides, the DMOS power switch itself, CMOS logic for the control and diagnostic functions, and bipolar precision circuits for current and temperature sensing, making smart-power switching the actual applied purpose every other BCD technology element covered throughout this masterclass level ultimately exists to serve.</p>
                <ul>
                    <li><strong>Integration Reduces Discrete Component Count in the Vehicle: Smart-power switching integrates the power switch, gate drive, and protective sensing onto one die, reducing the discrete component count a vehicle's weight, cost, and reliability budget must otherwise accommodate.</li><li><strong>Smart-Power Switching Synthesizes Every BCD Device Type: Smart-power switching combines the DMOS power switch, CMOS control logic, and bipolar precision sensing, making it the actual applied purpose every other BCD technology element covered throughout this masterclass exists to serve.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SmartPowerIC} = \text{DMOS}_{\text{switch}} + \text{CMOS}_{\text{control}} + \text{Bipolar}_{\text{sensing}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive BCD Smart-Power ICs Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in bcd smart-power ics.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Breakdown Voltage Vbr (V)</span><span class="ctrl-val" id="autobcdpower_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autobcdpower_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autobcdpower_l1_c1_val').innerText = this.value + ' %'; updateLab_autobcdpower_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autobcdpower_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autobcdpower_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autobcdpower_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autobcdpower_1();">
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
                <div class="ro-label">Specific On-Resistance (mΩ·mm²)</div>
                <div class="ro-val" id="autobcdpower_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autobcdpower_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autobcdpower_l1_q1">
            <div class="quiz-q-text">In BCD Smart-Power ICs, what is the primary physical objective of Bipolar-CMOS-DMOS (BCD) Technology Principles?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l1_q1', 0)">A) Establishing precise physical dimensions, baseline material properties, and defect-free execution for bipolar-cmos-dmos (bcd) technology principles</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l1_q1', 1)">B) Thermally driven dopant deactivation exceeding solid solubility limits during baseline bipolar-cmos-dmos (bcd) technology principles</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l1_q1', 2)">C) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l1_q1', 3)">D) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobcdpower_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs High-Voltage Isolation & Low-Voltage Logic Coexistence?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l1_q2', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline high-voltage isolation & low-voltage logic coexistence</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l1_q2', 1)">B) Establishing precise physical dimensions, baseline material properties, and defect-free execution for high-voltage isolation & low-voltage logic coexistence</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l1_q2', 2)">C) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l1_q2', 3)">D) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobcdpower_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Automotive Smart-Power Switching Applications essential to establishing baseline wafer functionality in BCD Smart-Power ICs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l1_q3', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline automotive smart-power switching applications</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l1_q3', 1)">B) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l1_q3', 2)">C) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l1_q3', 3)">D) Establishing precise physical dimensions, baseline material properties, and defect-free execution for automotive smart-power switching applications</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: BCD Smart-Power ICs Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of BCD Smart-Power ICs at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautobcd901_name" placeholder="Enter your full name">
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
                <h3>Lateral DMOS (LDMOS) & Extended-Drain MOSFETs</h3>
                <p>A lateral DMOS transistor extends the drain region laterally across the chip surface with a lightly doped drift region, a structural extension that spreads the high-voltage blocking burden across this extended drain length rather than concentrating it at a single, narrow junction the way a standard, non-extended MOSFET drain would.</p>
                <p>This drift region's own length and doping concentration directly determine the transistor's achievable breakdown voltage, with a longer, more lightly doped drift region supporting higher breakdown voltage at the direct cost of increased on-resistance, making LDMOS drift region design a genuine breakdown-voltage-versus-conduction-loss optimization problem rather than a design parameter with one universally correct value.</p>
                <ul>
                    <li><strong>The Extended Drift Region Spreads the Voltage-Blocking Burden: LDMOS extends the drain laterally with a lightly doped drift region, spreading the high-voltage blocking burden across this extended length rather than concentrating it at a single narrow junction the way a standard MOSFET drain would.</li><li><strong>Drift Region Design Trades Breakdown Voltage Against Conduction Loss: A longer, more lightly doped drift region supports higher breakdown voltage at the direct cost of increased on-resistance, making drift region design a genuine optimization problem rather than one with a universally correct value.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{on}} \propto L_{\text{drift}}, \quad V_{\text{BR}} \propto L_{\text{drift}} \;\text{(direct tradeoff via drift length)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Buried N+ Layers (NBL) & Deep P-Wells for Isolation</h3>
                <p>A buried N-plus layer positioned beneath an isolated circuit region forms a vertical isolation boundary that, combined with a surrounding deep P-well forming the lateral isolation boundary, together fully enclose a circuit region in a continuous isolation envelope separating it electrically from the substrate and from adjacent circuit regions on all sides.</p>
                <p>Achieving a genuinely leak-free isolation envelope requires these two isolation structures, the buried layer and the surrounding well, to actually connect seamlessly at their boundary without any gap, a fabrication precision requirement since even a small gap in this envelope would create exactly the leakage path the isolation structure was specifically built to prevent.</p>
                <ul>
                    <li><strong>Buried Layer and Deep Well Together Form a Full Isolation Envelope: A buried N-plus layer beneath a circuit region forms vertical isolation, combined with a surrounding deep P-well forming lateral isolation, together fully enclosing the circuit in a continuous envelope separating it from the substrate and adjacent regions.</li><li><strong>Seamless Boundary Connection Is Required to Avoid Leak Paths: The buried layer and surrounding well must connect seamlessly at their boundary without any gap, since even a small gap would create exactly the leakage path the isolation structure was specifically built to prevent.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{IsolationEnvelope} = \text{NBL}_{\text{vertical}} \cap \text{DeepPWell}_{\text{lateral}} \;\text{(must connect seamlessly)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Substrate Injection Suppression & Guard Rings</h3>
                <p>A DMOS power transistor switching high current can inject stray current into the shared substrate exactly as the high-voltage drivers covered in an earlier automotive masterclass level do, a substrate injection risk that is particularly acute in BCD technology because the power DMOS device and sensitive analog bipolar circuits covered throughout this masterclass level sit on the exact same die sharing the exact same substrate.</p>
                <p>Guard ring placement in a BCD design must therefore account specifically for the DMOS power switch's own switching current profile, positioning guard rings to intercept injected current along the specific propagation paths that profile actually produces, rather than applying a generic guard ring placement pattern that might be adequate for a lower-current CMOS-only design but inadequate against BCD's genuinely higher injected current magnitude.</p>
                <ul>
                    <li><strong>BCD's Shared Substrate Makes Injection Risk Particularly Acute: A DMOS power transistor switching high current can inject stray substrate current, a risk particularly acute in BCD because the power DMOS device and sensitive analog bipolar circuits sit on the exact same die sharing the exact same substrate.</li><li><strong>Guard Ring Placement Must Match the DMOS Switching Current Profile: Guard ring placement in BCD must account specifically for the DMOS power switch's own switching current profile, positioning rings along the specific propagation paths that profile produces, rather than applying a generic pattern adequate only for lower-current designs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{injected, DMOS}} \gg I_{\text{injected, CMOS logic}} \;\text{(guard ring sizing must account for the larger DMOS current)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive BCD Smart-Power ICs Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in bcd smart-power ics.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Drift Region Length (µm)</span><span class="ctrl-val" id="autobcdpower_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autobcdpower_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autobcdpower_l2_c1_val').innerText = this.value + ' %'; updateLab_autobcdpower_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autobcdpower_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autobcdpower_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autobcdpower_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autobcdpower_2();">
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
                <div class="ro-label">Breakdown Voltage (V)</div>
                <div class="ro-val" id="autobcdpower_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autobcdpower_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autobcdpower_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in BCD Smart-Power ICs, which parameter window is critical when executing Lateral DMOS (LDMOS) & Extended-Drain MOSFETs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l2_q1', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l2_q1', 1)">B) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for lateral dmos (ldmos) & extended-drain mosfets</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l2_q1', 2)">C) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l2_q1', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobcdpower_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Buried N+ Layers (NBL) & Deep P-Wells for Isolation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l2_q2', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l2_q2', 1)">B) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for buried n+ layers (nbl) & deep p-wells for isolation</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l2_q2', 2)">C) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l2_q2', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobcdpower_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during Substrate Injection Suppression & Guard Rings to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l2_q3', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l2_q3', 1)">B) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l2_q3', 2)">C) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for substrate injection suppression & guard rings</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l2_q3', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: BCD Smart-Power ICs Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of BCD Smart-Power ICs at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautobcd902_name" placeholder="Enter your full name">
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
                <h3>RESURF (Reduced Surface Field) Optimization</h3>
                <p>The RESURF technique optimizes a high-voltage device's electric field distribution by carefully balancing the charge in a lightly doped drift region against an adjacent, oppositely doped layer, a charge-balancing technique that spreads the electric field more uniformly across the drift region rather than letting it concentrate at a single point the way an unoptimized drift region structure otherwise would.</p>
                <p>This field-spreading effect directly allows a RESURF-optimized device to achieve a higher breakdown voltage within the exact same drift region length an unoptimized design would require, or equivalently achieve the same breakdown voltage within a shorter drift region, a direct consequence of distributing the voltage-blocking burden more evenly rather than concentrating it where breakdown would otherwise initiate first.</p>
                <ul>
                    <li><strong>RESURF Balances Charge to Spread the Electric Field Uniformly: RESURF optimizes field distribution by carefully balancing charge in a lightly doped drift region against an adjacent oppositely doped layer, spreading the electric field more uniformly rather than letting it concentrate at a single point.</li><li><strong>Uniform Field Spreading Enables Higher Breakdown in the Same Length: A RESURF-optimized device achieves higher breakdown voltage within the same drift region length, or the same breakdown within a shorter length, a direct consequence of distributing the voltage-blocking burden rather than concentrating it where breakdown initiates.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{peak, RESURF}} \ll E_{\text{peak, unoptimized}} \;\text{(same total voltage, spread more uniformly)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Parasitic Bipolar Turn-On & Latchup Suppression</h3>
                <p>A BCD chip's CMOS logic region contains an inherent parasitic bipolar transistor structure formed incidentally by the adjacent well and substrate doping regions, a structure that normally remains inactive but can turn on and sustain a destructive latchup current loop if triggered by a sufficiently large transient current injected from the power DMOS switching activity covered earlier in this masterclass level.</p>
                <p>Latchup suppression in a BCD design therefore requires addressing this risk at two levels simultaneously, the substrate doping and guard ring techniques established in earlier modules that reduce how much injected current actually reaches the parasitic structure, and a layout-level minimum spacing requirement between the triggering DMOS structure and the vulnerable CMOS logic region that limits how much injected current could even reach it in the first place.</p>
                <ul>
                    <li><strong>CMOS Regions Contain an Inherent Parasitic Bipolar Latchup Structure: A BCD chip's CMOS region contains an inherent parasitic bipolar structure formed by adjacent well and substrate doping, normally inactive but capable of sustaining a destructive latchup current loop if triggered by a large transient from DMOS switching.</li><li><strong>Suppression Requires Both Reduced Injection and Layout Spacing: Latchup suppression requires both the substrate doping and guard ring techniques that reduce injected current reaching the parasitic structure, and a layout-level minimum spacing between the triggering DMOS structure and the vulnerable CMOS region.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{trigger}} \gt I_{\text{latchup holding}} \Rightarrow \text{sustained latchup}; \quad \text{suppress via } \downarrow I_{\text{injected}}, \uparrow \text{spacing}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Junction Breakdown & Impact Ionization Field Profiles</h3>
                <p>A reverse-biased junction's breakdown voltage is fundamentally determined by impact ionization, the process by which a carrier accelerated by a sufficiently strong electric field gains enough kinetic energy to generate additional electron-hole pairs upon collision, a chain-reaction multiplication process that becomes self-sustaining once the field strength exceeds a critical threshold specific to the semiconductor material and doping profile involved.</p>
                <p>Precisely engineering a BCD device's breakdown voltage therefore requires shaping the junction's own electric field profile to control exactly where and at what field strength this impact ionization multiplication first becomes self-sustaining, a field-profile engineering problem directly connected to the RESURF optimization technique established earlier in this masterclass level.</p>
                <ul>
                    <li><strong>Impact Ionization Multiplication Becomes Self-Sustaining Past a Threshold: A junction's breakdown voltage is determined by impact ionization, a chain-reaction carrier multiplication process that becomes self-sustaining once the electric field exceeds a critical threshold specific to the material and doping profile involved.</li><li><strong>Breakdown Engineering Means Controlling Where the Field Profile Peaks: Engineering breakdown voltage requires shaping the junction's electric field profile to control exactly where and at what strength impact ionization becomes self-sustaining, a field-profile problem directly connected to the earlier RESURF optimization technique.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{BR}} \approx 60 \left(\frac{E_g}{1.1}\right)^{1.5} \left(\frac{N_B}{10^{16}}\right)^{-0.75}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive BCD Smart-Power ICs Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in bcd smart-power ics.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Drift Dose (cm⁻²)</span><span class="ctrl-val" id="autobcdpower_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autobcdpower_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autobcdpower_l3_c1_val').innerText = this.value + ' %'; updateLab_autobcdpower_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autobcdpower_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autobcdpower_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autobcdpower_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autobcdpower_3();">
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
                <div class="ro-label">RESURF Breakdown Margin (V)</div>
                <div class="ro-val" id="autobcdpower_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autobcdpower_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autobcdpower_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence RESURF (Reduced Surface Field) Optimization?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l3_q1', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l3_q1', 1)">B) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l3_q1', 2)">C) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l3_q1', 3)">D) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to resurf (reduced surface field) optimization</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobcdpower_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Parasitic Bipolar Turn-On & Latchup Suppression?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l3_q2', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l3_q2', 1)">B) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l3_q2', 2)">C) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to parasitic bipolar turn-on & latchup suppression</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l3_q2', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobcdpower_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Junction Breakdown & Impact Ionization Field Profiles?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l3_q3', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l3_q3', 1)">B) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l3_q3', 2)">C) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l3_q3', 3)">D) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to junction breakdown & impact ionization field profiles</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: BCD Smart-Power ICs Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of BCD Smart-Power ICs at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautobcd903_name" placeholder="Enter your full name">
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
                <h3>Dielectric Isolation (SOI-BCD) vs Junction Isolation (JI)</h3>
                <p>Junction isolation separates adjacent BCD circuit regions using reverse-biased PN junctions, the buried layer and deep well structures established earlier in this masterclass level, while dielectric isolation instead uses an actual physical insulating oxide layer, achieving a fundamentally more complete electrical separation than a reverse-biased junction, which still permits some leakage current and parasitic capacitive coupling even while properly reverse-biased.</p>
                <p>This isolation-quality improvement comes at a direct manufacturing cost and process complexity increase, since SOI-BCD requires the bonded substrate and buried oxide technology covered in the automotive bare wafer masterclass level, making the choice between junction isolation and dielectric isolation a genuine performance-versus-cost tradeoff rather than dielectric isolation being an unconditionally superior default choice.</p>
                <ul>
                    <li><strong>Dielectric Isolation Achieves More Complete Separation Than Junction Isolation: Junction isolation uses reverse-biased PN junctions while dielectric isolation uses an actual physical insulating oxide, achieving more complete electrical separation than a reverse-biased junction, which still permits some leakage and parasitic coupling.</li><li><strong>The Isolation-Quality Improvement Comes With a Direct Cost Increase: SOI-BCD's improved isolation comes at a direct manufacturing cost and complexity increase from the bonded substrate and buried oxide technology it requires, making the choice a genuine performance-versus-cost tradeoff, not an unconditional default.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Leakage}_{\text{dielectric isolation}} \ll \text{Leakage}_{\text{junction isolation}}, \quad \text{Cost}_{\text{SOI-BCD}} \gt \text{Cost}_{\text{JI}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Deep Trench Isolation (DTI) Processing & Sidewall Passivation</h3>
                <p>Deep trench isolation etches a narrow, deep trench fully through the active silicon layer and fills it with insulating material, forming a physical isolation barrier that can achieve tighter isolation spacing than the lateral diffusion-based junction isolation structures covered earlier in this masterclass level, since the trench's own sidewalls, rather than a diffused junction's gradual doping gradient, define the isolation boundary.</p>
                <p>The trench sidewall's own surface quality directly determines the isolation's long-term reliability, since an improperly passivated sidewall surface can accumulate charge or support leakage current along the trench wall itself, making sidewall passivation processing a genuine reliability-critical step rather than a cosmetic finishing touch applied after the trench's primary isolation function is already established.</p>
                <ul>
                    <li><strong>Trench Sidewalls Define a Tighter Isolation Boundary Than Diffusion: Deep trench isolation etches a narrow trench and fills it with insulator, achieving tighter isolation spacing than lateral diffusion-based junction isolation, since the trench's own sidewalls, not a gradual doping gradient, define the isolation boundary.</li><li><strong>Sidewall Passivation Quality Directly Determines Long-Term Reliability: An improperly passivated trench sidewall can accumulate charge or support leakage current along the wall itself, making sidewall passivation a reliability-critical processing step, not a cosmetic finishing touch applied after isolation is established.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{IsolationSpacing}_{\text{DTI}} \ll \text{IsolationSpacing}_{\text{JI}}, \quad \text{Reliability} \propto \text{SidewallPassivationQuality}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Negative Transient Handling in Inductive Switching</h3>
                <p>Switching off current through an inductive automotive load, a motor or solenoid winding, induces a negative voltage transient at the switch's own output node as the inductor's stored magnetic energy resists the sudden current interruption, a transient that can drive the switch's output node substantially below ground unless the circuit explicitly provides a path for this energy to dissipate safely.</p>
                <p>A BCD smart-power switch must be specifically designed to survive and properly handle this negative transient without suffering substrate injection, parasitic turn-on, or outright device damage, connecting this inductive switching concern directly back to the substrate injection and latchup suppression techniques established earlier in this masterclass level, since a negative transient is itself a specific triggering mechanism those earlier protective techniques must account for.</p>
                <ul>
                    <li><strong>Inductor Energy Drives a Negative Transient at Switch-Off: Switching off current through an inductive load induces a negative voltage transient at the switch output as the inductor's stored magnetic energy resists sudden current interruption, driving the output substantially below ground without an explicit dissipation path.</li><li><strong>Negative Transients Are a Specific Trigger for Earlier Protection Mechanisms: A BCD switch must survive negative transients without substrate injection or parasitic turn-on, connecting directly back to the substrate injection and latchup suppression techniques established earlier, since the transient is itself a specific triggering mechanism those techniques must handle.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{negative transient}} = -L\frac{di}{dt} \;\text{(must stay within device's negative voltage tolerance)}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive BCD Smart-Power ICs Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in bcd smart-power ics.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Negative Transient Undershoot (V)</span><span class="ctrl-val" id="autobcdpower_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autobcdpower_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autobcdpower_l4_c1_val').innerText = this.value + ' %'; updateLab_autobcdpower_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autobcdpower_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autobcdpower_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autobcdpower_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autobcdpower_4();">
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
                <div class="ro-label">Substrate Leakage Current (mA)</div>
                <div class="ro-val" id="autobcdpower_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autobcdpower_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autobcdpower_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Dielectric Isolation (SOI-BCD) vs Junction Isolation (JI), which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l4_q1', 0)">A) Physical rate kinetics and boundary conditions represented by $I_{\text{sub,leak}} = A_j J_s \left(\exp\left(\frac{qV}{k_B T}\right) - 1\right)$</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l4_q1', 1)">B) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l4_q1', 2)">C) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l4_q1', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobcdpower_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Deep Trench Isolation (DTI) Processing & Sidewall Passivation, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l4_q2', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l4_q2', 1)">B) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l4_q2', 2)">C) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l4_q2', 3)">D) Physical rate kinetics and boundary conditions represented by $I_{\text{sub,leak}} = A_j J_s \left(\exp\left(\frac{qV}{k_B T}\right) - 1\right)$</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobcdpower_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Negative Transient Handling in Inductive Switching, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l4_q3', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l4_q3', 1)">B) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l4_q3', 2)">C) Physical rate kinetics and boundary conditions represented by $I_{\text{sub,leak}} = A_j J_s \left(\exp\left(\frac{qV}{k_B T}\right) - 1\right)$</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l4_q3', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: BCD Smart-Power ICs Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of BCD Smart-Power ICs at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautobcd904_name" placeholder="Enter your full name">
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
                <h3>Automotive 48V/60V/100V BCD Process Integration</h3>
                <p>Modern mild-hybrid and emerging 48-volt, 60-volt, and 100-volt automotive electrical architectures require BCD process technology specifically qualified at each of these distinct voltage tiers, since a BCD process optimized for traditional 12-volt automotive applications genuinely cannot support the breakdown voltage and isolation requirements these higher-voltage architectures demand without dedicated process modifications.</p>
                <p>Integrating support for multiple voltage tiers within a single, shared BCD process platform rather than developing entirely separate processes for each tier directly reduces development cost and qualification burden, a platform strategy that requires the RESURF optimization and junction breakdown engineering techniques established earlier in this masterclass level to be applied flexibly across this full range of target voltages within one coherent process flow.</p>
                <ul>
                    <li><strong>Higher-Voltage Architectures Require Dedicated Process Qualification: A BCD process optimized for traditional 12-volt applications genuinely cannot support the breakdown voltage and isolation requirements of 48V, 60V, or 100V architectures without dedicated process modifications specifically qualified at each tier.</li><li><strong>Shared Multi-Tier Platforms Reduce Development and Qualification Cost: Integrating multiple voltage tiers within one shared BCD platform, rather than entirely separate processes per tier, reduces development cost by applying the RESURF and breakdown engineering techniques flexibly across the full voltage range within one coherent flow.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BCD}_{\text{platform}} \supseteq \{48V, 60V, 100V\} \;\text{(shared process, tier-specific device modules)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Thick Copper Interconnects for High-Current Routing</h3>
                <p>Routing the large currents a BCD power switch actually conducts through standard thin-film aluminum interconnect metal would produce unacceptable resistive power loss and electromigration risk, making thick copper interconnect layers, substantially thicker than the standard logic-routing metal layers also present on the same die, a genuine requirement for the high-current routing BCD power devices demand.</p>
                <p>Integrating these thick copper power-routing layers alongside the standard thinner logic-routing metal layers on the exact same die requires a process sequence that successfully deposits and patterns both metal thicknesses without one layer's own processing requirements disrupting the other, a dual-thickness metallization challenge distinct from a logic-only or power-only process that would only ever need one metal thickness tier.</p>
                <ul>
                    <li><strong>Thick Copper Is Required to Handle BCD Power Switch Current Levels: Standard thin-film aluminum would produce unacceptable resistive loss and electromigration risk at BCD power switch current levels, making thick copper interconnect layers, substantially thicker than standard logic metal, a genuine requirement for high-current routing.</li><li><strong>Dual-Thickness Metallization Integrates Power and Logic Routing Together: Integrating thick copper power-routing layers alongside thinner logic-routing metal on the same die requires a process sequence depositing and patterning both thicknesses without one disrupting the other, a challenge a single-thickness logic-only or power-only process never faces.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{routing}} = \rho \frac{L}{t_{\text{Cu}} \cdot W}, \quad t_{\text{Cu, power}} \gg t_{\text{metal, logic}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Integrated Current Sensing & Temperature Protection Diodes</h3>
                <p>Integrated current sensing measures the power switch's own conducted current directly on-chip, typically through a small, precisely matched sense element carrying a known fraction of the main switch's current, exploiting the bipolar precision matching techniques established in the automotive analog masterclass level to achieve an accurate current measurement without inserting a separate, external sense resistor.</p>
                <p>Temperature protection diodes placed in close physical proximity to the power DMOS switch monitor the switch's own junction temperature directly, a protective function that depends on the diode's thermal coupling to the power switch being tight enough that the diode's measured temperature genuinely tracks the power switch's own temperature rather than lagging behind it during a fast thermal transient.</p>
                <ul>
                    <li><strong>On-Chip Current Sensing Exploits Precision Matching Techniques: Integrated current sensing uses a precisely matched sense element carrying a known fraction of the main switch current, exploiting bipolar precision matching techniques from the automotive analog masterclass level to achieve accurate measurement without an external sense resistor.</li><li><strong>Temperature Protection Requires Tight Thermal Coupling to the Switch: Temperature protection diodes near the power DMOS switch depend on tight thermal coupling so the diode's measured temperature genuinely tracks the power switch's own temperature rather than lagging behind during a fast thermal transient.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{sense}} = \frac{I_{\text{main}}}{N_{\text{ratio}}}, \quad T_{\text{diode}}(t) \approx T_{\text{junction}}(t) \;\text{(if tightly coupled)}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive BCD Smart-Power ICs Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in bcd smart-power ics.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Load Current (A)</span><span class="ctrl-val" id="autobcdpower_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autobcdpower_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autobcdpower_l5_c1_val').innerText = this.value + ' %'; updateLab_autobcdpower_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autobcdpower_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autobcdpower_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autobcdpower_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autobcdpower_5();">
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
                <div class="ro-label">Peak Junction Temperature (°C)</div>
                <div class="ro-val" id="autobcdpower_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autobcdpower_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autobcdpower_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Automotive 48V/60V/100V BCD Process Integration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l5_q1', 0)">A) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during automotive 48v/60v/100v bcd process integration</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l5_q1', 1)">B) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l5_q1', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l5_q1', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobcdpower_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Thick Copper Interconnects for High-Current Routing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l5_q2', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l5_q2', 1)">B) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during thick copper interconnects for high-current routing</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l5_q2', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l5_q2', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobcdpower_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Integrated Current Sensing & Temperature Protection Diodes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l5_q3', 0)">A) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during integrated current sensing & temperature protection diodes</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l5_q3', 1)">B) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l5_q3', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l5_q3', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: BCD Smart-Power ICs Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of BCD Smart-Power ICs at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautobcd905_name" placeholder="Enter your full name">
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
                <h3>Inductive Load Energy Dumping & Clamped Avalanche</h3>
                <p>A BCD smart-power switch driving an inductive automotive load must provide a controlled path for the inductor's stored magnetic energy to dissipate upon switch-off, and clamped avalanche operation deliberately allows the switch itself to briefly enter a controlled avalanche breakdown state specifically to absorb and safely dissipate this energy internally rather than relying on an external clamping diode.</p>
                <p>Designing a switch to survive repeated clamped avalanche events throughout the vehicle's full operational lifetime requires the device's own avalanche energy capability to exceed the maximum energy any realistic inductive load switching event could actually deliver, a design margin verified directly against the junction breakdown and impact ionization physics established earlier in this masterclass level.</p>
                <ul>
                    <li><strong>Clamped Avalanche Deliberately Dissipates Inductor Energy Internally: Clamped avalanche operation deliberately allows the switch to briefly enter controlled avalanche breakdown specifically to absorb and safely dissipate the inductor's stored energy internally, rather than relying on an external clamping diode.</li><li><strong>Avalanche Energy Capability Must Exceed Realistic Load Energy: Surviving repeated clamped avalanche events across the vehicle's lifetime requires the device's avalanche energy capability to exceed the maximum energy any realistic inductive switching event could deliver, verified against the junction breakdown physics established earlier.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{avalanche, device}} \gt E_{\text{inductive load, max}} = \frac{1}{2}L I_{\text{peak}}^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>AEC-Q100 Grade 0 BCD Qualification Profiles</h3>
                <p>AEC-Q100 Grade 0 qualification, the automotive standard's most demanding temperature classification, requires BCD smart-power devices to operate reliably across an extended temperature range beyond even the standard automotive Grade 1 specification, a qualification tier specifically relevant to BCD devices placed in the most thermally extreme locations within a vehicle, such as directly on an engine or near a brake system.</p>
                <p>Meeting Grade 0 qualification for a BCD device requires every reliability mechanism covered throughout this masterclass level, electromigration, latchup, breakdown voltage margin, to be independently re-verified at this extended temperature range's upper bound, since a device qualified only at the standard Grade 1 temperature range provides no actual assurance these mechanisms remain adequately margined at Grade 0's more extreme temperature extremes.</p>
                <ul>
                    <li><strong>Grade 0 Targets the Most Thermally Extreme Vehicle Locations: AEC-Q100 Grade 0, the most demanding temperature classification, requires reliable operation across an extended range beyond standard Grade 1, specifically relevant to BCD devices placed in the most thermally extreme vehicle locations like near the engine or brake system.</li><li><strong>Grade 0 Requires Independent Re-Verification of Every Reliability Mechanism: Meeting Grade 0 requires every reliability mechanism, electromigration, latchup, breakdown margin, to be independently re-verified at the extended temperature upper bound, since Grade 1 qualification alone provides no assurance these mechanisms remain margined at Grade 0 extremes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{range, Grade 0}} \supset T_{\text{range, Grade 1}}, \quad \text{every mechanism re-verified at } T_{\text{Grade 0, max}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Electromigration in High-Current Power Transistors</h3>
                <p>Electromigration risk in a BCD power transistor's own metal routing is substantially more severe than in standard logic metal routing covered in earlier automotive masterclass levels, since the sustained high current a power transistor conducts during normal automotive operation drives metal atom displacement at a rate directly scaling with current density, a scaling relationship that makes power transistor metal routing the specific location within a BCD die where electromigration failure is most likely to initiate first.</p>
                <p>Mitigating this elevated power-routing electromigration risk connects directly back to the thick copper interconnect technique established earlier in this masterclass level, since increasing metal cross-sectional area directly reduces current density for a given total current, meaning thick copper's primary resistive-loss motivation and its electromigration-mitigation benefit are actually two consequences of the exact same underlying cross-sectional-area increase.</p>
                <ul>
                    <li><strong>Power Transistor Metal Is Where Electromigration Initiates First: Electromigration risk in power transistor metal routing is substantially more severe than standard logic routing, since sustained high current drives atom displacement at a rate scaling with current density, making power routing where failure most likely initiates first.</li><li><strong>Thick Copper's Resistive and Electromigration Benefits Share One Cause: Thick copper interconnect's resistive-loss reduction and its electromigration mitigation are actually two consequences of the exact same cross-sectional-area increase, since more area directly reduces current density for a given total current.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MTTF}_{\text{EM}} \propto J^{-n}, \quad J = I / (t_{\text{Cu}} \cdot W) \;\text{(thick copper reduces } J\text{, extending MTTF)}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive BCD Smart-Power ICs Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in bcd smart-power ics.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inductive Load (mH)</span><span class="ctrl-val" id="autobcdpower_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autobcdpower_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autobcdpower_l6_c1_val').innerText = this.value + ' %'; updateLab_autobcdpower_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autobcdpower_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autobcdpower_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autobcdpower_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autobcdpower_6();">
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
                <div class="ro-label">Avalanche Energy Dissipation (mJ)</div>
                <div class="ro-val" id="autobcdpower_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autobcdpower_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autobcdpower_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify Inductive Load Energy Dumping & Clamped Avalanche?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l6_q1', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l6_q1', 1)">B) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l6_q1', 2)">C) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l6_q1', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobcdpower_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in AEC-Q100 Grade 0 BCD Qualification Profiles?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l6_q2', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l6_q2', 1)">B) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l6_q2', 2)">C) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l6_q2', 3)">D) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobcdpower_l6_q3">
            <div class="quiz-q-text">According to Black's Equation (MTTF = A * J^(-n) * exp(Ea / kT)), what operational parameters accelerate copper wire electromigration failure?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l6_q3', 0)">A) Lower ambient temperature and reduced clock switching frequencies</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l6_q3', 1)">B) Applying high dielectric constant passivation coatings over the top metal pads</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l6_q3', 2)">C) Operating transistors exclusively in subthreshold leakage regimes</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l6_q3', 3)">D) Higher electrical current density (J) and elevated operating temperature (T), which increase momentum transfer from conduction electrons to metal ions</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: BCD Smart-Power ICs AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of BCD Smart-Power ICs at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautobcd906_name" placeholder="Enter your full name">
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
                <h3>Galvanically Isolated BCD Smart-Power Drivers</h3>
                <p>A galvanically isolated BCD smart-power driver electrically separates its control-side logic circuitry entirely from its power-side switching circuitry using an isolation barrier, such as an integrated transformer or capacitive coupling element, a complete electrical separation that exceeds even the dielectric isolation technique covered earlier in this masterclass level since no DC current path of any kind exists between the two sides.</p>
                <p>This complete galvanic separation becomes specifically necessary in automotive applications where the power-side circuitry operates at a voltage level so far removed from the control-side logic's own ground reference that even the strongest dielectric isolation structure covered earlier would risk an unacceptable voltage differential across it, making galvanic isolation a qualitatively different, more extreme isolation tier rather than simply a stronger version of dielectric isolation.</p>
                <ul>
                    <li><strong>Galvanic Isolation Exceeds Even Dielectric Isolation's Separation: A galvanically isolated driver separates control-side and power-side circuitry using an integrated transformer or capacitive coupling, a complete electrical separation exceeding dielectric isolation since no DC current path of any kind exists between the two sides.</li><li><strong>Galvanic Isolation Is a Qualitatively Different, More Extreme Tier: Galvanic isolation becomes necessary when the voltage differential between power-side and control-side ground would be unacceptable even across the strongest dielectric isolation structure, making it a qualitatively different isolation tier, not simply a stronger dielectric variant.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{DC, \text{control-to-power}} = 0 \;\text{(true galvanic isolation, no DC path at all)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Sub-Quarter-Micron BCD with Embedded NVM and PMIC</h3>
                <p>Advancing BCD process technology below the quarter-micron feature size threshold enables integrating embedded non-volatile memory and a complete power management integrated circuit alongside the power switching devices covered throughout this masterclass level, a feature-size reduction that packs substantially more logic and memory functionality onto the same automotive-qualified BCD die than earlier, larger-feature-size BCD generations could accommodate.</p>
                <p>This advanced integration genuinely compounds every reconciliation challenge established throughout this masterclass level, since a sub-quarter-micron logic and memory process module must now coexist on the same die not just with the bipolar and standard CMOS modules BCD has always integrated, but with the full stack of isolation, high-voltage, and power-routing techniques this entire masterclass level has built up, making this the most structurally complex BCD integration tier covered.</p>
                <ul>
                    <li><strong>Sub-Quarter-Micron Scaling Enables Embedded Memory and PMIC Integration: Advancing BCD below the quarter-micron threshold enables integrating embedded non-volatile memory and a complete power management IC alongside power switching devices, packing substantially more functionality onto the same automotive-qualified die.</li><li><strong>Advanced Integration Compounds Every Earlier Reconciliation Challenge: This advanced integration compounds the reconciliation challenge, since the sub-quarter-micron logic and memory module must coexist not just with bipolar and standard CMOS, but with the full stack of isolation and power-routing techniques covered throughout this masterclass.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BCD}_{\text{sub-0.25μm}} = \text{BCD}_{\text{base}} + \text{EmbeddedNVM} + \text{PMIC}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>BCD Smart-Power Distinguished Fellow Honors</h3>
                <p>Recognition of distinguished technical leadership in BCD smart-power technology reflects sustained contribution across the full breadth of disciplines this masterclass level has covered, device physics, isolation architecture, high-voltage reliability, and advanced process integration, since no single narrow specialization alone produces the integrated smart-power understanding automotive BCD technology actually demands.</p>
                <p>This closing-level recognition exists specifically because the field's hardest unsolved smart-power problems genuinely sit at the intersection of these disciplines rather than within any single one, meaning the engineers recognized for distinguished fellow honors are specifically those who have demonstrated the cross-disciplinary synthesis this entire masterclass has been building toward across every prior level.</p>
                <ul>
                    <li><strong>Distinguished Recognition Reflects Breadth Across Every Discipline Covered: Recognition of technical leadership in BCD smart-power technology reflects sustained contribution across device physics, isolation architecture, high-voltage reliability, and advanced process integration, since no single specialization produces this integrated understanding.</li><li><strong>The Hardest Problems Sit at the Intersection, Not Within One Discipline: This recognition exists because the field's hardest smart-power problems sit at the intersection of these disciplines, meaning the most valuable contributions are from engineers demonstrating the cross-disciplinary synthesis this masterclass has built toward.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DistinguishedContribution} = f(\text{DevicePhysics}, \text{Isolation}, \text{HVReliability}, \text{ProcessIntegration})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive BCD Smart-Power ICs Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in bcd smart-power ics.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Switching Frequency (kHz)</span><span class="ctrl-val" id="autobcdpower_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autobcdpower_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autobcdpower_l7_c1_val').innerText = this.value + ' %'; updateLab_autobcdpower_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autobcdpower_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autobcdpower_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autobcdpower_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autobcdpower_7();">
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
                <div class="ro-label">System Efficiency (%)</div>
                <div class="ro-val" id="autobcdpower_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autobcdpower_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autobcdpower_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Galvanically Isolated BCD Smart-Power Drivers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l7_q1', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l7_q1', 1)">B) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l7_q1', 2)">C) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l7_q1', 3)">D) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in galvanically isolated bcd smart-power drivers</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobcdpower_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Sub-Quarter-Micron BCD with Embedded NVM and PMIC beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l7_q2', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l7_q2', 1)">B) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l7_q2', 2)">C) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l7_q2', 3)">D) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in sub-quarter-micron bcd with embedded nvm and pmic</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autobcdpower_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize BCD Smart-Power Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l7_q3', 0)">A) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in bcd smart-power distinguished fellow honors</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l7_q3', 1)">B) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l7_q3', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autobcdpower_l7_q3', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-autobcdpower_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: BCD Smart-Power ICs Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of BCD Smart-Power ICs at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautobcd907_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of BCD Smart-Power Technologies</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-BCD-903-L1-00000000-VERIFIED</div>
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
    "autobcdpower_l1_q1": {
        "correct": 0,
        "exp": "Bipolar-CMOS-DMOS (BCD) Technology Principles is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for BCD Smart-Power ICs."
    },
    "autobcdpower_l1_q2": {
        "correct": 1,
        "exp": "High-Voltage Isolation & Low-Voltage Logic Coexistence is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for BCD Smart-Power ICs."
    },
    "autobcdpower_l1_q3": {
        "correct": 3,
        "exp": "Automotive Smart-Power Switching Applications is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for BCD Smart-Power ICs."
    },
    "autobcdpower_l2_q1": {
        "correct": 1,
        "exp": "Executing Lateral DMOS (LDMOS) & Extended-Drain MOSFETs requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autobcdpower_l2_q2": {
        "correct": 1,
        "exp": "Executing Buried N+ Layers (NBL) & Deep P-Wells for Isolation requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autobcdpower_l2_q3": {
        "correct": 2,
        "exp": "Executing Substrate Injection Suppression & Guard Rings requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autobcdpower_l3_q1": {
        "correct": 3,
        "exp": "Materials science in RESURF (Reduced Surface Field) Optimization is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autobcdpower_l3_q2": {
        "correct": 2,
        "exp": "Materials science in Parasitic Bipolar Turn-On & Latchup Suppression is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autobcdpower_l3_q3": {
        "correct": 3,
        "exp": "Materials science in Junction Breakdown & Impact Ionization Field Profiles is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autobcdpower_l4_q1": {
        "correct": 0,
        "exp": "Quantitative modeling of Dielectric Isolation (SOI-BCD) vs Junction Isolation (JI) relies on rigorous device physics described by the governing relationship $I_{\\text{sub,leak}} = A_j J_s \\left(\\exp\\left(\\frac{qV}{k_B T}\\right) - 1\\right)$."
    },
    "autobcdpower_l4_q2": {
        "correct": 3,
        "exp": "Quantitative modeling of Deep Trench Isolation (DTI) Processing & Sidewall Passivation relies on rigorous device physics described by the governing relationship $I_{\\text{sub,leak}} = A_j J_s \\left(\\exp\\left(\\frac{qV}{k_B T}\\right) - 1\\right)$."
    },
    "autobcdpower_l4_q3": {
        "correct": 2,
        "exp": "Quantitative modeling of Negative Transient Handling in Inductive Switching relies on rigorous device physics described by the governing relationship $I_{\\text{sub,leak}} = A_j J_s \\left(\\exp\\left(\\frac{qV}{k_B T}\\right) - 1\\right)$."
    },
    "autobcdpower_l5_q1": {
        "correct": 0,
        "exp": "High-volume fab integration of Automotive 48V/60V/100V BCD Process Integration requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autobcdpower_l5_q2": {
        "correct": 1,
        "exp": "High-volume fab integration of Thick Copper Interconnects for High-Current Routing requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autobcdpower_l5_q3": {
        "correct": 0,
        "exp": "High-volume fab integration of Integrated Current Sensing & Temperature Protection Diodes requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autobcdpower_l6_q1": {
        "correct": 1,
        "exp": "Leading fabs qualify Inductive Load Energy Dumping & Clamped Avalanche using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autobcdpower_l6_q2": {
        "correct": 3,
        "exp": "Leading fabs qualify AEC-Q100 Grade 0 BCD Qualification Profiles using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autobcdpower_l6_q3": {
        "correct": 3,
        "exp": "Black's law models electromigration: high current density (electron wind) transfers momentum to metal atoms, driving grain boundary diffusion and void formation, accelerated exponentially by temperature."
    },
    "autobcdpower_l7_q1": {
        "correct": 3,
        "exp": "Fellow-tier innovations in Galvanically Isolated BCD Smart-Power Drivers push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autobcdpower_l7_q2": {
        "correct": 3,
        "exp": "Fellow-tier innovations in Sub-Quarter-Micron BCD with Embedded NVM and PMIC push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autobcdpower_l7_q3": {
        "correct": 0,
        "exp": "Fellow-tier innovations in BCD Smart-Power Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "BCD Smart-Power ICs Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of BCD Smart-Power ICs at Level 1."
    },
    "2": {
        "title": "BCD Smart-Power ICs Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of BCD Smart-Power ICs at Level 2."
    },
    "3": {
        "title": "BCD Smart-Power ICs Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of BCD Smart-Power ICs at Level 3."
    },
    "4": {
        "title": "BCD Smart-Power ICs Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of BCD Smart-Power ICs at Level 4."
    },
    "5": {
        "title": "BCD Smart-Power ICs Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of BCD Smart-Power ICs at Level 5."
    },
    "6": {
        "title": "BCD Smart-Power ICs AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of BCD Smart-Power ICs at Level 6."
    },
    "7": {
        "title": "BCD Smart-Power ICs Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of BCD Smart-Power ICs at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautobcd90' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-BCD-903-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autobcdpower_1() {

                    var c1 = parseFloat(document.getElementById('autobcdpower_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autobcdpower_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autobcdpower_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autobcdpower_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autobcdpower_2() {

                    var c1 = parseFloat(document.getElementById('autobcdpower_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autobcdpower_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autobcdpower_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autobcdpower_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autobcdpower_3() {

                    var c1 = parseFloat(document.getElementById('autobcdpower_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autobcdpower_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autobcdpower_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autobcdpower_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autobcdpower_4() {

                    var c1 = parseFloat(document.getElementById('autobcdpower_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autobcdpower_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autobcdpower_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autobcdpower_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autobcdpower_5() {

                    var c1 = parseFloat(document.getElementById('autobcdpower_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autobcdpower_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autobcdpower_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autobcdpower_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autobcdpower_6() {

                    var c1 = parseFloat(document.getElementById('autobcdpower_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autobcdpower_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autobcdpower_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autobcdpower_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autobcdpower_7() {

                    var c1 = parseFloat(document.getElementById('autobcdpower_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autobcdpower_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autobcdpower_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autobcdpower_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autobcdpower_1();
    updateLab_autobcdpower_2();
    updateLab_autobcdpower_3();
    updateLab_autobcdpower_4();
    updateLab_autobcdpower_5();
    updateLab_autobcdpower_6();
    updateLab_autobcdpower_7();
    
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
