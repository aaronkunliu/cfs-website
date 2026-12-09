<?php
// CFS CFET
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>CFET | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS CFET: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The ultimate 3D CMOS revolution: vertically stacking nFET nanosheets directly on top of pFET nanosheets, slashing standard cell footprint by 50%, monolithic vs sequential 3D integration, high-aspect-ratio vertical etching, dual-work-function metal isolation, through-dielectric vias, and backside power delivery.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/cfet.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="CFET | CFS Masterclasses">
    <meta property="og:description" content="The ultimate 3D CMOS revolution: vertically stacking nFET nanosheets directly on top of pFET nanosheets, slashing standard cell footprint by 50%, monolithic vs sequential 3D integration, high-aspect-ratio vertical etching, dual-work-function metal isolation, through-dielectric vias, and backside power delivery.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/cfet.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/cfet.php" style="color: #76b900; font-weight: 700;">CFET <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Monolithic 3D Stacking, 3T Standard Cells & Dual-Work-Function Metallization
    </div>
    <h1>CFET</h1>
    <p>The ultimate 3D CMOS revolution: vertically stacking nFET nanosheets directly on top of pFET nanosheets, slashing standard cell footprint by 50%, monolithic vs sequential 3D integration, high-aspect-ratio vertical etching, dual-work-function metal isolation, through-dielectric vias, and backside power delivery.</p>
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

