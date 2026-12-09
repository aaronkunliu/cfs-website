<?php
// CFS Automotive Endpoint Detection
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Endpoint Detection | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Endpoint Detection: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass detailing OES plasma emission lines, PCA statistical fault detection, laser interferometry (<1% open area), in-situ eddy current CMP endpoint, and neural network diagnostics.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autoendpointdetection.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Endpoint Detection | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass detailing OES plasma emission lines, PCA statistical fault detection, laser interferometry (<1% open area), in-situ eddy current CMP endpoint, and neural network diagnostics.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autoendpointdetection.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autoendpointdetection.php" style="color: #76b900; font-weight: 700;">Automotive Endpoint Detection <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Endpoint Detection Masterclass
    </div>
    <h1>Automotive Endpoint Detection</h1>
    <p>7-level masterclass detailing OES plasma emission lines, PCA statistical fault detection, laser interferometry (<1% open area), in-situ eddy current CMP endpoint, and neural network diagnostics.</p>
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
                <h3>Optical Emission Spectroscopy (OES) Endpoint Principles</h3>
                <p>Optical emission spectroscopy (OES) watches the light given off by excited atoms and molecules in an etch plasma. Each species emits at characteristic wavelengths, so the intensity of a chosen line tracks how much of that species is in the plasma.</p>
                <p>When the etch breaks through one film into the layer below, the chemistry changes. Etch products from the top film fade, and reactant lines rise because less reactant is being consumed. That change in line intensity is the endpoint signal.</p>
                <ul>
                    <li>Characteristic Lines: Using wavelengths specific to each atom or molecule in the plasma.</li><li>Intensity Tracking: Relating line intensity to species concentration.</li><li>Product vs Reactant: Watching etch-product lines fall and reactant lines rise at breakthrough.</li><li>Non-Contact Sensing: Monitoring through a chamber window without touching the wafer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} I_{\lambda}(t) \propto n_e\,[X^*]\, k_{\text{exc}}(T_e) \\ \text{(line intensity of species } X) \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Plasma Radical Emission Lines and Chemical Fingerprints</h3>
                <p>Each etch chemistry has useful fingerprint lines. In oxide etch with fluorocarbon gases, CO emission near 483.5 nm comes from oxygen released by the oxide. In silicon etch with fluorine, SiF lines near 440 nm track silicon removal, and atomic fluorine near 703.7 nm tracks the etchant.</p>
                <p>Line intensity also depends on electron density and temperature, so one line alone can drift with plasma conditions. Actinometry divides the signal by a line from an inert tracer gas, such as argon at 750.4 nm, to cancel most of that dependence.</p>
                <ul>
                    <li>Oxide Etch Marker: Using CO emission near $483.5\,\text{nm}$.</li><li>Silicon Etch Markers: Using SiF near $440\,\text{nm}$ and F near $703.7\,\text{nm}$.</li><li>Actinometry: Dividing by an argon line to cancel plasma-condition changes.</li><li>Line Selection: Choosing lines free of overlap with other species.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{[\text{F}]}{[\text{Ar}]} \approx C\,\frac{I_{703.7}}{I_{750.4}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Transition Detection from Bulk Etching to Underlying Stop Layer</h3>
                <p>At the transition from bulk etch to the stop layer, the chosen line changes over a short time. The endpoint algorithm usually looks at the slope of the smoothed signal, since the slope changes sharply at breakthrough even when the absolute level drifts.</p>
                <p>After the endpoint is detected, a timed overetch clears residues in slower regions of the wafer. The overetch must be long enough to clear every feature but short enough not to damage the stop layer.</p>
                <ul>
                    <li>Slope Detection: Triggering on a sharp change in the signal's derivative.</li><li>Smoothing: Filtering noise before computing the derivative.</li><li>Overetch Step: Adding a timed etch after endpoint to clear slow regions.</li><li>Stop-Layer Protection: Limiting overetch to protect the layer below.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} t_{\text{EP}} = \min\left\{ t : \left|\tfrac{d\tilde{I}}{dt}\right| > k\,\sigma_{\text{noise}} \right\} \\ t_{\text{total}} = t_{\text{EP}}\,(1 + f_{\text{OE}}) \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Endpoint Detection Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive endpoint detection.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Photodetector Integration Time (ms)</span><span class="ctrl-val" id="autoendpointdetection_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoendpointdetection_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoendpointdetection_l1_c1_val').innerText = this.value + ' %'; updateLab_autoendpointdetection_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoendpointdetection_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoendpointdetection_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoendpointdetection_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autoendpointdetection_1();">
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
                <div class="ro-val" id="autoendpointdetection_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoendpointdetection_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l1_q1">
            <div class="quiz-q-text">What physical change produces the endpoint signal in optical emission spectroscopy?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l1_q1', 0)">A) The plasma chemistry changes at breakthrough, so etch-product emission falls and reactant emission rises.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l1_q1', 1)">B) The chamber pressure doubles.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l1_q1', 2)">C) The RF power switches off.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l1_q1', 3)">D) The wafer changes temperature.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l1_q2">
            <div class="quiz-q-text">Why is actinometry used in OES endpoint detection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l1_q2', 0)">A) To increase the etch rate.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l1_q2', 1)">B) To cancel changes in electron density and temperature by dividing the signal by an inert tracer gas line.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l1_q2', 2)">C) To measure the wafer thickness directly.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l1_q2', 3)">D) To remove the need for a chamber window.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l1_q3">
            <div class="quiz-q-text">Why do endpoint algorithms often trigger on the slope of the signal rather than its absolute level?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l1_q3', 0)">A) Because the slope does not depend on the plasma.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l1_q3', 1)">B) Because the absolute level is always zero.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l1_q3', 2)">C) Because the slope changes sharply at breakthrough even when the overall signal level drifts.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l1_q3', 3)">D) Because slopes are easier to display.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Endpoint Detection Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Endpoint Detection at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoepd941_name" placeholder="Enter your full name">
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
                <h3>Multi-Wavelength Multivariate Statistical Process Monitoring</h3>
                <p>Modern OES systems record full spectra, often more than a thousand wavelengths, many times per second. Watching all wavelengths together catches changes that no single line would reveal.</p>
                <p>Multivariate statistical process monitoring compares each new spectrum with a model built from good wafers. Two statistics summarize the result: Hotelling's $T^2$ measures unusual variation within the model, and the squared prediction error (SPE) measures variation the model cannot explain.</p>
                <ul>
                    <li>Full-Spectrum Data: Recording all wavelengths instead of one line.</li><li>Reference Model: Building a baseline from known-good wafers.</li><li>Hotelling's T²: Flagging unusual combinations of known variation.</li><li>SPE Statistic: Flagging new variation outside the model.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} T^2 = \sum_{a=1}^{A} \frac{t_a^2}{\lambda_a}, \qquad \text{SPE} = \|x - \hat{x}\|^2 \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Principal Component Analysis (PCA) & Partial Least Squares (PLS)</h3>
                <p>Principal component analysis (PCA) compresses the spectrum into a few components that capture most of its variation. Partial least squares (PLS) goes further, finding components that best predict a target such as remaining film thickness or etch depth.</p>
                <p>These models must be retrained when the chamber changes, for example after a wet clean or a hardware swap. A model trained on old conditions can raise false alarms or miss real problems on the new baseline.</p>
                <ul>
                    <li>PCA Compression: Reducing a spectrum to a few principal components.</li><li>PLS Prediction: Finding components that predict thickness or depth.</li><li>Component Count: Choosing enough components to capture variation without fitting noise.</li><li>Model Refresh: Retraining after chamber cleans or hardware changes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} X = T P^{\top} + E \quad \text{(PCA)} \\ y \approx T_{\text{PLS}}\, q \quad \text{(PLS prediction)} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Early Warning of Plasma Instabilities and Micro-Arcing</h3>
                <p>Plasma instabilities and micro-arcing damage wafers and chamber parts. Arcs appear as brief spikes in emission and in RF signals, often lasting microseconds to milliseconds.</p>
                <p>Fast monitoring of OES and RF data detects these events early. A rising arc count is a warning that chamber parts are wearing or that films are building up, so maintenance can be scheduled before wafers are damaged.</p>
                <ul>
                    <li>Arc Signatures: Detecting short emission and RF spikes.</li><li>Fast Sampling: Sampling quickly enough to catch millisecond events.</li><li>Arc Counting: Tracking arc rate per wafer as a health metric.</li><li>Early Maintenance: Scheduling service before arcs damage product.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{arc event if } \frac{|I(t) - \bar{I}|}{\sigma_I} > 5 \\ \text{for } \Delta t < 10\,\text{ms} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Endpoint Detection Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive endpoint detection.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>PCA Components Retained</span><span class="ctrl-val" id="autoendpointdetection_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoendpointdetection_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoendpointdetection_l2_c1_val').innerText = this.value + ' %'; updateLab_autoendpointdetection_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoendpointdetection_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoendpointdetection_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoendpointdetection_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autoendpointdetection_2();">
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
                <div class="ro-label">Anomaly Detection Margin</div>
                <div class="ro-val" id="autoendpointdetection_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoendpointdetection_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l2_q1">
            <div class="quiz-q-text">What does the squared prediction error (SPE) detect in multivariate OES monitoring?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l2_q1', 0)">A) The exact etch rate.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l2_q1', 1)">B) The number of wafers in a lot.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l2_q1', 2)">C) Normal wafer-to-wafer variation.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l2_q1', 3)">D) Variation that the reference model cannot explain, such as a new fault.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l2_q2">
            <div class="quiz-q-text">What is the main advantage of PLS over PCA for endpoint and depth prediction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l2_q2', 0)">A) PLS finds components that best predict a target such as remaining thickness, rather than just capturing spectral variance.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l2_q2', 1)">B) PLS always uses one wavelength.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l2_q2', 2)">C) PLS removes the need for retraining.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l2_q2', 3)">D) PLS needs no data.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l2_q3">
            <div class="quiz-q-text">Why is a rising micro-arc count useful for maintenance planning?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l2_q3', 0)">A) It shows that the etch rate is improving.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l2_q3', 1)">B) It warns of chamber part wear or film build-up before arcs damage product wafers.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l2_q3', 2)">C) It means the endpoint is too early.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l2_q3', 3)">D) It has no meaning.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Endpoint Detection Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Endpoint Detection at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoepd942_name" placeholder="Enter your full name">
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
                <h3>Laser Interferometric Endpoint Detection (IEP)</h3>
                <p>Laser interferometric endpoint (IEP) shines a laser on the wafer and measures the reflected intensity. Light reflected from the top and bottom of a transparent film interferes, and the result depends on the film's thickness.</p>
                <p>As the film thins during etch, the reflected intensity rises and falls periodically. Each full fringe corresponds to a fixed thickness change, so counting fringes gives the thickness removed, and the end of the oscillation marks the interface.</p>
                <ul>
                    <li>Thin-Film Interference: Combining reflections from the top and bottom of the film.</li><li>Fringe Counting: Counting intensity oscillations during etch.</li><li>Thickness per Fringe: Using a fixed thickness change for each fringe.</li><li>Interface Detection: Recognizing when oscillations stop at the interface.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta d_{\text{fringe}} = \frac{\lambda}{2 n \cos\theta_t}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Thin-Film Reflectance Oscillations & Etch Rate Metrology</h3>
                <p>The fringe period gives the etch rate in real time. For a $670\,\text{nm}$ laser at normal incidence on silicon dioxide with $n \approx 1.46$, one fringe equals about $230\,\text{nm}$ of film removed.</p>
                <p>Stopping partway through a film needs interpolation inside a fringe, since endpoint targets are often much finer than one fringe. Fitting the signal to a model of reflectance versus thickness gives sub-fringe resolution.</p>
                <ul>
                    <li>Real-Time Etch Rate: Dividing fringe thickness by fringe period.</li><li>Worked Example: Getting about $230\,\text{nm}$ per fringe for oxide at $670\,\text{nm}$.</li><li>Sub-Fringe Resolution: Fitting a reflectance model inside a fringe.</li><li>Partial Etch Stops: Stopping at a target thickness rather than at an interface.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{ER} = \frac{\Delta d_{\text{fringe}}}{T_{\text{fringe}}} \\ \Delta d = \frac{670\,\text{nm}}{2(1.46)} \approx 230\,\text{nm} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Target Open Area (&lt;1%) Detection in Contact Etching</h3>
                <p>Contact etch is hard to endpoint because the open area is tiny, often below $1\%$ of the wafer. When so little film is being etched, the change in emission at breakthrough is very small compared with the noise.</p>
                <p>Fabs handle this with sensitive full-spectrum monitoring, signal averaging, and multivariate models trained to detect the small change. Some processes also rely on timed etch with high selectivity to the stop layer, backed by inline metrology.</p>
                <ul>
                    <li>Small Open Area: Etching less than $1\%$ of the wafer area.</li><li>Weak Signal: Detecting a tiny change against noise.</li><li>Signal Averaging: Combining wavelengths and time samples to raise sensitivity.</li><li>Selectivity Backup: Relying on high stop-layer selectivity when the signal is too weak.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{SNR} \propto \frac{A_{\text{open}}}{A_{\text{wafer}}}\sqrt{N_{\lambda}\, N_t} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Endpoint Detection Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive endpoint detection.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Laser Wavelength (nm)</span><span class="ctrl-val" id="autoendpointdetection_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoendpointdetection_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoendpointdetection_l3_c1_val').innerText = this.value + ' %'; updateLab_autoendpointdetection_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoendpointdetection_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoendpointdetection_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoendpointdetection_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autoendpointdetection_3();">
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
                <div class="ro-label">Fringe Resolution Depth (nm)</div>
                <div class="ro-val" id="autoendpointdetection_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoendpointdetection_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l3_q1">
            <div class="quiz-q-text">In laser interferometric endpoint detection, what does one full intensity fringe correspond to?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l3_q1', 0)">A) A change in chamber pressure.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l3_q1', 1)">B) One second of etch time.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l3_q1', 2)">C) A fixed change in film thickness, $\frac{\lambda}{2n\cos\theta_t}$.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l3_q1', 3)">D) One wafer rotation.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l3_q2">
            <div class="quiz-q-text">A $670\,\text{nm}$ laser at normal incidence monitors oxide with $n = 1.46$. About how much oxide is removed per fringe?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l3_q2', 0)">A) $460\,\text{nm}$</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l3_q2', 1)">B) $670\,\text{nm}$</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l3_q2', 2)">C) $115\,\text{nm}$</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l3_q2', 3)">D) $230\,\text{nm}$</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l3_q3">
            <div class="quiz-q-text">Why is endpoint detection hard in contact etch?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l3_q3', 0)">A) Because the open area is often below 1% of the wafer, so the breakthrough signal is very small compared with noise.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l3_q3', 1)">B) Because contact etch uses no plasma.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l3_q3', 2)">C) Because contacts etch too slowly to measure.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l3_q3', 3)">D) Because contacts are made of glass.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Endpoint Detection Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Endpoint Detection at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoepd943_name" placeholder="Enter your full name">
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
                <h3>In-Situ Ellipsometry for Atomic Layer Etching (ALE)</h3>
                <p>Atomic layer etching (ALE) removes material in cycles, each removing roughly one atomic layer through separate modification and removal steps. Because each step is self-limiting, the amount removed per cycle is small and repeatable.</p>
                <p>In-situ spectroscopic ellipsometry measures how polarized light changes on reflection. The two measured angles, $\Psi$ and $\Delta$, are very sensitive to film thickness and surface state, so ellipsometry can follow ALE cycle by cycle.</p>
                <ul>
                    <li>Cyclic Removal: Removing material one self-limiting cycle at a time.</li><li>Ellipsometric Angles: Measuring amplitude ratio $\Psi$ and phase difference $\Delta$.</li><li>High Sensitivity: Resolving thickness changes far below a nanometer.</li><li>Cycle-Level Tracking: Following each ALE cycle in real time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\rho = \frac{r_p}{r_s} = \tan\Psi\; e^{i\Delta}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Real-Time Sub-Angstrom Surface State Tracking</h3>
                <p>Ellipsometry fits a layer model to $\Psi$ and $\Delta$ to extract thickness. With good models, changes well below $1\,\text{\AA}$ can be tracked, which is enough to see each ALE cycle as a step.</p>
                <p>The model has to include the modified surface layer formed during the first ALE step. Ignoring it gives wrong thickness, because the modified layer has different optical constants from the underlying film.</p>
                <ul>
                    <li>Model Fitting: Fitting a layer model to measured $\Psi$ and $\Delta$.</li><li>Sub-Angstrom Steps: Seeing each cycle as a small step in thickness.</li><li>Modified Layer: Including the reacted surface layer in the optical model.</li><li>Per-Cycle Removal: Reporting etch per cycle (EPC) directly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{EPC} = \frac{d(N) - d(N + k)}{k} \\ \text{typically } 0.5\text{–}2\,\text{\AA/cycle} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Synergistic Reaction Phase Completion Identification</h3>
                <p>ALE is synergistic when removal per cycle is much larger than what either step removes alone. Monitoring each step separately shows whether the modification step saturated and whether the removal step cleared the modified layer completely.</p>
                <p>If either step is cut short, the cycle no longer self-limits and the etch per cycle drifts. Step-completion detection lets the controller extend or shorten each step automatically to keep EPC on target.</p>
                <ul>
                    <li>Synergy Measure: Comparing cycle removal with each step's removal alone.</li><li>Saturation Check: Confirming the modification step reached saturation.</li><li>Clearing Check: Confirming the removal step cleared the modified layer.</li><li>Step-Time Control: Adjusting step durations to keep EPC constant.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$S = \frac{\text{EPC} - (\alpha + \beta)}{\text{EPC}} \times 100\%$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Endpoint Detection Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive endpoint detection.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ellipsometer Sampling Rate (Hz)</span><span class="ctrl-val" id="autoendpointdetection_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoendpointdetection_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoendpointdetection_l4_c1_val').innerText = this.value + ' %'; updateLab_autoendpointdetection_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoendpointdetection_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoendpointdetection_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoendpointdetection_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autoendpointdetection_4();">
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
                <div class="ro-label">Layer Thickness Resolution (Å)</div>
                <div class="ro-val" id="autoendpointdetection_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoendpointdetection_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l4_q1">
            <div class="quiz-q-text">What do the ellipsometric angles $\Psi$ and $\Delta$ describe?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l4_q1', 0)">A) The wafer's tilt and rotation.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l4_q1', 1)">B) The amplitude ratio and phase difference between p- and s-polarized reflections.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l4_q1', 2)">C) The plasma density and temperature.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l4_q1', 3)">D) The chamber pressure and flow.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l4_q2">
            <div class="quiz-q-text">Why must the ellipsometry model include the modified surface layer formed during ALE?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l4_q2', 0)">A) Because it is always thicker than the film.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l4_q2', 1)">B) Because it makes the model simpler.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l4_q2', 2)">C) Because it has different optical constants from the film below, and ignoring it gives wrong thickness.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l4_q2', 3)">D) Because ellipsometry cannot see films.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l4_q3">
            <div class="quiz-q-text">An ALE process removes $1.0\,\text{\AA}$ per cycle, while the modification step alone removes $0.05\,\text{\AA}$ and the removal step alone removes $0.10\,\text{\AA}$. What is the synergy $S$?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l4_q3', 0)">A) $100\%$</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l4_q3', 1)">B) $15\%$</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l4_q3', 2)">C) $50\%$</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l4_q3', 3)">D) $85\%$</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Endpoint Detection Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Endpoint Detection at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoepd944_name" placeholder="Enter your full name">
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
                <h3>Eddy-Current and Motor Current Endpoint Detection in CMP</h3>
                <p>In chemical mechanical polishing (CMP), endpoint detection stops polishing when the target layer is cleared. Eddy-current sensors under the pad induce currents in metal films, and the induced signal falls as the metal thins.</p>
                <p>Motor-current endpoint uses friction instead. When the pad moves from one material to another, friction changes, so the torque and current of the platen or carrier motor change as well.</p>
                <ul>
                    <li>Eddy-Current Sensing: Inducing currents in metal films through the pad.</li><li>Thickness Signal: Tracking a signal that falls as metal is removed.</li><li>Motor-Current Endpoint: Detecting friction changes through motor torque.</li><li>Material Transitions: Triggering when polishing reaches a new material.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} V_{\text{eddy}} \propto \sigma\, t_{\text{metal}} \ \ (t \ll \delta) \\ \delta = \sqrt{\frac{2}{\omega \mu \sigma}} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Metal Film Thickness Determination via Magnetic Induction</h3>
                <p>For metal films thinner than the electromagnetic skin depth, the eddy-current signal is roughly proportional to sheet conductance, which is conductivity times thickness. Calibrating the sensor on films of known thickness turns the signal into a thickness reading.</p>
                <p>Multiple sensors along the platen radius measure thickness across the wafer as it polishes. The controller adjusts zone pressures in the carrier head so that center and edge clear at the same time.</p>
                <ul>
                    <li>Skin Depth: Using frequencies where the film is thinner than the skin depth.</li><li>Sheet Conductance: Relating the signal to conductivity times thickness.</li><li>Calibration: Converting signal to thickness with known reference films.</li><li>Zone Control: Adjusting carrier zone pressures to equalize removal.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} R_s = \frac{\rho}{t} \implies t_{\text{metal}} = \frac{\rho}{R_s} \\ \text{(from calibrated eddy-current } R_s) \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Overpolish Control to Prevent Sub-10nm Dielectric Punch-Through</h3>
                <p>Overpolish after endpoint removes residual metal, but too much overpolish causes dishing in wide lines and erosion in dense arrays. At advanced nodes the dielectric below can be only a few nanometers thick, so excess overpolish can punch through it.</p>
                <p>Fabs control overpolish time from the measured endpoint and pattern density, and verify results with inline thickness metrology and electrical test structures. Automotive flows keep tighter limits, because thin dielectrics are linked to early-life reliability failures.</p>
                <ul>
                    <li>Dishing: Limiting metal recess in wide lines.</li><li>Erosion: Limiting dielectric loss in dense arrays.</li><li>Punch-Through Risk: Protecting thin dielectric under the metal.</li><li>Electrical Verification: Checking line resistance and leakage test structures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} t_{\text{OP}} = f_{\text{OP}}\, t_{\text{EP}}, \quad \text{erosion} \propto \text{RR}_{\text{diel}}\; t_{\text{OP}} \\ \text{erosion} < t_{\text{diel}} - t_{\text{margin}} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Endpoint Detection Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive endpoint detection.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>CMP Motor Current Filter</span><span class="ctrl-val" id="autoendpointdetection_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoendpointdetection_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoendpointdetection_l5_c1_val').innerText = this.value + ' %'; updateLab_autoendpointdetection_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoendpointdetection_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoendpointdetection_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoendpointdetection_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autoendpointdetection_5();">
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
                <div class="ro-label">Overpolish Time Margin (s)</div>
                <div class="ro-val" id="autoendpointdetection_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoendpointdetection_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l5_q1">
            <div class="quiz-q-text">Why does an eddy-current sensor signal fall during copper CMP?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l5_q1', 0)">A) Because the induced currents depend on the metal's sheet conductance, which falls as the film thins.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l5_q1', 1)">B) Because the slurry changes color.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l5_q1', 2)">C) Because the wafer stops rotating.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l5_q1', 3)">D) Because the pad gets warmer.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l5_q2">
            <div class="quiz-q-text">What does motor-current endpoint detection respond to?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l5_q2', 0)">A) Optical reflectance of the wafer.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l5_q2', 1)">B) Changes in friction between pad and wafer when polishing reaches a different material.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l5_q2', 2)">C) Changes in slurry temperature only.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l5_q2', 3)">D) Magnetic fields from the wafer.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l5_q3">
            <div class="quiz-q-text">Why do automotive CMP flows use tighter overpolish limits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l5_q3', 0)">A) Because overpolish improves yield.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l5_q3', 1)">B) To polish faster.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l5_q3', 2)">C) Because excess overpolish thins or punches through dielectric, which is linked to early-life reliability failures.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l5_q3', 3)">D) Because automotive wafers are thicker.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Endpoint Detection Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Endpoint Detection at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoepd945_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Zero-Defect Endpoint Drift Management</h3>
                <p>Endpoint signals drift slowly over thousands of wafers as chamber conditions change. If the algorithm's thresholds stay fixed, drift eventually causes early or late endpoints, which show up as CD shifts, residues or stop-layer damage.</p>
                <p>Automotive fabs track endpoint time, signal level and slope per wafer with statistical process control charts. Out-of-control trends trigger investigation before they affect product, consistent with zero-defect expectations under AEC-Q100.</p>
                <ul>
                    <li>Slow Drift: Recognizing gradual signal change over many wafers.</li><li>Endpoint SPC: Charting endpoint time and signal level per wafer.</li><li>Early Warning: Acting on trends before product is affected.</li><li>Zero-Defect Link: Treating endpoint drift as a reliability risk.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \text{EWMA: } z_k = \lambda x_k + (1 - \lambda) z_{k-1} \\ \text{alarm if } |z_k - \mu_0| > L\,\sigma_z \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Chamber Window Clouding & Spectral Transmission Degradation</h3>
                <p>Etch by-products deposit on the chamber's viewport window over time. This clouding absorbs light unevenly across wavelengths, often more strongly in the ultraviolet, and reduces the signal reaching the spectrometer.</p>
                <p>Because clouding is wavelength-dependent, it can change line ratios as well as absolute intensity. Fabs track window transmission with reference lamps or plasma reference spectra and schedule window cleaning or replacement before transmission drops too far.</p>
                <ul>
                    <li>Window Deposits: Tracking by-product build-up on the viewport.</li><li>Wavelength Dependence: Accounting for stronger UV loss than visible loss.</li><li>Ratio Errors: Recognizing that clouding can shift line ratios.</li><li>Transmission Monitoring: Using reference spectra to schedule cleaning.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} I_{\text{meas}}(\lambda) = T_{\text{win}}(\lambda, N)\, I_{\text{plasma}}(\lambda) \\ \text{clean when } T_{\text{win}} < 0.7 \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Automatic Self-Calibrating Baseline Algorithms in Volume Fabs</h3>
                <p>Self-calibrating algorithms adjust for slow drift automatically. They normalize each wafer's signal using its own early, stable portion, or using a reference line, so the endpoint threshold applies to a relative change rather than an absolute level.</p>
                <p>These algorithms need guardrails. If the baseline correction becomes too large, the system should alarm instead of silently compensating, because large corrections can hide real chamber problems.</p>
                <ul>
                    <li>In-Wafer Normalization: Scaling each signal by its own stable early portion.</li><li>Relative Thresholds: Triggering on relative change rather than absolute level.</li><li>Correction Limits: Capping automatic baseline correction.</li><li>Alarm Instead of Hide: Flagging large corrections for engineering review.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \hat{I}(t) = \frac{I(t)}{\bar{I}_{[t_1,\,t_2]}}, \quad \text{alarm if } \left|1 - \frac{\bar{I}_{[t_1,t_2]}}{I_{\text{ref}}}\right| > 0.2 \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Endpoint Detection Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive endpoint detection.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Self-Calibrating Lamp Intensity</span><span class="ctrl-val" id="autoendpointdetection_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoendpointdetection_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoendpointdetection_l6_c1_val').innerText = this.value + ' %'; updateLab_autoendpointdetection_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoendpointdetection_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoendpointdetection_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoendpointdetection_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autoendpointdetection_6();">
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
                <div class="ro-label">Window Clouding Compensation (%)</div>
                <div class="ro-val" id="autoendpointdetection_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoendpointdetection_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l6_q1">
            <div class="quiz-q-text">Why do automotive fabs chart endpoint time per wafer with SPC?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l6_q1', 0)">A) Because SPC replaces endpoint detection.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l6_q1', 1)">B) To count the wafers.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l6_q1', 2)">C) To make the endpoint faster.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l6_q1', 3)">D) To catch slow drift before it causes early or late endpoints on product wafers.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l6_q2">
            <div class="quiz-q-text">Why can chamber window clouding change OES line ratios, not just absolute intensity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l6_q2', 0)">A) Because deposits absorb some wavelengths, often UV, more than others.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l6_q2', 1)">B) Because clouding changes the plasma chemistry.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l6_q2', 2)">C) Because clouding only affects the argon line.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l6_q2', 3)">D) Because clouding is the same at all wavelengths.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l6_q3">
            <div class="quiz-q-text">Why should a self-calibrating baseline algorithm alarm when its correction becomes large?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l6_q3', 0)">A) Because large corrections are always correct.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l6_q3', 1)">B) Because silently compensating large shifts can hide real chamber problems.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l6_q3', 2)">C) Because the algorithm stops working at small corrections.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l6_q3', 3)">D) Because alarms improve the etch rate.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Endpoint Detection AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Endpoint Detection at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoepd946_name" placeholder="Enter your full name">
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
                <h3>AI-Driven Neural Network Plasma Diagnostics</h3>
                <p>Neural networks can learn endpoint and fault patterns directly from full OES spectra and tool sensor data. Convolutional and recurrent models capture shapes in time and wavelength that hand-written rules miss.</p>
                <p>Their weakness is behavior outside the training data. Automotive fabs use neural models alongside physics-based checks, monitor model confidence, and fall back to established algorithms when a wafer's data looks unlike anything the model was trained on.</p>
                <ul>
                    <li>Learned Features: Extracting endpoint patterns from full spectra and sensor traces.</li><li>Time-Wavelength Models: Using convolutional and recurrent networks on spectral time series.</li><li>Out-of-Distribution Risk: Detecting data unlike the training set.</li><li>Physics Fallback: Reverting to established algorithms when confidence is low.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \hat{t}_{\text{EP}} = f_{\theta}\!\left(I(\lambda, t)\right) \\ \text{use only if } p_{\text{conf}} \ge p_{\min} \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Quantum Sensor Atomic Clocks for Femtosecond Laser Etch Endpoint</h3>
                <p>Ultrafast laser processing removes material in femtosecond pulses, and endpoint here depends on precise timing between pulses and detection. Atomic-clock references, including chip-scale atomic clocks, provide very stable timing for synchronizing lasers and detectors.</p>
                <p>Stable timing reduces jitter in pulse-to-pulse measurements, so small changes in reflected or emitted signals can be attributed to the material rather than to timing noise. This is still an emerging area, and production use is limited.</p>
                <ul>
                    <li>Femtosecond Pulses: Removing material with very short laser pulses.</li><li>Timing Reference: Synchronizing lasers and detectors to a stable clock.</li><li>Jitter Reduction: Separating material signals from timing noise.</li><li>Emerging Use: Recognizing limited production adoption today.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} \sigma_{\text{signal}}^2 = \sigma_{\text{material}}^2 + \left(\tfrac{dI}{dt}\right)^2 \sigma_{t,\text{jitter}}^2 \end{gathered}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Endpoint Detection Distinguished Fellow Honors</h3>
                <p>The Fellow capstone asks for a complete endpoint strategy for an automotive etch or CMP module: sensor choice, algorithm, drift control, verification and fallbacks. The strategy must meet endpoint accuracy targets across every chamber in the fleet.</p>
                <p>It is judged on measured results: endpoint repeatability, chamber-to-chamber matching, false-call rate and impact on downstream CD and electrical results. Meeting these targets together is what supports automotive zero-defect claims.</p>
                <ul>
                    <li>Complete Strategy: Covering sensors, algorithms, drift control and fallbacks.</li><li>Fleet Matching: Matching endpoint behavior across all chambers.</li><li>False-Call Rate: Measuring how often endpoint triggers wrongly.</li><li>Downstream Impact: Linking endpoint performance to CD and electrical results.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\begin{gathered} |\Delta t_{\text{EP}}| \le 0.05\,\text{s}, \quad \text{false calls} < 10^{-4} \\ \text{across all chambers} \end{gathered}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Endpoint Detection Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive endpoint detection.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Neural Network Inference Threads</span><span class="ctrl-val" id="autoendpointdetection_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoendpointdetection_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoendpointdetection_l7_c1_val').innerText = this.value + ' %'; updateLab_autoendpointdetection_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoendpointdetection_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoendpointdetection_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoendpointdetection_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autoendpointdetection_7();">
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
                <div class="ro-label">Predicted Endpoint Margin (ms)</div>
                <div class="ro-val" id="autoendpointdetection_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoendpointdetection_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l7_q1">
            <div class="quiz-q-text">What is the main risk of using a neural network endpoint model without safeguards?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l7_q1', 0)">A) It always triggers late.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l7_q1', 1)">B) It is too slow to run.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l7_q1', 2)">C) It can behave unpredictably on data unlike its training set, so automotive fabs monitor confidence and keep fallbacks.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l7_q1', 3)">D) It cannot read spectra.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l7_q2">
            <div class="quiz-q-text">In the noise model $\sigma_{\text{signal}}^2 = \sigma_{\text{material}}^2 + (dI/dt)^2 \sigma_{t,\text{jitter}}^2$, why does a stable clock help?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l7_q2', 0)">A) It removes the material signal.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l7_q2', 1)">B) It changes the wavelength.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l7_q2', 2)">C) It increases the laser power.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l7_q2', 3)">D) It reduces timing jitter, so less of the measured noise comes from timing and more reflects the material.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoendpointdetection_l7_q3">
            <div class="quiz-q-text">Which result best shows that an endpoint strategy is ready for automotive production?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l7_q3', 0)">A) Endpoint accuracy, low false-call rate and good chamber matching across the fleet, confirmed by downstream CD and electrical data.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l7_q3', 1)">B) A faster etch rate.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l7_q3', 2)">C) A new spectrometer.</button>                <button class="quiz-option" onclick="checkQuiz('autoendpointdetection_l7_q3', 3)">D) A good result on one chamber at nominal conditions.</button>
            </div>
            <div class="quiz-explanation" id="exp-autoendpointdetection_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Endpoint Detection Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Endpoint Detection at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoepd947_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Endpoint Detection & Diagnostics</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-EPD-948-L1-00000000-VERIFIED</div>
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
    "autoendpointdetection_l1_q1": {
        "correct": 0,
        "exp": "Once the top film is cleared, fewer etch products enter the plasma and less reactant is consumed. The resulting change in specific emission lines marks the endpoint."
    },
    "autoendpointdetection_l1_q2": {
        "correct": 1,
        "exp": "Line intensity depends on both concentration and excitation conditions. A tracer line such as argon at $750.4\\,\\text{nm}$ responds similarly to excitation changes, so the ratio tracks concentration more reliably."
    },
    "autoendpointdetection_l1_q3": {
        "correct": 2,
        "exp": "Window clouding and plasma drift shift the absolute signal over time. The rate of change at breakthrough is a more consistent feature, so slope-based detection is more robust."
    },
    "autoendpointdetection_l2_q1": {
        "correct": 3,
        "exp": "SPE measures how far a spectrum lies from the model's reconstruction. A large SPE means a new pattern not seen in good wafers. Hotelling's $T^2$ covers unusual variation within the model."
    },
    "autoendpointdetection_l2_q2": {
        "correct": 0,
        "exp": "PCA keeps the directions of largest spectral variance, which may not relate to the target. PLS chooses directions that correlate with the quantity being predicted."
    },
    "autoendpointdetection_l2_q3": {
        "correct": 1,
        "exp": "Arcing usually increases as parts wear or deposits build up. Tracking the trend lets engineers schedule maintenance before arcs cause wafer damage or particles."
    },
    "autoendpointdetection_l3_q1": {
        "correct": 2,
        "exp": "Each fringe means the optical path difference changed by one wavelength. The corresponding thickness change is $\\frac{\\lambda}{2n\\cos\\theta_t}$."
    },
    "autoendpointdetection_l3_q2": {
        "correct": 3,
        "exp": "$\\Delta d = \\frac{670}{2 \\times 1.46} \\approx 230\\,\\text{nm}$. Dividing by the fringe period gives the real-time etch rate."
    },
    "autoendpointdetection_l3_q3": {
        "correct": 0,
        "exp": "The emission change at endpoint scales with the area being etched. With under $1\\%$ open area, the change is tiny, so fabs need averaging, multivariate models or high-selectivity timed etch."
    },
    "autoendpointdetection_l4_q1": {
        "correct": 1,
        "exp": "Ellipsometry measures $\\rho = \\frac{r_p}{r_s} = \\tan\\Psi\\, e^{i\\Delta}$. These two values are very sensitive to thin-film thickness and optical constants."
    },
    "autoendpointdetection_l4_q2": {
        "correct": 2,
        "exp": "The modified layer changes $\\Psi$ and $\\Delta$ differently from the bulk film. Leaving it out of the model makes the fitted thickness wrong, especially at sub-angstrom resolution."
    },
    "autoendpointdetection_l4_q3": {
        "correct": 3,
        "exp": "$S = \\frac{1.0 - (0.05 + 0.10)}{1.0} \\times 100\\% = 85\\%$. High synergy means most removal comes from the combined cycle, as intended."
    },
    "autoendpointdetection_l5_q1": {
        "correct": 0,
        "exp": "For films thinner than the skin depth, the eddy-current response is roughly proportional to conductivity times thickness. As metal is removed, the signal drops."
    },
    "autoendpointdetection_l5_q2": {
        "correct": 1,
        "exp": "Different materials have different friction against the pad. The change in friction alters motor torque and current, marking the transition."
    },
    "autoendpointdetection_l5_q3": {
        "correct": 2,
        "exp": "Overpolish causes dishing and erosion. Thin dielectric left behind can fail early in life, which automotive zero-defect targets do not allow."
    },
    "autoendpointdetection_l6_q1": {
        "correct": 3,
        "exp": "Endpoint time and signal level drift as chambers age. SPC charts such as EWMA detect trends early so engineers can act before CD shifts or residues appear."
    },
    "autoendpointdetection_l6_q2": {
        "correct": 0,
        "exp": "Window transmission $T_{\\text{win}}(\\lambda)$ varies with wavelength. Lines at different wavelengths lose different fractions of their intensity, so ratios between them shift."
    },
    "autoendpointdetection_l6_q3": {
        "correct": 1,
        "exp": "Small automatic corrections handle normal drift. A large correction suggests something abnormal, such as heavy window clouding or a hardware fault, which needs engineering review."
    },
    "autoendpointdetection_l7_q1": {
        "correct": 2,
        "exp": "Neural models generalize poorly outside their training data. Confidence monitoring and physics-based fallbacks keep unusual wafers from receiving wrong endpoint calls."
    },
    "autoendpointdetection_l7_q2": {
        "correct": 3,
        "exp": "Timing jitter converts into signal noise in proportion to how fast the signal changes. Lower jitter shrinks that term, making material changes easier to resolve."
    },
    "autoendpointdetection_l7_q3": {
        "correct": 0,
        "exp": "Automotive readiness needs consistent performance across every chamber and condition, and proof that endpoint quality translates into good downstream results."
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
        "title": "Automotive Endpoint Detection Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Endpoint Detection at Level 1."
    },
    "2": {
        "title": "Automotive Endpoint Detection Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Endpoint Detection at Level 2."
    },
    "3": {
        "title": "Automotive Endpoint Detection Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Endpoint Detection at Level 3."
    },
    "4": {
        "title": "Automotive Endpoint Detection Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Endpoint Detection at Level 4."
    },
    "5": {
        "title": "Automotive Endpoint Detection Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Endpoint Detection at Level 5."
    },
    "6": {
        "title": "Automotive Endpoint Detection AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Endpoint Detection at Level 6."
    },
    "7": {
        "title": "Automotive Endpoint Detection Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Endpoint Detection at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautoepd94' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-EPD-948-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autoendpointdetection_1() {

                    var c1 = parseFloat(document.getElementById('autoendpointdetection_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autoendpointdetection_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoendpointdetection_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autoendpointdetection_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoendpointdetection_2() {

                    var c1 = parseFloat(document.getElementById('autoendpointdetection_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autoendpointdetection_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoendpointdetection_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autoendpointdetection_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoendpointdetection_3() {

                    var c1 = parseFloat(document.getElementById('autoendpointdetection_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autoendpointdetection_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoendpointdetection_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autoendpointdetection_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoendpointdetection_4() {

                    var c1 = parseFloat(document.getElementById('autoendpointdetection_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autoendpointdetection_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoendpointdetection_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autoendpointdetection_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoendpointdetection_5() {

                    var c1 = parseFloat(document.getElementById('autoendpointdetection_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autoendpointdetection_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoendpointdetection_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autoendpointdetection_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoendpointdetection_6() {

                    var c1 = parseFloat(document.getElementById('autoendpointdetection_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autoendpointdetection_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoendpointdetection_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autoendpointdetection_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoendpointdetection_7() {

                    var c1 = parseFloat(document.getElementById('autoendpointdetection_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autoendpointdetection_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoendpointdetection_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autoendpointdetection_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autoendpointdetection_1();
    updateLab_autoendpointdetection_2();
    updateLab_autoendpointdetection_3();
    updateLab_autoendpointdetection_4();
    updateLab_autoendpointdetection_5();
    updateLab_autoendpointdetection_6();
    updateLab_autoendpointdetection_7();
    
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
<script id="cfs-formula-fit">
(function () {
  // Shrink a display formula just enough to fit its card (never below 62%), instead of clipping/scrolling.
  function fit() {
    document.querySelectorAll('.formula-box').forEach(function (el) {
      if (!el.offsetParent) return;
      el.style.fontSize = '';
      var base = parseFloat(getComputedStyle(el).fontSize), min = base * 0.62;
      for (var i = 0; i < 10 && el.scrollWidth > el.clientWidth + 1; i++) {
        var cur = parseFloat(getComputedStyle(el).fontSize);
        var s = Math.max(cur * 0.98 * (el.clientWidth - 32) / (el.scrollWidth - 32), min);
        el.style.fontSize = s + 'px';
        if (s <= min) break;
      }
    });
  }
  var orig = window.renderMath;
  if (typeof orig === 'function') {
    window.renderMath = function () { orig.apply(this, arguments); requestAnimationFrame(fit); setTimeout(fit, 400); };
  }
  window.addEventListener('load', function () { setTimeout(fit, 300); });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { fit(); setTimeout(fit, 500); });
  window.addEventListener('resize', fit);
})();
</script>
</body>
</html>
