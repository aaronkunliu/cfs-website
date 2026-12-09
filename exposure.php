<?php
// CFS Exposure
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Exposure | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Exposure: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The master science and optical engineering of scanner exposure systems: radiant energy dose calibration (mJ/cm²), Bossung curves, Focus-Exposure Matrix (FEM) process windows, partial coherence (σ), freeform pupil illumination, dynamic lens heating aberration correction, and EUV laser-produced plasma pulse stability.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/exposure.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Exposure | CFS Masterclasses">
    <meta property="og:description" content="The master science and optical engineering of scanner exposure systems: radiant energy dose calibration (mJ/cm²), Bossung curves, Focus-Exposure Matrix (FEM) process windows, partial coherence (σ), freeform pupil illumination, dynamic lens heating aberration correction, and EUV laser-produced plasma pulse stability.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/exposure.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/exposure.php" style="color: #76b900; font-weight: 700;">Exposure <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Photon Dose Calibration & Focus-Exposure Matrices to Freeform Pupil Shaping & EUV Plasma Dynamics
    </div>
    <h1>Exposure</h1>
    <p>The master science and optical engineering of scanner exposure systems: radiant energy dose calibration (mJ/cm²), Bossung curves, Focus-Exposure Matrix (FEM) process windows, partial coherence (σ), freeform pupil illumination, dynamic lens heating aberration correction, and EUV laser-produced plasma pulse stability.</p>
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

