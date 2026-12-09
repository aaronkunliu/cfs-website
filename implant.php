<?php
// CFS Implant
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Implant | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Implant: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The master science and process physics of semiconductor ion implantation: mass-analyzed beamline accelerators, LSS projected range (R_p) and straggle (ΔR_p), crystallographic channeling suppression, Pre-Amorphization Implantation (PAI), cryogenic damage freezing, Plasma Doping (PLAD), and single-atom quantum doping.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/implant.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Implant | CFS Masterclasses">
    <meta property="og:description" content="The master science and process physics of semiconductor ion implantation: mass-analyzed beamline accelerators, LSS projected range (R_p) and straggle (ΔR_p), crystallographic channeling suppression, Pre-Amorphization Implantation (PAI), cryogenic damage freezing, Plasma Doping (PLAD), and single-atom quantum doping.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/implant.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/implant.php" style="color: #76b900; font-weight: 700;">Implant <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Particle Accelerator Beamlines & LSS Range Theory to Cryogenic Amorphization & Plasma Immersion Doping
    </div>
    <h1>Implant</h1>
    <p>The master science and process physics of semiconductor ion implantation: mass-analyzed beamline accelerators, LSS projected range (R_p) and straggle (ΔR_p), crystallographic channeling suppression, Pre-Amorphization Implantation (PAI), cryogenic damage freezing, Plasma Doping (PLAD), and single-atom quantum doping.</p>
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

