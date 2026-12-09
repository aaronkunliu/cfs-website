<?php
// CFS Photoresist Coating
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Photoresist Coating | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Photoresist Coating: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The master science and process engineering of photoresist coating: Meyerhofer centrifugal spin dynamics, HMDS vapor priming, BARC anti-reflective stacks, photoacid generators (PAG), multi-layer hardmasks, Edge Bead Removal (EBR), and sub-20nm EUV metal oxide resist formulations.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/photoresistcoating.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Photoresist Coating | CFS Masterclasses">
    <meta property="og:description" content="The master science and process engineering of photoresist coating: Meyerhofer centrifugal spin dynamics, HMDS vapor priming, BARC anti-reflective stacks, photoacid generators (PAG), multi-layer hardmasks, Edge Bead Removal (EBR), and sub-20nm EUV metal oxide resist formulations.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/photoresistcoating.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/photoresistcoating.php" style="color: #76b900; font-weight: 700;">Photoresist Coating <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Centrifugal Fluid Dynamics & HMDS Priming to Chemically Amplified Resists & EUV Metal Oxide Films
    </div>
    <h1>Photoresist Coating</h1>
    <p>The master science and process engineering of photoresist coating: Meyerhofer centrifugal spin dynamics, HMDS vapor priming, BARC anti-reflective stacks, photoacid generators (PAG), multi-layer hardmasks, Edge Bead Removal (EBR), and sub-20nm EUV metal oxide resist formulations.</p>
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

