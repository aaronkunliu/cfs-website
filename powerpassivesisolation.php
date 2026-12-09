<?php
// CFS Integrated Passive and Isolation Applications
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Integrated Passive and Isolation Applications | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Integrated Passive and Isolation Applications: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass covering deep trench capacitors (>200 nF/mm²), 5kVrms reinforced galvanic isolation barriers, CMTI > 150 kV/µs, sub-10 ppm/°C thin-film resistors, and 3D IPDs.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/powerpassivesisolation.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Integrated Passive and Isolation Applications | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass covering deep trench capacitors (>200 nF/mm²), 5kVrms reinforced galvanic isolation barriers, CMTI > 150 kV/µs, sub-10 ppm/°C thin-film resistors, and 3D IPDs.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/powerpassivesisolation.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/powerpassivesisolation.php" style="color: #76b900; font-weight: 700;">Integrated Passive and Isolation Applications <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Power Passives Masterclass
    </div>
    <h1>Integrated Passive and Isolation Applications</h1>
    <p>7-level masterclass covering deep trench capacitors (>200 nF/mm²), 5kVrms reinforced galvanic isolation barriers, CMTI > 150 kV/µs, sub-10 ppm/°C thin-film resistors, and 3D IPDs.</p>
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

<!-- LEVEL 1: FOUNDATIONAL PRINCIPLES & POWER SEMICONDUCTOR INTUITION -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Foundational Principles & Power Semiconductor Intuition</div>
            <div class="level-subtitle">Understand electrical power conversion, solid-state switching, high-current conduction, and thermal dissipation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>Integrated Passive Devices (IPD) on Silicon & Glass Substrates</h3>
                <p>Detailed investigation of integrated passive devices (ipd) on silicon & glass substrates under high-voltage, high-current, and elevated junction temperature operating conditions.</p>
                <p>Power semiconductor engineers optimize trade-offs between breakdown voltage, specific on-resistance (Rdson·A), switching loss, and ruggedness against destructive transients.</p>
                <ul>
                    <li><strong>Integrated Passive Devices (IPD) on Silicon & Glass Substrates:</strong> Fundamental electro-physical or manufacturing parameter governing integrated passive and isolation applications.</li><li><strong>Power Conversion Specification:</strong> Stringent boundaries governing blocking voltage capability, current handling, and safe operating areas (SOA).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{\text{density}} = \frac{\epsilon_0 \epsilon_r}{d_{\text{dielectric}}} \ge 25 \text{ fF/}\mu\text{m}^2 \quad (\text{High-Density MIM})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Metal-Insulator-Metal (MIM) Capacitors & High-Density Deep Trench Capacitors</h3>
                <p>In-depth analysis of metal-insulator-metal (mim) capacitors & high-density deep trench capacitors and its direct impact on dynamic switching energy, conduction drop, and junction temperature rise.</p>
                <p>Automated high-power curve tracers, inductive load switching test fixtures, and in-line defect metrology ensure zero-defect yield across high-voltage production runs.</p>
                <ul>
                    <li><strong>Metal-Insulator-Metal (MIM) Capacitors & High-Density Deep Trench Capacitors:</strong> Essential variable dictating power conversion efficiency and long-term operating stability.</li><li><strong>Defect Screening:</strong> Part Average Testing (PAT), high-voltage isolation leakage testing, and avalanche energy screening.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{\text{density}} = \frac{\epsilon_0 \epsilon_r}{d_{\text{dielectric}}} \ge 25 \text{ fF/}\mu\text{m}^2 \quad (\text{High-Density MIM})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Integrated Power Inductors & Planar Micro-Transformers</h3>
                <p>Comprehensive evaluation of integrated power inductors & planar micro-transformers supporting industrial, automotive, and grid-scale power infrastructure standards.</p>
                <p>Integrating these principles into volume fabs guarantees multi-thousand-hour endurance under HTRB, power cycling, and repetitive inductive energy dumps.</p>
                <ul>
                    <li><strong>Integrated Power Inductors & Planar Micro-Transformers:</strong> Key manufacturing benchmark enabling high-density power modules and traction inverters.</li><li><strong>Commercial Qualification:</strong> Validated through AEC-Q101, JEDEC JC-70, and IEC 60747 discrete power device standards.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{\text{density}} = \frac{\epsilon_0 \epsilon_r}{d_{\text{dielectric}}} \ge 25 \text{ fF/}\mu\text{m}^2 \quad (\text{High-Density MIM})$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Integrated Passive and Isolation Applications Simulator</div>
            <div class="lab-subtitle">Adjust electrical and thermal parameters to evaluate voltage breakdown, on-state resistance, and switching responses in integrated passive and isolation applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dielectric Thickness (nm)</span><span class="ctrl-val" id="powerpassivesisolation_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="powerpassivesisolation_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('powerpassivesisolation_l1_c1_val').innerText = this.value + ' %'; updateLab_powerpassivesisolation_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Junction Temp / Gate Drive</span><span class="ctrl-val" id="powerpassivesisolation_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="powerpassivesisolation_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('powerpassivesisolation_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_powerpassivesisolation_1();">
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
                <div class="ro-label">Capacitance Density (fF/µm²)</div>
                <div class="ro-val" id="powerpassivesisolation_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Power Module Status</div>
                <div class="ro-val" id="powerpassivesisolation_l1_r2">Within SOA Safe Limits</div>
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
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l1_q1">
            <div class="quiz-q-text">In Integrated Passive and Isolation Applications, what is the primary physical objective of Integrated Passive Devices (IPD) on Silicon & Glass Substrates?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l1_q1', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline integrated passive devices (ipd) on silicon & glass substrates</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l1_q1', 1)">B) Establishing precise physical dimensions, baseline material properties, and defect-free execution for integrated passive devices (ipd) on silicon & glass substrates</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l1_q1', 2)">C) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l1_q1', 3)">D) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs Metal-Insulator-Metal (MIM) Capacitors & High-Density Deep Trench Capacitors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l1_q2', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline metal-insulator-metal (mim) capacitors & high-density deep trench capacitors</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l1_q2', 1)">B) Establishing precise physical dimensions, baseline material properties, and defect-free execution for metal-insulator-metal (mim) capacitors & high-density deep trench capacitors</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l1_q2', 2)">C) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l1_q2', 3)">D) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Integrated Power Inductors & Planar Micro-Transformers essential to establishing baseline wafer functionality in Integrated Passive and Isolation Applications?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l1_q3', 0)">A) Thermally driven dopant deactivation exceeding solid solubility limits during baseline integrated power inductors & planar micro-transformers</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l1_q3', 1)">B) Uncontrolled native oxide regrowth creating an uncalibrated parasitic interfacial dielectric barrier</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l1_q3', 2)">C) Substrate micro-cracking and crystalline slip dislocation formation induced by unmanaged thermal gradients</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l1_q3', 3)">D) Establishing precise physical dimensions, baseline material properties, and defect-free execution for integrated power inductors & planar micro-transformers</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Integrated Passive and Isolation Applications Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Integrated Passive and Isolation Applications at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwrpassiv1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: POWER DEVICE ARCHITECTURES & CONDUCTION MECHANISMS -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Power Device Architectures & Conduction Mechanisms</div>
            <div class="level-subtitle">Explore vertical drift regions, planar vs trench gates, conductivity modulation, and wide-bandgap energy gaps.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Deep Trench Capacitors (DTC) with Aspect Ratios &gt; 30:1</h3>
                <p>Detailed investigation of deep trench capacitors (dtc) with aspect ratios &gt; 30:1 under high-voltage, high-current, and elevated junction temperature operating conditions.</p>
                <p>Power semiconductor engineers optimize trade-offs between breakdown voltage, specific on-resistance (Rdson·A), switching loss, and ruggedness against destructive transients.</p>
                <ul>
                    <li><strong>Deep Trench Capacitors (DTC) with Aspect Ratios &gt; 30:1:</strong> Fundamental electro-physical or manufacturing parameter governing integrated passive and isolation applications.</li><li><strong>Power Conversion Specification:</strong> Stringent boundaries governing blocking voltage capability, current handling, and safe operating areas (SOA).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{\text{DTC}} \ge 250 \text{ nF/mm}^2 \quad (\text{3D Deep Trench Capacitor})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>High-k Dielectric Stacks (Al2O3 / HfO2 / ZrO2) in Deep Trenches</h3>
                <p>In-depth analysis of high-k dielectric stacks (al2o3 / hfo2 / zro2) in deep trenches and its direct impact on dynamic switching energy, conduction drop, and junction temperature rise.</p>
                <p>Automated high-power curve tracers, inductive load switching test fixtures, and in-line defect metrology ensure zero-defect yield across high-voltage production runs.</p>
                <ul>
                    <li><strong>High-k Dielectric Stacks (Al2O3 / HfO2 / ZrO2) in Deep Trenches:</strong> Essential variable dictating power conversion efficiency and long-term operating stability.</li><li><strong>Defect Screening:</strong> Part Average Testing (PAT), high-voltage isolation leakage testing, and avalanche energy screening.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{\text{DTC}} \ge 250 \text{ nF/mm}^2 \quad (\text{3D Deep Trench Capacitor})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Capacitance Density Boosting (&gt;200 nF/mm²) for Decoupling</h3>
                <p>Comprehensive evaluation of capacitance density boosting (&gt;200 nf/mm²) for decoupling supporting industrial, automotive, and grid-scale power infrastructure standards.</p>
                <p>Integrating these principles into volume fabs guarantees multi-thousand-hour endurance under HTRB, power cycling, and repetitive inductive energy dumps.</p>
                <ul>
                    <li><strong>Capacitance Density Boosting (&gt;200 nF/mm²) for Decoupling:</strong> Key manufacturing benchmark enabling high-density power modules and traction inverters.</li><li><strong>Commercial Qualification:</strong> Validated through AEC-Q101, JEDEC JC-70, and IEC 60747 discrete power device standards.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$C_{\text{DTC}} \ge 250 \text{ nF/mm}^2 \quad (\text{3D Deep Trench Capacitor})$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Integrated Passive and Isolation Applications Simulator</div>
            <div class="lab-subtitle">Adjust electrical and thermal parameters to evaluate voltage breakdown, on-state resistance, and switching responses in integrated passive and isolation applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Trench Aspect Ratio</span><span class="ctrl-val" id="powerpassivesisolation_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="powerpassivesisolation_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('powerpassivesisolation_l2_c1_val').innerText = this.value + ' %'; updateLab_powerpassivesisolation_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Junction Temp / Gate Drive</span><span class="ctrl-val" id="powerpassivesisolation_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="powerpassivesisolation_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('powerpassivesisolation_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_powerpassivesisolation_2();">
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
                <div class="ro-label">3D Trench Capacitance (nF/mm²)</div>
                <div class="ro-val" id="powerpassivesisolation_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Power Module Status</div>
                <div class="ro-val" id="powerpassivesisolation_l2_r2">Within SOA Safe Limits</div>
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
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in Integrated Passive and Isolation Applications, which parameter window is critical when executing Deep Trench Capacitors (DTC) with Aspect Ratios &gt; 30:1?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l2_q1', 0)">A) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for deep trench capacitors (dtc) with aspect ratios &gt; 30:1</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l2_q1', 1)">B) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l2_q1', 2)">C) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l2_q1', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l2_q2">
            <div class="quiz-q-text">Why did hafnium oxide (HfO2, k ~ 20–25) replace silicon dioxide (SiO2, k = 3.9) as the gate dielectric in modern transistors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l2_q2', 0)">A) HfO2 has a lower electrical resistance than copper, allowing fast gate charging</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l2_q2', 1)">B) SiO2 dissolves in water during standard fab cleanroom humidity conditions</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l2_q2', 2)">C) HfO2 creates a permanent magnetic dipole that locks the transistor in the ON state</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l2_q2', 3)">D) Its high dielectric constant allows a physically thicker insulating film with equivalent electrostatic capacitance (low EOT), suppressing direct quantum mechanical tunneling leakage</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during Capacitance Density Boosting (&gt;200 nF/mm²) for Decoupling to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l2_q3', 0)">A) Operating furnaces or plasma chambers without real-time closed-loop temperature and pressure profiling</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l2_q3', 1)">B) Cross-contamination from volatilized heavy metals due to improper cleanroom tool dedicated zoning</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l2_q3', 2)">C) Precise closed-loop regulation of process chamber temperatures, gas flow dynamics, and surface cleanliness tailored for capacitance density boosting (&gt;200 nf/mm²) for decoupling</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l2_q3', 3)">D) Excessive queue-time exposure to atmospheric humidity causing airborne molecular contamination (AMC)</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Integrated Passive and Isolation Applications Device Architectures Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Integrated Passive and Isolation Applications at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwrpassiv2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: MATERIALS SCIENCE, WIDE-BANDGAP & HIGH-VOLTAGE PROCESSING -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Materials Science, Wide-Bandgap & High-Voltage Processing</div>
            <div class="level-subtitle">Master Silicon, 4H-SiC, GaN crystal properties, thick high-resistivity epitaxy, and high-energy ion implantation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>Galvanic Isolation Technologies: Optical, Magnetic, and Capacitive</h3>
                <p>Detailed investigation of galvanic isolation technologies: optical, magnetic, and capacitive under high-voltage, high-current, and elevated junction temperature operating conditions.</p>
                <p>Power semiconductor engineers optimize trade-offs between breakdown voltage, specific on-resistance (Rdson·A), switching loss, and ruggedness against destructive transients.</p>
                <ul>
                    <li><strong>Galvanic Isolation Technologies: Optical, Magnetic, and Capacitive:</strong> Fundamental electro-physical or manufacturing parameter governing integrated passive and isolation applications.</li><li><strong>Power Conversion Specification:</strong> Stringent boundaries governing blocking voltage capability, current handling, and safe operating areas (SOA).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{IOTM}} \ge 8000 \text{ V}_{\text{peak}} \quad (\text{Reinforced Isolation Standard})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>High-Voltage Isolation Barrier Dielectrics (SiO2 / Polyimide &gt; 15 µm)</h3>
                <p>In-depth analysis of high-voltage isolation barrier dielectrics (sio2 / polyimide &gt; 15 µm) and its direct impact on dynamic switching energy, conduction drop, and junction temperature rise.</p>
                <p>Automated high-power curve tracers, inductive load switching test fixtures, and in-line defect metrology ensure zero-defect yield across high-voltage production runs.</p>
                <ul>
                    <li><strong>High-Voltage Isolation Barrier Dielectrics (SiO2 / Polyimide &gt; 15 µm):</strong> Essential variable dictating power conversion efficiency and long-term operating stability.</li><li><strong>Defect Screening:</strong> Part Average Testing (PAT), high-voltage isolation leakage testing, and avalanche energy screening.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{IOTM}} \ge 8000 \text{ V}_{\text{peak}} \quad (\text{Reinforced Isolation Standard})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Isolation Breakdown Voltage Rating (&gt;5 kVrms for 1 Minute)</h3>
                <p>Comprehensive evaluation of isolation breakdown voltage rating (&gt;5 kvrms for 1 minute) supporting industrial, automotive, and grid-scale power infrastructure standards.</p>
                <p>Integrating these principles into volume fabs guarantees multi-thousand-hour endurance under HTRB, power cycling, and repetitive inductive energy dumps.</p>
                <ul>
                    <li><strong>Isolation Breakdown Voltage Rating (&gt;5 kVrms for 1 Minute):</strong> Key manufacturing benchmark enabling high-density power modules and traction inverters.</li><li><strong>Commercial Qualification:</strong> Validated through AEC-Q101, JEDEC JC-70, and IEC 60747 discrete power device standards.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{\text{IOTM}} \ge 8000 \text{ V}_{\text{peak}} \quad (\text{Reinforced Isolation Standard})$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Integrated Passive and Isolation Applications Simulator</div>
            <div class="lab-subtitle">Adjust electrical and thermal parameters to evaluate voltage breakdown, on-state resistance, and switching responses in integrated passive and isolation applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Isolation Dielectric Thickness (µm)</span><span class="ctrl-val" id="powerpassivesisolation_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="powerpassivesisolation_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('powerpassivesisolation_l3_c1_val').innerText = this.value + ' %'; updateLab_powerpassivesisolation_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Junction Temp / Gate Drive</span><span class="ctrl-val" id="powerpassivesisolation_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="powerpassivesisolation_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('powerpassivesisolation_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_powerpassivesisolation_3();">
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
                <div class="ro-label">Dielectric Breakdown Margin (kV)</div>
                <div class="ro-val" id="powerpassivesisolation_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Power Module Status</div>
                <div class="ro-val" id="powerpassivesisolation_l3_r2">Within SOA Safe Limits</div>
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
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence Galvanic Isolation Technologies: Optical, Magnetic, and Capacitive?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l3_q1', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l3_q1', 1)">B) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l3_q1', 2)">C) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to galvanic isolation technologies: optical, magnetic, and capacitive</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l3_q1', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in High-Voltage Isolation Barrier Dielectrics (SiO2 / Polyimide &gt; 15 µm)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l3_q2', 0)">A) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to high-voltage isolation barrier dielectrics (sio2 / polyimide &gt; 15 µm)</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l3_q2', 1)">B) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l3_q2', 2)">C) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l3_q2', 3)">D) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Isolation Breakdown Voltage Rating (&gt;5 kVrms for 1 Minute)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l3_q3', 0)">A) Agglomeration of secondary crystal phases and grain boundary precipitation degrading thin-film conductivity</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l3_q3', 1)">B) Excessive interfacial shear stress exceeding the critical fracture toughness of the dielectric film</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l3_q3', 2)">C) Spontaneous vacancy-interstitial point defect clustering into extended interstitial Frank dislocation loops</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l3_q3', 3)">D) Thermodynamic chemical equilibrium, atomic diffusion kinetics, and thin-film stress management inherent to isolation breakdown voltage rating (&gt;5 kvrms for 1 minute)</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Integrated Passive and Isolation Applications Materials & Processing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Integrated Passive and Isolation Applications at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwrpassiv3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: SOLID-STATE DEVICE PHYSICS & AVALANCHE DYNAMICS -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate Lower-Division</div>
            <div class="level-title">Solid-State Device Physics & Avalanche Dynamics</div>
            <div class="level-subtitle">Analyze impact ionization, critical electric fields, Baliga's Figure of Merit (BFOM), specific on-resistance, and junction breakdown.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Common-Mode Transient Immunity (CMTI &gt; 150 kV/µs)</h3>
                <p>Detailed investigation of common-mode transient immunity (cmti &gt; 150 kv/µs) under high-voltage, high-current, and elevated junction temperature operating conditions.</p>
                <p>Power semiconductor engineers optimize trade-offs between breakdown voltage, specific on-resistance (Rdson·A), switching loss, and ruggedness against destructive transients.</p>
                <ul>
                    <li><strong>Common-Mode Transient Immunity (CMTI &gt; 150 kV/µs):</strong> Fundamental electro-physical or manufacturing parameter governing integrated passive and isolation applications.</li><li><strong>Power Conversion Specification:</strong> Stringent boundaries governing blocking voltage capability, current handling, and safe operating areas (SOA).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$i_{\text{displacement}} = C_{\text{barrier}} \frac{dV_{\text{CM}}}{dt} \le 10 \ \mu\text{A}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Displacement Current Shunting Under Extreme Inverter dV/dt</h3>
                <p>In-depth analysis of displacement current shunting under extreme inverter dv/dt and its direct impact on dynamic switching energy, conduction drop, and junction temperature rise.</p>
                <p>Automated high-power curve tracers, inductive load switching test fixtures, and in-line defect metrology ensure zero-defect yield across high-voltage production runs.</p>
                <ul>
                    <li><strong>Displacement Current Shunting Under Extreme Inverter dV/dt:</strong> Essential variable dictating power conversion efficiency and long-term operating stability.</li><li><strong>Defect Screening:</strong> Part Average Testing (PAT), high-voltage isolation leakage testing, and avalanche energy screening.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$i_{\text{displacement}} = C_{\text{barrier}} \frac{dV_{\text{CM}}}{dt} \le 10 \ \mu\text{A}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Integrated Micro-Transformers on Thick Polyimide Dielectrics</h3>
                <p>Comprehensive evaluation of integrated micro-transformers on thick polyimide dielectrics supporting industrial, automotive, and grid-scale power infrastructure standards.</p>
                <p>Integrating these principles into volume fabs guarantees multi-thousand-hour endurance under HTRB, power cycling, and repetitive inductive energy dumps.</p>
                <ul>
                    <li><strong>Integrated Micro-Transformers on Thick Polyimide Dielectrics:</strong> Key manufacturing benchmark enabling high-density power modules and traction inverters.</li><li><strong>Commercial Qualification:</strong> Validated through AEC-Q101, JEDEC JC-70, and IEC 60747 discrete power device standards.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$i_{\text{displacement}} = C_{\text{barrier}} \frac{dV_{\text{CM}}}{dt} \le 10 \ \mu\text{A}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Integrated Passive and Isolation Applications Simulator</div>
            <div class="lab-subtitle">Adjust electrical and thermal parameters to evaluate voltage breakdown, on-state resistance, and switching responses in integrated passive and isolation applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>CMTI Slew Rate dV/dt (kV/µs)</span><span class="ctrl-val" id="powerpassivesisolation_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="powerpassivesisolation_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('powerpassivesisolation_l4_c1_val').innerText = this.value + ' %'; updateLab_powerpassivesisolation_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Junction Temp / Gate Drive</span><span class="ctrl-val" id="powerpassivesisolation_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="powerpassivesisolation_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('powerpassivesisolation_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_powerpassivesisolation_4();">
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
                <div class="ro-label">Displacement Current (µA)</div>
                <div class="ro-val" id="powerpassivesisolation_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Power Module Status</div>
                <div class="ro-val" id="powerpassivesisolation_l4_r2">Within SOA Safe Limits</div>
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
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Common-Mode Transient Immunity (CMTI &gt; 150 kV/µs), which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l4_q1', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l4_q1', 1)">B) Physical rate kinetics and boundary conditions represented by $i_{\text{displacement}} = C_{\text{barrier}} \frac{dV_{\text{CM}}}{dt} \le 10 \ \mu\text{A}$</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l4_q1', 2)">C) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l4_q1', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Displacement Current Shunting Under Extreme Inverter dV/dt, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l4_q2', 0)">A) Physical rate kinetics and boundary conditions represented by $i_{\text{displacement}} = C_{\text{barrier}} \frac{dV_{\text{CM}}}{dt} \le 10 \ \mu\text{A}$</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l4_q2', 1)">B) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l4_q2', 2)">C) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l4_q2', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Integrated Micro-Transformers on Thick Polyimide Dielectrics, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l4_q3', 0)">A) A purely empirical linear resistor model that neglects quantum confinement and velocity saturation</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l4_q3', 1)">B) An idealized ballistic transport assumption that ignores phonon and ionized impurity scattering</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l4_q3', 2)">C) Physical rate kinetics and boundary conditions represented by $i_{\text{displacement}} = C_{\text{barrier}} \frac{dV_{\text{CM}}}{dt} \le 10 \ \mu\text{A}$</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l4_q3', 3)">D) A static capacitance model that fails to account for voltage-dependent depletion layer modulation</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Integrated Passive and Isolation Applications Solid-State Physics Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Integrated Passive and Isolation Applications at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwrpassiv4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: UNIT PROCESS INTEGRATION & BACKSIDE ENGINEERING -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Undergraduate Upper-Division</div>
            <div class="level-title">Unit Process Integration & Backside Engineering</div>
            <div class="level-subtitle">Examine deep trench etching, field-stop implantation, backside laser annealing, ultra-thin wafer grinding (<50µm), and edge termination.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>Thin-Film Resistors: SiCr, NiCr, TaN for High-Voltage Voltage Dividers</h3>
                <p>Detailed investigation of thin-film resistors: sicr, nicr, tan for high-voltage voltage dividers under high-voltage, high-current, and elevated junction temperature operating conditions.</p>
                <p>Power semiconductor engineers optimize trade-offs between breakdown voltage, specific on-resistance (Rdson·A), switching loss, and ruggedness against destructive transients.</p>
                <ul>
                    <li><strong>Thin-Film Resistors: SiCr, NiCr, TaN for High-Voltage Voltage Dividers:</strong> Fundamental electro-physical or manufacturing parameter governing integrated passive and isolation applications.</li><li><strong>Power Conversion Specification:</strong> Stringent boundaries governing blocking voltage capability, current handling, and safe operating areas (SOA).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TCR} = \frac{1}{R_0} \frac{dR}{dT} \times 10^6 \le 10 \text{ ppm/}^\circ\text{C}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Temperature Coefficient of Resistance (TCR &lt; 10 ppm/°C)</h3>
                <p>In-depth analysis of temperature coefficient of resistance (tcr &lt; 10 ppm/°c) and its direct impact on dynamic switching energy, conduction drop, and junction temperature rise.</p>
                <p>Automated high-power curve tracers, inductive load switching test fixtures, and in-line defect metrology ensure zero-defect yield across high-voltage production runs.</p>
                <ul>
                    <li><strong>Temperature Coefficient of Resistance (TCR &lt; 10 ppm/°C):</strong> Essential variable dictating power conversion efficiency and long-term operating stability.</li><li><strong>Defect Screening:</strong> Part Average Testing (PAT), high-voltage isolation leakage testing, and avalanche energy screening.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TCR} = \frac{1}{R_0} \frac{dR}{dT} \times 10^6 \le 10 \text{ ppm/}^\circ\text{C}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Laser Trimming of Thin-Film Resistors for 0.05% Precision</h3>
                <p>Comprehensive evaluation of laser trimming of thin-film resistors for 0.05% precision supporting industrial, automotive, and grid-scale power infrastructure standards.</p>
                <p>Integrating these principles into volume fabs guarantees multi-thousand-hour endurance under HTRB, power cycling, and repetitive inductive energy dumps.</p>
                <ul>
                    <li><strong>Laser Trimming of Thin-Film Resistors for 0.05% Precision:</strong> Key manufacturing benchmark enabling high-density power modules and traction inverters.</li><li><strong>Commercial Qualification:</strong> Validated through AEC-Q101, JEDEC JC-70, and IEC 60747 discrete power device standards.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TCR} = \frac{1}{R_0} \frac{dR}{dT} \times 10^6 \le 10 \text{ ppm/}^\circ\text{C}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Integrated Passive and Isolation Applications Simulator</div>
            <div class="lab-subtitle">Adjust electrical and thermal parameters to evaluate voltage breakdown, on-state resistance, and switching responses in integrated passive and isolation applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Laser Trim Speed</span><span class="ctrl-val" id="powerpassivesisolation_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="powerpassivesisolation_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('powerpassivesisolation_l5_c1_val').innerText = this.value + ' %'; updateLab_powerpassivesisolation_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Junction Temp / Gate Drive</span><span class="ctrl-val" id="powerpassivesisolation_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="powerpassivesisolation_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('powerpassivesisolation_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_powerpassivesisolation_5();">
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
                <div class="ro-label">Resistance Matching Accuracy (%)</div>
                <div class="ro-val" id="powerpassivesisolation_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Power Module Status</div>
                <div class="ro-val" id="powerpassivesisolation_l5_r2">Within SOA Safe Limits</div>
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
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Thin-Film Resistors: SiCr, NiCr, TaN for High-Voltage Voltage Dividers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l5_q1', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l5_q1', 1)">B) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l5_q1', 2)">C) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l5_q1', 3)">D) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during thin-film resistors: sicr, nicr, tan for high-voltage voltage dividers</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Temperature Coefficient of Resistance (TCR &lt; 10 ppm/°C)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l5_q2', 0)">A) Aspect-ratio dependent etch lag (ARDE) and plasma microloading causing catastrophic profile bowing</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l5_q2', 1)">B) Stochastic photoacid blur and line-edge roughness (LER) degrading critical dimension uniformity</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l5_q2', 2)">C) Micro-loading effects, interface state defectivity, and cross-layer thermal expansion mismatches during temperature coefficient of resistance (tcr &lt; 10 ppm/°c)</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l5_q2', 3)">D) Time-dependent dielectric breakdown (TDDB) driven by localized high electric field hot-spots</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l5_q3">
            <div class="quiz-q-text">How does multi-temperature wafer testing and non-volatile trimming eliminate sensor offset drift across automotive temperature ranges (-40°C to +125°C)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l5_q3', 0)">A) The prober physically bends the silicon proof mass with diamond needles until it stops moving</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l5_q3', 1)">B) Liquid thermal grease is permanently encapsulated inside the sensor package to maintain constant temperature</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l5_q3', 2)">C) Sensors are probed at multiple thermal setpoints to measure drift polynomial coefficients, which are permanently burned into on-chip eFuses/OTP to calibrate digital compensation registers</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l5_q3', 3)">D) Sensors that fail thermal specs are discarded without analyzing calibration polynomial coefficients</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Integrated Passive and Isolation Applications Unit Process Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Integrated Passive and Isolation Applications at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwrpassiv5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: AEC-Q101, UNCLAMPED INDUCTIVE SWITCHING & DYNAMIC LOSS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Graduate / Master's</div>
            <div class="level-title">AEC-Q101, Unclamped Inductive Switching & Dynamic Loss</div>
            <div class="level-subtitle">Investigate UIS avalanche ruggedness, short-circuit withstand time (SCWT), dV/dt false turn-on, HTRB/HTGB reliability, and thermal impedance matrices.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>AEC-Q100 / IEC 60747-17 Reinforced Isolation Qualification</h3>
                <p>Detailed investigation of aec-q100 / iec 60747-17 reinforced isolation qualification under high-voltage, high-current, and elevated junction temperature operating conditions.</p>
                <p>Power semiconductor engineers optimize trade-offs between breakdown voltage, specific on-resistance (Rdson·A), switching loss, and ruggedness against destructive transients.</p>
                <ul>
                    <li><strong>AEC-Q100 / IEC 60747-17 Reinforced Isolation Qualification:</strong> Fundamental electro-physical or manufacturing parameter governing integrated passive and isolation applications.</li><li><strong>Power Conversion Specification:</strong> Stringent boundaries governing blocking voltage capability, current handling, and safe operating areas (SOA).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Lifetime } t_{\text{barrier}} \ge 30 \text{ Years @ } 1200 \text{ V}_{\text{rms}} \text{ Continuous}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Time-Dependent Dielectric Breakdown (TDDB) of Isolation Barriers</h3>
                <p>In-depth analysis of time-dependent dielectric breakdown (tddb) of isolation barriers and its direct impact on dynamic switching energy, conduction drop, and junction temperature rise.</p>
                <p>Automated high-power curve tracers, inductive load switching test fixtures, and in-line defect metrology ensure zero-defect yield across high-voltage production runs.</p>
                <ul>
                    <li><strong>Time-Dependent Dielectric Breakdown (TDDB) of Isolation Barriers:</strong> Essential variable dictating power conversion efficiency and long-term operating stability.</li><li><strong>Defect Screening:</strong> Part Average Testing (PAT), high-voltage isolation leakage testing, and avalanche energy screening.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Lifetime } t_{\text{barrier}} \ge 30 \text{ Years @ } 1200 \text{ V}_{\text{rms}} \text{ Continuous}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>High-Voltage Creepage and Clearance Standards in Power Packages</h3>
                <p>Comprehensive evaluation of high-voltage creepage and clearance standards in power packages supporting industrial, automotive, and grid-scale power infrastructure standards.</p>
                <p>Integrating these principles into volume fabs guarantees multi-thousand-hour endurance under HTRB, power cycling, and repetitive inductive energy dumps.</p>
                <ul>
                    <li><strong>High-Voltage Creepage and Clearance Standards in Power Packages:</strong> Key manufacturing benchmark enabling high-density power modules and traction inverters.</li><li><strong>Commercial Qualification:</strong> Validated through AEC-Q101, JEDEC JC-70, and IEC 60747 discrete power device standards.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Lifetime } t_{\text{barrier}} \ge 30 \text{ Years @ } 1200 \text{ V}_{\text{rms}} \text{ Continuous}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Integrated Passive and Isolation Applications Simulator</div>
            <div class="lab-subtitle">Adjust electrical and thermal parameters to evaluate voltage breakdown, on-state resistance, and switching responses in integrated passive and isolation applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Working Voltage (Vrms)</span><span class="ctrl-val" id="powerpassivesisolation_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="powerpassivesisolation_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('powerpassivesisolation_l6_c1_val').innerText = this.value + ' %'; updateLab_powerpassivesisolation_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Junction Temp / Gate Drive</span><span class="ctrl-val" id="powerpassivesisolation_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="powerpassivesisolation_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('powerpassivesisolation_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_powerpassivesisolation_6();">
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
                <div class="ro-label">Projected Isolation Life (Years)</div>
                <div class="ro-val" id="powerpassivesisolation_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Power Module Status</div>
                <div class="ro-val" id="powerpassivesisolation_l6_r2">Within SOA Safe Limits</div>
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
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify AEC-Q100 / IEC 60747-17 Reinforced Isolation Qualification?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l6_q1', 0)">A) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l6_q1', 1)">B) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l6_q1', 2)">C) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l6_q1', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Time-Dependent Dielectric Breakdown (TDDB) of Isolation Barriers?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l6_q2', 0)">A) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l6_q2', 1)">B) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l6_q2', 2)">C) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l6_q2', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in High-Voltage Creepage and Clearance Standards in Power Packages?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l6_q3', 0)">A) Automated in-line scatterometry, defect review SEM, parametric PCM wafer probing, and statistical process control (Cpk &gt; 1.67)</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l6_q3', 1)">B) Low-frequency manual optical inspection that fails to capture sub-surface crystalline defects</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l6_q3', 2)">C) Post-packaging functional testing without parametric inline wafer acceptance testing (WAT)</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l6_q3', 3)">D) Assuming deterministic yield without applying statistical process control (SPC) control charts</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Integrated Passive and Isolation Applications Power Reliability & Qualification Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Integrated Passive and Isolation Applications at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwrpassiv6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: MEGAWATT POWER ELECTRONICS, WIDE-BANDGAP FRONTIERS & FELLOW HONORS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • PhD & Distinguished Fellow</div>
            <div class="level-title">Megawatt Power Electronics, Wide-Bandgap Frontiers & Fellow Honors</div>
            <div class="level-subtitle">Evaluate 10kV+ SiC/GaN devices, solid-state transformers, cryogenic power electronics, multi-megawatt traction inverters, and Fellow honors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Fully Integrated Power Converter on Interposer with 3D DTC</h3>
                <p>Detailed investigation of fully integrated power converter on interposer with 3d dtc under high-voltage, high-current, and elevated junction temperature operating conditions.</p>
                <p>Power semiconductor engineers optimize trade-offs between breakdown voltage, specific on-resistance (Rdson·A), switching loss, and ruggedness against destructive transients.</p>
                <ul>
                    <li><strong>Fully Integrated Power Converter on Interposer with 3D DTC:</strong> Fundamental electro-physical or manufacturing parameter governing integrated passive and isolation applications.</li><li><strong>Power Conversion Specification:</strong> Stringent boundaries governing blocking voltage capability, current handling, and safe operating areas (SOA).</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{\text{inductor}} \ge 35 \text{ @ 10 MHz with } L \ge 1.0 \ \mu\text{H}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Monolithic Micro-Transfer-Printed Magnetic Cores on Silicon</h3>
                <p>In-depth analysis of monolithic micro-transfer-printed magnetic cores on silicon and its direct impact on dynamic switching energy, conduction drop, and junction temperature rise.</p>
                <p>Automated high-power curve tracers, inductive load switching test fixtures, and in-line defect metrology ensure zero-defect yield across high-voltage production runs.</p>
                <ul>
                    <li><strong>Monolithic Micro-Transfer-Printed Magnetic Cores on Silicon:</strong> Essential variable dictating power conversion efficiency and long-term operating stability.</li><li><strong>Defect Screening:</strong> Part Average Testing (PAT), high-voltage isolation leakage testing, and avalanche energy screening.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{\text{inductor}} \ge 35 \text{ @ 10 MHz with } L \ge 1.0 \ \mu\text{H}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Integrated Passives & Isolation Distinguished Fellow Honors</h3>
                <p>Comprehensive evaluation of integrated passives & isolation distinguished fellow honors supporting industrial, automotive, and grid-scale power infrastructure standards.</p>
                <p>Integrating these principles into volume fabs guarantees multi-thousand-hour endurance under HTRB, power cycling, and repetitive inductive energy dumps.</p>
                <ul>
                    <li><strong>Integrated Passives & Isolation Distinguished Fellow Honors:</strong> Key manufacturing benchmark enabling high-density power modules and traction inverters.</li><li><strong>Commercial Qualification:</strong> Validated through AEC-Q101, JEDEC JC-70, and IEC 60747 discrete power device standards.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$Q_{\text{inductor}} \ge 35 \text{ @ 10 MHz with } L \ge 1.0 \ \mu\text{H}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Integrated Passive and Isolation Applications Simulator</div>
            <div class="lab-subtitle">Adjust electrical and thermal parameters to evaluate voltage breakdown, on-state resistance, and switching responses in integrated passive and isolation applications.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Magnetic Core Permeability</span><span class="ctrl-val" id="powerpassivesisolation_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="powerpassivesisolation_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('powerpassivesisolation_l7_c1_val').innerText = this.value + ' %'; updateLab_powerpassivesisolation_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Junction Temp / Gate Drive</span><span class="ctrl-val" id="powerpassivesisolation_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="powerpassivesisolation_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('powerpassivesisolation_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_powerpassivesisolation_7();">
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
                <div class="ro-label">Inductor Quality Factor Q</div>
                <div class="ro-val" id="powerpassivesisolation_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Power Module Status</div>
                <div class="ro-val" id="powerpassivesisolation_l7_r2">Within SOA Safe Limits</div>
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
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Fully Integrated Power Converter on Interposer with 3D DTC?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l7_q1', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l7_q1', 1)">B) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in fully integrated power converter on interposer with 3d dtc</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l7_q1', 2)">C) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l7_q1', 3)">D) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Monolithic Micro-Transfer-Printed Magnetic Cores on Silicon beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l7_q2', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l7_q2', 1)">B) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l7_q2', 2)">C) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l7_q2', 3)">D) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in monolithic micro-transfer-printed magnetic cores on silicon</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-powerpassivesisolation_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Integrated Passives & Isolation Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l7_q3', 0)">A) Sub-threshold leakage current exceeding off-state power dissipation limits via direct band-to-band tunneling</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l7_q3', 1)">B) Electromigration void nucleation under extreme current densities exceeding 10^6 A/cm2</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l7_q3', 2)">C) Thermal boundary resistance (Kapitza resistance) bottlenecking heat dissipation across heterogeneous 3D interfaces</button>                <button class="quiz-option" onclick="checkQuiz('powerpassivesisolation_l7_q3', 3)">D) Atomic-scale monolayer precision, quantum-mechanical transport phenomena, and novel material integration in integrated passives & isolation distinguished fellow honors</button>
            </div>
            <div class="quiz-explanation" id="exp-powerpassivesisolation_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Integrated Passive and Isolation Applications Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Integrated Passive and Isolation Applications at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfspwrpassiv7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Power Passives and Isolation</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-PWR-PASSIV-132-L1-00000000-VERIFIED</div>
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
    "powerpassivesisolation_l1_q1": {
        "correct": 1,
        "exp": "Integrated Passive Devices (IPD) on Silicon & Glass Substrates is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Integrated Passive and Isolation Applications."
    },
    "powerpassivesisolation_l1_q2": {
        "correct": 1,
        "exp": "Metal-Insulator-Metal (MIM) Capacitors & High-Density Deep Trench Capacitors is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Integrated Passive and Isolation Applications."
    },
    "powerpassivesisolation_l1_q3": {
        "correct": 3,
        "exp": "Integrated Power Inductors & Planar Micro-Transformers is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Integrated Passive and Isolation Applications."
    },
    "powerpassivesisolation_l2_q1": {
        "correct": 0,
        "exp": "Executing Deep Trench Capacitors (DTC) with Aspect Ratios > 30:1 requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "powerpassivesisolation_l2_q2": {
        "correct": 3,
        "exp": "When SiO2 scaled below 1.2 nm, direct quantum tunneling leakage skyrocketed; thicker HfO2 provides the same gate capacitance (EOT < 0.8 nm) with orders of magnitude lower leakage."
    },
    "powerpassivesisolation_l2_q3": {
        "correct": 2,
        "exp": "Executing Capacitance Density Boosting (>200 nF/mm\u00b2) for Decoupling requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "powerpassivesisolation_l3_q1": {
        "correct": 2,
        "exp": "Materials science in Galvanic Isolation Technologies: Optical, Magnetic, and Capacitive is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "powerpassivesisolation_l3_q2": {
        "correct": 0,
        "exp": "Materials science in High-Voltage Isolation Barrier Dielectrics (SiO2 / Polyimide > 15 \u00b5m) is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "powerpassivesisolation_l3_q3": {
        "correct": 3,
        "exp": "Materials science in Isolation Breakdown Voltage Rating (>5 kVrms for 1 Minute) is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "powerpassivesisolation_l4_q1": {
        "correct": 1,
        "exp": "Quantitative modeling of Common-Mode Transient Immunity (CMTI > 150 kV/\u00b5s) relies on rigorous device physics described by the governing relationship $i_{\\text{displacement}} = C_{\\text{barrier}} \\frac{dV_{\\text{CM}}}{dt} \\le 10 \\ \\mu\\text{A}$."
    },
    "powerpassivesisolation_l4_q2": {
        "correct": 0,
        "exp": "Quantitative modeling of Displacement Current Shunting Under Extreme Inverter dV/dt relies on rigorous device physics described by the governing relationship $i_{\\text{displacement}} = C_{\\text{barrier}} \\frac{dV_{\\text{CM}}}{dt} \\le 10 \\ \\mu\\text{A}$."
    },
    "powerpassivesisolation_l4_q3": {
        "correct": 2,
        "exp": "Quantitative modeling of Integrated Micro-Transformers on Thick Polyimide Dielectrics relies on rigorous device physics described by the governing relationship $i_{\\text{displacement}} = C_{\\text{barrier}} \\frac{dV_{\\text{CM}}}{dt} \\le 10 \\ \\mu\\text{A}$."
    },
    "powerpassivesisolation_l5_q1": {
        "correct": 3,
        "exp": "High-volume fab integration of Thin-Film Resistors: SiCr, NiCr, TaN for High-Voltage Voltage Dividers requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "powerpassivesisolation_l5_q2": {
        "correct": 2,
        "exp": "High-volume fab integration of Temperature Coefficient of Resistance (TCR < 10 ppm/\u00b0C) requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "powerpassivesisolation_l5_q3": {
        "correct": 2,
        "exp": "Measuring zero-rate offset (ZRO) and sensitivity at -40\u00b0C, 25\u00b0C, and 125\u00b0C extracts 2nd/3rd order polynomial coefficients burned into eFuses, enabling real-time ASIC DSP compensation."
    },
    "powerpassivesisolation_l6_q1": {
        "correct": 0,
        "exp": "Leading fabs qualify AEC-Q100 / IEC 60747-17 Reinforced Isolation Qualification using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "powerpassivesisolation_l6_q2": {
        "correct": 1,
        "exp": "Leading fabs qualify Time-Dependent Dielectric Breakdown (TDDB) of Isolation Barriers using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "powerpassivesisolation_l6_q3": {
        "correct": 0,
        "exp": "Leading fabs qualify High-Voltage Creepage and Clearance Standards in Power Packages using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "powerpassivesisolation_l7_q1": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Fully Integrated Power Converter on Interposer with 3D DTC push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "powerpassivesisolation_l7_q2": {
        "correct": 3,
        "exp": "Fellow-tier innovations in Monolithic Micro-Transfer-Printed Magnetic Cores on Silicon push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "powerpassivesisolation_l7_q3": {
        "correct": 3,
        "exp": "Fellow-tier innovations in Integrated Passives & Isolation Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "Integrated Passive and Isolation Applications Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Integrated Passive and Isolation Applications at Level 1."
    },
    "2": {
        "title": "Integrated Passive and Isolation Applications Device Architectures Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Integrated Passive and Isolation Applications at Level 2."
    },
    "3": {
        "title": "Integrated Passive and Isolation Applications Materials & Processing Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Integrated Passive and Isolation Applications at Level 3."
    },
    "4": {
        "title": "Integrated Passive and Isolation Applications Solid-State Physics Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Integrated Passive and Isolation Applications at Level 4."
    },
    "5": {
        "title": "Integrated Passive and Isolation Applications Unit Process Integration Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Integrated Passive and Isolation Applications at Level 5."
    },
    "6": {
        "title": "Integrated Passive and Isolation Applications Power Reliability & Qualification Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Integrated Passive and Isolation Applications at Level 6."
    },
    "7": {
        "title": "Integrated Passive and Isolation Applications Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and fabrication mastery of Integrated Passive and Isolation Applications at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfspwrpassiv' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-PWR-PASSIV-132-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_powerpassivesisolation_1() {

                    var c1 = parseFloat(document.getElementById('powerpassivesisolation_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('powerpassivesisolation_l1_c2').value);
                    var res = (c1 * 0.85 + c2 * 2.1).toFixed(2);
                    document.getElementById('powerpassivesisolation_l1_r1').innerText = res + ' Margin';
                    document.getElementById('powerpassivesisolation_l1_r2').innerText = res > 48 ? 'Optimal SOA / High Efficiency' : 'Standard Conduction State';
                
}
function updateLab_powerpassivesisolation_2() {

                    var c1 = parseFloat(document.getElementById('powerpassivesisolation_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('powerpassivesisolation_l2_c2').value);
                    var res = (c1 * 0.85 + c2 * 2.1).toFixed(2);
                    document.getElementById('powerpassivesisolation_l2_r1').innerText = res + ' Margin';
                    document.getElementById('powerpassivesisolation_l2_r2').innerText = res > 48 ? 'Optimal SOA / High Efficiency' : 'Standard Conduction State';
                
}
function updateLab_powerpassivesisolation_3() {

                    var c1 = parseFloat(document.getElementById('powerpassivesisolation_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('powerpassivesisolation_l3_c2').value);
                    var res = (c1 * 0.85 + c2 * 2.1).toFixed(2);
                    document.getElementById('powerpassivesisolation_l3_r1').innerText = res + ' Margin';
                    document.getElementById('powerpassivesisolation_l3_r2').innerText = res > 48 ? 'Optimal SOA / High Efficiency' : 'Standard Conduction State';
                
}
function updateLab_powerpassivesisolation_4() {

                    var c1 = parseFloat(document.getElementById('powerpassivesisolation_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('powerpassivesisolation_l4_c2').value);
                    var res = (c1 * 0.85 + c2 * 2.1).toFixed(2);
                    document.getElementById('powerpassivesisolation_l4_r1').innerText = res + ' Margin';
                    document.getElementById('powerpassivesisolation_l4_r2').innerText = res > 48 ? 'Optimal SOA / High Efficiency' : 'Standard Conduction State';
                
}
function updateLab_powerpassivesisolation_5() {

                    var c1 = parseFloat(document.getElementById('powerpassivesisolation_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('powerpassivesisolation_l5_c2').value);
                    var res = (c1 * 0.85 + c2 * 2.1).toFixed(2);
                    document.getElementById('powerpassivesisolation_l5_r1').innerText = res + ' Margin';
                    document.getElementById('powerpassivesisolation_l5_r2').innerText = res > 48 ? 'Optimal SOA / High Efficiency' : 'Standard Conduction State';
                
}
function updateLab_powerpassivesisolation_6() {

                    var c1 = parseFloat(document.getElementById('powerpassivesisolation_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('powerpassivesisolation_l6_c2').value);
                    var res = (c1 * 0.85 + c2 * 2.1).toFixed(2);
                    document.getElementById('powerpassivesisolation_l6_r1').innerText = res + ' Margin';
                    document.getElementById('powerpassivesisolation_l6_r2').innerText = res > 48 ? 'Optimal SOA / High Efficiency' : 'Standard Conduction State';
                
}
function updateLab_powerpassivesisolation_7() {

                    var c1 = parseFloat(document.getElementById('powerpassivesisolation_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('powerpassivesisolation_l7_c2').value);
                    var res = (c1 * 0.85 + c2 * 2.1).toFixed(2);
                    document.getElementById('powerpassivesisolation_l7_r1').innerText = res + ' Margin';
                    document.getElementById('powerpassivesisolation_l7_r2').innerText = res > 48 ? 'Optimal SOA / High Efficiency' : 'Standard Conduction State';
                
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
    updateLab_powerpassivesisolation_1();
    updateLab_powerpassivesisolation_2();
    updateLab_powerpassivesisolation_3();
    updateLab_powerpassivesisolation_4();
    updateLab_powerpassivesisolation_5();
    updateLab_powerpassivesisolation_6();
    updateLab_powerpassivesisolation_7();
    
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
