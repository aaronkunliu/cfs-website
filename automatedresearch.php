<?php
// CFS Automated research
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automated research | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automated research: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. Generating hypotheses, designing experiments, analyzing results, reading literature, and proposing subsequent research.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/automatedresearch.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automated research | CFS Masterclasses">
    <meta property="og:description" content="Generating hypotheses, designing experiments, analyzing results, reading literature, and proposing subsequent research.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/automatedresearch.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/automatedresearch.php" style="color: #76b900; font-weight: 700;">Automated research <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> CFS RSI Masterclass • 7 Academic Tiers
    </div>
    <h1>Automated research</h1>
    <p>Generating hypotheses, designing experiments, analyzing results, reading literature, and proposing subsequent research.</p>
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

<!-- LEVEL 1: SCIENTIFIC LITERATURE INGESTION & CITATION GRAPHS (TIER 1) -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Scientific Literature Ingestion & Citation Graphs (Tier 1)</div>
            <div class="level-subtitle">Parsing arXiv PDFs, extracting LaTeX formulas, and constructing bibliometric knowledge graphs.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Foundations of Scientific Literature Ingestion & Citation Graphs</h3>
                <p>Scientific literature ingestion parses published papers into structured representations an automated system can reason over, while the citation graph built from each paper's references captures the network of intellectual dependency connecting one finding to the prior work it builds upon.</p>
                <p>This graph structure lets an automated research system trace an idea's lineage backward through the papers that inspired it and forward through the papers that later cited and extended it, a navigational capability a flat, unstructured collection of paper text alone could never provide.</p>
                <ul>
                    <li>Structured Paper Parsing: Parsing published papers into structured representations an automated system can reason over.</li><li>Citation Network Construction: Building a citation graph capturing the network of intellectual dependency between papers.</li><li>Backward Lineage Tracing: Tracing an idea's lineage backward through the papers that inspired it.</li><li>Forward Extension Tracing: Tracing forward through papers that later cited and extended the original finding.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Citation graphs enable bidirectional idea-lineage tracing text alone cannot}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Algorithmic Mechanics & Implementation of Scientific Literature Ingestion & Citation Graphs</h3>
                <p>Implementing literature ingestion at scale requires extracting structured claims, methods, and results from unstructured paper text, a natural language processing challenge compounded by the fact that scientific writing style, notation, and terminology vary significantly across different research fields and even across different sub-communities within one field.</p>
                <p>Building the citation graph itself requires resolving reference ambiguity, since the same paper can be cited with slightly different formatting, abbreviated titles, or author name variants across different citing papers, and failing to resolve these variants correctly fragments what should be one graph node into several disconnected ones.</p>
                <ul>
                    <li>Unstructured-to-Structured Extraction: Extracting structured claims, methods, and results from unstructured paper text.</li><li>Cross-Field Style Variation: Compounding the extraction challenge through varying writing style and terminology across fields.</li><li>Reference Ambiguity Resolution: Resolving reference ambiguity from formatting and naming variants across citing papers.</li><li>Graph Fragmentation Risk: Risking fragmenting one true graph node into several disconnected nodes from unresolved variants.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Reference resolution prevents graph fragmentation across citation variants}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Production Engineering, Failure Modes & Safety for Scientific Literature Ingestion & Citation Graphs</h3>
                <p>Production literature ingestion systems must handle paywalled or access-restricted papers gracefully, since an automated research system that silently skips restricted content without flagging the gap can draw conclusions from an incomplete literature base without ever surfacing that limitation to a human reviewer.</p>
                <p>Safety considerations require citing claims back to their specific source passage rather than to a paper as a whole, since attributing a specific claim only at the paper level makes it difficult to verify later whether the automated system's interpretation of that claim actually matches what the source paper said.</p>
                <ul>
                    <li>Access-Restriction Handling: Handling paywalled or access-restricted papers gracefully without silent gaps.</li><li>Silent-Gap Risk: Risking drawing conclusions from an incomplete literature base without surfacing the limitation.</li><li>Passage-Level Citation Requirement: Requiring citing claims back to their specific source passage, not just the paper as a whole.</li><li>Interpretation Verifiability: Making later verification of claim interpretation difficult without passage-level attribution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Passage-level citation enables verification that paper-level citation cannot}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Autonomous Scientific Hypothesis & Experiment Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, improvement velocity, and system stability under varying AI scientists, automated hypothesis generation, and experimental design workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Literature Sample Depth (k-papers)</span><span class="ctrl-val" id="automatedresearch_l1_c1_val">25k</span></div>
                    <input type="range" class="ctrl-slider" id="automatedresearch_l1_c1" min="5" max="100" step="5" value="25" oninput="document.getElementById('automatedresearch_l1_c1_val').innerText = this.value + 'k'; updateLab_automatedresearch_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Experimental Trials per Hypothesis</span><span class="ctrl-val" id="automatedresearch_l1_c2_val">50trials</span></div>
                    <input type="range" class="ctrl-slider" id="automatedresearch_l1_c2" min="10" max="200" step="10" value="50" oninput="document.getElementById('automatedresearch_l1_c2_val').innerText = this.value + 'trials'; updateLab_automatedresearch_1();">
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
                <div class="ro-label">Novelty Index Score</div>
                <div class="ro-val" id="automatedresearch_l1_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hypothesis Validation P-Value</div>
                <div class="ro-val" id="automatedresearch_l1_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-automatedresearch_l1_q1">
            <div class="quiz-q-text">In the context of Automated research at Level 1, what is the primary architectural objective of Scientific Literature Ingestion & Citation Graphs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l1_q1', 0)">A) Scientific Literature Ingestion & Citation Graphs (Tier 1) exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l1_q1', 1)">B) Assuming Scientific Literature Ingestion & Citation Graphs (Tier 1) behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l1_q1', 2)">C) Treating Scientific Literature Ingestion & Citation Graphs (Tier 1) as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Scientific Literature Ingestion & Citation Graphs (Tier 1) without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automatedresearch_l1_q2">
            <div class="quiz-q-text">Which of the following describes a critical failure mode when deploying unconstrained Scientific Literature Ingestion & Citation Graphs in autonomous systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l1_q2', 0)">A) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l1_q2', 1)">B) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l1_q2', 2)">C) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automatedresearch_l1_q3">
            <div class="quiz-q-text">How does Level 1 engineering in Automated research balance improvement velocity against systemic safety?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l1_q3', 0)">A) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l1_q3', 1)">B) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l1_q3', 2)">C) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automated research Level 1 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in scientific literature ingestion & citation graphs and verified recursive self-improvement simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautores1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: HYPOTHESIS GENERATION & NOVELTY SCORING (TIER 2) -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Hypothesis Generation & Novelty Scoring (Tier 2)</div>
            <div class="level-subtitle">Formulating scientifically falsifiable hypotheses scored against prior art embeddings.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Foundations of Hypothesis Generation & Novelty Scoring</h3>
                <p>Hypothesis generation produces candidate research questions or proposed explanations worth investigating, while novelty scoring evaluates each candidate against the existing literature to estimate how much a given hypothesis would actually add beyond what's already established.</p>
                <p>These two capabilities must work together rather than independently, since a hypothesis-generation system that produces plausible-sounding ideas without novelty filtering would waste downstream experimental resources rediscovering results the literature already contains.</p>
                <ul>
                    <li>Candidate Question Production: Producing candidate research questions or proposed explanations worth investigating.</li><li>Literature-Relative Novelty Evaluation: Evaluating each candidate against existing literature to estimate genuine novelty.</li><li>Joint Operation Necessity: Requiring generation and scoring work together rather than independently.</li><li>Resource-Waste Prevention: Preventing wasted downstream experimental resources rediscovering already-established results.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Novelty scoring must gate hypothesis generation to avoid rediscovery}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Algorithmic Mechanics & Implementation of Hypothesis Generation & Novelty Scoring</h3>
                <p>Implementing novelty scoring typically embeds a candidate hypothesis into the same representation space as the literature corpus's existing claims, then measures the candidate's distance from its nearest established neighbors, a low distance signaling the hypothesis closely resembles something already published.</p>
                <p>Generating genuinely novel hypotheses rather than superficially-rephrased existing ones requires the generation mechanism itself to explore combinations of existing concepts that haven't been previously connected, rather than simply paraphrasing a single existing finding in different words.</p>
                <ul>
                    <li>Embedding-Space Distance Measurement: Embedding a hypothesis and measuring distance from nearest established literature claims.</li><li>Low-Distance Resemblance Signal: Signaling close resemblance to published work through low embedding distance.</li><li>Combinatorial Exploration Requirement: Requiring exploration of concept combinations not previously connected.</li><li>Rephrasing-vs-Genuine-Novelty Distinction: Distinguishing superficial rephrasing from genuinely novel conceptual combination.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Novelty scoring measures embedding distance from nearest literature claim}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Production Engineering, Failure Modes & Safety for Hypothesis Generation & Novelty Scoring</h3>
                <p>Production hypothesis generation systems must guard against generating hypotheses that sound superficially plausible and well-cited but rest on a subtly flawed logical connection between the cited prior work and the proposed new claim, a failure mode that surface-level novelty scoring alone wouldn't catch.</p>
                <p>Safety review requires a human domain expert to validate not just a hypothesis's novelty score but its actual scientific soundness before any downstream experimental resources are committed to testing it, since an automated system's confidence in a hypothesis doesn't guarantee that hypothesis is actually testable or correct.</p>
                <ul>
                    <li>Superficially-Plausible Flaw Risk: Generating hypotheses that sound plausible but rest on a subtly flawed logical connection.</li><li>Novelty-Score Blind Spot: Representing a failure mode surface-level novelty scoring alone wouldn't catch.</li><li>Human Soundness Validation Requirement: Requiring human domain expert validation of scientific soundness before resource commitment.</li><li>Confidence-Correctness Gap: Recognizing automated confidence doesn't guarantee a hypothesis is testable or correct.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Human validation of soundness must precede resource-committing experiments}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Autonomous Scientific Hypothesis & Experiment Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, improvement velocity, and system stability under varying AI scientists, automated hypothesis generation, and experimental design workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Literature Sample Depth (k-papers)</span><span class="ctrl-val" id="automatedresearch_l2_c1_val">25k</span></div>
                    <input type="range" class="ctrl-slider" id="automatedresearch_l2_c1" min="5" max="100" step="5" value="25" oninput="document.getElementById('automatedresearch_l2_c1_val').innerText = this.value + 'k'; updateLab_automatedresearch_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Experimental Trials per Hypothesis</span><span class="ctrl-val" id="automatedresearch_l2_c2_val">50trials</span></div>
                    <input type="range" class="ctrl-slider" id="automatedresearch_l2_c2" min="10" max="200" step="10" value="50" oninput="document.getElementById('automatedresearch_l2_c2_val').innerText = this.value + 'trials'; updateLab_automatedresearch_2();">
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
                <div class="ro-label">Novelty Index Score</div>
                <div class="ro-val" id="automatedresearch_l2_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hypothesis Validation P-Value</div>
                <div class="ro-val" id="automatedresearch_l2_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-automatedresearch_l2_q1">
            <div class="quiz-q-text">In the context of Automated research at Level 2, what is the primary architectural objective of Hypothesis Generation & Novelty Scoring?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l2_q1', 0)">A) Getting Hypothesis Generation & Novelty Scoring (Tier 2) right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l2_q1', 1)">B) Deferring Hypothesis Generation & Novelty Scoring (Tier 2) validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l2_q1', 2)">C) Assuming Hypothesis Generation & Novelty Scoring (Tier 2) integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l2_q1', 3)">D) Skipping cross-functional review of Hypothesis Generation & Novelty Scoring (Tier 2) since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automatedresearch_l2_q2">
            <div class="quiz-q-text">Which of the following describes a critical failure mode when deploying unconstrained Hypothesis Generation & Novelty Scoring in autonomous systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l2_q2', 0)">A) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l2_q2', 1)">B) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l2_q2', 2)">C) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automatedresearch_l2_q3">
            <div class="quiz-q-text">How does Level 2 engineering in Automated research balance improvement velocity against systemic safety?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l2_q3', 0)">A) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l2_q3', 1)">B) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l2_q3', 2)">C) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automated research Level 2 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in hypothesis generation & novelty scoring and verified recursive self-improvement simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautores2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: EXPERIMENTAL DESIGN & VARIABLE ISOLATION (TIER 3) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Experimental Design & Variable Isolation (Tier 3)</div>
            <div class="level-subtitle">Constructing randomized controlled trials and factorial parameter grids to test hypotheses.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Foundations of Experimental Design & Variable Isolation</h3>
                <p>Experimental design converts a research hypothesis into a concrete, testable procedure, while variable isolation specifically ensures that procedure changes only the one factor the hypothesis concerns, holding every other potentially-confounding factor constant so any observed effect can be attributed to the isolated variable alone.</p>
                <p>Automated experimental design systems must reason explicitly about which factors are confounding versus which are genuinely irrelevant to the hypothesis being tested, a distinction that requires domain knowledge beyond simply knowing the hypothesis's stated variables.</p>
                <ul>
                    <li>Hypothesis-to-Procedure Conversion: Converting a research hypothesis into a concrete, testable procedure.</li><li>Single-Variable Isolation: Ensuring the procedure changes only the one factor the hypothesis concerns.</li><li>Confound Control: Holding every other potentially-confounding factor constant during the designed procedure.</li><li>Confound-vs-Irrelevant Distinction: Requiring domain knowledge to distinguish genuine confounds from irrelevant factors.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Variable isolation requires domain knowledge beyond the hypothesis\'s stated terms}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Algorithmic Mechanics & Implementation of Experimental Design & Variable Isolation</h3>
                <p>Implementing automated experimental design requires encoding domain-specific constraints on what variables can realistically be controlled versus which ones are inherently entangled with others in a given experimental system, since a design that assumes perfect independent control over variables that are physically coupled will produce an uninterpretable result.</p>
                <p>Generating a valid control condition alongside the treatment condition is equally critical, since without a properly matched control, any observed difference between conditions could reflect the specific experimental setup rather than the hypothesized causal effect the experiment was meant to isolate.</p>
                <ul>
                    <li>Domain-Specific Constraint Encoding: Encoding domain-specific constraints on what variables can realistically be controlled.</li><li>Physically-Coupled Variable Risk: Risking an uninterpretable result from assuming independent control over physically coupled variables.</li><li>Matched Control Generation: Generating a valid, properly matched control condition alongside the treatment condition.</li><li>Setup-Artifact Prevention: Preventing observed differences from reflecting setup artifacts rather than the hypothesized effect.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Valid experimental design requires matched controls and coupling-aware constraints}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Production Engineering, Failure Modes & Safety for Experimental Design & Variable Isolation</h3>
                <p>Production experimental design systems must flag when a proposed experiment would require resources, time, or risk exceeding predetermined safety or budget thresholds, rather than autonomously executing an expensive or potentially hazardous experimental protocol without human sign-off.</p>
                <p>Safety review specifically requires verifying that an automatically-generated experimental protocol doesn't inadvertently propose an unsafe procedure, such as combining reagents or conditions whose interaction the automated design system failed to recognize as hazardous, before any physical or computational resources execute that protocol.</p>
                <ul>
                    <li>Threshold-Based Flagging: Flagging experiments exceeding predetermined resource, time, or risk thresholds.</li><li>Human Sign-Off Requirement: Requiring human sign-off rather than autonomous execution of expensive or hazardous protocols.</li><li>Hazard Recognition Verification: Verifying a protocol doesn't propose unsafe reagent or condition combinations.</li><li>Pre-Execution Safety Review: Requiring safety review before any physical or computational resources execute the protocol.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Hazardous or costly protocols require human sign-off before execution}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Autonomous Scientific Hypothesis & Experiment Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, improvement velocity, and system stability under varying AI scientists, automated hypothesis generation, and experimental design workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Literature Sample Depth (k-papers)</span><span class="ctrl-val" id="automatedresearch_l3_c1_val">25k</span></div>
                    <input type="range" class="ctrl-slider" id="automatedresearch_l3_c1" min="5" max="100" step="5" value="25" oninput="document.getElementById('automatedresearch_l3_c1_val').innerText = this.value + 'k'; updateLab_automatedresearch_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Experimental Trials per Hypothesis</span><span class="ctrl-val" id="automatedresearch_l3_c2_val">50trials</span></div>
                    <input type="range" class="ctrl-slider" id="automatedresearch_l3_c2" min="10" max="200" step="10" value="50" oninput="document.getElementById('automatedresearch_l3_c2_val').innerText = this.value + 'trials'; updateLab_automatedresearch_3();">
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
                <div class="ro-label">Novelty Index Score</div>
                <div class="ro-val" id="automatedresearch_l3_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hypothesis Validation P-Value</div>
                <div class="ro-val" id="automatedresearch_l3_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-automatedresearch_l3_q1">
            <div class="quiz-q-text">In the context of Automated research at Level 3, what is the primary architectural objective of Experimental Design & Variable Isolation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l3_q1', 0)">A) Experimental Design & Variable Isolation (Tier 3) succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l3_q1', 1)">B) Qualifying Experimental Design & Variable Isolation (Tier 3) only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l3_q1', 2)">C) Treating a marginal pass on Experimental Design & Variable Isolation (Tier 3) as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l3_q1', 3)">D) Assuming Experimental Design & Variable Isolation (Tier 3) constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automatedresearch_l3_q2">
            <div class="quiz-q-text">Which of the following describes a critical failure mode when deploying unconstrained Experimental Design & Variable Isolation in autonomous systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l3_q2', 0)">A) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l3_q2', 1)">B) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l3_q2', 2)">C) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automatedresearch_l3_q3">
            <div class="quiz-q-text">How does Level 3 engineering in Automated research balance improvement velocity against systemic safety?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l3_q3', 0)">A) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l3_q3', 1)">B) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l3_q3', 2)">C) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automated research Level 3 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in experimental design & variable isolation and verified recursive self-improvement simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautores3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: AUTOMATED CODE & DRY-LAB EXECUTION (TIER 4) -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate B.S. Core</div>
            <div class="level-title">Automated Code & Dry-Lab Execution (Tier 4)</div>
            <div class="level-subtitle">Writing, containerizing, and running scientific simulation scripts across GPU clusters.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Foundations of Automated Code & Dry-Lab Execution</h3>
                <p>Automated code execution runs computational experiments, simulations, or data analyses the research hypothesis requires, while dry-lab execution extends this to in-silico experiments that substitute computational modeling for a physical laboratory procedure when such substitution is scientifically valid.</p>
                <p>Both execution modes let an automated research system test a hypothesis's predictions without requiring a human to manually run each experiment, dramatically increasing the throughput of hypotheses that can be tested per unit of researcher time invested.</p>
                <ul>
                    <li>Computational Experiment Execution: Running computational experiments, simulations, or analyses the hypothesis requires.</li><li>In-Silico Substitution: Substituting computational modeling for physical laboratory procedure when scientifically valid.</li><li>Manual-Execution Elimination: Letting the system test predictions without requiring a human to manually run each experiment.</li><li>Throughput Increase: Dramatically increasing testable-hypothesis throughput per unit of researcher time invested.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Automated execution increases hypothesis-testing throughput per researcher-hour}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Algorithmic Mechanics & Implementation of Automated Code & Dry-Lab Execution</h3>
                <p>Implementing automated code execution requires sandboxing, since code generated or selected by an automated system to run a computational experiment must execute in an isolated environment that prevents any unintended side effect from affecting systems beyond the specific experiment being run.</p>
                <p>Dry-lab simulation fidelity must be validated against known experimental results before being trusted for novel hypothesis testing, since a simulation model that hasn't been benchmarked against real experimental outcomes provides no guarantee its predictions for an untested hypothesis will actually hold in a real physical system.</p>
                <ul>
                    <li>Mandatory Sandboxing: Requiring execution in an isolated environment preventing unintended side effects.</li><li>Side-Effect Containment: Preventing side effects from affecting systems beyond the specific experiment being run.</li><li>Fidelity Validation Against Known Results: Validating dry-lab simulation fidelity against known experimental results first.</li><li>Untested-Hypothesis Prediction Risk: Risking unreliable predictions for novel hypotheses without prior fidelity validation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Simulation fidelity must be validated against known results before novel use}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Production Engineering, Failure Modes & Safety for Automated Code & Dry-Lab Execution</h3>
                <p>Production automated execution systems must contain and limit resource consumption explicitly, since an automated system generating and running its own computational experiments without resource bounds could inadvertently launch a computation that monopolizes shared infrastructure or runs indefinitely without producing a useful result.</p>
                <p>Safety requires logging every executed experiment's full provenance, code version, input parameters, and environment, since a later safety or reproducibility review depends on being able to reconstruct exactly what an automated system actually ran, not merely what it was instructed or intended to run.</p>
                <ul>
                    <li>Explicit Resource Bounding: Containing and limiting resource consumption explicitly to prevent runaway computation.</li><li>Shared-Infrastructure Monopolization Risk: Risking an unbounded computation monopolizing shared infrastructure indefinitely.</li><li>Full Provenance Logging: Logging every executed experiment's code version, input parameters, and environment.</li><li>Reconstruction Capability Requirement: Requiring the ability to reconstruct exactly what was actually run, not just intended.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Resource bounding and full provenance logging both gate production execution}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Autonomous Scientific Hypothesis & Experiment Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, improvement velocity, and system stability under varying AI scientists, automated hypothesis generation, and experimental design workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Literature Sample Depth (k-papers)</span><span class="ctrl-val" id="automatedresearch_l4_c1_val">25k</span></div>
                    <input type="range" class="ctrl-slider" id="automatedresearch_l4_c1" min="5" max="100" step="5" value="25" oninput="document.getElementById('automatedresearch_l4_c1_val').innerText = this.value + 'k'; updateLab_automatedresearch_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Experimental Trials per Hypothesis</span><span class="ctrl-val" id="automatedresearch_l4_c2_val">50trials</span></div>
                    <input type="range" class="ctrl-slider" id="automatedresearch_l4_c2" min="10" max="200" step="10" value="50" oninput="document.getElementById('automatedresearch_l4_c2_val').innerText = this.value + 'trials'; updateLab_automatedresearch_4();">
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
                <div class="ro-label">Novelty Index Score</div>
                <div class="ro-val" id="automatedresearch_l4_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hypothesis Validation P-Value</div>
                <div class="ro-val" id="automatedresearch_l4_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-automatedresearch_l4_q1">
            <div class="quiz-q-text">In the context of Automated research at Level 4, what is the primary architectural objective of Automated Code & Dry-Lab Execution?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l4_q1', 0)">A) The core engineering purpose of Automated Code & Dry-Lab Execution (Tier 4) is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l4_q1', 1)">B) Setting design margin for Automated Code & Dry-Lab Execution (Tier 4) from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l4_q1', 2)">C) Assuming the physical limit governing Automated Code & Dry-Lab Execution (Tier 4) never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l4_q1', 3)">D) Treating Automated Code & Dry-Lab Execution (Tier 4) margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automatedresearch_l4_q2">
            <div class="quiz-q-text">Which of the following describes a critical failure mode when deploying unconstrained Automated Code & Dry-Lab Execution in autonomous systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l4_q2', 0)">A) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l4_q2', 1)">B) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l4_q2', 2)">C) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l4_q2', 3)">D) Skipping the verification step because the formula 'looks right' dimensionally.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automatedresearch_l4_q3">
            <div class="quiz-q-text">How does Level 4 engineering in Automated research balance improvement velocity against systemic safety?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l4_q3', 0)">A) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l4_q3', 1)">B) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l4_q3', 2)">C) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l4_q3', 3)">D) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automated research Level 4 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in automated code & dry-lab execution and verified recursive self-improvement simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautores4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: STATISTICAL SIGNIFICANCE & CAUSAL INFERENCE (TIER 5) -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's M.S. Advanced Systems</div>
            <div class="level-title">Statistical Significance & Causal Inference (Tier 5)</div>
            <div class="level-subtitle">Automated p-value computation, effect size estimation, and causal DAG validation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Foundations of Statistical Significance & Causal Inference</h3>
                <p>Statistical significance testing quantifies whether an observed experimental result is likely to reflect a genuine effect or could plausibly have arisen from random chance alone, while causal inference goes further, attempting to establish that the hypothesized factor actually caused the observed outcome rather than merely correlating with it.</p>
                <p>An automated research system must apply both rigorously, since statistical significance alone, without causal reasoning, can mislead when an observed correlation arises from a confounding variable the significance test itself has no way to detect or rule out.</p>
                <ul>
                    <li>Chance-vs-Genuine-Effect Quantification: Quantifying whether an observed result reflects a genuine effect or random chance.</li><li>Correlation-to-Causation Extension: Extending beyond correlation to attempt establishing actual causation.</li><li>Confounding-Variable Blind Spot: Risking misleading conclusions from confounding variables significance testing alone can't detect.</li><li>Dual Rigor Requirement: Requiring both statistical significance and causal reasoning applied rigorously together.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Statistical significance alone cannot rule out confounding variables}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Algorithmic Mechanics & Implementation of Statistical Significance & Causal Inference</h3>
                <p>Implementing automated causal inference typically requires either a randomized experimental design that breaks the link between a confounding variable and the treatment assignment, or, when randomization isn't feasible, statistical techniques like instrumental variables or propensity score matching that attempt to approximate randomization's confound-control benefit from observational data alone.</p>
                <p>Correctly selecting which causal inference technique applies to a given experimental setup requires the automated system to reason about the specific causal structure connecting variables in that domain, a reasoning step that goes well beyond simply running a generic statistical test on whatever data happens to be available.</p>
                <ul>
                    <li>Randomization-Based Confound Breaking: Using randomized design to break the link between confounders and treatment assignment.</li><li>Observational-Data Alternative Techniques: Using instrumental variables or propensity matching when randomization isn't feasible.</li><li>Causal-Structure Reasoning Requirement: Requiring reasoning about the specific causal structure connecting domain variables.</li><li>Beyond Generic Statistical Testing: Going well beyond running a generic statistical test on available data alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Causal technique selection requires reasoning about domain causal structure}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Production Engineering, Failure Modes & Safety for Statistical Significance & Causal Inference</h3>
                <p>Production statistical analysis pipelines must guard against multiple-comparisons inflation, where testing many hypotheses simultaneously increases the chance that at least one shows apparent significance purely by chance, a risk that grows specifically as an automated system's hypothesis-generation throughput increases.</p>
                <p>Safety review requires verifying that reported statistical conclusions account for this multiple-testing correction explicitly, since an automated discovery system testing thousands of hypotheses that doesn't correct for this effect will systematically overstate how many of its findings represent genuine, reproducible discoveries.</p>
                <ul>
                    <li>Multiple-Comparisons Inflation Risk: Increasing the chance of apparent significance purely by chance when testing many hypotheses.</li><li>Throughput-Scaling Risk: Growing this risk specifically as an automated system's hypothesis-generation throughput increases.</li><li>Explicit Correction Verification: Requiring verification that reported conclusions account for multiple-testing correction.</li><li>Overstated-Discovery Risk: Systematically overstating genuine discovery rate without this correction at high testing volume.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{High-throughput testing requires multiple-comparisons correction to avoid overstatement}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Autonomous Scientific Hypothesis & Experiment Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, improvement velocity, and system stability under varying AI scientists, automated hypothesis generation, and experimental design workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Literature Sample Depth (k-papers)</span><span class="ctrl-val" id="automatedresearch_l5_c1_val">25k</span></div>
                    <input type="range" class="ctrl-slider" id="automatedresearch_l5_c1" min="5" max="100" step="5" value="25" oninput="document.getElementById('automatedresearch_l5_c1_val').innerText = this.value + 'k'; updateLab_automatedresearch_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Experimental Trials per Hypothesis</span><span class="ctrl-val" id="automatedresearch_l5_c2_val">50trials</span></div>
                    <input type="range" class="ctrl-slider" id="automatedresearch_l5_c2" min="10" max="200" step="10" value="50" oninput="document.getElementById('automatedresearch_l5_c2_val').innerText = this.value + 'trials'; updateLab_automatedresearch_5();">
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
                <div class="ro-label">Novelty Index Score</div>
                <div class="ro-val" id="automatedresearch_l5_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hypothesis Validation P-Value</div>
                <div class="ro-val" id="automatedresearch_l5_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-automatedresearch_l5_q1">
            <div class="quiz-q-text">In the context of Automated research at Level 5, what is the primary architectural objective of Statistical Significance & Causal Inference?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l5_q1', 0)">A) Statistical Significance & Causal Inference (Tier 5) integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l5_q1', 1)">B) Characterizing Statistical Significance & Causal Inference (Tier 5) interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l5_q1', 2)">C) Assuming Statistical Significance & Causal Inference (Tier 5) integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l5_q1', 3)">D) Validating Statistical Significance & Causal Inference (Tier 5) interfaces against a different process revision than what ships to production.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automatedresearch_l5_q2">
            <div class="quiz-q-text">Which of the following describes a critical failure mode when deploying unconstrained Statistical Significance & Causal Inference in autonomous systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l5_q2', 0)">A) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l5_q2', 1)">B) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l5_q2', 2)">C) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automatedresearch_l5_q3">
            <div class="quiz-q-text">How does Level 5 engineering in Automated research balance improvement velocity against systemic safety?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l5_q3', 0)">A) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l5_q3', 1)">B) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l5_q3', 2)">C) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automated research Level 5 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in statistical significance & causal inference and verified recursive self-improvement simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautores5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: AUTOMATED MANUSCRIPT WRITING & PEER REVIEW (TIER 6) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral / Ph.D. Research</div>
            <div class="level-title">Automated Manuscript Writing & Peer Review (Tier 6)</div>
            <div class="level-subtitle">Synthesizing publication-grade LaTeX papers with auto-generated charts and peer critiques.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Foundations of Automated Manuscript Writing & Peer Review</h3>
                <p>Automated manuscript writing drafts a scientific paper's text, figures, and structured argument from a completed experiment's results, while automated peer review evaluates a manuscript's methodology, claims, and evidence quality in a manner analogous to a human reviewer's critical assessment.</p>
                <p>Both capabilities together close the loop from hypothesis through to a publishable, critically-reviewed scientific contribution, but each introduces its own distinct risk: writing can overstate findings persuasively, while review can either miss a genuine flaw or reject a genuinely sound contribution incorrectly.</p>
                <ul>
                    <li>Results-to-Manuscript Drafting: Drafting a paper's text, figures, and argument from completed experimental results.</li><li>Critical-Assessment-Analogous Review: Evaluating methodology, claims, and evidence quality analogous to human review.</li><li>Full Loop Closure: Closing the loop from hypothesis through publishable, critically-reviewed contribution.</li><li>Distinct Dual Risks: Risking persuasive overstatement from writing and missed flaws or incorrect rejection from review.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Automated writing and review each introduce distinct, opposite risks}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Algorithmic Mechanics & Implementation of Automated Manuscript Writing & Peer Review</h3>
                <p>Implementing automated manuscript writing requires grounding every claim in the paper text directly to the specific experimental result that supports it, preventing the writing system from generating a persuasive-sounding claim that overstates what the underlying data actually demonstrated.</p>
                <p>Automated peer review implementation requires the reviewing model to check methodology rigor, statistical validity, and novelty against the literature independently of the writing model that drafted the manuscript, since using the same model for both writing and reviewing risks the review inheriting the same blind spots the writing process had.</p>
                <ul>
                    <li>Claim-to-Result Grounding: Grounding every written claim directly to the specific experimental result that supports it.</li><li>Overstatement Prevention: Preventing generation of persuasive claims that overstate what the data actually demonstrated.</li><li>Independent Review Model Requirement: Requiring the reviewing model operate independently of the writing model.</li><li>Shared-Blind-Spot Risk: Risking review inheriting the same blind spots as writing if the same model performs both.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Independent review and writing models avoid shared blind-spot inheritance}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Production Engineering, Failure Modes & Safety for Automated Manuscript Writing & Peer Review</h3>
                <p>Production manuscript systems must flag any generated claim lacking direct grounding in the underlying experimental data before manuscript submission, since a plausible-sounding but ungrounded claim slipping through into a published paper represents exactly the kind of error that damages scientific credibility most severely.</p>
                <p>Safety and integrity review requires human oversight of the full writing-and-review pipeline before any automated manuscript reaches actual submission or public dissemination, since the consequences of an automated system publishing a flawed or fabricated scientific claim extend well beyond the research system itself into the broader scientific record.</p>
                <ul>
                    <li>Pre-Submission Grounding Flagging: Flagging any claim lacking direct grounding in experimental data before submission.</li><li>Credibility-Damage Severity: Representing the kind of error that damages scientific credibility most severely if it slips through.</li><li>Mandatory Human Oversight: Requiring human oversight of the full pipeline before actual submission or dissemination.</li><li>Broader-Record Consequence: Extending consequences beyond the research system into the broader scientific record.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Human oversight is mandatory before any automated manuscript reaches the record}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Autonomous Scientific Hypothesis & Experiment Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, improvement velocity, and system stability under varying AI scientists, automated hypothesis generation, and experimental design workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Literature Sample Depth (k-papers)</span><span class="ctrl-val" id="automatedresearch_l6_c1_val">25k</span></div>
                    <input type="range" class="ctrl-slider" id="automatedresearch_l6_c1" min="5" max="100" step="5" value="25" oninput="document.getElementById('automatedresearch_l6_c1_val').innerText = this.value + 'k'; updateLab_automatedresearch_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Experimental Trials per Hypothesis</span><span class="ctrl-val" id="automatedresearch_l6_c2_val">50trials</span></div>
                    <input type="range" class="ctrl-slider" id="automatedresearch_l6_c2" min="10" max="200" step="10" value="50" oninput="document.getElementById('automatedresearch_l6_c2_val').innerText = this.value + 'trials'; updateLab_automatedresearch_6();">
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
                <div class="ro-label">Novelty Index Score</div>
                <div class="ro-val" id="automatedresearch_l6_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hypothesis Validation P-Value</div>
                <div class="ro-val" id="automatedresearch_l6_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-automatedresearch_l6_q1">
            <div class="quiz-q-text">In the context of Automated research at Level 6, what is the primary architectural objective of Automated Manuscript Writing & Peer Review?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l6_q1', 0)">A) Mastering Automated Manuscript Writing & Peer Review (Tier 6) means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l6_q1', 1)">B) Relying exclusively on post-failure analysis of Automated Manuscript Writing & Peer Review (Tier 6) rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l6_q1', 2)">C) Assuming Automated Manuscript Writing & Peer Review (Tier 6)'s qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l6_q1', 3)">D) Treating edge-of-envelope behavior in Automated Manuscript Writing & Peer Review (Tier 6) as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automatedresearch_l6_q2">
            <div class="quiz-q-text">Which of the following describes a critical failure mode when deploying unconstrained Automated Manuscript Writing & Peer Review in autonomous systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l6_q2', 0)">A) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l6_q2', 1)">B) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l6_q2', 2)">C) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automatedresearch_l6_q3">
            <div class="quiz-q-text">How does Level 6 engineering in Automated research balance improvement velocity against systemic safety?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l6_q3', 0)">A) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l6_q3', 1)">B) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l6_q3', 2)">C) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automated research Level 6 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in automated manuscript writing & peer review and verified recursive self-improvement simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautores6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: AUTONOMOUS DISCOVERY ENGINES (THE AI SCIENTIST) (TIER 7) -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Distinguished Industry Fellow</div>
            <div class="level-title">Autonomous Discovery Engines (The AI Scientist) (Tier 7)</div>
            <div class="level-subtitle">Continuous closed-loop research engines discovering new physics, materials, and algorithms.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Foundations of Autonomous Discovery Engines (The AI Scientist)</h3>
                <p>An autonomous discovery engine, sometimes called an AI scientist, integrates literature ingestion, hypothesis generation, experimental design, execution, statistical analysis, and manuscript writing into one continuously-operating pipeline capable of pursuing a scientific research program with minimal step-by-step human direction.</p>
                <p>Building this integrated system requires every capability covered earlier on this page to interoperate reliably, since a weakness or failure mode in any single stage, flawed novelty scoring, unsafe experimental design, or ungrounded manuscript claims, propagates forward and can compromise the scientific validity of the entire discovery pipeline's output.</p>
                <ul>
                    <li>Full-Pipeline Integration: Integrating literature ingestion through manuscript writing into one continuously-operating pipeline.</li><li>Minimal-Direction Operation: Pursuing a research program with minimal step-by-step human direction.</li><li>Reliable Interoperation Requirement: Requiring every earlier-covered capability to interoperate reliably together.</li><li>Single-Stage-Failure Propagation: Propagating a weakness in any single stage forward to compromise the whole pipeline's output.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{A single-stage failure propagates through the full discovery pipeline}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Algorithmic Mechanics & Implementation of Autonomous Discovery Engines (The AI Scientist)</h3>
                <p>Implementing an autonomous discovery engine requires an orchestration layer that sequences and coordinates every component covered earlier in this page, deciding when to generate a new hypothesis, when to design and run an experiment, and when the accumulated evidence justifies drafting a manuscript.</p>
                <p>This orchestration must itself incorporate explicit checkpoints where human researchers can inspect, redirect, or halt the autonomous research program, since a fully unsupervised discovery loop running for an extended period without any checkpoint risks accumulating compounding errors across many sequential stages before any human notices a problem.</p>
                <ul>
                    <li>Full-Component Orchestration: Sequencing and coordinating every earlier-covered component through one orchestration layer.</li><li>Stage-Transition Decision Making: Deciding when to generate hypotheses, run experiments, or draft manuscripts.</li><li>Explicit Human Checkpoints: Incorporating explicit checkpoints where researchers can inspect, redirect, or halt the program.</li><li>Compounding-Error Risk Without Checkpoints: Risking compounding errors accumulating across stages without any checkpoint.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Orchestration must include human checkpoints to prevent compounding errors}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Production Engineering, Failure Modes & Safety for Autonomous Discovery Engines (The AI Scientist)</h3>
                <p>Distinguished Fellow recognition in autonomous research systems is reserved for engineers who have advanced literature-graph construction, hypothesis generation, automated experimentation, and discovery-engine orchestration across multiple production AI-for-science system generations.</p>
                <p>Fellows at this level typically define the safety-verification and orchestration roadmap used to bring new autonomous discovery architectures to production for a decade or more.</p>
                <ul>
                    <li>Fellow-Level Recognition: Honoring sustained innovation across literature-graph construction spanning multiple generations.</li><li>Roadmap Ownership: Defining the safety-verification and orchestration roadmap for future discovery architectures.</li><li>Cross-Program Mentorship: Training the next generation of autonomous research systems engineers.</li><li>Capstone Synthesis: Integrating literature ingestion, hypothesis generation, experimentation, and manuscript review into one discipline.</li>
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
            <div class="lab-title">Level 7 Interactive Autonomous Scientific Hypothesis & Experiment Simulator</div>
            <div class="lab-subtitle">Adjust input parameters to evaluate performance, improvement velocity, and system stability under varying AI scientists, automated hypothesis generation, and experimental design workloads.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Literature Sample Depth (k-papers)</span><span class="ctrl-val" id="automatedresearch_l7_c1_val">25k</span></div>
                    <input type="range" class="ctrl-slider" id="automatedresearch_l7_c1" min="5" max="100" step="5" value="25" oninput="document.getElementById('automatedresearch_l7_c1_val').innerText = this.value + 'k'; updateLab_automatedresearch_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Experimental Trials per Hypothesis</span><span class="ctrl-val" id="automatedresearch_l7_c2_val">50trials</span></div>
                    <input type="range" class="ctrl-slider" id="automatedresearch_l7_c2" min="10" max="200" step="10" value="50" oninput="document.getElementById('automatedresearch_l7_c2_val').innerText = this.value + 'trials'; updateLab_automatedresearch_7();">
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
                <div class="ro-label">Novelty Index Score</div>
                <div class="ro-val" id="automatedresearch_l7_r1">Nominal Metric</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Hypothesis Validation P-Value</div>
                <div class="ro-val" id="automatedresearch_l7_r2">Optimal Health</div>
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
        <div class="quiz-q-wrap" id="q-automatedresearch_l7_q1">
            <div class="quiz-q-text">In the context of Automated research at Level 7, what is the primary architectural objective of Autonomous Discovery Engines (The AI Scientist)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l7_q1', 0)">A) At the frontier of Autonomous Discovery Engines (The AI Scientist) (Tier 7), the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l7_q1', 1)">B) Assuming the current spec for Autonomous Discovery Engines (The AI Scientist) (Tier 7) will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l7_q1', 2)">C) Treating Autonomous Discovery Engines (The AI Scientist) (Tier 7) as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l7_q1', 3)">D) Deferring next-generation Autonomous Discovery Engines (The AI Scientist) (Tier 7) roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automatedresearch_l7_q2">
            <div class="quiz-q-text">Which of the following describes a critical failure mode when deploying unconstrained Autonomous Discovery Engines (The AI Scientist) in autonomous systems?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l7_q2', 0)">A) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l7_q2', 1)">B) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l7_q2', 2)">C) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automatedresearch_l7_q3">
            <div class="quiz-q-text">How does Level 7 engineering in Automated research balance improvement velocity against systemic safety?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l7_q3', 0)">A) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l7_q3', 1)">B) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l7_q3', 2)">C) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('automatedresearch_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-automatedresearch_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automated research Level 7 Certificate of Mastery</h4>
            <p>Conferred by Chip Foundry Services for demonstrated excellence in autonomous discovery engines (the ai scientist) and verified recursive self-improvement simulation performance.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautores7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Autonomous Scientific Discovery & AI Research</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTORES-L1-00000000-VERIFIED</div>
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
    "automatedresearch_l1_q1": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l1_q2": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l1_q3": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l2_q1": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l2_q2": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l2_q3": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l3_q1": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l3_q2": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l3_q3": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l4_q1": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l4_q2": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l4_q3": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l5_q1": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l5_q2": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l5_q3": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l6_q1": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l6_q2": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l6_q3": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l7_q1": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l7_q2": {
        "correct": 0,
        "exp": ""
    },
    "automatedresearch_l7_q3": {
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
        "title": "Automated research Level 1 Certificate of Mastery",
        "sub": "Academic Tier Level 1",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in scientific literature ingestion & citation graphs and verified recursive self-improvement simulation performance."
    },
    "2": {
        "title": "Automated research Level 2 Certificate of Mastery",
        "sub": "Academic Tier Level 2",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in hypothesis generation & novelty scoring and verified recursive self-improvement simulation performance."
    },
    "3": {
        "title": "Automated research Level 3 Certificate of Mastery",
        "sub": "Academic Tier Level 3",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in experimental design & variable isolation and verified recursive self-improvement simulation performance."
    },
    "4": {
        "title": "Automated research Level 4 Certificate of Mastery",
        "sub": "Academic Tier Level 4",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in automated code & dry-lab execution and verified recursive self-improvement simulation performance."
    },
    "5": {
        "title": "Automated research Level 5 Certificate of Mastery",
        "sub": "Academic Tier Level 5",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in statistical significance & causal inference and verified recursive self-improvement simulation performance."
    },
    "6": {
        "title": "Automated research Level 6 Certificate of Mastery",
        "sub": "Academic Tier Level 6",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in automated manuscript writing & peer review and verified recursive self-improvement simulation performance."
    },
    "7": {
        "title": "Automated research Level 7 Certificate of Mastery",
        "sub": "Academic Tier Level 7",
        "desc": "Conferred by Chip Foundry Services for demonstrated excellence in autonomous discovery engines (the ai scientist) and verified recursive self-improvement simulation performance."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautores' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTORES-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_automatedresearch_1() {

                var v1 = parseFloat(document.getElementById('automatedresearch_l1_c1').value);
                var v2 = parseFloat(document.getElementById('automatedresearch_l1_c2').value);
                var score = ((v1 * 0.84) + (v2 * 14.2) * (1 * 0.9)).toFixed(1);
                document.getElementById('automatedresearch_l1_r1').innerText = score + ' Units (Level 1)';
                document.getElementById('automatedresearch_l1_r2').innerText = score > 120 ? 'High Autonomy / Robust State' : 'Controlled Baseline State';
            
}
function updateLab_automatedresearch_2() {

                var v1 = parseFloat(document.getElementById('automatedresearch_l2_c1').value);
                var v2 = parseFloat(document.getElementById('automatedresearch_l2_c2').value);
                var score = ((v1 * 0.84) + (v2 * 14.2) * (2 * 0.9)).toFixed(1);
                document.getElementById('automatedresearch_l2_r1').innerText = score + ' Units (Level 2)';
                document.getElementById('automatedresearch_l2_r2').innerText = score > 120 ? 'High Autonomy / Robust State' : 'Controlled Baseline State';
            
}
function updateLab_automatedresearch_3() {

                var v1 = parseFloat(document.getElementById('automatedresearch_l3_c1').value);
                var v2 = parseFloat(document.getElementById('automatedresearch_l3_c2').value);
                var score = ((v1 * 0.84) + (v2 * 14.2) * (3 * 0.9)).toFixed(1);
                document.getElementById('automatedresearch_l3_r1').innerText = score + ' Units (Level 3)';
                document.getElementById('automatedresearch_l3_r2').innerText = score > 120 ? 'High Autonomy / Robust State' : 'Controlled Baseline State';
            
}
function updateLab_automatedresearch_4() {

                var v1 = parseFloat(document.getElementById('automatedresearch_l4_c1').value);
                var v2 = parseFloat(document.getElementById('automatedresearch_l4_c2').value);
                var score = ((v1 * 0.84) + (v2 * 14.2) * (4 * 0.9)).toFixed(1);
                document.getElementById('automatedresearch_l4_r1').innerText = score + ' Units (Level 4)';
                document.getElementById('automatedresearch_l4_r2').innerText = score > 120 ? 'High Autonomy / Robust State' : 'Controlled Baseline State';
            
}
function updateLab_automatedresearch_5() {

                var v1 = parseFloat(document.getElementById('automatedresearch_l5_c1').value);
                var v2 = parseFloat(document.getElementById('automatedresearch_l5_c2').value);
                var score = ((v1 * 0.84) + (v2 * 14.2) * (5 * 0.9)).toFixed(1);
                document.getElementById('automatedresearch_l5_r1').innerText = score + ' Units (Level 5)';
                document.getElementById('automatedresearch_l5_r2').innerText = score > 120 ? 'High Autonomy / Robust State' : 'Controlled Baseline State';
            
}
function updateLab_automatedresearch_6() {

                var v1 = parseFloat(document.getElementById('automatedresearch_l6_c1').value);
                var v2 = parseFloat(document.getElementById('automatedresearch_l6_c2').value);
                var score = ((v1 * 0.84) + (v2 * 14.2) * (6 * 0.9)).toFixed(1);
                document.getElementById('automatedresearch_l6_r1').innerText = score + ' Units (Level 6)';
                document.getElementById('automatedresearch_l6_r2').innerText = score > 120 ? 'High Autonomy / Robust State' : 'Controlled Baseline State';
            
}
function updateLab_automatedresearch_7() {

                var v1 = parseFloat(document.getElementById('automatedresearch_l7_c1').value);
                var v2 = parseFloat(document.getElementById('automatedresearch_l7_c2').value);
                var score = ((v1 * 0.84) + (v2 * 14.2) * (7 * 0.9)).toFixed(1);
                document.getElementById('automatedresearch_l7_r1').innerText = score + ' Units (Level 7)';
                document.getElementById('automatedresearch_l7_r2').innerText = score > 120 ? 'High Autonomy / Robust State' : 'Controlled Baseline State';
            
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
    updateLab_automatedresearch_1();
    updateLab_automatedresearch_2();
    updateLab_automatedresearch_3();
    updateLab_automatedresearch_4();
    updateLab_automatedresearch_5();
    updateLab_automatedresearch_6();
    updateLab_automatedresearch_7();
    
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
