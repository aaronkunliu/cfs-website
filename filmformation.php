<?php
// CFS Film Formation
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Film Formation | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Film Formation: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. The master science and process engineering of semiconductor thin-film formation: Deal-Grove thermal oxidation, LPCVD, PECVD, PVD magnetron sputtering, self-limiting Atomic Layer Deposition (ALD), Selective Epitaxial Growth (SEG), and atomic-scale barrier metallurgy.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/filmformation.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Film Formation | CFS Masterclasses">
    <meta property="og:description" content="The master science and process engineering of semiconductor thin-film formation: Deal-Grove thermal oxidation, LPCVD, PECVD, PVD magnetron sputtering, self-limiting Atomic Layer Deposition (ALD), Selective Epitaxial Growth (SEG), and atomic-scale barrier metallurgy.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/filmformation.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/filmformation.php" style="color: #76b900; font-weight: 700;">Film Formation <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> From Thermal Oxidation & Chemical Vapor Deposition to Atomic Layer Epitaxy & Sub-Nanometer Stacks
    </div>
    <h1>Film Formation</h1>
    <p>The master science and process engineering of semiconductor thin-film formation: Deal-Grove thermal oxidation, LPCVD, PECVD, PVD magnetron sputtering, self-limiting Atomic Layer Deposition (ALD), Selective Epitaxial Growth (SEG), and atomic-scale barrier metallurgy.</p>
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

<!-- LEVEL 1: GROWING ATOMIC BLANKETS -->
<div class="level-container active" id="level-1">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 1</div>
            <div class="level-title">Growing Atomic Blankets</div>
            <div class="level-subtitle">Discover how chipmakers grow ultra-thin glass blankets and metal coats on silicon wafers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.1</div>
                <h3>What is a Thin Film?</h3>
                <p>Imagine laying a microscopic blanket over a bed. On a silicon chip, a 'thin film' is an ultra-thin layer of material—sometimes just a few atoms thick—spread evenly across the shiny wafer.</p>
                <p>These films can be electrical insulators like glass that block electric sparks, or electrical conductors like copper and titanium that let electricity zip through like lightning.</p>
                <ul>
                    <li><strong>Thin Film:</strong> A microscopic layer of material deposited on a wafer surface.</li><li><strong>Insulator vs. Conductor:</strong> Insulators prevent short circuits, while conductors carry electrical currents.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Film Thickness } d \approx 1\text{ to } 100\,\text{nm} \quad (1\,\text{nm} = 10^{-9}\,\text{m})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Baking Glass: Thermal Oxidation</h3>
                <p>When you leave an apple slice on a table, oxygen in the air turns it brown. Silicon does something even cooler: when heated to 1,000°C in pure oxygen, its surface turns into pure glass ($SiO_2$)!</p>
                <p>This thermal oxide layer is one of the smoothest, most perfect electrical shields ever created by human science, protecting the silicon below from unexpected electrical leaks.</p>
                <ul>
                    <li><strong>Thermal Oxidation:</strong> Heating silicon in oxygen to naturally grow a protective silicon dioxide glass film.</li><li><strong>Passivation:</strong> Sealing atomic bonds so electricity cannot leak away.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Silicon } (Si) + \text{Oxygen } (O_2) \xrightarrow{1000^\circ\text{C}} \text{Silicon Dioxide } (SiO_2)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Raining Atoms: Vapor Deposition</h3>
                <p>What if we want to coat the wafer with metals or special crystals? We cannot just paint them on with a brush. Instead, we turn the material into a vapor gas inside a giant vacuum tube!</p>
                <p>The floating atoms fly through the empty chamber and land softly onto the cool wafer, freezing into a mirror-like layer that is perfectly smooth from edge to edge.</p>
                <ul>
                    <li><strong>Vapor Deposition:</strong> Turning solids into gas so atoms rain down evenly on the wafer.</li><li><strong>Vacuum Chamber:</strong> An airless steel container where atoms can fly in straight lines without bumping into air molecules.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Deposition Rate } R = \frac{\text{Thickness } (\Delta d)}{\text{Time } (\Delta t)}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Thermal Oxide Growth Time Calculator</div>
            <div class="lab-subtitle">Adjust the furnace temperature and oxidation time to calculate the resulting silicon dioxide film thickness.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Furnace Temperature (°C)</span><span class="ctrl-val" id="flm_temp_l1_val">1000</span></div>
                    <input type="range" class="ctrl-slider" id="flm_temp_l1" min="850" max="1150" step="10" value="1000" oninput="document.getElementById('flm_temp_l1_val').innerText = this.value + ''; updateLab_filmformation_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Oxidation Time (minutes)</span><span class="ctrl-val" id="flm_time_l1_val">45</span></div>
                    <input type="range" class="ctrl-slider" id="flm_time_l1" min="10" max="120" step="5" value="45" oninput="document.getElementById('flm_time_l1_val').innerText = this.value + ''; updateLab_filmformation_1();">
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
                <div class="ro-label">Grown Oxide Thickness</div>
                <div class="ro-val" id="flm_thick_l1">48.5 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Interference Color</div>
                <div class="ro-val" id="flm_color_l1">Light Brown / Tan</div>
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
        <div class="quiz-q-wrap" id="q-filmformation_l1_q1">
            <div class="quiz-q-text">What happens when a silicon wafer is baked at 1,000°C in an oxygen atmosphere?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l1_q1', 0)">A) It grows a high-purity silicon dioxide (SiO2) glass film on its surface</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l1_q1', 1)">B) Silicon sublimes directly into gaseous monosilane without surface reaction</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l1_q1', 2)">C) The wafer undergoes spontaneous crystalline amorphization without oxidation</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l1_q1', 3)">D) Oxygen dissolves interstitially into bulk silicon without forming a distinct surface phase</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filmformation_l1_q2">
            <div class="quiz-q-text">Why must vapor deposition chambers be kept under high vacuum?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l1_q2', 0)">A) So vaporized atoms can travel in straight paths without colliding with air molecules</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l1_q2', 1)">B) To suppress wafer thermal expansion during film condensation</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l1_q2', 2)">C) To prevent dielectric breakdown of the electrostatic chuck</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l1_q2', 3)">D) To ensure homogeneous gas-phase nucleation before atoms strike the wafer</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filmformation_l1_q3">
            <div class="quiz-q-text">What is the primary role of an insulating thin film on a silicon microprocessor?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l1_q3', 0)">A) Preventing unintended electrical contact and short circuits between metal wiring layers</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l1_q3', 1)">B) Making the chip glow in the dark</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l1_q3', 2)">C) Absorbing radio music from FM broadcast towers</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l1_q3', 3)">D) Allowing electricity to leak out into the computer case</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Growing Atomic Blankets Mastery Certificate</h4>
            <p>Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsflm1_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(1)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 2: CHEMICAL AND PHYSICAL VAPOR DEPOSITION -->
