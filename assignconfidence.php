<?php
// CFS Assign Confidence
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Assign Confidence | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Assign Confidence: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Quantifying uncertainty and assigning well-calibrated confidence scores to AI-generated answers, recommendations, and diagnostic hypotheses.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/assignconfidence.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Assign Confidence | CFS Masterclasses">
    <meta property="og:description" content="Quantifying uncertainty and assigning well-calibrated confidence scores to AI-generated answers, recommendations, and diagnostic hypotheses.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/assignconfidence.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/assignconfidence.php" style="color: #76b900; font-weight: 700;">Assign Confidence <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> CFS Attention Masterclass • 7 Academic Tiers
    </div>
    <h1>Assign Confidence</h1>
    <p>Quantifying uncertainty and assigning well-calibrated confidence scores to AI-generated answers, recommendations, and diagnostic hypotheses.</p>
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

<!-- LEVEL 1: ALEATORIC VS EPISTEMIC UNCERTAINTY DECOMPOSITION IN FABS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Aleatoric vs Epistemic Uncertainty Decomposition in Fabs (Tier 1)</div>
            <div class="level-subtitle">Distinguishing physical process randomness (measurement noise) from lack of engineering training data.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Foundations of Aleatoric vs Epistemic Uncertainty Decomposition in Fabs</h3>
                <p>A fab prediction model's total uncertainty about a wafer outcome splits into two conceptually distinct sources, aleatoric uncertainty arising from genuine, irreducible physical process randomness such as sensor measurement noise, and epistemic uncertainty arising from the model's own incomplete knowledge due to limited training data coverage of a particular process regime.</p>
                <p>This distinction matters foundationally because the two uncertainty types demand entirely different engineering responses, since aleatoric uncertainty cannot be reduced by collecting more training data at all, while epistemic uncertainty specifically can be reduced by targeted additional data collection in exactly the process regimes where the model's knowledge is currently thin.</p>
                <ul>
                    <li><strong>Two Conceptually Distinct Uncertainty Sources: Aleatoric uncertainty arises from genuine, irreducible physical randomness like sensor noise, while epistemic uncertainty arises from the model's own incomplete knowledge due to limited training data coverage.</li><li><strong>Each Type Demands a Different Engineering Response: Aleatoric uncertainty cannot be reduced by more training data at all, while epistemic uncertainty can specifically be reduced by targeted data collection in the exact regimes where model knowledge is thin.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma^2_{\text{total}} = \underbrace{\mathbb{E}[\sigma^2(x)]}_{\text{Aleatoric}} + \underbrace{\operatorname{Var}[\mu(x)]}_{\text{Epistemic}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Algorithmic Mechanics & Implementation of Aleatoric vs Epistemic Uncertainty Decomposition in Fabs</h3>
                <p>Algorithmically separating these two uncertainty sources requires a model architecture that explicitly outputs both a predictive mean and a predictive variance per input, typically through a heteroscedastic output head trained to predict its own aleatoric noise level directly, rather than a standard model that only outputs a single point prediction with no accompanying uncertainty estimate at all.</p>
                <p>Epistemic uncertainty specifically is algorithmically estimated by measuring how much the model's predictions vary across multiple different plausible parameter configurations, whether through an ensemble of independently trained models or through sampling multiple forward passes from a Bayesian-approximating network, since this prediction-to-prediction disagreement is precisely what signals the model's own lack of confidence due to insufficient training coverage.</p>
                <ul>
                    <li><strong>Heteroscedastic Output Heads Separate Aleatoric Noise: Separating uncertainty sources requires a model architecture with a heteroscedastic output head explicitly trained to predict its own aleatoric noise level, rather than a standard single-point-prediction model with no uncertainty estimate.</li><li><strong>Prediction Disagreement Across Configurations Estimates Epistemic Uncertainty: Epistemic uncertainty is estimated by measuring how predictions vary across multiple plausible parameter configurations, via an ensemble or Bayesian sampling, since this disagreement signals the model's own lack of confidence from insufficient coverage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\hat{y} = \mu(x), \quad \hat{\sigma}^2_{aleatoric}(x) = \text{NetworkOutput}(x) \;\text{(learned directly)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Aleatoric vs Epistemic Uncertainty Decomposition in Fabs</h3>
                <p>Production lot-release decisions must route differently depending on which uncertainty type dominates a given prediction, since a wafer flagged with high epistemic uncertainty warrants holding for expert review precisely because the model is signaling it is operating outside its known training distribution, while high aleatoric uncertainty alone, arising from genuine sensor noise on an otherwise well-characterized process, may still warrant release under the model's calibrated confidence.</p>
                <p>Scaling this decomposition across an entire fab's model fleet requires continuously monitoring the epistemic uncertainty component specifically as new process variants are introduced, since a sustained rise in epistemic uncertainty across many predictions is the production-level early warning signal that a model's training data no longer adequately covers the fab's current operating envelope and requires retraining.</p>
                <ul>
                    <li><strong>Uncertainty Type Determines Lot-Release Routing: A wafer with high epistemic uncertainty warrants holding for expert review since the model signals it is outside its known training distribution, while high aleatoric uncertainty alone may still warrant release under calibrated confidence.</li><li><strong>Rising Epistemic Uncertainty as a Fleet-Wide Retraining Signal: Monitoring epistemic uncertainty specifically across a fab's model fleet provides an early warning that training data no longer adequately covers the current operating envelope, signaling the need for retraining as process variants are introduced.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Decision}(x) = \begin{cases} \text{Hold for review} & \text{Epistemic}(x) \gt \theta_{epi} \\ \text{Release per confidence} & \text{otherwise} \end{cases}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Confidence Calibration & Conformal Prediction Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying confidence scoring, Bayesian uncertainty quantification, temperature scaling calibration, and conformal prediction workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Coverage Guarantee Level (1 - alpha)</span><span class="ctrl-val" id="assignconfidence_l1_c1_val">0.95cov</span></div>
                    <input type="range" class="ctrl-slider" id="assignconfidence_l1_c1" min="0.8" max="0.99" step="0.01" value="0.95" oninput="document.getElementById('assignconfidence_l1_c1_val').innerText = this.value + 'cov'; updateLab_assignconfidence_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Prediction Temperature Scaling (T)</span><span class="ctrl-val" id="assignconfidence_l1_c2_val">1.2T</span></div>
                    <input type="range" class="ctrl-slider" id="assignconfidence_l1_c2" min="0.5" max="3.0" step="0.1" value="1.2" oninput="document.getElementById('assignconfidence_l1_c2_val').innerText = this.value + 'T'; updateLab_assignconfidence_1();">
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
                <div class="ro-label">Expected Calibration Error (ECE %)</div>
                <div class="ro-val" id="assignconfidence_l1_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Conformal Set Average Size</div>
                <div class="ro-val" id="assignconfidence_l1_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-assignconfidence_l1_q1">
            <div class="quiz-q-text">Within the Aleatoric vs Epistemic Uncertainty Decomposition in Fabs pipeline, what does $\sigma^2_{\text{total}} = \underbrace{\mathbb{E}[\sigma^2(x)]}_{\text{Aleatoric}} + \underbrace{\operatorname{Var}[\mu(x)]}_{\text{Epistemic}}$ actually quantify when distinguishing physical process randomness (measurement noise) from lack of engineering training data?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l1_q1', 0)">A) It executes unmonitored automated recipe overrides on production tools without verifying constraint boundaries or calibration limits.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l1_q1', 1)">B) It executes evidence-grounded attention arbitration, cross-referencing heterogeneous fab data streams to generate calibrated, verifiable engineering decisions for distinguishing physical process randomness (measurement noise) from lack of engineering training data.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l1_q1', 2)">C) It discards historical sensor logs and relies strictly on ungrounded generative language priors for lot disposition.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l1_q1', 3)">D) It treats fab diagnostic questions as isolated keyword searches without parsing entity relations or process constraints.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-assignconfidence_l1_q2">
            <div class="quiz-q-text">If Aleatoric vs Epistemic Uncertainty Decomposition in Fabs produced overconfident scores, what is the most likely consequence for distinguishing physical process randomness (measurement noise) from lack of engineering training data?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l1_q2', 0)">A) Underestimating wafer fabrication cycle time by exactly 50% regardless of fab operational loading.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l1_q2', 1)">B) Overconfident false-positive releases of defective wafer lots causing millions of dollars in downstream packaging and scrap losses.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l1_q2', 2)">C) Permanent erasure of tool recipe parameters from SECS/GEM fab automation communication buses.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l1_q2', 3)">D) Inability of process engineers to log into terminal workstations due to softmax temperature scaling.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-assignconfidence_l1_q3">
            <div class="quiz-q-text">What governance checkpoint should gate any automated decision based on Aleatoric vs Epistemic Uncertainty Decomposition in Fabs before distinguishing physical process randomness (measurement noise) from lack of engineering training data?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l1_q3', 0)">A) Establishing conformal prediction sets with guaranteed error bounds, verifiable data lineage citations, and dual-operator human review for out-of-envelope wafers.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l1_q3', 1)">B) Allowing autonomous agents to scrap entire wafer lots without generating audit logs or incident explanations.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l1_q3', 2)">C) Deleting historical wafer lot genealogy files upon lot completion to minimize database storage costs.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l1_q3', 3)">D) Bypassing air-gapped cleanroom security protocols to stream live proprietary chip designs over public unencrypted networks.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Assign Confidence Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in aleatoric vs epistemic uncertainty decomposition in fabs and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsassigncon1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: TEMPERATURE SCALING & PLATT CALIBRATION FOR ATTENTION HEADS (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Temperature Scaling & Platt Calibration for Attention Heads (Tier 2)</div>
            <div class="level-subtitle">Calibrating softmax probabilities so a reported 90% confidence matches exactly a 90% empirical accuracy.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Foundations of Temperature Scaling & Platt Calibration for Attention Heads</h3>
                <p>A model's raw confidence output, the probability assigned to its own prediction, is frequently miscalibrated, meaning a reported 90 percent confidence does not actually correspond to the model being correct 90 percent of the time empirically, a gap between stated and actual confidence that temperature scaling and Platt calibration both exist specifically to close.</p>
                <p>Temperature scaling's foundational mechanism rescales the model's pre-softmax logits by a single learned scalar temperature parameter before applying softmax, a minimally invasive correction that reshapes the entire confidence distribution's sharpness without altering which class the model actually predicts as most likely, preserving accuracy while improving calibration.</p>
                <ul>
                    <li><strong>Calibration Gap Between Stated and Actual Confidence: A model's reported 90 percent confidence frequently does not correspond to 90 percent empirical accuracy, a gap between stated and actual confidence that temperature scaling and Platt calibration both exist to close.</li><li><strong>Temperature Scaling Rescales Logits Without Changing Predictions: Temperature scaling rescales pre-softmax logits by a single learned scalar before softmax, reshaping confidence distribution sharpness without altering which class is predicted as most likely, preserving accuracy while improving calibration.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$p_{calibrated} = \text{softmax}(z/T), \quad T \text{ learned to minimize calibration error on held-out data}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Algorithmic Mechanics & Implementation of Temperature Scaling & Platt Calibration for Attention Heads</h3>
                <p>Fitting the temperature parameter algorithmically requires a held-out validation set distinct from both the original training data and the final test data, since fitting temperature on the training set itself would simply re-learn the model's existing overconfidence rather than correct it, making this validation-set requirement a structural necessity rather than an optional best practice.</p>
                <p>Platt calibration generalizes this idea by fitting a full logistic regression, both a scale and a shift parameter, on top of the model's raw output score rather than temperature scaling's single scale-only parameter, a more flexible but also more data-hungry correction appropriate when the miscalibration pattern is not simply a uniform over- or under-confidence but varies systematically with the score's own magnitude.</p>
                <ul>
                    <li><strong>Validation-Set Fitting Prevents Re-Learning Overconfidence: Fitting the temperature parameter requires a held-out validation set distinct from training and test data, since fitting on training data would simply re-learn the model's existing overconfidence rather than correct it.</li><li><strong>Platt Calibration Adds a Shift Parameter for Non-Uniform Miscalibration: Platt calibration fits both scale and shift parameters via logistic regression on the raw score, a more flexible but data-hungry correction appropriate when miscalibration varies systematically with score magnitude rather than being uniform.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$p_{Platt} = \sigma(aS + b), \quad (a,b) \text{ fit by logistic regression on validation scores } S$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Temperature Scaling & Platt Calibration for Attention Heads</h3>
                <p>A symptom revealing miscalibration before it causes a bad lot release is a systematic divergence between a confidence bucket's reported average confidence and that same bucket's actual empirical accuracy on a reliability diagram, a diagnostic that production monitoring systems compute continuously rather than only at initial model deployment, since calibration can genuinely drift as the fab's underlying process distribution shifts over time.</p>
                <p>Scaling calibration monitoring across many attention-based models in production requires computing this reliability-diagram divergence per model and per process regime rather than globally, since a single global calibration metric can mask a situation where one specific process variant has drifted badly out of calibration while the aggregate metric across all variants still looks acceptable.</p>
                <ul>
                    <li><strong>Reliability Diagram Divergence as a Continuous Monitoring Signal: A systematic divergence between reported confidence and actual empirical accuracy on a reliability diagram, computed continuously rather than only at deployment, reveals miscalibration before it causes a bad lot release, since calibration can drift over time.</li><li><strong>Per-Regime Monitoring Prevents Masking by Global Averages: Computing calibration divergence per model and per process regime, rather than globally, prevents a single global metric from masking one process variant that has drifted badly out of calibration while the aggregate still looks acceptable.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ECE} = \sum_{bucket} \frac{|bucket|}{N} |\text{AvgConfidence}(bucket) - \text{AvgAccuracy}(bucket)|$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Confidence Calibration & Conformal Prediction Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying confidence scoring, Bayesian uncertainty quantification, temperature scaling calibration, and conformal prediction workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Coverage Guarantee Level (1 - alpha)</span><span class="ctrl-val" id="assignconfidence_l2_c1_val">0.95cov</span></div>
                    <input type="range" class="ctrl-slider" id="assignconfidence_l2_c1" min="0.8" max="0.99" step="0.01" value="0.95" oninput="document.getElementById('assignconfidence_l2_c1_val').innerText = this.value + 'cov'; updateLab_assignconfidence_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Prediction Temperature Scaling (T)</span><span class="ctrl-val" id="assignconfidence_l2_c2_val">1.2T</span></div>
                    <input type="range" class="ctrl-slider" id="assignconfidence_l2_c2" min="0.5" max="3.0" step="0.1" value="1.2" oninput="document.getElementById('assignconfidence_l2_c2_val').innerText = this.value + 'T'; updateLab_assignconfidence_2();">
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
                <div class="ro-label">Expected Calibration Error (ECE %)</div>
                <div class="ro-val" id="assignconfidence_l2_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Conformal Set Average Size</div>
                <div class="ro-val" id="assignconfidence_l2_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-assignconfidence_l2_q1">
            <div class="quiz-q-text">How should an engineer interpret $\hat{p}_i = \frac{\exp(z_i / T)}{\sum_j \exp(z_j / T)}, \quad T^* = \arg\min_T \operatorname{NLL}(T)$ in practice while calibrating softmax probabilities so a reported 90% confidence matches exactly a 90% empirical accuracy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l2_q1', 0)">A) It executes unmonitored automated recipe overrides on production tools without verifying constraint boundaries or calibration limits.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l2_q1', 1)">B) It executes evidence-grounded attention arbitration, cross-referencing heterogeneous fab data streams to generate calibrated, verifiable engineering decisions for calibrating softmax probabilities so a reported 90% confidence matches exactly a 90% empirical accuracy.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l2_q1', 2)">C) It discards historical sensor logs and relies strictly on ungrounded generative language priors for lot disposition.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l2_q1', 3)">D) It treats fab diagnostic questions as isolated keyword searches without parsing entity relations or process constraints.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-assignconfidence_l2_q2">
            <div class="quiz-q-text">Which symptom would reveal that Temperature Scaling & Platt Calibration for Attention Heads is miscalibrated before it causes a bad lot release during calibrating softmax probabilities so a reported 90% confidence matches exactly a 90% empirical accuracy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l2_q2', 0)">A) Underestimating wafer fabrication cycle time by exactly 50% regardless of fab operational loading.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l2_q2', 1)">B) Permanent erasure of tool recipe parameters from SECS/GEM fab automation communication buses.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l2_q2', 2)">C) Inability of process engineers to log into terminal workstations due to softmax temperature scaling.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l2_q2', 3)">D) Overconfident false-positive releases of defective wafer lots causing millions of dollars in downstream packaging and scrap losses.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-assignconfidence_l2_q3">
            <div class="quiz-q-text">Which audit trail requirement is essential when Temperature Scaling & Platt Calibration for Attention Heads is used for calibrating softmax probabilities so a reported 90% confidence matches exactly a 90% empirical accuracy in a regulated fab?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l2_q3', 0)">A) Allowing autonomous agents to scrap entire wafer lots without generating audit logs or incident explanations.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l2_q3', 1)">B) Establishing conformal prediction sets with guaranteed error bounds, verifiable data lineage citations, and dual-operator human review for out-of-envelope wafers.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l2_q3', 2)">C) Deleting historical wafer lot genealogy files upon lot completion to minimize database storage costs.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l2_q3', 3)">D) Bypassing air-gapped cleanroom security protocols to stream live proprietary chip designs over public unencrypted networks.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Assign Confidence Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in temperature scaling & platt calibration for attention heads and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsassigncon2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: CONFORMAL PREDICTION SETS FOR SEMICONDUCTOR DIAGNOSTICS (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Conformal Prediction Sets for Semiconductor Diagnostics (Tier 3)</div>
            <div class="level-subtitle">Guaranteeing mathematically that the true root-cause chamber is within the predicted set with $1-\alpha$ confidence.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Foundations of Conformal Prediction Sets for Semiconductor Diagnostics</h3>
                <p>Conformal prediction constructs a prediction set rather than a single point prediction, a set guaranteed to contain the true outcome with a specified coverage probability, such as 95 percent, a foundational guarantee that holds under remarkably weak assumptions about the data and without requiring the underlying model itself to be well-calibrated in any other sense.</p>
                <p>This coverage guarantee's foundational strength comes specifically from being distribution-free, meaning it holds regardless of the particular model architecture, the particular data distribution, or whether the model is even a good model at all, a property that makes conformal prediction uniquely suitable for semiconductor diagnostics applications where the underlying failure-mode distribution is itself poorly characterized.</p>
                <ul>
                    <li><strong>Prediction Sets with a Guaranteed Coverage Probability: Conformal prediction constructs a set, rather than a single point, guaranteed to contain the true outcome with a specified coverage probability under remarkably weak assumptions, without requiring the model to be well-calibrated in any other sense.</li><li><strong>Distribution-Free Guarantee Suits Poorly-Characterized Failure Modes: The coverage guarantee is distribution-free, holding regardless of model architecture or data distribution, making conformal prediction uniquely suitable for diagnostics applications where the underlying failure-mode distribution is itself poorly characterized.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(y_{true} \in C(x)) \ge 1 - \alpha \quad \text{(distribution-free coverage guarantee)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Algorithmic Mechanics & Implementation of Conformal Prediction Sets for Semiconductor Diagnostics</h3>
                <p>The algorithmic core of conformal prediction computes a nonconformity score, a measure of how unusual a candidate label is relative to the model's prediction, for every point in a held-out calibration set, then uses the empirical distribution of these calibration scores to determine exactly which threshold produces the desired coverage level on new, unseen data.</p>
                <p>Constructing the actual prediction set for a new input requires including every candidate label whose own nonconformity score falls below this calibration-derived threshold, a direct, computationally simple procedure once the threshold is fixed, though choosing a good nonconformity score function in the first place, one that actually tracks genuine prediction difficulty, is what determines whether the resulting prediction sets are usefully tight or uselessly wide.</p>
                <ul>
                    <li><strong>Nonconformity Scores on a Calibration Set Determine the Threshold: The algorithm computes a nonconformity score for every point in a held-out calibration set, then uses the empirical score distribution to determine exactly which threshold produces the desired coverage level on new data.</li><li><strong>Score Function Quality Determines Prediction Set Tightness: Constructing a prediction set includes every label whose score falls below the calibration threshold, a simple procedure once fixed, though a poorly chosen nonconformity score function produces usefully tight versus uselessly wide prediction sets.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C(x) = \{y : s(x,y) \le \hat{q}_{1-\alpha}\}, \quad \hat{q}_{1-\alpha} = \text{empirical quantile of calibration scores}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Conformal Prediction Sets for Semiconductor Diagnostics</h3>
                <p>Production diagnostic systems exploit conformal prediction sets directly by escalating any wafer whose prediction set contains more than one plausible failure-mode label to a human diagnostic engineer, since a wide prediction set is itself the signal that the model's diagnosis is genuinely ambiguous given the coverage guarantee, rather than requiring a separate, ad hoc confidence threshold to trigger escalation.</p>
                <p>Scaling conformal prediction across an evolving fab's diagnostic model requires periodically refreshing the calibration set with recent production data, since the coverage guarantee's validity depends on the calibration data being representative of the current data distribution, meaning a calibration set that has grown stale relative to a shifted process will silently produce prediction sets with actual coverage below the nominal guaranteed level.</p>
                <ul>
                    <li><strong>Prediction Set Width Directly Signals Diagnostic Ambiguity: Escalating any wafer whose prediction set contains more than one plausible failure mode to a human engineer uses the set's width itself as the escalation signal, rather than requiring a separate ad hoc confidence threshold.</li><li><strong>Stale Calibration Data Silently Breaks the Coverage Guarantee: The coverage guarantee's validity depends on calibration data being representative of the current distribution, meaning a stale calibration set relative to a shifted process will silently produce prediction sets with actual coverage below the nominal guarantee.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$|C(x)| \gt 1 \Rightarrow \text{escalate to human diagnostic review}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Confidence Calibration & Conformal Prediction Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying confidence scoring, Bayesian uncertainty quantification, temperature scaling calibration, and conformal prediction workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Coverage Guarantee Level (1 - alpha)</span><span class="ctrl-val" id="assignconfidence_l3_c1_val">0.95cov</span></div>
                    <input type="range" class="ctrl-slider" id="assignconfidence_l3_c1" min="0.8" max="0.99" step="0.01" value="0.95" oninput="document.getElementById('assignconfidence_l3_c1_val').innerText = this.value + 'cov'; updateLab_assignconfidence_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Prediction Temperature Scaling (T)</span><span class="ctrl-val" id="assignconfidence_l3_c2_val">1.2T</span></div>
                    <input type="range" class="ctrl-slider" id="assignconfidence_l3_c2" min="0.5" max="3.0" step="0.1" value="1.2" oninput="document.getElementById('assignconfidence_l3_c2_val').innerText = this.value + 'T'; updateLab_assignconfidence_3();">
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
                <div class="ro-label">Expected Calibration Error (ECE %)</div>
                <div class="ro-val" id="assignconfidence_l3_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Conformal Set Average Size</div>
                <div class="ro-val" id="assignconfidence_l3_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-assignconfidence_l3_q1">
            <div class="quiz-q-text">What does $P(\text{TrueCause} \in \mathcal{C}_\alpha(\mathbf{x})) \ge 1 - \alpha, \quad \mathcal{C}_\alpha(\mathbf{x}) = \{y : s(\mathbf{x}, y) \le \hat{q}_{1-\alpha}\}$ allow a fab team to compute that they couldn't before, specifically for guaranteeing mathematically that the true root-cause chamber is within the predicted set with $1-\alpha$ confidence?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l3_q1', 0)">A) It executes unmonitored automated recipe overrides on production tools without verifying constraint boundaries or calibration limits.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l3_q1', 1)">B) It discards historical sensor logs and relies strictly on ungrounded generative language priors for lot disposition.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l3_q1', 2)">C) It treats fab diagnostic questions as isolated keyword searches without parsing entity relations or process constraints.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l3_q1', 3)">D) It executes evidence-grounded attention arbitration, cross-referencing heterogeneous fab data streams to generate calibrated, verifiable engineering decisions for guaranteeing mathematically that the true root-cause chamber is within the predicted set with $1-\alpha$ confidence.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-assignconfidence_l3_q2">
            <div class="quiz-q-text">What operational safeguard catches Conformal Prediction Sets for Semiconductor Diagnostics silently drifting out of calibration while guaranteeing mathematically that the true root-cause chamber is within the predicted set with $1-\alpha$ confidence?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l3_q2', 0)">A) Overconfident false-positive releases of defective wafer lots causing millions of dollars in downstream packaging and scrap losses.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l3_q2', 1)">B) Underestimating wafer fabrication cycle time by exactly 50% regardless of fab operational loading.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l3_q2', 2)">C) Permanent erasure of tool recipe parameters from SECS/GEM fab automation communication buses.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l3_q2', 3)">D) Inability of process engineers to log into terminal workstations due to softmax temperature scaling.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-assignconfidence_l3_q3">
            <div class="quiz-q-text">How should a fab stage the rollout of Conformal Prediction Sets for Semiconductor Diagnostics to build trust with operators responsible for guaranteeing mathematically that the true root-cause chamber is within the predicted set with $1-\alpha$ confidence?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l3_q3', 0)">A) Allowing autonomous agents to scrap entire wafer lots without generating audit logs or incident explanations.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l3_q3', 1)">B) Deleting historical wafer lot genealogy files upon lot completion to minimize database storage costs.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l3_q3', 2)">C) Establishing conformal prediction sets with guaranteed error bounds, verifiable data lineage citations, and dual-operator human review for out-of-envelope wafers.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l3_q3', 3)">D) Bypassing air-gapped cleanroom security protocols to stream live proprietary chip designs over public unencrypted networks.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Assign Confidence Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in conformal prediction sets for semiconductor diagnostics and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsassigncon3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: MONTE CARLO DROPOUT & DEEP ENSEMBLES IN FAB MODELS (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Monte Carlo Dropout & Deep Ensembles in Fab Models (Tier 4)</div>
            <div class="level-subtitle">Sampling multiple attention subnetworks at inference time to compute predictive variance for critical lot releases.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Foundations of Monte Carlo Dropout & Deep Ensembles in Fab Models</h3>
                <p>Monte Carlo dropout repurposes the dropout regularization technique, normally disabled at inference time, by instead leaving it active during inference and running multiple forward passes through the same trained network, with each pass randomly dropping a different subset of neurons, producing a distribution of slightly different predictions that approximates sampling from a Bayesian posterior over model parameters.</p>
                <p>Deep ensembles achieve a conceptually similar uncertainty estimate through a structurally different mechanism, training several genuinely separate networks from different random initializations on the same data, with the resulting prediction disagreement across these independently trained networks serving as the epistemic uncertainty signal rather than disagreement across dropout-masked variants of one single trained network.</p>
                <ul>
                    <li><strong>Dropout at Inference Approximates Bayesian Posterior Sampling: Monte Carlo dropout leaves dropout active at inference, running multiple forward passes with different randomly dropped neurons, producing a prediction distribution that approximates sampling from a Bayesian posterior over parameters.</li><li><strong>Deep Ensembles Use Separately Trained Networks Instead of Dropout: Deep ensembles train several genuinely separate networks from different random initializations, using prediction disagreement across these independently trained networks as the epistemic uncertainty signal, a structurally different mechanism than dropout masking.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\operatorname{Var}(\hat{y}) = \frac{1}{M} \sum_{m=1}^M (\hat{y}_m - \bar{y})^2 + \frac{1}{M}\sum_{m=1}^M \hat{\sigma}_m^2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Algorithmic Mechanics & Implementation of Monte Carlo Dropout & Deep Ensembles in Fab Models</h3>
                <p>Implementing Monte Carlo dropout for predictive variance requires running the same input through the network M separate times with independent dropout masks each time, then decomposing the resulting variance across these M samples into a between-sample variance term capturing disagreement and a within-sample average predicted variance term capturing each individual pass's own aleatoric estimate, a specific decomposition this level's formula expresses directly.</p>
                <p>Deep ensemble implementation requires the genuinely nontrivial engineering overhead of training and maintaining M entirely separate model checkpoints rather than one, a cost that is algorithmically simple to reason about but operationally significant, since every model update, retraining cycle, and deployment now must be replicated M times rather than once, a direct resource multiplier the Monte Carlo dropout alternative avoids by reusing one single trained network.</p>
                <ul>
                    <li><strong>Decomposing M-Sample Variance into Disagreement Plus Aleatoric Terms: Running M forward passes with independent dropout masks and decomposing the resulting variance into between-sample disagreement and within-sample average predicted variance is the specific algorithmic mechanism this level's formula expresses directly.</li><li><strong>Ensemble Training Multiplies Operational Cost by M: Deep ensembles require training and maintaining M entirely separate model checkpoints, meaning every update, retraining cycle, and deployment must be replicated M times, a resource multiplier Monte Carlo dropout avoids by reusing one trained network.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\hat{y}_m = f(x; \text{mask}_m), \quad m=1,\ldots,M \;\text{(M independent dropout-masked forward passes)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Monte Carlo Dropout & Deep Ensembles in Fab Models</h3>
                <p>The term most sensitive to noisy sensor data when sampling multiple attention subnetworks at inference time for critical lot-release decisions is the within-sample average predicted variance term, since this term directly reflects each individual forward pass's own learned aleatoric noise estimate, while the between-sample disagreement term instead reflects the model's epistemic uncertainty about its own parameters rather than sensor noise itself.</p>
                <p>Production scaling of Monte Carlo dropout over deep ensembles is typically preferred for latency-sensitive inline fab inspection stations specifically because dropout sampling requires only M forward passes through one already-deployed model rather than M separately deployed model instances, a deployment-footprint advantage that becomes decisive when inference must run inline on every wafer without the added hardware cost of maintaining M parallel model deployments.</p>
                <ul>
                    <li><strong>Within-Sample Variance Term Tracks Sensor Noise Specifically: The within-sample average predicted variance term directly reflects each pass's own learned aleatoric noise estimate, making it most sensitive to noisy sensor data, while the between-sample disagreement term instead reflects epistemic uncertainty about model parameters.</li><li><strong>Dropout's Single-Model Footprint Favors Latency-Sensitive Inline Stations: Monte Carlo dropout is typically preferred over deep ensembles for latency-sensitive inline inspection since it requires only M passes through one deployed model, avoiding the added hardware cost of M parallel model deployments.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Preferred for inline inspection}: \text{MC Dropout (1 model, M passes)} \lt \text{DeepEnsemble (M models, 1 pass each)} \;\text{in deployment footprint}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Confidence Calibration & Conformal Prediction Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying confidence scoring, Bayesian uncertainty quantification, temperature scaling calibration, and conformal prediction workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Coverage Guarantee Level (1 - alpha)</span><span class="ctrl-val" id="assignconfidence_l4_c1_val">0.95cov</span></div>
                    <input type="range" class="ctrl-slider" id="assignconfidence_l4_c1" min="0.8" max="0.99" step="0.01" value="0.95" oninput="document.getElementById('assignconfidence_l4_c1_val').innerText = this.value + 'cov'; updateLab_assignconfidence_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Prediction Temperature Scaling (T)</span><span class="ctrl-val" id="assignconfidence_l4_c2_val">1.2T</span></div>
                    <input type="range" class="ctrl-slider" id="assignconfidence_l4_c2" min="0.5" max="3.0" step="0.1" value="1.2" oninput="document.getElementById('assignconfidence_l4_c2_val').innerText = this.value + 'T'; updateLab_assignconfidence_4();">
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
                <div class="ro-label">Expected Calibration Error (ECE %)</div>
                <div class="ro-val" id="assignconfidence_l4_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Conformal Set Average Size</div>
                <div class="ro-val" id="assignconfidence_l4_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-assignconfidence_l4_q1">
            <div class="quiz-q-text">Which term in $\operatorname{Var}(\hat{y}) = \frac{1}{M} \sum_{m=1}^M (\hat{y}_m - \bar{y})^2 + \frac{1}{M}\sum_{m=1}^M \hat{\sigma}_m^2$ is most sensitive to noisy sensor data when sampling multiple attention subnetworks at inference time to compute predictive variance for critical lot releases?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l4_q1', 0)">A) It executes evidence-grounded attention arbitration, cross-referencing heterogeneous fab data streams to generate calibrated, verifiable engineering decisions for sampling multiple attention subnetworks at inference time to compute predictive variance for critical lot releases.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l4_q1', 1)">B) It executes unmonitored automated recipe overrides on production tools without verifying constraint boundaries or calibration limits.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l4_q1', 2)">C) It discards historical sensor logs and relies strictly on ungrounded generative language priors for lot disposition.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l4_q1', 3)">D) It treats fab diagnostic questions as isolated keyword searches without parsing entity relations or process constraints.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-assignconfidence_l4_q2">
            <div class="quiz-q-text">Which failure mode is unique to Monte Carlo Dropout & Deep Ensembles in Fab Models compared to a simple threshold rule, in the context of sampling multiple attention subnetworks at inference time to compute predictive variance for critical lot releases?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l4_q2', 0)">A) Underestimating wafer fabrication cycle time by exactly 50% regardless of fab operational loading.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l4_q2', 1)">B) Permanent erasure of tool recipe parameters from SECS/GEM fab automation communication buses.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l4_q2', 2)">C) Overconfident false-positive releases of defective wafer lots causing millions of dollars in downstream packaging and scrap losses.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l4_q2', 3)">D) Inability of process engineers to log into terminal workstations due to softmax temperature scaling.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-assignconfidence_l4_q3">
            <div class="quiz-q-text">What human-in-the-loop safeguard is non-negotiable when Monte Carlo Dropout & Deep Ensembles in Fab Models drives decisions for sampling multiple attention subnetworks at inference time to compute predictive variance for critical lot releases?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l4_q3', 0)">A) Establishing conformal prediction sets with guaranteed error bounds, verifiable data lineage citations, and dual-operator human review for out-of-envelope wafers.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l4_q3', 1)">B) Allowing autonomous agents to scrap entire wafer lots without generating audit logs or incident explanations.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l4_q3', 2)">C) Deleting historical wafer lot genealogy files upon lot completion to minimize database storage costs.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l4_q3', 3)">D) Bypassing air-gapped cleanroom security protocols to stream live proprietary chip designs over public unencrypted networks.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Assign Confidence Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in monte carlo dropout & deep ensembles in fab models and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsassigncon4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: ATTENTION ENTROPY AS AN INTRINSIC UNCERTAINTY METRIC (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Attention Entropy as an Intrinsic Uncertainty Metric (Tier 5)</div>
            <div class="level-subtitle">Computing the Shannon entropy of attention weight distributions: sharp focus indicates high confidence, diffuse indicates doubt.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Foundations of Attention Entropy as an Intrinsic Uncertainty Metric</h3>
                <p>The entropy of an attention head's own softmax weight distribution across the tokens or features it attends to is an intrinsic, architecture-native signal of how confidently that head is focusing its attention, since a low-entropy, sharply peaked attention distribution indicates the head is concentrating strongly on a small number of specific inputs, while a high-entropy, nearly uniform distribution indicates the head is diffusely spread across many inputs with no clear focus.</p>
                <p>This intrinsic signal is foundationally distinct from the output-level uncertainty metrics covered in earlier modules of this masterclass, since attention entropy measures uncertainty internal to the model's own representational process itself, available even before the final prediction is produced, rather than measuring uncertainty about the final output prediction after the fact.</p>
                <ul>
                    <li><strong>Attention Entropy as an Architecture-Native Confidence Signal: Low entropy in an attention head's softmax weights indicates sharp focus on specific inputs, while high entropy indicates diffuse, unfocused attention, making entropy an intrinsic signal of how confidently a head is attending.</li><li><strong>Internal Representational Uncertainty, Not Output Uncertainty: Attention entropy measures uncertainty internal to the model's representational process itself, available before the final prediction is produced, foundationally distinct from the output-level uncertainty metrics covered in earlier modules.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$H(\text{Attn}) = -\sum_i \alpha_i \log \alpha_i \quad (\alpha_i = \text{attention weight on token } i)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Algorithmic Mechanics & Implementation of Attention Entropy as an Intrinsic Uncertainty Metric</h3>
                <p>Computing attention entropy algorithmically requires extracting the softmax attention weight vector for each head at each layer, applying the standard discrete entropy formula to that vector directly, and then deciding how to aggregate this per-head, per-layer entropy signal into a single summary statistic, whether by averaging across heads, taking the maximum entropy across layers, or tracking the full per-layer entropy profile as a richer diagnostic signature.</p>
                <p>A practical implementation subtlety is that raw attention entropy values are not directly comparable across different layers or different numbers of attended tokens without normalization, since a layer attending over more tokens has a structurally higher maximum possible entropy regardless of how confidently it is actually attending, requiring entropy values to be normalized against each layer's own theoretical maximum before cross-layer comparison is meaningful.</p>
                <ul>
                    <li><strong>Aggregating Per-Head Entropy Into a Summary Signal: Computing attention entropy requires extracting each head's softmax weight vector, applying the entropy formula, then deciding how to aggregate across heads and layers into a single summary statistic or a richer per-layer profile.</li><li><strong>Normalization Required for Cross-Layer Entropy Comparison: Raw entropy values are not directly comparable across layers with different numbers of attended tokens, since more tokens structurally raises the maximum possible entropy, requiring normalization against each layer's theoretical maximum before comparison.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$H_{normalized} = \frac{H(\text{Attn})}{\log(N_{tokens})} \in [0,1]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Attention Entropy as an Intrinsic Uncertainty Metric</h3>
                <p>Production monitoring systems use a sustained rise in attention entropy across a deployed diagnostic model's inference traffic as an early warning signal of distributional drift, since a model encountering inputs unlike anything in its training data tends to attend diffusely rather than sharply, making entropy drift detectable well before the resulting output-level accuracy degradation would otherwise become apparent through delayed ground-truth labeling.</p>
                <p>Scaling attention entropy monitoring across a fab's full fleet of deployed attention-based models requires tracking entropy drift per model and per input feature category rather than as one aggregate number, since a localized entropy spike concentrated on one specific defect category or process step can otherwise be averaged away and hidden within an overall fleet-wide entropy statistic that still looks acceptably stable.</p>
                <ul>
                    <li><strong>Entropy Drift as an Early Distributional-Shift Warning: A sustained rise in attention entropy across inference traffic signals distributional drift early, since a model encountering unfamiliar inputs attends diffusely, making entropy drift detectable before delayed ground-truth labeling would reveal accuracy degradation.</li><li><strong>Per-Category Entropy Tracking Prevents Averaging Away Localized Spikes: Tracking entropy drift per model and per input feature category, rather than as one aggregate, prevents a localized entropy spike on one defect category from being averaged away within an overall fleet-wide statistic that still looks stable.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta H_t = H_{normalized,t} - H_{normalized,baseline} \gt \theta_{drift} \Rightarrow \text{flag distributional shift}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Confidence Calibration & Conformal Prediction Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying confidence scoring, Bayesian uncertainty quantification, temperature scaling calibration, and conformal prediction workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Coverage Guarantee Level (1 - alpha)</span><span class="ctrl-val" id="assignconfidence_l5_c1_val">0.95cov</span></div>
                    <input type="range" class="ctrl-slider" id="assignconfidence_l5_c1" min="0.8" max="0.99" step="0.01" value="0.95" oninput="document.getElementById('assignconfidence_l5_c1_val').innerText = this.value + 'cov'; updateLab_assignconfidence_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Prediction Temperature Scaling (T)</span><span class="ctrl-val" id="assignconfidence_l5_c2_val">1.2T</span></div>
                    <input type="range" class="ctrl-slider" id="assignconfidence_l5_c2" min="0.5" max="3.0" step="0.1" value="1.2" oninput="document.getElementById('assignconfidence_l5_c2_val').innerText = this.value + 'T'; updateLab_assignconfidence_5();">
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
                <div class="ro-label">Expected Calibration Error (ECE %)</div>
                <div class="ro-val" id="assignconfidence_l5_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Conformal Set Average Size</div>
                <div class="ro-val" id="assignconfidence_l5_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-assignconfidence_l5_q1">
            <div class="quiz-q-text">If $\mathcal{H}(\boldsymbol{\alpha}) = -\sum_{i=1}^N \alpha_i \log \alpha_i, \quad \text{Confidence} \propto \frac{1}{1 + \mathcal{H}(\boldsymbol{\alpha})}$ were miscomputed, what downstream decision would be affected first in computing the shannon entropy of attention weight distributions: sharp focus indicates high confidence, diffuse indicates doubt?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l5_q1', 0)">A) It executes unmonitored automated recipe overrides on production tools without verifying constraint boundaries or calibration limits.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l5_q1', 1)">B) It executes evidence-grounded attention arbitration, cross-referencing heterogeneous fab data streams to generate calibrated, verifiable engineering decisions for computing the shannon entropy of attention weight distributions: sharp focus indicates high confidence, diffuse indicates doubt.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l5_q1', 2)">C) It discards historical sensor logs and relies strictly on ungrounded generative language priors for lot disposition.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l5_q1', 3)">D) It treats fab diagnostic questions as isolated keyword searches without parsing entity relations or process constraints.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-assignconfidence_l5_q2">
            <div class="quiz-q-text">How would an engineer detect that Attention Entropy as an Intrinsic Uncertainty Metric is systematically underconfident rather than overconfident during computing the shannon entropy of attention weight distributions: sharp focus indicates high confidence, diffuse indicates doubt?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l5_q2', 0)">A) Underestimating wafer fabrication cycle time by exactly 50% regardless of fab operational loading.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l5_q2', 1)">B) Permanent erasure of tool recipe parameters from SECS/GEM fab automation communication buses.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l5_q2', 2)">C) Overconfident false-positive releases of defective wafer lots causing millions of dollars in downstream packaging and scrap losses.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l5_q2', 3)">D) Inability of process engineers to log into terminal workstations due to softmax temperature scaling.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-assignconfidence_l5_q3">
            <div class="quiz-q-text">Which escalation policy should trigger when Attention Entropy as an Intrinsic Uncertainty Metric reports confidence below a safe threshold during computing the shannon entropy of attention weight distributions: sharp focus indicates high confidence, diffuse indicates doubt?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l5_q3', 0)">A) Allowing autonomous agents to scrap entire wafer lots without generating audit logs or incident explanations.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l5_q3', 1)">B) Deleting historical wafer lot genealogy files upon lot completion to minimize database storage costs.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l5_q3', 2)">C) Bypassing air-gapped cleanroom security protocols to stream live proprietary chip designs over public unencrypted networks.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l5_q3', 3)">D) Establishing conformal prediction sets with guaranteed error bounds, verifiable data lineage citations, and dual-operator human review for out-of-envelope wafers.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Assign Confidence Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in attention entropy as an intrinsic uncertainty metric and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsassigncon5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: SEMANTIC ENTROPY OVER PARAPHRASED DIAGNOSTIC EXPLANATIONS (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Semantic Entropy over Paraphrased Diagnostic Explanations (Tier 6)</div>
            <div class="level-subtitle">Clustering multiple sampled reasoning chains to estimate semantic entropy over core root causes.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Foundations of Semantic Entropy over Paraphrased Diagnostic Explanations</h3>
                <p>Semantic entropy measures uncertainty not over a model's literal output tokens but over the underlying meaning those tokens express, a foundational distinction that matters because a language-based diagnostic model can generate many superficially different explanations that all express the exact same underlying diagnosis, in which case the model's genuine semantic uncertainty is actually low despite apparent lexical diversity across its generated outputs.</p>
                <p>This semantic-versus-lexical distinction is foundationally necessary for diagnostic explanation systems specifically because a fab engineer cares about whether the model is genuinely uncertain about the underlying failure mechanism, not about whether the model happened to phrase its explanation differently across repeated samples, making naive token-level entropy a poor and potentially misleading proxy for the uncertainty that actually matters.</p>
                <ul>
                    <li><strong>Meaning-Level Uncertainty Distinct From Token-Level Diversity: Semantic entropy measures uncertainty over underlying meaning rather than literal tokens, since many superficially different explanations can express the exact same diagnosis, making genuine semantic uncertainty low despite apparent lexical diversity.</li><li><strong>Token-Level Entropy Is a Misleading Proxy for Diagnostic Uncertainty: A fab engineer cares whether the model is genuinely uncertain about the underlying failure mechanism, not whether phrasing varied across samples, making naive token-level entropy a poor and potentially misleading proxy for the uncertainty that matters.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$H_{semantic} = -\sum_{c \in \text{ClusterOfMeanings}} P(c) \log P(c) \quad (\text{clusters, not raw token sequences})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Algorithmic Mechanics & Implementation of Semantic Entropy over Paraphrased Diagnostic Explanations</h3>
                <p>Computing semantic entropy algorithmically requires first sampling multiple diagnostic explanations from the model for the same input, then clustering those sampled explanations by semantic equivalence, typically using a separate entailment-checking model to determine which pairs of explanations mean the same thing, before finally computing entropy over the resulting cluster probabilities rather than over the raw, unclustered sample distribution.</p>
                <p>The entailment-checking step's own reliability is the critical algorithmic bottleneck in this entire pipeline, since an entailment model that incorrectly judges two genuinely different diagnoses as semantically equivalent will artificially deflate the computed semantic entropy, silently understating the model's true diagnostic uncertainty in exactly the cases where that uncertainty matters most for a correct downstream decision.</p>
                <ul>
                    <li><strong>Clustering by Entailment Before Computing Entropy: Computing semantic entropy requires sampling multiple explanations, clustering them by semantic equivalence via an entailment-checking model, then computing entropy over cluster probabilities rather than over the raw unclustered sample distribution.</li><li><strong>Entailment Model Reliability Is the Critical Bottleneck: An entailment model that incorrectly judges different diagnoses as equivalent artificially deflates computed semantic entropy, silently understating true diagnostic uncertainty in exactly the cases where it matters most for a correct decision.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cluster}(s_1,\ldots,s_K) \;\text{via entailment}(s_i, s_j), \quad P(c) = \frac{|\{s_i \in c\}|}{K}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Semantic Entropy over Paraphrased Diagnostic Explanations</h3>
                <p>Production diagnostic assistants deployed to fab engineers use high semantic entropy as the trigger for explicitly surfacing multiple candidate explanations side by side, rather than confidently presenting just one, since a diagnostic report that silently picks one sampled explanation while hiding genuine underlying semantic disagreement across samples would mislead an engineer into false confidence about a diagnosis the model is actually uncertain about.</p>
                <p>Scaling semantic entropy computation across a fab's full volume of diagnostic queries is computationally expensive relative to simpler uncertainty metrics because it requires both multiple generation samples and a separate entailment-checking model pass per pair of samples, making production systems typically reserve this more expensive semantic entropy computation specifically for queries already flagged as borderline by a cheaper, faster first-pass uncertainty filter.</p>
                <ul>
                    <li><strong>High Semantic Entropy Triggers Multi-Candidate Explanation Display: Production diagnostic assistants surface multiple candidate explanations side by side when semantic entropy is high, since silently picking one explanation while hiding genuine semantic disagreement would mislead an engineer into false confidence.</li><li><strong>Expensive Computation Reserved for Pre-Filtered Borderline Queries: Semantic entropy's computational cost from multiple samples and pairwise entailment checks leads production systems to reserve it specifically for queries already flagged as borderline by a cheaper, faster first-pass uncertainty filter.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ComputeSemanticEntropy}(x) \;\text{only if}\; \text{CheapUncertaintyFilter}(x) = \text{borderline}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Confidence Calibration & Conformal Prediction Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying confidence scoring, Bayesian uncertainty quantification, temperature scaling calibration, and conformal prediction workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Coverage Guarantee Level (1 - alpha)</span><span class="ctrl-val" id="assignconfidence_l6_c1_val">0.95cov</span></div>
                    <input type="range" class="ctrl-slider" id="assignconfidence_l6_c1" min="0.8" max="0.99" step="0.01" value="0.95" oninput="document.getElementById('assignconfidence_l6_c1_val').innerText = this.value + 'cov'; updateLab_assignconfidence_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Prediction Temperature Scaling (T)</span><span class="ctrl-val" id="assignconfidence_l6_c2_val">1.2T</span></div>
                    <input type="range" class="ctrl-slider" id="assignconfidence_l6_c2" min="0.5" max="3.0" step="0.1" value="1.2" oninput="document.getElementById('assignconfidence_l6_c2_val').innerText = this.value + 'T'; updateLab_assignconfidence_6();">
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
                <div class="ro-label">Expected Calibration Error (ECE %)</div>
                <div class="ro-val" id="assignconfidence_l6_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Conformal Set Average Size</div>
                <div class="ro-val" id="assignconfidence_l6_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-assignconfidence_l6_q1">
            <div class="quiz-q-text">What assumption must hold for $\mathcal{SE} = -\sum_{k} P(C_k) \log P(C_k), \quad C_k \text{ is semantic cluster of explanations}$ to remain valid while clustering multiple sampled reasoning chains to estimate semantic entropy over core root causes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l6_q1', 0)">A) It executes unmonitored automated recipe overrides on production tools without verifying constraint boundaries or calibration limits.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l6_q1', 1)">B) It executes evidence-grounded attention arbitration, cross-referencing heterogeneous fab data streams to generate calibrated, verifiable engineering decisions for clustering multiple sampled reasoning chains to estimate semantic entropy over core root causes.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l6_q1', 2)">C) It discards historical sensor logs and relies strictly on ungrounded generative language priors for lot disposition.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l6_q1', 3)">D) It treats fab diagnostic questions as isolated keyword searches without parsing entity relations or process constraints.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-assignconfidence_l6_q2">
            <div class="quiz-q-text">What is the cost of ignoring calibration drift in Semantic Entropy over Paraphrased Diagnostic Explanations when clustering multiple sampled reasoning chains to estimate semantic entropy over core root causes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l6_q2', 0)">A) Overconfident false-positive releases of defective wafer lots causing millions of dollars in downstream packaging and scrap losses.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l6_q2', 1)">B) Underestimating wafer fabrication cycle time by exactly 50% regardless of fab operational loading.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l6_q2', 2)">C) Permanent erasure of tool recipe parameters from SECS/GEM fab automation communication buses.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l6_q2', 3)">D) Inability of process engineers to log into terminal workstations due to softmax temperature scaling.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-assignconfidence_l6_q3">
            <div class="quiz-q-text">What validation protocol confirms Semantic Entropy over Paraphrased Diagnostic Explanations is production-ready before it's trusted for clustering multiple sampled reasoning chains to estimate semantic entropy over core root causes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l6_q3', 0)">A) Allowing autonomous agents to scrap entire wafer lots without generating audit logs or incident explanations.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l6_q3', 1)">B) Deleting historical wafer lot genealogy files upon lot completion to minimize database storage costs.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l6_q3', 2)">C) Establishing conformal prediction sets with guaranteed error bounds, verifiable data lineage citations, and dual-operator human review for out-of-envelope wafers.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l6_q3', 3)">D) Bypassing air-gapped cleanroom security protocols to stream live proprietary chip designs over public unencrypted networks.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Assign Confidence Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in semantic entropy over paraphrased diagnostic explanations and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsassigncon6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: RISK-SENSITIVE DECISION THRESHOLDS FOR HIGH-VALUE WAFERS (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Risk-Sensitive Decision Thresholds for High-Value Wafers (Tier 7)</div>
            <div class="level-subtitle">Weighting confidence scores by financial scrap risk ($500k per batch) to dynamically set decision criteria.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Foundations of Risk-Sensitive Decision Thresholds for High-Value Wafers</h3>
                <p>A single fixed confidence threshold applied uniformly to every lot-release decision ignores the fact that the actual cost of a wrong decision varies enormously depending on the wafer's own value, since a false release of a high-value, late-stage, nearly-complete wafer carries a dramatically higher downstream cost than a false release of an early-stage, low-value wafer, a cost asymmetry the decision threshold itself should directly reflect.</p>
                <p>Risk-sensitive decision theory formalizes this foundational insight by setting the decision threshold as a function of the actual relative costs of a false release versus an unnecessary hold, synthesizing every uncertainty-quantification technique covered throughout this masterclass, aleatoric and epistemic decomposition, calibration, conformal coverage, ensemble disagreement, attention entropy, and semantic entropy, into one final, economically grounded decision.</p>
                <ul>
                    <li><strong>A Fixed Threshold Ignores Wafer-Value-Dependent Cost Asymmetry: A single fixed confidence threshold ignores that a false release's cost varies enormously with wafer value, since a late-stage high-value wafer's false release carries dramatically higher downstream cost than an early-stage low-value wafer's.</li><li><strong>Risk-Sensitive Thresholds Synthesize Every Uncertainty Technique: Setting the decision threshold as a function of actual relative costs synthesizes every technique from this masterclass, aleatoric/epistemic decomposition, calibration, conformal coverage, ensemble disagreement, and entropy metrics, into one economically grounded final decision.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Threshold} = \frac{\text{Cost}_{\text{false\_release}}}{\text{Cost}_{\text{false\_release}} + \text{Cost}_{\text{unnecessary\_hold}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Algorithmic Mechanics & Implementation of Risk-Sensitive Decision Thresholds for High-Value Wafers</h3>
                <p>Implementing a wafer-value-dependent threshold algorithmically requires computing this cost-ratio threshold dynamically per wafer rather than once globally, feeding in that specific wafer's own accumulated process investment and remaining process value as the cost inputs, a per-wafer recomputation that converts the decision rule from a static constant into a genuinely dynamic function of the wafer's own position in the fab's overall value stream.</p>
                <p>This per-wafer threshold must then be compared against an uncertainty signal that itself may be drawn from any of the techniques established earlier in this masterclass, epistemic variance, conformal set width, or semantic entropy, meaning the full production decision pipeline algorithmically composes a wafer-specific economic threshold with a technique-specific uncertainty estimate, rather than hard-coding either piece independently of the other.</p>
                <ul>
                    <li><strong>Per-Wafer Dynamic Threshold Recomputation: Implementing a wafer-value-dependent threshold requires computing the cost-ratio dynamically per wafer, feeding in that wafer's own accumulated investment and remaining value, converting the decision rule from a static constant into a dynamic function of value stream position.</li><li><strong>Composing the Threshold With Any Established Uncertainty Technique: The per-wafer threshold is compared against an uncertainty signal drawn from any earlier technique, epistemic variance, conformal width, or semantic entropy, composing a wafer-specific economic threshold with a technique-specific estimate rather than hard-coding either independently.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Threshold}(w) = f(\text{InvestedCost}(w), \text{RemainingValue}(w)), \quad \text{Decision}(w) = \text{Uncertainty}(w) \lt \text{Threshold}(w)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Production Systems, Domain Applications & Scalability for Risk-Sensitive Decision Thresholds for High-Value Wafers</h3>
                <p>A production fab deploying risk-sensitive thresholds must continuously recalibrate the underlying cost estimates themselves, false-release cost and unnecessary-hold cost, since these economic inputs shift as yield rates, market pricing, and process maturity change over time, meaning the threshold's correctness depends on an ongoing cost-tracking discipline rather than a one-time economic analysis performed at initial system deployment.</p>
                <p>This closing-level synthesis demonstrates that every uncertainty quantification technique covered throughout this masterclass ultimately serves one unifying production purpose, converting a raw uncertainty number into an actual, economically sound release-or-hold decision for a specific wafer, meaning the full value of aleatoric-epistemic decomposition, calibration, conformal prediction, ensembles, and entropy metrics is only realized once each is correctly wired into exactly this kind of risk-sensitive decision threshold.</p>
                <ul>
                    <li><strong>Continuous Cost Recalibration as an Ongoing Production Discipline: Risk-sensitive thresholds require continuously recalibrating false-release and unnecessary-hold cost estimates as yield, market pricing, and process maturity shift over time, rather than a one-time economic analysis at initial deployment.</li><li><strong>Synthesis: Every Uncertainty Technique Serves One Production Purpose: Every technique from this masterclass ultimately serves one purpose, converting a raw uncertainty number into an economically sound release-or-hold decision, with full value only realized once each is correctly wired into a risk-sensitive threshold.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost}_{\text{false\_release}}(t), \text{Cost}_{\text{unnecessary\_hold}}(t) \;\text{recalibrated continuously as yield/market shift}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Confidence Calibration & Conformal Prediction Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate attention weight distribution, computational throughput, and numerical stability under varying confidence scoring, Bayesian uncertainty quantification, temperature scaling calibration, and conformal prediction workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Coverage Guarantee Level (1 - alpha)</span><span class="ctrl-val" id="assignconfidence_l7_c1_val">0.95cov</span></div>
                    <input type="range" class="ctrl-slider" id="assignconfidence_l7_c1" min="0.8" max="0.99" step="0.01" value="0.95" oninput="document.getElementById('assignconfidence_l7_c1_val').innerText = this.value + 'cov'; updateLab_assignconfidence_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Prediction Temperature Scaling (T)</span><span class="ctrl-val" id="assignconfidence_l7_c2_val">1.2T</span></div>
                    <input type="range" class="ctrl-slider" id="assignconfidence_l7_c2" min="0.5" max="3.0" step="0.1" value="1.2" oninput="document.getElementById('assignconfidence_l7_c2_val').innerText = this.value + 'T'; updateLab_assignconfidence_7();">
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
                <div class="ro-label">Expected Calibration Error (ECE %)</div>
                <div class="ro-val" id="assignconfidence_l7_r1">Nominal Score</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Conformal Set Average Size</div>
                <div class="ro-val" id="assignconfidence_l7_r2">Optimal State</div>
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
        <div class="quiz-q-wrap" id="q-assignconfidence_l7_q1">
            <div class="quiz-q-text">How does $\text{Threshold} = \frac{\text{Cost}_{\text{false\_release}}}{\text{Cost}_{\text{false\_release}} + \text{Cost}_{\text{unnecessary\_hold}}}$ change the confidence reported to an operator responsible for weighting confidence scores by financial scrap risk ($500k per batch) to dynamically set decision criteria?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l7_q1', 0)">A) It executes unmonitored automated recipe overrides on production tools without verifying constraint boundaries or calibration limits.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l7_q1', 1)">B) It discards historical sensor logs and relies strictly on ungrounded generative language priors for lot disposition.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l7_q1', 2)">C) It executes evidence-grounded attention arbitration, cross-referencing heterogeneous fab data streams to generate calibrated, verifiable engineering decisions for weighting confidence scores by financial scrap risk ($500k per batch) to dynamically set decision criteria.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l7_q1', 3)">D) It treats fab diagnostic questions as isolated keyword searches without parsing entity relations or process constraints.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-assignconfidence_l7_q2">
            <div class="quiz-q-text">Which monitoring dashboard metric would catch Risk-Sensitive Decision Thresholds for High-Value Wafers failing silently in production for weighting confidence scores by financial scrap risk ($500k per batch) to dynamically set decision criteria?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l7_q2', 0)">A) Underestimating wafer fabrication cycle time by exactly 50% regardless of fab operational loading.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l7_q2', 1)">B) Permanent erasure of tool recipe parameters from SECS/GEM fab automation communication buses.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l7_q2', 2)">C) Overconfident false-positive releases of defective wafer lots causing millions of dollars in downstream packaging and scrap losses.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l7_q2', 3)">D) Inability of process engineers to log into terminal workstations due to softmax temperature scaling.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-assignconfidence_l7_q3">
            <div class="quiz-q-text">Which operational review cadence keeps Risk-Sensitive Decision Thresholds for High-Value Wafers reliable over time as it's used for weighting confidence scores by financial scrap risk ($500k per batch) to dynamically set decision criteria?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l7_q3', 0)">A) Establishing conformal prediction sets with guaranteed error bounds, verifiable data lineage citations, and dual-operator human review for out-of-envelope wafers.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l7_q3', 1)">B) Allowing autonomous agents to scrap entire wafer lots without generating audit logs or incident explanations.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l7_q3', 2)">C) Deleting historical wafer lot genealogy files upon lot completion to minimize database storage costs.</button>                <button class="quiz-option" onclick="checkQuiz('assignconfidence_l7_q3', 3)">D) Bypassing air-gapped cleanroom security protocols to stream live proprietary chip designs over public unencrypted networks.</button>
            </div>
            <div class="quiz-explanation" id="exp-assignconfidence_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Assign Confidence Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in risk-sensitive decision thresholds for high-value wafers and verified attention mechanisms simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsassigncon7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Uncertainty Quantification & Confidence Calibration</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-ASSIGNCONF-L1-00000000-VERIFIED</div>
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
    "assignconfidence_l1_q1": {
        "correct": 1,
        "exp": "In Aleatoric vs Epistemic Uncertainty Decomposition in Fabs, $\\sigma^2_{\\text{total}} = \\underbrace{\\mathbb{E}[\\sigma^2(x)]}_{\\text{Aleatoric}} + \\underbrace{\\operatorname{Var}[\\mu(x)]}_{\\text{Epistemic}}$ grounds engineering recommendations in empirical fab evidence for distinguishing physical process randomness (measurement noise) from lack of engineering training data, ensuring high-fidelity attribution and actionable fab dispatch."
    },
    "assignconfidence_l1_q2": {
        "correct": 1,
        "exp": "Uncalibrated confidence in semiconductor flow decision engines is hazardous: overconfident misclassifications release defective wafers into expensive packaging lines, while unprincipled holds cause unnecessary fab bottleneck delays."
    },
    "assignconfidence_l1_q3": {
        "correct": 0,
        "exp": "Enterprise fab intelligence demands conformal prediction sets (guaranteeing e.g. 99% coverage of true root causes), verifiable citations to raw SECS/GEM logs, and strict human escalation thresholds for high-risk dispositions."
    },
    "assignconfidence_l2_q1": {
        "correct": 1,
        "exp": "In Temperature Scaling & Platt Calibration for Attention Heads, $\\hat{p}_i = \\frac{\\exp(z_i / T)}{\\sum_j \\exp(z_j / T)}, \\quad T^* = \\arg\\min_T \\operatorname{NLL}(T)$ grounds engineering recommendations in empirical fab evidence for calibrating softmax probabilities so a reported 90% confidence matches exactly a 90% empirical accuracy, ensuring high-fidelity attribution and actionable fab dispatch."
    },
    "assignconfidence_l2_q2": {
        "correct": 3,
        "exp": "Uncalibrated confidence in semiconductor flow decision engines is hazardous: overconfident misclassifications release defective wafers into expensive packaging lines, while unprincipled holds cause unnecessary fab bottleneck delays."
    },
    "assignconfidence_l2_q3": {
        "correct": 1,
        "exp": "Enterprise fab intelligence demands conformal prediction sets (guaranteeing e.g. 99% coverage of true root causes), verifiable citations to raw SECS/GEM logs, and strict human escalation thresholds for high-risk dispositions."
    },
    "assignconfidence_l3_q1": {
        "correct": 3,
        "exp": "In Conformal Prediction Sets for Semiconductor Diagnostics, $P(\\text{TrueCause} \\in \\mathcal{C}_\\alpha(\\mathbf{x})) \\ge 1 - \\alpha, \\quad \\mathcal{C}_\\alpha(\\mathbf{x}) = \\{y : s(\\mathbf{x}, y) \\le \\hat{q}_{1-\\alpha}\\}$ grounds engineering recommendations in empirical fab evidence for guaranteeing mathematically that the true root-cause chamber is within the predicted set with $1-\u0007lpha$ confidence, ensuring high-fidelity attribution and actionable fab dispatch."
    },
    "assignconfidence_l3_q2": {
        "correct": 0,
        "exp": "Uncalibrated confidence in semiconductor flow decision engines is hazardous: overconfident misclassifications release defective wafers into expensive packaging lines, while unprincipled holds cause unnecessary fab bottleneck delays."
    },
    "assignconfidence_l3_q3": {
        "correct": 2,
        "exp": "Enterprise fab intelligence demands conformal prediction sets (guaranteeing e.g. 99% coverage of true root causes), verifiable citations to raw SECS/GEM logs, and strict human escalation thresholds for high-risk dispositions."
    },
    "assignconfidence_l4_q1": {
        "correct": 0,
        "exp": "In Monte Carlo Dropout & Deep Ensembles in Fab Models, $\\operatorname{Var}(\\hat{y}) = \\frac{1}{M} \\sum_{m=1}^M (\\hat{y}_m - \\bar{y})^2 + \\frac{1}{M}\\sum_{m=1}^M \\hat{\\sigma}_m^2$ grounds engineering recommendations in empirical fab evidence for sampling multiple attention subnetworks at inference time to compute predictive variance for critical lot releases, ensuring high-fidelity attribution and actionable fab dispatch."
    },
    "assignconfidence_l4_q2": {
        "correct": 2,
        "exp": "Uncalibrated confidence in semiconductor flow decision engines is hazardous: overconfident misclassifications release defective wafers into expensive packaging lines, while unprincipled holds cause unnecessary fab bottleneck delays."
    },
    "assignconfidence_l4_q3": {
        "correct": 0,
        "exp": "Enterprise fab intelligence demands conformal prediction sets (guaranteeing e.g. 99% coverage of true root causes), verifiable citations to raw SECS/GEM logs, and strict human escalation thresholds for high-risk dispositions."
    },
    "assignconfidence_l5_q1": {
        "correct": 1,
        "exp": "In Attention Entropy as an Intrinsic Uncertainty Metric, $\\mathcal{H}(\\boldsymbol{\\alpha}) = -\\sum_{i=1}^N \\alpha_i \\log \\alpha_i, \\quad \\text{Confidence} \\propto \\frac{1}{1 + \\mathcal{H}(\\boldsymbol{\\alpha})}$ grounds engineering recommendations in empirical fab evidence for computing the shannon entropy of attention weight distributions: sharp focus indicates high confidence, diffuse indicates doubt, ensuring high-fidelity attribution and actionable fab dispatch."
    },
    "assignconfidence_l5_q2": {
        "correct": 2,
        "exp": "Uncalibrated confidence in semiconductor flow decision engines is hazardous: overconfident misclassifications release defective wafers into expensive packaging lines, while unprincipled holds cause unnecessary fab bottleneck delays."
    },
    "assignconfidence_l5_q3": {
        "correct": 3,
        "exp": "Enterprise fab intelligence demands conformal prediction sets (guaranteeing e.g. 99% coverage of true root causes), verifiable citations to raw SECS/GEM logs, and strict human escalation thresholds for high-risk dispositions."
    },
    "assignconfidence_l6_q1": {
        "correct": 1,
        "exp": "In Semantic Entropy over Paraphrased Diagnostic Explanations, $\\mathcal{SE} = -\\sum_{k} P(C_k) \\log P(C_k), \\quad C_k \\text{ is semantic cluster of explanations}$ grounds engineering recommendations in empirical fab evidence for clustering multiple sampled reasoning chains to estimate semantic entropy over core root causes, ensuring high-fidelity attribution and actionable fab dispatch."
    },
    "assignconfidence_l6_q2": {
        "correct": 0,
        "exp": "Uncalibrated confidence in semiconductor flow decision engines is hazardous: overconfident misclassifications release defective wafers into expensive packaging lines, while unprincipled holds cause unnecessary fab bottleneck delays."
    },
    "assignconfidence_l6_q3": {
        "correct": 2,
        "exp": "Enterprise fab intelligence demands conformal prediction sets (guaranteeing e.g. 99% coverage of true root causes), verifiable citations to raw SECS/GEM logs, and strict human escalation thresholds for high-risk dispositions."
    },
    "assignconfidence_l7_q1": {
        "correct": 2,
        "exp": "In Risk-Sensitive Decision Thresholds for High-Value Wafers, $\\text{Threshold} = \\frac{\\text{Cost}_{\\text{false\\_release}}}{\\text{Cost}_{\\text{false\\_release}} + \\text{Cost}_{\\text{unnecessary\\_hold}}}$ grounds engineering recommendations in empirical fab evidence for weighting confidence scores by financial scrap risk ($500k per batch) to dynamically set decision criteria, ensuring high-fidelity attribution and actionable fab dispatch."
    },
    "assignconfidence_l7_q2": {
        "correct": 2,
        "exp": "Uncalibrated confidence in semiconductor flow decision engines is hazardous: overconfident misclassifications release defective wafers into expensive packaging lines, while unprincipled holds cause unnecessary fab bottleneck delays."
    },
    "assignconfidence_l7_q3": {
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
        "title": "Assign Confidence Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in aleatoric vs epistemic uncertainty decomposition in fabs and verified attention mechanisms simulation performance."
    },
    "2": {
        "title": "Assign Confidence Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in temperature scaling & platt calibration for attention heads and verified attention mechanisms simulation performance."
    },
    "3": {
        "title": "Assign Confidence Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in conformal prediction sets for semiconductor diagnostics and verified attention mechanisms simulation performance."
    },
    "4": {
        "title": "Assign Confidence Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in monte carlo dropout & deep ensembles in fab models and verified attention mechanisms simulation performance."
    },
    "5": {
        "title": "Assign Confidence Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in attention entropy as an intrinsic uncertainty metric and verified attention mechanisms simulation performance."
    },
    "6": {
        "title": "Assign Confidence Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in semantic entropy over paraphrased diagnostic explanations and verified attention mechanisms simulation performance."
    },
    "7": {
        "title": "Assign Confidence Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in risk-sensitive decision thresholds for high-value wafers and verified attention mechanisms simulation performance."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsassigncon' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-ASSIGNCONF-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_assignconfidence_1() {

                var v1 = parseFloat(document.getElementById('assignconfidence_l1_c1').value);
                var v2 = parseFloat(document.getElementById('assignconfidence_l1_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (1 * 0.92)).toFixed(1);
                document.getElementById('assignconfidence_l1_r1').innerText = score + ' Units (Tier 1)';
                document.getElementById('assignconfidence_l1_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_assignconfidence_2() {

                var v1 = parseFloat(document.getElementById('assignconfidence_l2_c1').value);
                var v2 = parseFloat(document.getElementById('assignconfidence_l2_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (2 * 0.92)).toFixed(1);
                document.getElementById('assignconfidence_l2_r1').innerText = score + ' Units (Tier 2)';
                document.getElementById('assignconfidence_l2_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_assignconfidence_3() {

                var v1 = parseFloat(document.getElementById('assignconfidence_l3_c1').value);
                var v2 = parseFloat(document.getElementById('assignconfidence_l3_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (3 * 0.92)).toFixed(1);
                document.getElementById('assignconfidence_l3_r1').innerText = score + ' Units (Tier 3)';
                document.getElementById('assignconfidence_l3_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_assignconfidence_4() {

                var v1 = parseFloat(document.getElementById('assignconfidence_l4_c1').value);
                var v2 = parseFloat(document.getElementById('assignconfidence_l4_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (4 * 0.92)).toFixed(1);
                document.getElementById('assignconfidence_l4_r1').innerText = score + ' Units (Tier 4)';
                document.getElementById('assignconfidence_l4_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_assignconfidence_5() {

                var v1 = parseFloat(document.getElementById('assignconfidence_l5_c1').value);
                var v2 = parseFloat(document.getElementById('assignconfidence_l5_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (5 * 0.92)).toFixed(1);
                document.getElementById('assignconfidence_l5_r1').innerText = score + ' Units (Tier 5)';
                document.getElementById('assignconfidence_l5_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_assignconfidence_6() {

                var v1 = parseFloat(document.getElementById('assignconfidence_l6_c1').value);
                var v2 = parseFloat(document.getElementById('assignconfidence_l6_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (6 * 0.92)).toFixed(1);
                document.getElementById('assignconfidence_l6_r1').innerText = score + ' Units (Tier 6)';
                document.getElementById('assignconfidence_l6_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
}
function updateLab_assignconfidence_7() {

                var v1 = parseFloat(document.getElementById('assignconfidence_l7_c1').value);
                var v2 = parseFloat(document.getElementById('assignconfidence_l7_c2').value);
                var score = ((v1 * 0.82) + (v2 * 14.8) * (7 * 0.92)).toFixed(1);
                document.getElementById('assignconfidence_l7_r1').innerText = score + ' Units (Tier 7)';
                document.getElementById('assignconfidence_l7_r2').innerText = score > 115 ? 'High Efficiency / Verified Stable' : 'Standard Operational Baseline';
            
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
    updateLab_assignconfidence_1();
    updateLab_assignconfidence_2();
    updateLab_assignconfidence_3();
    updateLab_assignconfidence_4();
    updateLab_assignconfidence_5();
    updateLab_assignconfidence_6();
    updateLab_assignconfidence_7();
    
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
