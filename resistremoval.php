<?php
// CFS Resist Removal
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Resist Removal | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Resist Removal: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The chemical physics, radical reactions, and atomic surface cleaning of post-lithography and post-etch resist removal: downstream microwave oxygen ashing, high-dose implant crust stripping, piranha (SPM) oxidation, solvent dissolution, low-damage radical stripping for porous low-k dielectrics, and sub-2nm GAA nanosheet selective cleaning.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/resistremoval.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Resist Removal | CFS Masterclasses">
    <meta property="og:description" content="The chemical physics, radical reactions, and atomic surface cleaning of post-lithography and post-etch resist removal: downstream microwave oxygen ashing, high-dose implant crust stripping, piranha (SPM) oxidation, solvent dissolution, low-damage radical stripping for porous low-k dielectrics, and sub-2nm GAA nanosheet selective cleaning.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/resistremoval.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/resistremoval.php" style="color: #76b900; font-weight: 700;">Resist Removal <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Downstream Oxygen Plasma Ashing to Crust Strip & Zero-Substrate Loss SPM Clean
    </div>
    <h1>Resist Removal</h1>
    <p>The chemical physics, radical reactions, and atomic surface cleaning of post-lithography and post-etch resist removal: downstream microwave oxygen ashing, high-dose implant crust stripping, piranha (SPM) oxidation, solvent dissolution, low-damage radical stripping for porous low-k dielectrics, and sub-2nm GAA nanosheet selective cleaning.</p>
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