<div class="level-container" id="level-2">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 2</div>
            <div class="level-title">Chemical and Physical Vapor Deposition</div>
            <div class="level-subtitle">Explore how chemical reactions (CVD) and physical ion bombardment (PVD) build transistor layers.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.1</div>
                <h3>Chemical Vapor Deposition (CVD)</h3>
                <p>In Chemical Vapor Deposition (CVD), we introduce reactive gases into a hot chamber. When the precursor gas molecules strike the hot wafer surface, a chemical reaction breaks them apart, leaving behind a solid film while waste byproducts fly out the exhaust.</p>
                <p>For example, silane gas ($SiH_4$) reacting with oxygen produces solid silicon dioxide ($SiO_2$) and harmless hydrogen gas. CVD creates exceptionally conformal coatings that drape neatly over three-dimensional microscopic ridges.</p>
                <ul>
                    <li><strong>Precursor Gas:</strong> High-purity gas carrying the chemical elements destined for the wafer.</li><li><strong>Conformality:</strong> The ability of a thin film to coat top, bottom, and sidewalls with identical thickness.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$SiH_4\text{ (gas)} + O_2\text{ (gas)} \xrightarrow{450^\circ\text{C}} SiO_2\text{ (solid)} + 2H_2\uparrow\text{ (gas)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Plasma-Enhanced CVD (PECVD)</h3>
                <p>What happens if our wafer already has delicate aluminum or copper wires that would melt at 700°C? We cannot bake them at high temperatures. Instead, we energize the gas using high-frequency radio waves to ignite a glowing plasma!</p>
                <p>The energetic free electrons in the plasma smash into precursor molecules, breaking chemical bonds at room temperature or gentle warmth (200°C–400°C). This allows high-speed deposition without damaging heat-sensitive structures.</p>
                <ul>
                    <li><strong>PECVD:</strong> Plasma-Enhanced Chemical Vapor Deposition operating at reduced thermal budgets.</li><li><strong>Plasma Energy:</strong> Using RF electromagnetic fields to energize electrons rather than thermal heat alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Thermal Budget } \Delta Q = \int k \cdot \exp\left(-\frac{E_a}{k_B T}\right) dt$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Physical Vapor Deposition (PVD Sputtering)</h3>
                <p>When we want to deposit pure metals like titanium, copper, or tungsten, we often use PVD magnetron sputtering. We fill the vacuum chamber with argon gas and turn on high voltage to create heavy argon ions ($Ar^+$).</p>
                <p>Strong magnetic fields slam these heavy argon ions like microscopic billiard balls into a solid metal plate (the 'target'). The impact knocks out metal atoms, which fly across the chamber and condense into an ultra-pure metallic layer on the wafer.</p>
                <ul>
                    <li><strong>Sputtering Target:</strong> High-purity metallic source disc (99.9999% purity).</li><li><strong>Magnetron Confinement:</strong> Magnetic fields that trap electrons near the target to maximize argon ionization.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sputter Yield } Y = \frac{\text{Atoms Ejected}}{\text{Incident Ion }}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">PVD Sputter Deposition Rate Simulator</div>
            <div class="lab-subtitle">Tune DC magnetron cathode power and argon working pressure to optimize metal deposition rate and film uniformity.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Magnetron DC Power (kW)</span><span class="ctrl-val" id="flm_pvd_pwr_l2_val">8</span></div>
                    <input type="range" class="ctrl-slider" id="flm_pvd_pwr_l2" min="1" max="20" step="1" value="8" oninput="document.getElementById('flm_pvd_pwr_l2_val').innerText = this.value + ''; updateLab_filmformation_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Argon Working Pressure (mTorr)</span><span class="ctrl-val" id="flm_ar_press_l2_val">3.0</span></div>
                    <input type="range" class="ctrl-slider" id="flm_ar_press_l2" min="0.5" max="10.0" step="0.5" value="3.0" oninput="document.getElementById('flm_ar_press_l2_val').innerText = this.value + ''; updateLab_filmformation_2();">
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
                <div class="ro-label">Metal Deposition Rate</div>
                <div class="ro-val" id="flm_dep_rate_l2">14.2 nm/min</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Scattering Regime</div>
                <div class="ro-val" id="flm_regime_l2">Ballistic Transport (Low Scattering)</div>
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
        <div class="quiz-q-wrap" id="q-filmformation_l2_q1">
            <div class="quiz-q-text">Why is PECVD preferred over conventional thermal CVD when coating wafers with pre-existing metal wiring?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l2_q1', 0)">A) RF plasma generates reactive radicals at 200–350°C, staying below the metal melting/thermal degradation threshold</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l2_q1', 1)">B) PECVD requires no vacuum pumps or electrical power</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l2_q1', 2)">C) PECVD produces diamond instead of silicon dioxide</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l2_q1', 3)">D) Thermal CVD operates at freezing temperatures which cracks wafers</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filmformation_l2_q2">
            <div class="quiz-q-text">In PVD magnetron sputtering, what physical projectile dislodges metal atoms from the cathode target?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l2_q2', 0)">A) Positively charged argon ions (Ar+) accelerated by the electric field</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l2_q2', 1)">B) Compressed steam droplets</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l2_q2', 2)">C) Infrared heat photons</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l2_q2', 3)">D) Mechanical diamond drill bits</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filmformation_l2_q3">
            <div class="quiz-q-text">What term describes a thin film that deposits with identical thickness across both horizontal surfaces and vertical sidewalls?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l2_q3', 0)">A) Conformal film</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l2_q3', 1)">B) Non-uniform grain</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l2_q3', 2)">C) Specular reflector</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l2_q3', 3)">D) Anisotropic crater</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Chemical and Physical Vapor Deposition Mastery Certificate</h4>
            <p>Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsflm2_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(2)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 3: KINETICS OF FILM GROWTH: DEAL-GROVE & LPCVD -->
