<?php
// CFS Automotive Wafer-Level Packaging
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Wafer-Level Packaging | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Wafer-Level Packaging: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring FOWLP, low-moisture polyimide RDLs, SAC305 solder fatigue, Kirkendall voiding, underfill capillary mechanics, and AEC-Q100 Grade 0 board-level reliability.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autowaferlevelpackaging.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Wafer-Level Packaging | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring FOWLP, low-moisture polyimide RDLs, SAC305 solder fatigue, Kirkendall voiding, underfill capillary mechanics, and AEC-Q100 Grade 0 board-level reliability.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autowaferlevelpackaging.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autowaferlevelpackaging.php" style="color: #76b900; font-weight: 700;">Automotive Wafer-Level Packaging <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Wafer-Level Packaging Masterclass
    </div>
    <h1>Automotive Wafer-Level Packaging</h1>
    <p>7-level masterclass exploring FOWLP, low-moisture polyimide RDLs, SAC305 solder fatigue, Kirkendall voiding, underfill capillary mechanics, and AEC-Q100 Grade 0 board-level reliability.</p>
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
                <h3>Automotive Wafer-Level Packaging (WLP) Architectures</h3>
                <p>Wafer-level packaging completes the entire package formation process while the die is still part of the full wafer, applying redistribution layers, bumping, and even molding before the wafer is ever diced into individual units, rather than packaging each die separately after dicing.</p>
                <p>Automotive WLP adoption specifically values the resulting package footprint, which closely approaches the bare die size itself, since this directly addresses the automotive module designer's board space constraints in ways a conventional leaded or wire-bonded package, with its inherently larger footprint beyond the die, cannot match.</p>
                <ul>
                    <li><strong>Wafer-Stage Package Completion:</strong> RDL, bumping, and molding are applied while the die remains part of the full wafer, rather than packaging each die separately after dicing.</li><li><strong>Near-Die-Size Footprint Benefit:</strong> WLP's package footprint closely approaches bare die size, directly addressing board space constraints a conventional leaded or wire-bonded package cannot match.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$A_{\text{package,WLP}} \approx A_{\text{die}}, \quad A_{\text{package,leaded}} \gg A_{\text{die}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Fan-In WLCSP vs Fan-Out WLP (FOWLP)</h3>
                <p>Fan-in wafer-level chip-scale packaging confines all bump connections within the die's own boundary, while fan-out WLP embeds the die in a larger reconstituted carrier that extends routing and bump placement beyond the die's physical edge, enabling more I/O connections than the die area alone could accommodate.</p>
                <p>Automotive package architecture selection between fan-in and fan-out depends on I/O count relative to die size, since a die with I/O requirements that exceed what fan-in's die-confined bump array can accommodate at a manufacturable pitch specifically requires fan-out's extended routing area to fit all required connections.</p>
                <ul>
                    <li><strong>Die-Confined vs Extended Routing:</strong> Fan-in confines bumps within the die boundary; fan-out embeds the die in a reconstituted carrier extending routing and bumps beyond the die's physical edge.</li><li><strong>I/O-Count-Driven Selection:</strong> A die whose I/O requirements exceed what fan-in's die-confined array can accommodate at manufacturable pitch specifically requires fan-out's extended routing area.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{I/O,max,fan-in}} \propto A_{\text{die}}, \quad N_{\text{I/O,max,fan-out}} \propto A_{\text{reconstituted carrier}} > A_{\text{die}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Miniaturization and Parasitic Inductance Suppression (&lt;0.5 nH)</h3>
                <p>WLP's extremely short interconnect path between die and board, compared to a conventional package's longer internal wire bonds or leadframe routing, directly reduces parasitic inductance to below 0.5 nanohenries, a reduction that matters increasingly as automotive switching frequencies and edge rates continue to rise.</p>
                <p>Automotive WLP qualification validates this inductance target specifically because even a small increase in parasitic inductance beyond this threshold can introduce measurable voltage overshoot during fast switching transitions, directly undermining the signal integrity benefit that motivated choosing WLP's miniaturized interconnect path over a conventional package in the first place.</p>
                <ul>
                    <li><strong>Short-Path Inductance Reduction:</strong> WLP's extremely short die-to-board interconnect path, versus conventional wire bonds or leadframe routing, directly reduces parasitic inductance below 0.5 nH.</li><li><strong>Threshold-Sensitive Signal Integrity:</strong> Even a small inductance increase beyond this target can introduce measurable voltage overshoot during fast switching, undermining the signal integrity benefit WLP was chosen to provide.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L_{\text{parasitic,WLP}} < 0.5\text{ nH} \ll L_{\text{parasitic,conventional package}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Wafer-Level Packaging Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wafer-level packaging.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Package Height (mm)</span><span class="ctrl-val" id="autowaferlevelpackaging_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autowaferlevelpackaging_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autowaferlevelpackaging_l1_c1_val').innerText = this.value + ' %'; updateLab_autowaferlevelpackaging_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autowaferlevelpackaging_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autowaferlevelpackaging_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autowaferlevelpackaging_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autowaferlevelpackaging_1();">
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
                <div class="ro-label">Parasitic Inductance (nH)</div>
                <div class="ro-val" id="autowaferlevelpackaging_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autowaferlevelpackaging_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l1_q1">
            <div class="quiz-q-text">Why does WLP's package footprint closely approach bare die size in a way a conventional leaded package cannot match?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l1_q1', 0)">A) WLP completes RDL, bumping, and molding while the die is still part of the full wafer, rather than packaging each die separately after dicing with added leadframe or wire-bond structure</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l1_q1', 1)">B) Conventional leaded packages always achieve smaller footprint than WLP for any given die size</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l1_q1', 2)">C) WLP and conventional packaging always produce identical package-to-die footprint ratios</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l1_q1', 3)">D) Package footprint has no relationship to whether packaging occurs at wafer-scale or per-die scale</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l1_q2">
            <div class="quiz-q-text">Why would a die with high I/O requirements relative to its size specifically need fan-out WLP rather than fan-in WLCSP?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l1_q2', 0)">A) Fan-in confines bumps within the die boundary, while fan-out's reconstituted carrier extends routing beyond the die edge to fit more I/O than the die area alone could accommodate</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l1_q2', 1)">B) Fan-in WLCSP always accommodates more I/O connections than fan-out WLP for any given die</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l1_q2', 2)">C) I/O count has no relationship to which packaging architecture, fan-in or fan-out, is required</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l1_q2', 3)">D) Fan-out WLP always confines bump placement strictly within the die's own physical boundary</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l1_q3">
            <div class="quiz-q-text">Why does automotive WLP qualification specifically validate parasitic inductance against a sub-0.5nH target?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l1_q3', 0)">A) Even a small increase in parasitic inductance beyond this threshold can introduce measurable voltage overshoot during fast switching, undermining the signal integrity benefit WLP was chosen for</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l1_q3', 1)">B) Parasitic inductance has no relationship to voltage overshoot during switching transitions</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l1_q3', 2)">C) WLP's parasitic inductance is always far higher than that of a conventional leaded package</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l1_q3', 3)">D) Signal integrity benefits are always preserved regardless of how much parasitic inductance increases</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Wafer-Level Packaging Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer-Level Packaging at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautowlp941_name" placeholder="Enter your full name">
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
                <h3>Redistribution Layers (RDL: Polyimide, PBO, Epoxy)</h3>
                <p>Redistribution layers route electrical connections from the die's original bond pad locations to new, more convenient bump locations elsewhere on the package, with polyimide, PBO, and epoxy dielectric materials each offering a different combination of mechanical flexibility, moisture resistance, and processing temperature compatibility.</p>
                <p>Automotive RDL dielectric material selection weighs mechanical flexibility against moisture resistance, since a more flexible material generally absorbs thermal-cycling-induced stress better but can also absorb more moisture, requiring the specific automotive application's dominant failure risk, whether mechanical fatigue or moisture-driven corrosion, to guide which property to prioritize.</p>
                <ul>
                    <li><strong>Flexible Routing to Convenient Bump Locations:</strong> RDL routes connections from original die bond pads to new bump locations, with polyimide/PBO/epoxy each trading flexibility, moisture resistance, and processing compatibility differently.</li><li><strong>Flexibility-vs-Moisture Tradeoff:</strong> More flexible materials better absorb thermal-cycling stress but can also absorb more moisture, requiring the dominant application failure risk to guide material prioritization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Flexibility} \uparrow \Rightarrow \text{StressAbsorption} \uparrow, \text{MoistureUptake} \uparrow \quad \text{(competing effects)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Dielectric Curing and Moisture Absorption (Water Uptake &lt; 1%)</h3>
                <p>RDL dielectric materials must cure fully to achieve their intended mechanical and electrical properties, with an inadequately cured film retaining excess moisture uptake capacity above the 1% target automotive qualification requires, since incomplete curing leaves unreacted chemical groups that readily absorb ambient moisture.</p>
                <p>Automotive dielectric cure qualification validates cure completeness through direct moisture uptake measurement on representative test coupons rather than relying solely on cure process parameters like time and temperature, since actual cure completeness can vary with film thickness and underlying topology in ways that a purely parametric cure recipe validation would not directly reveal.</p>
                <ul>
                    <li><strong>Incomplete-Cure Moisture Risk:</strong> Inadequately cured dielectric retains excess moisture uptake capacity above the 1% target, since unreacted chemical groups readily absorb ambient moisture.</li><li><strong>Direct Measurement Over Parametric Validation:</strong> Cure completeness validated through direct moisture uptake measurement, since actual completeness varies with thickness and topology beyond what cure time/temperature parameters alone reveal.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{WaterUptake}(\%) < 1\%, \quad \text{measured directly on representative coupons, not inferred from cure parameters}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Thick Copper RDL Lines for High-Current Routing</h3>
                <p>Automotive power delivery through WLP RDL requires thicker copper lines than standard signal routing to carry higher current without excessive resistive voltage drop or electromigration risk, a thickness requirement that introduces its own planarity and stress management challenges beyond what thin signal-routing RDL faces.</p>
                <p>Automotive thick copper RDL qualification validates that the increased line thickness does not introduce excessive stress on the underlying dielectric layers, since thick copper carries proportionally more intrinsic stress than thin copper, and this stress concentrated at the RDL-to-dielectric interface can contribute to delamination risk that thinner signal routing lines do not present to the same degree.</p>
                <ul>
                    <li><strong>Current-Driven Thickness Requirement:</strong> Power delivery RDL needs thicker copper than signal routing to carry higher current without excessive voltage drop or electromigration risk.</li><li><strong>Thickness-Driven Stress Risk:</strong> Thick copper carries proportionally more intrinsic stress, concentrated at the RDL-to-dielectric interface, contributing to delamination risk thinner signal lines do not present to the same degree.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{RDL-dielectric interface}} \propto t_{\text{Cu}}, \quad t_{\text{Cu,power}} > t_{\text{Cu,signal}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Wafer-Level Packaging Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wafer-level packaging.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Polyimide Cure Temp (°C)</span><span class="ctrl-val" id="autowaferlevelpackaging_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autowaferlevelpackaging_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autowaferlevelpackaging_l2_c1_val').innerText = this.value + ' %'; updateLab_autowaferlevelpackaging_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autowaferlevelpackaging_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autowaferlevelpackaging_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autowaferlevelpackaging_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autowaferlevelpackaging_2();">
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
                <div class="ro-label">Moisture Absorption (%)</div>
                <div class="ro-val" id="autowaferlevelpackaging_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autowaferlevelpackaging_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l2_q1">
            <div class="quiz-q-text">Why does RDL dielectric material selection weigh mechanical flexibility against moisture resistance rather than simply maximizing flexibility?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l2_q1', 0)">A) A more flexible material generally absorbs thermal-cycling stress better but can also absorb more moisture, requiring the application's dominant failure risk to guide the tradeoff</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l2_q1', 1)">B) Flexibility and moisture resistance are always perfectly correlated with no tradeoff between them</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l2_q1', 2)">C) Maximizing flexibility always simultaneously minimizes moisture absorption with no competing effect</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l2_q1', 3)">D) RDL dielectric material choice has no relationship to either mechanical stress or moisture absorption behavior</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l2_q2">
            <div class="quiz-q-text">Why does automotive dielectric cure qualification measure moisture uptake directly on test coupons rather than relying solely on cure process parameters?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l2_q2', 0)">A) Actual cure completeness can vary with film thickness and underlying topology in ways a purely parametric cure recipe validation would not directly reveal</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l2_q2', 1)">B) Cure time and temperature parameters always perfectly predict the resulting moisture uptake with no variation</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l2_q2', 2)">C) Film thickness and topology have no relationship to how completely a dielectric film actually cures</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l2_q2', 3)">D) Direct moisture uptake measurement and parametric cure validation always produce identical qualification conclusions</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l2_q3">
            <div class="quiz-q-text">Why does thick copper RDL used for power delivery introduce greater delamination risk than thin signal-routing RDL?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l2_q3', 0)">A) Thick copper carries proportionally more intrinsic stress concentrated at the RDL-to-dielectric interface than thin copper lines present</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l2_q3', 1)">B) Thick copper RDL always carries less intrinsic stress than thin signal-routing copper lines</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l2_q3', 2)">C) Copper line thickness has no relationship to the intrinsic stress present at the dielectric interface</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l2_q3', 3)">D) Delamination risk is always identical regardless of RDL copper thickness</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Wafer-Level Packaging Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer-Level Packaging at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautowlp942_name" placeholder="Enter your full name">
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
                <h3>Under-Bump Metallization (UBM: Ti/Cu/Ni/Au)</h3>
                <p>Under-bump metallization provides a multi-layer transition between the RDL copper and the solder bump, with titanium serving as an adhesion and diffusion barrier layer, copper providing a wettable seed surface, nickel acting as a solder diffusion barrier, and gold protecting against oxidation before solder attach.</p>
                <p>Automotive UBM qualification validates that the nickel barrier layer thickness remains adequate throughout the device's full automotive service life, since nickel itself gradually consumes during solder reflow and subsequent thermal cycling, meaning a nickel layer barely adequate at time of manufacture could become insufficient to block solder-copper interdiffusion after years of field thermal exposure.</p>
                <ul>
                    <li><strong>Multi-Layer Functional Stack:</strong> Ti provides adhesion/diffusion barrier, Cu provides wettable seed surface, Ni acts as solder diffusion barrier, Au protects against oxidation before solder attach.</li><li><strong>Lifetime Nickel Consumption Risk:</strong> Nickel gradually consumes during reflow and thermal cycling, so a layer barely adequate at manufacture could become insufficient to block solder-copper interdiffusion after years of field exposure.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{Ni,remaining}}(t_{\text{service}}) = t_{\text{Ni,initial}} - R_{\text{Ni consumption}} \cdot t_{\text{service}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Solder Ball Dropping and Reflow Profile Optimization</h3>
                <p>Solder ball dropping places pre-formed solder spheres onto the UBM pads, after which a controlled reflow profile melts and reshapes each sphere into its final bump geometry, with reflow temperature profile timing critically affecting both wetting quality and the risk of solder voiding during this melt-and-resolidify process.</p>
                <p>Automotive reflow profile qualification validates peak temperature and time-above-liquidus duration specifically against the full range of solder alloy compositions used across different automotive product lines, since different lead-free alloy formulations have different melting characteristics, meaning a reflow profile optimized for one alloy cannot simply be reused unchanged for a different alloy composition without re-validation.</p>
                <ul>
                    <li><strong>Melt-and-Reshape Bump Formation:</strong> Reflow melts pre-formed solder spheres into final bump geometry, with profile timing critically affecting wetting quality and void risk during this process.</li><li><strong>Alloy-Specific Profile Validation:</strong> Different lead-free alloy formulations have different melting characteristics, so a profile optimized for one alloy requires re-validation before reuse with a different composition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{above liquidus}}(\text{alloy}_A) \ne t_{\text{above liquidus}}(\text{alloy}_B) \quad \text{for different alloy melting points}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Lead-Free Solder Alloys (SAC305, SAC405, Bi-doped Alloys)</h3>
                <p>SAC305 and SAC405 tin-silver-copper alloys differ in their specific silver content, which shifts melting point and mechanical properties, while bismuth-doped variants further modify these characteristics, with each alloy family offering a different balance of thermal fatigue resistance, drop shock performance, and processing temperature requirement.</p>
                <p>Automotive solder alloy selection weighs thermal fatigue resistance against mechanical drop shock performance, since an alloy composition optimized to resist the gradual thermal cycling fatigue automotive underhood applications experience is not automatically the same composition that best resists the sudden mechanical shock a vehicle collision or rough-road event might impose, requiring the dominant stress mode for the specific application to guide alloy selection.</p>
                <ul>
                    <li><strong>Composition-Dependent Property Tradeoffs:</strong> Silver content in SAC305 vs SAC405 shifts melting point and mechanical properties; bismuth doping further modifies thermal fatigue resistance versus drop shock performance.</li><li><strong>Dominant-Stress-Mode-Driven Selection:</strong> An alloy optimized for gradual thermal cycling fatigue is not automatically optimal for sudden mechanical shock, requiring the application's dominant stress mode to guide selection.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Alloy}_{\text{optimal}}(\text{thermal fatigue dominant}) \ne \text{Alloy}_{\text{optimal}}(\text{mechanical shock dominant})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Wafer-Level Packaging Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wafer-level packaging.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Reflow Peak Temp (°C)</span><span class="ctrl-val" id="autowaferlevelpackaging_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autowaferlevelpackaging_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autowaferlevelpackaging_l3_c1_val').innerText = this.value + ' %'; updateLab_autowaferlevelpackaging_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autowaferlevelpackaging_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autowaferlevelpackaging_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autowaferlevelpackaging_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autowaferlevelpackaging_3();">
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
                <div class="ro-label">Solder Joint Intermetallic Thickness (µm)</div>
                <div class="ro-val" id="autowaferlevelpackaging_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autowaferlevelpackaging_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l3_q1">
            <div class="quiz-q-text">Why must automotive UBM qualification validate nickel barrier thickness across the device's full service life, not just at time of manufacture?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l3_q1', 0)">A) Nickel gradually consumes during reflow and subsequent thermal cycling, so a layer barely adequate at manufacture could become insufficient after years of field thermal exposure</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l3_q1', 1)">B) Nickel barrier thickness always remains exactly constant throughout the device's entire service life</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l3_q1', 2)">C) Solder-copper interdiffusion risk has no relationship to how much nickel barrier thickness remains over time</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l3_q1', 3)">D) A nickel layer adequate at manufacture time is always guaranteed to remain adequate indefinitely</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l3_q2">
            <div class="quiz-q-text">Why can't a reflow profile optimized for one lead-free solder alloy simply be reused unchanged for a different alloy composition?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l3_q2', 0)">A) Different lead-free alloy formulations have different melting characteristics, requiring re-validation of peak temperature and time-above-liquidus for each specific alloy</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l3_q2', 1)">B) All lead-free solder alloys always share exactly identical melting points and reflow requirements</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l3_q2', 2)">C) Reflow profile parameters have no relationship to the specific solder alloy composition being processed</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l3_q2', 3)">D) A reflow profile validated for any one alloy automatically remains valid for every other alloy composition</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l3_q3">
            <div class="quiz-q-text">Why does automotive solder alloy selection require identifying the application's dominant stress mode before choosing between thermal-fatigue-optimized and shock-optimized compositions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l3_q3', 0)">A) An alloy optimized to resist gradual thermal cycling fatigue is not automatically the same composition that best resists sudden mechanical shock</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l3_q3', 1)">B) Thermal fatigue resistance and mechanical shock resistance are always optimized by exactly the same alloy composition</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l3_q3', 2)">C) Solder alloy composition has no relationship to either thermal fatigue resistance or shock performance</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l3_q3', 3)">D) Every automotive application experiences identical proportions of thermal cycling versus mechanical shock stress</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Wafer-Level Packaging Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer-Level Packaging at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautowlp943_name" placeholder="Enter your full name">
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
                <h3>Intermetallic Compound (IMC: Cu6Sn5, Cu3Sn) Formation</h3>
                <p>Intermetallic compounds form at the solder-copper interface during reflow and subsequent thermal exposure, with Cu6Sn5 forming first near the solder interface and Cu3Sn forming later closer to the copper side, and these compounds are mechanically more brittle than either pure solder or pure copper despite being essential to achieving a genuine metallurgical bond rather than a weaker mechanical-only connection.</p>
                <p>Automotive IMC qualification validates total intermetallic layer thickness specifically because this thickness continues growing throughout the device's service life under elevated field temperature, and while a thin IMC layer is necessary for good bond strength, excessive accumulated IMC thickness increases brittleness-driven fracture risk that a thinner, earlier-life IMC layer would not present.</p>
                <ul>
                    <li><strong>Necessary-But-Brittle Bond Formation:</strong> Cu6Sn5 and Cu3Sn form the genuine metallurgical bond essential to joint strength, despite being mechanically more brittle than either pure solder or pure copper.</li><li><strong>Lifetime Growth Brittleness Risk:</strong> IMC thickness continues growing under field temperature over service life, and excessive accumulated thickness increases brittleness-driven fracture risk beyond what a thinner, earlier-life layer presents.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{IMC}}(t_{\text{service}}) = t_{\text{IMC},0} + k\sqrt{t_{\text{service}}}, \quad \text{FractureRisk} \uparrow \text{ as } t_{\text{IMC}} \uparrow \text{ beyond optimal}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Kirkendall Voiding at Solder-UBM Interface</h3>
                <p>Kirkendall voids form at the solder-UBM interface when copper diffuses into the solder faster than solder constituents diffuse back into the copper, leaving a net vacancy deficit that coalesces into voids specifically at the Cu3Sn-to-copper boundary, a failure mode distinct from the simple thermal-fatigue cracking that affects the bulk solder joint.</p>
                <p>Automotive Kirkendall void qualification validates void density and size specifically at this specific interface location rather than through general solder joint inspection, since Kirkendall voiding concentrates precisely at the diffusion-rate-mismatch boundary and a general joint inspection technique not specifically targeting this location could miss void accumulation that progressively weakens the joint's mechanical integrity at exactly this critical interface.</p>
                <ul>
                    <li><strong>Diffusion-Rate-Mismatch Mechanism:</strong> Unequal diffusion rates between copper into solder and solder constituents back into copper leave a net vacancy deficit that coalesces into voids at the Cu3Sn-to-copper boundary specifically.</li><li><strong>Location-Specific Inspection Requirement:</strong> Voiding concentrates precisely at the diffusion-mismatch boundary, so general joint inspection not specifically targeting this location could miss progressive mechanical weakening there.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{vacancy deficit}} \propto (D_{\text{Cu into solder}} - D_{\text{solder into Cu}}), \quad \text{voids concentrate at Cu}_3\text{Sn-Cu boundary}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Creep Deformation and Low-Cycle Thermal Fatigue Mechanics</h3>
                <p>Solder joints under sustained stress at elevated temperature gradually deform through creep, a time-dependent plastic deformation mechanism distinct from the cyclic fatigue damage that repeated thermal cycling produces, with both mechanisms contributing independently to eventual solder joint failure over the device's service life.</p>
                <p>Automotive solder joint reliability qualification models creep and low-cycle fatigue as separate, additive damage contributions rather than a single combined degradation metric, since an application with long periods of sustained elevated temperature accumulates creep damage differently than an application dominated by frequent rapid thermal cycling accumulates fatigue damage, requiring both mechanisms to be independently characterized for the specific automotive use profile.</p>
                <ul>
                    <li><strong>Two Distinct Damage Mechanisms:</strong> Creep is time-dependent plastic deformation under sustained stress; low-cycle fatigue is cyclic damage from repeated thermal cycling, both contributing independently to eventual failure.</li><li><strong>Profile-Specific Additive Damage Modeling:</strong> Sustained-high-temperature applications accumulate creep damage differently than cycling-dominated applications accumulate fatigue damage, requiring independent characterization per use profile.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DamageTotal} = \text{Damage}_{\text{creep}}(t_{\text{sustained}}) + \text{Damage}_{\text{fatigue}}(N_{\text{cycles}}) \quad \text{(additive, independently modeled)}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Wafer-Level Packaging Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wafer-level packaging.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Solder Joint Height (µm)</span><span class="ctrl-val" id="autowaferlevelpackaging_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autowaferlevelpackaging_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autowaferlevelpackaging_l4_c1_val').innerText = this.value + ' %'; updateLab_autowaferlevelpackaging_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autowaferlevelpackaging_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autowaferlevelpackaging_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autowaferlevelpackaging_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autowaferlevelpackaging_4();">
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
                <div class="ro-label">Thermal Cycles to Solder Fatigue</div>
                <div class="ro-val" id="autowaferlevelpackaging_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autowaferlevelpackaging_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l4_q1">
            <div class="quiz-q-text">Why is a thin intermetallic compound layer necessary for solder joint strength even though IMC is more brittle than either pure solder or pure copper?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l4_q1', 0)">A) IMC formation is essential to achieving a genuine metallurgical bond rather than a weaker mechanical-only connection, despite its brittleness</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l4_q1', 1)">B) IMC formation always weakens the solder joint with no compensating bonding benefit whatsoever</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l4_q1', 2)">C) A genuine metallurgical bond can form without any intermetallic compound layer present at all</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l4_q1', 3)">D) Pure solder alone, without any IMC formation, always provides a stronger bond than one with IMC present</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l4_q2">
            <div class="quiz-q-text">Why must Kirkendall void inspection specifically target the Cu3Sn-to-copper boundary rather than relying on general solder joint inspection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l4_q2', 0)">A) Kirkendall voiding concentrates precisely at the diffusion-rate-mismatch boundary, and general inspection not specifically targeting this location could miss progressive weakening there</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l4_q2', 1)">B) Kirkendall voids form uniformly throughout the entire solder joint volume with no specific concentration point</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l4_q2', 2)">C) General solder joint inspection always automatically detects Kirkendall voiding with no need for targeted location</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l4_q2', 3)">D) The Cu3Sn-to-copper boundary has no relationship to where Kirkendall voids actually tend to form</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l4_q3">
            <div class="quiz-q-text">Why does automotive solder joint reliability modeling treat creep and low-cycle fatigue as separate, additive damage contributions rather than a single combined metric?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l4_q3', 0)">A) An application with sustained elevated temperature accumulates creep damage differently than an application dominated by frequent thermal cycling accumulates fatigue damage</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l4_q3', 1)">B) Creep and low-cycle fatigue are always exactly the same physical mechanism with no meaningful distinction</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l4_q3', 2)">C) A single combined degradation metric always captures both creep and fatigue damage equally well</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l4_q3', 3)">D) Creep damage and fatigue damage never actually occur simultaneously in any real automotive application</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Wafer-Level Packaging Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer-Level Packaging at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautowlp944_name" placeholder="Enter your full name">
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
                <h3>Board-Level Reliability (BLR) Under Automotive Vibration</h3>
                <p>Board-level reliability testing mounts the packaged device onto a representative circuit board and subjects the assembly to sustained vibration representative of automotive operating conditions, verifying that the solder joint array survives this mechanical stress mode distinct from the thermal cycling stress conventional package qualification typically emphasizes.</p>
                <p>Automotive BLR qualification validates that corner and edge solder joints specifically, not just joints near the package center, survive the vibration profile, since mechanical stress from board flexure under vibration concentrates disproportionately at the package periphery, making corner joint survival a more demanding test of real-world vibration robustness than a uniform full-array average pass rate would reveal.</p>
                <ul>
                    <li><strong>Vibration-Specific Mechanical Stress Mode:</strong> BLR verifies solder joint survival under sustained automotive vibration, a stress mode distinct from the thermal cycling conventional package qualification typically emphasizes.</li><li><strong>Peripheral-Joint-Specific Validation:</strong> Board flexure under vibration concentrates stress disproportionately at the package periphery, making corner/edge joint survival more demanding than a uniform full-array average would reveal.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{solder joint}}(\text{position}) \text{ peaks at package corners/edges under board flexure}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Drop Shock Testing (JESD22-B111) and Mechanical Cycling</h3>
                <p>Drop shock testing subjects the packaged and board-mounted device to a sudden, brief mechanical shock impulse representative of a drop or impact event, a stress profile with a fundamentally different time signature than either vibration's sustained oscillation or thermal cycling's gradual temperature-driven stress.</p>
                <p>Automotive drop shock qualification validates solder joint survival specifically against this brief, high-magnitude impulse stress separately from vibration and thermal cycling qualification, since a solder alloy or joint geometry optimized for one stress type's specific time signature does not automatically provide adequate margin against a fundamentally different stress time signature, requiring independent qualification against each distinct mechanical stress mode the device will actually encounter.</p>
                <ul>
                    <li><strong>Fundamentally Distinct Stress Time Signature:</strong> Drop shock's brief, high-magnitude impulse differs fundamentally from vibration's sustained oscillation or thermal cycling's gradual stress.</li><li><strong>Independent Per-Stress-Mode Qualification:</strong> A joint optimized for one stress type's time signature does not automatically provide margin against a fundamentally different one, requiring independent qualification against each distinct mode.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Margin}(\text{drop shock}) \ne \text{Margin}(\text{vibration}) \ne \text{Margin}(\text{thermal cycling}) \quad \text{(independently qualified)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Underfill Dispense and Capillary Gap-Filling Mechanics</h3>
                <p>Underfill material dispensed around the package periphery flows into the narrow gap between die and board through capillary action, mechanically reinforcing the solder joint array against both thermal cycling fatigue and mechanical shock by distributing stress across the underfill material rather than concentrating it entirely at the solder joints themselves.</p>
                <p>Automotive underfill qualification validates complete gap fill specifically at the package center, farthest from the dispense point at the periphery, since capillary flow naturally slows as it travels farther from the dispense edge, and an underfill process adequate for filling the easily-reached peripheral region does not guarantee the flow actually reaches full coverage at the harder-to-reach center before the material begins curing.</p>
                <ul>
                    <li><strong>Stress-Distributing Reinforcement:</strong> Underfill mechanically reinforces the solder joint array by distributing thermal cycling and mechanical shock stress across the underfill material rather than concentrating it at the joints alone.</li><li><strong>Center-Fill Completeness Validation:</strong> Capillary flow naturally slows farther from the dispense edge, so adequate peripheral fill does not guarantee full coverage reaches the harder-to-reach center before curing begins.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$v_{\text{capillary flow}}(\text{distance from edge}) \downarrow \text{ as distance} \uparrow, \quad \text{center fill completeness independently validated}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Wafer-Level Packaging Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wafer-level packaging.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Underfill Viscosity (mPa·s)</span><span class="ctrl-val" id="autowaferlevelpackaging_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autowaferlevelpackaging_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autowaferlevelpackaging_l5_c1_val').innerText = this.value + ' %'; updateLab_autowaferlevelpackaging_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autowaferlevelpackaging_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autowaferlevelpackaging_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autowaferlevelpackaging_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autowaferlevelpackaging_5();">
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
                <div class="ro-label">Capillary Fill Time (s)</div>
                <div class="ro-val" id="autowaferlevelpackaging_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autowaferlevelpackaging_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l5_q1">
            <div class="quiz-q-text">Why does automotive board-level reliability testing specifically validate corner and edge solder joints rather than relying on a full-array average pass rate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l5_q1', 0)">A) Mechanical stress from board flexure under vibration concentrates disproportionately at the package periphery, making corner joint survival a more demanding test</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l5_q1', 1)">B) Corner and edge joints always experience less mechanical stress than joints near the package center</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l5_q1', 2)">C) A full-array average pass rate always reveals exactly the same information as corner-specific testing</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l5_q1', 3)">D) Board flexure stress distributes perfectly evenly across every solder joint regardless of position</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l5_q2">
            <div class="quiz-q-text">Why must drop shock qualification be performed independently from vibration and thermal cycling qualification rather than assuming one covers the others?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l5_q2', 0)">A) A joint optimized for one stress type's time signature does not automatically provide margin against a fundamentally different stress time signature</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l5_q2', 1)">B) Drop shock, vibration, and thermal cycling all impose exactly the same mechanical stress time signature on the solder joint</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l5_q2', 2)">C) Qualifying against thermal cycling always automatically guarantees adequate drop shock margin as well</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l5_q2', 3)">D) Solder joint survival margin is always identical regardless of which specific stress mode is being tested</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l5_q3">
            <div class="quiz-q-text">Why must underfill fill completeness be validated specifically at the package center rather than only confirming the peripheral region near the dispense point?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l5_q3', 0)">A) Capillary flow naturally slows farther from the dispense edge, so adequate peripheral fill does not guarantee full coverage reaches the harder-to-reach center before curing begins</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l5_q3', 1)">B) Capillary flow always speeds up, rather than slows, as it travels farther from the dispense point</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l5_q3', 2)">C) Underfill fill completeness at the periphery always exactly predicts completeness at the package center</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l5_q3', 3)">D) Dispense point location has no relationship to how underfill material flows across the package</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Wafer-Level Packaging Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer-Level Packaging at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautowlp945_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Grade 1/0 WLP Stress Qualification</h3>
                <p>Grade 1 qualification covering -40°C to +125°C applies to WLP automotive modules at typical mounting locations, while Grade 0 extending to +150°C applies to modules mounted closer to the engine bay or other thermally exposed locations, requiring the entire WLP structure including RDL, UBM, solder joints, and any underfill to independently meet the selected grade's full range.</p>
                <p>Automotive WLP grade qualification validates each structural layer of the package independently against the selected temperature grade, since a package can have its RDL dielectric adequately qualified for a given grade while its solder joint IMC growth behavior at that same grade's upper temperature extreme has not yet been separately confirmed, making layer-by-layer validation necessary rather than assuming overall package-level testing alone covers every individual structural element.</p>
                <ul>
                    <li><strong>Grade-Driven Mounting Location Implication:</strong> Grade 1 (-40°C to 125°C) suits typical mounting locations; Grade 0 (to 150°C) suits more thermally exposed locations, requiring the entire WLP structure to meet the selected range.</li><li><strong>Layer-by-Layer Independent Validation:</strong> A package can have RDL adequately qualified while solder joint IMC growth at that same grade's extreme remains unconfirmed, requiring layer-by-layer validation, not just overall package-level testing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified}_{\text{WLP}} = \text{Qualified}_{\text{RDL}} \land \text{Qualified}_{\text{UBM}} \land \text{Qualified}_{\text{solder}} \land \text{Qualified}_{\text{underfill}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Temperature Cycling (-40°C to 125°C / 150°C, 2,000 Cycles)</h3>
                <p>Automotive WLP temperature cycling qualification runs 2,000 cycles between temperature extremes to accelerate the thermal-mismatch-driven fatigue damage solder joints accumulate across the device's full field service life, a cycle count chosen specifically to represent realistic automotive thermal exposure rather than an arbitrary round number.</p>
                <p>Automotive temperature cycling qualification trends solder joint resistance across the full 2,000-cycle duration rather than only checking final pass/fail at cycle 2,000, since a resistance trend that remains flat through most of the test but begins rising sharply only in the final few hundred cycles indicates a fundamentally different failure progression than a resistance trend rising gradually and consistently from early in the test, information a single endpoint check would not reveal.</p>
                <ul>
                    <li><strong>Lifetime-Representative Cycle Count:</strong> 2,000 cycles is chosen specifically to represent realistic automotive thermal exposure across the device's full field service life, not an arbitrary round number.</li><li><strong>Progression-Shape Trending:</strong> Trending resistance across the full duration reveals whether degradation is flat-then-sharp or gradual-and-consistent, a distinction a single final endpoint check would not capture.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R(\text{cycle}) \text{ trended across all 2,000 cycles, not checked only at the final cycle}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Part Average Testing for Solder Joint Resistance Outliers</h3>
                <p>Within a WLP device containing many solder joints, individual joints can exhibit anomalously elevated resistance relative to the joint population even while each joint individually still passes an absolute spec limit, typically indicating a localized wetting, voiding, or IMC defect specific to that joint.</p>
                <p>Automotive PAT for WLP solder joints flags these statistical outlier joints specifically because an elevated-but-passing joint resistance is a latent indicator of a localized defect that could progress toward an actual open-circuit failure under sustained field thermal cycling, making outlier joint tracking a meaningful early-warning signal beyond what the immediate pass/fail test result alone would reveal.</p>
                <ul>
                    <li><strong>Lot-Relative Outlier Joint Flagging:</strong> Joints with anomalously elevated resistance relative to the population are flagged even when individually passing absolute spec, indicating localized wetting, voiding, or IMC defects.</li><li><strong>Progression-Predictive Outlier Tracking:</strong> Elevated-but-passing resistance is a latent indicator that could progress toward open-circuit failure under field cycling, making outlier tracking predictive beyond the immediate pass/fail result.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Flag}(\text{joint}_i) \Leftarrow R_i > \bar{R}_{\text{population}} + k\sigma_{R,\text{population}}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Wafer-Level Packaging Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wafer-level packaging.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Thermal Shock Range</span><span class="ctrl-val" id="autowaferlevelpackaging_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autowaferlevelpackaging_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autowaferlevelpackaging_l6_c1_val').innerText = this.value + ' %'; updateLab_autowaferlevelpackaging_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autowaferlevelpackaging_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autowaferlevelpackaging_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autowaferlevelpackaging_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autowaferlevelpackaging_6();">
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
                <div class="ro-label">Joint Resistance Drift (%)</div>
                <div class="ro-val" id="autowaferlevelpackaging_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autowaferlevelpackaging_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l6_q1">
            <div class="quiz-q-text">Why must automotive WLP grade qualification validate each structural layer independently rather than assuming overall package-level testing covers every layer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l6_q1', 0)">A) A package can have its RDL dielectric adequately qualified for a grade while solder joint IMC growth at that same grade's extreme remains unconfirmed, requiring layer-by-layer validation</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l6_q1', 1)">B) Overall package-level testing always automatically confirms every individual structural layer's performance</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l6_q1', 2)">C) RDL, UBM, solder, and underfill always degrade identically under any given temperature grade exposure</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l6_q1', 3)">D) Layer-by-layer validation provides no additional information beyond overall package-level testing alone</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l6_q2">
            <div class="quiz-q-text">Why does automotive temperature cycling qualification trend solder joint resistance across all 2,000 cycles rather than only checking pass/fail at the final cycle?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l6_q2', 0)">A) A resistance trend flat through most of the test but rising sharply only near the end indicates a different failure progression than one rising gradually from early on, information a single endpoint check would miss</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l6_q2', 1)">B) Solder joint resistance always remains perfectly flat throughout the entire 2,000-cycle test duration</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l6_q2', 2)">C) A single final pass/fail check always reveals exactly the same information as a full trended measurement</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l6_q2', 3)">D) The specific shape of a resistance degradation trend has no diagnostic value for understanding failure mechanisms</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l6_q3">
            <div class="quiz-q-text">Why is outlier solder joint resistance tracking treated as a meaningful early-warning signal rather than just a pass/fail screening tool?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l6_q3', 0)">A) An elevated-but-passing joint resistance is a latent indicator of a localized defect that could progress toward open-circuit failure under sustained field thermal cycling</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l6_q3', 1)">B) Joint resistance outliers have no predictive relationship to any future field reliability outcome</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l6_q3', 2)">C) A joint passing its absolute spec limit is always guaranteed to remain stable indefinitely in the field</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l6_q3', 3)">D) Outlier tracking only ever identifies joints that have already completely failed their spec limit</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Wafer-Level Packaging AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer-Level Packaging at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautowlp946_name" placeholder="Enter your full name">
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
                <h3>Automotive Chiplet Packages with High-Density Embedded Bridges</h3>
                <p>Chiplet packaging connects multiple smaller dies through a high-density embedded bridge structure within the package substrate itself, enabling interconnect density between chiplets that far exceeds what routing through a conventional package substrate alone, without an embedded bridge, could achieve.</p>
                <p>Automotive chiplet package qualification validates bridge-to-die interconnect reliability specifically, since the embedded bridge introduces a new interface distinct from the conventional die-to-substrate interfaces package qualification has historically addressed, and reliability data from those conventional interfaces does not automatically transfer to characterize this new bridge-specific interconnect's behavior under automotive thermal and mechanical stress.</p>
                <ul>
                    <li><strong>Embedded-Bridge Density Enablement:</strong> High-density embedded bridges within the package substrate enable chiplet interconnect density far exceeding what conventional substrate routing alone could achieve.</li><li><strong>New-Interface Reliability Validation:</strong> The embedded bridge introduces a new interface distinct from conventional die-to-substrate interfaces, requiring dedicated reliability validation rather than assuming existing data transfers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{InterconnectDensity}_{\text{embedded bridge}} \gg \text{InterconnectDensity}_{\text{conventional substrate alone}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Silicon-Interposer-Based 2.5D Systems for Autonomous Driving</h3>
                <p>Silicon interposer-based 2.5D integration places multiple dies side-by-side on a silicon interposer substrate carrying fine-pitch interconnect routing between them, achieving interconnect density between adjacent dies that approaches on-chip routing density rather than the coarser density a conventional organic package substrate provides.</p>
                <p>Automotive autonomous driving compute modules specifically benefit from silicon interposer integration because the high-bandwidth connections needed between compute, memory, and sensor interface dies in these demanding modules require interconnect density beyond what conventional organic substrate routing can provide, making the interposer's finer routing pitch a functional necessity rather than merely a performance optimization for this specific application class.</p>
                <ul>
                    <li><strong>Near-Chip-Density Interposer Routing:</strong> Silicon interposer fine-pitch routing between adjacent dies approaches on-chip interconnect density, far finer than conventional organic package substrate routing.</li><li><strong>Functional Necessity for AD Compute Modules:</strong> High-bandwidth compute-memory-sensor interconnect needs in autonomous driving modules exceed conventional organic substrate capability, making interposer routing a functional necessity, not just an optimization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Pitch}_{\text{interposer}} \ll \text{Pitch}_{\text{organic substrate}}, \quad \text{required for AD compute bandwidth needs}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive WLP Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive wafer-level packaging engineering is reserved for contributors whose RDL, UBM, solder, or underfill innovation has been adopted across multiple automotive product generations with demonstrated, sustained reduction in solder joint failure rate or board-level reliability escapes.</p>
                <p>Candidates are evaluated on whether their contribution's benefit held up as WLP applications scaled from basic fan-in chip-scale packages toward fan-out architectures, chiplet embedded bridges, and silicon interposer 2.5D systems, not merely whether it solved the specific packaging challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>Automotive WLP Distinguished Fellow Honors:</strong> Capstone recognition for contributions with sustained, cross-generation reduction in solder joint failure rate or board-level reliability escapes.</li><li><strong>Packaging-Architecture-Scaling Durability Criterion:</strong> Judged on benefit holding up as applications scaled from fan-in CSP toward fan-out, chiplet bridges, and silicon interposer systems, not just original-era performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta(\text{FailureRate})_p \cdot \text{PackagingArchitecturesSpanned}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Wafer-Level Packaging Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive wafer-level packaging.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Micro-Bump Pitch (µm)</span><span class="ctrl-val" id="autowaferlevelpackaging_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autowaferlevelpackaging_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autowaferlevelpackaging_l7_c1_val').innerText = this.value + ' %'; updateLab_autowaferlevelpackaging_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autowaferlevelpackaging_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autowaferlevelpackaging_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autowaferlevelpackaging_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autowaferlevelpackaging_7();">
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
                <div class="ro-label">Bandwidth Density (Tbps/mm)</div>
                <div class="ro-val" id="autowaferlevelpackaging_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autowaferlevelpackaging_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l7_q1">
            <div class="quiz-q-text">Why must chiplet package qualification specifically validate bridge-to-die interconnect reliability rather than relying on existing conventional package qualification data?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l7_q1', 0)">A) The embedded bridge introduces a new interface distinct from conventional die-to-substrate interfaces, and reliability data from those does not automatically transfer to characterize this new bridge-specific interconnect</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l7_q1', 1)">B) Embedded bridge interconnects always behave identically to conventional die-to-substrate interfaces</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l7_q1', 2)">C) Conventional package qualification data always fully and automatically covers any new embedded bridge interface</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l7_q1', 3)">D) Bridge-to-die interconnect reliability has no relationship to the specific interface structure it forms</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l7_q2">
            <div class="quiz-q-text">Why is silicon interposer routing considered a functional necessity rather than merely a performance optimization for autonomous driving compute modules?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l7_q2', 0)">A) High-bandwidth compute-memory-sensor interconnect needs in these modules exceed what conventional organic substrate routing can provide, making finer interposer pitch required, not optional</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l7_q2', 1)">B) Silicon interposer routing only ever provides a modest, optional performance improvement over organic substrate routing</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l7_q2', 2)">C) Conventional organic substrate routing always provides sufficient bandwidth for any autonomous driving compute module</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l7_q2', 3)">D) Interconnect density requirements have no relationship to whether silicon interposer integration is actually necessary</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autowaferlevelpackaging_l7_q3">
            <div class="quiz-q-text">What distinguishes Automotive WLP Distinguished Fellow Honors from solving a single generation's packaging challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l7_q3', 0)">A) Candidates are judged on whether their contribution's benefit held up as applications scaled from fan-in CSP toward fan-out, chiplet bridges, and silicon interposer systems</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single WLP packaging challenge once</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l7_q3', 2)">C) Scaling toward fan-out, chiplet bridges, and silicon interposer systems has no bearing on Fellow-level recognition</button><button class="quiz-option" onclick="checkQuiz('autowaferlevelpackaging_l7_q3', 3)">D) The bar for Fellow honors remains identical regardless of how packaging architecture evolves over time</button>
            </div>
            <div class="quiz-explanation" id="exp-autowaferlevelpackaging_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Wafer-Level Packaging Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer-Level Packaging at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautowlp947_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Wafer-Level Packaging</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-WLP-947-L1-00000000-VERIFIED</div>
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
    "autowaferlevelpackaging_l1_q1": {
        "correct": 0,
        "exp": "Because WLP applies packaging steps directly at the wafer level rather than adding separate leadframe or wire-bond structure around each die afterward, the resulting footprint stays much closer to the die's own size than conventional packaging can achieve."
    },
    "autowaferlevelpackaging_l1_q2": {
        "correct": 0,
        "exp": "Because fan-in packaging is limited to the die's own footprint for bump placement, a die needing more I/O than that footprint can manufacturably support at achievable pitch requires fan-out's extended carrier area instead."
    },
    "autowaferlevelpackaging_l1_q3": {
        "correct": 0,
        "exp": "Because the entire motivation for choosing WLP's short interconnect path is reduced parasitic inductance, exceeding the sub-0.5nH target would undermine that benefit by introducing overshoot risk during fast switching transitions."
    },
    "autowaferlevelpackaging_l2_q1": {
        "correct": 0,
        "exp": "Because increased flexibility tends to come with increased moisture uptake capacity, selecting the right material requires weighing which failure mode, mechanical fatigue or moisture-driven corrosion, is more dominant for the specific application."
    },
    "autowaferlevelpackaging_l2_q2": {
        "correct": 0,
        "exp": "Because the same nominal cure recipe can produce different actual cure completeness depending on film thickness and topology, direct moisture uptake measurement is needed to confirm genuine cure quality that parametric validation alone cannot guarantee."
    },
    "autowaferlevelpackaging_l2_q3": {
        "correct": 0,
        "exp": "Because intrinsic copper stress scales with line thickness, the thicker copper needed for high-current power delivery introduces proportionally greater interface stress than thinner signal routing, elevating delamination risk at that interface."
    },
    "autowaferlevelpackaging_l3_q1": {
        "correct": 0,
        "exp": "Because nickel is gradually consumed by diffusion reactions during reflow and field thermal exposure, a barrier that measured adequate at manufacture could thin to an insufficient level later in service, requiring lifetime validation, not just an initial check."
    },
    "autowaferlevelpackaging_l3_q2": {
        "correct": 0,
        "exp": "Because different alloy compositions melt at different temperatures and times, a profile tuned for one alloy's melting characteristics cannot be assumed correct for a different alloy without independent re-validation."
    },
    "autowaferlevelpackaging_l3_q3": {
        "correct": 0,
        "exp": "Because different alloy compositions excel at resisting different stress types, an alloy chosen for gradual thermal fatigue resistance may not be the best choice for an application dominated by sudden mechanical shock, requiring the dominant stress mode to guide selection."
    },
    "autowaferlevelpackaging_l4_q1": {
        "correct": 0,
        "exp": "Despite being more brittle than the surrounding materials, IMC formation is what creates the actual metallurgical bond between solder and copper, making a thin IMC layer necessary for genuine joint strength even as excessive growth becomes a liability."
    },
    "autowaferlevelpackaging_l4_q2": {
        "correct": 0,
        "exp": "Because the vacancy deficit driving Kirkendall voiding specifically accumulates at the diffusion-mismatch boundary between Cu3Sn and copper, inspection must target this exact location rather than relying on a general inspection approach that could overlook void accumulation there."
    },
    "autowaferlevelpackaging_l4_q3": {
        "correct": 0,
        "exp": "Because the two mechanisms accumulate differently depending on whether an application experiences sustained high temperature or frequent rapid cycling, modeling them as separate, additive contributions allows accurate characterization matched to the specific automotive use profile."
    },
    "autowaferlevelpackaging_l5_q1": {
        "correct": 0,
        "exp": "Because vibration-induced board flexure concentrates stress at the package periphery, corner and edge joints face a more demanding mechanical test than the package center, making their specific survival a tougher and more revealing validation than an averaged full-array pass rate."
    },
    "autowaferlevelpackaging_l5_q2": {
        "correct": 0,
        "exp": "Because drop shock's brief, high-magnitude impulse differs fundamentally from vibration's sustained oscillation or thermal cycling's gradual stress, a joint design optimized for one stress type's signature provides no guarantee of adequate margin against the others."
    },
    "autowaferlevelpackaging_l5_q3": {
        "correct": 0,
        "exp": "Because capillary-driven flow slows with distance from the dispense edge, confirming good fill near the periphery provides no guarantee the material actually reached complete coverage at the farther, harder-to-reach package center before curing locked it in place."
    },
    "autowaferlevelpackaging_l6_q1": {
        "correct": 0,
        "exp": "Because different structural layers can respond differently to the same temperature grade, qualifying one layer adequately does not guarantee another layer, like solder joint IMC growth, has been separately confirmed, requiring validation at each individual layer."
    },
    "autowaferlevelpackaging_l6_q2": {
        "correct": 0,
        "exp": "By trending resistance throughout the full test, engineers can distinguish a late-onset sharp failure progression from a gradual, consistent one, a distinction only visible through full-duration trending rather than a single endpoint measurement."
    },
    "autowaferlevelpackaging_l6_q3": {
        "correct": 0,
        "exp": "Because an elevated but still-passing resistance can signal a localized defect that worsens under field conditions over time, tracking these outliers provides a predictive early warning beyond simply confirming each joint's immediate pass/fail status."
    },
    "autowaferlevelpackaging_l7_q1": {
        "correct": 0,
        "exp": "Because the embedded bridge creates a genuinely new interconnect interface not present in conventional packaging, reliability data gathered from conventional die-to-substrate interfaces cannot be assumed to transfer and characterize this new structure's behavior."
    },
    "autowaferlevelpackaging_l7_q2": {
        "correct": 0,
        "exp": "Because the bandwidth demands between compute, memory, and sensor dies in these modules genuinely exceed what conventional organic substrate routing density can support, the interposer's finer pitch becomes a functional requirement rather than simply a nice-to-have enhancement."
    },
    "autowaferlevelpackaging_l7_q3": {
        "correct": 0,
        "exp": "Because WLP applications have evolved from basic fan-in chip-scale packaging toward fan-out architectures, chiplet embedded bridges, and silicon interposer 2.5D systems, Fellow-level recognition specifically evaluates whether a contribution's value persisted across that architectural evolution."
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
        "title": "Automotive Wafer-Level Packaging Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer-Level Packaging at Level 1."
    },
    "2": {
        "title": "Automotive Wafer-Level Packaging Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer-Level Packaging at Level 2."
    },
    "3": {
        "title": "Automotive Wafer-Level Packaging Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer-Level Packaging at Level 3."
    },
    "4": {
        "title": "Automotive Wafer-Level Packaging Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer-Level Packaging at Level 4."
    },
    "5": {
        "title": "Automotive Wafer-Level Packaging Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer-Level Packaging at Level 5."
    },
    "6": {
        "title": "Automotive Wafer-Level Packaging AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer-Level Packaging at Level 6."
    },
    "7": {
        "title": "Automotive Wafer-Level Packaging Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Wafer-Level Packaging at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautowlp94' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-WLP-947-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autowaferlevelpackaging_1() {

                    var c1 = parseFloat(document.getElementById('autowaferlevelpackaging_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autowaferlevelpackaging_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autowaferlevelpackaging_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autowaferlevelpackaging_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autowaferlevelpackaging_2() {

                    var c1 = parseFloat(document.getElementById('autowaferlevelpackaging_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autowaferlevelpackaging_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autowaferlevelpackaging_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autowaferlevelpackaging_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autowaferlevelpackaging_3() {

                    var c1 = parseFloat(document.getElementById('autowaferlevelpackaging_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autowaferlevelpackaging_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autowaferlevelpackaging_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autowaferlevelpackaging_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autowaferlevelpackaging_4() {

                    var c1 = parseFloat(document.getElementById('autowaferlevelpackaging_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autowaferlevelpackaging_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autowaferlevelpackaging_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autowaferlevelpackaging_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autowaferlevelpackaging_5() {

                    var c1 = parseFloat(document.getElementById('autowaferlevelpackaging_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autowaferlevelpackaging_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autowaferlevelpackaging_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autowaferlevelpackaging_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autowaferlevelpackaging_6() {

                    var c1 = parseFloat(document.getElementById('autowaferlevelpackaging_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autowaferlevelpackaging_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autowaferlevelpackaging_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autowaferlevelpackaging_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autowaferlevelpackaging_7() {

                    var c1 = parseFloat(document.getElementById('autowaferlevelpackaging_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autowaferlevelpackaging_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autowaferlevelpackaging_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autowaferlevelpackaging_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autowaferlevelpackaging_1();
    updateLab_autowaferlevelpackaging_2();
    updateLab_autowaferlevelpackaging_3();
    updateLab_autowaferlevelpackaging_4();
    updateLab_autowaferlevelpackaging_5();
    updateLab_autowaferlevelpackaging_6();
    updateLab_autowaferlevelpackaging_7();
    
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
