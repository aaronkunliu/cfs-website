<?php
// CFS Automotive Metrology and Inspection
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Metrology and Inspection | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Metrology and Inspection: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass detailing CD-SEM 3σ < 0.3nm precision, OCD scatterometry RCWA, darkfield SP7 laser inspection, multi-beam voltage contrast, DBO overlay, and GDBN spatial filtering.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autometrology.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Metrology and Inspection | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass detailing CD-SEM 3σ < 0.3nm precision, OCD scatterometry RCWA, darkfield SP7 laser inspection, multi-beam voltage contrast, DBO overlay, and GDBN spatial filtering.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autometrology.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autometrology.php" style="color: #76b900; font-weight: 700;">Automotive Metrology and Inspection <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Metrology Masterclass
    </div>
    <h1>Automotive Metrology and Inspection</h1>
    <p>7-level masterclass detailing CD-SEM 3σ < 0.3nm precision, OCD scatterometry RCWA, darkfield SP7 laser inspection, multi-beam voltage contrast, DBO overlay, and GDBN spatial filtering.</p>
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
                <h3>Automotive Fab Metrology: In-Line CD-SEM, Ellipsometry, OCD</h3>
                <p>In-line CD-SEM, ellipsometry, and optical critical dimension metrology each measure a different aspect of a wafer's current state immediately after a process step completes, letting the fab verify that step produced an acceptable result before committing further processing time and material to that wafer.</p>
                <p>Deploying all three measurement techniques together rather than relying on just one gives the fab complementary coverage, since CD-SEM directly images feature geometry, ellipsometry measures film thickness through optical interference, and OCD infers 3D profile shape from light scattering, each catching problems the others might miss.</p>
                <ul>
                    <li>Distinct Measurement Dimensions: Each measuring a different aspect of a wafer's current state after a process step.</li><li>Pre-Further-Processing Verification: Verifying acceptable results before committing further processing time and material.</li><li>Complementary Technique Coverage: Deploying all three together for complementary coverage rather than relying on just one.</li><li>Different-Problem Detection: Catching problems the other techniques might miss through each one's distinct measurement approach.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Three distinct metrology techniques provide complementary wafer-state coverage}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Critical Dimension (CD) Accuracy & Precision (3σ &lt; 0.3 nm)</h3>
                <p>Critical dimension accuracy measures how close a measured feature size is to its true physical dimension, while precision measures how consistently the same measurement tool reproduces the same result when measuring the same feature repeatedly, with automotive requirements demanding both stay within 0.3 nanometers at three standard deviations.</p>
                <p>Achieving this tight combined accuracy-and-precision requirement means the metrology tool itself must be calibrated against a traceable reference standard while also demonstrating repeatable measurement performance, since a tool that's precise but inaccurate, or accurate but imprecise, both fail the combined requirement automotive CD control actually needs.</p>
                <ul>
                    <li>Accuracy-Precision Distinction: Distinguishing accuracy as closeness to true dimension from precision as measurement consistency.</li><li>Sub-0.3nm 3-Sigma Requirement: Demanding both accuracy and precision stay within 0.3 nanometers at three standard deviations.</li><li>Traceable Calibration Requirement: Requiring calibration against a traceable reference standard for accuracy.</li><li>Dual-Failure-Mode Awareness: Recognizing precise-but-inaccurate or accurate-but-imprecise tools both fail the combined requirement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Automotive CD control requires both accuracy and precision below 0.3nm}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Within-Wafer and Wafer-to-Wafer Statistical Tolerances</h3>
                <p>Within-wafer statistical tolerance verifies that CD measurements taken at different locations on the same wafer remain consistent across that wafer's entire surface, while wafer-to-wafer tolerance verifies the same consistency across every wafer in a production lot rather than just within one.</p>
                <p>Both tolerance types matter for different reasons: within-wafer variation reveals a systematic process non-uniformity across the wafer's spatial extent, while wafer-to-wafer variation reveals drift accumulating over time across a production run, and distinguishing between these two variation sources points toward different root causes and corrective actions.</p>
                <ul>
                    <li>Within-Wafer Spatial Consistency: Verifying CD consistency across one wafer's entire surface at different locations.</li><li>Wafer-to-Wafer Lot Consistency: Verifying the same consistency across every wafer in a production lot.</li><li>Spatial-Non-Uniformity Signal: Revealing systematic process non-uniformity across the wafer's spatial extent.</li><li>Time-Drift Signal: Revealing drift accumulating over time across a production run through wafer-to-wafer variation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Within-wafer and wafer-to-wafer variation point to different root causes}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Metrology and Inspection Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive metrology and inspection.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>CD-SEM Beam Voltage (kV)</span><span class="ctrl-val" id="autometrology_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autometrology_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autometrology_l1_c1_val').innerText = this.value + ' %'; updateLab_autometrology_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autometrology_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autometrology_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autometrology_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autometrology_1();">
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
                <div class="ro-label">Measurement 3σ Precision (nm)</div>
                <div class="ro-val" id="autometrology_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autometrology_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autometrology_l1_q1">
            <div class="quiz-q-text">In Automotive Metrology and Inspection, what is the primary physical objective of Automotive Fab Metrology: In-Line CD-SEM, Ellipsometry, OCD?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l1_q1', 0)">A) Assuming Foundational Principles & Automotive Silicon Intuition behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l1_q1', 1)">B) Foundational Principles & Automotive Silicon Intuition exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l1_q1', 2)">C) Treating Foundational Principles & Automotive Silicon Intuition as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Foundational Principles & Automotive Silicon Intuition without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autometrology_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs Critical Dimension (CD) Accuracy & Precision (3σ &lt; 0.3 nm)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l1_q2', 0)">A) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l1_q2', 1)">B) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l1_q2', 2)">C) Treating the formula's units as a formality that doesn't need dimensional verification.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l1_q2', 3)">D) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autometrology_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Within-Wafer and Wafer-to-Wafer Statistical Tolerances essential to establishing baseline wafer functionality in Automotive Metrology and Inspection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l1_q3', 0)">A) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l1_q3', 1)">B) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l1_q3', 2)">C) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Metrology and Inspection Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Metrology and Inspection at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomet941_name" placeholder="Enter your full name">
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
                <h3>Optical Critical Dimension (Scatterometry / OCD)</h3>
                <p>Optical critical dimension metrology, also called scatterometry, illuminates a periodic pattern with light and measures how that pattern scatters the light at various angles, then infers the feature's actual geometric dimensions from the specific scattering signature those dimensions produce.</p>
                <p>This indirect, model-based measurement approach offers a key advantage over direct imaging techniques: scatterometry can measure feature dimensions non-destructively and far faster than techniques that require physically cross-sectioning the wafer, making it suitable for high-volume in-line production monitoring.</p>
                <ul>
                    <li>Light-Scattering Illumination: Illuminating a periodic pattern with light and measuring the resulting scattering signature.</li><li>Model-Based Dimension Inference: Inferring actual geometric dimensions from the specific scattering signature produced.</li><li>Non-Destructive Speed Advantage: Measuring non-destructively and far faster than physical cross-sectioning techniques.</li><li>High-Volume Suitability: Making this approach suitable for high-volume in-line production monitoring.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Scatterometry infers dimensions from scattering, avoiding destructive sectioning}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Rigorous Coupled-Wave Analysis (RCWA) Modeling</h3>
                <p>Rigorous coupled-wave analysis models exactly how light interacts electromagnetically with a periodic nanostructure, solving Maxwell's equations for the specific geometry being measured to predict what scattering pattern that geometry should theoretically produce.</p>
                <p>Scatterometry measurement works by comparing an actual measured scattering pattern against a large library of RCWA-predicted patterns for many candidate geometries, selecting whichever candidate geometry's predicted pattern best matches what was actually measured as the inferred real feature dimension.</p>
                <ul>
                    <li>Electromagnetic Interaction Modeling: Modeling exactly how light interacts electromagnetically with a periodic nanostructure.</li><li>Maxwell's Equations Solution: Solving Maxwell's equations for the specific geometry being measured.</li><li>Predicted-Pattern Library Generation: Generating a library of predicted scattering patterns for many candidate geometries.</li><li>Best-Match Geometry Selection: Selecting whichever candidate geometry's pattern best matches the actual measurement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{RCWA solves Maxwell\'s equations to build the library scatterometry matches against}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>3D Profile Reconstruction (Height, Taper Angle, SWS)</h3>
                <p>3D profile reconstruction extracts not just a single critical dimension measurement but the feature's full three-dimensional shape, including sidewall height, taper angle, and sidewall surface roughness, from the same scatterometry measurement data RCWA modeling analyzes.</p>
                <p>Reconstructing this fuller geometric picture matters because a feature's electrical and mechanical performance often depends on more than just its nominal width, since a feature with the correct top width but an unacceptable sidewall taper angle can still fail downstream requirements that single-dimension CD measurement alone would never reveal.</p>
                <ul>
                    <li>Full 3D Shape Extraction: Extracting the feature's full three-dimensional shape beyond a single dimension measurement.</li><li>Multiple Geometric Parameters: Including sidewall height, taper angle, and sidewall surface roughness in the reconstruction.</li><li>Beyond-Nominal-Width Performance Dependency: Depending electrical/mechanical performance on more than just nominal width.</li><li>Single-Dimension Blind Spot: Catching sidewall taper failures single-dimension CD measurement alone would never reveal.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{3D reconstruction catches sidewall issues single-dimension CD would miss}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Metrology and Inspection Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive metrology and inspection.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>RCWA Diffraction Orders</span><span class="ctrl-val" id="autometrology_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autometrology_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autometrology_l2_c1_val').innerText = this.value + ' %'; updateLab_autometrology_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autometrology_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autometrology_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autometrology_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autometrology_2();">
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
                <div class="ro-label">OCD Goodness of Fit χ²</div>
                <div class="ro-val" id="autometrology_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autometrology_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autometrology_l2_q1">
            <div class="quiz-q-text">During unit process sequencing in Automotive Metrology and Inspection, which parameter window is critical when executing Optical Critical Dimension (Scatterometry / OCD)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l2_q1', 0)">A) Getting Automotive Functional Systems & Transducer Blocks right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l2_q1', 1)">B) Deferring Automotive Functional Systems & Transducer Blocks validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l2_q1', 2)">C) Assuming Automotive Functional Systems & Transducer Blocks integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l2_q1', 3)">D) Skipping cross-functional review of Automotive Functional Systems & Transducer Blocks since one engineer is already confident in the result.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autometrology_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Rigorous Coupled-Wave Analysis (RCWA) Modeling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l2_q2', 0)">A) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l2_q2', 1)">B) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l2_q2', 2)">C) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l2_q2', 3)">D) Assuming the formula applies outside the range it was actually derived or validated for.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autometrology_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during 3D Profile Reconstruction (Height, Taper Angle, SWS) to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l2_q3', 0)">A) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l2_q3', 1)">B) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l2_q3', 2)">C) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Metrology and Inspection Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Metrology and Inspection at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomet942_name" placeholder="Enter your full name">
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
                <h3>Brightfield vs Darkfield Wafer Defect Inspection</h3>
                <p>Brightfield wafer defect inspection illuminates the wafer directly and captures light reflecting straight back from the surface, making flat, reflective regions appear bright while a surface defect disrupting that reflection appears as a dark anomaly against the bright background.</p>
                <p>Darkfield inspection instead captures only light scattered at an angle away from the direct reflection path, making the normally-flat surface appear dark while a defect, which scatters light in directions a flat surface wouldn't, appears as a bright anomaly against that dark background, a complementary contrast mechanism better suited to detecting certain defect types brightfield would miss.</p>
                <ul>
                    <li>Direct-Reflection Brightfield Imaging: Capturing light reflecting straight back from the surface for brightfield inspection.</li><li>Dark-Anomaly-on-Bright Detection: Making a defect appear as a dark anomaly against the bright background in brightfield.</li><li>Scattered-Light Darkfield Imaging: Capturing only light scattered at an angle away from direct reflection for darkfield.</li><li>Bright-Anomaly-on-Dark Detection: Making a defect appear as a bright anomaly against the dark background in darkfield.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Brightfield and darkfield use opposite contrast mechanisms for different defects}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Laser Scattering (SP5/SP7) for Particle Detection Down to 15 nm</h3>
                <p>Laser scattering inspection systems detect particles on a wafer surface down to 15 nanometers in size by scanning a focused laser beam across the surface and detecting the characteristic scattered light signature even a particle this small produces when the laser beam passes over it.</p>
                <p>Achieving this extreme size sensitivity requires the laser source, optical collection system, and signal processing all operating at the practical limit of what optical scattering detection can resolve, since a particle at 15 nanometers scatters an extremely weak signal that must be distinguished reliably from the system's own background noise floor.</p>
                <ul>
                    <li>Down-to-15nm Detection: Detecting particles on the wafer surface down to 15 nanometers in size.</li><li>Focused-Beam Scanning Mechanism: Scanning a focused laser beam across the surface to detect characteristic scattered signatures.</li><li>Practical-Limit System Operation: Requiring laser source, optics, and signal processing operating at the practical resolution limit.</li><li>Weak-Signal-vs-Noise Challenge: Distinguishing an extremely weak scattered signal reliably from the system's background noise floor.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{15nm particle detection operates at the practical limit of scattering sensitivity}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Killer Defect Identification vs Nuisance Noise Filtering</h3>
                <p>Killer defect identification distinguishes a defect genuinely likely to cause a device failure from the much larger population of harmless, cosmetic surface anomalies a wafer inspection scan inevitably detects, since treating every detected anomaly as equally concerning would overwhelm engineering resources with false alarms.</p>
                <p>Nuisance noise filtering automates this distinction by applying learned classification criteria, such as defect size, shape, and location relative to active circuit features, to separate genuine killer defects requiring investigation from the much larger volume of nuisance detections that can be safely disregarded.</p>
                <ul>
                    <li>Genuine-Failure-Risk Distinction: Distinguishing defects genuinely likely to cause device failure from harmless cosmetic anomalies.</li><li>False-Alarm Overload Prevention: Preventing resource-overwhelming false alarms from treating every detected anomaly equally.</li><li>Learned Classification Criteria: Applying learned criteria like size, shape, and location to separate killer from nuisance defects.</li><li>Volume-Reduction Automation: Automating the distinction to disregard safely the much larger volume of nuisance detections.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Nuisance filtering separates genuine killer defects from harmless anomalies}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Metrology and Inspection Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive metrology and inspection.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Inspection Laser Power (W)</span><span class="ctrl-val" id="autometrology_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autometrology_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autometrology_l3_c1_val').innerText = this.value + ' %'; updateLab_autometrology_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autometrology_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autometrology_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autometrology_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autometrology_3();">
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
                <div class="ro-label">Min Resolvable Particle (nm)</div>
                <div class="ro-val" id="autometrology_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autometrology_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autometrology_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence Brightfield vs Darkfield Wafer Defect Inspection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l3_q1', 0)">A) Qualifying Materials Science, Wide-Bandgap & High-Reliability Integration only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l3_q1', 1)">B) Treating a marginal pass on Materials Science, Wide-Bandgap & High-Reliability Integration as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l3_q1', 2)">C) Assuming Materials Science, Wide-Bandgap & High-Reliability Integration constraints scale linearly outside the range they were actually characterized in.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l3_q1', 3)">D) Materials Science, Wide-Bandgap & High-Reliability Integration succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autometrology_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Laser Scattering (SP5/SP7) for Particle Detection Down to 15 nm?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l3_q2', 0)">A) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l3_q2', 1)">B) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l3_q2', 2)">C) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autometrology_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during Killer Defect Identification vs Nuisance Noise Filtering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l3_q3', 0)">A) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l3_q3', 1)">B) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l3_q3', 2)">C) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l3_q3', 3)">D) Assuming the process window is symmetric without measuring both extremes.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Metrology and Inspection Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Metrology and Inspection at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomet943_name" placeholder="Enter your full name">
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
                <h3>Voltage Contrast (VC) Defect Inspection with High-Speed E-Beam</h3>
                <p>Voltage contrast inspection uses a high-speed electron beam to probe electrical continuity across a wafer's structures, since a conductive structure properly connected to the substrate charges and discharges differently under electron beam exposure than an electrically-floating or improperly-connected structure does.</p>
                <p>This electrical contrast mechanism lets voltage contrast inspection detect electrical defects, like an open contact or short circuit, that are invisible to purely optical or physical-shape-based inspection methods, since the defect this technique catches may show no visible physical anomaly at all despite being electrically broken.</p>
                <ul>
                    <li>High-Speed E-Beam Probing: Using a high-speed electron beam to probe electrical continuity across wafer structures.</li><li>Charge-Discharge Contrast Mechanism: Charging and discharging differently under electron beam exposure based on connection state.</li><li>Electrical-Defect-Specific Detection: Detecting electrical defects invisible to purely optical or shape-based inspection methods.</li><li>Physically-Invisible Defect Catch: Catching defects that show no visible physical anomaly despite being electrically broken.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Voltage contrast catches electrically-broken defects invisible optically}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Contact Open and Gate Leakage Fault Localization</h3>
                <p>Contact open faults occur when an intended electrical connection fails to actually form, while gate leakage faults occur when current flows where the gate dielectric should be blocking it, and fault localization pinpoints exactly where on the wafer each specific type of electrical defect occurred.</p>
                <p>Voltage contrast imaging's distinctive charging signature for each fault type lets an inspection system not just detect that a fault exists somewhere, but localize precisely which specific structure on the wafer is responsible, information that's essential for root-cause process troubleshooting rather than just overall yield reporting.</p>
                <ul>
                    <li>Two Distinct Electrical Fault Types: Distinguishing contact open faults from gate leakage faults as two distinct fault types.</li><li>Precise Wafer-Location Pinpointing: Pinpointing exactly where on the wafer each specific defect type occurred.</li><li>Distinctive Charging Signatures: Using distinctive voltage contrast charging signatures specific to each fault type.</li><li>Root-Cause Troubleshooting Enablement: Enabling root-cause process troubleshooting rather than just overall yield reporting.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fault-type-specific charging signatures enable root-cause localization}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Massively Parallel E-Beam Inspection (MBI &gt; 100 Beams)</h3>
                <p>Massively parallel e-beam inspection deploys more than 100 individual electron beams scanning the wafer simultaneously rather than relying on a single scanning beam, directly multiplying inspection throughput by roughly the number of parallel beams deployed.</p>
                <p>This parallelization specifically addresses the inherent throughput limitation a single-beam voltage contrast system faces, since the electron beam scan speed that preserves adequate defect detection sensitivity is fundamentally limited, making beam-count multiplication the practical path to covering more wafer area per unit time without sacrificing per-beam sensitivity.</p>
                <ul>
                    <li>Over-100-Beam Simultaneous Scanning: Deploying more than 100 individual electron beams scanning simultaneously.</li><li>Throughput Multiplication: Directly multiplying inspection throughput by roughly the number of parallel beams deployed.</li><li>Single-Beam Limitation Address: Addressing the inherent throughput limitation a single-beam system faces.</li><li>Sensitivity-Preserving Scaling: Covering more wafer area per unit time without sacrificing per-beam detection sensitivity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Beam-count multiplication scales throughput without sacrificing sensitivity}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Metrology and Inspection Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive metrology and inspection.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>E-Beam Multi-Beam Count</span><span class="ctrl-val" id="autometrology_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autometrology_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autometrology_l4_c1_val').innerText = this.value + ' %'; updateLab_autometrology_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autometrology_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autometrology_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autometrology_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autometrology_4();">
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
                <div class="ro-label">Inspection Throughput (Wafers/Hr)</div>
                <div class="ro-val" id="autometrology_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autometrology_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autometrology_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Voltage Contrast (VC) Defect Inspection with High-Speed E-Beam, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l4_q1', 0)">A) Setting design margin for Solid-State Device Physics & Harsh-Environment Transport from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l4_q1', 1)">B) Assuming the physical limit governing Solid-State Device Physics & Harsh-Environment Transport never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l4_q1', 2)">C) The core engineering purpose of Solid-State Device Physics & Harsh-Environment Transport is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l4_q1', 3)">D) Treating Solid-State Device Physics & Harsh-Environment Transport margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autometrology_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Contact Open and Gate Leakage Fault Localization, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l4_q2', 0)">A) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l4_q2', 1)">B) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l4_q2', 2)">C) Skipping the verification step because the formula 'looks right' dimensionally.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l4_q2', 3)">D) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autometrology_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Massively Parallel E-Beam Inspection (MBI &gt; 100 Beams), which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l4_q3', 0)">A) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l4_q3', 1)">B) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l4_q3', 2)">C) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l4_q3', 3)">D) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Metrology and Inspection Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Metrology and Inspection at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomet944_name" placeholder="Enter your full name">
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
                <h3>Overlay Metrology: Optical Target (AIM / DBO) Alignment</h3>
                <p>Overlay metrology measures how precisely a new lithography layer aligns to the layer beneath it, with optical targets like advanced imaging metrology or diffraction-based overlay targets specifically designed into the wafer layout at dedicated measurement locations to make this alignment measurable.</p>
                <p>These dedicated overlay targets must be designed carefully to be representative of the actual device pattern's alignment behavior, since a target design that doesn't accurately reflect how the real device features align could report an overlay measurement that looks acceptable while the actual device pattern alignment is not.</p>
                <ul>
                    <li>Layer-to-Layer Alignment Measurement: Measuring how precisely a new lithography layer aligns to the layer beneath it.</li><li>Dedicated Target Design: Using optical targets like AIM or DBO designed into the layout at dedicated measurement locations.</li><li>Representativeness Requirement: Requiring target design be representative of the actual device pattern's alignment behavior.</li><li>Misleading-Measurement Risk: Risking a target reporting acceptable overlay while actual device alignment is not acceptable.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Overlay targets must be representative to avoid misleading measurements}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Diffraction-Based Overlay (DBO) vs Image-Based Overlay (IBO)</h3>
                <p>Diffraction-based overlay measures alignment through the same light-scattering principle scatterometry uses, inferring layer-to-layer offset from how a specially-designed grating structure's diffraction pattern shifts with misalignment, while image-based overlay instead captures a direct optical image of alignment marks and measures their offset geometrically.</p>
                <p>Each approach carries different sensitivity to process variation: DBO's scattering-based measurement is generally less sensitive to certain optical aberrations that can distort an IBO image, while IBO's direct imaging approach can be more intuitive to interpret and troubleshoot when overlay results look anomalous.</p>
                <ul>
                    <li>Diffraction-Pattern-Shift Measurement: Inferring offset from how a grating's diffraction pattern shifts with misalignment via DBO.</li><li>Direct-Image-Offset Measurement: Capturing a direct optical image and measuring mark offset geometrically via IBO.</li><li>Differing Aberration Sensitivity: Showing DBO as generally less sensitive to optical aberrations that can distort IBO images.</li><li>Interpretability Tradeoff: Offering IBO's direct imaging as more intuitive to interpret when overlay results look anomalous.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{DBO and IBO trade aberration sensitivity against interpretability}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Sub-1nm Overlay Error Budget Allocation</h3>
                <p>Achieving sub-1nm overlay error budget requires decomposing the total allowable overlay error into contributions from every individual source, lithography tool stage positioning, wafer chuck distortion, and overlay metrology measurement uncertainty itself, since each source's individual contribution must be controlled tightly enough that their combined total still stays under the 1nm target.</p>
                <p>This error budget allocation process specifically recognizes that the overlay metrology tool's own measurement uncertainty consumes part of the total error budget, meaning the metrology tool itself must be precise enough that its own contribution doesn't consume so much of the budget that insufficient margin remains for the actual lithography alignment error being measured.</p>
                <ul>
                    <li>Full Source Decomposition: Decomposing total allowable overlay error into contributions from every individual source.</li><li>Multiple Contributing Sources: Including stage positioning, chuck distortion, and metrology measurement uncertainty as sources.</li><li>Combined-Total Constraint: Requiring each source controlled tightly enough that the combined total stays under 1nm.</li><li>Metrology Self-Consumption Awareness: Recognizing the metrology tool's own uncertainty consumes part of the total error budget.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sub-1nm budget allocation must account for metrology\'s own measurement uncertainty}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Metrology and Inspection Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive metrology and inspection.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>DBO Target Pitch (nm)</span><span class="ctrl-val" id="autometrology_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autometrology_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autometrology_l5_c1_val').innerText = this.value + ' %'; updateLab_autometrology_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autometrology_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autometrology_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autometrology_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autometrology_5();">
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
                <div class="ro-label">Overlay Error Residual (nm)</div>
                <div class="ro-val" id="autometrology_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autometrology_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autometrology_l5_q1">
            <div class="quiz-q-text">At advanced technology nodes, what nanoscale defect mechanism or profile distortion primarily challenges Overlay Metrology: Optical Target (AIM / DBO) Alignment?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l5_q1', 0)">A) Characterizing Unit Process Integration & Zero-Defect Manufacturing interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l5_q1', 1)">B) Assuming Unit Process Integration & Zero-Defect Manufacturing integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l5_q1', 2)">C) Validating Unit Process Integration & Zero-Defect Manufacturing interfaces against a different process revision than what ships to production.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l5_q1', 3)">D) Unit Process Integration & Zero-Defect Manufacturing integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autometrology_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Diffraction-Based Overlay (DBO) vs Image-Based Overlay (IBO)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l5_q2', 1)">B) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l5_q2', 2)">C) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autometrology_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Sub-1nm Overlay Error Budget Allocation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l5_q3', 0)">A) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l5_q3', 1)">B) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l5_q3', 2)">C) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Metrology and Inspection Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Metrology and Inspection at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomet945_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Zero-Defect Part Average Testing (PAT) Rules</h3>
                <p>AEC-Q100 zero-defect part average testing rules reject any individual device whose measured parameter deviates statistically from its production lot's own average, catching a device that technically passes an absolute specification but still stands out as electrically anomalous relative to its peers.</p>
                <p>Applying these PAT rules at automotive zero-defect volume requires the underlying metrology measurements feeding into the statistical analysis to themselves be precise and repeatable enough that the lot-average comparison reflects genuine device-to-device variation rather than measurement noise masquerading as a real statistical outlier.</p>
                <ul>
                    <li>Statistical Lot-Relative Rejection: Rejecting devices whose measured parameter deviates statistically from lot average.</li><li>Absolute-Pass-Yet-Anomalous Catch: Catching devices passing absolute spec but still anomalous relative to peers.</li><li>Metrology Precision Dependency: Requiring underlying measurements be precise enough for genuine lot-average comparison.</li><li>Noise-vs-Genuine-Outlier Distinction: Distinguishing genuine device variation from measurement noise masquerading as an outlier.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{PAT statistical validity depends on sufficiently precise underlying metrology}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Spatial Defect Clustering & Good-Die-in-Bad-Neighborhood (GDBN)</h3>
                <p>Spatial defect clustering analyzes where on a wafer defects tend to concentrate, since defects rarely distribute randomly and uniformly but instead often cluster in specific regions correlated with a particular equipment issue or process excursion affecting that specific wafer area.</p>
                <p>Good-die-in-bad-neighborhood screening flags a die that individually tests electrically acceptable but sits physically surrounded by a cluster of defective neighboring die, catching a latent risk that the clustering pattern itself reveals even when the specific flagged die's own direct electrical test result looks perfectly fine.</p>
                <ul>
                    <li>Non-Random Spatial Concentration: Analyzing where defects concentrate rather than distributing randomly and uniformly.</li><li>Equipment-Correlated Clustering: Correlating clustering with a particular equipment issue or process excursion affecting that area.</li><li>Individually-Passing Die Flagging: Flagging a die that individually tests electrically acceptable despite its surroundings.</li><li>Latent-Risk Pattern Detection: Catching a latent risk the clustering pattern reveals despite a perfectly fine direct test result.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{GDBN flags latent risk from clustering even when direct test passes}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Total Contamination TXRF (&lt;10⁸ atoms/cm²) Metrology</h3>
                <p>Total contamination TXRF metrology detects trace metallic contamination on a wafer surface at concentrations below 10⁸ atoms per square centimeter, a level of sensitivity far beyond what any optical or electron-beam inspection technique covered elsewhere on this page could achieve.</p>
                <p>Operating at this extreme sensitivity matters specifically because even contamination below the threshold a visible-defect inspection would ever flag can still diffuse into active device regions during subsequent thermal processing and degrade long-term reliability in a way that only becomes apparent much later in the device's service life.</p>
                <ul>
                    <li>Sub-10⁸-atoms/cm² Detection: Detecting trace metallic contamination below this extreme concentration threshold.</li><li>Beyond-Optical/E-Beam Sensitivity: Exceeding the sensitivity any optical or electron-beam technique covered elsewhere could achieve.</li><li>Below-Visible-Threshold Risk: Mattering even for contamination below what visible-defect inspection would ever flag.</li><li>Delayed Reliability Impact: Diffusing into active regions during later processing and degrading reliability much later in service life.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TXRF catches contamination below visible-defect thresholds that still harms reliability}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Metrology and Inspection Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive metrology and inspection.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Defect Cluster Sensitivity</span><span class="ctrl-val" id="autometrology_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autometrology_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autometrology_l6_c1_val').innerText = this.value + ' %'; updateLab_autometrology_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autometrology_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autometrology_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autometrology_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autometrology_6();">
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
                <div class="ro-label">GDBN Inked Die Rate (%)</div>
                <div class="ro-val" id="autometrology_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autometrology_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autometrology_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify AEC-Q100 Zero-Defect Part Average Testing (PAT) Rules?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l6_q1', 0)">A) Mastering AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l6_q1', 1)">B) Relying exclusively on post-failure analysis of AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l6_q1', 2)">C) Assuming AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability's qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l6_q1', 3)">D) Treating edge-of-envelope behavior in AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autometrology_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in Spatial Defect Clustering & Good-Die-in-Bad-Neighborhood (GDBN)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l6_q2', 0)">A) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l6_q2', 1)">B) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l6_q2', 2)">C) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autometrology_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Total Contamination TXRF (&lt;10⁸ atoms/cm²) Metrology?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l6_q3', 1)">B) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l6_q3', 2)">C) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Metrology and Inspection AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Metrology and Inspection at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomet946_name" placeholder="Enter your full name">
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
                <h3>Atomic Force Microscopy (AFM) 3D Nanotopography</h3>
                <p>Atomic force microscopy generates true three-dimensional nanotopography maps by physically scanning a sharp tip across the wafer surface and tracking the tip's vertical deflection, providing a direct physical measurement rather than the model-based or optical inference other techniques covered on this page rely on.</p>
                <p>This direct physical measurement capability makes AFM particularly valuable for validating and calibrating the faster, indirect techniques like scatterometry covered earlier, since AFM's ground-truth topography measurement can confirm whether a model-based measurement's inferred geometry actually matches physical reality.</p>
                <ul>
                    <li>Physical Tip-Scanning Measurement: Generating true 3D nanotopography by physically scanning a sharp tip across the surface.</li><li>Direct vs. Model-Based Distinction: Providing direct physical measurement rather than model-based or optical inference.</li><li>Vertical Deflection Tracking: Tracking the tip's vertical deflection to build the topography map.</li><li>Validation Role for Faster Techniques: Validating and calibrating faster, indirect techniques like scatterometry against ground truth.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{AFM\'s direct physical measurement validates model-based techniques like scatterometry}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Automated Defect Review (ADR) Using Deep Learning Classifiers</h3>
                <p>Automated defect review using deep learning classifiers trains a neural network model on a large library of previously-classified defect images, letting the trained model automatically categorize newly-detected defects by type without requiring a human reviewer to manually classify each one individually.</p>
                <p>Deploying this deep learning classification at production volume dramatically reduces the manual review burden that would otherwise bottleneck the earlier inspection techniques covered on this page, since a high-throughput inspection system generating thousands of defect images per wafer would overwhelm purely manual review capacity.</p>
                <ul>
                    <li>Trained Classification Model: Training a neural network on a large library of previously-classified defect images.</li><li>Automatic Categorization: Letting the trained model automatically categorize newly-detected defects without manual classification.</li><li>Manual-Review-Burden Reduction: Dramatically reducing the manual review burden at production volume.</li><li>Throughput-Bottleneck Prevention: Preventing manual review from bottlenecking high-throughput inspection generating thousands of images.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Deep learning classification prevents manual review from bottlenecking inspection}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Metrology Distinguished Fellow Honors</h3>
                <p>Distinguished Fellow recognition in automotive metrology is reserved for engineers who have advanced CD measurement, defect inspection, overlay metrology, and automated classification technology across multiple automotive production generations.</p>
                <p>Fellows at this level typically define the metrology and inspection roadmap used to qualify new automotive measurement architectures, from scatterometry through deep-learning-based defect review, for a decade or more.</p>
                <ul>
                    <li>Fellow-Level Recognition: Honoring sustained innovation across CD measurement spanning multiple generations.</li><li>Roadmap Ownership: Defining the metrology and inspection roadmap for future measurement architectures.</li><li>Cross-Program Mentorship: Training the next generation of automotive metrology engineers.</li><li>Capstone Synthesis: Integrating CD measurement, defect inspection, overlay metrology, and automated classification into one discipline.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Criteria: } \textstyle\sum(\text{Innovations}) \ge \text{Threshold}, \quad \text{Mentees} \ge N_{\min}$$
            </div>
        </div>
    </div><!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Metrology and Inspection Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive metrology and inspection.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Neural Classifier Layers</span><span class="ctrl-val" id="autometrology_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autometrology_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autometrology_l7_c1_val').innerText = this.value + ' %'; updateLab_autometrology_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autometrology_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autometrology_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autometrology_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autometrology_7();">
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
                <div class="ro-label">Defect Classification Accuracy (%)</div>
                <div class="ro-val" id="autometrology_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autometrology_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autometrology_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Atomic Force Microscopy (AFM) 3D Nanotopography?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l7_q1', 0)">A) Assuming the current spec for Autonomous Vehicles, Megawatt Powertrains & Fellow Honors will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l7_q1', 1)">B) Treating Autonomous Vehicles, Megawatt Powertrains & Fellow Honors as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l7_q1', 2)">C) At the frontier of Autonomous Vehicles, Megawatt Powertrains & Fellow Honors, the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l7_q1', 3)">D) Deferring next-generation Autonomous Vehicles, Megawatt Powertrains & Fellow Honors roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autometrology_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Automated Defect Review (ADR) Using Deep Learning Classifiers beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l7_q2', 1)">B) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l7_q2', 2)">C) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autometrology_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize Automotive Metrology Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autometrology_l7_q3', 0)">A) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l7_q3', 1)">B) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l7_q3', 2)">C) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>                <button class="quiz-option" onclick="checkQuiz('autometrology_l7_q3', 3)">D) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>
            </div>
            <div class="quiz-explanation" id="exp-autometrology_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Metrology and Inspection Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Metrology and Inspection at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomet947_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive Metrology & Inspection</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-MET-949-L1-00000000-VERIFIED</div>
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
    "autometrology_l1_q1": {
        "correct": 1,
        "exp": "Automotive Fab Metrology: In-Line CD-SEM, Ellipsometry, OCD is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Metrology and Inspection."
    },
    "autometrology_l1_q2": {
        "correct": 3,
        "exp": "Critical Dimension (CD) Accuracy & Precision (3\u03c3 < 0.3 nm) is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Metrology and Inspection."
    },
    "autometrology_l1_q3": {
        "correct": 1,
        "exp": "Within-Wafer and Wafer-to-Wafer Statistical Tolerances is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive Metrology and Inspection."
    },
    "autometrology_l2_q1": {
        "correct": 0,
        "exp": "Executing Optical Critical Dimension (Scatterometry / OCD) requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autometrology_l2_q2": {
        "correct": 2,
        "exp": "Executing Rigorous Coupled-Wave Analysis (RCWA) Modeling requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autometrology_l2_q3": {
        "correct": 1,
        "exp": "Executing 3D Profile Reconstruction (Height, Taper Angle, SWS) requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "autometrology_l3_q1": {
        "correct": 3,
        "exp": "Materials science in Brightfield vs Darkfield Wafer Defect Inspection is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autometrology_l3_q2": {
        "correct": 0,
        "exp": "Materials science in Laser Scattering (SP5/SP7) for Particle Detection Down to 15 nm is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autometrology_l3_q3": {
        "correct": 2,
        "exp": "Materials science in Killer Defect Identification vs Nuisance Noise Filtering is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "autometrology_l4_q1": {
        "correct": 2,
        "exp": "Quantitative modeling of Voltage Contrast (VC) Defect Inspection with High-Speed E-Beam relies on rigorous device physics described by the governing relationship $\\text{Throughput } \\text{TP} \\propto N_{\\text{beams}} \\times \\frac{I_{\\text{beam}}}{q \\cdot \\text{Pixels}}$."
    },
    "autometrology_l4_q2": {
        "correct": 3,
        "exp": "Quantitative modeling of Contact Open and Gate Leakage Fault Localization relies on rigorous device physics described by the governing relationship $\\text{Throughput } \\text{TP} \\propto N_{\\text{beams}} \\times \\frac{I_{\\text{beam}}}{q \\cdot \\text{Pixels}}$."
    },
    "autometrology_l4_q3": {
        "correct": 3,
        "exp": "Quantitative modeling of Massively Parallel E-Beam Inspection (MBI > 100 Beams) relies on rigorous device physics described by the governing relationship $\\text{Throughput } \\text{TP} \\propto N_{\\text{beams}} \\times \\frac{I_{\\text{beam}}}{q \\cdot \\text{Pixels}}$."
    },
    "autometrology_l5_q1": {
        "correct": 3,
        "exp": "High-volume fab integration of Overlay Metrology: Optical Target (AIM / DBO) Alignment requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autometrology_l5_q2": {
        "correct": 1,
        "exp": "High-volume fab integration of Diffraction-Based Overlay (DBO) vs Image-Based Overlay (IBO) requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autometrology_l5_q3": {
        "correct": 1,
        "exp": "High-volume fab integration of Sub-1nm Overlay Error Budget Allocation requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "autometrology_l6_q1": {
        "correct": 0,
        "exp": "Leading fabs qualify AEC-Q100 Zero-Defect Part Average Testing (PAT) Rules using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autometrology_l6_q2": {
        "correct": 1,
        "exp": "Leading fabs qualify Spatial Defect Clustering & Good-Die-in-Bad-Neighborhood (GDBN) using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autometrology_l6_q3": {
        "correct": 2,
        "exp": "Leading fabs qualify Total Contamination TXRF (<10\u2078 atoms/cm\u00b2) Metrology using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "autometrology_l7_q1": {
        "correct": 2,
        "exp": "Fellow-tier innovations in Atomic Force Microscopy (AFM) 3D Nanotopography push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autometrology_l7_q2": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Automated Defect Review (ADR) Using Deep Learning Classifiers push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "autometrology_l7_q3": {
        "correct": 3,
        "exp": "Fellow-tier innovations in Automotive Metrology Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "Automotive Metrology and Inspection Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Metrology and Inspection at Level 1."
    },
    "2": {
        "title": "Automotive Metrology and Inspection Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Metrology and Inspection at Level 2."
    },
    "3": {
        "title": "Automotive Metrology and Inspection Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Metrology and Inspection at Level 3."
    },
    "4": {
        "title": "Automotive Metrology and Inspection Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Metrology and Inspection at Level 4."
    },
    "5": {
        "title": "Automotive Metrology and Inspection Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Metrology and Inspection at Level 5."
    },
    "6": {
        "title": "Automotive Metrology and Inspection AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Metrology and Inspection at Level 6."
    },
    "7": {
        "title": "Automotive Metrology and Inspection Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Metrology and Inspection at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautomet94' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-MET-949-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autometrology_1() {

                    var c1 = parseFloat(document.getElementById('autometrology_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autometrology_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autometrology_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autometrology_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autometrology_2() {

                    var c1 = parseFloat(document.getElementById('autometrology_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autometrology_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autometrology_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autometrology_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autometrology_3() {

                    var c1 = parseFloat(document.getElementById('autometrology_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autometrology_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autometrology_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autometrology_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autometrology_4() {

                    var c1 = parseFloat(document.getElementById('autometrology_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autometrology_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autometrology_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autometrology_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autometrology_5() {

                    var c1 = parseFloat(document.getElementById('autometrology_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autometrology_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autometrology_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autometrology_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autometrology_6() {

                    var c1 = parseFloat(document.getElementById('autometrology_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autometrology_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autometrology_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autometrology_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autometrology_7() {

                    var c1 = parseFloat(document.getElementById('autometrology_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autometrology_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autometrology_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autometrology_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autometrology_1();
    updateLab_autometrology_2();
    updateLab_autometrology_3();
    updateLab_autometrology_4();
    updateLab_autometrology_5();
    updateLab_autometrology_6();
    updateLab_autometrology_7();
    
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