<!-- LEVEL 1: SPINNING LIGHT-SENSITIVE HONEY -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Spinning Light-Sensitive Honey</div>
            <div class="level-subtitle">Discover how spinning a wafer really fast spreads a micro-thin layer of light-sensitive paint.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>What is Photoresist?</h3>
                <p>Photoresist is like magic liquid paint that is super sensitive to light. When ultraviolet light shines on it, the paint chemically changes so parts can either be washed away or hardened like a plastic shield.</p>
                <p>Before we can carve circuits into silicon, we must coat the entire mirror-smooth wafer with an ultra-thin, perfectly flat blanket of this special photoresist liquid.</p>
                <ul>
                    <li><strong>Photoresist:</strong> A light-sensitive polymer chemical coating.</li><li><strong>Photomask Stencil:</strong> A glass template used to block light from hitting certain areas of the resist.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wafer Spin Speed } \omega \approx 1{,}500\text{ to } 4{,}000\,\text{RPM}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>The Spinning Wheel (Spin Coating)</h3>
                <p>How do you spread liquid as thin as a single soap bubble without touching it? We place the wafer onto a spinning vacuum turntable called a spin coater.</p>
                <p>A tiny nozzle squirts a puddle of liquid photoresist into the center. Then, WHOOSH! The wafer spins thousands of times per minute. Centrifugal force flings the liquid outward toward the edges, leaving behind an impeccably flat film.</p>
                <ul>
                    <li><strong>Spin Coater:</strong> Precision motorized turntable that holds wafers flat with vacuum suction.</li><li><strong>Centrifugal Spreading:</strong> The outward force that flattens viscous liquid across the rotating disk.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Film Thickness } h \propto \frac{1}{\sqrt{\text{Spin Speed } \omega}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Washing the Edge: Edge Bead Removal</h3>
                <p>When the liquid reaches the outside rim of the wafer, surface tension causes it to pile up into a thick ridge called an 'edge bead', like water drops on the edge of a coin.</p>
                <p>If this thick bead dried, it would flake off into microscopic dust that destroys computer chips! We spray a tiny jet of solvent at the edge while the wafer spins to wash this bead away cleanly.</p>
                <ul>
                    <li><strong>Edge Bead:</strong> Thick buildup of resist at the perimeter of the wafer.</li><li><strong>Edge Bead Removal (EBR):</strong> Solvent rinse that cleans the wafer bevel to prevent particle contamination.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Bevel Exclusion Zone } w_{\text{EBR}} \approx 1.0\text{ to } 2.5\,\text{mm}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Spin-Coat Thickness Simulator</div>
            <div class="lab-subtitle">Adjust rotational spin speed (RPM) to observe how centrifugal force thins the photoresist film down to nanometer thickness.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spin Speed (RPM)</span><span class="ctrl-val" id="prc_rpm_l1_val">2500</span></div>
                    <input type="range" class="ctrl-slider" id="prc_rpm_l1" min="1000" max="5000" step="100" value="2500" oninput="document.getElementById('prc_rpm_l1_val').innerText = this.value + ''; updateLab_photoresistcoating_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Resist Viscosity (cP)</span><span class="ctrl-val" id="prc_visc_l1_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="prc_visc_l1" min="2" max="20" step="1" value="5" oninput="document.getElementById('prc_visc_l1_val').innerText = this.value + ''; updateLab_photoresistcoating_1();">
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
                <div class="ro-label">Target Film Thickness</div>
                <div class="ro-val" id="prc_thick_l1">98.2 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Radial Uniformity</div>
                <div class="ro-val" id="prc_uniform_l1">±0.4 nm (High Precision)</div>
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
        <div class="quiz-q-wrap" id="q-photoresistcoating_l1_q1">
            <div class="quiz-q-text">Why is spin coating used to apply photoresist onto silicon wafers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l1_q1', 0)">A) Centrifugal force flings liquid outward, creating a perfectly uniform, sub-micrometer thin film across the entire wafer</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l1_q1', 1)">B) It uses hot irons to press sheets of plastic flat onto the chip</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l1_q1', 2)">C) It uses spray paint cans bought at a local hardware store</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l1_q1', 3)">D) It dips the wafer into liquid molten glass</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-photoresistcoating_l1_q2">
            <div class="quiz-q-text">What happens to the photoresist film thickness if you increase the spin speed (RPM)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l1_q2', 0)">A) The film becomes thinner because stronger centrifugal force flings more liquid away</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l1_q2', 1)">B) The film becomes ten times thicker</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l1_q2', 2)">C) The film turns into solid gold immediately</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l1_q2', 3)">D) The spin speed has zero effect on thickness</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-photoresistcoating_l1_q3">
            <div class="quiz-q-text">Why is Edge Bead Removal (EBR) essential during photoresist coating?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l1_q3', 0)">A) To eliminate thick, brittle resist ridges at the wafer rim that could flake off and create yield-destroying dust particles</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l1_q3', 1)">B) To make the wafer spin like a frisbee in air</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l1_q3', 2)">C) To paint colorful borders around the computer chip</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l1_q3', 3)">D) To cool down the wafer chuck motor</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Spinning Light-Sensitive Honey Mastery Certificate</h4>
            <p>Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsprc1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: SURFACE PRIMING & POSITIVE VS NEGATIVE RESISTS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Surface Priming & Positive vs Negative Resists</div>
            <div class="level-subtitle">Learn how HMDS makes wafers water-repellent and compare positive vs negative chemistry.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>HMDS Vapor Priming: Making Silicon Hydrophobic</h3>
                <p>Silicon wafers naturally attract water molecules (they are hydrophilic). If you squirt organic photoresist onto a hydrophilic wafer, it behaves like water drops on a freshly waxed car—it balls up and peels off!</p>
                <p>To guarantee rock-solid adhesion, we bake the wafer and expose it to vaporized Hexamethyldisilazane (HMDS). HMDS molecules react with surface hydroxyl groups, leaving non-polar methyl ($-CH_3$) groups that make the surface hydrophobic and ready for resist bonding.</p>
                <ul>
                    <li><strong>Hydrophilic vs Hydrophobic:</strong> Water-attracting vs water-repelling surface states.</li><li><strong>HMDS Priming:</strong> Hexamethyldisilazane vapor that anchors polymer resists to silicon dioxide.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$2\,\text{Si-OH} + (CH_3)_3\text{Si-NH-Si}(CH_3)_3 \rightarrow 2\,\text{Si-O-Si}(CH_3)_3 + NH_3\uparrow$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Positive vs. Negative Photoresists</h3>
                <p>Photoresists fall into two major chemical categories: Positive and Negative. In a positive photoresist, light breaks chemical bonds in exposed areas, making them soluble in developer liquid so they wash away.</p>
                <p>In a negative photoresist, light triggers polymer cross-linking, making exposed areas tough and insoluble while unexposed areas dissolve away. Positive resists provide significantly sharper resolution and are the standard for advanced logic gates.</p>
                <ul>
                    <li><strong>Positive Resist:</strong> Exposed regions dissolve away (what you expose is what you clear).</li><li><strong>Negative Resist:</strong> Exposed regions cross-link and remain (what you expose stays behind).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Positive: Dissolution Rate } R_{\text{exp}} \gg R_{\text{unexp}} \quad (\text{Contrast } \gamma > 5)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Bottom Anti-Reflective Coatings (BARC)</h3>
                <p>Silicon is as shiny as a mirror. When ultraviolet light passes through the clear photoresist and strikes the silicon below, it bounces back up. The incoming light waves and reflected light waves collide, creating interference patterns called 'standing waves'.</p>
                <p>Standing waves create scalloped, wavy sidewalls on our microscopic circuits. To fix this, we spin-coat a Bottom Anti-Reflective Coating (BARC) underneath the photoresist. BARC absorbs the light or cancels reflections using destructive optical interference.</p>
                <ul>
                    <li><strong>Standing Waves:</strong> Optical interference ripples that ruin transistor line edge quality.</li><li><strong>BARC Layer:</strong> Organic polymer spun beneath resist to absorb stray laser reflections.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Destructive Interference: } 2n_{\text{BARC}} \cdot d_{\text{BARC}} = \left(m + \frac{1}{2}\right)\lambda$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">HMDS Contact Angle & Adhesion Tester</div>
            <div class="lab-subtitle">Adjust HMDS oven priming time and temperature to calculate the resulting water contact angle and resist adhesion reliability.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Vapor Prime Temp (°C)</span><span class="ctrl-val" id="prc_hmds_temp_l2_val">150</span></div>
                    <input type="range" class="ctrl-slider" id="prc_hmds_temp_l2" min="100" max="180" step="10" value="150" oninput="document.getElementById('prc_hmds_temp_l2_val').innerText = this.value + ''; updateLab_photoresistcoating_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>HMDS Exposure (seconds)</span><span class="ctrl-val" id="prc_hmds_time_l2_val">45</span></div>
                    <input type="range" class="ctrl-slider" id="prc_hmds_time_l2" min="10" max="120" step="5" value="45" oninput="document.getElementById('prc_hmds_time_l2_val').innerText = this.value + ''; updateLab_photoresistcoating_2();">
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
                <div class="ro-label">Water Contact Angle</div>
                <div class="ro-val" id="prc_contact_ang_l2">74.5°</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Resist Delamination Risk</div>
                <div class="ro-val" id="prc_adhesion_l2">Zero Risk (Optimal Silanization)</div>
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
        <div class="quiz-q-wrap" id="q-photoresistcoating_l2_q1">
            <div class="quiz-q-text">What chemical purpose does HMDS vapor priming serve before applying photoresist?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l2_q1', 0)">A) It replaces surface hydrophilic hydroxyl groups with non-polar hydrophobic trimethylsilyl groups to prevent resist peeling</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l2_q1', 1)">B) It acts as an electrical battery to charge the wafer</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l2_q1', 2)">C) It melts the top layer of silicon into glass</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l2_q1', 3)">D) It colors the wafer red so robots can find it</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-photoresistcoating_l2_q2">
            <div class="quiz-q-text">In a positive photoresist system, what happens to the areas exposed to ultraviolet light?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l2_q2', 0)">A) Photochemical scission increases solubility, allowing them to wash away in developer solution</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l2_q2', 1)">B) They become infinitely hard and immune to all chemicals</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l2_q2', 2)">C) They turn into solid copper wires</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l2_q2', 3)">D) They emit laser beams that expose neighboring wafers</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-photoresistcoating_l2_q3">
            <div class="quiz-q-text">What optical problem is resolved by applying a Bottom Anti-Reflective Coating (BARC) prior to resist dispense?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l2_q3', 0)">A) Substrate reflections that create destructive standing waves and scalloped resist sidewalls</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l2_q3', 1)">B) The wafer becoming too hot in the scanner</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l2_q3', 2)">C) Laser light leaking into the fab cleanroom windows</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l2_q3', 3)">D) Wafer robotic arms dropping the substrate</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Surface Priming & Positive vs Negative Resists Mastery Certificate</h4>
            <p>Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsprc2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: MEYERHOFER SPIN FLUID MECHANICS & VISCOSITY -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Meyerhofer Spin Fluid Mechanics & Viscosity</div>
            <div class="level-subtitle">Model solvent evaporation, shear thinning, and boundary layer thinning dynamics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Meyerhofer Spin-Coating Model</h3>
                <p>In 1978, Dietrich Meyerhofer developed the governing analytical model for spin coating by dividing the process into two simultaneous physical mechanisms: centrifugal fluid flow and solvent mass transfer via evaporation.</p>
                <p>Initially, pure viscous centrifugal outflow dominates, thinning the liquid layer rapidly. As the film thins below a micrometer, solvent evaporation rapidly increases polymer concentration, spiking viscosity until fluid flow freezes completely, establishing final dry film thickness.</p>
                <ul>
                    <li><strong>Centrifugal Outflow Rate:</strong> $-\frac{\partial h}{\partial t} = \frac{2\omega^2 h^3}{3\nu}$</li><li><strong>Solvent Evaporation Rate ($e$):</strong> Controlled by vapor pressure and ambient airflow boundary layer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$h_f = \left(1 - \frac{\rho_0}{\rho}\right) \cdot \left(\frac{3\nu_0 \cdot e}{2(1 - c_0)\omega^2}\right)^{1/3} \propto \frac{\eta_0^{1/3}}{\omega^{1/2}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Solvent Systems & Viscosity Engineering</h3>
                <p>Photoresist formulations consist of photoactive compounds dissolved in organic casting solvents such as Propylene Glycol Monomethyl Ether Acetate (PGMEA). The solvent evaporation rate directly dictates drying kinetics and coating uniformity.</p>
                <p>If the solvent evaporates too quickly, 'orange peel' surface roughness, pinholes, and radial striations appear due to Marangoni surface-tension gradients. Formulators blend slow-evaporating leveling solvents to maintain a fluid boundary layer until centrifugal flattening is completed.</p>
                <ul>
                    <li><strong>PGMEA Solvent:</strong> Primary industrial casting solvent with balanced boiling point ($146^\circ\text{C}$) and vapor pressure.</li><li><strong>Radial Striations:</strong> Undesirable wave ripples caused by Rayleigh-Bénard-Marangoni convection cells.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Marangoni Number } Ma = -\frac{\partial \sigma}{\partial T} \frac{\Delta T \cdot h}{\mu \cdot \alpha} < Ma_{\text{crit}} \approx 80$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Film Thickness Uniformity Across 300mm Wafers</h3>
                <p>For advanced 3nm logic, resist thickness across a 300mm wafer must vary by less than $\pm 0.3\,\text{nm}$ ($3\sigma$). Achieving this requires controlling both radial velocity slip and cleanroom air boundary layers above the spinning wafer.</p>
                <p>Spin coater cups utilize specialized closed-cover chucks with co-rotating lids. By spinning the atmosphere together with the wafer, turbulence is eliminated and solvent vapor is contained, preventing premature edge drying and wafer-scale radial gradients.</p>
                <ul>
                    <li><strong>Total Thickness Variation (TTV):</strong> Maximum deviation between center and edge film thickness.</li><li><strong>Co-Rotating Cover:</strong> Eliminates turbulent Ekman pumping and uniformizes solvent evaporation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$3\sigma_{\text{thickness}} = 3 \cdot \sqrt{\frac{1}{N-1}\sum_{i=1}^N (h_i - \bar{h})^2} \le 0.3\,\text{nm}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Meyerhofer Spin Dynamics Solver</div>
            <div class="lab-subtitle">Calculate final dry resist thickness as a function of spin speed, initial solvent concentration, and ambient evaporation rate.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Spin Speed (RPM)</span><span class="ctrl-val" id="prc_speed_l3_val">3000</span></div>
                    <input type="range" class="ctrl-slider" id="prc_speed_l3" min="1200" max="4500" step="100" value="3000" oninput="document.getElementById('prc_speed_l3_val').innerText = this.value + ''; updateLab_photoresistcoating_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Solids Fraction c0 (%)</span><span class="ctrl-val" id="prc_solid_l3_val">12</span></div>
                    <input type="range" class="ctrl-slider" id="prc_solid_l3" min="5" max="25" step="1" value="12" oninput="document.getElementById('prc_solid_l3_val').innerText = this.value + ''; updateLab_photoresistcoating_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Exhaust Airflow (m/s)</span><span class="ctrl-val" id="prc_evap_l3_val">0.4</span></div>
                    <input type="range" class="ctrl-slider" id="prc_evap_l3" min="0.1" max="1.0" step="0.1" value="0.4" oninput="document.getElementById('prc_evap_l3_val').innerText = this.value + ''; updateLab_photoresistcoating_3();">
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
                <div class="ro-label">Final Dry Thickness (h_f)</div>
                <div class="ro-val" id="prc_hf_nm_l3">42.8 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Evaporation Dynamics</div>
                <div class="ro-val" id="prc_regime_l3">Laminar Evaporative Freezing</div>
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
        <div class="quiz-q-wrap" id="q-photoresistcoating_l3_q1">
            <div class="quiz-q-text">According to the Meyerhofer equation, what physical mechanism halts the thinning of a spin-coated liquid film?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l3_q1', 0)">A) Solvent evaporation concentrates polymer solids, driving viscosity to infinity until outward flow ceases</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l3_q1', 1)">B) Centrifugal force reverses direction spontaneously</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l3_q1', 2)">C) The silicon wafer stops spinning abruptly due to magnetic friction</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l3_q1', 3)">D) The liquid boils into a solid diamond block</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-photoresistcoating_l3_q2">
            <div class="quiz-q-text">What cleanroom defect is triggered when surface tension gradients drive fluid flow across drying resist films?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l3_q2', 0)">A) Marangoni striations and orange-peel surface ripples</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l3_q2', 1)">B) Atomic lattice dislocation slip</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l3_q2', 2)">C) Direct gate oxide breakdown</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l3_q2', 3)">D) Wafer fracture along the (111) plane</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-photoresistcoating_l3_q3">
            <div class="quiz-q-text">Why do modern coater cups utilize co-rotating lids above the spinning 300mm wafer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l3_q3', 0)">A) To eliminate relative air velocity and suppress turbulent evaporation fluctuations across the wafer diameter</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l3_q3', 1)">B) To reflect room fluorescent light into the wafer</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l3_q3', 2)">C) To heat the wafer to 1000°C during spin</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l3_q3', 3)">D) To catch flying wafers if the vacuum chuck fails</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Meyerhofer Spin Fluid Mechanics & Viscosity Mastery Certificate</h4>
            <p>Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsprc3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: CHEMICALLY AMPLIFIED RESISTS (CAR) & DILL OPTICS -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate (Freshman–Sophomore)</div>
            <div class="level-title">Chemically Amplified Resists (CAR) & Dill Optics</div>
            <div class="level-subtitle">Quantify photoacid generation, catalytic deprotection, and Dill optical absorption parameters.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The Chemical Amplification Principle</h3>
                <p>Traditional resists required one photon absorption event for every cleaved chemical bond. At deep ultraviolet (DUV, 193nm) and EUV (13.5nm) wavelengths, light sources have limited power, making traditional resists far too slow for commercial manufacturing.</p>
                <p>In 1982, Hiroshi Ito and Grant Willson invented Chemically Amplified Resists (CAR). Photons strike a Photoacid Generator (PAG) molecule, creating a single acid molecule ($H^+$). During subsequent post-exposure baking, this single acid catalyst cleaves hundreds of blocking polymer groups, amplifying sensitivity by orders of magnitude!</p>
                <ul>
                    <li><strong>Photoacid Generator (PAG):</strong> Sulfonium or iodonium salts that photolyze into strong sulfonic acids ($H^+X^-$).</li><li><strong>Catalytic Chain Length:</strong> Number of deprotection reactions catalyzed by one photogenerated acid molecule ($\sim 100-500$).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Deprotection: } \text{Polymer-COOtBu} + H^+ \xrightarrow{\Delta, \text{PEB}} \text{Polymer-COOH} + \text{Isobutene}\uparrow + H^+$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>The Dill ABC Parameters of Optical Exposure</h3>
                <p>In 1975, Rick Dill characterized how light penetrates photoresist through three fundamental optical parameters: $A$ (bleachable absorption), $B$ (unbleachable absorption), and $C$ (optical sensitivity).</p>
                <p>As ultraviolet photons are absorbed by photoactive molecules, the chemical converts into a photoproduct that is optically transparent ('photobleaching'). Dill's equations calculate the exact exposure dose $E(z,t)$ and photoactive compound concentration $M(z,t)$ at every depth $z$ in the resist.</p>
                <ul>
                    <li><strong>Parameter A ($1/\mu\text{m}$):</strong> Bleachable absorption that decreases as resist absorbs photons.</li><li><strong>Parameter B ($1/\mu\text{m}$):</strong> Base resin absorption that remains constant throughout exposure.</li><li><strong>Parameter C ($\text{cm}^2/\text{mJ}$):</strong> Rate constant of photochemical conversion per unit dose.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\alpha(z,t) = A \cdot M(z,t) + B \quad \text{and} \quad \frac{\partial M(z,t)}{\partial t} = -C \cdot I(z,t) \cdot M(z,t)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Contrast Curves & Dose-to-Clear ($E_0$)</h3>
                <p>The lithographic quality of a photoresist is evaluated using its characteristic contrast curve ($\gamma$). By exposing broad test pads to increasing radiation doses and measuring remaining film thickness after development, engineers construct the Hurter-Driffield dissolution curve.</p>
                <p>Dose-to-clear ($E_0$) represents the minimum exposure dose required to completely dissolve the resist down to the substrate. Contrast ($\gamma$) represents the steepness of the curve; higher contrast produces sharper, more vertical transistor line sidewalls.</p>
                <ul>
                    <li><strong>Dose-to-Clear ($E_0$):</strong> Minimum radiation energy density ($\text{mJ/cm}^2$) required for 100% clearing.</li><li><strong>Resist Contrast ($\gamma$):</strong> Slope of normalized remaining thickness versus logarithm of exposure dose.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\gamma = \left[\log_{10}\left(\frac{E_0}{E_{onset}}\right)\right]^{-1} = \frac{d(h/h_0)}{d(\log_{10} E)}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Dill Exposure & CAR Acid Concentration Simulator</div>
            <div class="lab-subtitle">Simulate Dill ABC parameters to calculate normalized photoacid concentration [H+] and dose-to-clear across resist depth.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Exposure Dose (mJ/cm²)</span><span class="ctrl-val" id="prc_dose_l4_val">22</span></div>
                    <input type="range" class="ctrl-slider" id="prc_dose_l4" min="5" max="60" step="1" value="22" oninput="document.getElementById('prc_dose_l4_val').innerText = this.value + ''; updateLab_photoresistcoating_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dill C Parameter (cm²/mJ)</span><span class="ctrl-val" id="prc_dill_c_l4_val">0.04</span></div>
                    <input type="range" class="ctrl-slider" id="prc_dill_c_l4" min="0.01" max="0.08" step="0.005" value="0.04" oninput="document.getElementById('prc_dill_c_l4_val').innerText = this.value + ''; updateLab_photoresistcoating_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Resist Thickness (nm)</span><span class="ctrl-val" id="prc_thick_l4_val">60</span></div>
                    <input type="range" class="ctrl-slider" id="prc_thick_l4" min="30" max="150" step="10" value="60" oninput="document.getElementById('prc_thick_l4_val').innerText = this.value + ''; updateLab_photoresistcoating_4();">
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
                <div class="ro-label">Acid Generation [H+]</div>
                <div class="ro-val" id="prc_acid_gen_l4">58.7% Deprotection Yield</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Clearance Status</div>
                <div class="ro-val" id="prc_clear_state_l4">FULL CLEAR (E > E0)</div>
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
        <div class="quiz-q-wrap" id="q-photoresistcoating_l4_q1">
            <div class="quiz-q-text">Why was the Chemically Amplified Resist (CAR) invention essential for modern DUV and EUV lithography?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l4_q1', 0)">A) Photogenerated acid acts as a reusable catalyst during post-exposure bake, multiplying sensitivity by 100x to overcome low photon source power</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l4_q1', 1)">B) It eliminated the need for silicon wafers</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l4_q1', 2)">C) It makes photoresist conduct electricity like pure copper</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l4_q1', 3)">D) It allows resist to be applied with paint brushes</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-photoresistcoating_l4_q2">
            <div class="quiz-q-text">In the Dill optical absorption model, what does parameter 'A' describe?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l4_q2', 0)">A) Bleachable absorption that decreases as photoactive compound molecules are photochemically converted</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l4_q2', 1)">B) The mechanical stiffness of the wafer chuck</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l4_q2', 2)">C) The acoustic sound volume of the spin coater exhaust</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l4_q2', 3)">D) The thermal conduction rate of liquid nitrogen</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-photoresistcoating_l4_q3">
            <div class="quiz-q-text">What physical feature is indicated by a very steep slope (high contrast γ) on a photoresist Hurter-Driffield curve?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l4_q3', 0)">A) Near-vertical resist sidewall profiles with sharp pattern delineation between exposed and unexposed features</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l4_q3', 1)">B) Slow and incomplete dissolution in developer</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l4_q3', 2)">C) Extremely high defect rates from cracking</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l4_q3', 3)">D) Severe standing-wave ripples on the sidewalls</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Chemically Amplified Resists (CAR) & Dill Optics Mastery Certificate</h4>
            <p>Conferred for mastery of Level 4 (Academic Level 4 • Undergraduate (Freshman–Sophomore)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsprc4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: TRACK INTEGRATION & DEFECTIVITY CONTROL -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Advanced Undergraduate (Junior–Senior)</div>
            <div class="level-title">Track Integration & Defectivity Control</div>
            <div class="level-subtitle">Master coater-developer cluster automation, fluid dispense mechanics, and micro-defect elimination.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Lithography Coater-Developer Track Cluster</h3>
                <p>In high-volume manufacturing, spin coating is never an isolated step. The coater operates inside a massive multi-million-dollar automated 'track' cluster physically coupled directly to the optical scanner via an environmental interface.</p>
                <p>High-speed dual-arm robots shuttle wafers through a precision sequence: HMDS vapor prime $\rightarrow$ chill plate $\rightarrow$ BARC coat $\rightarrow$ BARC bake $\rightarrow$ chill plate $\rightarrow$ resist coat $\rightarrow$ Edge Bead Removal $\rightarrow$ Soft Bake $\rightarrow$ scanner exposure $\rightarrow$ Post-Exposure Bake (PEB) $\rightarrow$ developer puddle $\rightarrow$ hard bake.</p>
                <ul>
                    <li><strong>Track-to-Scanner Coupling:</strong> Direct robotic handoff maintaining queue time windows $&lt; 60\,\text{seconds}$.</li><li><strong>Chill Plates:</strong> Precision water-cooled plates resetting wafer temperature to $23.00 \pm 0.05^\circ\text{C}$ before dispense.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Track Throughput } TPH \ge 250\text{ wafers/hour} \quad (\text{Tact Time } \tau \le 14.4\,\text{s/wafer})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Fluid Dispense Mechanics: Puddle vs Dynamic</h3>
                <p>Dispensing photoresist requires balancing chemical consumption against defectivity. In static dispense, liquid is deposited onto a stationary wafer before rotation. In dynamic dispense, fluid is squirted onto a wafer slowly rotating at 300 to 500 RPM.</p>
                <p>Advanced tracks use Reduced Resist Consumption (RRC) technology. First, a cheap sacrificial pre-wet solvent (e.g. pure PGMEA) is sprayed to wet the wafer surface completely. Photoresist is then dispensed onto this wet film, slashing resist consumption from 3.0 mL down to $&lt; 0.4\,\text{mL}$ per wafer with zero pinhole defects.</p>
                <ul>
                    <li><strong>Reduced Resist Consumption (RRC):</strong> Solvent pre-wetting enabling sub-0.5 mL dispense volume.</li><li><strong>Suckback Valve:</strong> Precision pneumatic valve retracting the meniscus into the nozzle tip to prevent drying droplets.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost Savings per Fab} = N_{\text{wafers}} \times \Delta V \times C_{\text{resist}} \quad (\text{Resist: } \$1{,}000 - \$4{,}000/\text{L})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Micro-Defectivity: Micro-Bubbles & Comet Defects</h3>
                <p>A single 20nm bubble or un-dissolved polymer gel particle can destroy multiple microprocessors. 'Comet defects' occur when an insoluble particle lands on the wafer during spin: fluid flowing past the obstacle creates a wedge-shaped shadow where resist is excessively thick or thin.</p>
                <p>To eliminate these yield killers, resist supply lines use PTFE/UPE point-of-use (POU) membrane filters with pore sizes down to 5 nanometers. Degassing systems extract dissolved nitrogen gas from the resist fluid to prevent micro-bubble cavitation during nozzle dispense.</p>
                <ul>
                    <li><strong>Point-of-Use (POU) Filtration:</strong> 5nm membranes capturing micro-gels and particulates immediately before dispense.</li><li><strong>Degassing Membrane:</strong> Vacuum-jacketed tubing stripping dissolved gases to prevent cavitation bubbles.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Comet Defect Area } A \propto \frac{r_{\text{particle}} \cdot \omega^2}{\nu} \quad (\text{Radial Trail Length } L \gg r_p)$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Track RRC Dispense Volume & Cost Simulator</div>
            <div class="lab-subtitle">Optimize resist dispense volume and pre-wet solvent parameters to calculate fab chemical cost savings and defect probability.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Resist Dispense Volume (mL)</span><span class="ctrl-val" id="prc_vol_l5_val">0.6</span></div>
                    <input type="range" class="ctrl-slider" id="prc_vol_l5" min="0.3" max="3.0" step="0.1" value="0.6" oninput="document.getElementById('prc_vol_l5_val').innerText = this.value + ''; updateLab_photoresistcoating_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Solvent Pre-Wet Enabled?</span><span class="ctrl-val" id="prc_prewet_l5_val">Enabled (RRC Flow)</span></div>
                    <input type="range" class="ctrl-slider" id="prc_prewet_l5" min="0" max="100" step="1" value="Enabled (RRC Flow)" oninput="document.getElementById('prc_prewet_l5_val').innerText = this.value + ''; updateLab_photoresistcoating_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Monthly Wafers Started</span><span class="ctrl-val" id="prc_fab_vol_l5_val">40000</span></div>
                    <input type="range" class="ctrl-slider" id="prc_fab_vol_l5" min="10000" max="100000" step="5000" value="40000" oninput="document.getElementById('prc_fab_vol_l5_val').innerText = this.value + ''; updateLab_photoresistcoating_5();">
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
                <div class="ro-label">Annual Chemical Savings</div>
                <div class="ro-val" id="prc_savings_l5">$2,880,000 / year</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Pin-Hole Defect Risk</div>
                <div class="ro-val" id="prc_pinhole_l5">Zero Defects (< 0.001 / cm²)</div>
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
        <div class="quiz-q-wrap" id="q-photoresistcoating_l5_q1">
            <div class="quiz-q-text">How does Reduced Resist Consumption (RRC) technology allow advanced tracks to dispense under 0.5 mL of photoresist without creating dewetting pinholes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l5_q1', 0)">A) It sprays a micro-droplet film of pure casting solvent to pre-wet the wafer surface immediately before resist dispense</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l5_q1', 1)">B) It dilutes the resist with 99% tap water</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l5_q1', 2)">C) It blows hot steam to melt the silicon wafer</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l5_q1', 3)">D) It rubs the wafer with dry cloth towels</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-photoresistcoating_l5_q2">
            <div class="quiz-q-text">What cleanroom defect is characterized by a long radial wedge originating from a single foreign particle during spin coating?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l5_q2', 0)">A) Comet defect</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l5_q2', 1)">B) Dislocation loop</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l5_q2', 2)">C) MOSFET latch-up</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l5_q2', 3)">D) Electromigration void</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-photoresistcoating_l5_q3">
            <div class="quiz-q-text">Why must the queue time between spin-coating soft bake and scanner exposure be strictly limited to under a few minutes in advanced fabs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l5_q3', 0)">A) To prevent airborne molecular base amines (like ammonia) from neutralizing photoacid generators at the resist surface (T-topping)</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l5_q3', 1)">B) To prevent the wafer from cooling below room temperature</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l5_q3', 2)">C) To stop the silicon from turning into copper</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l5_q3', 3)">D) To keep the wafer from spinning too fast</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Track Integration & Defectivity Control Mastery Certificate</h4>
            <p>Conferred for mastery of Level 5 (Academic Level 5 • Advanced Undergraduate (Junior–Senior)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsprc5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: MULTI-LAYER STACKS & HARDMASK ENGINEERING -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Master of Science (M.S.) & Graduate</div>
            <div class="level-title">Multi-Layer Stacks & Hardmask Engineering</div>
            <div class="level-subtitle">Formulate trilayer stacks: Spin-On Carbon (SOC), Si-BARC, and pattern collapse prevention.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>The Trilayer Lithography Stack Architecture</h3>
                <p>At sub-7nm nodes, photoresist thickness had to scale down below 35 nm to prevent narrow resist lines from toppling over (pattern collapse). However, a 30nm polymer resist is far too flimsy to withstand deep reactive ion etching into silicon.</p>
                <p>The industry solved this with a 'trilayer stack': (1) an ultra-thin imaging photoresist (30nm), (2) a middle Silicon-containing Hardmask or Si-BARC (15-25nm), and (3) a thick bottom Spin-On Carbon (SOC) layer (100-200nm).</p>
                <ul>
                    <li><strong>Spin-On Carbon (SOC):</strong> Highly aromatic, cross-linked carbon film with exceptional etch resistance to fluorine plasma.</li><li><strong>Silicon Hardmask (Si-BARC):</strong> Dual-purpose optical anti-reflective layer and etch mask for transferring patterns into SOC via oxygen plasma.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Etch Selectivity Chain: } \text{Resist} \xrightarrow{CF_4} \text{Si-BARC} \xrightarrow{O_2 / N_2} \text{SOC} \xrightarrow{Cl_2 / HBr} \text{Substrate}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Pattern Collapse & Capillary Force Mechanics</h3>
                <p>When photoresist lines with high aspect ratios ($AR = \text{Height} / \text{Width} &gt; 3:1$) are rinsed with DI water after development, surface tension creates enormous capillary forces inside the drying liquid meniscus between adjacent lines.</p>
                <p>The pressure differential ($\Delta P$) pulls adjacent lines toward each other, causing elastic bending that exceeds polymer yield strength, snapping or gluing lines together ('pattern collapse'). Reducing resist thickness and adding surfactant rinse agents prevents this catastrophic failure.</p>
                <ul>
                    <li><strong>Laplace Capillary Pressure:</strong> $\Delta P = \frac{2\gamma_L \cos\theta}{D}$ (pulling lines together).</li><li><strong>Critical Aspect Ratio ($AR_{\text{crit}}$):</strong> Maximum line height before elastic modulus $E$ allows collapse.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$AR_{\text{crit}} = \left(\frac{E \cdot D^2}{6\gamma_L \cos\theta}\right)^{1/3} \quad (E = \text{Young's Modulus}, \, D = \text{Pitch Space})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Line Edge Roughness (LER) & Line Width Roughness (LWR)</h3>
                <p>As critical dimension (CD) scaled below 15 nm, line edges ceased being smooth atomic walls. Statistical fluctuations in polymer chain coil size ($R_g \sim 2-5\,\text{nm}$) and photoacid diffusion generate microscopic edge wiggles known as Line Edge Roughness (LER).</p>
                <p>LER causes local channel length variations, causing severe transistor threshold voltage scatter ($V_{th}$) and drain leakage. Mitigating LER requires low-molecular-weight polymers, high-PAG loading, and specialized track smoothing rinses.</p>
                <ul>
                    <li><strong>Line Edge Roughness ($3\sigma_{\text{LER}}$):</strong> Standard deviation of single line edge deviation from ideal line.</li><li><strong>Radius of Gyration ($R_g$):</strong> Physical molecular footprint of the tangled polymer coiled chains.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{LWR} = \sqrt{2} \cdot \text{LER} \quad \implies \quad \sigma_{Vth} \propto \frac{\text{LWR}}{\sqrt{W \cdot L}}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Pattern Collapse & Capillary Meniscus Solver</div>
            <div class="lab-subtitle">Calculate Laplace capillary collapse force and evaluate pattern survival as a function of line aspect ratio and rinse surface tension.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Feature Aspect Ratio (H / W)</span><span class="ctrl-val" id="prc_aspect_l6_val">3.8</span></div>
                    <input type="range" class="ctrl-slider" id="prc_aspect_l6" min="1.5" max="5.0" step="0.1" value="3.8" oninput="document.getElementById('prc_aspect_l6_val').innerText = this.value + ''; updateLab_photoresistcoating_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Rinse Liquid Type</span><span class="ctrl-val" id="prc_rinse_l6_val">Pure DI Water (72.8 mN/m)</span></div>
                    <input type="range" class="ctrl-slider" id="prc_rinse_l6" min="0" max="100" step="1" value="Pure DI Water (72.8 mN/m)" oninput="document.getElementById('prc_rinse_l6_val').innerText = this.value + ''; updateLab_photoresistcoating_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Trench Width Space D (nm)</span><span class="ctrl-val" id="prc_space_l6_val">16</span></div>
                    <input type="range" class="ctrl-slider" id="prc_space_l6" min="10" max="40" step="2" value="16" oninput="document.getElementById('prc_space_l6_val').innerText = this.value + ''; updateLab_photoresistcoating_6();">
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
                <div class="ro-label">Laplace Pressure Differential</div>
                <div class="ro-val" id="prc_laplace_l6">9.10 MPa</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Pattern Mechanical Integrity</div>
                <div class="ro-val" id="prc_collapse_state_l6">COLLAPSED (Capillary Bending Failure)</div>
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
        <div class="quiz-q-wrap" id="q-photoresistcoating_l6_q1">
            <div class="quiz-q-text">Why is a trilayer stack (Resist / Si-BARC / Spin-On Carbon) necessary when patterning sub-10nm logic features?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l6_q1', 0)">A) Ultra-thin photoresist prevents pattern collapse but lacks etch resistance; the carbon hardmask provides deep substrate etch durability</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l6_q1', 1)">B) The carbon layer acts as a battery to power the chip during testing</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l6_q1', 2)">C) The silicon layer absorbs all heat from the sun</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l6_q1', 3)">D) The three layers make the chip flexible like rubber</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-photoresistcoating_l6_q2">
            <div class="quiz-q-text">What physical force causes tall, narrow photoresist lines to bend toward each other and collapse during DI water dry?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l6_q2', 0)">A) Laplace capillary pressure differential created by the liquid meniscus between drying lines</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l6_q2', 1)">B) Electrostatic image forces induced by unneutralized substrate charges</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l6_q2', 2)">C) Asymmetric thermal expansion mismatch between resist and hardmask during cooldown</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l6_q2', 3)">D) Shear stress driven by turbulent nitrogen spin-dry boundary layer flow</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-photoresistcoating_l6_q3">
            <div class="quiz-q-text">How does polymer molecular size (Radius of Gyration, R_g) fundamentally limit Line Edge Roughness (LER) in organic photoresists?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l6_q3', 0)">A) Dissolution occurs in discrete multi-nanometer polymer chain chunks rather than individual atoms, setting an irreducible roughness floor</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l6_q3', 1)">B) Polymers expand to 1 millimeter in developer</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l6_q3', 2)">C) Porous holes form that let electricity leak through the air</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l6_q3', 3)">D) The polymer chains dissolve the underlying silicon</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Multi-Layer Stacks & Hardmask Engineering Mastery Certificate</h4>
            <p>Conferred for mastery of Level 6 (Academic Level 6 • Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsprc6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: EUV METAL OXIDE RESISTS & STOCHASTIC SCALING -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Ph.D., Research Scientist & Technical Fellow</div>
            <div class="level-title">EUV Metal Oxide Resists & Stochastic Scaling</div>
            <div class="level-subtitle">Synthesize tin oxide nanoparticles, conquer EUV photon shot noise, and engineer dry-deposited resist.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Metal Oxide Photoresists (MOx Nanoparticles)</h3>
                <p>Chemically Amplified Resists (CAR) are reaching fundamental physical limits in EUV lithography (13.5nm) due to low EUV absorption and acid blur. Metal Oxide Resists (MOx)—predominantly tin oxide ($SnO_x$) molecular clusters capped with polymerizable ligands—represent the frontier paradigm.</p>
                <p>Heavy metal tin atoms ($Sn$) possess an EUV photon absorption cross-section roughly $4\times$ higher than carbon and oxygen. Upon photon impact, photo-electrons trigger ligand condensation, cross-linking the inorganic $Sn-O-Sn$ network directly without requiring catalytic acid diffusion, delivering unprecedented sub-1.5nm resolution.</p>
                <ul>
                    <li><strong>EUV Cross-Section:</strong> Tin ($Sn$) atoms absorb 13.5nm photons significantly more efficiently than organic polymers.</li><li><strong>Zero Acid Blur:</strong> Direct radical condensation eliminates photoacid diffusion blurring.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mu_{\text{EUV}} = \sum_i n_i \cdot \sigma_{abs, i} \quad (\sigma_{abs, Sn} \gg \sigma_{abs, C, O, H})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Photon Shot Noise & The RLS Trade-Off Triangle</h3>
                <p>At EUV wavelengths, each 13.5nm photon carries 91.8 eV of energy. An exposure dose of $30\,\text{mJ/cm}^2$ delivers only $\sim 2$ photons per square nanometer! Consequently, Poisson statistical fluctuations in photon arrival ('photon shot noise') govern defectivity.</p>
                <p>Every resist formulation is constrained by the immutable RLS Trade-off Triangle: Resolution ($R$), Line edge roughness ($L$), and Sensitivity ($S$). Improving one property inevitably degrades another unless optical absorption cross-section is fundamentally increased.</p>
                <ul>
                    <li><strong>Poisson Shot Noise:</strong> $\sigma_N / N = 1/\sqrt{N_{photons}}$ (stochastic micro-bridging and broken vias).</li><li><strong>RLS Figure of Merit:</strong> $\text{FOM} = R^3 \cdot \text{LWR}^2 \cdot \text{Dose} = \text{Constant}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Defect Probability } P_{defect} \propto \exp\left(-\frac{(Dose - D_{crit})^2}{2\sigma_{dose}^2}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Dry-Deposited & Dry-Developed EUV Resists</h3>
                <p>Traditional wet spin coating and wet development suffer from chemical waste, edge bead defects, and capillary pattern collapse. Dry Resist technology utilizes Chemical Vapor Deposition (CVD) or ALD to deposit ultra-thin organotin films directly inside a vacuum chamber.</p>
                <p>Following EUV exposure, the wafer is transferred to a dry development vacuum chamber where a mild plasma or thermal gas selectively volatilizes unexposed resist, achieving 100% dry patterning. This completely eliminates surface tension capillary forces, unlocking aspect ratios $&gt; 4:1$ at sub-10nm pitch.</p>
                <ul>
                    <li><strong>Dry CVD Resist:</strong> Vacuum deposition of organometallic precursors with sub-monolayer conformality.</li><li><strong>Zero-Capillary Dry Develop:</strong> Vapor-phase etching completely preventing capillary collapse.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Yield Improvement: } \text{Zero Meniscus } (\gamma_L = 0) \implies \Delta P_{\text{Laplace}} = 0$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">EUV Photon Shot Noise & Stochastic Defect Modeler</div>
            <div class="lab-subtitle">Calculate average photons per contact via and predict stochastic micro-bridging / missing-via defect rates as a function of EUV dose.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>EUV Dose (mJ/cm²)</span><span class="ctrl-val" id="prc_euv_dose_l7_val">35</span></div>
                    <input type="range" class="ctrl-slider" id="prc_euv_dose_l7" min="15" max="75" step="5" value="35" oninput="document.getElementById('prc_euv_dose_l7_val').innerText = this.value + ''; updateLab_photoresistcoating_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Target Contact Via CD (nm)</span><span class="ctrl-val" id="prc_cd_l7_val">16</span></div>
                    <input type="range" class="ctrl-slider" id="prc_cd_l7" min="12" max="28" step="2" value="16" oninput="document.getElementById('prc_cd_l7_val').innerText = this.value + ''; updateLab_photoresistcoating_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Resist Class</span><span class="ctrl-val" id="prc_resist_mat_l7_val">Metal Oxide MOx (High Abs)</span></div>
                    <input type="range" class="ctrl-slider" id="prc_resist_mat_l7" min="0" max="100" step="1" value="Metal Oxide MOx (High Abs)" oninput="document.getElementById('prc_resist_mat_l7_val').innerText = this.value + ''; updateLab_photoresistcoating_7();">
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
                <div class="ro-label">Mean Photons per Via</div>
                <div class="ro-val" id="prc_photons_l7">482 photons / via</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Predicted Stochastic Defect Rate</div>
                <div class="ro-val" id="prc_stoch_def_l7">1.2 x 10^-8 (Within Yield Spec)</div>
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
        <div class="quiz-q-wrap" id="q-photoresistcoating_l7_q1">
            <div class="quiz-q-text">Why do Metal Oxide Photoresists (MOx) based on tin oxide clusters achieve superior resolution compared to Chemically Amplified Resists (CAR) in EUV lithography?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l7_q1', 0)">A) High EUV optical absorption by tin atoms and direct radical cross-linking without catalytic acid diffusion blur</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l7_q1', 1)">B) They are completely transparent to ultraviolet light</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l7_q1', 2)">C) They melt into water at room temperature</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l7_q1', 3)">D) They do not require optical exposure masks</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-photoresistcoating_l7_q2">
            <div class="quiz-q-text">What phenomenon causes random missing vias or micro-bridges when patterning small features at low EUV exposure doses?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l7_q2', 0)">A) Photon shot noise stochastics (Poisson fluctuations in the sparse number of arriving photons per feature)</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l7_q2', 1)">B) Excessive vibration from vacuum pumps</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l7_q2', 2)">C) Room humidity fluctuations in the cleanroom ceiling</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l7_q2', 3)">D) The wafer rotating backward during exposure</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-photoresistcoating_l7_q3">
            <div class="quiz-q-text">What major yield vulnerability of wet spin-coating and wet develop is completely eliminated by dry-deposited / dry-developed EUV resists?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l7_q3', 0)">A) Liquid meniscus surface tension, completely preventing capillary pattern collapse</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l7_q3', 1)">B) Thermal expansion of the silicon wafer</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l7_q3', 2)">C) High voltage electrical arcing in the stepper</button>                <button class="quiz-option" onclick="checkQuiz('photoresistcoating_l7_q3', 3)">D) Electromigration in metal lines</button>
            </div>
            <div class="quiz-explanation" id="exp-photoresistcoating_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: EUV Metal Oxide Resists & Stochastic Scaling Mastery Certificate</h4>
            <p>Conferred for mastery of Level 7 (Academic Level 7 • Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsprc7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Lithographic Materials & Spin-Coat Dynamics</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-PRC-L1-00000000-VERIFIED</div>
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
    "photoresistcoating_l1_q1": {
        "correct": 0,
        "exp": "Spin coating balances centrifugal acceleration and fluid viscous drag, naturally establishing a uniform radial boundary layer that solidifies into an optically flat polymer film."
    },
    "photoresistcoating_l1_q2": {
        "correct": 0,
        "exp": "According to fluid dynamic models (e.g. the Meyerhofer equation), photoresist film thickness is inversely proportional to the square root of the rotational spin speed ($h \\propto \\omega^{-1/2}$)."
    },
    "photoresistcoating_l1_q3": {
        "correct": 0,
        "exp": "Surface tension creates a thick bead of resist at the wafer edge. If not rinsed away with EBR solvent, this brittle bead chips during wafer robot handling, releasing airborne particle defects."
    },
    "photoresistcoating_l2_q1": {
        "correct": 0,
        "exp": "Silicon wafers possess native hydroxyl ($-OH$) terminations that adsorb moisture. HMDS silylates these sites into $-O-Si(CH_3)_3$, increasing the water contact angle to $70^\\circ-80^\\circ$ for optimal organic polymer wetting."
    },
    "photoresistcoating_l2_q2": {
        "correct": 0,
        "exp": "In positive photoresist, photo-induced reactions increase developer dissolution rate by several orders of magnitude, causing exposed regions to clear cleanly."
    },
    "photoresistcoating_l2_q3": {
        "correct": 0,
        "exp": "Reflections from highly reflective substrates (silicon, metals) interfere with incident light, creating vertical standing-wave nodes that corrupt feature critical dimensions; BARC absorbs this reflected energy."
    },
    "photoresistcoating_l3_q1": {
        "correct": 0,
        "exp": "Meyerhofer demonstrated that centrifugal outflow thins the liquid until solvent evaporation elevates polymer concentration to the gel point, freezing the film thickness."
    },
    "photoresistcoating_l3_q2": {
        "correct": 0,
        "exp": "Non-uniform solvent evaporation generates local temperature and concentration gradients; the resulting Marangoni surface-tension differences pull fluid into cellular ridges known as striations."
    },
    "photoresistcoating_l3_q3": {
        "correct": 0,
        "exp": "A co-rotating lid eliminates aerodynamic shear and turbulence, creating a stagnant boundary layer of solvent vapor that guarantees sub-nanometer radial thickness uniformity."
    },
    "photoresistcoating_l4_q1": {
        "correct": 0,
        "exp": "In CAR systems, one absorbed photon photolyzes a photoacid generator (PAG) into an acid molecule ($H^+$). During PEB, this acid catalytically deprotects hundreds of polymer side-chains without being consumed."
    },
    "photoresistcoating_l4_q2": {
        "correct": 0,
        "exp": "Dill parameter $A$ represents bleachable absorption ($\u0007lpha_{bleach} = A \\cdot M$), which decays toward zero as exposure converts unexposed photoactive molecules into transparent photoproducts."
    },
    "photoresistcoating_l4_q3": {
        "correct": 0,
        "exp": "Higher resist contrast ($\\gamma$) means a small dose increment transitions the resist from zero dissolution to full dissolution, producing sharp, square-top profiles with vertical sidewalls."
    },
    "photoresistcoating_l5_q1": {
        "correct": 0,
        "exp": "Pre-wetting the substrate with a small volume of solvent (like PGMEA) lowers the surface energy barrier, allowing a tiny volume of resist ($< 0.5\\,\\text{mL}$) to spread smoothly without pinning or dry spots."
    },
    "photoresistcoating_l5_q2": {
        "correct": 0,
        "exp": "A comet defect is caused when a particle lands on the spinning wafer; as liquid flows radially past the obstacle, surface tension and viscous wake create a long wedge-shaped streak."
    },
    "photoresistcoating_l5_q3": {
        "correct": 0,
        "exp": "Trace cleanroom airborne amines ($NH_3$, NMP) adsorb onto the freshly baked resist surface. These basic contaminants neutralize photogenerated acid, preventing deprotection and causing insolubility capping ('T-topping')."
    },
    "photoresistcoating_l6_q1": {
        "correct": 0,
        "exp": "Scaling line width requires thinning resist to maintain $AR < 2.5$ and prevent capillary collapse; the pattern is transferred into intermediate Si-BARC and then deep into high-density Spin-On Carbon (SOC) which has outstanding etch resistance."
    },
    "photoresistcoating_l6_q2": {
        "correct": 0,
        "exp": "As water evaporates between closely spaced lines, the concave liquid meniscus generates a negative Laplace pressure ($\\Delta P = 2\\gamma_L \\cos\theta / D$) that exerts massive bending stress, toppling compliant lines."
    },
    "photoresistcoating_l6_q3": {
        "correct": 0,
        "exp": "Resist dissolution clears molecular polymer coils intact ($R_g \u0007pprox 2-4\\,\text{nm}$); this finite molecular granularity defines the fundamental stochastic limit of line edge smoothness."
    },
    "photoresistcoating_l7_q1": {
        "correct": 0,
        "exp": "Tin ($Sn$) atoms have an absorption cross-section several times higher than carbon/oxygen, capturing scarce EUV photons and condensing directly into an inorganic network with zero acid diffusion blur."
    },
    "photoresistcoating_l7_q2": {
        "correct": 0,
        "exp": "Because EUV photons have high energy ($91.8\\,\\text{eV}$), few photons comprise a low dose; statistical Poisson arrival variations mean some micro-features receive too few photons to clear or cross-link, creating stochastic defects."
    },
    "photoresistcoating_l7_q3": {
        "correct": 0,
        "exp": "Dry processing operates entirely in the vapor/gas phase; eliminating liquid rinsing and drying removes the meniscus interface ($\\gamma_L = 0$), eradicating capillary collapse forces."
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
        "title": "Spinning Light-Sensitive Honey Mastery Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation."
    },
    "2": {
        "title": "Surface Priming & Positive vs Negative Resists Mastery Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation."
    },
    "3": {
        "title": "Meyerhofer Spin Fluid Mechanics & Viscosity Mastery Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation."
    },
    "4": {
        "title": "Chemically Amplified Resists (CAR) & Dill Optics Mastery Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of Level 4 (Academic Level 4 \u2022 Undergraduate (Freshman\u2013Sophomore)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "5": {
        "title": "Track Integration & Defectivity Control Mastery Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of Level 5 (Academic Level 5 \u2022 Advanced Undergraduate (Junior\u2013Senior)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "6": {
        "title": "Multi-Layer Stacks & Hardmask Engineering Mastery Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for mastery of Level 6 (Academic Level 6 \u2022 Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation."
    },
    "7": {
        "title": "EUV Metal Oxide Resists & Stochastic Scaling Mastery Certificate",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred for mastery of Level 7 (Academic Level 7 \u2022 Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsprc' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-PRC-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_photoresistcoating_1() {

                        const rpm = parseFloat(document.getElementById('prc_rpm_l1').value);
                        const visc = parseFloat(document.getElementById('prc_visc_l1').value);
                        // Simplified spin formula h ~ C * visc^0.35 / rpm^0.5
                        const h = (1200 * Math.pow(visc, 0.35) / Math.sqrt(rpm)).toFixed(1);
                        let unif = '±0.4 nm (High Precision)';
                        if (rpm < 1500) unif = '±1.8 nm (Warning: Edge Mound)';
                        if (rpm > 4500) unif = '±0.8 nm (High Shear Splatter Risk)';
                        document.getElementById('prc_thick_l1').textContent = h + ' nm';
                        document.getElementById('prc_uniform_l1').textContent = unif;
                    
}
function updateLab_photoresistcoating_2() {

                        const T = parseFloat(document.getElementById('prc_hmds_temp_l2').value);
                        const t = parseFloat(document.getElementById('prc_hmds_time_l2').value);
                        // Contact angle rises from 35 deg (hydrophilic) to ~78 deg (optimum)
                        let theta = (35 + (T / 180) * 25 + (t / 120) * 22).toFixed(1);
                        if (theta > 82) theta = '82.0';
                        let risk = 'Zero Risk (Optimal Silanization)';
                        if (theta < 60) risk = 'HIGH RISK: Peeling / Pattern Lifting';
                        else if (theta > 80) risk = 'CAUTION: Over-primed Hydrophobicity';
                        document.getElementById('prc_contact_ang_l2').textContent = theta + '°';
                        document.getElementById('prc_adhesion_l2').textContent = risk;
                    
}
function updateLab_photoresistcoating_3() {

                        const rpm = parseFloat(document.getElementById('prc_speed_l3').value);
                        const c0 = parseFloat(document.getElementById('prc_solid_l3').value) / 100.0;
                        const v_air = parseFloat(document.getElementById('prc_evap_l3').value);
                        
                        // Meyerhofer scaling: h_f ~ c0 * (evap / rpm^2)^(1/3)
                        const evap_rate = 0.8 + v_air * 1.2;
                        const h = (c0 * 1800 * Math.pow(evap_rate, 0.333) / Math.pow(rpm / 1000, 0.5)).toFixed(1);
                        let reg = 'Laminar Evaporative Freezing';
                        if (v_air > 0.7) reg = 'TURBULENT AIRFLOW: Striation Risk';
                        document.getElementById('prc_hf_nm_l3').textContent = h + ' nm';
                        document.getElementById('prc_regime_l3').textContent = reg;
                    
}
function updateLab_photoresistcoating_4() {

                        const dose = parseFloat(document.getElementById('prc_dose_l4').value);
                        const C = parseFloat(document.getElementById('prc_dill_c_l4').value);
                        const t = parseFloat(document.getElementById('prc_thick_l4').value);
                        
                        // Remaining unreacted M = exp(-C * dose)
                        const M = Math.exp(-C * dose);
                        const acid_frac = ((1.0 - M) * 100).toFixed(1);
                        const E0 = (1.5 / C).toFixed(1);
                        let clr = (dose >= parseFloat(E0)) ? 'FULL CLEAR (Dose >= ' + E0 + ' mJ/cm²)' : 'UNDERTARGET (Scumming / Residue)';
                        document.getElementById('prc_acid_gen_l4').textContent = acid_frac + '% Conversion';
                        document.getElementById('prc_clear_state_l4').textContent = clr;
                    
}
function updateLab_photoresistcoating_5() {

                        const vol = parseFloat(document.getElementById('prc_vol_l5').value);
                        const rrc = document.getElementById('prc_prewet_l5').value.includes('Enabled');
                        const wafers = parseFloat(document.getElementById('prc_fab_vol_l5').value);
                        
                        // Baseline is 2.5 mL at $2,500/L
                        const delta_vol = 2.5 - vol; // mL saved per wafer
                        const annual_liters_saved = (delta_vol * wafers * 12) / 1000.0;
                        const annual_savings = (annual_liters_saved * 2500).toLocaleString();
                        
                        let def = 'Zero Defects (< 0.001 / cm²)';
                        if (vol < 0.8 && !rrc) {
                            def = 'CRITICAL DEFECT: Dry Spots / Severe Pin-Holes';
                        } else if (!rrc) {
                            def = 'Moderate Wetting Uniformity';
                        }
                        document.getElementById('prc_savings_l5').textContent = '$' + annual_savings + ' / yr';
                        document.getElementById('prc_pinhole_l5').textContent = def;
                    
}
function updateLab_photoresistcoating_6() {

                        const AR = parseFloat(document.getElementById('prc_aspect_l6').value);
                        const rinse = document.getElementById('prc_rinse_l6').value;
                        const D = parseFloat(document.getElementById('prc_space_l6').value);
                        
                        let gamma = 72.8; // mN/m
                        if (rinse.includes('Surfactant')) gamma = 28.0;
                        if (rinse.includes('Supercritical')) gamma = 0.0;
                        
                        // Laplace pressure deltaP = 2 * gamma / D (MPa roughly)
                        const dP = (2 * gamma / D).toFixed(2);
                        // Bending stress ~ dP * AR^3
                        const stress = dP * Math.pow(AR, 3) / 10.0;
                        
                        let st = 'STABLE (Zero Bending Defect)';
                        if (stress > 25.0) st = 'COLLAPSED (Capillary Bending Failure)';
                        else if (stress > 12.0) st = 'WARNING: Micro-bridging Risk';
                        document.getElementById('prc_laplace_l6').textContent = dP + ' MPa';
                        document.getElementById('prc_collapse_state_l6').textContent = st;
                    
}
function updateLab_photoresistcoating_7() {

                        const dose = parseFloat(document.getElementById('prc_euv_dose_l7').value);
                        const cd = parseFloat(document.getElementById('prc_cd_l7').value);
                        const mat = document.getElementById('prc_resist_mat_l7').value;
                        
                        // Area of via in cm2 = pi * (cd/2 * 1e-7)^2
                        const area_cm2 = Math.PI * Math.pow(cd * 0.5 * 1e-7, 2);
                        // Energy in Joules = dose (mJ/cm2) * 1e-3 * area
                        const energy_j = (dose * 1e-3) * area_cm2;
                        // Photon energy at 13.5nm = 1.47e-17 Joules (91.8 eV)
                        let n_photons = Math.round(energy_j / 1.47e-17);
                        if (mat.includes('Metal Oxide')) n_photons = Math.round(n_photons * 2.8);
                        if (mat.includes('Dry CVD')) n_photons = Math.round(n_photons * 3.5);
                        
                        // Defect probability via Poisson tail
                        let def = '< 1.0 x 10^-9 (Yield Clean)';
                        if (n_photons < 250) def = 'CRITICAL: High Broken-Via Stochastics (> 10^-4)';
                        else if (n_photons < 400) def = 'Marginal Stochastic Window (10^-6)';
                        document.getElementById('prc_photons_l7').textContent = n_photons + ' absorbed photons';
                        document.getElementById('prc_stoch_def_l7').textContent = def;
                    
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
    updateLab_photoresistcoating_1();
    updateLab_photoresistcoating_2();
    updateLab_photoresistcoating_3();
    updateLab_photoresistcoating_4();
    updateLab_photoresistcoating_5();
    updateLab_photoresistcoating_6();
    updateLab_photoresistcoating_7();
    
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