<!-- LEVEL 1: THE TRANSISTOR DOUBLE-DECKER BUS -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">The Transistor Double-Decker Bus</div>
            <div class="level-subtitle">Discover how transistors stopped living side-by-side in single-story houses and stacked into two-story double-decker buses to cut chip size in half.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>The Side-by-Side Inverter Problem</h3>
                <p>Every fundamental logic gate inside a computer requires both an N-type transistor (NMOS) and a P-type transistor (PMOS). For over 60 years, these two partner transistors sat side-by-side on the silicon wafer surface.</p>
                <p>Sitting side-by-side consumed massive amounts of wafer land. Worse, engineers had to leave empty safety alleys between them so they wouldn't interfere with each other. Microchips were running out of room to grow!</p>
                <ul>
                    <li><strong>Side-by-Side Sprawl:</strong> NMOS and PMOS lived like neighboring single-story houses.</li><li><strong>Wasted Alleys:</strong> Wide lateral safety margins consumed up to 40% of cell area.</li><li><strong>Scaling Barrier:</strong> Reaching 1nm required a radical architectural rethink.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Planar/GAA Area} = \text{Area}_{\text{NMOS}} + \text{Area}_{\text{PMOS}} + \text{Safety Alley}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Stacking into a Two-Story Transistor</h3>
                <p>If you run out of land in a crowded city like New York or Tokyo, you don't build wider—you build skyscrapers! That is the genius of the Complementary FET (CFET).</p>
                <p>Engineers stack the NMOS transistor directly on the top floor and place the PMOS transistor on the ground floor inside the exact same vertical pillar. In one stroke, the transistor footprint is cut cleanly in half (50% area savings)!</p>
                <ul>
                    <li><strong>Top Floor:</strong> Typically n-channel nanosheets conducting electrons.</li><li><strong>Ground Floor:</strong> Typically p-channel nanosheets conducting holes.</li><li><strong>50% Land Savings:</strong> An entire complementary inverter fits into the space of a single transistor.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CFET Footprint Area} \approx 0.50 \times \text{GAA Footprint Area}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Microscopic Elevators: Connecting the Floors</h3>
                <p>How do you connect the input signal to both floors at once? In a standard logic inverter, the top gate and the bottom gate can share a single continuous vertical metal column.</p>
                <p>Microscopic vertical elevators called Through-Dielectric Vias (TDVs) drop down between the floors to make electrical contact with the ground floor without touching the top floor!</p>
                <ul>
                    <li><strong>Shared Gate Column:</strong> A single vertical gate wraps both the top and bottom nanosheets simultaneously.</li><li><strong>Floor Insulator:</strong> A protective dielectric ceiling separates the top room from the bottom room.</li><li><strong>Vertical Micro-Elevators:</strong> Ultra-narrow metal vias connect each floor to the circuit wiring.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Inverter Logic}: \text{Input Voltage } V_{\text{in}} \xrightarrow{\text{Shared Gate}} \text{Drives Both Floors Simultaneously}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ CFET Lab 1</div>
            <div class="lab-title">Interactive CFET Double-Decker Builder</div>
            <div class="lab-subtitle">Configure sheet width, tier vertical separation, and standard cell track height to calculate cell area savings and compare CFET density against GAA nanosheets.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Nanosheet Width $W_{ns}$ (nm)</span><span class="ctrl-val" id="cfet1_w_val">25 nm</span></div>
                    <input type="range" class="ctrl-slider" id="cfet1_w" min="15" max="45" step="5" value="25" oninput="document.getElementById('cfet1_w_val').innerText = this.value + ' nm'; updateLab_cfet_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cell Height (Tracks)</span><span class="ctrl-val" id="cfet1_tracks_val">4.0 T</span></div>
                    <input type="range" class="ctrl-slider" id="cfet1_tracks" min="3.0" max="6.0" step="0.5" value="4.0" oninput="document.getElementById('cfet1_tracks_val').innerText = this.value + ' T'; updateLab_cfet_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Contacted Poly Pitch (nm)</span><span class="ctrl-val" id="cfet1_pitch_val">42 nm</span></div>
                    <input type="range" class="ctrl-slider" id="cfet1_pitch" min="36" max="54" step="2" value="42" oninput="document.getElementById('cfet1_pitch_val').innerText = this.value + ' nm'; updateLab_cfet_1();">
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
                <div class="ro-label">Inverter Cell Area</div>
                <div class="ro-val" id="cfet1_area">0.0067 µm²</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Area Reduction vs GAA</div>
                <div class="ro-val" id="cfet1_savings">48.5% Area Saved</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Logic Density</div>
                <div class="ro-val" id="cfet1_density">595 MTr/mm²</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 1 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 1 Assessment</div>
            <div class="quiz-title">Level 1 Assessment: CFET Architecture Basics</div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l1_q1">
            <div class="quiz-q-text">What is the revolutionary architectural design that defines a Complementary FET (CFET)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l1_q1', 0)">A) Vertically stacking the nFET transistor directly on top of the pFET transistor within a single 3D pillar</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l1_q1', 1)">B) Painting the silicon wafer in complementary colors</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l1_q1', 2)">C) Connecting transistors using wireless radio antennas</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l1_q1', 3)">D) Placing all transistors inside glass vacuum tubes</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l1_q2">
            <div class="quiz-q-text">Approximately how much standard logic cell surface area does CFET save compared to side-by-side GAA nanosheets?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l1_q2', 0)">A) Approximately 45% to 50% area savings</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l1_q2', 1)">B) Zero percent</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l1_q2', 2)">C) Exactly 1%</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l1_q2', 3)">D) 10,000%</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l1_q3">
            <div class="quiz-q-text">How can a standard CMOS inverter gate be connected simply inside a CFET double-decker stack?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l1_q3', 0)">A) A single continuous vertical gate electrode column wraps around both the bottom and top nanosheets simultaneously</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l1_q3', 1)">B) By running a copper telephone cable outside the computer case</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l1_q3', 2)">C) By waiting for electrons to jump across the room</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l1_q3', 3)">D) Inverters are impossible to build in CFET</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: CFET Architecture Apprentice</h4>
            <p>Conferred for mastering the architectural leap from side-by-side GAA to vertically stacked 3D Complementary FETs (CFET), cell area scaling, and double-decker logic.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscfet1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: MONOLITHIC VS SEQUENTIAL STACKING -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Monolithic vs Sequential Stacking</div>
            <div class="level-subtitle">Explore the two competing manufacturing paradigms: growing all tiers in a single furnace run (Monolithic) versus bonding two separate wafers (Sequential).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Monolithic CFET: One Giant Superlattice</h3>
                <p>In <strong>Monolithic CFET</strong>, all transistor channels are grown in a single continuous epitaxy run inside one vacuum chamber! The recipe grows bottom sacrificial SiGe $\to$ bottom silicon nanosheets $	o$ a thick middle dielectric isolation layer $	o$ top sacrificial SiGe $	o$ top silicon nanosheets.</p>
                <p>The supreme advantage is <strong>Self-Aligned Lithography</strong>: both tiers are etched in the exact same photolithography step, guaranteeing sub-nanometer overlay accuracy without any mechanical wafer bonding error!</p>
                <ul>
                    <li><strong>Single Superlattice Epitaxy:</strong> 8 to 10 alternating layers grown in one seamless CVD run.</li><li><strong>Automatic Self-Alignment:</strong> Top and bottom tiers share the exact same lithography mask.</li><li><strong>Processing Challenge:</strong> Extremely tall 3D structures require ultra-deep plasma etching.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Monolithic Stack}: [\text{SiGe/Si}]_{\text{bot}} + \text{Dielectric Barrier} + [\text{SiGe/Si}]_{\text{top}} \quad\text{(Grown on 1 wafer)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Sequential CFET: Layer Transfer & Low-Temp Bonding</h3>
                <p>In <strong>Sequential CFET</strong>, the bottom transistor tier is completely fabricated first on wafer A. A second wafer B is then bonded face-down using low-temperature direct oxide bonding ($SiO_2-SiO_2$).</p>
                <p>The bulk of wafer B is sliced away using the hydrogen-implantation 'Smart Cut' technique, leaving a pristine 50nm silicon film. The top tier is then fabricated on this new layer.</p>
                <ul>
                    <li><strong>Independent Optimization:</strong> Bottom tier (pFET) and top tier (nFET) can use completely different channel materials (e.g. Ge for pFET, Si for nFET).</li><li><strong>Thermal Budget Bottleneck:</strong> Top-tier processing temperatures must remain below $450^\circ\text{C}$ so bottom-tier interconnects don't melt.</li><li><strong>Overlay Alignment Error:</strong> Wafer-to-wafer mechanical bonding introduces $10\text{–}20\ \text{nm}$ overlay error.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sequential Overlay Budget}: \sigma_{\text{overlay}} \approx 12\text{–}18\ \text{nm} \quad\text{(Limits track height scaling)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>3-Track (3T) Standard Cell Revolution</h3>
                <p>Standard cell height is measured in 'tracks' (metal line routing pitches). Planar transistors required 9T or 10T cells. FinFETs compressed cells to 7.5T and 6T. GAA nanosheets reached 5T.</p>
                <p>CFET achieves the holy grail of cell layout: <strong>3-Track (3T) and 4-Track (4T) Standard Cells</strong>! Because n and p are stacked vertically, the cell height only needs enough room for power rails and a single signal pin, packing over 600 million transistors per square millimeter.</p>
                <ul>
                    <li><strong>Track Height Drop:</strong> Cell height drops from $130\ \text{nm}$ (5T) down to $72\text{–}80\ \text{nm}$ (3T).</li><li><strong>Ultra-Dense Cache:</strong> SRAM bitcell area scales below $0.015\ \mu\text{m}^2$, doubling on-die cache capacity.</li><li><strong>Routing Challenges:</strong> Requires advanced Backside Power Delivery to relieve pin access bottlenecks.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cell Height}_{3T} = 3 \times \text{Metal Pitch} = 3 \times 24\ \text{nm} = 72\ \text{nm}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ CFET Lab 2</div>
            <div class="lab-title">Monolithic vs Sequential CFET Fab Comparator</div>
            <div class="lab-subtitle">Compare monolithic single-wafer epitaxy against sequential wafer bonding across thermal budget constraints, overlay alignment error, and manufacturing cost index.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Stacking Methodology</span><span class="ctrl-val" id="cfet2_method_val">1 (1=Monolithic, 2=Sequential)</span></div>
                    <input type="range" class="ctrl-slider" id="cfet2_method" min="1" max="2" step="1" value="1" oninput="document.getElementById('cfet2_method_val').innerText = this.value + ' (1=Monolithic, 2=Sequential)'; updateLab_cfet_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Litho Overlay Error (nm)</span><span class="ctrl-val" id="cfet2_overlay_val">3 nm</span></div>
                    <input type="range" class="ctrl-slider" id="cfet2_overlay" min="1" max="20" step="1" value="3" oninput="document.getElementById('cfet2_overlay_val').innerText = this.value + ' nm'; updateLab_cfet_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Top-Tier Process Temp (°C)</span><span class="ctrl-val" id="cfet2_temp_val">750 °C</span></div>
                    <input type="range" class="ctrl-slider" id="cfet2_temp" min="400" max="900" step="50" value="750" oninput="document.getElementById('cfet2_temp_val').innerText = this.value + ' °C'; updateLab_cfet_2();">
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
                <div class="ro-label">Tier-to-Tier Alignment</div>
                <div class="ro-val" id="cfet2_align">Sub-nm Self-Aligned</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Bottom Tier Health</div>
                <div class="ro-val" id="cfet2_thermal">Intact (Single Front-End)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Minimum Cell Height</div>
                <div class="ro-val" id="cfet2_min_tracks">3.0 Tracks (3T Capable)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Fab Scalability</div>
                <div class="ro-val" id="cfet2_verdict">Optimal for High-Volume Logic</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 2 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 2 Assessment</div>
            <div class="quiz-title">Level 2 Assessment: Stacking Paradigms & 3T Scaling</div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l2_q1">
            <div class="quiz-q-text">What is the key technological advantage of Monolithic CFET over Sequential CFET?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l2_q1', 0)">A) Both bottom and top tiers are patterned by the same lithography mask, providing automatic self-alignment without mechanical wafer bonding errors</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l2_q1', 1)">B) Monolithic CFET can be manufactured on ordinary paper</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l2_q1', 2)">C) Monolithic CFET runs at absolute zero without power</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l2_q1', 3)">D) Monolithic CFET does not require silicon crystal</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l2_q2">
            <div class="quiz-q-text">What is the critical thermal budget constraint in Sequential CFET fabrication?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l2_q2', 0)">A) Top-tier processing temperatures must remain below ~450°C to prevent melting or degrading the metal interconnects already fabricated in the bottom tier</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l2_q2', 1)">B) The wafer must be kept at 5,000°C for three weeks</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l2_q2', 2)">C) The fab cleanroom must be frozen to -50°C</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l2_q2', 3)">D) Sequential CFET has zero temperature constraints</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l2_q3">
            <div class="quiz-q-text">How many metal routing tracks define the height of an ultra-dense CFET standard logic cell?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l2_q3', 0)">A) 3 tracks (3T) to 4 tracks (4T)</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l2_q3', 1)">B) 15 tracks</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l2_q3', 2)">C) 50 tracks</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l2_q3', 3)">D) Zero tracks</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: CFET Integration Specialist</h4>
            <p>Conferred for demonstrating competence in monolithic superlattice self-alignment, sequential layer transfer thermal boundaries, and 3-track standard cell layout geometry.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscfet2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: HIGH-ASPECT-RATIO ETCH & MIDDLE DIELECTRIC ISOLATION -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">High-Aspect-Ratio Etch & Middle Dielectric Isolation</div>
            <div class="level-subtitle">Master the physics of etching 20:1 vertical nano-towers through multi-layer superlattices and forming the Middle Dielectric Isolation (MDI) layer.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Carving 20:1 High-Aspect-Ratio Vertical Towers</h3>
                <p>In a monolithic CFET, the starting superlattice stack contains 8 to 10 layers (alternating Si and SiGe) standing over $150\ \text{nm}$ tall, with a fin width of only $15\text{–}20\ \text{nm}$. This requires an aspect ratio exceeding $10:1$ to $15:1$!</p>
                <p>Reactive Ion Etching (RIE) must carve perfectly vertical sidewalls without tapering (where the bottom is wider than the top) or bowing (barrel distortion in the middle). Halocarbon plasma chemistry ($HBr/Cl_2/O_2$) with pulsed bias voltage is tuned to balance chemical passivation with directional ion bombardment.</p>
                <ul>
                    <li><strong>Sidewall Taper Control:</strong> Taper angle must be $&gt; 89.0^\circ$ to prevent bottom nanosheets from becoming oversized.</li><li><strong>Passivation Layer Balance:</strong> Thin chlorosilicon oxide ($SiO_xCl_y$) protects sidewalls from isotropic radical attack.</li><li><strong>Cryogenic Plasma Etching:</strong> Operating the wafer chuck at $-60^\circ\text{C}$ freezes spontaneous chemical etching, yielding near-perfect vertical profiles.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Etch Aspect Ratio}: AR = \frac{H_{\text{total}}}{W_{\text{fin}}} = \frac{160\ \text{nm}}{15\ \text{nm}} \approx 10.7:1 \quad\text{(Profile Angle } \theta \ge 89.2^\circ\text{)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Middle Dielectric Isolation (MDI) Engineering</h3>
                <p>Between the bottom tier (pFET) and top tier (nFET), there must be a robust insulating ceiling: the <strong>Middle Dielectric Isolation (MDI)</strong> layer. Without MDI, current would leak between the two tiers, destroying the logic inverter.</p>
                <p>MDI is formed by inserting a thicker sacrificial $\text{SiGe}$ layer (higher Ge fraction, e.g. $45\%$ Ge vs $25\%$ Ge in the channel sacrificial layers) or an epitaxial silicon-carbide/germanium layer. During processing, this layer is selectively pulled back and replaced with a low-k dielectric ($SiO_2$ or $SiOCN$).</p>
                <ul>
                    <li><strong>Differential Germanium Content:</strong> Allows the MDI layer to be etched and filled independently of the channel sheets.</li><li><strong>MDI Thickness:</strong> Must be $15\text{–}25\ \text{nm}$ thick to withstand operating voltages without dielectric breakdown.</li><li><strong>Tier Isolation Leakage:</strong> Suppresses inter-tier parasitic leakage to $&lt; 10^{-12}\ \text{A/}\mu\text{m}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{MDI}} = \frac{V_{DD}}{T_{\text{MDI}}} = \frac{0.75\ \text{V}}{20\ \text{nm}} \approx 0.375\ \text{MV/cm} \ll E_{\text{breakdown}} \ (8\ \text{MV/cm})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Self-Aligned Two-Tier Source/Drain Formation</h3>
                <p>Once the nanosheet channels are defined, the source/drain cavities must be filled with epitaxial material: boron-doped $SiGe$ for the bottom pFET and phosphorus-doped silicon ($Si:P$) for the top nFET.</p>
                <p>Foundries use a two-step epitaxial sequence: the bottom tier is grown first, planarized, capped with an oxide isolation layer, and then the top-tier cavities are etched and filled with n-type epitaxy.</p>
                <ul>
                    <li><strong>pFET Bottom Epitaxy:</strong> In-situ boron-doped $Si_{0.5}Ge_{0.5}$ grown at $650^\circ\text{C}$.</li><li><strong>Inter-Tier S/D Isolation:</strong> Dielectric plug separates bottom S/D from top S/D to prevent vertical shorts.</li><li><strong>nFET Top Epitaxy:</strong> Phosphorus-doped $Si:P$ with active dopant concentration $&gt; 2 \times 10^{21}\ \text{cm}^{-3}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{S/D Stacking}: \text{Substrate} \to \text{SiGe:B (pFET)} \to \text{Dielectric Isolation Plug} \to \text{Si:P (nFET)}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ CFET Lab 3</div>
            <div class="lab-title">CFET High-Aspect-Ratio Etch & MDI Profiler</div>
            <div class="lab-subtitle">Vary etch profile sidewall angle, MDI dielectric thickness, and sacrificial Ge percentage to analyze bottom sheet distortion and inter-tier electrical isolation.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Etch Sidewall Angle θ (°)</span><span class="ctrl-val" id="cfet3_taper_val">89.5 °</span></div>
                    <input type="range" class="ctrl-slider" id="cfet3_taper" min="87.0" max="90.0" step="0.5" value="89.5" oninput="document.getElementById('cfet3_taper_val').innerText = this.value + ' °'; updateLab_cfet_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>MDI Thickness $T_{MDI}$ (nm)</span><span class="ctrl-val" id="cfet3_mdi_val">20 nm</span></div>
                    <input type="range" class="ctrl-slider" id="cfet3_mdi" min="10" max="35" step="5" value="20" oninput="document.getElementById('cfet3_mdi_val').innerText = this.value + ' nm'; updateLab_cfet_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>MDI Ge Contrast (Δ% Ge)</span><span class="ctrl-val" id="cfet3_ge_diff_val">20 % Ge</span></div>
                    <input type="range" class="ctrl-slider" id="cfet3_ge_diff" min="10" max="30" step="5" value="20" oninput="document.getElementById('cfet3_ge_diff_val').innerText = this.value + ' % Ge'; updateLab_cfet_3();">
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
                <div class="ro-label">Top vs Bottom Width Mismatch</div>
                <div class="ro-val" id="cfet3_delta_w">1.4 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">MDI Electric Field</div>
                <div class="ro-val" id="cfet3_emdi">0.38 MV/cm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Inter-Tier Leakage</div>
                <div class="ro-val" id="cfet3_leak">0.04 pA/µm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Etch Profile Status</div>
                <div class="ro-val" id="cfet3_profile">Pristine Vertical Profile</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 3 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 3 Assessment</div>
            <div class="quiz-title">Level 3 Assessment: HAR Etching & Middle Isolation</div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l3_q1">
            <div class="quiz-q-text">What physical problem occurs if the plasma etch sidewall taper angle is significantly less than 89° (e.g. 87°) in a monolithic CFET stack?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l3_q1', 0)">A) The bottom tier nanosheets become significantly wider than the top tier nanosheets, causing severe electrical mismatch between nFET and pFET</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l3_q1', 1)">B) The plasma turns into molten lead</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l3_q1', 2)">C) The silicon wafer becomes magnetic</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l3_q1', 3)">D) The transistor immediately explodes under UV light</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l3_q2">
            <div class="quiz-q-text">What is the primary function of the Middle Dielectric Isolation (MDI) layer in a CFET stack?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l3_q2', 0)">A) To provide electrical isolation between the bottom tier (pFET) and top tier (nFET), preventing vertical leakage current between the devices</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l3_q2', 1)">B) To reflect laser light into the cleanroom ceiling</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l3_q2', 2)">C) To melt during transistor operation to solder the wires</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l3_q2', 3)">D) To add weight to the silicon chip so it stays in place</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l3_q3">
            <div class="quiz-q-text">How is the sacrificial MDI layer selectively removed and replaced without etching the sacrificial channel SiGe layers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l3_q3', 0)">A) By engineering a higher germanium fraction (e.g. 45% Ge in MDI vs 25% Ge in channel SiGe), providing differential chemical etch selectivity</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l3_q3', 1)">B) By peeling the MDI layer off with adhesive tape</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l3_q3', 2)">C) By hitting the wafer with ultrasonic hammer vibrations</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l3_q3', 3)">D) By shining blue light exclusively on the middle layer</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: CFET Nanofabrication Engineer</h4>
            <p>Conferred for mastering 20:1 high-aspect-ratio reactive ion etching physics, Middle Dielectric Isolation (MDI) integration, and two-tier source/drain epitaxy.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscfet3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: ELECTROSTATIC COUPLING & DUAL-WORK-FUNCTION METALLIZATION -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate</div>
            <div class="level-title">Electrostatic Coupling & Dual-Work-Function Metallization</div>
            <div class="level-subtitle">Formulate shared-gate versus split-gate electrostatics, dual-work-function metal vertical patterning, and inter-tier parasitic coupling capacitance.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Shared Gate vs Split Gate Electrostatics</h3>
                <p>CFET standard cells utilize two distinct gate configurations: <strong>Shared Gate</strong> (where a single vertical metal column drives both bottom and top tiers simultaneously, ideal for inverters) and <strong>Split Gate</strong> (where the gate column is cut in half by a dielectric plug, allowing independent control of top and bottom gates).</p>
                <p>Split gate is essential for complex logic gates like NAND, NOR, and multiplexers where the NMOS and PMOS gates require different logic inputs ($A, B, C$). Cutting the vertical gate metal inside a $20\ \text{nm}$ inter-tier gap requires self-aligned metal recess etching.</p>
                <ul>
                    <li><strong>Shared Gate (Common Input):</strong> Minimum footprint and zero interconnect overhead for CMOS inverters and buffers.</li><li><strong>Split Gate (Independent Inputs):</strong> Dielectric cut breaks electrical continuity between top and bottom gate electrodes.</li><li><strong>Self-Aligned Gate Cut:</strong> Precise anisotropic chemical recess using the MDI layer as an etch-stop indicator.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Shared Gate}: V_G(\text{top}) = V_G(\text{bot}) = V_{\text{in}} \quad\Big|\quad \text{Split Gate}: V_G(\text{top}) = V_A, \ V_G(\text{bot}) = V_B$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Dual-Work-Function Vertical Metallization</h3>
                <p>An NMOS transistor requires an n-type work-function metal ($\Phi_M \approx 4.1\text{–}4.3\ \text{eV}$, like $\text{TiAlC}$), while a PMOS transistor requires a p-type work-function metal ($\Phi_M \approx 4.8\text{–}5.0\ \text{eV}$, like $\text{TiN}$).</p>
                <p>In CFET, these two opposing metals must be deposited within the same vertical column separated by only 20nm of MDI! Foundries deposit p-metal everywhere, mask the top tier with a protective carbon/organic planarization layer (OPL), etch the p-metal out of the top tier, and then deposit n-metal across the top.</p>
                <ul>
                    <li><strong>Deep Nanocavity Masking:</strong> High-precision organic planarization layer fill and recess.</li><li><strong>Selective Metal Stripping:</strong> Chemically selective stripping of TiN without attacking high-k dielectric.</li><li><strong>Vertical Boundary Alignment:</strong> The transition boundary between n-metal and p-metal must align perfectly within the MDI layer.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta \Phi_M = \Phi_{\text{pFET}} - \Phi_{\text{nFET}} \approx 4.9\ \text{eV} - 4.2\ \text{eV} = 0.7\ \text{eV}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Inter-Tier Parasitic Coupling Capacitance ($C_{top-bot}$)</h3>
                <p>Because the bottom pFET and top nFET are stacked vertically in close proximity ($T_{\text{MDI}} \approx 20\ \text{nm}$), electrostatic fringing fields couple the two tiers together, creating an inter-tier parasitic capacitance $C_{\text{top-bot}}$.</p>
                <p>When the top tier switches rapidly, capacitive cross-talk injects noise voltage into the bottom tier channel. Minimizing $C_{\text{top-bot}}$ requires keeping the dielectric constant of the MDI layer as low as possible ($\kappa_{\text{MDI}} &lt; 3.5$) and maximizing tier separation without causing excessive aspect ratio penalty.</p>
                <ul>
                    <li><strong>Miller Coupling Cross-Talk:</strong> Dynamic voltage spikes induced on unswitched nodes: $\Delta V = V_{DD} \frac{C_{\text{top-bot}}}{C_{\text{total}}}$.</li><li><strong>Low-k MDI Materials:</strong> Porous $SiCOH$ or ultra-low-k air gaps between tiers.</li><li><strong>Capacitive Load Penalty:</strong> $C_{\text{top-bot}}$ adds up to $15\%$ to the total gate capacitance load.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{\text{top-bot}} = \kappa_{\text{MDI}} \varepsilon_0 \frac{A_{\text{overlap}}}{T_{\text{MDI}}} \quad [\text{fF}]$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ CFET Lab 4</div>
            <div class="lab-title">CFET Shared vs Split Gate Electrostatics Simulator</div>
            <div class="lab-subtitle">Simulate gate configuration (Shared vs Split), MDI dielectric constant, and tier separation to evaluate inverter delay, noise margin, and cross-talk voltage.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Configuration</span><span class="ctrl-val" id="cfet4_mode_val">1 (1=Shared Inverter, 2=Split Independent)</span></div>
                    <input type="range" class="ctrl-slider" id="cfet4_mode" min="1" max="2" step="1" value="1" oninput="document.getElementById('cfet4_mode_val').innerText = this.value + ' (1=Shared Inverter, 2=Split Independent)'; updateLab_cfet_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>MDI Dielectric $\kappa$</span><span class="ctrl-val" id="cfet4_kmdi_val">3.9 k</span></div>
                    <input type="range" class="ctrl-slider" id="cfet4_kmdi" min="2.0" max="7.0" step="0.5" value="3.9" oninput="document.getElementById('cfet4_kmdi_val').innerText = this.value + ' k'; updateLab_cfet_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>MDI Separation (nm)</span><span class="ctrl-val" id="cfet4_tmdi_val">20 nm</span></div>
                    <input type="range" class="ctrl-slider" id="cfet4_tmdi" min="15" max="35" step="5" value="20" oninput="document.getElementById('cfet4_tmdi_val').innerText = this.value + ' nm'; updateLab_cfet_4();">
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
                <div class="ro-label">Inter-Tier Cap $C_{\text{top-bot}}$</div>
                <div class="ro-val" id="cfet4_ctb">0.086 fF</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Cross-Talk Noise Spike</div>
                <div class="ro-val" id="cfet4_xtalk">18 mV (Safe)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Inverter Delay $t_{pd}$</div>
                <div class="ro-val" id="cfet4_tpd">0.72 ps</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Noise Margin $N_M$</div>
                <div class="ro-val" id="cfet4_nm">285 mV</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 4 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 4 Assessment</div>
            <div class="quiz-title">Level 4 Assessment: Vertical Metallization & Coupling</div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l4_q1">
            <div class="quiz-q-text">When is a 'Split Gate' configuration required in CFET standard logic design?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l4_q1', 0)">A) For multi-input logic gates like NAND and NOR where the top and bottom transistors must receive different independent input signals</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l4_q1', 1)">B) Only when the chip is disconnected from electricity</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l4_q1', 2)">C) When transistors are fabricated on curved wafers</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l4_q1', 3)">D) Split gate is used to physically split the chip in half</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l4_q2">
            <div class="quiz-q-text">How are two different work function metals (p-metal for pFET, n-metal for nFET) patterned inside a single continuous vertical column?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l4_q2', 0)">A) By depositing p-metal, masking the bottom tier with an organic planarization layer recess, selectively etching p-metal from the top tier, and depositing n-metal</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l4_q2', 1)">B) By spraying colored liquid dye through a stencil</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l4_q2', 2)">C) By using two different soldering irons</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l4_q2', 3)">D) Metals automatically choose their work function based on temperature</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l4_q3">
            <div class="quiz-q-text">What physical parameter dictates the magnitude of inter-tier cross-talk noise between stacked CFET transistors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l4_q3', 0)">A) The inter-tier parasitic capacitance C_top-bot, governed by the dielectric constant kappa and thickness of the MDI layer</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l4_q3', 1)">B) The speed of sound in the cleanroom air</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l4_q3', 2)">C) The volume of the computer speakers</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l4_q3', 3)">D) The color of the computer motherboard</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: CFET Device & Metallization Physicist</h4>
            <p>Conferred for rigorous mathematical derivation of shared vs split gate electrostatics, vertical dual-work-function metallization, and inter-tier parasitic capacitance modeling.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscfet4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: THROUGH-DIELECTRIC VIAS & BACKSIDE POWER CO-INTEGRATION -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Master's</div>
            <div class="level-title">Through-Dielectric Vias & Backside Power Co-Integration</div>
            <div class="level-subtitle">Architect 3D interconnect routing, Through-Dielectric Vias (TDV), and the mandatory synergy between CFET and Backside Power Delivery Networks (BSPDN).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>The 3D Pin Access & Routing Congestion Crisis</h3>
                <p>While CFET solves transistor area by cutting cell footprint by $50\%$, it creates a terrifying new bottleneck: <strong>Pin Access Congestion</strong>. You now have the exact same number of electrical terminals (source, drain, gate) packed into half the surface area!</p>
                <p>If all connections must be routed exclusively through the top interconnect stack, metal wires become hopelessly congested. Wires cannot reach the bottom-tier transistor terminals without cutting through and shorting the top-tier terminals!</p>
                <ul>
                    <li><strong>Contact Area Halving:</strong> Available top surface contact area drops by $50\%$.</li><li><strong>Blocked Bottom Terminals:</strong> Top-tier source/drain pads block vertical access to bottom-tier pads.</li><li><strong>Routing Blockade:</strong> Standard cell pin access requires a 3D architectural partitioning strategy.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Terminal Density}: D_{\text{pins}} = \frac{N_{\text{terminals}}}{\text{Area}_{\text{cell}}} \xrightarrow{\text{CFET}} 2 \times D_{\text{pins, GAA}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>The Architectural Miracle: CFET + BSPDN Synergy</h3>
                <p>CFET and Backside Power Delivery (BSPDN) are not just two separate technologies—they are an inseparable, mutually dependent marriage! CFET cannot practically function without BSPDN.</p>
                <p>The bottom tier (ground floor) connects its power, ground, and source terminals directly to the <strong>Backside Power Network</strong> via deep buried contacts. The top tier connects its terminals to the <strong>Frontside Interconnect Network</strong>! Power and signal are physically separated by the silicon substrate.</p>
                <ul>
                    <li><strong>Bottom Tier $\to$ Backside:</strong> Bottom pFET source/drain connects directly downward to backside power rails.</li><li><strong>Top Tier $	o$ Frontside:</strong> Top nFET connects upward to traditional BEOL high-speed signal routing.</li><li><strong>Zero Pin Blocking:</strong> Eliminates wire cross-over blockages, unlocking full 3T standard cell density.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{CFET Partitioning}: \begin{cases} \text{Top Tier (nFET)} \longrightarrow \text{Frontside BEOL (Signals)} \\ \text{Bottom Tier (pFET)} \longrightarrow \text{Backside BSPDN (Power } V_{DD}/V_{SS}\text{)} \end{cases}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Through-Dielectric Vias (TDV) & High-Aspect Contacts</h3>
                <p>To route signals from the frontside metal stack down to the bottom tier, foundries etch ultra-narrow <strong>Through-Dielectric Vias (TDVs)</strong> that pass safely through the top tier dielectric isolation without touching the top transistor.</p>
                <p>TDVs require aspect ratios $&gt; 12:1$ with diameter $&lt; 18\ \text{nm}$. They are filled with atomic-layer-deposited ruthenium ($\text{Ru}$) or molybdenum ($\text{Mo}$), which exhibit much lower resistivity than copper at sub-20nm dimensions because their electron mean free path is significantly shorter.</p>
                <ul>
                    <li><strong>High Aspect Ratio ($&gt; 12:1$):</strong> Deep, vertical nano-contacts carved alongside active nanosheets.</li><li><strong>Refractory Ruthenium Fill:</strong> Ru resistivity ($
ho \approx 8\ \mu\Omega\cdot\text{cm}$ at $15\ \text{nm}$) outperforms Cu due to minimal grain-boundary scattering.</li><li><strong>Sub-5nm Alignment Precision:</strong> Self-aligned dielectric collars prevent TDV-to-gate short circuits.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{TDV}} = \rho_{\text{Ru}} \frac{H_{\text{TDV}}}{\pi r_{\text{TDV}}^2} \le 12\ \Omega/\text{via} \quad\text{(vs } > 45\ \Omega\text{ for thin Cu)}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ CFET Lab 5</div>
            <div class="lab-title">CFET 3D Interconnect & Backside Power Optimizer</div>
            <div class="lab-subtitle">Simulate frontside routing tracks, backside power delivery configuration, and Through-Dielectric Via (TDV) diameter to optimize cell pin accessibility and IR droop.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Backside Power Integration</span><span class="ctrl-val" id="cfet5_bspdn_val">2 (1=Frontside Only, 2=CFET + BSPDN)</span></div>
                    <input type="range" class="ctrl-slider" id="cfet5_bspdn" min="1" max="2" step="1" value="2" oninput="document.getElementById('cfet5_bspdn_val').innerText = this.value + ' (1=Frontside Only, 2=CFET + BSPDN)'; updateLab_cfet_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>TDV Diameter (nm)</span><span class="ctrl-val" id="cfet5_tdv_d_val">16 nm</span></div>
                    <input type="range" class="ctrl-slider" id="cfet5_tdv_d" min="12" max="24" step="2" value="16" oninput="document.getElementById('cfet5_tdv_d_val').innerText = this.value + ' nm'; updateLab_cfet_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Frontside Metal Tracks</span><span class="ctrl-val" id="cfet5_tracks_val">3.5 T</span></div>
                    <input type="range" class="ctrl-slider" id="cfet5_tracks" min="3.0" max="5.0" step="0.5" value="3.5" oninput="document.getElementById('cfet5_tracks_val').innerText = this.value + ' T'; updateLab_cfet_5();">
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
                <div class="ro-label">Pin Accessibility Score</div>
                <div class="ro-val" id="cfet5_pin_score">98% (Uncongested)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">TDV Resistance</div>
                <div class="ro-val" id="cfet5_rtdv">9.4 Ω/via (Ru)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Total IR Voltage Droop</div>
                <div class="ro-val" id="cfet5_ir">12 mV (Optimal)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Routing Feasibility</div>
                <div class="ro-val" id="cfet5_status">3T Layout DRC Clean</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 5 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 5 Assessment</div>
            <div class="quiz-title">Level 5 Assessment: 3D Interconnects & BSPDN Synergy</div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l5_q1">
            <div class="quiz-q-text">Why is Backside Power Delivery (BSPDN) considered an indispensable co-requirement for commercial CFET standard cell scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l5_q1', 0)">A) By routing bottom-tier power connections to the backside of the wafer, BSPDN eliminates top-side pin access congestion and avoids top-tier wires blocking bottom-tier terminals</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l5_q1', 1)">B) BSPDN makes the transistors glow in the dark</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l5_q1', 2)">C) Because electricity can only enter semiconductors through the back</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l5_q1', 3)">D) BSPDN allows the chip to run without heat sinks</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l5_q2">
            <div class="quiz-q-text">What is a Through-Dielectric Via (TDV) in the context of CFET 3D architecture?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l5_q2', 0)">A) An ultra-narrow vertical metallic via that passes through the dielectric isolation of the top tier to contact the bottom tier terminals from above</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l5_q2', 1)">B) A hole drilled through the computer monitor</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l5_q2', 2)">C) A microscopic laser beam used to transmit data</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l5_q2', 3)">D) A cooling pipe carrying liquid freon</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l5_q3">
            <div class="quiz-q-text">Why is ruthenium (Ru) preferred over copper (Cu) for sub-18nm Through-Dielectric Vias (TDVs)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l5_q3', 0)">A) Ruthenium has a much shorter electron mean free path than copper, meaning surface and grain-boundary scattering do not drastically spike its resistivity at nanometer dimensions</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l5_q3', 1)">B) Ruthenium is cheaper than aluminum foil</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l5_q3', 2)">C) Copper dissolves into water vapor at room temperature</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l5_q3', 3)">D) Ruthenium is completely magnetic</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Master of 3D Interconnect & BSPDN Engineering</h4>
            <p>Conferred for mastering CFET 3D pin access architectures, Through-Dielectric Via (TDV) ruthenium metallization, and Backside Power Delivery Network co-integration.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscfet5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: THERMAL STACKING ASYMMETRY & HEAT DISSIPATION MODELING -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Doctoral</div>
            <div class="level-title">Thermal Stacking Asymmetry & Heat Dissipation Modeling</div>
            <div class="level-subtitle">Pioneer phonon transport across middle dielectric interfaces, extreme vertical thermal asymmetry ($R_{th,top} \gg R_{th,bot}$), and wafer warpage mechanics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Vertical Thermal Asymmetry: The Top-Tier Heat Trap</h3>
                <p>In a CFET stack, the bottom pFET sits directly adjacent to the silicon wafer bulk or backside metal power rails, providing a relatively short heat conduction path to the heatsink ($R_{\text{th,bottom}} \approx 18\ \text{K/W}$).</p>
                <p>In contrast, the top nFET is physically isolated from the substrate by the low-thermal-conductivity Middle Dielectric Isolation layer ($k_{\text{MDI}} \approx 0.8\text{–}1.4\ \text{W/m}\cdot\text{K}$) and surrounded by low-k BEOL dielectrics. The top tier is a thermal trap: its operating temperature can surge $35\text{–}50^\circ\text{C}$ hotter than the bottom tier!</p>
                <ul>
                    <li><strong>Thermal Impedance Asymmetry:</strong> $R_{\text{th,top}} \approx 2.5 \times R_{\text{th,bottom}}$, causing severe thermal mismatch.</li><li><strong>Asymmetric Carrier Mobility Degradation:</strong> Phonon scattering degrades top nFET mobility while bottom pFET remains cooler.</li><li><strong>BTI Reliability Imbalance:</strong> Accelerated Negative Bias Temperature Instability (NBTI) and PBTI aging in the hotter tier.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta T_{\text{top}} = P_{\text{top}} R_{\text{th,top}} + P_{\text{bottom}} R_{\text{th,shared}} \quad\implies\quad T_{\text{top}} - T_{\text{bottom}} \ge 35^\circ\text{C}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Phonon Boltzmann Transport Across MDI Interfaces</h3>
                <p>Heat in silicon is carried predominantly by acoustic phonons with mean free paths ranging from $10\ \text{nm}$ to $300\ \text{nm}$. In a $5\ \text{nm}$ nanosheet separated by $20\ \text{nm}$ of amorphous dielectric, diffusive Fourier law heat conduction completely breaks down!</p>
                <p>Phonon transport must be modeled using the <strong>Phonon Boltzmann Transport Equation (BTE)</strong>. Acoustic phonons undergo diffuse boundary scattering and acoustic impedance mismatch at the crystalline $\text{Si} / \text{amorphous MDI}$ interface, creating an intense interfacial thermal boundary resistance (Kapitza Resistance, $R_K$).</p>
                <ul>
                    <li><strong>Diffuse Boundary Scattering:</strong> High-frequency phonons cannot cross the amorphous interface coherently.</li><li><strong>Kapitza Resistance ($R_K$):</strong> Temperature discontinuity $\Delta T = q_{\text{flux}} \cdot R_K$ at each sheet-dielectric interface.</li><li><strong>Ballistic Phonon Choking:</strong> Phonons with wavelengths longer than sheet thickness are cut off from heat conduction.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$q_{\text{heat}} = \int \hbar \omega \cdot v_g(\omega) \cdot \left[f(\omega, T_1) - f(\omega, T_2)\right] \mathcal{T}(\omega)\,d\omega \quad [\text{W/m}^2]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Wafer Bowing & Epitaxial Mismatch Stress</h3>
                <p>Growing a monolithic CFET superlattice requires depositing 8 to 10 alternating layers of $\text{Si}$ and $\text{Si}_{0.7}Ge_{0.3}$ plus a high-Ge MDI layer, totaling over $160\ \text{nm}$ of strained heteroepitaxy across full $300\ \text{mm}$ wafers.</p>
                <p>The cumulative lattice mismatch stress ($\sim 1.2\%$ strain per SiGe layer) exerts enormous bending moments on the wafer. Storke's equation reveals that wafer bowing (curvature) can exceed $120\ \mu\text{m}$, which severely violates the Depth of Focus (DoF $&lt; 20\ \text{nm}$) of High-NA EUV lithography steppers!</p>
                <ul>
                    <li><strong>Wafer Curvature Radius:</strong> $\frac{1}{R} = \frac{6 \sigma_{\text{film}} t_{\text{film}}}{E_{\text{sub}} t_{\text{sub}}^2}$, driving full-wafer mechanical warpage.</li><li><strong>Stress-Balancing Backside Films:</strong> Depositing tensile silicon nitride ($\text{SiN}_x$) on the wafer backside cancels wafer bow.</li><li><strong>Pattern Distortion Overlay:</strong> Nanometer-scale in-plane wafer distortion must be mapped and corrected dynamically by EUV scanners.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wafer Bow}: \delta_{\text{bow}} \approx \frac{3 D^2 \sigma_{\text{epi}} t_{\text{epi}}}{4 E_{\text{wafer}} t_{\text{wafer}}^2} \le 30\ \mu\text{m} \quad\text{(Litho DoF limit)}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ CFET Lab 6</div>
            <div class="lab-title">3D CFET Thermal Dissipation & Stress Warpage Engine</div>
            <div class="lab-subtitle">Simulate top and bottom tier switching powers, MDI thermal conductivity, and total superlattice thickness to model top-tier hotspot temperature and full-wafer bow.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Top Tier Power ($W/mm^2$)</span><span class="ctrl-val" id="cfet6_ptop_val">1.5 W/mm²</span></div>
                    <input type="range" class="ctrl-slider" id="cfet6_ptop" min="0.5" max="2.5" step="0.25" value="1.5" oninput="document.getElementById('cfet6_ptop_val').innerText = this.value + ' W/mm²'; updateLab_cfet_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>MDI Thermal Cond $k_{MDI}$</span><span class="ctrl-val" id="cfet6_kmdi_val">1.1 W/m·K</span></div>
                    <input type="range" class="ctrl-slider" id="cfet6_kmdi" min="0.5" max="2.5" step="0.25" value="1.1" oninput="document.getElementById('cfet6_kmdi_val').innerText = this.value + ' W/m·K'; updateLab_cfet_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Total Epi Thickness (nm)</span><span class="ctrl-val" id="cfet6_tepi_val">160 nm</span></div>
                    <input type="range" class="ctrl-slider" id="cfet6_tepi" min="120" max="200" step="10" value="160" oninput="document.getElementById('cfet6_tepi_val').innerText = this.value + ' nm'; updateLab_cfet_6();">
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
                <div class="ro-label">Top Tier Temperature</div>
                <div class="ro-val" id="cfet6_ttop">104°C</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Bottom Tier Temperature</div>
                <div class="ro-val" id="cfet6_tbot">72°C</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Inter-Tier Thermal Delta</div>
                <div class="ro-val" id="cfet6_dt">+32°C (Asymmetric)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">300mm Wafer Bow</div>
                <div class="ro-val" id="cfet6_bow">24 µm (EUV OK)</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 6 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 6 Assessment</div>
            <div class="quiz-title">Level 6 Assessment: Thermal Asymmetry & Superlattice Stress</div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l6_q1">
            <div class="quiz-q-text">Why does the top tier transistor operate significantly hotter (up to 35-50°C higher) than the bottom tier in a monolithic CFET?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l6_q1', 0)">A) The top tier is thermally isolated from the substrate heat sink by the low-thermal-conductivity Middle Dielectric Isolation (MDI) layer and low-k BEOL dielectrics</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l6_q1', 1)">B) Electrons in the top tier carry thermonuclear energy</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l6_q1', 2)">C) The top tier is struck directly by sunlight in the fab</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l6_q1', 3)">D) Top tier transistors have 1,000 times higher resistance</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l6_q2">
            <div class="quiz-q-text">What physical phenomenon causes classical Fourier law heat conduction to break down in 5nm nanosheets and 20nm MDI layers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l6_q2', 0)">A) The acoustic phonon mean free path in silicon (10-300nm) exceeds layer dimensions, triggering ballistic phonon transport and severe Kapitza boundary resistance</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l6_q2', 1)">B) Heat transforms into cosmic microwave background radiation</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l6_q2', 2)">C) Phonons freeze into ice crystals</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l6_q2', 3)">D) Fourier's equation was only designed for liquids</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l6_q3">
            <div class="quiz-q-text">Why does growing a thick monolithic CFET superlattice (160nm of strained Si/SiGe) cause excessive wafer bowing that threatens EUV lithography?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l6_q3', 0)">A) The cumulative lattice mismatch strain (1.2% per SiGe layer) exerts an integrated bending moment across the 300mm wafer that exceeds the scanner's depth of focus</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l6_q3', 1)">B) The wafer becomes heavier on one side and tips over</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l6_q3', 2)">C) Germanium reacts with room air to form a dense sponge</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l6_q3', 3)">D) Silicon wafers naturally curl into tubes when heated</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Doctor of 3D Nanostructure Thermodynamics & Stress</h4>
            <p>Conferred for pioneering doctoral research in vertical CFET thermal asymmetry modeling, phonon Boltzmann transport across MDI interfaces, and full-wafer stress compensation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscfet6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: SUB-1NM CFET ROADMAP & 2D MONOLAYER TMD STACKING -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Post-Doctoral / Fellow</div>
            <div class="level-title">Sub-1nm CFET Roadmap & 2D Monolayer TMD Stacking</div>
            <div class="level-subtitle">Architect the ultimate physical zenith of silicon microelectronics: CFET scaling at A10 (1nm) and A7 (0.7nm), and the revolutionary integration of 2D monolayer semiconductors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>The Commercial CFET Roadmap: A14, A10, and A7</h3>
                <p>As Gate-All-Around nanosheets reach their scaling wall around the 1.4nm (A14) node, the worldwide semiconductor roadmap transitions fully to CFET. Foundries project commercial high-volume CFET manufacturing starting at the 1.0nm (A10) and 0.7nm (A7) nodes around 2030–2032.</p>
                <p>CFET standard logic achieves over <strong>1 Billion Transistors per Square Millimeter</strong> ($&gt; 1\ \text{GTr/mm}^2$), providing the foundational compute engine required for trillion-parameter autonomous AI models, brain-scale neural simulation, and exascale supercomputing.</p>
                <ul>
                    <li><strong>A10 Node (1.0nm, ~2030):</strong> First-generation monolithic CFET with 4T standard cells and Backside Power.</li><li><strong>A7 Node (0.7nm, ~2032):</strong> Advanced 3T CFET with high-NA EUV ($0.55\ \text{NA}$) single-exposure patterning.</li><li><strong>Density Horizon:</strong> Transistor density exceeds $1.2\ \text{Billion Tr/mm}^2$, a $100,000\times$ increase over 1990.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Logic Density Scaling}: D_{\text{CFET}} = \frac{2 \times 10^6}{\text{CPP} \times \text{Cell Height}} \ge 1.0 \times 10^9\ \text{Tr/mm}^2 \quad\text{(at A10)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>The Ultimate Frontier: 2D Monolayer TMD Channels in CFET</h3>
                <p>Even in CFET, silicon nanosheets cannot be thinned below $\sim 3\ \text{nm}$ without severe quantum confinement mobility degradation and direct source-to-drain tunneling leakage.</p>
                <p>The ultimate successor is <strong>2D Transition Metal Dichalcogenides (TMDs)</strong>: atomically thin semiconductors only 3 atoms thick ($\sim 0.7\ \text{nm}$). In a 2D CFET, monolayer molybdenum disulfide ($\text{MoS}_2$) forms the nFET top tier, while monolayer tungsten diselenide ($\text{WSe}_2$) forms the pFET bottom tier!</p>
                <ul>
                    <li><strong>Atomically Precise Monolayers:</strong> Monolayer $\text{MoS}_2$ ($0.65\ \text{nm}$) exhibits zero dangling bonds and immune to surface roughness.</li><li><strong>Pristine Electrostatic Scalability:</strong> Natural scale length drops below $\lambda &lt; 1.0\ \text{nm}$, enabling gate lengths $L_g \le 5\ \text{nm}$!</li><li><strong>Heterogeneous 2D Complementary Pair:</strong> n-type $\text{MoS}_2$ and p-type $\text{WSe}_2$ synthesize the ultimate sub-0.5nm CMOS engine.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\lambda_{\text{2D-CFET}} = \sqrt{\frac{\varepsilon_{\text{2D}}}{\varepsilon_{\text{ox}}} t_{\text{ox}} t_{\text{2D}}} \approx \sqrt{\frac{4.5}{20} \times 0.8 \times 0.65} \approx 0.34\ \text{nm} \implies L_g \approx 3\text{–}5\ \text{nm}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Synthesis: The 80-Year Transistor Odyssey</h3>
                <p>From John Bardeen and Walter Brattain's crude point-contact germanium transistor in 1947 to shockley's junction, Jean Hoerni's planar oxide, Robert Noyce's IC, Chenming Hu's 3D FinFET, and monolithic 2D CFETs, the transistor represents the greatest intellectual journey in the history of science.</p>
                <p>As a Fellow of CFET Architecture, you command the mastery of 3D atomic engineering: stacking quantum channels in three dimensions, orchestrating electron spins and phonon transport, and steering humanity's computing engine into the post-angstrom era.</p>
                <ul>
                    <li><strong>Generational Continuum:</strong> Point Contact $\to$ Junction $	o$ BJT $	o$ MOSFET $	o$ Planar $	o$ FinFET $	o$ GAA $	o$ CFET $	o$ 2D TMD.</li><li><strong>Thermodynamic Boundaries:</strong> Conquering Boltzmann thermal limits, quantum tunneling, and heat dissipation.</li><li><strong>Fellowship Mandate:</strong> Lead the architecture, fabrication, and physics of the world's most advanced computing platforms.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Historical Transistor Density}: 1\ \text{device (1947)} \longrightarrow 10^{11}\ \text{devices/chip (2025)} \longrightarrow 10^{12}\ \text{devices/chip (2032)}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ CFET Lab 7</div>
            <div class="lab-title">Post-CMOS 2D CFET vs Silicon CFET Scaling Engine</div>
            <div class="lab-subtitle">Benchmark silicon CFET at A10 against 2D monolayer TMD CFET (MoS2/WSe2) at A5 across gate length, natural scale length, static leakage, and dynamic switching energy.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Channel Technology</span><span class="ctrl-val" id="cfet7_mat_val">1 (1=Silicon CFET, 2=2D TMD MoS2/WSe2 CFET)</span></div>
                    <input type="range" class="ctrl-slider" id="cfet7_mat" min="1" max="2" step="1" value="1" oninput="document.getElementById('cfet7_mat_val').innerText = this.value + ' (1=Silicon CFET, 2=2D TMD MoS2/WSe2 CFET)'; updateLab_cfet_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Technology Node</span><span class="ctrl-val" id="cfet7_node_val">2 (1=A14 1.4nm, 2=A10 1.0nm, 3=A5 0.5nm)</span></div>
                    <input type="range" class="ctrl-slider" id="cfet7_node" min="1" max="3" step="1" value="2" oninput="document.getElementById('cfet7_node_val').innerText = this.value + ' (1=A14 1.4nm, 2=A10 1.0nm, 3=A5 0.5nm)'; updateLab_cfet_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Supply Voltage $V_{DD}$ (V)</span><span class="ctrl-val" id="cfet7_vdd_val">0.6 V</span></div>
                    <input type="range" class="ctrl-slider" id="cfet7_vdd" min="0.45" max="0.75" step="0.05" value="0.6" oninput="document.getElementById('cfet7_vdd_val').innerText = this.value + ' V'; updateLab_cfet_7();">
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
                <div class="ro-label">Physical Gate Length $L_g$</div>
                <div class="ro-val" id="cfet7_lg">10 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Logic Density</div>
                <div class="ro-val" id="cfet7_dens">980 MTr/mm²</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Standby Leakage $I_{OFF}$</div>
                <div class="ro-val" id="cfet7_leak">0.12 nA/µm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Scaling Feasibility</div>
                <div class="ro-val" id="cfet7_verdict">A10 Production Target</div>
            </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quiz 7 -->
    <div class="quiz-section">
        <div class="quiz-header">
            <div class="quiz-tag">🎓 Level 7 Assessment</div>
            <div class="quiz-title">Level 7 Assessment: Sub-1nm CFET & 2D Horizons</div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l7_q1">
            <div class="quiz-q-text">What dramatic transistor density milestone does the commercial CFET architecture unlock at the 1.0nm (A10) node?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l7_q1', 0)">A) Over 1 Billion Transistors per Square Millimeter (&gt; 1 GTr/mm²)</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l7_q1', 1)">B) Exactly 1,000 transistors per chip</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l7_q1', 2)">C) Zero transistors per chip</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l7_q1', 3)">D) Transistors can no longer be packed onto silicon</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l7_q2">
            <div class="quiz-q-text">Why do 2D monolayer transition metal dichalcogenides (TMDs like MoS2 and WSe2) outperform ultrathin silicon at gate lengths below 6nm?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l7_q2', 0)">A) 2D TMDs have an atomically abrupt thickness (~0.65nm) with zero surface dangling bonds and heavier effective mass, suppressing direct source-to-drain quantum tunneling</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l7_q2', 1)">B) 2D materials are made of pure gold that conducts better</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l7_q2', 2)">C) 2D materials eliminate gravity inside the transistor</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l7_q2', 3)">D) 2D TMDs do not require gate voltages</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-cfet_l7_q3">
            <div class="quiz-q-text">What is the chronological evolutionary sequence of CMOS transistor architectures spanning the past 60 years and the next 15 years?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('cfet_l7_q3', 0)">A) Planar MOSFET (1960) -&gt; 3D FinFET (2011) -&gt; Gate-All-Around Nanosheet (2024) -&gt; Monolithic CFET (2030) -&gt; 2D Monolayer TMD CFET (2035+)</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l7_q3', 1)">B) Vacuum Tube -&gt; Relay -&gt; Wire -&gt; Resistor</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l7_q3', 2)">C) CFET -&gt; FinFET -&gt; Planar -&gt; Point Contact</button>                <button class="quiz-option" onclick="checkQuiz('cfet_l7_q3', 3)">D) Superconductors -&gt; Planar -&gt; GAA -&gt; Bipolar</button>
            </div>
            <div class="quiz-explanation" id="exp-cfet_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Distinguished 3D CFET Architecture Fellow</h4>
            <p>Conferred for lifetime mastery across the ultimate frontier of 3D Complementary FETs: from monolithic superlattices and Middle Dielectric Isolation to Backside Power Delivery, 1 GTr/mm² scaling, and 2D monolayer TMD post-silicon integration.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfscfet7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished 3D CFET Architecture Fellow</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-CFET-L1-00000000-VERIFIED</div>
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
    "cfet_l1_q1": {
        "correct": 0,
        "exp": "Correct! CFET moves from side-by-side lateral placement to vertical 3D stacking, placing nFET nanosheets directly over pFET nanosheets (or vice versa) in a single compact 3D footprint."
    },
    "cfet_l1_q2": {
        "correct": 0,
        "exp": "Correct! By stacking the nFET directly over the pFET and eliminating the lateral n-to-p isolation keep-out alley, CFET cuts standard logic cell area by approximately 50%."
    },
    "cfet_l1_q3": {
        "correct": 0,
        "exp": "Correct! Because an inverter shares a common gate input for both nFET and pFET, a single vertical gate metal column wraps around both tiers, automatically driving both devices with zero routing overhead."
    },
    "cfet_l2_q1": {
        "correct": 0,
        "exp": "Correct! Monolithic CFET grows the entire superlattice in a single epitaxial run and etches both tiers with one lithography step, providing perfect self-alignment and bypassing mechanical wafer bonding overlay errors."
    },
    "cfet_l2_q2": {
        "correct": 0,
        "exp": "Correct! In sequential integration, bottom-tier transistors and interconnects are already completed. Temperatures above 450\u00b0C would cause copper diffusion, barrier breakdown, and interconnect degradation in the lower tier."
    },
    "cfet_l2_q3": {
        "correct": 0,
        "exp": "Correct! Because nFET and pFET are stacked vertically instead of side-by-side, CFET collapses standard cell height to just 3 tracks (3T) or 4 tracks (4T), down from 5T-6T in horizontal GAA nanosheets."
    },
    "cfet_l3_q1": {
        "correct": 0,
        "exp": "Correct! In a tall 160nm stack, even a 2\u00b0 to 3\u00b0 taper error causes the bottom nanosheets to be 8-10nm wider than the top nanosheets, destroying electrical symmetry and electrostatic gate control in the lower tier."
    },
    "cfet_l3_q2": {
        "correct": 0,
        "exp": "Correct! MDI forms an insulating dielectric barrier (typically 15-25nm of SiO2 or SiOCN) between the bottom pFET and top nFET channels and source/drains, suppressing inter-tier leakage to negligible levels."
    },
    "cfet_l3_q3": {
        "correct": 0,
        "exp": "Correct! Gas-phase chemical etch rates scale exponentially with germanium concentration. A higher Ge percentage (e.g. 45% vs 25%) allows the MDI layer to be selectively etched and replaced with low-k dielectric before channel release."
    },
    "cfet_l4_q1": {
        "correct": 0,
        "exp": "Correct! While inverters share a single input signal, multi-input gates like NAND/NOR require independent gate inputs (e.g. Input A on nFET, Input B on pFET). The vertical gate column must be split by an insulating cut."
    },
    "cfet_l4_q2": {
        "correct": 0,
        "exp": "Correct! Dual-work-function patterning uses selective organic planarization layer (OPL) depth recess to protect the bottom tier while the upper tier is stripped and replaced with the opposing work-function metal."
    },
    "cfet_l4_q3": {
        "correct": 0,
        "exp": "Correct! Inter-tier capacitance C_top-bot = kappa_MDI * eps_0 * Area / T_MDI acts as a capacitive voltage divider. Fast switching on one tier couples noise voltage into the other tier proportional to C_top-bot / C_total."
    },
    "cfet_l5_q1": {
        "correct": 0,
        "exp": "Correct! Stacking nFET over pFET cuts cell footprint in half while retaining the same number of terminal pins. Routing power to the backside and signals to the frontside naturally partitions 3D wiring, preventing fatal pin blockage."
    },
    "cfet_l5_q2": {
        "correct": 0,
        "exp": "Correct! TDVs are deep, high-aspect-ratio vertical contacts that drop down through the top-tier dielectric matrix to connect frontside metal routing tracks directly to bottom-tier source, drain, or gate electrodes."
    },
    "cfet_l5_q3": {
        "correct": 0,
        "exp": "Correct! Copper resistivity explodes at sub-20nm dimensions due to severe electron surface and grain-boundary scattering (mean free path ~39nm). Ruthenium (mean free path ~6nm) maintains low resistivity and requires no high-resistivity liner/barrier."
    },
    "cfet_l6_q1": {
        "correct": 0,
        "exp": "Correct! While the bottom tier is in close thermal contact with the substrate or backside metal rails, the top tier is separated by the amorphous MDI layer (k ~ 1 W/m-K) and encapsulated in low-k BEOL glass, trapping dissipated heat."
    },
    "cfet_l6_q2": {
        "correct": 0,
        "exp": "Correct! Heat-carrying acoustic phonons in silicon have mean free paths up to hundreds of nanometers. When nanostructure thickness is smaller than the phonon mean free path, diffusive Fourier theory fails and transport is governed by boundary-scattering Boltzmann transport."
    },
    "cfet_l6_q3": {
        "correct": 0,
        "exp": "Correct! Strained pseudomorphic SiGe epitaxy introduces compressive film stress. Over a tall 160nm multi-layer stack, the integrated film force exerts large mechanical bending moments (Stoney's equation), causing wafer bow that exceeds the ~20nm Depth of Focus of High-NA EUV."
    },
    "cfet_l7_q1": {
        "correct": 0,
        "exp": "Correct! By vertically stacking nFET over pFET and scaling to 3-track standard cells, CFET pushes logic density beyond 1,000,000,000 transistors per square millimeter at the A10 node."
    },
    "cfet_l7_q2": {
        "correct": 0,
        "exp": "Correct! Ultrathin silicon (<2nm) suffers severe surface roughness scattering and light effective mass tunneling. 2D TMD monolayers are atomically flat, chemically inert, and possess optimal effective mass to suppress direct S-D tunneling at sub-6nm gate lengths."
    },
    "cfet_l7_q3": {
        "correct": 0,
        "exp": "Correct! Transistor evolution progresses from 2D Planar (1960-2011) to 3D Tri-Gate FinFET (2011-2023), Gate-All-Around Nanosheets (2024-2029), Monolithic 3D CFET (2030-2035), and ultimately 2D monolayer TMD CFETs."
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
        "title": "CFET Architecture Apprentice",
        "sub": "Level 1 Mastery Badge",
        "desc": "Conferred for mastering the architectural leap from side-by-side GAA to vertically stacked 3D Complementary FETs (CFET), cell area scaling, and double-decker logic."
    },
    "2": {
        "title": "CFET Integration Specialist",
        "sub": "Level 2 Mastery Badge",
        "desc": "Conferred for demonstrating competence in monolithic superlattice self-alignment, sequential layer transfer thermal boundaries, and 3-track standard cell layout geometry."
    },
    "3": {
        "title": "CFET Nanofabrication Engineer",
        "sub": "Level 3 Mastery Badge",
        "desc": "Conferred for mastering 20:1 high-aspect-ratio reactive ion etching physics, Middle Dielectric Isolation (MDI) integration, and two-tier source/drain epitaxy."
    },
    "4": {
        "title": "CFET Device & Metallization Physicist",
        "sub": "Level 4 Mastery Badge",
        "desc": "Conferred for rigorous mathematical derivation of shared vs split gate electrostatics, vertical dual-work-function metallization, and inter-tier parasitic capacitance modeling."
    },
    "5": {
        "title": "Master of 3D Interconnect & BSPDN Engineering",
        "sub": "Level 5 Mastery Badge",
        "desc": "Conferred for mastering CFET 3D pin access architectures, Through-Dielectric Via (TDV) ruthenium metallization, and Backside Power Delivery Network co-integration."
    },
    "6": {
        "title": "Doctor of 3D Nanostructure Thermodynamics & Stress",
        "sub": "Level 6 Mastery Badge",
        "desc": "Conferred for pioneering doctoral research in vertical CFET thermal asymmetry modeling, phonon Boltzmann transport across MDI interfaces, and full-wafer stress compensation."
    },
    "7": {
        "title": "Distinguished 3D CFET Architecture Fellow",
        "sub": "Fellowship Laureate",
        "desc": "Conferred for lifetime mastery across the ultimate frontier of 3D Complementary FETs: from monolithic superlattices and Middle Dielectric Isolation to Backside Power Delivery, 1 GTr/mm\u00b2 scaling, and 2D monolayer TMD post-silicon integration."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfscfet' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-CFET-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_cfet_1() {

                    var w = parseFloat(document.getElementById('cfet1_w').value);
                    var tracks = parseFloat(document.getElementById('cfet1_tracks').value);
                    var cpp = parseFloat(document.getElementById('cfet1_pitch').value);
                    var metal_pitch = 24.0; // nm
                    var cell_height = tracks * metal_pitch; // nm
                    var cell_width = 2 * cpp; // nm (inverter = 2 gate pitches)
                    var area_nm2 = cell_height * cell_width;
                    var area_um2 = (area_nm2 * 1e-6).toFixed(4);
                    // GAA baseline reference: 5.5T
                    var gaa_area = (5.5 * metal_pitch * cell_width) * 1e-6;
                    var savings = Math.round((1.0 - (parseFloat(area_um2) / gaa_area)) * 100);
                    var density = Math.round((2.0 / (parseFloat(area_um2) * 1e-6)) / 1e6);
                    document.getElementById('cfet1_area').innerText = area_um2 + " µm²";
                    document.getElementById('cfet1_savings').innerText = savings + "% Area Saved";
                    document.getElementById('cfet1_density').innerText = density + " MTr/mm²";
                    
}
function updateLab_cfet_2() {

                    var m = parseInt(document.getElementById('cfet2_method').value);
                    var ovl = parseFloat(document.getElementById('cfet2_overlay').value);
                    var T = parseFloat(document.getElementById('cfet2_temp').value);
                    var align_str = "";
                    var therm_str = "";
                    var track_str = "";
                    var verdict_str = "";
                    if (m === 1) { // Monolithic
                        align_str = "Self-Aligned (< 1.5 nm error)";
                        therm_str = "Intact (Front-end thermal budget unified)";
                        track_str = "3.0 Tracks (3T / 72nm)";
                        verdict_str = "High Volume Standard Logic (TSMC/Intel Roadmap)";
                    } else { // Sequential
                        align_str = ovl > 8 ? "Bonding Misalignment (" + ovl + " nm error)" : "Tight Bond Overlay (" + ovl + " nm)";
                        therm_str = T > 500 ? "FATAL: Bottom Tier Interconnects Melted (>500°C)!" : "Safe (Low-T Top-Tier Fab)";
                        track_str = ovl > 8 ? "4.5 Tracks (Overlay Keep-out Margin)" : "3.5 Tracks";
                        verdict_str = "Heterogeneous Materials (Ge/Si or TMD Co-integration)";
                    }
                    document.getElementById('cfet2_align').innerText = align_str;
                    document.getElementById('cfet2_thermal').innerText = therm_str;
                    document.getElementById('cfet2_min_tracks').innerText = track_str;
                    document.getElementById('cfet2_verdict').innerText = verdict_str;
                    
}
function updateLab_cfet_3() {

                    var theta = parseFloat(document.getElementById('cfet3_taper').value);
                    var mdi = parseFloat(document.getElementById('cfet3_mdi').value);
                    var dge = parseFloat(document.getElementById('cfet3_ge_diff').value);
                    // Width difference from taper over 160 nm height: 160 * cot(theta)
                    var rad = (90.0 - theta) * (Math.PI / 180.0);
                    var dw = (160.0 * Math.tan(rad)).toFixed(1);
                    // Electric field in MDI for VDD=0.75V
                    var emdi = (0.75 / (mdi * 1e-7) / 1e6).toFixed(2);
                    // Leakage
                    var leak = (0.01 * Math.exp(15.0 / mdi)).toFixed(2);
                    var prof = "";
                    if (parseFloat(dw) > 6.0) {
                        prof = "SEVERE TAPER: Bottom Sheets Fat / Poor Gate Control!";
                    } else if (parseFloat(dw) > 3.0) {
                        prof = "Marginal Profile (Minor Vth mismatch)";
                    } else {
                        prof = "Pristine Vertical Profile (Matched Tiers)";
                    }
                    document.getElementById('cfet3_delta_w').innerText = dw + " nm";
                    document.getElementById('cfet3_emdi').innerText = emdi + " MV/cm";
                    document.getElementById('cfet3_leak').innerText = leak + " pA/µm";
                    document.getElementById('cfet3_profile').innerText = prof;
                    
}
function updateLab_cfet_4() {

                    var mode = parseInt(document.getElementById('cfet4_mode').value);
                    var k = parseFloat(document.getElementById('cfet4_kmdi').value);
                    var t = parseFloat(document.getElementById('cfet4_tmdi').value);
                    // C_tb = k * eps0 * A / t
                    var eps0 = 8.854e-3; // aF/nm
                    var area = 25.0 * 18.0; // nm^2 (W * Lg)
                    var c_tb = ((k * eps0 * area) / t / 1000.0).toFixed(3); // fF
                    // Cross talk spike: Vdd * C_tb / C_tot
                    var vdd = 0.75;
                    var c_tot = 0.45; // fF
                    var xtalk_mV = Math.round((vdd * (parseFloat(c_tb) / c_tot)) * 1000);
                    var xtalk_str = xtalk_mV + " mV " + (xtalk_mV < 35 ? "(Safe Margin)" : "(HIGH NOISE RISK!)");
                    // Inverter delay: shared gate is faster due to direct connection
                    var tpd = (mode === 1 ? 0.65 + parseFloat(c_tb) * 0.8 : 0.82 + parseFloat(c_tb) * 1.1).toFixed(2);
                    var nm = Math.round(310 - xtalk_mV * 0.8);
                    document.getElementById('cfet4_ctb').innerText = c_tb + " fF";
                    document.getElementById('cfet4_xtalk').innerText = xtalk_str;
                    document.getElementById('cfet4_tpd').innerText = tpd + " ps";
                    document.getElementById('cfet4_nm').innerText = nm + " mV";
                    
}
function updateLab_cfet_5() {

                    var bspdn = parseInt(document.getElementById('cfet5_bspdn').value);
                    var d = parseFloat(document.getElementById('cfet5_tdv_d').value);
                    var t = parseFloat(document.getElementById('cfet5_tracks').value);
                    // TDV resistance for Ru (rho ~ 8e-6 ohm-cm, H = 140 nm)
                    var r_nm = d / 2.0;
                    var area_cm2 = Math.PI * Math.pow(r_nm * 1e-7, 2);
                    var h_cm = 140.0 * 1e-7;
                    var r_tdv = ((8.0e-6 * h_cm) / area_cm2).toFixed(1);
                    // Pin score and IR drop
                    var pin_score = 0;
                    var ir_mV = 0;
                    var status = "";
                    if (bspdn === 2) { // CFET + BSPDN
                        pin_score = 98;
                        ir_mV = Math.round(10 + (20.0 / d));
                        status = "3T Layout DRC Clean (Signals Front / Power Back)";
                    } else { // Frontside only
                        pin_score = 52;
                        ir_mV = Math.round(55 + (35.0 / d));
                        status = "ROUTING CONGESTION (Bottom Pins Blocked / DRC Violations!)";
                    }
                    document.getElementById('cfet5_pin_score').innerText = pin_score + "% (" + (pin_score > 90 ? "Uncongested" : "Blocked") + ")";
                    document.getElementById('cfet5_rtdv').innerText = r_tdv + " Ω/via (Ru)";
                    document.getElementById('cfet5_ir').innerText = ir_mV + " mV";
                    document.getElementById('cfet5_status').innerText = status;
                    
}
function updateLab_cfet_6() {

                    var p = parseFloat(document.getElementById('cfet6_ptop').value);
                    var k = parseFloat(document.getElementById('cfet6_kmdi').value);
                    var tepi = parseFloat(document.getElementById('cfet6_tepi').value);
                    // Bottom tier has good heat sink: Tbot = 25 + 32 * p
                    var tbot = Math.round(25.0 + 31.0 * p);
                    // Top tier has MDI thermal bottleneck: R_mdi ~ 25 / k
                    var r_mdi_eff = 24.0 / k;
                    var ttop = Math.round(tbot + (r_mdi_eff * p));
                    var dt = ttop - tbot;
                    // Wafer bow: ~ 0.15 * tepi um
                    var bow = Math.round(0.15 * tepi);
                    var bow_str = bow + " µm " + (bow <= 30 ? "(High-NA EUV OK)" : "(EXCEEDS EUV DoF: Requires Backside Stress Compensation)");
                    document.getElementById('cfet6_ttop').innerText = ttop + "°C";
                    document.getElementById('cfet6_tbot').innerText = tbot + "°C";
                    document.getElementById('cfet6_dt').innerText = "+" + dt + "°C (Top Hotter)";
                    document.getElementById('cfet6_bow').innerText = bow_str;
                    
}
function updateLab_cfet_7() {

                    var mat = parseInt(document.getElementById('cfet7_mat').value);
                    var node = parseInt(document.getElementById('cfet7_node').value);
                    var vdd = parseFloat(document.getElementById('cfet7_vdd').value);
                    var lg = 0;
                    var dens = 0;
                    var leak_str = "";
                    var verdict = "";
                    if (node === 1) { // A14
                        lg = 12; dens = 720;
                        leak_str = "0.05 nA/µm";
                        verdict = "Silicon CFET High-Yield Era (4T Cells)";
                    } else if (node === 2) { // A10
                        lg = mat === 1 ? 10 : 8;
                        dens = mat === 1 ? 1020 : 1250;
                        leak_str = mat === 1 ? "0.22 nA/µm" : "0.02 nA/µm (Monolayer Immune)";
                        verdict = mat === 1 ? "A10 Silicon CFET Milestone (1 GTr/mm²)" : "Early 2D TMD Demonstration";
                    } else { // A5
                        lg = mat === 1 ? 7 : 4;
                        dens = mat === 1 ? 1450 : 2100;
                        if (mat === 1) {
                            leak_str = "45 nA/µm (FATAL Si S-D TUNNELING!)";
                            verdict = "Silicon Wall Reached: Direct S-D Tunneling Failure!";
                        } else {
                            leak_str = "0.08 nA/µm (Sub-0.5nm TMD Scaling)";
                            verdict = "2D TMD CFET: Post-Silicon Ultimate Horizon";
                        }
                    }
                    document.getElementById('cfet7_lg').innerText = lg + " nm";
                    document.getElementById('cfet7_dens').innerText = dens + " MTr/mm²";
                    document.getElementById('cfet7_leak').innerText = leak_str;
                    document.getElementById('cfet7_verdict').innerText = verdict;
                    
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
    updateLab_cfet_1();
    updateLab_cfet_2();
    updateLab_cfet_3();
    updateLab_cfet_4();
    updateLab_cfet_5();
    updateLab_cfet_6();
    updateLab_cfet_7();
    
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
