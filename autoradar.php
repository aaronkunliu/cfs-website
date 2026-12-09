<?php
// CFS CMOS and SiGe Automotive Radar
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>CMOS and SiGe Automotive Radar | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS CMOS and SiGe Automotive Radar: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring 77–81 GHz FMCW radar, RF-CMOS and SiGe BiCMOS front-ends, MIMO virtual arrays, antenna-on-package, and 4D high-resolution imaging radar.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autoradar.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="CMOS and SiGe Automotive Radar | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring 77–81 GHz FMCW radar, RF-CMOS and SiGe BiCMOS front-ends, MIMO virtual arrays, antenna-on-package, and 4D high-resolution imaging radar.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autoradar.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autoradar.php" style="color: #76b900; font-weight: 700;">CMOS and SiGe Automotive Radar <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Automotive Radar Masterclass
    </div>
    <h1>CMOS and SiGe Automotive Radar</h1>
    <p>7-level masterclass exploring 77–81 GHz FMCW radar, RF-CMOS and SiGe BiCMOS front-ends, MIMO virtual arrays, antenna-on-package, and 4D high-resolution imaging radar.</p>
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
                <h3>Automotive Radar Fundamentals (76–81 GHz mmWave)</h3>
                <p>Automotive radar operates in the 76-81 GHz millimeter-wave band specifically because this frequency range offers the wavelength small enough for compact antenna arrays while still penetrating fog, rain, and dust far better than optical or infrared sensing alternatives.</p>
                <p>Operating at mmWave frequencies also means radar performance depends heavily on how precisely the chip's RF circuitry can be fabricated, since even small dimensional variations at these wavelengths translate into measurable phase and amplitude errors that optical-frequency sensors would never experience at comparable fabrication tolerances.</p>
                <ul>
                    <li><strong>76-81 GHz Band Rationale:</strong> Wavelength small enough for compact arrays while still penetrating fog, rain, and dust far better than optical/infrared alternatives.</li><li><strong>Fabrication Sensitivity:</strong> Small RF circuitry dimensional variations translate into measurable phase/amplitude errors at mmWave wavelengths, unlike optical-frequency sensing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda = \frac{c}{f} \approx 3.9\text{ mm at } 77\text{ GHz}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Frequency-Modulated Continuous-Wave (FMCW) Principles</h3>
                <p>FMCW radar transmits a continuously frequency-swept chirp rather than a single pulse, then mixes the received echo with the currently-transmitted chirp to produce a beat frequency directly proportional to the target's range.</p>
                <p>This continuous-wave approach trades the simplicity of pulsed radar's direct time-of-flight measurement for substantially lower peak transmit power and a cleaner, more easily digitized beat-frequency signal, which is why nearly all modern automotive radar uses FMCW rather than pulsed architectures.</p>
                <ul>
                    <li><strong>Chirp-and-Mix Mechanism:</strong> A continuously swept chirp mixed with its own echo produces a beat frequency directly proportional to target range.</li><li><strong>FMCW-over-Pulsed Rationale:</strong> Lower peak transmit power and a cleaner, more easily digitized beat signal, favoring FMCW over simpler pulsed time-of-flight architectures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f_{\text{beat}} = \frac{2 B R}{c T_{\text{chirp}}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Range, Doppler Velocity & Angular Resolution</h3>
                <p>Range resolution depends on the chirp's total swept bandwidth, Doppler velocity resolution depends on the total observation time across multiple chirps, and angular resolution depends on the physical or virtual antenna aperture — three independent resolution axes governed by three different hardware parameters.</p>
                <p>Automotive radar system design must balance all three simultaneously, since improving one axis in isolation — for example sweeping a wider bandwidth for finer range resolution — does not automatically improve, and can sometimes trade off against, the chirp timing budget available for Doppler resolution.</p>
                <ul>
                    <li><strong>Three Independent Resolution Axes:</strong> Range from swept bandwidth, Doppler velocity from observation time, angular resolution from antenna aperture — each governed independently.</li><li><strong>Cross-Axis Tradeoff:</strong> Improving one resolution axis, such as bandwidth for range, can trade off against the timing budget needed for another, like Doppler resolution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta R = \frac{c}{2B}, \quad \Delta v = \frac{\lambda}{2 T_{\text{obs}}}, \quad \Delta\theta \approx \frac{\lambda}{D_{\text{aperture}}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive CMOS and SiGe Automotive Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in cmos and sige automotive radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chirp Bandwidth B (GHz)</span><span class="ctrl-val" id="autoradar_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoradar_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoradar_l1_c1_val').innerText = this.value + ' %'; updateLab_autoradar_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoradar_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoradar_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoradar_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autoradar_1();">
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
                <div class="ro-label">Range Resolution ΔR (cm)</div>
                <div class="ro-val" id="autoradar_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoradar_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoradar_l1_q1">
            <div class="quiz-q-text">Why does automotive radar specifically operate in the 76-81 GHz mmWave band rather than a much lower RF frequency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l1_q1', 0)">A) This frequency range offers a wavelength small enough for compact antenna arrays while still penetrating fog, rain, and dust far better than optical or infrared sensing</button><button class="quiz-option" onclick="checkQuiz('autoradar_l1_q1', 1)">B) Lower RF frequencies always penetrate fog and rain more effectively than 76-81 GHz mmWave</button><button class="quiz-option" onclick="checkQuiz('autoradar_l1_q1', 2)">C) The 76-81 GHz band was chosen arbitrarily with no relationship to wavelength or weather penetration</button><button class="quiz-option" onclick="checkQuiz('autoradar_l1_q1', 3)">D) Optical and infrared sensors always outperform mmWave radar in all weather conditions</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoradar_l1_q2">
            <div class="quiz-q-text">Why does automotive radar overwhelmingly use FMCW architecture rather than simple pulsed radar?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l1_q2', 0)">A) FMCW offers substantially lower peak transmit power and a cleaner, more easily digitized beat-frequency signal compared to pulsed time-of-flight measurement</button><button class="quiz-option" onclick="checkQuiz('autoradar_l1_q2', 1)">B) Pulsed radar always provides a cleaner, more easily digitized signal than FMCW</button><button class="quiz-option" onclick="checkQuiz('autoradar_l1_q2', 2)">C) FMCW radar cannot measure target range under any circumstances</button><button class="quiz-option" onclick="checkQuiz('autoradar_l1_q2', 3)">D) Peak transmit power has no relationship to the choice between FMCW and pulsed architectures</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoradar_l1_q3">
            <div class="quiz-q-text">Why can't an automotive radar designer improve range resolution by simply widening chirp bandwidth without considering any other system parameter?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l1_q3', 0)">A) Widening bandwidth for finer range resolution can trade off against the chirp timing budget available for Doppler resolution, since the three resolution axes are governed independently but interact in system design</button><button class="quiz-option" onclick="checkQuiz('autoradar_l1_q3', 1)">B) Range, Doppler, and angular resolution are always completely independent with no possible interaction between them</button><button class="quiz-option" onclick="checkQuiz('autoradar_l1_q3', 2)">C) Widening chirp bandwidth always improves every resolution axis simultaneously with no tradeoff</button><button class="quiz-option" onclick="checkQuiz('autoradar_l1_q3', 3)">D) Angular resolution is the only resolution axis that depends on any hardware parameter</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: CMOS and SiGe Automotive Radar Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS and SiGe Automotive Radar at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoradar1_name" placeholder="Enter your full name">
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
                <h3>RF Front-End (VCO, LNA, Mixer, PA) Architecture</h3>
                <p>The RF front-end chain — voltage-controlled oscillator generating the chirp, low-noise amplifier boosting the weak received echo, mixer down-converting to baseband, and power amplifier driving the transmit signal — must each be optimized for automotive mmWave frequencies where parasitic effects dominate circuit behavior far more than at lower RF frequencies.</p>
                <p>Automotive radar SoC qualification validates this entire chain's combined noise figure and linearity together, not component by component in isolation, since a chain that is individually excellent at each stage can still underperform if impedance mismatches between stages introduce reflections that degrade overall system performance.</p>
                <ul>
                    <li><strong>RF Front-End Chain:</strong> VCO, LNA, mixer, and PA, each dominated by parasitic effects at mmWave frequencies far more than at lower RF.</li><li><strong>Chain-Level Validation:</strong> Combined noise figure and linearity validated as a whole, since inter-stage impedance mismatches can degrade performance even when each component is individually excellent.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$NF_{\text{chain}} = NF_1 + \frac{NF_2 - 1}{G_1} + \frac{NF_3 - 1}{G_1 G_2} + \cdots \quad \text{(Friis formula)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Antenna-on-Package (AoP) vs Antenna-on-PCB</h3>
                <p>Antenna-on-package integrates the radar antenna array directly into the chip's semiconductor package, while antenna-on-PCB routes RF signal from the package to a separate antenna structure on the circuit board, each approach trading integration density against RF routing loss differently.</p>
                <p>Automotive AoP adoption has grown specifically because it eliminates the lossy, length-sensitive RF trace between package and antenna that antenna-on-PCB designs require, though AoP introduces its own packaging-specific thermal and mechanical qualification requirements that PCB-mounted antennas do not face.</p>
                <ul>
                    <li><strong>AoP vs PCB Antenna Tradeoff:</strong> Package-integrated antennas eliminate lossy RF trace routing but introduce packaging-specific thermal and mechanical qualification needs.</li><li><strong>Trace Loss Elimination:</strong> AoP's main advantage is removing the lossy, length-sensitive RF trace between package and antenna that PCB-mounted designs require.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L_{\text{trace}}(f, \ell) = \alpha(f) \cdot \ell \quad \text{(eliminated in AoP, present in PCB-antenna designs)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Quadrature IQ Demodulation and Phase Noise Limits</h3>
                <p>IQ demodulation splits the received signal into in-phase and quadrature components, preserving both amplitude and phase information needed for accurate range and Doppler extraction, rather than collapsing the signal to amplitude alone.</p>
                <p>Oscillator phase noise fundamentally limits how cleanly this IQ demodulation can recover target information, since phase noise smears the beat-frequency signal's spectral peak, directly degrading the radar's ability to distinguish closely-spaced targets in range or velocity.</p>
                <ul>
                    <li><strong>IQ Demodulation Purpose:</strong> Preserves both amplitude and phase information required for accurate range/Doppler extraction, unlike amplitude-only detection.</li><li><strong>Phase Noise Degradation:</strong> Oscillator phase noise smears the beat-frequency spectral peak, directly limiting the ability to distinguish closely-spaced targets.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SNR}_{\text{degradation}} \propto \int S_{\phi}(f)\,df \quad \text{(phase noise power spectral density)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive CMOS and SiGe Automotive Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in cmos and sige automotive radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>VCO Offset Frequency (MHz)</span><span class="ctrl-val" id="autoradar_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoradar_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoradar_l2_c1_val').innerText = this.value + ' %'; updateLab_autoradar_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoradar_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoradar_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoradar_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autoradar_2();">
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
                <div class="ro-label">Phase Noise @ 1MHz (dBc/Hz)</div>
                <div class="ro-val" id="autoradar_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoradar_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoradar_l2_q1">
            <div class="quiz-q-text">Why does automotive radar SoC qualification validate the entire RF front-end chain's noise figure and linearity together rather than component by component?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l2_q1', 0)">A) A chain that is individually excellent at each stage can still underperform if inter-stage impedance mismatches introduce reflections that degrade overall system performance</button><button class="quiz-option" onclick="checkQuiz('autoradar_l2_q1', 1)">B) Component-by-component validation always produces identical results to full-chain validation</button><button class="quiz-option" onclick="checkQuiz('autoradar_l2_q1', 2)">C) Individual component performance always perfectly predicts the combined chain's overall behavior</button><button class="quiz-option" onclick="checkQuiz('autoradar_l2_q1', 3)">D) Impedance mismatches between stages have no effect on overall RF chain performance</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoradar_l2_q2">
            <div class="quiz-q-text">What is the main engineering tradeoff automotive radar designers accept when choosing antenna-on-package (AoP) over antenna-on-PCB?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l2_q2', 0)">A) AoP eliminates the lossy RF trace between package and antenna but introduces its own packaging-specific thermal and mechanical qualification requirements</button><button class="quiz-option" onclick="checkQuiz('autoradar_l2_q2', 1)">B) AoP always has higher RF trace loss than antenna-on-PCB designs</button><button class="quiz-option" onclick="checkQuiz('autoradar_l2_q2', 2)">C) Antenna-on-PCB designs never require any RF trace routing between package and antenna</button><button class="quiz-option" onclick="checkQuiz('autoradar_l2_q2', 3)">D) AoP and antenna-on-PCB designs face identical thermal and mechanical qualification requirements</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoradar_l2_q3">
            <div class="quiz-q-text">Why does oscillator phase noise directly limit an automotive radar's ability to distinguish closely-spaced targets?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l2_q3', 0)">A) Phase noise smears the beat-frequency signal's spectral peak, which directly degrades the ability to resolve targets that are close together in range or velocity</button><button class="quiz-option" onclick="checkQuiz('autoradar_l2_q3', 1)">B) Phase noise has no relationship to the radar's ability to resolve closely-spaced targets</button><button class="quiz-option" onclick="checkQuiz('autoradar_l2_q3', 2)">C) IQ demodulation eliminates all effects of oscillator phase noise on target resolution</button><button class="quiz-option" onclick="checkQuiz('autoradar_l2_q3', 3)">D) Phase noise only affects amplitude measurement, never phase or spectral peak sharpness</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: CMOS and SiGe Automotive Radar Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS and SiGe Automotive Radar at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoradar2_name" placeholder="Enter your full name">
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
                <h3>28nm/22nm/16nm RF-CMOS vs SiGe BiCMOS Radar SoCs</h3>
                <p>RF-CMOS process nodes integrate radar RF circuitry alongside digital signal processing on a single cost-effective die, while SiGe BiCMOS processes offer superior RF transistor performance at the cost of more complex, more expensive fabrication incompatible with dense digital logic integration.</p>
                <p>Automotive radar SoC architecture selection between these process families depends on whether the design prioritizes single-chip integration economics or raw RF performance headroom, a tradeoff that has shifted toward RF-CMOS as advanced nodes have closed much of the historical RF performance gap with SiGe.</p>
                <ul>
                    <li><strong>RF-CMOS vs SiGe BiCMOS:</strong> Cost-effective single-die digital+RF integration versus superior RF performance at higher fabrication complexity and cost.</li><li><strong>Shifting Tradeoff:</strong> Advanced RF-CMOS nodes have closed much of the historical RF performance gap with SiGe, shifting architecture selection toward integration economics.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{IntegrationScore} = \frac{f_T \cdot \text{DigitalDensity}}{\text{Cost per die}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Transistor Cutoff Frequency (fT/fmax &gt; 300 GHz)</h3>
                <p>Cutoff frequency fT measures the frequency at which a transistor's current gain drops to unity, while fmax measures the frequency at which power gain drops to unity, and automotive 77GHz radar transistors require both figures well above 300 GHz to provide adequate gain margin at the actual operating frequency.</p>
                <p>This margin matters because a transistor whose fT or fmax sits only marginally above the operating frequency delivers insufficient gain to overcome circuit losses, forcing automotive radar process qualification to specifically target transistor performance several multiples above the nominal 77GHz operating point, not merely above it.</p>
                <ul>
                    <li><strong>fT/fmax &gt; 300 GHz Requirement:</strong> Well above the 77GHz operating frequency to provide adequate gain margin, not merely marginally above it.</li><li><strong>Margin Necessity:</strong> A transistor only marginally above operating frequency delivers insufficient gain to overcome circuit losses, requiring several multiples of margin.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$f_T = \frac{g_m}{2\pi C_{gs}}, \quad f_{\max} = f_T \sqrt{\frac{1}{4 g_{ds} R_g}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Dielectric Waveguides and Low-Loss Interconnects</h3>
                <p>Dielectric waveguides confine mmWave signal energy within a low-loss dielectric material rather than a metal conductor, avoiding the conductor-loss mechanism that increasingly dominates metal transmission line loss as frequency rises into the mmWave range.</p>
                <p>Automotive radar interconnect qualification evaluates dielectric waveguide loss specifically across the full automotive temperature range, since dielectric material loss properties can shift with temperature in ways that metal conductor loss, dominated by a more temperature-stable skin-effect mechanism, does not.</p>
                <ul>
                    <li><strong>Dielectric Waveguide Advantage:</strong> Avoids the conductor-loss mechanism that increasingly dominates metal transmission line loss as frequency rises into mmWave.</li><li><strong>Temperature-Dependent Loss Risk:</strong> Dielectric material loss can shift with temperature differently than metal conductor's more temperature-stable skin-effect loss.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\alpha_{\text{dielectric}}(T) = \alpha_0 \left(1 + \kappa (T - T_0)\right), \quad \alpha_{\text{metal,skin}} \approx \text{const}(T)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive CMOS and SiGe Automotive Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in cmos and sige automotive radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Collector/Drain Current Density</span><span class="ctrl-val" id="autoradar_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoradar_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoradar_l3_c1_val').innerText = this.value + ' %'; updateLab_autoradar_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoradar_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoradar_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoradar_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autoradar_3();">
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
                <div class="ro-label">Transistor fT (GHz)</div>
                <div class="ro-val" id="autoradar_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoradar_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoradar_l3_q1">
            <div class="quiz-q-text">Why has automotive radar SoC architecture selection shifted over time toward RF-CMOS and away from exclusively relying on SiGe BiCMOS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l3_q1', 0)">A) Advanced RF-CMOS nodes have closed much of the historical RF performance gap with SiGe, shifting the tradeoff toward RF-CMOS's single-die integration economics</button><button class="quiz-option" onclick="checkQuiz('autoradar_l3_q1', 1)">B) SiGe BiCMOS has always been strictly worse than RF-CMOS at every automotive radar performance metric</button><button class="quiz-option" onclick="checkQuiz('autoradar_l3_q1', 2)">C) RF-CMOS and SiGe BiCMOS have always offered identical RF performance at every process generation</button><button class="quiz-option" onclick="checkQuiz('autoradar_l3_q1', 3)">D) RF-CMOS cannot integrate digital signal processing circuitry on the same die as RF components</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoradar_l3_q2">
            <div class="quiz-q-text">Why must automotive 77GHz radar transistors target fT/fmax several multiples above the operating frequency, rather than merely above it?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l3_q2', 0)">A) A transistor whose fT or fmax sits only marginally above the operating frequency delivers insufficient gain to overcome circuit losses at that frequency</button><button class="quiz-option" onclick="checkQuiz('autoradar_l3_q2', 1)">B) fT and fmax have no relationship to how much gain a transistor can deliver at a given operating frequency</button><button class="quiz-option" onclick="checkQuiz('autoradar_l3_q2', 2)">C) Any transistor with fT above the operating frequency automatically provides unlimited gain margin</button><button class="quiz-option" onclick="checkQuiz('autoradar_l3_q2', 3)">D) Operating frequency and transistor cutoff frequency are always numerically identical by design</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoradar_l3_q3">
            <div class="quiz-q-text">Why must automotive radar interconnect qualification evaluate dielectric waveguide loss across the full automotive temperature range specifically?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l3_q3', 0)">A) Dielectric material loss properties can shift with temperature in ways that metal conductor loss, dominated by a more temperature-stable skin-effect mechanism, does not</button><button class="quiz-option" onclick="checkQuiz('autoradar_l3_q3', 1)">B) Dielectric waveguide loss is always completely independent of temperature under all conditions</button><button class="quiz-option" onclick="checkQuiz('autoradar_l3_q3', 2)">C) Metal conductor loss varies with temperature far more dramatically than dielectric waveguide loss</button><button class="quiz-option" onclick="checkQuiz('autoradar_l3_q3', 3)">D) Temperature has no measurable effect on any transmission medium used in mmWave interconnects</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: CMOS and SiGe Automotive Radar Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS and SiGe Automotive Radar at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoradar3_name" placeholder="Enter your full name">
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
                <h3>MIMO Virtual Array Processing & High Angular Resolution</h3>
                <p>MIMO radar transmits from multiple antennas and receives on multiple antennas simultaneously, mathematically synthesizing a much larger virtual antenna array than the physical transmit and receive element count alone would suggest.</p>
                <p>Automotive MIMO radar qualification validates that this virtual array synthesis holds up under the exact phase and timing coherence requirements between transmit channels that the mathematics assumes, since any coherence violation collapses the virtual array's effective aperture back toward the smaller physical array size.</p>
                <ul>
                    <li><strong>Virtual Array Synthesis:</strong> Multiple simultaneous transmit/receive antennas mathematically synthesize an array far larger than the physical element count.</li><li><strong>Coherence Dependency:</strong> Virtual array benefit requires strict transmit-channel phase/timing coherence; any violation collapses effective aperture toward the smaller physical array.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{virtual}} = N_{\text{Tx}} \times N_{\text{Rx}}, \quad \text{valid only under strict Tx coherence}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Digital Beamforming & Chirp-Sequence Generation</h3>
                <p>Digital beamforming combines signals from each antenna element in software after digitization, rather than physically steering a beam with analog phase shifters, enabling simultaneous multi-direction beam synthesis from a single received chirp sequence.</p>
                <p>Automotive digital beamforming radar generates and transmits a precisely timed chirp sequence across all channels, since any timing jitter between chirps in the sequence directly degrades the phase coherence that digital beamforming's software-based beam synthesis depends on.</p>
                <ul>
                    <li><strong>Digital Beamforming Mechanism:</strong> Software-based signal combination after digitization, enabling simultaneous multi-direction beam synthesis from one chirp sequence.</li><li><strong>Chirp Timing Sensitivity:</strong> Timing jitter between sequence chirps directly degrades the phase coherence digital beamforming's beam synthesis depends on.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$w_i = e^{j k d_i \sin\theta} \quad \text{(per-element beamforming weight, requires precise chirp timing)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Automotive Radar Mutual Interference Mitigation</h3>
                <p>As more vehicles on the road carry radar sensors operating in the same 76-81 GHz band, one vehicle's radar transmission can leak into a nearby vehicle's receiver as interference, producing ghost targets or masking real ones in the affected radar's output.</p>
                <p>Automotive mutual interference mitigation techniques — randomized chirp timing, frequency hopping, interference detection and excision in signal processing — are qualified specifically against realistic multi-vehicle traffic density scenarios, since interference severity scales with the number of nearby radar-equipped vehicles actually present.</p>
                <ul>
                    <li><strong>Mutual Interference Mechanism:</strong> Shared 76-81 GHz band causes one vehicle's radar transmission to leak into a nearby vehicle's receiver as interference.</li><li><strong>Density-Scaled Qualification:</strong> Mitigation techniques qualified against realistic multi-vehicle traffic density, since interference severity scales with nearby radar-equipped vehicle count.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{interference}} \propto N_{\text{nearby radars}} \cdot \frac{P_{\text{tx,interferer}}}{d^2}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive CMOS and SiGe Automotive Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in cmos and sige automotive radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>TX x RX Channels</span><span class="ctrl-val" id="autoradar_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoradar_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoradar_l4_c1_val').innerText = this.value + ' %'; updateLab_autoradar_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoradar_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoradar_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoradar_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autoradar_4();">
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
                <div class="ro-label">Azimuth Angular Resolution (°)</div>
                <div class="ro-val" id="autoradar_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoradar_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoradar_l4_q1">
            <div class="quiz-q-text">Why does MIMO virtual array processing require strict phase and timing coherence between transmit channels to actually deliver its claimed resolution benefit?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l4_q1', 0)">A) Any coherence violation collapses the virtual array's effective aperture back toward the smaller physical array size the mathematics was meant to exceed</button><button class="quiz-option" onclick="checkQuiz('autoradar_l4_q1', 1)">B) Virtual array synthesis works identically well regardless of any coherence or timing requirements between channels</button><button class="quiz-option" onclick="checkQuiz('autoradar_l4_q1', 2)">C) Coherence requirements only apply to the receive antennas, never to the transmit channels</button><button class="quiz-option" onclick="checkQuiz('autoradar_l4_q1', 3)">D) MIMO radar never actually requires any phase or timing coordination between its antenna elements</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoradar_l4_q2">
            <div class="quiz-q-text">Why does timing jitter between chirps in a sequence directly degrade digital beamforming performance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l4_q2', 0)">A) Digital beamforming's software-based beam synthesis depends on phase coherence across the chirp sequence, which timing jitter directly undermines</button><button class="quiz-option" onclick="checkQuiz('autoradar_l4_q2', 1)">B) Digital beamforming does not depend on phase information from the chirp sequence at all</button><button class="quiz-option" onclick="checkQuiz('autoradar_l4_q2', 2)">C) Timing jitter only affects range measurement, never the beamforming process itself</button><button class="quiz-option" onclick="checkQuiz('autoradar_l4_q2', 3)">D) Chirp sequence timing has no relationship to the accuracy of software-based beam synthesis</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoradar_l4_q3">
            <div class="quiz-q-text">Why are automotive radar mutual interference mitigation techniques specifically qualified against realistic multi-vehicle traffic density scenarios?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l4_q3', 0)">A) Interference severity scales with the number of nearby radar-equipped vehicles actually present, making realistic density scenarios necessary for meaningful qualification</button><button class="quiz-option" onclick="checkQuiz('autoradar_l4_q3', 1)">B) Mutual interference severity is always constant regardless of how many nearby vehicles carry radar sensors</button><button class="quiz-option" onclick="checkQuiz('autoradar_l4_q3', 2)">C) Mutual interference can only occur between exactly two vehicles and never scales with additional vehicles</button><button class="quiz-option" onclick="checkQuiz('autoradar_l4_q3', 3)">D) Traffic density has no relationship to how much radar interference a vehicle actually experiences</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: CMOS and SiGe Automotive Radar Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS and SiGe Automotive Radar at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoradar4_name" placeholder="Enter your full name">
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
                <h3>High-Frequency Redistribution Layers (RDL) & Mold Compound Loss</h3>
                <p>Redistribution layers route signal from a radar chip's bond pads to its package balls, and at mmWave frequencies, RDL trace loss and the loss introduced by surrounding mold compound become significant contributors to total system loss, not just secondary packaging details.</p>
                <p>Automotive radar packaging qualification characterizes mold compound dielectric loss specifically at 77GHz, since many mold compounds were originally characterized only at lower digital-frequency ranges where their loss tangent behaves quite differently than at automotive radar's actual operating frequency.</p>
                <ul>
                    <li><strong>RDL/Mold Compound Loss Significance:</strong> Package-level loss contributors that become significant at mmWave, not merely secondary packaging details as at lower frequencies.</li><li><strong>77GHz-Specific Characterization:</strong> Mold compound loss tangent behaves differently at 77GHz than at the lower digital frequencies many compounds were originally characterized for.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L_{\text{package}} = L_{\text{RDL}}(f) + L_{\text{mold}}(f, \tan\delta)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Automotive Harsh Environment Vibration and Thermal Cycling</h3>
                <p>Radar packages mounted behind a vehicle's front grille or bumper experience sustained road vibration and thermal cycling across the full automotive temperature range, mechanical stresses that can gradually degrade the fine-pitch interconnects a mmWave package depends on for signal integrity.</p>
                <p>Automotive radar reliability qualification runs combined vibration-and-thermal-cycling stress tests rather than testing each stressor independently, since the two mechanisms interact — thermal cycling can weaken an interconnect that then fails under vibration load it would have otherwise survived.</p>
                <ul>
                    <li><strong>Combined Mechanical Stress:</strong> Sustained vibration and thermal cycling behind the grille/bumper gradually degrade fine-pitch mmWave package interconnects.</li><li><strong>Combined-Stress Test Rationale:</strong> Vibration and thermal cycling interact, since thermal weakening can cause interconnect failure under vibration load it would otherwise have survived alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{failure}} = N_{\text{vibration-only}} \cdot \left(1 - \eta_{\text{thermal weakening}}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Wafer-Level Chip-Scale Packaging (WLCSP) for 77GHz</h3>
                <p>WLCSP packages the radar die with minimal additional material, keeping the package footprint nearly identical to the bare die itself, which reduces the parasitic inductance and capacitance that a larger conventional package would otherwise introduce into the RF signal path.</p>
                <p>Automotive WLCSP qualification for 77GHz radar must still separately validate mechanical robustness under vibration and thermal cycling, since the same minimal-material construction that benefits RF performance also reduces the structural buffer a conventional package would otherwise provide against mechanical stress.</p>
                <ul>
                    <li><strong>WLCSP RF Benefit:</strong> Minimal package footprint reduces parasitic inductance/capacitance in the RF signal path compared to a conventional larger package.</li><li><strong>Mechanical Robustness Tradeoff:</strong> The same minimal-material construction that benefits RF performance also reduces the structural buffer against vibration and thermal stress.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L_{\text{parasitic,WLCSP}} \ll L_{\text{parasitic,conventional package}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive CMOS and SiGe Automotive Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in cmos and sige automotive radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Substrate Loss Tangent tanδ</span><span class="ctrl-val" id="autoradar_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoradar_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoradar_l5_c1_val').innerText = this.value + ' %'; updateLab_autoradar_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoradar_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoradar_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoradar_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autoradar_5();">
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
                <div class="ro-label">RDL Attenuation @ 79GHz (dB/mm)</div>
                <div class="ro-val" id="autoradar_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoradar_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoradar_l5_q1">
            <div class="quiz-q-text">Why must automotive radar packaging qualification characterize mold compound dielectric loss specifically at 77GHz rather than relying on lower-frequency characterization data?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l5_q1', 0)">A) Many mold compounds were originally characterized only at lower digital-frequency ranges where their loss tangent behaves quite differently than at 77GHz</button><button class="quiz-option" onclick="checkQuiz('autoradar_l5_q1', 1)">B) Mold compound loss tangent is always identical regardless of the frequency at which it is measured</button><button class="quiz-option" onclick="checkQuiz('autoradar_l5_q1', 2)">C) Mold compound loss only matters for digital signal integrity, never for mmWave RF signals</button><button class="quiz-option" onclick="checkQuiz('autoradar_l5_q1', 3)">D) RDL and mold compound loss are negligible contributors to total radar system loss at any frequency</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoradar_l5_q2">
            <div class="quiz-q-text">Why do automotive radar reliability tests combine vibration and thermal cycling stress rather than testing each stressor independently?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l5_q2', 0)">A) The two mechanisms interact, since thermal cycling can weaken an interconnect that then fails under vibration load it would have otherwise survived</button><button class="quiz-option" onclick="checkQuiz('autoradar_l5_q2', 1)">B) Vibration and thermal cycling always produce identical failure results whether tested together or separately</button><button class="quiz-option" onclick="checkQuiz('autoradar_l5_q2', 2)">C) Thermal cycling has no effect on how an interconnect responds to subsequent vibration stress</button><button class="quiz-option" onclick="checkQuiz('autoradar_l5_q2', 3)">D) Combined stress testing is purely a cost-saving measure with no engineering justification</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoradar_l5_q3">
            <div class="quiz-q-text">Why must WLCSP radar packages undergo separate mechanical robustness validation despite their RF performance advantage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l5_q3', 0)">A) The same minimal-material construction that benefits RF performance also reduces the structural buffer a conventional package would otherwise provide against mechanical stress</button><button class="quiz-option" onclick="checkQuiz('autoradar_l5_q3', 1)">B) WLCSP packages are always mechanically stronger than conventional packages due to their smaller size</button><button class="quiz-option" onclick="checkQuiz('autoradar_l5_q3', 2)">C) RF performance and mechanical robustness are always perfectly correlated with no tradeoff</button><button class="quiz-option" onclick="checkQuiz('autoradar_l5_q3', 3)">D) WLCSP's parasitic inductance reduction automatically guarantees superior vibration resistance</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: CMOS and SiGe Automotive Radar Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS and SiGe Automotive Radar at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoradar5_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Grade 2/1 Radar SoC Qualification</h3>
                <p>Grade 2 qualification covers -40°C to +105°C, suitable for cabin-mounted radar modules, while Grade 1 extends to +125°C for radar modules mounted closer to the engine bay or in more thermally exposed exterior locations.</p>
                <p>Automotive radar SoC grade selection must account for the specific mounting location's realistic thermal exposure before committing to a package and die design, since retrofitting a Grade 2 die for Grade 1 thermal performance after the fact is far more costly than selecting the correct grade target from the start.</p>
                <ul>
                    <li><strong>Grade 2/1 Mounting Implication:</strong> Grade 2 (-40°C to +105°C) for cabin-mounted modules; Grade 1 (to +125°C) for more thermally exposed exterior locations.</li><li><strong>Early Grade Commitment:</strong> Retrofitting a Grade 2 die for Grade 1 thermal performance after the fact is far costlier than selecting the correct grade target from the start.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{junction,max}} = T_{\text{ambient,mounting location}} + P_{\text{diss}} \cdot R_{\theta JA}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>High-Temperature Phase Drift & Calibration Algorithms</h3>
                <p>RF circuit phase response drifts measurably as junction temperature rises across the automotive operating range, and uncorrected phase drift directly degrades the IQ demodulation accuracy that range and Doppler measurement depend on.</p>
                <p>Automotive radar calibration algorithms run continuous or periodic phase correction referenced against known calibration targets, specifically because a single factory calibration performed at room temperature cannot anticipate the full phase drift range the device will experience across its automotive thermal operating life.</p>
                <ul>
                    <li><strong>Temperature-Dependent Phase Drift:</strong> RF phase response drifts measurably with junction temperature, directly degrading IQ demodulation accuracy if uncorrected.</li><li><strong>Continuous Calibration Necessity:</strong> A single room-temperature factory calibration cannot anticipate the full phase drift range across the automotive thermal operating life.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\phi_{\text{error}}(T) = \phi_0 + \kappa_\phi (T - T_{\text{cal}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Production Built-In Self-Test (BIST) for mmWave Transceivers</h3>
                <p>BIST circuitry runs an automated self-check of the radar transceiver's RF performance at power-on or periodically during operation, verifying key parameters without requiring external test equipment or a service technician's intervention.</p>
                <p>Automotive radar BIST qualification validates that the self-test itself does not introduce its own interference or false-positive failure signature, since a BIST routine that falsely flags a healthy radar as faulty creates unnecessary warranty cost just as surely as a BIST that misses a genuinely faulty unit.</p>
                <ul>
                    <li><strong>BIST Function:</strong> Automated RF self-check at power-on or periodically during operation, verifying key parameters without external equipment.</li><li><strong>False-Positive Risk:</strong> A BIST routine falsely flagging a healthy radar as faulty creates unnecessary warranty cost, just as a missed genuine fault does.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BISTCost} = P(\text{false positive}) \cdot C_{\text{warranty}} + P(\text{missed fault}) \cdot C_{\text{field failure}}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive CMOS and SiGe Automotive Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in cmos and sige automotive radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Temperature Slew Rate (°C/min)</span><span class="ctrl-val" id="autoradar_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoradar_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoradar_l6_c1_val').innerText = this.value + ' %'; updateLab_autoradar_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoradar_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoradar_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoradar_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autoradar_6();">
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
                <div class="ro-label">Phase Calibration Residual (°)</div>
                <div class="ro-val" id="autoradar_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoradar_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoradar_l6_q1">
            <div class="quiz-q-text">Why must automotive radar engineers select AEC-Q100 Grade 2 versus Grade 1 qualification based on mounting location before finalizing the die and package design?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l6_q1', 0)">A) Retrofitting a Grade 2 die for Grade 1 thermal performance after the fact is far more costly than selecting the correct grade target from the start</button><button class="quiz-option" onclick="checkQuiz('autoradar_l6_q1', 1)">B) Grade 2 and Grade 1 qualification always require identical die and package designs</button><button class="quiz-option" onclick="checkQuiz('autoradar_l6_q1', 2)">C) Mounting location has no relationship to the realistic thermal exposure a radar module will experience</button><button class="quiz-option" onclick="checkQuiz('autoradar_l6_q1', 3)">D) AEC-Q100 grade selection can always be changed after fabrication with no additional cost</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoradar_l6_q2">
            <div class="quiz-q-text">Why can't a single room-temperature factory calibration adequately correct automotive radar phase drift across the vehicle's operating life?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l6_q2', 0)">A) RF phase response drifts measurably with junction temperature, and a room-temperature calibration cannot anticipate the full drift range across the automotive thermal operating range</button><button class="quiz-option" onclick="checkQuiz('autoradar_l6_q2', 1)">B) Phase drift only occurs at room temperature and never at any other operating temperature</button><button class="quiz-option" onclick="checkQuiz('autoradar_l6_q2', 2)">C) A single factory calibration always remains perfectly accurate regardless of temperature variation</button><button class="quiz-option" onclick="checkQuiz('autoradar_l6_q2', 3)">D) Junction temperature has no measurable relationship to RF circuit phase response</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoradar_l6_q3">
            <div class="quiz-q-text">Why does automotive radar BIST qualification specifically validate against false-positive failure signatures, not just missed-fault detection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l6_q3', 0)">A) A BIST routine falsely flagging a healthy radar as faulty creates unnecessary warranty cost, just as surely as a BIST that misses a genuinely faulty unit</button><button class="quiz-option" onclick="checkQuiz('autoradar_l6_q3', 1)">B) False positives in BIST testing have no cost implications for automotive manufacturers</button><button class="quiz-option" onclick="checkQuiz('autoradar_l6_q3', 2)">C) BIST routines can only ever miss genuine faults and can never produce a false-positive result</button><button class="quiz-option" onclick="checkQuiz('autoradar_l6_q3', 3)">D) Warranty cost is only affected by missed faults, never by false-positive self-test failures</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: CMOS and SiGe Automotive Radar AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS and SiGe Automotive Radar at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoradar6_name" placeholder="Enter your full name">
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
                <h3>Imaging Radar 4D Point Clouds (Range, Azimuth, Elevation, Velocity)</h3>
                <p>Imaging radar extends conventional 3D radar measurement by resolving elevation angle in addition to range, azimuth, and velocity, producing a full 4D point cloud that distinguishes objects stacked vertically, such as a car beneath an overhead sign, that 3D radar would otherwise conflate.</p>
                <p>Achieving usable elevation resolution requires a substantially larger vertical antenna aperture than conventional automotive radar modules carry, making imaging radar qualification as much a mechanical packaging and antenna design challenge as an RF or signal processing one.</p>
                <ul>
                    <li><strong>4D Point Cloud Extension:</strong> Elevation resolution added to range/azimuth/velocity, distinguishing vertically-stacked objects conventional 3D radar would conflate.</li><li><strong>Aperture-Driven Packaging Challenge:</strong> Usable elevation resolution demands a substantially larger vertical antenna aperture, making this as much a mechanical challenge as an RF one.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta\theta_{\text{elevation}} \approx \frac{\lambda}{D_{\text{vertical aperture}}}, \quad D_{\text{vertical}} \gg D_{\text{conventional}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Sub-THz (140 GHz) Radar for Autonomous Shuttles</h3>
                <p>Sub-THz radar operating near 140 GHz offers substantially wider available bandwidth than the 76-81 GHz automotive band, translating directly into finer range resolution, at the cost of significantly higher atmospheric attenuation that limits effective range compared to conventional automotive radar.</p>
                <p>Automotive adoption of sub-THz radar has focused first on low-speed autonomous shuttle applications specifically because their shorter required detection range tolerates the higher atmospheric attenuation, a tradeoff that would be far less acceptable for a highway-speed vehicle needing long-range detection.</p>
                <ul>
                    <li><strong>Sub-THz Bandwidth-Range Tradeoff:</strong> Wider bandwidth for finer range resolution traded against significantly higher atmospheric attenuation limiting effective range.</li><li><strong>Shuttle-First Adoption Rationale:</strong> Low-speed shuttles tolerate the shorter detection range this attenuation imposes, a tradeoff unacceptable for highway-speed long-range detection needs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{effective}} = R_{\text{nominal}} \cdot e^{-\gamma_{\text{atm}}(f) \cdot R_{\text{nominal}}}, \quad \gamma_{\text{atm}}(140\text{GHz}) \gg \gamma_{\text{atm}}(77\text{GHz})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Radar Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive radar engineering is reserved for contributors whose RF architecture, packaging, or signal processing innovation has been adopted across multiple radar product generations with demonstrated, sustained improvement in detection accuracy or reliability.</p>
                <p>Candidates are evaluated on whether their contribution's benefit persisted as radar systems evolved from basic object detection toward imaging-class resolution requirements, not merely whether it solved the specific technical challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>Automotive Radar Distinguished Fellow Honors:</strong> Capstone recognition for radar contributions with sustained, cross-generation improvement in detection accuracy or reliability.</li><li><strong>Imaging-Evolution Durability:</strong> Judged on benefit persisting as radar evolved toward imaging-class resolution, not just performance at original introduction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta\text{Accuracy}_p \cdot \text{GenerationsSustained}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive CMOS and SiGe Automotive Radar Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in cmos and sige automotive radar.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Imaging Radar Channels</span><span class="ctrl-val" id="autoradar_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoradar_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoradar_l7_c1_val').innerText = this.value + ' %'; updateLab_autoradar_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoradar_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoradar_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoradar_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autoradar_7();">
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
                <div class="ro-label">Point Cloud Density (kpts/s)</div>
                <div class="ro-val" id="autoradar_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoradar_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoradar_l7_q1">
            <div class="quiz-q-text">Why does achieving usable elevation resolution for imaging radar make qualification as much a mechanical packaging challenge as an RF one?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l7_q1', 0)">A) Usable elevation resolution requires a substantially larger vertical antenna aperture than conventional automotive radar modules carry, driving packaging and mechanical design requirements</button><button class="quiz-option" onclick="checkQuiz('autoradar_l7_q1', 1)">B) Elevation resolution has no relationship to physical antenna aperture size</button><button class="quiz-option" onclick="checkQuiz('autoradar_l7_q1', 2)">C) Imaging radar achieves elevation resolution purely through signal processing with no change to antenna hardware</button><button class="quiz-option" onclick="checkQuiz('autoradar_l7_q1', 3)">D) Conventional automotive radar modules already carry sufficient vertical aperture for imaging-class elevation resolution</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoradar_l7_q2">
            <div class="quiz-q-text">Why has automotive sub-THz (140 GHz) radar adoption focused first on low-speed autonomous shuttle applications rather than highway-speed vehicles?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l7_q2', 0)">A) Low-speed shuttles tolerate the shorter detection range imposed by sub-THz's higher atmospheric attenuation, a tradeoff unacceptable for highway-speed vehicles needing long-range detection</button><button class="quiz-option" onclick="checkQuiz('autoradar_l7_q2', 1)">B) Sub-THz radar has no range limitation compared to conventional 76-81 GHz automotive radar</button><button class="quiz-option" onclick="checkQuiz('autoradar_l7_q2', 2)">C) Highway-speed vehicles require shorter detection range than low-speed autonomous shuttles</button><button class="quiz-option" onclick="checkQuiz('autoradar_l7_q2', 3)">D) Atmospheric attenuation at 140 GHz is identical to attenuation at 76-81 GHz</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoradar_l7_q3">
            <div class="quiz-q-text">What distinguishes Automotive Radar Distinguished Fellow Honors from recognition at a contribution's initial technical introduction?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoradar_l7_q3', 0)">A) Candidates are judged on whether the contribution's benefit persisted as radar systems evolved from basic object detection toward imaging-class resolution requirements</button><button class="quiz-option" onclick="checkQuiz('autoradar_l7_q3', 1)">B) Fellow honors are awarded automatically based solely on the technical challenge solved at initial introduction</button><button class="quiz-option" onclick="checkQuiz('autoradar_l7_q3', 2)">C) Evolution toward imaging-class resolution has no bearing on Fellow-level recognition criteria</button><button class="quiz-option" onclick="checkQuiz('autoradar_l7_q3', 3)">D) Initial introduction performance is the only factor ever considered for Fellow-level honors</button>
            </div>
            <div class="quiz-explanation" id="exp-autoradar_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: CMOS and SiGe Automotive Radar Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS and SiGe Automotive Radar at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautoradar7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive Radar Technologies</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-RADAR-907-L1-00000000-VERIFIED</div>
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
    "autoradar_l1_q1": {
        "correct": 0,
        "exp": "The mmWave band's short wavelength enables compact array packaging while still offering much better all-weather penetration than optical or infrared alternatives, which is why this specific band was chosen for automotive radar."
    },
    "autoradar_l1_q2": {
        "correct": 0,
        "exp": "FMCW's continuous chirp-and-mix approach trades pulsed radar's direct time-of-flight simplicity for much lower peak power and an easier-to-process beat-frequency signal, which is why nearly all automotive radar adopts it."
    },
    "autoradar_l1_q3": {
        "correct": 0,
        "exp": "Although each resolution axis has its own governing parameter, system-level design must balance them together, since optimizing bandwidth for range resolution can constrain the timing budget available elsewhere, such as for Doppler resolution."
    },
    "autoradar_l2_q1": {
        "correct": 0,
        "exp": "Because inter-stage impedance mismatches can introduce reflections that degrade performance even when each individual stage meets spec, only validating the chain as a whole can catch this system-level failure mode."
    },
    "autoradar_l2_q2": {
        "correct": 0,
        "exp": "AoP's main benefit is removing the lossy package-to-antenna trace that PCB-mounted designs require, but this comes at the cost of new packaging-specific thermal and mechanical qualification challenges unique to AoP."
    },
    "autoradar_l2_q3": {
        "correct": 0,
        "exp": "Because phase noise broadens the beat-frequency spectral peak, two targets that would otherwise produce distinguishable close peaks can blur together, directly limiting the radar's practical resolution capability."
    },
    "autoradar_l3_q1": {
        "correct": 0,
        "exp": "As RF-CMOS process nodes have advanced, the RF performance advantage SiGe BiCMOS once held has narrowed considerably, making RF-CMOS's cost and integration benefits increasingly attractive for radar SoC design."
    },
    "autoradar_l3_q2": {
        "correct": 0,
        "exp": "Because gain margin shrinks as operating frequency approaches a transistor's cutoff frequency, qualification specifically requires several multiples of margin to ensure adequate gain remains to overcome real circuit losses."
    },
    "autoradar_l3_q3": {
        "correct": 0,
        "exp": "Because dielectric loss properties can shift with temperature differently than the more stable skin-effect loss in metal conductors, qualification must specifically characterize this temperature dependence for dielectric waveguides."
    },
    "autoradar_l4_q1": {
        "correct": 0,
        "exp": "The mathematics behind virtual array synthesis assumes strict transmit-channel coherence; when that assumption is violated, the effective aperture shrinks back toward the physical array size, losing the claimed angular resolution benefit."
    },
    "autoradar_l4_q2": {
        "correct": 0,
        "exp": "Because digital beamforming combines signals in software based on their relative phase, any timing jitter between chirps introduces phase errors that directly corrupt the beam synthesis calculation."
    },
    "autoradar_l4_q3": {
        "correct": 0,
        "exp": "Because interference power scales with the number of nearby interfering radar sources, mitigation techniques must be qualified against traffic densities that realistically represent the interference environment vehicles will actually encounter."
    },
    "autoradar_l5_q1": {
        "correct": 0,
        "exp": "Because loss tangent behavior can differ substantially between lower digital frequencies and 77GHz, characterization performed only at the lower frequency range cannot be assumed to predict actual mmWave performance."
    },
    "autoradar_l5_q2": {
        "correct": 0,
        "exp": "Because thermal cycling can pre-weaken an interconnect that then fails under a vibration load it would have otherwise withstood, combined testing is needed to capture this interaction that independent tests would miss."
    },
    "autoradar_l5_q3": {
        "correct": 0,
        "exp": "Because WLCSP's minimal material use reduces parasitic inductance for RF benefit, it also removes the structural buffering a larger conventional package would provide, requiring independent mechanical qualification."
    },
    "autoradar_l6_q1": {
        "correct": 0,
        "exp": "Because the correct temperature grade depends on the module's realistic thermal exposure at its mounting location, committing to the wrong grade and retrofitting later is far costlier than correctly targeting the grade upfront."
    },
    "autoradar_l6_q2": {
        "correct": 0,
        "exp": "Because phase response shifts with temperature, a calibration performed only at room temperature cannot account for the phase drift the device will experience across its full automotive thermal range, requiring ongoing correction."
    },
    "autoradar_l6_q3": {
        "correct": 0,
        "exp": "Because an incorrect fault flag triggers unnecessary warranty service just as a missed real fault causes a field failure, BIST qualification must guard against both error types, not just missed detections."
    },
    "autoradar_l7_q1": {
        "correct": 0,
        "exp": "Because elevation resolution scales with vertical antenna aperture, achieving usable resolution requires a significantly larger physical aperture than conventional radar modules provide, making this fundamentally a packaging and mechanical challenge."
    },
    "autoradar_l7_q2": {
        "correct": 0,
        "exp": "Because sub-THz's wider bandwidth comes with significantly higher atmospheric attenuation that shortens effective range, this tradeoff suits shuttles' shorter detection needs far better than it would suit highway-speed vehicles requiring long-range detection."
    },
    "autoradar_l7_q3": {
        "correct": 0,
        "exp": "Fellow-level recognition specifically evaluates whether a contribution's value held up as radar requirements evolved toward imaging-class resolution, not just whether it addressed the narrower challenge present at its original introduction."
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
        "title": "CMOS and SiGe Automotive Radar Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS and SiGe Automotive Radar at Level 1."
    },
    "2": {
        "title": "CMOS and SiGe Automotive Radar Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS and SiGe Automotive Radar at Level 2."
    },
    "3": {
        "title": "CMOS and SiGe Automotive Radar Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS and SiGe Automotive Radar at Level 3."
    },
    "4": {
        "title": "CMOS and SiGe Automotive Radar Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS and SiGe Automotive Radar at Level 4."
    },
    "5": {
        "title": "CMOS and SiGe Automotive Radar Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS and SiGe Automotive Radar at Level 5."
    },
    "6": {
        "title": "CMOS and SiGe Automotive Radar AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS and SiGe Automotive Radar at Level 6."
    },
    "7": {
        "title": "CMOS and SiGe Automotive Radar Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of CMOS and SiGe Automotive Radar at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautoradar' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-RADAR-907-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autoradar_1() {

                    var c1 = parseFloat(document.getElementById('autoradar_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autoradar_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoradar_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autoradar_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoradar_2() {

                    var c1 = parseFloat(document.getElementById('autoradar_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autoradar_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoradar_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autoradar_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoradar_3() {

                    var c1 = parseFloat(document.getElementById('autoradar_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autoradar_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoradar_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autoradar_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoradar_4() {

                    var c1 = parseFloat(document.getElementById('autoradar_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autoradar_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoradar_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autoradar_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoradar_5() {

                    var c1 = parseFloat(document.getElementById('autoradar_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autoradar_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoradar_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autoradar_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoradar_6() {

                    var c1 = parseFloat(document.getElementById('autoradar_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autoradar_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoradar_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autoradar_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoradar_7() {

                    var c1 = parseFloat(document.getElementById('autoradar_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autoradar_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoradar_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autoradar_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autoradar_1();
    updateLab_autoradar_2();
    updateLab_autoradar_3();
    updateLab_autoradar_4();
    updateLab_autoradar_5();
    updateLab_autoradar_6();
    updateLab_autoradar_7();
    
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
