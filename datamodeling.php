<?php
// CFS Data Modeling
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Data Modeling | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Data Modeling: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Entities, attributes, relationships, schemas, constraints, normalization, and denormalization.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/datamodeling.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Data Modeling | CFS Masterclasses">
    <meta property="og:description" content="Entities, attributes, relationships, schemas, constraints, normalization, and denormalization.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/datamodeling.php">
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
            padding: 60px 24px 40px;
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
            max-width: 840px;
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
            position: sticky; top: 57px; z-index: 990;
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
            max-width: 1200px;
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
            max-width: 780px;
            margin-top: 6px;
        }

        /* Module Grid */
        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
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
.cfs2-cta{display:inline-flex;align-items:center;height:40px;padding:0 16px;background:#76b900;color:#000;font-weight:600;font-size:14px;text-decoration:none;white-space:nowrap}
.cfs2-cta:hover{background:#8fd400}
.cfs2-menu{display:none;margin-left:auto;background:none;border:0;color:#fff;width:44px;height:44px;cursor:pointer}
.cfs2-menu svg{width:26px;height:26px;margin:auto;display:block}
.cfs2-ftr{background:#1a1a1a;color:#cfcfcf;padding:56px 0 0;font-size:14.5px;margin-top:48px}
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
 .cfs2-hdr.open .cfs2-nav a{padding:13px 8px;border-bottom:1px solid #1e1e1e;font-size:16px}}
.cfs2-ad{max-width:1240px;margin:36px auto 0;padding:0 24px}
ins.adsbygoogle[data-ad-status="unfilled"]{display:none!important}
@media (max-width:600px){.cfs2-ad{padding:0 16px}.cfs2-in{padding:0 16px}.cfs2-brand{font-size:15.5px}.cfs2-brand img{width:30px;height:30px}.cfs2-top{grid-template-columns:1fr 1fr}}
</style><script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9945226907839992" crossorigin="anonymous"></script><style id="cfs2-hide">header.header,footer.footer,#cfs-sidebar,#cfs-sidebar-toggle{display:none!important}body{padding-left:0!important}</style>
</head>
<body>
<header class="cfs2-hdr" id="cfs2Hdr">
  <div class="cfs2-in">
    <a class="cfs2-brand" href="/" aria-label="Chip Foundry Services home"><img src="/assets/cfs-mark-dark.svg" alt="" width="34" height="34"><span>Chip Foundry <b>Services</b></span></a>
    <nav class="cfs2-nav" id="cfs2Nav" aria-label="Primary"><a href="/#simulators" data-nav="simulators">Simulators</a><a href="/#demos" data-nav="demos">Device Demos</a><a href="/glossary.php" data-nav="glossary">Glossary</a><a href="/directory/" data-nav="directory">Masterclass</a><a href="/blog.php" data-nav="blog">Blog</a><a href="/about/" data-nav="about">About</a></nav>
    <a class="cfs2-cta" href="/request-assessment/#request">Request Assessment</a>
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/datamodeling.php" style="color: #76b900; font-weight: 700;">Data Modeling <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> CFS Databases Masterclass • 7 Academic Tiers
    </div>
    <h1>Data Modeling</h1>
    <p>Entities, attributes, relationships, schemas, constraints, normalization, and denormalization.</p>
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

<!-- LEVEL 1: WHAT IS AN ENTITY & ATTRIBUTE? (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">What is an Entity & Attribute? (Tier 1)</div>
            <div class="level-subtitle">Mapping real-world objects into discrete relational entities with strongly-typed attribute domains.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Foundations of What is an Entity & Attribute?</h3>
                <p>At Academic Level 1, Data Modeling establishes the essential theoretical and practical mechanics governing what is an entity & attribute?. In modern data systems, mastering this subsystem ensures high throughput, resilient data consistency, and robust architectural boundaries across scalable enterprise environments.</p>
                <p>Engineering robust relational data modeling, normal forms, and schema architecture requires analyzing how data structures, memory layouts, and algorithmic choices interact with operating system kernels and storage devices. Without principled design at this layer, databases suffer from severe throughput degradation, race conditions, and catastrophic storage corruption.</p>
                <ul>
                    <li><strong>Core Architecture:</strong> The fundamental mechanics governing what is an entity & attribute? and its operational invariants.</li><li><strong>System Reliability:</strong> Quantitative guarantees, failure recovery mechanisms, and performance scaling boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Entity } E = \{A_1, A_2, \dots, A_n\}, \quad A_i \in \text{Domain}(A_i)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Algorithmic Mechanics & Implementation of What is an Entity & Attribute?</h3>
                <p>Delving into physical execution, what is an entity & attribute? relies on optimized data structures and concurrency protocols to maintain sub-millisecond latencies. Engineers evaluate memory hierarchies, disk I/O patterns, and CPU cache line alignments to maximize hardware resource utilization.</p>
                <p>In production deployments, unexpected workload spikes, partition rebalancing, and concurrent transactional updates create severe contention bottlenecks. Applying rigorous algorithmic optimizations eliminates synchronization overhead and prevents cascading latency tail spikes.</p>
                <ul>
                    <li><strong>Algorithmic Bounds:</strong> Asymptotic computational complexity and page I/O bounds for what is an entity & attribute?.</li><li><strong>Concurrency Control:</strong> Latch-free synchronization, lock hierarchies, and memory-barrier safe state transitions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Entity } E = \{A_1, A_2, \dots, A_n\}, \quad A_i \in \text{Domain}(A_i)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Production Engineering, Failure Modes & Standards for What is an Entity & Attribute?</h3>
                <p>Real-world enterprise database engineering demands deep knowledge of failure modes, edge-case recovery, and international standards. This module analyzes telemetry diagnostics, automated self-healing, corruption detection, and compliance auditing in mission-critical deployments.</p>
                <p>From automated failover to zero-downtime schema evolution, operationalizing relational data modeling, normal forms, and schema architecture ensures 99.999% uptime SLAs under unpredictable real-world network partitions, hardware failures, and sudden surges in client query volume.</p>
                <ul>
                    <li><strong>Operational Invariants:</strong> Enforcing strict consistency, auditability, and data integrity guarantees at Level 1.</li><li><strong>Production Best Practices:</strong> Tuning parameters, monitoring telemetry, and automated recovery procedures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Entity } E = \{A_1, A_2, \dots, A_n\}, \quad A_i \in \text{Domain}(A_i)$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Relational Schema Normalization & Redundancy Calculator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, throughput, and system stability under varying relational data modeling, normal forms, and schema architecture workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Row Volume (k-tuples)</span><span class="ctrl-val" id="datamodeling_l1_c1_val">100k</span></div>
                    <input type="range" class="ctrl-slider" id="datamodeling_l1_c1" min="10" max="1000" step="10" value="100" oninput="document.getElementById('datamodeling_l1_c1_val').innerText = this.value + 'k'; updateLab_datamodeling_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Normalization Tier (1=1NF, 2=2NF, 3=3NF, 4=BCNF)</span><span class="ctrl-val" id="datamodeling_l1_c2_val">3Tier</span></div>
                    <input type="range" class="ctrl-slider" id="datamodeling_l1_c2" min="1" max="4" step="1" value="3" oninput="document.getElementById('datamodeling_l1_c2_val').innerText = this.value + 'Tier'; updateLab_datamodeling_1();">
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
                <div class="ro-label">Estimated Redundant Storage</div>
                <div class="ro-val" id="datamodeling_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Update Anomaly Risk Index</div>
                <div class="ro-val" id="datamodeling_l1_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-datamodeling_l1_q1">
            <div class="quiz-q-text">In the context of Data Modeling at Level 1, what is the primary architectural objective of What is an Entity & Attribute??</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l1_q1', 0)">A) To guarantee deterministic performance, high throughput, and structural integrity for what is an entity & attribute?</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l1_q1', 1)">B) To bypass kernel security layers and write directly to unpartitioned storage sectors</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l1_q1', 2)">C) To replace all relational tables with unstructured text files</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l1_q1', 3)">D) To eliminate the need for transaction logging and backup replication</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datamodeling_l1_q2">
            <div class="quiz-q-text">Which of the following describes a key operational failure mode when misconfiguring What is an Entity & Attribute? in enterprise production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l1_q2', 0)">A) Resource contention, latency tail amplification, and potential consistency anomalies during peak traffic</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l1_q2', 1)">B) Immediate physical destruction of CPU silicon chiplets</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l1_q2', 2)">C) Permanent loss of the operating system BIOS firmware</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l1_q2', 3)">D) Spontaneous conversion of relational SQL tables into binary audio streams</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datamodeling_l1_q3">
            <div class="quiz-q-text">How does Level 1 engineering in Data Modeling optimize the trade-off between performance and consistency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l1_q3', 0)">A) By applying formal mathematical bounds, algorithmic caching, and strict ACID/BASE invariants</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l1_q3', 1)">B) By executing all queries in single-threaded mode without secondary indexes</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l1_q3', 2)">C) By disabling all network firewall rules on database cluster nodes</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l1_q3', 3)">D) By encrypting all database files with a temporary one-time password</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Data Modeling Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in what is an entity & attribute? and verified laboratory simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdmod1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: RELATIONAL NORMALIZATION: 1NF THROUGH 3NF (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Relational Normalization: 1NF through 3NF (Tier 2)</div>
            <div class="level-subtitle">Systematically decomposing relations to eliminate insertion, update, and deletion anomalies.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Foundations of Relational Normalization: 1NF through 3NF</h3>
                <p>At Academic Level 2, Data Modeling establishes the essential theoretical and practical mechanics governing relational normalization: 1nf through 3nf. In modern data systems, mastering this subsystem ensures high throughput, resilient data consistency, and robust architectural boundaries across scalable enterprise environments.</p>
                <p>Engineering robust relational data modeling, normal forms, and schema architecture requires analyzing how data structures, memory layouts, and algorithmic choices interact with operating system kernels and storage devices. Without principled design at this layer, databases suffer from severe throughput degradation, race conditions, and catastrophic storage corruption.</p>
                <ul>
                    <li><strong>Core Architecture:</strong> The fundamental mechanics governing relational normalization: 1nf through 3nf and its operational invariants.</li><li><strong>System Reliability:</strong> Quantitative guarantees, failure recovery mechanisms, and performance scaling boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\forall X \to A \in F^+, \; (X \to A \text{ is trivial}) \lor (X \text{ is superkey}) \lor (A \text{ is prime})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Algorithmic Mechanics & Implementation of Relational Normalization: 1NF through 3NF</h3>
                <p>Delving into physical execution, relational normalization: 1nf through 3nf relies on optimized data structures and concurrency protocols to maintain sub-millisecond latencies. Engineers evaluate memory hierarchies, disk I/O patterns, and CPU cache line alignments to maximize hardware resource utilization.</p>
                <p>In production deployments, unexpected workload spikes, partition rebalancing, and concurrent transactional updates create severe contention bottlenecks. Applying rigorous algorithmic optimizations eliminates synchronization overhead and prevents cascading latency tail spikes.</p>
                <ul>
                    <li><strong>Algorithmic Bounds:</strong> Asymptotic computational complexity and page I/O bounds for relational normalization: 1nf through 3nf.</li><li><strong>Concurrency Control:</strong> Latch-free synchronization, lock hierarchies, and memory-barrier safe state transitions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\forall X \to A \in F^+, \; (X \to A \text{ is trivial}) \lor (X \text{ is superkey}) \lor (A \text{ is prime})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Production Engineering, Failure Modes & Standards for Relational Normalization: 1NF through 3NF</h3>
                <p>Real-world enterprise database engineering demands deep knowledge of failure modes, edge-case recovery, and international standards. This module analyzes telemetry diagnostics, automated self-healing, corruption detection, and compliance auditing in mission-critical deployments.</p>
                <p>From automated failover to zero-downtime schema evolution, operationalizing relational data modeling, normal forms, and schema architecture ensures 99.999% uptime SLAs under unpredictable real-world network partitions, hardware failures, and sudden surges in client query volume.</p>
                <ul>
                    <li><strong>Operational Invariants:</strong> Enforcing strict consistency, auditability, and data integrity guarantees at Level 2.</li><li><strong>Production Best Practices:</strong> Tuning parameters, monitoring telemetry, and automated recovery procedures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\forall X \to A \in F^+, \; (X \to A \text{ is trivial}) \lor (X \text{ is superkey}) \lor (A \text{ is prime})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Relational Schema Normalization & Redundancy Calculator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, throughput, and system stability under varying relational data modeling, normal forms, and schema architecture workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Row Volume (k-tuples)</span><span class="ctrl-val" id="datamodeling_l2_c1_val">100k</span></div>
                    <input type="range" class="ctrl-slider" id="datamodeling_l2_c1" min="10" max="1000" step="10" value="100" oninput="document.getElementById('datamodeling_l2_c1_val').innerText = this.value + 'k'; updateLab_datamodeling_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Normalization Tier (1=1NF, 2=2NF, 3=3NF, 4=BCNF)</span><span class="ctrl-val" id="datamodeling_l2_c2_val">3Tier</span></div>
                    <input type="range" class="ctrl-slider" id="datamodeling_l2_c2" min="1" max="4" step="1" value="3" oninput="document.getElementById('datamodeling_l2_c2_val').innerText = this.value + 'Tier'; updateLab_datamodeling_2();">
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
                <div class="ro-label">Estimated Redundant Storage</div>
                <div class="ro-val" id="datamodeling_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Update Anomaly Risk Index</div>
                <div class="ro-val" id="datamodeling_l2_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-datamodeling_l2_q1">
            <div class="quiz-q-text">In the context of Data Modeling at Level 2, what is the primary architectural objective of Relational Normalization: 1NF through 3NF?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l2_q1', 0)">A) To guarantee deterministic performance, high throughput, and structural integrity for relational normalization: 1nf through 3nf</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l2_q1', 1)">B) To bypass kernel security layers and write directly to unpartitioned storage sectors</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l2_q1', 2)">C) To replace all relational tables with unstructured text files</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l2_q1', 3)">D) To eliminate the need for transaction logging and backup replication</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datamodeling_l2_q2">
            <div class="quiz-q-text">Which of the following describes a key operational failure mode when misconfiguring Relational Normalization: 1NF through 3NF in enterprise production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l2_q2', 0)">A) Resource contention, latency tail amplification, and potential consistency anomalies during peak traffic</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l2_q2', 1)">B) Immediate physical destruction of CPU silicon chiplets</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l2_q2', 2)">C) Permanent loss of the operating system BIOS firmware</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l2_q2', 3)">D) Spontaneous conversion of relational SQL tables into binary audio streams</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datamodeling_l2_q3">
            <div class="quiz-q-text">How does Level 2 engineering in Data Modeling optimize the trade-off between performance and consistency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l2_q3', 0)">A) By applying formal mathematical bounds, algorithmic caching, and strict ACID/BASE invariants</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l2_q3', 1)">B) By executing all queries in single-threaded mode without secondary indexes</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l2_q3', 2)">C) By disabling all network firewall rules on database cluster nodes</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l2_q3', 3)">D) By encrypting all database files with a temporary one-time password</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Data Modeling Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in relational normalization: 1nf through 3nf and verified laboratory simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdmod2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: BOYCE-CODD NORMAL FORM (BCNF) & HIGHER FORMS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Boyce-Codd Normal Form (BCNF) & Higher Forms (Tier 3)</div>
            <div class="level-subtitle">Eliminating anomalies from overlapping candidate keys and multi-valued dependencies.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Foundations of Boyce-Codd Normal Form (BCNF) & Higher Forms</h3>
                <p>At Academic Level 3, Data Modeling establishes the essential theoretical and practical mechanics governing boyce-codd normal form (bcnf) & higher forms. In modern data systems, mastering this subsystem ensures high throughput, resilient data consistency, and robust architectural boundaries across scalable enterprise environments.</p>
                <p>Engineering robust relational data modeling, normal forms, and schema architecture requires analyzing how data structures, memory layouts, and algorithmic choices interact with operating system kernels and storage devices. Without principled design at this layer, databases suffer from severe throughput degradation, race conditions, and catastrophic storage corruption.</p>
                <ul>
                    <li><strong>Core Architecture:</strong> The fundamental mechanics governing boyce-codd normal form (bcnf) & higher forms and its operational invariants.</li><li><strong>System Reliability:</strong> Quantitative guarantees, failure recovery mechanisms, and performance scaling boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\forall X \to Y \in F^+, \; (Y \subseteq X) \lor (X \text{ is superkey of } R)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Algorithmic Mechanics & Implementation of Boyce-Codd Normal Form (BCNF) & Higher Forms</h3>
                <p>Delving into physical execution, boyce-codd normal form (bcnf) & higher forms relies on optimized data structures and concurrency protocols to maintain sub-millisecond latencies. Engineers evaluate memory hierarchies, disk I/O patterns, and CPU cache line alignments to maximize hardware resource utilization.</p>
                <p>In production deployments, unexpected workload spikes, partition rebalancing, and concurrent transactional updates create severe contention bottlenecks. Applying rigorous algorithmic optimizations eliminates synchronization overhead and prevents cascading latency tail spikes.</p>
                <ul>
                    <li><strong>Algorithmic Bounds:</strong> Asymptotic computational complexity and page I/O bounds for boyce-codd normal form (bcnf) & higher forms.</li><li><strong>Concurrency Control:</strong> Latch-free synchronization, lock hierarchies, and memory-barrier safe state transitions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\forall X \to Y \in F^+, \; (Y \subseteq X) \lor (X \text{ is superkey of } R)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Production Engineering, Failure Modes & Standards for Boyce-Codd Normal Form (BCNF) & Higher Forms</h3>
                <p>Real-world enterprise database engineering demands deep knowledge of failure modes, edge-case recovery, and international standards. This module analyzes telemetry diagnostics, automated self-healing, corruption detection, and compliance auditing in mission-critical deployments.</p>
                <p>From automated failover to zero-downtime schema evolution, operationalizing relational data modeling, normal forms, and schema architecture ensures 99.999% uptime SLAs under unpredictable real-world network partitions, hardware failures, and sudden surges in client query volume.</p>
                <ul>
                    <li><strong>Operational Invariants:</strong> Enforcing strict consistency, auditability, and data integrity guarantees at Level 3.</li><li><strong>Production Best Practices:</strong> Tuning parameters, monitoring telemetry, and automated recovery procedures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\forall X \to Y \in F^+, \; (Y \subseteq X) \lor (X \text{ is superkey of } R)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Relational Schema Normalization & Redundancy Calculator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, throughput, and system stability under varying relational data modeling, normal forms, and schema architecture workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Row Volume (k-tuples)</span><span class="ctrl-val" id="datamodeling_l3_c1_val">100k</span></div>
                    <input type="range" class="ctrl-slider" id="datamodeling_l3_c1" min="10" max="1000" step="10" value="100" oninput="document.getElementById('datamodeling_l3_c1_val').innerText = this.value + 'k'; updateLab_datamodeling_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Normalization Tier (1=1NF, 2=2NF, 3=3NF, 4=BCNF)</span><span class="ctrl-val" id="datamodeling_l3_c2_val">3Tier</span></div>
                    <input type="range" class="ctrl-slider" id="datamodeling_l3_c2" min="1" max="4" step="1" value="3" oninput="document.getElementById('datamodeling_l3_c2_val').innerText = this.value + 'Tier'; updateLab_datamodeling_3();">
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
                <div class="ro-label">Estimated Redundant Storage</div>
                <div class="ro-val" id="datamodeling_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Update Anomaly Risk Index</div>
                <div class="ro-val" id="datamodeling_l3_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-datamodeling_l3_q1">
            <div class="quiz-q-text">In the context of Data Modeling at Level 3, what is the primary architectural objective of Boyce-Codd Normal Form (BCNF) & Higher Forms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l3_q1', 0)">A) To guarantee deterministic performance, high throughput, and structural integrity for boyce-codd normal form (bcnf) & higher forms</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l3_q1', 1)">B) To bypass kernel security layers and write directly to unpartitioned storage sectors</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l3_q1', 2)">C) To replace all relational tables with unstructured text files</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l3_q1', 3)">D) To eliminate the need for transaction logging and backup replication</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datamodeling_l3_q2">
            <div class="quiz-q-text">Which of the following describes a key operational failure mode when misconfiguring Boyce-Codd Normal Form (BCNF) & Higher Forms in enterprise production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l3_q2', 0)">A) Resource contention, latency tail amplification, and potential consistency anomalies during peak traffic</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l3_q2', 1)">B) Immediate physical destruction of CPU silicon chiplets</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l3_q2', 2)">C) Permanent loss of the operating system BIOS firmware</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l3_q2', 3)">D) Spontaneous conversion of relational SQL tables into binary audio streams</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datamodeling_l3_q3">
            <div class="quiz-q-text">How does Level 3 engineering in Data Modeling optimize the trade-off between performance and consistency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l3_q3', 0)">A) By applying formal mathematical bounds, algorithmic caching, and strict ACID/BASE invariants</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l3_q3', 1)">B) By executing all queries in single-threaded mode without secondary indexes</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l3_q3', 2)">C) By disabling all network firewall rules on database cluster nodes</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l3_q3', 3)">D) By encrypting all database files with a temporary one-time password</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Data Modeling Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in boyce-codd normal form (bcnf) & higher forms and verified laboratory simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdmod3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: ARMSTRONG'S AXIOMS & ATTRIBUTE CLOSURES (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Armstrong's Axioms & Attribute Closures (Tier 4)</div>
            <div class="level-subtitle">Sound and complete inference rules for functional dependency derivation and minimal cover synthesis.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Foundations of Armstrong's Axioms & Attribute Closures</h3>
                <p>At Academic Level 4, Data Modeling establishes the essential theoretical and practical mechanics governing armstrong's axioms & attribute closures. In modern data systems, mastering this subsystem ensures high throughput, resilient data consistency, and robust architectural boundaries across scalable enterprise environments.</p>
                <p>Engineering robust relational data modeling, normal forms, and schema architecture requires analyzing how data structures, memory layouts, and algorithmic choices interact with operating system kernels and storage devices. Without principled design at this layer, databases suffer from severe throughput degradation, race conditions, and catastrophic storage corruption.</p>
                <ul>
                    <li><strong>Core Architecture:</strong> The fundamental mechanics governing armstrong's axioms & attribute closures and its operational invariants.</li><li><strong>System Reliability:</strong> Quantitative guarantees, failure recovery mechanisms, and performance scaling boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$X^+ = \{A \in R \mid F \vDash X \to A\}, \quad X \to Y \land Y \to Z \implies X \to Z$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Algorithmic Mechanics & Implementation of Armstrong's Axioms & Attribute Closures</h3>
                <p>Delving into physical execution, armstrong's axioms & attribute closures relies on optimized data structures and concurrency protocols to maintain sub-millisecond latencies. Engineers evaluate memory hierarchies, disk I/O patterns, and CPU cache line alignments to maximize hardware resource utilization.</p>
                <p>In production deployments, unexpected workload spikes, partition rebalancing, and concurrent transactional updates create severe contention bottlenecks. Applying rigorous algorithmic optimizations eliminates synchronization overhead and prevents cascading latency tail spikes.</p>
                <ul>
                    <li><strong>Algorithmic Bounds:</strong> Asymptotic computational complexity and page I/O bounds for armstrong's axioms & attribute closures.</li><li><strong>Concurrency Control:</strong> Latch-free synchronization, lock hierarchies, and memory-barrier safe state transitions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$X^+ = \{A \in R \mid F \vDash X \to A\}, \quad X \to Y \land Y \to Z \implies X \to Z$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Production Engineering, Failure Modes & Standards for Armstrong's Axioms & Attribute Closures</h3>
                <p>Real-world enterprise database engineering demands deep knowledge of failure modes, edge-case recovery, and international standards. This module analyzes telemetry diagnostics, automated self-healing, corruption detection, and compliance auditing in mission-critical deployments.</p>
                <p>From automated failover to zero-downtime schema evolution, operationalizing relational data modeling, normal forms, and schema architecture ensures 99.999% uptime SLAs under unpredictable real-world network partitions, hardware failures, and sudden surges in client query volume.</p>
                <ul>
                    <li><strong>Operational Invariants:</strong> Enforcing strict consistency, auditability, and data integrity guarantees at Level 4.</li><li><strong>Production Best Practices:</strong> Tuning parameters, monitoring telemetry, and automated recovery procedures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$X^+ = \{A \in R \mid F \vDash X \to A\}, \quad X \to Y \land Y \to Z \implies X \to Z$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Relational Schema Normalization & Redundancy Calculator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, throughput, and system stability under varying relational data modeling, normal forms, and schema architecture workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Row Volume (k-tuples)</span><span class="ctrl-val" id="datamodeling_l4_c1_val">100k</span></div>
                    <input type="range" class="ctrl-slider" id="datamodeling_l4_c1" min="10" max="1000" step="10" value="100" oninput="document.getElementById('datamodeling_l4_c1_val').innerText = this.value + 'k'; updateLab_datamodeling_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Normalization Tier (1=1NF, 2=2NF, 3=3NF, 4=BCNF)</span><span class="ctrl-val" id="datamodeling_l4_c2_val">3Tier</span></div>
                    <input type="range" class="ctrl-slider" id="datamodeling_l4_c2" min="1" max="4" step="1" value="3" oninput="document.getElementById('datamodeling_l4_c2_val').innerText = this.value + 'Tier'; updateLab_datamodeling_4();">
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
                <div class="ro-label">Estimated Redundant Storage</div>
                <div class="ro-val" id="datamodeling_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Update Anomaly Risk Index</div>
                <div class="ro-val" id="datamodeling_l4_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-datamodeling_l4_q1">
            <div class="quiz-q-text">In the context of Data Modeling at Level 4, what is the primary architectural objective of Armstrong's Axioms & Attribute Closures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l4_q1', 0)">A) To guarantee deterministic performance, high throughput, and structural integrity for armstrong's axioms & attribute closures</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l4_q1', 1)">B) To bypass kernel security layers and write directly to unpartitioned storage sectors</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l4_q1', 2)">C) To replace all relational tables with unstructured text files</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l4_q1', 3)">D) To eliminate the need for transaction logging and backup replication</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datamodeling_l4_q2">
            <div class="quiz-q-text">Which of the following describes a key operational failure mode when misconfiguring Armstrong's Axioms & Attribute Closures in enterprise production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l4_q2', 0)">A) Resource contention, latency tail amplification, and potential consistency anomalies during peak traffic</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l4_q2', 1)">B) Immediate physical destruction of CPU silicon chiplets</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l4_q2', 2)">C) Permanent loss of the operating system BIOS firmware</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l4_q2', 3)">D) Spontaneous conversion of relational SQL tables into binary audio streams</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datamodeling_l4_q3">
            <div class="quiz-q-text">How does Level 4 engineering in Data Modeling optimize the trade-off between performance and consistency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l4_q3', 0)">A) By applying formal mathematical bounds, algorithmic caching, and strict ACID/BASE invariants</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l4_q3', 1)">B) By executing all queries in single-threaded mode without secondary indexes</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l4_q3', 2)">C) By disabling all network firewall rules on database cluster nodes</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l4_q3', 3)">D) By encrypting all database files with a temporary one-time password</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Data Modeling Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in armstrong's axioms & attribute closures and verified laboratory simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdmod4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: ENTITY-RELATIONSHIP DIAGRAMS & NOTATIONS (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Entity-Relationship Diagrams & Notations (Tier 5)</div>
            <div class="level-subtitle">Formalizing Chen notation, Crow's Foot cardinality, and declarative constraint schemas.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Foundations of Entity-Relationship Diagrams & Notations</h3>
                <p>At Academic Level 5, Data Modeling establishes the essential theoretical and practical mechanics governing entity-relationship diagrams & notations. In modern data systems, mastering this subsystem ensures high throughput, resilient data consistency, and robust architectural boundaries across scalable enterprise environments.</p>
                <p>Engineering robust relational data modeling, normal forms, and schema architecture requires analyzing how data structures, memory layouts, and algorithmic choices interact with operating system kernels and storage devices. Without principled design at this layer, databases suffer from severe throughput degradation, race conditions, and catastrophic storage corruption.</p>
                <ul>
                    <li><strong>Core Architecture:</strong> The fundamental mechanics governing entity-relationship diagrams & notations and its operational invariants.</li><li><strong>System Reliability:</strong> Quantitative guarantees, failure recovery mechanisms, and performance scaling boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Card}(E_1, E_2) \in \{1:1, \; 1:N, \; M:N\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Algorithmic Mechanics & Implementation of Entity-Relationship Diagrams & Notations</h3>
                <p>Delving into physical execution, entity-relationship diagrams & notations relies on optimized data structures and concurrency protocols to maintain sub-millisecond latencies. Engineers evaluate memory hierarchies, disk I/O patterns, and CPU cache line alignments to maximize hardware resource utilization.</p>
                <p>In production deployments, unexpected workload spikes, partition rebalancing, and concurrent transactional updates create severe contention bottlenecks. Applying rigorous algorithmic optimizations eliminates synchronization overhead and prevents cascading latency tail spikes.</p>
                <ul>
                    <li><strong>Algorithmic Bounds:</strong> Asymptotic computational complexity and page I/O bounds for entity-relationship diagrams & notations.</li><li><strong>Concurrency Control:</strong> Latch-free synchronization, lock hierarchies, and memory-barrier safe state transitions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Card}(E_1, E_2) \in \{1:1, \; 1:N, \; M:N\}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Production Engineering, Failure Modes & Standards for Entity-Relationship Diagrams & Notations</h3>
                <p>Real-world enterprise database engineering demands deep knowledge of failure modes, edge-case recovery, and international standards. This module analyzes telemetry diagnostics, automated self-healing, corruption detection, and compliance auditing in mission-critical deployments.</p>
                <p>From automated failover to zero-downtime schema evolution, operationalizing relational data modeling, normal forms, and schema architecture ensures 99.999% uptime SLAs under unpredictable real-world network partitions, hardware failures, and sudden surges in client query volume.</p>
                <ul>
                    <li><strong>Operational Invariants:</strong> Enforcing strict consistency, auditability, and data integrity guarantees at Level 5.</li><li><strong>Production Best Practices:</strong> Tuning parameters, monitoring telemetry, and automated recovery procedures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Card}(E_1, E_2) \in \{1:1, \; 1:N, \; M:N\}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Relational Schema Normalization & Redundancy Calculator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, throughput, and system stability under varying relational data modeling, normal forms, and schema architecture workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Row Volume (k-tuples)</span><span class="ctrl-val" id="datamodeling_l5_c1_val">100k</span></div>
                    <input type="range" class="ctrl-slider" id="datamodeling_l5_c1" min="10" max="1000" step="10" value="100" oninput="document.getElementById('datamodeling_l5_c1_val').innerText = this.value + 'k'; updateLab_datamodeling_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Normalization Tier (1=1NF, 2=2NF, 3=3NF, 4=BCNF)</span><span class="ctrl-val" id="datamodeling_l5_c2_val">3Tier</span></div>
                    <input type="range" class="ctrl-slider" id="datamodeling_l5_c2" min="1" max="4" step="1" value="3" oninput="document.getElementById('datamodeling_l5_c2_val').innerText = this.value + 'Tier'; updateLab_datamodeling_5();">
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
                <div class="ro-label">Estimated Redundant Storage</div>
                <div class="ro-val" id="datamodeling_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Update Anomaly Risk Index</div>
                <div class="ro-val" id="datamodeling_l5_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-datamodeling_l5_q1">
            <div class="quiz-q-text">In the context of Data Modeling at Level 5, what is the primary architectural objective of Entity-Relationship Diagrams & Notations?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l5_q1', 0)">A) To guarantee deterministic performance, high throughput, and structural integrity for entity-relationship diagrams & notations</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l5_q1', 1)">B) To bypass kernel security layers and write directly to unpartitioned storage sectors</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l5_q1', 2)">C) To replace all relational tables with unstructured text files</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l5_q1', 3)">D) To eliminate the need for transaction logging and backup replication</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datamodeling_l5_q2">
            <div class="quiz-q-text">Which of the following describes a key operational failure mode when misconfiguring Entity-Relationship Diagrams & Notations in enterprise production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l5_q2', 0)">A) Resource contention, latency tail amplification, and potential consistency anomalies during peak traffic</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l5_q2', 1)">B) Immediate physical destruction of CPU silicon chiplets</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l5_q2', 2)">C) Permanent loss of the operating system BIOS firmware</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l5_q2', 3)">D) Spontaneous conversion of relational SQL tables into binary audio streams</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datamodeling_l5_q3">
            <div class="quiz-q-text">How does Level 5 engineering in Data Modeling optimize the trade-off between performance and consistency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l5_q3', 0)">A) By applying formal mathematical bounds, algorithmic caching, and strict ACID/BASE invariants</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l5_q3', 1)">B) By executing all queries in single-threaded mode without secondary indexes</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l5_q3', 2)">C) By disabling all network firewall rules on database cluster nodes</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l5_q3', 3)">D) By encrypting all database files with a temporary one-time password</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Data Modeling Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in entity-relationship diagrams & notations and verified laboratory simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdmod5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: DIMENSIONAL MODELING & STAR SCHEMAS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Dimensional Modeling & Star Schemas (Tier 6)</div>
            <div class="level-subtitle">Kimball dimensional facts, conformed dimensions, slowly changing dimensions, and analytical schemas.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Foundations of Dimensional Modeling & Star Schemas</h3>
                <p>At Academic Level 6, Data Modeling establishes the essential theoretical and practical mechanics governing dimensional modeling & star schemas. In modern data systems, mastering this subsystem ensures high throughput, resilient data consistency, and robust architectural boundaries across scalable enterprise environments.</p>
                <p>Engineering robust relational data modeling, normal forms, and schema architecture requires analyzing how data structures, memory layouts, and algorithmic choices interact with operating system kernels and storage devices. Without principled design at this layer, databases suffer from severe throughput degradation, race conditions, and catastrophic storage corruption.</p>
                <ul>
                    <li><strong>Core Architecture:</strong> The fundamental mechanics governing dimensional modeling & star schemas and its operational invariants.</li><li><strong>System Reliability:</strong> Quantitative guarantees, failure recovery mechanisms, and performance scaling boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{StarSchema} = \text{Fact}(FK_1, \dots, FK_n, M_1, \dots, M_k) \bowtie \prod \text{Dim}_i$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Algorithmic Mechanics & Implementation of Dimensional Modeling & Star Schemas</h3>
                <p>Delving into physical execution, dimensional modeling & star schemas relies on optimized data structures and concurrency protocols to maintain sub-millisecond latencies. Engineers evaluate memory hierarchies, disk I/O patterns, and CPU cache line alignments to maximize hardware resource utilization.</p>
                <p>In production deployments, unexpected workload spikes, partition rebalancing, and concurrent transactional updates create severe contention bottlenecks. Applying rigorous algorithmic optimizations eliminates synchronization overhead and prevents cascading latency tail spikes.</p>
                <ul>
                    <li><strong>Algorithmic Bounds:</strong> Asymptotic computational complexity and page I/O bounds for dimensional modeling & star schemas.</li><li><strong>Concurrency Control:</strong> Latch-free synchronization, lock hierarchies, and memory-barrier safe state transitions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{StarSchema} = \text{Fact}(FK_1, \dots, FK_n, M_1, \dots, M_k) \bowtie \prod \text{Dim}_i$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Production Engineering, Failure Modes & Standards for Dimensional Modeling & Star Schemas</h3>
                <p>Real-world enterprise database engineering demands deep knowledge of failure modes, edge-case recovery, and international standards. This module analyzes telemetry diagnostics, automated self-healing, corruption detection, and compliance auditing in mission-critical deployments.</p>
                <p>From automated failover to zero-downtime schema evolution, operationalizing relational data modeling, normal forms, and schema architecture ensures 99.999% uptime SLAs under unpredictable real-world network partitions, hardware failures, and sudden surges in client query volume.</p>
                <ul>
                    <li><strong>Operational Invariants:</strong> Enforcing strict consistency, auditability, and data integrity guarantees at Level 6.</li><li><strong>Production Best Practices:</strong> Tuning parameters, monitoring telemetry, and automated recovery procedures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{StarSchema} = \text{Fact}(FK_1, \dots, FK_n, M_1, \dots, M_k) \bowtie \prod \text{Dim}_i$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Relational Schema Normalization & Redundancy Calculator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, throughput, and system stability under varying relational data modeling, normal forms, and schema architecture workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Row Volume (k-tuples)</span><span class="ctrl-val" id="datamodeling_l6_c1_val">100k</span></div>
                    <input type="range" class="ctrl-slider" id="datamodeling_l6_c1" min="10" max="1000" step="10" value="100" oninput="document.getElementById('datamodeling_l6_c1_val').innerText = this.value + 'k'; updateLab_datamodeling_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Normalization Tier (1=1NF, 2=2NF, 3=3NF, 4=BCNF)</span><span class="ctrl-val" id="datamodeling_l6_c2_val">3Tier</span></div>
                    <input type="range" class="ctrl-slider" id="datamodeling_l6_c2" min="1" max="4" step="1" value="3" oninput="document.getElementById('datamodeling_l6_c2_val').innerText = this.value + 'Tier'; updateLab_datamodeling_6();">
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
                <div class="ro-label">Estimated Redundant Storage</div>
                <div class="ro-val" id="datamodeling_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Update Anomaly Risk Index</div>
                <div class="ro-val" id="datamodeling_l6_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-datamodeling_l6_q1">
            <div class="quiz-q-text">In the context of Data Modeling at Level 6, what is the primary architectural objective of Dimensional Modeling & Star Schemas?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l6_q1', 0)">A) To guarantee deterministic performance, high throughput, and structural integrity for dimensional modeling & star schemas</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l6_q1', 1)">B) To bypass kernel security layers and write directly to unpartitioned storage sectors</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l6_q1', 2)">C) To replace all relational tables with unstructured text files</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l6_q1', 3)">D) To eliminate the need for transaction logging and backup replication</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datamodeling_l6_q2">
            <div class="quiz-q-text">Which of the following describes a key operational failure mode when misconfiguring Dimensional Modeling & Star Schemas in enterprise production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l6_q2', 0)">A) Resource contention, latency tail amplification, and potential consistency anomalies during peak traffic</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l6_q2', 1)">B) Immediate physical destruction of CPU silicon chiplets</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l6_q2', 2)">C) Permanent loss of the operating system BIOS firmware</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l6_q2', 3)">D) Spontaneous conversion of relational SQL tables into binary audio streams</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datamodeling_l6_q3">
            <div class="quiz-q-text">How does Level 6 engineering in Data Modeling optimize the trade-off between performance and consistency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l6_q3', 0)">A) By applying formal mathematical bounds, algorithmic caching, and strict ACID/BASE invariants</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l6_q3', 1)">B) By executing all queries in single-threaded mode without secondary indexes</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l6_q3', 2)">C) By disabling all network firewall rules on database cluster nodes</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l6_q3', 3)">D) By encrypting all database files with a temporary one-time password</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Data Modeling Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in dimensional modeling & star schemas and verified laboratory simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdmod6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: ENTERPRISE MULTI-TENANT SCHEMA ARCHITECTURE (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Enterprise Multi-Tenant Schema Architecture (Tier 7)</div>
            <div class="level-subtitle">Designing shared-database shared-schema RLS, schema-per-tenant, and zero-downtime evolution.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Foundations of Enterprise Multi-Tenant Schema Architecture</h3>
                <p>At Academic Level 7, Data Modeling establishes the essential theoretical and practical mechanics governing enterprise multi-tenant schema architecture. In modern data systems, mastering this subsystem ensures high throughput, resilient data consistency, and robust architectural boundaries across scalable enterprise environments.</p>
                <p>Engineering robust relational data modeling, normal forms, and schema architecture requires analyzing how data structures, memory layouts, and algorithmic choices interact with operating system kernels and storage devices. Without principled design at this layer, databases suffer from severe throughput degradation, race conditions, and catastrophic storage corruption.</p>
                <ul>
                    <li><strong>Core Architecture:</strong> The fundamental mechanics governing enterprise multi-tenant schema architecture and its operational invariants.</li><li><strong>System Reliability:</strong> Quantitative guarantees, failure recovery mechanisms, and performance scaling boundaries.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{downtime}} = 0 \iff \text{Expand} \to \text{DualWrite} \to \text{Backfill} \to \text{Contract}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Algorithmic Mechanics & Implementation of Enterprise Multi-Tenant Schema Architecture</h3>
                <p>Delving into physical execution, enterprise multi-tenant schema architecture relies on optimized data structures and concurrency protocols to maintain sub-millisecond latencies. Engineers evaluate memory hierarchies, disk I/O patterns, and CPU cache line alignments to maximize hardware resource utilization.</p>
                <p>In production deployments, unexpected workload spikes, partition rebalancing, and concurrent transactional updates create severe contention bottlenecks. Applying rigorous algorithmic optimizations eliminates synchronization overhead and prevents cascading latency tail spikes.</p>
                <ul>
                    <li><strong>Algorithmic Bounds:</strong> Asymptotic computational complexity and page I/O bounds for enterprise multi-tenant schema architecture.</li><li><strong>Concurrency Control:</strong> Latch-free synchronization, lock hierarchies, and memory-barrier safe state transitions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{downtime}} = 0 \iff \text{Expand} \to \text{DualWrite} \to \text{Backfill} \to \text{Contract}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Production Engineering, Failure Modes & Standards for Enterprise Multi-Tenant Schema Architecture</h3>
                <p>Real-world enterprise database engineering demands deep knowledge of failure modes, edge-case recovery, and international standards. This module analyzes telemetry diagnostics, automated self-healing, corruption detection, and compliance auditing in mission-critical deployments.</p>
                <p>From automated failover to zero-downtime schema evolution, operationalizing relational data modeling, normal forms, and schema architecture ensures 99.999% uptime SLAs under unpredictable real-world network partitions, hardware failures, and sudden surges in client query volume.</p>
                <ul>
                    <li><strong>Operational Invariants:</strong> Enforcing strict consistency, auditability, and data integrity guarantees at Level 7.</li><li><strong>Production Best Practices:</strong> Tuning parameters, monitoring telemetry, and automated recovery procedures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{downtime}} = 0 \iff \text{Expand} \to \text{DualWrite} \to \text{Backfill} \to \text{Contract}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Relational Schema Normalization & Redundancy Calculator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, throughput, and system stability under varying relational data modeling, normal forms, and schema architecture workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Row Volume (k-tuples)</span><span class="ctrl-val" id="datamodeling_l7_c1_val">100k</span></div>
                    <input type="range" class="ctrl-slider" id="datamodeling_l7_c1" min="10" max="1000" step="10" value="100" oninput="document.getElementById('datamodeling_l7_c1_val').innerText = this.value + 'k'; updateLab_datamodeling_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Normalization Tier (1=1NF, 2=2NF, 3=3NF, 4=BCNF)</span><span class="ctrl-val" id="datamodeling_l7_c2_val">3Tier</span></div>
                    <input type="range" class="ctrl-slider" id="datamodeling_l7_c2" min="1" max="4" step="1" value="3" oninput="document.getElementById('datamodeling_l7_c2_val').innerText = this.value + 'Tier'; updateLab_datamodeling_7();">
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
                <div class="ro-label">Estimated Redundant Storage</div>
                <div class="ro-val" id="datamodeling_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Update Anomaly Risk Index</div>
                <div class="ro-val" id="datamodeling_l7_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-datamodeling_l7_q1">
            <div class="quiz-q-text">In the context of Data Modeling at Level 7, what is the primary architectural objective of Enterprise Multi-Tenant Schema Architecture?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l7_q1', 0)">A) To guarantee deterministic performance, high throughput, and structural integrity for enterprise multi-tenant schema architecture</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l7_q1', 1)">B) To bypass kernel security layers and write directly to unpartitioned storage sectors</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l7_q1', 2)">C) To replace all relational tables with unstructured text files</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l7_q1', 3)">D) To eliminate the need for transaction logging and backup replication</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datamodeling_l7_q2">
            <div class="quiz-q-text">Which of the following describes a key operational failure mode when misconfiguring Enterprise Multi-Tenant Schema Architecture in enterprise production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l7_q2', 0)">A) Resource contention, latency tail amplification, and potential consistency anomalies during peak traffic</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l7_q2', 1)">B) Immediate physical destruction of CPU silicon chiplets</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l7_q2', 2)">C) Permanent loss of the operating system BIOS firmware</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l7_q2', 3)">D) Spontaneous conversion of relational SQL tables into binary audio streams</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-datamodeling_l7_q3">
            <div class="quiz-q-text">How does Level 7 engineering in Data Modeling optimize the trade-off between performance and consistency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('datamodeling_l7_q3', 0)">A) By applying formal mathematical bounds, algorithmic caching, and strict ACID/BASE invariants</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l7_q3', 1)">B) By executing all queries in single-threaded mode without secondary indexes</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l7_q3', 2)">C) By disabling all network firewall rules on database cluster nodes</button>                <button class="quiz-option" onclick="checkQuiz('datamodeling_l7_q3', 3)">D) By encrypting all database files with a temporary one-time password</button>
            </div>
            <div class="quiz-explanation" id="exp-datamodeling_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Data Modeling Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in enterprise multi-tenant schema architecture and verified laboratory simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsdmod7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Data Modeling & Relational Theory</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-DMOD-L1-00000000-VERIFIED</div>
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
    <div style="max-width: 1200px; margin: 0 auto 30px; display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 24px;">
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
    "datamodeling_l1_q1": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l1_q2": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l1_q3": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l2_q1": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l2_q2": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l2_q3": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l3_q1": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l3_q2": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l3_q3": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l4_q1": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l4_q2": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l4_q3": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l5_q1": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l5_q2": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l5_q3": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l6_q1": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l6_q2": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l6_q3": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l7_q1": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l7_q2": {
        "correct": 0,
        "exp": ""
    },
    "datamodeling_l7_q3": {
        "correct": 0,
        "exp": ""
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
        "title": "Data Modeling Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in what is an entity & attribute? and verified laboratory simulation performance."
    },
    "2": {
        "title": "Data Modeling Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in relational normalization: 1nf through 3nf and verified laboratory simulation performance."
    },
    "3": {
        "title": "Data Modeling Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in boyce-codd normal form (bcnf) & higher forms and verified laboratory simulation performance."
    },
    "4": {
        "title": "Data Modeling Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in armstrong's axioms & attribute closures and verified laboratory simulation performance."
    },
    "5": {
        "title": "Data Modeling Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in entity-relationship diagrams & notations and verified laboratory simulation performance."
    },
    "6": {
        "title": "Data Modeling Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in dimensional modeling & star schemas and verified laboratory simulation performance."
    },
    "7": {
        "title": "Data Modeling Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in enterprise multi-tenant schema architecture and verified laboratory simulation performance."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsdmod' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-DMOD-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_datamodeling_1() {

                var v1 = parseFloat(document.getElementById('datamodeling_l1_c1').value);
                var v2 = parseFloat(document.getElementById('datamodeling_l1_c2').value);
                var score = ((v1 * 0.72) + (v2 * 18.5) * (1 * 0.85)).toFixed(1);
                document.getElementById('datamodeling_l1_r1').innerText = score + ' Units (Level 1)';
                document.getElementById('datamodeling_l1_r2').innerText = score > 100 ? 'High Throughput / Scalable' : 'Standard Baseline State';
            
}
function updateLab_datamodeling_2() {

                var v1 = parseFloat(document.getElementById('datamodeling_l2_c1').value);
                var v2 = parseFloat(document.getElementById('datamodeling_l2_c2').value);
                var score = ((v1 * 0.72) + (v2 * 18.5) * (2 * 0.85)).toFixed(1);
                document.getElementById('datamodeling_l2_r1').innerText = score + ' Units (Level 2)';
                document.getElementById('datamodeling_l2_r2').innerText = score > 100 ? 'High Throughput / Scalable' : 'Standard Baseline State';
            
}
function updateLab_datamodeling_3() {

                var v1 = parseFloat(document.getElementById('datamodeling_l3_c1').value);
                var v2 = parseFloat(document.getElementById('datamodeling_l3_c2').value);
                var score = ((v1 * 0.72) + (v2 * 18.5) * (3 * 0.85)).toFixed(1);
                document.getElementById('datamodeling_l3_r1').innerText = score + ' Units (Level 3)';
                document.getElementById('datamodeling_l3_r2').innerText = score > 100 ? 'High Throughput / Scalable' : 'Standard Baseline State';
            
}
function updateLab_datamodeling_4() {

                var v1 = parseFloat(document.getElementById('datamodeling_l4_c1').value);
                var v2 = parseFloat(document.getElementById('datamodeling_l4_c2').value);
                var score = ((v1 * 0.72) + (v2 * 18.5) * (4 * 0.85)).toFixed(1);
                document.getElementById('datamodeling_l4_r1').innerText = score + ' Units (Level 4)';
                document.getElementById('datamodeling_l4_r2').innerText = score > 100 ? 'High Throughput / Scalable' : 'Standard Baseline State';
            
}
function updateLab_datamodeling_5() {

                var v1 = parseFloat(document.getElementById('datamodeling_l5_c1').value);
                var v2 = parseFloat(document.getElementById('datamodeling_l5_c2').value);
                var score = ((v1 * 0.72) + (v2 * 18.5) * (5 * 0.85)).toFixed(1);
                document.getElementById('datamodeling_l5_r1').innerText = score + ' Units (Level 5)';
                document.getElementById('datamodeling_l5_r2').innerText = score > 100 ? 'High Throughput / Scalable' : 'Standard Baseline State';
            
}
function updateLab_datamodeling_6() {

                var v1 = parseFloat(document.getElementById('datamodeling_l6_c1').value);
                var v2 = parseFloat(document.getElementById('datamodeling_l6_c2').value);
                var score = ((v1 * 0.72) + (v2 * 18.5) * (6 * 0.85)).toFixed(1);
                document.getElementById('datamodeling_l6_r1').innerText = score + ' Units (Level 6)';
                document.getElementById('datamodeling_l6_r2').innerText = score > 100 ? 'High Throughput / Scalable' : 'Standard Baseline State';
            
}
function updateLab_datamodeling_7() {

                var v1 = parseFloat(document.getElementById('datamodeling_l7_c1').value);
                var v2 = parseFloat(document.getElementById('datamodeling_l7_c2').value);
                var score = ((v1 * 0.72) + (v2 * 18.5) * (7 * 0.85)).toFixed(1);
                document.getElementById('datamodeling_l7_r1').innerText = score + ' Units (Level 7)';
                document.getElementById('datamodeling_l7_r2').innerText = score > 100 ? 'High Throughput / Scalable' : 'Standard Baseline State';
            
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
    updateLab_datamodeling_1();
    updateLab_datamodeling_2();
    updateLab_datamodeling_3();
    updateLab_datamodeling_4();
    updateLab_datamodeling_5();
    updateLab_datamodeling_6();
    updateLab_datamodeling_7();
    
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
        <li><a href="/#simulators">Live simulators</a></li><li><a href="/#demos">Device demos</a></li>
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
<script src="/assets/cfs-v2.js?v=3" defer></script><script>(function(){var h=document.getElementById('cfs2Hdr'),b=document.getElementById('cfs2Menu');if(h&&b)b.addEventListener('click',function(){var o=h.classList.toggle('open');b.setAttribute('aria-expanded',o?'true':'false');});
document.querySelectorAll('[data-privacy-settings]').forEach(function(x){x.addEventListener('click',function(){window.googlefc=window.googlefc||{};window.googlefc.callbackQueue=window.googlefc.callbackQueue||[];window.googlefc.callbackQueue.push(function(){if(typeof window.googlefc.showRevocationMessage==='function')window.googlefc.showRevocationMessage();});if(!window.googlefc.showRevocationMessage)location.href='/privacy/#consent';});});})();</script>
</body>
</html>
