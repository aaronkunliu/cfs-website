<?php
// CFS ADAS and Central-Compute Logic
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>ADAS and Central-Compute Logic | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS ADAS and Central-Compute Logic: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level rigorous curriculum covering multi-hundred TOPS neural processing units, sub-5nm GAA automotive logic, 2.5D chiplet packaging, and ISO 26262 ASIL D fail-operational compute.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autoadascompute.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="ADAS and Central-Compute Logic | CFS Masterclasses">
    <meta property="og:description" content="7-level rigorous curriculum covering multi-hundred TOPS neural processing units, sub-5nm GAA automotive logic, 2.5D chiplet packaging, and ISO 26262 ASIL D fail-operational compute.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autoadascompute.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autoadascompute.php" style="color: #76b900; font-weight: 700;">ADAS and Central-Compute Logic <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> ADAS Compute Masterclass
    </div>
    <h1>ADAS and Central-Compute Logic</h1>
    <p>7-level rigorous curriculum covering multi-hundred TOPS neural processing units, sub-5nm GAA automotive logic, 2.5D chiplet packaging, and ISO 26262 ASIL D fail-operational compute.</p>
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
                <h3>ADAS Perception & Compute Workloads</h3>
                <p>Automotive ADAS perception workloads run camera, radar, and lidar sensor fusion simultaneously, each sensor modality producing a distinct data stream that must be processed and fused into one coherent scene understanding within a hard real-time budget dictated by the vehicle's own closing speed toward any detected object.</p>
                <p>This fixed-latency requirement, rather than throughput alone, is what distinguishes ADAS compute from general-purpose AI accelerator workloads, since a perception pipeline that averages fast but occasionally stalls past its deadline is categorically unsafe in a way a merely slower-on-average pipeline is not, making worst-case latency the actual qualifying metric automotive silicon must guarantee.</p>
                <ul>
                    <li><strong>Multi-Modal Sensor Fusion Under a Hard Latency Deadline: ADAS perception runs camera, radar, and lidar fusion simultaneously within a hard real-time budget set by vehicle closing speed, a fixed-latency requirement distinguishing it from general-purpose AI throughput workloads.</li><li><strong>Worst-Case Latency, Not Average Throughput, Is the Qualifying Metric: A perception pipeline that occasionally stalls past its deadline is categorically unsafe regardless of its average speed, making worst-case latency guarantee, not average throughput, the actual metric automotive silicon must meet.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Compute Capacity } \text{TOPS} = 2 \times f_{\text{clk}} \times N_{\text{MACs}} \times 10^{-12}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Central Compute vs Distributed ECUs</h3>
                <p>A central compute architecture consolidates perception, planning, and control into one or a small number of high-performance domain controllers, replacing the historical distributed-ECU model where dozens of smaller, single-function electronic control units each handled one vehicle subsystem independently with its own dedicated, lower-performance processor.</p>
                <p>This architectural consolidation trades the distributed model's natural fault isolation, one ECU failing affects only its own subsystem, for dramatically higher cross-subsystem compute efficiency and data-sharing bandwidth, a tradeoff automotive architects must explicitly engineer around through redundancy and partitioning within the central compute silicon itself rather than relying on physical separation between chips as the distributed model did implicitly.</p>
                <ul>
                    <li><strong>Central Compute Consolidates What Distributed ECUs Separated: Central compute consolidates perception, planning, and control into few high-performance domain controllers, replacing dozens of single-function ECUs each with its own dedicated, lower-performance processor.</li><li><strong>Consolidation Trades Natural Fault Isolation for Efficiency: Central compute trades the distributed model's natural fault isolation, where one ECU's failure affects only its own subsystem, for higher cross-subsystem efficiency, requiring explicit redundancy engineering within the consolidated silicon itself.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ECU Count Reduction} = \frac{N_{\text{distributed}}}{N_{\text{domain controllers}}} \approx 10\text{-}50\times$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Autonomous Driving System Topology</h3>
                <p>A full autonomous driving system's silicon topology layers sensor-adjacent edge processing, which performs initial, latency-critical signal conditioning close to each sensor, beneath a central compute tier that performs the heavier sensor fusion, planning, and decision-making computation, a two-tier topology that balances latency-sensitive local processing against the central tier's greater raw compute capacity.</p>
                <p>This topology's specific tier boundary, deciding exactly how much processing happens at the sensor edge versus centrally, is itself a genuine engineering tradeoff, since pushing more processing to the edge reduces the data volume and latency burden on the central interconnect but multiplies the number of silicon instances requiring automotive qualification across the vehicle.</p>
                <ul>
                    <li><strong>Two-Tier Topology Balances Edge Latency Against Central Compute: The system layers sensor-adjacent edge processing for latency-critical conditioning beneath a central compute tier for heavier fusion and planning, balancing local latency sensitivity against central raw compute capacity.</li><li><strong>The Edge-Versus-Central Boundary Is a Genuine Engineering Tradeoff: Pushing more processing to the sensor edge reduces data volume and latency burden on the central interconnect but multiplies the number of silicon instances across the vehicle requiring automotive qualification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Latency}_{\text{total}} = \text{Latency}_{\text{edge}} + \text{Latency}_{\text{interconnect}} + \text{Latency}_{\text{central}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive ADAS and Central-Compute Logic Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in adas and central-compute logic.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>MAC Units Multiplier</span><span class="ctrl-val" id="autoadascompute_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoadascompute_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoadascompute_l1_c1_val').innerText = this.value + ' %'; updateLab_autoadascompute_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoadascompute_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoadascompute_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoadascompute_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autoadascompute_1();">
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
                <div class="ro-label">Inference Throughput (TOPS)</div>
                <div class="ro-val" id="autoadascompute_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoadascompute_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoadascompute_l1_q1">
            <div class="quiz-q-text">In ADAS and Central-Compute Logic, what is the primary physical objective of ADAS Perception & Compute Workloads?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l1_q1', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline adas perception & compute workloads</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l1_q1', 1)">B) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l1_q1', 2)">C) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l1_q1', 3)">D) Establishing precise physical dimensions, baseline material properties, and defect-free execution for adas perception & compute workloads</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoadascompute_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs Central Compute vs Distributed ECUs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l1_q2', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline central compute vs distributed ecus</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l1_q2', 1)">B) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l1_q2', 2)">C) Establishing precise physical dimensions, baseline material properties, and defect-free execution for central compute vs distributed ecus</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l1_q2', 3)">D) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoadascompute_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Autonomous Driving System Topology essential to establishing baseline wafer functionality in ADAS and Central-Compute Logic?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l1_q3', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline autonomous driving system topology</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l1_q3', 1)">B) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l1_q3', 2)">C) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l1_q3', 3)">D) Establishing precise physical dimensions, baseline material properties, and defect-free execution for autonomous driving system topology</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: ADAS and Central-Compute Logic Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of ADAS and Central-Compute Logic at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoadas91_name" placeholder="Enter your full name">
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
                <h3>Neural Processing Units (NPU) & Transformer Accelerators</h3>
                <p>An automotive NPU's architecture is purpose-built around the specific matrix-multiplication and attention-score computation patterns a transformer-based perception model actually executes, a dedicated-silicon approach that achieves dramatically higher compute-per-watt than running the same transformer workload on a general-purpose CPU or GPU not specifically optimized for this computation pattern.</p>
                <p>Automotive NPU design must additionally guarantee deterministic execution timing for the exact same model inference every time, a requirement distinct from datacenter NPU design where average throughput across many different requests matters more than any single inference's own worst-case timing, making automotive NPU scheduling logic a genuinely different engineering problem than its datacenter counterpart despite superficially similar underlying arithmetic.</p>
                <ul>
                    <li><strong>Purpose-Built Silicon Matches the Transformer's Own Computation Pattern: An automotive NPU's architecture is built specifically around the matrix-multiplication and attention-score patterns a transformer model executes, achieving far higher compute-per-watt than a general-purpose CPU or GPU running the same workload.</li><li><strong>Deterministic Timing Distinguishes Automotive NPUs From Datacenter NPUs: Automotive NPU design must guarantee deterministic timing for every inference, unlike datacenter NPU design where average throughput across many requests matters more, making the scheduling logic a genuinely different engineering problem.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Attention Throughput} = \frac{N_{\text{heads}} \times d_{\text{model}}^2 \times \text{seq\_len}}{\text{Latency}_{\text{inference}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Heterogeneous CPU/GPU Zonal Compute Engines</h3>
                <p>A zonal compute engine combines a general-purpose CPU core, for flexible, branch-heavy control logic, with a GPU or dedicated accelerator core, for the data-parallel, arithmetic-heavy perception and planning workloads, within a single zonal domain controller silicon package, a heterogeneous combination that matches each workload type to the processor architecture actually best suited to execute it.</p>
                <p>Coordinating work handoff between the CPU and GPU cores within this heterogeneous engine requires a low-latency, automotive-qualified interconnect fabric internal to the chip itself, since any handoff latency between the two core types directly adds to the overall perception-to-action pipeline latency this entire masterclass level's workloads are bounded by.</p>
                <ul>
                    <li><strong>Heterogeneous Cores Match Each Workload to Its Best-Suited Architecture: Combining a CPU core for flexible control logic with a GPU or accelerator core for data-parallel perception workloads within one zonal controller matches each workload type to the processor architecture actually best suited to execute it.</li><li><strong>Low-Latency Internal Interconnect Is Required for CPU-GPU Handoff: Coordinating work handoff between CPU and GPU cores requires a low-latency, automotive-qualified internal interconnect fabric, since any handoff latency directly adds to the overall perception-to-action pipeline latency.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Latency}_{\text{handoff}} = \text{Latency}_{\text{CPU-GPU interconnect}} \ll \text{Latency}_{\text{compute budget}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Automotive PCIe & Ethernet Multi-Gigabit Fabrics</h3>
                <p>Moving sensor and intermediate compute data between domain controllers at the data rates modern ADAS perception requires relies on automotive-qualified PCIe and multi-gigabit Ethernet fabrics, interconnect standards adapted from datacenter and consumer electronics but re-qualified against automotive electromagnetic interference, temperature cycling, and vibration requirements the original standards were never designed around.</p>
                <p>The specific bandwidth-versus-latency tradeoff between PCIe, typically used for high-bandwidth, point-to-point sensor-to-compute links, and automotive Ethernet, typically used for the vehicle's broader, more topology-flexible backbone network, reflects each standard's own underlying design heritage, a distinction system architects must respect when assigning which data flows ride on which fabric.</p>
                <ul>
                    <li><strong>Automotive Re-Qualification Adapts Datacenter Interconnect Standards: Automotive-qualified PCIe and Ethernet fabrics are adapted from datacenter and consumer standards but re-qualified against automotive EMI, temperature cycling, and vibration requirements the original standards were never designed around.</li><li><strong>PCIe and Ethernet Serve Different Roles Based on Design Heritage: PCIe typically handles high-bandwidth point-to-point sensor-to-compute links while Ethernet handles the broader, topology-flexible vehicle backbone, a distinction architects must respect when assigning data flows to the appropriate fabric.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BW}_{\text{PCIe Gen5}} = 32 \text{ GT/s} \times N_{\text{lanes}} \times 2 \;\text{(bidirectional)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive ADAS and Central-Compute Logic Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in adas and central-compute logic.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>LPDDR5X Bus Channels</span><span class="ctrl-val" id="autoadascompute_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoadascompute_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoadascompute_l2_c1_val').innerText = this.value + ' %'; updateLab_autoadascompute_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoadascompute_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoadascompute_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoadascompute_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autoadascompute_2();">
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
                <div class="ro-label">Memory Bandwidth (GB/s)</div>
                <div class="ro-val" id="autoadascompute_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoadascompute_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoadascompute_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in ADAS and Central-Compute Logic, which parameter window is critical when executing Neural Processing Units (NPU) & Transformer Accelerators?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l2_q1', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l2_q1', 1)">B) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l2_q1', 2)">C) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for neural processing units (npu) & transformer accelerators</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l2_q1', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoadascompute_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Heterogeneous CPU/GPU Zonal Compute Engines?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l2_q2', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l2_q2', 1)">B) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for heterogeneous cpu/gpu zonal compute engines</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l2_q2', 2)">C) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l2_q2', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoadascompute_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during Automotive PCIe & Ethernet Multi-Gigabit Fabrics to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l2_q3', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l2_q3', 1)">B) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l2_q3', 2)">C) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for automotive pcie & ethernet multi-gigabit fabrics</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l2_q3', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: ADAS and Central-Compute Logic Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of ADAS and Central-Compute Logic at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoadas92_name" placeholder="Enter your full name">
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
                <h3>5nm/3nm FinFET and GAA Nanosheet Scaling for Auto</h3>
                <p>Advanced-node FinFET and gate-all-around nanosheet transistors, originally developed for consumer mobile and datacenter silicon, require additional automotive-specific qualification against the vehicle's wider temperature range and longer expected operational lifetime, since a transistor's own aging and reliability characteristics at these advanced nodes were characterized against consumer-grade operating conditions, not the fifteen-to-twenty-year automotive mission life this masterclass level's silicon must survive.</p>
                <p>Gate-all-around nanosheet transistors' fully wrapped channel geometry provides genuinely better electrostatic control than FinFET's partial channel wrapping, a structural improvement that directly benefits automotive reliability by reducing the leakage-current variability that would otherwise compound across a vehicle's extreme temperature excursions over its full operational lifetime.</p>
                <ul>
                    <li><strong>Advanced Nodes Require Automotive-Specific Aging Requalification: FinFET and GAA nanosheet transistors, developed for consumer silicon, require additional automotive qualification since their aging characteristics were characterized against consumer conditions, not the fifteen-to-twenty-year automotive mission life.</li><li><strong>GAA's Full Channel Wrapping Improves Automotive Leakage Reliability: Gate-all-around nanosheet transistors' fully wrapped channel geometry provides better electrostatic control than FinFET's partial wrapping, directly reducing leakage-current variability across a vehicle's extreme temperature excursions over its lifetime.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{leak}}(T) = I_0 \exp\left(\frac{-E_a}{k_B T}\right) \;\text{(worse for partial-wrap FinFET than full-wrap GAA)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Electromigration (EM) Under High Current Densities</h3>
                <p>Electromigration, the gradual physical displacement of metal atoms in an interconnect wire caused by sustained high current density, becomes a dominant long-term reliability concern in automotive compute silicon precisely because the high-performance ADAS workloads this masterclass level covers sustain current densities for far longer continuous durations than typical consumer electronics usage patterns.</p>
                <p>Automotive electromigration design rules therefore impose stricter maximum current density limits per interconnect metal layer than equivalent consumer-grade design rules, a derating specifically calibrated to guarantee the interconnect survives the vehicle's full fifteen-to-twenty-year mission life rather than the three-to-five-year typical consumer product lifetime the less conservative consumer design rules are calibrated against.</p>
                <ul>
                    <li><strong>Sustained High-Duty-Cycle ADAS Workloads Accelerate Electromigration: Electromigration becomes a dominant reliability concern in automotive compute silicon because high-performance ADAS workloads sustain high current densities for far longer continuous durations than typical consumer electronics usage patterns.</li><li><strong>Automotive Design Rules Derate Current Density for Mission Life: Automotive electromigration design rules impose stricter current density limits than consumer-grade rules, a derating specifically calibrated to guarantee survival across the vehicle's fifteen-to-twenty-year mission life, not a three-to-five-year consumer lifetime.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{MTTF}_{\text{EM}} = A J^{-n} \exp\left(\frac{E_a}{k_B T}\right) \;\text{(Black's Equation, automotive-derated } J\text{)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Extreme Temperature Leakage & Thermal Runaway</h3>
                <p>Subthreshold leakage current in automotive compute silicon grows exponentially with junction temperature, and at the extreme upper end of the automotive temperature range, this leakage growth can become self-reinforcing, higher leakage generates more heat which further raises temperature which further increases leakage, a thermal runaway failure mode that, left unchecked, can destroy the silicon entirely.</p>
                <p>Automotive thermal design explicitly guards against this runaway condition by characterizing a silicon design's own leakage-versus-temperature curve across its full automotive qualification range and verifying the design's thermal dissipation capacity exceeds the leakage-generated heat at every point along that curve, a verification that must hold with margin rather than merely at the nominal operating point alone.</p>
                <ul>
                    <li><strong>Exponential Leakage Growth Can Become Self-Reinforcing Thermal Runaway: Subthreshold leakage grows exponentially with temperature, and at automotive temperature extremes this growth can become self-reinforcing, higher leakage generating more heat that further raises temperature and leakage, a destructive runaway failure mode.</li><li><strong>Thermal Design Verifies Dissipation Margin Across the Full Leakage Curve: Automotive thermal design verifies that dissipation capacity exceeds leakage-generated heat at every point across the full qualification temperature range with margin, not merely at the nominal operating point alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{leak}}(T) \propto T^2 \exp\left(\frac{-E_a}{k_B T}\right), \quad P_{\text{dissipation}} \gt P_{\text{leak}}(T) \;\forall T \in \text{qual range}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive ADAS and Central-Compute Logic Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in adas and central-compute logic.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Current Density J (MA/cm²)</span><span class="ctrl-val" id="autoadascompute_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoadascompute_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoadascompute_l3_c1_val').innerText = this.value + ' %'; updateLab_autoadascompute_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoadascompute_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoadascompute_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoadascompute_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autoadascompute_3();">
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
                <div class="ro-label">Interconnect EM MTTF (Years)</div>
                <div class="ro-val" id="autoadascompute_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoadascompute_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoadascompute_l3_q1">
            <div class="quiz-q-text">What fundamental electrostatic advantage does a 3D FinFET architecture provide over traditional planar MOSFETs at sub-22nm nodes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l3_q1', 0)">A) FinFETs eliminate all need for source and drain contacts by using wireless induction</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l3_q1', 1)">B) The vertical fin architecture allows transistors to operate without gate dielectric insulators</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l3_q1', 2)">C) FinFET channels conduct electrical current exclusively via ballistic electron emission in vacuum</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l3_q1', 3)">D) The gate wraps around three sides of a thin vertical silicon fin, suppressing drain-induced barrier lowering (DIBL) and short-channel leakage without heavy channel doping</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoadascompute_l3_q2">
            <div class="quiz-q-text">According to Black's Equation (MTTF = A * J^(-n) * exp(Ea / kT)), what operational parameters accelerate copper wire electromigration failure?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l3_q2', 0)">A) Lower ambient temperature and reduced clock switching frequencies</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l3_q2', 1)">B) Higher electrical current density (J) and elevated operating temperature (T), which increase momentum transfer from conduction electrons to metal ions</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l3_q2', 2)">C) Applying high dielectric constant passivation coatings over the top metal pads</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l3_q2', 3)">D) Operating transistors exclusively in subthreshold leakage regimes</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoadascompute_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Extreme Temperature Leakage & Thermal Runaway?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l3_q3', 0)">A) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to extreme temperature leakage & thermal runaway</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l3_q3', 1)">B) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l3_q3', 2)">C) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l3_q3', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: ADAS and Central-Compute Logic Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of ADAS and Central-Compute Logic at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoadas93_name" placeholder="Enter your full name">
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
                <h3>Thermal Dissipation & Liquid-Cooled Autonomous Compute</h3>
                <p>The sustained compute density required for Level 4 and Level 5 autonomous driving central compute silicon generates thermal loads exceeding what passive or forced-air cooling can reliably dissipate within a vehicle's constrained packaging envelope, making direct liquid cooling, pumping coolant through a cold plate in close thermal contact with the compute die, a genuine automotive production requirement rather than an exotic option reserved for specialized applications.</p>
                <p>Liquid-cooled automotive compute introduces its own distinct reliability concerns, coolant leak detection, pump redundancy, and corrosion resistance across the vehicle's full mission life, concerns that did not exist for the air-cooled automotive electronics this industry relied on for decades before sustained AI compute loads made liquid cooling necessary.</p>
                <ul>
                    <li><strong>Sustained Compute Density Exceeds Air-Cooling Capacity: Level 4/5 autonomous central compute generates thermal loads exceeding what passive or forced-air cooling can reliably dissipate within a vehicle's packaging envelope, making direct liquid cooling a genuine production requirement rather than an exotic option.</li><li><strong>Liquid Cooling Introduces New Reliability Concerns Unique to Automotive: Liquid-cooled compute introduces coolant leak detection, pump redundancy, and corrosion resistance concerns across the full mission life, concerns that did not exist for the air-cooled automotive electronics relied upon for decades prior.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{\text{dissipated}} = \dot{m} c_p \Delta T_{\text{coolant}} \gg Q_{\text{air-cooled max}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Voltage Droop & On-Die Fast Transient Decoupling</h3>
                <p>A sudden, large current demand transient, such as an NPU abruptly activating a large fraction of its compute array for a new inference, causes a voltage droop on the power delivery network if the on-die decoupling capacitance and voltage regulation response are not fast enough to supply the sudden additional current without the supply voltage momentarily sagging below a level the logic can still reliably operate at.</p>
                <p>Automotive compute silicon's fast transient decoupling design must account for the specific, repeating activation patterns of its own perception and planning workloads, since a decoupling scheme sized adequately for a generic, average current profile can still fail against this workload's own characteristic peak transient demand occurring at a predictable but still electrically demanding cadence.</p>
                <ul>
                    <li><strong>Sudden Compute Activation Causes Voltage Droop Without Fast Decoupling: A sudden large current demand transient, such as an NPU activating a large compute array, causes voltage droop if on-die decoupling capacitance and voltage regulation response are not fast enough to supply the current without the supply voltage sagging below reliable operating levels.</li><li><strong>Decoupling Must Be Sized to the Workload's Own Transient Pattern: Fast transient decoupling design must account for the specific, repeating activation pattern of perception and planning workloads, since sizing for a generic average current profile can still fail against the workload's own characteristic peak transient demand.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_{\text{droop}} = L \frac{di}{dt} \Big/ C_{\text{decap}} \lt V_{\text{noise margin}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Power Distribution Networks (PDN) Impedance Optimization</h3>
                <p>A power distribution network's own target impedance, the maximum impedance the PDN can present to the die across the full frequency range of the compute silicon's current demand transients, must be engineered low enough that even the fastest, largest current transients established in the prior module produce a voltage droop staying within the logic's noise margin.</p>
                <p>Optimizing PDN impedance across this full frequency range requires a specific combination of bulk capacitance, for low-frequency current demand, intermediate decoupling capacitance, and the on-die fast transient decoupling covered in the prior module for the highest-frequency transients, since no single capacitance value or type can adequately address the PDN's impedance requirement across every relevant frequency simultaneously.</p>
                <ul>
                    <li><strong>Target Impedance Must Stay Below the Noise Margin Across All Frequencies: The PDN's target impedance, the maximum impedance it can present across the full frequency range of current demand transients, must be engineered low enough that even the fastest transients produce a voltage droop within the logic's noise margin.</li><li><strong>Multiple Capacitance Types Are Required Across the Frequency Range: Optimizing PDN impedance requires bulk capacitance for low-frequency demand, intermediate decoupling, and on-die fast transient decoupling for the highest frequencies, since no single capacitance type addresses the full relevant frequency range alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Z_{\text{target}}(f) = \frac{V_{\text{noise margin}}}{I_{\text{transient}}(f)} \;\text{(must exceed PDN's actual } Z(f) \text{ at every frequency)}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive ADAS and Central-Compute Logic Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in adas and central-compute logic.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Transient Slew Rate di/dt (A/ns)</span><span class="ctrl-val" id="autoadascompute_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoadascompute_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoadascompute_l4_c1_val').innerText = this.value + ' %'; updateLab_autoadascompute_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoadascompute_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoadascompute_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoadascompute_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autoadascompute_4();">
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
                <div class="ro-label">Peak Voltage Droop (mV)</div>
                <div class="ro-val" id="autoadascompute_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoadascompute_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoadascompute_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Thermal Dissipation & Liquid-Cooled Autonomous Compute, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l4_q1', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l4_q1', 1)">B) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l4_q1', 2)">C) Physical rate kinetics and boundary conditions represented by $\Delta V_{\text{droop}} = L_{\text{eff}} \frac{di}{dt} + I R_{\text{pdn}}$</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l4_q1', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoadascompute_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Voltage Droop & On-Die Fast Transient Decoupling, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l4_q2', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l4_q2', 1)">B) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l4_q2', 2)">C) Physical rate kinetics and boundary conditions represented by $\Delta V_{\text{droop}} = L_{\text{eff}} \frac{di}{dt} + I R_{\text{pdn}}$</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l4_q2', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoadascompute_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Power Distribution Networks (PDN) Impedance Optimization, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l4_q3', 0)">A) Physical rate kinetics and boundary conditions represented by $\Delta V_{\text{droop}} = L_{\text{eff}} \frac{di}{dt} + I R_{\text{pdn}}$</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l4_q3', 1)">B) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l4_q3', 2)">C) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l4_q3', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: ADAS and Central-Compute Logic Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of ADAS and Central-Compute Logic at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoadas94_name" placeholder="Enter your full name">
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
                <h3>Automotive Chiplets & 2.5D/3D Advanced Packaging</h3>
                <p>Automotive chiplet architectures disaggregate a monolithic central compute die into several smaller, independently manufacturable dies, such as separate compute, I/O, and memory chiplets, connected within a single advanced package, a disaggregation strategy that improves manufacturing yield since a defect confined to one small chiplet does not scrap the entire larger assembly the way a defect anywhere on one large monolithic die would.</p>
                <p>This yield benefit must be weighed against the automotive-specific reliability burden 2.5D and 3D packaging introduces, since the die-to-die interconnects joining separate chiplets within the package become a new potential failure point that must itself survive the vehicle's full vibration, thermal cycling, and mission-life requirements, a reliability burden a monolithic die's internal interconnects never had to contend with.</p>
                <ul>
                    <li><strong>Chiplet Disaggregation Improves Yield by Isolating Defects: Disaggregating a monolithic die into smaller, independently manufacturable chiplets improves yield since a defect confined to one small chiplet does not scrap the entire larger assembly the way a defect anywhere on one large monolithic die would.</li><li><strong>Die-to-Die Interconnects Introduce a New Automotive Reliability Burden: The die-to-die interconnects joining chiplets within an advanced package become a new potential failure point that must itself survive the vehicle's full vibration, thermal cycling, and mission-life requirements, a burden monolithic internal interconnects never faced.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Yield}_{\text{chiplet}} = \prod_i \text{Yield}(\text{Die}_i) \gt \text{Yield}_{\text{monolithic}}(\text{Area}_{\text{total}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Die-to-Die UCIe Interconnects with Automotive Latency</h3>
                <p>The Universal Chiplet Interconnect Express standard defines a common die-to-die interface allowing chiplets from different silicon vendors to interoperate within one package, a standardization automotive compute architectures adopt specifically to avoid vendor lock-in while still achieving the chiplet disaggregation benefits established in the prior module.</p>
                <p>Automotive adoption of UCIe requires additional latency qualification beyond the standard's own baseline specification, since the die-to-die hop this interconnect introduces adds directly to the overall perception-to-action pipeline latency budget this entire masterclass level's workloads must respect, making UCIe's own achieved latency, not merely its achieved bandwidth, the automotive-relevant qualification metric.</p>
                <ul>
                    <li><strong>UCIe Standardization Avoids Vendor Lock-In for Chiplet Interoperability: The Universal Chiplet Interconnect Express standard allows chiplets from different vendors to interoperate within one package, a standardization automotive architectures adopt specifically to avoid vendor lock-in while achieving chiplet disaggregation benefits.</li><li><strong>Automotive Qualification Prioritizes Latency Over Bandwidth: Automotive UCIe adoption requires additional latency qualification since the die-to-die hop adds directly to the perception-to-action pipeline latency budget, making achieved latency, not bandwidth alone, the automotive-relevant qualification metric.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Latency}_{\text{UCIe hop}} \ll \text{Latency}_{\text{budget, perception-to-action}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Thermal Stress in Large Die (&gt;600 mm²) Packaging</h3>
                <p>A large compute die exceeding 600 square millimeters, common in central compute supercomputer silicon, experiences substantially higher absolute thermal expansion mismatch stress against its package substrate during automotive temperature cycling than a smaller die would, since thermal expansion mismatch stress scales directly with the physical distance across the die where the silicon and substrate's differing expansion coefficients accumulate their relative displacement.</p>
                <p>Automotive package design for large die specifically incorporates stress-relief features, such as an engineered die-attach material with intermediate thermal expansion properties, specifically to prevent this accumulated mismatch stress from exceeding the die or package's own fracture or delamination threshold across the vehicle's full automotive temperature cycling range over its mission life.</p>
                <ul>
                    <li><strong>Thermal Mismatch Stress Scales With Die Size: A large die exceeding 600 square millimeters experiences substantially higher thermal expansion mismatch stress against its package substrate than a smaller die, since this stress scales directly with the physical distance across which differing expansion coefficients accumulate displacement.</li><li><strong>Stress-Relief Die-Attach Materials Prevent Fracture or Delamination: Automotive large-die package design incorporates stress-relief features like an intermediate-expansion die-attach material specifically to prevent accumulated mismatch stress from exceeding the fracture or delamination threshold across the full automotive temperature cycling range.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{mismatch}} \propto (\alpha_{\text{Si}} - \alpha_{\text{substrate}}) \Delta T \times L_{\text{die}} \;\text{(scales with die size } L\text{)}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive ADAS and Central-Compute Logic Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in adas and central-compute logic.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Die Size (mm²)</span><span class="ctrl-val" id="autoadascompute_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoadascompute_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoadascompute_l5_c1_val').innerText = this.value + ' %'; updateLab_autoadascompute_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoadascompute_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoadascompute_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoadascompute_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autoadascompute_5();">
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
                <div class="ro-label">CTE Warpage Stress (MPa)</div>
                <div class="ro-val" id="autoadascompute_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoadascompute_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoadascompute_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Automotive Chiplets & 2.5D/3D Advanced Packaging?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l5_q1', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l5_q1', 1)">B) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l5_q1', 2)">C) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during automotive chiplets & 2.5d/3d advanced packaging</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l5_q1', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoadascompute_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Die-to-Die UCIe Interconnects with Automotive Latency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l5_q2', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l5_q2', 1)">B) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during die-to-die ucie interconnects with automotive latency</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l5_q2', 2)">C) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l5_q2', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoadascompute_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Thermal Stress in Large Die (&gt;600 mm²) Packaging?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l5_q3', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l5_q3', 1)">B) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l5_q3', 2)">C) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l5_q3', 3)">D) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during thermal stress in large die (&gt;600 mm²) packaging</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: ADAS and Central-Compute Logic Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of ADAS and Central-Compute Logic at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoadas95_name" placeholder="Enter your full name">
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
                <h3>ISO 26262 ASIL D Redundancy in High-Performance Compute</h3>
                <p>ISO 26262's ASIL D classification, the highest automotive functional safety integrity level, requires central compute silicon to detect and safely handle a random hardware fault without that fault propagating into an unsafe vehicle behavior, a requirement high-performance compute silicon satisfies through architectural redundancy, such as lockstep dual-core execution or independent, cross-checking compute paths.</p>
                <p>Implementing this redundancy at the scale of a high-performance central compute die introduces a genuine area and power cost directly competing with the raw perception and planning compute capacity this masterclass level's workloads demand, making the specific redundancy architecture chosen, full lockstep duplication versus a lighter-weight checking mechanism, a deliberate tradeoff between safety integrity and available compute budget.</p>
                <ul>
                    <li><strong>ASIL D Requires Detecting and Safely Handling Random Hardware Faults: ISO 26262's highest safety integrity level requires central compute silicon to detect and safely handle a random hardware fault without it propagating into unsafe vehicle behavior, satisfied through architectural redundancy like lockstep execution.</li><li><strong>Redundancy Architecture Trades Safety Integrity Against Compute Budget: Implementing redundancy at high-performance scale introduces a genuine area and power cost competing directly with raw compute capacity, making the chosen redundancy architecture a deliberate tradeoff between safety integrity and available compute budget.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda_{\text{SPF, undetected}} \le 10 \text{ FIT} \;\text{(ASIL D single-point fault target)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Online Latent Fault Metric (LFM) Hardware BIST</h3>
                <p>A latent fault, a hardware defect that does not immediately cause a detectable failure but remains dormant until a second, independent fault combines with it to produce an unsafe outcome, requires dedicated online built-in self-test circuitry running periodically during normal vehicle operation specifically to detect these otherwise-invisible latent defects before they can combine with a second fault.</p>
                <p>Online BIST for latent fault detection must execute within the compute silicon's normal operational power and thermal envelope without disrupting the real-time perception and planning computation this masterclass level's silicon simultaneously performs, making BIST scheduling itself a genuine engineering problem of interleaving safety-critical self-test with safety-critical primary computation on the exact same shared hardware.</p>
                <ul>
                    <li><strong>Latent Faults Require Dedicated Periodic Online Self-Test: A latent fault remains dormant until a second fault combines with it to produce an unsafe outcome, requiring dedicated online built-in self-test circuitry running periodically during normal operation to detect these otherwise-invisible defects before combination.</li><li><strong>BIST Scheduling Must Interleave With Real-Time Primary Computation: Online BIST must execute within the silicon's normal power and thermal envelope without disrupting real-time perception and planning computation, making BIST scheduling a genuine problem of interleaving safety-critical self-test with safety-critical primary computation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{LFM} = 1 - \frac{\sum \lambda_{\text{latent, undetected}}}{\sum \lambda_{\text{total}}} \ge 90\%$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Automotive Dynamic Voltage and Reliability Scaling</h3>
                <p>Automotive dynamic voltage and reliability scaling adjusts a compute silicon's operating voltage and frequency not merely for power efficiency, the standard datacenter motivation for dynamic voltage scaling, but explicitly for reliability margin management, deliberately trading peak performance for additional voltage headroom when the silicon's own aging sensors or temperature monitors indicate reduced remaining reliability margin.</p>
                <p>This reliability-aware scaling adds a genuinely automotive-specific dimension absent from consumer dynamic voltage scaling, since a consumer device's voltage scaling decision only needs to optimize for the device's own typical several-year lifetime, while automotive scaling must actively manage and extend reliability margin across the vehicle's much longer fifteen-to-twenty-year mission life.</p>
                <ul>
                    <li><strong>Voltage Scaling Explicitly Manages Reliability Margin, Not Just Power: Automotive dynamic voltage and reliability scaling adjusts voltage and frequency explicitly for reliability margin management, deliberately trading peak performance for voltage headroom when aging sensors or temperature monitors indicate reduced remaining margin.</li><li><strong>Automotive Scaling Must Extend Margin Across a Much Longer Mission Life: Unlike consumer voltage scaling optimizing only for a typical several-year device lifetime, automotive scaling must actively manage and extend reliability margin across the vehicle's much longer fifteen-to-twenty-year mission life.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{operating}}(t) = V_{\text{nominal}} + \Delta V_{\text{margin}}(\text{AgingState}(t))$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive ADAS and Central-Compute Logic Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in adas and central-compute logic.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Hardware BIST Frequency</span><span class="ctrl-val" id="autoadascompute_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoadascompute_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoadascompute_l6_c1_val').innerText = this.value + ' %'; updateLab_autoadascompute_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoadascompute_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoadascompute_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoadascompute_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autoadascompute_6();">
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
                <div class="ro-label">Single-Point Fault Metric (%)</div>
                <div class="ro-val" id="autoadascompute_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoadascompute_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoadascompute_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify ISO 26262 ASIL D Redundancy in High-Performance Compute?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l6_q1', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l6_q1', 1)">B) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l6_q1', 2)">C) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l6_q1', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoadascompute_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Online Latent Fault Metric (LFM) Hardware BIST?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l6_q2', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l6_q2', 1)">B) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l6_q2', 2)">C) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l6_q2', 3)">D) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoadascompute_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Automotive Dynamic Voltage and Reliability Scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l6_q3', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l6_q3', 1)">B) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l6_q3', 2)">C) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l6_q3', 3)">D) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: ADAS and Central-Compute Logic AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of ADAS and Central-Compute Logic at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoadas96_name" placeholder="Enter your full name">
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
                <h3>Level 4/Level 5 Autonomous Driving Central Compute Supercomputers</h3>
                <p>A Level 4 or Level 5 autonomous driving central compute supercomputer integrates every architectural element established throughout this masterclass, heterogeneous NPU and CPU/GPU compute, chiplet-based advanced packaging, liquid cooling, ASIL D redundancy, and reliability-aware dynamic voltage scaling, into a single vehicle-deployed system delivering datacenter-class compute capacity within automotive packaging, power, and safety constraints no datacenter system ever had to satisfy simultaneously.</p>
                <p>This integration's genuine technical achievement lies specifically in satisfying every one of these constraints at once rather than in any single constraint individually, since a system optimized purely for compute capacity without automotive safety integrity, or optimized purely for safety without adequate compute capacity, both fail to actually deliver a viable Level 4 or Level 5 autonomous driving central compute solution.</p>
                <ul>
                    <li><strong>Central Compute Supercomputers Integrate Every Element From This Masterclass: Level 4/5 central compute supercomputers integrate heterogeneous compute, chiplet packaging, liquid cooling, ASIL D redundancy, and reliability-aware scaling into one vehicle-deployed system delivering datacenter-class capacity within automotive constraints no datacenter system faced simultaneously.</li><li><strong>The Achievement Is Satisfying Every Constraint Simultaneously, Not Individually: The genuine technical achievement lies in satisfying every constraint at once, since a system optimized purely for compute without safety integrity, or purely for safety without adequate compute, both fail to deliver a viable autonomous driving solution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ViableSystem} \iff \text{Compute} \ge \text{Required} \wedge \text{ASIL D met} \wedge \text{Thermal/Power within budget}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Photonic Interconnects for Terabit Auto Backbones</h3>
                <p>Photonic, light-based rather than electrical, interconnects for an autonomous vehicle's terabit-scale data backbone eliminate the electrical interconnect's own resistive loss and electromagnetic interference susceptibility, a genuine physical advantage for the extremely high aggregate sensor and inter-domain-controller bandwidth a Level 4 or Level 5 system's full sensor suite and central compute integration established throughout this masterclass level actually requires.</p>
                <p>Automotive photonic interconnect adoption remains constrained by the genuinely higher component cost and the automotive-specific qualification burden of proving optical component reliability across the vehicle's full vibration and temperature cycling range, a qualification challenge distinct from and currently less mature than the automotive electrical interconnect qualification history this masterclass level's earlier modules already established.</p>
                <ul>
                    <li><strong>Photonic Interconnects Eliminate Electrical Loss and EMI Susceptibility: Photonic, light-based interconnects eliminate electrical interconnect's resistive loss and electromagnetic interference susceptibility, a genuine advantage for the extremely high aggregate bandwidth a full Level 4/5 sensor suite and central compute integration requires.</li><li><strong>Cost and Qualification Maturity Currently Constrain Automotive Adoption: Automotive photonic interconnect adoption remains constrained by higher component cost and the qualification burden of proving optical reliability across vibration and temperature cycling, a challenge less mature than the established automotive electrical interconnect qualification history.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BW}_{\text{photonic}} \gg \text{BW}_{\text{electrical}} \;\text{at equivalent power, but cost}_{\text{photonic}} \gt \text{cost}_{\text{electrical}} \text{ today}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>ADAS Compute Distinguished Fellow Honors</h3>
                <p>Recognition of distinguished technical leadership in automotive ADAS compute reflects sustained contribution across the full breadth of disciplines this masterclass level has covered, compute architecture, advanced packaging, functional safety, thermal and power delivery engineering, since no single narrow specialization alone produces the integrated systems-level understanding Level 4 and Level 5 autonomous driving central compute actually demands.</p>
                <p>This closing-level recognition exists specifically because the field's hardest unsolved problems genuinely sit at the intersection of these disciplines rather than within any single one, meaning the most valuable technical contributions, and the engineers recognized for distinguished fellow honors, are specifically those who have demonstrated the cross-disciplinary synthesis this entire masterclass has been building toward across every prior level.</p>
                <ul>
                    <li><strong>Distinguished Recognition Reflects Breadth Across Every Discipline Covered: Recognition of technical leadership in ADAS compute reflects sustained contribution across compute architecture, packaging, functional safety, and thermal/power engineering, since no single narrow specialization produces the integrated understanding Level 4/5 compute demands.</li><li><strong>The Hardest Problems Sit at the Intersection, Not Within One Discipline: This recognition exists because the field's hardest unsolved problems sit at the intersection of these disciplines, meaning the most valuable contributions are from engineers demonstrating the cross-disciplinary synthesis this masterclass has built toward.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DistinguishedContribution} = f(\text{Compute}, \text{Packaging}, \text{Safety}, \text{Thermal/Power}) \;\text{(intersection, not any single term)}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive ADAS and Central-Compute Logic Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in adas and central-compute logic.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>NPU Compute Engines</span><span class="ctrl-val" id="autoadascompute_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoadascompute_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoadascompute_l7_c1_val').innerText = this.value + ' %'; updateLab_autoadascompute_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoadascompute_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoadascompute_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoadascompute_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autoadascompute_7();">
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
                <div class="ro-label">Total Autonomous Compute (PFLOPS)</div>
                <div class="ro-val" id="autoadascompute_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoadascompute_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoadascompute_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Level 4/Level 5 Autonomous Driving Central Compute Supercomputers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l7_q1', 0)">A) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in level 4/level 5 autonomous driving central compute supercomputers</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l7_q1', 1)">B) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l7_q1', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l7_q1', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoadascompute_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Photonic Interconnects for Terabit Auto Backbones beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l7_q2', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l7_q2', 1)">B) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in photonic interconnects for terabit auto backbones</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l7_q2', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l7_q2', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoadascompute_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize ADAS Compute Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l7_q3', 0)">A) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in adas compute distinguished fellow honors</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l7_q3', 1)">B) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l7_q3', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('autoadascompute_l7_q3', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-autoadascompute_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: ADAS and Central-Compute Logic Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of ADAS and Central-Compute Logic at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoadas97_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Autonomous Compute Logic</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-ADAS-902-L1-00000000-VERIFIED</div>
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
    "autoadascompute_l1_q1": {
        "correct": 3,
        "exp": "ADAS Perception & Compute Workloads is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for ADAS and Central-Compute Logic."
    },
    "autoadascompute_l1_q2": {
        "correct": 2,
        "exp": "Central Compute vs Distributed ECUs is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for ADAS and Central-Compute Logic."
    },
    "autoadascompute_l1_q3": {
        "correct": 3,
        "exp": "Autonomous Driving System Topology is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for ADAS and Central-Compute Logic."
    },
    "autoadascompute_l2_q1": {
        "correct": 2,
        "exp": "Executing Neural Processing Units (NPU) & Transformer Accelerators requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoadascompute_l2_q2": {
        "correct": 1,
        "exp": "Executing Heterogeneous CPU/GPU Zonal Compute Engines requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoadascompute_l2_q3": {
        "correct": 2,
        "exp": "Executing Automotive PCIe & Ethernet Multi-Gigabit Fabrics requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autoadascompute_l3_q1": {
        "correct": 3,
        "exp": "By controlling the thin fin from three sides, the gate shields the channel from drain electrostatic lines of force, preventing subthreshold leakage and enabling aggressive scaling."
    },
    "autoadascompute_l3_q2": {
        "correct": 1,
        "exp": "Black's law models electromigration: high current density (electron wind) transfers momentum to metal atoms, driving grain boundary diffusion and void formation, accelerated exponentially by temperature."
    },
    "autoadascompute_l3_q3": {
        "correct": 0,
        "exp": "Materials science in Extreme Temperature Leakage & Thermal Runaway is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autoadascompute_l4_q1": {
        "correct": 2,
        "exp": "Quantitative modeling of Thermal Dissipation & Liquid-Cooled Autonomous Compute relies on rigorous device physics described by the governing relationship $\\Delta V_{\\text{droop}} = L_{\\text{eff}} \\frac{di}{dt} + I R_{\\text{pdn}}$."
    },
    "autoadascompute_l4_q2": {
        "correct": 2,
        "exp": "Quantitative modeling of Voltage Droop & On-Die Fast Transient Decoupling relies on rigorous device physics described by the governing relationship $\\Delta V_{\\text{droop}} = L_{\\text{eff}} \\frac{di}{dt} + I R_{\\text{pdn}}$."
    },
    "autoadascompute_l4_q3": {
        "correct": 0,
        "exp": "Quantitative modeling of Power Distribution Networks (PDN) Impedance Optimization relies on rigorous device physics described by the governing relationship $\\Delta V_{\\text{droop}} = L_{\\text{eff}} \\frac{di}{dt} + I R_{\\text{pdn}}$."
    },
    "autoadascompute_l5_q1": {
        "correct": 2,
        "exp": "High-volume fab integration of Automotive Chiplets & 2.5D/3D Advanced Packaging requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoadascompute_l5_q2": {
        "correct": 1,
        "exp": "High-volume fab integration of Die-to-Die UCIe Interconnects with Automotive Latency requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoadascompute_l5_q3": {
        "correct": 3,
        "exp": "High-volume fab integration of Thermal Stress in Large Die (>600 mm\u00b2) Packaging requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autoadascompute_l6_q1": {
        "correct": 2,
        "exp": "Leading fabs qualify ISO 26262 ASIL D Redundancy in High-Performance Compute using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoadascompute_l6_q2": {
        "correct": 3,
        "exp": "Leading fabs qualify Online Latent Fault Metric (LFM) Hardware BIST using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoadascompute_l6_q3": {
        "correct": 3,
        "exp": "Leading fabs qualify Automotive Dynamic Voltage and Reliability Scaling using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autoadascompute_l7_q1": {
        "correct": 0,
        "exp": "Fellow-tier innovations in Level 4/Level 5 Autonomous Driving Central Compute Supercomputers push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoadascompute_l7_q2": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Photonic Interconnects for Terabit Auto Backbones push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autoadascompute_l7_q3": {
        "correct": 0,
        "exp": "Fellow-tier innovations in ADAS Compute Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "ADAS and Central-Compute Logic Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of ADAS and Central-Compute Logic at Level 1."
    },
    "2": {
        "title": "ADAS and Central-Compute Logic Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of ADAS and Central-Compute Logic at Level 2."
    },
    "3": {
        "title": "ADAS and Central-Compute Logic Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of ADAS and Central-Compute Logic at Level 3."
    },
    "4": {
        "title": "ADAS and Central-Compute Logic Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of ADAS and Central-Compute Logic at Level 4."
    },
    "5": {
        "title": "ADAS and Central-Compute Logic Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of ADAS and Central-Compute Logic at Level 5."
    },
    "6": {
        "title": "ADAS and Central-Compute Logic AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of ADAS and Central-Compute Logic at Level 6."
    },
    "7": {
        "title": "ADAS and Central-Compute Logic Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of ADAS and Central-Compute Logic at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautoadas9' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-ADAS-902-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autoadascompute_1() {

                    var c1 = parseFloat(document.getElementById('autoadascompute_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autoadascompute_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoadascompute_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autoadascompute_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoadascompute_2() {

                    var c1 = parseFloat(document.getElementById('autoadascompute_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autoadascompute_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoadascompute_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autoadascompute_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoadascompute_3() {

                    var c1 = parseFloat(document.getElementById('autoadascompute_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autoadascompute_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoadascompute_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autoadascompute_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoadascompute_4() {

                    var c1 = parseFloat(document.getElementById('autoadascompute_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autoadascompute_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoadascompute_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autoadascompute_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoadascompute_5() {

                    var c1 = parseFloat(document.getElementById('autoadascompute_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autoadascompute_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoadascompute_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autoadascompute_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoadascompute_6() {

                    var c1 = parseFloat(document.getElementById('autoadascompute_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autoadascompute_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoadascompute_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autoadascompute_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoadascompute_7() {

                    var c1 = parseFloat(document.getElementById('autoadascompute_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autoadascompute_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoadascompute_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autoadascompute_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autoadascompute_1();
    updateLab_autoadascompute_2();
    updateLab_autoadascompute_3();
    updateLab_autoadascompute_4();
    updateLab_autoadascompute_5();
    updateLab_autoadascompute_6();
    updateLab_autoadascompute_7();
    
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
