<?php
// CFS Automotive Vertical Silicon Smart-Power Devices
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Vertical Silicon Smart-Power Devices | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Vertical Silicon Smart-Power Devices: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring vertical trench MOSFETs, integrated SenseFET cells, <50µm Taiko wafer thinning, polysilicon thermal diodes, and ultrafast automotive eFuses.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autoverticalpower.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Vertical Silicon Smart-Power Devices | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring vertical trench MOSFETs, integrated SenseFET cells, <50µm Taiko wafer thinning, polysilicon thermal diodes, and ultrafast automotive eFuses.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autoverticalpower.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autoverticalpower.php" style="color: #76b900; font-weight: 700;">Automotive Vertical Silicon Smart-Power Devices <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Vertical Smart-Power Masterclass
    </div>
    <h1>Automotive Vertical Silicon Smart-Power Devices</h1>
    <p>7-level masterclass exploring vertical trench MOSFETs, integrated SenseFET cells, <50µm Taiko wafer thinning, polysilicon thermal diodes, and ultrafast automotive eFuses.</p>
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
                <h3>Vertical Smart-Power Transistor Architectures</h3>
                <p>Vertical smart-power transistors integrate the main power switching element with on-die protection and sensing circuitry on a single die, routing the primary load current vertically from a frontside source contact through the drift region to a backside drain contact, rather than requiring separate discrete power and control chips.</p>
                <p>Automotive smart-power integration specifically values this single-die approach because it eliminates the parasitic inductance and signal delay a discrete control chip communicating with a separate power chip through board-level wiring would otherwise introduce, which matters directly for how quickly the protection circuitry can respond to a developing fault condition.</p>
                <ul>
                    <li><strong>Integrated Power-Plus-Control Structure:</strong> Vertical current flow from frontside source to backside drain combined with on-die protection and sensing, eliminating the need for separate discrete power and control chips.</li><li><strong>Response-Speed Benefit:</strong> Single-die integration eliminates parasitic inductance and signal delay from board-level wiring between separate chips, directly improving fault response speed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{fault response,integrated}} \ll t_{\text{fault response,discrete control+power}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Current-Sense MOSFETs (SenseFET) with Ratioed Sense Cells</h3>
                <p>A SenseFET dedicates a small fraction of its total cell array as a separate sense cell electrically isolated from the main power cells but sharing the same gate and drain, producing a current proportional to the main load current at a precisely known ratio without requiring a separate external current-sensing resistor.</p>
                <p>Automotive SenseFET qualification validates that the sense-to-main current ratio remains stable across the automotive temperature range and load current magnitude, since a ratio that drifts with temperature or shows nonlinearity at high current would introduce measurement error into whatever protection or diagnostic function depends on the sensed current reading.</p>
                <ul>
                    <li><strong>Isolated Ratioed Sensing Structure:</strong> A small fraction of cells, sharing gate and drain with main power cells but electrically isolated, produces current proportional to main load current at a known ratio without an external sense resistor.</li><li><strong>Ratio Stability Across Conditions:</strong> The sense-to-main ratio must stay stable across temperature and current magnitude, since drift or nonlinearity would introduce measurement error into dependent protection or diagnostic functions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$I_{\text{sense}} = \frac{I_{\text{main}}}{N_{\text{ratio}}}, \quad N_{\text{ratio}} \text{ validated stable across } T \text{ and } I_{\text{load}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Over-Temperature and Over-Current Protection Circuits</h3>
                <p>Over-temperature protection monitors junction temperature through an integrated sensor and disables the main power switch before thermal damage occurs, while over-current protection monitors load current, typically through the SenseFET output, and disables switching when current exceeds a safe threshold, two independent protection mechanisms addressing different fault pathways.</p>
                <p>Automotive protection circuit qualification validates that both mechanisms can respond independently without one masking the other, since a fault condition that simultaneously drives both excessive temperature and excessive current must trigger shutdown regardless of which specific threshold is crossed first, requiring both detection paths to remain fully functional and independently decisive rather than one dominating or suppressing the other's response.</p>
                <ul>
                    <li><strong>Two Independent Fault Pathways:</strong> Over-temperature protection monitors junction temperature; over-current protection monitors load current via the SenseFET, each addressing a distinct fault mechanism.</li><li><strong>Non-Masking Independence Requirement:</strong> Both detection paths must remain fully functional and independently decisive, since a combined fault condition must trigger shutdown regardless of which threshold crosses first.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Shutdown} \Leftarrow (T_j > T_{\text{limit}}) \lor (I_{\text{load}} > I_{\text{limit}}), \quad \text{both paths independently functional}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Vertical Silicon Smart-Power Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive vertical silicon smart-power devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Sense Cell Ratio (1:N)</span><span class="ctrl-val" id="autoverticalpower_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoverticalpower_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoverticalpower_l1_c1_val').innerText = this.value + ' %'; updateLab_autoverticalpower_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoverticalpower_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoverticalpower_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoverticalpower_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autoverticalpower_1();">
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
                <div class="ro-label">Sense Current Isense (mA)</div>
                <div class="ro-val" id="autoverticalpower_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoverticalpower_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoverticalpower_l1_q1">
            <div class="quiz-q-text">Why does single-die smart-power integration improve fault response speed compared to a discrete control chip communicating with a separate power chip?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l1_q1', 0)">A) It eliminates the parasitic inductance and signal delay board-level wiring between separate chips would otherwise introduce</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l1_q1', 1)">B) Discrete control and power chips always respond to faults faster than any integrated single-die solution</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l1_q1', 2)">C) Parasitic inductance and signal delay have no relationship to how quickly protection circuitry can respond</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l1_q1', 3)">D) Board-level wiring between separate chips always improves rather than degrades response speed</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoverticalpower_l1_q2">
            <div class="quiz-q-text">Why must automotive SenseFET qualification validate that the sense-to-main current ratio remains stable across both temperature and load current magnitude?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l1_q2', 0)">A) A ratio that drifts with temperature or shows nonlinearity at high current would introduce measurement error into dependent protection or diagnostic functions</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l1_q2', 1)">B) The sense-to-main current ratio is always perfectly stable regardless of temperature or current magnitude</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l1_q2', 2)">C) Temperature and current magnitude have no relationship to the accuracy of current sensing</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l1_q2', 3)">D) Measurement error in the sense ratio never actually affects any downstream protection function</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoverticalpower_l1_q3">
            <div class="quiz-q-text">Why must over-temperature and over-current protection remain independently functional rather than allowing one to mask the other?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l1_q3', 0)">A) A fault condition driving both excessive temperature and excessive current must trigger shutdown regardless of which specific threshold is crossed first</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l1_q3', 1)">B) Over-temperature and over-current faults never actually occur simultaneously in any real fault scenario</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l1_q3', 2)">C) Only one protection mechanism is ever actually needed, making the other mechanism's independence irrelevant</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l1_q3', 3)">D) Whichever protection threshold is crossed first is always the only one that matters for safety</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Vertical Silicon Smart-Power Devices Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Vertical Silicon Smart-Power Devices at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautovpowe1_name" placeholder="Enter your full name">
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
                <h3>Vertical Trench-Gate Power MOSFET Cells</h3>
                <p>Trench-gate cells etch the gate structure vertically into the silicon rather than placing it on the surface, eliminating the lateral JFET resistance region a planar gate structure retains, achieving higher channel density and lower on-resistance per unit die area for the vertical smart-power transistor's main switching element.</p>
                <p>Automotive smart-power trench-gate qualification validates that the trench corner's electric field concentration, a structural characteristic trench geometry inherently introduces, stays adequately margined against breakdown across the device's full rated voltage and temperature range, since this specific location typically becomes the limiting factor for the device's actual achievable breakdown voltage rather than the nominal drift region design alone.</p>
                <ul>
                    <li><strong>JFET-Elimination Density Benefit:</strong> Vertical trench-gate etching eliminates the lateral JFET resistance region planar structures retain, achieving higher channel density and lower on-resistance.</li><li><strong>Trench-Corner Field Margin Validation:</strong> Trench corner field concentration, an inherent structural characteristic, must stay adequately margined against breakdown, since this location typically limits actual achievable breakdown voltage.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{on,\text{trench}} = R_{\text{drift}} + R_{\text{channel}}, \quad V_{BR} = \min(V_{BR,\text{drift design}}, V_{BR,\text{trench corner limited}})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Cell Pitch Scaling & Channel Density Maximization</h3>
                <p>Reducing the distance between adjacent trench-gate cells packs more total channel width into the same die area, directly lowering specific on-resistance, but this scaling is fundamentally bounded by how precisely the lithography and etch processes can reproduce increasingly narrow cell geometries without introducing dimensional variation that degrades device-to-device uniformity.</p>
                <p>Automotive cell pitch qualification validates that aggressive pitch scaling does not introduce excessive cell-to-cell variation in threshold voltage or on-resistance across the die, since a smart-power transistor relies on thousands of nominally identical parallel cells conducting current uniformly, and significant cell-to-cell mismatch concentrates current disproportionately into a subset of cells, creating localized hot spots the aggregate device-level specification would not reveal.</p>
                <ul>
                    <li><strong>Pitch-Resistance Scaling Relationship:</strong> Reducing cell pitch packs more channel width into the same area, directly lowering specific on-resistance, bounded by lithography and etch precision limits.</li><li><strong>Cell-to-Cell Uniformity Requirement:</strong> Significant cell mismatch concentrates current disproportionately into a subset of cells, creating localized hot spots an aggregate device-level specification would not reveal.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{on} \cdot A \propto \frac{1}{N_{\text{cells per area}}}, \quad \sigma_{\text{cell-to-cell}} \text{ bounded to prevent current concentration hot spots}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Specific On-Resistance (Rdson·A &lt; 15 mΩ·mm² @ 40V)</h3>
                <p>Specific on-resistance normalizes a power device's total on-resistance by its active die area, producing a figure of merit that allows fair comparison between devices of different sizes, with automotive 40V smart-power applications typically targeting specific on-resistance below 15 milliohm-square-millimeters.</p>
                <p>Automotive specific on-resistance qualification validates this metric at the actual operating temperature the device will experience in field use, not just at room temperature, since on-resistance rises measurably with junction temperature and a device qualified only against the room-temperature specific on-resistance target could still exceed acceptable power dissipation once operating at its realistic elevated automotive operating temperature.</p>
                <ul>
                    <li><strong>Area-Normalized Comparison Metric:</strong> Rdson·A normalizes total on-resistance by active die area, enabling fair comparison between devices of different sizes, with 40V automotive targets typically below 15 mΩ·mm².</li><li><strong>Operating-Temperature Validation Requirement:</strong> On-resistance rises with junction temperature, so room-temperature-only qualification could miss excessive power dissipation at realistic elevated automotive operating temperature.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{on} \cdot A < 15\ \text{m}\Omega\cdot\text{mm}^2 @ 40\text{V}, \quad \text{validated at operating temperature, not room temperature alone}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Vertical Silicon Smart-Power Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive vertical silicon smart-power devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Trench Cell Pitch (µm)</span><span class="ctrl-val" id="autoverticalpower_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoverticalpower_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoverticalpower_l2_c1_val').innerText = this.value + ' %'; updateLab_autoverticalpower_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoverticalpower_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoverticalpower_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoverticalpower_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autoverticalpower_2();">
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
                <div class="ro-label">Specific On-Resistance (mΩ·mm²)</div>
                <div class="ro-val" id="autoverticalpower_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoverticalpower_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoverticalpower_l2_q1">
            <div class="quiz-q-text">Why does trench-gate qualification specifically validate the trench corner's field margin rather than relying on the nominal drift region design alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l2_q1', 0)">A) The trench corner's field concentration typically becomes the limiting factor for the device's actual achievable breakdown voltage, not the drift region design alone</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l2_q1', 1)">B) Trench corner field concentration never actually limits a device's achievable breakdown voltage</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l2_q1', 2)">C) Drift region design always fully determines breakdown voltage with no influence from trench geometry</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l2_q1', 3)">D) Trench-gate structures never introduce any field concentration at the trench corner</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoverticalpower_l2_q2">
            <div class="quiz-q-text">Why can aggressive cell pitch scaling introduce localized hot spots that an aggregate device-level specification would not reveal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l2_q2', 0)">A) Significant cell-to-cell mismatch concentrates current disproportionately into a subset of cells, which an aggregate device-level measurement averages away</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l2_q2', 1)">B) Cell-to-cell mismatch never actually causes any uneven current distribution across a power transistor's cells</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l2_q2', 2)">C) Aggregate device-level specifications always perfectly reveal any individual cell's current concentration</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l2_q2', 3)">D) Cell pitch scaling has no relationship to current distribution uniformity across parallel cells</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoverticalpower_l2_q3">
            <div class="quiz-q-text">Why must automotive specific on-resistance qualification validate the Rdson·A target at actual operating temperature rather than only at room temperature?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l2_q3', 0)">A) On-resistance rises measurably with junction temperature, so room-temperature-only qualification could miss excessive power dissipation at realistic elevated operating temperature</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l2_q3', 1)">B) On-resistance is always completely independent of junction temperature at any operating point</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l2_q3', 2)">C) Room-temperature qualification always perfectly predicts behavior at any elevated operating temperature</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l2_q3', 3)">D) Specific on-resistance targets only ever apply at room temperature, never at elevated temperature</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Vertical Silicon Smart-Power Devices Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Vertical Silicon Smart-Power Devices at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautovpowe2_name" placeholder="Enter your full name">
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
                <h3>Monolithic Smart-Power Gate Drivers & Level Shifters</h3>
                <p>Integrating the gate driver circuitry directly on the same die as the power MOSFET eliminates the parasitic inductance and signal delay an external gate driver chip connected through bond wires or board traces would introduce, while a level shifter bridges the low-voltage logic control signal to the higher voltage domain the power MOSFET's gate actually requires.</p>
                <p>Automotive monolithic gate driver qualification validates that the level shifter maintains signal integrity specifically during the power MOSFET's own switching transients, since the gate driver and level shifter circuitry sit in close physical proximity to the high dV/dt and dI/dt switching events the power device itself generates, exposing this control circuitry to a noise environment an external, physically separated gate driver chip would not experience to the same degree.</p>
                <ul>
                    <li><strong>Integration Eliminates External Delay:</strong> On-die gate driver eliminates parasitic inductance and signal delay an external driver connected through bond wires or board traces would introduce.</li><li><strong>Switching-Transient Noise Exposure:</strong> On-die proximity to the power MOSFET's own high dV/dt and dI/dt switching exposes control circuitry to a noise environment an external, separated gate driver would not experience as severely.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{NoiseExposure}_{\text{on-die driver}} > \text{NoiseExposure}_{\text{external driver}}, \quad \text{signal integrity validated during switching transients}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Integrated Polysilicon Diodes for On-Die Thermal Shutdown</h3>
                <p>Polysilicon diodes fabricated directly on the die generate a forward voltage drop that shifts predictably with temperature, providing a compact, directly integrated temperature sensor that triggers thermal shutdown circuitry without requiring a separate discrete temperature sensor component.</p>
                <p>Automotive thermal shutdown qualification validates that the polysilicon diode's actual physical placement on the die accurately reflects the true hottest point of the power MOSFET structure, since a temperature sensor positioned even a short distance away from the actual peak-temperature region of the device can underestimate true junction temperature during a fast-developing thermal transient, delaying shutdown beyond what the sensor's own reading would suggest is safe.</p>
                <ul>
                    <li><strong>Forward-Voltage Temperature Sensing:</strong> Integrated polysilicon diodes generate a predictably temperature-dependent forward voltage drop, providing compact on-die sensing without a separate discrete sensor component.</li><li><strong>Placement-Accuracy Validation:</strong> A sensor positioned away from the device's actual peak-temperature region can underestimate true junction temperature during fast thermal transients, delaying shutdown beyond what the reading suggests.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_F(T) = V_{F,0} - k_T \cdot T, \quad T_{\text{sensed}} \approx T_{\text{peak}} \text{ only if sensor placement accurately tracks hottest region}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>ESD Protection Cells (Active Zener Clamps)</h3>
                <p>Active Zener clamp structures protect sensitive gate and control circuitry from electrostatic discharge transients by clamping voltage excursions to a safe level through controlled avalanche breakdown, a protection mechanism distinct from the main power MOSFET's own structure even though both share the same die.</p>
                <p>Automotive ESD protection qualification for these integrated clamp cells validates clamp response time specifically against the extremely fast rise time characteristic of real ESD events, since a clamp structure that would adequately limit voltage under a slower, more gradual voltage rise could still allow a damaging voltage spike to reach sensitive gate oxide if its response is not fast enough for the genuinely rapid transient an actual ESD discharge produces.</p>
                <ul>
                    <li><strong>Avalanche-Based Voltage Clamping:</strong> Active Zener clamps protect gate and control circuitry from ESD by clamping voltage excursions through controlled avalanche breakdown, distinct from the main power MOSFET structure.</li><li><strong>Response-Time-Specific Validation:</strong> Clamp response must be validated against ESD's genuinely rapid rise time, since adequate performance under a slower voltage rise does not guarantee fast enough response for a real ESD transient.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{clamp response}} \ll t_{\text{rise,ESD}} \quad \text{(validated at actual ESD transient speed, not slower test conditions)}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Vertical Silicon Smart-Power Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive vertical silicon smart-power devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>ESD Zener Breakdown (V)</span><span class="ctrl-val" id="autoverticalpower_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoverticalpower_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoverticalpower_l3_c1_val').innerText = this.value + ' %'; updateLab_autoverticalpower_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoverticalpower_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoverticalpower_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoverticalpower_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autoverticalpower_3();">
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
                <div class="ro-label">Clamped Gate Voltage (V)</div>
                <div class="ro-val" id="autoverticalpower_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoverticalpower_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoverticalpower_l3_q1">
            <div class="quiz-q-text">Why does on-die gate driver integration expose control circuitry to a noisier environment than an external, physically separated gate driver would experience?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l3_q1', 0)">A) On-die proximity to the power MOSFET's own high dV/dt and dI/dt switching events exposes the control circuitry to that noise more directly</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l3_q1', 1)">B) On-die integration always reduces noise exposure compared to any external gate driver arrangement</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l3_q1', 2)">C) Physical proximity to switching events has no relationship to the noise environment control circuitry experiences</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l3_q1', 3)">D) External, physically separated gate drivers always experience more switching noise than on-die drivers</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoverticalpower_l3_q2">
            <div class="quiz-q-text">Why can a polysilicon diode thermal sensor positioned even a short distance from the device's actual peak-temperature region delay thermal shutdown?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l3_q2', 0)">A) A sensor away from the true hottest point can underestimate junction temperature during a fast-developing thermal transient, delaying shutdown beyond what is actually safe</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l3_q2', 1)">B) Sensor placement has no relationship to how accurately it tracks the device's true peak temperature</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l3_q2', 2)">C) A polysilicon diode always accurately reflects the device's peak temperature regardless of its physical placement</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l3_q2', 3)">D) Fast-developing thermal transients are always detected equally well regardless of sensor placement</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoverticalpower_l3_q3">
            <div class="quiz-q-text">Why must active Zener clamp ESD protection be validated specifically against the genuinely fast rise time of real ESD transients, not just slower test conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l3_q3', 0)">A) A clamp adequate under a slower voltage rise could still allow a damaging voltage spike to reach sensitive gate oxide if its response is not fast enough for a real ESD transient</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l3_q3', 1)">B) ESD transients and slower voltage rises always produce identical clamp response requirements</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l3_q3', 2)">C) Clamp response time has no relationship to the speed of the voltage transient it must protect against</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l3_q3', 3)">D) Real ESD events always rise more slowly than the slower test conditions used to validate clamp performance</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Vertical Silicon Smart-Power Devices Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Vertical Silicon Smart-Power Devices at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautovpowe3_name" placeholder="Enter your full name">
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
                <h3>Backside Wafer Processing for Vertical Conduction</h3>
                <p>Vertical smart-power devices route the main load current through the backside of the wafer to the drain contact, requiring backside processing steps including implantation and metallization that must be performed after the wafer has already undergone extensive frontside processing and thinning.</p>
                <p>Automotive backside processing qualification validates that these final process steps, performed on an already-thinned, mechanically fragile wafer, do not introduce damage or contamination that would compromise the frontside circuitry completed earlier, since backside processing occurs at a stage where any defect introduced cannot be corrected by returning to an earlier process step without scrapping the wafer entirely.</p>
                <ul>
                    <li><strong>Vertical Current Path Backside Requirement:</strong> Backside implantation and metallization form the drain contact completing the vertical current path, performed after extensive frontside processing and wafer thinning.</li><li><strong>Late-Stage Defect Irreversibility:</strong> Backside processing on an already-thinned, fragile wafer occurs late enough that any introduced damage or contamination cannot be corrected without scrapping the wafer entirely.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cost}_{\text{backside defect}} = \text{Cost}_{\text{full wafer}} \quad \text{(no earlier-step recovery possible at this stage)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Thin Wafer Handling (&lt;50 µm) with Taiko Ring Support</h3>
                <p>Taiko ring processing thins the central region of the wafer below 50 micrometers while leaving a thicker supporting ring around the outer edge intact, providing mechanical rigidity during subsequent handling that a wafer thinned uniformly across its entire area would lack.</p>
                <p>Automotive Taiko ring qualification validates that the transition region between the thinned center and the thicker support ring does not introduce its own stress concentration or processing non-uniformity, since this boundary represents a geometric discontinuity the wafer did not have before Taiko processing, and inadequate management of this transition could introduce a new defect source the uniform-thinning alternative, despite its own fragility tradeoffs, would not present.</p>
                <ul>
                    <li><strong>Selective Thinning for Mechanical Support:</strong> Taiko processing thins only the central region below 50µm while leaving a thicker outer support ring, providing rigidity uniform thinning across the entire wafer would lack.</li><li><strong>Transition-Region Stress Risk:</strong> The boundary between thinned center and thick ring is a new geometric discontinuity that could introduce stress concentration or non-uniformity absent in uniformly-thinned wafers.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{transition region}} = f(\Delta t_{\text{center-to-ring}}, \text{transition profile sharpness})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Backside Ti/Ni/Ag/Au Solderable Metallization</h3>
                <p>The backside metal stack, typically titanium, nickel, silver, and gold layered in sequence, provides an ohmic contact to the silicon, a diffusion barrier, and a solderable surface for subsequent die attach, with each layer in the stack serving a distinct, non-overlapping function.</p>
                <p>Automotive backside metallization qualification validates adhesion and solder wetting performance of this multi-layer stack specifically after the thermal exposure of subsequent die attach processing, since a metal stack that adheres well and wets solder adequately immediately after its own deposition could still degrade in either property after experiencing the additional thermal budget die attach assembly imposes.</p>
                <ul>
                    <li><strong>Multi-Function Layered Stack:</strong> Ti/Ni/Ag/Au layers each serve a distinct, non-overlapping function — ohmic contact, diffusion barrier, and solderable surface — in sequence.</li><li><strong>Post-Die-Attach Performance Validation:</strong> Adhesion and solder wetting must be validated after die attach's additional thermal exposure, since properties adequate immediately post-deposition could still degrade from that later thermal budget.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Adhesion}(\text{post-deposition}) \ne \text{Adhesion}(\text{post-die-attach thermal exposure}) \quad \text{(independently validated)}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Vertical Silicon Smart-Power Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive vertical silicon smart-power devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Wafer Grind Thickness (µm)</span><span class="ctrl-val" id="autoverticalpower_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoverticalpower_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoverticalpower_l4_c1_val').innerText = this.value + ' %'; updateLab_autoverticalpower_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoverticalpower_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoverticalpower_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoverticalpower_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autoverticalpower_4();">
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
                <div class="ro-label">Substrate Series Resistance (mΩ)</div>
                <div class="ro-val" id="autoverticalpower_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoverticalpower_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoverticalpower_l4_q1">
            <div class="quiz-q-text">Why is a defect introduced during backside wafer processing particularly costly compared to a defect introduced earlier in the fabrication sequence?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l4_q1', 0)">A) Backside processing occurs on an already-thinned, extensively frontside-processed wafer, so any introduced defect cannot be corrected without scrapping the wafer entirely</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l4_q1', 1)">B) Backside processing defects can always be corrected by simply returning to an earlier frontside process step</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l4_q1', 2)">C) Defects introduced during backside processing are always less consequential than earlier frontside defects</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l4_q1', 3)">D) Wafer processing stage has no relationship to how costly or recoverable a given defect actually is</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoverticalpower_l4_q2">
            <div class="quiz-q-text">Why must the Taiko ring's transition region between the thinned center and thick support ring be carefully managed?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l4_q2', 0)">A) This boundary represents a new geometric discontinuity that could introduce stress concentration or processing non-uniformity the wafer did not have before Taiko processing</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l4_q2', 1)">B) Taiko ring processing never actually introduces any new geometric features compared to uniform thinning</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l4_q2', 2)">C) The transition region always behaves identically to the rest of the wafer with no special consideration needed</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l4_q2', 3)">D) Stress concentration risk has no relationship to the geometric transition between differently-thinned regions</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoverticalpower_l4_q3">
            <div class="quiz-q-text">Why must backside Ti/Ni/Ag/Au metallization adhesion and solder wetting be validated after die attach's thermal exposure, not just immediately after deposition?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l4_q3', 0)">A) A metal stack that adheres and wets solder well immediately after deposition could still degrade in either property after the additional thermal budget die attach imposes</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l4_q3', 1)">B) Adhesion and solder wetting performance never actually change after any subsequent thermal processing</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l4_q3', 2)">C) Die attach thermal exposure always improves rather than degrades metal stack adhesion and wetting</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l4_q3', 3)">D) Post-deposition performance always perfectly predicts post-die-attach performance with no change possible</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Vertical Silicon Smart-Power Devices Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Vertical Silicon Smart-Power Devices at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautovpowe4_name" placeholder="Enter your full name">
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
                <h3>Short-Circuit Protection Physics (De-Saturation Detection)</h3>
                <p>De-saturation detection monitors the power MOSFET's drain-source voltage during conduction, since a short-circuit fault drives current high enough that the device exits its normal low-voltage conduction state and its drain-source voltage rises measurably above the normal on-state value, providing a fast electrical signature distinct from waiting for temperature to rise through thermal protection alone.</p>
                <p>Automotive de-saturation detection qualification validates response time specifically against the device's short-circuit withstand time, since de-saturation detection's value lies entirely in triggering shutdown fast enough to interrupt the fault before the device's limited thermal mass is exhausted, making detection speed the single most consequential parameter this protection mechanism must deliver.</p>
                <ul>
                    <li><strong>Electrical Fault Signature Detection:</strong> A short-circuit drives drain-source voltage measurably above the normal on-state value, providing a fast electrical signature distinct from waiting for thermal protection to respond.</li><li><strong>Response-Time-Critical Validation:</strong> Detection must trigger shutdown fast enough to interrupt the fault within the device's short-circuit withstand time, making detection speed the single most consequential parameter.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{desat detect+shutdown}} < t_{sc,\text{withstand}} \quad \text{(must complete within the available withstand window)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Gate Charge (Qg) and Switching Energy Losses (Eon, Eoff)</h3>
                <p>Gate charge measures the total charge that must be delivered to or removed from the gate to switch the device between fully off and fully on states, directly determining how much energy the gate driver circuit itself must dissipate per switching cycle, while turn-on and turn-off energy losses measure the energy dissipated in the power path during the switching transition itself.</p>
                <p>Automotive smart-power switching loss qualification validates Eon and Eoff independently rather than as a single combined switching loss figure, since turn-on and turn-off transitions can respond differently to a given gate drive strength change, meaning a design modification that reduces Eon could simultaneously increase Eoff if the two transitions are not independently characterized and optimized.</p>
                <ul>
                    <li><strong>Gate Charge Drives Driver Dissipation:</strong> Total gate charge directly determines gate driver energy dissipation per switching cycle, distinct from the power-path energy dissipated during the switching transition itself.</li><li><strong>Independent Eon/Eoff Characterization:</strong> Turn-on and turn-off transitions respond differently to gate drive strength changes, so a modification reducing Eon could increase Eoff if not independently optimized.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_{\text{total switching}} = E_{on} + E_{off}, \quad E_{on} \text{ and } E_{off} \text{ independently characterized and optimized}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Turn-Off dV/dt and dI/dt Slew Rate Control</h3>
                <p>Controlling the rate of voltage and current change during switching transitions trades switching speed, and the associated switching loss reduction faster transitions provide, against the electromagnetic emission and voltage overshoot that excessively fast transitions can introduce into the surrounding automotive electrical system.</p>
                <p>Automotive slew rate qualification validates that dV/dt and dI/dt control remains effective across the full load current range the device will experience in field operation, since slew rate behavior during a switching transition depends on the current magnitude being switched, meaning a slew rate control scheme tuned and validated only at one representative load current cannot be assumed to provide adequate control at a substantially different load current elsewhere in the device's operating range.</p>
                <ul>
                    <li><strong>Speed-vs-Emission Tradeoff:</strong> Faster dV/dt and dI/dt reduces switching loss but increases electromagnetic emission and voltage overshoot risk in the surrounding automotive electrical system.</li><li><strong>Load-Current-Range Validation:</strong> Slew rate behavior depends on the current magnitude switched, so control tuned at one load current cannot be assumed adequate across the device's full operating current range.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\frac{dV}{dt}(I_{\text{load}}) \text{ validated across full operating current range, not a single representative point}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Vertical Silicon Smart-Power Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive vertical silicon smart-power devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Gate Drive Current (A)</span><span class="ctrl-val" id="autoverticalpower_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoverticalpower_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoverticalpower_l5_c1_val').innerText = this.value + ' %'; updateLab_autoverticalpower_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoverticalpower_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoverticalpower_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoverticalpower_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autoverticalpower_5();">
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
                <div class="ro-label">Total Gate Charge Qg (nC)</div>
                <div class="ro-val" id="autoverticalpower_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoverticalpower_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoverticalpower_l5_q1">
            <div class="quiz-q-text">Why is detection speed considered the single most consequential parameter for de-saturation short-circuit protection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l5_q1', 0)">A) Detection must trigger shutdown fast enough to interrupt the fault within the device's limited short-circuit withstand time before thermal mass is exhausted</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l5_q1', 1)">B) De-saturation detection speed has no relationship to the device's short-circuit withstand time</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l5_q1', 2)">C) Short-circuit withstand time is always long enough that detection speed never actually matters</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l5_q1', 3)">D) De-saturation detection's only value lies in its accuracy, never in how quickly it responds</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoverticalpower_l5_q2">
            <div class="quiz-q-text">Why must turn-on energy loss and turn-off energy loss be characterized independently rather than as a single combined switching loss figure?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l5_q2', 0)">A) Turn-on and turn-off transitions can respond differently to a gate drive strength change, so a modification reducing Eon could simultaneously increase Eoff</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l5_q2', 1)">B) Turn-on and turn-off energy losses always respond identically to any gate drive strength modification</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l5_q2', 2)">C) A single combined switching loss figure always provides exactly the same optimization information as separate figures</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l5_q2', 3)">D) Gate drive strength changes have no relationship to either turn-on or turn-off switching energy loss</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoverticalpower_l5_q3">
            <div class="quiz-q-text">Why can't a slew rate control scheme validated at one representative load current be assumed adequate across the device's full operating current range?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l5_q3', 0)">A) Slew rate behavior during a switching transition depends on the current magnitude being switched, so control adequate at one current level may not suffice at another</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l5_q3', 1)">B) Slew rate behavior is always completely independent of the load current magnitude being switched</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l5_q3', 2)">C) A slew rate scheme validated at any single load current always remains valid at every other current level</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l5_q3', 3)">D) Load current magnitude has no relationship to the dV/dt or dI/dt behavior during switching</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Vertical Silicon Smart-Power Devices Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Vertical Silicon Smart-Power Devices at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautovpowe5_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100/Q101 High-Side Smart Switch Qualification</h3>
                <p>High-side smart switch qualification under both AEC-Q100 and AEC-Q101 covers the integrated circuit's digital logic and protection functions alongside the discrete power MOSFET's own power-handling reliability mechanisms, since a monolithic smart-power device combines characteristics both qualification standards individually address for their respective device classes.</p>
                <p>Automotive combined Q100/Q101 qualification validates that neither standard's test matrix alone is treated as sufficient on its own, since a smart-power device's digital control logic requires Q100-style functional and parametric testing while its power MOSFET structure requires Q101-style high-current and thermal stress testing, and skipping either matrix in favor of the other would leave one of the device's two integrated functions inadequately validated.</p>
                <ul>
                    <li><strong>Dual-Standard Combined Scope:</strong> Monolithic smart-power devices combine digital logic and protection functions (Q100-relevant) with discrete power MOSFET reliability mechanisms (Q101-relevant), requiring both standards together.</li><li><strong>No Single-Standard Sufficiency:</strong> Skipping either Q100's functional/parametric matrix or Q101's power/thermal matrix in favor of the other leaves one of the device's two integrated functions inadequately validated.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Qualified}_{\text{smart-power}} = \text{Qualified}_{\text{AEC-Q100 digital/logic}} \land \text{Qualified}_{\text{AEC-Q101 power MOSFET}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Short-Circuit Repetitive Endurance (&gt;100,000 Fault Cycles)</h3>
                <p>Repetitive short-circuit endurance testing subjects the device to a large number of short-circuit fault events in succession, exceeding 100,000 cycles for automotive qualification, verifying that repeated fault exposure and the protection circuitry's repeated shutdown response does not progressively degrade the device's ability to survive subsequent faults.</p>
                <p>Automotive repetitive endurance qualification specifically validates that the protection circuitry's own response characteristics, not just the power MOSFET's raw thermal survival margin, remain stable across the full cycle count, since a protection circuit whose detection threshold or response time drifts after repeated fault exposure could allow a later fault in the sequence to exceed the device's thermal limits even while earlier faults in the same sequence were handled safely.</p>
                <ul>
                    <li><strong>Cumulative Fault-Exposure Degradation Risk:</strong> Over 100,000 repeated fault cycles verify that repeated exposure and shutdown response does not progressively degrade survival capability for subsequent faults.</li><li><strong>Protection-Circuitry Drift Validation:</strong> Detection threshold or response time drift after repeated exposure could allow a later fault to exceed thermal limits even while earlier faults in the same sequence were handled safely.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{ProtectionResponse}(\text{cycle } N) \approx \text{ProtectionResponse}(\text{cycle } 1), \quad N > 100{,}000$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Thermal Mechanical Package Fatigue (Copper Clip Delamination)</h3>
                <p>Copper clip bonding provides a low-resistance, high-current-capacity electrical connection to the smart-power die, but repeated thermal cycling can gradually fatigue the clip-to-die bond interface, eventually leading to partial or complete delamination that increases contact resistance and local heating at the degraded bond.</p>
                <p>Automotive copper clip fatigue qualification validates delamination resistance specifically under automotive power cycling conditions, which combine the device's own switching-induced self-heating with external ambient thermal cycling, since this combined stress profile differs from either pure self-heating power cycling or pure externally-driven ambient cycling tested in isolation, and a clip bond validated only under one stress type alone may not reveal degradation that only emerges under their realistic combination.</p>
                <ul>
                    <li><strong>Progressive Bond Fatigue Mechanism:</strong> Repeated thermal cycling gradually fatigues the clip-to-die bond, eventually causing partial or complete delamination that increases contact resistance and local heating.</li><li><strong>Combined-Stress Validation Requirement:</strong> Automotive conditions combine self-heating power cycling with external ambient cycling, a combined profile that differs from either stress type tested in isolation and may reveal degradation neither alone would show.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Delamination}(\text{combined stress}) \ne \text{Delamination}(\text{self-heating alone}) + \text{Delamination}(\text{ambient cycling alone})$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Vertical Silicon Smart-Power Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive vertical silicon smart-power devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Fault Peak Temp (°C)</span><span class="ctrl-val" id="autoverticalpower_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoverticalpower_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoverticalpower_l6_c1_val').innerText = this.value + ' %'; updateLab_autoverticalpower_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoverticalpower_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoverticalpower_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoverticalpower_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autoverticalpower_6();">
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
                <div class="ro-label">Fault Cycles to Failure</div>
                <div class="ro-val" id="autoverticalpower_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoverticalpower_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoverticalpower_l6_q1">
            <div class="quiz-q-text">Why does automotive smart-power qualification require both AEC-Q100 and AEC-Q101 test matrices rather than relying on either standard alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l6_q1', 0)">A) A monolithic smart-power device combines digital logic requiring Q100-style testing with a power MOSFET structure requiring Q101-style testing, and skipping either leaves one function unvalidated</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l6_q1', 1)">B) AEC-Q100 and AEC-Q101 always test exactly the same reliability mechanisms with complete overlap</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l6_q1', 2)">C) Smart-power devices only ever contain digital logic, never any actual power MOSFET structure</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l6_q1', 3)">D) Relying on a single qualification standard always fully validates every function a smart-power device contains</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoverticalpower_l6_q2">
            <div class="quiz-q-text">Why does repetitive short-circuit endurance testing specifically validate that the protection circuitry's own response characteristics remain stable across the full cycle count?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l6_q2', 0)">A) Detection threshold or response time drift after repeated fault exposure could allow a later fault to exceed thermal limits even while earlier faults in the sequence were handled safely</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l6_q2', 1)">B) Protection circuitry response characteristics are always completely immune to any degradation from repeated fault cycling</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l6_q2', 2)">C) Only the power MOSFET's raw thermal survival margin matters, with protection circuitry drift being irrelevant</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l6_q2', 3)">D) A protection circuit that handles the first fault safely always guarantees safe handling of every later fault too</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoverticalpower_l6_q3">
            <div class="quiz-q-text">Why must copper clip delamination be validated under combined self-heating and ambient thermal cycling rather than either stress type tested in isolation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l6_q3', 0)">A) This combined stress profile differs from either pure self-heating or pure ambient cycling tested alone, and may reveal degradation neither individual stress type would show</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l6_q3', 1)">B) Combined stress and isolated single-stress testing always produce exactly identical delamination outcomes</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l6_q3', 2)">C) Self-heating power cycling and external ambient cycling always represent exactly the same physical stress</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l6_q3', 3)">D) Automotive devices never actually experience both self-heating and ambient thermal cycling simultaneously</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Vertical Silicon Smart-Power Devices AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Vertical Silicon Smart-Power Devices at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautovpowe6_name" placeholder="Enter your full name">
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
                <h3>Intelligent Electronic Fuses (eFuse) Replacing Mechanical Relays</h3>
                <p>Electronic fuses implemented as vertical smart-power transistors with integrated current sensing and protection logic replace traditional mechanical relays and fuses in automotive power distribution, offering programmable trip thresholds and fast electronic response compared to a mechanical fuse's fixed, slower thermal-based response.</p>
                <p>Automotive eFuse qualification validates that this programmable trip threshold functionality itself meets the same reliability bar as the mechanical component it replaces, since an eFuse's entire value proposition depends on its protection logic actually triggering reliably when needed, making the protection circuitry's own reliability as consequential to overall system safety as the power MOSFET's raw electrical ratings.</p>
                <ul>
                    <li><strong>Programmable Fast-Response Replacement:</strong> eFuses offer programmable trip thresholds and fast electronic response compared to a mechanical fuse's fixed, slower thermal-based response.</li><li><strong>Protection-Logic Reliability as Core Value:</strong> The eFuse's value depends entirely on its protection logic triggering reliably when needed, making this logic's reliability as consequential to safety as the power MOSFET's raw ratings.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{SystemSafety}_{\text{eFuse}} = f(\text{ProtectionLogicReliability}, \text{PowerMOSFETRatings}) \quad \text{(both equally consequential)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Telemetry Diagnostics (Current, Voltage, Temp) via SPI Bus</h3>
                <p>Integrated telemetry reports real-time current, voltage, and temperature readings from the smart-power device over an SPI digital communication bus, giving the automotive ECU visibility into the device's actual operating condition rather than only a binary fault or no-fault status signal.</p>
                <p>Automotive telemetry qualification validates that the reported values maintain accuracy specifically under the electrically noisy conditions the power MOSFET's own switching activity generates on the same die, since telemetry data corrupted or inaccurate precisely during the switching events most relevant to diagnosing a developing problem would undermine the diagnostic capability at exactly the moments it matters most.</p>
                <ul>
                    <li><strong>Continuous Operating-Condition Visibility:</strong> SPI telemetry reports real-time current, voltage, and temperature, giving the ECU visibility beyond a binary fault/no-fault signal.</li><li><strong>Switching-Noise Accuracy Validation:</strong> Telemetry accuracy must hold during the power MOSFET's own switching-generated electrical noise, since corruption precisely during switching events would undermine diagnostics exactly when most needed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TelemetryAccuracy}(\text{during switching}) \approx \text{TelemetryAccuracy}(\text{steady-state}) \quad \text{(validated, not assumed)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Vertical Smart-Power Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive vertical smart-power engineering is reserved for contributors whose integrated protection, sensing, or trench architecture innovation has been adopted across multiple automotive smart-power product generations with demonstrated, sustained reduction in field failure rate or system-level integration cost.</p>
                <p>Candidates are evaluated on whether their contribution's benefit held up as smart-power applications scaled from basic protected switches toward eFuse replacement of mechanical components and sophisticated real-time telemetry diagnostics, not merely whether it solved the specific smart-power integration challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>Vertical Smart-Power Distinguished Fellow Honors:</strong> Capstone recognition for contributions with sustained, cross-generation reduction in field failure rate or system-level integration cost.</li><li><strong>Functional-Scope-Expansion Durability Criterion:</strong> Judged on benefit holding up as applications scaled from basic protected switches toward eFuse replacement and sophisticated telemetry diagnostics, not just original-era performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta(\text{FieldFailureRate})_p \cdot \text{FunctionalScopeSpanned}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Vertical Silicon Smart-Power Devices Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive vertical silicon smart-power devices.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Overcurrent Multiplier</span><span class="ctrl-val" id="autoverticalpower_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autoverticalpower_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autoverticalpower_l7_c1_val').innerText = this.value + ' %'; updateLab_autoverticalpower_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autoverticalpower_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autoverticalpower_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autoverticalpower_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autoverticalpower_7();">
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
                <div class="ro-label">Solid-State Trip Time (µs)</div>
                <div class="ro-val" id="autoverticalpower_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autoverticalpower_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autoverticalpower_l7_q1">
            <div class="quiz-q-text">Why is protection logic reliability as consequential to overall system safety as the eFuse's power MOSFET raw electrical ratings?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l7_q1', 0)">A) The eFuse's entire value proposition depends on its protection logic actually triggering reliably when needed, not just the MOSFET's raw power-handling capability</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l7_q1', 1)">B) Protection logic reliability has no bearing on an eFuse's overall system-level safety performance</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l7_q1', 2)">C) A mechanical fuse's fixed thermal-based response is always more reliable than any eFuse's protection logic</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l7_q1', 3)">D) The power MOSFET's raw electrical ratings alone fully determine an eFuse's overall safety value</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoverticalpower_l7_q2">
            <div class="quiz-q-text">Why must telemetry accuracy specifically be validated during the power MOSFET's own switching events, not just at steady-state?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l7_q2', 0)">A) Telemetry data corrupted or inaccurate precisely during switching events would undermine diagnostic capability exactly when it matters most for catching a developing problem</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l7_q2', 1)">B) Telemetry accuracy is always identical during switching events and steady-state operation with no difference</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l7_q2', 2)">C) The power MOSFET's switching activity never actually introduces any electrical noise affecting on-die telemetry</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l7_q2', 3)">D) Steady-state telemetry validation always fully predicts accuracy during switching transients as well</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autoverticalpower_l7_q3">
            <div class="quiz-q-text">What distinguishes Vertical Smart-Power Distinguished Fellow Honors from solving a single generation's smart-power integration challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autoverticalpower_l7_q3', 0)">A) Candidates are judged on whether their contribution's benefit held up as applications scaled from basic protected switches toward eFuse replacement and sophisticated telemetry diagnostics</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single smart-power integration challenge once</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l7_q3', 2)">C) Scaling toward eFuse replacement and telemetry diagnostics has no bearing on Fellow-level recognition criteria</button><button class="quiz-option" onclick="checkQuiz('autoverticalpower_l7_q3', 3)">D) The bar for Fellow honors remains identical regardless of how smart-power functional scope evolves over time</button>
            </div>
            <div class="quiz-explanation" id="exp-autoverticalpower_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Vertical Silicon Smart-Power Devices Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Vertical Silicon Smart-Power Devices at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautovpowe7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Vertical Smart-Power Devices</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-VPOWER-927-L1-00000000-VERIFIED</div>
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
    "autoverticalpower_l1_q1": {
        "correct": 0,
        "exp": "Because board-level wiring between separate chips introduces its own parasitic inductance and signal delay, integrating control and power functions on one die removes this delay path, directly speeding up fault response."
    },
    "autoverticalpower_l1_q2": {
        "correct": 0,
        "exp": "Because downstream protection and diagnostic functions rely on the sensed current reading being accurate, any ratio drift with temperature or nonlinearity at high current directly introduces measurement error into those dependent functions."
    },
    "autoverticalpower_l1_q3": {
        "correct": 0,
        "exp": "Because a real fault could drive both temperature and current simultaneously, both detection paths must remain independently decisive so that shutdown triggers reliably regardless of which specific threshold happens to be crossed first."
    },
    "autoverticalpower_l2_q1": {
        "correct": 0,
        "exp": "Because the trench corner's inherent field concentration often becomes the actual limiting factor for breakdown voltage, qualification must validate margin specifically at this location rather than assuming the nominal drift design alone determines breakdown performance."
    },
    "autoverticalpower_l2_q2": {
        "correct": 0,
        "exp": "Because an aggregate specification averages behavior across thousands of cells, it can mask a subset of cells carrying disproportionate current due to mismatch, a localized hot spot risk only cell-level uniformity validation would catch."
    },
    "autoverticalpower_l2_q3": {
        "correct": 0,
        "exp": "Because on-resistance increases with junction temperature, a device qualified only against a room-temperature target could still exceed acceptable power dissipation once it reaches its realistic elevated automotive operating temperature."
    },
    "autoverticalpower_l3_q1": {
        "correct": 0,
        "exp": "Because the gate driver and level shifter sit in close physical proximity to the power device's own fast switching transients when integrated on-die, they are exposed to that noise more directly than an external driver chip physically separated from the power device would be."
    },
    "autoverticalpower_l3_q2": {
        "correct": 0,
        "exp": "Because temperature gradients across the die can be significant during a fast thermal transient, a sensor not placed at the true hottest point can underestimate actual peak temperature, delaying shutdown longer than is actually safe."
    },
    "autoverticalpower_l3_q3": {
        "correct": 0,
        "exp": "Because real ESD events rise far faster than more gradual test conditions, a clamp that performs adequately under slower stress cannot be assumed fast enough to protect gate oxide from the genuinely rapid voltage spike an actual ESD event produces."
    },
    "autoverticalpower_l4_q1": {
        "correct": 0,
        "exp": "Because backside processing happens so late, after extensive frontside work and thinning have already been invested, any defect introduced at this stage cannot be fixed by returning to an earlier step, making the entire wafer's investment at risk."
    },
    "autoverticalpower_l4_q2": {
        "correct": 0,
        "exp": "Because the sharp change in thickness between the thinned center and the thick support ring is a new geometric feature, this boundary can concentrate stress or introduce non-uniformity that a uniformly-thinned wafer would not have presented."
    },
    "autoverticalpower_l4_q3": {
        "correct": 0,
        "exp": "Because die attach assembly imposes additional thermal exposure beyond the metal stack's own deposition process, performance validated only immediately after deposition cannot be assumed to persist unchanged after this later thermal budget."
    },
    "autoverticalpower_l5_q1": {
        "correct": 0,
        "exp": "Because de-saturation detection's entire protective value depends on triggering shutdown before the device's limited thermal mass during a fault is exhausted, detection speed relative to the withstand time window is the parameter that determines whether protection actually succeeds."
    },
    "autoverticalpower_l5_q2": {
        "correct": 0,
        "exp": "Because the two transitions can respond differently to the same gate drive change, optimizing based on a combined figure risks missing a tradeoff where improving one transition inadvertently worsens the other, requiring independent characterization."
    },
    "autoverticalpower_l5_q3": {
        "correct": 0,
        "exp": "Because the rate of voltage and current change during switching depends on the actual current magnitude involved, a control scheme tuned for one load current cannot be assumed to provide adequate control at substantially different currents without validation across the full range."
    },
    "autoverticalpower_l6_q1": {
        "correct": 0,
        "exp": "Because a smart-power device integrates both digital control logic and a discrete-style power MOSFET structure, each requiring its own standard's specific test matrix, omitting either standard would leave one of the device's two integrated functions unvalidated."
    },
    "autoverticalpower_l6_q2": {
        "correct": 0,
        "exp": "Because the protection circuitry itself could drift in detection threshold or response time after repeated exposure, validating this drift specifically ensures that later faults in a long sequence remain as safely handled as the earliest ones, not just the raw thermal margin alone."
    },
    "autoverticalpower_l6_q3": {
        "correct": 0,
        "exp": "Because real automotive operation combines the device's own switching-induced self-heating with external ambient thermal swings simultaneously, a clip bond validated only under one stress type in isolation may not reveal degradation that only emerges from their realistic combination."
    },
    "autoverticalpower_l7_q1": {
        "correct": 0,
        "exp": "Because the eFuse replaces a mechanical component specifically to gain fast, programmable fault response, its value depends entirely on the protection logic reliably triggering when needed, making that logic's reliability just as critical to system safety as the MOSFET's own ratings."
    },
    "autoverticalpower_l7_q2": {
        "correct": 0,
        "exp": "Because the power MOSFET's own switching activity generates electrical noise on the die, and switching events are often exactly when a developing problem would be diagnostically relevant, telemetry must specifically be validated for accuracy during these noisy periods, not just calmer steady-state conditions."
    },
    "autoverticalpower_l7_q3": {
        "correct": 0,
        "exp": "Because smart-power applications have expanded from basic protected switches toward eFuse replacement of mechanical components and sophisticated real-time telemetry diagnostics, Fellow-level recognition specifically evaluates whether a contribution's value persisted across that functional expansion."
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
        "title": "Automotive Vertical Silicon Smart-Power Devices Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Vertical Silicon Smart-Power Devices at Level 1."
    },
    "2": {
        "title": "Automotive Vertical Silicon Smart-Power Devices Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Vertical Silicon Smart-Power Devices at Level 2."
    },
    "3": {
        "title": "Automotive Vertical Silicon Smart-Power Devices Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Vertical Silicon Smart-Power Devices at Level 3."
    },
    "4": {
        "title": "Automotive Vertical Silicon Smart-Power Devices Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Vertical Silicon Smart-Power Devices at Level 4."
    },
    "5": {
        "title": "Automotive Vertical Silicon Smart-Power Devices Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Vertical Silicon Smart-Power Devices at Level 5."
    },
    "6": {
        "title": "Automotive Vertical Silicon Smart-Power Devices AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Vertical Silicon Smart-Power Devices at Level 6."
    },
    "7": {
        "title": "Automotive Vertical Silicon Smart-Power Devices Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Vertical Silicon Smart-Power Devices at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautovpowe' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-VPOWER-927-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autoverticalpower_1() {

                    var c1 = parseFloat(document.getElementById('autoverticalpower_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autoverticalpower_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoverticalpower_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autoverticalpower_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoverticalpower_2() {

                    var c1 = parseFloat(document.getElementById('autoverticalpower_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autoverticalpower_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoverticalpower_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autoverticalpower_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoverticalpower_3() {

                    var c1 = parseFloat(document.getElementById('autoverticalpower_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autoverticalpower_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoverticalpower_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autoverticalpower_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoverticalpower_4() {

                    var c1 = parseFloat(document.getElementById('autoverticalpower_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autoverticalpower_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoverticalpower_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autoverticalpower_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoverticalpower_5() {

                    var c1 = parseFloat(document.getElementById('autoverticalpower_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autoverticalpower_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoverticalpower_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autoverticalpower_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoverticalpower_6() {

                    var c1 = parseFloat(document.getElementById('autoverticalpower_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autoverticalpower_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoverticalpower_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autoverticalpower_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autoverticalpower_7() {

                    var c1 = parseFloat(document.getElementById('autoverticalpower_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autoverticalpower_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autoverticalpower_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autoverticalpower_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autoverticalpower_1();
    updateLab_autoverticalpower_2();
    updateLab_autoverticalpower_3();
    updateLab_autoverticalpower_4();
    updateLab_autoverticalpower_5();
    updateLab_autoverticalpower_6();
    updateLab_autoverticalpower_7();
    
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
