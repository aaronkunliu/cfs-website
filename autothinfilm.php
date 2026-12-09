<?php
// CFS Automotive Thin-Film Deposition
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive Thin-Film Deposition | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive Thin-Film Deposition: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring ALD high-k gate dielectrics, HiPIMS thick metal sputtering, Stoney film stress management, Gc > 5 J/m² adhesion, and area-selective ALD.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/autothinfilm.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive Thin-Film Deposition | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring ALD high-k gate dielectrics, HiPIMS thick metal sputtering, Stoney film stress management, Gc > 5 J/m² adhesion, and area-selective ALD.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/autothinfilm.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/autothinfilm.php" style="color: #76b900; font-weight: 700;">Automotive Thin-Film Deposition <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> Thin-Film Masterclass
    </div>
    <h1>Automotive Thin-Film Deposition</h1>
    <p>7-level masterclass exploring ALD high-k gate dielectrics, HiPIMS thick metal sputtering, Stoney film stress management, Gc > 5 J/m² adhesion, and area-selective ALD.</p>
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
                <h3>Automotive Thin-Film Deposition Technologies (PVD, CVD, ALD)</h3>
                <p>Physical vapor deposition transfers material from a solid or liquid source directly onto the wafer through line-of-sight transport, chemical vapor deposition builds films through a chemical reaction occurring at the wafer surface, and atomic layer deposition grows films one self-limiting atomic layer at a time through sequential precursor exposure.</p>
                <p>Automotive thin-film process selection among these three technologies depends on the specific conformality, thickness control, and throughput requirements each application demands, since PVD offers high throughput but poor conformality in deep features, while ALD offers the best conformality and thickness control at the cost of substantially slower deposition rate.</p>
                <ul>
                    <li><strong>Three Distinct Deposition Mechanisms:</strong> PVD transfers material line-of-sight, CVD reacts chemically at the surface, ALD grows one self-limiting atomic layer at a time through sequential exposure.</li><li><strong>Technology Selection by Requirement:</strong> PVD offers high throughput but poor conformality in deep features; ALD offers best conformality and thickness control at the cost of substantially slower deposition rate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Conformality}_{\text{ALD}} > \text{Conformality}_{\text{CVD}} > \text{Conformality}_{\text{PVD}}, \quad \text{Rate}_{\text{PVD}} > \text{Rate}_{\text{CVD}} > \text{Rate}_{\text{ALD}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Step Coverage and Conformality Across High-Aspect Trenches</h3>
                <p>Step coverage measures how uniformly a deposited film's thickness holds across a trench's sidewalls, bottom, and top opening, with poor step coverage producing a thinner film deep inside a high-aspect-ratio trench than at the more accessible top surface.</p>
                <p>Automotive thin-film qualification for high-aspect-ratio automotive power device trenches specifically validates step coverage at the trench bottom and lower sidewall, since this is where conformality typically degrades most severely, and a film too thin at this specific location can compromise electrical isolation or barrier function precisely where the device structure needs it most.</p>
                <ul>
                    <li><strong>Thickness Uniformity Across Trench Geometry:</strong> Step coverage measures how uniformly film thickness holds across sidewalls, bottom, and top opening, with poor coverage producing thinner film deep in high-aspect trenches.</li><li><strong>Bottom-Sidewall Critical Validation Point:</strong> Conformality typically degrades most severely at the trench bottom and lower sidewall, exactly where insufficient film thickness most threatens isolation or barrier function.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{StepCoverage} = \frac{t_{\text{film,bottom}}}{t_{\text{film,top}}} \times 100\%$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Deposition Rate and Film Thickness Uniformity Standards</h3>
                <p>Deposition rate measures how quickly film thickness accumulates during a process, while uniformity measures how consistently that accumulated thickness holds across the entire wafer, and automotive process qualification tracks both as independent metrics since a recipe can achieve excellent average deposition rate while still exhibiting poor wafer-to-wafer or within-wafer thickness uniformity.</p>
                <p>Automotive thin-film uniformity qualification specifically validates performance at the wafer edge, since edge effects from gas flow dynamics or electromagnetic field distribution near chamber walls commonly produce the largest thickness deviation from the wafer-average value, making edge-specific measurement essential rather than relying on center-point measurement alone to characterize true uniformity.</p>
                <ul>
                    <li><strong>Independent Rate and Uniformity Tracking:</strong> A recipe can achieve excellent average deposition rate while still exhibiting poor thickness uniformity, requiring both metrics tracked separately.</li><li><strong>Edge-Specific Uniformity Validation:</strong> Gas flow or field distribution effects near chamber walls commonly produce the largest thickness deviation at the wafer edge, requiring edge-specific measurement beyond center-point alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$U_{\%} = \frac{t_{\max} - t_{\min}}{2\bar{t}} \times 100\%, \quad \text{measured including wafer edge specifically}$$
            </div>
        </div>
    </div>
    <!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive Thin-Film Deposition Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive thin-film deposition.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>ALD Precursor Pulse Duration (ms)</span><span class="ctrl-val" id="autothinfilm_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autothinfilm_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autothinfilm_l1_c1_val').innerText = this.value + ' %'; updateLab_autothinfilm_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autothinfilm_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autothinfilm_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autothinfilm_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_autothinfilm_1();">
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
                <div class="ro-label">Trench Conformality (%)</div>
                <div class="ro-val" id="autothinfilm_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autothinfilm_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autothinfilm_l1_q1">
            <div class="quiz-q-text">Why would a process engineer choose ALD over PVD for a deep, high-aspect-ratio automotive power device feature despite ALD's much slower deposition rate?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l1_q1', 0)">A) ALD offers the best conformality and thickness control, while PVD offers high throughput but poor conformality in deep features</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l1_q1', 1)">B) PVD always achieves better conformality than ALD regardless of feature aspect ratio</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l1_q1', 2)">C) ALD and PVD always produce identical conformality and deposition rate for any feature geometry</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l1_q1', 3)">D) Deposition rate has no relationship to which technology is appropriate for a given feature geometry</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothinfilm_l1_q2">
            <div class="quiz-q-text">Why must automotive thin-film qualification specifically validate step coverage at the trench bottom and lower sidewall rather than only at the top opening?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l1_q2', 0)">A) Conformality typically degrades most severely at the trench bottom and lower sidewall, exactly where insufficient thickness most threatens isolation or barrier function</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l1_q2', 1)">B) Film thickness is always identical at the trench bottom and the top opening regardless of aspect ratio</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l1_q2', 2)">C) Step coverage degradation only ever occurs at the top opening, never at the trench bottom</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l1_q2', 3)">D) Trench bottom thickness has no relationship to the device's electrical isolation or barrier performance</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothinfilm_l1_q3">
            <div class="quiz-q-text">Why does automotive thin-film uniformity qualification specifically validate performance at the wafer edge rather than relying on center-point measurement alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l1_q3', 0)">A) Edge effects from gas flow dynamics or field distribution near chamber walls commonly produce the largest thickness deviation from the wafer average</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l1_q3', 1)">B) Thickness deviation from the wafer average is always largest precisely at the wafer center, never at the edge</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l1_q3', 2)">C) Wafer edge thickness is always identical to center thickness regardless of chamber gas flow or field effects</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l1_q3', 3)">D) Center-point measurement always fully captures the true uniformity behavior across the entire wafer</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive Thin-Film Deposition Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Thin-Film Deposition at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautofilm91_name" placeholder="Enter your full name">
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
                <h3>High-k Dielectrics (HfO2, ZrO2, Al2O3) by Atomic Layer Deposition</h3>
                <p>Hafnium oxide, zirconium oxide, and aluminum oxide each offer a dielectric constant substantially higher than silicon dioxide, enabling a physically thicker gate dielectric layer to achieve the same effective electrical thickness a much thinner silicon dioxide layer would provide, which reduces gate leakage current for a given capacitance target.</p>
                <p>Automotive high-k ALD qualification validates the specific crystalline phase the deposited film actually forms, since HfO2 in particular can crystallize into multiple different phases with substantially different dielectric constants, meaning achieving the target high-k benefit depends on controlling which phase actually forms, not merely depositing the correct chemical composition.</p>
                <ul>
                    <li><strong>High-k Leakage Reduction Benefit:</strong> HfO2/ZrO2/Al2O3's higher dielectric constant enables a physically thicker layer at the same effective electrical thickness, reducing gate leakage for a given capacitance target.</li><li><strong>Phase-Dependent Dielectric Constant:</strong> HfO2 can crystallize into multiple phases with substantially different dielectric constants, so achieving the target benefit depends on controlling crystalline phase, not just chemical composition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$EOT = t_{\text{high-k}} \cdot \frac{k_{\text{SiO}_2}}{k_{\text{high-k}}}, \quad k_{\text{high-k}} \text{ depends on actual crystalline phase formed}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Self-Limiting Surface Reactions & Precursor Chemistry (TMA, TEMAH)</h3>
                <p>ALD's self-limiting behavior relies on each precursor exposure saturating available surface reaction sites and then stopping, regardless of how much additional precursor exposure time is provided, a property distinct from CVD's continuous, non-self-terminating growth behavior.</p>
                <p>Automotive ALD qualification using precursors like trimethylaluminum or tetrakis(ethylmethylamino)hafnium validates that this self-limiting saturation behavior actually holds across the full range of process conditions used in production, since a precursor chemistry that behaves ideally self-limiting under laboratory test conditions can exhibit some continuous, CVD-like growth component under certain production temperature or pressure conditions, degrading the thickness control ALD is specifically valued for.</p>
                <ul>
                    <li><strong>Self-Limiting vs CVD-Like Growth:</strong> ALD saturates available reaction sites per exposure regardless of additional exposure time, distinct from CVD's continuous, non-self-terminating growth.</li><li><strong>Production-Condition Saturation Validation:</strong> A precursor behaving ideally self-limiting in lab tests can show some continuous CVD-like growth under certain production conditions, degrading the thickness control ALD is valued for.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{per cycle}} = \text{const}, \text{ independent of exposure time, validated across production conditions}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Dielectric Constant and Equivalent Oxide Thickness (EOT) Control</h3>
                <p>Equivalent oxide thickness expresses any gate dielectric's capacitance in terms of the silicon dioxide thickness that would produce the same capacitance, providing a standardized metric for comparing dielectrics with different dielectric constants on equal electrical footing.</p>
                <p>Automotive EOT qualification validates this metric through direct capacitance-voltage measurement on finished test structures rather than calculating it purely from nominal film thickness and expected dielectric constant, since interfacial layers that commonly form between a high-k film and the underlying silicon can add their own capacitance contribution the nominal calculation alone would not capture.</p>
                <ul>
                    <li><strong>Standardized Electrical Comparison Metric:</strong> EOT expresses any dielectric's capacitance as an equivalent SiO2 thickness, enabling comparison across dielectrics with different dielectric constants on equal footing.</li><li><strong>Direct Measurement Over Nominal Calculation:</strong> Interfacial layers forming between high-k film and silicon add their own capacitance contribution that a nominal thickness-and-k calculation alone would miss, requiring direct C-V measurement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$EOT = \frac{k_{\text{SiO}_2}}{C_{\text{measured}}/A} \quad \text{(derived from direct capacitance measurement, not nominal calculation)}$$
            </div>
        </div>
    </div>
    <!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive Thin-Film Deposition Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive thin-film deposition.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>ALD Cycles Count</span><span class="ctrl-val" id="autothinfilm_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autothinfilm_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autothinfilm_l2_c1_val').innerText = this.value + ' %'; updateLab_autothinfilm_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autothinfilm_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autothinfilm_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autothinfilm_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_autothinfilm_2();">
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
                <div class="ro-label">EOT Equivalent Thickness (nm)</div>
                <div class="ro-val" id="autothinfilm_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autothinfilm_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autothinfilm_l2_q1">
            <div class="quiz-q-text">Why does achieving the intended high-k dielectric benefit from HfO2 depend on more than just depositing the correct chemical composition?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l2_q1', 0)">A) HfO2 can crystallize into multiple different phases with substantially different dielectric constants, so controlling which phase forms is essential</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l2_q1', 1)">B) HfO2 always crystallizes into exactly one phase regardless of deposition conditions</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l2_q1', 2)">C) Dielectric constant is always identical across every possible crystalline phase of HfO2</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l2_q1', 3)">D) Chemical composition alone always fully determines the resulting dielectric constant with no phase dependence</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothinfilm_l2_q2">
            <div class="quiz-q-text">Why must ALD self-limiting saturation behavior be validated specifically under production process conditions, not just laboratory test conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l2_q2', 0)">A) A precursor behaving ideally self-limiting in lab tests can show some continuous CVD-like growth under certain production temperature or pressure conditions</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l2_q2', 1)">B) Self-limiting behavior is always guaranteed to be identical across any temperature or pressure condition</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l2_q2', 2)">C) Laboratory test conditions always perfectly replicate every possible production process condition</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l2_q2', 3)">D) CVD-like continuous growth behavior can never actually occur in any ALD precursor chemistry</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothinfilm_l2_q3">
            <div class="quiz-q-text">Why does automotive EOT qualification rely on direct capacitance-voltage measurement rather than calculating EOT purely from nominal film thickness and expected dielectric constant?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l2_q3', 0)">A) Interfacial layers that commonly form between a high-k film and the underlying silicon add their own capacitance contribution the nominal calculation would not capture</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l2_q3', 1)">B) Nominal thickness and dielectric constant calculations always exactly match the real measured capacitance</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l2_q3', 2)">C) Interfacial layers between high-k film and silicon never actually form during real gate stack processing</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l2_q3', 3)">D) Direct capacitance-voltage measurement and nominal calculation always produce identical EOT results</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive Thin-Film Deposition Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Thin-Film Deposition at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautofilm92_name" placeholder="Enter your full name">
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
                <h3>Diffusion Barriers (TaN, TiN, Ru) by Sputtering and ALD</h3>
                <p>Tantalum nitride, titanium nitride, and ruthenium each function as diffusion barriers preventing copper interconnect metal from diffusing into surrounding dielectric material, a failure mode that would otherwise degrade both the dielectric's insulating properties and the copper's own conductivity.</p>
                <p>Automotive barrier material selection and deposition technique choice between sputtering and ALD depends on the specific interconnect dimension, since sputtered barriers at very narrow interconnect widths struggle to maintain adequate conformal thickness at the feature sidewall, making ALD's superior conformality increasingly necessary as interconnect dimensions shrink even though sputtering remains adequate and more cost-effective at larger dimensions.</p>
                <ul>
                    <li><strong>Copper-Dielectric Diffusion Prevention:</strong> TaN, TiN, and Ru each block copper diffusion into surrounding dielectric, a failure mode that would degrade both dielectric insulation and copper conductivity.</li><li><strong>Dimension-Driven Technique Selection:</strong> Sputtering struggles with conformal sidewall thickness at very narrow widths, making ALD increasingly necessary as dimensions shrink, while sputtering remains adequate and cheaper at larger dimensions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{barrier,sidewall}}(\text{sputtering}) \downarrow \text{sharply as feature width} \downarrow, \quad t_{\text{barrier,sidewall}}(\text{ALD}) \text{ stays conformal}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Copper Drift and Void Prevention Under High Electric Fields</h3>
                <p>Copper ions can migrate through a diffusion barrier under sustained high electric field stress if the barrier's own defect density or thickness proves inadequate, a failure mode called copper drift that can eventually create a conductive path through the barrier into the surrounding dielectric.</p>
                <p>Automotive barrier reliability qualification validates copper drift resistance specifically under the electric field magnitudes and durations representative of automotive interconnect operating conditions, since a barrier qualified only under lower-field or shorter-duration test conditions than automotive operation actually presents would provide an incomplete picture of real field reliability.</p>
                <ul>
                    <li><strong>Field-Driven Copper Migration Risk:</strong> Inadequate barrier defect density or thickness allows copper ions to migrate under sustained high field stress, eventually creating a conductive path through the barrier.</li><li><strong>Representative-Condition Validation Requirement:</strong> Testing must use field magnitudes and durations representative of actual automotive operation, since lower-field or shorter-duration tests provide an incomplete reliability picture.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$t_{\text{drift onset}} = f(E_{\text{field}}, t_{\text{barrier defect density}}), \quad \text{validated at automotive-representative } E_{\text{field}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>Microstructure and Grain Boundary Diffusion Stuffer Effects</h3>
                <p>Diffusion barrier films are not perfectly continuous crystalline structures but contain grain boundaries between individual crystal grains, and copper or other diffusing species can transport preferentially along these grain boundaries far faster than through the bulk crystal grains themselves.</p>
                <p>Automotive barrier microstructure qualification validates grain boundary density and the specific effectiveness of any dopant deliberately added to 'stuff' or block these grain boundary diffusion paths, since a barrier film's overall diffusion resistance depends heavily on how well these specific fast-diffusion pathways are controlled, not merely on the bulk material's own inherent diffusion resistance.</p>
                <ul>
                    <li><strong>Grain-Boundary Fast-Diffusion Pathway:</strong> Diffusing species transport preferentially along grain boundaries between crystal grains, far faster than through the bulk crystal grains themselves.</li><li><strong>Stuffer-Dopant Effectiveness Validation:</strong> Overall barrier diffusion resistance depends heavily on how well grain boundary pathways are controlled via stuffer dopants, not merely on bulk material diffusion resistance alone.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$D_{\text{effective}} = D_{\text{bulk}} \cdot (1-f_{\text{gb}}) + D_{\text{grain boundary}} \cdot f_{\text{gb}}, \quad D_{\text{grain boundary}} \gg D_{\text{bulk}}$$
            </div>
        </div>
    </div>
    <!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive Thin-Film Deposition Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive thin-film deposition.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Barrier Thickness (nm)</span><span class="ctrl-val" id="autothinfilm_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autothinfilm_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autothinfilm_l3_c1_val').innerText = this.value + ' %'; updateLab_autothinfilm_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autothinfilm_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autothinfilm_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autothinfilm_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_autothinfilm_3();">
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
                <div class="ro-label">Cu Diffusion Suppression (%)</div>
                <div class="ro-val" id="autothinfilm_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autothinfilm_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autothinfilm_l3_q1">
            <div class="quiz-q-text">Why does ALD become increasingly necessary over sputtering for diffusion barrier deposition as interconnect dimensions shrink?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l3_q1', 0)">A) Sputtered barriers at very narrow interconnect widths struggle to maintain adequate conformal thickness at the feature sidewall</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l3_q1', 1)">B) Sputtering always provides better sidewall conformality than ALD regardless of feature width</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l3_q1', 2)">C) ALD and sputtering always provide identical sidewall conformality at any interconnect dimension</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l3_q1', 3)">D) Interconnect dimension has no relationship to which barrier deposition technique provides adequate conformality</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothinfilm_l3_q2">
            <div class="quiz-q-text">Why must automotive barrier reliability qualification validate copper drift resistance under field magnitudes and durations representative of actual automotive operating conditions?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l3_q2', 0)">A) A barrier qualified only under lower-field or shorter-duration test conditions than automotive operation presents would provide an incomplete picture of real field reliability</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l3_q2', 1)">B) Copper drift resistance is always identical regardless of the electric field magnitude or test duration applied</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l3_q2', 2)">C) Testing at lower field magnitudes or shorter durations always fully predicts behavior at higher fields or longer durations</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l3_q2', 3)">D) Electric field magnitude and test duration have no relationship to copper drift onset time</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothinfilm_l3_q3">
            <div class="quiz-q-text">Why does a diffusion barrier film's overall diffusion resistance depend heavily on how well grain boundary pathways are controlled, not just the bulk material's own resistance?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l3_q3', 0)">A) Diffusing species transport preferentially along grain boundaries far faster than through the bulk crystal grains themselves</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l3_q3', 1)">B) Grain boundaries always transport diffusing species more slowly than the bulk crystal grains</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l3_q3', 2)">C) Grain boundary diffusion pathways have no relationship to a barrier film's overall effective diffusion resistance</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l3_q3', 3)">D) Bulk material diffusion resistance alone always fully determines the barrier film's total effectiveness</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive Thin-Film Deposition Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Thin-Film Deposition at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautofilm93_name" placeholder="Enter your full name">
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
                <h3>Automotive Thick Dielectric Passivation (SiO2, SiNx, Polyimide)</h3>
                <p>Thick passivation layers protect the finished chip from mechanical damage, moisture ingress, and contamination during packaging and field use, with silicon dioxide, silicon nitride, and polyimide each offering different combinations of mechanical toughness, moisture barrier performance, and processing compatibility.</p>
                <p>Automotive passivation stack qualification frequently combines multiple passivation materials in sequence rather than relying on a single material alone, since no single passivation material simultaneously optimizes mechanical toughness, moisture barrier performance, and stress compatibility with the underlying metal and dielectric layers to the degree a layered combination can achieve.</p>
                <ul>
                    <li><strong>Multi-Function Protection Role:</strong> Passivation protects against mechanical damage, moisture ingress, and contamination, with SiO2/SiNx/polyimide each offering different toughness, moisture barrier, and processing tradeoffs.</li><li><strong>Layered-Stack Optimization:</strong> No single passivation material simultaneously optimizes toughness, moisture barrier, and stress compatibility, motivating combined multi-material stacks over a single-material approach.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Protection}_{\text{stack}} > \max\left(\text{Protection}_{\text{SiO}_2}, \text{Protection}_{\text{SiN}_x}, \text{Protection}_{\text{polyimide}}\right) \text{ individually}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Film Stress Management to Prevent Wafer Bow and Cracking</h3>
                <p>Deposited thin films carry intrinsic stress, either tensile or compressive, that accumulates across multiple process layers and can cause the entire wafer to bow if the stress is not balanced, with sufficiently severe stress potentially cracking the film or even the underlying wafer itself.</p>
                <p>Automotive film stress qualification validates stress not just for an individual layer in isolation but for the cumulative stress state across the entire film stack present at any given point in the fabrication sequence, since a single layer's stress might be acceptable on its own while still pushing the cumulative stack stress beyond the wafer's tolerance once combined with all previously deposited layers.</p>
                <ul>
                    <li><strong>Accumulating Stress Across Layers:</strong> Intrinsic tensile or compressive stress from each deposited film accumulates across the process sequence, risking wafer bow or cracking if not balanced.</li><li><strong>Cumulative Stack Validation:</strong> An individually acceptable layer stress can still push cumulative stack stress beyond wafer tolerance once combined with all previously deposited layers, requiring stack-level, not layer-level, validation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\sigma_{\text{cumulative}} = \sum_{i=1}^{N} \sigma_i \cdot t_i, \quad \text{validated against wafer tolerance at every process point, not just final stack}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Moisture and Mobile Ion (Na+, K+) Permeability Limits</h3>
                <p>Sodium and potassium mobile ions, if they penetrate through passivation and into the active device region, drift under applied electric field and can shift threshold voltage or induce leakage current, a contamination mechanism distinct from moisture ingress even though both represent passivation permeability failures.</p>
                <p>Automotive passivation permeability qualification tests mobile ion blocking and moisture blocking as separate performance requirements, since a passivation stack effective at blocking moisture molecules does not automatically block the smaller, differently-transporting sodium and potassium ions equally well, requiring both permeability pathways to be independently validated.</p>
                <ul>
                    <li><strong>Two Distinct Contamination Pathways:</strong> Mobile ion drift under electric field and moisture ingress represent distinct passivation permeability failure mechanisms, despite both being permeability-related.</li><li><strong>Independent Permeability Validation:</strong> A passivation stack effective against moisture does not automatically block mobile ions equally well, requiring both pathways to be tested as separate performance requirements.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Permeability}_{\text{moisture}} \ne \text{Permeability}_{\text{Na+/K+}} \quad \text{(independently validated)}$$
            </div>
        </div>
    </div>
    <!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive Thin-Film Deposition Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive thin-film deposition.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>PECVD RF Power Ratio</span><span class="ctrl-val" id="autothinfilm_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autothinfilm_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autothinfilm_l4_c1_val').innerText = this.value + ' %'; updateLab_autothinfilm_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autothinfilm_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autothinfilm_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autothinfilm_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_autothinfilm_4();">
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
                <div class="ro-label">Dielectric Film Stress (MPa)</div>
                <div class="ro-val" id="autothinfilm_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autothinfilm_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autothinfilm_l4_q1">
            <div class="quiz-q-text">Why does automotive passivation stack qualification frequently combine multiple materials rather than relying on a single passivation material alone?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l4_q1', 0)">A) No single passivation material simultaneously optimizes mechanical toughness, moisture barrier performance, and stress compatibility to the degree a layered combination can achieve</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l4_q1', 1)">B) A single passivation material always provides better protection than any combination of multiple materials</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l4_q1', 2)">C) Mechanical toughness and moisture barrier performance are always perfectly correlated in any single material</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l4_q1', 3)">D) Combining multiple passivation materials always degrades overall protection compared to using one material alone</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothinfilm_l4_q2">
            <div class="quiz-q-text">Why must automotive film stress qualification validate the cumulative stress state across the entire film stack, not just each individual layer in isolation?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l4_q2', 0)">A) A single layer's stress might be acceptable on its own while still pushing the cumulative stack stress beyond the wafer's tolerance once combined with previously deposited layers</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l4_q2', 1)">B) Individual layer stress always sums to exactly zero regardless of how many layers are deposited</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l4_q2', 2)">C) Cumulative stack stress is always identical to the stress of just the single most recently deposited layer</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l4_q2', 3)">D) Validating individual layers alone always fully predicts the behavior of the complete film stack</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothinfilm_l4_q3">
            <div class="quiz-q-text">Why must mobile ion blocking and moisture blocking be validated as separate passivation performance requirements rather than assuming one implies the other?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l4_q3', 0)">A) A passivation stack effective at blocking moisture molecules does not automatically block the smaller, differently-transporting sodium and potassium ions equally well</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l4_q3', 1)">B) Moisture molecules and mobile ions always transport through passivation materials via exactly the same mechanism</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l4_q3', 2)">C) A stack that blocks moisture always automatically and completely blocks mobile ions as well</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l4_q3', 3)">D) Mobile ion blocking and moisture blocking are always perfectly correlated with no independent variation possible</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive Thin-Film Deposition Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Thin-Film Deposition at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautofilm94_name" placeholder="Enter your full name">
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
                <h3>Thick Metal PVD (&gt;5 µm Cu, Al) for Automotive Power Routing</h3>
                <p>Automotive power routing requires metal interconnect layers substantially thicker than 5 micrometers to carry the high current automotive power devices demand without excessive resistive voltage drop or electromigration risk, a thickness target that introduces deposition uniformity and stress management challenges beyond what standard thin-film logic interconnect faces.</p>
                <p>Automotive thick metal PVD qualification validates that deposition rate uniformity holds consistently throughout the entire extended deposition time thick metal requires, since a sputtering target's erosion profile gradually changes over its service life, meaning a deposition rate uniformity validated early in a target's life cannot automatically be assumed to persist unchanged as the target erodes further through continued extended thick-metal depositions.</p>
                <ul>
                    <li><strong>High-Current Thickness Requirement:</strong> Power routing needs metal thickness above 5µm to carry high current without excessive resistive drop or electromigration risk, beyond standard logic interconnect thickness.</li><li><strong>Target-Erosion-Driven Uniformity Drift:</strong> A sputtering target's erosion profile changes over its service life, so uniformity validated early cannot be assumed to persist unchanged through continued extended thick-metal depositions.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$U_{\%}(\text{target age } T_1) \ne U_{\%}(\text{target age } T_2) \quad \text{for } T_1 \ne T_2, \text{ validated across target lifetime}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>High-Power Impulse Magnetron Sputtering (HiPIMS)</h3>
                <p>HiPIMS delivers extremely high instantaneous power density in brief pulses rather than continuous sputtering power, generating a much higher fraction of ionized sputtered material than conventional sputtering, which improves film density and step coverage into trench and via features.</p>
                <p>Automotive HiPIMS qualification for thick metal or barrier applications validates that the pulsed power delivery does not introduce thermal cycling stress on the sputtering target itself beyond what the target material can sustain over its intended service life, since the extreme instantaneous power density characteristic of HiPIMS operation, while beneficial for film properties, also subjects the target to more severe thermal transients than continuous sputtering power delivery would.</p>
                <ul>
                    <li><strong>High-Ionization-Fraction Film Benefit:</strong> Brief extreme-power pulses generate a much higher ionized sputtered material fraction than conventional sputtering, improving film density and trench/via step coverage.</li><li><strong>Target Thermal Cycling Stress Risk:</strong> The extreme instantaneous power density beneficial for film properties also subjects the target to more severe thermal transients than continuous sputtering, requiring target lifetime validation.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{IonFraction}_{\text{HiPIMS}} \gg \text{IonFraction}_{\text{conventional sputtering}}, \quad \text{ThermalCyclingStress}_{\text{target,HiPIMS}} > \text{ThermalCyclingStress}_{\text{target,conventional}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Texture ({111} Orientation) and Thermal Stress Relief</h3>
                <p>Deposited metal films develop a preferred crystallographic texture, with {111}-oriented grains in copper interconnect specifically favored because this orientation exhibits superior electromigration resistance compared to other possible grain orientations present in a less textured film.</p>
                <p>Automotive copper interconnect qualification validates texture strength specifically because a film's percentage of {111}-oriented grains directly correlates with its measured electromigration lifetime, making texture control a reliability-relevant process parameter rather than merely a microstructural characterization detail of academic interest alone.</p>
                <ul>
                    <li><strong>Orientation-Dependent Electromigration Resistance:</strong> {111}-oriented copper grains exhibit superior electromigration resistance compared to other possible grain orientations in a less textured film.</li><li><strong>Texture as Reliability Parameter:</strong> The percentage of {111}-oriented grains directly correlates with measured electromigration lifetime, making texture control reliability-relevant, not merely a microstructural detail.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{EMLifetime} \propto f_{\{111\}} \quad \text{(fraction of } \{111\}\text{-textured grains)}$$
            </div>
        </div>
    </div>
    <!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive Thin-Film Deposition Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive thin-film deposition.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>HiPIMS Peak Power Density (kW/cm²)</span><span class="ctrl-val" id="autothinfilm_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autothinfilm_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autothinfilm_l5_c1_val').innerText = this.value + ' %'; updateLab_autothinfilm_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autothinfilm_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autothinfilm_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autothinfilm_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_autothinfilm_5();">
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
                <div class="ro-label">Target Metal Ionization (%)</div>
                <div class="ro-val" id="autothinfilm_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autothinfilm_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autothinfilm_l5_q1">
            <div class="quiz-q-text">Why can't thick metal PVD deposition rate uniformity validated early in a sputtering target's life be assumed to persist unchanged throughout the target's service life?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l5_q1', 0)">A) A sputtering target's erosion profile gradually changes over its service life, affecting deposition rate uniformity as it continues to erode</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l5_q1', 1)">B) Sputtering target erosion profile always remains perfectly constant throughout the entire target lifetime</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l5_q1', 2)">C) Deposition rate uniformity has no relationship to how much a sputtering target has eroded</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l5_q1', 3)">D) Early-life uniformity validation always guarantees identical uniformity throughout the entire target lifetime</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothinfilm_l5_q2">
            <div class="quiz-q-text">Why does HiPIMS's extreme instantaneous power density, beneficial for film properties, also require dedicated target lifetime qualification?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l5_q2', 0)">A) The extreme instantaneous power density subjects the target to more severe thermal cycling transients than continuous sputtering power delivery would</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l5_q2', 1)">B) HiPIMS always produces lower thermal stress on the target than conventional continuous sputtering</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l5_q2', 2)">C) Target thermal cycling stress has no relationship to the power delivery profile used during sputtering</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l5_q2', 3)">D) HiPIMS pulsed power delivery never actually introduces any additional stress on the sputtering target</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothinfilm_l5_q3">
            <div class="quiz-q-text">Why is copper interconnect texture control treated as a reliability-relevant process parameter rather than merely a microstructural characterization detail?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l5_q3', 0)">A) The percentage of {111}-oriented grains directly correlates with measured electromigration lifetime</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l5_q3', 1)">B) Grain orientation has no measurable relationship to a copper interconnect's electromigration lifetime</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l5_q3', 2)">C) All grain orientations provide identical electromigration resistance with no meaningful difference</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l5_q3', 3)">D) Texture strength only affects a film's visual appearance, never its electrical reliability behavior</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive Thin-Film Deposition Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Thin-Film Deposition at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautofilm95_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100 Film Adhesion and Delamination Stress Testing</h3>
                <p>Film adhesion testing verifies that deposited layers remain bonded to the underlying material through the full range of mechanical and thermal stress the device experiences across its automotive service life, with delamination representing a catastrophic adhesion failure where layers separate entirely.</p>
                <p>Automotive adhesion qualification validates every interface in the film stack independently, since a multi-layer stack's overall adhesion robustness is only as strong as its weakest individual interface, meaning testing only the stack's overall behavior without isolating individual interfaces could miss a specific weak interface that a combined test's aggregate result would mask.</p>
                <ul>
                    <li><strong>Full-Lifecycle Stress Resistance Requirement:</strong> Adhesion must hold through the full range of mechanical and thermal stress across the automotive service life, with delamination representing catastrophic complete separation.</li><li><strong>Per-Interface Independent Validation:</strong> A multi-layer stack's adhesion is only as strong as its weakest interface, so testing overall stack behavior alone could mask a specific weak interface a combined result would hide.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Adhesion}_{\text{stack}} = \min_{\text{all interfaces}} \left(\text{Adhesion}_{\text{interface}_i}\right)$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>Tape Peel (ASTM D3359) and 4-Point Bend Toughness (Gc &gt; 5 J/m²)</h3>
                <p>Tape peel testing provides a simple qualitative pass/fail adhesion screen by applying and removing adhesive tape across a scored grid pattern, while four-point bend testing provides a quantitative fracture toughness measurement expressed as critical strain energy release rate, two complementary techniques serving different qualification purposes.</p>
                <p>Automotive film adhesion qualification uses tape peel testing for rapid production-line screening given its simplicity and speed, while reserving four-point bend toughness measurement for detailed process development and failure investigation work, since the quantitative Gc value this more involved technique provides enables direct numerical comparison between process variants that the qualitative tape peel pass/fail result alone cannot support.</p>
                <ul>
                    <li><strong>Qualitative Screen vs Quantitative Measurement:</strong> Tape peel gives a simple pass/fail adhesion screen; four-point bend gives a quantitative fracture toughness value, serving different qualification purposes.</li><li><strong>Complementary Use-Case Roles:</strong> Tape peel suits rapid production screening given its speed; four-point bend's quantitative Gc enables direct numerical comparison between process variants during development.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$G_c > 5\ \text{J/m}^2 \quad \text{(quantitative threshold, complementing tape peel's qualitative pass/fail)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Part Average Testing for Dielectric Defect In-Line Metrology</h3>
                <p>In-line dielectric defect metrology detects pinholes, particles, and other localized defects in deposited dielectric films that could eventually grow into a reliability-threatening leakage path or breakdown site, screening for these defects before the wafer proceeds further through the fabrication sequence.</p>
                <p>Automotive PAT for dielectric defects flags wafers whose defect count is statistically elevated relative to the lot population even when the absolute defect count still falls within an acceptable spec limit, since a wafer with an elevated but still-passing defect count may indicate a developing deposition tool condition that will produce an actual spec-exceeding failure on a subsequent wafer if left uncorrected.</p>
                <ul>
                    <li><strong>Pre-Propagation Defect Screening:</strong> In-line metrology detects pinholes, particles, and localized defects before they can grow into reliability-threatening leakage paths or breakdown sites later in the process.</li><li><strong>Lot-Relative Outlier Flagging:</strong> Wafers with statistically elevated but still-passing defect counts are flagged, since this may indicate a developing tool condition that would exceed spec on a subsequent wafer if uncorrected.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Flag}(\text{wafer}_i) \Leftarrow \text{DefectCount}_i > \bar{\text{DefectCount}}_{\text{lot}} + k\sigma_{\text{lot}}$$
            </div>
        </div>
    </div>
    <!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive Thin-Film Deposition Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive thin-film deposition.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Adhesion Promoter Pre-Treatment</span><span class="ctrl-val" id="autothinfilm_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autothinfilm_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autothinfilm_l6_c1_val').innerText = this.value + ' %'; updateLab_autothinfilm_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autothinfilm_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autothinfilm_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autothinfilm_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_autothinfilm_6();">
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
                <div class="ro-label">Critical Adhesion Energy Gc (J/m²)</div>
                <div class="ro-val" id="autothinfilm_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autothinfilm_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autothinfilm_l6_q1">
            <div class="quiz-q-text">Why must automotive adhesion qualification validate every interface in a multi-layer film stack independently rather than only testing the stack's overall adhesion behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l6_q1', 0)">A) A multi-layer stack's overall adhesion robustness is only as strong as its weakest individual interface, which an aggregate test could mask</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l6_q1', 1)">B) Every interface in a film stack always exhibits exactly identical adhesion strength with no variation</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l6_q1', 2)">C) Testing only the overall stack behavior always reveals every individual interface's specific weakness</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l6_q1', 3)">D) The weakest interface in a stack has no bearing on the stack's overall adhesion performance</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothinfilm_l6_q2">
            <div class="quiz-q-text">Why does automotive film adhesion qualification use tape peel testing for production screening but reserve four-point bend toughness measurement for process development work?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l6_q2', 0)">A) Tape peel's simplicity and speed suit rapid production screening, while four-point bend's quantitative Gc value enables numerical comparison between process variants during development</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l6_q2', 1)">B) Tape peel and four-point bend testing always provide exactly the same type and quality of information</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l6_q2', 2)">C) Four-point bend testing is always faster and simpler than tape peel testing for any application</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l6_q2', 3)">D) Production screening always requires the most detailed quantitative fracture toughness measurement available</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothinfilm_l6_q3">
            <div class="quiz-q-text">Why does dielectric defect PAT flag a wafer whose defect count is statistically elevated relative to its lot even when the absolute count still passes the spec limit?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l6_q3', 0)">A) An elevated but still-passing defect count may indicate a developing deposition tool condition that will produce an actual spec-exceeding failure on a subsequent wafer if uncorrected</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l6_q3', 1)">B) A statistically elevated defect count that still passes spec always guarantees no underlying tool issue exists</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l6_q3', 2)">C) Defect count trends across a lot have no diagnostic value beyond the individual wafer's own pass/fail result</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l6_q3', 3)">D) Tool condition issues can only ever be detected after a wafer has already failed its spec limit</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive Thin-Film Deposition AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Thin-Film Deposition at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautofilm96_name" placeholder="Enter your full name">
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
                <h3>Sub-Nanometer 2D Material Deposition for GAA Transistors</h3>
                <p>Gate-all-around nanosheet transistors require certain functional layers deposited at sub-nanometer thickness precision, a regime where conventional thin-film deposition techniques developed for much thicker films struggle to provide the atomic-level thickness and uniformity control these advanced structures demand.</p>
                <p>Automotive sub-nanometer deposition qualification for GAA structures validates thickness control using metrology techniques with atomic-scale resolution, since standard thickness metrology adequate for conventional thin-film thickness ranges lacks the precision needed to meaningfully characterize or qualify deposition control at the sub-nanometer scale these advanced transistor architectures require.</p>
                <ul>
                    <li><strong>Atomic-Scale Thickness Precision Requirement:</strong> GAA nanosheet functional layers at sub-nanometer thickness demand control precision beyond what conventional thin-film techniques developed for thicker films provide.</li><li><strong>Atomic-Resolution Metrology Necessity:</strong> Standard thickness metrology adequate for conventional thin-film ranges lacks the precision to meaningfully qualify sub-nanometer-scale deposition control these structures require.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Resolution}_{\text{required,sub-nm deposition}} \ll \text{Resolution}_{\text{standard thin-film metrology}}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Atomic-Scale Selective Deposition (AS-ALD)</h3>
                <p>Atomic-scale selective ALD deposits material onto one specific surface chemistry while actively avoiding deposition on an adjacent, different surface chemistry present on the same wafer, achieving area-selective growth without requiring a separate masking and patterning step.</p>
                <p>Automotive AS-ALD qualification validates selectivity specifically at the boundary between the two different surface chemistries, since this boundary region is where unwanted nucleation on the non-growth surface most commonly first appears, making boundary-specific inspection essential rather than relying on bulk-area selectivity measurement alone to confirm the process achieves genuinely clean area-selective growth.</p>
                <ul>
                    <li><strong>Mask-Free Selective Growth:</strong> AS-ALD deposits on one surface chemistry while avoiding an adjacent different chemistry, achieving area-selective growth without a separate masking and patterning step.</li><li><strong>Boundary-Specific Selectivity Validation:</strong> Unwanted nucleation on the non-growth surface most commonly first appears at the chemistry boundary, requiring boundary-specific inspection beyond bulk-area selectivity measurement.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Selectivity}_{\text{boundary}} \le \text{Selectivity}_{\text{bulk area}} \quad \text{(boundary is the first-failure location, requiring dedicated validation)}$$
            </div>
        </div>
        <div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>Automotive Thin-Film Distinguished Fellow Honors</h3>
                <p>Fellow-level recognition in automotive thin-film engineering is reserved for contributors whose deposition technology, barrier material, or passivation stack innovation has been adopted across multiple automotive product generations with demonstrated, sustained reduction in film-related defect escapes or reliability failures.</p>
                <p>Candidates are evaluated on whether their contribution's benefit held up as thin-film applications scaled from standard interconnect dielectrics toward high-k gate stacks, thick power-routing metal, and sub-nanometer GAA-era deposition, not merely whether it solved the specific film challenge present at the time of its original introduction.</p>
                <ul>
                    <li><strong>Automotive Thin-Film Distinguished Fellow Honors:</strong> Capstone recognition for contributions with sustained, cross-generation reduction in film-related defect escapes or reliability failures.</li><li><strong>Scaling-Diversity Durability Criterion:</strong> Judged on benefit holding up as applications scaled from standard interconnect toward high-k gate stacks, thick power metal, and sub-nanometer GAA deposition, not just original-era performance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fellow Score} = \sum_{p=1}^{P} w_p \cdot \Delta(\text{DefectEscapes})_p \cdot \text{ApplicationDomainsSpanned}_p$$
            </div>
        </div>
    </div>
    <!-- Lab 7 -->
    <div class="lab-card" id="lab_lvl_7">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L7</div>
            <div class="lab-title">Level 7 Interactive Automotive Thin-Film Deposition Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive thin-film deposition.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>SAM Inhibitor Coverage (%)</span><span class="ctrl-val" id="autothinfilm_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="autothinfilm_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('autothinfilm_l7_c1_val').innerText = this.value + ' %'; updateLab_autothinfilm_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="autothinfilm_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="autothinfilm_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('autothinfilm_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_autothinfilm_7();">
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
                <div class="ro-label">Area-Selective ALD Yield (%)</div>
                <div class="ro-val" id="autothinfilm_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="autothinfilm_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-autothinfilm_l7_q1">
            <div class="quiz-q-text">Why does sub-nanometer thickness control for GAA transistor functional layers require metrology with atomic-scale resolution rather than standard thin-film thickness measurement?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l7_q1', 0)">A) Standard thickness metrology adequate for conventional thin-film thickness ranges lacks the precision needed to characterize sub-nanometer-scale deposition control</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l7_q1', 1)">B) Standard thin-film metrology always provides sufficient resolution for any thickness scale, including sub-nanometer</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l7_q1', 2)">C) Sub-nanometer thickness control has no relationship to the measurement resolution required to qualify it</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l7_q1', 3)">D) Conventional thin-film metrology techniques were originally developed with atomic-scale resolution in mind</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothinfilm_l7_q2">
            <div class="quiz-q-text">Why must AS-ALD selectivity be validated specifically at the boundary between two different surface chemistries, not just within the bulk growth area?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l7_q2', 0)">A) Unwanted nucleation on the non-growth surface most commonly first appears at the chemistry boundary, making this the first-failure location</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l7_q2', 1)">B) Selectivity failures only ever occur deep within the bulk growth area, never at a chemistry boundary</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l7_q2', 2)">C) Bulk-area selectivity measurement always fully captures boundary-region selectivity behavior as well</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l7_q2', 3)">D) The boundary between two surface chemistries has no relationship to where unwanted nucleation might appear</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-autothinfilm_l7_q3">
            <div class="quiz-q-text">What distinguishes Automotive Thin-Film Distinguished Fellow Honors from solving a single generation's film challenge?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('autothinfilm_l7_q3', 0)">A) Candidates are judged on whether their contribution's benefit held up as applications scaled from standard interconnect toward high-k gate stacks, thick power metal, and sub-nanometer GAA deposition</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l7_q3', 1)">B) Fellow honors are awarded automatically to anyone who solves any single thin-film challenge once</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l7_q3', 2)">C) Scaling toward high-k gate stacks, thick power metal, and sub-nanometer deposition has no bearing on Fellow-level recognition</button><button class="quiz-option" onclick="checkQuiz('autothinfilm_l7_q3', 3)">D) The bar for Fellow honors remains identical regardless of how thin-film application requirements evolve</button>
            </div>
            <div class="quiz-explanation" id="exp-autothinfilm_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive Thin-Film Deposition Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Thin-Film Deposition at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautofilm97_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of Automotive Thin-Film Deposition</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-FILM-939-L1-00000000-VERIFIED</div>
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
    "autothinfilm_l1_q1": {
        "correct": 0,
        "exp": "Because conformality in deep features depends heavily on the deposition mechanism, ALD's self-limiting, highly conformal growth is worth its slower rate specifically when PVD's line-of-sight limitation would leave the deep feature under-covered."
    },
    "autothinfilm_l1_q2": {
        "correct": 0,
        "exp": "Because step coverage commonly worsens with depth into a high-aspect-ratio trench, the bottom and lower sidewall represent the most vulnerable location, making targeted validation there essential rather than relying on top-surface measurement alone."
    },
    "autothinfilm_l1_q3": {
        "correct": 0,
        "exp": "Because chamber-related effects near the wafer boundary commonly cause the largest thickness deviations, edge-specific measurement is necessary to catch non-uniformity that center-point measurement alone would miss entirely."
    },
    "autothinfilm_l2_q1": {
        "correct": 0,
        "exp": "Because different crystalline phases of HfO2 carry substantially different dielectric constants, simply depositing the right chemical composition is not enough; the actual phase that forms during processing must also be controlled to achieve the intended high-k benefit."
    },
    "autothinfilm_l2_q2": {
        "correct": 0,
        "exp": "Because production conditions can differ from idealized lab test conditions, a precursor's self-limiting behavior validated only in the lab might not hold in production, where some continuous growth component could creep in and degrade thickness control."
    },
    "autothinfilm_l2_q3": {
        "correct": 0,
        "exp": "Because interfacial layers that form between the high-k film and silicon add a capacitance contribution the nominal thickness-and-k calculation does not account for, direct electrical measurement is needed to capture the true EOT a device actually exhibits."
    },
    "autothinfilm_l3_q1": {
        "correct": 0,
        "exp": "Because sputtering's line-of-sight deposition mechanism struggles to maintain conformal sidewall thickness as features narrow, ALD's superior conformality becomes increasingly necessary at smaller dimensions, even though sputtering remains adequate and cheaper at larger ones."
    },
    "autothinfilm_l3_q2": {
        "correct": 0,
        "exp": "Because copper drift risk depends on actual field magnitude and exposure duration, testing under conditions milder than real automotive operation would not reveal the true reliability margin the barrier actually provides in the field."
    },
    "autothinfilm_l3_q3": {
        "correct": 0,
        "exp": "Because grain boundaries act as fast-diffusion pathways that can bypass the bulk material's inherent resistance, controlling these specific pathways, often via stuffer dopants, is essential to achieving the barrier's overall effective diffusion resistance."
    },
    "autothinfilm_l4_q1": {
        "correct": 0,
        "exp": "Because no single material excels at every required property simultaneously, layering complementary materials lets the stack achieve a combination of toughness, moisture resistance, and stress compatibility that no single material alone could provide."
    },
    "autothinfilm_l4_q2": {
        "correct": 0,
        "exp": "Because stress accumulates across the full sequence of deposited layers, a layer that looks acceptable by itself can still contribute to an unacceptable cumulative stack stress once combined with everything deposited before it, requiring stack-level validation."
    },
    "autothinfilm_l4_q3": {
        "correct": 0,
        "exp": "Because mobile ions and moisture transport through passivation via different mechanisms and at different scales, a stack effective against one does not guarantee effectiveness against the other, requiring both pathways to be independently validated."
    },
    "autothinfilm_l5_q1": {
        "correct": 0,
        "exp": "Because target erosion gradually changes the sputtering source's geometry over its service life, uniformity validated early in that lifetime cannot be assumed to remain unchanged as the target continues to erode through extended production use."
    },
    "autothinfilm_l5_q2": {
        "correct": 0,
        "exp": "Because the brief, extreme power pulses that improve film ionization and density also expose the target to more severe thermal transients than steady continuous power would, target lifetime must be separately validated against this added stress."
    },
    "autothinfilm_l5_q3": {
        "correct": 0,
        "exp": "Because the fraction of {111}-textured grains directly correlates with how long the interconnect resists electromigration failure, texture control becomes a genuine reliability lever, not just an academic microstructural observation."
    },
    "autothinfilm_l6_q1": {
        "correct": 0,
        "exp": "Because the stack's weakest interface determines its overall failure point, a combined test measuring only aggregate behavior could mask a specific weak interface that independent per-interface testing would otherwise reveal."
    },
    "autothinfilm_l6_q2": {
        "correct": 0,
        "exp": "Because tape peel offers a fast, simple qualitative screen suited to high-volume production, while four-point bend provides a detailed quantitative measurement better suited to comparing process variants during development work, each technique serves a distinct qualification purpose."
    },
    "autothinfilm_l6_q3": {
        "correct": 0,
        "exp": "By flagging statistically elevated but still-passing defect counts, PAT catches an early warning sign of a developing tool issue before it progresses into an actual spec-exceeding failure on a later wafer, enabling proactive correction."
    },
    "autothinfilm_l7_q1": {
        "correct": 0,
        "exp": "Because standard metrology was developed for much thicker film ranges, it lacks the precision to meaningfully characterize deposition control at the sub-nanometer scale GAA structures require, demanding atomic-resolution characterization instead."
    },
    "autothinfilm_l7_q2": {
        "correct": 0,
        "exp": "Because unwanted nucleation on the non-growth surface tends to first appear at the boundary between the two chemistries, this specific region requires dedicated inspection rather than relying on a bulk-area selectivity measurement that could miss this localized failure mode."
    },
    "autothinfilm_l7_q3": {
        "correct": 0,
        "exp": "Because thin-film applications have diversified from standard interconnect dielectrics toward high-k gate stacks, thick power routing, and sub-nanometer GAA-era deposition, Fellow-level recognition specifically evaluates whether a contribution's value persisted across that diversification."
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
        "title": "Automotive Thin-Film Deposition Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Thin-Film Deposition at Level 1."
    },
    "2": {
        "title": "Automotive Thin-Film Deposition Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Thin-Film Deposition at Level 2."
    },
    "3": {
        "title": "Automotive Thin-Film Deposition Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Thin-Film Deposition at Level 3."
    },
    "4": {
        "title": "Automotive Thin-Film Deposition Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Thin-Film Deposition at Level 4."
    },
    "5": {
        "title": "Automotive Thin-Film Deposition Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Thin-Film Deposition at Level 5."
    },
    "6": {
        "title": "Automotive Thin-Film Deposition AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Thin-Film Deposition at Level 6."
    },
    "7": {
        "title": "Automotive Thin-Film Deposition Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive Thin-Film Deposition at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautofilm9' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-FILM-939-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_autothinfilm_1() {

                    var c1 = parseFloat(document.getElementById('autothinfilm_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('autothinfilm_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autothinfilm_l1_r1').innerText = res + ' Margin';
                    document.getElementById('autothinfilm_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autothinfilm_2() {

                    var c1 = parseFloat(document.getElementById('autothinfilm_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('autothinfilm_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autothinfilm_l2_r1').innerText = res + ' Margin';
                    document.getElementById('autothinfilm_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autothinfilm_3() {

                    var c1 = parseFloat(document.getElementById('autothinfilm_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('autothinfilm_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autothinfilm_l3_r1').innerText = res + ' Margin';
                    document.getElementById('autothinfilm_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autothinfilm_4() {

                    var c1 = parseFloat(document.getElementById('autothinfilm_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('autothinfilm_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autothinfilm_l4_r1').innerText = res + ' Margin';
                    document.getElementById('autothinfilm_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autothinfilm_5() {

                    var c1 = parseFloat(document.getElementById('autothinfilm_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('autothinfilm_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autothinfilm_l5_r1').innerText = res + ' Margin';
                    document.getElementById('autothinfilm_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autothinfilm_6() {

                    var c1 = parseFloat(document.getElementById('autothinfilm_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('autothinfilm_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autothinfilm_l6_r1').innerText = res + ' Margin';
                    document.getElementById('autothinfilm_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_autothinfilm_7() {

                    var c1 = parseFloat(document.getElementById('autothinfilm_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('autothinfilm_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('autothinfilm_l7_r1').innerText = res + ' Margin';
                    document.getElementById('autothinfilm_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_autothinfilm_1();
    updateLab_autothinfilm_2();
    updateLab_autothinfilm_3();
    updateLab_autothinfilm_4();
    updateLab_autothinfilm_5();
    updateLab_autothinfilm_6();
    updateLab_autothinfilm_7();
    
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
