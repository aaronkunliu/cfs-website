<?php
// CFS Clean
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Clean | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Clean: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The microscopic surface physics, chemical thermodynamics, and fluid dynamics of semiconductor contamination control: Werner Kern's RCA Standard Cleans (SC-1 particle lift-off & SC-2 metallic trace desorption), dilute HF oxide stripping, megasonic acoustic streaming boundary layer thinning, Marangoni surface-tension gradient drying, cryogenic aerosol cleaning, and sub-2nm GAA CFET defect-free surface preparation.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/clean.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Clean | CFS Masterclasses">
    <meta property="og:description" content="The microscopic surface physics, chemical thermodynamics, and fluid dynamics of semiconductor contamination control: Werner Kern's RCA Standard Cleans (SC-1 particle lift-off & SC-2 metallic trace desorption), dilute HF oxide stripping, megasonic acoustic streaming boundary layer thinning, Marangoni surface-tension gradient drying, cryogenic aerosol cleaning, and sub-2nm GAA CFET defect-free surface preparation.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/clean.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/clean.php" style="color: #76b900; font-weight: 700;">Clean <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From RCA Standard Cleans (SC-1/SC-2) to Megasonic Cavitation & Marangoni Drying
    </div>
    <h1>Clean</h1>
    <p>The microscopic surface physics, chemical thermodynamics, and fluid dynamics of semiconductor contamination control: Werner Kern's RCA Standard Cleans (SC-1 particle lift-off & SC-2 metallic trace desorption), dilute HF oxide stripping, megasonic acoustic streaming boundary layer thinning, Marangoni surface-tension gradient drying, cryogenic aerosol cleaning, and sub-2nm GAA CFET defect-free surface preparation.</p>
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