<div class="level-container" id="level-3">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 3</div>
            <div class="level-title">Kinetics of Film Growth: Deal-Grove & LPCVD</div>
            <div class="level-subtitle">Formulate mathematical growth rates, diffusion limits, and chemical precursor activation.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.1</div>
                <h3>The Deal-Grove Oxidation Model</h3>
                <p>In 1965, Bruce Deal and Andy Grove published the governing equation of silicon oxidation. The reaction starts when oxidant molecules ($O_2$ in dry oxidation, or $H_2O$ in wet oxidation) diffuse across the gas boundary layer, diffuse through the already-grown oxide, and react at the silicon interface.</p>
                <p>For ultra-thin films, the rate is limited by surface chemical reaction speed (linear regime). As the oxide thickens, incoming oxygen molecules must journey through a thick glass labyrinth, shifting the growth into a diffusion-limited parabolic regime.</p>
                <ul>
                    <li><strong>Linear Rate Constant ($B/A$):</strong> Governed by interface chemical reaction velocity $k_s$.</li><li><strong>Parabolic Rate Constant ($B$):</strong> Governed by oxidant diffusion coefficient $D_{ox}$ through the amorphous $SiO_2$ matrix.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$x^2 + Ax = B(t + \tau) \implies x(t) = \frac{A}{2}\left[\sqrt{1 + \frac{4B(t+\tau)}{A^2}} - 1\right]$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Low-Pressure CVD (LPCVD) & Mass Transport</h3>
                <p>Operating CVD at low pressures (0.1 to 1.0 Torr) increases the mean free path of gas molecules by a factor of 1,000. Under these conditions, the gas diffusion coefficient $D_g$ escalates dramatically, eliminating mass-transfer gas-phase starvation.</p>
                <p>LPCVD operates in the reaction-rate-limited regime. Because chemical reaction speed depends exponentially on temperature via the Arrhenius relation, wafers can be packed tightly like sliced bread in a hot-wall quartz tube while maintaining sub-1% thickness variation across 150 wafers.</p>
                <ul>
                    <li><strong>Reaction-Limited Regime:</strong> Growth rate controlled strictly by wafer temperature rather than gas velocity.</li><li><strong>Polysilicon & Nitride:</strong> LPCVD is the workhorse for $Si_3N_4$ masks and doped polycrystalline silicon.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$R_{dep} = k_0 \cdot \exp\left(-\frac{E_a}{k_B T}\right) \cdot P_{precursor}^n$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Step Coverage & Aspect Ratio in Trenches</h3>
                <p>As transistor dimensions shrink, contact vias and isolation trenches become deep and narrow, quantified by their aspect ratio ($AR = \text{Depth} / \text{Width} &gt; 10:1$). Physical deposition (PVD) struggles because line-of-sight trajectories cause metal atoms to build up at the trench opening ('overhang').</p>
                <p>This overhang pinches off the top before the bottom fills, creating an empty cavity called a keyhole void. Chemical vapor deposition overcomes this through surface reactant desorption and re-emission, quantified by the sticking coefficient $S_c$. Lower sticking coefficients yield higher conformality.</p>
                <ul>
                    <li><strong>Sticking Coefficient ($S_c$):</strong> Probability that a precursor molecule sticks on first impact versus bouncing back.</li><li><strong>Keyhole Voiding:</strong> Catastrophic trapped vacuum bubble inside a contact plug caused by early top pinch-off.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Step Coverage} = \frac{t_{\text{sidewall}}}{t_{\text{top}}} \approx \frac{1}{1 + \frac{3}{4} S_c \cdot AR}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Deal-Grove Wet vs Dry Oxidation Solver</div>
            <div class="lab-subtitle">Calculate oxide thickness comparing Dry Oxygen (O2) vs Wet Steam (H2O) across varying thermal durations.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Environment</span><span class="ctrl-val" id="flm_amb_l3_val">Wet Steam (H2O)</span></div>
                    <input type="range" class="ctrl-slider" id="flm_amb_l3" min="0" max="100" step="1" value="Wet Steam (H2O)" oninput="document.getElementById('flm_amb_l3_val').innerText = this.value + ''; updateLab_filmformation_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Furnace Temp (°C)</span><span class="ctrl-val" id="flm_temp_l3_val">1000</span></div>
                    <input type="range" class="ctrl-slider" id="flm_temp_l3" min="900" max="1100" step="25" value="1000" oninput="document.getElementById('flm_temp_l3_val').innerText = this.value + ''; updateLab_filmformation_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Time (Hours)</span><span class="ctrl-val" id="flm_dur_l3_val">2.0</span></div>
                    <input type="range" class="ctrl-slider" id="flm_dur_l3" min="0.25" max="8.0" step="0.25" value="2.0" oninput="document.getElementById('flm_dur_l3_val').innerText = this.value + ''; updateLab_filmformation_3();">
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
                <div class="ro-label">Calculated Oxide Thickness</div>
                <div class="ro-val" id="flm_tox_nm_l3">512.4 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Dominant Deal-Grove Regime</div>
                <div class="ro-val" id="flm_regime_out_l3">Parabolic (Diffusion Limited)</div>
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
        <div class="quiz-q-wrap" id="q-filmformation_l3_q1">
            <div class="quiz-q-text">In the Deal-Grove model, why does wet oxidation (H2O) exhibit an oxidation rate nearly an order of magnitude faster than dry oxidation (O2)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l3_q1', 0)">A) Water vapor has a solubility in SiO2 roughly three orders of magnitude higher than molecular oxygen</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l3_q1', 1)">B) Water molecules break down silicon into diamond spontaneously</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l3_q1', 2)">C) Dry oxygen freezes inside the quartz furnace</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l3_q1', 3)">D) Wet steam eliminates all silicon surface dangling bonds instantly</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filmformation_l3_q2">
            <div class="quiz-q-text">Why does Low-Pressure Chemical Vapor Deposition (LPCVD) produce superior thickness uniformity across hundreds of wafers simultaneously?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l3_q2', 0)">A) Low pressure dramatically increases gas diffusivity, shifting kinetics into the reaction-rate-limited regime where temperature uniformity controls growth</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l3_q2', 1)">B) Low pressure lowers precursor dissociation energies to near zero</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l3_q2', 2)">C) LPCVD suppresses all surface adsorption to maintain high film density</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l3_q2', 3)">D) Gas flow achieves sonic velocities that eliminate boundary layers entirely</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filmformation_l3_q3">
            <div class="quiz-q-text">What phenomenon causes keyhole void formation when filling high-aspect-ratio contacts with directional PVD sputtering?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l3_q3', 0)">A) Overhang pinch-off at the top trench corners prevents sputtered atoms from reaching the contact floor</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l3_q3', 1)">B) Silicon dissolves into the tungsten target</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l3_q3', 2)">C) Plasma magnetic fields collapse the wafer into the vacuum pump</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l3_q3', 3)">D) Argon gas bubbles explode inside the copper film</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Kinetics of Film Growth: Deal-Grove & LPCVD Mastery Certificate</h4>
            <p>Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsflm3_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(3)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 4: ATOMIC LAYER DEPOSITION (ALD) FUNDAMENTALS -->