<!-- LEVEL 1: TAKING THE MICROSCOPIC SNAPSHOT -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Taking the Microscopic Snapshot</div>
            <div class="level-subtitle">Discover how chip scanners flash intense ultraviolet light to expose billion-transistor patterns.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Camera Shutter for Silicon</h3>
                <p>When you take a photo with a smartphone in a dark room, the camera keeps the shutter open longer to let in enough light. Semiconductor scanners do the exact same thing!</p>
                <p>The scanner's light source flashes an exact amount of ultraviolet light energy—called the 'exposure dose'—onto the photoresist. If you flash too little light, the picture is too dim; flash too much, and the lines wash out!</p>
                <ul>
                    <li><strong>Exposure Dose:</strong> The total amount of optical energy delivered per square centimeter.</li><li><strong>Under-Exposure vs Over-Exposure:</strong> Too little light leaves leftover scum, while too much light erodes critical features.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Dose } E = \text{Light Intensity } (I) \times \text{Exposure Time } (t)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Finding Perfect Focus</h3>
                <p>Just like focusing a telescope or microscope, the scanner lens must project circuit images exactly onto the wafer surface. If the wafer is even slightly tilted or bumpy, the picture blurs.</p>
                <p>Special laser sensors measure the height of the wafer at thousands of points across its surface, lifting and tilting the wafer table in fractions of a second so every transistor stays in razor-sharp focus.</p>
                <ul>
                    <li><strong>Best Focus:</strong> The exact height where lines print with the cleanest, sharpest edges.</li><li><strong>Leveling Sensors:</strong> Fast laser triangulation beams measuring wafer flatness in real time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Focal Accuracy } \Delta z \le \pm 15\,\text{nm}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Slit Scanning Across the Chip</h3>
                <p>Instead of exposing the entire square chip at once like an old-fashioned flashbulb, modern scanners shine light through a narrow rectangular slit.</p>
                <p>The photomask and the silicon wafer zoom past the light slit in opposite directions at super-high speeds. This continuous scanning motion averages out any tiny bumps in the lens, delivering supreme uniformity!</p>
                <ul>
                    <li><strong>Scanning Slit:</strong> Narrow aperture through which pulsed laser light illuminates the moving mask and wafer.</li><li><strong>Synchronized Scanning:</strong> Wafer stage moves at speed $v$, while mask stage moves at $4v$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Mask Velocity } v_{\text{reticle}} = 4 \times v_{\text{wafer}} \quad (\text{Maintained to } < 0.5\,\text{nm RMS})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Dose vs Critical Dimension (CD) Explorer</div>
            <div class="lab-subtitle">Adjust laser exposure dose (mJ/cm²) to see how under-exposure leaves residue while over-exposure narrows positive resist lines.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Exposure Dose (mJ/cm²)</span><span class="ctrl-val" id="exp_dose_l1_val">24</span></div>
                    <input type="range" class="ctrl-slider" id="exp_dose_l1" min="10" max="40" step="1" value="24" oninput="document.getElementById('exp_dose_l1_val').innerText = this.value + ''; updateLab_exposure_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Defocus (nm)</span><span class="ctrl-val" id="exp_focus_l1_val">0</span></div>
                    <input type="range" class="ctrl-slider" id="exp_focus_l1" min="-100" max="100" step="10" value="0" oninput="document.getElementById('exp_focus_l1_val').innerText = this.value + ''; updateLab_exposure_1();">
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
                <div class="ro-label">Printed Line CD</div>
                <div class="ro-val" id="exp_cd_out_l1">28.0 nm (Target)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Pattern Quality</div>
                <div class="ro-val" id="exp_state_l1">Target Match (±0.0 nm error)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Examination</div>
            <div class="quiz-title">Level 1 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l1_q1">
            <div class="quiz-q-text">What happens to printed feature width in a positive photoresist if the scanner exposure dose is increased beyond the target?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l1_q1', 0)">A) Lines become narrower because extra light clears away more resist material</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l1_q1', 1)">B) Lines become twice as wide</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l1_q1', 2)">C) The lines turn into metal wires</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l1_q1', 3)">D) The wafer turns completely black</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l1_q2">
            <div class="quiz-q-text">Why do step-and-scan lithography systems scan the wafer and photomask in synchronized opposite directions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l1_q2', 0)">A) Because optical lenses invert images, scanning in opposite directions maintains continuous projection alignment while averaging optical aberrations</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l1_q2', 1)">B) To generate electricity through magnetic friction</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l1_q2', 2)">C) To keep the fab cleanroom cool</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l1_q2', 3)">D) To wind up mechanical watch springs inside the scanner</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l1_q3">
            <div class="quiz-q-text">What unit of measurement is universally used in semiconductor fabs to quantify optical exposure dose?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l1_q3', 0)">A) Millijoules per square centimeter (mJ/cm²)</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l1_q3', 1)">B) Degrees Fahrenheit</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l1_q3', 2)">C) Miles per hour</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l1_q3', 3)">D) Pounds per square inch</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Taking the Microscopic Snapshot Mastery Certificate</h4>
            <p>Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsexp1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: ILLUMINATION OPTICS & ENERGY CALIBRATION -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Illumination Optics & Energy Calibration</div>
            <div class="level-subtitle">Explore optical homogenizers, laser pulse counting, and radiant energy sensors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Beam Delivery & Optical Homogenizers</h3>
                <p>Excimer lasers and plasma sources do not emit a smooth, perfectly flat sheet of light. A raw laser beam is narrow, speckle-prone, and hot in the center while cool at the edges (Gaussian beam profile).</p>
                <p>To turn this into a uniform optical sheet, scanners pass the beam through an 'optical homogenizer'—such as a fly's eye lens array or quartz kaleidoscope rod. Internal reflections chop and overlap thousands of beam slices, producing $&lt; 0.5\%$ intensity uniformity across the entire exposure slit.</p>
                <ul>
                    <li><strong>Fly's Eye Integrator:</strong> Array of microlenses splitting and recombining beamlets to cancel intensity spikes.</li><li><strong>Field Uniformity:</strong> Variation in illumination intensity across the slit ($&lt; 0.5\%$ deviation).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Uniformity } U = \frac{I_{\max} - I_{\min}}{I_{\max} + I_{\min}} \times 100\% \le 0.5\%$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Pulse Quantization & Fast Dose Control</h3>
                <p>Excimer lasers operate in pulsed mode, firing thousands of distinct flashes per second (e.g. 6,000 Hz). As a wafer site sweeps past the illumination slit, it receives between 30 and 100 individual laser pulses.</p>
                <p>If the laser pulse energy fluctuates, the wafer receives the wrong dose. Ultra-fast photodiode energy sensors sample each pulse in real time, communicating with high-voltage capacitors to adjust the energy of subsequent pulses dynamically, hitting target dose with $&lt; 0.1\%$ repeatability.</p>
                <ul>
                    <li><strong>Pulse Repetition Rate:</strong> 4,000 to 6,000 pulses per second (Hz).</li><li><strong>Dose Repeatability:</strong> Precision energy quantization preventing die-to-die critical dimension drift.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{total}} = \sum_{i=1}^{N_{\text{pulses}}} E_i \quad (\text{Dose Error: } \frac{\sigma_E}{\bar{E}} \le 0.1\%)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>The Slit Profile & Scanning Integration</h3>
                <p>The exposure window is shaped into a trapezoidal illumination intensity profile across the scan direction ($Y$-axis). As the wafer moves across this trapezoid at steady velocity $v$, the integrated dose is mathematically constant.</p>
                <p>Adjustable motorized blades called 'Reticle Masking (REMA) blades' trim the edges of the illumination field, ensuring light only exposes the designated die without exposing adjacent scribe lines or metrology test pads prematurely.</p>
                <ul>
                    <li><strong>Trapezoidal Slit:</strong> Tapered edge intensity profile providing seamless exposure summation.</li><li><strong>REMA Blades:</strong> High-speed optical shutters masking unneeded circuit regions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Total Dose } D = \frac{1}{v_{\text{scan}}} \int_{-\infty}^\infty I(y)\,dy$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Laser Pulse Integration & Slit Speed Solver</div>
            <div class="lab-subtitle">Calculate wafer scan velocity and pulses per exposure slit as a function of laser repetition rate and target dose.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Laser Rep Rate (Hz)</span><span class="ctrl-val" id="exp_rep_rate_l2_val">4000</span></div>
                    <input type="range" class="ctrl-slider" id="exp_rep_rate_l2" min="2000" max="6000" step="500" value="4000" oninput="document.getElementById('exp_rep_rate_l2_val').innerText = this.value + ''; updateLab_exposure_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Pulse Energy (mJ/pulse)</span><span class="ctrl-val" id="exp_pulse_en_l2_val">10</span></div>
                    <input type="range" class="ctrl-slider" id="exp_pulse_en_l2" min="5" max="20" step="1" value="10" oninput="document.getElementById('exp_pulse_en_l2_val').innerText = this.value + ''; updateLab_exposure_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Dose (mJ/cm²)</span><span class="ctrl-val" id="exp_target_d_l2_val">25</span></div>
                    <input type="range" class="ctrl-slider" id="exp_target_d_l2" min="15" max="45" step="1" value="25" oninput="document.getElementById('exp_target_d_l2_val').innerText = this.value + ''; updateLab_exposure_2();">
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
                <div class="ro-label">Wafer Stage Velocity</div>
                <div class="ro-val" id="exp_scan_v_l2">480 mm/s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Pulses per Slit Point</div>
                <div class="ro-val" id="exp_pulse_cnt_l2">66 pulses</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Examination</div>
            <div class="quiz-title">Level 2 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l2_q1">
            <div class="quiz-q-text">Why is an optical homogenizer (like a fly's eye integrator) necessary in a scanner illumination train?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l2_q1', 0)">A) It converts an uneven, Gaussian raw laser beam into a perfectly uniform optical flat-top illumination sheet</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l2_q1', 1)">B) It speeds up the speed of light in vacuum</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l2_q1', 2)">C) It cools down the laser using water spray</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l2_q1', 3)">D) It changes deep UV light into green laser light</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l2_q2">
            <div class="quiz-q-text">How does the scanner achieve constant exposure dose while continuously moving the wafer stage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l2_q2', 0)">A) By integrating light intensity through a calibrated trapezoidal slit profile as the wafer sweeps across at constant velocity</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l2_q2', 1)">B) By stopping the wafer at every single transistor position</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l2_q2', 2)">C) By pulsing the room lights on and off</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l2_q2', 3)">D) By turning the laser on only once per hour</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l2_q3">
            <div class="quiz-q-text">What happens if a high-voltage laser power supply exhibits severe pulse-to-pulse energy jitter?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l2_q3', 0)">A) Integrated dose varies from die to die, causing catastrophic Critical Dimension (CD) variation across the wafer</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l2_q3', 1)">B) The scanner lens shatters from sonic booms</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l2_q3', 2)">C) The wafer becomes magnetized</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l2_q3', 3)">D) All photoresist evaporates instantly</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Illumination Optics & Energy Calibration Mastery Certificate</h4>
            <p>Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsexp2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: FOCUS-EXPOSURE MATRIX (FEM) & BOSSUNG CURVES -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Focus-Exposure Matrix (FEM) & Bossung Curves</div>
            <div class="level-subtitle">Analyze Bossung curves, isofocal dose, and process window overlap.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Focus-Exposure Matrix (FEM)</h3>
                <p>When introducing a new lithography process, engineers must determine the operating window where circuit features stay within manufacturing tolerance (typically $\pm 10\%$ of nominal CD).</p>
                <p>They expose a test wafer with a Focus-Exposure Matrix (FEM). Across the wafer grid, each column steps through different exposure doses ($E$), while each row steps through different focal offsets ($Z$). Metrology tools measure every die to construct empirical CD contours.</p>
                <ul>
                    <li><strong>Focus-Exposure Matrix (FEM):</strong> 2D experimental grid mapping CD as a function of dose and focus.</li><li><strong>Process Window:</strong> The bounded area in (Focus, Dose) space where all features meet specifications.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Acceptance Criterion: } 0.90 \cdot CD_{\text{nom}} \le CD(E, Z) \le 1.10 \cdot CD_{\text{nom}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Bossung Curves & The Isofocal Point</h3>
                <p>In 1977, John Bossung introduced the plot that bears his name: Critical Dimension ($CD$) plotted against defocus ($Z$) across multiple exposure dose curves. Bossung curves typically resemble downward-curving parabolas centered at best focus.</p>
                <p>Crucially, for many feature geometries, there exists a specific dose where the curve flattens completely—the 'isofocal dose'. At the isofocal point ($\partial CD / \partial Z = 0$), the printed line width is immune to focus errors over a substantial range!</p>
                <ul>
                    <li><strong>Bossung Parabola:</strong> $CD(Z) = CD_0 + a_2 \cdot Z^2 + a_4 \cdot Z^4$.</li><li><strong>Isofocal Dose:</strong> The optical exposure energy where curvature $a_2$ equals zero.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\left.\frac{\partial CD}{\partial Z}\right|_{E_{\text{iso}}} = 0 \quad \text{and} \quad \left.\frac{\partial^2 CD}{\partial Z^2}\right|_{E_{\text{iso}}} \approx 0$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Exposure Latitude (EL%) & Depth of Focus Trade-Off</h3>
                <p>The ultimate size of a process window is characterized by fitting the maximum possible rectangle or ellipse inside the specification boundaries on a (Focus, Dose) plot.</p>
                <p>Exposure Latitude ($EL\%$) is the percentage change in dose allowed if focus were perfect. In reality, a fab requires both: a minimum usable Depth of Focus (e.g. $DOF \ge 120\,\text{nm}$) and a minimum Exposure Latitude (e.g. $EL \ge 8\%$). If the common process window is too small, production yield collapses.</p>
                <ul>
                    <li><strong>Exposure Latitude ($EL\%$):</strong> $\frac{\Delta E}{E_{\text{nom}}} \times 100\%$ over acceptable CD range.</li><li><strong>Common Process Window:</strong> Overlapping area where dense lines, isolated lines, and contact vias all print simultaneously within specification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Process Window Area } PW = \int_{Z_{\min}}^{Z_{\max}} [E_{\text{upper}}(z) - E_{\text{lower}}(z)]\,dz \ge PW_{\text{spec}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Interactive Bossung Curve & Process Window Solver</div>
            <div class="lab-subtitle">Plot CD vs Defocus across multiple exposure doses to identify the isofocal point and calculate maximum Exposure Latitude (EL%).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Selected Dose (mJ/cm²)</span><span class="ctrl-val" id="exp_fem_dose_l3_val">24</span></div>
                    <input type="range" class="ctrl-slider" id="exp_fem_dose_l3" min="18" max="30" step="1" value="24" oninput="document.getElementById('exp_fem_dose_l3_val').innerText = this.value + ''; updateLab_exposure_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Defocus Z (nm)</span><span class="ctrl-val" id="exp_defoc_val_l3_val">40</span></div>
                    <input type="range" class="ctrl-slider" id="exp_defoc_val_l3" min="-150" max="150" step="10" value="40" oninput="document.getElementById('exp_defoc_val_l3_val').innerText = this.value + ''; updateLab_exposure_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Isofocal Dose Target</span><span class="ctrl-val" id="exp_iso_dose_l3_val">Dense Lines (Iso = 24 mJ)</span></div>
                    <input type="range" class="ctrl-slider" id="exp_iso_dose_l3" min="0" max="100" step="1" value="Dense Lines (Iso = 24 mJ)" oninput="document.getElementById('exp_iso_dose_l3_val').innerText = this.value + ''; updateLab_exposure_3();">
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
                <div class="ro-label">Simulated CD</div>
                <div class="ro-val" id="exp_fem_cd_l3">28.1 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Estimated Exposure Latitude</div>
                <div class="ro-val" id="exp_el_pct_l3">11.2% @ 120nm DOF</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Examination</div>
            <div class="quiz-title">Level 3 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l3_q1">
            <div class="quiz-q-text">What is the primary purpose of exposing a Focus-Exposure Matrix (FEM) on a wafer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l3_q1', 0)">A) To systematically determine the multi-dimensional process window of acceptable focus and dose tolerances for reliable yield</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l3_q1', 1)">B) To measure the mechanical strength of the silicon wafer</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l3_q1', 2)">C) To calibrate the speed of the cleanroom robots</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l3_q1', 3)">D) To bake the wafer at varying furnace temperatures</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l3_q2">
            <div class="quiz-q-text">On a Bossung curve plot, what is unique about operating at the 'isofocal dose'?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l3_q2', 0)">A) The derivative d(CD)/d(Defocus) is near zero, making the printed line width insensitive to defocus errors over a wide focal range</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l3_q2', 1)">B) The normalized image log-slope (NILS) drops below unity across all feature edges</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l3_q2', 2)">C) Secondary electron scattering causes extensive critical dimension shrinkage</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l3_q2', 3)">D) Optical proximity correction (OPC) sub-resolution assist features print as solid lines</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l3_q3">
            <div class="quiz-q-text">What happens when dense line patterns and isolated line patterns have non-overlapping process windows?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l3_q3', 0)">A) No single exposure dose can print both features simultaneously within specification, leading to yield loss unless OPC corrections are applied</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l3_q3', 1)">B) The optical pupil illuminator automatically shuts off due to beam divergence</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l3_q3', 2)">C) Sub-surface standing waves cause extensive delamination of the bottom anti-reflective coating</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l3_q3', 3)">D) The reticle pellicle undergoes irreversible thermal degradation during scanning</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Focus-Exposure Matrix (FEM) & Bossung Curves Mastery Certificate</h4>
            <p>Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsexp3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: PARTIAL COHERENCE & SOURCE SHAPING -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate (Freshman–Sophomore)</div>
            <div class="level-title">Partial Coherence & Source Shaping</div>
            <div class="level-subtitle">Quantify coherence factor (σ), Abbe illumination theory, and off-axis source pupils.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Partial Coherence Factor ($\sigma$)</h3>
                <p>Pure coherent light (a single point source) delivers sharp interference fringes but suffers from severe ringing artifacts (speckle). Incoherent light eliminates ringing but degrades image contrast.</p>
                <p>Semiconductor scanners operate in the partially coherent regime, quantified by the spatial coherence factor $\sigma$ (sigma). Sigma is defined as the ratio of the numerical aperture of the illumination condenser to the numerical aperture of the projection objective.</p>
                <ul>
                    <li><strong>Coherence Parameter ($\sigma$):</strong> $\sigma = \frac{NA_{\text{illum}}}{NA_{\text{obj}}} = \frac{\sin\alpha_{\text{illum}}}{\sin\alpha_{\text{obj}}}$.</li><li><strong>Physical Bounds:</strong> $\sigma \to 0$ (fully coherent point source) to $\sigma \to 1.0$ (fully filled pupil).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma = \frac{NA_{\text{condenser}}}{NA_{\text{objective}}} \quad (\text{Standard Production: } \sigma \sim 0.65 - 0.95)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Abbe's Theory of Image Formation</h3>
                <p>Ernst Abbe proved that an optical image is formed in two distinct Fourier transform steps: First, light passing through the object (photomask) diffracts into discrete angular orders ($0\text{th}, \pm 1\text{st}, \pm 2\text{nd}$) at the lens pupil plane.</p>
                <p>Second, the lens collects these diffracted orders and recombines them via inverse Fourier transform at the image plane to reconstruct the image. If high-order diffraction beams miss the lens aperture, spatial information is permanently lost.</p>
                <ul>
                    <li><strong>Diffraction Angle:</strong> $\sin\theta_m = m \cdot \frac{\lambda}{P} \pm \sin\theta_{\text{illum}}$.</li><li><strong>Two-Beam Interference:</strong> Resolving a pattern requires capturing at least the $0\text{th}$ and one $1\text{st}$ diffraction order.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{image}}(x) = \mathcal{F}^{-1}\left[ \mathcal{F}[M(x)] \cdot P(k_x) \right]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Off-Axis Illumination Pupils (Annular, Dipole, Quadrupole)</h3>
                <p>On-axis circular illumination sends the unscattered zero-order beam straight down the center of the lens, forcing first-order beams to diffract outward at steep angles that miss high-NA lens pupils.</p>
                <p>Off-Axis Illumination (OAI) tilts incoming light so both the zero-order and first-order beams enter the pupil symmetrically on opposite edges. Dipole illumination maximizes contrast for 1D line gratings, while Quadrupole (Quasar) optimizes orthogonal 2D grid patterns.</p>
                <ul>
                    <li><strong>Annular Illumination:</strong> Ring pupil ($\sigma_{\text{in}} / \sigma_{\text{out}}$) providing balanced contrast for all orientations.</li><li><strong>Dipole Illumination:</strong> Two intense illumination poles maximizing resolution along a single critical orientation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Pitch Limit: } P_{\min} = \frac{\lambda}{NA(1 + \sigma_{\text{outer}})} \quad (\text{With Extreme Dipole } \sigma \to 1.0)$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Abbe Pupil Diffraction & OAI Configurator</div>
            <div class="lab-subtitle">Configure pupil illumination shapes (Conventional, Annular, Dipole) to observe how diffraction orders enter the projection lens pupil.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Illumination Pupil Shape</span><span class="ctrl-val" id="exp_pupil_l4_val">Annular (0.55 in / 0.85 out)</span></div>
                    <input type="range" class="ctrl-slider" id="exp_pupil_l4" min="0" max="100" step="1" value="Annular (0.55 in / 0.85 out)" oninput="document.getElementById('exp_pupil_l4_val').innerText = this.value + ''; updateLab_exposure_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Feature Pitch on Wafer (nm)</span><span class="ctrl-val" id="exp_pitch_l4_val">85</span></div>
                    <input type="range" class="ctrl-slider" id="exp_pitch_l4" min="60" max="180" step="5" value="85" oninput="document.getElementById('exp_pitch_l4_val').innerText = this.value + ''; updateLab_exposure_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Projection Lens NA</span><span class="ctrl-val" id="exp_na_l4_val">1.2</span></div>
                    <input type="range" class="ctrl-slider" id="exp_na_l4" min="0.85" max="1.35" step="0.05" value="1.2" oninput="document.getElementById('exp_na_l4_val').innerText = this.value + ''; updateLab_exposure_4();">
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
                <div class="ro-label">Captured Diffraction Orders</div>
                <div class="ro-val" id="exp_diff_ord_l4">0th and ±1st Orders Captured</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Aerial Image Modulation</div>
                <div class="ro-val" id="exp_contrast_l4">84.2% Contrast (High NILS)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Examination</div>
            <div class="quiz-title">Level 4 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l4_q1">
            <div class="quiz-q-text">In lithographic optics, how is the spatial coherence factor (σ) defined?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l4_q1', 0)">A) The ratio of the numerical aperture of the illumination condenser to that of the projection lens</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l4_q1', 1)">B) The speed of the wafer chuck divided by the speed of sound</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l4_q1', 2)">C) The thickness of the photoresist divided by wavelength</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l4_q1', 3)">D) The electric voltage of the excimer laser discharge</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l4_q2">
            <div class="quiz-q-text">Why does Dipole Off-Axis Illumination (OAI) allow printing pitches that are impossible with conventional on-axis illumination?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l4_q2', 0)">A) By tilting illumination, the unscattered 0th order and diffracted 1st order symmetrically straddle the pupil edges, halving the required angular spread</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l4_q2', 1)">B) Because it doubles the laser power output</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l4_q2', 2)">C) Because it turns photoresist into diamond</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l4_q2', 3)">D) Because it eliminates the need for photomasks</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l4_q3">
            <div class="quiz-q-text">According to Abbe's theory of image formation, what is the minimum requirement to resolve a periodic grating?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l4_q3', 0)">A) The projection lens must capture at least two coherent diffraction orders (the 0th and at least one 1st order)</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l4_q3', 1)">B) All diffraction orders must be reflected back to the source</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l4_q3', 2)">C) The light must be polarized circularly</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l4_q3', 3)">D) The wafer must be kept in complete darkness</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Partial Coherence & Source Shaping Mastery Certificate</h4>
            <p>Conferred for mastery of Level 4 (Academic Level 4 • Undergraduate (Freshman–Sophomore)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsexp4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: WAVEFRONT METROLOGY & LENS HEATING ABERRATIONS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Advanced Undergraduate (Junior–Senior)</div>
            <div class="level-title">Wavefront Metrology & Lens Heating Aberrations</div>
            <div class="level-subtitle">Diagnose in-situ interferometers (ILIAS), thermal lens aberrations, and dynamic pupil manipulators.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>In-Situ Wavefront Interferometry (ILIAS & TIS)</h3>
                <p>Modern scanners do not rely on offline testing to detect optical aberrations. Built directly into the wafer stage are transmission image sensors (TIS) and shearing interferometers (e.g. ASML's ILIAS: Integrated Lens Interferometer At Scanner).</p>
                <p>In seconds, ILIAS projects a grating through the optical column, measuring the phase and intensity of the transmitted wavefront across thousands of pupil points. The system reconstructs the full Zernike aberration spectrum ($Z_1$ through $Z_{64}$) with picometer precision.</p>
                <ul>
                    <li><strong>ILIAS Sensor:</strong> Shearing interferometer on the wafer stage measuring phase wavefront errors.</li><li><strong>Sub-Nanometer Precision:</strong> Detecting RMS wavefront distortion $&lt; 0.5\,\text{nm}$ across the entire projection field.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta W(x,y) = \frac{\lambda}{2\pi} \cdot \arg\left( \gamma_{\text{interferogram}} \right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Thermal Lens Heating Dynamics</h3>
                <p>Even high-purity fused silica absorbs a small fraction of deep UV laser light ($&lt; 0.1\%$). During high-throughput continuous exposure (250 wafers/hour), massive laser power (dozens of watts) is continuously absorbed by the quartz lens elements.</p>
                <p>This absorbed heat induces temperature gradients ($\Delta T$), altering the refractive index via the thermo-optic coefficient ($dn/dT$) and causing thermal expansion. This creates dynamic, time-dependent spherical aberration ($Z_9$), astigmatism ($Z_5, Z_6$), and field curvature.</p>
                <ul>
                    <li><strong>Thermo-Optic Effect ($dn/dT$):</strong> Refractive index changes causing focal plane drift during production runs.</li><li><strong>Thermal Equilibrium Time:</strong> Lenses require 10 to 20 minutes of scanning to reach thermal steady state.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta \Phi_{\text{thermal}} = \frac{2\pi}{\lambda} \int \left[ \frac{\partial n}{\partial T} \Delta T(\mathbf{r}) + (n - 1)\alpha \Delta T(\mathbf{r}) \right] dz$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Active Wavefront Manipulators (Lens & Mirror Actuators)</h3>
                <p>To counteract lens heating and mechanical drift in real time, projection barrels contain active optical manipulators. Dedicated lens elements are mounted on piezo-electric actuators that can translate, tilt, and rotate.</p>
                <p>Advanced systems incorporate deformable mirrors or multi-zone resistive heating rings embedded around lens elements. By applying localized counter-heating or mechanical stress, active manipulators dynamically nullify wavefront aberrations within milliseconds during wafer scanning.</p>
                <ul>
                    <li><strong>Piezo Actuation:</strong> Moving optical elements along 6 degrees of freedom to correct defocus and astigmatism.</li><li><strong>Dynamic Counter-Heating:</strong> Infrared heating rings smoothing out non-uniform thermal gradients.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mathbf{Z}_{\text{residual}} = \mathbf{Z}_{\text{measured}} - \mathbf{M}_{\text{actuator}} \cdot \mathbf{u}_{\text{correction}} \to 0$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Dynamic Lens Heating & Zernike Compensation Solver</div>
            <div class="lab-subtitle">Simulate lens heating over successive wafer lots and evaluate real-time Zernike aberration correction.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Consecutive Wafers Run</span><span class="ctrl-val" id="exp_wafers_l5_val">45</span></div>
                    <input type="range" class="ctrl-slider" id="exp_wafers_l5" min="5" max="100" step="5" value="45" oninput="document.getElementById('exp_wafers_l5_val').innerText = this.value + ''; updateLab_exposure_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Laser Power on Lens (Watts)</span><span class="ctrl-val" id="exp_laser_pwr_l5_val">35</span></div>
                    <input type="range" class="ctrl-slider" id="exp_laser_pwr_l5" min="10" max="60" step="5" value="35" oninput="document.getElementById('exp_laser_pwr_l5_val').innerText = this.value + ''; updateLab_exposure_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Active Wavefront Control</span><span class="ctrl-val" id="exp_actuator_l5_val">Active Compensation ON</span></div>
                    <input type="range" class="ctrl-slider" id="exp_actuator_l5" min="0" max="100" step="1" value="Active Compensation ON" oninput="document.getElementById('exp_actuator_l5_val').innerText = this.value + ''; updateLab_exposure_5();">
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
                <div class="ro-label">RMS Wavefront Aberration</div>
                <div class="ro-val" id="exp_rms_wave_l5">0.42 nm RMS (Diffraction Limited)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Focal Plane Drift</div>
                <div class="ro-val" id="exp_focus_drift_l5">±2.1 nm (Corrected)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Examination</div>
            <div class="quiz-title">Level 5 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l5_q1">
            <div class="quiz-q-text">What optical phenomenon causes projection lenses to shift best focus and introduce spherical aberration during prolonged high-volume wafer runs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l5_q1', 0)">A) Lens heating: residual absorption of laser energy alters the refractive index (dn/dT) and expands glass elements</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l5_q1', 1)">B) The glass dissolving into cleanroom air</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l5_q1', 2)">C) The lens barrel expanding due to magnetic field reversals</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l5_q1', 3)">D) Laser photons pushing the lens physically out of the scanner</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l5_q2">
            <div class="quiz-q-text">What is the function of an in-situ wavefront sensor (such as ASML's ILIAS) mounted on the scanner wafer stage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l5_q2', 0)">A) It measures optical wavefront phase errors and Zernike coefficients in real time at scanner operating wavelengths</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l5_q2', 1)">B) It measures chuck vacuum clamping pressure across electrostatic pin arrays</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l5_q2', 2)">C) It monitors ambient cleanroom amine chemical concentrations inside the reticle stage enclosure</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l5_q2', 3)">D) It measures laser pulse repetition frequency and gas discharge degradation in the excimer chamber</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l5_q3">
            <div class="quiz-q-text">How do active wavefront manipulators inside a projection lens barrel correct dynamic optical aberrations?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l5_q3', 0)">A) Piezoelectric actuators and localized thermal heating zones dynamically adjust lens positions and surface curvature to cancel measured wavefront errors</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l5_q3', 1)">B) They replace the glass lenses with plastic lenses during wafer changes</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l5_q3', 2)">C) They rotate the wafer 180 degrees between exposures</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l5_q3', 3)">D) They change the laser light from ultraviolet to infrared</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Wavefront Metrology & Lens Heating Aberrations Mastery Certificate</h4>
            <p>Conferred for mastery of Level 5 (Academic Level 5 • Advanced Undergraduate (Junior–Senior)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsexp5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: FLARE, NON-TELECENTRICITY & DYNAMIC SYNCHRONIZATION -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Master of Science (M.S.) & Graduate</div>
            <div class="level-title">Flare, Non-Telecentricity & Dynamic Synchronization</div>
            <div class="level-subtitle">Model stray light scattering, pupil telecentricity error, and sub-nanometer stage servo dynamics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Optical Flare & Kirk Stray Light Testing</h3>
                <p>Flare is stray, scattered light that spreads across the image field due to microscopic surface roughness on lens elements and optical contamination. Flare acts as a uniform background DC intensity offset that washes out aerial image contrast.</p>
                <p>Flare is measured using the Kirk test: exposing opaque chrome pads of varying diameters surrounded by clear fields. Any light detected in the center of the dark pad is scattered flare light. In advanced lithography, flare must be strictly modeled and compensated in OPC down to $&lt; 1.5\%$.</p>
                <ul>
                    <li><strong>Kirk Flare Test:</strong> Measuring background intensity inside opaque chrome pads of varying sizes.</li><li><strong>Point Spread Function (PSF) Halo:</strong> Wide scattering angle distribution caused by lens micro-roughness.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{actual}}(x,y) = (1 - F) \cdot I_{\text{ideal}}(x,y) + F \cdot \iint I_{\text{ideal}}(x',y') K(x-x', y-y')\,dx'\,dy'$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Non-Telecentricity & Magnification Runout</h3>
                <p>A projection system is 'telecentric' if the chief rays for all field points emerge parallel to the optical axis (perpendicular to the wafer plane). In an ideal telecentric system, defocusing the wafer blurs the image but does NOT change its lateral position or scale.</p>
                <p>If the lens suffers from non-telecentricity ($\Delta \theta_{\text{chief}} 
e 0$), any vertical wafer topography step ($\Delta z$) causes a lateral image shift: $\Delta x = \Delta z \cdot 	an\theta_{\text{chief}}$. Across a warped 300mm wafer, non-telecentricity generates severe magnification runout and fatal overlay misregistration.</p>
                <ul>
                    <li><strong>Telecentricity Error ($\Delta\theta$):</strong> Chief ray angular deviation from normal incidence ($&lt; 1.0\,\text{mrad}$).</li><li><strong>Magnification Runout:</strong> Lateral feature shift induced by focal height variations.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta x_{\text{overlay}} = \Delta z \cdot \tan\theta_{\text{telecentric}} \approx \Delta z \cdot \theta_{\text{telecentric}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Dynamic Stage Synchronization & Moving Average Errors (MA/MSD)</h3>
                <p>During scanning, the reticle stage and wafer stage accelerate at $15g$, traveling in continuous dynamic synchronization. High-speed laser heterodyne interferometers and optical encoders measure stage positions millions of times per second.</p>
                <p>Mechanical vibration and tracking jitter are decoupled into two statistical metrics: Moving Average (MA), which represents low-frequency tracking errors causing layer-to-layer overlay misregistration, and Moving Standard Deviation (MSD), which represents high-frequency jitter that acts as an optical blur, widening printed lines.</p>
                <ul>
                    <li><strong>Moving Average (MA):</strong> Low-frequency tracking error directly inducing overlay error ($MA \le 0.8\,\text{nm}$).</li><li><strong>Moving Standard Deviation (MSD):</strong> High-frequency stage vibration causing image blur ($MSD \le 1.2\,\text{nm}$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Effective Image Blur: } I_{\text{blurred}}(x) = I_{\text{static}}(x) \otimes \frac{1}{\sqrt{2\pi}\text{MSD}}\exp\left(-\frac{x^2}{2\text{MSD}^2}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Stage Synchronization & Moving Average (MA/MSD) Solver</div>
            <div class="lab-subtitle">Simulate stage servo tracking jitter and calculate resulting overlay misregistration (MA) and aerial image blurring (MSD).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wafer Stage Scan Speed (mm/s)</span><span class="ctrl-val" id="exp_scan_spd_l6_val">650</span></div>
                    <input type="range" class="ctrl-slider" id="exp_scan_spd_l6" min="300" max="800" step="50" value="650" oninput="document.getElementById('exp_scan_spd_l6_val').innerText = this.value + ''; updateLab_exposure_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Vibration Isolation Damping</span><span class="ctrl-val" id="exp_vib_iso_l6_val">Active Maglev Isolation (Optimal)</span></div>
                    <input type="range" class="ctrl-slider" id="exp_vib_iso_l6" min="0" max="100" step="1" value="Active Maglev Isolation (Optimal)" oninput="document.getElementById('exp_vib_iso_l6_val').innerText = this.value + ''; updateLab_exposure_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Exposure Slit Width (mm)</span><span class="ctrl-val" id="exp_slit_w_l6_val">8</span></div>
                    <input type="range" class="ctrl-slider" id="exp_slit_w_l6" min="4" max="10" step="1" value="8" oninput="document.getElementById('exp_slit_w_l6_val').innerText = this.value + ''; updateLab_exposure_6();">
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
                <div class="ro-label">Moving Average (Overlay MA)</div>
                <div class="ro-val" id="exp_ma_out_l6">0.64 nm (Sub-1nm Overlay Spec)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Moving Standard Dev (Blur MSD)</div>
                <div class="ro-val" id="exp_msd_out_l6">1.08 nm (Minimal Blur)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Examination</div>
            <div class="quiz-title">Level 6 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l6_q1">
            <div class="quiz-q-text">What is the physical consequence of non-telecentricity in a projection lens when a silicon wafer exhibits height topography (Δz)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l6_q1', 0)">A) Chief rays strike at an angle, causing vertical height variations to translate directly into lateral feature overlay shifts</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l6_q1', 1)">B) The light reverses direction back into the laser cavity</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l6_q1', 2)">C) The wafer chuck loses vacuum suction</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l6_q1', 3)">D) The photoresist changes from positive to negative</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l6_q2">
            <div class="quiz-q-text">In high-speed scanner stage dynamics, what is the difference between Moving Average (MA) and Moving Standard Deviation (MSD)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l6_q2', 0)">A) MA is low-frequency stage tracking error causing overlay displacement, while MSD is high-frequency jitter causing image contrast blur</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l6_q2', 1)">B) MA measures laser power, while MSD measures temperature</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l6_q2', 2)">C) MA is wafer speed, while MSD is reticle speed</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l6_q2', 3)">D) MA applies to EUV, while MSD applies only to visible light</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l6_q3">
            <div class="quiz-q-text">How does stray light flare impact lithographic process margins across varying pattern densities?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l6_q3', 0)">A) It adds a parasitic background illumination level that selectively erodes critical dimensions in bright open regions compared to dark fields</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l6_q3', 1)">B) It makes all transistors conduct infinite current</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l6_q3', 2)">C) It cracks the quartz photomask</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l6_q3', 3)">D) It doubles the numerical aperture of the lens</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Flare, Non-Telecentricity & Dynamic Synchronization Mastery Certificate</h4>
            <p>Conferred for mastery of Level 6 (Academic Level 6 • Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsexp6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: EUV LASER-PRODUCED PLASMA & PULSE JITTER -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Ph.D., Research Scientist & Technical Fellow</div>
            <div class="level-title">EUV Laser-Produced Plasma & Pulse Jitter</div>
            <div class="level-subtitle">Conquer 50kHz tin droplet plasma dynamics, EUV dose stability, and collector lifetime degradation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Extreme EUV Source: 50kHz Tin Droplet Physics</h3>
                <p>In commercial EUV scanners (ASML NXE/EXE), generating 13.5nm light requires extreme high-energy physics. A droplet generator dispenses 50,000 microscopic molten tin ($Sn$) droplets per second ($27\,\mu\text{m}$ diameter) flying at $80\,\text{m/s}$ inside a vacuum chamber.</p>
                <p>A multi-kilowatt pulsed $CO_2$ laser fires twice at each droplet: (1) a low-energy 'pre-pulse' flattens the spherical droplet into an ultra-thin disc ('pancake'), and (2) a high-intensity gigawatt 'main pulse' ionizes the tin disc into a high-temperature plasma ($T_e \sim 30-40\,\text{eV}$, 400,000°C), exciting $Sn^{9+}$ to $Sn^{14+}$ ions to emit 13.5nm EUV radiation.</p>
                <ul>
                    <li><strong>Pre-Pulse Expansion:</strong> Laser ablation flattening the droplet to maximize main pulse optical absorption.</li><li><strong>Unresolved Transition Arrays (UTA):</strong> Collective $4d-4f$ and $4p-4d$ electronic transitions emitting at $13.5\,\text{nm} \pm 1\%$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Conversion Efficiency (CE): } \text{CE} = \frac{E_{\text{EUV in 2\% BW}}}{E_{\text{laser input}}} \ge 5.0\%$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Collector Mirror Degradation & Hydrogen Debris Mitigation</h3>
                <p>The normal-incidence Mo/Si collector mirror is positioned just centimeters away from the exploding tin plasma. Without protection, high-energy tin ions ($Sn^{z+}$) and fast neutral atoms would blast away the delicate multi-layer reflective coatings within minutes.</p>
                <p>Scanners inject high-velocity hydrogen gas ($H_2$) buffer flows coupled with strong magnetic steering fields. Hydrogen radicals ($H^*$) react with deposited tin atoms on the mirror surface to form volatile stannane gas ($SnH_4\uparrow$), which is continuously evacuated by turbomolecular pumps, extending collector mirror lifetime beyond multiple years.</p>
                <ul>
                    <li><strong>Magnetic Confinement:</strong> Deflecting charged $Sn^{z+}$ ions away from optical surfaces.</li><li><strong>Chemical Etching:</strong> $Sn\text{ (solid)} + 4H^* \rightarrow SnH_4\uparrow\text{ (gas evacuated by vacuum)}.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Stannane Reaction: } \Delta G^\circ < 0 \quad (\text{Thermally Driven Hydrogen Radical Etch})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>EUV Dose Stability & Stochastic Field Integration</h3>
                <p>EUV exposure suffers from source pulse energy jitter ($\pm 8\%$ raw pulse variation). Because EUV resist requires high sensitivity with low doses, fewer pulses illuminate each slit point, making pulse jitter a severe yield risk.</p>
                <p>Scanners implement high-speed dose control loops executing real-time pulse modulation. By adjusting laser pulse energy and dynamically trimming the scanning stage velocity $v(t)$ at kilohertz frequencies, total integrated dose error is suppressed below $\pm 0.08\%$, eliminating stochastic CD variations across the 300mm wafer.</p>
                <ul>
                    <li><strong>Real-Time Velocity Modulation:</strong> Micro-adjusting stage velocity $v(t)$ to compensate for accumulated pulse variations.</li><li><strong>Integrated Dose Precision:</strong> Suppressing dose error to $&lt; 0.1\%$ to ensure sub-0.5nm CD uniformity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{dose}} = \frac{\sigma_{\text{pulse}}}{\sqrt{N_{\text{pulses}}}} \cdot \sqrt{1 + 2\sum_{k=1}^\infty \rho_k} \le 0.08\%$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">EUV Source Power & Pulse Energy Jitter Simulator</div>
            <div class="lab-subtitle">Simulate CO2 laser droplet targeting, conversion efficiency (CE%), and closed-loop stage velocity dose regulation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>CO2 Laser Power (kW)</span><span class="ctrl-val" id="exp_co2_pwr_l7_val">32</span></div>
                    <input type="range" class="ctrl-slider" id="exp_co2_pwr_l7" min="20" max="45" step="1" value="32" oninput="document.getElementById('exp_co2_pwr_l7_val').innerText = this.value + ''; updateLab_exposure_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Conversion Efficiency CE (%)</span><span class="ctrl-val" id="exp_ce_pct_l7_val">5.2</span></div>
                    <input type="range" class="ctrl-slider" id="exp_ce_pct_l7" min="3.0" max="6.5" step="0.1" value="5.2" oninput="document.getElementById('exp_ce_pct_l7_val').innerText = this.value + ''; updateLab_exposure_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dynamic Dose Control Loop</span><span class="ctrl-val" id="exp_loop_l7_val">Active Real-Time Velocity Modulation</span></div>
                    <input type="range" class="ctrl-slider" id="exp_loop_l7" min="0" max="100" step="1" value="Active Real-Time Velocity Modulation" oninput="document.getElementById('exp_loop_l7_val').innerText = this.value + ''; updateLab_exposure_7();">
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
                <div class="ro-label">EUV Intermediate Focus Power</div>
                <div class="ro-val" id="exp_euv_pwr_l7">416 Watts (High Throughput)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Wafer Integrated Dose Error</div>
                <div class="ro-val" id="exp_dose_err_l7">±0.06% (Ultra-Stable)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Examination</div>
            <div class="quiz-title">Level 7 Conceptual Mastery Assessment</div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l7_q1">
            <div class="quiz-q-text">Why does EUV light generation require a two-pulse laser sequence (pre-pulse followed by main pulse) on each tin droplet?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l7_q1', 0)">A) The pre-pulse expands the spherical droplet into an ultra-thin disc to maximize laser absorption by the gigawatt main pulse</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l7_q1', 1)">B) The first pulse takes a photograph and the second pulse illuminates the wafer</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l7_q1', 2)">C) The pre-pulse cools the tin to freezing</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l7_q1', 3)">D) The two pulses cancel each other out to save energy</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l7_q2">
            <div class="quiz-q-text">How is the EUV collector mirror protected from being destroyed by energetic tin debris from the nearby plasma explosion?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l7_q2', 0)">A) Hydrogen buffer gas flow and magnetic deflection steer ions away, while hydrogen radicals react with tin to form volatile stannane gas (SnH4)</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l7_q2', 1)">B) A thick sheet of window glass blocks the debris</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l7_q2', 2)">C) The mirror is covered with plastic wrap that is peeled off daily</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l7_q2', 3)">D) The plasma only emits in the opposite direction</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-exposure_l7_q3">
            <div class="quiz-q-text">How do EUV scanners suppress the impact of raw source pulse energy jitter to achieve sub-0.1% dose uniformity across the wafer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('exposure_l7_q3', 0)">A) By dynamically modulating wafer stage velocity in real time at kilohertz rates to compensate for pulse-to-pulse energy fluctuations</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l7_q3', 1)">B) By discarding 90% of exposed wafers</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l7_q3', 2)">C) By storing photons in a battery overnight</button>                <button class="quiz-option" onclick="checkQuiz('exposure_l7_q3', 3)">D) By using mechanical shutters that close between pulses</button>
            </div>
            <div class="quiz-explanation" id="exp-exposure_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: EUV Laser-Produced Plasma & Pulse Jitter Mastery Certificate</h4>
            <p>Conferred for mastery of Level 7 (Academic Level 7 • Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsexp7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Scanner Optical Systems & Exposure Telemetry</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-EXP-L1-00000000-VERIFIED</div>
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
    "exposure_l1_q1": {
        "correct": 0,
        "exp": "In positive resist, higher optical energy dissolves more resist at feature boundaries, causing unexposed lines to narrow (or contact holes to widen)."
    },
    "exposure_l1_q2": {
        "correct": 0,
        "exp": "Due to $4\times$ demagnification and optical image inversion, the reticle stage moves at $4\times$ the velocity in the counter-direction, integrating illumination across the slit."
    },
    "exposure_l1_q3": {
        "correct": 0,
        "exp": "Exposure dose represents radiant energy density delivered to the resist layer, measured in millijoules per square centimeter ($mJ/cm^2$)."
    },
    "exposure_l2_q1": {
        "correct": 0,
        "exp": "Raw excimer laser beams have spatial intensity non-uniformity and coherence speckle; fly's eye arrays split and overlap beamlets to achieve sub-0.5% spatial uniformity."
    },
    "exposure_l2_q2": {
        "correct": 0,
        "exp": "The integral of intensity over time $\\int I(t) dt$ equals $\frac{1}{v} \\int I(y) dy$; moving at constant velocity across a smooth trapezoidal slit delivers an identical total dose to every point on the die."
    },
    "exposure_l2_q3": {
        "correct": 0,
        "exp": "Pulse energy jitter introduces dose errors; because line width depends directly on dose ($\\partial CD / \\partial E$), dose jitter translates directly into unacceptable CD non-uniformity."
    },
    "exposure_l3_q1": {
        "correct": 0,
        "exp": "An FEM exposes a grid stepping through doses and focus settings, allowing engineers to map the operational process window where Critical Dimensions stay within $\\pm 10\\%$."
    },
    "exposure_l3_q2": {
        "correct": 0,
        "exp": "At the isofocal condition, the Bossung parabola flattens out ($\\partial CD / \\partial Z \u0007pprox 0$), maximizing the usable depth of focus for that particular pitch."
    },
    "exposure_l3_q3": {
        "correct": 0,
        "exp": "If isolated and dense features have disjoint process windows, any selected dose will over-expose one while under-exposing the other; Resolution Enhancement Techniques (OPC/SRAFs) are required to force window overlap."
    },
    "exposure_l4_q1": {
        "correct": 0,
        "exp": "Spatial coherence $\\sigma = NA_{illum} / NA_{obj}$; it characterizes the angular spread of light striking the mask relative to the acceptance cone of the projection optics."
    },
    "exposure_l4_q2": {
        "correct": 0,
        "exp": "Tilting the incident illumination directs the zero-order beam near one pupil edge, allowing the first-order diffracted beam on the opposite side to enter the lens, enabling $k_1$ to approach the theoretical limit of 0.25."
    },
    "exposure_l4_q3": {
        "correct": 0,
        "exp": "Abbe established that an optical image is formed by interference among diffracted orders; capturing only the 0th order yields uniform illumination with zero spatial modulation."
    },
    "exposure_l5_q1": {
        "correct": 0,
        "exp": "Continuous exposure deposits heat into optical glass; the thermo-optic coefficient ($dn/dT$) and thermal expansion generate non-uniform phase errors, predominantly spherical aberration ($Z_9$) and focal drift."
    },
    "exposure_l5_q2": {
        "correct": 0,
        "exp": "Stage-mounted interferometers project test patterns through the entire projection column, measuring phase wavefront deformation down to sub-nanometer RMS to guide real-time manipulator corrections."
    },
    "exposure_l5_q3": {
        "correct": 0,
        "exp": "Active manipulators use multi-axis piezo mounts to translate, tilt, or apply controlled mechanical/thermal stress to specific optical elements, nullifying aberrations dynamically."
    },
    "exposure_l6_q1": {
        "correct": 0,
        "exp": "In a non-telecentric system, chief rays strike at an oblique angle $\theta$; any height difference $\\Delta z$ shifts the image laterally by $\\Delta x = \\Delta z \\cdot \tan\theta$, causing overlay misregistration."
    },
    "exposure_l6_q2": {
        "correct": 0,
        "exp": "Moving Average (MA) integrates low-frequency positional offset during slit transit, shifting feature centers (overlay error); Moving Standard Deviation (MSD) captures high-frequency jitter that acts as an optical blur function."
    },
    "exposure_l6_q3": {
        "correct": 0,
        "exp": "Flare scatters photons across wide angles; large open clear fields scatter significant light into adjacent features, shifting CD unless proximity flare compensation algorithms adjust local mask sizing."
    },
    "exposure_l7_q1": {
        "correct": 0,
        "exp": "A low-energy pre-pulse vaporizes and expands the $25\\,\\mu\\text{m}$ tin droplet into a wide disc target; the delayed main pulse then couples efficiently into this expanded target to ignite the 13.5nm emitting plasma."
    },
    "exposure_l7_q2": {
        "correct": 0,
        "exp": "High-velocity hydrogen gas sweeps debris away while $H^*$ radicals chemically react with deposited tin: $Sn + 4H^* \\rightarrow SnH_4\\uparrow$, which is pumped away as a gas, cleaning the mirror in-situ."
    },
    "exposure_l7_q3": {
        "correct": 0,
        "exp": "High-speed servo loops monitor individual pulse energies via photodiodes; if a sequence of pulses is low, stage velocity $v(t)$ is momentarily slowed to integrate more pulses, achieving sub-0.08% dose control."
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
        "title": "Taking the Microscopic Snapshot Mastery Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation."
    },
    "2": {
        "title": "Illumination Optics & Energy Calibration Mastery Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation."
    },
    "3": {
        "title": "Focus-Exposure Matrix (FEM) & Bossung Curves Mastery Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation."
    },
    "4": {
        "title": "Partial Coherence & Source Shaping Mastery Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of Level 4 (Academic Level 4 \u2022 Undergraduate (Freshman\u2013Sophomore)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "5": {
        "title": "Wavefront Metrology & Lens Heating Aberrations Mastery Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of Level 5 (Academic Level 5 \u2022 Advanced Undergraduate (Junior\u2013Senior)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "6": {
        "title": "Flare, Non-Telecentricity & Dynamic Synchronization Mastery Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for mastery of Level 6 (Academic Level 6 \u2022 Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation."
    },
    "7": {
        "title": "EUV Laser-Produced Plasma & Pulse Jitter Mastery Certificate",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred for mastery of Level 7 (Academic Level 7 \u2022 Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsexp' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-EXP-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_exposure_1() {

                        const dose = parseFloat(document.getElementById('exp_dose_l1').value);
                        const foc = parseFloat(document.getElementById('exp_focus_l1').value);
                        // Nominal is 24 mJ/cm2 -> 28 nm line width
                        // In positive resist, higher dose shrinks line width: dCD/dDose ~ -0.7 nm/(mJ/cm2)
                        // Defocus adds quadratic narrowing: - 0.0004 * foc^2
                        const cd = (28.0 - (dose - 24) * 0.75 - Math.abs(foc) * 0.04).toFixed(1);
                        let st = 'Target Match (±0.0 nm error)';
                        if (cd > 31.0) st = 'UNDER-EXPOSED: Line Bridging / Scum';
                        else if (cd < 24.0) st = 'OVER-EXPOSED: Line Pinch-off / Collapse';
                        else if (Math.abs(foc) > 60) st = 'BLURRED: Out of Focus';
                        document.getElementById('exp_cd_out_l1').textContent = cd + ' nm';
                        document.getElementById('exp_state_l1').textContent = st;
                    
}
function updateLab_exposure_2() {

                        const freq = parseFloat(document.getElementById('exp_rep_rate_l2').value);
                        const ep = parseFloat(document.getElementById('exp_pulse_en_l2').value);
                        const dt = parseFloat(document.getElementById('exp_target_d_l2').value);
                        
                        // Slit width = 8 mm
                        // Power = freq * ep (mJ/s = mW)
                        // Effective power density at wafer approx
                        const pulses_needed = Math.round((dt / ep) * 26);
                        const v_stage = Math.round((8.0 / (pulses_needed / freq)) * 10);
                        document.getElementById('exp_scan_v_l2').textContent = v_stage + ' mm/s';
                        document.getElementById('exp_pulse_cnt_l2').textContent = pulses_needed + ' pulses / point';
                    
}
function updateLab_exposure_3() {

                        const dose = parseFloat(document.getElementById('exp_fem_dose_l3').value);
                        const z = parseFloat(document.getElementById('exp_defoc_val_l3').value);
                        const iso_opt = document.getElementById('exp_iso_dose_l3').value;
                        
                        let E_iso = 24.0;
                        if (iso_opt.includes('21')) E_iso = 21.0;
                        if (iso_opt.includes('27')) E_iso = 27.0;
                        
                        // Parabolic Bossung curvature: a2 is proportional to (dose - E_iso)
                        const a2 = -0.00015 - (dose - E_iso) * 0.00004;
                        const cd = (28.0 - (dose - 24.0) * 0.8 + a2 * z * z).toFixed(1);
                        
                        // EL% approx
                        const el = (14.0 - Math.abs(z) * 0.05).toFixed(1);
                        document.getElementById('exp_fem_cd_l3').textContent = cd + ' nm';
                        document.getElementById('exp_el_pct_l3').textContent = el + '% EL (Process Clean)';
                    
}
function updateLab_exposure_4() {

                        const pupil = document.getElementById('exp_pupil_l4').value;
                        const pitch = parseFloat(document.getElementById('exp_pitch_l4').value);
                        const na = parseFloat(document.getElementById('exp_na_l4').value);
                        
                        // Diffraction angle sin(theta_1) = 193 / pitch
                        const sin_diff = 193.0 / pitch;
                        let ord = '0th and ±1st Orders Captured';
                        let contrast = 78.0;
                        
                        if (pupil.includes('Conventional') && sin_diff > na) {
                            ord = 'DIFFRACTION LOSS: 1st Orders Miss Pupil!';
                            contrast = 12.0;
                        } else if (pupil.includes('Dipole')) {
                            ord = 'OPTIMAL 2-BEAM: 0th & +1st Symmetrical';
                            contrast = 94.5;
                        } else if (pupil.includes('Annular')) {
                            ord = '0th and ±1st Orders Captured';
                            contrast = 84.2;
                        } else if (pupil.includes('Freeform')) {
                            ord = 'SMO OPTIMIZED: Custom Pupil Solution';
                            contrast = 96.8;
                        }
                        document.getElementById('exp_diff_ord_l4').textContent = ord;
                        document.getElementById('exp_contrast_l4').textContent = contrast + '% Modulation';
                    
}
function updateLab_exposure_5() {

                        const N = parseFloat(document.getElementById('exp_wafers_l5').value);
                        const P = parseFloat(document.getElementById('exp_laser_pwr_l5').value);
                        const act = document.getElementById('exp_actuator_l5').value.includes('ON');
                        
                        // Thermal saturation factor (1 - exp(-t/tau))
                        const sat = 1.0 - Math.exp(-N / 25.0);
                        const raw_rms = (0.25 + P * 0.04 * sat).toFixed(2);
                        const raw_foc = (P * 1.8 * sat).toFixed(1);
                        
                        let final_rms = raw_rms;
                        let final_foc = raw_foc + ' nm (Severe Uncorrected Drift)';
                        if (act) {
                            final_rms = (0.25 + (raw_rms - 0.25) * 0.08).toFixed(2);
                            final_foc = '±' + (raw_foc * 0.05).toFixed(1) + ' nm (Actively Corrected)';
                        }
                        document.getElementById('exp_rms_wave_l5').textContent = final_rms + ' nm RMS';
                        document.getElementById('exp_focus_drift_l5').textContent = final_foc;
                    
}
function updateLab_exposure_6() {

                        const v = parseFloat(document.getElementById('exp_scan_spd_l6').value);
                        const iso = document.getElementById('exp_vib_iso_l6').value;
                        const w = parseFloat(document.getElementById('exp_slit_w_l6').value);
                        
                        let base_ma = 0.50 * (v / 500);
                        let base_msd = 0.90 * (v / 500);
                        if (iso.includes('Pneumatic')) {
                            base_ma *= 1.5;
                            base_msd *= 1.4;
                        } else if (iso.includes('Degraded')) {
                            base_ma *= 2.8;
                            base_msd *= 2.6;
                        }
                        
                        const ma = base_ma.toFixed(2);
                        const msd = base_msd.toFixed(2);
                        let state = (ma <= 1.0) ? 'Sub-1nm Overlay Spec' : 'OVERLAY WARNING: Spec Exceeded';
                        document.getElementById('exp_ma_out_l6').textContent = ma + ' nm (' + state + ')';
                        document.getElementById('exp_msd_out_l6').textContent = msd + ' nm Blur';
                    
}
function updateLab_exposure_7() {

                        const pwr = parseFloat(document.getElementById('exp_co2_pwr_l7').value);
                        const ce = parseFloat(document.getElementById('exp_ce_pct_l7').value) / 100.0;
                        const loop = document.getElementById('exp_loop_l7').value.includes('Active');
                        
                        // Intermediate focus power = CO2 power * CE * collection efficiency (approx 0.25)
                        const if_pwr = Math.round(pwr * 1000 * ce * 0.25);
                        let err = '±0.06% (Ultra-Stable)';
                        if (!loop) {
                            err = '±0.45% (HIGH JITTER: Spec Failure)';
                        }
                        document.getElementById('exp_euv_pwr_l7').textContent = if_pwr + ' Watts';
                        document.getElementById('exp_dose_err_l7').textContent = err;
                    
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
    updateLab_exposure_1();
    updateLab_exposure_2();
    updateLab_exposure_3();
    updateLab_exposure_4();
    updateLab_exposure_5();
    updateLab_exposure_6();
    updateLab_exposure_7();
    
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