<!-- LEVEL 1: SHOOTING ATOMIC VITAMINS -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Shooting Atomic Vitamins</div>
            <div class="level-subtitle">Discover how particle accelerators shoot dopant atoms to turn silicon into an electric switch.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Silicon Needs Vitamins: Doping</h3>
                <p>Pure single-crystal silicon is actually a very poor conductor of electricity—its atoms are locked in place, with no free electrons to carry electric currents.</p>
                <p>To turn silicon into a working transistor switch, we must inject tiny trace amounts of other elements—called 'dopants' or atomic vitamins! Adding boron or phosphorus gives the silicon free electrical charges that can zip around like lightning.</p>
                <ul>
                    <li><strong>Doping:</strong> Injecting specific foreign atoms into pure silicon to control electrical conductivity.</li><li><strong>Atomic Vitamins:</strong> Only one dopant atom for every million silicon atoms is needed to make a switch!</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Doping Ratio } \approx 1\text{ Dopant Atom per } 10^6\text{ Silicon Atoms}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>The Particle Cannon (Ion Implanter)</h3>
                <p>You cannot simply sprinkle dopant atoms onto a wafer like salt. To get inside the crystal, dopant atoms must be fired at extreme supersonic speeds!</p>
                <p>An ion implanter is a giant miniature particle accelerator. It rips electrons off dopant atoms to turn them into charged ions, accelerates them through high voltage tubes, and fires them straight into the silicon wafer!</p>
                <ul>
                    <li><strong>Ion Implanter:</strong> A million-dollar particle accelerator used inside cleanrooms.</li><li><strong>Ion Beam:</strong> A focused highway of charged atoms moving at millions of miles per hour.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Ion Velocity } v = \sqrt{\frac{2 q V_{\text{accel}}}{m}} \approx 1{,}000{,}000\,\text{m/s}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Stopping in the Silicon: Depth</h3>
                <p>What happens when an energetic ion hits the wafer? It plows into the silicon crystal like a tiny billiard ball, bumping into silicon atoms until it comes to a stop at a specific depth.</p>
                <p>By cranking up the accelerator voltage, engineers can shoot ions deep down into the wafer to build buried electric wells, or use gentle low voltage to place ions right at the very surface.</p>
                <ul>
                    <li><strong>Implant Depth:</strong> How deep the dopant atoms penetrate beneath the surface.</li><li><strong>Acceleration Energy:</strong> Higher energy shoots ions deeper into the crystal.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Implant Energy } E \approx 1\,\text{keV (Shallow)} \text{ to } 500\,\text{keV (Deep)}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Ion Penetration Depth & Energy Simulator</div>
            <div class="lab-subtitle">Adjust accelerator voltage energy (keV) and ion species (Boron vs Arsenic) to calculate penetration depth in silicon.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dopant Ion Species</span><span class="ctrl-val" id="imp_species_l1_val">Boron-11 (Lightweight Ion)</span></div>
                    <input type="range" class="ctrl-slider" id="imp_species_l1" min="0" max="100" step="1" value="Boron-11 (Lightweight Ion)" oninput="document.getElementById('imp_species_l1_val').innerText = this.value + ''; updateLab_implant_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Beam Acceleration Energy (keV)</span><span class="ctrl-val" id="imp_energy_l1_val">30</span></div>
                    <input type="range" class="ctrl-slider" id="imp_energy_l1" min="5" max="100" step="5" value="30" oninput="document.getElementById('imp_energy_l1_val').innerText = this.value + ''; updateLab_implant_1();">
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
                <div class="ro-label">Average Projected Depth (Rp)</div>
                <div class="ro-val" id="imp_depth_out_l1">108.4 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Stopping Mechanism</div>
                <div class="ro-val" id="imp_stopping_l1">Electronic Stopping Dominated</div>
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
        <div class="quiz-q-wrap" id="q-implant_l1_q1">
            <div class="quiz-q-text">What is the primary objective of ion implantation in semiconductor fabrication?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l1_q1', 0)">A) Injecting controlled quantities of dopant impurities (such as Boron or Phosphorus) into specific regions to engineer electrical conductivity</button>                <button class="quiz-option" onclick="checkQuiz('implant_l1_q1', 1)">B) Polishing the wafer surface like a mirror</button>                <button class="quiz-option" onclick="checkQuiz('implant_l1_q1', 2)">C) Melting the silicon into liquid glass</button>                <button class="quiz-option" onclick="checkQuiz('implant_l1_q1', 3)">D) Washing dust off the wafer with water</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-implant_l1_q2">
            <div class="quiz-q-text">What equipment is used to perform ion implantation in cleanroom fabs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l1_q2', 0)">A) A mass-analyzed beamline particle accelerator</button>                <button class="quiz-option" onclick="checkQuiz('implant_l1_q2', 1)">B) A high-temperature kitchen oven</button>                <button class="quiz-option" onclick="checkQuiz('implant_l1_q2', 2)">C) A spray paint compressor gun</button>                <button class="quiz-option" onclick="checkQuiz('implant_l1_q2', 3)">D) An optical camera with a zoom lens</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-implant_l1_q3">
            <div class="quiz-q-text">How does increasing the beam acceleration energy (in keV) change the implanted dopant profile?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l1_q3', 0)">A) Ions penetrate deeper into the silicon crystal substrate</button>                <button class="quiz-option" onclick="checkQuiz('implant_l1_q3', 1)">B) Ions stop closer to the surface</button>                <button class="quiz-option" onclick="checkQuiz('implant_l1_q3', 2)">C) The dopant atoms evaporate into the vacuum pump</button>                <button class="quiz-option" onclick="checkQuiz('implant_l1_q3', 3)">D) The wafer becomes 10 times thicker</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Shooting Atomic Vitamins Mastery Certificate</h4>
            <p>Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsimp1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: N-TYPE VS P-TYPE & BEAMLINE ARCHITECTURE -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">N-Type vs P-Type & Beamline Architecture</div>
            <div class="level-subtitle">Compare donor vs acceptor doping and explore the internal anatomy of an ion implanter.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Donors & Acceptors: N-Type vs P-Type</h3>
                <p>Silicon has 4 valence electrons in its outer shell. If we substitute a silicon atom with an element from Group 15 (Phosphorus or Arsenic, with 5 valence electrons), 4 electrons bind to the lattice, leaving 1 extra free electron! This creates 'N-type' (negative) silicon.</p>
                <p>Conversely, if we substitute with Group 13 (Boron, with 3 valence electrons), there is a missing electron bond called a 'hole'. Holes behave like traveling positive charges, creating 'P-type' (positive) silicon. Placing N-type next to P-type creates a P-N junction diode!</p>
                <ul>
                    <li><strong>N-Type (Donors):</strong> Phosphorus ($P$), Arsenic ($As$), Antimony ($Sb$) donating free conduction electrons.</li><li><strong>P-Type (Acceptors):</strong> Boron ($B$), Gallium ($Ga$), Indium ($In$) generating mobile positive holes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Mass Action Law: } n \cdot p = n_i^2 \approx 1.0 \times 10^{20}\,\text{cm}^{-6} \quad (\text{At } 300\,\text{K})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>The Mass Analyzing Magnet</h3>
                <p>When gas is ionized in the implanter arc chamber (e.g. phosphine $PH_3$ or boron trifluoride $BF_3$), a chaotic soup of ions is created: $B^+, BF^+, BF_2^+, F^+, HF^+$, and heavy metal contaminants.</p>
                <p>To ensure 100% atomic purity, the beam enters a massive 90° dipole analyzing magnet. Magnetic Lorentz force bends the flight path of charged particles into a circle. By tuning the magnetic field ($B$), only the exact target isotope (e.g. $^{11}B^+$) curves into the aperture slit!</p>
                <ul>
                    <li><strong>Lorentz Force Separation:</strong> Radius of curvature depends on mass-to-charge ratio ($m/q$).</li><li><strong>Mass Resolution ($\Delta M / M$):</strong> Separating isotopes like $^{10}B$ from $^{11}B$ cleanly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{bend}} = \frac{m v}{q B} = \frac{1}{B} \sqrt{\frac{2 m V_{\text{accel}}}{q}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Dose Integration & Faraday Cup Telemetry</h3>
                <p>Implant 'dose' ($Q$) is defined as the total number of ions injected per square centimeter of wafer area. Typical doses range from $10^{11}\,\text{ions/cm}^2$ (light threshold adjust) to $10^{16}\,\text{ions/cm}^2$ (heavy source/drain contacts).</p>
                <p>How does the machine count trillions of invisible atoms? The beam current ($I_{\text{beam}}$) is continuously collected in a specialized sensor called a 'Faraday cup'. High-precision digital current integrators measure electrical charge in real time: when $\int I\,dt$ reaches the target, the beam shutter closes instantly!</p>
                <ul>
                    <li><strong>Implant Dose ($Q$):</strong> Total injected ion fluence ($\text{ions/cm}^2$).</li><li><strong>Faraday Cup:</strong> Deep carbon-lined sensor capturing beam electrical current with $&lt; 0.5\%$ calibration error.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q = \frac{1}{q \cdot A_{\text{wafer}}} \int_0^{t_{\text{implant}}} I_{\text{beam}}(t)\,dt$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Mass Spectrometer Magnet Bending Solver</div>
            <div class="lab-subtitle">Tune analyzing magnet magnetic field (Tesla) to steer specific isotopes (B-11, BF2, P-31, As-75) cleanly through the selection slit.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Analyzing Magnet Field (Tesla)</span><span class="ctrl-val" id="imp_mag_field_l2_val">0.38</span></div>
                    <input type="range" class="ctrl-slider" id="imp_mag_field_l2" min="0.1" max="1.2" step="0.02" value="0.38" oninput="document.getElementById('imp_mag_field_l2_val').innerText = this.value + ''; updateLab_implant_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Extraction Voltage (kV)</span><span class="ctrl-val" id="imp_beam_acc_l2_val">30</span></div>
                    <input type="range" class="ctrl-slider" id="imp_beam_acc_l2" min="10" max="60" step="5" value="30" oninput="document.getElementById('imp_beam_acc_l2_val').innerText = this.value + ''; updateLab_implant_2();">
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
                <div class="ro-label">Transmitted Ion Specie</div>
                <div class="ro-val" id="imp_selected_iso_l2">Boron-11 (11B+) Selected</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Beam Alignment Status</div>
                <div class="ro-val" id="imp_slit_align_l2">CENTERED: 100% Transmission</div>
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
        <div class="quiz-q-wrap" id="q-implant_l2_q1">
            <div class="quiz-q-text">Why does adding phosphorus or arsenic atoms to pure silicon create an N-type semiconductor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l2_q1', 0)">A) Group 15 elements have 5 valence electrons, providing one extra unbonded electron that enters the conduction band</button>                <button class="quiz-option" onclick="checkQuiz('implant_l2_q1', 1)">B) Phosphorus turns silicon into copper metal</button>                <button class="quiz-option" onclick="checkQuiz('implant_l2_q1', 2)">C) Phosphorus freezes electrons so they stop moving</button>                <button class="quiz-option" onclick="checkQuiz('implant_l2_q1', 3)">D) Phosphorus makes the silicon magnetic</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-implant_l2_q2">
            <div class="quiz-q-text">How does the mass analyzing magnet in an ion implanter ensure atomic purity of the dopant beam?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l2_q2', 0)">A) Lorentz magnetic force bends ions on trajectories proportional to their mass-to-charge ratio (m/q), filtering out unwanted molecular fragments and heavy metals through a narrow slit</button>                <button class="quiz-option" onclick="checkQuiz('implant_l2_q2', 1)">B) High-frequency electrostatic deflection grids selectively decelerate parasitic contaminant ions</button>                <button class="quiz-option" onclick="checkQuiz('implant_l2_q2', 2)">C) RF quadrupole mass filters reject neutral species through resonant axial ejection</button>                <button class="quiz-option" onclick="checkQuiz('implant_l2_q2', 3)">D) Magnetic mirror fields reflect low-mass hydrogen isotopes while transmitting heavy dopant ions</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-implant_l2_q3">
            <div class="quiz-q-text">What cleanroom sensor counts the exact number of implanted ions per square centimeter in real time?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l2_q3', 0)">A) A Faraday cup connected to a precision electronic current integrator</button>                <button class="quiz-option" onclick="checkQuiz('implant_l2_q3', 1)">B) A surface acoustic wave mass resonator positioned adjacent to the chuck</button>                <button class="quiz-option" onclick="checkQuiz('implant_l2_q3', 2)">C) An in-situ spectroscopic ellipsometer monitoring surface reflectance drift</button>                <button class="quiz-option" onclick="checkQuiz('implant_l2_q3', 3)">D) A secondary electron emission grid coupled to an electrostatic voltmeter</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: N-Type vs P-Type & Beamline Architecture Mastery Certificate</h4>
            <p>Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsimp2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: CLASSICAL LSS RANGE THEORY & GAUSSIAN PROFILES -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Classical LSS Range Theory & Gaussian Profiles</div>
            <div class="level-subtitle">Calculate projected range (Rp), longitudinal straggle (ΔRp), and electronic vs nuclear stopping.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>LSS Theory & Stopping Mechanisms</h3>
                <p>In 1963, Jens Lindhard, Morten Scharff, and Palle Schiøtt published 'LSS Theory'—the foundational analytical framework for particle deceleration in matter. As an ion penetrates a crystal, it loses energy through two simultaneous mechanisms: Nuclear Stopping ($S_n$) and Electronic Stopping ($S_e$).</p>
                <p>Nuclear stopping involves elastic collisions with atomic silicon nuclei, causing significant angular deflection and severe crystal damage (dominant at low energies). Electronic stopping involves inelastic drag against target electron clouds, acting like viscous friction with zero angular deflection (dominant at high energies).</p>
                <ul>
                    <li><strong>Nuclear Stopping Power ($S_n$):</strong> Elastic billiard-ball collisions displacing silicon atoms.</li><li><strong>Electronic Stopping Power ($S_e$):</strong> Inelastic viscous electron drag slowing ions smoothly.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dE}{dx} = -N \left[ S_n(E) + S_e(E) \right] \quad (S_e \propto \sqrt{E})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>The Gaussian Concentration Distribution</h3>
                <p>Because stopping collisions are statistical random events, implanted ions do not stop at a single sharp plane. Instead, they form a bell-shaped Gaussian depth distribution centered at the Projected Range ($R_p$).</p>
                <p>The spread of the profile along the beam direction is called the Longitudinal Straggle ($\Delta R_p$). The spatial distribution is mathematically defined by the total implanted dose ($Q$), projected range ($R_p$), and straggle ($\Delta R_p$).</p>
                <ul>
                    <li><strong>Projected Range ($R_p$):</strong> Mean penetration depth beneath the wafer surface.</li><li><strong>Longitudinal Straggle ($\Delta R_p$):</strong> Standard deviation ($1\sigma$) of the depth distribution.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C(x) = \frac{Q}{\sqrt{2\pi}\Delta R_p} \exp\left(-\frac{(x - R_p)^2}{2\Delta R_p^2}\right) \quad \implies \quad C_{\max} = \frac{Q}{\sqrt{2\pi}\Delta R_p}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Lateral Straggle ($\Delta R_\perp$) & Mask Undercut</h3>
                <p>Ions do not travel exclusively in straight lines; nuclear scattering knocks them sideways. The standard deviation of lateral spread perpendicular to the beam axis is the Lateral Straggle ($\Delta R_\perp$).</p>
                <p>Even if an implant mask has a razor-sharp vertical wall, lateral straggle causes dopant ions to scatter sideways beneath the photoresist or gate edge. Circuit designers must account for this 'lateral encroachment' when designing short-channel MOSFETs.</p>
                <ul>
                    <li><strong>Lateral Straggle ($\Delta R_\perp$):</strong> Sideways Gaussian scattering beneath mask edges ($0.6-0.8 \times \Delta R_p$).</li><li><strong>Effective Channel Length ($L_{\text{eff}}$):</strong> Reduced from physical gate length by $2 \Delta L_{\text{lateral}}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C(x, y) = \frac{Q}{2\pi \Delta R_p \Delta R_\perp} \exp\left(-\frac{(x - R_p)^2}{2\Delta R_p^2}\right) \exp\left(-\frac{y^2}{2\Delta R_\perp^2}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">LSS Gaussian Depth Profile & Peak Concentration Solver</div>
            <div class="lab-subtitle">Calculate Gaussian dopant concentration C(x), peak concentration Cmax, and junction depth for Boron and Arsenic implants.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Implant Dose (ions/cm²)</span><span class="ctrl-val" id="imp_dose_l3_val">14.5</span></div>
                    <input type="range" class="ctrl-slider" id="imp_dose_l3" min="12" max="16" step="0.5" value="14.5" oninput="document.getElementById('imp_dose_l3_val').innerText = this.value + ''; updateLab_implant_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Implant Energy (keV)</span><span class="ctrl-val" id="imp_energy_l3_val">40</span></div>
                    <input type="range" class="ctrl-slider" id="imp_energy_l3" min="10" max="120" step="5" value="40" oninput="document.getElementById('imp_energy_l3_val').innerText = this.value + ''; updateLab_implant_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dopant Element</span><span class="ctrl-val" id="imp_dopant_l3_val">Boron in Silicon</span></div>
                    <input type="range" class="ctrl-slider" id="imp_dopant_l3" min="0" max="100" step="1" value="Boron in Silicon" oninput="document.getElementById('imp_dopant_l3_val').innerText = this.value + ''; updateLab_implant_3();">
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
                <div class="ro-label">Projected Range (Rp)</div>
                <div class="ro-val" id="imp_rp_l3">142.8 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Peak Dopant Concentration</div>
                <div class="ro-val" id="imp_cmax_l3">2.84 x 10^19 cm^-3</div>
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
        <div class="quiz-q-wrap" id="q-implant_l3_q1">
            <div class="quiz-q-text">According to LSS range theory, what is the primary physical difference between nuclear stopping and electronic stopping?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l3_q1', 0)">A) Nuclear stopping involves elastic collisions with atomic nuclei that cause crystal damage, while electronic stopping involves smooth inelastic drag against electrons</button>                <button class="quiz-option" onclick="checkQuiz('implant_l3_q1', 1)">B) Nuclear stopping creates nuclear explosions inside the chip</button>                <button class="quiz-option" onclick="checkQuiz('implant_l3_q1', 2)">C) Electronic stopping only occurs when electricity is turned on</button>                <button class="quiz-option" onclick="checkQuiz('implant_l3_q1', 3)">D) There is no difference between them</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-implant_l3_q2">
            <div class="quiz-q-text">What mathematical distribution describes the depth profile of an ion implant into an amorphous substrate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l3_q2', 0)">A) A Gaussian bell curve defined by Projected Range (Rp) and Longitudinal Straggle (ΔRp)</button>                <button class="quiz-option" onclick="checkQuiz('implant_l3_q2', 1)">B) A straight horizontal line</button>                <button class="quiz-option" onclick="checkQuiz('implant_l3_q2', 2)">C) A square step function with sharp vertical edges</button>                <button class="quiz-option" onclick="checkQuiz('implant_l3_q2', 3)">D) A sine wave oscillating between positive and negative</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-implant_l3_q3">
            <div class="quiz-q-text">What design consequence results from Lateral Straggle (ΔR_perp) during source/drain implant under a gate electrode?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l3_q3', 0)">A) Dopant ions scatter sideways underneath the gate edge, reducing the effective channel length (Leff)</button>                <button class="quiz-option" onclick="checkQuiz('implant_l3_q3', 1)">B) The transistor gate turns into glass</button>                <button class="quiz-option" onclick="checkQuiz('implant_l3_q3', 2)">C) The wafer becomes warped like a taco</button>                <button class="quiz-option" onclick="checkQuiz('implant_l3_q3', 3)">D) The threshold voltage becomes negative infinity</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Classical LSS Range Theory & Gaussian Profiles Mastery Certificate</h4>
            <p>Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsimp3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: CRYSTALLOGRAPHIC CHANNELING & SUPPRESSION -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate (Freshman–Sophomore)</div>
            <div class="level-title">Crystallographic Channeling & Suppression</div>
            <div class="level-subtitle">Conquer open axial channels, critical channeling angles, and pre-amorphization implants (PAI).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>The Crystallographic Channeling Phenomenon</h3>
                <p>Real silicon wafers are not amorphous; they are perfect single crystals arranged in a diamond cubic lattice. When viewed along specific crystalline axes (e.g. $\langle 100 \rangle$ or $\langle 110 \rangle$), the lattice reveals open, empty atomic corridors called 'channels'.</p>
                <p>If an ion beam strikes parallel to these corridors, ions experience gentle glancing electrostatic steering from atomic rows instead of direct nuclear collisions. Ions glide down these open channels without nuclear stopping, penetrating multiple times deeper than LSS theory predicts ('channeling tail').</p>
                <ul>
                    <li><strong>Axial & Planar Channeling:</strong> Ions guided along open crystal corridors.</li><li><strong>Channeling Tail:</strong> Deep uncontrolled dopant tails destroying ultra-shallow junction scaling.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\psi_{\text{crit}} = \sqrt{\frac{2 Z_1 Z_2 e^2}{E \cdot d_{\text{atomic}}}} \quad (\text{Lindhard Critical Channeling Angle: } \sim 2^\circ - 4^\circ)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Channeling Suppression: Tilt & Twist Angles</h3>
                <p>To prevent ions from steering into channels, implanters do not shoot perpendicular to the wafer ($0^\circ$). Instead, the wafer chuck tilts the substrate by a standardized tilt angle (typically $7^\circ$) and twists by an azimuthal angle (typically $22^\circ$).</p>
                <p>Tilting ($7^\circ / 22^\circ$) presents a dense, random projection of silicon atoms to the incoming beam, effectively simulating an amorphous target and eliminating axial channeling corridors.</p>
                <ul>
                    <li><strong>Tilt Angle ($\theta \approx 7^\circ$):</strong> Oblique beam incidence breaking axial symmetry.</li><li><strong>Twist Angle ($\phi \approx 22^\circ$):</strong> Azimuthal rotation avoiding planar channeling planes.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Effective Impact Angle } \psi = \arccos\left(\cos\theta \cos\theta_{\text{axis}} + \sin\theta \sin\theta_{\text{axis}} \cos(\phi - \phi_{\text{axis}})\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Pre-Amorphization Implantation (PAI)</h3>
                <p>Even with tilt and twist, lightweight ions (like Boron-11) have high critical channeling angles and still scatter into planar channels. For sub-10nm Ultra-Shallow Junctions (USJ), tilt alone is insufficient.</p>
                <p>Fabs execute Pre-Amorphization Implantation (PAI). First, heavy neutral ions—such as Germanium ($^{74}Ge^+$) or Silicon ($^{28}Si^+$)—are implanted at high dose. These heavy projectiles shatter the crystalline lattice, converting the top 30 nanometers into amorphous, random silicon. The subsequent boron implant enters a truly amorphous sponge, eradicating channeling 100%!</p>
                <ul>
                    <li><strong>PAI Ions (Ge / Si):</strong> Isoelectronic neutral ions destroying crystal order without electrical doping.</li><li><strong>Amorphous Layer Depth ($t_{\text{amorph}}$):</strong> Sharp amorphous-to-crystalline ($a/c$) interface ready for solid-phase epitaxy.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D_{\text{amorph}} \ge 5.0 \times 10^{14}\,\text{ions/cm}^2 \quad (\text{Threshold Damage Energy Density: } \sim 12\,\text{eV/atom})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Crystallographic Channeling & Tilt Angle Solver</div>
            <div class="lab-subtitle">Simulate channeling tail depth and evaluate channeling suppression comparing 0° normal incidence, 7° tilt, and Germanium PAI.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wafer Alignment Scheme</span><span class="ctrl-val" id="imp_orient_l4_val">7° Tilt / 22° Twist (Standard Geometric)</span></div>
                    <input type="range" class="ctrl-slider" id="imp_orient_l4" min="0" max="100" step="1" value="7° Tilt / 22° Twist (Standard Geometric)" oninput="document.getElementById('imp_orient_l4_val').innerText = this.value + ''; updateLab_implant_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Boron Beam Energy (keV)</span><span class="ctrl-val" id="imp_energy_l4_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="imp_energy_l4" min="2" max="20" step="1" value="5" oninput="document.getElementById('imp_energy_l4_val').innerText = this.value + ''; updateLab_implant_4();">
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
                <div class="ro-label">Maximum Dopant Tail Depth</div>
                <div class="ro-val" id="imp_tail_depth_l4">34.2 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Junction Abruptness</div>
                <div class="ro-val" id="imp_usj_state_l4">Suppressed Channeling (USJ Compliant)</div>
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
        <div class="quiz-q-wrap" id="q-implant_l4_q1">
            <div class="quiz-q-text">What physical mechanism causes 'crystallographic channeling' when implanting ions along low-index crystal axes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l4_q1', 0)">A) Ions travel along open corridors in the lattice, experiencing gentle glancing collisions that guide them deep into the crystal without normal nuclear stopping</button>                <button class="quiz-option" onclick="checkQuiz('implant_l4_q1', 1)">B) The wafer develops microscopic cracks that suck ions in</button>                <button class="quiz-option" onclick="checkQuiz('implant_l4_q1', 2)">C) The silicon wafer melts along lines</button>                <button class="quiz-option" onclick="checkQuiz('implant_l4_q1', 3)">D) Electrons repel the ions out of the cleanroom</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-implant_l4_q2">
            <div class="quiz-q-text">Why is Pre-Amorphization Implantation (PAI) with heavy neutral ions (like Ge+) performed before shallow boron implants?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l4_q2', 0)">A) Heavy Ge+ ions destroy the crystal lattice, converting the surface into an amorphous layer that completely eliminates channeling paths for boron</button>                <button class="quiz-option" onclick="checkQuiz('implant_l4_q2', 1)">B) Ge+ ions form an interfacial dielectric barrier that prevents boron from diffusing deeper</button>                <button class="quiz-option" onclick="checkQuiz('implant_l4_q2', 2)">C) Ge+ ions induce tensile strain that accelerates substitutional boron solubility</button>                <button class="quiz-option" onclick="checkQuiz('implant_l4_q2', 3)">D) Ge+ ions getter background oxygen impurities into deep inactive complexes</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-implant_l4_q3">
            <div class="quiz-q-text">Why are standard wafer chucks tilted by 7° and twisted by 22° during ion implantation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l4_q3', 0)">A) To ensure incoming ions strike the crystal at oblique angles that avoid aligning with open axial and planar channeling directions</button>                <button class="quiz-option" onclick="checkQuiz('implant_l4_q3', 1)">B) To keep the wafer from falling off the chuck</button>                <button class="quiz-option" onclick="checkQuiz('implant_l4_q3', 2)">C) To reflect room light away from the operator's eyes</button>                <button class="quiz-option" onclick="checkQuiz('implant_l4_q3', 3)">D) To compensate for Earth's magnetic field</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Crystallographic Channeling & Suppression Mastery Certificate</h4>
            <p>Conferred for mastery of Level 4 (Academic Level 4 • Undergraduate (Freshman–Sophomore)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsimp4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: LATTICE DAMAGE, EOR DEFECTS & CRYO-IMPLANTATION -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Advanced Undergraduate (Junior–Senior)</div>
            <div class="level-title">Lattice Damage, EOR Defects & Cryo-Implantation</div>
            <div class="level-subtitle">Model Frenkel pair defect cascades, End-Of-Range (EOR) dislocation loops, and cryogenic implants.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Displacement Cascades & Frenkel Pairs</h3>
                <p>Every time an energetic ion collides with a silicon nucleus, it transfers enough kinetic energy ($&gt; 15\,\text{eV}$) to violently kick the atom out of its lattice site, creating a vacancy (empty site) and an interstitial (wandering atom)—a 'Frenkel pair'.</p>
                <p>The dislodged silicon atom becomes a high-energy projectile itself, colliding with secondary atoms in a violent chain reaction known as a 'displacement cascade'. A single $50\,\text{keV}$ arsenic ion creates over 1,000 displaced interstitial atoms along its sub-microscopic track!</p>
                <ul>
                    <li><strong>Frenkel Pair:</strong> Point defect consisting of a vacancy ($V$) and an interstitial ($I$).</li><li><strong>Kinchin-Pease Model:</strong> $N_{\text{displacements}} \approx \frac{0.8 \cdot E_{\text{nuclear}}}{2 E_d}$ ($E_d \approx 15\,\text{eV}$ for silicon).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$N_{\text{displaced}} = \frac{0.8 \cdot E_n}{2 E_d} \quad (E_d = 15\,\text{eV} \implies \sim 1{,}200 \text{ defects per ion})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>End-Of-Range (EOR) Defects & Transient Enhanced Diffusion (TED)</h3>
                <p>When Pre-Amorphization Implantation (PAI) amorphizes the top silicon layer, a severe concentration of excess interstitials accumulates just below the amorphous-to-crystalline ($a/c$) boundary—known as End-Of-Range (EOR) damage.</p>
                <p>During subsequent annealing, these excess interstitials coalesce into rod-like $\{311\}$ defects and dislocation loops. As $\{311\}$ defects dissolve, they emit bursts of free interstitials that dramatically accelerate boron diffusion by up to $10{,}000\times$ (Transient Enhanced Diffusion, TED), destroying shallow junction profiles.</p>
                <ul>
                    <li><strong>End-Of-Range (EOR):</strong> Dense band of interstitial defects trapped immediately below the $a/c$ interface.</li><li><strong>Transient Enhanced Diffusion (TED):</strong> Interstitial-mediated rapid diffusion spreading dopant profiles.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D_B^{\text{TED}} = D_B^0 \cdot \left( \frac{[I]}{[I]_{\text{equilibrium}}} \right) \quad (\text{Enhancement Factor } \frac{[I]}{[I]_{eq}} > 10^4)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Cryogenic Ion Implantation ($-100^\circ\text{C}$)</h3>
                <p>At room temperature, silicon undergoes 'dynamic self-annealing' during implantation: room-temperature thermal energy allows vacancies and interstitials to migrate and recombine, leaving a diffuse, poorly defined amorphous boundary that generates massive EOR dislocation loops.</p>
                <p>Cryogenic Implantation chills the electrostatic chuck to $-100^\circ\text{C}$ using liquid nitrogen. Freezing the crystal suppresses all dynamic self-annealing, dropping the required amorphization dose by $5\times$ and forming an atomically flat, abrupt $a/c$ interface with zero residual EOR dislocations upon annealing.</p>
                <ul>
                    <li><strong>Dynamic Self-Annealing Suppression:</strong> Freezing point defects in place during ion impact.</li><li><strong>Sub-10nm Abrupt Junctions:</strong> Slashing EOR defect density to zero and suppressing TED.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Amorphization Dose Reduction: } D_{\text{th}}(-100^\circ\text{C}) \approx \frac{1}{5} \cdot D_{\text{th}}(+23^\circ\text{C})$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Cryo-Implant vs Room Temp Damage & EOR Solver</div>
            <div class="lab-subtitle">Calculate amorphization depth, EOR interstitial defect density, and TED diffusion enhancement comparing room temp vs cryo (-100°C) implants.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wafer Chuck Temp (°C)</span><span class="ctrl-val" id="imp_chuck_t_l5_val">-80</span></div>
                    <input type="range" class="ctrl-slider" id="imp_chuck_t_l5" min="-100" max="40" step="10" value="-80" oninput="document.getElementById('imp_chuck_t_l5_val').innerText = this.value + ''; updateLab_implant_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>PAI Germanium Dose (10^14 /cm²)</span><span class="ctrl-val" id="imp_ge_dose_l5_val">6</span></div>
                    <input type="range" class="ctrl-slider" id="imp_ge_dose_l5" min="2" max="15" step="1" value="6" oninput="document.getElementById('imp_ge_dose_l5_val').innerText = this.value + ''; updateLab_implant_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Germanium Energy (keV)</span><span class="ctrl-val" id="imp_ge_energy_l5_val">25</span></div>
                    <input type="range" class="ctrl-slider" id="imp_ge_energy_l5" min="10" max="50" step="5" value="25" oninput="document.getElementById('imp_ge_energy_l5_val').innerText = this.value + ''; updateLab_implant_5();">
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
                <div class="ro-label">Amorphous Layer Depth</div>
                <div class="ro-val" id="imp_ac_depth_l5">36.4 nm (Sharp a/c Interface)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">TED Interstitial Enhancement</div>
                <div class="ro-val" id="imp_ted_boost_l5">Zero EOR Loops (TED Quenched)</div>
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
        <div class="quiz-q-wrap" id="q-implant_l5_q1">
            <div class="quiz-q-text">What physical defect structure is generated when an energetic projectile ion kicks a silicon atom out of its lattice site?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l5_q1', 0)">A) A Frenkel pair (consisting of a vacant lattice site and an interstitial silicon atom)</button>                <button class="quiz-option" onclick="checkQuiz('implant_l5_q1', 1)">B) An anti-phase domain boundary along {111} glide planes</button>                <button class="quiz-option" onclick="checkQuiz('implant_l5_q1', 2)">C) A micro-twin stack formed by localized shear stress</button>                <button class="quiz-option" onclick="checkQuiz('implant_l5_q1', 3)">D) An amorphous nanopore void surrounded by oxidized silicon atoms</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-implant_l5_q2">
            <div class="quiz-q-text">What is Transient Enhanced Diffusion (TED) and why does it degrade shallow junction scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l5_q2', 0)">A) Excess interstitial silicon atoms emitted from End-Of-Range (EOR) damage accelerate dopant diffusion by thousands of times during initial thermal anneal</button>                <button class="quiz-option" onclick="checkQuiz('implant_l5_q2', 1)">B) Subsurface vacancy clusters that pin dopant atoms into electrically inactive states</button>                <button class="quiz-option" onclick="checkQuiz('implant_l5_q2', 2)">C) Electromigration driven by high local displacement current densities</button>                <button class="quiz-option" onclick="checkQuiz('implant_l5_q2', 3)">D) Surface out-gassing of volatile dopant hydrides during rapid thermal ramp-up</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-implant_l5_q3">
            <div class="quiz-q-text">Why does Cryogenic Ion Implantation (-100°C) dramatically improve junction abruptness compared to room-temperature implantation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l5_q3', 0)">A) Freezing the crystal suppresses dynamic self-annealing, forming an atomically sharp amorphous boundary that recrystallizes without residual EOR defects</button>                <button class="quiz-option" onclick="checkQuiz('implant_l5_q3', 1)">B) Liquid nitrogen makes the silicon wafer invisible</button>                <button class="quiz-option" onclick="checkQuiz('implant_l5_q3', 2)">C) Cryo implants turn dopant atoms into superconductors</button>                <button class="quiz-option" onclick="checkQuiz('implant_l5_q3', 3)">D) Cryo implants require zero electrical power</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Lattice Damage, EOR Defects & Cryo-Implantation Mastery Certificate</h4>
            <p>Conferred for mastery of Level 5 (Academic Level 5 • Advanced Undergraduate (Junior–Senior)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsimp5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: ULTRA-SHALLOW JUNCTIONS (USJ) & PLASMA DOPING (PLAD) -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Master of Science (M.S.) & Graduate</div>
            <div class="level-title">Ultra-Shallow Junctions (USJ) & Plasma Doping (PLAD)</div>
            <div class="level-subtitle">Engineer sub-5nm junction depths: molecular cluster ions, carbon co-implants, and plasma immersion.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Ultra-Shallow Junctions & Carbon Co-Implantation</h3>
                <p>In sub-5nm transistors, source/drain extension junctions must be shallower than 10 nanometers, with an abruptness steeper than $1.5\,\text{nm/decade}$. Standard boron implants diffuse too far during thermal activation.</p>
                <p>Fabs co-implant Carbon ($^{12}C^+$) along with boron. Carbon atoms act as powerful interstitial 'sinks' (trapping silicon interstitials by forming immobile substitutional carbon complexes $C_s - I$). By absorbing the interstitial flood that drives Transient Enhanced Diffusion, carbon co-doping completely freezes boron in place, yielding record junction abruptness.</p>
                <ul>
                    <li><strong>Carbon Interstitial Trap:</strong> Carbon co-implants absorbing excess interstitials to quench TED.</li><li><strong>Junction Abruptness:</strong> Steeper than $1.5\,\text{nm/decade}$ across $10^{18}\text{ to }10^{20}\,\text{cm}^{-3}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_s + I \rightleftharpoons (C-I) \quad \implies \quad [I]_{\text{free}} \to [I]_{\text{eq}} \quad (\text{TED Suppressed by } > 95\%)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Molecular Cluster Ion Implantation ($B_{10}H_{14}$, $B_{18}H_{22}$)</h3>
                <p>Extracting high-current ion beams at sub-kilovolt energies ($&lt; 500\,\text{eV}$) is plagued by space-charge beam blowup (Child-Langmuir limit), causing beam currents to collapse and killing tool throughput.</p>
                <p>Molecular cluster implantation solves this by implanting heavy borane molecules like decaborane ($B_{10}H_{14}$) or octadecaborane ($B_{18}H_{22}$). Accelerating a $B_{18}H_{22}$ cluster at $9\,\text{keV}$ delivers 18 boron atoms simultaneously, with each individual boron atom carrying only $500\,\text{eV}$ of effective energy!</p>
                <ul>
                    <li><strong>Decaborane / Octadecaborane:</strong> Large boron cage molecules providing high equivalent beam current at ultra-low energy.</li><li><strong>Energy Partitioning:</strong> $E_{\text{effective}}(B) = E_{\text{cluster}} \cdot \frac{m_B}{m_{\text{cluster}}}$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{boron}} = E_{\text{molecule}} \cdot \left(\frac{10.81}{210.6}\right) \approx \frac{E_{\text{molecule}}}{19.5} \quad (B_{18}H_{22})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Plasma Immersion Ion Implantation (PIII / PLAD)</h3>
                <p>Conventional beamline implanters fire unidirectional line-of-sight beams. In 3D FinFETs and GAA nanosheets, vertical fin sidewalls must be doped with identical concentration from top to bottom.</p>
                <p>Plasma Doping (PLAD or PIII) immerses the 3D wafer directly inside a dense RF dopant plasma ($BF_3, B_2H_6, AsH_3$). Pulsing the wafer substrate with negative voltage pulses accelerates ions radially from the surrounding plasma sheath, achieving 100% conformal 3D doping across vertical fin sidewalls.</p>
                <ul>
                    <li><strong>Conformal 3D Doping:</strong> Omnidirectional plasma sheath implanting vertical 3D FinFET sidewalls.</li><li><strong>Ultra-High Throughput:</strong> Massive dose delivery ($&gt; 10^{16}\,\text{cm}^{-2}$) in seconds regardless of wafer size.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$J_{\text{ion}} = \frac{4}{9}\epsilon_0 \sqrt{\frac{2q}{m}} \frac{V_0^{3/2}}{s(t)^2} \quad (\text{Child-Langmuir Sheath Expansion})$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Molecular Cluster Energy & 3D Conformal Doping Solver</div>
            <div class="lab-subtitle">Calculate effective boron sub-implant energy and FinFET 3D sidewall conformal doping ratio comparing beamline vs PLAD.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Doping Delivery Architecture</span><span class="ctrl-val" id="imp_tech_l6_val">Plasma Immersion Doping (PLAD - Conformal)</span></div>
                    <input type="range" class="ctrl-slider" id="imp_tech_l6" min="0" max="100" step="1" value="Plasma Immersion Doping (PLAD - Conformal)" oninput="document.getElementById('imp_tech_l6_val').innerText = this.value + ''; updateLab_implant_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Total Accelerating Voltage (kV)</span><span class="ctrl-val" id="imp_beam_v_l6_val">8</span></div>
                    <input type="range" class="ctrl-slider" id="imp_beam_v_l6" min="2" max="18" step="1" value="8" oninput="document.getElementById('imp_beam_v_l6_val').innerText = this.value + ''; updateLab_implant_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>FinFET Fin Aspect Ratio (H / W)</span><span class="ctrl-val" id="imp_fin_ar_l6_val">5</span></div>
                    <input type="range" class="ctrl-slider" id="imp_fin_ar_l6" min="2" max="8" step="1" value="5" oninput="document.getElementById('imp_fin_ar_l6_val').innerText = this.value + ''; updateLab_implant_6();">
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
                <div class="ro-label">Effective Boron Energy</div>
                <div class="ro-val" id="imp_eff_eb_l6">0.41 keV (Ultra-Shallow)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Fin Sidewall Conformality</div>
                <div class="ro-val" id="imp_conform_l6">96.5% (Full 3D Fin Wrap)</div>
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
        <div class="quiz-q-wrap" id="q-implant_l6_q1">
            <div class="quiz-q-text">How does Carbon co-implantation enable ultra-shallow, sub-10nm boron junctions in advanced logic?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l6_q1', 0)">A) Carbon forms immobile complexes with interstitial silicon atoms, preventing them from pairing with boron and driving kick-out diffusion</button>                <button class="quiz-option" onclick="checkQuiz('implant_l6_q1', 1)">B) Carbon forms a high-k dielectric barrier that pins boron along the source/drain interface</button>                <button class="quiz-option" onclick="checkQuiz('implant_l6_q1', 2)">C) Carbon increases bulk electron mobility by suppressing acoustic phonon scattering</button>                <button class="quiz-option" onclick="checkQuiz('implant_l6_q1', 3)">D) Carbon acts as a p-type co-dopant that lowers the contact Schottky barrier height</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-implant_l6_q2">
            <div class="quiz-q-text">What major beam transport problem is solved by using molecular cluster ions (like B18H22) instead of monomer B+ ions at sub-keV energies?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l6_q2', 0)">A) Overcoming space-charge beam blowup (Child-Langmuir limit), allowing high-current beam transport at high acceleration voltages while delivering ultra-shallow sub-keV atoms</button>                <button class="quiz-option" onclick="checkQuiz('implant_l6_q2', 1)">B) Eliminating beam neutral fractions through continuous in-flight ionization</button>                <button class="quiz-option" onclick="checkQuiz('implant_l6_q2', 2)">C) Suppressing secondary electron emission from the Faraday cup target</button>                <button class="quiz-option" onclick="checkQuiz('implant_l6_q2', 3)">D) Preventing photoresist carbonization through low-dose pulsed extraction</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-implant_l6_q3">
            <div class="quiz-q-text">Why is Plasma Immersion Ion Implantation (PLAD / PIII) preferred over beamline implanters for doping 3D FinFET and GAA nanosheet sidewalls?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l6_q3', 0)">A) PLAD surrounds 3D structures with an omnidirectional plasma sheath, implanting vertical sidewalls with near 100% conformal doping</button>                <button class="quiz-option" onclick="checkQuiz('implant_l6_q3', 1)">B) PLAD operates at ultra-high energies exceeding 2 MeV to punch through FinFET fins</button>                <button class="quiz-option" onclick="checkQuiz('implant_l6_q3', 2)">C) PLAD eliminates all surface damage by maintaining zero ion kinetic energy</button>                <button class="quiz-option" onclick="checkQuiz('implant_l6_q3', 3)">D) PLAD relies on thermal decomposition rather than electrostatic acceleration</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Ultra-Shallow Junctions (USJ) & Plasma Doping (PLAD) Mastery Certificate</h4>
            <p>Conferred for mastery of Level 6 (Academic Level 6 • Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsimp6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: QUANTUM DOPING & ATOMIC SINGLE-ION IMPLANTATION -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Ph.D., Research Scientist & Technical Fellow</div>
            <div class="level-title">Quantum Doping & Atomic Single-Ion Implantation</div>
            <div class="level-subtitle">Pioneer deterministic single-atom spin qubits and conquer random dopant fluctuations (RDF).</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Random Dopant Fluctuations (RDF) in Sub-2nm Nodes</h3>
                <p>In a 3nm logic gate channel ($W = 15\,\text{nm}, L = 12\,\text{nm}$), an intentional channel doping of $10^{18}\,\text{cm}^{-3}$ corresponds to an average of only 5 dopant atoms in the entire transistor!</p>
                <p>Due to Poisson statistics ($\sigma_N = \sqrt{N}$), having $5 \pm 2.2$ dopant atoms represents a massive $\pm 45\%$ variation in dopant count from transistor to transistor. This Random Dopant Fluctuation (RDF) causes severe threshold voltage ($V_{th}$) scatter, driving modern GAA logic to transition to nominally undoped channels.</p>
                <ul>
                    <li><strong>Pelgrom's Law:</strong> $\sigma_{Vth} = \frac{A_{VT}}{\sqrt{W \cdot L}}$ (matching transistor threshold variation).</li><li><strong>Undoped GAA Channels:</strong> Eliminating channel implants entirely, relying strictly on work function metal tuning.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{Vth} = \frac{q}{C_{ox}} \sqrt{\frac{N_A W_d}{3 W L}} \propto \frac{1}{\sqrt{W \cdot L}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Deterministic Single-Ion Implantation for Quantum Qubits</h3>
                <p>In quantum computing, donor electron and nuclear spins in silicon (such as single Phosphorus-31, $^{31}P$ atoms) exhibit coherence times exceeding 30 seconds, serving as world-record solid-state spin qubits.</p>
                <p>Fabricating silicon quantum processors requires 'deterministic single-ion implantation'—detecting the arrival of exactly ONE ion with 99.9% certainty. Specialized implanters use scanning probe nanostencils coupled with ultra-sensitive in-situ single-electron transistor (SET) electrometers that register the ionization charge pulse of a single arriving phosphorus ion.</p>
                <ul>
                    <li><strong>Single-Ion Detection:</strong> On-chip charge detection registering electron-hole pairs from a single ion impact.</li><li><strong>Single-Atom Spin Qubit:</strong> Nuclear spin ($I=1/2$) of $^{31}P$ in isotopically purified $^{28}Si$ with 99.99% coherence.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Single-Ion Signal: } Q_{\text{generated}} = q \cdot \frac{E_{\text{ion}}}{E_{\text{eh}}} \quad (E_{\text{eh}} = 3.6\,\text{eV in Silicon})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Cryogenic Sub-Surface Amorphization in 3D CFETs</h3>
                <p>Complementary FETs (CFET) stack nFET transistors vertically on top of pFET transistors within a single active vertical silicon column. Doping these stacked junctions requires separating source/drain implants along the $Z$-axis without intermixing.</p>
                <p>Frontier implanters employ multi-tilt cryogenic beamlines combined with in-situ plasma sheath steering. Precision sub-surface amorphization creates isolated amorphous pockets at specific vertical depths, enabling localized solid-phase epitaxial regrowth (SPER) and sub-0.5nm junction delineation in 3D monolithic logic.</p>
                <ul>
                    <li><strong>3D CFET Z-Axis Doping:</strong> Decoupled vertical source/drain engineering without lateral shorting.</li><li><strong>Solid-Phase Epitaxial Regrowth (SPER):</strong> Low-temperature ($600^\circ\text{C}$) thermal recrystallization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Regrowth Velocity: } v_{\text{SPER}}(T) = v_0 \exp\left(-\frac{2.7\,\text{eV}}{k_B T}\right) \quad (\text{Atomically Sharp Interfaces})$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Random Dopant Fluctuation (RDF) & Pelgrom Matching Modeler</div>
            <div class="lab-subtitle">Simulate discrete Poisson dopant counting statistics in microscopic channels and calculate threshold voltage mismatch (sigma-Vth).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Length L (nm)</span><span class="ctrl-val" id="imp_gate_l_l7_val">12</span></div>
                    <input type="range" class="ctrl-slider" id="imp_gate_l_l7" min="8" max="28" step="2" value="12" oninput="document.getElementById('imp_gate_l_l7_val').innerText = this.value + ''; updateLab_implant_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Nanosheet Width W (nm)</span><span class="ctrl-val" id="imp_fin_w_l7_val">16</span></div>
                    <input type="range" class="ctrl-slider" id="imp_fin_w_l7" min="10" max="40" step="2" value="16" oninput="document.getElementById('imp_fin_w_l7_val').innerText = this.value + ''; updateLab_implant_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Channel Doping Na (cm^-3)</span><span class="ctrl-val" id="imp_na_doping_l7_val">Heavy Doping (10^18 cm^-3)</span></div>
                    <input type="range" class="ctrl-slider" id="imp_na_doping_l7" min="0" max="100" step="1" value="Heavy Doping (10^18 cm^-3)" oninput="document.getElementById('imp_na_doping_l7_val').innerText = this.value + ''; updateLab_implant_7();">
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
                <div class="ro-label">Mean Dopant Atoms in Channel</div>
                <div class="ro-val" id="imp_atom_count_l7">4.2 atoms (Poisson Scatter)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Threshold Voltage Scatter (3-Sigma)</div>
                <div class="ro-val" id="imp_sigma_vth_l7">±48.5 mV (Severe RDF)</div>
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
        <div class="quiz-q-wrap" id="q-implant_l7_q1">
            <div class="quiz-q-text">Why have sub-3nm GAA nanosheet logic transistors shifted to nominally undoped silicon channels?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l7_q1', 0)">A) Random Dopant Fluctuation (RDF): nanoscale channels contain only a handful of dopant atoms, leading to massive statistical threshold voltage mismatch (sigma-Vth)</button>                <button class="quiz-option" onclick="checkQuiz('implant_l7_q1', 1)">B) Dopant atoms are radioactive and dangerous</button>                <button class="quiz-option" onclick="checkQuiz('implant_l7_q1', 2)">C) Silicon dissolves when doped at 3nm</button>                <button class="quiz-option" onclick="checkQuiz('implant_l7_q1', 3)">D) Implanters cannot shoot atoms smaller than 50nm</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-implant_l7_q2">
            <div class="quiz-q-text">How do quantum physicists deterministically implant exactly ONE single phosphorus atom into silicon to build solid-state spin qubits?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l7_q2', 0)">A) Using an aperture nanostencil coupled with in-situ electrometers that detect the burst of electron-hole charge pairs created by a single ion impact</button>                <button class="quiz-option" onclick="checkQuiz('implant_l7_q2', 1)">B) Looking through an optical microscope with their eyes</button>                <button class="quiz-option" onclick="checkQuiz('implant_l7_q2', 2)">C) By spraying phosphorus powder with a salt shaker</button>                <button class="quiz-option" onclick="checkQuiz('implant_l7_q2', 3)">D) By leaving the wafer outside in sunlight</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-implant_l7_q3">
            <div class="quiz-q-text">What physical process allows pre-amorphized silicon to recrystallize into single-crystal silicon at low temperatures (600°C)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('implant_l7_q3', 0)">A) Solid-Phase Epitaxial Regrowth (SPER) templated by the underlying crystalline substrate</button>                <button class="quiz-option" onclick="checkQuiz('implant_l7_q3', 1)">B) Melting into liquid and freezing like ice</button>                <button class="quiz-option" onclick="checkQuiz('implant_l7_q3', 2)">C) Combustion with cleanroom oxygen</button>                <button class="quiz-option" onclick="checkQuiz('implant_l7_q3', 3)">D) Laser fusion in a particle collider</button>
            </div>
            <div class="quiz-explanation" id="exp-implant_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Quantum Doping & Atomic Single-Ion Implantation Mastery Certificate</h4>
            <p>Conferred for mastery of Level 7 (Academic Level 7 • Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsimp7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Ion Beam Physics & Atomic Doping Kinetics</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-IMP-L1-00000000-VERIFIED</div>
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
    "implant_l1_q1": {
        "correct": 0,
        "exp": "Ion implantation precisely introduces dopant species to create N-type and P-type semiconductor regions, establishing P-N junctions and setting transistor threshold voltages."
    },
    "implant_l1_q2": {
        "correct": 0,
        "exp": "An ion implanter is an industrial particle accelerator that ionizes gas molecules, mass-separates the desired isotope using magnetic fields, accelerates ions via high electric fields, and raster-scans the beam across 300mm wafers."
    },
    "implant_l1_q3": {
        "correct": 0,
        "exp": "Higher kinetic energy ($E = qV$) gives ions more momentum to overcome nuclear and electronic stopping forces, resulting in a deeper projected range ($R_p$)."
    },
    "implant_l2_q1": {
        "correct": 0,
        "exp": "Silicon forms four covalent bonds; fifth valence electrons from Group 15 donors are loosely bound ($E_d \u0007pprox 45\\,\\text{meV}$) and ionize at room temperature into free conduction band electrons."
    },
    "implant_l2_q2": {
        "correct": 0,
        "exp": "Because bending radius $R = \frac{1}{B} \\sqrt{\frac{2mV}{q}}$, particles with different mass-to-charge ratios follow different radii; only ions with the exact calibrated mass pass through the exit resolution slit."
    },
    "implant_l2_q3": {
        "correct": 0,
        "exp": "A Faraday cup collects the electrical charge of the arriving ion beam ($Q = \\int I dt / (q A)$); digital charge integrators close the beam shutter precisely when target dose is reached."
    },
    "implant_l3_q1": {
        "correct": 0,
        "exp": "Nuclear stopping ($S_n$) transfers kinetic energy directly to silicon nuclei, displacing atoms and creating lattice defects; electronic stopping ($S_e$) decelerates ions via frictional drag with electron clouds, producing minimal displacement damage."
    },
    "implant_l3_q2": {
        "correct": 0,
        "exp": "Due to central limit theorem statistics of multiple random collisional encounters, the resulting depth distribution closely follows a Gaussian profile centered at mean depth $R_p$ with standard deviation $\\Delta R_p$."
    },
    "implant_l3_q3": {
        "correct": 0,
        "exp": "Lateral straggle knocks ions sideways by $\\sim 0.6-0.8\times$ the longitudinal straggle, causing source and drain dopants to encroach underneath the gate, shortening $L_{\\text{eff}}$."
    },
    "implant_l4_q1": {
        "correct": 0,
        "exp": "When incoming ions align within Lindhard's critical angle ($\\psi_{crit}$) of open atomic rows, glancing repulsive potentials steer ions smoothly down channels, dramatically suppressing nuclear stopping."
    },
    "implant_l4_q2": {
        "correct": 0,
        "exp": "Germanium is isoelectronic with silicon; high-dose Ge+ amorphizes the top silicon layer, eliminating crystal channels so subsequent boron ions stop in a true Gaussian profile without channeling tails."
    },
    "implant_l4_q3": {
        "correct": 0,
        "exp": "A $7^\\circ$ tilt combined with a $22^\\circ$ azimuthal twist prevents the beam from aligning with major low-index axes ($\\langle 100 \rangle, \\langle 110 \rangle$) and planes ($\\{110\\}, \\{100\\}$), suppressing channeling."
    },
    "implant_l5_q1": {
        "correct": 0,
        "exp": "Displacement collisions create point defects called Frenkel pairs\u2014a vacancy ($V$) at the former atomic site and an interstitial silicon atom ($I$) lodged in non-lattice space."
    },
    "implant_l5_q2": {
        "correct": 0,
        "exp": "During initial thermal anneal, $\\{311\\}$ defect clusters dissolve, releasing high supersaturations of interstitial atoms ($[I] / [I]_{eq} > 10^4$) that violently accelerate interstitial-mediated boron diffusion."
    },
    "implant_l5_q3": {
        "correct": 0,
        "exp": "At low temperatures ($-100^\\circ\\text{C}$), vacancies and interstitials are frozen in place; this prevents diffuse defect clustering, yielding an abrupt $a/c$ boundary that anneals defect-free."
    },
    "implant_l6_q1": {
        "correct": 0,
        "exp": "Boron diffusion is mediated by interstitial silicon atoms; carbon forms immobile complexes with interstitials ($C_s-I$), draining the interstitial population and freezing boron diffusion in place."
    },
    "implant_l6_q2": {
        "correct": 0,
        "exp": "At sub-keV energies, low-energy monomer beams blow apart due to electrostatic repulsion; molecular cluster ions allow high-voltage, high-current transport, with the energy partitioned among 18 atoms upon impact."
    },
    "implant_l6_q3": {
        "correct": 0,
        "exp": "Beamline implantation is directional line-of-sight, resulting in shadowing on vertical fins; PLAD immerses the 3D topography inside plasma, accelerating ions perpendicularly from all directions."
    },
    "implant_l7_q1": {
        "correct": 0,
        "exp": "At nanoscale dimensions, channels contain fewer than 5 dopant atoms; Poisson count fluctuations ($\\sigma_N = \\sqrt{N}$) induce severe threshold voltage scatter, forcing designers to use undoped channels with work-function metal gate tuning."
    },
    "implant_l7_q2": {
        "correct": 0,
        "exp": "A single accelerated ion generates thousands of electron-hole pairs upon impact ($Q = q E / 3.6\\,\\text{eV}$); integrated fast electrometers detect this real-time charge spike and trigger a sub-microsecond beam deflection shutter."
    },
    "implant_l7_q3": {
        "correct": 0,
        "exp": "In Solid-Phase Epitaxial Regrowth (SPER), thermal activation ($2.7\\,\\text{eV}$) allows atoms at the amorphous/crystalline interface to re-bond into the single-crystal lattice template without melting."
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
        "title": "Shooting Atomic Vitamins Mastery Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation."
    },
    "2": {
        "title": "N-Type vs P-Type & Beamline Architecture Mastery Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation."
    },
    "3": {
        "title": "Classical LSS Range Theory & Gaussian Profiles Mastery Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation."
    },
    "4": {
        "title": "Crystallographic Channeling & Suppression Mastery Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of Level 4 (Academic Level 4 \u2022 Undergraduate (Freshman\u2013Sophomore)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "5": {
        "title": "Lattice Damage, EOR Defects & Cryo-Implantation Mastery Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of Level 5 (Academic Level 5 \u2022 Advanced Undergraduate (Junior\u2013Senior)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "6": {
        "title": "Ultra-Shallow Junctions (USJ) & Plasma Doping (PLAD) Mastery Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for mastery of Level 6 (Academic Level 6 \u2022 Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation."
    },
    "7": {
        "title": "Quantum Doping & Atomic Single-Ion Implantation Mastery Certificate",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred for mastery of Level 7 (Academic Level 7 \u2022 Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsimp' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-IMP-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_implant_1() {

                        const sp = document.getElementById('imp_species_l1').value;
                        const kev = parseFloat(document.getElementById('imp_energy_l1').value);
                        
                        let k = 3.6; // Boron
                        let stop = 'Electronic Stopping Dominated';
                        if (sp.includes('Phosphorus')) {
                            k = 1.3;
                            stop = 'Balanced Nuclear/Electronic Stopping';
                        } else if (sp.includes('Arsenic')) {
                            k = 0.65;
                            stop = 'Nuclear Collisional Stopping Dominated';
                        }
                        
                        const depth = (kev * k).toFixed(1);
                        document.getElementById('imp_depth_out_l1').textContent = depth + ' nm';
                        document.getElementById('imp_stopping_l1').textContent = stop;
                    
}
function updateLab_implant_2() {

                        const B = parseFloat(document.getElementById('imp_mag_field_l2').value);
                        const V = parseFloat(document.getElementById('imp_beam_acc_l2').value);
                        
                        // R_bend = (1/B) * sqrt(2 * m * V / q) -> m ~ B^2 * R^2 * q / (2V)
                        // With R fixed at 0.5m: m (amu) approx
                        const m_amu = Math.round((B * B * 2500.0) / (V / 10.0));
                        
                        let iso = 'UNALIGNED (Blocked by Slit Walls)';
                        let st = 'MISALIGNED: Zero Current at Wafer';
                        if (m_amu >= 10 && m_amu <= 12) {
                            iso = 'Boron-11 (11B+) Selected';
                            st = 'CENTERED: 100% P-Type Dopant Beam';
                        } else if (m_amu >= 30 && m_amu <= 32) {
                            iso = 'Phosphorus-31 (31P+) Selected';
                            st = 'CENTERED: 100% N-Type Dopant Beam';
                        } else if (m_amu >= 48 && m_amu <= 50) {
                            iso = 'Boron Difluoride (BF2+) Selected';
                            st = 'CENTERED: Ultra-Shallow P-Type Beam';
                        } else if (m_amu >= 74 && m_amu <= 76) {
                            iso = 'Arsenic-75 (75As+) Selected';
                            st = 'CENTERED: High-Mass N-Type Beam';
                        }
                        document.getElementById('imp_selected_iso_l2').textContent = iso + ' (Mass ~ ' + m_amu + ' amu)';
                        document.getElementById('imp_slit_align_l2').textContent = st;
                    
}
function updateLab_implant_3() {

                        const dose_log = parseFloat(document.getElementById('imp_dose_l3').value);
                        const E = parseFloat(document.getElementById('imp_energy_l3').value);
                        const dop = document.getElementById('imp_dopant_l3').value;
                        
                        let rp_factor = 3.5;
                        let drp_factor = 1.1;
                        if (dop.includes('Phosphorus')) {
                            rp_factor = 1.25;
                            drp_factor = 0.45;
                        } else if (dop.includes('Arsenic')) {
                            rp_factor = 0.62;
                            drp_factor = 0.22;
                        }
                        
                        const rp = (E * rp_factor).toFixed(1);
                        const drp = (Math.sqrt(E) * 7.0 * drp_factor).toFixed(1);
                        
                        const Q = Math.pow(10, dose_log);
                        // Cmax = Q / (sqrt(2*pi) * drp * 1e-7)
                        const cmax_val = (Q / (2.5066 * parseFloat(drp) * 1e-7)).toExponential(2);
                        
                        document.getElementById('imp_rp_l3').textContent = rp + ' nm (Straggle: ±' + drp + ' nm)';
                        document.getElementById('imp_cmax_l3').textContent = cmax_val + ' cm⁻³';
                    
}
function updateLab_implant_4() {

                        const sch = document.getElementById('imp_orient_l4').value;
                        const kev = parseFloat(document.getElementById('imp_energy_l4').value);
                        
                        let mult = 4.5;
                        let st = 'Suppressed Channeling (USJ Compliant)';
                        if (sch.includes('0° Normal')) {
                            mult = 12.0; // Deep channeling tail
                            st = 'CRITICAL: Severe Channeling Tail (>100nm junction!)';
                        } else if (sch.includes('Germanium PAI')) {
                            mult = 2.8;
                            st = 'IDEAL AMORPHOUS: Zero Channeling Tail (<20nm junction)';
                        }
                        
                        const tail = (kev * mult).toFixed(1);
                        document.getElementById('imp_tail_depth_l4').textContent = tail + ' nm';
                        document.getElementById('imp_usj_state_l4').textContent = st;
                    
}
function updateLab_implant_5() {

                        const T = parseFloat(document.getElementById('imp_chuck_t_l5').value);
                        const dose = parseFloat(document.getElementById('imp_ge_dose_l5').value);
                        const E = parseFloat(document.getElementById('imp_ge_energy_l5').value);
                        
                        // Depth ~ E * 1.45 nm
                        const depth = (E * 1.45).toFixed(1);
                        
                        let st = 'Zero EOR Loops (TED Quenched)';
                        if (T > 0) {
                            st = 'CRITICAL: High EOR Dislocation Loops (TED Active x10^4)';
                        } else if (T > -40) {
                            st = 'MODERATE: Sub-Threshold EOR Defect Clusters';
                        }
                        document.getElementById('imp_ac_depth_l5').textContent = depth + ' nm (Sharp a/c)';
                        document.getElementById('imp_ted_boost_l5').textContent = st;
                    
}
function updateLab_implant_6() {

                        const tech = document.getElementById('imp_tech_l6').value;
                        const v = parseFloat(document.getElementById('imp_beam_v_l6').value);
                        const ar = parseFloat(document.getElementById('imp_fin_ar_l6').value);
                        
                        let eff_eb = v;
                        let conf = 96.5;
                        if (tech.includes('Octadecaborane')) {
                            eff_eb = (v / 19.5).toFixed(2);
                            conf = Math.round(75 - ar * 4);
                        } else if (tech.includes('Monomer')) {
                            eff_eb = v.toFixed(2);
                            conf = Math.round(60 - ar * 6);
                        } else {
                            eff_eb = (v * 0.15).toFixed(2);
                            conf = Math.round(98 - ar * 0.6);
                        }
                        
                        document.getElementById('imp_eff_eb_l6').textContent = eff_eb + ' keV (Effective B Energy)';
                        document.getElementById('imp_conform_l6').textContent = conf + '% 3D Conformality';
                    
}
function updateLab_implant_7() {

                        const L = parseFloat(document.getElementById('imp_gate_l_l7').value);
                        const W = parseFloat(document.getElementById('imp_fin_w_l7').value);
                        const na_str = document.getElementById('imp_na_doping_l7').value;
                        
                        // Volume in cm3 = L * W * 5nm thickness * 1e-21
                        const vol_cm3 = L * W * 5.0 * 1e-21;
                        let Na = 1e18;
                        if (na_str.includes('10^15')) Na = 1e15;
                        if (na_str.includes('10^17')) Na = 1e17;
                        
                        const mean_atoms = (Na * vol_cm3).toFixed(1);
                        // Pelgrom sigma_vth ~ 12 / sqrt(W * L) * sqrt(Na/1e18) (mV)
                        const sigma = (12.0 / Math.sqrt(W * L * 1e-14 * 1e7) * Math.sqrt(Na / 1e18)).toFixed(1);
                        const vth_3sig = (3 * parseFloat(sigma)).toFixed(1);
                        
                        let st = '±' + vth_3sig + ' mV (Severe RDF)';
                        if (parseFloat(mean_atoms) < 0.1) {
                            st = '±1.2 mV (UNDOPED CHANNEL: RDF Eradicated)';
                        }
                        document.getElementById('imp_atom_count_l7').textContent = mean_atoms + ' atoms in channel';
                        document.getElementById('imp_sigma_vth_l7').textContent = st;
                    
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
    updateLab_implant_1();
    updateLab_implant_2();
    updateLab_implant_3();
    updateLab_implant_4();
    updateLab_implant_5();
    updateLab_implant_6();
    updateLab_implant_7();
    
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
