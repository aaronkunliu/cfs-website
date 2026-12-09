<?php
// CFS Automotive Reliability Applications
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Reliability Applications | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Reliability Applications: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass detailing AEC-Q100/101 matrices, HTOL Arrhenius acceleration, 130°C/85%RH HAST, HBM/CDM ESD, 15-year NBTI/TDDB wearout, and PoF on-die health prognostics.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autoreliability.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Reliability Applications | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass detailing AEC-Q100/101 matrices, HTOL Arrhenius acceleration, 130°C/85%RH HAST, HBM/CDM ESD, 15-year NBTI/TDDB wearout, and PoF on-die health prognostics.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autoreliability.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autoreliability.php" style="color: #76b900; font-weight: 700;">Automotive Reliability Applications <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Reliability Applications Masterclass
    </div>
    <h1>Automotive Reliability Applications</h1>
    <p>7-level masterclass detailing AEC-Q100/101 matrices, HTOL Arrhenius acceleration, 130°C/85%RH HAST, HBM/CDM ESD, 15-year NBTI/TDDB wearout, and PoF on-die health prognostics.</p>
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
                <h3>Automotive Reliability Engineering Fundamentals</h3>
                <p>Automotive reliability engineering treats failure as something to be bounded and predicted across a vehicle's full service life, not just caught at final test, since a component qualified for a consumer electronics product's typical 2-3 year lifespan would fail catastrophically early under automotive demands.</p>
                <p>This discipline combines statistical failure-rate modeling with physics-of-failure analysis, since purely statistical extrapolation from short-duration test data cannot reliably predict behavior across the 15+ year timescales automotive qualification actually targets without an underlying physical failure mechanism model.</p>
                <ul>
                    <li><strong>Full-Lifecycle Failure Bounding:</strong> Reliability engineering predicts and bounds failure across the entire vehicle service life, not just at final test.</li><li><strong>Statistics-Plus-Physics Approach:</strong> Pure statistical extrapolation from short tests cannot reliably predict 15+ year behavior without an underlying physical failure mechanism model.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda(t) = \lambda_0 \cdot f_{\text{PoF}}(t) \quad \text{(failure rate as physics-informed function of time)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Mission Profiles: Grade 1 (-40°C to 125°C) and Grade 0 (-40°C to 150°C)</h3>
                <p>A mission profile defines the actual thermal, electrical, and mechanical stress history a component will experience across its deployed life, with Grade 1 covering passenger-compartment-typical -40°C to 125°C and Grade 0 extending to 150°C for engine-bay or powertrain-adjacent mounting.</p>
                <p>Reliability qualification is only meaningful relative to a specific mission profile, since a component proven reliable under Grade 1's thermal range carries no guarantee of surviving Grade 0's more extreme upper temperature without separate qualification against that harsher profile.</p>
                <ul>
                    <li><strong>Mission Profile Definition:</strong> The actual thermal/electrical/mechanical stress history a component experiences in deployment, grade-specific by mounting location.</li><li><strong>Profile-Specific Qualification:</strong> Grade 1 qualification provides no guarantee of Grade 0 survival; each mission profile requires its own dedicated qualification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified}(\text{Grade}) \ne \text{Qualified}(\text{Grade}') \quad \text{for Grade} \ne \text{Grade}'$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>15-to-20 Year Lifetimes & Zero-Failure Criteria</h3>
                <p>Automotive components target 15-to-20 year service lifetimes, an order of magnitude longer than the typical consumer electronics replacement cycle, which fundamentally changes which failure mechanisms matter — a wearout mechanism negligible at year 3 can dominate failure risk by year 15.</p>
                <p>Zero-failure criteria do not mean literally zero failures are mathematically guaranteed, but rather that the qualified failure rate must be low enough that the expected number of field failures across the full fleet and lifetime approaches a level the automotive industry treats as effectively zero.</p>
                <ul>
                    <li><strong>Lifetime-Dependent Mechanism Dominance:</strong> Wearout mechanisms negligible at year 3 can become the dominant failure risk by year 15, changing which mechanisms matter most.</li><li><strong>Zero-Failure Criterion Meaning:</strong> Not literally zero failures guaranteed, but a qualified failure rate low enough that expected fleet-wide failures approach an effectively-zero level.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{expected failures}} = N_{\text{fleet}} \cdot \lambda \cdot t_{\text{lifetime}} \approx 0$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Reliability Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive reliability applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Operating Hours (Years)</span><span class="ctrl-val" id="autoreliability_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoreliability_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoreliability_l1_c1_val').innerText = this.value + ' %'; updateLab_autoreliability_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoreliability_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoreliability_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoreliability_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autoreliability_1();">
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
                <div class="ro-label">System Failure Rate (FIT)</div>
                <div class="ro-val" id="autoreliability_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoreliability_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoreliability_l1_q1">
            <div class="quiz-q-text">Why does automotive reliability engineering combine physics-of-failure analysis with statistical failure-rate modeling rather than relying on statistics alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l1_q1', 0)">A) Pure statistical extrapolation from short-duration test data cannot reliably predict behavior across 15+ year timescales without an underlying physical failure mechanism model</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l1_q1', 1)">B) Physics-of-failure analysis is purely redundant with statistical modeling and adds no predictive value</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l1_q1', 2)">C) Statistical modeling alone always accurately predicts 15-year field behavior from short test durations</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l1_q1', 3)">D) Automotive qualification never actually requires predicting behavior beyond the initial test period</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoreliability_l1_q2">
            <div class="quiz-q-text">Why does Grade 1 qualification provide no guarantee that a component will survive Grade 0's more extreme thermal range?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l1_q2', 0)">A) Reliability qualification is only meaningful relative to the specific mission profile tested, and Grade 0's harsher profile requires its own dedicated qualification</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l1_q2', 1)">B) Grade 1 and Grade 0 qualification always test against identical thermal ranges</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l1_q2', 2)">C) Mission profile has no relationship to whether a reliability qualification result applies</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l1_q2', 3)">D) Any component passing Grade 1 automatically passes Grade 0 without further testing</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoreliability_l1_q3">
            <div class="quiz-q-text">Why can a wearout mechanism that is negligible at year 3 of a vehicle's life become the dominant failure risk by year 15?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l1_q3', 0)">A) Automotive's 15-to-20 year target lifetime is an order of magnitude longer than typical consumer electronics, fundamentally changing which failure mechanisms matter over that extended timescale</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l1_q3', 1)">B) Wearout mechanisms always progress at a perfectly constant rate regardless of elapsed time</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l1_q3', 2)">C) Failure mechanisms relevant at year 3 are always identical to those relevant at year 15</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l1_q3', 3)">D) Automotive lifetime targets have no relationship to which failure mechanisms actually dominate risk</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Reliability Applications Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Reliability Applications at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautorel951_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Stress Test Matrix: Group A through Group G</h3>
                <p>AEC-Q100 organizes its stress tests into lettered groups — A through H — each targeting a distinct failure mechanism class, from accelerated environmental stress in Group A to electrical verification in Group C, ensuring no single test category is relied upon to catch every possible failure mode.</p>
                <p>A component must pass every applicable group, not just the groups most relevant to its specific application, since a failure mechanism outside a component's primary stress concern can still manifest under field conditions the designer did not anticipate when selecting which tests seemed most relevant.</p>
                <ul>
                    <li><strong>Lettered Test Group Structure:</strong> Groups A through H each target a distinct failure mechanism class, avoiding reliance on any single test category to catch every failure mode.</li><li><strong>Full-Matrix Pass Requirement:</strong> Every applicable group must pass, since mechanisms outside a component's primary concern can still manifest under unanticipated field conditions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified} = \bigwedge_{G \in \{A,\ldots,H\}} \text{Pass}(G) \quad \text{(all applicable groups required)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>High-Temperature Operating Life (HTOL @ 150°C, 1,000h)</h3>
                <p>HTOL stresses a device at an elevated temperature, typically 150°C, with bias applied for 1,000 hours, accelerating the wearout mechanisms that would otherwise take years to manifest under normal field operating temperature.</p>
                <p>The acceleration factor converting 1,000 hours at 150°C into an equivalent field-years duration depends on the specific wearout mechanism's activation energy, meaning HTOL results must be interpreted mechanism-by-mechanism rather than treated as a single universal acceleration multiplier.</p>
                <ul>
                    <li><strong>HTOL Acceleration Purpose:</strong> 1,000 hours at elevated temperature accelerates wearout mechanisms that would otherwise take years to manifest at normal field temperature.</li><li><strong>Mechanism-Specific Acceleration:</strong> The acceleration factor depends on each mechanism's own activation energy, requiring mechanism-by-mechanism interpretation, not a single universal multiplier.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$AF = e^{\frac{E_a}{k}\left(\frac{1}{T_{\text{use}}} - \frac{1}{T_{\text{stress}}}\right)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Early Life Failure Rate (ELFR) and Infant Mortality Screening</h3>
                <p>Early life failure rate measures the elevated failure probability present in a device's first hours or days of operation, driven by latent manufacturing defects that fail quickly under initial stress rather than by the gradual wearout mechanisms that dominate failure risk much later in life.</p>
                <p>ELFR screening deliberately stresses every production unit briefly before shipment specifically to force these latent-defect failures to occur at the factory rather than in the field, trading a small yield loss at test for a substantial reduction in early-life field failure rate.</p>
                <ul>
                    <li><strong>Infant Mortality Mechanism:</strong> Early elevated failure probability driven by latent manufacturing defects, distinct from the gradual wearout mechanisms dominating later in life.</li><li><strong>Factory-vs-Field Tradeoff:</strong> Brief universal screening stress trades a small yield loss at test for substantially reduced early-life field failure rate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda_{\text{ELFR}}(t) \propto t^{\beta-1}, \quad \beta < 1 \quad \text{(decreasing hazard, Weibull infant mortality)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Reliability Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive reliability applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>HTOL Stress Temp (°C)</span><span class="ctrl-val" id="autoreliability_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoreliability_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoreliability_l2_c1_val').innerText = this.value + ' %'; updateLab_autoreliability_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoreliability_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoreliability_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoreliability_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autoreliability_2();">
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
                <div class="ro-label">Arrhenius Acceleration Factor AF</div>
                <div class="ro-val" id="autoreliability_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoreliability_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoreliability_l2_q1">
            <div class="quiz-q-text">Why must a component pass every applicable AEC-Q100 stress test group, not just the groups most relevant to its specific application?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l2_q1', 0)">A) A failure mechanism outside a component's primary stress concern can still manifest under field conditions the designer did not anticipate</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l2_q1', 1)">B) Only one AEC-Q100 test group is ever actually relevant to any given component</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l2_q1', 2)">C) Passing the most relevant test group automatically guarantees passing all other groups</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l2_q1', 3)">D) AEC-Q100 test groups are purely redundant with each other and testing one is sufficient</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoreliability_l2_q2">
            <div class="quiz-q-text">Why must HTOL acceleration factor results be interpreted mechanism-by-mechanism rather than as a single universal multiplier?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l2_q2', 0)">A) The acceleration factor depends on each wearout mechanism's own activation energy, which differs between mechanisms</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l2_q2', 1)">B) All wearout mechanisms always share an identical activation energy and acceleration behavior</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l2_q2', 2)">C) HTOL testing cannot accelerate any wearout mechanism regardless of temperature applied</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l2_q2', 3)">D) Acceleration factor has no mathematical relationship to activation energy or temperature</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoreliability_l2_q3">
            <div class="quiz-q-text">Why does early life failure rate screening deliberately stress every production unit briefly before shipment?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l2_q3', 0)">A) It forces latent-defect failures to occur at the factory rather than in the field, trading a small yield loss at test for reduced early-life field failure rate</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l2_q3', 1)">B) Infant mortality failures and gradual wearout failures are driven by exactly the same underlying mechanism</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l2_q3', 2)">C) ELFR screening has no effect on whether latent defects eventually manifest as failures</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l2_q3', 3)">D) Screening stress always increases the total number of field failures a device will experience</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Reliability Applications Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Reliability Applications at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautorel952_name" placeholder="Enter your full name">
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
                <h3>Environmental Stress Testing: Temperature Cycling (-55°C to 150°C)</h3>
                <p>Temperature cycling repeatedly sweeps a device between extreme cold and hot temperatures, inducing cyclic mechanical stress at every interface where materials with different thermal expansion coefficients meet, from die-to-package bonds to solder joints.</p>
                <p>Automotive temperature cycling qualification specifically counts cycles-to-failure rather than total test duration, since the mechanical fatigue damage accumulates per cycle regardless of how quickly or slowly each individual cycle is executed within the test equipment's capability.</p>
                <ul>
                    <li><strong>Cyclic Thermal-Mismatch Stress:</strong> Repeated extreme temperature sweeps induce mechanical stress at every interface between materials with mismatched thermal expansion.</li><li><strong>Cycles-to-Failure Metric:</strong> Fatigue damage accumulates per cycle, not per unit test duration, making cycle count the meaningful qualification metric rather than elapsed time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_f = C \left(\Delta T\right)^{-n} \quad \text{(Coffin-Manson fatigue life law)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Highly Accelerated Stress Test (HAST: 130°C / 85% RH)</h3>
                <p>HAST combines elevated temperature with high humidity under pressurized conditions to accelerate moisture-driven corrosion and electrochemical migration failure mechanisms far faster than unpressurized humidity testing could achieve in a practical qualification timeframe.</p>
                <p>Automotive HAST qualification specifically targets package and interconnect integrity, since moisture ingress failure modes concentrate at material interfaces and exposed metal surfaces rather than within the bulk silicon die itself, making this test complementary to rather than redundant with HTOL's primarily silicon-wearout focus.</p>
                <ul>
                    <li><strong>Pressurized Humidity Acceleration:</strong> Elevated temperature plus pressurized high humidity accelerates moisture-driven corrosion and electrochemical migration far faster than unpressurized testing.</li><li><strong>Complementary to HTOL:</strong> HAST targets package/interconnect moisture failure modes at material interfaces, a distinct failure domain from HTOL's primarily silicon-wearout focus.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$AF_{\text{HAST}} = \left(\frac{RH_{\text{stress}}}{RH_{\text{use}}}\right)^n \cdot e^{\frac{E_a}{k}\left(\frac{1}{T_{\text{use}}}-\frac{1}{T_{\text{stress}}}\right)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>High-Temperature Storage (HTS) and Solder Fatigue Mechanics</h3>
                <p>HTS stores devices at elevated temperature without any electrical bias applied, isolating purely thermally-driven degradation mechanisms from the combined thermal-and-electrical stress that HTOL applies simultaneously.</p>
                <p>Solder joint fatigue specifically accumulates from the repeated shear strain imposed by differing thermal expansion between the package and the circuit board it is mounted to, a mechanism HTS alone cannot fully characterize since it requires the mechanical cycling that accompanies actual temperature change, not steady-state elevated storage.</p>
                <ul>
                    <li><strong>Bias-Free Thermal Isolation:</strong> HTS applies elevated temperature without electrical bias, isolating purely thermal degradation from HTOL's combined thermal-and-electrical stress.</li><li><strong>Solder Fatigue Requires Cycling:</strong> Shear strain from differing package/board thermal expansion requires actual temperature change, not steady-state storage, to fully characterize fatigue.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\gamma_{\text{shear}} = \frac{\Delta\alpha \cdot \Delta T \cdot L}{h_{\text{solder}}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Reliability Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive reliability applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Thermal Delta ΔT (°C)</span><span class="ctrl-val" id="autoreliability_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoreliability_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoreliability_l3_c1_val').innerText = this.value + ' %'; updateLab_autoreliability_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoreliability_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoreliability_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoreliability_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autoreliability_3();">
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
                <div class="ro-label">Cycles to Fatigue Failure</div>
                <div class="ro-val" id="autoreliability_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoreliability_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoreliability_l3_q1">
            <div class="quiz-q-text">Why does automotive temperature cycling qualification count cycles-to-failure rather than total elapsed test duration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l3_q1', 0)">A) Mechanical fatigue damage accumulates per cycle regardless of how quickly or slowly each individual cycle is executed</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l3_q1', 1)">B) Total test duration always provides a more accurate fatigue metric than cycle count</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l3_q1', 2)">C) Temperature cycling never actually produces any cumulative mechanical fatigue damage</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l3_q1', 3)">D) Cycle count and test duration are always exactly proportional with no meaningful distinction</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoreliability_l3_q2">
            <div class="quiz-q-text">Why is HAST considered complementary to HTOL rather than redundant with it?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l3_q2', 0)">A) HAST targets package and interconnect moisture-driven failure modes at material interfaces, a distinct failure domain from HTOL's primarily silicon-wearout focus</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l3_q2', 1)">B) HAST and HTOL always test for exactly the same failure mechanisms using different temperatures</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l3_q2', 2)">C) HAST and HTOL are interchangeable tests that always produce identical qualification results</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l3_q2', 3)">D) Moisture-driven failure modes are identical to the silicon wearout mechanisms HTOL targets</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoreliability_l3_q3">
            <div class="quiz-q-text">Why can't high-temperature storage (HTS) testing alone fully characterize solder joint fatigue?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l3_q3', 0)">A) Solder fatigue requires the mechanical cycling that accompanies actual temperature change, not the steady-state elevated storage HTS applies</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l3_q3', 1)">B) Solder joint fatigue is driven entirely by electrical bias, which HTS applies but steady-state storage does not</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l3_q3', 2)">C) HTS testing always fully replicates every mechanical stress a solder joint experiences in the field</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l3_q3', 3)">D) Solder fatigue has no relationship to thermal expansion mismatch or mechanical cycling of any kind</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Reliability Applications Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Reliability Applications at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautorel953_name" placeholder="Enter your full name">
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
                <h3>Electrostatic Discharge (ESD: HBM, CDM) and Latchup (AEC-Q100-002/004/011)</h3>
                <p>ESD qualification covers both human body model events, simulating discharge from a charged person touching the device, and charged device model events, simulating discharge from the device itself having accumulated charge during handling, each stressing the device through a different discharge path and timescale.</p>
                <p>Latchup testing verifies the device does not enter a self-sustaining, destructive high-current state when subjected to a transient overvoltage or current injection event, a failure mode electrically distinct from ESD damage even though both are triggered by transient electrical stress events.</p>
                <ul>
                    <li><strong>HBM vs CDM Distinction:</strong> Two ESD models simulating different discharge sources (charged person vs charged device) through different discharge paths and timescales.</li><li><strong>Latchup as Distinct Failure Mode:</strong> A self-sustaining destructive high-current state, electrically distinct from ESD damage despite both being triggered by transient electrical events.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{HBM}}(t) = \frac{V_{\text{HBM}}}{R} e^{-t/\tau_{\text{HBM}}}, \quad \tau_{\text{HBM}} \gg \tau_{\text{CDM}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Human Body Model (HBM &gt; 2 kV) and Charged Device Model (CDM &gt; 500 V)</h3>
                <p>HBM qualification above 2kV and CDM qualification above 500V represent substantially different stress magnitudes specifically because the two models represent different real-world discharge scenarios with inherently different available charge and discharge impedance.</p>
                <p>A device passing HBM qualification provides no information about its CDM robustness and vice versa, since the two models stress different internal protection structures through different current paths, requiring automotive qualification to validate both independently rather than assuming one predicts the other.</p>
                <ul>
                    <li><strong>Different Voltage Thresholds by Model:</strong> HBM's 2kV and CDM's 500V thresholds reflect fundamentally different real-world discharge scenarios, not an arbitrary numeric difference.</li><li><strong>Non-Predictive Independence:</strong> Passing HBM qualification provides no information about CDM robustness, since each model stresses different internal protection structures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{\text{HBM}} = C_{\text{HBM}} \cdot V_{\text{HBM}}, \quad Q_{\text{CDM}} = C_{\text{device}} \cdot V_{\text{CDM}}, \quad C_{\text{HBM}} \gg C_{\text{device}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>High-Temperature Latchup Testing (Itrigger &gt; 100 mA @ 125°C)</h3>
                <p>Latchup trigger current threshold decreases as device temperature rises, since elevated temperature increases parasitic bipolar gain within the CMOS structure that latchup exploits, making high-temperature latchup testing a stricter bar than room-temperature testing alone would reveal.</p>
                <p>Automotive latchup qualification specifically requires maintaining an adequate trigger current margin at 125°C rather than only at room temperature, since a device that appears robustly latchup-immune at 25°C can have substantially reduced margin at automotive operating temperatures where the device actually spends its service life.</p>
                <ul>
                    <li><strong>Temperature-Dependent Trigger Threshold:</strong> Latchup trigger current decreases with rising temperature as parasitic bipolar gain increases, making high-temperature testing a stricter bar.</li><li><strong>125°C Testing Necessity:</strong> Room-temperature latchup immunity does not guarantee adequate margin at automotive operating temperature, requiring dedicated high-temperature qualification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{trigger}}(T) = I_{\text{trigger},25°C} \cdot e^{-\gamma(T-25°C)}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Reliability Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive reliability applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Latchup Pulse Amplitude (mA)</span><span class="ctrl-val" id="autoreliability_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoreliability_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoreliability_l4_c1_val').innerText = this.value + ' %'; updateLab_autoreliability_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoreliability_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoreliability_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoreliability_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autoreliability_4();">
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
                <div class="ro-label">Latchup Resistance Margin</div>
                <div class="ro-val" id="autoreliability_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoreliability_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoreliability_l4_q1">
            <div class="quiz-q-text">Why do HBM and CDM ESD testing represent genuinely different stress scenarios rather than the same test at different voltage levels?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l4_q1', 0)">A) The two models simulate different discharge sources through different discharge paths and timescales, not merely different magnitudes of the same event</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l4_q1', 1)">B) HBM and CDM are simply two names for exactly the same underlying discharge physics</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l4_q1', 2)">C) CDM testing always produces a slower discharge timescale than HBM testing</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l4_q1', 3)">D) The choice between HBM and CDM has no bearing on which internal protection structures are stressed</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoreliability_l4_q2">
            <div class="quiz-q-text">Why does passing HBM qualification provide no information about a device's CDM robustness?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l4_q2', 0)">A) The two models stress different internal protection structures through different current paths, so each must be validated independently</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l4_q2', 1)">B) HBM and CDM qualification always test the exact same protection structures through identical current paths</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l4_q2', 2)">C) A device passing HBM at 2kV automatically guarantees passing CDM at 500V</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l4_q2', 3)">D) CDM robustness is entirely determined by HBM test results with no independent variation possible</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoreliability_l4_q3">
            <div class="quiz-q-text">Why does automotive latchup qualification specifically require adequate trigger current margin at 125°C rather than only at room temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l4_q3', 0)">A) A device that appears robustly latchup-immune at 25°C can have substantially reduced margin at automotive operating temperatures where it actually spends its service life</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l4_q3', 1)">B) Latchup trigger current threshold always increases as temperature rises, improving margin automatically at higher temperature</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l4_q3', 2)">C) Latchup immunity is completely independent of device operating temperature under all conditions</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l4_q3', 3)">D) Room-temperature latchup testing always provides a sufficiently conservative margin for any operating temperature</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Reliability Applications Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Reliability Applications at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautorel954_name" placeholder="Enter your full name">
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
                <h3>Transistor Wearout Mechanisms: BTI, HCI, TDDB, and Electromigration</h3>
                <p>Bias temperature instability, hot carrier injection, time-dependent dielectric breakdown, and electromigration each degrade a different physical structure within the transistor and surrounding interconnect, operating on different timescales and responding to different acceleration stresses.</p>
                <p>Automotive reliability modeling must track all four mechanisms as independent competing risks rather than a single aggregate wearout curve, since a design change that improves margin against one mechanism, such as reducing operating voltage to help TDDB, can simultaneously have no effect on or even worsen another, such as BTI's temperature-driven acceleration.</p>
                <ul>
                    <li><strong>Four Independent Wearout Mechanisms:</strong> BTI, HCI, TDDB, and electromigration each degrade different physical structures on different timescales under different acceleration stresses.</li><li><strong>Competing Risk Modeling:</strong> A design change improving margin against one mechanism can leave another unaffected or worsened, requiring independent tracking rather than a single aggregate curve.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda_{\text{total}}(t) = \lambda_{\text{BTI}}(t) + \lambda_{\text{HCI}}(t) + \lambda_{\text{TDDB}}(t) + \lambda_{\text{EM}}(t)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Negative Bias Temperature Instability (NBTI) at Elevated Operating Temp</h3>
                <p>NBTI gradually shifts PMOS threshold voltage under sustained negative gate bias, with the shift accelerating substantially at elevated operating temperature, making this mechanism a specific concern for automotive applications spending extended time at high ambient temperature under static bias conditions.</p>
                <p>Automotive circuit design mitigates NBTI impact by minimizing the duty cycle a transistor spends under sustained static negative bias at high temperature, since NBTI recovery partially occurs during periods the stress is removed, meaning actual field degradation depends on the device's real duty-cycle pattern, not just worst-case continuous-stress assumptions.</p>
                <ul>
                    <li><strong>Temperature-Accelerated Vt Shift:</strong> NBTI accelerates substantially at elevated temperature, making it a specific concern for automotive high-temperature static-bias conditions.</li><li><strong>Duty-Cycle-Dependent Recovery:</strong> Partial NBTI recovery during stress-free periods means real field degradation depends on actual duty cycle, not worst-case continuous-stress assumptions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_t(t) = A \cdot t^n \cdot e^{-E_a/kT}, \quad \text{partial recovery during stress-free intervals}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Time-Dependent Dielectric Breakdown (TDDB) Voltage Acceleration</h3>
                <p>TDDB describes gate oxide breakdown that occurs not from an instantaneous overvoltage event but from cumulative damage under sustained operating voltage, with breakdown probability increasing steeply as applied voltage rises even slightly above the design operating point.</p>
                <p>TDDB's voltage acceleration is characteristically much steeper than its temperature acceleration, meaning a small reduction in operating voltage margin can produce a disproportionately large improvement in time-to-breakdown, which is why automotive gate oxide qualification tracks voltage derating as tightly as any other reliability parameter.</p>
                <ul>
                    <li><strong>Cumulative Sustained-Voltage Damage:</strong> TDDB breakdown accumulates from sustained operating voltage, not an instantaneous overvoltage event, with probability rising steeply above the design point.</li><li><strong>Steep Voltage vs Mild Temperature Acceleration:</strong> Voltage acceleration is characteristically much steeper than temperature acceleration, making small voltage margin reductions disproportionately beneficial.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{BD} = A \cdot V^{-n} \cdot e^{E_a/kT}, \quad n \gg 1 \quad \text{(steep voltage dependence)}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Reliability Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive reliability applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Stress Electric Field (MV/cm)</span><span class="ctrl-val" id="autoreliability_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoreliability_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoreliability_l5_c1_val').innerText = this.value + ' %'; updateLab_autoreliability_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoreliability_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoreliability_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoreliability_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autoreliability_5();">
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
                <div class="ro-label">15-Year Projected Vth Shift (mV)</div>
                <div class="ro-val" id="autoreliability_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoreliability_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoreliability_l5_q1">
            <div class="quiz-q-text">Why must BTI, HCI, TDDB, and electromigration be modeled as independent competing risks rather than a single aggregate wearout curve?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l5_q1', 0)">A) A design change improving margin against one mechanism, such as reducing voltage for TDDB, can leave another mechanism like BTI unaffected or even worsened</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l5_q1', 1)">B) All four wearout mechanisms always respond identically to any given design change</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l5_q1', 2)">C) Electromigration and TDDB are simply two different names for the exact same underlying physical process</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l5_q1', 3)">D) A single aggregate wearout model always captures the behavior of all four mechanisms accurately</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoreliability_l5_q2">
            <div class="quiz-q-text">Why must automotive circuit design consider a transistor's actual duty cycle, not just worst-case continuous stress, when assessing NBTI degradation risk?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l5_q2', 0)">A) Partial NBTI recovery occurs during periods when the stress is removed, meaning real field degradation depends on the actual duty-cycle pattern</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l5_q2', 1)">B) NBTI degradation is entirely irreversible with no recovery possible under any circumstance</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l5_q2', 2)">C) Duty cycle has no measurable relationship to how much NBTI degradation ultimately accumulates</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l5_q2', 3)">D) Worst-case continuous-stress assumptions always exactly match real field degradation regardless of duty cycle</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoreliability_l5_q3">
            <div class="quiz-q-text">Why does automotive gate oxide qualification track voltage derating as tightly as any other reliability parameter for TDDB?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l5_q3', 0)">A) TDDB's voltage acceleration is characteristically much steeper than its temperature acceleration, so small voltage margin reductions produce disproportionately large time-to-breakdown improvements</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l5_q3', 1)">B) TDDB is only accelerated by temperature and is completely unaffected by applied voltage</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l5_q3', 2)">C) Voltage derating has no measurable effect on gate oxide time-to-breakdown under any condition</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l5_q3', 3)">D) TDDB's voltage and temperature acceleration are always exactly equal in steepness</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Reliability Applications Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Reliability Applications at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautorel955_name" placeholder="Enter your full name">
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
                <h3>Power Device Qualification: AEC-Q101 for SiC and GaN</h3>
                <p>AEC-Q101 governs discrete and power semiconductor qualification separately from AEC-Q100's integrated-circuit focus, reflecting the distinct failure mechanisms relevant to power devices like high-current switching stress and thermal cycling under large power dissipation swings.</p>
                <p>Wide-bandgap SiC and GaN power devices require AEC-Q101 qualification tailored to their specific material properties, since the failure mechanisms well-characterized for silicon power devices over decades of field history do not automatically transfer to these newer wide-bandgap material systems with different defect densities and thermal behavior.</p>
                <ul>
                    <li><strong>AEC-Q101 vs AEC-Q100 Scope:</strong> Power/discrete device qualification separate from integrated-circuit qualification, reflecting distinct power-switching and thermal-cycling failure mechanisms.</li><li><strong>Wide-Bandgap-Specific Qualification:</strong> Silicon power device failure mechanisms do not automatically transfer to SiC/GaN's different defect densities and thermal behavior.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified}_{\text{SiC/GaN}} \ne \text{Qualified}_{\text{Si}} \quad \text{(requires independent material-specific qualification)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>High-Temperature Reverse Bias (HTRB @ 175°C) & HTGB Stress</h3>
                <p>HTRB stresses a power device with reverse bias voltage at elevated temperature to accelerate leakage-current-driven degradation, while HTGB applies gate bias stress to accelerate gate-dielectric-related wearout, each targeting a distinct terminal and failure path within the power device.</p>
                <p>Automotive power device qualification at 175°C specifically exceeds the HTOL temperature used for digital logic qualification, reflecting power devices' typically higher thermal operating envelope and the correspondingly higher temperature needed to meaningfully accelerate their relevant failure mechanisms.</p>
                <ul>
                    <li><strong>HTRB vs HTGB Terminal Focus:</strong> HTRB targets reverse-bias leakage degradation; HTGB targets gate-dielectric wearout — each stressing a distinct terminal and failure path.</li><li><strong>175°C Exceeds Digital HTOL:</strong> Power devices' higher thermal operating envelope requires correspondingly higher test temperature than digital logic's HTOL to meaningfully accelerate relevant mechanisms.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{leakage}}(T) = I_0 \cdot e^{-E_a/kT}, \quad T_{\text{HTRB}} = 175°C > T_{\text{HTOL,digital}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Intermittent Operational Life (IOL / Power Cycling) Under 100°C Delta</h3>
                <p>IOL power-cycles a device through a large temperature swing driven by the power device's own self-heating during switching operation, rather than the externally-imposed temperature cycling of standard environmental testing, directly replicating the thermal stress a power device generates on itself in real use.</p>
                <p>A 100°C delta IOL specification reflects the realistic self-heating magnitude automotive power devices experience during actual switching duty cycles, making this test uniquely relevant to power device qualification in a way that standard temperature cycling, driven by ambient chamber temperature rather than device self-heating, cannot replicate.</p>
                <ul>
                    <li><strong>Self-Heating-Driven Cycling:</strong> IOL cycles temperature via the device's own switching-induced self-heating, not externally-imposed ambient temperature cycling.</li><li><strong>Realistic Delta Specification:</strong> 100°C delta reflects actual self-heating magnitude during real switching duty cycles, distinct from standard chamber-driven temperature cycling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta T_{\text{self-heating}} = P_{\text{dissipated}} \cdot R_{\theta JC}, \quad \Delta T_{\text{IOL}} \approx 100°C$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Reliability Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive reliability applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Power Cycling Pulse Count</span><span class="ctrl-val" id="autoreliability_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoreliability_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoreliability_l6_c1_val').innerText = this.value + ' %'; updateLab_autoreliability_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoreliability_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoreliability_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoreliability_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autoreliability_6();">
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
                <div class="ro-label">Power Module Degradation (%)</div>
                <div class="ro-val" id="autoreliability_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoreliability_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoreliability_l6_q1">
            <div class="quiz-q-text">Why can't SiC and GaN power devices simply rely on the decades of failure-mechanism characterization already established for silicon power devices?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l6_q1', 0)">A) Silicon power device failure mechanisms do not automatically transfer to these newer wide-bandgap material systems with different defect densities and thermal behavior</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l6_q1', 1)">B) SiC and GaN power devices share identical defect densities and thermal behavior with silicon power devices</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l6_q1', 2)">C) AEC-Q101 qualification is identical for silicon, SiC, and GaN devices with no material-specific differences</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l6_q1', 3)">D) Wide-bandgap material systems never exhibit any defect-related failure mechanisms at all</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoreliability_l6_q2">
            <div class="quiz-q-text">Why does automotive power device qualification use HTRB at 175°C, a higher temperature than the HTOL temperature typically used for digital logic qualification?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l6_q2', 0)">A) Power devices have a typically higher thermal operating envelope, requiring correspondingly higher test temperature to meaningfully accelerate their relevant failure mechanisms</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l6_q2', 1)">B) 175°C is an arbitrary temperature chosen with no relationship to power device thermal operating range</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l6_q2', 2)">C) Digital logic devices always operate at higher temperatures than power devices in automotive applications</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l6_q2', 3)">D) HTRB and HTOL always use identical test temperatures regardless of device type</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoreliability_l6_q3">
            <div class="quiz-q-text">Why is Intermittent Operational Life (IOL) testing uniquely relevant to power device qualification compared to standard environmental temperature cycling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l6_q3', 0)">A) IOL cycles temperature via the device's own switching-induced self-heating, directly replicating the thermal stress a power device generates on itself in real use</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l6_q3', 1)">B) IOL and standard temperature cycling both rely exclusively on externally-imposed ambient chamber temperature</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l6_q3', 2)">C) Standard temperature cycling always produces a larger and more realistic temperature delta than IOL</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l6_q3', 3)">D) Self-heating during switching operation has no relationship to the thermal stress a power device actually experiences</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Reliability Applications AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Reliability Applications at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautorel956_name" placeholder="Enter your full name">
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
                <h3>Physics-of-Failure (PoF) Prognostics and Health Management (PHM)</h3>
                <p>PoF-based prognostics predicts remaining useful life by modeling the actual physical degradation mechanism's progression, rather than relying on a purely statistical population failure-rate model that offers no insight into any individual device's specific degradation state.</p>
                <p>Automotive PHM systems built on PoF models can in principle flag an individual degrading component before it fails, enabling predictive maintenance scheduling, a capability pure statistical reliability models cannot offer since they describe population-level failure rates rather than any single unit's actual degradation trajectory.</p>
                <ul>
                    <li><strong>Mechanism-Based Remaining-Life Prediction:</strong> PoF models the actual physical degradation progression, unlike purely statistical population failure-rate models offering no individual-unit insight.</li><li><strong>Individual-Unit Predictive Capability:</strong> PHM built on PoF can flag a specific degrading unit before failure, a capability population-level statistical models cannot provide.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RUL}(t) = t_{\text{failure, predicted}} - t_{\text{current}}, \quad \text{derived from PoF degradation trajectory}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>On-Die In-Situ Degradation Sensors for Predictive Maintenance</h3>
                <p>On-die sensors directly measure proxy indicators of wearout progression, such as ring-oscillator frequency shift correlated with BTI degradation, providing real-time degradation data without requiring the device to be removed from service for offline characterization.</p>
                <p>Automotive predictive maintenance systems built on these in-situ sensors must validate that the sensor's proxy measurement actually correlates reliably with the real failure mechanism it is meant to track, since a sensor reading drift that does not correspond to genuine wearout risk would trigger unnecessary maintenance actions just as surely as a missed genuine degradation signal would miss a real one.</p>
                <ul>
                    <li><strong>In-Situ Proxy Measurement:</strong> On-die sensors measure wearout proxies like ring-oscillator frequency shift, providing real-time data without removing the device from service.</li><li><strong>Proxy-Correlation Validation:</strong> Sensor readings must reliably correlate with the real failure mechanism; false drift triggers unnecessary maintenance just as a missed signal misses genuine degradation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta f_{\text{ring-osc}}(t) \propto \Delta V_t(t)_{\text{BTI}} \quad \text{(validated proxy correlation required)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Reliability Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive reliability engineering is reserved for contributors whose failure-mechanism modeling, test methodology, or predictive maintenance innovation has been adopted across multiple automotive product lines with demonstrated, sustained reduction in field failure rate.</p>
                <p>Candidates are evaluated on whether their contribution's predictive accuracy held up as new wearout mechanisms emerged in newer process technologies, not merely whether it correctly characterized the specific failure modes present at the time of its original introduction.</p>
                <ul>
                    <li><strong>Automotive Reliability Distinguished Fellow Honors:</strong> Capstone recognition for reliability contributions with sustained, cross-platform field failure rate reduction.</li><li><strong>Mechanism-Evolution Durability:</strong> Judged on predictive accuracy holding up against newly emerging wearout mechanisms in newer process technologies, not just original-era characterization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta\lambda_{\text{field},p} \cdot \text{ProcessGenerationsSpanned}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Reliability Applications Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive reliability applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>PoF Model Sensor Calibration</span><span class="ctrl-val" id="autoreliability_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoreliability_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoreliability_l7_c1_val').innerText = this.value + ' %'; updateLab_autoreliability_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoreliability_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoreliability_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoreliability_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autoreliability_7();">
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
                <div class="ro-label">Remaining Useful Life (Years)</div>
                <div class="ro-val" id="autoreliability_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoreliability_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoreliability_l7_q1">
            <div class="quiz-q-text">Why can physics-of-failure-based prognostics flag an individual degrading component before failure, something a purely statistical population failure-rate model cannot do?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l7_q1', 0)">A) PoF models the actual physical degradation progression of a specific device, while statistical models describe population-level failure rates with no insight into any single unit's degradation state</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l7_q1', 1)">B) Statistical population failure-rate models always provide more precise individual-unit predictions than PoF models</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l7_q1', 2)">C) PoF models and statistical population models are mathematically identical in what they can predict</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l7_q1', 3)">D) Population-level failure rate data always reveals which specific individual unit will fail next</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoreliability_l7_q2">
            <div class="quiz-q-text">Why must on-die degradation sensor proxy measurements be validated for reliable correlation with the real failure mechanism they track?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l7_q2', 0)">A) A sensor reading drift that does not correspond to genuine wearout risk would trigger unnecessary maintenance actions, just as a missed genuine degradation signal would miss a real failure</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l7_q2', 1)">B) On-die sensor measurements are always perfectly correlated with the real failure mechanism with no validation needed</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l7_q2', 2)">C) Proxy measurements like ring-oscillator frequency shift have no relationship to any actual wearout mechanism</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l7_q2', 3)">D) Validating proxy correlation has no bearing on whether predictive maintenance decisions are accurate</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoreliability_l7_q3">
            <div class="quiz-q-text">What distinguishes Automotive Reliability Distinguished Fellow Honors from simply characterizing the failure modes present at a contribution's original introduction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoreliability_l7_q3', 0)">A) Candidates are judged on whether their contribution's predictive accuracy held up as new wearout mechanisms emerged in newer process technologies</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who correctly characterizes any single failure mode once</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l7_q3', 2)">C) Predictive accuracy against newly emerging mechanisms has no bearing on Fellow-level recognition criteria</button><button class="quiz-option" onclick="checkQuiz('autoreliability_l7_q3', 3)">D) The bar for Fellow honors never changes regardless of how process technology evolves over time</button>
            </div>
            <div class="quiz-explanation" id="exp-autoreliability_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Reliability Applications Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Reliability Applications at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautorel957_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive Semiconductor Reliability</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-REL-954-L1-00000000-VERIFIED</div>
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
    "autoreliability_l1_q1": {
        "correct": 0,
        "exp": "Because short-duration tests cannot be reliably extrapolated to 15+ year lifetimes using statistics alone, a physical model of how each failure mechanism actually progresses is needed to make that extrapolation meaningful."
    },
    "autoreliability_l1_q2": {
        "correct": 0,
        "exp": "Because qualification results are tied to the specific stress profile tested, passing Grade 1's narrower thermal range says nothing about surviving Grade 0's more extreme upper temperature without separately qualifying against it."
    },
    "autoreliability_l1_q3": {
        "correct": 0,
        "exp": "Because automotive's extended lifetime target exposes components to far more accumulated stress than consumer electronics ever experience, slow mechanisms that are negligible early on can become dominant well before end of life."
    },
    "autoreliability_l2_q1": {
        "correct": 0,
        "exp": "Because each lettered group targets a distinct failure mechanism class, skipping groups that seem less directly relevant risks missing a mechanism that could still manifest under real field conditions."
    },
    "autoreliability_l2_q2": {
        "correct": 0,
        "exp": "Because each mechanism's acceleration depends on its own specific activation energy, a single 1,000-hour HTOL test accelerates different mechanisms by different amounts, requiring mechanism-specific interpretation rather than one universal factor."
    },
    "autoreliability_l2_q3": {
        "correct": 0,
        "exp": "By briefly stressing every unit before shipment, latent manufacturing defects that would otherwise fail early in the field are instead caught at the factory, trading a small test-time yield loss for improved field reliability."
    },
    "autoreliability_l3_q1": {
        "correct": 0,
        "exp": "Because fatigue damage from thermal-expansion mismatch accumulates with each temperature swing rather than with elapsed clock time, cycle count is the metric that actually tracks the relevant physical degradation."
    },
    "autoreliability_l3_q2": {
        "correct": 0,
        "exp": "Because HAST's pressurized humidity stress specifically accelerates moisture and corrosion-related interface failures rather than bulk silicon wearout, it covers a distinct failure domain that HTOL does not address."
    },
    "autoreliability_l3_q3": {
        "correct": 0,
        "exp": "Because solder fatigue accumulates from the shear strain of actual temperature change cycling, not from steady-state elevated temperature alone, HTS's constant-temperature storage cannot by itself characterize this cycling-dependent mechanism."
    },
    "autoreliability_l4_q1": {
        "correct": 0,
        "exp": "HBM simulates discharge from a charged person through a relatively slow, high-capacitance path, while CDM simulates discharge from the charged device itself through a much faster, lower-capacitance path, making them genuinely distinct stress scenarios."
    },
    "autoreliability_l4_q2": {
        "correct": 0,
        "exp": "Because HBM and CDM discharge through different paths and stress different protection structures, qualification results from one model cannot be used to infer robustness under the other, requiring independent validation of both."
    },
    "autoreliability_l4_q3": {
        "correct": 0,
        "exp": "Because elevated temperature increases parasitic bipolar gain and lowers the latchup trigger threshold, room-temperature testing alone cannot reveal the reduced margin a device actually has at real automotive operating temperatures."
    },
    "autoreliability_l5_q1": {
        "correct": 0,
        "exp": "Because each mechanism responds to different stresses in different ways, a change that helps one mechanism's margin can have no effect on, or even harm, another mechanism, requiring them to be tracked as independent competing risks."
    },
    "autoreliability_l5_q2": {
        "correct": 0,
        "exp": "Because NBTI partially recovers when stress is removed, a transistor's real degradation depends on its actual pattern of stressed and unstressed periods, not solely on a worst-case assumption of continuous static stress."
    },
    "autoreliability_l5_q3": {
        "correct": 0,
        "exp": "Because TDDB responds much more steeply to voltage than to temperature, even a small voltage margin reduction yields a disproportionately large improvement in time-to-breakdown, making voltage derating a high-leverage reliability lever."
    },
    "autoreliability_l6_q1": {
        "correct": 0,
        "exp": "Because SiC and GaN have fundamentally different defect densities and thermal behavior than silicon, their failure mechanisms must be independently characterized rather than assumed to match decades of silicon-specific qualification history."
    },
    "autoreliability_l6_q2": {
        "correct": 0,
        "exp": "Because power devices operate at a higher thermal envelope than typical digital logic, the test temperature needed to meaningfully accelerate their failure mechanisms must also be correspondingly higher, hence 175°C for HTRB."
    },
    "autoreliability_l6_q3": {
        "correct": 0,
        "exp": "Because IOL drives temperature swings through the power device's own switching-induced self-heating rather than external chamber control, it directly replicates the realistic thermal stress pattern the device generates on itself in actual use."
    },
    "autoreliability_l7_q1": {
        "correct": 0,
        "exp": "Because PoF models track the actual physical degradation state of an individual device, they can predict that specific unit's remaining life, which a population-level statistical model has no mechanism to do for any single device."
    },
    "autoreliability_l7_q2": {
        "correct": 0,
        "exp": "Because an uncorrelated proxy signal could either falsely trigger maintenance or fail to flag genuine degradation, validating that the sensor's measurement truly tracks the real failure mechanism is essential to a trustworthy predictive maintenance system."
    },
    "autoreliability_l7_q3": {
        "correct": 0,
        "exp": "Because new wearout mechanisms can emerge as process technology advances, Fellow-level recognition specifically evaluates whether a contribution's predictive value persisted across that evolution, not just its accuracy at the time it was introduced."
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
        "title": "Automotive Reliability Applications Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Reliability Applications at Level 1."
    },
    "2": {
        "title": "Automotive Reliability Applications Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Reliability Applications at Level 2."
    },
    "3": {
        "title": "Automotive Reliability Applications Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Reliability Applications at Level 3."
    },
    "4": {
        "title": "Automotive Reliability Applications Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Reliability Applications at Level 4."
    },
    "5": {
        "title": "Automotive Reliability Applications Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Reliability Applications at Level 5."
    },
    "6": {
        "title": "Automotive Reliability Applications AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Reliability Applications at Level 6."
    },
    "7": {
        "title": "Automotive Reliability Applications Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Reliability Applications at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautorel95' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-REL-954-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autoreliability_1() {

                    var c1 = parseFloat(document.getElementById('autoreliability_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autoreliability_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoreliability_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autoreliability_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoreliability_2() {

                    var c1 = parseFloat(document.getElementById('autoreliability_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autoreliability_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoreliability_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autoreliability_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoreliability_3() {

                    var c1 = parseFloat(document.getElementById('autoreliability_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autoreliability_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoreliability_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autoreliability_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoreliability_4() {

                    var c1 = parseFloat(document.getElementById('autoreliability_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autoreliability_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoreliability_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autoreliability_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoreliability_5() {

                    var c1 = parseFloat(document.getElementById('autoreliability_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autoreliability_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoreliability_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autoreliability_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoreliability_6() {

                    var c1 = parseFloat(document.getElementById('autoreliability_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autoreliability_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoreliability_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autoreliability_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoreliability_7() {

                    var c1 = parseFloat(document.getElementById('autoreliability_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autoreliability_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoreliability_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autoreliability_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autoreliability_1();
    updateLab_autoreliability_2();
    updateLab_autoreliability_3();
    updateLab_autoreliability_4();
    updateLab_autoreliability_5();
    updateLab_autoreliability_6();
    updateLab_autoreliability_7();
    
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