<div class="level-container" id="level-4">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 4 • Undergraduate (Freshman–Sophomore)</div>
            <div class="level-title">Atomic Layer Deposition (ALD) Fundamentals</div>
            <div class="level-subtitle">Master self-limiting surface chemistry, sequential precursor pulsing, and sub-angstrom control.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.1</div>
                <h3>Self-Limiting Surface Reactions</h3>
                <p>When transistor dimensions approached single nanometers, conventional CVD could no longer deliver the atomic precision required. Atomic Layer Deposition (ALD) revolutionized thin films by decoupling chemical reactions into two self-terminating half-cycles.</p>
                <p>Instead of mixing precursors simultaneously, ALD injects Precursor A into the chamber. Gas molecules chemisorb onto available surface active sites until every site is occupied. Once saturated, no more molecules can bind—the reaction stops automatically, regardless of exposure time!</p>
                <ul>
                    <li><strong>Self-Limiting Adsorption:</strong> Saturation of surface ligands guarantees exactly one sub-monolayer per pulse.</li><li><strong>Precursor Purge:</strong> Inert gas ($N_2$ or $Ar$) evacuates all unreacted precursor before the next reactant arrives.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Coverage } \theta(t) = 1 - \exp\left(-s_0 \cdot \frac{P \cdot t}{\sqrt{2\pi m k_B T}}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>The Binary ALD Cycle ($Al_2O_3$ Paradigm)</h3>
                <p>The canonical ALD process is the synthesis of aluminum oxide ($Al_2O_3$) using trimethylaluminum ($Al(CH_3)_3$, TMA) and water vapor ($H_2O$). Pulse 1 introduces TMA, reacting with surface hydroxyl ($-OH$) groups, liberating methane ($CH_4$) gas, and leaving methyl-terminated aluminum atoms.</p>
                <p>Following an inert nitrogen purge, Pulse 2 introduces water vapor ($H_2O$). Water molecules react with the methyl ligands, releasing more methane and regenerating fresh hydroxyl ($-OH$) sites, completing one full cycle and advancing the film by roughly 0.1 nm (1 Ångström).</p>
                <ul>
                    <li><strong>TMA Reaction:</strong> $\text{Si-OH} + Al(CH_3)_3 \rightarrow \text{Si-O-}Al(CH_3)_2 + CH_4\uparrow$</li><li><strong>Water Hydrolysis:</strong> $\text{Si-O-}Al(CH_3)_2 + 2H_2O \rightarrow \text{Si-O-}Al(OH)_2 + 2CH_4\uparrow$</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Growth Per Cycle (GPC)} \approx 0.9 - 1.1\,\text{Å/cycle} \quad (T_{substrate} = 200^\circ\text{C} - 300^\circ\text{C})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>The ALD Thermal Window & Conformality</h3>
                <p>ALD operates within a distinct temperature plateau known as the 'ALD Temperature Window'. Below this window, precursors may condense onto the wafer or react too sluggishly due to activation energy barriers. Above the window, precursors decompose thermally (reverting to uncontrolled CVD) or desorb prematurely.</p>
                <p>Because the reaction is completely self-limiting, precursor molecules can diffuse into microscopic crevasses, 3D FinFET fins, and deep vertical holes with aspect ratios exceeding 100:1, coating every square nanometer with 100% conformal step coverage.</p>
                <ul>
                    <li><strong>Thermal Window:</strong> Operating temperature range where GPC remains constant and self-limiting.</li><li><strong>3D Step Coverage:</strong> Flawless thickness equality on planar surfaces and deep vertical sidewalls.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Total Thickness } d = N_{\text{cycles}} \times \text{GPC} \quad (100\%\text{ Conformal})$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">ALD Cycle and Saturation Simulator</div>
            <div class="lab-subtitle">Simulate TMA/H2O precursor pulse duration, purge efficiency, and cycle count to evaluate atomic thickness and unreacted ligand impurities.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Number of ALD Cycles</span><span class="ctrl-val" id="flm_cycles_l4_val">150</span></div>
                    <input type="range" class="ctrl-slider" id="flm_cycles_l4" min="20" max="500" step="10" value="150" oninput="document.getElementById('flm_cycles_l4_val').innerText = this.value + ''; updateLab_filmformation_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Precursor Pulse Time (ms)</span><span class="ctrl-val" id="flm_pulse_time_l4_val">80</span></div>
                    <input type="range" class="ctrl-slider" id="flm_pulse_time_l4" min="20" max="250" step="10" value="80" oninput="document.getElementById('flm_pulse_time_l4_val').innerText = this.value + ''; updateLab_filmformation_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Substrate Temp (°C)</span><span class="ctrl-val" id="flm_ald_temp_l4_val">250</span></div>
                    <input type="range" class="ctrl-slider" id="flm_ald_temp_l4" min="100" max="400" step="10" value="250" oninput="document.getElementById('flm_ald_temp_l4_val').innerText = this.value + ''; updateLab_filmformation_4();">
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
                <div class="ro-label">Accumulated Film Thickness</div>
                <div class="ro-val" id="flm_thick_out_l4">15.0 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">ALD Process State</div>
                <div class="ro-val" id="flm_regime_ald_l4">Ideal Self-Limiting ALD Window</div>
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
        <div class="quiz-q-wrap" id="q-filmformation_l4_q1">
            <div class="quiz-q-text">What foundational characteristic separates Atomic Layer Deposition (ALD) from conventional Chemical Vapor Deposition (CVD)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l4_q1', 0)">A) Sequential, separated precursor exposure pulses that react in a self-limiting surface adsorption mode</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l4_q1', 1)">B) ALD requires a solid diamond cutting tool inside the chamber</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l4_q1', 2)">C) ALD deposits 10 micrometers of material every second</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l4_q1', 3)">D) ALD only operates in open atmospheric air without vacuum</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filmformation_l4_q2">
            <div class="quiz-q-text">What happens if an ALD chamber substrate temperature is set above the upper boundary of the ALD temperature window?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l4_q2', 0)">A) Precursors undergo homogeneous thermal decomposition, causing parasitic CVD-like growth and losing self-limiting control</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l4_q2', 1)">B) The wafer turns into a superconductor</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l4_q2', 2)">C) All surface atoms freeze into an amorphous glass permanently</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l4_q2', 3)">D) Precursor molecules bounce off with infinite speed without touching</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filmformation_l4_q3">
            <div class="quiz-q-text">In the TMA/H2O ALD reaction, what gaseous reaction byproduct is exhausted during both the metal and oxidizer half-cycles?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l4_q3', 0)">A) Methane (CH4)</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l4_q3', 1)">B) Pure chlorine gas (Cl2)</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l4_q3', 2)">C) Sulfur dioxide (SO2)</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l4_q3', 3)">D) Carbon tetrachloride (CCl4)</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Atomic Layer Deposition (ALD) Fundamentals Mastery Certificate</h4>
            <p>Conferred for mastery of Level 4 (Academic Level 4 • Undergraduate (Freshman–Sophomore)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsflm4_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(4)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 5: HIGH-K DIELECTRICS & BARRIER METALLURGY -->
<div class="level-container" id="level-5">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 5 • Advanced Undergraduate (Junior–Senior)</div>
            <div class="level-title">High-k Dielectrics & Barrier Metallurgy</div>
            <div class="level-subtitle">Engineered multi-layers: hafnium oxides, metal gate electrodes, and film stress mechanics.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.1</div>
                <h3>High-k Dielectric Stacks ($HfO_2$, $ZrO_2$)</h3>
                <p>When gate oxide thickness reached 1.2 nm in $SiO_2$, quantum mechanical direct tunneling current caused catastrophic power dissipation. The solution was replacing $SiO_2$ ($\kappa \approx 3.9$) with High-k dielectrics like Hafnium Dioxide ($HfO_2$, $\kappa \approx 25$) or Zirconium Dioxide ($ZrO_2$).</p>
                <p>A high dielectric constant enables a physically thicker insulating layer that suppresses quantum tunneling while delivering an ultra-thin Equivalent Oxide Thickness (EOT). ALD is universally required to deposit $HfO_2$ with sub-angstrom uniformity on top of a 0.5 nm $SiO_x$ interfacial chemical oxide.</p>
                <ul>
                    <li><strong>Equivalent Oxide Thickness (EOT):</strong> Physical thickness of $SiO_2$ that would yield identical gate capacitance.</li><li><strong>Direct Tunneling Suppression:</strong> Increasing physical barrier thickness $t_{phys}$ reduces leakage exponentially.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EOT} = t_{\text{high-k}} \cdot \left(\frac{\kappa_{\text{SiO}_2}}{\kappa_{\text{high-k}}}\right) = t_{HfO_2} \cdot \left(\frac{3.9}{25}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Work-Function Metal Gates & Diffusion Barriers</h3>
                <p>High-k dielectrics suffered from Fermi level pinning and phonon scattering when paired with legacy polysilicon gates. Advanced nodes use Replacement Metal Gate (RMG) stacks consisting of titanium nitride (TiN), tantalum nitride (TaN), and aluminum-doped alloys (TiAlC).</p>
                <p>These metal layers set the transistor threshold voltage ($V_{th}$) by aligning the metal work function ($\Phi_m$) near the silicon conduction band (nFET: $\sim 4.1\,\text{eV}$) or valence band (pFET: $\sim 5.1\,\text{eV}$). Ultra-thin ALD TiN also serves as an impermeable barrier preventing copper diffusion into silicon.</p>
                <ul>
                    <li><strong>Work Function Tuning ($\Phi_m$):</strong> Precision composition engineering to adjust transistor switching thresholds.</li><li><strong>Copper Diffusion Barrier:</strong> Amorphous ALD TaN/TiN preventing Cu migration and deep-level trap formation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$V_{th} = \Phi_{ms} + 2\phi_F + \frac{\sqrt{4\epsilon_s q N_A \phi_F}}{C_{ox}} - \frac{Q_{ox}}{C_{ox}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Thin-Film Stress, Wafer Bow & Stoney's Equation</h3>
                <p>Every deposited film develops residual mechanical stress—either tensile (contracting, curling the wafer concave) or compressive (expanding, bowing the wafer convex). This stress arises from thermal expansion mismatch ($\Delta \alpha \Delta T$) and intrinsic microstructure growth defects.</p>
                <p>Uncontrolled film stress causes wafer warpage, delamination, cracking, and photolithography defocus. Stoney's equation calculates the exact film stress $\sigma_f$ by measuring the change in wafer radius of curvature before and after film deposition.</p>
                <ul>
                    <li><strong>Tensile vs Compressive Stress:</strong> Tensile pulls inward (+); compressive pushes outward (-).</li><li><strong>Stoney's Formulation:</strong> Relates substrate Young's modulus $E_s$, Poisson ratio $
u_s$, and radius of curvature $R$.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_f = \frac{E_s \cdot t_s^2}{6(1 - \nu_s) \cdot t_f} \left(\frac{1}{R_{\text{post}}} - \frac{1}{R_{\text{pre}}}\right)$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">High-k EOT & Quantum Tunneling Leakage Solver</div>
            <div class="lab-subtitle">Calculate Equivalent Oxide Thickness (EOT) and direct tunneling gate leakage comparing SiO2 vs HfO2 dielectrics.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Dielectric Material</span><span class="ctrl-val" id="flm_mat_l5_val">HfO2 (k = 25.0)</span></div>
                    <input type="range" class="ctrl-slider" id="flm_mat_l5" min="0" max="100" step="1" value="HfO2 (k = 25.0)" oninput="document.getElementById('flm_mat_l5_val').innerText = this.value + ''; updateLab_filmformation_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Physical Thickness t_phys (nm)</span><span class="ctrl-val" id="flm_tphys_l5_val">2.8</span></div>
                    <input type="range" class="ctrl-slider" id="flm_tphys_l5" min="1.0" max="6.0" step="0.2" value="2.8" oninput="document.getElementById('flm_tphys_l5_val').innerText = this.value + ''; updateLab_filmformation_5();">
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
                <div class="ro-label">Equivalent Oxide Thickness (EOT)</div>
                <div class="ro-val" id="flm_eot_val_l5">0.44 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Estimated Tunneling Leakage</div>
                <div class="ro-val" id="flm_leakage_l5">1.2 x 10^-3 A/cm² (Immense Savings)</div>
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
        <div class="quiz-q-wrap" id="q-filmformation_l5_q1">
            <div class="quiz-q-text">Why was Hafnium Dioxide (HfO2, k ≈ 25) introduced to replace Silicon Dioxide (SiO2, k = 3.9) in sub-45nm CMOS gates?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l5_q1', 0)">A) It provides the same gate capacitance with a significantly thicker physical barrier, reducing direct tunneling gate leakage by multiple orders of magnitude</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l5_q1', 1)">B) It conducts electricity better than pure copper</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l5_q1', 2)">C) It eliminates the need for source and drain implants</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l5_q1', 3)">D) It transforms nFET transistors into optical lasers</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filmformation_l5_q2">
            <div class="quiz-q-text">According to Stoney's equation, how does the substrate thickness (t_s) affect the measured wafer radius of curvature (R) for a given film stress?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l5_q2', 0)">A) Wafer curvature resistance scales with the square of substrate thickness (t_s²)</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l5_q2', 1)">B) Wafer curvature is independent of substrate thickness</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l5_q2', 2)">C) Thicker wafers bend infinitely more than thin wafers</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l5_q2', 3)">D) Wafer curvature depends strictly on ambient barometric air pressure</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filmformation_l5_q3">
            <div class="quiz-q-text">In Replacement Metal Gate (RMG) architecture, what is the primary role of work function setting metals like TiN, TaN, and TiAlC?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l5_q3', 0)">A) Setting the transistor threshold voltage (Vth) by engineering the metal-semiconductor band alignment</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l5_q3', 1)">B) Acting as a heat radiator to cool the CPU to liquid helium levels</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l5_q3', 2)">C) Absorbing visible room light during fab transport</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l5_q3', 3)">D) Preventing the silicon chip from rusting in humid air</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: High-k Dielectrics & Barrier Metallurgy Mastery Certificate</h4>
            <p>Conferred for mastery of Level 5 (Academic Level 5 • Advanced Undergraduate (Junior–Senior)) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsflm5_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(5)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 6: EPITAXY, MOCVD & SUPERLATTICE STACKS -->
