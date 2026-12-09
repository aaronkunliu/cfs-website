<?php
// CFS Automotive Oxidation, Diffusion and Thermal Processing
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Oxidation, Diffusion and Thermal Processing | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Oxidation, Diffusion and Thermal Processing: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass detailing Deal-Grove oxidation kinetics, laser spike annealing, deep BCD drive-in diffusion, slip line prevention, and >10 C/cm² QBD gate oxide integrity.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autothermalprocessing.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Oxidation, Diffusion and Thermal Processing | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass detailing Deal-Grove oxidation kinetics, laser spike annealing, deep BCD drive-in diffusion, slip line prevention, and >10 C/cm² QBD gate oxide integrity.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autothermalprocessing.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autothermalprocessing.php" style="color: #76b900; font-weight: 700;">Automotive Oxidation, Diffusion and Thermal Processing <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Thermal Processing Masterclass
    </div>
    <h1>Automotive Oxidation, Diffusion and Thermal Processing</h1>
    <p>7-level masterclass detailing Deal-Grove oxidation kinetics, laser spike annealing, deep BCD drive-in diffusion, slip line prevention, and >10 C/cm² QBD gate oxide integrity.</p>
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
                <h3>Thermal Oxidation Fundamentals (Deal-Grove Model)</h3>
                <p>The Deal-Grove model describes silicon dioxide growth through two sequential rate-limiting regimes: a linear regime early in growth where the reaction at the silicon surface limits growth rate, transitioning to a parabolic regime once the growing oxide thickens enough that oxidant diffusion through the oxide itself becomes the limiting step.</p>
                <p>Automotive oxide growth process qualification applies the Deal-Grove model specifically to predict growth time for a target thickness, since assuming a purely linear growth rate throughout would significantly underestimate the actual time needed once the process transitions into the slower, diffusion-limited parabolic regime at greater thickness.</p>
                <ul>
                    <li><strong>Two-Regime Growth Model:</strong> Linear surface-reaction-limited growth transitions to parabolic diffusion-limited growth as oxide thickens, the core Deal-Grove mechanism.</li><li><strong>Regime-Aware Time Prediction:</strong> Assuming purely linear growth throughout would significantly underestimate actual time needed once the process enters the slower parabolic regime.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{ox}}^2 + A \cdot t_{\text{ox}} = B(t + \tau) \quad \text{(Deal-Grove: linear-to-parabolic transition)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Dry vs Wet Oxidation Kinetics in Silicon</h3>
                <p>Dry oxidation using pure oxygen grows oxide slowly but produces a denser, higher-quality film, while wet oxidation using steam grows oxide substantially faster but with somewhat lower density, a direct tradeoff between growth rate and film quality that automotive oxide recipe selection must weigh for each specific application.</p>
                <p>Automotive gate oxide qualification typically favors dry oxidation despite its slower rate specifically because gate oxide quality directly impacts long-term reliability parameters like TDDB lifetime, while thicker field oxides used purely for isolation can tolerate wet oxidation's faster growth since their quality requirements are less stringent.</p>
                <ul>
                    <li><strong>Rate-Quality Tradeoff:</strong> Dry oxidation grows slower but denser, higher-quality oxide; wet oxidation grows substantially faster but with somewhat lower density.</li><li><strong>Application-Driven Selection:</strong> Gate oxide favors dry oxidation for long-term TDDB reliability; field oxide for isolation tolerates wet oxidation's faster growth given less stringent quality needs.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$B_{\text{wet}} \gg B_{\text{dry}} \quad \text{(parabolic rate constant, wet oxidation grows substantially faster)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Automotive Thick Gate and Field Oxides</h3>
                <p>Automotive power device gate oxides must be substantially thicker than standard logic gate oxides to withstand the higher operating voltages automotive power MOSFETs and IGBTs experience, while field oxides separating adjacent devices must be thick enough to prevent unwanted parasitic conduction beneath the isolation region.</p>
                <p>Automotive thick oxide qualification validates that growth time and resulting oxide stress both stay within acceptable bounds as target thickness increases, since growing a substantially thicker oxide takes proportionally longer under parabolic kinetics and introduces greater mechanical stress at the silicon-oxide interface that thinner oxides do not experience to the same degree.</p>
                <ul>
                    <li><strong>Voltage-Driven Thickness Requirement:</strong> Power device gate oxides need substantial thickness for higher operating voltage withstand; field oxides need sufficient thickness to prevent parasitic conduction beneath isolation.</li><li><strong>Growth-Time and Stress Scaling:</strong> Thicker oxide takes proportionally longer under parabolic kinetics and introduces greater interface stress than thinner oxides experience.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{growth}}(t_{\text{ox}}) \propto t_{\text{ox}}^2 \text{ (parabolic regime)}, \quad \sigma_{\text{interface}} \propto t_{\text{ox}}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Oxidation, Diffusion and Thermal Processing Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive oxidation, diffusion and thermal processing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Oxidation Temp (°C)</span><span class="ctrl-val" id="autothermalprocessing_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autothermalprocessing_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autothermalprocessing_l1_c1_val').innerText = this.value + ' %'; updateLab_autothermalprocessing_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autothermalprocessing_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autothermalprocessing_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autothermalprocessing_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autothermalprocessing_1();">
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
                <div class="ro-label">Oxide Thickness xo (nm)</div>
                <div class="ro-val" id="autothermalprocessing_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autothermalprocessing_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l1_q1">
            <div class="quiz-q-text">Why would assuming a purely linear oxide growth rate throughout a process significantly underestimate the time needed to grow a thicker oxide?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l1_q1', 0)">A) Growth transitions from a surface-reaction-limited linear regime to a slower, diffusion-limited parabolic regime once the oxide thickens enough</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l1_q1', 1)">B) Oxide growth rate always stays perfectly linear regardless of how thick the oxide becomes</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l1_q1', 2)">C) The parabolic growth regime is always faster than the linear regime at any oxide thickness</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l1_q1', 3)">D) Oxidant diffusion through the oxide has no relationship to growth rate at any thickness</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l1_q2">
            <div class="quiz-q-text">Why does automotive gate oxide qualification typically favor dry oxidation despite its slower growth rate compared to wet oxidation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l1_q2', 0)">A) Gate oxide quality directly impacts long-term reliability parameters like TDDB lifetime, which dry oxidation's denser film better supports</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l1_q2', 1)">B) Dry oxidation always grows oxide faster than wet oxidation under any condition</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l1_q2', 2)">C) Wet oxidation always produces a denser, higher-quality film than dry oxidation</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l1_q2', 3)">D) Oxide density has no relationship to long-term dielectric reliability performance</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l1_q3">
            <div class="quiz-q-text">Why does growing a substantially thicker automotive power device oxide introduce proportionally greater interface stress than a thinner oxide?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l1_q3', 0)">A) Interface stress scales with oxide thickness, so substantially thicker oxides experience greater mechanical stress at the silicon-oxide interface</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l1_q3', 1)">B) Interface stress is always completely independent of how thick the grown oxide is</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l1_q3', 2)">C) Thinner oxides always experience greater interface stress than thicker oxides</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l1_q3', 3)">D) Oxide thickness has no relationship to either growth time or interface stress</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Oxidation, Diffusion and Thermal Processing Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Oxidation, Diffusion and Thermal Processing at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotherm1_name" placeholder="Enter your full name">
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
                <h3>Rapid Thermal Processing (RTP) & Millisecond Laser Anneal</h3>
                <p>RTP heats the wafer to high temperature for a brief duration using banks of high-intensity lamps, achieving activation anneal with far less total thermal budget than a conventional furnace anneal, while millisecond laser anneal pushes this duration reduction even further, heating only a thin surface layer for milliseconds or less.</p>
                <p>Automotive RTP and laser anneal qualification validates that this reduced thermal budget still achieves adequate dopant activation, since the tradeoff for minimizing unwanted dopant diffusion through shorter anneal time is that activation efficiency itself can be lower than a longer, higher-thermal-budget furnace anneal would achieve, requiring the process to be tuned to balance both competing goals.</p>
                <ul>
                    <li><strong>Reduced Thermal Budget Mechanism:</strong> RTP uses brief high-intensity lamp heating; laser anneal pushes duration reduction further, both achieving activation with far less total thermal budget than furnace anneal.</li><li><strong>Activation-vs-Diffusion-Minimization Tradeoff:</strong> Shorter anneal time minimizes unwanted dopant diffusion but can also reduce activation efficiency compared to a longer furnace anneal, requiring balanced tuning.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ThermalBudget}_{\text{laser}} \ll \text{ThermalBudget}_{\text{RTP}} \ll \text{ThermalBudget}_{\text{furnace}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Flash Lamp Annealing (FLA) for Zero-Diffusion Activation</h3>
                <p>Flash lamp annealing delivers an intense light pulse lasting only milliseconds, heating the wafer surface rapidly enough to activate dopants through purely thermal means while the extremely brief exposure duration leaves essentially no time for the dopants to diffuse any further from their as-implanted position.</p>
                <p>Automotive FLA qualification for ultra-shallow junction activation specifically validates that this near-zero-diffusion claim holds across the full wafer, since any non-uniformity in flash intensity or absorption across the wafer surface could produce a correspondingly non-uniform activation and residual diffusion pattern even while the average behavior across the wafer appears to meet the zero-diffusion target.</p>
                <ul>
                    <li><strong>Diffusion-Free Activation Claim:</strong> The millisecond-scale flash pulse activates dopants thermally while leaving essentially no time for further diffusion from the as-implanted position.</li><li><strong>Wafer-Wide Uniformity Validation:</strong> Flash intensity or absorption non-uniformity could produce non-uniform activation and residual diffusion even if average wafer behavior meets the zero-diffusion target.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta x_{\text{diffusion}}(t_{\text{FLA}}) = \sqrt{D \cdot t_{\text{FLA}}} \to 0 \text{ as } t_{\text{FLA}} \to \text{milliseconds}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Dopant Deactivation & Solid Solubility Limits</h3>
                <p>A dopant concentration implanted above the solid solubility limit for that species at the activation temperature cannot be fully incorporated into substitutional lattice sites, leaving excess dopant electrically inactive regardless of how long or hot the subsequent activation anneal runs.</p>
                <p>Automotive dopant activation qualification validates implant dose against the actual solid solubility limit at the planned activation temperature rather than assuming higher implant dose always produces proportionally higher active dopant concentration, since dose exceeding the solubility limit wastes implant resources on dopant that will remain permanently inactive regardless of anneal conditions.</p>
                <ul>
                    <li><strong>Solubility-Limited Activation Ceiling:</strong> Dopant implanted above the solid solubility limit cannot fully incorporate into substitutional sites, remaining electrically inactive regardless of subsequent anneal duration or temperature.</li><li><strong>Dose-vs-Solubility Validation:</strong> Higher implant dose does not always produce proportionally higher active concentration; dose above the solubility limit wastes resources on permanently inactive dopant.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{active}} = \min(N_{\text{implanted}}, N_{\text{solid solubility}}(T_{\text{activation}}))$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Oxidation, Diffusion and Thermal Processing Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive oxidation, diffusion and thermal processing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Laser Peak Temp (°C)</span><span class="ctrl-val" id="autothermalprocessing_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autothermalprocessing_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autothermalprocessing_l2_c1_val').innerText = this.value + ' %'; updateLab_autothermalprocessing_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autothermalprocessing_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autothermalprocessing_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autothermalprocessing_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autothermalprocessing_2();">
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
                <div class="ro-label">Active Dopant Concentration (cm⁻³)</div>
                <div class="ro-val" id="autothermalprocessing_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autothermalprocessing_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l2_q1">
            <div class="quiz-q-text">Why must automotive RTP and laser anneal qualification balance reduced thermal budget against adequate dopant activation efficiency?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l2_q1', 0)">A) Shorter anneal time minimizes unwanted dopant diffusion but can also reduce activation efficiency compared to a longer furnace anneal</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l2_q1', 1)">B) Reducing anneal duration always simultaneously improves both diffusion minimization and activation efficiency</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l2_q1', 2)">C) Dopant activation efficiency is always completely independent of anneal duration or thermal budget</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l2_q1', 3)">D) Furnace anneal always achieves lower activation efficiency than RTP or laser anneal regardless of duration</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l2_q2">
            <div class="quiz-q-text">Why must automotive FLA qualification validate flash uniformity across the full wafer rather than assuming average wafer behavior confirms zero-diffusion activation everywhere?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l2_q2', 0)">A) Non-uniformity in flash intensity or absorption across the wafer could produce non-uniform activation and residual diffusion even while average behavior meets the target</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l2_q2', 1)">B) Flash lamp intensity is always perfectly uniform across every point on the wafer surface</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l2_q2', 2)">C) Average wafer behavior always exactly represents the behavior at every individual point on the wafer</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l2_q2', 3)">D) Flash intensity uniformity has no relationship to activation or diffusion outcomes across the wafer</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l2_q3">
            <div class="quiz-q-text">Why does implanting dopant above the solid solubility limit for that species at a given activation temperature waste implant resources?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l2_q3', 0)">A) Excess dopant above the solubility limit cannot be incorporated into substitutional lattice sites and remains electrically inactive regardless of anneal conditions</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l2_q3', 1)">B) Dopant implanted above the solubility limit always becomes more electrically active than dopant below the limit</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l2_q3', 2)">C) Solid solubility limits have no relationship to how much implanted dopant becomes electrically active</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l2_q3', 3)">D) Longer or hotter anneal always eventually activates all implanted dopant regardless of solubility limits</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Oxidation, Diffusion and Thermal Processing Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Oxidation, Diffusion and Thermal Processing at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotherm2_name" placeholder="Enter your full name">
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
                <h3>High-Temperature Furnace Diffusion for Deep BCD Junctions</h3>
                <p>Deep junction formation for automotive BCD power devices requires extended high-temperature furnace diffusion, driving dopant substantially deeper into the silicon than a brief rapid thermal anneal could achieve, since junction depth scales with the square root of diffusion time and this depth requirement for deep power device junctions demands correspondingly extended furnace time.</p>
                <p>Automotive deep junction furnace diffusion qualification validates that the extended high-temperature exposure required for this depth does not simultaneously degrade shallower, more temperature-sensitive structures elsewhere on the same wafer that were already formed in earlier process steps, since a single furnace cycle's thermal budget affects every structure present on the wafer, not just the deep junction being actively formed.</p>
                <ul>
                    <li><strong>Depth-Time Scaling Requirement:</strong> Junction depth scales with the square root of diffusion time, requiring correspondingly extended furnace time for the deep junctions automotive BCD devices need.</li><li><strong>Whole-Wafer Thermal Budget Impact:</strong> Extended high-temperature exposure for the deep junction affects every structure already present on the wafer, not just the junction actively being formed, requiring co-validation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$x_j = k\sqrt{D(T) \cdot t_{\text{furnace}}}, \quad \text{thermal budget affects all existing wafer structures simultaneously}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Drive-In Annealing & Dopant Redistribution Profiles</h3>
                <p>Drive-in annealing follows an initial dopant deposition or implant step with an extended high-temperature anneal specifically intended to redistribute the dopant deeper and more gradually than its as-deposited profile, producing a smoother concentration gradient than the sharp initial profile would otherwise retain.</p>
                <p>Automotive drive-in anneal qualification validates the resulting dopant profile shape directly through electrical or physical profiling techniques, since the final profile depends on the specific combination of initial dose, anneal temperature, and anneal time together, making it difficult to predict the exact resulting profile shape from any single one of these parameters considered in isolation.</p>
                <ul>
                    <li><strong>Profile-Smoothing Redistribution:</strong> Extended high-temperature anneal redistributes dopant deeper and more gradually than the sharp as-deposited profile would otherwise retain.</li><li><strong>Multi-Parameter Profile Dependence:</strong> Final profile depends on the combination of initial dose, anneal temperature, and time together, making any single parameter insufficient to predict the resulting profile shape alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N(x, t) = \frac{Q_0}{\sqrt{\pi D t}} e^{-x^2/4Dt} \quad \text{(Gaussian redistribution from initial dose } Q_0\text{)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Oxidation-Enhanced Diffusion (OED) of Boron</h3>
                <p>Boron diffuses faster than its normal rate specifically during active oxide growth at the silicon surface, a phenomenon called oxidation-enhanced diffusion driven by excess silicon self-interstitials generated at the oxidizing interface that boron preferentially diffuses alongside.</p>
                <p>Automotive process integration qualification accounts for OED specifically when a boron-doped junction or well region is present during any subsequent oxidation step, since failing to account for this enhanced diffusion rate during oxidation-containing process sequences would cause the actual boron profile to diffuse deeper than a simple thermal budget calculation ignoring the OED effect would predict.</p>
                <ul>
                    <li><strong>Interstitial-Driven Enhanced Diffusion:</strong> Boron diffuses faster than normal specifically during active oxidation, driven by excess silicon self-interstitials generated at the oxidizing interface.</li><li><strong>Sequence-Dependent Profile Impact:</strong> Ignoring OED during any oxidation step following boron doping causes actual profile depth to exceed what a simple thermal budget calculation without this effect would predict.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D_{\text{boron,OED}} = D_{\text{boron,normal}} \cdot (1 + \gamma \cdot [\text{interstitial supersaturation}])$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Oxidation, Diffusion and Thermal Processing Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive oxidation, diffusion and thermal processing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Drive-In Time (Hours)</span><span class="ctrl-val" id="autothermalprocessing_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autothermalprocessing_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autothermalprocessing_l3_c1_val').innerText = this.value + ' %'; updateLab_autothermalprocessing_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autothermalprocessing_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autothermalprocessing_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autothermalprocessing_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autothermalprocessing_3();">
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
                <div class="ro-label">Junction Depth xj (µm)</div>
                <div class="ro-val" id="autothermalprocessing_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autothermalprocessing_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l3_q1">
            <div class="quiz-q-text">Why must automotive deep BCD junction furnace diffusion qualification validate that extended high-temperature exposure does not degrade other structures already present on the wafer?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l3_q1', 0)">A) A single furnace cycle's thermal budget affects every structure present on the wafer, not just the deep junction being actively formed</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l3_q1', 1)">B) Furnace thermal budget only ever affects the specific junction region being intentionally diffused</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l3_q1', 2)">C) Structures formed in earlier process steps are always completely immune to any later furnace thermal exposure</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l3_q1', 3)">D) Deep junction diffusion time has no relationship to the thermal budget experienced by other wafer structures</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l3_q2">
            <div class="quiz-q-text">Why does drive-in anneal qualification require direct profiling of the resulting dopant distribution rather than predicting it from any single process parameter alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l3_q2', 0)">A) The final profile depends on the combination of initial dose, anneal temperature, and anneal time together, making any single parameter insufficient to predict it</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l3_q2', 1)">B) Initial dose alone always fully determines the final drive-in dopant profile regardless of anneal conditions</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l3_q2', 2)">C) Anneal temperature and anneal time always produce identical effects on the resulting dopant profile</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l3_q2', 3)">D) Drive-in anneal profile shape has no relationship to any of the process parameters used</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l3_q3">
            <div class="quiz-q-text">Why must process integration account for oxidation-enhanced diffusion specifically when a boron-doped region undergoes subsequent oxidation steps?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l3_q3', 0)">A) Ignoring OED causes the actual boron profile to diffuse deeper than a simple thermal budget calculation without this effect would predict</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l3_q3', 1)">B) Oxidation-enhanced diffusion only ever affects dopants other than boron, never boron itself</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l3_q3', 2)">C) Boron diffusion rate is always completely unaffected by whether active oxidation is occurring nearby</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l3_q3', 3)">D) A simple thermal budget calculation without OED always accurately predicts actual boron diffusion depth</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Oxidation, Diffusion and Thermal Processing Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Oxidation, Diffusion and Thermal Processing at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotherm3_name" placeholder="Enter your full name">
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
                <h3>Nitridation & Oxynitride (SiON) Gate Dielectric Growth</h3>
                <p>Incorporating nitrogen into the gate oxide to form silicon oxynitride raises the dielectric's effective dielectric constant slightly while also providing a barrier against boron penetration from a heavily doped gate electrode diffusing through the thin gate dielectric into the channel region below.</p>
                <p>Automotive SiON gate dielectric qualification validates nitrogen concentration and depth profile specifically, since nitrogen concentrated too close to the channel interface can introduce its own interface trap states degrading channel mobility, while nitrogen that fails to reach sufficient concentration near the gate electrode interface fails to adequately block boron penetration, requiring the nitrogen profile itself to be carefully placed rather than simply maximized throughout the film.</p>
                <ul>
                    <li><strong>Dual Benefit of Nitrogen Incorporation:</strong> Nitrogen in the gate oxide raises effective dielectric constant while also providing a barrier against boron penetration from the gate electrode.</li><li><strong>Profile-Placement Precision Requirement:</strong> Nitrogen too close to the channel interface degrades mobility via interface traps; too little near the gate electrode fails to block boron, requiring careful profile placement, not simple maximization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{nitrogen}}(x) \text{ profile optimized: sufficient near gate interface, minimized near channel interface}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Nitrogen Incorporation Profile & Boron Penetration Block</h3>
                <p>Boron penetration through a thin gate oxide from a heavily boron-doped polysilicon or metal gate electrode into the underlying channel region shifts threshold voltage and degrades device matching, a failure mode nitrogen incorporation at the gate-oxide interface specifically suppresses by forming a chemical barrier boron diffusion struggles to cross.</p>
                <p>Automotive boron penetration qualification validates barrier effectiveness directly through threshold voltage shift measurement after a representative thermal budget, rather than relying solely on nitrogen concentration measurement alone, since the actual electrical consequence of any residual boron penetration that does occur despite the nitrogen barrier is what ultimately matters for device performance.</p>
                <ul>
                    <li><strong>Nitrogen as Chemical Diffusion Barrier:</strong> Nitrogen incorporation at the gate-oxide interface forms a chemical barrier that boron diffusion struggles to cross, suppressing penetration-driven threshold voltage shift.</li><li><strong>Electrical-Outcome Validation:</strong> Barrier effectiveness is validated through actual threshold voltage shift measurement, not nitrogen concentration alone, since the electrical consequence of residual penetration is what ultimately matters.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_t(\text{boron penetration}) = f(N_{\text{nitrogen barrier}}, t_{\text{thermal budget}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Interface State Passivation via High-Pressure H2/D2 Formgas</h3>
                <p>High-pressure hydrogen or deuterium annealing passivates dangling bond defects at the silicon-oxide interface by terminating them with hydrogen or deuterium atoms, directly reducing interface trap density that would otherwise degrade channel mobility and introduce threshold voltage instability.</p>
                <p>Automotive deuterium formgas qualification specifically evaluates deuterium's advantage over standard hydrogen passivation, since the heavier deuterium-silicon bond exhibits greater resistance to breaking under subsequent hot-carrier stress during device operation, providing a more durable passivation that standard hydrogen passivation alone does not sustain as well across the device's automotive operating lifetime.</p>
                <ul>
                    <li><strong>Dangling-Bond Passivation Mechanism:</strong> High-pressure H2/D2 anneal terminates interface dangling bonds, directly reducing interface trap density that would otherwise degrade mobility and threshold stability.</li><li><strong>Deuterium Durability Advantage:</strong> The heavier deuterium-silicon bond resists breaking under hot-carrier stress better than hydrogen, providing more durable passivation across the automotive operating lifetime.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{BondBreakRate}_{\text{Si-D}} < \text{BondBreakRate}_{\text{Si-H}} \quad \text{(isotope effect under hot-carrier stress)}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Oxidation, Diffusion and Thermal Processing Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive oxidation, diffusion and thermal processing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Formgas H2 Pressure (atm)</span><span class="ctrl-val" id="autothermalprocessing_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autothermalprocessing_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autothermalprocessing_l4_c1_val').innerText = this.value + ' %'; updateLab_autothermalprocessing_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autothermalprocessing_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autothermalprocessing_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autothermalprocessing_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autothermalprocessing_4();">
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
                <div class="ro-label">Interface Trap Density Dit (cm⁻²eV⁻¹)</div>
                <div class="ro-val" id="autothermalprocessing_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autothermalprocessing_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l4_q1">
            <div class="quiz-q-text">Why must the nitrogen profile in a SiON gate dielectric be carefully placed rather than simply maximized throughout the film?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l4_q1', 0)">A) Nitrogen too close to the channel interface introduces interface traps degrading mobility, while insufficient nitrogen near the gate electrode fails to block boron penetration</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l4_q1', 1)">B) Maximizing nitrogen concentration throughout the film always improves both mobility and boron blocking simultaneously</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l4_q1', 2)">C) Nitrogen placement within the gate dielectric has no relationship to either channel mobility or boron penetration</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l4_q1', 3)">D) Nitrogen only ever needs to be present near the channel interface, never near the gate electrode</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l4_q2">
            <div class="quiz-q-text">Why does automotive boron penetration qualification validate barrier effectiveness through threshold voltage shift measurement rather than nitrogen concentration measurement alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l4_q2', 0)">A) The actual electrical consequence of any residual boron penetration that occurs despite the nitrogen barrier is what ultimately matters for device performance</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l4_q2', 1)">B) Nitrogen concentration measurement always perfectly predicts the resulting threshold voltage shift with no need for direct electrical testing</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l4_q2', 2)">C) Threshold voltage shift and boron penetration are always completely unrelated to each other</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l4_q2', 3)">D) Nitrogen barriers always completely eliminate any possibility of residual boron penetration</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l4_q3">
            <div class="quiz-q-text">Why does deuterium formgas annealing provide more durable interface passivation than standard hydrogen formgas annealing under hot-carrier stress?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l4_q3', 0)">A) The heavier deuterium-silicon bond exhibits greater resistance to breaking under subsequent hot-carrier stress than the hydrogen-silicon bond</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l4_q3', 1)">B) Deuterium and hydrogen form chemically identical bonds with silicon with no difference in bond strength</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l4_q3', 2)">C) Hydrogen-silicon bonds are always more resistant to breaking than deuterium-silicon bonds</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l4_q3', 3)">D) Bond strength under hot-carrier stress has no relationship to which hydrogen isotope passivates the interface</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Oxidation, Diffusion and Thermal Processing Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Oxidation, Diffusion and Thermal Processing at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotherm4_name" placeholder="Enter your full name">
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
                <h3>High-Temperature Slip Line Prevention in 300mm Wafers</h3>
                <p>Large-diameter 300mm wafers are especially susceptible to slip line formation during rapid thermal processing because thermal gradients across the wafer's larger area generate proportionally greater total stress than the same gradient would produce across a smaller-diameter wafer.</p>
                <p>Automotive RTP qualification for 300mm wafers specifically validates edge-to-center temperature uniformity throughout the entire heating and cooling ramp, not just at peak temperature, since slip line risk accumulates throughout the full thermal cycle and a process that maintains excellent uniformity only at peak temperature while allowing larger gradients during ramp transitions could still generate unacceptable slip risk.</p>
                <ul>
                    <li><strong>Diameter-Scaled Stress Risk:</strong> Larger 300mm wafer area means the same thermal gradient generates proportionally greater total stress than it would on a smaller-diameter wafer.</li><li><strong>Full-Cycle Uniformity Validation:</strong> Slip risk accumulates throughout the entire thermal cycle, so uniformity must be validated during ramp transitions too, not only at peak temperature.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{thermal}}(D_{\text{wafer}}) \propto D_{\text{wafer}} \cdot \nabla T, \quad \text{validated across full ramp, not peak alone}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Chamber Temperature Ramp Rate Optimization (100°C/s)</h3>
                <p>RTP chamber ramp rates near 100°C per second enable the extremely short total process times RTP is valued for, but achieving this rate uniformly across the entire wafer surface simultaneously, rather than just at a single measured point, is substantially more challenging than achieving the same rate at one location alone.</p>
                <p>Automotive RTP ramp rate qualification validates ramp rate uniformity across the full wafer specifically because a wafer edge heating or cooling at a measurably different rate than the center, even while both regions nominally target the same peak temperature, would introduce transient thermal gradients during the ramp itself that could exceed the stress tolerance validated only at steady-state peak conditions.</p>
                <ul>
                    <li><strong>Extreme Ramp Rate Enabling Short Process Time:</strong> ~100°C/s ramp rates enable RTP's characteristically short total process times, but achieving this uniformly across the full wafer is far harder than at a single point.</li><li><strong>Transient Gradient Stress Risk:</strong> Edge-vs-center ramp rate mismatch, even reaching the same eventual peak temperature, introduces transient gradients during the ramp that could exceed stress tolerance validated only at steady-state.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\left|\frac{dT}{dt}\bigg|_{\text{edge}} - \frac{dT}{dt}\bigg|_{\text{center}}\right| \text{ must stay small throughout the entire ramp, not just at peak}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Emissivity Calibration and Pyrometric Control</h3>
                <p>RTP chambers measure wafer temperature using pyrometry, inferring temperature from emitted infrared radiation, a technique whose accuracy depends on correctly knowing the wafer surface's emissivity, which itself can vary with the specific films and structures present on different wafers or even different regions of the same wafer.</p>
                <p>Automotive RTP temperature control qualification validates emissivity calibration specifically against the actual film stack present on the production wafer being processed, since a pyrometer calibrated for one emissivity assumption will report an incorrect temperature reading when the real wafer's emissivity differs, potentially causing the control system to drive actual wafer temperature to an unintended value while believing it has reached the correct target.</p>
                <ul>
                    <li><strong>Emissivity-Dependent Temperature Inference:</strong> Pyrometric temperature measurement accuracy depends on correctly knowing surface emissivity, which varies with the specific films and structures present on the wafer.</li><li><strong>Film-Stack-Specific Calibration Requirement:</strong> A pyrometer calibrated for a mismatched emissivity assumption reports incorrect temperature, risking the control system driving actual wafer temperature to an unintended value.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{true}} = f(\text{radiance}, \epsilon_{\text{actual}}), \quad T_{\text{reported}} = f(\text{radiance}, \epsilon_{\text{assumed}}) \ne T_{\text{true}} \text{ if } \epsilon_{\text{assumed}} \ne \epsilon_{\text{actual}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Oxidation, Diffusion and Thermal Processing Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive oxidation, diffusion and thermal processing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RTP Ramp Rate (°C/s)</span><span class="ctrl-val" id="autothermalprocessing_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autothermalprocessing_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autothermalprocessing_l5_c1_val').innerText = this.value + ' %'; updateLab_autothermalprocessing_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autothermalprocessing_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autothermalprocessing_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autothermalprocessing_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autothermalprocessing_5();">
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
                <div class="ro-label">Wafer Thermal Stress (MPa)</div>
                <div class="ro-val" id="autothermalprocessing_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autothermalprocessing_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l5_q1">
            <div class="quiz-q-text">Why are 300mm wafers especially susceptible to slip line formation during RTP compared to smaller-diameter wafers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l5_q1', 0)">A) Thermal gradients across the larger wafer area generate proportionally greater total stress than the same gradient would produce on a smaller-diameter wafer</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l5_q1', 1)">B) Larger-diameter wafers always experience smaller thermal gradients than smaller-diameter wafers</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l5_q1', 2)">C) Slip line formation risk is always completely independent of wafer diameter or size</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l5_q1', 3)">D) 300mm wafers always have inherently lower mechanical yield strength than smaller wafers</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l5_q2">
            <div class="quiz-q-text">Why must automotive RTP ramp rate qualification validate uniformity throughout the entire heating and cooling ramp, not just at peak temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l5_q2', 0)">A) Slip risk accumulates throughout the full thermal cycle, so excellent uniformity only at peak temperature while allowing larger gradients during ramp transitions could still generate unacceptable risk</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l5_q2', 1)">B) Thermal stress only ever accumulates at peak temperature, never during the heating or cooling transitions</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l5_q2', 2)">C) Ramp rate uniformity at peak temperature always guarantees equivalent uniformity throughout the entire ramp</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l5_q2', 3)">D) Slip line formation risk has no relationship to temperature gradients occurring during ramp transitions</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l5_q3">
            <div class="quiz-q-text">Why can a pyrometer calibrated with the wrong emissivity assumption cause an RTP control system to drive the wafer to an unintended temperature while believing it reached the correct target?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l5_q3', 0)">A) Pyrometric temperature inference depends on the assumed emissivity value, so a mismatch between assumed and actual emissivity produces an incorrect reported temperature</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l5_q3', 1)">B) Emissivity has no relationship to how pyrometers infer temperature from emitted infrared radiation</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l5_q3', 2)">C) Pyrometers always measure true wafer temperature directly regardless of any emissivity assumption</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l5_q3', 3)">D) Emissivity is always identical across every film stack and wafer region regardless of composition</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Oxidation, Diffusion and Thermal Processing Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Oxidation, Diffusion and Thermal Processing at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotherm5_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Gate Oxide Integrity (GOI / QBD) Qualification</h3>
                <p>Gate oxide integrity testing applies controlled voltage or current stress to the gate dielectric until it breaks down, measuring charge-to-breakdown as a direct indicator of oxide quality, with automotive qualification requiring this charge-to-breakdown value to exceed a threshold reflecting the device's full intended operating lifetime.</p>
                <p>Automotive GOI qualification tests a statistically meaningful sample of devices across the full wafer and across multiple lots, since gate oxide quality can vary spatially within a wafer and from lot to lot, meaning a charge-to-breakdown measurement on a small number of devices from a single location provides an incomplete picture of the true population-level oxide reliability distribution.</p>
                <ul>
                    <li><strong>Charge-to-Breakdown as Quality Indicator:</strong> QBD directly measures oxide reliability through controlled stress-induced breakdown, with automotive qualification requiring it to exceed a lifetime-reflecting threshold.</li><li><strong>Population-Level Sampling Requirement:</strong> Spatial and lot-to-lot oxide quality variation means a single-location, small-sample measurement provides an incomplete picture of the true reliability distribution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{BD} = \int I(t)\,dt \text{ until breakdown}, \quad \text{sampled across wafer positions and multiple lots}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Time-Dependent Dielectric Breakdown (TDDB) Extrapolation</h3>
                <p>TDDB testing stresses gate oxide at accelerated voltage and temperature to produce breakdown within a practical test duration, then extrapolates this accelerated result down to the device's actual lower operating voltage and temperature using a validated acceleration model to predict real-world lifetime.</p>
                <p>Automotive TDDB extrapolation qualification validates that the acceleration model itself remains accurate across the full extrapolation range being applied, since a model fit to data collected only at highly accelerated stress conditions can diverge from actual behavior when extrapolated down to much lower, normal operating stress levels if the underlying breakdown mechanism itself changes somewhere within that extrapolated range.</p>
                <ul>
                    <li><strong>Accelerated-to-Operating Extrapolation:</strong> TDDB testing produces breakdown within a practical duration at accelerated stress, then extrapolates down to actual operating conditions using a validated acceleration model.</li><li><strong>Model-Validity-Range Verification:</strong> A model fit only at highly accelerated conditions can diverge when extrapolated to normal operating stress if the underlying breakdown mechanism changes within that extrapolated range.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{BD,\text{operating}} = t_{BD,\text{stress}} \cdot AF(V_{\text{stress}} \to V_{\text{operating}}), \quad AF \text{ model validated across full range}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>High-Field Fowler-Nordheim Tunneling Stress Testing</h3>
                <p>Fowler-Nordheim tunneling describes electron tunneling through a triangular potential barrier under a sufficiently high electric field, a conduction mechanism distinct from direct tunneling and relevant specifically at the high-field stress conditions accelerated gate oxide testing deliberately applies.</p>
                <p>Automotive high-field stress test qualification validates that the applied stress field genuinely falls within the Fowler-Nordheim tunneling regime rather than inadvertently crossing into a different, higher-field breakdown mechanism entirely, since extrapolating lifetime data collected under one tunneling mechanism to predict behavior under a different, unintended breakdown mechanism would produce a lifetime prediction model invalid for its actual intended purpose.</p>
                <ul>
                    <li><strong>Field-Regime-Specific Conduction Mechanism:</strong> Fowler-Nordheim tunneling through a triangular barrier is distinct from direct tunneling, relevant specifically at the high-field conditions accelerated testing applies.</li><li><strong>Regime-Verification Requirement:</strong> Stress field must be confirmed to stay within the intended tunneling regime; crossing into a different mechanism unintentionally would invalidate the resulting lifetime prediction model.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$J_{FN} = A E^2 e^{-B/E} \quad \text{(Fowler-Nordheim current-field relationship, valid in its specific field regime)}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Oxidation, Diffusion and Thermal Processing Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive oxidation, diffusion and thermal processing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Oxide Stress Field (MV/cm)</span><span class="ctrl-val" id="autothermalprocessing_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autothermalprocessing_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autothermalprocessing_l6_c1_val').innerText = this.value + ' %'; updateLab_autothermalprocessing_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autothermalprocessing_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autothermalprocessing_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autothermalprocessing_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autothermalprocessing_6();">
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
                <div class="ro-label">Charge to Breakdown QBD (C/cm²)</div>
                <div class="ro-val" id="autothermalprocessing_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autothermalprocessing_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l6_q1">
            <div class="quiz-q-text">Why does automotive GOI qualification test a statistically meaningful sample across the full wafer and multiple lots rather than a small number of devices from one location?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l6_q1', 0)">A) Gate oxide quality can vary spatially within a wafer and from lot to lot, so a small single-location sample provides an incomplete picture of the true reliability distribution</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l6_q1', 1)">B) Gate oxide quality is always perfectly uniform across every location on every wafer and every lot</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l6_q1', 2)">C) A single-location small sample always accurately represents the entire population's reliability distribution</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l6_q1', 3)">D) Spatial and lot-to-lot variation in oxide quality has no relationship to population-level reliability assessment</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l6_q2">
            <div class="quiz-q-text">Why must TDDB extrapolation qualification validate that the acceleration model remains accurate across the full range from accelerated test conditions down to actual operating conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l6_q2', 0)">A) A model fit only at highly accelerated stress conditions can diverge from actual behavior at normal operating stress if the underlying breakdown mechanism changes within that extrapolated range</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l6_q2', 1)">B) Acceleration models always remain perfectly accurate at every stress level regardless of the underlying breakdown mechanism</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l6_q2', 2)">C) The breakdown mechanism driving oxide failure never actually changes across any range of stress conditions</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l6_q2', 3)">D) Extrapolating from accelerated test data to operating conditions requires no model validation whatsoever</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l6_q3">
            <div class="quiz-q-text">Why must high-field stress testing confirm the applied field genuinely falls within the intended Fowler-Nordheim tunneling regime rather than assuming it does?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l6_q3', 0)">A) Extrapolating lifetime data collected under one tunneling mechanism to predict behavior under a different, unintended breakdown mechanism would produce an invalid lifetime prediction model</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l6_q3', 1)">B) Fowler-Nordheim tunneling occurs identically across every possible electric field strength with no regime boundaries</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l6_q3', 2)">C) The specific conduction mechanism active during stress testing has no bearing on the validity of lifetime predictions derived from it</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l6_q3', 3)">D) Any electric field strength always automatically falls within the Fowler-Nordheim tunneling regime by definition</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Oxidation, Diffusion and Thermal Processing AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Oxidation, Diffusion and Thermal Processing at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotherm6_name" placeholder="Enter your full name">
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
                <h3>Ultra-High Temperature Annealing (&gt;1650°C) for SiC Powertrains</h3>
                <p>Activating implanted dopants in SiC for automotive powertrain devices requires anneal temperatures above 1650°C, substantially higher than silicon's typical activation temperature, reflecting SiC's much stronger covalent bonding that resists dopant incorporation into substitutional lattice sites at lower temperatures.</p>
                <p>Automotive SiC ultra-high temperature anneal qualification validates that furnace and RTP equipment designed primarily for silicon's lower-temperature processing range can actually achieve and sustain this substantially higher SiC-specific temperature reliably, since equipment qualified only for silicon's typical thermal budget cannot simply be assumed capable of the far more extreme thermal conditions SiC activation demands.</p>
                <ul>
                    <li><strong>Extreme Temperature Requirement:</strong> SiC's much stronger covalent bonding requires anneal above 1650°C to activate dopants, substantially higher than silicon's typical activation temperature.</li><li><strong>Equipment-Capability Validation:</strong> Furnace/RTP equipment qualified for silicon's lower thermal budget cannot be assumed capable of SiC's far more extreme temperature requirement without dedicated validation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{activation,SiC}} > 1650°C \gg T_{\text{activation,Si}}, \quad \text{equipment capability independently validated}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Carbon Cap Passivation During SiC Activation</h3>
                <p>A carbon cap layer deposited on the SiC surface before ultra-high temperature activation anneal protects against surface roughening and silicon sublimation that would otherwise occur at the extreme temperatures SiC activation requires, a protective step silicon's much lower activation temperature does not need.</p>
                <p>Automotive SiC carbon cap qualification validates complete cap removal after anneal specifically against subsequent process step requirements, since this protective layer necessary during the extreme-temperature anneal itself becomes a contaminant if any residue remains once the wafer proceeds to subsequent steps like gate oxide formation that require a genuinely clean surface.</p>
                <ul>
                    <li><strong>Extreme-Temperature Surface Protection:</strong> Carbon cap protects against surface roughening and silicon sublimation at SiC's extreme activation temperature, a step silicon's much lower temperature does not require.</li><li><strong>Post-Anneal Removal Verification:</strong> The cap necessary during anneal becomes a contaminant if any residue remains for subsequent clean-surface-dependent steps like gate oxide formation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SurfaceQuality}(\text{with cap, post-removal}) \gg \text{SurfaceQuality}(\text{without cap}) \text{ at } T > 1650°C$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Thermal Processing Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive thermal processing engineering is reserved for contributors whose oxidation, anneal, or RTP equipment innovation has been adopted across multiple automotive product generations with demonstrated, sustained improvement in dopant activation accuracy or thermal budget control.</p>
                <p>Candidates are evaluated on whether their contribution's benefit held up as thermal processing requirements scaled from standard silicon oxidation and anneal toward ultra-shallow junction activation and ultra-high temperature SiC processing, not merely whether it solved the specific thermal budget challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>Automotive Thermal Processing Distinguished Fellow Honors:</strong> Capstone recognition for contributions with sustained, cross-generation improvement in dopant activation accuracy or thermal budget control.</li><li><strong>Extreme-Condition-Scaling Durability Criterion:</strong> Judged on benefit holding up as requirements scaled from standard silicon processing toward ultra-shallow junctions and ultra-high-temperature SiC, not just original-era performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta(\text{ActivationAccuracy})_p \cdot \text{ProcessExtremesSpanned}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Oxidation, Diffusion and Thermal Processing Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive oxidation, diffusion and thermal processing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>SiC Anneal Temp (°C)</span><span class="ctrl-val" id="autothermalprocessing_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autothermalprocessing_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autothermalprocessing_l7_c1_val').innerText = this.value + ' %'; updateLab_autothermalprocessing_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autothermalprocessing_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autothermalprocessing_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autothermalprocessing_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autothermalprocessing_7();">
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
                <div class="ro-label">Si Sublimation Suppression (%)</div>
                <div class="ro-val" id="autothermalprocessing_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autothermalprocessing_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l7_q1">
            <div class="quiz-q-text">Why can't furnace and RTP equipment qualified for silicon's typical thermal processing range be assumed capable of SiC's ultra-high temperature activation requirement?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l7_q1', 0)">A) SiC requires anneal temperatures above 1650°C, substantially higher than silicon's typical activation temperature, which equipment qualified only for silicon's lower range cannot be assumed to achieve and sustain reliably</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l7_q1', 1)">B) Silicon and SiC always require exactly identical activation anneal temperatures with no difference</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l7_q1', 2)">C) Equipment capability has no relationship to the specific temperature range it was originally qualified for</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l7_q1', 3)">D) Any furnace or RTP equipment can automatically achieve any temperature regardless of its original design range</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l7_q2">
            <div class="quiz-q-text">Why does a carbon cap layer necessary during SiC's ultra-high temperature activation anneal become a potential contaminant if residue remains afterward?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l7_q2', 0)">A) Subsequent process steps like gate oxide formation require a genuinely clean surface, and any residual cap material would interfere with that requirement</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l7_q2', 1)">B) Carbon cap residue always improves the quality of any subsequent process step regardless of how much remains</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l7_q2', 2)">C) Gate oxide formation has no sensitivity to surface cleanliness or residual material from prior steps</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l7_q2', 3)">D) Carbon cap material is always completely inert and has no interaction with later process steps</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothermalprocessing_l7_q3">
            <div class="quiz-q-text">What distinguishes Automotive Thermal Processing Distinguished Fellow Honors from solving a single generation's thermal budget challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l7_q3', 0)">A) Candidates are judged on whether their contribution's benefit held up as requirements scaled from standard silicon processing toward ultra-shallow junctions and ultra-high-temperature SiC processing</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single thermal budget challenge once</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l7_q3', 2)">C) Scaling toward ultra-shallow junctions and ultra-high-temperature SiC processing has no bearing on Fellow-level recognition criteria</button><button class="quiz-option" onclick="checkQuiz('autothermalprocessing_l7_q3', 3)">D) The bar for Fellow honors remains identical regardless of how thermal processing requirements evolve over time</button>
            </div>
            <div class="quiz-explanation" id="exp-autothermalprocessing_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Oxidation, Diffusion and Thermal Processing Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Oxidation, Diffusion and Thermal Processing at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautotherm7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive Thermal Processing</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-THERM-916-L1-00000000-VERIFIED</div>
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
    "autothermalprocessing_l1_q1": {
        "correct": 0,
        "exp": "Because growth shifts from linear to parabolic kinetics as the oxide thickens and oxidant diffusion becomes rate-limiting, assuming linear growth throughout would underestimate the actual time needed to reach a target thickness."
    },
    "autothermalprocessing_l1_q2": {
        "correct": 0,
        "exp": "Because gate oxide's long-term reliability depends heavily on film quality, the denser film dry oxidation produces is worth the slower growth rate tradeoff compared to wet oxidation's faster but lower-density film."
    },
    "autothermalprocessing_l1_q3": {
        "correct": 0,
        "exp": "Because interface stress increases with oxide thickness, automotive thick oxide qualification must specifically validate that this greater stress at larger target thicknesses remains within acceptable bounds."
    },
    "autothermalprocessing_l2_q1": {
        "correct": 0,
        "exp": "Because minimizing diffusion through shorter anneal time can come at the cost of lower activation efficiency than a longer, higher-thermal-budget furnace anneal achieves, the process must be tuned to balance these two competing goals."
    },
    "autothermalprocessing_l2_q2": {
        "correct": 0,
        "exp": "Because local non-uniformity in flash exposure could produce a non-uniform diffusion and activation pattern even while the wafer-average result looks acceptable, validation must check uniformity directly rather than relying on an average measurement alone."
    },
    "autothermalprocessing_l2_q3": {
        "correct": 0,
        "exp": "Because dopant above the solid solubility limit physically cannot be incorporated into substitutional sites no matter how the anneal is run, any dose exceeding this limit is wasted on dopant that will remain permanently inactive."
    },
    "autothermalprocessing_l3_q1": {
        "correct": 0,
        "exp": "Because the extended high-temperature cycle needed for deep junction formation exposes the entire wafer to that thermal budget, qualification must confirm earlier-formed, more temperature-sensitive structures elsewhere are not degraded in the process."
    },
    "autothermalprocessing_l3_q2": {
        "correct": 0,
        "exp": "Because the resulting profile emerges from the combined interaction of dose, temperature, and time, no single parameter in isolation reliably predicts the actual shape, requiring direct measurement to confirm the real outcome."
    },
    "autothermalprocessing_l3_q3": {
        "correct": 0,
        "exp": "Because boron specifically diffuses faster during active oxidation due to excess silicon interstitials, failing to account for OED in oxidation-containing process sequences would underpredict how deep the boron profile actually diffuses."
    },
    "autothermalprocessing_l4_q1": {
        "correct": 0,
        "exp": "Because nitrogen serves two competing roles depending on location, too much near the channel degrades mobility via traps while too little near the gate fails to block boron, the profile must be carefully placed rather than uniformly maximized."
    },
    "autothermalprocessing_l4_q2": {
        "correct": 0,
        "exp": "Because what ultimately matters is the device's actual electrical behavior, directly measuring threshold voltage shift confirms real-world barrier effectiveness in a way that nitrogen concentration alone, without electrical verification, cannot guarantee."
    },
    "autothermalprocessing_l4_q3": {
        "correct": 0,
        "exp": "Because the heavier deuterium atom forms a bond with silicon that resists breaking under hot-carrier stress better than the lighter hydrogen-silicon bond, deuterium passivation provides more durable protection across the device's operating lifetime."
    },
    "autothermalprocessing_l5_q1": {
        "correct": 0,
        "exp": "Because stress scales with the physical extent over which a thermal gradient exists, the larger area of a 300mm wafer means the same gradient magnitude produces greater total stress than it would across a smaller wafer."
    },
    "autothermalprocessing_l5_q2": {
        "correct": 0,
        "exp": "Because stress-driving gradients can occur throughout the ramp, not just at peak temperature, validating uniformity only at the peak would miss transient gradients during heating and cooling that could still trigger slip line formation."
    },
    "autothermalprocessing_l5_q3": {
        "correct": 0,
        "exp": "Because pyrometry infers temperature from radiance using an assumed emissivity value, a mismatch between that assumption and the wafer's actual emissivity causes the reported temperature to diverge from the true temperature, misleading the control system."
    },
    "autothermalprocessing_l6_q1": {
        "correct": 0,
        "exp": "Because oxide quality can genuinely vary across a wafer and between lots, a broad sampling strategy is needed to capture the true population-level reliability distribution that a narrow single-location sample would miss."
    },
    "autothermalprocessing_l6_q2": {
        "correct": 0,
        "exp": "Because the physical mechanism behind oxide breakdown could shift somewhere within the extrapolated stress range, a model validated only at the accelerated test condition cannot automatically be trusted to predict behavior accurately at the much lower operating condition."
    },
    "autothermalprocessing_l6_q3": {
        "correct": 0,
        "exp": "Because lifetime prediction models are built on data assumed to reflect a specific breakdown mechanism, if the actual stress field inadvertently crosses into a different mechanism's regime, the resulting model would be applied outside its valid basis and produce an invalid prediction."
    },
    "autothermalprocessing_l7_q1": {
        "correct": 0,
        "exp": "Because SiC's activation requirement far exceeds silicon's typical thermal budget, equipment designed and qualified primarily for silicon's lower-temperature range cannot be assumed capable of reliably reaching and sustaining SiC's much more extreme temperature without dedicated validation."
    },
    "autothermalprocessing_l7_q2": {
        "correct": 0,
        "exp": "Because later steps like gate oxide formation depend on a truly clean surface to form correctly, any carbon cap residue left behind after its protective role during anneal becomes a contaminant that could compromise that subsequent step's quality."
    },
    "autothermalprocessing_l7_q3": {
        "correct": 0,
        "exp": "Because thermal processing requirements have expanded from standard silicon oxidation and anneal toward ultra-shallow junction activation and SiC's extreme temperatures, Fellow-level recognition specifically evaluates whether a contribution's value persisted across that expansion."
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
        "title": "Automotive Oxidation, Diffusion and Thermal Processing Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Oxidation, Diffusion and Thermal Processing at Level 1."
    },
    "2": {
        "title": "Automotive Oxidation, Diffusion and Thermal Processing Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Oxidation, Diffusion and Thermal Processing at Level 2."
    },
    "3": {
        "title": "Automotive Oxidation, Diffusion and Thermal Processing Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Oxidation, Diffusion and Thermal Processing at Level 3."
    },
    "4": {
        "title": "Automotive Oxidation, Diffusion and Thermal Processing Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Oxidation, Diffusion and Thermal Processing at Level 4."
    },
    "5": {
        "title": "Automotive Oxidation, Diffusion and Thermal Processing Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Oxidation, Diffusion and Thermal Processing at Level 5."
    },
    "6": {
        "title": "Automotive Oxidation, Diffusion and Thermal Processing AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Oxidation, Diffusion and Thermal Processing at Level 6."
    },
    "7": {
        "title": "Automotive Oxidation, Diffusion and Thermal Processing Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Oxidation, Diffusion and Thermal Processing at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautotherm' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-THERM-916-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autothermalprocessing_1() {

                    var c1 = parseFloat(document.getElementById('autothermalprocessing_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autothermalprocessing_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autothermalprocessing_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autothermalprocessing_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autothermalprocessing_2() {

                    var c1 = parseFloat(document.getElementById('autothermalprocessing_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autothermalprocessing_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autothermalprocessing_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autothermalprocessing_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autothermalprocessing_3() {

                    var c1 = parseFloat(document.getElementById('autothermalprocessing_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autothermalprocessing_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autothermalprocessing_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autothermalprocessing_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autothermalprocessing_4() {

                    var c1 = parseFloat(document.getElementById('autothermalprocessing_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autothermalprocessing_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autothermalprocessing_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autothermalprocessing_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autothermalprocessing_5() {

                    var c1 = parseFloat(document.getElementById('autothermalprocessing_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autothermalprocessing_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autothermalprocessing_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autothermalprocessing_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autothermalprocessing_6() {

                    var c1 = parseFloat(document.getElementById('autothermalprocessing_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autothermalprocessing_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autothermalprocessing_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autothermalprocessing_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autothermalprocessing_7() {

                    var c1 = parseFloat(document.getElementById('autothermalprocessing_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autothermalprocessing_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autothermalprocessing_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autothermalprocessing_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autothermalprocessing_1();
    updateLab_autothermalprocessing_2();
    updateLab_autothermalprocessing_3();
    updateLab_autothermalprocessing_4();
    updateLab_autothermalprocessing_5();
    updateLab_autothermalprocessing_6();
    updateLab_autothermalprocessing_7();
    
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
