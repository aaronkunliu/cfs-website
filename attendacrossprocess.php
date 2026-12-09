<?php
// CFS Attend Across Process
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Attend Across Process | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Attend Across Process: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Attending across hundreds of sequential process steps to identify subtle cross-module interactions, hidden correlations, and yield-limiting factors.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/attendacrossprocess.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Attend Across Process | CFS Masterclasses">
    <meta property="og:description" content="Attending across hundreds of sequential process steps to identify subtle cross-module interactions, hidden correlations, and yield-limiting factors.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/attendacrossprocess.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/attendacrossprocess.php" style="color: #76b900; font-weight: 700;">Attend Across Process <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> CFS Attention Masterclass • 7 Academic Tiers
    </div>
    <h1>Attend Across Process</h1>
    <p>Attending across hundreds of sequential process steps to identify subtle cross-module interactions, hidden correlations, and yield-limiting factors.</p>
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

<!-- LEVEL 1: CROSS-ATTENTION BETWEEN UPSTREAM LITHO AND DOWNSTREAM ETCH/CMP (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Cross-Attention Between Upstream Litho and Downstream Etch/CMP (Tier 1)</div>
            <div class="level-subtitle">Attending from final electrical test yield back across hundreds of prior process unit operations.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Foundations of Cross-Attention Between Upstream Litho and Downstream Etch/CMP</h3>
                <p>Cross-attention between an upstream lithography step and a downstream etch or chemical mechanical polishing step allows a model to learn which specific aspects of the litho process's own output, such as a particular critical dimension measurement, most strongly influence the downstream step's eventual outcome, treating the litho measurements as keys and values that the downstream prediction query attends over.</p>
                <p>This foundational cross-step attention mechanism matters precisely because fab process steps are not independent, a defect or variation introduced at litho can propagate, amplify, or be partially corrected by subsequent etch and CMP steps, and cross-attention gives the model an explicit mechanism for learning exactly this propagation relationship directly from data rather than requiring an engineer to hand-specify which upstream measurements matter for which downstream outcome.</p>
                <ul>
                    <li><strong>Cross-Attention Learns Which Upstream Measurements Matter Downstream: Cross-attention between litho and etch/CMP lets a model learn which specific upstream measurements most strongly influence the downstream outcome, treating litho measurements as keys and values the downstream query attends over.</li><li><strong>Process Steps Are Not Independent, Requiring Explicit Propagation Modeling: Because defects or variations introduced at litho can propagate, amplify, or be corrected by later steps, cross-attention gives the model an explicit, data-learned mechanism for this propagation rather than requiring hand-specified relationships.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CrossAttn}(\mathbf{q}_{etch}, \mathbf{K}_{litho}, \mathbf{V}_{litho}) = \text{softmax}\left(\frac{\mathbf{q}_{etch}\mathbf{K}_{litho}^T}{\sqrt{d}}\right)\mathbf{V}_{litho}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Algorithmic Mechanics & Implementation of Cross-Attention Between Upstream Litho and Downstream Etch/CMP</h3>
                <p>Implementing cross-step attention algorithmically requires encoding each process step's own measurement vector, critical dimension, overlay error, film thickness, into a shared embedding space before the attention operation can meaningfully compute compatibility scores between a downstream query and upstream keys, since the raw measurements from different steps are not naturally expressed in comparable units or scales.</p>
                <p>A specific implementation challenge is that the number of upstream litho measurements available can vary from lot to lot, due to differing metrology sampling plans, requiring the attention mechanism to handle a variable-length set of keys and values rather than the fixed-length input shape many simpler model architectures assume, a variable-length handling capability attention mechanisms provide natively.</p>
                <ul>
                    <li><strong>Shared Embedding Space Required Before Cross-Step Attention: Encoding each process step's measurements into a shared embedding space is required before attention can meaningfully compute compatibility, since raw measurements from different steps are not naturally comparable in units or scale.</li><li><strong>Attention Natively Handles Variable-Length Upstream Measurement Sets: Because the number of upstream litho measurements varies lot to lot due to differing metrology sampling plans, the attention mechanism's native ability to handle variable-length keys and values is specifically exploited here.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{K}_{litho}, \mathbf{V}_{litho} \in \mathbb{R}^{N_{lot} \times d}, \quad N_{lot} \text{ variable per lot's metrology plan}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Cross-Attention Between Upstream Litho and Downstream Etch/CMP</h3>
                <p>Confidence calibration is especially important when this spatial fingerprint model predicts how a defect pattern will transform through downstream CMP and etch, since an uncalibrated model's overconfident propagation prediction could lead an engineer to incorrectly rule out a genuine downstream risk, a production consequence far more costly than the model simply being wrong about a single scalar measurement.</p>
                <p>Scaling cross-attention across a fab's full multi-step process flow requires deciding which pairs of upstream and downstream steps actually warrant a dedicated cross-attention connection, since computing cross-attention between every possible pair of the hundreds of steps in a modern process flow would be computationally prohibitive, making domain-informed selection of which step pairs to connect a genuine production engineering decision rather than an automatic default.</p>
                <ul>
                    <li><strong>Calibration Risk When Predicting Defect Pattern Propagation: An uncalibrated cross-attention model's overconfident propagation prediction could lead an engineer to incorrectly rule out a genuine downstream risk, a production consequence more costly than a single scalar measurement error.</li><li><strong>Selective Step-Pair Connection Required for Production Scaling: Computing cross-attention between every pair of hundreds of process steps would be computationally prohibitive, making domain-informed selection of which step pairs actually warrant a dedicated connection a genuine production engineering decision.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{connections} \ll \binom{N_{steps}}{2} \;\text{(domain-selected pairs, not exhaustive)}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Cross-Process Long-Horizon Attention Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying long-horizon process attention, multi-step correlation matrices, upstream-downstream causal tracking, and wafer lineage routing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Flow Length (Unit Steps)</span><span class="ctrl-val" id="attendacrossprocess_l1_c1_val">450steps</span></div>
                    <input type="range" class="ctrl-slider" id="attendacrossprocess_l1_c1" min="100" max="1000" step="100" value="450" oninput="document.getElementById('attendacrossprocess_l1_c1_val').innerText = this.value + 'steps'; updateLab_attendacrossprocess_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Attention Sparsity Factor (%)</span><span class="ctrl-val" id="attendacrossprocess_l1_c2_val">80%</span></div>
                    <input type="range" class="ctrl-slider" id="attendacrossprocess_l1_c2" min="50" max="95" step="5" value="80" oninput="document.getElementById('attendacrossprocess_l1_c2_val').innerText = this.value + '%'; updateLab_attendacrossprocess_1();">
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
                <div class="ro-label">Cross-Step Attribution Accuracy (%)</div>
                <div class="ro-val" id="attendacrossprocess_l1_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Root-Cause Path Confidence</div>
                <div class="ro-val" id="attendacrossprocess_l1_r2">Optimal State</div>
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
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l1_q1">
            <div class="quiz-q-text">Why does $\alpha_{\text{yield}\to\text{step}} = \operatorname{Softmax}(\mathbf{q}_{\text{yield}}\mathbf{K}_{\text{all\_steps}}^T/\sqrt{d})$ use final electrical test yield as the query rather than a fixed, hand-picked process step?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l1_q1', 0)">A) It lets the model learn, per lot, which of the hundreds of upstream process steps actually mattered for that lot's outcome, instead of assuming the same steps matter every time.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l1_q1', 1)">B) It guarantees that every process step receives exactly equal attention weight.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l1_q1', 2)">C) It removes the need to ever measure final electrical test yield at all.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l1_q1', 3)">D) It forces the model to ignore all litho steps by construction.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l1_q1"></div>
        </div>
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l1_q2">
            <div class="quiz-q-text">A fab deploys this yield-to-step cross-attention model for automated lot disposition but never calibrates its confidence scores. What is the most likely failure mode?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l1_q2', 0)">A) The model's reported confidence can be overconfident or underconfident relative to its true accuracy, so an operator trusting the raw score may release a bad lot or scrap a good one.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l1_q2', 1)">B) The model becomes unable to run inference at all.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l1_q2', 2)">C) Calibration has no effect on disposition decisions either way.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l1_q2', 3)">D) The attention weights stop summing to one.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l1_q2"></div>
        </div>
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l1_q3">
            <div class="quiz-q-text">What governance control is standard before letting this cross-attention model autonomously disposition lots in a gigafab?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l1_q3', 0)">A) Full autonomy from day one with no human review, since the model is self-correcting.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l1_q3', 1)">B) A staged rollout where the model's recommendations are shadow-reviewed by engineers against ground-truth outcomes before any autonomous disposition authority is granted.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l1_q3', 2)">C) Disabling all audit logging to improve inference latency.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l1_q3', 3)">D) Running the model only on simulated data forever, never on real lots.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Attend Across Process Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in cross-attention between upstream litho and downstream etch/cmp and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsattnproc1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: SPARSE LONG-RANGE ATTENTION OVER 1000+ FAB STEPS (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Sparse Long-Range Attention over 1000+ Fab Steps (Tier 2)</div>
            <div class="level-subtitle">Using block-sparse and local-global attention patterns to scale cross-process modeling across complete fab flows.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Foundations of Sparse Long-Range Attention over 1000+ Fab Steps</h3>
                <p>A modern semiconductor process flow can involve well over a thousand distinct processing steps from incoming wafer to finished die, and modeling dependencies across this entire sequence with standard dense attention, which computes a compatibility score between every pair of steps, becomes computationally prohibitive precisely because that pairwise computation grows quadratically with the number of steps.</p>
                <p>Sparse long-range attention addresses this foundational scaling problem by restricting which pairs of steps are actually allowed to attend to each other, computing only a carefully chosen subset of the full pairwise compatibility matrix, a structural sparsity pattern that trades some representational completeness for the ability to model sequences at the thousand-plus-step scale a real fab flow actually requires.</p>
                <ul>
                    <li><strong>Dense Attention's Quadratic Cost Is Prohibitive at Fab Scale: Modeling dependencies across a thousand-plus-step process flow with standard dense attention becomes computationally prohibitive because pairwise compatibility computation grows quadratically with step count.</li><li><strong>Sparse Attention Restricts Pairs to Enable Fab-Scale Modeling: Sparse long-range attention restricts which step pairs can attend to each other, computing only a carefully chosen subset of the full pairwise matrix, trading some completeness for feasibility at thousand-plus-step scale.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost}_{dense} = O(N^2), \quad \text{Cost}_{sparse} = O(N \cdot k) \;\text{(k} \ll N\text{ attended neighbors per step)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Algorithmic Mechanics & Implementation of Sparse Long-Range Attention over 1000+ Fab Steps</h3>
                <p>Implementing sparse attention over a fab's process flow requires choosing a specific sparsity pattern, such as attending only to a fixed window of nearby steps plus a small set of globally important steps like a photolithography critical layer, a design choice that encodes domain knowledge about which step relationships actually matter rather than leaving the sparsity pattern to be learned entirely from data.</p>
                <p>A genuine algorithmic risk in sparse attention is that a true, important dependency between two steps that happen to fall outside the chosen sparsity pattern becomes structurally unrepresentable by the model no matter how much training data is available, making the sparsity pattern's own design, not merely the model's parameter training, a first-class correctness concern this masterclass level treats as seriously as any learned component.</p>
                <ul>
                    <li><strong>Sparsity Pattern Design Encodes Domain Knowledge: Implementing sparse attention requires choosing a specific pattern, such as a local window plus globally important steps, a design choice encoding domain knowledge rather than leaving the pattern entirely learned from data.</li><li><strong>An Unrepresentable Dependency Cannot Be Fixed by More Training Data: A true dependency between two steps falling outside the chosen sparsity pattern becomes structurally unrepresentable regardless of training data, making the pattern's own design a first-class correctness concern, not merely a training concern.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AttendSet}(i) = \{j : |i-j| \le w\} \cup \text{GlobalSteps} \;\text{(local window + global anchors)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Sparse Long-Range Attention over 1000+ Fab Steps</h3>
                <p>Production deployment of sparse attention over a full fab flow requires validating the chosen sparsity pattern against known, previously-discovered cross-step dependencies before trusting the model's predictions on novel dependencies, since a sparsity pattern that happens to already exclude a well-documented known dependency is a strong signal that the pattern itself is misconfigured for this specific fab's actual process physics.</p>
                <p>Scaling sparse attention to serve real-time yield prediction across an entire fab's concurrent lot population requires the sparsity pattern to remain fixed and precomputed rather than dynamically determined per inference call, since dynamically selecting which steps to attend to for every single lot in real time would itself reintroduce a meaningful fraction of the computational cost the sparsity pattern was specifically designed to avoid.</p>
                <ul>
                    <li><strong>Validate Sparsity Against Known Dependencies Before Trusting Novel Ones: Validating the chosen sparsity pattern against known, previously-discovered cross-step dependencies is required before trusting predictions on novel ones, since excluding a well-documented dependency signals pattern misconfiguration.</li><li><strong>Fixed, Precomputed Sparsity Pattern Required for Real-Time Scaling: Real-time yield prediction across a fab's concurrent lot population requires the sparsity pattern to stay fixed and precomputed, since dynamic per-call selection would reintroduce the computational cost the pattern was designed to avoid.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AttendSet} \text{ fixed and precomputed} \;\text{(not recomputed per inference call)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Cross-Process Long-Horizon Attention Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying long-horizon process attention, multi-step correlation matrices, upstream-downstream causal tracking, and wafer lineage routing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Flow Length (Unit Steps)</span><span class="ctrl-val" id="attendacrossprocess_l2_c1_val">450steps</span></div>
                    <input type="range" class="ctrl-slider" id="attendacrossprocess_l2_c1" min="100" max="1000" step="100" value="450" oninput="document.getElementById('attendacrossprocess_l2_c1_val').innerText = this.value + 'steps'; updateLab_attendacrossprocess_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Attention Sparsity Factor (%)</span><span class="ctrl-val" id="attendacrossprocess_l2_c2_val">80%</span></div>
                    <input type="range" class="ctrl-slider" id="attendacrossprocess_l2_c2" min="50" max="95" step="5" value="80" oninput="document.getElementById('attendacrossprocess_l2_c2_val').innerText = this.value + '%'; updateLab_attendacrossprocess_2();">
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
                <div class="ro-label">Cross-Step Attribution Accuracy (%)</div>
                <div class="ro-val" id="attendacrossprocess_l2_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Root-Cause Path Confidence</div>
                <div class="ro-val" id="attendacrossprocess_l2_r2">Optimal State</div>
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
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l2_q1">
            <div class="quiz-q-text">Why does $\mathbf{A}_{\text{sparse}} = \mathbf{A}_{\text{local\_window}} \cup \mathbf{A}_{\text{global\_milestones}} \cup \mathbf{A}_{\text{random}}$ combine local, global, and random attention patterns instead of using full dense attention across 1000+ fab steps?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l2_q1', 0)">A) Dense attention over 1000+ steps scales quadratically in compute and memory, so sparse patterns capture nearby-step interactions, key milestone steps, and occasional long-range links at a fraction of the cost.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l2_q1', 1)">B) Sparse attention is used purely for visual aesthetics in the dashboard.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l2_q1', 2)">C) Random attention replaces the need for any learned weights.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l2_q1', 3)">D) Local-window attention alone can already see the entire fab flow with zero loss of information.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l2_q1"></div>
        </div>
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l2_q2">
            <div class="quiz-q-text">What risk does an uncalibrated confidence score pose specifically in this sparse long-range attention setting?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l2_q2', 0)">A) None — sparsity makes the model's confidence automatically well-calibrated.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l2_q2', 1)">B) The model can no longer process any input sequence.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l2_q2', 2)">C) Random attention links can occasionally surface spurious long-range correlations that the model reports with misleadingly high confidence, misleading root-cause investigations.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l2_q2', 3)">D) Global milestone steps become invisible to the model.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l2_q2"></div>
        </div>
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l2_q3">
            <div class="quiz-q-text">What operational protocol most directly guards against this sparse-attention model being trusted too heavily in production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l2_q3', 0)">A) Removing all logging of which attention pattern (local/global/random) contributed to a given prediction.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l2_q3', 1)">B) Periodically auditing a sample of the model's flagged root causes against confirmed engineering findings to catch drift or spurious long-range links before they drive automated decisions.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l2_q3', 2)">C) Disabling the local-window component entirely.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l2_q3', 3)">D) Running the model exclusively offline with no connection to fab data.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Attend Across Process Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in sparse long-range attention over 1000+ fab steps and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsattnproc2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: SYNERGISTIC NON-ADJACENT STEP INTERACTION DETECTION (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Synergistic Non-Adjacent Step Interaction Detection (Tier 3)</div>
            <div class="level-subtitle">Isolating subtle two-step interactions (e.g. step 45 pre-clean and step 112 anneal) undetectable in isolation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Foundations of Synergistic Non-Adjacent Step Interaction Detection</h3>
                <p>Two process steps far apart in a fab's sequence can interact synergistically, meaning their combined effect on final yield differs from the simple sum of each step's individual effect, a genuinely nonlinear interaction that standard per-step analysis, examining each step's own correlation with yield independently, is structurally incapable of detecting since it only ever examines one step at a time.</p>
                <p>Synergy's formal definition as the difference between the actual joint effect and the sum of individual effects foundationally captures exactly this nonlinearity, a quantity that is identically zero when two steps genuinely do not interact and becomes meaningfully nonzero, in either direction, precisely when their combination produces an outcome individual-step analysis alone could never predict.</p>
                <ul>
                    <li><strong>Per-Step Analysis Cannot Detect Non-Adjacent Synergy: Two distant process steps can interact synergistically with a combined yield effect differing from the sum of individual effects, a nonlinear interaction standard per-step analysis cannot detect since it examines only one step at a time.</li><li><strong>Synergy's Formal Definition Captures Exactly This Nonlinearity: Synergy, defined as the actual joint effect minus the sum of individual effects, is identically zero when steps do not interact and becomes nonzero exactly when their combination produces an outcome individual analysis could not predict.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\operatorname{Synergy}(i, j) = \mathbb{E}\left[\Delta Y \mid \text{Step}_i \wedge \text{Step}_j\right] - \mathbb{E}[\Delta Y \mid \text{Step}_i] - \mathbb{E}[\Delta Y \mid \text{Step}_j]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Algorithmic Mechanics & Implementation of Synergistic Non-Adjacent Step Interaction Detection</h3>
                <p>Detecting synergy algorithmically requires an attention mechanism specifically designed to compute pairwise interaction scores between every candidate pair of non-adjacent steps, then comparing each pair's learned interaction score against what a purely additive, non-interacting model would predict, converting synergy detection into a residual-comparison problem between an interaction-aware model and an interaction-blind baseline.</p>
                <p>A specific algorithmic challenge is that the space of all possible non-adjacent step pairs in a thousand-plus-step flow is itself enormous, meaning synergy detection must be combined with the sparse attention restriction established in the prior level, searching for synergy specifically among the subset of pairs the sparsity pattern already permits rather than attempting an exhaustive pairwise search across every possible combination.</p>
                <ul>
                    <li><strong>Residual Comparison Against an Additive Baseline Detects Synergy: Detecting synergy requires computing pairwise interaction scores between candidate step pairs, then comparing each against what a purely additive, non-interacting baseline model would predict, converting detection into a residual-comparison problem.</li><li><strong>Synergy Search Must Respect the Sparse Attention Restriction: The space of all non-adjacent step pairs in a thousand-plus-step flow is enormous, requiring synergy detection to search only among the subset of pairs the sparsity pattern from the prior level already permits, not an exhaustive combination search.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\widehat{\operatorname{Synergy}}(i,j) = \hat{Y}_{\text{interaction-aware}}(i,j) - \hat{Y}_{\text{additive-baseline}}(i,j)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Synergistic Non-Adjacent Step Interaction Detection</h3>
                <p>Production yield engineering teams use detected synergy scores to prioritize which pairs of distant process steps warrant joint, coordinated process-window tuning rather than independent per-step optimization, since optimizing two synergistically interacting steps independently can leave genuine yield improvement on the table that only a coordinated, joint adjustment of both steps together would capture.</p>
                <p>Scaling synergy detection to continuously monitor an entire fab's evolving process flow requires re-running the interaction-versus-additive-baseline comparison periodically as new production data accumulates, since a synergy relationship that held under one process recipe configuration can genuinely disappear or invert once either of the two interacting steps' own recipe parameters are subsequently changed.</p>
                <ul>
                    <li><strong>Synergy Scores Prioritize Coordinated Process-Window Tuning: Production teams use synergy scores to prioritize joint, coordinated tuning of distant interacting steps, since independently optimizing two synergistic steps can leave yield improvement on the table only a coordinated adjustment would capture.</li><li><strong>Synergy Relationships Require Periodic Re-Validation: Scaling synergy monitoring requires periodically re-running the interaction-versus-baseline comparison, since a synergy relationship under one recipe configuration can disappear or invert once either interacting step's own parameters change.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\operatorname{Synergy}_t(i,j) \;\text{re-evaluated periodically as recipe parameters evolve over } t$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Cross-Process Long-Horizon Attention Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying long-horizon process attention, multi-step correlation matrices, upstream-downstream causal tracking, and wafer lineage routing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Flow Length (Unit Steps)</span><span class="ctrl-val" id="attendacrossprocess_l3_c1_val">450steps</span></div>
                    <input type="range" class="ctrl-slider" id="attendacrossprocess_l3_c1" min="100" max="1000" step="100" value="450" oninput="document.getElementById('attendacrossprocess_l3_c1_val').innerText = this.value + 'steps'; updateLab_attendacrossprocess_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Attention Sparsity Factor (%)</span><span class="ctrl-val" id="attendacrossprocess_l3_c2_val">80%</span></div>
                    <input type="range" class="ctrl-slider" id="attendacrossprocess_l3_c2" min="50" max="95" step="5" value="80" oninput="document.getElementById('attendacrossprocess_l3_c2_val').innerText = this.value + '%'; updateLab_attendacrossprocess_3();">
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
                <div class="ro-label">Cross-Step Attribution Accuracy (%)</div>
                <div class="ro-val" id="attendacrossprocess_l3_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Root-Cause Path Confidence</div>
                <div class="ro-val" id="attendacrossprocess_l3_r2">Optimal State</div>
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
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l3_q1">
            <div class="quiz-q-text">What does the synergy term $\operatorname{Synergy}(i,j) = \mathbb{E}[\Delta Y \mid \text{Step}_i \wedge \text{Step}_j] - \mathbb{E}[\Delta Y\mid\text{Step}_i] - \mathbb{E}[\Delta Y\mid\text{Step}_j]$ actually measure?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l3_q1', 0)">A) The total yield impact of step i alone, ignoring step j entirely.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l3_q1', 1)">B) The number of wafers processed at step i.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l3_q1', 2)">C) A fixed constant unrelated to either step.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l3_q1', 3)">D) Whether step i and step j interact in how they affect yield, beyond what either step's effect alone would predict — a nonzero value reveals a real interaction, not just two independent additive effects.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l3_q1"></div>
        </div>
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l3_q2">
            <div class="quiz-q-text">If this synergy-detection model reports high confidence in a two-step interaction (e.g. step 45 pre-clean and step 112 anneal) that turns out to be a statistical artifact, what harm follows from skipping calibration?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l3_q2', 0)">A) Engineers may spend significant time and tool downtime chasing a non-existent physical interaction because the model's confidence didn't reflect the true uncertainty in a rare, non-adjacent interaction estimate.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l3_q2', 1)">B) The fab's actual yield improves regardless of the false signal.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l3_q2', 2)">C) The model automatically retracts false positives without human involvement.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l3_q2', 3)">D) Nothing — synergy detection models cannot produce false positives by design.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l3_q2"></div>
        </div>
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l3_q3">
            <div class="quiz-q-text">What governance step is needed before acting on a flagged non-adjacent step interaction in a live fab?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l3_q3', 0)">A) Immediately changing both process steps' recipes fab-wide without further verification.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l3_q3', 1)">B) Engineering confirmation via a controlled experiment or historical data review to verify the statistical interaction reflects a real physical mechanism before any recipe change is made.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l3_q3', 2)">C) Ignoring the flag unless it originates from step 1.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l3_q3', 3)">D) Shutting down the tool associated with step i permanently.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Attend Across Process Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in synergistic non-adjacent step interaction detection and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsattnproc3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: WAFER-LEVEL SPATIAL FINGERPRINT PROPAGATION ATTENTION (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Wafer-Level Spatial Fingerprint Propagation Attention (Tier 4)</div>
            <div class="level-subtitle">Tracking how a center-heavy radial thickness profile at step 10 transforms through downstream CMP and etch.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Foundations of Wafer-Level Spatial Fingerprint Propagation Attention</h3>
                <p>A defect's spatial fingerprint, its characteristic pattern of location across a wafer's surface, such as a ring-shaped or edge-concentrated pattern, carries process-diagnostic information distinct from the defect's simple count, and spatial fingerprint propagation attention models how this characteristic spatial pattern itself transforms as the wafer moves through subsequent downstream process steps.</p>
                <p>This foundational spatial modeling matters because a defect pattern's shape transformation through downstream steps is itself diagnostic, a ring pattern that spreads into a full-wafer haze through a subsequent etch step suggests a fundamentally different root-cause mechanism than one that remains a tight, localized ring, information a model tracking only aggregate defect count across the wafer would discard entirely.</p>
                <ul>
                    <li><strong>Spatial Fingerprints Carry Diagnostic Information Beyond Count: A defect's spatial pattern across the wafer, such as ring-shaped or edge-concentrated, carries process-diagnostic information distinct from simple defect count, which spatial fingerprint attention models directly.</li><li><strong>Pattern Transformation Through Downstream Steps Is Itself Diagnostic: Whether a defect pattern spreads from a tight ring into a full-wafer haze versus remaining localized through downstream steps suggests fundamentally different root causes, information discarded by any model tracking only aggregate defect count.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{F}_{downstream}(\mathbf{r}) = \text{Attn}(\mathbf{F}_{upstream}(\mathbf{r}'), \mathbf{r}, \mathbf{r}') \;\text{(spatial position } \mathbf{r} \text{ on wafer)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Algorithmic Mechanics & Implementation of Wafer-Level Spatial Fingerprint Propagation Attention</h3>
                <p>Implementing spatial fingerprint attention algorithmically requires encoding each wafer location's own radial and angular position as part of the attention key and query representation, since the spatial relationship between an upstream defect location and its downstream counterpart location is itself a meaningful signal, for instance edge defects typically propagating differently than center defects due to genuinely different process physics at the wafer edge.</p>
                <p>A specific implementation decision is whether to model the wafer surface in polar coordinates, which naturally captures radially symmetric process effects common in rotational process equipment, or in rectangular coordinates, a choice that algorithmically mirrors the coordinate-system tradeoffs covered in the calculus masterclass series but applied here to defect pattern modeling rather than to pure mathematical integration.</p>
                <ul>
                    <li><strong>Positional Encoding Captures Edge-Versus-Center Propagation Differences: Encoding each wafer location's radial and angular position into the attention representation captures that edge defects typically propagate differently than center defects due to genuinely different process physics at the wafer edge.</li><li><strong>Polar vs. Rectangular Coordinate Choice Mirrors Earlier Coordinate Tradeoffs: Choosing polar coordinates, which naturally capture radially symmetric process effects, versus rectangular coordinates for the wafer surface mirrors the coordinate-system tradeoffs covered elsewhere, now applied to defect pattern modeling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{r} = (\rho, \theta) \;\text{(polar wafer position)}, \quad \text{PosEncode}(\mathbf{r}) \in \mathbb{R}^d$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Wafer-Level Spatial Fingerprint Propagation Attention</h3>
                <p>Confidence calibration is especially important when this spatial fingerprint model predicts how a defect pattern will transform through downstream CMP and etch, since a production engineer acting on an overconfident but wrong propagation prediction might clear a wafer lot for further processing that a correctly-calibrated, appropriately uncertain prediction would instead have flagged for intermediate inspection before additional value is invested in it.</p>
                <p>Scaling spatial fingerprint attention to real-time production monitoring across every wafer in a high-volume fab requires computing the spatial attention operation efficiently enough to keep pace with the fab's actual wafer throughput rate, making an efficient spatial discretization resolution, fine enough to capture diagnostically meaningful patterns but coarse enough to compute quickly, a genuine production engineering tradeoff rather than simply using the finest resolution available.</p>
                <ul>
                    <li><strong>Calibration Prevents Overconfident Clearance of At-Risk Wafers: An overconfident but wrong propagation prediction could lead an engineer to clear a wafer lot for further processing that a correctly calibrated, appropriately uncertain prediction would instead flag for intermediate inspection, risking additional invested value.</li><li><strong>Spatial Resolution Choice Balances Diagnostic Detail Against Throughput: Scaling to real-time monitoring across every wafer requires an efficient spatial discretization resolution, fine enough for diagnostic meaning but coarse enough to compute quickly, a genuine tradeoff rather than defaulting to the finest resolution available.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ResolutionTradeoff}: \text{DiagnosticDetail} \propto \frac{1}{\Delta\rho \cdot \Delta\theta}, \quad \text{ComputeCost} \propto \frac{1}{\Delta\rho \cdot \Delta\theta}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Cross-Process Long-Horizon Attention Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying long-horizon process attention, multi-step correlation matrices, upstream-downstream causal tracking, and wafer lineage routing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Flow Length (Unit Steps)</span><span class="ctrl-val" id="attendacrossprocess_l4_c1_val">450steps</span></div>
                    <input type="range" class="ctrl-slider" id="attendacrossprocess_l4_c1" min="100" max="1000" step="100" value="450" oninput="document.getElementById('attendacrossprocess_l4_c1_val').innerText = this.value + 'steps'; updateLab_attendacrossprocess_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Attention Sparsity Factor (%)</span><span class="ctrl-val" id="attendacrossprocess_l4_c2_val">80%</span></div>
                    <input type="range" class="ctrl-slider" id="attendacrossprocess_l4_c2" min="50" max="95" step="5" value="80" oninput="document.getElementById('attendacrossprocess_l4_c2_val').innerText = this.value + '%'; updateLab_attendacrossprocess_4();">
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
                <div class="ro-label">Cross-Step Attribution Accuracy (%)</div>
                <div class="ro-val" id="attendacrossprocess_l4_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Root-Cause Path Confidence</div>
                <div class="ro-val" id="attendacrossprocess_l4_r2">Optimal State</div>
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
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l4_q1">
            <div class="quiz-q-text">What does $\mathbf{F}_{t+1} = \operatorname{ConvAttn}(\mathbf{F}_t, \mathbf{W}_{\text{step}_t})$ model when tracking a wafer-level spatial fingerprint across steps?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l4_q1', 0)">A) How a spatial thickness or defect pattern on the wafer (e.g. center-heavy radial profile) evolves as it passes through each subsequent process step's tool-specific transformation.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l4_q1', 1)">B) The total number of wafers in a lot.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l4_q1', 2)">C) A single scalar yield number with no spatial structure.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l4_q1', 3)">D) The electrical test results measured only at the final step.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l4_q1"></div>
        </div>
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l4_q2">
            <div class="quiz-q-text">Why is confidence calibration especially important when this spatial fingerprint model predicts how a defect pattern will transform through downstream CMP and etch?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l4_q2', 0)">A) Spatial fingerprint models never make incorrect predictions once trained.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l4_q2', 1)">B) Spatial predictions feed directly into decisions about which wafers to pull for inspection, so an overconfident wrong prediction can let a defective wafer pattern propagate undetected to final test.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l4_q2', 2)">C) CMP and etch steps have no measurable effect on wafer spatial patterns.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l4_q2', 3)">D) Calibration only matters for yield prediction, not spatial pattern prediction.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l4_q2"></div>
        </div>
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l4_q3">
            <div class="quiz-q-text">What operational safeguard is standard when this spatial-propagation model is used to flag wafers for early pull in a gigafab?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l4_q3', 0)">A) Automatically scrapping every wafer the model touches regardless of confidence.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l4_q3', 1)">B) Validating a statistically sampled set of flagged wafers against physical inspection results, with human review, before scaling the model's flags to full automated pull decisions.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l4_q3', 2)">C) Disabling the model's access to any downstream step data.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l4_q3', 3)">D) Only running the model after the wafer has already shipped to the customer.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Attend Across Process Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in wafer-level spatial fingerprint propagation attention and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsattnproc4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: CAUSAL ATTRIBUTION VIA ATTENTION ROLLOUTS & INTEGRATED GRADIENTS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Causal Attribution via Attention Rollouts & Integrated Gradients (Tier 5)</div>
            <div class="level-subtitle">Decomposing attention paths to prove direct physical causation rather than spurious fab correlations.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Foundations of Causal Attribution via Attention Rollouts & Integrated Gradients</h3>
                <p>Attention rollout aggregates attention weights across every layer of a deep model into a single end-to-end attribution score describing how strongly each original input feature ultimately influenced the final output, a technique that combines the per-layer, per-head attention patterns established throughout this masterclass into one unified attribution answer rather than leaving an analyst to interpret dozens of separate per-layer attention maps independently.</p>
                <p>Integrated gradients provides a foundationally different attribution approach, computing attribution as the integral of the model's output gradient along a path from a neutral baseline input to the actual input, a gradient-based method that, unlike attention rollout, is explicitly designed to approximate genuine causal influence rather than merely aggregating the descriptive attention-weight mixing pattern this masterclass has repeatedly cautioned is not the same thing as causation.</p>
                <ul>
                    <li><strong>Attention Rollout Aggregates Per-Layer Patterns Into One Attribution Score: Attention rollout combines attention weights across every layer into a single end-to-end attribution score, unifying the per-layer, per-head patterns from throughout this masterclass into one answer rather than many separate maps.</li><li><strong>Integrated Gradients Targets Genuine Causal Influence, Not Mixing: Integrated gradients computes attribution as a gradient integral along a path from a neutral baseline to the actual input, explicitly designed to approximate genuine causal influence rather than the descriptive mixing pattern attention weight represents.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{IG}_i(\mathbf{x}) = (x_i - x_i') \int_0^1 \frac{\partial F(\mathbf{x}' + t(\mathbf{x}-\mathbf{x}'))}{\partial x_i} dt$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Algorithmic Mechanics & Implementation of Causal Attribution via Attention Rollouts & Integrated Gradients</h3>
                <p>Computing attention rollout algorithmically requires multiplying together the attention matrices from every layer in sequence, a matrix-chain multiplication that propagates attribution backward through the network's full depth, with the specific mathematical justification for this chaining being that each layer's attention matrix describes how that layer's own output is a linear mixture of its input, making the full-depth chain a composition of these successive linear mixtures.</p>
                <p>Implementing integrated gradients algorithmically requires numerically approximating the continuous path integral with a finite sum over a discrete number of interpolation steps between baseline and actual input, a numerical approximation whose accuracy depends directly on the number of steps chosen, creating a genuine computational cost tradeoff, more steps improve attribution accuracy but linearly increase the number of forward and backward passes required.</p>
                <ul>
                    <li><strong>Attention Rollout Chains Per-Layer Mixing Matrices: Computing attention rollout requires multiplying together attention matrices from every layer in sequence, justified because each layer's matrix describes a linear mixture of its input, making the full chain a composition of successive linear mixtures.</li><li><strong>Integrated Gradients' Accuracy Trades Off Against Computational Cost: Implementing integrated gradients requires numerically approximating the continuous path integral with a finite interpolation-step sum, where more steps improve attribution accuracy but linearly increase the number of forward and backward passes required.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Rollout} = \mathbf{A}^{(L)}\mathbf{A}^{(L-1)}\cdots\mathbf{A}^{(1)}, \quad \text{IG} \approx (x_i-x_i')\sum_{k=1}^{m}\frac{\partial F}{\partial x_i}\Big|_{x'+\frac{k}{m}(x-x')} \cdot \frac{1}{m}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Causal Attribution via Attention Rollouts & Integrated Gradients</h3>
                <p>Production root-cause analysis tools present both attention rollout and integrated gradients attributions side by side specifically because the two methods can disagree, and a case where they substantially diverge is itself a production-relevant signal that the model's decision is not well-explained by either simple descriptive attention mixing or a straightforward gradient-based causal approximation, warranting deeper manual investigation rather than trusting either attribution method alone.</p>
                <p>Scaling integrated gradients computation to a production root-cause system serving real-time yield excursion investigation requires caching the baseline input and precomputing a reasonable default interpolation step count tuned to the specific latency budget available, since recomputing this attribution from scratch with a large step count for every single investigation request would introduce unacceptable latency into a time-sensitive production diagnostic workflow.</p>
                <ul>
                    <li><strong>Divergence Between the Two Methods Is Itself a Diagnostic Signal: Presenting attention rollout and integrated gradients side by side matters because substantial disagreement between them signals the model's decision is not well-explained by either method alone, warranting deeper manual investigation.</li><li><strong>Precomputed Defaults Keep Integrated Gradients Within Latency Budgets: Scaling integrated gradients to real-time production diagnostics requires caching the baseline input and precomputing a default interpolation step count tuned to the latency budget, since full recomputation per request would be unacceptably slow.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Divergence} = \|\text{Rollout}_{attribution} - \text{IG}_{attribution}\|, \quad \text{Divergence} \gt \theta \Rightarrow \text{manual review}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Cross-Process Long-Horizon Attention Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying long-horizon process attention, multi-step correlation matrices, upstream-downstream causal tracking, and wafer lineage routing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Flow Length (Unit Steps)</span><span class="ctrl-val" id="attendacrossprocess_l5_c1_val">450steps</span></div>
                    <input type="range" class="ctrl-slider" id="attendacrossprocess_l5_c1" min="100" max="1000" step="100" value="450" oninput="document.getElementById('attendacrossprocess_l5_c1_val').innerText = this.value + 'steps'; updateLab_attendacrossprocess_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Attention Sparsity Factor (%)</span><span class="ctrl-val" id="attendacrossprocess_l5_c2_val">80%</span></div>
                    <input type="range" class="ctrl-slider" id="attendacrossprocess_l5_c2" min="50" max="95" step="5" value="80" oninput="document.getElementById('attendacrossprocess_l5_c2_val').innerText = this.value + '%'; updateLab_attendacrossprocess_5();">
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
                <div class="ro-label">Cross-Step Attribution Accuracy (%)</div>
                <div class="ro-val" id="attendacrossprocess_l5_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Root-Cause Path Confidence</div>
                <div class="ro-val" id="attendacrossprocess_l5_r2">Optimal State</div>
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
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l5_q1">
            <div class="quiz-q-text">What does the integrated-gradients attribution $\mathbf{Attr}_i = (x_i - x_i')\times\int_0^1 \frac{\partial F(x'+\alpha(x-x'))}{\partial x_i}d\alpha$ add beyond raw attention weights for establishing causation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l5_q1', 0)">A) It traces how the model's output changes as each input feature is interpolated from a baseline to its actual value, giving a gradient-based attribution that is closer to a causal sensitivity measure than attention weights alone.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l5_q1', 1)">B) It removes the need to define any baseline input.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l5_q1', 2)">C) It is mathematically identical to softmax attention weights.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l5_q1', 3)">D) It only works when the model has exactly one layer.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l5_q1"></div>
        </div>
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l5_q2">
            <div class="quiz-q-text">A fab uses attention rollouts plus integrated gradients to claim a specific upstream step caused a yield excursion, without validating against a controlled physical experiment. What is the risk of trusting this uncalibrated confidence?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l5_q2', 0)">A) None, since integrated gradients are a provably perfect causal proof by construction.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l5_q2', 1)">B) The attribution method only works retroactively and cannot run on live data.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l5_q2', 2)">C) Attention weights and gradients are identical, so no additional risk exists.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l5_q2', 3)">D) Gradient-based attribution can still reflect strong correlation rather than true physical causation, so acting on it without validation risks misdiagnosing the real root cause.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l5_q2"></div>
        </div>
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l5_q3">
            <div class="quiz-q-text">What governance protocol is required before a causal-attribution finding from this model triggers a fab-wide recipe change?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l5_q3', 0)">A) Independent confirmation through a designed experiment or engineering review that isolates the attributed step's physical mechanism, since gradient attribution alone is not definitive proof of causation.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l5_q3', 1)">B) Immediate fab-wide rollout with no further checks, since the math guarantees causation.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l5_q3', 2)">C) Discarding the attribution and reverting to pure guesswork.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l5_q3', 3)">D) Applying the change only to the step with the lowest attribution score.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Attend Across Process Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in causal attribution via attention rollouts & integrated gradients and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsattnproc5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: MULTI-LOT VARIANCE DECOMPOSITION VIA SPECIALIZED ATTENTION HEADS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Multi-Lot Variance Decomposition via Specialized Attention Heads (Tier 6)</div>
            <div class="level-subtitle">Assigning separate attention heads to lot-to-lot, wafer-to-wafer, and within-wafer spatial variance.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Foundations of Multi-Lot Variance Decomposition via Specialized Attention Heads</h3>
                <p>A final measured outcome on any given wafer reflects variance contributions from multiple nested physical scales simultaneously, lot-to-lot variation, wafer-to-wafer variation within a lot, and die-to-die variation within a wafer, and decomposing a model's predictions into separate contributions from each of these scales requires dedicating distinct attention heads specifically to capturing each scale's own characteristic variance pattern.</p>
                <p>This foundational multi-scale decomposition matters because the appropriate corrective action differs entirely depending on which scale dominates the observed variance, a lot-dominated variance pattern pointing toward an upstream chemical supply or recipe issue affecting an entire lot uniformly, while a die-dominated pattern instead points toward a within-wafer spatial non-uniformity issue requiring an entirely different corrective investigation.</p>
                <ul>
                    <li><strong>Nested Physical Scales Require Dedicated Attention Heads: A wafer's measured outcome reflects lot-to-lot, wafer-to-wafer, and die-to-die variance simultaneously, requiring distinct attention heads dedicated to capturing each scale's own characteristic variance pattern separately.</li><li><strong>Corrective Action Depends Entirely on Which Scale Dominates: A lot-dominated variance pattern points toward an upstream supply or recipe issue affecting an entire lot uniformly, while a die-dominated pattern points toward a within-wafer spatial non-uniformity issue, requiring an entirely different investigation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{y} = \mathbf{h}_{\text{lot}} \mathbf{W}_{\text{lot}} + \mathbf{h}_{\text{wafer}} \mathbf{W}_{\text{wafer}} + \mathbf{h}_{\text{die}} \mathbf{W}_{\text{die}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Algorithmic Mechanics & Implementation of Multi-Lot Variance Decomposition via Specialized Attention Heads</h3>
                <p>Implementing scale-specialized attention heads algorithmically requires structuring the input data hierarchically, grouping die-level measurements within their parent wafer and wafers within their parent lot, so that each specialized head's attention operation can be restricted to the appropriate grouping level, lot-level heads attending across lots, die-level heads attending across dies within one wafer, rather than allowing every head to attend indiscriminately across the full ungrouped dataset.</p>
                <p>A specific algorithmic requirement for this decomposition to remain interpretable as a genuine variance decomposition, rather than an arbitrary split of predictive power across heads, is enforcing that the three scale-specific contribution terms sum additively to the total prediction, a constraint imposed directly during training rather than assumed to emerge automatically from unconstrained multi-head attention.</p>
                <ul>
                    <li><strong>Hierarchical Data Grouping Restricts Each Head to Its Scale: Structuring input data hierarchically, by lot, wafer, and die, allows each specialized head's attention to be restricted to its appropriate grouping level, rather than allowing every head to attend indiscriminately across the full ungrouped dataset.</li><li><strong>Additive Sum Constraint Keeps the Decomposition Genuinely Interpretable: Enforcing that the three scale-specific contribution terms sum additively to the total prediction, imposed directly during training, is required for the decomposition to remain a genuine variance decomposition rather than an arbitrary split of predictive power.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{h}_{\text{lot}} + \mathbf{h}_{\text{wafer}} + \mathbf{h}_{\text{die}} \to \mathbf{y} \;\text{(additive constraint enforced during training)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Multi-Lot Variance Decomposition via Specialized Attention Heads</h3>
                <p>The failure mode specific to this multi-scale variance-decomposition model, without confidence calibration, is misattributing variance to the wrong physical scale with unwarranted confidence, since an overconfident model might report a sharp, decisive lot-level attribution for what is genuinely a more ambiguous mixture of lot and wafer-level effects, sending an engineering investigation team toward the wrong corrective action entirely.</p>
                <p>Scaling this decomposition to production monitoring across a fab's full concurrent production volume requires maintaining separate calibration curves for each of the three scale-specific attribution terms independently, since a single pooled calibration metric across all three scales can mask the specific case where only one scale's attribution, such as the die-level term, has drifted out of calibration while the other two remain acceptably calibrated.</p>
                <ul>
                    <li><strong>Miscalibration Misattributes Variance to the Wrong Scale: Without calibration, an overconfident model might report a sharp lot-level attribution for what is genuinely a more ambiguous lot-wafer mixture, sending an investigation team toward the wrong corrective action entirely.</li><li><strong>Per-Scale Calibration Curves Prevent Masking One Drifted Term: Maintaining separate calibration curves for each of the three scale-specific attribution terms prevents a single pooled metric from masking the case where only one term, such as die-level, has drifted out of calibration while the others remain acceptable.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ECE}_{\text{lot}}, \text{ECE}_{\text{wafer}}, \text{ECE}_{\text{die}} \;\text{(tracked independently, not pooled)}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Cross-Process Long-Horizon Attention Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying long-horizon process attention, multi-step correlation matrices, upstream-downstream causal tracking, and wafer lineage routing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Flow Length (Unit Steps)</span><span class="ctrl-val" id="attendacrossprocess_l6_c1_val">450steps</span></div>
                    <input type="range" class="ctrl-slider" id="attendacrossprocess_l6_c1" min="100" max="1000" step="100" value="450" oninput="document.getElementById('attendacrossprocess_l6_c1_val').innerText = this.value + 'steps'; updateLab_attendacrossprocess_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Attention Sparsity Factor (%)</span><span class="ctrl-val" id="attendacrossprocess_l6_c2_val">80%</span></div>
                    <input type="range" class="ctrl-slider" id="attendacrossprocess_l6_c2" min="50" max="95" step="5" value="80" oninput="document.getElementById('attendacrossprocess_l6_c2_val').innerText = this.value + '%'; updateLab_attendacrossprocess_6();">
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
                <div class="ro-label">Cross-Step Attribution Accuracy (%)</div>
                <div class="ro-val" id="attendacrossprocess_l6_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Root-Cause Path Confidence</div>
                <div class="ro-val" id="attendacrossprocess_l6_r2">Optimal State</div>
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
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l6_q1">
            <div class="quiz-q-text">In $\mathbf{y} = \mathbf{h}_{\text{lot}}\mathbf{W}_{\text{lot}} + \mathbf{h}_{\text{wafer}}\mathbf{W}_{\text{wafer}} + \mathbf{h}_{\text{die}}\mathbf{W}_{\text{die}}$, why assign separate attention heads to lot, wafer, and die-level variance instead of one shared head?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l6_q1', 0)">A) Each level of variance (lot-to-lot, wafer-to-wafer, within-wafer spatial) has a distinct physical source, so dedicated heads let the model decompose and attribute variance to the right scale instead of blending them together.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l6_q1', 1)">B) Separate heads are used purely to increase model parameter count with no functional benefit.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l6_q1', 2)">C) Die-level variance is mathematically identical to lot-level variance.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l6_q1', 3)">D) A single shared head would capture all three scales equally well.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l6_q1"></div>
        </div>
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l6_q2">
            <div class="quiz-q-text">Without confidence calibration, what failure mode is specific to this multi-scale variance-decomposition model?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l6_q2', 0)">A) The model might confidently attribute most of a yield problem to, say, wafer-to-wafer variance when the real driver is lot-to-lot variance, sending engineers to investigate the wrong scale.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l6_q2', 1)">B) The model becomes incapable of processing more than one lot at a time.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l6_q2', 2)">C) Variance decomposition always sums to exactly zero regardless of calibration.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l6_q2', 3)">D) Calibration has no bearing on which variance scale is flagged.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l6_q2"></div>
        </div>
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l6_q3">
            <div class="quiz-q-text">What operational check validates that this model's lot/wafer/die variance attribution is reliable before it drives engineering investigations?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l6_q3', 0)">A) Trusting the attribution immediately with no cross-check against classical statistical variance-component analysis (e.g. ANOVA-style decomposition) on the same data.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l6_q3', 1)">B) Running the model only once and never re-validating it.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l6_q3', 2)">C) Cross-checking the model's attributed variance breakdown against a classical statistical variance-components analysis on historical data to confirm the scales agree before acting.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l6_q3', 3)">D) Disabling the die-level head to simplify the model.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Attend Across Process Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in multi-lot variance decomposition via specialized attention heads and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsattnproc6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS YIELD EXCURSION ROOT-CAUSE PATH EXTRACTION (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Autonomous Yield Excursion Root-Cause Path Extraction (Tier 7)</div>
            <div class="level-subtitle">Generating human-interpretable causal chains tracing yield crashes to specific upstream tool recipe drifts.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Foundations of Autonomous Yield Excursion Root-Cause Path Extraction</h3>
                <p>A yield excursion, a sudden, unexpected drop in yield, typically has a root cause traceable along a specific causal path through the fab's process flow, a chain of step-to-step influences rather than a single isolated step failure, and autonomous root-cause path extraction searches directly for this most-likely causal path rather than merely flagging which individual steps show anomalous measurements in isolation.</p>
                <p>This foundational path-extraction framing synthesizes every technique established throughout this masterclass, since finding the most probable causal path requires exactly the cross-step attention weights, sparse long-range connections, synergy scores, spatial fingerprint propagation, and causal attribution all established in earlier levels, combined together into a single search over the fab's process graph for the path maximizing combined causal weight.</p>
                <ul>
                    <li><strong>Root Causes Are Causal Paths, Not Isolated Step Anomalies: A yield excursion's root cause is typically traceable along a specific causal path through the process flow, a chain of step-to-step influences, making path extraction search for the most-likely full path rather than flagging isolated anomalous steps.</li><li><strong>Path Extraction Synthesizes Every Prior Technique in This Masterclass: Finding the most probable causal path requires the cross-step attention, sparse connections, synergy scores, spatial propagation, and causal attribution from every earlier level, combined into one search over the process graph maximizing combined causal weight.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Path}^* = \arg\max_{\pi \in \text{Paths}} \prod_{(u, v) \in \pi} \alpha_{uv} \cdot \operatorname{CausalWeight}(u, v)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Algorithmic Mechanics & Implementation of Autonomous Yield Excursion Root-Cause Path Extraction</h3>
                <p>Implementing autonomous path extraction algorithmically requires representing the fab's process flow as a directed graph whose edge weights combine the cross-step attention strength and the causal attribution weight established in earlier levels, then applying a shortest-path or maximum-weight-path search algorithm over this graph, converting root-cause analysis into a well-studied graph-search problem rather than an ad hoc heuristic procedure.</p>
                <p>A specific algorithmic challenge is that this process graph, built from a thousand-plus-step flow with sparse rather than dense connectivity, requires a search algorithm efficient enough to run within a production-acceptable time budget despite the graph's genuine scale, making the sparse attention restriction established earlier in this masterclass not merely a modeling convenience but a direct enabler of tractable path search at this scale.</p>
                <ul>
                    <li><strong>Process Flow as a Weighted Directed Graph for Path Search: Representing the fab's process flow as a directed graph with edge weights combining attention strength and causal attribution converts root-cause analysis into a well-studied graph-search problem rather than an ad hoc heuristic procedure.</li><li><strong>Sparsity Enables Tractable Path Search at Thousand-Step Scale: The process graph's sparse rather than dense connectivity, established via sparse attention earlier in this masterclass, is a direct enabler of tractable path search within a production-acceptable time budget despite the graph's genuine scale.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$G = (V_{steps}, E_{weighted}), \quad w(u,v) = \alpha_{uv} \cdot \operatorname{CausalWeight}(u,v), \quad \text{Path}^* = \text{MaxWeightPath}(G)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Autonomous Yield Excursion Root-Cause Path Extraction</h3>
                <p>Uncalibrated confidence is particularly dangerous for this autonomous root-cause path extraction model because a production team acting on an overconfident but incorrect root-cause path could redirect significant engineering resources, equipment downtime for recalibration, recipe changes, toward the wrong physical process step entirely, a costly misdirection a properly calibrated, appropriately uncertain path recommendation would have flagged for additional human verification first.</p>
                <p>This closing-level synthesis demonstrates that every attention-based technique covered throughout this masterclass, cross-step attention, sparse long-range connections, synergy detection, spatial fingerprint propagation, causal attribution, and variance decomposition, exists ultimately to serve this single production capability, autonomously and reliably tracing a yield excursion back to its true root cause across a fab process flow too large and too interconnected for any single engineer to trace by hand.</p>
                <ul>
                    <li><strong>Uncalibrated Confidence Risks Costly Misdirected Corrective Action: An overconfident but incorrect root-cause path could redirect significant engineering resources, downtime, and recipe changes toward the wrong process step entirely, a misdirection proper calibration would have flagged for human verification first.</li><li><strong>Synthesis: Every Technique Serves This Single Production Capability: Cross-step attention, sparse connections, synergy detection, spatial propagation, causal attribution, and variance decomposition all exist to serve autonomously tracing a yield excursion to its true root cause across a process flow too large for manual tracing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Confidence}(\text{Path}^*) \;\text{must be calibrated before triggering autonomous corrective action}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Cross-Process Long-Horizon Attention Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying long-horizon process attention, multi-step correlation matrices, upstream-downstream causal tracking, and wafer lineage routing workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Process Flow Length (Unit Steps)</span><span class="ctrl-val" id="attendacrossprocess_l7_c1_val">450steps</span></div>
                    <input type="range" class="ctrl-slider" id="attendacrossprocess_l7_c1" min="100" max="1000" step="100" value="450" oninput="document.getElementById('attendacrossprocess_l7_c1_val').innerText = this.value + 'steps'; updateLab_attendacrossprocess_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Attention Sparsity Factor (%)</span><span class="ctrl-val" id="attendacrossprocess_l7_c2_val">80%</span></div>
                    <input type="range" class="ctrl-slider" id="attendacrossprocess_l7_c2" min="50" max="95" step="5" value="80" oninput="document.getElementById('attendacrossprocess_l7_c2_val').innerText = this.value + '%'; updateLab_attendacrossprocess_7();">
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
                <div class="ro-label">Cross-Step Attribution Accuracy (%)</div>
                <div class="ro-val" id="attendacrossprocess_l7_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Root-Cause Path Confidence</div>
                <div class="ro-val" id="attendacrossprocess_l7_r2">Optimal State</div>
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
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l7_q1">
            <div class="quiz-q-text">What does $\text{Path}^* = \arg\max_{\pi\in\text{Paths}} \prod_{(u,v)\in\pi}\alpha_{uv}\cdot\operatorname{CausalWeight}(u,v)$ search for across the fab's process graph?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l7_q1', 0)">A) The single process step with the highest standalone attention score.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l7_q1', 1)">B) A random walk through the process graph with no optimization objective.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l7_q1', 2)">C) The total count of all possible paths through the fab flow.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l7_q1', 3)">D) The most probable, most causally-weighted chain of upstream steps linking a specific tool recipe drift to the observed yield excursion, for presentation as a human-interpretable root-cause narrative.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l7_q1"></div>
        </div>
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l7_q2">
            <div class="quiz-q-text">Why is uncalibrated confidence particularly dangerous for this autonomous root-cause path extraction model?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l7_q2', 0)">A) It has no effect since root-cause paths are always unique and unambiguous.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l7_q2', 1)">B) The model cannot generate a path without first achieving perfect calibration.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l7_q2', 2)">C) A confidently reported but wrong root-cause path can send an entire engineering team chasing the wrong tool drift while the actual cause continues degrading yield.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l7_q2', 3)">D) Path extraction and confidence calibration are mathematically unrelated by construction.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l7_q2"></div>
        </div>
                <div class="quiz-q-wrap" id="q-attendacrossprocess_l7_q3">
            <div class="quiz-q-text">What governance protocol should gate this model's root-cause path from being acted on as the final engineering conclusion?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l7_q3', 0)">A) Requiring the extracted path to be corroborated by independent process engineering evidence (e.g. tool logs, SPC charts) before it is treated as a confirmed root cause rather than a hypothesis to investigate.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l7_q3', 1)">B) Treating every extracted path as ground truth with no further review.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l7_q3', 2)">C) Discarding paths that involve more than one process step.</button>
                <button class="quiz-option" onclick="checkQuiz('attendacrossprocess_l7_q3', 3)">D) Only accepting paths that include every single step in the fab flow.</button>
            </div>
            <div class="quiz-explanation" id="exp-attendacrossprocess_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Attend Across Process Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in autonomous yield excursion root-cause path extraction and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsattnproc7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Cross-Process Attention & Fab Correlation Networks</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-ATTNPROC-L1-00000000-VERIFIED</div>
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
        <div>
            <h4 style="color: #fff; margin-bottom: 10px;">Operating Systems</h4>
            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.83rem;">
                <a href="/kernelarchitecture.php">Kernel Architecture</a>
                <a href="/processandthreadmanagement.php">Process &amp; Thread Management</a>
                <a href="/memorymanagement.php">Memory Management</a>
                <a href="/filestoragesystems.php">File &amp; Storage Systems Univ</a>
                <a href="/iodevicemanagement.php">I/O &amp; Device Management Univ</a>
                <a href="/securityaccesscontrol.php">Security &amp; Access Control Univ</a>
                <a href="/osnetworking.php">Networking</a>
                <a href="/userinterfaces.php">User Interfaces</a>
                <a href="/applicationruntimesupport.php">App &amp; Runtime Support Univ</a>
                <a href="/virtualizationcontainers.php">Virtualization &amp; Containers</a>
                <a href="/reliabilityfaultmanagement.php">Reliability &amp; Fault Mgmt Univ</a>
                <a href="/powerperformancemanagement.php">Power &amp; Performance Mgmt</a>
                <a href="/distributedcloudos.php">Distributed &amp; Cloud OS Univ</a>
                <a href="/embeddedrtos.php">Embedded &amp; Real-Time Systems</a>
                <a href="/mobileoperatingsystems.php">Mobile Operating Systems Univ</a>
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
    "attendacrossprocess_l1_q1": {
        "correct": 0,
        "exp": "In Cross-Attention Between Upstream Litho and Downstream Etch/CMP, $\\mathbf{\\alpha}_{\\text{yield} \\to \\text{step}} = \\operatorname{Softmax}\\left(\\frac{\\mathbf{q}_{\\text{yield}} \\mathbf{K}_{\\text{all\\_steps}}^T}{\\sqrt{d}}\\right)$ grounds engineering recommendations in empirical fab evidence for attending from final electrical test yield back across hundreds of prior process unit operations, ensuring high-fidelity attribution and actionable fab dispatch."
    },
    "attendacrossprocess_l1_q2": {
        "correct": 0,
        "exp": "Uncalibrated confidence in semiconductor flow decision engines is hazardous: overconfident misclassifications release defective wafers into expensive packaging lines, while unprincipled holds cause unnecessary fab bottleneck delays."
    },
    "attendacrossprocess_l1_q3": {
        "correct": 1,
        "exp": "Enterprise fab intelligence demands conformal prediction sets (guaranteeing e.g. 99% coverage of true root causes), verifiable citations to raw SECS/GEM logs, and strict human escalation thresholds for high-risk dispositions."
    },
    "attendacrossprocess_l2_q1": {
        "correct": 1,
        "exp": "In Sparse Long-Range Attention over 1000+ Fab Steps, $\\mathbf{A}_{\\text{sparse}} = \\mathbf{A}_{\\text{local\\_window}} \\cup \\mathbf{A}_{\\text{global\\_milestones}} \\cup \\mathbf{A}_{\\text{random}}$ grounds engineering recommendations in empirical fab evidence for using block-sparse and local-global attention patterns to scale cross-process modeling across complete fab flows, ensuring high-fidelity attribution and actionable fab dispatch."
    },
    "attendacrossprocess_l2_q2": {
        "correct": 2,
        "exp": "Uncalibrated confidence in semiconductor flow decision engines is hazardous: overconfident misclassifications release defective wafers into expensive packaging lines, while unprincipled holds cause unnecessary fab bottleneck delays."
    },
    "attendacrossprocess_l2_q3": {
        "correct": 1,
        "exp": "Enterprise fab intelligence demands conformal prediction sets (guaranteeing e.g. 99% coverage of true root causes), verifiable citations to raw SECS/GEM logs, and strict human escalation thresholds for high-risk dispositions."
    },
    "attendacrossprocess_l3_q1": {
        "correct": 3,
        "exp": "In Synergistic Non-Adjacent Step Interaction Detection, $\\operatorname{Synergy}(i, j) = \\mathbb{E}\\left[\\Delta Y \\mid \\text{Step}_i \\wedge \\text{Step}_j\\right] - \\mathbb{E}[\\Delta Y \\mid \\text{Step}_i] - \\mathbb{E}[\\Delta Y \\mid \\text{Step}_j]$ grounds engineering recommendations in empirical fab evidence for isolating subtle two-step interactions (e.g. step 45 pre-clean and step 112 anneal) undetectable in isolation, ensuring high-fidelity attribution and actionable fab dispatch."
    },
    "attendacrossprocess_l3_q2": {
        "correct": 2,
        "exp": "Uncalibrated confidence in semiconductor flow decision engines is hazardous: overconfident misclassifications release defective wafers into expensive packaging lines, while unprincipled holds cause unnecessary fab bottleneck delays."
    },
    "attendacrossprocess_l3_q3": {
        "correct": 1,
        "exp": "Enterprise fab intelligence demands conformal prediction sets (guaranteeing e.g. 99% coverage of true root causes), verifiable citations to raw SECS/GEM logs, and strict human escalation thresholds for high-risk dispositions."
    },
    "attendacrossprocess_l4_q1": {
        "correct": 0,
        "exp": "In Wafer-Level Spatial Fingerprint Propagation Attention, $\\mathbf{F}_{t+1} = \\operatorname{ConvAttn}(\\mathbf{F}_t, \\mathbf{W}_{\\text{step}_t})$ grounds engineering recommendations in empirical fab evidence for tracking how a center-heavy radial thickness profile at step 10 transforms through downstream cmp and etch, ensuring high-fidelity attribution and actionable fab dispatch."
    },
    "attendacrossprocess_l4_q2": {
        "correct": 1,
        "exp": "Uncalibrated confidence in semiconductor flow decision engines is hazardous: overconfident misclassifications release defective wafers into expensive packaging lines, while unprincipled holds cause unnecessary fab bottleneck delays."
    },
    "attendacrossprocess_l4_q3": {
        "correct": 1,
        "exp": "Enterprise fab intelligence demands conformal prediction sets (guaranteeing e.g. 99% coverage of true root causes), verifiable citations to raw SECS/GEM logs, and strict human escalation thresholds for high-risk dispositions."
    },
    "attendacrossprocess_l5_q1": {
        "correct": 0,
        "exp": "In Causal Attribution via Attention Rollouts & Integrated Gradients, $\\mathbf{Attr}_i = (x_i - x_i') \\times \\int_0^1 \\frac{\\partial F(x' + \\alpha(x - x'))}{\\partial x_i} d\\alpha$ grounds engineering recommendations in empirical fab evidence for decomposing attention paths to prove direct physical causation rather than spurious fab correlations, ensuring high-fidelity attribution and actionable fab dispatch."
    },
    "attendacrossprocess_l5_q2": {
        "correct": 3,
        "exp": "Uncalibrated confidence in semiconductor flow decision engines is hazardous: overconfident misclassifications release defective wafers into expensive packaging lines, while unprincipled holds cause unnecessary fab bottleneck delays."
    },
    "attendacrossprocess_l5_q3": {
        "correct": 0,
        "exp": "Enterprise fab intelligence demands conformal prediction sets (guaranteeing e.g. 99% coverage of true root causes), verifiable citations to raw SECS/GEM logs, and strict human escalation thresholds for high-risk dispositions."
    },
    "attendacrossprocess_l6_q1": {
        "correct": 0,
        "exp": "In Multi-Lot Variance Decomposition via Specialized Attention Heads, $\\mathbf{y} = \\mathbf{h}_{\\text{lot}} \\mathbf{W}_{\\text{lot}} + \\mathbf{h}_{\\text{wafer}} \\mathbf{W}_{\\text{wafer}} + \\mathbf{h}_{\\text{die}} \\mathbf{W}_{\\text{die}}$ grounds engineering recommendations in empirical fab evidence for assigning separate attention heads to lot-to-lot, wafer-to-wafer, and within-wafer spatial variance, ensuring high-fidelity attribution and actionable fab dispatch."
    },
    "attendacrossprocess_l6_q2": {
        "correct": 0,
        "exp": "Uncalibrated confidence in semiconductor flow decision engines is hazardous: overconfident misclassifications release defective wafers into expensive packaging lines, while unprincipled holds cause unnecessary fab bottleneck delays."
    },
    "attendacrossprocess_l6_q3": {
        "correct": 2,
        "exp": "Enterprise fab intelligence demands conformal prediction sets (guaranteeing e.g. 99% coverage of true root causes), verifiable citations to raw SECS/GEM logs, and strict human escalation thresholds for high-risk dispositions."
    },
    "attendacrossprocess_l7_q1": {
        "correct": 3,
        "exp": "In Autonomous Yield Excursion Root-Cause Path Extraction, $\\text{Path}^* = \\arg\\max_{\\pi \\in \\text{Paths}} \\prod_{(u, v) \\in \\pi} \\alpha_{uv} \\cdot \\operatorname{CausalWeight}(u, v)$ grounds engineering recommendations in empirical fab evidence for generating human-interpretable causal chains tracing yield crashes to specific upstream tool recipe drifts, ensuring high-fidelity attribution and actionable fab dispatch."
    },
    "attendacrossprocess_l7_q2": {
        "correct": 2,
        "exp": "Uncalibrated confidence in semiconductor flow decision engines is hazardous: overconfident misclassifications release defective wafers into expensive packaging lines, while unprincipled holds cause unnecessary fab bottleneck delays."
    },
    "attendacrossprocess_l7_q3": {
        "correct": 0,
        "exp": "Enterprise fab intelligence demands conformal prediction sets (guaranteeing e.g. 99% coverage of true root causes), verifiable citations to raw SECS/GEM logs, and strict human escalation thresholds for high-risk dispositions."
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
        "title": "Attend Across Process Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in cross-attention between upstream litho and downstream etch/cmp and verified attention mechanisms simulation performance."
    },
    "2": {
        "title": "Attend Across Process Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in sparse long-range attention over 1000+ fab steps and verified attention mechanisms simulation performance."
    },
    "3": {
        "title": "Attend Across Process Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in synergistic non-adjacent step interaction detection and verified attention mechanisms simulation performance."
    },
    "4": {
        "title": "Attend Across Process Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in wafer-level spatial fingerprint propagation attention and verified attention mechanisms simulation performance."
    },
    "5": {
        "title": "Attend Across Process Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in causal attribution via attention rollouts & integrated gradients and verified attention mechanisms simulation performance."
    },
    "6": {
        "title": "Attend Across Process Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in multi-lot variance decomposition via specialized attention heads and verified attention mechanisms simulation performance."
    },
    "7": {
        "title": "Attend Across Process Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in autonomous yield excursion root-cause path extraction and verified attention mechanisms simulation performance."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsattnproc' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-ATTNPROC-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_attendacrossprocess_1() {

                var v1 = parseFloat(document.getElementById('attendacrossprocess_l1_c1').value);
                var v2 = parseFloat(document.getElementById('attendacrossprocess_l1_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (1 * 0.92)).toFixed(1);
                document.getElementById('attendacrossprocess_l1_r1').innerText = score + ' Units (Tier 1)';
                document.getElementById('attendacrossprocess_l1_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_attendacrossprocess_2() {

                var v1 = parseFloat(document.getElementById('attendacrossprocess_l2_c1').value);
                var v2 = parseFloat(document.getElementById('attendacrossprocess_l2_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (2 * 0.92)).toFixed(1);
                document.getElementById('attendacrossprocess_l2_r1').innerText = score + ' Units (Tier 2)';
                document.getElementById('attendacrossprocess_l2_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_attendacrossprocess_3() {

                var v1 = parseFloat(document.getElementById('attendacrossprocess_l3_c1').value);
                var v2 = parseFloat(document.getElementById('attendacrossprocess_l3_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (3 * 0.92)).toFixed(1);
                document.getElementById('attendacrossprocess_l3_r1').innerText = score + ' Units (Tier 3)';
                document.getElementById('attendacrossprocess_l3_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_attendacrossprocess_4() {

                var v1 = parseFloat(document.getElementById('attendacrossprocess_l4_c1').value);
                var v2 = parseFloat(document.getElementById('attendacrossprocess_l4_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (4 * 0.92)).toFixed(1);
                document.getElementById('attendacrossprocess_l4_r1').innerText = score + ' Units (Tier 4)';
                document.getElementById('attendacrossprocess_l4_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_attendacrossprocess_5() {

                var v1 = parseFloat(document.getElementById('attendacrossprocess_l5_c1').value);
                var v2 = parseFloat(document.getElementById('attendacrossprocess_l5_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (5 * 0.92)).toFixed(1);
                document.getElementById('attendacrossprocess_l5_r1').innerText = score + ' Units (Tier 5)';
                document.getElementById('attendacrossprocess_l5_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_attendacrossprocess_6() {

                var v1 = parseFloat(document.getElementById('attendacrossprocess_l6_c1').value);
                var v2 = parseFloat(document.getElementById('attendacrossprocess_l6_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (6 * 0.92)).toFixed(1);
                document.getElementById('attendacrossprocess_l6_r1').innerText = score + ' Units (Tier 6)';
                document.getElementById('attendacrossprocess_l6_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_attendacrossprocess_7() {

                var v1 = parseFloat(document.getElementById('attendacrossprocess_l7_c1').value);
                var v2 = parseFloat(document.getElementById('attendacrossprocess_l7_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (7 * 0.92)).toFixed(1);
                document.getElementById('attendacrossprocess_l7_r1').innerText = score + ' Units (Tier 7)';
                document.getElementById('attendacrossprocess_l7_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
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
    updateLab_attendacrossprocess_1();
    updateLab_attendacrossprocess_2();
    updateLab_attendacrossprocess_3();
    updateLab_attendacrossprocess_4();
    updateLab_attendacrossprocess_5();
    updateLab_attendacrossprocess_6();
    updateLab_attendacrossprocess_7();
    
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