<!-- LEVEL 1: PEELING OFF THE STENCIL -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Peeling Off the Stencil</div>
            <div class="level-subtitle">Discover how chipmakers wash away the photoresist stencil once its job is finished!</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Why Must the Stencil Go?</h3>
                <p>Remember our photoresist stencil? It protected certain parts of the silicon wafer while ions were implanted or plasma etched deep trenches. But once the trenches are carved and ions are delivered, the stencil is no longer needed!</p>
                <p>If any photoresist is left behind, it will burn, melt, and contaminate the wafer during high-temperature steps. It must be completely stripped away until not a single molecule remains!</p>
                <ul>
                    <li><strong>Temporary Protection:</strong> Resist is only a temporary shield during etching and doping.</li><li><strong>Zero Residue Requirement:</strong> Even one microscopic speck of leftover resist ruins a transistor.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Etch Complete} \xrightarrow{\text{Resist Removal}} \text{Pristine Silicon Pattern}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Oxygen Plasma: Vaporizing Plastic into Air</h3>
                <p>How do you remove plastic paint without scratching delicate nanometer-thin silicon? You turn it into gas! Fabs place wafers into an 'ashing' chamber filled with glowing oxygen plasma.</p>
                <p>Oxygen atoms react with the carbon chains in the photoresist, converting solid plastic into invisible carbon dioxide gas and water vapor that gets pumped harmlessly out into the exhaust!</p>
                <ul>
                    <li><strong>Plasma Ashing:</strong> Using oxygen gas and radio waves to burn resist into vapor.</li><li><strong>Exhaust Byproducts:</strong> Resist turns cleanly into carbon dioxide ($CO_2$) and steam ($H_2O$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Solid Resist [C, H, O]} + \text{Oxygen Radicals [O}^*\text{]} \longrightarrow \text{CO}_2\uparrow + \text{H}_2\text{O}\uparrow$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>The Chemical Bubble Bath</h3>
                <p>Sometimes, plasma ashing leaves behind stubborn crusty residues around the corners. To finish the job, the wafer takes a dip in ultra-clean chemical baths.</p>
                <p>Special acid blends dissolve every last impurity and rinse the wafer with ultra-pure water. When the wafer emerges and spins dry, the silicon sparkles under electron microscopes like freshly fallen snow!</p>
                <ul>
                    <li><strong>Wet Chemical Clean:</strong> Dissolving remaining mineral and metal residues.</li><li><strong>Ultra-Pure Water (UPW):</strong> Rinsing with water filtered to parts-per-trillion purity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Dry Ashing (99\%)} + \text{Wet Chemical Strip (1\%)} = 100\%\text{ Clean Surface}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Oxygen Plasma Ashing Rate & Time Calculator</div>
            <div class="lab-subtitle">Calculate how fast an oxygen plasma incinerates a layer of photoresist based on resist thickness and chamber temperature.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Initial Resist Thickness (nm)</span><span class="ctrl-val" id="thick_l1_val">800nm</span></div>
                    <input type="range" class="ctrl-slider" id="thick_l1" min="100" max="2000" step="50" value="800" oninput="document.getElementById('thick_l1_val').innerText = this.value + 'nm'; updateLab_resistremoval_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ashing Rate (nm/min)</span><span class="ctrl-val" id="ash_rate_l1_val">400nm/min</span></div>
                    <input type="range" class="ctrl-slider" id="ash_rate_l1" min="100" max="1000" step="25" value="400" oninput="document.getElementById('ash_rate_l1_val').innerText = this.value + 'nm/min'; updateLab_resistremoval_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Over-Ash Safety Margin (%)</span><span class="ctrl-val" id="overash_l1_val">20%</span></div>
                    <input type="range" class="ctrl-slider" id="overash_l1" min="5" max="50" step="5" value="20" oninput="document.getElementById('overash_l1_val').innerText = this.value + '%'; updateLab_resistremoval_1();">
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
                <div class="ro-label">Base Ash Time</div>
                <div class="ro-val" id="base_time_l1">-- sec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total Recipe Time (w/ Over-Ash)</div>
                <div class="ro-val" id="total_time_l1">-- sec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Estimated Gas Converted</div>
                <div class="ro-val" id="co2_gen_l1">-- %</div>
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
        <div class="quiz-q-wrap" id="q-rem_q1_1">
            <div class="quiz-q-text">Why is it mandatory to remove photoresist after etching or ion implantation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q1_1', 0)">A) To make the wafer heavier for transport</button>                <button class="quiz-option" onclick="checkQuiz('rem_q1_1', 1)">B) Because leftover organic resist will burn, decompose, and contaminate subsequent high-temperature manufacturing steps</button>                <button class="quiz-option" onclick="checkQuiz('rem_q1_1', 2)">C) To change the color of the silicon wafer from blue to green</button>                <button class="quiz-option" onclick="checkQuiz('rem_q1_1', 3)">D) Resist removal is optional and only done for aesthetic photography</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q1_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rem_q1_2">
            <div class="quiz-q-text">What gaseous byproducts are created when oxygen plasma ashes photoresist?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q1_2', 0)">A) Liquid iron and sulfur dioxide</button>                <button class="quiz-option" onclick="checkQuiz('rem_q1_2', 1)">B) Carbon dioxide (CO2) and water vapor (H2O)</button>                <button class="quiz-option" onclick="checkQuiz('rem_q1_2', 2)">C) Pure hydrogen gas and chlorine gas</button>                <button class="quiz-option" onclick="checkQuiz('rem_q1_2', 3)">D) Diamond crystals and neon</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q1_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rem_q1_3">
            <div class="quiz-q-text">What liquid is used to rinse wafers to ensure no chemical stains remain after wet stripping?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q1_3', 0)">A) Tap water from municipal pipes</button>                <button class="quiz-option" onclick="checkQuiz('rem_q1_3', 1)">B) Sea water with sodium chloride</button>                <button class="quiz-option" onclick="checkQuiz('rem_q1_3', 2)">C) Ultra-Pure Water (UPW) filtered down to parts-per-trillion cleanliness</button>                <button class="quiz-option" onclick="checkQuiz('rem_q1_3', 3)">D) Mineral oil</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q1_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Peeling Off the Stencil Mastery Certificate</h4>
            <p>Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrem1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: DOWNSTREAM PLASMA & THERMAL ASHING -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Downstream Plasma & Thermal Ashing</div>
            <div class="level-subtitle">Discover microwave plasma decoupling and thermal kinetics that strip polymers without ion damage.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Direct Plasma vs Downstream Plasma</h3>
                <p>In reactive ion etching (RIE), energetic positive ions bombard the wafer surface vertically. While great for cutting trenches, direct ion bombardment during resist stripping would bombard delicate gate oxides and punch holes in thin silicon fins!</p>
                <p>To prevent this, fabs invented 'Downstream Ashing'. The oxygen plasma is generated in a separate microwave cavity above the wafer. Electric grids filter out all charged ions, allowing only neutral, excited oxygen radicals ($O^*$) to drift gently down to the heated wafer.</p>
                <ul>
                    <li><strong>Microwave Plasma Source:</strong> 2.45 GHz electrodeless discharge generating massive radical flux.</li><li><strong>Charged Particle Filter:</strong> Electrostatic grids trapping energetic ions ($O_2^+, O^+$).</li><li><strong>Downstream Chamber:</strong> Zero ion bombardment, preserving ultra-thin gate dielectrics.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Phi_{\text{radical}} \gg \Phi_{\text{ion}} \approx 0 \quad (\text{Pure Chemical Gasification})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Thermal Activation of Radical Ashing</h3>
                <p>Oxygen radicals do not react instantly at room temperature. The chemical combustion of novolac or poly(hydroxystyrene) polymers requires thermal activation.</p>
                <p>The wafer chuck is heated to between 200°C and 280°C. At these temperatures, the reaction rate follows the classic Arrhenius equation, stripping resist at high speeds exceeding 2 to 5 microns per minute!</p>
                <ul>
                    <li><strong>Heated Platen:</strong> Chuck temperature held precisely between $200^\circ\text{C}$ and $280^\circ\text{C}$.</li><li><strong>Arrhenius Strip Rate:</strong> Ashing speed doubles for every 20°C to 30°C temperature increase.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{ash}} = R_0 \cdot \exp\left(-\frac{E_a}{k_B T}\right), \quad E_a \approx 0.45-0.55\,\text{eV}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Adding Forming Gas: Nitrous and Hydrogen Boosters</h3>
                <p>Pure oxygen plasma is fast, but adding small amounts of nitrogen ($N_2$) or forming gas ($H_2 / N_2$) produces a dramatic 3x to 5x boost in strip rate!</p>
                <p>Nitrogen atoms break down ozone and abstract hydrogen from the resist polymer chains, creating radical sites that oxygen attacks with ferocious speed. This chemistry also helps reduce metal oxides on exposed copper or tungsten pads.</p>
                <ul>
                    <li><strong>Nitrogen Doping ($O_2 / N_2$):</strong> Catalytic radical abstraction speeding up polymer chain scission.</li><li><strong>Reducing Ash ($H_2 / N_2$):</strong> Used on copper layers to prevent copper oxidation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{H-abstraction: } \text{R-H} + \text{N}^* \longrightarrow \text{R}^\bullet + \text{NH}, \quad \text{R}^\bullet + \text{O}_2 \longrightarrow \text{Rapid Unzipping}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Arrhenius Downstream Ashing Rate Solver</div>
            <div class="lab-subtitle">Explore how chuck temperature and activation energy govern the downstream oxygen radical ashing rate.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chuck Temperature (°C)</span><span class="ctrl-val" id="temp_l2_val">240°C</span></div>
                    <input type="range" class="ctrl-slider" id="temp_l2" min="150" max="320" step="10" value="240" oninput="document.getElementById('temp_l2_val').innerText = this.value + '°C'; updateLab_resistremoval_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Activation Energy Ea (eV)</span><span class="ctrl-val" id="ea_l2_val">0.5eV</span></div>
                    <input type="range" class="ctrl-slider" id="ea_l2" min="0.4" max="0.65" step="0.05" value="0.5" oninput="document.getElementById('ea_l2_val').innerText = this.value + 'eV'; updateLab_resistremoval_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Pre-Exponential Factor R0 (um/min)</span><span class="ctrl-val" id="r0_l2_val">3500um/min</span></div>
                    <input type="range" class="ctrl-slider" id="r0_l2" min="1000" max="8000" step="500" value="3500" oninput="document.getElementById('r0_l2_val').innerText = this.value + 'um/min'; updateLab_resistremoval_2();">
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
                <div class="ro-label">Chuck Temp (K)</div>
                <div class="ro-val" id="kelvin_l2">-- K</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Calculated Ash Rate</div>
                <div class="ro-val" id="rate_l2">-- um/min</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Time to Clear 1.0 um</div>
                <div class="ro-val" id="time_1um_l2">-- sec</div>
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
        <div class="quiz-q-wrap" id="q-rem_q2_1">
            <div class="quiz-q-text">Why is downstream plasma preferred over direct RF reactive ion plasma for resist stripping?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q2_1', 0)">A) Downstream plasma is cheaper because it requires no vacuum pumps</button>                <button class="quiz-option" onclick="checkQuiz('rem_q2_1', 1)">B) Downstream systems filter out high-energy ions, preventing physical bombardment damage to ultra-thin gate oxides</button>                <button class="quiz-option" onclick="checkQuiz('rem_q2_1', 2)">C) Downstream plasma freezes the wafer to prevent melting</button>                <button class="quiz-option" onclick="checkQuiz('rem_q2_1', 3)">D) Direct plasma is incapable of creating oxygen gas</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q2_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rem_q2_2">
            <div class="quiz-q-text">What mathematical relationship describes how resist ashing rate increases with chuck temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q2_2', 0)">A) Ohm's Law</button>                <button class="quiz-option" onclick="checkQuiz('rem_q2_2', 1)">B) Arrhenius Equation</button>                <button class="quiz-option" onclick="checkQuiz('rem_q2_2', 2)">C) Hooke's Law of Elasticity</button>                <button class="quiz-option" onclick="checkQuiz('rem_q2_2', 3)">D) Kepler's Second Law</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q2_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rem_q2_3">
            <div class="quiz-q-text">Why is a forming gas mixture (H2 / N2) used when stripping resist over copper interconnects?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q2_3', 0)">A) To color the copper bright yellow</button>                <button class="quiz-option" onclick="checkQuiz('rem_q2_3', 1)">B) To avoid oxidizing copper metal into resistive copper oxide (CuO/Cu2O)</button>                <button class="quiz-option" onclick="checkQuiz('rem_q2_3', 2)">C) To etch copper into gaseous copper hydride</button>                <button class="quiz-option" onclick="checkQuiz('rem_q2_3', 3)">D) To freeze the copper into a superconductor</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q2_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Downstream Plasma & Thermal Ashing Mastery Certificate</h4>
            <p>Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrem2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: WET CHEMICAL STRIPPERS & PIRANHA (SPM) -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Wet Chemical Strippers & Piranha (SPM)</div>
            <div class="level-subtitle">Master the aggressive sulfuric acid-peroxide oxidation chemistry and organic solvent mechanics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Classic Piranha Clean: Sulfuric-Peroxide Mixture (SPM)</h3>
                <p>When dry plasma ashing cannot completely remove heavily crosslinked resist or organometallic residues, the industry deploys the most ferocious wet chemical bath known: SPM (Sulfuric acid - Hydrogen Peroxide Mixture), famously nicknamed 'Piranha'.</p>
                <p>Mixing concentrated sulfuric acid ($96\%\, H_2SO_4$) with hydrogen peroxide ($30\%\, H_2O_2$) in ratios between 3:1 and 5:1 triggers an intense exothermic self-heating reaction reaching over 120°C to 140°C, producing active Caro's acid ($H_2SO_5$).</p>
                <ul>
                    <li><strong>Exothermic Heat:</strong> Spontaneous temperature rise to $> 130^\circ\text{C}$ upon mixing.</li><li><strong>Peroxymonosulfuric Acid (Caro's Acid):</strong> $H_2SO_4 + H_2O_2 \rightleftharpoons H_2SO_5 + H_2O$.</li><li><strong>Dehydration & Oxidation:</strong> Sulfuric acid dehydrates polymers to elemental carbon; Caro's acid oxidizes carbon into $CO_2$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{C}_n\text{H}_{2m}\text{O}_p + n\,\text{H}_2\text{SO}_5 \longrightarrow n\,\text{CO}_2\uparrow + m\,\text{H}_2\text{O} + n\,\text{H}_2\text{SO}_4$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Solvent Strippers & Polar Aprotic Solvents</h3>
                <p>Piranha is incompatible with exposed metals like aluminum or sensitive metal gates because it furiously corrodes them. In metallization steps, fabs employ organic solvent strippers.</p>
                <p>Solvents such as NMP (N-Methyl-2-pyrrolidone) or modern environmentally benign formulations (DMSO, DMAC, and alkanolamines) dissolve uncrosslinked resist by polymer swelling and solvation without etching metals.</p>
                <ul>
                    <li><strong>Polymer Swelling & Solvation:</strong> Solvent molecules diffuse between polymer chains, untangling and dissolving them.</li><li><strong>Metal Compatibility:</strong> Zero etch rate on aluminum, copper, cobalt, and dielectric layers.</li><li><strong>Alkanolamine Additives:</strong> Neutralize acidic residues and prevent metal galvanic corrosion.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta G_{\text{mix}} = \Delta H_{\text{mix}} - T \Delta S_{\text{mix}} < 0 \quad (\text{Spontaneous Dissolution})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Rinsing Dynamics & Prevention of Resist Precipitation</h3>
                <p>A critical failure mode in wet solvent stripping is 'precipitation': when a solvent-laden wafer is suddenly plunged into cold water, the organic resist solute suddenly crashes out of solution and deposits as sticky micro-droplets across the wafer!</p>
                <p>To prevent precipitation, fabs insert an intermediate 'solvent rinse' step using Isopropyl Alcohol (IPA). IPA is miscible with both the heavy organic solvent and water, guaranteeing a smooth, residue-free transition before the final UPW rinse.</p>
                <ul>
                    <li><strong>Intermediate IPA Rinse:</strong> Bridges chemical polarity gap between stripper and water.</li><li><strong>Quick Dump Rinse (QDR):</strong> Rapid water tank dumping preventing boundary layer stagnation.</li><li><strong>Surface Tension Marangoni Dry:</strong> Eliminates water mark formation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Stripper Bath} \longrightarrow \text{IPA Intermediate} \longrightarrow \text{UPW Quick Dump Rinse} \longrightarrow \text{Marangoni Dry}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">SPM Piranha Caro's Acid Equilibrium Simulator</div>
            <div class="lab-subtitle">Simulate the exothermic temperature spike and Caro's acid ($H_2SO_5$) equilibrium concentration during SPM mixing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>H2SO4 : H2O2 Volume Ratio</span><span class="ctrl-val" id="ratio_l3_val">4:1</span></div>
                    <input type="range" class="ctrl-slider" id="ratio_l3" min="2" max="7" step="1" value="4" oninput="document.getElementById('ratio_l3_val').innerText = this.value + ':1'; updateLab_resistremoval_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Starting H2O2 Concentration (%)</span><span class="ctrl-val" id="h2o2_conc_l3_val">30%</span></div>
                    <input type="range" class="ctrl-slider" id="h2o2_conc_l3" min="25" max="35" step="1" value="30" oninput="document.getElementById('h2o2_conc_l3_val').innerText = this.value + '%'; updateLab_resistremoval_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Initial Chemical Temp (°C)</span><span class="ctrl-val" id="init_temp_l3_val">25°C</span></div>
                    <input type="range" class="ctrl-slider" id="init_temp_l3" min="20" max="60" step="5" value="25" oninput="document.getElementById('init_temp_l3_val').innerText = this.value + '°C'; updateLab_resistremoval_3();">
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
                <div class="ro-label">Exothermic Peak Temperature</div>
                <div class="ro-val" id="peak_temp_l3">-- °C</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Active H2SO5 Yield</div>
                <div class="ro-val" id="caro_conc_l3">-- wt%</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Oxidative Strip Potential</div>
                <div class="ro-val" id="strip_pot_l3">-- V vs SHE</div>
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
        <div class="quiz-q-wrap" id="q-rem_q3_1">
            <div class="quiz-q-text">What is the primary chemical oxidant formed when mixing sulfuric acid with hydrogen peroxide in an SPM bath?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q3_1', 0)">A) Hydrochloric acid (HCl)</button>                <button class="quiz-option" onclick="checkQuiz('rem_q3_1', 1)">B) Peroxymonosulfuric acid (Caro's acid, H2SO5)</button>                <button class="quiz-option" onclick="checkQuiz('rem_q3_1', 2)">C) Liquid nitrogen</button>                <button class="quiz-option" onclick="checkQuiz('rem_q3_1', 3)">D) Sulfur hexafluoride (SF6)</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q3_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rem_q3_2">
            <div class="quiz-q-text">Why is SPM (Piranha) unsuitable for stripping photoresist after metal interconnect deposition?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q3_2', 0)">A) It makes the cleanroom too humid</button>                <button class="quiz-option" onclick="checkQuiz('rem_q3_2', 1)">B) Its aggressive acidic oxidizing potential aggressively corrodes and dissolves aluminum and copper metal</button>                <button class="quiz-option" onclick="checkQuiz('rem_q3_2', 2)">C) It causes the wafer to stick permanently to the robot arm</button>                <button class="quiz-option" onclick="checkQuiz('rem_q3_2', 3)">D) It turns silicon into glass instantly</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q3_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rem_q3_3">
            <div class="quiz-q-text">Why is an intermediate Isopropyl Alcohol (IPA) rinse step used between organic solvent stripping and water rinsing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q3_3', 0)">A) To make the wafer smell like fruit</button>                <button class="quiz-option" onclick="checkQuiz('rem_q3_3', 1)">B) To bridge chemical miscibility and prevent dissolved resist from precipitating back onto the wafer surface</button>                <button class="quiz-option" onclick="checkQuiz('rem_q3_3', 2)">C) To melt the silicon crystal slightly</button>                <button class="quiz-option" onclick="checkQuiz('rem_q3_3', 3)">D) To etch titanium nitride hardmasks</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q3_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Wet Chemical Strippers & Piranha (SPM) Mastery Certificate</h4>
            <p>Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrem3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: HIGH-DOSE IMPLANT CRUST & FLUORINATED ASHING -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">High-Dose Implant Crust & Fluorinated Ashing</div>
            <div class="level-subtitle">Defeat carbonized crust caps, prevent resist popping explosions, and master fluorinated radical catalysis.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The Hardened Crust: Carbonization under High-Dose Implantation</h3>
                <p>During high-dose source/drain or halo implantation ($D &gt; 10^{15}\,\text{ions/cm}^2$), the ion beam bombards the photoresist with immense kinetic energy. This breaks polymer C-H bonds, releases volatile hydrogen, and crosslinks the top 50 to 100 nm into an amorphous, graphitized, diamond-like carbon crust!</p>
                <p>Underneath this impermeable crust lies uncrosslinked, solvent-rich soft resist. This bilayer structure is one of the most hazardous configurations in semiconductor manufacturing.</p>
                <ul>
                    <li><strong>Graphitized Skin:</strong> Crosslinked polycyclic aromatic carbon crust with high tensile strength.</li><li><strong>Pore-Free Barrier:</strong> Completely impervious to standard oxygen radical penetration.</li><li><strong>Trapped Solvents:</strong> Volatile casting solvents trapped beneath the hermetic crust.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Resist Surface} \xrightarrow{\text{High Dose } \text{As}^+, \text{P}^+, \text{B}^+} \text{Aromatic Graphitized Crust} \quad (E_{\text{modulus}} > 10\,\text{GPa})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>The 'Resist Popping' Catastrophe</h3>
                <p>If a fab places a crust-capped wafer into a conventional high-temperature asher at 250°C, the trapped volatile solvents underneath rapidly boil, creating internal vapor pressures exceeding tens of atmospheres!</p>
                <p>When the pressure exceeds the mechanical fracture strength of the crust, the resist violently explodes in a phenomenon known as 'resist popping'. Thousands of microscopic carbon and dopant shards blast across the wafer, causing catastrophic, unrecoverable defectivity.</p>
                <ul>
                    <li><strong>Popping Mechanism:</strong> $P_{\text{vapor}} &gt; \sigma_{\text{crust}}$, explosive rupture at $T \ge 180^\circ\text{C}$.</li><li><strong>Particle Shower:</strong> Insoluble carbonaceous flakes weld permanently to the silicon surface.</li><li><strong>Two-Step Ash Solution:</strong> Low-temperature crust removal ($T \le 130^\circ\text{C}$) before bulk high-temperature stripping.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{internal}} = \frac{n R T}{V} \gg \sigma_{\text{tensile}} \implies \text{Explosive Delamination}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Fluorine-Assisted Ashing: The O2 / CF4 Catalytic Engine</h3>
                <p>To break through the inert graphitized crust at low temperatures without popping, engineers introduce a small concentration of fluorine gas (typically 2% to 5% $CF_4$ or $NF_3$) into the oxygen plasma.</p>
                <p>Fluorine radicals rapidly abstract hydrogen and break refractory C=C and C-C aromatic bonds, creating radical active sites that oxygen radicals can combust even at room temperature. The ashing rate increases by over 1,000%!</p>
                <ul>
                    <li><strong>Bond Cleavage:</strong> $F^*$ breaks aromatic carbon rings that resist pure $O^*$.</li><li><strong>Oxide Loss Trade-Off:</strong> Excessive fluorine attacks underlying $SiO_2$ and $Si_3N_4$; fluorine ratio must be throttled to $&lt; 3\%$.</li><li><strong>Low-Temperature Crust Breakout:</strong> Crust removed cleanly below $120^\circ\text{C}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{C}=\text{C} + 2\,\text{F}^* \longrightarrow -\text{CF}-\text{CF}- \xrightarrow{\text{O}^*} \text{COF}_2\uparrow + \text{CO}_2\uparrow$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Two-Step Ashing Temperature & Popping Threshold Simulator</div>
            <div class="lab-subtitle">Optimize two-step ashing parameters to break the implant crust at safe temperatures before accelerating bulk strip.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Implant Dose (x10^15 ions/cm2)</span><span class="ctrl-val" id="dose_l4_val">3.0ions/cm2</span></div>
                    <input type="range" class="ctrl-slider" id="dose_l4" min="0.5" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('dose_l4_val').innerText = this.value + 'ions/cm2'; updateLab_resistremoval_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Step 1 CF4 Gas Fraction (%)</span><span class="ctrl-val" id="cf4_frac_l4_val">2.5%</span></div>
                    <input type="range" class="ctrl-slider" id="cf4_frac_l4" min="0.5" max="8.0" step="0.5" value="2.5" oninput="document.getElementById('cf4_frac_l4_val').innerText = this.value + '%'; updateLab_resistremoval_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Step 1 Chuck Temp (°C)</span><span class="ctrl-val" id="t_step1_l4_val">120°C</span></div>
                    <input type="range" class="ctrl-slider" id="t_step1_l4" min="90" max="200" step="5" value="120" oninput="document.getElementById('t_step1_l4_val').innerText = this.value + '°C'; updateLab_resistremoval_4();">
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
                <div class="ro-label">Resist Popping Risk</div>
                <div class="ro-val" id="pop_risk_l4">--</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Crust Ashing Rate</div>
                <div class="ro-val" id="crust_rate_l4">-- nm/min</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Substrate Oxide Etch Loss</div>
                <div class="ro-val" id="ox_loss_l4">-- nm</div>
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
        <div class="quiz-q-wrap" id="q-rem_q4_1">
            <div class="quiz-q-text">What physical change occurs in photoresist during high-dose ion implantation (&gt;10^15 ions/cm2)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q4_1', 0)">A) The resist turns into a liquid that runs off the wafer edges</button>                <button class="quiz-option" onclick="checkQuiz('rem_q4_1', 1)">B) Ion kinetic energy knocks out hydrogen, crosslinking the surface into a dense, graphitized carbon crust</button>                <button class="quiz-option" onclick="checkQuiz('rem_q4_1', 2)">C) The resist turns completely transparent and disappears</button>                <button class="quiz-option" onclick="checkQuiz('rem_q4_1', 3)">D) The resist crystallizes into superconducting graphene sheets</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q4_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rem_q4_2">
            <div class="quiz-q-text">What causes the destructive phenomenon called 'resist popping' during wafer heating?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q4_2', 0)">A) Static electricity sparks between the robot fingers</button>                <button class="quiz-option" onclick="checkQuiz('rem_q4_2', 1)">B) Internal vapor pressure from trapped boiling solvents rupturing the hardened surface crust explosively</button>                <button class="quiz-option" onclick="checkQuiz('rem_q4_2', 2)">C) Oxygen gas imploding the vacuum chamber walls</button>                <button class="quiz-option" onclick="checkQuiz('rem_q4_2', 3)">D) The silicon wafer cracking in half from cold temperatures</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q4_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rem_q4_3">
            <div class="quiz-q-text">Why is a small percentage of CF4 added to the oxygen plasma during Step 1 crust removal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q4_3', 0)">A) To suppress UV emission from the microwave downstream discharge</button>                <button class="quiz-option" onclick="checkQuiz('rem_q4_3', 1)">B) Fluorine radicals rapidly break refractory aromatic C-C and C=C bonds, accelerating crust ashing at safe low temperatures</button>                <button class="quiz-option" onclick="checkQuiz('rem_q4_3', 2)">C) CF4 forms an in-situ fluoropolymer capping layer on top of the crust</button>                <button class="quiz-option" onclick="checkQuiz('rem_q4_3', 3)">D) To selectively etch underlying dielectric oxides prior to resist removal</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q4_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: High-Dose Implant Crust & Fluorinated Ashing Mastery Certificate</h4>
            <p>Conferred for mastery of Level 4 (Academic Level 4 • Undergraduate) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrem4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: POST-ETCH POLYMER CLEANING & SUBSTRATE LOSS SELECTIVITY -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Post-Etch Polymer Cleaning & Substrate Loss Selectivity</div>
            <div class="level-subtitle">Neutralize halogenated organometallic sidewall passivation and achieve atomic-scale substrate selectivity.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Post-Etch Sidewall Polymers (Veils and Fences)</h3>
                <p>In anisotropic plasma etching, halogenated sidewall passivation films ($Si_x O_y Cl_z$ or fluorocarbon polymers containing etched substrate metals like Ti, Ta, or Al) are intentionally deposited to protect feature profiles. Once etching is complete, these tough polymers must be removed.</p>
                <p>Standard oxygen ashing incinerates organic polymers, but converts organometallic sidewall films into insoluble metallic oxide 'veils' or 'rabbit ears' standing like rigid fences along trench perimeters!</p>
                <ul>
                    <li><strong>Veils and Fences:</strong> Un-etched metal-oxide sidewalls remaining after organic ashing.</li><li><strong>Complex Chemistry:</strong> Organometallic complexes ($M-C-O-F-Cl$) insoluble in pure water or standard solvents.</li><li><strong>Residue Removal Strategies:</strong> Combining reductive ash with specialty chelation wet cleans.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sidewall: } \text{Ti}_x\text{Cl}_y(\text{Polymer})_z \xrightarrow{\text{Direct } \text{O}_2 \text{ Ash}} \text{TiO}_2 \text{ Fence (Insoluble)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Specialty Wet Cleaners: Chelation & Fluoride Formulations</h3>
                <p>To dissolve tough organometallic veils without etching delicate underlying oxides or silicon, fabs deploy engineered aqueous chemistries containing chelating agents and ultra-dilute fluoride ions.</p>
                <p>Chelating ligands (e.g. EDTA, citric acid, or amine complexes) bind tightly to metal ions, while buffered dilute hydrofluoric acid ($dHF$, $0.05\%$) or ammonium fluoride ($NH_4F$) performs controlled undercutting of the interfacial silicate layer.</p>
                <ul>
                    <li><strong>Chelation Mechanism:</strong> Multidentate organic ligands enclosing transition metal cations.</li><li><strong>Controlled Oxide Lift-Off:</strong> Ultra-slow etching of native oxide ($&lt; 0.1\,\text{nm/min}$) lifting residues without dimension loss.</li><li><strong>Corrosion Inhibitors:</strong> Benzotriazole (BTA) protecting copper lines from galvanic pitting.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{M}^{n+} + \text{EDTA}^{4-} \rightleftharpoons [\text{M}(\text{EDTA})]^{n-4}, \quad K_{\text{stab}} > 10^{18}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>The Zero-Substrate-Loss Mandate in Logic</h3>
                <p>In sub-7nm FinFET and GAA logic, silicon fins are only 6 nm wide, and gate oxide layers are less than 1.5 nm thick. Any etching of silicon or gate dielectric during resist removal is fatal to device performance and threshold voltage matching.</p>
                <p>The industry enforces a strict 'Zero-Substrate-Loss' rule: silicon loss must be $&lt; 0.05\,\text{nm}$ (fraction of an atomic monolayer) and oxide loss $&lt; 0.1\,\text{nm}$ per stripping cycle across hundreds of fabrication layers.</p>
                <ul>
                    <li><strong>Monolayer Selectivity:</strong> Selectivity of resist : silicon $&gt; 10,000:1$.</li><li><strong>Radical Energy Decoupling:</strong> Keeping ion energies below the atomic displacement threshold ($E_{\text{ion}} &lt; 10\,\text{eV}$).</li><li><strong>Neutral Beam / Hot Chemical Stripping:</strong> Complete replacement of energetic ions with thermally directed neutral species.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Substrate Loss Budget: } \Delta t_{\text{Si}} \le 0.05\,\text{nm/cycle}, \quad \Delta t_{\text{SiO}_2} \le 0.10\,\text{nm/cycle}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Post-Etch Sidewall Veil Dissolution & Oxide Loss Solver</div>
            <div class="lab-subtitle">Calculate veil dissolution time and verify substrate oxide loss against the sub-1-angstrom roadmap budget.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sidewall Veil Thickness (nm)</span><span class="ctrl-val" id="veil_thick_l5_val">5nm</span></div>
                    <input type="range" class="ctrl-slider" id="veil_thick_l5" min="1" max="15" step="1" value="5" oninput="document.getElementById('veil_thick_l5_val').innerText = this.value + 'nm'; updateLab_resistremoval_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dilute Fluoride Conc (wt%)</span><span class="ctrl-val" id="hf_conc_l5_val">0.05wt%</span></div>
                    <input type="range" class="ctrl-slider" id="hf_conc_l5" min="0.01" max="0.2" step="0.01" value="0.05" oninput="document.getElementById('hf_conc_l5_val').innerText = this.value + 'wt%'; updateLab_resistremoval_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bath pH Value</span><span class="ctrl-val" id="chelate_ph_l5_val">7.5pH</span></div>
                    <input type="range" class="ctrl-slider" id="chelate_ph_l5" min="3.0" max="10.0" step="0.5" value="7.5" oninput="document.getElementById('chelate_ph_l5_val').innerText = this.value + 'pH'; updateLab_resistremoval_5();">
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
                <div class="ro-label">Veil Clear Time</div>
                <div class="ro-val" id="veil_clear_l5">-- sec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total Oxide Loss</div>
                <div class="ro-val" id="ox_etched_l5">-- nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Zero-Loss Spec (<0.10 nm)</div>
                <div class="ro-val" id="spec_status_l5">--</div>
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
        <div class="quiz-q-wrap" id="q-rem_q5_1">
            <div class="quiz-q-text">What happens if a post-metal-etch wafer with chlorinated titanium sidewall polymer is processed directly in an oxygen asher?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q5_1', 0)">A) The wafer instantly vaporizes</button>                <button class="quiz-option" onclick="checkQuiz('rem_q5_1', 1)">B) The titanium polymer oxidizes into rigid, insoluble TiO2 sidewall veils ('rabbit ears') that cannot be removed</button>                <button class="quiz-option" onclick="checkQuiz('rem_q5_1', 2)">C) The titanium transforms into pure metallic gold</button>                <button class="quiz-option" onclick="checkQuiz('rem_q5_1', 3)">D) The trench widens by 50 nanometers</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q5_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rem_q5_2">
            <div class="quiz-q-text">How do chelating agents in advanced wet strip chemistries assist in residue removal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q5_2', 0)">A) They freeze the liquid into crystal needles</button>                <button class="quiz-option" onclick="checkQuiz('rem_q5_2', 1)">B) They form multiple coordinate bonds to metal ions, solubilizing them in aqueous solutions without redeposition</button>                <button class="quiz-option" onclick="checkQuiz('rem_q5_2', 2)">C) They etch silicon crystal along (111) planes</button>                <button class="quiz-option" onclick="checkQuiz('rem_q5_2', 3)">D) They generate high-energy gamma radiation</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q5_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rem_q5_3">
            <div class="quiz-q-text">In sub-7nm logic nodes, what is the allowable silicon substrate loss budget per resist strip clean cycle?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q5_3', 0)">A) 10 to 20 nanometers</button>                <button class="quiz-option" onclick="checkQuiz('rem_q5_3', 1)">B) 1 to 2 nanometers</button>                <button class="quiz-option" onclick="checkQuiz('rem_q5_3', 2)">C) Strictly less than 0.05 nanometers (less than half an atomic monolayer)</button>                <button class="quiz-option" onclick="checkQuiz('rem_q5_3', 3)">D) 500 picometers per minute of etching</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q5_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Post-Etch Polymer Cleaning & Substrate Loss Selectivity Mastery Certificate</h4>
            <p>Conferred for mastery of Level 5 (Academic Level 5 • Master's) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrem5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: LOW-DAMAGE RADICAL ASHING & POROUS LOW-K CARBON DEPLETION -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Ph.D.</div>
            <div class="level-title">Low-Damage Radical Ashing & Porous Low-k Carbon Depletion</div>
            <div class="level-subtitle">Protect fragile organosilicate glass ($k < 2.5$), eliminate VUV damage, and engineer silylation self-healing.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Porous Low-k (SiCOH) Dilemma</h3>
                <p>In modern copper back-end-of-line (BEOL) interconnects, dielectric capacitance must be minimized using porous organosilicate glass (SiCOH, $k \le 2.4$). Porosity is created by incorporating methyl groups ($-CH_3$) into the $SiO_2$ glass matrix, opening sub-nanometer vacuum pores.</p>
                <p>When oxygen plasma is used to strip resist above low-k trenches, oxygen radicals and Vacuum Ultraviolet (VUV, $\lambda &lt; 160\,\text{nm}$) photons penetrate deeply into the open pore network, severing Si-$CH_3$ bonds and replacing them with hydrophilic silanol (Si-OH) groups!</p>
                <ul>
                    <li><strong>Carbon Depletion:</strong> Stripping methyl groups creates hydrophilic porous silica.</li><li><strong>Moisture Absorption:</strong> Silanol groups absorb ambient moisture ($H_2O$, $k \approx 80$), sending the effective dielectric constant soaring from $k=2.2$ to $&gt; 4.0$!</li><li><strong>RC Delay Explosion:</strong> Catastrophic interconnect signal delay and dielectric breakdown.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\equiv\!\text{Si}-\text{CH}_3 + \text{O}^* \xrightarrow{h\nu\,(\text{VUV})} \equiv\!\text{Si}-\text{OH} + \text{CO}_2\uparrow, \quad k_{\text{effective}} \uparrow \text{ from } 2.2 \to 4.2$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Pure Reducing & Gas-Phase Radical Decoupling</h3>
                <p>To prevent carbon depletion in porous low-k, oxygen-based ashing is completely banned in advanced BEOL. Instead, fabs deploy downstream hydrogen/helium ($H_2 / He$) or nitrogen/hydrogen ($N_2 / H_2$) reducing radical plasmas.</p>
                <p>Carefully tuned hydrogen radicals abstract carbon from the organic resist without abstracting methyl groups anchored in the low-k matrix. VUV radiation is quenched by utilizing remote toroidal microwave plasma sources with zero line-of-sight optical paths to the wafer.</p>
                <ul>
                    <li><strong>Toroidal Remote Source:</strong> Baffled quartz gas tubes blocking 100% of line-of-sight VUV photons.</li><li><strong>H-Radical Selectivity:</strong> High reaction rate with resist polymers; near-zero reactivity with $Si-CH_3$ bonds at $T \le 180^\circ\text{C}$.</li><li><strong>CO2 Radical Gasification:</strong> Alternating $CO_2$ neutral beam pulses for cryogenic surface-limited strip.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Phi_{\text{VUV}} = 0 \quad (\text{Non-line-of-sight Baffle}), \quad \text{Selectivity}(\text{Resist} : \text{Si-CH}_3) > 1,000 : 1$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Post-Ash Chemical Silylation & k-Value Repair</h3>
                <p>Even with optimal radical stripping, slight carbon depletion at trench surfaces is inevitable. Fabs developed an ingenious chemical 'repair' process: vapor-phase Silylation.</p>
                <p>The wafer is exposed to organosilane vapors such as TMDS (1,1,3,3-Tetramethyldisilazane) or HMDS. The silane molecules react with surface silanol (Si-OH) defects, grafting hydrophobic trimethylsilyl groups back onto the damaged pore surfaces and restoring the original $k=2.2$ dielectric performance!</p>
                <ul>
                    <li><strong>Silanol Passivation:</strong> $\equiv\!Si-OH + R_3-Si-NH-R' \to \equiv\!Si-O-Si-R_3 + R'-NH_2\uparrow$.</li><li><strong>Hydrophobic Recovery:</strong> Water contact angle restored from $&lt; 20^\circ$ (hydrophilic) to $&gt; 90^\circ$ (hydrophobic).</li><li><strong>k-Value Restoration:</strong> Complete elimination of moisture traps, guaranteeing multi-GHz RC timing.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\equiv\!\text{Si}-\text{OH} + (\text{CH}_3)_3\text{Si}-\text{NHSi}(\text{CH}_3)_3 \longrightarrow \equiv\!\text{Si}-\text{O}-\text{Si}(\text{CH}_3)_3 + \text{Byproducts}\uparrow$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Low-k Dielectric Carbon Depletion & Silylation Repair Simulator</div>
            <div class="lab-subtitle">Model carbon extraction depth during ashing, subsequent moisture absorption, and dielectric constant recovery through vapor silylation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Plasma Radical Chemistry</span><span class="ctrl-val" id="rad_type_l6_val">21:O2, 2:H2/He, 3:Toroidal H*</span></div>
                    <input type="range" class="ctrl-slider" id="rad_type_l6" min="1" max="3" step="1" value="2" oninput="document.getElementById('rad_type_l6_val').innerText = this.value + '1:O2, 2:H2/He, 3:Toroidal H*'; updateLab_resistremoval_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Low-k Film Porosity (%)</span><span class="ctrl-val" id="porosity_l6_val">25%</span></div>
                    <input type="range" class="ctrl-slider" id="porosity_l6" min="15" max="40" step="5" value="25" oninput="document.getElementById('porosity_l6_val').innerText = this.value + '%'; updateLab_resistremoval_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Vapor Silylation Repair Dose (%)</span><span class="ctrl-val" id="silylation_l6_val">80%</span></div>
                    <input type="range" class="ctrl-slider" id="silylation_l6" min="0" max="100" step="10" value="80" oninput="document.getElementById('silylation_l6_val').innerText = this.value + '%'; updateLab_resistremoval_6();">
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
                <div class="ro-label">k-Value (Post-Ash + Ambient)</div>
                <div class="ro-val" id="k_as_stripped_l6">--</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Carbon Depletion Depth</div>
                <div class="ro-val" id="dmg_depth_l6">-- nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Final k-Value (Post-Repair)</div>
                <div class="ro-val" id="k_final_l6">--</div>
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
        <div class="quiz-q-wrap" id="q-rem_q6_1">
            <div class="quiz-q-text">Why is conventional oxygen plasma ashing destructive to porous low-k (SiCOH) interlayer dielectrics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q6_1', 0)">A) It causes the dielectric to melt into liquid silicon</button>                <button class="quiz-option" onclick="checkQuiz('rem_q6_1', 1)">B) Oxygen radicals and VUV photons strip hydrophobic methyl (-CH3) groups, replacing them with hydrophilic silanols (-OH) that absorb moisture and skyrocket the k-value</button>                <button class="quiz-option" onclick="checkQuiz('rem_q6_1', 2)">C) Oxygen plasma turns the dielectric into metallic copper</button>                <button class="quiz-option" onclick="checkQuiz('rem_q6_1', 3)">D) It causes the wafer to become magnetic</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q6_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rem_q6_2">
            <div class="quiz-q-text">How does remote toroidal plasma prevent carbon depletion in low-k dielectrics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q6_2', 0)">A) By freezing the gas into liquid drops</button>                <button class="quiz-option" onclick="checkQuiz('rem_q6_2', 1)">B) By placing physical baffles in the radical flow path that block line-of-sight Vacuum Ultraviolet (VUV) photons from reaching the wafer</button>                <button class="quiz-option" onclick="checkQuiz('rem_q6_2', 2)">C) By using radioactive isotopes</button>                <button class="quiz-option" onclick="checkQuiz('rem_q6_2', 3)">D) By replacing plasma with boiling water</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q6_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rem_q6_3">
            <div class="quiz-q-text">What is the primary function of post-ash chemical silylation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q6_3', 0)">A) To polish the copper interconnects flat</button>                <button class="quiz-option" onclick="checkQuiz('rem_q6_3', 1)">B) To chemically react with damage-induced silanol (Si-OH) groups, grafting hydrophobic organosilane groups back onto the low-k surface to restore the original low k-value</button>                <button class="quiz-option" onclick="checkQuiz('rem_q6_3', 2)">C) To etch deep contact vias</button>                <button class="quiz-option" onclick="checkQuiz('rem_q6_3', 3)">D) To deposit sacrificial photoresist</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q6_3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Low-Damage Radical Ashing & Porous Low-k Carbon Depletion Mastery Certificate</h4>
            <p>Conferred for mastery of Level 6 (Academic Level 6 • Ph.D.) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrem6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: SUB-2NM GAA NANOSHEET INNER SPACERS & SACRIFICIAL CAVITY CLEANS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Ph.D. & Technical Fellow</div>
            <div class="level-title">Sub-2nm GAA Nanosheet Inner Spacers & Sacrificial Cavity Cleans</div>
            <div class="level-subtitle">Direct atomic-level radical transport into 5nm nanosheet cavities with zero silicon loss.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>The Nanosheet Cavity Challenge: Transport in 5nm Nano-Slots</h3>
                <p>In gate-all-around (GAA) nanosheet and CFET architectures, vertically stacked silicon nanosheets are separated by vertical gaps of only 5 to 7 nanometers with lateral aspect ratios exceeding 15:1. After patterning the dummy poly gate and inner spacer cavities, photoresist and organic planarization layers (OPL) must be extracted from these microscopic nano-slots.</p>
                <p>In these 5nm confinement channels, the Knudsen number ($Kn = \lambda_{\text{mfp}} / d_{\text{cavity}} \gg 10$) places gas transport deep in the free-molecular flow regime. Radicals bounce billions of times against channel walls; if radical recombination probability is non-zero, radical density decays exponentially toward zero before reaching the channel center!</p>
                <ul>
                    <li><strong>Knudsen Confinement:</strong> Channel height ($h = 5\,\text{nm}$) much smaller than mean free path ($\lambda \approx 100\,\mu\text{m}$).</li><li><strong>Wall Recombination Loss:</strong> Recombination coefficient $\gamma_{\text{rec}}$ must be $&lt; 10^{-4}$ on silicon and oxide surfaces.</li><li><strong>Transport Limits:</strong> Conventional ashing leaves trapped carbon plugs inside nanosheet channels.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Kn = \frac{\lambda_{\text{mfp}}}{H_{\text{channel}}} > 10^3, \quad \frac{dC}{dt} = D_{\text{Knudsen}} \frac{\partial^2 C}{\partial x^2} - \gamma_{\text{rec}} \frac{\bar{v}}{2 H} C$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Cryogenic Sublimation & Condensation Stripping</h3>
                <p>To clean sub-2nm GAA structures without surface tension capillary collapse or radical recombination starvation, advanced fabs pioneered 'Cryogenic Condensed Phase Cleaning'.</p>
                <p>The wafer is chilled to cryogenic temperatures ($-60^\circ\text{C}$ to $-120^\circ\text{C}$) in ultra-high vacuum. A reactive gas blend (e.g. $NO_2 / HF$ or ozone-solvent mixtures) condenses as a uniform nanometer-thick liquid film inside the nanosheet channels, dissolving residue in a single self-limiting phase, followed by vacuum sublimation without ever forming a liquid meniscus!</p>
                <ul>
                    <li><strong>Zero Meniscus Force:</strong> Direct transition from condensed liquid/solid phase to vacuum sublimation ($scCO_2$ or cryogenic freeze-drying).</li><li><strong>Capillary Collapse Elimination:</strong> Laplace pressure $P_{\text{cap}} = \frac{2\gamma \cos\theta}{d} = 0$, preventing nanosheet fin stiction.</li><li><strong>100% Conformal Wetting:</strong> Capillary condensation fills even 2nm high aspect ratio undercut cavities.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P_{\text{capillary}} = \frac{2 \gamma \cos\theta}{W_{\text{channel}}} \to 0 \quad (\text{Sublimation / Supercritical State})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Zero-Silicon Loss Atomic Clean Verification</h3>
                <p>At the 1nm and Angstrom nodes, each silicon nanosheet is merely 15 to 20 atomic layers thick ($3\,\text{nm}$). Removing even a single monolayer of silicon ($0.136\,\text{nm}$) shifts the transistor threshold voltage by over 30 mV, causing catastrophic chip failure.</p>
                <p>Fabs deploy in-situ Spectroscopic Ellipsometry and high-brightness Extreme Ultraviolet Scatterometry directly integrated inside the cluster tool. Resist removal, inner spacer cavity clean, and surface passivation are executed in an unbroken ultra-high vacuum sequence with verified silicon loss $&lt; 0.01\,\text{nm}$ (less than $1/10\text{th}$ of a single atomic monolayer!).</p>
                <ul>
                    <li><strong>Atomic Monolayer Tolerance:</strong> Silicon loss verification $\le 0.010\,\text{nm}$ across 300mm wafer diameter.</li><li><strong>Integrated Cluster Architecture:</strong> Ash, wet clean, and surface hydrogen passivation executed without air break.</li><li><strong>CFET Scalability:</strong> Enabling complementary vertical stacking of nFET directly on pFET.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Verified Si Loss: } \Delta t_{\text{Si}} < 0.010\,\text{nm/pass} \quad (\le 0.07 \text{ atomic monolayers})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">GAA Nanosheet 5nm Cavity Radical Penetration Solver</div>
            <div class="lab-subtitle">Calculate the steady-state radical concentration profile and cleaning time inside a 5nm high aspect ratio nanosheet cavity.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cavity Aspect Ratio (L / H)</span><span class="ctrl-val" id="aspect_l7_val">15:1</span></div>
                    <input type="range" class="ctrl-slider" id="aspect_l7" min="5" max="30" step="1" value="15" oninput="document.getElementById('aspect_l7_val').innerText = this.value + ':1'; updateLab_resistremoval_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wall Recombination Coeff (x10^-4)</span><span class="ctrl-val" id="gamma_l7_val">1.0x10^-4</span></div>
                    <input type="range" class="ctrl-slider" id="gamma_l7" min="0.1" max="10.0" step="0.5" value="1.0" oninput="document.getElementById('gamma_l7_val').innerText = this.value + 'x10^-4'; updateLab_resistremoval_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Chamber Pressure (Torr)</span><span class="ctrl-val" id="press_l7_val">1.0Torr</span></div>
                    <input type="range" class="ctrl-slider" id="press_l7" min="0.1" max="5.0" step="0.1" value="1.0" oninput="document.getElementById('press_l7_val').innerText = this.value + 'Torr'; updateLab_resistremoval_7();">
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
                <div class="ro-label">Radical Density at Cavity Tip</div>
                <div class="ro-val" id="tip_flux_l7">-- % of Bulk</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Channel Clean Time</div>
                <div class="ro-val" id="clear_time_l7">-- sec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Estimated Silicon Loss</div>
                <div class="ro-val" id="si_loss_l7">-- pm</div>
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
        <div class="quiz-q-wrap" id="q-rem_q7_1">
            <div class="quiz-q-text">Why is gas-phase radical stripping extremely challenging inside 5nm gate-all-around nanosheet cavities?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q7_1', 0)">A) Low surface energy prevents radical adsorption on hydrophobic silicon</button>                <button class="quiz-option" onclick="checkQuiz('rem_q7_1', 1)">B) Free-molecular Knudsen flow forces radicals to collide thousands of times with channel walls, causing radical recombination starvation before reaching the center</button>                <button class="quiz-option" onclick="checkQuiz('rem_q7_1', 2)">C) Dielectric charging on nanosheet sidewalls repels neutral atomic oxygen</button>                <button class="quiz-option" onclick="checkQuiz('rem_q7_1', 3)">D) Viscous boundary layer resistance prevents bulk convective transport into the cavities</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q7_1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rem_q7_2">
            <div class="quiz-q-text">How does cryogenic condensed phase or supercritical drying prevent nanosheet pattern collapse during cleaning?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q7_2', 0)">A) By applying an ultrasonic acoustic field that counteracts capillary meniscus forces</button>                <button class="quiz-option" onclick="checkQuiz('rem_q7_2', 1)">B) By eliminating liquid-gas phase interfaces, reducing Laplace capillary pressure to zero and preventing nanosheets from sticking together</button>                <button class="quiz-option" onclick="checkQuiz('rem_q7_2', 2)">C) By depositing an amorphous sacrificial carbon bridge between adjacent nanosheets</button>                <button class="quiz-option" onclick="checkQuiz('rem_q7_2', 3)">D) By rapidly flashing the substrate temperature above 400°C to induce explosive boiling</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q7_2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-rem_q7_3">
            <div class="quiz-q-text">At the 1nm / CFET logic node, what is the maximum permitted silicon substrate loss during resist and sacrificial cavity cleaning?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('rem_q7_3', 0)">A) 5.0 nanometers</button>                <button class="quiz-option" onclick="checkQuiz('rem_q7_3', 1)">B) 1.0 nanometer</button>                <button class="quiz-option" onclick="checkQuiz('rem_q7_3', 2)">C) Less than 0.010 nanometers (10 picometers, &lt; 0.1 atomic monolayer)</button>                <button class="quiz-option" onclick="checkQuiz('rem_q7_3', 3)">D) 50 picometers per second</button>
            </div>
            <div class="quiz-explanation" id="exp-rem_q7_3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Sub-2nm GAA Nanosheet Inner Spacers & Sacrificial Cavity Cleans Mastery Certificate</h4>
            <p>Conferred for mastery of Level 7 (Academic Level 7 • Ph.D. & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsrem7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Dry Ashing Kinetics & Wet Residue Strip</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-REM-L1-00000000-VERIFIED</div>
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
    "rem_q1_1": {
        "correct": 1,
        "exp": "Photoresist is a polymeric organic material. If left on the wafer, it decomposes and introduces fatal carbon contamination during high-temperature oxidation, annealing, and metallization."
    },
    "rem_q1_2": {
        "correct": 1,
        "exp": "Oxygen radicals react with the hydrocarbon backbone of the resist to form volatile carbon dioxide (CO2) and water vapor (H2O), which are pumped out of the chamber."
    },
    "rem_q1_3": {
        "correct": 2,
        "exp": "Fabs use Ultra-Pure Water (UPW) with electrical resistivity approaching 18.2 MOhm-cm and zero particulate contamination."
    },
    "rem_q2_1": {
        "correct": 1,
        "exp": "Downstream plasma isolates the discharge cavity from the wafer process chamber, filtering out charged ions and allowing only neutral atomic radicals to combust the resist, preventing oxide degradation."
    },
    "rem_q2_2": {
        "correct": 1,
        "exp": "Resist oxidation is a thermally activated chemical reaction governed by the Arrhenius equation: R = R0 * exp(-Ea / (kB*T))."
    },
    "rem_q2_3": {
        "correct": 1,
        "exp": "Oxygen plasma oxidizes copper into high-resistance copper oxide. A reducing hydrogen/nitrogen plasma strips organic resist while maintaining copper in its metallic conductive state."
    },
    "rem_q3_1": {
        "correct": 1,
        "exp": "The reaction of sulfuric acid and hydrogen peroxide generates peroxymonosulfuric acid (H2SO5, Caro's acid), an exceptionally powerful oxidizer with a redox potential exceeding +1.8 V."
    },
    "rem_q3_2": {
        "correct": 1,
        "exp": "SPM dissolves non-noble metals rapidly. For metal layers, neutral or buffered organic solvent strippers (e.g. NMP, DMSO blends) must be used instead."
    },
    "rem_q3_3": {
        "correct": 1,
        "exp": "Water is immiscible with many heavy organic stripper solutes. Introducing water directly causes dissolved resist to precipitate. IPA is miscible with both, ensuring clean displacement."
    },
    "rem_q4_1": {
        "correct": 1,
        "exp": "High-energy ion impact causes extensive dehydrogenation and carbon-carbon crosslinking, forming a rigid, impermeable carbon crust over softer, solvent-laden bulk resist."
    },
    "rem_q4_2": {
        "correct": 1,
        "exp": "Rapid heating volatilizes trapped solvents under the impermeable crust. When vapor pressure exceeds the crust fracture strength, it explodes, scattering insoluble carbon shards across the wafer."
    },
    "rem_q4_3": {
        "correct": 1,
        "exp": "Fluorine radicals catalytic break difficult aromatic carbon bonds in the crust, enabling high strip rates at temperatures well below the popping threshold."
    },
    "rem_q5_1": {
        "correct": 1,
        "exp": "Oxygen combustion burns away the organic components, converting titanium chloride complexes into insoluble titanium dioxide (TiO2) fences that remain standing as catastrophic defects."
    },
    "rem_q5_2": {
        "correct": 1,
        "exp": "Chelating ligands encircle transition metal cations (Fe, Cu, Ti) with stable coordination complexes, keeping them dissolved and preventing redeposition onto clean silicon."
    },
    "rem_q5_3": {
        "correct": 2,
        "exp": "With fin widths of only 5 to 6 nm, any material loss alters drive current and threshold voltage. The industry enforces a sub-0.05 nm (sub-angstrom) substrate loss limit."
    },
    "rem_q6_1": {
        "correct": 1,
        "exp": "Oxygen radicals strip methyl groups from the SiCOH matrix, converting porous low-k into hydrophilic silica. Absorbed moisture (k ~ 80) drastically elevates the dielectric constant, degrading circuit speed."
    },
    "rem_q6_2": {
        "correct": 1,
        "exp": "VUV photons have sufficient quantum energy to break Si-C bonds directly. Non-line-of-sight baffles block all VUV radiation, allowing only gentle thermal radicals to interact with the surface."
    },
    "rem_q6_3": {
        "correct": 1,
        "exp": "Silylation reagents (e.g. TMDS, HMDS) react with surface silanols to reattach hydrophobic trimethylsilyl groups, displacing moisture and restoring the original k ~ 2.2 dielectric constant."
    },
    "rem_q7_1": {
        "correct": 1,
        "exp": "In 5nm slots, the Knudsen number is >> 10. Radicals undergo countless wall collisions. Unless wall recombination is near zero (gamma < 10^-4), radicals recombine into unreactive ground-state molecules, starving the cavity interior."
    },
    "rem_q7_2": {
        "correct": 1,
        "exp": "Capillary forces caused by liquid-vapor menisci generate massive Laplace pressures that pull adjacent 3nm nanosheets together (stiction). Supercritical or vacuum sublimation transitions eliminate menisci completely (P_cap = 0)."
    },
    "rem_q7_3": {
        "correct": 2,
        "exp": "Nanosheet channels are only ~3 nm (approx. 20 atomic layers) thick. A loss of 0.1 nm would alter drive current by >30%. Cleaning processes are tightly restricted to < 0.01 nm (< 10 pm) silicon loss."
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
        "title": "Peeling Off the Stencil Mastery Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation."
    },
    "2": {
        "title": "Downstream Plasma & Thermal Ashing Mastery Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation."
    },
    "3": {
        "title": "Wet Chemical Strippers & Piranha (SPM) Mastery Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation."
    },
    "4": {
        "title": "High-Dose Implant Crust & Fluorinated Ashing Mastery Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of Level 4 (Academic Level 4 \u2022 Undergraduate) curriculum, simulation laboratory, and assessment evaluation."
    },
    "5": {
        "title": "Post-Etch Polymer Cleaning & Substrate Loss Selectivity Mastery Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of Level 5 (Academic Level 5 \u2022 Master's) curriculum, simulation laboratory, and assessment evaluation."
    },
    "6": {
        "title": "Low-Damage Radical Ashing & Porous Low-k Carbon Depletion Mastery Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for mastery of Level 6 (Academic Level 6 \u2022 Ph.D.) curriculum, simulation laboratory, and assessment evaluation."
    },
    "7": {
        "title": "Sub-2nm GAA Nanosheet Inner Spacers & Sacrificial Cavity Cleans Mastery Certificate",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred for mastery of Level 7 (Academic Level 7 \u2022 Ph.D. & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsrem' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-REM-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_resistremoval_1() {

}
function updateLab_resistremoval_2() {

}
function updateLab_resistremoval_3() {

}
function updateLab_resistremoval_4() {

}
function updateLab_resistremoval_5() {

}
function updateLab_resistremoval_6() {

}
function updateLab_resistremoval_7() {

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
    updateLab_resistremoval_1();
    updateLab_resistremoval_2();
    updateLab_resistremoval_3();
    updateLab_resistremoval_4();
    updateLab_resistremoval_5();
    updateLab_resistremoval_6();
    updateLab_resistremoval_7();
    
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
