<?php
// CFS SiC MOSFETs and Diodes
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>SiC MOSFETs and Diodes | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS SiC MOSFETs and Diodes: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level comprehensive curriculum spanning 4H-SiC epitaxy, high-temperature ion implantation, trench-gate oxide reliability, silver sintering, and 800V EV traction inverters.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autosicdiodesmosfets.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="SiC MOSFETs and Diodes | CFS Masterclasses">
    <meta property="og:description" content="7-level comprehensive curriculum spanning 4H-SiC epitaxy, high-temperature ion implantation, trench-gate oxide reliability, silver sintering, and 800V EV traction inverters.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autosicdiodesmosfets.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autosicdiodesmosfets.php" style="color: #76b900; font-weight: 700;">SiC MOSFETs and Diodes <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> SiC Power Masterclass
    </div>
    <h1>SiC MOSFETs and Diodes</h1>
    <p>7-level comprehensive curriculum spanning 4H-SiC epitaxy, high-temperature ion implantation, trench-gate oxide reliability, silver sintering, and 800V EV traction inverters.</p>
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
                <h3>Silicon Carbide (4H-SiC) Material Fundamentals</h3>
                <p>4H-SiC's hexagonal crystal polytype gives it a critical electric field roughly ten times higher than silicon, allowing SiC power devices to sustain the same blocking voltage with a far thinner drift layer, which directly reduces on-resistance for a given voltage rating.</p>
                <p>This same wide bandgap that enables high breakdown field also raises SiC's thermal conductivity and maximum junction operating temperature well above silicon's practical limits, properties that compound together rather than independently to make SiC specifically suited to automotive power electronics' combined high-voltage and high-temperature demands.</p>
                <ul>
                    <li><strong>High Critical Field Benefit:</strong> 4H-SiC's roughly 10x higher critical field than silicon allows a far thinner drift layer at the same blocking voltage, directly reducing on-resistance.</li><li><strong>Compounding Material Properties:</strong> Wide bandgap, high thermal conductivity, and high max junction temperature compound together, not independently, suiting SiC to combined high-voltage/high-temperature automotive demands.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{on,drift}} \propto \frac{V_{BR}^2}{E_{\text{critical}}^3 \cdot \mu_n} \quad \text{(SiC's high } E_{\text{critical}} \text{ dramatically lowers this)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Wide Bandgap Advantages in 800V EV Powertrains</h3>
                <p>800V EV powertrain architectures specifically benefit from SiC's reduced switching and conduction losses compared to silicon IGBTs at equivalent voltage ratings, translating directly into longer EV range per battery charge for a given pack size.</p>
                <p>Automotive adoption of SiC at 800V has moved faster than at lower voltage tiers specifically because the efficiency advantage over silicon widens as blocking voltage increases, making the cost premium of SiC devices easier to justify against the EV range improvement at this higher voltage class than at lower-voltage automotive applications.</p>
                <ul>
                    <li><strong>Range Benefit from Reduced Losses:</strong> SiC's lower switching and conduction losses versus silicon IGBTs translate directly into longer EV range per battery charge.</li><li><strong>Voltage-Scaling Cost Justification:</strong> SiC's efficiency advantage over silicon widens at higher blocking voltage, making the cost premium easier to justify at 800V than at lower-voltage tiers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta\text{Efficiency}_{\text{SiC vs Si}}(V) \text{ increases with } V \quad \Rightarrow \quad \text{ROI}_{\text{SiC}}(800\text{V}) > \text{ROI}_{\text{SiC}}(400\text{V})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>SiC Schottky Barrier Diodes (SBD) vs MOSFETs</h3>
                <p>SiC Schottky barrier diodes conduct current through a metal-semiconductor junction with no minority carrier injection, giving them essentially zero reverse recovery charge, while SiC MOSFETs conduct through a channel that must be actively gated and whose body diode does exhibit some bipolar recombination behavior.</p>
                <p>Automotive power module design frequently pairs SBDs alongside MOSFETs specifically to handle freewheeling current without relying on the MOSFET's own body diode, since the SBD's zero reverse-recovery characteristic avoids the switching loss penalty the body diode's recombination-related recovery charge would otherwise introduce.</p>
                <ul>
                    <li><strong>SBD vs MOSFET Conduction Mechanism:</strong> SBDs conduct via metal-semiconductor junction with no minority carrier injection, giving near-zero reverse recovery charge, unlike the MOSFET's gated channel and bipolar body diode.</li><li><strong>Paired-Device Design Rationale:</strong> SBDs handle freewheeling current to avoid the switching loss penalty the MOSFET's own body diode recovery charge would introduce.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{rr,\text{SBD}} \approx 0, \quad Q_{rr,\text{MOSFET body diode}} > 0$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive SiC MOSFETs and Diodes Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in sic mosfets and diodes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Drift Doping Concentration</span><span class="ctrl-val" id="autosicdiodesmosfets_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodesmosfets_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicdiodesmosfets_l1_c1_val').innerText = this.value + ' %'; updateLab_autosicdiodesmosfets_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicdiodesmosfets_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodesmosfets_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicdiodesmosfets_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicdiodesmosfets_1();">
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
                <div class="ro-label">Critical Breakdown Field (MV/cm)</div>
                <div class="ro-val" id="autosicdiodesmosfets_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicdiodesmosfets_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l1_q1">
            <div class="quiz-q-text">Why does 4H-SiC's roughly ten-times-higher critical electric field compared to silicon directly reduce on-resistance for a given voltage rating?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l1_q1', 0)">A) It allows the same blocking voltage to be sustained with a far thinner drift layer, which directly lowers on-resistance</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l1_q1', 1)">B) Critical electric field has no relationship to drift layer thickness or on-resistance</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l1_q1', 2)">C) A higher critical field always requires a thicker drift layer to sustain the same blocking voltage</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l1_q1', 3)">D) On-resistance is determined entirely by channel mobility with no dependence on drift layer thickness</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l1_q2">
            <div class="quiz-q-text">Why does SiC's efficiency advantage over silicon IGBTs make the cost premium easier to justify specifically at 800V EV powertrain voltage levels?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l1_q2', 0)">A) The efficiency advantage of SiC over silicon widens as blocking voltage increases, making the ROI more favorable at higher voltage tiers like 800V</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l1_q2', 1)">B) SiC devices are always cheaper than silicon IGBTs regardless of voltage rating</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l1_q2', 2)">C) The efficiency advantage of SiC over silicon shrinks as voltage increases, making 800V the least favorable tier</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l1_q2', 3)">D) Voltage rating has no relationship to the magnitude of SiC's efficiency advantage over silicon</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l1_q3">
            <div class="quiz-q-text">Why do automotive power modules frequently pair a SiC Schottky barrier diode alongside a MOSFET to handle freewheeling current?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l1_q3', 0)">A) The SBD's near-zero reverse recovery charge avoids the switching loss penalty the MOSFET's own body diode recombination-related recovery charge would introduce</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l1_q3', 1)">B) SiC MOSFETs have no body diode at all and therefore require an external SBD to conduct any reverse current</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l1_q3', 2)">C) SBDs and MOSFET body diodes have identical reverse recovery charge, making the pairing purely cosmetic</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l1_q3', 3)">D) Pairing an SBD with a MOSFET eliminates the need for any gate drive circuitry</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: SiC MOSFETs and Diodes Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of SiC MOSFETs and Diodes at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosic901_name" placeholder="Enter your full name">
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
                <h3>Planar vs Trench SiC MOSFET Architectures</h3>
                <p>Planar SiC MOSFETs place the gate structure on top of the die surface, offering simpler, more mature fabrication, while trench MOSFETs etch the gate vertically into the die, eliminating the JFET resistance region planar designs retain and achieving lower on-resistance per unit die area.</p>
                <p>Automotive trench SiC MOSFET adoption has grown specifically because the lower on-resistance directly reduces conduction losses at the high current levels automotive traction inverters demand, though trench designs introduce their own electric field concentration challenges at the trench corner that planar designs do not face to the same degree.</p>
                <ul>
                    <li><strong>Planar vs Trench Resistance Tradeoff:</strong> Trench designs eliminate the JFET resistance region planar designs retain, achieving lower on-resistance per die area at the cost of trench-corner field concentration challenges.</li><li><strong>Traction-Inverter Adoption Driver:</strong> Lower on-resistance directly reduces conduction losses at the high current levels automotive traction inverters demand.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{\text{on,planar}} = R_{\text{drift}} + R_{\text{JFET}} + R_{\text{channel}}, \quad R_{\text{on,trench}} = R_{\text{drift}} + R_{\text{channel}} \quad (R_{\text{JFET}} \text{ eliminated)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>High-Temperature Electron Mobility in Inversion Layers</h3>
                <p>Electron mobility in the SiC MOSFET's inversion-layer channel is substantially lower than SiC's bulk mobility, dominated by interface roughness and trapped charge scattering at the gate oxide boundary rather than by the bulk crystal properties that make SiC attractive in the first place.</p>
                <p>This inversion-layer mobility actually increases somewhat with rising temperature in SiC MOSFETs, an unusual behavior opposite to silicon's typical mobility degradation with temperature, which automotive high-temperature qualification must characterize explicitly rather than assuming silicon-derived mobility-temperature trends apply.</p>
                <ul>
                    <li><strong>Interface-Dominated Channel Mobility:</strong> Inversion-layer mobility is dominated by interface roughness and trapped charge scattering, not the bulk crystal mobility SiC is otherwise known for.</li><li><strong>Unusual Temperature Dependence:</strong> SiC inversion-layer mobility increases somewhat with temperature, opposite to silicon's typical degradation trend, requiring dedicated characterization rather than silicon-derived assumptions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\mu_{\text{inv}}(T)_{\text{SiC}} \ne \mu_{\text{inv}}(T)_{\text{Si}} \quad \text{(opposite temperature trend)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Gate Oxide (SiO2/SiC) Interface State Density (Dit)</h3>
                <p>The SiO2/SiC interface carries a substantially higher density of interface trap states than the mature SiO2/Si interface silicon technology has refined over decades, and these traps directly degrade channel mobility and introduce threshold voltage instability.</p>
                <p>Automotive SiC gate oxide process qualification specifically targets interface state density reduction through optimized oxidation and post-oxidation annealing conditions, since this interface quality parameter, more than almost any other single process variable, determines the practical channel mobility and long-term threshold stability the finished device will exhibit.</p>
                <ul>
                    <li><strong>Higher Interface Trap Density:</strong> SiO2/SiC carries substantially higher interface trap density than the mature SiO2/Si interface, directly degrading channel mobility and threshold stability.</li><li><strong>Dit as Dominant Process Lever:</strong> Interface state density reduction through optimized oxidation/annealing determines practical mobility and threshold stability more than almost any other single process variable.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D_{it,\text{SiC}} \gg D_{it,\text{Si}}, \quad \mu_{\text{inv}} \propto \frac{1}{1 + \alpha \cdot D_{it}}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive SiC MOSFETs and Diodes Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in sic mosfets and diodes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Interface State Density Dit (cm⁻²eV⁻¹)</span><span class="ctrl-val" id="autosicdiodesmosfets_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodesmosfets_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicdiodesmosfets_l2_c1_val').innerText = this.value + ' %'; updateLab_autosicdiodesmosfets_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicdiodesmosfets_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodesmosfets_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicdiodesmosfets_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicdiodesmosfets_2();">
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
                <div class="ro-label">Inversion Channel Mobility (cm²/V·s)</div>
                <div class="ro-val" id="autosicdiodesmosfets_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicdiodesmosfets_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l2_q1">
            <div class="quiz-q-text">Why does trench SiC MOSFET architecture achieve lower on-resistance per die area than planar architecture?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l2_q1', 0)">A) Trench designs eliminate the JFET resistance region that planar designs retain, removing one resistance contributor from the total on-resistance</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l2_q1', 1)">B) Trench and planar architectures always have identical on-resistance contributors with no structural difference</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l2_q1', 2)">C) Planar designs eliminate the JFET resistance region that trench designs retain</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l2_q1', 3)">D) On-resistance is entirely independent of whether the gate structure is planar or trench</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l2_q2">
            <div class="quiz-q-text">Why must automotive SiC high-temperature qualification characterize inversion-layer mobility's temperature dependence explicitly rather than assuming silicon-derived trends apply?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l2_q2', 0)">A) SiC inversion-layer mobility increases somewhat with rising temperature, opposite to silicon's typical mobility degradation with temperature</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l2_q2', 1)">B) SiC and silicon inversion-layer mobility always follow identical temperature trends</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l2_q2', 2)">C) Inversion-layer mobility has no measurable relationship to operating temperature in either material</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l2_q2', 3)">D) Silicon's mobility always increases with temperature while SiC's always decreases</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l2_q3">
            <div class="quiz-q-text">Why does automotive SiC gate oxide process qualification specifically target interface state density reduction as a key process lever?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l2_q3', 0)">A) Interface state density degrades channel mobility and threshold voltage stability more than almost any other single process variable</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l2_q3', 1)">B) Interface state density has no measurable effect on channel mobility or threshold stability</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l2_q3', 2)">C) The SiO2/SiC interface has identical trap density to the mature SiO2/Si interface</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l2_q3', 3)">D) Reducing interface state density always worsens both mobility and threshold stability</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: SiC MOSFETs and Diodes Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of SiC MOSFETs and Diodes at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosic902_name" placeholder="Enter your full name">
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
                <h3>High-Temperature Ion Implantation (&gt;500°C) for Al/N</h3>
                <p>Aluminum and nitrogen dopant implantation into SiC at elevated substrate temperatures above 500°C reduces the crystal lattice damage that room-temperature implantation would otherwise introduce, since the elevated temperature allows some in-situ lattice self-healing during the implant process itself.</p>
                <p>Automotive SiC implant qualification specifically validates this high-temperature implant process window, since implant damage that is not adequately mitigated during implantation itself often cannot be fully repaired even by the subsequent high-temperature activation anneal, making the implant-time temperature a distinct and non-substitutable process lever from anneal temperature.</p>
                <ul>
                    <li><strong>In-Situ Lattice Self-Healing:</strong> Elevated substrate temperature during implant allows some lattice self-healing during the implant process itself, reducing damage room-temperature implant would introduce.</li><li><strong>Non-Substitutable Process Lever:</strong> Implant damage not mitigated during implant often cannot be fully repaired by later anneal, making implant-time temperature distinct from anneal temperature.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D_{\text{damage,residual}}(T_{\text{implant}}) < D_{\text{damage,residual}}(25°C), \quad \text{not fully recoverable by anneal alone}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Ultra-High Temperature Activation Annealing (&gt;1650°C)</h3>
                <p>Activation annealing above 1650°C is required to electrically activate implanted dopants in SiC, a temperature substantially higher than silicon's typical activation anneal, reflecting SiC's much stronger covalent bonding that resists dopant incorporation into substitutional lattice sites at lower temperatures.</p>
                <p>Automotive SiC anneal process qualification manages surface roughening and step-bunching morphology degradation that occurs at these extreme temperatures, typically through a protective capping layer during anneal, since uncontrolled surface degradation at ultra-high anneal temperature can itself introduce defects that offset the dopant activation benefit the high temperature was meant to achieve.</p>
                <ul>
                    <li><strong>Extreme Anneal Temperature Requirement:</strong> SiC's much stronger covalent bonding requires anneal above 1650°C to activate dopants, substantially higher than silicon's typical anneal temperature.</li><li><strong>Surface-Degradation Management:</strong> Protective capping during anneal manages surface roughening/step-bunching that could otherwise offset the dopant activation benefit at these extreme temperatures.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\eta_{\text{activation}}(T) \to 1 \text{ as } T > 1650°C, \quad \text{requires capping to control surface morphology}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Basal Plane Dislocation (BPD) to Stacking Fault Expansion</h3>
                <p>Basal plane dislocations present in the SiC substrate can convert into expanding stacking faults under forward current conduction in bipolar devices, with the stacking fault growing larger the longer and more intensely the device conducts current through the affected region.</p>
                <p>Automotive SiC substrate qualification specifically screens for BPD density and location, since a BPD intersecting the active device area poses a long-term reliability risk that only manifests gradually under normal operating conduction, making this a latent defect class that passes initial electrical test but degrades device performance progressively over field life.</p>
                <ul>
                    <li><strong>Conduction-Driven Fault Expansion:</strong> BPDs convert into expanding stacking faults under forward current conduction, growing larger the longer and more intensely the device conducts.</li><li><strong>Latent Defect Manifestation:</strong> A BPD intersecting active area passes initial electrical test but degrades performance progressively over field life, making it a gradually-manifesting reliability risk.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L_{\text{stacking fault}}(t) = L_0 + k \cdot \int_0^t J(t')\,dt' \quad \text{(grows with cumulative conduction)}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive SiC MOSFETs and Diodes Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in sic mosfets and diodes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Forward Current Density J (A/cm²)</span><span class="ctrl-val" id="autosicdiodesmosfets_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodesmosfets_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicdiodesmosfets_l3_c1_val').innerText = this.value + ' %'; updateLab_autosicdiodesmosfets_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicdiodesmosfets_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodesmosfets_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicdiodesmosfets_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicdiodesmosfets_3();">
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
                <div class="ro-label">BPD Expansion Risk Index</div>
                <div class="ro-val" id="autosicdiodesmosfets_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicdiodesmosfets_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l3_q1">
            <div class="quiz-q-text">Why does performing SiC dopant implantation at substrate temperatures above 500°C reduce residual lattice damage compared to room-temperature implantation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l3_q1', 0)">A) The elevated temperature allows some in-situ lattice self-healing to occur during the implant process itself</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l3_q1', 1)">B) High-temperature implantation always causes more lattice damage than room-temperature implantation</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l3_q1', 2)">C) Lattice damage from implantation can always be fully repaired later regardless of implant temperature</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l3_q1', 3)">D) Implant temperature has no relationship to how much lattice damage occurs during implantation</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l3_q2">
            <div class="quiz-q-text">Why does SiC dopant activation require anneal temperatures above 1650°C, substantially higher than silicon's typical activation anneal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l3_q2', 0)">A) SiC's much stronger covalent bonding resists dopant incorporation into substitutional lattice sites at lower temperatures</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l3_q2', 1)">B) SiC and silicon require identical activation anneal temperatures with no material-specific difference</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l3_q2', 2)">C) Higher anneal temperature is only needed for SiC Schottky diodes, never for MOSFETs</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l3_q2', 3)">D) Dopant activation in SiC occurs spontaneously at room temperature with no anneal step required</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l3_q3">
            <div class="quiz-q-text">Why is a basal plane dislocation intersecting the active device area considered a latent reliability risk rather than something caught by initial electrical test?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l3_q3', 0)">A) The stacking fault it converts into grows progressively under forward current conduction, degrading performance gradually over field life rather than immediately</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l3_q3', 1)">B) BPDs always cause immediate electrical failure that initial test reliably catches</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l3_q3', 2)">C) Stacking fault expansion only occurs during initial electrical test, never during field operation</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l3_q3', 3)">D) BPD-related degradation has no relationship to how much current conduction the device experiences</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: SiC MOSFETs and Diodes Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of SiC MOSFETs and Diodes at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosic903_name" placeholder="Enter your full name">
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
                <h3>Body Diode Degradation & Bipolar Recombination</h3>
                <p>The SiC MOSFET's intrinsic body diode conducts through bipolar recombination when forward biased, and this recombination process is specifically what can trigger the basal plane dislocation to stacking fault conversion, linking body diode usage directly to the long-term degradation mechanism.</p>
                <p>Automotive power module design mitigates this by minimizing body diode conduction duty cycle through circuit topology choices or parallel SBD current-sharing, since reducing how much and how often the body diode actually conducts directly reduces the cumulative bipolar recombination exposure driving stacking fault growth.</p>
                <ul>
                    <li><strong>Recombination-Fault Linkage:</strong> Body diode bipolar recombination is specifically what triggers BPD-to-stacking-fault conversion, directly linking body diode usage to long-term degradation.</li><li><strong>Duty-Cycle Mitigation Strategy:</strong> Minimizing body diode conduction via topology choice or parallel SBD current-sharing directly reduces cumulative recombination exposure driving fault growth.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DegradationRisk} \propto \int_0^{t_{\text{life}}} I_{\text{body diode}}(t')\,dt' \quad \text{(reduced by minimizing body diode duty cycle)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Junction Barrier Schottky (JBS / MPS) Diode Design</h3>
                <p>JBS and merged PN-Schottky diode designs embed small PN junction regions within an otherwise Schottky diode structure, which remain inactive during normal forward conduction but activate under high reverse surge current to clamp peak electric field and protect the Schottky junction from avalanche damage.</p>
                <p>Automotive JBS diode qualification validates that the embedded PN regions activate reliably under realistic surge conditions without consuming so much active area that they erode the pure Schottky structure's low forward-voltage-drop advantage the design was chosen for in the first place.</p>
                <ul>
                    <li><strong>Embedded PN Surge Protection:</strong> Small PN regions remain inactive during normal conduction but activate under high reverse surge to clamp peak field and protect the Schottky junction.</li><li><strong>Area Tradeoff Validation:</strong> PN region coverage must be sufficient for surge protection without consuming so much active area that it erodes the Schottky structure's low forward-voltage-drop advantage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_F = V_{F,\text{Schottky}} \cdot \left(1 - \frac{A_{PN}}{A_{\text{total}}}\right) + \text{surge protection benefit from } A_{PN}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Short-Circuit Withstand Constraints in SiC</h3>
                <p>SiC devices typically exhibit shorter short-circuit withstand time than comparable silicon IGBTs at the same current rating, since SiC's thinner drift layer and faster switching characteristics that provide normal-operation efficiency benefits also mean less thermal mass and a faster rate of temperature rise during an actual short-circuit fault event.</p>
                <p>Automotive gate driver protection circuits for SiC specifically must detect and respond to a short-circuit fault faster than equivalent silicon-based protection schemes, since the shorter available withstand window leaves correspondingly less time margin for fault detection and gate shutdown before the device suffers thermal damage.</p>
                <ul>
                    <li><strong>Reduced Withstand Time:</strong> SiC's thinner drift layer providing normal-operation efficiency benefits also means less thermal mass and faster temperature rise during a short-circuit fault.</li><li><strong>Faster Protection Response Requirement:</strong> Gate driver protection must detect and respond to faults faster than silicon-based schemes, given SiC's correspondingly shorter available withstand window.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{withstand,SiC}} < t_{\text{withstand,Si}} \quad \Rightarrow \quad t_{\text{detect+shutdown}} \text{ must be correspondingly shorter}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive SiC MOSFETs and Diodes Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in sic mosfets and diodes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Schottky Barrier Height (eV)</span><span class="ctrl-val" id="autosicdiodesmosfets_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodesmosfets_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicdiodesmosfets_l4_c1_val').innerText = this.value + ' %'; updateLab_autosicdiodesmosfets_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicdiodesmosfets_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodesmosfets_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicdiodesmosfets_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicdiodesmosfets_4();">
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
                <div class="ro-label">Knee Forward Voltage (V)</div>
                <div class="ro-val" id="autosicdiodesmosfets_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicdiodesmosfets_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l4_q1">
            <div class="quiz-q-text">Why does minimizing a SiC MOSFET's body diode conduction duty cycle help mitigate long-term degradation risk?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l4_q1', 0)">A) Body diode bipolar recombination is specifically what triggers basal plane dislocation to stacking fault conversion, so less conduction means less cumulative recombination exposure</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l4_q1', 1)">B) Body diode conduction has no relationship to basal plane dislocation or stacking fault behavior</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l4_q1', 2)">C) Reducing body diode duty cycle always increases, rather than decreases, stacking fault growth risk</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l4_q1', 3)">D) Stacking fault expansion occurs regardless of whether the body diode conducts any current at all</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l4_q2">
            <div class="quiz-q-text">Why must JBS diode qualification balance embedded PN region coverage against the diode's forward-voltage-drop advantage?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l4_q2', 0)">A) PN region coverage must be sufficient for surge protection without consuming so much active area that it erodes the Schottky structure's low forward-voltage-drop benefit</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l4_q2', 1)">B) Embedded PN regions always improve forward voltage drop regardless of how much area they occupy</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l4_q2', 2)">C) Surge protection and forward voltage drop are completely unrelated to the amount of PN region area used</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l4_q2', 3)">D) JBS diodes achieve surge protection without requiring any PN region area at all</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l4_q3">
            <div class="quiz-q-text">Why must SiC gate driver protection circuits detect and respond to short-circuit faults faster than equivalent silicon-based protection schemes?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l4_q3', 0)">A) SiC's thinner drift layer and faster switching mean less thermal mass and faster temperature rise during a fault, leaving a shorter available withstand window</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l4_q3', 1)">B) SiC devices always have a longer short-circuit withstand time than comparable silicon IGBTs</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l4_q3', 2)">C) Short-circuit withstand time has no relationship to drift layer thickness or switching speed</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l4_q3', 3)">D) SiC gate driver protection circuits never need to respond faster than silicon-based protection</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: SiC MOSFETs and Diodes Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of SiC MOSFETs and Diodes at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosic904_name" placeholder="Enter your full name">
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
                <h3>Silver/Copper Sintering for SiC Die Attach</h3>
                <p>Silver and copper sintered die attach forms a porous but mechanically and thermally robust bond between the SiC die and substrate without requiring the die attach material to fully melt, unlike traditional solder reflow, allowing the bond to withstand higher subsequent operating temperatures than the attach process itself used.</p>
                <p>Automotive SiC module qualification favors sintered attach specifically because SiC's high-temperature operating capability would otherwise be wasted if paired with a conventional solder die attach whose own melting point sits below the junction temperatures SiC devices are qualified to reach during normal automotive operation.</p>
                <ul>
                    <li><strong>Sintering Mechanism Advantage:</strong> Forms a robust bond without full melting, unlike solder reflow, allowing the bond to withstand higher subsequent operating temperatures than the attach process itself used.</li><li><strong>Matching Attach to Device Capability:</strong> Sintered attach avoids wasting SiC's high-temperature capability on a conventional solder whose melting point sits below SiC's qualified junction temperature.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$T_{\text{bond,max operating}} > T_{\text{process,sintering}}, \quad \text{unlike } T_{\text{bond,max}} \approx T_{\text{process,solder reflow}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>High-Temperature Encapsulants (&gt;200°C Operation)</h3>
                <p>Encapsulant and molding compound materials protecting the SiC die and bond wires must themselves tolerate continuous operation above 200°C without losing mechanical integrity or electrical insulation properties, a requirement conventional silicon-era encapsulant chemistries were never originally formulated to meet.</p>
                <p>Automotive SiC packaging qualification specifically validates encapsulant performance at these elevated temperatures across the full automotive thermal cycling range, not just at a single elevated temperature point, since material properties like coefficient of thermal expansion mismatch between encapsulant and die become more consequential precisely at the temperature extremes SiC packaging must sustain.</p>
                <ul>
                    <li><strong>Beyond Legacy Encapsulant Capability:</strong> Must tolerate continuous operation above 200°C, a requirement conventional silicon-era encapsulant chemistries were never originally formulated to meet.</li><li><strong>Full-Range Thermal Cycling Validation:</strong> CTE mismatch and other material properties become more consequential at temperature extremes, requiring validation across the full cycling range, not a single elevated point.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{CTE mismatch}} = E_{\text{encapsulant}} \cdot \Delta\alpha \cdot \Delta T, \quad \Delta T \text{ larger at SiC's extended range}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Planar Parasitic Inductance Minimization (&lt;5 nH)</h3>
                <p>SiC devices switch current far faster than comparable silicon devices, which means any parasitic loop inductance in the power module's internal interconnect produces a proportionally larger voltage overshoot during switching transitions than the same inductance would produce with silicon's slower switching.</p>
                <p>Automotive SiC module layout qualification specifically targets parasitic inductance below 5 nanohenries through planar busbar and low-inductance interconnect design, since this inductance reduction is what actually allows SiC's fast switching speed advantage to be exploited in practice without the resulting voltage overshoot exceeding the device's safe operating voltage margin.</p>
                <ul>
                    <li><strong>Fast-Switching Inductance Sensitivity:</strong> SiC's far faster switching means the same parasitic loop inductance produces proportionally larger voltage overshoot than with silicon's slower switching.</li><li><strong>Sub-5nH Target Enables Fast Switching:</strong> Reducing inductance below 5nH is what actually allows SiC's switching speed advantage to be exploited without exceeding safe voltage margin.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{overshoot}} = L_{\text{parasitic}} \cdot \frac{di}{dt}, \quad \frac{di}{dt}_{\text{SiC}} \gg \frac{di}{dt}_{\text{Si}}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive SiC MOSFETs and Diodes Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in sic mosfets and diodes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Switching Speed di/dt (A/ns)</span><span class="ctrl-val" id="autosicdiodesmosfets_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodesmosfets_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicdiodesmosfets_l5_c1_val').innerText = this.value + ' %'; updateLab_autosicdiodesmosfets_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicdiodesmosfets_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodesmosfets_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicdiodesmosfets_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicdiodesmosfets_5();">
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
                <div class="ro-label">Turn-Off Voltage Spike (V)</div>
                <div class="ro-val" id="autosicdiodesmosfets_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicdiodesmosfets_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l5_q1">
            <div class="quiz-q-text">Why is silver/copper sintered die attach favored over conventional solder for SiC modules intended to operate at high junction temperatures?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l5_q1', 0)">A) Sintering forms a bond without fully melting the attach material, allowing it to withstand higher subsequent operating temperatures than the attach process itself used</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l5_q1', 1)">B) Solder die attach always withstands higher operating temperatures than sintered attach</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l5_q1', 2)">C) Sintered attach and solder attach provide identical maximum operating temperature capability</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l5_q1', 3)">D) Die attach material choice has no relationship to the junction temperature a module can safely reach</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l5_q2">
            <div class="quiz-q-text">Why must SiC encapsulant qualification validate performance across the full automotive thermal cycling range rather than at a single elevated temperature point?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l5_q2', 0)">A) Material properties like CTE mismatch between encapsulant and die become more consequential precisely at the temperature extremes SiC packaging must sustain</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l5_q2', 1)">B) Encapsulant performance is always identical regardless of what temperature range is being tested</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l5_q2', 2)">C) A single elevated temperature point always reveals the full range of thermal cycling behavior</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l5_q2', 3)">D) CTE mismatch effects only matter at room temperature, never at temperature extremes</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l5_q3">
            <div class="quiz-q-text">Why does reducing parasitic loop inductance below 5nH actually enable SiC's fast switching speed advantage to be exploited in practice?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l5_q3', 0)">A) SiC's much faster switching means the same parasitic inductance produces a proportionally larger voltage overshoot than it would with silicon's slower switching</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l5_q3', 1)">B) Parasitic inductance has no relationship to voltage overshoot during switching transitions</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l5_q3', 2)">C) Silicon devices experience larger voltage overshoot from parasitic inductance than SiC devices do</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l5_q3', 3)">D) Reducing parasitic inductance only matters for silicon devices, never for SiC devices</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: SiC MOSFETs and Diodes Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of SiC MOSFETs and Diodes at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosic905_name" placeholder="Enter your full name">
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
                <h3>Threshold Voltage Instability & Bias Temperature Instability (BTI)</h3>
                <p>SiC MOSFETs exhibit threshold voltage instability under sustained gate bias driven by the same elevated interface trap density that limits channel mobility, with trapped charge at the SiO2/SiC interface shifting threshold voltage in a direction and magnitude dependent on gate bias polarity and duration.</p>
                <p>Automotive SiC BTI qualification tracks both positive and negative bias stress conditions separately, since the trap-filling and trap-emptying dynamics underlying threshold shift are not simply mirror images of each other across bias polarity, requiring independent characterization rather than assuming symmetric behavior.</p>
                <ul>
                    <li><strong>Trap-Density-Driven Vt Instability:</strong> Threshold voltage instability under sustained bias is driven by the same elevated interface trap density that limits channel mobility.</li><li><strong>Asymmetric Bias-Polarity Dynamics:</strong> Positive and negative bias stress require independent characterization since trap-filling and trap-emptying dynamics are not simple mirror images across polarity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\Delta V_t(+V_{GS}) \ne -\Delta V_t(-V_{GS}) \quad \text{(asymmetric, requires independent characterization)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Gate Oxide Reliability Under High Positive/Negative Fields</h3>
                <p>SiC MOSFET gate oxide operates under a higher effective electric field than an equivalent silicon MOSFET's gate oxide at the same gate voltage, since SiC's own high critical field allows the semiconductor side of the junction to support more field, correspondingly increasing stress on the oxide itself.</p>
                <p>Automotive SiC gate oxide qualification validates time-dependent dielectric breakdown specifically at both the maximum positive and maximum negative gate voltage the device will experience in normal switching operation, since automotive SiC gate drive schemes commonly apply negative bias during the off-state specifically to improve noise immunity, a stress condition silicon MOSFET gate oxide qualification typically does not need to consider to the same degree.</p>
                <ul>
                    <li><strong>Higher Effective Oxide Field:</strong> SiC's high critical field on the semiconductor side correspondingly increases stress on the gate oxide at the same applied gate voltage versus silicon.</li><li><strong>Negative-Bias Off-State Stress:</strong> Automotive negative off-state bias for noise immunity introduces a TDDB stress condition silicon gate oxide qualification does not typically need to consider as heavily.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$TDDB_{\text{lifetime}}(V_{GS,\text{neg}}) \text{ must be qualified separately from } TDDB_{\text{lifetime}}(V_{GS,\text{pos}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>AEC-Q101 High-Temperature Reverse Bias (HTRB @ 175°C)</h3>
                <p>HTRB qualification for SiC power devices applies reverse bias voltage at 175°C to accelerate leakage-current-driven degradation mechanisms, verifying the device maintains acceptable blocking characteristics across its full automotive thermal operating range.</p>
                <p>Automotive SiC HTRB qualification specifically monitors leakage current trend over the full test duration rather than only a pass/fail check at test completion, since a gradually increasing leakage trend that still passes the final threshold can indicate a slow degradation mechanism that would eventually exceed spec given enough additional field operating time.</p>
                <ul>
                    <li><strong>175°C Reverse-Bias Acceleration:</strong> Accelerates leakage-current-driven degradation mechanisms, verifying blocking characteristics hold across the full automotive thermal range.</li><li><strong>Trend Monitoring vs Endpoint Check:</strong> A gradually increasing leakage trend that still passes final threshold can indicate a slow degradation mechanism that would eventually exceed spec given more time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dI_{\text{leakage}}}{dt}\bigg|_{\text{HTRB}} \text{ trended, not just } I_{\text{leakage}}(t_{\text{final}}) \text{ checked alone}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive SiC MOSFETs and Diodes Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in sic mosfets and diodes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Bias Stress (MV/cm)</span><span class="ctrl-val" id="autosicdiodesmosfets_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodesmosfets_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicdiodesmosfets_l6_c1_val').innerText = this.value + ' %'; updateLab_autosicdiodesmosfets_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicdiodesmosfets_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodesmosfets_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicdiodesmosfets_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicdiodesmosfets_6();">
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
                <div class="ro-label">Threshold Voltage Shift (mV)</div>
                <div class="ro-val" id="autosicdiodesmosfets_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicdiodesmosfets_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l6_q1">
            <div class="quiz-q-text">Why must SiC BTI qualification characterize positive and negative gate bias stress independently rather than assuming symmetric behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l6_q1', 0)">A) Trap-filling and trap-emptying dynamics underlying threshold voltage shift are not simple mirror images of each other across bias polarity</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l6_q1', 1)">B) Threshold voltage instability only occurs under positive bias and never under negative bias</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l6_q1', 2)">C) Positive and negative bias stress always produce exactly equal and opposite threshold voltage shifts</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l6_q1', 3)">D) Bias polarity has no relationship to the magnitude or direction of threshold voltage instability</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l6_q2">
            <div class="quiz-q-text">Why does automotive SiC gate oxide TDDB qualification specifically need to cover negative gate voltage stress, a condition silicon MOSFET qualification typically weighs less heavily?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l6_q2', 0)">A) Automotive SiC gate drive schemes commonly apply negative bias during the off-state for noise immunity, introducing a stress condition silicon designs do not face to the same degree</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l6_q2', 1)">B) Negative gate voltage never occurs in any automotive SiC gate drive configuration</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l6_q2', 2)">C) TDDB reliability is completely unaffected by gate voltage polarity in any power device</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l6_q2', 3)">D) Silicon MOSFET gate drive schemes always apply the same negative off-state bias as SiC schemes</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l6_q3">
            <div class="quiz-q-text">Why does automotive SiC HTRB qualification trend leakage current over the full test duration rather than only checking pass/fail at test completion?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l6_q3', 0)">A) A gradually increasing leakage trend that still passes the final threshold can indicate a slow degradation mechanism that would eventually exceed spec with more field time</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l6_q3', 1)">B) Leakage current trends have no relationship to underlying device degradation mechanisms</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l6_q3', 2)">C) A device passing the final leakage threshold check is always guaranteed to remain stable indefinitely in the field</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l6_q3', 3)">D) Trending leakage current over time provides strictly less information than a single endpoint measurement</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: SiC MOSFETs and Diodes AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of SiC MOSFETs and Diodes at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosic906_name" placeholder="Enter your full name">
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
                <h3>1200V/1700V Trench SiC for Megawatt Heavy-Duty EV Inverters</h3>
                <p>Heavy-duty EV applications like commercial trucking push toward 1200V and 1700V SiC trench MOSFETs to handle megawatt-class power levels, requiring the trench architecture's lower on-resistance benefit to scale successfully to these higher voltage, higher current ratings without the trench-corner field concentration challenge becoming the limiting factor.</p>
                <p>Automotive qualification of these higher-voltage trench devices specifically re-validates trench corner field management at each new voltage tier, since the field concentration risk that trench architecture introduces scales with blocking voltage, meaning a trench corner design adequately margined at 650V cannot be assumed safe without re-verification at 1200V or 1700V.</p>
                <ul>
                    <li><strong>Megawatt-Scale Trench Requirements:</strong> Heavy-duty EV applications need trench architecture's on-resistance benefit to scale to 1200V/1700V without trench-corner field concentration becoming the limiting factor.</li><li><strong>Voltage-Tier-Specific Re-Validation:</strong> Field concentration risk scales with blocking voltage, so a design margined at 650V cannot be assumed safe at 1200V/1700V without independent re-verification.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{trench corner}}(V_{BR}) \text{ increases with } V_{BR}, \quad \text{requires re-validation at each voltage tier}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Monolithic SiC JBS-MOSFET Integration</h3>
                <p>Monolithic integration combines the JBS diode structure and MOSFET channel on a single die rather than pairing them as discrete parallel components, eliminating the parasitic inductance and interconnect resistance that a discrete two-device pairing would otherwise introduce between the diode and transistor.</p>
                <p>Automotive qualification of monolithic JBS-MOSFET integration must verify that the shared die's thermal and electrical interactions between the two integrated functions do not introduce coupling effects absent in the discrete pairing, since a defect or stress event affecting one integrated structure can now directly influence the adjacent structure's behavior in a way physical separation would have prevented.</p>
                <ul>
                    <li><strong>Eliminated Discrete-Pairing Overhead:</strong> Monolithic integration removes the parasitic inductance and interconnect resistance a discrete JBS-plus-MOSFET pairing would introduce between the two components.</li><li><strong>New Coupling-Effect Risk:</strong> Shared-die thermal/electrical interaction can let a defect or stress event in one integrated structure directly influence the adjacent structure, a risk physical separation in a discrete pairing would prevent.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$L_{\text{parasitic,monolithic}} \ll L_{\text{parasitic,discrete pairing}}, \quad \text{but introduces inter-structure coupling risk}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>SiC Semiconductor Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive SiC semiconductor engineering is reserved for contributors whose material, device architecture, or packaging innovation has been adopted across multiple automotive SiC product generations with demonstrated, sustained reduction in field failure rate or system cost.</p>
                <p>Candidates are evaluated on whether their contribution's benefit held up as SiC device voltage ratings and current densities scaled toward increasingly demanding megawatt-class automotive applications, not merely whether it solved the specific SiC integration challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>SiC Semiconductor Distinguished Fellow Honors:</strong> Capstone recognition for SiC contributions with sustained, cross-generation reduction in field failure rate or system cost.</li><li><strong>Megawatt-Scaling Durability Criterion:</strong> Judged on benefit holding up as voltage ratings and current densities scaled toward demanding megawatt-class applications, not just original-era performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta(\text{FieldFailureRate})_p \cdot \text{VoltageTiersSpanned}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive SiC MOSFETs and Diodes Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in sic mosfets and diodes.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inverter DC-Link Voltage (V)</span><span class="ctrl-val" id="autosicdiodesmosfets_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodesmosfets_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autosicdiodesmosfets_l7_c1_val').innerText = this.value + ' %'; updateLab_autosicdiodesmosfets_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autosicdiodesmosfets_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autosicdiodesmosfets_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autosicdiodesmosfets_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autosicdiodesmosfets_7();">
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
                <div class="ro-label">EV Powertrain Efficiency (%)</div>
                <div class="ro-val" id="autosicdiodesmosfets_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autosicdiodesmosfets_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l7_q1">
            <div class="quiz-q-text">Why must trench corner field management be re-validated specifically at each new SiC voltage tier like 1200V or 1700V, rather than assuming a 650V-qualified design remains safe?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l7_q1', 0)">A) The field concentration risk that trench architecture introduces scales with blocking voltage, so margin adequate at 650V is not automatically adequate at a higher tier</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l7_q1', 1)">B) Trench corner field concentration is completely independent of the device's blocking voltage rating</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l7_q1', 2)">C) A trench design qualified at any voltage automatically remains safe at every higher voltage tier</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l7_q1', 3)">D) Field concentration risk only matters at low voltage tiers and disappears entirely at higher voltages</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l7_q2">
            <div class="quiz-q-text">Why does monolithic JBS-MOSFET integration introduce a coupling-effect risk that a discrete parallel pairing of the same two components would not have?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l7_q2', 0)">A) Shared-die thermal and electrical interaction can let a defect or stress event affecting one integrated structure directly influence the adjacent structure's behavior</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l7_q2', 1)">B) Monolithic integration always eliminates every form of interaction between the diode and transistor functions</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l7_q2', 2)">C) Discrete pairing and monolithic integration always carry identical coupling risk between the two components</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l7_q2', 3)">D) Coupling-effect risk only exists in discrete pairings, never in monolithically integrated structures</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autosicdiodesmosfets_l7_q3">
            <div class="quiz-q-text">What distinguishes SiC Semiconductor Distinguished Fellow Honors from solving a single generation's SiC integration challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l7_q3', 0)">A) Candidates are judged on whether their contribution's benefit held up as voltage ratings and current densities scaled toward demanding megawatt-class applications</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single SiC integration challenge once</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l7_q3', 2)">C) Scaling toward megawatt-class applications has no bearing on Fellow-level recognition criteria</button><button class="quiz-option" onclick="checkQuiz('autosicdiodesmosfets_l7_q3', 3)">D) The bar for Fellow honors remains identical regardless of how SiC device voltage and current ratings evolve</button>
            </div>
            <div class="quiz-explanation" id="exp-autosicdiodesmosfets_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: SiC MOSFETs and Diodes Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of SiC MOSFETs and Diodes at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautosic907_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Silicon Carbide Power Devices</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-SIC-905-L1-00000000-VERIFIED</div>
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
    "autosicdiodesmosfets_l1_q1": {
        "correct": 0,
        "exp": "Because the drift layer thickness needed to block a given voltage scales inversely with critical field, SiC's much higher critical field permits a thinner drift layer, which directly lowers on-resistance for the same voltage rating."
    },
    "autosicdiodesmosfets_l1_q2": {
        "correct": 0,
        "exp": "Because SiC's efficiency benefit over silicon grows larger at higher blocking voltages, the resulting EV range improvement more easily justifies the cost premium at 800V than it would at a lower voltage tier."
    },
    "autosicdiodesmosfets_l1_q3": {
        "correct": 0,
        "exp": "Because the MOSFET's body diode conducts via bipolar recombination and carries real reverse recovery charge, routing freewheeling current through the SBD's near-zero recovery path instead avoids that associated switching loss."
    },
    "autosicdiodesmosfets_l2_q1": {
        "correct": 0,
        "exp": "Because the vertical trench gate structure removes the JFET resistance region inherent to the planar layout, trench MOSFETs achieve lower total on-resistance by eliminating that specific resistance contributor."
    },
    "autosicdiodesmosfets_l2_q2": {
        "correct": 0,
        "exp": "Because SiC's inversion-layer mobility behaves oppositely to silicon's typical temperature trend, applying silicon-derived assumptions would mischaracterize SiC's actual behavior, requiring dedicated characterization."
    },
    "autosicdiodesmosfets_l2_q3": {
        "correct": 0,
        "exp": "Because the SiO2/SiC interface carries substantially higher trap density than silicon's mature interface, and this trap density directly degrades mobility and stability, reducing it becomes one of the highest-leverage process targets."
    },
    "autosicdiodesmosfets_l3_q1": {
        "correct": 0,
        "exp": "Elevated substrate temperature during implantation enables some self-healing of the crystal lattice to happen concurrently with the implant, reducing the damage that would otherwise need to be fully repaired by a later anneal step."
    },
    "autosicdiodesmosfets_l3_q2": {
        "correct": 0,
        "exp": "Because SiC's covalent bonds are much stronger than silicon's, substantially higher thermal energy is required to incorporate dopants into substitutional lattice positions where they become electrically active."
    },
    "autosicdiodesmosfets_l3_q3": {
        "correct": 0,
        "exp": "Because the stacking fault converted from a BPD grows gradually under cumulative current conduction, a device with this latent defect can pass initial test and only degrade progressively over its actual field service life."
    },
    "autosicdiodesmosfets_l4_q1": {
        "correct": 0,
        "exp": "Because bipolar recombination during body diode conduction is the specific mechanism driving BPD-to-stacking-fault conversion, reducing how much the body diode actually conducts directly reduces the cumulative exposure driving that degradation."
    },
    "autosicdiodesmosfets_l4_q2": {
        "correct": 0,
        "exp": "Because PN region area trades directly against the pure-Schottky forward-voltage-drop benefit, qualification must confirm enough coverage exists for surge protection while preserving as much of that low-voltage-drop advantage as possible."
    },
    "autosicdiodesmosfets_l4_q3": {
        "correct": 0,
        "exp": "Because SiC's thinner drift layer and faster switching reduce available thermal mass during a fault, the device heats up faster and tolerates less time before damage, requiring correspondingly faster fault detection and shutdown."
    },
    "autosicdiodesmosfets_l5_q1": {
        "correct": 0,
        "exp": "Because sintering creates a robust bond without requiring the material to melt, the resulting bond can tolerate operating temperatures above the sintering process temperature itself, unlike solder whose melting point caps subsequent operation."
    },
    "autosicdiodesmosfets_l5_q2": {
        "correct": 0,
        "exp": "Because thermal expansion mismatch stress grows with temperature range, validating only at a single elevated point would miss how material properties actually behave across the full extreme range SiC packaging must withstand."
    },
    "autosicdiodesmosfets_l5_q3": {
        "correct": 0,
        "exp": "Because overshoot voltage scales with inductance times the rate of current change, and SiC switches current far faster than silicon, the same parasitic inductance produces a disproportionately larger overshoot with SiC, making inductance reduction essential."
    },
    "autosicdiodesmosfets_l6_q1": {
        "correct": 0,
        "exp": "Because the underlying trap-filling and trap-emptying mechanisms behave differently depending on bias direction, threshold shift under positive and negative bias cannot be assumed symmetric and must be independently characterized."
    },
    "autosicdiodesmosfets_l6_q2": {
        "correct": 0,
        "exp": "Because automotive SiC gate drivers commonly use negative off-state bias for noise immunity, a practice less common in silicon designs, SiC gate oxide qualification must specifically validate TDDB under this additional negative-field stress condition."
    },
    "autosicdiodesmosfets_l6_q3": {
        "correct": 0,
        "exp": "By tracking the leakage trend rather than only the final value, engineers can catch a slowly worsening degradation mechanism that still technically passes the end-of-test threshold but would eventually exceed spec given more field operating time."
    },
    "autosicdiodesmosfets_l7_q1": {
        "correct": 0,
        "exp": "Because trench corner field concentration intensifies as blocking voltage rises, a margin that was adequate at a lower voltage tier like 650V cannot be assumed sufficient at a substantially higher tier without independent re-validation."
    },
    "autosicdiodesmosfets_l7_q2": {
        "correct": 0,
        "exp": "Because the two functions now share the same die, thermal and electrical effects from one integrated structure can directly reach the adjacent structure, a coupling path that physical separation in a discrete pairing would have prevented."
    },
    "autosicdiodesmosfets_l7_q3": {
        "correct": 0,
        "exp": "Because SiC device requirements have scaled toward increasingly demanding megawatt-class automotive applications, Fellow-level recognition specifically evaluates whether a contribution's value persisted across that scaling, not just its original-era performance."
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
        "title": "SiC MOSFETs and Diodes Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of SiC MOSFETs and Diodes at Level 1."
    },
    "2": {
        "title": "SiC MOSFETs and Diodes Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of SiC MOSFETs and Diodes at Level 2."
    },
    "3": {
        "title": "SiC MOSFETs and Diodes Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of SiC MOSFETs and Diodes at Level 3."
    },
    "4": {
        "title": "SiC MOSFETs and Diodes Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of SiC MOSFETs and Diodes at Level 4."
    },
    "5": {
        "title": "SiC MOSFETs and Diodes Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of SiC MOSFETs and Diodes at Level 5."
    },
    "6": {
        "title": "SiC MOSFETs and Diodes AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of SiC MOSFETs and Diodes at Level 6."
    },
    "7": {
        "title": "SiC MOSFETs and Diodes Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of SiC MOSFETs and Diodes at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautosic90' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-SIC-905-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autosicdiodesmosfets_1() {

                    var c1 = parseFloat(document.getElementById('autosicdiodesmosfets_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicdiodesmosfets_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicdiodesmosfets_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autosicdiodesmosfets_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicdiodesmosfets_2() {

                    var c1 = parseFloat(document.getElementById('autosicdiodesmosfets_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicdiodesmosfets_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicdiodesmosfets_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autosicdiodesmosfets_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicdiodesmosfets_3() {

                    var c1 = parseFloat(document.getElementById('autosicdiodesmosfets_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicdiodesmosfets_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicdiodesmosfets_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autosicdiodesmosfets_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicdiodesmosfets_4() {

                    var c1 = parseFloat(document.getElementById('autosicdiodesmosfets_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicdiodesmosfets_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicdiodesmosfets_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autosicdiodesmosfets_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicdiodesmosfets_5() {

                    var c1 = parseFloat(document.getElementById('autosicdiodesmosfets_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicdiodesmosfets_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicdiodesmosfets_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autosicdiodesmosfets_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicdiodesmosfets_6() {

                    var c1 = parseFloat(document.getElementById('autosicdiodesmosfets_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicdiodesmosfets_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicdiodesmosfets_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autosicdiodesmosfets_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autosicdiodesmosfets_7() {

                    var c1 = parseFloat(document.getElementById('autosicdiodesmosfets_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autosicdiodesmosfets_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autosicdiodesmosfets_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autosicdiodesmosfets_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autosicdiodesmosfets_1();
    updateLab_autosicdiodesmosfets_2();
    updateLab_autosicdiodesmosfets_3();
    updateLab_autosicdiodesmosfets_4();
    updateLab_autosicdiodesmosfets_5();
    updateLab_autosicdiodesmosfets_6();
    updateLab_autosicdiodesmosfets_7();
    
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