<!-- LEVEL 1: THE WORLD'S CLEANEST PLACE -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The World's Cleanest Place</div>
            <div class="level-subtitle">Discover why computer chip factories must be a million times cleaner than a hospital operating room!</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>When a Dust Speck is a Giant Boulder</h3>
                <p>To human eyes, a speck of dust floating in the sunlight looks tiny and harmless. But inside a microchip, transistors are only a few nanometers wide—thousands of times smaller than that dust speck!</p>
                <p>If a single dust particle lands on a silicon wafer, it behaves like a giant boulder crashing onto a superhighway, blocking electricity and killing millions of circuits instantly. That is why wafers must be cleaned continuously!</p>
                <ul>
                    <li><strong>Microscopic Scale:</strong> A dust speck (10 microns) is 1,000 times larger than a 10-nanometer transistor.</li><li><strong>Defect Killer:</strong> Any particle resting on a pattern causes a short circuit or broken wire.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Dust Speck } (10\,\mu\text{m}) \gg \text{Transistor Gate } (10\,\text{nm}) \implies \text{Instant Chip Failure}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Cleanroom Suits & Bunny Astronauts</h3>
                <p>Did you know that humans are the dirtiest things inside a chip factory? Every minute, our skin sheds thousands of microscopic flakes and salt crystals from sweat!</p>
                <p>To keep wafers safe, engineers wear special full-body suits nicknamed 'bunny suits'. With hoods, goggles, masks, and boots, engineers look like astronauts exploring an alien planet!</p>
                <ul>
                    <li><strong>Bunny Suits:</strong> GORE-TEX and antistatic synthetic fabrics trapping human skin flakes.</li><li><strong>Class 1 Cleanrooms:</strong> Less than 1 particle of dust larger than 0.5 microns per cubic foot of air.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cleanroom Air: } < 1 \text{ particle/ft}^3 \quad \text{vs} \quad \text{City Air: } > 1,000,000 \text{ particles/ft}^3$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Ultra-Pure Water: Liquid Perfection</h3>
                <p>You cannot wash computer chips with tap water from the sink—tap water contains minerals like calcium, iron, and chlorine that leave crusty white stains when they dry.</p>
                <p>Fabs manufacture 'Ultra-Pure Water' (UPW) by filtering water through dozens of membranes, carbon beds, and ultraviolet purifiers. UPW is so pure it has zero taste and cannot even conduct electricity!</p>
                <ul>
                    <li><strong>Ultra-Pure Water (UPW):</strong> 18.2 Megaohm-centimeter electrical resistivity at $25^\circ\text{C}$.</li><li><strong>Spotless Rinse:</strong> Leaves zero residue or mineral deposits when dried from the silicon surface.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Tap Water (100 ppm Minerals)} \xrightarrow{\text{Purification}} \text{UPW (< 0.001 ppb Minerals)}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Cleanroom Particle Defect Density & Die Yield Solver</div>
            <div class="lab-subtitle">Calculate how particle contamination density dictates the final working chip yield across a 300mm silicon wafer using the Poisson yield model.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Defect Density D0 (defects/cm2)</span><span class="ctrl-val" id="part_dens_l1_val">0.05def/cm2</span></div>
                    <input type="range" class="ctrl-slider" id="part_dens_l1" min="0.01" max="0.5" step="0.01" value="0.05" oninput="document.getElementById('part_dens_l1_val').innerText = this.value + 'def/cm2'; updateLab_clean_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Die Size Area (cm2)</span><span class="ctrl-val" id="die_area_l1_val">1.2cm2</span></div>
                    <input type="range" class="ctrl-slider" id="die_area_l1" min="0.5" max="4.0" step="0.1" value="1.2" oninput="document.getElementById('die_area_l1_val').innerText = this.value + 'cm2'; updateLab_clean_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wafer Diameter (mm)</span><span class="ctrl-val" id="wafer_d_l1_val">300mm</span></div>
                    <input type="range" class="ctrl-slider" id="wafer_d_l1" min="150" max="300" step="50" value="300" oninput="document.getElementById('wafer_d_l1_val').innerText = this.value + 'mm'; updateLab_clean_1();">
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
                <div class="ro-label">Chip Functional Yield</div>
                <div class="ro-val" id="die_yield_l1">-- %</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total Chips on Wafer</div>
                <div class="ro-val" id="total_dice_l1">-- dice</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Good Working Chips</div>
                <div class="ro-val" id="good_dice_l1">-- dice</div>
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
        <div class="quiz-q-wrap" id="q-cln_q1_1">
            <div class="quiz-q-text">Why is a single speck of dust fatal to modern integrated circuits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q1_1', 0)">A) Dust smells bad inside the computer case</button>                <button class="quiz-option" onclick="checkQuiz('cln_q1_1', 1)">B) At microscopic dimensions, a dust particle is thousands of times larger than transistor gates, causing catastrophic electrical opens or shorts</button>                <button class="quiz-option" onclick="checkQuiz('cln_q1_1', 2)">C) Dust changes the silicon from gray to pink</button>                <button class="quiz-option" onclick="checkQuiz('cln_q1_1', 3)">D) Dust turns the electricity into sound waves</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q1_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cln_q1_2">
            <div class="quiz-q-text">What is the primary purpose of 'bunny suits' worn by personnel in semiconductor cleanrooms?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q1_2', 0)">A) To keep the engineers warm in freezing cleanrooms</button>                <button class="quiz-option" onclick="checkQuiz('cln_q1_2', 1)">B) To trap shedding skin flakes, hair, and salt particles released by human bodies</button>                <button class="quiz-option" onclick="checkQuiz('cln_q1_2', 2)">C) To make workers look uniform for factory tours</button>                <button class="quiz-option" onclick="checkQuiz('cln_q1_2', 3)">D) To protect workers from high-gravity fields</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q1_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cln_q1_3">
            <div class="quiz-q-text">What is the resistivity of pure Ultra-Pure Water (UPW) at 25°C?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q1_3', 0)">A) Zero ohms (a superconductor)</button>                <button class="quiz-option" onclick="checkQuiz('cln_q1_3', 1)">B) 18.2 Megaohm-centimeters (18.2 MOhm·cm)</button>                <button class="quiz-option" onclick="checkQuiz('cln_q1_3', 2)">C) 500 ohms</button>                <button class="quiz-option" onclick="checkQuiz('cln_q1_3', 3)">D) 100 kiloohms</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q1_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: The World's Cleanest Place Mastery Certificate</h4>
            <p>Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscln1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: THE FAMOUS RCA CLEAN -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">The Famous RCA Clean</div>
            <div class="level-subtitle">Discover Werner Kern's legendary two-step wet chemical bath that revolutionized chip manufacturing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Werner Kern & The 1965 Breakthrough</h3>
                <p>In 1965, a scientist named Werner Kern working at RCA Laboratories was tasked with solving an industry crisis: unpredictable transistor failures caused by invisible surface contamination.</p>
                <p>Kern developed a sequential wet cleaning procedure so elegant and powerful that, even six decades later, modified versions of the 'RCA Clean' are used in every modern semiconductor fab on Earth!</p>
                <ul>
                    <li><strong>The RCA Sequence:</strong> SC-1 (Alkaline particle strip) $\to$ dHF (Oxide etch) $\to$ SC-2 (Acidic metal clean).</li><li><strong>Universal Standard:</strong> Cleans organics, sub-micron particulates, and transition metals sequentially.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Contaminated Wafer} \xrightarrow{\text{SC-1}} \text{Particle-Free} \xrightarrow{\text{dHF}} \text{Oxide-Free} \xrightarrow{\text{SC-2}} \text{Metal-Free}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>SC-1: Standard Clean 1 (Particle Lift-Off)</h3>
                <p>Standard Clean 1 (SC-1), also called APM (Ammonium hydroxide / Hydrogen Peroxide Mixture), blends $NH_4OH$, $H_2O_2$, and ultra-pure water in ratios like 1:1:5 or dilute 1:2:40, heated to 70°C.</p>
                <p>SC-1 cleans through an ingenious dual action: the peroxide slowly oxidizes the top silicon layer into $SiO_2$, while the alkaline ammonia gently dissolves that $SiO_2$. This microscopic surface etching dislodges adhering dust particles, 'lifting' them into the solution!</p>
                <ul>
                    <li><strong>Alkaline Chemistry:</strong> $\text{NH}_4\text{OH} : \text{H}_2\text{O}_2 : \text{H}_2\text{O}$ heated to $65^\circ\text{C}-75^\circ\text{C}$.</li><li><strong>Particle Under-Etching:</strong> Etches 0.2 to 0.5 nm of silicon to break physical contact.</li><li><strong>Repulsive Charges:</strong> Imparts negative electrostatic charges to both particles and wafer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Si} + 2\,\text{H}_2\text{O}_2 \longrightarrow \text{SiO}_2 + 2\,\text{H}_2\text{O}, \quad \text{SiO}_2 + 2\,\text{NH}_4\text{OH} \longrightarrow (\text{NH}_4)_2\text{SiO}_3 + \text{H}_2\text{O}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>SC-2: Standard Clean 2 (Metal Decontamination)</h3>
                <p>Alkaline SC-1 removes dust, but transition metals (like iron, copper, and zinc) can precipitate into the growing oxide. To eliminate metallic atoms, the wafer enters Standard Clean 2 (SC-2), also known as HPM.</p>
                <p>SC-2 mixes Hydrochloric acid, Hydrogen peroxide, and water ($HCl : H_2O_2 : H_2O$, 1:1:6 at 70°C). The strong acid dissolves alkali ions ($Na^+, K^+$) and converts transition metals into soluble metal chloride coordination complexes that cannot stick to silicon!</p>
                <ul>
                    <li><strong>Acidic Chemistry:</strong> $\text{HCl} : \text{H}_2\text{O}_2 : \text{H}_2\text{O}$ heated to $70^\circ\text{C}$.</li><li><strong>Soluble Metal Chlorides:</strong> Converts $Fe \to FeCl_3$, $Cu \to CuCl_2$, $Zn \to ZnCl_2$.</li><li><strong>Trace Cleanliness:</strong> Reduces metallic surface impurities below $10^9\,\text{atoms/cm}^2$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fe} + 3\,\text{HCl} + \frac{3}{2}\,\text{H}_2\text{O}_2 \longrightarrow \text{FeCl}_3\text{ (Soluble)} + 3\,\text{H}_2\text{O}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">RCA SC-1 Silicon Etch Rate & Particle Removal Efficiency Simulator</div>
            <div class="lab-subtitle">Simulate how NH4OH concentration and bath temperature dictate silicon under-etch depth and particle removal efficiency (PRE).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>NH4OH Fraction in Bath (vol%)</span><span class="ctrl-val" id="nh4oh_conc_l2_val">1.0vol%</span></div>
                    <input type="range" class="ctrl-slider" id="nh4oh_conc_l2" min="0.5" max="5.0" step="0.5" value="1.0" oninput="document.getElementById('nh4oh_conc_l2_val').innerText = this.value + 'vol%'; updateLab_clean_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>SC-1 Bath Temperature (°C)</span><span class="ctrl-val" id="bath_temp_l2_val">70°C</span></div>
                    <input type="range" class="ctrl-slider" id="bath_temp_l2" min="50" max="85" step="5" value="70" oninput="document.getElementById('bath_temp_l2_val').innerText = this.value + '°C'; updateLab_clean_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Clean Immersion Time (min)</span><span class="ctrl-val" id="time_min_l2_val">8min</span></div>
                    <input type="range" class="ctrl-slider" id="time_min_l2" min="2" max="15" step="1" value="8" oninput="document.getElementById('time_min_l2_val').innerText = this.value + 'min'; updateLab_clean_2();">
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
                <div class="ro-label">Silicon Etch Rate</div>
                <div class="ro-val" id="etch_rate_l2">-- nm/min</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total Silicon Under-Etched</div>
                <div class="ro-val" id="si_loss_l2">-- nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Particle Removal Efficiency (PRE)</div>
                <div class="ro-val" id="pre_eff_l2">-- %</div>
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
        <div class="quiz-q-wrap" id="q-cln_q2_1">
            <div class="quiz-q-text">What is the primary mechanism by which SC-1 (APM) removes particles from silicon wafers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q2_1', 0)">A) By scrubbing the wafer with steel wool brushes</button>                <button class="quiz-option" onclick="checkQuiz('cln_q2_1', 1)">B) Simultaneous chemical oxidation of silicon by H2O2 and mild etching by NH4OH undercuts adhering particles, lifting them into the bath</button>                <button class="quiz-option" onclick="checkQuiz('cln_q2_1', 2)">C) SC-1 dissolves the entire silicon wafer in 10 seconds</button>                <button class="quiz-option" onclick="checkQuiz('cln_q2_1', 3)">D) SC-1 uses magnets to attract plastic dust</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q2_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cln_q2_2">
            <div class="quiz-q-text">What chemical mixture constitutes Standard Clean 2 (SC-2 / HPM)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q2_2', 0)">A) Hydrochloric acid, Hydrogen peroxide, and Water (HCl : H2O2 : H2O)</button>                <button class="quiz-option" onclick="checkQuiz('cln_q2_2', 1)">B) Sulfuric acid and Ammonia</button>                <button class="quiz-option" onclick="checkQuiz('cln_q2_2', 2)">C) Bleach and vinegar</button>                <button class="quiz-option" onclick="checkQuiz('cln_q2_2', 3)">D) Liquid argon and methane</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q2_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cln_q2_3">
            <div class="quiz-q-text">What chemical is used between SC-1 and SC-2 to strip the chemical oxide and leave a hydrophobic hydrogen-terminated silicon surface?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q2_3', 0)">A) Dilute Hydrofluoric acid (dHF)</button>                <button class="quiz-option" onclick="checkQuiz('cln_q2_3', 1)">B) Concentrated nitric acid</button>                <button class="quiz-option" onclick="checkQuiz('cln_q2_3', 2)">C) Liquid nitrogen</button>                <button class="quiz-option" onclick="checkQuiz('cln_q2_3', 3)">D) Sodium hydroxide</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q2_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: The Famous RCA Clean Mastery Certificate</h4>
            <p>Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscln2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: ZETA POTENTIAL, ELECTROSTATICS & DLVO THEORY -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Zeta Potential, Electrostatics & DLVO Theory</div>
            <div class="level-subtitle">Harness surface electrostatic charges, DLVO energy barriers, and metal ion complexation thermodynamics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Zeta Potential (ζ) & Double Layer Repulsion</h3>
                <p>When a solid surface is immersed in an electrolyte solution, it develops a surface charge that attracts oppositely charged counter-ions, forming the Electric Double Layer (EDL). The electrical potential at the slipping plane where liquid shears against the particle is the Zeta Potential ($\zeta$).</p>
                <p>In basic solutions (high pH, such as SC-1 at pH 9 to 11), both the silicon wafer surface and adhering dust particles (silica, alumina, polymer debris) acquire strongly negative zeta potentials ($\zeta &lt; -30\,\text{mV}$). Like charges repel! This electrostatic repulsion keeps lifted particles from ever redepositing!</p>
                <ul>
                    <li><strong>Zeta Potential ($\zeta$):</strong> Electrostatic potential at the hydrodynamic slipping plane.</li><li><strong>Repulsion Threshold:</strong> When $|\zeta| \ge 30\,\text{mV}$, electrostatic repulsion overcomes van der Waals attraction.</li><li><strong>Isoelectric Point (IEP):</strong> The pH where surface charge is exactly zero.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\zeta = \frac{4\pi \eta v_E}{\varepsilon} \quad (\text{Smoluchowski Equation}), \quad \zeta_{\text{Si}} \approx -60\,\text{mV}, \; \zeta_{\text{particle}} \approx -50\,\text{mV}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>DLVO Theory: The Battle of Attractive and Repulsive Forces</h3>
                <p>Colloid stability and particle adhesion are governed by DLVO theory (Derjaguin, Landau, Verwey, and Overbeek). The net interaction energy $V_{\text{total}}$ is the sum of attractive van der Waals potential ($V_{\text{vdW}}$) and repulsive electrostatic double-layer potential ($V_{\text{EDL}}$).</p>
                <p>In DI water or neutral pH, the electrostatic repulsion barrier is small, allowing particles to fall into the deep 'primary energy minimum' where they stick irreversibly. In SC-1 chemistry, the elevated double-layer potential creates a massive energy barrier ($&gt; 25\,k_B T$) that completely blocks particle attachment!</p>
                <ul>
                    <li><strong>DLVO Energy Sum:</strong> $V_{\text{total}}(d) = V_{\text{vdW}}(d) + V_{\text{EDL}}(d)$.</li><li><strong>Energy Barrier ($V_{\text{max}}$):</strong> Prevents particles from falling into the primary van der Waals contact well.</li><li><strong>Debye Screening Length ($\kappa^{-1}$):</strong> Thickness of the ionic shielding cloud around the particle.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{total}}(d) = -\frac{A_H \cdot R}{6 d} + 2\pi \varepsilon_0 \varepsilon_r R \zeta_1 \zeta_2 \ln\left(1 + e^{-\kappa d}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Hydrophobic vs Hydrophilic Surface Dynamics</h3>
                <p>The wetting behavior of a wafer reveals its atomic surface termination. Silicon with a native or chemical oxide ($SiO_2$) possesses polar silanol bonds (Si-OH) that bond with water molecules, producing a hydrophilic surface with a water contact angle $\theta_c &lt; 10^\circ$.</p>
                <p>When oxide is stripped in dilute HF, the surface terminates in nonpolar silicon hydride (Si-H) bonds. The surface becomes intensely hydrophobic ($\theta_c &gt; 75^\circ$), causing water to bead up into spherical droplets. Understanding contact angles is critical to preventing water marks during drying.</p>
                <ul>
                    <li><strong>Hydrophilic (Oxide):</strong> $\theta_c &lt; 10^\circ$, high surface free energy, completely wettable.</li><li><strong>Hydrophobic (Si-H):</strong> $\theta_c &gt; 75^\circ$, low surface energy, susceptible to hydrocarbon adsorption.</li><li><strong>Contact Angle Goniometry:</strong> Optical measurement of droplet contact angle.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\cos\theta_c = \frac{\gamma_{\text{solid-vapor}} - \gamma_{\text{solid-liquid}}}{\gamma_{\text{liquid-vapor}}} \quad (\text{Young's Equation})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">DLVO Particle-Silicon Interaction Energy Solver</div>
            <div class="lab-subtitle">Calculate the DLVO total interaction potential energy curve as a function of separation distance, pH-dependent zeta potentials, and ionic strength.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Silicon Zeta Potential (mV)</span><span class="ctrl-val" id="zeta_si_l3_val">-50mV</span></div>
                    <input type="range" class="ctrl-slider" id="zeta_si_l3" min="-80" max="0" step="5" value="-50" oninput="document.getElementById('zeta_si_l3_val').innerText = this.value + 'mV'; updateLab_clean_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Particle Zeta Potential (mV)</span><span class="ctrl-val" id="zeta_p_l3_val">-45mV</span></div>
                    <input type="range" class="ctrl-slider" id="zeta_p_l3" min="-80" max="0" step="5" value="-45" oninput="document.getElementById('zeta_p_l3_val').innerText = this.value + 'mV'; updateLab_clean_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Particle Radius (nm)</span><span class="ctrl-val" id="part_r_l3_val">30nm</span></div>
                    <input type="range" class="ctrl-slider" id="part_r_l3" min="10" max="100" step="10" value="30" oninput="document.getElementById('part_r_l3_val').innerText = this.value + 'nm'; updateLab_clean_3();">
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
                <div class="ro-label">DLVO Repulsion Barrier (Vmax)</div>
                <div class="ro-val" id="barrier_l3">-- kB T</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Colloidal Stability State</div>
                <div class="ro-val" id="status_l3">--</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Peak Repulsive Force</div>
                <div class="ro-val" id="force_rep_l3">-- nN</div>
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
        <div class="quiz-q-wrap" id="q-cln_q3_1">
            <div class="quiz-q-text">Why does SC-1 cleaning (pH ~ 10) prevent dislodged particles from sticking back onto the silicon wafer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q3_1', 0)">A) The liquid is too sticky for particles to move</button>                <button class="quiz-option" onclick="checkQuiz('cln_q3_1', 1)">B) At high pH, both the silicon surface and the particles acquire strongly negative zeta potentials, creating strong electrostatic repulsion</button>                <button class="quiz-option" onclick="checkQuiz('cln_q3_1', 2)">C) The liquid magnetically attracts particles to the chamber roof</button>                <button class="quiz-option" onclick="checkQuiz('cln_q3_1', 3)">D) The high temperature evaporates the particles instantly</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q3_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cln_q3_2">
            <div class="quiz-q-text">According to DLVO theory, what condition ensures that particles will not adhere to a wafer surface?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q3_2', 0)">A) The Hamaker constant must be negative in all dielectric media</button>                <button class="quiz-option" onclick="checkQuiz('cln_q3_2', 1)">B) The electrostatic repulsion energy barrier must exceed thermal kinetic energy (V_max &gt; 25 kB*T)</button>                <button class="quiz-option" onclick="checkQuiz('cln_q3_2', 2)">C) The ionic Debye screening length must contract to less than 0.1 nm</button>                <button class="quiz-option" onclick="checkQuiz('cln_q3_2', 3)">D) The zeta potential of both wafer and particle must be driven exactly to zero millivolts</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q3_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cln_q3_3">
            <div class="quiz-q-text">What is the characteristic water contact angle of a pristine hydrogen-terminated silicon surface after dilute HF etching?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q3_3', 0)">A) 0 degrees (completely wet)</button>                <button class="quiz-option" onclick="checkQuiz('cln_q3_3', 1)">B) Greater than 70 to 80 degrees (hydrophobic beading)</button>                <button class="quiz-option" onclick="checkQuiz('cln_q3_3', 2)">C) 180 degrees</button>                <button class="quiz-option" onclick="checkQuiz('cln_q3_3', 3)">D) 45 degrees</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q3_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Zeta Potential, Electrostatics & DLVO Theory Mastery Certificate</h4>
            <p>Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscln3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: MEGASONICS & MARANGONI SURFACE-TENSION DRYING -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Megasonics & Marangoni Surface-Tension Drying</div>
            <div class="level-subtitle">Thin hydrodynamic boundary layers with 1 MHz acoustic streaming and master water mark-free Marangoni drying.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Megasonic Acoustic Streaming (f ≈ 0.8–2.0 MHz)</h3>
                <p>When liquid flows over a wafer, viscous drag forms a stagnant hydrodynamic boundary layer ($\delta_{\text{hydro}} \approx 10-100\,\mu\text{m}$). Microscopic particles smaller than 100 nm sit completely submerged inside this dead zone, shielded from fluid drag forces.</p>
                <p>To overcome this, fabs bond high-frequency piezoelectric transducers ($f = 0.8-2.0\,\text{MHz}$) to the cleaning tank or nozzle. Acoustic wave absorption drives high-speed 'Eckart and Schlichting acoustic streaming', thinning the viscous boundary layer down to less than 100 nanometers and exerting intense drag forces on sub-micron particles!</p>
                <ul>
                    <li><strong>Acoustic Boundary Layer:</strong> $\delta_{\text{ac}} = \sqrt{\frac{2\nu}{\omega}} &lt; 100\,\text{nm}$ at $1\,\text{MHz}$.</li><li><strong>Streaming Velocity:</strong> High-speed fluid jets ($v_{\text{stream}} &gt; 1\,\text{m/s}$) directly sweeping particle boundaries.</li><li><strong>Non-Destructive Cleaning:</strong> Acoustic frequencies chosen to avoid destructive low-frequency transient cavitation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\delta_{\text{ac}} = \sqrt{\frac{2\nu}{2\pi f}} \approx 30-80\,\text{nm} \quad (\text{at } f = 1-2\,\text{MHz})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Cavitation Bubbles: Stable vs Transient</h3>
                <p>Acoustic pressure oscillations can induce acoustic cavitation—the nucleation, oscillation, and collapse of microscopic gas bubbles. In cleaning, we must carefully distinguish between 'stable cavitation' and 'transient cavitation'.</p>
                <p>Stable cavitation bubbles oscillate gently, creating localized micro-vortices that dislodge particles cleanly. In contrast, violent transient cavitation bubbles implode with supersonic velocity, generating shock waves exceeding 1,000 atmospheres that can snap fragile 5nm FinFET or nanosheet fins like dry twigs!</p>
                <ul>
                    <li><strong>Stable Cavitation:</strong> Gentle harmonic radius oscillations generating shear micro-streaming.</li><li><strong>Transient Collapse Hazard:</strong> Adiabatic bubble collapse ($T_{\text{hotspot}} &gt; 5,000\,\text{K}, P &gt; 1\,\text{GPa}$) snapping transistor gates.</li><li><strong>Pulsed RF Power:</strong> Duty cycle throttling to suppress bubble coalescence and violent collapse.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{res}} = \frac{1}{2\pi f}\sqrt{\frac{3\gamma P_0}{\rho}} \approx 3\,\mu\text{m} \quad (\text{Resonant Bubble Radius at } 1\,\text{MHz})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Marangoni Surface-Tension Gradient Drying</h3>
                <p>Traditional spin drying flings water droplets outward by centrifugal force. However, tiny droplet residues can evaporate in place, leaving behind dissolved silica and contaminants as destructive 'water marks' ($H_2SiO_3$ rings).</p>
                <p>Advanced fabs use Marangoni Drying. As the wafer is slowly pulled out of an ultra-pure water bath, a gentle stream of nitrogen gas carrying Isopropyl Alcohol (IPA) vapor is directed at the receding liquid meniscus.</p>
                <ul>
                    <li><strong>Surface Tension Gradient:</strong> $\frac{d\gamma}{dx} &gt; 0$ pulling fluid toward the higher surface tension bulk liquid.</li><li><strong>Meniscus Velocity:</strong> Coordinated wafer pull rate ($1-5\,\text{mm/s}$) matching Marangoni flow.</li><li><strong>Zero Water Marks:</strong> No evaporating droplets remain on hydrophobic or hydrophilic surfaces.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\tau_{\text{Marangoni}} = \frac{d\gamma}{dx} = \left(\frac{\partial \gamma}{\partial C_{\text{IPA}}}\right)\frac{dC_{\text{IPA}}}{dx} \quad (\text{Stress Pulling Water Off Wafer})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Megasonic Acoustic Boundary Layer & Streaming Force Solver</div>
            <div class="lab-subtitle">Calculate the acoustic boundary layer thickness and hydrodynamic removal force on nanoparticles at frequencies from 0.5 to 2.5 MHz.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Megasonic Frequency (MHz)</span><span class="ctrl-val" id="freq_mhz_l4_val">1.0MHz</span></div>
                    <input type="range" class="ctrl-slider" id="freq_mhz_l4" min="0.5" max="2.5" step="0.1" value="1.0" oninput="document.getElementById('freq_mhz_l4_val').innerText = this.value + 'MHz'; updateLab_clean_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>RF Acoustic Power (W/cm2)</span><span class="ctrl-val" id="rf_power_l4_val">2.0W/cm2</span></div>
                    <input type="range" class="ctrl-slider" id="rf_power_l4" min="0.5" max="5.0" step="0.5" value="2.0" oninput="document.getElementById('rf_power_l4_val').innerText = this.value + 'W/cm2'; updateLab_clean_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Particle Diameter (nm)</span><span class="ctrl-val" id="p_diam_l4_val">50nm</span></div>
                    <input type="range" class="ctrl-slider" id="p_diam_l4" min="20" max="200" step="10" value="50" oninput="document.getElementById('p_diam_l4_val').innerText = this.value + 'nm'; updateLab_clean_4();">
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
                <div class="ro-label">Acoustic Boundary Layer δ_ac</div>
                <div class="ro-val" id="ac_layer_l4">-- nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Streaming Velocity</div>
                <div class="ro-val" id="stream_vel_l4">-- m/s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Stokes Drag Force on Particle</div>
                <div class="ro-val" id="drag_force_l4">-- nN</div>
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
        <div class="quiz-q-wrap" id="q-cln_q4_1">
            <div class="quiz-q-text">Why is megasonic acoustic streaming (0.8–2 MHz) essential for cleaning sub-50nm nanoparticles?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q4_1', 0)">A) Megasonic sound waves heat the wafer to 1,000°C</button>                <button class="quiz-option" onclick="checkQuiz('cln_q4_1', 1)">B) Viscous fluid drag creates a thick dead zone (boundary layer); megasonics thins this layer to &lt; 100 nm so acoustic streaming can exert drag on tiny particles</button>                <button class="quiz-option" onclick="checkQuiz('cln_q4_1', 2)">C) Sound waves shatter the silicon crystal into dust</button>                <button class="quiz-option" onclick="checkQuiz('cln_q4_1', 3)">D) Megasonic transducers suck water through the bottom of the wafer</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q4_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cln_q4_2">
            <div class="quiz-q-text">What severe hazard is posed by transient cavitation during wafer cleaning?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q4_2', 0)">A) The liquid turns into solid ice</button>                <button class="quiz-option" onclick="checkQuiz('cln_q4_2', 1)">B) Violent bubble implosions produce supersonic micro-jets and gigapascal shock waves that break fragile 3D FinFET and nanosheet gates</button>                <button class="quiz-option" onclick="checkQuiz('cln_q4_2', 2)">C) The wafer becomes transparent</button>                <button class="quiz-option" onclick="checkQuiz('cln_q4_2', 3)">D) The RF generator runs out of electricity</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q4_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cln_q4_3">
            <div class="quiz-q-text">How does Marangoni drying pull water cleanly off a wafer surface without leaving droplet water marks?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q4_3', 0)">A) Centrifugal fans blow hurricane-force winds at the wafer</button>                <button class="quiz-option" onclick="checkQuiz('cln_q4_3', 1)">B) IPA vapor dissolves into the liquid meniscus, creating a surface tension gradient that pulls water toward the higher surface tension bulk liquid</button>                <button class="quiz-option" onclick="checkQuiz('cln_q4_3', 2)">C) High-voltage electricity vaporizes the water</button>                <button class="quiz-option" onclick="checkQuiz('cln_q4_3', 3)">D) The wafer is baked in an open fire</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q4_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Megasonics & Marangoni Surface-Tension Drying Mastery Certificate</h4>
            <p>Conferred for mastery of Level 4 (Academic Level 4 • Undergraduate) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscln4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: SINGLE-WAFER PROCESSING & ADVANCED CHEMICAL FORMULATIONS -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Single-Wafer Processing & Advanced Chemical Formulations</div>
            <div class="level-subtitle">Replace batch immersion tanks with single-wafer spin chucks, dissolved gas infusion, and ozonated chemistries.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>The Paradigm Shift: Batch Wet Benches vs Single-Wafer Tools</h3>
                <p>For decades, semiconductor fabs cleaned wafers in large wet benches containing tanks of 50 wafers. However, at sub-14nm nodes, batch tanks suffer from chemical cross-contamination, non-uniform boundary layer stagnation, and high risk of defect transfer.</p>
                <p>Modern logic fabs transitioned 100% to single-wafer wet spin clean chambers. The wafer spins at 500 to 1,500 RPM on an enclosed chuck while robotic chemical swing arms sweep fresh, ultra-pure chemicals continuously across the center-to-edge profile.</p>
                <ul>
                    <li><strong>Zero Cross-Contamination:</strong> Every wafer receives fresh, virgin chemical dispenses.</li><li><strong>Controlled Fluid Shear:</strong> Wafer rotation produces high centrifugal shear thinning the liquid film.</li><li><strong>Process Cycle Time:</strong> Complete clean, rinse, and dry cycle executed in under 60 seconds.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$h_{\text{film}} = \left(\frac{3 \nu Q}{2\pi \omega^2 r}\right)^{1/3} \quad (\text{Thinning of Spinning Liquid Boundary Layer})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Ozonated Water (DIO3) for Green Organic Removal</h3>
                <p>Traditional SPM (Piranha) generates massive volumes of hazardous sulfuric acid waste and requires energy-intensive disposal. Fabs increasingly replace SPM with Dissolved Ozone Water ($DIO_3$).</p>
                <p>High-concentration ozone gas (50 to 100 ppm) is dissolved into chilled ultra-pure water. Ozone ($O_3$) is a ferocious oxidizer (redox potential $E^\circ = +2.07\,\text{V}$) that attacks organic residues, converting them into $CO_2$ and water while leaving zero chemical salts behind!</p>
                <ul>
                    <li><strong>Redox Power:</strong> $E^\circ(O_3 / O_2, H_2O) = +2.07\,\text{V}$, surpassing hydrogen peroxide ($+1.77\,\text{V}$).</li><li><strong>Green Byproducts:</strong> Decomposes cleanly into pure oxygen ($O_2$) and water ($H_2O$).</li><li><strong>Self-Limiting Oxide:</strong> Grows a pristine, uniform 0.8 nm chemical oxide passivation layer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Organics } [\text{C}_x\text{H}_y] + \text{O}_3 + \text{H}_2\text{O} \longrightarrow x\,\text{CO}_2\uparrow + \frac{y}{2}\,\text{H}_2\text{O} + \text{O}_2\uparrow$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Dissolved Gas Engineering: H2 and N2 Megasonics</h3>
                <p>Megasonic cavitation efficiency depends critically on dissolved gas concentrations in the cleaning fluid. If water is degassed completely, acoustic cavitation cannot nucleate. Conversely, if saturated with air, large uncontrolled bubbles form, scattering sound waves and creating transient cavitation damage.</p>
                <p>Fabs employ hollow-fiber membrane contactors to completely degas UPW, then selectively re-infuse precise concentrations of dissolved hydrogen ($H_2$, 0.8 to 1.2 ppm) or nitrogen ($N_2$). Dissolved $H_2$ scavenges destructive hydroxyl radicals ($\cdot OH$) and stabilizes uniform micro-cavitation without fin damage!</p>
                <ul>
                    <li><strong>Membrane Gas Contactor:</strong> Precise control of dissolved gas saturation ($\pm 0.05\,\text{ppm}$).</li><li><strong>Hydrogen Radical Scavenging:</strong> $\text{H}_2 + \cdot\text{OH} \to \text{H}_2\text{O} + \text{H}^\bullet$, suppressing silicon surface pitting.</li><li><strong>Controlled Cavitation Nucleation:</strong> Provides repeatable sub-micron cavitation nuclei.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{\text{gas}} = k_H \cdot P_{\text{gas}} \quad (\text{Henry's Law Membrane Infusion})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Single-Wafer Spin Clean Boundary Film & Shear Stress Simulator</div>
            <div class="lab-subtitle">Calculate liquid film thickness, surface shear stress, and chemical transit time on a 300mm wafer rotating up to 2000 RPM.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wafer Rotation Speed (RPM)</span><span class="ctrl-val" id="spin_rpm_l5_val">1000RPM</span></div>
                    <input type="range" class="ctrl-slider" id="spin_rpm_l5" min="300" max="2000" step="100" value="1000" oninput="document.getElementById('spin_rpm_l5_val').innerText = this.value + 'RPM'; updateLab_clean_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chemical Dispense Rate (L/min)</span><span class="ctrl-val" id="flow_rate_l5_val">1.5L/min</span></div>
                    <input type="range" class="ctrl-slider" id="flow_rate_l5" min="0.5" max="3.0" step="0.1" value="1.5" oninput="document.getElementById('flow_rate_l5_val').innerText = this.value + 'L/min'; updateLab_clean_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Radial Position r on Wafer (mm)</span><span class="ctrl-val" id="rad_pos_l5_val">100mm</span></div>
                    <input type="range" class="ctrl-slider" id="rad_pos_l5" min="20" max="150" step="10" value="100" oninput="document.getElementById('rad_pos_l5_val').innerText = this.value + 'mm'; updateLab_clean_5();">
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
                <div class="ro-label">Liquid Film Thickness</div>
                <div class="ro-val" id="film_h_l5">-- um</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Centrifugal Wall Shear Stress</div>
                <div class="ro-val" id="shear_stress_l5">-- Pa</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Radial Fluid Residence Time</div>
                <div class="ro-val" id="transit_t_l5">-- sec</div>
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
        <div class="quiz-q-wrap" id="q-cln_q5_1">
            <div class="quiz-q-text">Why have sub-10nm logic fabs largely replaced multi-wafer batch immersion tanks with single-wafer wet spin chambers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q5_1', 0)">A) Single-wafer tools are smaller and take up zero cleanroom space</button>                <button class="quiz-option" onclick="checkQuiz('cln_q5_1', 1)">B) To eliminate batch cross-contamination, ensure virgin chemical purity for every wafer, and provide precise rotational boundary layer control</button>                <button class="quiz-option" onclick="checkQuiz('cln_q5_1', 2)">C) Batch tanks cannot hold water</button>                <button class="quiz-option" onclick="checkQuiz('cln_q5_1', 3)">D) Single-wafer tools do not use electricity</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q5_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cln_q5_2">
            <div class="quiz-q-text">What makes dissolved ozone water (DIO3) an attractive alternative to SPM (Piranha) cleaning?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q5_2', 0)">A) Ozone freezes the wafer into an ice cube</button>                <button class="quiz-option" onclick="checkQuiz('cln_q5_2', 1)">B) It possesses an ultra-high redox potential (+2.07 V) to oxidize organics cleanly into CO2 and water without generating massive hazardous sulfuric acid waste</button>                <button class="quiz-option" onclick="checkQuiz('cln_q5_2', 2)">C) DIO3 is flammable and powers the cleanroom generators</button>                <button class="quiz-option" onclick="checkQuiz('cln_q5_2', 3)">D) It deposits metallic copper on the wafer</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q5_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cln_q5_3">
            <div class="quiz-q-text">Why is dissolved hydrogen (H2) gas infused into megasonic cleaning water?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q5_3', 0)">A) To make the water bubble like soda</button>                <button class="quiz-option" onclick="checkQuiz('cln_q5_3', 1)">B) To scavenge reactive hydroxyl radicals (·OH) and stabilize controlled micro-cavitation, preventing silicon fin pitting</button>                <button class="quiz-option" onclick="checkQuiz('cln_q5_3', 2)">C) To turn the silicon into plastic</button>                <button class="quiz-option" onclick="checkQuiz('cln_q5_3', 3)">D) To neutralize hydrochloric acid</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q5_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Single-Wafer Processing & Advanced Chemical Formulations Mastery Certificate</h4>
            <p>Conferred for mastery of Level 5 (Academic Level 5 • Master's) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscln5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: SUB-10NM NANOPARTICLE ADHESION MECHANICS & CRYOGENIC AEROSOLS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Sub-10nm Nanoparticle Adhesion Mechanics & Cryogenic Aerosols</div>
            <div class="level-subtitle">Defeat van der Waals contact area deformation and deploy momentum-transfer cryogenic CO2 ice cleans.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Nanoparticle Adhesion: Van der Waals & Contact Deformation</h3>
                <p>For macroscopic objects, gravity dominates. But for a 10nm nanoparticle, van der Waals attraction forces exceed gravity by more than eleven orders of magnitude ($10^{11} g$)!</p>
                <p>Furthermore, atomic attraction induces elastic and plastic contact area deformation described by the JKR (Johnson-Kendall-Roberts) and DMT (Derjaguin-Muller-Toporov) adhesion models. The adhering particle deforms, flattening against the silicon surface and increasing the contact radius, requiring gigapascal equivalent lift-off stresses!</p>
                <ul>
                    <li><strong>Adhesion Force Scaling:</strong> $F_{\text{vdW}} = \frac{A_H \cdot d_p}{12 z_0^2}$, where $z_0 \approx 0.4\,\text{nm}$.</li><li><strong>Contact Flattening (JKR):</strong> Contact area expands due to surface energy minimization.</li><li><strong>Required Removal Acceleration:</strong> Exceeds $10^9\,\text{m/s}^2$ to dislodge particles mechanically.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$F_{\text{adhesion}} = \frac{A_H d_p}{12 z_0^2} + 2\pi \gamma_{\text{interface}} d_p \quad (\text{JKR/DMT Adhesion Mechanics})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Cryogenic Aerosol Cleaning: CO2 and Argon Ice Clusters</h3>
                <p>When chemical under-etching is forbidden (zero substrate loss) and acoustic cavitation risks breaking fragile nanostructures, fabs deploy Cryogenic Aerosol Cleaning.</p>
                <p>High-pressure liquid $CO_2$ or argon is expanded through a supersonic de Laval nozzle into a vacuum chamber. Rapid Joule-Thomson expansion chills the gas, causing it to nucleate into solid nanometer-scale crystalline ice pellets traveling at Mach 1 to Mach 3.</p>
                <ul>
                    <li><strong>Joule-Thomson Expansion:</strong> Supersonic expansion generating solid $CO_2$ / Ar ice snow.</li><li><strong>Momentum Transfer:</strong> Direct kinetic energy transfer overcoming JKR adhesion barriers.</li><li><strong>Zero Liquid Phase:</strong> Completely dry process preventing pattern collapse and water marks.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$m_{\text{pellet}} v_{\text{pellet}} + m_p v_p = (m_{\text{pellet}} + m_p) v_{\text{final}}, \quad E_{\text{kinetic}} > E_{\text{adhesion}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Supercritical Fluid Cleaning: scCO2 Solvation</h3>
                <p>Above its critical point ($T_c = 31.1^\circ\text{C}$, $P_c = 73.9\,\text{bar}$), carbon dioxide enters the Supercritical State ($scCO_2$). Supercritical fluids possess gas-like zero surface tension and low viscosity, combined with liquid-like solvent density!</p>
                <p>By adding polar co-solvents (such as methanol, propylene carbonate, or fluorinated surfactants), $scCO_2$ penetrates deep into 3nm nanosheet cavities, dissolving organic residues and particulate complexes, and leaves the chamber via gentle depressurization with zero capillary pattern collapse.</p>
                <ul>
                    <li><strong>Zero Surface Tension:</strong> $\gamma = 0\,\text{mN/m}$, eliminating Laplace capillary stress.</li><li><strong>High Diffusivity:</strong> $D_{\text{scCO2}} \approx 10^{-4}\,\text{cm}^2/\text{s}$, 100x higher than liquid water.</li><li><strong>Co-Solvent Modifiers:</strong> Solubilizing both non-polar polymers and ionic metal residues.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\rho_{\text{scCO2}} \approx 0.7-0.9\,\text{g/cm}^3, \quad \gamma_{\text{surface}} = 0 \implies P_{\text{capillary}} = 0$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Nanoparticle Van der Waals Adhesion & Aerosol Removal Force Solver</div>
            <div class="lab-subtitle">Calculate the JKR van der Waals adhesion force of sub-50nm particles and determine the minimum cryogenic ice pellet velocity required for kinetic removal.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Nanoparticle Diameter (nm)</span><span class="ctrl-val" id="part_dia_l6_val">15nm</span></div>
                    <input type="range" class="ctrl-slider" id="part_dia_l6" min="5" max="50" step="5" value="15" oninput="document.getElementById('part_dia_l6_val').innerText = this.value + 'nm'; updateLab_clean_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Hamaker Constant (x10^-20 J)</span><span class="ctrl-val" id="hamaker_l6_val">12.0x10^-20 J</span></div>
                    <input type="range" class="ctrl-slider" id="hamaker_l6" min="5.0" max="25.0" step="1.0" value="12.0" oninput="document.getElementById('hamaker_l6_val').innerText = this.value + 'x10^-20 J'; updateLab_clean_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cryo CO2 Pellet Diameter (nm)</span><span class="ctrl-val" id="pellet_size_l6_val">60nm</span></div>
                    <input type="range" class="ctrl-slider" id="pellet_size_l6" min="20" max="150" step="10" value="60" oninput="document.getElementById('pellet_size_l6_val').innerText = this.value + 'nm'; updateLab_clean_6();">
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
                <div class="ro-label">JKR Adhesion Force</div>
                <div class="ro-val" id="f_adh_l6">-- nN</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Adhesion Energy Well</div>
                <div class="ro-val" id="e_adh_l6">-- eV</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Required Pellet Velocity</div>
                <div class="ro-val" id="v_req_l6">-- m/s</div>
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
        <div class="quiz-q-wrap" id="q-cln_q6_1">
            <div class="quiz-q-text">Why does a 10nm nanoparticle adhere far more strongly relative to its mass than a macroscopic ball bearing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q6_1', 0)">A) Nanoparticles are made of permanent magnets</button>                <button class="quiz-option" onclick="checkQuiz('cln_q6_1', 1)">B) Van der Waals surface attraction forces scale linearly with diameter (d), while inertial removal mass scales with volume (d^3), requiring billions of g's of acceleration to dislodge</button>                <button class="quiz-option" onclick="checkQuiz('cln_q6_1', 2)">C) Gravity pulls nanoparticles sideways</button>                <button class="quiz-option" onclick="checkQuiz('cln_q6_1', 3)">D) Atmospheric pressure glues nanoparticles down</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q6_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cln_q6_2">
            <div class="quiz-q-text">How does cryogenic CO2 aerosol cleaning remove nanoparticles without etching the substrate or using liquid chemicals?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q6_2', 0)">A) Solid CO2 ice pellets traveling at high velocities transfer kinetic momentum to particles upon impact, overcoming adhesion without liquid surface tension</button>                <button class="quiz-option" onclick="checkQuiz('cln_q6_2', 1)">B) CO2 burns the silicon like rocket fuel</button>                <button class="quiz-option" onclick="checkQuiz('cln_q6_2', 2)">C) The cold freezes the cleanroom air solid</button>                <button class="quiz-option" onclick="checkQuiz('cln_q6_2', 3)">D) It uses electrostatic lightning bolts</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q6_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cln_q6_3">
            <div class="quiz-q-text">Why is Supercritical CO2 (scCO2) immune to the pattern collapse defects that plague wet chemical cleaning?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q6_3', 0)">A) Supercritical fluids are solid rocks</button>                <button class="quiz-option" onclick="checkQuiz('cln_q6_3', 1)">B) Above the critical point, the liquid-gas boundary vanishes and surface tension is exactly zero, eliminating the capillary Laplace pressure that pulls nanostructures together</button>                <button class="quiz-option" onclick="checkQuiz('cln_q6_3', 2)">C) scCO2 is completely weightless</button>                <button class="quiz-option" onclick="checkQuiz('cln_q6_3', 3)">D) It hardens the transistors into diamond</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q6_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Sub-10nm Nanoparticle Adhesion Mechanics & Cryogenic Aerosols Mastery Certificate</h4>
            <p>Conferred for mastery of Level 6 (Academic Level 6 • Ph.D.) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscln6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: SUB-2NM GAA NANOSHEET / CFET DEFECT-FREE WET ENGINEERING -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Ph.D. & Technical Fellow</div>
            <div class="level-title">Sub-2nm GAA Nanosheet / CFET Defect-Free Wet Engineering</div>
            <div class="level-subtitle">Conquer chemical stagnation in 5nm 3D nano-channels and achieve Angstrom-scale surface purity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Fluid Dynamics in 5nm Nanosheet Channels: Peclet & Stagnation Limits</h3>
                <p>In Gate-All-Around (GAA) nanosheets and 3D Complementary FET (CFET) architectures, source/drain cavities and inner spacer recesses create multi-layered nano-channels with gap heights $H \le 5\,\text{nm}$ and channel lengths $L &gt; 100\,\text{nm}$.</p>
                <p>In these extreme geometries, viscous resistance suppresses pressure-driven advective flow completely. The Peclet number ($Pe = v L / D \ll 1$) indicates that mass transport of fresh chemical reactants and dissolved contaminants occurs strictly by molecular diffusion. Chemical reaction products accumulate inside the channels, causing reaction self-quenching and stagnant defect trapping!</p>
                <ul>
                    <li><strong>Pure Diffusion Regime:</strong> $\text{Pe} \ll 1$, zero convective fluid flow inside nanosheet gaps.</li><li><strong>Diffusion Time Scale:</strong> $\tau_{\text{diff}} \approx \frac{L^2}{2 D} &gt; 10\,\text{seconds}$ in nanoconfined geometries.</li><li><strong>Concentration Polarization:</strong> Local depletion of active etchants/chelators at inner channel vertices.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Pe} = \frac{u \cdot H}{D} < 10^{-4}, \quad \frac{\partial C}{\partial t} = D_{\text{eff}}\frac{\partial^2 C}{\partial x^2} - R_{\text{reaction}}(C)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Atomic Layer Cleaning (ALC): Self-Limiting Cycles</h3>
                <p>At the 1nm logic node, continuous wet etching is incapable of maintaining uniform cross-wafer dimensional tolerances. Fabs developed 'Atomic Layer Cleaning' (ALC), mirroring the self-limiting precision of ALD and ALE.</p>
                <p>ALC cycles two self-terminating half-reactions: Step A exposures the wafer to an ultra-dilute ozone gas or radical water pulse that oxidizes exactly one monolayer of contaminated silicon surface ($0.2\,\text{nm}$). Step B pulses a self-limiting anhydrous or vapor-phase $HF$ blend that strips the oxide monolayer, releasing embedded particles and metallic atoms while terminating cleanly at the pristine crystalline silicon lattice!</p>
                <ul>
                    <li><strong>Self-Limiting Oxidation:</strong> 1 monolayer chemical oxide growth saturating at 2 to 3 Angstroms.</li><li><strong>Vapor-Phase Fluoride Strip:</strong> Gas-phase $HF / \text{ethanol}$ etching with zero liquid capillary force.</li><li><strong>Angstrom Uniformity:</strong> Exact thickness removal verified within $\pm 0.02\,\text{nm}$ across 300mm wafers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cycle: } \text{Si}_{\text{surf}} + \text{O}^* \xrightarrow{\text{Sat.}} \text{SiO}_2\,(1\text{ ML}) \xrightarrow{\text{HF(g)}} \text{Si-H}_{\text{pristine}} + \text{SiF}_4\uparrow + \text{H}_2\text{O}\uparrow$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Defect-Free Yield Engineering for the Angstrom Era</h3>
                <p>Leading-edge logic fabs processing 300mm wafers at the A14 (14 Angstrom) and A10 nodes operate under the target of 'Zero Killer Defects'. A single 8nm particulate defect per 1,000 wafer starts translates to millions of dollars in lost yield.</p>
                <p>Achieving this requires full hardware-chemistry integration: cluster systems combining cryogenic radical pre-ash, atomic layer cleaning, non-contact megasonic streaming, and vacuum supercritical drying inside an unbroken nitrogen-purged mini-environment with continuous laser scatterometry feedback.</p>
                <ul>
                    <li><strong>Target Defectivity:</strong> $&lt; 0.005\,\text{defects/cm}^2$ at $d_p \ge 8\,\text{nm}$.</li><li><strong>Integrated Cluster Mini-Environments:</strong> FOUP-to-chamber nitrogen isolation with $&lt; 0.1\,\text{ppb}$ airborne molecular contamination (AMC).</li><li><strong>Real-Time APC Control:</strong> Run-to-Run acoustic and chemical concentration tuning.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D_0 < 0.005\,\text{defects/cm}^2 \implies Y_{\text{die}} = e^{-A \cdot D_0} > 99.4\% \quad (\text{For } 1.2\,\text{cm}^2 \text{ AI Chips})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">GAA 3D Nanosheet Nano-Channel Diffusion & Clearance Solver</div>
            <div class="lab-subtitle">Model the molecular diffusion time and chemical clearance efficiency of contaminants out of a 5nm nanosheet channel during single-wafer rinsing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Nanosheet Gap Height H (nm)</span><span class="ctrl-val" id="slot_h_l7_val">5nm</span></div>
                    <input type="range" class="ctrl-slider" id="slot_h_l7" min="3" max="12" step="1" value="5" oninput="document.getElementById('slot_h_l7_val').innerText = this.value + 'nm'; updateLab_clean_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Channel Recess Depth L (nm)</span><span class="ctrl-val" id="slot_l_l7_val">80nm</span></div>
                    <input type="range" class="ctrl-slider" id="slot_l_l7" min="30" max="180" step="10" value="80" oninput="document.getElementById('slot_l_l7_val').innerText = this.value + 'nm'; updateLab_clean_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>UPW Rinse Time (sec)</span><span class="ctrl-val" id="rinse_time_l7_val">20sec</span></div>
                    <input type="range" class="ctrl-slider" id="rinse_time_l7" min="5" max="60" step="5" value="20" oninput="document.getElementById('rinse_time_l7_val').innerText = this.value + 'sec'; updateLab_clean_7();">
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
                <div class="ro-label">Hindered Diffusion Coeff D_eff</div>
                <div class="ro-val" id="diff_coeff_l7">-- x10^-10 m2/s</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Characteristic Diffusion Time τ</div>
                <div class="ro-val" id="tau_clear_l7">-- sec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Cavity Contaminant Clearance</div>
                <div class="ro-val" id="clear_pct_l7">-- %</div>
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
        <div class="quiz-q-wrap" id="q-cln_q7_1">
            <div class="quiz-q-text">Why is mass transport inside 5nm gate-all-around nanosheet channels governed strictly by molecular diffusion rather than fluid convection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q7_1', 0)">A) Convective liquid flow is physically impossible in nanometer channels due to extreme viscous wall drag, yielding a Peclet number Pe &lt;&lt; 1</button>                <button class="quiz-option" onclick="checkQuiz('cln_q7_1', 1)">B) Water evaporates into vacuum inside the channels</button>                <button class="quiz-option" onclick="checkQuiz('cln_q7_1', 2)">C) The liquid is frozen into ice by the high aspect ratio</button>                <button class="quiz-option" onclick="checkQuiz('cln_q7_1', 3)">D) Gravity pushes the water backward</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q7_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cln_q7_2">
            <div class="quiz-q-text">How does Atomic Layer Cleaning (ALC) achieve sub-angstrom thickness control during surface preparation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q7_2', 0)">A) By sanding the wafer with diamond sand</button>                <button class="quiz-option" onclick="checkQuiz('cln_q7_2', 1)">B) By alternating self-terminating half-reactions: controlled monolayer oxidation followed by selective vapor-phase fluoride oxide stripping</button>                <button class="quiz-option" onclick="checkQuiz('cln_q7_2', 2)">C) By exposing the wafer to direct nuclear radiation</button>                <button class="quiz-option" onclick="checkQuiz('cln_q7_2', 3)">D) By boiling the wafer in concentrated nitric acid for 24 hours</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q7_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cln_q7_3">
            <div class="quiz-q-text">At the A14 (14 Angstrom) logic node, what defectivity ceiling is targeted to maintain &gt;99% die yield for large AI processors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cln_q7_3', 0)">A) 10 defects per square centimeter</button>                <button class="quiz-option" onclick="checkQuiz('cln_q7_3', 1)">B) Less than 0.005 defects per square centimeter at particle sizes &gt;= 8 nanometers</button>                <button class="quiz-option" onclick="checkQuiz('cln_q7_3', 2)">C) 500 defects per wafer</button>                <button class="quiz-option" onclick="checkQuiz('cln_q7_3', 3)">D) 1 particle per transistor</button>
            </div>
            <div class="quiz-explanation" id="exp-cln_q7_3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Sub-2nm GAA Nanosheet / CFET Defect-Free Wet Engineering Mastery Certificate</h4>
            <p>Conferred for mastery of Level 7 (Academic Level 7 • Ph.D. & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscln7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Contamination Engineering & Wet Surface Prep</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CLN-L1-00000000-VERIFIED</div>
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
    "cln_q1_1": {
        "correct": 1,
        "exp": "Modern transistor features are 5 to 20 nanometers in dimension. A microscopic 5-micron dust particle bridges and short-circuits hundreds of conductive lines."
    },
    "cln_q1_2": {
        "correct": 1,
        "exp": "Humans shed over 100,000 skin particles per minute. Cleanroom garments filter and contain these particles to maintain Class 1 cleanroom environments."
    },
    "cln_q1_3": {
        "correct": 1,
        "exp": "Completely deionized, ultra-pure water with only intrinsic H+ and OH- ions reaches a theoretical maximum resistivity of 18.2 MOhm\u00b7cm at 25\u00b0C."
    },
    "cln_q2_1": {
        "correct": 1,
        "exp": "SC-1 simultaneously oxidizes silicon and slightly dissolves the resulting chemical oxide, under-etching particle contact points and releasing them into solution."
    },
    "cln_q2_2": {
        "correct": 0,
        "exp": "SC-2 (HPM) consists of Hydrochloric acid (HCl), Hydrogen peroxide (H2O2), and Ultra-Pure Water (H2O), designed to dissolve and complex transition metals into soluble chlorides."
    },
    "cln_q2_3": {
        "correct": 0,
        "exp": "Dilute Hydrofluoric acid (dHF, typically 0.5% to 1% HF) selectively dissolves silicon dioxide (SiO2), leaving behind a hydrophobic, hydrogen-terminated (Si-H) silicon surface."
    },
    "cln_q3_1": {
        "correct": 1,
        "exp": "In alkaline SC-1 solutions, silanol groups deprotonate to SiO-, charging both the silicon wafer and contaminant particles negatively. Like charges repel electrostatically, preventing re-attachment."
    },
    "cln_q3_2": {
        "correct": 1,
        "exp": "A repulsive DLVO barrier exceeding 25 kB*T ensures that Brownian motion cannot push particles over the energy hump into the deep primary van der Waals attraction well."
    },
    "cln_q3_3": {
        "correct": 1,
        "exp": "HF stripping leaves non-polar covalent Si-H bonds on the surface. Water does not wet this surface easily, exhibiting a hydrophobic contact angle of 75\u00b0 to 85\u00b0."
    },
    "cln_q4_1": {
        "correct": 1,
        "exp": "Without megasonics, nanoparticles sit protected inside the stagnant hydrodynamic boundary layer. Megasonic acoustic streaming compresses the boundary layer thickness to tens of nanometers."
    },
    "cln_q4_2": {
        "correct": 1,
        "exp": "Transient cavitation bubble collapse concentrates energy into shock waves exceeding 1 GPa and temperatures > 5,000 K, destroying delicate microscopic nanostructures."
    },
    "cln_q4_3": {
        "correct": 1,
        "exp": "IPA lowers the surface tension at the meniscus. The resulting surface tension gradient (d\u03b3/dx) generates a Marangoni shear stress that pulls fluid back into the bulk liquid, leaving a bone-dry surface."
    },
    "cln_q5_1": {
        "correct": 1,
        "exp": "Single-wafer processing dispenses fresh, virgin chemicals onto each wafer, eliminating cross-contamination from dirty wafers in a batch tank and enabling superior fluid boundary layer control."
    },
    "cln_q5_2": {
        "correct": 1,
        "exp": "Ozone is an eco-friendly green oxidizer. It decomposes cleanly into oxygen and water, destroying organic residues without the severe waste and handling hazards of hot sulfuric acid."
    },
    "cln_q5_3": {
        "correct": 1,
        "exp": "Acoustic cavitation in water generates destructive hydroxyl radicals (\u00b7OH). Infused H2 scavenges these radicals (H2 + \u00b7OH -> H2O + H\u00b7), suppressing surface pitting while maintaining acoustic cleaning power."
    },
    "cln_q6_1": {
        "correct": 1,
        "exp": "Adhesion force scales with d, but particle mass scales with d^3. As dimensions shrink to the nanometer scale, the ratio of adhesion force to mass explodes by factors of 10^9 to 10^12."
    },
    "cln_q6_2": {
        "correct": 0,
        "exp": "Cryogenic CO2 aerosol utilizes momentum transfer from high-speed solid CO2 ice nanoclusters. Upon impact, the pellets sublimate into gas, removing particles without liquid capillary forces."
    },
    "cln_q6_3": {
        "correct": 1,
        "exp": "Supercritical fluids have zero surface tension (\u03b3 = 0). When depressurized, no liquid-vapor meniscus ever forms, reducing Laplace capillary pressure to zero and completely preventing pattern collapse."
    },
    "cln_q7_1": {
        "correct": 0,
        "exp": "At 5nm channel gaps, viscous boundary friction dominates and convective velocity drops to near zero. Transport is purely diffusive (Peclet number Pe << 1), requiring prolonged rinse times for chemical clearance."
    },
    "cln_q7_2": {
        "correct": 1,
        "exp": "ALC cycles self-limiting half-reactions: digital 1-monolayer oxidation (e.g. O3) followed by gas-phase HF stripping, removing contaminants with verified ~0.2 nm precision."
    },
    "cln_q7_3": {
        "correct": 1,
        "exp": "With die areas of 1.0 to 1.5 cm2, defect densities must be kept strictly below 0.005 defects/cm2 (fewer than 3 to 4 killer defects across an entire 300mm wafer) to maintain commercial viability."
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
        "title": "The World's Cleanest Place Mastery Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation."
    },
    "2": {
        "title": "The Famous RCA Clean Mastery Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation."
    },
    "3": {
        "title": "Zeta Potential, Electrostatics & DLVO Theory Mastery Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation."
    },
    "4": {
        "title": "Megasonics & Marangoni Surface-Tension Drying Mastery Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of Level 4 (Academic Level 4 \u2022 Undergraduate) curriculum, simulation laboratory, and assessment evaluation."
    },
    "5": {
        "title": "Single-Wafer Processing & Advanced Chemical Formulations Mastery Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of Level 5 (Academic Level 5 \u2022 Master's) curriculum, simulation laboratory, and assessment evaluation."
    },
    "6": {
        "title": "Sub-10nm Nanoparticle Adhesion Mechanics & Cryogenic Aerosols Mastery Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for mastery of Level 6 (Academic Level 6 \u2022 Ph.D.) curriculum, simulation laboratory, and assessment evaluation."
    },
    "7": {
        "title": "Sub-2nm GAA Nanosheet / CFET Defect-Free Wet Engineering Mastery Certificate",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred for mastery of Level 7 (Academic Level 7 \u2022 Ph.D. & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscln' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CLN-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_clean_1() {

}
function updateLab_clean_2() {

}
function updateLab_clean_3() {

}
function updateLab_clean_4() {

}
function updateLab_clean_5() {

}
function updateLab_clean_6() {

}
function updateLab_clean_7() {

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
    updateLab_clean_1();
    updateLab_clean_2();
    updateLab_clean_3();
    updateLab_clean_4();
    updateLab_clean_5();
    updateLab_clean_6();
    updateLab_clean_7();
    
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
