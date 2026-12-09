<?php
// CFS Automotive MEMS Cap and Hermetic Sealing
// Standalone masterclasses from Level 1 to Level 7, up to Distinguished Industry Fellow.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-adsense-account" content="ca-pub-9945226907839992">
    <title>Automotive MEMS Cap and Hermetic Sealing | CFS Masterclasses (Level 1 to Level 7)</title>
    <meta name="description" content="CFS Automotive MEMS Cap and Hermetic Sealing: comprehensive 7-level masterclasses and interactive simulation laboratories from Level 1 to Level 7 and distinguished industry fellows. 7-level masterclass exploring Al-Ge eutectic bonding, glass-frit sealing, non-evaporable getter (NEG) vacuum sorption (<10⁻³ mbar), TSV cap integration, and >20-year vacuum retention.">
    <link rel="canonical" href="https://www.chipfoundryservices.com/automemscapping.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ChipFoundryServices">
    <meta property="og:title" content="Automotive MEMS Cap and Hermetic Sealing | CFS Masterclasses">
    <meta property="og:description" content="7-level masterclass exploring Al-Ge eutectic bonding, glass-frit sealing, non-evaporable getter (NEG) vacuum sorption (<10⁻³ mbar), TSV cap integration, and >20-year vacuum retention.">
    <meta property="og:url" content="https://www.chipfoundryservices.com/automemscapping.php">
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
        <a href="/materials.php">Materials</a><a href="/devices.php">Devices</a><a href="/transistor.php">Transistors</a><a href="/automemscapping.php" style="color: #76b900; font-weight: 700;">Automotive MEMS Cap and Hermetic Sealing <span class="univ-badge">Active</span></a><a href="/gateengineering.php">Gate Eng</a><a href="/latencyengineering.php">Latency</a><a href="/powerengineering.php">Power</a><a href="/performanceengineering.php">Performance</a><a href="/areareduction.php">Area</a><a href="/costengineering.php">Cost</a><a href="/timetomarket.php">TTM</a><a href="/computing.php">Computing</a><a href="/datascience.php">Data Science</a><a href="/statistics.php">Statistics</a><a href="/materialscience.php">Material Sci</a><a href="/promptengineering.php">Prompt</a><a href="/featureengineering.php">Features</a><a href="/pca.php">PCA</a><a href="/contextengineering.php">Context</a><a href="/memoryengineering.php">Memory</a><a href="/graphengineering.php">Graphs</a><a href="/skillsengineering.php">Skills</a><a href="/harnessengineering.php">Harness</a><a href="/tagengineering.php">Tags</a><a href="/loopengineering.php">Loops</a><a href="/automation.php">Automation</a><a href="/pythonagentfoundry.php">Agent Foundry</a><a href="/waferfoundry.php">Wafer Foundry</a><a href="/linuxprogramming.php">Linux</a><a href="/cprogramming.php">C</a><a href="/cppprogramming.php">C++</a><a href="/pythonprogramming.php">Python</a><a href="/ai.php">AI Univ</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <span>⚡</span> MEMS Capping Masterclass
    </div>
    <h1>Automotive MEMS Cap and Hermetic Sealing</h1>
    <p>7-level masterclass exploring Al-Ge eutectic bonding, glass-frit sealing, non-evaporable getter (NEG) vacuum sorption (<10⁻³ mbar), TSV cap integration, and >20-year vacuum retention.</p>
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
                <h3>Wafer-Level Packaging (WLP) for MEMS Cavities</h3>
                <p>Wafer-level packaging bonds a cap wafer directly over the MEMS device wafer before dicing into individual chips, creating a sealed cavity around each delicate moving structure at the wafer level rather than packaging each die individually afterward.</p>
                <p>This wafer-level approach protects the fragile MEMS mechanical structure from particle contamination and mechanical damage during every subsequent handling step, from dicing through final assembly, since the protective cap is already in place long before the individual die is ever separated from the wafer.</p>
                <ul>
                    <li>Wafer-Level Cavity Sealing: Bonding a cap wafer over the device wafer to create sealed cavities before dicing.</li><li>Pre-Dicing Protection Timing: Protecting each structure at the wafer level rather than packaging individual die afterward.</li><li>Particle/Damage Protection: Protecting the fragile MEMS structure from contamination and damage during subsequent handling.</li><li>Early Cap Placement Advantage: Having the protective cap in place before dicing, unlike individual post-dicing packaging.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Wafer-level capping protects structures before dicing, not after}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.2</div>
                <h3>Cap Wafer Etching & Cavity Clearance Design</h3>
                <p>Cap wafer etching creates the recessed cavity space above each MEMS device that lets the device's moving mechanical structure flex or rotate freely without striking the cap, requiring the etch depth and lateral clearance to be sized precisely to the specific device's expected range of mechanical motion.</p>
                <p>Getting this clearance design wrong in either direction causes a real problem: too little clearance risks the moving structure physically contacting and damaging itself against the cap during normal operation, while excessive clearance wastes cavity volume and can compromise the hermetic seal's mechanical strength.</p>
                <ul>
                    <li>Recessed Motion-Clearance Cavity: Creating recessed cavity space that lets the mechanical structure move freely without striking the cap.</li><li>Device-Specific Sizing: Sizing etch depth and lateral clearance precisely to the specific device's expected motion range.</li><li>Insufficient-Clearance Risk: Risking physical contact and damage from the moving structure against the cap if clearance is too tight.</li><li>Excessive-Clearance Tradeoff: Wasting cavity volume and compromising seal mechanical strength if clearance is too generous.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Cavity clearance must match device motion range precisely in both directions}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 1.3</div>
                <h3>Zero-Defect Hermeticity Standards (MIL-STD-883 / AEC-Q)</h3>
                <p>Zero-defect hermeticity standards like MIL-STD-883 and AEC-Q establish the leak rate threshold a sealed MEMS cavity must meet, since any meaningful gas leakage into or out of the cavity would gradually alter the internal pressure or introduce moisture that degrades the enclosed MEMS device's performance over time.</p>
                <p>Meeting these standards at automotive zero-defect volume requires every single sealed cavity, not a statistical sample, to pass hermeticity verification, since even a rare individual seal failure in a safety-critical MEMS sensor like an accelerometer or gyroscope could compromise that specific vehicle's safety system.</p>
                <ul>
                    <li>Leak-Rate Threshold Standards: Establishing the leak rate threshold a sealed cavity must meet via MIL-STD-883/AEC-Q.</li><li>Pressure/Moisture Degradation Risk: Risking gradual internal pressure change or moisture introduction that degrades device performance.</li><li>Automotive Full-Population Verification: Requiring every single sealed cavity verified, not a statistical sample, at automotive volume.</li><li>Safety-Critical Rare-Failure Consequence: Risking a single rare seal failure compromising a safety-critical sensor's function.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Zero-defect hermeticity requires full-population, not sampled, verification}$$
            </div>
        </div>
    </div><!-- Lab 1 -->
    <div class="lab-card" id="lab_lvl_1">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L1</div>
            <div class="lab-title">Level 1 Interactive Automotive MEMS Cap and Hermetic Sealing Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive mems cap and hermetic sealing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Cap Seal Width (µm)</span><span class="ctrl-val" id="automemscapping_l1_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automemscapping_l1_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automemscapping_l1_c1_val').innerText = this.value + ' %'; updateLab_automemscapping_1();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automemscapping_l1_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automemscapping_l1_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automemscapping_l1_c2_val').innerText = this.value + ' a.u.'; updateLab_automemscapping_1();">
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
                <div class="ro-label">Cavity Helium Leak Rate</div>
                <div class="ro-val" id="automemscapping_l1_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automemscapping_l1_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automemscapping_l1_q1">
            <div class="quiz-q-text">In Automotive MEMS Cap and Hermetic Sealing, what is the primary physical objective of Wafer-Level Packaging (WLP) for MEMS Cavities?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l1_q1', 0)">A) Assuming Foundational Principles & Automotive Silicon Intuition behaves identically regardless of process variation, with no need for margin.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l1_q1', 1)">B) Foundational Principles & Automotive Silicon Intuition exists specifically to prevent failures that would otherwise cascade into every subsystem built on top of it.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l1_q1', 2)">C) Treating Foundational Principles & Automotive Silicon Intuition as a one-time setup step that never needs re-validation after initial qualification.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l1_q1', 3)">D) Relying on vendor datasheet nominal values for Foundational Principles & Automotive Silicon Intuition without any incoming inspection.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l1_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automemscapping_l1_q2">
            <div class="quiz-q-text">What fundamental physical mechanism or chemical conversion governs Cap Wafer Etching & Cavity Clearance Design?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l1_q2', 0)">A) An engineer verifies this by measuring the actual device behavior against the formula's prediction under real, not idealized, operating conditions.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l1_q2', 1)">B) Assuming the formula holds without ever comparing it against a single real measurement.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l1_q2', 2)">C) Measuring only under the easiest operating condition and extrapolating to the rest.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l1_q2', 3)">D) Treating the formula's units as a formality that doesn't need dimensional verification.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l1_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automemscapping_l1_q3">
            <div class="quiz-q-text">Why is rigorous execution of Zero-Defect Hermeticity Standards (MIL-STD-883 / AEC-Q) essential to establishing baseline wafer functionality in Automotive MEMS Cap and Hermetic Sealing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l1_q3', 0)">A) The non-negotiable step is validating this under worst-case conditions before any design is considered production-ready.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l1_q3', 1)">B) Validating only under typical, best-case conditions since worst-case rarely occurs in the field.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l1_q3', 2)">C) Treating a passing simulation as sufficient without any physical confirmation.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l1_q3', 3)">D) Deferring worst-case validation to a future hardware revision instead of the current one.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l1_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(2)">Advance to Level 2 &rarr;</button>
    </div>

    <!-- Certificate 1 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 1 Completed: Automotive MEMS Cap and Hermetic Sealing Automotive Foundations Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MEMS Cap and Hermetic Sealing at Level 1.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomcap91_name" placeholder="Enter your full name">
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
                <h3>Glass-Frit Bonding for Pressure Sensors & Accelerometers</h3>
                <p>Glass-frit bonding seals a cap wafer to a device wafer using a glass-based paste material that melts and flows during a controlled heating step, forming a continuous hermetic ring around the cavity perimeter once it cools and solidifies.</p>
                <p>This bonding method remains popular for pressure sensors and accelerometers specifically because glass-frit's relatively forgiving process window and tolerance for minor surface topography variation make it well-suited to these device types' typical cavity geometries compared to some more process-sensitive bonding alternatives.</p>
                <ul>
                    <li>Melt-and-Flow Sealing: Sealing using a glass-based paste that melts and flows during a controlled heating step.</li><li>Continuous Perimeter Ring: Forming a continuous hermetic ring around the cavity perimeter upon cooling and solidification.</li><li>Pressure Sensor/Accelerometer Suitability: Remaining popular specifically for pressure sensors and accelerometers.</li><li>Process-Window Forgiveness: Offering a relatively forgiving process window and surface topography tolerance.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Glass-frit\'s forgiving process window suits typical sensor cavity geometries}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.2</div>
                <h3>Screen Printing, Thermal Conditioning, and Thermocompression Flow</h3>
                <p>Screen printing applies the glass-frit paste material onto the wafer surface in the precise pattern the eventual bond ring requires, while thermal conditioning then dries and partially cures this printed paste before the final high-temperature bonding step actually fuses it into a solid seal.</p>
                <p>Thermocompression flow during this final bonding step combines applied pressure with elevated temperature to drive the softened glass-frit material to flow and fully fill any microscopic gaps along the bond interface, ensuring the resulting seal has no void or incomplete-fill region that could later become a leak path.</p>
                <ul>
                    <li>Precise Paste Pattern Application: Applying glass-frit paste in the precise pattern the bond ring requires via screen printing.</li><li>Pre-Bond Drying/Partial Cure: Drying and partially curing the printed paste before the final bonding step.</li><li>Combined Pressure-Temperature Flow: Combining applied pressure with elevated temperature to drive material flow.</li><li>Void-Free Fill Assurance: Ensuring the seal has no void or incomplete-fill region that could become a leak path.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Thermocompression flow ensures void-free fill along the bond interface}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 2.3</div>
                <h3>Outgassing and Cavity Pressure Stability (100 to 800 mbar)</h3>
                <p>Outgassing describes residual gas or moisture released from the bonding materials themselves during or after the sealing process, a source of contamination that can alter the sealed cavity's internal pressure and gas composition even when the hermetic seal itself is perfectly leak-free.</p>
                <p>Cavity pressure stability across the 100 to 800 millibar range different MEMS device types require means the sealing process must account for and minimize this outgassing contribution specifically, since a cavity sealed at the correct pressure that then outgasses internally will drift away from its intended target pressure over time.</p>
                <ul>
                    <li>Internal Gas Release Source: Releasing residual gas or moisture from the bonding materials during or after sealing.</li><li>Leak-Independent Contamination: Altering cavity pressure and gas composition even when the hermetic seal is perfectly leak-free.</li><li>Target-Range Pressure Requirement: Requiring stability across the 100-800 millibar range different device types need.</li><li>Post-Seal Drift Risk: Risking pressure drift away from the intended target due to internal outgassing over time.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Outgassing drifts cavity pressure even when the hermetic seal itself is perfect}$$
            </div>
        </div>
    </div><!-- Lab 2 -->
    <div class="lab-card" id="lab_lvl_2">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L2</div>
            <div class="lab-title">Level 2 Interactive Automotive MEMS Cap and Hermetic Sealing Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive mems cap and hermetic sealing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Bond Tool Force (kN)</span><span class="ctrl-val" id="automemscapping_l2_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automemscapping_l2_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automemscapping_l2_c1_val').innerText = this.value + ' %'; updateLab_automemscapping_2();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automemscapping_l2_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automemscapping_l2_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automemscapping_l2_c2_val').innerText = this.value + ' a.u.'; updateLab_automemscapping_2();">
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
                <div class="ro-label">Glass-Frit Seal Integrity (%)</div>
                <div class="ro-val" id="automemscapping_l2_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automemscapping_l2_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automemscapping_l2_q1">
            <div class="quiz-q-text">In a 3-axis capacitive MEMS accelerometer, how is external linear acceleration converted into an electrical voltage signal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l2_q1', 0)">A) Deferring Automotive Functional Systems & Transducer Blocks validation to the next design revision instead of the current one.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l2_q1', 1)">B) Assuming Automotive Functional Systems & Transducer Blocks integrates correctly simply because each piece passed its own isolated test.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l2_q1', 2)">C) Skipping cross-functional review of Automotive Functional Systems & Transducer Blocks since one engineer is already confident in the result.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l2_q1', 3)">D) Getting Automotive Functional Systems & Transducer Blocks right early is what allows every subsequent integration step to proceed without re-litigating foundational assumptions.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l2_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automemscapping_l2_q2">
            <div class="quiz-q-text">How do upstream process conditions and surface preparation directly impact the integration of Screen Printing, Thermal Conditioning, and Thermocompression Flow?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l2_q2', 0)">A) Testing the formula once and treating that single data point as fully conclusive.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l2_q2', 1)">B) Ignoring measurement uncertainty entirely when comparing the result to the formula's prediction.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l2_q2', 2)">C) Assuming the formula applies outside the range it was actually derived or validated for.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l2_q2', 3)">D) The formula is confirmed by tracking how closely measured results track it as conditions are pushed toward the edges of the qualified range.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l2_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automemscapping_l2_q3">
            <div class="quiz-q-text">What contamination control protocol is indispensable during Outgassing and Cavity Pressure Stability (100 to 800 mbar) to safeguard downstream fab processing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l2_q3', 0)">A) Before shipping, engineers must confirm this integrates correctly with every adjacent subsystem, not just in isolation.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l2_q3', 1)">B) Testing each subsystem in isolation and assuming system-level integration will be fine.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l2_q3', 2)">C) Shipping once the most critical subsystem passes, without checking the others.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l2_q3', 3)">D) Assuming integration issues would have already surfaced during earlier development.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l2_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(3)">Advance to Level 3 &rarr;</button>
    </div>

    <!-- Certificate 2 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 2 Completed: Automotive MEMS Cap and Hermetic Sealing Systems & Transducers Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MEMS Cap and Hermetic Sealing at Level 2.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomcap92_name" placeholder="Enter your full name">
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
                <h3>Eutectic Bonding: Al-Ge (428°C), Au-Sn (280°C), Cu-Sn (231°C)</h3>
                <p>Eutectic bonding fuses a cap wafer to a device wafer using a metal alloy combination, aluminum-germanium, gold-tin, or copper-tin, that melts at a specific eutectic composition temperature lower than either pure constituent metal's own individual melting point.</p>
                <p>Each of these three eutectic systems bonds at a different specific temperature, 428°C, 280°C, and 231°C respectively, letting process engineers select whichever eutectic combination best matches the thermal budget constraints the rest of the MEMS device's already-completed structure can tolerate without damage.</p>
                <ul>
                    <li>Lower-Than-Pure-Metal Melting: Melting at a eutectic composition temperature lower than either pure constituent metal's melting point.</li><li>Three Distinct Metal Systems: Offering aluminum-germanium, gold-tin, and copper-tin as three distinct eutectic options.</li><li>Three Distinct Bonding Temperatures: Bonding at 428°C, 280°C, and 231°C respectively for the three systems.</li><li>Thermal-Budget-Matched Selection: Selecting whichever combination matches the thermal budget the completed device can tolerate.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Eutectic temperature choice matches the device\'s own thermal budget limit}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.2</div>
                <h3>Phase Diagrams & Liquid-Phase Solidification Kinetics</h3>
                <p>Phase diagrams for each eutectic metal pair map out exactly which composition and temperature combination produces the lowest-melting-point eutectic point, information that directly guides how precisely the metal layer thicknesses must be deposited to achieve the intended eutectic ratio during bonding.</p>
                <p>Liquid-phase solidification kinetics then govern how the molten eutectic alloy cools and resolidifies into its final solid bonded structure, with cooling rate directly affecting the resulting microstructure's grain size and mechanical properties, since a bond that solidifies too quickly can trap unwanted voids or stress within the solidifying metal.</p>
                <ul>
                    <li>Composition-Temperature Mapping: Mapping exactly which composition and temperature combination produces the eutectic point.</li><li>Layer-Thickness Precision Guidance: Guiding how precisely metal layer thicknesses must be deposited to achieve the right ratio.</li><li>Cooling-Governed Solidification: Governing how the molten alloy cools and resolidifies into its final solid structure.</li><li>Cooling-Rate Microstructure Impact: Affecting grain size and mechanical properties, with too-fast cooling trapping voids or stress.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Phase diagrams guide layer thickness; cooling rate governs microstructure}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 3.3</div>
                <h3>High-Mechanical Strength and Electrical Interconnect Via Seal</h3>
                <p>Eutectic bonds achieve higher mechanical strength than glass-frit seals typically provide, a strength advantage that specifically matters for MEMS devices requiring an electrical interconnect via to pass directly through the seal boundary, since the via itself must maintain both electrical conductivity and hermetic integrity simultaneously at that penetration point.</p>
                <p>Designing this via seal correctly means ensuring the eutectic metal bond surrounding the via maintains continuous hermetic contact all the way around the via's perimeter, since any gap in that surrounding seal, even a microscopic one, would create a leak path exactly at the one location where the cavity boundary is already structurally most vulnerable.</p>
                <ul>
                    <li>Higher Mechanical Strength: Achieving higher mechanical strength than glass-frit seals typically provide.</li><li>Electrical-Via Compatibility: Mattering specifically for devices requiring an electrical interconnect via through the seal boundary.</li><li>Dual Conductivity-Hermeticity Requirement: Maintaining both electrical conductivity and hermetic integrity simultaneously at the via.</li><li>Perimeter Continuity Requirement: Requiring continuous hermetic contact around the via's full perimeter without any gap.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Via seals demand continuous hermetic contact at the structurally weakest point}$$
            </div>
        </div>
    </div><!-- Lab 3 -->
    <div class="lab-card" id="lab_lvl_3">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L3</div>
            <div class="lab-title">Level 3 Interactive Automotive MEMS Cap and Hermetic Sealing Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive mems cap and hermetic sealing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Eutectic Stage Temp (°C)</span><span class="ctrl-val" id="automemscapping_l3_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automemscapping_l3_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automemscapping_l3_c1_val').innerText = this.value + ' %'; updateLab_automemscapping_3();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automemscapping_l3_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automemscapping_l3_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automemscapping_l3_c2_val').innerText = this.value + ' a.u.'; updateLab_automemscapping_3();">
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
                <div class="ro-label">Intermetallic Shear Strength (MPa)</div>
                <div class="ro-val" id="automemscapping_l3_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automemscapping_l3_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automemscapping_l3_q1">
            <div class="quiz-q-text">From a materials science perspective, how do atomic microstructure and crystallographic orientation influence Eutectic Bonding: Al-Ge (428°C), Au-Sn (280°C), Cu-Sn (231°C)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l3_q1', 0)">A) Materials Science, Wide-Bandgap & High-Reliability Integration succeeds precisely when its governing physical constraints are respected throughout the process window, not merely at nominal conditions.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l3_q1', 1)">B) Qualifying Materials Science, Wide-Bandgap & High-Reliability Integration only at typical conditions, ignoring the corners of its process window.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l3_q1', 2)">C) Treating a marginal pass on Materials Science, Wide-Bandgap & High-Reliability Integration as equivalent to a comfortable pass with real margin.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l3_q1', 3)">D) Assuming Materials Science, Wide-Bandgap & High-Reliability Integration constraints scale linearly outside the range they were actually characterized in.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l3_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automemscapping_l3_q2">
            <div class="quiz-q-text">What thermodynamic driving force or kinetic transport mechanism dictates thin-film stability in Phase Diagrams & Liquid-Phase Solidification Kinetics?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l3_q2', 0)">A) Confidence in this relationship comes from repeating the measurement across multiple lots and confirming the formula's prediction holds statistically, not just once.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l3_q2', 1)">B) Trusting a single lot's result as representative of the full production population.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l3_q2', 2)">C) Assuming statistical outliers should simply be discarded rather than investigated.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l3_q2', 3)">D) Treating a formula that fits one process node as automatically valid for the next node.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l3_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automemscapping_l3_q3">
            <div class="quiz-q-text">How are interface state densities and mechanical film stress gradients minimized during High-Mechanical Strength and Electrical Interconnect Via Seal?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l3_q3', 0)">A) Qualifying only the nominal center of the process window and skipping the corners entirely.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l3_q3', 1)">B) Treating a marginal pass at one corner as equivalent to full-range qualification.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l3_q3', 2)">C) Assuming the process window is symmetric without measuring both extremes.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l3_q3', 3)">D) The process window must be qualified across its full corner conditions, not just the nominal center point.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l3_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(4)">Advance to Level 4 &rarr;</button>
    </div>

    <!-- Certificate 3 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 3 Completed: Automotive MEMS Cap and Hermetic Sealing Automotive Materials & Integration Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MEMS Cap and Hermetic Sealing at Level 3.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomcap93_name" placeholder="Enter your full name">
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
                <h3>Direct Fusion and Anodic Bonding (Silicon-to-Glass)</h3>
                <p>Direct fusion bonding joins two silicon surfaces directly without any intermediate bonding layer, relying on van der Waals attraction between two atomically smooth, clean silicon surfaces to form an initial bond that a subsequent anneal strengthens into a permanent covalent connection.</p>
                <p>Anodic bonding instead joins silicon to glass using an applied high voltage across the two materials, driving mobile sodium ions within the glass to migrate away from the bond interface and create a strong electrostatic attraction that pulls the two surfaces into intimate, permanently-bonded contact.</p>
                <ul>
                    <li>Van der Waals Initial Bonding: Relying on van der Waals attraction between smooth, clean silicon surfaces to initiate fusion bonding.</li><li>Anneal-Strengthened Covalent Bond: Strengthening the initial bond into a permanent covalent connection through subsequent anneal.</li><li>Voltage-Driven Ion Migration: Driving mobile sodium ions to migrate away from the bond interface using applied high voltage.</li><li>Electrostatic Attraction Mechanism: Creating a strong electrostatic attraction that pulls silicon and glass into intimate contact.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Fusion bonding uses van der Waals attraction; anodic bonding uses ion migration}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.2</div>
                <h3>Sodium Ion Migration and High-Voltage Electrostatic Clamping</h3>
                <p>Sodium ion migration during anodic bonding specifically depletes mobile sodium ions from the glass region immediately adjacent to the bond interface, leaving behind a region of fixed negative charge that creates the strong electrostatic attraction pulling silicon and glass into intimate contact.</p>
                <p>This electrostatic clamping force must be generated using a high voltage applied specifically across the silicon-glass interface, with the applied voltage magnitude and bonding temperature together determining how quickly and completely the sodium depletion, and therefore the resulting bond strength, develops.</p>
                <ul>
                    <li>Interface-Adjacent Ion Depletion: Depleting mobile sodium ions from the glass region immediately adjacent to the bond interface.</li><li>Fixed Negative Charge Region: Leaving behind a region of fixed negative charge from this depletion.</li><li>High-Voltage Clamping Mechanism: Generating electrostatic clamping force using high voltage applied across the interface.</li><li>Voltage-Temperature Bond Strength Determination: Determining bond strength development speed and completeness via voltage and temperature.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sodium depletion from applied voltage creates the anodic bonding attraction}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 4.3</div>
                <h3>Interface Toughness and Interfacial Micro-Crack Prevention</h3>
                <p>Interface toughness measures how resistant a bonded interface is to crack propagation, a property that directly determines whether a bonded wafer stack survives the mechanical stress of dicing, handling, and the vehicle's lifetime vibration environment without developing a crack along the bond line.</p>
                <p>Preventing interfacial micro-cracks requires controlling residual stress at the bond interface during the bonding process itself, since a bond formed under high residual stress starts its service life already closer to the crack-initiation threshold than a bond formed with carefully minimized residual stress would.</p>
                <ul>
                    <li>Crack-Propagation Resistance Measure: Measuring how resistant a bonded interface is to crack propagation.</li><li>Survival-Determining Property: Directly determining survival of dicing, handling, and lifetime vibration without cracking.</li><li>Bond-Process Stress Control: Requiring controlling residual stress at the interface during the bonding process itself.</li><li>Starting-Point Threshold Proximity: Starting service life closer to the crack-initiation threshold under high residual stress.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Residual stress control during bonding determines crack-initiation proximity}$$
            </div>
        </div>
    </div><!-- Lab 4 -->
    <div class="lab-card" id="lab_lvl_4">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L4</div>
            <div class="lab-title">Level 4 Interactive Automotive MEMS Cap and Hermetic Sealing Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive mems cap and hermetic sealing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Anodic Bias Voltage (V)</span><span class="ctrl-val" id="automemscapping_l4_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automemscapping_l4_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automemscapping_l4_c1_val').innerText = this.value + ' %'; updateLab_automemscapping_4();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automemscapping_l4_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automemscapping_l4_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automemscapping_l4_c2_val').innerText = this.value + ' a.u.'; updateLab_automemscapping_4();">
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
                <div class="ro-label">Electrostatic Pull Force (MPa)</div>
                <div class="ro-val" id="automemscapping_l4_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automemscapping_l4_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automemscapping_l4_q1">
            <div class="quiz-q-text">In the quantitative compact physics of Direct Fusion and Anodic Bonding (Silicon-to-Glass), which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l4_q1', 0)">A) Setting design margin for Solid-State Device Physics & Harsh-Environment Transport from a single sample rather than the full distribution.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l4_q1', 1)">B) The core engineering purpose of Solid-State Device Physics & Harsh-Environment Transport is to convert a known physical limit into a design margin wide enough for automotive-grade variation.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l4_q1', 2)">C) Assuming the physical limit governing Solid-State Device Physics & Harsh-Environment Transport never shifts across automotive temperature extremes.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l4_q1', 3)">D) Treating Solid-State Device Physics & Harsh-Environment Transport margin as fixed overhead rather than a tunable design tradeoff.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l4_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automemscapping_l4_q2">
            <div class="quiz-q-text">In the quantitative compact physics of Sodium Ion Migration and High-Voltage Electrostatic Clamping, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l4_q2', 0)">A) Accepting the formula's derivation as sufficient proof without any silicon correlation.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l4_q2', 1)">B) Assuming a textbook constant in the formula applies unchanged to this specific process.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l4_q2', 2)">C) Skipping the verification step because the formula 'looks right' dimensionally.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l4_q2', 3)">D) An engineer treats the formula as a design constraint to be verified against silicon, not assumed correct from the derivation alone.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l4_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automemscapping_l4_q3">
            <div class="quiz-q-text">In the quantitative compact physics of Interface Toughness and Interfacial Micro-Crack Prevention, which governing relationship mathematically dictates device behavior?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l4_q3', 0)">A) Verifying design margin from a small, convenient sample rather than the full population.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l4_q3', 1)">B) Assuming margin calculated at one temperature applies unchanged across the full range.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l4_q3', 2)">C) Treating statistical outliers as irrelevant to the real-world margin requirement.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l4_q3', 3)">D) Design margin must be verified against the full statistical distribution of parts, not a hand-picked sample.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l4_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(5)">Advance to Level 5 &rarr;</button>
    </div>

    <!-- Certificate 4 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 4 Completed: Automotive MEMS Cap and Hermetic Sealing Device Physics & Harsh-Environment Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MEMS Cap and Hermetic Sealing at Level 4.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomcap94_name" placeholder="Enter your full name">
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
                <h3>Non-Evaporable Getter (NEG) Thin-Film Integration</h3>
                <p>Non-evaporable getter thin films deposit a reactive material layer inside the sealed MEMS cavity specifically to chemically absorb residual gas molecules that remain trapped inside after sealing, driving the internal cavity pressure down below what the sealing process alone could achieve.</p>
                <p>Integrating this getter film requires depositing it at a location within the cavity that doesn't interfere with the MEMS device's own moving mechanical structure, since the getter material occupies physical cavity volume that must be carefully allocated alongside the clearance the device's motion already requires.</p>
                <ul>
                    <li>Reactive Gas-Absorbing Deposition: Depositing a reactive material layer specifically to chemically absorb residual trapped gas.</li><li>Beyond-Sealing Pressure Reduction: Driving internal pressure down below what the sealing process alone could achieve.</li><li>Non-Interference Placement Requirement: Requiring deposition at a location that doesn't interfere with the moving structure.</li><li>Shared Cavity Volume Allocation: Sharing cavity volume carefully alongside the clearance the device's motion already requires.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Getter placement must share cavity volume with the device\'s motion clearance}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.2</div>
                <h3>Getter Thermal Activation (&gt;350°C) Under High Vacuum</h3>
                <p>Getter thermal activation above 350°C under high vacuum conditions removes a passivating oxide layer that naturally forms on the getter material's surface during storage and handling, exposing the chemically-reactive bulk material beneath that surface layer so it can actually begin absorbing gas once the cavity is sealed.</p>
                <p>Performing this activation specifically under high vacuum, rather than at atmospheric pressure, prevents the freshly-exposed reactive getter surface from immediately reacting with ambient atmospheric gas and becoming passivated again before the sealing process even has a chance to trap the cavity's intended internal gas composition.</p>
                <ul>
                    <li>Passivating Oxide Removal: Removing a passivating oxide layer that naturally forms on the getter surface during storage.</li><li>Reactive Surface Exposure: Exposing the chemically-reactive bulk material beneath the oxide layer through activation.</li><li>High-Vacuum Activation Environment: Performing activation specifically under high vacuum rather than atmospheric pressure.</li><li>Re-Passivation Prevention: Preventing immediate re-reaction with ambient gas before sealing traps the intended composition.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Vacuum activation exposes reactive getter surface before re-passivation can occur}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 5.3</div>
                <h3>Sorption of H2, H2O, CO, CO2, N2 for High-Q Gyroscope Cavities (&lt;10⁻³ mbar)</h3>
                <p>Activated getter material sorbs, chemically binds and removes, residual hydrogen, water vapor, carbon monoxide, carbon dioxide, and nitrogen molecules from the sealed cavity, driving internal pressure down to the extremely low sub-10⁻³ millibar range high-Q gyroscope cavities specifically require.</p>
                <p>Achieving and maintaining this extreme vacuum level matters because a MEMS gyroscope's resonator quality factor, and therefore its measurement precision, depends directly on minimizing the gas damping that even trace residual gas molecules would otherwise impose on the resonator's free mechanical oscillation.</p>
                <ul>
                    <li>Multi-Species Gas Sorption: Sorbing hydrogen, water vapor, CO, CO2, and nitrogen molecules from the sealed cavity.</li><li>Sub-10⁻³-mbar Pressure Target: Driving internal pressure down to the extremely low range high-Q gyroscope cavities require.</li><li>Quality-Factor Dependence: Depending directly on minimized gas damping for the resonator's quality factor and precision.</li><li>Trace-Gas Damping Sensitivity: Imposing damping even from trace residual gas molecules that remain unsorbed.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Gyroscope Q factor depends on gas damping minimized by getter sorption}$$
            </div>
        </div>
    </div><!-- Lab 5 -->
    <div class="lab-card" id="lab_lvl_5">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L5</div>
            <div class="lab-title">Level 5 Interactive Automotive MEMS Cap and Hermetic Sealing Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive mems cap and hermetic sealing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>NEG Activation Time (min)</span><span class="ctrl-val" id="automemscapping_l5_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automemscapping_l5_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automemscapping_l5_c1_val').innerText = this.value + ' %'; updateLab_automemscapping_5();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automemscapping_l5_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automemscapping_l5_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automemscapping_l5_c2_val').innerText = this.value + ' a.u.'; updateLab_automemscapping_5();">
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
                <div class="ro-label">Cavity Vacuum Pressure (mbar)</div>
                <div class="ro-val" id="automemscapping_l5_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automemscapping_l5_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automemscapping_l5_q1">
            <div class="quiz-q-text">What is the primary function of a Non-Evaporable Getter (NEG) thin film inside a hermetically sealed MEMS cavity?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l5_q1', 0)">A) Characterizing Unit Process Integration & Zero-Defect Manufacturing interfaces only under nominal lab conditions, not production stress.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l5_q1', 1)">B) Assuming Unit Process Integration & Zero-Defect Manufacturing integration issues would already have surfaced in simulation alone.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l5_q1', 2)">C) Validating Unit Process Integration & Zero-Defect Manufacturing interfaces against a different process revision than what ships to production.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l5_q1', 3)">D) Unit Process Integration & Zero-Defect Manufacturing integrates cleanly with the rest of the system only when its interfaces are characterized under the same stress conditions production units will see.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l5_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automemscapping_l5_q2">
            <div class="quiz-q-text">How do aspect-ratio dependent microloading and plasma sheath non-uniformities impact Getter Thermal Activation (&gt;350°C) Under High Vacuum?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l5_q2', 0)">A) Only checking the formula against cases the team already expected it to cover.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l5_q2', 1)">B) The formula's practical value shows up when it correctly predicts behavior the team hadn't explicitly tested for yet.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l5_q2', 2)">C) Assuming predictive value requires no out-of-sample testing whatsoever.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l5_q2', 3)">D) Treating any deviation from the formula as measurement error by default.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l5_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automemscapping_l5_q3">
            <div class="quiz-q-text">What edge-placement error (EPE) or overlay budget margin must be strictly managed during Sorption of H2, H2O, CO, CO2, N2 for High-Q Gyroscope Cavities (&lt;10⁻³ mbar)?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l5_q3', 0)">A) Interface compatibility must be proven under the same stress the production unit will actually experience.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l5_q3', 1)">B) Testing interface compatibility only in a lab environment, never under production stress.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l5_q3', 2)">C) Assuming compatibility holds simply because the specification documents say it should.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l5_q3', 3)">D) Skipping interface testing with the actual production process revision before ship.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l5_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(6)">Advance to Level 6 &rarr;</button>
    </div>

    <!-- Certificate 5 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 5 Completed: Automotive MEMS Cap and Hermetic Sealing Zero-Defect Manufacturing Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MEMS Cap and Hermetic Sealing at Level 5.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomcap95_name" placeholder="Enter your full name">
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
                <h3>AEC-Q100/Q103 Accelerated Hermeticity Stress Testing</h3>
                <p>AEC-Q100 and AEC-Q103 accelerated hermeticity stress testing subjects sealed MEMS cavities to combined thermal cycling, humidity, and pressure stress compressed into a feasible test duration, extrapolating from this accelerated stress to predict whether the seal will maintain hermeticity across the vehicle's full real-world multi-year service life.</p>
                <p>Passing this accelerated testing requires the seal to show no detectable leak rate increase across every stress condition applied, since a seal that degrades measurably under accelerated conditions provides direct evidence it would also degrade, just more slowly, under the real-world conditions the accelerated test is standing in for.</p>
                <ul>
                    <li>Combined Stress Compression: Subjecting cavities to combined thermal, humidity, and pressure stress compressed into feasible duration.</li><li>Real-World Lifetime Extrapolation: Extrapolating from accelerated stress to predict real-world multi-year service life hermeticity.</li><li>No-Degradation Pass Criterion: Requiring no detectable leak rate increase across every stress condition applied.</li><li>Accelerated-to-Real-World Evidence: Providing direct evidence of real-world degradation, just at a slower rate, from accelerated failure.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Accelerated stress testing extrapolates to predict real-world seal lifetime}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.2</div>
                <h3>High-Pressure Bombing (He / Kr-85) & Optical Resonator Leak Detection</h3>
                <p>High-pressure bombing with helium or krypton-85 tracer gas forces a small amount of tracer gas into any microscopic leak path a sealed cavity might have, after which a sensitive detector measures tracer gas escaping from the sealed part to quantify the actual leak rate precisely.</p>
                <p>Optical resonator leak detection offers a complementary, non-destructive verification approach that monitors how a MEMS resonator's own mechanical quality factor changes over time, since a resonator sealed inside a cavity that's slowly leaking will show a detectable, gradual degradation in quality factor as gas damping increases.</p>
                <ul>
                    <li>Tracer Gas Forcing: Forcing a small amount of tracer gas into any microscopic leak path under high pressure.</li><li>Precise Leak Rate Quantification: Measuring escaping tracer gas to quantify the actual leak rate precisely.</li><li>Complementary Non-Destructive Method: Offering optical resonator monitoring as a complementary, non-destructive verification approach.</li><li>Quality-Factor Degradation Signal: Detecting gradual quality factor degradation from increasing gas damping as a leak indicator.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Tracer gas bombing and resonator Q monitoring offer complementary leak detection}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 6.3</div>
                <h3>Thermal Cycling Delamination of Capping Interfaces</h3>
                <p>Thermal cycling delamination occurs when repeated temperature swings generate enough cumulative mechanical stress at a capping interface to gradually separate the cap from the device wafer, a failure mode distinct from an outright hermeticity leak that can develop even in a seal that initially tested leak-free.</p>
                <p>Detecting developing delamination before it becomes an outright seal failure requires monitoring mechanical interface integrity specifically, not just gas leak rate, since delamination can progress through a partial-separation stage where the cavity remains technically sealed but the bond's mechanical margin has already eroded significantly.</p>
                <ul>
                    <li>Cumulative Thermal-Stress Separation: Generating cumulative mechanical stress from repeated temperature swings that separates the cap.</li><li>Distinct-From-Leak Failure Mode: Representing a failure mode distinct from an outright hermeticity leak.</li><li>Initially-Leak-Free Development: Developing even in a seal that initially tested completely leak-free.</li><li>Mechanical-Integrity Monitoring Requirement: Requiring monitoring mechanical interface integrity, not just gas leak rate, for early detection.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Delamination can progress while the cavity remains technically leak-free}$$
            </div>
        </div>
    </div><!-- Lab 6 -->
    <div class="lab-card" id="lab_lvl_6">
        <div class="lab-header">
            <div class="lab-tag">⚡ Interactive Laboratory L6</div>
            <div class="lab-title">Level 6 Interactive Automotive MEMS Cap and Hermetic Sealing Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive mems cap and hermetic sealing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Thermal Cycles Count</span><span class="ctrl-val" id="automemscapping_l6_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automemscapping_l6_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automemscapping_l6_c1_val').innerText = this.value + ' %'; updateLab_automemscapping_6();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automemscapping_l6_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automemscapping_l6_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automemscapping_l6_c2_val').innerText = this.value + ' a.u.'; updateLab_automemscapping_6();">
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
                <div class="ro-label">Seal Delamination Margin (%)</div>
                <div class="ro-val" id="automemscapping_l6_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automemscapping_l6_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automemscapping_l6_q1">
            <div class="quiz-q-text">In high-volume wafer manufacturing, what statistical quality metric (Cpk &gt; 1.67) and metrology qualify AEC-Q100/Q103 Accelerated Hermeticity Stress Testing?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l6_q1', 0)">A) Relying exclusively on post-failure analysis of AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability rather than predictive modeling.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l6_q1', 1)">B) Assuming AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability's qualified envelope never needs re-characterization as volume ramps.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l6_q1', 2)">C) Mastering AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability means being able to predict, not just measure after the fact, how the subsystem behaves at the edges of its qualified envelope.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l6_q1', 3)">D) Treating edge-of-envelope behavior in AEC-Q100, IATF 16949, ASIL D & Stochastic Reliability as someone else's problem to solve later.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l6_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automemscapping_l6_q2">
            <div class="quiz-q-text">How do automated electrical parametric wafer acceptance test (WAT) PCM structures detect excursions in High-Pressure Bombing (He / Kr-85) & Optical Resonator Leak Detection?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l6_q2', 0)">A) Verification means comparing the formula's prediction against an independent measurement method, not just re-deriving the same number twice.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l6_q2', 1)">B) Re-deriving the same formula a second time and calling that independent verification.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l6_q2', 2)">C) Assuming agreement between two measurements taken with the same instrument proves correctness.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l6_q2', 3)">D) Skipping cross-method verification since the first method already gave a plausible number.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l6_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automemscapping_l6_q3">
            <div class="quiz-q-text">What automated root-cause defect review and failure analysis methodology is deployed when yield falls in Thermal Cycling Delamination of Capping Interfaces?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l6_q3', 0)">A) Relying on simulation alone to characterize the qualified envelope, without any physical test.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l6_q3', 1)">B) Assuming edge-case behavior is adequately covered once typical-case testing passes.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l6_q3', 2)">C) The qualified envelope must be characterized directly, with predictive models checked against real edge-case data.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l6_q3', 3)">D) Treating envelope characterization as a one-time exercise that never needs updating.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l6_q3"></div>
        </div>
    </div>
    <div style="text-align:center;margin:28px 0;">
        <button class="cert-btn" style="background:#76b900; color:#fff;" onclick="switchLevel(7)">Advance to Level 7 &rarr;</button>
    </div>

    <!-- Certificate 6 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 6 Completed: Automotive MEMS Cap and Hermetic Sealing AEC-Q100 & ASIL D Reliability Certificate</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MEMS Cap and Hermetic Sealing at Level 6.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomcap96_name" placeholder="Enter your full name">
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
                <h3>Through-Silicon-Via (TSV) Integrated Cap Wafers for 3D MEMS</h3>
                <p>Through-silicon-via integrated cap wafers route electrical signals vertically through the cap wafer itself rather than routing them laterally around the bond ring perimeter, a capability specifically required for 3D-stacked MEMS devices where multiple functional layers are bonded together vertically.</p>
                <p>Integrating TSVs directly into the cap wafer introduces a combined mechanical and electrical reliability challenge, since each via must simultaneously maintain hermetic sealing integrity around its own penetration point while also providing a low-resistance, reliable electrical path through what is otherwise a purely mechanical sealing structure.</p>
                <ul>
                    <li>Vertical Signal Routing: Routing electrical signals vertically through the cap wafer rather than laterally around the perimeter.</li><li>3D-Stacking Requirement: Requiring this capability specifically for 3D-stacked MEMS devices with vertically bonded layers.</li><li>Combined Mechanical-Electrical Challenge: Introducing a combined mechanical and electrical reliability challenge through TSV integration.</li><li>Dual-Function Via Requirement: Requiring each via maintain both hermetic sealing and low-resistance electrical function simultaneously.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{TSV cap wafers combine hermetic sealing with vertical electrical routing}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.2</div>
                <h3>Sub-Millimeter Chip-Scale Atomic Clocks and Gyroscopes</h3>
                <p>Sub-millimeter chip-scale atomic clocks and gyroscopes push hermetic capping technology to its physical limit, requiring a sealed cavity small enough to fit within a chip-scale package while still maintaining the extreme vacuum and hermetic integrity these ultra-precise timing and rotation-sensing devices demand.</p>
                <p>Achieving this miniaturization without sacrificing hermetic performance requires every capping technique covered throughout this page, bonding method selection, getter integration, and leak detection, to be re-optimized specifically for the extreme space constraints a sub-millimeter cavity volume imposes.</p>
                <ul>
                    <li>Physical-Limit Miniaturization: Pushing hermetic capping technology to its physical limit at sub-millimeter scale.</li><li>Chip-Scale Vacuum Maintenance: Maintaining extreme vacuum and hermetic integrity within a chip-scale package.</li><li>Precision-Device Requirement: Serving the ultra-precise timing and rotation-sensing demands of these device types.</li><li>Full-Technique Re-Optimization: Requiring every earlier-covered capping technique re-optimized for extreme space constraints.</li>
                </ul>
            </div>
            <div class="formula-box">
                $$\text{Sub-millimeter cavities push every capping technique to its space limit}$$
            </div>
        </div><div class="module-card">
            <div>
                <div class="module-num">Module 7.3</div>
                <h3>MEMS Hermetic Capping Distinguished Fellow Honors</h3>
                <p>Distinguished Fellow recognition in MEMS hermetic capping is reserved for engineers who have advanced wafer bonding methodology, getter integration, and leak detection technology across multiple automotive and precision-sensor production generations.</p>
                <p>Fellows at this level typically define the hermetic capping and qualification roadmap used to bring new MEMS packaging architectures, from glass-frit bonding through sub-millimeter chip-scale devices, to production for a decade or more.</p>
                <ul>
                    <li>Fellow-Level Recognition: Honoring sustained innovation across wafer bonding methodology spanning multiple generations.</li><li>Roadmap Ownership: Defining the hermetic capping and qualification roadmap for future packaging architectures.</li><li>Cross-Program Mentorship: Training the next generation of MEMS hermetic capping engineers.</li><li>Capstone Synthesis: Integrating bonding methods, getter integration, leak detection, and TSV capping into one discipline.</li>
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
            <div class="lab-title">Level 7 Interactive Automotive MEMS Cap and Hermetic Sealing Simulator</div>
            <div class="lab-subtitle">Adjust automotive stress parameters to evaluate electrical, thermal, and reliability responses in automotive mems cap and hermetic sealing.</div>
        </div>
        <div class="lab-content">
            <div class="controls-grid">
                <div class="control-item">
                    <div class="ctrl-lbl"><span>Getter Film Thickness (nm)</span><span class="ctrl-val" id="automemscapping_l7_c1_val">50 %</span></div>
                    <input type="range" class="ctrl-slider" id="automemscapping_l7_c1" min="10" max="100" step="5" value="50" oninput="document.getElementById('automemscapping_l7_c1_val').innerText = this.value + ' %'; updateLab_automemscapping_7();">
                </div>                <div class="control-item">
                    <div class="ctrl-lbl"><span>Ambient Temp / Bias Factor</span><span class="ctrl-val" id="automemscapping_l7_c2_val">5 a.u.</span></div>
                    <input type="range" class="ctrl-slider" id="automemscapping_l7_c2" min="1" max="10" step="1" value="5" oninput="document.getElementById('automemscapping_l7_c2_val').innerText = this.value + ' a.u.'; updateLab_automemscapping_7();">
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
                <div class="ro-label">Vacuum Retention Life (Years)</div>
                <div class="ro-val" id="automemscapping_l7_r1">Nominal Spec</div>
            </div>            <div class="readout-item">
                <div class="ro-label">AEC-Q Compliance</div>
                <div class="ro-val" id="automemscapping_l7_r2">Pass Grade 0</div>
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
        <div class="quiz-q-wrap" id="q-automemscapping_l7_q1">
            <div class="quiz-q-text">At the Distinguished Fellow research frontier, what fundamental quantum or thermodynamic limit defines the scaling horizon of Through-Silicon-Via (TSV) Integrated Cap Wafers for 3D MEMS?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l7_q1', 0)">A) Assuming the current spec for Autonomous Vehicles, Megawatt Powertrains & Fellow Honors will remain the ceiling for the next decade.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l7_q1', 1)">B) At the frontier of Autonomous Vehicles, Megawatt Powertrains & Fellow Honors, the engineering goal shifts from meeting a spec to defining what the next generation's spec should even be.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l7_q1', 2)">C) Treating Autonomous Vehicles, Megawatt Powertrains & Fellow Honors as a solved problem the moment it clears today's qualification bar.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l7_q1', 3)">D) Deferring next-generation Autonomous Vehicles, Megawatt Powertrains & Fellow Honors roadmap decisions until a competitor forces the issue.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l7_q1"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automemscapping_l7_q2">
            <div class="quiz-q-text">How does wafer-to-wafer 3D hybrid bonding or atomic monolayer engineering extend Sub-Millimeter Chip-Scale Atomic Clocks and Gyroscopes beyond classical scaling?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l7_q2', 0)">A) Using the formula only to describe current parts, never to set a forward-looking target.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l7_q2', 1)">B) Assuming next-generation requirements will resemble the current generation's exactly.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l7_q2', 2)">C) At this level, the formula is used predictively to set the qualification target for the next process generation, not just to explain the current one.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l7_q2', 3)">D) Treating the formula as obsolete the moment a newer process node is announced.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l7_q2"></div>
        </div>
        <div class="quiz-q-wrap" id="q-automemscapping_l7_q3">
            <div class="quiz-q-text">What novel non-equilibrium synthesis or material architecture is being pioneered to revolutionize MEMS Hermetic Capping Distinguished Fellow Honors?</div>
            <div class="quiz-options">
                <button class="quiz-option" onclick="checkQuiz('automemscapping_l7_q3', 0)">A) Before setting the next-generation roadmap, the current generation's actual field performance must be fully reviewed.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l7_q3', 1)">B) Setting the next-generation roadmap without reviewing how the current generation performed in the field.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l7_q3', 2)">C) Assuming field performance data is unnecessary since lab qualification already passed.</button>                <button class="quiz-option" onclick="checkQuiz('automemscapping_l7_q3', 3)">D) Deferring roadmap decisions indefinitely rather than committing to a reviewed target.</button>
            </div>
            <div class="quiz-explanation" id="exp-automemscapping_l7_q3"></div>
        </div>
    </div>
    <!-- Certificate 7 -->
    <div class="cert-card">
        <div class="cert-info">
            <h4>Level 7 Completed: Automotive MEMS Cap and Hermetic Sealing Distinguished Fellow Honors</h4>
            <p>Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MEMS Cap and Hermetic Sealing at Level 7.</p>
        </div>
        <div class="cert-form">
            <input type="text" class="cert-input" id="cfsautomcap97_name" placeholder="Enter your full name">
            <button class="cert-btn" onclick="generateCert(7)">View Credential 🎓</button>
        </div>
    </div>
    <!-- FELLOW MEDAL BOX -->
    <div class="fellow-medal-box">
        <div class="medal-icon">🏅</div>
        <div class="medal-title">Distinguished Fellow of MEMS Hermetic Packaging</div>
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
          <div style="font-family: monospace; font-size: 0.8rem; color: #4a4a40;" id="certHash">CFS-AUTO-MCAP-938-L1-00000000-VERIFIED</div>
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
    "automemscapping_l1_q1": {
        "correct": 1,
        "exp": "Wafer-Level Packaging (WLP) for MEMS Cavities is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive MEMS Cap and Hermetic Sealing."
    },
    "automemscapping_l1_q2": {
        "correct": 0,
        "exp": "Cap Wafer Etching & Cavity Clearance Design is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive MEMS Cap and Hermetic Sealing."
    },
    "automemscapping_l1_q3": {
        "correct": 0,
        "exp": "Zero-Defect Hermeticity Standards (MIL-STD-883 / AEC-Q) is foundational in establishing the required physical dimensions, stoichiometric purity, and material integrity for Automotive MEMS Cap and Hermetic Sealing."
    },
    "automemscapping_l2_q1": {
        "correct": 3,
        "exp": "Newton's second law (F = m*a) displaces the proof mass (x = m*a/k); the resulting change in differential capacitance (delta-C = 2*C0*x/d0) is converted to a proportional voltage."
    },
    "automemscapping_l2_q2": {
        "correct": 3,
        "exp": "Executing Screen Printing, Thermal Conditioning, and Thermocompression Flow requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "automemscapping_l2_q3": {
        "correct": 0,
        "exp": "Executing Outgassing and Cavity Pressure Stability (100 to 800 mbar) requires strict recipe stability and closed-loop process parameter control to prevent yield excursions."
    },
    "automemscapping_l3_q1": {
        "correct": 0,
        "exp": "Materials science in Eutectic Bonding: Al-Ge (428\u00b0C), Au-Sn (280\u00b0C), Cu-Sn (231\u00b0C) is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "automemscapping_l3_q2": {
        "correct": 0,
        "exp": "Materials science in Phase Diagrams & Liquid-Phase Solidification Kinetics is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "automemscapping_l3_q3": {
        "correct": 3,
        "exp": "Materials science in High-Mechanical Strength and Electrical Interconnect Via Seal is dictated by thermal kinetics, chemical reaction equilibrium, and film stress compensation."
    },
    "automemscapping_l4_q1": {
        "correct": 1,
        "exp": "Quantitative modeling of Direct Fusion and Anodic Bonding (Silicon-to-Glass) relies on rigorous device physics described by the governing relationship $F_{\\text{anodic}} = \\frac{\\epsilon_0 \\epsilon_{\\text{glass}} V_{\\text{bias}}^2}{2 d_{\\text{depletion}}^2} \\ge 10 \\text{ MPa}$."
    },
    "automemscapping_l4_q2": {
        "correct": 3,
        "exp": "Quantitative modeling of Sodium Ion Migration and High-Voltage Electrostatic Clamping relies on rigorous device physics described by the governing relationship $F_{\\text{anodic}} = \\frac{\\epsilon_0 \\epsilon_{\\text{glass}} V_{\\text{bias}}^2}{2 d_{\\text{depletion}}^2} \\ge 10 \\text{ MPa}$."
    },
    "automemscapping_l4_q3": {
        "correct": 3,
        "exp": "Quantitative modeling of Interface Toughness and Interfacial Micro-Crack Prevention relies on rigorous device physics described by the governing relationship $F_{\\text{anodic}} = \\frac{\\epsilon_0 \\epsilon_{\\text{glass}} V_{\\text{bias}}^2}{2 d_{\\text{depletion}}^2} \\ge 10 \\text{ MPa}$."
    },
    "automemscapping_l5_q1": {
        "correct": 3,
        "exp": "Sputtered Zr-V-Ti getter thin films thermally activate during bonding to pump residual and outgassed molecules chemically, maintaining high-vacuum environments required for resonant MEMS."
    },
    "automemscapping_l5_q2": {
        "correct": 1,
        "exp": "High-volume fab integration of Getter Thermal Activation (>350\u00b0C) Under High Vacuum requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "automemscapping_l5_q3": {
        "correct": 0,
        "exp": "High-volume fab integration of Sorption of H2, H2O, CO, CO2, N2 for High-Q Gyroscope Cavities (<10\u207b\u00b3 mbar) requires tight process windows to suppress interface defects and thermal stress mismatches."
    },
    "automemscapping_l6_q1": {
        "correct": 2,
        "exp": "Leading fabs qualify AEC-Q100/Q103 Accelerated Hermeticity Stress Testing using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "automemscapping_l6_q2": {
        "correct": 0,
        "exp": "Leading fabs qualify High-Pressure Bombing (He / Kr-85) & Optical Resonator Leak Detection using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "automemscapping_l6_q3": {
        "correct": 2,
        "exp": "Leading fabs qualify Thermal Cycling Delamination of Capping Interfaces using automated in-line metrology, statistical process control (SPC), and electrical parametric test structures."
    },
    "automemscapping_l7_q1": {
        "correct": 1,
        "exp": "Fellow-tier innovations in Through-Silicon-Via (TSV) Integrated Cap Wafers for 3D MEMS push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "automemscapping_l7_q2": {
        "correct": 2,
        "exp": "Fellow-tier innovations in Sub-Millimeter Chip-Scale Atomic Clocks and Gyroscopes push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
    },
    "automemscapping_l7_q3": {
        "correct": 0,
        "exp": "Fellow-tier innovations in MEMS Hermetic Capping Distinguished Fellow Honors push against atomic and quantum limits, enabling sub-2nm nodes and revolutionary device architectures."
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
        "title": "Automotive MEMS Cap and Hermetic Sealing Automotive Foundations Certificate",
        "sub": "Academic Level 1 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MEMS Cap and Hermetic Sealing at Level 1."
    },
    "2": {
        "title": "Automotive MEMS Cap and Hermetic Sealing Systems & Transducers Certificate",
        "sub": "Academic Level 2 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MEMS Cap and Hermetic Sealing at Level 2."
    },
    "3": {
        "title": "Automotive MEMS Cap and Hermetic Sealing Automotive Materials & Integration Certificate",
        "sub": "Academic Level 3 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MEMS Cap and Hermetic Sealing at Level 3."
    },
    "4": {
        "title": "Automotive MEMS Cap and Hermetic Sealing Device Physics & Harsh-Environment Certificate",
        "sub": "Academic Level 4 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MEMS Cap and Hermetic Sealing at Level 4."
    },
    "5": {
        "title": "Automotive MEMS Cap and Hermetic Sealing Zero-Defect Manufacturing Certificate",
        "sub": "Academic Level 5 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MEMS Cap and Hermetic Sealing at Level 5."
    },
    "6": {
        "title": "Automotive MEMS Cap and Hermetic Sealing AEC-Q100 & ASIL D Reliability Certificate",
        "sub": "Academic Level 6 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MEMS Cap and Hermetic Sealing at Level 6."
    },
    "7": {
        "title": "Automotive MEMS Cap and Hermetic Sealing Distinguished Fellow Honors",
        "sub": "Academic Level 7 Laureate",
        "desc": "Conferred by Chip Foundry Services for verified theoretical, practical, and reliability mastery of Automotive MEMS Cap and Hermetic Sealing at Level 7."
    }
};