<div class="level-container" id="level-6">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 6 • Master of Science (M.S.) & Graduate</div>
            <div class="level-title">Epitaxy, MOCVD & Superlattice Stacks</div>
            <div class="level-subtitle">Explore single-crystal selective epitaxial growth, bandgap engineering, and GAA sheet release precursors.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.1</div>
                <h3>Selective Epitaxial Growth (SEG) & Channel Strain</h3>
                <p>Unlike amorphous or polycrystalline deposition, epitaxial growth aligns newly arriving atoms perfectly with the underlying crystalline lattice. Selective Epitaxial Growth (SEG) utilizes chlorine chemistry ($HCl$) mixed with silane ($SiH_4$) or germane ($GeH_4$).</p>
                <p>Chlorine selectively etches unnucleated clusters on dielectric oxide masks while allowing monocrystalline growth to proceed inside exposed silicon windows. Growing Silicon-Germanium ($Si_{1-x}Ge_x$) in pFET source/drain cavities exerts compressive lattice strain in the silicon channel, boosting hole mobility by over 300%.</p>
                <ul>
                    <li><strong>Lattice Mismatch ($\Delta a / a$):</strong> Germanium atoms are larger than silicon, inducing lateral pseudomorphic strain.</li><li><strong>Mobility Enhancement:</strong> Compressive strain splits the heavy and light hole valence subbands, slashing effective mass.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\epsilon_{\parallel} = \frac{a_{sub} - a_{epi}}{a_{epi}} \quad \implies \quad \mu_{p} \propto (1 + \beta \cdot \sigma_{xx})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Si / SiGe Superlattices for GAA Nanosheet Release</h3>
                <p>Gate-All-Around (GAA) nanosheet transistors require alternating epitaxial superlattices of pure Silicon ($Si$) and Silicon-Germanium ($Si_{0.7}Ge_{0.3}$) grown with monolayer interface sharpness. Typically 3 to 4 periods are deposited continuously in reduced-pressure epitaxial reactors.</p>
                <p>During later processing, a wet chemical or dry vapor etch selectively dissolves the sacrificial $SiGe$ sheets with a selectivity exceeding 150:1 over pure $Si$. This suspends isolated silicon nanosheet ribbons in midair, ready for ALD high-k metal gate wrapping around all four surfaces.</p>
                <ul>
                    <li><strong>Monolayer Interface Abruptness:</strong> Transitioning between $Si$ and $SiGe$ within $&lt; 0.5\,\text{nm}$.</li><li><strong>Etch Selectivity Ratio:</strong> Rate of sacrificial $SiGe$ removal versus preservation of active $Si$ channel nanosheets.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Selectivity } S = \frac{R_{\text{SiGe}}}{R_{\text{Si}}} > 150:1 \quad (\text{Vapor } CH_3COOH / H_2O_2 / HF)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Metalorganic CVD (MOCVD) for Heterostructures</h3>
                <p>When integrating optical interconnects or compound semiconductors (III-V materials like $GaAs$, $InGaAs$, and $GaN$) onto silicon, Metalorganic Chemical Vapor Deposition (MOCVD) is the dominant industrial method. Precursors consist of volatile organometallic complexes like trimethylgallium ($Ga(CH_3)_3$) and arsine ($AsH_3$).</p>
                <p>Heteroepitaxial growth across mismatched lattices requires graded buffer layers or aspect ratio trapping (ART) inside narrow dielectric trenches to bend and annihilate threading dislocations before they penetrate active device channels.</p>
                <ul>
                    <li><strong>Aspect Ratio Trapping (ART):</strong> Trapping crystalline dislocations on vertical dielectric sidewalls.</li><li><strong>Threading Dislocation Density (TDD):</strong> Must be suppressed below $10^6\,\text{cm}^{-2}$ for reliable device operation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$TDD = \frac{N_{\text{dislocations}}}{\text{Area}} \quad (\text{Critical Thickness: } h_c \approx \frac{b}{8\pi f}\frac{1-\nu \cos^2\theta}{(1+\nu)\cos\lambda}\ln\frac{h_c}{b})$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">SiGe Superlattice Critical Thickness & Strain Simulator</div>
            <div class="lab-subtitle">Calculate critical Matthews-Blakeslee thickness and channel stress as a function of Germanium molar fraction (x).</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Germanium Mole Fraction x (%)</span><span class="ctrl-val" id="flm_ge_conc_l6_val">30</span></div>
                    <input type="range" class="ctrl-slider" id="flm_ge_conc_l6" min="10" max="50" step="5" value="30" oninput="document.getElementById('flm_ge_conc_l6_val').innerText = this.value + ''; updateLab_filmformation_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>SiGe Layer Thickness (nm)</span><span class="ctrl-val" id="flm_t_si_l6_val">12</span></div>
                    <input type="range" class="ctrl-slider" id="flm_t_si_l6" min="5" max="40" step="1" value="12" oninput="document.getElementById('flm_t_si_l6_val').innerText = this.value + ''; updateLab_filmformation_6();">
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
                <div class="ro-label">Critical Thickness (h_c)</div>
                <div class="ro-val" id="flm_hc_l6">14.2 nm</div>
            </div>            <div class="readout-item">
                <div class="ro-label">In-Plane Channel Stress</div>
                <div class="ro-val" id="flm_stress_l6">-1.18 GPa (Compressive)</div>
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
        <div class="quiz-q-wrap" id="q-filmformation_l6_q1">
            <div class="quiz-q-text">How does chlorine (HCl) enable selectivity during Selective Epitaxial Growth (SEG) of silicon in oxide windows?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l6_q1', 0)">A) HCl etches loosely bound amorphous silicon clusters on SiO2 masks much faster than it etches ordered crystalline silicon in exposed windows</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l6_q1', 1)">B) HCl freezes all gas molecules so only silicon drops out</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l6_q1', 2)">C) HCl turns the SiO2 mask into liquid aluminum</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l6_q1', 3)">D) HCl acts as an optical laser beam that dissolves polysilicon</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filmformation_l6_q2">
            <div class="quiz-q-text">What happens when an epitaxial film exceeds the Matthews-Blakeslee critical thickness (h_c)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l6_q2', 0)">A) The accumulated elastic strain energy exceeds dislocation formation energy, generating plastic misfit dislocations that relieve stress</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l6_q2', 1)">B) The wafer vaporizes instantly into plasma</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l6_q2', 2)">C) The film spontaneously turns into an insulator</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l6_q2', 3)">D) The lattice constant compresses to zero</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filmformation_l6_q3">
            <div class="quiz-q-text">Why is an ultra-high selectivity (&gt;100:1) required when etching sacrificial SiGe layers during GAA nanosheet channel release?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l6_q3', 0)">A) To completely remove SiGe spacer layers without eroding or thinning the active silicon channel nanosheets</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l6_q3', 1)">B) To convert the SiGe into metallic copper wires</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l6_q3', 2)">C) To polish the backside wafer silicon mirror</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l6_q3', 3)">D) To prevent the vacuum chamber from overheating</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Epitaxy, MOCVD & Superlattice Stacks Mastery Certificate</h4>
            <p>Conferred for mastery of Level 6 (Academic Level 6 • Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsflm6_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(6)">View Credential 🎓</button>
        </div>
    </div>
</div>

<!-- LEVEL 7: FRONTIER ATOMIC LAYER EPITAXY & 2D MATERIALS -->
<div class="level-container" id="level-7">
    <div class="level-header">
        <div>
            <div class="level-meta-badge">Academic Level 7 • Ph.D., Research Scientist & Technical Fellow</div>
            <div class="level-title">Frontier Atomic Layer Epitaxy & 2D Materials</div>
            <div class="level-subtitle">Design area-selective ALD, 2D transition metal dichalcogenides, and sub-0.3nm EOT interfaces.</div>
        </div>
    </div>

    <div class="modules-grid">
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.1</div>
                <h3>Area-Selective Atomic Layer Deposition (AS-ALD)</h3>
                <p>At sub-2nm nodes, lithographic overlay errors ($&lt; 1.5\,\text{nm}$) threaten edge placement yield. Area-Selective ALD (AS-ALD) achieves bottom-up self-aligned material placement by exploiting differential surface chemisorption kinetics between adjacent materials.</p>
                <p>By applying Self-Assembled Monolayers (SAMs) or chemical passivation inhibitors (e.g. small molecule fluoro-silanes) that selectively bind to dielectric surfaces, precursor nucleation is blocked on dielectrics while proceeding unhindered on exposed metal features, eliminating alignment errors.</p>
                <ul>
                    <li><strong>Passivation Inhibitors:</strong> Small-molecule blocking agents providing nucleation incubation delays exceeding 100 cycles.</li><li><strong>Self-Aligned Via (SAV):</strong> Bottom-up metal growth preventing short circuits to adjacent metal interconnect lines.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Selectivity } S = \frac{\theta_{\text{growth}} - \theta_{\text{non-growth}}}{\theta_{\text{growth}} + \theta_{\text{non-growth}}} \quad (S \to 1.00 \text{ at zero incubation loss})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>2D Transition Metal Dichalcogenides ($MoS_2$, $WS_2$)</h3>
                <p>As silicon nanosheets scale below 3 nm physical thickness, surface roughness scattering and quantum confinement collapse carrier mobility. 2D semiconductors—specifically transition metal dichalcogenides (TMDs) like monolayer $MoS_2$ and $WS_2$ ($0.65\,\text{nm}$ atomic thickness)—offer the ultimate scaling channel.</p>
                <p>Because 2D TMDs possess pristine, dangling-bond-free surfaces, they exhibit near-zero surface roughness scattering and maintain high mobility even at sub-1nm body thickness. Synthesizing single-domain 300mm wafer-scale TMD films via low-temperature MOCVD or atomic layer epitaxy remains the premier grand challenge.</p>
                <ul>
                    <li><strong>Monolayer Thickness:</strong> Single S-Mo-S atomic sandwich ($\sim 6.5\text{ \AA}$) eliminating short-channel effects.</li><li><strong>Contact Resistance ($R_c$):</strong> Overcoming Schottky barriers at metal-TMD junctions via semi-metallic bismuth ($Bi$) or antimony ($Sb$) contacts.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$E_g^{1L} \approx 1.8\,\text{eV} \quad (\text{Direct Bandgap}) \quad \text{vs.} \quad E_g^{bulk} \approx 1.2\,\text{eV} \quad (\text{Indirect})$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Sub-0.3nm EOT Scaling & Ferroelectric HfZrO2 (FeFETs)</h3>
                <p>For 3D CFETs and advanced logic, gate dielectrics must scale below $EOT = 0.4\,\text{nm}$. This requires scavenging the interfacial $SiO_x$ layer using catalytic metal capping (e.g. titanium or aluminum scavenging gates) down to a zero-interfacial layer (zero-IL) regime.</p>
                <p>Simultaneously, doping $HfO_2$ with zirconium ($Hf_{0.5}Zr_{0.5}O_2$, HZO) stabilizes an orthorhombic non-centrosymmetric crystalline phase ($Pca2_1$) that exhibits spontaneous, reversible ferroelectric polarization. This enables negative capacitance field-effect transistors (NC-FETs) that break the Boltzmann tyranny ($SS &lt; 60\,\text{mV/decade}$) and non-volatile embedded FeFET memory.</p>
                <ul>
                    <li><strong>Interfacial Scavenging:</strong> Remote oxygen extraction reducing the low-k interfacial oxide to zero.</li><li><strong>Orthorhombic Phase Stabilization:</strong> Rapid thermal annealing with capping mechanical stress to induce ferroelectricity.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$P(E) = P_s \tanh\left(\frac{E \pm E_c}{2E_0}\right) \quad \implies \quad SS = \left(\frac{\partial \log_{10} I_d}{\partial V_g}\right)^{-1} < 60\,\text{mV/dec}$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Area-Selective ALD Selectivity & Incubation Simulator</div>
            <div class="lab-subtitle">Simulate AS-ALD precursor nucleation delay on inhibited dielectric vs active metal surfaces to maximize edge placement yield.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>SAM Inhibitor Packing Density (%)</span><span class="ctrl-val" id="flm_sam_eff_l7_val">99.5</span></div>
                    <input type="range" class="ctrl-slider" id="flm_sam_eff_l7" min="85" max="99.9" step="0.1" value="99.5" oninput="document.getElementById('flm_sam_eff_l7_val').innerText = this.value + ''; updateLab_filmformation_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Deposition Cycles</span><span class="ctrl-val" id="flm_as_cycles_l7_val">60</span></div>
                    <input type="range" class="ctrl-slider" id="flm_as_cycles_l7" min="20" max="150" step="5" value="60" oninput="document.getElementById('flm_as_cycles_l7_val').innerText = this.value + ''; updateLab_filmformation_7();">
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
                <div class="ro-label">Calculated Selectivity (S)</div>
                <div class="ro-val" id="flm_selectivity_l7">0.992 (Yield Clean)</div>
            </div>            <div class="readout-item">
                <div class="ro-label">Parasitic Nucleation Density</div>
                <div class="ro-val" id="flm_defect_l7">2.4 defects/µm²</div>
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
        <div class="quiz-q-wrap" id="q-filmformation_l7_q1">
            <div class="quiz-q-text">In Area-Selective ALD (AS-ALD), what metric defines the operational process window before loss of selectivity occurs?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l7_q1', 0)">A) The nucleation incubation cycle delay (N_inc) on the passivated non-growth surface</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l7_q1', 1)">B) The maximum rotational speed of the wafer chuck</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l7_q1', 2)">C) The acoustic frequency of the fab cleanroom speakers</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l7_q1', 3)">D) The thermal conduction coefficient of the liquid nitrogen chiller</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filmformation_l7_q2">
            <div class="quiz-q-text">Why are 2D transition metal dichalcogenides (like monolayer MoS2) considered the ultimate successor to silicon nanosheets in sub-1nm CMOS channels?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l7_q2', 0)">A) They feature atomically flat, dangling-bond-free surfaces that suppress surface roughness scattering at sub-nanometer body thickness</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l7_q2', 1)">B) They emit ultraviolet light that etches photoresist directly</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l7_q2', 2)">C) They conduct electricity without requiring gate voltage</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l7_q2', 3)">D) They melt at room temperature to form liquid interconnects</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-filmformation_l7_q3">
            <div class="quiz-q-text">What crystallographic phase must be stabilized in doped HfO2 (such as HZO) to induce non-volatile ferroelectric polarization in FeFET devices?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('filmformation_l7_q3', 0)">A) The non-centrosymmetric orthorhombic phase (Pca2_1)</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l7_q3', 1)">B) The centrosymmetric monoclinic phase (P2_1/c)</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l7_q3', 2)">C) The cubic fluorite phase (Fm-3m)</button>                <button class="quiz-option" onclick="checkQuiz('filmformation_l7_q3', 3)">D) The hexagonal wurtzite phase</button>
            </div>
            <div class="quiz-explanation" id="exp-filmformation_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Frontier Atomic Layer Epitaxy & 2D Materials Mastery Certificate</h4>
            <p>Conferred for mastery of Level 7 (Academic Level 7 • Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsflm7_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow in Thin-Film Kinetics & Atomic Layer Deposition</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-FLM-L1-00000000-VERIFIED</div>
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
    "filmformation_l1_q1": {
        "correct": 0,
        "exp": "Thermal oxidation reacts silicon atoms at the wafer surface with oxygen gas at elevated temperatures (900-1100\u00b0C) to synthesize high-purity amorphous silicon dioxide (SiO2)."
    },
    "filmformation_l1_q2": {
        "correct": 0,
        "exp": "Under high vacuum (mean free path >> chamber dimensions), evaporated atoms travel ballistically without gas-phase collisions, ensuring uniform, contaminant-free condensation on the substrate."
    },
    "filmformation_l1_q3": {
        "correct": 0,
        "exp": "Dielectric (insulating) thin films like SiO2 and Si3N4 isolate conductive metal tracks and gate electrodes, preventing catastrophic short circuits."
    },
    "filmformation_l2_q1": {
        "correct": 0,
        "exp": "PECVD uses plasma electron impact dissociation to activate chemical reactions at low substrate temperatures (200-400\u00b0C), preserving low-k dielectrics and copper interconnects."
    },
    "filmformation_l2_q2": {
        "correct": 0,
        "exp": "Argon gas is ionized into Ar+ in the plasma; the negative cathode potential accelerates Ar+ ions into the target, momentum-transferring enough kinetic energy to sputter target atoms."
    },
    "filmformation_l2_q3": {
        "correct": 0,
        "exp": "Conformality is defined as the ratio of sidewall thickness to planar top-surface thickness ($100\\%$ conformality represents a step-coverage ratio of 1.0)."
    },
    "filmformation_l3_q1": {
        "correct": 0,
        "exp": "Although O2 has a slightly higher diffusivity than H2O in SiO2, the solid solubility of H2O in SiO2 at 1000\u00b0C is approximately $3 \times 10^{19}\\,\text{cm}^{-3}$ compared to only $3 \times 10^{16}\\,\text{cm}^{-3}$ for O2, yielding a much higher parabolic rate constant $B$."
    },
    "filmformation_l3_q2": {
        "correct": 0,
        "exp": "At reduced pressure (~0.1-1 Torr), the gas diffusion coefficient $D_g$ increases by $10^3$, preventing reactant depletion across closely spaced wafers and making surface reaction kinetics the rate-limiting step."
    },
    "filmformation_l3_q3": {
        "correct": 0,
        "exp": "Due to cosine-distributed directional flux, top shoulders receive maximum flux, forming an overhang that physically shadows the sidewalls and closes before the base is filled."
    },
    "filmformation_l4_q1": {
        "correct": 0,
        "exp": "ALD relies on self-terminating gas-surface half-reactions executed sequentially with intermediate inert gas purging, ensuring thickness is determined purely by cycle count rather than precursor flux."
    },
    "filmformation_l4_q2": {
        "correct": 0,
        "exp": "Exceeding the thermal window induces precursor pyrolysis (thermal decomposition), where molecules break down spontaneously without requiring surface hydroxyl ligands, ruining conformality."
    },
    "filmformation_l4_q3": {
        "correct": 0,
        "exp": "Methyl ligands ($-CH_3$) from trimethylaluminum extract hydrogen atoms from surface $-OH$ groups and subsequent $H_2O$ pulses, liberating volatile methane ($CH_4$) gas."
    },
    "filmformation_l5_q1": {
        "correct": 0,
        "exp": "For identical gate capacitance ($C = \\kappa \\epsilon_0 A / t$), a dielectric with $\\kappa=25$ can be physically $>6\times$ thicker than $SiO_2$, creating a robust quantum mechanical barrier that quenches tunneling leakage."
    },
    "filmformation_l5_q2": {
        "correct": 0,
        "exp": "Stoney's equation dictates that substrate mechanical bending rigidity scales quadratically with wafer thickness $t_s^2$ (i.e. $\\sigma_f \\propto t_s^2 / (t_f \\cdot R)$)."
    },
    "filmformation_l5_q3": {
        "correct": 0,
        "exp": "Work function metals adjust $\\Phi_{ms}$, setting target threshold voltages ($V_{th}$) for low-power and high-performance nFET/pFET logic gates."
    },
    "filmformation_l6_q1": {
        "correct": 0,
        "exp": "Silicon adatoms on oxide lack crystalline template bonds and nucleate slowly; co-injecting $HCl$ shifts the net deposition rate on oxide to zero (or negative etch), while epitaxy proceeds on the silicon lattice."
    },
    "filmformation_l6_q2": {
        "correct": 0,
        "exp": "Beyond critical thickness $h_c$, maintaining pseudomorphic coherent strain becomes energetically unfavorable compared to nucleating misfit and threading dislocations that relax the lattice."
    },
    "filmformation_l6_q3": {
        "correct": 0,
        "exp": "Any unintentional etching of the silicon nanosheets degrades channel thickness uniformity, causing severe $V_{th}$ mismatch and drive current variation across the chip."
    },
    "filmformation_l7_q1": {
        "correct": 0,
        "exp": "Incubation delay $N_{inc}$ is the critical threshold of ALD cycles during which precursor chemisorption is completely inhibited on the non-growth surface; exceeding $N_{inc}$ causes catastrophic parasitic defect nucleation."
    },
    "filmformation_l7_q2": {
        "correct": 0,
        "exp": "At thickness $< 3\\,\text{nm}$, silicon suffers extreme mobility collapse from surface roughness scattering ($1/\\Delta^6$). 2D TMDs possess chemically pristine van der Waals surfaces, preserving high mobility down to a single atomic monolayer ($0.65\\,\text{nm}$)."
    },
    "filmformation_l7_q3": {
        "correct": 0,
        "exp": "The non-centrosymmetric orthorhombic $Pca2_1$ phase provides a non-inversion symmetry lattice with spontaneous electrical dipoles that reverse under an external electric field, generating ferroelectricity."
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
        "title": "Growing Atomic Blankets Mastery Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred for mastery of Level 1 (Academic Level 1) curriculum, simulation laboratory, and assessment evaluation."
    },
    "2": {
        "title": "Chemical and Physical Vapor Deposition Mastery Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred for mastery of Level 2 (Academic Level 2) curriculum, simulation laboratory, and assessment evaluation."
    },
    "3": {
        "title": "Kinetics of Film Growth: Deal-Grove & LPCVD Mastery Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred for mastery of Level 3 (Academic Level 3) curriculum, simulation laboratory, and assessment evaluation."
    },
    "4": {
        "title": "Atomic Layer Deposition (ALD) Fundamentals Mastery Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred for mastery of Level 4 (Academic Level 4 \u2022 Undergraduate (Freshman\u2013Sophomore)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "5": {
        "title": "High-k Dielectrics & Barrier Metallurgy Mastery Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred for mastery of Level 5 (Academic Level 5 \u2022 Advanced Undergraduate (Junior\u2013Senior)) curriculum, simulation laboratory, and assessment evaluation."
    },
    "6": {
        "title": "Epitaxy, MOCVD & Superlattice Stacks Mastery Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred for mastery of Level 6 (Academic Level 6 \u2022 Master of Science (M.S.) & Graduate) curriculum, simulation laboratory, and assessment evaluation."
    },
    "7": {
        "title": "Frontier Atomic Layer Epitaxy & 2D Materials Mastery Certificate",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred for mastery of Level 7 (Academic Level 7 \u2022 Ph.D., Research Scientist & Technical Fellow) curriculum, simulation laboratory, and assessment evaluation."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsflm' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-FLM-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_filmformation_1() {

                        const T = parseFloat(document.getElementById('flm_temp_l1').value);
                        const t = parseFloat(document.getElementById('flm_time_l1').value);
                        // Simplified parabolic model
                        const k = Math.exp((T - 1000) / 75);
                        const tox = Math.sqrt(t * 52 * k).toFixed(1);
                        let col = 'Silver-Gray';
                        if (tox > 20 && tox <= 40) col = 'Tan / Light Brown';
                        else if (tox > 40 && tox <= 70) col = 'Brown / Dark Gold';
                        else if (tox > 70 && tox <= 100) col = 'Deep Violet / Purple';
                        else if (tox > 100) col = 'Vibrant Royal Blue';
                        document.getElementById('flm_thick_l1').textContent = tox + ' nm';
                        document.getElementById('flm_color_l1').textContent = col;
                    
}
function updateLab_filmformation_2() {

                        const pwr = parseFloat(document.getElementById('flm_pvd_pwr_l2').value);
                        const press = parseFloat(document.getElementById('flm_ar_press_l2').value);
                        // Sputter rate scales with power and inversely with excessive pressure scattering
                        const rate = (pwr * 2.1 * (1 - (press - 0.5) * 0.04)).toFixed(1);
                        let reg = 'Ballistic Transport (Low Scattering)';
                        if (press > 5.0) reg = 'Thermalized Collisional Diffusion';
                        if (pwr > 15 && press < 2.0) reg = 'High-Rate Ionized Metal Plasma (IMP)';
                        document.getElementById('flm_dep_rate_l2').textContent = rate + ' nm/min';
                        document.getElementById('flm_regime_l2').textContent = reg;
                    
}
function updateLab_filmformation_3() {

                        const amb = document.getElementById('flm_amb_l3').value;
                        const T = parseFloat(document.getElementById('flm_temp_l3').value);
                        const t = parseFloat(document.getElementById('flm_dur_l3').value);
                        // Parameterize B and B/A
                        let B = (amb.includes('Wet')) ? 0.28 * Math.exp((T - 1000)/80) : 0.025 * Math.exp((T - 1000)/70);
                        let BA = (amb.includes('Wet')) ? 1.8 * Math.exp((T - 1000)/100) : 0.12 * Math.exp((T - 1000)/90);
                        let A = B / BA;
                        // Solve x^2 + Ax - B*t = 0
                        let x = 0.5 * (-A + Math.sqrt(A*A + 4*B*t));
                        let x_nm = (x * 1000).toFixed(1);
                        let reg = (t < A*A/(4*B)) ? 'Linear (Reaction Limited)' : 'Parabolic (Diffusion Limited)';
                        document.getElementById('flm_tox_nm_l3').textContent = x_nm + ' nm';
                        document.getElementById('flm_regime_out_l3').textContent = reg;
                    
}
function updateLab_filmformation_4() {

                        const N = parseFloat(document.getElementById('flm_cycles_l4').value);
                        const t_pulse = parseFloat(document.getElementById('flm_pulse_time_l4').value);
                        const T = parseFloat(document.getElementById('flm_ald_temp_l4').value);
                        
                        let gpc = 0.10; // nm/cycle
                        let state = 'Ideal Self-Limiting ALD Window';
                        if (T < 150) {
                            gpc = 0.14; // condensation
                            state = 'Precursor Condensation (Defect Prone)';
                        } else if (T > 320) {
                            gpc = 0.18; // thermal CVD decomposition
                            state = 'Thermal Decomposition (Uncontrolled CVD)';
                        } else if (t_pulse < 50) {
                            gpc = 0.06; // incomplete surface saturation
                            state = 'Sub-Saturation Regime (Incomplete Monolayer)';
                        }
                        const total_nm = (N * gpc).toFixed(2);
                        document.getElementById('flm_thick_out_l4').textContent = total_nm + ' nm (' + (total_nm*10).toFixed(0) + ' Å)';
                        document.getElementById('flm_regime_ald_l4').textContent = state;
                    
}
function updateLab_filmformation_5() {

                        const mat = document.getElementById('flm_mat_l5').value;
                        const t = parseFloat(document.getElementById('flm_tphys_l5').value);
                        let k = 3.9;
                        if (mat.includes('Al2O3')) k = 9.0;
                        if (mat.includes('HfO2')) k = 25.0;
                        if (mat.includes('La2O3')) k = 30.0;
                        const eot = (t * (3.9 / k)).toFixed(2);
                        // Leakage decays exponentially with physical thickness
                        const j_leak = Math.pow(10, 4 - (t * 2.8)).toExponential(2);
                        document.getElementById('flm_eot_val_l5').textContent = eot + ' nm';
                        document.getElementById('flm_leakage_l5').textContent = j_leak + ' A/cm²';
                    
}
function updateLab_filmformation_6() {

                        const x = parseFloat(document.getElementById('flm_ge_conc_l6').value) / 100.0;
                        const t = parseFloat(document.getElementById('flm_t_si_l6').value);
                        // Lattice mismatch f = 0.0418 * x
                        const f = 0.0418 * x;
                        // Matthews-Blakeslee critical thickness approx
                        const hc = (0.55 / f).toFixed(1);
                        // Stress sigma = M * epsilon = 180 GPa * (-f)
                        const stress = (-180 * f).toFixed(2);
                        let state = (t > parseFloat(hc)) ? 'LATTICE RELAXATION: Misfit Dislocation Slip' : 'Pseudomorphic Elastic Strain (Stable)';
                        document.getElementById('flm_hc_l6').textContent = hc + ' nm [' + state + ']';
                        document.getElementById('flm_stress_l6').textContent = stress + ' GPa';
                    
}
function updateLab_filmformation_7() {

                        const rho = parseFloat(document.getElementById('flm_sam_eff_l7').value);
                        const N = parseFloat(document.getElementById('flm_as_cycles_l7').value);
                        
                        // Incubation cycles on inhibitor
                        const N_inc = (1000 / (100.1 - rho));
                        let t_growth = N * 0.1; // nm on metal
                        let t_parasitic = (N > N_inc) ? (N - N_inc) * 0.1 : 0.001;
                        let S = ((t_growth - t_parasitic) / (t_growth + t_parasitic)).toFixed(3);
                        if (S > 1.0) S = 1.000;
                        let def = (N > N_inc) ? ((N - N_inc) * 1.8).toFixed(1) : '0.0 (Zero Defect)';
                        document.getElementById('flm_selectivity_l7').textContent = S + ' (Edge Placement Clean)';
                        document.getElementById('flm_defect_l7').textContent = def + ' defects/µm²';
                    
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
    updateLab_filmformation_1();
    updateLab_filmformation_2();
    updateLab_filmformation_3();
    updateLab_filmformation_4();
    updateLab_filmformation_5();
    updateLab_filmformation_6();
    updateLab_filmformation_7();
    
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