function generateCert(lvl) {
    var d = certData[lvl];
    if (!d) return;
    var nameInput = document.getElementById('cfsautomcap9' + lvl + '_name');
    var studentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : 'Distinguished Engineer';
    document.getElementById('studentNameInput').value = studentName;
    document.getElementById('certTitle').innerText = d.title;
    document.getElementById('certSubtitle').innerText = d.sub;
    document.getElementById('certDesc').innerText = d.desc;
    var certSlug = d.title.replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById('certHashLabel').innerText = 'Verification Hash of ' + d.title;
    var chars = '0123456789ABCDEF';
    var hash = 'CFS-AUTO-MCAP-938-L' + lvl + '-';
    for (var i = 0; i < 8; i++) hash += chars[Math.floor(Math.random() * 16)];
    document.getElementById('certHash').innerText = hash + '-VERIFIED-' + certSlug;
    document.getElementById('certDate').innerText = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    document.getElementById('certModal').classList.add('active');
}

function closeCertModal() {
    document.getElementById('certModal').classList.remove('active');
}

// Simulation Laboratory Engines
function updateLab_automemscapping_1() {

                    var c1 = parseFloat(document.getElementById('automemscapping_l1_c1').value);
                    var c2 = parseFloat(document.getElementById('automemscapping_l1_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automemscapping_l1_r1').innerText = res + ' Margin';
                    document.getElementById('automemscapping_l1_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automemscapping_2() {

                    var c1 = parseFloat(document.getElementById('automemscapping_l2_c1').value);
                    var c2 = parseFloat(document.getElementById('automemscapping_l2_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automemscapping_l2_r1').innerText = res + ' Margin';
                    document.getElementById('automemscapping_l2_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automemscapping_3() {

                    var c1 = parseFloat(document.getElementById('automemscapping_l3_c1').value);
                    var c2 = parseFloat(document.getElementById('automemscapping_l3_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automemscapping_l3_r1').innerText = res + ' Margin';
                    document.getElementById('automemscapping_l3_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automemscapping_4() {

                    var c1 = parseFloat(document.getElementById('automemscapping_l4_c1').value);
                    var c2 = parseFloat(document.getElementById('automemscapping_l4_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automemscapping_l4_r1').innerText = res + ' Margin';
                    document.getElementById('automemscapping_l4_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automemscapping_5() {

                    var c1 = parseFloat(document.getElementById('automemscapping_l5_c1').value);
                    var c2 = parseFloat(document.getElementById('automemscapping_l5_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automemscapping_l5_r1').innerText = res + ' Margin';
                    document.getElementById('automemscapping_l5_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automemscapping_6() {

                    var c1 = parseFloat(document.getElementById('automemscapping_l6_c1').value);
                    var c2 = parseFloat(document.getElementById('automemscapping_l6_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automemscapping_l6_r1').innerText = res + ' Margin';
                    document.getElementById('automemscapping_l6_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
}
function updateLab_automemscapping_7() {

                    var c1 = parseFloat(document.getElementById('automemscapping_l7_c1').value);
                    var c2 = parseFloat(document.getElementById('automemscapping_l7_c2').value);
                    var res = (c1 * 0.72 + c2 * 2.8).toFixed(2);
                    document.getElementById('automemscapping_l7_r1').innerText = res + ' Margin';
                    document.getElementById('automemscapping_l7_r2').innerText = res > 45 ? 'AEC-Q Grade 0 Validated' : 'AEC-Q Grade 1 Compliant';
                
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
    updateLab_automemscapping_1();
    updateLab_automemscapping_2();
    updateLab_automemscapping_3();
    updateLab_automemscapping_4();
    updateLab_automemscapping_5();
    updateLab_automemscapping_6();
    updateLab_automemscapping_7();
    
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
